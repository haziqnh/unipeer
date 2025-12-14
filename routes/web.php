<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Learner\DashboardController as LearnerDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboard;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Learner\TutorApplicationController;
// use App\Http\Controllers\TutorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

Route::middleware('role:learner,tutor')->prefix('learner')->group(function () {
    Route::get('/dashboard', [LearnerDashboard::class, 'index'])->name('learner.dashboard');
    Route::resource('learning-goals', \App\Http\Controllers\Learner\LearningGoalController::class)->only([
        'store',
        'update',
        'destroy'
    ]);
    Route::get('/tutor-application', [TutorApplicationController::class, 'tutorApplication'])->name('learner.tutorApplication');
    Route::get('/tutor-application-success', [TutorApplicationController::class, 'tutorApplicationSuccess'])->name('learner.tutorApplicationSuccess');
    Route::post('/submit-tutor-application', [TutorApplicationController::class, 'store'])->name('tutorApplication.submit');
    // Route::get('/subjects', [LearnerController::class, 'subjects'])->name('learner.subjects');
    // Route::get('/feedback', [LearnerController::class, 'feedback'])->name('learner.feedback');
    // Route::get('/profile', [LearnerController::class, 'profile'])->name('learner.profile');
});

Route::middleware('role:tutor')
     ->prefix('tutor')
     ->group(function () {
         Route::get('/dashboard', [TutorDashboard::class, 'index']);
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
