<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\GeneralSetting;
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

        $validated = $request->validated();

        // 2. Determine approval status according to Section 3.1
        $status = 1; // Default approved
        if ($settings->comment_approval_system) {
            // Approval is enabled
            if (Auth::check()) {
                // If admin, approved; otherwise requires approval
                $status = 1;
            } else {
                // Guests require approval
                $status = 0;
            }
        }

        // 3. User data
        if (Auth::check()) {
            $user = Auth::user();
            $userId = $user->id;
            $name = $user->name ?? 'User';
            $email = $user->email;
        } else {
            $userId = 0;
            $name = strip_tags($validated['name']);
            $email = trim(strtolower($validated['email']));
        }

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

