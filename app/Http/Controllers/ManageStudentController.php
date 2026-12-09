<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subclass;
use App\Models\ClassModel;
use App\Models\User;
use App\Models\ParentModel;
use App\Models\School;
use App\Models\AcademicYear;
use App\Models\StudentEnrollment;
use App\Services\SelectedAcademicYearService;
use App\Services\StudentEnrollmentService;
use App\Services\StudentMoveService;
use App\Support\SafeErrorMessage;
use App\Support\ParentPhone;
use App\Support\ParentUserAccount;
use App\Services\SmsService;
use App\Services\ZKTecoService;
use App\Libraries\ZKLib;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Crypt;
use Barryvdh\DomPDF\Facade\Pdf;

class ManageStudentController extends Controller
{
    /**
     * Check if user has a specific permission
     */
    private function hasPermission($permissionName)
    {
        $userType = Session::get('user_type');

        // Admin has ALL permissions by default
        if ($userType === 'Admin') {
            return true;
        }

        // For teachers, check their role permissions
        if ($userType === 'Teacher') {
            $teacherID = Session::get('teacherID');
            if (!$teacherID) {
                return false;
            }

            // Get teacher's roles
            $roles = DB::table('teachers')
                ->join('role_user', 'teachers.id', '=', 'role_user.teacher_id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('role_user.teacher_id', $teacherID)
                ->select('roles.id as roleID')
                ->get();

            if ($roles->count() === 0) {
                return false;
            }

            $roleIds = $roles->pluck('roleID')->toArray();

            // Check if any role has this permission
            $hasPermission = DB::table('permissions')
                ->whereIn('role_id', $roleIds)
                ->where('name', $permissionName)
                ->exists();

            return $hasPermission;
        }

        // For staff, check profession permissions
        if ($userType === 'Staff') {
            $staffID = Session::get('staffID');
            if (!$staffID) {
                return false;
            }

            $professionId = DB::table('other_staff')
                ->where('id', $staffID)
                ->value('profession_id');

            if (!$professionId) {
                return false;
            }

            return DB::table('staff_permissions')
                ->where('profession_id', $professionId)
                ->where('name', $permissionName)
                ->exists();
        }

        return false;
    }

    /**
     * Require typed "yes" confirmation before destructive student deletes.
     */
    private function requireDeleteConfirmation(Request $request): ?\Illuminate\Http\JsonResponse
    {
        $word = strtolower(trim((string) $request->input('confirm_word', '')));
        if ($word !== 'yes') {
            return response()->json([
                'success' => false,
                'message' => 'Confirmation required. Type yes to confirm this deletion.',
            ], 422);
        }

        return null;
    }

    /**
     * Get all permissions for the current teacher
     */
    private function getTeacherPermissions()
    {
        $userType = Session::get('user_type');

        // Admin has all permissions
        if ($userType === 'Admin') {
            return collect(); // Return empty collection, Admin checks are done separately
        }

        // For teachers, get all their permissions from their roles
        if ($userType === 'Teacher') {
            $teacherID = Session::get('teacherID');
            if (!$teacherID) {
                return collect();
            }

            // Get teacher's roles
            $roles = DB::table('teachers')
                ->join('role_user', 'teachers.id', '=', 'role_user.teacher_id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('role_user.teacher_id', $teacherID)
                ->select('roles.id as roleID')
                ->get();

            if ($roles->count() === 0) {
                return collect();
            }

            $roleIds = $roles->pluck('roleID')->toArray();

            // Get all permissions for these roles
            $permissions = DB::table('permissions')
                ->whereIn('role_id', $roleIds)
                ->pluck('name')
                ->unique()
                ->values();

            return $permissions;
        }

        return collect();
    }

    private function generateAdmissionNumber($schoolID)
    {
        $school = School::find($schoolID);
        $currentYear = date('Y');
        $schoolNumber = $school->registration_number ?? 'SCH' . $schoolID;
        $prefix = $schoolNumber . '/';
        $suffix = '/' . $currentYear;

        $lastAdmissionNumber = Student::where('schoolID', $schoolID)
            ->where('admission_number', 'like', $prefix . '%' . $suffix)
            ->lockForUpdate()
            ->orderBy('admission_number', 'desc')
            ->value('admission_number');

        $sequence = 1;
        if ($lastAdmissionNumber && preg_match('/\/(\d+)\/' . $currentYear . '$/', $lastAdmissionNumber, $matches)) {
            $sequence = (int)$matches[1] + 1;
        }

        return $schoolNumber . '/' . str_pad($sequence, 3, '0', STR_PAD_LEFT) . '/' . $currentYear;
    }

    /**
     * Ensure parent has a login user. Never fail student registration if parent email
     * already exists - a parent can be linked to many students via parentID.
     */
    private function ensureParentLoginUser($parent): void
    {
        \App\Support\ParentUserAccount::ensure($parent);
    }

    public function save_student(Request $request)
    {
        Log::info('DEBUG: save_student hit', $request->all());

        // Check create permission - New format: student_create
        if (!$this->hasPermission('student_create')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create students. You need student_create permission.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        $admissionNumber = $request->admission_number;

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:Male,Female',
            'admission_number' => 'nullable|string|max:50|unique:students,admission_number|unique:users,name',
            'subclassID' => 'required|exists:subclasses,subclassID',
            'date_of_birth' => 'nullable|date',
            'admission_date' => 'nullable|date',
            'parentID' => 'nullable|exists:parents,parentID',
            'address' => 'nullable|string|max:255',
            'status' => 'nullable|in:Active,Transferred,Graduated,Inactive',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'sponsor_id' => 'nullable|exists:sponsors,sponsorID',
            'sponsorship_percentage' => 'nullable|numeric|min:0|max:100',
            // Additional fields
            'birth_certificate_number' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'nationality' => 'nullable|string|max:100',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'declaration_date' => 'nullable|date',
            'registering_officer_name' => 'nullable|string|max:255',
            'registering_officer_title' => 'nullable|string|max:100'
        ], [
            'admission_number.unique' => 'Admission number already exists. Please use a different admission number.',
            'photo.image' => 'Photo must be an image file.',
            'photo.mimes' => 'Photo must be a jpg, jpeg, or png file.',
            'photo.max' => 'Photo must not exceed 10MB.'
        ]);

        if ($validator->fails()) {
            $errors = [];
            foreach ($validator->errors()->toArray() as $field => $messages) {
                $errors[$field] = $messages[0]; // Get first error message per field
            }
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ], 422);
        }

