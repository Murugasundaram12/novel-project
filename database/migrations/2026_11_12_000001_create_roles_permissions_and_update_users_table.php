<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 50)->default('user')->index()->after('password');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->tinyInteger('status')->default(1)->index()->after('role'); // 1 = active, 0 = banned
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('status');
            }
        });

        // Ensure existing users have a username and admin role if admin
        $users = DB::table('users')->get();
        foreach ($users as $u) {
            $updates = [];
            if (empty($u->username)) {
                $base = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', explode('@', $u->email)[0]));
                $uname = $base ?: 'user_' . $u->id;
                // Ensure unique
                $existing = DB::table('users')->where('username', $uname)->where('id', '!=', $u->id)->exists();
                if ($existing) {
                    $uname = $uname . '_' . $u->id;
                }
                $updates['username'] = $uname;
            }

            if (str_contains(strtolower($u->email), 'admin@gmail')) {
                $updates['role'] = 'admin';
                $updates['status'] = 1;
            }

            if (!empty($updates)) {
                DB::table('users')->where('id', $u->id)->update($updates);
            }
        }

        // 2. Create roles_permissions table
        if (!Schema::hasTable('roles_permissions')) {
            Schema::create('roles_permissions', function (Blueprint $table) {
                $table->id();
                $table->string('role', 50)->unique();
                $table->boolean('admin_panel_access')->default(false);
                $table->boolean('add_post')->default(false);
                $table->boolean('manage_all_posts')->default(false);
                $table->boolean('manage_own_posts')->default(false);
                $table->boolean('manage_users')->default(false);
                $table->boolean('change_user_roles')->default(false);
                $table->boolean('manage_categories')->default(false);
                $table->boolean('manage_comments')->default(false);
                $table->boolean('manage_advertisements')->default(false);
                $table->boolean('general_settings')->default(false);
                $table->timestamps();
            });

            // Default Matrix Seeding
            $now = now();
            DB::table('roles_permissions')->insert([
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles_permissions');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'avatar')) {
                $table->dropColumn('avatar');
            }
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
        });
    }
};

