<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DepartmentMember;
use App\Models\OtherStaff;
use App\Models\Role;
use App\Models\School;
use App\Models\SchoolVisitor;
use App\Models\StaffProfession;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Watchman;
use App\Services\SmsService;
use App\Services\WatchmanStaffService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class WatchmanController extends Controller
{
    public function manage()
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $schoolID = Session::get('schoolID');
        // Watchman is registered as Other Staff (full staff profile), not a separate menu.
        $watchmanService = app(WatchmanStaffService::class);
        $watchmanService->ensureWatchmanProfession($schoolID);
        // Restore legacy watchmen rows into Other Staff so old accounts reappear in Manage Staff.
        $watchmanService->syncLegacyWatchmenToStaff($schoolID);

        return redirect()->route('manageTeachers', [
            'tab' => 'staff',
            'section' => 'view-staff',
            'position' => 'watchman',
        ])->with('success', 'Watchman accounts are listed under Other Staff (Watchman position).');
    }

    public function get($id)
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $schoolID = Session::get('schoolID');
        $watchman = Watchman::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$watchman) {
            return response()->json(['success' => false, 'message' => 'Watchman not found'], 404);
        }

        return response()->json(['success' => true, 'watchman' => $watchman]);
    }

    public function update(Request $request)
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $schoolID = Session::get('schoolID');

        $validator = Validator::make($request->all(), [
            'id'           => 'required|integer',
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'status'       => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $watchman = Watchman::where('schoolID', $schoolID)->where('id', $request->id)->first();
        if (!$watchman) {
            return response()->json(['success' => false, 'message' => 'Watchman not found'], 404);
        }

        $newEmail = $request->email ?: ($request->phone_number . '@watchman.local');
        $oldPhone = $watchman->phone_number;

        $uniqueValidator = Validator::make($request->all(), [
            'phone_number' => 'unique:watchmen,phone_number,' . $watchman->id . '|unique:users,name,' . $oldPhone . ',name',
            'email'        => 'unique:users,email,' . $watchman->email . ',email',
        ]);

        if ($uniqueValidator->fails()) {
            return response()->json(['success' => false, 'errors' => $uniqueValidator->errors()], 422);
        }

        DB::transaction(function () use ($request, $watchman, $newEmail, $oldPhone) {
            $watchman->update([
                'first_name'   => $request->first_name,
                'last_name'    => $request->last_name,
                'phone_number' => $request->phone_number,
                'email'        => $newEmail,
                'status'       => $request->status,
            ]);

            $user = User::where('user_type', 'Watchman')->where('name', $oldPhone)->first();
            if ($user) {
                $user->name = $request->phone_number;
                $user->email = $newEmail;
                $user->password = Hash::make($request->first_name);
                $user->save();
            }
        });

        return response()->json(['success' => true, 'message' => 'Watchman updated successfully.']);
    }

    public function destroy($id)
    {
        $userType = Session::get('user_type');
        if (!in_array($userType, ['Admin', 'Staff', 'Teacher'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $schoolID = Session::get('schoolID');
        $watchman = Watchman::where('schoolID', $schoolID)->where('id', $id)->first();
        if (!$watchman) {
            return response()->json(['success' => false, 'message' => 'Watchman not found'], 404);
        }

        DB::transaction(function () use ($watchman) {
            User::where('user_type', 'Watchman')
                ->where(function ($q) use ($watchman) {
                    $q->where('name', $watchman->phone_number);
                    if ($watchman->email) {
                        $q->orWhere('email', $watchman->email);
                    }
                })
                ->delete();
            $watchman->delete();
        });

        return response()->json(['success' => true, 'message' => 'Watchman deleted successfully.']);
    }

    public function store(Request $request)
    {
        // Incomplete watchman-only registration is disabled.
        // Watchmen must be registered as Other Staff with the full staff profile.
        return redirect()->route('manageTeachers', [
            'tab' => 'staff',
            'section' => 'add-staff',
            'position' => 'watchman',
        ]);
    }

    public function dashboard()
    {
        $userType = Session::get('user_type');
        if ($userType !== 'Watchman') {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        return redirect()->route('watchman.visitors');
    }

    public function visitors()
    {
        $userType = Session::get('user_type');
        if ($userType !== 'Watchman') {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $schoolID = Session::get('schoolID');
        $school = School::find($schoolID);

        return view('Watchman.visitors', [
            'school' => $school,
            'watchmanName' => Session::get('watchman_name', 'Watchman'),
            'visitOffices' => $this->buildVisitOffices($schoolID),
        ]);
    }

    /**
     * Offices/departments for Watchman Ofisi column:
     * teacher roles (Academic, Headmaster, ...) + staff professions (Accountant, ...).
     */
    public function visitOffices()
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');
        if (!$userType || $userType !== 'Watchman' || !$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $this->buildVisitOffices($schoolID),
        ]);
    }

    /**
     * People who can be visited: teachers and/or staff, optionally filtered by office/role/profession.
     */
    public function visitHosts(Request $request)
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');
        if (!$userType || $userType !== 'Watchman' || !$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $type = strtolower(trim((string) $request->query('type', ''))); // teacher|staff|''
        $officeKey = trim((string) $request->query('office', ''));
        $q = trim((string) $request->query('q', ''));

        $people = collect();

        $includeTeachers = $type === '' || $type === 'teacher';
        $includeStaff = $type === '' || $type === 'staff';

        [$officeKind, $officeId] = $this->parseOfficeKey($officeKey);

        $departmentTeacherIds = null;
        $departmentStaffIds = null;
        if ($officeKind === 'department' && $officeId) {
            $department = Department::where('schoolID', $schoolID)
                ->where('departmentID', $officeId)
                ->first();
            $departmentTeacherIds = collect();
            $departmentStaffIds = collect();
            if ($department) {
                if ($department->head_teacherID) {
                    $departmentTeacherIds->push((int) $department->head_teacherID);
                }
                if ($department->head_staffID) {
                    $departmentStaffIds->push((int) $department->head_staffID);
                }
                $members = DepartmentMember::where('departmentID', $officeId)->get(['teacherID', 'staffID']);
                foreach ($members as $member) {
                    if ($member->teacherID) {
                        $departmentTeacherIds->push((int) $member->teacherID);
                    }
                    if ($member->staffID) {
                        $departmentStaffIds->push((int) $member->staffID);
                    }
                }
            }
            $departmentTeacherIds = $departmentTeacherIds->filter()->unique()->values();
            $departmentStaffIds = $departmentStaffIds->filter()->unique()->values();
        }

        if ($includeTeachers && $officeKind !== 'profession') {
            $teacherQuery = Teacher::query()
                ->where('schoolID', $schoolID)
                ->where(function ($query) {
                    $query->whereNull('status')->orWhere('status', 'Active');
                });

            if ($officeKind === 'role' && $officeId) {
                $teacherIds = DB::table('role_user')
                    ->where('role_id', $officeId)
                    ->whereNotNull('teacher_id')
                    ->pluck('teacher_id')
                    ->filter()
                    ->unique()
                    ->values();
                $teacherQuery->whereIn('id', $teacherIds);
            } elseif ($officeKind === 'department') {
                $teacherQuery->whereIn('id', $departmentTeacherIds ?? []);
            }

            if ($q !== '') {
                $like = '%' . $q . '%';
                $teacherQuery->where(function ($query) use ($like) {
                    $query->where('first_name', 'like', $like)
                        ->orWhere('middle_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('phone_number', 'like', $like)
                        ->orWhere('employee_number', 'like', $like);
                });
            }

            $people = $people->merge(
                $teacherQuery->orderBy('first_name')->limit(40)->get()->map(function (Teacher $teacher) {
                    return [
                        'type' => 'teacher',
                        'id' => $teacher->id,
                        'name' => trim(implode(' ', array_filter([
                            $teacher->first_name,
                            $teacher->middle_name,
                            $teacher->last_name,
                        ]))),
                        'phone' => $teacher->phone_number,
                        'label' => 'Mwalimu',
                        'office' => $teacher->position,
                    ];
                })
            );
        }

        if ($includeStaff && $officeKind !== 'role') {
            $staffQuery = OtherStaff::query()
                ->with('profession')
                ->where('schoolID', $schoolID)
                ->where(function ($query) {
                    $query->whereNull('status')->orWhere('status', 'Active');
                });

            if ($officeKind === 'profession' && $officeId) {
                $staffQuery->where('profession_id', $officeId);
            } elseif ($officeKind === 'department') {
                $staffQuery->whereIn('id', $departmentStaffIds ?? []);
            }

            if ($q !== '') {
                $like = '%' . $q . '%';
                $staffQuery->where(function ($query) use ($like) {
                    $query->where('first_name', 'like', $like)
                        ->orWhere('middle_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('phone_number', 'like', $like)
                        ->orWhere('employee_number', 'like', $like);
                });
            }

            $people = $people->merge(
                $staffQuery->orderBy('first_name')->limit(40)->get()->map(function (OtherStaff $staff) {
                    return [
                        'type' => 'staff',
                        'id' => $staff->id,
                        'name' => trim(implode(' ', array_filter([
                            $staff->first_name,
                            $staff->middle_name,
                            $staff->last_name,
                        ]))),
                        'phone' => $staff->phone_number,
                        'label' => 'Staff',
                        'office' => $staff->profession->name ?? $staff->position,
                    ];
                })
            );
        }

        return response()->json([
            'success' => true,
            'data' => $people->values()->take(50),
        ]);
    }

    public function todayVisitors()
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');
        if (!$userType || $userType !== 'Watchman' || !$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $today = Carbon::today()->toDateString();
        $visitors = SchoolVisitor::where('schoolID', $schoolID)
            ->whereDate('visit_date', $today)
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $visitors->map(function ($visitor) {
                return [
                    'visitorID' => $visitor->visitorID,
                    'visitDate' => $visitor->visit_date ? $visitor->visit_date->format('Y-m-d') : null,
                    'name' => $visitor->name,
                    'contact' => $visitor->contact,
                    'occupation' => $visitor->occupation,
                    'reason' => $visitor->reason,
                    'officeVisited' => $visitor->office_visited ?? null,
                    'hostType' => $visitor->host_type ?? null,
                    'hostId' => $visitor->host_id ?? null,
                    'hostName' => $visitor->host_name ?? null,
                    'hostPhone' => $visitor->host_phone ?? null,
                    'signedInAt' => $visitor->signed_in_at ? $visitor->signed_in_at->format('Y-m-d H:i') : null,
                    'signedOutAt' => $visitor->signed_out_at ? $visitor->signed_out_at->format('Y-m-d H:i') : null,
                    'signature' => $visitor->signature,
                ];
            }),
        ]);
    }

    public function storeVisitors(Request $request)
    {
        $userType = Session::get('user_type');
        $schoolID = Session::get('schoolID');
        if (!$userType || $userType !== 'Watchman' || !$schoolID) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
        }

        $names = $request->input('name', []);
        $contacts = $request->input('contact', []);
        $occupations = $request->input('occupation', []);
        $reasons = $request->input('reason', []);
        $offices = $request->input('office_visited', []);
        $hostTypes = $request->input('host_type', []);
        $hostIds = $request->input('host_id', []);
        $signatures = $request->input('signature', []);

        $today = Carbon::today()->toDateString();
        $now = now();
        $rows = [];
        $hasOffice = Schema::hasColumn('school_visitors', 'office_visited');
        $hasSignedIn = Schema::hasColumn('school_visitors', 'signed_in_at');
        $hasHostType = Schema::hasColumn('school_visitors', 'host_type');
        $hasHostId = Schema::hasColumn('school_visitors', 'host_id');
        $hasHostName = Schema::hasColumn('school_visitors', 'host_name');
        $hasHostPhone = Schema::hasColumn('school_visitors', 'host_phone');

        foreach ($names as $index => $name) {
            $trimmed = trim((string) $name);
            if ($trimmed === '') {
                continue;
            }

            $officeLabel = isset($offices[$index]) ? trim((string) $offices[$index]) : null;
            $hostType = isset($hostTypes[$index]) ? strtolower(trim((string) $hostTypes[$index])) : '';
            $hostId = isset($hostIds[$index]) ? (int) $hostIds[$index] : 0;
            $host = $this->resolveVisitHost($schoolID, $hostType, $hostId);

            // If ofisi key like role:3 was posted, map to label.
            if ($officeLabel && str_contains($officeLabel, ':')) {
                $officeMeta = collect($this->buildVisitOffices($schoolID))
                    ->firstWhere('key', $officeLabel);
                if ($officeMeta) {
                    $officeLabel = $officeMeta['label'];
                }
            }
            if (!$officeLabel && $host && !empty($host['office'])) {
                $officeLabel = $host['office'];
            }

            $row = [
                'schoolID' => $schoolID,
                'visit_date' => $today,
                'name' => $trimmed,
                'contact' => isset($contacts[$index]) ? trim((string) $contacts[$index]) : null,
                'occupation' => isset($occupations[$index]) ? trim((string) $occupations[$index]) : null,
                'reason' => isset($reasons[$index]) ? trim((string) $reasons[$index]) : null,
                'signature' => isset($signatures[$index]) ? $signatures[$index] : null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if ($hasOffice) {
                $row['office_visited'] = $officeLabel ?: null;
            }
            if ($hasHostType) {
                $row['host_type'] = $host['type'] ?? null;
            }
            if ($hasHostId) {
                $row['host_id'] = $host['id'] ?? null;
            }
            if ($hasHostName) {
                $row['host_name'] = $host['name'] ?? null;
            }
            if ($hasHostPhone) {
                $row['host_phone'] = $host['phone'] ?? null;
            }
            if ($hasSignedIn) {
                $row['signed_in_at'] = $now;
            }
            $rows[] = $row;
        }

        if (empty($rows)) {
            return response()->json(['success' => false, 'message' => 'Please enter at least one visitor.'], 422);
        }

        DB::table('school_visitors')->insert($rows);

        $smsStatusMessage = null;
        try {
            $school = School::find($schoolID);
            $schoolPhone = $school->phone ?? null;
            $smsService = new SmsService();
            $sentHosts = 0;
            $failedHosts = 0;
            $sentSchool = 0;

            foreach ($rows as $row) {
                $body = 'Mgeni mpya ameingia Shuleni jina: ' . $row['name']
                    . ', lengo: ' . ($row['reason'] ?? 'N/A')
                    . ', simu: ' . ($row['contact'] ?? 'N/A');
                if (!empty($row['office_visited'])) {
                    $body .= ', ofisi: ' . $row['office_visited'];
                }

                $message = '';
                if (!($school && $school->senderID)) {
                    $message .= ($school->school_name ?? 'Shule') . ': ';
                }
                $message .= $body;

                $hostPhone = $row['host_phone'] ?? null;
                if ($hostPhone) {
                    $smsResult = $smsService->sendSms($hostPhone, $message, null, $schoolID);
                    if ($smsResult['success']) {
                        $sentHosts++;
                    } else {
                        $failedHosts++;
                        Log::error('Visitor host SMS failed: ' . ($smsResult['message'] ?? 'Unknown error'));
                    }
                } elseif ($schoolPhone) {
                    $smsResult = $smsService->sendSms($schoolPhone, $message, null, $schoolID);
                    if ($smsResult['success']) {
                        $sentSchool++;
                    } else {
                        $failedHosts++;
                        Log::error('Visitor school SMS failed: ' . ($smsResult['message'] ?? 'Unknown error'));
                    }
                } else {
                    $failedHosts++;
                    Log::warning('Visitor SMS skipped: no host phone and school phone missing.');
                }
            }

            if ($sentHosts > 0 && $failedHosts === 0) {
                $smsStatusMessage = "SMS imetumwa kwa mtu anayetafutwa ({$sentHosts}).";
            } elseif ($sentHosts > 0) {
                $smsStatusMessage = "SMS imetumwa kwa baadhi ya watu anayotafutwa ({$sentHosts}), baadhi zimeshindikana.";
            } elseif ($sentSchool > 0) {
                $smsStatusMessage = 'Hakuna mtu maalum aliyechaguliwa; SMS imetumwa kwa namba ya shule: ' . $schoolPhone;
            } else {
                $smsStatusMessage = 'SMS haikutumwa. Chagua mwalimu/staff anayetafutwa au hakikisha namba ya simu ipo.';
            }
        } catch (\Exception $e) {
            Log::error('Visitor SMS error: ' . $e->getMessage());
            $smsStatusMessage = 'SMS haikutumwa kutokana na hitilafu ya mfumo.';
        }

        $message = 'Visitors recorded successfully.';
        if ($smsStatusMessage) {
            $message .= ' ' . $smsStatusMessage;
        }

        return response()->json(['success' => true, 'message' => $message]);
    }

    private function buildVisitOffices($schoolID): array
    {
        if (!$schoolID) {
            return [];
        }

        $offices = [];

        $roles = Role::query()
            ->where(function ($q) use ($schoolID) {
                $q->where('schoolID', $schoolID)->orWhereNull('schoolID');
            })
            ->orderBy('role_name')
            ->get(['id', 'role_name']);

        foreach ($roles as $role) {
            $label = trim((string) $role->role_name);
            if ($label === '') {
                continue;
            }
            $offices[] = [
                'key' => 'role:' . $role->id,
                'label' => $label,
                'kind' => 'role',
                'group' => 'Majukumu ya Walimu',
            ];
        }

        $professions = StaffProfession::query()
            ->where('schoolID', $schoolID)
            ->orderBy('name')
            ->get(['id', 'name']);

        foreach ($professions as $profession) {
            $label = trim((string) $profession->name);
            if ($label === '') {
                continue;
            }
            $offices[] = [
                'key' => 'profession:' . $profession->id,
                'label' => $label,
                'kind' => 'profession',
                'group' => 'Nafasi za Staff',
            ];
        }

        $departments = Department::query()
            ->where('schoolID', $schoolID)
            ->orderBy('department_name')
            ->get(['departmentID', 'department_name', 'type']);

        foreach ($departments as $department) {
            $label = trim((string) $department->department_name);
            if ($label === '') {
                continue;
            }
            $typeLabel = $department->type ? ' (' . $department->type . ')' : '';
            $offices[] = [
                'key' => 'department:' . $department->departmentID,
                'label' => $label . $typeLabel,
                'kind' => 'department',
                'group' => 'Departments',
            ];
        }

        return $offices;
    }

    private function parseOfficeKey(?string $officeKey): array
    {
        $officeKey = trim((string) $officeKey);
        if ($officeKey === '' || !str_contains($officeKey, ':')) {
            return [null, null];
        }
        [$kind, $id] = explode(':', $officeKey, 2);
        $kind = strtolower(trim($kind));
        $id = (int) $id;
        if (!in_array($kind, ['role', 'profession', 'department'], true) || $id <= 0) {
            return [null, null];
        }
        return [$kind, $id];
    }

    private function resolveVisitHost($schoolID, string $hostType, int $hostId): ?array
    {
        if ($hostId <= 0 || !in_array($hostType, ['teacher', 'staff'], true)) {
            return null;
        }

        if ($hostType === 'teacher') {
            $teacher = Teacher::where('schoolID', $schoolID)->where('id', $hostId)->first();
            if (!$teacher) {
                return null;
            }
            return [
                'type' => 'teacher',
                'id' => $teacher->id,
                'name' => trim(implode(' ', array_filter([
                    $teacher->first_name,
                    $teacher->middle_name,
                    $teacher->last_name,
                ]))),
                'phone' => $teacher->phone_number,
                'office' => $teacher->position,
            ];
        }

        $staff = OtherStaff::with('profession')
            ->where('schoolID', $schoolID)
            ->where('id', $hostId)
            ->first();
        if (!$staff) {
            return null;
        }

        return [
            'type' => 'staff',
            'id' => $staff->id,
            'name' => trim(implode(' ', array_filter([
                $staff->first_name,
                $staff->middle_name,
                $staff->last_name,
            ]))),
            'phone' => $staff->phone_number,
            'office' => $staff->profession->name ?? $staff->position,
        ];
    }
}
