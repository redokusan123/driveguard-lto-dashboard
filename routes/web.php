<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Root Route: Redirect directly to Dashboard if logged in, otherwise Login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// 2. Protected LTO Admin Routes
Route::middleware(['auth'])->group(function () {
    // Telemetry Dashboard & Reports
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');
    Route::delete('/violations/{violation}', [DashboardController::class, 'destroyViolation'])->name('violations.destroy');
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

require __DIR__.'/auth.php';