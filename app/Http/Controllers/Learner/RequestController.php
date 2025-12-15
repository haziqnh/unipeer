<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function index()
    {
        $requests = [
            [
                'tutor' => 'Ahmad Nusral Danial',
                'subject' => 'Mathematics',
                'date' => '2025-12-15',
                'time' => '10:00 AM - 11:00 AM',
                'status' => 'Pending',
            ],
            [
                'tutor' => 'Nurul Aina',
                'subject' => 'Physics',
                'date' => '2025-12-16',
                'time' => '2:00 PM - 3:00 PM',
                'status' => 'Accepted',
            ],
            [
                'tutor' => 'Faris Hadi',
                'subject' => 'Chemistry',
                'date' => '2025-12-17',
                'time' => '1:00 PM - 2:00 PM',
                'status' => 'Rejected',
            ],
        ];

        return view('learner.myRequests', compact('requests'));
    }
}
