<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$year = DB::table('academic_years')->where('schoolID', 18)->where('academic_yearID', 26)->first();
echo json_encode($year, JSON_PRETTY_PRINT) . PHP_EOL;
$terms = DB::table('terms')->where('schoolID', 18)->get();
echo json_encode($terms, JSON_PRETTY_PRINT) . PHP_EOL;
