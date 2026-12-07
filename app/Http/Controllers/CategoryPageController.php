<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryPageController extends Controller
{
    /**
     * Parent Category Page (/{category_slug})
     */
    public function category($slug)
    {
        $category = Category::where('name_slug', $slug)
            ->where('parent_id', 0)
            ->with(['subcategories'])
            ->firstOrFail();
        $posts = Post::visibleOnWebsite()
            ->with('user')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->where('category_id', $category->id)
            ->orderByDesc('is_featured')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->get();

        return view('pages.frontend.category', [
            'category' => $category,
            'subcategories' => $category->subcategories,
            'activeSubcategory' => null,
            'posts' => $posts,
            'title' => $category->name . ' -  ',
        ]);
    }

    /**
     * Subcategory Page (/{parent_slug}/{subcategory_slug})
     */
    public function subcategory($parentSlug, $subSlug)
    {
        $parent = Category::where('name_slug', $parentSlug)
            ->where('parent_id', 0)
            ->firstOrFail();

        $subcategory = Category::where('name_slug', $subSlug)
            ->where('parent_id', $parent->id)
            ->firstOrFail();
        $posts = Post::visibleOnWebsite()
            ->with('user')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->where('category_id', $parent->id)
            ->where('subcategory_id', $subcategory->id)
            ->orderByDesc('is_featured')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->get();

        return view('pages.frontend.category', [
            'category' => $parent,
            'subcategories' => $parent->subcategories,
            'activeSubcategory' => $subcategory,
            'posts' => $posts,
            'title' => $subcategory->name . ' | ' . $parent->name . ' -  ',
        ]);
    }
}
