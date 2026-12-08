@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">Pages Management</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage static CMS pages such as Privacy Policy, Terms &amp; Conditions, and About Us.</p>
        </div>
        <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-600">
            + Add Page
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.pages.index') }}" method="GET" class="mb-5 flex flex-wrap items-center gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by title or slug..."
               class="h-10 rounded-lg border border-gray-300 bg-white px-3.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white min-w-[220px]">
        <select name="lang" class="h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            <option value="">All Languages</option>
            @foreach ($languages as $id => $lang)
                <option value="{{ $id }}" @selected($langId === $id)>{{ $lang['name'] }}</option>
            @endforeach
        </select>
        <button type="submit" class="h-10 rounded-lg bg-gray-900 px-4 text-sm font-medium text-white hover:bg-gray-800 dark:bg-gray-700">
            Filter
        </button>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Language</th>
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Visibility</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($pages as $page)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $page->title }}</div>
                                @if ($page->parent)
                                    <div class="text-xs text-gray-500">Parent: {{ $page->parent->title }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">/page/{{ $page->slug }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $languages[$page->lang_id]['name'] ?? 'Tamil' }}</td>
                            <td class="px-4 py-3 capitalize text-gray-600 dark:text-gray-300">{{ $page->location }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $page->visibility ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                                    {{ $page->visibility ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @if ($page->visibility)
                                    <a href="{{ route('frontend.page.show', $page->slug) }}" target="_blank" class="text-gray-600 hover:underline dark:text-gray-300">View</a>
                                @endif
                                <a href="{{ route('admin.pages.edit', $page) }}" class="text-brand-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline" onsubmit="return confirm('Delete this page?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No static pages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $pages->links() }}</div>
</div>
@endsection
