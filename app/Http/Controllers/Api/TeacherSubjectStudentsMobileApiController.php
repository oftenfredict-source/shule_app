<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TeachersController;
use App\Models\ClassSubject;
use App\Services\SelectedAcademicYearService;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Students under My Subjects (web /teacherSubjects → Students).
 *
 * GET /api/v1/teacher/subject-students/subjects
 * GET /api/v1/teacher/subject-students?class_subjectID=
 * GET /api/v1/teacher/subjects/{classSubjectID}/students  (existing + this formatter)
 */
class TeacherSubjectStudentsMobileApiController extends Controller
{
    /** GET /subject-students/subjects — picker */
    public function subjects(Request $request): JsonResponse
    {
        $teacherID = (int) Session::get('teacherID');
        $schoolID = (int) Session::get('schoolID');
        if (!$teacherID || !$schoolID) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        $yearIds = app(SelectedAcademicYearService::class)->selectedYearIds($schoolID);
        $enrollment = app(StudentEnrollmentService::class);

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

        $subjects = $classSubjects->map(function (ClassSubject $cs) use ($schoolID, $enrollment, $yearIds) {
            if ($cs->subclass && $cs->subclass->class) {
                $classLabel = $cs->subclass->class->class_name.' - '.$cs->subclass->subclass_name;
            } elseif ($cs->class) {
                $classLabel = $cs->class->class_name.' - All subclasses';
            } else {
                $classLabel = 'N/A';
            }

            $studentsCount = 0;
            if (!empty($yearIds)) {
                if ($cs->subclassID) {
                    $studentsCount = count($enrollment->studentIDsInSubclass(
                        (int) $cs->subclassID,
                        $schoolID,
                        'Active'
                    ));
                } elseif ($cs->classID) {
                    $studentsCount = count($enrollment->studentIDsInClass(
                        (int) $cs->classID,
                        $schoolID,
                        'Active'
                    ));
                }
            }

            return [
                'class_subjectID' => (int) $cs->class_subjectID,
                'subjectID' => (int) $cs->subjectID,
                'subject_name' => $cs->subject->subject_name ?? 'N/A',
                'subject_code' => $cs->subject->subject_code ?? '',
                'class_label' => $classLabel,
                'classID' => $cs->classID ? (int) $cs->classID : null,
                'subclassID' => $cs->subclassID ? (int) $cs->subclassID : null,
                'student_status' => $cs->student_status ?? 'Required',
                'is_optional' => strtolower((string) ($cs->student_status ?? '')) === 'optional',
                'students_count' => $studentsCount,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'subjects' => $subjects,
            'message' => $subjects->isEmpty()
                ? 'No teaching subjects assigned'
                : 'Select a subject to view students',
        ]);
    }

    /**
     * GET /subject-students?class_subjectID=
     * GET /subjects/{classSubjectID}/students
     *
     * Same business rules as web get_subject_students (enrollments, optional electors, exam numbers).
     */
    public function index(Request $request, $classSubjectID = null): JsonResponse
    {
        $id = (int) ($classSubjectID ?: $request->input('class_subjectID') ?: $request->route('classSubjectID') ?: 0);
        if ($id <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }

        $raw = app()->call(
            [app(TeachersController::class), 'getSubjectStudents'],
            ['classSubjectID' => $id]
        );

        if (!$raw instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load students',
            ], 500);
        }

        $payload = $raw->getData(true);
        $status = $raw->getStatusCode();

        if ($status >= 400) {
            return response()->json([
                'success' => false,
                'error' => $payload['error'] ?? ($payload['message'] ?? 'Failed to load students'),
                'error_code' => $payload['error_code'] ?? null,
                'students' => $payload['students'] ?? [],
                'active_enrollment_count' => $payload['active_enrollment_count'] ?? 0,
            ], $status);
        }

