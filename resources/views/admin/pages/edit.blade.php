@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">Edit Page</h2>
        <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-600 hover:underline dark:text-gray-300">← Back to Pages</a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Title *</label>
                <x-field-error field="title" />
                <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                <x-field-error field="slug" />
                <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Language *</label>
                <x-field-error field="lang_id" />
                <select name="lang_id" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @foreach ($languages as $id => $lang)
                        <option value="{{ $id }}" @selected((int) old('lang_id', $page->lang_id) === $id)>{{ $lang['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Location *</label>
                <select name="location" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    <option value="main" @selected(old('location', $page->location) === 'main')>Main Header Navigation</option>
                    <option value="footer" @selected(old('location', $page->location) === 'footer')>Footer</option>
                    <option value="none" @selected(old('location', $page->location) === 'none')>None (Direct URL Only)</option>
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Parent Page</label>
                <x-field-error field="parent_id" />
                <select name="parent_id" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    <option value="0">None (Top Level)</option>
                    @foreach ($parentPages as $parent)
                        <option value="{{ $parent->id }}" @selected((int) old('parent_id', $page->parent_id) === $parent->id)>{{ $parent->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Order</label>
                    <input type="number" name="page_order" value="{{ old('page_order', $page->page_order) }}" min="1" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Visibility *</label>
                    <select name="visibility" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option value="1" @selected(old('visibility', (string) (int) $page->visibility) == '1')>Visible</option>
                        <option value="0" @selected(old('visibility', (string) (int) $page->visibility) == '0')>Hidden</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">SEO Description</label>
                <input type="text" name="description" value="{{ old('description', $page->description) }}" maxlength="1000" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">SEO Keywords</label>
                <input type="text" name="keywords" value="{{ old('keywords', $page->keywords) }}" maxlength="500" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Page Content</label>
            <x-field-error field="content" />
            <textarea id="page-editor" name="content" rows="12" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ old('content', $page->content) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600">
                Update Page
            </button>
        </div>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof tinymce !== 'undefined') {
            tinymce.init({
                selector: '#page-editor',
                height: 420,
                menubar: true,
                plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
                toolbar: 'undo redo | blocks | bold italic underline forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | link table code preview fullscreen',
                toolbar_sticky: false,
                toolbar_mode: 'wrap',
                paste_as_text: false,
                paste_data_images: false
            });
        }
    });
</script>
@endsection
