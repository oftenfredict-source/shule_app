<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;

$students = DB::table('students')
    ->where('schoolID', $schoolID)
    ->where(function ($q) {
        $q->where('first_name', 'like', '%amina%')
            ->orWhere('last_name', 'like', '%amina%')
            ->orWhere('middle_name', 'like', '%amina%');
    })
    ->get(['studentID', 'first_name', 'middle_name', 'last_name', 'admission_number']);

echo "Students:\n";
foreach ($students as $s) {
    echo sprintf("#%d %s %s %s (%s)\n", $s->studentID, $s->first_name, $s->middle_name, $s->last_name, $s->admission_number);
}

if ($students->isEmpty()) {
    exit;
}

$ids = $students->pluck('studentID')->all();

echo "\nTransport registrations:\n";
$regs = DB::table('transport_student_registrations as r')
    ->leftJoin('transport_routes as tr', 'tr.id', '=', 'r.transport_route_id')
    ->whereIn('r.studentID', $ids)
    ->get([
        'r.id', 'r.studentID', 'r.feeID', 'r.transport_fee_amount', 'r.payment_status',
        'r.status', 'r.academic_yearID', 'r.transport_route_id', 'tr.name as route_name',
    ]);
foreach ($regs as $r) {
    echo json_encode($r) . "\n";
}

echo "\nStudent fee payments:\n";
if (Schema::hasTable('student_fee_payments')) {
    $pays = DB::table('student_fee_payments')
        ->where('schoolID', $schoolID)
        ->whereIn('studentID', $ids)
        ->orderByDesc('paymentID')
        ->limit(40)
        ->get();
    foreach ($pays as $p) {
        echo json_encode($p) . "\n";
    }
}

echo "\nFees linked (transport service):\n";
$fees = DB::table('fees as f')
    ->leftJoin('fee_services as s', 's.serviceID', '=', 'f.serviceID')
    ->where('f.schoolID', $schoolID)
    ->where(function ($q) {
        $q->whereNotNull('f.serviceID')
            ->orWhere('f.fee_name', 'like', '%Transport%');
    })
    ->get(['f.feeID', 'f.fee_name', 'f.amount', 'f.classID', 'f.serviceID', 's.service_name', 's.service_type']);
foreach ($fees as $f) {
    echo json_encode($f) . "\n";
}

echo "\nPayments table (legacy?):\n";
if (Schema::hasTable('payments')) {
    $cols = Schema::getColumnListing('payments');
    echo 'cols=' . implode(',', $cols) . "\n";
    $q = DB::table('payments')->whereIn('studentID', $ids);
    if (in_array('schoolID', $cols, true)) {
        $q->where('schoolID', $schoolID);
    }
    foreach ($q->orderByDesc(in_array('paymentID', $cols, true) ? 'paymentID' : 'id')->limit(30)->get() as $p) {
        echo json_encode($p) . "\n";
    }
}
