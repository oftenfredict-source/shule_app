<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\TransportFeeStructure;
use App\Models\TransportPickupPoint;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TransportController extends Controller
{
    private function authorizeAdmin()
    {
        $userType = Session::get('user_type');
        if ($userType !== 'Admin') {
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
        $userType = Session::get('user_type');
        if ($userType !== 'Admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School session missing.'], 401);
        }

        return (int) $schoolID;
    }

    public function setup(Request $request)
    {
        $schoolID = $this->authorizeAdmin();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $academicYears = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->get();

        $selectedYearID = (int) ($request->get('academic_yearID')
            ?: optional($academicYears->firstWhere('is_current', 1))->academic_yearID
            ?: optional($academicYears->first())->academic_yearID);

        $routes = TransportRoute::where('schoolID', $schoolID)
            ->withCount(['pickupPoints'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $pickupPoints = TransportPickupPoint::where('schoolID', $schoolID)
            ->with('route')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $vehicles = TransportVehicle::where('schoolID', $schoolID)
            ->with('route')
            ->orderBy('plate_number')
            ->get();

        $selectedYear = $academicYears->firstWhere('academic_yearID', $selectedYearID);

        return view('Admin.transport_setup', compact(
            'routes',
            'pickupPoints',
            'vehicles',
            'academicYears',
            'selectedYearID',
            'selectedYear'
        ));
    }

    public function storeRoute(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:120',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $exists = TransportRoute::where('schoolID', $schoolID)
            ->where('name', $request->name)
            ->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'A route with this name already exists.'], 422);
        }

        $route = TransportRoute::create([
            'schoolID' => $schoolID,
            'name' => trim($request->name),
            'code' => $request->code ? trim($request->code) : null,
            'description' => $request->description,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Route saved.', 'route' => $route]);
    }

    public function updateRoute(Request $request, $id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $route = TransportRoute::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:120',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $duplicate = TransportRoute::where('schoolID', $schoolID)
            ->where('name', $request->name)
            ->where('id', '!=', $route->id)
            ->exists();
        if ($duplicate) {
            return response()->json(['success' => false, 'message' => 'A route with this name already exists.'], 422);
        }

        $route->update([
            'name' => trim($request->name),
            'code' => $request->code ? trim($request->code) : null,
            'description' => $request->description,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Route updated.', 'route' => $route]);
    }

    public function destroyRoute($id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $route = TransportRoute::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found.'], 404);
        }

        $route->delete();

        return response()->json(['success' => true, 'message' => 'Route deleted.']);
    }

    public function storePickupPoint(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        // Bulk register: one route + many pickup points
        if ($request->has('pickup_points') && is_array($request->pickup_points)) {
            return $this->storePickupPointsBulk($request, $schoolID);
        }

        $validator = Validator::make($request->all(), [
            'transport_route_id' => 'required|integer',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', $request->transport_route_id)
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found for this school.'], 422);
        }

        $exists = TransportPickupPoint::where('transport_route_id', $route->id)
            ->where('name', $request->name)
            ->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Pickup point already exists on this route.'], 422);
        }

        $point = TransportPickupPoint::create([
            'schoolID' => $schoolID,
            'transport_route_id' => $route->id,
            'name' => trim($request->name),
            'description' => $request->description,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Pickup point saved.', 'pickup_point' => $point]);
    }

    private function storePickupPointsBulk(Request $request, int $schoolID)
    {
        $validator = Validator::make($request->all(), [
            'transport_route_id' => 'required|integer',
            'status' => 'required|in:Active,Inactive',
            'pickup_points' => 'required|array|min:1',
            'pickup_points.*.name' => 'required|string|max:150',
            'pickup_points.*.description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', $request->transport_route_id)
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found for this school.'], 422);
        }

        $names = [];
        foreach ($request->pickup_points as $row) {
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $key = mb_strtolower($name);
            if (isset($names[$key])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Duplicate pickup point in the form: ' . $name,
                ], 422);
            }
            $names[$key] = $name;
        }

        if ($names === []) {
            return response()->json(['success' => false, 'message' => 'Add at least one pickup point name.'], 422);
        }

        $existing = TransportPickupPoint::where('transport_route_id', $route->id)
            ->whereIn('name', array_values($names))
            ->pluck('name')
            ->all();
        if ($existing !== []) {
            return response()->json([
                'success' => false,
                'message' => 'Already exists on this route: ' . implode(', ', $existing),
            ], 422);
        }

        $created = [];
        DB::transaction(function () use ($request, $schoolID, $route, &$created) {
            foreach ($request->pickup_points as $index => $row) {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $created[] = TransportPickupPoint::create([
                    'schoolID' => $schoolID,
                    'transport_route_id' => $route->id,
                    'name' => $name,
                    'description' => $row['description'] ?? null,
                    'sort_order' => $index,
                    'status' => $request->status,
                ]);
            }
        });

        $count = count($created);

        return response()->json([
            'success' => true,
            'message' => $count === 1
                ? 'Pickup point registered successfully.'
                : "{$count} pickup points registered successfully.",
            'count' => $count,
            'pickup_points' => $created,
        ]);
    }

    public function updatePickupPoint(Request $request, $id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $point = TransportPickupPoint::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$point) {
            return response()->json(['success' => false, 'message' => 'Pickup point not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'transport_route_id' => 'required|integer',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', $request->transport_route_id)
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found for this school.'], 422);
        }

        $duplicate = TransportPickupPoint::where('transport_route_id', $route->id)
            ->where('name', $request->name)
            ->where('id', '!=', $point->id)
            ->exists();
        if ($duplicate) {
            return response()->json(['success' => false, 'message' => 'Pickup point already exists on this route.'], 422);
        }

        $point->update([
            'transport_route_id' => $route->id,
            'name' => trim($request->name),
            'description' => $request->description,
            'sort_order' => (int) ($request->sort_order ?? 0),
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Pickup point updated.', 'pickup_point' => $point]);
    }

    public function destroyPickupPoint($id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $point = TransportPickupPoint::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$point) {
            return response()->json(['success' => false, 'message' => 'Pickup point not found.'], 404);
        }

        $point->delete();

        return response()->json(['success' => true, 'message' => 'Pickup point deleted.']);
    }

    public function storeTerm(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'academic_yearID' => 'required|integer',
            'term_name' => 'required|string|max:50',
            'term_number' => 'required|integer|min:1|max:12',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'nullable|in:Active,Closed',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $year = AcademicYear::where('schoolID', $schoolID)
            ->where('academic_yearID', $request->academic_yearID)
            ->first();
        if (!$year) {
            return response()->json(['success' => false, 'message' => 'Academic year not found.'], 422);
        }

        $exists = Term::where('schoolID', $schoolID)
            ->where('year', $year->year)
            ->where('term_number', (int) $request->term_number)
            ->exists();
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Term ' . $request->term_number . ' already exists for this academic year.',
            ], 422);
        }

        $term = Term::create([
            'academic_yearID' => $year->academic_yearID,
            'schoolID' => $schoolID,
            'term_name' => trim($request->term_name),
            'term_number' => (int) $request->term_number,
            'year' => (int) $year->year,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status ?: 'Active',
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Term registered successfully.',
            'term' => $term,
        ]);
    }

    public function saveFeeStructure(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'academic_yearID' => 'required|integer',
            'fees' => 'required|array|min:1',
            'fees.*.transport_route_id' => 'required|integer',
            'fees.*.termID' => 'required|integer',
            'fees.*.amount' => 'required|numeric|min:0',
            'fees.*.status' => 'nullable|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $year = AcademicYear::where('schoolID', $schoolID)
            ->where('academic_yearID', $request->academic_yearID)
            ->first();
        if (!$year) {
            return response()->json(['success' => false, 'message' => 'Academic year not found.'], 422);
        }

        $terms = Term::where('schoolID', $schoolID)
            ->where(function ($q) use ($year) {
                $q->where('academic_yearID', $year->academic_yearID)
                    ->orWhere(function ($yearQ) use ($year) {
                        $yearQ->whereNull('academic_yearID')->where('year', $year->year);
                    });
            })
            ->get()
            ->keyBy('termID');

        if ($terms->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No terms registered for this academic year. Register terms first.',
            ], 422);
        }

        $routeIds = TransportRoute::where('schoolID', $schoolID)->pluck('id')->all();

        DB::transaction(function () use ($request, $schoolID, $year, $routeIds, $terms) {
            foreach ($request->fees as $row) {
                $routeId = (int) $row['transport_route_id'];
                $termID = (int) $row['termID'];
                if (!in_array($routeId, $routeIds, true) || !$terms->has($termID)) {
                    continue;
                }

                $term = $terms->get($termID);

                TransportFeeStructure::updateOrCreate(
                    [
                        'schoolID' => $schoolID,
                        'academic_yearID' => $year->academic_yearID,
                        'transport_route_id' => $routeId,
                        'termID' => $termID,
                    ],
                    [
                        'term_number' => (int) $term->term_number,
                        'term_label' => $term->term_name,
                        'period_label' => $this->formatTermPeriod($term->start_date, $term->end_date),
                        'amount' => $row['amount'],
                        'currency' => 'TZS',
                        'status' => $row['status'] ?? 'Active',
                    ]
                );
            }
        });

        return response()->json(['success' => true, 'message' => 'Transport fee structure saved.']);
    }

    public function destroyRouteFeeStructure(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'academic_yearID' => 'required|integer',
            'transport_route_id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $route = TransportRoute::where('schoolID', $schoolID)
            ->where('id', (int) $request->transport_route_id)
            ->first();
        if (!$route) {
            return response()->json(['success' => false, 'message' => 'Route not found.'], 404);
        }

        $deleted = TransportFeeStructure::where('schoolID', $schoolID)
            ->where('academic_yearID', (int) $request->academic_yearID)
            ->where('transport_route_id', $route->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => $deleted > 0
                ? "Fee structure for \"{$route->name}\" deleted."
                : "No fee structure found for \"{$route->name}\".",
            'deleted' => $deleted,
        ]);
    }

    public function storeVehicle(Request $request)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $validator = Validator::make($request->all(), [
            'plate_number' => 'required|string|max:40',
            'name' => 'nullable|string|max:120',
            'vehicle_type' => 'required|in:Bus,Van,Car,Minibus',
            'capacity' => 'nullable|integer|min:1|max:200',
            'transport_route_id' => 'nullable|integer',
            'driver_name' => 'nullable|string|max:120',
            'driver_phone' => 'nullable|string|max:40',
            'status' => 'required|in:Active,Inactive',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $plate = strtoupper(trim((string) $request->plate_number));
        $exists = TransportVehicle::where('schoolID', $schoolID)
            ->where('plate_number', $plate)
            ->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'A vehicle with this plate number already exists.'], 422);
        }

        $routeId = $request->filled('transport_route_id') ? (int) $request->transport_route_id : null;
        if ($routeId) {
            $routeOk = TransportRoute::where('schoolID', $schoolID)->where('id', $routeId)->exists();
            if (!$routeOk) {
                return response()->json(['success' => false, 'message' => 'Route not found.'], 422);
            }
        }

        $vehicle = TransportVehicle::create([
            'schoolID' => $schoolID,
            'transport_route_id' => $routeId,
            'plate_number' => $plate,
            'name' => $request->name ? trim($request->name) : null,
            'vehicle_type' => $request->vehicle_type,
            'capacity' => $request->filled('capacity') ? (int) $request->capacity : null,
            'driver_name' => $request->driver_name ? trim($request->driver_name) : null,
            'driver_phone' => $request->driver_phone ? trim($request->driver_phone) : null,
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Vehicle registered.', 'vehicle' => $vehicle]);
    }

    public function updateVehicle(Request $request, $id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $vehicle = TransportVehicle::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$vehicle) {
            return response()->json(['success' => false, 'message' => 'Vehicle not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'plate_number' => 'required|string|max:40',
            'name' => 'nullable|string|max:120',
            'vehicle_type' => 'required|in:Bus,Van,Car,Minibus',
            'capacity' => 'nullable|integer|min:1|max:200',
            'transport_route_id' => 'nullable|integer',
            'driver_name' => 'nullable|string|max:120',
            'driver_phone' => 'nullable|string|max:40',
            'status' => 'required|in:Active,Inactive',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $plate = strtoupper(trim((string) $request->plate_number));
        $duplicate = TransportVehicle::where('schoolID', $schoolID)
            ->where('plate_number', $plate)
            ->where('id', '!=', $vehicle->id)
            ->exists();
        if ($duplicate) {
            return response()->json(['success' => false, 'message' => 'A vehicle with this plate number already exists.'], 422);
        }

        $routeId = $request->filled('transport_route_id') ? (int) $request->transport_route_id : null;
        if ($routeId) {
            $routeOk = TransportRoute::where('schoolID', $schoolID)->where('id', $routeId)->exists();
            if (!$routeOk) {
                return response()->json(['success' => false, 'message' => 'Route not found.'], 422);
            }
        }

        $vehicle->update([
            'transport_route_id' => $routeId,
            'plate_number' => $plate,
            'name' => $request->name ? trim($request->name) : null,
            'vehicle_type' => $request->vehicle_type,
            'capacity' => $request->filled('capacity') ? (int) $request->capacity : null,
            'driver_name' => $request->driver_name ? trim($request->driver_name) : null,
            'driver_phone' => $request->driver_phone ? trim($request->driver_phone) : null,
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Vehicle updated.', 'vehicle' => $vehicle]);
    }

    public function destroyVehicle($id)
    {
        $schoolID = $this->authorizeAdminJson();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $vehicle = TransportVehicle::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$vehicle) {
            return response()->json(['success' => false, 'message' => 'Vehicle not found.'], 404);
        }

        $vehicle->delete();

        return response()->json(['success' => true, 'message' => 'Vehicle deleted.']);
    }

    private function formatTermPeriod($startDate, $endDate): string
    {
        try {
            $start = Carbon::parse($startDate)->format('M Y');
            $end = Carbon::parse($endDate)->format('M Y');
            return $start . ' – ' . $end;
        } catch (\Throwable $e) {
            return trim((string) $startDate) . ' – ' . trim((string) $endDate);
        }
    }
}
