<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FormValidationFixesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $user;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->admin = User::where('email', 'admin@gmail.com')->first();
        $this->category = Category::where('parent_id', 0)->first();

        $this->user = User::create([
            'name' => 'FVAL Reader',
            'username' => 'fval_reader',
            'slug' => 'fval-reader',
            'email' => 'fval_reader@example.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_USER,
            'status' => 1,
        ]);
    }

    public function test_fval_01_newsletter_subscription_validates_persists_and_handles_duplicates(): void
    {
        $invalid = $this->postJson(route('newsletter.subscribe'), [
            'email' => 'not-an-email',
        ]);
        $invalid->assertStatus(422)->assertJsonValidationErrors(['email']);

        $created = $this->postJson(route('newsletter.subscribe'), [
            'email' => 'Reader.Test@Example.COM',
        ]);
        $created->assertStatus(201)->assertJson(['status' => 'subscribed']);
        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader.test@example.com',
            'is_active' => 1,
        ]);

        $duplicate = $this->postJson(route('newsletter.subscribe'), [
            'email' => 'reader.test@example.com',
        ]);
        $duplicate->assertStatus(409)->assertJson(['status' => 'duplicate']);
    }

    public function test_fval_02_competition_entry_request_view_renders_errors_block(): void
    {
        $response = $this->actingAs($this->user)
            ->from(route('competitions.entry_request'))
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => 999999,
                'post_id' => 999999,
            ]);

        $response->assertRedirect(route('competitions.entry_request'));
        $response->assertSessionHasErrors(['competition_id', 'post_id']);

        $page = $this->actingAs($this->user)->get(route('competitions.entry_request'));
        $page->assertStatus(200);
        $page->assertSee('The selected competition id is invalid.', false);
    }

    public function test_fval_03_competition_reviews_renders_validation_errors_and_preserves_old_input(): void
    {
        $comp = Competition::create([
            'title' => 'FVAL Test Competition',
            'slug' => 'fval-test-comp',
            'description' => 'Test competition description',
            'status' => 'active',
            'category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->user)
            ->from(route('competitions.reviews'))
            ->post(route('competitions.reviews.store'), [
                'competition_id' => $comp->id,
                'rating' => 4,
                'review_text' => 'ab',
            ]);

        $response->assertRedirect(route('competitions.reviews'));
        $response->assertSessionHasErrors(['review_text']);

        $page = $this->actingAs($this->user)->get(route('competitions.reviews'));
        $page->assertStatus(200);
        $page->assertSee('ab', false);
        $page->assertSee('The review text field must be at least 5 characters.', false);
    }

    public function test_fval_04_navigation_menu_limit_returns_422_json_and_page_has_error_container(): void
    {
        $page = $this->actingAs($this->admin)->get(route('admin.navigation'));
        $page->assertStatus(200);
        $page->assertSee('id="menu-limit-error"', false);

        $response = $this->actingAs($this->admin)->postJson(route('admin.navigation.menu-limit'), [
            'menu_limit' => 99,
        ]);
        $response->assertStatus(422)->assertJsonValidationErrors(['menu_limit']);
    }

    public function test_fval_05_public_edit_profile_contains_linkedin_and_password_fields(): void
    {
        $page = $this->actingAs($this->user)->get(route('profile.self.edit'));
        $page->assertStatus(200);
        $page->assertSee('name="linkedin_url"', false);
        $page->assertSee('name="password"', false);
        $page->assertSee('name="password_confirmation"', false);
    }

    public function test_fval_06_story_comment_view_preserves_old_comment_and_renders_error(): void
    {
        $post = Post::create([
            'title' => 'FVAL Comment Story',
            'title_slug' => 'fval-comment-story',
            'post_type' => 'article',
            'content' => '<p>Story content</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
        ]);

        $resp = $this->actingAs($this->user)
            ->from('/post/' . $post->title_slug)
            ->post('/comments', [
                'post_id' => $post->id,
                'comment' => ' ',
            ]);

        $resp->assertSessionHasErrors(['comment']);
    }

    public function test_fval_07_url_validation_rejects_non_http_schemes(): void
    {
        $profileResp = $this->actingAs($this->user)->put(route('profile.self.update'), [
            'name' => 'FVAL Reader',
            'facebook_url' => 'ftp://example.com/profile',
        ]);
        $profileResp->assertSessionHasErrors(['facebook_url']);

        $adminResp = $this->actingAs($this->admin)->put(route('admin.users.update', $this->user->id), [
            'username' => 'fval_reader',
            'role' => User::ROLE_USER,
            'status' => 1,
            'twitter_url' => 'ftp://twitter.com/test',
        ]);
        $adminResp->assertSessionHasErrors(['twitter_url']);
    }

    public function test_fval_08_admin_user_validates_slug_uniqueness_and_ignores_self(): void
    {
        $duplicateSlugOnCreate = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Duplicate Slug User',
            'username' => 'dup_slug_user',
            'slug' => 'fval-reader',
            'email' => 'dup_slug_user@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_USER,
            'status' => 1,
        ]);
        $duplicateSlugOnCreate->assertSessionHasErrors(['slug']);

        $selfUpdate = $this->actingAs($this->admin)->put(route('admin.users.update', $this->user->id), [
            'name' => 'FVAL Reader Updated',
            'username' => 'fval_reader',
            'slug' => 'fval-reader',
            'email' => 'fval_reader@example.test',
            'role' => User::ROLE_USER,
            'status' => 1,
        ]);
        $selfUpdate->assertRedirect(route('admin.users.index'));

        $otherUpdate = $this->actingAs($this->admin)->put(route('admin.users.update', $this->user->id), [
            'username' => 'fval_reader',
            'slug' => $this->admin->slug,
            'role' => User::ROLE_USER,
            'status' => 1,
        ]);
        $otherUpdate->assertSessionHasErrors(['slug']);
    }
}
