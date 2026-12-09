<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\Subclass;
use App\Models\Student;
use App\Models\ClassSubject;
use App\Models\Teacher;
use App\Models\Combie;
use App\Models\Attendance;
use App\Models\School;
use App\Models\Block;
use App\Models\Room;
use App\Models\Bed;
use App\Models\BedAssignment;
use App\Models\HostelAttendance;
use App\Models\HostelSickReport;
use App\Models\OtherStaff;
use App\Models\ParentModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Barryvdh\DomPDF\PDF;

class AccomodationController extends Controller
{
    public function manage_accomodation()
    {
      $userType = Session::get('user_type');
      $schoolID = Session::get('schoolID');

        if (!$userType || !$schoolID)
        {
            return redirect()->route('login')->with('error', 'Access denied');
        }

        return view('Admin.manage_accomodation');
    }

    /**
     * Admin Hostel Report hub: all matron / patron reports (sick & future types).
     */
    public function hostelReports(Request $request)
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');

        if (!$userType || !$schoolID) {
            return redirect()->route('login')->with('error', 'Access denied');
        }

        if ($userType !== 'Admin') {
            [$ok, $schoolOrResp] = $this->ensureAdminAccess();
            if (!$ok) {
                return redirect()->route('login')->with('error', 'Access denied');
            }
            $schoolID = $schoolOrResp;
        }

        $filter = $request->query('status', 'active'); // active | recovered | rollcall | all
        $hasTable = Schema::hasTable('hostel_sick_reports');
        $hasRollcallTable = Schema::hasTable('hostel_attendances');

        $activeReports = collect();
        $historyReports = collect();
        $stats = [
            'sick' => 0,
            'hospital' => 0,
            'severe' => 0,
            'recovered_30' => 0,
        ];
        $rollcallDate = $request->query('date')
            ? Carbon::parse($request->query('date'))->toDateString()
            : Carbon::today()->toDateString();
        $rollcallSession = in_array($request->query('session'), HostelAttendance::SESSIONS, true)
            ? $request->query('session')
            : ((int) now()->format('H') < 12 ? 'Morning' : 'Night');
        $rollcallRows = collect();
        $rollcallStats = [
            'present' => 0,
            'absent' => 0,
            'permission' => 0,
            'total' => 0,
        ];

        if ($hasTable) {
            $activeReports = HostelSickReport::with(['student.subclass.class', 'student.oldSubclass.class', 'block', 'bed.room'])
                ->where('schoolID', $schoolID)
                ->active()
                ->orderByDesc('reported_at')
                ->get();

            $historyReports = HostelSickReport::with(['student.subclass.class', 'student.oldSubclass.class', 'block'])
                ->where('schoolID', $schoolID)
                ->where('status', 'Recovered')
                ->orderByDesc('resolved_at')
                ->limit(40)
                ->get();

            $stats = [
                'sick' => $activeReports->where('status', 'Sick')->count(),
                'hospital' => $activeReports->where('status', 'Hospital')->count(),
                'severe' => $activeReports->where('severity', 'severe')->count(),
                'recovered_30' => HostelSickReport::where('schoolID', $schoolID)
                    ->where('status', 'Recovered')
                    ->where('resolved_at', '>=', Carbon::now()->subDays(30))
                    ->count(),
            ];
        }

        $mapRow = function (HostelSickReport $r) {
            $s = $r->student;
            $name = $s
                ? trim(($s->first_name ?? '') . ' ' . ($s->middle_name ?? '') . ' ' . ($s->last_name ?? ''))
                : 'Unknown student';
            $name = preg_replace('/\s+/', ' ', $name) ?: 'Unknown student';

            $classLabel = '';
            if ($s) {
                $sub = $s->subclass ?: $s->oldSubclass;
                if ($sub && $sub->class) {
                    $classLabel = trim(($sub->class->class_name ?? '') . ' ' . ($sub->subclass_name ?? ''));
                }
            }

            $bedLabel = '—';
            if ($r->bed) {
                $room = $r->bed->room ?? null;
                $roomName = $room ? ($room->room_name ?: ('Room ' . $room->room_number)) : null;
                $bedLabel = trim(($roomName ? $roomName . ' · ' : '') . 'Bed ' . $r->bed->bed_number);
            }

            $photo = null;
            if ($s && !empty($s->photo)) {
                $raw = ltrim((string) $s->photo, '/');
                $photo = str_starts_with($raw, 'userImages/')
                    ? asset($raw)
                    : asset('userImages/' . $raw);
            }

            return [
                'id' => (int) $r->sickReportID,
                'name' => $name,
                'admission' => $s->admission_number ?? '',
                'class' => $classLabel,
                'block' => $r->block->block_name ?? '—',
                'bed' => $bedLabel,
                'symptoms' => $r->symptoms,
                'details' => $r->details,
                'severity' => $r->severity,
                'action_taken' => $r->action_taken,
                'status' => $r->status,
                'reported_at' => $r->reported_at ? $r->reported_at->format('d M Y, H:i') : '',
                'reported_ago' => $r->reported_at ? $r->reported_at->diffForHumans() : '',
                'reported_by' => $r->reported_by_name ?: '—',
                'resolved_at' => $r->resolved_at ? $r->resolved_at->format('d M Y, H:i') : '',
                'resolved_by' => $r->resolved_by_name ?: '—',
                'resolution_notes' => $r->resolution_notes,
                'photo' => $photo,
            ];
        };

        $activeRows = $activeReports->map($mapRow)->values();
        $historyRows = $historyReports->map($mapRow)->values();

