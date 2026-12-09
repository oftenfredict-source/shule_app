<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AttendanceSmsController;
use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\SchoolAttendanceSmsSchedule;
use App\Models\Subclass;
use App\Services\AttendanceSmsService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Class Management → Send Attendance SMS.
 *
 * Web: Send Attendance SMS modal (attendance_sms_modal)
 * Mobile:
 *   GET  /api/v1/teacher/my-class/attendance-sms/hub
 *   GET  /api/v1/teacher/my-class/attendance-sms/schedule-info
 *   GET  /api/v1/teacher/my-class/attendance-sms/recipients
 *   POST /api/v1/teacher/my-class/attendance-sms/send
 */
class TeacherMyClassAttendanceSmsMobileApiController extends Controller
{
    public function __construct(
        private AttendanceSmsService $attendanceSmsService
    ) {
    }

    /**
     * GET /my-class/attendance-sms/hub?subclassID=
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

        $schedule = $this->attendanceSmsService->getScheduleForSchool($schoolID);
        $config = $this->attendanceSmsService->getConfigForSchool($schoolID);
        $enabled = $schedule !== SchoolAttendanceSmsSchedule::SCHEDULE_NONE;
        $manualAllowed = $this->attendanceSmsService->isManualSendAllowed($schoolID);
        $reference = $this->resolveReferenceDate($request);
        $range = $this->attendanceSmsService->periodRange($schedule, $reference);
        $qs = $this->scopeQuery($scope);
        if ($request->filled('reference_date')) {
            $qs .= '&reference_date='.urlencode((string) $request->input('reference_date'));
        }

        $payload = [
            'success' => true,
            'title' => 'Send Attendance SMS',
            'web_modal' => 'attendanceSmsModal',
            'class' => $scope['class'],
            'enabled' => $enabled,
            'manual_allowed' => $manualAllowed,
            'available' => $enabled && $manualAllowed,
            'schedule' => $schedule,
            'schedule_label' => $this->attendanceSmsService->scheduleLabel($schedule),
            'send_method' => $config?->send_method ?? SchoolAttendanceSmsSchedule::METHOD_MANUAL,
            'send_method_label' => $this->attendanceSmsService->sendMethodLabel($config?->send_method),
            'auto_enabled' => $this->attendanceSmsService->isAutoSendEnabled($schoolID),
            'auto_summary' => $this->attendanceSmsService->formatAutoScheduleSummary($config),
            'period_key' => $this->attendanceSmsService->periodKey($schedule, $reference),
            'period_label' => $range['label'],
            'reference_date' => $reference->format('Y-m-d'),
            'endpoints' => [
                'schedule_info' => 'GET /my-class/attendance-sms/schedule-info',
                'recipients' => 'GET /my-class/attendance-sms/recipients?'.$qs,
                'send' => 'POST /my-class/attendance-sms/send',
            ],
            'flow' => [
                '1. Confirm school schedule is not none (Super Admin → Attendance SMS Schedule)',
                '2. GET recipients for subclass + optional reference_date',
                '3. POST send per studentID (skip already_sent / missing phone)',
            ],
        ];

        if (!$enabled) {
            $payload['success'] = false;
            $payload['error'] = 'This feature is not allowed in your school.';
            $payload['error_code'] = 'attendance_sms_disabled';
            $payload['hint'] = 'Ask Super Admin to set Attendance SMS Schedule (daily/weekly/monthly/yearly) for this school.';

            return response()->json($payload, 403);
        }

        $payload['message'] = 'Send Attendance SMS ready — load recipients then send per student';

        return response()->json($payload);
    }

    /**
     * GET /my-class/attendance-sms/schedule-info
     */
    public function scheduleInfo(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        try {
            $result = app()->call(
                [app(AttendanceSmsController::class), 'scheduleInfo'],
                ['request' => $request]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if (!$result instanceof JsonResponse) {
            return response()->json(['success' => false, 'error' => 'Unexpected schedule response'], 500);
        }

        $payload = $result->getData(true) ?: [];
        $payload['title'] = 'Attendance SMS Schedule';
        $payload['hub'] = 'GET /my-class/attendance-sms/hub';

        return response()->json($payload, $result->getStatusCode());
    }

    /**
     * GET /my-class/attendance-sms/recipients?subclassID=&reference_date=
     */
    public function recipients(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID, false);
        if ($scopeError) {
            return $scopeError;
        }

        if ($scope['role'] === 'class_teacher' && !$request->filled('subclassID')) {
            $request->merge(['subclassID' => $scope['subclassID']]);
        }

        try {
            $result = app()->call(
                [app(AttendanceSmsController::class), 'recipients'],
                ['request' => $request]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if (!$result instanceof JsonResponse) {
            return response()->json(['success' => false, 'error' => 'Unexpected recipients response'], 500);
        }

        $payload = $result->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            $payload['error'] = $payload['message'] ?? $payload['error'] ?? 'Attendance SMS unavailable';
            $payload['error_code'] = ($payload['enabled'] ?? true) === false
                ? 'attendance_sms_disabled'
                : 'attendance_sms_error';
            if (($payload['error'] ?? '') === 'This feature is not allowed in your school.') {
                $payload['hint'] = 'Ask Super Admin to set Attendance SMS Schedule for this school.';
            }

            return response()->json($payload, $result->getStatusCode() ?: 403);
        }

        $recipients = collect($payload['recipients'] ?? [])->map(function ($row) use ($schoolID, $scope) {
            $row = (array) $row;
            $studentID = (int) ($row['studentID'] ?? 0);
            if (empty($row['classLabel']) && $studentID > 0) {
                $row['classLabel'] = $this->resolveClassLabel($schoolID, $studentID, $scope);
            }
            $row['can_send'] = !empty($row['parentPhone']) && empty($row['already_sent']);
            $row['actions'] = [
                'send' => 'POST /my-class/attendance-sms/send',
            ];

            return $row;
        })->values()->all();

        $sendable = collect($recipients)->where('can_send', true)->count();
        $already = collect($recipients)->where('already_sent', true)->count();
        $noPhone = collect($recipients)->filter(fn ($r) => empty($r['parentPhone']))->count();

        return response()->json([
            'success' => true,
            'title' => 'Send Attendance SMS',
            'class' => $scope['class'] ?? null,
            'enabled' => true,
            'schedule' => $payload['schedule'] ?? null,
            'schedule_label' => $payload['schedule_label'] ?? null,
            'period_key' => $payload['period_key'] ?? null,
            'period_label' => $payload['period_label'] ?? null,
            'reference_date' => $payload['reference_date'] ?? null,
            'counts' => [
                'total' => count($recipients),
                'sendable' => $sendable,
                'already_sent' => $already,
                'missing_phone' => $noPhone,
            ],
            'recipients' => $recipients,
            'send' => [
                'method' => 'POST',
                'endpoint' => '/my-class/attendance-sms/send',
                'body' => [
                    'studentID' => 'required',
                    'subclassID' => 'optional (locked for class teacher)',
                    'reference_date' => 'optional YYYY-MM-DD (defaults today)',
                ],
            ],
            'message' => 'Recipients ready',
        ]);
    }

    /**
     * POST /my-class/attendance-sms/send
     * Body: { studentID, subclassID?, reference_date? }
     */
    public function send(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        if (!$request->filled('subclassID') && $request->filled('subclass_id')) {
            $request->merge(['subclassID' => $request->input('subclass_id')]);
        }
        if (!$request->filled('studentID') && $request->filled('student_id')) {
            $request->merge(['studentID' => $request->input('student_id')]);
        }

        if ($request->filled('subclassID')) {
            [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID);
            if ($scopeError) {
                return $scopeError;
            }
            if ($scope['role'] === 'class_teacher') {
                $request->merge(['subclassID' => $scope['subclassID']]);
            }
        }

        try {
            $result = app()->call(
                [app(AttendanceSmsController::class), 'send'],
                ['request' => $request]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if (!$result instanceof JsonResponse) {
            return response()->json(['success' => false, 'error' => 'Unexpected send response'], 500);
        }

        $payload = $result->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            $payload['error'] = $payload['error'] ?? $payload['message'] ?? 'Send failed';
            if (($payload['error'] ?? '') === 'Attendance SMS is not enabled for your school.'
                || ($payload['error'] ?? '') === 'This feature is not allowed in your school.') {
                $payload['error_code'] = 'attendance_sms_disabled';
                $payload['hint'] = 'Ask Super Admin to set Attendance SMS Schedule for this school.';
            } elseif (!empty($payload['already_sent'])) {
                $payload['error_code'] = 'already_sent';
            } else {
                $payload['error_code'] = $payload['error_code'] ?? 'attendance_sms_send_failed';
            }
        } else {
            $payload['message'] = $payload['message'] ?? 'Attendance SMS sent';
        }

        return response()->json($payload, $result->getStatusCode());
    }

    private function resolveReferenceDate(Request $request): Carbon
    {
        $date = $request->input('reference_date');
        if ($date) {
            return Carbon::parse($date)->startOfDay();
        }

        return Carbon::today();
    }

    private function resolveClassLabel(int $schoolID, int $studentID, array $scope): string
    {
        if (!empty($scope['class']['display_name'])) {
            return (string) $scope['class']['display_name'];
        }

        $row = DB::table('student_enrollments as e')
            ->join('subclasses as sc', 'sc.subclassID', '=', 'e.subclassID')
            ->join('classes as c', 'c.classID', '=', 'sc.classID')
            ->where('e.studentID', $studentID)
            ->where('e.status', 'Active')
            ->orderByDesc('e.enrollmentID')
            ->select('c.class_name', 'sc.subclass_name')
            ->first();

        if (!$row) {
            return '';
        }

        return trim($row->class_name.' '.($row->subclass_name ?? ''));
    }

    /**
     * @return array{0:?array,1:?JsonResponse}
     */
    private function resolveScope(Request $request, int $teacherID, int $schoolID, bool $requireSubclass = true): array
    {
        $isCoordinator = filter_var($request->input('coordinator'), FILTER_VALIDATE_BOOLEAN)
            || $request->input('coordinator') === 'true';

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

            return [[
                'role' => 'coordinator',
                'classID' => $classID,
                'subclassID' => (int) $request->input('subclassID', 0) ?: null,
                'class' => [
                    'classID' => $classID,
                    'class_name' => $mainClass->class_name,
                    'display_name' => $mainClass->class_name.' (Coordinator)',
                ],
            ], null];
        }

        $subclassID = (int) $request->input('subclassID', 0);
        if ($subclassID <= 0) {
            if (!$requireSubclass) {
                return [[
                    'role' => 'class_teacher',
                    'classID' => null,
                    'subclassID' => null,
                    'class' => null,
                ], null];
            }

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
                'error' => 'Unauthorized access to this class',
                'error_code' => 'forbidden_subclass',
            ], 403)];
        }

        $isOwner = (int) $subclass->teacherID === $teacherID;
        $isCoord = ClassModel::where('classID', $subclass->classID)
            ->where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->exists();

        if (!$isOwner && !$isCoord) {
            return [null, response()->json([
                'success' => false,
                'error' => 'Unauthorized access to this class',
                'error_code' => 'forbidden_subclass',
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
            'class' => [
                'subclassID' => (int) $subclass->subclassID,
                'subclass_name' => $subclass->subclass_name,
                'classID' => (int) $subclass->classID,
                'class_name' => $subclass->class->class_name,
                'display_name' => $display,
            ],
        ], null];
    }

    /** @param  array<string,mixed>  $scope */
    private function scopeQuery(array $scope): string
    {
        if (($scope['role'] ?? '') === 'coordinator') {
            $q = 'classID='.$scope['classID'].'&coordinator=true';
            if (!empty($scope['subclassID'])) {
                $q .= '&subclassID='.$scope['subclassID'];
            }

            return $q;
        }

        return 'subclassID='.($scope['subclassID'] ?? '');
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
