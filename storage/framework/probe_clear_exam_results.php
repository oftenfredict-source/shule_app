<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$examID = (int) ($argv[1] ?? 0);

if ($examID <= 0) {
    fwrite(STDERR, "Usage: php probe_clear_exam_results.php <examID>\n");
    exit(2);
}

$before = (int) DB::table('results')->where('examID', $examID)->count();
echo "examID={$examID} before={$before}\n";

DB::beginTransaction();
try {
    $deleted = DB::table('results')->where('examID', $examID)->delete();
    DB::commit();

    $after = (int) DB::table('results')->where('examID', $examID)->count();
    echo "examID={$examID} deleted={$deleted} after={$after}\n";
} catch (Throwable $e) {
    DB::rollBack();
    fwrite(STDERR, "Delete failed: " . $e->getMessage() . "\n");
    exit(1);
}

