<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();

            $table->string('name');                      // e.g. Faculty of Science and Technology
            $table->string('code', 20)->unique();        // e.g. FST
            $table->string('dean_name')->nullable();     // e.g. Prof. Kwame Asante
            $table->string('email')->nullable();         // e.g. fst@university.edu.gh
            $table->string('phone', 20)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculties');
    }
};
