<?php

namespace App\Http\Controllers;

use App\Models\TutorApplication;
use Illuminate\Http\Request;

class TutorApplicationController extends Controller
{
    public function store(Request $req)
{
    $req->validate([
        'fullName' => 'required',
        'email' => 'required|email',
        'address' => 'required',
        'phoneNumber' => 'required',
        'icNumber' => 'required',
        'course' => 'required',
        'startingYear' => 'required|date',
        'endingYear' => 'required|date',
        'currentGPA' => 'required|numeric',
        'studyDuration' => 'required|numeric',
        'subjects' => 'required',
        'tutorBefore' => 'required',
        'motivation' => 'required',
        'communicationSkills' => 'required',
        'confidenceLevel' => 'required|integer|min:1|max:5'
    ]);

    TutorApplication::create([
        'user_id' => auth()->id(),
        'full_name' => $req->fullName,
        'email' => $req->email,
        'address' => $req->address,
        'phone_number' => $req->phoneNumber,
        'ic_number' => $req->icNumber,
        'course' => $req->course,
        'starting_year' => $req->startingYear,
        'ending_year' => $req->endingYear,
        'current_gpa' => $req->currentGPA,
        'study_duration' => $req->studyDuration,
        'subjects' => $req->subjects,
        
        // experience
        'tutor_before' => $req->tutorBefore,
        'subjects_taught' => $req->subjectsTaught,
        'teaching_duration' => $req->teachingDuration,
        'teaching_type' => $req->teachingType,

        // availability
        'availability' => $req->availability,   // comes in as array
        'max_learners' => $req->maxLearners,

        // motivation
        'motivation' => $req->motivation,
        'communication_skills' => $req->communicationSkills,
        'confidence_level' => $req->confidenceLevel,
    ]);

    return redirect()->route('learner.tutorApplicationSuccess');
}
}