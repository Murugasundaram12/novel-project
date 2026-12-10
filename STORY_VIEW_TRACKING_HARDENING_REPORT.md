# Story View Tracking – Hardening Implementation Report

**Project:** `D:\xampp-8.2\htdocs\novel-project`  
**Reference Audit:** `STORY_VIEW_TRACKING_AUDIT.md`  
**Pre-Implementation DB Backup:** `novelproject_pre_view_hardening.sql` (`427,678` bytes)  
**Date:** 2026-12-10  

---

## 1. Root Cause & Fixes Implemented

### 1. Author Self-View Exclusion
- **Root Cause:** `ViewTrackingService::recordPostView()` did not check whether the authenticated viewer owned the story (`$post->user_id`).
- **Fix:** Added an early return (`return false;`) when `Auth::check() && (int) Auth::id() === (int) $post->user_id`, preventing both `PostPageview` inserts and `posts.pageviews` increments for the author's own views while still counting all other authenticated readers.

### 2. Bot & Automated Request Filtering
- **Root Cause:** `recordPostView()` accepted all User-Agents and browser prefetch/prerender headers indiscriminately.
- **Fix:** Added `ViewTrackingService::isAutomatedOrPrefetchRequest(Request $request)`:
  - Rejects `Purpose`, `X-Purpose`, `Sec-Purpose`, and `X-Moz` headers containing `prefetch` or `prerender`.
  - Filters known search engine crawlers, link-preview fetchers, headless browsers, and automated HTTP clients via `BOT_UA_PATTERN` (e.g., `Googlebot`, `Bingbot`, `facebookexternalhit`, `curl/`, `wget/`, `python-requests`, `HeadlessChrome`, `Playwright`, `Puppeteer`, `Selenium`), without blocking ordinary browser User-Agents.

### 3. Guest User-Agent Rotation Protection & Identity Strategy
- **Root Cause:** `resolveViewerKey()` previously hashed `IP + User-Agent`, allowing a script rotating `User-Agent` headers from one IP to generate unlimited daily views, and stored raw `ip_address` strings in `post_pageviews`.
- **Selected Strategy:**
  - **Authenticated users:** `'u:' . Auth::id()` (1 view per user per story per calendar day).
  - **Guest visitors:** `'g:' . hash('sha256', $ip . '|' . (string) config('app.key'))` (salted IP hash per day, no User-Agent included) and `'ip_address' => null` (no raw IP stored).
- **Trade-offs:**
  - Stops User-Agent rotation abuse from a single IP and eliminates raw IP storage.
  - Because `view_date` resets daily, dynamic IPs do not permanently suppress readers.
  - **Known Trade-off:** Multiple distinct guest readers sharing the exact same NAT/corporate/carrier IP on the same calendar day share 1 guest view per story per day unless they log in (logged-in users are always tracked individually by `u:{id}`).

### 4. Guest-to-Authenticated Duplicate Prevention
- **Root Cause & Fix:** Checking the session key `viewed_post_{post_id}_{view_date}` **before** `resolveViewerKey()` ensures that when a visitor views a story as a guest and then logs in on the same day (`AuthController::login()` calls `session()->regenerate()`, preserving session data), the existing session flag blocks a duplicate view without merging separate users on a shared IP. Concurrent/sessionless duplicate calls remain protected by `PostPageview::exists()` and the database `UNIQUE(post_id, viewer_key, view_date)` constraint.

---

## 2. Files Changed & Migrations

- **Modified:** `app/Services/ViewTrackingService.php`
- **Created:** `tests/Feature/StoryViewTrackingHardeningTest.php`
- **Migrations:** **None.** Existing `posts` and `post_pageviews` schema and `post_pageviews_unique_daily_viewer` unique constraint were preserved unchanged.

---

## 3. Competition Leaderboard Compatibility

- `posts.pageviews` remains the canonical lifetime view counter read by `RankingService::getCompetitionLeaderboard()` (60% Views, 20% Comments, 20% Reactions).
- Frozen competitions continue reading `competition_entries.frozen_views` snapshots unaffected by subsequent view updates.
- Verified in `StoryViewTrackingHardeningTest` cases 12 & 13, `CompetitionLeaderboardTest`, and `CompetitionRestrictedWinnerFlowTest`.

---

## 4. Test Results

- **PHP Syntax Check:** `php -l app/Services/ViewTrackingService.php` — 0 syntax errors.
- **Targeted Hardening Suite (`tests/Feature/StoryViewTrackingHardeningTest.php`):** **11 test methods / 13 regression scenarios passed (55 assertions)**:
  1. Author self-view excluded (no `pageviews` increment, no `post_pageviews` row).
  2–3. Authenticated non-author reader increments once per day across refreshes / flushed sessions.
  4. Guest repeated visits increment once per day.
  5. Known bots (`Googlebot`, `curl`, `python-requests`, `facebookexternalhit`) do not increment.
  6. Prefetch headers (`Sec-Purpose`, `Purpose`, `X-Moz`) do not increment.
  7. Guest User-Agent rotation from the same IP does not inflate views and stores `ip_address = null`.
  8. Guest viewing then logging in does not double-count.
  9. Different authenticated users on the same shared IP each generate 1 view.
  10. Duplicate/concurrent sessionless `recordPostView()` calls do not double-count.
  11. Next-day legitimate view increments again.
  12–13. Competition leaderboard uses hardened views while frozen leaderboard snapshots remain unchanged.
- **Existing View, Ranking & Competition Suites (`Phase3ViewTrackingAndRankingsTest`, `Module10RankingsAndAnalyticsHardeningTest`, `CompetitionLeaderboardTest`, `CompetitionRestrictedWinnerFlowTest`):** **11 passed (212 assertions)**.
- **Full PHPUnit Suite (`php artisan test`):** **192 passed (1,896 assertions)**, 0 failures.

---

## 5. Known Limitations

- **Bot Detection Is Heuristic:** Custom scrapers spoofing standard desktop browser User-Agents without sending prefetch headers or rotating residential proxy IPs cannot be 100% eliminated by server-side header inspection alone.
- **Shared NAT Guests:** Unauthenticated readers behind the same public IPv4/NAT address on the same day share 1 daily guest view per story.
- **Cross-Browser Guest -> Login:** If a visitor opens a story in Browser A as a guest and logs in inside a completely separate browser/incognito session (no shared session cookie) on the same day, the `u:{id}` key is distinct from `g:{ip_hash}` so different users on the same NAT IP are never merged.
