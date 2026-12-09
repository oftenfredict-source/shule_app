<?php

/**
 * Attach students to each of Asha's subjects (subject_electors)
 * and ensure her subjects exist on Form One streams that have students.
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ClassSubject;
use App\Models\SchoolSubject;
use App\Models\SubjectElector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;
$teacherID = 10001;
$academicYearID = 26;

$ashaSubjectNames = ['Mathematics', 'Kiswahili', 'English', 'Biology'];

$subjectIDs = SchoolSubject::where('schoolID', $schoolID)
    ->whereIn('subject_name', $ashaSubjectNames)
    ->pluck('subjectID', 'subject_name')
    ->map(fn ($id) => (int) $id)
    ->all();

if (count($subjectIDs) < 4) {
    echo "Missing school subjects for Asha. Run probe_seed_asha_teaching.php first.\n";
    exit(1);
}

// Streams with students
$streams = DB::table('student_enrollments as se')
    ->join('subclasses as sc', 'sc.subclassID', '=', 'se.subclassID')
    ->where('se.schoolID', $schoolID)
    ->where('se.academic_yearID', $academicYearID)
    ->where('se.status', 'Active')
    ->select('se.subclassID', 'sc.classID', 'sc.subclass_name', DB::raw('COUNT(*) as student_count'))
    ->groupBy('se.subclassID', 'sc.classID', 'sc.subclass_name')
    ->orderBy('sc.classID')
    ->orderBy('se.subclassID')
    ->get();

echo "streams_with_students=" . $streams->count() . "\n";

$classSubjectIDs = [];

DB::beginTransaction();
try {
    // Ensure Asha teaches her 4 subjects on every Form One stream (202, 203)
    // and Mathematics on Form Two / Form Three streams that have students.
    foreach ($streams as $stream) {
        $subclassID = (int) $stream->subclassID;
        $classID = (int) $stream->classID;

        $namesForStream = $ashaSubjectNames;
        // Keep Form Two/Three lighter: Math + English only if not Form One
        if ($classID !== 97) {
            $namesForStream = ['Mathematics', 'English'];
        }

        foreach ($namesForStream as $name) {
            $sid = $subjectIDs[$name];
            $cs = ClassSubject::firstOrCreate(
                [
                    'subclassID' => $subclassID,
                    'subjectID' => $sid,
                ],
                [
                    'classID' => $classID,
                    'teacherID' => $teacherID,
                    'status' => 'Active',
                    'student_status' => 'Required',
                ]
            );
            $cs->update([
                'classID' => $classID,
                'teacherID' => $teacherID,
                'status' => 'Active',
                'student_status' => 'Required',
            ]);
            $classSubjectIDs[] = (int) $cs->class_subjectID;
            echo "class_subject {$name} subclass={$subclassID} ({$stream->subclass_name}) cs={$cs->class_subjectID}\n";
        }
    }

    $classSubjectIDs = array_values(array_unique($classSubjectIDs));

    // Also include any existing Asha assignments not covered above
    $existing = ClassSubject::where('teacherID', $teacherID)->where('status', 'Active')->pluck('class_subjectID')->all();
    $classSubjectIDs = array_values(array_unique(array_merge($classSubjectIDs, array_map('intval', $existing))));

    // Link every Active student in the subclass to each class_subject
    $linked = 0;
    foreach ($classSubjectIDs as $csId) {
        $cs = ClassSubject::find($csId);
        if (!$cs || !(int) $cs->subclassID) {
            continue;
        }
        if ($cs->student_status !== 'Required') {
            $cs->update(['student_status' => 'Required']);
        }

        $studentIDs = DB::table('student_enrollments')
            ->where('schoolID', $schoolID)
            ->where('academic_yearID', $academicYearID)
            ->where('subclassID', (int) $cs->subclassID)
            ->where('status', 'Active')
            ->pluck('studentID')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach ($studentIDs as $studentID) {
            $created = SubjectElector::firstOrCreate(
                [
                    'studentID' => $studentID,
                    'classSubjectID' => $csId,
                ],
                []
            );
            if ($created->wasRecentlyCreated) {
                $linked++;
            }
        }

        $count = SubjectElector::where('classSubjectID', $csId)->count();
        $subj = SchoolSubject::find($cs->subjectID)?->subject_name ?? $cs->subjectID;
        echo "linked subject={$subj} subclass={$cs->subclassID} students={$count}\n";
    }

    DB::commit();
    echo "DONE new_elector_rows={$linked} asha_class_subjects=" . count($classSubjectIDs) . "\n";
} catch (Throwable $e) {
    DB::rollBack();
    echo "ERROR: {$e->getMessage()}\n{$e->getFile()}:{$e->getLine()}\n";
    exit(1);
}
