<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One summary record per student per semester
        // Aggregates all course grades into semester GPA and running CGPA
        // These are the PRIMARY temporal features fed into the ML model
        Schema::create('cgpa_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained('student_profiles')
                  ->onDelete('cascade');

            $table->string('academic_year', 10);
            $table->tinyInteger('semester');  // 1 or 2
            $table->smallInteger('level');    // 100, 200, 300, 400

            // ─── GPA values ───────────────────────────────────────────────
            // Semester GPA: only this semester's courses
            $table->decimal('semester_gpa', 4, 2)->default(0.00);

            // Cumulative GPA: all semesters up to and including this one
            // This is the key longitudinal feature for the ML model
            $table->decimal('cumulative_gpa', 4, 2)->default(0.00);

            // ─── Credit summary ───────────────────────────────────────────
            $table->tinyInteger('credits_attempted')->default(0);
            $table->tinyInteger('credits_earned')->default(0);
            $table->tinyInteger('courses_passed')->default(0);
            $table->tinyInteger('courses_failed')->default(0);

            // Academic standing derived from cumulative GPA
            $table->string('academic_standing', 30)->default('Good Standing');
            // Allowed: Dean's List | First Class | Second Class Upper |
            //          Second Class Lower | Probation | Dismissal Warning

            $table->timestamps();

         $table->unique(['student_id', 'academic_year', 'semester'], 'cgpa_unique');
$table->index(['student_id', 'academic_year', 'semester'], 'cgpa_student_sem_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cgpa_records');
    }
};
