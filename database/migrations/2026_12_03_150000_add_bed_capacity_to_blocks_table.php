<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blocks', function (Blueprint $table) {
            if (!Schema::hasColumn('blocks', 'bed_capacity')) {
                // Only used by blocks without rooms (halls): how many beds the hall can hold.
                // A single / double / triple bed counts as 1 bed. NULL = no limit.
                $table->unsignedInteger('bed_capacity')->nullable()->after('block_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blocks', function (Blueprint $table) {
            if (Schema::hasColumn('blocks', 'bed_capacity')) {
                $table->dropColumn('bed_capacity');
            }
        });
    }
};
