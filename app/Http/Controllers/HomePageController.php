<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\CompetitionReview;
use App\Models\Discussion;
use App\Models\Page;
use App\Models\Post;
use App\Services\RankingService;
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

        $storyRankings = [
            'today' => $rankingService->getStoryRankings('today', 5),
            'week' => $rankingService->getStoryRankings('week', 5),
            'month' => $rankingService->getStoryRankings('month', 5),
            'all' => $rankingService->getStoryRankings('all', 5),
        ];

        $topWriters = $rankingService->getWriterRankings('all', 4);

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

        return view('welcome', [
            'title' => 'Tamil Novels Hub',
            'liveCompetitions' => $liveCompetitions,
            'storyRankings' => $storyRankings,
            'topWriters' => $topWriters,
            'regularStories' => $regularStories,
            'competitionStories' => $competitionStories,
            'recentReviews' => $recentReviews,
            'recentDiscussions' => $recentDiscussions,
            'footerPages' => $footerPages,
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
