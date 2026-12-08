# Competition Winner Selection – Restricted Top 3 Flow Audit

**Project:** `novel-project` (`D:\xampp-8.2\htdocs\novel-project`) — Laravel 12  
**Audit Mode:** Strict Read-Only Audit  
**Basis:** Inspection of `Admin\CompetitionController`, `Competition`, `CompetitionEntry`, `RankingService::getCompetitionLeaderboard()`, `2026_12_08_000003_create_competitions_and_discussions_tables.php`, `admin/competitions/entries.blade.php`, `pages/frontend/competitions/winners.blade.php`, and `AdminCompetitionsHardeningTest.php`.

---

## 1. Current Implementation

- **Winner Storage (`competition_entries`):**
  - `status` (`pending`, `approved`, `rejected`), `is_winner` (`boolean`, default `false`), `winner_rank` (`unsignedTinyInteger`, nullable), `winner_title` (`string 100`, nullable), `admin_note`, `reviewed_by`, `reviewed_at`.
- **Winner Selection (`Admin\CompetitionController::toggleWinner()`):**
  - Validates `is_winner` (`boolean`), `winner_rank` (`nullable|integer|min:1|max:50`), `winner_title` (`nullable|string|max:100`).
  - Requires `$entry->status === 'approved'`.
  - Uses `DB::transaction()` + `lockForUpdate()` to prevent duplicate `winner_rank` within the same competition.
  - Unselecting (`is_winner = 0`) clears `winner_rank = null` and `winner_title = null`.
  - **Gap:** Any approved entry can be marked as a winner regardless of its VCR leaderboard rank (`#4+` is not blocked), there is no `1..3` rank cap, no disqualification field/workflow, and no ranking freeze when a competition closes.
- **Competition Dates & Statuses (`Competition`):**
  - `status` (`live`, `upcoming`, `closed`, `completed`), `start_date`, `end_date`.
  - `submitEntryRequest()` blocks entries after `end_date` and for non-`live`/`upcoming` statuses, **but** closing/completing a competition does not freeze VCR leaderboard scores.
- **Leaderboard (`RankingService::getCompetitionLeaderboard()`):**
  - Dynamically calculates `Views (60%) + Comments (20%) + Reactions (20%)` across `approved` + `Post::visibleOnWebsite()` entries.
  - Does not currently filter disqualified entries or read frozen snapshots.
- **Audit Trail & Disqualification:** Neither exists in `competitions` or `competition_entries`.

---

## 2. Required Changes

1. **Leaderboard Disqualification Filtering:** Exclude disqualified entries (`is_disqualified = true`) from `RankingService::getCompetitionLeaderboard()` so the next eligible ranked entry automatically moves into Top 3.
2. **Restricted Top 3 Winner Approval:** Restrict `toggleWinner()` to entries currently ranked `#1`, `#2`, or `#3` on the competition's non-disqualified VCR leaderboard and restrict `winner_rank` to `1..3` (rejecting Rank `4+` server-side).
3. **Disqualification Action with Mandatory Reason:** Add an Admin endpoint to disqualify/reinstate an entry requiring a non-empty `disqualification_reason`, clearing `is_winner`/`winner_rank`/`winner_title` if disqualified.
4. **Official Close & Freeze:** Add an official freeze step when closing/completing a competition (recording `frozen_at`, `frozen_by`, and frozen score/rank snapshots on eligible entries) so post-close view/comment/reaction changes do not alter final standings.
5. **Post-Freeze Auditability:** Block normal edits to winners/rankings after freeze unless performed through an authorized, reason-required post-freeze override that writes an immutable record to `competition_audit_logs`.

---

## 3. Database Changes (Additive Migration)

1. **`competitions` table (add columns):**
   - `frozen_at` (`timestamp`, nullable, indexed)
   - `frozen_by` (`unsignedBigInteger`, nullable)
2. **`competition_entries` table (add columns):**
   - `is_disqualified` (`boolean`, default `false`, indexed)
   - `disqualification_reason` (`text`, nullable)
   - `disqualified_by` (`unsignedBigInteger`, nullable)
   - `disqualified_at` (`timestamp`, nullable)
   - Frozen snapshot columns (all nullable): `frozen_rank` (`unsignedSmallInteger`), `frozen_score` (`decimal(6,1)`), `frozen_views` (`unsignedBigInteger`), `frozen_comments` (`unsignedInteger`), `frozen_reactions` (`unsignedInteger`)
3. **New `competition_audit_logs` table:**
   - `id`, `competition_id` (FK cascade), `competition_entry_id` (nullable FK nullOnDelete), `user_id` (actor), `action` (`string 60`), `reason` (`text`), `metadata` (`json`, nullable), `created_at` (`timestamp`).

*(All changes are strictly additive; existing columns and data remain untouched.)*

---

## 4. Backend Authorization & Validation Plan

- **Middleware:** Keep all admin competition routes behind `['auth', 'admin', 'permission:manage_all_posts']`.
- **Winner Selection (`toggleWinner`):**
  - Validate `is_winner` (`boolean`), `winner_rank` (`nullable|integer|in:1,2,3`), `winner_title` (`nullable|string|max:100`).
  - Reject if `$lockedEntry->is_disqualified` is `true`.
  - Reject if competition is frozen (`$competition->frozen_at !== null`) unless using the authorized post-freeze override with mandatory `reason` (e.g. Admin role or `manage_all_posts` + logged audit entry).
  - Compute/read the competition's eligible leaderboard (`RankingService::getCompetitionLeaderboard($competition)`) and verify `$leaderboardEntry->rank <= 3` (rejecting Rank `4+` with error).
  - Preserve `DB::transaction()` + `lockForUpdate()` duplicate `winner_rank` protection.
