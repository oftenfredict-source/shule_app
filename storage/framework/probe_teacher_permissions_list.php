<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$teacherID = 10001;
$schoolID = 18;

$rows = DB::table('permission_requests')
    ->where('schoolID', $schoolID)
    ->where('teacherID', $teacherID)
    ->orderByDesc('permissionID')
    ->limit(20)
    ->get();

echo "count=".$rows->count()."\n";
foreach ($rows as $r) {
    echo json_encode([
        'permissionID' => $r->permissionID,
        'status' => $r->status,
        'time_mode' => $r->time_mode,
        'start_date' => $r->start_date,
        'end_date' => $r->end_date,
        'start_time' => $r->start_time,
        'end_time' => $r->end_time,
        'reason_type' => $r->reason_type,
        'attachment_path' => $r->attachment_path,
        'created_at' => $r->created_at,
    ])."\n";
}

echo "\nBy status:\n";
foreach (DB::table('permission_requests')
    ->where('schoolID', $schoolID)
    ->where('teacherID', $teacherID)
    ->select('status', DB::raw('COUNT(*) as c'))
    ->groupBy('status')
    ->get() as $s) {
    echo "  {$s->status}: {$s->c}\n";
}
