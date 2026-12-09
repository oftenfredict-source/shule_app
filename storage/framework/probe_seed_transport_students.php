<?php

/**
 * Seed sample Transport Student Registrations for TRANSPORT DEMO school.
 * Run: php storage/framework/probe_seed_transport_students.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\School;
use App\Models\Student;
use App\Models\TransportFeeStructure;
use App\Models\TransportRoute;
use App\Models\TransportStudentRegistration;
use Illuminate\Support\Facades\DB;

$schoolID = 18;
$summaryFile = __DIR__ . '/transport_demo_school.json';
if (is_file($summaryFile)) {
    $summary = json_decode(file_get_contents($summaryFile), true);
    if (!empty($summary['schoolID'])) {
        $schoolID = (int) $summary['schoolID'];
    }
}

$school = School::find($schoolID);
if (!$school) {
    fwrite(STDERR, "School {$schoolID} not found.\n");
    exit(1);
}

$year = AcademicYear::where('schoolID', $schoolID)
    ->orderByDesc('is_current')
    ->orderByDesc('year')
    ->first();
if (!$year) {
    fwrite(STDERR, "No academic year for school {$schoolID}.\n");
    exit(1);
}

$routes = TransportRoute::where('schoolID', $schoolID)
    ->where('status', 'Active')
    ->with(['pickupPoints' => fn ($q) => $q->where('status', 'Active')->orderBy('sort_order')])
    ->orderBy('sort_order')
    ->orderBy('name')
    ->get();

if ($routes->isEmpty()) {
    fwrite(STDERR, "No active transport routes. Run probe_seed_transport_phase1.php first.\n");
    exit(1);
}

$students = Student::where('schoolID', $schoolID)
    ->where('status', 'Active')
    ->orderBy('studentID')
    ->limit(12)
    ->get();

if ($students->isEmpty()) {
    fwrite(STDERR, "No active students for school {$schoolID}.\n");
    exit(1);
}

$paymentCycle = ['Paid', 'Partial', 'Unpaid', 'Paid', 'Unpaid', 'Partial'];
$passCycle = ['Active', 'Active', 'Not Issued', 'Suspended', 'Active', 'Not Issued'];

$created = 0;
$updated = 0;

DB::transaction(function () use (
    $schoolID,
    $year,
    $routes,
    $students,
    $paymentCycle,
    $passCycle,
    &$created,
    &$updated
) {
    foreach ($students as $index => $student) {
        $route = $routes[$index % $routes->count()];
        $pickups = $route->pickupPoints;
        $pickup = $pickups->isNotEmpty()
            ? $pickups[$index % $pickups->count()]
            : null;

        $feeAmount = (float) TransportFeeStructure::where('schoolID', $schoolID)
            ->where('academic_yearID', $year->academic_yearID)
            ->where('transport_route_id', $route->id)
            ->where('status', 'Active')
            ->sum('amount');

        $payment = $paymentCycle[$index % count($paymentCycle)];
        $pass = $passCycle[$index % count($passCycle)];
        if ($payment === 'Unpaid' && $pass === 'Active') {
            $pass = 'Not Issued';
        }

        $existing = TransportStudentRegistration::where('schoolID', $schoolID)
            ->where('studentID', $student->studentID)
            ->where('academic_yearID', $year->academic_yearID)
            ->first();

        TransportStudentRegistration::updateOrCreate(
            [
                'schoolID' => $schoolID,
                'studentID' => $student->studentID,
                'academic_yearID' => $year->academic_yearID,
            ],
            [
                'transport_route_id' => $route->id,
                'transport_pickup_point_id' => $pickup?->id,
                'transport_fee_amount' => $feeAmount,
                'payment_status' => $payment,
                'pass_status' => $pass,
                'status' => 'Active',
                'registered_at' => now()->subDays($index),
                'withdrawn_at' => null,
                'notes' => 'Demo sample registration',
            ]
        );

        if ($existing) {
            $updated++;
        } else {
            $created++;
        }
    }
});

$total = TransportStudentRegistration::where('schoolID', $schoolID)
    ->where('academic_yearID', $year->academic_yearID)
    ->count();

echo "school={$schoolID}|{$school->school_name}\n";
echo "year={$year->academic_yearID}|{$year->year_name}\n";
echo "routes={$routes->count()}\n";
echo "seeded_students={$students->count()}\n";
echo "created={$created}\n";
echo "updated={$updated}\n";
echo "total_registrations={$total}\n";
echo "ok\n";
