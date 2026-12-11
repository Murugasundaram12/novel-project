<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthorProfileSettingsController extends Controller
{
    /**
     * Show the authenticated active user's self-service profile edit form.
     */
    public function edit(): View
    {
        $user = Auth::user();

        return view('frontend.author.edit-profile', [
            'user' => $user,
            'title' => 'Edit My Profile - Suja Chandran Novels',
        ]);
    }

    /**
     * Update safe profile fields (name, phone, bio, avatar, social URLs, optional password).
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'about_me' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'facebook_url' => 'nullable|url:http,https|max:500',
            'twitter_url' => 'nullable|url:http,https|max:500',
            'instagram_url' => 'nullable|url:http,https|max:500',
            'youtube_url' => 'nullable|url:http,https|max:500',
            'linkedin_url' => 'nullable|url:http,https|max:500',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $oldAvatar = $user->avatar;
        $newAvatar = $oldAvatar;

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }
            $file = $request->file('avatar');
            $ext = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'avatar_' . Str::uuid() . '.' . $ext;
            $file->move($uploadDir, $filename);
            $newAvatar = 'uploads/avatars/' . $filename;
        }

        $user->name = trim($validated['name']);
        $user->phone = isset($validated['phone']) && trim($validated['phone']) !== '' ? trim($validated['phone']) : null;
        $user->about_me = isset($validated['about_me']) ? trim($validated['about_me']) : null;
        $user->avatar = $newAvatar;
        $user->facebook_url = $validated['facebook_url'] ?? null;
        $user->twitter_url = $validated['twitter_url'] ?? null;
        $user->instagram_url = $validated['instagram_url'] ?? null;
        $user->youtube_url = $validated['youtube_url'] ?? null;
        $user->linkedin_url = $validated['linkedin_url'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($newAvatar !== $oldAvatar && !empty($oldAvatar)) {
            $normalized = ltrim(str_replace('\\', '/', $oldAvatar), '/');
            if (str_starts_with($normalized, 'uploads/avatars/') && is_file(public_path($normalized))) {
                @unlink(public_path($normalized));
            }
        }

        return redirect()->route('profile.self.edit')
            ->with('success', 'Your profile has been updated successfully.');
    }
}
