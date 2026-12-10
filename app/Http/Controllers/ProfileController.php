<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show profile edit view.
     */
    public function edit()
    {
        $user = Auth::user();

        return view('pages.profile', [
            'title' => 'User Profile',
            'user' => $user,
        ]);
    }

    /**
     * Update user email and/or password.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'email.required' => '(Email is required).',
            'email.email' => '(Please enter a valid email address).',
            'email.unique' => '(This email is already in use).',
            'password.min' => '(Password must be at least 6 characters).',
            'password.confirmed' => '(Password confirmation does not match).',
        ]);

        $user->email = trim(strtolower($validated['email']));

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $target = checkUserPermission('admin_panel_access', $user)
            ? url('/admin/profile')
            : route('profile');

        return redirect($target)
            ->with('success', '(Profile updated successfully)!');
    }
}

