<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class FeedbackController extends Controller
{
public function create()
{
    $tutors = User::whereHas('roles', function ($query) {
    $query->where('name', 'tutor');
    })->get();

    return view('learner.feedback', compact('tutors'));
}

}
