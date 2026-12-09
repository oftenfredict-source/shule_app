<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Session;
use App\Models\TransportStudentRegistration;
use App\Models\TransportVehicle;

$schoolID = 18;
$reg = TransportStudentRegistration::where('schoolID', $schoolID)
    ->where('pass_status', 'Active')
    ->whereNotNull('pass_code')
    ->orderByDesc('id')
    ->first();
$vehicle = TransportVehicle::where('schoolID', $schoolID)->where('status', 'Active')->first();

if (!$reg) {
    echo json_encode(['ok' => false, 'message' => 'no pass']);
    exit(1);
}

// Simulate admin session + POST scan
Session::start();
Session::put('user_type', 'Admin');
Session::put('schoolID', $schoolID);
Session::put('adminID', 1);

$request = Illuminate\Http\Request::create('/admin/transport/boarding/scan', 'POST', [
    'pass_code' => $reg->pass_code,
    'transport_vehicle_id' => $vehicle?->id,
    'direction' => 'morning',
]);
$request->headers->set('Accept', 'application/json');
$request->setLaravelSession(Session::driver());

$controller = $app->make(App\Http\Controllers\TransportBoardingController::class);
$response = $controller->scan($request);
$data = $response->getData(true);

echo json_encode([
    'ok' => (bool) ($data['success'] ?? false),
    'pass' => $reg->pass_code,
    'response' => $data,
], JSON_PRETTY_PRINT);
