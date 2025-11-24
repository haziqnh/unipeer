<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userGoals = $user->learningGoals()
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        return view('learner.dashboard', [
            'goals' => $userGoals,
        ]);
    }
}
