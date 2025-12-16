<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\NotificationService;
use App\Models\LearnerFeedback;

class FeedbackController extends Controller
{
public function index()
{
    $tutors = User::whereHas('roles', function ($query) {
    $query->where('name', 'tutor');
    })->get();

    $tutorsName = User::join('role_user', 'users.id', '=', 'role_user.user_id')
    ->join('user_profiles', 'users.id', '=', 'user_profiles.user_id')
    ->where('role_user.role_id', 2)
    ->select('user_profiles.full_name')
    ->get();

    return view('learner.feedback', compact('tutors', 'tutorsName'));
}

public function store(Request $req, NotificationService $ns)
    {
        $req->validate([
            'tutorsName' => 'required',
            'rating' => 'required',
            'comments' => 'required',
        ]);

        LearnerFeedback::create([
            'user_id' => Auth::id(),
            'tutorsName' => $req->tutorsName,
            'rating' => $req->rating,
            'comments' => $req->comments,
        ]);

        // Send notification to admins about new feedback
        $title = "New Feedback Submitted";
        $body = "A new feedback has been submitted by " . Auth::user()->name . ".";
        $type = "feedback";

        // Get All admin user IDs
        $adminUserIds = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['admin']);
        })->pluck('id')->toArray();

        $ns->sendToUsers($title, $body, $type, null, $adminUserIds);

        return redirect()->route('learner.feedbackSuccess');
    }

    public function feedbackSuccess()
    {
        return view('learner.feedbackSuccess');
    }

}
