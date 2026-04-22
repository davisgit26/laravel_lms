<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lecturer assigned to teach a course in a given semester
        Schema::create('course_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lecturer_id')
                  ->constrained('lecturer_profiles')
                  ->onDelete('cascade');

            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('academic_year', 10); // e.g. 2023/2024
            $table->tinyInteger('semester');      // 1 or 2
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // A lecturer can only be assigned to a course once per semester
            // Explicit short name — MySQL has a 64 character limit on index names
$table->unique(['lecturer_id', 'course_id', 'academic_year', 'semester'], 'ca_unique');
$table->index(['course_id', 'academic_year', 'semester'], 'ca_course_sem_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_assignments');
    }
};
