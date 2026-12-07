<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorProfileController extends Controller
{
    /**
     * Display the public author profile and their novel catalog (Image 3).
     */
    public function show(Request $request, $username)
    {
        $user = User::where('slug', $username)
            ->orWhere('username', $username)
            ->orWhere(function ($query) use ($username) {
                if ($username === 'sujachandran' || $username === 'admin') {
                    $query->where('role', User::ROLE_ADMIN)->orWhere('id', 1);
                }
            })
            ->first();

        if (!$user) {
            // Fallback to first admin or 404
            $user = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        }

        $posts = Post::visibleOnWebsite()
            ->where('user_id', $user->id)
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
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

        return view('frontend.author.profile', [
            'author' => $user,
            'posts' => $posts,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount,
            'followersList' => $followersList,
            'followingList' => $followingList,
            'isFollowing' => $isFollowing,
            'canFollow' => $canFollow,
            'title' => ($user->name ?? $user->username) . ' - Profile | Suja Chandran Novels',
        ]);
    }
}

