<?php

namespace Tests\Feature;

use App\Models\Discussion;
use App\Models\DiscussionReply;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Module11DiscussionsHardeningTest extends TestCase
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

    protected function makeUser(string $suffix, string $role = User::ROLE_USER, int $status = User::STATUS_ACTIVE): User
    {
        return User::create([
            'username' => 'disc_' . $suffix,
            'name' => 'Disc ' . $suffix,
            'email' => "disc_{$suffix}@example.com",
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => $status,
            'slug' => 'disc-' . $suffix,
        ]);
    }

    public function test_sanitization_rejects_tag_only_and_whitespace_inputs_and_allows_valid(): void
    {
        $user = $this->makeUser('val');

        $this->actingAs($user)
            ->post(route('discussions.store'), [
                'title' => '<script>   </script>',
                'body' => '<b>Valid enough body text</b>',
            ])
            ->assertSessionHasErrors('title');

        $this->actingAs($user)
            ->post(route('discussions.store'), [
                'title' => 'Valid Title Here',
                'body' => '<div>   </div>',
            ])
            ->assertSessionHasErrors('body');

        $this->actingAs($user)
            ->post(route('discussions.store'), [
                'title' => '   ',
                'body' => 'Valid enough body text',
            ])
            ->assertSessionHasErrors('title');

        $this->assertSame(0, Discussion::count());

        $this->actingAs($user)
            ->post(route('discussions.store'), [
                'title' => '<b>Cleaned Title</b>',
                'body' => '<p>Hello community readers</p>',
            ])
            ->assertRedirect();

        $discussion = Discussion::firstOrFail();
        $this->assertSame('Cleaned Title', $discussion->title);
        $this->assertSame('Hello community readers', $discussion->body);

        // Tag-only reply rejected
        $this->actingAs($user)
            ->post(route('discussions.reply', $discussion->slug), [
                'body' => '<i> </i>',
            ])
            ->assertSessionHasErrors('body');

        $this->assertSame(0, DiscussionReply::count());

        // Valid sanitized reply succeeds
        $this->actingAs($user)
            ->post(route('discussions.reply', $discussion->slug), [
                'body' => '<b>Helpful reply!</b>',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('discussion_replies', [
            'discussion_id' => $discussion->id,
            'body' => 'Helpful reply!',
        ]);
    }

    public function test_rate_limiting_on_discussion_store_and_reply(): void
    {
        $user = $this->makeUser('rate');

        for ($i = 1; $i <= 15; $i++) {
            $this->actingAs($user)
                ->post(route('discussions.store'), [
                    'title' => "Rate Topic {$i}",
                    'body' => "Body content for topic {$i}",
                ])
                ->assertRedirect();
        }

        $this->actingAs($user)
            ->post(route('discussions.store'), [
                'title' => 'Rate Topic 16',
                'body' => 'Should be throttled',
            ])
            ->assertStatus(429);

        $replyUser = $this->makeUser('rate_reply');
        $topic = Discussion::firstOrFail();
        for ($i = 1; $i <= 30; $i++) {
            $this->actingAs($replyUser)
                ->post(route('discussions.reply', $topic->slug), [
                    'body' => "Reply {$i}",
                ])
                ->assertSessionHas('success');
        }

        $this->actingAs($replyUser)
            ->post(route('discussions.reply', $topic->slug), [
                'body' => 'Reply 31',
            ])
            ->assertStatus(429);
    }

    public function test_owner_edit_and_delete_authorization_and_data_integrity(): void
    {
        $owner = $this->makeUser('owner');
        $other = $this->makeUser('other');

        $discussion = Discussion::create([
            'user_id' => $owner->id,
            'title' => 'Owner Topic',
            'slug' => 'owner-topic',
            'body' => 'Original body text.',
            'status' => Discussion::STATUS_OPEN,
        ]);

        $otherDiscussion = Discussion::create([
            'user_id' => $other->id,
            'title' => 'Other Topic',
            'slug' => 'other-topic',
            'body' => 'Should stay intact.',
            'status' => Discussion::STATUS_OPEN,
        ]);

        $ownerReply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $owner->id,
            'body' => 'Owner reply',
        ]);
        $otherReply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $other->id,
            'body' => 'Other reply',
        ]);
        $unrelatedReply = DiscussionReply::create([
            'discussion_id' => $otherDiscussion->id,
            'user_id' => $other->id,
            'body' => 'Unrelated reply',
        ]);

        // Non-owner cannot edit or delete discussion or other user's reply
        $this->actingAs($other)
            ->put(route('discussions.update', $discussion->slug), [
                'title' => 'Hacked Title',
                'body' => 'Hacked body',
            ])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('discussions.destroy', $discussion->slug))
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('discussions.replies.destroy', [$discussion->slug, $ownerReply->id]))
            ->assertForbidden();

        // Owner can edit own discussion, and cannot spoof ownership/moderation fields
        $this->actingAs($owner)
            ->put(route('discussions.update', $discussion->slug), [
                'title' => 'Updated Owner Topic',
                'body' => 'Updated body text.',
                'user_id' => $other->id,
                'is_pinned' => 1,
                'status' => 'closed',
                'views_count' => 9999,
            ])
            ->assertRedirect();

        $discussion->refresh();
        $this->assertSame('Updated Owner Topic', $discussion->title);
        $this->assertSame($owner->id, $discussion->user_id);
        $this->assertFalse($discussion->is_pinned);
        $this->assertSame(Discussion::STATUS_OPEN, $discussion->status);
        $this->assertSame(0, $discussion->views_count);

        // Owner can delete own reply without affecting other replies/discussions
        $this->actingAs($owner)
            ->delete(route('discussions.replies.destroy', [$discussion->slug, $ownerReply->id]))
            ->assertRedirect();
        $this->assertDatabaseMissing('discussion_replies', ['id' => $ownerReply->id]);
        $this->assertDatabaseHas('discussion_replies', ['id' => $otherReply->id]);
        $this->assertDatabaseHas('discussion_replies', ['id' => $unrelatedReply->id]);

        // Owner can delete own discussion (cascading remaining replies, preserving other discussions)
        $this->actingAs($owner)
            ->delete(route('discussions.destroy', $discussion->slug))
            ->assertRedirect(route('discussions.index'));

        $this->assertDatabaseMissing('discussions', ['id' => $discussion->id]);
        $this->assertDatabaseMissing('discussion_replies', ['id' => $otherReply->id]);
        $this->assertDatabaseHas('discussions', ['id' => $otherDiscussion->id]);
        $this->assertDatabaseHas('discussion_replies', ['id' => $unrelatedReply->id]);
    }

    public function test_admin_and_moderator_moderation_and_public_visibility(): void
    {
        $admin = $this->makeUser('admin', User::ROLE_ADMIN);
        $moderator = $this->makeUser('mod', User::ROLE_MODERATOR);
        $authorNoPerm = $this->makeUser('author_noperm', User::ROLE_AUTHOR);
        $user = $this->makeUser('member');

        // Ensure moderator has manage_comments and author does not
        RolePermission::where('role', User::ROLE_MODERATOR)->update(['manage_comments' => 1]);
        RolePermission::where('role', User::ROLE_AUTHOR)->update(['manage_comments' => 0]);

        $topic = Discussion::create([
            'user_id' => $user->id,
            'title' => 'Moderated Topic',
            'slug' => 'moderated-topic',
            'body' => 'Discussion body text',
            'status' => Discussion::STATUS_OPEN,
        ]);
        $reply = DiscussionReply::create([
            'discussion_id' => $topic->id,
            'user_id' => $user->id,
            'body' => 'Abusive reply',
        ]);
        $hiddenTopic = Discussion::create([
            'user_id' => $user->id,
            'title' => 'Hidden Pending Topic',
            'slug' => 'hidden-pending-topic',
            'body' => 'Should never be public',
            'status' => 'hidden',
        ]);

        // Public visibility excludes hidden/pending records while keeping open/closed
        $this->get(route('discussions.index'))
            ->assertOk()
            ->assertSee('Moderated Topic')
            ->assertDontSee('Hidden Pending Topic');

        $this->get(route('discussions.show', $hiddenTopic->slug))
            ->assertNotFound();

        $this->get('/')
            ->assertOk()
            ->assertSee('Moderated Topic')
            ->assertDontSee('Hidden Pending Topic');

        // Author without manage_comments receives 403 on all moderation routes
        $this->actingAs($authorNoPerm)->get(route('admin.discussions.index'))->assertForbidden();
        $this->actingAs($authorNoPerm)->post(route('admin.discussions.close', $topic))->assertForbidden();
        $this->actingAs($authorNoPerm)->post(route('admin.discussions.reopen', $topic))->assertForbidden();
        $this->actingAs($authorNoPerm)->post(route('admin.discussions.pin', $topic))->assertForbidden();
        $this->actingAs($authorNoPerm)->post(route('admin.discussions.unpin', $topic))->assertForbidden();
        $this->actingAs($authorNoPerm)->delete(route('admin.discussions.replies.destroy', [$topic, $reply]))->assertForbidden();
        $this->actingAs($authorNoPerm)->delete(route('admin.discussions.destroy', $topic))->assertForbidden();

        // Moderator with manage_comments can list, pin, unpin, close, reopen
        $this->actingAs($moderator)->get(route('admin.discussions.index'))->assertOk()->assertSee('Moderated Topic');
        $this->actingAs($moderator)->post(route('admin.discussions.pin', $topic))->assertRedirect();
        $this->assertTrue($topic->fresh()->is_pinned);
        $this->actingAs($moderator)->post(route('admin.discussions.unpin', $topic))->assertRedirect();
        $this->assertFalse($topic->fresh()->is_pinned);

        $this->actingAs($moderator)->post(route('admin.discussions.close', $topic))->assertRedirect();
        $this->assertSame(Discussion::STATUS_CLOSED, $topic->fresh()->status);

        // Closed discussion remains publicly viewable but rejects replies
        $this->get(route('discussions.show', $topic->slug))->assertOk()->assertSee('Closed');
        $this->actingAs($user)
            ->post(route('discussions.reply', $topic->slug), ['body' => 'Late reply'])
            ->assertSessionHas('error', 'This discussion is closed.');

        $this->actingAs($moderator)->post(route('admin.discussions.reopen', $topic))->assertRedirect();
        $this->assertSame(Discussion::STATUS_OPEN, $topic->fresh()->status);

        // Admin can delete abusive reply and discussion
        $this->actingAs($admin)->delete(route('admin.discussions.replies.destroy', [$topic, $reply]))->assertRedirect();
        $this->assertDatabaseMissing('discussion_replies', ['id' => $reply->id]);

        $this->actingAs($admin)->delete(route('admin.discussions.destroy', $topic))->assertRedirect();
        $this->assertDatabaseMissing('discussions', ['id' => $topic->id]);
    }
}
