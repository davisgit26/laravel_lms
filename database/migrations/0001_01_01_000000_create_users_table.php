<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Core identity
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // Role: 0 = Admin, 1 = Lecturer, 2 = Student
            $table->tinyInteger('role')->default(2);

            // Contact
            $table->string('phone', 20)->nullable();
            $table->string('profile_photo')->nullable();

            // Account status — admin can deactivate any user
            $table->boolean('is_active')->default(true);

            // Standard Laravel auth fields
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();

            $table->timestamps();   // created_at, updated_at
            $table->softDeletes();  // deleted_at — safe deletion, record kept
        });

        // Password reset tokens (required by Laravel Breeze)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Session management (required for database sessions)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
