<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('school_subscription_contracts')) {
            Schema::create('school_subscription_contracts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('schoolID');
                $table->unsignedTinyInteger('payment_frequency_months')->default(1);
                $table->unsignedInteger('rate_per_student')->nullable(); // null = use global config
                $table->unsignedSmallInteger('cycle_days')->nullable(); // null = use global config
                $table->date('contract_start_date');
                $table->date('next_period_end')->nullable();
                $table->unsignedSmallInteger('invoice_due_days')->default(14);
                $table->boolean('auto_invoice')->default(true);
                $table->string('status', 20)->default('active'); // active, paused, ended
                $table->string('billing_contact_name', 160)->nullable();
                $table->string('billing_contact_email', 160)->nullable();
                $table->string('billing_contact_phone', 40)->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['schoolID', 'status'], 'school_sub_contracts_school_status_idx');
                $table->index(['status', 'auto_invoice', 'next_period_end'], 'school_sub_contracts_auto_due_idx');
            });
        }

        if (!Schema::hasTable('subscription_invoices')) {
            Schema::create('subscription_invoices', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('schoolID');
                $table->unsignedBigInteger('contract_id')->nullable();
                $table->string('invoice_number', 40)->unique();
                $table->date('period_start');
                $table->date('period_end');
                $table->date('as_of_date');
                $table->unsignedTinyInteger('payment_frequency_months');
                $table->unsignedInteger('rate_per_student');
                $table->unsignedSmallInteger('cycle_days');
                $table->unsignedInteger('active_students')->default(0);
                $table->unsignedInteger('billable_students')->default(0);
                $table->unsignedInteger('excluded_students')->default(0);
                $table->unsignedInteger('students_1_cycle')->default(0);
                $table->unsignedInteger('students_2_cycles')->default(0);
                $table->unsignedInteger('students_full_frequency')->default(0);
                $table->unsignedInteger('chargeable_cycles')->default(0);
                $table->unsignedBigInteger('amount_due')->default(0);
                $table->unsignedBigInteger('proration_savings')->default(0);
                $table->string('currency', 8)->default('TZS');
                $table->string('status', 20)->default('issued'); // draft, issued, paid, overdue, cancelled
                $table->timestamp('issued_at')->nullable();
                $table->date('due_date')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->unsignedBigInteger('paid_amount')->nullable();
                $table->string('payment_reference', 120)->nullable();
                $table->text('payment_notes')->nullable();
                $table->string('generated_by', 20)->default('system'); // system|user
                $table->unsignedBigInteger('generated_by_user_id')->nullable();
                $table->json('snapshot')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique(['schoolID', 'period_start', 'period_end'], 'sub_invoices_school_period_uq');
                $table->index(['schoolID', 'status'], 'sub_invoices_school_status_idx');
                $table->index(['status', 'due_date'], 'sub_invoices_status_due_idx');
                $table->index(['contract_id'], 'sub_invoices_contract_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_invoices');
        Schema::dropIfExists('school_subscription_contracts');
    }
};
