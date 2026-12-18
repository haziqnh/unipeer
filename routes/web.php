<?php

use Illuminate\Support\Facades\Auth;

// General Controllers
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Settings\GoogleAccountController;

// Learner Controllers
use App\Http\Controllers\Learner\DashboardController as LearnerDashboard;
use App\Http\Controllers\Learner\TutorApplicationController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SubjectController;

// Tutor Controllers
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Tutor\TutorAvailabilityController;


//------------------------------------------
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        $role = session('active_role', 'learner');
        switch ($role) {
            case 'admin':
            case 'super_admin':
                return redirect()->route('admin.dashboard');
            case 'tutor':
                return redirect()->route('tutor.dashboard');
            case 'learner':
            default:
                return redirect()->route('learner.dashboard');
        }
    }
    return view('index');
});

Route::middleware(['auth', 'account.status'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::get('/settings/account', [ProfileController::class, 'account'])->name('settings.account');
    Route::put('/settings/account', [ProfileController::class, 'updateAccount'])->name('settings.account.update');
    Route::get('/settings/password', [\App\Http\Controllers\Settings\PasswordController::class, 'edit'])->name('settings.password');
    Route::put('/settings/password', [\App\Http\Controllers\Settings\PasswordController::class, 'update'])->name('settings.password.update');
    Route::get('/settings/google/connect', [GoogleAccountController::class, 'connect'])
        ->middleware('throttle:10,1')->name('settings.google.connect');
    Route::get('/settings/google/callback', [GoogleAccountController::class, 'callback'])
        ->middleware('throttle:10,1')->name('settings.google.callback');
    Route::delete('/settings/google', [GoogleAccountController::class, 'disconnect'])
        ->name('settings.google.disconnect');
    Route::post('/switch-role', [\App\Http\Controllers\RoleSwitchController::class, 'switch'])->name('switch.role');
});

Route::middleware(['role:learner,tutor', 'profile.complete', 'account.status'])->prefix('learner')->group(function () {
    Route::get('/dashboard', [LearnerDashboard::class, 'index'])->name('learner.dashboard');
    Route::resource('learning-goals', \App\Http\Controllers\Learner\LearningGoalController::class)->only([
        'store',
        'update',
        'destroy'
    ]);
    Route::get('/tutor-application', [TutorApplicationController::class, 'tutorApplication'])->name('learner.tutorApplication');
    Route::get('/tutor-application-success', [TutorApplicationController::class, 'tutorApplicationSuccess'])->name('learner.tutorApplicationSuccess');
    Route::post('/submit-tutor-application', [TutorApplicationController::class, 'store'])->name('tutorApplication.submit');
    Route::get('/tutoring-requests', [App\Http\Controllers\Learner\TutoringRequestController::class, 'index'])->name('learner.tutoring-requests.index');
    Route::post('/tutoring-requests/create', [App\Http\Controllers\Learner\TutoringRequestController::class, 'store'])->name('learner.tutoring-requests.store');
    Route::post('/tutoring-requests/{request}/cancel', [App\Http\Controllers\Learner\TutoringRequestController::class, 'cancel'])->name('learner.tutoring-requests.cancel');
    Route::get('/tutoring-requests/{request}', [App\Http\Controllers\Learner\TutoringRequestController::class, 'show'])->name('learner.tutoring-requests.show');
    Route::post('/tutoring-requests/{tutoringRequest}/retry-match', [App\Http\Controllers\Learner\TutoringRequestController::class, 'retryMatch'])->name('learner.tutoring-requests.retry-match');
    Route::post('/tutoring-matches/{match}/accept', [App\Http\Controllers\Learner\TutoringMatchController::class, 'accept'])->name('learner.tutoring-matches.accept');

    Route::get('/my-sessions', [App\Http\Controllers\Learner\MySessionController::class, 'index'])->name('learner.sessions.index');
    Route::get('/my-sessions/{session}', [App\Http\Controllers\Learner\MySessionController::class, 'show'])->name('learner.sessions.show');

    Route::get('/find-tutors', [App\Http\Controllers\Learner\TutorFinderController::class, 'index'])->name('learner.find-tutor.index');
    Route::get('/find-tutors/{tutor}', [App\Http\Controllers\Learner\TutorFinderController::class, 'show'])->name('learner.tutors.show');

    Route::get('/feedback-and-rating', [App\Http\Controllers\Learner\FeedbackAndRatingController::class, 'index'])->name('learner.feedback-and-rating.index');
    Route::get('/feedback-and-rating/{session}', [App\Http\Controllers\Learner\FeedbackAndRatingController::class, 'create'])->name('learner.feedback-and-rating.show');
    Route::post('/feedback-and-rating/{session}', [App\Http\Controllers\Learner\FeedbackAndRatingController::class, 'store'])->name('learner.feedback-and-rating.store');

    Route::get('my-subject', [\App\Http\Controllers\Learner\MySubjectController::class, 'index'])->name('learner.my-subject.index');
    Route::get('my-subjects/{subject}', [\App\Http\Controllers\Learner\MySubjectController::class, 'show'])->name('learner.my-subject.show');
});

