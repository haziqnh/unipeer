<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutoringSession;
use App\Models\FeedbackAndRating;
use Illuminate\Support\Facades\Auth;

class FeedbackAndRatingController extends Controller
{
    public function index()
    {
        $sessions = TutoringSession::with(['tutor.profile', 'subject', 'feedbackAndRating'])
            ->where('learner_id', Auth::id())
            ->where('status', 'completed')
            ->orderBy('start_at', 'desc')
            ->get();

        return view('learner.feedback-and-rating.index', compact('sessions'));
    }

    public function create(TutoringSession $session)
    {
        abort_if($session->learner_id !== Auth::id(), 403);
        abort_if($session->status !== 'completed', 403);

        $alreadyReviewed = $session->feedbackAndRating
            ->where('from_user_id', Auth::id())
            ->isNotEmpty();

        abort_if($alreadyReviewed, 403);

        return view('learner.feedback-and-rating.show', compact('session'));
    }

    public function store(Request $request, TutoringSession $session)
    {
        abort_if($session->learner_id !== Auth::id(), 403);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        FeedbackAndRating::create([
            'session_id'   => $session->id,
            'from_user_id' => Auth::id(),
            'to_user_id'   => $session->tutor_id,
            'from_role'    => 'learner',
            'rating'       => $request->rating,
            'comment'      => $request->comment,
        ]);

        return redirect()
            ->route('learner.feedback-and-rating.index')
            ->with('success', 'Feedback submitted successfully.');
    }
}

