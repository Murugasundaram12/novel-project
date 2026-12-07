<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaImage extends Model
{
    use HasFactory;

    protected $table = 'media_images';

    protected $fillable = [
        'user_id',
        'file_name',
        'file_path',
        'file_size',
    ];

    /**
     * Get the full URL to the image.
     */
    public function getUrlAttribute(): string
    {
        return asset($this->file_path);
    }
}

