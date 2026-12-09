<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$schoolID = 18;
$examIDs = [165, 166];

$updated = DB::table('examinations')
    ->where('schoolID', $schoolID)
    ->whereIn('examID', $examIDs)
    ->update(['allow_no_format' => 1]);

echo "Updated allow_no_format=1 rows={$updated}\n";

foreach ($examIDs as $examID) {
    $row = DB::table('examinations')
        ->where('schoolID', $schoolID)
        ->where('examID', $examID)
        ->first(['examID', 'exam_name', 'allow_no_format']);
    echo "examID={$examID} allow_no_format=" . ($row->allow_no_format ?? 'NULL') . "\n";
}

