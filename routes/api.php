<?php

use App\Http\Controllers\Api\DriverAuthController;
use App\Http\Controllers\Api\TelemetryController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

// 1. Endpoint for API Token (kept for future Sanctum use)
Route::post('/sanctum/token', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'device_name' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    return ['token' => $user->createToken($request->device_name)->plainTextToken];
});

// 2. Driver Login Endpoint for Android App
Route::post('/driver/login', [DriverAuthController::class, 'login']);

// 3. Telemetry Sync Route for Android App
Route::post('/sync-violations', [TelemetryController::class, 'syncViolations']);