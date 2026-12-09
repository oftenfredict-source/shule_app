<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Teacher;
use App\Models\User;
use App\Services\MobileApiTokenService;
use App\Services\StudentEnrollmentService;
use Illuminate\Support\Facades\DB;

$examID = 45;
$schoolID = 3;

$bySubclass = DB::table('results')
    ->leftJoin('subclasses', 'results.subclassID', '=', 'subclasses.subclassID')
    ->leftJoin('classes', 'subclasses.classID', '=', 'classes.classID')
    ->where('results.examID', $examID)
    ->whereNotNull('results.marks')
    ->select(
        'results.subclassID',
        'subclasses.subclass_name',
        'classes.class_name',
        DB::raw('COUNT(*) as mark_rows'),
        DB::raw('COUNT(DISTINCT results.studentID) as students'),
        DB::raw('COUNT(DISTINCT results.class_subjectID) as subjects')
    )
    ->groupBy('results.subclassID', 'subclasses.subclass_name', 'classes.class_name')
    ->get();

echo "DB results by subclass for exam {$examID}:\n";
foreach ($bySubclass as $r) {
    echo "  {$r->class_name} / {$r->subclass_name} (id={$r->subclassID}) rows={$r->mark_rows} students={$r->students} subjects={$r->subjects}\n";
}

$active = app(StudentEnrollmentService::class)->activeEnrollments($schoolID)->pluck('studentID')->unique();
echo "active_enrollments_school={$active->count()}\n";

$allStudentIds = DB::table('results')->where('examID', $examID)->whereNotNull('marks')->distinct()->pluck('studentID');
$inActive = $allStudentIds->intersect($active);
echo "students_with_marks={$allStudentIds->count()} of_which_active={$inActive->count()}\n";

$teacher = Teacher::where('employee_number', 'T1234')->where('schoolID', 3)->first();
$user = User::where('name', 'T1234')->first();
$token = app(MobileApiTokenService::class)->issue($user, [
    'schoolID' => $teacher->schoolID,
    'teacherID' => $teacher->id,
], 'probe-data')['token'];
$base = 'http://192.168.100.105:5000';
$h = ['Authorization: Bearer '.$token, 'Accept: application/json'];

function hit($url, $h) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HTTPHEADER => $h, CURLOPT_TIMEOUT => 120]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$status, json_decode($body, true), $body];
}

[$s, $j] = hit("$base/api/v1/teacher/result-approvals/45/filtered", $h);
echo "\nfiltered no params: groups=".count($j['results'] ?? [])." total=".($j['total_count'] ?? '?')."\n";
foreach ($j['results'] ?? [] as $g) {
    echo "  {$g['class_name']}/{$g['subclass_name']} students=".count($g['students'])."\n";
}

[$s, $j] = hit("$base/api/v1/teacher/result-approvals/45/filtered?main_class_id=all&subclass_id=all", $h);
echo "\nfiltered all/all: groups=".count($j['results'] ?? [])." total=".($j['total_count'] ?? '?')."\n";
foreach ($j['results'] ?? [] as $g) {
    $subj = 0;
    foreach ($g['students'] as $st) { $subj = max($subj, count($st['subjects'] ?? [])); }
    echo "  {$g['class_name']}/{$g['subclass_name']} students=".count($g['students'])." max_subjects={$subj}\n";
}

// Try each subclass from hub
[$s, $hub] = hit("$base/api/v1/teacher/result-approvals/45", $h);
foreach ($hub['data']['subclasses'] ?? [] as $sc) {
    $id = $sc['subclassID'];
    [$s, $j] = hit("$base/api/v1/teacher/result-approvals/45/filtered?subclass_id={$id}", $h);
    echo "subclass {$id} {$sc['subclass_name']}: groups=".count($j['results'] ?? [])." total=".($j['total_count'] ?? 0)." err=".($j['error'] ?? $j['message'] ?? '')."\n";
}
