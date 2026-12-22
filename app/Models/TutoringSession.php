<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutoringSession extends Model
{
    protected $fillable = [
        'tutoring_request_id',
        'tutor_id',
        'learner_id',
        'subject_id',
        'start_at',
        'end_at',
        'status',
        'created_by',
        'confirmed_at',
        'attendance_status',
        'session_notes',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public function tutoringRequest()
    {
        return $this->belongsTo(TutoringRequest::class, 'tutoring_request_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function learner()
    {
        return $this->belongsTo(User::class, 'learner_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function feedbackAndRating()
    {
        return $this->hasMany(FeedbackAndRating::class, 'session_id');
    }

    public function calendarEvents()
    {
        return $this->hasMany(SessionCalendarEvent::class, 'tutoring_session_id');
    }
}
