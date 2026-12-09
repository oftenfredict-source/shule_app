<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\Teacher;
use App\Models\TeacherDuty;
use App\Models\Term;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

$teacherID = 10001;
$teacher = Teacher::find($teacherID);
if (!$teacher) {
    fwrite(STDERR, "Teacher {$teacherID} not found\n");
    exit(1);
}

$schoolID = (int) $teacher->schoolID;
$today = Carbon::today();
$start = $today->copy()->startOfWeek(Carbon::MONDAY);
$end = $today->copy()->endOfWeek(Carbon::SUNDAY)->startOfDay();

$term = Term::where('schoolID', $schoolID)->where('status', 'Active')->first();
$year = AcademicYear::where('schoolID', $schoolID)->where('status', 'Active')->first();

echo "Teacher={$teacher->first_name} {$teacher->last_name} id={$teacherID} school={$schoolID}\n";
echo "Week={$start->toDateString()} .. {$end->toDateString()}\n";

$existing = TeacherDuty::where('schoolID', $schoolID)
    ->where('teacherID', $teacherID)
    ->whereDate('start_date', '<=', $today)
    ->whereDate('end_date', '>=', $today)
    ->get();

echo "Existing covering today: ".$existing->count()."\n";

// Ensure Asha has a duty row for this week
$duty = TeacherDuty::where('schoolID', $schoolID)
    ->where('teacherID', $teacherID)
    ->whereDate('start_date', $start->toDateString())
    ->whereDate('end_date', $end->toDateString())
    ->first();

if ($duty) {
    $duty->termID = $term?->termID;
    $duty->academic_yearID = $year?->academic_yearID;
    $duty->save();
    echo "Updated existing duty teacher_dutyID={$duty->teacher_dutyID}\n";
} else {
    $duty = TeacherDuty::create([
        'schoolID' => $schoolID,
        'teacherID' => $teacherID,
        'termID' => $term?->termID,
        'academic_yearID' => $year?->academic_yearID,
        'start_date' => $start->toDateString(),
        'end_date' => $end->toDateString(),
    ]);
    echo "Created duty teacher_dutyID={$duty->teacher_dutyID}\n";
}

$onDuty = TeacherDuty::where('schoolID', $schoolID)
    ->where('teacherID', $teacherID)
    ->whereDate('start_date', '<=', $today)
    ->whereDate('end_date', '>=', $today)
    ->exists();

$weekTeachers = TeacherDuty::where('schoolID', $schoolID)
    ->whereDate('start_date', $start->toDateString())
    ->whereDate('end_date', $end->toDateString())
    ->pluck('teacherID')
    ->all();

echo json_encode([
    'is_on_duty_today' => $onDuty,
    'duty' => $duty->toArray(),
    'teachers_on_duty_this_week' => $weekTeachers,
], JSON_PRETTY_PRINT)."\n";
