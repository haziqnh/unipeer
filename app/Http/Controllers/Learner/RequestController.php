<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Session;

class RequestController extends Controller
{
    public function index()
    {
        // Get all session requests for the logged-in learner
        $requests = Session::where('learner_id', Auth::id())
            ->with('tutor') // eager load tutor
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($session) {
                return [
                    'tutor' => $session->tutor_full_name ?? 'N/A',
                    'subject' => $session->subject,
                    'date' => $session->date->format('d-m-Y'),
                    'time' => $session->starting_time->format('H:i') . ' - ' . $session->ending_time->format('H:i'),
                    'status' => ucfirst($session->status),
                ];
            });

        return view('learner.myRequests', compact('requests'));
    }
}
