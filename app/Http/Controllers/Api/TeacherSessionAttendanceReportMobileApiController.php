<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TeachersController;
use App\Models\ClassSubject;
use App\Models\ClassSessionTimetable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Session Attendance report from My Subjects
 * (web /teacherSubjects → Session Att — view by date / month).
 *
 * Collecting attendance is on My Sessions: docs/TEACHER_SESSIONS_API.md
 *
 * GET /api/v1/teacher/session-attendance/subjects
 * GET /api/v1/teacher/session-attendance?class_subjectID=&filter_type=date|month&...
 * GET /api/v1/teacher/subjects/{classSubjectID}/session-attendance
 */
class TeacherSessionAttendanceReportMobileApiController extends Controller
{
    /** GET /session-attendance/subjects */
    public function subjects(Request $request): JsonResponse
    {
        $teacherID = (int) Session::get('teacherID');
        $schoolID = (int) Session::get('schoolID');
        if (!$teacherID || !$schoolID) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        $definition = DB::table('session_timetable_definitions')
            ->where('schoolID', $schoolID)
            ->first();

        $sessionCounts = [];
        if ($definition) {
            $sessionCounts = ClassSessionTimetable::where('definitionID', $definition->definitionID)
                ->where(function ($q) use ($teacherID) {
                    $q->where('teacherID', $teacherID)
                        ->orWhereNull('teacherID');
                })
                ->selectRaw('class_subjectID, COUNT(*) as sessions_count')
                ->groupBy('class_subjectID')
                ->pluck('sessions_count', 'class_subjectID')
                ->map(fn ($n) => (int) $n)
                ->all();
        }

        $classSubjects = ClassSubject::with(['subject', 'class', 'subclass.class'])
            ->where('status', 'Active')
            ->where(function ($q) use ($teacherID) {
                $q->where('teacherID', $teacherID)
                    ->orWhereHas('componentTeachers', function ($cq) use ($teacherID) {
                        $cq->where('teacherID', $teacherID);
                    });
            })
            ->whereHas('subject', fn ($q) => $q->where('status', 'Active'))
            ->orderBy('class_subjectID')
            ->get()
            ->filter(fn ($cs) => $cs->subject !== null)
            ->values();

        $subjects = $classSubjects->map(function (ClassSubject $cs) use ($sessionCounts) {
            if ($cs->subclass && $cs->subclass->class) {
                $classLabel = $cs->subclass->class->class_name.' - '.$cs->subclass->subclass_name;
            } elseif ($cs->class) {
                $classLabel = $cs->class->class_name.' - All subclasses';
            } else {
                $classLabel = 'N/A';
            }

            return [
                'class_subjectID' => (int) $cs->class_subjectID,
                'subjectID' => (int) $cs->subjectID,
                'subject_name' => $cs->subject->subject_name ?? 'N/A',
                'subject_code' => $cs->subject->subject_code ?? '',
                'class_label' => $classLabel,
                'classID' => $cs->classID ? (int) $cs->classID : null,
                'subclassID' => $cs->subclassID ? (int) $cs->subclassID : null,
                'sessions_count' => (int) ($sessionCounts[(int) $cs->class_subjectID] ?? 0),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'subjects' => $subjects,
            'message' => $subjects->isEmpty()
                ? 'No teaching subjects assigned'
                : 'Select a subject to view session attendance',
        ]);
    }

    /**
     * GET /session-attendance?class_subjectID=&filter_type=date|month&attendance_date=|month=
     * GET /subjects/{classSubjectID}/session-attendance
     */
    public function report(Request $request, $classSubjectID = null): JsonResponse
    {
        $id = (int) ($classSubjectID
            ?: $request->input('class_subjectID')
            ?: $request->input('classSubjectID')
            ?: $request->route('classSubjectID')
            ?: 0);

        if ($id <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }

        $filterType = strtolower(trim((string) $request->input('filter_type', 'date')));
        if (!in_array($filterType, ['date', 'month'], true)) {
            return response()->json([
                'success' => false,
                'error' => 'filter_type must be date or month',
            ], 422);
        }

        $request->merge([
            'classSubjectID' => $id,
            'class_subjectID' => $id,
            'filter_type' => $filterType,
        ]);

        $raw = app()->call(
            [app(TeachersController::class), 'getSessionAttendanceData'],
            ['request' => $request]
        );

        if (!$raw instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load session attendance',
            ], 500);
        }

        return $raw;
    }
}
