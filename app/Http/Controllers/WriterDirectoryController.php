<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WriterDirectoryController extends Controller
{
    /**
     * Display the public Writers (Authors) directory.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $writers = User::query()
            ->where('status', User::STATUS_ACTIVE)
            ->where(function ($q) {
                $q->where('role', User::ROLE_AUTHOR)
                    ->orWhereHas('posts', fn ($postQuery) => $postQuery->visibleOnWebsite());
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', '%' . $search . '%')
                        ->orWhere('username', 'like', '%' . $search . '%')
                        ->orWhere('about_me', 'like', '%' . $search . '%');
                });
            })
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->visibleOnWebsite()])
            ->withCount('followers')
            ->withSum(['posts as story_views_sum' => fn ($q) => $q->visibleOnWebsite()], 'pageviews')
            ->orderByDesc('story_views_sum')
            ->orderByDesc('published_posts_count')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.frontend.writers', [
            'writers' => $writers,
            'search' => $search,
            'title' => 'Writers - Suja Chandran Novels',
        ]);
    }
}
