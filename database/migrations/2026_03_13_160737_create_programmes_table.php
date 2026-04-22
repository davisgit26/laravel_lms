<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();

            // Every programme belongs to a department
            $table->foreignId('department_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('name');               // e.g. Computer Science
            $table->string('code', 20)->unique(); // e.g. BSC-CS

            // String instead of enum — easy to extend without a new migration
            // Allowed values are enforced in the model and form validation
            $table->string('degree_type', 20)->default('BSc');

            // Most Ghanaian degrees are 4 years; some (HND pathway) are 3
            $table->tinyInteger('duration_years')->default(4);

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programmes');
    }
};
