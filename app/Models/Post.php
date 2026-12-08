<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Post extends Model
{
    const FORMAT_ARTICLE = 'article';
    const FORMAT_GALLERY = 'gallery';
    const FORMAT_SORTED_LIST = 'sorted_list';
    const FORMAT_VIDEO = 'video';
    const FORMAT_AUDIO = 'audio';
    const FORMAT_TRIVIA_QUIZ = 'trivia_quiz';
    const FORMAT_PERSONALITY_QUIZ = 'personality_quiz';

    protected $fillable = [
        'lang_id',
        'title',
        'title_slug',
        'summary',
        'keywords',
        'category_id',
        'subcategory_id',
        'user_id',
        'post_type',
        'content',
        'image_big',
        'image_default',
        'image_slider',
        'image_mid',
        'image_small',
        'image_url',
        'image_description',
        'optional_url',
        'need_auth',
        'is_slider',
        'is_featured',
        'is_recommended',
        'is_breaking',
        'is_scheduled',
        'visibility',
        'show_right_column',
        'show_item_numbers',
        'status',
        'video_url',
        'video_embed_code',
        'video_path',
        'audio_path',
        'date_published',
    ];

    protected $casts = [
        'need_auth' => 'boolean',
        'is_slider' => 'boolean',
        'is_featured' => 'boolean',
        'is_recommended' => 'boolean',
        'is_breaking' => 'boolean',
        'is_scheduled' => 'boolean',
        'visibility' => 'boolean',
        'show_right_column' => 'boolean',
        'status' => 'integer',
        'date_published' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tags', 'post_id', 'tag_id');
    }

    public function additionalImages(): HasMany
    {
        return $this->hasMany(PostImage::class, 'post_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(PostFile::class, 'post_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id');
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id')->where('status', 1)->where('parent_id', 0)->orderBy('created_at', 'desc');
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class, 'post_id')->orderBy('item_order', 'asc');
    }

    public function sortedListItems(): HasMany
    {
        return $this->hasMany(SortedListItem::class, 'post_id')->orderBy('item_order', 'asc');
    }

    public function quizQuestions(): HasMany
    {
        return $this->hasMany(PostQuizQuestion::class, 'post_id')->orderBy('question_order', 'asc');
    }

    public function quizResults(): HasMany
    {
        return $this->hasMany(PostQuizResult::class, 'post_id')->orderBy('result_order', 'asc');
    }

    public function reactions(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Reaction::class, 'post_id');
    }

    public function pageviewsLog(): HasMany
    {
        return $this->hasMany(PostPageview::class, 'post_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(NovelRating::class, 'post_id');
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(NovelRating::class, 'post_id')
            ->approvedReviews()
            ->orderByDesc('updated_at');
    }

    /**
     * Build real-time rating summary (average, total count, and 5..1 star distribution).
     */
    public function getRatingSummary(): array
    {
        $rows = $this->ratings()
            ->selectRaw('rating, COUNT(*) as aggregate_count')
            ->groupBy('rating')
            ->pluck('aggregate_count', 'rating');

        $distribution = [
            5 => (int) ($rows[5] ?? 0),
            4 => (int) ($rows[4] ?? 0),
            3 => (int) ($rows[3] ?? 0),
            2 => (int) ($rows[2] ?? 0),
            1 => (int) ($rows[1] ?? 0),
        ];

        $totalCount = array_sum($distribution);
        $weightedSum = 0;
        foreach ($distribution as $stars => $count) {
            $weightedSum += $stars * $count;
        }

        $average = $totalCount > 0 ? round($weightedSum / $totalCount, 1) : 0.0;

        return [
            'average' => $average,
            'average_formatted' => number_format($average, 1),
            'count' => $totalCount,
            'distribution' => $distribution,
        ];
    }

    // Scopes
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 1)->where('visibility', 1);
    }

    public function scopeVisibleOnWebsite(Builder $query): Builder
    {
        return $query->published()
            ->when(!auth()->check(), fn (Builder $publicQuery) => $publicQuery->where('need_auth', false))
            ->where(function (Builder $scheduledQuery) {
                $scheduledQuery->where('is_scheduled', false)
                    ->orWhereNull('date_published')
                    ->orWhere('date_published', '<=', now());
            });
    }

    public function scopeDrafts(Builder $query): Builder
    {
        return $query->where('status', 0);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', 1);
    }

    public function scopeSlider(Builder $query): Builder
    {
        return $query->where('is_slider', 1);
    }

    public function scopeBreaking(Builder $query): Builder
    {
        return $query->where('is_breaking', 1);
    }

    public function scopeRecommended(Builder $query): Builder
    {
        return $query->where('is_recommended', 1);
    }

    /**
     * Generate unique SEO-friendly slug supporting Tamil & English script.
     */
    public static function generateSlug(?string $customSlug, string $title, ?int $ignoreId = null): string
    {
        $source = !empty(trim($customSlug ?? '')) ? $customSlug : $title;

        // Custom regex keeping Unicode letters, combining vowels, and digits
        $clean = preg_replace('/[^\p{L}\p{M}\p{Nd}\d]+/u', '-', mb_strtolower(trim($source), 'UTF-8'));
        $slug = trim($clean, '-');

        if (empty($slug)) {
            $slug = 'post-' . time();
        }

        $originalSlug = $slug;
        $counter = 1;
        while (self::where('title_slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $counter++;
            $slug = "{$originalSlug}-{$counter}";
        }

        return $slug;
    }

    /**
     * Get image URL fallback.
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->attributes['image_default'])) {
            return asset($this->attributes['image_default']);
        }
        if (!empty($this->attributes['image_big'])) {
            return asset($this->attributes['image_big']);
        }
        if (!empty($this->attributes['image_url'])) {
            return $this->attributes['image_url'];
        }
        return asset('images/carousel/carousel-01.png');
    }
}
