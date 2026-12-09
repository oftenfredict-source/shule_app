<?php

namespace App\Http\Controllers;

use App\Models\OtherStaff;
use App\Models\StaffProfession;
use App\Models\StaffPermission;
use App\Models\School;
use App\Models\User;
use App\Models\Watchman;
use App\Models\FingerprintDevice;
use App\Services\ZKTecoService;
use App\Services\SmsService;
use App\Services\WatchmanStaffService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class ManageOtherStaffController extends Controller
{
    /**
     * Check if current user has permission (handles both Admin and Teacher/Staff)
     */
    private function checkPermission($permissionName)
    {
        // Admins have all permissions
        $userType = Session::get('user_type');
        if ($userType === 'Admin') {
            return true;
        }

        // For Teacher/Staff, check their roles/permissions
        if ($userType === 'Teacher') {
            $teacherID = Session::get('teacherID');
            if (!$teacherID) return false;

            $roleIds = DB::table('role_user')
                ->where('teacher_id', $teacherID)
                ->pluck('role_id');

            if ($roleIds->isEmpty()) return false;

            return DB::table('role_permission')
                ->whereIn('role_id', $roleIds)
                ->where('permission_name', $permissionName)
                ->exists();
        }

        if ($userType === 'Staff') {
            $staffID = Session::get('staffID');
            if (!$staffID) return false;

            $staff = OtherStaff::find($staffID);
            if (!$staff || !$staff->profession_id) return false;

            return StaffPermission::where('profession_id', $staff->profession_id)
                ->where('name', $permissionName)
                ->exists();
        }

        return false;
    }
    /**
     * Manage Other Staff - Main View
     */
    public function manageOtherStaff()
    {
        $user = Session::get('user_type');

        if (!$user) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        if (!$this->checkPermission('staff_read_only')) {
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access Staff Management.');
        }

        $schoolID = Session::get('schoolID');
        app(WatchmanStaffService::class)->ensureWatchmanProfession($schoolID);
        $otherStaff = OtherStaff::where('schoolID', $schoolID)->get();
        $school = School::find($schoolID);
        $professions = StaffProfession::where('schoolID', $schoolID)->orderBy('name')->get();

        return view('Admin.manage_other_staff', compact('otherStaff', 'school', 'professions'));
    }

    /**
     * Save Staff Profession
     */
    public function save_staff_profession(Request $request)
    {
        if (!$this->checkPermission('staff_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to manage staff professions.'], 403);
        }
        DB::beginTransaction();
        try {
            Log::info('save_staff_profession called', [
                'request_data' => $request->all(),
                'schoolID' => Session::get('schoolID')
            ]);

            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                Log::error('School ID is missing');
                return response()->json(['error' => 'School ID is required'], 422);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
            ], [
                'name.required' => 'Profession name is required.',
            ]);

            if ($validator->fails()) {
                Log::warning('Validation failed', ['errors' => $validator->errors()]);
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Check if profession with same name already exists for this school
            $existing = StaffProfession::where('schoolID', $schoolID)
                ->where('name', $request->name)
                ->lockForUpdate() // Lock to prevent race conditions
                ->first();

            if ($existing) {
                DB::rollBack();
                Log::warning('Profession already exists', ['name' => $request->name]);
                return response()->json(['errors' => ['name' => 'This profession already exists for your school']], 422);
            }

            Log::info('Creating profession', [
                'name' => $request->name,
                'description' => $request->description,
                'schoolID' => $schoolID
            ]);

            $profession = StaffProfession::create([
                'name' => $request->name,
                'description' => $request->description ?? null,
                'schoolID' => $schoolID,
            ]);

            // Watchman position gets default gate / visitors permissions automatically
            if (strcasecmp(trim((string) $profession->name), WatchmanStaffService::PROFESSION_NAME) === 0) {
                app(WatchmanStaffService::class)->ensureDefaultPermissions($profession);
                $profession->load('permissions');
            }

            DB::commit();
            Log::info('Profession created successfully', ['profession_id' => $profession->id]);

            return response()->json([
                'success' => 'Profession "' . $profession->name . '" created successfully!',
                'profession' => $profession
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Exception in save_staff_profession', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Staff Profession
     */
    public function get_staff_profession($id)
    {
        try {
            $schoolID = Session::get('schoolID');
            $profession = StaffProfession::where('id', $id)
                ->where('schoolID', $schoolID)
                ->with('permissions')
                ->first();

            if (!$profession) {
                return response()->json(['error' => 'Profession not found'], 404);
            }

            return response()->json(['profession' => $profession]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update Staff Profession
     */
    public function update_staff_profession(Request $request)
    {
        if (!$this->checkPermission('staff_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to update staff professions.'], 403);
        }
        try {
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json(['error' => 'School ID is required'], 422);
            }

            $validator = Validator::make($request->all(), [
                'profession_id' => 'required|exists:staff_professions,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            $profession = StaffProfession::where('id', $request->profession_id)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$profession) {
                return response()->json(['error' => 'Profession not found'], 404);
            }

            // Check if another profession with same name exists
            $existing = StaffProfession::where('schoolID', $schoolID)
                ->where('name', $request->name)
                ->where('id', '!=', $request->profession_id)
                ->first();

            if ($existing) {
                return response()->json(['errors' => ['name' => 'This profession name already exists']], 422);
            }

            $profession->update([
                'name' => $request->name,
                'description' => $request->description ?? null,
            ]);

            return response()->json([
                'success' => 'Profession updated successfully!',
                'profession' => $profession->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete Staff Profession
     */
    public function delete_staff_profession($id)
    {
        if (!$this->checkPermission('staff_delete')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to delete staff professions.'], 403);
        }
        try {
            $schoolID = Session::get('schoolID');
            $profession = StaffProfession::where('id', $id)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$profession) {
                return response()->json(['error' => 'Profession not found'], 404);
            }

            // Check if profession is assigned to any staff
            $staffCount = OtherStaff::where('profession_id', $id)->count();
            if ($staffCount > 0) {
                return response()->json([
                    'error' => 'Cannot delete profession. It is currently assigned to ' . $staffCount . ' staff member(s).'
                ], 422);
            }

            $professionName = $profession->name;
            $profession->delete();

            return response()->json([
                'success' => 'Profession "' . $professionName . '" deleted successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Save Staff Permissions/Duties
     */
    public function save_staff_permissions(Request $request)
    {
        if (!$this->checkPermission('staff_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to manage staff permissions.'], 403);
        }
        try {
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json(['error' => 'School ID is required'], 422);
            }

            $validator = Validator::make($request->all(), [
                'profession_id' => 'required|exists:staff_professions,id',
                'permissions' => 'required|array|min:1',
                'permissions.*' => 'required|string|max:255',
            ], [
                'permissions.required' => 'Please select at least one permission/duty.',
                'permissions.min' => 'Please select at least one permission/duty.',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            // Verify profession belongs to school
            $profession = StaffProfession::where('id', $request->profession_id)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$profession) {
                return response()->json(['error' => 'Profession not found or does not belong to this school'], 404);
            }

            // Delete existing permissions for this profession
            StaffPermission::where('profession_id', $request->profession_id)->delete();

            // Create new permissions
            $permissionNames = [];
            foreach ($request->permissions as $permissionName) {
                $permissionName = trim($permissionName);
                if (!empty($permissionName)) {
                    $category = $this->getPermissionCategory($permissionName);
                    StaffPermission::create([
                        'profession_id' => $request->profession_id,
                        'name' => $permissionName,
                        'guard_name' => 'web',
                        'permission_category' => $category,
                    ]);
                    $permissionNames[] = $permissionName;
                }
            }

            return response()->json([
                'success' => 'Permissions assigned successfully!',
                'permissions' => $permissionNames
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get Staff Profession with Permissions
     */
    public function get_staff_profession_with_permissions($id)
    {
        try {
            $schoolID = Session::get('schoolID');
            $profession = StaffProfession::where('id', $id)
                ->where('schoolID', $schoolID)
                ->with('permissions')
                ->first();

            if (!$profession) {
                return response()->json(['error' => 'Profession not found'], 404);
            }

            return response()->json([
                'success' => true,
                'profession' => $profession
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Determine permission category based on permission name
     */
    private function getPermissionCategory($permissionName)
    {
        $permissionName = strtolower($permissionName);
        
        if (strpos($permissionName, '_') !== false) {
            $category = '';
            if (strpos($permissionName, '_read_only') !== false) {
                $category = str_replace('_read_only', '', $permissionName);
            } else {
                $parts = explode('_', $permissionName);
                if (count($parts) > 1) {
                    array_pop($parts); // Remove the last part (create, update, or delete)
                    $category = implode('_', $parts);
                }
            }
            
            $validCategories = [
                'examination', 'classes', 'subject', 'result', 'attendance',
                'student_attendance', 'teacher_attendance', 'student',
                'parent', 'timetable', 'teacher', 'fees', 'accommodation', 'library',
                'calendar', 'fingerprint', 'task', 'sms', 'revenue', 'expenses',
                'resources', 'staff', 'school', 'sponsor', 'student_id_card', 'hr',
                'teacher_duty', 'feedback', 'staff_feedback', 'performance',
                'accountant', 'goal', 'department', 'subject_analysis', 'printing_unit',
                'watchman', 'school_visitors', 'scheme_of_work', 'lesson_plans', 'academic_years', 'black_book', 'inventory',
                'transport',
            ];
            if (in_array($category, $validCategories, true)) {
                return $category;
            }
        }

        // Legacy format matching
        if (strpos($permissionName, 'student_attendance') !== false) return 'student_attendance';
        if (strpos($permissionName, 'teacher_attendance') !== false) return 'teacher_attendance';
        if (strpos($permissionName, 'examination') !== false || strpos($permissionName, 'exam') !== false) return 'examination';
        if (strpos($permissionName, 'subject') !== false) return 'subject';
        if (strpos($permissionName, 'attendance') !== false) return 'attendance';
        if (strpos($permissionName, 'teacher') !== false || strpos($permissionName, 'role') !== false) return 'teacher';
        if (strpos($permissionName, 'class') !== false) return 'classes';
        if (strpos($permissionName, 'result') !== false) return 'result';
        if (strpos($permissionName, 'timetable') !== false) return 'timetable';
        if (strpos($permissionName, 'student') !== false) return 'student';
        if (strpos($permissionName, 'parent') !== false) return 'parent';
        if (strpos($permissionName, 'fee') !== false) return 'fees';
        if (strpos($permissionName, 'revenue') !== false) return 'revenue';
        if (strpos($permissionName, 'expense') !== false) return 'expenses';
        if (strpos($permissionName, 'resource') !== false) return 'resources';
        if (strpos($permissionName, 'accommodation') !== false) return 'accommodation';
        if (strpos($permissionName, 'library') !== false) return 'library';
        if (strpos($permissionName, 'calendar') !== false || strpos($permissionName, 'holiday') !== false || strpos($permissionName, 'event') !== false) return 'calendar';
        if (strpos($permissionName, 'fingerprint') !== false) return 'fingerprint';
        if (strpos($permissionName, 'task') !== false) return 'task';
        if (strpos($permissionName, 'sms') !== false || strpos($permissionName, 'notification') !== false) return 'sms';
        if (strpos($permissionName, 'accountant') !== false || strpos($permissionName, 'finance') !== false) return 'accountant';
        if (strpos($permissionName, 'goal') !== false) return 'goal';
        if (strpos($permissionName, 'hr') !== false) return 'hr';
        if (strpos($permissionName, 'department') !== false) return 'department';
        if (strpos($permissionName, 'school') !== false) return 'school';
        if (strpos($permissionName, 'sponsor') !== false) return 'sponsor';
        if (strpos($permissionName, 'feedback') !== false) return 'feedback';
        if (strpos($permissionName, 'performance') !== false) return 'performance';
        if (strpos($permissionName, 'printing') !== false) return 'printing_unit';
        if (strpos($permissionName, 'watchman') !== false) return 'watchman';
        if (strpos($permissionName, 'visitor') !== false) return 'school_visitors';
        if (strpos($permissionName, 'scheme') !== false) return 'scheme_of_work';
        if (strpos($permissionName, 'lesson') !== false) return 'lesson_plans';
        if (strpos($permissionName, 'id_card') !== false) return 'student_id_card';
        if (strpos($permissionName, 'duty') !== false) return 'teacher_duty';
        if (strpos($permissionName, 'academic') !== false) return 'academic_years';
        if (strpos($permissionName, 'black_book') !== false || strpos($permissionName, 'blackbook') !== false) return 'black_book';
        if (strpos($permissionName, 'inventory') !== false) return 'inventory';
        if (strpos($permissionName, 'transport') !== false) return 'transport';

        return null;
    }

    /**
     * Save Other Staff
     */
    public function save_other_staff(Request $request)
    {
        if (!$this->checkPermission('staff_create')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to register new staff.'], 403);
        }
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'first_name'      => 'required|string|max:255',
                'last_name'       => 'required|string|max:255',
                'gender'          => 'required|in:Male,Female',
                'national_id'     => 'nullable|string|max:255|unique:other_staff,national_id',
                'employee_number' => 'nullable|string|max:255|unique:other_staff,employee_number',
                'email'           => 'nullable|email|max:255|unique:other_staff,email',
                'phone_number'    => [
                    'required',
                    'unique:other_staff,phone_number',
                    'regex:/^255\d{9}$/'
                ],
                'profession_id'   => 'required|exists:staff_professions,id',
                'bank_account_number' => 'nullable|string|max:255',
                'image'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ], [
                'profession_id.required' => 'Please choose a staff position (e.g. Watchman, Accountant).',
                'phone_number.regex' => 'Phone number must have 12 digits: start with 255 followed by 9 digits (e.g., 255614863345)',
                'image.max'         => 'Image must not exceed 2MB.',
                'image.mimes'       => 'Only JPG and PNG formats are allowed.',
            ]);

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
                // Determine upload path - Prioritize public_html for cPanel
                $basePath = base_path();
                $parentDir = dirname($basePath);
                $publicHtmlPath = $parentDir . '/public_html/userImages';
                $docRootPath = $_SERVER['DOCUMENT_ROOT'] . '/userImages';
                $localPublicPath = public_path('userImages');

                if (file_exists($parentDir . '/public_html')) {
                    $uploadPath = $publicHtmlPath;
                } elseif (strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false) {
                    $uploadPath = $docRootPath;
                } else {
                    $uploadPath = $localPublicPath;
                }

                if (!file_exists($uploadPath)) {
                    @mkdir($uploadPath, 0755, true);
                }
                $imageName = time().'_'.$request->file('image')->getClientOriginalName();
                $request->file('image')->move($uploadPath, $imageName);
            }

            $schoolID = Session::get('schoolID') ?? $request->schoolID ?? null;

            // Generate unique 4-digit fingerprint ID
            $fingerprintId = null;
            do {
                $fingerprintId = (string)rand(1000, 9999);
            } while (
                User::where('fingerprint_id', $fingerprintId)->exists() ||
                OtherStaff::where('fingerprint_id', $fingerprintId)->exists() ||
                OtherStaff::where('id', (int)$fingerprintId)->exists()
            );

            $watchmanService = app(WatchmanStaffService::class);
            $professionName = null;
            if ($request->profession_id) {
                $professionName = StaffProfession::where('id', $request->profession_id)
                    ->where('schoolID', $schoolID)
                    ->value('name');
            }
            $positionLabel = $request->position ?: ($professionName ?: null);
            $employeeNumber = trim((string) ($request->employee_number ?? '')) ?: null;
            $email = trim((string) ($request->email ?? '')) ?: null;
            $nationalId = trim((string) ($request->national_id ?? ''));
            $nationalId = $nationalId !== '' ? $nationalId : null;
            // users.email is required/unique — generate placeholder when omitted
            $loginEmail = $email ?: ($request->phone_number . '@staff.local');
            $loginUsername = $employeeNumber ?: $request->phone_number;

            // Create staff with id = fingerprintID (same full profile for Watchman and all Other Staff)
            $staff = OtherStaff::create([
                'id'             => (int)$fingerprintId,
                'schoolID'       => $schoolID,
                'profession_id'  => $request->profession_id ?? null,
                'first_name'     => $request->first_name,
                'middle_name'   => $request->middle_name ?? null,
                'last_name'      => $request->last_name,
                'image'          => $imageName,
                'gender'         => $request->gender,
                'national_id'    => $nationalId,
                'employee_number' => $employeeNumber,
                'qualification' => $request->qualification ?? null,
                'specialization' => $request->specialization ?? null,
                'experience'     => $request->experience ?? null,
                'date_of_birth' => $request->date_of_birth ?? null,
                'date_hired'    => $request->date_hired ?? null,
                'address'       => $request->address ?? null,
                'email'         => $email,
                'phone_number'  => $request->phone_number,
                'bank_account_number' => $request->bank_account_number ?? null,
                'position'      => $positionLabel,
                'status'        => $request->status ?? 'Active',
                'fingerprint_id' => $fingerprintId,
            ]);

            $isWatchman = $watchmanService->isWatchmanProfession($request->profession_id);

            // Create user account (Watchman position gets Watchman system role)
            $user = User::create([
                'name'          => $loginUsername,
                'email'         => $loginEmail,
                'password'      => bcrypt($request->first_name),
                'user_type'     => $isWatchman ? 'Watchman' : 'Staff',
                'fingerprint_id' => $fingerprintId
            ]);

            if ($isWatchman) {
                $watchmanService->syncSystemRole($staff, $request->profession_id);
            }

            // Send SMS with credentials
            try {
                $school = School::find($schoolID);
                $smsService = new SmsService();
                $phoneNumber = $request->phone_number;
                $schoolName = $school->school_name ?? 'School';
                $username = $loginUsername;
                $password = $request->first_name;
                
                $prefix = ($school && $school->senderID) ? "" : "{$schoolName}. ";
                $roleLabel = $isWatchman ? 'Watchman' : 'Staff';
                $message = "{$prefix}Usajili umekamilika ({$roleLabel}). Username: {$username}. Password: {$password}. Login: https://shulexpert.com/login";
                $smsResult = $smsService->sendSms($phoneNumber, $message);
                
                if ($smsResult['success']) {
                    Log::info("SMS sent successfully to staff: {$phoneNumber}");
                } else {
                    Log::error("SMS sending failed: " . ($smsResult['message'] ?? 'Unknown error'));
                }
            } catch (\Exception $e) {
                Log::error('SMS sending error: ' . $e->getMessage());
            }

            DB::commit();

            return response()->json([
                'success' => 'Staff added successfully!',
                'fingerprint_id' => $fingerprintId
            ]);

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get Other Staff
     */
    public function get_other_staff($id)
    {
        try {
            $staff = OtherStaff::find($id);
            if (!$staff) {
                return response()->json(['error' => 'Staff not found'], 404);
            }
            return response()->json(['staff' => $staff]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update Other Staff
     */
    public function update_other_staff(Request $request)
    {
        if (!$this->checkPermission('staff_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to update staff profiles.'], 403);
        }
        try {
            $staffId = $request->input('staff_id');
            $staff = OtherStaff::find($staffId);

            if (!$staff) {
                return response()->json(['error' => 'Staff not found'], 404);
            }

            $validator = Validator::make($request->all(), [
                'staff_id'        => 'required|exists:other_staff,id',
                'first_name'      => 'required|string|max:255',
                'last_name'       => 'required|string|max:255',
                'gender'          => 'required|in:Male,Female',
                'national_id'     => 'nullable|string|max:255|unique:other_staff,national_id,' . $staffId,
                'employee_number' => 'nullable|string|max:255|unique:other_staff,employee_number,' . $staffId,
                'email'           => 'nullable|email|max:255|unique:other_staff,email,' . $staffId,
                'phone_number'    => [
                    'required',
                    'unique:other_staff,phone_number,' . $staffId,
                    'regex:/^255\d{9}$/'
                ],
                'profession_id'   => 'nullable|exists:staff_professions,id',
                'bank_account_number' => 'nullable|string|max:255',
                'image'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($validator->fails()) {
                $errors = [];
                foreach ($validator->errors()->toArray() as $field => $messages) {
                    $errors[$field] = $messages[0];
                }
                return response()->json(['errors' => $errors], 422);
            }

            $oldEmail = $staff->email;
            $oldEmployeeNumber = $staff->employee_number;
            $oldPhone = $staff->phone_number;
            $oldLoginEmail = $oldEmail ?: ($oldPhone ? ($oldPhone . '@staff.local') : null);

            // Handle Image Upload
            $imageName = $staff->image;
            if ($request->hasFile('image')) {
                // Determine upload path - Prioritize public_html for cPanel
                $basePath = base_path();
                $parentDir = dirname($basePath);
                $publicHtmlPath = $parentDir . '/public_html/userImages';
                $docRootPath = $_SERVER['DOCUMENT_ROOT'] . '/userImages';
                $localPublicPath = public_path('userImages');

                if (file_exists($parentDir . '/public_html')) {
                    $uploadPath = $publicHtmlPath;
                } elseif (strpos($_SERVER['DOCUMENT_ROOT'], 'public_html') !== false) {
                    $uploadPath = $docRootPath;
                } else {
                    $uploadPath = $localPublicPath;
                }

                if (!file_exists($uploadPath)) {
                    @mkdir($uploadPath, 0755, true);
                }
                if ($staff->image && file_exists($uploadPath . '/' . $staff->image)) {
                    unlink($uploadPath . '/' . $staff->image);
                }
                $imageName = time().'_'.$request->file('image')->getClientOriginalName();
                $request->file('image')->move($uploadPath, $imageName);
            }

            $professionName = null;
            if ($request->profession_id) {
                $professionName = StaffProfession::where('id', $request->profession_id)
                    ->where('schoolID', $staff->schoolID)
                    ->value('name');
            }
            $positionLabel = $request->position ?: ($professionName ?: $staff->position);
            $employeeNumber = trim((string) ($request->employee_number ?? '')) ?: null;
            $email = trim((string) ($request->email ?? '')) ?: null;
            $nationalId = trim((string) ($request->national_id ?? ''));
            $nationalId = $nationalId !== '' ? $nationalId : null;
            $loginEmail = $email ?: ($request->phone_number . '@staff.local');
            $loginUsername = $employeeNumber ?: $request->phone_number;

            // Update staff
            $staff->update([
                'profession_id'  => $request->profession_id ?? null,
                'first_name'      => $request->first_name,
                'middle_name'     => $request->middle_name ?? null,
                'last_name'       => $request->last_name,
                'image'           => $imageName,
                'gender'          => $request->gender,
                'national_id'     => $nationalId,
                'employee_number' => $employeeNumber,
                'qualification'   => $request->qualification ?? null,
                'specialization'  => $request->specialization ?? null,
                'experience'      => $request->experience ?? null,
                'date_of_birth'   => $request->date_of_birth ?? null,
                'date_hired'      => $request->date_hired ?? null,
                'address'         => $request->address ?? null,
                'email'           => $email,
                'phone_number'    => $request->phone_number,
                'bank_account_number' => $request->bank_account_number ?? null,
                'position'        => $positionLabel,
                'status'          => $request->status ?? 'Active',
            ]);

            // Update linked user account (match previous login email / username)
            $user = User::query()
                ->where(function ($q) use ($oldEmail, $oldLoginEmail, $oldEmployeeNumber, $oldPhone) {
                    if ($oldEmail) {
                        $q->orWhere('email', $oldEmail);
                    }
                    if ($oldLoginEmail) {
                        $q->orWhere('email', $oldLoginEmail);
                    }
                    if ($oldEmployeeNumber) {
                        $q->orWhere('name', $oldEmployeeNumber);
                    }
                    if ($oldPhone) {
                        $q->orWhere('name', $oldPhone);
                    }
                })
                ->first();
            if ($user) {
                $user->update([
                    'email' => $loginEmail,
                    'name' => $loginUsername,
                ]);
            }

            // Sync Watchman system role when position is Watchman (or when removed)
            app(WatchmanStaffService::class)->syncSystemRole($staff->fresh(), $request->profession_id);

            return response()->json(['success' => 'Staff updated successfully!']);

        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete Other Staff
     */
    public function delete_other_staff($id)
    {
        if (!$this->checkPermission('staff_delete')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to delete staff profiles.'], 403);
        }
        try {
            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json(['error' => 'School ID is required. Please ensure you are logged in.'], 422);
            }

            $staff = OtherStaff::where('id', $id)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$staff) {
                return response()->json(['error' => 'Staff not found'], 404);
            }

            $staffName = trim($staff->first_name . ' ' . $staff->last_name);

            DB::transaction(function () use ($staff, $schoolID) {
                // Delete linked login users (Staff + Watchman; email/name/fingerprint variants)
                $names = array_values(array_unique(array_filter([
                    trim((string) ($staff->employee_number ?? '')),
                    trim((string) ($staff->phone_number ?? '')),
                ])));
                $emails = array_values(array_unique(array_filter([
                    trim((string) ($staff->email ?? '')),
                    !empty($staff->phone_number) ? ($staff->phone_number . '@staff.local') : null,
                    !empty($staff->phone_number) ? ($staff->phone_number . '@watchman.local') : null,
                ])));
                $fingerprintIds = array_values(array_unique(array_filter([
                    $staff->fingerprint_id ? (string) $staff->fingerprint_id : null,
                    (string) $staff->id,
                ])));

                User::query()
                    ->whereIn('user_type', ['Staff', 'Watchman'])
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
                    ->delete();

                // Remove legacy/synced Watchman portal rows for this person
                if (!empty($staff->phone_number) || $emails !== []) {
                    Watchman::query()
                        ->where('schoolID', $schoolID)
                        ->where(function ($q) use ($staff, $emails) {
                            if (!empty($staff->phone_number)) {
                                $q->orWhere('phone_number', $staff->phone_number);
                            }
                            if ($emails !== []) {
                                $q->orWhereIn('email', $emails);
                            }
                        })
                        ->delete();
                }

                // Delete image if exists
                if ($staff->image) {
                    $candidates = [
                        public_path('userImages/' . $staff->image),
                        dirname(base_path()) . '/public_html/userImages/' . $staff->image,
                    ];
                    foreach ($candidates as $imagePath) {
                        if (is_file($imagePath)) {
                            @unlink($imagePath);
                            break;
                        }
                    }
                }

                $staff->delete();
            });

            return response()->json([
                'success' => 'Staff "' . $staffName . '" deleted successfully!'
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('delete_other_staff DB error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Cannot delete this staff member because related records still reference them.',
            ], 500);
        } catch (\Exception $e) {
            Log::error('delete_other_staff error: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Send Staff to Fingerprint Device
     */
    public function send_staff_to_fingerprint(Request $request)
    {
        if (!$this->checkPermission('staff_update')) {
            return response()->json(['error' => 'Unauthorized. You do not have permission to manage staff fingerprints.'], 403);
        }
        try {
            $request->validate([
                'staff_id' => 'required|exists:other_staff,id',
                'device_id' => 'required|integer',
            ]);

            $device = $this->resolveSchoolFingerprintDevice($request);

            $staff = OtherStaff::findOrFail($request->staff_id);

            if ($staff->fingerprint_id) {
                $fingerprintId = (string) $staff->fingerprint_id;
                $staffName = strtoupper($staff->first_name);
                $apiResult = $this->registerStaffToBiometricDevice($fingerprintId, $staffName, $device);

                if ($apiResult['success']) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Staff successfully sent to fingerprint device',
                        'fingerprint_id' => $fingerprintId,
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

            // Generate unique 4-digit fingerprint ID
            $fingerprintId = null;
            $oldStaffId = $staff->id;
            
            do {
                $fingerprintId = (string)rand(1000, 9999);
            } while (
                User::where('fingerprint_id', $fingerprintId)->exists() ||
                OtherStaff::where('fingerprint_id', $fingerprintId)->exists() ||
                OtherStaff::where('id', (int)$fingerprintId)->exists()
            );

            // Update staff with fingerprint_id first
            $staff->fingerprint_id = $fingerprintId;
            $staff->save();
            
            if ($oldStaffId != (int)$fingerprintId) {
                // WARNING: Changing Primary Key is risky. 
                // We must temporarily disable FK checks to avoid constraint violations during the update.
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                try {
                    DB::table('other_staff')
                        ->where('id', $oldStaffId)
                        ->update(['id' => (int)$fingerprintId]);
                        
                    // Also update any related tables manually if not CASCADE
                    // For example, if User links to OtherStaff via some other key, or if there are other relations
                } finally {
                    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
                }
                
                // Refresh staff instance with new ID
                $staff = OtherStaff::find((int)$fingerprintId);
            }

            // Send to biometric device
            $staffName = strtoupper($staff->first_name);
            $apiResult = $this->registerStaffToBiometricDevice($fingerprintId, $staffName, $device);

            if ($apiResult['success']) {
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Staff successfully sent to fingerprint device',
                    'fingerprint_id' => $fingerprintId,
                    'device_label' => $device->label,
                    'device_ip' => $device->ip,
                ]);
            } else {
                // We keep the ID change even if device registration fails? 
                // Usually better to commit the ID change so we don't handle it again, 
                // but the user might want a retry. 
                // Let's commit because the ID change is a database structural requirement for this system
                DB::commit();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Fingerprint ID generated (' . $fingerprintId . ') but failed to register to device: ' . ($apiResult['message'] ?? 'Unknown error'),
                    'fingerprint_id' => $fingerprintId
                ], 200);
            }

        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Register staff to biometric device directly (not via API)
     */
    private function registerStaffToBiometricDevice($fingerprintId, $staffName, ?FingerprintDevice $device = null)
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

            Log::info("ZKTeco Direct: Attempting to register staff to device", [
                'fingerprint_id' => $fingerprintId,
                'staff_name'     => $staffName,
                'device_id'      => $device->id,
                'device_label'   => $device->label,
                'device_ip'      => $ip,
                'device_port'    => $port,
            ]);

            $zkteco = new ZKTecoService($ip, $port, $password, 15, true);
            $uid = (int) $fingerprintId;
            $name = strtoupper($staffName);

            $result = $zkteco->registerUser($uid, $name, 0, '', '', (string) $uid);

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
}
