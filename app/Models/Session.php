<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Session extends Model
{
    use HasFactory;

    // specify the table
    protected $table = 'learning_sessions';

    protected $fillable = [
        'learner_id',
        'tutor_id',
        'tutor_full_name',
        'subject',
        'date',
        'starting_time',
        'ending_time',
        'location',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'starting_time' => 'datetime:H:i',
        'ending_time' => 'datetime:H:i',
    ];

    public function getTimeRangeAttribute()
    {
    return \Carbon\Carbon::parse($this->starting_time)->format('H:i') 
         . ' - ' 
         . \Carbon\Carbon::parse($this->ending_time)->format('H:i');
    }

    public function getFormattedDateAttribute()
    {
    return \Carbon\Carbon::parse($this->date)->format('d-m-Y');
    }

    public $timestamps = false; // matches your migration

    //relationship with User model for tutor
    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    //relationship with User model for learner
    public function learnerProfile()
    {
    return $this->belongsTo(UserProfile::class, 'learner_id', 'user_id');
    }
}
