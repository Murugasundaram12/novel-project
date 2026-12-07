<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reaction extends Model
{
    use HasFactory;

    protected $table = 'reactions';

    protected $fillable = [
        'post_id',
        're_like',
        're_dislike',
        're_love',
        're_funny',
        're_angry',
        're_sad',
        're_wow',
    ];

    protected $casts = [
        're_like' => 'integer',
        're_dislike' => 'integer',
        're_love' => 'integer',
        're_funny' => 'integer',
        're_angry' => 'integer',
        're_sad' => 'integer',
        're_wow' => 'integer',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}

