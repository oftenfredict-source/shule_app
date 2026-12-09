<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\FeesController;
use App\Models\Term;
use App\Models\TransportFeeStructure;
use App\Models\TransportRoute;
use ReflectionClass;

$schoolID = 18;
$yearID = 26;
$terms = Term::where('schoolID', $schoolID)->orderBy('term_number')->get();

$controller = app()->make(FeesController::class);
$ref = new ReflectionClass($controller);
$method = $ref->getMethod('syncTransportStructuresFromInstallments');
$method->setAccessible(true);
$method->invoke($controller, (int) $schoolID, (int) $yearID, $terms);

$routes = TransportRoute::where('schoolID', $schoolID)->get()->keyBy('id');
$rows = TransportFeeStructure::where('schoolID', $schoolID)
    ->where('academic_yearID', $yearID)
    ->orderBy('transport_route_id')
    ->orderBy('term_number')
    ->get();

foreach ($rows as $r) {
    $name = optional($routes->get($r->transport_route_id))->name ?: $r->transport_route_id;
    echo sprintf("%s | %s | %s\n", $name, $r->term_label, $r->amount);
}

foreach ($routes as $route) {
    $total = TransportFeeStructure::where('schoolID', $schoolID)
        ->where('academic_yearID', $yearID)
        ->where('transport_route_id', $route->id)
        ->sum('amount');
    echo "TOTAL {$route->name} = {$total}\n";
}
