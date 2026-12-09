<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolGpsAttendanceSetting;
use App\Models\Teacher;
use App\Models\TeacherStaffWorkTimeSetting;
use App\Services\GpsStaffAttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * System Attendance (GPS fallback) for schools without biometric devices.
 *
 * GET  /api/v1/teacher/system-attendance
 * GET  /api/v1/teacher/system-attendance/history
 * POST /api/v1/teacher/system-attendance/check-in
 * POST /api/v1/teacher/system-attendance/check-out
 * POST /api/v1/teacher/system-attendance/sync
 */
class TeacherGpsAttendanceMobileApiController extends Controller
{
    public function __construct(private GpsStaffAttendanceService $gps)
    {
    }

    /** GET /system-attendance — hub: campus + schedule + today + device lock */
    public function hub(Request $request)
    {
        [$teacher, $schoolID, $error] = $this->resolveTeacher();
        if ($error) {
            return $error;
        }

        $request->validate([
            'device_key' => 'nullable|string|min:8|max:64',
        ]);

        $settings = SchoolGpsAttendanceSetting::forSchool($schoolID);
        $deviceKey = $request->input('device_key');
        $schedule = $this->gps->schedulePayload($schoolID);

        $work = TeacherStaffWorkTimeSetting::forSchool($schoolID);
        $autoClosed = $this->gps->autoCloseForgottenCheckouts(
            'teacher',
            (int) $teacher->id,
            Carbon::today()->toDateString(),
            substr((string) $work->work_end_time, 0, 8)
        );

        $today = $this->gps->todayRecordPayload('teacher', (int) $teacher->id, $schoolID);
        $deviceLock = $this->gps->deviceLockPayload(
            $schoolID,
            'teacher',
            (int) $teacher->id,
            $deviceKey
        );

        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'System Attendance',
                'screen' => 'gps_attendance',
                'description' => 'GPS check-in / check-out when fingerprint devices are unavailable.',
                'campus' => $this->gps->settingsPayload($settings),
                'schedule' => $schedule,
                'today' => $today,
                'auto_closed' => $autoClosed,
                'device_lock' => $deviceLock,
                'teacher' => [
                    'id' => (int) $teacher->id,
                    'name' => trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')),
                ],
                'instructions' => [
                    'Enable location permission',
                    'Stand inside the school campus radius',
                    'Sign in or sign out any time on working days (official hours are for late/early reports only)',
                    'Only one check-in and one check-out per day — after check-out, wait until tomorrow',
                    'Use the same phone every day (account locks to the first phone)',
                    'Always check out before leaving — missed sign-outs are auto-closed at work end',
                    'If offline, punches queue on device and sync when online',
                ],
                'actions' => [
                    'hub' => 'GET /system-attendance?device_key=',
                    'history' => 'GET /system-attendance/history?filter_type=month|day|range',
                    'check_in' => 'POST /system-attendance/check-in',
                    'check_out' => 'POST /system-attendance/check-out',
                    'sync_offline' => 'POST /system-attendance/sync',
                ],
                'punch_fields' => [
                    'device_key' => 'required|string 8-64 — stable phone ID (store once in secure storage)',
                    'device_name' => 'optional|string — e.g. Samsung A14',
                    'latitude' => 'required|number',
                    'longitude' => 'required|number',
                    'accuracy_m' => 'optional|number',
                    'is_mock_location' => 'optional|boolean — flag mock GPS if detectable',
                    'client_uuid' => 'optional|uuid — idempotency key for offline sync',
                    'client_timestamp' => 'optional|ISO-8601 — device time when punched',
                    'device_info' => 'optional|string',
                ],
            ],
        ]);
    }

    /**
     * GET /system-attendance/history
     * Query: filter_type=day|month|range
     *   day: date=YYYY-MM-DD
     *   month: month=1-12&year=YYYY
     *   range: from=YYYY-MM-DD&to=YYYY-MM-DD
     */
    public function history(Request $request)
    {
        [$teacher, $schoolID, $error] = $this->resolveTeacher();
        if ($error) {
            return $error;
        }

        $request->validate([
            'filter_type' => 'nullable|in:day,month,range',
            'date' => 'nullable|date',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);

        $filterType = $request->input('filter_type', 'month');
        $payload = $this->gps->historyPayload(
            $schoolID,
            'teacher',
            (int) $teacher->id,
            $filterType,
            $request->input('date'),
            $request->filled('month') ? (int) $request->input('month') : null,
            $request->filled('year') ? (int) $request->input('year') : null,
            $request->input('from'),
            $request->input('to')
        );

        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'Attendance history',
                'screen' => 'gps_attendance_history',
                ...$payload,
                'actions' => [
                    'day' => 'GET /system-attendance/history?filter_type=day&date=YYYY-MM-DD',
                    'month' => 'GET /system-attendance/history?filter_type=month&month=1-12&year=YYYY',
                    'range' => 'GET /system-attendance/history?filter_type=range&from=YYYY-MM-DD&to=YYYY-MM-DD',
                    'hub' => 'GET /system-attendance',
                ],
            ],
        ]);
    }

    /** POST /system-attendance/check-in */
    public function checkIn(Request $request)
    {
        return $this->punch($request, 'check_in');
    }

    /** POST /system-attendance/check-out */
    public function checkOut(Request $request)
    {
        return $this->punch($request, 'check_out');
    }

    /**
     * POST /system-attendance/sync
     * Body: { records: [ { action, device_key, latitude, longitude, ... }, ... ] }
     */
    public function sync(Request $request)
    {
        [$teacher, $schoolID, $error] = $this->resolveTeacher();
        if ($error) {
            return $error;
        }

        $request->validate([
            'records' => 'required|array|min:1|max:50',
            'records.*.action' => 'required|in:check_in,check_out',
            'records.*.device_key' => 'required|string|min:8|max:64',
            'records.*.device_name' => 'nullable|string|max:120',
            'records.*.latitude' => 'required|numeric|between:-90,90',
            'records.*.longitude' => 'required|numeric|between:-180,180',
            'records.*.accuracy_m' => 'nullable|numeric|min:0',
            'records.*.is_mock_location' => 'nullable|boolean',
            'records.*.client_uuid' => 'nullable|uuid',
            'records.*.client_timestamp' => 'nullable|date',
            'records.*.device_info' => 'nullable|string|max:255',
        ]);

        $outcome = $this->gps->syncOfflineBatch(
            $schoolID,
            'teacher',
            (int) $teacher->id,
            $request->input('records', [])
        );

        return response()->json([
            'success' => $outcome['success'],
            'message' => $outcome['message'],
            'data' => $outcome['data'],
        ], $outcome['http']);
    }

    private function punch(Request $request, string $action)
    {
        [$teacher, $schoolID, $error] = $this->resolveTeacher();
        if ($error) {
            return $error;
        }

        $request->validate([
            'device_key' => 'required|string|min:8|max:64',
            'device_name' => 'nullable|string|max:120',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy_m' => 'nullable|numeric|min:0',
            'is_mock_location' => 'nullable|boolean',
            'client_uuid' => 'nullable|uuid',
            'client_timestamp' => 'nullable|date',
            'device_info' => 'nullable|string|max:255',
            'was_offline' => 'nullable|boolean',
        ]);

        $clientTs = null;
        if ($request->filled('client_timestamp')) {
            try {
                $clientTs = Carbon::parse($request->input('client_timestamp'));
            } catch (\Throwable) {
                $clientTs = null;
            }
        }

        $outcome = $this->gps->processPunch(
            $schoolID,
            'teacher',
            (int) $teacher->id,
            $action,
            (float) $request->input('latitude'),
            (float) $request->input('longitude'),
            $request->filled('accuracy_m') ? (float) $request->input('accuracy_m') : null,
            (bool) $request->boolean('is_mock_location'),
            $request->input('client_uuid'),
            $clientTs,
            $request->input('device_info'),
            (bool) $request->boolean('was_offline'),
            $request->input('device_key'),
            $request->input('device_name')
        );

        return response()->json([
            'success' => $outcome['success'],
            'message' => $outcome['message'],
            'data' => $outcome['data'] ?? null,
        ], $outcome['http']);
    }

    /** @return array{0:?Teacher,1:int,2:?\Illuminate\Http\JsonResponse} */
    private function resolveTeacher(): array
    {
        $teacherID = (int) Session::get('teacherID');
        $schoolID = (int) Session::get('schoolID');

        if (!$teacherID || !$schoolID) {
            return [null, 0, response()->json(['success' => false, 'message' => 'Access denied'], 403)];
        }

        $teacher = Teacher::where('id', $teacherID)
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->first();

        if (!$teacher) {
            return [null, 0, response()->json(['success' => false, 'message' => 'Teacher not found'], 404)];
        }

        return [$teacher, $schoolID, null];
    }
}
