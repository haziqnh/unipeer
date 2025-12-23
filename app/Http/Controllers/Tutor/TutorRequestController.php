<?php

namespace App\Http\Controllers\Tutor;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\Session;
use Illuminate\Support\Facades\Auth;

class TutorRequestController extends Controller
{
    public function index()
    {
        $requests = Session::where('tutor_id', Auth::id())
            ->where('status', 'pending')
            ->orderBy('date')
            ->get();

        $pending = Session::with('learnerProfile')->where('tutor_id', Auth::id())->where('status','pending')->get();
        $approved = Session::with('learnerProfile')->where('tutor_id', Auth::id())->where('status','approved')->get();
        $rejected = Session::with('learnerProfile')->where('tutor_id', Auth::id())->where('status','rejected')->get();
        $locations = ['Lab 1905','Lab 1906','Lab 1907','Lab 1908','Library Room 1','Library Room 2','Library Room 3'];
        
        return view('tutor.myRequests', compact('pending','approved','rejected','locations'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'location' => 'required|string|max:255',
        ]);

        $session = Session::where('id', $id)
            ->where('tutor_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        $session->location = $request->location;
        $session->status = 'approved';
        $session->save();

        return back()->with('success', 'Session approved with location.');
    }

    public function reject($id)
    {
        $session = Session::where('id', $id)
            ->where('tutor_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        $session->status = 'rejected';
        $session->save();

        return back()->with('success', 'Session rejected.');
    }
}
