<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'advance_credit')) {
                    $table->decimal('advance_credit', 12, 2)->default(0)->after('debt');
                }
                if (!Schema::hasColumn('payments', 'advance_applied')) {
                    $table->decimal('advance_applied', 12, 2)->default(0)->after('advance_credit');
                }
            });
        }

        if (Schema::hasTable('payments_history')) {
            Schema::table('payments_history', function (Blueprint $table) {
                if (!Schema::hasColumn('payments_history', 'advance_credit')) {
                    $after = Schema::hasColumn('payments_history', 'debt') ? 'debt' : 'balance';
                    $table->decimal('advance_credit', 12, 2)->default(0)->after($after);
                }
                if (!Schema::hasColumn('payments_history', 'advance_applied')) {
                    $table->decimal('advance_applied', 12, 2)->default(0)->after('advance_credit');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (Schema::hasColumn('payments', 'advance_applied')) {
                    $table->dropColumn('advance_applied');
                }
                if (Schema::hasColumn('payments', 'advance_credit')) {
                    $table->dropColumn('advance_credit');
                }
            });
        }

        if (Schema::hasTable('payments_history')) {
            Schema::table('payments_history', function (Blueprint $table) {
                if (Schema::hasColumn('payments_history', 'advance_applied')) {
                    $table->dropColumn('advance_applied');
                }
                if (Schema::hasColumn('payments_history', 'advance_credit')) {
                    $table->dropColumn('advance_credit');
                }
            });
        }
    }
};
