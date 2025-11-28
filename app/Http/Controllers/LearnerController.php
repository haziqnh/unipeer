<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LearnerController extends Controller
{
    public function dashboard()
    {
        return view('learner.dashboard');
    }

    public function tutorApplication()
    {
        return view('learner.tutorApplication');
    }

    public function tutorApplicationSuccess()
    {
    return view('learner.tutorApplicationSuccess');
    }

}
