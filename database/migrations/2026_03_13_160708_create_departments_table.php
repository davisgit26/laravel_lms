<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            // Every department belongs to a faculty
            $table->foreignId('faculty_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('name');                     // e.g. Department of Computer Science
            $table->string('code', 20)->unique();       // e.g. CS
            $table->string('head_name')->nullable();    // e.g. Dr. Kofi Boateng
            $table->string('email')->nullable();        // e.g. cs@university.edu.gh
            $table->string('phone', 20)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
