<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('school_visitors')) {
            return;
        }

        Schema::table('school_visitors', function (Blueprint $table) {
            if (!Schema::hasColumn('school_visitors', 'host_type')) {
                $table->string('host_type', 20)->nullable()->after('office_visited');
            }
            if (!Schema::hasColumn('school_visitors', 'host_id')) {
                $table->unsignedBigInteger('host_id')->nullable()->after('host_type');
            }
            if (!Schema::hasColumn('school_visitors', 'host_name')) {
                $table->string('host_name')->nullable()->after('host_id');
            }
            if (!Schema::hasColumn('school_visitors', 'host_phone')) {
                $table->string('host_phone', 30)->nullable()->after('host_name');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('school_visitors')) {
            return;
        }

        Schema::table('school_visitors', function (Blueprint $table) {
            foreach (['host_phone', 'host_name', 'host_id', 'host_type'] as $column) {
                if (Schema::hasColumn('school_visitors', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
