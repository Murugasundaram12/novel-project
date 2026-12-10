<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Models\User;
use App\Services\RankingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompetitionCategoryMatchingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $author;
    protected Category $loveCat;
    protected Category $loveSubCat;
    protected Category $thrillerCat;
    protected Category $thrillerSubCat;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 1]);
        $this->author = User::factory()->create(['role' => User::ROLE_AUTHOR, 'status' => 1]);

        $this->loveCat = Category::create([
            'lang_id' => 1,
            'name' => 'Love',
            'name_slug' => 'love',
            'parent_id' => 0,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $this->loveSubCat = Category::create([
            'lang_id' => 1,
            'name' => 'Youth Love',
            'name_slug' => 'youth-love',
            'parent_id' => $this->loveCat->id,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);

        $this->thrillerCat = Category::create([
            'lang_id' => 1,
            'name' => 'Thriller',
            'name_slug' => 'thriller',
            'parent_id' => 0,
            'category_order' => 2,
            'show_on_menu' => 1,
        ]);

        $this->thrillerSubCat = Category::create([
            'lang_id' => 1,
            'name' => 'Detective',
            'name_slug' => 'detective',
            'parent_id' => $this->thrillerCat->id,
            'category_order' => 1,
            'show_on_menu' => 1,
        ]);
    }

    protected function makeStory(string $title, Category $cat, ?Category $sub = null, int $views = 0): Post
    {
        $post = Post::create([
            'lang_id' => 1,
            'title' => $title,
            'title_slug' => \Illuminate\Support\Str::slug($title),
            'category_id' => $cat->id,
            'subcategory_id' => $sub?->id,
            'user_id' => $this->author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Story body</p>',
            'status' => 1,
            'visibility' => 1,
            'date_published' => now()->subMinute(),
        ]);

        if ($views > 0) {
            $post->forceFill(['pageviews' => $views])->save();
        }

        return $post;
    }

    public function test_1_2_3_competition_requires_valid_parent_category_on_create_and_update(): void
    {
        // 1. Cannot create without category_id
        $this->actingAs($this->admin)
            ->post(route('admin.competitions.store'), [
                'title' => 'No Category Comp',
                'status' => 'live',
            ])
            ->assertSessionHasErrors('category_id');

        // 3. Cannot create using a subcategory ID
        $this->actingAs($this->admin)
            ->post(route('admin.competitions.store'), [
                'title' => 'Subcategory Comp',
                'category_id' => $this->loveSubCat->id,
                'status' => 'live',
            ])
            ->assertSessionHasErrors('category_id');

        // Valid parent category succeeds
        $this->actingAs($this->admin)
            ->post(route('admin.competitions.store'), [
                'title' => 'Love Comp',
                'category_id' => $this->loveCat->id,
                'status' => 'live',
            ])
            ->assertRedirect(route('admin.competitions.index'));

        $comp = Competition::where('title', 'Love Comp')->firstOrFail();

        // 2. Cannot update with null category_id
        $this->actingAs($this->admin)
            ->put(route('admin.competitions.update', $comp), [
                'title' => 'Love Comp',
                'category_id' => null,
                'status' => 'live',
            ])
            ->assertSessionHasErrors('category_id');

        // 3b. Cannot update with subcategory ID
        $this->actingAs($this->admin)
            ->put(route('admin.competitions.update', $comp), [
                'title' => 'Love Comp',
                'category_id' => $this->loveSubCat->id,
                'status' => 'live',
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertSame($this->loveCat->id, (int) $comp->fresh()->category_id);
    }

    public function test_4_5_6_7_story_category_matching_subcategories_and_direct_http_protection(): void
    {
        $loveComp = Competition::create([
            'title' => 'Love Writing Contest',
            'slug' => 'love-writing-contest',
            'category_id' => $this->loveCat->id,
            'status' => 'live',
            'created_by' => $this->admin->id,
        ]);

        $loveStoryWithSub = $this->makeStory('Love With Sub', $this->loveCat, $this->loveSubCat);
        $loveStoryNoSub = $this->makeStory('Love No Sub', $this->loveCat, null);
        $thrillerStory = $this->makeStory('Thriller Story', $this->thrillerCat, $this->thrillerSubCat);

        // Frontend entry request form shows competition category metadata
        $this->actingAs($this->author)
            ->get(route('competitions.entry_request'))
            ->assertOk()
            ->assertSee('data-category-id="' . $this->loveCat->id . '"', false)
            ->assertSee('filterStoriesByCompetitionCategory', false);

        // 5 & 6. Mismatched category rejected on direct HTTP POST
        $this->actingAs($this->author)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $loveComp->id,
                'post_id' => $thrillerStory->id,
            ])
            ->assertSessionHas('error');
        $this->assertDatabaseMissing('competition_entries', ['post_id' => $thrillerStory->id]);

        // Competition with null category_id cannot accept submissions via direct POST
        $nullComp = Competition::create([
            'title' => 'Legacy Null Cat',
            'slug' => 'legacy-null-cat',
            'category_id' => null,
            'status' => 'live',
            'created_by' => $this->admin->id,
        ]);
        $this->actingAs($this->author)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $nullComp->id,
                'post_id' => $loveStoryNoSub->id,
            ])
            ->assertSessionHas('error');

        // 4 & 7. Matching category (both with child subcategory and without subcategory) succeeds
        $this->actingAs($this->author)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $loveComp->id,
                'post_id' => $loveStoryWithSub->id,
            ])
            ->assertSessionHas('success');

        $this->actingAs($this->author)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $loveComp->id,
                'post_id' => $loveStoryNoSub->id,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('competition_entries', ['competition_id' => $loveComp->id, 'post_id' => $loveStoryWithSub->id]);
        $this->assertDatabaseHas('competition_entries', ['competition_id' => $loveComp->id, 'post_id' => $loveStoryNoSub->id]);
    }

    public function test_8_invalid_parent_subcategory_relationship_rejected_on_story(): void
    {
        $this->actingAs($this->author)
            ->post(route('admin.posts.store'), [
                'post_type' => Post::FORMAT_ARTICLE,
                'title' => 'Mismatched Sub Story',
                'category_id' => $this->loveCat->id,
                'subcategory_id' => $this->thrillerSubCat->id, // belongs to thrillerCat!
                'content' => '<p>Body</p>',
                'status' => 1,
            ])
            ->assertSessionHasErrors('subcategory_id');
    }

    public function test_9_admin_cannot_approve_entry_after_story_category_changes(): void
    {
        $loveComp = Competition::create([
            'title' => 'Strict Love Contest',
            'slug' => 'strict-love-contest',
            'category_id' => $this->loveCat->id,
            'status' => 'live',
            'created_by' => $this->admin->id,
        ]);

        $story = $this->makeStory('Shifted Category Story', $this->loveCat);

        $entry = CompetitionEntry::create([
            'competition_id' => $loveComp->id,
            'post_id' => $story->id,
            'user_id' => $this->author->id,
            'status' => 'pending',
        ]);

        // Author/Admin moves the story to Thriller while entry is pending
        $story->update([
            'category_id' => $this->thrillerCat->id,
            'subcategory_id' => $this->thrillerSubCat->id,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.competitions.entries.approve', $entry))
            ->assertSessionHas('error');

        $this->assertSame('pending', $entry->fresh()->status);
    }

    public function test_10_11_12_13_leaderboard_excludes_mismatched_and_preserves_frozen_and_valid_entries(): void
    {
        $loveComp = Competition::create([
            'title' => 'Leaderboard Category Contest',
            'slug' => 'leaderboard-category-contest',
            'category_id' => $this->loveCat->id,
            'status' => 'live',
            'created_by' => $this->admin->id,
        ]);

        $matchingWithSub = $this->makeStory('Matching With Sub', $this->loveCat, $this->loveSubCat, 100);
        $matchingNoSub = $this->makeStory('Matching No Sub', $this->loveCat, null, 80);
        $mismatchedPost = $this->makeStory('Mismatched Approved', $this->thrillerCat, null, 999);

        $e1 = CompetitionEntry::create([
            'competition_id' => $loveComp->id,
            'post_id' => $matchingWithSub->id,
            'user_id' => $this->author->id,
            'status' => 'approved',
        ]);
        $e2 = CompetitionEntry::create([
            'competition_id' => $loveComp->id,
            'post_id' => $matchingNoSub->id,
            'user_id' => $this->author->id,
            'status' => 'approved',
        ]);
        CompetitionEntry::create([
            'competition_id' => $loveComp->id,
            'post_id' => $mismatchedPost->id,
            'user_id' => $this->author->id,
            'status' => 'approved',
        ]);

        $rankingService = app(RankingService::class);
        $liveBoard = $rankingService->getCompetitionLeaderboard($loveComp);

        // 10 & 11 & 13: Only matching stories (with or without child subcat) appear; mismatched excluded
        $this->assertCount(2, $liveBoard);
        $this->assertSame([$matchingWithSub->id, $matchingNoSub->id], $liveBoard->pluck('post.id')->all());

        // 12. Freeze leaderboard and verify snapshot stays unchanged even if post category changes post-freeze
        $loveComp->update([
            'status' => 'closed',
            'frozen_at' => now(),
            'frozen_by' => $this->admin->id,
        ]);
        $e1->update([
            'frozen_rank' => 1,
            'frozen_score' => 60.0,
            'frozen_views' => 100,
            'frozen_comments' => 0,
            'frozen_reactions' => 0,
        ]);
        $e2->update([
            'frozen_rank' => 2,
            'frozen_score' => 48.0,
            'frozen_views' => 80,
            'frozen_comments' => 0,
            'frozen_reactions' => 0,
        ]);

        $matchingWithSub->update(['category_id' => $this->thrillerCat->id]);

        $frozenBoard = $rankingService->getCompetitionLeaderboard($loveComp->fresh());
        $this->assertCount(2, $frozenBoard);
        $this->assertTrue($frozenBoard->first()->is_frozen);
        $this->assertSame($e1->id, $frozenBoard->first()->entry->id);
    }
}
