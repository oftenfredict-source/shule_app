<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('schools') && !Schema::hasColumn('schools', 'sms_monthly_quota')) {
            Schema::table('schools', function (Blueprint $table) {
                $table->unsignedInteger('sms_monthly_quota')->nullable()->after('sms_enabled');
            });
        }

        if (!Schema::hasTable('sms_usage_logs')) {
            Schema::create('sms_usage_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('schoolID')->nullable()->index();
                $table->string('status', 20)->default('sent'); // sent | failed | blocked
                $table->string('source', 50)->nullable();
                $table->string('recipient_phone', 20)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['schoolID', 'created_at']);
                $table->index(['schoolID', 'status', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('schools') && Schema::hasColumn('schools', 'sms_monthly_quota')) {
            Schema::table('schools', function (Blueprint $table) {
                $table->dropColumn('sms_monthly_quota');
            });
        }

        Schema::dropIfExists('sms_usage_logs');
    }
};