        $cs = $payload['class_subject'] ?? null;
        $subjectName = is_array($cs)
            ? ($cs['subject']['subject_name'] ?? ($cs['subject_name'] ?? 'Subject'))
            : (is_object($cs) ? (optional($cs->subject)->subject_name ?? 'Subject') : 'Subject');

        $classSubjectIDOut = is_array($cs)
            ? (int) ($cs['class_subjectID'] ?? $id)
            : (is_object($cs) ? (int) ($cs->class_subjectID ?? $id) : $id);

        $subjectID = is_array($cs)
            ? (int) ($cs['subjectID'] ?? 0)
            : (is_object($cs) ? (int) ($cs->subjectID ?? 0) : 0);

        $students = collect($payload['students'] ?? [])->map(function ($student) {
            $s = is_array($student) ? $student : (array) json_decode(json_encode($student), true);

            $subclass = $s['subclass'] ?? null;
            $className = null;
            $subclassName = null;
            if (is_array($subclass)) {
                $subclassName = $subclass['subclass_name'] ?? null;
                $className = $subclass['class']['class_name'] ?? null;
            }

            $photoFile = $s['photo'] ?? null;
            $gender = $s['gender'] ?? null;
            $baseUrl = rtrim(asset(''), '/').'/';
            $photoUrl = $photoFile
                ? $baseUrl.'userImages/'.$photoFile
                : ($gender === 'Female'
                    ? $baseUrl.'images/female.png'
                    : $baseUrl.'images/male.png');

            $fullName = trim(implode(' ', array_filter([
                $s['first_name'] ?? '',
                $s['middle_name'] ?? '',
                $s['last_name'] ?? '',
            ])));

            $dob = $s['date_of_birth'] ?? null;
            if (is_array($dob) && isset($dob['date'])) {
                $dob = substr((string) $dob['date'], 0, 10);
            } elseif (is_string($dob) && strlen($dob) >= 10) {
                $dob = substr($dob, 0, 10);
            }

            $isDisabled = (int) ($s['is_disabled'] ?? 0) === 1;
            $hasEpilepsy = (int) ($s['has_epilepsy'] ?? 0) === 1;
            $hasAllergies = (int) ($s['has_allergies'] ?? 0) === 1;

            return [
                'studentID' => (int) ($s['studentID'] ?? 0),
                'admission_number' => $s['admission_number'] ?? null,
                'examination_number' => $s['examination_number'] ?? null,
                'first_name' => $s['first_name'] ?? '',
                'middle_name' => $s['middle_name'] ?? '',
                'last_name' => $s['last_name'] ?? '',
                'full_name' => $fullName,
                'gender' => $gender,
                'date_of_birth' => $dob,
                'photo' => $photoUrl,
                'photo_filename' => $photoFile,
                'subclassID' => isset($s['subclassID']) ? (int) $s['subclassID'] : null,
                'subclass_name' => $subclassName,
                'class_name' => $className,
                'class_label' => trim(($className ?: '').($subclassName ? ' - '.$subclassName : '')),
                'enrollmentID' => isset($s['enrollmentID']) ? (int) $s['enrollmentID'] : null,
                'enrollment_status' => $s['enrollment_status'] ?? null,
                'can_enter_result' => (bool) ($s['can_enter_result'] ?? false),
                'has_health_condition' => $isDisabled || $hasEpilepsy || $hasAllergies,
                'is_disabled' => $isDisabled,
                'has_epilepsy' => $hasEpilepsy,
                'has_allergies' => $hasAllergies,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'class_subjectID' => $classSubjectIDOut,
            'subjectID' => $subjectID ?: null,
            'subject_name' => $subjectName,
            'active_enrollment_count' => (int) ($payload['active_enrollment_count'] ?? $students->where('can_enter_result', true)->count()),
            'total_students' => $students->count(),
            'enrollment_scope' => $payload['enrollment_scope'] ?? 'header_year_active_editable',
            'students' => $students,
            'message' => 'Students retrieved successfully',
        ]);
    }
}
