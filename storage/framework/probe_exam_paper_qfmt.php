<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;

echo "exam_papers cols: ".implode(', ', Schema::getColumnListing('exam_papers'))."\n";
echo "exam_paper_questions cols: ".implode(', ', Schema::getColumnListing('exam_paper_questions'))."\n\n";

$exams = DB::table('examinations')->where('schoolID', $schoolID)->orderByDesc('examID')->limit(15)->get();
echo "EXAMS:\n";
foreach ($exams as $e) {
    echo "  #{$e->examID} {$e->exam_name} enter_result=".($e->enter_result ?? '?')." allow_no_paper=".($e->allow_no_paper ?? '?')." year={$e->year} term={$e->term}\n";
}

$teachers = DB::table('teachers')->where('schoolID', $schoolID)->get(['id','first_name','last_name','employee_number']);
echo "\nTEACHERS:\n";
foreach ($teachers as $t) {
    echo "  #{$t->id} {$t->first_name} {$t->last_name} ({$t->employee_number})\n";
}

$asha = DB::table('teachers')->where('schoolID', $schoolID)->where('first_name', 'like', '%Asha%')->first();
$teacherID = $asha->id ?? ($teachers[0]->id ?? null);
echo "\nUsing teacherID={$teacherID}\n";

$cs = DB::table('class_subjects as cs')
    ->join('school_subjects as s', 'cs.subjectID', '=', 's.subjectID')
    ->where('cs.teacherID', $teacherID)
    ->where('cs.status', 'Active')
    ->get(['cs.class_subjectID','cs.subjectID','s.subject_name','cs.classID','cs.subclassID']);
echo "SUBJECTS:\n";
foreach ($cs as $r) {
    echo "  cs={$r->class_subjectID} subj={$r->subjectID} {$r->subject_name} class={$r->classID} stream={$r->subclassID}\n";
}

echo "\npapers in school: ".DB::table('exam_papers')->whereIn('class_subjectID', $cs->pluck('class_subjectID'))->count()."\n";
$sample = DB::table('exam_papers')->orderByDesc('exam_paperID')->first();
if ($sample) {
    echo "sample paper: ".json_encode($sample)."\n";
    echo "its questions: ".DB::table('exam_paper_questions')->where('exam_paperID', $sample->exam_paperID)->count()."\n";
}
