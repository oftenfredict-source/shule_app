<?php

/**
 * Seed approved exam papers + question formats for TRANSPORT DEMO (school 18).
 * Fixes: "No question formats loaded for this examination yet."
 *
 * Run: php storage/framework/probe_seed_question_formats.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ExamPaper;
use App\Models\ExamPaperQuestion;
use Illuminate\Support\Facades\DB;

$schoolID = 18;
$summaryFile = __DIR__ . '/transport_demo_school.json';
if (is_file($summaryFile)) {
    $summary = json_decode(file_get_contents($summaryFile), true);
    if (!empty($summary['schoolID'])) {
        $schoolID = (int) $summary['schoolID'];
    }
}

$teacher = DB::table('teachers')
    ->where('schoolID', $schoolID)
    ->where('first_name', 'like', '%Asha%')
    ->first();
if (!$teacher) {
    $teacher = DB::table('teachers')->where('schoolID', $schoolID)->orderBy('id')->first();
}
if (!$teacher) {
    fwrite(STDERR, "No teacher for school {$schoolID}\n");
    exit(1);
}
$teacherID = (int) $teacher->id;

$exam = DB::table('examinations')
    ->where('schoolID', $schoolID)
    ->where('enter_result', 1)
    ->orderByDesc('examID')
    ->first();
if (!$exam) {
    fwrite(STDERR, "No examination with enter_result for school {$schoolID}\n");
    exit(1);
}
$examID = (int) $exam->examID;

$classSubjects = DB::table('class_subjects as cs')
    ->join('school_subjects as s', 'cs.subjectID', '=', 's.subjectID')
    ->where('cs.teacherID', $teacherID)
    ->where('cs.status', 'Active')
    ->orderBy('cs.class_subjectID')
    ->get([
        'cs.class_subjectID',
        'cs.subjectID',
        's.subject_name',
    ]);

if ($classSubjects->isEmpty()) {
    fwrite(STDERR, "No active subjects for teacher {$teacherID}\n");
    exit(1);
}

// Standard O-Level midterm format (100 marks, all compulsory)
$questionTemplate = [
    ['question_number' => 1, 'question_description' => 'Multiple Choice', 'marks' => 10, 'is_optional' => 0],
    ['question_number' => 2, 'question_description' => 'Matching Items', 'marks' => 10, 'is_optional' => 0],
    ['question_number' => 3, 'question_description' => 'Short Answers', 'marks' => 15, 'is_optional' => 0],
    ['question_number' => 4, 'question_description' => 'Structured Questions', 'marks' => 20, 'is_optional' => 0],
    ['question_number' => 5, 'question_description' => 'Essay / Extended Response', 'marks' => 25, 'is_optional' => 0],
    ['question_number' => 6, 'question_description' => 'Application / Problem Solving', 'marks' => 20, 'is_optional' => 0],
];

$placeholderPdf = 'exam_papers/demo_question_format.pdf';
$publicDir = public_path('exam_papers');
if (!is_dir($publicDir)) {
    @mkdir($publicDir, 0777, true);
}
$placeholderAbs = public_path($placeholderPdf);
if (!is_file($placeholderAbs)) {
    // Minimal valid-enough PDF bytes for placeholder path
    file_put_contents($placeholderAbs, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n");
}

echo "School {$schoolID} | Teacher {$teacherID} {$teacher->first_name} | Exam #{$examID} {$exam->exam_name}\n\n";

$createdPapers = 0;
$updatedPapers = 0;
$createdQuestions = 0;

DB::beginTransaction();
try {
    foreach ($classSubjects as $cs) {
        $csId = (int) $cs->class_subjectID;

        $paper = ExamPaper::where('examID', $examID)
            ->where('class_subjectID', $csId)
            ->whereNull('componentID')
            ->orderByDesc('exam_paperID')
            ->first();

        if (!$paper) {
            $paper = ExamPaper::create([
                'examID' => $examID,
                'class_subjectID' => $csId,
                'componentID' => null,
                'teacherID' => $teacherID,
                'file_path' => $placeholderPdf,
                'upload_type' => 'upload',
                'status' => 'approved',
                'current_approval_order' => 0,
                'approval_comment' => 'Demo sample question format',
            ]);
            $createdPapers++;
            echo "+ paper cs={$csId} {$cs->subject_name} → exam_paperID={$paper->exam_paperID}\n";
        } else {
            $paper->status = 'approved';
            $paper->teacherID = $teacherID;
            if (!$paper->file_path) {
                $paper->file_path = $placeholderPdf;
            }
            if (!$paper->approval_comment) {
                $paper->approval_comment = 'Demo sample question format';
            }
            $paper->save();
            $updatedPapers++;
            echo "~ paper cs={$csId} {$cs->subject_name} → exam_paperID={$paper->exam_paperID} (approved)\n";
        }

        $existingQ = ExamPaperQuestion::where('exam_paperID', $paper->exam_paperID)->count();
        if ($existingQ > 0) {
            echo "  skip questions (already {$existingQ})\n";
            continue;
        }

        foreach ($questionTemplate as $q) {
            ExamPaperQuestion::create([
                'exam_paperID' => $paper->exam_paperID,
                'question_number' => $q['question_number'],
                'is_optional' => $q['is_optional'],
                'optional_range_number' => null,
                'question_description' => $q['question_description'],
                'marks' => $q['marks'],
            ]);
            $createdQuestions++;
        }
        echo "  + 6 questions (100 marks)\n";
    }

    DB::commit();
} catch (Throwable $e) {
    DB::rollBack();
    fwrite(STDERR, 'Seed failed: '.$e->getMessage()."\n");
    exit(1);
}

$out = [
    'schoolID' => $schoolID,
    'teacherID' => $teacherID,
    'examID' => $examID,
    'exam_name' => $exam->exam_name,
    'subjects' => $classSubjects->count(),
    'created_papers' => $createdPapers,
    'updated_papers' => $updatedPapers,
    'created_questions' => $createdQuestions,
    'format' => $questionTemplate,
];
file_put_contents(__DIR__.'/question_formats_demo.json', json_encode($out, JSON_PRETTY_PRINT));

echo "\nDone.\n";
echo "Papers created: {$createdPapers}, updated: {$updatedPapers}, questions created: {$createdQuestions}\n";
echo "Open Add Results for a subject → select exam \"{$exam->exam_name}\" — question formats should load.\n";
