<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_trips', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('transport_route_id');
            $table->unsignedBigInteger('transport_vehicle_id');
            $table->string('direction', 20)->default('morning'); // morning, evening, other
            $table->date('trip_date');
            $table->dateTime('start_at');
            $table->string('status', 20)->default('scheduled'); // scheduled, boarding, completed, cancelled
            $table->dateTime('boarding_opened_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->string('driver_name', 120)->nullable();
            $table->string('driver_phone', 40)->nullable();
            $table->string('created_by_type', 20)->nullable();
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['schoolID', 'trip_date', 'status'], 'tt_school_date_status_idx');
            $table->index(['schoolID', 'transport_route_id', 'trip_date'], 'tt_school_route_date_idx');
            $table->index(['schoolID', 'start_at'], 'tt_school_start_idx');
        });

        if (Schema::hasTable('transport_boarding_logs')) {
            Schema::table('transport_boarding_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('transport_boarding_logs', 'transport_trip_id')) {
                    $table->unsignedBigInteger('transport_trip_id')->nullable()->after('transport_route_id');
                    $table->index(['transport_trip_id', 'event_type'], 'tbl_trip_event_idx');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transport_boarding_logs') && Schema::hasColumn('transport_boarding_logs', 'transport_trip_id')) {
            Schema::table('transport_boarding_logs', function (Blueprint $table) {
                $table->dropIndex('tbl_trip_event_idx');
                $table->dropColumn('transport_trip_id');
            });
        }
        Schema::dropIfExists('transport_trips');
    }
};
