@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">Competitions</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage writing competitions, schedules, prizes, and entry approvals.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.competitions.entries') }}" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                Entry Requests
            </a>
            <a href="{{ route('admin.competitions.create') }}" class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-600">
                + Create Competition
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-5 flex flex-wrap gap-2">
        @foreach (['all' => 'All', 'live' => 'Live', 'upcoming' => 'Upcoming', 'closed' => 'Closed', 'completed' => 'Completed'] as $key => $label)
            <a href="{{ route('admin.competitions.index', ['status' => $key]) }}"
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
                        <th class="px-4 py-3">Competition</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Dates</th>
                        <th class="px-4 py-3">Prize Pool</th>
                        <th class="px-4 py-3">Entries</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($competitions as $comp)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $comp->title }}</div>
                                <div class="text-xs text-gray-500">{{ $comp->badge_text ?: ($comp->category?->name ?? 'General') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $comp->status === 'live' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                                    {{ $comp->status }}
                                </span>
                                @if ($comp->isFrozen())
                                    <span class="ml-1 inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-[11px] font-semibold text-indigo-700">Frozen</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                {{ $comp->start_date ? $comp->start_date->format('d M Y') : '—' }} – {{ $comp->end_date ? $comp->end_date->format('d M Y') : '—' }}
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $comp->prize_pool ?: '—' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                {{ $comp->approved_entries_count }} Approved
                                @if ($comp->pending_entries_count > 0)
                                    <span class="ml-1 text-amber-600 font-semibold">({{ $comp->pending_entries_count }} Pending)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.competitions.entries', ['competition_id' => $comp->id]) }}" class="text-indigo-600 hover:underline">Entries</a>
                                <a href="{{ route('admin.competitions.edit', $comp) }}" class="text-brand-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.competitions.destroy', $comp) }}" method="POST" class="inline" onsubmit="return confirm('Delete this competition?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No competitions created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $competitions->links() }}</div>
</div>
@endsection
