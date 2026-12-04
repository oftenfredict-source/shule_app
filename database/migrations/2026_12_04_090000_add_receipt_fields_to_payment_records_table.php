<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_records', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_records', 'receipt_number')) {
                $table->string('receipt_number', 40)->nullable()->after('recordID');
            }
            if (!Schema::hasColumn('payment_records', 'received_by')) {
                $table->string('received_by', 150)->nullable()->after('notes');
            }
        });

        // Every payment that already exists gets a receipt number too.
        DB::table('payment_records')
            ->whereNull('receipt_number')
            ->orderBy('recordID')
            ->chunkById(500, function ($rows) {
                foreach ($rows as $row) {
                    $when = $row->created_at ?? $row->payment_date ?? now();
                    DB::table('payment_records')
                        ->where('recordID', $row->recordID)
                        ->update([
                            'receipt_number' => 'REC-' . date('Y', strtotime((string) $when))
                                . '-' . str_pad((string) $row->recordID, 5, '0', STR_PAD_LEFT),
                        ]);
                }
            }, 'recordID');

        Schema::table('payment_records', function (Blueprint $table) {
            $table->unique('receipt_number', 'payment_records_receipt_number_unique');
        });
    }

    public function down(): void
    {
        Schema::table('payment_records', function (Blueprint $table) {
            if (Schema::hasColumn('payment_records', 'receipt_number')) {
                $table->dropUnique('payment_records_receipt_number_unique');
                $table->dropColumn('receipt_number');
            }
            if (Schema::hasColumn('payment_records', 'received_by')) {
                $table->dropColumn('received_by');
            }
        });
    }
};
