<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;

class SessionController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $today = Carbon::today();

        // Upcoming sessions
        $upcomingSessions = DB::table('learning_sessions')
            ->where('learner_id', $userId)
            ->whereDate('date', '>=', $today)
            ->whereIn('status', ['approved', 'cancelled'])
            ->orderBy('date')
            ->get()
            ->map(function ($session) {
                return [
                    'tutor' => $session->tutor_full_name,
                    'subject' => $session->subject,
                    'date' => $session->date,
                    'time' => date('h:i A', strtotime($session->starting_time)) .
                              ' - ' .
                              date('h:i A', strtotime($session->ending_time)),
                    'location' => $session->location ?? 'Not specified',
                    'status' => ucfirst($session->status),
                ];
            });

        // Past sessions
        $pastSessions = DB::table('learning_sessions')
            ->where('learner_id', $userId)
            ->whereDate('date', '<', $today)
            ->whereIn('status', ['completed', 'missed', 'cancelled'])
            ->orderByDesc('date')
            ->get()
            ->map(function ($session) {
                return [
                    'tutor' => $session->tutor_full_name,
                    'subject' => $session->subject,
                    'date' => $session->date,
                    'time' => date('h:i A', strtotime($session->starting_time)) .
                              ' - ' .
                              date('h:i A', strtotime($session->ending_time)),
                    'location' => $session->location ?? 'Not specified',
                    'status' => ucfirst($session->status),
                ];
            });

        return view('learner.mySessions', compact('upcomingSessions', 'pastSessions'));
    }
}