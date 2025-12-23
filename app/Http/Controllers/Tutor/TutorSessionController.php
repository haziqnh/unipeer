<?php

namespace App\Http\Controllers\Tutor;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\Session;
use Illuminate\Support\Facades\Auth;

class TutorSessionController extends Controller
{
    public function index()
    {
    $tutorId = Auth::id();

    // Upcoming sessions: approved but not yet completed/missed/cancelled
    $upcomingSessions = Session::where('tutor_id', $tutorId)
        ->where('status', 'approved')
        ->orderBy('date')
        ->get();

    // Past sessions: completed, missed, or cancelled
    $pastSessions = Session::where('tutor_id', $tutorId)
        ->whereIn('status', ['completed', 'missed', 'cancelled'])
        ->orderByDesc('date')
        ->get();

    $locations = ['Lab 1905','Lab 1906','Lab 1907','Lab 1908','Library Room 1','Library Room 2','Library Room 3'];

    return view('tutor.mySessions', compact('upcomingSessions', 'pastSessions', 'locations'));
    }

    private function updateStatus($id, $status)
    {
        $session = Session::where('id', $id)
            ->where('tutor_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();

        $session->status = $status;
        $session->save();

        return back()->with('success', 'Session status updated.');
    }

    public function complete($id)
    {
        return $this->updateStatus($id, 'completed');
    }

    public function cancel($id)
    {
        return $this->updateStatus($id, 'cancelled');
    }

    public function miss($id)
    {
        return $this->updateStatus($id, 'missed');
    }
}