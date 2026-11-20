<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('school_support_tickets')) {
            Schema::create('school_support_tickets', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('schoolID');
                $table->unsignedBigInteger('created_by_user_id')->nullable();
                $table->string('created_by_name', 160)->nullable();
                $table->string('subject', 200);
                $table->string('category', 60)->default('general');
                $table->string('priority', 20)->default('normal'); // low, normal, high, urgent
                $table->string('status', 30)->default('open'); // open, in_progress, waiting, resolved, closed
                $table->text('description');
                $table->timestamp('closed_at')->nullable();
                $table->timestamps();

                $table->index(['schoolID', 'status'], 'school_tickets_school_status_idx');
                $table->index(['schoolID', 'created_at'], 'school_tickets_school_created_idx');
            });
        }

        if (!Schema::hasTable('school_support_ticket_replies')) {
            Schema::create('school_support_ticket_replies', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ticket_id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('user_name', 160)->nullable();
                $table->string('user_type', 40)->nullable();
                $table->text('message');
                $table->boolean('is_internal')->default(false);
                $table->timestamps();

                $table->index(['ticket_id', 'created_at'], 'school_ticket_replies_ticket_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_support_ticket_replies');
        Schema::dropIfExists('school_support_tickets');
    }
};
