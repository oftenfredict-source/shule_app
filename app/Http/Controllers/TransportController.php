<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\TransportFeeStructure;
use App\Models\TransportPickupPoint;
use App\Models\TransportRoute;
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
            ->withCount(['pickupPoints', 'feeStructures'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $pickupPoints = TransportPickupPoint::where('schoolID', $schoolID)
            ->with('route')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $fees = TransportFeeStructure::where('schoolID', $schoolID)
            ->when($selectedYearID, fn ($q) => $q->where('academic_yearID', $selectedYearID))
            ->with(['route', 'academicYear'])
            ->orderBy('transport_route_id')
            ->orderBy('term_number')
            ->get();

        $feeMatrix = [];
        foreach ($fees as $fee) {
            $feeMatrix[$fee->transport_route_id][$fee->term_number] = $fee;
        }

        $defaultPeriods = $this->defaultFeePeriods();

        return view('Admin.transport_setup', compact(
            'routes',
            'pickupPoints',
            'fees',
            'feeMatrix',
            'academicYears',
            'selectedYearID',
            'defaultPeriods'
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
            'fees.*.term_number' => 'required|integer|min:1|max:4',
            'fees.*.term_label' => 'required|string|max:50',
            'fees.*.period_label' => 'required|string|max:100',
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

        $routeIds = TransportRoute::where('schoolID', $schoolID)->pluck('id')->all();

        DB::transaction(function () use ($request, $schoolID, $year, $routeIds) {
            foreach ($request->fees as $row) {
                $routeId = (int) $row['transport_route_id'];
                if (!in_array($routeId, $routeIds, true)) {
                    continue;
                }

                TransportFeeStructure::updateOrCreate(
                    [
                        'schoolID' => $schoolID,
                        'academic_yearID' => $year->academic_yearID,
                        'transport_route_id' => $routeId,
                        'term_number' => (int) $row['term_number'],
                    ],
                    [
                        'term_label' => trim($row['term_label']),
                        'period_label' => trim($row['period_label']),
                        'amount' => $row['amount'],
                        'currency' => 'TZS',
                        'status' => $row['status'] ?? 'Active',
                    ]
                );
            }
        });

        return response()->json(['success' => true, 'message' => 'Transport fee structure saved.']);
    }

    /**
     * Default term periods from the school transport requirements.
     */
    public function defaultFeePeriods(): array
    {
        return [
            1 => ['term_label' => 'Term 1', 'period_label' => 'January–March'],
            2 => ['term_label' => 'Term 2', 'period_label' => 'April–May'],
            3 => ['term_label' => 'Term 3', 'period_label' => 'July–September'],
            4 => ['term_label' => 'Term 4', 'period_label' => 'October–November'],
        ];
    }
}
