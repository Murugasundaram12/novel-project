<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class RolePermission extends Model
{
    use HasFactory;

    protected $table = 'roles_permissions';

    public const ROLE_ADMIN = 'admin';
    public const ROLE_MODERATOR = 'moderator';
    public const ROLE_AUTHOR = 'author';
    public const ROLE_USER = 'user';

    public const PERMISSIONS = [
        'admin_panel_access' => 'Admin Panel Access',
        'add_post' => 'Add Post',
        'manage_all_posts' => 'Manage All Posts',
        'manage_own_posts' => 'Manage Own Posts',
        'manage_users' => 'Manage Users',
        'change_user_roles' => 'Change User Roles',
        'manage_categories' => 'Manage Categories',
        'manage_comments' => 'Manage Comments',
        'manage_advertisements' => 'Manage Advertisements',
        'general_settings' => 'General Settings',
    ];

    protected $fillable = [
        'role',
        'admin_panel_access',
        'add_post',
        'manage_all_posts',
        'manage_own_posts',
        'manage_users',
        'change_user_roles',
        'manage_categories',
        'manage_comments',
        'manage_advertisements',
        'general_settings',
    ];

    protected $casts = [
        'admin_panel_access' => 'boolean',
        'add_post' => 'boolean',
        'manage_all_posts' => 'boolean',
        'manage_own_posts' => 'boolean',
        'manage_users' => 'boolean',
        'change_user_roles' => 'boolean',
        'manage_categories' => 'boolean',
        'manage_comments' => 'boolean',
        'manage_advertisements' => 'boolean',
        'general_settings' => 'boolean',
    ];

    /**
     * Clear cached permissions.
     */
    public static function clearPermissionCache(): void
    {
        Cache::forget('all_roles_permissions');
        foreach ([self::ROLE_ADMIN, self::ROLE_MODERATOR, self::ROLE_AUTHOR, self::ROLE_USER] as $r) {
            Cache::forget("role_permissions_{$r}");
        }
    }

    /**
     * Check if a role has a specific permission.
     */
    public static function checkPermission(string $role, string $permission): bool
    {
        if ($role === self::ROLE_ADMIN) {
            return true;
        }

        $perms = Cache::remember("role_permissions_{$role}", 3600, function () use ($role) {
            return self::where('role', $role)->first();
        });

        if (!$perms) {
            return false;
        }

        return (bool)($perms->{$permission} ?? false);
    }
}

