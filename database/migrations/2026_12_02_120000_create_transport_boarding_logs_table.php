<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_boarding_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('transport_student_registration_id');
            $table->unsignedBigInteger('studentID');
            $table->unsignedBigInteger('transport_vehicle_id')->nullable();
            $table->unsignedBigInteger('transport_route_id')->nullable();
            $table->string('event_type', 20); // board, alight
            $table->string('direction', 20)->default('morning'); // morning, evening, other
            $table->date('trip_date');
            $table->dateTime('logged_at');
            $table->string('pass_code', 64)->nullable();
            $table->string('source', 20)->default('manual'); // qr, manual, admin
            $table->string('logged_by_type', 20)->nullable(); // Admin, Watchman
            $table->unsignedBigInteger('logged_by_id')->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['schoolID', 'trip_date'], 'tbl_school_date_idx');
            $table->index(['schoolID', 'transport_vehicle_id', 'trip_date'], 'tbl_school_vehicle_date_idx');
            $table->index(['schoolID', 'studentID', 'trip_date'], 'tbl_school_student_date_idx');
            $table->index(['transport_student_registration_id', 'trip_date'], 'tbl_reg_date_idx');
            $table->index(['schoolID', 'event_type', 'trip_date'], 'tbl_school_event_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_boarding_logs');
    }
};
