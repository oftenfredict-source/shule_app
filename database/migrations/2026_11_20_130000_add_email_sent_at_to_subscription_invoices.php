<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('subscription_invoices')) {
            return;
        }

        Schema::table('subscription_invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('subscription_invoices', 'email_sent_at')) {
                $table->timestamp('email_sent_at')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('subscription_invoices', 'email_recipients')) {
                $table->text('email_recipients')->nullable()->after('email_sent_at');
            }
            if (!Schema::hasColumn('subscription_invoices', 'email_error')) {
                $table->text('email_error')->nullable()->after('email_recipients');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('subscription_invoices')) {
            return;
        }

        Schema::table('subscription_invoices', function (Blueprint $table) {
            foreach (['email_error', 'email_recipients', 'email_sent_at'] as $col) {
                if (Schema::hasColumn('subscription_invoices', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
