# Competition Module — Read-Only Audit & Unlimited Prize Configuration Impact Analysis

**Project:** Tamil Novels Hub (`D:\xampp-8.2\htdocs\novel-project`)  
**Framework:** Laravel 12  
**Audit Mode:** Strictly Read-Only (zero source, database, migration, or configuration changes made)  
**Date:** 2026-12-11

---

## 1. Executive Summary

- **Existing Competition Tests:** All **5** competition feature test suites passed (**15 passed, 193 assertions**, `1.79s`):
  - `AdminCompetitionsHardeningTest.php`
  - `CompetitionCategoryMatchingTest.php`
  - `CompetitionLeaderboardTest.php`
  - `CompetitionRestrictedWinnerFlowTest.php`
  - `Phase4CompetitionsAndDiscussionsTest.php`
- **Verified Live Data:** Local DB contains `1` frozen competition (`id = 1`, `"Tamil Novel Writing Competition 2026"`, `prize_pool = "10000"`, `status = "closed"`, `frozen_at = 2026-12-08 11:58:15`, `entries_count = 2`, `winners_count = 2`).
- **Core Architectural Finding (`P0`):**
  1. Prizes are currently stored only as a single free-text `competitions.prize_pool` string (`varchar(100)`), with **no per-position prize table**.
  2. Winner selection is **hardcoded to Top 3** in `Admin\CompetitionController::toggleWinner()` (`in:1,2,3`, `$rankedRow->rank > 3`) and `admin/competitions/entries.blade.php` (`$isTopThree`, `[1, 2, 3]`).
  3. `Admin\CompetitionController::freeze()` snapshots `frozen_rank`, `frozen_score`, `frozen_views`, `frozen_comments`, `frozen_reactions` onto `competition_entries`, **but does NOT snapshot any prize title, prize amount, currency, or prize position**.
  4. **Recommended Solution:** Introduce a separate live `competition_prizes` table AND immutable frozen prize snapshot columns/table (`frozen_prize_position`, `frozen_prize_title`, `frozen_prize_amount`, `frozen_prize_currency` on `competition_entries`), so editing or deleting live `competition_prizes` after freeze **never alters** frozen winner results or historical prize payouts.

---

## 2. Existing Architecture & Verified Current Behaviour

### Verified Existing Behaviour
1. **Competition Creation & Editing:** `Admin\CompetitionController::store()` / `update()` validate `prize_pool` (`nullable|string|max:100`), mandatory parent `category_id`, `start_date`, `end_date`, `status` (`upcoming|live|closed|completed`), and `cover_image`.
2. **Leaderboard Scoring & Eligibility:** `RankingService::getCompetitionLeaderboard()` computes normalized weighted scores (`Views 60%`, `Comments 20%`, `Reactions 20%`) across `approved`, non-disqualified entries whose `post` satisfies `Post::visibleOnWebsite()` and matches `competition.category_id`. Tie-breaking order: `final_score_precise DESC`, `raw_views DESC`, `raw_comments DESC`, `raw_reactions DESC`, `post.id ASC`.
3. **Freeze Snapshot:** `Admin\CompetitionController::freeze()` locks the competition, writes `frozen_rank`, `frozen_score`, `frozen_views`, `frozen_comments`, `frozen_reactions` on `competition_entries`, sets `competitions.frozen_at` and `frozen_by`, transitions `live`/`upcoming` -> `closed`, and logs `competition_frozen` to `competition_audit_logs`.
4. **Frozen Retrieval:** When `$competition->isFrozen()` is true, `RankingService::getCompetitionLeaderboard()` delegates to `buildFrozenCompetitionLeaderboard()`, reading `frozen_views`, `frozen_comments`, `frozen_reactions`, and `frozen_score` rather than live post metrics.

---

## 3. Database & Migration Findings

Inspected migrations:
- `database/migrations/2026_12_08_000003_create_competitions_and_discussions_tables.php`
- `database/migrations/2026_12_08_000005_add_winner_freeze_and_disqualification_to_competitions.php`

