<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hostel_attendances')) {
            return;
        }

        Schema::create('hostel_attendances', function (Blueprint $table) {
            $table->bigIncrements('hostelAttendanceID');
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('blockID');
            $table->unsignedBigInteger('studentID');
            $table->unsignedBigInteger('bedID')->nullable();

            $table->date('attendance_date');
            $table->string('session', 20)->default('Night'); // Morning | Night
            $table->string('status', 20); // Present | Absent | Permission
            $table->string('notes', 500)->nullable();

            $table->string('taken_by_type', 20)->nullable();
            $table->unsignedBigInteger('taken_by_id')->nullable();
            $table->string('taken_by_name', 191)->nullable();
            $table->dateTime('taken_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['schoolID', 'blockID', 'studentID', 'attendance_date', 'session'],
                'hostel_att_unique_student_session'
            );
            $table->index(['schoolID', 'blockID', 'attendance_date', 'session'], 'hostel_att_block_date_idx');
            $table->index(['schoolID', 'status', 'attendance_date'], 'hostel_att_status_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hostel_attendances');
    }
};
