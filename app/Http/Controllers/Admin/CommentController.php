<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    /**
     * Display Pending Comments (status = 0).
     */
    public function pending(Request $request)
    {
        $comments = Comment::pending()
            ->with(['post', 'user'])
            ->orderBy('id', 'desc')
            ->paginate(30);

        return view('admin.comments.pending', [
            'title' => 'Pending Comments',
            'comments' => $comments,
        ]);
    }

    /**
     * Display Approved Comments (status = 1).
     */
    public function index(Request $request)
    {
        $comments = Comment::approved()
            ->with(['post', 'user'])
            ->orderBy('id', 'desc')
            ->paginate(30);

        return view('admin.comments.index', [
            'title' => 'Approved Comments',
            'comments' => $comments,
        ]);
    }

    /**
     * Approve single comment.
     */
    public function approve($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['status' => 1]);

        return back()->with('success', 'Comment approved successfully!');
    }

    /**
     * Delete single comment and its replies.
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->deleteWithReplies();

        return back()->with('success', 'Comment deleted successfully!');
    }

    /**
     * Bulk approve selected comments.
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'integer|exists:comments,id',
        ]);

        $ids = $request->input('comment_ids');
        Comment::whereIn('id', $ids)->update(['status' => 1]);

        return back()->with('success', count($ids) . ' comments approved successfully!');
    }

    /**
     * Bulk delete selected comments and their replies.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'integer|exists:comments,id',
        ]);

        $ids = $request->input('comment_ids');

        DB::transaction(function () use ($ids) {
            Comment::whereIn('parent_id', $ids)->delete();
            Comment::whereIn('id', $ids)->delete();
        });

        return back()->with('success', count($ids) . ' comments deleted successfully!');
    }
}
