<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutoringRequest;
use App\Models\TutoringMatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TutoringRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = TutoringRequest::with([
            'learner.profile',
            'subject',
        ])
        ->withCount(['slots', 'matches'])
        ->orderBy('created_at', 'desc');

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $requests = $query->paginate(15);

        $subjects = \App\Models\Subject::orderBy('name')->get();

        return view('admin.tutoring-requests.index', compact('requests', 'subjects'));
    }

    public function show(TutoringRequest $tutoringRequest)
    {
        $tutoringRequest->load([
            'learner.profile',
            'subject',
            'slots',
            'matches.tutor.profile',
        ]);

        // Eligible tutors for manual assignment
        $tutors = User::whereHas('roles', function ($q) {
            $q->where('name', 'tutor');
        })
        ->whereHas('tutorSubjects', function ($q) use ($tutoringRequest) {
            $q->where('subject_id', $tutoringRequest->subject_id);
        })
        ->whereHas('profile', function ($q) {
            $q->where('accepting_new_tutees', true);
        })
        ->with('profile')
        ->orderBy('id', 'asc')
        ->get();

        return view('admin.tutoring-requests.show', compact('tutoringRequest', 'tutors'));
    }

    public function assign(Request $request, TutoringRequest $tutoringRequest)
    {
        $request->validate([
            'tutor_id' => ['required', 'exists:users,id'],
        ]);

        // Prevent assigning if already matched
        if ($tutoringRequest->matches()->where('status', 'accepted')->exists()) {
            return back()->withErrors([
                'error' => 'This request already has an accepted tutor.',
            ]);
        }

        DB::transaction(function () use ($request, $tutoringRequest) {

            TutoringMatch::create([
                'tutoring_request_id' => $tutoringRequest->id,
                'tutor_id' => $request->tutor_id,
                'matched_by' => 'admin',
                'status' => 'proposed', // waiting tutor confirmation
            ]);

            $tutoringRequest->update([
                'status' => 'matched',
            ]);
        });

        return redirect()
            ->route('admin.tutoring-requests.show', $tutoringRequest)
            ->with('success', 'Tutor assigned successfully. Awaiting tutor confirmation.');
    }
}
