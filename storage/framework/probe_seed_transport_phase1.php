<?php

/**
 * Seed Phase 1 transport setup for TRANSPORT DEMO school (schoolID 18 by default).
 * Run: php storage/framework/probe_seed_transport_phase1.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\School;
use App\Models\TransportFeeStructure;
use App\Models\TransportPickupPoint;
use App\Models\TransportRoute;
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

$defaults = [
    'Ruaha Route' => [
        'code' => 'RUAHA',
        'pickups' => ['Ruaha Stand', 'Maji ya Chai Junction', 'School Gate'],
        'fees' => [1 => 150000, 2 => 100000, 3 => 150000, 4 => 100000],
    ],
    'Mtandika Route' => [
        'code' => 'MTANDIKA',
        'pickups' => ['Mtandika Market', 'Barabara ya Pili', 'School Gate'],
        'fees' => [1 => 165000, 2 => 110000, 3 => 165000, 4 => 110000],
    ],
];

$periods = [
    1 => ['term_label' => 'Term 1', 'period_label' => 'January–March'],
    2 => ['term_label' => 'Term 2', 'period_label' => 'April–May'],
    3 => ['term_label' => 'Term 3', 'period_label' => 'July–September'],
    4 => ['term_label' => 'Term 4', 'period_label' => 'October–November'],
];

DB::transaction(function () use ($schoolID, $year, $defaults, $periods) {
    $sort = 1;
    foreach ($defaults as $routeName => $cfg) {
        $route = TransportRoute::updateOrCreate(
            ['schoolID' => $schoolID, 'name' => $routeName],
            [
                'code' => $cfg['code'],
                'description' => $routeName . ' transport line',
                'sort_order' => $sort++,
                'status' => 'Active',
            ]
        );

        $pSort = 1;
        foreach ($cfg['pickups'] as $pickupName) {
            TransportPickupPoint::updateOrCreate(
                [
                    'transport_route_id' => $route->id,
                    'name' => $pickupName,
                ],
                [
                    'schoolID' => $schoolID,
                    'description' => null,
                    'sort_order' => $pSort++,
                    'status' => 'Active',
                ]
            );
        }

        foreach ($cfg['fees'] as $termNo => $amount) {
            TransportFeeStructure::updateOrCreate(
                [
                    'schoolID' => $schoolID,
                    'academic_yearID' => $year->academic_yearID,
                    'transport_route_id' => $route->id,
                    'term_number' => $termNo,
                ],
                [
                    'term_label' => $periods[$termNo]['term_label'],
                    'period_label' => $periods[$termNo]['period_label'],
                    'amount' => $amount,
                    'currency' => 'TZS',
                    'status' => 'Active',
                ]
            );
        }
    }
});

echo "Seeded transport Phase 1 for schoolID={$schoolID} ({$school->school_name})\n";
echo "academic_yearID={$year->academic_yearID} year={$year->year_name}\n";
echo 'routes=' . TransportRoute::where('schoolID', $schoolID)->count() . "\n";
echo 'pickup_points=' . TransportPickupPoint::where('schoolID', $schoolID)->count() . "\n";
echo 'fee_rows=' . TransportFeeStructure::where('schoolID', $schoolID)->where('academic_yearID', $year->academic_yearID)->count() . "\n";
