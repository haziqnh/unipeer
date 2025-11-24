<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Learner\DashboardController as LearnerDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SubjectController;
// use App\Http\Controllers\TutorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::middleware('role:learner,tutor') 
    ->prefix('learner')
    ->group(function () {
        Route::get('/dashboard', [LearnerDashboard::class, 'index'])->name('learner.dashboard');
        Route::resource('learning-goals', \App\Http\Controllers\Learner\LearningGoalController::class)->only([
            'store', 'update', 'destroy'
        ]);
        // Route::get('/subjects', [LearnerController::class, 'subjects'])->name('learner.subjects');
        // Route::get('/feedback', [LearnerController::class, 'feedback'])->name('learner.feedback');
        // Route::get('/profile', [LearnerController::class, 'profile'])->name('learner.profile');
    });

// Route::middleware('role:tutor')
//     ->prefix('tutor')
//     ->group(function () {
//         Route::get('/dashboard', [TutorController::class, 'index']);
//     });

Route::middleware(['auth', 'role:admin, super_admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'dashboard'])->name('admin.dashboard');
        Route::resource('subjects', SubjectController::class);
    });



require __DIR__.'/auth.php';
