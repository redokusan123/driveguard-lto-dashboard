<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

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

        // If no user exists yet, this first account becomes approved automatically;
        // otherwise it stays pending until the first admin approves it.
        $isFirstUser = User::count() === 0;

        User::create([
            'name'            => $request->name,
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
            'approval_status' => $isFirstUser ? 'approved' : 'pending',
            'approved_at'     => $isFirstUser ? now() : null,
        ]);

        if ($isFirstUser) {
            return redirect()->route('login')
                ->with('status', 'Primary LTO admin account created. You may now sign in.');
        }

        return redirect()->route('approval.pending', ['email' => $request->email])
            ->with('status', 'Registration submitted! Your account is pending approval from the Primary LTO Administrator.');
    }
}