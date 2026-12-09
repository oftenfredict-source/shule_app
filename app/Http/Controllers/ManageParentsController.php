<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use App\Models\User;
use App\Models\Student;
use App\Services\SmsService;
use App\Support\ParentUserAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ManageParentsController extends Controller
{
    public function manage_parents()
    {
        $user = Session::get('user_type');

        if (!$user) {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }

        $user_type = Session::get('user_type');
        return view('Admin.manage_parents', compact('user_type'));
    }

    public function get_parent_details($parentID)
    {
        $schoolID = Session::get('schoolID');
        
        $parent = ParentModel::with(['students' => function($query) {
            $query->where('status', 'Active')
                  ->with(['subclass.class']);
        }])
            ->where('parentID', $parentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$parent) {
            return response()->json([
                'success' => false,
                'message' => 'Parent not found'
            ], 404);
        }

        // Get active students with their classes
        $activeStudents = $parent->students->map(function($student) {
            return [
                'studentID' => $student->studentID,
                'admission_number' => $student->admission_number,
                'first_name' => $student->first_name,
                'middle_name' => $student->middle_name,
                'last_name' => $student->last_name,
                'full_name' => $student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name,
                'class_name' => $student->subclass && $student->subclass->class 
                    ? $student->subclass->class->class_name 
                    : 'N/A',
                'subclass_name' => $student->subclass 
                    ? $student->subclass->subclass_name 
                    : 'N/A',
                'full_class' => $student->subclass && $student->subclass->class 
                    ? $student->subclass->class->class_name . ' ' . ($student->subclass->subclass_name ?? '') 
                    : 'N/A',
                'gender' => $student->gender,
                'status' => $student->status,
                'photo' => $student->photo ? asset('userImages/' . $student->photo) : null,
            ];
        });

        // Get unique classes
        $classes = $activeStudents->pluck('full_class')->unique()->values();

        return response()->json([
            'success' => true,
            'parent' => [
                'parentID' => $parent->parentID,
                'first_name' => $parent->first_name,
                'middle_name' => $parent->middle_name,
                'last_name' => $parent->last_name,
                'full_name' => $parent->first_name . ' ' . ($parent->middle_name ? $parent->middle_name . ' ' : '') . $parent->last_name,
                'phone' => $parent->phone,
                'email' => $parent->email,
                'occupation' => $parent->occupation,
                'national_id' => $parent->national_id,
                'address' => $parent->address,
                'gender' => $parent->gender,
                'photo' => $parent->photo ? asset('userImages/' . $parent->photo) : null,
                'student_count' => $activeStudents->count(),
                'students' => $activeStudents,
                'classes' => $classes
            ]
        ]);
    }
    public function save_parent(Request $request)
    {
        $schoolID = Session::get('schoolID');
        
        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        // Validate phone number format: 255 + 6/7 + 8 digits = 12 total
        // Examples: 255614863345 or 255714863345
        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        if (!preg_match('/^255[67]\d{8}$/', $phone)) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => ['phone' => 'Phone number must be 12 digits: 255 + 6 or 7 + 8 more digits (e.g., 255614863345 or 255714863345).']
            ], 422);
        }
        $request->merge(['phone' => $phone]);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => 'required|string|size:12|unique:parents,phone|unique:users,name|regex:/^255[67]\d{8}$/',
            'email' => 'nullable|email|max:100|unique:parents,email',
            'gender' => 'nullable|string|max:10',
            'occupation' => 'nullable|string|max:100',
            'national_id' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:10240'
        ], [
            'phone.unique' => 'Phone number already exists. Please use a different phone number.',
            'phone.size' => 'Phone number must be exactly 12 digits.',
            'phone.regex' => 'Phone number must be 12 digits: 255 + 6 or 7 + 8 more digits (e.g., 255614863345 or 255714863345).',
            'email.unique' => 'Email already exists. Please use a different email.',
            'email.email' => 'Please enter a valid email address.',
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

        try {
            DB::beginTransaction();

            // Handle Image Upload
            $imageName = null;
            if ($request->hasFile('photo')) {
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

                $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
                $request->file('photo')->move($uploadPath, $imageName);
            }

            // Create parent
            $parent = ParentModel::create([
                'schoolID' => $schoolID,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name ?: null,
                'last_name' => $request->last_name,
                'gender' => $request->gender ?: null,
                'phone' => $request->phone,
                'email' => $request->email ?: null,
                'occupation' => $request->occupation ?: null,
                'national_id' => $request->national_id ?: null,
                'address' => $request->address ?: null,
                'photo' => $imageName
            ]);

            // Create user account for parent
            // Username = phone number, Password = first_name
            User::create([
                'name' => $request->phone,
                'email' => $request->email ?: null,
                'password' => Hash::make($request->first_name),
                'user_type' => 'parent'
            ]);

            // Send SMS with credentials
            $school = \App\Models\School::find($schoolID);
            $smsService = new SmsService();
            $smsResult = $smsService->sendParentCredentials(
                $request->phone,
                $school->school_name,
                $request->phone,
                $request->first_name
            );
            $smsSent = $smsResult['success'];

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Parent registered successfully' . ($smsSent ? ' and SMS sent' : ''),
                'parent' => $parent
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded image if parent creation failed
            if (isset($imageName) && file_exists(public_path('userImages/' . $imageName))) {
                unlink(public_path('userImages/' . $imageName));
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to register parent: ' . $e->getMessage()
            ], 500);
        }
    }

    public function get_parents(Request $request)
    {
        $schoolID = Session::get('schoolID');
        
        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        $subclassID = $request->input('subclassID');
        $classID = $request->input('classID'); // For coordinator view
        $isCoordinatorView = $request->input('coordinator') === 'true';
        $filterBySubclass = $request->input('filterBySubclass', false); // New parameter to control filtering

        // Always get all parents in school, but optionally filter by subclass if requested.
        // Enrollment-first: resolve Active studentIDs via enrollments (students.subclassID often null).
        $query = ParentModel::where('schoolID', $schoolID);
        $scopedStudentIds = null;

        if ($isCoordinatorView && $classID) {
            $subclassIDs = \App\Models\Subclass::where('classID', $classID)
                ->where('status', 'Active')
                ->pluck('subclassID')
                ->map(fn ($id) => (int) $id)
                ->all();

            $scopedStudentIds = [];
            $enrollmentService = app(\App\Services\StudentEnrollmentService::class);
            foreach ($subclassIDs as $sid) {
                $scopedStudentIds = array_merge(
                    $scopedStudentIds,
                    $enrollmentService->studentIDsInSubclass((int) $sid, (int) $schoolID, 'Active')
                );
            }
            $scopedStudentIds = array_values(array_unique(array_map('intval', $scopedStudentIds)));

            if (empty($scopedStudentIds)) {
                return response()->json(['success' => true, 'parents' => [], 'total' => 0]);
            }

            $query->whereHas('students', function ($q) use ($scopedStudentIds) {
                $q->whereIn('studentID', $scopedStudentIds);
            });
        } elseif ($filterBySubclass && $subclassID) {
            $scopedStudentIds = app(\App\Services\StudentEnrollmentService::class)
                ->studentIDsInSubclass((int) $subclassID, (int) $schoolID, 'Active');

            if (empty($scopedStudentIds)) {
                return response()->json(['success' => true, 'parents' => [], 'total' => 0]);
            }

            $query->whereHas('students', function ($q) use ($scopedStudentIds) {
                $q->whereIn('studentID', $scopedStudentIds);
            });
        }

        $parents = $query->with(['students' => function ($q) use ($scopedStudentIds) {
                if (is_array($scopedStudentIds) && !empty($scopedStudentIds)) {
                    $q->whereIn('studentID', $scopedStudentIds);
                }
            }])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        // Prefetch usernames to avoid N+1 queries for has_account
        $parentPhones = $parents->pluck('phone')->toArray();
        $existingUsernames = User::whereIn('name', $parentPhones)->pluck('name')->toArray();

        $parents = $parents->map(function($parent) use ($subclassID, $existingUsernames, $scopedStudentIds) {
            // Count all students for this parent
            $studentCount = $parent->students ? $parent->students->count() : 0;
            
            // Count students in this class scope (enrollment studentIDs when available)
            $studentCountInClass = 0;
            if ($parent->students) {
                if (is_array($scopedStudentIds) && !empty($scopedStudentIds)) {
                    $studentCountInClass = $parent->students->whereIn('studentID', $scopedStudentIds)->count();
                } elseif ($subclassID) {
                    $studentCountInClass = $parent->students->where('subclassID', $subclassID)->count();
                }
            }

            // Get student names for parent_of
            $studentNames = $parent->students ? $parent->students->map(function($s) {
                return $s->first_name . ' ' . $s->last_name;
            })->implode(', ') : 'N/A';

            return [
                'parentID' => $parent->parentID,
                'first_name' => $parent->first_name,
                'middle_name' => $parent->middle_name,
                'last_name' => $parent->last_name,
                'phone' => $parent->phone,
                'email' => $parent->email,
                'occupation' => $parent->occupation,
                'national_id' => $parent->national_id,
                'address' => $parent->address,
                'gender' => $parent->gender,
                'photo' => $parent->photo ? asset('userImages/' . $parent->photo) : null,
                'student_count' => $studentCount,
                'student_count_in_class' => $studentCountInClass,
                'has_account' => in_array($parent->phone, $existingUsernames),
                'parent_of' => $studentNames
            ];
        });

        return response()->json([
            'success' => true,
            'parents' => $parents,
            'total' => $parents->count()
        ]);
    }

    public function get_parent($parentID)
    {
        $schoolID = Session::get('schoolID');
        
        $parent = ParentModel::with('students.subclass.class')
            ->where('parentID', $parentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$parent) {
            return response()->json([
                'success' => false,
                'message' => 'Parent not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'parent' => [
                'parentID' => $parent->parentID,
                'first_name' => $parent->first_name,
                'middle_name' => $parent->middle_name,
                'last_name' => $parent->last_name,
                'phone' => $parent->phone,
                'email' => $parent->email,
                'occupation' => $parent->occupation,
                'national_id' => $parent->national_id,
                'address' => $parent->address,
                'gender' => $parent->gender,
                'photo' => $parent->photo ? asset('userImages/' . $parent->photo) : null,
                'students' => $parent->students->map(function($student) {
                    return [
                        'studentID' => $student->studentID,
                        'admission_number' => $student->admission_number,
                        'full_name' => $student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name,
                        'subclass_name' => $student->subclass ? ($student->subclass->class->class_name . ' ' . $student->subclass->subclass_name) : 'N/A'
                    ];
                })
            ]
        ]);
    }

    public function update_parent(Request $request)
    {
        $schoolID = Session::get('schoolID');
        
        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'parentID' => 'required|exists:parents,parentID',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:parents,phone,' . $request->parentID . ',parentID|unique:users,name,' . $request->phone . ',name',
            'email' => 'nullable|email|max:100|unique:parents,email,' . $request->parentID . ',parentID',
            'gender' => 'nullable|string|max:10',
            'occupation' => 'nullable|string|max:100',
            'national_id' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:10240'
        ], [
            'phone.unique' => 'Phone number already exists. Please use a different phone number.',
            'email.unique' => 'Email already exists. Please use a different email.',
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

            $parent = ParentModel::where('parentID', $request->parentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$parent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parent not found'
                ], 404);
            }

            // Handle Image Upload
            $imageName = $parent->photo; // Keep existing photo
            if ($request->hasFile('photo')) {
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

                // Delete old image if exists
                if ($parent->photo && file_exists($uploadPath . '/' . $parent->photo)) {
                    unlink($uploadPath . '/' . $parent->photo);
                }

                $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
                $request->file('photo')->move($uploadPath, $imageName);
            }

            // Update parent
            $parent->update([
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name ?: null,
                'last_name' => $request->last_name,
                'gender' => $request->gender ?: null,
                'phone' => $request->phone,
                'email' => $request->email ?: null,
                'occupation' => $request->occupation ?: null,
                'national_id' => $request->national_id ?: null,
                'address' => $request->address ?: null,
                'photo' => $imageName
            ]);

            // Update user account if phone changed
            $user = User::where('name', $parent->getOriginal('phone'))->first();
            if ($user && $request->phone != $parent->getOriginal('phone')) {
                $user->name = $request->phone;
                $user->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Parent updated successfully',
                'parent' => $parent
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update parent: ' . $e->getMessage()
            ], 500);
        }
    }

    public function delete_parent($parentID)
    {
        $schoolID = Session::get('schoolID');
        
        try {
            $parent = ParentModel::where('parentID', $parentID)
                ->where('schoolID', $schoolID)
                ->first();

            if (!$parent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parent not found'
                ], 404);
            }

            // Check if parent has students
            if ($parent->students()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete parent. They have students assigned.'
                ], 400);
            }

            // Delete photo if exists
            if ($parent->photo && file_exists(public_path('userImages/' . $parent->photo))) {
                unlink(public_path('userImages/' . $parent->photo));
            }

            // Delete user account
            $user = User::where('name', $parent->phone)->first();
            if ($user) {
                $user->delete();
            }

            $parent->delete();

            return response()->json([
                'success' => true,
                'message' => 'Parent deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete parent: ' . $e->getMessage()
            ], 500);
        }
    }

    public function get_parents_for_pdf($subclassID)
    {
        $schoolID = Session::get('schoolID');
        
        if (!$schoolID) {
            return response()->json([
                'success' => false,
                'message' => 'School ID not found'
            ], 400);
        }

        try {
            $subclass = \App\Models\Subclass::with('class')->find($subclassID);
            if (!$subclass) {
                return response()->json([
                    'success' => false,
                    'message' => 'Class not found'
                ], 404);
            }

            $school = \App\Models\School::find($schoolID);
            if (!$school) {
                return response()->json([
                    'success' => false,
                    'message' => 'School not found'
                ], 404);
            }

            // Parents of Active enrolled students for header academic year
            $studentIds = app(\App\Services\StudentEnrollmentService::class)
                ->studentIDsInSubclass((int) $subclassID, (int) $schoolID, 'Active');

            if (empty($studentIds)) {
                return response()->json([
                    'success' => true,
                    'parents' => [],
                    'subclass_name' => $subclass->class->class_name . ' ' . ($subclass->subclass_name ?? $subclass->stream_code),
                    'error_code' => 'no_active_enrollments',
                    'message' => 'Selected academic year has no Active enrollments for this class.',
                ]);
            }

            $parents = ParentModel::where('schoolID', $schoolID)
                ->whereHas('students', function ($q) use ($studentIds) {
                    $q->whereIn('studentID', $studentIds);
                })
                ->with(['students' => function ($q) use ($studentIds) {
                    $q->whereIn('studentID', $studentIds);
                }])
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get();

            $subclassName = $subclass->class->class_name . ' ' . ($subclass->subclass_name ?? $subclass->stream_code);
            
            $parentsData = $parents->map(function($parent) {
                return [
                    'parentID' => $parent->parentID,
                    'first_name' => $parent->first_name,
                    'middle_name' => $parent->middle_name,
                    'last_name' => $parent->last_name,
                    'phone' => $parent->phone,
                    'email' => $parent->email,
                    'occupation' => $parent->occupation,
                    'national_id' => $parent->national_id,
                    'address' => $parent->address,
                    'students' => $parent->students->map(function($student) {
                        return [
                            'admission_number' => $student->admission_number,
                            'first_name' => $student->first_name,
                            'middle_name' => $student->middle_name,
                            'last_name' => $student->last_name,
                            'full_name' => $student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name
                        ];
                    })
                ];
            });

            return response()->json([
                'success' => true,
                'school' => [
                    'school_name' => $school->school_name,
                    'school_logo' => $school->school_logo ? asset($school->school_logo) : null
                ],
                'subclassName' => $subclassName,
                'parents' => $parentsData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch data: ' . $e->getMessage()
            ], 500);
    }
    }

    public function register_parent_account(Request $request)
    {
        $schoolID = Session::get('schoolID');
        $parentID = $request->parentID;
        $parent = ParentModel::where('parentID', $parentID)
            ->when($schoolID, function ($q) use ($schoolID) {
                $q->where('schoolID', $schoolID);
            })
            ->first();
        if (!$parent) {
            return response()->json(['success' => false, 'message' => 'Parent not found'], 404);
        }

        $result = ParentUserAccount::forceSync($parent);
        if (!$result['ok']) {
            return response()->json(['success' => false, 'message' => $result['message']], 400);
        }

        return response()->json([
            'success' => true,
            'action' => $result['action'],
            'message' => $result['message'],
        ]);
    }

    public function send_parent_password(Request $request)
    {
        $parentID = $request->parentID;
        $parent = ParentModel::find($parentID);
        if (!$parent) {
            return response()->json(['success' => false, 'message' => 'Parent not found'], 404);
        }

        $schoolID = Session::get('schoolID');
        $school = \App\Models\School::find($schoolID);

        if (!$school) {
            return response()->json(['success' => false, 'message' => 'School information not found'], 404);
        }

        $plainPassword = trim((string) ($parent->first_name ?? ''));
        if ($plainPassword === '') {
            return response()->json([
                'success' => false,
                'message' => 'Parent first name is required for password',
            ], 400);
        }

        // Keep login password in sync with what SMS sends (first_name)
        $user = User::where('name', $parent->phone)->first();
        if ($user) {
            $user->password = Hash::make($plainPassword);
            $user->save();
        } else {
            User::create([
                'name' => $parent->phone,
                'email' => $parent->email ?: null,
                'password' => Hash::make($plainPassword),
                'user_type' => 'parent',
            ]);
        }

        $smsService = new SmsService();
        $smsResult = $smsService->sendParentCredentials(
            $parent->phone,
            $school->school_name,
            $parent->phone,
            $plainPassword
        );

        if ($smsResult['success']) {
            return response()->json(['success' => true, 'message' => 'Credentials sent successfully via SMS']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to send SMS: ' . ($smsResult['message'] ?? 'Unknown error')]);
        }
    }

    public function register_all_parents(Request $request)
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'message' => 'School ID not found'], 400);
        }

        $parents = ParentModel::where('schoolID', $schoolID)->get();
        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        foreach ($parents as $parent) {
            $result = ParentUserAccount::forceSync($parent);
            if (!$result['ok']) {
                $skippedCount++;
                continue;
            }
            if ($result['action'] === 'created') {
                $createdCount++;
            } else {
                $updatedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'created' => $createdCount,
            'updated' => $updatedCount,
            'skipped' => $skippedCount,
            'message' => "Accounts ready: {$createdCount} created, {$updatedCount} updated"
                . ($skippedCount > 0 ? ", {$skippedCount} skipped (missing phone or first name)." : ".")
                . " Username is the phone number, password is the first name. No SMS was sent.",
        ]);
    }
}
