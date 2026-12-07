<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Ensure the authenticated user exists and has active status (status === 1).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please sign in to perform this action.',
                ], 401);
            }

            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user || !$user->isActive()) {
            Auth::logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is banned or inactive.',
                ], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been banned. Please contact the administrator.',
            ]);
        }

        return $next($request);
    }
}
