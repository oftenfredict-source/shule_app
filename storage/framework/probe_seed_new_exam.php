<?php

/**
 * Create a fresh Terminal Demo exam for school 18 (Asha) with enter_result ON,
 * approved papers + question formats — NO student results (teacher adds them).
 *
 * Run: php storage/framework/probe_seed_new_exam.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Examination;
use App\Models\ExamPaper;
use App\Models\ExamPaperQuestion;
use App\Models\TeacherResultAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

$ay = DB::table('academic_years')
    ->where('schoolID', $schoolID)
    ->where('is_current', 1)
    ->first();
if (!$ay) {
    $ay = DB::table('academic_years')->where('schoolID', $schoolID)->orderByDesc('year')->first();
}
if (!$ay) {
    fwrite(STDERR, "No academic year for school {$schoolID}\n");
    exit(1);
}
$academicYearID = (int) $ay->academic_yearID;
$year = (int) $ay->year;

$classSubjects = DB::table('class_subjects as cs')
    ->join('school_subjects as s', 'cs.subjectID', '=', 's.subjectID')
    ->join('subclasses as sc', 'cs.subclassID', '=', 'sc.subclassID')
    ->where('cs.teacherID', $teacherID)
    ->where('cs.status', 'Active')
    ->orderBy('cs.class_subjectID')
    ->get([
        'cs.class_subjectID',
        'cs.subjectID',
        'cs.classID',
        'cs.subclassID',
        's.subject_name',
        'sc.subclass_name',
    ]);

if ($classSubjects->isEmpty()) {
    fwrite(STDERR, "No active subjects for teacher {$teacherID}\n");
    exit(1);
}

$examName = 'Form One Terminal Demo 2026';

echo "School {$schoolID} | AY {$academicYearID} ({$year}) | Teacher {$teacherID} {$teacher->first_name}\n";
echo "Subjects: {$classSubjects->count()}\n\n";

DB::beginTransaction();
try {
    $exam = Examination::firstOrCreate(
        [
            'schoolID' => $schoolID,
            'exam_name' => $examName,
            'academic_yearID' => $academicYearID,
        ],
        [
            'exam_category' => 'school_exams',
            'exam_type' => 'school_wide_all_subjects',
            'term' => 'second_term',
            'year' => $year,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-12',
            'status' => 'awaiting_results',
            'approval_status' => 'Pending',
            'enter_result' => 1,
            'publish_result' => 0,
            'upload_paper' => 1,
            'use_paper_approval' => 0,
            'allow_no_format' => 0,
            'allow_no_paper' => 0,
            'student_shifting_status' => 'none',
            'created_by' => $teacherID,
        ]
    );

    $exam->update([
        'exam_category' => 'school_exams',
        'exam_type' => 'school_wide_all_subjects',
        'term' => 'second_term',
        'year' => $year,
        'start_date' => '2026-06-01',
        'end_date' => '2026-06-12',
        'status' => 'awaiting_results',
        'enter_result' => 1,
        'publish_result' => 0,
        'upload_paper' => 1,
        'use_paper_approval' => 0,
        'allow_no_format' => 0,
        'allow_no_paper' => 0,
        'academic_yearID' => $academicYearID,
    ]);

    $examID = (int) $exam->examID;
    echo "examID={$examID} \"{$exam->exam_name}\" enter_result=1\n\n";

    // Ensure school can add results
    if (Schema::hasColumn('schools', 'result_button_status')) {
        DB::table('schools')->where('schoolID', $schoolID)->update(['result_button_status' => 1]);
        echo "schools.result_button_status=1\n";
    }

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
        file_put_contents($placeholderAbs, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n");
    }

    $createdPapers = 0;
    $updatedPapers = 0;
    $createdQuestions = 0;
    $assignments = 0;

    $bySubclass = [];
    foreach ($classSubjects as $cs) {
        $bySubclass[(int) $cs->subclassID][] = $cs;
    }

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
                'approval_comment' => 'Demo sample question format (Terminal)',
            ]);
            $createdPapers++;
            echo "+ paper cs={$csId} {$cs->subject_name} ({$cs->subclass_name}) → #{$paper->exam_paperID}\n";
        } else {
            $paper->status = 'approved';
            $paper->teacherID = $teacherID;
            if (!$paper->file_path) {
                $paper->file_path = $placeholderPdf;
            }
            $paper->save();
            $updatedPapers++;
            echo "~ paper cs={$csId} {$cs->subject_name} → #{$paper->exam_paperID}\n";
        }

        $existingQ = ExamPaperQuestion::where('exam_paperID', $paper->exam_paperID)->count();
        if ($existingQ === 0) {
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
        } else {
            echo "  questions ok ({$existingQ})\n";
        }
    }

    // Teacher result assignments per subclass (Add Results menu / gates)
    if (class_exists(TeacherResultAssignment::class)) {
        foreach ($bySubclass as $subclassID => $rows) {
            $first = $rows[0];
            $subjectIds = array_values(array_unique(array_map(fn ($r) => (int) $r->subjectID, $rows)));
            TeacherResultAssignment::updateOrCreate(
                [
                    'schoolID' => $schoolID,
                    'teacherID' => $teacherID,
                    'subclassID' => $subclassID,
                    'examID' => $examID,
                ],
                [
                    'classID' => (int) $first->classID,
                    'subject_ids' => $subjectIds,
                    'status' => true,
                    'created_by' => $teacherID,
                ]
            );
            $assignments++;
            echo "assignment subclass={$subclassID} subjects=".count($subjectIds)."\n";
        }
    }

    // Do NOT seed results — teacher adds them via Add Results
    $existingResults = DB::table('results')->where('examID', $examID)->count();
    echo "\nExisting results for this exam: {$existingResults} (left untouched; add via app)\n";

    DB::commit();
} catch (Throwable $e) {
    DB::rollBack();
    fwrite(STDERR, 'Seed failed: '.$e->getMessage()."\n".$e->getTraceAsString()."\n");
    exit(1);
}

$out = [
    'schoolID' => $schoolID,
    'teacherID' => $teacherID,
    'teacher_name' => trim(($teacher->first_name ?? '').' '.($teacher->last_name ?? '')),
    'examID' => $examID,
    'exam_name' => $examName,
    'academic_yearID' => $academicYearID,
    'year' => $year,
    'term' => 'second_term',
    'enter_result' => 1,
    'subjects' => $classSubjects->count(),
    'created_papers' => $createdPapers,
    'updated_papers' => $updatedPapers,
    'created_questions' => $createdQuestions,
    'assignments' => $assignments,
    'note' => 'No student marks seeded — use Add Results in teacher app',
];
file_put_contents(__DIR__.'/new_exam_demo.json', json_encode($out, JSON_PRETTY_PRINT));

echo "\nDone.\n";
echo json_encode($out, JSON_PRETTY_PRINT)."\n";
echo "\nNext: teacher login → My Subjects → pick subject → Add Result → select \"{$examName}\"\n";
