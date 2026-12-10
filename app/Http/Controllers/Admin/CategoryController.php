<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Services\NavigationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of Parent Categories.
     */
    public function index(Request $request)
    {
        $categories = Category::parents(null)
            ->withCount('subcategories')
            ->orderBy('category_order', 'asc')
            ->get();

        return view('pages.categories.index', [
            'title' => 'Categories',
            'categories' => $categories,
        ]);
    }

    /**
     * Show form for creating a new Parent Category.
     */
    public function create()
    {
        return view('pages.categories.create', [
            'title' => 'Add Category',
        ]);
    }

    /**
     * Store a newly created Parent Category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'name_slug' => 'nullable|string|max:200',
            'lang_id' => ['nullable', 'integer', Rule::in(array_keys(NavigationService::getLanguages()))],
            'description' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
            'color' => 'required|string|max:200',
            'category_order' => 'required|integer|min:1',
            'show_on_menu' => 'required|boolean',
            'show_at_homepage' => 'required|boolean',
            'block_type' => 'required|string|in:block-1,block-2,block-3,block-4,block-5',
        ]);

        $slug = Category::generateSlug($request->input('name_slug'), $request->input('name'));

        Category::create([
            'lang_id' => $validated['lang_id'] ?? 1,
            'name' => $validated['name'],
            'name_slug' => $slug,
            'parent_id' => 0,
            'description' => $validated['description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'color' => $validated['color'],
            'block_type' => $validated['block_type'],
            'category_order' => $validated['category_order'],
            'show_at_homepage' => (bool)$validated['show_at_homepage'],
            'show_on_menu' => (bool)$validated['show_on_menu'],
        ]);

        Category::resetCacheDataOnChange();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully!');
    }

    /**
     * Show form for editing a Parent Category.
     */
    public function edit(Category $category)
    {
        if ($category->isSubcategory()) {
            return redirect()->route('admin.subcategories.edit', $category->id);
        }

        return view('pages.categories.edit', [
            'title' => 'Edit Category',
            'category' => $category,
        ]);
    }

    /**
     * Update an existing Parent Category.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'name_slug' => 'nullable|string|max:200',
            'lang_id' => ['nullable', 'integer', Rule::in(array_keys(NavigationService::getLanguages()))],
            'description' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
            'color' => 'required|string|max:200',
            'category_order' => 'required|integer|min:1',
            'show_on_menu' => 'required|boolean',
            'show_at_homepage' => 'required|boolean',
            'block_type' => 'required|string|in:block-1,block-2,block-3,block-4,block-5',
        ]);

        $slug = Category::generateSlug($request->input('name_slug'), $request->input('name'), $category->id);

        $oldColor = $category->color;
        $newColor = $validated['color'];

        $category->update([
            'lang_id' => $validated['lang_id'] ?? $category->lang_id ?? 1,
            'name' => $validated['name'],
            'name_slug' => $slug,
            'parent_id' => 0,
            'description' => $validated['description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'color' => $newColor,
            'block_type' => $validated['block_type'],
            'category_order' => $validated['category_order'],
            'show_at_homepage' => (bool)$validated['show_at_homepage'],
            'show_on_menu' => (bool)$validated['show_on_menu'],
        ]);

        // If color was changed, synchronize to all child subcategories
        if ($oldColor !== $newColor) {
            Category::where('parent_id', $category->id)->update(['color' => $newColor]);
        }

        Category::resetCacheDataOnChange();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully!');
    }

    /**
     * Display a listing of Subcategories.
     */
    public function subcategories()
    {
        $subcategories = Category::onlySubcategoriesQuery()
            ->with('parent')
            ->get();

        return view('pages.categories.subcategories', [
            'title' => 'Subcategories',
            'subcategories' => $subcategories,
        ]);
    }

    /**
     * Show form for creating a new Subcategory.
     */
    public function createSubcategory()
    {
        $selectedLangId = (int) old('lang_id', 1);
        $parentCategories = Category::parents($selectedLangId)->get();

        return view('pages.categories.create_sub', [
            'title' => 'Add Subcategory',
            'parentCategories' => $parentCategories,
        ]);
    }

    /**
     * Store a newly created Subcategory.
     */
    public function storeSubcategory(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:200',
            'name_slug' => 'nullable|string|max:200',
            'lang_id' => ['nullable', 'integer', Rule::in(array_keys(NavigationService::getLanguages()))],
            'description' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
        ]);

        $parent = Category::findOrFail($validated['parent_id']);
        $langId = (int) ($validated['lang_id'] ?? $parent->lang_id ?? 1);

        if ((int) $parent->parent_id !== 0) {
            return back()->withErrors(['parent_id' => 'Subcategories can only be assigned to a top-level parent category.'])->withInput();
        }
        if ((int) $parent->lang_id !== $langId) {
            return back()->withErrors(['parent_id' => 'Parent category and subcategory must belong to the same language.'])->withInput();
        }

        $slug = Category::generateSlug($request->input('name_slug'), $request->input('name'));

        Category::create([
            'lang_id' => $langId,
            'name' => $validated['name'],
            'name_slug' => $slug,
            'parent_id' => $parent->id,
            'description' => $validated['description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'color' => $parent->color, // Subcategory automatically inherits parent color!
            'block_type' => null,
        ]);

        Category::resetCacheDataOnChange();

        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory created successfully!');
    }

    /**
     * Show form for editing a Subcategory.
     */
    public function editSubcategory(Category $category)
    {
        $parentCategories = Category::parents()->get();

        return view('pages.categories.edit_sub', [
            'title' => 'Edit Subcategory',
            'category' => $category,
            'parentCategories' => $parentCategories,
        ]);
    }

    /**
     * Update an existing Subcategory.
     */
    public function updateSubcategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'parent_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:200',
            'name_slug' => 'nullable|string|max:200',
            'lang_id' => ['nullable', 'integer', Rule::in(array_keys(NavigationService::getLanguages()))],
            'description' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
        ]);

        $parent = Category::findOrFail($validated['parent_id']);
        $langId = (int) ($validated['lang_id'] ?? $category->lang_id ?? 1);

        if ((int) $parent->id === (int) $category->id) {
            return back()->withErrors(['parent_id' => 'A category cannot be assigned as its own parent.'])->withInput();
        }
        if ((int) $parent->parent_id !== 0) {
            return back()->withErrors(['parent_id' => 'Subcategories can only be assigned to a top-level parent category.'])->withInput();
        }
        if ((int) $parent->lang_id !== $langId) {
            return back()->withErrors(['parent_id' => 'Parent category and subcategory must belong to the same language.'])->withInput();
        }

        $slug = Category::generateSlug($request->input('name_slug'), $request->input('name'), $category->id);

        $category->update([
            'lang_id' => $langId,
            'name' => $validated['name'],
            'name_slug' => $slug,
            'parent_id' => $parent->id,
            'description' => $validated['description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'color' => $parent->color, // Inherit parent color
            'block_type' => null,
        ]);

        Category::resetCacheDataOnChange();

        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory updated successfully!');
    }

    /**
     * Remove the specified category with integrity guard checks.
     */
    public function destroy(Category $category)
    {
        // 1. Subcategory Check: cannot delete if it has child subcategories
        $hasSubcategories = Category::where('parent_id', $category->id)->exists();
        if ($hasSubcategories) {
            return back()->with('error', 'Delete the subcategories before deleting this category.');
        }

        // 2. Attached Stories Check: cannot delete if any post references this category or subcategory
        $hasPosts = Post::where('category_id', $category->id)
            ->orWhere('subcategory_id', $category->id)
            ->exists();
        if ($hasPosts) {
            return back()->with('error', 'Cannot delete this category because stories are attached to it. Reassign or remove those stories first.');
        }

        $categoryName = $category->name;
        $isSub = $category->isSubcategory();
        $category->delete();

        Category::resetCacheDataOnChange();

        $redirectRoute = $isSub ? 'admin.subcategories.index' : 'admin.categories.index';
        return redirect()->route($redirectRoute)
            ->with('success', "Category '{$categoryName}' deleted successfully!");
    }

    /**
     * AJAX endpoint: Get subcategories for a given parent category ID.
     */
    public function getSubCategories(Request $request)
    {
        if (!checkUserPermission('add_post') && !checkUserPermission('manage_all_posts') && !checkUserPermission('manage_categories')) {
            abort(403, 'Unauthorized.');
        }

        $parentId = $request->input('parent_id');
        $subcategories = Category::where('parent_id', $parentId)
            ->orderBy('category_order', 'asc')
            ->get(['id', 'name', 'color']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($subcategories);
        }

        // Return HTML options if requested
        $options = '<option value="">   </option>';
        foreach ($subcategories as $sub) {
            $options .= "<option value=\"{$sub->id}\">{$sub->name}</option>";
        }

        return response($options);
    }

    /**
     * AJAX endpoint: Get parent categories for a given language ID.
     */
    public function getParentCategoriesByLang(Request $request)
    {
        if (!checkUserPermission('add_post') && !checkUserPermission('manage_all_posts') && !checkUserPermission('manage_categories')) {
            abort(403, 'Unauthorized.');
        }

        $langId = $request->input('lang_id', 1);
        $categories = Category::parents($langId)->get(['id', 'name', 'color', 'block_type']);

        return response()->json($categories);
    }
}
