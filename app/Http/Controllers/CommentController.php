<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\GeneralSetting;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment (AJAX).
     */
    public function store(StoreCommentRequest $request)
    {
        $settings = GeneralSetting::getSettings();

        // 1. Check if comment system is enabled
        if (!$settings->comment_system) {
            return response()->json([
                'success' => false,
                'message' => '    (Comments are currently disabled).',
            ], 403);
        }

        $user = Auth::user();
        if (!$user || !$user->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Only active registered users can post comments.',
            ], 403);
        }

        $validated = $request->validated();

        if (!Post::visibleOnWebsite()->where('id', $validated['post_id'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This post is not available for commenting.',
            ], 404);
        }

        $parentId = (int) ($validated['parent_id'] ?? 0);
        if ($parentId > 0) {
            $validParent = Comment::where('id', $parentId)
                ->where('post_id', $validated['post_id'])
                ->exists();

            if (!$validParent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid parent comment for this post.',
                ], 422);
            }
        }

        // 2. Determine approval status preserving existing moderation workflow
        $status = 1; // Default approved
        if ($settings->comment_approval_system) {
            $status = ($user->isAdmin() || $user->hasPermission('manage_comments')) ? 1 : 0;
        }

        // 3. Authenticated active user data
        $userId = $user->id;
        $name = $user->name ?: ($user->username ?: 'User');
        $email = $user->email;

        // 4. Create comment
        $comment = Comment::create([
            'post_id' => $validated['post_id'],
            'parent_id' => $validated['parent_id'] ?? 0,
            'user_id' => $userId,
            'name' => $name,
            'email' => $email,
            'comment' => strip_tags($validated['comment']),
            'ip_address' => $request->ip(),
            'like_count' => 0,
            'status' => $status,
        ]);

        $message = ($status === 1)
            ? 'Your comment has been published successfully!'
            : 'Your comment has been sent. It will be published after being reviewed by the site management.';

        return response()->json([
            'success' => true,
            'status' => $status,
            'message' => $message,
            'comment' => [
                'id' => $comment->id,
                'name' => $comment->name,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at->diffForHumans(),
                'status' => $comment->status,
            ],
        ]);
    }
}

