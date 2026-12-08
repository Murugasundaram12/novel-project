<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPostsManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function seedUsersAndCategory(): array
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 1,
            'manage_own_posts' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 0,
            'manage_own_posts' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'moderator'], [
            'role_name' => 'Moderator',
            'admin_panel_access' => 1,
            'add_post' => 0,
            'manage_all_posts' => 1,
            'manage_own_posts' => 0,
        ]);

        $admin = User::create([
            'username' => 'post_admin',
            'name' => 'Post Admin',
            'email' => 'postadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $authorA = User::create([
            'username' => 'post_author_a',
            'name' => 'Author A',
            'email' => 'authora@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $authorB = User::create([
            'username' => 'post_author_b',
            'name' => 'Author B',
            'email' => 'authorb@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $moderatorNoAdd = User::create([
            'username' => 'mod_noadd',
            'name' => 'Mod NoAdd',
            'email' => 'modnoadd@example.com',
            'password' => bcrypt('password'),
            'role' => 'moderator',
            'status' => 1,
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Drama',
            'name_slug' => 'drama',
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);

        return [$admin, $authorA, $authorB, $moderatorNoAdd, $category];
    }

    protected function makePost(User $owner, Category $category, string $title, array $overrides = []): Post
    {
        return Post::create(array_merge([
            'lang_id' => 1,
            'title' => $title,
            'title_slug' => \Illuminate\Support\Str::slug($title) . '-' . uniqid(),
            'category_id' => $category->id,
            'user_id' => $owner->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Body</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'is_featured' => 0,
            'is_slider' => 0,
            'date_published' => now(),
        ], $overrides));
    }

    public function test_lifecycle_filters_and_add_post_permission_checks(): void
    {
        [$admin, $authorA, , $moderatorNoAdd, $category] = $this->seedUsersAndCategory();

        $this->makePost($authorA, $category, 'Published Story', ['status' => 1, 'visibility' => 1, 'is_scheduled' => 0]);
        $this->makePost($authorA, $category, 'Pending Story', ['status' => 1, 'visibility' => 0, 'is_scheduled' => 0]);
        $this->makePost($authorA, $category, 'Draft Story', ['status' => 0, 'visibility' => 1, 'is_scheduled' => 0]);
        $this->makePost($authorA, $category, 'Scheduled Story', ['status' => 1, 'visibility' => 1, 'is_scheduled' => 1, 'date_published' => now()->addDay()]);
        $this->makePost($authorA, $category, 'Featured Story', ['status' => 1, 'visibility' => 1, 'is_scheduled' => 0, 'is_featured' => 1]);
        $this->makePost($authorA, $category, 'Slider Story', ['status' => 1, 'visibility' => 1, 'is_scheduled' => 0, 'is_slider' => 1]);

        // Published filter excludes future scheduled, pending, and drafts
        $this->actingAs($admin)->get(route('admin.posts.index', ['filter' => 'published']))
            ->assertOk()
            ->assertSee('Published Story')
            ->assertDontSee('Scheduled Story')
            ->assertDontSee('Pending Story')
            ->assertDontSee('Draft Story');

        $this->actingAs($admin)->get(route('admin.posts.index', ['filter' => 'pending']))
            ->assertOk()
            ->assertSee('Pending Story')
            ->assertDontSee('Published Story');

        $this->actingAs($admin)->get(route('admin.posts.index', ['filter' => 'drafts']))
            ->assertOk()
            ->assertSee('Draft Story')
            ->assertDontSee('Published Story');

        $this->actingAs($admin)->get(route('admin.posts.index', ['filter' => 'scheduled']))
            ->assertOk()
            ->assertSee('Scheduled Story')
            ->assertDontSee('Published Story');

        $this->actingAs($admin)->get(route('admin.posts.index', ['filter' => 'featured']))
            ->assertOk()
            ->assertSee('Featured Story')
            ->assertDontSee('Slider Story');

        $this->actingAs($admin)->get(route('admin.posts.index', ['filter' => 'slider']))
            ->assertOk()
            ->assertSee('Slider Story')
            ->assertDontSee('Featured Story');

        // add_post permission enforced on format & create routes
        $this->actingAs($moderatorNoAdd)->get(route('admin.posts.format'))->assertForbidden();
        $this->actingAs($moderatorNoAdd)->get(route('admin.posts.create'))->assertForbidden();
    }

    public function test_author_cannot_self_approve_or_self_promote_and_cannot_touch_others_posts(): void
    {
        [$admin, $authorA, $authorB, , $category] = $this->seedUsersAndCategory();

        // Author attempts to create post with is_featured=1 and is_slider=1 -> stripped
        $this->actingAs($authorA)
            ->post(route('admin.posts.store'), [
                'post_type' => 'article',
                'title' => 'Author Promo Attempt',
                'category_id' => $category->id,
                'content' => '<p>Body</p>',
                'is_featured' => 1,
                'is_slider' => 1,
                'is_breaking' => 1,
                'is_recommended' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $created = Post::where('title', 'Author Promo Attempt')->firstOrFail();
        $this->assertFalse((bool) $created->is_featured);
        $this->assertFalse((bool) $created->is_slider);
        $this->assertFalse((bool) $created->is_recommended);

        // Pending post belonging to Author A cannot be self-approved via update or approve route
        $pending = $this->makePost($authorA, $category, 'Author Pending', ['status' => 1, 'visibility' => 0]);

        $this->actingAs($authorA)
            ->post(route('admin.posts.approve', $pending))
            ->assertForbidden();

        $this->actingAs($authorA)
            ->post(route('admin.posts.toggle_flag', $pending), ['flag' => 'is_featured'])
            ->assertForbidden();

        $this->actingAs($authorA)
            ->put(route('admin.posts.update', $pending), [
                'title' => 'Author Pending Updated',
                'visibility' => 1,
                'is_featured' => 1,
                'is_slider' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $pending->refresh();
        $this->assertFalse((bool) $pending->visibility);
        $this->assertFalse((bool) $pending->is_featured);
        $this->assertFalse((bool) $pending->is_slider);

        // Author A cannot edit or delete Author B's post
        $postB = $this->makePost($authorB, $category, 'Author B Story');
        $this->actingAs($authorA)->get(route('admin.posts.edit', $postB))->assertForbidden();
        $this->actingAs($authorA)->delete(route('admin.posts.destroy', $postB))->assertForbidden();

        // Admin CAN approve and toggle featured
        $this->actingAs($admin)->post(route('admin.posts.approve', $pending))->assertSessionHas('success');
        $this->assertTrue((bool) $pending->fresh()->visibility);

        $this->actingAs($admin)->post(route('admin.posts.toggle_flag', $pending), ['flag' => 'is_featured'])->assertSessionHas('success');
        $this->assertTrue((bool) $pending->fresh()->is_featured);

        // Author CAN publish own draft
        $draft = $this->makePost($authorA, $category, 'Author Draft', ['status' => 0]);
        $this->actingAs($authorA)->post(route('admin.posts.publish', $draft))->assertSessionHas('success');
        $this->assertEquals(1, (int) $draft->fresh()->status);
    }

    public function test_bulk_approve_and_bulk_delete_enforce_authorization_and_prevent_partial_deletes(): void
    {
        [$admin, $authorA, $authorB, , $category] = $this->seedUsersAndCategory();

        $pendingA = $this->makePost($authorA, $category, 'Pending A', ['status' => 1, 'visibility' => 0]);
        $pendingB = $this->makePost($authorB, $category, 'Pending B', ['status' => 1, 'visibility' => 0]);

        // Author cannot bulk approve
        $this->actingAs($authorA)
            ->post(route('admin.posts.bulk_action'), [
                'action' => 'approve',
                'post_ids' => [$pendingA->id],
            ])
            ->assertForbidden();

        // Mixed-author bulk delete by Author A is blocked with zero partial deletes
        $this->actingAs($authorA)
            ->post(route('admin.posts.bulk_action'), [
                'action' => 'delete',
                'post_ids' => [$pendingA->id, $pendingB->id],
            ])
            ->assertForbidden();

        $this->assertNotNull(Post::find($pendingA->id));
        $this->assertNotNull(Post::find($pendingB->id));

        // Invalid IDs rejected
        $this->actingAs($admin)
            ->post(route('admin.posts.bulk_action'), [
                'action' => 'approve',
                'post_ids' => [999999],
            ])
            ->assertSessionHasErrors(['post_ids.0']);

        // Admin bulk approve succeeds
        $this->actingAs($admin)
            ->post(route('admin.posts.bulk_action'), [
                'action' => 'approve',
                'post_ids' => [$pendingA->id, $pendingB->id],
            ])
            ->assertSessionHas('success');

        $this->assertTrue((bool) $pendingA->fresh()->visibility);
        $this->assertTrue((bool) $pendingB->fresh()->visibility);

        // Author A can bulk delete own post
        $this->actingAs($authorA)
            ->post(route('admin.posts.bulk_action'), [
                'action' => 'delete',
                'post_ids' => [$pendingA->id],
            ])
            ->assertSessionHas('success');

        $this->assertNull(Post::find($pendingA->id));
    }
}
