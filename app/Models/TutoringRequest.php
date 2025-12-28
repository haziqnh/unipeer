<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutoringRequest extends Model
{
    protected $fillable = [
        'learner_id',
        'subject_id',
        'status',
        'notes',
    ];

    public function learner()
    {
        return $this->belongsTo(User::class, 'learner_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function slots()
    {
        return $this->hasMany(TutoringRequestSlot::class);
    }

    public function matches()
    {
        return $this->hasMany(TutoringMatch::class);
    }

    public function session()
    {
        return $this->hasOne(TutoringSession::class, 'tutoring_request_id');
    }
}
