<?php

namespace App\Http\Controllers;

use App\Models\AuthorFollow;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FollowController extends Controller
{
    /**
     * Follow an eligible author.
     */
    public function follow(Request $request, User $user): JsonResponse
    {
        $follower = $request->user();

        if (!$follower || !$follower->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Only active users can follow authors.',
            ], 403);
        }

        if ($follower->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot follow yourself.',
            ], 422);
        }

        if (!$user->isFollowableAuthor()) {
            return response()->json([
                'success' => false,
                'message' => 'This user is not an eligible novel author.',
            ], 422);
        }

        $follow = DB::transaction(function () use ($follower, $user) {
            return AuthorFollow::firstOrCreate([
                'follower_id' => $follower->id,
                'author_id' => $user->id,
            ]);
        });

        return response()->json(array_merge([
            'success' => true,
            'following' => true,
            'already_following' => !$follow->wasRecentlyCreated,
            'message' => $follow->wasRecentlyCreated
                ? 'You are now following ' . $user->author_name . '.'
                : 'You are already following ' . $user->author_name . '.',
        ], $this->buildFollowStats($user)));
    }

    /**
     * Unfollow an author.
     */
    public function unfollow(Request $request, User $user): JsonResponse
    {
        $follower = $request->user();

        if (!$follower || !$follower->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Only active users can unfollow authors.',
            ], 403);
        }

        DB::transaction(function () use ($follower, $user) {
            AuthorFollow::where('follower_id', $follower->id)
                ->where('author_id', $user->id)
                ->delete();
        });

        return response()->json(array_merge([
            'success' => true,
            'following' => false,
            'message' => 'Unfollowed ' . $user->author_name . '.',
        ], $this->buildFollowStats($user)));
    }

    /**
     * Check whether the current user follows the author and return counts.
     */
    public function status(User $user): JsonResponse
    {
        $currentUser = Auth::user();
        $isFollowing = $currentUser
            ? $currentUser->following()->where('author_id', $user->id)->exists()
            : false;

        return response()->json(array_merge([
            'success' => true,
            'following' => $isFollowing,
            'can_follow' => $user->isFollowableAuthor(),
        ], $this->buildFollowStats($user)));
    }

    /**
     * Build dynamic follower/following counts and recent follower avatars.
     */
    protected function buildFollowStats(User $author): array
    {
        $followers = $author->followers()
            ->select('users.id', 'users.name', 'users.username', 'users.slug', 'users.avatar')
            ->latest('author_follows.created_at')
            ->take(25)
            ->get()
            ->map(function (User $follower) {
                return [
                    'id' => $follower->id,
                    'name' => $follower->name ?: ($follower->username ?: 'Reader'),
                    'avatar_url' => $follower->avatar_url,
                    'profile_url' => $follower->profile_url,
                ];
            });

        return [
            'followers_count' => $author->followers()->count(),
            'following_count' => $author->following()->count(),
            'followers' => $followers,
        ];
    }
}
