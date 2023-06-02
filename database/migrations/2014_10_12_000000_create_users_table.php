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
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            $table->string('name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->unique();

            $table->integer('reset_attempts')->nullable();
            $table->integer('login_attempts')->nullable();
            $table->integer('password_expiry_days')->default(99);

            $table->boolean('otp_login_sms')->default(true);
            $table->boolean('otp_login_email')->default(true);

            $table->string('otp')->nullable();
            $table->string('two_factor')->nullable();
            $table->boolean('status')->default(true);

            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('password_reset')->nullable();
            $table->string('password_reset_token')->nullable();

            $table->timestamp('password_reset_token_expiry')->nullable();
            $table->timestamp('otp_expiry')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->timestamp('password_last_changed')->nullable();

            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
