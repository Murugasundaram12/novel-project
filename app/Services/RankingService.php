<?php

namespace App\Services;

use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RankingService
{
    public const PERIODS = [
        'today' => 'Today',
        'week' => 'This Week',
        'month' => 'This Month',
        'last_month' => 'Last Month',
        'all' => 'All Time',
    ];

    public function normalizePeriod(?string $period): string
    {
        $period = strtolower(trim((string) $period));

        return array_key_exists($period, self::PERIODS) ? $period : 'week';
    }

    /**
     * @return array{0: string, 1: string}|null
     */
    public function dateRangeForPeriod(string $period): ?array
    {
        $now = Carbon::now();

        return match ($this->normalizePeriod($period)) {
            'today' => [$now->copy()->startOfDay()->toDateString(), $now->copy()->endOfDay()->toDateString()],
            'week' => [$now->copy()->startOfWeek()->toDateString(), $now->copy()->endOfWeek()->toDateString()],
            'month' => [$now->copy()->startOfMonth()->toDateString(), $now->copy()->endOfMonth()->toDateString()],
            'last_month' => [
                $now->copy()->subMonthNoOverflow()->startOfMonth()->toDateString(),
                $now->copy()->subMonthNoOverflow()->endOfMonth()->toDateString(),
            ],
            default => null,
        };
    }

    /**
     * Get ranked stories for a given date period.
     */
    public function getStoryRankings(string $period = 'week', int $limit = 20): Collection
    {
        $period = $this->normalizePeriod($period);
        $posts = $this->buildStoryRankingsQuery($period)->take($limit)->get();

        return $this->hydrateRankedStories($posts, $period, 0);
    }

    /**
     * Get paginated ranked stories for a given date period.
     */
    public function paginateStoryRankings(string $period = 'week', int $perPage = 25): LengthAwarePaginator
    {
        $period = $this->normalizePeriod($period);
        $paginator = $this->buildStoryRankingsQuery($period)->paginate($perPage);
        $offset = ($paginator->currentPage() - 1) * $paginator->perPage();

        $paginator->setCollection(
            $this->hydrateRankedStories($paginator->getCollection(), $period, $offset)
        );

        return $paginator;
    }

    protected function buildStoryRankingsQuery(string $period)
    {
        $range = $this->dateRangeForPeriod($period);

        if ($range === null) {
            return Post::visibleOnWebsite()
                ->with(['category', 'user', 'reactions'])
                ->withAvg('ratings', 'rating')
                ->withCount('ratings')
                ->withCount('approvedComments')
                ->orderByDesc('pageviews')
                ->orderByDesc('ratings_avg_rating')
                ->orderByDesc('id');
        }

        $periodViewsSub = DB::table('post_pageviews')
            ->selectRaw('post_id, COUNT(*) as period_views')
            ->where('view_date', '>=', $range[0])
            ->where('view_date', '<=', $range[1])
            ->groupBy('post_id');

        return Post::visibleOnWebsite()
            ->joinSub($periodViewsSub, 'pv', function ($join) {
                $join->on('posts.id', '=', 'pv.post_id');
            })
            ->select('posts.*', DB::raw('pv.period_views as period_views'))
            ->with(['category', 'user', 'reactions'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->withCount('approvedComments')
            ->orderByDesc('pv.period_views')
            ->orderByDesc('posts.pageviews')
            ->orderByDesc('posts.id');
    }

    protected function hydrateRankedStories(Collection $posts, string $period, int $offset): Collection
    {
        return $posts->values()->map(function (Post $post, int $index) use ($period, $offset) {
            $views = $period === 'all'
                ? (int) $post->pageviews
                : (int) ($post->period_views ?? 0);
            $post->setAttribute('period_views', $views);
            $post->setAttribute('rank', $offset + $index + 1);
            return $post;
        });
    }

    /**
     * Get ranked writers for a given date period.
     */
    public function getWriterRankings(string $period = 'all', int $limit = 20): Collection
    {
        return $this->buildWriterRankingsCollection($period)
            ->take($limit)
            ->values()
            ->map(function ($row, int $index) {
                $row->rank = $index + 1;
                return $row;
            });
    }

    /**
     * Get paginated ranked writers for a given date period.
     */
    public function paginateWriterRankings(string $period = 'all', int $perPage = 25): LengthAwarePaginator
    {
        $ranked = $this->buildWriterRankingsCollection($period)->values();
        $page = Paginator::resolveCurrentPage();
        $offset = ($page - 1) * $perPage;
        $items = $ranked->slice($offset, $perPage)->values()->map(function ($row, int $index) use ($offset) {
            $row->rank = $offset + $index + 1;
            return $row;
        });

        return new LengthAwarePaginator(
            $items,
            $ranked->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()]
        );
    }

    protected function applyVisiblePostConstraints($query, string $postsTable = 'posts'): void
    {
        $query->where($postsTable . '.status', 1)
            ->where($postsTable . '.visibility', 1)
            ->when(!auth()->check(), fn ($q) => $q->where($postsTable . '.need_auth', false))
            ->where(function ($scheduledQuery) use ($postsTable) {
                $scheduledQuery->where($postsTable . '.is_scheduled', false)
                    ->orWhereNull($postsTable . '.date_published')
                    ->orWhere($postsTable . '.date_published', '<=', now());
            });
    }

    protected function buildWriterRankingsCollection(string $period = 'all'): Collection
    {
        $period = $this->normalizePeriod($period);
        $range = $this->dateRangeForPeriod($period);

        $storyStats = Post::visibleOnWebsite()
            ->selectRaw('user_id, COUNT(*) as stories_count, COALESCE(SUM(pageviews), 0) as total_views')
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $periodViewsByAuthor = collect();
        if ($range !== null) {
            $periodViewsQuery = DB::table('post_pageviews')
                ->join('posts', 'posts.id', '=', 'post_pageviews.post_id')
                ->where('post_pageviews.view_date', '>=', $range[0])
                ->where('post_pageviews.view_date', '<=', $range[1]);
            $this->applyVisiblePostConstraints($periodViewsQuery, 'posts');

            $periodViewsByAuthor = $periodViewsQuery
                ->selectRaw('posts.user_id as author_id, COUNT(post_pageviews.id) as period_views')
                ->groupBy('posts.user_id')
                ->pluck('period_views', 'author_id');
        }

        $followersByAuthor = DB::table('author_follows')
            ->selectRaw('author_id, COUNT(*) as followers_count')
            ->groupBy('author_id')
            ->pluck('followers_count', 'author_id');

        $ratingsQuery = DB::table('novel_ratings')
            ->join('posts', 'posts.id', '=', 'novel_ratings.post_id');
        $this->applyVisiblePostConstraints($ratingsQuery, 'posts');

        $ratingsByAuthor = $ratingsQuery
            ->selectRaw('posts.user_id as author_id, AVG(novel_ratings.rating) as avg_rating')
            ->groupBy('posts.user_id')
            ->pluck('avg_rating', 'author_id');

        $reactionsQuery = DB::table('reactions')
            ->join('posts', 'posts.id', '=', 'reactions.post_id');
        $this->applyVisiblePostConstraints($reactionsQuery, 'posts');

        $reactionsByAuthor = $reactionsQuery
            ->selectRaw('posts.user_id as author_id, COALESCE(SUM(re_like + re_love + re_funny + re_angry + re_sad + re_wow), 0) as total_reactions')
            ->groupBy('posts.user_id')
            ->pluck('total_reactions', 'author_id');

        $authorIdsWithStories = $storyStats->keys()->all();

        $writers = User::query()
            ->where('status', 1)
            ->where(function ($query) use ($authorIdsWithStories) {
                $query->where('role', 'author');
                if (!empty($authorIdsWithStories)) {
                    $query->orWhereIn('id', $authorIdsWithStories);
                }
            })
            ->get();

        $ranked = $writers->map(function (User $writer) use (
            $period,
            $storyStats,
            $periodViewsByAuthor,
            $followersByAuthor,
            $ratingsByAuthor,
            $reactionsByAuthor
        ) {
            $stat = $storyStats->get($writer->id);
            $storiesCount = (int) ($stat->stories_count ?? 0);
            $totalViews = (int) ($stat->total_views ?? 0);
            $periodViews = $period === 'all'
                ? $totalViews
                : (int) ($periodViewsByAuthor->get($writer->id) ?? 0);
            $followersCount = (int) ($followersByAuthor->get($writer->id) ?? 0);
            $reactionsCount = (int) ($reactionsByAuthor->get($writer->id) ?? 0);
            $avgRating = round((float) ($ratingsByAuthor->get($writer->id) ?? 0), 1);

            $xp = (int) ($periodViews + ($reactionsCount * 5) + ($storiesCount * 50) + ($followersCount * 10));

            return (object) [
                'user' => $writer,
                'stories_count' => $storiesCount,
                'total_views' => $totalViews,
                'period_views' => $periodViews,
                'followers_count' => $followersCount,
                'reactions_count' => $reactionsCount,
                'avg_rating' => $avgRating,
                'xp' => $xp,
                'profile_slug' => $writer->slug ?: ($writer->username ?: $writer->id),
            ];
        });

        if ($period !== 'all') {
            $ranked = $ranked->filter(fn ($row) => $row->period_views > 0);
        }

        return $ranked
            ->sort(function ($a, $b) {
                return [$b->period_views, $b->xp, $b->stories_count, $b->followers_count]
                    <=> [$a->period_views, $a->xp, $a->stories_count, $a->followers_count];
            })
            ->values();
    }

    /**
     * Get story feeds for homepage tabs (trending, hot, most_visited, new_releases).
     */
    public function getStoryFeed(string $tab = 'trending', int $limit = 10): Collection
    {
        return match ($tab) {
            'trending' => $this->getStoryRankings('today', $limit),
            'hot' => $this->getStoryRankings('week', $limit),
            'most_visited' => $this->getStoryRankings('all', $limit),
            default => Post::visibleOnWebsite()
                ->with(['category', 'user'])
                ->withAvg('ratings', 'rating')
                ->withCount('ratings')
                ->orderByDesc('date_published')
                ->orderByDesc('id')
                ->take($limit)
                ->get(),
        };
    }

    /**
     * Build competition-specific weighted leaderboard (Views 60%, Comments 20%, Reactions 20%)
     * across approved, non-disqualified entries whose posts satisfy Post::visibleOnWebsite().
     * When the competition is frozen, returns the frozen snapshot instead of live metrics.
     */
    public function getCompetitionLeaderboard(Competition $competition): Collection
    {
        if ($competition->isFrozen()) {
            return $this->buildFrozenCompetitionLeaderboard($competition);
        }

        $entries = CompetitionEntry::query()
            ->where('competition_id', $competition->id)
            ->where('status', 'approved')
            ->where('is_disqualified', false)
            ->whereHas('post', fn ($q) => $q->visibleOnWebsite()->when($competition->category_id, fn ($cq) => $cq->where('category_id', $competition->category_id)))
            ->with([
                'author',
                'post' => fn ($q) => $q->with(['category', 'user', 'reactions'])
                    ->withCount('approvedComments'),
            ])
            ->get();

        if ($entries->isEmpty()) {
            return collect();
        }

        $rows = $entries->map(function (CompetitionEntry $entry) {
            $post = $entry->post;
            $views = (int) ($post?->pageviews ?? 0);
            $comments = (int) ($post?->approved_comments_count ?? 0);
            $reaction = $post?->reactions;
            $reactions = $reaction
                ? (int) (
                    ($reaction->re_like ?? 0)
                    + ($reaction->re_love ?? 0)
                    + ($reaction->re_funny ?? 0)
                    + ($reaction->re_angry ?? 0)
                    + ($reaction->re_sad ?? 0)
                    + ($reaction->re_wow ?? 0)
                )
                : 0;

            return (object) [
                'entry' => $entry,
                'post' => $post,
                'author' => $entry->author ?? $post?->user,
                'raw_views' => $views,
                'raw_comments' => $comments,
                'raw_reactions' => $reactions,
                'is_frozen' => false,
            ];
        });

        return $this->scoreAndRankCompetitionRows($rows)
            ->sort(function ($a, $b) {
                return [
                    $b->final_score_precise,
                    $b->raw_views,
                    $b->raw_comments,
                    $b->raw_reactions,
                    (int) ($a->post?->id ?? 0),
                ] <=> [
                    $a->final_score_precise,
                    $a->raw_views,
                    $a->raw_comments,
                    $a->raw_reactions,
                    (int) ($b->post?->id ?? 0),
                ];
            })
            ->values()
            ->map(function ($row, int $index) {
                $row->rank = $index + 1;
                return $row;
            });
    }

    protected function buildFrozenCompetitionLeaderboard(Competition $competition): Collection
    {
        $entries = CompetitionEntry::query()
            ->where('competition_id', $competition->id)
            ->where('status', 'approved')
            ->where('is_disqualified', false)
            ->whereNotNull('frozen_rank')
            ->whereHas('post', fn ($q) => $q->visibleOnWebsite())
            ->with(['author', 'post.category', 'post.user'])
            ->orderBy('frozen_rank')
            ->get();

        if ($entries->isEmpty()) {
            return collect();
        }

        $rows = $entries->map(function (CompetitionEntry $entry) {
            return (object) [
                'entry' => $entry,
                'post' => $entry->post,
                'author' => $entry->author ?? $entry->post?->user,
                'raw_views' => (int) ($entry->frozen_views ?? 0),
                'raw_comments' => (int) ($entry->frozen_comments ?? 0),
                'raw_reactions' => (int) ($entry->frozen_reactions ?? 0),
                'is_frozen' => true,
                'frozen_score' => $entry->frozen_score,
            ];
        });

        return $this->scoreAndRankCompetitionRows($rows)
            ->values()
            ->map(function ($row, int $index) {
                if (isset($row->frozen_score) && $row->frozen_score !== null) {
                    $row->final_score = round((float) $row->frozen_score, 1);
                }
                $row->rank = $index + 1;
                return $row;
            });
    }

    protected function scoreAndRankCompetitionRows(Collection $rows): Collection
    {
        $maxViews = (int) ($rows->max('raw_views') ?? 0);
        $maxComments = (int) ($rows->max('raw_comments') ?? 0);
        $maxReactions = (int) ($rows->max('raw_reactions') ?? 0);

        return $rows->map(function ($row) use ($maxViews, $maxComments, $maxReactions) {
            $viewsScaled = $maxViews > 0 ? ($row->raw_views / $maxViews) * 100 : 0.0;
            $commentsScaled = $maxComments > 0 ? ($row->raw_comments / $maxComments) * 100 : 0.0;
            $reactionsScaled = $maxReactions > 0 ? ($row->raw_reactions / $maxReactions) * 100 : 0.0;

            $viewsWeighted = $viewsScaled * 0.60;
            $commentsWeighted = $commentsScaled * 0.20;
            $reactionsWeighted = $reactionsScaled * 0.20;
            $finalScore = $viewsWeighted + $commentsWeighted + $reactionsWeighted;

            $row->views_scaled = round($viewsScaled, 1);
            $row->comments_scaled = round($commentsScaled, 1);
            $row->reactions_scaled = round($reactionsScaled, 1);
            $row->views_score = round($viewsWeighted, 1);
            $row->comments_score = round($commentsWeighted, 1);
            $row->reactions_score = round($reactionsWeighted, 1);
            $row->final_score = round($finalScore, 1);
            $row->final_score_precise = $finalScore;

            return $row;
        });
    }
}
