<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostPageview extends Model
{
    protected $fillable = [
        'post_id',
        'post_user_id',
        'user_id',
        'ip_address',
        'user_agent_hash',
        'viewer_key',
        'view_date',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'post_user_id');
    }
}
