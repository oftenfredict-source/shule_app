<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo 'cols=' . implode(',', Schema::getColumnListing('terms')) . PHP_EOL;
echo 'school18=' . DB::table('terms')->where('schoolID', 18)->count() . PHP_EOL;
foreach (DB::table('terms')->where('schoolID', 18)->orderBy('term_number')->get() as $r) {
    echo json_encode($r) . PHP_EOL;
}
echo "--- samples ---\n";
foreach (DB::table('terms')->orderByDesc('termID')->limit(8)->get() as $r) {
    echo "school={$r->schoolID} termID={$r->termID} yearID={$r->academic_yearID} name={$r->term_name} num={$r->term_number} {$r->start_date}->{$r->end_date} status={$r->status}\n";
}
