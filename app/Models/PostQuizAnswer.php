<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostQuizAnswer extends Model
{
    protected $fillable = [
        'question_id',
        'post_id',
        'answer_text',
        'image_path',
        'is_correct',
        'assigned_result_id',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(PostQuizQuestion::class, 'question_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(PostQuizResult::class, 'assigned_result_id');
    }
}

