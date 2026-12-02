<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_items', function (Blueprint $table) {
            if (!Schema::hasColumn('store_items', 'receiving_unitID')) {
                // Unit the item is received in when it is NOT received in packages (e.g. Piece).
                $table->unsignedBigInteger('receiving_unitID')->nullable()->after('unitID');
            }
            if (!Schema::hasColumn('store_items', 'issue_mode')) {
                // How the item is issued: package (whole box), unit (piece) or both.
                $table->string('issue_mode', 20)->nullable()->after('has_packages');
            }
        });
    }

    public function down(): void
    {
        Schema::table('store_items', function (Blueprint $table) {
            if (Schema::hasColumn('store_items', 'issue_mode')) {
                $table->dropColumn('issue_mode');
            }
            if (Schema::hasColumn('store_items', 'receiving_unitID')) {
                $table->dropColumn('receiving_unitID');
            }
        });
    }
};
