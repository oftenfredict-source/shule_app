<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_portal_math_attempts')) {
            return;
        }

        Schema::create('student_portal_math_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('studentID');
            $table->string('topic', 60)->nullable();
            $table->text('question_text');
            $table->text('question_latex')->nullable();
            $table->string('status', 30)->default('pending'); // success, error, invalid, timeout
            $table->string('wolfram_success', 10)->nullable();
            $table->string('wolfram_error', 255)->nullable();
            $table->longText('result_summary')->nullable();
            $table->longText('steps_text')->nullable();
            $table->longText('pods_json')->nullable();
            $table->unsignedSmallInteger('response_ms')->nullable();
            $table->timestamps();

            $table->index(['schoolID', 'studentID', 'created_at'], 'sp_math_attempts_student_idx');
            $table->index(['schoolID', 'status'], 'sp_math_attempts_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_portal_math_attempts');
    }
};
