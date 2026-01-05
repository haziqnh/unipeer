<?php

namespace App\Mail;

use App\Models\TutoringSession;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SessionConfirmedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public TutoringSession $session;
    public string $recipientRole; // 'tutor' | 'learner'

    public function __construct(TutoringSession $session, string $recipientRole = 'learner')
    {
        $this->session = $session;
        $this->recipientRole = $recipientRole;
    }

    public function envelope(): Envelope
    {
        $this->session->loadMissing(['subject', 'tutor.profile', 'learner.profile']);

        $subjectCode = $this->session->subject->code ?? '';
        $subjectName = $this->session->subject->name ?? 'Subject';

        return new Envelope(
            from: new Address(
                address: config('mail.from.address'),
                name: config('mail.from.name', 'UNIPeer')
            ),
            subject: 'UNIPeer: Session Confirmed — ' . trim($subjectCode . ' ' . $subjectName),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.session_confirmed',
            with: [
                'session' => $this->session,
                'recipientRole' => $this->recipientRole,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}