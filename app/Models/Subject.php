<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'code',
    ];

    public function tutorSubjects()
    {
        return $this->belongsToMany(TutorSubject::class);
    }

    public function tutoringRequests()
    {
        return $this->hasMany(TutoringRequest::class);
    }
}
