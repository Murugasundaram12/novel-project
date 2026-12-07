<?php

use App\Models\Post;
use App\Models\RolePermission;
use Illuminate\Support\Facades\Auth;

if (!function_exists('checkUserPermission')) {
    /**
     * Check if the authenticated user (or specified user) has a given permission.
     */
    function checkUserPermission(string $permission, $user = null): bool
    {
        $user = $user ?? Auth::user();

        if (!$user) {
            return false;
        }

        // Banned users have no permissions
        if ((int)$user->status === 0) {
            return false;
        }

        // Admin always passes all permission checks
        if ($user->role === RolePermission::ROLE_ADMIN) {
            return true;
        }

        return RolePermission::checkPermission($user->role, $permission);
    }
}

if (!function_exists('checkPostOwnership')) {
    /**
     * Check if user has permission to view/edit/delete a specific post.
     *
     * - Admin: can manage all posts.
     * - Moderator: can manage all posts if manage_all_posts is enabled.
     * - Author: can access only posts where user_id == auth()->id() and has manage_own_posts.
     * - User: cannot manage posts.
     */
    function checkPostOwnership($post, $user = null): bool
    {
        $user = $user ?? Auth::user();

        if (!$user || (int)$user->status === 0) {
            return false;
        }

        // Admin always has full access
        if ($user->role === RolePermission::ROLE_ADMIN) {
            return true;
        }

        // Users with manage_all_posts permission (e.g. Moderator) can manage any post
        if (checkUserPermission('manage_all_posts', $user)) {
            return true;
        }

        // Must have manage_own_posts permission
        if (!checkUserPermission('manage_own_posts', $user)) {
            return false;
        }

        $postObj = is_object($post) ? $post : Post::find($post);

        if (!$postObj) {
            return false;
        }

        return (int)$postObj->user_id === (int)$user->id;
    }
}

