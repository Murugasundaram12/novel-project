@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl p-4 md:p-6 2xl:p-10">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">
                Edit Category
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
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="type" value="parent">

            <div class="space-y-6">
                <!-- Row 1: Language & Category Name -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Language<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="lang_id" />
                        <select name="lang_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="1" {{ old('lang_id', $category->lang_id) == 1 ? 'selected' : '' }}>Tamil</option>
                            <option value="2" {{ old('lang_id', $category->lang_id) == 2 ? 'selected' : '' }}>English</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Category Name<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="name" />
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>
                </div>

                <!-- Row 2: Slug & Category Color -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Slug
                        </label>
                        <x-field-error field="name_slug" />
                        <input type="text" name="name_slug" value="{{ old('name_slug', $category->name_slug) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 font-mono text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>

                    <div x-data="{ color: '{{ old('color', $category->color ?? '#8b5cf6') }}' }">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Category Color<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="color" />
                        <div class="flex items-center gap-3">
                            <input type="color" x-model="color" class="h-11 w-14 rounded-lg border border-gray-300 cursor-pointer p-1 dark:border-gray-700 bg-transparent" />
                            <input type="text" name="color" x-model="color" required
                                class="h-11 flex-1 rounded-lg border border-gray-300 bg-transparent px-4 font-mono text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                        </div>
                        <p class="text-xs text-gray-400 mt-1">
                            Note: Changing parent color will automatically update its subcategories.
                        </p>
                    </div>
                </div>

                <!-- Row 3: Order, Show on Menu, Show at Homepage -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Sorting Order<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="category_order" />
                        <input type="number" name="category_order" min="1" value="{{ old('category_order', $category->category_order) }}" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Show on Menu<span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-4 h-11">
                            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                                <input type="radio" name="show_on_menu" value="1" {{ old('show_on_menu', $category->show_on_menu ? '1' : '0') == '1' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
                                Yes
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                                <input type="radio" name="show_on_menu" value="0" {{ old('show_on_menu', $category->show_on_menu ? '1' : '0') == '0' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
                                No
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Show at Homepage<span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-4 h-11">
                            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                                <input type="radio" name="show_at_homepage" value="1" {{ old('show_at_homepage', $category->show_at_homepage ? '1' : '0') == '1' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
                                Yes
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                                <input type="radio" name="show_at_homepage" value="0" {{ old('show_at_homepage', $category->show_at_homepage ? '1' : '0') == '0' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
                                No
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Row 4: Category Block Style -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Category Block Style<span class="text-red-500">*</span>
                    </label>
                    @include('pages.categories.partials.block-style-selector', [
                        'selectedBlock' => old('block_type', $category->block_type ?? 'block-1'),
                    ])
                </div>

                <!-- Row 5: Description (Meta) -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description (Meta Tag)
                    </label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-lg border border-gray-300 bg-transparent p-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('description', $category->description) }}</textarea>
                </div>

                <!-- Row 6: Keywords (Meta) -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Keywords (Meta Tag)
                    </label>
                    <input type="text" name="keywords" value="{{ old('keywords', $category->keywords) }}"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-gray-200 dark:border-gray-800 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.categories.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Update Category
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
