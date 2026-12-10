# E2E Audit Defect Fix Report

**Project:** `D:\xampp-8.2\htdocs\novel-project`  
**Reference Audit:** `FULL_ROLE_BASED_E2E_AUDIT_REPORT.md`  
**Git Branch:** `main`  
**Date:** 2026-12-09  

---

## 1. Defects Fixed & Root Causes

### E2E-DEF-01 — Parent Category Language Filtering on Subcategories (P2)
- **Root Cause:** `CategoryController::createSubcategory()` called `Category::parents()->get()`, which defaulted to `lang_id = 1` (Tamil), and `create_sub.blade.php` / `edit_sub.blade.php` had no `onchange` AJAX reload when `lang_id` changed.
- **Fix Implemented:**
  - Updated `CategoryController::createSubcategory()` to scope initial parent categories to `(int) old('lang_id', 1)`.
  - Added `loadParentCategories(langId)` in `resources/views/pages/categories/create_sub.blade.php` and `resources/views/pages/categories/edit_sub.blade.php` using the existing `admin.categories.get_parent_categories` AJAX endpoint on `lang_id` change.
  - Preserved existing backend validation in `storeSubcategory()` / `updateSubcategory()` rejecting cross-language parent assignments.

### E2E-DEF-02 — Demo Credentials Exposed in Login Page & Error Message (P2)
- **Root Cause:** `resources/views/pages/auth/signin.blade.php` pre-filled `admin@gmail.com` and `admin123`, and `AuthController::login()` returned `'Invalid email or password. Please use admin@gmail.com and admin123'`.
- **Fix Implemented:**
  - Removed pre-filled `admin@gmail.com` and `admin123` values from `signin.blade.php` (replaced with neutral placeholders).
  - Updated `AuthController::login()` error response to generic `'Invalid email or password.'`.

### E2E-DEF-03 — Authenticated Page Browser Cache After Logout (P2)
- **Root Cause:** Authenticated admin routes lacked `Cache-Control: no-store` headers, allowing browser bfcache to display a cached snapshot when pressing Back after logout.
- **Fix Implemented:**
  - Updated `App\Http\Middleware\AdminMiddleware::handle()` to attach `Cache-Control: no-store, no-cache, must-revalidate, max-age=0`, `Pragma: no-cache`, and `Expires: Sat, 01 Jan 1990 00:00:00 GMT` on all authenticated admin responses without altering public page caching.

### E2E-DEF-04 — Incorrect Admin Profile Role Badge & Save Redirect (P3)
- **Root Cause:** `resources/views/pages/profile.blade.php` hardcoded `Super Admin` next to every authenticated user's name, and `ProfileController::update()` always redirected to `/profile` instead of `/admin/profile` for admin-panel users.
- **Fix Implemented:**
  - Replaced hardcoded `Super Admin` with `{{ ucfirst(auth()->user()->role ?? 'user') }}` in `resources/views/pages/profile.blade.php`.
  - Updated `ProfileController::update()` to redirect users with `admin_panel_access` to `/admin/profile` (and regular users to `route('profile')`).

### E2E-DEF-05 — Moderator Role Dropdown Enabled Without `change_user_roles` (P3)
- **Root Cause:** `resources/views/admin/users/edit.blade.php` only disabled `<select name="role">` when editing oneself (`$user->id === auth()->id()`), leaving it enabled for Moderators lacking `change_user_roles`.
- **Fix Implemented:**
  - Gated `<select name="role">` in `resources/views/admin/users/edit.blade.php` with `$canChangeRole = checkUserPermission('change_user_roles') && (int)$user->id !== (int)auth()->id();`, disabling the select and emitting a hidden `role` input when `!$canChangeRole`. Backend `AdminController::updateUser()` continues returning `403` on unauthorized direct requests.

