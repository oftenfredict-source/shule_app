<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$examIDs = [165, 166];

foreach ($examIDs as $examID) {
    $count = (int) DB::table('results')->where('examID', $examID)->count();
    echo "examID={$examID} results_count={$count}\n";
}

