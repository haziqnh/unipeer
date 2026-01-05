<?php

namespace App\Services;

use App\Models\TutoringMatch;
use App\Models\TutoringRequest;
use App\Models\User;
use Carbon\Carbon;

class MatchingService
{
    public function autoMatch(TutoringRequest $request): void
    {
        $subjectId = $request->subject_id;
        $learnerId = $request->learner_id;

        $tutors = User::query()
            ->whereHas('roles', fn ($q) =>
                $q->where('name', 'tutor')
            )
            ->whereHas('tutorSubjects', fn ($q) =>
                $q->where('subject_id', $subjectId)
            )
            ->whereHas('profile', fn ($q) =>
                $q->where('accepting_new_tutees', true)
            )
            ->whereKeyNot($learnerId)
            ->get();

        $slots = $request->slots;

        $eligibleTutors = [];
        $finalTutors = [];

        foreach ($tutors as $tutor) {
            foreach ($slots as $slot) {
                if ($this->tutorCanCoverSlot($tutor, $slot)) {
                    $eligibleTutors[] = $tutor;
                    break;
                }
            }
        }

        foreach ($eligibleTutors as $tutor) {
            foreach ($slots as $slot) {
                if ($this->tutorCanCoverSlot($tutor, $slot) && !$this->hasSessionConflict($tutor->id, $slot)) {
                    $finalTutors[] = $tutor;
                    break;
                }
            }
        }
        foreach ($finalTutors as $tutor) {
            TutoringMatch::firstOrCreate([
                'tutoring_request_id' => $request->id,
                'tutor_id' => $tutor->id,
            ], [
                'matched_by' => 'system',
                'score' => null,
                'status' => 'proposed',
            ]);
        }
    }

    private function tutorCanCoverSlot($tutor, $slot): bool
    {
        $dayOfWeek = Carbon::parse($slot->start_at)->dayOfWeekIso - 1; // 0 (Mon) to 6 (Sun)
        $startTime = Carbon::parse($slot->start_at)->format('H:i:s');
        $endTime = Carbon::parse($slot->end_at)->format('H:i:s');

        return $tutor->availabilities()
            ->where('day_of_week', $dayOfWeek)
            ->where('start_time', '<=', $startTime)
            ->where('end_time', '>=', $endTime)
            ->where('is_active', true)
            ->exists();
    }

    private function hasSessionConflict($userId, $slot): bool
    {
        return \App\Models\TutoringSession::query()
            ->where('tutor_id', $userId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($slot) {
                $query->where('start_at', '<', $slot->end_at)
                      ->where('end_at', '>', $slot->start_at);
            })
            ->exists();
    }
    
}