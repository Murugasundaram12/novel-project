<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Helpers/PermissionHelper.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share menuCategories and homeCategories globally with frontend views if database table exists
        View::composer(['welcome', 'pages.frontend.*', 'frontend.post.*', 'frontend.author.*'], function ($view) {
            try {
                if (Schema::hasTable('categories')) {
                    $view->with('menuCategories', Category::getNavTree());
                    $view->with('homeCategories', Category::getHomepageBlocks());
                }
            } catch (\Throwable $e) {
                // Graceful fallback during setup or migration
            }
        });
    }
}
