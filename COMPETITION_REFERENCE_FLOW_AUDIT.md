# Competition Module – Reference Flow Comparison Audit

**Project:** `novel-project` (`D:\xampp-8.2\htdocs\novel-project`) — Laravel 12  
**Audit Mode:** Strict Read-Only Audit  
**Reference:** Tamil Novels Hub Competition Flow (banner/title, badge, prize pool, participants, description/rules, dates, entry submission, 60/20/20 competition leaderboard, score breakdown, score out of 100, rank & winner display).

---

## 1. Feature-by-Feature Comparison

| # | Reference Feature | Classification | Existing Laravel Implementation & Notes |
|---|---|---|---|
| 1 | Competition banner and title | **Partially implemented** | `competitions.title` and `competitions.cover_image` exist in [Competition.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/Competition.php) and Admin CRUD, **but** [competitions/show.blade.php](file:///d:/xampp-8.2/htdocs/novel-project/resources/views/pages/frontend/competitions/show.blade.php#L16-L40) renders only a gradient hero box and does not display `$competition->cover_image`. |
| 2 | Badge / tagline | **Already implemented** | `competitions.badge_text` is stored and rendered (`$competition->badge_text ?: ucfirst($competition->status)`) in `show.blade.php`. |
| 3 | Prize pool and participant count | **Already implemented** | `competitions.prize_pool` and `participants_count` (counting `approved` entries; `show()` also filters `Post::visibleOnWebsite()`, whereas `index()` and `HomePageController` count `status = 'approved'` without `visibleOnWebsite()`). |
| 4 | Description and rules | **Already implemented** | `competitions.description` and `competitions.rules` (sanitized in `Admin\CompetitionController`) are rendered in `show.blade.php`. |
| 5 | Start and end dates | **Already implemented** | `start_date`, `end_date` (`date` casts), `Competition::daysLeftLabel()`, and `end_date` deadline check in `CompetitionFrontendController::submitEntryRequest()`. |
| 6 | Story entry submission | **Already implemented** | `CompetitionFrontendController::entryRequestForm()` and `submitEntryRequest()` enforce `auth` + `active`, allowed status (`live`/`upcoming`), `end_date` not past, `Post::visibleOnWebsite()` ownership, optional `category_id` match, and duplicate-entry prevention (`comp_entry_unique_post` + `QueryException` guard). |
| 7 | Competition-specific leaderboard | **Missing** | `CompetitionFrontendController::show()` sorts `$approvedEntries` only by `is_winner DESC, winner_rank ASC, id DESC` and displays only `pageviews` on cards (`show.blade.php` line 84). No competition leaderboard exists. |
| 8 | Ranking calculation (Views 60% / Comments 20% / Reactions 20%) | **Missing** | `RankingService` ranks general stories by views (`pageviews` / `post_pageviews`) and writers by XP. No 60/20/20 weighted competition formula exists. |
| 9 | Individual story score breakdown | **Missing** | `show.blade.php` does not display per-entry Views, approved Comments, or positive Reactions sub-scores. |
| 10 | Final score out of 100 | **Missing** | No normalized `0–100` competition score is computed or displayed. |
| 11 | Rank and winner display | **Partially implemented** | Manual Admin winner assignment (`is_winner`, `winner_rank`, `winner_title`) and winner cards on `show.blade.php` and `/competition-winners` exist, **but** non-winner entries have no computed leaderboard rank (`#1`, `#2`, `#3`...). |

---

## 2. Reusing General Story Rankings vs Competition-Specific Logic

- **Do NOT replace `RankingService::getStoryRankings()` or `getWriterRankings()`.**
  - General story rankings (`/story-rankings` and homepage tabs) intentionally rank by unique period views (`post_pageviews`) or lifetime `posts.pageviews`, and writer rankings intentionally use the platform XP formula.
- **Competition-specific ranking logic is required** as an additive method (e.g., `RankingService::getCompetitionLeaderboard(Competition $competition)` or a dedicated helper called only by `CompetitionFrontendController::show()` / leaderboard tab):
  - Scoped strictly to `competition_entries` where `competition_id = $competition->id`, `status = 'approved'`, and `whereHas('post', fn ($q) => $q->visibleOnWebsite())`.
  - Eager-loads `post.reactions` and `withCount('approvedComments')` (avoiding N+1 queries).
  - Normalized 0–100 calculation across the competition's eligible entries:
    $$\text{Score} = \left(60 \times \frac{\text{views}}{\max(\text{views}, 1)}\right) + \left(20 \times \frac{\text{comments}}{\max(\text{comments}, 1)}\right) + \left(20 \times \frac{\text{reactions}}{\max(\text{reactions}, 1)}\right)$$
    *(using positive reactions `re_like + re_love + re_funny + re_angry + re_sad + re_wow` consistent with `RankingService` and `AuthorProfileController`, and deterministic tie-breaking by views, comments, reactions, and `post_id`)*.

---

## 3. Entry Visibility & Date Eligibility Findings

1. **Approved & Visible Story Restriction:**
   - `CompetitionFrontendController::show()` and `winners()` and `competitionStories()` all filter entries with `where('status', 'approved')->whereHas('post', fn ($q) => $q->visibleOnWebsite())`.
   - **Minor inconsistency:** `CompetitionFrontendController::index()` (line 24) and `HomePageController::index()` (line 31) compute `participants_count` with `where('status', 'approved')` without `whereHas('post', fn ($q) => $q->visibleOnWebsite())`. Aligning those two `withCount` closures ensures consistent counts if an approved entry's post is later unpublished/drafted.
2. **Start & End Dates Impact:**
   - `submitEntryRequest()` blocks submissions after `$competition->end_date->copy()->endOfDay()->isPast()` and requires `status` in `['live', 'upcoming']`.
   - `start_date` is informational on `show.blade.php` and validated against `end_date` (`after_or_equal:start_date`); `'upcoming'` competitions can accept early entry requests if desired, while `'closed'` and `'completed'` reject new entries.
   - Leaderboard eligibility should display all `approved` + `visibleOnWebsite()` entries in the competition regardless of whether the competition is `'live'`, `'closed'`, or `'completed'` (preserving historical leaderboards after `end_date`).

---

## 4. Recommended Next Steps (Upon Approval)

1. Add a **competition-specific** leaderboard method (e.g. `RankingService::getCompetitionLeaderboard(Competition $competition)`) computing Views (60%), Approved Comments (20%), Positive Reactions (20%), normalized score out of 100, and deterministic rank (`#1`, `#2`, ...), without altering general story/writer rankings.
2. Render the **Leaderboard + Score Breakdown (out of 100)** section and optional `$competition->cover_image` banner in `pages/frontend/competitions/show.blade.php` while preserving the existing Winners and Approved Entries sections.
3. Align `participants_count` in `CompetitionFrontendController::index()` and `HomePageController::index()` with `whereHas('post', fn ($q) => $q->visibleOnWebsite())`.
4. Add feature tests verifying normalized 60/20/20 scoring, zero-division safety (`max == 0`), exclusion of pending/rejected entries and draft/hidden posts, and preservation of general `RankingService` behavior.
