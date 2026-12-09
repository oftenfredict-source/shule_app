<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Fee;
use App\Models\FeeInstallment;
use App\Models\FeeService;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentFeePayment;
use App\Models\TransportFeeStructure;
use App\Models\TransportPickupPoint;
use App\Models\TransportRoute;
use App\Models\TransportStudentRegistration;
use App\Services\SelectedAcademicYearService;
use App\Support\UserImageUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TransportStudentController extends Controller
{
    private function authorizeAdmin()
    {
        if (Session::get('user_type') !== 'Admin') {
            return redirect()->route('login')->with('error', 'Unauthorized access. Please login as Admin.');
        }
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return redirect()->route('login')->with('error', 'School session missing.');
        }

        return (int) $schoolID;
    }

    private function authorizeAdminJson()
    {
        if (Session::get('user_type') !== 'Admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School session missing.'], 401);
        }

        return (int) $schoolID;
    }

    private function resolveAcademicYearID(int $schoolID, ?int $requested = null): ?int
    {
        if ($requested) {
            $exists = AcademicYear::where('schoolID', $schoolID)
                ->where('academic_yearID', $requested)
                ->exists();
            if ($exists) {
                return $requested;
            }
        }

        $selected = app(SelectedAcademicYearService::class)->selectedYearIds($schoolID);
        if (!empty($selected[0])) {
            return (int) $selected[0];
        }

        $current = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->value('academic_yearID');

        return $current ? (int) $current : null;
    }

    private function studentFullName(Student $student): string
    {
        return trim(implode(' ', array_filter([
            $student->first_name,
            $student->middle_name,
            $student->last_name,
        ])));
    }

    private function studentClassName(Student $student): string
    {
        if ($student->subclass && $student->subclass->class) {
            return (string) ($student->subclass->class->class_name ?: '—');
        }
        if ($student->oldSubclass && $student->oldSubclass->class) {
            return (string) ($student->oldSubclass->class->class_name ?: '—');
        }

        return '—';
    }

    private function parentContact(Student $student): string
    {
        if ($student->parent && !empty($student->parent->phone)) {
            return (string) $student->parent->phone;
        }
        if (!empty($student->emergency_contact_phone)) {
            return (string) $student->emergency_contact_phone;
        }

        return '—';
    }

    private function routeAnnualFee(int $schoolID, int $academicYearID, int $routeId): float
    {
        // Prefer installment schedules configured per route (Fee Installments).
        if (Schema::hasTable('fee_installments') && Schema::hasColumn('fee_installments', 'transport_route_id')) {
            $rows = FeeInstallment::query()
                ->where('academic_yearID', $academicYearID)
                ->where('transport_route_id', $routeId)
                ->where('status', 'Active')
                ->whereHas('fee', function ($q) use ($schoolID) {
                    $q->where('schoolID', $schoolID)->where('status', 'Active');
                })
                ->orderByDesc('updated_at')
                ->get(['feeID', 'amount', 'updated_at']);

            if ($rows->isNotEmpty()) {
                $latestFeeID = (int) $rows->first()->feeID;
                $fromInstallments = (float) $rows->where('feeID', $latestFeeID)->sum('amount');
                if ($fromInstallments > 0) {
                    return $fromInstallments;
                }
            }
        }

        return (float) TransportFeeStructure::where('schoolID', $schoolID)
            ->where('academic_yearID', $academicYearID)
            ->where('transport_route_id', $routeId)
            ->where('status', 'Active')
            ->sum('amount');
    }

    private function resolveTransportFeeID(int $schoolID, Student $student, ?float $preferredAmount = null): ?int
    {
        $serviceIds = FeeService::where('schoolID', $schoolID)
            ->where(function ($q) {
                $q->where('service_type', 'transport')
                    ->orWhereRaw('LOWER(service_key) = ?', ['transport']);
            })
            ->pluck('serviceID');

        if ($serviceIds->isEmpty()) {
            return null;
        }

        $classID = $student->subclass?->classID
            ?: $student->oldSubclass?->classID;

        $query = Fee::where('schoolID', $schoolID)
            ->whereIn('serviceID', $serviceIds)
            ->where('status', 'Active');

        if ($classID) {
            $classQuery = (clone $query)->where('classID', $classID);
            if ($preferredAmount !== null && $preferredAmount > 0) {
                $matched = (clone $classQuery)
                    ->whereRaw('ABS(amount - ?) < 0.01', [$preferredAmount])
                    ->orderByDesc('feeID')
                    ->value('feeID');
                if ($matched) {
                    return (int) $matched;
                }
            }
            $feeID = $classQuery->orderByDesc('feeID')->value('feeID');
            if ($feeID) {
                return (int) $feeID;
            }
        }

        if ($preferredAmount !== null && $preferredAmount > 0) {
            $matched = (clone $query)
                ->whereRaw('ABS(amount - ?) < 0.01', [$preferredAmount])
                ->orderByDesc('feeID')
                ->value('feeID');
            if ($matched) {
                return (int) $matched;
            }
        }

        $feeID = $query->orderByDesc('feeID')->value('feeID');

        return $feeID ? (int) $feeID : null;
    }

    private function transportServiceFeeIds(int $schoolID): array
    {
        $serviceIds = FeeService::where('schoolID', $schoolID)
            ->where(function ($q) {
                $q->where('service_type', 'transport')
                    ->orWhereRaw('LOWER(service_key) = ?', ['transport']);
            })
            ->pluck('serviceID')
            ->all();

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

    private function derivePaymentStatus(int $schoolID, ?int $feeID, int $studentID, float $expectedAmount): string
    {
        if ($expectedAmount <= 0) {
            return 'Paid';
        }

        if (!Schema::hasTable('student_fee_payments')) {
            return 'Unpaid';
        }

        $feeIds = $this->transportServiceFeeIds($schoolID);
        if ($feeID) {
            $feeIds[] = (int) $feeID;
            $feeIds = array_values(array_unique($feeIds));
        }
        if (empty($feeIds)) {
            return 'Unpaid';
        }

        $paid = (float) StudentFeePayment::where('schoolID', $schoolID)
            ->where('studentID', $studentID)
            ->whereIn('feeID', $feeIds)
            ->sum('amount_paid');

        if ($paid <= 0) {
            return 'Unpaid';
        }
        if ($paid + 0.009 >= $expectedAmount) {
            return 'Paid';
        }

        return 'Partial';
    }

    private function formatRegistration(TransportStudentRegistration $row, ?School $school = null): array
    {
        $student = $row->student;
        $photo = $student
            ? UserImageUrl::forGender($student->photo, $student->gender)
            : asset('images/male.png');

        return [
            'id' => $row->id,
            'studentID' => $row->studentID,
            'admission_number' => $student?->admission_number,
            'photo' => $photo,
            'full_name' => $student ? $this->studentFullName($student) : '—',
            'school' => $school?->school_name ?: ($student?->school?->school_name ?: '—'),
            'class_name' => $student ? $this->studentClassName($student) : '—',
            'parent_contact' => $student ? $this->parentContact($student) : '—',
            'route_id' => $row->transport_route_id,
            'route_name' => $row->route?->name ?: '—',
            'pickup_point_id' => $row->transport_pickup_point_id,
            'pickup_point_name' => $row->pickupPoint?->name ?: '—',
            'transport_fee' => (float) $row->transport_fee_amount,
            'payment_status' => $row->payment_status,
            'pass_status' => $row->pass_status,
            'pass_code' => $row->pass_code,
            'pass_issued_at' => optional($row->pass_issued_at)->format('Y-m-d H:i'),
            'pass_activated_at' => optional($row->pass_activated_at)->format('Y-m-d H:i'),
            'status' => $row->status,
            'registered_at' => optional($row->registered_at)->format('Y-m-d H:i'),
            'notes' => $row->notes,
            'withdraw_reason' => $row->withdraw_reason,
            'print_url' => route('admin.transport.students.pass.print', ['id' => $row->id]),
        ];
    }

    private function findSchoolRegistration(int $schoolID, int $id): ?TransportStudentRegistration
    {
        return TransportStudentRegistration::with([
            'student.subclass.class',
            'student.oldSubclass.class',
            'student.parent',
            'student.school',
            'route',
            'pickupPoint',
            'academicYear',
            'school',
        ])
            ->where('schoolID', $schoolID)
            ->where('id', $id)
            ->first();
    }

    public function index(Request $request)
    {
        $schoolID = $this->authorizeAdmin();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $school = School::find($schoolID);
        $academicYears = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->get();

        $selectedYearID = $this->resolveAcademicYearID(
            $schoolID,
            $request->filled('academic_yearID') ? (int) $request->academic_yearID : null
        );

        $routes = TransportRoute::where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->with(['pickupPoints' => fn ($q) => $q->where('status', 'Active')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $registrations = TransportStudentRegistration::with([
            'student.subclass.class',
            'student.oldSubclass.class',
            'student.parent',
            'student.school',
            'route',
            'pickupPoint',
        ])
            ->where('schoolID', $schoolID)
            ->when($selectedYearID, fn ($q) => $q->where('academic_yearID', $selectedYearID))
            ->orderByDesc('registered_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($row) => $this->formatRegistration($row, $school));

        $selectedYear = $academicYears->firstWhere('academic_yearID', $selectedYearID);

        return view('Admin.transport_students', compact(
            'school',
            'academicYears',
            'selectedYearID',
            'selectedYear',
            'routes',
            'registrations'
        ));
    }

    private function mapLookupStudent(Student $student, int $schoolID): array
    {
        return [
            'studentID' => $student->studentID,
            'admission_number' => $student->admission_number,
            'full_name' => $this->studentFullName($student),
            'photo' => UserImageUrl::forGender($student->photo, $student->gender),
            'school' => $student->school?->school_name
                ?: School::where('schoolID', $schoolID)->value('school_name'),
            'class_name' => $this->studentClassName($student),
            'parent_contact' => $this->parentContact($student),
            'gender' => $student->gender,
        ];
    }

    private function existingRegistrationPayload(int $schoolID, int $studentID, ?int $academicYearID): ?array
    {
        if (!$academicYearID) {
            return null;
        }

        $existing = TransportStudentRegistration::where('schoolID', $schoolID)
            ->where('studentID', $studentID)
            ->where('academic_yearID', $academicYearID)
            ->first();

        if (!$existing) {
            return null;
        }

        return [
            'id' => $existing->id,
            'route_id' => $existing->transport_route_id,
            'pickup_point_id' => $existing->transport_pickup_point_id,
            'transport_fee' => (float) $existing->transport_fee_amount,
            'payment_status' => $existing->payment_status,
            'pass_status' => $existing->pass_status,
            'status' => $existing->status,
            'is_registered' => in_array($existing->status, ['Active', 'Inactive'], true),
            'withdraw_reason' => $existing->withdraw_reason,
        ];
    }

    public function lookupStudent(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $studentKey = trim((string) $request->input(
            'student_id',
            $request->input('q', $request->query('student_id', $request->query('q', '')))
        ));
        if ($studentKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Enter Student ID, admission number, or name.',
            ], 422);
        }

        $academicYearID = $this->resolveAcademicYearID(
            $schoolID,
            $request->filled('academic_yearID') ? (int) $request->academic_yearID : null
        );

        $baseQuery = Student::with(['subclass.class', 'oldSubclass.class', 'parent', 'school'])
            ->where('schoolID', $schoolID)
            ->where('status', 'Active');

        // Exact ID / admission first
        $exactQuery = clone $baseQuery;
        if (ctype_digit($studentKey)) {
            $exactQuery->where(function ($q) use ($studentKey) {
                $q->where('studentID', (int) $studentKey)
                    ->orWhere('admission_number', $studentKey);
            });
        } else {
            $exactQuery->where('admission_number', $studentKey);
        }

        $exact = $exactQuery->first();
        if ($exact) {
            return response()->json([
                'success' => true,
                'match_type' => 'exact',
                'student' => $this->mapLookupStudent($exact, $schoolID),
                'existing_registration' => $this->existingRegistrationPayload(
                    $schoolID,
                    (int) $exact->studentID,
                    $academicYearID
                ),
                'matches' => [],
                'academic_yearID' => $academicYearID,
            ]);
        }

        // Name / partial admission search
        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $studentKey) . '%';
        $matches = (clone $baseQuery)
            ->where(function ($q) use ($like, $studentKey) {
                $q->where('admission_number', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('middle_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhereRaw(
                        "CONCAT_WS(' ', first_name, middle_name, last_name) LIKE ?",
                        [$like]
                    )
                    ->orWhereRaw(
                        "CONCAT_WS(' ', first_name, last_name) LIKE ?",
                        [$like]
                    );

                if (ctype_digit($studentKey)) {
                    $q->orWhere('studentID', (int) $studentKey);
                }
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->limit(15)
            ->get();

        if ($matches->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No student found for this school.',
            ], 404);
        }

        if ($matches->count() === 1) {
            $student = $matches->first();

            return response()->json([
                'success' => true,
                'match_type' => 'single',
                'student' => $this->mapLookupStudent($student, $schoolID),
                'existing_registration' => $this->existingRegistrationPayload(
                    $schoolID,
                    (int) $student->studentID,
                    $academicYearID
                ),
                'matches' => [],
                'academic_yearID' => $academicYearID,
            ]);
        }

        return response()->json([
            'success' => true,
            'match_type' => 'multiple',
            'student' => null,
            'existing_registration' => null,
            'matches' => $matches->map(fn ($s) => $this->mapLookupStudent($s, $schoolID))->values(),
            'academic_yearID' => $academicYearID,
        ]);
    }

    public function routeFee(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $routeId = (int) $request->input('transport_route_id');
        $academicYearID = $this->resolveAcademicYearID(
            $schoolID,
            $request->filled('academic_yearID') ? (int) $request->academic_yearID : null
        );

        if (!$routeId || !$academicYearID) {
            return response()->json([
                'success' => false,
                'message' => 'Route and academic year are required.',
            ], 422);
        }

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', $routeId)
            ->where('status', 'Active')
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found.'], 404);
        }

        $amount = $this->routeAnnualFee($schoolID, $academicYearID, $routeId);
        $pickups = TransportPickupPoint::where('schoolID', $schoolID)
            ->where('transport_route_id', $routeId)
            ->where('status', 'Active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'transport_fee' => $amount,
            'pickup_points' => $pickups,
        ]);
    }

    public function store(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'studentID' => 'required|integer',
            'academic_yearID' => 'nullable|integer',
            'transport_route_id' => 'required|integer',
            'transport_pickup_point_id' => 'nullable|integer',
            'pass_status' => 'nullable|in:Not Issued,Active,Suspended,Revoked',
            'payment_status' => 'nullable|in:Unpaid,Partial,Paid',
            'notes' => 'nullable|string|max:500',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $academicYearID = $this->resolveAcademicYearID(
            $schoolID,
            $request->filled('academic_yearID') ? (int) $request->academic_yearID : null
        );
        if (!$academicYearID) {
            return response()->json([
                'success' => false,
                'message' => 'Select an academic year first.',
            ], 422);
        }

        $student = Student::with(['subclass.class', 'oldSubclass.class', 'parent', 'school'])
            ->where('schoolID', $schoolID)
            ->where('studentID', (int) $request->studentID)
            ->where('status', 'Active')
            ->first();
        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found.'], 404);
        }

        $alreadyRegistered = TransportStudentRegistration::where('schoolID', $schoolID)
            ->where('studentID', $student->studentID)
            ->where('academic_yearID', $academicYearID)
            ->whereIn('status', ['Active', 'Inactive'])
            ->exists();
        if ($alreadyRegistered) {
            return response()->json([
                'success' => false,
                'message' => 'This student is already registered for transport.',
            ], 422);
        }

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', (int) $request->transport_route_id)
            ->where('status', 'Active')
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found.'], 422);
        }

        $pickupId = $request->filled('transport_pickup_point_id')
            ? (int) $request->transport_pickup_point_id
            : null;
        if ($pickupId) {
            $pickup = TransportPickupPoint::where('schoolID', $schoolID)
                ->where('id', $pickupId)
                ->where('transport_route_id', $route->id)
                ->where('status', 'Active')
                ->first();
            if (!$pickup) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup point does not belong to the selected route.',
                ], 422);
            }
        }

        $feeAmount = $this->routeAnnualFee($schoolID, $academicYearID, $route->id);
        $feeID = $this->resolveTransportFeeID($schoolID, $student, $feeAmount);
        $paymentStatus = $request->input('payment_status')
            ?: $this->derivePaymentStatus($schoolID, $feeID, $student->studentID, $feeAmount);
        $passStatus = $request->input('pass_status', 'Not Issued');

        $registration = DB::transaction(function () use (
            $schoolID,
            $student,
            $academicYearID,
            $route,
            $pickupId,
            $feeID,
            $feeAmount,
            $paymentStatus,
            $passStatus,
            $request
        ) {
            return TransportStudentRegistration::updateOrCreate(
                [
                    'schoolID' => $schoolID,
                    'studentID' => $student->studentID,
                    'academic_yearID' => $academicYearID,
                ],
                [
                    'transport_route_id' => $route->id,
                    'transport_pickup_point_id' => $pickupId,
                    'feeID' => $feeID,
                    'transport_fee_amount' => $feeAmount,
                    'payment_status' => $paymentStatus,
                    'pass_status' => $passStatus,
                    'status' => 'Active',
                    'registered_at' => now(),
                    'withdrawn_at' => null,
                    'withdraw_reason' => null,
                    'notes' => $request->input('notes'),
                ]
            );
        });

        $registration->load([
            'student.subclass.class',
            'student.oldSubclass.class',
            'student.parent',
            'student.school',
            'route',
            'pickupPoint',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transport student registered successfully.',
            'registration' => $this->formatRegistration($registration, School::find($schoolID)),
        ]);
    }

    public function update(Request $request, $id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $registration = TransportStudentRegistration::where('schoolID', $schoolID)
            ->where('id', (int) $id)
            ->first();
        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'Registration not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'transport_route_id' => 'nullable|integer',
            'transport_pickup_point_id' => 'nullable|integer',
            'payment_status' => 'nullable|in:Unpaid,Partial,Paid',
            'pass_status' => 'nullable|in:Not Issued,Active,Suspended,Revoked',
            'status' => 'nullable|in:Active,Inactive,Withdrawn',
            'notes' => 'nullable|string|max:500',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $routeId = $request->filled('transport_route_id')
            ? (int) $request->transport_route_id
            : (int) $registration->transport_route_id;

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', $routeId)
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found.'], 422);
        }

        $pickupId = $request->exists('transport_pickup_point_id')
            ? ($request->filled('transport_pickup_point_id') ? (int) $request->transport_pickup_point_id : null)
            : $registration->transport_pickup_point_id;

        if ($pickupId) {
            $okPickup = TransportPickupPoint::where('schoolID', $schoolID)
                ->where('id', $pickupId)
                ->where('transport_route_id', $routeId)
                ->exists();
            if (!$okPickup) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup point does not belong to the selected route.',
                ], 422);
            }
        }

        $feeAmount = $this->routeAnnualFee($schoolID, (int) $registration->academic_yearID, $routeId);
        $status = $request->input('status', $registration->status);

        $registration->update([
            'transport_route_id' => $routeId,
            'transport_pickup_point_id' => $pickupId,
            'transport_fee_amount' => $feeAmount,
            'payment_status' => $request->input('payment_status', $registration->payment_status),
            'pass_status' => $request->input('pass_status', $registration->pass_status),
            'status' => $status,
            'withdrawn_at' => $status === 'Withdrawn' ? ($registration->withdrawn_at ?: now()) : null,
            'notes' => $request->has('notes') ? $request->input('notes') : $registration->notes,
        ]);

        $registration->load([
            'student.subclass.class',
            'student.oldSubclass.class',
            'student.parent',
            'student.school',
            'route',
            'pickupPoint',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transport registration updated.',
            'registration' => $this->formatRegistration($registration, School::find($schoolID)),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'withdraw_reason' => 'required|string|min:3|max:500',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $registration = TransportStudentRegistration::where('schoolID', $schoolID)
            ->where('id', (int) $id)
            ->first();
        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'Registration not found.'], 404);
        }

        $reason = trim((string) $request->input('withdraw_reason'));

        $updates = [
            'status' => 'Withdrawn',
            'withdrawn_at' => now(),
            'withdraw_reason' => $reason,
        ];
        if ($registration->pass_status === 'Active') {
            $updates['pass_status'] = 'Revoked';
            $updates['pass_revoked_at'] = now();
        }
        $registration->update($updates);

        return response()->json([
            'success' => true,
            'message' => 'Transport registration withdrawn.',
        ]);
    }

    public function issuePass($id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $registration = $this->findSchoolRegistration($schoolID, (int) $id);
        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'Registration not found.'], 404);
        }
        if ($registration->status === 'Withdrawn') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot issue PASS for a withdrawn registration.',
            ], 422);
        }

        $registration->ensurePassCode();
        $registration->update([
            'pass_status' => 'Active',
            'pass_issued_at' => $registration->pass_issued_at ?: now(),
            'pass_activated_at' => now(),
            'pass_revoked_at' => null,
        ]);
        $registration->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Transport PASS issued and activated.',
            'registration' => $this->formatRegistration($registration, School::find($schoolID)),
            'print_url' => route('admin.transport.students.pass.print', ['id' => $registration->id]),
        ]);
    }

    public function activatePass($id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $registration = $this->findSchoolRegistration($schoolID, (int) $id);
        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'Registration not found.'], 404);
        }
        if ($registration->status === 'Withdrawn') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot activate PASS for a withdrawn registration.',
            ], 422);
        }
        if (in_array($registration->pass_status, ['Revoked'], true) && empty($registration->pass_code)) {
            return response()->json([
                'success' => false,
                'message' => 'PASS was revoked. Issue a new PASS first.',
            ], 422);
        }

        $registration->ensurePassCode();
        $registration->update([
            'pass_status' => 'Active',
            'pass_issued_at' => $registration->pass_issued_at ?: now(),
            'pass_activated_at' => now(),
            'pass_revoked_at' => null,
        ]);
        $registration->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Transport PASS activated.',
            'registration' => $this->formatRegistration($registration, School::find($schoolID)),
        ]);
    }

    public function suspendPass($id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $registration = $this->findSchoolRegistration($schoolID, (int) $id);
        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'Registration not found.'], 404);
        }
        if ($registration->pass_status !== 'Active') {
            return response()->json([
                'success' => false,
                'message' => 'Only an Active PASS can be suspended.',
            ], 422);
        }

        $registration->update([
            'pass_status' => 'Suspended',
        ]);
        $registration->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Transport PASS suspended.',
            'registration' => $this->formatRegistration($registration, School::find($schoolID)),
        ]);
    }

    public function printPass($id)
    {
        $schoolID = $this->authorizeAdmin();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $registration = $this->findSchoolRegistration($schoolID, (int) $id);
        if (!$registration) {
            return redirect()
                ->route('admin.transport.students')
                ->with('error', 'Registration not found.');
        }
        if ($registration->status === 'Withdrawn') {
            return redirect()
                ->route('admin.transport.students')
                ->with('error', 'Cannot print PASS for a withdrawn registration.');
        }

        // Auto-issue if never issued
        if (empty($registration->pass_code) || $registration->pass_status === 'Not Issued') {
            $registration->ensurePassCode();
            $registration->update([
                'pass_status' => 'Active',
                'pass_issued_at' => $registration->pass_issued_at ?: now(),
                'pass_activated_at' => $registration->pass_activated_at ?: now(),
                'pass_revoked_at' => null,
            ]);
            $registration->refresh();
            $registration->load([
                'student.subclass.class',
                'student.oldSubclass.class',
                'student.parent',
                'student.school',
                'route',
                'pickupPoint',
                'academicYear',
                'school',
            ]);
        }

        $school = School::find($schoolID);
        $student = $registration->student;

        $schoolLogo = asset('images/shuleXpert.jpg');
        if ($school && !empty($school->school_logo)) {
            $logoRel = ltrim(str_replace('\\', '/', (string) $school->school_logo), '/');
            foreach ([
                public_path($logoRel),
                public_path('schoolLogos/' . basename($logoRel)),
            ] as $logoPath) {
                if (@is_file($logoPath)) {
                    $schoolLogo = asset($logoRel);
                    if (str_contains($logoPath, 'schoolLogos')) {
                        $schoolLogo = asset('schoolLogos/' . basename($logoRel));
                    }
                    break;
                }
            }
        }

        $addressParts = array_filter([
            $school?->address,
            $school?->ward,
            $school?->district,
            $school?->region,
        ]);

        $pass = [
            'pass_code' => $registration->pass_code,
            'pass_status' => $registration->pass_status,
            'qr_payload' => $registration->qrPayload(),
            'issued_at' => optional($registration->pass_issued_at)->format('d M Y'),
            'activated_at' => optional($registration->pass_activated_at)->format('d M Y'),
            'photo' => $student
                ? UserImageUrl::forGender($student->photo, $student->gender)
                : asset('images/male.png'),
            'full_name' => $student ? $this->studentFullName($student) : '—',
            'admission_number' => $student?->admission_number ?: $registration->studentID,
            'class_name' => $student ? $this->studentClassName($student) : '—',
            'school_name' => $school?->school_name ?: ($student?->school?->school_name ?: '—'),
            'school_logo' => $schoolLogo,
            'school_phone' => $school?->phone ?: '—',
            'school_email' => $school?->email ?: '—',
            'school_address' => $addressParts ? implode(', ', $addressParts) : '—',
            'route_name' => $registration->route?->name ?: '—',
            'pickup_name' => $registration->pickupPoint?->name ?: '—',
            'parent_contact' => $student ? $this->parentContact($student) : '—',
            'academic_year' => $registration->academicYear?->year_name
                ?: ($registration->academicYear?->year ?: '—'),
            'payment_status' => $registration->payment_status,
        ];

        return view('Admin.transport_pass_print', compact('school', 'registration', 'pass'));
    }
}
