<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\GeneralSetting;
use App\Models\Post;
use App\Models\Reaction;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendReactionAndCommentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Post $post;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->admin = User::where('email', 'admin@gmail.com')->first();
        $this->category = Category::where('parent_id', 0)->first();

        // Create published post
        $this->post = Post::create([
            'title' => 'அகிலா நாவல் அத்தியாயம் 1',
            'title_slug' => 'akila-novel-chapter-1',
            'summary' => 'காதல் மற்றும் குடும்ப நாவல்',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'post_type' => 'article',
            'content' => '<p>முதல் அத்தியாயம் தொடங்கியது...</p>',
            'status' => 1,
            'visibility' => 1,
        ]);
    }

    /**
     * Test post page renders reaction widget and reference comment form.
     */
    public function test_post_page_displays_reactions_and_reference_comments_form(): void
    {
        $response = $this->get('/post/' . $this->post->title_slug);

        $response->assertStatus(200);
        // Reactions section
        $response->assertSee('What is your reaction?');
        $response->assertSee('Like');
        $response->assertSee('Love');
        $response->assertSee('Funny');

        // Reference comment layout shows login prompt to guests
        $response->assertSee('COMMENTS');
        $response->assertSee('Sign In to Comment');
        $response->assertDontSee('Leave your comment...');
    }

    /**
     * Test user/guest can react to a post.
     */
    public function test_guest_can_react_to_post_via_ajax(): void
    {
        $response = $this->postJson(route('reaction.save'), [
            'post_id' => $this->post->id,
            'reaction' => 'love',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'user_reaction' => 'love',
            'reactions' => [
                'love' => 1,
            ],
        ]);

        $this->assertDatabaseHas('reactions', [
            'post_id' => $this->post->id,
            're_love' => 1,
        ]);
    }

    /**
     * Test guest cannot submit a comment, while authenticated active user comment is saved as pending and approved by admin.
     */
    public function test_guest_cannot_comment_and_active_user_comment_is_moderated(): void
    {
        // 1. Guest is rejected
        $guestResponse = $this->postJson(route('comments.store'), [
            'post_id' => $this->post->id,
            'comment' => 'Guest attempt',
        ]);
        $guestResponse->assertStatus(401);

        // 2. Active user submits comment
        $reader = User::factory()->create([
            'name' => 'கவிதா (Kavitha)',
            'username' => 'kavitha_reader',
            'email' => 'kavitha@example.com',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $commentResponse = $this->actingAs($reader)->postJson(route('comments.store'), [
            'post_id' => $this->post->id,
            'comment' => 'அருமையான கதை தொடக்கம்! அடுத்த பகுதி எப்போது வரும்?',
        ]);

        $commentResponse->assertStatus(200);
        $commentResponse->assertJson([
            'success' => true,
            'status' => 0, // Pending
            'message' => 'Your comment has been sent. It will be published after being reviewed by the site management.',
        ]);

        $this->assertDatabaseHas('comments', [
            'post_id' => $this->post->id,
            'user_id' => $reader->id,
            'name' => 'கவிதா (Kavitha)',
            'email' => 'kavitha@example.com',
            'status' => 0, // Pending
        ]);

        $comment = Comment::where('email', 'kavitha@example.com')->first();

        // 3. Admin visits pending comments page and sees the comment
        $pendingViewResponse = $this->actingAs($this->admin)->get(route('admin.comments.pending'));
        $pendingViewResponse->assertStatus(200);
        $pendingViewResponse->assertSee('Pending Comments');
        $pendingViewResponse->assertSee('கவிதா (Kavitha)');
        $pendingViewResponse->assertSee('அருமையான கதை தொடக்கம்');

        // 4. Admin approves the comment
        $approveResponse = $this->actingAs($this->admin)->post(route('admin.comments.approve', $comment->id));
        $approveResponse->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'status' => 1, // Approved
        ]);

        // 5. Now the approved comment displays on the frontend post view
        $frontendViewResponse = $this->get('/post/' . $this->post->title_slug);
        $frontendViewResponse->assertStatus(200);
        $frontendViewResponse->assertSee('கவிதா (Kavitha)');
        $frontendViewResponse->assertSee('அருமையான கதை தொடக்கம்');
    }

    /**
     * Test banned user cannot comment and existing historical guest comments remain readable.
     */
    public function test_banned_user_cannot_comment_and_legacy_guest_comments_remain_readable(): void
    {
        // Historical guest comment (user_id = 0)
        Comment::create([
            'post_id' => $this->post->id,
            'parent_id' => 0,
            'user_id' => 0,
            'name' => 'Legacy Guest',
            'email' => 'legacy@example.com',
            'comment' => 'Historical reader feedback',
            'status' => 1,
        ]);

        $viewRes = $this->get('/post/' . $this->post->title_slug);
        $viewRes->assertStatus(200);
        $viewRes->assertSee('Legacy Guest');
        $viewRes->assertSee('Historical reader feedback');

        // Banned user is blocked from commenting
        $bannedUser = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_BANNED,
        ]);

        $bannedRes = $this->actingAs($bannedUser)->postJson(route('comments.store'), [
            'post_id' => $this->post->id,
            'comment' => 'Banned attempt',
        ]);
        $bannedRes->assertStatus(403);
        $this->assertGuest();

        // Invalid post_id is rejected for active user
        $activeUser = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $invalidRes = $this->actingAs($activeUser)->postJson(route('comments.store'), [
            'post_id' => 999999,
            'comment' => 'Invalid post',
        ]);
        $invalidRes->assertStatus(422);
    }

    /**
     * Test single post view displays Previous Article button, Author Section, and Related Posts (Image 1 & 2).
     */
    public function test_post_page_displays_previous_article_and_author_box_and_related_posts(): void
    {
        // Create an older post (Previous Article)
        $previousPost = Post::create([
            'title' => 'அகிலா நாவல் முன்னுரை (Introduction)',
            'title_slug' => 'akila-novel-introduction',
            'summary' => 'முந்தைய அத்தியாயம்',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'post_type' => 'article',
            'content' => '<p>முந்தைய அத்தியாயம்...</p>',
            'status' => 1,
            'visibility' => 1,
        ]);

        // Re-request the second post
        $response = $this->get('/post/' . $this->post->title_slug);
        $response->assertStatus(200);

        // 1. Previous Article link
        $response->assertSee('Previous Article');
        $response->assertSee(url('/post/' . $previousPost->title_slug));

        // 2. Author Box matching Image 2
        $response->assertSee('Sujachandran');
        $response->assertSee('நானும் ரவுடிதான்பா');
        $response->assertSee(url('/profile/'));

        // 3. Related Posts matching Image 2
        $response->assertSee('RELATED POSTS');
    }

    /**
     * Test clicking author takes user to author public profile catalog (Image 3).
     */
    public function test_author_public_profile_displays_catalog_and_meta(): void
    {
        $response = $this->get('/profile/sujachandran');
        $response->assertStatus(200);

        // Author details and dynamic follow counts
        $response->assertSee('Sujachandran');
        $response->assertSee('நானும் ரவுடிதான்பா');
        $response->assertSee('Member since');
        $response->assertSee('Following (');
        $response->assertSee('Followers (');

        // Catalog includes author's published posts
        $response->assertSee($this->post->title);
    }
}

