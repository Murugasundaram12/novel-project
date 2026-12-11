<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GlobalFormValidationUITest extends TestCase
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
            'name' => 'UI Validation Reader',
            'username' => 'ui_val_reader',
            'slug' => 'ui-val-reader',
            'email' => 'ui_val_reader@example.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_USER,
            'status' => 1,
        ]);
    }

    public function test_frontend_and_auth_pages_load_global_form_validation_engine(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('js/form-validation.js', false);
        $this->get('/contact')->assertStatus(200)->assertSee('js/form-validation.js', false);
        $this->get('/admin/login')->assertStatus(200)->assertSee('js/form-validation.js', false);
        $this->get('/signup')->assertStatus(200)->assertSee('js/form-validation.js', false);
        $this->actingAs($this->user)->get(route('competitions.entry_request'))->assertStatus(200)->assertSee('js/form-validation.js', false);
        $this->actingAs($this->user)->get(route('discussions.index'))->assertStatus(200)->assertSee('js/form-validation.js', false);
    }

    public function test_server_validation_renders_inline_nv_field_error_above_frontend_inputs(): void
    {
        $contactResp = $this->from(route('contact.show'))->post(route('contact.store'), [
            'name' => '',
            'email' => 'bad-email',
            'message' => 'short',
        ]);
        $contactResp->assertRedirect(route('contact.show'));

        $contactPage = $this->get(route('contact.show'));
        $contactPage->assertStatus(200);
        $contactPage->assertSee('class="nv-field-error"', false);
        $contactPage->assertSee('data-error-for="name"', false);
        $contactPage->assertSee('data-error-for="email"', false);
        $contactPage->assertSee('data-error-for="message"', false);

        $entryResp = $this->actingAs($this->user)
            ->from(route('competitions.entry_request'))
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => '',
                'post_id' => '',
            ]);
        $entryResp->assertRedirect(route('competitions.entry_request'));

        $entryPage = $this->actingAs($this->user)->get(route('competitions.entry_request'));
        $entryPage->assertStatus(200);
        $entryPage->assertSee('data-error-for="competition_id"', false);
        $entryPage->assertSee('data-error-for="post_id"', false);
    }

    public function test_admin_forms_load_validation_engine_and_render_inline_field_errors(): void
    {
        $this->actingAs($this->admin)->get(route('admin.categories.create'))->assertStatus(200)->assertSee('js/form-validation.js', false);
        $this->actingAs($this->admin)->get(route('admin.competitions.create'))->assertStatus(200)->assertSee('js/form-validation.js', false);
        $this->actingAs($this->admin)->get(route('admin.users.create'))->assertStatus(200)->assertSee('js/form-validation.js', false);

        $catResp = $this->actingAs($this->admin)
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), [
                'name' => '',
                'lang_id' => 1,
                'color' => '#8b5cf6',
                'category_order' => 1,
            ]);
        $catResp->assertRedirect(route('admin.categories.create'));

        $catPage = $this->actingAs($this->admin)->get(route('admin.categories.create'));
        $catPage->assertStatus(200);
        $catPage->assertSee('class="nv-field-error"', false);
        $catPage->assertSee('data-error-for="name"', false);
    }
}
