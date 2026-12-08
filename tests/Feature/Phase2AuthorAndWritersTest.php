<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Phase2AuthorAndWritersTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->admin = User::where('email', 'admin@gmail.com')->first();
        $this->category = Category::where('parent_id', 0)->first();
    }

    public function test_admin_can_create_author_with_phone_and_avatar_and_convert_user(): void
    {
        $avatar = UploadedFile::fake()->image('writer_photo.jpg');

        $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'username' => 'writer_kavi',
                'email' => 'kavi@example.com',
                'phone' => '+91 98765 43210',
                'role' => User::ROLE_AUTHOR,
                'status' => 1,
                'avatar' => $avatar,
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $kavi = User::where('username', 'writer_kavi')->firstOrFail();
        $this->assertEquals(User::ROLE_AUTHOR, $kavi->role);
        $this->assertEquals('+91 98765 43210', $kavi->phone);
        $this->assertNotNull($kavi->avatar);
        $this->assertFileExists(public_path($kavi->avatar));
        @unlink(public_path($kavi->avatar));

        // Admin converts an existing regular reader into an Author with phone
        $reader = User::factory()->create([
            'username' => 'reader_turn_author',
            'slug' => 'reader-turn-author',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $reader->id), [
                'username' => $reader->username,
                'phone' => '9988776655',
                'role' => User::ROLE_AUTHOR,
                'status' => 1,
            ])
            ->assertRedirect(route('admin.users.index'));

        $reader->refresh();
        $this->assertEquals(User::ROLE_AUTHOR, $reader->role);
        $this->assertEquals('9988776655', $reader->phone);
    }

    public function test_author_self_service_profile_edit_and_privilege_escalation_blocked(): void
    {
        $author = User::factory()->create([
            'name' => 'Writer Anbu',
            'username' => 'writer_anbu',
            'slug' => 'writer-anbu',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        // Guest redirected to login
        $this->get(route('profile.self.edit'))
            ->assertRedirect(route('login'));

        // Banned user blocked
        $banned = User::factory()->create(['role' => User::ROLE_AUTHOR, 'status' => User::STATUS_BANNED]);
        $this->actingAs($banned)
            ->get(route('profile.self.edit'))
            ->assertRedirect(route('login'));

        // Author sees Edit Profile button on own public profile
        $this->actingAs($author)
            ->get(route('frontend.author.profile', $author->slug))
            ->assertOk()
            ->assertSee(route('profile.self.edit'), false);

        $newAvatar = UploadedFile::fake()->image('anbu_new.png');

        $this->actingAs($author)
            ->put(route('profile.self.update'), [
                'name' => 'Writer Anbu Updated',
                'phone' => '+91 91234 56789',
                'about_me' => 'Tamil historical fiction writer.',
                'avatar' => $newAvatar,
                'facebook_url' => 'https://facebook.com/anbu',
                // Attempted privilege escalation must be ignored
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_BANNED,
                'balance' => 99999,
            ])
            ->assertRedirect(route('profile.self.edit'));

        $author->refresh();
        $this->assertEquals('Writer Anbu Updated', $author->name);
        $this->assertEquals('+91 91234 56789', $author->phone);
        $this->assertEquals('Tamil historical fiction writer.', $author->about_me);
        $this->assertEquals(User::ROLE_AUTHOR, $author->role);
        $this->assertEquals(User::STATUS_ACTIVE, $author->status);
        $this->assertFileExists(public_path($author->avatar));
        @unlink(public_path($author->avatar));
    }

    public function test_public_writers_directory_lists_active_writers_and_hides_private_phone(): void
    {
        $activeWriter = User::factory()->create([
            'name' => 'Nila Krishi',
            'username' => 'nila_krishi',
            'slug' => 'nila-krishi',
            'phone' => '9000011111',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $bannedWriter = User::factory()->create([
            'name' => 'Banned Writer',
            'username' => 'banned_writer',
            'slug' => 'banned-writer',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_BANNED,
        ]);

        $nilaPost = Post::create([
            'title' => 'Nila Novel',
            'title_slug' => 'nila-novel',
            'category_id' => $this->category->id,
            'user_id' => $activeWriter->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
        ]);
        $nilaPost->forceFill(['pageviews' => 42])->save();

        // Directory lists active writer, excludes banned writer, hides phone
        $this->get(route('writers.index'))
            ->assertOk()
            ->assertSee('Nila Krishi')
            ->assertSee(route('frontend.author.profile', $activeWriter->slug), false)
            ->assertSee('42 Views')
            ->assertDontSee('Banned Writer')
            ->assertDontSee('9000011111');

        // Search filter works
        $this->get(route('writers.index', ['q' => 'Nila']))
            ->assertOk()
            ->assertSee('Nila Krishi');

        // Public profile also does not leak phone
        $this->get(route('frontend.author.profile', $activeWriter->slug))
            ->assertOk()
            ->assertDontSee('9000011111');
    }
}
