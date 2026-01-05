<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TutorApplication;
use App\Models\User;
use App\Models\Subject;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class TutorApplicationController extends Controller
{
    public function index()
    {
        // Fetch applications grouped by status with pagination
        $pending = TutorApplication::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'pending_page');

        $approved = TutorApplication::where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'approved_page');

        $rejected = TutorApplication::where('status', 'rejected')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'rejected_page');

        return view('admin.tutor-applications.index', compact('pending', 'approved', 'rejected'));
    }

    public function show($id)
    {
        $app = TutorApplication::findOrFail($id);
        return view('admin.tutor-applications.show', compact('app'));
    }

    public function approve($id, NotificationService $ns)
    {
        $application = TutorApplication::findOrFail($id);

        // Update status
        $application->status = 'approved';
        $application->save();

        // Assign role "Tutor" to the user
        $user = User::findOrFail($application->user_id);

        if (!$user->hasRole('tutor')) {
            $user->roles()->attach(
                \App\Models\Role::where('name', 'tutor')->first()->id
            );
        }

        // Assign subjects to TutorSubject table
        $subjectNames = $application->subjects ?? [];
        $subjectIds = Subject::whereIn('name', $subjectNames)->pluck('id');

        if ($subjectIds->isNotEmpty()) {
            $user->tutorSubjects()->syncWithoutDetaching($subjectIds);
        }

        // Send notification to user about approval
        $title = "Tutor Application Approved";
        $body = "Your tutor application has been approved. You now have the tutor role.";
        $type = "tutor_application_approved";

        $ns->sendToUsers($title, $body, $type, null, [$application->user_id]);

        return redirect()
            ->route('admin.tutor-applications.show', $id)
            ->with('success', 'Tutor application approved, role granted and subjects assigned.');
    }

    public function reject(Request $request, $id, NotificationService $ns)
    {
        $request->validate([
            'remarks' => 'nullable|string|max:1000',
        ]);

        $application = TutorApplication::findOrFail($id);

        // Update status and remarks
        $application->status = 'rejected';
        $application->remarks = $request->remarks;
        $application->save();

        // Send notification to user about rejection
        $title = "Tutor Application Rejected";
        $body = "We regret to inform you that your tutor application has been rejected.";
        $type = "tutor_application_rejected";

        $ns->sendToUsers($title, $body, $type, null, [$application->user_id]);

        return redirect()
            ->route('admin.tutor-applications.show', $id)
            ->with('success', 'Tutor application rejected.');
    }
}
