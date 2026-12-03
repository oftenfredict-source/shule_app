<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beds', function (Blueprint $table) {
            if (!Schema::hasColumn('beds', 'bed_type')) {
                // single = 1 sleeping place, double = 2 (double decker), triple = 3 (triple decker)
                $table->string('bed_type', 20)->default('single')->after('bed_number');
            }
            if (!Schema::hasColumn('beds', 'bunk_code')) {
                // Shared code for all sleeping places belonging to the same double/triple unit
                $table->string('bunk_code', 100)->nullable()->after('bed_type');
            }
            if (!Schema::hasColumn('beds', 'bunk_level')) {
                // 1 = lower, 2 = middle (triple) / upper (double), 3 = upper (triple)
                $table->unsignedTinyInteger('bunk_level')->default(1)->after('bunk_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('beds', function (Blueprint $table) {
            foreach (['bunk_level', 'bunk_code', 'bed_type'] as $col) {
                if (Schema::hasColumn('beds', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
