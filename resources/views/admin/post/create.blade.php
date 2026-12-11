@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-8">
    <!-- Top Bar: Title & Action Button -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white">
                Add {{ ucfirst(str_replace('_', ' ', $format)) }}
            </h2>
        </div>
        <div class="flex items-center gap-2">
            <!-- Green Posts Button matching screenshot -->
            <a href="{{ route('admin.posts.index') }}"
                class="inline-flex items-center gap-2 rounded bg-[#00a65a] hover:bg-[#008d4c] px-4 py-2 text-sm font-semibold text-white shadow transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                Posts
            </a>
        </div>
    </div>

    <!-- Error Validation Alert -->
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 shadow-sm">
            <div class="font-semibold mb-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Please correct the following errors:
            </div>
            <ul class="list-disc list-inside mt-2 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" id="post-create-form">
        @csrf
        <input type="hidden" name="post_type" value="{{ $format }}">

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Main Details & Content -->
            <div class="lg:col-span-9 space-y-6">
                <!-- Post Details Card -->
                <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3 mb-5">
                        Post Details
                    </h3>

                    <div class="space-y-4">
                        <!-- Title -->
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                Title <span class="text-red-500">*</span>
                            </label>
                            <x-field-error field="title" />
                            <input type="text" name="title" value="{{ old('title') }}" required
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Title">
                        </div>

                        <!-- Slug -->
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                Slug <span class="text-xs font-normal text-gray-500 dark:text-gray-400">(If you leave it blank, it will be generated automatically.)</span>
                            </label>
                            <x-field-error field="title_slug" />
                            <input type="text" name="title_slug" value="{{ old('title_slug') }}"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 font-mono focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Slug">
                        </div>

                        <!-- Summary & Description -->
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                Summary & Description (Meta Tag)
                            </label>
                            <textarea name="summary" rows="3"
                                class="w-full rounded border border-gray-300 bg-white p-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Summary & Description (Meta Tag)">{{ old('summary') }}</textarea>
                        </div>

                        <!-- Keywords -->
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                Keywords (Meta Tag)
                            </label>
                            <input type="text" name="keywords" value="{{ old('keywords') }}"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Keywords (Meta Tag)">
                        </div>

                        <!-- Settings Table / Aligned Options with Purple Accent -->
                        <div class="pt-2 pb-2 space-y-3.5 border-t border-b border-gray-100 dark:border-gray-800 my-4 text-sm">
                            <!-- Visibility -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Visibility</span>
                                <div class="sm:col-span-8 flex items-center gap-6">
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="visibility" value="1" {{ old('visibility', '1') == '1' ? 'checked' : '' }}
                                            class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] focus:ring-[#5b52a3]">
                                        <span class="text-gray-700 dark:text-gray-300">Show</span>
                                    </label>
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="visibility" value="0" {{ old('visibility') === '0' ? 'checked' : '' }}
                                            class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] focus:ring-[#5b52a3]">
                                        <span class="text-gray-700 dark:text-gray-300">Hide</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Show Right Column -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Show Right Column</span>
                                <div class="sm:col-span-8 flex items-center gap-6">
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="show_right_column" value="1" {{ old('show_right_column', '1') == '1' ? 'checked' : '' }}
                                            class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] focus:ring-[#5b52a3]">
                                        <span class="text-gray-700 dark:text-gray-300">Yes</span>
                                    </label>
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="show_right_column" value="0" {{ old('show_right_column') === '0' ? 'checked' : '' }}
                                            class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] focus:ring-[#5b52a3]">
                                        <span class="text-gray-700 dark:text-gray-300">No</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Add to Featured -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Add to Featured</span>
                                <div class="sm:col-span-8">
                                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] rounded focus:ring-[#5b52a3] cursor-pointer">
                                </div>
                            </div>

                            <!-- Add to Breaking -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Add to Breaking</span>
                                <div class="sm:col-span-8">
                                    <input type="checkbox" name="is_breaking" value="1" {{ old('is_breaking') ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] rounded focus:ring-[#5b52a3] cursor-pointer">
                                </div>
                            </div>

                            <!-- Add to Slider -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Add to Slider</span>
                                <div class="sm:col-span-8">
                                    <input type="checkbox" name="is_slider" value="1" {{ old('is_slider') ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] rounded focus:ring-[#5b52a3] cursor-pointer">
                                </div>
                            </div>

                            <!-- Add to Recommended -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Add to Recommended</span>
                                <div class="sm:col-span-8">
                                    <input type="checkbox" name="is_recommended" value="1" {{ old('is_recommended') ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] rounded focus:ring-[#5b52a3] cursor-pointer">
                                </div>
                            </div>

                            <!-- Show Only to Registered Users -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Show Only to Registered Users</span>
                                <div class="sm:col-span-8">
                                    <input type="checkbox" name="need_auth" value="1" {{ old('need_auth') ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] rounded focus:ring-[#5b52a3] cursor-pointer">
                                </div>
                            </div>

                            <!-- Show Item Numbers in Post Details Page -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2">
                                <span class="sm:col-span-4 font-semibold text-gray-700 dark:text-gray-300">Show Item Numbers in Post Details Page</span>
                                <div class="sm:col-span-8">
                                    <input type="checkbox" name="show_item_numbers" value="1" {{ old('show_item_numbers', '1') == '1' ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#5b52a3] accent-[#5b52a3] rounded focus:ring-[#5b52a3] cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <!-- Tags -->
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                Tags <span class="text-xs font-normal text-gray-500 dark:text-gray-400">(Type tag and hit enter)</span>
                            </label>
                            <input type="text" name="tags" value="{{ old('tags') }}"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Tags">
                        </div>

                        <!-- Optional URL -->
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                Optional Url
                            </label>
                            <input type="url" name="optional_url" value="{{ old('optional_url') }}"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Optional Url">
                        </div>
                    </div>
                </div>

                @if ($format !== 'gallery' && $format !== 'sorted_list' && $format !== 'trivia_quiz' && $format !== 'personality_quiz')
                <!-- Rich Text Content Editor Card -->
                <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <label class="mb-3 block text-base font-semibold text-gray-800 dark:text-white">
                        Content
                    </label>
                    <div>
                        <textarea name="content" id="post-editor" rows="16"
                            class="w-full rounded border border-gray-300 bg-white p-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            placeholder="Write content here...">{{ old('content') }}</textarea>
                    </div>
                </div>
                @endif

                <!-- FORMAT SPECIFIC SECTIONS -->
                @if ($format === 'gallery' || $format === 'personality_quiz')
                    <!-- Gallery Post Items Card matching reference screenshot -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900" id="gallery-items-section">
                        <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-5">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                                Gallery Post Items
                            </h3>
                        </div>

                        <!-- Items Container -->
                        @php
                            $oldGalleryTitles = old('gallery_titles', ['']);
                            $oldGalleryOrders = old('gallery_orders', [1]);
                            $oldGalleryImgDescs = old('gallery_image_descriptions', []);
                            $oldGalleryDescs = old('gallery_descriptions', []);
                            if (empty($oldGalleryTitles)) {
                                $oldGalleryTitles = [''];
                            }
                        @endphp
                        <div id="gallery-items-container" class="space-y-5">
                            @foreach ($oldGalleryTitles as $gIdx => $gTitle)
                            @php $gNum = $gIdx + 1; @endphp
                            <!-- Gallery Item #{{ $gNum }} -->
                            <div class="gallery-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-item-index="{{ $gNum }}">
                                <!-- Item Header -->
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                                    <button type="button" onclick="toggleGalleryCollapse(this)"
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                                        <span class="item-number-label"># {{ $gNum }}</span>
                                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="flex items-center gap-3">
                                        <input type="number" name="gallery_orders[]" value="{{ $oldGalleryOrders[$gIdx] ?? $gNum }}" min="1"
                                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                                            title="Order">
                                        <button type="button" onclick="removeGalleryItem(this)"
                                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                                            title="Delete Item">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Item Body -->
                                <div class="item-body p-4 md:p-5 space-y-4">
                                    <!-- Title -->
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            Title
                                        </label>
                                        <input type="text" name="gallery_titles[]" value="{{ $gTitle }}"
                                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                            placeholder="Title">
                                    </div>

                                    <!-- 2-Column: Left (Image) & Right (Content) with robust flex alignment -->
                                    <div class="gallery-item-columns" style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                                        <!-- Left Column: Image Selection & Description -->
                                        <div class="gallery-image-col" style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                                Image
                                            </label>
                                            
                                            <!-- Image Box -->
                                            <div class="relative w-full rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <button type="button" onclick="triggerGalleryFileInput(this)"
                                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                        Select Image
                                                    </button>
                                                </div>

                                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                    <img src="" alt="Gallery preview" class="w-full h-full object-cover">
                                                    <button type="button" onclick="clearGalleryImage(this)"
                                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                        title="Remove Image">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <input type="hidden" name="gallery_image_urls[]" class="gallery-url-input" value="">
                                                <input type="file" name="gallery_images[]" accept="image/*" class="gallery-file-input hidden" onchange="previewGalleryFile(this)">
                                            </div>

                                            <!-- Image Description -->
                                            <div class="mt-3">
                                                <input type="text" name="gallery_image_descriptions[]" value="{{ $oldGalleryImgDescs[$gIdx] ?? '' }}"
                                                    class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                    placeholder="Image Description" style="width: 100%;">
                                            </div>
                                        </div>

                                        <!-- Right Column: Content with + Add Image button and TinyMCE -->
                                        <div class="gallery-content-col" style="flex: 1 1 0%; min-width: 0; width: 100%;">
                                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                    Content
                                                </label>
                                                <button type="button" onclick="triggerEditorAddImage(this)"
                                                    style="background-color: #00a65a; color: #ffffff;"
                                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Add Image
                                                </button>
                                            </div>

                                            <div style="width: 100%;">
                                                <textarea id="gallery_item_editor_{{ $gNum }}" name="gallery_descriptions[]" class="gallery-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="8" style="width: 100%;">{{ $oldGalleryDescs[$gIdx] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Centered + Add New Item Button matching reference screenshot -->
                        <div class="mt-6 flex justify-center">
                            <button type="button" onclick="addGalleryItem()"
                                class="inline-flex items-center gap-2 rounded bg-[#00a65a] hover:bg-[#008d4c] px-6 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add New Item
                            </button>
                        </div>
                    </div>

                @elseif ($format === 'sorted_list')
                    <!-- Sorted List Items Card matching reference screenshot -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900" id="sorted-list-items-section">
                        <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-5">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                                Sorted List Items
                            </h3>
                        </div>

                        <!-- Items Container -->
                        <div id="sorted-list-items-container" class="space-y-5">
                        @php
                            $oldListTitles = old('list_titles', ['']);
                            $oldListOrders = old('list_orders', [1]);
                            $oldListImgDescs = old('list_image_descriptions', []);
                            $oldListContents = old('list_contents', []);
                            if (empty($oldListTitles)) {
                                $oldListTitles = [''];
                            }
                        @endphp
                        @foreach ($oldListTitles as $lIdx => $lTitle)
                            @php $lNum = $lIdx + 1; @endphp
                            <!-- Sorted List Item #{{ $lNum }} -->
                            <div class="sorted-list-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-item-index="{{ $lNum }}">
                                <!-- Item Header -->
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                                    <button type="button" onclick="toggleSortedListCollapse(this)"
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                                        <span class="item-number-label"># {{ $lNum }}</span>
                                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="flex items-center gap-3">
                                        <input type="number" name="list_orders[]" value="{{ $oldListOrders[$lIdx] ?? $lNum }}" min="1"
                                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                                            title="Order">
                                        <button type="button" onclick="removeSortedListItem(this)"
                                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                                            title="Delete Item">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Item Body -->
                                <div class="item-body p-4 md:p-5 space-y-4">
                                    <!-- Title -->
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            Title
                                        </label>
                                        <input type="text" name="list_titles[]" value="{{ $lTitle }}"
                                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                            placeholder="Title">
                                    </div>

                                    <!-- 2-Column: Left (Image) & Right (Content) with robust flex alignment -->
                                    <div class="sorted-list-item-columns" style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                                        <!-- Left Column: Image Selection & Description -->
                                        <div class="sorted-list-image-col" style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                                Image
                                            </label>
                                            
                                            <!-- Image Box -->
                                            <div class="relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <button type="button" onclick="triggerSortedListFileInput(this)"
                                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                        Select Image
                                                    </button>
                                                </div>

                                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                    <img src="" alt="List preview" class="w-full h-full object-cover">
                                                    <button type="button" onclick="clearSortedListImage(this)"
                                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                        title="Remove Image">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <input type="hidden" name="list_image_urls[]" class="list-url-input" value="">
                                                <input type="file" name="list_images[]" accept="image/*" class="list-file-input hidden" onchange="previewSortedListFile(this)">
                                            </div>

                                            <!-- Image Description -->
                                            <div class="mt-3">
                                                <input type="text" name="list_image_descriptions[]" value="{{ $oldListImgDescs[$lIdx] ?? '' }}"
                                                    class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                    placeholder="Image Description" style="width: 100%;">
                                            </div>
                                        </div>

                                        <!-- Right Column: Content with + Add Image button and TinyMCE -->
                                        <div class="sorted-list-content-col" style="flex: 1 1 0%; min-width: 0; width: 100%;">
                                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                    Content
                                                </label>
                                                <button type="button" onclick="triggerEditorAddImage(this)"
                                                    style="background-color: #00a65a; color: #ffffff;"
                                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Add Image
                                                </button>
                                            </div>

                                            <div style="width: 100%;">
                                                <textarea id="sorted_list_item_editor_{{ $lNum }}" name="list_contents[]" class="sorted-list-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="8" style="width: 100%;">{{ $oldListContents[$lIdx] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        </div>

                        <!-- Centered + Add New Item Button matching reference screenshot -->
                        <div class="mt-6 flex justify-center">
                            <button type="button" onclick="addSortedListItem()"
                                class="inline-flex items-center gap-2 rounded bg-[#00a65a] hover:bg-[#008d4c] px-6 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add New Item
                            </button>
                        </div>
                    </div>

                @elseif ($format === 'video')
                    <!-- Video Settings -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white mb-2 border-b border-gray-100 dark:border-gray-800 pb-3">
                            Video Settings
                        </h3>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Video URL (YouTube / Vimeo)</label>
                            <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Video Embed Code (iframe)</label>
                            <textarea name="video_embed_code" rows="3" placeholder="<iframe src=...>" class="w-full rounded border border-gray-300 bg-white p-3 text-sm font-mono dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ old('video_embed_code') }}</textarea>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Or Upload Video File (MP4, WebM)</label>
                            <input type="file" name="video_file" accept="video/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#5b52a3]/10 file:text-[#5b52a3]">
                        </div>
                    </div>

                @elseif ($format === 'audio')
                    <!-- Audio Settings -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white mb-2 border-b border-gray-100 dark:border-gray-800 pb-3">
                            Audio Settings
                        </h3>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">Upload Audio File (MP3, WAV, M4A)</label>
                            <input type="file" name="audio_file" accept="audio/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#5b52a3]/10 file:text-[#5b52a3]">
                        </div>
                    </div>

                @elseif ($format === 'personality_quiz')
                    <!-- PERSONALITY QUIZ: RESULTS FIRST, THEN QUESTIONS (Matching reference images 2, 3, 4) -->

                    <!-- 1. RESULTS SECTION (FIRST) -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900" id="quiz-results-section">
                        <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-5">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                                Results
                            </h3>
                        </div>

                        <!-- Results Container -->
                        <div id="quiz-results-container" class="space-y-5">
                            <!-- Result #1 -->
                            <div class="quiz-result-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-result-index="1">
                                <!-- Result Header Bar -->
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                                    <button type="button" onclick="toggleQuizCollapse(this)"
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                                        <span class="result-number-label"># 1</span>
                                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="flex items-center gap-3">
                                        <input type="number" name="quiz_result_orders[]" value="1" min="1"
                                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                                            title="Order">
                                        <button type="button" onclick="removeQuizResult(this)"
                                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                                            title="Delete Result">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Result Body -->
                                <div class="item-body p-4 md:p-5 space-y-4">
                                    <!-- Result Title -->
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            Result
                                        </label>
                                        <input type="text" name="quiz_result_titles[]" placeholder="Result" oninput="updatePersonalityResultDropdowns()"
                                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    </div>

                                    <!-- 2-Column: Left (Image) & Right (Description) -->
                                    <div style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                                        <!-- Left Column: Image -->
                                        <div style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                                Image
                                            </label>
                                            <div class="quiz-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <button type="button" onclick="triggerQuizImageBox(this)"
                                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                        Select Image
                                                    </button>
                                                </div>
                                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                    <img src="" alt="Result preview" class="w-full h-full object-cover">
                                                    <button type="button" onclick="clearQuizImageBox(this)"
                                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                        title="Remove Image">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="quiz_result_image_urls[]" class="image-url-input" value="">
                                                <input type="file" name="quiz_result_images[]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                            </div>
                                        </div>

                                        <!-- Right Column: Description with TinyMCE -->
                                        <div style="flex: 1 1 0%; min-width: 0; width: 100%;">
                                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                    Description
                                                </label>
                                                <button type="button" onclick="triggerEditorAddImage(this)"
                                                    style="background-color: #00a65a; color: #ffffff;"
                                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Add Image
                                                </button>
                                            </div>
                                            <div style="width: 100%;">
                                                <textarea id="quiz_result_desc_editor_1" name="quiz_result_descriptions[]" class="quiz-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="6" style="width: 100%;"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- In Personality Quiz, NO Range of Correct Answers (Min/Max)! -->
                                </div>
                            </div>
                        </div>

                        <!-- Centered + Add Result Button -->
                        <div class="mt-6 flex justify-center">
                            <button type="button" onclick="addQuizResult()"
                                class="inline-flex items-center gap-2 rounded bg-[#00a65a] hover:bg-[#008d4c] px-6 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Result
                            </button>
                        </div>
                    </div>

                    <!-- 2. QUESTIONS SECTION (SECOND) -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 mt-6" id="quiz-questions-section">
                        <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-5">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                                Questions
                            </h3>
                        </div>

                        <!-- Questions Container -->
                        <div id="quiz-questions-container" class="space-y-6">
                            <!-- Question #1 -->
                            <div class="quiz-question-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-question-index="1">
                                <!-- Question Header Bar -->
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                                    <button type="button" onclick="toggleQuizCollapse(this)"
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                                        <span class="question-number-label"># 1</span>
                                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="flex items-center gap-3">
                                        <input type="number" name="quiz_question_orders[]" value="1" min="1"
                                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                                            title="Order">
                                        <button type="button" onclick="removeQuizQuestion(this)"
                                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                                            title="Delete Question">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Question Body -->
                                <div class="item-body p-4 md:p-5 space-y-5">
                                    <!-- Question Title -->
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            Question
                                        </label>
                                        <input type="text" name="quiz_questions[]" placeholder="Question"
                                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    </div>

                                    <!-- 2-Column: Left (Image) & Right (Description) -->
                                    <div class="quiz-columns" style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                                        <!-- Left Column: Image -->
                                        <div style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                                Image
                                            </label>
                                            <div class="quiz-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <button type="button" onclick="triggerQuizImageBox(this)"
                                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                        Select Image
                                                    </button>
                                                </div>
                                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                    <img src="" alt="Question preview" class="w-full h-full object-cover">
                                                    <button type="button" onclick="clearQuizImageBox(this)"
                                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                        title="Remove Image">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="quiz_question_image_urls[]" class="image-url-input" value="">
                                                <input type="file" name="quiz_question_images[]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                            </div>
                                        </div>

                                        <!-- Right Column: Description with TinyMCE -->
                                        <div style="flex: 1 1 0%; min-width: 0; width: 100%;">
                                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                    Description
                                                </label>
                                                <button type="button" onclick="triggerEditorAddImage(this)"
                                                    style="background-color: #00a65a; color: #ffffff;"
                                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Add Image
                                                </button>
                                            </div>
                                            <div style="width: 100%;">
                                                <textarea id="quiz_q_desc_editor_1" name="quiz_question_descriptions[]" class="quiz-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="6" style="width: 100%;"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Answers Section -->
                                    <div class="answers-wrapper pt-4 border-t border-gray-100 dark:border-gray-700/60">
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                Answers
                                            </label>
                                        </div>

                                        <!-- Answer Format Toggle (Matching reference images) -->
                                        <div class="flex flex-col items-center justify-center my-3 pb-2">
                                            <span class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">Answer Format</span>
                                            <div class="inline-flex rounded border border-gray-300 dark:border-gray-600 p-0.5 bg-gray-100 dark:bg-gray-800 gap-1 answer-format-group">
                                                <button type="button" onclick="setQuestionAnswerFormat(this, 'small_boxes')"
                                                    class="format-btn format-small_boxes px-3 py-1.5 rounded text-xs flex items-center justify-center transition border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-xs cursor-pointer"
                                                    title="Small Images Grid (3 Columns)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <rect x="3" y="3" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="10" y="3" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="17" y="3" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="3" y="11" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="10" y="11" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="17" y="11" width="4" height="4" rx="0.5"></rect>
                                                    </svg>
                                                </button>
                                                <button type="button" onclick="setQuestionAnswerFormat(this, 'large_boxes')"
                                                    class="format-btn format-large_boxes px-3 py-1.5 rounded text-xs flex items-center justify-center transition text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer"
                                                    title="Large Images Grid (2 Columns)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                                    </svg>
                                                </button>
                                                <button type="button" onclick="setQuestionAnswerFormat(this, 'text')"
                                                    class="format-btn format-text px-3 py-1.5 rounded text-xs flex items-center justify-center transition text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer"
                                                    title="Text Only (List)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <input type="hidden" name="quiz_question_formats[]" class="question-format-input" value="small_boxes">
                                        </div>

                                        <!-- Dynamic Answers Grid (Question 1) -->
                                        <div class="quiz-answers-grid grid grid-cols-2 md:grid-cols-3 gap-3.5" data-question-index="0">
                                            <!-- Answer 1 -->
                                            <div class="quiz-answer-card relative rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 shadow-xs space-y-3" data-answer-index="0">
                                                <button type="button" onclick="removeQuizAnswer(this)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition cursor-pointer p-0.5"
                                                    title="Delete Answer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                                <!-- Image Box -->
                                                <div class="answer-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-2 text-center" style="height: 140px;">
                                                    <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <button type="button" onclick="triggerQuizImageBox(this)"
                                                            class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                            Select Image
                                                        </button>
                                                    </div>
                                                    <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                        <img src="" alt="Answer preview" class="w-full h-full object-cover">
                                                        <button type="button" onclick="clearQuizImageBox(this)"
                                                            class="absolute top-1 right-1 flex items-center justify-center w-5 h-5 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                            title="Remove Image">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>
                                                    <input type="hidden" name="quiz_answer_image_urls[0][]" class="image-url-input" value="">
                                                    <input type="file" name="quiz_answer_images[0][]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                                </div>
                                                <!-- Answer Text -->
                                                <div>
                                                    <input type="text" name="quiz_answers[0][]" placeholder="Answer Text"
                                                        class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                                </div>
                                                <!-- Personality: Select a Result Dropdown (Matching Reference Images 3 & 4) -->
                                                <div class="pt-1 border-t border-gray-100 dark:border-gray-700/60">
                                                    <select name="quiz_answer_results[0][]" class="quiz-answer-result-select h-9 w-full rounded border border-gray-300 bg-white px-2.5 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white cursor-pointer">
                                                        <option value="">Select a result</option>
                                                        <option value="0"># 1 - Result</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Answer 2 -->
                                            <div class="quiz-answer-card relative rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 shadow-xs space-y-3" data-answer-index="1">
                                                <button type="button" onclick="removeQuizAnswer(this)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition cursor-pointer p-0.5"
                                                    title="Delete Answer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                                <!-- Image Box -->
                                                <div class="answer-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-2 text-center" style="height: 140px;">
                                                    <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <button type="button" onclick="triggerQuizImageBox(this)"
                                                            class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                            Select Image
                                                        </button>
                                                    </div>
                                                    <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                        <img src="" alt="Answer preview" class="w-full h-full object-cover">
                                                        <button type="button" onclick="clearQuizImageBox(this)"
                                                            class="absolute top-1 right-1 flex items-center justify-center w-5 h-5 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                            title="Remove Image">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>
                                                    <input type="hidden" name="quiz_answer_image_urls[0][]" class="image-url-input" value="">
                                                    <input type="file" name="quiz_answer_images[0][]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                                </div>
                                                <!-- Answer Text -->
                                                <div>
                                                    <input type="text" name="quiz_answers[0][]" placeholder="Answer Text"
                                                        class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                                </div>
                                                <!-- Personality: Select a Result Dropdown (Matching Reference Images 3 & 4) -->
                                                <div class="pt-1 border-t border-gray-100 dark:border-gray-700/60">
                                                    <select name="quiz_answer_results[0][]" class="quiz-answer-result-select h-9 w-full rounded border border-gray-300 bg-white px-2.5 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white cursor-pointer">
                                                        <option value="">Select a result</option>
                                                        <option value="0"># 1 - Result</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- + Add Answer Button (Left-aligned, matching screenshot 4) -->
                                        <div class="mt-4 flex justify-start">
                                            <button type="button" onclick="addQuizAnswer(this)"
                                                class="inline-flex items-center gap-1.5 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-750 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-xs transition cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                Add Answer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Centered + Add Question Button -->
                        <div class="mt-6 flex justify-center">
                            <button type="button" onclick="addQuizQuestion()"
                                class="inline-flex items-center gap-2 rounded bg-[#00a65a] hover:bg-[#008d4c] px-6 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Question
                            </button>
                        </div>
                    </div>

                @elseif ($format === 'trivia_quiz')
                    <!-- TRIVIA QUIZ: QUESTIONS FIRST, THEN RESULTS (Matching reference screenshots) -->

                    <!-- 1. QUESTIONS SECTION (FIRST) -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900" id="quiz-questions-section">
                        <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-5">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                                Questions
                            </h3>
                        </div>

                        <!-- Questions Container -->
                        <div id="quiz-questions-container" class="space-y-6">
                            <!-- Question #1 -->
                            <div class="quiz-question-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-question-index="1">
                                <!-- Header Bar -->
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                                    <button type="button" onclick="toggleQuizCollapse(this)"
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                                        <span class="question-number-label"># 1</span>
                                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="flex items-center gap-3">
                                        <input type="number" name="quiz_question_orders[]" value="1" min="1"
                                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                                            title="Order">
                                        <button type="button" onclick="removeQuizQuestion(this)"
                                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                                            title="Delete Question">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="item-body p-4 md:p-5 space-y-5">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            Question
                                        </label>
                                        <input type="text" name="quiz_questions[]" placeholder="Question"
                                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    </div>

                                    <div class="quiz-columns" style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                                        <div style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                                Image
                                            </label>
                                            <div class="quiz-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <button type="button" onclick="triggerQuizImageBox(this)"
                                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                        Select Image
                                                    </button>
                                                </div>
                                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                    <img src="" alt="Question preview" class="w-full h-full object-cover">
                                                    <button type="button" onclick="clearQuizImageBox(this)"
                                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                        title="Remove Image">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="quiz_question_image_urls[]" class="image-url-input" value="">
                                                <input type="file" name="quiz_question_images[]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                            </div>
                                        </div>

                                        <div style="flex: 1 1 0%; min-width: 0; width: 100%;">
                                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                    Description
                                                </label>
                                                <button type="button" onclick="triggerEditorAddImage(this)"
                                                    style="background-color: #00a65a; color: #ffffff;"
                                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Add Image
                                                </button>
                                            </div>
                                            <div style="width: 100%;">
                                                <textarea id="quiz_q_desc_editor_1" name="quiz_question_descriptions[]" class="quiz-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="6" style="width: 100%;"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="answers-wrapper pt-4 border-t border-gray-100 dark:border-gray-700/60">
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                Answers
                                            </label>
                                        </div>

                                        <div class="flex flex-col items-center justify-center my-3 pb-2">
                                            <span class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">Answer Format</span>
                                            <div class="inline-flex rounded border border-gray-300 dark:border-gray-600 p-0.5 bg-gray-100 dark:bg-gray-800 gap-1 answer-format-group">
                                                <button type="button" onclick="setQuestionAnswerFormat(this, 'small_boxes')"
                                                    class="format-btn format-small_boxes px-3 py-1.5 rounded text-xs flex items-center justify-center transition border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-xs cursor-pointer"
                                                    title="Small Images Grid (3 Columns)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <rect x="3" y="3" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="10" y="3" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="17" y="3" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="3" y="11" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="10" y="11" width="4" height="4" rx="0.5"></rect>
                                                        <rect x="17" y="11" width="4" height="4" rx="0.5"></rect>
                                                    </svg>
                                                </button>
                                                <button type="button" onclick="setQuestionAnswerFormat(this, 'large_boxes')"
                                                    class="format-btn format-large_boxes px-3 py-1.5 rounded text-xs flex items-center justify-center transition text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer"
                                                    title="Large Images Grid (2 Columns)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                                    </svg>
                                                </button>
                                                <button type="button" onclick="setQuestionAnswerFormat(this, 'text')"
                                                    class="format-btn format-text px-3 py-1.5 rounded text-xs flex items-center justify-center transition text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer"
                                                    title="Text Only (List)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <input type="hidden" name="quiz_question_formats[]" class="question-format-input" value="small_boxes">
                                        </div>

                                        <div class="quiz-answers-grid grid grid-cols-2 md:grid-cols-3 gap-3.5" data-question-index="0">
                                            <div class="quiz-answer-card relative rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 shadow-xs space-y-3" data-answer-index="0">
                                                <button type="button" onclick="removeQuizAnswer(this)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition cursor-pointer p-0.5"
                                                    title="Delete Answer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                                <div class="answer-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-2 text-center" style="height: 140px;">
                                                    <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <button type="button" onclick="triggerQuizImageBox(this)"
                                                            class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                            Select Image
                                                        </button>
                                                    </div>
                                                    <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                        <img src="" alt="Answer preview" class="w-full h-full object-cover">
                                                        <button type="button" onclick="clearQuizImageBox(this)"
                                                            class="absolute top-1 right-1 flex items-center justify-center w-5 h-5 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                            title="Remove Image">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>
                                                    <input type="hidden" name="quiz_answer_image_urls[0][]" class="image-url-input" value="">
                                                    <input type="file" name="quiz_answer_images[0][]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                                </div>
                                                <div>
                                                    <input type="text" name="quiz_answers[0][]" placeholder="Answer Text"
                                                        class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                                </div>
                                                <div class="flex items-center gap-2 pt-1 border-t border-gray-100 dark:border-gray-700/60">
                                                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                                                        <input type="radio" name="quiz_correct_answers[0]" value="0" checked
                                                            class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 accent-emerald-600 cursor-pointer">
                                                        Correct
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="quiz-answer-card relative rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 shadow-xs space-y-3" data-answer-index="1">
                                                <button type="button" onclick="removeQuizAnswer(this)"
                                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition cursor-pointer p-0.5"
                                                    title="Delete Answer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                                <div class="answer-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-2 text-center" style="height: 140px;">
                                                    <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <button type="button" onclick="triggerQuizImageBox(this)"
                                                            class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                            Select Image
                                                        </button>
                                                    </div>
                                                    <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                        <img src="" alt="Answer preview" class="w-full h-full object-cover">
                                                        <button type="button" onclick="clearQuizImageBox(this)"
                                                            class="absolute top-1 right-1 flex items-center justify-center w-5 h-5 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                            title="Remove Image">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>
                                                    <input type="hidden" name="quiz_answer_image_urls[0][]" class="image-url-input" value="">
                                                    <input type="file" name="quiz_answer_images[0][]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                                </div>
                                                <div>
                                                    <input type="text" name="quiz_answers[0][]" placeholder="Answer Text"
                                                        class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                                </div>
                                                <div class="flex items-center gap-2 pt-1 border-t border-gray-100 dark:border-gray-700/60">
                                                    <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                                                        <input type="radio" name="quiz_correct_answers[0]" value="1"
                                                            class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 accent-emerald-600 cursor-pointer">
                                                        Correct
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4 flex justify-start">
                                            <button type="button" onclick="addQuizAnswer(this)"
                                                class="inline-flex items-center gap-1.5 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-750 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 shadow-xs transition cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                Add Answer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-center">
                            <button type="button" onclick="addQuizQuestion()"
                                class="inline-flex items-center gap-2 rounded bg-[#00a65a] hover:bg-[#008d4c] px-6 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Question
                            </button>
                        </div>
                    </div>

                    <!-- 2. RESULTS SECTION (SECOND) -->
                    <div class="rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 mt-6" id="quiz-results-section">
                        <div class="border-b border-gray-100 dark:border-gray-800 pb-3 mb-5">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                                Results
                            </h3>
                        </div>

                        <div id="quiz-results-container" class="space-y-5">
                            <div class="quiz-result-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-result-index="1">
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                                    <button type="button" onclick="toggleQuizCollapse(this)"
                                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                                        <span class="result-number-label"># 1</span>
                                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div class="flex items-center gap-3">
                                        <input type="number" name="quiz_result_orders[]" value="1" min="1"
                                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                                            title="Order">
                                        <button type="button" onclick="removeQuizResult(this)"
                                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                                            title="Delete Result">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="item-body p-4 md:p-5 space-y-4">
                                    <div>
                                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            Result
                                        </label>
                                        <input type="text" name="quiz_result_titles[]" placeholder="Result"
                                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    </div>

                                    <div style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                                        <div style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                                Image
                                            </label>
                                            <div class="quiz-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <button type="button" onclick="triggerQuizImageBox(this)"
                                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                                        Select Image
                                                    </button>
                                                </div>
                                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                                    <img src="" alt="Result preview" class="w-full h-full object-cover">
                                                    <button type="button" onclick="clearQuizImageBox(this)"
                                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                                        title="Remove Image">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="quiz_result_image_urls[]" class="image-url-input" value="">
                                                <input type="file" name="quiz_result_images[]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                            </div>
                                        </div>

                                        <div style="flex: 1 1 0%; min-width: 0; width: 100%;">
                                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                    Description
                                                </label>
                                                <button type="button" onclick="triggerEditorAddImage(this)"
                                                    style="background-color: #00a65a; color: #ffffff;"
                                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Add Image
                                                </button>
                                            </div>
                                            <div style="width: 100%;">
                                                <textarea id="quiz_result_desc_editor_1" name="quiz_result_descriptions[]" class="quiz-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="6" style="width: 100%;"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
                                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                            Number of Correct Answers (The range of correct answers to show this result)
                                        </label>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <input type="number" name="quiz_result_min[]" placeholder="Min" min="0" value="0"
                                                    class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                            </div>
                                            <div>
                                                <input type="number" name="quiz_result_max[]" placeholder="Max" min="0" value="0"
                                                    class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-center">
                            <button type="button" onclick="addQuizResult()"
                                class="inline-flex items-center gap-2 rounded bg-[#00a65a] hover:bg-[#008d4c] px-6 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Result
                            </button>
                        </div>
                    </div>

                @endif
            </div>

            <!-- Sidebar: Images, Files, Category, Publish -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Card 1: Image (Main Post Image) -->
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900" x-data="mainImageHandler()">
                    <div class="mb-4">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Image</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Main post image</p>
                    </div>

                    <!-- Image Preview Container with Red 'x' Delete Button -->
                    <div class="mb-4">
                        <div class="relative w-full h-44 rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 flex items-center justify-center overflow-hidden">
                            <template x-if="previewUrl">
                                <div class="relative w-full h-full">
                                    <img :src="previewUrl" x-on:load="imageLoadError = false" x-on:error="imageLoadError = true; previewUrl = null" class="w-full h-full object-cover rounded" alt="Main preview">
                                    <!-- Red 'x' remove button matching screenshot -->
                                    <button type="button" @click="clearImage()"
                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                        title="Remove Image">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </template>
                            <template x-if="!previewUrl">
                                <div class="text-center p-4 flex flex-col items-center justify-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <button type="button" @click="document.getElementById('main_image_input').click()"
                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 py-1.5 px-3 text-xs font-medium shadow-xs transition cursor-pointer">
                                        Select Image
                                    </button>
                                </div>
                            </template>
                        </div>
                        <input type="file" id="main_image_input" name="main_image" accept="image/*" class="hidden" @change="onFileChange($event)">
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">or Add Image Url</label>
                            <input type="url" name="image_url" x-model="imageUrlInput" @input="onUrlInput()" @blur="onUrlBlur()"
                                placeholder="Add Image Url"
                                class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            <p x-show="imageLoadError" x-cloak class="mt-1 text-[11px] text-red-500">Invalid or unreachable image URL.</p>
                        </div>

                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Image Description</label>
                            <input type="text" name="image_description" placeholder="Image Description"
                                class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                </div>

                @if ($format !== 'gallery')
                <!-- Card 2: Additional Images -->
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900" x-data="additionalImagesHandler()">
                    <div class="mb-3">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Additional Images</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">More main images (slider will be active)</p>
                    </div>

                    <input type="file" id="additional_images_input" name="additional_images[]" multiple accept="image/*" class="hidden" @change="onFilesChange($event)">
                    <button type="button" @click="document.getElementById('additional_images_input').click()"
                        class="w-full rounded bg-[#5b52a3] hover:bg-[#4b438b] text-white py-2 px-4 text-xs font-semibold shadow-sm transition flex items-center justify-center gap-2 cursor-pointer">
                        Select Image
                    </button>

                    <!-- Previews of selected additional images -->
                    <div class="mt-3 grid grid-cols-3 gap-2" x-show="previews.length > 0">
                        <template x-for="(p, i) in previews" :key="i">
                            <div class="relative h-16 rounded border border-gray-200 overflow-hidden bg-gray-50">
                                <img :src="p" class="w-full h-full object-cover">
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Card 3: Files -->
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900" x-data="filesHandler()">
                    <div class="mb-3">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Files</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Downloadable additional files (.pdf, .docx, .zip etc..)</p>
                    </div>

                    <input type="file" id="post_files_input" name="post_files[]" multiple class="hidden" @change="onFilesChange($event)">
                    <button type="button" @click="document.getElementById('post_files_input').click()"
                        class="w-full rounded bg-[#5b52a3] hover:bg-[#4b438b] text-white py-2 px-4 text-xs font-semibold shadow-sm transition flex items-center justify-center gap-2 cursor-pointer">
                        Select File
                    </button>

                    <!-- Selected files list -->
                    <div class="mt-3 space-y-1.5" x-show="files.length > 0">
                        <template x-for="(f, i) in files" :key="i">
                            <div class="flex items-center justify-between text-xs p-1.5 rounded bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                                <span class="truncate font-mono" x-text="f.name"></span>
                                <span class="text-gray-400 shrink-0 ml-2" x-text="f.size"></span>
                            </div>
                        </template>
                    </div>
                </div>
                @endif

                <!-- Card 4: Category -->
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-2">
                        Category
                    </h4>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Language</label>
                        <x-field-error field="lang_id" />
                        <select name="lang_id" class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none">
                            <option value="1">Tamil</option>
                            <option value="2">English</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Category <span class="text-red-500">*</span></label>
                        <x-field-error field="category_id" />
                        <select name="category_id" id="category_id" required onchange="loadSubcategories(this.value)"
                            class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none">
                            <option value="">Select Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Subcategory</label>
                        <x-field-error field="subcategory_id" />
                        <select name="subcategory_id" id="subcategory_id"
                            class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none">
                            <option value="">Select Subcategory</option>
                        </select>
                    </div>
                </div>

                <!-- Post Owner Box (Admin & Moderator) -->
                @include('admin.post._post_owner_box')

                <!-- Card 5: Publish -->
                <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-4">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-2">
                        Publish
                    </h4>

                    <!-- Date Published -->
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">Date Published</label>
                        <input type="datetime-local" name="date_published" value="{{ now()->format('Y-m-d\TH:i') }}"
                            class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none">
                    </div>

                    <!-- Scheduled Post -->
                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                            <input type="checkbox" name="scheduled_post" value="1" class="accent-[#5b52a3] rounded">
                            <span>Scheduled Post</span>
                        </label>
                    </div>

                    <!-- Actions -->
                    @if ($format === 'gallery' || $format === 'personality_quiz')
                        <div class="flex items-center gap-2 pt-2" style="display: flex; gap: 8px; width: 100%;">
                            <button type="submit" name="status" value="0"
                                style="background-color: #f39c12; color: #ffffff; flex: 1; padding: 9px 16px; border-radius: 4px; font-weight: 600; font-size: 13px; text-align: center; border: none; cursor: pointer;"
                                class="hover:opacity-95 shadow-sm transition">
                                Save as Draft
                            </button>
                            <button type="submit" name="status" value="1"
                                style="background-color: #0073b7; color: #ffffff; flex: 1; padding: 9px 16px; border-radius: 4px; font-weight: 600; font-size: 13px; text-align: center; border: none; cursor: pointer;"
                                class="hover:opacity-95 shadow-sm transition">
                                Submit
                            </button>
                        </div>
                    @else
                        <div class="flex flex-col gap-2 pt-2">
                            <button type="submit" name="status" value="1"
                                class="w-full rounded bg-[#00a65a] hover:bg-[#008d4c] px-4 py-2.5 text-sm font-semibold text-white shadow transition cursor-pointer">
                                Publish Post
                            </button>
                            <button type="submit" name="status" value="0"
                                class="w-full rounded border border-gray-300 bg-gray-50 hover:bg-gray-100 px-4 py-2 text-xs font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition cursor-pointer">
                                Save as Draft
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>

<!-- TinyMCE CDN & Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof tinymce !== 'undefined') {
            @if ($format === 'gallery' || $format === 'personality_quiz')
                initGalleryTinyMCE('#gallery_item_editor_1');
            @elseif ($format === 'sorted_list')
                initGalleryTinyMCE('#sorted_list_item_editor_1');
            @elseif ($format === 'trivia_quiz' || $format === 'personality_quiz')
                initGalleryTinyMCE('#quiz_q_desc_editor_1');
                initGalleryTinyMCE('#quiz_result_desc_editor_1');
            @else
                tinymce.init({
                    selector: '#post-editor',
                    height: 480,
                    menubar: true,
                    plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount',
                    toolbar: 'undo redo | blocks | bold italic underline forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | link image media | table code preview fullscreen',
                    toolbar_sticky: false,
                    toolbar_mode: 'wrap',
                    paste_as_text: false,
                    paste_data_images: false,
                    paste_webkit_styles: 'none',
                    paste_merge_formats: true,
                    convert_urls: false,
                    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.6; }',
                    branding: false
                });
            @endif
        }

        document.getElementById('post-create-form')?.addEventListener('submit', function() {
            if (typeof tinymce !== 'undefined') {
                tinymce.triggerSave();
            }
        });
    });

    let galleryItemCount = 1;

    function initGalleryTinyMCE(selector) {
        if (typeof tinymce === 'undefined') return;
        tinymce.init({
            selector: selector,
            height: 320,
            width: '100%',
            menubar: false,
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
            toolbar: 'fullscreen code preview | undo redo | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist | forecolor backcolor removeformat | image media link unlink',
            toolbar_sticky: false,
            toolbar_mode: 'wrap',
            paste_as_text: false,
            paste_data_images: false,
            paste_webkit_styles: 'none',
            paste_merge_formats: true,
            convert_urls: false,
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.6; }',
            branding: false,
            promotion: false
        });
    }

    function addGalleryItem() {
        galleryItemCount++;
        const container = document.getElementById('gallery-items-container');
        const newIdx = galleryItemCount;

        const itemHtml = `
            <div class="gallery-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-item-index="${newIdx}">
                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="toggleGalleryCollapse(this)"
                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                        <span class="item-number-label"># ${newIdx}</span>
                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="flex items-center gap-3">
                        <input type="number" name="gallery_orders[]" value="${newIdx}" min="1"
                            style="width: 55px; height: 30px; text-align: center; font-size: 12px; padding: 2px 4px; border: 1px solid #d1d5db; border-radius: 4px;"
                            class="bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                            title="Order">
                        <button type="button" onclick="removeGalleryItem(this)"
                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                            title="Delete Item">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="item-body p-4 md:p-5 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Title
                        </label>
                        <input type="text" name="gallery_titles[]"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            placeholder="Title" style="width: 100%;">
                    </div>

                    <div class="gallery-item-columns" style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                        <div class="gallery-image-col" style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Image
                            </label>
                            
                            <div class="relative w-full rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <button type="button" onclick="triggerGalleryFileInput(this)"
                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                        Select Image
                                    </button>
                                </div>

                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                    <img src="" alt="Gallery preview" class="w-full h-full object-cover">
                                    <button type="button" onclick="clearGalleryImage(this)"
                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                        title="Remove Image">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>

                                <input type="hidden" name="gallery_image_urls[]" class="gallery-url-input" value="">
                                <input type="file" name="gallery_images[]" accept="image/*" class="gallery-file-input hidden" onchange="previewGalleryFile(this)">
                            </div>

                            <div class="mt-3">
                                <input type="text" name="gallery_image_descriptions[]"
                                    class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                    placeholder="Image Description" style="width: 100%;">
                            </div>
                        </div>

                        <div class="gallery-content-col" style="flex: 1 1 0%; min-width: 0; width: 100%;">
                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                    Content
                                </label>
                                <button type="button" onclick="triggerEditorAddImage(this)"
                                    style="background-color: #00a65a; color: #ffffff;"
                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Image
                                </button>
                            </div>

                            <div style="width: 100%;">
                                <textarea id="gallery_item_editor_${newIdx}" name="gallery_descriptions[]" class="gallery-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="8" style="width: 100%;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', itemHtml);
        initGalleryTinyMCE('#gallery_item_editor_' + newIdx);
    }

    function removeGalleryItem(btn) {
        const items = document.querySelectorAll('.gallery-item');
        if (items.length <= 1) {
            alert('Gallery must have at least one item.');
            return;
        }
        const item = btn.closest('.gallery-item');
        const textarea = item.querySelector('.gallery-tinymce-editor');
        if (textarea && textarea.id && typeof tinymce !== 'undefined') {
            tinymce.get(textarea.id)?.remove();
        }
        item.remove();
        renumberGalleryItems();
    }

    function renumberGalleryItems() {
        const items = document.querySelectorAll('.gallery-item');
        items.forEach((item, idx) => {
            const num = idx + 1;
            const label = item.querySelector('.item-number-label');
            if (label) label.textContent = '# ' + num;
            const orderInput = item.querySelector('input[name="gallery_orders[]"]');
            if (orderInput && (!orderInput.value || orderInput.value == idx)) {
                orderInput.value = num;
            }
        });
    }

    function triggerGalleryFileInput(btn) {
        const item = btn.closest('.gallery-item');
        openMediaModal({
            type: 'gallery_item_image',
            itemElement: item
        });
    }

    function previewGalleryFile(input) {
        const file = input.files[0];
        if (file) {
            const item = input.closest('.gallery-item');
            const previewContainer = item.querySelector('.image-preview-container');
            const placeholder = item.querySelector('.image-empty-placeholder');
            const img = previewContainer.querySelector('img');

            img.src = URL.createObjectURL(file);
            previewContainer.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
    }

    function clearGalleryImage(btn) {
        const item = btn.closest('.gallery-item');
        const input = item.querySelector('.gallery-file-input');
        const existingInput = item.querySelector('.gallery-existing-input');
        const urlInput = item.querySelector('.gallery-url-input');
        const previewContainer = item.querySelector('.image-preview-container');
        const placeholder = item.querySelector('.image-empty-placeholder');
        const img = previewContainer.querySelector('img');

        if (input) input.value = '';
        if (existingInput) existingInput.value = '';
        if (urlInput) urlInput.value = '';
        if (img) img.src = '';
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }

    function toggleGalleryCollapse(btn) {
        const item = btn.closest('.gallery-item');
        const body = item.querySelector('.item-body');
        const icon = btn.querySelector('.collapse-icon');
        if (body.classList.contains('hidden')) {
            body.classList.remove('hidden');
            icon.classList.remove('-rotate-90');
        } else {
            body.classList.add('hidden');
            icon.classList.add('-rotate-90');
        }
    }

    function triggerEditorAddImage(btn) {
        // 1. Look in the immediate flex column wrapper first
        const col = btn.closest('div[style*="flex: 1"], div[style*="flex-grow"], .gallery-content-col, .sorted-list-content-col') || btn.parentElement.parentElement;
        let textarea = col ? col.querySelector('textarea') : null;
        // 2. Fallback to closest card item
        if (!textarea) {
            const card = btn.closest('.gallery-item, .sorted-list-item, .quiz-question-item, .quiz-result-item');
            if (card) {
                textarea = card.querySelector('.gallery-tinymce-editor, .sorted-list-tinymce-editor, .quiz-tinymce-editor, textarea');
            }
        }
        if (textarea && textarea.id) {
            openMediaModal({
                type: 'tinymce',
                editorId: textarea.id
            });
        }
    }

    /* Sorted List Item Handlers */
    let sortedListItemCount = 1;

    function addSortedListItem() {
        sortedListItemCount++;
        const container = document.getElementById('sorted-list-items-container');
        const newIdx = sortedListItemCount;

        const itemHtml = `
            <div class="sorted-list-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-item-index="${newIdx}">
                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="toggleSortedListCollapse(this)"
                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                        <span class="item-number-label"># ${newIdx}</span>
                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="flex items-center gap-3">
                        <input type="number" name="list_orders[]" value="${newIdx}" min="1"
                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                            title="Order">
                        <button type="button" onclick="removeSortedListItem(this)"
                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                            title="Delete Item">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="item-body p-4 md:p-5 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Title
                        </label>
                        <input type="text" name="list_titles[]"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            placeholder="Title">
                    </div>

                    <div class="sorted-list-item-columns" style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                        <div class="sorted-list-image-col" style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Image
                            </label>
                            
                            <div class="relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <button type="button" onclick="triggerSortedListFileInput(this)"
                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                        Select Image
                                    </button>
                                </div>

                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                    <img src="" alt="List preview" class="w-full h-full object-cover">
                                    <button type="button" onclick="clearSortedListImage(this)"
                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                        title="Remove Image">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>

                                <input type="hidden" name="list_image_urls[]" class="list-url-input" value="">
                                <input type="file" name="list_images[]" accept="image/*" class="list-file-input hidden" onchange="previewSortedListFile(this)">
                            </div>

                            <div class="mt-3">
                                <input type="text" name="list_image_descriptions[]"
                                    class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                    placeholder="Image Description" style="width: 100%;">
                            </div>
                        </div>

                        <div class="sorted-list-content-col" style="flex: 1 1 0%; min-width: 0; width: 100%;">
                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                    Content
                                </label>
                                <button type="button" onclick="triggerEditorAddImage(this)"
                                    style="background-color: #00a65a; color: #ffffff;"
                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Image
                                </button>
                            </div>

                            <div style="width: 100%;">
                                <textarea id="sorted_list_item_editor_${newIdx}" name="list_contents[]" class="sorted-list-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="8" style="width: 100%;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', itemHtml);
        initGalleryTinyMCE('#sorted_list_item_editor_' + newIdx);
    }

    function removeSortedListItem(btn) {
        const items = document.querySelectorAll('.sorted-list-item');
        if (items.length <= 1) {
            alert('Sorted list must have at least one item.');
            return;
        }
        const item = btn.closest('.sorted-list-item');
        const textarea = item.querySelector('.sorted-list-tinymce-editor');
        if (textarea && textarea.id && typeof tinymce !== 'undefined') {
            tinymce.get(textarea.id)?.remove();
        }
        item.remove();
        renumberSortedListItems();
    }

    function renumberSortedListItems() {
        const items = document.querySelectorAll('.sorted-list-item');
        items.forEach((item, idx) => {
            const num = idx + 1;
            const label = item.querySelector('.item-number-label');
            if (label) label.textContent = '# ' + num;
            const orderInput = item.querySelector('input[name="list_orders[]"]');
            if (orderInput && (!orderInput.value || orderInput.value == idx)) {
                orderInput.value = num;
            }
        });
    }

    function triggerSortedListFileInput(btn) {
        const item = btn.closest('.sorted-list-item');
        openMediaModal({
            type: 'sorted_list_item_image',
            itemElement: item
        });
    }

    function previewSortedListFile(input) {
        const file = input.files[0];
        if (file) {
            const item = input.closest('.sorted-list-item');
            const previewContainer = item.querySelector('.image-preview-container');
            const placeholder = item.querySelector('.image-empty-placeholder');
            const img = previewContainer.querySelector('img');

            img.src = URL.createObjectURL(file);
            previewContainer.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
    }

    function clearSortedListImage(btn) {
        const item = btn.closest('.sorted-list-item');
        const input = item.querySelector('.list-file-input');
        const existingInput = item.querySelector('.list-existing-input');
        const urlInput = item.querySelector('.list-url-input');
        const previewContainer = item.querySelector('.image-preview-container');
        const placeholder = item.querySelector('.image-empty-placeholder');
        const img = previewContainer.querySelector('img');

        if (input) input.value = '';
        if (existingInput) existingInput.value = '';
        if (urlInput) urlInput.value = '';
        if (img) img.src = '';
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }

    function toggleSortedListCollapse(btn) {
        const item = btn.closest('.sorted-list-item');
        const body = item.querySelector('.item-body');
        const icon = btn.querySelector('.collapse-icon');
        if (body.classList.contains('hidden')) {
            body.classList.remove('hidden');
            icon.classList.remove('-rotate-90');
        } else {
            body.classList.add('hidden');
            icon.classList.add('-rotate-90');
        }
    }

    /* ========================================================
       QUIZ (TRIVIA & PERSONALITY) HANDLERS - EXACT TO SCREENSHOTS
       ======================================================== */
    let quizQuestionCount = 1;
    let quizResultCount = 1;
    const isPersonality = {{ $format === 'personality_quiz' ? 'true' : 'false' }};

    function getPersonalityResultOptionsHtml(selectedVal = '') {
        let options = '<option value="">Select a result</option>';
        const resultItems = document.querySelectorAll('.quiz-result-item');
        resultItems.forEach((rItem, idx) => {
            const titleInput = rItem.querySelector('input[name="quiz_result_titles[]"]');
            const idInput = rItem.querySelector('input[name="quiz_result_ids[]"]');
            const val = idInput && idInput.value ? idInput.value : idx.toString();
            const title = (titleInput && titleInput.value.trim()) ? titleInput.value.trim() : ('Result ' + (idx + 1));
            const isSel = (selectedVal !== '' && selectedVal.toString() === val.toString()) ? 'selected' : '';
            options += `<option value="${val}" ${isSel}># ${idx + 1} - ${title}</option>`;
        });
        return options;
    }

    function updatePersonalityResultDropdowns() {
        if (!isPersonality) return;
        const selects = document.querySelectorAll('.quiz-answer-result-select');
        selects.forEach(sel => {
            const currentVal = sel.value;
            sel.innerHTML = getPersonalityResultOptionsHtml(currentVal);
        });
    }

    // Toggle Answer Format (Small Boxes, Large Boxes, Text Only)
    function setQuestionAnswerFormat(btn, format) {
        const qItem = btn.closest('.quiz-question-item');
        if (!qItem) return;

        // 1. Update active button classes in group
        const group = btn.closest('.answer-format-group');
        if (group) {
            group.querySelectorAll('.format-btn').forEach(b => {
                b.classList.remove('border', 'border-gray-300', 'dark:border-gray-600', 'bg-white', 'dark:bg-gray-700', 'text-gray-800', 'dark:text-white', 'shadow-xs');
                b.classList.add('text-gray-400');
            });
            btn.classList.remove('text-gray-400');
            btn.classList.add('border', 'border-gray-300', 'dark:border-gray-600', 'bg-white', 'dark:bg-gray-700', 'text-gray-800', 'dark:text-white', 'shadow-xs');
        }

        // 2. Update hidden format input
        const formatInput = qItem.querySelector('.question-format-input');
        if (formatInput) formatInput.value = format;

        // 3. Update answers container grid layout
        const grid = qItem.querySelector('.quiz-answers-grid');
        if (!grid) return;

        grid.classList.remove('grid-cols-2', 'md:grid-cols-3', 'grid-cols-1', 'sm:grid-cols-2', 'space-y-2.5', 'grid');

        if (format === 'small_boxes') {
            grid.classList.add('grid', 'grid-cols-2', 'md:grid-cols-3', 'gap-3.5');
        } else if (format === 'large_boxes') {
            grid.classList.add('grid', 'grid-cols-1', 'sm:grid-cols-2', 'gap-4');
        } else if (format === 'text') {
            grid.classList.add('space-y-2.5');
        }

        // 4. Toggle image boxes inside answers
        grid.querySelectorAll('.quiz-answer-card').forEach(card => {
            const imgBox = card.querySelector('.answer-image-box');
            if (imgBox) {
                if (format === 'text') {
                    imgBox.classList.add('hidden');
                } else {
                    imgBox.classList.remove('hidden');
                }
            }
        });
    }

    // Add Answer to a specific Question
    function addQuizAnswer(btn) {
        const qItem = btn.closest('.quiz-question-item');
        if (!qItem) return;

        const grid = qItem.querySelector('.quiz-answers-grid');
        if (!grid) return;

        const qIdxAttr = grid.getAttribute('data-question-index') || '0';
        const qIdx = parseInt(qIdxAttr, 10);
        const existingAnswers = grid.querySelectorAll('.quiz-answer-card');
        const nextAnsIdx = existingAnswers.length;

        // Check active format
        const formatInput = qItem.querySelector('.question-format-input');
        const currentFormat = formatInput ? formatInput.value : 'small_boxes';
        const isTextFormat = currentFormat === 'text';

        const ansChoiceHtml = isPersonality ? `
            <div class="pt-1 border-t border-gray-100 dark:border-gray-700/60">
                <select name="quiz_answer_results[${qIdx}][]" class="quiz-answer-result-select h-9 w-full rounded border border-gray-300 bg-white px-2.5 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white cursor-pointer">
                    ${getPersonalityResultOptionsHtml()}
                </select>
            </div>
        ` : `
            <div class="flex items-center gap-2 pt-1 border-t border-gray-100 dark:border-gray-700/60">
                <label class="flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                    <input type="radio" name="quiz_correct_answers[${qIdx}]" value="${nextAnsIdx}"
                        class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 accent-emerald-600 cursor-pointer">
                    Correct
                </label>
            </div>
        `;

        const ansHtml = `
            <div class="quiz-answer-card relative rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 shadow-xs space-y-3" data-answer-index="${nextAnsIdx}">
                <button type="button" onclick="removeQuizAnswer(this)"
                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition cursor-pointer p-0.5"
                    title="Delete Answer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <!-- Image Box -->
                <div class="answer-image-box ${isTextFormat ? 'hidden' : ''} relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-2 text-center" style="height: 140px;">
                    <div class="image-empty-placeholder flex flex-col items-center justify-center">
                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <button type="button" onclick="triggerQuizImageBox(this)"
                            class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                            Select Image
                        </button>
                    </div>
                    <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                        <img src="" alt="Answer preview" class="w-full h-full object-cover">
                        <button type="button" onclick="clearQuizImageBox(this)"
                            class="absolute top-1 right-1 flex items-center justify-center w-5 h-5 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                            title="Remove Image">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <input type="hidden" name="quiz_answer_image_urls[${qIdx}][]" class="image-url-input" value="">
                    <input type="file" name="quiz_answer_images[${qIdx}][]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                </div>

                <!-- Answer Text -->
                <div>
                    <input type="text" name="quiz_answers[${qIdx}][]" placeholder="Answer Text"
                        class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                ${ansChoiceHtml}
            </div>
        `;

        grid.insertAdjacentHTML('beforeend', ansHtml);
    }

    // Remove Answer
    function removeQuizAnswer(btn) {
        const grid = btn.closest('.quiz-answers-grid');
        const card = btn.closest('.quiz-answer-card');
        if (grid && grid.querySelectorAll('.quiz-answer-card').length <= 1) {
            alert('A question must have at least 1 answer.');
            return;
        }
        card?.remove();
    }

    // Add New Question
    function addQuizQuestion() {
        quizQuestionCount++;
        const container = document.getElementById('quiz-questions-container');
        const newIdx = quizQuestionCount;
        const qIdxZeroBased = newIdx - 1;

        const ans1Choice = isPersonality ? `
            <div class="pt-1 border-t border-gray-100 dark:border-gray-700/60">
                <select name="quiz_answer_results[${qIdxZeroBased}][]" class="quiz-answer-result-select h-9 w-full rounded border border-gray-300 bg-white px-2.5 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white cursor-pointer">
                    ${getPersonalityResultOptionsHtml()}
                </select>
            </div>
        ` : `
            <div class="flex items-center gap-2 pt-1 border-t border-gray-100"><label class="flex items-center gap-2 text-xs font-medium text-gray-700 cursor-pointer"><input type="radio" name="quiz_correct_answers[${qIdxZeroBased}]" value="0" checked class="w-4 h-4 text-emerald-600 accent-emerald-600"> Correct</label></div>
        `;

        const ans2Choice = isPersonality ? `
            <div class="pt-1 border-t border-gray-100 dark:border-gray-700/60">
                <select name="quiz_answer_results[${qIdxZeroBased}][]" class="quiz-answer-result-select h-9 w-full rounded border border-gray-300 bg-white px-2.5 text-xs text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white cursor-pointer">
                    ${getPersonalityResultOptionsHtml()}
                </select>
            </div>
        ` : `
            <div class="flex items-center gap-2 pt-1 border-t border-gray-100"><label class="flex items-center gap-2 text-xs font-medium text-gray-700 cursor-pointer"><input type="radio" name="quiz_correct_answers[${qIdxZeroBased}]" value="1" class="w-4 h-4 text-emerald-600 accent-emerald-600"> Correct</label></div>
        `;

        const qHtml = `
            <div class="quiz-question-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-question-index="${newIdx}">
                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="toggleQuizCollapse(this)"
                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                        <span class="question-number-label"># ${newIdx}</span>
                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="flex items-center gap-3">
                        <input type="number" name="quiz_question_orders[]" value="${newIdx}" min="1"
                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                            title="Order">
                        <button type="button" onclick="removeQuizQuestion(this)"
                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                            title="Delete Question">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="item-body p-4 md:p-5 space-y-5">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Question
                        </label>
                        <input type="text" name="quiz_questions[]" placeholder="Question"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    </div>

                    <div class="quiz-columns" style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                        <div style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Image
                            </label>
                            <div class="quiz-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <button type="button" onclick="triggerQuizImageBox(this)"
                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                        Select Image
                                    </button>
                                </div>
                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                    <img src="" alt="Question preview" class="w-full h-full object-cover">
                                    <button type="button" onclick="clearQuizImageBox(this)"
                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                        title="Remove Image">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                <input type="hidden" name="quiz_question_image_urls[]" class="image-url-input" value="">
                                <input type="file" name="quiz_question_images[]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                            </div>
                        </div>

                        <div style="flex: 1 1 0%; min-width: 0; width: 100%;">
                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                    Description
                                </label>
                                <button type="button" onclick="triggerEditorAddImage(this)"
                                    style="background-color: #00a65a; color: #ffffff;"
                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Image
                                </button>
                            </div>
                            <div style="width: 100%;">
                                <textarea id="quiz_q_desc_editor_${newIdx}" name="quiz_question_descriptions[]" class="quiz-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="6" style="width: 100%;"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="answers-wrapper pt-4 border-t border-gray-100 dark:border-gray-700/60">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                Answers
                            </label>
                        </div>

                        <div class="flex flex-col items-center justify-center my-3 pb-2">
                            <span class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">Answer Format</span>
                            <div class="inline-flex rounded border border-gray-300 dark:border-gray-600 p-0.5 bg-gray-100 dark:bg-gray-800 gap-1 answer-format-group">
                                <button type="button" onclick="setQuestionAnswerFormat(this, 'small_boxes')"
                                    class="format-btn format-small_boxes px-3 py-1.5 rounded text-xs flex items-center justify-center transition border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-xs cursor-pointer"
                                    title="Small Images Grid (3 Columns)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="4" height="4" rx="0.5"></rect>
                                        <rect x="10" y="3" width="4" height="4" rx="0.5"></rect>
                                        <rect x="17" y="3" width="4" height="4" rx="0.5"></rect>
                                        <rect x="3" y="11" width="4" height="4" rx="0.5"></rect>
                                        <rect x="10" y="11" width="4" height="4" rx="0.5"></rect>
                                        <rect x="17" y="11" width="4" height="4" rx="0.5"></rect>
                                    </svg>
                                </button>
                                <button type="button" onclick="setQuestionAnswerFormat(this, 'large_boxes')"
                                    class="format-btn format-large_boxes px-3 py-1.5 rounded text-xs flex items-center justify-center transition text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer"
                                    title="Large Images Grid (2 Columns)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                    </svg>
                                </button>
                                <button type="button" onclick="setQuestionAnswerFormat(this, 'text')"
                                    class="format-btn format-text px-3 py-1.5 rounded text-xs flex items-center justify-center transition text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 cursor-pointer"
                                    title="Text Only (List)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                    </svg>
                                </button>
                            </div>
                            <input type="hidden" name="quiz_question_formats[]" class="question-format-input" value="small_boxes">
                        </div>

                        <div class="quiz-answers-grid grid grid-cols-2 md:grid-cols-3 gap-3.5" data-question-index="${qIdxZeroBased}">
                            <div class="quiz-answer-card relative rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 shadow-xs space-y-3" data-answer-index="0">
                                <button type="button" onclick="removeQuizAnswer(this)"
                                    class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition cursor-pointer p-0.5"
                                    title="Delete Answer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                                <div class="answer-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-2 text-center" style="height: 140px;">
                                    <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <button type="button" onclick="triggerQuizImageBox(this)" class="rounded border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-700 shadow-xs cursor-pointer">Select Image</button>
                                    </div>
                                    <div class="image-preview-container hidden absolute inset-0 bg-white">
                                        <img src="" alt="preview" class="w-full h-full object-cover">
                                        <button type="button" onclick="clearQuizImageBox(this)" class="absolute top-1 right-1 flex items-center justify-center w-5 h-5 rounded-full bg-red-600 text-white"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                    </div>
                                    <input type="hidden" name="quiz_answer_image_urls[${qIdxZeroBased}][]" class="image-url-input" value="">
                                    <input type="file" name="quiz_answer_images[${qIdxZeroBased}][]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                </div>
                                <div><input type="text" name="quiz_answers[${qIdxZeroBased}][]" placeholder="Answer Text" class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800"></div>
                                ${ans1Choice}
                            </div>
                            <div class="quiz-answer-card relative rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 shadow-xs space-y-3" data-answer-index="1">
                                <button type="button" onclick="removeQuizAnswer(this)" class="absolute top-2 right-2 text-gray-300 hover:text-red-500 transition cursor-pointer p-0.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                <div class="answer-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-2 text-center" style="height: 140px;">
                                    <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <button type="button" onclick="triggerQuizImageBox(this)" class="rounded border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-700 shadow-xs cursor-pointer">Select Image</button>
                                    </div>
                                    <div class="image-preview-container hidden absolute inset-0 bg-white">
                                        <img src="" alt="preview" class="w-full h-full object-cover">
                                        <button type="button" onclick="clearQuizImageBox(this)" class="absolute top-1 right-1 flex items-center justify-center w-5 h-5 rounded-full bg-red-600 text-white"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                    </div>
                                    <input type="hidden" name="quiz_answer_image_urls[${qIdxZeroBased}][]" class="image-url-input" value="">
                                    <input type="file" name="quiz_answer_images[${qIdxZeroBased}][]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                                </div>
                                <div><input type="text" name="quiz_answers[${qIdxZeroBased}][]" placeholder="Answer Text" class="h-9 w-full rounded border border-gray-300 bg-white px-3 text-xs text-gray-800"></div>
                                ${ans2Choice}
                            </div>
                        </div>

                        <div class="mt-4 flex justify-start">
                            <button type="button" onclick="addQuizAnswer(this)" class="inline-flex items-center gap-1.5 rounded border border-gray-300 bg-white px-4 py-2 text-xs font-semibold text-gray-700 shadow-xs cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Add Answer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', qHtml);
        initGalleryTinyMCE('#quiz_q_desc_editor_' + newIdx);
    }

    // Remove Question
    function removeQuizQuestion(btn) {
        const questions = document.querySelectorAll('.quiz-question-item');
        if (questions.length <= 1) {
            alert('Quiz must have at least one question.');
            return;
        }
        const item = btn.closest('.quiz-question-item');
        const textarea = item.querySelector('.quiz-tinymce-editor');
        if (textarea && textarea.id && typeof tinymce !== 'undefined') {
            tinymce.get(textarea.id)?.remove();
        }
        item.remove();
        renumberQuizQuestions();
    }

    // Renumber Questions
    function renumberQuizQuestions() {
        const questions = document.querySelectorAll('.quiz-question-item');
        questions.forEach((q, idx) => {
            const num = idx + 1;
            const label = q.querySelector('.question-number-label');
            if (label) label.textContent = '# ' + num;
            const orderInput = q.querySelector('input[name="quiz_question_orders[]"]');
            if (orderInput && (!orderInput.value || orderInput.value == idx)) {
                orderInput.value = num;
            }
        });
    }

    // Add New Result
    function addQuizResult() {
        quizResultCount++;
        const container = document.getElementById('quiz-results-container');
        const newIdx = quizResultCount;

        const rangeHtml = isPersonality ? '' : `
            <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Number of Correct Answers (The range of correct answers to show this result)
                </label>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <input type="number" name="quiz_result_min[]" placeholder="Min" min="0" value="0"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    </div>
                    <div>
                        <input type="number" name="quiz_result_max[]" placeholder="Max" min="0" value="0"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    </div>
                </div>
            </div>
        `;

        const rHtml = `
            <div class="quiz-result-item rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden shadow-xs" data-result-index="${newIdx}">
                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-750 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="toggleQuizCollapse(this)"
                        class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-gray-900 cursor-pointer">
                        <span class="result-number-label"># ${newIdx}</span>
                        <svg class="collapse-icon w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="flex items-center gap-3">
                        <input type="number" name="quiz_result_orders[]" value="${newIdx}" min="1"
                            class="w-16 h-8 text-center text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-[#5b52a3]"
                            title="Order">
                        <button type="button" onclick="removeQuizResult(this)"
                            class="text-gray-400 hover:text-red-500 transition cursor-pointer p-1"
                            title="Delete Result">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="item-body p-4 md:p-5 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Result
                        </label>
                        <input type="text" name="quiz_result_titles[]" placeholder="Result" oninput="updatePersonalityResultDropdowns()"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    </div>

                    <div style="display: flex; flex-direction: row; gap: 24px; width: 100%; align-items: flex-start;">
                        <div style="width: 280px; min-width: 250px; max-width: 280px; flex-shrink: 0;">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Image
                            </label>
                            <div class="quiz-image-box relative w-full rounded border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 flex flex-col items-center justify-center overflow-hidden p-3 text-center" style="height: 180px; width: 100%;">
                                <div class="image-empty-placeholder flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <button type="button" onclick="triggerQuizImageBox(this)"
                                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 shadow-xs cursor-pointer">
                                        Select Image
                                    </button>
                                </div>
                                <div class="image-preview-container hidden absolute inset-0 bg-white dark:bg-gray-900">
                                    <img src="" alt="Result preview" class="w-full h-full object-cover">
                                    <button type="button" onclick="clearQuizImageBox(this)"
                                        class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 rounded-full bg-red-600 text-white hover:bg-red-700 shadow transition cursor-pointer"
                                        title="Remove Image">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                <input type="hidden" name="quiz_result_image_urls[]" class="image-url-input" value="">
                                <input type="file" name="quiz_result_images[]" accept="image/*" class="image-file-input hidden" onchange="previewQuizFile(this)">
                            </div>
                        </div>

                        <div style="flex: 1 1 0%; min-width: 0; width: 100%;">
                            <div class="flex items-center justify-between mb-1.5" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                    Description
                                </label>
                                <button type="button" onclick="triggerEditorAddImage(this)"
                                    style="background-color: #00a65a; color: #ffffff;"
                                    class="inline-flex items-center gap-1 rounded hover:opacity-90 px-2.5 py-1 text-xs font-semibold shadow-xs transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Image
                                </button>
                            </div>
                            <div style="width: 100%;">
                                <textarea id="quiz_result_desc_editor_${newIdx}" name="quiz_result_descriptions[]" class="quiz-tinymce-editor w-full rounded border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm p-3" rows="6" style="width: 100%;"></textarea>
                            </div>
                        </div>
                    </div>

                    ${rangeHtml}
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', rHtml);
        initGalleryTinyMCE('#quiz_result_desc_editor_' + newIdx);
        updatePersonalityResultDropdowns();
    }

    // Remove Result
    function removeQuizResult(btn) {
        const results = document.querySelectorAll('.quiz-result-item');
        if (results.length <= 1) {
            alert('Quiz must have at least one result.');
            return;
        }
        const item = btn.closest('.quiz-result-item');
        const textarea = item.querySelector('.quiz-tinymce-editor');
        if (textarea && textarea.id && typeof tinymce !== 'undefined') {
            tinymce.get(textarea.id)?.remove();
        }
        item.remove();
        renumberQuizResults();
        updatePersonalityResultDropdowns();
    }

    // Renumber Results
    function renumberQuizResults() {
        const results = document.querySelectorAll('.quiz-result-item');
        results.forEach((r, idx) => {
            const num = idx + 1;
            const label = r.querySelector('.result-number-label');
            if (label) label.textContent = '# ' + num;
            const orderInput = r.querySelector('input[name="quiz_result_orders[]"]');
            if (orderInput && (!orderInput.value || orderInput.value == idx)) {
                orderInput.value = num;
            }
        });
        updatePersonalityResultDropdowns();
    }

    // Trigger Image Box using Media Modal
    function triggerQuizImageBox(btn) {
        const box = btn.closest('.quiz-image-box, .answer-image-box');
        openMediaModal({
            type: 'quiz_image',
            boxElement: box
        });
    }

    // Preview File Input if uploaded locally
    function previewQuizFile(input) {
        const file = input.files[0];
        if (file) {
            const box = input.closest('.quiz-image-box, .answer-image-box');
            const previewContainer = box.querySelector('.image-preview-container');
            const placeholder = box.querySelector('.image-empty-placeholder');
            const img = previewContainer.querySelector('img');

            img.src = URL.createObjectURL(file);
            previewContainer.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
    }

    function clearQuizImageBox(btn) {
        const box = btn.closest('.quiz-image-box, .answer-image-box');
        const fileInput = box.querySelector('.image-file-input');
        const urlInput = box.querySelector('.image-url-input');
        const existingInput = box.querySelector('.image-existing-input');
        const previewContainer = box.querySelector('.image-preview-container');
        const placeholder = box.querySelector('.image-empty-placeholder');
        const img = previewContainer.querySelector('img');

        if (fileInput) fileInput.value = '';
        if (urlInput) urlInput.value = '';
        if (existingInput) existingInput.value = '';
        if (img) img.src = '';
        previewContainer.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }

    function toggleQuizCollapse(btn) {
        const item = btn.closest('.quiz-question-item, .quiz-result-item');
        const body = item.querySelector('.item-body');
        const icon = btn.querySelector('.collapse-icon');
        if (body.classList.contains('hidden')) {
            body.classList.remove('hidden');
            icon.classList.remove('-rotate-90');
        } else {
            body.classList.add('hidden');
            icon.classList.add('-rotate-90');
        }
    }

    // Initialize result dropdowns on page load for personality quiz
    document.addEventListener('DOMContentLoaded', function() {
        if (isPersonality) {
            updatePersonalityResultDropdowns();
        }
    });

    function mainImageHandler() {
        return {
            previewUrl: null,
            imageUrlInput: '',
            imageLoadError: false,
            urlDebounceTimer: null,
            isValidHttpImageUrl(val) {
                if (!val) return false;
                try {
                    const parsed = new URL(val.trim());
                    return (parsed.protocol === 'http:' || parsed.protocol === 'https:') &&
                        (parsed.hostname === 'localhost' || parsed.hostname.includes('.'));
                } catch {
                    return false;
                }
            },
            onFileChange(e) {
                const file = e.target.files[0];
                if (file) {
                    this.imageLoadError = false;
                    this.previewUrl = URL.createObjectURL(file);
                }
            },
            onUrlInput() {
                if (this.urlDebounceTimer) clearTimeout(this.urlDebounceTimer);
                const val = (this.imageUrlInput || '').trim();
                if (!val) {
                    this.previewUrl = null;
                    this.imageLoadError = false;
                    return;
                }
                this.urlDebounceTimer = setTimeout(() => {
                    if (this.isValidHttpImageUrl(val)) {
                        this.imageLoadError = false;
                        this.previewUrl = val;
                    }
                }, 450);
            },
            onUrlBlur() {
                if (this.urlDebounceTimer) clearTimeout(this.urlDebounceTimer);
                const val = (this.imageUrlInput || '').trim();
                if (!val) {
                    this.previewUrl = null;
                    this.imageLoadError = false;
                    return;
                }
                if (this.isValidHttpImageUrl(val)) {
                    this.imageLoadError = false;
                    this.previewUrl = val;
                } else {
                    this.previewUrl = null;
                    this.imageLoadError = true;
                }
            },
            clearImage() {
                if (this.urlDebounceTimer) clearTimeout(this.urlDebounceTimer);
                this.previewUrl = null;
                this.imageUrlInput = '';
                this.imageLoadError = false;
                const input = document.getElementById('main_image_input');
                if (input) input.value = '';
            }
        };
    }

    function additionalImagesHandler() {
        return {
            previews: [],
            onFilesChange(e) {
                this.previews = [];
                const files = e.target.files;
                if (files) {
                    Array.from(files).forEach(f => {
                        this.previews.push(URL.createObjectURL(f));
                    });
                }
            }
        };
    }

    function filesHandler() {
        return {
            files: [],
            onFilesChange(e) {
                this.files = [];
                const fileList = e.target.files;
                if (fileList) {
                    Array.from(fileList).forEach(f => {
                        const sizeKb = (f.size / 1024).toFixed(1) + ' KB';
                        this.files.push({ name: f.name, size: sizeKb });
                    });
                }
            }
        };
    }

    function loadSubcategories(parentId) {
        const subSelect = document.getElementById('subcategory_id');
        subSelect.innerHTML = '<option value="">Loading...</option>';
        if (!parentId) {
            subSelect.innerHTML = '<option value="">Select Subcategory</option>';
            return;
        }

        fetch('{{ route("admin.categories.get_subcategories") }}?parent_id=' + parentId, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            let options = '<option value="">Select Subcategory</option>';
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(item => {
                    options += `<option value="${item.id}">${item.name}</option>`;
                });
            }
            subSelect.innerHTML = options;
        })
        .catch(() => {
            subSelect.innerHTML = '<option value="">Select Subcategory</option>';
        });
    }
</script>

<!-- Media Manager Modal -->
@include('admin.post._media_modal')
@endsection
