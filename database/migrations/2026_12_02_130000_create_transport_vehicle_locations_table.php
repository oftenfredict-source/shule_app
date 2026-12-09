<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_vehicle_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('transport_vehicle_id');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('accuracy_m', 8, 2)->nullable();
            $table->decimal('speed_kmh', 8, 2)->nullable();
            $table->unsignedSmallInteger('heading')->nullable();
            $table->dateTime('recorded_at');
            $table->string('source', 20)->default('mobile'); // mobile, device, admin
            $table->string('logged_by_type', 20)->nullable();
            $table->unsignedBigInteger('logged_by_id')->nullable();
            $table->timestamps();

            $table->index(['schoolID', 'transport_vehicle_id', 'recorded_at'], 'tvl_school_vehicle_time_idx');
            $table->index(['schoolID', 'recorded_at'], 'tvl_school_time_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_vehicle_locations');
    }
};
