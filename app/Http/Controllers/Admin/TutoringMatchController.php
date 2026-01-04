<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TutoringMatch;

class TutoringMatchController extends Controller
{
    public function index(Request $request)
    {
        $query = TutoringMatch::with([
            'request.subject',
            'request.learner.profile',
            'tutor.profile',
        ])
            ->orderBy('created_at', 'desc');

        // ===== Filters =====

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('matched_by')) {
            $query->where('matched_by', $request->matched_by);
        }

        if ($request->filled('tutor_id')) {
            $query->where('tutor_id', $request->tutor_id);
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('request', function ($q) use ($request) {
                $q->where('subject_id', $request->subject_id);
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $matches = $query->paginate(20);

        // Filter dropdown data
        $subjects = \App\Models\Subject::orderBy('name')->get();
        $tutors = \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'tutor'))
            ->with('profile')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.matches.index', compact(
            'matches',
            'subjects',
            'tutors'
        ));
    }
}
