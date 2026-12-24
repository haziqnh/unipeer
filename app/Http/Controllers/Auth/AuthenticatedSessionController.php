<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Jobs\SendLoginOtpJob;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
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
     * Step 1: check the password only. Do NOT log the user in yet.
     */
     public function store(LoginRequest $request, OtpService $otp): RedirectResponse
    {
    $request->ensureIsNotRateLimited();

        // Check the Student ID and password without logging the user in
        if (! Auth::validate($request->only('student_id', 'password'))) {
        RateLimiter::hit($request->throttleKey());

        throw ValidationException::withMessages([
            'student_id' => trans('auth.failed'),
        ]);
        }

        RateLimiter::clear($request->throttleKey());

        $user = User::where('student_id', $request->student_id)->firstOrFail();

        $request->session()->put('pending_user_id', $user->id);
        $request->session()->put('pending_remember', $request->boolean('remember'));

        if (! $otp->issue($user)) {
        $request->session()->forget(['pending_user_id', 'pending_remember']);

        return back()->withErrors([
            'student_id' => 'Could not send the verification code. Please try again.',
        ]);
        }

    return redirect()->route('otp.show');
    }

    /**
     * Step 2: show the OTP page (only if the password step passed).
     */
    public function showOtp(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('pending_user_id')) {
            return redirect()->route('login');
        }

        $sendFailed = Cache::has(SendLoginOtpJob::failedKey($request->session()->get('pending_user_id')));

        return view('auth.otp', compact('sendFailed'));
    }

    /**
     * Resend the code (queued) for the pending login.
     */
    public function resendOtp(Request $request, OtpService $otp): RedirectResponse
    {
        $user = User::find($request->session()->get('pending_user_id'));

        if (! $user) {
            return redirect()->route('login');
        }

        $otp->issue($user);

        return redirect()->route('otp.show')->with('status', 'A new code is on its way.');
    }

    /**
     * Step 3: verify the code, then log in and apply your role redirects.
     */
    public function verifyOtp(Request $request, OtpService $otp): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']]);

        $user = User::find($request->session()->get('pending_user_id'));

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $otp->verify($user, $request->code)) {
            return back()->withErrors(['code' => 'Invalid or expired code.']);
        }

        $remember = $request->session()->pull('pending_remember', false);
        $request->session()->forget('pending_user_id');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        // Your existing role-based redirects
        if ($user->hasRole('admin')) {
            session(['active_role' => 'admin']);
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->hasRole('tutor')) {
            session(['active_role' => 'tutor']);
            return redirect()->intended('/tutor/dashboard');
        }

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