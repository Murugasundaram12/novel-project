<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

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
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->paginate(12);

        return view('frontend.author.profile', [
            'author' => $user,
            'posts' => $posts,
            'title' => ($user->name ?? $user->username) . ' - Profile | Suja Chandran Novels',
        ]);
    }
}

