<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorySystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->admin = User::where('email', 'admin@gmail.com')->first();
    }

    public function test_categories_admin_index_loads_successfully()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.categories.index'));
        $response->assertStatus(200);
        $response->assertSee('Categories');
    }

    public function test_subcategories_admin_index_loads_successfully()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.subcategories.index'));
        $response->assertStatus(200);
        $response->assertSee('Subcategories');
    }

    public function test_category_create_and_edit_forms_show_visual_block_previews()
    {
        $category = Category::where('parent_id', 0)->firstOrFail();
        $category->update(['block_type' => 'block-4']);

        foreach ([
            route('admin.categories.create') => 'block-1',
            route('admin.categories.edit', $category->id) => 'block-4',
        ] as $url => $selectedBlock) {
            $response = $this->actingAs($this->admin)->get($url);

            $response->assertOk()
                ->assertSee('Category Block Style')
                ->assertSee('data-block-preview="block-1"', false)
                ->assertSee('data-block-preview="block-2"', false)
                ->assertSee('data-block-preview="block-3"', false)
                ->assertSee('data-block-preview="block-4"', false)
                ->assertSee('data-block-preview="block-5"', false)
                ->assertSee('value="' . $selectedBlock . '"', false)
                ->assertSee('checked', false);
        }
    }

    public function test_guest_sees_login_and_register_links_and_admin_categories_in_public_header()
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertDontSee('header-theme-btn', false);
        $response->assertSee('floating-theme-btn', false);
        $response->assertSee('header-lang-btn', false);
        $response->assertSee('main-search-input', false);
        $response->assertSee('Login');
        $response->assertSee('Register');
        $response->assertDontSee('Admin Panel');
        $response->assertSee('தொடர்கதைகள்');
        $response->assertSee('ஆன் கோயிங் கதைகள்');
    }

    public function test_authenticated_admin_sees_admin_links_in_public_header()
    {
        $response = $this->actingAs($this->admin)->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Admin Panel');
        $response->assertSee('Logout');
        $response->assertDontSee('Register');
    }

    public function test_create_parent_category_and_auto_slug()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'புதிய அறிவியல் நாவல்கள்',
            'color' => '#10b981',
            'block_type' => 'block-2',
            'category_order' => 10,
            'show_on_menu' => 1,
            'show_at_homepage' => 1,
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'name' => 'புதிய அறிவியல் நாவல்கள்',
            'parent_id' => 0,
            'color' => '#10b981',
            'block_type' => 'block-2',
        ]);
    }

    public function test_create_subcategory_inherits_parent_color()
    {
        $parent = Category::where('parent_id', 0)->first();

        $response = $this->actingAs($this->admin)->post(route('admin.subcategories.store'), [
            'parent_id' => $parent->id,
            'name' => 'புதிய துணைப் பிரிவு',
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $response->assertRedirect(route('admin.subcategories.index'));
        $this->assertDatabaseHas('categories', [
            'name' => 'புதிய துணைப் பிரிவு',
            'parent_id' => $parent->id,
            'color' => $parent->color,
        ]);
    }

    public function test_parent_cannot_be_deleted_if_has_subcategories()
    {
        $parentWithKids = Category::where('parent_id', 0)
            ->whereHas('subcategories')
            ->first();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $parentWithKids->id));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $parentWithKids->id]);
    }

    public function test_frontend_category_page_renders()
    {
        $parent = Category::where('parent_id', 0)
            ->whereHas('subcategories', fn ($query) => $query->where('show_on_menu', true))
            ->firstOrFail();
        $subcategory = $parent->subcategories()->where('show_on_menu', true)->firstOrFail();

        $response = $this->get('/category/' . $parent->name_slug);
        $response->assertStatus(200);
        $response->assertSee($parent->name);
        $response->assertSee(route('frontend.subcategory', [$parent->name_slug, $subcategory->name_slug]), false);
        $response->assertDontSee('header-theme-btn', false);
        $response->assertSee('floating-theme-btn', false);
        $response->assertSee('header-lang-btn', false);
        $response->assertSee('main-search-input', false);
        $response->assertSee('floating-theme-popover', false);

        $this->get(route('frontend.subcategory', [$parent->name_slug, $subcategory->name_slug]))
            ->assertOk()
            ->assertSee($subcategory->name);
    }

    public function test_frontend_category_page_uses_selected_block_layout()
    {
        $category = Category::where('parent_id', 0)->firstOrFail();

        foreach (['block-1', 'block-2', 'block-3', 'block-4', 'block-5'] as $blockType) {
            $category->update(['block_type' => $blockType]);

            $this->get(route('frontend.category', $category->name_slug))
                ->assertOk()
                ->assertSee('data-block-type="' . $blockType . '"', false)
                ->assertSee('category-novels-layout--' . $blockType, false);
        }
    }

    public function test_frontend_category_page_falls_back_to_grid_for_unknown_block_type()
    {
        $category = Category::where('parent_id', 0)->firstOrFail();
        $category->update(['block_type' => null]);

        $this->get(route('frontend.category', $category->name_slug))
            ->assertOk()
            ->assertSee('data-block-type="block-2"', false);
    }

    public function test_block_five_uses_featured_card_above_compact_cards()
    {
        $category = Category::where('parent_id', 0)->firstOrFail();
        $category->update(['block_type' => 'block-5']);
        Post::create([
            'title' => 'Featured layout story',
            'title_slug' => 'featured-layout-story',
            'post_type' => 'article',
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
            'visibility' => 1,
        ]);

        $this->get(route('frontend.category', $category->name_slug))
            ->assertOk()
            ->assertSee('category-novels-layout--block-5', false)
            ->assertSee('category-novel-card--featured', false)
            ->assertSee('Featured Collection');
    }
}
