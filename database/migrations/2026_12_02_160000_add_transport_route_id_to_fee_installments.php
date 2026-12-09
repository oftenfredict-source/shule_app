<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fee_installments')) {
            return;
        }

        Schema::table('fee_installments', function (Blueprint $table) {
            if (!Schema::hasColumn('fee_installments', 'transport_route_id')) {
                $table->unsignedBigInteger('transport_route_id')->nullable()->after('academic_yearID');
                $table->index(['feeID', 'academic_yearID', 'transport_route_id'], 'fee_inst_fee_year_route_idx');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('fee_installments') || !Schema::hasColumn('fee_installments', 'transport_route_id')) {
            return;
        }

        Schema::table('fee_installments', function (Blueprint $table) {
            $table->dropIndex('fee_inst_fee_year_route_idx');
            $table->dropColumn('transport_route_id');
        });
    }
};
