<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutoringSession;

class TutoringSessionController extends Controller
{
    public function index(Request $request)
    {
        $query = TutoringSession::with([
            'subject',
            'tutor.profile',
            'learner.profile',
        ])->orderBy('start_at', 'desc');

        // ===== Filters =====

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('tutor_id')) {
            $query->where('tutor_id', $request->tutor_id);
        }

        if ($request->filled('learner_id')) {
            $query->where('learner_id', $request->learner_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('start_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('start_at', '<=', $request->to);
        }

        $sessions = $query->paginate(20);

        // Dropdown data
        $subjects = \App\Models\Subject::orderBy('name')->get();
        $tutors = \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'tutor'))
            ->with('profile')
            ->orderBy('id', 'asc')
            ->get();
        $learners = \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'learner'))
            ->with('profile')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.sessions.index', compact(
            'sessions',
            'subjects',
            'tutors',
            'learners'
        ));
    }

    public function show(TutoringSession $session)
    {
        $session->load([
            'subject',
            'tutor.profile',
            'learner.profile',
        ]);

        return view('admin.sessions.show', compact('session'));
    }

    public function cancel(Request $request, TutoringSession $session)
    {
        if ($session->status === 'cancelled') {
            return back()->withErrors(['error' => 'Session is already cancelled.']);
        }

        $session->status = 'cancelled';
        $session->save();

        foreach ([$session->tutor_id, $session->learner_id] as $userId) {
            \App\Jobs\RemoveSessionFromGoogleCalendar::dispatch($session->id, $userId);
        }

        // Notify tutor and learner about cancellation
        // NotificationService::notifySessionCancelled($session);

        return back()->with('success', 'Session has been cancelled by admin.');
    }
}
