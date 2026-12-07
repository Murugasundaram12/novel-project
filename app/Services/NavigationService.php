<?php

namespace App\Services;

use App\Models\Category;
use App\Models\GeneralSetting;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NavigationService
{
    /**
     * Supported application languages.
     */
    public static function getLanguages(): array
    {
        return [
            1 => ['id' => 1, 'name' => 'Tamil', 'short' => 'ta'],
            2 => ['id' => 2, 'name' => 'English', 'short' => 'en'],
        ];
    }

    /**
     * Get unified navigation menu items for a specific language.
     *
     * @param int $langId
     * @param bool $onlyVisible
     * @return Collection
     */
    public function getMenuLinks(int $langId = 1, bool $onlyVisible = false): Collection
    {
        // Determine effective category language ID (fall back to lang_id = 1 if active locale has no categories)
        $categoryLangId = $langId;
        if ($categoryLangId !== 1) {
            $hasLocaleCategories = DB::table('categories')
                ->where('lang_id', $langId)
                ->when($onlyVisible, fn ($q) => $q->where('show_on_menu', 1))
                ->exists();

            if (!$hasLocaleCategories) {
                $categoryLangId = 1;
            }
        }

        // 1. Fetch Categories and Subcategories
        $categoriesQuery = DB::table('categories')
            ->select([
                'id as item_id',
                'lang_id as item_lang_id',
                'name as item_name',
                'name_slug as item_slug',
                'category_order as item_order',
                DB::raw("'main' as item_location"),
                DB::raw("CASE WHEN parent_id > 0 THEN 'subcategory' ELSE 'category' END as item_type"),
                DB::raw("NULL as item_link"),
                'parent_id as item_parent_id',
                DB::raw("'category' as item_parent_type"),
                'show_on_menu as item_visibility',
            ])
            ->where('lang_id', $categoryLangId);

        if ($onlyVisible) {
            $categoriesQuery->where('show_on_menu', 1);
        }

        // 2. Fetch Pages and Custom Links
        $pagesQuery = DB::table('pages')
            ->select([
                'id as item_id',
                'lang_id as item_lang_id',
                'title as item_name',
                'slug as item_slug',
                'page_order as item_order',
                'location as item_location',
                DB::raw("CASE WHEN page_type = 'link' THEN 'link' ELSE 'page' END as item_type"),
                'link as item_link',
                'parent_id as item_parent_id',
                DB::raw("'page' as item_parent_type"),
                'visibility as item_visibility',
            ])
            ->where('lang_id', $langId)
            ->where('location', 'main');

        if ($onlyVisible) {
            $pagesQuery->where('visibility', 1);
        }

        // 3. Union queries
        $items = $categoriesQuery->unionAll($pagesQuery)->get();

        // 4. Map and enrich each item with URL and clean properties
        $categoriesSlugMap = DB::table('categories')->where('lang_id', $categoryLangId)->pluck('name_slug', 'id');

        $mapped = $items->map(function ($item) use ($categoriesSlugMap) {
            $item->item_id = (int) $item->item_id;
            $item->item_lang_id = (int) $item->item_lang_id;
            $item->item_order = (int) $item->item_order;
            $item->item_parent_id = (int) $item->item_parent_id;
            $item->item_visibility = (int) $item->item_visibility;

            // Generate clean dynamic URL
            $parentSlug = ($item->item_type === 'subcategory' && isset($categoriesSlugMap[$item->item_parent_id]))
                ? $categoriesSlugMap[$item->item_parent_id]
                : null;

            $item->item_url = $this->generateMenuItemURL($item, $parentSlug);

            return $item;
        });

        // 5. Sort by order
        return $mapped->sortBy('item_order')->values();
    }

    /**
     * Get hierarchical menu tree with children.
     *
     * @param int $langId
     * @param bool $onlyVisible
     * @return Collection
     */
    public function getMenuTree(int $langId = 1, bool $onlyVisible = false): Collection
    {
        $allItems = $this->getMenuLinks($langId, $onlyVisible);

        return $this->buildMenuTree($allItems);
    }

    /**
     * Build parent-child hierarchy from a flat collection.
     *
     * @param Collection $items
     * @param int $parentId
     * @return Collection
     */
    public function buildMenuTree(Collection $items, int $parentId = 0, ?string $parentType = null): Collection
    {
        $branch = collect();

        foreach ($items as $item) {
            $matchesParent = ($item->item_parent_id === $parentId)
                && ($parentId === 0 || $parentType === null || $item->item_parent_type === $parentType);

            if ($matchesParent) {
                $childParentType = in_array($item->item_type, ['category', 'subcategory'], true)
                    ? 'category'
                    : 'page';
                $children = $this->buildMenuTree($items, $item->item_id, $childParentType);
                $item->children = $children;
                $branch->push($item);
            }
        }

        return $branch->sortBy('item_order')->values();
    }

    /**
     * Generate dynamic, safe URL for a navigation item.
     *
     * @param object $item
     * @param string|null $parentSlug
     * @return string
     */
    public function generateMenuItemURL(object $item, ?string $parentSlug = null): string
    {
        $type = $item->item_type ?? 'link';

        switch ($type) {
            case 'category':
                return !empty($item->item_slug) ? url('/category/' . $item->item_slug) : '#';

            case 'subcategory':
                if (!empty($parentSlug) && !empty($item->item_slug)) {
                    return url('/category/' . $parentSlug . '/' . $item->item_slug);
                }
                return !empty($item->item_slug) ? url('/category/' . $item->item_slug) : '#';

            case 'page':
                return !empty($item->item_slug) ? url('/page/' . $item->item_slug) : '#';

            case 'link':
            default:
                $link = trim($item->item_link ?? '');
                if (empty($link) || $link === '#') {
                    return '#';
                }

                // Security: Prevent unsafe URL schemes (e.g. javascript:)
                $lowered = strtolower($link);
                if (str_starts_with($lowered, 'javascript:') || str_starts_with($lowered, 'data:') || str_starts_with($lowered, 'vbscript:')) {
                    return '#';
                }

                // If already full URL or root-relative URL, return as is
                if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://') || str_starts_with($link, '//')) {
                    return $link;
                }

                if (str_starts_with($link, '/')) {
                    return url($link);
                }

                return url('/' . $link);
        }
    }

    /**
     * Save drag-and-drop sort order and parent-child hierarchy in the database.
     *
     * @param array $treeData
     * @return bool
     */
    public function updateSortOrder(array $treeData): bool
    {
        DB::beginTransaction();
        try {
            $this->processSortLevel($treeData, 0);
            DB::commit();
            return true;
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return false;
        }
    }

    /**
     * Recursively process sorting and hierarchy level.
     *
     * @param array $items
     * @param int $parentId
     * @param int $level
     */
    protected function processSortLevel(array $items, int $parentId = 0, int $level = 0): void
    {
        foreach ($items as $index => $itemData) {
            $id = (int) ($itemData['id'] ?? 0);
            $type = $itemData['type'] ?? 'link';
            $order = $index + 1;

            if ($id <= 0) {
                continue;
            }

            if ($type === 'category' || $type === 'subcategory') {
                DB::table('categories')->where('id', $id)->update([
                    'category_order' => $order,
                    'parent_id' => $parentId,
                    'updated_at' => now(),
                ]);
            } elseif ($type === 'page' || $type === 'link') {
                DB::table('pages')->where('id', $id)->update([
                    'page_order' => $order,
                    'parent_id' => $parentId,
                    'updated_at' => now(),
                ]);
            }

            // Process nested children if any
            if (!empty($itemData['children']) && is_array($itemData['children'])) {
                $this->processSortLevel($itemData['children'], $id, $level + 1);
            }
        }
    }

    /**
     * Toggle visibility of an item.
     *
     * @param string $type
     * @param int $id
     * @param bool|null $newVisibility
     * @return bool
     */
    public function toggleVisibility(string $type, int $id, ?bool $newVisibility = null): bool
    {
        if ($type === 'category' || $type === 'subcategory') {
            $cat = Category::find($id);
            if ($cat) {
                $cat->show_on_menu = $newVisibility !== null ? ($newVisibility ? 1 : 0) : ($cat->show_on_menu ? 0 : 1);
                return $cat->save();
            }
        } elseif ($type === 'page' || $type === 'link') {
            $page = Page::find($id);
            if ($page) {
                $page->visibility = $newVisibility !== null ? ($newVisibility ? 1 : 0) : ($page->visibility ? 0 : 1);
                return $page->save();
            }
        }

        return false;
    }

    /**
     * Get list of top-level menus available as parents for dropdowns.
     *
     * @param int $langId
     * @return Collection
     */
    public function getAvailableParentMenus(int $langId = 1): Collection
    {
        $all = $this->getMenuLinks($langId, false);

        // Allow any top-level item (parent_id == 0) to be a parent
        return $all->where('item_parent_id', 0)->values();
    }

    /**
     * Batch-load latest visible posts for all category menu items (and their subcategories)
     * to power single-category and multi-category megamenus without N+1 queries.
     */
    public function attachMegamenuPosts(Collection $menuTree, int $perTabLimit = 4): Collection
    {
        $categoryIds = $menuTree
            ->where('item_type', 'category')
            ->pluck('item_id')
            ->filter()
            ->unique()
            ->values();

        if ($categoryIds->isEmpty()) {
            return $menuTree;
        }

        $postsByCategory = Post::visibleOnWebsite()
            ->whereIn('category_id', $categoryIds)
            ->with(['user', 'category'])
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderByDesc('date_published')
            ->orderByDesc('id')
            ->get()
            ->groupBy('category_id');

        foreach ($menuTree as $item) {
            if ($item->item_type !== 'category') {
                continue;
            }

            $catPosts = $postsByCategory->get($item->item_id, collect());
            $item->megamenu_all_posts = $catPosts->take($perTabLimit)->values();

            $subPosts = [];
            if (isset($item->children) && $item->children->isNotEmpty()) {
                foreach ($item->children as $child) {
                    if ($child->item_type === 'subcategory') {
                        $subPosts[$child->item_id] = $catPosts
                            ->where('subcategory_id', $child->item_id)
                            ->take($perTabLimit)
                            ->values();
                    }
                }
            }
            $item->megamenu_sub_posts = $subPosts;
        }

        return $menuTree;
    }
}

