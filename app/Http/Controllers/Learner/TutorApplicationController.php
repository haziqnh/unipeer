<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\NotificationService;
use App\Models\Subject;
use Carbon\Carbon;
use App\Models\TutorApplication;

class TutorApplicationController extends Controller
{
    public function store(Request $req, NotificationService $ns)
    {
        $req->validate([
            'fullName' => 'required',
            'email' => 'required|email',
            'address' => 'nullable|string|max:255',
            'phoneNumber' => 'required',
            'icNumber' => 'required',
            'course' => 'required',
            'startingYear' => 'required|date',
            'endingYear' => 'required|date|after_or_equal:startingYear',
            'currentGPA' => 'required|numeric|min:0|max:4',
            'studyDuration' => 'required|numeric|min:1',
            'subjects' => 'required|array',
            'tutorBefore' => 'required',
            'motivation' => 'required',
            'communicationSkills' => 'required',
            'confidenceLevel' => 'required|integer|min:1|max:5'
        ]
        );

        // Validate that the study duration is at least 1 month
        $start = Carbon::parse($req->startingYear);
        $end = Carbon::parse($req->endingYear);


        if ($start->diffInMonths($end) < 12) {
            return back()
                ->withErrors([
                    'endingYear' => 'Study duration must be at least 1 year.',
                ])
                ->withInput();
        }

        TutorApplication::create([
            'user_id' => Auth::id(),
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

        // Send notification to admins about new tutor application
        $title = "New Tutor Application Submitted";
        $body = "A new tutor application has been submitted by " . $req->fullName . ".";
        $type = "tutor_application";

        // Get All admin user IDs
        $adminUserIds = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['admin']);
        })->pluck('id')->toArray();

        $ns->sendToUsers($title, $body, $type, null, $adminUserIds);

        return redirect()->route('learner.tutorApplicationSuccess');
    }

    public function tutorApplication()
    {
        $user = Auth::user();
        $profile = $user->profile;
        $subjects = Subject::all();

        return view('learner.tutorApplication', compact('user', 'profile', 'subjects'));
    }

    public function tutorApplicationSuccess()
    {
        return view('learner.tutorApplicationSuccess');
    }
    
}