| Table | Relevant Existing Columns | Constraints / Findings |
|---|---|---|
| `competitions` | `id`, `title`, `slug` (unique), `prize_pool` (`string(100)`), `category_id`, `status`, `frozen_at` (`timestamp`, indexed), `frozen_by` (`FK -> users`) | **P0 Gap:** `prize_pool` is an unstructured string; no currency column; no structured prize tiers. |
| `competition_entries` | `id`, `competition_id` (`FK`), `post_id` (`FK`), `user_id` (`FK`), `status`, `is_winner` (`bool`), `winner_rank` (`unsignedTinyInteger`), `winner_title` (`string(100)`), `is_disqualified`, `disqualification_reason`, `disqualified_by`, `disqualified_at`, `frozen_rank` (`unsignedInteger`), `frozen_score` (`decimal(6,1)`), `frozen_views`, `frozen_comments`, `frozen_reactions` | **P1 Note:** `winner_rank` is `unsignedTinyInteger` (max `255`); if >255 prizes ever needed, widen to `unsignedInteger` (matching `frozen_rank`). **P0 Gap:** Missing frozen prize snapshot columns (`frozen_prize_position`, `frozen_prize_title`, `frozen_prize_amount`, `frozen_prize_currency`). |
| `competition_audit_logs` | `id`, `competition_id` (`FK`), `competition_entry_id` (`FK nullable`), `user_id` (`FK nullable`), `action` (`string(60)`, indexed), `previous_values` (`json`), `new_values` (`json`), `reason` (`text`), `created_at` | **Ready:** Existing schema already supports any prize configuration & override audit events (`action` <= 60 chars, JSON before/after payloads, `reason`, `user_id`). |

---

## 4. Controllers, Services & Models

- **`app/Models/Competition.php`:** Has `fillable` including `prize_pool`, `frozen_at`, `frozen_by`; `isFrozen(): bool`; `entries()`, `approvedEntries()`, `winners()`, `auditLogs()`, `frozenBy()`. No model observers; no prize relationship yet.
- **`app/Models/CompetitionEntry.php`:** Casts `is_winner`, `is_disqualified`, `winner_rank` (`integer`), `frozen_rank` (`integer`), `frozen_score` (`float`), `frozen_views/comments/reactions` (`integer`).
- **`app/Models/CompetitionAuditLog.php`:** Append-only (`UPDATED_AT = null`), casts `previous_values` and `new_values` as arrays.
- **`app/Http/Controllers/Admin/CompetitionController.php`:**
  - `store()` (lines 56–96) & `update()` (lines 107–150): No prize position handling; **P1 Gap:** `update()` does not restrict or audit prize changes when `$competition->isFrozen()`.
  - `toggleWinner()` (lines 266–362): Hardcodes `'winner_rank' => 'nullable|integer|in:1,2,3'` (line 270) and `$rankedRow->rank > 3` (line 308).
  - `disqualifyEntry()` (lines 364–411): **P1 Gap:** Does not distinguish pre-freeze vs `post_freeze_disqualification` action in audit log (though 5-char reason is always required).
  - `freeze()` (lines 458–515): Snapshots rank/score/VCR onto `competition_entries` but does not snapshot prizes.
- **`app/Http/Controllers/CompetitionFrontendController.php`:** `show()` (lines 58–77) and `winners()` (lines 163–177) query `is_winner = true` ordered by `winner_rank`, displaying `winner_rank`, `winner_title`, and `competition->prize_pool`.

---

## 5. Admin & Frontend Views

- **`resources/views/admin/competitions/create.blade.php` & `edit.blade.php`:** Single `prize_pool` text input; no dynamic Prize Positions repeater (`Add Prize` / `Remove Prize`, position, title, amount, currency, live total).
- **`resources/views/admin/competitions/entries.blade.php`:**
  - Lines 117 & 173: `$isTopThree` highlights and gates the `Mark Winner` form (`[1, 2, 3]` dropdown at line 178, `"Outside Top 3"` badge at line 192).
