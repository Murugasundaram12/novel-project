<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthorProfileController extends Controller
{
    /**
     * Display the public author profile and their novel catalog (Image 3).
     */
    public function show(Request $request, $username)
    {
        $user = User::query()
            ->where('status', User::STATUS_ACTIVE)
            ->where(function ($outer) use ($username) {
                $outer->where('slug', $username)
                    ->orWhere('username', $username)
                    ->orWhere(function ($query) use ($username) {
                        if ($username === 'sujachandran' || $username === 'admin') {
                            $query->where('role', User::ROLE_ADMIN)->orWhere('id', 1);
                        }
                    });
            })
            ->firstOrFail();

        $posts = Post::visibleOnWebsite()
            ->where('user_id', $user->id)
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->withCount(['approvedComments as comments_count'])
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->paginate(12);

        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();
        $followersList = $user->followers()
            ->select('users.id', 'users.name', 'users.username', 'users.slug', 'users.avatar')
            ->latest('author_follows.created_at')
            ->take(25)
            ->get();
        $followingList = $user->following()
            ->select('users.id', 'users.name', 'users.username', 'users.slug', 'users.avatar')
            ->latest('author_follows.created_at')
            ->take(25)
            ->get();

        $currentUser = Auth::user();
        $isFollowing = $currentUser
            ? $currentUser->following()->where('author_id', $user->id)->exists()
            : false;
        $canFollow = $user->isFollowableAuthor() && (!$currentUser || $currentUser->id !== $user->id);

        $visiblePostIds = Post::visibleOnWebsite()->where('user_id', $user->id)->pluck('id');
        $storiesCount = $visiblePostIds->count();
        $totalViews = (int) Post::visibleOnWebsite()->where('user_id', $user->id)->sum('pageviews');
        $avgRating = $storiesCount > 0
            ? round((float) (DB::table('novel_ratings')->whereIn('post_id', $visiblePostIds)->avg('rating') ?? 0), 1)
            : 0.0;
        $totalReactions = $storiesCount > 0
            ? (int) (DB::table('reactions')->whereIn('post_id', $visiblePostIds)
                ->selectRaw('COALESCE(SUM(re_like + re_love + re_funny + re_angry + re_sad + re_wow), 0) as total')
                ->value('total') ?? 0)
            : 0;
        $totalComments = $storiesCount > 0
            ? (int) DB::table('comments')->whereIn('post_id', $visiblePostIds)->where('status', 1)->count()
            : 0;

        return view('frontend.author.profile', [
            'author' => $user,
            'posts' => $posts,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount,
            'followersList' => $followersList,
            'followingList' => $followingList,
            'isFollowing' => $isFollowing,
            'canFollow' => $canFollow,
            'authorStats' => [
                'total_views' => $totalViews,
                'stories_count' => $storiesCount,
                'avg_rating' => $avgRating,
                'total_reactions' => $totalReactions,
                'total_comments' => $totalComments,
            ],
            'title' => ($user->name ?? $user->username) . ' - Profile | Suja Chandran Novels',
        ]);
    }
}

