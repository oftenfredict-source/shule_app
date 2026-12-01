<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pending_student_registrations')) {
            return;
        }

        Schema::table('pending_student_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('pending_student_registrations', 'target_year')) {
                $table->unsignedSmallInteger('target_year')->nullable()->after('intended_academic_yearID');
            }
        });

        // Freeze existing rows: registration calendar year + 1 (e.g. created 2026 → 2027).
        if (Schema::hasColumn('pending_student_registrations', 'target_year')) {
            DB::table('pending_student_registrations')
                ->whereNull('target_year')
                ->orderBy('pendingID')
                ->chunkById(200, function ($rows) {
                    foreach ($rows as $row) {
                        $createdYear = $row->created_at
                            ? (int) date('Y', strtotime((string) $row->created_at))
                            : (int) date('Y');
                        DB::table('pending_student_registrations')
                            ->where('pendingID', $row->pendingID)
                            ->update(['target_year' => $createdYear + 1]);
                    }
                }, 'pendingID');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('pending_student_registrations')) {
            return;
        }

        Schema::table('pending_student_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('pending_student_registrations', 'target_year')) {
                $table->dropColumn('target_year');
            }
        });
    }
};
