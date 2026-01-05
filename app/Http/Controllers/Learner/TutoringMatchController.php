<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\TutoringMatch;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TutoringMatchController extends Controller
{
    public function accept(TutoringMatch $match, NotificationService $ns)
    {
        $request = $match->request;

        // Security check
        abort_if($request->learner_id !== Auth::id(), 403);

        DB::transaction(function () use ($match, $request) {

            // Reject other matches
            TutoringMatch::where('tutoring_request_id', $request->id)
                ->where('id', '!=', $match->id)
                ->update(['status' => 'rejected']);

            // Accept selected tutor
            $match->update(['status' => 'accepted']);

            // Update request status
            $request->update(['status' => 'matched']);
        });

        // Notify the tutor
        $ns->sendToUsers(
            'You have received a session request',
            'You have received a tutoring session request from ' . Auth::user()->profile->full_name,
            'notifications', null,
            $match->tutor_id,
        );

        return redirect()
            ->route('learner.tutoring-requests.show', $request->id)
            ->with('success', 'Tutor selected. Waiting for tutor confirmation.');
    }
}
