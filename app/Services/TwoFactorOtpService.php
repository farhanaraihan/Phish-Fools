<?php

namespace App\Services;

use App\Models\TwoFactorOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class TwoFactorOtpService
{
    /*
    |--------------------------------------------------------------------------
    | OTP Configuration
    |--------------------------------------------------------------------------
    */

    private const OTP_LENGTH = 6;

    private const OTP_EXPIRATION_MINUTES = 5;

    private const MAX_ATTEMPTS = 5;

    private const RESEND_COOLDOWN_SECONDS = 60;

    /**
     * Generate and send a new OTP.
     *
     * Supported channels:
     *
     * - email
     * - sms
     *
     * Supported purposes:
     *
     * - login
     * - phone_verification
     * - password_recovery
     *
     * @throws ValidationException
     */
    public function send(
        User $user,
        string $channel = 'email',
        string $purpose = 'login'
    ): void {

        /*
        |--------------------------------------------------------------------------
        | Validate channel
        |--------------------------------------------------------------------------
        */

        if (!in_array($channel, ['email', 'sms'], true)) {
            throw ValidationException::withMessages([
                'code' => 'Invalid verification channel.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate purpose
        |--------------------------------------------------------------------------
        */

        if (!in_array(
            $purpose,
            [
                'login',
                'phone_verification',
                'password_recovery',
            ],
            true
        )) {
            throw ValidationException::withMessages([
                'code' => 'Invalid verification purpose.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Email availability
        |--------------------------------------------------------------------------
        */

        if (
            $channel === 'email' &&
            !$user->email
        ) {
            throw ValidationException::withMessages([
                'code' =>
                    'No email address is available for verification.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | SMS availability
        |--------------------------------------------------------------------------
        */

        if (
            $channel === 'sms' &&
            !$user->phone_number
        ) {
            throw ValidationException::withMessages([
                'code' =>
                    'No phone number is available for SMS verification.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Resend cooldown
        |--------------------------------------------------------------------------
        |
        | Prevent repeatedly requesting OTPs.
        |
        */

        $recentOtp = TwoFactorOtp::where(
            'user_id',
            $user->id
        )
            ->where(
                'channel',
                $channel
            )
            ->where(
                'purpose',
                $purpose
            )
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (
            $recentOtp &&
            $recentOtp->created_at &&
            $recentOtp->created_at->gt(
                now()->subSeconds(
                    self::RESEND_COOLDOWN_SECONDS
                )
            )
        ) {

            $remaining = max(
                1,
                self::RESEND_COOLDOWN_SECONDS -
                now()->diffInSeconds(
                    $recentOtp->created_at
                )
            );

            throw ValidationException::withMessages([
                'code' =>
                    "Please wait {$remaining} seconds before requesting another verification code.",
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Remove previous unused OTPs
        |--------------------------------------------------------------------------
        */

        TwoFactorOtp::where(
            'user_id',
            $user->id
        )
            ->where(
                'channel',
                $channel
            )
            ->where(
                'purpose',
                $purpose
            )
            ->whereNull('verified_at')
            ->delete();

        /*
        |--------------------------------------------------------------------------
        | Generate secure 6-digit OTP
        |--------------------------------------------------------------------------
        */

        $code = (string) random_int(
            100000,
            999999
        );

        /*
        |--------------------------------------------------------------------------
        | Store hashed OTP
        |--------------------------------------------------------------------------
        |
        | Never store the actual OTP in the database.
        |
        */

        TwoFactorOtp::create([
            'user_id' =>
                $user->id,

            'channel' =>
                $channel,

            'code_hash' =>
                Hash::make($code),

            'expires_at' =>
                now()->addMinutes(
                    self::OTP_EXPIRATION_MINUTES
                ),

            'attempts' =>
                0,

            'purpose' =>
                $purpose,

            'ip_address' =>
                request()->ip(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Deliver OTP
        |--------------------------------------------------------------------------
        */

        if ($channel === 'email') {

            $this->sendEmail(
                $user,
                $code,
                $purpose
            );

            return;
        }

        if ($channel === 'sms') {

            $this->sendSms(
                $user,
                $code,
                $purpose
            );

            return;
        }
    }

    /**
     * Verify an OTP.
     */
    public function verify(
        User $user,
        string $code,
        string $channel = 'email',
        string $purpose = 'login'
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | Basic validation
        |--------------------------------------------------------------------------
        */

        if (
            !preg_match(
                '/^[0-9]{6}$/',
                $code
            )
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Find latest active OTP
        |--------------------------------------------------------------------------
        */

        $otp = TwoFactorOtp::where(
            'user_id',
            $user->id
        )
            ->where(
                'channel',
                $channel
            )
            ->where(
                'purpose',
                $purpose
            )
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$otp) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Check expiration
        |--------------------------------------------------------------------------
        */

        if ($otp->isExpired()) {

            $otp->delete();

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Check maximum attempts
        |--------------------------------------------------------------------------
        */

        if (
            $otp->attempts >= self::MAX_ATTEMPTS
        ) {

            $otp->delete();

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Check OTP
        |--------------------------------------------------------------------------
        */

        if (
            !Hash::check(
                $code,
                $otp->code_hash
            )
        ) {

            $otp->increment('attempts');

            /*
            |--------------------------------------------------------------------------
            | Delete after final failed attempt
            |--------------------------------------------------------------------------
            */

            if (
                $otp->fresh()->attempts >=
                self::MAX_ATTEMPTS
            ) {
                $otp->delete();
            }

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | OTP verified
        |--------------------------------------------------------------------------
        */

        $otp->update([
            'verified_at' =>
                now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | OTP cannot be reused
        |--------------------------------------------------------------------------
        |
        | verified_at prevents it from being selected again.
        |
        */

        return true;
    }

    /**
     * Send OTP through email.
     */
    private function sendEmail(
        User $user,
        string $code,
        string $purpose
    ): void {

        $subject = match ($purpose) {

            'login' =>
                'Your Phish Fools Security Code',

            'phone_verification' =>
                'Verify Your Phish Fools Account',

            'password_recovery' =>
                'Your Phish Fools Recovery Code',

            default =>
                'Your Phish Fools Verification Code',
        };

        $message = match ($purpose) {

            'login' =>
                "Your Phish Fools login verification code is: {$code}\n\n"
                . "This code will expire in "
                . self::OTP_EXPIRATION_MINUTES
                . " minutes.\n\n"
                . "If you did not attempt to log in, please secure your account immediately.",

            'phone_verification' =>
                "Your Phish Fools phone verification code is: {$code}\n\n"
                . "This code will expire in "
                . self::OTP_EXPIRATION_MINUTES
                . " minutes.",

            'password_recovery' =>
                "Your Phish Fools password recovery code is: {$code}\n\n"
                . "This code will expire in "
                . self::OTP_EXPIRATION_MINUTES
                . " minutes.\n\n"
                . "If you did not request a password reset, you can safely ignore this email.",

            default =>
                "Your Phish Fools verification code is: {$code}\n\n"
                . "This code will expire in "
                . self::OTP_EXPIRATION_MINUTES
                . " minutes.",
        };

        Mail::raw(
            $message,
            function ($mail) use (
                $user,
                $subject
            ) {

                $mail
                    ->to($user->email)
                    ->subject($subject);
            }
        );
    }

    /**
     * Send OTP through SMS.
     *
     * SMS provider will be connected here.
     */
    private function sendSms(
        User $user,
        string $code,
        string $purpose
    ): void {

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        |--------------------------------------------------------------------------
        |
        | Do NOT pretend that SMS is working until an SMS provider
        | is actually configured.
        |
        | We will connect the SMS provider in the next step.
        |
        |--------------------------------------------------------------------------
        */

        if (!$user->phone_number) {
            throw ValidationException::withMessages([
                'code' =>
                    'No verified phone number is available for SMS verification.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Temporary development behavior
        |--------------------------------------------------------------------------
        |
        | Remove this once the SMS provider is connected.
        |
        */

        logger()->info(
            '2FA SMS OTP generated.',
            [
                'user_id' =>
                    $user->id,

                'phone' =>
                    $user->phone_number,

                'purpose' =>
                    $purpose,

                'code' =>
                    $code,
            ]
        );
    }
}