        // Verify subclass belongs to school
        $subclass = Subclass::find($request->subclassID);
        if (!$subclass || $subclass->class->schoolID != $schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid subclass or unauthorized access'
            ], 403);
        }

        try {
            DB::beginTransaction();

            if (empty($admissionNumber)) {
                do {
                    $admissionNumber = $this->generateAdmissionNumber($schoolID);
                } while (
                    Student::where('admission_number', $admissionNumber)->exists() ||
                    User::where('name', $admissionNumber)->exists()
                );
            }

            // Handle Image Upload
            $imageName = null;
            if ($request->hasFile('photo')) {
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

                $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
                $request->file('photo')->move($uploadPath, $imageName);
            }

            // Generate unique 4-digit fingerprint ID (must be unique in users table first)
            $fingerprintId = null;
            $sentToDevice = false;
            $deviceSentAt = null;
            $apiResult = null;

            // Generate 4-digit ID (1000-9999) - ensure it's unique in users table
            do {
                $fingerprintId = (string)rand(1000, 9999);
            } while (
                User::where('fingerprint_id', $fingerprintId)->exists() ||
                Student::where('fingerprint_id', $fingerprintId)->exists() ||
                Student::where('studentID', $fingerprintId)->exists()
            );

            // Create student with studentID = fingerprintID and fingerprint_id = fingerprintID
            $student = Student::create([
                'studentID' => (int)$fingerprintId, // Set studentID equal to fingerprintID (as integer)
                'schoolID' => $schoolID,
                'subclassID' => $request->subclassID,
                'parentID' => $request->parentID ?: null,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name ?: null,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth ?: null,
                'admission_number' => $admissionNumber,
                'fingerprint_id' => $fingerprintId, // Also store in fingerprint_id column
                'sent_to_device' => false,
                'device_sent_at' => null,
                'fingerprint_capture_count' => 0,
                'admission_date' => $request->admission_date ?: null,
                'address' => $request->address ?: null,
                'photo' => $imageName,
                'status' => $request->status ?: 'Active',
                'sponsor_id' => $request->sponsor_id ?: null,
                'sponsorship_percentage' => $request->sponsorship_percentage ?: 0,
                // Additional particulars
                'birth_certificate_number' => $request->birth_certificate_number ?: null,
                'religion' => $request->religion ?: null,
                'nationality' => $request->nationality ?: 'Tanzanian',
                // Health information
                'general_health_condition' => $request->general_health_condition ?: null,
                'has_disability' => $request->has('has_disability') && $request->has_disability == '1' ? 1 : 0,
                'disability_details' => ($request->has('has_disability') && $request->has_disability == '1') ? ($request->disability_details ?: null) : null,
                'has_chronic_illness' => $request->has('has_chronic_illness') && $request->has_chronic_illness == '1' ? 1 : 0,
                'chronic_illness_details' => ($request->has('has_chronic_illness') && $request->has_chronic_illness == '1') ? ($request->chronic_illness_details ?: null) : null,
                'immunization_details' => $request->immunization_details ?: null,
                'is_disabled' => $request->has('is_disabled') && $request->is_disabled == '1' ? true : false,
                'has_epilepsy' => $request->has('has_epilepsy') && $request->has_epilepsy == '1' ? true : false,
                'has_allergies' => $request->has('has_allergies') && $request->has_allergies == '1' ? true : false,
                'allergies_details' => ($request->has('has_allergies') && $request->has_allergies == '1') ? ($request->allergies_details ?: null) : null,
                // Emergency contact
                'emergency_contact_name' => $request->emergency_contact_name ?: null,
                'emergency_contact_relationship' => $request->emergency_contact_relationship ?: null,
                'emergency_contact_phone' => $request->emergency_contact_phone ?: null,
                // Official use
                'declaration_date' => $request->declaration_date ?: null,
                'registering_officer_name' => $request->registering_officer_name ?: null,
                'registering_officer_title' => $request->registering_officer_title ?: null,
            ]);

            app(StudentEnrollmentService::class)->enrollOnRegistration(
                $student,
                (int) $schoolID,
                $subclass,
                'Registered via manage student form'
            );

            Log::info('Student Created Object:', [
                'studentID' => $student->studentID,
                'sponsor_id' => $student->sponsor_id,
                'sponsorship_percentage' => $student->sponsorship_percentage
            ]);

            // Re-fetch from DB to be 100% sure
            $savedStudent = Student::find($student->studentID);
            Log::info('Student Saved in DB:', [
                'studentID' => $savedStudent ? $savedStudent->studentID : 'NOT FOUND',
                'sponsor_id' => $savedStudent ? $savedStudent->sponsor_id : 'n/a',
                'sponsorship_percentage' => $savedStudent ? $savedStudent->sponsorship_percentage : 'n/a'
            ]);

            // Send student to biometric device directly (not via API)
            try {
                Log::info("ZKTeco Direct: Attempting to register student - Fingerprint ID: {$fingerprintId}, Name: {$request->first_name}");

                // Use first_name only for device (as per user requirement)
                $studentName = strtoupper($request->first_name); // Convert to uppercase as per example

                $apiResult = $this->registerStudentToBiometricDevice($fingerprintId, $studentName);

                if ($apiResult['success']) {
                    $enrollId = $apiResult['data']['enroll_id'] ?? $fingerprintId;
                    $deviceRegisteredAt = $apiResult['data']['device_registered_at'] ?? null;

                    Log::info("ZKTeco Direct: User registered successfully - Fingerprint ID: {$fingerprintId}, Enroll ID: {$enrollId}");

                    // Update student record
                    $student->update([
                        'sent_to_device' => true,
                        'device_sent_at' => $deviceRegisteredAt ? \Carbon\Carbon::parse($deviceRegisteredAt) : now()
                    ]);
                    $sentToDevice = true;
                    $deviceSentAt = $deviceRegisteredAt ? \Carbon\Carbon::parse($deviceRegisteredAt) : now();
                } else {
                    Log::error("ZKTeco Direct: User registration failed - Fingerprint ID: {$fingerprintId}, Error: " . ($apiResult['message'] ?? 'Unknown error'));
                }
            } catch (\Exception $e) {
                $errorMessage = $e->getMessage();
                Log::error('ZKTeco Direct Registration Error: ' . $errorMessage);
                Log::error('ZKTeco Direct Registration Stack Trace: ' . $e->getTraceAsString());

                // Continue even if API call fails - student is still registered
            }

            // Create user account for student
            // Username = admission_number, Password = first_name
            // Use admission_number as email (must be unique)
            $userEmail = $admissionNumber . '@student.local';
            // Ensure email is unique
            $emailCounter = 1;
            while (User::where('email', $userEmail)->exists()) {
                $userEmail = $admissionNumber . '_' . $emailCounter . '@student.local';
                $emailCounter++;
            }

            // Create user with same fingerprint_id (already verified unique above)
            User::create([
                'name' => $admissionNumber,
                'email' => $userEmail,
                'password' => Hash::make($request->first_name),
                'user_type' => 'student',
                'fingerprint_id' => $fingerprintId  // Same fingerprint_id as student (studentID)
            ]);

            // Send SMS to parent if parent exists
            // Existing parentID = link only (do NOT re-create parent / fail on parent account email)
            $smsSent = false;
            if ($request->parentID) {
                $parent = ParentModel::find($request->parentID);
                if ($parent && $parent->phone) {
                    try {
                        $this->ensureParentLoginUser($parent);

                        $school = School::find($schoolID);
                        $smsService = new SmsService();
                        $studentName = $request->first_name . ' ' . ($request->middle_name ? $request->middle_name . ' ' : '') . $request->last_name;
                        $smsResult = $smsService->sendStudentCredentials(
                            $parent->phone,
                            $school ? $school->school_name : 'School',
                            $studentName,
                            $admissionNumber,
                            $request->first_name
                        );
                        $smsSent = $smsResult['success'] ?? false;
                    } catch (\Throwable $parentSideError) {
                        // Never block student registration when parent already exists / login user collision
                        Log::warning('Parent login/SMS skipped after student create: ' . $parentSideError->getMessage(), [
                            'parentID' => $parent->parentID ?? null,
                            'studentID' => $student->studentID ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            $message = 'Student registered successfully';
            if ($sentToDevice && $apiResult && $apiResult['success']) {
                $message .= ' and registered to biometric device successfully';
            }
            if ($smsSent) {
                $message .= ' and SMS sent to parent';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'student' => $student,
                'fingerprint_id' => $fingerprintId,
                'sent_to_device' => $sentToDevice,
                'device_sent_at' => $deviceSentAt ? $deviceSentAt->format('Y-m-d H:i:s') : null,
                'api_response' => $apiResult
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to register student: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            // Delete uploaded image if student creation failed
            if (isset($imageName)) {
                $basePath = base_path();
                $parentDir = dirname($basePath);
                $paths = [
                    $parentDir . '/public_html/userImages/' . $imageName,
                    $_SERVER['DOCUMENT_ROOT'] . '/userImages/' . $imageName,
                    public_path('userImages/' . $imageName)
                ];
                foreach ($paths as $path) {
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            return response()->json([
                'success' => false,
                'message' => SafeErrorMessage::from($e, 'Failed to register student. Please check your details and try again.')
            ], 500);
        }
    }

    public function get_student($studentID)
    {
        // Check read permission - Allow read_only, create, update, delete permissions for viewing
        $userType = Session::get('user_type');
        $canView = false;

        if ($userType === 'Admin') {
            $canView = true;
        } else {
            // Check if user has any student permission (read_only, create, update, delete)
            $canView = $this->hasPermission('student_read_only') ||
                      $this->hasPermission('student_create') ||
                      $this->hasPermission('student_update') ||
                      $this->hasPermission('student_delete') ||
                      $this->hasPermission('view_students'); // Legacy support
        }

        $schoolID = Session::get('schoolID');

        $student = Student::with(['parent', 'subclass.class', 'sponsor'])
            ->where('studentID', $studentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        // Class teacher of legacy subclass OR of an Active enrollment stream (header year)
        if (!$canView && $userType === 'Teacher') {
            $teacherID = Session::get('teacherID');
            if ($teacherID && $this->teacherOwnsStudentClass($teacherID, $student, (int) $schoolID)) {
                $canView = true;
            }
        }

        if (!$canView) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view student details.',
            ], 403);
        }

        // Helper function to safely format dates
        $formatDate = function($date) {
            if (!$date) return null;
            if (is_string($date)) {
                try {
                    return \Carbon\Carbon::parse($date)->format('Y-m-d');
                } catch (\Exception $e) {
                    return $date; // Return as-is if parsing fails
                }
            }
            if ($date instanceof \Carbon\Carbon || $date instanceof \DateTime) {
                return $date->format('Y-m-d');
            }
            return $date;
        };

        // Get student photo path (placeholder if file missing - no 404 in browser)
        $studentImgPath = \App\Support\UserImageUrl::forGender($student->photo, $student->gender);

        return response()->json([
            'success' => true,
            'student' => [
                'studentID' => $student->studentID,
                'admission_number' => $student->admission_number,
                'first_name' => $student->first_name,
                'middle_name' => $student->middle_name,
                'last_name' => $student->last_name,
                'gender' => $student->gender,
                'date_of_birth' => $formatDate($student->date_of_birth),
                'admission_date' => $formatDate($student->admission_date),
                'address' => $student->address,
                'status' => $student->status,
                'parentID' => $student->parentID,
                'subclassID' => $student->subclassID,
                'old_subclassID' => $student->old_subclassID,
                'parent_name' => $student->parent
                    ? trim(($student->parent->first_name ?? '') . ' ' . ($student->parent->middle_name ?? '') . ' ' . ($student->parent->last_name ?? ''))
                    : 'Not Assigned',
                'parent_first_name' => $student->parent->first_name ?? null,
                'parent_middle_name' => $student->parent->middle_name ?? null,
                'parent_last_name' => $student->parent->last_name ?? null,
                'parent_phone' => $student->parent ? $student->parent->phone : null,
                'parent_email' => $student->parent ? ($student->parent->email ?? null) : null,
                'parent_occupation' => $student->parent->occupation ?? null,
                'parent_address' => $student->parent->address ?? null,
                'parent_photo' => ($student->parent && $student->parent->photo)
                    ? asset('userImages/' . $student->parent->photo)
                    : null,
                'parent_relationship' => $student->parent
                    ? ($student->parent->relationship_to_student ?? 'Parent/Guardian')
                    : null,
                'photo' => $studentImgPath,
                // Additional fields
                'birth_certificate_number' => $student->birth_certificate_number,
                'religion' => $student->religion,
                'nationality' => $student->nationality,
                'general_health_condition' => $student->general_health_condition,
                'has_disability' => $student->has_disability ?? false,
                'disability_details' => $student->disability_details,
                'has_chronic_illness' => $student->has_chronic_illness ?? false,
                'chronic_illness_details' => $student->chronic_illness_details,
                'immunization_details' => $student->immunization_details,
                'emergency_contact_name' => $student->emergency_contact_name,
                'emergency_contact_relationship' => $student->emergency_contact_relationship,
                'emergency_contact_phone' => $student->emergency_contact_phone,
                'is_disabled' => $student->is_disabled ?? false,
                'has_epilepsy' => $student->has_epilepsy ?? false,
                'has_allergies' => $student->has_allergies ?? false,
                'allergies_details' => $student->allergies_details,
                'sponsor_id' => $student->sponsor_id,
                'sponsor_name' => $student->sponsor ? $student->sponsor->sponsor_name : null,
                'sponsorship_percentage' => $student->sponsorship_percentage,
                'declaration_date' => $formatDate($student->declaration_date),
                'registering_officer_name' => $student->registering_officer_name,
                'registering_officer_title' => $student->registering_officer_title,
            ]
        ]);
    }

    public function update_student(Request $request)
    {
        // Check update permission - New format: student_update
        if (!$this->hasPermission('student_update')) {
            $userType = Session::get('user_type');
            if ($userType === 'Teacher') {
                $teacherID = Session::get('teacherID');
                $studentID = $request->input('studentID');
                $schoolIDForOwn = Session::get('schoolID');
                $studentForOwn = $teacherID && $studentID
                    ? Student::with('subclass')->where('studentID', $studentID)->where('schoolID', $schoolIDForOwn)->first()
                    : null;
                if (!$teacherID || !$studentForOwn || !$this->teacherOwnsStudentClass((int) $teacherID, $studentForOwn, (int) $schoolIDForOwn)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You do not have permission to update this student.',
                    ], 403);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to update students. You need student_update permission.',
                ], 403);
            }
        }

        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'studentID' => 'required|exists:students,studentID',
            'first_name' => 'nullable|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'gender' => 'nullable|in:Male,Female',
            'admission_number' => 'nullable|string|max:50|unique:students,admission_number,' . $request->studentID . ',studentID',
            'date_of_birth' => 'nullable|date',
            'admission_date' => 'nullable|date',
            'parentID' => 'nullable|exists:parents,parentID',
            'parent_phone' => 'nullable|string|max:20',
            'parent_first_name' => 'nullable|string|max:100',
            'parent_middle_name' => 'nullable|string|max:100',
            'parent_last_name' => 'nullable|string|max:100',
            'parent_relationship' => 'nullable|string|max:100',
            'parent_occupation' => 'nullable|string|max:150',
            'parent_email' => 'nullable|email|max:150',
            'parent_address' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'status' => 'nullable|in:Active,Transferred,Graduated,Inactive,Applied',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'subclassID' => 'nullable|exists:subclasses,subclassID',
            'sponsor_id' => 'nullable|exists:sponsors,sponsorID',
            'sponsorship_percentage' => 'nullable|numeric|min:0|max:100',
            // Additional fields
            'birth_certificate_number' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'nationality' => 'nullable|string|max:100',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'declaration_date' => 'nullable|date',
            'registering_officer_name' => 'nullable|string|max:255',
            'registering_officer_title' => 'nullable|string|max:100'
        ], [
            'admission_number.unique' => 'Admission number already exists. Please use a different admission number.',
            'photo.image' => 'Photo must be an image file.',
            'photo.mimes' => 'Photo must be a jpg, jpeg, or png file.',
            'photo.max' => 'Photo must not exceed 10MB.'
        ]);

        if ($validator->fails()) {
            $errors = [];
            foreach ($validator->errors()->toArray() as $field => $messages) {
                $errors[$field] = $messages[0];
            }
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ], 422);
        }

        try {
            DB::beginTransaction();

            $student = Student::where('studentID', $request->studentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            // Handle Image Upload
            $imageName = $student->photo; // Keep existing photo
            if ($request->hasFile('photo')) {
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

                // Delete old image if exists
                if ($student->photo) {
                    if (file_exists($uploadPath . '/' . $student->photo)) {
                        unlink($uploadPath . '/' . $student->photo);
                    }
                }

                $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
                $request->file('photo')->move($uploadPath, $imageName);
            }

            // Resolve parent: update existing, switch parentID, or create/link by phone
            $resolvedParentID = $request->filled('parentID') ? (int) $request->parentID : null;
            $updateParentDetails = $request->boolean('update_parent_details');

            if ($resolvedParentID) {
                $existingParent = ParentModel::where('parentID', $resolvedParentID)
                    ->where('schoolID', $schoolID)
                    ->first();
                if (!$existingParent) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Selected parent not found in this school.'
                    ], 404);
                }

                // Edit current/selected parent details (names, phone, etc.)
                if ($updateParentDetails || $request->filled('parent_first_name') || $request->filled('parent_phone')) {
                    $phone = ParentPhone::normalize($request->parent_phone);
                    if ($phone) {
                        $phoneOwner = ParentPhone::findInSchool((int) $schoolID, $phone);
                        if ($phoneOwner && (int) $phoneOwner->parentID !== $resolvedParentID) {
                            return response()->json([
                                'success' => false,
                                'message' => 'This phone number already belongs to another parent in this school.',
                                'errors' => [
                                    'parent_phone' => ['This phone number already belongs to another parent in this school.']
                                ]
                            ], 422);
                        }
                        $inOtherSchool = ParentPhone::findAnywhere($phone, (int) $schoolID);
                        if ($inOtherSchool) {
                            return response()->json([
                                'success' => false,
                                'message' => 'This phone number already exists in another school. Please try another number.',
                                'errors' => [
                                    'parent_phone' => ['This phone number already exists in another school.']
                                ]
                            ], 422);
                        }
                    }

                    $parentUpdate = [
                        'first_name' => $request->parent_first_name ?: $existingParent->first_name,
                        'middle_name' => $request->parent_middle_name ?: null,
                        'last_name' => $request->parent_last_name ?: $existingParent->last_name,
                        'occupation' => $request->parent_occupation ?: null,
                        'address' => $request->parent_address ?: null,
                        'email' => $request->parent_email ?: null,
                    ];
                    if ($phone) {
                        $parentUpdate['phone'] = $phone;
                    }
                    if (Schema::hasColumn('parents', 'relationship_to_student')) {
                        $parentUpdate['relationship_to_student'] = $request->parent_relationship
                            ?: ($existingParent->relationship_to_student ?? null);
                    }

                    $existingParent->update($parentUpdate);

                    try {
                        ParentUserAccount::ensure($existingParent->fresh());
                    } catch (\Throwable $e) {
                        Log::warning('Parent user account ensure failed on student edit: ' . $e->getMessage());
                    }
                }
            } elseif ($request->filled('parent_phone') || $request->filled('parent_first_name')) {
                $phone = ParentPhone::normalize($request->parent_phone);
                $parent = $phone ? ParentPhone::findInSchool((int) $schoolID, $phone) : null;

                if (!$parent && $phone) {
                    $inOtherSchool = ParentPhone::findAnywhere($phone, (int) $schoolID);
                    if ($inOtherSchool) {
                        return response()->json([
                            'success' => false,
                            'message' => 'This phone number already exists in another school. Please try another number.',
                            'errors' => [
                                'parent_phone' => ['This phone number already exists in another school.']
                            ]
                        ], 422);
                    }

                    if (!$request->parent_first_name || !$request->parent_last_name) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Parent first and last name are required when creating a new parent.'
                        ], 422);
                    }

                    $createData = [
                        'schoolID' => $schoolID,
                        'first_name' => $request->parent_first_name,
                        'middle_name' => $request->parent_middle_name ?: null,
                        'last_name' => $request->parent_last_name,
                        'phone' => $phone,
                        'occupation' => $request->parent_occupation ?: null,
                        'address' => $request->parent_address ?: null,
                        'email' => $request->parent_email ?: null,
                    ];
                    if (Schema::hasColumn('parents', 'relationship_to_student')) {
                        $createData['relationship_to_student'] = $request->parent_relationship ?: null;
                    }

                    $parent = ParentModel::create($createData);

                    try {
                        ParentUserAccount::ensure($parent);
                    } catch (\Throwable $e) {
                        Log::warning('Parent user account ensure failed on student edit: ' . $e->getMessage());
                    }
                }

                if ($parent) {
                    $resolvedParentID = (int) $parent->parentID;
                }
            } else {
                $resolvedParentID = $student->parentID;
            }

            // Update student
            $student->update([
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name ?: null,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'admission_number' => $request->admission_number ?: $student->admission_number,
                'date_of_birth' => $request->date_of_birth ?: null,
                'admission_date' => $request->admission_date ?: null,
                'address' => $request->address ?: null,
                'parentID' => $resolvedParentID ?: null,
                'subclassID' => $request->subclassID ?: null,
                'photo' => $imageName,
                'status' => $request->status ?: 'Active',
                'sponsor_id' => $request->sponsor_id ?: null,
                'sponsorship_percentage' => $request->sponsorship_percentage ?: 0,
                // Additional particulars
                'birth_certificate_number' => $request->birth_certificate_number ?: null,
                'religion' => $request->religion ?: null,
                'nationality' => $request->nationality ?: null,
                // Health information (web "1" checkboxes + mobile JSON true/1/"1"/"0"/false)
                'general_health_condition' => $request->general_health_condition ?: null,
                'has_disability' => $this->requestFlagOn($request, 'has_disability') ? 1 : 0,
                'disability_details' => $this->requestFlagOn($request, 'has_disability') ? ($request->disability_details ?: null) : null,
                'has_chronic_illness' => $this->requestFlagOn($request, 'has_chronic_illness') ? 1 : 0,
                'chronic_illness_details' => $this->requestFlagOn($request, 'has_chronic_illness') ? ($request->chronic_illness_details ?: null) : null,
                'immunization_details' => $request->immunization_details ?: null,
                'is_disabled' => $this->requestFlagOn($request, 'is_disabled'),
                'has_epilepsy' => $this->requestFlagOn($request, 'has_epilepsy'),
                'has_allergies' => $this->requestFlagOn($request, 'has_allergies'),
                'allergies_details' => $this->requestFlagOn($request, 'has_allergies') ? ($request->allergies_details ?: null) : null,
                // Emergency contact
                'emergency_contact_name' => $request->emergency_contact_name ?: null,
                'emergency_contact_relationship' => $request->emergency_contact_relationship ?: null,
                'emergency_contact_phone' => $request->emergency_contact_phone ?: null,
                // Official use
                'declaration_date' => $request->declaration_date ?: null,
                'registering_officer_name' => $request->registering_officer_name ?: null,
                'registering_officer_title' => $request->registering_officer_title ?: null,
            ]);

            // Update user account if admission number changed
            $user = User::where('name', $student->getOriginal('admission_number'))->first();
            if ($user && $request->admission_number != $student->getOriginal('admission_number')) {
                $user->name = $request->admission_number;
                $user->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Student updated successfully',
                'student' => $student
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update student: ' . $e->getMessage()
            ], 500);
        }
    }

    public function transfer_student(Request $request)
    {
        // Check update permission - New format: student_update (transfer is an update action)
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to transfer students. You need student_update permission.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'studentID' => 'required|exists:students,studentID',
            'new_subclassID' => 'required|exists:subclasses,subclassID'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $student = Student::where('studentID', $request->studentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            // Verify new subclass belongs to same school
            $newSubclass = Subclass::find($request->new_subclassID);
            if (!$newSubclass || $newSubclass->class->schoolID != $schoolID) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid subclass or unauthorized access'
                ], 403);
            }

            $oldSubclassID = $student->subclassID;

            // Get old and new subclass info for SMS
            $oldSubclass = Subclass::with(['class', 'classTeacher'])->find($oldSubclassID);
            $newSubclass = Subclass::with(['class', 'classTeacher'])->find($request->new_subclassID);

            // Get old subclass name only (use subclass_name, not stream_code)
            $oldSubclassName = $oldSubclass ? $oldSubclass->subclass_name : 'Darasa la zamani';

            // Get new subclass name only (use subclass_name, not stream_code)
            $newSubclassName = $newSubclass ? $newSubclass->subclass_name : 'Darasa jipya';

            // Update student subclass
            $student->subclassID = $request->new_subclassID;
            $student->old_subclassID = $oldSubclassID; // Save old subclass ID
            $student->status = 'Transferred';
            $student->save();

            DB::commit();

            // Send SMS to new class teacher if available
            if ($newSubclass && $newSubclass->classTeacher && $newSubclass->classTeacher->phone_number) {
                $studentName = trim(($student->first_name ?? '') . ' ' . ($student->middle_name ?? '') . ' ' . ($student->last_name ?? ''));
                $message = "Mwanafunzi {$studentName} Amehamishwa darasa {$newSubclassName} kutoka {$oldSubclassName}";

                // Send SMS asynchronously (don't wait for response)
                try {
                    $this->sendSMS($newSubclass->classTeacher->phone_number, $message);
                } catch (\Exception $smsError) {
                    // Log error but don't fail the transfer
                    \Log::error('SMS sending failed for student transfer: ' . $smsError->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Student transferred successfully from class ' . $oldSubclassID . ' to class ' . $request->new_subclassID,
                'student' => $student
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to transfer student: ' . $e->getMessage()
            ], 500);
        }
    }

    public function delete_student(Request $request, $studentID)
    {
        // Check delete permission - New format: student_delete
        if (!$this->hasPermission('student_delete')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete students. You need student_delete permission.',
            ], 403);
        }

        if ($deny = $this->requireDeleteConfirmation($request)) {
            return $deny;
        }

        $schoolID = Session::get('schoolID');

        try {
            $student = Student::where('studentID', $studentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            $this->destroyStudentRecord($student);

            return response()->json([
                'success' => true,
                'message' => 'Student deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete student: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a single student only if they are not enrolled (selected academic year scope).
     */
    public function delete_not_enrolled_student(Request $request, $studentID)
    {
        if (!$this->hasPermission('student_delete')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete students. You need student_delete permission.',
            ], 403);
        }

        if ($deny = $this->requireDeleteConfirmation($request)) {
            return $deny;
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        try {
            $student = Student::where('studentID', $studentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student not found'], 404);
            }

            $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                (int) $schoolID,
                $request->input('classID', ''),
                $request->input('academic_yearID', '')
            );

            if (!$this->canDeleteAsNotEnrolled((int) $schoolID, (int) $studentID, $academicYearIDs)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This student has an Active enrollment and cannot be deleted as not enrolled.',
                ], 422);
            }

            $this->destroyStudentRecord($student);

            return response()->json([
                'success' => true,
                'message' => 'Not enrolled student deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete student: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete all not-enrolled students matching manage_student filters.
     */
    public function delete_all_not_enrolled_students(Request $request)
    {
        if (!$this->hasPermission('student_delete')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete students. You need student_delete permission.',
            ], 403);
        }

        if ($deny = $this->requireDeleteConfirmation($request)) {
            return $deny;
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        try {
            @set_time_limit(0);
            @ini_set('max_execution_time', '0');
            @ini_set('memory_limit', '512M');
        } catch (\Throwable $e) {
            // ignore
        }

        try {
            $classID = $request->input('classID', '');
            $subclassID = $request->input('subclassID', '');
            $gender = $request->input('gender', '');
            $health = $request->input('health', '');
            $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                (int) $schoolID,
                $classID,
                $request->input('academic_yearID', '')
            );

            $query = Student::where('schoolID', $schoolID);
            $this->applyEnrollmentScopeToStudentsQuery(
                $query,
                (int) $schoolID,
                $academicYearIDs,
                $classID,
                $subclassID,
                'NotEnrolled',
                ''
            );

            if (!empty($gender) && in_array($gender, ['Male', 'Female'], true)) {
                $query->where('gender', $gender);
            }

            if ($health === 'good') {
                $query->where(function ($q) {
                    $q->whereNull('general_health_condition')
                        ->orWhere('general_health_condition', '')
                        ->orWhere('general_health_condition', 'like', '%good%')
                        ->orWhere('general_health_condition', 'like', '%excellent%')
                        ->orWhere('general_health_condition', 'like', '%fine%')
                        ->orWhere('general_health_condition', 'like', '%well%');
                });
            } elseif ($health === 'bad') {
                $query->where(function ($q) {
                    $q->where('is_disabled', true)
                        ->orWhere('has_epilepsy', true)
                        ->orWhere('has_allergies', true)
                        ->orWhere('has_disability', true)
                        ->orWhere('has_chronic_illness', true);
                });
            }

            $search = trim((string) $request->input('search', ''));
            if ($search !== '') {
                $like = '%' . $search . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('admission_number', 'like', $like)
                        ->orWhere('first_name', 'like', $like)
                        ->orWhere('middle_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhereRaw("CONCAT(COALESCE(first_name,''),' ',COALESCE(middle_name,''),' ',COALESCE(last_name,'')) LIKE ?", [$like]);
                });
            }

            $studentIDs = (clone $query)->orderBy('studentID')->pluck('studentID');
            if ($studentIDs->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No not-enrolled students found to delete.',
                    'deleted' => 0,
                ]);
            }

            $deleted = 0;
            $errors = [];

            foreach ($studentIDs->chunk(100) as $chunk) {
                $students = Student::where('schoolID', $schoolID)
                    ->whereIn('studentID', $chunk->all())
                    ->get();

                foreach ($students as $student) {
                    try {
                        if (!$this->canDeleteAsNotEnrolled((int) $schoolID, (int) $student->studentID, $academicYearIDs)) {
                            continue;
                        }
                        $this->destroyStudentRecord($student);
                        $deleted++;
                    } catch (\Throwable $e) {
                        $errors[] = 'Student ' . $student->studentID . ': ' . $e->getMessage();
                    }
                }
            }

            if ($deleted === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No students were deleted.' . (count($errors) ? ' ' . implode(' | ', array_slice($errors, 0, 3)) : ''),
                    'deleted' => 0,
                    'errors' => $errors,
                ]);
            }

            $msg = "Deleted {$deleted} not-enrolled student(s).";
            if (count($errors) > 0) {
                $msg .= ' Some failed: ' . implode(' | ', array_slice($errors, 0, 3));
            }

            return response()->json([
                'success' => true,
                'message' => $msg,
                'deleted' => $deleted,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            \Log::error('delete_all_not_enrolled_students: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete not-enrolled students: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete only the selected not-enrolled student IDs (checkbox bulk delete).
     */
    public function delete_selected_not_enrolled_students(Request $request)
    {
        if (!$this->hasPermission('student_delete')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete students. You need student_delete permission.',
            ], 403);
        }

        if ($deny = $this->requireDeleteConfirmation($request)) {
            return $deny;
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $studentIDs = $request->input('studentIDs', []);
        if (!is_array($studentIDs) || empty($studentIDs)) {
            return response()->json([
                'success' => false,
                'message' => 'No students selected.',
                'deleted' => 0,
            ]);
        }

        $studentIDs = array_values(array_unique(array_filter(array_map('intval', $studentIDs))));
        if (empty($studentIDs)) {
            return response()->json([
                'success' => false,
                'message' => 'No valid student IDs selected.',
                'deleted' => 0,
            ]);
        }

        try {
            @set_time_limit(0);
            @ini_set('max_execution_time', '0');
            @ini_set('memory_limit', '512M');
        } catch (\Throwable $e) {
            // ignore
        }

        try {
            $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                (int) $schoolID,
                $request->input('classID', ''),
                $request->input('academic_yearID', '')
            );

            $deleted = 0;
            $errors = [];
            $skipped = 0;

            foreach (array_chunk($studentIDs, 100) as $chunk) {
                $students = Student::where('schoolID', $schoolID)
                    ->whereIn('studentID', $chunk)
                    ->get();

                foreach ($students as $student) {
                    try {
                        if (!$this->canDeleteAsNotEnrolled((int) $schoolID, (int) $student->studentID, $academicYearIDs)) {
                            $skipped++;
                            continue;
                        }
                        $this->destroyStudentRecord($student);
                        $deleted++;
                    } catch (\Throwable $e) {
                        $errors[] = 'Student ' . $student->studentID . ': ' . $e->getMessage();
                    }
                }
            }

            if ($deleted === 0) {
                return response()->json([
                    'success' => false,
                    'message' => $skipped > 0
                        ? 'Selected students could not be deleted (they may be enrolled).'
                        : 'No students were deleted.',
                    'deleted' => 0,
                    'skipped' => $skipped,
                    'errors' => $errors,
                ]);
            }

            $msg = "Deleted {$deleted} selected not-enrolled student(s).";
            if ($skipped > 0) {
                $msg .= " Skipped {$skipped} enrolled student(s).";
            }
            if (count($errors) > 0) {
                $msg .= ' Some failed: ' . implode(' | ', array_slice($errors, 0, 3));
            }

            return response()->json([
                'success' => true,
                'message' => $msg,
                'deleted' => $deleted,
                'skipped' => $skipped,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            \Log::error('delete_selected_not_enrolled_students: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete selected students: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function destroyStudentRecord(Student $student): void
    {
        if ($student->photo && file_exists(public_path('userImages/' . $student->photo))) {
            @unlink(public_path('userImages/' . $student->photo));
        }

        $user = User::where('name', $student->admission_number)->first();
        if ($user) {
            $user->delete();
        }

        $student->delete();
    }

    private function canDeleteAsNotEnrolled(int $schoolID, int $studentID, array $academicYearIDs): bool
    {
        if (!$this->schoolHasEnrollments($schoolID)) {
            return !Student::where('schoolID', $schoolID)
                ->where('studentID', $studentID)
                ->whereNotNull('subclassID')
                ->exists();
        }

        $query = StudentEnrollment::where('schoolID', $schoolID)
            ->where('studentID', $studentID)
            ->where('status', 'Active');

        if (!empty($academicYearIDs)) {
            $query->whereIn('academic_yearID', $academicYearIDs);
        }

        return !$query->exists();
    }

    public function activate_student($studentID)
    {
        // Check update permission - New format: student_update (activate is an update action)
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to activate students. You need student_update permission.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        try {
            $student = Student::where('studentID', $studentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            if ($student->status !== 'Transferred') {
                return response()->json([
                    'success' => false,
                    'message' => 'Student is not in Transferred status'
                ], 400);
            }

            // Activate student in current class
            $student->status = 'Active';
            $student->save();

            return response()->json([
                'success' => true,
                'message' => 'Student activated successfully',
                'student' => $student
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to activate student: ' . $e->getMessage()
            ], 500);
        }
    }

    public function revert_transfer($studentID)
    {
        // Check update permission - New format: student_update (revert transfer is an update action)
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to revert transfers. You need student_update permission.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $student = Student::where('studentID', $studentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found'
                ], 404);
            }

            if ($student->status !== 'Transferred') {
                return response()->json([
                    'success' => false,
                    'message' => 'Student is not in Transferred status'
                ], 400);
            }

            if (!$student->old_subclassID) {
                return response()->json([
                    'success' => false,
                    'message' => 'Previous class information not found'
                ], 400);
            }

            // Verify old subclass still exists and belongs to same school
            $oldSubclass = Subclass::find($student->old_subclassID);
            if (!$oldSubclass || $oldSubclass->class->schoolID != $schoolID) {
                return response()->json([
                    'success' => false,
                    'message' => 'Previous class no longer exists or is invalid'
                ], 400);
            }

            // Revert student to previous class
            $currentSubclassID = $student->subclassID;
            $student->subclassID = $student->old_subclassID;
            $student->old_subclassID = null; // Clear old subclass ID
            $student->status = 'Active';
            $student->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Student reverted to previous class successfully',
                'student' => $student
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to revert transfer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Preview active enrollments for Move Students wizard.
     */
    public function move_students_preview(Request $request, StudentMoveService $moveService)
    {
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to move students.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $rows = $moveService->previewActiveEnrollments(
            (int) $schoolID,
            $request->input('classID') ?: null,
            $request->input('subclassID') ?: null,
            $request->input('academic_yearID') ?: null,
            $request->input('level') ?: null
        );

        $alreadyMoved = collect();
        if ($request->input('academic_yearID')) {
            $alreadyMoved = $moveService->alreadyMovedForTargetYear(
                (int) $schoolID,
                (int) $request->input('academic_yearID'),
                $request->input('level') ?: null
            );
            // Hide from movable list anyone already moved
            $movedStudentIDs = $alreadyMoved->pluck('studentID')->all();
            $rows = $rows->reject(fn ($r) => in_array($r['studentID'], $movedStudentIDs, true))->values();
        }

        return response()->json([
            'success' => true,
            'students' => $rows->values(),
            'already_moved' => $alreadyMoved->values(),
            'count' => $rows->count(),
            'already_moved_count' => $alreadyMoved->count(),
        ]);
    }

    /**
     * Execute bulk move into selected academic year.
     */
    public function move_students_execute(Request $request, StudentMoveService $moveService)
    {
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to move students.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $validator = Validator::make($request->all(), [
            'academic_yearID' => 'required|exists:academic_years,academic_yearID',
            'enrollmentIDs' => 'required|array|min:1',
            'enrollmentIDs.*' => 'integer',
            'destination_subclass' => 'nullable|array',
            'confirm_word' => 'required|in:yes,YES,Yes',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed. Type yes to confirm.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $year = AcademicYear::where('academic_yearID', $request->academic_yearID)
            ->where('schoolID', $schoolID)
            ->first();
        if (!$year) {
            return response()->json(['success' => false, 'message' => 'Invalid academic year for this school.'], 422);
        }

        try {
            $result = $moveService->executeMove(
                (int) $schoolID,
                (int) $request->academic_yearID,
                $request->enrollmentIDs,
                Session::get('userID') ?: Session::get('teacherID'),
                $request->input('destination_subclass', []) ?: []
            );

            return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
        } catch (\Exception $e) {
            Log::error('move_students_execute failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Move failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Destinations for single-student Internal / External move.
     */
    public function move_student_options(Request $request, $studentID, StudentMoveService $moveService)
    {
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to move students.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $type = $request->input('type', 'internal');
        $result = $moveService->getSingleMoveDestinations((int) $schoolID, (int) $studentID, (string) $type);

        return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
    }

    /**
     * Execute single-student Internal / External move (same academic year) + SMS Admin.
     */
    public function move_student_single(Request $request, StudentMoveService $moveService)
    {
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to move students.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $validator = Validator::make($request->all(), [
            'studentID' => 'required|integer|exists:students,studentID',
            'new_subclassID' => 'required|integer|exists:subclasses,subclassID',
            'type' => 'required|in:internal,external,Internal,External',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $moveService->executeSingleMove(
                (int) $schoolID,
                (int) $request->studentID,
                (int) $request->new_subclassID,
                strtolower((string) $request->type),
                Session::get('userID') ?: Session::get('teacherID')
            );

            if (!($result['success'] ?? false)) {
                return response()->json($result, 422);
            }

            // Notify Admin via school phone
            try {
                $school = School::find($schoolID);
                $adminPhone = $school->phone ?? null;
                if ($adminPhone) {
                    $actionLabel = $result['action'] ?? 'Moved';
                    $typeLabel = ucfirst($result['type'] ?? 'move');
                    $sms = "Mwanafunzi {$result['student_name']} ({$result['admission_number']}) "
                        . "amehamishwa ({$typeLabel}/{$actionLabel}) kutoka {$result['old_class']} kwenda {$result['new_class']}.";
                    $this->sendSMS($adminPhone, $sms);
                }
            } catch (\Exception $smsError) {
                Log::error('Admin SMS failed after single student move: ' . $smsError->getMessage());
            }

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('move_student_single failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Move failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark active enrollment exit outcomes for school-leaving / reporting:
     * Dropped, Dropout, Truancy, Transferred.
     * Truancy / Dropout set enrollment status to Dropped and stamp promotion_status
     * for government / movement reporting. Not used for internal class moves.
     */
    public function update_enrollment_exit_status(Request $request)
    {
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit enrollment status.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $validator = Validator::make($request->all(), [
            'studentID' => 'required|integer|exists:students,studentID',
            'action' => 'required|in:Dropped,Transferred,Truancy,Dropout',
            'confirm_word' => 'required|in:yes,YES,Yes',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $action = $request->input('action');
        $notes = trim((string) $request->input('notes', ''));

        try {
            return DB::transaction(function () use ($schoolID, $request, $action, $notes) {
                $student = Student::where('studentID', (int) $request->studentID)
                    ->where('schoolID', $schoolID)
                    ->lockForUpdate()
                    ->first();

                if (!$student) {
                    return response()->json(['success' => false, 'message' => 'Student not found'], 404);
                }

                $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                    (int) $schoolID,
                    null,
                    $request->input('academic_yearID', '')
                );

                $enrollmentQuery = StudentEnrollment::where('studentID', $student->studentID)
                    ->where('schoolID', $schoolID)
                    ->where('status', 'Active')
                    ->orderByDesc('enrollmentID')
                    ->lockForUpdate();

                if (!empty($academicYearIDs)) {
                    $enrollmentQuery->whereIn('academic_yearID', $academicYearIDs);
                }

                $enrollment = $enrollmentQuery->first();

                if (!$enrollment) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No active enrollment found for the selected academic year.',
                    ], 422);
                }

                // Map action → enrollment.status + promotion_status
                if ($action === 'Transferred') {
                    $enrollmentStatus = 'Transferred';
                    $promotionStatus = 'Transferred';
                    $label = 'Transferred (left school)';
                    $student->status = 'Transferred';
                } elseif ($action === 'Truancy') {
                    $enrollmentStatus = 'Dropped';
                    $promotionStatus = 'Truancy';
                    $label = 'Truancy (Long-term absentee)';
                    $student->status = 'Inactive';
                } elseif ($action === 'Dropout') {
                    $enrollmentStatus = 'Dropped';
                    $promotionStatus = 'Dropout';
                    $label = 'Dropout';
                    $student->status = 'Inactive';
                } else {
                    // Dropped (expelled / stopped) - keep Dropped + Dropout promotion for reporting
                    $enrollmentStatus = 'Dropped';
                    $promotionStatus = 'Dropout';
                    $label = 'Dropped (left / expelled)';
                    $student->status = 'Inactive';
                }

                $noteLine = $label . ' on ' . now()->format('Y-m-d');
                if ($notes !== '') {
                    $noteLine .= ' - ' . $notes;
                }

                $enrollment->status = $enrollmentStatus;
                $enrollment->left_date = now()->toDateString();
                $enrollment->promotion_status = $promotionStatus;
                $enrollment->notes = trim(($enrollment->notes ? $enrollment->notes . ' | ' : '') . $noteLine);
                $enrollment->save();
                $student->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Enrollment updated: ' . $label . '.',
                    'enrollment_status' => $enrollment->status,
                    'promotion_status' => $enrollment->promotion_status,
                    'promotion_status_label' => StudentEnrollment::promotionStatusLabel($enrollment->promotion_status),
                ]);
            });
        } catch (\Exception $e) {
            Log::error('update_enrollment_exit_status failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update enrollment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function move_students_batches(StudentMoveService $moveService)
    {
        if (!$this->hasPermission('student_update') && !$this->hasPermission('student_read_only')) {
            return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        return response()->json([
            'success' => true,
            'batches' => $moveService->recentBatches((int) $schoolID, 15),
        ]);
    }

    public function move_students_undo(Request $request, StudentMoveService $moveService)
    {
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to undo moves.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $validator = Validator::make($request->all(), [
            'batchID' => 'required|integer',
            'confirm_word' => 'required|in:yes,YES,Yes',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Type yes to confirm undo.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $moveService->undoBatch(
                (int) $schoolID,
                (int) $request->batchID,
                Session::get('userID') ?: Session::get('teacherID')
            );
            return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
        } catch (\Exception $e) {
            Log::error('move_students_undo failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Undo failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function move_students_undo_item(Request $request, StudentMoveService $moveService)
    {
        if (!$this->hasPermission('student_update')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to undo moves.',
            ], 403);
        }

        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $validator = Validator::make($request->all(), [
            'itemID' => 'required|integer',
            'confirm_word' => 'required|in:yes,YES,Yes',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Type yes to confirm undo.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $moveService->undoBatchItem(
                (int) $schoolID,
                (int) $request->itemID,
                Session::get('userID') ?: Session::get('teacherID')
            );
            return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
        } catch (\Exception $e) {
            Log::error('move_students_undo_item failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Undo failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function download_students_pdf($subclassID)
    {
        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return redirect()->back()->with('error', 'School ID not found');
        }

        try {
            $subclass = Subclass::with('class')->find($subclassID);
            if (!$subclass) {
                return redirect()->back()->with('error', 'Class not found');
            }

            // Verify subclass belongs to school
            if ($subclass->class->schoolID != $schoolID) {
                return redirect()->back()->with('error', 'Unauthorized access');
            }

            $school = School::find($schoolID);
            if (!$school) {
                return redirect()->back()->with('error', 'School not found');
            }

            // Get students for this subclass
            $students = Student::where('subclassID', $subclassID)
                ->with('parent')
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get();

            // Get subclass name only (without class name)
            $subclassName = $subclass->subclass_name ?? $subclass->stream_code ?? 'N/A';
            $schoolName = $school->school_name;
            $schoolEmail = $school->email ?? 'N/A';
            $schoolPhone = $school->phone ?? 'N/A';
            $schoolLogo = $school->school_logo ? public_path($school->school_logo) : null;

            $dompdf = new \Dompdf\Dompdf();
            $html = view('pdf.students_report', compact(
                'students',
                'schoolName',
                'schoolEmail',
                'schoolPhone',
                'schoolLogo',
                'subclassName'
            ))->render();

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $filename = 'Wanafunzi_Darasa_' . str_replace(' ', '_', $subclassName) . '_' . date('Y-m-d') . '.pdf';

            return response()->streamDownload(function() use ($dompdf) {
                echo $dompdf->output();
            }, $filename, [
                'Content-Type' => 'application/pdf',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Send SMS using SmsService (respects per-school sms_enabled).
     */
    private function sendSMS($phoneNumber, $message)
    {
        try {
            $result = (new \App\Services\SmsService())->sendSms(
                $phoneNumber,
                $message,
                null,
                session('schoolID')
            );

            return !empty($result['success']);
        } catch (\Exception $e) {
            \Log::error('SMS sending exception: ' . $e->getMessage());
            return false;
        }
    }

    public function manage_student()
    {
        $user = Session::get('user_type');

        if (!$user) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        // Check permission - allow if user has any student management permission
        // New format: student_create, student_update, student_delete, student_read_only
        $studentPermissions = [
            'student_create',
            'student_update',
            'student_delete',
            'student_read_only',
            // Legacy permissions (for backward compatibility)
            'register_students',
            'edit_student',
            'delete_student',
            'view_students',
        ];

        $hasAnyPermission = false;
        if ($user === 'Admin') {
            $hasAnyPermission = true;
        } else {
            foreach ($studentPermissions as $permission) {
                if ($this->hasPermission($permission)) {
                    $hasAnyPermission = true;
                    break;
                }
            }
        }

        if (!$hasAnyPermission) {
            return redirect()->back()->with('error', 'You do not have permission to access student management.');
        }

        $user_type = Session::get('user_type');
        $teacherPermissions = $this->getTeacherPermissions();
        $schoolID = Session::get('schoolID');

        // Get classes for filter dropdown
        $classes = ClassModel::where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->orderBy('class_name')
            ->get();

        $academicYears = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->orderByDesc('academic_yearID')
            ->get();

        $hasALevel = false;
        $oLevelAcademicYears = $academicYears;
        $aLevelAcademicYears = collect();
        $fingerprintEnabled = false;
        if ($schoolID) {
            $school = School::find($schoolID);
            $fingerprintEnabled = $school ? $school->isFingerprintEnabled() : false;
            if ($school && ($school->school_type ?? 'Secondary') === 'Secondary') {
                $hasALevel = $classes->contains(function ($c) {
                    $n = strtolower(preg_replace('/[\s\-]+/', '_', trim((string) $c->class_name)));
                    return in_array($n, ['form_five', 'form_5', 'form_six', 'form_6'], true)
                        || str_contains($n, 'form_five')
                        || str_contains($n, 'form_six');
                });
                if ($hasALevel) {
                    $yearService = app(SelectedAcademicYearService::class);
                    $oLevelAcademicYears = $academicYears->filter(fn ($y) => !$yearService->isALevelYear($y))->values();
                    $aLevelAcademicYears = $academicYears->filter(fn ($y) => $yearService->isALevelYear($y))->values();
                }
            }
        }

        return view('Admin.manage_student', compact(
            'user_type',
            'teacherPermissions',
            'classes',
            'academicYears',
            'hasALevel',
            'oLevelAcademicYears',
            'aLevelAcademicYears',
            'fingerprintEnabled'
        ));
    }

    /**
     * Page JS for manage_student - served as application/javascript
     * so HTML minifiers (e.g. Cloudflare) cannot break && operators.
     */
    public function manage_student_page_js()
    {
        $user = Session::get('user_type');
        if (!$user) {
            return response('// unauthorized', 403)->header('Content-Type', 'application/javascript');
        }

        $user_type = $user;
        $teacherPermissions = $this->getTeacherPermissions();
        $canCreate = $user_type === 'Admin' || (is_object($teacherPermissions) ? $teacherPermissions->contains('student_create') : false);
        $canUpdate = $user_type === 'Admin' || (is_object($teacherPermissions) ? $teacherPermissions->contains('student_update') : false);
        $canDelete = $user_type === 'Admin' || (is_object($teacherPermissions) ? $teacherPermissions->contains('student_delete') : false);

        $schoolID = Session::get('schoolID');
        $hasALevel = false;
        $academicYears = collect();
        $oLevelAcademicYears = collect();
        $aLevelAcademicYears = collect();
        $fingerprintEnabled = false;
        if ($schoolID) {
            $classes = ClassModel::where('schoolID', $schoolID)->where('status', 'Active')->get();
            $academicYears = AcademicYear::where('schoolID', $schoolID)
                ->orderByDesc('is_current')
                ->orderByDesc('year')
                ->orderByDesc('academic_yearID')
                ->get();
            $oLevelAcademicYears = $academicYears;
            $school = School::find($schoolID);
            $fingerprintEnabled = $school ? $school->isFingerprintEnabled() : false;
            if ($school && ($school->school_type ?? 'Secondary') === 'Secondary') {
                $hasALevel = $classes->contains(function ($c) {
                    $n = strtolower(preg_replace('/[\s\-]+/', '_', trim((string) $c->class_name)));
                    return in_array($n, ['form_five', 'form_5', 'form_six', 'form_6'], true)
                        || str_contains($n, 'form_five')
                        || str_contains($n, 'form_six');
                });
                if ($hasALevel) {
                    $yearService = app(SelectedAcademicYearService::class);
                    $oLevelAcademicYears = $academicYears->filter(fn ($y) => !$yearService->isALevelYear($y))->values();
                    $aLevelAcademicYears = $academicYears->filter(fn ($y) => $yearService->isALevelYear($y))->values();
                }
            }
        }

        $js = view('Admin.partials.manage_student_page_js', compact(
            'canCreate',
            'canUpdate',
            'canDelete',
            'hasALevel',
            'academicYears',
            'oLevelAcademicYears',
            'aLevelAcademicYears',
            'fingerprintEnabled'
        ))->render();

        return response($js, 200)
            ->header('Content-Type', 'application/javascript; charset=UTF-8')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Cache-Control', 'private, no-store, max-age=0, must-revalidate');
    }

    public function get_students(Request $request)
    {
        try {
            // Check read permission - Allow read_only, create, update, delete permissions for viewing
            $userType = Session::get('user_type');
            $canView = false;

            if ($userType === 'Admin') {
                $canView = true;
            } else {
                // Check if user has any student permission (read_only, create, update, delete)
                $canView = $this->hasPermission('student_read_only') ||
                          $this->hasPermission('student_create') ||
                          $this->hasPermission('student_update') ||
                          $this->hasPermission('student_delete') ||
                          $this->hasPermission('view_students'); // Legacy support
            }

            if (!$canView) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view students.',
                ], 403);
            }

            $schoolID = Session::get('schoolID');

            if (!$schoolID) {
                return response()->json([
                    'success' => false,
                    'message' => 'School ID not found'
                ], 400);
            }

            // Get filter parameters
            $status = $request->input('status', ''); // Enrollment status (selected year)
            $classID = $request->input('classID', '');
            $subclassID = $request->input('subclassID', '');
            $gender = $request->input('gender', ''); // 'Male' or 'Female'
            $health = $request->input('health', ''); // 'good' or 'bad'
            $enrollmentStatus = $this->normalizeEnrollmentStatusFilter($status);
            $promotionStatus = $this->normalizePromotionStatusFilter($request->input('promotion_status', ''));
            $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                (int) $schoolID,
                $classID,
                $request->input('academic_yearID', '')
            );

            \Log::debug('get_students filters', [
                'enrollment_status' => $enrollmentStatus,
                'promotion_status' => $promotionStatus,
                'page' => $request->input('page', 1),
                'academic_yearIDs' => $academicYearIDs,
            ]);

        $query = Student::with(['subclass.class', 'parent'])
            ->where('schoolID', $schoolID);

        $this->applyEnrollmentScopeToStudentsQuery(
            $query,
            (int) $schoolID,
            $academicYearIDs,
            $classID,
            $subclassID,
            $enrollmentStatus,
            $promotionStatus
        );

        // Filter by gender
        if (!empty($gender) && in_array($gender, ['Male', 'Female'])) {
            $query->where('gender', $gender);
        }

        // Filter by health condition
        if (!empty($health)) {
            if ($health === 'good') {
                // Good health: general_health_condition is null, empty, or contains positive words
                $query->where(function($q) {
                    $q->whereNull('general_health_condition')
                      ->orWhere('general_health_condition', '')
                      ->orWhere('general_health_condition', 'like', '%good%')
                      ->orWhere('general_health_condition', 'like', '%excellent%')
                      ->orWhere('general_health_condition', 'like', '%fine%')
                      ->orWhere('general_health_condition', 'like', '%well%');
                })
                ->where(function($q) {
                    $q->where(function($q2) {
                        $q2->where('is_disabled', false)
                           ->orWhereNull('is_disabled');
                    })
                    ->where(function($q2) {
                        $q2->where('has_epilepsy', false)
                           ->orWhereNull('has_epilepsy');
                    })
                    ->where(function($q2) {
                        $q2->where('has_allergies', false)
                           ->orWhereNull('has_allergies');
                    })
                    ->where(function($q2) {
                        $q2->where('has_disability', false)
                           ->orWhereNull('has_disability');
                    })
                    ->where(function($q2) {
                        $q2->where('has_chronic_illness', false)
                           ->orWhereNull('has_chronic_illness');
                    });
                });
            } elseif ($health === 'bad') {
                // Bad health: has disability, chronic illness, epilepsy, allergies, or negative health condition
                $query->where(function($q) {
                    $q->where('is_disabled', true)
                      ->orWhere('has_epilepsy', true)
                      ->orWhere('has_allergies', true)
                      ->orWhere('has_disability', true)
                      ->orWhere('has_chronic_illness', true)
                      ->orWhere('general_health_condition', 'like', '%poor%')
                      ->orWhere('general_health_condition', 'like', '%bad%')
                      ->orWhere('general_health_condition', 'like', '%sick%')
                      ->orWhere('general_health_condition', 'like', '%ill%');
                });
            }
        }

        $this->applyStudentSearchFilter($query, $request);

        $query->orderBy('first_name')->orderBy('last_name');

        $paginate = $request->boolean('paginate', true);
        $page = max(1, (int) $request->input('page', 1));
        $perPage = (int) $request->input('per_page', 10);
        if ($perPage < 1) {
            $perPage = 10;
        }
        if ($perPage > 100) {
            $perPage = 100;
        }

        $total = (clone $query)->count();

        if ($request->boolean('ids_only')) {
            $limit = min(max(1, (int) $request->input('limit', 5000)), 5000);
            $studentIDs = (clone $query)->limit($limit)->pluck('studentID')->values();

            return response()->json([
                'success' => true,
                'studentIDs' => $studentIDs,
                'total' => $total,
                'truncated' => $total > $studentIDs->count(),
            ]);
        }

        if ($paginate) {
            $studentsCollection = $query
                ->skip(($page - 1) * $perPage)
                ->take($perPage)
                ->get();
        } else {
            // Cap unpaginated export-style loads to avoid timeouts
            $studentsCollection = $query->take(5000)->get();
            $page = 1;
            $perPage = max(1, $studentsCollection->count());
        }

        $lastPage = (int) max(1, (int) ceil($total / max(1, $perPage)));

        // Load enrollment labels only for this page (not entire school)
        $enrollmentMap = $this->resolveEnrollmentMapForStudentIDs(
            (int) $schoolID,
            $studentsCollection->pluck('studentID')->all(),
            $academicYearIDs,
            $classID,
            $subclassID,
            $enrollmentStatus,
            $promotionStatus
        );

        $isNotEnrolledFilter = $this->isNotEnrolledStatusFilter($enrollmentStatus);

        $students = $studentsCollection->map(function($student) use ($enrollmentMap, $enrollmentStatus, $isNotEnrolledFilter) {
            $studentImgPath = \App\Support\UserImageUrl::forGender(
                $student->photo,
                $student->gender
            );

            $enrollment = $enrollmentMap->get($student->studentID);
            $classLabel = 'N/A';
            $classIDValue = null;
            $subclassIDValue = $student->subclassID;
            $enrollmentID = null;
            $rowEnrollmentStatus = $isNotEnrolledFilter ? 'Not Enrolled' : $enrollmentStatus;
            $rowPromotionStatus = null;

            if ($isNotEnrolledFilter) {
                $classLabel = 'Not Enrolled';
            } elseif ($enrollment) {
                $enrollmentID = $enrollment->enrollmentID;
                $rowEnrollmentStatus = $enrollment->status ?: $enrollmentStatus;
                $rowPromotionStatus = $enrollment->promotion_status ?: 'Pending';
                $className = $enrollment->classModel->class_name
                    ?? $enrollment->subclass->class->class_name
                    ?? '';
                $subName = $enrollment->subclass->subclass_name ?? '';
                $classLabel = trim($className . ($subName ? ' ' . $subName : '')) ?: 'N/A';
                $classIDValue = $enrollment->classID;
                $subclassIDValue = $enrollment->subclassID;
            } elseif ($student->subclass && $student->subclass->class) {
                $classLabel = $student->subclass->class->class_name . ' ' . $student->subclass->subclass_name;
                $classIDValue = $student->subclass->class->classID;
            }

            return [
                'studentID' => $student->studentID,
                'enrollmentID' => $enrollmentID,
                'admission_number' => $student->admission_number,
                'full_name' => $student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name,
                'first_name' => $student->first_name,
                'middle_name' => $student->middle_name,
                'last_name' => $student->last_name,
                'gender' => $student->gender,
                'date_of_birth' => $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : null,
                'admission_date' => $student->admission_date ? $student->admission_date->format('Y-m-d') : null,
                'address' => $student->address,
                'photo' => $studentImgPath,
                'status' => $rowEnrollmentStatus,
                'enrollment_status' => $rowEnrollmentStatus,
                'is_not_enrolled' => $isNotEnrolledFilter,
                'promotion_status' => $rowPromotionStatus,
                'student_record_status' => $student->status,
                'class' => $classLabel,
                'parent_name' => $student->parent
                    ? $student->parent->first_name . ' ' . ($student->parent->middle_name ? $student->parent->middle_name . ' ' : '') . $student->parent->last_name
                    : 'N/A',
                'parent_phone' => $student->parent ? $student->parent->phone : 'N/A',
                'fingerprint_id' => $student->fingerprint_id,
                'sent_to_device' => $student->sent_to_device ?? false,
                'fingerprint_capture_count' => $student->fingerprint_capture_count ?? 0,
                'is_disabled' => $student->is_disabled ?? false,
                'has_epilepsy' => $student->has_epilepsy ?? false,
                'has_allergies' => $student->has_allergies ?? false,
                'allergies_details' => $student->allergies_details ?? null,
                'general_health_condition' => $student->general_health_condition ?? null,
                'has_disability' => $student->has_disability ?? false,
                'has_chronic_illness' => $student->has_chronic_illness ?? false,
                'classID' => $classIDValue,
                'subclassID' => $subclassIDValue,
                'admission_year' => $student->admission_date ? $student->admission_date->format('Y') : null,
            ];
        });

            return response()->json([
                'success' => true,
                'students' => $students->values(),
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => $lastPage,
                    'has_more' => $page < $lastPage,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in get_students: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error loading students: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Duplicate student names for the current enrollment / promotion filters.
     * Match is case-insensitive (HASSANI = hassani).
     */
    public function get_duplicate_student_names(Request $request)
    {
        try {
            $userType = Session::get('user_type');
            $canView = $userType === 'Admin'
                || $this->hasPermission('student_read_only')
                || $this->hasPermission('student_create')
                || $this->hasPermission('student_update')
                || $this->hasPermission('student_delete')
                || $this->hasPermission('view_students');

            if (!$canView) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view students.',
                ], 403);
            }

            $schoolID = Session::get('schoolID');
            if (!$schoolID) {
                return response()->json([
                    'success' => false,
                    'message' => 'School ID not found',
                ], 400);
            }

            $type = trim((string) $request->input('duplicate_type', 'fname_lname'));
            if (!in_array($type, ['fname', 'fname_lname', 'all'], true)) {
                $type = 'fname_lname';
            }

            $status = $request->input('status', 'Active');
            $classID = $request->input('classID', '');
            $subclassID = $request->input('subclassID', '');
            $enrollmentStatus = $this->normalizeEnrollmentStatusFilter($status);
            $promotionStatus = $this->normalizePromotionStatusFilter($request->input('promotion_status', ''));
            $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                (int) $schoolID,
                $classID,
                $request->input('academic_yearID', '')
            );
            $search = mb_strtolower(trim((string) $request->input('search', '')), 'UTF-8');
            $summaryOnly = $request->boolean('summary');

            $query = Student::query()->where('schoolID', $schoolID);
            if (!$summaryOnly) {
                $query->with(['subclass.class']);
            }
            $this->applyEnrollmentScopeToStudentsQuery(
                $query,
                (int) $schoolID,
                $academicYearIDs,
                $classID,
                $subclassID,
                $enrollmentStatus,
                $promotionStatus
            );

            $studentsCollection = $query
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get([
                    'studentID',
                    'first_name',
                    'middle_name',
                    'last_name',
                    'admission_number',
                    'gender',
                    'photo',
                    'subclassID',
                    'status',
                ]);

            $buckets = [];
            foreach ($studentsCollection as $student) {
                $key = $this->duplicateNameKey($student, $type);
                if ($key === '') {
                    continue;
                }
                if ($search !== '' && mb_stripos($key, $search, 0, 'UTF-8') === false) {
                    continue;
                }
                if (!isset($buckets[$key])) {
                    $buckets[$key] = [];
                }
                $buckets[$key][] = $student;
            }

            $duplicateBuckets = [];
            foreach ($buckets as $key => $bucketStudents) {
                if (count($bucketStudents) > 1) {
                    $duplicateBuckets[$key] = $bucketStudents;
                }
            }

            $studentTotal = 0;
            foreach ($duplicateBuckets as $bucketStudents) {
                $studentTotal += count($bucketStudents);
            }

            if ($summaryOnly) {
                return response()->json([
                    'success' => true,
                    'duplicate_type' => $type,
                    'groups' => [],
                    'group_count' => count($duplicateBuckets),
                    'student_count' => $studentTotal,
                ]);
            }

            $allDupStudents = [];
            foreach ($duplicateBuckets as $bucketStudents) {
                foreach ($bucketStudents as $student) {
                    $allDupStudents[$student->studentID] = $student;
                }
            }

            $enrollmentMap = $this->resolveEnrollmentMapForStudentIDs(
                (int) $schoolID,
                array_keys($allDupStudents),
                $academicYearIDs,
                $classID,
                $subclassID,
                $enrollmentStatus,
                $promotionStatus
            );
            $isNotEnrolledFilter = $this->isNotEnrolledStatusFilter($enrollmentStatus);

            $groups = [];
            foreach ($duplicateBuckets as $key => $bucketStudents) {
                $mapped = [];
                foreach ($bucketStudents as $student) {
                    $mapped[] = $this->mapDuplicateNameStudent(
                        $student,
                        $enrollmentMap,
                        $enrollmentStatus,
                        $isNotEnrolledFilter
                    );
                }
                $groups[] = [
                    'name_key' => $key,
                    'name' => mb_convert_case($key, MB_CASE_TITLE, 'UTF-8'),
                    'count' => count($mapped),
                    'students' => $mapped,
                ];
            }

            usort($groups, function ($a, $b) {
                if ($a['count'] === $b['count']) {
                    return strcasecmp($a['name'], $b['name']);
                }
                return $b['count'] <=> $a['count'];
            });

            $studentTotal = 0;
            foreach ($groups as $group) {
                $studentTotal += (int) $group['count'];
            }

            return response()->json([
                'success' => true,
                'duplicate_type' => $type,
                'groups' => $groups,
                'group_count' => count($groups),
                'student_count' => $studentTotal,
            ]);
        } catch (\Exception $e) {
            Log::error('Error in get_duplicate_student_names: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error loading duplicate names: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function duplicateNameKey($student, string $type): string
    {
        $first = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) ($student->first_name ?? ''))), 'UTF-8');
        $middle = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) ($student->middle_name ?? ''))), 'UTF-8');
        $last = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) ($student->last_name ?? ''))), 'UTF-8');

        if ($type === 'fname') {
            return $first;
        }
        if ($type === 'fname_lname') {
            $parts = array_values(array_filter([$first, $last], fn ($p) => $p !== ''));
            return implode(' ', $parts);
        }

        $parts = array_values(array_filter([$first, $middle, $last], fn ($p) => $p !== ''));
        return implode(' ', $parts);
    }

    private function mapDuplicateNameStudent($student, $enrollmentMap, string $enrollmentStatus, bool $isNotEnrolledFilter): array
    {
        $enrollment = $enrollmentMap->get($student->studentID);
        $classLabel = 'N/A';
        $rowEnrollmentStatus = $isNotEnrolledFilter ? 'Not Enrolled' : $enrollmentStatus;
        $rowPromotionStatus = null;

        if ($isNotEnrolledFilter) {
            $classLabel = 'Not Enrolled';
        } elseif ($enrollment) {
            $rowEnrollmentStatus = $enrollment->status ?: $enrollmentStatus;
            $rowPromotionStatus = $enrollment->promotion_status ?: 'Pending';
            $className = $enrollment->classModel->class_name
                ?? $enrollment->subclass->class->class_name
                ?? '';
            $subName = $enrollment->subclass->subclass_name ?? '';
            $classLabel = trim($className . ($subName ? ' ' . $subName : '')) ?: 'N/A';
        } elseif ($student->subclass && $student->subclass->class) {
            $classLabel = $student->subclass->class->class_name . ' ' . $student->subclass->subclass_name;
        }

        $fullName = trim(
            ($student->first_name ?? '') . ' ' .
            (($student->middle_name ?? '') !== '' ? $student->middle_name . ' ' : '') .
            ($student->last_name ?? '')
        );

        return [
            'studentID' => $student->studentID,
            'admission_number' => $student->admission_number,
            'full_name' => $fullName !== '' ? $fullName : 'N/A',
            'first_name' => $student->first_name,
            'middle_name' => $student->middle_name,
            'last_name' => $student->last_name,
            'gender' => $student->gender,
            'photo' => \App\Support\UserImageUrl::forGender($student->photo, $student->gender),
            'class' => $classLabel,
            'enrollment_status' => $rowEnrollmentStatus,
            'promotion_status' => $rowPromotionStatus,
        ];
    }

    /**
     * Allowed student_enrollments.status values for manage_student filter.
     */
    private function normalizeEnrollmentStatusFilter($status): string
    {
        $allowed = ['Active', 'Completed', 'Transferred', 'Dropped', 'Cancelled', 'NotEnrolled'];
        $status = is_string($status) ? trim($status) : '';
        if ($status !== '' && in_array($status, $allowed, true)) {
            return $status;
        }
        return 'Active';
    }

    /** True when request flag is present and on (web checkbox "1" or mobile true/1/"true"/"yes"/"on"). */
    private function requestFlagOn(Request $request, string $key): bool
    {
        if (!$request->exists($key)) {
            return false;
        }

        $value = $request->input($key);
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return (int) $value === 1;
        }

        $normalized = strtolower(trim((string) $value));

        return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Class teacher of students.subclass OR of an Active enrollment subclass
     * for the header-selected academic year (enrollment-first schools).
     */
    private function teacherOwnsStudentClass(int $teacherID, Student $student, int $schoolID): bool
    {
        if ($student->subclass && (int) $student->subclass->teacherID === $teacherID) {
            return true;
        }

        try {
            $yearIds = app(SelectedAcademicYearService::class)->selectedYearIds($schoolID);
        } catch (\Throwable $e) {
            $yearIds = [];
        }

        $query = DB::table('student_enrollments')
            ->join('subclasses', 'student_enrollments.subclassID', '=', 'subclasses.subclassID')
            ->where('student_enrollments.studentID', $student->studentID)
            ->where('student_enrollments.schoolID', $schoolID)
            ->where('student_enrollments.status', 'Active')
            ->where('subclasses.teacherID', $teacherID);

        if (!empty($yearIds)) {
            $query->whereIn('student_enrollments.academic_yearID', $yearIds);
        }

        return $query->exists();
    }

    private function isNotEnrolledStatusFilter(string $enrollmentStatus): bool
    {
        return $enrollmentStatus === 'NotEnrolled';
    }

    private function applyStudentSearchFilter($query, Request $request): void
    {
        $search = trim((string) $request->input('search', ''));
        if ($search === '') {
            return;
        }

        $like = '%' . $search . '%';
        $query->where(function ($q) use ($like, $search) {
            $q->where('admission_number', 'like', $like)
                ->orWhere('first_name', 'like', $like)
                ->orWhere('middle_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('fingerprint_id', 'like', $like)
                ->orWhereRaw("CONCAT(COALESCE(first_name,''),' ',COALESCE(middle_name,''),' ',COALESCE(last_name,'')) LIKE ?", [$like]);
            if (strlen($search) >= 3) {
                $q->orWhereHas('parent', function ($pq) use ($like) {
                    $pq->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('phone', 'like', $like);
                });
            }
        });
    }

    /**
     * Allowed student_enrollments.promotion_status values for manage_student filter.
     * Empty string = no promotion filter (all).
     */
    private function normalizePromotionStatusFilter($status): string
    {
        $status = is_string($status) ? trim($status) : '';
        if ($status !== '' && in_array($status, StudentEnrollment::PROMOTION_STATUSES, true)) {
            return $status;
        }
        return '';
    }

    /**
     * Apply academic-year + enrollment-status (+ optional promotion) filter without loading every enrollment row into PHP.
     */
    private function applyEnrollmentScopeToStudentsQuery(
        $query,
        int $schoolID,
        $academicYearIDs = null,
        $classID = null,
        $subclassID = null,
        $enrollmentStatus = 'Active',
        $promotionStatus = ''
    ): void {
        $yearIDs = is_array($academicYearIDs)
            ? array_values(array_filter(array_map('intval', $academicYearIDs)))
            : (empty($academicYearIDs) ? [] : [(int) $academicYearIDs]);
        $enrollmentStatus = $this->normalizeEnrollmentStatusFilter($enrollmentStatus);
        $promotionStatus = $this->normalizePromotionStatusFilter($promotionStatus);

        if ($this->isNotEnrolledStatusFilter($enrollmentStatus)) {
            if ($promotionStatus !== '') {
                $query->whereRaw('1 = 0');
                return;
            }

            if (!$this->schoolHasEnrollments($schoolID)) {
                $query->whereNull('subclassID');
                return;
            }

            $query->whereNotExists(function ($q) use ($schoolID, $yearIDs) {
                $q->select(DB::raw(1))
                    ->from('student_enrollments')
                    ->whereColumn('student_enrollments.studentID', 'students.studentID')
                    ->where('student_enrollments.schoolID', $schoolID)
                    ->where('student_enrollments.status', 'Active');

                if (!empty($yearIDs)) {
                    $q->whereIn('student_enrollments.academic_yearID', $yearIDs);
                }
            });

            return;
        }

        if (!$this->schoolHasEnrollments($schoolID)) {
            // Legacy schools with empty enrollments table - approximate via students.status
            $legacyMap = [
                'Active' => 'Active',
                'Completed' => 'Graduated',
                'Transferred' => 'Transferred',
                'Dropped' => 'Inactive',
                'Cancelled' => 'Inactive',
            ];
            $query->where('status', $legacyMap[$enrollmentStatus] ?? 'Active');
            if (!empty($classID)) {
                $query->whereHas('subclass', function ($q) use ($classID) {
                    $q->where('classID', $classID);
                });
            }
            if (!empty($subclassID)) {
                $query->where('subclassID', (int) $subclassID);
            }
            return;
        }

        $query->whereExists(function ($q) use ($schoolID, $yearIDs, $classID, $subclassID, $enrollmentStatus, $promotionStatus) {
            $q->select(DB::raw(1))
                ->from('student_enrollments')
                ->whereColumn('student_enrollments.studentID', 'students.studentID')
                ->where('student_enrollments.schoolID', $schoolID)
                ->where('student_enrollments.status', $enrollmentStatus);

            if ($promotionStatus !== '') {
                $q->where('student_enrollments.promotion_status', $promotionStatus);
            }

            if (!empty($yearIDs)) {
                $q->whereIn('student_enrollments.academic_yearID', $yearIDs);
            }

            if (!empty($subclassID)) {
                $q->where('student_enrollments.subclassID', (int) $subclassID);
            } elseif (!empty($classID)) {
                $q->where('student_enrollments.classID', (int) $classID);
            }
        });
    }

    /**
     * Enrollment rows for a small set of students (current page only).
     */
    private function resolveEnrollmentMapForStudentIDs(
        int $schoolID,
        array $studentIDs,
        $academicYearIDs = null,
        $classID = null,
        $subclassID = null,
        $enrollmentStatus = 'Active',
        $promotionStatus = ''
    ) {
        $studentIDs = array_values(array_filter(array_map('intval', $studentIDs)));
        if (empty($studentIDs)) {
            return collect();
        }

        $query = StudentEnrollment::with(['classModel', 'subclass.class'])
            ->where('schoolID', $schoolID)
            ->whereIn('studentID', $studentIDs);

        $yearIDs = is_array($academicYearIDs)
            ? array_values(array_filter(array_map('intval', $academicYearIDs)))
            : (empty($academicYearIDs) ? [] : [(int) $academicYearIDs]);

        $enrollmentStatus = $this->normalizeEnrollmentStatusFilter($enrollmentStatus);
        if ($this->isNotEnrolledStatusFilter($enrollmentStatus)) {
            return collect();
        }

        $query->where('status', $enrollmentStatus);

        $promotionStatus = $this->normalizePromotionStatusFilter($promotionStatus);
        if ($promotionStatus !== '') {
            $query->where('promotion_status', $promotionStatus);
        }

        if (!empty($yearIDs)) {
            $query->whereIn('academic_yearID', $yearIDs);
        }

        if (!empty($subclassID)) {
            $query->where('subclassID', (int) $subclassID);
        } elseif (!empty($classID)) {
            $query->where('classID', (int) $classID);
        }

        return $query->orderByDesc('enrollmentID')
            ->get()
            ->unique('studentID')
            ->keyBy('studentID');
    }

    /**
     * Resolve enrollment rows keyed by studentID for manage_student filters.
     * Prefer resolveEnrollmentMapForStudentIDs / applyEnrollmentScopeToStudentsQuery for lists.
     */
    private function resolveEnrollmentMapForFilters(
        int $schoolID,
        $academicYearIDs = null,
        $classID = null,
        $subclassID = null
    ) {
        $query = StudentEnrollment::with(['classModel', 'subclass.class'])
            ->where('schoolID', $schoolID);

        $yearIDs = is_array($academicYearIDs)
            ? array_values(array_filter(array_map('intval', $academicYearIDs)))
            : (empty($academicYearIDs) ? [] : [(int) $academicYearIDs]);

        if (!empty($yearIDs)) {
            $query->whereIn('academic_yearID', $yearIDs);
        } else {
            // Fallback only if header has no year yet
            $query->where('status', 'Active');
        }

        if (!empty($subclassID)) {
            $query->where('subclassID', (int) $subclassID);
        } elseif (!empty($classID)) {
            $query->where('classID', (int) $classID);
        }

        return $query->orderByDesc('enrollmentID')
            ->get()
            ->unique('studentID')
            ->keyBy('studentID');
    }

    /**
     * Prefer header-selected academic years; if a class is chosen, use O/A year for that class.
     */
    private function resolveSelectedAcademicYearIDs(int $schoolID, $classID = null, $requestYearID = null): array
    {
        $service = app(SelectedAcademicYearService::class);

        if (!empty($classID)) {
            $class = ClassModel::find($classID);
            $yearID = $service->yearIdForClassName($class->class_name ?? null, $schoolID);
            if ($yearID) {
                return [(int) $yearID];
            }
        }

        $ids = $service->selectedYearIds($schoolID);
        if (!empty($ids)) {
            return array_map('intval', $ids);
        }

        if (!empty($requestYearID)) {
            return [(int) $requestYearID];
        }

        return [];
    }

    private function schoolHasEnrollments(int $schoolID): bool
    {
        static $cache = [];
        if (!array_key_exists($schoolID, $cache)) {
            $cache[$schoolID] = StudentEnrollment::where('schoolID', $schoolID)->exists();
        }
        return $cache[$schoolID];
    }

    public function get_student_statistics(Request $request)
    {
        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        // Get filter parameters (same as get_students)
        $status = $request->input('status', '');
        $classID = $request->input('classID', '');
        $subclassID = $request->input('subclassID', '');
        $gender = $request->input('gender', '');
        $health = $request->input('health', '');
        $enrollmentStatus = $this->normalizeEnrollmentStatusFilter($status);
        $promotionStatus = $this->normalizePromotionStatusFilter($request->input('promotion_status', ''));
        $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
            (int) $schoolID,
            $classID,
            $request->input('academic_yearID', '')
        );

        $query = Student::query()
            ->where('schoolID', $schoolID);

        $this->applyEnrollmentScopeToStudentsQuery(
            $query,
            (int) $schoolID,
            $academicYearIDs,
            $classID,
            $subclassID,
            $enrollmentStatus,
            $promotionStatus
        );

        // Filter by gender
        if (!empty($gender) && in_array($gender, ['Male', 'Female'])) {
            $query->where('gender', $gender);
        }

        if (!empty($health)) {
            if ($health === 'good') {
                $query->where(function($q) {
                    $q->whereNull('general_health_condition')
                      ->orWhere('general_health_condition', '')
                      ->orWhere('general_health_condition', 'like', '%good%')
                      ->orWhere('general_health_condition', 'like', '%excellent%')
                      ->orWhere('general_health_condition', 'like', '%fine%')
                      ->orWhere('general_health_condition', 'like', '%well%');
                })
                ->where(function($q) {
                    $q->where(function($q2) {
                        $q2->where('is_disabled', false)
                           ->orWhereNull('is_disabled');
                    })
                    ->where(function($q2) {
                        $q2->where('has_epilepsy', false)
                           ->orWhereNull('has_epilepsy');
                    })
                    ->where(function($q2) {
                        $q2->where('has_allergies', false)
                           ->orWhereNull('has_allergies');
                    })
                    ->where(function($q2) {
                        $q2->where('has_disability', false)
                           ->orWhereNull('has_disability');
                    })
                    ->where(function($q2) {
                        $q2->where('has_chronic_illness', false)
                           ->orWhereNull('has_chronic_illness');
                    });
                });
            } elseif ($health === 'bad') {
                $query->where(function($q) {
                    $q->where('is_disabled', true)
                      ->orWhere('has_epilepsy', true)
                      ->orWhere('has_allergies', true)
                      ->orWhere('has_disability', true)
                      ->orWhere('has_chronic_illness', true)
                      ->orWhere('general_health_condition', 'like', '%poor%')
                      ->orWhere('general_health_condition', 'like', '%bad%')
                      ->orWhere('general_health_condition', 'like', '%sick%')
                      ->orWhere('general_health_condition', 'like', '%ill%');
                });
            }
        }

        $students = $query->get();

        // Calculate statistics
        $totalStudents = $students->count();
        $maleCount = $students->where('gender', 'Male')->count();
        $femaleCount = $students->where('gender', 'Female')->count();

        // Good health: no disability, no chronic illness, positive health condition
        $goodHealthStudents = $students->filter(function($student) {
            $hasGoodHealth = true;
            if ($student->has_disability || $student->has_chronic_illness) {
                $hasGoodHealth = false;
            }
            if ($student->general_health_condition) {
                $healthLower = strtolower($student->general_health_condition);
                if (strpos($healthLower, 'poor') !== false ||
                    strpos($healthLower, 'bad') !== false ||
                    strpos($healthLower, 'sick') !== false ||
                    strpos($healthLower, 'ill') !== false) {
                    $hasGoodHealth = false;
                }
            }
            return $hasGoodHealth;
        });

        $goodHealthCount = $goodHealthStudents->count();
        $badHealthCount = $totalStudents - $goodHealthCount;

        // Male with good health
        $maleGoodHealthCount = $goodHealthStudents->where('gender', 'Male')->count();

        // Female with good health
        $femaleGoodHealthCount = $goodHealthStudents->where('gender', 'Female')->count();

        // Male with bad health
        $maleBadHealthCount = $maleCount - $maleGoodHealthCount;

        // Female with bad health
        $femaleBadHealthCount = $femaleCount - $femaleGoodHealthCount;

        return response()->json([
            'success' => true,
            'statistics' => [
                'total_students' => $totalStudents,
                'male_count' => $maleCount,
                'female_count' => $femaleCount,
                'good_health_count' => $goodHealthCount,
                'bad_health_count' => $badHealthCount,
                'male_good_health_count' => $maleGoodHealthCount,
                'female_good_health_count' => $femaleGoodHealthCount,
                'male_bad_health_count' => $maleBadHealthCount,
                'female_bad_health_count' => $femaleBadHealthCount,
            ]
        ]);
    }

    public function export_students_pdf(Request $request)
    {
        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return redirect()->back()->with('error', 'School ID not found');
        }

        try {
            // Get filter parameters (same as get_students)
            $status = $request->input('status', '');
            $classID = $request->input('classID', '');
            $subclassID = $request->input('subclassID', '');
            $gender = $request->input('gender', '');
            $health = $request->input('health', '');
            $enrollmentStatus = $this->normalizeEnrollmentStatusFilter($status);
            $promotionStatus = $this->normalizePromotionStatusFilter($request->input('promotion_status', ''));
            $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                (int) $schoolID,
                $classID,
                $request->input('academic_yearID', '')
            );

            $query = Student::with(['subclass.class', 'parent'])
                ->where('schoolID', $schoolID);

            $this->applyEnrollmentScopeToStudentsQuery(
                $query,
                (int) $schoolID,
                $academicYearIDs,
                $classID,
                $subclassID,
                $enrollmentStatus,
                $promotionStatus
            );

            if (!empty($gender) && in_array($gender, ['Male', 'Female'])) {
                $query->where('gender', $gender);
            }

            if (!empty($health)) {
                if ($health === 'good') {
                    $query->where(function($q) {
                        $q->whereNull('general_health_condition')
                          ->orWhere('general_health_condition', '')
                          ->orWhere('general_health_condition', 'like', '%good%')
                          ->orWhere('general_health_condition', 'like', '%excellent%')
                          ->orWhere('general_health_condition', 'like', '%fine%')
                          ->orWhere('general_health_condition', 'like', '%well%');
                    })
                    ->where(function($q) {
                        $q->where('has_disability', false)
                          ->where('has_chronic_illness', false);
                    });
                } elseif ($health === 'bad') {
                    $query->where(function($q) {
                        $q->where('has_disability', true)
                          ->orWhere('has_chronic_illness', true)
                          ->orWhere('general_health_condition', 'like', '%poor%')
                          ->orWhere('general_health_condition', 'like', '%bad%')
                          ->orWhere('general_health_condition', 'like', '%sick%')
                          ->orWhere('general_health_condition', 'like', '%ill%');
                    });
                }
            }

            $this->applyStudentSearchFilter($query, $request);

            $students = $query->orderBy('first_name')
                ->orderBy('last_name')
                ->get();

            $enrollmentMap = $this->resolveEnrollmentMapForStudentIDs(
                (int) $schoolID,
                $students->pluck('studentID')->all(),
                $academicYearIDs,
                $classID,
                $subclassID,
                $enrollmentStatus,
                $promotionStatus
            );

            $school = School::find($schoolID);
            if (!$school) {
                return redirect()->back()->with('error', 'School not found');
            }

            $schoolName = $school->school_name;
            $schoolEmail = $school->email ?? 'N/A';
            $schoolPhone = $school->phone ?? 'N/A';
            $schoolLogo = $school->school_logo ? public_path($school->school_logo) : null;

            // Build filter description
            $filterDesc = [];
            if ($status) {
                $filterDesc[] = 'Enrollment Status: ' . ($enrollmentStatus === 'NotEnrolled' ? 'Not Enrolled' : $enrollmentStatus);
            }
            $yearCtx = app(SelectedAcademicYearService::class)->headerContext((int) $schoolID);
            if (!empty($academicYearIDs)) {
                $yearLabels = AcademicYear::whereIn('academic_yearID', $academicYearIDs)
                    ->get()
                    ->map(fn ($y) => $y->year_name ?: $y->year)
                    ->implode(', ');
                if ($yearLabels) {
                    $filterDesc[] = 'Academic Year: ' . $yearLabels;
                }
            } elseif (($yearCtx['mode'] ?? '') === 'secondary_dual') {
                $filterDesc[] = 'Academic Year: Header selected';
            }
            $subclassName = 'All classes';
            if ($classID) {
                $class = ClassModel::find($classID);
                if ($class) {
                    $filterDesc[] = 'Class: ' . $class->class_name;
                    $subclassName = $class->class_name;
                }
            }
            if ($subclassID) {
                $subclass = Subclass::with('class')->find($subclassID);
                if ($subclass) {
                    $filterDesc[] = 'Subclass: ' . $subclass->subclass_name;
                    $stream = trim((string) ($subclass->subclass_name ?? ''));
                    $main = $subclass->class->class_name ?? '';
                    $subclassName = $stream === ''
                        ? ($main ?: $subclassName)
                        : trim($main.' '.$stream);
                }
            }
            if ($health) $filterDesc[] = 'Health: ' . ucfirst($health);

            $dompdf = new \Dompdf\Dompdf();
            $html = view('pdf.students_report', compact(
                'students',
                'schoolName',
                'schoolEmail',
                'schoolPhone',
                'schoolLogo',
                'filterDesc',
                'subclassName',
                'enrollmentMap'
            ))->render();

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $filename = 'Students_Report_' . date('Y-m-d') . '.pdf';
            if (!empty($filterDesc)) {
                $filename = 'Students_' . implode('_', array_map(function($f) {
                    return str_replace([' ', ':'], '_', $f);
                }, $filterDesc)) . '_' . date('Y-m-d') . '.pdf';
            }

            return response()->streamDownload(function() use ($dompdf) {
                echo $dompdf->output();
            }, $filename, [
                'Content-Type' => 'application/pdf',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error exporting students PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to export PDF: ' . $e->getMessage());
        }
    }

    public function export_students_excel(Request $request)
    {
        $schoolID = Session::get('schoolID');

        if (!$schoolID) {
            return redirect()->back()->with('error', 'School ID not found');
        }

        try {
            // Get filter parameters (same as get_students)
            $status = $request->input('status', '');
            $classID = $request->input('classID', '');
            $subclassID = $request->input('subclassID', '');
            $gender = $request->input('gender', '');
            $health = $request->input('health', '');
            $enrollmentStatus = $this->normalizeEnrollmentStatusFilter($status);
            $promotionStatus = $this->normalizePromotionStatusFilter($request->input('promotion_status', ''));
            $academicYearIDs = $this->resolveSelectedAcademicYearIDs(
                (int) $schoolID,
                $classID,
                $request->input('academic_yearID', '')
            );

            $query = Student::with(['subclass.class', 'parent'])
                ->where('schoolID', $schoolID);

            $this->applyEnrollmentScopeToStudentsQuery(
                $query,
                (int) $schoolID,
                $academicYearIDs,
                $classID,
                $subclassID,
                $enrollmentStatus,
                $promotionStatus
            );

            if (!empty($gender) && in_array($gender, ['Male', 'Female'])) {
                $query->where('gender', $gender);
            }

            if (!empty($health)) {
                if ($health === 'good') {
                    $query->where(function($q) {
                        $q->whereNull('general_health_condition')
                          ->orWhere('general_health_condition', '')
                          ->orWhere('general_health_condition', 'like', '%good%')
                          ->orWhere('general_health_condition', 'like', '%excellent%')
                          ->orWhere('general_health_condition', 'like', '%fine%')
                          ->orWhere('general_health_condition', 'like', '%well%');
                    })
                    ->where(function($q) {
                        $q->where(function($q2) {
                            $q2->where('is_disabled', false)
                               ->orWhereNull('is_disabled');
                        })
                        ->where(function($q2) {
                            $q2->where('has_epilepsy', false)
                               ->orWhereNull('has_epilepsy');
                        })
                        ->where(function($q2) {
                            $q2->where('has_allergies', false)
                               ->orWhereNull('has_allergies');
                        })
                        ->where(function($q2) {
                            $q2->where('has_disability', false)
                               ->orWhereNull('has_disability');
                        })
                        ->where(function($q2) {
                            $q2->where('has_chronic_illness', false)
                               ->orWhereNull('has_chronic_illness');
                        });
                    });
                } elseif ($health === 'bad') {
                    $query->where(function($q) {
                        $q->where('is_disabled', true)
                          ->orWhere('has_epilepsy', true)
                          ->orWhere('has_allergies', true)
                          ->orWhere('has_disability', true)
                          ->orWhere('has_chronic_illness', true)
                          ->orWhere('general_health_condition', 'like', '%poor%')
                          ->orWhere('general_health_condition', 'like', '%bad%')
                          ->orWhere('general_health_condition', 'like', '%sick%')
                          ->orWhere('general_health_condition', 'like', '%ill%');
                    });
                }
            }

            $this->applyStudentSearchFilter($query, $request);

            $students = $query->orderBy('first_name')
                ->orderBy('last_name')
                ->get();

            $enrollmentMap = $this->resolveEnrollmentMapForStudentIDs(
                (int) $schoolID,
                $students->pluck('studentID')->all(),
                $academicYearIDs,
                $classID,
                $subclassID,
                $enrollmentStatus,
                $promotionStatus
            );

            $data = [];
            $data[] = ['Admission Number', 'Full Name', 'Gender', 'Class', 'Subclass', 'Enrollment Status', 'Promotion Status', 'Health', 'Parent Name', 'Parent Phone', 'Admission Date'];

            foreach ($students as $student) {
                $enrollment = $enrollmentMap->get($student->studentID);
                if ($enrollment) {
                    $className = $enrollment->classModel->class_name
                        ?? $enrollment->subclass->class->class_name
                        ?? 'N/A';
                    $subclassName = $enrollment->subclass->subclass_name ?? 'N/A';
                    $rowEnrollmentStatus = $enrollment->status ?: $enrollmentStatus;
                    $rowPromotionStatus = $enrollment->promotion_status ?: 'Pending';
                } else {
                    $className = $student->subclass && $student->subclass->class
                        ? $student->subclass->class->class_name
                        : 'N/A';
                    $subclassName = $student->subclass ? $student->subclass->subclass_name : 'N/A';
                    $rowEnrollmentStatus = $enrollmentStatus;
                    $rowPromotionStatus = '-';
                }
                $fullName = $student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name;
                $parentName = $student->parent
                    ? $student->parent->first_name . ' ' . ($student->parent->middle_name ? $student->parent->middle_name . ' ' : '') . $student->parent->last_name
                    : 'N/A';
                $parentPhone = $student->parent ? $student->parent->phone : 'N/A';

                // Determine health status
                $healthStatus = 'Good';
                if ($student->has_disability || $student->has_chronic_illness) {
                    $healthStatus = 'Bad';
                } elseif ($student->general_health_condition) {
                    $healthLower = strtolower($student->general_health_condition);
                    if (strpos($healthLower, 'poor') !== false ||
                        strpos($healthLower, 'bad') !== false ||
                        strpos($healthLower, 'sick') !== false ||
                        strpos($healthLower, 'ill') !== false) {
                        $healthStatus = 'Bad';
                    }
                }

                $data[] = [
                    $student->admission_number,
                    $fullName,
                    $student->gender,
                    $className,
                    $subclassName,
                    $rowEnrollmentStatus,
                    $rowPromotionStatus,
                    $healthStatus,
                    $parentName,
                    $parentPhone,
                    $student->admission_date ? $student->admission_date->format('Y-m-d') : 'N/A'
                ];
            }

            // Generate CSV file
            $filename = 'Students_Report_' . date('Y-m-d') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($data) {
                $file = fopen('php://output', 'w');
                foreach ($data as $row) {
                    fputcsv($file, $row);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            \Log::error('Error exporting students Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to export Excel: ' . $e->getMessage());
        }
    }

    public function get_student_details($studentID)
    {
        // Check read permission - Allow read_only, create, update, delete permissions for viewing
        $userType = Session::get('user_type');
        $canView = false;

        if ($userType === 'Admin') {
            $canView = true;
        } else {
            // Check if user has any student permission (read_only, create, update, delete)
            $canView = $this->hasPermission('student_read_only') ||
                      $this->hasPermission('student_create') ||
                      $this->hasPermission('student_update') ||
                      $this->hasPermission('student_delete') ||
                      $this->hasPermission('view_students'); // Legacy support
        }

        $schoolID = Session::get('schoolID');

        $student = Student::with(['subclass.class', 'parent', 'sponsor'])
            ->where('studentID', $studentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        // Class teacher of legacy subclass OR Active enrollment stream (header year)
        if (!$canView && $userType === 'Teacher') {
            $teacherID = Session::get('teacherID');
            if ($teacherID && $this->teacherOwnsStudentClass((int) $teacherID, $student, (int) $schoolID)) {
                $canView = true;
            }
        }

        if (!$canView) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view student details.',
            ], 403);
        }

        $studentImgPath = \App\Support\UserImageUrl::forGender($student->photo, $student->gender);

        // Helper function to safely format dates
        $formatDate = function($date) {
            if (!$date) return 'N/A';
            if (is_string($date)) {
                try {
                    return \Carbon\Carbon::parse($date)->format('d M Y');
                } catch (\Exception $e) {
                    return $date; // Return as-is if parsing fails
                }
            }
            if ($date instanceof \Carbon\Carbon || $date instanceof \DateTime) {
                return $date->format('d M Y');
            }
            return 'N/A';
        };

        // Enrollment for header-selected academic year (not legacy students.subclass alone)
        $yearService = app(SelectedAcademicYearService::class);
        $yearCtx = $yearService->headerContext((int) $schoolID);
        $selectedYearIDs = array_values(array_filter(array_map('intval', $yearCtx['selected_year_ids'] ?? [])));

        $selectedEnrollment = null;
        if (!empty($selectedYearIDs)) {
            $selectedEnrollment = StudentEnrollment::with(['academicYear', 'classModel', 'subclass'])
                ->where('studentID', $studentID)
                ->where('schoolID', $schoolID)
                ->whereIn('academic_yearID', $selectedYearIDs)
                ->orderByRaw("CASE WHEN status = 'Active' THEN 0 ELSE 1 END")
                ->orderByDesc('enrollmentID')
                ->first();
        }

        $enrollmentYearName = null;
        $enrollmentClassLabel = null;
        $enrollmentStatus = null;
        $promotionStatus = null;
        $enrollmentID = null;
        $enrollmentAcademicYearID = null;

        if ($selectedEnrollment) {
            $enrollmentID = (int) $selectedEnrollment->enrollmentID;
            $enrollmentAcademicYearID = (int) $selectedEnrollment->academic_yearID;
            $enrollmentStatus = $selectedEnrollment->status;
            $promotionStatus = $selectedEnrollment->promotion_status ?: 'Pending';
            $year = $selectedEnrollment->academicYear;
            $enrollmentYearName = $year
                ? ($year->year_name ?? $year->year ?? ('Year #' . $enrollmentAcademicYearID))
                : ('Year #' . $enrollmentAcademicYearID);
            $className = optional($selectedEnrollment->classModel)->class_name ?? '';
            $subName = optional($selectedEnrollment->subclass)->subclass_name ?? '';
            $enrollmentClassLabel = trim($className . ($subName !== '' ? ' ' . $subName : '')) ?: null;
        } elseif (!empty($selectedYearIDs)) {
            // Selected year exists but student has no enrollment row for it
            $enrollmentStatus = 'Not Enrolled';
            $promotionStatus = null;
            $selectedYear = $yearCtx['selected_year']
                ?? $yearCtx['selected_o_level_year']
                ?? $yearCtx['selected_a_level_year']
                ?? null;
            if ($selectedYear) {
                $enrollmentYearName = $selectedYear->year_name ?? $selectedYear->year ?? null;
                $enrollmentAcademicYearID = (int) ($selectedYear->academic_yearID ?? 0) ?: null;
            }
        }

        $legacyClass = $student->subclass && $student->subclass->class
            ? $student->subclass->class->class_name . ' ' . $student->subclass->subclass_name
            : 'N/A';

        return response()->json([
            'success' => true,
            'student' => [
                'studentID' => $student->studentID,
                'admission_number' => $student->admission_number,
                'first_name' => $student->first_name,
                'middle_name' => $student->middle_name,
                'last_name' => $student->last_name,
                'full_name' => $student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name,
                'gender' => $student->gender,
                'date_of_birth' => $formatDate($student->date_of_birth),
                'admission_date' => $formatDate($student->admission_date),
                'address' => $student->address ?? 'N/A',
                'photo' => $studentImgPath,
                'status' => $student->status,
                'class' => $enrollmentClassLabel ?: $legacyClass,
                'enrollmentID' => $enrollmentID,
                'enrollment_status' => $enrollmentStatus,
                'promotion_status' => $promotionStatus,
                'enrollment_year_name' => $enrollmentYearName,
                'enrollment_academic_yearID' => $enrollmentAcademicYearID,
                'selected_academic_yearIDs' => $selectedYearIDs,
                'birth_certificate_number' => $student->birth_certificate_number ?? 'N/A',
                'religion' => $student->religion ?? 'N/A',
                'nationality' => $student->nationality ?? 'N/A',
                'general_health_condition' => $student->general_health_condition ?? 'N/A',
                'has_disability' => $student->has_disability ?? false,
                'disability_details' => $student->disability_details ?? 'N/A',
                'has_chronic_illness' => $student->has_chronic_illness ?? false,
                'chronic_illness_details' => $student->chronic_illness_details ?? 'N/A',
                'immunization_details' => $student->immunization_details ?? 'N/A',
                'emergency_contact_name' => $student->emergency_contact_name ?? 'N/A',
                'emergency_contact_relationship' => $student->emergency_contact_relationship ?? 'N/A',
                'emergency_contact_phone' => $student->emergency_contact_phone ?? 'N/A',
                'parent' => $student->parent ? [
                    'parentID' => $student->parent->parentID,
                    'full_name' => $student->parent->first_name . ' ' . ($student->parent->middle_name ? $student->parent->middle_name . ' ' : '') . $student->parent->last_name,
                    'phone' => $student->parent->phone ?? 'N/A',
                    'email' => $student->parent->email ?? 'N/A',
                    'occupation' => $student->parent->occupation ?? 'N/A',
                    'relationship' => $student->parent->relationship_to_student ?? 'N/A',
                ] : null,
                'is_disabled' => $student->is_disabled ?? false,
                'has_epilepsy' => $student->has_epilepsy ?? false,
                'has_allergies' => $student->has_allergies ?? false,
                'allergies_details' => $student->allergies_details ?? null,
                'registering_officer_name' => $student->registering_officer_name ?? 'N/A',
                'registering_officer_title' => $student->registering_officer_title ?? 'N/A',
                'declaration_date' => $formatDate($student->declaration_date),
                'sponsor_id' => $student->sponsor_id,
                'sponsor_name' => $student->sponsor->sponsor_name ?? null,
                'sponsorship_percentage' => $student->sponsorship_percentage,
                'fingerprint_id' => $student->fingerprint_id,
                'sent_to_device' => (bool) ($student->sent_to_device ?? false),
                'device_sent_at' => $student->device_sent_at
                    ? (\Carbon\Carbon::parse($student->device_sent_at)->format('Y-m-d H:i:s'))
                    : null,
                'fingerprint_capture_count' => (int) ($student->fingerprint_capture_count ?? 0),
            ]
        ]);
    }

    /**
     * Test device connection (fast - single attempt, short timeout)
     */
    public function test_device_connection(Request $request)
    {
        $ip = $request->input('ip');
        $port = (int) $request->input('port', 4370);
        $password = $request->input('password', '0');
        $serverConfig = $this->resolveAppServerConfig($request);

        try {
            if ($socketsError = ZKTecoService::socketsExtensionMessage()) {
                return response()->json([
                    'success' => false,
                    'message' => $socketsError,
                    'server_config' => $serverConfig,
                ], 500);
            }

            set_time_limit(20);

            $validator = Validator::make($request->all(), [
                'ip' => 'required|ip',
                'port' => 'required|integer|min:1|max:65535',
                'password' => 'nullable|string|max:16',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid input: ' . $validator->errors()->first(),
                    'server_config' => $serverConfig,
                ], 422);
            }

            if (ZKTecoService::isLiveHostingLanDeviceMismatch($ip, $request->getHost())) {
                return response()->json([
                    'success' => false,
                    'message' => ZKTecoService::liveHostingDeviceMessage($ip, $port, $serverConfig),
                    'device_target' => ['ip' => $ip, 'port' => $port],
                    'server_config' => $serverConfig,
                    'hosting_mismatch' => true,
                ], 422);
            }

            Log::info("ZKTeco: Testing connection to device - IP: {$ip}, Port: {$port}, Comm Key: {$password}");

            $tcp = ZKTecoService::quickTcpCheck($ip, $port, 3);
            if (!$tcp['reachable']) {
                $tcpError = $tcp['error'] ?? 'No response';
                Log::warning("ZKTeco: TCP check failed for {$ip}:{$port} - {$tcpError}");

                $message = "Cannot reach fingerprint device at {$ip}:{$port}. {$tcpError}"
                    . '<br><br><strong>Fingerprint device (target):</strong> ' . $ip . ':' . $port
                    . '<br><strong>ShuleXpert server (this app):</strong> ' . $serverConfig['server_url'];

                if (ZKTecoService::isLiveHostingLanDeviceMismatch($ip, $request->getHost())) {
                    $message = ZKTecoService::liveHostingDeviceMessage($ip, $port, $serverConfig);
                } else {
                    $message .= '<br><br><em>Connection refused</em> means nothing answered on the device IP. '
                        . 'Check the device is ON, IP/port in <strong>Fingerprint Device Settings → Devices</strong> match the machine, '
                        . 'and the device is on the same network as ' . $serverConfig['server_ip'] . '.';
                }

                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'device_target' => ['ip' => $ip, 'port' => $port],
                    'server_config' => $serverConfig,
                    'hosting_mismatch' => ZKTecoService::isLiveHostingLanDeviceMismatch($ip, $request->getHost()),
                ], 500);
            }

            $zkteco = new ZKTecoService($ip, $port, $password, 8, false);

            try {
                $connected = $zkteco->connect(true);
            } catch (\Throwable $e) {
                Log::warning("ZKTeco: Handshake failed for {$ip}:{$port} - " . $e->getMessage());

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'device_target' => ['ip' => $ip, 'port' => $port],
                    'server_config' => $serverConfig,
                ], 500);
            }

            if (!$connected) {
                return response()->json([
                    'success' => false,
                    'message' => "Device at {$ip}:{$port} is reachable but ZKTeco handshake failed. "
                        . 'Check Comm Key on the device (System → Communication → Comm Key) matches the value saved here.',
                    'device_target' => ['ip' => $ip, 'port' => $port],
                    'server_config' => $serverConfig,
                ], 500);
            }

            $deviceInfo = [
                'ip' => $ip,
                'port' => $port,
                'serial_number' => null,
                'firmware_version' => null,
                'device_name' => null,
            ];

            try {
                $info = $zkteco->getDeviceInfo();
                if (is_array($info)) {
                    $deviceInfo['serial_number'] = $info['serial_number'] ?? null;
                    $deviceInfo['firmware_version'] = $info['version'] ?? null;
                    $deviceInfo['device_name'] = $info['device_name'] ?? null;
                }
            } catch (\Exception $e) {
                Log::warning('ZKTeco: Could not get device info: ' . $e->getMessage());
            } finally {
                $zkteco->disconnect();
            }

            Log::info("ZKTeco: Connection test successful - IP: {$ip}, Port: {$port}");

            return response()->json([
                'success' => true,
                'message' => 'Successfully connected to device',
                'connection_method' => 'ZKTeco TCP (registered device credentials)',
                'device_info' => $deviceInfo,
                'device_target' => ['ip' => $ip, 'port' => $port],
                'comm_key_info' => [
                    'working_comm_key' => $password === '' ? '0' : $password,
                    'note' => 'Connection used the Comm Key saved for this registered device.',
                ],
                'server_config' => $serverConfig,
            ]);
        } catch (\Throwable $e) {
            $message = $e->getMessage();
            if (stripos($message, 'Maximum execution time') !== false) {
                $message = "Connection test timed out for {$ip}:{$port}. "
                    . 'The device did not respond in time - check network, IP, port, and Comm Key.';
            }

            Log::error('ZKTeco Connection Test Error: ' . $message);

            return response()->json([
                'success' => false,
                'message' => 'Connection test failed: ' . $message,
                'device_target' => ['ip' => $ip, 'port' => $port],
                'server_config' => $serverConfig,
            ], 500);
        }
    }

    /**
     * Server URL/IP for Push SDK hints (from current request, e.g. http://192.168.100.70:8002).
     *
     * @return array{server_ip: string, server_port: string, server_url: string, push_sdk_url: string, push_sdk_data_url: string, instructions: array<int, string>}
     */
    private function resolveAppServerConfig(Request $request): array
    {
        $serverIP = env('APP_SERVER_IP');
        $serverPort = env('APP_SERVER_PORT');

        if (!$serverIP || !$serverPort) {
            $httpHost = $request->header('Host') ?: $request->server('HTTP_HOST');
            if (is_string($httpHost) && preg_match('/^(\[[^\]]+\]|[^:]+):(\d+)$/', $httpHost, $matches)) {
                $serverIP = $serverIP ?: $matches[1];
                $serverPort = $serverPort ?: $matches[2];
            } else {
                $parsed = parse_url($request->getSchemeAndHttpHost());
                $serverIP = $serverIP ?: ($parsed['host'] ?? $request->getHost());
                $serverPort = $serverPort ?: (string) ($parsed['port'] ?? $request->getPort() ?: 80);
            }
        } else {
            $serverPort = (string) $serverPort;
        }

        $scheme = $request->getScheme() ?: 'http';
        $serverUrl = $scheme . '://' . $serverIP;
        if (!in_array((int) $serverPort, [80, 443], true)) {
            $serverUrl .= ':' . $serverPort;
        }

        return [
            'server_ip' => $serverIP,
            'server_port' => $serverPort,
            'server_url' => $serverUrl,
            'push_sdk_url' => $serverUrl . '/iclock/getrequest',
            'push_sdk_data_url' => $serverUrl . '/iclock/cdata',
            'instructions' => [
                '1. On device: Main Menu → Comm (Communication) - NOT under System',
                '2. Open Cloud Server Setting (or Cloud Service Setup / Push Server)',
                '3. Enable Cloud Server / ADMS: ON',
                '4. Enable Domain Name: ON if using ' . ($scheme === 'https' ? 'HTTPS URL' : 'domain'),
                '5. Server Address: ' . $serverIP,
                '6. Server Port: ' . (in_array((int) $serverPort, [80, 443], true) ? $serverPort : $serverPort),
                '7. Path (if asked): /iclock/getrequest',
                '8. If Comm menu has no Cloud Server option, this device may need firmware with PUSH/ADMS - use LAN sync instead.',
            ],
        ];
    }

    /**
     * Retrieve users from device
     */
    public function retrieve_users_from_device(Request $request)
    {
        try {
            $ip = $request->input('ip', env('ZKTECO_IP', '192.168.1.108'));
            $port = $request->input('port', env('ZKTECO_PORT', 4370));
            $password = $request->input('password', env('ZKTECO_PASSWORD', 0));

            // Validate inputs
            $validator = Validator::make($request->all(), [
                'ip' => 'required|ip',
                'port' => 'required|integer|min:1|max:65535',
                'password' => 'nullable|string|max:8'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid input: ' . $validator->errors()->first()
                ], 422);
            }

            Log::info("ZKLib: Retrieving users from device - IP: {$ip}, Port: {$port}, Comm Key: {$password}");

            // Use ZKLib library to retrieve users from fingerprint device
            $zkLib = new ZKLib($ip, $port, $password);

            // Connect to device
            if (!$zkLib->connect()) {
                // Get detailed error information
                $lastError = socket_last_error();
                $errorString = socket_strerror($lastError);

                // Get recent log entries for more details
                $logFile = storage_path('logs/laravel.log');
                $recentLogs = [];
                if (file_exists($logFile)) {
                    $lines = file($logFile);
                    $recentLines = array_slice($lines, -20); // Last 20 lines
                    $recentLogs = array_filter($recentLines, function($line) {
                        return stripos($line, 'ZKLib') !== false ||
                               stripos($line, 'getUsers') !== false ||
                               stripos($line, 'GET_USER') !== false ||
                               stripos($line, 'USERTEMP_RRQ') !== false;
                    });
                }

                $errorMessage = 'Failed to connect to device. ';

                // Provide specific error message based on error code
                if ($lastError == 10054) { // Connection forcibly closed
                    $errorMessage .= 'Connection was closed by device. This usually means: ';
                    $errorMessage .= '1) Device requires authentication before GET_USER command, ';
                    $errorMessage .= '2) Comm Key may be incorrect, ';
                    $errorMessage .= '3) Device protocol mismatch. ';
                    $errorMessage .= 'Error Code: ' . $lastError . ' (' . $errorString . ')';
                } elseif ($lastError == 10061) { // Connection refused
                    $errorMessage .= 'Connection refused. Error Code: ' . $lastError . ' (' . $errorString . ')';
                } elseif ($lastError == 10060) { // Connection timeout
                    $errorMessage .= 'Connection timeout. Error Code: ' . $lastError . ' (' . $errorString . ')';
                } else {
                    $errorMessage .= 'Error Code: ' . $lastError . ' (' . $errorString . ')';
                }

                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                    'error_code' => $lastError,
                    'error_string' => $errorString,
                    'recent_logs' => array_values($recentLogs)
                ], 500);
            }

            // Retrieve users using ZKLib
            $users = $zkLib->getUsers();

            if ($users === false) {
                // Get detailed error information
                $lastError = socket_last_error();
                $errorString = socket_strerror($lastError);

                // Get recent log entries for more details
                $logFile = storage_path('logs/laravel.log');
                $recentLogs = [];
                if (file_exists($logFile)) {
                    $lines = file($logFile);
                    $recentLines = array_slice($lines, -20); // Last 20 lines
                    $recentLogs = array_filter($recentLines, function($line) {
                        return stripos($line, 'ZKLib') !== false ||
                               stripos($line, 'getUsers') !== false ||
                               stripos($line, 'GET_USER') !== false ||
                               stripos($line, 'USERTEMP_RRQ') !== false;
                    });
                }

                $errorMessage = 'Failed to retrieve users from device. ';

                // Provide specific error message based on error code
                if ($lastError == 10054) { // Connection forcibly closed
                    $errorMessage .= 'Connection was closed by device. This usually means: ';
                    $errorMessage .= '1) Device requires authentication before GET_USER command, ';
                    $errorMessage .= '2) Comm Key may be incorrect, ';
                    $errorMessage .= '3) Device protocol mismatch. ';
                    $errorMessage .= 'Error Code: ' . $lastError . ' (' . $errorString . ')';
                } elseif ($lastError == 10061) { // Connection refused
                    $errorMessage .= 'Connection refused. Error Code: ' . $lastError . ' (' . $errorString . ')';
                } elseif ($lastError == 10060) { // Connection timeout
                    $errorMessage .= 'Connection timeout. Error Code: ' . $lastError . ' (' . $errorString . ')';
                } else {
                    $errorMessage .= 'Error Code: ' . $lastError . ' (' . $errorString . ')';
                }

                $zkLib->disconnect();

                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                    'error_code' => $lastError,
                    'error_string' => $errorString,
                    'recent_logs' => array_values($recentLogs)
                ], 500);
            }

            $zkLib->disconnect();

            return response()->json([
                'success' => true,
                'message' => 'Successfully retrieved ' . count($users) . ' user(s) from device',
                'users' => $users,
                'count' => count($users)
            ], 200);

        } catch (\Exception $e) {
            Log::error('ZKLib Retrieve Users Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve users: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Register student to biometric device directly (not via API)
     *
     * @param string $fingerprintId The fingerprint ID
     * @param string $studentName The student's first name (uppercase)
     * @return array Response with success status and data
     */
    private function registerStudentToBiometricDevice($fingerprintId, $studentName)
    {
        try {
            // Direct registration to ZKTeco device using internal service
            $ip = config('zkteco.ip', '192.168.1.108');
            $port = (int) config('zkteco.port', 4370);

            Log::info("ZKTeco Direct: Attempting to register student to device", [
                'fingerprint_id' => $fingerprintId,
                'student_name'   => $studentName,
                'device_ip'      => $ip,
                'device_port'    => $port,
            ]);

            $zkteco = new \App\Services\ZKTecoService($ip, $port);

            // UID and UserID will both use fingerprintId (must be 1-65535)
            $uid = (int) $fingerprintId;
            $name = strtoupper($studentName);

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
                ],
            ];
        } catch (\Throwable $e) {
            Log::error("ZKTeco Direct: Exception during registration - " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
                'data'    => [],
            ];
        }
    }

    /**
     * Check fingerprint capture progress for a given fingerprint/enroll ID
     * Used by classMangement fingerprint modal to update progress in real-time
     */
    public function check_fingerprint_progress(Request $request)
    {
        $request->validate([
            'fingerprint_id' => 'required|integer',
        ]);

        $fingerprintId = (int) $request->input('fingerprint_id');

        try {
            $today = \Carbon\Carbon::today()->toDateString();

            // Read attendance DIRECT from device instead of DB
            $ip   = config('zkteco.ip', '192.168.100.108');
            $port = (int) config('zkteco.port', 4370);

            $zkteco = new \App\Services\ZKTecoService($ip, $port);

            if (!$zkteco->connect()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to connect to device while checking fingerprint progress',
                    'count'   => 0,
                    'today'   => $today,
                ], 200);
            }

            $allAttendance = $zkteco->getAttendance();
            $zkteco->disconnect();

            // Count how many punches today for this user_id (fingerprint/enroll ID)
            $count = 0;
            foreach ($allAttendance as $record) {
                if (!isset($record['user_id'], $record['record_time'])) {
                    continue;
                }
                if ((int)$record['user_id'] !== $fingerprintId) {
                    continue;
                }
                $recordDate = \Carbon\Carbon::parse($record['record_time'])->toDateString();
                if ($recordDate === $today) {
                    $count++;
                }
            }

            return response()->json([
                'success'        => true,
                'fingerprint_id' => $fingerprintId,
                'count'          => $count,
                'today'          => $today,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error checking fingerprint progress: ' . $e->getMessage(), [
                'fingerprint_id' => $fingerprintId,
                'trace'          => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to check fingerprint progress: ' . $e->getMessage(),
                'count'   => 0,
                'today'   => \Carbon\Carbon::today()->toDateString(),
            ], 500);
        }
    }

    /**
     * Get all subclasses with student statistics
     */
    public function getSubclassesWithStats()
    {
        try {
            // Check permission
            $userType = Session::get('user_type');
            $canView = false;

            if ($userType === 'Admin') {
                $canView = true;
            } else {
                $canView = $this->hasPermission('student_read_only') ||
                          $this->hasPermission('student_create') ||
                          $this->hasPermission('student_update') ||
                          $this->hasPermission('student_delete') ||
                          $this->hasPermission('view_students');
            }

            if (!$canView) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied'
                ], 403);
            }

            $schoolID = Session::get('schoolID');

            if (!$schoolID) {
                return response()->json([
                    'success' => false,
                    'message' => 'School ID not found in session'
                ], 401);
            }

            // Join with classes to filter by schoolID
            $subclasses = Subclass::join('classes', 'subclasses.classID', '=', 'classes.classID')
                ->where('classes.schoolID', $schoolID)
                ->select('subclasses.*')
                   ->with('class')
                ->get()
                ->map(function ($subclass) {
                    // Count students by gender
                    $maleCount = Student::where('subclassID', $subclass->subclassID)
                        ->where('gender', 'Male')
                        ->where('status', 'Active')
                        ->count();

                    $femaleCount = Student::where('subclassID', $subclass->subclassID)
                        ->where('gender', 'Female')
                        ->where('status', 'Active')
                        ->count();

                    $totalCount = $maleCount + $femaleCount;

                    return [
                        'subclassID' => $subclass->subclassID,
                        'subclass_name' => $subclass->subclass_name,
                        'classID' => optional($subclass->class)->classID,
                        'class_name' => optional($subclass->class)->class_name ?? 'N/A',
                        'total_students' => $totalCount,
                        'male_count' => $maleCount,
                        'female_count' => $femaleCount
                    ];
                })
                ->sortBy('class_name');

            return response()->json([
                'success' => true,
                'subclasses' => $subclasses->values()->toArray(),
                'debug' => [
                    'schoolID' => $schoolID,
                    'count' => $subclasses->count()
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('getSubclassesWithStats Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'trace' => $e->getFile() . ':' . $e->getLine()
            ], 500);
        }
    }

    /**
     * Enrollment history for student details modal (from student_enrollments).
     */
    public function get_student_enrollment_history($studentID)
    {
        $schoolID = Session::get('schoolID');

        $student = Student::where('studentID', $studentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        $moveService = app(StudentMoveService::class);

        $enrollments = StudentEnrollment::with([
                'academicYear',
                'classModel',
                'subclass.combie',
            ])
            ->where('studentID', $studentID)
            ->where('schoolID', $schoolID)
            ->orderByDesc('enrollmentID')
            ->get();

        $yearsMap = [];
        $rows = [];

        foreach ($enrollments as $enrollment) {
            $year = $enrollment->academicYear;
            $yearId = (int) $enrollment->academic_yearID;
            $yearName = $year
                ? ($year->year_name ?? $year->year ?? ('Year #' . $yearId))
                : ('Year #' . $yearId);

            if (!isset($yearsMap[$yearId])) {
                $yearsMap[$yearId] = [
                    'academic_yearID' => $yearId,
                    'year' => $year ? ($year->year ?? $yearName) : $yearName,
                    'year_name' => $yearName,
                    'status' => $year ? ($year->status ?? null) : null,
                    'is_current' => $year && strcasecmp((string) ($year->status ?? ''), 'Active') === 0,
                ];
            }

            $combieLabel = null;
            if ($enrollment->subclass && $enrollment->subclass->combie) {
                $combieLabel = $moveService->formatCombieLabel($enrollment->subclass->combie);
            }

            $joinedDate = $enrollment->joined_date
                ? \Carbon\Carbon::parse($enrollment->joined_date)->startOfDay()
                : ($enrollment->created_at
                    ? \Carbon\Carbon::parse($enrollment->created_at)->startOfDay()
                    : null);

            $leftDate = $enrollment->left_date
                ? \Carbon\Carbon::parse($enrollment->left_date)->startOfDay()
                : null;

            // Active / no left_date → duration up to today
            $endForDuration = $leftDate ?: now()->startOfDay();
            $durationMonths = null;
            $durationLabel = null;
            if ($joinedDate) {
                // Inclusive month span (same calendar month = 1)
                $durationMonths = max(1, (int) $joinedDate->diffInMonths($endForDuration) + 1);
                if (!$leftDate && strcasecmp((string) $enrollment->status, 'Active') === 0) {
                    $durationLabel = $durationMonths . ' ' . ($durationMonths === 1 ? 'month' : 'months') . ' (ongoing)';
                } else {
                    $durationLabel = $durationMonths . ' ' . ($durationMonths === 1 ? 'month' : 'months');
                }
            }

            $leftLabel = 'Left';
            $statusLower = strtolower((string) ($enrollment->status ?? ''));
            if (in_array($statusLower, ['completed'], true)) {
                $leftLabel = 'Completed';
            } elseif (in_array($statusLower, ['transferred'], true)) {
                $leftLabel = 'Transferred';
            } elseif (in_array($statusLower, ['dropped'], true)) {
                $leftLabel = 'Dropped';
            } elseif (in_array($statusLower, ['cancelled'], true)) {
                $leftLabel = 'Cancelled';
            }

            $rows[] = [
                'enrollmentID' => (int) $enrollment->enrollmentID,
                'academic_yearID' => $yearId,
                'year_name' => $yearName,
                'classID' => (int) $enrollment->classID,
                'class_name' => optional($enrollment->classModel)->class_name ?? 'Unknown class',
                'subclassID' => (int) $enrollment->subclassID,
                'subclass_name' => optional($enrollment->subclass)->subclass_name ?? 'Unknown subclass',
                'combie' => $combieLabel,
                'status' => $enrollment->status,
                'promotion_status' => $enrollment->promotion_status,
                'promotion_status_label' => StudentEnrollment::promotionStatusLabel($enrollment->promotion_status),
                'joined_date' => $joinedDate ? $joinedDate->format('Y-m-d') : null,
                'joined_date_display' => $joinedDate ? $joinedDate->format('d M Y') : null,
                'left_date' => $leftDate ? $leftDate->format('Y-m-d') : null,
                'left_date_display' => $leftDate ? $leftDate->format('d M Y') : null,
                'left_date_label' => $leftLabel,
                'duration_months' => $durationMonths,
                'duration_label' => $durationLabel,
                'roll_number' => $enrollment->roll_number,
            ];
        }

        $years = collect($yearsMap)
            ->sortByDesc(function ($y) {
                return $y['year'] ?? $y['year_name'] ?? '';
            })
            ->values()
            ->all();

        $selectedYearIDs = [];
        try {
            $selectedYearIDs = array_values(array_filter(array_map(
                'intval',
                app(SelectedAcademicYearService::class)->selectedYearIds((int) $schoolID)
            )));
        } catch (\Throwable $e) {
            $selectedYearIDs = [];
        }

        // Prefer header-selected year that this student actually has enrollments in
        $defaultYearId = 'all';
        $enrollmentYearIds = array_map('intval', array_column($rows, 'academic_yearID'));
        foreach ($selectedYearIDs as $sid) {
            if (in_array((int) $sid, $enrollmentYearIds, true)) {
                $defaultYearId = (int) $sid;
                break;
            }
        }
        if ($defaultYearId === 'all' && count($selectedYearIDs) === 1) {
            $defaultYearId = (int) $selectedYearIDs[0];
        }

        return response()->json([
            'success' => true,
            'years' => $years,
            'enrollments' => $rows,
            'selected_academic_yearIDs' => $selectedYearIDs,
            'default_academic_yearID' => $defaultYearId,
        ]);
    }

    /**
     * Get academic years for a student
     */
    public function get_student_academic_years($studentID)
    {
        $schoolID = Session::get('schoolID');

        $student = Student::where('studentID', $studentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        // Get active academic year
        $activeYear = DB::table('academic_years')
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->first();

        // If student is graduated, all years should be closed/past
        // Otherwise, get all years but default to active year
        if ($student->status === 'Graduated') {
            // For graduated students, get all years they were enrolled in
            $enrolledYears = DB::table('student_class_history')
                ->where('studentID', $studentID)
                ->distinct()
                ->pluck('academic_yearID');

            $academicYears = DB::table('academic_years')
                ->where('schoolID', $schoolID)
                ->whereIn('academic_yearID', $enrolledYears)
                ->orderBy('year', 'desc')
                ->get();
        } else {
            // For active students, get all years but default to active year
            $academicYears = DB::table('academic_years')
                ->where('schoolID', $schoolID)
                ->orderBy('year', 'desc')
                ->get();
        }

        $years = $academicYears->map(function($year) use ($activeYear, $student) {
            // For graduated students, all years are considered closed
            $isActive = false;
            if ($student->status !== 'Graduated' && $activeYear && $activeYear->academic_yearID == $year->academic_yearID) {
                $isActive = true;
            }

            return [
                'academic_yearID' => $year->academic_yearID,
                'year' => $year->year,
                'year_name' => $year->year_name ?? $year->year,
                'status' => $student->status === 'Graduated' ? 'Closed' : $year->status,
                'is_active' => $isActive
            ];
        });

        return response()->json([
            'success' => true,
            'years' => $years->values()->toArray()
        ]);
    }

    /**
     * Get student classes for a specific academic year
     */
    public function get_student_classes_for_year(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $yearStatus = $request->input('year_status');

        $schoolID = Session::get('schoolID');

        $classes = [];

        if ($yearStatus === 'Closed') {
            // Get from history
            $classHistory = DB::table('student_class_history')
                ->where('studentID', $studentID)
                ->where('academic_yearID', $academicYearID)
                ->get();

            $uniqueClasses = [];
            foreach ($classHistory as $history) {
                $classHistoryData = DB::table('classes_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('original_classID', $history->classID)
                    ->first();

                if ($classHistoryData && !isset($uniqueClasses[$classHistoryData->original_classID])) {
                    $uniqueClasses[$classHistoryData->original_classID] = [
                        'class_id' => $classHistoryData->original_classID,
                        'class_name' => $classHistoryData->class_name
                    ];
                }
            }
            $classes = array_values($uniqueClasses);
        } else {
            // Prefer enrollment-first roster (students.subclassID is often null)
            $placement = $this->resolveStudentPlacementForYear((int) $studentID, (int) $academicYearID, $yearStatus);
            if (!empty($placement['class_id'])) {
                $classes[] = [
                    'class_id' => $placement['class_id'],
                    'class_name' => $placement['class_name'],
                ];
            }
        }

        return response()->json([
            'success' => true,
            'classes' => $classes
        ]);
    }

    /**
     * Get student subclasses for a specific class in an academic year
     */
    public function get_student_subclasses_for_class(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $classID = $request->input('class_id');
        $yearStatus = $request->input('year_status');

        $subclasses = [];

        if ($yearStatus === 'Closed') {
            // Get from history
            $subclassHistory = DB::table('student_class_history')
                ->where('studentID', $studentID)
                ->where('academic_yearID', $academicYearID)
                ->where('classID', $classID)
                ->get();

            foreach ($subclassHistory as $history) {
                $subclassHistoryData = DB::table('subclasses_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('original_subclassID', $history->subclassID)
                    ->where('original_classID', $classID)
                    ->first();

                if ($subclassHistoryData) {
                    $subclasses[] = [
                        'subclass_id' => $subclassHistoryData->original_subclassID,
                        'subclass_name' => $subclassHistoryData->subclass_name
                    ];
                }
            }
        } else {
            $placement = $this->resolveStudentPlacementForYear((int) $studentID, (int) $academicYearID, $yearStatus);
            if (!empty($placement['subclass_id']) && (int) $placement['class_id'] === (int) $classID) {
                $subclasses[] = [
                    'subclass_id' => $placement['subclass_id'],
                    'subclass_name' => $placement['subclass_name'],
                ];
            }
        }

        return response()->json([
            'success' => true,
            'subclasses' => $subclasses
        ]);
    }

    /**
     * Resolve class/stream for a student in a year (enrollment-first, then students.subclassID).
     *
     * @return array{class_id:?int,class_name:?string,subclass_id:?int,subclass_name:?string,enrollmentID:?int}
     */
    private function resolveStudentPlacementForYear(int $studentID, int $academicYearID, ?string $yearStatus = null): array
    {
        $empty = [
            'class_id' => null,
            'class_name' => null,
            'subclass_id' => null,
            'subclass_name' => null,
            'enrollmentID' => null,
        ];

        if ($studentID <= 0) {
            return $empty;
        }

        if ($yearStatus === 'Closed' && $academicYearID > 0) {
            $history = DB::table('student_class_history')
                ->where('studentID', $studentID)
                ->where('academic_yearID', $academicYearID)
                ->orderByDesc('historyID')
                ->first();
            if ($history) {
                $className = DB::table('classes_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('original_classID', $history->classID)
                    ->value('class_name');
                $subclassName = DB::table('subclasses_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('original_subclassID', $history->subclassID)
                    ->value('subclass_name');

                return [
                    'class_id' => isset($history->classID) ? (int) $history->classID : null,
                    'class_name' => $className,
                    'subclass_id' => isset($history->subclassID) ? (int) $history->subclassID : null,
                    'subclass_name' => $subclassName,
                    'enrollmentID' => null,
                ];
            }
        }

        $enrollmentQuery = DB::table('student_enrollments')
            ->where('studentID', $studentID);
        if ($academicYearID > 0) {
            $enrollmentQuery->where('academic_yearID', $academicYearID);
        }
        $enrollment = $enrollmentQuery
            ->orderByRaw("CASE status WHEN 'Active' THEN 0 WHEN 'Completed' THEN 1 ELSE 2 END")
            ->orderByDesc('enrollmentID')
            ->first();

        if ($enrollment && !empty($enrollment->subclassID)) {
            $subclass = DB::table('subclasses as sc')
                ->join('classes as c', 'c.classID', '=', 'sc.classID')
                ->where('sc.subclassID', $enrollment->subclassID)
                ->select('sc.subclassID', 'sc.subclass_name', 'c.classID', 'c.class_name')
                ->first();
            if ($subclass) {
                return [
                    'class_id' => (int) $subclass->classID,
                    'class_name' => $subclass->class_name,
                    'subclass_id' => (int) $subclass->subclassID,
                    'subclass_name' => $subclass->subclass_name,
                    'enrollmentID' => (int) ($enrollment->enrollmentID ?? 0) ?: null,
                ];
            }
        }

        $student = Student::with(['subclass.class'])->where('studentID', $studentID)->first();
        if ($student && $student->subclass && $student->subclass->class) {
            return [
                'class_id' => (int) $student->subclass->class->classID,
                'class_name' => $student->subclass->class->class_name,
                'subclass_id' => (int) $student->subclass->subclassID,
                'subclass_name' => $student->subclass->subclass_name,
                'enrollmentID' => null,
            ];
        }

        return $empty;
    }

    /**
     * Get terms for a student in an academic year
     */
    public function get_student_terms_for_year(Request $request)
    {
        try {
            $studentID = $request->input('student_id');
            $academicYearID = $request->input('academic_year_id');
            $yearStatus = $request->input('year_status');

            if (!$studentID || !$academicYearID) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing required parameters'
                ], 400);
            }

            // Get terms from both examinations and results (to catch all terms student has data for)
            $terms = [];
            $uniqueTerms = [];

            // Get terms from examinations
            if ($yearStatus === 'Closed') {
                $examTerms = DB::table('examinations_history')
                    ->where('academic_yearID', $academicYearID)
                    ->distinct()
                    ->pluck('term')
                    ->filter(function($term) {
                        return !empty($term);
                    })
                    ->toArray();

                // Also get terms from results_history by getting exam IDs first
                $resultExamIDs = DB::table('results_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('studentID', $studentID)
                    ->distinct()
                    ->pluck('original_examID')
                    ->toArray();

                if (!empty($resultExamIDs)) {
                    $resultTerms = DB::table('examinations_history')
                        ->where('academic_yearID', $academicYearID)
                        ->whereIn('original_examID', $resultExamIDs)
                        ->distinct()
                        ->pluck('term')
                        ->filter(function($term) {
                            return !empty($term);
                        })
                        ->toArray();
                } else {
                    $resultTerms = [];
                }
            } else {
                // For active year, get from current tables
                // First get the academic year to get the year value
                $academicYear = DB::table('academic_years')
                    ->where('academic_yearID', $academicYearID)
                    ->first();

                if (!$academicYear) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Academic year not found'
                    ], 404);
                }

                $yearValue = $academicYear->year;

                // Examinations table uses 'year' column, not 'academic_yearID'
                $examTerms = DB::table('examinations')
                    ->where('year', $yearValue)
                    ->where('schoolID', Session::get('schoolID'))
                    ->distinct()
                    ->pluck('term')
                    ->filter(function($term) {
                        return !empty($term);
                    })
                    ->toArray();

                // Also get terms from results
                // Results table doesn't have academic_yearID, so we need to join with examinations
                // and match by year with academic_years
                $resultExamIDs = DB::table('results')
                    ->join('examinations', 'results.examID', '=', 'examinations.examID')
                    ->where('examinations.year', $yearValue)
                    ->where('examinations.schoolID', Session::get('schoolID'))
                    ->where('results.studentID', $studentID)
                    ->where('results.status', 'allowed')
                    ->distinct()
                    ->pluck('results.examID')
                    ->toArray();

                if (!empty($resultExamIDs)) {
                    $resultTerms = DB::table('examinations')
                        ->where('year', $yearValue)
                        ->where('schoolID', Session::get('schoolID'))
                        ->whereIn('examID', $resultExamIDs)
                        ->distinct()
                        ->pluck('term')
                        ->filter(function($term) {
                            return !empty($term);
                        })
                        ->toArray();
                } else {
                    $resultTerms = [];
                }
            }

            // Combine and get unique terms
            $allTerms = array_unique(array_merge($examTerms, $resultTerms));

            $termMap = [
                'first_term' => 'First Term',
                'second_term' => 'Second Term',
                'third_term' => 'Third Term'
            ];

            foreach ($allTerms as $term) {
                if ($term && isset($termMap[$term]) && !isset($uniqueTerms[$term])) {
                    $uniqueTerms[$term] = true;
                    $terms[] = [
                        'term' => $term,
                        'term_name' => $termMap[$term]
                    ];
                }
            }

            // Sort terms in order: first_term, second_term, third_term
            usort($terms, function($a, $b) {
                $order = ['first_term' => 1, 'second_term' => 2, 'third_term' => 3];
                return ($order[$a['term']] ?? 999) - ($order[$b['term']] ?? 999);
            });

            return response()->json([
                'success' => true,
                'terms' => $terms
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading terms: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get exams for a specific term
     */
    public function get_exams_for_term(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $term = $request->input('term');
        $yearStatus = $request->input('year_status');

        $exams = [];

        if ($yearStatus === 'Closed') {
            $examData = DB::table('examinations_history')
                ->where('academic_yearID', $academicYearID)
                ->where('term', $term)
                ->get();
        } else {
            $examData = DB::table('examinations')
                ->where('academic_yearID', $academicYearID)
                ->where('term', $term)
                ->get();
        }

        foreach ($examData as $exam) {
            $exams[] = [
                'exam_id' => $yearStatus === 'Closed' ? $exam->original_examID : $exam->examID,
                'exam_name' => $exam->exam_name ?? 'Exam'
            ];
        }

        return response()->json([
            'success' => true,
            'exams' => $exams
        ]);
    }

    /**
     * Get student exam results with position
     */
    public function get_student_exam_results(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $term = $request->input('term');
        $examID = $request->input('exam_id');
        $yearStatus = $request->input('year_status');
        $schoolID = Session::get('schoolID');

        $results = [];

        // Get student and class info
        $student = Student::where('studentID', $studentID)->first();
        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        $placement = $this->resolveStudentPlacementForYear((int) $studentID, (int) $academicYearID, $yearStatus);
        $classID = $placement['class_id'] ?? null;

        if ($yearStatus === 'Closed') {
            $resultData = DB::table('results_history')
                ->where('academic_yearID', $academicYearID)
                ->where('studentID', $studentID)
                ->where('original_examID', $examID)
                ->get();
        } else {
            // Live `results` has no academic_yearID — scope by examID (+ optional enrollmentID).
            $resultQuery = DB::table('results')
                ->where('studentID', $studentID)
                ->where('examID', $examID)
                ->where('status', 'allowed');
            if (!empty($placement['enrollmentID']) && \Illuminate\Support\Facades\Schema::hasColumn('results', 'enrollmentID')) {
                $resultQuery->where(function ($q) use ($placement) {
                    $q->where('enrollmentID', $placement['enrollmentID'])
                        ->orWhereNull('enrollmentID');
                });
            }
            $resultData = $resultQuery->get();
        }

        foreach ($resultData as $result) {
            // Get subject name
            $subjectName = 'N/A';

            if ($yearStatus === 'Closed') {
                // For closed years, get from history tables
                $classSubjectID = $result->original_class_subjectID ?? null;
                if ($classSubjectID) {
                    // Try to get from class_subjects_history if it exists, otherwise from class_subjects
                    $subject = DB::table('class_subjects')
                        ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
                        ->where('class_subjects.class_subjectID', $classSubjectID)
                        ->select('school_subjects.subject_name')
                        ->first();

                    if ($subject) {
                        $subjectName = $subject->subject_name;
                    } else {
                        // Try from history if available
                        $subjectHistory = DB::table('class_subjects_history')
                            ->join('school_subjects', 'class_subjects_history.subjectID', '=', 'school_subjects.subjectID')
                            ->where('class_subjects_history.original_class_subjectID', $classSubjectID)
                            ->where('class_subjects_history.academic_yearID', $academicYearID)
                            ->select('school_subjects.subject_name')
                            ->first();

                        if ($subjectHistory) {
                            $subjectName = $subjectHistory->subject_name;
                        }
                    }
                }
            } else {
                // For active years, get from current tables
                $classSubjectID = $result->class_subjectID ?? null;
                if ($classSubjectID) {
                    $subject = DB::table('class_subjects')
                        ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
                        ->where('class_subjects.class_subjectID', $classSubjectID)
                        ->select('school_subjects.subject_name')
                        ->first();

                    if ($subject) {
                        $subjectName = $subject->subject_name;
                    }
                }
            }

            $results[] = [
                'subject_name' => $subjectName,
                'marks' => $result->marks ?? 0,
                'grade' => $result->grade ?? 'N/A',
                'remark' => $result->remark ?? ''
            ];
        }

        // Calculate position in class for this exam
        $position = null;
        $totalStudents = 0;
        if ($classID) {
            // Get all students in the same class
            $classStudents = [];
            if ($yearStatus === 'Closed') {
                $classStudentIDs = DB::table('student_class_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('classID', $classID)
                    ->pluck('studentID')
                    ->toArray();
            } else {
                $classStudentIDs = DB::table('student_enrollments')
                    ->join('subclasses', 'student_enrollments.subclassID', '=', 'subclasses.subclassID')
                    ->where('student_enrollments.academic_yearID', $academicYearID)
                    ->where('student_enrollments.status', 'Active')
                    ->where('subclasses.classID', $classID)
                    ->pluck('student_enrollments.studentID')
                    ->unique()
                    ->values()
                    ->toArray();

                if (empty($classStudentIDs)) {
                    $classStudentIDs = DB::table('students')
                        ->join('subclasses', 'students.subclassID', '=', 'subclasses.subclassID')
                        ->where('subclasses.classID', $classID)
                        ->where('students.schoolID', $schoolID)
                        ->where('students.status', 'Active')
                        ->pluck('students.studentID')
                        ->toArray();
                }
            }

            // Calculate average for each student in this exam
            $studentAverages = [];
            foreach ($classStudentIDs as $classStudentID) {
                $studentTotalMarks = 0;
                $studentSubjectCount = 0;

                if ($yearStatus === 'Closed') {
                    $studentResults = DB::table('results_history')
                        ->where('academic_yearID', $academicYearID)
                        ->where('studentID', $classStudentID)
                        ->where('original_examID', $examID)
                        ->whereNotNull('marks')
                        ->get();
                } else {
                    $studentResults = DB::table('results')
                        ->where('studentID', $classStudentID)
                        ->where('examID', $examID)
                        ->whereNotNull('marks')
                        ->where('status', 'allowed')
                        ->get();
                }

                foreach ($studentResults as $studentResult) {
                    if ($studentResult->marks !== null && $studentResult->marks !== '') {
                        $studentTotalMarks += (float)$studentResult->marks;
                        $studentSubjectCount++;
                    }
                }

                if ($studentSubjectCount > 0) {
                    $studentAverage = $studentTotalMarks / $studentSubjectCount;
                    $studentAverages[] = [
                        'studentID' => $classStudentID,
                        'average' => $studentAverage
                    ];
                }
            }

            // Sort by average (descending)
            usort($studentAverages, function($a, $b) {
                return $b['average'] <=> $a['average'];
            });

            // Find position (handle ties)
            $currentPos = 1;
            $prevAverage = null;
            foreach ($studentAverages as $studentAvg) {
                $currentAverage = $studentAvg['average'];

                if ($prevAverage !== null && abs($currentAverage - $prevAverage) > 0.01) {
                    $currentPos++;
                }

                if ($studentAvg['studentID'] == $studentID) {
                    $position = $currentPos;
                    break;
                }

                $prevAverage = $currentAverage;
            }

            $totalStudents = count($studentAverages);
        }

        return response()->json([
            'success' => true,
            'results' => $results,
            'position' => $position,
            'total_students' => $totalStudents
        ]);
    }

    /**
     * Get student term report (average of all exams in term) - Same logic as ResultManagementController
     */
    public function get_student_term_report(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $term = $request->input('term');
        $yearStatus = $request->input('year_status');
        $schoolID = Session::get('schoolID');

        // Get school type
        $school = DB::table('schools')->where('schoolID', $schoolID)->first();
        $schoolType = $school->school_type ?? 'Secondary';

        // Get student and class info
        $student = Student::where('studentID', $studentID)->first();
        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        // Get academic year info
        $academicYear = DB::table('academic_years')
            ->where('academic_yearID', $academicYearID)
            ->where('schoolID', $schoolID)
            ->first();

        $studentName = trim(($student->first_name ?? '') . ' ' . ($student->middle_name ?? '') . ' ' . ($student->last_name ?? ''));
        $yearName = $academicYear->year_name ?? $academicYear->year ?? 'N/A';

        $placement = $this->resolveStudentPlacementForYear((int) $studentID, (int) $academicYearID, $yearStatus);
        $className = (string) ($placement['class_name'] ?? '');
        $classID = $placement['class_id'] ?? null;

        // Get all exams for this term
        if ($yearStatus === 'Closed') {
            $exams = DB::table('examinations_history')
                ->where('academic_yearID', $academicYearID)
                ->where('term', $term)
                ->orderBy('start_date')
                ->get();
        } else {
            $exams = DB::table('examinations')
                ->where('academic_yearID', $academicYearID)
                ->where('term', $term)
                ->where('approval_status', 'Approved')
                ->orderBy('start_date')
                ->get();
        }

        if ($exams->isEmpty()) {
            return response()->json([
                'success' => true,
                'report' => [],
                'overall_average' => 0,
                'overall_grade' => 'N/A',
                'division' => null
            ]);
        }

        $examIDs = $yearStatus === 'Closed'
            ? $exams->pluck('original_examID')->toArray()
            : $exams->pluck('examID')->toArray();

        // Get all results for this student in all exams of this term
        $allExamResults = [];
        $totalMarksAllExams = 0;
        $totalSubjectCount = 0;
        $allSubjectPoints = [];
        $subjectData = []; // Store subject data with all exam marks
        $subjectExamMarks = []; // Store marks per subject per exam

        foreach ($exams as $exam) {
            $examID = $yearStatus === 'Closed' ? $exam->original_examID : $exam->examID;

            if ($yearStatus === 'Closed') {
                $examResults = DB::table('results_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('studentID', $studentID)
                    ->where('original_examID', $examID)
                    ->whereNotNull('marks')
                    ->get();
            } else {
                $examResults = DB::table('results')
                    ->where('studentID', $studentID)
                    ->where('examID', $examID)
                    ->whereNotNull('marks')
                    ->where('status', 'allowed')
                    ->get();
            }

            if ($examResults->isEmpty()) {
                continue;
            }

            $examTotalMarks = 0;
            $examSubjectCount = 0;

            foreach ($examResults as $result) {
                $classSubjectID = $yearStatus === 'Closed' ? ($result->original_class_subjectID ?? null) : ($result->class_subjectID ?? null);

                if ($classSubjectID && $result->marks !== null && $result->marks !== '') {
                    $marks = (float)$result->marks;
                    $examTotalMarks += $marks;
                    $examSubjectCount++;

                    // Get subject name
                    $subject = DB::table('class_subjects')
                        ->join('school_subjects', 'class_subjects.subjectID', '=', 'school_subjects.subjectID')
                        ->where('class_subjects.class_subjectID', $classSubjectID)
                        ->select('school_subjects.subject_name')
                        ->first();

                    $subjectName = $subject->subject_name ?? 'N/A';

                    // Store subject data
                    if (!isset($subjectData[$subjectName])) {
                        $subjectData[$subjectName] = [
                            'marks' => [],
                            'grades' => []
                        ];
                        $subjectExamMarks[$subjectName] = [];
                    }
                    $subjectData[$subjectName]['marks'][] = $marks;

                    // Store marks per exam for this subject (only store once per exam per subject)
                    $examName = $exam->exam_name ?? 'N/A';
                    if (!isset($subjectExamMarks[$subjectName][$examName])) {
                        $gradeResult = $this->getGradeFromDefinition($marks, $classID);
                        $subjectExamMarks[$subjectName][$examName] = [
                            'marks' => $marks,
                            'grade' => $gradeResult['grade'] ?? 'N/A'
                        ];
                    }

                    // Calculate grade points for this subject mark
                    $gradePoints = $this->calculateGradePointsForTermReport($marks, $schoolType, $className, $classID);
                    if ($gradePoints['points'] !== null) {
                        $allSubjectPoints[] = $gradePoints['points'];
                    }
                }
            }

            if ($examSubjectCount > 0) {
                $examAverage = $examTotalMarks / $examSubjectCount;
                $examAverageRounded = round($examAverage); // Approximate (no decimal)

                // Calculate grade for this exam based on average
                $examGrade = null;
                if ($classID && $examAverageRounded > 0) {
                    $gradeResult = $this->getGradeFromDefinition($examAverageRounded, $classID);
                    $examGrade = $gradeResult['grade'];
                } else {
                    // Fallback
                    if ($examAverageRounded >= 75) $examGrade = 'A';
                    elseif ($examAverageRounded >= 65) $examGrade = 'B';
                    elseif ($examAverageRounded >= 45) $examGrade = 'C';
                    elseif ($examAverageRounded >= 30) $examGrade = 'D';
                    else $examGrade = 'F';
                }

                $allExamResults[] = [
                    'exam' => $exam,
                    'exam_name' => $exam->exam_name ?? 'N/A',
                    'total_marks' => $examTotalMarks,
                    'subject_count' => $examSubjectCount,
                    'average' => $examAverageRounded, // Approximate
                    'grade' => $examGrade,
                ];
                $totalMarksAllExams += $examTotalMarks;
                $totalSubjectCount += $examSubjectCount;
            }
        }

        if (empty($allExamResults)) {
            return response()->json([
                'success' => true,
                'report' => [],
                'overall_average' => 0,
                'overall_grade' => 'N/A',
                'division' => null
            ]);
        }

        // Calculate overall average as average of exam averages (for report view)
        $examAveragesSum = 0;
        foreach ($allExamResults as $examResult) {
            $examAveragesSum += $examResult['average'];
        }
        $overallAverage = count($allExamResults) > 0 ? round($examAveragesSum / count($allExamResults)) : 0; // Approximate

        // Calculate total points for division
        $totalPoints = 0;
        $classNameLower = strtolower(preg_replace('/[\s\-]+/', '_', $className));
        if ($schoolType === 'Secondary' && in_array($classNameLower, ['form_one', 'form_two', 'form_three', 'form_four'])) {
            // O-Level: Use 7 best subjects (lowest points = best performance)
            if (count($allSubjectPoints) > 0) {
                sort($allSubjectPoints); // Sort ascending (lowest first = best)
                $bestSeven = array_slice($allSubjectPoints, 0, min(7, count($allSubjectPoints)));
                $totalPoints = array_sum($bestSeven);
            }
        } elseif ($schoolType === 'Secondary' && in_array($classNameLower, ['form_five', 'form_six'])) {
            // A-Level: Use 3 best principal subjects (highest points)
            if (count($allSubjectPoints) > 0) {
                rsort($allSubjectPoints); // Sort descending (highest first)
                $bestThree = array_slice($allSubjectPoints, 0, min(3, count($allSubjectPoints)));
                $totalPoints = array_sum($bestThree);
            }
        }

        // Calculate overall grade based on overall average
        $overallGrade = null;
        if ($classID && $overallAverage > 0) {
            $gradeResult = $this->getGradeFromDefinition($overallAverage, $classID);
            $overallGrade = $gradeResult['grade'];
        } else {
            // Fallback
            if ($overallAverage >= 75) $overallGrade = 'A';
            elseif ($overallAverage >= 65) $overallGrade = 'B';
            elseif ($overallAverage >= 45) $overallGrade = 'C';
            elseif ($overallAverage >= 30) $overallGrade = 'D';
            else $overallGrade = 'F';
        }

        // Calculate division for Secondary using points
        $gradeDivision = $this->calculateGradeDivision($totalMarksAllExams, $overallAverage, $totalSubjectCount, $schoolType, $className, $totalPoints, $classID);

        // Build examinations array for display
        $examinations = [];
        foreach ($allExamResults as $examResult) {
            $examinations[] = [
                'exam_name' => $examResult['exam_name'],
                'average' => $examResult['average'], // Already rounded
                'grade' => $examResult['grade']
            ];
        }

        // Build subject report with marks per exam
        $report = [];
        foreach ($subjectData as $subjectName => $data) {
            $averageMarks = count($data['marks']) > 0 ? array_sum($data['marks']) / count($data['marks']) : 0;
            $averageMarksRounded = round($averageMarks); // Approximate

            // Calculate grade for this subject's average
            $subjectGrade = null;
            if ($classID && $averageMarksRounded > 0) {
                $gradeResult = $this->getGradeFromDefinition($averageMarksRounded, $classID);
                $subjectGrade = $gradeResult['grade'];
            } else {
                // Fallback
                if ($averageMarksRounded >= 75) $subjectGrade = 'A';
                elseif ($averageMarksRounded >= 65) $subjectGrade = 'B';
                elseif ($averageMarksRounded >= 45) $subjectGrade = 'C';
                elseif ($averageMarksRounded >= 30) $subjectGrade = 'D';
                else $subjectGrade = 'F';
            }

            // Get marks per exam for this subject
            $examMarks = [];
            if (isset($subjectExamMarks[$subjectName])) {
                foreach ($allExamResults as $examResult) {
                    $examName = $examResult['exam_name'];
                    if (isset($subjectExamMarks[$subjectName][$examName])) {
                        $markData = $subjectExamMarks[$subjectName][$examName];
                        $examMarks[$examName] = [
                            'marks' => round($markData['marks']), // Approximate
                            'grade' => $markData['grade']
                        ];
                    } else {
                        $examMarks[$examName] = null; // No marks for this exam
                    }
                }
            }

            $report[] = [
                'subject_name' => $subjectName,
                'average' => $averageMarksRounded, // Approximate
                'grade' => $subjectGrade ?? 'N/A',
                'exam_marks' => $examMarks
            ];
        }

        // Sort by subject name
        usort($report, function($a, $b) {
            return strcmp($a['subject_name'], $b['subject_name']);
        });

        // Get position (calculate from class)
        $position = null;
        $totalStudents = 0;
        if ($classID) {
            // Get all students in the same class for this academic year
            $classStudents = [];
            if ($yearStatus === 'Closed') {
                $classStudentIDs = DB::table('student_class_history')
                    ->where('academic_yearID', $academicYearID)
                    ->where('classID', $classID)
                    ->pluck('studentID')
                    ->toArray();
            } else {
                $classStudentIDs = DB::table('students')
                    ->join('subclasses', 'students.subclassID', '=', 'subclasses.subclassID')
                    ->where('subclasses.classID', $classID)
                    ->where('students.schoolID', $schoolID)
                    ->where('students.status', 'Active')
                    ->pluck('students.studentID')
                    ->toArray();
            }

            // Calculate overall average for each student
            $studentAverages = [];
            foreach ($classStudentIDs as $classStudentID) {
                // Get all exam results for this student in this term
                $studentExamAverages = [];
                foreach ($exams as $exam) {
                    $examID = $yearStatus === 'Closed' ? $exam->original_examID : $exam->examID;

                    if ($yearStatus === 'Closed') {
                        $studentResults = DB::table('results_history')
                            ->where('academic_yearID', $academicYearID)
                            ->where('studentID', $classStudentID)
                            ->where('original_examID', $examID)
                            ->whereNotNull('marks')
                            ->get();
                    } else {
                        $studentResults = DB::table('results')
                            ->where('academic_yearID', $academicYearID)
                            ->where('studentID', $classStudentID)
                            ->where('examID', $examID)
                            ->whereNotNull('marks')
                            ->where('status', 'allowed')
                            ->get();
                    }

                    if ($studentResults->count() > 0) {
                        $examTotal = 0;
                        foreach ($studentResults as $result) {
                            $examTotal += (float)$result->marks;
                        }
                        $examAvg = round($examTotal / $studentResults->count());
                        $studentExamAverages[] = $examAvg;
                    }
                }

                if (count($studentExamAverages) > 0) {
                    $studentOverallAvg = round(array_sum($studentExamAverages) / count($studentExamAverages));
                    $studentAverages[] = [
                        'studentID' => $classStudentID,
                        'average' => $studentOverallAvg
                    ];
                }
            }

            // Sort by average (descending)
            usort($studentAverages, function($a, $b) {
                return $b['average'] <=> $a['average'];
            });

            // Find position
            $currentPos = 1;
            $prevAverage = null;
            foreach ($studentAverages as $studentAvg) {
                $currentAverage = $studentAvg['average'];

                if ($prevAverage !== null && abs($currentAverage - $prevAverage) > 0.01) {
                    $currentPos++;
                }

                if ($studentAvg['studentID'] == $studentID) {
                    $position = $currentPos;
                    break;
                }

                $prevAverage = $currentAverage;
            }

            $totalStudents = count($studentAverages);
        }

        return response()->json([
            'success' => true,
            'report' => $report,
            'examinations' => $examinations,
            'overall_average' => $overallAverage, // Already rounded
            'overall_grade' => $overallGrade ?? 'N/A',
            'division' => $gradeDivision['division'] ?? null,
            'total_points' => $totalPoints,
            'exam_count' => count($allExamResults),
            'student_name' => $studentName,
            'term' => ucfirst(str_replace('_', ' ', $term)),
            'year' => $yearName,
            'position' => $position,
            'total_students' => $totalStudents
        ]);
    }

    /**
     * Calculate grade points for term report (same as ResultManagementController)
     */
    private function calculateGradePointsForTermReport($marks, $schoolType, $className, $classID = null)
    {
        if ($marks === null || $marks === '') {
            return ['grade' => null, 'points' => null];
        }

        // If classID is provided, use grade_definitions table
        if ($classID) {
            return $this->getGradeFromDefinition($marks, $classID);
        }

        // Fallback to old logic
        $marksNum = (float)$marks;
        $classNameLower = strtolower(preg_replace('/[\s\-]+/', '_', $className));

        if ($schoolType === 'Secondary') {
            if (in_array($classNameLower, ['form_one', 'form_two', 'form_three', 'form_four'])) {
                // O-Level
                if ($marksNum >= 75 && $marksNum <= 100) return ['grade' => 'A', 'points' => 1];
                elseif ($marksNum >= 65 && $marksNum <= 74) return ['grade' => 'B', 'points' => 2];
                elseif ($marksNum >= 45 && $marksNum <= 64) return ['grade' => 'C', 'points' => 3];
                elseif ($marksNum >= 30 && $marksNum <= 44) return ['grade' => 'D', 'points' => 4];
                else return ['grade' => 'F', 'points' => 5];
            } elseif (in_array($classNameLower, ['form_five', 'form_six'])) {
                // A-Level
                if ($marksNum >= 80) return ['grade' => 'A', 'points' => 5];
                elseif ($marksNum >= 70) return ['grade' => 'B', 'points' => 4];
                elseif ($marksNum >= 60) return ['grade' => 'C', 'points' => 3];
                elseif ($marksNum >= 50) return ['grade' => 'D', 'points' => 2];
                elseif ($marksNum >= 40) return ['grade' => 'E', 'points' => 1];
                else return ['grade' => 'S/F', 'points' => 0];
            }
        }

        return ['grade' => null, 'points' => null];
    }

    /**
     * Get grade from grade_definitions table (same as ResultManagementController)
     */
    private function getGradeFromDefinition($marks, $classID)
    {
        if ($marks === null || $marks === '' || !$classID) {
            return ['grade' => null, 'points' => null];
        }

        $marksNum = (float)$marks;
        $gradeDefinition = DB::table('grade_definitions')
            ->where('classID', $classID)
            ->where('first', '<=', $marksNum)
            ->where('last', '>=', $marksNum)
            ->first();

        if (!$gradeDefinition) {
            return ['grade' => null, 'points' => null];
        }

        $grade = $gradeDefinition->grade;
        $points = null;

        // Calculate points based on grade
        $class = DB::table('classes')->where('classID', $classID)->first();
        $className = $class->class_name ?? '';
        $classNameLower = strtolower(preg_replace('/[\s\-]+/', '_', $className));

        if (in_array($classNameLower, ['form_one', 'form_two', 'form_three', 'form_four'])) {
            $pointsMap = ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'F' => 5];
            $points = $pointsMap[$grade] ?? 5;
        } elseif (in_array($classNameLower, ['form_five', 'form_six'])) {
            $pointsMap = ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1, 'S/F' => 0];
            $points = $pointsMap[$grade] ?? 0;
        }

        return ['grade' => $grade, 'points' => $points];
    }

    /**
     * Calculate grade or division (same as ResultManagementController)
     */
    private function calculateGradeDivision($totalMarks, $averageMarks, $subjectCount, $schoolType, $className, $totalPoints = 0, $classID = null)
    {
        $classNameLower = strtolower(preg_replace('/[\s\-]+/', '_', $className));

        if ($schoolType === 'Secondary' && in_array($classNameLower, ['form_one', 'form_two', 'form_three', 'form_four'])) {
            // O-Level
            if ($totalPoints >= 7 && $totalPoints <= 17) {
                return ['grade' => null, 'division' => 'I.' . $totalPoints];
            } elseif ($totalPoints >= 18 && $totalPoints <= 21) {
                return ['grade' => null, 'division' => 'II.' . $totalPoints];
            } elseif ($totalPoints >= 22 && $totalPoints <= 25) {
                return ['grade' => null, 'division' => 'III.' . $totalPoints];
            } elseif ($totalPoints >= 26 && $totalPoints <= 33) {
                return ['grade' => null, 'division' => 'IV.' . $totalPoints];
            } else {
                return ['grade' => null, 'division' => '0.' . $totalPoints];
            }
        } elseif ($schoolType === 'Secondary' && in_array($classNameLower, ['form_five', 'form_six'])) {
            // A-Level: I 3-9, II 10-12, III 13-17, IV 18-19, 0 from 20
            if ($totalPoints >= 3 && $totalPoints <= 9) {
                return ['grade' => null, 'division' => 'I.' . $totalPoints];
            } elseif ($totalPoints >= 10 && $totalPoints <= 12) {
                return ['grade' => null, 'division' => 'II.' . $totalPoints];
            } elseif ($totalPoints >= 13 && $totalPoints <= 17) {
                return ['grade' => null, 'division' => 'III.' . $totalPoints];
            } elseif ($totalPoints >= 18 && $totalPoints <= 19) {
                return ['grade' => null, 'division' => 'IV.' . $totalPoints];
            } else {
                return ['grade' => null, 'division' => '0.' . $totalPoints];
            }
        } else {
            // Primary or Secondary without division
            if ($classID && $averageMarks !== null && $averageMarks !== '') {
                $gradeResult = $this->getGradeFromDefinition($averageMarks, $classID);
                return ['grade' => $gradeResult['grade'], 'division' => null];
            }

            // Fallback
            if ($averageMarks >= 75) return ['grade' => 'A', 'division' => null];
            elseif ($averageMarks >= 65) return ['grade' => 'B', 'division' => null];
            elseif ($averageMarks >= 45) return ['grade' => 'C', 'division' => null];
            elseif ($averageMarks >= 30) return ['grade' => 'D', 'division' => null];
            else return ['grade' => 'F', 'division' => null];
        }
    }

    /**
     * Get student attendance
     */
    public function get_student_attendance(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $month = $request->input('month');
        $yearStatus = $request->input('year_status');

        $attendance = [];

        if ($yearStatus === 'Closed') {
            $query = DB::table('attendances_history')
                ->where('academic_yearID', $academicYearID)
                ->where('studentID', $studentID);
        } else {
            // The live `attendances` table has no academic_yearID column (only attendances_history does).
            // Filter by the academic year's date range instead.
            $query = DB::table('attendances')->where('studentID', $studentID);
            if (\Illuminate\Support\Facades\Schema::hasColumn('attendances', 'academic_yearID')) {
                $query->where('academic_yearID', $academicYearID);
            } elseif ($academicYearID) {
                $year = DB::table('academic_years')->where('academic_yearID', $academicYearID)->first();
                if ($year) {
                    $query->whereBetween('attendance_date', [$year->start_date, $year->end_date]);
                }
            }
        }

        if ($fromDate && $toDate) {
            $query->whereBetween('attendance_date', [$fromDate, $toDate]);
        } elseif ($month) {
            $query->whereYear('attendance_date', date('Y', strtotime($month . '-01')))
                  ->whereMonth('attendance_date', date('m', strtotime($month . '-01')));
        }

        $attendanceData = $query->orderBy('attendance_date', 'desc')->get();

        foreach ($attendanceData as $record) {
            $attendance[] = [
                'date' => $record->attendance_date,
                'status' => $record->status,
                'check_in' => $record->check_in_time ?? 'N/A',
                'check_out' => $record->check_out_time ?? 'N/A',
                'remark' => $record->remark ?? ''
            ];
        }

        return response()->json([
            'success' => true,
            'attendance' => $attendance
        ]);
    }

    /**
     * Export student results PDF
     */
    public function export_student_results_pdf(Request $request)
    {
        // Implementation for PDF export
        return response()->json(['success' => false, 'message' => 'Not implemented yet']);
    }

    /**
     * Export student attendance PDF
     */
    public function export_student_attendance_pdf(Request $request)
    {
        // Implementation for PDF export
        return response()->json(['success' => false, 'message' => 'Not implemented yet']);
    }

    /**
     * Export student attendance Excel
     */
    public function export_student_attendance_excel(Request $request)
    {
        // Implementation for Excel export
        return response()->json(['success' => false, 'message' => 'Not implemented yet']);
    }

    /**
     * Get student payments for academic year
     */
    public function get_student_payments_for_year(Request $request)
    {
        try {
            $studentID = $request->input('student_id');
            $academicYearID = $request->input('academic_year_id');
            $yearStatus = $request->input('year_status');

            if (!$studentID || !$academicYearID) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing required parameters'
                ], 400);
            }

            if ($yearStatus === 'Closed') {
                // For closed years, get from payments_history
                $payments = DB::table('payments_history')
                    ->where('studentID', $studentID)
                    ->where('academic_yearID', $academicYearID)
                    ->orderBy('payment_date', 'desc')
                    ->get();

                $paymentsData = [];
                foreach ($payments as $payment) {
                    // Map fee_type: 'Tuition Fees' -> 'School Fee', 'Other Fees' -> 'Other Contribution'
                    $feeTypeDisplay = 'N/A';
                    if ($payment->fee_type === 'Tuition Fees') {
                        $feeTypeDisplay = 'School Fee';
                    } elseif ($payment->fee_type === 'Other Fees') {
                        $feeTypeDisplay = 'Other Contribution';
                    }

                    $paymentsData[] = [
                        'date' => $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : 'N/A',
                        'control_number' => $payment->control_number ?? 'N/A',
                        'fee_type' => $feeTypeDisplay,
                        'amount' => number_format($payment->amount_paid ?? 0, 0),
                        'payment_method' => 'N/A', // payments_history doesn't have payment_method
                        'receipt_number' => $payment->payment_reference ?? 'N/A'
                    ];
                }
            } else {
                // For active years, get payment_records joined with payments
                $payments = DB::table('payment_records')
                    ->join('payments', 'payment_records.paymentID', '=', 'payments.paymentID')
                    ->where('payments.studentID', $studentID)
                    ->where('payments.academic_yearID', $academicYearID)
                    ->select(
                        'payment_records.payment_date',
                        'payment_records.paid_amount',
                        'payment_records.payment_source',
                        'payment_records.reference_number',
                        'payments.control_number',
                        'payments.fee_type'
                    )
                    ->orderBy('payment_records.payment_date', 'desc')
                    ->get();

                $paymentsData = [];
                foreach ($payments as $payment) {
                    // Map fee_type: 'Tuition Fees' -> 'School Fee', 'Other Fees' -> 'Other Contribution'
                    $feeTypeDisplay = 'N/A';
                    if ($payment->fee_type === 'Tuition Fees') {
                        $feeTypeDisplay = 'School Fee';
                    } elseif ($payment->fee_type === 'Other Fees') {
                        $feeTypeDisplay = 'Other Contribution';
                    }

                    $paymentsData[] = [
                        'date' => $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : 'N/A',
                        'control_number' => $payment->control_number ?? 'N/A',
                        'fee_type' => $feeTypeDisplay,
                        'amount' => number_format($payment->paid_amount ?? 0, 0),
                        'payment_method' => $payment->payment_source ?? 'N/A',
                        'receipt_number' => $payment->reference_number ?? 'N/A'
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'payments' => $paymentsData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading payments: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get student debts for academic year
     */
    public function get_student_debts_for_year(Request $request)
    {
        try {
            $studentID = $request->input('student_id');
            $academicYearID = $request->input('academic_year_id');
            $yearStatus = $request->input('year_status');
            $schoolID = Session::get('schoolID');

            if (!$studentID || !$academicYearID) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing required parameters'
                ], 400);
            }

            // Get the selected academic year to get its year value
            $selectedYear = DB::table('academic_years')
                ->where('academic_yearID', $academicYearID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$selectedYear) {
                return response()->json([
                    'success' => false,
                    'message' => 'Academic year not found'
                ], 404);
            }

            $selectedYearValue = $selectedYear->year;

            // Get all closed academic years up to and including the selected year
            $closedYears = DB::table('academic_years')
                ->where('schoolID', $schoolID)
                ->where('status', 'Closed')
                ->where('year', '<=', $selectedYearValue)
                ->orderBy('year', 'asc')
                ->get();

            // Also include current year if it's active
            if ($yearStatus === 'Active') {
                $activeYear = DB::table('academic_years')
                    ->where('schoolID', $schoolID)
                    ->where('status', 'Active')
                    ->where('academic_yearID', $academicYearID)
                    ->first();

                if ($activeYear) {
                    $closedYears->push($activeYear);
                }
            }

            $debtsData = [];
            $totalDebt = 0;

            // Calculate cumulative debt from all years up to selected year
            foreach ($closedYears as $year) {
                if ($year->status === 'Closed') {
                    $payments = DB::table('payments_history')
                        ->where('studentID', $studentID)
                        ->where('academic_yearID', $year->academic_yearID)
                        ->get();
                } else {
                    // For active year, get from current payments table
                    $payments = DB::table('payments')
                        ->where('studentID', $studentID)
                        ->where('academic_yearID', $year->academic_yearID)
                        ->get();
                }

                foreach ($payments as $payment) {
                    $requiredAmount = $payment->amount_required ?? 0;
                    $paidAmount = $payment->amount_paid ?? 0;
                    $outstanding = $requiredAmount - $paidAmount;

                    if ($outstanding > 0) {
                        // Group by fee_type and accumulate
                        $feeType = $payment->fee_type ?? 'N/A';
                        if (!isset($debtsData[$feeType])) {
                            $debtsData[$feeType] = [
                                'fee_type' => $feeType,
                                'required_amount' => 0,
                                'paid_amount' => 0,
                                'outstanding' => 0
                            ];
                        }

                        $debtsData[$feeType]['required_amount'] += $requiredAmount;
                        $debtsData[$feeType]['paid_amount'] += $paidAmount;
                        $debtsData[$feeType]['outstanding'] += $outstanding;
                        $totalDebt += $outstanding;
                    }
                }
            }

            // Format the debts data and map fee types
            $formattedDebts = [];
            foreach ($debtsData as $debt) {
                // Map fee_type: 'Tuition Fees' -> 'School Fee', 'Other Fees' -> 'Other Contribution'
                $feeTypeDisplay = $debt['fee_type'];
                if ($debt['fee_type'] === 'Tuition Fees') {
                    $feeTypeDisplay = 'School Fee';
                } elseif ($debt['fee_type'] === 'Other Fees') {
                    $feeTypeDisplay = 'Other Contribution';
                }

                $formattedDebts[] = [
                    'fee_type' => $feeTypeDisplay,
                    'required_amount' => number_format($debt['required_amount'], 0),
                    'paid_amount' => number_format($debt['paid_amount'], 0),
                    'outstanding' => number_format($debt['outstanding'], 0)
                ];
            }

            // Get library records (books not returned) for this student
            // Only get books from this school
            $libraryRecords = DB::table('book_borrows')
                ->join('books', 'book_borrows.bookID', '=', 'books.bookID')
                ->leftJoin('school_subjects', 'books.subjectID', '=', 'school_subjects.subjectID')
                ->leftJoin('classes', 'books.classID', '=', 'classes.classID')
                ->where('book_borrows.studentID', $studentID)
                ->where('books.schoolID', $schoolID)
                ->where(function($query) {
                    $query->where('book_borrows.status', 'borrowed')
                          ->orWhereNull('book_borrows.return_date');
                })
                ->select(
                    'book_borrows.borrow_date',
                    'books.book_title',
                    'school_subjects.subject_name',
                    'classes.class_name'
                )
                ->orderBy('book_borrows.borrow_date', 'desc')
                ->get();

            $libraryData = [];
            foreach ($libraryRecords as $record) {
                $libraryData[] = [
                    'borrow_date' => $record->borrow_date ? \Carbon\Carbon::parse($record->borrow_date)->format('d M Y') : 'N/A',
                    'book_title' => $record->book_title ?? 'N/A',
                    'subject_name' => $record->subject_name ?? 'N/A',
                    'class_name' => $record->class_name ?? 'N/A'
                ];
            }

            return response()->json([
                'success' => true,
                'debts' => $formattedDebts,
                'total_debt' => number_format($totalDebt, 0),
                'library_records' => $libraryData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading debts: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get student library records for academic year
     */
    public function get_student_library_for_year(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $yearStatus = $request->input('year_status');

        if ($yearStatus === 'Closed') {
            $libraryRecords = DB::table('library_transactions_history')
                ->where('studentID', $studentID)
                ->where('academic_yearID', $academicYearID)
                ->orderBy('borrowed_date', 'desc')
                ->get();
        } else {
            $libraryRecords = DB::table('library_transactions')
                ->where('studentID', $studentID)
                ->where('academic_yearID', $academicYearID)
                ->orderBy('borrowed_date', 'desc')
                ->get();
        }

        $libraryData = [];
        foreach ($libraryRecords as $record) {
            $libraryData[] = [
                'book_title' => $record->book_title ?? 'N/A',
                'borrowed_date' => $record->borrowed_date ? \Carbon\Carbon::parse($record->borrowed_date)->format('d M Y') : 'N/A',
                'return_date' => $record->return_date ? \Carbon\Carbon::parse($record->return_date)->format('d M Y') : 'Pending',
                'status' => $record->return_date ? 'Returned' : 'Borrowed',
                'fine' => number_format($record->fine ?? 0, 0)
            ];
        }

        return response()->json([
            'success' => true,
            'library_records' => $libraryData
        ]);
    }

    /**
     * Get student fees for academic year
     */
    public function get_student_fees_for_year(Request $request)
    {
        $studentID = $request->input('student_id');
        $academicYearID = $request->input('academic_year_id');
        $yearStatus = $request->input('year_status');

        // Get payments for this student and year
        if ($yearStatus === 'Closed') {
            $payments = DB::table('payments_history')
                ->where('studentID', $studentID)
                ->where('academic_yearID', $academicYearID)
                ->get();
        } else {
            $payments = DB::table('payments')
                ->where('studentID', $studentID)
                ->where('academic_yearID', $academicYearID)
                ->get();
        }

        $feesData = [];
        foreach ($payments as $payment) {
            $requiredAmount = $payment->amount_required ?? 0;
            $paidAmount = $payment->amount_paid ?? 0;
            $balance = $requiredAmount - $paidAmount;

            $status = 'Pending';
            if ($paidAmount >= $requiredAmount) {
                $status = 'Paid';
            } elseif ($paidAmount > 0) {
                $status = 'Partial';
            }

            $feesData[] = [
                'fee_type' => $payment->fee_type ?? 'N/A',
                'control_number' => $payment->control_number ?? 'N/A',
                'required_amount' => number_format($requiredAmount, 0),
                'paid_amount' => number_format($paidAmount, 0),
                'balance' => number_format($balance, 0),
                'status' => $status
            ];
        }

        return response()->json([
            'success' => true,
            'fees' => $feesData
        ]);
    }

    /**
     * Show Student Identity Cards
     */
    public function studentIdCards(Request $request, $classID = null)
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) return redirect()->route('login');

        $classes = ClassModel::where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->orderBy('class_name', 'asc')
            ->get();

        $rawClassID = $classID ?? $request->input('classID');
        $selectedClassID = $rawClassID ? $this->decryptRouteParam($rawClassID) : null;
        $selectedSubclassID = $request->input('subclassID');
        $encryptedClassID = $selectedClassID ? $this->encryptRouteParam($selectedClassID) : null;

        $students = collect();
        $subclasses = collect();
        $school = School::find($schoolID);
        $idCardTotal = 0;
        $idCardPageSize = 9;

        if ($selectedClassID) {
            $subclasses = Subclass::where('classID', $selectedClassID)
                ->where('status', 'Active')
                ->get();

            $studentIDs = $this->idCardStudentIds(
                (int) $schoolID,
                (int) $selectedClassID,
                $selectedSubclassID
            );
            $idCardTotal = count($studentIDs);
            $students = $this->idCardStudentsSlice(
                (int) $schoolID,
                $studentIDs,
                0,
                $idCardPageSize
            );
        }

        return view('Admin.student_identity_card', compact(
            'students',
            'classes',
            'subclasses',
            'selectedClassID',
            'selectedSubclassID',
            'encryptedClassID',
            'school',
            'idCardTotal',
            'idCardPageSize'
        ));
    }

    public function studentIdCardsPage(Request $request)
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'error' => 'Session expired'], 401);
        }

        $classID = $request->input('classID')
            ? $this->decryptRouteParam($request->input('classID'))
            : null;
        $subclassID = $request->input('subclassID');
        $offset = max(0, (int) $request->input('offset', 0));
        $limit = 9;

        $studentIDs = $this->idCardStudentIds((int) $schoolID, $classID, $subclassID);
        $total = count($studentIDs);
        $students = $this->idCardStudentsSlice((int) $schoolID, $studentIDs, $offset, $limit);
        $html = view('Admin.partials.student_id_card_batch', [
            'students' => $students,
        ])->render();

        $next = $offset + $students->count();

        return response()->json([
            'success' => true,
            'html' => $html,
            'next' => $next,
            'total' => $total,
            'hasMore' => $next < $total,
        ]);
    }

    /**
     * Download Student ID Card(s) as PDF
     */
    public function downloadStudentIdCard(Request $request, $id = null)
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) return redirect()->route('login');

        try {
            @set_time_limit(0);
            @ini_set('max_execution_time', '0');
            @ini_set('memory_limit', '1024M');
        } catch (\Throwable $e) {
            // ignore
        }

        try {
        $students = collect();
        $school = School::find($schoolID);

        if ($id === 'all') {
            $classID = $request->input('classID')
                ? $this->decryptRouteParam($request->input('classID'))
                : null;
            $subclassID = $request->input('subclassID');
            $studentIDs = $this->idCardStudentIds((int) $schoolID, $classID, $subclassID);
            $total = count($studentIDs);

            if ($request->boolean('count')) {
                return response()->json([
                    'success' => true,
                    'total' => $total,
                ]);
            }

            $offset = max(0, (int) $request->input('offset', 0));
            $limit = (int) $request->input('limit', 20);
            if ($limit < 1) {
                $limit = 20;
            }
            if ($limit > 20) {
                $limit = 20;
            }

            $students = $this->idCardStudentsSlice((int) $schoolID, $studentIDs, $offset, $limit);
            $part = (int) floor($offset / $limit) + 1;
            $parts = max(1, (int) ceil($total / $limit));
            $filename = 'Student_ID_Cards_part_' . $part . '_of_' . $parts . '_' . date('Y-m-d') . '.pdf';
        } else {
            $studentID = $this->decryptRouteParam($id);
            $student = Student::where('studentID', $studentID)
                ->where('schoolID', $schoolID)
                ->with(['subclass.class', 'school', 'currentEnrollment.subclass.class', 'currentEnrollment.classModel'])
                ->firstOrFail();
            $students->push($this->enrichStudentIdCardData($student));
            $filename = 'ID_Card_' . str_replace(' ', '_', $student->first_name . '_' . $student->last_name) . '.pdf';
        }

        $primaryColor = $request->input('primaryColor', '#940000');
        $secondaryColor = $request->input('secondaryColor', '#ffffff');

        $pdf = Pdf::loadView('Admin.student_id_card_pdf', compact('students', 'primaryColor', 'secondaryColor', 'school'))
            ->setOptions([
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => true,
                'chroot' => $this->idCardPdfChroot(),
                'defaultFont' => 'Helvetica',
                'dpi' => 96,
            ])
            ->setPaper([0, 0, 242.65, 153.07], 'landscape');

        return $pdf->download($filename);
        } catch (\Throwable $e) {
            \Log::error('Student ID card PDF failed: ' . $e->getMessage(), [
                'id' => $id,
            ]);
            return response()->json([
                'success' => false,
                'error' => 'Could not generate this ID card file. Try again.',
            ], 500);
        }
    }

    private function idCardStudentIds(int $schoolID, $classID, $subclassID): array
    {
        $enrollmentService = app(StudentEnrollmentService::class);

        if ($subclassID) {
            return $enrollmentService->studentIDsInSubclass((int) $subclassID, $schoolID, 'Active');
        }
        if ($classID) {
            return $enrollmentService->studentIDsInClass((int) $classID, $schoolID, 'Active');
        }

        return $enrollmentService
            ->activeEnrollments($schoolID)
            ->pluck('studentID')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    private function idCardStudentsSlice(int $schoolID, array $studentIDs, int $offset, int $limit)
    {
        if ($studentIDs === [] || $limit < 1) {
            return collect();
        }

        $pageIds = Student::where('schoolID', $schoolID)
            ->whereIn('studentID', $studentIDs)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->skip($offset)
            ->take($limit)
            ->pluck('studentID');

        if ($pageIds->isEmpty()) {
            return collect();
        }

        $order = array_flip($pageIds->map(fn ($id) => (int) $id)->all());

        return Student::where('schoolID', $schoolID)
            ->whereIn('studentID', $pageIds)
            ->with(['subclass.class', 'school', 'currentEnrollment.subclass.class', 'currentEnrollment.classModel'])
            ->get()
            ->sortBy(fn ($student) => $order[(int) $student->studentID] ?? 0)
            ->values()
            ->map(fn ($student) => $this->enrichStudentIdCardData($student));
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $columns = [
            // Parent Info
            'Parent First Name', 'Parent Middle Name', 'Parent Last Name', 'Parent Phone (e.g. 255712345678)', 'Parent Gender (Male/Female)', 'Parent Occupation', 'Parent Email', 'Parent Address',

            // Student Info
            'Student First Name*', 'Student Middle Name', 'Student Last Name*', 'Student Gender (Male/Female)*',
            'Student DOB (YYYY-MM-DD)', 'Admission Number', 'Admission Date (YYYY-MM-DD)',
            'Class Subclass ID*', 'Religion', 'Nationality', 'Birth Certificate No', 'Student Address',

            // Sponsorship
            'Payment Type (Own/Sponsor)', 'Sponsor ID', 'Sponsorship Percentage',

            // Health Info
            'General Health Condition', 'Is Disabled (Yes/No)', 'Disability Details', 'Has Chronic Illness (Yes/No)', 'Chronic Illness Details', 'Has Epilepsy (Yes/No)', 'Has Allergies (Yes/No)', 'Allergies Details', 'Immunization Details',

            // Emergency Contact
            'Emergency Name', 'Emergency Relationship', 'Emergency Phone',

            // Registration Details
            'Declaration Date (YYYY-MM-DD)', 'Registering Officer Name', 'Registering Officer Title'
        ];

        $colIndexNum = 1;
        foreach ($columns as $column) {
            $colString = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndexNum);
            $sheet->setCellValue($colString . '1', $column);
            $sheet->getStyle($colString . '1')->getFont()->setBold(true);
            $sheet->getColumnDimension($colString)->setAutoSize(true);
            $colIndexNum++;
        }

        $schoolID = Session::get('schoolID');
        $subclasses = Subclass::with('class')->whereHas('class', function($q) use ($schoolID) {
            $q->where('schoolID', $schoolID);
        })->get();

        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Valid Subclasses');
        $sheet2->setCellValue('A1', 'Subclass ID');
        $sheet2->setCellValue('B1', 'Class Name');
        $sheet2->setCellValue('C1', 'Subclass Name');
        $sheet2->getStyle('A1:C1')->getFont()->setBold(true);

        $row = 2;
        foreach ($subclasses as $subclass) {
            $sheet2->setCellValue('A' . $row, $subclass->subclassID);
            $sheet2->setCellValue('B' . $row, $subclass->class->class_name ?? '');
            $sheet2->setCellValue('C' . $row, $subclass->subclass_name ?? '');
            $row++;
        }
        $sheet2->getColumnDimension('A')->setAutoSize(true);
        $sheet2->getColumnDimension('B')->setAutoSize(true);
        $sheet2->getColumnDimension('C')->setAutoSize(true);

        $spreadsheet->setActiveSheetIndex(0);

        $fileName = 'Student_Upload_Template.xlsx';

        // Stream directly - avoids Permission denied on storage/app/public
        return response()->streamDownload(
            function () use ($spreadsheet) {
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                $writer->save('php://output');
            },
            $fileName,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ],
        );
    }

    public function uploadStudents(Request $request)
    {
        if (!$this->hasPermission('student_create')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $schoolID = Session::get('schoolID');
        $file = $request->file('excel_file');

        if (!$file) {
            return response()->json(['success' => false, 'message' => 'Please upload an excel file']);
        }

        // Large Excel imports may exceed default PHP execution time limits.
        // Set a higher limit for this request.
        try {
            @set_time_limit(0);
            @ini_set('max_execution_time', '0');
            @ini_set('memory_limit', '1024M');
        } catch (\Throwable $e) {
            // ignore
        }

        $currentRowNumber = 2; // 1 is header, data starts at row 2
        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            array_shift($rows); // Remove header

            DB::beginTransaction();
            $successCount = 0;
            $errors = [];

            $generateUniqueFingerprintId = function () {
                do {
                    $fingerprintId = (string) rand(1000, 9999);
                } while (
                    DB::table('users')->where('fingerprint_id', $fingerprintId)->exists() ||
                    DB::table('students')->where('fingerprint_id', $fingerprintId)->exists() ||
                    DB::table('students')->where('studentID', (int) $fingerprintId)->exists()
                );

                return $fingerprintId;
            };

            foreach ($rows as $index => $row) {
                $currentRowNumber = $index + 2;
                // Ensue array has enough elements based on new column count (approx 36 columns)
                $row = array_pad($row, 38, null);

                // Parent Info (Col 0-7)
                $pFirstName = trim($row[0] ?? '');
                $pMiddleName = trim($row[1] ?? '');
                $pLastName = trim($row[2] ?? '');
                $pPhone = trim($row[3] ?? '');
                // Basic normalization for phone
                $pPhoneDigits = preg_replace('/\D+/', '', $pPhone);
                if (strpos($pPhoneDigits, '0') === 0 && strlen($pPhoneDigits) === 10) {
                    $pPhoneDigits = '255' . substr($pPhoneDigits, 1);
                }
                if (strpos($pPhoneDigits, '2550') === 0 && strlen($pPhoneDigits) === 13) {
                    $pPhoneDigits = '255' . substr($pPhoneDigits, 4);
                }
                $pPhone = $pPhoneDigits;
                $pGender = trim($row[4] ?? '');
                $pOccupation = trim($row[5] ?? '');
                $pEmail = trim($row[6] ?? '');
                $pAddress = trim($row[7] ?? '');

                // Student Info (Col 8-19)
                $sFirstName = trim($row[8] ?? '');
                $sMiddleName = trim($row[9] ?? '');
                $sLastName = trim($row[10] ?? '');
                $sGender = trim($row[11] ?? '');
                $sDob = trim($row[12] ?? '');
                $admissionNum = trim($row[13] ?? '');
                $admissionDate = trim($row[14] ?? '');
                $subclassId = trim($row[15] ?? '');
                $sReligion = trim($row[16] ?? '');
                $sNationality = trim($row[17] ?? '');
                $sBirthCert = trim($row[18] ?? '');
                $sAddress = trim($row[19] ?? '');

                // Sponsorship (Col 20-22)
                $paymentType = strtolower(trim($row[20] ?? '')) == 'sponsor' ? 'sponsor' : 'own';
                $sponsorID = trim($row[21] ?? null);
                $sponsorPercentage = trim($row[22] ?? 0);

                // Health Info (Col 23-31)
                $generalHealth = trim($row[23] ?? '');
                $isDisabled = strtolower(trim($row[24] ?? '')) == 'yes' ? 1 : 0;
                $disabilityDetails = trim($row[25] ?? '');
                $hasChronic = strtolower(trim($row[26] ?? '')) == 'yes' ? 1 : 0;
                $chronicDetails = trim($row[27] ?? '');
                $hasEpilepsy = strtolower(trim($row[28] ?? '')) == 'yes' ? 1 : 0;
                $hasAllergies = strtolower(trim($row[29] ?? '')) == 'yes' ? 1 : 0;
                $allergiesDetails = trim($row[30] ?? '');
                $immunizationDetails = trim($row[31] ?? '');

                // Emergency Contact (Col 32-34)
                $emergencyName = trim($row[32] ?? '');
                $emergencyRel = trim($row[33] ?? '');
                $emergencyPhone = trim($row[34] ?? '');

                // Registration Details (Col 35-37)
                $declarationDate = trim($row[35] ?? '');
                $officerName = trim($row[36] ?? '');
                $officerTitle = trim($row[37] ?? '');

                if (empty($sFirstName) && empty($sLastName)) {
                    continue; // skip completely empty rows
                }

                if (empty($sFirstName) || empty($sLastName) || empty($sGender) || empty($subclassId)) {
                    $errors[] = "Row " . ($index + 2) . ": Missing required student fields (First Name, Last Name, Gender, Subclass ID).";
                    continue;
                }

                $parentID = null;
                if (!empty($pPhone)) {
                    $parent = ParentModel::where('phone', $pPhone)->where('schoolID', $schoolID)->first();
                    if (!$parent) {
                        $parentFirst = $pFirstName !== '' ? $pFirstName : 'Parent';
                        $parentLast = $pLastName !== '' ? $pLastName : $pPhone;
                        $parent = ParentModel::create([
                            'schoolID' => $schoolID,
                            'first_name' => $parentFirst,
                            'middle_name' => $pMiddleName ?: null,
                            'last_name' => $parentLast,
                            'phone' => $pPhone,
                            'gender' => $pGender ?: 'Male',
                            'occupation' => $pOccupation ?: 'N/A',
                            'email' => $pEmail ?: null,
                            'address' => $pAddress ?: null
                        ]);
                    }
                    $parentID = $parent->parentID;

                    // Ensure parent has user account (Username = phone number, Password = first_name)
                    if ($parent) {
                        $this->ensureParentLoginUser($parent);
                    }
                }

                if (empty($admissionNum)) {
                     do {
                        $admissionNum = $this->generateAdmissionNumber($schoolID);
                     } while (
                        Student::where('admission_number', $admissionNum)->exists() ||
                        User::where('name', $admissionNum)->exists()
                     );
                } else {
                     if (Student::where('admission_number', $admissionNum)->exists()) {
                         $errors[] = "Row " . ($index + 2) . ": Admission number {$admissionNum} already exists.";
                         continue;
                     }
                }

                $subclass = Subclass::with('class')->find($subclassId);
                if (!$subclass || $subclass->class->schoolID != $schoolID) {
                    $errors[] = "Row " . ($index + 2) . ": Invalid Subclass ID.";
                    continue;
                }

                $fingerprintID = $generateUniqueFingerprintId();

                // Validate Date before parsing
                $parsedDob = null;
                if (!empty($sDob)) {
                    $parsedDob = date('Y-m-d', strtotime(str_replace('/', '-', $sDob)));
                }

                $student = Student::create([
                    'studentID' => (int) $fingerprintID,
                    'fingerprint_id' => $fingerprintID,
                    'schoolID' => $schoolID,
                    'subclassID' => $subclassId,
                    'parentID' => $parentID,
                    'first_name' => $sFirstName,
                    'middle_name' => $sMiddleName,
                    'last_name' => $sLastName,
                    'gender' => $sGender,
                    'date_of_birth' => $parsedDob,
                    'admission_number' => $admissionNum,
                    'admission_date' => $admissionDate ? date('Y-m-d', strtotime(str_replace('/', '-', $admissionDate))) : date('Y-m-d'),
                    'address' => $sAddress,
                    'religion' => $sReligion,
                    'nationality' => $sNationality,
                    'birth_certificate_number' => $sBirthCert,
                    'sponsor_id' => $paymentType == 'sponsor' ? $sponsorID : null,
                    'sponsorship_percentage' => $paymentType == 'sponsor' ? $sponsorPercentage : 0,
                    'general_health_condition' => $generalHealth,
                    'is_disabled' => $isDisabled,
                    'has_disability' => $isDisabled, // Mapping both for compatibility
                    'disability_details' => $disabilityDetails,
                    'has_chronic_illness' => $hasChronic,
                    'chronic_illness_details' => $chronicDetails,
                    'has_epilepsy' => $hasEpilepsy,
                    'has_allergies' => $hasAllergies,
                    'allergies_details' => $allergiesDetails,
                    'immunization_details' => $immunizationDetails,
                    'emergency_contact_name' => $emergencyName,
                    'emergency_contact_relationship' => $emergencyRel,
                    'emergency_contact_phone' => $emergencyPhone,
                    'declaration_date' => $declarationDate ? date('Y-m-d', strtotime(str_replace('/', '-', $declarationDate))) : null,
                    'registering_officer_name' => $officerName,
                    'registering_officer_title' => $officerTitle,
                    'status' => 'Active',
                    'sent_to_device' => false
                ]);

                app(StudentEnrollmentService::class)->enrollOnRegistration(
                    $student,
                    (int) $schoolID,
                    $subclass,
                    'Registered via template import'
                );

                $defaultPassword = '123';
                $userPayload = [
                    'name' => $admissionNum,
                    'email' => strtolower(preg_replace('/[^a-z0-9]/i', '', $sFirstName) . '.' . preg_replace('/[^a-z0-9]/i', '', $sLastName) . '.' . $fingerprintID . '@student.ShuleXpert'),
                    'password' => Hash::make($defaultPassword),
                    'user_type' => 'student',
                ];
                if (Schema::hasColumn('users', 'fingerprint_id')) {
                    $userPayload['fingerprint_id'] = $fingerprintID;
                }
                User::create($userPayload);

                $successCount++;
            }

            DB::commit();

            $msg = "Successfully imported $successCount students.";
            if (count($errors) > 0) {
               $msg .= " However, some rows failed: " . implode(" | ", array_slice($errors, 0, 5)) . (count($errors) > 5 ? "..." : "");
            }

            return response()->json([
                'success' => true,
                'message' => $msg,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Import error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => SafeErrorMessage::from($e, 'Error importing file. Please check the template and try again.')
            ]);
        }
    }

    public function exportStudentIDCardPdf(Request $request, $studentID)
    {
        $userType = Session::get('user_type');
        $canView = false;

        if ($userType === 'Admin') {
            $canView = true;
        } else {
            $canView = $this->hasPermission('student_read_only') ||
                       $this->hasPermission('student_create') ||
                       $this->hasPermission('student_update') ||
                       $this->hasPermission('student_delete') ||
                       $this->hasPermission('view_students');
        }

        if (!$canView) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        $request->merge([
            'primaryColor' => $request->get('card_color', '#940000'),
            'secondaryColor' => '#ffffff',
        ]);

        return $this->downloadStudentIdCard($request, $this->encryptRouteParam($studentID));
    }

    private function encryptRouteParam($value): string
    {
        return strtr(
            Crypt::encryptString((string) $value),
            ['+' => '-', '/' => '_']
        );
    }

    private function decryptRouteParam($value)
    {
        if ($value === null || $value === '' || $value === 'all') {
            return $value;
        }

        try {
            $normalized = strtr($value, ['-' => '+', '_' => '/']);
            return Crypt::decryptString($normalized);
        } catch (\Exception $e) {
            return $value;
        }
    }

    private function enrichStudentIdCardData(Student $student): Student
    {
        $enrollment = $student->relationLoaded('currentEnrollment')
            ? $student->currentEnrollment
            : null;

        if (!$enrollment) {
            try {
                $enrollment = app(StudentEnrollmentService::class)
                    ->currentEnrollment($student->studentID, (int) ($student->schoolID ?? 0) ?: null);
            } catch (\Throwable $e) {
                $enrollment = null;
            }
        }

        $mainClass = $enrollment?->classModel?->class_name
            ?? $enrollment?->subclass?->class?->class_name
            ?? $student->subclass->class->class_name
            ?? 'N/A';

        $student->id_card_full_name = trim(
            $student->first_name . ' ' .
            ($student->middle_name ? $student->middle_name . ' ' : '') .
            $student->last_name
        );
        $student->id_card_main_class = $mainClass;
        $student->id_card_admission = $student->admission_number ?: $student->studentID;
        $student->id_card_sex = ucfirst($student->gender ?? 'N/A');
        $student->id_card_expire_date = $this->calculateStudentIdExpireDate($mainClass);
        $student->id_card_encrypted_id = $this->encryptRouteParam($student->studentID);
        $student->id_card_logo_path = $this->resolveSchoolLogoPath($student->school);

        return $student;
    }

    private function calculateStudentIdExpireDate(?string $className): string
    {
        $currentYear = (int) date('Y');
        $formLevel = $this->detectFormLevel($className);

        $yearsRemaining = match ($formLevel) {
            1 => 3,
            2 => 2,
            3 => 1,
            4 => 0,
            default => 3,
        };

        return 'December ' . ($currentYear + $yearsRemaining);
    }

    private function detectFormLevel(?string $className): ?int
    {
        if (!$className) {
            return null;
        }

        $normalized = strtolower(trim($className));
        $patterns = [
            1 => ['form one', 'form 1', 'form i', 'form_one'],
            2 => ['form two', 'form 2', 'form ii', 'form_two'],
            3 => ['form three', 'form 3', 'form iii', 'form_three'],
            4 => ['form four', 'form 4', 'form iv', 'form_four'],
        ];

        foreach ($patterns as $level => $keys) {
            foreach ($keys as $key) {
                if (str_contains($normalized, $key)) {
                    return $level;
                }
            }
        }

        return null;
    }

    private function resolveSchoolLogoPath(?School $school): ?string
    {
        if (!$school) {
            return null;
        }

        $candidates = array_values(array_filter([
            !empty($school->school_logo) ? ltrim($school->school_logo, '/') : null,
            !empty($school->logo) ? 'schoolLogos/' . ltrim($school->logo, '/') : null,
        ]));

        return $candidates[0] ?? null;
    }

    private function idCardPdfChroot(): string
    {
        $candidates = [
            realpath(dirname(base_path())),
            realpath(base_path()),
        ];

        foreach ($candidates as $candidate) {
            if ($candidate && is_dir($candidate)) {
                return str_replace('\\', '/', $candidate);
            }
        }

        return str_replace('\\', '/', base_path());
    }
}
