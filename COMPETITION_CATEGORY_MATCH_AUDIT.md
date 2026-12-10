# Competition Category Matching – Read-Only Audit

**Project:** `D:\xampp-8.2\htdocs\novel-project`  
**Audit Mode:** Read-Only Inspection (no code, schema, or database changes)  
**Date:** 2026-12-10  

---

## 1. Current Implementation & Affected Files

| Area | File & Line Numbers | Current Behavior |
|---|---|---|
| Competition Model | `app/Models/Competition.php:16, 51-54` | `category_id` is `$fillable`; `category(): BelongsTo` links to `Category`. |
| Post Model | `app/Models/Post.php:28-29, 71-79` | `category_id` (parent category) and `subcategory_id` (child category) with `category()` and `subcategory()` relationships. |
| Admin Competition Form & Validation | `app/Http/Controllers/Admin/CompetitionController.php:50, 59, 97, 106` | `create()`/`edit()` list `Category::where('parent_id', 0)`. `store()`/`update()` validate `'category_id' => 'nullable|integer|exists:categories,id'`. |
| Frontend Routes | `routes/web.php:339-340` | `GET /competition-entry-request` (`competitions.entry_request`) and `POST /competition-entry-request` (`competitions.entry_request.store`), behind `auth` + `active` middleware. |
| Frontend Entry Form Controller | `app/Http/Controllers/CompetitionFrontendController.php:83-107` | `entryRequestForm()` loads all `live`/`upcoming` competitions and all visible `$myPosts` belonging to `Auth::id()`. |
| Frontend Entry Form View | `resources/views/pages/frontend/competitions/entry-request.blade.php:29-54` | Plain `<select name="competition_id">` and `<select name="post_id">` showing titles only; no category badge or client-side category filtering. |
| Entry Submission Handler | `app/Http/Controllers/CompetitionFrontendController.php:109-159` | `submitEntryRequest()` checks (L134–136): `if ($competition->category_id && (int) $post->category_id !== (int) $competition->category_id)` and redirects back with `'error'`. |
| Admin Approval Handler | `app/Http/Controllers/Admin/CompetitionController.php:213-223` | `approveEntry()` updates `status = 'approved'`, `reviewed_by`, `reviewed_at` with **no** category match check. |
| Leaderboard Eligibility | `app/Services/RankingService.php:309-319` | `getCompetitionLeaderboard()` filters `status = 'approved'`, `is_disqualified = false`, and `post->visibleOnWebsite()`, with **no** category match check. |
| Existing Tests | `tests/Feature/AdminCompetitionsHardeningTest.php:117-168` | Verifies `submitEntryRequest()` rejects a Thriller story submitted to a Romance competition (`category_id` mismatch). |

---

## 2. Database Records Check (Read-Only)

Inspected `competitions` and `competition_entries` in `novelproject`:
- **Competition `#1`** (`Tamil Novel Writing Competition 2026`, `category_id = 9`, `status = closed`):
  - **Entry `#1`** (`status = approved`): Post `#11` (`category_id = 9`, `subcategory_id = 10`) → **Exact Match (`OK`)**
  - **Entry `#2`** (`status = approved`): Post `#17` (`category_id = 9`, `subcategory_id = NULL`) → **Exact Match (`OK`)**
- **Result:** **0 existing approved entries** have a category mismatch.

---

## 3. Assessment Against Requirements

1. **Is category matching already enforced?**
   - **Yes, at submission time (`submitEntryRequest()`, L134–136)** when `$competition->category_id` is non-null.
   - Direct HTTP `POST /competition-entry-request` requests **cannot bypass** this check when the competition has a `category_id`.
2. **Are category IDs compared correctly & how are subcategories handled?**
   - `(int) $post->category_id !== (int) $competition->category_id` compares integer parent category IDs directly.
   - Subcategories (`posts.subcategory_id`) are **not** treated as equivalent to parent categories. Note that in `Admin\CompetitionController::store()`/`update()`, `category_id` does not explicitly enforce `parent_id = 0` on direct requests (though the Admin UI only lists `parent_id = 0`).
3. **Identified Gaps:**
   - **Gap 1 — Nullable `competition.category_id`:** Because `category_id` is `nullable`, any competition created without a category (`category_id = NULL`) bypasses category matching (`if ($competition->category_id ...)` evaluates false). If the business rule requires *every* competition to enforce a category, `category_id` should be required (or explicitly handled), and validated as a top-level category (`parent_id = 0`).
   - **Gap 2 — Post-Submission Category Edits Not Checked on `approveEntry()`:** If an author edits their story's `category_id` (or Admin edits the competition's `category_id`) *after* submitting a `pending` entry, `Admin\CompetitionController::approveEntry()` (`L213-223`) approves it without verifying `(int) $post->category_id === (int) $competition->category_id`.
   - **Gap 3 — Leaderboard Does Not Re-verify Category Match:** `RankingService::getCompetitionLeaderboard()` (`L310-319`) does not check `(int) $entry->post->category_id === (int) $competition->category_id`, so a post whose category is edited after approval would still rank.
   - **Gap 4 — Frontend UX (`entry-request.blade.php`):** The form lists all user stories without showing each competition's required category or filtering/disabling mismatched stories in the dropdown, so users only discover mismatches after submitting.

---

## 4. Recommended Minimal Implementation (Pending Approval)

1. **Frontend Entry Request UX (`CompetitionFrontendController::entryRequestForm()` & `entry-request.blade.php`):**
   - Eager-load `category` on `$liveCompetitions` and `$myPosts`.
   - Show the competition's required category in the competition dropdown and filter/annotate `$myPosts` in the story dropdown so only matching-category stories are selectable for the chosen competition (while keeping server-side enforcement authoritative).
2. **Backend Approval Guard (`Admin\CompetitionController::approveEntry()`):**
   - Before approving, load `$entry->loadMissing(['competition', 'post'])` and reject with an error if `$competition->category_id && (int) $entry->post?->category_id !== (int) $competition->category_id`.
3. **Leaderboard Consistency (`RankingService::getCompetitionLeaderboard()`):**
   - In the live leaderboard query (when `!$competition->isFrozen()` and `$competition->category_id` is set), add `->whereHas('post', fn ($q) => $q->visibleOnWebsite()->where('category_id', $competition->category_id))`.
4. **Admin Competition `category_id` Validation (`Admin\CompetitionController::store()` / `update()`):**
   - Validate that `category_id` (when provided, or required if desired) belongs to a top-level category (`parent_id = 0`). *(Ask/confirm whether `category_id` should remain optional for "open" competitions or become mandatory.)*
5. **Regression Tests (`AdminCompetitionsHardeningTest` or dedicated test):**
   - Test `submitEntryRequest()` rejects mismatched category, `approveEntry()` blocks approving a post whose category no longer matches, `getCompetitionLeaderboard()` excludes mismatched posts, and frontend form exposes competition/post category metadata cleanly.
