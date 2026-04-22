<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\PredictionController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Lecturer\LecturerDashboardController;
use App\Http\Controllers\Student\StudentDashboardController;

// ─── Root ─────────────────────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth', 'role:admin'])
     ->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
         ->name('dashboard');

    // ─── User Management ──────────────────────────────────────────────────
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/',                [UserManagementController::class, 'index']) ->name('index');
        Route::get('/create',          [UserManagementController::class, 'create'])->name('create');
        Route::post('/',               [UserManagementController::class, 'store']) ->name('store');
        Route::patch('/{user}/toggle', [UserManagementController::class, 'toggle'])->name('toggle');
    });

    // ─── Course Management ────────────────────────────────────────────────
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/',                  [CourseController::class, 'index']) ->name('index');
        Route::get('/create',            [CourseController::class, 'create'])->name('create');
        Route::post('/',                 [CourseController::class, 'store']) ->name('store');
        Route::get('/{course}',          [CourseController::class, 'show'])  ->name('show');
        Route::get('/{course}/edit',     [CourseController::class, 'edit'])  ->name('edit');
        Route::put('/{course}',          [CourseController::class, 'update'])->name('update');
        Route::patch('/{course}/toggle', [CourseController::class, 'toggle'])->name('toggle');
    });

    // ─── Enrollment Management ────────────────────────────────────────────
    Route::prefix('enrollments')->name('enrollments.')->group(function () {
        Route::get('/',                       [EnrollmentController::class, 'index'])  ->name('index');
        Route::get('/{student}/create',       [EnrollmentController::class, 'create']) ->name('create');
        Route::post('/{student}',             [EnrollmentController::class, 'store'])  ->name('store');
        Route::get('/{student}/show',         [EnrollmentController::class, 'show'])   ->name('show');
        Route::delete('/remove/{enrollment}', [EnrollmentController::class, 'destroy'])->name('destroy');
    });

    // ─── Grade Entry ──────────────────────────────────────────────────────
    Route::prefix('grades')->name('grades.')->group(function () {
        Route::get('/',                     [GradeController::class, 'index'])     ->name('index');
        Route::get('/{student}/entry',      [GradeController::class, 'create'])    ->name('create');
        Route::post('/{student}',           [GradeController::class, 'store'])     ->name('store');
        Route::get('/{student}/transcript', [GradeController::class, 'transcript'])->name('transcript');
    });

    // ─── Predictions ──────────────────────────────────────────────────────
    Route::prefix('predictions')->name('predictions.')->group(function () {
        Route::get('/',            [PredictionController::class, 'index'])     ->name('index');
        Route::get('/{studentId}', [PredictionController::class, 'show'])      ->name('show');
        Route::post('/batch',      [PredictionController::class, 'runBatch'])  ->name('batch');
        Route::post('/{student}',  [PredictionController::class, 'predictOne'])->name('one');
    });

    // ─── Analytics Insights ───────────────────────────────────────────────
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
    });
});

// ─── Lecturer Routes ──────────────────────────────────────────────────────────
Route::prefix('lecturer')
     ->name('lecturer.')
     ->middleware(['auth', 'role:lecturer'])
     ->group(function () {

    Route::get('/dashboard', [LecturerDashboardController::class, 'index'])
         ->name('dashboard');
});

// ─── Student Routes ───────────────────────────────────────────────────────────
Route::prefix('student')
     ->name('student.')
     ->middleware(['auth', 'role:student'])
     ->group(function () {

    Route::get('/dashboard', [StudentDashboardController::class, 'index'])
         ->name('dashboard');
});

// ─── Breeze auth routes (login, logout, password reset etc.) ──────────────────
require __DIR__.'/auth.php';
