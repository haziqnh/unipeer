<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LearnerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TutorApplicationController;

Route::post('/submit-tutor-application', [TutorApplicationController::class, 'store'])->name('tutor.application.submit');

Route::get('/', function () {
    return view('index');
});


Route::middleware('role:learner,tutor')
    ->prefix('learner')
    ->group(function () {
        Route::get('/dashboard', [LearnerController::class, 'dashboard'])->name('learner.dashboard');
        Route::get('/tutor-application', [LearnerController::class, 'tutorApplication'])->name('learner.tutorApplication');
        Route::get('/tutor-application-success', [LearnerController::class, 'tutorApplicationSuccess'])->name('learner.tutorApplicationSuccess');
        //Route::post('/submit-tutor-application', [TutorApplicationController::class, 'store'])->name('tutor.application.submit');
        // Route::get('/subjects', [LearnerController::class, 'subjects'])->name('learner.subjects');
        // Route::get('/feedback', [LearnerController::class, 'feedback'])->name('learner.feedback');
        // Route::get('/profile', [LearnerController::class, 'profile'])->name('learner.profile');
    });

// Route::middleware('role:tutor')
//     ->prefix('tutor')
//     ->group(function () {
//         Route::get('/dashboard', [TutorController::class, 'index']);
//     });

// Route::middleware('role:admin,super_admin')
//     ->prefix('admin')
//     ->group(function () {
//         Route::get('/dashboard', [AdminController::class, 'index']);
//     });



require __DIR__.'/auth.php';
