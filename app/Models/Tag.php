<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = ['tag', 'tag_slug'];

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_tags', 'tag_id', 'post_id');
    }

    /**
     * Find or create tags from comma-separated string or array.
     */
    public static function syncPostTags(Post $post, $tagsInput): void
    {
        if (empty($tagsInput)) {
            $post->tags()->detach();
            return;
        }

        $tagNames = is_array($tagsInput) ? $tagsInput : array_map('trim', explode(',', $tagsInput));
        $tagIds = [];

        foreach ($tagNames as $name) {
            $cleanName = trim($name);
            if ($cleanName === '') continue;

            $slug = Str::slug($cleanName);
            if ($slug === '') {
                $slug = 'tag-' . md5($cleanName);
            }

            $tag = self::firstOrCreate(
                ['tag_slug' => $slug],
                ['tag' => $cleanName]
            );

            $tagIds[] = $tag->id;
        }

        $post->tags()->sync($tagIds);
    }
}

