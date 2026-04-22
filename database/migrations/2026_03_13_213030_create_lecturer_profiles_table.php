<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lecturer_profiles', function (Blueprint $table) {
            $table->id();

            // One user account → one lecturer profile
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Lecturer belongs to a department
            $table->foreignId('department_id')
                  ->constrained()
                  ->onDelete('restrict'); // don't delete dept if lecturers exist

            // ─── Ghanaian Staff Identity ──────────────────────────────────
            // Staff ID format varies by university e.g. UG-STAFF-0041
            $table->string('staff_id', 30)->unique();

            // ─── Academic Rank ────────────────────────────────────────────
            // Stored as string — same reasoning as degree_type in programmes
            // Allowed values enforced in model constants
            $table->string('rank', 30)->default('Lecturer');
            // Allowed: Teaching Assistant | Assistant Lecturer | Lecturer
            //          Senior Lecturer | Associate Professor | Professor

            $table->string('specialisation')->nullable();
            // e.g. Machine Learning and Data Mining

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('department_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lecturer_profiles');
    }
};
