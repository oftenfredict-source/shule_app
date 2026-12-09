<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gps_staff_attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->string('person_type', 20); // teacher | staff
            $table->unsignedBigInteger('person_id');
            $table->string('action', 20); // check_in | check_out
            $table->date('attendance_date');
            $table->timestamp('punched_at');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('accuracy_m', 8, 2)->nullable();
            $table->decimal('distance_m', 10, 2)->nullable();
            $table->unsignedInteger('radius_m')->nullable();
            $table->boolean('is_mock_location')->default(false);
            $table->boolean('is_within_geofence')->default(false);
            $table->string('result', 20); // accepted | rejected
            $table->string('reject_reason', 255)->nullable();
            $table->uuid('client_uuid')->nullable();
            $table->string('device_info', 255)->nullable();
            $table->boolean('was_offline')->default(false);
            $table->timestamps();

            $table->unique(['schoolID', 'client_uuid'], 'gps_att_client_uuid_unique');
            $table->index(['schoolID', 'attendance_date'], 'gps_att_school_date_idx');
            $table->index(['person_type', 'person_id', 'attendance_date'], 'gps_att_person_date_idx');
            $table->index('result', 'gps_att_result_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gps_staff_attendance_logs');
    }
};
