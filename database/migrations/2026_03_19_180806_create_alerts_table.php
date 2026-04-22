<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Alerts sent to students — can be system-generated or manual
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained('student_profiles')
                  ->onDelete('cascade');

            // NULL = system generated, otherwise the admin/lecturer who sent it
            $table->foreignId('triggered_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->string('alert_type', 30)->default('at_risk');
            // Allowed: at_risk | failing_course | low_attendance |
            //          improvement_noted | congratulation | admin_notice

            $table->string('title');
            $table->text('message');

            $table->string('severity', 10)->default('warning');
            // Allowed: info | warning | critical

            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // Fast lookup for unread alerts per student
            $table->index(['student_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
