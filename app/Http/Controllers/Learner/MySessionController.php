<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutoringSession;
use Illuminate\Support\Facades\Auth;

class MySessionController extends Controller
{
    public function index()
    {
        $sessions = TutoringSession::with([
            'tutor.profile',
            'subject',
        ])
        ->where('learner_id', Auth::id())
        ->orderBy('start_at', 'desc')
        ->get();

        return view('learner.sessions.index', compact('sessions'));
    }

    public function show(TutoringSession $session)
    {
        abort_if($session->learner_id !== Auth::id(), 403);

        $session->load([
            'tutor.profile',
            'subject',
            //'tutoringRequest',
        ]);

        return view('learner.sessions.show', compact('session'));
    }
}
