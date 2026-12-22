<?php

namespace App\Jobs;

use App\Models\TutoringSession;
use App\Models\User;
use App\Services\GoogleCalendarService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class RemoveSessionFromGoogleCalendar implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $sessionId,
        public int $userId,
    ) {}

    public function backoff(): array
    {
        return [30, 120, 300];
    }

    public function handle(GoogleCalendarService $calendar): void
    {
        $session = TutoringSession::find($this->sessionId);
        $user    = User::find($this->userId);

        if (! $session || ! $user) {
            return;
        }

        $calendar->deleteSessionEvent($session, $user);
    }

    public function failed(\Throwable $e): void
    {
        Log::error('Google Calendar removal failed', [
            'session_id' => $this->sessionId,
            'user_id'    => $this->userId,
            'error'      => $e->getMessage(),
        ]);
    }
}
