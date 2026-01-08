<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\TutoringSession;
use Illuminate\Support\Facades\Auth;

class MySubjectController extends Controller
{
    // Show all subjects the tutor teaches (has sessions for)
    public function index()
    {
        $userId = Auth::id();

        $subjects = Subject::whereIn('id', function ($query) use ($userId) {
            $query->select('subject_id')
                ->from('tutoring_sessions')
                ->where('tutor_id', $userId);
        })->get();

        // Sessions enrolled count per subject 
        $sessionCount = TutoringSession::where('tutor_id', $userId)
            ->selectRaw('subject_id, COUNT(*) as count')
            ->groupBy('subject_id')
            ->pluck('count', 'subject_id');

        return view('tutor.my-subject.index', compact('subjects', 'sessionCount'));
    }

    // Show all sessions for a particular subject
    public function show(Subject $subject)
    {
        $userId = Auth::id();

        $sessions = TutoringSession::with('learner.profile')
            ->where('tutor_id', $userId)
            ->where('subject_id', $subject->id)
            ->orderBy('start_at', 'desc')
            ->get();

        return view('tutor.my-subject.show', compact('subject', 'sessions'));
    }
}
