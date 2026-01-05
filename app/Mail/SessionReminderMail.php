<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\TutoringSession;


class SessionReminderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public TutoringSession $session,
        public string $recipientRole = 'learner' // 'learner'|'tutor'
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $this->session->loadMissing(['subject', 'tutor.profile', 'learner.profile']);

        $subjectCode = $this->session->subject->code ?? '';
        $subjectName = $this->session->subject->name ?? 'Subject';

        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name', 'UNIPeer')),
            subject: 'UNIPeer Reminder (24h): ' . trim($subjectCode . ' ' . $subjectName),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.session_reminder',
            with: [
                'session' => $this->session,
                'recipientRole' => $this->recipientRole,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
