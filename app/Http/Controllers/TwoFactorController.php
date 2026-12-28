<?php

namespace App\Http\Controllers;

use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\TwoFactorOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class TwoFactorController extends Controller
{
    /**
     * Display the 2FA verification page.
     */
    public function show(Request $request)
    {
        // Check if 2FA is pending in session (NOT Auth::check())
        if (!$request->session()->has('two_factor_pending')) {
            return redirect()->route('login');
        }

        $userId = $request->session()->get('two_factor_user_id');
        
        if (!$userId) {
            $this->clearPendingSession($request);
            return redirect()->route('login')->withErrors([
                'email' => 'Session expired. Please login again.'
            ]);
        }

        $user = User::find($userId);
        
        if (!$user) {
            $this->clearPendingSession($request);
            return redirect()->route('login')->withErrors([
                'email' => 'Account not found. Please login again.'
            ]);
        }

        $channel = $request->session()->get('two_factor_channel', 'email');
        $isNewDevice = $request->session()->get('two_factor_new_device', false);
        $deviceName = $request->session()->get('two_factor_device_name', 'Unknown Device');

        return view('auth.two-factor', [
            'channel' => $channel,
            'email' => $user->email,
            'isNewDevice' => $isNewDevice,
            'deviceName' => $deviceName,
        ]);
    }

    /**
     * Send / resend OTP.
     */
    public function send(
        Request $request,
        TwoFactorOtpService $otpService
    ) {
        $user = $this->getPendingUser($request);

        $channel = $request->session()->get(
            'two_factor_channel',
            'email'
        );

        // Do not allow the browser to change the authentication channel
        if (!in_array($channel, ['email', 'sms'], true)) {
            $channel = 'email';
        }

        // SMS is not configured yet
        if ($channel === 'sms') {
            $channel = 'email';
            $request->session()->put('two_factor_channel', 'email');
        }

        $otpService->send(
            $user,
            $channel,
            'login'
        );

        return back()->with(
            'status',
            'A verification code has been sent to your email address.'
        );
    }

    /**
     * Verify OTP and complete login.
     */
    public function verify(
        Request $request,
        TwoFactorOtpService $otpService
    ) {
        $request->validate([
            'code' => [
                'required',
                'digits:6',
            ],
        ]);

        $user = $this->getPendingUser($request);

        $channel = $request->session()->get(
            'two_factor_channel',
            'email'
        );

        $verified = $otpService->verify(
            $user,
            $request->string('code'),
            $channel,
            'login'
        );

        if (!$verified) {
            throw ValidationException::withMessages([
                'code' => 'Invalid or expired verification code.',
            ]);
        }

        // Retrieve pending login information
        $deviceToken = $request->session()->get('two_factor_device_token');
        $deviceName = $request->session()->get('two_factor_device_name', 'Unknown Device');
        $browser = $request->session()->get('two_factor_browser', 'Unknown Browser');
        $platform = $request->session()->get('two_factor_platform', 'Unknown Platform');
        $userAgent = $request->session()->get('two_factor_user_agent', $request->userAgent() ?? '');
        $isNewDevice = (bool) $request->session()->get('two_factor_new_device', false);
        $remember = (bool) $request->session()->get('two_factor_remember', false);

        // Safety check
        if (!is_string($deviceToken) || strlen($deviceToken) < 32) {
            $deviceToken = bin2hex(random_bytes(32));
        }

        // IMPORTANT: Authenticate user NOW (after 2FA verification)
        Auth::login($user, $remember);
        $request->session()->regenerate();

        // Find device
        $deviceHash = hash('sha256', $deviceToken);
        $existingDevice = UserDevice::where('user_id', $user->id)
            ->where('device_token_hash', $deviceHash)
            ->first();

        // Register / update device
        if ($existingDevice) {
            $existingDevice->update([
                'last_seen_at' => now(),
            ]);
        } else {
            $isFirstDevice = $user->devices()->count() === 0;

            UserDevice::create([
                'user_id' => $user->id,
                'device_token_hash' => $deviceHash,
                'device_name' => $deviceName,
                'browser' => $browser,
                'platform' => $platform,
                'first_seen_at' => now(),
                'last_seen_at' => now(),
                'trusted_at' => $isFirstDevice ? now() : null,
                'is_trusted' => $isFirstDevice,
            ]);

            SecurityEvent::create([
                'user_id' => $user->id,
                'type' => 'new_device_login',
                'severity' => 'medium',
                'ip_address' => $request->ip(),
                'description' => 'Login detected from a previously unseen device.',
                'metadata' => [
                    'device_name' => $deviceName,
                    'browser' => $browser,
                    'platform' => $platform,
                    'user_agent' => $userAgent,
                ],
            ]);

            // Send new device notification email
            $this->sendNewDeviceNotification($user, $deviceName, $browser, $platform, $request->ip());
        }

        // Update user
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
            'last_login_at' => now(),
            'two_factor_verified_at' => now(),
        ]);

        // Security event
        SecurityEvent::create([
            'user_id' => $user->id,
            'type' => 'successful_login',
            'severity' => $isNewDevice ? 'medium' : 'low',
            'ip_address' => $request->ip(),
            'description' => $isNewDevice
                ? 'Successful login from a new device after two-factor verification.'
                : 'Successful login after two-factor verification.',
            'metadata' => [
                'user_agent' => $userAgent,
                'new_device' => $isNewDevice,
                'device_name' => $deviceName,
                'two_factor_verified' => true,
                'channel' => $channel,
            ],
        ]);

        // Store device cookie
        cookie()->queue(
            cookie(
                'phish_fools_device',
                $deviceToken,
                60 * 24 * 180,
                '/',
                null,
                app()->environment('production'),
                true,
                false,
                'lax'
            )
        );

        // Clear pending 2FA data
        $this->clearPendingSession($request);

        return redirect()->intended(
            route('dashboard', absolute: false)
        );
    }

    /**
     * Retrieve the user associated with the pending login.
     */
    private function getPendingUser(Request $request): User
    {
        if (!$request->session()->get('two_factor_pending')) {
            abort(403, 'No pending two-factor authentication request.');
        }

        $userId = $request->session()->get('two_factor_user_id');

        if (!$userId) {
            $this->clearPendingSession($request);
            abort(403, 'Invalid two-factor authentication session.');
        }

        $user = User::find($userId);

        if (!$user) {
            $this->clearPendingSession($request);
            abort(403, 'The account associated with this verification request no longer exists.');
        }

        return $user;
    }

    /**
     * Clear pending authentication session.
     */
    private function clearPendingSession(Request $request): void
    {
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
    }

    /**
     * Send new device notification email.
     */
    private function sendNewDeviceNotification($user, $deviceName, $browser, $platform, $ip)
    {
        // Log the notification
        SecurityEvent::create([
            'user_id' => $user->id,
            'type' => 'new_device_notification_sent',
            'severity' => 'medium',
            'ip_address' => $ip,
            'description' => 'New device login notification sent to user.',
            'metadata' => [
                'device_name' => $deviceName,
                'browser' => $browser,
                'platform' => $platform,
            ],
        ]);

        // TODO: Implement email notification
        // Mail::to($user->email)->send(new NewDeviceLoginNotification($user, $deviceName, $browser, $platform, $ip));
    }
}