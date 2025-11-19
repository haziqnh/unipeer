<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LearnerController extends Controller
{
    public function dashboard()
    {
        return view('learner.dashboard');
    }
}
