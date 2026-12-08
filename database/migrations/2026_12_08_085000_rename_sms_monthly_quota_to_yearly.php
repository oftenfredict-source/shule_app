<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('schools')) {
            return;
        }

        if (Schema::hasColumn('schools', 'sms_monthly_quota') && !Schema::hasColumn('schools', 'sms_yearly_quota')) {
            Schema::table('schools', function (Blueprint $table) {
                $table->renameColumn('sms_monthly_quota', 'sms_yearly_quota');
            });
        } elseif (!Schema::hasColumn('schools', 'sms_yearly_quota')) {
            Schema::table('schools', function (Blueprint $table) {
                $table->unsignedInteger('sms_yearly_quota')->nullable()->after('sms_enabled');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('schools')) {
            return;
        }

        if (Schema::hasColumn('schools', 'sms_yearly_quota') && !Schema::hasColumn('schools', 'sms_monthly_quota')) {
            Schema::table('schools', function (Blueprint $table) {
                $table->renameColumn('sms_yearly_quota', 'sms_monthly_quota');
            });
        }
    }
};
