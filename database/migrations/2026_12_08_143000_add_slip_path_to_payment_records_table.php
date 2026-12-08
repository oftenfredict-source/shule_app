<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_records', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_records', 'slip_path')) {
                $table->string('slip_path', 500)->nullable()->after('bank_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_records', function (Blueprint $table) {
            if (Schema::hasColumn('payment_records', 'slip_path')) {
                $table->dropColumn('slip_path');
            }
        });
    }
};
