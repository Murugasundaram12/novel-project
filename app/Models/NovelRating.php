<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NovelRating extends Model
{
    public const REVIEW_STATUS_PENDING = 'pending';
    public const REVIEW_STATUS_APPROVED = 'approved';
    public const REVIEW_STATUS_REJECTED = 'rejected';

    protected $table = 'novel_ratings';

    protected $fillable = [
        'post_id',
        'user_id',
        'rating',
        'review_text',
        'review_status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'post_id' => 'integer',
        'user_id' => 'integer',
        'rating' => 'integer',
        'reviewed_by' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeApprovedReviews(Builder $query): Builder
    {
        return $query->where('review_status', self::REVIEW_STATUS_APPROVED)
            ->whereNotNull('review_text')
            ->where('review_text', '!=', '');
    }

    public function scopePendingReviews(Builder $query): Builder
    {
        return $query->where('review_status', self::REVIEW_STATUS_PENDING)
            ->whereNotNull('review_text')
            ->where('review_text', '!=', '');
    }

    public function scopeRejectedReviews(Builder $query): Builder
    {
        return $query->where('review_status', self::REVIEW_STATUS_REJECTED)
            ->whereNotNull('review_text')
            ->where('review_text', '!=', '');
    }

    public function scopeWithReviewText(Builder $query): Builder
    {
        return $query->whereNotNull('review_text')
            ->where('review_text', '!=', '');
    }
}
