<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ResultManagementController;
use App\Models\ClassModel;
use App\Models\ClassSubject;
use App\Models\Subclass;
use App\Models\Teacher;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

/**
 * Teacher My Class (web /AdmitedClasses → Manage / ClassMangement).
 *
 * GET /api/v1/teacher/my-class
 * GET /api/v1/teacher/my-class/manage/{subclassID}
 * GET /api/v1/teacher/my-class/manage?classID=&coordinator=true
 * GET /api/v1/teacher/my-class/results   (same filters/payload as /manageResults)
 */
class TeacherMyClassMobileApiController extends Controller
{
    /** GET /my-class — assigned streams or coordinator main classes */
    public function index(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $isCoordinatorView = $request->boolean('coordinator')
            || $request->get('coordinator') === 'true';

        $enrollmentService = app(StudentEnrollmentService::class);
        $academicYearLabel = $this->academicYearLabel((int) $schoolID);

        if ($isCoordinatorView) {
            $classes = ClassModel::query()
                ->where('teacherID', $teacherID)
                ->where('schoolID', $schoolID)
                ->orderBy('class_name')
                ->get()
                ->filter(function ($mainClass) {
                    return Subclass::where('classID', $mainClass->classID)
                        ->where('status', 'Active')
                        ->count() > 1;
                })
                ->map(function ($mainClass) use ($schoolID, $enrollmentService) {
                    $subclasses = Subclass::where('classID', $mainClass->classID)
                        ->where('status', 'Active')
                        ->orderBy('subclass_name')
                        ->get(['subclassID', 'subclass_name', 'stream_code'])
                        ->map(fn ($s) => [
                            'subclassID' => (int) $s->subclassID,
                            'subclass_name' => $s->subclass_name,
                            'stream_code' => $s->stream_code,
                        ])
                        ->values();

                    $studentCount = count($enrollmentService->studentIDsInClass(
                        (int) $mainClass->classID,
                        (int) $schoolID,
                        'Active'
                    ));

                    return [
                        'role' => 'coordinator',
                        'classID' => (int) $mainClass->classID,
                        'class_name' => $mainClass->class_name,
                        'description' => $mainClass->description ?? '',
                        'display_name' => $mainClass->class_name.' (Coordinator)',
                        'student_count' => $studentCount,
                        'subclasses_count' => $subclasses->count(),
                        'subclasses' => $subclasses,
                        'manage_endpoint' => 'GET /my-class/manage?classID='.$mainClass->classID.'&coordinator=true',
                    ];
                })
                ->values();

            return response()->json([
                'success' => true,
                'view' => 'coordinator',
                'academic_year_label' => $academicYearLabel,
                'classes' => $classes,
                'count' => $classes->count(),
                'message' => $classes->isEmpty()
                    ? 'No multi-stream coordinator classes'
                    : 'Select a class to manage',
                'next_step' => 'GET /my-class/manage?classID={classID}&coordinator=true',
            ]);
        }

        $subclasses = DB::table('subclasses')
            ->join('classes', 'subclasses.classID', '=', 'classes.classID')
            ->leftJoin('class_subjects', function ($join) {
                $join->on('subclasses.classID', '=', 'class_subjects.classID')
                    ->where('class_subjects.status', '=', 'Active');
            })
            ->where('subclasses.teacherID', $teacherID)
            ->where('classes.schoolID', $schoolID)
            ->select(
                'subclasses.subclassID',
                'subclasses.subclass_name',
                'subclasses.stream_code',
                'subclasses.teacherID',
                'classes.classID',
                'classes.class_name',
                'classes.description',
                DB::raw('COUNT(DISTINCT class_subjects.class_subjectID) as subject_count')
            )
            ->groupBy(
                'subclasses.subclassID',
                'subclasses.subclass_name',
                'subclasses.stream_code',
                'subclasses.teacherID',
                'classes.classID',
                'classes.class_name',
                'classes.description'
            )
            ->orderBy('classes.class_name')
            ->orderBy('subclasses.subclass_name')
            ->get()
            ->map(function ($subclass) use ($schoolID, $enrollmentService) {
                $subjects = ClassSubject::with(['subject', 'teacher'])
                    ->where('classID', $subclass->classID)
                    ->where('subclassID', $subclass->subclassID)
                    ->where('status', 'Active')
                    ->get()
                    ->map(function ($classSubject) {
                        return [
                            'subject_name' => $classSubject->subject->subject_name ?? 'N/A',
                            'subject_code' => $classSubject->subject->subject_code ?? null,
                            'teacher_name' => $classSubject->teacher
                                ? trim($classSubject->teacher->first_name.' '.$classSubject->teacher->last_name)
                                : 'Not Assigned',
                        ];
                    })
                    ->values();

                $studentCount = count($enrollmentService->studentIDsInSubclass(
                    (int) $subclass->subclassID,
                    (int) $schoolID,
                    'Active'
                ));

                $streamName = trim((string) $subclass->subclass_name);
                $displayName = $streamName === ''
                    ? $subclass->class_name
                    : trim($subclass->class_name.' '.$streamName);

                return [
                    'role' => 'class_teacher',
                    'subclassID' => (int) $subclass->subclassID,
                    'subclass_name' => $subclass->subclass_name,
                    'stream_code' => $subclass->stream_code,
                    'classID' => (int) $subclass->classID,
                    'class_name' => $subclass->class_name,
                    'description' => $subclass->description,
                    'display_name' => $displayName,
                    'student_count' => $studentCount,
                    'subject_count' => (int) $subclass->subject_count,
                    'subjects' => $subjects,
                    'manage_endpoint' => 'GET /my-class/manage/'.$subclass->subclassID,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'view' => 'class_teacher',
            'academic_year_label' => $academicYearLabel,
            'classes' => $subclasses,
            'count' => $subclasses->count(),
            'message' => $subclasses->isEmpty()
                ? 'No assigned class streams'
                : 'Select a class to manage',
            'next_step' => 'GET /my-class/manage/{subclassID}',
            'coordinator_view' => 'GET /my-class?coordinator=true',
        ]);
    }

    /**
     * GET /my-class/manage/{subclassID}
     * GET /my-class/manage?classID=&coordinator=true
     *
     * Class Management menu (same widgets as website ClassMangement).
     */
    public function manage(Request $request, $subclassID = null): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $isCoordinatorView = $request->boolean('coordinator')
            || $request->get('coordinator') === 'true';

        if ($isCoordinatorView) {
            $classID = (int) $request->input('classID', 0);
            if ($classID <= 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'classID is required for coordinator view',
                    'error_code' => 'class_required',
                ], 422);
            }

