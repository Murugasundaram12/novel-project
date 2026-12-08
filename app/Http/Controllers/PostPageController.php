<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use App\Models\Post;
use App\Services\ViewTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostPageController extends Controller
{
    /**
     * Display a single post on frontend with comments.
     */
    public function show(Request $request, $slug, ViewTrackingService $viewTracking)
    {
        $post = Post::visibleOnWebsite()
            ->where('title_slug', $slug)
            ->with([
                'category',
                'user',
                'tags',
                'additionalImages',
                'files',
                'galleryItems',
                'sortedListItems',
                'quizQuestions.answers',
                'quizResults',
                'approvedComments.replies',
                'reactions',
            ])
            ->firstOrFail();

        // Record unique daily view and increment lifetime pageviews
        $viewTracking->recordPostView($post, $request);

        $settings = GeneralSetting::getSettings();

        // Ensure reaction record exists
        $reaction = $post->reactions ?: \App\Models\Reaction::firstOrCreate(['post_id' => $post->id]);
        $userReaction = session()->get('reacted_post_' . $post->id);

        // Previous and Next Articles for reader navigation
        $previousPost = Post::visibleOnWebsite()
            ->where('id', '<', $post->id)
            ->when($post->category_id, fn($q) => $q->where('category_id', $post->category_id))
            ->orderBy('id', 'desc')
            ->first();

        if (!$previousPost) {
            $previousPost = Post::visibleOnWebsite()
                ->where('id', '<', $post->id)
                ->orderBy('id', 'desc')
                ->first();
        }

        $nextPost = Post::visibleOnWebsite()
            ->where('id', '>', $post->id)
            ->when($post->category_id, fn($q) => $q->where('category_id', $post->category_id))
            ->orderBy('id', 'asc')
            ->first();

        // Related posts (6 items matching Reference Screenshot Image 2)
        $relatedPosts = Post::visibleOnWebsite()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn($q) => $q->where('category_id', $post->category_id))
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->latest('id')
            ->take(6)
            ->get();

        if ($relatedPosts->count() < 6) {
            $morePosts = Post::visibleOnWebsite()
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id'))
                ->with(['category', 'user'])
                ->withAvg('ratings', 'rating')
                ->withCount('ratings')
                ->latest('id')
                ->take(6 - $relatedPosts->count())
                ->get();
            $relatedPosts = $relatedPosts->merge($morePosts);
        }

        $ratingSummary = $post->getRatingSummary();
        $currentUserRating = Auth::check()
            ? $post->ratings()->where('user_id', Auth::id())->first()
            : null;
        $approvedReviews = $post->approvedReviews()
            ->with('user')
            ->paginate(10, ['*'], 'reviews_page');

        return view('frontend.post.show', [
            'post' => $post,
            'previousPost' => $previousPost,
            'nextPost' => $nextPost,
            'reaction' => $reaction,
            'userReaction' => $userReaction,
            'relatedPosts' => $relatedPosts,
            'ratingSummary' => $ratingSummary,
            'currentUserRating' => $currentUserRating,
            'approvedReviews' => $approvedReviews,
            'settings' => $settings,
            'title' => $post->title . ' - Suja Chandran Novels',
        ]);
    }

    /**
     * Save user reaction on post (AJAX).
     */
    public function saveReaction(Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
            'reaction' => 'required|string|in:like,dislike,love,funny,angry,sad,wow',
        ]);

        $postId = (int) $validated['post_id'];
        $chosen = $validated['reaction'];
        $column = 're_' . $chosen;

        $post = Post::visibleOnWebsite()->find($postId);
        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'This post is not available for reactions.',
            ], 404);
        }

        $reaction = \App\Models\Reaction::firstOrCreate(['post_id' => $post->id]);
        $sessionKey = 'reacted_post_' . $postId;
        $prevReaction = session()->get($sessionKey);

        if ($prevReaction === $chosen) {
            // Unvote / toggle off
            if ($reaction->{$column} > 0) {
                $reaction->decrement($column);
            }
            session()->forget($sessionKey);
            $currentUserReaction = null;
        } else {
            // Decrement previous if changed
            if ($prevReaction && in_array($prevReaction, ['like', 'dislike', 'love', 'funny', 'angry', 'sad', 'wow'])) {
                $prevCol = 're_' . $prevReaction;
                if ($reaction->{$prevCol} > 0) {
                    $reaction->decrement($prevCol);
                }
            }

            // Increment new reaction
            $reaction->increment($column);
            session()->put($sessionKey, $chosen);
            $currentUserReaction = $chosen;
        }

        $reaction->refresh();

        $totalReactions = $reaction->re_like + $reaction->re_dislike + $reaction->re_love +
                          $reaction->re_funny + $reaction->re_angry + $reaction->re_sad + $reaction->re_wow;

        return response()->json([
            'success' => true,
            'user_reaction' => $currentUserReaction,
            'total' => $totalReactions,
            'reactions' => [
                'like' => $reaction->re_like,
                'dislike' => $reaction->re_dislike,
                'love' => $reaction->re_love,
                'funny' => $reaction->re_funny,
                'angry' => $reaction->re_angry,
                'sad' => $reaction->re_sad,
                'wow' => $reaction->re_wow,
            ],
        ]);
    }
}
