<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class E2EAuditDefectFixesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $moderator;
    protected User $author;
    protected User $reader;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 1]);
        $this->moderator = User::factory()->create(['role' => User::ROLE_MODERATOR, 'status' => 1]);
        $this->author = User::factory()->create(['role' => User::ROLE_AUTHOR, 'status' => 1]);
        $this->reader = User::factory()->create([
            'role' => User::ROLE_USER,
            'username' => 'e2e_reader_test',
            'status' => 1,
            'password' => Hash::make('SecretPass123!'),
        ]);
    }

    public function test_e2e_def_01_subcategory_parent_dropdown_filters_by_language_and_validates_backend(): void
    {
        $taParent = Category::create([
            'lang_id' => 1,
            'name' => 'Tamil Parent',
            'name_slug' => 'tamil-parent',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $enParent = Category::create([
            'lang_id' => 2,
            'name' => 'English Parent',
            'name_slug' => 'english-parent',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.subcategories.create'))
            ->assertOk()
            ->assertSee('loadParentCategories', false)
            ->assertSee('Tamil Parent')
            ->assertDontSee('English Parent');

        $this->actingAs($this->admin)
            ->get(route('admin.categories.get_parent_categories', ['lang_id' => 2]))
            ->assertOk()
            ->assertJsonFragment(['id' => $enParent->id, 'name' => 'English Parent'])
            ->assertJsonMissing(['id' => $taParent->id]);

        // Valid English subcategory under English parent succeeds
        $this->actingAs($this->admin)
            ->post(route('admin.subcategories.store'), [
                'parent_id' => $enParent->id,
                'lang_id' => 2,
                'name' => 'English Child',
            ])
            ->assertRedirect(route('admin.subcategories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'English Child',
            'parent_id' => $enParent->id,
            'lang_id' => 2,
        ]);

        // Cross-language mismatch is rejected
        $this->actingAs($this->admin)
            ->from(route('admin.subcategories.create'))
            ->post(route('admin.subcategories.store'), [
                'parent_id' => $taParent->id,
                'lang_id' => 2,
                'name' => 'Mismatched Child',
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_e2e_def_02_login_page_and_error_do_not_expose_demo_credentials(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('admin123')
            ->assertDontSee('value="admin@gmail.com"', false);

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => $this->reader->email,
            'password' => 'WrongPassword!',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $errorMsg = session('errors')->first('email');
        $this->assertSame('Invalid email or password.', $errorMsg);
        $this->assertStringNotContainsString('admin123', $errorMsg);
        $this->assertStringNotContainsString('admin@gmail.com', $errorMsg);
    }

    public function test_e2e_def_03_authenticated_admin_responses_include_no_store_cache_headers(): void
    {
        $adminRes = $this->actingAs($this->admin)->get(route('dashboard'));
        $adminRes->assertOk();
        $cacheControl = (string) $adminRes->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $this->assertSame('no-cache', $adminRes->headers->get('Pragma'));

        $publicRes = $this->get(route('home'));
        $publicRes->assertOk();
        $this->assertStringNotContainsString('no-store', (string) $publicRes->headers->get('Cache-Control'));
    }

    public function test_e2e_def_04_admin_profile_shows_actual_role_badge_and_redirects_appropriately(): void
    {
        $this->actingAs($this->author)
            ->get('/admin/profile')
            ->assertOk()
            ->assertSee('Author')
            ->assertDontSee('Super Admin');

        $this->actingAs($this->moderator)
            ->get('/admin/profile')
            ->assertOk()
            ->assertSee('Moderator')
            ->assertDontSee('Super Admin');

        $this->actingAs($this->author)
            ->put('/admin/profile', [
                'email' => 'author_updated@example.test',
            ])
            ->assertRedirect(url('/admin/profile'));

        $this->actingAs($this->reader)
            ->put('/admin/profile', [
                'email' => 'reader_updated@example.test',
            ])
            ->assertForbidden();
    }

    public function test_e2e_def_05_moderator_role_dropdown_is_disabled_in_ui_and_blocked_on_backend(): void
    {
        $editHtml = $this->actingAs($this->moderator)
            ->get(route('admin.users.edit', $this->reader->id))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/<select name="role"[^>]*disabled/', $editHtml);
        $this->assertStringContainsString('<input type="hidden" name="role" value="user">', $editHtml);

        $this->actingAs($this->moderator)
            ->put(route('admin.users.update', $this->reader->id), [
                'name' => $this->reader->name,
                'username' => $this->reader->username,
                'email' => $this->reader->email,
                'role' => User::ROLE_AUTHOR,
                'status' => 1,
            ])
            ->assertForbidden();
    }

    public function test_e2e_def_06_post_create_and_edit_use_debounced_validated_image_url_preview(): void
    {
        $cat = Category::create([
            'lang_id' => 1,
            'name' => 'Test Cat',
            'name_slug' => 'test-cat',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $post = Post::create([
            'lang_id' => 1,
            'title' => 'Image Preview Post',
            'title_slug' => 'image-preview-post',
            'category_id' => $cat->id,
            'user_id' => $this->admin->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.posts.create', ['type' => 'article']))
            ->assertOk()
            ->assertSee('isValidHttpImageUrl', false)
            ->assertSee('@blur="onUrlBlur()"', false)
            ->assertSee('Invalid or unreachable image URL.');

        $this->actingAs($this->admin)
            ->get(route('admin.posts.edit', $post->id))
            ->assertOk()
            ->assertSee('isValidHttpImageUrl', false)
            ->assertSee('@blur="onUrlBlur()"', false)
            ->assertSee('Invalid or unreachable image URL.');
    }
}
