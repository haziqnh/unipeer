<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index()
    {
        // Static tutors data for interface demo
        $recommendedTutors = [
            ['name' => 'Ahmad Nusral Danial', 'subject' => 'Mathematics', 'rating' => 4.9 , 'availability' => 'Monday,Tuesday,Wednesday'],
            ['name' => 'Nurul Aina', 'subject' => 'Physics', 'rating' => 4.8 , 'availability' => 'Monday,Saturday,Sunday'],
        ];

        $allTutors = [
            ['name' => 'Faris Hadi', 'subject' => 'Chemistry', 'rating' => 4.2, 'availability' => 'Monday,Tuesday'],
            ['name' => 'Aiman Syah', 'subject' => 'Biology', 'rating' => 4.0 , 'availability' => 'Wednesday'],
            ['name' => 'Siti Rahmah', 'subject' => 'English', 'rating' => 4.3, 'availability' => 'Tuesday,Wednesday,Thursday,Friday'],
        ];

        return view('learner.findTutor', compact('recommendedTutors', 'allTutors'));
    }
}
