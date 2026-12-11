<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\CompetitionReview;
use App\Models\Discussion;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostPageview;
use App\Models\User;
use App\Services\RankingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomePageController extends Controller
{
    public function index(RankingService $rankingService): View
    {
        $posts = Post::visibleOnWebsite()
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderByDesc('is_featured')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->take(24)
            ->get();

        $liveCompetitions = Competition::query()
            ->whereIn('status', ['live', 'upcoming'])
            ->with('category')
            ->withCount(['entries as participants_count' => fn ($q) => $q->where('status', 'approved')])
            ->orderByRaw("CASE WHEN status = 'live' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $competitionWinners = CompetitionEntry::query()
            ->where('status', 'approved')
            ->where('is_disqualified', false)
            ->where('is_winner', true)
            ->whereHas('post', fn ($q) => $q->visibleOnWebsite())
            ->with(['competition.prizes', 'post.category', 'post.user', 'author'])
            ->orderBy('winner_rank')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $storyRankings = [
            'today' => $rankingService->getStoryRankings('today', 10),
            'week' => $rankingService->getStoryRankings('week', 10),
            'month' => $rankingService->getStoryRankings('month', 5),
            'all' => $rankingService->getStoryRankings('all', 10),
        ];

        $newReleases = Post::visibleOnWebsite()
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        $meetWriters = $rankingService->getWriterRankings('all', 12);
        $writerIds = $meetWriters->map(fn ($row) => $row->user->id)->filter()->values();
        $topGenreByAuthor = collect();
        if ($writerIds->isNotEmpty()) {
            $topGenreRows = DB::table('posts')
                ->join('categories', 'categories.id', '=', 'posts.category_id')
                ->whereIn('posts.user_id', $writerIds)
                ->where('posts.status', 1)
                ->where('posts.visibility', 1)
                ->where('posts.is_scheduled', 0)
                ->select('posts.user_id', 'categories.name as genre_name', DB::raw('COUNT(*) as cnt'))
                ->groupBy('posts.user_id', 'categories.name')
                ->orderByDesc('cnt')
                ->get()
                ->groupBy('user_id');

            $topGenreByAuthor = $topGenreRows->map(fn ($rows) => $rows->first()?->genre_name);
        }

        $meetWriters = $meetWriters->map(function ($row) use ($topGenreByAuthor) {
            $row->top_genre = $topGenreByAuthor->get($row->user->id) ?? 'Novel';
            return $row;
        });

        $topWriters = $meetWriters->take(4);

        $platformStats = Cache::remember('home_platform_stats_v1', 300, function () {
            $activePrize = Competition::query()
                ->whereIn('status', ['live', 'upcoming'])
                ->whereNotNull('prize_pool')
                ->where('prize_pool', '!=', '')
                ->orderByRaw("CASE WHEN status = 'live' THEN 0 ELSE 1 END")
                ->value('prize_pool');

            return [
                'total_stories' => Post::visibleOnWebsite()->count(),
                'active_writers' => User::where('status', 1)->whereHas('posts', fn ($q) => $q->visibleOnWebsite())->count(),
                'total_competitions' => Competition::count(),
                'prizes_won' => CompetitionEntry::where('status', 'approved')->where('is_disqualified', false)->where('is_winner', true)->count(),
                'active_prize_pool' => $activePrize ?: 'Open',
            ];
        });

        $highlights = Cache::remember('home_highlights_v1', 300, function () {
            // 1. Writing Streak King (longest consecutive publishing days from visible posts)
            $publishRows = Post::visibleOnWebsite()
                ->whereNotNull('date_published')
                ->where('date_published', '<=', now())
                ->select('user_id', DB::raw('DATE(date_published) as pub_date'))
                ->distinct()
                ->orderBy('user_id')
                ->orderBy('pub_date')
                ->get()
                ->groupBy('user_id');

            $bestUserId = null;
            $bestStreak = 0;
            foreach ($publishRows as $uid => $dates) {
                $maxForUser = 0;
                $current = 0;
                $prev = null;
                foreach ($dates as $d) {
                    $day = Carbon::parse($d->pub_date);
                    if ($prev && $prev->copy()->addDay()->isSameDay($day)) {
                        $current++;
                    } else {
                        $current = 1;
                    }
                    if ($current > $maxForUser) {
                        $maxForUser = $current;
                    }
                    $prev = $day;
                }
                if ($maxForUser > $bestStreak) {
                    $bestStreak = $maxForUser;
                    $bestUserId = $uid;
                }
            }

            $streakUser = $bestUserId ? User::where('id', $bestUserId)->where('status', 1)->first() : null;
            if (! $streakUser) {
                $streakUser = User::where('status', 1)->whereHas('posts', fn ($q) => $q->visibleOnWebsite())->first();
                $bestStreak = $streakUser ? 1 : 0;
            }

            // 2. Fastest Growing Story (7-day pageviews log, fallback to highest visible pageviews)
            $recentViewRow = PostPageview::query()
                ->where('view_date', '>=', now()->subDays(6)->toDateString())
                ->whereHas('post', fn ($q) => $q->visibleOnWebsite())
                ->select('post_id', DB::raw('COUNT(*) as recent_reads'))
                ->groupBy('post_id')
                ->orderByDesc('recent_reads')
                ->first();

            $fastestPost = null;
            $recentReads = 0;
            if ($recentViewRow) {
                $fastestPost = Post::visibleOnWebsite()->with(['user', 'category'])->find($recentViewRow->post_id);
                $recentReads = (int) $recentViewRow->recent_reads;
            }
            if (! $fastestPost) {
                $fastestPost = Post::visibleOnWebsite()->with(['user', 'category'])->orderByDesc('pageviews')->orderByDesc('id')->first();
                $recentReads = (int) ($fastestPost?->pageviews ?? 0);
            }

            return [
                'streak_king' => $streakUser ? (object) [
                    'user' => $streakUser,
                    'streak_days' => $bestStreak,
                    'profile_slug' => $streakUser->slug ?: ($streakUser->username ?: $streakUser->id),
                ] : null,
                'fastest_story' => $fastestPost ? (object) [
                    'post' => $fastestPost,
                    'recent_reads' => $recentReads,
                ] : null,
            ];
        });

        $compPostIds = CompetitionEntry::query()
            ->where('status', 'approved')
            ->pluck('post_id');

        $regularStories = Post::visibleOnWebsite()
            ->when($compPostIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $compPostIds))
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $competitionStories = CompetitionEntry::query()
            ->where('status', 'approved')
            ->where('is_disqualified', false)
            ->whereHas('post', fn ($q) => $q->visibleOnWebsite())
            ->with(['competition', 'post.category', 'post.user'])
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $recentReviews = CompetitionReview::query()
            ->where('status', 'approved')
            ->with(['competition', 'user'])
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $recentDiscussions = Discussion::publiclyVisible()
            ->with(['user', 'competition'])
            ->withCount('replies')
            ->orderByDesc('is_pinned')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $currentLangId = (session('locale') === 'en' || app()->getLocale() === 'en') ? 2 : 1;

        $genreCategories = Category::parents($currentLangId)
            ->where('show_on_menu', 1)
            ->orderBy('category_order')
            ->orderBy('id')
            ->get();

        if ($genreCategories->isEmpty() && $currentLangId !== 1) {
            $genreCategories = Category::parents(1)
                ->where('show_on_menu', 1)
                ->orderBy('category_order')
                ->orderBy('id')
                ->get();
        }

        $genrePostCounts = Post::visibleOnWebsite()
            ->select('category_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('category_id')
            ->pluck('cnt', 'category_id');

        $genreCategories = $genreCategories->map(function (Category $cat) use ($genrePostCounts) {
            $cat->posts_count = (int) ($genrePostCounts[$cat->id] ?? 0);
            return $cat;
        });

        $footerPages = Page::visible()
            ->staticPages()
            ->where('location', 'footer')
            ->byLang($currentLangId)
            ->orderBy('page_order', 'asc')
            ->orderBy('id', 'asc')
            ->get(['id', 'title', 'slug', 'lang_id']);

        if ($footerPages->isEmpty() && $currentLangId !== 1) {
            $footerPages = Page::visible()
                ->staticPages()
                ->where('location', 'footer')
                ->byLang(1)
                ->orderBy('page_order', 'asc')
                ->orderBy('id', 'asc')
                ->get(['id', 'title', 'slug', 'lang_id']);
        }

        $aboutPageSlug = Page::visible()
            ->staticPages()
            ->whereIn('slug', ['about-us', 'about-us-en'])
            ->where('lang_id', $currentLangId)
            ->value('slug') ?? 'about-us';

        return view('welcome', [
            'title' => 'Tamil Novels Hub',
            'liveCompetitions' => $liveCompetitions,
            'competitionWinners' => $competitionWinners,
            'storyRankings' => $storyRankings,
            'newReleases' => $newReleases,
            'topWriters' => $topWriters,
            'meetWriters' => $meetWriters,
            'platformStats' => $platformStats,
            'highlights' => $highlights,
            'regularStories' => $regularStories,
            'competitionStories' => $competitionStories,
            'recentReviews' => $recentReviews,
            'recentDiscussions' => $recentDiscussions,
            'genreCategories' => $genreCategories,
            'footerPages' => $footerPages,
            'aboutPageSlug' => $aboutPageSlug,
            'publicPosts' => $posts->map(fn (Post $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'summary' => $post->summary,
                'image' => $post->image_default ? asset($post->image_default) : ($post->image_url ?: ($post->image_big ? asset($post->image_big) : asset('assets/covers/en_mogath_theeye.svg'))),
                'url' => route('frontend.post.show', $post->title_slug),
                'category' => $post->category?->name ?? '',
                'category_slug' => $post->category?->name_slug ?? '',
                'author' => $post->user?->name ?? 'Admin',
                'format' => strtoupper(str_replace('_', ' ', $post->post_type)),
                'featured' => $post->is_featured,
                'rating_avg' => $post->ratings_count > 0 ? number_format((float) $post->ratings_avg_rating, 1) : '0.0',
                'rating_count' => (int) ($post->ratings_count ?? 0),
            ]),
        ]);
    }
}
