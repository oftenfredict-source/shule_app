<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_routes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->string('name', 120);
            $table->string('code', 50)->nullable();
            $table->string('description', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();

            $table->unique(['schoolID', 'name']);
            $table->index(['schoolID', 'status']);
        });

        Schema::create('transport_pickup_points', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('transport_route_id');
            $table->string('name', 150);
            $table->string('description', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();

            $table->unique(['transport_route_id', 'name']);
            $table->index(['schoolID', 'status']);
            $table->foreign('transport_route_id')
                ->references('id')
                ->on('transport_routes')
                ->cascadeOnDelete();
        });

        Schema::create('transport_fee_structures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schoolID');
            $table->unsignedBigInteger('academic_yearID')->nullable();
            $table->unsignedBigInteger('transport_route_id');
            $table->unsignedTinyInteger('term_number'); // 1..4
            $table->string('term_label', 50); // Term 1
            $table->string('period_label', 100); // January–March
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('TZS');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();

            $table->unique(
                ['schoolID', 'academic_yearID', 'transport_route_id', 'term_number'],
                'transport_fee_unique_route_term'
            );
            $table->index(['schoolID', 'status']);
            $table->foreign('transport_route_id')
                ->references('id')
                ->on('transport_routes')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_fee_structures');
        Schema::dropIfExists('transport_pickup_points');
        Schema::dropIfExists('transport_routes');
    }
};
