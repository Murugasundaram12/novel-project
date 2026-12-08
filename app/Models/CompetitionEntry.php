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
}
