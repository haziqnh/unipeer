<?php

namespace App\Services;

use App\Models\LinkedAccount;
use App\Models\SessionCalendarEvent;
use App\Models\TutoringSession;
use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleCalendarService
{
    private const TOKEN = 'https://oauth2.googleapis.com/token';

    /**
     * Create the event in this user's calendar (or update it if we already made one).
     * Calendar calls are routed through the UNIPeer Express gateway.
     * Returns null if the user has no linked Google account.
     */
    public function syncSession(TutoringSession $session, User $user, bool $withMeet = false): ?SessionCalendarEvent
    {
        $account = $user->googleAccount;
        if (! $account) {
            return null;
        }

        $existing = SessionCalendarEvent::where('tutoring_session_id', $session->id)
            ->where('user_id', $user->id)->first();

        $body = $this->buildEventBody($session, $user);

        if ($existing) {
            $response = $this->gateway()->patch(
                $this->gatewayUrl('/' . $existing->google_event_id),
                [
                    'accessToken' => $this->validAccessToken($account),
                    'eventBody'   => $body,
                ]
            );

            if ($response->successful()) {
                return $existing;
            }
            if (! in_array($response->status(), [404, 410])) {
                $response->throw();
            }
            // The user deleted the event in Google. Fall through and recreate it.
            $existing->delete();
        }

        if ($withMeet) {
            $body['conferenceData'] = [
                'createRequest' => [
                    'requestId' => (string) Str::uuid(),    // must be unique per create request
                    'conferenceSolutionKey' => ['type' => 'hangoutsMeet'],
                ],
            ];
        }

        $response = $this->gateway()->post($this->gatewayUrl(), [
            'accessToken' => $this->validAccessToken($account),
            'eventBody'   => $body,
            'withMeet'    => $withMeet,
        ])->throw();

        return SessionCalendarEvent::create([
            'tutoring_session_id' => $session->id,
            'user_id'             => $user->id,
            'google_event_id'     => $response->json('id'),
            'meet_link'           => $response->json('hangoutLink'),   // null when Meet is off
        ]);
    }

    /** Remove the user's event for this session (e.g. when the session is cancelled). */
    public function deleteSessionEvent(TutoringSession $session, User $user): void
    {
        $record  = SessionCalendarEvent::where('tutoring_session_id', $session->id)
            ->where('user_id', $user->id)->first();
        $account = $user->googleAccount;

        if (! $record) {
            return;
        }

        if ($account) {
            $response = $this->gateway()->send(
                'DELETE',
                $this->gatewayUrl('/' . $record->google_event_id),
                ['json' => ['accessToken' => $this->validAccessToken($account)]]
            );

            // 404/410 = already gone, which is fine
            if (! $response->successful() && ! in_array($response->status(), [404, 410])) {
                $response->throw();
            }
        }

        $record->delete();
    }

    // ---------------------------------------------------------------- internals

    private function buildEventBody(TutoringSession $session, User $user): array
    {
        $session->loadMissing(['subject', 'tutor.profile', 'learner.profile']);

        // Title shows the OTHER person. The tutor sees the learner, and vice versa.
        $other = $user->id === $session->tutor_id ? $session->learner : $session->tutor;
        $role  = $user->id === $session->tutor_id ? 'Tutoring' : 'Tutoring session with';
        $name  = $other?->profile?->full_name ?? 'UNIPeer user';
        $tz    = config('app.timezone');

        return [
            'summary'     => "UNIPeer: {$session->subject?->name} ({$role} {$name})",
            'description' => "UNIPeer tutoring session\nSubject: {$session->subject?->name}\nWith: {$name}",
            'start' => ['dateTime' => $session->start_at->toRfc3339String(), 'timeZone' => $tz],
            'end'   => ['dateTime' => $session->end_at->toRfc3339String(),   'timeZone' => $tz],
            'reminders' => [
                'useDefault' => false,
                'overrides'  => [['method' => 'popup', 'minutes' => 60]],
            ],
        ];
    }

    /** An HTTP client that talks to the Express gateway with the shared API key. */
    private function gateway(): PendingRequest
    {
        return Http::withHeaders(['x-api-key' => config('services.gateway.key')])
            ->acceptJson()
            ->timeout(20);
    }

    private function gatewayUrl(string $suffix = ''): string
    {
        return rtrim(config('services.gateway.url'), '/') . '/calendar/events' . $suffix;
    }

    private function validAccessToken(LinkedAccount $account): string
    {
        // 60s buffer so the token can't expire mid-request
        if ($account->token_expires_at && $account->token_expires_at->gt(now()->addSeconds(60))) {
            return $account->access_token;
        }

        if (! $account->refresh_token) {
            throw new RuntimeException('Google account needs to be reconnected (no refresh token).');
        }

        $response = Http::asForm()->post(self::TOKEN, [
            'client_id'     => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $account->refresh_token,
            'grant_type'    => 'refresh_token',
        ]);

        if ($response->failed()) {
            // invalid_grant = user revoked access or the refresh token expired.
            if ($response->json('error') === 'invalid_grant') {
                Log::warning('Google refresh token invalid; unlinking', ['user_id' => $account->user_id]);
                $account->delete();   // card flips back to "Connect Google"
            }
            throw new RuntimeException('Failed to refresh Google token: ' . $response->body());
        }

        $account->update([
            'access_token'     => $response->json('access_token'),
            'token_expires_at' => now()->addSeconds($response->json('expires_in', 3600)),
            // Google does not return a new refresh_token here, so we keep the old one.
        ]);

        return $account->access_token;
    }
}