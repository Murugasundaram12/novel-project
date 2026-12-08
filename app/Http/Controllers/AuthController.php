<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show the public registration form.
     */
    public function showSignupForm()
    {
        if (Auth::check()) {
            return checkUserPermission('admin_panel_access', Auth::user())
                ? redirect()->route('dashboard')
                : redirect()->route('home');
        }

        return view('pages.auth.signup', [
            'title' => 'Sign Up',
        ]);
    }

    /**
     * Register a new active reader account (role = user).
     */
    public function register(Request $request)
    {
        if (Auth::check()) {
            return checkUserPermission('admin_panel_access', Auth::user())
                ? redirect()->route('dashboard')
                : redirect()->route('home');
        }

        $cleanFname = trim(strip_tags((string) $request->input('fname')));
        $cleanLname = trim(strip_tags((string) $request->input('lname')));
        $cleanEmail = strtolower(trim((string) $request->input('email')));

        $request->merge([
            'fname' => $cleanFname,
            'lname' => $cleanLname,
            'email' => $cleanEmail,
        ]);

        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:100'],
            'lname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ]);

        $fullName = trim($validated['fname'] . ' ' . $validated['lname']);
        $baseUsername = Str::slug($fullName, '_') ?: 'reader';
        $username = substr($baseUsername, 0, 80);
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = substr($baseUsername, 0, 70) . '_' . $counter++;
        }

        $user = User::create([
            'name' => $fullName,
            'username' => $username,
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
            'slug' => User::generateUniqueSlug($fullName),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Welcome! Your account has been created.');
    }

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
