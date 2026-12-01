<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('login_failed_attempts')) {
            Schema::create('login_failed_attempts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('schoolID')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('username', 255)->nullable();
                $table->string('user_type', 40)->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->string('device_type', 40)->nullable();
                $table->string('browser', 80)->nullable();
                $table->string('os', 80)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('reason', 255)->nullable();
                $table->timestamp('attempted_at')->useCurrent();
                $table->timestamps();

                $table->index(['schoolID', 'attempted_at'], 'login_fail_school_attempted_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('login_failed_attempts');
    }
};
