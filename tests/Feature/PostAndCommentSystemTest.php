<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\GeneralSetting;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PostAndCommentSystemTest extends TestCase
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

    public function test_post_formats_page_loads_successfully()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.posts.format'));
        $response->assertStatus(200);
        $response->assertSee('Article');
        $response->assertSee('Gallery');
        $response->assertSee('Trivia Quiz');
        $response->assertSee('Choose a Post Format')
            ->assertSee('post-format-grid', false)
            ->assertSee('post-format-card--audio', false)
            ->assertSee('A list-based article.')
            ->assertDontSee('Select Format');

        $formats = ['Article', 'Gallery', 'Sorted List', 'Trivia Quiz', 'Personality Quiz', 'Video', 'Audio'];
        $previousPosition = -1;
        foreach ($formats as $format) {
            $position = strpos($response->getContent(), '>' . $format . '</h3>');
            $this->assertNotFalse($position, "{$format} format card was not rendered.");
            $this->assertGreaterThan($previousPosition, $position, 'Post format cards are not in reference order.');
            $previousPosition = $position;
        }
    }

    public function test_add_post_page_loads_for_all_seven_formats()
    {
        $formats = ['article', 'gallery', 'sorted_list', 'video', 'audio', 'trivia_quiz', 'personality_quiz'];

        foreach ($formats as $fmt) {
            $response = $this->actingAs($this->admin)->get(route('admin.posts.create', ['type' => $fmt]));
            $response->assertStatus(200);
            $response->assertSee('Add ' . ucfirst(str_replace('_', ' ', $fmt)));
        }
    }

    public function test_post_create_and_edit_forms_use_reference_layout_and_english_ui()
    {
        $post = Post::create([
            'title' => 'English test article',
            'title_slug' => 'english-test-article',
            'post_type' => 'article',
            'content' => 'Article body',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
        ]);

        foreach ([
            route('admin.posts.create', ['type' => 'article']) => 'Add Article',
            route('admin.posts.edit', $post->id) => 'Update Article',
        ] as $url => $heading) {
            $response = $this->actingAs($this->admin)->get($url);

            $response->assertOk()
                ->assertSee($heading)
                ->assertSee('lg:grid-cols-12', false)
                ->assertSee('lg:col-span-9', false)
                ->assertSee('lg:col-span-3', false)
                ->assertSee('Post Details')
                ->assertSee('Additional Images')
                ->assertSee('Publish')
                ->assertDontSee('தயவுசெய்து');
        }
    }

    public function test_comment_admin_pages_use_english_interface_text()
    {
        $this->actingAs($this->admin)
            ->get(route('admin.comments.index'))
            ->assertOk()
            ->assertSee('Approved Comments')
            ->assertDontSee('கருத்துரைகள்');

        $this->actingAs($this->admin)
            ->get(route('admin.comments.pending'))
            ->assertOk()
            ->assertSee('Pending Comments')
            ->assertDontSee('கருத்துரைகள்');
    }

    public function test_pending_comment_date_is_displayed_in_the_configured_timezone()
    {
        $comment = Comment::create([
            'post_id' => null,
            'name' => 'Test User',
            'email' => 'test@example.com',
            'comment' => 'Pending comment',
            'status' => 0,
        ]);

        DB::table('comments')
            ->where('id', $comment->id)
            ->update(['created_at' => '2026-11-12 05:51:00']);

        $this->actingAs($this->admin)
            ->get(route('admin.comments.pending'))
            ->assertOk()
            ->assertSee('Nov 12, 2026 11:21 AM');
    }

    public function test_store_article_post_with_tags_and_slug()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.posts.store'), [
            'post_type' => 'article',
            'title' => 'பொன்னியின் செல்வன் புதிய அத்தியாயம்',
            'summary' => 'கல்கியின் புகழ்பெற்ற வரலாற்று தொடர்',
            'category_id' => $this->category->id,
            'content' => '<p>வந்தியத்தேவன் குதிரையில் விரைந்தான்...</p>',
            'tags' => 'வரலாறு, சோழர்கள், அமரர் கல்கி',
            'status' => 1,
            'visibility' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'பொன்னியின் செல்வன் புதிய அத்தியாயம்',
            'post_type' => 'article',
            'status' => 1,
        ]);
        $this->assertDatabaseHas('tags', ['tag' => 'வரலாறு']);
    }

    public function test_store_gallery_post_with_items()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.posts.store'), [
            'post_type' => 'gallery',
            'title' => 'தஞ்சை பெரிய கோவில் புகைப்படங்கள்',
            'category_id' => $this->category->id,
            'gallery_titles' => ['கோபுர தரிசனம்', 'நந்தி மண்டபம்'],
            'gallery_descriptions' => ['ராஜராஜ சோழன் கட்டிய அற்புதம்', 'ஒரே கல்லில் செதுக்கப்பட்ட நந்தி'],
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $post = Post::where('title', 'தஞ்சை பெரிய கோவில் புகைப்படங்கள்')->first();
        $this->assertNotNull($post);
        $this->assertDatabaseHas('gallery_items', [
            'post_id' => $post->id,
            'title' => 'கோபுர தரிசனம்',
        ]);
    }

    public function test_store_video_post()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.posts.store'), [
            'post_type' => 'video',
            'title' => 'சோழ சாம்ராஜ்ய ஆவணப்படம்',
            'category_id' => $this->category->id,
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'சோழ சாம்ராஜ்ய ஆவணப்படம்',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);
    }

    public function test_store_trivia_quiz_post_with_questions()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.posts.store'), [
            'post_type' => 'trivia_quiz',
            'title' => 'தமிழ் இலக்கிய அறிவு வினாடி வினா',
            'category_id' => $this->category->id,
            'quiz_result_titles' => ['வெற்றி', 'முயற்சி'],
            'quiz_result_descriptions' => ['சிறந்த அறிவு', 'மீண்டும் படிக்கவும்'],
            'quiz_result_min' => [3, 0],
            'quiz_result_max' => [5, 2],
            'quiz_questions' => ['திருக்குறளை இயற்றியவர் யார்?'],
            'quiz_answers' => [
                0 => ['திருவள்ளுவர்', 'கம்பர்', 'பாரதியார்', 'இளங்கோவடிகள்']
            ],
            'quiz_correct_answers' => [0 => 0],
            'status' => 1,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $post = Post::where('title', 'தமிழ் இலக்கிய அறிவு வினாடி வினா')->first();
        $this->assertNotNull($post);
        $this->assertDatabaseHas('post_quiz_questions', [
            'post_id' => $post->id,
            'question' => 'திருக்குறளை இயற்றியவர் யார்?',
        ]);
        $this->assertDatabaseHas('post_quiz_answers', [
            'post_id' => $post->id,
            'answer_text' => 'திருவள்ளுவர்',
            'is_correct' => 1,
        ]);
    }

    public function test_active_user_comment_submission_is_pending_when_approval_enabled()
    {
        $post = Post::create([
            'title' => 'Sample Test Post',
            'title_slug' => 'sample-test-post',
            'post_type' => 'article',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
        ]);

        // Guest is blocked
        $this->postJson(route('comments.store'), [
            'post_id' => $post->id,
            'comment' => 'Guest blocked',
        ])->assertStatus(401);

        // Submit comment as active reader
        $reader = User::factory()->create([
            'name' => 'குமார்',
            'email' => 'kumar@example.com',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($reader)->postJson(route('comments.store'), [
            'post_id' => $post->id,
            'comment' => 'அருமையான பதிவு!',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'status' => 0]);
        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $reader->id,
            'name' => 'குமார்',
            'status' => 0, // Pending
        ]);
    }

    public function test_admin_comment_submission_is_auto_approved()
    {
        $post = Post::create([
            'title' => 'Admin Comment Post',
            'title_slug' => 'admin-comment-post',
            'post_type' => 'article',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('comments.store'), [
            'post_id' => $post->id,
            'comment' => 'நிர்வாகியின் உடனடி கருத்துரை!',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'status' => 1]);
        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $this->admin->id,
            'status' => 1, // Approved
        ]);
    }

    public function test_admin_can_approve_comment()
    {
        $comment = Comment::create([
            'post_id' => null,
            'name' => 'Test User',
            'email' => 'test@example.com',
            'comment' => 'Pending comment',
            'status' => 0,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.comments.approve', $comment->id));
        $response->assertRedirect();
        $this->assertDatabaseHas('comments', ['id' => $comment->id, 'status' => 1]);
    }

    public function test_admin_can_bulk_approve_and_bulk_delete_comments()
    {
        $c1 = Comment::create(['name' => 'C1', 'email' => 'c1@test.com', 'comment' => 'T1', 'status' => 0]);
        $c2 = Comment::create(['name' => 'C2', 'email' => 'c2@test.com', 'comment' => 'T2', 'status' => 0]);

        // Bulk Approve
        $response = $this->actingAs($this->admin)->post(route('admin.comments.bulk_approve'), [
            'comment_ids' => [$c1->id, $c2->id],
        ]);
        $response->assertRedirect();
        $this->assertEquals(2, Comment::whereIn('id', [$c1->id, $c2->id])->where('status', 1)->count());

        // Bulk Delete
        $delResponse = $this->actingAs($this->admin)->post(route('admin.comments.bulk_delete'), [
            'comment_ids' => [$c1->id, $c2->id],
        ]);
        $delResponse->assertRedirect();
        $this->assertEquals(0, Comment::whereIn('id', [$c1->id, $c2->id])->count());
    }

    public function test_frontend_single_post_view()
    {
        $post = Post::create([
            'title' => 'பொன்னியின் செல்வன் அத்தியாயம் 1',
            'title_slug' => 'ponniyin-selvan-part-1',
            'post_type' => 'article',
            'content' => '<p>ஆடிப் பெருக்கு விழா கோலாகலமாகத் தொடங்கியது.</p>',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
            'visibility' => 1,
        ]);

        $response = $this->get('/post/' . $post->title_slug);
        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertSee('ஆடிப் பெருக்கு விழா');
        $response->assertSee('main-search-input')
            ->assertDontSee('header-theme-btn')
            ->assertSee('floating-theme-btn')
            ->assertSee('header-lang-btn')
            ->assertSee('Login')
            ->assertSee('Register')
            ->assertSee('app.js');

        $this->actingAs($this->admin)
            ->get('/post/' . $post->title_slug)
            ->assertOk()
            ->assertSee('Admin Panel')
            ->assertSee('Logout')
            ->assertSee($this->category->name);
    }

    public function test_published_posts_appear_on_homepage_category_and_subcategory_pages()
    {
        $subcategory = $this->category->subcategories()->firstOrFail();
        $post = Post::create([
            'title' => 'Dynamic public story',
            'title_slug' => 'dynamic-public-story',
            'summary' => 'A story created in the admin post form.',
            'post_type' => 'article',
            'category_id' => $this->category->id,
            'subcategory_id' => $subcategory->id,
            'user_id' => $this->admin->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
        ]);
        Post::create([
            'title' => 'Hidden draft story',
            'title_slug' => 'hidden-draft-story',
            'post_type' => 'article',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 0,
            'visibility' => 1,
        ]);
        Post::create([
            'title' => 'Scheduled future story',
            'title_slug' => 'scheduled-future-story',
            'post_type' => 'article',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 1,
            'date_published' => now()->addDay(),
        ]);
        Post::create([
            'title' => 'Members only story',
            'title_slug' => 'members-only-story',
            'post_type' => 'article',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
            'visibility' => 1,
            'need_auth' => 1,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dynamic public story')
            ->assertSee($post->title_slug)
            ->assertDontSee('Hidden draft story')
            ->assertDontSee('Scheduled future story')
            ->assertDontSee('Members only story');

        $this->get(route('frontend.category', $this->category->name_slug))
            ->assertOk()
            ->assertSee('Dynamic public story')
            ->assertDontSee('Hidden draft story')
            ->assertDontSee('Scheduled future story')
            ->assertDontSee('Members only story');

        $this->get(route('frontend.subcategory', [$this->category->name_slug, $subcategory->name_slug]))
            ->assertOk()
            ->assertSee('Dynamic public story');
    }

    public function test_unpublished_post_cannot_be_opened_on_website()
    {
        $post = Post::create([
            'title' => 'Private draft',
            'title_slug' => 'private-draft',
            'post_type' => 'article',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 0,
            'visibility' => 1,
        ]);

        $this->get(route('frontend.post.show', $post->title_slug))->assertNotFound();
    }

    public function test_admin_can_view_edit_post_page_and_update_post()
    {
        $post = Post::create([
            'title' => 'பழைய தலைப்பு',
            'title_slug' => 'old-slug',
            'post_type' => 'article',
            'content' => 'Old content',
            'category_id' => $this->category->id,
            'user_id' => $this->admin->id,
            'status' => 1,
            'visibility' => 1,
        ]);

        $editResponse = $this->actingAs($this->admin)->get(route('admin.posts.edit', $post->id));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Update Article');
        $editResponse->assertSee('பழைய தலைப்பு');
        $editResponse->assertSee('lg:col-span-9', false);
        $editResponse->assertSee('lg:col-span-3', false);

        $updateResponse = $this->actingAs($this->admin)->put(route('admin.posts.update', $post->id), [
            'title' => 'புதிய திருத்தப்பட்ட தலைப்பு',
            'summary' => 'Updated summary',
            'category_id' => $this->category->id,
            'content' => 'Updated content',
            'status' => 1,
        ]);

        $updateResponse->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'புதிய திருத்தப்பட்ட தலைப்பு',
        ]);
    }
}
