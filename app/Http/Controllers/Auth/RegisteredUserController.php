<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name'        => trim((string) $request->input('name', '')),
            'email'       => strtolower(trim((string) $request->input('email', ''))),
            'invite_code' => trim((string) $request->input('invite_code', '')),
        ]);

        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'invite_code' => ['required', 'string'],
            'password'    => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $expectedCode = (string) config('services.driveguard.admin_registration_code');

        if ($expectedCode === '' || ! hash_equals($expectedCode, $request->invite_code)) {
            throw ValidationException::withMessages([
                'invite_code' => 'Invalid LTO Authorization Code. Contact the system administrator to request access.',
            ]);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            Log::error('Registration verification email failed: ' . $e->getMessage());

            return redirect()->route('verification.notice')
                ->withErrors([
                    'email' => 'Account created, but verification email could not be sent to this address yet: ' . $e->getMessage(),
                ]);
        }

        return redirect()->route('verification.notice');
    }
}