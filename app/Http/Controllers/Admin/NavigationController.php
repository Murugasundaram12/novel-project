<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNavigationLinkRequest;
use App\Models\Category;
use App\Models\GeneralSetting;
use App\Models\Page;
use App\Services\NavigationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NavigationController extends Controller
{
    protected NavigationService $navigationService;

    public function __construct(NavigationService $navigationService)
    {
        $this->navigationService = $navigationService;
    }

    /**
     * Display navigation management page.
     */
    public function index(Request $request): View
    {
        $requestedLang = (int) $request->input('lang', 1);
        $langId = NavigationService::isValidLanguageId($requestedLang) ? $requestedLang : 1;
        $settings = GeneralSetting::getSettings();
        $menuTree = $this->navigationService->getMenuTree($langId, false);
        $parentMenus = $this->navigationService->getAvailableParentMenus($langId);
        $languages = NavigationService::getLanguages();

        return view('admin.navigation.index', [
            'title' => 'Navigation Management',
            'langId' => $langId,
            'settings' => $settings,
            'menuTree' => $menuTree,
            'parentMenus' => $parentMenus,
            'languages' => $languages,
        ]);
    }

    /**
     * Store a newly created custom menu link.
     */
    public function store(StoreNavigationLinkRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $page = Page::create([
            'lang_id' => $validated['lang_id'],
            'title' => $validated['title'],
            'slug' => Page::generateUniqueSlug($validated['title']),
            'link' => $validated['link'] ?? '#',
            'page_order' => $validated['page_order'] ?? 1,
            'parent_id' => $validated['parent_id'] ?? 0,
            'visibility' => (int) $validated['visibility'],
            'location' => 'main',
            'page_type' => 'link',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Navigation link created successfully.',
                'item' => $page,
            ]);
        }

        return redirect()->route('admin.navigation', ['lang' => $validated['lang_id']])
            ->with('success', 'Navigation link added successfully.');
    }

    /**
     * Get item details for editing.
     */
    public function edit(string $type, int $id): JsonResponse
    {
        if ($type === 'link' || $type === 'page') {
            $page = Page::findOrFail($id);
            return response()->json([
                'success' => true,
                'type' => $type,
                'item' => [
                    'id' => $page->id,
                    'title' => $page->title,
                    'link' => $page->link,
                    'slug' => $page->slug,
                    'parent_id' => $page->parent_id,
                    'order' => $page->page_order,
                    'visibility' => $page->visibility,
                    'lang_id' => $page->lang_id,
                ],
            ]);
        } elseif ($type === 'category' || $type === 'subcategory') {
            $cat = Category::findOrFail($id);
            return response()->json([
                'success' => true,
                'type' => $type,
                'item' => [
                    'id' => $cat->id,
                    'title' => $cat->name,
                    'slug' => $cat->name_slug,
                    'parent_id' => $cat->parent_id,
                    'order' => $cat->category_order,
                    'visibility' => $cat->show_on_menu,
                    'lang_id' => $cat->lang_id,
                ],
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid menu item type.'], 404);
    }

    /**
     * Update an existing navigation item.
     */
    public function update(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'link' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|integer|min:0',
            'parent_type' => 'nullable|string|in:category,subcategory,page,link',
            'page_order' => 'nullable|integer|min:1',
            'visibility' => 'required|in:0,1',
        ]);

        if (!in_array($type, ['link', 'page', 'category', 'subcategory'], true)) {
            return response()->json(['success' => false, 'message' => 'Invalid item type.'], 400);
        }

        $parentId = (int) ($validated['parent_id'] ?? 0);
        $parentType = $validated['parent_type'] ?? null;

        if ($type === 'link' || $type === 'page') {
            $page = Page::findOrFail($id);

            $hierarchyError = $this->navigationService->validateParentAssignment(
                $type,
                $page->id,
                $parentId,
                (int) $page->lang_id,
                $parentType
            );
            if ($hierarchyError !== null) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $hierarchyError, 'errors' => ['parent_id' => [$hierarchyError]]], 422);
                }
                return back()->withErrors(['parent_id' => $hierarchyError])->withInput();
            }

            $page->update([
                'title' => $validated['title'],
                'link' => $type === 'link' ? ($validated['link'] ?? '#') : $page->link,
                'parent_id' => $parentId,
                'page_order' => $validated['page_order'] ?? $page->page_order,
                'visibility' => (int) $validated['visibility'],
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Menu item updated successfully.']);
            }
            return back()->with('success', 'Menu item updated successfully.');
        }

        $cat = Category::findOrFail($id);

        $hierarchyError = $this->navigationService->validateParentAssignment(
            $type,
            $cat->id,
            $parentId,
            (int) $cat->lang_id,
            $parentType
        );
        if ($hierarchyError !== null) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $hierarchyError, 'errors' => ['parent_id' => [$hierarchyError]]], 422);
            }
            return back()->withErrors(['parent_id' => $hierarchyError])->withInput();
        }

        $cat->update([
            'name' => $validated['title'],
            'parent_id' => $parentId,
            'category_order' => $validated['page_order'] ?? $cat->category_order,
            'show_on_menu' => (int) $validated['visibility'],
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category updated successfully.']);
        }
        return back()->with('success', 'Category updated successfully.');
    }

    /**
     * Delete a navigation item safely.
     */
    public function destroy(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        DB::beginTransaction();
        try {
            if ($type === 'link' || $type === 'page') {
                $page = Page::findOrFail($id);
                // Move children to root
                Page::where('parent_id', $page->id)->update(['parent_id' => 0]);
                $page->delete();
            } elseif ($type === 'category' || $type === 'subcategory') {
                $cat = Category::findOrFail($id);
                // If it has subcategories, update parent_id to 0
                Category::where('parent_id', $cat->id)->update(['parent_id' => 0]);
                // Instead of hard deleting a category with posts, we hide from menu or delete if empty
                if ($cat->posts()->count() > 0) {
                    $cat->update(['show_on_menu' => 0]);
                } else {
                    $cat->delete();
                }
            }

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Item deleted from navigation successfully.']);
            }

            return back()->with('success', 'Menu item removed successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete item: ' . $e->getMessage()], 500);
            }

            return back()->with('error', 'Error deleting menu item.');
        }
    }

    /**
     * Handle drag-and-drop sort order update via AJAX.
     */
    public function sort(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
        ]);

        $result = $this->navigationService->validateAndApplySortOrder($validated['items']);

        if ($result['valid']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 422);
    }

    /**
     * Toggle Home menu link display.
     */
    public function toggleHome(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'show_home_link' => 'required|in:0,1',
        ]);

        $settings = GeneralSetting::getSettings();
        $settings->show_home_link = (int) $validated['show_home_link'];
        $settings->save();

        return response()->json([
            'success' => true,
            'message' => 'Home menu setting updated.',
            'show_home_link' => $settings->show_home_link,
        ]);
    }

    /**
     * Update menu item visible limit.
     */
    public function updateMenuLimit(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'menu_limit' => 'required|integer|min:1|max:50',
        ]);

        $settings = GeneralSetting::getSettings();
        $settings->menu_limit = (int) $validated['menu_limit'];
        $settings->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Menu limit updated successfully.',
                'menu_limit' => $settings->menu_limit,
            ]);
        }

        return back()->with('success', 'Maximum visible menu items updated.');
    }

    /**
     * Toggle item visibility on menu via AJAX.
     */
    public function toggleVisibility(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|string|in:category,subcategory,page,link',
            'id' => 'required|integer',
            'visibility' => 'nullable|in:0,1',
        ]);

        $newVis = isset($validated['visibility']) ? (bool) $validated['visibility'] : null;
        $success = $this->navigationService->toggleVisibility($validated['type'], (int) $validated['id'], $newVis);

        if ($success) {
            $currentVisibility = in_array($validated['type'], ['category', 'subcategory'], true)
                ? (int) (Category::find((int) $validated['id'])?->show_on_menu ?? 0)
                : (int) (Page::find((int) $validated['id'])?->visibility ?? 0);

            return response()->json([
                'success' => true,
                'visibility' => $currentVisibility,
                'message' => $currentVisibility === 1 ? 'Item is now visible on menu.' : 'Item hidden from menu.',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Could not update visibility.'], 400);
    }
}

