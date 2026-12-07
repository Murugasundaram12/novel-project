<?php

namespace Tests\Feature;

use App\Models\AuthorFollow;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorFollowSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminAuthor;
    protected User $regularAuthor;
    protected User $reader;
    protected User $otherReader;
    protected User $bannedUser;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->adminAuthor = User::where('email', 'admin@gmail.com')->first();
        $this->category = Category::where('parent_id', 0)->first();

        Post::create([
            'title' => 'Admin Novel',
            'title_slug' => 'admin-novel',
            'category_id' => $this->category->id,
            'user_id' => $this->adminAuthor->id,
            'post_type' => 'article',
            'status' => 1,
            'visibility' => 1,
        ]);

        $this->regularAuthor = User::factory()->create([
            'name' => 'Author Kavitha',
            'username' => 'author_kavitha',
            'slug' => 'author-kavitha',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        Post::create([
            'title' => 'Kavitha Novel',
            'title_slug' => 'kavitha-novel',
            'category_id' => $this->category->id,
            'user_id' => $this->regularAuthor->id,
            'post_type' => 'article',
            'status' => 1,
            'visibility' => 1,
        ]);

        $this->reader = User::factory()->create([
            'name' => 'Active Reader',
            'username' => 'active_reader',
            'slug' => 'active-reader',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->otherReader = User::factory()->create([
            'name' => 'Another Reader',
            'username' => 'another_reader',
            'slug' => 'another-reader',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->bannedUser = User::factory()->create([
            'name' => 'Banned Reader',
            'username' => 'banned_reader',
            'slug' => 'banned-reader',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_BANNED,
        ]);
    }

    public function test_guest_cannot_follow_or_unfollow_author(): void
    {
        $this->postJson(route('authors.follow', $this->adminAuthor->id))
            ->assertStatus(401)
            ->assertJsonStructure(['message']);

        $this->deleteJson(route('authors.unfollow', $this->adminAuthor->id))
            ->assertStatus(401)
            ->assertJsonStructure(['message']);

        $this->assertDatabaseCount('author_follows', 0);
    }

    public function test_guest_and_banned_user_see_ajax_follow_button_without_login_redirect(): void
    {
        $guestView = $this->get('/profile/' . $this->regularAuthor->slug);
        $guestView->assertStatus(200);
        $guestView->assertSee('id="follow-toggle-btn"', false);
        $guestView->assertSee('Please login to follow this author.');
        $guestView->assertSee('Your account is inactive. You cannot follow authors.');

        $bannedView = $this->actingAs($this->bannedUser)
            ->get('/profile/' . $this->regularAuthor->slug);
        $bannedView->assertStatus(200);
        $bannedView->assertSee('id="follow-toggle-btn"', false);
    }

    public function test_banned_user_cannot_follow_author(): void
    {
        $this->actingAs($this->bannedUser)
            ->postJson(route('authors.follow', $this->adminAuthor->id))
            ->assertStatus(403)
            ->assertJson([
                'success' => false,
            ]);

        $this->assertGuest();
        $this->assertDatabaseCount('author_follows', 0);
    }

    public function test_active_user_can_follow_and_unfollow_eligible_authors(): void
    {
        // Follow admin author (who publishes novels)
        $followRes = $this->actingAs($this->reader)
            ->postJson(route('authors.follow', $this->adminAuthor->id));

        $followRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'following' => true,
                'already_following' => false,
                'followers_count' => 1,
                'following_count' => 0,
            ]);

        $this->assertDatabaseHas('author_follows', [
            'follower_id' => $this->reader->id,
            'author_id' => $this->adminAuthor->id,
        ]);

        // Follow regular author
        $this->actingAs($this->reader)
            ->postJson(route('authors.follow', $this->regularAuthor->id))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'following' => true,
                'followers_count' => 1,
            ]);

        $this->assertEquals(2, $this->reader->following()->count());

        // Check follow status endpoint
        $this->actingAs($this->reader)
            ->getJson(route('authors.follow.status', $this->adminAuthor->id))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'following' => true,
                'followers_count' => 1,
            ]);

        // Unfollow admin author
        $unfollowRes = $this->actingAs($this->reader)
            ->deleteJson(route('authors.unfollow', $this->adminAuthor->id));

        $unfollowRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'following' => false,
                'followers_count' => 0,
            ]);

        $this->assertDatabaseMissing('author_follows', [
            'follower_id' => $this->reader->id,
            'author_id' => $this->adminAuthor->id,
        ]);
    }

    public function test_duplicate_follow_is_prevented(): void
    {
        $this->actingAs($this->reader)
            ->postJson(route('authors.follow', $this->regularAuthor->id))
            ->assertStatus(200);

        $secondRes = $this->actingAs($this->reader)
            ->postJson(route('authors.follow', $this->regularAuthor->id));

        $secondRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'following' => true,
                'already_following' => true,
                'followers_count' => 1,
            ]);

        $this->assertEquals(1, AuthorFollow::where('follower_id', $this->reader->id)
            ->where('author_id', $this->regularAuthor->id)
            ->count());
    }

    public function test_self_follow_is_prevented(): void
    {
        $this->actingAs($this->regularAuthor)
            ->postJson(route('authors.follow', $this->regularAuthor->id))
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'You cannot follow yourself.',
            ]);

        $this->assertDatabaseCount('author_follows', 0);
    }

    public function test_ordinary_reader_without_published_novels_cannot_be_followed(): void
    {
        $this->actingAs($this->reader)
            ->postJson(route('authors.follow', $this->otherReader->id))
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'This user is not an eligible novel author.',
            ]);

        $this->assertDatabaseCount('author_follows', 0);
    }

    public function test_author_profile_displays_dynamic_counts_and_follower_profiles(): void
    {
        AuthorFollow::create([
            'follower_id' => $this->reader->id,
            'author_id' => $this->regularAuthor->id,
        ]);

        AuthorFollow::create([
            'follower_id' => $this->regularAuthor->id,
            'author_id' => $this->adminAuthor->id,
        ]);

        $response = $this->actingAs($this->reader)
            ->get('/profile/' . $this->regularAuthor->slug);

        $response->assertStatus(200);
        $response->assertSee('Following (<span id="following-count">1</span>)', false);
        $response->assertSee('Followers (<span id="followers-count">1</span>)', false);
        $response->assertSee('Active Reader');
        $response->assertSee('Following');
    }

    public function test_follower_and_following_avatars_link_to_respective_public_profiles(): void
    {
        // Two followers follow adminAuthor (/profile/sujachandran)
        AuthorFollow::create([
            'follower_id' => $this->reader->id,
            'author_id' => $this->adminAuthor->id,
        ]);

        AuthorFollow::create([
            'follower_id' => $this->otherReader->id,
            'author_id' => $this->adminAuthor->id,
        ]);

        // Also reader follows regularAuthor
        AuthorFollow::create([
            'follower_id' => $this->reader->id,
            'author_id' => $this->regularAuthor->id,
        ]);

        $readerProfileUrl = route('frontend.author.profile', $this->reader->slug);
        $otherReaderProfileUrl = route('frontend.author.profile', $this->otherReader->slug);
        $regularAuthorProfileUrl = route('frontend.author.profile', $this->regularAuthor->slug);

        // Authenticated user viewing /profile/sujachandran sees clickable follower avatar links
        $this->actingAs($this->reader)
            ->get(route('frontend.author.profile', 'sujachandran'))
            ->assertOk()
            ->assertSee('Followers (<span id="followers-count">2</span>)', false)
            ->assertSee('<a href="' . $readerProfileUrl . '" class="follower-box"', false)
            ->assertSee('<a href="' . $otherReaderProfileUrl . '" class="follower-box"', false);

        // Guest viewing /profile/sujachandran also sees clickable follower links
        auth()->logout();
        $this->get(route('frontend.author.profile', 'sujachandran'))
            ->assertOk()
            ->assertSee('<a href="' . $readerProfileUrl . '" class="follower-box"', false);

        // Opening follower's profile shows clickable Following avatar links to followed authors
        $this->get($readerProfileUrl)
            ->assertOk()
            ->assertSee($this->reader->name)
            ->assertSee('<a href="' . $regularAuthorProfileUrl . '" class="follower-box"', false);

        // Deleting a follower removes them cleanly without leaving broken links
        $this->otherReader->delete();
        $this->get(route('frontend.author.profile', 'sujachandran'))
            ->assertOk()
            ->assertSee('Followers (<span id="followers-count">1</span>)', false)
            ->assertDontSee($otherReaderProfileUrl, false);
    }
}
