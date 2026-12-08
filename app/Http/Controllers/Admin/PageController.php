<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\HtmlSanitizerService;
use App\Services\NavigationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $langParam = $request->query('lang');
        $langId = ($langParam !== null && $langParam !== '' && NavigationService::isValidLanguageId((int) $langParam))
            ? (int) $langParam
            : null;

        $pages = Page::staticPages()
            ->with('parent:id,title')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($langId !== null, fn ($q) => $q->where('lang_id', $langId))
            ->orderBy('page_order', 'asc')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pages.index', [
            'title' => 'Pages Management',
            'pages' => $pages,
            'search' => $search,
            'langId' => $langId,
            'languages' => NavigationService::getLanguages(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.create', [
            'title' => 'Add Page',
            'languages' => NavigationService::getLanguages(),
            'parentPages' => Page::staticPages()->where('parent_id', 0)->orderBy('page_order')->get(),
        ]);
    }

    public function store(
        Request $request,
        HtmlSanitizerService $sanitizer,
        NavigationService $navigationService
    ): RedirectResponse {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:500',
            'lang_id' => ['required', 'integer', Rule::in(array_keys(NavigationService::getLanguages()))],
            'description' => 'nullable|string|max:1000',
            'keywords' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'page_order' => 'nullable|integer|min:1',
            'parent_id' => 'nullable|integer|min:0',
            'parent_type' => 'nullable|string|in:page,link,category,subcategory',
            'visibility' => 'required|in:0,1',
            'location' => 'required|in:main,footer,none',
        ]);

        $parentId = (int) ($validated['parent_id'] ?? 0);
        $langId = (int) $validated['lang_id'];
        $parentType = $validated['parent_type'] ?? null;

        if ($parentId > 0) {
            $parentError = $navigationService->validateParentAssignment('page', null, $parentId, $langId, $parentType);
            if ($parentError !== null) {
                return back()->withErrors(['parent_id' => $parentError])->withInput();
            }
        }

        $slugSource = !empty(trim((string) ($validated['slug'] ?? '')))
            ? trim((string) $validated['slug'])
            : $validated['title'];

        Page::create([
            'lang_id' => $langId,
            'title' => trim($validated['title']),
            'slug' => Page::generateUniqueSlug($slugSource),
            'description' => isset($validated['description']) ? strip_tags(trim($validated['description'])) : null,
            'keywords' => isset($validated['keywords']) ? strip_tags(trim($validated['keywords'])) : null,
            'content' => $sanitizer->sanitizeRichText($validated['content'] ?? null),
            'link' => null,
            'page_order' => (int) ($validated['page_order'] ?? 1),
            'visibility' => (int) $validated['visibility'],
            'parent_id' => $parentId,
            'location' => $validated['location'],
            'page_type' => 'page',
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page): View
    {
        abort_if($page->page_type !== 'page', 404);

        return view('admin.pages.edit', [
            'title' => 'Edit Page',
            'page' => $page,
            'languages' => NavigationService::getLanguages(),
            'parentPages' => Page::staticPages()
                ->where('parent_id', 0)
                ->where('id', '!=', $page->id)
                ->orderBy('page_order')
                ->get(),
        ]);
    }

    public function update(
        Request $request,
        Page $page,
        HtmlSanitizerService $sanitizer,
        NavigationService $navigationService
    ): RedirectResponse {
        abort_if($page->page_type !== 'page', 404);

        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'nullable|string|max:500',
            'lang_id' => ['required', 'integer', Rule::in(array_keys(NavigationService::getLanguages()))],
            'description' => 'nullable|string|max:1000',
            'keywords' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'page_order' => 'nullable|integer|min:1',
            'parent_id' => 'nullable|integer|min:0',
            'parent_type' => 'nullable|string|in:page,link,category,subcategory',
            'visibility' => 'required|in:0,1',
            'location' => 'required|in:main,footer,none',
        ]);

        $parentId = (int) ($validated['parent_id'] ?? 0);
        $langId = (int) $validated['lang_id'];
        $parentType = $validated['parent_type'] ?? null;

        if ($parentId > 0) {
            $parentError = $navigationService->validateParentAssignment('page', $page->id, $parentId, $langId, $parentType);
            if ($parentError !== null) {
                return back()->withErrors(['parent_id' => $parentError])->withInput();
            }
        }

        $slugSource = !empty(trim((string) ($validated['slug'] ?? '')))
            ? trim((string) $validated['slug'])
            : $validated['title'];

        $page->update([
            'lang_id' => $langId,
            'title' => trim($validated['title']),
            'slug' => Page::generateUniqueSlug($slugSource, $page->id),
            'description' => isset($validated['description']) ? strip_tags(trim($validated['description'])) : null,
            'keywords' => isset($validated['keywords']) ? strip_tags(trim($validated['keywords'])) : null,
            'content' => $sanitizer->sanitizeRichText($validated['content'] ?? null),
            'page_order' => (int) ($validated['page_order'] ?? $page->page_order ?? 1),
            'visibility' => (int) $validated['visibility'],
            'parent_id' => $parentId,
            'location' => $validated['location'],
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        abort_if($page->page_type !== 'page', 404);

        if ($page->children()->exists()) {
            return back()->with('error', 'Cannot delete this page because it has child pages. Reassign or delete child pages first.');
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully.');
    }
}
