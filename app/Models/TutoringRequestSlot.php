<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutoringRequestSlot extends Model
{
    protected $fillable = [
        'tutoring_request_id',
        'start_at',
        'end_at',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function request()
    {
        return $this->belongsTo(TutoringRequest::class);
    }
}
