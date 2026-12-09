<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ManageClassessController;
use App\Http\Controllers\ManageStudentController;
use App\Models\ClassModel;
use App\Models\ParentModel;
use App\Models\Sponsor;
use App\Models\Student;
use App\Models\Subclass;
use App\Support\UserImageUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Class Management → View Students / Class Students.
 *
 * Web: /ClassMangement → View Students modal
 *   GET get_subclass_students/{subclassID}
 *   GET get_student_details/{id}, GET get_student/{id}
 *   POST update_student, DELETE delete_student/{id}
 *   POST send_student_to_fingerprint
 *
 * Mobile:
 *   GET  /api/v1/teacher/my-class/students/hub
 *   GET  /api/v1/teacher/my-class/students
 *   GET  /api/v1/teacher/my-class/students/{subclassID}   (compat list)
 *   GET  /api/v1/teacher/my-class/students/detail/{studentID}
 */
class TeacherMyClassStudentsMobileApiController extends Controller
{
    /**
     * GET /my-class/students/hub?subclassID=
     * GET /my-class/students/hub?classID=&coordinator=true
     */
    public function hub(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        $list = $this->fetchStudents($request, $scope, 'all');
        if ($list instanceof JsonResponse && $list->getStatusCode() >= 400) {
            return $list;
        }

        $payload = $list instanceof JsonResponse
            ? $list->getData(true)
            : $list;

        if (!($payload['success'] ?? false) && isset($payload['error'])) {
            return response()->json($payload, 422);
        }

        $students = collect($payload['students'] ?? []);
        $active = $students->where('enrollment_status', 'Active')->values();
        $other = $students->filter(fn ($s) => ($s['enrollment_status'] ?? '') !== 'Active')->values();

        $stats = $this->statsFromStudents($active);
        $qs = $this->scopeQuery($scope);

        return response()->json([
            'success' => true,
            'title' => 'Class Students',
            'class' => $scope['class'],
            'role' => $scope['role'],
            'academic_year_label' => $payload['academic_year_label'] ?? null,
            'tabs' => [
                'active' => [
                    'key' => 'active',
                    'label' => 'Active Enrolled',
                    'count' => $active->count(),
                    'endpoint' => 'GET /my-class/students?'.$qs.'&enrollment_status=Active&tab=active',
                ],
                'other' => [
                    'key' => 'other',
                    'label' => 'Other Enrollments',
                    'count' => $other->count(),
                    'endpoint' => 'GET /my-class/students?'.$qs.'&enrollment_status=all&tab=other',
                    'note' => 'Transferred, Completed, Dropped, Cancelled for the selected academic year',
                ],
            ],
            'statistics' => $stats,
            'filters' => [
                'enrollment_status' => ['Active', 'Transferred', 'Completed', 'Dropped', 'Cancelled', 'all'],
                'gender' => ['', 'Male', 'Female'],
                'subclassFilter' => $scope['role'] === 'coordinator'
                    ? ($scope['subclasses'] ?? [])
                    : null,
            ],
            'endpoints' => [
                'list' => 'GET /my-class/students?'.$qs.'&enrollment_status=all',
                'list_active' => 'GET /my-class/students?'.$qs.'&enrollment_status=Active',
                'detail' => 'GET /my-class/students/detail/{studentID}',
                'edit_form' => 'GET /my-class/students/edit/{studentID}',
                'update' => 'POST /my-class/students/update',
                'delete' => 'DELETE /my-class/students/{studentID}',
                'fingerprint' => 'POST /my-class/students/fingerprint',
                'export_pdf' => 'GET /my-class/students/export/pdf?'.$qs,
                'export_excel' => 'GET /my-class/students/export/excel?'.$qs,
            ],
            'students_preview' => $active->take(5)->values(),
            'message' => $active->isEmpty()
                ? ($payload['message'] ?? 'No active enrollments for selected year')
                : 'Class students hub ready',
        ]);
    }

    /**
     * GET /my-class/students?subclassID=&enrollment_status=all&tab=active|other
     * GET /my-class/students/{subclassID}
     */
    public function index(Request $request, $subclassID = null): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        if ($subclassID !== null && (int) $subclassID > 0 && !$request->filled('subclassID')) {
            $request->merge(['subclassID' => (int) $subclassID]);
        }

        [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        $enrollmentStatus = (string) $request->input('enrollment_status', 'all');
        $tab = strtolower((string) $request->input('tab', ''));

        // Website Class Students modal loads enrollment_status=all then splits tabs client-side
        $fetchStatus = in_array($enrollmentStatus, ['Active', 'Transferred', 'Completed', 'Dropped', 'Cancelled'], true)
            ? $enrollmentStatus
            : 'all';

        $raw = $this->fetchStudents($request, $scope, $fetchStatus);
        if ($raw instanceof JsonResponse && $raw->getStatusCode() >= 400) {
            return $raw;
        }

        $payload = $raw instanceof JsonResponse ? $raw->getData(true) : $raw;
        if (!($payload['success'] ?? true) && isset($payload['error'])) {
            $status = str_contains(strtolower((string) $payload['error']), 'unauthorized') ? 403 : 422;

            return response()->json([
                'success' => false,
                'error' => $payload['error'],
                'error_code' => $payload['error_code'] ?? 'students_error',
            ], $status);
        }

        $students = collect($payload['students'] ?? [])
            ->map(fn ($s) => $this->formatStudentRow(is_array($s) ? $s : (array) $s))
            ->values();

        if ($request->filled('genderFilter') || $request->filled('gender')) {
            $gender = $request->input('genderFilter', $request->input('gender'));
            if (in_array($gender, ['Male', 'Female'], true)) {
                $students = $students->where('gender', $gender)->values();
            }
        }

        if ($scope['role'] === 'coordinator' && $request->filled('subclassFilter')) {
            $filterSid = (int) $request->input('subclassFilter');
            $students = $students->where('subclassID', $filterSid)->values();
        }

        $active = $students->where('enrollment_status', 'Active')->values();
        $other = $students->filter(fn ($s) => ($s['enrollment_status'] ?? '') !== 'Active')->values();

        if ($tab === 'active') {
            $list = $active;
            $listKey = 'active';
        } elseif ($tab === 'other') {
            $list = $other;
            $listKey = 'other';
        } elseif ($fetchStatus === 'Active') {
            $list = $active;
            $listKey = 'active';
        } else {
            $list = $students;
            $listKey = 'all';
        }

        $stats = $this->statsFromStudents($active);
        $qs = $this->scopeQuery($scope);

        return response()->json([
            'success' => true,
            'title' => 'Class Students',
            'class' => $scope['class'],
            'role' => $scope['role'],
            'tab' => $listKey,
            'enrollment_status' => $fetchStatus,
            'statistics' => $stats,
            'counts' => [
                'active' => $active->count(),
                'other' => $other->count(),
                'total_returned' => $list->count(),
            ],
            'students' => $list,
            'tabs' => [
                'active' => [
                    'label' => 'Active Enrolled',
                    'count' => $active->count(),
                    'endpoint' => 'GET /my-class/students?'.$qs.'&enrollment_status=Active&tab=active',
                ],
                'other' => [
                    'label' => 'Other Enrollments',
                    'count' => $other->count(),
                    'endpoint' => 'GET /my-class/students?'.$qs.'&enrollment_status=all&tab=other',
                ],
            ],
            'row_actions' => [
                'detail' => 'GET /my-class/students/detail/{studentID}',
                'edit' => 'GET /my-class/students/edit/{studentID}',
                'update' => 'POST /my-class/students/update',
                'delete' => 'DELETE /my-class/students/{studentID}',
                'fingerprint' => 'POST /my-class/students/fingerprint',
            ],
            'export' => [
                'pdf' => 'GET /my-class/students/export/pdf?'.$qs,
                'excel' => 'GET /my-class/students/export/excel?'.$qs,
                'note' => 'Website modal exports client-side from the loaded Active list; these endpoints use the server export with the same class/subclass filters.',
            ],
            'error_code' => $payload['error_code'] ?? null,
            'message' => $list->isEmpty()
                ? ($payload['message'] ?? 'No students found for selected filters')
                : 'Students retrieved successfully',
        ]);
    }

