<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\LoginActivity;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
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

        $request->session()->regenerate();

        LoginActivity::create([
            'user_id'    => Auth::id(),
            'email'      => $email,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'status'     => 'success',
        ]);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}