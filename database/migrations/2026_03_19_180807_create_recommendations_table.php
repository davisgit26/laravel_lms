<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Actionable recommendations sent to students
        // Can be auto-generated from predictions or manually created
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained('student_profiles')
                  ->onDelete('cascade');

            // Who created this recommendation (null = system)
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->string('recommendation_type', 30)->default('general');
            // Allowed: academic_support | counselling | peer_tutoring |
            //          study_group | office_hours | course_retake | general

            $table->string('title');
            $table->text('message');

            // Optional link to a resource (e.g. support centre URL)
            $table->string('action_link')->nullable();

            $table->string('status', 15)->default('pending');
            // Allowed: pending | actioned | dismissed

            $table->timestamp('actioned_at')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
