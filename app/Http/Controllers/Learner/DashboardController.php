<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\TutoringSession;
use App\Models\Subject;
use App\Models\FeedbackAndRating;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Learning goals (latest 10)
        $userGoals = $user->learningGoals()
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        // Upcoming sessions (confirmed) - max 3
        $upcomingSessions = TutoringSession::with(['subject', 'tutor.profile'])
            ->where('learner_id', $userId)
            ->where('start_at', '>=', now())
            ->where('status', 'confirmed')
            ->orderBy('start_at', 'asc')
            ->take(3)
            ->get();

        // Count of upcoming sessions (all)
        $upcomingCount = TutoringSession::where('learner_id', $userId)
            ->where('start_at', '>=', now())
            ->where('status', 'confirmed')
            ->count();

        // Count of completed sessions
        $completedCount = TutoringSession::where('learner_id', $userId)
            ->where('status', 'completed')
            ->count();

        // Subjects enrolled (distinct subjects from sessions)
        $subjectCount = TutoringSession::where('learner_id', $userId)
            ->distinct('subject_id')
            ->count('subject_id');

        // Feedback received for learner (only from tutors)
        $feedbacks = FeedbackAndRating::with('fromUser')
            ->where('to_user_id', $userId)
            ->where('from_role', 'tutor')   // <-- only show feedback from tutors
            ->get();

        // Average rating
        $averageRating = $feedbacks->avg('rating');

        return view('learner.dashboard', [
            'goals' => $userGoals,
            'upcomingSessions' => $upcomingSessions,
            'upcomingCount' => $upcomingCount,
            'completedCount' => $completedCount,
            'subjectCount' => $subjectCount,
            'feedbacks' => $feedbacks,
            'averageRating' => $averageRating,
        ]);
    }
}
