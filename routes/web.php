<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\CategoryPageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\RatingReviewController as AdminRatingReviewController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\NovelRatingController;
use App\Http\Controllers\PostPageController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\AuthorProfileController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;

// Tamil Novels Frontend Website
Route::get('/', [HomePageController::class, 'index'])->name('home');

// Locale Switch Route
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Authentication Routes
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::redirect('/login', '/admin/login');
Route::redirect('/signin', '/admin/login')->name('signin');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Panel Routes (Protected by auth and admin middleware)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        return view('pages.dashboard.ecommerce', ['title' => 'Admin Dashboard']);
    })->name('dashboard');

    Route::get('/admin/dashboard', function () {
        return redirect()->route('dashboard');
    });

    // --- USER MANAGEMENT MODULE (Section 1) ---
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users.index');
    Route::get('/admin/add-user', [AdminController::class, 'addUser'])->name('admin.users.create');
    Route::post('/admin/add-user', [AdminController::class, 'addUserPost'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::get('/admin/edit-user/{user}', [AdminController::class, 'editUser'])->name('admin.users.edit_alias');
    Route::match(['post', 'put'], '/admin/edit-user/{user}', [AdminController::class, 'updateUser']);
    Route::post('/admin/change-user-role', [AdminController::class, 'changeUserRolePost'])->name('admin.users.change_role');
    Route::post('/admin/change-user-status', [AdminController::class, 'changeUserStatusPost'])->name('admin.users.status');

    // --- ROLES & PERMISSIONS MODULE (Section 3) ---
    Route::get('/admin/roles-permissions', [AdminController::class, 'rolesPermissions'])->name('admin.roles_permissions');
    Route::post('/admin/roles-permissions', [AdminController::class, 'rolesPermissionsPost'])->name('admin.roles_permissions.update');

    // --- CATEGORIES & SUBCATEGORIES MANAGEMENT ---
    Route::resource('admin/categories', CategoryController::class, [
        'names' => [
            'index' => 'admin.categories.index',
            'create' => 'admin.categories.create',
            'store' => 'admin.categories.store',
            'edit' => 'admin.categories.edit',
            'update' => 'admin.categories.update',
            'destroy' => 'admin.categories.destroy',
        ]
    ]);

    Route::get('/admin/subcategories', [CategoryController::class, 'subcategories'])->name('admin.subcategories.index');
    Route::get('/admin/subcategories/create', [CategoryController::class, 'createSubcategory'])->name('admin.subcategories.create');
    Route::post('/admin/subcategories', [CategoryController::class, 'storeSubcategory'])->name('admin.subcategories.store');
    Route::get('/admin/subcategories/{category}/edit', [CategoryController::class, 'editSubcategory'])->name('admin.subcategories.edit');
    Route::put('/admin/subcategories/{category}', [CategoryController::class, 'updateSubcategory'])->name('admin.subcategories.update');

    // AJAX Endpoints
    Route::match(['get', 'post'], '/admin/ajax/get-subcategories', [CategoryController::class, 'getSubCategories'])->name('admin.categories.get_subcategories');
    Route::match(['get', 'post'], '/admin/ajax/get-parent-categories', [CategoryController::class, 'getParentCategoriesByLang'])->name('admin.categories.get_parent_categories');

    // --- MEDIA / FILE MANAGER (Image Selector Modal) ---
    Route::get('/admin/media-images', [\App\Http\Controllers\Admin\MediaController::class, 'index'])->name('admin.media.index');
    Route::post('/admin/media-images', [\App\Http\Controllers\Admin\MediaController::class, 'store'])->name('admin.media.store');

    // --- POST MANAGEMENT MODULE (Section 2) ---
    Route::get('/admin/post-format', [PostController::class, 'indexFormats'])->name('admin.posts.format');
    Route::get('/admin/add-post', [PostController::class, 'create'])->name('admin.posts.create');
    Route::post('/admin/add-post', [PostController::class, 'store'])->name('admin.posts.store');
    Route::get('/admin/posts', [PostController::class, 'index'])->name('admin.posts.index');
    Route::get('/admin/edit-post/{post}', [PostController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/admin/edit-post/{post}', [PostController::class, 'update'])->name('admin.posts.update');
    Route::post('/admin/edit-post/{post}', [PostController::class, 'update']);
    Route::delete('/admin/posts/{post}', [PostController::class, 'destroy'])->name('admin.posts.destroy');

    // --- NAVIGATION MANAGEMENT MODULE ---
    Route::get('/navigation', [NavigationController::class, 'index'])->name('admin.navigation');
    Route::post('/navigation/store', [NavigationController::class, 'store'])->name('admin.navigation.store');
    Route::post('/navigation/sort', [NavigationController::class, 'sort'])->name('admin.navigation.sort');
    Route::post('/navigation/home-toggle', [NavigationController::class, 'toggleHome'])->name('admin.navigation.home-toggle');
    Route::post('/navigation/menu-limit', [NavigationController::class, 'updateMenuLimit'])->name('admin.navigation.menu-limit');
    Route::post('/navigation/visibility', [NavigationController::class, 'toggleVisibility'])->name('admin.navigation.visibility');
    Route::get('/navigation/{type}/{id}/edit', [NavigationController::class, 'edit'])->name('admin.navigation.edit');
    Route::match(['post', 'put'], '/navigation/{type}/{id}', [NavigationController::class, 'update'])->name('admin.navigation.update');
    Route::delete('/navigation/{type}/{id}', [NavigationController::class, 'destroy'])->name('admin.navigation.destroy');
    // Aliases without admin. prefix if needed
    Route::get('/admin/navigation', [NavigationController::class, 'index'])->name('navigation');
    Route::post('/admin/navigation/store', [NavigationController::class, 'store'])->name('navigation.store');
    Route::post('/admin/navigation/sort', [NavigationController::class, 'sort'])->name('navigation.sort');
    Route::post('/admin/navigation/home-toggle', [NavigationController::class, 'toggleHome'])->name('navigation.home-toggle');
    Route::post('/admin/navigation/menu-limit', [NavigationController::class, 'updateMenuLimit'])->name('navigation.menu-limit');
    Route::post('/admin/navigation/visibility', [NavigationController::class, 'toggleVisibility'])->name('navigation.visibility');
    Route::get('/admin/navigation/{type}/{id}/edit', [NavigationController::class, 'edit'])->name('navigation.edit');
    Route::match(['post', 'put'], '/admin/navigation/{type}/{id}', [NavigationController::class, 'update'])->name('navigation.update');
    Route::delete('/admin/navigation/{type}/{id}', [NavigationController::class, 'destroy'])->name('navigation.destroy');

    // --- COMMENTS MANAGEMENT MODULE (Section 4 & 5) ---
    Route::get('/admin/pending-comments', [AdminCommentController::class, 'pending'])->name('admin.comments.pending');
    Route::get('/admin/comments', [AdminCommentController::class, 'index'])->name('admin.comments.index');
    Route::post('/admin/comments/bulk-approve', [AdminCommentController::class, 'bulkApprove'])->name('admin.comments.bulk_approve');
    Route::post('/admin/comments/bulk-delete', [AdminCommentController::class, 'bulkDelete'])->name('admin.comments.bulk_delete');
    Route::post('/admin/comments/{id}/approve', [AdminCommentController::class, 'approve'])->name('admin.comments.approve');
    Route::delete('/admin/comments/{id}', [AdminCommentController::class, 'destroy'])->name('admin.comments.destroy');

    // --- RATING REVIEWS MODERATION MODULE ---
    Route::middleware(['permission:manage_comments'])->group(function () {
        Route::get('/admin/rating-reviews', [AdminRatingReviewController::class, 'index'])->name('admin.ratings.index');
        Route::post('/admin/rating-reviews/bulk-approve', [AdminRatingReviewController::class, 'bulkApprove'])->name('admin.ratings.bulk_approve');
        Route::post('/admin/rating-reviews/{id}/approve', [AdminRatingReviewController::class, 'approve'])->name('admin.ratings.approve');
        Route::post('/admin/rating-reviews/{id}/reject', [AdminRatingReviewController::class, 'reject'])->name('admin.ratings.reject');
        Route::delete('/admin/rating-reviews/{id}/review-text', [AdminRatingReviewController::class, 'destroyReviewText'])->name('admin.ratings.destroy_review_text');
        Route::delete('/admin/rating-reviews/{id}', [AdminRatingReviewController::class, 'destroy'])->name('admin.ratings.destroy');
    });

    // Calendar
    Route::get('/calendar', function () {
        return view('pages.calender', ['title' => 'Calendar']);
    })->name('calendar');
    Route::get('/admin/calendar', function () {
        return view('pages.calender', ['title' => 'Calendar']);
    });

    // Profile (Email & Password Update)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::get('/admin/profile', [ProfileController::class, 'edit']);
    Route::match(['post', 'put'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::match(['post', 'put'], '/admin/profile', [ProfileController::class, 'update']);

    // Form pages
    Route::get('/form-elements', function () {
        return view('pages.form.form-elements', ['title' => 'Form Elements']);
    })->name('form-elements');
    Route::get('/admin/form-elements', function () {
        return view('pages.form.form-elements', ['title' => 'Form Elements']);
    });

    // Tables pages
    Route::get('/basic-tables', function () {
        return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
    })->name('basic-tables');
    Route::get('/admin/basic-tables', function () {
        return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
    });

    // Pages
    Route::get('/blank', function () {
        return view('pages.blank', ['title' => 'Blank']);
    })->name('blank');
    Route::get('/admin/blank', function () {
        return view('pages.blank', ['title' => 'Blank']);
    });

    // Error pages
    Route::get('/error-404', function () {
        return view('pages.errors.error-404', ['title' => 'Error 404']);
    })->name('error-404');
    Route::get('/admin/error-404', function () {
        return view('pages.errors.error-404', ['title' => 'Error 404']);
    });

    // Chart pages
    Route::get('/line-chart', function () {
        return view('pages.chart.line-chart', ['title' => 'Line Chart']);
    })->name('line-chart');
    Route::get('/admin/line-chart', function () {
        return view('pages.chart.line-chart', ['title' => 'Line Chart']);
    });

    Route::get('/bar-chart', function () {
        return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
    })->name('bar-chart');
    Route::get('/admin/bar-chart', function () {
        return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
    });

    // UI elements pages
    Route::get('/alerts', function () {
        return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
    })->name('alerts');

    Route::get('/avatars', function () {
        return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
    })->name('avatars');

    Route::get('/badge', function () {
        return view('pages.ui-elements.badges', ['title' => 'Badges']);
    })->name('badges');

    Route::get('/buttons', function () {
        return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
    })->name('buttons');

    Route::get('/image', function () {
        return view('pages.ui-elements.images', ['title' => 'Images']);
    })->name('images');

    Route::get('/videos', function () {
        return view('pages.ui-elements.videos', ['title' => 'Videos']);
    })->name('videos');
});

// Frontend Comments & Reactions Submission
Route::post('/comments', [CommentController::class, 'store'])
    ->middleware(['auth', 'active'])
    ->name('comments.store');
Route::post('/posts/{post}/rating', [NovelRatingController::class, 'store'])
    ->middleware(['auth', 'active'])
    ->name('posts.rating.store');
Route::post('/save-reaction', [PostPageController::class, 'saveReaction'])->name('reaction.save');

// Author Follow System
Route::get('/authors/{user}/follow-status', [FollowController::class, 'status'])->name('authors.follow.status');
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/authors/{user}/follow', [FollowController::class, 'follow'])->name('authors.follow');
    Route::delete('/authors/{user}/follow', [FollowController::class, 'unfollow'])->name('authors.unfollow');
});

// Frontend Single Post
Route::get('/post/{slug}', [PostPageController::class, 'show'])->name('frontend.post.show');

// Frontend Author Public Profile (Image 3)
Route::get('/profile/{username}', [AuthorProfileController::class, 'show'])->name('frontend.author.profile');
Route::get('/author/{username}', [AuthorProfileController::class, 'show'])->name('frontend.author.profile.alt');

// Frontend Static Pages & Search
Route::get('/search', [SearchController::class, 'index'])->name('frontend.search');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('frontend.page.show');

// --- Dynamic Frontend Category Pages (Section 5.3) ---
Route::get('/category/{category_slug}', [CategoryPageController::class, 'category'])->name('frontend.category.prefix');
Route::get('/category/{parent_slug}/{subcategory_slug}', [CategoryPageController::class, 'subcategory'])->name('frontend.subcategory.prefix');

// SEO Direct Slugs (fallback pattern)
Route::get('/{category_slug}', [CategoryPageController::class, 'category'])->name('frontend.category');
Route::get('/{parent_slug}/{subcategory_slug}', [CategoryPageController::class, 'subcategory'])->name('frontend.subcategory');
