<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_student_registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedInteger('studentID');
            $table->unsignedBigInteger('academic_yearID');
            $table->unsignedBigInteger('transport_route_id');
            $table->unsignedBigInteger('transport_pickup_point_id')->nullable();
            $table->unsignedBigInteger('feeID')->nullable();
            $table->decimal('transport_fee_amount', 12, 2)->default(0);
            $table->string('payment_status', 30)->default('Unpaid'); // Unpaid, Partial, Paid
            $table->string('pass_status', 30)->default('Not Issued'); // Not Issued, Active, Suspended, Revoked
            $table->string('status', 20)->default('Active'); // Active, Inactive, Withdrawn
            $table->timestamp('registered_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->index(['schoolID', 'academic_yearID', 'status'], 'tsr_school_year_status_idx');
            $table->index(['schoolID', 'studentID'], 'tsr_school_student_idx');
            $table->index(['schoolID', 'transport_route_id'], 'tsr_school_route_idx');
            $table->unique(['schoolID', 'studentID', 'academic_yearID'], 'tsr_school_student_year_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_student_registrations');
    }
};
