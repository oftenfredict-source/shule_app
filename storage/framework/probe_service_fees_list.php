<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = DB::table('schools')->orderByDesc('schoolID')->value('schoolID');
echo "schoolID={$schoolID}\n";
echo "has serviceID col=" . (Schema::hasColumn('fees', 'serviceID') ? 'yes' : 'no') . "\n";

$rows = DB::table('fees as f')
    ->leftJoin('classes as c', 'c.classID', '=', 'f.classID')
    ->leftJoin('fee_services as s', 's.serviceID', '=', 'f.serviceID')
    ->where('f.schoolID', $schoolID)
    ->where(function ($q) {
        $q->whereNotNull('f.serviceID')
            ->orWhere('f.fee_name', 'like', '%Transport%');
    })
    ->orderBy('f.fee_name')
    ->orderBy('c.class_name')
    ->get([
        'f.feeID',
        'f.classID',
        'c.class_name',
        'f.serviceID',
        's.service_name',
        'f.fee_name',
        'f.amount',
        'f.status',
        'f.account_mode',
    ]);

foreach ($rows as $r) {
    echo sprintf(
        "#%d class=%s(%s) service=%s(%s) name=%s amount=%s status=%s mode=%s\n",
        $r->feeID,
        $r->class_name ?: '-',
        $r->classID,
        $r->service_name ?: '-',
        $r->serviceID ?: '-',
        $r->fee_name,
        $r->amount,
        $r->status,
        $r->account_mode ?: 'single'
    );
}
