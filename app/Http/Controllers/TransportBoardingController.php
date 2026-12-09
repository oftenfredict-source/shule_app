<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\FeeService;
use App\Models\StudentFeePayment;
use App\Models\TransportBoardingLog;
use App\Models\TransportRoute;
use App\Models\TransportStudentRegistration;
use App\Models\TransportTrip;
use App\Models\TransportVehicle;
use App\Models\TransportVehicleLocation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TransportBoardingController extends Controller
{
    private function authorizeSchool(bool $json = true)
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Watchman'], true)) {
            return $json
                ? response()->json(['success' => false, 'message' => 'Unauthorized'], 403)
                : redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return $json
                ? response()->json(['success' => false, 'message' => 'School session missing.'], 401)
                : redirect()->route('login')->with('error', 'School session missing.');
        }

        return (int) $schoolID;
    }

    private function actor(): array
    {
        $type = Session::get('user_type');
        $id = null;
        if ($type === 'Admin') {
            $id = Session::get('adminID') ?: Session::get('userID');
        } elseif ($type === 'Watchman') {
            $id = Session::get('watchmanID') ?: Session::get('mobile_watchman_id');
        }

        return [
            'logged_by_type' => $type,
            'logged_by_id' => $id ? (int) $id : null,
        ];
    }

    private function studentName($student): string
    {
        if (!$student) {
            return '—';
        }

        return trim(implode(' ', array_filter([
            $student->first_name ?? null,
            $student->middle_name ?? null,
            $student->last_name ?? null,
        ]))) ?: '—';
    }

    private function formatLog(TransportBoardingLog $log): array
    {
        $student = $log->student;
        $vehicle = $log->vehicle;
        $route = $log->route;
        $reg = $log->registration;

        return [
            'id' => (int) $log->id,
            'event_type' => $log->event_type,
            'direction' => $log->direction,
            'trip_date' => optional($log->trip_date)->format('Y-m-d'),
            'logged_at' => optional($log->logged_at)->format('Y-m-d H:i:s'),
            'logged_at_display' => optional($log->logged_at)->format('d M Y H:i'),
            'pass_code' => $log->pass_code,
            'source' => $log->source,
            'notes' => $log->notes,
            'student' => [
                'id' => (int) $log->studentID,
                'name' => $this->studentName($student),
                'admission_number' => $student->admission_number ?? null,
            ],
            'registration_id' => (int) $log->transport_student_registration_id,
            'transport_trip_id' => $log->transport_trip_id ? (int) $log->transport_trip_id : null,
            'pass_status' => $reg->pass_status ?? null,
            'payment_status' => $reg->payment_status ?? null,
            'vehicle' => $vehicle ? [
                'id' => (int) $vehicle->id,
                'plate_number' => $vehicle->plate_number,
                'name' => $vehicle->name,
                'label' => trim(($vehicle->name ? $vehicle->name . ' · ' : '') . $vehicle->plate_number),
            ] : null,
            'route' => $route ? [
                'id' => (int) $route->id,
                'name' => $route->name,
                'code' => $route->code,
            ] : null,
            'logged_by_type' => $log->logged_by_type,
        ];
    }

    private function resolvePassCode(Request $request): ?string
    {
        $code = trim((string) ($request->input('pass_code') ?: $request->input('passCode') ?: ''));
        if ($code !== '') {
            return strtoupper($code);
        }

        $raw = $request->input('qr') ?? $request->input('payload') ?? $request->input('qr_payload');
        if (is_array($raw)) {
            $code = trim((string) ($raw['pass_code'] ?? $raw['passCode'] ?? ''));
            return $code !== '' ? strtoupper($code) : null;
        }

        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $code = trim((string) ($decoded['pass_code'] ?? $decoded['passCode'] ?? ''));
                return $code !== '' ? strtoupper($code) : null;
            }
            // Plain pass code pasted into qr field
            return strtoupper(trim($raw));
        }

        return null;
    }

    private function findActiveRegistration(int $schoolID, string $passCode): ?TransportStudentRegistration
    {
        return TransportStudentRegistration::with(['student', 'route', 'pickupPoint'])
            ->where('schoolID', $schoolID)
            ->where('pass_code', $passCode)
            ->first();
    }

    private function transportServiceFeeIds(int $schoolID): array
    {
        if (!Schema::hasTable('fees')) {
            return [];
        }

        $serviceIds = [];
        if (Schema::hasTable('fee_services')) {
            $serviceIds = FeeService::where('schoolID', $schoolID)
                ->where(function ($q) {
                    $q->where('service_type', 'transport')
                        ->orWhereRaw('LOWER(service_key) = ?', ['transport']);
                })
                ->pluck('serviceID')
                ->all();
        }

        return Fee::where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->where(function ($q) use ($serviceIds) {
                if (!empty($serviceIds)) {
                    $q->whereIn('serviceID', $serviceIds);
                }
                $q->orWhere('fee_name', 'like', '%Transport%');
            })
            ->pluck('feeID')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    private function paidTransportAmount(int $schoolID, int $studentID, ?int $preferredFeeID = null): float
    {
        if (!Schema::hasTable('student_fee_payments')) {
            return 0.0;
        }

        $feeIds = $this->transportServiceFeeIds($schoolID);
        if ($preferredFeeID) {
            $feeIds[] = (int) $preferredFeeID;
            $feeIds = array_values(array_unique($feeIds));
        }
        if (empty($feeIds)) {
            return 0.0;
        }

        return (float) StudentFeePayment::where('schoolID', $schoolID)
            ->where('studentID', $studentID)
            ->whereIn('feeID', $feeIds)
            ->sum('amount_paid');
    }

    private function resolvePaymentStatus(TransportStudentRegistration $reg): string
    {
        $expected = (float) ($reg->transport_fee_amount ?? 0);
        if ($expected <= 0) {
            return 'Paid';
        }

        $stored = (string) ($reg->payment_status ?: 'Unpaid');
        if (!Schema::hasTable('student_fee_payments')) {
            return in_array($stored, ['Paid', 'Partial', 'Unpaid'], true) ? $stored : 'Unpaid';
        }

        // Link any transport-service fee payment (e.g. "Transport test") to boarding,
        // not only the feeID stored on the registration row.
        $paid = $this->paidTransportAmount(
            (int) $reg->schoolID,
            (int) $reg->studentID,
            $reg->feeID ? (int) $reg->feeID : null
        );

        if ($paid <= 0) {
            $status = 'Unpaid';
        } elseif ($paid + 0.009 >= $expected) {
            $status = 'Paid';
        } else {
            $status = 'Partial';
        }

        if ($status !== $stored) {
            $reg->payment_status = $status;
            $reg->save();
        }

        return $status;
    }

    private function paymentAllowsBoarding(string $paymentStatus, TransportStudentRegistration $reg): bool
    {
        if ((float) ($reg->transport_fee_amount ?? 0) <= 0) {
            return true;
        }

        return strcasecmp($paymentStatus, 'Paid') === 0;
    }

    private function inferEventType(int $schoolID, int $registrationId, ?int $vehicleId, string $direction, string $tripDate): string
    {
        $q = TransportBoardingLog::where('schoolID', $schoolID)
            ->where('transport_student_registration_id', $registrationId)
            ->where('trip_date', $tripDate)
            ->where('direction', $direction)
            ->orderByDesc('logged_at')
            ->orderByDesc('id');

        if ($vehicleId) {
            $q->where('transport_vehicle_id', $vehicleId);
        }

        $last = $q->first();
        if ($last && $last->event_type === 'board') {
            return 'alight';
        }

        return 'board';
    }

    private function recentDuplicate(
        int $schoolID,
        int $registrationId,
        string $eventType,
        string $direction,
        string $tripDate,
        ?int $vehicleId
    ): ?TransportBoardingLog {
        $since = Carbon::now()->subMinutes(2);
        $q = TransportBoardingLog::where('schoolID', $schoolID)
            ->where('transport_student_registration_id', $registrationId)
            ->where('event_type', $eventType)
            ->where('direction', $direction)
            ->where('trip_date', $tripDate)
            ->where('logged_at', '>=', $since)
            ->orderByDesc('id');

        if ($vehicleId) {
            $q->where('transport_vehicle_id', $vehicleId);
        }

        return $q->first();
    }

    public function index()
    {
        $schoolID = $this->authorizeSchool(false);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $vehicles = TransportVehicle::where('schoolID', $schoolID)
            ->orderBy('name')
            ->orderBy('plate_number')
            ->get([
                'id', 'name', 'plate_number', 'transport_route_id', 'status',
                'capacity', 'driver_name', 'driver_phone', 'vehicle_type',
            ]);

        $routes = TransportRoute::where('schoolID', $schoolID)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'status']);

        $today = Carbon::today()->toDateString();
        $summary = [
            'boarded' => TransportBoardingLog::where('schoolID', $schoolID)->where('trip_date', $today)->where('event_type', 'board')->count(),
            'alighted' => TransportBoardingLog::where('schoolID', $schoolID)->where('trip_date', $today)->where('event_type', 'alight')->count(),
            'on_bus' => 0,
            'trips_scheduled' => TransportTrip::where('schoolID', $schoolID)->where('trip_date', $today)->where('status', 'scheduled')->count(),
            'trips_boarding' => TransportTrip::where('schoolID', $schoolID)->where('trip_date', $today)->where('status', 'boarding')->count(),
        ];

        // Students whose latest event today is board (still on bus)
        $latestIds = TransportBoardingLog::where('schoolID', $schoolID)
            ->where('trip_date', $today)
            ->selectRaw('MAX(id) as id')
            ->groupBy('transport_student_registration_id')
            ->pluck('id');
        $summary['on_bus'] = TransportBoardingLog::whereIn('id', $latestIds)
            ->where('event_type', 'board')
            ->count();

        return view('Admin.transport_boarding', compact('vehicles', 'routes', 'summary', 'today'));
    }

    public function list(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $date = $request->input('date') ?: Carbon::today()->toDateString();
        try {
            $date = Carbon::parse($date)->toDateString();
        } catch (\Throwable $e) {
            $date = Carbon::today()->toDateString();
        }

        $q = TransportBoardingLog::with(['student', 'vehicle', 'route', 'registration'])
            ->where('schoolID', $schoolID)
            ->where('trip_date', $date);

        if ($request->filled('vehicle_id')) {
            $q->where('transport_vehicle_id', (int) $request->vehicle_id);
        }
        if ($request->filled('route_id')) {
            $q->where('transport_route_id', (int) $request->route_id);
        }
        if ($request->filled('event_type') && in_array($request->event_type, ['board', 'alight'], true)) {
            $q->where('event_type', $request->event_type);
        }
        if ($request->filled('direction') && in_array($request->direction, ['morning', 'evening', 'other'], true)) {
            $q->where('direction', $request->direction);
        }
        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $q->where(function ($inner) use ($term) {
                $inner->where('pass_code', 'like', '%' . $term . '%')
                    ->orWhereHas('student', function ($s) use ($term) {
                        $s->where('first_name', 'like', '%' . $term . '%')
                            ->orWhere('last_name', 'like', '%' . $term . '%')
                            ->orWhere('admission_number', 'like', '%' . $term . '%');
                    });
            });
        }

        $logs = $q->orderByDesc('logged_at')->orderByDesc('id')->limit(500)->get();

        $boarded = $logs->where('event_type', 'board')->count();
        $alighted = $logs->where('event_type', 'alight')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $date,
                'summary' => [
                    'total' => $logs->count(),
                    'boarded' => $boarded,
                    'alighted' => $alighted,
                ],
                'logs' => $logs->map(fn ($log) => $this->formatLog($log))->values(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'registration_id' => 'nullable|integer',
            'pass_code' => 'nullable|string|max:64',
            'transport_vehicle_id' => 'nullable|integer',
            'transport_route_id' => 'nullable|integer',
            'route_id' => 'nullable|integer',
            'event_type' => 'nullable|in:board,alight',
            'direction' => 'nullable|in:morning,evening,other',
            'notes' => 'nullable|string|max:255',
            'source' => 'nullable|in:manual,admin,qr',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $reg = null;
        if ($request->filled('registration_id')) {
            $reg = TransportStudentRegistration::with(['student', 'route'])
                ->where('schoolID', $schoolID)
                ->where('id', (int) $request->registration_id)
                ->first();
        }

        if (!$reg) {
            $passCode = $this->resolvePassCode($request);
            if (!$passCode) {
                return response()->json(['success' => false, 'message' => 'Provide a registration or pass code.'], 422);
            }
            $reg = $this->findActiveRegistration($schoolID, $passCode);
        }

        if (!$reg) {
            return response()->json(['success' => false, 'message' => 'Transport registration not found for this pass.'], 404);
        }

        return $this->recordEvent($request, $schoolID, $reg, $request->input('source') ?: 'admin');
    }

    /**
     * Scan PASS QR / code for board or alight.
     * Body: pass_code|qr|payload, transport_vehicle_id?, event_type?, direction?
     */
    public function scan(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $passCode = $this->resolvePassCode($request);
        if (!$passCode) {
            return response()->json(['success' => false, 'message' => 'Pass code or QR payload is required.'], 422);
        }

        $reg = $this->findActiveRegistration($schoolID, $passCode);
        if (!$reg) {
            return response()->json(['success' => false, 'message' => 'Invalid transport pass.'], 404);
        }

        $source = Session::get('user_type') === 'Watchman' ? 'qr' : ($request->input('source') ?: 'qr');

        return $this->recordEvent($request, $schoolID, $reg, $source);
    }

    private function recordEvent(Request $request, int $schoolID, TransportStudentRegistration $reg, string $source)
    {
        if ($reg->status === 'Withdrawn') {
            return response()->json([
                'success' => false,
                'message' => 'Student has withdrawn from transport.',
                'data' => ['registration_status' => $reg->status],
            ], 422);
        }

        if ($reg->status !== 'Active') {
            return response()->json([
                'success' => false,
                'message' => 'Transport registration is not active.',
                'data' => ['registration_status' => $reg->status],
            ], 422);
        }

        if (($reg->pass_status ?? '') === 'Suspended') {
            return response()->json([
                'success' => false,
                'message' => 'Student transport pass is Suspended and cannot board.',
                'data' => [
                    'pass_status' => $reg->pass_status,
                    'student' => $this->studentName($reg->student),
                ],
            ], 422);
        }

        if (($reg->pass_status ?? '') !== 'Active') {
            return response()->json([
                'success' => false,
                'message' => 'Pass is not active (' . ($reg->pass_status ?: 'Not Issued') . ').',
                'data' => [
                    'pass_status' => $reg->pass_status,
                    'student' => $this->studentName($reg->student),
                ],
            ], 422);
        }

        if (!$reg->relationLoaded('student')) {
            $reg->load('student');
        }
        if ($reg->student && strcasecmp((string) $reg->student->status, 'Active') !== 0) {
            return response()->json([
                'success' => false,
                'message' => 'Student account is ' . ($reg->student->status ?: 'inactive') . ' and cannot board.',
                'data' => [
                    'student_status' => $reg->student->status,
                    'student' => $this->studentName($reg->student),
                ],
            ], 422);
        }

        if (!$reg->relationLoaded('route')) {
            $reg->load('route');
        }

        $selectedRouteId = $request->filled('transport_route_id')
            ? (int) $request->transport_route_id
            : ($request->filled('route_id') ? (int) $request->route_id : null);

        if ($selectedRouteId) {
            $routeOk = TransportRoute::where('schoolID', $schoolID)->where('id', $selectedRouteId)->exists();
            if (!$routeOk) {
                return response()->json(['success' => false, 'message' => 'Route not found.'], 404);
            }
            if ((int) $reg->transport_route_id !== $selectedRouteId) {
                $studentRoute = optional($reg->route)->name ?: 'another route';

                return response()->json([
                    'success' => false,
                    'message' => 'Student is registered on ' . $studentRoute . ', not this trip route.',
                    'data' => [
                        'student_route_id' => $reg->transport_route_id,
                        'selected_route_id' => $selectedRouteId,
                        'student_route' => $studentRoute,
                    ],
                ], 422);
            }
        }

        $trip = null;
        $tripId = $request->filled('transport_trip_id') ? (int) $request->transport_trip_id : null;
        if ($tripId) {
            $trip = TransportTrip::with('route')->where('schoolID', $schoolID)->where('id', $tripId)->first();
            if (!$trip) {
                return response()->json(['success' => false, 'message' => 'Trip not found.'], 404);
            }
            $trip->refresh();
            if ($trip->status === 'scheduled') {
                return response()->json([
                    'success' => false,
                    'message' => 'Journey not started yet. Click Start when the start time is reached.',
                ], 422);
            }
            if ($trip->status !== 'boarding') {
                return response()->json([
                    'success' => false,
                    'message' => 'Trip is not open for boarding (' . $trip->status . ').',
                ], 422);
            }
            if ((int) $reg->transport_route_id !== (int) $trip->transport_route_id) {
                $studentRoute = optional($reg->route)->name ?: 'another route';
                $tripRoute = optional($trip->route)->name ?: 'this trip route';

                return response()->json([
                    'success' => false,
                    'message' => 'Wrong route: student is on ' . $studentRoute . ', trip is ' . $tripRoute . '.',
                    'data' => [
                        'student_route_id' => (int) $reg->transport_route_id,
                        'trip_route_id' => (int) $trip->transport_route_id,
                    ],
                ], 422);
            }
        }

        $eventTypePreview = $request->input('event_type');
        if (!in_array($eventTypePreview, ['board', 'alight'], true)) {
            $eventTypePreview = $trip ? 'board' : null;
        }
        $paymentStatus = $this->resolvePaymentStatus($reg);
        if ($eventTypePreview !== 'alight' && !$this->paymentAllowsBoarding($paymentStatus, $reg)) {
            return response()->json([
                'success' => false,
                'message' => 'Transport fee not completed (' . $paymentStatus . '). Student cannot board until Paid.',
                'data' => [
                    'payment_status' => $paymentStatus,
                    'transport_fee' => (float) ($reg->transport_fee_amount ?? 0),
                    'student' => $this->studentName($reg->student),
                    'route' => optional($reg->route)->name,
                ],
            ], 422);
        }

        $vehicleId = $trip
            ? (int) $trip->transport_vehicle_id
            : ($request->filled('transport_vehicle_id')
                ? (int) $request->transport_vehicle_id
                : ($request->filled('vehicle_id') ? (int) $request->vehicle_id : null));

        $vehicle = null;
        if ($vehicleId) {
            $vehicle = TransportVehicle::where('schoolID', $schoolID)->where('id', $vehicleId)->first();
            if (!$vehicle) {
                return response()->json(['success' => false, 'message' => 'Vehicle not found.'], 404);
            }
            if ($vehicle->status !== 'Active') {
                return response()->json(['success' => false, 'message' => 'Vehicle is inactive.'], 422);
            }
        }

        $direction = $trip ? $trip->direction : $request->input('direction', 'morning');
        if (!in_array($direction, ['morning', 'evening', 'other'], true)) {
            $direction = 'morning';
        }

        $tripDate = $trip
            ? optional($trip->trip_date)->format('Y-m-d')
            : Carbon::today()->toDateString();
        if (!$trip && $request->filled('trip_date')) {
            try {
                $tripDate = Carbon::parse($request->trip_date)->toDateString();
            } catch (\Throwable $e) {
                // keep today
            }
        }

        $eventType = $request->input('event_type');
        if (!in_array($eventType, ['board', 'alight'], true)) {
            // Accepting students onto a trip defaults to board
            $eventType = $trip ? 'board' : $this->inferEventType($schoolID, (int) $reg->id, $vehicleId, $direction, $tripDate);
        }

        if ($trip && $eventType === 'board') {
            $alreadyOnTrip = TransportBoardingLog::where('transport_trip_id', $trip->id)
                ->where('transport_student_registration_id', $reg->id)
                ->where('event_type', 'board')
                ->exists();
            if ($alreadyOnTrip) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student already accepted on this trip.',
                ], 422);
            }
            if ($trip->capacity) {
                $onCount = TransportBoardingLog::where('transport_trip_id', $trip->id)
                    ->where('event_type', 'board')
                    ->count();
                if ($onCount >= (int) $trip->capacity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vehicle is at full capacity (' . $trip->capacity . ').',
                    ], 422);
                }
            }
        }

        $dup = $this->recentDuplicate($schoolID, (int) $reg->id, $eventType, $direction, $tripDate, $vehicleId);
        if ($dup) {
            $dup->load(['student', 'vehicle', 'route', 'registration']);

            return response()->json([
                'success' => true,
                'duplicate' => true,
                'message' => 'Already recorded moments ago.',
                'data' => $this->formatLog($dup),
            ]);
        }

        $actor = $this->actor();
        $log = TransportBoardingLog::create([
            'schoolID' => $schoolID,
            'transport_student_registration_id' => $reg->id,
            'studentID' => $reg->studentID,
            'transport_vehicle_id' => $vehicle?->id,
            'transport_route_id' => $trip ? $trip->transport_route_id : ($selectedRouteId ?: $reg->transport_route_id),
            'transport_trip_id' => $trip?->id,
            'event_type' => $eventType,
            'direction' => $direction,
            'trip_date' => $tripDate,
            'logged_at' => Carbon::now(),
            'pass_code' => $reg->pass_code,
            'source' => $source,
            'logged_by_type' => $actor['logged_by_type'],
            'logged_by_id' => $actor['logged_by_id'],
            'notes' => $request->input('notes'),
        ]);

        $log->load(['student', 'vehicle', 'route', 'registration']);

        $studentName = $this->studentName($reg->student);
        $verb = $eventType === 'board' ? ($trip ? 'Done' : 'Boarded') : 'Alighted';

        return response()->json([
            'success' => true,
            'duplicate' => false,
            'message' => $trip && $eventType === 'board'
                ? ('Done — ' . $studentName . ' accepted on bus.')
                : ($verb . ': ' . $studentName),
            'data' => $this->formatLog($log),
        ]);
    }

    /**
     * Search registered transport students for manual board/alight (1 by 1).
     * Query: q = name, admission, student ID, or pass code.
     */
    public function searchStudents(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            return response()->json([
                'success' => false,
                'message' => 'Type a student name, admission number, or pass code.',
            ], 422);
        }

        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
        $routeId = $request->filled('transport_route_id')
            ? (int) $request->transport_route_id
            : ($request->filled('route_id') ? (int) $request->route_id : null);

        $regs = TransportStudentRegistration::with(['student', 'route', 'pickupPoint'])
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->where('pass_status', 'Active')
            ->whereHas('student', function ($s) {
                $s->where('status', 'Active');
            })
            ->when($routeId, function ($query) use ($routeId) {
                $query->where('transport_route_id', $routeId);
            })
            ->where(function ($query) use ($q, $like) {
                $query->where('pass_code', 'like', $like)
                    ->orWhereHas('student', function ($s) use ($q, $like) {
                        $s->where('status', 'Active')
                            ->where(function ($inner) use ($q, $like) {
                                $inner->where('admission_number', 'like', $like)
                                    ->orWhere('first_name', 'like', $like)
                                    ->orWhere('middle_name', 'like', $like)
                                    ->orWhere('last_name', 'like', $like)
                                    ->orWhereRaw("CONCAT_WS(' ', first_name, middle_name, last_name) LIKE ?", [$like])
                                    ->orWhereRaw("CONCAT_WS(' ', first_name, last_name) LIKE ?", [$like]);
                                if (ctype_digit($q)) {
                                    $inner->orWhere('studentID', (int) $q);
                                }
                            });
                    });
            })
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        if ($regs->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No registered transport student found.',
            ], 404);
        }

        $matches = $regs->map(function (TransportStudentRegistration $reg) {
            $paymentStatus = $this->resolvePaymentStatus($reg);
            $passOk = ($reg->pass_status === 'Active');
            $payOk = $this->paymentAllowsBoarding($paymentStatus, $reg);

            return [
                'registration_id' => (int) $reg->id,
                'pass_code' => $reg->pass_code,
                'pass_status' => $reg->pass_status,
                'payment_status' => $paymentStatus,
                'student' => [
                    'id' => (int) $reg->studentID,
                    'name' => $this->studentName($reg->student),
                    'admission_number' => $reg->student->admission_number ?? null,
                ],
                'route' => $reg->route ? [
                    'id' => (int) $reg->route->id,
                    'name' => $reg->route->name,
                ] : null,
                'pickup' => optional($reg->pickupPoint)->name,
                'can_board' => $passOk && $payOk,
                'block_reason' => !$passOk
                    ? ('PASS ' . ($reg->pass_status ?: 'inactive'))
                    : (!$payOk ? ('Fee ' . $paymentStatus) : null),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => [
                'matches' => $matches,
                'count' => $matches->count(),
            ],
        ]);
    }

    public function vehicles()
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $latestByVehicle = $this->latestLocationsByVehicle($schoolID);

        $vehicles = TransportVehicle::with('route:id,name,code')
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->orderBy('name')
            ->orderBy('plate_number')
            ->get()
            ->map(function (TransportVehicle $v) use ($latestByVehicle) {
                $loc = $latestByVehicle[(int) $v->id] ?? null;

                return [
                    'id' => (int) $v->id,
                    'plate_number' => $v->plate_number,
                    'name' => $v->name,
                    'label' => trim(($v->name ? $v->name . ' · ' : '') . $v->plate_number),
                    'capacity' => $v->capacity,
                    'route' => $v->route ? [
                        'id' => (int) $v->route->id,
                        'name' => $v->route->name,
                    ] : null,
                    'location' => $loc,
                ];
            });

        return response()->json(['success' => true, 'data' => $vehicles]);
    }

    /**
     * Students currently on a bus (latest event today = board).
     * Also returns completed (alighted) for the same filters.
     */
    public function onBus(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $date = $request->input('date') ?: Carbon::today()->toDateString();
        try {
            $date = Carbon::parse($date)->toDateString();
        } catch (\Throwable $e) {
            $date = Carbon::today()->toDateString();
        }

        $direction = $request->input('direction');
        $vehicleId = $request->filled('vehicle_id') ? (int) $request->vehicle_id : null;
        $tripId = $request->filled('transport_trip_id') ? (int) $request->transport_trip_id : null;

        $latestIdsQuery = TransportBoardingLog::where('schoolID', $schoolID)
            ->whereDate('trip_date', $date);
        if ($direction && in_array($direction, ['morning', 'evening', 'other'], true)) {
            $latestIdsQuery->where('direction', $direction);
        }
        if ($vehicleId) {
            $latestIdsQuery->where('transport_vehicle_id', $vehicleId);
        }
        if ($tripId) {
            $latestIdsQuery->where('transport_trip_id', $tripId);
        }

        $latestIds = $latestIdsQuery
            ->selectRaw('MAX(id) as id')
            ->groupBy('transport_student_registration_id')
            ->pluck('id');

        $latestLogs = TransportBoardingLog::with(['student', 'vehicle', 'route', 'registration'])
            ->whereIn('id', $latestIds)
            ->orderBy('transport_vehicle_id')
            ->orderBy('logged_at')
            ->get();

        $onBus = $latestLogs->where('event_type', 'board')->values();
        $alighted = $latestLogs->where('event_type', 'alight')->values();

        $dayTrips = TransportTrip::with(['route', 'vehicle'])
            ->where('schoolID', $schoolID)
            ->whereDate('trip_date', $date)
            ->when($vehicleId, fn ($q) => $q->where('transport_vehicle_id', $vehicleId))
            ->when($tripId, fn ($q) => $q->where('id', $tripId))
            ->orderByDesc('start_at')
            ->get();

        $tripsByVehicle = $dayTrips
            ->sortByDesc(function (TransportTrip $t) {
                // Prefer active boarding trips, then latest start
                $rank = $t->status === 'boarding' ? 3 : ($t->status === 'scheduled' ? 2 : 1);

                return $rank * 100000000 + optional($t->start_at)->getTimestamp();
            })
            ->unique('transport_vehicle_id')
            ->keyBy('transport_vehicle_id');

        $latestByVehicle = $this->latestLocationsByVehicle($schoolID);

        $activeTrips = $dayTrips
            ->where('status', 'boarding')
            ->values()
            ->map(fn ($t) => $this->formatTrip($t))
            ->values();

        $groupByVehicle = function ($collection) use ($tripsByVehicle, $latestByVehicle) {
            return $collection->groupBy(function ($log) {
                return $log->transport_vehicle_id ?: 0;
            })->map(function ($rows, $vid) use ($tripsByVehicle, $latestByVehicle) {
                $first = $rows->first();
                $vehicle = optional($first)->vehicle;
                $route = optional($first)->route;
                $vidInt = $vid ? (int) $vid : 0;
                $trip = $vidInt ? ($tripsByVehicle->get($vidInt) ?: null) : null;
                $loc = $vidInt ? ($latestByVehicle[$vidInt] ?? null) : null;
                $journey = $this->resolveJourneyStatus($trip, $loc, $rows->count());

                return [
                    'vehicle_id' => $vidInt ?: null,
                    'vehicle_label' => $vehicle
                        ? trim(($vehicle->name ? $vehicle->name . ' · ' : '') . $vehicle->plate_number)
                        : 'No vehicle selected',
                    'route_name' => $route->name ?? optional(optional($trip)->route)->name,
                    'count' => $rows->count(),
                    'capacity' => $trip?->capacity ?? $vehicle?->capacity,
                    'trip' => $trip ? [
                        'id' => (int) $trip->id,
                        'status' => $trip->status,
                        'direction' => $trip->direction,
                        'start_at_display' => optional($trip->start_at)->format('d M Y H:i'),
                    ] : null,
                    'location' => $loc,
                    'journey_status' => $journey['status'],
                    'journey_label' => $journey['label'],
                    'journey_hint' => $journey['hint'],
                    'students' => $rows->map(fn ($log) => $this->formatLog($log))->values(),
                ];
            })->values();
        };

        // Also show active boarding vehicles with 0 students yet
        $onBusGroups = $groupByVehicle($onBus);
        $shownVehicleIds = $onBusGroups->pluck('vehicle_id')->filter()->all();
        foreach ($dayTrips->where('status', 'boarding') as $trip) {
            $vid = (int) $trip->transport_vehicle_id;
            if (in_array($vid, $shownVehicleIds, true)) {
                continue;
            }
            $loc = $latestByVehicle[$vid] ?? null;
            $journey = $this->resolveJourneyStatus($trip, $loc, 0);
            $vehicle = $trip->vehicle;
            $onBusGroups->push([
                'vehicle_id' => $vid,
                'vehicle_label' => $vehicle
                    ? trim(($vehicle->name ? $vehicle->name . ' · ' : '') . $vehicle->plate_number)
                    : 'Vehicle #' . $vid,
                'route_name' => optional($trip->route)->name,
                'count' => 0,
                'capacity' => $trip->capacity ?? $vehicle?->capacity,
                'trip' => [
                    'id' => (int) $trip->id,
                    'status' => $trip->status,
                    'direction' => $trip->direction,
                    'start_at_display' => optional($trip->start_at)->format('d M Y H:i'),
                ],
                'location' => $loc,
                'journey_status' => $journey['status'],
                'journey_label' => $journey['label'],
                'journey_hint' => $journey['hint'],
                'students' => [],
            ]);
        }

        $statusCounts = [
            'on_road' => $onBusGroups->where('journey_status', 'on_road')->count(),
            'boarding' => $onBusGroups->where('journey_status', 'boarding')->count(),
            'waiting' => $onBusGroups->where('journey_status', 'waiting')->count(),
            'arrived' => $onBusGroups->where('journey_status', 'arrived')->count(),
            'no_signal' => $onBusGroups->where('journey_status', 'no_signal')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $date,
                'summary' => [
                    'on_bus' => $onBus->count(),
                    'alighted' => $alighted->count(),
                    'active_trips' => $activeTrips->count(),
                    'status_counts' => $statusCounts,
                ],
                'active_trips' => $activeTrips,
                'on_bus' => $onBusGroups->values(),
                'alighted' => $groupByVehicle($alighted),
            ],
        ]);
    }

    public function liveLocations()
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $date = Carbon::today()->toDateString();
        $latestByVehicle = $this->latestLocationsByVehicle($schoolID);
        $onBusCounts = $this->onBusCountsByVehicle($schoolID, $date);

        $boardingTrips = TransportTrip::with(['route'])
            ->where('schoolID', $schoolID)
            ->whereDate('trip_date', $date)
            ->where('status', 'boarding')
            ->get()
            ->keyBy('transport_vehicle_id');

        $vehicles = TransportVehicle::with('route:id,name,code')
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->orderBy('name')
            ->orderBy('plate_number')
            ->get()
            ->map(function (TransportVehicle $v) use ($latestByVehicle, $onBusCounts, $boardingTrips) {
                $loc = $latestByVehicle[(int) $v->id] ?? null;
                $label = trim(($v->name ? $v->name . ' · ' : '') . $v->plate_number);
                $trip = $boardingTrips->get($v->id);
                $ageSec = null;
                if ($loc && !empty($loc['recorded_at'])) {
                    try {
                        $ageSec = max(0, Carbon::now()->getTimestamp() - Carbon::parse($loc['recorded_at'])->getTimestamp());
                    } catch (\Throwable $e) {
                        $ageSec = null;
                    }
                }

                return [
                    'id' => (int) $v->id,
                    'label' => $label,
                    'plate_number' => $v->plate_number,
                    'name' => $v->name,
                    'capacity' => $v->capacity,
                    'on_bus_count' => (int) ($onBusCounts[(int) $v->id] ?? 0),
                    'trip' => $trip ? [
                        'id' => (int) $trip->id,
                        'status' => $trip->status,
                        'direction' => $trip->direction,
                        'route_name' => optional($trip->route)->name,
                    ] : null,
                    'is_tracking' => (bool) $trip,
                    'route' => $v->route ? [
                        'id' => (int) $v->route->id,
                        'name' => $v->route->name,
                    ] : null,
                    'location' => $loc,
                    'has_location' => (bool) $loc,
                    'location_age_sec' => $ageSec,
                    'map_url' => $loc['map_url'] ?? null,
                ];
            });

        $withLoc = $vehicles->where('has_location', true)->values();

        return response()->json([
            'success' => true,
            'data' => [
                'vehicles' => $vehicles->values(),
                'markers' => $withLoc->map(function ($v) {
                    return [
                        'vehicle_id' => $v['id'],
                        'label' => $v['label'],
                        'route' => $v['route']['name'] ?? null,
                        'on_bus_count' => $v['on_bus_count'],
                        'is_tracking' => $v['is_tracking'],
                        'latitude' => $v['location']['latitude'],
                        'longitude' => $v['location']['longitude'],
                        'recorded_at' => $v['location']['recorded_at'] ?? null,
                        'recorded_at_display' => $v['location']['recorded_at_display'] ?? null,
                        'speed_kmh' => $v['location']['speed_kmh'] ?? null,
                    ];
                })->values(),
                'with_location' => $withLoc->count(),
                'total' => $vehicles->count(),
                'server_time' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * POST GPS ping from watchman/driver phone.
     * Body: transport_vehicle_id, latitude, longitude, accuracy_m?, speed_kmh?, heading?, recorded_at?
     */
    public function pingLocation(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'transport_vehicle_id' => 'required|integer',
            'vehicle_id' => 'nullable|integer',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy_m' => 'nullable|numeric|min:0',
            'speed_kmh' => 'nullable|numeric|min:0',
            'heading' => 'nullable|integer|min:0|max:360',
            'recorded_at' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $vehicleId = (int) ($request->transport_vehicle_id ?: $request->vehicle_id);
        $vehicle = TransportVehicle::where('schoolID', $schoolID)->where('id', $vehicleId)->first();
        if (!$vehicle) {
            return response()->json(['success' => false, 'message' => 'Vehicle not found.'], 404);
        }

        $recordedAt = Carbon::now();
        if ($request->filled('recorded_at')) {
            try {
                $recordedAt = Carbon::parse($request->recorded_at);
            } catch (\Throwable $e) {
                // keep now
            }
        }

        $actor = $this->actor();
        $loc = TransportVehicleLocation::create([
            'schoolID' => $schoolID,
            'transport_vehicle_id' => $vehicle->id,
            'latitude' => (float) $request->latitude,
            'longitude' => (float) $request->longitude,
            'accuracy_m' => $request->input('accuracy_m'),
            'speed_kmh' => $request->input('speed_kmh'),
            'heading' => $request->input('heading'),
            'recorded_at' => $recordedAt,
            'source' => Session::get('user_type') === 'Watchman' ? 'mobile' : 'admin',
            'logged_by_type' => $actor['logged_by_type'],
            'logged_by_id' => $actor['logged_by_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location saved.',
            'data' => $this->formatLocation($loc, $vehicle),
        ]);
    }

    private function formatTrip(TransportTrip $trip): array
    {
        $vehicle = $trip->vehicle;
        $route = $trip->route;
        $accepted = TransportBoardingLog::where('transport_trip_id', $trip->id)
            ->where('event_type', 'board')
            ->count();
        $startAt = $trip->start_at;
        $secondsToStart = $startAt ? max(0, $startAt->getTimestamp() - Carbon::now()->getTimestamp()) : 0;

        return [
            'id' => (int) $trip->id,
            'status' => $trip->status,
            'direction' => $trip->direction,
            'trip_date' => optional($trip->trip_date)->format('Y-m-d'),
            'start_at' => optional($startAt)->format('Y-m-d H:i:s'),
            'start_at_display' => optional($startAt)->format('d M Y H:i'),
            'start_time' => optional($startAt)->format('H:i'),
            'seconds_to_start' => $secondsToStart,
            'start_reached' => $trip->isStartReached(),
            'boarding_opened_at' => optional($trip->boarding_opened_at)->format('Y-m-d H:i:s'),
            'completed_at' => optional($trip->completed_at)->format('Y-m-d H:i:s'),
            'capacity' => $trip->capacity,
            'accepted_count' => $accepted,
            'seats_left' => $trip->capacity !== null ? max(0, (int) $trip->capacity - $accepted) : null,
            'driver_name' => $trip->driver_name,
            'driver_phone' => $trip->driver_phone,
            'route' => $route ? [
                'id' => (int) $route->id,
                'name' => $route->name,
                'code' => $route->code,
            ] : null,
            'vehicle' => $vehicle ? [
                'id' => (int) $vehicle->id,
                'label' => trim(($vehicle->name ? $vehicle->name . ' · ' : '') . $vehicle->plate_number),
                'plate_number' => $vehicle->plate_number,
                'name' => $vehicle->name,
                'capacity' => $vehicle->capacity,
                'driver_name' => $vehicle->driver_name,
                'driver_phone' => $vehicle->driver_phone,
            ] : null,
        ];
    }

    public function listTrips(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $date = $request->input('date') ?: Carbon::today()->toDateString();
        try {
            $date = Carbon::parse($date)->toDateString();
        } catch (\Throwable $e) {
            $date = Carbon::today()->toDateString();
        }

        $trips = TransportTrip::with(['route', 'vehicle'])
            ->where('schoolID', $schoolID)
            ->where('trip_date', $date)
            ->orderBy('start_at')
            ->get();

        // Keep scheduled until staff clicks Start (do not auto-open boarding).
        $payload = $trips->map(fn ($t) => $this->formatTrip($t))->values();

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $date,
                'summary' => [
                    'scheduled' => $payload->where('status', 'scheduled')->count(),
                    'boarding' => $payload->where('status', 'boarding')->count(),
                    'completed' => $payload->where('status', 'completed')->count(),
                ],
                'trips' => $payload,
            ],
        ]);
    }

    public function storeTrip(Request $request)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'transport_route_id' => 'required|integer',
            'transport_vehicle_id' => 'required|integer',
            'direction' => 'required|in:morning,evening,other',
            'start_at' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', (int) $request->transport_route_id)
            ->where('status', 'Active')
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found or inactive.'], 404);
        }

        $vehicle = TransportVehicle::where('schoolID', $schoolID)
            ->where('id', (int) $request->transport_vehicle_id)
            ->where('status', 'Active')
            ->first();
        if (!$vehicle) {
            return response()->json(['success' => false, 'message' => 'Vehicle not found or inactive.'], 404);
        }

        try {
            $startAt = Carbon::parse($request->start_at);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Invalid start time.'], 422);
        }

        $actor = $this->actor();
        $trip = TransportTrip::create([
            'schoolID' => $schoolID,
            'transport_route_id' => $route->id,
            'transport_vehicle_id' => $vehicle->id,
            'direction' => $request->direction,
            'trip_date' => $startAt->toDateString(),
            'start_at' => $startAt,
            'status' => 'scheduled',
            'capacity' => $vehicle->capacity,
            'driver_name' => $vehicle->driver_name,
            'driver_phone' => $vehicle->driver_phone,
            'created_by_type' => $actor['logged_by_type'],
            'created_by_id' => $actor['logged_by_id'],
            'notes' => $request->input('notes'),
        ]);

        $trip->load(['route', 'vehicle']);

        return response()->json([
            'success' => true,
            'message' => 'Trip created. When start time is reached, click Start to begin the journey.',
            'data' => $this->formatTrip($trip),
        ]);
    }

    public function showTrip($id)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $trip = TransportTrip::with(['route', 'vehicle'])
            ->where('schoolID', $schoolID)
            ->where('id', (int) $id)
            ->first();
        if (!$trip) {
            return response()->json(['success' => false, 'message' => 'Trip not found.'], 404);
        }

        $trip->load(['route', 'vehicle']);

        $accepted = TransportBoardingLog::with(['student', 'vehicle', 'route', 'registration'])
            ->where('transport_trip_id', $trip->id)
            ->where('event_type', 'board')
            ->orderByDesc('logged_at')
            ->get()
            ->map(fn ($log) => $this->formatLog($log))
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'trip' => $this->formatTrip($trip),
                'accepted' => $accepted,
            ],
        ]);
    }

    public function openTrip($id)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $trip = TransportTrip::with(['route', 'vehicle'])
            ->where('schoolID', $schoolID)
            ->where('id', (int) $id)
            ->first();
        if (!$trip) {
            return response()->json(['success' => false, 'message' => 'Trip not found.'], 404);
        }
        if ($trip->status === 'completed' || $trip->status === 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Trip is already ' . $trip->status . '.'], 422);
        }
        if (!$trip->isStartReached()) {
            return response()->json([
                'success' => false,
                'message' => 'Start time not reached yet (' . optional($trip->start_at)->format('H:i') . ').',
                'data' => $this->formatTrip($trip),
            ], 422);
        }

        if ($trip->status === 'scheduled') {
            $trip->status = 'boarding';
            $trip->boarding_opened_at = Carbon::now();
            $trip->save();
        }
        $trip->load(['route', 'vehicle']);

        return response()->json([
            'success' => true,
            'message' => 'Journey started. Tracking is live — you can accept students now.',
            'data' => $this->formatTrip($trip),
        ]);
    }

    public function completeTrip($id)
    {
        $schoolID = $this->authorizeSchool(true);
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $trip = TransportTrip::with(['route', 'vehicle'])
            ->where('schoolID', $schoolID)
            ->where('id', (int) $id)
            ->first();
        if (!$trip) {
            return response()->json(['success' => false, 'message' => 'Trip not found.'], 404);
        }
        if ($trip->status === 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Trip was cancelled.'], 422);
        }

        $trip->status = 'completed';
        $trip->completed_at = Carbon::now();
        $trip->save();
        $trip->load(['route', 'vehicle']);

        return response()->json([
            'success' => true,
            'message' => 'Trip completed.',
            'data' => $this->formatTrip($trip),
        ]);
    }

    private function resolveJourneyStatus(?TransportTrip $trip, ?array $loc, int $onBusCount): array
    {
        $ageSec = null;
        $speed = null;
        if ($loc && !empty($loc['recorded_at'])) {
            try {
                $ageSec = max(0, Carbon::now()->getTimestamp() - Carbon::parse($loc['recorded_at'])->getTimestamp());
            } catch (\Throwable $e) {
                $ageSec = null;
            }
            $speed = isset($loc['speed_kmh']) ? (float) $loc['speed_kmh'] : null;
        }
        $freshGps = $ageSec !== null && $ageSec <= 120;
        $moving = $speed !== null && $speed >= 5;

        if ($trip && $trip->status === 'completed') {
            return [
                'status' => 'arrived',
                'label' => 'Arrived',
                'hint' => '',
            ];
        }

        if ($trip && $trip->status === 'scheduled') {
            return [
                'status' => 'waiting',
                'label' => 'Waiting to start',
                'hint' => '',
            ];
        }

        if ($trip && $trip->status === 'boarding') {
            if ($loc && !$freshGps) {
                return [
                    'status' => 'no_signal',
                    'label' => 'No GPS signal',
                    'hint' => '',
                ];
            }
            if ($moving || ($freshGps && $onBusCount > 0 && $speed !== null && $speed >= 2)) {
                return [
                    'status' => 'on_road',
                    'label' => 'On the road',
                    'hint' => '',
                ];
            }
            if ($freshGps && $onBusCount > 0) {
                // Boarding started with live GPS but nearly stopped — still treat as on road once students are aboard
                $openedAgo = $trip->boarding_opened_at
                    ? max(0, Carbon::now()->getTimestamp() - $trip->boarding_opened_at->getTimestamp())
                    : null;
                if ($openedAgo !== null && $openedAgo >= 180) {
                    return [
                        'status' => 'on_road',
                        'label' => 'On the road',
                        'hint' => '',
                    ];
                }
            }

            return [
                'status' => 'boarding',
                'label' => 'Boarding',
                'hint' => '',
            ];
        }

        if ($onBusCount > 0) {
            return [
                'status' => 'on_road',
                'label' => 'On the road',
                'hint' => '',
            ];
        }

        return [
            'status' => 'parked',
            'label' => 'Parked',
            'hint' => '',
        ];
    }

    private function formatLocation(TransportVehicleLocation $loc, ?TransportVehicle $vehicle = null): array
    {
        $vehicle = $vehicle ?: $loc->vehicle;

        return [
            'id' => (int) $loc->id,
            'transport_vehicle_id' => (int) $loc->transport_vehicle_id,
            'latitude' => (float) $loc->latitude,
            'longitude' => (float) $loc->longitude,
            'accuracy_m' => $loc->accuracy_m !== null ? (float) $loc->accuracy_m : null,
            'speed_kmh' => $loc->speed_kmh !== null ? (float) $loc->speed_kmh : null,
            'heading' => $loc->heading !== null ? (int) $loc->heading : null,
            'recorded_at' => optional($loc->recorded_at)->format('Y-m-d H:i:s'),
            'recorded_at_display' => optional($loc->recorded_at)->format('d M Y H:i'),
            'map_url' => $loc->mapUrl(),
            'vehicle_label' => $vehicle
                ? trim(($vehicle->name ? $vehicle->name . ' · ' : '') . $vehicle->plate_number)
                : null,
        ];
    }

    private function latestLocationsByVehicle(int $schoolID): array
    {
        $ids = TransportVehicleLocation::where('schoolID', $schoolID)
            ->selectRaw('MAX(id) as id')
            ->groupBy('transport_vehicle_id')
            ->pluck('id');

        if ($ids->isEmpty()) {
            return [];
        }

        $map = [];
        TransportVehicleLocation::with('vehicle')
            ->whereIn('id', $ids)
            ->get()
            ->each(function (TransportVehicleLocation $loc) use (&$map) {
                $map[(int) $loc->transport_vehicle_id] = $this->formatLocation($loc);
            });

        return $map;
    }

    private function onBusCountsByVehicle(int $schoolID, string $date): array
    {
        $latestIds = TransportBoardingLog::where('schoolID', $schoolID)
            ->whereDate('trip_date', $date)
            ->selectRaw('MAX(id) as id')
            ->groupBy('transport_student_registration_id')
            ->pluck('id');

        if ($latestIds->isEmpty()) {
            return [];
        }

        $rows = TransportBoardingLog::whereIn('id', $latestIds)
            ->where('event_type', 'board')
            ->whereNotNull('transport_vehicle_id')
            ->select('transport_vehicle_id', DB::raw('COUNT(*) as c'))
            ->groupBy('transport_vehicle_id')
            ->pluck('c', 'transport_vehicle_id');

        $out = [];
        foreach ($rows as $vid => $c) {
            $out[(int) $vid] = (int) $c;
        }

        return $out;
    }
}
