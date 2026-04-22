<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     * If already logged in, redirect to their dashboard — no need to show login again.
     */
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * Breeze's LoginRequest handles validation and authentication.
     * We just take over the redirect logic after that.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // LoginRequest::authenticate() handles email/password check
        // and throws a ValidationException if credentials are wrong
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // ─── Account active check ─────────────────────────────────────────
        // Extra safety check — RoleManager also does this,
        // but we catch it here right at login before any session is set up
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been deactivated. Please contact the registry office.'])
                ->onlyInput('email');
        }

        // ─── Redirect to role dashboard ───────────────────────────────────
        return $this->redirectByRole($user);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    // ─── Role-based redirect ──────────────────────────────────────────────────

    /**
     * Redirect the user to their correct dashboard based on role.
     * Also respects the intended URL if they were redirected to login
     * mid-session (e.g. session expired while viewing a page).
     */
    protected function redirectByRole($user): RedirectResponse
    {
        $intendedUrl = session()->pull('url.intended');

        $defaultRoute = match ($user->role) {
            0 => route('admin.dashboard'),
            1 => route('lecturer.dashboard'),
            2 => route('student.dashboard'),
            default => route('login'),
        };

        // Only honour the intended URL if it belongs to the user's role prefix
        // e.g. a student should not be sent to an admin URL they somehow had stored
        if ($intendedUrl && $this->intendedUrlMatchesRole($intendedUrl, $user->role)) {
            return redirect($intendedUrl);
        }

        return redirect($defaultRoute);
    }


    protected function intendedUrlMatchesRole(string $url, int $role): bool
    {
        $prefixMap = [
            0 => '/admin',
            1 => '/lecturer',
            2 => '/student',
        ];

        $prefix = $prefixMap[$role] ?? null;

        if (!$prefix) return false;

        // Check if the intended URL contains the correct role prefix
        return str_contains($url, $prefix);
    }
}
