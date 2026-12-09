<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;

$out = [
    'fees_cols' => Schema::getColumnListing('fees'),
    'fee_services_cols' => Schema::hasTable('fee_services') ? Schema::getColumnListing('fee_services') : [],
    'fee_installments_cols' => Schema::hasTable('fee_installments') ? Schema::getColumnListing('fee_installments') : [],
    'school_bank_cols' => Schema::hasTable('school_bank_accounts') ? Schema::getColumnListing('school_bank_accounts') : [],
    'school_bank' => DB::table('school_bank_accounts')->where('schoolID', $schoolID)->get(),
    'classes' => DB::table('classes')->where('schoolID', $schoolID)->get(['classID', 'class_name']),
    'services' => Schema::hasTable('fee_services') ? DB::table('fee_services')->where('schoolID', $schoolID)->get() : [],
    'fees' => DB::table('fees')->where('schoolID', $schoolID)->get(),
    'terms' => DB::table('terms')->where('schoolID', $schoolID)->orderBy('term_number')->get(['termID', 'term_name', 'term_number', 'academic_yearID']),
    'routes' => Schema::hasTable('transport_routes') ? DB::table('transport_routes')->where('schoolID', $schoolID)->get() : [],
    'pickups' => Schema::hasTable('pickup_points') ? DB::table('pickup_points')->where('schoolID', $schoolID)->limit(20)->get() : [],
    'transport_fees' => Schema::hasTable('transport_fee_structures') ? DB::table('transport_fee_structures')->where('schoolID', $schoolID)->get() : [],
];

echo json_encode($out, JSON_PRETTY_PRINT);