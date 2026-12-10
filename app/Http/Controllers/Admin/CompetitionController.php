<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Competition;
use App\Models\CompetitionAuditLog;
use App\Models\CompetitionEntry;
use App\Models\Post;
use App\Services\HtmlSanitizerService;
use App\Services\RankingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompetitionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $competitions = Competition::query()
            ->with('category')
            ->withCount([
                'entries as total_entries_count',
                'entries as pending_entries_count' => fn ($q) => $q->where('status', 'pending'),
                'entries as approved_entries_count' => fn ($q) => $q->where('status', 'approved'),
                'entries as winners_count' => fn ($q) => $q->where('status', 'approved')->where('is_winner', true),
            ])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.competitions.index', [
            'title' => 'Competitions',
            'competitions' => $competitions,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.competitions.create', [
            'title' => 'Create Competition',
            'categories' => Category::where('parent_id', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, HtmlSanitizerService $sanitizer): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'badge_text' => 'nullable|string|max:100',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('parent_id', 0)),
            ],
            'description' => 'nullable|string|max:5000',
            'rules' => 'nullable|string',
            'prize_pool' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => $request->filled('start_date') ? 'nullable|date|after_or_equal:start_date' : 'nullable|date',
            'status' => 'required|in:upcoming,live,closed,completed',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $this->uploadCover($request->file('cover_image'));
        }

        Competition::create([
            'title' => trim($validated['title']),
            'slug' => Competition::generateUniqueSlug($validated['title']),
            'badge_text' => $validated['badge_text'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'rules' => $sanitizer->sanitizeRichText($validated['rules'] ?? null),
            'prize_pool' => $validated['prize_pool'] ?? null,
            'cover_image' => $coverPath,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.competitions.index')->with('success', 'Competition created successfully.');
    }

    public function edit(Competition $competition): View
    {
        return view('admin.competitions.edit', [
            'title' => 'Edit Competition',
            'competition' => $competition,
            'categories' => Category::where('parent_id', 0)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Competition $competition, HtmlSanitizerService $sanitizer): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'badge_text' => 'nullable|string|max:100',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('parent_id', 0)),
            ],
            'description' => 'nullable|string|max:5000',
            'rules' => 'nullable|string',
            'prize_pool' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => $request->filled('start_date') ? 'nullable|date|after_or_equal:start_date' : 'nullable|date',
            'status' => 'required|in:upcoming,live,closed,completed',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);

        $coverPath = $competition->cover_image;
        if ($request->hasFile('cover_image')) {
            $newCover = $this->uploadCover($request->file('cover_image'));
            if ($coverPath && File::exists(public_path($coverPath))) {
                File::delete(public_path($coverPath));
            }
            $coverPath = $newCover;
        }

        $competition->update([
            'title' => trim($validated['title']),
            'slug' => Competition::generateUniqueSlug($validated['title'], $competition->id),
            'badge_text' => $validated['badge_text'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'rules' => $sanitizer->sanitizeRichText($validated['rules'] ?? null),
            'prize_pool' => $validated['prize_pool'] ?? null,
            'cover_image' => $coverPath,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.competitions.index')->with('success', 'Competition updated successfully.');
    }

    public function destroy(Competition $competition): RedirectResponse
    {
        $hasProtectedEntries = $competition->entries()
            ->where(function ($q) {
                $q->where('status', 'approved')
                  ->orWhere('is_winner', true);
            })
            ->exists();

        if ($hasProtectedEntries) {
            return back()->with('error', 'Cannot delete this competition because it has approved entries or announced winners.');
        }

        if ($competition->cover_image && File::exists(public_path($competition->cover_image))) {
            File::delete(public_path($competition->cover_image));
        }

        $competition->delete();

        return redirect()->route('admin.competitions.index')->with('success', 'Competition deleted.');
    }

    public function entries(Request $request, RankingService $rankingService): View
    {
        $status = $request->query('status', 'pending');
        $competitionId = $request->query('competition_id');

        $entries = CompetitionEntry::query()
            ->with(['competition', 'post', 'author', 'disqualifiedBy'])
            ->when($status === 'winners', fn ($q) => $q->where('status', 'approved')->where('is_disqualified', false)->where('is_winner', true))
            ->when($status === 'disqualified', fn ($q) => $q->where('is_disqualified', true))
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), fn ($q) => $q->where('status', $status))
            ->when($competitionId, fn ($q) => $q->where('competition_id', (int) $competitionId))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $selectedCompetition = $competitionId ? Competition::with('frozenBy')->find((int) $competitionId) : null;

        $leaderboardMap = collect();
        $competitionIds = $entries->getCollection()->pluck('competition_id')->unique()->filter();
        if ($selectedCompetition && !$competitionIds->contains($selectedCompetition->id)) {
            $competitionIds->push($selectedCompetition->id);
        }

        foreach (Competition::whereIn('id', $competitionIds)->get() as $comp) {
            foreach ($rankingService->getCompetitionLeaderboard($comp) as $row) {
                $leaderboardMap->put($row->entry->id, $row);
            }
        }

        $auditLogs = $selectedCompetition
            ? CompetitionAuditLog::where('competition_id', $selectedCompetition->id)
                ->with(['actor', 'entry.post'])
                ->orderByDesc('id')
                ->take(20)
                ->get()
            : collect();

        return view('admin.competitions.entries', [
            'title' => 'Competition Entry Requests',
            'entries' => $entries,
            'status' => $status,
            'competitions' => Competition::orderBy('title')->get(),
            'competitionId' => $competitionId,
            'selectedCompetition' => $selectedCompetition,
            'leaderboardMap' => $leaderboardMap,
            'auditLogs' => $auditLogs,
        ]);
    }

    public function approveEntry(Request $request, CompetitionEntry $entry): RedirectResponse
    {
        $entry->loadMissing(['competition', 'post']);
        $competition = $entry->competition;
        $post = $entry->post;

        if (!$competition || !$competition->category_id) {
            return back()->with('error', 'Cannot approve entry: competition does not have a valid category assigned.');
        }

        if (!$post || !Post::visibleOnWebsite()->where('id', $post->id)->exists()) {
            return back()->with('error', 'Cannot approve entry: story is no longer published or visible on the website.');
        }

        if ((int) $post->category_id !== (int) $competition->category_id) {
            return back()->with('error', 'Cannot approve entry: story category does not match the competition category.');
        }

        $entry->update([
            'status' => 'approved',
            'admin_note' => $request->input('admin_note'),
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Competition entry approved.');
    }

    public function rejectEntry(Request $request, CompetitionEntry $entry): RedirectResponse
    {
        $entry->update([
            'status' => 'rejected',
            'is_winner' => false,
            'winner_rank' => null,
            'winner_title' => null,
            'admin_note' => $request->input('admin_note'),
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Competition entry rejected.');
    }

    public function toggleWinner(Request $request, CompetitionEntry $entry, RankingService $rankingService): RedirectResponse
    {
        $validated = $request->validate([
            'is_winner' => 'required|boolean',
            'winner_rank' => 'nullable|integer|in:1,2,3',
            'winner_title' => 'nullable|string|max:100',
            'override_reason' => 'nullable|string|max:1000',
        ]);

        if ($entry->status !== 'approved') {
            return back()->with('error', 'Only approved entries can be marked as winners.');
        }

        if ($entry->is_disqualified) {
            return back()->with('error', 'Disqualified entries cannot be selected as winners.');
        }

        $isWinner = (bool) $validated['is_winner'];
        $rank = $isWinner ? (int) ($validated['winner_rank'] ?? 1) : null;
        $overrideReason = trim(strip_tags((string) ($validated['override_reason'] ?? '')));

        $errorMessage = DB::transaction(function () use ($entry, $isWinner, $rank, $validated, $overrideReason, $rankingService) {
            $lockedEntry = CompetitionEntry::where('id', $entry->id)->lockForUpdate()->firstOrFail();
            $competition = Competition::where('id', $lockedEntry->competition_id)->lockForUpdate()->firstOrFail();

            if ($lockedEntry->status !== 'approved') {
                return 'Only approved entries can be marked as winners.';
            }

            if ($lockedEntry->is_disqualified) {
                return 'Disqualified entries cannot be selected as winners.';
            }

            $isFrozen = $competition->isFrozen();
            if ($isFrozen && mb_strlen($overrideReason) < 5) {
                return 'Competition rankings are frozen. A mandatory audit reason (at least 5 characters) is required for post-freeze winner changes.';
            }

            if ($isWinner) {
                $leaderboard = $rankingService->getCompetitionLeaderboard($competition);
                $rankedRow = $leaderboard->firstWhere('entry.id', $lockedEntry->id);

                if (!$rankedRow || $rankedRow->rank > 3) {
                    return 'Only eligible Top 3 leaderboard entries can be selected as official winners.';
                }

                $rankTaken = CompetitionEntry::query()
                    ->where('competition_id', $lockedEntry->competition_id)
                    ->where('id', '!=', $lockedEntry->id)
                    ->where('status', 'approved')
                    ->where('is_disqualified', false)
                    ->where('is_winner', true)
                    ->where('winner_rank', $rank)
                    ->lockForUpdate()
                    ->exists();

                if ($rankTaken) {
                    return "Rank #{$rank} is already assigned to another winner in this competition.";
                }
            }

            $previousValues = [
                'is_winner' => (bool) $lockedEntry->is_winner,
                'winner_rank' => $lockedEntry->winner_rank,
                'winner_title' => $lockedEntry->winner_title,
            ];

            $newValues = [
                'is_winner' => $isWinner,
                'winner_rank' => $rank,
                'winner_title' => $isWinner ? ($validated['winner_title'] ?? 'Winner') : null,
            ];

            $lockedEntry->update($newValues);

            CompetitionAuditLog::create([
                'competition_id' => $competition->id,
                'competition_entry_id' => $lockedEntry->id,
                'user_id' => Auth::id(),
                'action' => $isFrozen
                    ? ($isWinner ? 'post_freeze_winner_override' : 'post_freeze_winner_removed')
                    : ($isWinner ? 'winner_selected' : 'winner_removed'),
                'previous_values' => $previousValues,
                'new_values' => $newValues,
                'reason' => $overrideReason !== '' ? $overrideReason : null,
                'created_at' => now(),
            ]);

            return null;
        });

        if ($errorMessage !== null) {
            return back()->with('error', $errorMessage);
        }

        return back()->with('success', $isWinner ? 'Entry marked as competition winner.' : 'Winner status removed.');
    }

    public function disqualifyEntry(Request $request, CompetitionEntry $entry): RedirectResponse
    {
        $request->merge([
            'disqualification_reason' => trim(strip_tags((string) $request->input('disqualification_reason'))),
        ]);

        $validated = $request->validate([
            'disqualification_reason' => 'required|string|min:5|max:1000',
        ]);

        DB::transaction(function () use ($entry, $validated) {
            $lockedEntry = CompetitionEntry::where('id', $entry->id)->lockForUpdate()->firstOrFail();

            $previousValues = [
                'is_disqualified' => (bool) $lockedEntry->is_disqualified,
                'is_winner' => (bool) $lockedEntry->is_winner,
                'winner_rank' => $lockedEntry->winner_rank,
                'winner_title' => $lockedEntry->winner_title,
            ];

            $lockedEntry->update([
                'is_disqualified' => true,
                'disqualification_reason' => $validated['disqualification_reason'],
                'disqualified_by' => Auth::id(),
                'disqualified_at' => now(),
                'is_winner' => false,
                'winner_rank' => null,
                'winner_title' => null,
            ]);

            CompetitionAuditLog::create([
                'competition_id' => $lockedEntry->competition_id,
                'competition_entry_id' => $lockedEntry->id,
                'user_id' => Auth::id(),
                'action' => 'entry_disqualified',
                'previous_values' => $previousValues,
                'new_values' => [
                    'is_disqualified' => true,
                    'is_winner' => false,
                    'winner_rank' => null,
                ],
                'reason' => $validated['disqualification_reason'],
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Competition entry disqualified and leaderboard updated.');
    }

    public function reinstateEntry(Request $request, CompetitionEntry $entry): RedirectResponse
    {
        $reason = trim(strip_tags((string) $request->input('reason', '')));

        $errorMessage = DB::transaction(function () use ($entry, $reason) {
            $lockedEntry = CompetitionEntry::where('id', $entry->id)->lockForUpdate()->firstOrFail();
            $competition = Competition::where('id', $lockedEntry->competition_id)->lockForUpdate()->firstOrFail();

            if ($competition->isFrozen() && mb_strlen($reason) < 5) {
                return 'Competition rankings are frozen. A mandatory audit reason (at least 5 characters) is required to reinstate an entry.';
            }

            $previousValues = [
                'is_disqualified' => (bool) $lockedEntry->is_disqualified,
                'disqualification_reason' => $lockedEntry->disqualification_reason,
            ];

            $lockedEntry->update([
                'is_disqualified' => false,
                'disqualification_reason' => null,
                'disqualified_by' => null,
                'disqualified_at' => null,
            ]);

            CompetitionAuditLog::create([
                'competition_id' => $competition->id,
                'competition_entry_id' => $lockedEntry->id,
                'user_id' => Auth::id(),
                'action' => 'entry_reinstated',
                'previous_values' => $previousValues,
                'new_values' => ['is_disqualified' => false],
                'reason' => $reason !== '' ? $reason : null,
                'created_at' => now(),
            ]);

            return null;
        });

        if ($errorMessage !== null) {
            return back()->with('error', $errorMessage);
        }

        return back()->with('success', 'Competition entry reinstated.');
    }

    public function freeze(Request $request, Competition $competition, RankingService $rankingService): RedirectResponse
    {
        $reason = trim(strip_tags((string) $request->input('reason', '')));

        $errorMessage = DB::transaction(function () use ($competition, $reason, $rankingService) {
            $lockedCompetition = Competition::where('id', $competition->id)->lockForUpdate()->firstOrFail();

            if ($lockedCompetition->isFrozen()) {
                return 'Competition rankings are already frozen.';
            }

            $leaderboard = $rankingService->getCompetitionLeaderboard($lockedCompetition);

            foreach ($leaderboard as $row) {
                CompetitionEntry::where('id', $row->entry->id)->update([
                    'frozen_rank' => $row->rank,
                    'frozen_score' => $row->final_score,
                    'frozen_views' => $row->raw_views,
                    'frozen_comments' => $row->raw_comments,
                    'frozen_reactions' => $row->raw_reactions,
                ]);
            }

            $previousStatus = $lockedCompetition->status;
            $newStatus = in_array($lockedCompetition->status, ['live', 'upcoming'], true)
                ? 'closed'
                : $lockedCompetition->status;

            $lockedCompetition->update([
                'frozen_at' => now(),
                'frozen_by' => Auth::id(),
                'status' => $newStatus,
            ]);

            CompetitionAuditLog::create([
                'competition_id' => $lockedCompetition->id,
                'competition_entry_id' => null,
                'user_id' => Auth::id(),
                'action' => 'competition_frozen',
                'previous_values' => ['status' => $previousStatus, 'frozen_at' => null],
                'new_values' => [
                    'status' => $newStatus,
                    'frozen_at' => $lockedCompetition->frozen_at->toIso8601String(),
                    'ranked_entries' => $leaderboard->count(),
                ],
                'reason' => $reason !== '' ? $reason : 'Official competition rankings frozen.',
                'created_at' => now(),
            ]);

            return null;
        });

        if ($errorMessage !== null) {
            return back()->with('error', $errorMessage);
        }

        return back()->with('success', 'Competition rankings have been officially frozen.');
    }

    protected function uploadCover($file): string
    {
        $dir = public_path('uploads/competitions');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/competitions/' . $filename;
    }
}