- **`resources/views/pages/frontend/competitions/show.blade.php` (lines 39, 58–71), `winners.blade.php` (lines 23–36), and `resources/views/welcome.blade.php` (Competition Winners section):** Display `winner_rank`, `winner_title`, and `competition->prize_pool`, not individual frozen/configured prize amounts.

---

## 6. Existing Top 3 Restriction Analysis

1. **Backend Validation (`CompetitionController::toggleWinner`, line 270):** `'winner_rank' => 'nullable|integer|in:1,2,3'` rejects rank 4+.
2. **Backend Eligibility (`CompetitionController::toggleWinner`, line 308):** `if (!$rankedRow || $rankedRow->rank > 3)` blocks any leaderboard rank > 3 from being marked as a winner.
3. **Admin Blade UI (`entries.blade.php`, lines 173–194):** Hardcodes `$isTopThree` and `@foreach ([1, 2, 3] as $rOpt)`.

**Proposed Replacement:**
- Query configured prizes count `$maxWinners = $competition->prizes()->count()` (or `0` if none configured; default `3` created on new competitions).
- Replace `in:1,2,3` with `integer|min:1|max:{$maxWinners}` and `Rule::exists('competition_prizes', 'position')->where('competition_id', $competition->id)`.
- Replace `$rankedRow->rank > 3` with `$rankedRow->rank > $maxWinners`.
- When an entry inside Top `$maxWinners` is disqualified, `RankingService::getCompetitionLeaderboard()` automatically recalculates ranks and promotes rank `$maxWinners + 1` into eligible Top `$maxWinners`!

---

## 7. Freeze & Prize Snapshot Immutability Analysis

### P0 Gap Identified
Currently, if `competition_prizes` were joined dynamically by `winner_rank` on `show()`/`winners()`/`welcome.blade.php`, then editing or deleting a prize row in `competition_prizes` after freeze would **retroactively corrupt** historical winners' prizes.

### Recommended Architecture (Live Config vs. Immutable Frozen Snapshot)
1. **Live Configuration Table (`competition_prizes`):** Mutable pre-freeze (and editable post-freeze ONLY for future/config reference, with mandatory audit log + reason if frozen).
2. **Immutable Snapshot Columns on `competition_entries` (populated during `freeze()`):**
   - `frozen_prize_position` (`unsignedInteger`, nullable)
   - `frozen_prize_title` (`string(120)`, nullable)
   - `frozen_prize_amount` (`decimal(12,2)`, nullable)
   - `frozen_prize_currency` (`string(10)`, nullable)
3. **Read Precedence Rule:**
   - When `$competition->isFrozen()` (or `frozen_prize_amount !== null`), all public & admin winner views MUST read `frozen_prize_*` from `competition_entries` — **never** joining live `competition_prizes`.
   - Any post-freeze administrative override to a frozen winner's prize requires a dedicated authorized override endpoint, a mandatory `override_reason` (`min:5`), and writes `post_freeze_prize_override` to `competition_audit_logs`.

---

## 8. Audit-Log Analysis

Existing `competition_audit_logs` (`action` `string(60)`, `previous_values` JSON, `new_values` JSON, `reason` text, `user_id`, `competition_id`, `competition_entry_id`) requires **NO schema changes** to support:
- `prize_position_added`
- `prize_position_updated`
- `prize_position_removed`
- `prize_config_updated_post_freeze` (requires mandatory reason)
- `competition_frozen` (includes prize snapshot summary in `new_values`)
- `post_freeze_prize_override` (requires mandatory reason)

---

## 9. Implementation Impact Matrix

