<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Competition;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap_xml_v1', 900, function () {
            $urls = [];

            $staticRoutes = [
                ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
                ['loc' => route('competitions.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => route('competitions.winners'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('competitions.stories'), 'priority' => '0.8', 'changefreq' => 'daily'],
                ['loc' => route('stories.regular'), 'priority' => '0.8', 'changefreq' => 'daily'],
                ['loc' => route('rankings.stories'), 'priority' => '0.8', 'changefreq' => 'daily'],
                ['loc' => route('rankings.writers'), 'priority' => '0.8', 'changefreq' => 'daily'],
                ['loc' => route('writers.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('discussions.index'), 'priority' => '0.7', 'changefreq' => 'daily'],
                ['loc' => route('contact.show'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ];

            foreach ($staticRoutes as $item) {
                $urls[] = $item;
            }

            // Visible parent categories
            $parents = Category::query()
                ->where('parent_id', 0)
                ->where('show_on_menu', 1)
                ->get(['id', 'name_slug', 'updated_at']);

            $parentMap = $parents->keyBy('id');

            foreach ($parents as $cat) {
                if (! empty($cat->name_slug)) {
                    $urls[] = [
                        'loc' => route('frontend.category', $cat->name_slug),
                        'lastmod' => optional($cat->updated_at)->toAtomString(),
                        'priority' => '0.8',
                        'changefreq' => 'daily',
                    ];
                }
            }

            // Visible subcategories whose parent is visible
            $subs = Category::query()
                ->where('parent_id', '>', 0)
                ->where('show_on_menu', 1)
                ->whereIn('parent_id', $parents->pluck('id'))
                ->get(['parent_id', 'name_slug', 'updated_at']);

            foreach ($subs as $sub) {
                $parent = $parentMap->get($sub->parent_id);
                if ($parent && ! empty($parent->name_slug) && ! empty($sub->name_slug)) {
                    $urls[] = [
                        'loc' => route('frontend.subcategory', [$parent->name_slug, $sub->name_slug]),
                        'lastmod' => optional($sub->updated_at)->toAtomString(),
                        'priority' => '0.7',
                        'changefreq' => 'weekly',
                    ];
                }
            }

            // Publicly visible stories (excluding auth-gated, drafts, hidden, and future scheduled posts)
            Post::visibleOnWebsite()
                ->where('need_auth', false)
                ->orderByDesc('date_published')
                ->orderByDesc('id')
                ->get(['title_slug', 'updated_at', 'date_published'])
                ->each(function (Post $post) use (&$urls) {
                    if (! empty($post->title_slug)) {
                        $lastmod = $post->updated_at ?? $post->date_published;
                        $urls[] = [
                            'loc' => route('frontend.post.show', $post->title_slug),
                            'lastmod' => optional($lastmod)->toAtomString(),
                            'priority' => '0.9',
                            'changefreq' => 'weekly',
                        ];
                    }
                });

            // Public competitions
            Competition::query()
                ->whereIn('status', ['live', 'upcoming', 'closed', 'completed'])
                ->orderByDesc('id')
                ->get(['slug', 'updated_at'])
                ->each(function (Competition $comp) use (&$urls) {
                    if (! empty($comp->slug)) {
                        $urls[] = [
                            'loc' => route('competitions.show', $comp->slug),
                            'lastmod' => optional($comp->updated_at)->toAtomString(),
                            'priority' => '0.8',
                            'changefreq' => 'weekly',
                        ];
                    }
                });

            // Public static CMS pages
            Page::visible()
                ->staticPages()
                ->get(['slug', 'updated_at'])
                ->each(function (Page $page) use (&$urls) {
                    if (! empty($page->slug)) {
                        $urls[] = [
                            'loc' => route('frontend.page.show', $page->slug),
                            'lastmod' => optional($page->updated_at)->toAtomString(),
                            'priority' => '0.6',
                            'changefreq' => 'monthly',
                        ];
                    }
                });

            // Active authors with publicly visible stories
            User::query()
                ->where('status', 1)
                ->whereHas('posts', fn ($q) => $q->visibleOnWebsite()->where('need_auth', false))
                ->get(['id', 'slug', 'username', 'updated_at'])
                ->each(function (User $author) use (&$urls) {
                    $profileSlug = $author->slug ?: ($author->username ?: $author->id);
                    $urls[] = [
                        'loc' => route('frontend.author.profile', $profileSlug),
                        'lastmod' => optional($author->updated_at)->toAtomString(),
                        'priority' => '0.7',
                        'changefreq' => 'weekly',
                    ];
                });

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