### E2E-DEF-06 — Image URL Intermediate Network Errors on Post Create/Edit (P3)
- **Root Cause:** `mainImageHandler()` in `create.blade.php` and `edit.blade.php` updated `previewUrl` immediately on every `@input` keystroke whenever the string started with `http`, firing requests for partial URLs.
- **Fix Implemented:**
  - Added a `450ms` debounce and `isValidHttpImageUrl()` URL check in `mainImageHandler()`, immediate validation on `@blur="onUrlBlur()"`, and Alpine `x-on:load` / `x-on:error` handlers displaying `"Invalid or unreachable image URL."` cleanly.

---

## 2. Files Changed

- `app/Http/Controllers/Admin/CategoryController.php`
- `resources/views/pages/categories/create_sub.blade.php`
- `resources/views/pages/categories/edit_sub.blade.php`
- `app/Http/Controllers/AuthController.php`
- `resources/views/pages/auth/signin.blade.php`
- `app/Http/Middleware/AdminMiddleware.php`
- `resources/views/pages/profile.blade.php`
- `app/Http/Controllers/ProfileController.php`
- `resources/views/admin/users/edit.blade.php`
- `resources/views/admin/post/create.blade.php`
- `resources/views/admin/post/edit.blade.php`
- `tests/Feature/AdminAuthTest.php` (updated 3 assertions for non-exposed demo credentials and `/admin/profile` redirect)
- `tests/Feature/E2EAuditDefectFixesTest.php` *(created)*

**Database Migrations:** None.

---

## 3. Automated Test Results

- `tests/Feature/E2EAuditDefectFixesTest.php`: **6 passed (50 assertions)** — covering all 6 defects (`E2E-DEF-01` through `E2E-DEF-06`).
- Full PHPUnit Suite (`php artisan test`): **181 passed (1,841 assertions)**, 0 failures.

---

## 4. Live Browser Verification (`http://127.0.0.1:8000`)

- **All 4 Roles Re-tested:**
  - `User`: Redirected to `/`, `/admin` returned `403`, logged out cleanly.
  - `Author`: `/admin/profile` displayed `Author` badge (not `Super Admin`), saving redirected back to `/admin/profile`, `Cache-Control` included `no-store, no-cache, must-revalidate, max-age=0`, and pressing browser Back after logout stayed on `/admin/login`.
  - `Moderator`: `/admin/profile` displayed `Moderator` badge; `/admin/users/24/edit` showed `<select name="role">` as `disabled`.
  - `Admin`: `/admin/profile` displayed `Admin` badge; `/admin/subcategories/create` dynamically updated `Parent Category` via AJAX when switching `Language` between Tamil (6 parents) and English (0 Tamil parents leaked).
- **Image URL Preview (`E2E-DEF-06`) on `/admin/add-post?type=article`:**
  - Incomplete URL (`htt`): `0` network requests, `0` console errors.
  - Invalid URL (`not-a-url` + blur): Displayed `"Invalid or unreachable image URL."` with `0` network requests / console errors.
  - Valid URL (`http://127.0.0.1:8000/images/carousel/carousel-01.png`): Loaded cleanly (`naturalWidth: 982`, `0` console errors).
- **Desktop (`1280×800`) & Mobile (`375×812`):** Verified `/admin/users/24/edit`, `/admin/profile`, `/admin/subcategories/create`, and `/admin/add-post?type=article` with `0` horizontal overflow (`scrollWidth <= innerWidth`) and `0` console/network errors.
- **Cleanup:** Temporary test accounts (`21, 22, 23, 24`) removed; `0` `E2E_TEST_2026_*` records remain (`13` real users, `21` real posts intact).

---

## 5. Remaining Limitations

- In the local database, all 6 existing parent categories are Tamil (`lang_id = 1`) and 0 English parent categories currently exist, so switching `Language = English` on `/admin/subcategories/create` in the live browser verified clearing Tamil parents via AJAX, while English parent + English subcategory creation was verified via `E2EAuditDefectFixesTest`.
