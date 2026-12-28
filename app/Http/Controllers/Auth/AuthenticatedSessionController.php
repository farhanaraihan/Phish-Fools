<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $request->authenticate();

        // Check if 2FA is pending (set in LoginRequest)
        if ($request->session()->get('two_factor_pending')) {
            return redirect()->route('two-factor.show');
        }

        // Normal login (no 2FA required)
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->forget([
            'two_factor_pending',
            'two_factor_user_id',
            'two_factor_channel',
            'two_factor_new_device',
            'two_factor_device_token',
            'two_factor_remember',
            'two_factor_device_name',
            'two_factor_browser',
            'two_factor_platform',
            'two_factor_ip',
            'two_factor_user_agent',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}