<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Courses (independent — not tied to one programme) ────────────
        // A course like MATH 111 can be shared across multiple programmes
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // Course belongs to a department (who owns/teaches it)
            // e.g. MATH 111 belongs to Dept of Mathematics
            $table->foreignId('department_id')
                  ->constrained()
                  ->onDelete('restrict'); // don't delete dept if courses exist

            $table->string('code', 20)->unique(); // e.g. CS 111, MATH 211
            $table->string('name');               // e.g. Introduction to Computing
            $table->tinyInteger('credit_hours')->default(3);

            // Course type — core courses are compulsory, electives are optional
            $table->string('course_type', 20)->default('core');
            // Allowed: core | elective | required

            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('department_id');
        });

        // ─── Programme Courses (pivot) ────────────────────────────────────
        // Links a course to a programme at a specific level and semester
        // e.g. MATH 111 → BSc CS at Level 100, Semester 1
        //      MATH 111 → BSc Physics at Level 100, Semester 1
        Schema::create('programme_courses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('programme_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Where this course sits in the programme structure
            $table->smallInteger('level');    // smallInteger: handles 100-400
            $table->tinyInteger('semester'); // 1 or 2

            // Whether this course is compulsory for this specific programme
            // A course can be core in one programme and elective in another
            $table->boolean('is_core')->default(true);

            $table->timestamps();

            // A course can only appear once per programme per level/semester
            $table->unique(['programme_id', 'course_id', 'level', 'semester']);

            $table->index(['programme_id', 'level', 'semester']); // common query
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_courses');
        Schema::dropIfExists('courses');
    }
};
