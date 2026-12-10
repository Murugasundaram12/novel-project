# Story View Tracking – Read-Only Audit

**Project:** `D:\xampp-8.2\htdocs\novel-project`  
**Audit Mode:** Read-Only Inspection (no code, schema, or database changes)  
**Date:** 2026-12-10  

---

## 1. Current Implementation & File References

| Component | File & Line Numbers | Responsibility |
|---|---|---|
| Route | `routes/web.php:314` | `GET /post/{slug}` (`frontend.post.show`) -> `PostPageController@show` (no route-level throttle middleware). |
| Controller | `app/Http/Controllers/PostPageController.php:16-36` | Fetches `Post::visibleOnWebsite()->where('title_slug', $slug)->firstOrFail()` and calls `$viewTracking->recordPostView($post, $request)`. |
| Service | `app/Services/ViewTrackingService.php:12-77` | Performs 3-layer daily deduplication, inserts into `post_pageviews`, and calls `$post->increment('pageviews')` (L57). |
| Model (`Post`) | `app/Models/Post.php:22-56, 136-139` | `pageviews` is excluded from `$fillable` (mass-assignment protected); defines `pageviewsLog(): HasMany`. |
| Model (`PostPageview`) | `app/Models/PostPageview.php:8-29` | Tracks `post_id`, `post_user_id`, `user_id`, `ip_address`, `user_agent_hash`, `viewer_key`, `view_date`. |
| Schema (`posts`) | `database/migrations/2026_11_07_000002_create_posts_and_comments_system_tables.php:53` | `$table->bigInteger('pageviews')->default(0);` |
| Schema (`post_pageviews`) | `database/migrations/2026_12_08_000002_create_post_pageviews_table.php:11-28` | Unique index `post_pageviews_unique_daily_viewer` on `(post_id, viewer_key, view_date)`, plus `(view_date, post_id)` and `(view_date, post_user_id)`. |
| Competition Leaderboard | `app/Services/RankingService.php:325-327` | Live VCR leaderboard reads `$views = (int) ($post?->pageviews ?? 0)` (60% weight). Frozen competitions use `competition_entries.frozen_views`. |
| General Rankings & Stats | `app/Services/RankingService.php:88-118, 179-195`; `AuthorProfileController.php:62`; `WriterDirectoryController.php:33` | `all_time` rankings & author lifetime stats sum `posts.pageviews`; `today`/`week`/`month`/`last_month` query `post_pageviews` by `view_date`. |

---

## 2. Exact Counting Rules

1. **Where `posts.pageviews` increments:** Exclusively in `ViewTrackingService::recordPostView()` (`app/Services/ViewTrackingService.php:57`) via `$post->increment('pageviews')`, only when a new `PostPageview` row is inserted without hitting the unique constraint.
2. **Visibility Gate:** Only posts matching `Post::visibleOnWebsite()` reach `recordPostView()`. Drafts, hidden, unpublished, or future-scheduled posts fail with `404` before tracking runs.
3. **Deduplication Window (Daily per Viewer):**
   - Views are counted **once per `viewer_key` per calendar day** (`Carbon::today()->toDateString()`).
   - Layer 1: Session flag `viewed_post_{post_id}_{view_date}` (`L21-25`).
   - Layer 2: `PostPageview::where(...)->exists()` (`L27-38`).
   - Layer 3: Database `UNIQUE(post_id, viewer_key, view_date)` catching concurrent race conditions via `QueryException` (`L40-55`).
4. **Authenticated vs. Guest Handling (`resolveViewerKey()`, L66-76):**
   - **Authenticated user:** `viewer_key = 'u:' . Auth::id()` (same account across multiple browsers/IPs on the same day counts once).
   - **Guest visitor:** `viewer_key = 'g:' . hash('sha256', $ip . '|' . substr($ua, 0, 255))`.
