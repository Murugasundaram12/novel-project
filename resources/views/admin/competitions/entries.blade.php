@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">Competition Entry Requests</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review submissions, disqualify ineligible entries, freeze standings, and approve Top 3 winners.</p>
        </div>
        <a href="{{ route('admin.competitions.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
            ← All Competitions
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'winners' => 'Winners', 'disqualified' => 'Disqualified', 'rejected' => 'Rejected', 'all' => 'All'] as $key => $label)
                <a href="{{ route('admin.competitions.entries', ['status' => $key, 'competition_id' => $competitionId]) }}"
                   class="rounded-lg px-3.5 py-1.5 text-sm font-medium {{ $status === $key ? 'bg-brand-500 text-white' : 'bg-white text-gray-700 border border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.competitions.entries') }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <select name="competition_id" onchange="this.form.submit()" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                <option value="">All Competitions</option>
                @foreach ($competitions as $comp)
                    <option value="{{ $comp->id }}" @selected((int) $competitionId === (int) $comp->id)>{{ $comp->title }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($selectedCompetition)
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <div>
                <div class="font-semibold text-gray-900 dark:text-white">{{ $selectedCompetition->title }}</div>
                <div class="text-xs text-gray-500 mt-0.5">
                    Status: <span class="capitalize font-medium">{{ $selectedCompetition->status }}</span>
                    @if ($selectedCompetition->isFrozen())
                        • <span class="font-semibold text-indigo-600">Rankings Frozen ({{ $selectedCompetition->frozen_at->format('d M Y, H:i') }})</span>
                    @else
                        • <span class="text-emerald-600 font-medium">Live VCR Scoring (Views 60% / Comments 20% / Reactions 20%)</span>
                    @endif
                </div>
            </div>
            @if (!$selectedCompetition->isFrozen())
                <form action="{{ route('admin.competitions.freeze', $selectedCompetition) }}" method="POST" onsubmit="return confirm('Freeze final rankings for this competition? This will close submissions and lock leaderboard scores.');">
                    @csrf
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                        Freeze &amp; Close Rankings
                    </button>
                </form>
            @endif
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-left text-xs font-semibold uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Competition</th>
                        <th class="px-4 py-3">Story</th>
                        <th class="px-4 py-3">Author</th>
                        <th class="px-4 py-3">VCR Rank &amp; Score</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($entries as $entry)
                        @php
                            $rankedRow = $leaderboardMap->get($entry->id);
                            $maxWinners = $entry->competition?->maxWinnerPositions() ?? 3;
                            $isEligibleWinnerRank = $rankedRow && $rankedRow->rank <= $maxWinners;
                            $isCompFrozen = (bool) $entry->competition?->isFrozen();
                            $prizeDisplay = $entry->is_winner ? $entry->resolvedPrizeDisplay() : null;
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                {{ $entry->competition?->title }}
                                @if ($isCompFrozen)
                                    <span class="ml-1 inline-flex rounded bg-indigo-100 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700">Frozen</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($entry->post)
                                    <a href="{{ route('frontend.post.show', $entry->post->title_slug) }}" target="_blank" class="text-brand-600 hover:underline font-medium">
                                        {{ $entry->post->title }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Deleted Story</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $entry->author?->name ?: $entry->author?->username }}</td>
                            <td class="px-4 py-3">
                                @if ($entry->is_disqualified)
                                    <span class="text-xs font-semibold text-red-600">Excluded</span>
                                @elseif ($rankedRow)
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-bold {{ $isEligibleWinnerRank ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700' }}">
                                        #{{ $rankedRow->rank }} • {{ number_format($rankedRow->final_score, 1) }}/100
                                    </span>
                                    <div class="text-[11px] text-gray-500 mt-0.5">
                                        V:{{ $rankedRow->raw_views }} C:{{ $rankedRow->raw_comments }} R:{{ $rankedRow->raw_reactions }}
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $entry->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($entry->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $entry->status }}
                                </span>
                                @if ($entry->is_disqualified)
                                    <span class="ml-1 inline-flex rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-700">
                                        Disqualified
                                    </span>
                                    @if ($entry->disqualification_reason)
                                        <div class="text-[11px] text-red-600 mt-0.5 max-w-xs">{{ $entry->disqualification_reason }}</div>
                                    @endif
                                @elseif ($entry->is_winner)
                                    <span class="ml-1 inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                        ★ Official #{{ $entry->winner_rank ?? 1 }} {{ $entry->winner_title ?: 'Winner' }}
                                        @if ($prizeDisplay && !empty($prizeDisplay->formatted))
                                            ({{ $prizeDisplay->formatted }})
                                        @endif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    @if (!$entry->is_disqualified)
                                        @if ($entry->status !== 'approved')
                                            <form action="{{ route('admin.competitions.entries.approve', $entry) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700">Approve</button>
                                            </form>
                                        @endif
                                        @if ($entry->status !== 'rejected')
                                            <form action="{{ route('admin.competitions.entries.reject', $entry) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded bg-red-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-red-700">Reject</button>
                                            </form>
                                        @endif
                                    @endif

                                    @if ($entry->status === 'approved' && !$entry->is_disqualified)
                                        @if ($entry->is_winner)
                                            <form action="{{ route('admin.competitions.entries.winner', $entry) }}" method="POST" class="inline-flex items-center gap-1">
                                                @csrf
                                                <input type="hidden" name="is_winner" value="0">
                                                @if ($isCompFrozen)
                                                    <input type="text" name="override_reason" required minlength="5" placeholder="Audit reason..." class="w-28 rounded border border-gray-300 px-1.5 py-0.5 text-xs">
                                                @endif
                                                <button type="submit" class="rounded bg-amber-500 px-2.5 py-1 text-xs font-semibold text-white hover:bg-amber-600">
                                                    Remove Winner
                                                </button>
                                            </form>
                                            @if ($isCompFrozen)
                                                <form action="{{ route('admin.competitions.entries.override_prize', $entry) }}" method="POST" class="inline-flex flex-wrap items-center gap-1" onsubmit="return confirm('Override frozen winner prize? This action is audited.');">
                                                    @csrf
                                                    <input type="number" name="frozen_prize_position" value="{{ $entry->frozen_prize_position ?? $entry->winner_rank ?? 1 }}" min="1" required class="w-12 rounded border border-gray-300 px-1.5 py-0.5 text-xs" title="Position">
                                                    <input type="text" name="frozen_prize_title" value="{{ $entry->frozen_prize_title ?? $entry->winner_title ?? 'Winner' }}" maxlength="120" required class="w-24 rounded border border-gray-300 px-1.5 py-0.5 text-xs" placeholder="Prize Title">
                                                    <input type="number" step="0.01" min="0" name="frozen_prize_amount" value="{{ $entry->frozen_prize_amount ?? 0 }}" required class="w-20 rounded border border-gray-300 px-1.5 py-0.5 text-xs" placeholder="Amount">
                                                    <input type="hidden" name="frozen_prize_currency" value="{{ $entry->frozen_prize_currency ?? ($entry->competition?->prizeCurrency() ?? 'INR') }}">
                                                    <input type="text" name="override_reason" required minlength="5" placeholder="Override reason..." class="w-28 rounded border border-gray-300 px-1.5 py-0.5 text-xs">
                                                    <button type="submit" class="rounded bg-indigo-600 px-2 py-1 text-xs font-semibold text-white hover:bg-indigo-700">
                                                        Override Prize
                                                    </button>
                                                </form>
                                            @endif
                                        @elseif ($isEligibleWinnerRank)
                                            <form action="{{ route('admin.competitions.entries.winner', $entry) }}" method="POST" class="inline-flex items-center gap-1">
                                                @csrf
                                                <input type="hidden" name="is_winner" value="1">
                                                <select name="winner_rank" class="rounded border border-gray-300 bg-white px-1.5 py-0.5 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white" title="Official Winner Rank (1-{{ $maxWinners }})">
                                                    @foreach (range(1, $maxWinners) as $rOpt)
                                                        <option value="{{ $rOpt }}" @selected($rankedRow->rank === $rOpt)>#{{ $rOpt }}</option>
                                                    @endforeach
                                                </select>
                                                <input type="text" name="winner_title" value="Winner" placeholder="Title" class="w-20 rounded border border-gray-300 px-1.5 py-0.5 text-xs">
                                                @if ($isCompFrozen)
                                                    <input type="text" name="override_reason" required minlength="5" placeholder="Audit reason..." class="w-28 rounded border border-gray-300 px-1.5 py-0.5 text-xs">
                                                @endif
                                                <button type="submit" class="rounded bg-amber-500 px-2.5 py-1 text-xs font-semibold text-white hover:bg-amber-600">
                                                    Mark Winner
                                                </button>
                                            </form>
                                        @else
                                            <span class="rounded bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-500" title="Only Top {{ $maxWinners }} VCR entries can be selected as official winners">
                                                Outside Top {{ $maxWinners }}
                                            </span>
                                        @endif
                                    @endif

                                    @if (!$entry->is_disqualified)
                                        <form action="{{ route('admin.competitions.entries.disqualify', $entry) }}" method="POST" class="inline-flex items-center gap-1" onsubmit="return confirm('Disqualify this entry from the competition?');">
                                            @csrf
                                            <input type="text" name="disqualification_reason" required minlength="5" placeholder="Disqualify reason..." class="w-32 rounded border border-gray-300 px-1.5 py-0.5 text-xs">
                                            <button type="submit" class="rounded bg-rose-700 px-2 py-1 text-xs font-semibold text-white hover:bg-rose-800">
                                                Disqualify
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.competitions.entries.reinstate', $entry) }}" method="POST" class="inline-flex items-center gap-1">
                                            @csrf
                                            @if ($isCompFrozen)
                                                <input type="text" name="reason" required minlength="5" placeholder="Audit reason..." class="w-28 rounded border border-gray-300 px-1.5 py-0.5 text-xs">
                                            @endif
                                            <button type="submit" class="rounded bg-slate-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-slate-700">
                                                Reinstate
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No competition entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $entries->links() }}</div>

    @if ($selectedCompetition && isset($auditLogs) && $auditLogs->isNotEmpty())
        <div class="mt-8 rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-3">Competition Audit Log</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 text-left font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-3 py-2">Time</th>
                            <th class="px-3 py-2">Actor</th>
                            <th class="px-3 py-2">Action</th>
                            <th class="px-3 py-2">Story</th>
                            <th class="px-3 py-2">Reason</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach ($auditLogs as $log)
                            <tr>
                                <td class="px-3 py-2 text-gray-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y, H:i') }}</td>
                                <td class="px-3 py-2 text-gray-700 dark:text-gray-300">{{ $log->actor?->name ?: ($log->actor?->username ?: 'System') }}</td>
                                <td class="px-3 py-2 font-semibold text-gray-900 dark:text-white">{{ $log->action }}</td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ $log->entry?->post?->title ?? '—' }}</td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ $log->reason ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
