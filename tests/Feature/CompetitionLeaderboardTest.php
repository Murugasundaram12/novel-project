<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Models\Reaction;
use App\Models\RolePermission;
use App\Models\User;
use App\Services\RankingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CompetitionLeaderboardTest extends TestCase
{
    use RefreshDatabase;

    protected function makeUser(string $suffix, string $role = User::ROLE_AUTHOR): User
    {
        return User::create([
            'username' => 'cl_' . $suffix,
            'name' => 'CL ' . $suffix,
            'email' => "cl_{$suffix}@example.com",
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => User::STATUS_ACTIVE,
            'slug' => 'cl-' . $suffix,
        ]);
    }

    protected function makeCategory(): Category
    {
        return Category::create([
            'lang_id' => 1,
            'name' => 'Historical',
            'name_slug' => 'historical-' . uniqid(),
            'parent_id' => 0,
            'show_on_menu' => 0,
        ]);
    }

    protected function makePost(User $author, Category $category, string $title, int $pageviews = 0, array $overrides = []): Post
    {
        $post = Post::create(array_merge([
            'lang_id' => 1,
            'title' => $title,
            'title_slug' => Str::slug($title) . '-' . uniqid(),
            'summary' => 'Summary',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Body</p>',
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'need_auth' => false,
            'date_published' => now()->subHour(),
        ], $overrides));

        if ($pageviews > 0) {
            $post->forceFill(['pageviews' => $pageviews])->save();
        }

        return $post;
    }

    public function test_competition_leaderboard_normalizes_and_weights_60_20_20_and_filters_eligible_entries(): void
    {
        $author1 = $this->makeUser('a1');
        $author2 = $this->makeUser('a2');
        $category = $this->makeCategory();

        $competition = Competition::create([
            'title' => 'Grand Tamil Novel Contest',
            'slug' => 'grand-tamil-novel-contest',
            'badge_text' => 'GRAND CONTEST',
            'prize_pool' => '₹25,000',
            'cover_image' => 'assets/covers/ponniyin_selvan.svg',
            'status' => 'live',
            'created_by' => $author1->id,
        ]);

        $otherCompetition = Competition::create([
            'title' => 'Other Contest',
            'slug' => 'other-contest',
            'status' => 'live',
            'created_by' => $author1->id,
        ]);

        // Eligible Story A: 1000 views, 10 approved comments (+5 pending ignored), 20 positive reactions (+50 dislikes ignored)
        $storyA = $this->makePost($author1, $category, 'Story Alpha', 1000);
        for ($i = 0; $i < 10; $i++) {
            Comment::create(['post_id' => $storyA->id, 'name' => 'R', 'email' => 'r@e.com', 'comment' => 'Nice', 'status' => 1]);
        }
        for ($i = 0; $i < 5; $i++) {
            Comment::create(['post_id' => $storyA->id, 'name' => 'R', 'email' => 'r@e.com', 'comment' => 'Pending', 'status' => 0]);
        }
        Reaction::create(['post_id' => $storyA->id, 're_like' => 12, 're_love' => 8, 're_dislike' => 50]);

        // Eligible Story B: 500 views, 20 approved comments, 10 positive reactions
        $storyB = $this->makePost($author2, $category, 'Story Beta', 500);
        for ($i = 0; $i < 20; $i++) {
            Comment::create(['post_id' => $storyB->id, 'name' => 'R', 'email' => 'r@e.com', 'comment' => 'Good', 'status' => 1]);
        }
        Reaction::create(['post_id' => $storyB->id, 're_wow' => 10]);

        // Ineligible entries: pending, rejected, draft post, auth-only post, and entry in another competition
        $pendingPost = $this->makePost($author1, $category, 'Pending Entry Story', 9999);
        $rejectedPost = $this->makePost($author1, $category, 'Rejected Entry Story', 9999);
        $draftPost = $this->makePost($author1, $category, 'Draft Entry Story', 9999, ['status' => 0]);
        $authPost = $this->makePost($author1, $category, 'Members Only Entry', 9999, ['need_auth' => true]);
        $otherCompPost = $this->makePost($author2, $category, 'Other Contest Story', 9999);

        CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $storyA->id, 'user_id' => $author1->id, 'status' => 'approved']);
        CompetitionEntry::create([
            'competition_id' => $competition->id,
            'post_id' => $storyB->id,
            'user_id' => $author2->id,
            'status' => 'approved',
            'is_winner' => true,
            'winner_rank' => 1,
            'winner_title' => 'Jury Winner',
        ]);
        CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $pendingPost->id, 'user_id' => $author1->id, 'status' => 'pending']);
        CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $rejectedPost->id, 'user_id' => $author1->id, 'status' => 'rejected']);
        CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $draftPost->id, 'user_id' => $author1->id, 'status' => 'approved']);
        CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $authPost->id, 'user_id' => $author1->id, 'status' => 'approved']);
        CompetitionEntry::create(['competition_id' => $otherCompetition->id, 'post_id' => $otherCompPost->id, 'user_id' => $author2->id, 'status' => 'approved']);

        $rankingService = app(RankingService::class);
        $leaderboard = $rankingService->getCompetitionLeaderboard($competition);

        // Only Story Alpha & Story Beta are eligible (other 5 excluded, so maxViews = 1000)
        $this->assertCount(2, $leaderboard);

        // Story Alpha: (1000/1000)*100*0.60 + (10/20)*100*0.20 + (20/20)*100*0.20 = 60 + 10 + 20 = 90.0
        $first = $leaderboard[0];
        $this->assertSame(1, $first->rank);
        $this->assertSame($storyA->id, $first->post->id);
        $this->assertSame(1000, $first->raw_views);
        $this->assertSame(10, $first->raw_comments);
        $this->assertSame(20, $first->raw_reactions);
        $this->assertSame(100.0, $first->views_scaled);
        $this->assertSame(50.0, $first->comments_scaled);
        $this->assertSame(100.0, $first->reactions_scaled);
        $this->assertSame(60.0, $first->views_score);
        $this->assertSame(10.0, $first->comments_score);
        $this->assertSame(20.0, $first->reactions_score);
        $this->assertSame(90.0, $first->final_score);

        // Story Beta: (500/1000)*100*0.60 + (20/20)*100*0.20 + (10/20)*100*0.20 = 30 + 20 + 10 = 60.0
        $second = $leaderboard[1];
        $this->assertSame(2, $second->rank);
        $this->assertSame($storyB->id, $second->post->id);
        $this->assertSame(60.0, $second->final_score);

        // Competition detail page renders leaderboard, weights, breakdown, cover banner, and preserves manual Jury Winner
        $this->get(route('competitions.show', $competition->slug))
            ->assertOk()
            ->assertSee('Competition Leaderboard')
            ->assertSee('Views: 60%')
            ->assertSee('Comments: 20%')
            ->assertSee('Reactions: 20%')
            ->assertSee('Score Breakdown')
            ->assertSee('90.0')
            ->assertSee('60.0')
            ->assertSee('Jury Winner')
            ->assertSee('ponniyin_selvan.svg')
            ->assertDontSee('Pending Entry Story')
            ->assertDontSee('Rejected Entry Story')
            ->assertDontSee('Draft Entry Story')
            ->assertDontSee('Members Only Entry')
            ->assertDontSee('Other Contest Story');

        // General story & writer rankings remain unaffected (ranks by views across all visible posts without competition score)
        $generalStories = $rankingService->getStoryRankings('all', 10);
        $this->assertSame($otherCompPost->id, $generalStories->first()->id);
        $this->assertSame(1000, $generalStories->firstWhere('id', $storyA->id)->period_views);
        $this->assertFalse(isset($generalStories->first()->final_score));
    }

    public function test_zero_max_metrics_equal_scores_deterministic_order_and_authorization(): void
    {
        RolePermission::updateOrCreate(['role' => User::ROLE_AUTHOR], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'manage_all_posts' => 0,
        ]);

        $author = $this->makeUser('z1');
        $category = $this->makeCategory();
        $competition = Competition::create([
            'title' => 'Zero Metric Contest',
            'slug' => 'zero-metric-contest',
            'category_id' => $category->id,
            'status' => 'live',
            'created_by' => $author->id,
        ]);

        $post1 = $this->makePost($author, $category, 'Zero Story One', 0);
        $post2 = $this->makePost($author, $category, 'Zero Story Two', 0);

        $entry1 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $post1->id, 'user_id' => $author->id, 'status' => 'approved']);
        $entry2 = CompetitionEntry::create(['competition_id' => $competition->id, 'post_id' => $post2->id, 'user_id' => $author->id, 'status' => 'approved']);

        $leaderboard = app(RankingService::class)->getCompetitionLeaderboard($competition);

        $this->assertCount(2, $leaderboard);
        $this->assertSame(0.0, $leaderboard[0]->final_score);
        $this->assertSame(0.0, $leaderboard[1]->final_score);
        // Deterministic tie-breaking by post_id ASC
        $this->assertSame($post1->id, $leaderboard[0]->post->id);
        $this->assertSame($post2->id, $leaderboard[1]->post->id);
        $this->assertSame(1, $leaderboard[0]->rank);
        $this->assertSame(2, $leaderboard[1]->rank);

        // Unauthorized author cannot manipulate winner/ranking endpoints
        $this->actingAs($author)
            ->post(route('admin.competitions.entries.winner', $entry1), [
                'is_winner' => 1,
                'winner_rank' => 1,
            ])
            ->assertForbidden();

        // Client-submitted score fields on entry submission cannot alter scores
        $post3 = $this->makePost($author, $category, 'Submitted Story', 0);
        $this->actingAs($author)
            ->post(route('competitions.entry_request.store'), [
                'competition_id' => $competition->id,
                'post_id' => $post3->id,
                'final_score' => 100,
                'is_winner' => 1,
            ])
            ->assertSessionHas('success');

        $entry3 = CompetitionEntry::where('post_id', $post3->id)->firstOrFail();
        $this->assertSame('pending', $entry3->status);
        $this->assertFalse($entry3->is_winner);
    }
}