            $mainClass = ClassModel::where('classID', $classID)
                ->where('schoolID', $schoolID)
                ->where('teacherID', $teacherID)
                ->first();

            if (!$mainClass) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to this class',
                    'error_code' => 'forbidden_class',
                ], 403);
            }

            $subclassCount = Subclass::where('classID', $classID)
                ->where('status', 'Active')
                ->count();

            if ($subclassCount <= 1) {
                return response()->json([
                    'success' => false,
                    'error' => 'This class does not have multiple subclasses',
                    'error_code' => 'not_multi_stream',
                ], 422);
            }

            $teacher = Teacher::find($teacherID);
            $hasSignature = $teacher && !empty($teacher->signature);

            return response()->json([
                'success' => true,
                'role' => 'coordinator',
                'class' => [
                    'classID' => (int) $mainClass->classID,
                    'class_name' => $mainClass->class_name,
                    'display_name' => $mainClass->class_name.' (Coordinator)',
                    'subclasses_count' => $subclassCount,
                ],
                'title' => 'Class Management ('.$mainClass->class_name.' Coordinator)',
                'actions' => $this->actionsMenu(
                    role: 'coordinator',
                    subclassID: null,
                    classID: (int) $mainClass->classID,
                    hasSignature: (bool) $hasSignature,
                    schoolID: (int) $schoolID
                ),
                'signature' => [
                    'has_signature' => (bool) $hasSignature,
                    'signature_url' => $hasSignature
                        ? asset(ltrim((string) $teacher->signature, '/'))
                        : null,
                    'upload' => 'POST /signature',
                    'delete' => 'POST /signature/delete',
                ],
                'message' => 'Class management menu ready',
            ]);
        }

        $sid = (int) ($subclassID ?: $request->input('subclassID', 0));
        if ($sid <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'subclassID is required',
                'error_code' => 'subclass_required',
            ], 422);
        }

        $subclass = Subclass::with('class')->find($sid);
        if (!$subclass || (int) $subclass->teacherID !== (int) $teacherID) {
            return response()->json([
                'success' => false,
                'error' => 'Unauthorized access to this class',
                'error_code' => 'forbidden_subclass',
            ], 403);
        }

        if (!$subclass->class || (int) $subclass->class->schoolID !== (int) $schoolID) {
            return response()->json([
                'success' => false,
                'error' => 'Unauthorized access to this class',
                'error_code' => 'forbidden_school',
            ], 403);
        }

        $streamName = trim((string) $subclass->subclass_name);
        $displayName = $streamName === ''
            ? $subclass->class->class_name
            : trim($subclass->class->class_name.' '.$streamName);

        $teacher = Teacher::find($teacherID);
        $hasSignature = $teacher && !empty($teacher->signature);

        return response()->json([
            'success' => true,
            'role' => 'class_teacher',
            'class' => [
                'subclassID' => (int) $subclass->subclassID,
                'subclass_name' => $subclass->subclass_name,
                'stream_code' => $subclass->stream_code,
                'classID' => (int) $subclass->classID,
                'class_name' => $subclass->class->class_name,
                'display_name' => $displayName,
            ],
            'title' => 'Class Management ('.$displayName.')',
            'actions' => $this->actionsMenu(
                role: 'class_teacher',
                subclassID: (int) $subclass->subclassID,
                classID: (int) $subclass->classID,
                hasSignature: (bool) $hasSignature,
                schoolID: (int) $schoolID
            ),
            'signature' => [
                'has_signature' => (bool) $hasSignature,
                'signature_url' => $hasSignature
                    ? asset(ltrim((string) $teacher->signature, '/'))
                    : null,
                'upload' => 'POST /signature',
                'delete' => 'POST /signature/delete',
            ],
            'message' => 'Class management menu ready',
        ]);
    }

    /**
     * GET /my-class/results
     *
     * Same screen as website /manageResults (opened from Class Management → View Results).
     * Accepts either:
     *   - ?payload={base64 query string}  (exact website style)
     *   - plain query params: subclassID, class, subclass, examID, type, status, week, …
     */
    public function results(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        // Mirror website: decode payload into request filters before calling manageResults
        $payload = $request->get('payload');
        if (is_string($payload) && $payload !== '') {
            $decodedStr = base64_decode($payload, true);
            if ($decodedStr !== false) {
                parse_str($decodedStr, $decodedArray);
                if (is_array($decodedArray) && $decodedArray !== []) {
                    $request->merge($decodedArray);
                }
            }
        }

        // Class-teacher shortcut from Manage: only subclassID (same as website btoa('subclassID='+id))
        $subclassID = (int) $request->input('subclassID', $request->input('subclass', 0));
        $classID = (int) $request->input('classID', $request->input('class', 0));
        $isCoordinator = $request->boolean('coordinator')
            || $request->get('coordinator') === 'true';

        if (!$isCoordinator && $subclassID > 0) {
            $subclass = Subclass::with('class')->find($subclassID);
            if (!$subclass || (int) $subclass->teacherID !== (int) $teacherID) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to this class',
                    'error_code' => 'forbidden_subclass',
                ], 403);
            }
            if (!$request->filled('class') && $subclass->classID) {
                $request->merge(['class' => (string) $subclass->classID]);
            }
            if (!$request->filled('subclass')) {
                $request->merge(['subclass' => (string) $subclassID]);
            }
            if (!$request->filled('subclassID')) {
                $request->merge(['subclassID' => (string) $subclassID]);
            }
        }

        if ($isCoordinator && $classID > 0) {
            $mainClass = ClassModel::where('classID', $classID)
                ->where('schoolID', $schoolID)
                ->where('teacherID', $teacherID)
                ->first();
            if (!$mainClass) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to this class',
                    'error_code' => 'forbidden_class',
                ], 403);
            }
            $request->merge([
                'classID' => (string) $classID,
                'coordinator' => 'true',
            ]);
        }

        try {
            $result = app()->call(
                [app(ResultManagementController::class), 'index'],
                ['request' => $request]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if ($result instanceof \Illuminate\Http\RedirectResponse) {
            $msg = Session::get('error') ?: 'Unable to open class results';

            return response()->json([
                'success' => false,
                'error' => $msg,
                'error_code' => 'results_redirect',
            ], 422);
        }

        if (!$result instanceof View) {
            if ($result instanceof \Illuminate\Http\JsonResponse) {
                return $result;
            }

            return response()->json([
                'success' => false,
                'error' => 'Unexpected results response',
                'error_code' => 'unexpected_response',
            ], 500);
        }

        $d = $result->getData();
        $filters = $d['filters'] ?? [];
        $appliedSubclassID = (int) ($filters['subclass'] ?? $subclassID ?: 0);
        $appliedClassID = (int) ($filters['class'] ?? $classID ?: 0);
        $appliedExamID = $filters['examID'] ?? null;

        // Website-compatible payload the app can reuse / deep-link
        $payloadPairs = [
            'term' => (string) ($filters['term'] ?? ''),
            'year' => (string) ($filters['year'] ?? ''),
            'type' => (string) ($filters['type'] ?? 'exam'),
            'status' => (string) ($filters['status'] ?? 'Active'),
            'class' => (string) ($appliedClassID ?: ''),
            'subclass' => (string) ($appliedSubclassID ?: ''),
            'subclassID' => (string) ($appliedSubclassID ?: ''),
            'examID' => (string) ($appliedExamID ?? ''),
            'grade' => (string) $request->input('grade', ''),
            'gender' => (string) $request->input('gender', ''),
            'week' => (string) ($filters['week'] ?? 'all'),
            'subjectID' => (string) ($filters['subjectID'] ?? ''),
            'rank_by' => (string) ($filters['rank_by'] ?? 'average'),
            'result_format' => (string) ($filters['result_format'] ?? 'both'),
        ];
        if ($isCoordinator) {
            $payloadPairs['classID'] = (string) $appliedClassID;
            $payloadPairs['coordinator'] = 'true';
        }
        $payloadQuery = http_build_query($payloadPairs);
        $payloadB64 = base64_encode($payloadQuery);

        $availableExams = collect($d['availableExams'] ?? [])->map(function ($e) {
            if (is_array($e)) {
                return [
                    'examID' => (int) ($e['examID'] ?? 0),
                    'exam_name' => $e['exam_name'] ?? null,
                    'exam_category' => $e['exam_category'] ?? null,
                    'term' => $e['term'] ?? null,
                    'year' => $e['year'] ?? null,
                    'status' => $e['status'] ?? null,
                    'approval_status' => $e['approval_status'] ?? null,
                    'publish_result' => (int) ($e['publish_result'] ?? 0),
                ];
            }

            return [
                'examID' => (int) ($e->examID ?? 0),
                'exam_name' => $e->exam_name ?? null,
                'exam_category' => $e->exam_category ?? null,
                'term' => $e->term ?? null,
                'year' => $e->year ?? null,
                'status' => $e->status ?? null,
                'approval_status' => $e->approval_status ?? null,
                'publish_result' => (int) ($e->publish_result ?? 0),
            ];
        })->values();

        $students = collect($d['students'] ?? [])->map(function ($s) {
            if (is_array($s)) {
                return [
                    'studentID' => (int) ($s['studentID'] ?? 0),
                    'first_name' => $s['first_name'] ?? null,
                    'last_name' => $s['last_name'] ?? null,
                    'full_name' => $s['full_name'] ?? trim(($s['first_name'] ?? '').' '.($s['last_name'] ?? '')),
                    'admission_number' => $s['admission_number'] ?? null,
                    'gender' => $s['gender'] ?? null,
                    'class_name' => $s['class_name'] ?? null,
                    'subclass_name' => $s['subclass_name'] ?? null,
                    'enrollment_status' => $s['enrollment_status'] ?? null,
                ];
            }

            return [
                'studentID' => (int) ($s->studentID ?? 0),
                'first_name' => $s->first_name ?? null,
                'last_name' => $s->last_name ?? null,
                'full_name' => $s->full_name ?? trim(($s->first_name ?? '').' '.($s->last_name ?? '')),
                'admission_number' => $s->admission_number ?? null,
                'gender' => $s->gender ?? null,
                'class_name' => $s->class_name ?? ($s->class->class_name ?? null),
                'subclass_name' => $s->subclass_name ?? ($s->subclass->subclass_name ?? null),
                'enrollment_status' => $s->enrollment_status ?? null,
            ];
        })->values();

        // resultsData is keyed by studentID — keep website shape but ensure JSON-safe arrays
        $resultsData = $d['resultsData'] ?? [];
        if ($resultsData instanceof \Illuminate\Support\Collection) {
            $resultsData = $resultsData->toArray();
        }
        $resultsData = json_decode(json_encode($resultsData), true) ?: [];

        $openPayload = $appliedSubclassID > 0 && !$isCoordinator
            ? base64_encode('subclassID='.$appliedSubclassID)
            : ($isCoordinator && $appliedClassID > 0
                ? base64_encode('classID='.$appliedClassID.'&coordinator=true')
                : $payloadB64);

        return response()->json([
            'success' => true,
            'web_path' => '/manageResults?payload='.$payloadB64,
            'endpoint' => 'GET /my-class/results?payload='.$payloadB64,
            'open_from_manage' => 'GET /my-class/results?payload='.$openPayload,
            'payload' => $payloadB64,
            'payload_decoded' => $payloadPairs,
            'school_type' => $d['schoolType'] ?? null,
            'is_a_level_view' => (bool) ($d['isALevelView'] ?? false),
            'academic_year_label' => $d['academicYearLabel'] ?? null,
            'exam_status_message' => $d['examStatusMessage'] ?? null,
            'is_teacher_view' => (bool) ($d['isTeacherView'] ?? false),
            'is_coordinator_results_view' => (bool) ($d['isCoordinatorResultsView'] ?? false),
            'filters' => $filters,
            'available_exams' => $availableExams,
            'available_weeks' => $d['availableWeeks'] ?? [],
            'classes' => collect($d['classes'] ?? [])->map(function ($c) {
                if (is_array($c)) {
                    return [
                        'classID' => (int) ($c['classID'] ?? 0),
                        'class_name' => $c['class_name'] ?? null,
                    ];
                }

                return [
                    'classID' => (int) ($c->classID ?? 0),
                    'class_name' => $c->class_name ?? null,
                ];
            })->values(),
            'subclasses' => collect($d['subclasses'] ?? [])->map(function ($s) {
                if (is_array($s)) {
                    return [
                        'subclassID' => (int) ($s['subclassID'] ?? 0),
                        'subclass_name' => $s['subclass_name'] ?? null,
                        'classID' => (int) ($s['classID'] ?? 0),
                    ];
                }

                return [
                    'subclassID' => (int) ($s->subclassID ?? 0),
                    'subclass_name' => $s->subclass_name ?? null,
                    'classID' => (int) ($s->classID ?? 0),
                ];
            })->values(),
            'students' => $students,
            'students_count' => $students->count(),
            'results' => $resultsData,
            'has_results_data' => !empty($resultsData),
            'next_steps' => [
                'pick_exam' => 'GET /my-class/results?payload={base64} with examID set (or plain ?subclassID=&examID=&class=&type=exam&status=Active&week=all&rank_by=average&result_format=both)',
                'same_as_web' => 'http://{HOST}/manageResults?payload={base64}',
            ],
            'message' => !empty($resultsData)
                ? 'Class results ready'
                : (($d['examStatusMessage'] ?? null) ?: 'Select an exam (and filters) to load results'),
        ]);
    }

    /**
     * Same widget set as website ClassMangement.
     *
     * @return list<array<string,mixed>>
     */
    private function actionsMenu(string $role, ?int $subclassID, ?int $classID, bool $hasSignature, int $schoolID = 0): array
    {
        $isClassTeacher = $role === 'class_teacher' && $subclassID;
        $coordQs = $classID
            ? 'classID='.$classID.'&coordinator=true'
            : '';

        $actions = [];

        if ($isClassTeacher) {
            $actions[] = [
                'key' => 'quick_registration',
                'label' => 'Quick Registration',
                'description' => 'Register into this stream',
                'available' => true,
                'endpoints' => [
                    'register' => 'POST /my-class/quick-register',
                ],
                'body_hint' => [
                    'subclassID' => $subclassID,
                    'required' => ['first_name', 'last_name', 'gender'],
                ],
            ];
            $actions[] = [
                'key' => 'quick_template',
                'label' => 'Quick Template',
                'description' => 'Excel for this stream',
                'available' => true,
                'endpoints' => [
                    'download' => 'GET /my-class/quick-template?subclass_id='.$subclassID,
                ],
            ];
            $actions[] = [
                'key' => 'quick_import',
                'label' => 'Quick Import',
                'description' => 'Import & enroll here',
                'available' => true,
                'endpoints' => [
                    'import' => 'POST /my-class/quick-import',
                ],
                'body_hint' => [
                    'subclass_id' => $subclassID,
                    'file' => 'multipart excel',
                ],
            ];
            $actions[] = [
                'key' => 'enroll_student',
                'label' => 'Enroll Student',
                'description' => 'Enroll / manage class roster',
                'available' => true,
                'endpoints' => [
                    'hub' => 'GET /my-class/enroll/hub?subclassID='.$subclassID,
                    'candidates' => 'GET /my-class/enroll/candidates?subclassID='.$subclassID.'&unenrolled_only=1',
                    'enroll' => 'POST /my-class/enroll',
                    'enrolled' => 'GET /my-class/enroll/enrolled?subclassID='.$subclassID,
                    'remove' => 'POST /my-class/enroll/remove',
                ],
                'doc' => 'docs/TEACHER_MY_CLASS_ENROLL_API.md',
            ];
        }

        $studentsQs = $isClassTeacher
            ? 'subclassID='.$subclassID
            : $coordQs;

        $actions[] = [
            'key' => 'view_students',
            'label' => 'View Students',
            'description' => 'View all class students',
            'available' => true,
            'endpoints' => [
                'hub' => 'GET /my-class/students/hub?'.$studentsQs,
                'list' => 'GET /my-class/students?'.$studentsQs.'&enrollment_status=all',
                'list_active' => 'GET /my-class/students?'.$studentsQs.'&enrollment_status=Active&tab=active',
                'list_other' => 'GET /my-class/students?'.$studentsQs.'&enrollment_status=all&tab=other',
                'detail' => 'GET /my-class/students/detail/{studentID}',
                'edit' => 'GET /my-class/students/edit/{studentID}',
                'update' => 'POST /my-class/students/update',
                'delete' => 'DELETE /my-class/students/{studentID}',
                'fingerprint' => 'POST /my-class/students/fingerprint',
                'export_pdf' => 'GET /my-class/students/export/pdf?'.$studentsQs,
                'export_excel' => 'GET /my-class/students/export/excel?'.$studentsQs,
            ],
        ];

        $parentsQs = $isClassTeacher
            ? 'subclassID='.$subclassID
            : $coordQs;

        $actions[] = [
            'key' => 'view_parents',
            'label' => 'View Parents',
            'description' => 'Parents/Guardians for this class',
            'available' => true,
            'endpoints' => [
                'hub' => 'GET /my-class/parents/hub?'.$parentsQs,
                'list' => 'GET /my-class/parents?'.$parentsQs,
                'detail' => 'GET /my-class/parents/detail/{parentID}',
                'edit' => 'GET /my-class/parents/edit/{parentID}',
                'update' => 'POST /my-class/parents/update',
                'delete' => 'DELETE /my-class/parents/{parentID}',
                'export_pdf' => 'GET /my-class/parents/export/pdf?'.$parentsQs,
            ],
            'doc' => 'docs/TEACHER_MY_CLASS_PARENTS_API.md',
        ];

        // Same as website ClassMangement → View Results → /manageResults?payload=base64(...)
        if ($isClassTeacher) {
            $openPayload = base64_encode('subclassID='.$subclassID);
            $resultsEndpoint = 'GET /my-class/results?payload='.$openPayload;
            $resultsPlain = 'GET /my-class/results?subclassID='.$subclassID;
        } else {
            $openPayload = base64_encode('classID='.$classID.'&coordinator=true');
            $resultsEndpoint = 'GET /my-class/results?payload='.$openPayload;
            $resultsPlain = 'GET /my-class/results?'.$coordQs;
        }

        $actions[] = [
            'key' => 'view_results',
            'label' => 'View Results',
            'description' => 'View student results',
            'available' => true,
            'web_path' => '/manageResults?payload='.$openPayload,
            'endpoints' => [
                'hub' => $resultsEndpoint,
                'hub_plain' => $resultsPlain,
                'with_filters' => 'GET /my-class/results?payload={base64}',
            ],
            'payload' => $openPayload,
            'filter_params' => [
                'term', 'year', 'type', 'status', 'class', 'subclass', 'subclassID',
                'examID', 'grade', 'gender', 'week', 'subjectID', 'rank_by', 'result_format',
            ],
            'example_payload_decoded' => $isClassTeacher
                ? 'term=&year=2026&type=exam&status=Active&class='.$classID.'&subclass='.$subclassID.'&subclassID='.$subclassID.'&examID=&grade=&gender=&week=all&subjectID=&rank_by=average&result_format=both'
                : 'classID='.$classID.'&coordinator=true',
        ];

        $actions[] = [
            'key' => 'system_attendance',
            'label' => 'System Attendance',
            'description' => 'Manual attendance marking',
            'available' => true,
            'endpoints' => $isClassTeacher
                ? [
                    'overview' => 'GET /my-class/attendance/overview?subclassID='.$subclassID,
                    'get' => 'GET /my-class/attendance?subclassID='.$subclassID,
                    'save' => 'POST /my-class/attendance',
                    'update' => 'POST /my-class/attendance/update',
                    'delete' => 'DELETE /my-class/attendance/{attendanceID}',
                ]
                : [
                    'manage' => 'GET /my-class/attendance/manage?'.$coordQs,
                ],
        ];

        $actions[] = [
            'key' => 'fingerprint_attendance',
            'label' => 'Fingerprint Attendance',
            'description' => 'Live & report from Local Agent',
            'available' => true,
            'endpoints' => [
                'saved' => 'GET /my-class/fingerprint/saved',
                'report' => 'GET /my-class/fingerprint/report',
                'report_pdf' => 'GET /my-class/fingerprint/report-pdf',
            ],
            'query_hint' => $isClassTeacher
                ? ['subclassID' => $subclassID]
                : ['classID' => $classID, 'coordinator' => true],
        ];

        $smsEnabled = false;
        try {
            $smsEnabled = app(\App\Services\AttendanceSmsService::class)->isManualSendAllowed((int) $schoolID);
        } catch (\Throwable $e) {
            $smsEnabled = false;
        }

        $actions[] = [
            'key' => 'send_attendance_sms',
            'label' => 'Send Attendance SMS',
            'description' => $smsEnabled
                ? 'Notify parents by SMS'
                : 'Not allowed — Super Admin must enable Attendance SMS Schedule',
            'available' => $smsEnabled,
            'endpoints' => [
                'hub' => 'GET /my-class/attendance-sms/hub',
                'schedule_info' => 'GET /my-class/attendance-sms/schedule-info',
                'recipients' => 'GET /my-class/attendance-sms/recipients',
                'send' => 'POST /my-class/attendance-sms/send',
            ],
            'query_hint' => $isClassTeacher
                ? ['subclassID' => $subclassID]
                : ['classID' => $classID, 'coordinator' => true],
        ];

        $subjectsEndpoint = $isClassTeacher
            ? 'GET /my-class/subjects/'.$subclassID
            : 'GET /my-class/subjects/0?'.$coordQs;

        $actions[] = [
            'key' => 'subject_management',
            'label' => 'Subject Management',
            'description' => 'Manage class subjects',
            'available' => true,
            'endpoints' => [
                'list' => $subjectsEndpoint,
                'electors' => 'GET /my-class/subjects/electors/{classSubjectID}',
                'save_election' => 'POST /my-class/subjects/election',
                'deselect' => 'POST /my-class/subjects/deselect',
            ],
        ];

        $actions[] = [
            'key' => 'teacher_signature',
            'label' => 'Teacher Signature',
            'description' => $hasSignature
                ? 'Ready — View / Edit / Delete'
                : 'Add your signature for reports',
            'available' => true,
            'has_signature' => $hasSignature,
            'endpoints' => [
                'upload' => 'POST /signature',
                'delete' => 'POST /signature/delete',
            ],
        ];

        return $actions;
    }

    private function academicYearLabel(int $schoolID): string
    {
        try {
            $yearCtx = app(\App\Services\SelectedAcademicYearService::class)
                ->headerContext($schoolID);
            $label = collect($yearCtx['selected_year_ids'] ?? [])
                ->map(function ($id) use ($yearCtx) {
                    $y = ($yearCtx['years'] ?? collect())->firstWhere('academic_yearID', (int) $id);

                    return $y ? ($y->year_name ?? $y->year) : null;
                })
                ->filter()
                ->implode(' / ');

            return $label !== '' ? $label : 'Current / Active enrollments';
        } catch (\Throwable $e) {
            return 'Active enrollments';
        }
    }

    /** @return array{0:?int,1:?int,2:?JsonResponse} */
    private function auth(): array
    {
        $teacherID = (int) Session::get('teacherID');
        $schoolID = (int) Session::get('schoolID');
        $userType = Session::get('user_type');

        if ($userType !== 'Teacher' || !$teacherID || !$schoolID) {
            return [null, null, response()->json(['success' => false, 'error' => 'Unauthorized'], 401)];
        }

        return [$teacherID, $schoolID, null];
    }
}
