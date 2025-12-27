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
}
