<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutoringMatch extends Model
{
    protected $fillable = [
        'tutoring_request_id',
        'tutor_id',
        'matched_by',
        'score',
        'status',
    ];

    public function request()
    {
        return $this->belongsTo(TutoringRequest::class, 'tutoring_request_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
    
}
