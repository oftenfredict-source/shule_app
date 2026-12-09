<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use App\Models\BedAssignment;
use App\Models\Block;
use App\Models\HostelAttendance;
use App\Models\HostelSickReport;
use App\Models\Room;
use App\Services\HostelSupervisorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

/**
 * Dashboard for a hostel matron / patron (a teacher or other staff member the admin assigned to a
 * hostel block): hostel, students, who is sick, and a way to report / follow up sick students.
 */
class HostelDashboardController extends Controller
{
    private function supervisors(): HostelSupervisorService
    {
        return app(HostelSupervisorService::class);
    }

    private function denied(Request $request, string $message = 'You are not assigned to any hostel.')
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => false, 'message' => $message], 403);
        }

        $userType = Session::get('user_type');
        $target = $userType === 'Teacher'
            ? 'teachersDashboard'
            : ($userType === 'Staff' ? 'staffDashboard' : 'login');

        return redirect()->route($target)->with('error', $message);
    }

    public function index(Request $request)
    {
        $who = $this->supervisors()->current();
        if (!$who) {
            return $this->denied($request, 'Please log in as a teacher or staff member.');
        }

        $classicUrl = $who['type'] === 'staff'
            ? route('staffDashboard', ['classic' => 1])
            : route('teachersDashboard', ['classic' => 1]);

        $blocks = $this->supervisors()->blocksFor($who);
        if ($blocks->isEmpty()) {
            // A Matron / Patron by profession who has not been given a hostel yet.
            if ($this->supervisors()->hasHostelProfession($who)) {
                return view('Hostel.not_assigned', [
                    'who' => $who,
                    'classicDashboardUrl' => $classicUrl,
                ]);
            }

            return $this->denied($request);
        }

        $block = $blocks->firstWhere('blockID', (int) $request->query('block')) ?: $blocks->first();
        $data = $this->buildBlockData($who, $block);

        $viewData = array_merge($data, [
            'who' => $who,
            'blocks' => $blocks,
            'block' => $block,
            'portalRole' => $who['type'],
            'hasSickTable' => Schema::hasTable('hostel_sick_reports'),
            'hasRollcallTable' => Schema::hasTable('hostel_attendances'),
            'classicDashboardUrl' => $classicUrl,
        ]);

        return view('Hostel.dashboard', $viewData);
    }

    /**
     * Matron / patron own hostel report (roll call + sick for their blocks).
     */
    public function reports(Request $request)
    {
        $who = $this->supervisors()->current();
        if (!$who) {
            return $this->denied($request, 'Please log in as a teacher or staff member.');
        }

        $classicUrl = $who['type'] === 'staff'
            ? route('staffDashboard', ['classic' => 1])
            : route('teachersDashboard', ['classic' => 1]);

        $blocks = $this->supervisors()->blocksFor($who);
        if ($blocks->isEmpty()) {
            if ($this->supervisors()->hasHostelProfession($who)) {
                return view('Hostel.not_assigned', [
                    'who' => $who,
                    'classicDashboardUrl' => $classicUrl,
                ]);
            }

            return $this->denied($request);
        }

        $block = $blocks->firstWhere('blockID', (int) $request->query('block')) ?: $blocks->first();
        $data = $this->buildBlockData($who, $block);

        $absentRows = $data['students']->filter(fn ($s) => ($s['attendance']['status'] ?? null) === 'Absent')->values();
        $permissionRows = $data['students']->filter(fn ($s) => ($s['attendance']['status'] ?? null) === 'Permission')->values();
        $presentRows = $data['students']->filter(fn ($s) => ($s['attendance']['status'] ?? null) === 'Present')->values();

        return view('Hostel.reports', array_merge($data, [
            'who' => $who,
            'blocks' => $blocks,
            'block' => $block,
            'portalRole' => $who['type'],
            'hasSickTable' => Schema::hasTable('hostel_sick_reports'),
            'hasRollcallTable' => Schema::hasTable('hostel_attendances'),
            'classicDashboardUrl' => $classicUrl,
            'absentRows' => $absentRows,
            'permissionRows' => $permissionRows,
            'presentRows' => $presentRows,
        ]));
    }

    /**
     * Everything the dashboard shows for one block.
     */
    private function buildBlockData(array $who, Block $block): array
    {
        $schoolID = (int) $who['schoolID'];
        $svc = $this->supervisors();

        $beds = Bed::where('schoolID', $schoolID)->where('blockID', $block->blockID)->get();
        $rooms = Room::where('schoolID', $schoolID)->where('blockID', $block->blockID)->get()->keyBy('roomID');
        $bedsById = $beds->keyBy('bedID');

        $assignments = BedAssignment::with(['student.subclass.class', 'student.oldSubclass.class'])
            ->where('schoolID', $schoolID)
            ->whereIn('bedID', $bedsById->keys())
            ->whereNull('released_at')
            ->get();

        $activeReports = collect();
        $recentResolved = collect();
        $recoveredLast30 = 0;
        if (Schema::hasTable('hostel_sick_reports')) {
            $activeReports = HostelSickReport::with(['student.subclass.class', 'student.oldSubclass.class', 'bed'])
                ->where('schoolID', $schoolID)
                ->where('blockID', $block->blockID)
                ->active()
                ->orderByRaw("FIELD(severity,'severe','moderate','mild')")
                ->orderByDesc('reported_at')
                ->get();

            $recentResolved = HostelSickReport::with(['student'])
                ->where('schoolID', $schoolID)
                ->where('blockID', $block->blockID)
                ->where('status', 'Recovered')
                ->orderByDesc('resolved_at')
                ->limit(8)
                ->get();

            $recoveredLast30 = HostelSickReport::where('schoolID', $schoolID)
                ->where('blockID', $block->blockID)
                ->where('status', 'Recovered')
                ->where('resolved_at', '>=', now()->subDays(30))
                ->count();
        }

        $sickByStudent = $activeReports->keyBy('studentID');

        $rollcallDate = request()->filled('date')
            ? Carbon::parse(request()->query('date'))->toDateString()
            : Carbon::today()->toDateString();
        $requestedSession = request()->query('session');
        $rollcallSession = in_array($requestedSession, HostelAttendance::SESSIONS, true)
            ? $requestedSession
            : ((int) now()->format('H') < 12 ? 'Morning' : 'Night');
        $attendanceByStudent = collect();
        $hasRollcallTable = Schema::hasTable('hostel_attendances');
        if ($hasRollcallTable) {
            $attendanceByStudent = HostelAttendance::where('schoolID', $schoolID)
                ->where('blockID', $block->blockID)
                ->whereDate('attendance_date', $rollcallDate)
                ->where('session', $rollcallSession)
                ->get()
                ->keyBy('studentID');
        }

        $bedLabel = function (?Bed $bed) use ($rooms) {
            if (!$bed) {
                return '-';
            }
            $room = $bed->roomID ? $rooms->get($bed->roomID) : null;
            $roomName = $room ? ($room->room_name ?: ('Room '.$room->room_number)) : null;

            return trim(($roomName ? $roomName.' · ' : '').'Bed '.$bed->bed_number);
        };

        $students = $assignments
            ->filter(fn ($a) => $a->student && ($a->student->status ?? 'Active') === 'Active')
            ->map(function ($a) use ($bedsById, $bedLabel, $sickByStudent, $attendanceByStudent) {
                $s = $a->student;
                $report = $sickByStudent->get($s->studentID);
                $att = $attendanceByStudent->get($s->studentID);

                return [
                    'studentID' => (int) $s->studentID,
                    'name' => $this->studentName($s),
                    'admission' => $s->admission_number,
                    'gender' => $s->gender,
                    'class' => $this->studentClass($s),
                    'bed' => $bedLabel($bedsById->get($a->bedID)),
                    'bedID' => (int) $a->bedID,
                    'photo' => $s->photo ? asset('userImages/'.$s->photo) : null,
                    'health' => $this->healthFlags($s),
                    'sick' => $report ? [
                        'status' => $report->status,
                        'severity' => $report->severity,
                    ] : null,
                    'attendance' => $att ? [
                        'status' => $att->status,
                        'notes' => $att->notes,
                    ] : null,
                ];
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $sickRows = $activeReports->map(function (HostelSickReport $r) use ($bedLabel) {
            $s = $r->student;

            return [
                'id' => (int) $r->sickReportID,
                'studentID' => (int) $r->studentID,
                'name' => $s ? $this->studentName($s) : 'Unknown student',
                'class' => $s ? $this->studentClass($s) : '',
                'bed' => $bedLabel($r->bed),
                'symptoms' => $r->symptoms,
                'details' => $r->details,
                'severity' => $r->severity,
                'action_taken' => $r->action_taken,
                'status' => $r->status,
                'reported_at' => $r->reported_at ? $r->reported_at->format('d M Y, H:i') : '',
                'reported_ago' => $r->reported_at ? $r->reported_at->diffForHumans() : '',
                'reported_by' => $r->reported_by_name,
                'photo' => $s && $s->photo ? asset('userImages/'.$s->photo) : null,
            ];
        })->values();

        $historyRows = $recentResolved->map(function (HostelSickReport $r) {
            return [
                'name' => $r->student ? $this->studentName($r->student) : 'Unknown student',
                'symptoms' => $r->symptoms,
                'reported_at' => $r->reported_at ? $r->reported_at->format('d M Y') : '',
                'resolved_at' => $r->resolved_at ? $r->resolved_at->format('d M Y') : '',
                'resolution_notes' => $r->resolution_notes,
                'resolved_by' => $r->resolved_by_name,
            ];
        })->values();

        $totalBeds = $beds->count();
        $occupied = $assignments->count();
        $classBreakdown = $students->groupBy(fn ($s) => $s['class'] ?: 'No class')
            ->map(fn ($g) => $g->count())
            ->sortKeys();

        return [
            'matron' => $svc->resolvePerson($schoolID, $block->matron_type, $block->matron_ref_id),
            'patron' => $svc->resolvePerson($schoolID, $block->patron_type, $block->patron_ref_id),
            'students' => $students,
            'sickRows' => $sickRows,
            'historyRows' => $historyRows,
            'stats' => [
                'students' => $students->count(),
                'boys' => $students->filter(fn ($s) => strtolower((string) $s['gender']) === 'male')->count(),
                'girls' => $students->filter(fn ($s) => strtolower((string) $s['gender']) === 'female')->count(),
                'rooms' => $rooms->count(),
                'beds_total' => $totalBeds,
                'beds_occupied' => $occupied,
                'beds_available' => max(0, $totalBeds - $occupied),
                'occupancy_pct' => $totalBeds > 0 ? (int) round($occupied / $totalBeds * 100) : 0,
                'sick' => $sickRows->count(),
                'severe' => $sickRows->where('severity', 'severe')->count(),
                'hospital' => $sickRows->where('status', 'Hospital')->count(),
                'recovered_30' => $recoveredLast30,
                'health_alerts' => $students->filter(fn ($s) => !empty($s['health']))->count(),
                'present' => $students->filter(fn ($s) => ($s['attendance']['status'] ?? null) === 'Present')->count(),
                'absent' => $students->filter(fn ($s) => ($s['attendance']['status'] ?? null) === 'Absent')->count(),
                'permission' => $students->filter(fn ($s) => ($s['attendance']['status'] ?? null) === 'Permission')->count(),
                'rollcall_marked' => $students->filter(fn ($s) => !empty($s['attendance']))->count(),
            ],
            'classBreakdown' => $classBreakdown,
            'rollcallDate' => $rollcallDate,
            'rollcallSession' => $rollcallSession,
            'hasRollcallTable' => $hasRollcallTable,
        ];
    }

    /**
     * Matron / patron saves hostel roll call (Present / Absent / Permission).
     */
    public function rollcallStore(Request $request)
    {
        $who = $this->supervisors()->current();
        if (!$who) {
            return $this->denied($request, 'Please log in as a teacher or staff member.');
        }
        if (!Schema::hasTable('hostel_attendances')) {
            return response()->json(['success' => false, 'message' => 'Roll call is not set up yet. Run migrations.'], 500);
        }

        $data = $request->validate([
            'blockID' => 'required|integer',
            'attendance_date' => 'required|date',
            'session' => 'required|in:Morning,Night',
            'entries' => 'required|array|min:1',
            'entries.*.studentID' => 'required|integer',
            'entries.*.bedID' => 'nullable|integer',
            'entries.*.status' => 'required|in:Present,Absent,Permission',
            'entries.*.notes' => 'nullable|string|max:500',
        ]);

        $block = $this->supervisors()->blocksFor($who)->firstWhere('blockID', (int) $data['blockID']);
        if (!$block) {
            return $this->denied($request, 'You are not the matron or patron of this hostel.');
        }

        $bedIds = Bed::where('schoolID', $who['schoolID'])->where('blockID', $block->blockID)->pluck('bedID');
        $allowedStudentIds = BedAssignment::where('schoolID', $who['schoolID'])
            ->whereIn('bedID', $bedIds)
            ->whereNull('released_at')
            ->pluck('studentID')
            ->map(fn ($id) => (int) $id)
            ->all();

        $date = Carbon::parse($data['attendance_date'])->toDateString();
        $session = $data['session'];
        $saved = 0;

        DB::transaction(function () use ($data, $who, $block, $allowedStudentIds, $date, $session, &$saved) {
            foreach ($data['entries'] as $entry) {
                $studentID = (int) $entry['studentID'];
                if (!in_array($studentID, $allowedStudentIds, true)) {
                    continue;
                }

                HostelAttendance::updateOrCreate(
                    [
                        'schoolID' => $who['schoolID'],
                        'blockID' => $block->blockID,
                        'studentID' => $studentID,
                        'attendance_date' => $date,
                        'session' => $session,
                    ],
                    [
                        'bedID' => $entry['bedID'] ?? null,
                        'status' => $entry['status'],
                        'notes' => $entry['notes'] ?? null,
                        'taken_by_type' => $who['type'],
                        'taken_by_id' => $who['id'],
                        'taken_by_name' => $who['name'],
                        'taken_at' => now(),
                    ]
                );
                $saved++;
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Roll call saved ('.$saved.' student'.($saved === 1 ? '' : 's').').',
            'saved' => $saved,
        ]);
    }

    /**
     * Matron / patron reports a sick student from their hostel.
     */
    public function sickStore(Request $request)
    {
        $who = $this->supervisors()->current();
        if (!$who) {
            return $this->denied($request, 'Please log in as a teacher or staff member.');
        }
        if (!Schema::hasTable('hostel_sick_reports')) {
            return response()->json(['success' => false, 'message' => 'Sick reports are not set up yet. Run migrations.'], 500);
        }

        $data = $request->validate([
            'blockID' => 'required|integer',
            'studentID' => 'required|integer',
            'symptoms' => 'required|string|max:255',
            'severity' => 'required|in:mild,moderate,severe',
            'status' => 'nullable|in:Sick,Hospital',
            'details' => 'nullable|string|max:2000',
            'action_taken' => 'nullable|string|max:2000',
        ]);

        $block = $this->supervisors()->blocksFor($who)->firstWhere('blockID', (int) $data['blockID']);
        if (!$block) {
            return $this->denied($request, 'You are not the matron or patron of this hostel.');
        }

        $bedIds = Bed::where('schoolID', $who['schoolID'])->where('blockID', $block->blockID)->pluck('bedID');
        $assignment = BedAssignment::where('schoolID', $who['schoolID'])
            ->whereIn('bedID', $bedIds)
            ->where('studentID', (int) $data['studentID'])
            ->whereNull('released_at')
            ->first();
        if (!$assignment) {
            return response()->json(['success' => false, 'message' => 'This student is not in your hostel.'], 422);
        }

        $already = HostelSickReport::where('schoolID', $who['schoolID'])
            ->where('studentID', (int) $data['studentID'])
            ->active()
            ->exists();
        if ($already) {
            return response()->json([
                'success' => false,
                'message' => 'This student already has an open sick report. Update that one instead.',
            ], 422);
        }

        $report = HostelSickReport::create([
            'schoolID' => $who['schoolID'],
            'blockID' => $block->blockID,
            'studentID' => (int) $data['studentID'],
            'bedID' => $assignment->bedID,
            'reported_by_type' => $who['type'],
            'reported_by_id' => $who['id'],
            'reported_by_name' => $who['name'],
            'symptoms' => trim($data['symptoms']),
            'details' => $data['details'] ?? null,
            'severity' => $data['severity'],
            'action_taken' => $data['action_taken'] ?? null,
            'status' => $data['status'] ?? 'Sick',
            'reported_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sick report saved.',
            'sickReportID' => $report->sickReportID,
        ]);
    }

    /**
     * Follow up an open report: move to hospital, or mark as recovered.
     */
    public function sickUpdate(Request $request, $sickReportID)
    {
        $who = $this->supervisors()->current();
        if (!$who) {
            return $this->denied($request, 'Please log in as a teacher or staff member.');
        }
        if (!Schema::hasTable('hostel_sick_reports')) {
            return response()->json(['success' => false, 'message' => 'Sick reports are not set up yet. Run migrations.'], 500);
        }

        $data = $request->validate([
            'status' => 'required|in:Hospital,Recovered',
            'notes' => 'nullable|string|max:2000',
        ]);

        $report = HostelSickReport::where('schoolID', $who['schoolID'])
            ->where('sickReportID', (int) $sickReportID)
            ->first();
        if (!$report) {
            return response()->json(['success' => false, 'message' => 'Report not found.'], 404);
        }

        $block = $this->supervisors()->blocksFor($who)->firstWhere('blockID', (int) $report->blockID);
        if (!$block) {
            return $this->denied($request, 'You are not the matron or patron of this hostel.');
        }

        if ($report->status === 'Recovered') {
            return response()->json(['success' => false, 'message' => 'This report is already closed.'], 422);
        }

        if ($data['status'] === 'Hospital') {
            $report->status = 'Hospital';
            if (!empty($data['notes'])) {
                $report->action_taken = trim(($report->action_taken ? $report->action_taken."\n" : '').$data['notes']);
            }
        } else {
            $report->status = 'Recovered';
            $report->resolved_at = now();
            $report->resolved_by_name = $who['name'];
            $report->resolution_notes = $data['notes'] ?? null;
        }
        $report->save();

        return response()->json([
            'success' => true,
            'message' => $data['status'] === 'Recovered' ? 'Marked as recovered.' : 'Marked as taken to hospital.',
        ]);
    }

    private function studentName($student): string
    {
        return trim(implode(' ', array_filter([$student->first_name, $student->middle_name, $student->last_name])));
    }

    private function studentClass($student): string
    {
        $subclass = $student->subclass ?: $student->oldSubclass;
        $className = $subclass?->class?->class_name ?? '';
        $stream = $subclass->subclass_name ?? '';

        return trim($className.($stream ? ' / '.$stream : ''));
    }

    /**
     * Known medical conditions recorded at registration (useful for a matron to know).
     *
     * @return array<int, string>
     */
    private function healthFlags($student): array
    {
        $flags = [];
        if (!empty($student->has_epilepsy)) {
            $flags[] = 'Epilepsy';
        }
        if (!empty($student->has_allergies)) {
            $flags[] = 'Allergies';
        }
        if (!empty($student->has_chronic_illness)) {
            $flags[] = 'Chronic illness';
        }
        if (!empty($student->has_disability) || !empty($student->is_disabled)) {
            $flags[] = 'Disability';
        }

        return $flags;
    }
}