    /**
     * GET /my-class/students/detail/{studentID}
     *
     * Same View Student Details modal as Class Management (Particulars + Academic tabs).
     */
    public function detail(Request $request, int $studentID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        try {
            $result = app()->call(
                [app(ManageStudentController::class), 'get_student_details'],
                ['studentID' => $studentID]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if (!$result instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'error' => 'Unexpected student detail response',
            ], 500);
        }

        $payload = $result->getData(true);
        if (!($payload['success'] ?? false) || empty($payload['student'])) {
            return $result;
        }

        $s = $payload['student'];
        $health = $this->buildHealthSummary($s);

        // Academic years (same as website Academic Details year picker)
        $yearsPayload = ['years' => []];
        try {
            $yearsRes = app()->call(
                [app(ManageStudentController::class), 'get_student_academic_years'],
                ['studentID' => $studentID]
            );
            if ($yearsRes instanceof JsonResponse) {
                $yearsPayload = $yearsRes->getData(true) ?: $yearsPayload;
            }
        } catch (\Throwable $e) {
            // Non-fatal — particulars still return
        }

        $activeYear = collect($yearsPayload['years'] ?? [])->firstWhere('is_active', true)
            ?: collect($yearsPayload['years'] ?? [])->first();
        $activeYearId = $activeYear['academic_yearID'] ?? ($activeYear['academic_year_id'] ?? null);

        return response()->json([
            'success' => true,
            'title' => 'Student Details',
            'web_modal' => 'viewStudentModal',
            'tabs' => [
                'particulars' => [
                    'key' => 'particulars',
                    'label' => 'Student Particulars',
                    'endpoint' => 'GET /my-class/students/detail/'.$studentID,
                ],
                'academic' => [
                    'key' => 'academic',
                    'label' => 'Academic Details',
                    'endpoint' => 'GET /my-class/students/detail/'.$studentID.'/academic',
                    'note' => 'Year picker + Class / Results / Attendance / Payments / Debts widgets',
                ],
            ],
            'student' => [
                'studentID' => (int) ($s['studentID'] ?? $studentID),
                'admission_number' => $s['admission_number'] ?? null,
                'first_name' => $s['first_name'] ?? null,
                'middle_name' => $s['middle_name'] ?? null,
                'last_name' => $s['last_name'] ?? null,
                'full_name' => $s['full_name'] ?? null,
                'gender' => $s['gender'] ?? null,
                'date_of_birth' => $s['date_of_birth'] ?? null,
                'admission_date' => $s['admission_date'] ?? null,
                'address' => $s['address'] ?? null,
                'photo' => $s['photo'] ?? null,
                'photo_url' => $s['photo'] ?? null,
                'status' => $s['status'] ?? null,
                'class' => $s['class'] ?? null,
                'enrollmentID' => $s['enrollmentID'] ?? null,
                'enrollment_status' => $s['enrollment_status'] ?? null,
                'promotion_status' => $s['promotion_status'] ?? null,
                'enrollment_year_name' => $s['enrollment_year_name'] ?? null,
                'enrollment_academic_yearID' => $s['enrollment_academic_yearID'] ?? null,
                'birth_certificate_number' => $s['birth_certificate_number'] ?? null,
                'religion' => $s['religion'] ?? null,
                'nationality' => $s['nationality'] ?? null,
                'general_health_condition' => $s['general_health_condition'] ?? null,
                'has_disability' => (bool) ($s['has_disability'] ?? false),
                'disability_details' => $s['disability_details'] ?? null,
                'has_chronic_illness' => (bool) ($s['has_chronic_illness'] ?? false),
                'chronic_illness_details' => $s['chronic_illness_details'] ?? null,
                'is_disabled' => (bool) ($s['is_disabled'] ?? false),
                'has_epilepsy' => (bool) ($s['has_epilepsy'] ?? false),
                'has_allergies' => (bool) ($s['has_allergies'] ?? false),
                'allergies_details' => $s['allergies_details'] ?? null,
                'immunization_details' => $s['immunization_details'] ?? null,
                'emergency_contact_name' => $s['emergency_contact_name'] ?? null,
                'emergency_contact_relationship' => $s['emergency_contact_relationship'] ?? null,
                'emergency_contact_phone' => $s['emergency_contact_phone'] ?? null,
                'registering_officer_name' => $s['registering_officer_name'] ?? null,
                'registering_officer_title' => $s['registering_officer_title'] ?? null,
                'declaration_date' => $s['declaration_date'] ?? null,
                'sponsor_id' => $s['sponsor_id'] ?? null,
                'sponsor_name' => $s['sponsor_name'] ?? null,
                'sponsorship_percentage' => $s['sponsorship_percentage'] ?? null,
                'fingerprint_id' => $s['fingerprint_id'] ?? null,
                'sent_to_device' => (bool) ($s['sent_to_device'] ?? false),
                'device_sent_at' => $s['device_sent_at'] ?? null,
                'fingerprint_capture_count' => (int) ($s['fingerprint_capture_count'] ?? 0),
                'parent' => $s['parent'] ?? null,
            ],
            'health' => $health,
            'sections' => [
                [
                    'key' => 'header',
                    'label' => 'Identity',
                    'fields' => ['full_name', 'admission_number', 'photo_url', 'status', 'gender', 'date_of_birth', 'admission_date', 'class', 'address'],
                ],
                [
                    'key' => 'health',
                    'label' => 'Health',
                    'use' => 'health',
                ],
                [
                    'key' => 'parent',
                    'label' => 'Parent information',
                    'fields' => ['parent.full_name', 'parent.phone', 'parent.email', 'parent.occupation', 'parent.relationship'],
                ],
                [
                    'key' => 'emergency',
                    'label' => 'Emergency contact (next of kin)',
                    'fields' => ['emergency_contact_name', 'emergency_contact_relationship', 'emergency_contact_phone'],
                ],
                [
                    'key' => 'registration',
                    'label' => 'Registration information',
                    'fields' => ['registering_officer_name', 'registering_officer_title', 'declaration_date'],
                ],
                [
                    'key' => 'identity_extra',
                    'label' => 'Additional details',
                    'fields' => ['birth_certificate_number', 'religion', 'nationality', 'immunization_details', 'sponsor_name', 'sponsorship_percentage', 'fingerprint_id'],
                ],
                [
                    'key' => 'enrollment',
                    'label' => 'Current enrollment',
                    'fields' => ['enrollment_year_name', 'enrollment_status', 'promotion_status', 'class'],
                ],
            ],
            'academic' => $this->buildAcademicHubPayload($studentID, $yearsPayload['years'] ?? [], $activeYearId),
            'actions' => [
                'edit' => 'GET /my-class/students/edit/'.$studentID,
                'update' => 'POST /my-class/students/update',
                'delete' => 'DELETE /my-class/students/'.$studentID,
                'fingerprint' => 'POST /my-class/students/fingerprint',
            ],
            'message' => 'Student details ready — show Particulars then Academic Details hub/widgets',
        ]);
    }

