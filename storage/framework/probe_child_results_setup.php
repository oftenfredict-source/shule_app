<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$studentID = 8606;
$schoolID = 18;
$subclassID = 202;

$exams = DB::table('examinations')
    ->where('schoolID', $schoolID)
    ->orderByDesc('examID')
    ->limit(10)
    ->get();

echo "EXAMS count=" . $exams->count() . "\n";
foreach ($exams as $e) {
    echo json_encode([
        'examID' => $e->examID,
        'exam_name' => $e->exam_name,
        'year' => $e->year ?? null,
        'term' => $e->term ?? null,
        'term_id' => $e->term_id ?? null,
        'academic_yearID' => $e->academic_yearID ?? null,
        'status' => $e->status ?? null,
        'approval_status' => $e->approval_status ?? null,
        'parent_status' => $e->parent_status ?? null,
    ]) . "\n";
}

$subjects = DB::table('class_subjects')
    ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
    ->where('class_subjects.subclassID', $subclassID)
    ->get(['class_subjects.class_subjectID', 'class_subjects.subjectID', 'school_subjects.subject_name']);
echo "SUBJECTS for subclass {$subclassID}:\n" . json_encode($subjects, JSON_PRETTY_PRINT) . "\n";

$existingResults = DB::table('results')->where('studentID', $studentID)->get();
echo "EXISTING RESULTS count=" . $existingResults->count() . "\n";