- **Disqualification (`disqualifyEntry` / `reinstateEntry`):**
  - Require `disqualification_reason` (`required|string|min:5|max:1000`, sanitized via `trim(strip_tags(...))`).
  - Record `disqualified_by`, `disqualified_at`, clear any winner assignment, and write an audit log entry.
- **Freeze (`freeze` / status transition to `closed`/`completed`):**
  - Inside `DB::transaction()`, compute `getCompetitionLeaderboard($competition)` once, persist `frozen_rank`, `frozen_score`, `frozen_views`, `frozen_comments`, `frozen_reactions` on eligible entries, set `competitions.frozen_at = now()`, `frozen_by = Auth::id()`, and write an audit log entry.
- **Leaderboard Read (`RankingService::getCompetitionLeaderboard`):**
  - If `$competition->frozen_at !== null`, return the frozen snapshot ordered by `frozen_rank ASC` (excluding any entry later disqualified) instead of recomputing from live post metrics.

---

## 5. Admin UI Changes

- **`admin/competitions/entries.blade.php` (and optional competition leaderboard preview):**
  - Display each entry's current computed VCR **Rank (`#1`, `#2`, `#3`, `#4+`)** and **Final Score (`/ 100`)**.
  - Show `Mark Winner` controls **only** for eligible, non-disqualified entries in **Top 3** (`rank <= 3`) with rank selector `1..3`; display `"Outside Top 3 (Ineligible)"` badge for Rank `4+`.
  - Add a **Disqualify** form/action (requiring reason input) and **Reinstate** button, plus a **Disqualified** badge + reason display.
  - Show competition **Frozen** status badge (`frozen_at`), a **Freeze Final Rankings** action button, and a read-only **Audit Log** section when post-freeze actions exist.

---

## 6. Public Winners Page & Detail Page Behavior

- **`/competition-winners` (`winners.blade.php`) & `/competitions/{slug}` (`show.blade.php`):**
  - **Winners Section:** Continues showing officially approved winners (`status = 'approved'`, `is_winner = true`, `is_disqualified = false`, `Post::visibleOnWebsite()`), ordered by `winner_rank ASC`.
  - **Leaderboard Section (`show.blade.php`):** Excludes disqualified entries (`is_disqualified = true`), displays frozen standings once `frozen_at` is set (with a `"Final Frozen Rankings"` indicator and `frozen_at` timestamp), and preserves the VCR 60/20/20 breakdown.

---

## 7. Existing Data Compatibility

- Existing `competitions` rows have `frozen_at = null` (remain live/recalculable until officially frozen).
- Existing `competition_entries` rows default to `is_disqualified = false`.
- Existing manually assigned winners remain visible on `/competition-winners` and `/competitions/{slug}` without being auto-cleared by the migration.
- When `toggleWinner()` is invoked on future entries, Top 3 enforcement applies cleanly while historical winners remain intact.

---

## 8. Test Cases Required (Upon Approval)

1. Top 3 eligible entries (`#1`, `#2`, `#3`) can be approved as winners; Rank `#4+` is rejected server-side (`winner_rank` > 3 also rejected).
2. Disqualifying `#2` without a reason fails validation; disqualifying with a valid reason sets `is_disqualified = true`, clears winner if previously marked, and promotes `#4` into `#3` on the leaderboard so `#4` becomes eligible for Top 3 winner selection.
3. Duplicate `winner_rank` (`1..3`) within the same competition remains blocked under `lockForUpdate()`.
4. Closing/freezing a competition saves frozen rank/score snapshots; subsequent increases to `posts.pageviews`, comments, or reactions do not change the frozen leaderboard.
5. Direct winner mutation after freeze without authorized audit reason is blocked; authorized post-freeze override records a `competition_audit_logs` entry.
6. Non-authorized users (Authors without `manage_all_posts`) receive HTTP 403 on all winner, disqualification, and freeze endpoints.
7. Existing general `RankingService::getStoryRankings()` and `getWriterRankings()` remain unaffected.

---

## 9. Exact Files Expected to Change (If Approved)

1. `database/migrations/2026_12_08_000005_add_winner_freeze_and_disqualification_to_competitions.php` *(new)*
2. [app/Models/Competition.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/Competition.php)
3. [app/Models/CompetitionEntry.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/CompetitionEntry.php)
4. `app/Models/CompetitionAuditLog.php` *(new)*
5. [app/Services/RankingService.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Services/RankingService.php)
6. [app/Http/Controllers/Admin/CompetitionController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/CompetitionController.php)
7. [app/Http/Controllers/CompetitionFrontendController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/CompetitionFrontendController.php)
8. [routes/web.php](file:///d:/xampp-8.2/htdocs/novel-project/routes/web.php)
9. [resources/views/admin/competitions/entries.blade.php](file:///d:/xampp-8.2/htdocs/novel-project/resources/views/admin/competitions/entries.blade.php)
10. [resources/views/pages/frontend/competitions/show.blade.php](file:///d:/xampp-8.2/htdocs/novel-project/resources/views/pages/frontend/competitions/show.blade.php)
11. `tests/Feature/CompetitionRestrictedWinnerFlowTest.php` *(new)*
