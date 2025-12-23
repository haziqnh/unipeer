<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutorApplication;
use App\Models\LearnerFeedback;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Session;

class TutorController extends Controller
{
    public function index(Request $request)
    {
        $subjects = Subject::orderBy('name')->get();

        $query = DB::table('tutor_applications')
            ->leftJoin('learner_feedback', 'tutor_applications.user_id', '=', 'learner_feedback.user_id')
            ->where('tutor_applications.status', 'approved')
            ->select(
                'tutor_applications.user_id',
                'tutor_applications.subjects',
                'tutor_applications.availability',
                'tutor_applications.full_name as name',
                DB::raw('ROUND(AVG(learner_feedback.rating), 1) as rating')
            )
            ->groupBy(
                'tutor_applications.user_id',
                'tutor_applications.subjects',
                'tutor_applications.availability',
                'tutor_applications.full_name'
            );

        // Filter by subject
        if ($request->filled('subject')) {
            $query->whereJsonContains('tutor_applications.subjects', $request->subject);
        }

        // Filter by minimum rating
        if ($request->filled('rating')) {
            $query->havingRaw('AVG(learner_feedback.rating) >= ?', [$request->rating]);
        }

        // Filter by tutor name (partial match)
        if ($request->filled('search')) {
            $query->where('tutor_applications.full_name', 'like', '%' . $request->search . '%');
        }

        $tutors = $query->get()->map(function ($tutor) {
            $tutor->subject = json_decode($tutor->subjects, true)[0] ?? 'N/A';
            $tutor->availability = implode(', ', json_decode($tutor->availability, true) ?? []);
            $tutor->rating = $tutor->rating ?? 0;

            return $tutor;
        });

        return view('learner.findTutor', [
            'subjects' => $subjects,
            'recommendedTutors' => $tutors->sortByDesc('rating')->take(3),
            'allTutors' => $tutors,
            'selectedSubject' => $request->subject,
            'selectedRating' => $request->rating,
            'searchQuery' => $request->search,
        ]);
    }

    public function show($id)
    {
        $app = TutorApplication::where('user_id', $id)
            ->where('status', 'approved')
            ->firstOrFail();
        return view('learner.requestSession', compact('app'));

        /*$subjects = Subject::orderBy('name')->get();

        return view('learner.requestSession', [
            'subjects' => $subjects,
        ]);*/
    }

    public function store(Request $request)
    {
    $request->validate([
        'tutor_id' => 'required|exists:users,id',
        'tutor_full_name' => 'required|string',
        'subject' => 'required|string',
        'date' => 'required|date',
        'starting_time' => 'required|date_format:H:i',
        'ending_time' => 'required|date_format:H:i|after:starting_time',
    ]);

    Session::create([
        'learner_id' => Auth::id(),
        'tutor_id' => $request->tutor_id,
        'tutor_full_name' => $request->tutor_full_name,
        'subject' => $request->subject,
        'date' => $request->date,
        'starting_time' => $request->starting_time,
        'ending_time' => $request->ending_time,
        'status' => 'pending',
    ]);

    return redirect()->route('learner.myRequests')
        ->with('success', 'Session request submitted successfully.');
    }
}
