<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'debt_carried_amount')) {
                $table->decimal('debt_carried_amount', 12, 2)->default(0)->after('debt');
            }
            if (!Schema::hasColumn('payments', 'debt_carried_to_yearID')) {
                $table->unsignedBigInteger('debt_carried_to_yearID')->nullable()->after('debt_carried_amount');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            foreach (['debt_carried_to_yearID', 'debt_carried_amount'] as $col) {
                if (Schema::hasColumn('payments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
