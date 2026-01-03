<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TutoringSession;
use App\Models\Subject;
use App\Models\TutorSubject;
use App\Models\FeedbackAndRating;

class DashboardController extends Controller
{
    public function index()
    {
        $tutorId = Auth::id();

        // Upcoming sessions (confirmed) - max 3
        $upcomingSessions = TutoringSession::with(['subject', 'learner.profile'])
            ->where('tutor_id', $tutorId)
            ->where('start_at', '>=', now())
            ->where('status', 'confirmed')
            ->orderBy('start_at', 'asc')
            ->take(3)
            ->get();

        // Count of upcoming sessions (all)
        $upcomingCount = TutoringSession::where('tutor_id', $tutorId)
            ->where('start_at', '>=', now())
            ->where('status', 'confirmed')
            ->count();

        // Count of completed sessions
        $completedCount = TutoringSession::where('tutor_id', $tutorId)
            ->where('status', 'completed')
            ->count();

        // Subjects enrolled
        $subjectCount = TutorSubject::where('user_id', $tutorId)->count();

        // Feedback received for learner (only from tutors)
        $feedbacks = FeedbackAndRating::with('fromUser')
            ->where('to_user_id', $tutorId)
            ->where('from_role', 'learner')   // <-- only show feedback from learners
            ->get();

        // Average rating
        $averageRating = $feedbacks->avg('rating');

        return view('tutor.dashboard', compact(
            'upcomingSessions',
            'upcomingCount',
            'completedCount',
            'subjectCount',
            'feedbacks',
            'averageRating'
        ));
    }
}
