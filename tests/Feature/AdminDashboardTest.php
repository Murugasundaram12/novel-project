<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\GeneralSetting;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function seedRoles(): void
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 1,
            'manage_own_posts' => 1,
            'manage_users' => 1,
            'manage_comments' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 0,
            'manage_own_posts' => 1,
            'manage_users' => 0,
            'manage_comments' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'user'], [
            'role_name' => 'User',
            'admin_panel_access' => 0,
            'add_post' => 0,
            'manage_all_posts' => 0,
            'manage_own_posts' => 0,
            'manage_users' => 0,
            'manage_comments' => 0,
        ]);
    }

    protected function createUser(string $role, string $suffix): User
    {
        return User::create([
            'username' => "{$role}_{$suffix}",
            'name' => ucfirst($role) . " {$suffix}",
            'email' => "{$role}_{$suffix}@example.com",
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => 1,
        ]);
    }

    protected function createPostFor(User $owner, Category $category, array $overrides = []): Post
    {
        return Post::create(array_merge([
            'lang_id' => 1,
            'title' => 'Story ' . uniqid(),
            'title_slug' => 'story-' . uniqid(),
            'category_id' => $category->id,
            'user_id' => $owner->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Body</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ], $overrides));
    }

    public function test_guest_is_redirected_and_regular_user_is_forbidden(): void
    {
        $this->seedRoles();
        $reader = $this->createUser('user', '1');

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs($reader)->get('/admin')->assertForbidden();
    }

    public function test_admin_sees_all_four_post_counts_and_author_sees_only_own_counts(): void
    {
        $this->seedRoles();
        $admin = $this->createUser('admin', 'main');
        $authorA = $this->createUser('author', 'a');
        $authorB = $this->createUser('author', 'b');

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Novel',
            'name_slug' => 'novel',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);

        // Author A: 2 published, 1 pending, 1 draft, 1 scheduled
        $this->createPostFor($authorA, $category, ['status' => 1, 'visibility' => 1, 'is_scheduled' => 0]);
        $this->createPostFor($authorA, $category, ['status' => 1, 'visibility' => 1, 'is_scheduled' => 0]);
        $this->createPostFor($authorA, $category, ['status' => 1, 'visibility' => 0, 'is_scheduled' => 0]);
        $this->createPostFor($authorA, $category, ['status' => 0, 'visibility' => 1, 'is_scheduled' => 0]);
        $this->createPostFor($authorA, $category, ['status' => 1, 'visibility' => 1, 'is_scheduled' => 1, 'date_published' => now()->addDay()]);

        // Author B: 1 published, 2 pending, 1 draft, 1 scheduled
        $this->createPostFor($authorB, $category, ['status' => 1, 'visibility' => 1, 'is_scheduled' => 0]);
        $this->createPostFor($authorB, $category, ['status' => 1, 'visibility' => 0, 'is_scheduled' => 0]);
        $this->createPostFor($authorB, $category, ['status' => 1, 'visibility' => 0, 'is_scheduled' => 0]);
        $this->createPostFor($authorB, $category, ['status' => 0, 'visibility' => 0, 'is_scheduled' => 0]);
        $this->createPostFor($authorB, $category, ['status' => 1, 'visibility' => 0, 'is_scheduled' => 1, 'date_published' => now()->addDays(2)]);

        // Admin sees combined totals: 3 published, 3 pending, 2 drafts, 2 scheduled
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('publishedPostsCount', 3)
            ->assertViewHas('pendingPostsCount', 3)
            ->assertViewHas('draftPostsCount', 2)
            ->assertViewHas('scheduledPostsCount', 2);

        // Author A sees only own counts: 2 published, 1 pending, 1 draft, 1 scheduled
        $this->actingAs($authorA)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('publishedPostsCount', 2)
            ->assertViewHas('pendingPostsCount', 1)
            ->assertViewHas('draftPostsCount', 1)
            ->assertViewHas('scheduledPostsCount', 1);
    }

    public function test_comments_widget_respects_approval_setting_ordering_limit_and_missing_relations(): void
    {
        $this->seedRoles();
        $admin = $this->createUser('admin', 'comments');
        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Fiction',
            'name_slug' => 'fiction',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);
        $post = $this->createPostFor($admin, $category);

        // Create 6 pending comments and 6 approved comments
        for ($i = 1; $i <= 6; $i++) {
            Comment::create([
                'parent_id' => 0,
                'post_id' => $i === 6 ? 999999 : $post->id, // 6th comment has missing post
                'user_id' => $i === 6 ? null : $admin->id,
                'name' => "Pending Guest {$i}",
                'email' => "p{$i}@example.com",
                'comment' => "Pending body {$i}",
                'status' => 0,
            ]);

            Comment::create([
                'parent_id' => 0,
                'post_id' => $post->id,
                'user_id' => $admin->id,
                'name' => "Approved Guest {$i}",
                'email' => "a{$i}@example.com",
                'comment' => "Approved body {$i}",
                'status' => 1,
            ]);
        }

        // Approval enabled -> Pending Comments widget shows latest 5 (6..2), excludes 1, handles missing post cleanly
        GeneralSetting::query()->updateOrCreate(['id' => 1], ['comment_approval_system' => 1]);
        $pendingResp = $this->actingAs($admin)->get(route('dashboard'));
        $pendingResp->assertOk()
            ->assertSee('Pending Comments')
            ->assertSee('Pending body 6')
            ->assertSee('Unavailable Post')
            ->assertSee('Pending body 2')
            ->assertDontSee('Pending body 1');

        // Approval disabled -> Approved Comments widget shows latest 5 (6..2), excludes 1
        GeneralSetting::query()->updateOrCreate(['id' => 1], ['comment_approval_system' => 0]);
        $approvedResp = $this->actingAs($admin)->get(route('dashboard'));
        $approvedResp->assertOk()
            ->assertSee('Approved Comments')
            ->assertSee('Approved body 6')
            ->assertSee('Approved body 2')
            ->assertDontSee('Approved body 1');
    }

    public function test_latest_five_users_widget_and_server_side_widget_authorization(): void
    {
        $this->seedRoles();
        $oldestUser = $this->createUser('user', 'oldest');
        $author = $this->createUser('author', 'widget');
        $u3 = $this->createUser('user', 'three');
        $u4 = $this->createUser('user', 'four');
        $u5 = $this->createUser('user', 'five');
        $u6 = $this->createUser('user', 'six');
        $admin = $this->createUser('admin', 'latest');

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Drama',
            'name_slug' => 'drama',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);
        $post = $this->createPostFor($author, $category);
        Comment::create([
            'parent_id' => 0,
            'post_id' => $post->id,
            'user_id' => $author->id,
            'name' => 'Secret Pending Commenter',
            'email' => 'secret@example.com',
            'comment' => 'Hidden comment text',
            'status' => 0,
        ]);

        // Admin sees latest 5 users (admin, u6, u5, u4, u3) and does not see oldestUser
        $adminResp = $this->actingAs($admin)->get(route('dashboard'));
        $adminResp->assertOk()
            ->assertSee('Latest Registered Users')
            ->assertSee($admin->name)
            ->assertSee($u6->name)
            ->assertSee($u3->name)
            ->assertDontSee($oldestUser->name);

        // Author without manage_comments and manage_users does not receive widget data server-side
        $authorResp = $this->actingAs($author)->get(route('dashboard'));
        $authorResp->assertOk()
            ->assertViewHas('canManageComments', false)
            ->assertViewHas('canManageUsers', false)
            ->assertViewHas('latestComments', fn ($c) => $c->isEmpty())
            ->assertViewHas('latestUsers', fn ($u) => $u->isEmpty())
            ->assertDontSee('Hidden comment text')
            ->assertDontSee('Latest Registered Users');
    }

    public function test_empty_dashboard_renders_clean_empty_states(): void
    {
        $this->seedRoles();
        $admin = $this->createUser('admin', 'empty');
        GeneralSetting::query()->updateOrCreate(['id' => 1], ['comment_approval_system' => 1]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Admin Dashboard')
            ->assertSee('No pending comments.')
            ->assertViewHas('publishedPostsCount', 0)
            ->assertViewHas('pendingPostsCount', 0)
            ->assertViewHas('draftPostsCount', 0)
            ->assertViewHas('scheduledPostsCount', 0);
    }
}
