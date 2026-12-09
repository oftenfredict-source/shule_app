<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_gps_attendance_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('school_gps_attendance_settings', 'location_name')) {
                $table->string('location_name', 255)->nullable()->after('longitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('school_gps_attendance_settings', function (Blueprint $table) {
            if (Schema::hasColumn('school_gps_attendance_settings', 'location_name')) {
                $table->dropColumn('location_name');
            }
        });
    }
};
