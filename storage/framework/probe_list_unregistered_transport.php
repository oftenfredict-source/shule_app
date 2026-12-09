<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\TransportStudentRegistration;

$schoolID = 18;
$year = AcademicYear::where('schoolID', $schoolID)->orderByDesc('is_current')->orderByDesc('year')->first();
$registeredIds = TransportStudentRegistration::where('schoolID', $schoolID)
    ->where('academic_yearID', $year->academic_yearID)
    ->whereIn('status', ['Active', 'Inactive'])
    ->pluck('studentID')
    ->all();

$unregistered = Student::where('schoolID', $schoolID)
    ->where('status', 'Active')
    ->whereNotIn('studentID', $registeredIds)
    ->orderBy('studentID')
    ->get(['studentID', 'admission_number', 'first_name', 'last_name']);

echo 'year=' . $year->academic_yearID . "\n";
echo 'registered=' . count($registeredIds) . "\n";
echo 'unregistered=' . $unregistered->count() . "\n";
foreach ($unregistered->take(5) as $s) {
    echo 'sample=' . $s->admission_number . '|' . trim($s->first_name . ' ' . $s->last_name) . "\n";
}
echo "ok\n";