5. **Author's Own Views:** **NOT excluded.** Authenticated authors (and Admins/Moderators) visiting `/post/{slug}` on a visible post increment `pageviews` once per calendar day.
6. **Bots & Automated Requests:** **NOT filtered.** No User-Agent bot/crawler blocklist or automated-client detection exists.
7. **Refresh / Back / Multiple Tabs / Repeat Visits:**
   - Refresh, browser Back, multiple tabs, and same-day repeat visits by the same `viewer_key` **do not increment** `pageviews`.
   - Next-day repeat visits **do increment** (`+1` per day per `viewer_key`).
   - Switching from guest (`g:<hash>`) to logged-in (`u:<id>`) on the same day counts as a separate view.
8. **Chapters vs. Stories:** No separate `chapters` table or route exists; the platform uses standalone `posts` at `/post/{slug}`, so each standalone post/episode is counted under its own `post_id`.
9. **Competition Leaderboard Consistency:** `RankingService::getCompetitionLeaderboard()` reads `posts.pageviews` directly (weighted at 60% of the VCR score) until the competition is frozen.
10. **Rate Limiting vs. Duplicate Prevention:** Strong daily duplicate prevention (`session` + `exists()` + DB unique constraint), **no route-level rate limiting** (`throttle`) on `GET /post/{slug}`.

---

## 3. Existing Test Coverage

- `tests/Feature/Phase3ViewTrackingAndRankingsTest.php:64-94` (`test_unique_daily_view_tracking_prevents_duplicate_views_from_same_viewer`):
  - Verifies first guest visit increments `posts.pageviews` and inserts `1` `post_pageviews` row.
  - Verifies repeat visit with same IP + UA (even after flushing session) does **not** increment.
  - Verifies distinct guest IP increments to `2`.
- `tests/Feature/Module10RankingsAndAnalyticsHardeningTest.php:280-305`:
  - Verifies `pageviews` cannot be mass-assigned on `Post::create()`.
  - Verifies atomic increment and same-day duplicate prevention on `/post/{slug}`.

---

## 4. Identified Weaknesses

1. **Author Self-Views Count Toward Rankings & Competitions:** An author visiting their own competition story once every day gains `+1` view/day toward `posts.pageviews` (60% of Competition VCR score) and Writer XP.
2. **No Bot / Crawler / Automated Scraper Filtering:** Search-engine bots, link-preview fetchers, and scripted `curl`/Python requests with distinct User-Agents each increment `pageviews` and pollute `post_pageviews`.
3. **Guest-to-Authenticated Double Count:** A visitor who opens a story as a guest (`g:<hash>`) and logs in on the same day (`u:<id>`) is counted twice on the same day.
4. **No IP-Level Rate Limiting / UA-Rotation Protection:** A script rotating `User-Agent` strings from a single IP generates a new `g:sha256(ip|ua)` key per UA and can artificially inflate `pageviews` (critical because Competition VCR weights Views at 60%).
5. **Pre-Query `exists()` Redundancy:** `ViewTrackingService::recordPostView()` runs an extra `SELECT EXISTS(...)` before `INSERT` even though the `UNIQUE` index + `try/catch (QueryException)` already guards uniqueness.

---

## 5. Recommendations (Pending Approval)

1. **Exclude Author Self-Views:** In `ViewTrackingService::recordPostView()`, skip tracking when `Auth::check() && (int) Auth::id() === (int) $post->user_id` (optionally also skip admin/moderator preview-like views if desired, or keep reader-only counting).
2. **Filter Known Bots & Prefetch Requests:** Ignore requests with empty User-Agent, common bot/crawler tokens (`bot`, `crawl`, `spider`, `slurp`, `curl`, `wget`, `python-requests`, `headless`, `lighthouse`, `facebookexternalhit`, `whatsapp`, etc.), or `Purpose: prefetch` / `X-Moz: prefetch` headers.
3. **Mitigate Guest UA-Rotation Abuse:** For guests, consider keying daily uniqueness on `g:' . hash('sha256', $ip)` (or capping distinct `viewer_key`s per IP per post per day) and/or adding a reasonable `throttle` middleware on `GET /post/{slug}` if needed for competition integrity.
4. **Keep Schema & Competition Integration Unchanged:** No migration is needed for recommendations 1–3; `post_pageviews` and `posts.pageviews` remain backward-compatible with `RankingService` and `CompetitionLeaderboard`.
