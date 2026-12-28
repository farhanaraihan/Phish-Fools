<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */

        Schema::create('users', function (Blueprint $table) {

            $table->id();

            /*
            |----------------------------------------------------------------------
            | Basic account information
            |----------------------------------------------------------------------
            */

            $table->string('name');

            $table->string('email')
                ->unique();

            $table->timestamp('email_verified_at')
                ->nullable();

            $table->string('password');

            /*
            |----------------------------------------------------------------------
            | Phone authentication
            |----------------------------------------------------------------------
            */

            $table->string('phone_number')
                ->nullable()
                ->unique();

            $table->timestamp('phone_verified_at')
                ->nullable();

            /*
            |----------------------------------------------------------------------
            | Two-factor authentication
            |----------------------------------------------------------------------
            */

            $table->boolean('two_factor_enabled')
                ->default(false);

            $table->string('two_factor_method')
                ->default('email');

            $table->timestamp('two_factor_verified_at')
                ->nullable();

            /*
            |----------------------------------------------------------------------
            | Login security / account lock
            |----------------------------------------------------------------------
            */

            $table->unsignedInteger('failed_login_attempts')
                ->default(0);

            $table->timestamp('locked_until')
                ->nullable();

            $table->timestamp('last_login_at')
                ->nullable();

            /*
            |----------------------------------------------------------------------
            | Remember me
            |----------------------------------------------------------------------
            */

            $table->rememberToken();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Password reset tokens
        |--------------------------------------------------------------------------
        |
        | We will use this table later for password recovery.
        |
        */

        Schema::create('password_reset_tokens', function (Blueprint $table) {

            $table->string('email')
                ->primary();

            $table->string('token');

            $table->timestamp('created_at')
                ->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | Sessions
        |--------------------------------------------------------------------------
        */

        Schema::create('sessions', function (Blueprint $table) {

            $table->string('id')
                ->primary();

            $table->foreignId('user_id')
                ->nullable()
                ->index();

            $table->string('ip_address', 45)
                ->nullable();

            $table->text('user_agent')
                ->nullable();

            $table->longText('payload');

            $table->integer('last_activity')
                ->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        |----------------------------------------------------------------------
        | Drop dependent tables first
        |----------------------------------------------------------------------
        */

        Schema::dropIfExists('sessions');

        Schema::dropIfExists('password_reset_tokens');

        Schema::dropIfExists('users');
    }
};