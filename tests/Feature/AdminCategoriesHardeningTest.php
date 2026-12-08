<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoriesHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function seedUsers(): array
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 1,
            'manage_categories' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'add_post' => 1,
            'manage_all_posts' => 0,
            'manage_categories' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'user'], [
            'role_name' => 'User',
            'admin_panel_access' => 0,
            'add_post' => 0,
            'manage_all_posts' => 0,
            'manage_categories' => 0,
        ]);

        $admin = User::create([
            'username' => 'cat_admin',
            'name' => 'Cat Admin',
            'email' => 'catadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $author = User::create([
            'username' => 'cat_author',
            'name' => 'Cat Author',
            'email' => 'catauthor@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $reader = User::create([
            'username' => 'cat_reader',
            'name' => 'Cat Reader',
            'email' => 'catreader@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 1,
        ]);

        return [$admin, $author, $reader];
    }

    public function test_category_and_subcategory_crud_enforce_manage_categories_while_ajax_allows_authors(): void
    {
        [$admin, $author, $reader] = $this->seedUsers();

        $cat = Category::create([
            'lang_id' => 1,
            'name' => 'Romance',
            'name_slug' => 'romance',
            'parent_id' => 0,
            'color' => '#a855f7',
            'block_type' => 'block-1',
            'category_order' => 1,
            'show_on_menu' => 1,
            'show_at_homepage' => 1,
        ]);

        $sub = Category::create([
            'lang_id' => 1,
            'name' => 'Ongoing',
            'name_slug' => 'ongoing',
            'parent_id' => $cat->id,
            'color' => '#a855f7',
        ]);

        // Author without manage_categories receives 403 on CRUD endpoints
        $this->actingAs($author)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($author)->get(route('admin.categories.create'))->assertForbidden();
        $this->actingAs($author)->post(route('admin.categories.store'), ['name' => 'Blocked'])->assertForbidden();
        $this->actingAs($author)->get(route('admin.categories.edit', $cat))->assertForbidden();
        $this->actingAs($author)->put(route('admin.categories.update', $cat), ['name' => 'Blocked'])->assertForbidden();
        $this->actingAs($author)->delete(route('admin.categories.destroy', $cat))->assertForbidden();

        $this->actingAs($author)->get(route('admin.subcategories.index'))->assertForbidden();
        $this->actingAs($author)->get(route('admin.subcategories.create'))->assertForbidden();
        $this->actingAs($author)->post(route('admin.subcategories.store'), ['name' => 'Blocked'])->assertForbidden();
        $this->actingAs($author)->get(route('admin.subcategories.edit', $sub))->assertForbidden();
        $this->actingAs($author)->put(route('admin.subcategories.update', $sub), ['name' => 'Blocked'])->assertForbidden();

        // Reader without admin_panel_access receives 403
        $this->actingAs($reader)->get(route('admin.categories.index'))->assertForbidden();

        // Authorized Admin can access CRUD
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk()->assertSee('Romance');
        $this->actingAs($admin)->get(route('admin.subcategories.index'))->assertOk()->assertSee('Ongoing');

        // Read-only AJAX dropdown endpoints remain accessible to Author for Post forms
        $this->actingAs($author)->getJson(route('admin.categories.get_parent_categories', ['lang_id' => 1]))->assertOk();
        $this->actingAs($author)->getJson(route('admin.categories.get_subcategories', ['parent_id' => $cat->id]))->assertOk();
    }

    public function test_category_and_subcategory_deletion_blocks_attached_posts_and_children(): void
    {
        [$admin, $author] = $this->seedUsers();

        $parent = Category::create([
            'lang_id' => 1,
            'name' => 'Parent With Posts',
            'name_slug' => 'parent-with-posts',
            'parent_id' => 0,
            'color' => '#3b82f6',
        ]);

        $sub = Category::create([
            'lang_id' => 1,
            'name' => 'Sub With Posts',
            'name_slug' => 'sub-with-posts',
            'parent_id' => $parent->id,
            'color' => '#3b82f6',
        ]);

        $post = Post::create([
            'lang_id' => 1,
            'title' => 'Attached Story',
            'title_slug' => 'attached-story',
            'category_id' => $parent->id,
            'subcategory_id' => $sub->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
        ]);

        // Parent with subcategories cannot be deleted
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $parent))->assertSessionHas('error');
        $this->assertNotNull(Category::find($parent->id));

        // Subcategory with attached post cannot be deleted
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $sub))->assertSessionHas('error');
        $this->assertNotNull(Category::find($sub->id));

        // After detaching post, subcategory can be deleted, then parent can be deleted
        $post->delete();
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $sub))->assertSessionHas('success');
        $this->assertNull(Category::find($sub->id));

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $parent))->assertSessionHas('success');
        $this->assertNull(Category::find($parent->id));
    }

    public function test_subcategory_hierarchy_and_language_validation(): void
    {
        [$admin] = $this->seedUsers();

        $parentTa = Category::create([
            'lang_id' => 1,
            'name' => 'Tamil Parent',
            'name_slug' => 'tamil-parent',
            'parent_id' => 0,
            'color' => '#10b981',
        ]);

        $parentEn = Category::create([
            'lang_id' => 2,
            'name' => 'English Parent',
            'name_slug' => 'english-parent',
            'parent_id' => 0,
            'color' => '#10b981',
        ]);

        $subTa = Category::create([
            'lang_id' => 1,
            'name' => 'Tamil Sub',
            'name_slug' => 'tamil-sub',
            'parent_id' => $parentTa->id,
            'color' => '#10b981',
        ]);

        // Unsupported language rejected
        $this->actingAs($admin)
            ->post(route('admin.subcategories.store'), [
                'parent_id' => $parentTa->id,
                'name' => 'Bad Lang Sub',
                'lang_id' => 99,
            ])
            ->assertSessionHasErrors(['lang_id']);

        // Cross-language parent rejected
        $this->actingAs($admin)
            ->post(route('admin.subcategories.store'), [
                'parent_id' => $parentEn->id,
                'name' => 'Mismatch Sub',
                'lang_id' => 1,
            ])
            ->assertSessionHasErrors(['parent_id']);

        // Nested subcategory parent rejected
        $this->actingAs($admin)
            ->post(route('admin.subcategories.store'), [
                'parent_id' => $subTa->id,
                'name' => 'Deep Sub',
                'lang_id' => 1,
            ])
            ->assertSessionHasErrors(['parent_id']);

        // Self-parent rejected on update
        $this->actingAs($admin)
            ->put(route('admin.subcategories.update', $subTa), [
                'parent_id' => $subTa->id,
                'name' => 'Tamil Sub',
                'lang_id' => 1,
            ])
            ->assertSessionHasErrors(['parent_id']);
    }

    public function test_post_category_and_subcategory_relational_validation(): void
    {
        [, $author] = $this->seedUsers();

        $catA = Category::create([
            'lang_id' => 1,
            'name' => 'Cat A',
            'name_slug' => 'cat-a',
            'parent_id' => 0,
            'color' => '#8b5cf6',
        ]);

        $catB = Category::create([
            'lang_id' => 1,
            'name' => 'Cat B',
            'name_slug' => 'cat-b',
            'parent_id' => 0,
            'color' => '#ec4899',
        ]);

        $subOfB = Category::create([
            'lang_id' => 1,
            'name' => 'Sub B',
            'name_slug' => 'sub-b',
            'parent_id' => $catB->id,
            'color' => '#ec4899',
        ]);

        // Nonexistent category_id rejected
        $this->actingAs($author)
            ->post(route('admin.posts.store'), [
                'post_type' => 'article',
                'title' => 'Bad Cat Post',
                'category_id' => 99999,
                'content' => '<p>Body</p>',
            ])
            ->assertSessionHasErrors(['category_id']);

        // Nonexistent subcategory_id rejected
        $this->actingAs($author)
            ->post(route('admin.posts.store'), [
                'post_type' => 'article',
                'title' => 'Bad Sub Post',
                'category_id' => $catA->id,
                'subcategory_id' => 99999,
                'content' => '<p>Body</p>',
            ])
            ->assertSessionHasErrors(['subcategory_id']);

        // Subcategory belonging to another parent rejected
        $this->actingAs($author)
            ->post(route('admin.posts.store'), [
                'post_type' => 'article',
                'title' => 'Mismatched Sub Post',
                'category_id' => $catA->id,
                'subcategory_id' => $subOfB->id,
                'content' => '<p>Body</p>',
            ])
            ->assertSessionHasErrors(['subcategory_id']);

        // Valid category/subcategory succeeds
        $this->actingAs($author)
            ->post(route('admin.posts.store'), [
                'post_type' => 'article',
                'title' => 'Valid Cat Sub Post',
                'category_id' => $catB->id,
                'subcategory_id' => $subOfB->id,
                'content' => '<p>Body</p>',
            ])
            ->assertRedirect(route('admin.posts.index'));

        // Nullable category works
        $this->actingAs($author)
            ->post(route('admin.posts.store'), [
                'post_type' => 'article',
                'title' => 'Uncategorized Post',
                'content' => '<p>Body</p>',
            ])
            ->assertRedirect(route('admin.posts.index'));
    }
}
