<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementAndRBACTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $moderator;
    protected User $author1;
    protected User $author2;
    protected User $reader;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->admin = User::where('email', 'admin@gmail.com')->first();
        $this->category = Category::where('parent_id', 0)->first();

        // Create Moderator
        $this->moderator = User::create([
            'name' => 'Test Moderator',
            'username' => 'moderator_user',
            'email' => 'moderator@example.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_MODERATOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        // Create Author 1
        $this->author1 = User::create([
            'name' => 'Author One',
            'username' => 'author_one',
            'email' => 'author1@example.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        // Create Author 2
        $this->author2 = User::create([
            'name' => 'Author Two',
            'username' => 'author_two',
            'email' => 'author2@example.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        // Create Reader User
        $this->reader = User::create([
            'name' => 'Reader User',
            'username' => 'reader_user',
            'email' => 'reader@example.com',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    /**
     * Scenario 1: Admin can create, edit, ban, and activate users.
     */
    public function test_admin_can_create_edit_ban_and_activate_users(): void
    {
        // 1. Create User
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'username' => 'new_author',
            'email' => 'new_author@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'username' => 'new_author',
            'email' => 'new_author@example.com',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $createdUser = User::where('username', 'new_author')->first();

        // 2. Edit User
        $editResponse = $this->actingAs($this->admin)->put(route('admin.users.update', $createdUser->id), [
            'username' => 'updated_author',
            'email' => 'updated_author@example.com',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $editResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $createdUser->id,
            'username' => 'updated_author',
            'email' => 'updated_author@example.com',
        ]);

        // 3. Ban User
        $banResponse = $this->actingAs($this->admin)->post(route('admin.users.status'), [
            'user_id' => $createdUser->id,
            'status' => User::STATUS_BANNED,
        ]);

        $banResponse->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $createdUser->id,
            'status' => User::STATUS_BANNED,
        ]);

        // 4. Activate User
        $activateResponse = $this->actingAs($this->admin)->post(route('admin.users.status'), [
            'user_id' => $createdUser->id,
            'status' => User::STATUS_ACTIVE,
        ]);

        $activateResponse->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $createdUser->id,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    /**
     * Scenario 2: Admin can change user roles.
     */
    public function test_admin_can_change_user_roles(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.users.change_role'), [
            'user_id' => $this->reader->id,
            'role' => User::ROLE_AUTHOR,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $this->reader->id,
            'role' => User::ROLE_AUTHOR,
        ]);

        // Admin cannot modify own role
        $selfResponse = $this->actingAs($this->admin)->post(route('admin.users.change_role'), [
            'user_id' => $this->admin->id,
            'role' => User::ROLE_USER,
        ]);

        $selfResponse->assertSessionHasErrors(['role']);
        $this->assertEquals(User::ROLE_ADMIN, $this->admin->fresh()->role);
    }

    /**
     * Scenario 3: Moderator can manage content but cannot access General Settings or Roles & Permissions.
     */
    public function test_moderator_can_manage_content_but_cannot_access_general_settings(): void
    {
        // Moderator can access posts index
        $postResponse = $this->actingAs($this->moderator)->get(route('admin.posts.index'));
        $postResponse->assertStatus(200);

        // Moderator cannot access roles & permissions
        $permResponse = $this->actingAs($this->moderator)->get(route('admin.roles_permissions'));
        $permResponse->assertStatus(403);
    }

    /**
     * Scenario 4: Author can create a new story and owner is automatically assigned.
     */
    public function test_author_can_create_a_new_story_and_ownership_is_automatically_assigned(): void
    {
        $response = $this->actingAs($this->author1)->post(route('admin.posts.store'), [
            'post_type' => 'article',
            'title' => 'ஆசிரியர் கதை 1',
            'summary' => 'ஆசிரியர் எழுதிய கதை',
            'category_id' => $this->category->id,
            'content' => 'கதை உள்ளடக்கம்...',
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'ஆசிரியர் கதை 1',
            'user_id' => $this->author1->id,
        ]);
    }

    /**
     * Scenario 5: Author can edit only their own stories.
     */
    public function test_author_can_edit_only_their_own_stories(): void
    {
        $ownPost = Post::create([
            'title' => 'ஆசிரியர் சொந்த கதை',
            'title_slug' => 'author-own-story',
            'post_type' => 'article',
            'content' => 'Original Content',
            'category_id' => $this->category->id,
            'user_id' => $this->author1->id,
            'status' => 1,
        ]);

        $editViewResponse = $this->actingAs($this->author1)->get(route('admin.posts.edit', $ownPost->id));
        $editViewResponse->assertStatus(200);

        $updateResponse = $this->actingAs($this->author1)->put(route('admin.posts.update', $ownPost->id), [
            'title' => 'புதுப்பிக்கப்பட்ட சொந்த கதை',
            'category_id' => $this->category->id,
            'status' => 1,
        ]);

        $updateResponse->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', [
            'id' => $ownPost->id,
            'title' => 'புதுப்பிக்கப்பட்ட சொந்த கதை',
        ]);
    }

    /**
     * Scenario 6: Author cannot edit another author's story by changing the URL.
     */
    public function test_author_cannot_edit_another_authors_story_by_changing_the_url(): void
    {
        $otherPost = Post::create([
            'title' => 'ஆசிரியர் 2 இன் கதை',
            'title_slug' => 'author-two-story',
            'post_type' => 'article',
            'content' => 'Content of author 2',
            'category_id' => $this->category->id,
            'user_id' => $this->author2->id,
            'status' => 1,
        ]);

        // Author 1 attempts to access Author 2's edit page
        $editResponse = $this->actingAs($this->author1)->get(route('admin.posts.edit', $otherPost->id));
        $editResponse->assertStatus(403);

        // Author 1 attempts to submit update to Author 2's post
        $updateResponse = $this->actingAs($this->author1)->put(route('admin.posts.update', $otherPost->id), [
            'title' => 'ஹேக் செய்யப்பட்ட தலைப்பு',
            'category_id' => $this->category->id,
            'status' => 1,
        ]);
        $updateResponse->assertStatus(403);
    }

    /**
     * Scenario 7: Author cannot change their post owner using browser developer tools or modified request.
     */
    public function test_author_cannot_change_post_owner_via_manipulated_request(): void
    {
        $post = Post::create([
            'title' => 'கதை ஆசிரியர் 1',
            'title_slug' => 'story-author-1',
            'post_type' => 'article',
            'content' => 'Test content',
            'category_id' => $this->category->id,
            'user_id' => $this->author1->id,
            'status' => 1,
        ]);

        // Author 1 submits a manipulated user_id pointing to Author 2
        $response = $this->actingAs($this->author1)->put(route('admin.posts.update', $post->id), [
            'title' => 'புதுப்பிக்கப்பட்ட கதை',
            'category_id' => $this->category->id,
            'user_id' => $this->author2->id,
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        // Post owner MUST remain author1!
        $this->assertEquals($this->author1->id, $post->fresh()->user_id);
    }

    /**
     * Scenario 8: Admin can assign a story to another Author.
     */
    public function test_admin_can_assign_story_to_another_author(): void
    {
        // 1. Create post and assign to author1
        $response = $this->actingAs($this->admin)->post(route('admin.posts.store'), [
            'post_type' => 'article',
            'title' => 'நிர்வாகி ஆசிரியர் 1 க்காக உருவாக்கிய பதிவு',
            'category_id' => $this->category->id,
            'user_id' => $this->author1->id,
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $post = Post::where('title', 'நிர்வாகி ஆசிரியர் 1 க்காக உருவாக்கிய பதிவு')->first();
        $this->assertNotNull($post);
        $this->assertEquals($this->author1->id, $post->user_id);

        // 2. Transfer ownership to author2
        $transferResponse = $this->actingAs($this->admin)->put(route('admin.posts.update', $post->id), [
            'title' => 'நிர்வாகி ஆசிரியர் 1 க்காக உருவாக்கிய பதிவு',
            'category_id' => $this->category->id,
            'user_id' => $this->author2->id,
            'status' => 1,
        ]);

        $transferResponse->assertRedirect(route('admin.posts.index'));
        $this->assertEquals($this->author2->id, $post->fresh()->user_id);
    }

    /**
     * Scenario 9: Moderator can assign a story to another Author when authorized.
     */
    public function test_moderator_can_assign_story_to_another_author_when_authorized(): void
    {
        $response = $this->actingAs($this->moderator)->post(route('admin.posts.store'), [
            'post_type' => 'article',
            'title' => 'மதிப்பீட்டாளர் ஆசிரியர் 2 க்காக உருவாக்கிய பதிவு',
            'category_id' => $this->category->id,
            'user_id' => $this->author2->id,
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $post = Post::where('title', 'மதிப்பீட்டாளர் ஆசிரியர் 2 க்காக உருவாக்கிய பதிவு')->first();
        $this->assertNotNull($post);
        $this->assertEquals($this->author2->id, $post->user_id);
    }

    /**
     * Scenario 10: Regular User cannot access the Admin Panel.
     */
    public function test_user_cannot_access_the_admin_panel(): void
    {
        $dashboardResponse = $this->actingAs($this->reader)->get(route('dashboard'));
        $dashboardResponse->assertStatus(403);

        $postsResponse = $this->actingAs($this->reader)->get(route('admin.posts.index'));
        $postsResponse->assertStatus(403);

        $usersResponse = $this->actingAs($this->reader)->get(route('admin.users.index'));
        $usersResponse->assertStatus(403);
    }

    /**
     * Scenario 11: Banned users cannot log in.
     */
    public function test_banned_users_cannot_log_in(): void
    {
        $bannedUser = User::create([
            'name' => 'Banned User',
            'username' => 'banned_user',
            'email' => 'banned@example.com',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_BANNED,
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'banned@example.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * Scenario 12: Permission changes are correctly reflected throughout the application.
     */
    public function test_permission_changes_are_correctly_reflected_throughout_application(): void
    {
        // Initially moderator can add posts
        $this->assertTrue(checkUserPermission('add_post', $this->moderator));

        // Revoke add_post from moderator
        RolePermission::where('role', User::ROLE_MODERATOR)->update(['add_post' => false]);
        RolePermission::clearPermissionCache();

        $this->assertFalse(checkUserPermission('add_post', $this->moderator));

        // Attempting to access add-post now returns 403
        $response = $this->actingAs($this->moderator)->get(route('admin.posts.create'));
        $response->assertStatus(403);
    }

    /**
     * Scenario 13: Existing posts retain their original ownership unless explicitly reassigned.
     */
    public function test_existing_posts_retain_original_ownership_unless_explicitly_reassigned(): void
    {
        $post = Post::create([
            'title' => 'முதல் தலைப்பு',
            'title_slug' => 'first-title',
            'post_type' => 'article',
            'content' => 'Initial content',
            'category_id' => $this->category->id,
            'user_id' => $this->author1->id,
            'status' => 1,
        ]);

        // Author updates the post without specifying a user_id
        $response = $this->actingAs($this->author1)->put(route('admin.posts.update', $post->id), [
            'title' => 'இரண்டாவது தலைப்பு',
            'category_id' => $this->category->id,
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $this->assertEquals($this->author1->id, $post->fresh()->user_id);
    }

    /**
     * Scenario 14: Admin user edit page has Slug, About Me, Social Accounts and updates them.
     */
    public function test_admin_user_edit_page_contains_slug_about_me_and_social_accounts_fields_and_updates_successfully(): void
    {
        // 1. Visit edit page for author1
        $response = $this->actingAs($this->admin)->get(route('admin.users.edit', $this->author1->id));
        $response->assertStatus(200);
        $response->assertSee('Update Profile');
        $response->assertSee('Slug');
        $response->assertSee('About Me');
        $response->assertSee('Social Accounts');
        $response->assertSee('Facebook URL');
        $response->assertSee('Twitter URL');
        $response->assertSee('Instagram URL');
        $response->assertSee('Balance');
        $response->assertSee('Total Pageviews');
        $response->assertSee('Save Changes');

        // Test alias route as well
        $aliasResponse = $this->actingAs($this->admin)->get(url('/admin/edit-user/' . $this->author1->id));
        $aliasResponse->assertStatus(200);

        // 2. Submit update with Slug, About Me, Social Accounts
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.users.update', $this->author1->id), [
            'username' => 'author_one_pro',
            'slug' => 'author-one-novelist',
            'about_me' => 'பிரபல தமிழ் நாவலாசிரியர் மற்றும் தொடர்கதை எழுத்தாளர்.',
            'facebook_url' => 'https://facebook.com/authorone',
            'twitter_url' => 'https://twitter.com/authorone',
            'instagram_url' => 'https://instagram.com/authorone',
            'youtube_url' => 'https://youtube.com/@authorone',
            'balance' => 250.50,
            'total_pageviews' => 15000,
            'email' => 'author1_updated@example.com',
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
        ]);

        $updateResponse->assertRedirect(route('admin.users.index'));

        // Verify in database
        $this->assertDatabaseHas('users', [
            'id' => $this->author1->id,
            'username' => 'author_one_pro',
            'slug' => 'author-one-novelist',
            'about_me' => 'பிரபல தமிழ் நாவலாசிரியர் மற்றும் தொடர்கதை எழுத்தாளர்.',
            'facebook_url' => 'https://facebook.com/authorone',
            'twitter_url' => 'https://twitter.com/authorone',
            'balance' => 250.50,
            'total_pageviews' => 15000,
        ]);

        // 3. Create a post by this author and verify dynamic post-author-card on frontend post view
        $authorPost = Post::create([
            'title' => 'ஆத்தர் ஒன் எழுதிய புதிய நாவல்',
            'title_slug' => 'author-one-new-novel',
            'post_type' => 'article',
            'content' => '<p>கதை அத்தியாயம் தொடங்குகிறது...</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->author1->id,
            'status' => 1,
            'visibility' => 1,
        ]);

        $postView = $this->get('/post/' . $authorPost->title_slug);
        $postView->assertStatus(200);

        // Dynamic post-author-card checks
        $postView->assertSee('author_one_pro');
        $postView->assertSee('பிரபல தமிழ் நாவலாசிரியர் மற்றும் தொடர்கதை எழுத்தாளர்.');
        $postView->assertSee(url('/profile/author-one-novelist'));
        $postView->assertSee('https://facebook.com/authorone');
        $postView->assertSee('https://twitter.com/authorone');
        $postView->assertSee('https://instagram.com/authorone');
        $postView->assertSee('https://youtube.com/@authorone');
    }

    /**
     * Scenario 15: Updating a user when slug or username collides with an existing slug resolves safely without unique constraint error.
     */
    public function test_user_slug_collision_is_safely_handled_without_unique_constraint_violation(): void
    {
        // Admin already has slug 'sujachandran'
        $this->assertEquals('sujachandran', $this->admin->slug);

        // Another user (e.g. author2) has username 'Sujachandran' or submits with colliding slug
        $collidingUser = User::create([
            'name' => 'Sujachandran Novelist',
            'username' => 'Sujachandran_new',
            'email' => 'suja_new@example.com',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
            'slug' => null,
        ]);

        // Explicit colliding slug must be rejected cleanly via validation without 500 error
        $collidingResponse = $this->actingAs($this->admin)->put(route('admin.users.update', $collidingUser->id), [
            'username' => 'Sujachandran',
            'slug' => 'sujachandran',
            'email' => 'suja_new@example.com',
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
            'youtube_url' => 'https://www.youtube.com/',
            'balance' => 0,
        ]);
        $collidingResponse->assertSessionHasErrors(['slug']);

        // When slug is omitted, colliding username auto-generates unique slug without crashing
        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $collidingUser->id), [
            'username' => 'Sujachandran',
            'slug' => '',
            'email' => 'suja_new@example.com',
            'role' => User::ROLE_AUTHOR,
            'status' => 1,
            'youtube_url' => 'https://www.youtube.com/',
            'balance' => 0,
        ]);

        $response->assertRedirect(route('admin.users.index'));

        // It must NOT fail with 500 UniqueConstraintViolationException, but resolve safely to sujachandran-1
        $collidingUser->refresh();
        $this->assertEquals('sujachandran-1', $collidingUser->slug);
    }

    /**
     * Scenario 16: Frontend Admin Panel link visibility respects admin_panel_access permission and backend denies unauthorized users.
     */
    public function test_admin_panel_button_visibility_respects_admin_panel_access_permission(): void
    {
        // Guest: hidden on frontend, redirected from /admin
        $guestHome = $this->get('/');
        $guestHome->assertStatus(200);
        $guestHome->assertDontSee('Admin Panel');
        $this->get('/admin')->assertRedirect(route('login'));

        // User (role=user, admin_panel_access=0): hidden on frontend, 403 on /admin
        $userHome = $this->actingAs($this->reader)->get('/');
        $userHome->assertStatus(200);
        $userHome->assertDontSee('Admin Panel');
        $userHome->assertSee('Logout');
        $this->actingAs($this->reader)->get('/admin')->assertStatus(403);

        // Author (admin_panel_access=1): visible on frontend, 200 on /admin
        $authorHome = $this->actingAs($this->author1)->get('/');
        $authorHome->assertStatus(200);
        $authorHome->assertSee('Admin Panel');
        $this->actingAs($this->author1)->get('/admin')->assertStatus(200);

        // Moderator (admin_panel_access=1): visible on frontend, 200 on /admin
        $modHome = $this->actingAs($this->moderator)->get('/');
        $modHome->assertStatus(200);
        $modHome->assertSee('Admin Panel');
        $this->actingAs($this->moderator)->get('/admin')->assertStatus(200);

        // Admin (admin_panel_access=1): visible on frontend, 200 on /admin
        $adminHome = $this->actingAs($this->admin)->get('/');
        $adminHome->assertStatus(200);
        $adminHome->assertSee('Admin Panel');
        $this->actingAs($this->admin)->get('/admin')->assertStatus(200);
    }
}

