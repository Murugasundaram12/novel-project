<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $table = 'pages';

    protected $fillable = [
        'lang_id',
        'title',
        'slug',
        'description',
        'keywords',
        'content',
        'link',
        'page_order',
        'visibility',
        'parent_id',
        'location',
        'page_type',
    ];

    protected $casts = [
        'lang_id' => 'integer',
        'page_order' => 'integer',
        'visibility' => 'boolean',
        'parent_id' => 'integer',
    ];

    /**
     * Parent page / link relationship.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    /**
     * Sub pages / links relationship.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Page::class, 'parent_id')->orderBy('page_order', 'asc');
    }

    /**
     * Scope for visible pages.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('visibility', 1);
    }

    /**
     * Scope for filtering by language.
     */
    public function scopeByLang(Builder $query, int $langId = 1): Builder
    {
        return $query->where('lang_id', $langId);
    }

    /**
     * Scope for main navigation location.
     */
    public function scopeMain(Builder $query): Builder
    {
        return $query->where('location', 'main');
    }

    /**
     * Scope for static pages only.
     */
    public function scopeStaticPages(Builder $query): Builder
    {
        return $query->where('page_type', 'page');
    }

    /**
     * Scope for custom links only.
     */
    public function scopeLinks(Builder $query): Builder
    {
        return $query->where('page_type', 'link');
    }

    /**
     * Generate unique slug for page.
     */
    public static function generateUniqueSlug(string $title, ?int $id = null): string
    {
        $slug = Str::slug($title);
        if (empty($slug)) {
            $slug = 'page-' . time();
        }

        $original = $slug;
        $count = 1;

        while (self::where('slug', $slug)->when($id, fn($q) => $q->where('id', '!=', $id))->exists()) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }
}

