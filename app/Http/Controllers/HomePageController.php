<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class HomePageController extends Controller
{
    public function index(): View
    {
        $posts = Post::visibleOnWebsite()
            ->with(['category', 'user'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderByDesc('is_featured')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->take(24)
            ->get();

        return view('welcome', [
            'title' => 'Tamil Novels Hub',
            'publicPosts' => $posts->map(fn (Post $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'summary' => $post->summary,
                'image' => $post->image_default ? asset($post->image_default) : ($post->image_url ?: ($post->image_big ? asset($post->image_big) : asset('assets/covers/en_mogath_theeye.svg'))),
                'url' => route('frontend.post.show', $post->title_slug),
                'category' => $post->category?->name ?? '',
                'category_slug' => $post->category?->name_slug ?? '',
                'author' => $post->user?->name ?? 'Admin',
                'format' => strtoupper(str_replace('_', ' ', $post->post_type)),
                'featured' => $post->is_featured,
                'rating_avg' => $post->ratings_count > 0 ? number_format((float) $post->ratings_avg_rating, 1) : '0.0',
                'rating_count' => (int) ($post->ratings_count ?? 0),
            ]),
        ]);
    }
}
