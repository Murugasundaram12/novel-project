<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Module12ContactMessagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RolePermission::updateOrCreate(['role' => User::ROLE_ADMIN], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'manage_comments' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => User::ROLE_MODERATOR], [
            'role_name' => 'Moderator',
            'admin_panel_access' => 1,
            'manage_comments' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => User::ROLE_AUTHOR], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'manage_comments' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => User::ROLE_USER], [
            'role_name' => 'User',
            'admin_panel_access' => 0,
            'manage_comments' => 0,
        ]);
    }

    protected function makeUser(string $suffix, string $role): User
    {
        return User::create([
            'username' => 'cm_' . $suffix,
            'name' => 'CM ' . $suffix,
            'email' => "cm_{$suffix}@example.com",
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => User::STATUS_ACTIVE,
            'slug' => 'cm-' . $suffix,
        ]);
    }

    public function test_guest_and_authenticated_user_can_submit_contact_message_with_defaults(): void
    {
        $this->get(route('contact.show'))->assertOk()->assertSee('Contact Us');

        $this->post(route('contact.store'), [
            'name' => 'Guest Reader',
            'email' => 'guest@example.com',
            'subject' => 'Story Feedback',
            'message' => 'I really enjoyed reading your historical novel series!',
            'is_read' => 1,
            'read_at' => '2026-01-01 00:00:00',
        ])->assertRedirect()->assertSessionHas('success');

        $msg = ContactMessage::firstOrFail();
        $this->assertSame('Guest Reader', $msg->name);
        $this->assertSame('guest@example.com', $msg->email);
        $this->assertSame('Story Feedback', $msg->subject);
        $this->assertFalse($msg->is_read);
        $this->assertNull($msg->read_at);

        // Mass-assignment guard directly on model
        $direct = ContactMessage::create([
            'name' => 'Direct Check',
            'email' => 'direct@example.com',
            'subject' => 'Test',
            'message' => 'Testing mass assignment protection on model.',
            'is_read' => true,
            'read_at' => now(),
        ]);
        $this->assertFalse($direct->fresh()->is_read);
        $this->assertNull($direct->fresh()->read_at);

        $user = $this->makeUser('reader', User::ROLE_USER);
        $this->actingAs($user)
            ->post(route('contact.store'), [
                'name' => 'Signed Reader',
                'email' => 'signed@example.com',
                'message' => 'Authenticated user contact inquiry message text.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(3, ContactMessage::count());
    }

    public function test_validation_and_sanitization_and_max_lengths(): void
    {
        $server = ['REMOTE_ADDR' => '10.20.30.41'];

        // Empty name & message
        $this->withServerVariables($server)->post(route('contact.store'), [
            'name' => '',
            'email' => 'valid@example.com',
            'message' => '',
        ])->assertSessionHasErrors(['name', 'message']);

        // Tag-only and whitespace-only inputs
        $this->withServerVariables($server)->post(route('contact.store'), [
            'name' => '<b>   </b>',
            'email' => 'valid@example.com',
            'message' => '<script>   </script>',
        ])->assertSessionHasErrors(['name', 'message']);

        // Invalid email
        $this->withServerVariables($server)->post(route('contact.store'), [
            'name' => 'Valid Name',
            'email' => 'not-an-email',
            'message' => 'This is a valid length contact message.',
        ])->assertSessionHasErrors(['email']);

        // Max field lengths
        $this->withServerVariables($server)->post(route('contact.store'), [
            'name' => str_repeat('a', 101),
            'email' => 'valid@example.com',
            'subject' => str_repeat('b', 151),
            'message' => str_repeat('c', 5001),
        ])->assertSessionHasErrors(['name', 'subject', 'message']);

        // HTML tags stripped before storage
        $this->withServerVariables($server)->post(route('contact.store'), [
            'name' => '<b>Alice</b>',
            'email' => 'alice@example.com',
            'subject' => '<script>alert(1)</script>Question',
            'message' => '<p>Hello <strong>support team</strong>, please assist me.</p>',
        ])->assertRedirect()->assertSessionHas('success');

        $saved = ContactMessage::firstOrFail();
        $this->assertSame('Alice', $saved->name);
        $this->assertSame('alert(1)Question', $saved->subject);
        $this->assertSame('Hello support team, please assist me.', $saved->message);
    }

    public function test_honeypot_and_rate_limiting_protect_submission(): void
    {
        $server = ['REMOTE_ADDR' => '10.20.30.40'];

        // Honeypot filled is rejected safely without storing
        $this->withServerVariables($server)->post(route('contact.store'), [
            'name' => 'Bot Name',
            'email' => 'bot@example.com',
            'message' => 'Automated spam message content here.',
            'website' => 'https://spam.example.com',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame(0, ContactMessage::count());

        // Rate limit: 5 requests/minute allowed (1st was honeypot), remaining 4 succeed, 6th returns 429
        for ($i = 2; $i <= 5; $i++) {
            $this->withServerVariables($server)->post(route('contact.store'), [
                'name' => "Sender {$i}",
                'email' => "sender{$i}@example.com",
                'message' => "Valid message content number {$i}.",
            ])->assertRedirect();
        }

        $this->withServerVariables($server)->post(route('contact.store'), [
            'name' => 'Sender 6',
            'email' => 'sender6@example.com',
            'message' => 'Sixth message should be throttled.',
        ])->assertStatus(429);
    }

    public function test_admin_authorization_inbox_filters_search_read_unread_delete_and_escaping(): void
    {
        $admin = $this->makeUser('admin', User::ROLE_ADMIN);
        $moderator = $this->makeUser('mod', User::ROLE_MODERATOR);
        $author = $this->makeUser('author', User::ROLE_AUTHOR);

        $msg1 = ContactMessage::create([
            'name' => 'Kaviya <script>xss</script>',
            'email' => 'kaviya@example.com',
            'subject' => 'Novel Inquiry',
            'message' => '<b>Hello</b> I have a question about Tamil novels.',
        ]);
        $msg2 = ContactMessage::create([
            'name' => 'Arun Kumar',
            'email' => 'arun@example.com',
            'subject' => 'Account Help',
            'message' => 'Please help me with my reader account settings.',
        ]);
        $msg3 = ContactMessage::create([
            'name' => 'Meena Devi',
            'email' => 'meena@example.com',
            'subject' => 'Contest Question',
            'message' => 'When does the next writing contest start?',
        ]);

        // Guest redirected to login
        $this->get(route('admin.contact-messages.index'))->assertRedirect(route('login'));

        // Author without manage_comments receives 403 on all endpoints
        $this->actingAs($author)->get(route('admin.contact-messages.index'))->assertForbidden();
        $this->actingAs($author)->post(route('admin.contact-messages.read', $msg1))->assertForbidden();
        $this->actingAs($author)->post(route('admin.contact-messages.unread', $msg1))->assertForbidden();
        $this->actingAs($author)->delete(route('admin.contact-messages.destroy', $msg1))->assertForbidden();
        $this->actingAs($author)->post(route('admin.contact-messages.bulk_delete'), ['ids' => [$msg1->id]])->assertForbidden();

        // Admin & Moderator with manage_comments can access inbox and see escaped output
        $this->actingAs($admin)
            ->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSee('Kaviya &lt;script&gt;xss&lt;/script&gt;', false)
            ->assertDontSee('<script>xss</script>', false);

        $this->actingAs($moderator)
            ->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSee('Arun Kumar');

        // Mark read / unread
        $this->actingAs($moderator)->post(route('admin.contact-messages.read', $msg1))->assertRedirect();
        $msg1->refresh();
        $this->assertTrue($msg1->is_read);
        $this->assertNotNull($msg1->read_at);

        // Filters: unread vs read
        $this->actingAs($admin)
            ->get(route('admin.contact-messages.index', ['status' => 'unread']))
            ->assertOk()
            ->assertSee('Arun Kumar')
            ->assertDontSee('Novel Inquiry');

        $this->actingAs($admin)
            ->get(route('admin.contact-messages.index', ['status' => 'read']))
            ->assertOk()
            ->assertSee('Novel Inquiry')
            ->assertDontSee('Arun Kumar');

        // Search by name, email, and subject
        $this->actingAs($admin)
            ->get(route('admin.contact-messages.index', ['q' => 'arun@example.com']))
            ->assertOk()
            ->assertSee('Arun Kumar')
            ->assertDontSee('Meena Devi');

        $this->actingAs($admin)
            ->get(route('admin.contact-messages.index', ['q' => 'Contest Question']))
            ->assertOk()
            ->assertSee('Meena Devi')
            ->assertDontSee('Arun Kumar');

        // Mark unread clears read_at
        $this->actingAs($admin)->post(route('admin.contact-messages.unread', $msg1))->assertRedirect();
        $msg1->refresh();
        $this->assertFalse($msg1->is_read);
        $this->assertNull($msg1->read_at);

        // Invalid bulk delete rejected
        $this->actingAs($admin)
            ->post(route('admin.contact-messages.bulk_delete'), ['ids' => [999999]])
            ->assertSessionHasErrors('ids.0');

        // Individual delete & bulk delete
        $this->actingAs($admin)->delete(route('admin.contact-messages.destroy', $msg1))->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', ['id' => $msg1->id]);

        $this->actingAs($admin)
            ->post(route('admin.contact-messages.bulk_delete'), ['ids' => [$msg2->id, $msg3->id]])
            ->assertRedirect();
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_static_contact_pages_and_other_cms_pages_continue_working(): void
    {
        Page::create([
            'lang_id' => 1,
            'title' => 'தொடர்புக்கு (Contact Us)',
            'slug' => 'contact-us',
            'content' => '<p>Email: contact@sujachandrannovels.com</p>',
            'visibility' => 1,
            'page_type' => 'page',
            'is_custom' => 0,
            'location' => 'footer',
        ]);

        Page::create([
            'lang_id' => 2,
            'title' => 'Contact Us',
            'slug' => 'contact-us-en',
            'content' => '<p>Contact Support</p>',
            'visibility' => 1,
            'page_type' => 'page',
            'is_custom' => 0,
            'location' => 'footer',
        ]);

        Page::create([
            'lang_id' => 2,
            'title' => 'About Us',
            'slug' => 'about-us',
            'content' => '<p>About our novel platform.</p>',
            'visibility' => 1,
            'page_type' => 'page',
            'is_custom' => 0,
            'location' => 'footer',
        ]);

        $this->get('/page/contact-us')
            ->assertOk()
            ->assertSee('contact@sujachandrannovels.com')
            ->assertSee(route('contact.show'), false);

        $this->get('/page/contact-us-en')
            ->assertOk()
            ->assertSee('Contact Support')
            ->assertSee(route('contact.show'), false);

        $this->get('/page/about-us')
            ->assertOk()
            ->assertSee('About our novel platform.')
            ->assertDontSee('Send a Message via Contact Form');
    }
}
