<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class MySubjectsController extends Controller
{
    public function mySubjects()
    {
        $user = Auth::user();

        return view('learner.mysubjects');
    }

}