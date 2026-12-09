<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo json_encode([
    'banks' => DB::table('banks')->limit(5)->get(),
    'bank_cols' => Schema::getColumnListing('banks'),
    'account_sample' => DB::table('school_bank_accounts')->limit(3)->get(),
    'account_statuses' => DB::table('school_bank_accounts')->select('status')->distinct()->pluck('status'),
], JSON_PRETTY_PRINT);