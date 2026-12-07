<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    protected $fillable = ['post_id', 'title', 'description', 'image_path', 'image_description', 'item_order'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}

