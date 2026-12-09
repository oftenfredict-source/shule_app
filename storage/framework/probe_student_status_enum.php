<?php
require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$reg = DB::select("SHOW COLUMNS FROM students WHERE Field='registration_status'");
$status = DB::select("SHOW COLUMNS FROM students WHERE Field='status'");
print_r($reg);
print_r($status);
echo 'max_studentID=' . DB::table('students')->max('studentID') . PHP_EOL;
echo 'school17=' . (DB::table('schools')->where('schoolID', 17)->exists() ? 'yes' : 'no') . PHP_EOL;
$rows = DB::table('schools')->where('school_name', 'like', '%TRANSPORT DEMO%')->get(['schoolID', 'registration_number', 'school_name']);
foreach ($rows as $r) {
    echo "orphan school {$r->schoolID} {$r->registration_number}\n";
}