| Area | Existing File / Table | Current Behaviour | Required Change | Risk |
|---|---|---|---|---|
| **Database** | `competitions`, `competition_entries`, `competition_audit_logs` | Single `prize_pool` string; no per-position prizes; no frozen prize snapshot columns | Add `competition_prizes` table; add `frozen_prize_position`, `frozen_prize_title`, `frozen_prize_amount`, `frozen_prize_currency` to `competition_entries`; widen `winner_rank` to `unsignedInteger` | **Medium** (must preserve `id=1` frozen competition) |
| **Model** | `app/Models/Competition.php`, `CompetitionEntry.php` | No prize relationship or frozen prize casts | Add `CompetitionPrize` model, `Competition::prizes()` `HasMany`, `Competition::maxWinnerPositions()`, `Competition::computedTotalPrizePool()`, and `frozen_prize_*` casts on `CompetitionEntry` | **Low** |
| **Controller** | `app/Http/Controllers/Admin/CompetitionController.php` | `store()`/`update()` save `prize_pool` string; `toggleWinner()` hardcodes `in:1,2,3` & `rank > 3`; `freeze()` skips prize snapshot | Validate & sync `prizes[]` (default 3 on create), block duplicate positions & negative amounts, require audit reason if editing prizes post-freeze, generalize `toggleWinner()` to `$maxWinners`, snapshot prizes in `freeze()`, add `overrideFrozenPrize()` | **High** (core immutability & backward compatibility) |
| **Service** | `app/Services/RankingService.php` | `getCompetitionLeaderboard()` computes VCR 60/20/20 & reads frozen snapshot | Keep scoring/tie-breaking 100% unchanged; optionally attach configured/frozen prize metadata for display | **Low** |
| **Admin View** | `admin/competitions/create.blade.php`, `edit.blade.php`, `entries.blade.php` | Create/Edit have single `prize_pool` input; Entries hardcodes `$isTopThree` & `[1, 2, 3]` | Add dynamic Prize Positions repeater (default 3 rows, Add/Remove, currency INR default, live total); update `entries.blade.php` to use `$maxWinners` and show frozen prize badge | **Medium** |
| **Frontend** | `welcome.blade.php`, `pages/frontend/competitions/show.blade.php`, `winners.blade.php` | Displays `winner_rank`, `winner_title`, and `competition->prize_pool` | Display `frozen_prize_*` (when frozen) or matched `competition_prizes` amount/title; fall back cleanly to legacy `prize_pool` for pre-existing competitions | **Low** |
| **Tests** | `CompetitionRestrictedWinnerFlowTest.php`, `AdminCompetitionsHardeningTest.php` | Tests assert Top 3 restriction & freeze behavior | Keep existing tests passing; add new `CompetitionUnlimitedPrizeTest.php` covering all 18 scenarios | **Low** |

---

## 10. Proposed Database Design

### New Table: `competition_prizes`
- `id` (`bigIncrements`)
- `competition_id` (`foreignId -> competitions.id`, `cascadeOnDelete`)
- `position` (`unsignedInteger`) — unique per competition: `unique(['competition_id', 'position'])`
- `title` (`string(120)`) — e.g., `"1st Prize"`, `"2nd Prize"`, `"3rd Prize"`
- `amount` (`decimal(12, 2)`) — `>= 0`
- `currency` (`string(10)`, default `'INR'`)
- `timestamps`

### Additive Columns on `competition_entries`
- `frozen_prize_position` (`unsignedInteger`, nullable)
- `frozen_prize_title` (`string(120)`, nullable)
- `frozen_prize_amount` (`decimal(12, 2)`, nullable)
- `frozen_prize_currency` (`string(10)`, nullable)
- Widen `winner_rank` from `unsignedTinyInteger` to `unsignedInteger` (nullable).

---

## 11. Proposed Implementation Sequence

