<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostQuizResult extends Model
{
    protected $fillable = [
        'post_id',
        'result_title',
        'description',
        'image_path',
        'min_correct_count',
        'max_correct_count',
        'result_order',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}

