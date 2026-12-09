<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gps_attendance_device_locks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->string('person_type', 20); // teacher | staff
            $table->unsignedBigInteger('person_id');
            $table->string('device_key', 64)->nullable();
            $table->string('device_name', 120)->nullable();
            $table->string('device_info', 255)->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamp('bound_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('unlocked_at')->nullable();
            $table->unsignedBigInteger('unlocked_by')->nullable();
            $table->string('unlock_reason', 255)->nullable();
            $table->timestamps();

            $table->unique(['schoolID', 'person_type', 'person_id'], 'gps_dev_lock_person_unique');
            $table->index(['schoolID', 'is_locked'], 'gps_dev_lock_school_locked_idx');
            $table->index('device_key', 'gps_dev_lock_key_idx');
        });

        if (Schema::hasTable('gps_staff_attendance_logs')
            && !Schema::hasColumn('gps_staff_attendance_logs', 'device_key')) {
            Schema::table('gps_staff_attendance_logs', function (Blueprint $table) {
                $table->string('device_key', 64)->nullable()->after('device_info');
                $table->index('device_key', 'gps_att_device_key_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('gps_staff_attendance_logs')
            && Schema::hasColumn('gps_staff_attendance_logs', 'device_key')) {
            Schema::table('gps_staff_attendance_logs', function (Blueprint $table) {
                $table->dropIndex('gps_att_device_key_idx');
                $table->dropColumn('device_key');
            });
        }

        Schema::dropIfExists('gps_attendance_device_locks');
    }
};
