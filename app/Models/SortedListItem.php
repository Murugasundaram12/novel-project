<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SortedListItem extends Model
{
    protected $fillable = ['post_id', 'title', 'content', 'image_path', 'image_description', 'item_order'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}

