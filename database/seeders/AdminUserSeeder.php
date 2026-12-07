<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed default roles permissions if not already present
        if (RolePermission::count() === 0) {
            $now = now();
            RolePermission::insert([
                [
                    'role' => 'admin',
                    'admin_panel_access' => true,
                    'add_post' => true,
                    'manage_all_posts' => true,
                    'manage_own_posts' => true,
                    'manage_users' => true,
                    'change_user_roles' => true,
                    'manage_categories' => true,
                    'manage_comments' => true,
                    'manage_advertisements' => true,
                    'general_settings' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'role' => 'moderator',
                    'admin_panel_access' => true,
                    'add_post' => true,
                    'manage_all_posts' => true,
                    'manage_own_posts' => true,
                    'manage_users' => true,
                    'change_user_roles' => false,
                    'manage_categories' => true,
                    'manage_comments' => true,
                    'manage_advertisements' => true,
                    'general_settings' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'role' => 'author',
                    'admin_panel_access' => true,
                    'add_post' => true,
                    'manage_all_posts' => false,
                    'manage_own_posts' => true,
                    'manage_users' => false,
                    'change_user_roles' => false,
                    'manage_categories' => false,
                    'manage_comments' => false,
                    'manage_advertisements' => false,
                    'general_settings' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'role' => 'user',
                    'admin_panel_access' => false,
                    'add_post' => false,
                    'manage_all_posts' => false,
                    'manage_own_posts' => false,
                    'manage_users' => false,
                    'change_user_roles' => false,
                    'manage_categories' => false,
                    'manage_comments' => false,
                    'manage_advertisements' => false,
                    'general_settings' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Sujachandran',
                'username' => 'admin',
                'slug' => 'sujachandran',
                'about_me' => 'நானும் ரவுடிதான்பா',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 1,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@gmail.con'],
            [
                'name' => 'Admin',
                'username' => 'admin_con',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 1,
                'email_verified_at' => now(),
            ]
        );
    }
}
