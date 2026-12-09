<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo 'teachers.max_id=' . (DB::table('teachers')->max('id') ?? 0) . PHP_EOL;
echo 'schools.max=' . (DB::table('schools')->max('schoolID') ?? 0) . PHP_EOL;
echo 'school16=' . (DB::table('schools')->where('schoolID', 16)->exists() ? 'yes' : 'no') . PHP_EOL;
$cols = Schema::getColumnListing('teachers');
echo 'teachers_cols=' . implode(',', $cols) . PHP_EOL;
$inc = DB::select("SHOW COLUMNS FROM teachers WHERE Field='id'");
print_r($inc);
