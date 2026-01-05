<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>UNIPeer - Session Reminder</title>
</head>
<body style="margin:0;padding:0;background:#f6f7fb;font-family:Arial,Helvetica,sans-serif;">
<div style="max-width:680px;margin:0 auto;padding:24px;">
    <div style="background:#fff;border:1px solid #e9ecef;border-radius:10px;overflow:hidden;">
        <div style="padding:18px 20px;background:#fd7e14;color:#fff;">
            <div style="font-size:18px;font-weight:700;">UNIPeer</div>
            <div style="font-size:13px;opacity:.95;">Upcoming Session Reminder (24 hours)</div>
        </div>

        <div style="padding:20px;">
            @php
                $tutorName = $session->tutor->profile->full_name ?? $session->tutor->name ?? 'Tutor';
                $learnerName = $session->learner->profile->full_name ?? $session->learner->name ?? 'Learner';
                $subjectCode = $session->subject->code ?? '';
                $subjectName = $session->subject->name ?? 'Subject';
            @endphp

            <h2 style="margin:0 0 10px;font-size:20px;color:#212529;">
                Reminder: Your session is tomorrow
            </h2>

            <p style="margin:0 0 14px;color:#495057;line-height:1.5;">
                @if(($recipientRole ?? 'learner') === 'tutor')
                    This is a reminder that you have a tutoring session in approximately 24 hours.
                @else
                    This is a reminder that you have a tutoring session in approximately 24 hours.
                @endif
            </p>

            <div style="border:1px solid #e9ecef;border-radius:10px;padding:14px 16px;background:#fbfdff;">
                <div style="font-size:14px;margin-bottom:8px;">
                    <strong>Subject:</strong> {{ trim($subjectCode . ' ' . $subjectName) }}
                </div>
                <div style="font-size:14px;margin-bottom:8px;">
                    <strong>Date:</strong> {{ $session->start_at->format('d M Y') }}
                </div>
                <div style="font-size:14px;margin-bottom:8px;">
                    <strong>Time:</strong> {{ $session->start_at->format('g:i A') }} - {{ $session->end_at->format('g:i A') }}
                    <span style="color:#6c757d;">(Asia/Kuala_Lumpur)</span>
                </div>

                <hr style="border:none;border-top:1px solid #e9ecef;margin:12px 0;">

                <div style="font-size:14px;margin-bottom:8px;">
                    <strong>Tutor:</strong> {{ $tutorName }}
                </div>
                <div style="font-size:14px;">
                    <strong>Learner:</strong> {{ $learnerName }}
                </div>
            </div>

            <p style="margin:14px 0 0;font-size:12px;color:#6c757d;">
                Session ID: {{ $session->id }}
            </p>
        </div>
    </div>

    <div style="text-align:center;font-size:12px;color:#6c757d;margin-top:14px;">
        © {{ date('Y') }} UNIPeer • {{ config('mail.from.address') }}
    </div>
</div>
</body>
</html>