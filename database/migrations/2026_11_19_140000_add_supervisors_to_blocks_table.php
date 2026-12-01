<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blocks')) {
            return;
        }

        Schema::table('blocks', function (Blueprint $table) {
            if (!Schema::hasColumn('blocks', 'matron_type')) {
                $table->string('matron_type', 20)->nullable()->after('status');
            }
            if (!Schema::hasColumn('blocks', 'matron_ref_id')) {
                $table->unsignedBigInteger('matron_ref_id')->nullable()->after('matron_type');
            }
            if (!Schema::hasColumn('blocks', 'patron_type')) {
                $table->string('patron_type', 20)->nullable()->after('matron_ref_id');
            }
            if (!Schema::hasColumn('blocks', 'patron_ref_id')) {
                $table->unsignedBigInteger('patron_ref_id')->nullable()->after('patron_type');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('blocks')) {
            return;
        }

        Schema::table('blocks', function (Blueprint $table) {
            foreach (['matron_type', 'matron_ref_id', 'patron_type', 'patron_ref_id'] as $col) {
                if (Schema::hasColumn('blocks', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
