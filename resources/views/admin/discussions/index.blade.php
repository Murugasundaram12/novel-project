@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">Discussions Moderation</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage community discussion threads, pinning, closing, and abusive content removal.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 dark:bg-rose-950/40 dark:border-rose-800 dark:text-rose-300">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-5 flex flex-wrap gap-2">
        @foreach (['all' => 'All', 'open' => 'Open', 'closed' => 'Closed', 'pinned' => 'Pinned'] as $key => $label)
            <a href="{{ route('admin.discussions.index', ['status' => $key]) }}"
               class="rounded-lg px-3.5 py-1.5 text-sm font-medium {{ $status === $key ? 'bg-brand-500 text-white' : 'bg-white text-gray-700 border border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Discussion</th>
                        <th class="px-4 py-3">Author</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Replies</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($discussions as $topic)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900 dark:text-white">
                                    @if ($topic->is_pinned)
                                        <span class="mr-1 inline-flex rounded bg-amber-100 px-1.5 py-0.5 text-[11px] font-semibold text-amber-800">Pinned</span>
                                    @endif
                                    <a href="{{ route('discussions.show', $topic->slug) }}" target="_blank" class="hover:underline">
                                        {{ $topic->title }}
                                    </a>
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ $topic->competition?->title ?? 'General Discussion' }} • {{ number_format($topic->views_count) }} Views
                                </div>
                                @if ($topic->replies->isNotEmpty())
                                    <div class="mt-2 space-y-1 border-l-2 border-gray-200 pl-3 dark:border-gray-700">
                                        @foreach ($topic->replies as $reply)
                                            <div class="flex items-center justify-between gap-2 text-xs text-gray-600 dark:text-gray-300">
                                                <span class="truncate">
                                                    <strong>{{ $reply->user?->name ?: ($reply->user?->username ?: 'User') }}:</strong>
                                                    {{ \Illuminate\Support\Str::limit($reply->body, 80) }}
                                                </span>
                                                <form action="{{ route('admin.discussions.replies.destroy', [$topic, $reply]) }}" method="POST" class="inline shrink-0" onsubmit="return confirm('Delete this reply?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline">Delete Reply</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                {{ $topic->user?->name ?: ($topic->user?->username ?: 'User') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $topic->status === 'open' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                                    {{ $topic->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $topic->replies_count }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                @if ($topic->status === 'open')
                                    <form action="{{ route('admin.discussions.close', $topic) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-amber-600 hover:underline">Close</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.discussions.reopen', $topic) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-emerald-600 hover:underline">Reopen</button>
                                    </form>
                                @endif

                                @if ($topic->is_pinned)
                                    <form action="{{ route('admin.discussions.unpin', $topic) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-indigo-600 hover:underline">Unpin</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.discussions.pin', $topic) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-indigo-600 hover:underline">Pin</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.discussions.destroy', $topic) }}" method="POST" class="inline" onsubmit="return confirm('Delete this discussion and all replies?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">No discussions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $discussions->links() }}</div>
</div>
@endsection
