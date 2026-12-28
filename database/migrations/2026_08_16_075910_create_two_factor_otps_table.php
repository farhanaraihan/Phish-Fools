<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('two_factor_otps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('channel'); // email or sms

            $table->string('code_hash');

            $table->timestamp('expires_at');

            $table->timestamp('verified_at')->nullable();

            $table->unsignedTinyInteger('attempts')->default(0);

            $table->string('purpose')->default('login');
            // login, phone_verification, password_recovery

            $table->string('ip_address')->nullable();

            $table->timestamps();

            $table->index([
                'user_id',
                'channel',
                'purpose',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('two_factor_otps');
    }
};