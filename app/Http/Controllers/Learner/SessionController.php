<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        $upcomingSessions = [
            [
                'tutor' => 'Ahmad Nusral Danial',
                'subject' => 'Mathematics',
                'date' => '2025-12-15',
                'time' => '10:00 AM - 11:00 AM',
                'location' => 'Library Room 3',
                'status' => 'Accepted',
            ],
            [
                'tutor' => 'Nurul Aina',
                'subject' => 'Physics',
                'date' => '2025-12-16',
                'time' => '2:00 PM - 3:00 PM',
                'location' => 'Lab 2',
                'status' => 'Cancelled',
            ],
        ];

        $pastSessions = [
            [
                'tutor' => 'Faris Hadi',
                'subject' => 'Chemistry',
                'date' => '2025-12-10',
                'time' => '1:00 PM - 2:00 PM',
                'location' => 'Lab 1',
                'status' => 'Completed',
            ],
            [
                'tutor' => 'Aisyah Putri',
                'subject' => 'English',
                'date' => '2025-12-08',
                'time' => '3:00 PM - 4:00 PM',
                'location' => 'Room 7',
                'status' => 'Missed',
            ],
        ];

        return view('learner.mySessions', compact('upcomingSessions', 'pastSessions'));
    }
}
