<?php

use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Learner\DashboardController as LearnerDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Learner\TutorApplicationController;
use App\Http\Controllers\Learner\MySubjectsController;
use App\Http\Controllers\Learner\FeedbackController;
use App\Http\Controllers\Learner\TutorController;
use App\Http\Controllers\Learner\RequestController;
use App\Http\Controllers\Learner\SessionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tutor\TutorRequestController;
use App\Http\Controllers\Tutor\TutorSessionController;

Route::get('/', function () {
    return view('index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::get('/settings/account', [ProfileController::class, 'account'])->name('settings.account');
    Route::put('/settings/account', [ProfileController::class, 'updateAccount'])->name('settings.account.update');
    Route::get('/settings/password', [\App\Http\Controllers\Settings\PasswordController::class, 'edit'])->name('settings.password');
    Route::put('/settings/password', [\App\Http\Controllers\Settings\PasswordController::class, 'update'])->name('settings.password.update');
    Route::post('/switch-role', [\App\Http\Controllers\RoleSwitchController::class, 'switch'])->name('switch.role');
});

Route::middleware(['role:learner,tutor', 'profile.complete'])->prefix('learner')->group(function () {
    Route::get('/dashboard', [LearnerDashboard::class, 'index'])->name('learner.dashboard');
    Route::resource('learning-goals', \App\Http\Controllers\Learner\LearningGoalController::class)->only([
        'store',
        'update',
        'destroy'
    ]);
    Route::get('/tutor-application', [TutorApplicationController::class, 'tutorApplication'])->name('learner.tutorApplication');
    Route::get('/tutor-application-success', [TutorApplicationController::class, 'tutorApplicationSuccess'])->name('learner.tutorApplicationSuccess');
    Route::post('/submit-tutor-application', [TutorApplicationController::class, 'store'])->name('tutorApplication.submit');
    Route::get('/my-subjects', [MySubjectsController::class, 'mySubjects'])->name('learner.mySubjects');
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('learner.feedback');
    Route::get('/feedback-success', [FeedbackController::class, 'feedbackSuccess'])->name('learner.feedbackSuccess');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    Route::get('/find-tutor', [TutorController::class, 'index'])->name('learner.findTutor');
    Route::get('/request-session/{id}', [TutorController::class, 'show'])->name('learner.requestSession');
    Route::post('/request-session', [TutorController::class, 'store'])->name('learner.session.store');
    Route::get('/my-requests', [App\Http\Controllers\Learner\RequestController::class, 'index'])->name('learner.myRequests');
    Route::get('/my-sessions', [App\Http\Controllers\Learner\SessionController::class, 'index'])->name('learner.mySessions');
    
    // Route::get('/subjects', [LearnerController::class, 'subjects'])->name('learner.subjects');
    // Route::get('/feedback', [LearnerController::class, 'feedback'])->name('learner.feedback');
    // Route::get('/profile', [LearnerController::class, 'profile'])->name('learner.profile');
});

Route::middleware(['role:tutor', 'profile.complete'])
     ->prefix('tutor')
     ->group(function () {
         Route::get('/dashboard', [TutorDashboard::class, 'index'])->name('tutor.dashboard');
         // My Requests
        Route::get('/my-requests', [TutorRequestController::class, 'index'])->name('tutor.myRequests');
        Route::post('/my-requests/{id}/approve', [TutorRequestController::class, 'approve']);
        Route::post('/my-requests/{id}/reject', [TutorRequestController::class, 'reject']);

        // My Sessions
        Route::get('/my-sessions', [TutorSessionController::class, 'index'])->name('tutor.mySessions');
        Route::post('/my-sessions/{id}/complete', [TutorSessionController::class, 'complete']);
        Route::post('/my-sessions/{id}/cancel', [TutorSessionController::class, 'cancel']);
        Route::post('/my-sessions/{id}/miss', [TutorSessionController::class, 'miss']);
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
});



require __DIR__.'/auth.php';
