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
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // Admin redirect
        if ($user->hasRole('admin')) {
            session(['active_role' => 'admin']);
            return redirect()->intended('/admin/dashboard');
        }

        // Tutor redirect
        if ($user->hasRole('tutor')) {
            session(['active_role' => 'tutor']);
            return redirect()->intended('/tutor/dashboard');
        }

        // Default = learner dashboard
        session(['active_role' => 'learner']);
        return redirect()->intended('/learner/dashboard');

    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