        if ($hasRollcallTable) {
            $rollRecords = HostelAttendance::with(['student.subclass.class', 'student.oldSubclass.class', 'block', 'bed.room'])
                ->where('schoolID', $schoolID)
                ->whereDate('attendance_date', $rollcallDate)
                ->where('session', $rollcallSession)
                ->orderBy('blockID')
                ->orderBy('studentID')
                ->get();

            $rollcallRows = $rollRecords->map(function (HostelAttendance $r) {
                $s = $r->student;
                $name = $s
                    ? trim(($s->first_name ?? '') . ' ' . ($s->middle_name ?? '') . ' ' . ($s->last_name ?? ''))
                    : 'Unknown student';
                $name = preg_replace('/\s+/', ' ', $name) ?: 'Unknown student';
                $classLabel = '';
                if ($s) {
                    $sub = $s->subclass ?: $s->oldSubclass;
                    if ($sub && $sub->class) {
                        $classLabel = trim(($sub->class->class_name ?? '') . ' ' . ($sub->subclass_name ?? ''));
                    }
                }
                $bedLabel = '—';
                if ($r->bed) {
                    $room = $r->bed->room ?? null;
                    $roomName = $room ? ($room->room_name ?: ('Room ' . $room->room_number)) : null;
                    $bedLabel = trim(($roomName ? $roomName . ' · ' : '') . 'Bed ' . $r->bed->bed_number);
                }

                return [
                    'name' => $name,
                    'admission' => $s->admission_number ?? '',
                    'class' => $classLabel,
                    'block' => $r->block->block_name ?? '—',
                    'bed' => $bedLabel,
                    'status' => $r->status,
                    'notes' => $r->notes,
                    'taken_by' => $r->taken_by_name ?: '—',
                    'taken_at' => $r->taken_at ? $r->taken_at->format('d M Y, H:i') : '',
                ];
            })->values();

            $rollcallStats = [
                'present' => $rollcallRows->where('status', 'Present')->count(),
                'absent' => $rollcallRows->where('status', 'Absent')->count(),
                'permission' => $rollcallRows->where('status', 'Permission')->count(),
                'total' => $rollcallRows->count(),
            ];

            // Admin list: only Absent + Permission (Present stays as count on cards).
            $rollcallRows = $rollcallRows
                ->whereIn('status', ['Absent', 'Permission'])
                ->values();
        }

        $showActive = in_array($filter, ['active', 'all'], true);
        $showHistory = in_array($filter, ['recovered', 'all'], true);
        $showRollcall = in_array($filter, ['rollcall', 'all', 'active'], true);

