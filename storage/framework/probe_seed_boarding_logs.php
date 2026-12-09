<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\TransportBoardingLog;
use App\Models\TransportStudentRegistration;
use App\Models\TransportVehicle;
use Carbon\Carbon;

$schoolID = 18;
$today = Carbon::today()->toDateString();

$regs = TransportStudentRegistration::where('schoolID', $schoolID)
    ->where('status', 'Active')
    ->where('pass_status', 'Active')
    ->whereNotNull('pass_code')
    ->orderBy('id')
    ->limit(6)
    ->get();

$vehicle = TransportVehicle::where('schoolID', $schoolID)->where('status', 'Active')->orderBy('id')->first();

if ($regs->isEmpty()) {
    echo json_encode(['ok' => false, 'message' => 'No active passes for school 18'], JSON_PRETTY_PRINT);
    exit(1);
}

$created = [];
foreach ($regs as $i => $reg) {
    $event = ($i % 2 === 0) ? 'board' : 'alight';
    // For even: board only; for odd: board then alight for a complete trip feel
    if ($event === 'alight') {
        $board = TransportBoardingLog::create([
            'schoolID' => $schoolID,
            'transport_student_registration_id' => $reg->id,
            'studentID' => $reg->studentID,
            'transport_vehicle_id' => $vehicle?->id,
            'transport_route_id' => $reg->transport_route_id,
            'event_type' => 'board',
            'direction' => 'morning',
            'trip_date' => $today,
            'logged_at' => Carbon::today()->setTime(6, 30 + $i),
            'pass_code' => $reg->pass_code,
            'source' => 'qr',
            'logged_by_type' => 'Watchman',
            'logged_by_id' => null,
        ]);
        $created[] = ['id' => $board->id, 'event' => 'board', 'pass' => $reg->pass_code];
    }

    $log = TransportBoardingLog::create([
        'schoolID' => $schoolID,
        'transport_student_registration_id' => $reg->id,
        'studentID' => $reg->studentID,
        'transport_vehicle_id' => $vehicle?->id,
        'transport_route_id' => $reg->transport_route_id,
        'event_type' => $event === 'alight' ? 'alight' : 'board',
        'direction' => 'morning',
        'trip_date' => $today,
        'logged_at' => Carbon::today()->setTime($event === 'alight' ? 7 : 6, 40 + $i),
        'pass_code' => $reg->pass_code,
        'source' => 'qr',
        'logged_by_type' => 'Watchman',
        'logged_by_id' => null,
    ]);
    $created[] = ['id' => $log->id, 'event' => $log->event_type, 'pass' => $reg->pass_code, 'studentID' => $reg->studentID];
}

echo json_encode([
    'ok' => true,
    'schoolID' => $schoolID,
    'vehicle' => $vehicle ? ['id' => $vehicle->id, 'plate' => $vehicle->plate_number] : null,
    'created' => $created,
    'total_today' => TransportBoardingLog::where('schoolID', $schoolID)->where('trip_date', $today)->count(),
], JSON_PRETTY_PRINT);
