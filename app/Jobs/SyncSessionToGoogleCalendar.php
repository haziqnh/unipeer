<?php

namespace App\Jobs;

use App\Models\TutoringSession;
use App\Models\User;
use App\Services\GoogleCalendarService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SyncSessionToGoogleCalendar implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $sessionId,
        public int $userId,
        public bool $withMeet = false,
    ) {}

    public function backoff(): array
    {
        return [30, 120, 300];   // wait 30s, then 2min, then 5min between retries
    }

    public function handle(GoogleCalendarService $calendar): void
    {
        $session = TutoringSession::find($this->sessionId);
        $user    = User::find($this->userId);

        // Session or user deleted, or the session was cancelled before we ran: nothing to do
        if (! $session || ! $user || $session->status !== 'confirmed') {
            return;
        }

        $calendar->syncSession($session, $user, $this->withMeet);   // returns null if not linked
    }

    public function failed(\Throwable $e): void
    {
        Log::error('Google Calendar sync failed', [
            'session_id' => $this->sessionId,
            'user_id'    => $this->userId,
            'error'      => $e->getMessage(),
        ]);
    }
}
