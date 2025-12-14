<?php

namespace App\Http\Controllers\Tutor;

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

        return view('tutor.dashboard', [
            'goals' => $userGoals,
        ]);
    }
}
