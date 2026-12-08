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

    public static function isValidLanguageId(int $langId): bool
    {
        return array_key_exists($langId, self::getLanguages());
    }

    /**
     * Validate parent assignment for a navigation item (prevents self-parenting, cycles,
     * cross-language parents, invalid parent types, and unsupported nesting depth).
     */
    public function validateParentAssignment(
        string $itemType,
        ?int $itemId,
        int $parentId,
        int $langId,
        ?string $parentType = null
    ): ?string {
        if ($parentId <= 0) {
            return null;
        }

        if (!self::isValidLanguageId($langId)) {
            return 'Invalid language selected.';
        }

        $isCategoryItem = in_array($itemType, ['category', 'subcategory'], true);
        $expectedGroup = $isCategoryItem ? 'category' : 'page';

        if ($parentType !== null && $parentType !== '') {
            if (!in_array($parentType, ['category', 'subcategory', 'page', 'link'], true)) {
                return 'Invalid parent item type.';
            }
            $parentGroup = in_array($parentType, ['category', 'subcategory'], true) ? 'category' : 'page';
            if ($parentGroup !== $expectedGroup) {
                return 'Parent item type is incompatible with this menu item.';
            }
        }

        if ($itemId !== null && $parentId === $itemId) {
            return 'A menu item cannot be assigned as its own parent.';
        }

        if ($isCategoryItem) {
            $parent = Category::find($parentId);
            if (!$parent) {
                return 'Selected parent category does not exist.';
            }
            if ((int) $parent->lang_id !== $langId) {
                return 'Parent menu item must belong to the same language.';
            }
            if ((int) $parent->parent_id > 0) {
                return 'Menu nesting cannot exceed 2 levels.';
            }

            // Guard against circular references
            $visited = $itemId ? [$itemId] : [];
            $cursor = $parent;
            while ($cursor && (int) $cursor->parent_id > 0) {
                if (in_array((int) $cursor->id, $visited, true) || in_array((int) $cursor->parent_id, $visited, true)) {
                    return 'Circular parent reference is not allowed.';
                }
                $visited[] = (int) $cursor->id;
                $cursor = Category::find((int) $cursor->parent_id);
            }

            return null;
        }

        $parent = Page::where('id', $parentId)->where('location', 'main')->first();
        if (!$parent) {
            return 'Selected parent menu item does not exist.';
        }
        if ((int) $parent->lang_id !== $langId) {
            return 'Parent menu item must belong to the same language.';
        }
        if ((int) $parent->parent_id > 0) {
            return 'Menu nesting cannot exceed 2 levels.';
        }

        $visited = $itemId ? [$itemId] : [];
        $cursor = $parent;
        while ($cursor && (int) $cursor->parent_id > 0) {
            if (in_array((int) $cursor->id, $visited, true) || in_array((int) $cursor->parent_id, $visited, true)) {
                return 'Circular parent reference is not allowed.';
            }
            $visited[] = (int) $cursor->id;
            $cursor = Page::find((int) $cursor->parent_id);
        }

        return null;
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
        return $this->validateAndApplySortOrder($treeData)['valid'];
    }

    /**
     * Validate and apply drag-and-drop sort order inside a DB transaction.
     *
     * @return array{valid: bool, message: string}
     */
    public function validateAndApplySortOrder(array $treeData): array
    {
        if (empty($treeData)) {
            return ['valid' => false, 'message' => 'Navigation items payload cannot be empty.'];
        }

        $seen = [];
        $operations = [];

        $validationError = $this->collectSortOperations($treeData, 0, 0, null, null, $seen, $operations);
        if ($validationError !== null) {
            return ['valid' => false, 'message' => $validationError];
        }

        DB::beginTransaction();
        try {
            foreach ($operations as $op) {
                if ($op['group'] === 'category') {
                    DB::table('categories')->where('id', $op['id'])->update([
                        'category_order' => $op['order'],
                        'parent_id' => $op['parent_id'],
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('pages')->where('id', $op['id'])->update([
                        'page_order' => $op['order'],
                        'parent_id' => $op['parent_id'],
                        'updated_at' => now(),
                    ]);
                }
            }
            DB::commit();

            return ['valid' => true, 'message' => 'Navigation order updated successfully.'];
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return ['valid' => false, 'message' => 'Failed to update menu order. Please try again.'];
        }
    }

    /**
     * Recursively validate sort payload nodes and collect DB updates.
     */
    protected function collectSortOperations(
        array $items,
        int $parentId,
        int $level,
        ?string $parentGroup,
        ?int $parentLangId,
        array &$seen,
        array &$operations
    ): ?string {
        if ($level > 1) {
            return 'Menu nesting cannot exceed 2 levels.';
        }

        foreach ($items as $index => $itemData) {
            if (!is_array($itemData)) {
                return 'Malformed navigation sort item.';
            }

            $id = filter_var($itemData['id'] ?? null, FILTER_VALIDATE_INT);
            $type = $itemData['type'] ?? null;

            if ($id === false || $id <= 0 || !in_array($type, ['category', 'subcategory', 'page', 'link'], true)) {
                return 'Every navigation item must have a valid ID and supported type.';
            }

            $group = in_array($type, ['category', 'subcategory'], true) ? 'category' : 'page';
            $seenKey = $group . ':' . $id;

            if (isset($seen[$seenKey])) {
                return 'Duplicate menu item ID detected in sort payload.';
            }
            $seen[$seenKey] = true;

            if ($parentGroup !== null && $group !== $parentGroup) {
                return 'Incompatible parent-child menu item types in sort payload.';
            }

            $record = $group === 'category'
                ? DB::table('categories')->select('id', 'lang_id')->where('id', $id)->first()
                : DB::table('pages')->select('id', 'lang_id')->where('id', $id)->first();

            if (!$record) {
                return 'One or more navigation items no longer exist.';
            }

            if ($parentLangId !== null && (int) $record->lang_id !== $parentLangId) {
                return 'Parent and child menu items must belong to the same language.';
            }

            $operations[] = [
                'group' => $group,
                'id' => (int) $id,
                'parent_id' => $parentId,
                'order' => $index + 1,
            ];

            if (isset($itemData['children'])) {
                if (!is_array($itemData['children'])) {
                    return 'Malformed children payload.';
                }
                if (!empty($itemData['children'])) {
                    $childErr = $this->collectSortOperations(
                        $itemData['children'],
                        (int) $id,
                        $level + 1,
                        $group,
                        (int) $record->lang_id,
                        $seen,
                        $operations
                    );
                    if ($childErr !== null) {
                        return $childErr;
                    }
                }
            }
        }

        return null;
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

