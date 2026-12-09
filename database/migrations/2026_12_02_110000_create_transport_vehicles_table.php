<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('transport_route_id')->nullable();
            $table->string('plate_number', 40);
            $table->string('name', 120)->nullable();
            $table->string('vehicle_type', 40)->default('Bus'); // Bus, Van, Car, Minibus
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->string('driver_name', 120)->nullable();
            $table->string('driver_phone', 40)->nullable();
            $table->string('status', 20)->default('Active'); // Active, Inactive
            $table->timestamps();

            $table->unique(['schoolID', 'plate_number'], 'tv_school_plate_uq');
            $table->index(['schoolID', 'status'], 'tv_school_status_idx');
            $table->index(['schoolID', 'transport_route_id'], 'tv_school_route_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_vehicles');
    }
};
