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
        Schema::create('user_devices', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Hashed device token
            |--------------------------------------------------------------------------
            |
            | We NEVER store the actual device token.
            |
            */

            $table->string('device_token_hash', 64)->unique();

            /*
            |--------------------------------------------------------------------------
            | Device information
            |--------------------------------------------------------------------------
            */

            $table->string('device_name')->nullable();

            $table->string('browser')->nullable();

            $table->string('platform')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Security information
            |--------------------------------------------------------------------------
            */

            $table->timestamp('first_seen_at')->nullable();

            $table->timestamp('last_seen_at')->nullable();

            $table->timestamp('trusted_at')->nullable();

            $table->boolean('is_trusted')->default(false);

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index([
                'user_id',
                'is_trusted'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_devices');
    }
};