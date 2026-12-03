<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hostel_sick_reports')) {
            return;
        }

        Schema::create('hostel_sick_reports', function (Blueprint $table) {
            $table->bigIncrements('sickReportID');
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('blockID');
            $table->unsignedBigInteger('studentID');
            $table->unsignedBigInteger('bedID')->nullable();

            // Who reported it (matron / patron can be a teacher or other staff).
            $table->string('reported_by_type', 20)->nullable();
            $table->unsignedBigInteger('reported_by_id')->nullable();
            $table->string('reported_by_name', 191)->nullable();

            $table->string('symptoms', 255);
            $table->text('details')->nullable();
            $table->string('severity', 20)->default('mild'); // mild | moderate | severe
            $table->text('action_taken')->nullable();

            $table->string('status', 20)->default('Sick'); // Sick | Hospital | Recovered
            $table->dateTime('reported_at');
            $table->dateTime('resolved_at')->nullable();
            $table->string('resolved_by_name', 191)->nullable();
            $table->text('resolution_notes')->nullable();

            $table->timestamps();

            $table->index(['schoolID', 'blockID', 'status'], 'hostel_sick_school_block_status_idx');
            $table->index(['studentID', 'status'], 'hostel_sick_student_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hostel_sick_reports');
    }
};
