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

        // Reference comment layout
        $response->assertSee('COMMENTS');
        $response->assertSee('Post Comment');
        $response->assertSee('Leave your comment...');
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
     * Test guest submits a comment, gets reference confirmation message, and it appears in admin pending comments.
     */
    public function test_guest_comment_is_saved_as_pending_and_shows_in_admin_panel(): void
    {
        // 1. Guest submits comment
        $commentResponse = $this->postJson(route('comments.store'), [
            'post_id' => $this->post->id,
            'name' => 'கவிதா (Kavitha)',
            'email' => 'kavitha@example.com',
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
            'name' => 'கவிதா (Kavitha)',
            'email' => 'kavitha@example.com',
            'status' => 0, // Pending
        ]);

        $comment = Comment::where('email', 'kavitha@example.com')->first();

        // 2. Admin visits pending comments page and sees the comment
        $pendingViewResponse = $this->actingAs($this->admin)->get(route('admin.comments.pending'));
        $pendingViewResponse->assertStatus(200);
        $pendingViewResponse->assertSee('Pending Comments');
        $pendingViewResponse->assertSee('கவிதா (Kavitha)');
        $pendingViewResponse->assertSee('அருமையான கதை தொடக்கம்');

        // 3. Admin approves the comment
        $approveResponse = $this->actingAs($this->admin)->post(route('admin.comments.approve', $comment->id));
        $approveResponse->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'status' => 1, // Approved
        ]);

        // 4. Now the approved comment displays on the frontend post view
        $frontendViewResponse = $this->get('/post/' . $this->post->title_slug);
        $frontendViewResponse->assertStatus(200);
        $frontendViewResponse->assertSee('கவிதா (Kavitha)');
        $frontendViewResponse->assertSee('அருமையான கதை தொடக்கம்');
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

        // Author details
        $response->assertSee('Sujachandran');
        $response->assertSee('நானும் ரவுடிதான்பா');
        $response->assertSee('Member since');
        $response->assertSee('Following (1)');
        $response->assertSee('Followers (273)');

        // Catalog includes author's published posts
        $response->assertSee($this->post->title);
    }
}

