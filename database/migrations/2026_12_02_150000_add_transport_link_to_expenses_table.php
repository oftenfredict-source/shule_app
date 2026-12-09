<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('expenses')) {
            return;
        }

        Schema::table('expenses', function (Blueprint $table) {
            if (!Schema::hasColumn('expenses', 'is_transport')) {
                $table->boolean('is_transport')->default(false)->after('expense_category');
            }
            if (!Schema::hasColumn('expenses', 'transport_route_id')) {
                $table->unsignedBigInteger('transport_route_id')->nullable()->after('is_transport');
                $table->index('transport_route_id', 'expenses_transport_route_idx');
            }
            if (!Schema::hasColumn('expenses', 'transport_vehicle_id')) {
                $table->unsignedBigInteger('transport_vehicle_id')->nullable()->after('transport_route_id');
                $table->index('transport_vehicle_id', 'expenses_transport_vehicle_idx');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('expenses')) {
            return;
        }

        Schema::table('expenses', function (Blueprint $table) {
            if (Schema::hasColumn('expenses', 'transport_vehicle_id')) {
                $table->dropIndex('expenses_transport_vehicle_idx');
                $table->dropColumn('transport_vehicle_id');
            }
            if (Schema::hasColumn('expenses', 'transport_route_id')) {
                $table->dropIndex('expenses_transport_route_idx');
                $table->dropColumn('transport_route_id');
            }
            if (Schema::hasColumn('expenses', 'is_transport')) {
                $table->dropColumn('is_transport');
            }
        });
    }
};
