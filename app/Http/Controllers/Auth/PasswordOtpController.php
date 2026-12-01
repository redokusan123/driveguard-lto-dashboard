<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordOtpController extends Controller
{
    private const OTP_TTL_MINUTES = 5;
    private const MAX_ATTEMPTS = 5;
    private const RESEND_COOLDOWN_SECONDS = 45;

    public function create(Request $request): View
    {
        $email = old('email', $request->session()->get('password_otp_email', ''));
        $otpSent = (bool) $request->session()->get('password_otp_sent', false);

        return view('auth.forgot-password-otp', compact('email', 'otpSent'));
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withInput()->withErrors([
                'email' => 'No LTO administrator account found with that email address.',
            ]);
        }

        $record = PasswordResetOtp::where('email', $email)->first();

        if ($record && $record->last_sent_at && $record->last_sent_at->diffInSeconds(now()) < self::RESEND_COOLDOWN_SECONDS) {
            $wait = self::RESEND_COOLDOWN_SECONDS - (int) $record->last_sent_at->diffInSeconds(now());
            return back()->withInput()->withErrors([
                'email' => "Please wait {$wait} second(s) before requesting another OTP code.",
            ]);
        }

        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(self::OTP_TTL_MINUTES);

        PasswordResetOtp::updateOrCreate(
            ['email' => $email],
            [
                'code_hash'    => Hash::make($otp),
                'attempts'     => 0,
                'expires_at'   => $expiresAt,
                'verified_at'  => null,
                'last_sent_at' => now(),
            ]
        );

        try {
            Mail::raw(
                "DriveGuard LTO Admin Portal\n\n" .
                "Your 6-digit password reset OTP code is: {$otp}\n" .
                "This code will expire in " . self::OTP_TTL_MINUTES . " minutes.\n\n" .
                "If you did not request a password reset, please ignore this email.",
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('DriveGuard LTO - 6-Digit Password Reset OTP');
                }
            );
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'email' => 'Failed to send OTP email: ' . $e->getMessage(),
            ]);
        }

        $request->session()->put('password_otp_email', $email);
        $request->session()->put('password_otp_sent', true);
        $request->session()->forget('password_otp_verified_email');

        return back()->withInput()->with('status', 'A 6-digit OTP verification code has been sent to your registered email (valid for 5 minutes).');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', $request->session()->get('password_otp_email', '')))),
            'otp'   => preg_replace('/\D/', '', (string) $request->input('otp', '')),
        ]);

        $request->validate([
            'email' => ['required', 'string', 'email'],
            'otp'   => ['required', 'string', 'size:6'],
        ], [
            'otp.size' => 'Please enter the exact 6-digit OTP code.',
        ]);

        $record = PasswordResetOtp::where('email', $request->email)->first();

        if (! $record) {
            return back()->withInput()->withErrors([
                'otp' => 'No active OTP request found. Please request a new 6-digit code.',
            ]);
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            return back()->withInput()->withErrors([
                'otp' => 'Too many invalid OTP attempts. Please request a new 6-digit code.',
            ]);
        }

        if (now()->greaterThan($record->expires_at)) {
            return back()->withInput()->withErrors([
                'otp' => 'This OTP code has expired. Please request a new 6-digit code.',
            ]);
        }

        if (! Hash::check($request->otp, $record->code_hash)) {
            $record->increment('attempts');
            $remaining = max(0, self::MAX_ATTEMPTS - $record->attempts);

            return back()->withInput()->withErrors([
                'otp' => "Invalid OTP code. {$remaining} attempt(s) remaining.",
            ]);
        }

        $record->update([
            'verified_at' => now(),
        ]);

        $request->session()->put('password_otp_verified_email', $request->email);

        return redirect()->route('password.otp.reset.form')
            ->with('status', 'OTP verified! You can now create your new password.');
    }

    public function showResetForm(Request $request): View|RedirectResponse
    {
        $verifiedEmail = $request->session()->get('password_otp_verified_email');

        if (! $verifiedEmail) {
            return redirect()->route('password.otp.request')
                ->withErrors(['email' => 'Please verify your 6-digit email OTP first.']);
        }

        return view('auth.reset-password-otp', ['email' => $verifiedEmail]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $verifiedEmail = $request->session()->get('password_otp_verified_email');

        if (! $verifiedEmail) {
            return redirect()->route('password.otp.request')
                ->withErrors(['email' => 'OTP verification session expired. Please request a new code.']);
        }

        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $record = PasswordResetOtp::where('email', $verifiedEmail)
            ->whereNotNull('verified_at')
            ->first();

        if (! $record || now()->greaterThan($record->expires_at)) {
            $request->session()->forget('password_otp_verified_email');
            return redirect()->route('password.otp.request')
                ->withErrors(['email' => 'Verification expired. Please request a new 6-digit OTP.']);
        }

        $user = User::where('email', $verifiedEmail)->first();
        if (! $user) {
            return redirect()->route('password.otp.request')
                ->withErrors(['email' => 'Account not found.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $record->delete();
        $request->session()->forget([
            'password_otp_email',
            'password_otp_sent',
            'password_otp_verified_email',
        ]);

        return redirect()->route('login')
            ->with('status', 'Your password has been reset successfully. You can now sign in.');
    }
}