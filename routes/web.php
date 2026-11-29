<?php

use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrollmentController as AdminEnrollmentController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Student\AccountStatusController;
use App\Http\Controllers\Student\AnnouncementController as StudentAnnouncementController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\EnrollmentController as StudentEnrollmentController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:register')
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'role:student'])
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/account-status', [AccountStatusController::class, 'show'])->name('account-status');
        Route::post('/account-status/reapply', [AccountStatusController::class, 'reapply'])->name('account-status.reapply');
        Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}', [StudentCourseController::class, 'show'])->name('courses.show');
        Route::get('/announcements', [StudentAnnouncementController::class, 'index'])->name('announcements.index');

        Route::middleware('approved')->group(function () {
            Route::get('/enrollments', [StudentEnrollmentController::class, 'index'])->name('enrollments.index');
            Route::post('/courses/{course}/enroll', [StudentEnrollmentController::class, 'store'])->name('enrollments.store');
            Route::post('/enrollments/{enrollment}/reapply', [StudentEnrollmentController::class, 'reapply'])->name('enrollments.reapply');
            Route::get('/enrollments/{enrollment}/payment', [StudentPaymentController::class, 'create'])->name('payments.create');
            Route::post('/enrollments/{enrollment}/payment', [StudentPaymentController::class, 'store'])->name('payments.store');
            Route::get('/payments/{payment}/proof', [StudentPaymentController::class, 'proof'])->name('payments.proof');
        });
    });

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/accounts', [AdminAccountController::class, 'index'])->name('accounts.index');
        Route::patch('/accounts/{user}/approve', [AdminAccountController::class, 'approve'])->name('accounts.approve');
        Route::patch('/accounts/{user}/reject', [AdminAccountController::class, 'reject'])->name('accounts.reject');
        Route::get('/enrollments', [AdminEnrollmentController::class, 'index'])->name('enrollments.index');
        Route::patch('/enrollments/{enrollment}/approve', [AdminEnrollmentController::class, 'approve'])->name('enrollments.approve');
        Route::patch('/enrollments/{enrollment}/reject', [AdminEnrollmentController::class, 'reject'])->name('enrollments.reject');
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
        Route::get('/payments/{payment}/proof', [AdminPaymentController::class, 'proof'])->name('payments.proof');
        Route::patch('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
        Route::patch('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');
        Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
    });
