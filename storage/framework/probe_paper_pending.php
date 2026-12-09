<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$logs = DB::table('paper_approval_logs as l')
    ->leftJoin('exam_papers as p', 'p.exam_paperID', '=', 'l.exam_paperID')
    ->leftJoin('examinations as e', 'e.examID', '=', 'p.examID')
    ->where('l.role_id', 14)
    ->where('l.status', 'pending')
    ->select('l.*', 'p.examID', 'p.status as paper_status', 'e.schoolID', 'e.exam_name')
    ->get();

echo "pending paper logs for role 14:\n";
foreach ($logs as $l) {
    echo json_encode($l) . "\n";
}
