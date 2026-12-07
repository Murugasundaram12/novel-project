<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostQuizQuestion extends Model
{
    protected $fillable = ['post_id', 'question', 'description', 'image_path', 'answer_format', 'question_order'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(PostQuizAnswer::class, 'question_id');
    }
}

