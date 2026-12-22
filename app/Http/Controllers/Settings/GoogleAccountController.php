<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\LinkedAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAccountController extends Controller
{
    public const CALENDAR_SCOPE = 'https://www.googleapis.com/auth/calendar.events';

    public function connect(Request $request)
    {
        // Remember who started the flow, so the callback can verify it's the same person.
        $request->session()->put('google_link_user_id', Auth::id());

        return Socialite::driver('google')
            ->scopes([self::CALENDAR_SCOPE])      // Socialite already adds openid, profile, email
            ->with([
                'access_type' => 'offline',       // ask for a refresh token
                'prompt'      => 'consent',       // force it to be re-issued on every connect
            ])
            ->redirect();
    }

    public function callback(Request $request)
    {
        $back = redirect()->route('settings.account');

        // The user clicked "Cancel" on Google's screen
        if ($request->has('error')) {
            return $back->with('warning', 'Google connection was cancelled.');
        }

        // Callback must belong to the same user who clicked Connect
        if ($request->session()->pull('google_link_user_id') !== Auth::id()) {
            return $back->with('warning', 'Link session expired. Please try again.');
        }

        try {
            $google = Socialite::driver('google')->user();
        } catch (InvalidStateException $e) {
            return $back->with('warning', 'Invalid request state. Please try again.');
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback failed', ['message' => $e->getMessage()]);
            return $back->with('warning', 'Could not connect to Google. Please try again.');
        }

        // Did the user untick the calendar permission?
        $scopes = $google->approvedScopes ?? [];
        if (! in_array(self::CALENDAR_SCOPE, $scopes, true)) {
            return $back->with('warning', 'Calendar permission is required to sync your sessions.');
        }

        // This Google account must not already belong to someone else
        $takenByOther = LinkedAccount::where('provider', 'google')
            ->where('provider_user_id', $google->getId())
            ->where('user_id', '!=', Auth::id())
            ->exists();

        if ($takenByOther) {
            return $back->with('warning', 'That Google account is already linked to another UNIPeer user.');
        }

        $existing = Auth::user()->googleAccount;

        LinkedAccount::updateOrCreate(
            ['user_id' => Auth::id(), 'provider' => 'google'],
            [
                'provider_user_id' => $google->getId(),
                'provider_email'   => $google->getEmail(),
                'access_token'     => $google->token,
                // Google only sometimes returns a refresh token; never overwrite a good one with null
                'refresh_token'    => $google->refreshToken ?: $existing?->refresh_token,
                'token_expires_at' => now()->addSeconds($google->expiresIn ?? 3600),
                'scopes'           => implode(' ', $scopes),
            ]
        );

        return $back->with('success', 'Google account connected: ' . $google->getEmail());
    }

    public function disconnect(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);

        $account = Auth::user()->googleAccount;

        if ($account) {
            // Best-effort: tell Google to revoke the grant
            try {
                Http::asForm()->post('https://oauth2.googleapis.com/revoke', [
                    'token' => $account->refresh_token ?: $account->access_token,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Google token revoke failed', ['message' => $e->getMessage()]);
            }

            $account->delete();
        }

        return redirect()->route('settings.account')->with('success', 'Google account disconnected.');
    }
}
