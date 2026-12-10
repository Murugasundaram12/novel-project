<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\AdminUserSeeder::class);
    }
    public function test_homepage_is_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('TAMIL NOVELS');
        $response->assertSee('Login');
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertDontSee('admin123');
        $response->assertDontSee('value="admin@gmail.com"', false);
    }

    public function test_legacy_login_url_redirects_to_admin_login(): void
    {
        $this->get('/login')->assertRedirect('/admin/login');
    }

    public function test_guest_is_redirected_from_admin(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_can_login_with_con_email(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@gmail.con',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_dashboard_is_accessible_when_authenticated(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_admin_can_logout_via_post(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        $response = $this->actingAs($user)->post('/logout');
        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_can_logout_via_get(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        $response = $this->actingAs($user)->get('/logout');
        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_profile_page_is_accessible(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        $response = $this->actingAs($user)->get(route('profile'));
        $response->assertStatus(200);
        $response->assertSee('User Profile');
        $response->assertSee('admin@gmail.com');
        $response->assertSee('Change Password');
    }

    public function test_admin_can_update_email(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        $response = $this->actingAs($user)->put(route('profile.update'), [
            'email' => 'newadmin@gmail.com',
        ]);

        $response->assertRedirect(url('/admin/profile'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'newadmin@gmail.com',
        ]);
    }

    public function test_admin_can_update_password(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        $response = $this->actingAs($user)->put(route('profile.update'), [
            'email' => $user->email,
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);

        $response->assertRedirect(url('/admin/profile'));
        $response->assertSessionHas('success');

        // Verify newly set password allows login
        $user->refresh();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newsecret123', $user->password));
    }

    public function test_signup_page_loads_and_registers_active_reader_user(): void
    {
        $this->get(route('signup'))
            ->assertOk()
            ->assertSee('Sign Up')
            ->assertSee('name="password"', false);

        // Validation rejects empty/tag-only/short password
        $this->post(route('signup.store'), [
            'fname' => '<b>   </b>',
            'lname' => 'Reader',
            'email' => 'not-an-email',
            'password' => '123',
        ])->assertSessionHasErrors(['fname', 'email', 'password']);

        // Valid registration creates role=user, status=1, ignores spoofed role/status, logs in and redirects home
        $response = $this->post(route('signup.store'), [
            'fname' => 'Kaviya',
            'lname' => 'Reader',
            'email' => 'kaviya.reader@example.com',
            'password' => 'secret123',
            'role' => 'admin',
            'status' => 0,
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $created = \App\Models\User::where('email', 'kaviya.reader@example.com')->firstOrFail();
        $this->assertSame('Kaviya Reader', $created->name);
        $this->assertSame(\App\Models\User::ROLE_USER, $created->role);
        $this->assertSame(\App\Models\User::STATUS_ACTIVE, $created->status);

        // Authenticated normal user visiting /signup redirects to home
        $this->get(route('signup'))->assertRedirect(route('home'));
    }
}
