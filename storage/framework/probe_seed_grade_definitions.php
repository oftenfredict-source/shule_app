<?php

/**
 * Seed standard O-Level grade bands for TRANSPORT DEMO school classes.
 * Run: php storage/framework/probe_seed_grade_definitions.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\GradeDefinition;
use Illuminate\Support\Facades\DB;

$schoolID = 18;
$bands = [
    ['first' => 75, 'last' => 100, 'grade' => 'A'],
    ['first' => 65, 'last' => 74, 'grade' => 'B'],
    ['first' => 45, 'last' => 64, 'grade' => 'C'],
    ['first' => 30, 'last' => 44, 'grade' => 'D'],
    ['first' => 0, 'last' => 29, 'grade' => 'F'],
];

$classes = DB::table('classes')->where('schoolID', $schoolID)->get(['classID', 'class_name']);
$created = 0;

foreach ($classes as $class) {
    foreach ($bands as $band) {
        $row = GradeDefinition::firstOrCreate(
            [
                'classID' => (int) $class->classID,
                'grade' => $band['grade'],
            ],
            [
                'first' => $band['first'],
                'last' => $band['last'],
            ]
        );
        if ($row->wasRecentlyCreated) {
            $created++;
        } else {
            $row->update([
                'first' => $band['first'],
                'last' => $band['last'],
            ]);
        }
    }
    echo "class #{$class->classID} {$class->class_name}: grade bands ready\n";
}

echo "created={$created}\n";
