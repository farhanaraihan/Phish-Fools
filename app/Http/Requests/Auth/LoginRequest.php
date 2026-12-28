<?php

namespace App\Http\Requests\Auth;

use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\TwoFactorOtpService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Authenticate the user.
     *
     * If 2FA is required, the user is NOT authenticated yet.
     * Instead, the necessary login information is stored in the session.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $user = User::where(
            'email',
            $this->string('email')
        )->first();

        

        if ($user && $user->locked_until) {

            if (now()->lessThan($user->locked_until)) {

                $remaining = max(
                    1,
                    now()->diffInSeconds($user->locked_until)
                );

                throw ValidationException::withMessages([
                    'email' =>
                        "SECURITY LOCK: Your account is temporarily locked. Please try again in {$remaining} seconds.",
                ]);
            }

            $user->update([
                'locked_until' => null,
                'failed_login_attempts' => 0,
            ]);
        }

        

        if (
            !$user ||
            !Hash::check(
                $this->string('password'),
                $user->password
            )
        ) {

            if ($user) {

                $user->increment('failed_login_attempts');
                $user->refresh();

                $severity =
                    $user->failed_login_attempts >= 3
                        ? 'high'
                        : 'medium';

                SecurityEvent::create([
                    'user_id' => $user->id,
                    'type' => 'failed_login',
                    'severity' => $severity,
                    'ip_address' => $this->ip(),
                    'description' => 'Failed authentication attempt.',
                    'metadata' => [
                        'attempts' =>
                            $user->failed_login_attempts,

                        'user_agent' =>
                            $this->userAgent(),
                    ],
                ]);

                /*
                |--------------------------------------------------------------------------
                | Lock after 3 failures
                |--------------------------------------------------------------------------
                */

                if ($user->failed_login_attempts >= 3) {

                    $lockedUntil = now()->addMinutes(5);

                    $user->update([
                        'locked_until' => $lockedUntil,
                    ]);

                    SecurityEvent::create([
                        'user_id' => $user->id,
                        'type' => 'account_locked',
                        'severity' => 'high',
                        'ip_address' => $this->ip(),
                        'description' =>
                            'Account temporarily locked after multiple failed login attempts.',
                        'metadata' => [
                            'lock_duration_minutes' => 5,
                            'locked_until' =>
                                $lockedUntil->toDateTimeString(),
                        ],
                    ]);
                }
            }

            RateLimiter::hit(
                $this->throttleKey(),
                300
            );

            $attempts =
                $user?->failed_login_attempts ?? 0;

            if ($attempts >= 3) {

                $message =
                    'SECURITY LOCK: Too many failed authentication attempts. Your account has been temporarily locked for 5 minutes.';

            } elseif ($attempts === 2) {

                $message =
                    'SECURITY WARNING: 2 failed attempts detected. One more failed attempt will temporarily lock your account.';

            } elseif ($attempts === 1) {

                $message =
                    'AUTHENTICATION FAILED: This is your first failed login attempt.';

            } else {

                $message =
                    'AUTHENTICATION FAILED: Invalid email or password.';
            }

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        RateLimiter::clear(
            $this->throttleKey()
        );

        /*
        |--------------------------------------------------------------------------
        | Device detection
        |--------------------------------------------------------------------------
        */

        $deviceToken = $this->getDeviceToken();

        $deviceHash = hash(
            'sha256',
            $deviceToken
        );

        $existingDevice = UserDevice::where(
            'user_id',
            $user->id
        )
            ->where(
                'device_token_hash',
                $deviceHash
            )
            ->first();

        $isNewDevice =
            $existingDevice === null;

        $userAgent =
            $this->userAgent() ?? '';

        $browser =
            $this->detectBrowser($userAgent);

        $platform =
            $this->detectPlatform($userAgent);

        $deviceName =
            $browser . ' on ' . $platform;

        /*
        |--------------------------------------------------------------------------
        | Determine whether 2FA is required
        |--------------------------------------------------------------------------
        | 
        | IMPORTANT FIX: Only require 2FA if:
        | 1. User has 2FA enabled AND
        | 2. It's a new device (never seen before)
        | 
        | Once a device is trusted, 2FA will NOT be required again.
        */

        // Check if device is trusted
        $isTrustedDevice = $existingDevice && $existingDevice->is_trusted;

        // Determine if 2FA is required
        if ($user->two_factor_enabled && $isNewDevice) {
            // New device with 2FA enabled → Require 2FA
            $requiresTwoFactor = true;
        } elseif ($user->two_factor_enabled && !$isTrustedDevice) {
            // Existing device but not trusted → Require 2FA (shouldn't happen normally)
            $requiresTwoFactor = true;
        } else {
            // Trusted device or 2FA disabled → No 2FA required
            $requiresTwoFactor = false;
        }

        /*
        |--------------------------------------------------------------------------
        | 2FA REQUIRED
        |--------------------------------------------------------------------------
        */

        if ($requiresTwoFactor) {

            /*
            |--------------------------------------------------------------------------
            | Determine channel
            |--------------------------------------------------------------------------
            */

            $channel =
                $user->two_factor_method;

            if (
                !in_array(
                    $channel,
                    ['email', 'sms'],
                    true
                )
            ) {
                $channel = 'email';
            }

            /*
            |--------------------------------------------------------------------------
            | SMS is not actually configured yet.
            |
            | Therefore use email until an SMS provider is connected.
            |--------------------------------------------------------------------------
            */

            if ($channel === 'sms') {
                $channel = 'email';
            }

            if (!$user->email) {
                throw ValidationException::withMessages([
                    'email' =>
                        'No email address is available for two-factor authentication.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Send OTP
            |--------------------------------------------------------------------------
            */

            app(TwoFactorOtpService::class)->send(
                $user,
                $channel,
                'login'
            );

            /*
            |--------------------------------------------------------------------------
            | Store pending login information
            |--------------------------------------------------------------------------
            */

            $this->session()->put([
                'two_factor_pending' => true,

                'two_factor_user_id' =>
                    $user->id,

                'two_factor_channel' =>
                    $channel,

                'two_factor_new_device' =>
                    $isNewDevice,

                'two_factor_device_token' =>
                    $deviceToken,

                'two_factor_remember' =>
                    $this->boolean('remember'),

                'two_factor_device_name' =>
                    $deviceName,

                'two_factor_browser' =>
                    $browser,

                'two_factor_platform' =>
                    $platform,

                'two_factor_ip' =>
                    $this->ip(),

                'two_factor_user_agent' =>
                    $userAgent,
            ]);

            SecurityEvent::create([
                'user_id' =>
                    $user->id,

                'type' =>
                    'two_factor_challenge',

                'severity' =>
                    $isNewDevice
                        ? 'medium'
                        : 'low',

                'ip_address' =>
                    $this->ip(),

                'description' =>
                    $isNewDevice
                        ? 'Two-factor authentication required for new device login.'
                        : 'Two-factor authentication challenge initiated.',

                'metadata' => [
                    'channel' =>
                        $channel,

                    'new_device' =>
                        $isNewDevice,

                    'device_name' =>
                        $deviceName,

                    'browser' =>
                        $browser,

                    'platform' =>
                        $platform,

                    'user_agent' =>
                        $userAgent,
                ],
            ]);

            /*
            |--------------------------------------------------------------------------
            | IMPORTANT
            |--------------------------------------------------------------------------
            |
            | Do NOT authenticate the user yet.
            |
            */

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | No 2FA required
        |--------------------------------------------------------------------------
        */

        $this->completeLogin(
            $user,
            $existingDevice,
            $isNewDevice,
            $deviceToken,
            $deviceName,
            $browser,
            $platform,
            $userAgent
        );
    }

    /**
     * Complete a normal login.
     */
    public function completeLogin(
        User $user,
        ?UserDevice $existingDevice,
        bool $isNewDevice,
        string $deviceToken,
        string $deviceName,
        string $browser,
        string $platform,
        string $userAgent,
        ?bool $remember = null
    ): void {

        Auth::login(
            $user,
            $remember ?? $this->boolean('remember')
        );

        $this->session()->regenerate();

        if ($existingDevice) {

            // Update existing device
            $existingDevice->update([
                'last_seen_at' => now(),
                // If device exists but wasn't trusted, trust it now
                'is_trusted' => true,
                'trusted_at' => $existingDevice->trusted_at ?? now(),
            ]);

        } else {

            // Create new device and mark as trusted immediately
            $isFirstDevice =
                $user->devices()->count() === 0;

            UserDevice::create([
                'user_id' =>
                    $user->id,

                'device_token_hash' =>
                    hash(
                        'sha256',
                        $deviceToken
                    ),

                'device_name' =>
                    $deviceName,

                'browser' =>
                    $browser,

                'platform' =>
                    $platform,

                'first_seen_at' =>
                    now(),

                'last_seen_at' =>
                    now(),

                // ALWAYS trust the device after successful login
                'trusted_at' =>
                    now(),

                'is_trusted' =>
                    true,
            ]);

            SecurityEvent::create([
                'user_id' =>
                    $user->id,

                'type' =>
                    'new_device_login',

                'severity' =>
                    'medium',

                'ip_address' =>
                    $this->ip(),

                'description' =>
                    'New device registered and trusted.',

                'metadata' => [
                    'device_name' =>
                        $deviceName,

                    'browser' =>
                        $browser,

                    'platform' =>
                        $platform,

                    'user_agent' =>
                        $userAgent,
                ],
            ]);
        }

        $user->update([
            'failed_login_attempts' =>
                0,

            'locked_until' =>
                null,

            'last_login_at' =>
                now(),
        ]);

        SecurityEvent::create([
            'user_id' =>
                $user->id,

            'type' =>
                'successful_login',

            'severity' =>
                $isNewDevice
                    ? 'medium'
                    : 'low',

            'ip_address' =>
                $this->ip(),

            'description' =>
                $isNewDevice
                    ? 'Successful login from a new device.'
                    : 'Successful user authentication.',

            'metadata' => [
                'user_agent' =>
                    $userAgent,

                'new_device' =>
                    $isNewDevice,

                'device_name' =>
                    $deviceName,

                'two_factor_verified' =>
                    false,
            ],
        ]);

        $this->queueDeviceCookie(
            $deviceToken
        );
    }

    /**
     * Get or create device token.
     */
    private function getDeviceToken(): string
    {
        $existingToken =
            $this->cookie(
                'phish_fools_device'
            );

        if (
            $existingToken &&
            is_string($existingToken) &&
            strlen($existingToken) >= 32
        ) {
            return $existingToken;
        }

        return Str::random(64);
    }

    /**
     * Queue device cookie.
     */
    public function queueDeviceCookie(
        string $deviceToken
    ): void {

        cookie()->queue(
            cookie(
                'phish_fools_device',
                $deviceToken,
                60 * 24 * 180, // 180 days
                '/',
                null,
                app()->environment('production'),
                true,
                false,
                'lax'
            )
        );
    }

    private function detectBrowser(
        string $userAgent
    ): string {

        if (
            Str::contains(
                $userAgent,
                ['Edg/', 'Edge/']
            )
        ) {
            return 'Microsoft Edge';
        }

        if (
            Str::contains(
                $userAgent,
                'Chrome/'
            )
        ) {
            return 'Google Chrome';
        }

        if (
            Str::contains(
                $userAgent,
                'Firefox/'
            )
        ) {
            return 'Mozilla Firefox';
        }

        if (
            Str::contains(
                $userAgent,
                'Safari/'
            ) &&
            !Str::contains(
                $userAgent,
                'Chrome/'
            )
        ) {
            return 'Safari';
        }

        return 'Unknown Browser';
    }

    private function detectPlatform(
        string $userAgent
    ): string {

        if (
            Str::contains(
                $userAgent,
                'Windows'
            )
        ) {
            return 'Windows';
        }

        if (
            Str::contains(
                $userAgent,
                'Android'
            )
        ) {
            return 'Android';
        }

        if (
            Str::contains(
                $userAgent,
                ['iPhone', 'iPad']
            )
        ) {
            return 'iOS';
        }

        if (
            Str::contains(
                $userAgent,
                'Mac OS'
            )
        ) {
            return 'macOS';
        }

        if (
            Str::contains(
                $userAgent,
                'Linux'
            )
        ) {
            return 'Linux';
        }

        return 'Unknown Platform';
    }

    public function ensureIsNotRateLimited(): void
    {
        if (
            !RateLimiter::tooManyAttempts(
                $this->throttleKey(),
                5
            )
        ) {
            return;
        }

        event(new Lockout($this));

        $seconds =
            RateLimiter::availableIn(
                $this->throttleKey()
            );

        throw ValidationException::withMessages([
            'email' => trans(
                'auth.throttle',
                [
                    'seconds' =>
                        $seconds,

                    'minutes' =>
                        ceil($seconds / 60),
                ]
            ),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower(
                $this->string('email')
            )
            . '|'
            . $this->ip()
        );
    }
}