<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\TutorAvailability;

class TutorAvailabilityController extends Controller
{
    public function index()
    {
        $availabilities = TutorAvailability::where('tutor_id', Auth::id())
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('tutor.availability.index', compact('availabilities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
        ]);

        $tutorId = Auth::id();

        // Overlap validation
        $conflict = TutorAvailability::where('tutor_id', $tutorId)
            ->where('day_of_week', $request->day_of_week)
            ->where('is_active', true)
            ->where(function ($query) use ($request) {
                $query->where('start_time', '<', $request->end_time)
                    ->where('end_time', '>', $request->start_time);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors([
                'time' => 'This time slot overlaps with an existing availability.',
            ])->withInput();
        }

        TutorAvailability::create([
            'tutor_id'   => $tutorId,
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time'  => $request->end_time,
            'is_active' => true,
        ]);

        return back()->with('success', 'Availability slot added successfully.');
    }

    public function update(Request $request, TutorAvailability $availability)
    {
        if ($availability->tutor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
        ]);

        // Overlap validation (exclude current slot)
        $conflict = TutorAvailability::where('tutor_id', $availability->tutor_id)
            ->where('day_of_week', $request->day_of_week)
            ->where('id', '!=', $availability->id)
            ->where('is_active', true)
            ->where(function ($query) use ($request) {
                $query->where('start_time', '<', $request->end_time)
                    ->where('end_time', '>', $request->start_time);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors([
                'time' => 'This time slot overlaps with an existing availability.',
            ]);
        }

        $availability->update([
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time'  => $request->end_time,
        ]);

        return back()->with('success', 'Availability updated successfully.');
    }

    public function destroy(TutorAvailability $availability)
    {
        if ($availability->tutor_id !== Auth::id()) {
            abort(403);
        }

        $availability->delete();

        return back()->with('success', 'Availability slot removed.');
    }

    public function toggle(TutorAvailability $availability)
    {
        if ($availability->tutor_id !== Auth::id()) {
            abort(403);
        }

        $availability->update([
            'is_active' => ! $availability->is_active,
        ]);

        return back()->with('success', 'Availability status updated.');
    }
}
