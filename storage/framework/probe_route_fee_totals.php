<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$schoolID = 18;
$rows = DB::table('transport_fee_structures as t')
    ->leftJoin('transport_routes as r', 'r.id', '=', 't.transport_route_id')
    ->where('t.schoolID', $schoolID)
    ->where('t.status', 'Active')
    ->orderBy('r.name')
    ->orderBy('t.term_number')
    ->get([
        't.id',
        't.transport_route_id',
        'r.name as route_name',
        't.term_number',
        't.term_label',
        't.amount',
        't.academic_yearID',
    ]);

$byRoute = [];
foreach ($rows as $r) {
    $key = $r->transport_route_id . '|' . $r->route_name;
    if (!isset($byRoute[$key])) {
        $byRoute[$key] = 0;
    }
    $byRoute[$key] += (float) $r->amount;
    echo sprintf(
        "route=%s term=%s amount=%s year=%s\n",
        $r->route_name,
        $r->term_label ?: $r->term_number,
        $r->amount,
        $r->academic_yearID
    );
}

echo "\nTotals by route:\n";
foreach ($byRoute as $k => $total) {
    echo $k . ' => ' . $total . "\n";
}
