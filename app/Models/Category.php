<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'lang_id',
        'name',
        'name_slug',
        'parent_id',
        'description',
        'keywords',
        'color',
        'block_type',
        'category_order',
        'show_at_homepage',
        'show_on_menu',
    ];

    protected $casts = [
        'lang_id' => 'integer',
        'parent_id' => 'integer',
        'category_order' => 'integer',
        'show_at_homepage' => 'boolean',
        'show_on_menu' => 'boolean',
    ];

    /**
     * Parent category relationship.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Subcategories relationship.
     */
    public function subcategories(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('category_order', 'asc');
    }

    /**
     * Active subcategories visible in menu.
     */
    public function menuSubcategories(): HasMany
    {
        return $this->subcategories()->where('show_on_menu', true);
    }

    /**
     * Scope: Only parent categories (parent_id = 0)
     */
    public function scopeParents($query, $langId = 1)
    {
        return $query->where('parent_id', 0)
            ->when($langId, fn($q) => $q->where('lang_id', $langId))
            ->orderBy('category_order', 'asc');
    }

    /**
     * Scope: Only subcategories (parent_id > 0)
     */
    public function scopeOnlySubcategories($query, $langId = 1)
    {
        return $query->where('parent_id', '>', 0)
            ->when($langId, fn($q) => $q->where('lang_id', $langId))
            ->orderBy('category_order', 'asc');
    }

    /**
     * Helper to query only subcategories directly.
     */
    public static function onlySubcategoriesQuery($langId = null)
    {
        return self::where('parent_id', '>', 0)
            ->when($langId, fn($q) => $q->where('lang_id', $langId))
            ->orderBy('category_order', 'asc');
    }

    /**
     * Scope: Visible in Menu
     */
    public function scopeShowOnMenu($query)
    {
        return $query->where('show_on_menu', true);
    }

    /**
     * Scope: Visible on Homepage
     */
    public function scopeShowAtHomepage($query)
    {
        return $query->where('show_at_homepage', true);
    }

    /**
     * Check if this category is a parent.
     */
    public function isParent(): bool
    {
        return (int) $this->parent_id === 0;
    }

    /**
     * Check if this category is a subcategory.
     */
    public function isSubcategory(): bool
    {
        return (int) $this->parent_id > 0;
    }

    /**
     * Generate SEO friendly slug supporting Tamil and English unicode.
     */
    public static function generateSlug(?string $slugInput, string $fallbackName, ?int $ignoreId = null): string
    {
        $raw = !empty(trim((string)$slugInput)) ? $slugInput : $fallbackName;
        
        // Clean and slugify keeping unicode letters & numbers
        $slug = preg_replace('/[^\p{L}\p{M}\p{Nd}\d]+/u', '-', $raw);
        $slug = trim((string)$slug, '-');
        $slug = mb_strtolower($slug, 'UTF-8');

        if (empty($slug)) {
            $slug = 'category-' . time();
        }

        // Ensure unique slug in categories table
        $originalSlug = $slug;
        $counter = 1;
        while (self::where('name_slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $counter++;
            $slug = "{$originalSlug}-{$counter}";
        }

        return $slug;
    }

    /**
     * Invalidate cached category data across website.
     */
    public static function resetCacheDataOnChange(): void
    {
        Cache::forget('nav_categories_tree');
        Cache::forget('homepage_category_blocks');
        Cache::forget('all_parent_categories');
    }

    /**
     * Get navigation categories tree with subcategories cached.
     */
    public static function getNavTree()
    {
        return Cache::rememberForever('nav_categories_tree', function () {
            return self::parents()
                ->with(['menuSubcategories' => function ($q) {
                    $q->orderBy('category_order', 'asc');
                }])
                ->showOnMenu()
                ->orderBy('category_order', 'asc')
                ->get();
        });
    }

    /**
     * Get homepage categories with subcategories cached.
     */
    public static function getHomepageBlocks()
    {
        return Cache::rememberForever('homepage_category_blocks', function () {
            return self::parents()
                ->showAtHomepage()
                ->with('subcategories')
                ->orderBy('category_order', 'asc')
                ->get();
        });
    }

    /**
     * Boot model events for cascade color updates and cache clearing.
     */
    protected static function booted(): void
    {
        static::saved(function (Category $category) {
            // If parent color changed, synchronize all child subcategories' colors
            if ($category->isParent() && $category->wasChanged('color')) {
                self::where('parent_id', $category->id)->update([
                    'color' => $category->color
                ]);
            }
            self::resetCacheDataOnChange();
        });

        static::deleted(function () {
            self::resetCacheDataOnChange();
        });
    }
}
