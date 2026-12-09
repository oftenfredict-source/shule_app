<?php

/**
 * Seed teaching data for Asha Mwangi (TRANSPORT DEMO school).
 * Subjects, class assignments, scheme of work, exam + results, sessions, lesson plan.
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ClassSubject;
use App\Models\Examination;
use App\Models\LessonPlan;
use App\Models\Result;
use App\Models\SchemeOfWork;
use App\Models\SchemeOfWorkItem;
use App\Models\SchemeOfWorkLearningObjective;
use App\Models\SchoolSubject;
use App\Models\Teacher;
use App\Models\TeacherResultAssignment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$schoolID = 18;
$teacherID = 10001;
$academicYearID = 26;
$year = 2026;
$classID = 97;      // FORM ONE
$subclassID = 202;  // FORM ONE A (Asha is class teacher)

$teacher = Teacher::where('id', $teacherID)->where('schoolID', $schoolID)->first();
if (!$teacher) {
    echo "Asha teacher not found\n";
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

function remarkOf(string $grade): string
{
    return [
        'A' => 'Excellent',
        'B' => 'Very Good',
        'C' => 'Good',
        'D' => 'Satisfactory',
        'F' => 'Fail',
    ][$grade] ?? 'N/A';
}

DB::beginTransaction();
try {
    // ── 1. School subjects ───────────────────────────────────────────────
    $catalog = [
        ['Mathematics', 'MAT'],
        ['Kiswahili', 'KIS'],
        ['English', 'ENG'],
        ['Biology', 'BIO'],
        ['Civics', 'CIV'],
        ['Physics', 'PHY'],
        ['Chemistry', 'CHE'],
        ['Geography', 'GEO'],
        ['History', 'HIS'],
    ];

    $subjectIDs = [];
    foreach ($catalog as [$name, $code]) {
        $row = SchoolSubject::firstOrCreate(
            ['schoolID' => $schoolID, 'subject_name' => $name],
            ['subject_code' => $code, 'status' => 'Active']
        );
        if ($row->status !== 'Active') {
            $row->update(['status' => 'Active']);
        }
        $subjectIDs[$name] = (int) $row->subjectID;
    }
    echo "subjects=" . count($subjectIDs) . "\n";

    // Asha teaches these on FORM ONE A
    $ashaSubjects = ['Mathematics', 'Kiswahili', 'English', 'Biology'];

    // Other teachers for remaining subjects on same stream (optional fullness)
    $otherTeachers = Teacher::where('schoolID', $schoolID)
        ->where('status', 'Active')
        ->where('id', '!=', $teacherID)
        ->orderBy('id')
        ->pluck('id')
        ->all();

    // ── 2. Class subjects for FORM ONE A ─────────────────────────────────
    $ashaClassSubjectIDs = [];
    $allSubjectIdsForAssignment = [];
    $i = 0;
    foreach ($catalog as [$name]) {
        $sid = $subjectIDs[$name];
        $assignTo = in_array($name, $ashaSubjects, true)
            ? $teacherID
            : ($otherTeachers[$i % max(1, count($otherTeachers))] ?? $teacherID);
        if (!in_array($name, $ashaSubjects, true)) {
            $i++;
        }

        $cs = ClassSubject::firstOrCreate(
            [
                'subclassID' => $subclassID,
                'subjectID' => $sid,
            ],
            [
                'classID' => $classID,
                'teacherID' => $assignTo,
                'status' => 'Active',
                'student_status' => Schema::hasColumn('class_subjects', 'student_status') ? 'Required' : null,
            ]
        );
        // Ensure Asha owns her subjects even if row existed
        if (in_array($name, $ashaSubjects, true)) {
            $cs->update([
                'teacherID' => $teacherID,
                'classID' => $classID,
                'status' => 'Active',
            ]);
            $ashaClassSubjectIDs[$name] = (int) $cs->class_subjectID;
            $allSubjectIdsForAssignment[] = $sid;
        }
    }
    echo "asha_class_subjects=" . json_encode($ashaClassSubjectIDs) . "\n";

    // Also give Asha one subject on FORM TWO A for multi-class feel
    $formTwo = DB::table('subclasses')->where('classID', 98)->orderBy('subclassID')->first();
    if ($formTwo) {
        $cs2 = ClassSubject::firstOrCreate(
            [
                'subclassID' => (int) $formTwo->subclassID,
                'subjectID' => $subjectIDs['Mathematics'],
            ],
            [
                'classID' => 98,
                'teacherID' => $teacherID,
                'status' => 'Active',
                'student_status' => Schema::hasColumn('class_subjects', 'student_status') ? 'Required' : null,
            ]
        );
        $cs2->update(['teacherID' => $teacherID, 'status' => 'Active']);
        echo "asha_also_form2_math class_subjectID={$cs2->class_subjectID}\n";
    }

    // ── 3. Scheme of work (Mathematics + Kiswahili) ──────────────────────
    foreach (['Mathematics', 'Kiswahili'] as $subjName) {
        $csId = $ashaClassSubjectIDs[$subjName] ?? null;
        if (!$csId) {
            continue;
        }
        $scheme = SchemeOfWork::firstOrCreate(
            ['class_subjectID' => $csId, 'year' => $year],
            ['status' => 'Active', 'created_by' => $teacherID]
        );
        $scheme->update(['status' => 'Active', 'created_by' => $teacherID]);

        if ($scheme->learningObjectives()->count() === 0) {
            SchemeOfWorkLearningObjective::create([
                'scheme_of_workID' => $scheme->scheme_of_workID,
                'objective_text' => "Master core {$subjName} competences for Form One Term 1",
                'order' => 1,
            ]);
            SchemeOfWorkLearningObjective::create([
                'scheme_of_workID' => $scheme->scheme_of_workID,
                'objective_text' => "Apply {$subjName} skills in classroom and daily life",
                'order' => 2,
            ]);
        }

        if ($scheme->items()->count() === 0) {
            $weeks = [
                [1, 'January', 'Introduce foundational concepts', 'Class discussion and examples'],
                [2, 'January', 'Practice guided exercises', 'Pair work and board practice'],
                [3, 'February', 'Apply skills in short tasks', 'Group activities and quiz'],
                [4, 'February', 'Consolidate Term 1 topics', 'Revision and assessment'],
            ];
            foreach ($weeks as $idx => [$week, $month, $main, $activity]) {
                SchemeOfWorkItem::create([
                    'scheme_of_workID' => $scheme->scheme_of_workID,
                    'main_competence' => $main,
                    'specific_competences' => "{$subjName} week {$week} focus",
                    'learning_activities' => $activity,
                    'specific_activities' => $activity,
                    'month' => $month,
                    'week' => $week,
                    'number_of_periods' => 4,
                    'teaching_methods' => 'Discussion, demonstration, practice',
                    'teaching_resources' => 'Textbook, chalkboard, worksheets',
                    'assessment_tools' => 'Oral questions, short written test',
                    'references' => 'Form One syllabus',
                    'remarks' => 'Demo seed',
                    'row_order' => $idx + 1,
                ]);
            }
        }
        echo "scheme {$subjName} id={$scheme->scheme_of_workID}\n";
    }

    // ── 4. Examination ───────────────────────────────────────────────────
    $exam = Examination::firstOrCreate(
        [
            'schoolID' => $schoolID,
            'exam_name' => 'Form One Midterm Demo 2026',
            'academic_yearID' => $academicYearID,
        ],
        [
            'exam_category' => 'school_exams',
            'term' => 'first_term',
            'year' => $year,
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-10',
            'status' => 'awaiting_results',
            'enter_result' => 1,
            'publish_result' => 0,
            'student_shifting_status' => 'none',
            'created_by' => $teacherID,
        ]
    );
    $exam->update([
        'enter_result' => 1,
        'status' => 'awaiting_results',
        'term' => 'first_term',
        'year' => $year,
        'academic_yearID' => $academicYearID,
    ]);
    $examID = (int) $exam->examID;
    echo "examID={$examID}\n";

    // ── 5. Results for FORM ONE A students (Asha subjects) ───────────────
    $enrollments = DB::table('student_enrollments')
        ->where('schoolID', $schoolID)
        ->where('academic_yearID', $academicYearID)
        ->where('subclassID', $subclassID)
        ->where('status', 'Active')
        ->get();

    $resultsCount = 0;
    foreach ($enrollments as $enr) {
        foreach ($ashaClassSubjectIDs as $csId) {
            $marks = random_int(45, 92);
            $grade = gradeOf($marks);
            $payload = [
                'subclassID' => $subclassID,
                'marks' => $marks,
                'grade' => $grade,
                'remark' => remarkOf($grade),
                'status' => 'allowed',
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('results', 'enrollmentID')) {
                $payload['enrollmentID'] = $enr->enrollmentID;
            }
            Result::updateOrCreate(
                [
                    'studentID' => $enr->studentID,
                    'examID' => $examID,
                    'class_subjectID' => $csId,
                ],
                array_merge($payload, ['created_at' => now()])
            );
            $resultsCount++;
        }
    }
    echo "results={$resultsCount} students=" . $enrollments->count() . "\n";

    // ── 6. Teacher result assignment (Add Results menu) ──────────────────
    TeacherResultAssignment::updateOrCreate(
        [
            'schoolID' => $schoolID,
            'teacherID' => $teacherID,
            'subclassID' => $subclassID,
            'examID' => $examID,
        ],
        [
            'classID' => $classID,
            'subject_ids' => $allSubjectIdsForAssignment,
            'status' => true,
            'created_by' => $teacherID,
        ]
    );
    echo "result_assignment=ok\n";

    // ── 7. Sessions + lesson plan ────────────────────────────────────────
    $defId = DB::table('session_timetable_definitions')
        ->where('schoolID', $schoolID)
        ->value('definitionID');
    if (!$defId) {
        $defId = DB::table('session_timetable_definitions')->insertGetId([
            'schoolID' => $schoolID,
            'session_start_time' => '08:00:00',
            'session_end_time' => '15:00:00',
            'has_prepo' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $typeId = DB::table('session_types')
        ->where('definitionID', $defId)
        ->value('session_typeID');
    if (!$typeId) {
        $typePayload = [
            'definitionID' => $defId,
            'type' => 'single',
            'name' => 'Period',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('session_types', 'minutes')) {
            $typePayload['minutes'] = 40;
        }
        if (Schema::hasColumn('session_types', 'schoolID')) {
            $typePayload['schoolID'] = $schoolID;
        }
        $typeId = DB::table('session_types')->insertGetId($typePayload);
    }

    $mathCsId = $ashaClassSubjectIDs['Mathematics'];
    $mathSubjectId = $subjectIDs['Mathematics'];

    $sessions = [
        ['Monday', '08:00:00', '08:40:00'],
        ['Wednesday', '09:00:00', '09:40:00'],
        ['Friday', '10:00:00', '10:40:00'],
    ];
    $sessionIds = [];
    foreach ($sessions as [$day, $start, $end]) {
        $existing = DB::table('class_session_timetables')
            ->where('teacherID', $teacherID)
            ->where('day', $day)
            ->where('start_time', $start)
            ->where('end_time', $end)
            ->first();
        if ($existing) {
            DB::table('class_session_timetables')->where('session_timetableID', $existing->session_timetableID)->update([
                'schoolID' => $schoolID,
                'definitionID' => $defId,
                'subclassID' => $subclassID,
                'class_subjectID' => $mathCsId,
                'subjectID' => $mathSubjectId,
                'session_typeID' => $typeId,
                'updated_at' => now(),
            ]);
            $sessionIds[] = (int) $existing->session_timetableID;
        } else {
            $sessionIds[] = (int) DB::table('class_session_timetables')->insertGetId([
                'schoolID' => $schoolID,
                'definitionID' => $defId,
                'subclassID' => $subclassID,
                'class_subjectID' => $mathCsId,
                'subjectID' => $mathSubjectId,
                'teacherID' => $teacherID,
                'session_typeID' => $typeId,
                'day' => $day,
                'start_time' => $start,
                'end_time' => $end,
                'is_prepo' => 0,
                'notes' => 'Demo Mathematics period',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
    echo "sessions=" . json_encode($sessionIds) . "\n";

    // Lesson plan for next Monday Mathematics
    if (Schema::hasTable('lesson_plans') && $sessionIds) {
        $sessionId = $sessionIds[0];
        $lessonDate = Carbon::now()->next(Carbon::MONDAY)->toDateString();
        $lpData = [
            'schoolID' => $schoolID,
            'teacherID' => $teacherID,
            'session_timetableID' => $sessionId,
            'lesson_date' => $lessonDate,
            'lesson_time_start' => '08:00:00',
            'lesson_time_end' => '08:40:00',
            'subject' => 'Mathematics',
            'class_name' => 'FORM ONE A',
            'year' => $year,
            'main_competence' => 'Understand basic algebraic expressions',
            'specific_competence' => 'Simplify simple algebraic expressions',
            'main_activity' => 'Teacher demonstration and guided practice',
            'specific_activity' => 'Students solve 5 board examples',
            'teaching_learning_resources' => 'Textbook, chalkboard',
            'references' => 'Form One Mathematics syllabus',
            'status' => 'Draft',
            'updated_at' => now(),
        ];

        $exists = DB::table('lesson_plans')
            ->where('session_timetableID', $sessionId)
            ->whereDate('lesson_date', $lessonDate)
            ->first();
        if ($exists) {
            DB::table('lesson_plans')->where('lesson_planID', $exists->lesson_planID)->update($lpData);
            echo "lesson_plan=updated id={$exists->lesson_planID}\n";
        } else {
            $lpData['created_at'] = now();
            $id = DB::table('lesson_plans')->insertGetId($lpData);
            echo "lesson_plan={$id}\n";
        }
    }

    // Reset password for easy login again
    $user = DB::table('users')->where('name', $teacher->employee_number)->first();
    if ($user) {
        DB::table('users')->where('id', $user->id)->update([
            'password' => bcrypt('Teacher@1234'),
            'user_type' => 'Teacher',
            'updated_at' => now(),
        ]);
    }

    DB::commit();
    echo "DONE teacher={$teacher->first_name} {$teacher->last_name} username={$teacher->employee_number} password=Teacher@1234\n";
} catch (Throwable $e) {
    DB::rollBack();
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine() . "\n";
    exit(1);
}
