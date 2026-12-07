<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NovelRating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RatingReviewController extends Controller
{
    /**
     * Display rating reviews with status, post, reviewer, and date filters.
     */
    public function index(Request $request): View
    {
        $status = $request->input('status', NovelRating::REVIEW_STATUS_PENDING);
        if (!in_array($status, [
            NovelRating::REVIEW_STATUS_PENDING,
            NovelRating::REVIEW_STATUS_APPROVED,
            NovelRating::REVIEW_STATUS_REJECTED,
            'all',
        ], true)) {
            $status = NovelRating::REVIEW_STATUS_PENDING;
        }

        $query = NovelRating::with(['post', 'user', 'reviewer']);

        if ($status === NovelRating::REVIEW_STATUS_PENDING) {
            $query->pendingReviews();
        } elseif ($status === NovelRating::REVIEW_STATUS_APPROVED) {
            $query->approvedReviews();
        } elseif ($status === NovelRating::REVIEW_STATUS_REJECTED) {
            $query->rejectedReviews();
        }

        if ($request->filled('post_search')) {
            $postSearch = trim($request->input('post_search'));
            $query->whereHas('post', function ($q) use ($postSearch) {
                $q->where('title', 'like', '%' . $postSearch . '%');
            });
        }

        if ($request->filled('reviewer_search')) {
            $reviewerSearch = trim($request->input('reviewer_search'));
            $query->whereHas('user', function ($q) use ($reviewerSearch) {
                $q->where('name', 'like', '%' . $reviewerSearch . '%')
                    ->orWhere('username', 'like', '%' . $reviewerSearch . '%')
                    ->orWhere('email', 'like', '%' . $reviewerSearch . '%');
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $ratings = $query->orderByDesc('updated_at')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.ratings.index', [
            'title' => 'Rating Reviews',
            'ratings' => $ratings,
            'activeStatus' => $status,
            'counts' => [
                'pending' => NovelRating::pendingReviews()->count(),
                'approved' => NovelRating::approvedReviews()->count(),
                'rejected' => NovelRating::rejectedReviews()->count(),
                'all' => NovelRating::count(),
            ],
        ]);
    }

    /**
     * Approve a written review.
     */
    public function approve(int $id): RedirectResponse
    {
        $rating = NovelRating::findOrFail($id);

        if (empty(trim((string) $rating->review_text))) {
            return back()->with('error', 'This rating does not have a written review to approve.');
        }

        $rating->update([
            'review_status' => NovelRating::REVIEW_STATUS_APPROVED,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Review approved successfully!');
    }

    /**
     * Reject a written review while preserving the numeric star rating.
     */
    public function reject(int $id): RedirectResponse
    {
        $rating = NovelRating::findOrFail($id);

        if (empty(trim((string) $rating->review_text))) {
            return back()->with('error', 'This rating does not have a written review to reject.');
        }

        $rating->update([
            'review_status' => NovelRating::REVIEW_STATUS_REJECTED,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Review rejected. Numeric star rating has been preserved.');
    }

    /**
     * Delete only the written review text while preserving the numeric star rating.
     */
    public function destroyReviewText(int $id): RedirectResponse
    {
        $rating = NovelRating::findOrFail($id);

        $rating->update([
            'review_text' => null,
            'review_status' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        return back()->with('success', 'Review text deleted. Numeric star rating has been preserved.');
    }

    /**
     * Delete the entire rating record (removes rating from average & distribution).
     */
    public function destroy(int $id): RedirectResponse
    {
        $rating = NovelRating::findOrFail($id);
        $rating->delete();

        return back()->with('success', 'Rating record deleted successfully!');
    }

    /**
     * Bulk approve selected written reviews.
     */
    public function bulkApprove(Request $request): RedirectResponse
    {
        $request->validate([
            'rating_ids' => 'required|array',
            'rating_ids.*' => 'integer|exists:novel_ratings,id',
        ]);

        $ids = $request->input('rating_ids');

        $updated = NovelRating::whereIn('id', $ids)
            ->withReviewText()
            ->update([
                'review_status' => NovelRating::REVIEW_STATUS_APPROVED,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

        return back()->with('success', $updated . ' review(s) approved successfully!');
    }
}