        return view('Admin.hostel_reports', [
            'hasSickTable' => $hasTable,
            'hasRollcallTable' => $hasRollcallTable,
            'filter' => $filter,
            'stats' => $stats,
            'activeRows' => $showActive ? $activeRows : collect(),
            'historyRows' => $showHistory ? $historyRows : collect(),
            'activeCount' => $activeRows->count(),
            'rollcallDate' => $rollcallDate,
            'rollcallSession' => $rollcallSession,
            'rollcallRows' => $showRollcall ? $rollcallRows : collect(),
            'rollcallStats' => $rollcallStats,
            'user_type' => $userType,
        ]);
    }

    private function ensureAdminAccess()
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');

        if (!$userType || !$schoolID) {
            return [false, response()->json(['success' => false, 'message' => 'Unauthorized access'], 403)];
        }

        // Admin always allowed.
        if ($userType === 'Admin') {
            return [true, $schoolID];
        }

        // Teachers with accommodation Management permission (same category as sidebar).
        if ($userType === 'Teacher') {
            $teacherID = Session::get('teacherID');
            if ($teacherID) {
                $roleIds = \Illuminate\Support\Facades\DB::table('role_user')
                    ->where('teacher_id', $teacherID)
                    ->pluck('role_id');
                $hasCategory = $roleIds->isNotEmpty() && \Illuminate\Support\Facades\DB::table('permissions')
                    ->whereIn('role_id', $roleIds)
                    ->where('permission_category', 'accommodation')
                    ->exists();
                if ($hasCategory) {
                    return [true, $schoolID];
                }
            }
        }

        return [false, response()->json(['success' => false, 'message' => 'Unauthorized access'], 403)];
    }

    public function apiBlocksIndex()
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $blocks = Block::where('schoolID', $schoolID)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($block) use ($schoolID) {
                $matron = $this->resolveSupervisor($schoolID, $block->matron_type ?? null, $block->matron_ref_id ?? null);
                $patron = $this->resolveSupervisor($schoolID, $block->patron_type ?? null, $block->patron_ref_id ?? null);

                return [
                    'blockID' => $block->blockID,
                    'blockName' => $block->block_name,
                    'location' => $block->location,
                    'blockType' => $block->block_type,
                    'bedCapacity' => $block->bed_capacity !== null ? (int) $block->bed_capacity : null,
                    'blockSex' => Schema::hasColumn('blocks', 'block_sex') ? $block->block_sex : null,
                    'description' => $block->description,
                    'status' => $block->status,
                    'items' => (Schema::hasColumn('blocks', 'block_items') && $block->block_items)
                        ? json_decode($block->block_items, true)
                        : [],
                    'matron_type' => $block->matron_type ?? null,
                    'matron_ref_id' => $block->matron_ref_id ?? null,
                    'matron' => $matron,
                    'patron_type' => $block->patron_type ?? null,
                    'patron_ref_id' => $block->patron_ref_id ?? null,
                    'patron' => $patron,
                ];
            });

        return response()->json(['success' => true, 'data' => $blocks]);
    }

    public function apiBlocksStore(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'blockName' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
            'blockType' => 'required|in:with_rooms,without_rooms',
            'status' => 'required|in:Active,Inactive',
            'blockSex' => 'nullable|in:Male,Female,Mixed',
            'items' => 'nullable|array',
            // Halls (blocks without rooms) must say how many beds they can hold
            'bedCapacity' => 'required_if:blockType,without_rooms|nullable|integer|min:1|max:5000',
        ]);

        $blockData = [
            'schoolID' => $schoolID,
            'block_name' => $validated['blockName'],
            'location' => $validated['location'] ?? null,
            'block_type' => $validated['blockType'],
            'description' => $request->input('description'),
            'status' => $validated['status'],
        ];
        if (Schema::hasColumn('blocks', 'bed_capacity')) {
            $blockData['bed_capacity'] = $validated['blockType'] === 'without_rooms'
                ? ($validated['bedCapacity'] ?? null)
                : null;
        }
        if (Schema::hasColumn('blocks', 'block_sex')) {
            $blockData['block_sex'] = $validated['blockSex'] ?? null;
        }
        if (Schema::hasColumn('blocks', 'block_items')) {
            $blockData['block_items'] = !empty($validated['items']) ? json_encode($validated['items']) : null;
        }
        $block = Block::create($blockData);

        return response()->json(['success' => true, 'data' => $block]);
    }

    public function apiBlocksUpdate(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'blockID' => 'required|integer',
            'blockName' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
            'blockType' => 'required|in:with_rooms,without_rooms',
            'status' => 'required|in:Active,Inactive',
            'blockSex' => 'nullable|in:Male,Female,Mixed',
            'items' => 'nullable|array',
            'bedCapacity' => 'required_if:blockType,without_rooms|nullable|integer|min:1|max:5000',
        ]);

        $block = Block::where('schoolID', $schoolID)->where('blockID', $validated['blockID'])->firstOrFail();

        // A hall cannot be made smaller than the beds it already has
        if ($validated['blockType'] === 'without_rooms' && !empty($validated['bedCapacity'])) {
            $hallUsed = $this->hallBedUnitsUsed($block->blockID);
            if ((int) $validated['bedCapacity'] < $hallUsed) {
                return response()->json([
                    'success' => false,
                    'message' => "This hall already has {$hallUsed} bed(s) registered. Bed capacity cannot be less than that.",
                ], 422);
            }
        }

        if (Schema::hasColumn('blocks', 'block_sex') && !empty($validated['blockSex'])) {
            $blockSex = strtolower($validated['blockSex']);
            if ($blockSex !== 'mixed') {
                $bedIds = Bed::where('blockID', $block->blockID)->pluck('bedID');
                if ($bedIds->isNotEmpty()) {
                    $mismatch = BedAssignment::where('schoolID', $schoolID)
                        ->whereIn('bedID', $bedIds)
                        ->whereNull('released_at')
                        ->join('students', 'bed_assignments.studentID', '=', 'students.studentID')
                        ->where(function ($query) use ($blockSex) {
                            $query->whereNull('students.gender')
                                ->orWhereRaw('LOWER(students.gender) != ?', [$blockSex]);
                        })
                        ->exists();
                    if ($mismatch) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Student sex not allowed in this block. Remove students or change to Mixed.',
                        ], 422);
                    }
                }
            }
        }
        $blockData = [
            'block_name' => $validated['blockName'],
            'location' => $validated['location'] ?? null,
            'block_type' => $validated['blockType'],
            'description' => $request->input('description'),
            'status' => $validated['status'],
        ];
        if (Schema::hasColumn('blocks', 'bed_capacity')) {
            $blockData['bed_capacity'] = $validated['blockType'] === 'without_rooms'
                ? ($validated['bedCapacity'] ?? null)
                : null;
        }
        if (Schema::hasColumn('blocks', 'block_sex')) {
            $blockData['block_sex'] = $validated['blockSex'] ?? null;
        }
        if (Schema::hasColumn('blocks', 'block_items')) {
            $blockData['block_items'] = !empty($validated['items']) ? json_encode($validated['items']) : null;
        }
        $block->update($blockData);

        return response()->json(['success' => true]);
    }

    public function apiBlocksDestroy($blockID)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $block = Block::where('schoolID', $schoolID)->where('blockID', $blockID)->firstOrFail();

        DB::transaction(function () use ($block) {
            Bed::where('blockID', $block->blockID)->delete();
            Room::where('blockID', $block->blockID)->delete();
            $block->delete();
        });

        return response()->json(['success' => true]);
    }

    public function apiRoomsIndex()
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $rooms = Room::where('schoolID', $schoolID)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($room) {
                $items = [];
                $map = [
                    'table' => $room->tables,
                    'chair' => $room->chairs,
                    'cabinet' => $room->cabinets,
                    'wardrobe' => $room->wardrobes,
                ];
                foreach ($map as $type => $qty) {
                    if ($qty && $qty > 0) {
                        $items[] = ['itemType' => $type, 'quantity' => (int)$qty];
                    }
                }
                if ($room->other_items && $room->other_items > 0) {
                    $items[] = ['itemType' => 'other', 'quantity' => (int)$room->other_items];
                }

                return [
                    'roomID' => $room->roomID,
                    'blockID' => $room->blockID,
                    'roomName' => $room->room_name,
                    'roomNumber' => $room->room_number,
                    'capacity' => $room->capacity,
                    'status' => $room->status,
                    'description' => $room->description,
                    'items' => $items,
                ];
            });

        return response()->json(['success' => true, 'data' => $rooms]);
    }

    public function apiRoomsStore(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'blockID' => 'required|integer|exists:blocks,blockID',
            'roomName' => 'required|string|max:150',
            'roomNumber' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:Active,Inactive',
            'items' => 'nullable|array',
        ]);

        $room = Room::create([
            'schoolID' => $schoolID,
            'blockID' => $validated['blockID'],
            'room_name' => $validated['roomName'],
            'room_number' => $validated['roomNumber'],
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
            'description' => $request->input('description'),
            'tables' => $this->itemsCount($validated['items'] ?? [], 'table'),
            'chairs' => $this->itemsCount($validated['items'] ?? [], 'chair'),
            'cabinets' => $this->itemsCount($validated['items'] ?? [], 'cabinet'),
            'wardrobes' => $this->itemsCount($validated['items'] ?? [], 'wardrobe'),
            'other_items' => $this->itemsCount($validated['items'] ?? [], 'other'),
        ]);

        return response()->json(['success' => true, 'data' => $room]);
    }

    public function apiRoomsUpdate(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'roomID' => 'required|integer',
            'blockID' => 'required|integer|exists:blocks,blockID',
            'roomName' => 'required|string|max:150',
            'roomNumber' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:Active,Inactive',
            'items' => 'nullable|array',
        ]);

        $room = Room::where('schoolID', $schoolID)->where('roomID', $validated['roomID'])->firstOrFail();
        $room->update([
            'blockID' => $validated['blockID'],
            'room_name' => $validated['roomName'],
            'room_number' => $validated['roomNumber'],
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
            'description' => $request->input('description'),
            'tables' => $this->itemsCount($validated['items'] ?? [], 'table'),
            'chairs' => $this->itemsCount($validated['items'] ?? [], 'chair'),
            'cabinets' => $this->itemsCount($validated['items'] ?? [], 'cabinet'),
            'wardrobes' => $this->itemsCount($validated['items'] ?? [], 'wardrobe'),
            'other_items' => $this->itemsCount($validated['items'] ?? [], 'other'),
        ]);

        return response()->json(['success' => true]);
    }

    public function apiRoomsDestroy($roomID)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $room = Room::where('schoolID', $schoolID)->where('roomID', $roomID)->firstOrFail();
        DB::transaction(function () use ($room) {
            Bed::where('roomID', $room->roomID)->delete();
            $room->delete();
        });

        return response()->json(['success' => true]);
    }

    public function apiBedsIndex()
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $beds = Bed::where('schoolID', $schoolID)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($bed) {
                return [
                    'bedID' => $bed->bedID,
                    'blockID' => $bed->blockID,
                    'roomID' => $bed->roomID,
                    'bedNumber' => $bed->bed_number,
                    'bedType' => $bed->bed_type ?: 'single',
                    'bunkCode' => $bed->bunk_code,
                    'bunkLevel' => (int) ($bed->bunk_level ?: 1),
                    'hasMattress' => $bed->has_mattress,
                    'status' => $bed->status,
                    'description' => $bed->description,
                ];
            });

        return response()->json(['success' => true, 'data' => $beds]);
    }

    public function apiBedAssignmentsIndex()
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $assignments = BedAssignment::with(['bed', 'student.subclass.class', 'student.oldSubclass.class', 'student.parent'])
            ->where('schoolID', $schoolID)
            ->whereNull('released_at')
            ->get()
            ->map(function ($assignment) {
                $student = $assignment->student;
                $className = 'N/A';
                if ($student) {
                    if ($student->subclass && $student->subclass->class) {
                        $className = $student->subclass->class->class_name ?? 'N/A';
                    } elseif ($student->oldSubclass && $student->oldSubclass->class) {
                        $className = $student->oldSubclass->class->class_name ?? 'N/A';
                    }
                }
                $parentPhone = $student && $student->parent ? $student->parent->phone : null;
                $studentName = $student
                    ? trim(($student->first_name ?? '') . ' ' . ($student->middle_name ?? '') . ' ' . ($student->last_name ?? ''))
                    : 'N/A';

                return [
                    'assignmentID' => $assignment->assignmentID,
                    'bedID' => $assignment->bedID,
                    'studentID' => $assignment->studentID,
                    'studentName' => $studentName,
                    'studentGender' => $student ? $student->gender : null,
                    'className' => $className,
                    'parentPhone' => $parentPhone,
                ];
            });

        return response()->json(['success' => true, 'data' => $assignments]);
    }

    public function apiSearchStudents(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $search = trim($request->query('search', ''));
        if ($search === '') {
            return response()->json(['success' => true, 'data' => []]);
        }

        $students = Student::with(['subclass.class', 'oldSubclass.class', 'parent'])
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('admission_number', 'like', "%{$search}%");
            })
            ->limit(20)
            ->get()
            ->map(function ($student) {
                $className = 'N/A';
                if ($student->subclass && $student->subclass->class) {
                    $className = $student->subclass->class->class_name ?? 'N/A';
                } elseif ($student->oldSubclass && $student->oldSubclass->class) {
                    $className = $student->oldSubclass->class->class_name ?? 'N/A';
                }
                $parentPhone = $student->parent ? $student->parent->phone : null;
                return [
                    'studentID' => $student->studentID,
                    'studentName' => trim(($student->first_name ?? '') . ' ' . ($student->middle_name ?? '') . ' ' . ($student->last_name ?? '')),
                    'gender' => $student->gender,
                    'className' => $className,
                    'admissionNumber' => $student->admission_number,
                    'parentPhone' => $parentPhone,
                ];
            });

        return response()->json(['success' => true, 'data' => $students]);
    }

    public function apiAssignStudentToBed(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'bedID' => 'required|integer|exists:beds,bedID',
            'studentID' => 'required|integer|exists:students,studentID',
        ]);

        $bed = Bed::where('schoolID', $schoolID)->where('bedID', $validated['bedID'])->firstOrFail();
        $student = Student::where('schoolID', $schoolID)->where('studentID', $validated['studentID'])->where('status', 'Active')->firstOrFail();
        $block = Block::where('schoolID', $schoolID)->where('blockID', $bed->blockID)->first();

        if ($bed->status !== 'Available') {
            return response()->json(['success' => false, 'message' => 'Bed is not available for assignment.'], 422);
        }

        $existingBedAssignment = BedAssignment::where('schoolID', $schoolID)
            ->where('bedID', $bed->bedID)
            ->whereNull('released_at')
            ->first();
        if ($existingBedAssignment) {
            return response()->json(['success' => false, 'message' => 'This bed is already occupied.'], 422);
        }

        $existingStudentAssignment = BedAssignment::where('schoolID', $schoolID)
            ->where('studentID', $student->studentID)
            ->whereNull('released_at')
            ->first();
        if ($existingStudentAssignment) {
            return response()->json(['success' => false, 'message' => 'Student already assigned to a bed.'], 422);
        }

        if ($block && Schema::hasColumn('blocks', 'block_sex') && $block->block_sex && strtolower($block->block_sex) !== 'mixed') {
            $blockSex = strtolower($block->block_sex);
            $studentSex = strtolower($student->gender ?? '');
            if ($blockSex === 'male' && $studentSex !== 'male') {
                return response()->json(['success' => false, 'message' => 'Student sex not allowed in this block.'], 422);
            }
            if ($blockSex === 'female' && $studentSex !== 'female') {
                return response()->json(['success' => false, 'message' => 'Student sex not allowed in this block.'], 422);
            }
        }

        DB::transaction(function () use ($schoolID, $bed, $student) {
            BedAssignment::create([
                'schoolID' => $schoolID,
                'bedID' => $bed->bedID,
                'studentID' => $student->studentID,
                'assigned_at' => now(),
            ]);
            $bed->update(['status' => 'Occupied']);
        });

        return response()->json(['success' => true, 'message' => 'Student assigned to bed successfully.']);
    }

    public function apiReleaseStudentFromBed(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'bedID' => 'required|integer|exists:beds,bedID',
        ]);

        $assignment = BedAssignment::where('schoolID', $schoolID)
            ->where('bedID', $validated['bedID'])
            ->whereNull('released_at')
            ->first();

        if (!$assignment) {
            return response()->json(['success' => false, 'message' => 'No active student in this bed.'], 422);
        }

        $bed = Bed::where('schoolID', $schoolID)->where('bedID', $validated['bedID'])->first();

        DB::transaction(function () use ($assignment, $bed) {
            $assignment->update(['released_at' => now()]);
            if ($bed && $bed->status === 'Occupied') {
                $bed->update(['status' => 'Available']);
            }
        });

        return response()->json(['success' => true, 'message' => 'Student removed from bed successfully.']);
    }

    public function apiMoveStudentToBed(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'fromBedID' => 'required|integer|exists:beds,bedID',
            'toBedID' => 'required|integer|exists:beds,bedID',
        ]);

        if ($validated['fromBedID'] == $validated['toBedID']) {
            return response()->json(['success' => false, 'message' => 'Select a different target bed.'], 422);
        }

        $fromAssignment = BedAssignment::where('schoolID', $schoolID)
            ->where('bedID', $validated['fromBedID'])
            ->whereNull('released_at')
            ->first();
        if (!$fromAssignment) {
            return response()->json(['success' => false, 'message' => 'Source bed has no student.'], 422);
        }

        $toAssignment = BedAssignment::where('schoolID', $schoolID)
            ->where('bedID', $validated['toBedID'])
            ->whereNull('released_at')
            ->first();

        $fromBed = Bed::where('schoolID', $schoolID)->where('bedID', $validated['fromBedID'])->firstOrFail();
        $toBed = Bed::where('schoolID', $schoolID)->where('bedID', $validated['toBedID'])->firstOrFail();

        $fromStudent = Student::where('schoolID', $schoolID)->where('studentID', $fromAssignment->studentID)->firstOrFail();
        $toStudent = $toAssignment
            ? Student::where('schoolID', $schoolID)->where('studentID', $toAssignment->studentID)->firstOrFail()
            : null;

        $fromBlock = Block::where('schoolID', $schoolID)->where('blockID', $fromBed->blockID)->first();
        $toBlock = Block::where('schoolID', $schoolID)->where('blockID', $toBed->blockID)->first();

        $validateGender = function ($block, $student) {
            if (!$block || !Schema::hasColumn('blocks', 'block_sex') || !$block->block_sex) {
                return true;
            }
            if (strtolower($block->block_sex) === 'mixed') {
                return true;
            }
            $blockSex = strtolower($block->block_sex);
            $studentSex = strtolower($student->gender ?? '');
            if ($blockSex === 'male' && $studentSex !== 'male') {
                return false;
            }
            if ($blockSex === 'female' && $studentSex !== 'female') {
                return false;
            }
            return true;
        };

        if (!$validateGender($toBlock, $fromStudent)) {
            return response()->json(['success' => false, 'message' => 'Student sex not allowed in target block.'], 422);
        }
        if ($toStudent && !$validateGender($fromBlock, $toStudent)) {
            return response()->json(['success' => false, 'message' => 'Target student sex not allowed in source block.'], 422);
        }

        DB::transaction(function () use ($fromAssignment, $toAssignment, $fromBed, $toBed) {
            if ($toAssignment) {
                $toAssignment->update(['bedID' => $fromBed->bedID]);
                $fromAssignment->update(['bedID' => $toBed->bedID]);
                $fromBed->update(['status' => 'Occupied']);
                $toBed->update(['status' => 'Occupied']);
            } else {
                $fromAssignment->update(['bedID' => $toBed->bedID]);
                $toBed->update(['status' => 'Occupied']);
                $fromBed->update(['status' => 'Available']);
            }
        });

        return response()->json(['success' => true, 'message' => 'Student moved successfully.']);
    }

    public function apiRemoveStudentsFromBlock($blockID)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $block = Block::where('schoolID', $schoolID)->where('blockID', $blockID)->firstOrFail();

        $bedIds = Bed::where('blockID', $block->blockID)->pluck('bedID');
        if ($bedIds->isEmpty()) {
            return response()->json(['success' => true, 'message' => 'No beds found in this block.']);
        }

        DB::transaction(function () use ($schoolID, $bedIds) {
            BedAssignment::where('schoolID', $schoolID)
                ->whereIn('bedID', $bedIds)
                ->whereNull('released_at')
                ->update(['released_at' => now()]);
            Bed::whereIn('bedID', $bedIds)->update(['status' => 'Available']);
        });

        return response()->json(['success' => true, 'message' => 'All students removed from the block.']);
    }

    public function apiBedsStore(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'blockID' => 'required|integer|exists:blocks,blockID',
            'roomID' => 'nullable|integer|exists:rooms,roomID',
            'bedNumber' => 'nullable|string|max:100',
            'hasMattress' => 'required|in:Yes,No',
            'status' => 'required|in:Available,Occupied,Maintenance,Inactive',
            'bedType' => 'nullable|in:single,double,triple',
            'bunkCode' => 'nullable|string|max:100',
            'bunkLevel' => 'nullable|integer|min:1|max:3',
        ]);

        $bedType = $validated['bedType'] ?? 'single';
        $maxLevel = ['single' => 1, 'double' => 2, 'triple' => 3][$bedType];
        $bunkLevel = (int) ($validated['bunkLevel'] ?? 1);
        if ($bunkLevel > $maxLevel) {
            return response()->json(['success' => false, 'message' => 'Invalid level for this bed type.'], 422);
        }

        // Room capacity: a single / double / triple unit counts as ONE bed in the room.
        if (!empty($validated['roomID'])) {
            $room = Room::where('schoolID', $schoolID)->where('roomID', $validated['roomID'])->first();
            if (!$room) {
                return response()->json(['success' => false, 'message' => 'Room not found.'], 422);
            }
            $code = $bedType === 'single' ? null : ($validated['bunkCode'] ?? null);
            $joinsExistingUnit = $code && Bed::where('roomID', $room->roomID)->where('bunk_code', $code)->exists();
            if (!$joinsExistingUnit && (int) $room->capacity > 0 && $this->roomBedUnitsUsed($room->roomID) >= (int) $room->capacity) {
                return response()->json([
                    'success' => false,
                    'message' => "Room capacity ({$room->capacity} beds) is already full.",
                ], 422);
            }
        } else {
            // Hall (block without rooms): respect the hall's bed capacity
            $hall = Block::where('schoolID', $schoolID)->where('blockID', $validated['blockID'])->first();
            if ($hall && $hall->block_type === 'without_rooms' && (int) $hall->bed_capacity > 0) {
                $code = $bedType === 'single' ? null : ($validated['bunkCode'] ?? null);
                $joinsExistingUnit = $code && Bed::where('blockID', $hall->blockID)->whereNull('roomID')->where('bunk_code', $code)->exists();
                if (!$joinsExistingUnit && $this->hallBedUnitsUsed($hall->blockID) >= (int) $hall->bed_capacity) {
                    return response()->json([
                        'success' => false,
                        'message' => "Hall capacity ({$hall->bed_capacity} beds) is already full.",
                    ], 422);
                }
            }
        }

        $bed = Bed::create([
            'schoolID' => $schoolID,
            'blockID' => $validated['blockID'],
            'roomID' => $validated['roomID'] ?? null,
            'bed_number' => $validated['bedNumber'] ?? null,
            'bed_type' => $bedType,
            'bunk_code' => $bedType === 'single' ? null : ($validated['bunkCode'] ?? null),
            'bunk_level' => $bedType === 'single' ? 1 : $bunkLevel,
            'has_mattress' => $validated['hasMattress'],
            'status' => $validated['status'],
            'description' => $request->input('description'),
        ]);

        return response()->json(['success' => true, 'data' => $bed]);
    }

    /**
     * Number of bed "units" used in a room. A single bed is one unit; a double/triple
     * unit (all its sleeping places share one bunk_code) also counts as one unit.
     */
    private function roomBedUnitsUsed($roomID): int
    {
        $beds = Bed::where('roomID', $roomID)->get(['bedID', 'bunk_code']);
        return $beds->map(fn ($b) => $b->bunk_code ? 'c:' . $b->bunk_code : 'b:' . $b->bedID)->unique()->count();
    }

    /** Same idea for a hall (block without rooms): beds placed directly in the block. */
    private function hallBedUnitsUsed($blockID): int
    {
        $beds = Bed::where('blockID', $blockID)->whereNull('roomID')->get(['bedID', 'bunk_code']);
        return $beds->map(fn ($b) => $b->bunk_code ? 'c:' . $b->bunk_code : 'b:' . $b->bedID)->unique()->count();
    }

    /**
     * Register many beds of one type in a room/hall in one go.
     * Payload: blockID, roomID?, bedType, units[] (codes). Each unit counts as ONE bed against
     * the room capacity; double/triple units create 2/3 sleeping places (-L/-U, -L/-M/-U).
     */
    public function apiBedsBulkStore(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'blockID' => 'required|integer|exists:blocks,blockID',
            'roomID' => 'nullable|integer|exists:rooms,roomID',
            'bedType' => 'required|in:single,double,triple',
            'units' => 'required|array|min:1|max:200',
            'units.*' => 'required|string|max:90',
        ]);

        $block = Block::where('schoolID', $schoolID)->where('blockID', $validated['blockID'])->first();
        if (!$block) {
            return response()->json(['success' => false, 'message' => 'Block not found.'], 422);
        }

        $room = null;
        if (!empty($validated['roomID'])) {
            $room = Room::where('schoolID', $schoolID)->where('roomID', $validated['roomID'])->first();
            if (!$room || (int) $room->blockID !== (int) $block->blockID) {
                return response()->json(['success' => false, 'message' => 'Room does not belong to this block.'], 422);
            }
        }

        $bedType = $validated['bedType'];
        $codes = array_map('trim', $validated['units']);
        if (in_array('', $codes, true)) {
            return response()->json(['success' => false, 'message' => 'Every bed needs a number.'], 422);
        }

        if ($room && (int) $room->capacity > 0) {
            $used = $this->roomBedUnitsUsed($room->roomID);
            $remaining = max(0, (int) $room->capacity - $used);
            if (count($codes) > $remaining) {
                return response()->json([
                    'success' => false,
                    'message' => "This room holds {$room->capacity} beds, {$used} already registered. You can add at most {$remaining} more.",
                ], 422);
            }
        }

        // Hall (no room): respect the hall's bed capacity
        if (!$room && $block->block_type === 'without_rooms' && (int) $block->bed_capacity > 0) {
            $used = $this->hallBedUnitsUsed($block->blockID);
            $remaining = max(0, (int) $block->bed_capacity - $used);
            if (count($codes) > $remaining) {
                return response()->json([
                    'success' => false,
                    'message' => "This hall holds {$block->bed_capacity} beds, {$used} already registered. You can add at most {$remaining} more.",
                ], 422);
            }
        }

        $suffixes = ['single' => [''], 'double' => ['-L', '-U'], 'triple' => ['-L', '-M', '-U']][$bedType];
        $slots = [];
        foreach ($codes as $code) {
            foreach ($suffixes as $i => $suffix) {
                $slots[] = ['number' => $code . $suffix, 'code' => $bedType === 'single' ? null : $code, 'level' => $i + 1];
            }
        }

        $numbers = array_map(fn ($s) => mb_strtolower($s['number']), $slots);
        if (count($numbers) !== count(array_unique($numbers))) {
            return response()->json(['success' => false, 'message' => 'Some bed numbers are repeated.'], 422);
        }
        $existing = Bed::where('blockID', $block->blockID)->pluck('bed_number')
            ->map(fn ($n) => mb_strtolower((string) $n))->all();
        $clash = array_values(array_intersect($numbers, $existing));
        if ($clash) {
            return response()->json(['success' => false, 'message' => 'Bed already exists: ' . implode(', ', $clash)], 422);
        }

        DB::transaction(function () use ($slots, $schoolID, $block, $room, $bedType) {
            foreach ($slots as $slot) {
                Bed::create([
                    'schoolID' => $schoolID,
                    'blockID' => $block->blockID,
                    'roomID' => $room?->roomID,
                    'bed_number' => $slot['number'],
                    'bed_type' => $bedType,
                    'bunk_code' => $slot['code'],
                    'bunk_level' => $slot['level'],
                    'has_mattress' => 'Yes',
                    'status' => 'Available',
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => count($codes) . ' bed(s) registered.',
            'units' => count($codes),
            'sleepingPlaces' => count($slots),
        ]);
    }

    public function apiBedsUpdate(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $validated = $request->validate([
            'bedID' => 'required|integer',
            'blockID' => 'required|integer|exists:blocks,blockID',
            'roomID' => 'nullable|integer|exists:rooms,roomID',
            'bedNumber' => 'nullable|string|max:100',
            'hasMattress' => 'required|in:Yes,No',
            'status' => 'required|in:Available,Occupied,Maintenance,Inactive',
            'bedType' => 'nullable|in:single,double,triple',
        ]);

        $bed = Bed::where('schoolID', $schoolID)->where('bedID', $validated['bedID'])->firstOrFail();
        $bedType = $validated['bedType'] ?? ($bed->bed_type ?: 'single');
        $maxLevel = ['single' => 1, 'double' => 2, 'triple' => 3][$bedType];
        $update = ['bed_type' => $bedType];
        if ((int) $bed->bunk_level > $maxLevel) {
            $update['bunk_level'] = $maxLevel;
        }
        if ($bedType === 'single') {
            $update['bunk_code'] = null;
            $update['bunk_level'] = 1;
        }
        $bed->update($update + [
            'blockID' => $validated['blockID'],
            'roomID' => $validated['roomID'] ?? null,
            'bed_number' => $validated['bedNumber'] ?? null,
            'has_mattress' => $validated['hasMattress'],
            'status' => $validated['status'],
            'description' => $request->input('description'),
        ]);

        return response()->json(['success' => true]);
    }

    public function apiBedsDestroy($bedID)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $bed = Bed::where('schoolID', $schoolID)->where('bedID', $bedID)->firstOrFail();
        $activeAssignment = BedAssignment::where('schoolID', $schoolID)
            ->where('bedID', $bed->bedID)
            ->whereNull('released_at')
            ->first();
        if ($activeAssignment) {
            return response()->json(['success' => false, 'message' => 'Remove student from bed before deleting it.'], 422);
        }
        $bed->delete();

        return response()->json(['success' => true]);
    }

    private function itemsCount(array $items, string $type): int
    {
        foreach ($items as $item) {
            if (($item['itemType'] ?? null) === $type) {
                return (int) ($item['quantity'] ?? 0);
            }
        }
        return 0;
    }

    /**
     * Search teachers and other staff for matron/patron assignment.
     */
    public function apiSearchPeople(Request $request)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $search = trim((string) $request->input('search', ''));
        $role = strtolower((string) $request->input('role', '')); // matron|patron|any

        $people = collect();

        $teachersQuery = Teacher::where('schoolID', $schoolID)->where('status', 'Active');
        if ($search !== '') {
            $teachersQuery->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%");
            });
        }
        if ($role === 'matron') {
            $teachersQuery->whereRaw('LOWER(gender) = ?', ['female']);
        } elseif ($role === 'patron') {
            $teachersQuery->whereRaw('LOWER(gender) = ?', ['male']);
        }
        $people = $people->merge($teachersQuery->orderBy('first_name')->limit(25)->get()->map(function ($t) {
            return [
                'type' => 'teacher',
                'id' => (int) $t->id,
                'name' => trim(implode(' ', array_filter([$t->first_name, $t->middle_name, $t->last_name]))),
                'gender' => $t->gender,
                'label' => 'Teacher',
                'employee_number' => $t->employee_number,
            ];
        }));

        $staffQuery = OtherStaff::where('schoolID', $schoolID)->where('status', 'Active');
        if ($search !== '') {
            $staffQuery->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%");
            });
        }
        if ($role === 'matron') {
            $staffQuery->whereRaw('LOWER(gender) = ?', ['female']);
        } elseif ($role === 'patron') {
            $staffQuery->whereRaw('LOWER(gender) = ?', ['male']);
        }
        $people = $people->merge($staffQuery->orderBy('first_name')->limit(25)->get()->map(function ($s) {
            return [
                'type' => 'staff',
                'id' => (int) $s->id,
                'name' => trim(implode(' ', array_filter([$s->first_name, $s->middle_name, $s->last_name]))),
                'gender' => $s->gender,
                'label' => 'Staff',
                'employee_number' => $s->employee_number,
            ];
        }));

        return response()->json([
            'success' => true,
            'data' => $people->sortBy('name')->values()->take(40),
        ]);
    }

    /**
     * Assign / clear matron and patron for a hostel block.
     */
    public function apiAssignBlockSupervisors(Request $request, $blockID)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        if (!Schema::hasColumn('blocks', 'matron_type')) {
            return response()->json(['success' => false, 'message' => 'Supervisor columns missing. Run migrations.'], 500);
        }

        $validated = $request->validate([
            'matron_type' => 'nullable|in:teacher,staff',
            'matron_ref_id' => 'nullable|integer',
            'patron_type' => 'nullable|in:teacher,staff',
            'patron_ref_id' => 'nullable|integer',
            'clear_matron' => 'nullable|boolean',
            'clear_patron' => 'nullable|boolean',
        ]);

        $block = Block::where('schoolID', $schoolID)->where('blockID', $blockID)->firstOrFail();

        $update = [];

        if ($request->boolean('clear_matron')) {
            $update['matron_type'] = null;
            $update['matron_ref_id'] = null;
        } elseif (!empty($validated['matron_type']) && !empty($validated['matron_ref_id'])) {
            if (!$this->supervisorExists($schoolID, $validated['matron_type'], (int) $validated['matron_ref_id'])) {
                return response()->json(['success' => false, 'message' => 'Selected matron not found.'], 422);
            }
            $update['matron_type'] = $validated['matron_type'];
            $update['matron_ref_id'] = (int) $validated['matron_ref_id'];
        }

        if ($request->boolean('clear_patron')) {
            $update['patron_type'] = null;
            $update['patron_ref_id'] = null;
        } elseif (!empty($validated['patron_type']) && !empty($validated['patron_ref_id'])) {
            if (!$this->supervisorExists($schoolID, $validated['patron_type'], (int) $validated['patron_ref_id'])) {
                return response()->json(['success' => false, 'message' => 'Selected patron not found.'], 422);
            }
            $update['patron_type'] = $validated['patron_type'];
            $update['patron_ref_id'] = (int) $validated['patron_ref_id'];
        }

        if (empty($update)) {
            return response()->json(['success' => false, 'message' => 'Nothing to update.'], 422);
        }

        $block->update($update);
        $block->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Block supervisors updated.',
            'data' => [
                'blockID' => $block->blockID,
                'matron' => $this->resolveSupervisor($schoolID, $block->matron_type, $block->matron_ref_id),
                'patron' => $this->resolveSupervisor($schoolID, $block->patron_type, $block->patron_ref_id),
                'matron_type' => $block->matron_type,
                'matron_ref_id' => $block->matron_ref_id,
                'patron_type' => $block->patron_type,
                'patron_ref_id' => $block->patron_ref_id,
            ],
        ]);
    }

    /**
     * Students currently assigned to beds in a block + available beds.
     */
    public function apiBlockOccupancy($blockID)
    {
        [$ok, $schoolID] = $this->ensureAdminAccess();
        if (!$ok) {
            return $schoolID;
        }

        $block = Block::where('schoolID', $schoolID)->where('blockID', $blockID)->firstOrFail();
        $beds = Bed::where('schoolID', $schoolID)->where('blockID', $block->blockID)->get();
        $bedIds = $beds->pluck('bedID');

        $assignments = BedAssignment::with(['student.subclass.class', 'student.oldSubclass.class', 'bed'])
            ->where('schoolID', $schoolID)
            ->whereIn('bedID', $bedIds)
            ->whereNull('released_at')
            ->get()
            ->map(function ($assignment) {
                $student = $assignment->student;
                $subclass = $student?->subclass ?: $student?->oldSubclass;
                $className = $subclass?->class?->class_name ?? '';
                $stream = $subclass->subclass_name ?? '';

                return [
                    'assignmentID' => $assignment->assignmentID,
                    'bedID' => $assignment->bedID,
                    'bedNumber' => $assignment->bed->bed_number ?? null,
                    'studentID' => $assignment->studentID,
                    'studentName' => $student
                        ? trim(implode(' ', array_filter([$student->first_name, $student->middle_name, $student->last_name])))
                        : 'Unknown',
                    'admissionNumber' => $student->admission_number ?? null,
                    'gender' => $student->gender ?? null,
                    'className' => trim($className . ($stream ? ' / ' . $stream : '')),
                ];
            });

        $availableBeds = $beds->filter(fn ($bed) => $bed->status === 'Available')
            ->map(fn ($bed) => [
                'bedID' => $bed->bedID,
                'bedNumber' => $bed->bed_number,
                'roomID' => $bed->roomID,
                'status' => $bed->status,
            ])->values();

        return response()->json([
            'success' => true,
            'data' => [
                'block' => [
                    'blockID' => $block->blockID,
                    'blockName' => $block->block_name,
                    'blockSex' => $block->block_sex ?? null,
                    'matron' => $this->resolveSupervisor($schoolID, $block->matron_type ?? null, $block->matron_ref_id ?? null),
                    'patron' => $this->resolveSupervisor($schoolID, $block->patron_type ?? null, $block->patron_ref_id ?? null),
                ],
                'students' => $assignments->values(),
                'availableBeds' => $availableBeds,
                'totalBeds' => $beds->count(),
                'occupiedBeds' => $assignments->count(),
            ],
        ]);
    }

    private function supervisorExists(int $schoolID, string $type, int $id): bool
    {
        if ($type === 'teacher') {
            return Teacher::where('schoolID', $schoolID)->where('id', $id)->where('status', 'Active')->exists();
        }
        if ($type === 'staff') {
            return OtherStaff::where('schoolID', $schoolID)->where('id', $id)->where('status', 'Active')->exists();
        }

        return false;
    }

    private function resolveSupervisor(int $schoolID, ?string $type, $refId): ?array
    {
        if (!$type || !$refId) {
            return null;
        }

        if ($type === 'teacher') {
            $person = Teacher::where('schoolID', $schoolID)->where('id', $refId)->first();
        } elseif ($type === 'staff') {
            $person = OtherStaff::where('schoolID', $schoolID)->where('id', $refId)->first();
        } else {
            return null;
        }

        if (!$person) {
            return null;
        }

        return [
            'type' => $type,
            'id' => (int) $person->id,
            'name' => trim(implode(' ', array_filter([$person->first_name, $person->middle_name, $person->last_name]))),
            'gender' => $person->gender ?? null,
            'label' => $type === 'teacher' ? 'Teacher' : 'Staff',
            'employee_number' => $person->employee_number ?? null,
        ];
    }
}
