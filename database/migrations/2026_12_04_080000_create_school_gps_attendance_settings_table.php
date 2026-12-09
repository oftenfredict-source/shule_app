<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_gps_attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID')->unique();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('radius_meters')->default(150);
            $table->boolean('is_enabled')->default(false);
            $table->boolean('reject_mock_location')->default(true);
            $table->timestamps();

            $table->index('schoolID');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_gps_attendance_settings');
    }
};
