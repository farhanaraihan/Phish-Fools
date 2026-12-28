<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',

        'phone_number',
        'phone_verified_at',

        'two_factor_enabled',
        'two_factor_method',
        'two_factor_verified_at',

        'failed_login_attempts',
        'locked_until',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' =>
                'datetime',

            'phone_verified_at' =>
                'datetime',

            'two_factor_enabled' =>
                'boolean',

            'two_factor_verified_at' =>
                'datetime',

            'locked_until' =>
                'datetime',

            'last_login_at' =>
                'datetime',

            'password' =>
                'hashed',
        ];
    }

    public function securityEvents(): HasMany
    {
        return $this->hasMany(
            SecurityEvent::class
        );
    }

    public function devices(): HasMany
    {
        return $this->hasMany(
            UserDevice::class
        );
    }

    public function twoFactorOtps(): HasMany
    {
        return $this->hasMany(
            TwoFactorOtp::class
        );
    }
}