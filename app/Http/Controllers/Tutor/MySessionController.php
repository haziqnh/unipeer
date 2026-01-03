<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutoringSession;
use Illuminate\Support\Facades\Auth;

class MySessionController extends Controller
{
    public function index()
    {
        $sessions = TutoringSession::with([
            'learner.profile',
            'subject',
        ])->where('tutor_id', Auth::id())->orderBy('start_at', 'desc')->get();

        return view('tutor.sessions.index', compact('sessions'));
    }

    public function show(TutoringSession $session)
    {
        abort_if($session->tutor_id !== Auth::id(), 403);

        $session->load([
            'learner.profile',
            'subject',
            //'tutoringRequest',
        ]);

        return view('tutor.sessions.show', compact('session'));
    }

    public function cancel(TutoringSession $session)
    {
        abort_if($session->tutor_id !== Auth::id(), 403);
        abort_if($session->status !== 'confirmed', 403);

        $session->update([
            'status' => 'cancelled',
        ]);

        return back()->with('tutor.sessions.index')->with('success', 'Session cancelled successfully.');
    }
    
    public function completeForm(TutoringSession $session)
    {
        abort_if($session->tutor_id !== Auth::id(), 403);
        abort_if($session->status !== 'confirmed', 403);
        abort_if(now()->lt($session->end_at), 403);

        return view('tutor.sessions.complete', compact('session'));
    }

    public function complete(Request $request, TutoringSession $session)
    {
        abort_if($session->tutor_id !== Auth::id(), 403);
        abort_if($session->status !== 'confirmed', 403);
        
        $request->validate([
            'attendance_status' => 'required|in:present,absent,excused',
        ]);

        $session->update([
            'status' => 'completed',
            'attendance_status' => $request->attendance_status,
        ]);

        return redirect()->route('tutor.sessions.index')->with('success', 'Session marked as completed.');

    }
}
