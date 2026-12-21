<?php

use App\Http\Controllers\Auth\PasswordOtpController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. Root Route: DriveGuard Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Pending Approval Notice (Accessible while logged out)
Route::get('/pending-approval', function (Request $request) {
    return view('auth.pending-approval', [
        'email' => $request->query('email', ''),
    ]);
})->name('approval.pending');

// 3. Forgot Password via 6-Digit Email OTP (Accessible while logged out)
Route::get('forgot-password-otp', [PasswordOtpController::class, 'create'])
    ->name('password.otp.request');
Route::post('forgot-password-otp/send', [PasswordOtpController::class, 'sendOtp'])
    ->middleware('throttle:10,1')
    ->name('password.otp.send');
Route::post('forgot-password-otp/verify', [PasswordOtpController::class, 'verifyOtp'])
    ->middleware('throttle:15,1')
    ->name('password.otp.verify');
Route::get('reset-password-otp', [PasswordOtpController::class, 'showResetForm'])
    ->name('password.otp.reset.form');
Route::post('reset-password-otp', [PasswordOtpController::class, 'resetPassword'])
    ->name('password.otp.reset');

// 4. Protected & Email-Verified LTO Admin Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Telemetry Dashboard, Suggestions & Reports
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/suggestions', [DashboardController::class, 'suggestions'])->name('dashboard.suggestions');
    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');
    Route::delete('/violations/{violation}', [DashboardController::class, 'destroyViolation'])->name('violations.destroy');

    // Dedicated Security & Access Page
    Route::get('/security', [DashboardController::class, 'security'])->name('security.index');
    Route::delete('/security/prune-logs', [DashboardController::class, 'pruneLoginActivities'])->name('security.prune-logs');

    // Profile Photo Upload / Remove (Base64)
    Route::post('/profile/photo', [DashboardController::class, 'updateProfilePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [DashboardController::class, 'removeProfilePhoto'])->name('profile.photo.remove');

    // First Admin Account Approval Controls
    Route::post('/admin-approvals/{user}/approve', [DashboardController::class, 'approveAdmin'])->name('admin-approvals.approve');
    Route::delete('/admin-approvals/{user}/reject', [DashboardController::class, 'rejectAdmin'])->name('admin-approvals.reject');

    // Active Session & Device Management
    Route::delete('/sessions/{sessionId}', [DashboardController::class, 'destroySession'])->name('sessions.destroy');
    Route::post('/sessions/logout-others', [DashboardController::class, 'logoutOtherDevices'])->name('sessions.logout-others');

    // Driver Management
    Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
    Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
    Route::put('/drivers/{driver}', [DriverController::class, 'update'])->name('drivers.update');
    Route::delete('/drivers/{driver}', [DriverController::class, 'destroy'])->name('drivers.destroy');

    // Admin Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';