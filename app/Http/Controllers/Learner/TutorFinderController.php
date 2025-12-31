<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\User;

use Illuminate\Http\Request;

class TutorFinderController extends Controller
{
    public function index()
    {
        $subjectId = request()->query('subject_id');
        $subjects = Subject::orderBy('name')->get();

        $tutors = User::whereHas('roles', function ($q) {
            $q->where('name', 'tutor');
        })
            ->whereHas('profile', function ($q) {
                $q->where('accepting_new_tutees', true);
            })
            ->when($subjectId, function ($query) use ($subjectId) {
                $query->whereHas('tutorSubjects', function ($q) use ($subjectId) {
                    $q->where('subjects.id', $subjectId);
                });
            })
            ->with(['profile', 'tutorSubjects'])
            ->paginate(9)
            ->withQueryString();

        return view('learner.find-tutor.index', compact(
            'tutors',
            'subjects',
            'subjectId'
        ));
    }

    public function show(User $tutor)
    {
        abort_unless($tutor->roles->contains('name', 'tutor'), 404);
        $tutor->load(['profile', 'tutorSubjects', 'availabilities']);

        return view('learner.find-tutor.show', compact('tutor'));
    }
}
