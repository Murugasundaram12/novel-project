@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10" x-data="{ selectedRatings: [], selectAll: false }">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span>Rating Reviews</span>
                <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                    {{ $counts['pending'] }} Pending
                </span>
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Moderate user-submitted written reviews. Rejecting or deleting review text preserves the numeric star rating.
            </p>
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
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 flex items-center gap-3 shadow-theme-xs">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Status Tabs -->
    <div class="mb-5 flex flex-wrap items-center gap-2 border-b border-gray-200 dark:border-gray-800 pb-3">
        @php
            $tabs = [
                'pending' => ['label' => 'Pending Reviews', 'count' => $counts['pending']],
                'approved' => ['label' => 'Approved Reviews', 'count' => $counts['approved']],
                'rejected' => ['label' => 'Rejected Reviews', 'count' => $counts['rejected']],
                'all' => ['label' => 'All Ratings', 'count' => $counts['all']],
            ];
        @endphp
        @foreach ($tabs as $tabKey => $tabInfo)
            <a href="{{ route('admin.ratings.index', array_merge(request()->except(['status', 'page']), ['status' => $tabKey])) }}"
               class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ $activeStatus === $tabKey ? 'bg-brand-500 text-white shadow-theme-xs' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-800' }}">
                <span>{{ $tabInfo['label'] }}</span>
                <span class="rounded-full px-1.5 py-0.5 text-[11px] {{ $activeStatus === $tabKey ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                    {{ $tabInfo['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Search & Date Filters -->
    <form method="GET" action="{{ route('admin.ratings.index') }}" class="mb-5 grid grid-cols-1 gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900 sm:grid-cols-2 lg:grid-cols-5">
        <input type="hidden" name="status" value="{{ $activeStatus }}">
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Post Title</label>
            <input type="text" name="post_search" value="{{ request('post_search') }}" placeholder="Search by post..."
                class="w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:text-white">
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">Reviewer</label>
            <input type="text" name="reviewer_search" value="{{ request('reviewer_search') }}" placeholder="Name, username, email..."
                class="w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:text-white">
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">From Date</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                class="w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:text-white">
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">To Date</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                class="w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-xs text-gray-900 dark:border-gray-700 dark:text-white">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition">
                Filter
            </button>
            <a href="{{ route('admin.ratings.index', ['status' => $activeStatus]) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                Reset
            </a>
        </div>
    </form>

    <!-- Bulk Action Toolbar -->
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-3.5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="text-xs text-gray-500 dark:text-gray-400">
            Selected: <span class="font-bold text-gray-900 dark:text-white" x-text="selectedRatings.length">0</span>
        </div>

        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('admin.ratings.bulk_approve') }}" onsubmit="return confirm('Approve all selected written reviews?');" class="inline">
                @csrf
                <template x-for="id in selectedRatings" :key="id">
                    <input type="hidden" name="rating_ids[]" :value="id">
                </template>
                <button type="submit" :disabled="selectedRatings.length === 0"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed transition">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Bulk Approve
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
                        <th class="px-4 py-3.5 w-10">
                            <input type="checkbox" x-model="selectAll"
                                @change="if (selectAll) { selectedRatings = [{{ $ratings->pluck('id')->implode(',') }}] } else { selectedRatings = [] }"
                                class="rounded text-brand-500">
                        </th>
                        <th class="px-4 py-3.5">Reviewer</th>
                        <th class="px-4 py-3.5">Rating</th>
                        <th class="px-4 py-3.5">Review Text & Status</th>
                        <th class="px-4 py-3.5">Post</th>
                        <th class="px-4 py-3.5">Moderation</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                    @forelse ($ratings as $rating)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/50 transition">
                            <td class="px-4 py-4">
                                <input type="checkbox" value="{{ $rating->id }}" x-model="selectedRatings" class="rounded text-brand-500">
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $rating->user->name ?? $rating->user->username ?? 'User' }}</div>
                                <div class="text-xs text-gray-400">{{ $rating->user->email ?? '' }}</div>
                                <div class="text-[11px] text-gray-400 mt-0.5">{{ $rating->created_at->format('M d, Y h:i A') }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-700 border border-amber-200">
                                    ★ {{ $rating->rating }}/5
                                </span>
                            </td>
                            <td class="px-4 py-4 max-w-md">
                                @if (!empty($rating->review_text))
                                    <p class="text-gray-800 dark:text-gray-200 text-xs sm:text-sm">{{ $rating->review_text }}</p>
                                    <div class="mt-1">
                                        @if ($rating->review_status === 'approved')
                                            <span class="inline-flex rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold uppercase text-emerald-700">Approved</span>
                                        @elseif ($rating->review_status === 'rejected')
                                            <span class="inline-flex rounded bg-red-50 px-1.5 py-0.5 text-[10px] font-bold uppercase text-red-700">Rejected</span>
                                        @else
                                            <span class="inline-flex rounded bg-amber-50 px-1.5 py-0.5 text-[10px] font-bold uppercase text-amber-700">Pending</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs italic text-gray-400">Star rating only (no written review)</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 max-w-xs">
                                @if ($rating->post)
                                    <a href="{{ route('frontend.post.show', $rating->post->title_slug) }}" target="_blank" class="text-xs font-semibold text-brand-600 hover:underline">
                                        {{ \Illuminate\Support\Str::limit($rating->post->title, 45) }}
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">Deleted Post</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-xs text-gray-500 dark:text-gray-400">
                                @if ($rating->reviewer)
                                    <div>By: {{ $rating->reviewer->name ?? $rating->reviewer->username }}</div>
                                    <div>{{ $rating->reviewed_at?->format('M d, Y h:i A') }}</div>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if (!empty($rating->review_text) && $rating->review_status !== 'approved')
                                        <form method="POST" action="{{ route('admin.ratings.approve', $rating->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                                Approve
                                            </button>
                                        </form>
                                    @endif
                                    @if (!empty($rating->review_text) && $rating->review_status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.ratings.reject', $rating->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-amber-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-amber-700 transition">
                                                Reject
                                            </button>
                                        </form>
                                    @endif
                                    @if (!empty($rating->review_text))
                                        <form method="POST" action="{{ route('admin.ratings.destroy_review_text', $rating->id) }}" onsubmit="return confirm('Delete only the written review text? The numeric star rating will be preserved.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                Clear Text
                                            </button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.ratings.destroy', $rating->id) }}" onsubmit="return confirm('Delete this entire rating record? This will remove the rating from the post average.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-red-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-red-700 transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                No rating reviews found for this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($ratings->hasPages())
            <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                {{ $ratings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
