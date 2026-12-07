<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNovelRatingRequest;
use App\Models\NovelRating;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class NovelRatingController extends Controller
{
    /**
     * Store or update the authenticated active user's rating and optional review for a post.
     */
    public function store(StoreNovelRatingRequest $request, Post $post): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if (!$user || !$user->isActive()) {
            return $this->errorResponse($request, 'Only active registered users can submit ratings.', 403);
        }

        // Enforce public post visibility rules (unpublished, hidden, future-scheduled, or restricted posts are rejected)
        $isVisible = Post::visibleOnWebsite()->where('id', $post->id)->exists();
        if (!$isVisible) {
            return $this->errorResponse($request, 'This post is not available for rating.', 404);
        }

        // Prevent authors from rating their own posts
        if ((int) $post->user_id === (int) $user->id) {
            return $this->errorResponse($request, 'You cannot rate your own post.', 403);
        }

        $validated = $request->validated();
        $rawReview = $validated['review_text'] ?? null;
        $cleanReview = $rawReview !== null ? trim(strip_tags($rawReview)) : null;
        if ($cleanReview === '') {
            $cleanReview = null;
        }

        try {
            [$ratingRecord, $wasExisting] = $this->persistRating(
                $post,
                $user,
                (int) $validated['rating'],
                $cleanReview
            );
        } catch (QueryException $e) {
            // Handle rare concurrent first-time INSERT race on (post_id, user_id) unique constraint by retrying once
            if (!$this->isDuplicateKeyException($e)) {
                throw $e;
            }

            [$ratingRecord, $wasExisting] = $this->persistRating(
                $post,
                $user,
                (int) $validated['rating'],
                $cleanReview
            );
        }

        $summary = $post->getRatingSummary();

        if ($cleanReview !== null && $ratingRecord->review_status === NovelRating::REVIEW_STATUS_PENDING) {
            $message = $wasExisting
                ? 'Your rating has been updated. Your written review is pending admin approval.'
                : 'Thank you for rating! Your written review is pending admin approval.';
        } else {
            $message = $wasExisting
                ? 'Your rating has been updated.'
                : 'Thank you for rating this novel!';
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'average_rating' => $summary['average'],
                'average_formatted' => $summary['average_formatted'],
                'rating_count' => $summary['count'],
                'distribution' => $summary['distribution'],
                'summary' => $summary,
                'user_rating' => [
                    'rating' => $ratingRecord->rating,
                    'review_text' => $ratingRecord->review_text,
                    'review_status' => $ratingRecord->review_status,
                ],
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Persist or update the rating inside a transaction with row-level locking.
     */
    protected function persistRating(Post $post, User $user, int $rating, ?string $cleanReview): array
    {
        return DB::transaction(function () use ($post, $user, $rating, $cleanReview) {
            $existing = NovelRating::where('post_id', $post->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            $wasExisting = $existing !== null;

            if ($cleanReview === null) {
                $reviewStatus = null;
                $reviewedBy = null;
                $reviewedAt = null;
            } elseif (!$existing || $existing->review_text !== $cleanReview) {
                // Any new or edited written review must go through admin moderation
                $reviewStatus = NovelRating::REVIEW_STATUS_PENDING;
                $reviewedBy = null;
                $reviewedAt = null;
            } else {
                // Review text unchanged; preserve existing moderation state
                $reviewStatus = $existing->review_status;
                $reviewedBy = $existing->reviewed_by;
                $reviewedAt = $existing->reviewed_at;
            }

            $record = NovelRating::updateOrCreate(
                [
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                ],
                [
                    'rating' => $rating,
                    'review_text' => $cleanReview,
                    'review_status' => $reviewStatus,
                    'reviewed_by' => $reviewedBy,
                    'reviewed_at' => $reviewedAt,
                ]
            );

            return [$record, $wasExisting];
        });
    }

    /**
     * Detect whether a QueryException is specifically a unique/duplicate-key constraint violation.
     */
    protected function isDuplicateKeyException(QueryException $e): bool
    {
        $sqlState = $e->errorInfo[0] ?? $e->getCode();
        $driverCode = $e->errorInfo[1] ?? null;

        if ((string) $sqlState === '23000' && in_array((int) $driverCode, [1062, 19], true)) {
            return true;
        }

        return str_contains($e->getMessage(), 'Duplicate entry')
            || str_contains($e->getMessage(), 'UNIQUE constraint failed');
    }

    /**
     * Return a consistent JSON or redirect error response.
     */
    protected function errorResponse(StoreNovelRatingRequest $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return back()->withErrors(['rating' => $message]);
    }
}
