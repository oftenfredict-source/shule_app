<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\GpsAttendanceDeviceLock;
use App\Models\GpsStaffAttendanceLog;
use App\Models\OtherStaff;
use App\Models\SchoolGpsAttendanceSetting;
use App\Models\StaffFingerprintAttendance;
use App\Models\Teacher;
use App\Models\TeacherFingerprintAttendance;
use App\Models\TeacherStaffWorkTimeSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GpsStaffAttendanceService
{
    public const EARTH_RADIUS_M = 6371000;

    /** Hours after work_end when check-out is still accepted. */
    public const CHECKOUT_HOURS_AFTER_WORK_END = 3;

    public function __construct(
        private SchoolWorkingDaysService $workingDays,
        private TeacherStaffAttendanceSyncService $syncService
    ) {
    }

    /**
     * Haversine distance in meters between two WGS84 points.
     */
    public function distanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $φ1 = deg2rad($lat1);
        $φ2 = deg2rad($lat2);
        $Δφ = deg2rad($lat2 - $lat1);
        $Δλ = deg2rad($lng2 - $lng1);

        $a = sin($Δφ / 2) ** 2
            + cos($φ1) * cos($φ2) * sin($Δλ / 2) ** 2;

        return 2 * self::EARTH_RADIUS_M * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function settingsPayload(SchoolGpsAttendanceSetting $settings): array
    {
        return [
            'is_enabled' => (bool) $settings->is_enabled,
            'is_configured' => $settings->isConfigured(),
            'is_ready' => $settings->isReadyForMobile(),
            'latitude' => $settings->latitude,
            'longitude' => $settings->longitude,
            'location_name' => $settings->location_name,
            'radius_meters' => (int) $settings->radius_meters,
            'reject_mock_location' => (bool) $settings->reject_mock_location,
        ];
    }

    /**
     * Working-day + official work hours for the hub / punch UI.
     */
    public function schedulePayload(int $schoolID, ?Carbon $at = null): array
    {
        $at = $at?->copy() ?? Carbon::now();
        $work = TeacherStaffWorkTimeSetting::forSchool($schoolID);
        $workStart = substr((string) $work->work_start_time, 0, 8);
        $workEnd = substr((string) $work->work_end_time, 0, 8);
        $date = $at->toDateString();
        $bounds = $this->syncService->getCheckInWindowBounds($date, $workStart);
        $checkoutDeadline = Carbon::parse($date . ' ' . $workEnd)
            ->addHours(self::CHECKOUT_HOURS_AFTER_WORK_END);

        $nonWorkingReason = $this->workingDays->getNonWorkingReason($schoolID, $at);
        $isWorkingDay = $nonWorkingReason === null;

        return [
            'date' => $date,
            'is_working_day' => $isWorkingDay,
            'non_working_reason' => $nonWorkingReason,
            'work_start_time' => substr($workStart, 0, 5),
            'work_end_time' => substr($workEnd, 0, 5),
            'check_in_window_start' => $bounds['start']->format('H:i'),
            'check_in_window_end' => $bounds['end']->format('H:i'),
            'check_out_deadline' => $checkoutDeadline->format('H:i'),
            'check_in_hours_before_work' => TeacherStaffAttendanceSyncService::CHECKIN_HOURS_BEFORE_WORK,
            'check_in_hours_after_work_start' => TeacherStaffAttendanceSyncService::CHECKIN_HOURS_AFTER_WORK_START,
            'check_out_hours_after_work_end' => self::CHECKOUT_HOURS_AFTER_WORK_END,
            'can_punch_today' => $isWorkingDay,
            'punch_time_restricted' => false,
            'message' => $isWorkingDay
                ? 'Sign in and sign out are allowed at any time on working days. Official hours are used for late/early reports only.'
                : ('No attendance today: ' . $nonWorkingReason . '. Weekends and public holidays are blocked.'),
        ];
    }

    /**
     * Reverse-geocode WGS84 coordinates to a human-readable place name (OpenStreetMap Nominatim).
     */
    public function reverseGeocode(float $latitude, float $longitude): ?string
    {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'ShuleXpertGPS/1.0 (school attendance; contact=support@shulexpert.com)',
                    'Accept' => 'application/json',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'zoom' => 18,
                    'addressdetails' => 1,
                ]);

            if (!$response->successful()) {
                return null;
            }

            $json = $response->json();
            $display = trim((string) ($json['display_name'] ?? ''));
            if ($display !== '') {
                return mb_substr($display, 0, 255);
            }

            $addr = $json['address'] ?? [];
            if (!is_array($addr)) {
                return null;
            }

            $parts = array_filter([
                $addr['amenity'] ?? $addr['building'] ?? $addr['road'] ?? null,
                $addr['suburb'] ?? $addr['neighbourhood'] ?? $addr['village'] ?? $addr['town'] ?? null,
                $addr['city'] ?? $addr['county'] ?? null,
                $addr['state'] ?? null,
                $addr['country'] ?? null,
            ]);

            $name = implode(', ', $parts);

            return $name !== '' ? mb_substr($name, 0, 255) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Device lock status for the hub screen.
     *
     * @return array{
     *   is_locked:bool,
     *   is_this_device:?bool,
     *   requires_unlock:bool,
     *   bound_device_name:?string,
     *   bound_at:?string,
     *   message:?string
     * }
     */
    public function deviceLockPayload(
        int $schoolID,
        string $personType,
        int $personId,
        ?string $deviceKey = null
    ): array {
        $lock = GpsAttendanceDeviceLock::where('schoolID', $schoolID)
            ->where('person_type', $personType)
            ->where('person_id', $personId)
            ->first();

        if (!$lock || !$lock->is_locked || !$lock->device_key) {
            return [
                'is_locked' => false,
                'is_this_device' => null,
                'requires_unlock' => false,
                'bound_device_name' => null,
                'bound_at' => null,
                'message' => 'No phone is locked yet. The first successful GPS punch will lock this account to that device.',
            ];
        }

        $isThisDevice = $deviceKey !== null && hash_equals((string) $lock->device_key, $deviceKey);

        return [
            'is_locked' => true,
            'is_this_device' => $deviceKey !== null ? $isThisDevice : null,
            'requires_unlock' => $deviceKey !== null ? !$isThisDevice : true,
            'bound_device_name' => $lock->device_name,
            'bound_at' => optional($lock->bound_at)->toIso8601String(),
            'message' => $isThisDevice
                ? 'This phone is locked for GPS attendance.'
                : 'GPS attendance is locked to another phone. Ask Super Admin to unlock before using a different device.',
        ];
    }

    /**
     * Process a GPS check-in or check-out for a teacher or staff member.
     *
     * @return array{success:bool,http:int,message:string,data?:array}
     */
    public function processPunch(
        int $schoolID,
        string $personType,
        int $personId,
        string $action,
        float $latitude,
        float $longitude,
        ?float $accuracyM = null,
        bool $isMockLocation = false,
        ?string $clientUuid = null,
        ?Carbon $clientTimestamp = null,
        ?string $deviceInfo = null,
        bool $wasOffline = false,
        ?string $deviceKey = null,
        ?string $deviceName = null
    ): array {
        $personType = strtolower($personType);
        $action = strtolower($action);
        $deviceKey = $deviceKey !== null ? trim($deviceKey) : null;
        $deviceName = $deviceName !== null ? trim($deviceName) : null;

        if (!in_array($personType, ['teacher', 'staff'], true)) {
            return $this->fail(422, 'Invalid person type.');
        }
        if (!in_array($action, ['check_in', 'check_out'], true)) {
            return $this->fail(422, 'Action must be check_in or check_out.');
        }

        $settings = SchoolGpsAttendanceSetting::forSchool($schoolID);
        if (!$settings->isReadyForMobile()) {
            return $this->fail(403, 'GPS attendance is not enabled or campus coordinates are not configured.');
        }

        if ($deviceKey === null || $deviceKey === '') {
            return $this->fail(422, 'device_key is required. The app must send a stable phone ID.');
        }
        if (strlen($deviceKey) < 8 || strlen($deviceKey) > 64) {
            return $this->fail(422, 'device_key must be 8–64 characters.');
        }

        if ($clientUuid) {
            $existingLog = GpsStaffAttendanceLog::where('schoolID', $schoolID)
                ->where('client_uuid', $clientUuid)
                ->first();
            if ($existingLog) {
                return [
                    'success' => $existingLog->result === 'accepted',
                    'http' => $existingLog->result === 'accepted' ? 200 : 422,
                    'message' => $existingLog->result === 'accepted'
                        ? 'Already synced.'
                        : ($existingLog->reject_reason ?: 'Previously rejected.'),
                    'data' => [
                        'duplicate' => true,
                        'log_id' => (int) $existingLog->id,
                        'result' => $existingLog->result,
                        'today' => $this->todayRecordPayload($personType, $personId, $schoolID),
                        'device_lock' => $this->deviceLockPayload($schoolID, $personType, $personId, $deviceKey),
                    ],
                ];
            }
        }

        $person = $this->resolvePerson($schoolID, $personType, $personId);
        if (!$person) {
            return $this->fail(404, 'Staff member not found for this school.');
        }

        $punchedAt = $clientTimestamp?->copy() ?? Carbon::now();
        if ($punchedAt->diffInHours(Carbon::now(), true) > 48) {
            $punchedAt = Carbon::now();
        }

        $attendanceDate = $punchedAt->toDateString();
        $work = TeacherStaffWorkTimeSetting::forSchool($schoolID);
        $workEnd = substr((string) $work->work_end_time, 0, 8);

        // Close any previous days left open (forgot sign-out) before validating today.
        $autoClosed = $this->autoCloseForgottenCheckouts(
            $personType,
            $personId,
            $attendanceDate,
            $workEnd
        );

        $distance = $this->distanceMeters(
            (float) $settings->latitude,
            (float) $settings->longitude,
            $latitude,
            $longitude
        );
        $radius = (int) $settings->radius_meters;
        $within = $distance <= $radius;

        $deviceCheck = $this->evaluateDeviceLock($schoolID, $personType, $personId, $deviceKey);
        $schedule = $this->schedulePayload($schoolID, $punchedAt);

        $rejectReason = null;
        if (!$schedule['is_working_day']) {
            $rejectReason = 'Attendance is not allowed today (' . $schedule['non_working_reason'] . '). Weekends and public holidays are blocked.';
        } elseif (!$deviceCheck['allowed']) {
            $rejectReason = $deviceCheck['message'];
        } elseif ($isMockLocation && $settings->reject_mock_location) {
            $rejectReason = 'Mock / fake GPS location detected. Check-in from simulated locations is not allowed.';
        } elseif (!$within) {
            $rejectReason = sprintf(
                'You are outside the school campus. Distance: %s m (allowed: %d m). Move closer and try again.',
                number_format($distance, 0),
                $radius
            );
        }

        if ($rejectReason === null) {
            $stateError = $this->validatePunchState($personType, $personId, $action, $attendanceDate);
            if ($stateError !== null) {
                $rejectReason = $stateError;
            }
        }

        $accepted = $rejectReason === null;

        return DB::transaction(function () use (
            $schoolID,
            $personType,
            $personId,
            $person,
            $action,
            $attendanceDate,
            $punchedAt,
            $latitude,
            $longitude,
            $accuracyM,
            $distance,
            $radius,
            $within,
            $isMockLocation,
            $accepted,
            $rejectReason,
            $clientUuid,
            $deviceInfo,
            $deviceKey,
            $deviceName,
            $wasOffline,
            $settings,
            $deviceCheck,
            $autoClosed,
            $schedule
        ) {
            $log = GpsStaffAttendanceLog::create([
                'schoolID' => $schoolID,
                'person_type' => $personType,
                'person_id' => $personId,
                'action' => $action,
                'attendance_date' => $attendanceDate,
                'punched_at' => $punchedAt,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'accuracy_m' => $accuracyM,
                'distance_m' => round($distance, 2),
                'radius_m' => $radius,
                'is_mock_location' => $isMockLocation,
                'is_within_geofence' => $within,
                'result' => $accepted ? 'accepted' : 'rejected',
                'reject_reason' => $rejectReason,
                'client_uuid' => $clientUuid ?: (string) Str::uuid(),
                'device_info' => $deviceInfo ? mb_substr($deviceInfo, 0, 255) : null,
                'device_key' => $deviceKey,
                'was_offline' => $wasOffline,
            ]);

            if (!$accepted) {
                return [
                    'success' => false,
                    'http' => $deviceCheck['allowed'] ? 422 : 403,
                    'message' => $rejectReason,
                    'data' => [
                        'log_id' => (int) $log->id,
                        'distance_m' => round($distance, 1),
                        'radius_m' => $radius,
                        'is_within_geofence' => $within,
                        'is_mock_location' => $isMockLocation,
                        'device_mismatch' => !$deviceCheck['allowed'],
                        'schedule' => $schedule,
                        'auto_closed' => $autoClosed,
                        'campus' => [
                            'latitude' => (float) $settings->latitude,
                            'longitude' => (float) $settings->longitude,
                        ],
                        'today' => $this->todayRecordPayload($personType, $personId, $schoolID),
                        'device_lock' => $this->deviceLockPayload($schoolID, $personType, $personId, $deviceKey),
                    ],
                ];
            }

            $this->bindOrTouchDevice(
                $schoolID,
                $personType,
                $personId,
                $deviceKey,
                $deviceName,
                $deviceInfo,
                $punchedAt
            );

            $record = $this->applyToDailyAttendance(
                $personType,
                $person,
                $action,
                $attendanceDate,
                $punchedAt
            );

            return [
                'success' => true,
                'http' => 200,
                'message' => $action === 'check_in'
                    ? 'Checked in successfully.'
                    : 'Checked out successfully.',
                'data' => [
                    'log_id' => (int) $log->id,
                    'action' => $action,
                    'punched_at' => $punchedAt->toIso8601String(),
                    'distance_m' => round($distance, 1),
                    'radius_m' => $radius,
                    'is_mock_location' => $isMockLocation,
                    'verify_mode' => 'GPS',
                    'schedule' => $schedule,
                    'auto_closed' => $autoClosed,
                    'record' => [
                        'attendance_date' => $attendanceDate,
                        'check_in_time' => optional($record->check_in_time)->toIso8601String(),
                        'check_out_time' => optional($record->check_out_time)->toIso8601String(),
                        'status' => $record->status,
                    ],
                    'today' => $this->todayRecordPayload($personType, $personId, $schoolID),
                    'device_lock' => $this->deviceLockPayload($schoolID, $personType, $personId, $deviceKey),
                ],
            ];
        });
    }

    /**
     * Super Admin unlock — clears phone binding so the next punch can lock a new device.
     */
    public function unlockDevice(GpsAttendanceDeviceLock $lock, int $superAdminUserId, ?string $reason = null): GpsAttendanceDeviceLock
    {
        $lock->update([
            'is_locked' => false,
            'device_key' => null,
            'unlocked_at' => Carbon::now(),
            'unlocked_by' => $superAdminUserId,
            'unlock_reason' => $reason ? mb_substr($reason, 0, 255) : null,
        ]);

        return $lock->fresh();
    }

    /**
     * @param array<int, array<string, mixed>> $items
     * @return array{success:bool,http:int,message:string,data:array}
     */
    public function syncOfflineBatch(
        int $schoolID,
        string $personType,
        int $personId,
        array $items
    ): array {
        $results = [];
        $accepted = 0;
        $rejected = 0;

        foreach ($items as $index => $item) {
            $action = (string) ($item['action'] ?? '');
            $lat = isset($item['latitude']) ? (float) $item['latitude'] : null;
            $lng = isset($item['longitude']) ? (float) $item['longitude'] : null;
            if ($lat === null || $lng === null || $action === '') {
                $results[] = [
                    'index' => $index,
                    'success' => false,
                    'message' => 'Missing action, latitude, or longitude.',
                ];
                $rejected++;
                continue;
            }

            $clientTs = null;
            if (!empty($item['client_timestamp'])) {
                try {
                    $clientTs = Carbon::parse((string) $item['client_timestamp']);
                } catch (\Throwable) {
                    $clientTs = null;
                }
            }

            $outcome = $this->processPunch(
                $schoolID,
                $personType,
                $personId,
                $action,
                $lat,
                $lng,
                isset($item['accuracy_m']) ? (float) $item['accuracy_m'] : null,
                (bool) ($item['is_mock_location'] ?? false),
                isset($item['client_uuid']) ? (string) $item['client_uuid'] : null,
                $clientTs,
                isset($item['device_info']) ? (string) $item['device_info'] : null,
                true,
                isset($item['device_key']) ? (string) $item['device_key'] : null,
                isset($item['device_name']) ? (string) $item['device_name'] : null
            );

            if ($outcome['success']) {
                $accepted++;
            } else {
                $rejected++;
            }

            $results[] = [
                'index' => $index,
                'client_uuid' => $item['client_uuid'] ?? null,
                'success' => $outcome['success'],
                'message' => $outcome['message'],
                'data' => $outcome['data'] ?? null,
            ];
        }

        return [
            'success' => true,
            'http' => 200,
            'message' => "Synced {$accepted} accepted, {$rejected} rejected.",
            'data' => [
                'accepted' => $accepted,
                'rejected' => $rejected,
                'results' => $results,
                'today' => $this->todayRecordPayload($personType, $personId, $schoolID),
            ],
        ];
    }

    public function todayRecordPayload(string $personType, int $personId, ?int $schoolID = null): array
    {
        $today = Carbon::today()->toDateString();
        $row = $personType === 'teacher'
            ? TeacherFingerprintAttendance::where('teacherID', $personId)->whereDate('attendance_date', $today)->first()
            : StaffFingerprintAttendance::where('staffID', $personId)->whereDate('attendance_date', $today)->first();

        $hasIn = (bool) ($row && $row->check_in_time);
        $hasOut = (bool) ($row && $row->check_out_time);

        // One check-in + one check-out per calendar day. After check-out the day is closed.
        $dayClosed = $hasIn && $hasOut;
        $canCheckIn = !$hasIn;
        $canCheckOut = $hasIn && !$hasOut;
        $schedule = null;
        $openForgot = [];

        if ($schoolID) {
            $schedule = $this->schedulePayload($schoolID);
            if (!$schedule['is_working_day']) {
                $canCheckIn = false;
                $canCheckOut = false;
            }
            $openForgot = $this->listOpenForgotCheckouts($personType, $personId, $today);
        }

        if ($dayClosed) {
            $dayStatus = 'closed';
            $dayMessage = 'Attendance for today is complete (checked in and out). Come back tomorrow.';
        } elseif ($hasIn) {
            $dayStatus = 'checked_in';
            $dayMessage = 'You are checked in. Tap Check Out when leaving. Only one check-out is allowed today.';
        } else {
            $dayStatus = 'open';
            $dayMessage = 'You can check in once today. After check-out, today will be closed until tomorrow.';
        }

        return [
            'attendance_date' => $today,
            'check_in_time' => $row ? optional($row->check_in_time)->toIso8601String() : null,
            'check_out_time' => $row ? optional($row->check_out_time)->toIso8601String() : null,
            'status' => $row->status ?? null,
            'verify_mode' => $row->verify_mode ?? null,
            'day_status' => $dayStatus, // open | checked_in | closed
            'day_closed' => $dayClosed,
            'can_check_in' => $canCheckIn && !$dayClosed,
            'can_check_out' => $canCheckOut && !$dayClosed,
            'message' => $dayMessage,
            'forgot_checkout_open' => $openForgot,
            'schedule' => $schedule,
        ];
    }

    /**
     * Sign-in / sign-out history for the mobile app.
     *
     * @return array{filter:array,work_times:array,records:array<int,array>,summary:array}
     */
    public function historyPayload(
        int $schoolID,
        string $personType,
        int $personId,
        string $filterType = 'month',
        ?string $date = null,
        ?int $month = null,
        ?int $year = null,
        ?string $from = null,
        ?string $to = null
    ): array {
        $today = Carbon::today();
        if ($filterType === 'day') {
            $day = $date ? Carbon::parse($date)->startOfDay() : $today->copy();
            $start = $day->copy();
            $end = $day->copy();
        } elseif ($filterType === 'range') {
            $start = $from ? Carbon::parse($from)->startOfDay() : $today->copy()->startOfMonth();
            $end = $to ? Carbon::parse($to)->startOfDay() : $today->copy();
            if ($end->lt($start)) {
                [$start, $end] = [$end, $start];
            }
        } else {
            $filterType = 'month';
            $m = $month ?: (int) $today->month;
            $y = $year ?: (int) $today->year;
            $start = Carbon::create($y, $m, 1)->startOfDay();
            $end = $start->copy()->endOfMonth()->startOfDay();
        }

        $work = TeacherStaffWorkTimeSetting::forSchool($schoolID);
        $workStart = substr((string) $work->work_start_time, 0, 5);
        $workEnd = substr((string) $work->work_end_time, 0, 5);

        if ($personType === 'teacher') {
            $rows = TeacherFingerprintAttendance::where('teacherID', $personId)
                ->whereDate('attendance_date', '>=', $start->toDateString())
                ->whereDate('attendance_date', '<=', $end->toDateString())
                ->orderByDesc('attendance_date')
                ->get();
        } else {
            $rows = StaffFingerprintAttendance::where('staffID', $personId)
                ->whereDate('attendance_date', '>=', $start->toDateString())
                ->whereDate('attendance_date', '<=', $end->toDateString())
                ->orderByDesc('attendance_date')
                ->get();
        }

        $present = 0;
        $incomplete = 0;
        $records = [];
        foreach ($rows as $row) {
            $dateStr = $row->attendance_date instanceof Carbon
                ? $row->attendance_date->toDateString()
                : (string) $row->attendance_date;
            $hasIn = !empty($row->check_in_time);
            $hasOut = !empty($row->check_out_time);
            $forgot = $hasIn && !$hasOut;
            $autoForgot = $hasOut && (($row->device_ip ?? '') === 'auto-forgot-checkout');

            if ($hasIn && $hasOut) {
                $present++;
            } elseif ($forgot) {
                $incomplete++;
            }

            $statusLabel = !$hasIn
                ? 'Absent'
                : ($forgot ? 'Forgot checkout' : ($autoForgot ? 'Auto closed (forgot checkout)' : 'Complete'));

            $records[] = [
                'attendance_date' => $dateStr,
                'check_in_time' => optional($row->check_in_time)->toIso8601String(),
                'check_out_time' => optional($row->check_out_time)->toIso8601String(),
                'check_in_clock' => optional($row->check_in_time)->format('H:i'),
                'check_out_clock' => optional($row->check_out_time)->format('H:i'),
                'verify_mode' => $row->verify_mode,
                'status' => $row->status,
                'status_label' => $statusLabel,
                'forgot_checkout' => $forgot,
                'auto_closed_forgot_checkout' => $autoForgot,
                'is_late' => $hasIn && Carbon::parse($row->check_in_time)->format('H:i:s') > ($work->work_start_time ?: '08:00:00'),
            ];
        }

        return [
            'filter' => [
                'filter_type' => $filterType,
                'date' => $filterType === 'day' ? $start->toDateString() : null,
                'month' => $filterType === 'month' ? (int) $start->month : null,
                'year' => $filterType === 'month' ? (int) $start->year : null,
                'from' => $start->toDateString(),
                'to' => $end->toDateString(),
            ],
            'work_times' => [
                'work_start_time' => $workStart,
                'work_end_time' => $workEnd,
            ],
            'summary' => [
                'days_with_records' => count($records),
                'complete_days' => $present,
                'forgot_checkout_days' => $incomplete,
            ],
            'records' => $records,
        ];
    }

    /**
     * Auto-close previous days that still have check-in but no check-out.
     *
     * @return array<int, array{attendance_date:string,check_out_time:string}>
     */
    public function autoCloseForgottenCheckouts(
        string $personType,
        int $personId,
        string $beforeDate,
        string $workEndTime
    ): array {
        $closed = [];
        $workEnd = substr($workEndTime, 0, 8);

        if ($personType === 'teacher') {
            $open = TeacherFingerprintAttendance::where('teacherID', $personId)
                ->whereDate('attendance_date', '<', $beforeDate)
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->orderBy('attendance_date')
                ->limit(31)
                ->get();
        } else {
            $open = StaffFingerprintAttendance::where('staffID', $personId)
                ->whereDate('attendance_date', '<', $beforeDate)
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->orderBy('attendance_date')
                ->limit(31)
                ->get();
        }

        foreach ($open as $row) {
            $dateStr = $row->attendance_date instanceof Carbon
                ? $row->attendance_date->toDateString()
                : (string) $row->attendance_date;
            $autoOut = Carbon::parse($dateStr . ' ' . $workEnd);
            if ($autoOut->lt(Carbon::parse($row->check_in_time))) {
                $autoOut = Carbon::parse($row->check_in_time)->addMinute();
            }

            $row->check_out_time = $autoOut;
            $row->status = '1';
            $row->device_ip = 'auto-forgot-checkout';
            $row->save();

            $closed[] = [
                'attendance_date' => $dateStr,
                'check_out_time' => $autoOut->toIso8601String(),
                'note' => 'Auto-closed at official work end because sign-out was missing.',
            ];
        }

        return $closed;
    }

    /**
     * @return array<int, array{attendance_date:string,check_in_time:?string}>
     */
    public function listOpenForgotCheckouts(string $personType, int $personId, string $beforeDate): array
    {
        if ($personType === 'teacher') {
            $open = TeacherFingerprintAttendance::where('teacherID', $personId)
                ->whereDate('attendance_date', '<', $beforeDate)
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->orderByDesc('attendance_date')
                ->limit(10)
                ->get();
        } else {
            $open = StaffFingerprintAttendance::where('staffID', $personId)
                ->whereDate('attendance_date', '<', $beforeDate)
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->orderByDesc('attendance_date')
                ->limit(10)
                ->get();
        }

        return $open->map(function ($row) {
            $dateStr = $row->attendance_date instanceof Carbon
                ? $row->attendance_date->toDateString()
                : (string) $row->attendance_date;

            return [
                'attendance_date' => $dateStr,
                'check_in_time' => optional($row->check_in_time)->toIso8601String(),
            ];
        })->all();
    }

    /**
     * Official work times are for late/early reporting only.
     * GPS check-in and check-out are allowed at any time on a working day.
     */
    private function validatePunchTimeWindow(
        string $action,
        Carbon $punchedAt,
        string $attendanceDate,
        string $workStartTime,
        string $workEndTime
    ): ?string {
        return null;
    }

    /**
     * @return array{allowed:bool,message:string,will_bind:bool}
     */
    private function evaluateDeviceLock(
        int $schoolID,
        string $personType,
        int $personId,
        string $deviceKey
    ): array {
        $lock = GpsAttendanceDeviceLock::where('schoolID', $schoolID)
            ->where('person_type', $personType)
            ->where('person_id', $personId)
            ->first();

        if (!$lock || !$lock->is_locked || !$lock->device_key) {
            return [
                'allowed' => true,
                'message' => 'Device will be locked on first successful punch.',
                'will_bind' => true,
            ];
        }

        if (hash_equals((string) $lock->device_key, $deviceKey)) {
            return [
                'allowed' => true,
                'message' => 'Matched locked device.',
                'will_bind' => false,
            ];
        }

        $boundName = $lock->device_name ?: 'another phone';

        return [
            'allowed' => false,
            'message' => "GPS attendance is locked to {$boundName}. Ask Super Admin to unlock this account before using a different phone.",
            'will_bind' => false,
        ];
    }

    private function bindOrTouchDevice(
        int $schoolID,
        string $personType,
        int $personId,
        string $deviceKey,
        ?string $deviceName,
        ?string $deviceInfo,
        Carbon $seenAt
    ): void {
        $lock = GpsAttendanceDeviceLock::forPerson($schoolID, $personType, $personId);

        if (!$lock->is_locked || !$lock->device_key) {
            $lock->fill([
                'device_key' => $deviceKey,
                'device_name' => $deviceName ? mb_substr($deviceName, 0, 120) : null,
                'device_info' => $deviceInfo ? mb_substr($deviceInfo, 0, 255) : null,
                'is_locked' => true,
                'bound_at' => $seenAt,
                'last_seen_at' => $seenAt,
                'unlocked_at' => null,
                'unlocked_by' => null,
                'unlock_reason' => null,
            ]);
            $lock->save();

            return;
        }

        $lock->update([
            'last_seen_at' => $seenAt,
            'device_name' => $deviceName ? mb_substr($deviceName, 0, 120) : $lock->device_name,
            'device_info' => $deviceInfo ? mb_substr($deviceInfo, 0, 255) : $lock->device_info,
        ]);
    }

    private function resolvePerson(int $schoolID, string $personType, int $personId): Teacher|OtherStaff|null
    {
        if ($personType === 'teacher') {
            return Teacher::where('id', $personId)
                ->where('schoolID', $schoolID)
                ->where('status', 'Active')
                ->first();
        }

        return OtherStaff::where('id', $personId)
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->first();
    }

    private function validatePunchState(string $personType, int $personId, string $action, string $attendanceDate): ?string
    {
        $row = $personType === 'teacher'
            ? TeacherFingerprintAttendance::where('teacherID', $personId)->whereDate('attendance_date', $attendanceDate)->first()
            : StaffFingerprintAttendance::where('staffID', $personId)->whereDate('attendance_date', $attendanceDate)->first();

        // Per calendar day: max one check-in and one check-out. Day closes after check-out.
        if ($row && $row->check_in_time && $row->check_out_time) {
            return 'Attendance for this day is already closed (checked in and out). Wait until the next day.';
        }

        if ($action === 'check_in') {
            if ($row && $row->check_in_time) {
                return 'Already checked in today. Check out when leaving — you cannot check in again until tomorrow.';
            }
            return null;
        }

        // check_out
        if (!$row || !$row->check_in_time) {
            return 'Cannot check out before checking in.';
        }
        if ($row->check_out_time) {
            return 'Already checked out today. This day is closed until tomorrow.';
        }

        return null;
    }

    private function applyToDailyAttendance(
        string $personType,
        Teacher|OtherStaff $person,
        string $action,
        string $attendanceDate,
        Carbon $punchedAt
    ): TeacherFingerprintAttendance|StaffFingerprintAttendance {
        $personName = trim(($person->first_name ?? '') . ' ' . ($person->middle_name ?? '') . ' ' . ($person->last_name ?? ''));

        if ($personType === 'teacher') {
            /** @var Teacher $person */
            $row = TeacherFingerprintAttendance::where('teacherID', $person->id)
                ->whereDate('attendance_date', $attendanceDate)
                ->first();

            if (!$row) {
                $row = new TeacherFingerprintAttendance([
                    'teacherID' => $person->id,
                    'user_id' => (string) $person->id,
                    'user_name' => $personName ?: 'N/A',
                    'enroll_id' => (string) ($person->fingerprint_id ?? $person->id),
                    'attendance_date' => $attendanceDate,
                ]);
            }

            $row->verify_mode = 'GPS';
            $row->device_ip = 'mobile-gps';

            // Never overwrite an existing punch for the same day.
            if ($action === 'check_in' && empty($row->check_in_time)) {
                $row->check_in_time = $punchedAt;
                if ($row->status === null || $row->status === '') {
                    $row->status = '0';
                }
            } elseif ($action === 'check_out' && !empty($row->check_in_time) && empty($row->check_out_time)) {
                $row->check_out_time = $punchedAt;
                $row->status = '1';
            }
            $row->save();

            return $row;
        }

        /** @var OtherStaff $person */
        $row = StaffFingerprintAttendance::where('staffID', $person->id)
            ->whereDate('attendance_date', $attendanceDate)
            ->first();

        if (!$row) {
            $row = new StaffFingerprintAttendance([
                'staffID' => $person->id,
                'user_id' => (string) $person->id,
                'user_name' => $personName ?: 'N/A',
                'enroll_id' => (string) ($person->fingerprint_id ?? $person->id),
                'attendance_date' => $attendanceDate,
            ]);
        }

        $row->verify_mode = 'GPS';
        $row->device_ip = 'mobile-gps';

        if ($action === 'check_in' && empty($row->check_in_time)) {
            $row->check_in_time = $punchedAt;
            if ($row->status === null || $row->status === '') {
                $row->status = '0';
            }
        } elseif ($action === 'check_out' && !empty($row->check_in_time) && empty($row->check_out_time)) {
            $row->check_out_time = $punchedAt;
            $row->status = '1';
        }
        $row->save();

        return $row;
    }

    private function fail(int $http, string $message): array
    {
        return [
            'success' => false,
            'http' => $http,
            'message' => $message,
        ];
    }
}
