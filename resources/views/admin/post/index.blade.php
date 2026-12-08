@extends('layouts.app')

@section('content')
@php
    $activeFilter = $filter ?? 'all';
    $canManageAllPosts = checkUserPermission('manage_all_posts');
@endphp
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">
                Posts
            </h2>
        </div>
        <div class="flex items-center gap-3">
            @if (checkUserPermission('add_post'))
                <a href="{{ route('admin.posts.format') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Add New Post
                </a>
            @endif
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-3 shadow-theme-xs">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 flex items-center gap-3 shadow-theme-xs">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Lifecycle Filter Tabs -->
    <div class="mb-5 flex flex-wrap items-center gap-2">
        @php
            $filterTabs = [
                'all' => 'All',
                'published' => 'Published',
                'pending' => 'Pending',
                'drafts' => 'Drafts',
                'scheduled' => 'Scheduled',
                'featured' => 'Featured',
                'slider' => 'Slider',
            ];
        @endphp
        @foreach ($filterTabs as $tabKey => $tabLabel)
            <a href="{{ route('admin.posts.index', array_merge(request()->except('page', 'filter'), ['filter' => $tabKey])) }}"
               class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $activeFilter === $tabKey ? 'bg-brand-500 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-800' }}">
                <span>{{ $tabLabel }}</span>
                <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $activeFilter === $tabKey ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                    {{ $counts[$tabKey] ?? 0 }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Filter & Search Bar -->
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="GET" action="{{ route('admin.posts.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-4 items-center">
            <input type="hidden" name="filter" value="{{ $activeFilter }}">
            <!-- Search -->
            <div>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title or summary..."
                    class="h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <!-- Category Filter -->
            <div>
                <select name="category_id" class="h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Post Type Filter -->
            <div>
                <select name="post_type" class="h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All Formats</option>
                    <option value="article" {{ request('post_type') == 'article' ? 'selected' : '' }}>Article</option>
                    <option value="gallery" {{ request('post_type') == 'gallery' ? 'selected' : '' }}>Gallery</option>
                    <option value="sorted_list" {{ request('post_type') == 'sorted_list' ? 'selected' : '' }}>Sorted List</option>
                    <option value="video" {{ request('post_type') == 'video' ? 'selected' : '' }}>Video</option>
                    <option value="audio" {{ request('post_type') == 'audio' ? 'selected' : '' }}>Audio</option>
                    <option value="trivia_quiz" {{ request('post_type') == 'trivia_quiz' ? 'selected' : '' }}>Trivia Quiz</option>
                    <option value="personality_quiz" {{ request('post_type') == 'personality_quiz' ? 'selected' : '' }}>Personality Quiz</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="h-10 px-4 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-800 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-200 transition">
                    Filter
                </button>
                <a href="{{ route('admin.posts.index') }}" class="h-10 px-3 flex items-center justify-center rounded-lg border border-gray-200 text-xs text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-400">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Bulk Actions Form -->
    <form id="bulk-posts-form" method="POST" action="{{ route('admin.posts.bulk_action') }}">
        @csrf
        <div class="mb-3 flex flex-wrap items-center gap-2">
            @if ($canManageAllPosts)
                <button type="submit" name="action" value="approve"
                        onclick="return confirm('Approve all selected posts?');"
                        class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                    Approve Selected
                </button>
            @endif
            <button type="submit" name="action" value="delete"
                    onclick="return confirm('Delete all selected posts permanently?');"
                    class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700 transition">
                Delete Selected
            </button>
        </div>

        <!-- Posts Table Card -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-gray-800/40 text-xs uppercase font-semibold text-gray-500 dark:text-gray-400">
                            <th class="px-4 py-3.5">
                                <input type="checkbox" onclick="document.querySelectorAll('.post-bulk-checkbox').forEach(cb => cb.checked = this.checked)" class="rounded border-gray-300">
                            </th>
                            <th class="px-5 py-3.5">ID</th>
                            <th class="px-5 py-3.5">Post</th>
                            <th class="px-5 py-3.5">Format</th>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-5 py-3.5">Author</th>
                            <th class="px-5 py-3.5 text-center">Status</th>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                        @forelse ($posts as $post)
                            <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/50 transition">
                                <td class="px-4 py-4">
                                    <input type="checkbox" name="post_ids[]" value="{{ $post->id }}" class="post-bulk-checkbox rounded border-gray-300">
                                </td>

                                <!-- ID -->
                                <td class="px-5 py-4 font-mono font-bold text-gray-700 dark:text-gray-300">
                                    #{{ $post->id }}
                                </td>

                                <!-- Post Image & Title -->
                                <td class="px-5 py-4 max-w-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="size-12 rounded-lg overflow-hidden shrink-0 bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                                            <img src="{{ asset($post->image_default ?? $post->image_big ?? $post->image_url ?? 'assets/covers/en_mogath_theeye.svg') }}" alt="{{ $post->title }}" class="size-full object-cover">
                                        </div>
                                        <div class="truncate">
                                            <a href="{{ route('frontend.post.show', $post->title_slug) }}" target="_blank" class="font-semibold text-gray-900 dark:text-white hover:text-brand-500 block truncate">
                                                {{ $post->title }}
                                            </a>
                                            <div class="flex items-center gap-1 mt-0.5">
                                                @if ($post->is_featured)
                                                    <span class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-semibold text-amber-700">Featured</span>
                                                @endif
                                                @if ($post->is_slider)
                                                    <span class="rounded bg-indigo-100 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700">Slider</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Format Badge -->
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200">
                                        {{ strtoupper(str_replace('_', ' ', $post->post_type)) }}
                                    </span>
                                </td>

                                <!-- Category -->
                                <td class="px-5 py-4">
                                    @if ($post->category)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium"
                                            style="background-color: {{ $post->category->color }}15; color: {{ $post->category->color }}; border: 1px solid {{ $post->category->color }}30;">
                                            <span class="size-1.5 rounded-full" style="background-color: {{ $post->category->color }};"></span>
                                            {{ $post->category->name }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">Uncategorized</span>
                                    @endif
                                </td>

                                <!-- Author -->
                                <td class="px-5 py-4 text-xs text-gray-600 dark:text-gray-300">
                                    {{ $post->user->name ?? 'Admin' }}
                                </td>

                                <!-- Status -->
                                <td class="px-5 py-4 text-center">
                                    @if ((int) $post->status === 0)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 border border-purple-200 dark:border-purple-800">
                                            Draft
                                        </span>
                                    @elseif ($post->is_scheduled)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                            Scheduled
                                        </span>
                                    @elseif (!$post->visibility)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                                            Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                            Published
                                        </span>
                                    @endif
                                </td>

                                <!-- Date -->
                                <td class="px-5 py-4 text-xs text-gray-500 dark:text-gray-400">
                                    {{ $post->created_at ? $post->created_at->format('M d, Y') : '-' }}
                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if ($canManageAllPosts && (int) $post->status === 1 && !$post->visibility)
                                            <button type="submit" formaction="{{ route('admin.posts.approve', $post->id) }}"
                                                class="rounded bg-emerald-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">
                                                Approve
                                            </button>
                                        @endif

                                        @if (((int) $post->status === 0 || $post->is_scheduled) && (checkUserPermission('add_post') || $canManageAllPosts))
                                            <button type="submit" formaction="{{ route('admin.posts.publish', $post->id) }}"
                                                class="rounded bg-brand-500 px-2 py-1 text-[11px] font-semibold text-white hover:bg-brand-600">
                                                Publish
                                            </button>
                                        @endif

                                        @if ($canManageAllPosts)
                                            <button type="submit" formaction="{{ route('admin.posts.toggle_flag', ['post' => $post->id, 'flag' => 'is_featured']) }}"
                                                class="rounded px-2 py-1 text-[11px] font-semibold {{ $post->is_featured ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}"
                                                title="Toggle Featured">
                                                ★
                                            </button>
                                        @endif

                                        <a href="{{ route('admin.posts.edit', $post->id) }}"
                                            class="inline-flex items-center justify-center size-8 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-600 dark:bg-brand-950/40 dark:text-brand-400 dark:hover:bg-brand-900/60 transition"
                                            title="Edit Post">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>

                                        <a href="{{ route('frontend.post.show', $post->title_slug) }}" target="_blank"
                                            class="inline-flex items-center justify-center size-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition"
                                            title="View Post">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>

                                        <button type="submit"
                                            formaction="{{ route('admin.posts.destroy', $post->id) }}"
                                            onclick="if(!confirm('Are you sure you want to delete this post?')) return false; document.getElementById('bulk-method-override').value='DELETE';"
                                            class="inline-flex items-center justify-center size-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-950/40 dark:text-red-400 dark:hover:bg-red-900/60 transition cursor-pointer"
                                            title="Delete Post">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    No posts found. <a href="{{ route('admin.posts.format') }}" class="text-brand-500 hover:underline">Create a new post</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
        <input type="hidden" name="_method" id="bulk-method-override" value="POST">
    </form>
</div>
@endsection
