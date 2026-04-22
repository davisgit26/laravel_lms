<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // ─── Step 1: Must be logged in ────────────────────────────────────
        if (!Auth::check()) {
            session(['url.intended' => $request->url()]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success'     => false,
                    'message'     => 'Please log in to access this page.',
                    'showModal'   => true,
                    'intendedUrl' => $request->url(),
                ], 401);
            }

            return redirect()->route('login')
                ->with('error', 'Please log in to access this page.');
        }

        $user = Auth::user();

        // ─── Step 2: Account must be active ──────────────────────────────
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Your account has been deactivated. Please contact the registry office.');
        }

        // ─── Step 3: Role must match the route ───────────────────────────
        $roleMap = [
            'admin'    => 0,
            'lecturer' => 1,
            'student'  => 2,
        ];

        // If the requested role is not recognised, deny access
        if (!array_key_exists($role, $roleMap)) {
            abort(403, 'Invalid role specified.');
        }

        // If the user's role does not match, redirect them to their own dashboard
        if ($user->role !== $roleMap[$role]) {
            return $this->redirectToDashboard($user, $request);
        }

        // ─── Step 4: Role-specific profile checks ────────────────────────

        if ($role === 'lecturer') {
            $profile = $user->lecturerProfile;

            if (!$profile) {
                Auth::logout();
                $request->session()->invalidate();
                return redirect()->route('login')
                    ->with('error', 'Your lecturer profile has not been set up. Please contact the registry.');
            }

            if (!$profile->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                return redirect()->route('login')
                    ->with('error', 'Your lecturer profile is inactive. Please contact the registry.');
            }
        }

        if ($role === 'student') {
            $profile = $user->studentProfile;

            if (!$profile) {
                Auth::logout();
                $request->session()->invalidate();
                return redirect()->route('login')
                    ->with('error', 'Your student profile has not been set up. Please contact the registry.');
            }

            // Suspended or withdrawn students cannot access the system
            if (in_array($profile->status, ['suspended', 'withdrawn'])) {
                Auth::logout();
                $request->session()->invalidate();
                return redirect()->route('login')
                    ->with('error', 'Your student account is ' . $profile->status . '. Please contact the registry office.');
            }
        }

        // ─── All checks passed — let the request through ──────────────────
        return $next($request);
    }

    // ─── Redirect user to their own correct dashboard ─────────────────────────
    protected function redirectToDashboard($user, Request $request): Response
    {
        return match ($user->role) {
            0 => redirect()->route('admin.dashboard'),
            1 => redirect()->route('lecturer.dashboard'),
            2 => redirect()->route('student.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
