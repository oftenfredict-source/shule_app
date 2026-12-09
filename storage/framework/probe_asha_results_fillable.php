<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;
$teacherID = 10001;

$school = DB::table('schools')->where('schoolID', $schoolID)->first();
echo "SCHOOL:\n";
echo "  name=" . ($school->school_name ?? '?') . "\n";
$cols = ['school_type', 'school_level', 'level', 'type', 'education_level', 'result_button_status'];
foreach ($cols as $c) {
    if ($school && Schema::hasColumn('schools', $c)) {
        echo "  {$c}=" . json_encode($school->$c) . "\n";
    }
}

$perm = DB::table('teacher_result_permissions')->where('schoolID', $schoolID)->first();
echo "\nTeacherResultPermission: " . ($perm ? json_encode($perm) : 'NONE (defaults allow)') . "\n";

$exams = DB::table('examinations')
    ->where('schoolID', $schoolID)
    ->whereIn('examID', [165, 166])
    ->get(['examID', 'exam_name', 'enter_result', 'status', 'year', 'term', 'academic_yearID']);
echo "\nEXAMS:\n";
foreach ($exams as $e) {
    echo "  #" . $e->examID . " {$e->exam_name} enter_result={$e->enter_result} status={$e->status} ay={$e->academic_yearID}\n";
}

$cs = DB::table('class_subjects as cs')
    ->join('school_subjects as s', 'cs.subjectID', '=', 's.subjectID')
    ->join('subclasses as sc', 'cs.subclassID', '=', 'sc.subclassID')
    ->where('cs.teacherID', $teacherID)
    ->where('cs.status', 'Active')
    ->orderBy('cs.class_subjectID')
    ->get(['cs.class_subjectID', 'cs.classID', 'cs.subclassID', 's.subject_name', 'sc.subclass_name']);

echo "\nASHA SUBJECTS (" . $cs->count() . "):\n";
foreach ($cs as $row) {
    $active = DB::table('student_enrollments')
        ->where('schoolID', $schoolID)
        ->where('subclassID', $row->subclassID)
        ->where('academic_yearID', 26)
        ->where('status', 'Active')
        ->count();
    $all = DB::table('student_enrollments')
        ->where('schoolID', $schoolID)
        ->where('subclassID', $row->subclassID)
        ->where('academic_yearID', 26)
        ->count();
    $papers = DB::table('exam_papers')->where('examID', 166)->where('class_subjectID', $row->class_subjectID)->where('status', 'approved')->count();
    $qCount = 0;
    $paper = DB::table('exam_papers')->where('examID', 166)->where('class_subjectID', $row->class_subjectID)->first();
    if ($paper) {
        $qCount = DB::table('exam_paper_questions')->where('exam_paperID', $paper->exam_paperID)->count();
    }
    echo "  cs={$row->class_subjectID} {$row->subject_name} / {$row->subclass_name} enroll_active={$active}/{$all} papers166={$papers} questions={$qCount}\n";
}

// Attendance locks for exam 166 / 165?
$attTables = ['exam_attendances', 'exam_subject_attendances', 'exam_attendance', 'student_exam_attendances'];
echo "\nATTENDANCE TABLES:\n";
foreach ($attTables as $t) {
    echo "  {$t}: " . (Schema::hasTable($t) ? 'YES' : 'no') . "\n";
    if (Schema::hasTable($t)) {
        echo '    cols: ' . implode(', ', Schema::getColumnListing($t)) . "\n";
        foreach ([165, 166] as $eid) {
            $n = 0;
            if (in_array('examID', Schema::getColumnListing($t), true)) {
                $n = DB::table($t)->where('examID', $eid)->count();
            }
            echo "    exam {$eid} rows={$n}\n";
        }
    }
}

// Sample enrollment statuses
echo "\nEnrollment status breakdown AY26 school18:\n";
$rows = DB::table('student_enrollments')
    ->select('status', DB::raw('COUNT(*) as c'))
    ->where('schoolID', $schoolID)
    ->where('academic_yearID', 26)
    ->groupBy('status')
    ->get();
foreach ($rows as $r) {
    echo "  {$r->status}: {$r->c}\n";
}

// How is secondary detected in blade?
echo "\nLooking for school_type values used for isSecondarySchool...\n";
