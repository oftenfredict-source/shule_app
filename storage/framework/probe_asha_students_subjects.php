<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$cs = DB::table('class_subjects')->where('teacherID', 10001)->get();
foreach ($cs as $r) {
    $n = DB::table('student_enrollments')
        ->where('subclassID', $r->subclassID)
        ->where('status', 'Active')
        ->count();
    $el = DB::table('subject_electors')->where('classSubjectID', $r->class_subjectID)->count();
    $subj = DB::table('school_subjects')->where('subjectID', $r->subjectID)->value('subject_name');
    echo "cs={$r->class_subjectID} subject={$subj} subclass={$r->subclassID} status={$r->student_status} enroll={$n} electors={$el}\n";
}

$enr = DB::table('student_enrollments')->where('schoolID', 18)->where('status', 'Active')
    ->select('subclassID', DB::raw('count(*) as c'))
    ->groupBy('subclassID')->get();
echo "enrollments_by_subclass:\n";
foreach ($enr as $e) {
    echo "  subclass={$e->subclassID} count={$e->c}\n";
}
