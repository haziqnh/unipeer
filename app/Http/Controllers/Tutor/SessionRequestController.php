<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\TutoringRequest;
use App\Models\TutoringRequestSlot;
use App\Models\TutoringSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionRequestController extends Controller
{
    public function index()
    {
        $requests = TutoringRequest::where('status', 'matched')
            ->whereHas('matches', function ($query) {
                $query->where('tutor_id', Auth::id())
                    ->where('status', 'accepted');
            })
            ->with(['subject', 'learner.profile'])
            ->latest()
            ->get();

        return view('tutor.session-requests.index', compact('requests'));
    }

    public function show(TutoringRequest $request)
    {
        // Ensure the tutor is matched to this request
        $match = $request->matches()
            ->where('tutor_id', Auth::id())
            ->where('status', 'accepted')
            ->firstOrFail();

        // if (!$match) {
        //     abort(403, 'Unauthorized action.');
        // }

        $request->load(['subject', 'learner.profile', 'slots']);

        return view('tutor.session-requests.show', compact('request', 'match'));
    }

    public function confirm(Request $req, TutoringRequest $request)
    {
        $req->validate([
            'slot_id' => ['required', 'exists:tutoring_request_slots,id'],
        ]);

        $slot = TutoringRequestSlot::where('id', $req->slot_id)
            ->where('tutoring_request_id', $request->id)
            ->firstOrFail();

        $tutorId = Auth::id();

        DB::transaction(function () use ($request, $slot, $tutorId) {

            // Double booking check for Tutor
            $conflict = TutoringSession::where('tutor_id', $tutorId)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where(function ($query) use ($slot) {
                    $query->where('start_at', '<', $slot->end_at)
                        ->where('end_at', '>', $slot->start_at);
                })->exists();

            // Double booking check for Learner
            $conflictLearner = TutoringSession::where('learner_id', $request->learner_id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where(function ($query) use ($slot) {
                    $query->where('start_at', '<', $slot->end_at)
                        ->where('end_at', '>', $slot->start_at);
                })->exists();

            if ($request->session) {
                abort(422, 'This tutoring request already has a confirmed session.');
            }

            if ($conflictLearner) {
                abort(422, 'The learner already has a session booked during this time slot.');
            }

            if ($conflict) {
                abort(422, 'You already have a session booked during this time slot.');
            }

            // Create Tutoring Session
            TutoringSession::create([
                'tutoring_request_id' => $request->id,
                'tutor_id' => $tutorId,
                'learner_id' => $request->learner_id,
                'subject_id' => $request->subject_id,
                'start_at' => $slot->start_at,
                'end_at' => $slot->end_at,
                'status' => 'confirmed',
                'created_by' => $tutorId,
                'confirmed_at' => now(),
            ]);

            // Update Match
            $request->matches()
                ->where('tutor_id', $tutorId)
                ->update(['status' => 'accepted']);

            // Update Request Status
            $request->update(['status' => 'closed']);
        });

        return redirect()
            ->route('tutor.session-requests.index')
            ->with('success', 'Tutoring session confirmed successfully.');
    }
}
