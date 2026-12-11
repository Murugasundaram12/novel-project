@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl p-4 md:p-6 2xl:p-10">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">
                Edit Subcategory
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Editing: <strong class="text-gray-900 dark:text-white">{{ $category->name }}</strong> (ID: {{ $category->id }})
            </p>
        </div>

    </div>

    <!-- Error Validation Alert -->
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300">
            <div class="font-semibold mb-1">Please correct the following errors:</div>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-900 p-6 sm:p-8">
        <form action="{{ route('admin.subcategories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="type" value="sub">

            <div class="space-y-6">
                <!-- Row 1: Parent Category Select & Language -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Parent Category<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="parent_id" />
                        <select name="parent_id" id="parent_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            @foreach ($parentCategories as $parent)
                                <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }} ({{ $parent->color }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-brand-600 dark:text-brand-400 mt-1.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            The subcategory will automatically inherit the selected parent category's color.
                        </p>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Language<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="lang_id" />
                        <select name="lang_id" id="lang_id" required onchange="loadParentCategories(this.value)"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="1" {{ old('lang_id', $category->lang_id) == 1 ? 'selected' : '' }}>Tamil</option>
                            <option value="2" {{ old('lang_id', $category->lang_id) == 2 ? 'selected' : '' }}>English</option>
                        </select>
                    </div>
                </div>

                <!-- Row 2: Subcategory Name & Slug -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Subcategory Name<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="name" />
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Slug
                        </label>
                        <x-field-error field="name_slug" />
                        <input type="text" name="name_slug" value="{{ old('name_slug', $category->name_slug) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 font-mono text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>
                </div>



                <!-- Row 4: Description (Meta) -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description (SEO Meta Description)
                    </label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-lg border border-gray-300 bg-transparent p-3 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('description', $category->description) }}</textarea>
                </div>

                <!-- Row 5: Keywords (Meta) -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Keywords (SEO Meta Keywords)
                    </label>
                    <input type="text" name="keywords" value="{{ old('keywords', $category->keywords) }}"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-gray-200 dark:border-gray-800 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.subcategories.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Update Subcategory
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function loadParentCategories(langId, selectedParentId = '') {
        const parentSelect = document.getElementById('parent_id');
        if (!parentSelect) return;

        parentSelect.innerHTML = '<option value="">Loading...</option>';

        fetch('{{ route("admin.categories.get_parent_categories") }}?lang_id=' + encodeURIComponent(langId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            let options = '<option value="">Select a parent category</option>';
            if (Array.isArray(data)) {
                data.forEach(item => {
                    const selected = selectedParentId && String(selectedParentId) === String(item.id) ? 'selected' : '';
                    options += `<option value="${item.id}" ${selected}>${item.name} (${item.color || ''})</option>`;
                });
            }
            parentSelect.innerHTML = options;
        })
        .catch(() => {
            parentSelect.innerHTML = '<option value="">Select a parent category</option>';
        });
    }
</script>
@endsection
