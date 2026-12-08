<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display a static page on frontend.
     */
    public function show(string $slug): View
    {
        $page = Page::visible()
            ->staticPages()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.page.show', [
            'page' => $page,
            'title' => $page->title . ' - Suja Chandran Novels',
        ]);
    }
}

