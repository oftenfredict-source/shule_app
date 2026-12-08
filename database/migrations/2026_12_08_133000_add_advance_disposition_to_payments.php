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
            if (!Schema::hasColumn('payments', 'advance_disposition')) {
                $table->string('advance_disposition', 20)->nullable()->after('advance_applied');
            }
            if (!Schema::hasColumn('payments', 'advance_target_yearID')) {
                $table->unsignedBigInteger('advance_target_yearID')->nullable()->after('advance_disposition');
            }
            if (!Schema::hasColumn('payments', 'advance_disposed_at')) {
                $table->timestamp('advance_disposed_at')->nullable()->after('advance_target_yearID');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            foreach (['advance_disposed_at', 'advance_target_yearID', 'advance_disposition'] as $col) {
                if (Schema::hasColumn('payments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
