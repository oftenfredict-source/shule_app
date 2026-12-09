<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\QuickStudentController;
use App\Models\Subclass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Class Management → Enroll Student modal.
 *
 * Web: Enroll Student / Enrolled tabs
 *   GET  quick_enroll_students_list
 *   POST quick_enroll_students
 *   GET  quick_enrolled_students_list
 *   POST quick_remove_enrollment
 *
 * Mobile (class-teacher locked stream):
 *   GET  /api/v1/teacher/my-class/enroll/hub?subclassID=
 *   GET  /api/v1/teacher/my-class/enroll/candidates?subclassID=
 *   POST /api/v1/teacher/my-class/enroll
 *   GET  /api/v1/teacher/my-class/enroll/enrolled?subclassID=
 *   POST /api/v1/teacher/my-class/enroll/remove
 */
class TeacherMyClassEnrollMobileApiController extends Controller
{
    /**
     * GET /my-class/enroll/hub?subclassID=
     *
     * Same modal shell as website: Enroll Student + Enrolled tabs.
     */
    public function hub(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveOwnedSubclass($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        $subclassID = $scope['subclassID'];
        $qs = 'subclassID='.$subclassID;

        // Counts for badges
        $candidates = $this->callJson(QuickStudentController::class, 'listForEnroll', $request, [
            'unenrolled_only' => true,
            'limit' => 5000,
        ]);
        $enrolled = $this->callJson(QuickStudentController::class, 'listEnrolled', $request, [
            'subclassID' => $subclassID,
        ]);

        $candidateCount = (int) ($candidates['not_enrolled_count'] ?? count($candidates['students'] ?? []));
        $enrolledCount = (int) ($enrolled['total'] ?? count($enrolled['students'] ?? []));

        return response()->json([
            'success' => true,
            'title' => 'Enroll Student',
            'web_modal' => 'enrollStudentModal',
            'class' => $scope['class'],
            'locked_subclassID' => $subclassID,
            'target_label' => $scope['class']['display_name'],
            'note' => 'Students already enrolled in another class can be selected; their previous Active enrollment is closed (history kept), then they join this stream.',
            'tabs' => [
                'enroll' => [
                    'key' => 'enroll',
                    'label' => 'Enroll Student',
                    'count' => $candidateCount,
                    'endpoint' => 'GET /my-class/enroll/candidates?'.$qs.'&unenrolled_only=1',
                    'steps' => [
                        '1. Confirm target stream (locked for class teacher)',
                        '2. GET candidates (Not enrolled only by default)',
                        '3. Select studentIDs',
                        '4. POST /my-class/enroll with subclassID + studentIDs',
                    ],
                ],
                'enrolled' => [
                    'key' => 'enrolled',
                    'label' => 'Enrolled',
                    'count' => $enrolledCount,
                    'endpoint' => 'GET /my-class/enroll/enrolled?'.$qs,
                    'remove' => 'POST /my-class/enroll/remove',
                ],
            ],
            'endpoints' => [
                'candidates' => 'GET /my-class/enroll/candidates?'.$qs.'&unenrolled_only=1',
                'candidates_all' => 'GET /my-class/enroll/candidates?'.$qs.'&unenrolled_only=0',
                'enroll' => 'POST /my-class/enroll',
                'enrolled' => 'GET /my-class/enroll/enrolled?'.$qs,
                'remove' => 'POST /my-class/enroll/remove',
            ],
            'enroll_body' => [
                'subclassID' => $subclassID,
                'studentIDs' => [1, 2, 3],
            ],
            'remove_body' => [
                'enrollmentIDs' => [10, 11],
            ],
            'message' => 'Enroll Student hub ready',
        ]);
    }

    /**
     * GET /my-class/enroll/candidates?subclassID=&unenrolled_only=1&search=
     */
    public function candidates(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveOwnedSubclass($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        if (!$request->exists('unenrolled_only')) {
            $request->merge(['unenrolled_only' => true]);
        }

        $payload = $this->callJson(QuickStudentController::class, 'listForEnroll', $request);
        if (!($payload['success'] ?? false)) {
            return response()->json($payload, $this->statusFromPayload($payload));
        }

        $students = collect($payload['students'] ?? [])->map(function ($s) {
            return [
                'studentID' => (int) ($s['studentID'] ?? 0),
                'admission_number' => $s['admission_number'] ?? null,
                'full_name' => $s['full_name'] ?? null,
                'gender' => $s['gender'] ?? null,
                'photo_url' => $s['photo'] ?? null,
                'is_enrolled' => (bool) ($s['is_enrolled'] ?? false),
                'current_class' => $s['current_class'] ?? null,
                'current_enrollmentID' => $s['current_enrollmentID'] ?? null,
                'current_subclassID' => isset($s['current_subclassID']) ? (int) $s['current_subclassID'] : null,
                'parent_name' => $s['parent_name'] ?? null,
                'parent_phone' => $s['parent_phone'] ?? null,
                'status_label' => !empty($s['is_enrolled'])
                    ? ('Enrolled'.(!empty($s['current_class']) ? ' · '.$s['current_class'] : ''))
                    : 'Not enrolled',
                'selectable' => true,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'title' => 'Select students',
            'class' => $scope['class'],
            'subclassID' => $scope['subclassID'],
            'unenrolled_only' => $request->boolean('unenrolled_only', true),
            'search' => trim((string) $request->input('search', '')),
            'total' => $students->count(),
            'not_enrolled_count' => (int) ($payload['not_enrolled_count'] ?? $students->where('is_enrolled', false)->count()),
            'students' => $students,
            'next_step' => [
                'method' => 'POST',
                'endpoint' => '/my-class/enroll',
                'body' => [
                    'subclassID' => $scope['subclassID'],
                    'studentIDs' => 'array of selected studentID',
                ],
            ],
            'message' => $students->isEmpty()
                ? 'No students match the filter'
                : 'Select students then POST /my-class/enroll',
        ]);
    }

    /**
     * GET /my-class/enroll/enrolled?subclassID=&search=
     */
    public function enrolled(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveOwnedSubclass($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        $request->merge(['subclassID' => $scope['subclassID']]);
        $payload = $this->callJson(QuickStudentController::class, 'listEnrolled', $request);
        if (!($payload['success'] ?? false)) {
            return response()->json($payload, $this->statusFromPayload($payload));
        }

        $students = collect($payload['students'] ?? [])->map(function ($s) {
            return [
                'enrollmentID' => (int) ($s['enrollmentID'] ?? 0),
                'studentID' => (int) ($s['studentID'] ?? 0),
                'admission_number' => $s['admission_number'] ?? null,
                'full_name' => $s['full_name'] ?? null,
                'gender' => $s['gender'] ?? null,
                'photo_url' => $s['photo'] ?? null,
                'joined_date' => $s['joined_date'] ?? null,
                'enrolled_by' => $s['enrolled_by'] ?? null,
                'actions' => [
                    'remove' => 'POST /my-class/enroll/remove',
                ],
            ];
        })->values();

        return response()->json([
            'success' => true,
            'title' => 'Enrolled',
            'class' => $scope['class'],
            'class_label' => $payload['class_label'] ?? $scope['class']['display_name'],
            'subclassID' => $scope['subclassID'],
            'search' => trim((string) $request->input('search', '')),
            'total' => $students->count(),
            'students' => $students,
            'remove' => [
                'method' => 'POST',
                'endpoint' => '/my-class/enroll/remove',
                'body' => ['enrollmentIDs' => [/* selected enrollmentID */]],
                'note' => 'Closes Active enrollment (history kept) — same as website Remove.',
            ],
            'message' => $students->isEmpty()
                ? 'No active enrollments in this stream'
                : 'Enrolled students loaded',
        ]);
    }

    /**
     * POST /my-class/enroll
     * Body: { "subclassID": 202, "studentIDs": [1,2,3] }
     */
    public function enroll(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveOwnedSubclass($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        $request->merge(['subclassID' => $scope['subclassID']]);

        $payload = $this->callJson(QuickStudentController::class, 'enrollStudents', $request);
        $status = ($payload['success'] ?? false) ? 200 : $this->statusFromPayload($payload);

        if ($payload['success'] ?? false) {
            $payload['subclassID'] = $scope['subclassID'];
            $payload['class'] = $scope['class'];
            $payload['next_step'] = 'GET /my-class/enroll/enrolled?subclassID='.$scope['subclassID'];
        }

        return response()->json($payload, $status);
    }

    /**
     * POST /my-class/enroll/remove
     * Body: { "enrollmentIDs": [10,11] }
     */
    public function remove(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        // Ownership checked inside QuickStudentController per enrollment
        $payload = $this->callJson(QuickStudentController::class, 'removeEnrollment', $request);
        $status = ($payload['success'] ?? false) ? 200 : $this->statusFromPayload($payload);

        return response()->json($payload, $status);
    }

    /**
     * @return array{0:?array,1:?JsonResponse}
     */
    private function resolveOwnedSubclass(Request $request, int $teacherID, int $schoolID): array
    {
        $subclassID = (int) $request->input('subclassID', 0);
        if ($subclassID <= 0) {
            return [null, response()->json([
                'success' => false,
                'error' => 'subclassID is required',
                'error_code' => 'subclass_required',
            ], 422)];
        }

        $subclass = Subclass::with('class')->find($subclassID);
        if (!$subclass || !$subclass->class || (int) $subclass->class->schoolID !== $schoolID) {
            return [null, response()->json([
                'success' => false,
                'error' => 'Invalid subclass',
                'error_code' => 'invalid_subclass',
            ], 403)];
        }

        if ((int) $subclass->teacherID !== $teacherID) {
            return [null, response()->json([
                'success' => false,
                'error' => 'Only the class teacher of this stream can enroll students here',
                'error_code' => 'forbidden_subclass',
            ], 403)];
        }

        $stream = trim((string) $subclass->subclass_name);
        $display = $stream === ''
            ? $subclass->class->class_name
            : trim($subclass->class->class_name.' '.$stream);

        return [[
            'subclassID' => (int) $subclass->subclassID,
            'classID' => (int) $subclass->classID,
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
     * @param  array<string,mixed>  $extra
     * @return array<string,mixed>
     */
    private function callJson(string $class, string $method, Request $request, array $extra = []): array
    {
        if ($extra !== []) {
            $request->merge($extra);
        }

        try {
            $result = app()->call([app($class), $method], ['request' => $request]);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'error_code' => 'enroll_error',
            ];
        }

        if ($result instanceof JsonResponse) {
            return $result->getData(true) ?: ['success' => false, 'message' => 'Empty response'];
        }

        return ['success' => false, 'message' => 'Unexpected response'];
    }

    /** @param  array<string,mixed>  $payload */
    private function statusFromPayload(array $payload): int
    {
        $msg = strtolower((string) ($payload['message'] ?? $payload['error'] ?? ''));
        if (str_contains($msg, 'permission') || str_contains($msg, 'invalid subclass') || str_contains($msg, 'unauthorized')) {
            return 403;
        }
        if (str_contains($msg, 'not found')) {
            return 404;
        }
        if (str_contains($msg, 'validation') || str_contains($msg, 'required')) {
            return 422;
        }

        return 422;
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
