<?php
// name=app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\TutorApplication;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $now = Carbon::now();
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();

        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // ---- KPI CARDS ----
        $stats = [
            'total_users' => User::count(),
            'total_subjects' => Subject::count(),

            'pending_tutor_applications' => TutorApplication::where('status', 'pending')->count(),

            'open_requests' => TutoringRequest::where('status', 'open')->count(),

            'requests_created_this_month' => TutoringRequest::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),

            'sessions_upcoming' => TutoringSession::whereIn('status', ['pending', 'confirmed'])
                ->where('start_at', '>=', $now)
                ->count(),

            'sessions_today' => TutoringSession::whereIn('status', ['pending', 'confirmed'])
                ->whereBetween('start_at', [$todayStart, $todayEnd])
                ->count(),

            'sessions_completed_this_month' => TutoringSession::where('status', 'completed')
                ->whereBetween('start_at', [$startOfMonth, $endOfMonth])
                ->count(),

            'sessions_cancelled_this_month' => TutoringSession::where('status', 'cancelled')
                ->whereBetween('start_at', [$startOfMonth, $endOfMonth])
                ->count(),
        ];

        // ---- TABLE: latest requests ----
        $latestRequests = TutoringRequest::with(['learner.profile', 'subject'])
            ->latest()
            ->take(8)
            ->get();

        // ---- TABLE: upcoming sessions ----
        $upcomingSessions = TutoringSession::with(['tutor.profile', 'learner.profile', 'subject'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_at', '>=', $now)
            ->orderBy('start_at', 'asc')
            ->take(8)
            ->get();

        // ---- ATTENTION: open requests with no matches ----
        // (useful for admin manual assignment)
        $requestsNeedingAttention = TutoringRequest::with(['learner.profile', 'subject'])
            ->where('status', 'open')
            ->whereDoesntHave('matches') // requires TutoringRequest::matches() relationship
            ->latest()
            ->take(5)
            ->get();

        // ---- Top requested subjects (by request count) ----
        $topSubjects = TutoringRequest::selectRaw('subject_id, COUNT(*) as total')
            ->groupBy('subject_id')
            ->orderByDesc('total')
            ->with('subject')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'latestRequests',
            'upcomingSessions',
            'requestsNeedingAttention',
            'topSubjects'
        ));
    }
}