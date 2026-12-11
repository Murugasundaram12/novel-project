<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionEntry extends Model
{
    protected $fillable = [
        'competition_id',
        'post_id',
        'user_id',
        'status',
        'is_winner',
        'winner_rank',
        'winner_title',
        'is_disqualified',
        'disqualification_reason',
        'disqualified_by',
        'disqualified_at',
        'frozen_rank',
        'frozen_score',
        'frozen_views',
        'frozen_comments',
        'frozen_reactions',
        'frozen_prize_position',
        'frozen_prize_title',
        'frozen_prize_amount',
        'frozen_prize_currency',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'is_winner' => 'boolean',
        'is_disqualified' => 'boolean',
        'winner_rank' => 'integer',
        'frozen_rank' => 'integer',
        'frozen_score' => 'float',
        'frozen_views' => 'integer',
        'frozen_comments' => 'integer',
        'frozen_reactions' => 'integer',
        'frozen_prize_position' => 'integer',
        'frozen_prize_amount' => 'float',
        'disqualified_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class, 'competition_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function disqualifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disqualified_by');
    }

    public function resolvedPrizeDisplay(): ?object
    {
        $competition = $this->competition;
        $isFrozen = $competition?->isFrozen() ?? false;

        if ($isFrozen) {
            if ($this->frozen_prize_amount !== null || $this->frozen_prize_title !== null || $this->frozen_prize_position !== null) {
                $curr = strtoupper((string) ($this->frozen_prize_currency ?: 'INR'));
                return (object) [
                    'position' => $this->frozen_prize_position ?? $this->winner_rank,
                    'title' => $this->frozen_prize_title ?: ($this->winner_title ?: 'Winner'),
                    'amount' => $this->frozen_prize_amount,
                    'currency' => $curr,
                    'formatted' => $this->frozen_prize_amount !== null
                        ? CompetitionPrize::formatCurrencyAmount((float) $this->frozen_prize_amount, $curr)
                        : null,
                    'is_legacy' => false,
                ];
            }

            // Legacy frozen competition without per-winner frozen prize snapshot (e.g. Competition ID 1)
            return (object) [
                'position' => $this->winner_rank,
                'title' => $this->winner_title ?: 'Winner',
                'amount' => null,
                'currency' => 'INR',
                'formatted' => null,
                'legacy_pool' => $competition?->formattedPrizePool(),
                'is_legacy' => true,
            ];
        }

        if ($competition && $this->winner_rank) {
            $prizes = $competition->relationLoaded('prizes')
                ? $competition->prizes
                : $competition->prizes()->get();

            $matched = $prizes->firstWhere('position', (int) $this->winner_rank);
            if ($matched) {
                return (object) [
                    'position' => $matched->position,
                    'title' => $matched->title,
                    'amount' => (float) $matched->amount,
                    'currency' => $matched->currency,
                    'formatted' => CompetitionPrize::formatCurrencyAmount((float) $matched->amount, $matched->currency),
                    'is_legacy' => false,
                ];
            }
        }

        return (object) [
            'position' => $this->winner_rank,
            'title' => $this->winner_title ?: 'Winner',
            'amount' => null,
            'currency' => 'INR',
            'formatted' => null,
            'legacy_pool' => $competition?->formattedPrizePool(),
            'is_legacy' => true,
        ];
    }
}