    /**
     * GET /my-class/students/detail/{studentID}/academic
     *
     * Academic Details tab hub (year picker + widget map). Same as website academic-pane.
     */
    public function academicHub(Request $request, int $studentID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        try {
            $yearsRes = app()->call(
                [app(ManageStudentController::class), 'get_student_academic_years'],
                ['studentID' => $studentID]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $yearsRes = $e->getResponse();
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'error_code' => 'academic_error',
            ], 500);
        }

        if (!$yearsRes instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'error' => 'Unexpected academic years response',
            ], 500);
        }

        $yearsPayload = $yearsRes->getData(true) ?: [];
        if (!($yearsPayload['success'] ?? false)) {
            return $yearsRes;
        }

        $years = $yearsPayload['years'] ?? [];
        $requestedYearId = (int) ($request->input('academic_year_id') ?: $request->input('academic_yearID') ?: 0);
        $activeYear = null;
        if ($requestedYearId > 0) {
            $activeYear = collect($years)->firstWhere('academic_yearID', $requestedYearId)
                ?: collect($years)->firstWhere('academic_year_id', $requestedYearId);
        }
        if (!$activeYear) {
            $activeYear = collect($years)->firstWhere('is_active', true) ?: collect($years)->first();
        }
        $activeYearId = $activeYear['academic_yearID'] ?? ($activeYear['academic_year_id'] ?? null);

        $student = Student::where('studentID', $studentID)->where('schoolID', $schoolID)->first();
        $fullName = $student
            ? trim(implode(' ', array_filter([$student->first_name, $student->middle_name, $student->last_name])))
            : null;

        return response()->json([
            'success' => true,
            'title' => 'Academic Details',
            'studentID' => $studentID,
            'student_name' => $fullName,
            'web_tab' => 'academic-pane',
            'flow' => [
                '1. Pick academic year (selected_academic_year_id prefilled when Active)',
                '2. Open a widget: Class / Results / Attendance / Payments / Debts',
                '3. Results: terms → exams → exam-results OR term-report',
                '4. Pass year_status from the selected year (Active|Closed) — auto-filled if omitted',
            ],
            'academic' => $this->buildAcademicHubPayload($studentID, $years, $activeYearId),
            'message' => 'Academic Details hub ready',
        ]);
    }

    /** @param  array<string,mixed>  $s */
    private function buildHealthSummary(array $s): array
    {
        $conditions = [];
        $flag = static function ($v): bool {
            return $v === true || $v === 1 || $v === '1';
        };

        if ($flag($s['is_disabled'] ?? false)) {
            $conditions[] = ['code' => 'disabled', 'label' => 'Disabled', 'details' => $s['disability_details'] ?? null];
        }
        if ($flag($s['has_disability'] ?? false)) {
            $conditions[] = ['code' => 'disability', 'label' => 'Disability', 'details' => $s['disability_details'] ?? null];
        }
        if ($flag($s['has_epilepsy'] ?? false)) {
            $conditions[] = ['code' => 'epilepsy', 'label' => 'Epilepsy/Seizure Disorder', 'details' => null];
        }
        if ($flag($s['has_allergies'] ?? false)) {
            $conditions[] = ['code' => 'allergies', 'label' => 'Allergies', 'details' => $s['allergies_details'] ?? null];
        }
        if ($flag($s['has_chronic_illness'] ?? false)) {
            $conditions[] = ['code' => 'chronic_illness', 'label' => 'Chronic Illness', 'details' => $s['chronic_illness_details'] ?? null];
        }

        $general = trim((string) ($s['general_health_condition'] ?? ''));
        if ($general !== '' && strcasecmp($general, 'N/A') !== 0) {
            $lower = strtolower($general);
            $good = in_array($lower, ['good', 'excellent', 'fine', 'healthy'], true);
            if (!$good) {
                $conditions[] = ['code' => 'general', 'label' => 'General Health: '.$general, 'details' => null];
            }
        }

        $hasAlert = count($conditions) > 0;
        $isGoodHealth = !$hasAlert && (
            $general === ''
            || strcasecmp($general, 'N/A') === 0
            || in_array(strtolower($general), ['good', 'excellent', 'fine', 'healthy'], true)
        );

        return [
            'has_alert' => $hasAlert,
            'status' => $hasAlert ? 'alert' : 'good',
            'status_label' => $hasAlert ? 'HEALTH CONDITIONS ALERT' : 'HEALTH STATUS',
            'good_label' => $isGoodHealth
                ? (($general !== '' && strcasecmp($general, 'N/A') !== 0) ? $general : 'Good Health')
                : null,
            'conditions' => $conditions,
            'immunization_details' => ($s['immunization_details'] ?? null) && ($s['immunization_details'] !== 'N/A')
                ? $s['immunization_details']
                : null,
        ];
    }

    /**
     * Academic tab AJAX proxies (merge route studentID → student_id for web controllers).
     *
     * @return mixed
     */
    public function academic(Request $request, int $studentID)
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $action = (string) ($request->route()->defaults['academic'] ?? '');
        $map = [
            'years' => 'get_student_academic_years',
            'class' => 'get_student_classes_for_year',
            'subclasses' => 'get_student_subclasses_for_class',
            'terms' => 'get_student_terms_for_year',
            'exams' => 'get_exams_for_term',
            'exam-results' => 'get_student_exam_results',
            'term-report' => 'get_student_term_report',
            'attendance' => 'get_student_attendance',
            'payments' => 'get_student_payments_for_year',
            'debts' => 'get_student_debts_for_year',
            'results-pdf' => 'export_student_results_pdf',
            'attendance-pdf' => 'export_student_attendance_pdf',
            'attendance-excel' => 'export_student_attendance_excel',
        ];

        if (!isset($map[$action])) {
            return response()->json([
                'success' => false,
                'error' => 'Unknown academic action',
                'error_code' => 'unknown_academic_action',
            ], 404);
        }

        $this->normalizeAcademicRequest($request, $studentID, $schoolID);

        $method = $map[$action];

        try {
            if ($action === 'years') {
                $result = app()->call(
                    [app(ManageStudentController::class), $method],
                    ['studentID' => $studentID]
                );
            } else {
                $result = app()->call(
                    [app(ManageStudentController::class), $method],
                    ['request' => $request]
                );
            }
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'error_code' => 'academic_error',
            ], 500);
        }

        if ($result instanceof \Illuminate\Http\RedirectResponse) {
            return response()->json([
                'success' => false,
                'error' => Session::get('error') ?: 'Academic request failed',
            ], 422);
        }

        if ($result instanceof JsonResponse) {
            $payload = $result->getData(true);
            if (is_array($payload)) {
                $payload = $this->decorateAcademicPayload($action, $studentID, $request, $payload);
                return response()->json($payload, $result->getStatusCode());
            }
        }

        return $result;
    }

    /**
     * Alias query params used by the website Academic Details widgets.
     */
    private function normalizeAcademicRequest(Request $request, int $studentID, int $schoolID): void
    {
        if (!$request->filled('student_id')) {
            $request->merge(['student_id' => $studentID]);
        }
        if (!$request->filled('academic_year_id') && $request->filled('academic_yearID')) {
            $request->merge(['academic_year_id' => $request->input('academic_yearID')]);
        }
        if (!$request->filled('class_id') && $request->filled('classID')) {
            $request->merge(['class_id' => $request->input('classID')]);
        }
        // Website + docs use term_id; web controllers expect `term` (first_term|…).
        if (!$request->filled('term')) {
            $termAlias = $request->input('term_id', $request->input('termID'));
            if ($termAlias !== null && $termAlias !== '') {
                $request->merge(['term' => $termAlias]);
            }
        }
        if (!$request->filled('exam_id') && $request->filled('examID')) {
            $request->merge(['exam_id' => $request->input('examID')]);
        }

        $yearId = (int) $request->input('academic_year_id', 0);
        if ($yearId > 0 && !$request->filled('year_status')) {
            $year = \Illuminate\Support\Facades\DB::table('academic_years')
                ->where('academic_yearID', $yearId)
                ->where('schoolID', $schoolID)
                ->first();
            if ($year) {
                $request->merge(['year_status' => $year->status ?? 'Active']);
            }
        }
    }

    /**
     * @param  array<string,mixed>  $payload
     * @return array<string,mixed>
     */
    private function decorateAcademicPayload(string $action, int $studentID, Request $request, array $payload): array
    {
        if (!($payload['success'] ?? false)) {
            return $payload;
        }

        $payload['studentID'] = $studentID;
        $payload['widget'] = $action;
        $payload['academic_year_id'] = $request->input('academic_year_id');
        $payload['year_status'] = $request->input('year_status');

        $titles = [
            'years' => 'Academic Years',
            'class' => 'Class',
            'subclasses' => 'Streams',
            'terms' => 'Results — Terms',
            'exams' => 'Results — Exams',
            'exam-results' => 'Exam Results',
            'term-report' => 'Term Report',
            'attendance' => 'Attendance',
            'payments' => 'Payments',
            'debts' => 'Debts (Madeni)',
        ];
        $payload['title'] = $titles[$action] ?? 'Academic Details';

        if ($action === 'class') {
            $yearId = (int) $request->input('academic_year_id', 0);
            $classes = [];
            foreach ($payload['classes'] ?? [] as $cls) {
                $classId = (int) ($cls['class_id'] ?? 0);
                $classes[] = array_merge($cls, [
                    'subclasses_endpoint' => $classId > 0
                        ? 'GET /my-class/students/detail/'.$studentID.'/academic/subclasses?academic_year_id='.$yearId.'&class_id='.$classId
                        : null,
                ]);
            }
            $payload['classes'] = $classes;
            $payload['count'] = count($classes);
        } elseif ($action === 'terms') {
            $yearId = (int) $request->input('academic_year_id', 0);
            $terms = [];
            foreach ($payload['terms'] ?? [] as $term) {
                $termKey = (string) ($term['term'] ?? '');
                $terms[] = array_merge($term, [
                    'exams_endpoint' => $termKey !== ''
                        ? 'GET /my-class/students/detail/'.$studentID.'/academic/exams?academic_year_id='.$yearId.'&term='.$termKey
                        : null,
                    'term_report_endpoint' => $termKey !== ''
                        ? 'GET /my-class/students/detail/'.$studentID.'/academic/term-report?academic_year_id='.$yearId.'&term='.$termKey
                        : null,
                ]);
            }
            $payload['terms'] = $terms;
            $payload['count'] = count($terms);
            $payload['next'] = 'Pick a term, then load exams or term-report';
        } elseif ($action === 'exams') {
            $yearId = (int) $request->input('academic_year_id', 0);
            $term = (string) $request->input('term', '');
            $exams = [];
            foreach ($payload['exams'] ?? [] as $exam) {
                $examId = (int) ($exam['exam_id'] ?? 0);
                $exams[] = array_merge($exam, [
                    'results_endpoint' => $examId > 0
                        ? 'GET /my-class/students/detail/'.$studentID.'/academic/exam-results?academic_year_id='.$yearId.'&exam_id='.$examId.($term !== '' ? '&term='.$term : '')
                        : null,
                ]);
            }
            $payload['exams'] = $exams;
            $payload['count'] = count($exams);
            $payload['term'] = $term !== '' ? $term : null;
        } elseif ($action === 'attendance') {
            $payload['count'] = count($payload['attendance'] ?? []);
            $payload['filters'] = [
                'from_date' => 'optional YYYY-MM-DD',
                'to_date' => 'optional YYYY-MM-DD',
                'month' => 'optional YYYY-MM',
            ];
        } elseif ($action === 'payments') {
            $payload['count'] = count($payload['payments'] ?? []);
        } elseif ($action === 'debts') {
            $payload['count'] = count($payload['debts'] ?? []);
        } elseif ($action === 'exam-results') {
            $payload['count'] = count($payload['results'] ?? []);
        } elseif ($action === 'years') {
            $payload['count'] = count($payload['years'] ?? []);
            $payload['hub'] = 'GET /my-class/students/detail/'.$studentID.'/academic';
        }

        return $payload;
    }

    /**
     * @param  array<int,array<string,mixed>>  $years
     * @return array<string,mixed>
     */
    private function buildAcademicHubPayload(int $studentID, array $years, $activeYearId): array
    {
        $base = '/my-class/students/detail/'.$studentID.'/academic';
        $yearQ = 'academic_year_id={id}';

        return [
            'hub' => 'GET '.$base,
            'years' => $years,
            'selected_academic_year_id' => $activeYearId,
            'year_query' => $yearQ.'&year_status={Active|Closed}',
            'widgets' => [
                [
                    'key' => 'class',
                    'label' => 'Class',
                    'endpoint' => 'GET '.$base.'/class?'.$yearQ,
                    'then' => 'GET '.$base.'/subclasses?'.$yearQ.'&class_id={class_id}',
                ],
                [
                    'key' => 'results',
                    'label' => 'Results',
                    'steps' => [
                        'GET '.$base.'/terms?'.$yearQ,
                        'GET '.$base.'/exams?'.$yearQ.'&term={first_term|second_term|third_term}',
                        'GET '.$base.'/exam-results?'.$yearQ.'&exam_id={exam_id}&term={term}',
                        'GET '.$base.'/term-report?'.$yearQ.'&term={term}',
                    ],
                    'endpoints' => [
                        'terms' => 'GET '.$base.'/terms?'.$yearQ,
                        'exams' => 'GET '.$base.'/exams?'.$yearQ.'&term={term}',
                        'exam_results' => 'GET '.$base.'/exam-results?'.$yearQ.'&exam_id={exam_id}&term={term}',
                        'term_report' => 'GET '.$base.'/term-report?'.$yearQ.'&term={term}',
                        'export_pdf' => 'GET '.$base.'/results-pdf',
                    ],
                ],
                [
                    'key' => 'attendance',
                    'label' => 'Attendance',
                    'endpoints' => [
                        'list' => 'GET '.$base.'/attendance?'.$yearQ,
                        'export_pdf' => 'GET '.$base.'/attendance-pdf',
                        'export_excel' => 'GET '.$base.'/attendance-excel',
                    ],
                    'optional_filters' => ['from_date', 'to_date', 'month'],
                ],
                [
                    'key' => 'payments',
                    'label' => 'Payments',
                    'endpoint' => 'GET '.$base.'/payments?'.$yearQ,
                ],
                [
                    'key' => 'debits',
                    'label' => 'Debts (Madeni)',
                    'endpoint' => 'GET '.$base.'/debts?'.$yearQ,
                ],
            ],
        ];
    }

    /**
     * GET /my-class/students/edit/{studentID}
     *
     * Full Edit Student form (same fields as Class Management modal).
     */
    public function edit(Request $request, int $studentID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        try {
            $result = app()->call(
                [app(ManageStudentController::class), 'get_student'],
                ['studentID' => $studentID]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if (!$result instanceof JsonResponse) {
            return response()->json([
                'success' => false,
                'error' => 'Unexpected edit response',
            ], 500);
        }

        $payload = $result->getData(true);
        if (!($payload['success'] ?? false) || empty($payload['student'])) {
            return $result;
        }

        $s = $payload['student'];
        $student = [
            'studentID' => (int) ($s['studentID'] ?? $studentID),
            'admission_number' => $s['admission_number'] ?? null,
            'first_name' => $s['first_name'] ?? null,
            'middle_name' => $s['middle_name'] ?? null,
            'last_name' => $s['last_name'] ?? null,
            'gender' => $s['gender'] ?? null,
            'date_of_birth' => $s['date_of_birth'] ?? null,
            'admission_date' => $s['admission_date'] ?? null,
            'status' => $s['status'] ?? 'Active',
            'parentID' => isset($s['parentID']) ? (int) $s['parentID'] : null,
            'parent_name' => $s['parent_name'] ?? null,
            'parent_phone' => $s['parent_phone'] ?? null,
            'subclassID' => isset($s['subclassID']) ? (int) $s['subclassID'] : null,
            'old_subclassID' => isset($s['old_subclassID']) ? (int) $s['old_subclassID'] : null,
            'address' => $s['address'] ?? null,
            'photo' => $s['photo'] ?? null,
            'photo_url' => $s['photo'] ?? null,
            'birth_certificate_number' => $s['birth_certificate_number'] ?? null,
            'religion' => $s['religion'] ?? null,
            'nationality' => $s['nationality'] ?? null,
            'general_health_condition' => $s['general_health_condition'] ?? null,
            'has_disability' => (bool) ($s['has_disability'] ?? false),
            'disability_details' => $s['disability_details'] ?? null,
            'has_chronic_illness' => (bool) ($s['has_chronic_illness'] ?? false),
            'chronic_illness_details' => $s['chronic_illness_details'] ?? null,
            'is_disabled' => (bool) ($s['is_disabled'] ?? false),
            'has_epilepsy' => (bool) ($s['has_epilepsy'] ?? false),
            'has_allergies' => (bool) ($s['has_allergies'] ?? false),
            'allergies_details' => $s['allergies_details'] ?? null,
            'immunization_details' => $s['immunization_details'] ?? null,
            'emergency_contact_name' => $s['emergency_contact_name'] ?? null,
            'emergency_contact_relationship' => $s['emergency_contact_relationship'] ?? null,
            'emergency_contact_phone' => $s['emergency_contact_phone'] ?? null,
            'declaration_date' => $s['declaration_date'] ?? null,
            'registering_officer_name' => $s['registering_officer_name'] ?? null,
            'registering_officer_title' => $s['registering_officer_title'] ?? null,
            'sponsor_id' => $s['sponsor_id'] ?? null,
            'sponsor_name' => $s['sponsor_name'] ?? null,
            'sponsorship_percentage' => $s['sponsorship_percentage'] ?? null,
        ];

        $parents = ParentModel::where('schoolID', $schoolID)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['parentID', 'first_name', 'last_name', 'phone'])
            ->map(fn ($p) => [
                'parentID' => (int) $p->parentID,
                'label' => trim(($p->first_name ?? '').' '.($p->last_name ?? '')).' ('.($p->phone ?? '').')',
                'first_name' => $p->first_name,
                'last_name' => $p->last_name,
                'phone' => $p->phone,
            ])
            ->values();

        $sponsors = Sponsor::where('schoolID', $schoolID)
            ->orderBy('sponsor_name')
            ->get(['sponsorID', 'sponsor_name'])
            ->map(fn ($sp) => [
                'sponsor_id' => (int) $sp->sponsorID,
                'sponsor_name' => $sp->sponsor_name,
            ])
            ->values();

        return response()->json([
            'success' => true,
            'title' => 'Edit Student',
            'student' => $student,
            'parents' => $parents,
            'sponsors' => $sponsors,
            'form_sections' => $this->editFormSections(),
            'update' => [
                'method' => 'POST',
                'endpoint' => '/my-class/students/update',
                'content_type' => 'multipart/form-data (required if uploading photo; JSON also accepted without photo)',
                'required' => ['studentID', 'first_name', 'last_name', 'gender', 'admission_number'],
                'checkbox_hint' => 'Send has_disability, has_chronic_illness, is_disabled, has_epilepsy, has_allergies as "1" or "0"',
                'photo' => 'optional file field `photo` — jpg/jpeg/png, max 10MB',
            ],
            'message' => 'Edit student form ready — render all form_sections fields',
        ]);
    }

    /**
     * GET /my-class/students/export/pdf?subclassID=
     * GET /my-class/students/export/excel?subclassID=
     */
    public function exportPdf(Request $request)
    {
        return $this->export($request, 'pdf');
    }

    public function exportExcel(Request $request)
    {
        return $this->export($request, 'excel');
    }

    /**
     * @return \Symfony\Component\HttpFoundation\Response|JsonResponse
     */
    private function export(Request $request, string $format)
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        // Same as website Class Students export: Active enrolled for this class/stream
        $status = (string) $request->input('status', 'Active');
        if ($status === '' || $status === 'all') {
            $status = 'Active';
        }

        $merge = [
            'status' => $status,
            'gender' => $request->input('gender', $request->input('genderFilter', '')),
            'health' => $request->input('health', ''),
        ];

        if ($scope['role'] === 'coordinator') {
            $merge['classID'] = (string) $scope['classID'];
            if ($request->filled('subclassFilter')) {
                $merge['subclassID'] = (string) $request->input('subclassFilter');
            }
        } else {
            $merge['subclassID'] = (string) $scope['subclassID'];
            $merge['classID'] = (string) ($scope['classID'] ?? '');
        }

        $request->merge($merge);

        $method = $format === 'excel' ? 'export_students_excel' : 'export_students_pdf';

        try {
            $result = app()->call(
                [app(ManageStudentController::class), $method],
                ['request' => $request]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        } catch (\Throwable $e) {
            \Log::error('my-class students export failed: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Export failed: '.$e->getMessage(),
                'error_code' => 'export_failed',
            ], 500);
        }

        if ($result instanceof \Illuminate\Http\RedirectResponse) {
            $msg = Session::get('error') ?: 'Export failed';

            return response()->json([
                'success' => false,
                'error' => $msg,
                'error_code' => 'export_failed',
            ], 422);
        }

        // Mobile clients need a real download body (avoid empty streamed responses)
        if ($result instanceof \Symfony\Component\HttpFoundation\StreamedResponse) {
            ob_start();
            $result->sendContent();
            $content = ob_get_clean();
            $headers = [];
            foreach ($result->headers->all() as $name => $values) {
                $headers[$name] = $values[0] ?? null;
            }
            $filename = 'students_export.'.$format;
            $disp = $result->headers->get('Content-Disposition');
            if (is_string($disp) && preg_match('/filename="?([^";]+)"?/i', $disp, $m)) {
                $filename = $m[1];
            }

            return response($content, 200, array_filter([
                'Content-Type' => $headers['content-type'] ?? ($format === 'excel'
                    ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                    : 'application/pdf'),
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]));
        }

        return $result;
    }

    /** @return list<array<string,mixed>> */
    private function editFormSections(): array
    {
        return [
            [
                'key' => 'basic',
                'label' => 'Basic information',
                'fields' => [
                    ['name' => 'studentID', 'label' => 'Student ID', 'type' => 'hidden', 'required' => true],
                    ['name' => 'first_name', 'label' => 'First Name', 'type' => 'text', 'required' => true],
                    ['name' => 'middle_name', 'label' => 'Middle Name', 'type' => 'text', 'required' => false],
                    ['name' => 'last_name', 'label' => 'Last Name', 'type' => 'text', 'required' => true],
                    ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'required' => true, 'options' => ['Male', 'Female']],
                    ['name' => 'admission_number', 'label' => 'Admission Number', 'type' => 'text', 'required' => true],
                    ['name' => 'date_of_birth', 'label' => 'Date of Birth', 'type' => 'date', 'required' => false],
                    ['name' => 'admission_date', 'label' => 'Admission Date', 'type' => 'date', 'required' => false],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => false, 'options' => ['Active', 'Transferred', 'Graduated', 'Inactive']],
                    ['name' => 'parentID', 'label' => 'Parent/Guardian', 'type' => 'select_parent', 'required' => false, 'options_from' => 'parents'],
                    ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'required' => false],
                ],
            ],
            [
                'key' => 'identity',
                'label' => 'Identity',
                'fields' => [
                    ['name' => 'birth_certificate_number', 'label' => 'Birth Certificate Number', 'type' => 'text', 'required' => false],
                    ['name' => 'religion', 'label' => 'Religion', 'type' => 'text', 'required' => false],
                    ['name' => 'nationality', 'label' => 'Nationality', 'type' => 'text', 'required' => false],
                    ['name' => 'general_health_condition', 'label' => 'General Health Condition', 'type' => 'text', 'required' => false],
                ],
            ],
            [
                'key' => 'health_flags',
                'label' => 'Health flags',
                'fields' => [
                    ['name' => 'has_disability', 'label' => 'Has Disability', 'type' => 'checkbox', 'required' => false, 'value_on' => '1', 'value_off' => '0'],
                    ['name' => 'has_chronic_illness', 'label' => 'Has Chronic Illness', 'type' => 'checkbox', 'required' => false, 'value_on' => '1', 'value_off' => '0'],
                    ['name' => 'is_disabled', 'label' => 'Disabled', 'type' => 'checkbox', 'required' => false, 'value_on' => '1', 'value_off' => '0'],
                    ['name' => 'has_epilepsy', 'label' => 'Epilepsy', 'type' => 'checkbox', 'required' => false, 'value_on' => '1', 'value_off' => '0'],
                    ['name' => 'has_allergies', 'label' => 'Allergies', 'type' => 'checkbox', 'required' => false, 'value_on' => '1', 'value_off' => '0'],
                ],
            ],
            [
                'key' => 'health_details',
                'label' => 'Health details',
                'fields' => [
                    ['name' => 'disability_details', 'label' => 'Disability Details', 'type' => 'textarea', 'required' => false],
                    ['name' => 'chronic_illness_details', 'label' => 'Chronic Illness Details', 'type' => 'textarea', 'required' => false],
                    ['name' => 'allergies_details', 'label' => 'Allergies Details', 'type' => 'textarea', 'required' => false],
                    ['name' => 'immunization_details', 'label' => 'Immunization Details', 'type' => 'textarea', 'required' => false],
                ],
            ],
            [
                'key' => 'emergency',
                'label' => 'Emergency contact',
                'fields' => [
                    ['name' => 'emergency_contact_name', 'label' => 'Emergency Contact Name', 'type' => 'text', 'required' => false],
                    ['name' => 'emergency_contact_relationship', 'label' => 'Emergency Relationship', 'type' => 'text', 'required' => false],
                    ['name' => 'emergency_contact_phone', 'label' => 'Emergency Phone', 'type' => 'text', 'required' => false],
                ],
            ],
            [
                'key' => 'official',
                'label' => 'Official / sponsorship',
                'fields' => [
                    ['name' => 'declaration_date', 'label' => 'Declaration Date', 'type' => 'date', 'required' => false],
                    ['name' => 'registering_officer_name', 'label' => 'Registering Officer Name', 'type' => 'text', 'required' => false],
                    ['name' => 'registering_officer_title', 'label' => 'Registering Officer Title', 'type' => 'text', 'required' => false],
                    ['name' => 'sponsor_id', 'label' => 'Sponsor', 'type' => 'select_sponsor', 'required' => false, 'options_from' => 'sponsors'],
                    ['name' => 'sponsorship_percentage', 'label' => 'Sponsorship Percentage', 'type' => 'number', 'required' => false, 'min' => 0, 'max' => 100],
                    ['name' => 'photo', 'label' => 'Update Photo', 'type' => 'file', 'required' => false, 'accept' => 'image/jpeg,image/png', 'max_mb' => 10],
                ],
            ],
        ];
    }

    /**
     * @return array{0:?array,1:?JsonResponse}
     */
    private function resolveScope(Request $request, int $teacherID, int $schoolID): array
    {
        $isCoordinator = $request->boolean('coordinator')
            || $request->get('coordinator') === 'true';

        if ($isCoordinator) {
            $classID = (int) $request->input('classID', 0);
            if ($classID <= 0) {
                return [null, response()->json([
                    'success' => false,
                    'error' => 'classID is required for coordinator view',
                    'error_code' => 'class_required',
                ], 422)];
            }

            $mainClass = ClassModel::where('classID', $classID)
                ->where('schoolID', $schoolID)
                ->where('teacherID', $teacherID)
                ->first();

            if (!$mainClass) {
                return [null, response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to this class',
                    'error_code' => 'forbidden_class',
                ], 403)];
            }

            $subclasses = Subclass::where('classID', $classID)
                ->where('status', 'Active')
                ->orderBy('subclass_name')
                ->get(['subclassID', 'subclass_name', 'stream_code'])
                ->map(fn ($s) => [
                    'subclassID' => (int) $s->subclassID,
                    'subclass_name' => $s->subclass_name,
                    'stream_code' => $s->stream_code,
                ])
                ->values()
                ->all();

            return [[
                'role' => 'coordinator',
                'classID' => $classID,
                'subclassID' => 0,
                'subclasses' => $subclasses,
                'class' => [
                    'classID' => $classID,
                    'class_name' => $mainClass->class_name,
                    'display_name' => $mainClass->class_name.' (Coordinator)',
                ],
            ], null];
        }

        $subclassID = (int) $request->input('subclassID', $request->route('subclassID') ?: 0);
        if ($subclassID <= 0) {
            return [null, response()->json([
                'success' => false,
                'error' => 'subclassID is required',
                'error_code' => 'subclass_required',
            ], 422)];
        }

        $subclass = Subclass::with('class')->find($subclassID);
        if (!$subclass || (int) $subclass->teacherID !== $teacherID) {
            // Subject teachers / permission holders are still allowed by get_subclass_students;
            // only hard-block wrong school here. Ownership soft-check for hub labels.
            if (!$subclass || !$subclass->class || (int) $subclass->class->schoolID !== $schoolID) {
                return [null, response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to this class',
                    'error_code' => 'forbidden_subclass',
                ], 403)];
            }
        }

        if (!$subclass->class || (int) $subclass->class->schoolID !== $schoolID) {
            return [null, response()->json([
                'success' => false,
                'error' => 'Unauthorized access to this class',
                'error_code' => 'forbidden_school',
            ], 403)];
        }

        $stream = trim((string) $subclass->subclass_name);
        $display = $stream === ''
            ? $subclass->class->class_name
            : trim($subclass->class->class_name.' '.$stream);

        return [[
            'role' => 'class_teacher',
            'classID' => (int) $subclass->classID,
            'subclassID' => (int) $subclass->subclassID,
            'subclasses' => null,
            'class' => [
                'subclassID' => (int) $subclass->subclassID,
                'subclass_name' => $subclass->subclass_name,
                'classID' => (int) $subclass->classID,
                'class_name' => $subclass->class->class_name,
                'display_name' => $display,
            ],
        ], null];
    }

    /**
     * @param  array<string,mixed>  $scope
     * @return JsonResponse|array<string,mixed>
     */
    private function fetchStudents(Request $request, array $scope, string $enrollmentStatus)
    {
        $req = Request::create(
            $request->url(),
            'GET',
            array_filter([
                'enrollment_status' => $enrollmentStatus,
                'coordinator' => $scope['role'] === 'coordinator' ? 'true' : null,
                'classID' => $scope['role'] === 'coordinator' ? $scope['classID'] : null,
                'subclassFilter' => $request->input('subclassFilter'),
                'genderFilter' => $request->input('genderFilter', $request->input('gender')),
                'attendance_date' => $request->input('attendance_date'),
            ], fn ($v) => $v !== null && $v !== '')
        );
        $req->setUserResolver($request->getUserResolver());
        $req->headers->replace($request->headers->all());

        $pathSubclassID = $scope['role'] === 'coordinator' ? 0 : (int) $scope['subclassID'];

        try {
            $result = app()->call(
                [app(ManageClassessController::class), 'get_subclass_students'],
                ['request' => $req, 'subclassID' => $pathSubclassID]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if ($result instanceof JsonResponse) {
            return $result;
        }

        return response()->json([
            'success' => false,
            'error' => 'Unexpected students response',
        ], 500);
    }

    /** @param  array<string,mixed>  $s */
    private function formatStudentRow(array $s): array
    {
        $photo = $s['photo'] ?? null;
        $photoUrl = null;
        if ($photo) {
            try {
                $photoUrl = UserImageUrl::forGender($photo, $s['gender'] ?? null);
            } catch (\Throwable $e) {
                $photoUrl = asset(ltrim((string) $photo, '/'));
            }
        }

        $fullName = trim(implode(' ', array_filter([
            $s['first_name'] ?? null,
            $s['middle_name'] ?? null,
            $s['last_name'] ?? null,
        ])));

        return [
            'studentID' => (int) ($s['studentID'] ?? 0),
            'admission_number' => $s['admission_number'] ?? null,
            'first_name' => $s['first_name'] ?? null,
            'middle_name' => $s['middle_name'] ?? null,
            'last_name' => $s['last_name'] ?? null,
            'full_name' => $fullName !== '' ? $fullName : null,
            'gender' => $s['gender'] ?? null,
            'date_of_birth' => $s['date_of_birth'] ?? null,
            'admission_date' => $s['admission_date'] ?? null,
            'address' => $s['address'] ?? null,
            'status' => $s['status'] ?? null,
            'enrollment_status' => $s['enrollment_status'] ?? null,
            'enrollmentID' => $s['enrollmentID'] ?? null,
            'promotion_status' => $s['promotion_status'] ?? null,
            'enrollment_academic_year' => $s['enrollment_academic_year'] ?? null,
            'subclassID' => isset($s['subclassID']) ? (int) $s['subclassID'] : null,
            'class_name' => $s['class_name'] ?? null,
            'subclass_name' => $s['subclass_name'] ?? null,
            'subclass_display' => $s['subclass_display'] ?? null,
            'parent_name' => $s['parent_name'] ?? null,
            'parent_phone' => $s['parent_phone'] ?? null,
            'photo' => $photo,
            'photo_url' => $photoUrl,
            'has_health_issues' => (bool) ($s['has_health_issues'] ?? false),
            'is_disabled' => (bool) ($s['is_disabled'] ?? false),
            'has_epilepsy' => (bool) ($s['has_epilepsy'] ?? false),
            'has_allergies' => (bool) ($s['has_allergies'] ?? false),
            'allergies_details' => $s['allergies_details'] ?? null,
            'fingerprint_id' => $s['fingerprint_id'] ?? null,
            'sent_to_device' => (bool) ($s['sent_to_device'] ?? false),
            'device_sent_at' => $s['device_sent_at'] ?? null,
            'fingerprint_capture_count' => (int) ($s['fingerprint_capture_count'] ?? 0),
            'old_subclass_info' => $s['old_subclass_info'] ?? null,
            'student_grade' => $s['student_grade'] ?? null,
            'actions' => [
                'detail' => 'GET /my-class/students/detail/'.(int) ($s['studentID'] ?? 0),
                'edit' => 'GET /my-class/students/edit/'.(int) ($s['studentID'] ?? 0),
                'delete' => 'DELETE /my-class/students/'.(int) ($s['studentID'] ?? 0),
                'fingerprint' => 'POST /my-class/students/fingerprint',
            ],
        ];
    }

    /** @param  \Illuminate\Support\Collection<int,array<string,mixed>>  $students */
    private function statsFromStudents($students): array
    {
        return [
            'total_students' => $students->count(),
            'male_count' => $students->where('gender', 'Male')->count(),
            'female_count' => $students->where('gender', 'Female')->count(),
            'health_issues_count' => $students->filter(fn ($s) => !empty($s['has_health_issues']))->count(),
        ];
    }

    /** @param  array<string,mixed>  $scope */
    private function scopeQuery(array $scope): string
    {
        if ($scope['role'] === 'coordinator') {
            return 'classID='.$scope['classID'].'&coordinator=true';
        }

        return 'subclassID='.$scope['subclassID'];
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
