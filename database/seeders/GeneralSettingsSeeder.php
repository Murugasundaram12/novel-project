<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('general_settings')->count() === 0) {
            DB::table('general_settings')->insert([
                'comment_system' => 1,
                'comment_approval_system' => 1,
                'post_format_article' => 1,
                'post_format_gallery' => 1,
                'post_format_sorted_list' => 1,
                'post_format_video' => 1,
                'post_format_audio' => 1,
                'post_format_trivia_quiz' => 1,
                'post_format_personality_quiz' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

