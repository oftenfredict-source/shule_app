<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_fee_structures', function (Blueprint $table) {
            $table->unsignedBigInteger('termID')->nullable()->after('transport_route_id');
            $table->index(['schoolID', 'termID']);
        });

        // Backfill termID from matching school terms where possible
        $fees = DB::table('transport_fee_structures')->whereNull('termID')->get();
        foreach ($fees as $fee) {
            $term = DB::table('terms')
                ->where('schoolID', $fee->schoolID)
                ->where('term_number', $fee->term_number)
                ->when($fee->academic_yearID, function ($q) use ($fee) {
                    $q->where(function ($inner) use ($fee) {
                        $inner->where('academic_yearID', $fee->academic_yearID)
                            ->orWhereNull('academic_yearID');
                    });
                })
                ->orderByDesc('academic_yearID')
                ->first();
            if ($term) {
                DB::table('transport_fee_structures')
                    ->where('id', $fee->id)
                    ->update(['termID' => $term->termID]);
            }
        }

        Schema::table('transport_fee_structures', function (Blueprint $table) {
            $table->dropUnique('transport_fee_unique_route_term');
            $table->unique(
                ['schoolID', 'academic_yearID', 'transport_route_id', 'termID'],
                'transport_fee_unique_route_term'
            );
        });
    }

    public function down(): void
    {
        Schema::table('transport_fee_structures', function (Blueprint $table) {
            $table->dropUnique('transport_fee_unique_route_term');
            $table->unique(
                ['schoolID', 'academic_yearID', 'transport_route_id', 'term_number'],
                'transport_fee_unique_route_term'
            );
            $table->dropColumn('termID');
        });
    }
};
