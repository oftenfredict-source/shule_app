<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportRoute;
use App\Models\TransportVehicle;

$schoolID = 18;
$summaryFile = __DIR__ . '/transport_demo_school.json';
if (is_file($summaryFile)) {
    $summary = json_decode(file_get_contents($summaryFile), true);
    if (!empty($summary['schoolID'])) {
        $schoolID = (int) $summary['schoolID'];
    }
}

$routes = TransportRoute::where('schoolID', $schoolID)->where('status', 'Active')->orderBy('id')->get();
if ($routes->isEmpty()) {
    fwrite(STDERR, "No routes found.\n");
    exit(1);
}

$samples = [
    ['plate' => 'T 450 ABC', 'name' => 'Bus 1', 'type' => 'Bus', 'capacity' => 45, 'driver' => 'John Mushi', 'phone' => '255712000111'],
    ['plate' => 'T 451 DEF', 'name' => 'Bus 2', 'type' => 'Bus', 'capacity' => 40, 'driver' => 'Peter Kimaro', 'phone' => '255712000222'],
    ['plate' => 'T 220 VAN', 'name' => 'Van 1', 'type' => 'Van', 'capacity' => 14, 'driver' => 'Asha Juma', 'phone' => '255712000333'],
];

$created = 0;
foreach ($samples as $i => $row) {
    $route = $routes[$i % $routes->count()];
    TransportVehicle::updateOrCreate(
        [
            'schoolID' => $schoolID,
            'plate_number' => $row['plate'],
        ],
        [
            'transport_route_id' => $route->id,
            'name' => $row['name'],
            'vehicle_type' => $row['type'],
            'capacity' => $row['capacity'],
            'driver_name' => $row['driver'],
            'driver_phone' => $row['phone'],
            'status' => 'Active',
        ]
    );
    $created++;
    echo 'vehicle=' . $row['plate'] . '|route=' . $route->name . "\n";
}

echo "created_or_updated={$created}\n";
echo "ok\n";
