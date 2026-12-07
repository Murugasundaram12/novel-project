<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Search published posts by title, summary, or keywords (?q=...).
     */
    public function index(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));

        $posts = Post::visibleOnWebsite()
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->when($query !== '', function ($qBuilder) use ($query) {
                $qBuilder->where(function ($sub) use ($query) {
                    $sub->where('title', 'like', '%' . $query . '%')
                        ->orWhere('summary', 'like', '%' . $query . '%')
                        ->orWhere('keywords', 'like', '%' . $query . '%');
                });
            })
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('pages.frontend.search', [
            'query' => $query,
            'posts' => $posts,
            'title' => ($query !== '' ? 'Search: ' . $query : 'Search') . ' - Suja Chandran Novels',
        ]);
    }
}
