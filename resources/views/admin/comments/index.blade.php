@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10" x-data="{ selectedComments: [], selectAll: false }">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span>Approved Comments</span>
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                    {{ $comments->total() }} Published
                </span>
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                All approved reader comments visible on the website.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.comments.pending') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-amber-500 hover:bg-amber-600 px-4 py-2 text-sm font-medium text-white shadow-theme-xs transition">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Pending Comments
            </a>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-3 shadow-theme-xs">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Bulk Action Toolbar -->
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-3.5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-500 dark:text-gray-400">
                Selected: <span class="font-bold text-gray-900 dark:text-white" x-text="selectedComments.length">0</span>
            </span>
        </div>

        <div class="flex items-center gap-2">
            <!-- Bulk Delete Form -->
            <form method="POST" action="{{ route('admin.comments.bulk_delete') }}" onsubmit="return confirm('Are you sure you want to delete the selected comments?');" class="inline">
                @csrf
                <template x-for="id in selectedComments" :key="id">
                    <input type="hidden" name="comment_ids[]" :value="id">
                </template>
                <button type="submit" :disabled="selectedComments.length === 0"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700 disabled:opacity-40 disabled:cursor-not-allowed transition">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Bulk Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-gray-800/40 text-xs uppercase font-semibold text-gray-500 dark:text-gray-400">
                        <th class="px-5 py-3.5 w-10">
                            <input type="checkbox" x-model="selectAll"
                                @change="if (selectAll) { selectedComments = [{{ $comments->pluck('id')->implode(',') }}] } else { selectedComments = [] }"
                                class="rounded text-brand-500">
                        </th>
                        <th class="px-5 py-3.5">ID</th>
                        <th class="px-5 py-3.5">Author</th>
                        <th class="px-5 py-3.5">Comment</th>
                        <th class="px-5 py-3.5">Related Post</th>
                        <th class="px-5 py-3.5">IP Address</th>
                        <th class="px-5 py-3.5">Date</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                    @forelse ($comments as $comment)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/50 transition">
                            <!-- Checkbox -->
                            <td class="px-5 py-4">
                                <input type="checkbox" value="{{ $comment->id }}" x-model="selectedComments" class="rounded text-brand-500">
                            </td>

                            <!-- ID -->
                            <td class="px-5 py-4 font-mono font-bold text-gray-700 dark:text-gray-300">
                                #{{ $comment->id }}
                            </td>

                            <!-- Author -->
                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $comment->name }}</div>
                                <div class="text-xs text-gray-400">{{ $comment->email }}</div>
                                @if ($comment->user_id > 0)
                                    <span class="inline-flex mt-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">Member</span>
                                @else
                                    <span class="inline-flex mt-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">Guest</span>
                                @endif
                            </td>

                            <!-- Comment Text -->
                            <td class="px-5 py-4 max-w-md">
                                <p class="text-gray-800 dark:text-gray-200 text-xs sm:text-sm line-clamp-3">
                                    {{ $comment->comment }}
                                </p>
                            </td>

                            <!-- Related Post -->
                            <td class="px-5 py-4 max-w-xs">
                                @if ($comment->post)
                                    <a href="{{ route('frontend.post.show', $comment->post->title_slug) }}" target="_blank"
                                        class="text-xs font-semibold text-brand-500 hover:underline block truncate">
                                        {{ $comment->post->title }}
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">Deleted Post</span>
                                @endif
                            </td>

                            <!-- IP Address -->
                            <td class="px-5 py-4 font-mono text-xs text-gray-500">
                                {{ $comment->ip_address ?? '-' }}
                            </td>

                            <!-- Date -->
                            <td class="px-5 py-4 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ $comment->created_at->format('M d, Y') }}
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}" onsubmit="return confirm('Are you sure you want to delete this comment?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center justify-center size-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-950/40 dark:text-red-400 dark:hover:bg-red-900/60 transition cursor-pointer"
                                        title="Delete Comment">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No approved comments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($comments->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
