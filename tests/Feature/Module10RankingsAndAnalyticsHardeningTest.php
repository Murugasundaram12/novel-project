<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\NovelRating;
use App\Models\Post;
use App\Models\PostPageview;
use App\Models\Reaction;
use App\Models\User;
use App\Services\RankingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class Module10RankingsAndAnalyticsHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function makeAuthor(string $suffix, int $status = User::STATUS_ACTIVE, string $role = User::ROLE_AUTHOR): User
    {
        return User::create([
            'username' => 'writer_' . $suffix,
            'name' => 'Writer ' . $suffix,
            'email' => "writer_{$suffix}@example.com",
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => $status,
            'slug' => 'writer-' . $suffix,
        ]);
    }

    protected function makeCategory(string $name = 'Fiction'): Category
    {
        return Category::create([
            'lang_id' => 1,
            'name' => $name,
            'name_slug' => Str::slug($name) . '-' . uniqid(),
            'parent_id' => 0,
            'show_on_menu' => 1,
        ]);
    }

    protected function makePost(User $author, Category $category, array $overrides = [], int $pageviews = 0): Post
    {
        $title = $overrides['title'] ?? 'Story ' . uniqid();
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

    protected function addDailyView(Post $post, Carbon $date, string $viewerKey): void
    {
        PostPageview::create([
            'post_id' => $post->id,
            'post_user_id' => $post->user_id,
            'viewer_key' => $viewerKey,
            'view_date' => $date->toDateString(),
        ]);
    }

    public function test_story_rankings_period_queries_work_with_ratings_and_exclude_invisible_and_paginate(): void
    {
        $author = $this->makeAuthor('sr');
        $reader = $this->makeAuthor('sr_reader', User::STATUS_ACTIVE, User::ROLE_USER);
        $category = $this->makeCategory('Drama');

        $visible = $this->makePost($author, $category, ['title' => 'Visible Ranked Story'], 50);
        $draft = $this->makePost($author, $category, ['title' => 'Draft Hidden Story', 'status' => 0], 500);
        $hidden = $this->makePost($author, $category, ['title' => 'Visibility Hidden Story', 'visibility' => 0], 500);
        $authOnly = $this->makePost($author, $category, ['title' => 'Members Only Story', 'need_auth' => true], 500);

        NovelRating::create([
            'post_id' => $visible->id,
            'user_id' => $reader->id,
            'rating' => 5,
        ]);

        foreach ([$visible, $draft, $hidden, $authOnly] as $p) {
            $this->addDailyView($p, Carbon::today(), 'g:today_' . $p->id);
            $this->addDailyView($p, Carbon::now()->startOfWeek(), 'g:week_' . $p->id);
            $this->addDailyView($p, Carbon::now()->startOfMonth(), 'g:month_' . $p->id);
            $this->addDailyView($p, Carbon::now()->subMonthNoOverflow()->startOfMonth(), 'g:lastm_' . $p->id);
        }

        foreach (['today', 'week', 'month', 'last_month', 'all'] as $period) {
            $this->get(route('rankings.stories', ['period' => $period]))
                ->assertOk()
                ->assertSee('Visible Ranked Story')
                ->assertDontSee('Draft Hidden Story')
                ->assertDontSee('Visibility Hidden Story')
                ->assertDontSee('Members Only Story');
        }

        $this->get('/')->assertOk()->assertSee('Visible Ranked Story');

        // Create 26 visible stories to verify pagination preserves period & ordering
        for ($i = 1; $i <= 26; $i++) {
            $s = $this->makePost($author, $category, ['title' => sprintf('Paged Story %02d', $i)], 10);
            $this->addDailyView($s, Carbon::today(), 'g:paged_' . $i);
        }

        $this->get(route('rankings.stories', ['period' => 'today', 'page' => 2]))
            ->assertOk()
            ->assertSee('?period=today&amp;page=1', false);
    }

    public function test_writer_rankings_visibility_parity_xp_formula_and_pagination(): void
    {
        $category = $this->makeCategory('SciFi');
        $authorA = $this->makeAuthor('wa');
        $authorB = $this->makeAuthor('wb');
        $reader = $this->makeAuthor('wreader', User::STATUS_ACTIVE, User::ROLE_USER);

        $publicPost = $this->makePost($authorA, $category, ['title' => 'Public A'], 20);
        // need_auth & future-dated posts must NOT inflate guest writer rankings
        $authPost = $this->makePost($authorB, $category, ['title' => 'AuthOnly B', 'need_auth' => true], 500);
        $futurePost = $this->makePost($authorB, $category, [
            'title' => 'Future B',
            'is_scheduled' => 1,
            'date_published' => now()->addDays(3),
        ], 500);

        $this->addDailyView($publicPost, Carbon::today(), 'g:wa1');
        $this->addDailyView($authPost, Carbon::today(), 'g:wb1');
        $this->addDailyView($futurePost, Carbon::today(), 'g:wb2');

        Reaction::create([
            'post_id' => $publicPost->id,
            're_like' => 2,
            're_dislike' => 10, // excluded from positive XP
        ]);
        Reaction::create([
            'post_id' => $authPost->id,
            're_like' => 99,
        ]);

        NovelRating::create([
            'post_id' => $authPost->id,
            'user_id' => $reader->id,
            'rating' => 5,
        ]);

        $rankingService = app(RankingService::class);
        $allWriters = $rankingService->getWriterRankings('all', 10)->keyBy(fn ($r) => $r->user->id);

        $rowA = $allWriters->get($authorA->id);
        $rowB = $allWriters->get($authorB->id);

        // Author A: 20 views + (2 reactions * 5) + (1 story * 50) + (0 followers * 10) = 80 XP
        $this->assertSame(80, $rowA->xp);
        $this->assertSame(1, $rowA->stories_count);
        $this->assertSame(20, $rowA->total_views);
        $this->assertSame(2, $rowA->reactions_count);

        // Author B has no guest-visible posts
        $this->assertSame(0, $rowB->xp);
        $this->assertSame(0, $rowB->stories_count);
        $this->assertSame(0, $rowB->total_views);
        $this->assertSame(0, $rowB->reactions_count);
        $this->assertSame(0.0, $rowB->avg_rating);

        // Period writer rankings should exclude Author B (0 visible period views)
        $todayWriters = $rankingService->getWriterRankings('today', 10)->pluck('user.id')->all();
        $this->assertContains($authorA->id, $todayWriters);
        $this->assertNotContains($authorB->id, $todayWriters);

        // Pagination check across 26 authors
        for ($i = 1; $i <= 26; $i++) {
            $this->makeAuthor('pg_' . $i);
        }
        $this->get(route('rankings.writers', ['period' => 'all', 'page' => 2]))
            ->assertOk()
            ->assertSee('?period=all&amp;page=1', false);

        $this->get(route('rankings.writers.alias', ['period' => 'all']))
            ->assertOk();
    }

    public function test_reactions_reject_unpublished_posts_and_enforce_rate_limit(): void
    {
        $author = $this->makeAuthor('react');
        $category = $this->makeCategory('Action');

        $visible = $this->makePost($author, $category, ['title' => 'Open Story']);
        $draft = $this->makePost($author, $category, ['title' => 'Draft Story', 'status' => 0]);
        $hidden = $this->makePost($author, $category, ['title' => 'Hidden Story', 'visibility' => 0]);
        $future = $this->makePost($author, $category, [
            'title' => 'Scheduled Story',
            'is_scheduled' => 1,
            'date_published' => now()->addDay(),
        ]);

        foreach ([$draft, $hidden, $future] as $blocked) {
            $this->postJson(route('reaction.save'), [
                'post_id' => $blocked->id,
                'reaction' => 'like',
            ])->assertStatus(404);
        }

        // Valid visible post succeeds and throttles after 30 requests/minute
        $this->postJson(route('reaction.save'), [
            'post_id' => $visible->id,
            'reaction' => 'like',
        ])->assertOk()->assertJson(['success' => true, 'user_reaction' => 'like']);

        // 3 blocked + 1 valid = 4 requests already counted against the 30/min throttle
        for ($i = 5; $i <= 30; $i++) {
            $this->postJson(route('reaction.save'), [
                'post_id' => $visible->id,
                'reaction' => 'like',
            ])->assertOk();
        }

        $this->postJson(route('reaction.save'), [
            'post_id' => $visible->id,
            'reaction' => 'like',
        ])->assertStatus(429);
    }

    public function test_author_profile_security_eager_loading_view_tracking_and_mass_assignment(): void
    {
        $admin = $this->makeAuthor('admin_user', User::STATUS_ACTIVE, User::ROLE_ADMIN);
        $activeAuthor = $this->makeAuthor('active_pub', User::STATUS_ACTIVE, User::ROLE_AUTHOR);
        $bannedAuthor = $this->makeAuthor('banned_pub', User::STATUS_BANNED, User::ROLE_AUTHOR);
        $category = $this->makeCategory('Mystery');

        $post1 = $this->makePost($activeAuthor, $category, ['title' => 'Mystery One']);
        $post2 = $this->makePost($activeAuthor, $category, ['title' => 'Mystery Two']);
        Comment::create([
            'post_id' => $post1->id,
            'name' => 'Reader',
            'email' => 'r@example.com',
            'comment' => 'Great!',
            'status' => 1,
        ]);

        // Inactive/banned and unknown profiles must return 404 (no silent admin fallback)
        $this->get(route('frontend.author.profile', $bannedAuthor->slug))->assertNotFound();
        $this->get(route('frontend.author.profile', 'definitely-unknown-slug'))->assertNotFound();
        $this->assertNotNull($admin);

        // Active author profile works and does not run per-post comment count queries (N+1)
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('frontend.author.profile', $activeAuthor->slug))
            ->assertOk()
            ->assertSee('Mystery One')
            ->assertSee('Mystery Two');
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $perPostCommentQueries = collect($queries)->filter(function ($q) {
            return str_contains($q['query'], 'from "comments"') || str_contains($q['query'], 'from `comments`');
        });
        // Should only run aggregated/eager queries, not 1 per post
        $this->assertLessThanOrEqual(2, $perPostCommentQueries->count());

        // Mass-assignment of pageviews is blocked
        $massAssigned = Post::create([
            'lang_id' => 1,
            'title' => 'No Mass Assign Views',
            'title_slug' => 'no-mass-assign-views',
            'category_id' => $category->id,
            'user_id' => $activeAuthor->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'content' => '<p>Body</p>',
            'pageviews' => 9999,
            'status' => 1,
            'visibility' => 1,
        ]);
        $this->assertSame(0, (int) $massAssigned->fresh()->pageviews);

        // View tracking still increments atomically and prevents daily duplicates
        $this->withServerVariables(['REMOTE_ADDR' => '10.10.10.10', 'HTTP_USER_AGENT' => 'Mod10BotCheck/1.0'])
            ->get(route('frontend.post.show', $massAssigned->title_slug))
            ->assertOk();
        $this->assertSame(1, (int) $massAssigned->fresh()->pageviews);

        $this->withServerVariables(['REMOTE_ADDR' => '10.10.10.10', 'HTTP_USER_AGENT' => 'Mod10BotCheck/1.0'])
            ->get(route('frontend.post.show', $massAssigned->title_slug))
            ->assertOk();
        $this->assertSame(1, (int) $massAssigned->fresh()->pageviews);
    }
}
