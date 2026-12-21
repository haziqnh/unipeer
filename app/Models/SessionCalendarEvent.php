<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionCalendarEvent extends Model
{
    protected $fillable = ['tutoring_session_id', 'user_id', 'google_event_id', 'meet_link'];

    public function session()
    {
        return $this->belongsTo(TutoringSession::class, 'tutoring_session_id');
    }
}
