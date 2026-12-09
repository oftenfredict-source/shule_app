<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_student_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('transport_student_registrations', 'withdraw_reason')) {
                $table->string('withdraw_reason', 500)->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transport_student_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('transport_student_registrations', 'withdraw_reason')) {
                $table->dropColumn('withdraw_reason');
            }
        });
    }
};
