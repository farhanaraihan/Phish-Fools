<?php

namespace App\Http\Controllers;

use App\Models\SecurityEvent;
use App\Models\User;
use App\Services\TwoFactorOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class TwoFactorSetupController extends Controller
{
    /**
     * Show the 2FA setup page.
     */
    public function index()
    {
        $user = Auth::user();
        
        return view('auth.two-factor-setup', [
            'user' => $user,
            'two_factor_enabled' => $user->two_factor_enabled,
            'two_factor_method' => $user->two_factor_method ?? 'email',
        ]);
    }

    /**
     * Enable 2FA for the user.
     */
    public function enable(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'method' => ['required', 'in:email,sms'],
        ]);

        // If SMS is selected but no phone number, show error
        if ($request->method === 'sms' && !$user->phone_number) {
            return back()->withErrors([
                'method' => 'Please add a phone number to your profile before enabling SMS 2FA.'
            ]);
        }

        // Enable 2FA
        $user->update([
            'two_factor_enabled' => true,
            'two_factor_method' => $request->method,
        ]);

        // Send test OTP
        $otpService = app(TwoFactorOtpService::class);
        $otpService->send($user, $request->method, 'login');

        // Log the event
        SecurityEvent::create([
            'user_id' => $user->id,
            'type' => 'two_factor_enabled',
            'severity' => 'high',
            'ip_address' => $request->ip(),
            'description' => 'User enabled two-factor authentication.',
            'metadata' => [
                'method' => $request->method,
            ],
        ]);

        return back()->with('status', 'Two-factor authentication has been enabled! A test code has been sent to your ' . $request->method . '.');
    }

    /**
     * Disable 2FA for the user.
     */
    public function disable(Request $request)
    {
        $user = Auth::user();

        // Verify password before disabling 2FA
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (!Auth::validate([
            'email' => $user->email,
            'password' => $request->password,
        ])) {
            return back()->withErrors([
                'password' => 'Incorrect password. Please try again.'
            ]);
        }

        $user->update([
            'two_factor_enabled' => false,
            'two_factor_method' => null,
            'two_factor_verified_at' => null,
        ]);

        // Log the event
        SecurityEvent::create([
            'user_id' => $user->id,
            'type' => 'two_factor_disabled',
            'severity' => 'high',
            'ip_address' => $request->ip(),
            'description' => 'User disabled two-factor authentication.',
        ]);

        return back()->with('status', 'Two-factor authentication has been disabled.');
    }

    /**
     * Send a test OTP.
     */
    public function sendTest(Request $request)
    {
        $user = Auth::user();

        if (!$user->two_factor_enabled) {
            return back()->withErrors([
                'error' => 'Two-factor authentication is not enabled.'
            ]);
        }

        $method = $user->two_factor_method ?? 'email';

        // Send test OTP
        $otpService = app(TwoFactorOtpService::class);
        $otpService->send($user, $method, 'login');

        return back()->with('status', 'A test verification code has been sent to your ' . $method . '.');
    }
}