<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo 'has transport_route_id=' . (Schema::hasColumn('fee_installments', 'transport_route_id') ? 'yes' : 'no') . PHP_EOL;

$rows = DB::table('fee_installments as i')
    ->leftJoin('fees as f', 'f.feeID', '=', 'i.feeID')
    ->leftJoin('transport_routes as r', 'r.id', '=', 'i.transport_route_id')
    ->whereNotNull('i.transport_route_id')
    ->orderByDesc('i.installmentID')
    ->limit(30)
    ->get([
        'i.installmentID',
        'i.feeID',
        'f.fee_name',
        'f.amount as fee_amount',
        'i.transport_route_id',
        'r.name as route_name',
        'i.installment_name',
        'i.amount',
        'i.academic_yearID',
        'i.status',
    ]);

foreach ($rows as $r) {
    echo sprintf(
        "#%d fee=%s(%s/%s) route=%s amt=%s year=%s status=%s\n",
        $r->installmentID,
        $r->fee_name,
        $r->feeID,
        $r->fee_amount,
        $r->route_name ?: $r->transport_route_id,
        $r->amount,
        $r->academic_yearID,
        $r->status
    );
}

if ($rows->isEmpty()) {
    echo "No route-linked installments found.\n";
    $any = DB::table('fee_installments as i')
        ->leftJoin('fees as f', 'f.feeID', '=', 'i.feeID')
        ->where('f.fee_name', 'like', '%Transport%')
        ->orderByDesc('i.installmentID')
        ->limit(20)
        ->get(['i.installmentID', 'f.fee_name', 'i.amount', 'i.transport_route_id', 'i.academic_yearID']);
    foreach ($any as $r) {
        echo sprintf(
            "legacy #%d %s amt=%s route=%s year=%s\n",
            $r->installmentID,
            $r->fee_name,
            $r->amount,
            $r->transport_route_id ?: 'null',
            $r->academic_yearID
        );
    }
}
