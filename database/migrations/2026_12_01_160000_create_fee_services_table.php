<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_services', function (Blueprint $table) {
            $table->id('serviceID');
            $table->unsignedBigInteger('schoolID');
            $table->string('service_name', 120);
            $table->string('service_key', 50)->nullable()->comment('transport, general, hostel, etc.');
            $table->enum('service_type', ['general', 'transport'])->default('general');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('schoolID')->references('schoolID')->on('schools')->onDelete('cascade');
            $table->unique(['schoolID', 'service_name'], 'fee_services_school_name_unique');
            $table->index(['schoolID', 'service_type']);
        });

        if (Schema::hasTable('fees') && !Schema::hasColumn('fees', 'serviceID')) {
            Schema::table('fees', function (Blueprint $table) {
                $table->unsignedBigInteger('serviceID')->nullable()->after('classID');
                $table->index(['schoolID', 'serviceID']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('fees') && Schema::hasColumn('fees', 'serviceID')) {
            Schema::table('fees', function (Blueprint $table) {
                $table->dropColumn('serviceID');
            });
        }
        Schema::dropIfExists('fee_services');
    }
};
