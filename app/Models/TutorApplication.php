<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperTutorApplication
 */
class TutorApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'address',
        'phone_number',
        'ic_number',
        'course',
        'starting_year',
        'ending_year',
        'current_gpa',
        'study_duration',
        'subjects',
        'tutor_before',
        'subjects_taught',
        'teaching_duration',
        'teaching_type',
        'availability',
        'max_learners',
        'motivation',
        'communication_skills',
        'confidence_level',
    ];

    protected $casts = [
        'subjects' => 'array',
        'availability' => 'array',
        'starting_year' => 'string', // Changed from date into string because only ymd is needed.
        'ending_year' => 'string', // Changed from date into string because only ymd is needed.
        'has_experience' => 'boolean',
        'current_gpa' => 'double',
    ];

    /*public function name()
    {
        return $this->hasMany(
            LearnerFeedback::class,
            'tutorsName',   // column in learner_feedback
            'full_name'     // column in tutor_applications
        );
    }*/
}
