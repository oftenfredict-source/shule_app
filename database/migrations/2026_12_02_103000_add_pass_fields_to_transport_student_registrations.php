<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_student_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('transport_student_registrations', 'pass_code')) {
                $table->string('pass_code', 64)->nullable()->after('pass_status');
            }
            if (!Schema::hasColumn('transport_student_registrations', 'pass_issued_at')) {
                $table->timestamp('pass_issued_at')->nullable()->after('pass_code');
            }
            if (!Schema::hasColumn('transport_student_registrations', 'pass_activated_at')) {
                $table->timestamp('pass_activated_at')->nullable()->after('pass_issued_at');
            }
            if (!Schema::hasColumn('transport_student_registrations', 'pass_revoked_at')) {
                $table->timestamp('pass_revoked_at')->nullable()->after('pass_activated_at');
            }
        });

        $indexExists = collect(DB::select('SHOW INDEX FROM transport_student_registrations WHERE Key_name = ?', ['tsr_pass_code_uq']))
            ->isNotEmpty();
        if (!$indexExists) {
            Schema::table('transport_student_registrations', function (Blueprint $table) {
                $table->unique('pass_code', 'tsr_pass_code_uq');
            });
        }
    }

    public function down(): void
    {
        $indexExists = collect(DB::select('SHOW INDEX FROM transport_student_registrations WHERE Key_name = ?', ['tsr_pass_code_uq']))
            ->isNotEmpty();
        if ($indexExists) {
            Schema::table('transport_student_registrations', function (Blueprint $table) {
                $table->dropUnique('tsr_pass_code_uq');
            });
        }

        Schema::table('transport_student_registrations', function (Blueprint $table) {
            foreach (['pass_revoked_at', 'pass_activated_at', 'pass_issued_at', 'pass_code'] as $col) {
                if (Schema::hasColumn('transport_student_registrations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