1. **Additive Migration:** Create `competition_prizes` and add `frozen_prize_*` columns to `competition_entries` (no destructive changes to existing data).
2. **Models & Backfill-Safe Helpers:** Create `CompetitionPrize` model; add `prizes()` and frozen prize fallback accessors so existing frozen competition (`id = 1`) continues displaying cleanly.
3. **Admin Prize Configuration UI & Validation:** Update `CompetitionController::create/store/edit/update` and Create/Edit Blade views with 3 default prize rows, unlimited Add/Remove, INR default, duplicate position & negative amount validation, and post-freeze audit logging.
4. **Dynamic Winner Limit & Freeze Snapshot:** Update `toggleWinner()` (`1..$maxWinners`) and `entries.blade.php`, and update `freeze()` to snapshot `frozen_prize_*` onto `competition_entries`.
5. **Frontend Prize Display & Audit Override:** Update `show.blade.php`, `winners.blade.php`, and `welcome.blade.php` to show historical frozen prizes first, with legacy `prize_pool` fallback.
6. **Automated & Browser Verification:** Run all 18 new test cases + full PHPUnit suite + live Chrome DevTools verification.

---

## 12. Test Plan (18 Scenarios)

1. New competition defaults to 3 configurable prize positions.
2. Competition configured with 1 prize position allows max 1 official winner.
3. Competition configured with >3 prize positions (e.g. 5) allows 5 official winners.
4. Adding and removing prize positions before freeze succeeds and updates total prize pool.
5. Editing prize titles and amounts before freeze updates live configuration and total.
6. Duplicate rank/position numbers are rejected by validation.
7. Negative or non-numeric prize amounts are rejected by validation.
8. Selecting a winner at rank `N + 1` (beyond configured `N` positions) is rejected.
9. Disqualifying a winner in a 5-prize competition promotes rank 6 into eligible Top 5.
10. Freezing a competition snapshots `frozen_prize_position`, `frozen_prize_title`, `frozen_prize_amount`, and `frozen_prize_currency` onto `competition_entries`.
11. Editing live `competition_prizes` after freeze does **not** alter `frozen_prize_*` or frozen winner results.
12. Removing a prize from `competition_prizes` after freeze does **not** remove the winner's `frozen_prize_*`.
13. Historical winner views (`show`, `winners`, `welcome`) render `frozen_prize_*` accurately after live edits.
14. Authorized post-freeze prize override requires a mandatory reason (`>= 5` chars) and creates a `post_freeze_prize_override` audit log.
15. Unauthorized users (`author`, `user`, `moderator` without `manage_categories` / competition permission) receive `403`.
16. Existing pre-migration frozen competition (`id = 1`) remains unchanged and readable.
17. Existing 60/20/20 VCR leaderboard scoring and tie-breaking remain unchanged.
18. Landing Page `Competition Winners` section displays accurate historical prize amounts.

---

## 13. Risks, Backward Compatibility & Existing Frozen Data Preservation

- **Existing Frozen Competition (`id = 1`):** Already has `frozen_at = 2026-12-08 11:58:15`, `prize_pool = "10000"`, and `2` winners without `competition_prizes` rows or `frozen_prize_*` columns.
- **Preservation Strategy:**
  - Do **not** auto-modify `competitions.id = 1` or overwrite its `prize_pool` or `frozen_*` columns.
  - Keep `competitions.prize_pool` column intact for backward compatibility (syncing it from `SUM(competition_prizes.amount)` when `competition_prizes` are configured, and falling back to `competitions.prize_pool` when `frozen_prize_amount` and `competition_prizes` are absent).
  - Never allow `freeze()` to re-run on an already-frozen competition.

---

## 14. Open Questions & Blockers

1. **Post-Freeze Live Prize Edits Policy:** Should editing `competition_prizes` on an already-frozen competition be **blocked completely** (strictest immutability) or **allowed with mandatory audit reason** (updating only future/live config while `frozen_prize_*` stays untouched)? Both are supported by the proposed architecture; confirm preference before implementation.
2. **Legacy `prize_pool` Display Format:** When `competition_prizes` are configured, should `competitions.prize_pool` automatically store the formatted total (e.g. `"INR 15,000"`) for existing views/stats compatibility?
3. **Status:** Audit complete. **Awaiting user approval before implementing any changes.**
