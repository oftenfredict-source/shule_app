<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Teacher;
use App\Models\School;
use App\Models\User;
use App\Models\OtherStaff;
use App\Models\StaffProfession;
use App\Models\FingerprintDevice;
use App\Services\SmsService;
use App\Services\WatchmanStaffService;
use App\Services\ZKTecoService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ManageTeachersController extends Controller
{
    /**
     * Map request TANGE fields onto teacher payload (+ auto age/experience).
     */
    private function tangePayloadFromRequest(Request $request): array
    {
        $dob = $request->input('date_of_birth') ?: null;
        $hired = $request->input('date_hired') ?: null;
        $experience = $request->input('experience');
        if ($hired) {
            try {
                $experience = Carbon::parse($hired)->diffInYears(Carbon::now()) . ' years';
            } catch (\Throwable $e) {
                // keep posted experience
            }
        }

        return [
            'tsc_number' => $request->input('tsc_number') ?: null,
            'establishment_rank' => $request->input('establishment_rank') ?: null,
            'salary_scale' => $request->input('salary_scale') ?: null,
            'qualification' => $request->input('qualification') ?: null,
            'specialization' => $request->input('specialization') ?: null,
            'subjects_teaching' => $request->input('subjects_teaching') ?: null,
            'experience' => $experience ?: null,
            'date_of_birth' => $dob,
            'date_hired' => $hired,
            'date_confirmed' => $request->input('date_confirmed') ?: null,
            'date_current_rank' => $request->input('date_current_rank') ?: null,
            'date_of_retirement' => $request->input('date_of_retirement') ?: null,
            'address' => $request->input('address') ?: null,
            'work_station' => $request->input('work_station') ?: null,
            'position' => $request->input('position') ?: null,
        ];
    }

    /**
     * Determine permission category based on permission name
     * New format: category_action (e.g. examination_create, examination_update, examination_delete, examination_read_only)
     */
    private function getPermissionCategory($permissionName)
    {
        $permissionName = strtolower($permissionName);

        // Specific checks for multi-word categories (must run before generic split)
        if (strpos($permissionName, 'student_attendance') !== false) {
            return 'student_attendance';
        }
        if (strpos($permissionName, 'teacher_attendance') !== false) {
            return 'teacher_attendance';
        }
        if (strpos($permissionName, 'subject_analysis') !== false) {
            return 'subject_analysis';
        }
        if (strpos($permissionName, 'printing_unit') !== false) {
            return 'printing_unit';
        }
        if (strpos($permissionName, 'school_visitors') !== false) {
            return 'school_visitors';
        }
        if (strpos($permissionName, 'scheme_of_work') !== false) {
            return 'scheme_of_work';
        }
        if (strpos($permissionName, 'lesson_plans') !== false) {
            return 'lesson_plans';
        }
        if (strpos($permissionName, 'academic_years') !== false) {
            return 'academic_years';
        }
        if (strpos($permissionName, 'student_id_card') !== false) {
            return 'student_id_card';
        }
        if (strpos($permissionName, 'teacher_duty') !== false) {
            return 'teacher_duty';
        }
        if (strpos($permissionName, 'staff_feedback') !== false) {
            return 'staff_feedback';
        }
        if (strpos($permissionName, 'black_book') !== false) {
            return 'black_book';
        }
        if (strpos($permissionName, 'inventory') !== false) {
            return 'inventory';
        }
        if (strpos($permissionName, 'transport') !== false) {
            return 'transport';
        }

        // New format: category_action (supports multi-word categories)
        if (strpos($permissionName, '_') !== false) {
            $category = '';
            if (strpos($permissionName, '_read_only') !== false) {
                $category = str_replace('_read_only', '', $permissionName);
            } else {
                $parts = explode('_', $permissionName);
                if (count($parts) > 1) {
                    array_pop($parts);
                    $category = implode('_', $parts);
                }
            }

            $validCategories = [
                'examination', 'classes', 'subject', 'result', 'attendance',
                'student_attendance', 'teacher_attendance', 'student', 'parent',
                'timetable', 'teacher', 'fees', 'accommodation', 'library', 'calendar', 'fingerprint',
                'task', 'sms', 'subject_analysis', 'printing_unit', 'watchman', 'school_visitors',
                'scheme_of_work', 'lesson_plans', 'academic_years', 'school', 'sponsor',
                'student_id_card', 'hr', 'teacher_duty', 'feedback', 'staff_feedback',
                'performance', 'accountant', 'goal', 'department', 'staff', 'black_book', 'inventory',
                'transport',
            ];
            if (in_array($category, $validCategories, true)) {
                return $category;
            }
        }

        // Legacy format - try to determine category from permission name
        // Examination permissions
        if (strpos($permissionName, 'examination') !== false || strpos($permissionName, 'exam') !== false) {
            return 'examination';
        }

        // Subject permissions
        if (strpos($permissionName, 'subject') !== false) {
            return 'subject';
        }

        // Attendance before generic teacher/student (legacy attendance_*)
        if (strpos($permissionName, 'attendance') !== false) {
            return 'attendance';
        }

        // Teacher permissions
        if (strpos($permissionName, 'teacher') !== false || strpos($permissionName, 'role') !== false) {
            return 'teacher';
        }

        // Class permissions
        if (strpos($permissionName, 'class') !== false) {
            return 'classes';
        }

        // Results permissions
        if (strpos($permissionName, 'result') !== false) {
            return 'result';
        }

        // Timetable permissions
        if (strpos($permissionName, 'timetable') !== false) {
            return 'timetable';
        }

        // Student permissions
        if (strpos($permissionName, 'student') !== false) {
            return 'student';
        }

        // Parent permissions
        if (strpos($permissionName, 'parent') !== false) {
            return 'parent';
        }

        // Fees permissions
        if (strpos($permissionName, 'fee') !== false) {
            return 'fees';
        }

        // Accommodation permissions
        if (strpos($permissionName, 'accommodation') !== false) {
            return 'accommodation';
        }

        // Library permissions
        if (strpos($permissionName, 'library') !== false) {
            return 'library';
        }

        // Calendar permissions
        if (strpos($permissionName, 'calendar') !== false || strpos($permissionName, 'holiday') !== false || strpos($permissionName, 'event') !== false) {
            return 'calendar';
        }

        // Fingerprint permissions
        if (strpos($permissionName, 'fingerprint') !== false) {
            return 'fingerprint';
        }

        // Task permissions
        if (strpos($permissionName, 'task') !== false) {
            return 'task';
        }

        // SMS permissions
        if (strpos($permissionName, 'sms') !== false || strpos($permissionName, 'notification') !== false) {
            return 'sms';
        }

        // Default to null if no match
        return null;
    }
    /**
     * Helper to check teacher permissions on backend
     */
    private function checkPermission($permissionName)
    {
        $userType = Session::get('user_type');
        if ($userType === 'Admin') {
            return true;
        }

        $teacherID = Session::get('teacherID');
        if (!$teacherID) {
            return false;
        }

        $roleIds = DB::table('role_user')->where('teacher_id', $teacherID)->pluck('role_id')->toArray();
        if (empty($roleIds)) {
            return false;
        }

        return DB::table('permissions')
            ->whereIn('role_id', $roleIds)
            ->where('name', $permissionName)
            ->exists();
    }

    public function manageTeachers()
    {
        $user = Session::get('user_type');

        if (!$user) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        // Check if teacher has access to this module
        if ($user === 'Teacher' && !$this->checkPermission('teacher_read_only') && !$this->checkPermission('teacher_create') && !$this->checkPermission('teacher_update') && !$this->checkPermission('teacher_delete')) {
             return redirect()->route('teachersDashboard')->with('error', 'You are not allowed to access Teacher Management.');
        }

        // If session exists, continue to page
        $schoolID = Session::get('schoolID');
        // Keep legacy Watchman table accounts visible under Other Staff (Watchman position).
        try {
            app(\App\Services\WatchmanStaffService::class)->syncLegacyWatchmenToStaff($schoolID);
        } catch (\Throwable $e) {
            // Non-fatal: page should still load even if sync fails.
        }
        $teachers = Teacher::where('schoolID', $schoolID)->get();
        $school   = School::find($schoolID);

        //get all roles for this school (including NULL for backward compatibility during transition)
        $roles = Role::where(function($query) use ($schoolID) {
            $query->where('schoolID', $schoolID)
                  ->orWhereNull('schoolID');
        })->get();

        // Get all available permissions organized by category
        // These are the permissions that can be assigned to roles
        $availablePermissions = [
            // Timetable Management
            'create_timetable_category',
            'edit_timetable_category',
            'delete_timetable_category',
            'show_timetable_category',
            'approve_timetable_category',
            'create_timetable',
            'edit_timetable',
            'show_timetable',
            'view_all_timetable',
            'review_timetable',
            'approval_timetable',

            // Class Management
            'create_class_category',
            'edit_class_category',
            'delete_class_category',
            'show_class_category',
            'view_all_class_category',
            'approval_class_category',
            'create_class',
            'edit_class',
            'delete_class',
            'show_class',
            'view_all_class',
            'review_class',
            'approval_class',
            'activate_class',
            'create_subclass',
            'edit_subclass',
            'delete_subclass',
            'view_subclass',
            'view_students',
            'view_subjects',
            'create_combie',
            'edit_combie',
            'delete_combie',
            'view_combies',

            // Examination Management (existing)
            'create_examination',
            'create_school_wide_all_subjects_exam',
            'create_specific_classes_all_subjects_exam',
            'create_school_wide_specific_subjects_exam',
            'create_specific_classes_specific_subjects_exam',
            'edit_exam',
            'delete_exam',
            'view_exam',
            'approve_uploaded_or_created_exams_questions',
            'approve_created_exam',
            'approve_results',
            'change_exam_status',
            'approve_exam',
            'reject_exam',
            'view_exam_papers',
            'approve_exam_paper',
            'reject_exam_paper',
            'manage_upload_paper',

            // Subject Management (existing)
            'create_subject',
            'update_subject',
            'delete_subject',
            'approve_created_subject',
            'activate_subject',
            'view_class_subjects',
            'create_class_subject',
            'update_class_subject',
            'delete_class_subject',
            'activate_class_subject',
            'view_subject_analysis',
            'printing_unit',
            'watchman',
            'school_visitors',
            'scheme_of_work',
            'lesson_plans',
            'academic_years',

            // Other
            'register_parents',
            'register_teachers',
            'register_students',

            // Management Links (New)
            'school_read_only',
            'parent_read_only',
            'sponsor_read_only',
            'student_id_card_read_only',
            'hr_permission_read_only',
            'teacher_duty_read_only',
            'teacher_duty_report',
            'feedback_read_only',
            'feedback_update',
            'staff_feedback_read_only',
            'staff_feedback_update',
            'performance_read_only',
            'accountant_read_only',
            'accountant_income',
            'accountant_budget',
            'accountant_expense_category',
            'accountant_income_category',
            'accountant_report',
            'goal_create',
            'goal_read_only',
            'goal_report',
            'department_read_only',

            // Staff Management (New)
            'staff_create',
            'staff_update',
            'staff_delete',
            'staff_read_only',

            // Black Book
            'black_book_create',
            'black_book_update',
            'black_book_delete',
            'black_book_read_only',

            // Inventory
            'inventory_create',
            'inventory_update',
            'inventory_delete',
            'inventory_read_only',

            // Transport
            'transport_create',
            'transport_update',
            'transport_delete',
            'transport_read_only',
        ];

        // Get permissions that are already assigned to roles (for display)
        $permissions = \App\Models\Permission::orderBy('name')->get();

        // Get teachers with their roles
        // Handle both cases: records with teacher_id (new) and records with user_id (old data)

        // Case 1: Records with teacher_id (new way)
        $rolesWithTeacherId = DB::table('role_user')
            ->join('teachers', 'role_user.teacher_id', '=', 'teachers.id')
            ->join('roles', 'role_user.role_id', '=', 'roles.id')
            ->where('teachers.schoolID', $schoolID)
            ->whereNotNull('role_user.teacher_id')
            ->select(
                'teachers.id as teacher_id',
                'teachers.first_name',
                'teachers.middle_name',
                'teachers.last_name',
                'teachers.email',
                'teachers.employee_number',
                'teachers.image',
                'teachers.gender',
                'roles.id as role_id',
                'roles.role_name',
                'role_user.id as role_user_id'
            )
            ->distinct()
            ->get();

        // Case 2: Records with user_id but no teacher_id (old data) - match by email
        $rolesWithUserId = DB::table('role_user')
            ->join('users', 'role_user.user_id', '=', 'users.id')
            ->join('teachers', 'users.email', '=', 'teachers.email')
            ->join('roles', 'role_user.role_id', '=', 'roles.id')
            ->where('teachers.schoolID', $schoolID)
            ->whereNull('role_user.teacher_id')
            ->whereNotNull('role_user.user_id')
            ->select(
                'teachers.id as teacher_id',
                'teachers.first_name',
                'teachers.middle_name',
                'teachers.last_name',
                'teachers.email',
                'teachers.employee_number',
                'teachers.image',
                'teachers.gender',
                'roles.id as role_id',
                'roles.role_name',
                'role_user.id as role_user_id'
            )
            ->distinct()
            ->get();

        // Merge both results and remove any duplicates based on role_user_id
        $teachersWithRoles = $rolesWithTeacherId->merge($rolesWithUserId)
            ->unique('role_user_id')
            ->values();

        app(WatchmanStaffService::class)->ensureWatchmanProfession($schoolID);

        $otherStaff = OtherStaff::where('schoolID', $schoolID)
            ->with('profession')
            ->get();
        $staffProfessions = StaffProfession::where('schoolID', $schoolID)
            ->with('permissions')
            ->orderBy('name')
            ->get();

        return view('Admin.manage_teachers', compact(
            'teachers',
            'roles',
            'teachersWithRoles',
            'permissions',
            'school',
            'otherStaff',
            'staffProfessions'
        ));
    }

    public function save_teacher_role(Request $request)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to assign teacher roles.'], 403);
        }

        try {
            // Validation
            $validator = Validator::make($request->all(), [
                'teacher_id' => 'required|exists:teachers,id',
                'role_id' => 'required|exists:roles,id',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            // Find the teacher
            $teacher = Teacher::find($request->teacher_id);
            if (!$teacher) {
                return response()->json(['error' => 'Teacher not found'], 404);
            }

            // Verify teacher belongs to the school
            if ($teacher->schoolID != $schoolID) {
                return response()->json(['error' => 'Teacher does not belong to this school'], 403);
            }

            // Check if role exists and belongs to this school
            $role = Role::where('id', $request->role_id)
                ->where('schoolID', $schoolID)
                ->first();
            if (!$role) {
                return response()->json(['error' => 'Role not found or does not belong to this school'], 404);
            }

            // Check if this teacher already has this role assigned (prevent duplicate assignment)
            $existingTeacherRole = DB::table('role_user')
                ->where('teacher_id', $teacher->id)
                ->where('role_id', $role->id)
                ->first();

            if ($existingTeacherRole) {
                return response()->json(['error' => 'This role is already assigned to this teacher.'], 400);
            }

            // Assign role using Spatie (if available)
            if (method_exists($teacher, 'assignRole')) {
                $teacher->assignRole($role);
            }

            // Also maintain backward compatibility with role_user table
            DB::table('role_user')->insert([
                'user_id' => null,
                'teacher_id' => $teacher->id,
                'role_id' => $role->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => 'Role assigned successfully to ' . $teacher->first_name . ' ' . $teacher->last_name
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function change_teacher_role(Request $request)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to change teacher roles.'], 403);
        }

        try {
            // Validation
            $validator = Validator::make($request->all(), [
                'role_user_id' => 'required|exists:role_user,id',
                'new_teacher_id' => 'required|exists:teachers,id',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Get current role assignment - handle both cases (with teacher_id or user_id)
            $currentRoleAssignment = DB::table('role_user')
                ->where('id', $request->role_user_id)
                ->first();

            if (!$currentRoleAssignment) {
                return response()->json(['error' => 'Role assignment not found'], 404);
            }

            // If it's an old record with user_id but no teacher_id, we need to handle it
            if (!$currentRoleAssignment->teacher_id && $currentRoleAssignment->user_id) {
                // Find teacher by email from user
                $user = User::find($currentRoleAssignment->user_id);
                if ($user) {
                    $teacher = Teacher::where('email', $user->email)->first();
                    if ($teacher) {
                        // Update the role_user record to have teacher_id
                        DB::table('role_user')
                            ->where('id', $request->role_user_id)
                            ->update([
                                'teacher_id' => $teacher->id,
                                'updated_at' => now(),
                            ]);
                        // Refresh the assignment
                        $currentRoleAssignment = DB::table('role_user')
                            ->where('id', $request->role_user_id)
                            ->first();
                    } else {
                        return response()->json(['error' => 'Teacher not found for this role assignment'], 404);
                    }
                } else {
                    return response()->json(['error' => 'User not found for this role assignment'], 404);
                }
            }

            // Now check if teacher_id exists
            if (!$currentRoleAssignment->teacher_id) {
                return response()->json(['error' => 'Role assignment not found or invalid'], 404);
            }

            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            // Get the role and verify it belongs to this school
            $role = Role::where('id', $currentRoleAssignment->role_id)
                ->where('schoolID', $schoolID)
                ->first();
            if (!$role) {
                return response()->json(['error' => 'Role not found or does not belong to this school'], 404);
            }

            // Get new teacher
            $newTeacher = Teacher::find($request->new_teacher_id);
            if (!$newTeacher) {
                return response()->json(['error' => 'New teacher not found'], 404);
            }

            // Check if new teacher already has this role
            $existingAssignment = DB::table('role_user')
                ->where('teacher_id', $newTeacher->id)
                ->where('role_id', $role->id)
                ->first();

            if ($existingAssignment) {
                return response()->json(['error' => 'This teacher already has this role assigned.'], 400);
            }

            // Get old teacher for removal
            $oldTeacher = Teacher::find($currentRoleAssignment->teacher_id);
            $oldTeacherName = $oldTeacher
                ? $oldTeacher->first_name . ' ' . $oldTeacher->last_name
                : 'Previous teacher';

            // Remove role from old teacher using Spatie (if available)
            if ($oldTeacher && method_exists($oldTeacher, 'removeRole')) {
                $oldTeacher->removeRole($role);
            }

            // Assign role to new teacher using Spatie (if available)
            if (method_exists($newTeacher, 'assignRole')) {
                $newTeacher->assignRole($role);
            }

            // Update the role assignment to new teacher (backward compatibility)
            DB::table('role_user')
                ->where('id', $request->role_user_id)
                ->update([
                    'teacher_id' => $newTeacher->id,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => 'Role "' . $role->role_name . '" has been changed from ' . $oldTeacherName . ' to ' . $newTeacher->first_name . ' ' . $newTeacher->last_name
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate a unique employee / check number (login username).
     */
    private function generateUniqueEmployeeNumber(?int $schoolID = null): string
    {
        $prefix = 'TCH';
        if ($schoolID) {
            $prefix .= $schoolID;
        }
        do {
            $candidate = $prefix . str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (
            Teacher::where('employee_number', $candidate)->exists() ||
            User::where('name', $candidate)->exists()
        );

        return $candidate;
    }

    /**
     * Default teacher login password: last_name + "staff"
     */
    private function teacherDefaultPlainPassword(string $lastName): string
    {
        return trim($lastName) . 'staff';
    }

    /**
     * Resolve employee number from request (auto or custom). Unique enforced.
     */
    private function resolveEmployeeNumber(Request $request): array
    {
        $mode = strtolower((string) ($request->input('employee_number_mode') ?: 'auto'));
        if (!in_array($mode, ['auto', 'custom'], true)) {
            $mode = 'auto';
        }

        if ($mode === 'auto') {
            $emp = $this->generateUniqueEmployeeNumber(
                $request->schoolID ? (int) $request->schoolID : (Session::get('schoolID') ? (int) Session::get('schoolID') : null)
            );
            return ['ok' => true, 'mode' => 'auto', 'employee_number' => $emp];
        }

        $emp = trim((string) $request->input('employee_number', ''));
        if ($emp === '') {
            return ['ok' => false, 'error' => 'Employee number is required for custom mode.', 'field' => 'employee_number'];
        }
        if (Teacher::where('employee_number', $emp)->exists() || User::where('name', $emp)->exists()) {
            return ['ok' => false, 'error' => 'Employee number already exists. Use a unique value.', 'field' => 'employee_number'];
        }

        return ['ok' => true, 'mode' => 'custom', 'employee_number' => $emp];
    }

    public function save_teachers(Request $request)
{
    // Permission check
    if (!$this->checkPermission('teacher_create')) {
        return response()->json(['error' => 'Unauthorized. You do not have permission to register teachers.'], 403);
    }

    try {
        $isQuick = $request->boolean('quick_reg') || $request->input('quick_reg') == 1;

        // Resolve employee number first (auto default)
        $resolved = $this->resolveEmployeeNumber($request);
        if (!$resolved['ok']) {
            return response()->json([
                'errors' => [
                    ($resolved['field'] ?? 'employee_number') => $resolved['error'],
                ],
            ], 422);
        }
        $employeeNumber = $resolved['employee_number'];

        // Quick reg: only names + phone (+ optional custom emp no). Fill unique placeholders for required account fields.
        if ($isQuick) {
            $validator = Validator::make($request->all(), [
                'first_name'   => 'required|string|max:255',
                'last_name'    => 'required|string|max:255',
                'middle_name'  => 'nullable|string|max:255',
                'phone_number' => [
                    'required',
                    'unique:teachers,phone_number',
                    'regex:/^255\d{9}$/',
                ],
            ], [
                'phone_number.regex' => 'Phone number must have 12 digits: start with 255 followed by 9 digits (e.g., 255614863345)',
                'phone_number.unique' => 'This phone number is already registered.',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'first_name'      => 'required|string|max:255',
                'last_name'       => 'required|string|max:255',
                'gender'          => 'required|in:Male,Female',
                'national_id'     => 'nullable|string|max:255|unique:teachers,national_id',
                'email'           => 'required|email|unique:teachers,email|unique:users,email',
                'phone_number'    => [
                    'required',
                    'unique:teachers,phone_number',
                    'regex:/^255\d{9}$/',
                ],
                'bank_account_number' => 'nullable|string|max:255',
                'image'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ], [
                'phone_number.regex' => 'Phone number must have 12 digits: start with 255 followed by 9 digits (e.g., 255614863345)',
                'image.max'         => 'Image must not exceed 2MB.',
                'image.mimes'       => 'Only JPG and PNG formats are allowed.',
            ]);
        }

        if ($validator->fails()) {
            $errors = [];
            foreach ($validator->errors()->toArray() as $field => $messages) {
                $errors[$field] = $messages[0];
            }
            return response()->json(['errors' => $errors], 422);
        }

        // Handle Image Upload
        $imageName = null;
        if ($request->hasFile('image')) {
            $scriptDir = isset($_SERVER['SCRIPT_FILENAME']) ? dirname($_SERVER['SCRIPT_FILENAME']) : public_path();
            $uploadPath = $scriptDir . '/userImages';

            if (!is_dir($uploadPath) && !@mkdir($uploadPath, 0777, true)) {
                $docRootPath = isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] . '/userImages' : null;
                if ($docRootPath && (is_dir($docRootPath) || @mkdir($docRootPath, 0777, true))) {
                    $uploadPath = $docRootPath;
                } else {
                    $uploadPath = public_path('userImages');
                }
            }

            if (!file_exists($uploadPath)) {
                @mkdir($uploadPath, 0755, true);
            }

            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move($uploadPath, $imageName);
        }

        $schoolID = Session::get('schoolID') ?? $request->schoolID ?? null;

        $fingerprintId = null;
        do {
            $fingerprintId = (string)rand(1000, 9999);
        } while (
            User::where('fingerprint_id', $fingerprintId)->exists() ||
            Teacher::where('fingerprint_id', $fingerprintId)->exists() ||
            Teacher::where('id', (int)$fingerprintId)->exists()
        );

        $firstName = trim((string) $request->first_name);
        $lastName = trim((string) $request->last_name);
        $middleName = $request->middle_name ? trim((string) $request->middle_name) : null;
        $phone = (string) $request->phone_number;

        if ($isQuick) {
            $gender = in_array($request->gender, ['Male', 'Female'], true) ? $request->gender : 'Male';
            do {
                $nationalId = 'QR-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 12));
            } while (Teacher::where('national_id', $nationalId)->exists());
            do {
                $email = strtolower($employeeNumber) . '.' . $phone . '@teachers.local';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $email = 't' . preg_replace('/\W+/', '', $employeeNumber) . '@teachers.local';
                }
            } while (
                Teacher::where('email', $email)->exists() ||
                User::where('email', $email)->exists()
            );
        } else {
            $gender = $request->gender;
            $nationalId = trim((string) $request->input('national_id', ''));
            $nationalId = $nationalId !== '' ? $nationalId : null;
            $email = $request->email;
        }

        $plainPassword = $this->teacherDefaultPlainPassword($lastName);

        $teacher = Teacher::create(array_merge([
            'id'             => (int)$fingerprintId,
            'schoolID'       => $schoolID,
            'first_name'     => $firstName,
            'middle_name'    => $middleName,
            'last_name'      => $lastName,
            'image'          => $imageName,
            'gender'         => $gender,
            'national_id'    => $nationalId,
            'employee_number' => $employeeNumber,
            'email'         => $email,
            'phone_number'  => $phone,
            'bank_account_number' => $request->bank_account_number ?? null,
            'status'        => $request->status ?? 'Active',
            'fingerprint_id' => $fingerprintId,
        ], $isQuick ? [] : $this->tangePayloadFromRequest($request)));

        User::create([
            'name'          => $employeeNumber,
            'email'         => $email,
            'password'      => bcrypt($plainPassword),
            'user_type'     => 'Teacher',
            'fingerprint_id' => $fingerprintId,
        ]);

        $smsResult = null;
        try {
            $school = School::find($schoolID);
            $schoolName = $school->school_name ?? 'ShuleXpert';
            $username = (string) $employeeNumber;

            $prefix = ($school && $school->senderID) ? "" : "{$schoolName}. ";
            $smsMessage = "{$prefix}Usajili umekamilika. Username: {$username}. Password: {$plainPassword}. Login: https://shulexpert.com/login";

            $smsService = new SmsService();
            $smsResult = $smsService->sendSms($phone, $smsMessage);
        } catch (\Exception $e) {
            $smsResult = ['success' => false, 'message' => $e->getMessage()];
        }

        return response()->json([
            'success' => 'Teacher added successfully!',
            'fingerprint_id' => $fingerprintId,
            'employee_number' => $employeeNumber,
            'employee_number_mode' => $resolved['mode'],
            'username' => $employeeNumber,
            'sms_success' => (bool)($smsResult['success'] ?? false),
            'sms_message' => $smsResult['message'] ?? null,
        ]);

    } catch (\Illuminate\Database\QueryException $e) {
        return response()->json([
            'error' => 'Database error: ' . $e->getMessage()
        ], 500);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'An error occurred: ' . $e->getMessage()
        ], 500);
    }
}

    public function get_teacher($id)
    {
        try {
            $teacher = Teacher::find($id);

            if (!$teacher) {
                return response()->json(['error' => 'Teacher not found'], 404);
            }

            $payload = $teacher->toArray();
            foreach (['date_of_birth', 'date_hired', 'date_confirmed', 'date_current_rank', 'date_of_retirement'] as $dateField) {
                if (!empty($payload[$dateField])) {
                    try {
                        $payload[$dateField] = Carbon::parse($payload[$dateField])->format('Y-m-d');
                    } catch (\Throwable $e) {
                        $payload[$dateField] = substr((string) $payload[$dateField], 0, 10);
                    }
                }
            }

            return response()->json(['teacher' => $payload]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update_teacher(Request $request)
    {
        $teacherId = $request->input('teacher_id');
        $sessionTeacherId = Session::get('teacherID');
        $isSelfUpdate = $sessionTeacherId && (int) $sessionTeacherId === (int) $teacherId
            && Session::get('user_type') === 'Teacher';

        if (!$isSelfUpdate && !$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to edit teacher details.'], 403);
        }

        try {
            $teacher = Teacher::find($teacherId);

            if (!$teacher) {
                return response()->json(['error' => 'Teacher not found'], 404);
            }

            if ($isSelfUpdate && (int) $teacher->schoolID !== (int) Session::get('schoolID')) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // For self-update, do not allow changing employment status from profile
            if ($isSelfUpdate && $request->filled('status') && $request->status !== $teacher->status) {
                $request->merge(['status' => $teacher->status]);
            }

            // Validation rules with unique constraints ignoring current teacher
            $validator = Validator::make($request->all(), [
                'teacher_id'      => 'required|exists:teachers,id',
                'first_name'      => 'required|string|max:255',
                'last_name'       => 'required|string|max:255',
                'gender'          => 'required|in:Male,Female',
                'national_id'     => 'nullable|string|max:255|unique:teachers,national_id,' . $teacherId,
                'employee_number' => 'required|unique:teachers,employee_number,' . $teacherId,
                'email'           => 'required|email|unique:teachers,email,' . $teacherId,
                'phone_number'    => [
                    'required',
                    'unique:teachers,phone_number,' . $teacherId,
                    'regex:/^255\d{9}$/'
                ],
                'bank_account_number' => 'nullable|string|max:255',
                'image'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ], [
                'phone_number.regex' => 'Phone number must have 12 digits: start with 255 followed by 9 digits (e.g., 255614863345)',
                'phone_number.unique' => 'This phone number is already taken by another teacher.',
                'email.unique' => 'This email is already taken by another teacher.',
                'national_id.unique' => 'This national ID is already taken by another teacher.',
                'employee_number.unique' => 'This employee number is already taken by another teacher.',
                'image.max'         => 'Image must not exceed 2MB.',
                'image.mimes'       => 'Only JPG and PNG formats are allowed.',
            ]);

            // If validation fails, return errors as JSON
            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Store original email before update
            $oldEmail = $teacher->email;

            // Handle Image Upload - only if new image is provided
            $imageName = $teacher->image; // Keep existing image by default
            if ($request->hasFile('image')) {
                // Determine upload path - Prioritize the directory where index.php is located
                $scriptDir = isset($_SERVER['SCRIPT_FILENAME']) ? dirname($_SERVER['SCRIPT_FILENAME']) : public_path();
                $uploadPath = $scriptDir . '/userImages';
                
                // If scriptDir doesn't exist or isn't writable, fallback to other common paths
                if (!is_dir($uploadPath) && !@mkdir($uploadPath, 0777, true)) {
                    $docRootPath = isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] . '/userImages' : null;
                    if ($docRootPath && (is_dir($docRootPath) || @mkdir($docRootPath, 0777, true))) {
                        $uploadPath = $docRootPath;
                    } else {
                        $uploadPath = public_path('userImages');
                    }
                }

                if (!file_exists($uploadPath)) {
                    @mkdir($uploadPath, 0755, true);
                }

                if (!file_exists($uploadPath)) {
                    @mkdir($uploadPath, 0755, true);
                }

                // Delete old image if exists
                if ($teacher->image && file_exists($uploadPath . '/' . $teacher->image)) {
                    unlink($uploadPath . '/' . $teacher->image);
                }

                $imageName = time().'_'.$request->file('image')->getClientOriginalName();
                $request->file('image')->move($uploadPath, $imageName);
            }

            $nationalId = trim((string) $request->input('national_id', ''));
            $nationalId = $nationalId !== '' ? $nationalId : null;

            // Update teacher
            $teacher->update(array_merge([
                'first_name'      => $request->first_name,
                'middle_name'     => $request->middle_name ?? null,
                'last_name'       => $request->last_name,
                'image'           => $imageName,
                'gender'          => $request->gender,
                'national_id'     => $nationalId,
                'employee_number' => $request->employee_number,
                'email'           => $request->email,
                'phone_number'    => $request->phone_number,
                'bank_account_number' => $request->bank_account_number ?? null,
                'status'          => $request->status ?? 'Active',
            ], $this->tangePayloadFromRequest($request)));

            // Update user account if email changed
            $user = User::where('email', $oldEmail)->first();
            if ($user) {
                $user->update([
                    'email' => $request->email,
                    'name' => $request->employee_number,
                ]);
            }

            return response()->json(['success' => 'Teacher updated successfully!']);

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'error' => 'Database error: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * New login password for a teacher or staff member who forgot theirs.
     */
    public function generateLoginPassword(Request $request)
    {
        $kind = (string) $request->input('kind');
        $id = (int) $request->input('id');
        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return response()->json(['error' => 'School haijapatikana kwenye session.'], 422);
        }

        if ($kind === 'teacher') {
            if (!$this->checkPermission('teacher_update')) {
                return response()->json(['error' => 'Huna ruhusa ya kubadili password ya mwalimu.'], 403);
            }
            $person = Teacher::where('id', $id)->where('schoolID', $schoolID)->first();
            $userTypes = ['Teacher'];
        } elseif ($kind === 'staff') {
            if (!$this->checkPermission('staff_update')) {
                return response()->json(['error' => 'Huna ruhusa ya kubadili password ya staff.'], 403);
            }
            $person = OtherStaff::where('id', $id)->where('schoolID', $schoolID)->first();
            // Watchman position uses user_type=Watchman, not Staff.
            $userTypes = ['Staff', 'Watchman'];
        } else {
            return response()->json(['error' => 'Aina ya akaunti haijulikani.'], 422);
        }

        if (!$person) {
            return response()->json(['error' => 'Akaunti haijapatikana kwenye shule hii.'], 404);
        }

        $loginUsername = trim((string) ($person->employee_number ?: $person->phone_number ?: ''));
        $user = $this->resolvePersonLoginUser($person, $userTypes);

        if (!$user) {
            // Recreate missing login so "Generate password" still works for legacy rows.
            $loginEmail = trim((string) ($person->email ?: ''));
            if ($loginEmail === '') {
                $loginEmail = ($person->phone_number ?: ('id' . $person->id)) . '@staff.local';
            }
            if ($loginUsername === '') {
                $loginUsername = 'user' . $person->id;
            }
            while (User::where('email', $loginEmail)->exists()) {
                $loginEmail = 'id' . $person->id . '.' . substr(md5((string) microtime(true)), 0, 6) . '@staff.local';
            }

            $resolvedType = $userTypes[0];
            if ($kind === 'staff') {
                $isWatchman = app(\App\Services\WatchmanStaffService::class)
                    ->isWatchmanProfession($person->profession_id ?? null);
                $resolvedType = $isWatchman ? 'Watchman' : 'Staff';
                if ($isWatchman && str_ends_with($loginEmail, '@staff.local') && empty($person->email)) {
                    $loginEmail = ($person->phone_number ?: ('id' . $person->id)) . '@watchman.local';
                }
            }

            $user = User::create([
                'name' => $loginUsername,
                'email' => $loginEmail,
                'password' => $this->makeReadablePassword(),
                'user_type' => $resolvedType,
                'fingerprint_id' => $person->fingerprint_id ?: (string) $person->id,
            ]);
        }

        $plainPassword = $this->makeReadablePassword();
        $user->password = $plainPassword;
        if ($loginUsername !== '') {
            $user->name = $loginUsername;
        }
        $user->save();

        $smsSent = false;
        $smsNote = 'SMS haijatumwa. Mpe password hii mwenyewe.';
        if (!empty($person->phone_number)) {
            try {
                $school = School::find($schoolID);
                $schoolName = $school->school_name ?? 'ShuleXpert';
                $prefix = ($school && $school->senderID) ? '' : "{$schoolName}. ";
                $message = "{$prefix}Password mpya ya ShuleXpert: {$plainPassword}. Username: {$loginUsername}. Ingia kisha ubadilishe.";
                $smsResult = (new SmsService())->sendSms($person->phone_number, $message, null, (int) $schoolID);
                $smsSent = (bool) ($smsResult['success'] ?? false);
                $smsNote = $smsSent
                    ? 'Password imetumwa kwa SMS pia.'
                    : ($smsResult['message'] ?? 'SMS haijatumwa. Nakili password hii.');
            } catch (\Throwable $e) {
                $smsNote = 'SMS haijatumwa. Nakili password hii.';
            }
        } else {
            $smsNote = 'Hana namba ya simu. Mpe password hii mwenyewe.';
        }

        return response()->json([
            'success' => true,
            'username' => $loginUsername !== '' ? $loginUsername : $user->name,
            'password' => $plainPassword,
            'sms_sent' => $smsSent,
            'sms_note' => $smsNote,
        ]);
    }

    /**
     * Find login user linked to a teacher/staff row (handles Watchman + legacy emails).
     *
     * @param  \App\Models\Teacher|\App\Models\OtherStaff  $person
     * @param  array<int, string>  $userTypes
     */
    private function resolvePersonLoginUser($person, array $userTypes): ?User
    {
        $names = array_values(array_unique(array_filter([
            trim((string) ($person->employee_number ?? '')),
            trim((string) ($person->phone_number ?? '')),
        ], fn ($v) => $v !== '')));

        $emails = array_values(array_unique(array_filter([
            trim((string) ($person->email ?? '')),
            !empty($person->phone_number) ? ($person->phone_number . '@staff.local') : null,
            !empty($person->phone_number) ? ($person->phone_number . '@watchman.local') : null,
            !empty($person->phone_number) ? ($person->phone_number . '@teachers.local') : null,
        ], fn ($v) => $v !== '' && $v !== null)));

        $fingerprintIds = array_values(array_unique(array_filter([
            isset($person->fingerprint_id) ? (string) $person->fingerprint_id : null,
            isset($person->id) ? (string) $person->id : null,
        ], fn ($v) => $v !== '' && $v !== null)));

        return User::query()
            ->whereIn('user_type', $userTypes)
            ->where(function ($query) use ($names, $emails, $fingerprintIds) {
                if ($names !== []) {
                    $query->orWhereIn('name', $names);
                }
                if ($emails !== []) {
                    $query->orWhereIn('email', $emails);
                }
                if ($fingerprintIds !== []) {
                    $query->orWhereIn('fingerprint_id', $fingerprintIds);
                }
            })
            ->first();
    }

    private function makeReadablePassword(): string
    {
        $letters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz';
        $digits = '23456789';
        $password = '';
        for ($i = 0; $i < 6; $i++) {
            $password .= $letters[random_int(0, strlen($letters) - 1)];
        }
        $password .= $digits[random_int(0, strlen($digits) - 1)];
        $password .= $digits[random_int(0, strlen($digits) - 1)];

        return $password;
    }

    /**
     * Delete a teacher (and linked login user / role assignments).
     */
    public function delete_teacher($id)
    {
        if (!$this->checkPermission('teacher_delete')) {
            return response()->json([
                'error' => 'Unauthorized. You do not have permission to delete teachers (teacher_delete).',
            ], 403);
        }

        try {
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json(['error' => 'School ID is required. Please ensure you are logged in.'], 422);
            }

            $teacher = Teacher::where('id', $id)->where('schoolID', $schoolID)->first();
            if (!$teacher) {
                return response()->json(['error' => 'Teacher not found.'], 404);
            }

            // Prevent deleting yourself
            $sessionTeacherId = Session::get('teacherID');
            if ($sessionTeacherId && (int) $sessionTeacherId === (int) $teacher->id) {
                return response()->json(['error' => 'You cannot delete your own teacher account.'], 422);
            }

            $teacherName = trim($teacher->first_name . ' ' . $teacher->last_name);
            $email = $teacher->email;

            DB::transaction(function () use ($teacher, $email) {
                // Remove role assignments
                DB::table('role_user')->where('teacher_id', $teacher->id)->delete();

                // Remove login user(s) linked by email / employee number / fingerprint
                $loginUser = $this->resolvePersonLoginUser($teacher, ['Teacher']);
                if ($loginUser) {
                    $loginUser->delete();
                } elseif ($email) {
                    User::where('email', $email)->where('user_type', 'Teacher')->delete();
                }
                if (!empty($teacher->employee_number)) {
                    User::where('user_type', 'Teacher')->where('name', $teacher->employee_number)->delete();
                }

                // Delete profile image
                if ($teacher->image) {
                    $scriptDir = isset($_SERVER['SCRIPT_FILENAME']) ? dirname($_SERVER['SCRIPT_FILENAME']) : public_path();
                    $candidates = [
                        $scriptDir . '/userImages/' . $teacher->image,
                        public_path('userImages/' . $teacher->image),
                    ];
                    foreach ($candidates as $imagePath) {
                        if (is_file($imagePath)) {
                            @unlink($imagePath);
                            break;
                        }
                    }
                }

                $teacher->delete();
            });

            return response()->json([
                'success' => 'Teacher "' . $teacherName . '" deleted successfully!',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('delete_teacher DB error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Cannot delete this teacher because related records still reference them. Reassign classes/subjects first, or contact support.',
            ], 500);
        } catch (\Exception $e) {
            Log::error('delete_teacher error: ' . $e->getMessage());
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new role with permissions
     */
    public function create_role(Request $request)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to create roles.'], 403);
        }

        try {
            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            $validator = Validator::make($request->all(), [
                'role_name' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'permissions' => 'required|array|min:1',
                'permissions.*' => 'required|string|max:255',
            ], [
                'permissions.required' => 'Please select at least one permission for this role.',
                'permissions.min' => 'Please select at least one permission for this role.',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Create role
            $role = Role::create([
                'name' => $request->role_name,
                'role_name' => $request->role_name, // Backward compatibility
                'guard_name' => 'web',
                'schoolID' => $schoolID,
            ]);

            // Create permissions for this role
            $permissionNames = [];
            if ($request->has('permissions') && is_array($request->permissions) && count($request->permissions) > 0) {
                foreach ($request->permissions as $permissionName) {
                    $permissionName = trim($permissionName);
                    if (!empty($permissionName)) {
                        // Check if permission already exists for this role
                        $existing = \App\Models\Permission::where('role_id', $role->id)
                            ->where('name', $permissionName)
                            ->first();

                        if (!$existing) {
                            $category = $this->getPermissionCategory($permissionName);
                            \App\Models\Permission::create([
                                'name' => $permissionName,
                                'guard_name' => 'web',
                                'role_id' => $role->id,
                                'permission_category' => $category,
                            ]);
                        }
                        $permissionNames[] = $permissionName;
                    }
                }
            }

            return response()->json([
                'success' => 'Role "' . $role->name . '" created successfully with ' . count($permissionNames) . ' permission(s)!',
                'role' => $role->load('permissions'),
                'permissions' => $permissionNames
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update role name
     */
    public function update_role(Request $request)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to update roles.'], 403);
        }

        try {
            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            $validator = Validator::make($request->all(), [
                'role_id' => 'required|exists:roles,id',
                'role_name' => [
                    'required',
                    'string',
                    'max:255',
                ],
            ], [
                'role_name.required' => 'Role name is required.',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Check if role exists and belongs to this school
            $role = Role::where('id', $request->role_id)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$role) {
                return response()->json([
                    'error' => 'Role not found or does not belong to this school.'
                ], 404);
            }

            // Update role name
            $oldName = $role->role_name ?? $role->name;
            $role->update([
                'name' => $request->role_name,
                'role_name' => $request->role_name, // Backward compatibility
            ]);

            return response()->json([
                'success' => 'Role name updated from "' . $oldName . '" to "' . $request->role_name . '" successfully!',
                'role' => $role->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new permission (single or bulk)
     */
    public function create_permission(Request $request)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to create permissions.'], 403);
        }

        try {
            // Check if permissions table exists
            if (!\Illuminate\Support\Facades\Schema::hasTable('permissions')) {
                return response()->json(['error' => 'Permissions table does not exist. Please run migrations first.'], 500);
            }

            // Handle bulk creation
            if ($request->has('permissions') && is_array($request->permissions)) {
                $validator = Validator::make($request->all(), [
                    'permissions' => 'required|array|min:1',
                    'permissions.*' => 'required|string|max:255',
                ]);

                if ($validator->fails()) {
                    $errors = [];
                    foreach ($validator->errors()->toArray() as $field => $messages) {
                        $errors[$field] = $messages[0];
                    }
                    return response()->json(['errors' => $errors], 422);
                }

                $created = [];
                $skipped = [];

                foreach ($request->permissions as $permissionName) {
                    $permissionName = trim($permissionName);
                    if (empty($permissionName)) {
                        continue;
                    }

                    // Check if permission already exists (try both Spatie and direct DB)
                    $exists = false;
                    if (class_exists(\Spatie\Permission\Models\Permission::class)) {
                        $exists = \Spatie\Permission\Models\Permission::where('name', $permissionName)
                            ->where('guard_name', 'web')
                            ->first();
                    } else {
                        $exists = DB::table('permissions')
                            ->where('name', $permissionName)
                            ->where('guard_name', 'web')
                            ->first();
                    }

                    if ($exists) {
                        $skipped[] = $permissionName;
                        continue;
                    }

                    // Create permission (try Spatie first, fallback to direct DB)
                    $category = $this->getPermissionCategory($permissionName);
                    if (class_exists(\Spatie\Permission\Models\Permission::class)) {
                        $permission = \Spatie\Permission\Models\Permission::create([
                            'name' => $permissionName,
                            'guard_name' => 'web',
                        ]);
                    } else {
                        $permissionId = DB::table('permissions')->insertGetId([
                            'name' => $permissionName,
                            'guard_name' => 'web',
                            'permission_category' => $category,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $permission = (object) [
                            'id' => $permissionId,
                            'name' => $permissionName,
                            'guard_name' => 'web',
                        ];
                    }
                    $created[] = $permission;
                }

                $message = count($created) . ' permission(s) created successfully!';
                if (count($skipped) > 0) {
                    $message .= ' ' . count($skipped) . ' permission(s) already exist and were skipped.';
                }

                return response()->json([
                    'success' => $message,
                    'permissions' => $created,
                    'skipped' => $skipped
                ]);
            }

            // Handle single permission creation
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
            ], [
                'name.required' => 'Permission name is required.',
            ]);

            // Check uniqueness manually (works with both Spatie and direct DB)
            $exists = false;
            if (class_exists(\Spatie\Permission\Models\Permission::class)) {
                $exists = \Spatie\Permission\Models\Permission::where('name', $request->name)
                    ->where('guard_name', 'web')
                    ->exists();
            } else {
                $exists = DB::table('permissions')
                    ->where('name', $request->name)
                    ->where('guard_name', 'web')
                    ->exists();
            }

            if ($exists) {
                return response()->json([
                    'errors' => ['name' => 'This permission already exists.']
                ], 422);
            }

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Create permission (try Spatie first, fallback to direct DB)
            $category = $this->getPermissionCategory($request->name);
            if (class_exists(\Spatie\Permission\Models\Permission::class)) {
                $permission = \Spatie\Permission\Models\Permission::create([
                    'name' => $request->name,
                    'guard_name' => 'web',
                ]);
            } else {
                $permissionId = DB::table('permissions')->insertGetId([
                    'name' => $request->name,
                    'guard_name' => 'web',
                    'permission_category' => $category,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $permission = (object) [
                    'id' => $permissionId,
                    'name' => $request->name,
                    'guard_name' => 'web',
                ];
            }

            return response()->json([
                'success' => 'Permission "' . $permission->name . '" created successfully!',
                'permission' => $permission
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update role permissions
     */
    public function update_role_permissions(Request $request)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to manage permissions.'], 403);
        }

        try {
            $validator = Validator::make($request->all(), [
                'role_id' => 'required|exists:roles,id',
                'permissions' => 'nullable|array',
                'permissions.*' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            // Check if role exists and belongs to this school
            $role = Role::where('id', $request->role_id)
                ->where('schoolID', $schoolID)
                ->first();
            if (!$role) {
                return response()->json(['error' => 'Role not found or does not belong to this school'], 404);
            }

            // Delete existing permissions for this role
            \App\Models\Permission::where('role_id', $role->id)->delete();

            // Create new permissions
            $permissionNames = [];
            if ($request->has('permissions') && is_array($request->permissions) && count($request->permissions) > 0) {
                foreach ($request->permissions as $permissionName) {
                    $permissionName = trim($permissionName);
                    if (!empty($permissionName)) {
                        $category = $this->getPermissionCategory($permissionName);
                        \App\Models\Permission::create([
                            'name' => $permissionName,
                            'guard_name' => 'web',
                            'role_id' => $role->id,
                            'permission_category' => $category,
                        ]);
                        $permissionNames[] = $permissionName;
                    }
                }
            }

            return response()->json([
                'success' => 'Role permissions updated successfully!',
                'role' => $role->load('permissions'),
                'permissions' => $permissionNames
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all available permissions (system-wide, not tied to roles)
     */
    public function get_permissions()
    {
        try {
            // New permission structure: Each category has 4 actions: create, update, delete, read_only
            $categories = [
                'examination', 'classes', 'subject', 'result',
                'student_attendance', 'teacher_attendance', 'attendance',
                'student', 'parent', 'timetable', 'fees', 'accommodation',
                'library', 'calendar', 'fingerprint', 'task', 'sms',
            ];
            $actions = ['create', 'update', 'delete', 'read_only'];

            $availablePermissions = [];
            foreach($categories as $category) {
                foreach($actions as $action) {
                    $availablePermissions[] = $category . '_' . $action;
                }
            }

            // Convert to objects for consistency
            $permissions = collect($availablePermissions)->map(function($name) {
                return (object) [
                    'name' => $name,
                    'guard_name' => 'web',
                ];
            });

            return response()->json([
                'success' => true,
                'permissions' => $permissions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get role with permissions
     */
    public function get_role_with_permissions($id)
    {
        try {
            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            $role = Role::with('permissions')
                ->where('id', $id)
                ->where('schoolID', $schoolID)
                ->first();
            if (!$role) {
                return response()->json(['error' => 'Role not found or does not belong to this school'], 404);
            }

            return response()->json([
                'success' => true,
                'role' => $role
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove role from teacher
     */
    public function remove_teacher_role($id)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to remove teacher roles.'], 403);
        }

        try {
            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            // Get role assignment
            $roleAssignment = DB::table('role_user')
                ->where('id', $id)
                ->first();

            if (!$roleAssignment) {
                return response()->json([
                    'error' => 'Role assignment not found.'
                ], 404);
            }

            // Verify role belongs to this school
            $role = Role::where('id', $roleAssignment->role_id)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$role) {
                return response()->json([
                    'error' => 'Role not found or does not belong to this school.'
                ], 404);
            }

            // Get teacher info for response
            $teacher = Teacher::find($roleAssignment->teacher_id);
            $teacherName = $teacher
                ? $teacher->first_name . ' ' . $teacher->last_name
                : 'Teacher';
            $roleName = $role->role_name ?? $role->name;

            // Delete the role assignment
            DB::table('role_user')
                ->where('id', $id)
                ->delete();

            return response()->json([
                'success' => 'Role "' . $roleName . '" has been removed from ' . $teacherName . ' successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a role
     */
    public function delete_role($id)
    {
        if (!$this->checkPermission('teacher_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to delete roles.'], 403);
        }

        try {
            // Get schoolID from session
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'error' => 'School ID is required. Please ensure you are logged in.'
                ], 422);
            }

            // Check if role exists and belongs to this school
            $role = Role::where('id', $id)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$role) {
                return response()->json([
                    'error' => 'Role not found or does not belong to this school.'
                ], 404);
            }

            // Check if role is assigned to any teacher
            $assignedCount = DB::table('role_user')
                ->where('role_id', $role->id)
                ->count();

            if ($assignedCount > 0) {
                return response()->json([
                    'error' => 'Cannot delete role. This role is currently assigned to ' . $assignedCount . ' teacher(s). Please remove the role assignment(s) first.'
                ], 422);
            }

            // Delete all permissions associated with this role
            \App\Models\Permission::where('role_id', $role->id)->delete();

            // Delete the role
            $roleName = $role->role_name ?? $role->name;
            $role->delete();

            return response()->json([
                'success' => 'Role "' . $roleName . '" deleted successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Register teacher to biometric device via API
     */
    private function registerTeacherToBiometricDevice($fingerprintId, $teacherName)
    {
        try {
            $apiUrl = 'http://192.168.100.100:8000/api/v1/users/register';

            // Prepare request data
            $data = [
                'id' => (string)$fingerprintId,
                'name' => strtoupper($teacherName)
            ];

            Log::info("Biometric API: Sending request to {$apiUrl}", $data);

            // Initialize cURL
            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Accept: application/json'
                ],
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError) {
                Log::error("Biometric API: cURL Error - {$curlError}");
                return [
                    'success' => false,
                    'message' => 'Connection error: ' . $curlError
                ];
            }

            // Accept both 200 (OK) and 201 (Created) as success codes
            if ($httpCode !== 200 && $httpCode !== 201) {
                Log::error("Biometric API: HTTP Error - Status Code: {$httpCode}, Response: {$response}");
                return [
                    'success' => false,
                    'message' => "API returned status code: {$httpCode}",
                    'http_code' => $httpCode
                ];
            }

            $responseData = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error("Biometric API: JSON Decode Error - " . json_last_error_msg());
                return [
                    'success' => false,
                    'message' => 'Invalid JSON response from API'
                ];
            }

            // If status code is 200 or 201, consider it success (even if response doesn't have success field)
            // This handles APIs that return 201 Created as success
            if ($httpCode === 200 || $httpCode === 201) {
                Log::info("Biometric API: Success response (Status: {$httpCode})", $responseData);
                return [
                    'success' => true,
                    'data' => $responseData['data'] ?? $responseData ?? [],
                    'message' => $responseData['message'] ?? 'Teacher registered successfully to fingerprint device',
                    'http_code' => $httpCode
                ];
            }

            // Fallback: check if response has success field
            if (isset($responseData['success']) && $responseData['success']) {
                Log::info("Biometric API: Success response", $responseData);
                return [
                    'success' => true,
                    'data' => $responseData['data'] ?? [],
                    'message' => $responseData['message'] ?? 'Teacher registered successfully'
                ];
            } else {
                Log::error("Biometric API: API returned error", $responseData);
                return [
                    'success' => false,
                    'message' => $responseData['message'] ?? 'Unknown error from API',
                    'response' => $responseData
                ];
            }

        } catch (\Exception $e) {
            Log::error('Biometric API Registration Exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send existing teacher to fingerprint device
     * Generates unique fingerprint ID and registers teacher to biometric device
     */
    public function sendTeacherToFingerprint(Request $request)
    {
        try {
            $request->validate([
                'teacher_id' => 'required|exists:teachers,id',
                'device_id' => 'required|integer',
            ]);

            $device = $this->resolveSchoolFingerprintDevice($request);

            $teacher = Teacher::findOrFail($request->teacher_id);

            if ($teacher->fingerprint_id) {
                $fingerprintId = (string) $teacher->fingerprint_id;
                $teacherName = strtoupper($teacher->first_name);
                $apiResult = $this->registerTeacherToBiometricDeviceDirect($fingerprintId, $teacherName, $device);

                if ($apiResult['success']) {
                    $enrollId = $apiResult['data']['enroll_id'] ?? $fingerprintId;
                    return response()->json([
                        'success' => true,
                        'message' => 'Teacher successfully sent to fingerprint device',
                        'fingerprint_id' => $fingerprintId,
                        'enroll_id' => $enrollId,
                        'device_registered_at' => $apiResult['data']['device_registered_at'] ?? null,
                        'device_label' => $device->label,
                        'device_ip' => $device->ip,
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to register on device: ' . ($apiResult['message'] ?? 'Unknown error'),
                    'fingerprint_id' => $fingerprintId,
                    'device_label' => $device->label,
                ], 200);
            }

            DB::beginTransaction();

            // Generate unique 4-digit fingerprint ID (must be unique in users table first)
            $fingerprintId = null;
            $oldTeacherId = $teacher->id;

            // Generate 4-digit ID (1000-9999) - ensure it's unique in users table
            do {
                $fingerprintId = (string)rand(1000, 9999);
            } while (
                User::where('fingerprint_id', $fingerprintId)->exists() ||
                Teacher::where('fingerprint_id', $fingerprintId)->exists() ||
                Teacher::where('id', (int)$fingerprintId)->exists()
            );

            // Update teacher with fingerprint_id and id = fingerprintID
            // First update fingerprint_id, then update id using DB::statement to handle primary key update
            $teacher->update([
                'fingerprint_id' => $fingerprintId
            ]);

            // Update id field to match fingerprintID (same as registration)
            // Temporarily disable foreign key checks to update primary key
            if ($oldTeacherId != (int)$fingerprintId) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                DB::statement("UPDATE teachers SET id = ? WHERE id = ?", [(int)$fingerprintId, $oldTeacherId]);
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');

                // Refresh teacher model to get new id
                $teacher = Teacher::find((int)$fingerprintId);

                if (!$teacher) {
                    throw new \Exception('Failed to update teacher ID. Please try again.');
                }
            }

            // Send teacher to biometric device directly (not via API)
            $teacherName = strtoupper($teacher->first_name); // Use first_name only as per requirement
            $apiResult = $this->registerTeacherToBiometricDeviceDirect($fingerprintId, $teacherName, $device);

            if ($apiResult['success']) {
                $enrollId = $apiResult['data']['enroll_id'] ?? $fingerprintId;
                $deviceRegisteredAt = $apiResult['data']['device_registered_at'] ?? null;

                Log::info("Biometric API: Teacher sent successfully - Fingerprint ID: {$fingerprintId}, Enroll ID: {$enrollId}");

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Teacher successfully sent to fingerprint device',
                    'fingerprint_id' => $fingerprintId,
                    'enroll_id' => $enrollId,
                    'device_registered_at' => $deviceRegisteredAt,
                    'device_label' => $device->label,
                    'device_ip' => $device->ip,
                ]);
            } else {
                // Even if API fails, fingerprint_id is saved
                Log::error("ZKTeco Direct: Teacher registration failed - Fingerprint ID: {$fingerprintId}, Error: " . ($apiResult['message'] ?? 'Unknown error'));

                DB::commit();

                return response()->json([
                    'success' => false,
                    'message' => 'Fingerprint ID generated but failed to register to device: ' . ($apiResult['message'] ?? 'Unknown error'),
                    'fingerprint_id' => $fingerprintId
                ], 200); // Return 200 because fingerprint_id was saved
            }

        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Send Teacher to Fingerprint Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    private function resolveSchoolFingerprintDevice(Request $request): FingerprintDevice
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            throw new \InvalidArgumentException('School session not found.');
        }

        $device = FingerprintDevice::where('schoolID', $schoolID)
            ->where('status', 'active')
            ->where('id', (int) $request->input('device_id'))
            ->first();

        if (!$device) {
            throw new \InvalidArgumentException('Selected fingerprint device not found or is inactive.');
        }

        return $device;
    }

    /**
     * Register teacher to biometric device directly (not via API)
     */
    private function registerTeacherToBiometricDeviceDirect($fingerprintId, $teacherName, ?FingerprintDevice $device = null)
    {
        try {
            if (!$device) {
                $device = FingerprintDevice::where('schoolID', Session::get('schoolID'))
                    ->where('status', 'active')
                    ->orderBy('id')
                    ->first();
                if (!$device) {
                    return [
                        'success' => false,
                        'message' => 'No active fingerprint device found. Add a device in Fingerprint Device Settings.',
                    ];
                }
            }

            $ip = $device->ip;
            $port = (int) $device->port;
            $password = $device->comm_key ?? '0';

            Log::info("ZKTeco Direct: Attempting to register teacher to device", [
                'fingerprint_id' => $fingerprintId,
                'teacher_name'   => $teacherName,
                'device_id'      => $device->id,
                'device_label'   => $device->label,
                'device_ip'      => $ip,
                'device_port'    => $port,
            ]);

            $zkteco = new ZKTecoService($ip, $port, $password, 15, true);

            // UID and UserID will both use fingerprintId (must be 1-65535)
            $uid = (int) $fingerprintId;
            $name = strtoupper($teacherName);

            $result = $zkteco->registerUser($uid, $name, 0, '', '', (string) $uid);

            // If no exception thrown, treat as success
            Log::info("ZKTeco Direct: Registration result", [
                'fingerprint_id' => $fingerprintId,
                'result'         => $result,
            ]);

            return [
                'success' => true,
                'message' => 'User registered to device directly',
                'data'    => [
                    'enroll_id'           => $uid,
                    'device_registered_at'=> now()->format('Y-m-d H:i:s'),
                    'device_ip'           => $ip,
                    'device_port'         => $port,
                    'device_id'           => $device->id,
                    'device_label'        => $device->label,
                ],
            ];
        } catch (\Throwable $e) {
            Log::error("ZKTeco Direct: Exception during registration - " . $e->getMessage(), [
                'fingerprint_id' => $fingerprintId,
                'trace'          => $e->getTraceAsString()
            ]);
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    public function updateTeacherImage(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'teacher_id' => 'required|exists:teachers,id',
                'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 422);
            }

            $teacher = Teacher::find($request->teacher_id);
            
            // Handle Image Upload
            if ($request->hasFile('image')) {
                // Determine upload path - Prioritize the directory where index.php is located
                $scriptDir = isset($_SERVER['SCRIPT_FILENAME']) ? dirname($_SERVER['SCRIPT_FILENAME']) : public_path();
                $uploadPath = $scriptDir . '/userImages';
                
                // If scriptDir doesn't exist or isn't writable, fallback to other common paths
                if (!is_dir($uploadPath) && !@mkdir($uploadPath, 0777, true)) {
                    $docRootPath = isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] . '/userImages' : null;
                    if ($docRootPath && (is_dir($docRootPath) || @mkdir($docRootPath, 0777, true))) {
                        $uploadPath = $docRootPath;
                    } else {
                        $uploadPath = public_path('userImages');
                    }
                }

                if (!file_exists($uploadPath)) {
                    @mkdir($uploadPath, 0755, true);
                }

                if (!file_exists($uploadPath)) {
                    @mkdir($uploadPath, 0755, true);
                }

                $imageName = time().'_'.$request->file('image')->getClientOriginalName();
                $request->file('image')->move($uploadPath, $imageName);
                
                $teacher->image = $imageName;
                $teacher->save();
                
                return response()->json([
                    'success' => 'Profile image updated successfully!',
                    'image_url' => asset('userImages/' . $imageName)
                ]);
            }

            return response()->json(['error' => 'No image uploaded.'], 400);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function downloadTeacherProfilePdf($id)
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $schoolID = Session::get('schoolID');
        $teacher = Teacher::where('id', $id)->where('schoolID', $schoolID)->first();
        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher not found.');
        }

        $school = School::find($schoolID);

        // Always pass a non-empty teachers collection (avoid empty shared $teachers wiping the row)
        $pdf = Pdf::loadView('Admin.pdf.teacher_tange_pdf', [
            'teachers' => collect([$teacher]),
            'school' => $school,
            'title' => 'TANGE - TEACHERS PARTICULAR',
        ]);
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'chroot' => base_path(),
        ]);
        $pdf->setPaper('A4', 'portrait');

        $safeName = preg_replace(
            '/[^A-Za-z0-9_\-]/',
            '_',
            trim(($teacher->first_name ?? '') . '_' . ($teacher->last_name ?? ''))
        );
        if ($safeName === '') {
            $safeName = 'Teacher';
        }
        return $pdf->download('TANGE_' . $safeName . '_' . date('YmdHis') . '.pdf');
    }

    /**
     * Download TANGE PDF for all teachers in the school.
     */
    public function downloadAllTeachersTangePdf()
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return redirect()->back()->with('error', 'School not found.');
        }

        // Admin, or staff/teacher with teacher management permission only - not every teacher
        $userType = Session::get('user_type');
        if (
            $userType !== 'Admin'
            && !$this->checkPermission('teacher_read_only')
            && !$this->checkPermission('teacher_update')
        ) {
            return redirect()->back()->with('error', 'Unauthorized.');
        }

        $teachers = Teacher::where('schoolID', $schoolID)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        if ($teachers->isEmpty()) {
            return redirect()->back()->with('error', 'No teachers found.');
        }

        $school = School::find($schoolID);
        $pdf = Pdf::loadView('Admin.pdf.teacher_tange_pdf', [
            'teachers' => $teachers->values(),
            'school' => $school,
            'title' => 'TANGE - TEACHERS PARTICULAR | ALL TEACHERS',
        ]);
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'chroot' => base_path(),
        ]);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download(
            'TANGE_All_Teachers_' . $teachers->count() . 'p_' . date('YmdHis') . '.pdf'
        );
    }
}
