<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Competition extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'badge_text',
        'category_id',
        'description',
        'rules',
        'prize_pool',
        'cover_image',
        'start_date',
        'end_date',
        'status',
        'frozen_at',
        'frozen_by',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'frozen_at' => 'datetime',
    ];

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'competition';
        $slug = $base;
        $counter = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(CompetitionEntry::class, 'competition_id');
    }

    public function approvedEntries(): HasMany
    {
        return $this->hasMany(CompetitionEntry::class, 'competition_id')->where('status', 'approved');
    }

    public function isFrozen(): bool
    {
        return $this->frozen_at !== null;
    }

    public function frozenBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'frozen_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(CompetitionAuditLog::class, 'competition_id')->orderByDesc('id');
    }

    public function winners(): HasMany
    {
        return $this->hasMany(CompetitionEntry::class, 'competition_id')
            ->where('status', 'approved')
            ->where('is_disqualified', false)
            ->where('is_winner', true)
            ->orderBy('winner_rank');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CompetitionReview::class, 'competition_id')
            ->where('status', 'approved')
            ->orderByDesc('created_at');
    }

    public function prizes(): HasMany
    {
        return $this->hasMany(CompetitionPrize::class, 'competition_id')
            ->orderBy('position');
    }

    public function maxWinnerPositions(): int
    {
        $configured = $this->relationLoaded('prizes')
            ? $this->prizes->count()
            : $this->prizes()->count();

        return $configured > 0 ? $configured : 3;
    }

    public function computedTotalPrizePool(): float
    {
        $sum = $this->relationLoaded('prizes')
            ? $this->prizes->sum('amount')
            : $this->prizes()->sum('amount');

        return round((float) $sum, 2);
    }

    public function prizeCurrency(): string
    {
        $first = $this->relationLoaded('prizes')
            ? $this->prizes->first()
            : $this->prizes()->first();

        return strtoupper((string) ($first?->currency ?: 'INR'));
    }

    public function formattedPrizePool(): string
    {
        $hasStructured = $this->relationLoaded('prizes')
            ? $this->prizes->isNotEmpty()
            : $this->prizes()->exists();

        if ($hasStructured) {
            return CompetitionPrize::formatCurrencyAmount($this->computedTotalPrizePool(), $this->prizeCurrency());
        }

        if ($this->prize_pool !== null && $this->prize_pool !== '') {
            return is_numeric($this->prize_pool)
                ? CompetitionPrize::formatCurrencyAmount((float) $this->prize_pool, 'INR')
                : (string) $this->prize_pool;
        }

        return 'TBA';
    }

    public function daysLeftLabel(): string
    {
        if (!$this->end_date) {
            return ucfirst($this->status);
        }

        $days = now()->startOfDay()->diffInDays($this->end_date->startOfDay(), false);
        if ($days < 0) {
            return 'Ended';
        }
        if ($days === 0) {
            return 'Ends Today';
        }

        return $days . ' ' . Str::plural('Day', $days) . ' Left';
    }
}