Route::middleware(['role:tutor', 'profile.complete', 'account.status'])
    ->prefix('tutor')
    ->group(function () {
        Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('tutor.dashboard');
        Route::get('/availability', [TutorAvailabilityController::class, 'index'])->name('tutor.availability.index');
        Route::post('/availability', [TutorAvailabilityController::class, 'store'])->name('tutor.availability.store');
        Route::put('/availability/{availability}', [TutorAvailabilityController::class, 'update'])->name('tutor.availability.update');
        Route::delete('/availability/{availability}', [TutorAvailabilityController::class, 'destroy'])->name('tutor.availability.destroy');
        Route::post('/availability/{availability}/toggle', [TutorAvailabilityController::class, 'toggle'])->name('tutor.availability.toggle');
        Route::get('/session-requests', [App\Http\Controllers\Tutor\SessionRequestController::class, 'index'])->name('tutor.session-requests.index');
        Route::get('/session-requests/{request}', [App\Http\Controllers\Tutor\SessionRequestController::class, 'show'])->name('tutor.session-requests.show');
        Route::post('/session-requests/{request}/confirm', [App\Http\Controllers\Tutor\SessionRequestController::class, 'confirm'])->name('tutor.session-requests.confirm');
        Route::get('/my-sessions', [App\Http\Controllers\Tutor\MySessionController::class, 'index'])->name('tutor.sessions.index');
        Route::get('/my-sessions/{session}', [App\Http\Controllers\Tutor\MySessionController::class, 'show'])->name('tutor.sessions.show');
        Route::post('/my-sessions/{session}/cancel', [App\Http\Controllers\Tutor\MySessionController::class, 'cancel'])->name('tutor.sessions.cancel');
        Route::get('/my-sessions/{session}/complete', [App\Http\Controllers\Tutor\MySessionController::class, 'completeForm'])->name('tutor.sessions.complete-form');
        Route::post('/my-sessions/{session}/complete', [App\Http\Controllers\Tutor\MySessionController::class, 'complete'])->name('tutor.sessions.complete');
        Route::get('/feedback-and-rating', [App\Http\Controllers\Tutor\FeedbackAndRatingController::class, 'index'])->name('tutor.feedback-and-rating.index');
        Route::get('/feedback-and-rating/{session}', [App\Http\Controllers\Tutor\FeedbackAndRatingController::class, 'create'])->name('tutor.feedback-and-rating.show');
        Route::post('/feedback-and-rating/{session}', [App\Http\Controllers\Tutor\FeedbackAndRatingController::class, 'store'])->name('tutor.feedback-and-rating.store');
        Route::get('my-subject', [\App\Http\Controllers\Tutor\MySubjectController::class, 'index'])->name('tutor.my-subject.index');
        Route::get('my-subjects/{subject}', [\App\Http\Controllers\Tutor\MySubjectController::class, 'show'])->name('tutor.my-subject.show');
    });

Route::middleware(['auth', 'role:admin, super_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('subjects', SubjectController::class);
    Route::get('/tutor-applications', [App\Http\Controllers\Admin\TutorApplicationController::class, 'index'])->name('admin.tutor-applications.index');
    Route::get('/tutor-applications/{id}', [App\Http\Controllers\Admin\TutorApplicationController::class, 'show'])
        ->name('admin.tutor-applications.show');
    Route::post('/tutor-applications/{id}/approve', [App\Http\Controllers\Admin\TutorApplicationController::class, 'approve'])
        ->name('admin.tutor-applications.approve');
    Route::post('/tutor-applications/{id}/reject', [App\Http\Controllers\Admin\TutorApplicationController::class, 'reject'])
        ->name('admin.tutor-applications.reject');
    Route::get('/users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('admin.users.index');
    Route::get('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('admin.users.show');
    Route::post('/users/{user}/roles', [App\Http\Controllers\Admin\UserManagementController::class, 'updateRoles'])->name('admin.users.roles.update');
    Route::post('/users/{user}/deactivate', [App\Http\Controllers\Admin\UserManagementController::class, 'deactivate'])->name('admin.users.deactivate');
    Route::post('/users/{user}/reactivate', [App\Http\Controllers\Admin\UserManagementController::class, 'reactivate'])->name('admin.users.reactivate');

    Route::get('/tutoring-requests', [\App\Http\Controllers\Admin\TutoringRequestController::class, 'index'])->name('admin.tutoring-requests.index');
    Route::get('/tutoring-requests/{tutoringRequest}', [\App\Http\Controllers\Admin\TutoringRequestController::class, 'show'])->name('admin.tutoring-requests.show');
    Route::post('/tutoring-requests/{tutoringRequest}/assign', [\App\Http\Controllers\Admin\TutoringRequestController::class, 'assign'])->name('admin.tutoring-requests.assign');
    Route::get('/matches', [\App\Http\Controllers\Admin\TutoringMatchController::class, 'index'])->name('admin.matches.index');
    Route::get('/sessions', [\App\Http\Controllers\Admin\TutoringSessionController::class, 'index'])->name('admin.sessions.index');
    Route::get('/sessions/{session}', [\App\Http\Controllers\Admin\TutoringSessionController::class, 'show'])->name('admin.sessions.show');
    Route::post('/sessions/{session}/cancel', [\App\Http\Controllers\Admin\TutoringSessionController::class, 'cancel'])->name('admin.sessions.cancel');
});



require __DIR__ . '/auth.php';
