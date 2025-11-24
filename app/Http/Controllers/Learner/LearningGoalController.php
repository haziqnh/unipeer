<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\LearningGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningGoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'goal_title' => 'required|string|max:50'
        ]);

        LearningGoal::create([
            'user_id' => Auth::id(),
            'goal_title' => $validated['goal_title'],
            'is_completed' => false,
        ]);

        return redirect()->route('learner.dashboard')->with('success', 'Goal added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(LearningGoal $learningGoal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LearningGoal $learningGoal)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LearningGoal $learningGoal)
    {
        // Confirm users own the learning goal
        if ($learningGoal->user_id !== Auth::id()) {
            abort(403);
        }

        $learningGoal->is_completed = (bool) $request->input('is_completed', false);
        $learningGoal->save();

        return redirect()->route('learner.dashboard')->with('success', 'Goal updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LearningGoal $learningGoal)
    {
        // Confirm users own the learning goal
        if ($learningGoal->user_id !== Auth::id()) {
            abort(403);
        }

        $learningGoal->delete();
        return redirect()->route('learner.dashboard')->with('success', 'Goal deleted successfully!');
    }
}
