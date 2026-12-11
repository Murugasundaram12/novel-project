@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl p-4 md:p-6 2xl:p-10">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">
                Add Category
            </h2>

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
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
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
                            <option value="1" {{ old('lang_id', 1) == 1 ? 'selected' : '' }}>Tamil</option>
                            <option value="2" {{ old('lang_id') == 2 ? 'selected' : '' }}>English</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Category Name<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="name" />
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Serial Stories, Historical Novels"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>
                </div>

                <!-- Row 2: Slug & Category Color -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Slug
                        </label>
                        <x-field-error field="name_slug" />
                        <input type="text" name="name_slug" value="{{ old('name_slug') }}" placeholder="thodar-kathaigal"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 font-mono text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>

                    <div x-data="{ color: '{{ old('color', '#8b5cf6') }}' }">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Category Color<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="color" />
                        <div class="flex items-center gap-3">
                            <input type="color" x-model="color" class="h-11 w-14 rounded-lg border border-gray-300 cursor-pointer p-1 dark:border-gray-700 bg-transparent" />
                            <input type="text" name="color" x-model="color" required placeholder="#8b5cf6"
                                class="h-11 flex-1 rounded-lg border border-gray-300 bg-transparent px-4 font-mono text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-xs text-gray-400">Presets:</span>
                            @foreach (['#8b5cf6', '#10b981', '#f43f5e', '#3b82f6', '#f59e0b', '#ec4899', '#06b6d4'] as $preset)
                                <button type="button" @click="color = '{{ $preset }}'" class="w-5 h-5 rounded-full border border-black/10 transition hover:scale-110" style="background-color: {{ $preset }};" title="{{ $preset }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Row 3: Order, Show on Menu, Show at Homepage -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Sorting Order<span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="category_order" />
                        <input type="number" name="category_order" min="1" value="{{ old('category_order', 1) }}" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Show on Menu<span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-4 h-11">
                            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                                <input type="radio" name="show_on_menu" value="1" {{ old('show_on_menu', '1') == '1' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
                                Yes
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                                <input type="radio" name="show_on_menu" value="0" {{ old('show_on_menu') == '0' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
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
                                <input type="radio" name="show_at_homepage" value="1" {{ old('show_at_homepage', '1') == '1' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
                                Yes
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700 dark:text-gray-300">
                                <input type="radio" name="show_at_homepage" value="0" {{ old('show_at_homepage') == '0' ? 'checked' : '' }} class="text-brand-500 focus:ring-brand-500" />
                                No
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Row 4: Category Block Style (5 Predefined Styles) -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Category Block Style<span class="text-red-500">*</span>
                    </label>
                    @include('pages.categories.partials.block-style-selector', [
                        'selectedBlock' => old('block_type', 'block-1'),
                    ])
                </div>

                <!-- Row 5: Description (Meta) -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description (Meta Tag)
                    </label>
                    <textarea name="description" rows="3" placeholder="Category description for readers and search engines..."
                        class="w-full rounded-lg border border-gray-300 bg-transparent p-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('description') }}</textarea>
                </div>

                <!-- Row 6: Keywords (Meta) -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Keywords (Meta Tag)
                    </label>
                    <input type="text" name="keywords" value="{{ old('keywords') }}" placeholder="tamil novels, love stories, ponniyin selvan"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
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
                        Save Parent Category
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
