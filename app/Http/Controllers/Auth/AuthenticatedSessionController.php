<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\LoginActivity;
use App\Models\TrustedDevice;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    private const TRUST_COOKIE_NAME = 'driveguard_trusted_device';
    private const TRUST_DAYS = 30;

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $email = strtolower(trim((string) $request->input('email')));
        $matchedUser = User::where('email', $email)->first();

        try {
            $request->authenticate();
        } catch (ValidationException $e) {
            LoginActivity::create([
                'user_id'    => $matchedUser?->id,
                'email'      => $email,
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'status'     => 'failed',
            ]);

            throw $e;
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isApproved()) {
            $pendingEmail = $user->email;
            $status = $user->approval_status ?? 'pending';

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $status === 'rejected'
                ? 'Your LTO admin account request was rejected by the Primary Administrator.'
                : 'Your account is still pending Primary Admin approval. Verification and portal access will be available once approved.';

            return redirect()->route('approval.pending', ['email' => $pendingEmail])
                ->with('error', $message);
        }

        $request->session()->regenerate();

        $userAgent = (string) $request->userAgent();
        $ipAddress = (string) $request->ip();
        $fingerprint = hash('sha256', $user->id . '|' . $userAgent);

        LoginActivity::create([
            'user_id'    => $user->id,
            'email'      => $user->email,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'status'     => 'success',
        ]);

        $rawCookieToken = (string) $request->cookie(self::TRUST_COOKIE_NAME, '');
        $cookieTokenHash = $rawCookieToken !== '' ? hash('sha256', $rawCookieToken) : '';

        $existingDevice = TrustedDevice::where('user_id', $user->id)
            ->where(function ($query) use ($cookieTokenHash, $fingerprint) {
                if ($cookieTokenHash !== '') {
                    $query->where('token_hash', $cookieTokenHash);
                } else {
                    $query->where('device_fingerprint', $fingerprint);
                }
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->first();

        $isNewDevice = ! $existingDevice;
        $newPlainToken = Str::random(64);

        TrustedDevice::updateOrCreate(
            [
                'user_id'            => $user->id,
                'device_fingerprint' => $fingerprint,
            ],
            [
                'token_hash'   => hash('sha256', $newPlainToken),
                'ip_address'   => $ipAddress,
                'user_agent'   => $userAgent,
                'last_used_at' => now(),
                'expires_at'   => now()->addDays(self::TRUST_DAYS),
            ]
        );

        Cookie::queue(
            self::TRUST_COOKIE_NAME,
            $newPlainToken,
            self::TRUST_DAYS * 1440,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'Lax'
        );

        if ($isNewDevice && ! empty($user->email)) {
            try {
                Mail::raw(
                    "DriveGuard LTO Admin Portal - New Device Sign-In Alert\n\n" .
                    "A sign-in was detected on a new or unrecognized device for your account ({$user->email}).\n\n" .
                    "Time: " . now()->format('M d, Y h:i:s A') . "\n" .
                    "IP Address: {$ipAddress}\n" .
                    "Device / Browser: {$userAgent}\n\n" .
                    "If this was you, this device is now trusted for " . self::TRUST_DAYS . " days. " .
                    "If this was not you, please change your password immediately and review Active Sessions in the dashboard.",
                    function ($message) use ($user) {
                        $message->to($user->email)
                            ->subject('DriveGuard LTO - New Device Login Alert');
                    }
                );
            } catch (\Throwable $mailError) {
                Log::warning('Failed to send new device login alert email: ' . $mailError->getMessage());
            }
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}