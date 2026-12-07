<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\NovelRating;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NovelRatingSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $author;
    protected User $reader1;
    protected User $reader2;
    protected User $bannedUser;
    protected Category $category;
    protected Post $publishedPost;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminUserSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(GeneralSettingsSeeder::class);

        $this->admin = User::where('email', 'admin@gmail.com')->first();
        $this->category = Category::where('parent_id', 0)->first();

        $this->author = User::factory()->create([
            'name' => 'Author Suja',
            'username' => 'author_suja',
            'slug' => 'author-suja',
            'role' => User::ROLE_AUTHOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->reader1 = User::factory()->create([
            'name' => 'Reader One',
            'username' => 'reader_one',
            'slug' => 'reader-one',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->reader2 = User::factory()->create([
            'name' => 'Reader Two',
            'username' => 'reader_two',
            'slug' => 'reader-two',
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

        $this->publishedPost = Post::create([
            'title' => 'Test Novel Story',
            'title_slug' => 'test-novel-story',
            'summary' => 'A gripping test story.',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subDay(),
        ]);
    }

    public function test_guest_cannot_submit_rating(): void
    {
        $response = $this->postJson(route('posts.rating.store', $this->publishedPost->id), [
            'rating' => 5,
            'review_text' => 'Great!',
        ]);

        $response->assertStatus(401);
        $this->assertDatabaseCount('novel_ratings', 0);
    }

    public function test_active_authenticated_user_can_submit_rating(): void
    {
        $response = $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 5,
                'review_text' => 'Loved this novel.',
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'average_rating' => 5.0,
                'rating_count' => 1,
                'user_rating' => [
                    'rating' => 5,
                    'review_text' => 'Loved this novel.',
                    'review_status' => NovelRating::REVIEW_STATUS_PENDING,
                ],
            ]);

        $this->assertDatabaseHas('novel_ratings', [
            'post_id' => $this->publishedPost->id,
            'user_id' => $this->reader1->id,
            'rating' => 5,
            'review_status' => NovelRating::REVIEW_STATUS_PENDING,
        ]);
    }

    public function test_banned_user_cannot_submit_rating(): void
    {
        $response = $this->actingAs($this->bannedUser)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 4,
            ]);

        $response->assertStatus(403);
        $this->assertDatabaseCount('novel_ratings', 0);
    }

    public function test_rating_validation_boundaries(): void
    {
        // Rating 1 accepted
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 1])
            ->assertOk();

        // Rating 5 accepted
        $this->actingAs($this->reader2)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 5])
            ->assertOk();

        // Rating 0 rejected
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 0])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['rating']);

        // Rating 6 rejected
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 6])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['rating']);

        // Missing rating rejected
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['review_text' => 'Only text'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['rating']);

        // Review exceeding 2000 characters rejected
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 4,
                'review_text' => str_repeat('a', 2001),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['review_text']);
    }

    public function test_optional_review_can_be_empty(): void
    {
        $response = $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 4,
                'review_text' => '',
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'user_rating' => [
                    'rating' => 4,
                    'review_text' => null,
                    'review_status' => null,
                ],
            ]);
    }

    public function test_duplicate_rating_updates_existing_record_and_unique_constraint_enforced(): void
    {
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 3,
            ])->assertOk();

        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 5,
            ])->assertOk();

        $this->assertDatabaseCount('novel_ratings', 1);
        $this->assertDatabaseHas('novel_ratings', [
            'post_id' => $this->publishedPost->id,
            'user_id' => $this->reader1->id,
            'rating' => 5,
        ]);

        // Two different users can rate the same post
        $this->actingAs($this->reader2)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 4,
            ])->assertOk();

        $this->assertDatabaseCount('novel_ratings', 2);

        // Direct DB duplicate insert violates unique constraint
        $this->expectException(QueryException::class);
        NovelRating::create([
            'post_id' => $this->publishedPost->id,
            'user_id' => $this->reader1->id,
            'rating' => 2,
        ]);
    }

    public function test_author_cannot_rate_own_post_via_ui_or_direct_http(): void
    {
        // Frontend hides active form and displays self-rating message
        $this->actingAs($this->author)
            ->get(route('frontend.post.show', $this->publishedPost->title_slug))
            ->assertOk()
            ->assertSee('You cannot rate your own post.')
            ->assertDontSee('id="novel-rating-form"', false);

        // Direct HTTP POST is blocked server-side
        $this->actingAs($this->author)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 5,
                'review_text' => 'Self praise',
            ])
            ->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'You cannot rate your own post.',
            ]);

        $this->assertDatabaseCount('novel_ratings', 0);
    }

    public function test_all_supported_post_types_can_be_rated(): void
    {
        $types = [
            Post::FORMAT_ARTICLE,
            Post::FORMAT_AUDIO,
            Post::FORMAT_GALLERY,
            Post::FORMAT_SORTED_LIST,
            Post::FORMAT_VIDEO,
            Post::FORMAT_TRIVIA_QUIZ,
            Post::FORMAT_PERSONALITY_QUIZ,
        ];

        foreach ($types as $index => $type) {
            $post = Post::create([
                'title' => "Type {$type} Post",
                'title_slug' => "type-{$type}-post-{$index}",
                'category_id' => $this->category->id,
                'user_id' => $this->author->id,
                'post_type' => $type,
                'status' => 1,
                'visibility' => 1,
            ]);

            $this->actingAs($this->reader1)
                ->postJson(route('posts.rating.store', $post->id), ['rating' => 5])
                ->assertOk()
                ->assertJson(['success' => true, 'average_rating' => 5.0]);
        }

        $this->assertDatabaseCount('novel_ratings', count($types));
    }

    public function test_hidden_unpublished_and_future_scheduled_posts_cannot_be_rated(): void
    {
        $hiddenPost = Post::create([
            'title' => 'Hidden Post',
            'title_slug' => 'hidden-post',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 0,
        ]);

        $unpublishedPost = Post::create([
            'title' => 'Draft Post',
            'title_slug' => 'draft-post',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 0,
            'visibility' => 1,
        ]);

        $scheduledPost = Post::create([
            'title' => 'Future Post',
            'title_slug' => 'future-post',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => true,
            'date_published' => now()->addDays(3),
        ]);

        foreach ([$hiddenPost, $unpublishedPost, $scheduledPost] as $restricted) {
            $this->actingAs($this->reader1)
                ->postJson(route('posts.rating.store', $restricted->id), ['rating' => 5])
                ->assertStatus(404);
        }

        $this->assertDatabaseCount('novel_ratings', 0);
    }

    public function test_review_moderation_workflow_and_public_visibility(): void
    {
        // Reader 1 submits 5-star with review
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 5,
                'review_text' => 'Pending review text should stay hidden.',
            ])->assertOk();

        // Pending rating counts immediately in summary, but review text is hidden publicly (to other users / guests)
        $this->actingAs($this->reader2)
            ->get(route('frontend.post.show', $this->publishedPost->title_slug))
            ->assertOk()
            ->assertSee('5.0')
            ->assertSee('1 rating')
            ->assertDontSee('Pending review text should stay hidden.');

        $rating = NovelRating::first();

        // Ordinary user cannot access admin moderation endpoints
        $this->actingAs($this->reader1)
            ->get(route('admin.ratings.index'))
            ->assertStatus(403);

        // Admin approves review
        $this->actingAs($this->admin)
            ->post(route('admin.ratings.approve', $rating->id))
            ->assertRedirect();

        $rating->refresh();
        $this->assertEquals(NovelRating::REVIEW_STATUS_APPROVED, $rating->review_status);
        $this->assertEquals($this->admin->id, $rating->reviewed_by);
        $this->assertNotNull($rating->reviewed_at);

        // Approved review is visible publicly
        $this->actingAs($this->reader2)
            ->get(route('frontend.post.show', $this->publishedPost->title_slug))
            ->assertOk()
            ->assertSee('Pending review text should stay hidden.');

        // Editing an approved review returns it to pending
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 5,
                'review_text' => 'Edited review text awaiting re-approval.',
            ])->assertOk();

        $rating->refresh();
        $this->assertEquals(NovelRating::REVIEW_STATUS_PENDING, $rating->review_status);

        // Admin rejects review -> numeric rating remains, review text stays hidden
        $this->actingAs($this->admin)
            ->post(route('admin.ratings.reject', $rating->id))
            ->assertRedirect();

        $rating->refresh();
        $this->assertEquals(NovelRating::REVIEW_STATUS_REJECTED, $rating->review_status);
        $this->assertEquals(5, $rating->rating);

        $this->actingAs($this->reader2)
            ->get(route('frontend.post.show', $this->publishedPost->title_slug))
            ->assertOk()
            ->assertSee('5.0')
            ->assertDontSee('Edited review text awaiting re-approval.');

        // Removing review text clears text & moderation info while retaining star rating
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 4,
                'review_text' => '',
            ])->assertOk();

        $rating->refresh();
        $this->assertEquals(4, $rating->rating);
        $this->assertNull($rating->review_text);
        $this->assertNull($rating->review_status);

        // Admin deleting entire rating removes it from average
        $this->actingAs($this->admin)
            ->delete(route('admin.ratings.destroy', $rating->id))
            ->assertRedirect();

        $this->assertDatabaseCount('novel_ratings', 0);
        $summary = $this->publishedPost->getRatingSummary();
        $this->assertEquals(0.0, $summary['average']);
        $this->assertEquals(0, $summary['count']);
    }

    public function test_rating_calculations_and_star_distribution(): void
    {
        $reader3 = User::factory()->create(['role' => User::ROLE_USER, 'status' => User::STATUS_ACTIVE]);

        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 5, 'review_text' => 'Pending'])
            ->assertOk();

        $this->actingAs($this->reader2)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 4])
            ->assertOk();

        $res = $this->actingAs($reader3)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 3]);

        // (5 + 4 + 3) / 3 = 4.0
        $res->assertOk()->assertJson([
            'average_rating' => 4.0,
            'average_formatted' => '4.0',
            'rating_count' => 3,
            'distribution' => [
                5 => 1,
                4 => 1,
                3 => 1,
                2 => 0,
                1 => 0,
            ],
        ]);

        // Updating reader3 from 3 to 5 => (5 + 4 + 5) / 3 = 4.7
        $updateRes = $this->actingAs($reader3)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 5]);

        $updateRes->assertOk()->assertJson([
            'average_rating' => 4.7,
            'average_formatted' => '4.7',
            'rating_count' => 3,
            'distribution' => [
                5 => 2,
                4 => 1,
                3 => 0,
                2 => 0,
                1 => 0,
            ],
        ]);
    }

    public function test_post_cards_display_real_rating_summaries(): void
    {
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), ['rating' => 5])
            ->assertOk();

        // Homepage
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('"rating_avg":"5.0"', false)
            ->assertSee('"rating_count":1', false);

        // Category page
        $this->get(route('frontend.category', $this->category->name_slug))
            ->assertOk()
            ->assertSee('★ 5.0 (1)');

        // Author profile
        $this->get(route('frontend.author.profile', $this->author->slug))
            ->assertOk()
            ->assertSee('★ 5.0 (1)');

        // Related post badge rendering on another post's detail page
        $secondPost = Post::create([
            'title' => 'Second Related Novel',
            'title_slug' => 'second-related-novel',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subDay(),
        ]);

        $this->get(route('frontend.post.show', $secondPost->title_slug))
            ->assertOk()
            ->assertSee('★ 5.0 (1)')
            ->assertSee('id="rating-avg-stars"', false)
            ->assertSee('id="clear-review-btn"', false);
    }

    public function test_admin_review_index_filters_bulk_approve_and_clear_review_text(): void
    {
        $secondPost = Post::create([
            'title' => 'Mystic Horizon',
            'title_slug' => 'mystic-horizon',
            'category_id' => $this->category->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subDay(),
        ]);

        $r1 = NovelRating::create([
            'post_id' => $this->publishedPost->id,
            'user_id' => $this->reader1->id,
            'rating' => 5,
            'review_text' => 'First pending review',
            'review_status' => NovelRating::REVIEW_STATUS_PENDING,
        ]);

        $r2 = NovelRating::create([
            'post_id' => $secondPost->id,
            'user_id' => $this->reader2->id,
            'rating' => 4,
            'review_text' => 'Second pending review',
            'review_status' => NovelRating::REVIEW_STATUS_PENDING,
        ]);

        // Status + post_search + reviewer_search + date range filters
        $today = now()->toDateString();
        $this->actingAs($this->admin)
            ->get(route('admin.ratings.index', [
                'status' => 'pending',
                'post_search' => 'Mystic',
                'reviewer_search' => 'Reader Two',
                'date_from' => $today,
                'date_to' => $today,
            ]))
            ->assertOk()
            ->assertSee('Second pending review')
            ->assertDontSee('First pending review');

        // Bulk approve
        $this->actingAs($this->admin)
            ->post(route('admin.ratings.bulk_approve'), [
                'rating_ids' => [$r1->id, $r2->id],
            ])
            ->assertRedirect();

        $r1->refresh();
        $r2->refresh();
        $this->assertEquals(NovelRating::REVIEW_STATUS_APPROVED, $r1->review_status);
        $this->assertEquals(NovelRating::REVIEW_STATUS_APPROVED, $r2->review_status);

        // Approved tab shows both; rejected tab shows neither
        $this->actingAs($this->admin)
            ->get(route('admin.ratings.index', ['status' => 'approved']))
            ->assertOk()
            ->assertSee('First pending review')
            ->assertSee('Second pending review');

        // Clear review text while preserving numeric rating
        $this->actingAs($this->admin)
            ->delete(route('admin.ratings.destroy_review_text', $r1->id))
            ->assertRedirect();

        $r1->refresh();
        $this->assertEquals(5, $r1->rating);
        $this->assertNull($r1->review_text);
        $this->assertNull($r1->review_status);
        $this->assertNull($r1->reviewed_by);
        $this->assertNull($r1->reviewed_at);
    }

    public function test_moderator_permission_enforcement_for_rating_reviews(): void
    {
        $moderator = User::factory()->create([
            'name' => 'Mod User',
            'username' => 'mod_user',
            'slug' => 'mod-user',
            'role' => User::ROLE_MODERATOR,
            'status' => User::STATUS_ACTIVE,
        ]);

        // Moderator with manage_comments enabled can access
        RolePermission::where('role', User::ROLE_MODERATOR)->update([
            'admin_panel_access' => true,
            'manage_comments' => true,
        ]);
        RolePermission::clearPermissionCache();

        $this->actingAs($moderator)
            ->get(route('admin.ratings.index'))
            ->assertOk();

        // Moderator with manage_comments disabled receives 403
        RolePermission::where('role', User::ROLE_MODERATOR)->update([
            'admin_panel_access' => true,
            'manage_comments' => false,
        ]);
        RolePermission::clearPermissionCache();

        $this->actingAs($moderator)
            ->get(route('admin.ratings.index'))
            ->assertStatus(403);
    }

    public function test_updating_only_numeric_rating_keeps_approved_review_approved(): void
    {
        $rating = NovelRating::create([
            'post_id' => $this->publishedPost->id,
            'user_id' => $this->reader1->id,
            'rating' => 4,
            'review_text' => 'Solid story overall.',
            'review_status' => NovelRating::REVIEW_STATUS_APPROVED,
            'reviewed_by' => $this->admin->id,
            'reviewed_at' => now()->subHour(),
        ]);

        // Update star rating from 4 to 5 without altering review_text
        $this->actingAs($this->reader1)
            ->postJson(route('posts.rating.store', $this->publishedPost->id), [
                'rating' => 5,
                'review_text' => 'Solid story overall.',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'average_rating' => 5.0,
                'user_rating' => [
                    'rating' => 5,
                    'review_text' => 'Solid story overall.',
                    'review_status' => NovelRating::REVIEW_STATUS_APPROVED,
                ],
            ]);

        $rating->refresh();
        $this->assertEquals(5, $rating->rating);
        $this->assertEquals(NovelRating::REVIEW_STATUS_APPROVED, $rating->review_status);
        $this->assertEquals($this->admin->id, $rating->reviewed_by);
    }
}
