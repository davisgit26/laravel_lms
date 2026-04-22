<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Student enrolled in a specific course for a specific semester
        // This is recreated every semester — not a one-time record
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained('student_profiles')
                  ->onDelete('cascade');

            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('academic_year', 10); // e.g. 2023/2024
            $table->tinyInteger('semester');      // 1 or 2
            $table->smallInteger('level');        // 100, 200, 300, 400

            // Enrollment status — can change during the semester
            $table->string('status', 20)->default('enrolled');
            // Allowed: enrolled | withdrawn | completed

            $table->timestamps();

$table->unique(['student_id', 'course_id', 'academic_year', 'semester'], 'enr_unique');
$table->index(['student_id', 'academic_year', 'semester'], 'enr_student_sem_idx');
$table->index(['course_id', 'academic_year', 'semester'], 'enr_course_sem_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
