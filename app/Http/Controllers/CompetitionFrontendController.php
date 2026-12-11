<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionEntry;
use App\Models\CompetitionReview;
use App\Models\Post;
use App\Services\RankingService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompetitionFrontendController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $competitions = Competition::query()
            ->with('category')
            ->withCount([
                'entries as participants_count' => fn ($q) => $q->where('status', 'approved'),
            ])
            ->when(in_array($status, ['live', 'upcoming', 'closed', 'completed'], true), fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'live' THEN 0 WHEN status = 'upcoming' THEN 1 ELSE 2 END")
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('pages.frontend.competitions.index', [
            'title' => 'Competitions - Tamil Novels Hub',
            'competitions' => $competitions,
            'status' => $status,
        ]);
    }

    public function show(string $slug, RankingService $rankingService): View
    {
        $competition = Competition::query()
            ->where('slug', $slug)
            ->with(['category'])
            ->withCount([
                'entries as participants_count' => fn ($q) => $q->where('status', 'approved')
                    ->where('is_disqualified', false)
                    ->whereHas('post', fn ($p) => $p->visibleOnWebsite()),
            ])
            ->firstOrFail();

        $approvedEntries = CompetitionEntry::query()
            ->where('competition_id', $competition->id)
            ->where('status', 'approved')
            ->where('is_disqualified', false)
            ->whereHas('post', fn ($q) => $q->visibleOnWebsite())
            ->with(['post.category', 'post.user', 'author'])
            ->orderByDesc('is_winner')
            ->orderBy('winner_rank')
            ->orderByDesc('id')
            ->get();

        $reviews = CompetitionReview::query()
            ->where('competition_id', $competition->id)
            ->where('status', 'approved')
            ->with(['user', 'post'])
            ->orderByDesc('created_at')
            ->take(20)
            ->get();

        $leaderboard = $rankingService->getCompetitionLeaderboard($competition);

        return view('pages.frontend.competitions.show', [
            'title' => $competition->title . ' - Competition',
            'competition' => $competition,
            'entries' => $approvedEntries,
            'winners' => $approvedEntries->where('is_winner', true),
            'leaderboard' => $leaderboard,
            'reviews' => $reviews,
        ]);
    }

    public function entryRequestForm(): View
    {
        $liveCompetitions = Competition::query()
            ->with('category')
            ->whereIn('status', ['live', 'upcoming'])
            ->orderByDesc('id')
            ->get();

        $myPosts = Post::visibleOnWebsite()
            ->with('category')
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        $myEntries = CompetitionEntry::query()
            ->where('user_id', Auth::id())
            ->with(['competition', 'post'])
            ->orderByDesc('id')
            ->get();

        return view('pages.frontend.competitions.entry-request', [
            'title' => 'Competition Entry Request - Tamil Novels Hub',
            'competitions' => $liveCompetitions,
            'myPosts' => $myPosts,
            'myEntries' => $myEntries,
        ]);
    }

    public function submitEntryRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'competition_id' => 'required|integer|exists:competitions,id',
            'post_id' => 'required|integer|exists:posts,id',
        ]);

        $competition = Competition::findOrFail($validated['competition_id']);
        if (!in_array($competition->status, ['live', 'upcoming'], true)) {
            return back()->with('error', 'This competition is no longer accepting entries.');
        }

        if ($competition->end_date !== null && $competition->end_date->copy()->endOfDay()->isPast()) {
            return back()->with('error', 'The submission deadline for this competition has passed.');
        }

        $post = Post::visibleOnWebsite()
            ->where('id', $validated['post_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (!$post) {
            return back()->with('error', 'You can only submit your own published story.');
        }

        if (!$competition->category_id || (int) $post->category_id !== (int) $competition->category_id) {
            return back()->with('error', 'Your story must belong to this competition\'s required category.');
        }

        $exists = CompetitionEntry::query()
            ->where('competition_id', $competition->id)
            ->where('post_id', $post->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'This story has already been submitted to the selected competition.');
        }

        try {
            CompetitionEntry::create([
                'competition_id' => $competition->id,
                'post_id' => $post->id,
                'user_id' => Auth::id(),
                'status' => 'pending',
            ]);
        } catch (QueryException $e) {
            return back()->with('error', 'This story has already been submitted to the selected competition.');
        }

        return back()->with('success', 'Your entry request has been submitted for admin approval.');
    }

    public function winners(): View
    {
        $winners = CompetitionEntry::query()
            ->where('status', 'approved')
            ->where('is_disqualified', false)
            ->where('is_winner', true)
            ->whereHas('post', fn ($q) => $q->visibleOnWebsite())
            ->with(['competition.prizes', 'post.category', 'author'])
            ->orderByDesc('competition_id')
            ->orderBy('winner_rank')
            ->paginate(20);

        return view('pages.frontend.competitions.winners', [
            'title' => 'Competition Winners - Tamil Novels Hub',
            'winners' => $winners,
        ]);
    }

    public function competitionStories(): View
    {
        $entries = CompetitionEntry::query()
            ->where('status', 'approved')
            ->whereHas('post', fn ($q) => $q->visibleOnWebsite())
            ->with(['competition', 'post.category', 'post.user', 'author'])
            ->orderByDesc('id')
            ->paginate(18);

        return view('pages.frontend.competitions.stories', [
            'title' => 'All Competition Stories - Tamil Novels Hub',
            'entries' => $entries,
        ]);
    }

    public function regularStories(): View
    {
        $compPostIds = CompetitionEntry::query()
            ->where('status', 'approved')
            ->pluck('post_id');

        $posts = Post::visibleOnWebsite()
            ->when($compPostIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $compPostIds))
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->paginate(18);

        return view('pages.frontend.competitions.regular-stories', [
            'title' => 'Regular Stories - Tamil Novels Hub',
            'posts' => $posts,
        ]);
    }

    public function reviews(): View
    {
        $reviews = CompetitionReview::query()
            ->where('status', 'approved')
            ->with(['competition', 'post', 'user'])
            ->orderByDesc('created_at')
            ->paginate(15);

        $competitions = Competition::orderByDesc('id')->get();

        return view('pages.frontend.competitions.reviews', [
            'title' => 'Competition Reviews - Tamil Novels Hub',
            'reviews' => $reviews,
            'competitions' => $competitions,
        ]);
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'competition_id' => 'required|integer|exists:competitions,id',
            'post_id' => 'nullable|integer|exists:posts,id',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|min:5|max:2000',
        ]);

        CompetitionReview::create([
            'competition_id' => $validated['competition_id'],
            'post_id' => $validated['post_id'] ?? null,
            'user_id' => Auth::id(),
            'rating' => (int) $validated['rating'],
            'review_text' => strip_tags(trim($validated['review_text'])),
            'status' => 'approved',
        ]);

        return back()->with('success', 'Thank you! Your competition review has been published.');
    }
}
