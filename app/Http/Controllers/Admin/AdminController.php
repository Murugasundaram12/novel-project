<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * User Listing.
     */
    public function users(Request $request)
    {
        if (!checkUserPermission('manage_users')) {
            abort(403, 'Unauthorized. Missing manage_users permission.');
        }

        $query = User::query()->orderBy('id', 'desc');

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($b) use ($q) {
                $b->where('name', 'like', "%{$q}%")
                  ->orWhere('username', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', (int)$request->input('status'));
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', [
            'title' => 'Users Management',
            'users' => $users,
            'roles' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_MODERATOR => 'Moderator',
                User::ROLE_AUTHOR => 'Author',
                User::ROLE_USER => 'User',
            ],
        ]);
    }

    /**
     * Show form to add a new user.
     */
    public function addUser()
    {
        if (!checkUserPermission('manage_users')) {
            abort(403, 'Unauthorized. Missing manage_users permission.');
        }

        return view('admin.users.create', [
            'title' => 'Add User',
            'roles' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_MODERATOR => 'Moderator',
                User::ROLE_AUTHOR => 'Author',
                User::ROLE_USER => 'User',
            ],
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function addUserPost(Request $request)
    {
        if (!checkUserPermission('manage_users')) {
            abort(403, 'Unauthorized. Missing manage_users permission.');
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:120',
            'username' => 'required|string|alpha_dash|max:100|unique:users,username',
            'slug' => 'nullable|string|max:150|unique:users,slug',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string|in:admin,moderator,author,user',
            'status' => 'required|in:0,1',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Non-admin users cannot create admin accounts
        if ($validated['role'] === User::ROLE_ADMIN && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Only Super Administrators can create Admin accounts.');
        }

        $avatarPath = null;
        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $avatarFile = $request->file('avatar');
            $ext = strtolower($avatarFile->extension() ?: $avatarFile->getClientOriginalExtension() ?: 'jpg');
            $filename = 'avatar_' . Str::uuid() . '.' . $ext;
            $avatarFile->move($uploadDir, $filename);
            $avatarPath = 'uploads/avatars/' . $filename;
        }

        User::create([
            'name' => !empty($validated['name']) ? trim($validated['name']) : $validated['username'],
            'username' => $validated['username'],
            'slug' => !empty($validated['slug']) ? User::generateUniqueSlug($validated['slug']) : User::generateUniqueSlug($validated['username']),
            'email' => strtolower($validated['email']),
            'phone' => isset($validated['phone']) ? trim($validated['phone']) : null,
            'avatar' => $avatarPath,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => (int)$validated['status'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User added successfully!');
    }

    /**
     * Show form to edit user.
     */
    public function editUser(User $user)
    {
        if (!checkUserPermission('manage_users')) {
            abort(403, 'Unauthorized. Missing manage_users permission.');
        }

        // Non-admins cannot edit admin accounts
        if ($user->role === User::ROLE_ADMIN && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'You do not have permission to edit an Administrator account.');
        }

        return view('admin.users.edit', [
            'title' => 'Edit User - ' . ($user->username ?? $user->name),
            'user' => $user,
            'roles' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_MODERATOR => 'Moderator',
                User::ROLE_AUTHOR => 'Author',
                User::ROLE_USER => 'User',
            ],
        ]);
    }

    /**
     * Update an existing user.
     */
    public function updateUser(Request $request, User $user)
    {
        if (!checkUserPermission('manage_users')) {
            abort(403, 'Unauthorized. Missing manage_users permission.');
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:120',
            'username' => 'required|string|max:100|unique:users,username,' . $user->id,
            'slug' => 'nullable|string|max:150|unique:users,slug,' . $user->id,
            'about_me' => 'nullable|string',
            'facebook_url' => 'nullable|url:http,https|max:500',
            'twitter_url' => 'nullable|url:http,https|max:500',
            'instagram_url' => 'nullable|url:http,https|max:500',
            'pinterest_url' => 'nullable|url:http,https|max:500',
            'linkedin_url' => 'nullable|url:http,https|max:500',
            'vk_url' => 'nullable|url:http,https|max:500',
            'youtube_url' => 'nullable|url:http,https|max:500',
            'balance' => 'nullable|numeric',
            'total_pageviews' => 'nullable|integer',
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'nullable|string|in:admin,moderator,author,user',
            'status' => 'nullable|in:0,1',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Prevent users from changing their own administrative privileges or banning themselves
        if ((int)$user->id === (int)Auth::id()) {
            if ($request->filled('role') && $validated['role'] !== $user->role) {
                return back()->withErrors(['role' => 'You cannot change your own role.'])->withInput();
            }
            if ($request->has('status') && (int)$validated['status'] === 0) {
                return back()->withErrors(['status' => 'You cannot ban your own account.'])->withInput();
            }
        }

        // Role-change authorization: changing a role requires change_user_roles or admin role
        $roleChanged = $request->filled('role') && $validated['role'] !== $user->role;
        if ($roleChanged && !checkUserPermission('change_user_roles') && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Unauthorized. Missing change_user_roles permission.');
        }

        // Non-admins cannot modify admin accounts or elevate users to admin
        if (($user->role === User::ROLE_ADMIN || ($request->filled('role') && $validated['role'] === User::ROLE_ADMIN)) && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Only Super Administrators can manage Admin accounts.');
        }

        $rawSlug = !empty($validated['slug'])
            ? $validated['slug']
            : ($user->slug ?: $validated['username']);

        $slug = User::generateUniqueSlug($rawSlug, $user->id);

        $updateData = [
            'username' => $validated['username'],
            'name' => $request->filled('name') ? $request->input('name') : $validated['username'],
            'slug' => $slug,
            'phone' => $request->has('phone') ? trim((string) $request->input('phone')) : $user->phone,
            'about_me' => $request->input('about_me'),
            'facebook_url' => $request->input('facebook_url'),
            'twitter_url' => $request->input('twitter_url'),
            'instagram_url' => $request->input('instagram_url'),
            'pinterest_url' => $request->input('pinterest_url'),
            'linkedin_url' => $request->input('linkedin_url'),
            'vk_url' => $request->input('vk_url'),
            'youtube_url' => $request->input('youtube_url'),
            'balance' => $request->has('balance') ? (float)$request->input('balance') : $user->balance,
            'total_pageviews' => $request->has('total_pageviews') ? (int)$request->input('total_pageviews') : $user->total_pageviews,
        ];

        $oldAvatar = $user->avatar;
        $newAvatarPath = null;
        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $avatarFile = $request->file('avatar');
            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower($avatarFile->extension() ?: $avatarFile->getClientOriginalExtension() ?: 'jpg');
            $filename = 'avatar_' . $user->id . '_' . Str::uuid() . '.' . $ext;
            $avatarFile->move($uploadDir, $filename);
            $newAvatarPath = 'uploads/avatars/' . $filename;
            $updateData['avatar'] = $newAvatarPath;
        }

        if ($request->filled('email')) {
            $updateData['email'] = strtolower($validated['email']);
        }
        if ($roleChanged) {
            $updateData['role'] = $validated['role'];
        }
        if ($request->has('status')) {
            $updateData['status'] = (int)$validated['status'];
        }
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        if ($newAvatarPath !== null && $oldAvatar && str_starts_with($oldAvatar, 'uploads/avatars/') && File::exists(public_path($oldAvatar))) {
            File::delete(public_path($oldAvatar));
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Safely delete an eligible user account.
     */
    public function deleteUser(User $user)
    {
        if (!checkUserPermission('manage_users')) {
            abort(403, 'Unauthorized. Missing manage_users permission.');
        }

        if ((int) $user->id === (int) Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ((int) $user->id === 1) {
            return back()->with('error', 'Primary administrator account cannot be deleted.');
        }

        if ($user->role === User::ROLE_ADMIN && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Only Super Administrators can delete Admin accounts.');
        }

        if ($user->posts()->exists()) {
            return back()->with('error', 'Cannot delete this user because they have authored stories. Reassign or remove their stories first.');
        }

        $avatarPath = $user->avatar;

        DB::transaction(function () use ($user) {
            $user->followers()->detach();
            $user->following()->detach();
            $user->delete();
        });

        if ($avatarPath && str_starts_with($avatarPath, 'uploads/avatars/') && File::exists(public_path($avatarPath))) {
            File::delete(public_path($avatarPath));
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }

    /**
     * Change user role.
     */
    public function changeUserRolePost(Request $request)
    {
        if (!checkUserPermission('change_user_roles') && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Unauthorized. Missing change_user_roles permission.');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|string|in:admin,moderator,author,user',
        ]);

        $targetUser = User::findOrFail($validated['user_id']);

        // Prevent modifying own administrative role
        if ((int)$targetUser->id === (int)Auth::id()) {
            return back()->withErrors(['role' => 'You cannot change your own role.']);
        }

        // Non-admins cannot elevate to admin or change an existing admin's role
        if (($targetUser->role === User::ROLE_ADMIN || $validated['role'] === User::ROLE_ADMIN) && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Only Super Administrators can assign or modify the Admin role.');
        }

        $targetUser->update(['role' => $validated['role']]);

        return redirect()->back()
            ->with('success', "{$targetUser->username}   ({$validated['role']})   (Role updated successfully)!");
    }

    /**
     * Toggle user status (Activate / Ban).
     */
    public function changeUserStatusPost(Request $request)
    {
        if (!checkUserPermission('manage_users')) {
            abort(403, 'Unauthorized. Missing manage_users permission.');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:0,1',
        ]);

        $targetUser = User::findOrFail($validated['user_id']);

        // Prevent self-banning
        if ((int)$targetUser->id === (int)Auth::id()) {
            return back()->withErrors(['status' => 'You cannot change your own account status.']);
        }

        // Non-admins cannot ban admin accounts
        if ($targetUser->role === User::ROLE_ADMIN && Auth::user()->role !== User::ROLE_ADMIN) {
            abort(403, 'You do not have permission to ban an Administrator.');
        }

        $targetUser->update(['status' => (int)$validated['status']]);

        $statusText = (int)$validated['status'] === 1 ? 'Activated ()' : 'Banned ()';

        return redirect()->back()
            ->with('success', "{$targetUser->username} status updated to {$statusText}!");
    }

    /**
     * Roles & Permissions Management Page.
     */
    public function rolesPermissions()
    {
        if (Auth::user()->role !== User::ROLE_ADMIN && !checkUserPermission('general_settings')) {
            abort(403, 'Access denied. You do not have permission to manage roles & permissions.');
        }

        $rolesPermissions = RolePermission::all()->keyBy('role');

        return view('admin.roles.permissions', [
            'title' => 'Roles & Permissions',
            'rolesPermissions' => $rolesPermissions,
            'permissions' => RolePermission::PERMISSIONS,
            'roleNames' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_MODERATOR => 'Moderator',
                User::ROLE_AUTHOR => 'Author',
                User::ROLE_USER => 'User',
            ],
        ]);
    }

    /**
     * Update Roles & Permissions Matrix.
     */
    public function rolesPermissionsPost(Request $request)
    {
        if (Auth::user()->role !== User::ROLE_ADMIN && !checkUserPermission('general_settings')) {
            abort(403, 'Access denied. You do not have permission to manage roles & permissions.');
        }

        $submittedPermissions = $request->input('permissions', []); // [role => [perm => 1]]

        $validRoles = [User::ROLE_MODERATOR, User::ROLE_AUTHOR, User::ROLE_USER];
        $allPermKeys = array_keys(RolePermission::PERMISSIONS);

        foreach ($validRoles as $role) {
            $roleData = [];
            foreach ($allPermKeys as $permKey) {
                // Admin role is handled separately to prevent accidental lockout
                $roleData[$permKey] = isset($submittedPermissions[$role][$permKey]) ? 1 : 0;
            }

            // Enforce role restrictions: Moderator cannot have general_settings
            if ($role === User::ROLE_MODERATOR) {
                $roleData['general_settings'] = 0;
            }

            // Author cannot manage users or settings or change roles or manage all posts
            if ($role === User::ROLE_AUTHOR) {
                $roleData['manage_all_posts'] = 0;
                $roleData['manage_users'] = 0;
                $roleData['change_user_roles'] = 0;
                $roleData['general_settings'] = 0;
            }

            // User has no admin panel access or management permissions
            if ($role === User::ROLE_USER) {
                $roleData['admin_panel_access'] = 0;
                $roleData['add_post'] = 0;
                $roleData['manage_all_posts'] = 0;
                $roleData['manage_own_posts'] = 0;
                $roleData['manage_users'] = 0;
                $roleData['change_user_roles'] = 0;
                $roleData['manage_categories'] = 0;
                $roleData['manage_comments'] = 0;
                $roleData['manage_advertisements'] = 0;
                $roleData['general_settings'] = 0;
            }

            RolePermission::updateOrCreate(['role' => $role], $roleData);
        }

        // Admin must ALWAYS retain full permissions
        $adminData = [];
        foreach ($allPermKeys as $permKey) {
            $adminData[$permKey] = 1;
        }
        RolePermission::updateOrCreate(['role' => User::ROLE_ADMIN], $adminData);

        // Clear cache
        RolePermission::clearPermissionCache();

        return redirect()->route('admin.roles_permissions')
            ->with('success', 'Permissions updated successfully!');
    }
}

