<?php

namespace Tests\Feature;

use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AdminRolesPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function seedUsers(): array
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 1,
            'manage_own_posts' => 1,
            'manage_users' => 1,
            'change_user_roles' => 1,
            'manage_categories' => 1,
            'manage_comments' => 1,
            'manage_advertisements' => 1,
            'general_settings' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'moderator'], [
            'role_name' => 'Moderator',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 1,
            'manage_own_posts' => 1,
            'manage_users' => 1,
            'change_user_roles' => 0,
            'manage_categories' => 1,
            'manage_comments' => 1,
            'manage_advertisements' => 0,
            'general_settings' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 0,
            'manage_own_posts' => 1,
            'manage_users' => 0,
            'change_user_roles' => 0,
            'manage_categories' => 0,
            'manage_comments' => 0,
            'manage_advertisements' => 0,
            'general_settings' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'user'], [
            'role_name' => 'User',
            'admin_panel_access' => 0,
            'add_post' => 0,
            'manage_all_posts' => 0,
            'manage_own_posts' => 0,
            'manage_users' => 0,
            'change_user_roles' => 0,
            'manage_categories' => 0,
            'manage_comments' => 0,
            'manage_advertisements' => 0,
            'general_settings' => 0,
        ]);

        $admin = User::create([
            'username' => 'rbac_admin',
            'name' => 'RBAC Admin',
            'email' => 'rbacadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $moderator = User::create([
            'username' => 'rbac_mod',
            'name' => 'RBAC Mod',
            'email' => 'rbacmod@example.com',
            'password' => bcrypt('password'),
            'role' => 'moderator',
            'status' => 1,
        ]);

        $author = User::create([
            'username' => 'rbac_author',
            'name' => 'RBAC Author',
            'email' => 'rbacauthor@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $reader = User::create([
            'username' => 'rbac_user',
            'name' => 'RBAC User',
            'email' => 'rbacuser@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 1,
        ]);

        return [$admin, $moderator, $author, $reader];
    }

    public function test_roles_permissions_routes_allow_admin_and_forbid_moderator_author_and_user(): void
    {
        [$admin, $moderator, $author, $reader] = $this->seedUsers();

        $this->actingAs($admin)->get(route('admin.roles_permissions'))->assertOk()->assertSee('Roles & Permissions');

        foreach ([$moderator, $author, $reader] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('admin.roles_permissions'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.roles_permissions.update'), [
                'permissions' => [],
            ])->assertForbidden();
        }
    }

    public function test_admin_can_update_permissions_cache_clears_and_boundaries_hold(): void
    {
        [$admin, $moderator, $author, $reader] = $this->seedUsers();

        // Prime permission cache before update
        $this->assertFalse(checkUserPermission('manage_categories', $author));
        $this->assertTrue(Cache::has('role_permissions_author'));

        // Attempt to grant forbidden permissions across all roles + remove admin permissions
        $this->actingAs($admin)
            ->post(route('admin.roles_permissions.update'), [
                'permissions' => [
                    'admin' => [],
                    'moderator' => [
                        'admin_panel_access' => '1',
                        'general_settings' => '1',
                        'manage_comments' => '1',
                    ],
                    'author' => [
                        'admin_panel_access' => '1',
                        'add_post' => '1',
                        'manage_categories' => '1',
                        'manage_all_posts' => '1',
                        'manage_users' => '1',
                        'change_user_roles' => '1',
                        'general_settings' => '1',
                    ],
                    'user' => [
                        'admin_panel_access' => '1',
                        'add_post' => '1',
                        'general_settings' => '1',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.roles_permissions'))
            ->assertSessionHas('success', 'Permissions updated successfully!');

        // Cache was cleared and new author permission takes effect immediately
        $this->assertTrue(checkUserPermission('manage_categories', $author));

        // Moderator cannot obtain general_settings
        $this->assertFalse(checkUserPermission('general_settings', $moderator));
        $this->assertTrue(checkUserPermission('manage_comments', $moderator));

        // Author cannot obtain manage_all_posts, manage_users, change_user_roles, or general_settings
        $this->assertFalse(checkUserPermission('manage_all_posts', $author));
        $this->assertFalse(checkUserPermission('manage_users', $author));
        $this->assertFalse(checkUserPermission('change_user_roles', $author));
        $this->assertFalse(checkUserPermission('general_settings', $author));

        // User remains restricted from all admin permissions
        foreach (array_keys(RolePermission::PERMISSIONS) as $permKey) {
            $this->assertFalse(checkUserPermission($permKey, $reader));
        }

        // Admin retains all permissions and cannot be locked out
        $adminRow = RolePermission::where('role', 'admin')->firstOrFail();
        foreach (array_keys(RolePermission::PERMISSIONS) as $permKey) {
            $this->assertTrue((bool) $adminRow->{$permKey});
            $this->assertTrue(checkUserPermission($permKey, $admin));
        }
    }
}
