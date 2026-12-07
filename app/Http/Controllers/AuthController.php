<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('pages.auth.signin', [
            'title' => 'Admin Sign In'
        ]);
    }

    /**
     * Process user authentication.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $email = trim(strtolower($credentials['email']));

        // Support admin@gmail.con or admin@gmail.com seamlessly
        if ($email === 'admin@gmail.con') {
            $email = 'admin@gmail.com';
        }

        $remember = $request->boolean('remember');

        // Check if user exists and is banned before logging in
        $targetUser = \App\Models\User::where('email', $email)
            ->orWhere('email', $credentials['email'])
            ->first();

        if ($targetUser && $targetUser->isBanned()) {
            return back()->withErrors([
                'email' => 'Your account has been banned. Please contact the administrator.',
            ])->withInput($request->only('email'));
        }

        if (Auth::attempt(['email' => $email, 'password' => $credentials['password']], $remember) ||
            Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            
            $user = Auth::user();
            if ($user->isBanned()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Your account has been banned. Please contact the administrator.',
                ])->withInput($request->only('email'));
            }

            $request->session()->regenerate();

            if (!checkUserPermission('admin_panel_access', $user)) {
                return redirect()->route('home')->with('info', 'Logged in as reader.');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password. Please use admin@gmail.com and admin123',
        ])->withInput($request->only('email'));
    }

    /**
     * Log out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
