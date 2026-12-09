<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ClassSubject;
use App\Models\Examination;
use App\Models\Result;
use App\Models\TeacherResultAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;
$teacherID = 10001;
$academicYearID = 26;

$exam = Examination::where('schoolID', $schoolID)
    ->where('exam_name', 'Form One Midterm Demo 2026')
    ->orderByDesc('examID')
    ->first();

if (!$exam) {
    echo "exam missing\n";
    exit(1);
}

function gradeOf(int $marks): string
{
    if ($marks >= 81) return 'A';
    if ($marks >= 61) return 'B';
    if ($marks >= 41) return 'C';
    if ($marks >= 31) return 'D';
    return 'F';
}
function remarkOf(string $g): string
{
    return ['A' => 'Excellent', 'B' => 'Very Good', 'C' => 'Good', 'D' => 'Satisfactory', 'F' => 'Fail'][$g] ?? 'N/A';
}

$assignments = ClassSubject::where('teacherID', $teacherID)->where('status', 'Active')->get();
$created = 0;
$subjectIds = [];

foreach ($assignments as $cs) {
    $subjectIds[] = (int) $cs->subjectID;
    $enrollments = DB::table('student_enrollments')
        ->where('schoolID', $schoolID)
        ->where('academic_yearID', $academicYearID)
        ->where('subclassID', $cs->subclassID)
        ->where('status', 'Active')
        ->get();

    foreach ($enrollments as $enr) {
        $marks = random_int(45, 92);
        $grade = gradeOf($marks);
        $payload = [
            'subclassID' => (int) $cs->subclassID,
            'marks' => $marks,
            'grade' => $grade,
            'remark' => remarkOf($grade),
            'status' => 'allowed',
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('results', 'enrollmentID')) {
            $payload['enrollmentID'] = $enr->enrollmentID;
        }
        $row = Result::firstOrCreate(
            [
                'studentID' => $enr->studentID,
                'examID' => $exam->examID,
                'class_subjectID' => $cs->class_subjectID,
            ],
            array_merge($payload, ['created_at' => now()])
        );
        if ($row->wasRecentlyCreated) {
            $created++;
        }
    }
}

$subjectIds = array_values(array_unique($subjectIds));

// Broaden result assignment to Form One A (primary) with all Asha subjects
TeacherResultAssignment::updateOrCreate(
    [
        'schoolID' => $schoolID,
        'teacherID' => $teacherID,
        'subclassID' => 202,
        'examID' => (int) $exam->examID,
    ],
    [
        'classID' => 97,
        'subject_ids' => $subjectIds,
        'status' => true,
        'created_by' => $teacherID,
    ]
);

echo "new_results={$created} examID={$exam->examID} subjects=" . count($subjectIds) . "\n";
echo "DONE\n";
