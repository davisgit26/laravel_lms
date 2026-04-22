<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();

            // ─── Core Links ───────────────────────────────────────────────
            // One user account → one student profile
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Student belongs to one programme (e.g. BSc Computer Science)
            $table->foreignId('programme_id')
                  ->constrained()
                  ->onDelete('restrict'); // don't delete programme if students exist

            // ─── Ghanaian Student Identity ────────────────────────────────
            // Index number is the official student ID used in Ghana
            // Format varies by university e.g. UG/2021/0234, KNUST/CS/2021/001
            $table->string('index_number', 30)->unique();

            // ─── Academic Progress ────────────────────────────────────────
            // Current level: 100, 200, 300, 400
            $table->smallInteger('current_level')->default(100); // smallInteger: handles 100-400

            // Current academic year e.g. 2023/2024
            $table->string('academic_year', 10);

            // Enrollment year e.g. 2021
            $table->year('enrollment_year');

            // Account status
            $table->string('status', 20)->default('active');
            // Allowed: active | deferred | withdrawn | graduated | suspended

            // ─── Entry Qualifications ─────────────────────────────────────
            // How the student entered the university
            $table->string('entry_qualification', 20)->default('WASSCE');
            // Allowed: WASSCE | SSSCE | HND | Mature | A-Level | Other

            // WASSCE aggregate score (lower is better in Ghana — 6 is best)
            // Or equivalent entry grade for other qualifications
            $table->decimal('aggregate_score', 5, 2)->nullable();

            // ─── Ghanaian Socioeconomic Proxies ──────────────────────────
            // These are the key features for the ML model
            // Based on Diekuu et al. (2025) identifying socioeconomic
            // factors as significant predictors of student performance

            // Ghana has 16 regions — stored as string for flexibility
            $table->string('region_of_origin', 50)->nullable();

            // Where the student lives during term — affects study time
            $table->string('residential_status', 20)->default('off-campus');
            // Allowed: on-campus | off-campus | commuter

            // How fees are paid — financial stress proxy
            $table->string('sponsorship_type', 20)->default('self-sponsored');
            // Allowed: self-sponsored | government | scholarship | employer

            // Gender — for fairness/bias analysis in ML model
            $table->string('gender', 10)->nullable();
            // Allowed: male | female | other

            $table->timestamps();
            $table->softDeletes();

            // ─── Indexes ──────────────────────────────────────────────────
            // Frequently queried columns get indexes for performance
            $table->index('current_level');
            $table->index('status');
            $table->index('academic_year');
            $table->index(['programme_id', 'current_level']); // common filter combo
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
