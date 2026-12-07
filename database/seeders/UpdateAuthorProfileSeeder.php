<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateAuthorProfileSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->where('id', 1)->update([
            'slug' => 'sujachandran',
            'name' => 'Sujachandran',
            'about_me' => 'நானும் ரவுடிதான்பா',
        ]);

        $user4 = \App\Models\User::find(4);
        if ($user4 && empty($user4->slug)) {
            $user4->slug = \App\Models\User::generateUniqueSlug($user4->username, 4);
            $user4->save();
        }
    }
}

