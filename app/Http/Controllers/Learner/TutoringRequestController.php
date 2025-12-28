<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutoringRequest;
use App\Models\TutoringRequestSlot;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Services\MatchingService;




class TutoringRequestController extends Controller
{
    public function index()
    {
        $subjects = \App\Models\Subject::orderBy('name')->get();

        $requests = TutoringRequest::with('subject')
            ->where('learner_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('learner.tutoring-requests.index', compact('subjects', 'requests'));
    }

    public function show($id)
    {
        $request = TutoringRequest::with([
            'subject',
            'slots',
            'matches.tutor.profile',
        ])->where('learner_id', Auth::id())->findOrFail($id);

        $acceptedMatch = $request->matches->firstWhere('status', 'accepted');

        return view('learner.tutoring-requests.show', compact('request', 'acceptedMatch'));
    }

    public function retryMatch(TutoringRequest $tutoringRequest, MatchingService $matchingService)
    {
        // Ensure the request belongs to the authenticated learner
        if ($tutoringRequest->learner_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Only open request can retry matching
        if ($tutoringRequest->status !== 'open') {
            return back()->withErrors(['error' => 'Only open requests can retry matching.']);
        }

        if ($tutoringRequest->updated_at->gt(now()->subMinutes(1))) {
            return back()->withErrors(['error' =>'Please wait a minute before retrying.']);
        }

        // Remove old proposed matches only
        $tutoringRequest->matches()->where('status', 'proposed')->delete();

        // Trigger auto-matching
        $matchingService->autoMatch($tutoringRequest);

        //Update the updated_at timestamp to prevent immediate retries
        $tutoringRequest->touch();

        return back()->with('success', 'Auto matching has been retried.');
    }

    public function store(Request $request, MatchingService $matchingService)
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'slots' => ['required', 'array', 'min:1'],
            'slots.*.start_at' => ['required', 'date', 'after:now'],
            'slots.*.end_at' => ['required', 'date',],
        ]);

        $slots = $request->input('slots');

        foreach($slots as $index => $slot) {
            $start = Carbon::parse($slot['start_at']);
            $end = Carbon::parse($slot['end_at']);

            // Check that start time is in the future
            if ($start->isPast()) {
                return back()->withErrors([
                    "slots.$index.start_at" => 'The start time must be a future date and time.',
                ])->withInput();
            }

            // Check that end time is after start time
            if ($end->lessThanOrEqualTo($start)) {
                return back()->withErrors([
                    "slots.$index.end_at" => 'The end time must be after the start time.',
                ])->withInput();
            }

            // Duration Rules: Minimum 30 minutes, Maximum 2 hours
            $duration = $start->diffInMinutes($end);
            if ($duration < 30 || $duration > 120) {
                return back()->withErrors([
                    "slots.$index.end_at" => 'Each slot must be between 30 minutes and 2 hours long.',
                ])->withInput();
            }
        }

        // Prevent overlapping slots
        $sortedSlots = collect($slots)->map(function ($slot) {
            return [
                'start' => Carbon::parse($slot['start_at']),
                'end' => Carbon::parse($slot['end_at']),
            ];
        })->sortBy('start')->values();

        for ($i = 0; $i < $sortedSlots->count() - 1; $i++) {
            if ($sortedSlots[$i]['end']->greaterThan($sortedSlots[$i + 1]['start'])) {
                return back()->withErrors([
                    'slots' => 'Time slots must not overlap with each other.',
                ])->withInput();
            }
        }

        // Create Tutoring Request and Slots in a transaction
        $tutoringRequest = DB::transaction(function () use ($request, $slots) {
            $tutoringRequest = TutoringRequest::create([
                'learner_id' => Auth::id(),
                'subject_id' => $request->subject_id,
                'notes' => $request->notes,
                'status' => 'open',
            ]);
            
            foreach ($slots as $slot) {
                TutoringRequestSlot::create([
                    'tutoring_request_id' => $tutoringRequest->id,
                    'start_at' => Carbon::parse($slot['start_at']),
                    'end_at' => Carbon::parse($slot['end_at']),
                ]);
            }
            return $tutoringRequest;
        });
        // Trigger auto-matching
        $matchingService->autoMatch($tutoringRequest);

        return redirect()->route('learner.tutoring-requests.index')
        ->with('success', 'Tutoring request submitted. Tutors are being matched.');

    }

    public function cancel(TutoringRequest $request)
    {
        // Ensure the request belongs to the authenticated learner
        if ($request->learner_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Only open requests can be cancelled
        if ($request->status !== 'open') {
            return back()->withErrors(['error' => 'Only open requests can be cancelled.']);
        }

        $request->status = 'cancelled';
        $request->save();

        return redirect()->route('learner.tutoring-requests.index')
            ->with('success', 'Tutoring request cancelled successfully.');
    }
}
