<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportVehicle;
use App\Models\TransportVehicleLocation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

$schoolID = 18;
$vehicle = TransportVehicle::where('schoolID', $schoolID)->where('status', 'Active')->first();
if (!$vehicle) {
    echo json_encode(['ok' => false, 'message' => 'no vehicle']);
    exit(1);
}

// Moshi-ish sample coords
$loc = TransportVehicleLocation::create([
    'schoolID' => $schoolID,
    'transport_vehicle_id' => $vehicle->id,
    'latitude' => -3.3398,
    'longitude' => 37.3400,
    'accuracy_m' => 12.5,
    'speed_kmh' => 28,
    'heading' => 90,
    'recorded_at' => Carbon::now(),
    'source' => 'mobile',
    'logged_by_type' => 'Watchman',
    'logged_by_id' => null,
]);

Session::start();
Session::put('user_type', 'Admin');
Session::put('schoolID', $schoolID);

$request = Illuminate\Http\Request::create('/admin/transport/boarding/live', 'GET');
$request->setLaravelSession(Session::driver());
$controller = $app->make(App\Http\Controllers\TransportBoardingController::class);
$live = $controller->liveLocations()->getData(true);
$onBus = $controller->onBus($request)->getData(true);

echo json_encode([
    'ok' => true,
    'seeded_location' => [
        'vehicle' => $vehicle->plate_number,
        'lat' => $loc->latitude,
        'lng' => $loc->longitude,
        'map' => $loc->mapUrl(),
    ],
    'live_with_location' => $live['data']['with_location'] ?? null,
    'on_bus_summary' => $onBus['data']['summary'] ?? null,
], JSON_PRETTY_PRINT);
