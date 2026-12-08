# Original 18 Modules – Order-Wise Completion Audit

**Target Project:** `novel-project` (`D:\xampp-8.2\htdocs\novel-project`) — Laravel 12  
**Reference Project:** `sujachandran` (`D:\xampp-8.2\htdocs\New folder (4)`) — CodeIgniter 4  
**Audit Mode:** Strict Read-Only Audit  
**Automated Suite Baseline:** `161 passed (1,531 assertions)` (`php artisan test`)  
**Live Browser Baseline:** Modules 1–12 verified at `http://127.0.0.1:8000` (`1280×800` desktop & `375×812` mobile, `0` JS errors, `0` console warnings, `0` failed network requests).

---

## 1. Module-by-Module Audit (Original 1–18 Order)

### 1. Dashboard
- **Reference (`sujachandran`):** `AdminController::index()` — post counts (published, pending, drafts, scheduled), latest comments, latest pending comments, latest contact messages, latest users.
- **Laravel Implementation:** [Admin\DashboardController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/DashboardController.php), [pages/dashboard/ecommerce.blade.php](file:///d:/xampp-8.2/htdocs/novel-project/resources/views/pages/dashboard/ecommerce.blade.php), route `GET /admin` (`dashboard`).
- **Completed:** Role-scoped post counts (`published`, `pending`, `drafts`, `scheduled`), permission-gated Latest Comments & Latest Users widgets, quick action links.
- **Partially Completed / Missing:** No latest contact messages widget on dashboard (Contact Messages is on `/admin/contact-messages`).
- **Tests:** `tests/Feature/AdminDashboardTest.php` — Passing.
- **Browser Verified:** Yes (`/admin`).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Implemented first (Module 1 of 1–12 sequence).

### 2. Navigation
- **Reference (`sujachandran`):** `AdminController::navigation()`, `PageModel::getMenuLinks()` — header menu ordering, parent-child links, menu limit, home link toggle.
- **Laravel Implementation:** [NavigationService.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Services/NavigationService.php), [Admin\NavigationController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/NavigationController.php), `routes/web.php` (`admin.navigation*`), [frontend-header.blade.php](file:///d:/xampp-8.2/htdocs/novel-project/resources/views/components/frontend-header.blade.php).
- **Completed:** Drag-and-drop sorting (`SortableJS`), add/edit/delete custom links, visibility & home-link toggle, menu limit setting, parent-child & circular hierarchy validation, `More` dropdown, responsive mobile navbar, `permission:general_settings`.
- **Partially Completed:** Language IDs are hardcoded to Tamil (`1`) and English (`2`) in `NavigationService::getLanguages()`.
- **Missing:** None genuinely required.
- **Tests:** `tests/Feature/AdminNavigationTest.php`, `tests/Feature/DynamicNavigationBarTest.php` — Passing.
- **Browser Verified:** Yes (`/admin/navigation` and frontend navbar).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Respected order (Module 2 of 1–12 sequence).

### 3. Themes
- **Reference (`sujachandran`):** `AdminController::themes()` (`/admin/themes`) — selectable frontend layout themes (`classic`, `magazine`, `dark` mode toggle, etc.).
- **Laravel Implementation:** Frontend CSS palette switcher in [public/app.js](file:///d:/xampp-8.2/htdocs/novel-project/public/app.js) + [frontend-header.blade.php](file:///d:/xampp-8.2/htdocs/novel-project/resources/views/components/frontend-header.blade.php) (6 client-side `localStorage` presets: `violet`, `emerald`, `crimson`, `midnight`, `amber`, `light`) and TailAdmin dark/light toggle ([ThemeToggle.php](file:///d:/xampp-8.2/htdocs/novel-project/app/View/Components/common/ThemeToggle.php)).
- **Completed:** Frontend color palette picker and Admin dark/light mode toggle.
- **Missing:** No Admin Themes management page (`/admin/themes`) or database-backed site-wide layout theme selector.
- **Tests:** No dedicated Admin Themes feature test.
- **Browser Verified:** Yes (frontend theme popover verified at `1280×800`).
- **Final Status:** **Partial** *(frontend palette switcher exists, Admin theme management module does not; optional for single-theme novel platform).*
- **Dependency / Order Notes:** Skipped in the Modules 1–12 sequence (jumped from Navigation to Pages).

### 4. Pages
- **Reference (`sujachandran`):** `AdminController::pages()`, `addPage()`, `editPage()`, `PageModel`.
- **Laravel Implementation:** [Admin\PageController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/PageController.php), [PageController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/PageController.php), [Page.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/Page.php), `routes/web.php` (`admin.pages.*`, `frontend.page.show`).
- **Completed:** Full CRUD, search & language filter, slug uniqueness, `HtmlSanitizerService` sanitization, TinyMCE editor, SEO fields (`description`, `keywords`), visibility, parent page validation, location (`main`, `footer`, `none`), frontend `/page/{slug}`, dynamic homepage footer links, `permission:general_settings`.
- **Partially Completed:** Dynamic footer links are loaded only in `HomePageController` (not inner frontend pages).
- **Missing:** None.
- **Tests:** `tests/Feature/AdminPagesTest.php` — Passing.
- **Browser Verified:** Yes (`/admin/pages`, `/admin/pages/create`, `/admin/pages/1/edit`, `/page/contact-us`).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Completed as Module 3 of 1–12 sequence.

### 5. Posts & Post Formats
- **Reference (`sujachandran`):** `PostAdminController`, `PostAdminModel` — 7 post formats, lifecycle filters, media manager, bulk actions.
- **Laravel Implementation:** [Admin\PostController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/PostController.php), [Admin\MediaController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/MediaController.php), [PostPageController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/PostPageController.php), [Post.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/Post.php), `routes/web.php` (`admin.posts.*`, `admin.media.*`).
- **Completed:** All 7 formats (`article`, `gallery`, `sorted_list`, `video`, `audio`, `trivia_quiz`, `personality_quiz`), lifecycle filters (`published`, `pending`, `drafts`, `scheduled`, `featured`, `slider`), quick actions, bulk approve/delete, strict author ownership checks, media selector modal, `pageviews` mass-assignment protection.
- **Partially Completed:** `DemoDataSeeder.php` still passes `'pageviews'` inside `Post::create([...])` (silently ignored).
- **Missing:** None.
- **Tests:** `tests/Feature/PostAndCommentSystemTest.php`, `tests/Feature/AdminPostsManagementTest.php` — Passing.
- **Browser Verified:** Yes (`/admin/post-format`, `/admin/add-post?type=article`, `/admin/posts`, `/post/egg49`).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Completed as Module 4 of 1–12 sequence.

### 6. RSS Feeds
- **Reference (`sujachandran`):** `RssController` (`/admin/feeds`, `/admin/import-feed`, `/admin/edit-feed/:id`) + public `/rss-feeds`, `/rss/latest-posts`, `/rss/category/:slug`, `/rss/author/:slug`.
- **Laravel Implementation:** None.
- **Completed:** None.
- **Missing:** Both RSS feed import (external feed aggregator) and outbound public RSS XML endpoints (`/rss/latest-posts`, etc.).
- **Tests:** None.
- **Browser Verified:** N/A.
- **Final Status:** **Missing** *(Note: external RSS feed import is typically **Not Required** for an original-novel publishing platform, whereas outbound RSS syndication is optional).*
- **Dependency / Order Notes:** Skipped in Modules 1–12 sequence; depends on Posts (5) and Categories (7).

### 7. Categories & Subcategories
- **Reference (`sujachandran`):** `CategoryController` — categories, subcategories, parent-child hierarchy, language, slug, color, ordering.
- **Laravel Implementation:** [Admin\CategoryController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/CategoryController.php), [CategoryPageController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/CategoryPageController.php), [Category.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/Category.php), `routes/web.php` (`admin.categories.*`, `admin.subcategories.*`).
- **Completed:** Full CRUD, `permission:manage_categories`, AJAX endpoints for post forms, same-language parent validation, self-parent prevention, deletion blocked when posts/children exist, color inheritance, frontend category block layouts (`block-1`..`block-5`).
- **Missing:** None.
- **Tests:** `tests/Feature/CategorySystemTest.php`, `tests/Feature/AdminCategoriesHardeningTest.php` — Passing.
- **Browser Verified:** Yes (`/admin/categories`, `/admin/subcategories`).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Completed as Module 5 of 1–12 sequence (Categories should precede Posts, though both are now complete).

### 8. Widgets
- **Reference (`sujachandran`):** `AdminController::widgets()`, `addWidget()`, `editWidget()` — admin-managed HTML/popular/poll/tag sidebar widgets.
- **Laravel Implementation:** None (no `widgets` table or Admin Widgets CRUD; homepage/sidebar widgets like Story Rankings, Top Writers, and Discussions are hardcoded Blade sections).
- **Completed:** Built-in Blade sections exist.
- **Missing:** Dynamic Admin Widgets CRUD module.
- **Tests:** None.
- **Browser Verified:** N/A.
- **Final Status:** **Missing** *(Optional for novel platform since core widgets are already custom Blade components).*
- **Dependency / Order Notes:** Skipped in Modules 1–12 sequence.

### 9. Polls
- **Reference (`sujachandran`):** `AdminController::polls()`, `addPoll()`, `editPoll()`, `PollModel` — reader polls & voting.
- **Laravel Implementation:** None.
- **Completed:** None.
- **Missing:** Polls table, Admin CRUD, and frontend voting endpoints.
- **Tests:** None.
- **Browser Verified:** N/A.
- **Final Status:** **Missing** *(Note: Trivia & Personality Quizzes already exist inside Module 5 Post Formats).*
- **Dependency / Order Notes:** Skipped in Modules 1–12 sequence.

### 10. Gallery
- **Reference (`sujachandran`):** `GalleryController` (`/admin/gallery-images`, `/admin/gallery-albums`, `/admin/gallery-categories`) + public `/gallery-album/:id` — standalone photo gallery module separate from post formats.
- **Laravel Implementation:** Post format `gallery` (`GalleryItem` model) and post media manager (`MediaImage` / `Admin\MediaController`) exist; **no** standalone Gallery Albums / Gallery Categories module exists.
- **Completed:** Post-level `gallery` format and Media Manager.
- **Missing:** Standalone photo gallery albums/categories module.
- **Tests:** `PostAndCommentSystemTest::test_store_gallery_post_with_items` — Passing.
- **Browser Verified:** N/A for standalone gallery.
- **Final Status:** **Partial** *(Post gallery format is Complete; standalone photo gallery module is Missing / likely Not Required for a novel platform).*
- **Dependency / Order Notes:** Skipped in Modules 1–12 sequence.

### 11. Contact Messages & Comments
- **Reference (`sujachandran`):** `AdminController::comments()`, `pendingComments()`, `contactMessages()`, `deleteContactMessagePost()`, `HomeController::contactPost()`, `CommonModel`.
- **Laravel Implementation:**
  - **Comments:** [Admin\CommentController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/CommentController.php), [CommentController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/CommentController.php), [Comment.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/Comment.php).
  - **Contact Messages:** [Admin\ContactMessageController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/ContactMessageController.php), [ContactController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/ContactController.php), [ContactMessage.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/ContactMessage.php), migration `2026_12_08_000004_create_contact_messages_table.php`.
- **Completed:** Pending/approved comments listing, single & bulk approve/delete, frontend comment validation & visibility checks; frontend `/contact` form with pre-validation sanitization, honeypot, `throttle:5,1`, and Admin `/admin/contact-messages` inbox with All/Unread/Read filters, search, pagination, read/unread toggle, and single/bulk delete — both protected by `permission:manage_comments` and linked in `MenuHelper`.
- **Missing:** None (optional email notification intentionally omitted per project rules).
- **Tests:** `AdminCommentsAuthorizationTest`, `FrontendReactionAndCommentTest`, `Module12ContactMessagesTest` — Passing.
- **Browser Verified:** Yes (`/admin/pending-comments`, `/admin/comments`, `/admin/contact-messages`, `/contact`).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Comments was implemented as Module 8 and Contact Messages as Module 12; both now satisfy Original Module 11 together.

### 12. Newsletter
- **Reference (`sujachandran`):** `AdminController::newsletter()`, `newsletterSendEmail()`, `AjaxController::addNewsletterPost()` — public email subscription & admin bulk newsletter composer.
- **Laravel Implementation:** None.
- **Completed:** None.
- **Missing:** `subscribers` table, public subscription form/endpoint, and admin newsletter management.
- **Tests:** None.
- **Browser Verified:** N/A.
- **Final Status:** **Missing**
- **Dependency / Order Notes:** Not yet started; depends on Mail/System Settings (18) if email sending is desired.

### 13. Reward System
- **Reference (`sujachandran`):** `RewardController` (`/admin/reward-system`, `/earnings`, `/payouts`, `/add-payout`, `/pageviews`), `EarningsController`.
- **Laravel Implementation:** Legacy `users.balance` and `users.total_pageviews` columns exist in migration `2026_11_12_000004_add_social_accounts_to_users_table.php` and `AdminController::updateUser()`, but no reward calculation, earnings, or payout module exists.
- **Completed:** None (user balance/pageviews fields only).
- **Missing:** Reward system rules, earnings ledger, payout requests.
- **Tests:** None.
- **Browser Verified:** N/A.
- **Final Status:** **Missing** *(Previously marked Not Required in Module 10 audit unless author monetization is explicitly added).*
- **Dependency / Order Notes:** Depends on View Tracking (already implemented via `ViewTrackingService`) and Users (15).

### 14. Ad Spaces
- **Reference (`sujachandran`):** `AdminController::adSpaces()` (`/admin/ad-spaces`) — banner/HTML ad slot management.
- **Laravel Implementation:** None.
- **Completed:** None.
- **Missing:** `ad_spaces` table, Admin CRUD, and frontend ad slot rendering.
- **Tests:** None.
- **Browser Verified:** N/A.
- **Final Status:** **Missing**
- **Dependency / Order Notes:** Not yet started; independent of other modules.

### 15. Users & Administrators
- **Reference (`sujachandran`):** `AdminController::users()`, `addUser()`, `editUser()`, `deleteUser()`, `banUser()`, `ProfileController`.
- **Laravel Implementation:** [Admin\AdminController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/Admin/AdminController.php), [AuthorProfileController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/AuthorProfileController.php), [AuthorProfileSettingsController.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Controllers/AuthorProfileSettingsController.php), [User.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/User.php).
- **Completed:** User listing/search, create/edit/ban/activate, role-change authorization (`change_user_roles`), safe avatar upload (no SVG) + old avatar cleanup, primary admin & self-delete protection, post-ownership deletion guard, follower/following cleanup, public author profiles (`/profile/{username}`) with active-user check & stats.
- **Missing:** None.
- **Tests:** `UserManagementAndRBACTest`, `AdminUsersHardeningTest`, `Phase2AuthorAndWritersTest` — Passing.
- **Browser Verified:** Yes (`/admin/users`, `/admin/add-user`, `/admin/users/3/edit`, `/profile/sujachandran`).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Implemented as Module 6 of 1–12 sequence.

### 16. Roles & Permissions
- **Reference (`sujachandran`):** `AdminController::rolesPermissions()`, `rolesPermissionsPost()`, `AuthModel::getRolePermissions()`.
- **Laravel Implementation:** [RolePermission.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Models/RolePermission.php), [CheckPermissionMiddleware.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Http/Middleware/CheckPermissionMiddleware.php), [PermissionHelper.php](file:///d:/xampp-8.2/htdocs/novel-project/app/Helpers/PermissionHelper.php), `AdminController::rolesPermissions*`.
- **Completed:** 4 roles (`admin`, `moderator`, `author`, `user`), 10 permissions, matrix UI protected by `permission:general_settings`, privilege boundaries (Moderator cannot hold `general_settings`), permission cache invalidation (`RolePermission::clearPermissionCache()`), sidebar permission alignment.
- **Missing:** None.
- **Tests:** `AdminRolesPermissionsTest`, `UserManagementAndRBACTest` — Passing.
- **Browser Verified:** Yes (`/admin/roles-permissions`).
- **Final Status:** **Complete**
- **Dependency / Order Notes:** Implemented as Module 7 of 1–12 sequence (ideally precedes other admin modules, now fully integrated).

### 17. SEO Tools, Storage, Cache & Database Backup
- **Reference (`sujachandran`):** `AdminController::seoTools()`, `storage()`, `cacheSystem()` (sitemap generation, Google Analytics code, local vs AWS S3 storage, cache toggle/reset).
- **Laravel Implementation:**
  - **SEO Tools:** Per-post (`keywords`, `summary`) and per-page (`description`, `keywords`) metadata exist; **no** Admin SEO Tools page, XML sitemap generator (`/sitemap.xml`), or `robots.txt` / analytics snippet settings.
  - **Storage:** Local `public/uploads/*` file handling exists in `PostController`, `MediaController`, `AdminController`; **no** Admin Storage Settings UI or S3 toggle.
  - **Cache:** Internal cache invalidation exists (`Category::resetCacheDataOnChange()`, `RolePermission::clearPermissionCache()`); **no** Admin Cache System UI.
  - **Database Backup:** **Missing** (no backup controller/command/UI).
- **Tests:** None for Admin SEO/Storage/Cache/Backup.
- **Browser Verified:** N/A.
- **Final Status:** **Partial** *(per-entity SEO fields & internal cache clearing exist; all 4 Admin management tools are Missing).*
- **Dependency / Order Notes:** Depends on System Settings (`general_settings`) and `general_settings` permission.

### 18. System Settings & Languages
- **Reference (`sujachandran`):** `AdminController::generalSettings()`, `visualSettings()`, `emailSettings()`, `routeSettings()`, `fontSettings()`, `socialLoginSettings()`, `LanguageController` (CRUD languages + translation editor).
- **Laravel Implementation:**
  - **System Settings:** `general_settings` table + `GeneralSetting::getSettings()` exist (storing `show_home_link`, `menu_limit`, `comment_system`, `comment_approval_system`, and 7 `post_format_*` flags), edited indirectly only via Navigation (`show_home_link`, `menu_limit`); **no** Admin General/Visual/Email/Route/Font Settings UI.
  - **Languages:** `LocaleController` (`ta`, `en`, `ar`, `es`, `de` session switcher) and `NavigationService::getLanguages()` (`1 => Tamil`, `2 => English`) exist; **no** `languages` DB table or Admin Language/Translations CRUD.
- **Tests:** `DynamicNavigationBarTest` (locale switching) — Passing.
- **Browser Verified:** Yes (header locale toggle verified).
- **Final Status:** **Partial** *(runtime settings table & locale switcher exist; Admin System Settings & Languages management UIs are Missing).*
- **Dependency / Order Notes:** Should precede multi-language content modules, though Tamil/English defaults already work across Categories, Pages, and Navigation.

---

## 2. Final Summary

### 1. Original 18-Module Order vs Actual Implementation Order
- **Original Order:** Dashboard (1) → Navigation (2) → Themes (3) → Pages (4) → Posts (5) → RSS Feeds (6) → Categories (7) → Widgets (8) → Polls (9) → Gallery (10) → Contact & Comments (11) → Newsletter (12) → Reward System (13) → Ad Spaces (14) → Users & Admins (15) → Roles & Permissions (16) → SEO/Storage/Cache/Backup (17) → System Settings & Languages (18).
- **Actual Implementation Order (Modules 1–12):** Dashboard (1) → Navigation (2) → Pages (3) → Posts (4) → Categories (5) → Users & Authors (6) → Roles & Permissions (7) → Comments & Reviews (8) → Competitions (9) → Rankings & Analytics (10) → Discussions (11) → Contact Messages (12).

### 2. Modules Fully Completed (8 of 18)
1. **1 – Dashboard**
2. **2 – Navigation**
3. **4 – Pages**
4. **5 – Posts & Post Formats**
5. **7 – Categories & Subcategories**
6. **11 – Contact Messages & Comments**
7. **15 – Users & Administrators**
8. **16 – Roles & Permissions**

### 3. Modules Partially Completed (4 of 18)
1. **3 – Themes** (frontend palette picker + admin dark/light toggle exist; no Admin `/admin/themes` module)
2. **10 – Gallery** (`gallery` post format + media manager exist; no standalone photo albums/categories module)
3. **17 – SEO Tools, Storage, Cache & Database Backup** (per-entity SEO & internal cache invalidation exist; Admin management UIs/sitemap/backup missing)
4. **18 – System Settings & Languages** (`general_settings` table & locale switcher exist; Admin settings & translations UIs missing)

### 4. Modules Not Implemented (6 of 18)
1. **6 – RSS Feeds**
2. **8 – Widgets**
3. **9 – Polls**
4. **12 – Newsletter**
5. **13 – Reward System**
6. **14 – Ad Spaces**

### 5. Features Existing in `novel-project` Outside the Original 18 Modules
1. **Novel Star Ratings & Written Reviews Moderation** (`NovelRatingController`, `Admin\RatingReviewController`)
2. **Author Follow System & Writers Directory** (`FollowController`, `AuthorProfileController`, `WriterDirectoryController`)
3. **Writing Competitions & Entry/Winner Management** (`Admin\CompetitionController`, `CompetitionFrontendController`)
4. **Story & Writer Rankings + Daily View Tracking** (`RankingController`, `RankingService`, `ViewTrackingService`)
5. **Community Discussions & Moderation** (`DiscussionController`, `Admin\DiscussionController`)

### 6. Duplicate or Unnecessary Functionality Check
- **No duplicate functionality** found in active code.
- Legacy unused columns `users.balance` and `users.total_pageviews` exist in the database/user edit form (retained for backward compatibility).
- Reference CMS modules such as **RSS Importer (6)**, **Standalone Photo Gallery (10)**, and **Reward Payouts (13)** are generic news-CMS features and should only be built if explicitly desired for the novel publishing platform.

### 7. Exact Next Module According to Original Order
- **Strict Numerical Next Gap:** **Module 3 – Themes** (skipped after Navigation).
- **Highest-Value Next Functional Module (Novel Platform):** **Module 18 – System Settings & Languages** (specifically Admin General Settings to manage `comment_system`, `comment_approval_system`, `post_format_*`, site name/SEO defaults, and contact/social settings already stored in `general_settings`) followed by **Module 17 – SEO Tools (Sitemap & Analytics)**.

### 8. Recommended Implementation Sequence (Respecting Dependencies)
1. **System Settings UI (Original #18):** Expose existing `general_settings` toggles (`comment_system`, `comment_approval_system`, `post_format_*`, site title/footer/social defaults) under `permission:general_settings`.
2. **SEO Tools & Sitemap (Original #17):** Add `/sitemap.xml` for published stories/categories/pages/competitions and Admin SEO settings.
3. **Optional Platform Growth Modules (as needed):**
   - **Newsletter (Original #12)** — depends on configured mail/settings.
   - **Ad Spaces (Original #14)** — independent monetization slots.
   - **Outbound RSS Feeds (Original #6)** — syndication for published stories.
4. **Skip / Mark Not Required unless requested:** Standalone Photo Gallery (#10), Dynamic Widgets (#8), Polls (#9), Reward Payouts (#13), Database Backup UI (#17).
