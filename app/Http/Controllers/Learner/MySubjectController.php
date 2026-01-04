<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\TutoringSession;
use Illuminate\Support\Facades\Auth;

class MySubjectController extends Controller
{
    // Show all subjects the learner is enrolled in
    public function index()
    {
        $userId = Auth::id();

        // Get distinct subjects from sessions for this learner
        $subjects = Subject::whereIn('id', function ($query) use ($userId) {
            $query->select('subject_id')
                  ->from('tutoring_sessions')
                  ->where('learner_id', $userId);
        })->get();

        return view('learner.my-subject.index', compact('subjects'));
    }

    // Show all sessions for a particular subject
    public function show(Subject $subject)
    {
        $userId = Auth::id();

        // Get sessions for this learner in this subject
        $sessions = TutoringSession::with('tutor.profile')
            ->where('learner_id', $userId)
            ->where('subject_id', $subject->id)
            ->orderBy('start_at', 'desc')
            ->get();

        return view('learner.my-subject.show', compact('subject', 'sessions'));
    }

}
