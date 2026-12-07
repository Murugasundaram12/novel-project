<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $table = 'general_settings';

    protected $guarded = [];

    /**
     * Get or create singleton settings row.
     */
    public static function getSettings()
    {
        return self::firstOrCreate([], [
            'show_home_link' => 1,
            'menu_limit' => 8,
            'comment_system' => 1,
            'comment_approval_system' => 1,
            'post_format_article' => 1,
            'post_format_gallery' => 1,
            'post_format_sorted_list' => 1,
            'post_format_video' => 1,
            'post_format_audio' => 1,
            'post_format_trivia_quiz' => 1,
            'post_format_personality_quiz' => 1,
        ]);
    }
}

