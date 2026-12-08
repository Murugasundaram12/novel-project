<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminUsersHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function seedUsers(): array
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'manage_users' => 1,
            'change_user_roles' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'moderator'], [
            'role_name' => 'Moderator',
            'admin_panel_access' => 1,
            'manage_users' => 1,
            'change_user_roles' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'manage_users' => 0,
            'change_user_roles' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'user'], [
            'role_name' => 'User',
            'admin_panel_access' => 0,
            'manage_users' => 0,
            'change_user_roles' => 0,
        ]);

        $primaryAdmin = User::create([
            'id' => 1,
            'username' => 'primary_admin',
            'name' => 'Primary Admin',
            'email' => 'primary@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $moderator = User::create([
            'username' => 'mod_user_mgr',
            'name' => 'Mod User Mgr',
            'email' => 'modmgr@example.com',
            'password' => bcrypt('password'),
            'role' => 'moderator',
            'status' => 1,
        ]);

        $reader = User::create([
            'username' => 'plain_reader',
            'name' => 'Plain Reader',
            'email' => 'reader@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 1,
        ]);

        $author = User::create([
            'username' => 'story_author',
            'name' => 'Story Author',
            'email' => 'storyauthor@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
            'slug' => 'story-author',
        ]);

        return [$primaryAdmin, $moderator, $reader, $author];
    }

    public function test_role_change_requires_change_user_roles_while_normal_profile_update_works(): void
    {
        [$primaryAdmin, $moderator, $reader] = $this->seedUsers();

        // Moderator with manage_users=1 but change_user_roles=0 cannot change role via updateUser
        $this->actingAs($moderator)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'name' => 'Updated Reader Name',
                'role' => 'author',
            ])
            ->assertForbidden();

        $this->assertSame('user', $reader->fresh()->role);

        // Normal profile update keeping the same role works for moderator
        $this->actingAs($moderator)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'name' => 'Updated Reader Name',
                'role' => 'user',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('Updated Reader Name', $reader->fresh()->name);

        // Primary admin with change_user_roles=1 can change role
        $this->actingAs($primaryAdmin)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'name' => 'Converted Author',
                'role' => 'author',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('author', $reader->fresh()->role);
    }

    public function test_svg_avatar_is_rejected_and_safe_avatar_replaces_old_file(): void
    {
        [$primaryAdmin, , $reader] = $this->seedUsers();

        // SVG upload rejected
        $svgFile = UploadedFile::fake()->create('evil.svg', 10, 'image/svg+xml');
        $this->actingAs($primaryAdmin)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'avatar' => $svgFile,
            ])
            ->assertSessionHasErrors(['avatar']);

        // Valid PNG avatar upload succeeds
        $png1 = UploadedFile::fake()->image('avatar1.png', 100, 100);
        $this->actingAs($primaryAdmin)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'avatar' => $png1,
            ])
            ->assertRedirect(route('admin.users.index'));

        $firstAvatar = $reader->fresh()->avatar;
        $this->assertNotNull($firstAvatar);
        $this->assertTrue(File::exists(public_path($firstAvatar)));

        // Replacement PNG cleans up old avatar
        $png2 = UploadedFile::fake()->image('avatar2.png', 100, 100);
        $this->actingAs($primaryAdmin)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'avatar' => $png2,
            ])
            ->assertRedirect(route('admin.users.index'));

        $secondAvatar = $reader->fresh()->avatar;
        $this->assertNotSame($firstAvatar, $secondAvatar);
        $this->assertFalse(File::exists(public_path($firstAvatar)));
        $this->assertTrue(File::exists(public_path($secondAvatar)));

        // Cleanup uploaded test file
        File::delete(public_path($secondAvatar));
    }

    public function test_social_url_validation_rejects_unsafe_schemes_and_accepts_https(): void
    {
        [$primaryAdmin, , $reader] = $this->seedUsers();

        $this->actingAs($primaryAdmin)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'facebook_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors(['facebook_url']);

        $this->actingAs($primaryAdmin)
            ->put(route('admin.users.update', $reader), [
                'username' => $reader->username,
                'facebook_url' => 'https://facebook.com/tamilnovelshub',
                'youtube_url' => 'https://youtube.com/@tamilnovelshub',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('https://facebook.com/tamilnovelshub', $reader->fresh()->facebook_url);
    }

    public function test_user_deletion_safeguards_protect_self_primary_admin_admins_and_authors_with_posts(): void
    {
        [$primaryAdmin, $moderator, $reader, $author] = $this->seedUsers();

        $secondAdmin = User::create([
            'username' => 'second_admin',
            'name' => 'Second Admin',
            'email' => 'secondadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Drama',
            'name_slug' => 'drama',
            'parent_id' => 0,
        ]);

        Post::create([
            'lang_id' => 1,
            'title' => 'Author Protected Story',
            'title_slug' => 'author-protected-story',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
        ]);

        // Self-deletion blocked
        $this->actingAs($primaryAdmin)
            ->delete(route('admin.users.destroy', $primaryAdmin))
            ->assertSessionHas('error');
        $this->assertNotNull(User::find($primaryAdmin->id));

        // Primary Admin (id=1) deletion blocked even by second admin
        $this->actingAs($secondAdmin)
            ->delete(route('admin.users.destroy', $primaryAdmin))
            ->assertSessionHas('error');
        $this->assertNotNull(User::find(1));

        // Non-admin moderator cannot delete an admin account
        $this->actingAs($moderator)
            ->delete(route('admin.users.destroy', $secondAdmin))
            ->assertForbidden();
        $this->assertNotNull(User::find($secondAdmin->id));

        // User with authored posts cannot be deleted
        $this->actingAs($primaryAdmin)
            ->delete(route('admin.users.destroy', $author))
            ->assertSessionHas('error');
        $this->assertNotNull(User::find($author->id));

        // Author profile & story ownership remain intact
        $this->get(route('frontend.author.profile', $author->slug))
            ->assertOk()
            ->assertSee('Author Protected Story');

        // Eligible non-admin user without posts can be deleted
        $this->actingAs($primaryAdmin)
            ->delete(route('admin.users.destroy', $reader))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');
        $this->assertNull(User::find($reader->id));
    }
}
