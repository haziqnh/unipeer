<?php

namespace App\Console\Commands;

use App\Mail\SessionReminderMail;
use App\Models\TutoringSession;
use Illuminate\Support\Facades\Mail;
use Illuminate\Console\Command;

class SendSessionReminders24h extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-session-reminders24h';
    

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send 24-hour reminder emails for upcoming confirmed tutoring sessions.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = now();

        // 24 hours from now, with a ±10 minute window (because scheduler runs repeatedly)
        $from = $now->copy()->addHours(24)->subMinutes(10);
        $to   = $now->copy()->addHours(24)->addMinutes(10);

        $sessions = TutoringSession::with(['tutor', 'learner', 'subject', 'tutor.profile', 'learner.profile'])
            ->where('status', 'confirmed')
            ->whereBetween('start_at', [$from, $to])
            ->whereNull('reminder_24h_sent_at')
            ->get();

        $this->info('24h Reminder: found ' . $sessions->count() . ' session(s).');

        foreach ($sessions as $session) {
            // queue emails (non-blocking)
            Mail::to($session->learner->email)->queue(new SessionReminderMail($session, 'learner'));
            Mail::to($session->tutor->email)->queue(new SessionReminderMail($session, 'tutor'));

            // mark as sent to prevent duplicates
            $session->forceFill(['reminder_24h_sent_at' => now()])->save();
        }

        return self::SUCCESS;
    }
}
