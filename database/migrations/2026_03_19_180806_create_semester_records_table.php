<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Per-course grade record for a student in a given semester
        // This is the core temporal data used by the ML model
        Schema::create('semester_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained('student_profiles')
                  ->onDelete('cascade');

            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('academic_year', 10);
            $table->tinyInteger('semester');  // 1 or 2
            $table->smallInteger('level');    // 100, 200, 300, 400

            // ─── Ghanaian grading: CA (30%) + Exam (70%) = 100 ───────────
            $table->decimal('continuous_assessment', 5, 2)->nullable(); // out of 30
            $table->decimal('exam_score', 5, 2)->nullable();            // out of 70
            $table->decimal('total_score', 5, 2)->nullable();           // out of 100

            // ─── Ghanaian grade scale ─────────────────────────────────────
            // A=80-100, B+=75-79, B=70-74, C+=65-69, C=60-64,
            // D+=55-59, D=50-54, F=0-49
            $table->string('grade', 5)->nullable();       // e.g. A, B+, C
            $table->decimal('grade_point', 3, 1)->nullable(); // 0.0 to 4.0
            $table->tinyInteger('credit_hours')->default(3);

            // grade_point * credit_hours — used to calculate GPA
            $table->decimal('weighted_grade_point', 5, 2)->nullable();

            // True if student is resitting this course after failing
            $table->boolean('is_repeat')->default(false);

            $table->timestamps();

           $table->unique(['student_id', 'course_id', 'academic_year', 'semester'], 'sr_unique');
$table->index(['student_id', 'academic_year', 'semester'], 'sr_student_sem_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semester_records');
    }
};
