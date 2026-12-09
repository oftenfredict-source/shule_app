<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ManageParentsController;
use App\Models\ClassModel;
use App\Models\ParentModel;
use App\Models\Subclass;
use App\Models\User;
use App\Services\StudentEnrollmentService;
use App\Support\UserImageUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Class Management → View Parents / Parents/Guardians modal.
 *
 * Web: viewParentsModal (+ view/edit/delete)
 * Mobile:
 *   GET    /api/v1/teacher/my-class/parents/hub
 *   GET    /api/v1/teacher/my-class/parents
 *   GET    /api/v1/teacher/my-class/parents/detail/{parentID}
 *   GET    /api/v1/teacher/my-class/parents/edit/{parentID}
 *   POST   /api/v1/teacher/my-class/parents/update
 *   DELETE /api/v1/teacher/my-class/parents/{parentID}
 *   GET    /api/v1/teacher/my-class/parents/export/pdf
 */
class TeacherMyClassParentsMobileApiController extends Controller
{
    /**
     * GET /my-class/parents/hub?subclassID=
     */
    public function hub(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        $list = $this->buildParentsList($schoolID, $scope);
        $qs = $this->scopeQuery($scope);

        return response()->json([
            'success' => true,
            'title' => 'Parents/Guardians',
            'web_modal' => 'viewParentsModal',
            'class' => $scope['class'],
            'role' => $scope['role'],
            'total' => count($list),
            'parents_preview' => array_slice($list, 0, 5),
            'endpoints' => [
                'list' => 'GET /my-class/parents?'.$qs,
                'detail' => 'GET /my-class/parents/detail/{parentID}',
                'edit' => 'GET /my-class/parents/edit/{parentID}',
                'update' => 'POST /my-class/parents/update',
                'delete' => 'DELETE /my-class/parents/{parentID}',
                'export_pdf' => 'GET /my-class/parents/export/pdf?'.$qs,
            ],
            'flow' => [
                '1. GET list (parents of Active enrolled students in this class/stream)',
                '2. View detail / Edit form / Delete (only if no students)',
                '3. Optional Download PDF',
            ],
            'message' => 'Parents/Guardians hub ready',
        ]);
    }

    /**
     * GET /my-class/parents?subclassID=
     * GET /my-class/parents?classID=&coordinator=true
     */
    public function index(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        $list = $this->buildParentsList($schoolID, $scope);
        $withAccount = collect($list)->where('has_account', true)->count();

        return response()->json([
            'success' => true,
            'title' => 'Parents/Guardians',
            'class' => $scope['class'],
            'role' => $scope['role'],
            'counts' => [
                'total' => count($list),
                'with_account' => $withAccount,
                'without_account' => count($list) - $withAccount,
            ],
            'parents' => $list,
            'message' => count($list) === 0
                ? 'No parents for Active enrolled students in this class'
                : 'Parents list ready',
        ]);
    }

    /**
     * GET /my-class/parents/detail/{parentID}
     */
    public function detail(Request $request, int $parentID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $parent = ParentModel::where('parentID', $parentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$parent) {
            return response()->json([
                'success' => false,
                'error' => 'Parent not found',
                'error_code' => 'parent_not_found',
            ], 404);
        }

        $students = $this->parentStudentsWithPlacement($schoolID, $parentID);
        $hasAccount = User::where('name', $parent->phone)->exists();
        $photoUrl = $this->photoUrl($parent->photo, $parent->gender);

        return response()->json([
            'success' => true,
            'title' => 'Parent Details',
            'web_modal' => 'viewParentDetailsModal',
            'parent' => [
                'parentID' => (int) $parent->parentID,
                'first_name' => $parent->first_name,
                'middle_name' => $parent->middle_name,
                'last_name' => $parent->last_name,
                'full_name' => $this->fullName($parent),
                'phone' => $parent->phone,
                'email' => $parent->email,
                'occupation' => $parent->occupation,
                'national_id' => $parent->national_id,
                'address' => $parent->address,
                'gender' => $parent->gender,
                'photo' => $photoUrl,
                'photo_url' => $photoUrl,
                'has_account' => $hasAccount,
                'student_count' => count($students),
                'students' => $students,
            ],
            'sections' => [
                ['key' => 'identity', 'label' => 'Identity', 'fields' => ['full_name', 'gender', 'photo_url']],
                ['key' => 'contact', 'label' => 'Contact', 'fields' => ['phone', 'email', 'address']],
                ['key' => 'extra', 'label' => 'Additional', 'fields' => ['occupation', 'national_id', 'has_account']],
                ['key' => 'students', 'label' => 'Students', 'use' => 'parent.students'],
            ],
            'actions' => [
                'edit' => 'GET /my-class/parents/edit/'.$parentID,
                'update' => 'POST /my-class/parents/update',
                'delete' => 'DELETE /my-class/parents/'.$parentID,
            ],
            'message' => 'Parent details ready',
        ]);
    }

    /**
     * GET /my-class/parents/edit/{parentID}
     */
    public function edit(Request $request, int $parentID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        $parent = ParentModel::where('parentID', $parentID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$parent) {
            return response()->json([
                'success' => false,
                'error' => 'Parent not found',
                'error_code' => 'parent_not_found',
            ], 404);
        }

        $photoUrl = $this->photoUrl($parent->photo, $parent->gender);

        return response()->json([
            'success' => true,
            'title' => 'Edit Parent',
            'web_modal' => 'editParentModal',
            'parent' => [
                'parentID' => (int) $parent->parentID,
                'first_name' => $parent->first_name,
                'middle_name' => $parent->middle_name,
                'last_name' => $parent->last_name,
                'gender' => $parent->gender,
                'phone' => $parent->phone,
                'email' => $parent->email,
                'occupation' => $parent->occupation,
                'national_id' => $parent->national_id,
                'address' => $parent->address,
                'photo' => $photoUrl,
                'photo_url' => $photoUrl,
            ],
            'form_sections' => [
                [
                    'key' => 'names',
                    'label' => 'Name',
                    'fields' => [
                        ['name' => 'first_name', 'label' => 'First Name', 'type' => 'text', 'required' => true],
                        ['name' => 'middle_name', 'label' => 'Middle Name', 'type' => 'text', 'required' => false],
                        ['name' => 'last_name', 'label' => 'Last Name', 'type' => 'text', 'required' => true],
                    ],
                ],
                [
                    'key' => 'contact',
                    'label' => 'Contact',
                    'fields' => [
                        ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'required' => false, 'options' => ['Male', 'Female']],
                        ['name' => 'phone', 'label' => 'Phone Number', 'type' => 'text', 'required' => true],
                        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => false],
                        ['name' => 'occupation', 'label' => 'Occupation', 'type' => 'text', 'required' => false],
                        ['name' => 'national_id', 'label' => 'National ID', 'type' => 'text', 'required' => false],
                        ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'required' => false],
                    ],
                ],
                [
                    'key' => 'photo',
                    'label' => 'Photo',
                    'fields' => [
                        ['name' => 'photo', 'label' => 'Update Photo', 'type' => 'file', 'required' => false, 'accept' => 'image/jpeg,image/png', 'max_mb' => 10],
                    ],
                ],
            ],
            'update' => [
                'method' => 'POST',
                'endpoint' => '/my-class/parents/update',
                'content_type' => 'multipart/form-data when uploading photo',
                'required' => ['parentID', 'first_name', 'last_name', 'phone'],
            ],
            'message' => 'Edit parent form ready',
        ]);
    }

    /**
     * POST /my-class/parents/update
     */
    public function update(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        try {
            $result = app()->call(
                [app(ManageParentsController::class), 'update_parent'],
                ['request' => $request]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if (!$result instanceof JsonResponse) {
            return response()->json(['success' => false, 'error' => 'Unexpected update response'], 500);
        }

        $payload = $result->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            $payload['error'] = $payload['message'] ?? $payload['error'] ?? 'Update failed';
            $payload['error_code'] = isset($payload['errors']) ? 'validation_failed' : 'parent_update_failed';
        } else {
            $payload['message'] = $payload['message'] ?? 'Parent updated successfully';
        }

        return response()->json($payload, $result->getStatusCode());
    }

    /**
     * DELETE /my-class/parents/{parentID}
     */
    public function destroy(Request $request, int $parentID): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        try {
            $result = app()->call(
                [app(ManageParentsController::class), 'delete_parent'],
                ['parentID' => $parentID]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        }

        if (!$result instanceof JsonResponse) {
            return response()->json(['success' => false, 'error' => 'Unexpected delete response'], 500);
        }

        $payload = $result->getData(true) ?: [];
        if (!($payload['success'] ?? false)) {
            $payload['error'] = $payload['message'] ?? $payload['error'] ?? 'Delete failed';
            $msg = (string) ($payload['error'] ?? '');
            $payload['error_code'] = str_contains(strtolower($msg), 'students')
                ? 'parent_has_students'
                : 'parent_delete_failed';
        }

        return response()->json($payload, $result->getStatusCode());
    }

    /**
     * GET /my-class/parents/export/pdf?subclassID=
     */
    public function exportPdf(Request $request): JsonResponse
    {
        [$teacherID, $schoolID, $error] = $this->auth();
        if ($error) {
            return $error;
        }

        [$scope, $scopeError] = $this->resolveScope($request, $teacherID, $schoolID);
        if ($scopeError) {
            return $scopeError;
        }

        if (($scope['role'] ?? '') === 'coordinator') {
            // Coordinator PDF: aggregate streams under the main class
            $subclassIDs = Subclass::where('classID', $scope['classID'])
                ->where('status', 'Active')
                ->pluck('subclassID')
                ->map(fn ($id) => (int) $id)
                ->all();

            $allParents = [];
            $schoolPayload = null;
            foreach ($subclassIDs as $subclassID) {
                $chunk = $this->callPdfPayload($subclassID);
                if (!($chunk['success'] ?? false)) {
                    continue;
                }
                $schoolPayload = $chunk['school'] ?? $schoolPayload;
                foreach ($chunk['parents'] ?? [] as $p) {
                    $pid = (int) ($p['parentID'] ?? 0);
                    if ($pid > 0) {
                        $allParents[$pid] = $p;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'title' => 'Parents PDF data',
                'school' => $schoolPayload,
                'subclassName' => $scope['class']['display_name'] ?? null,
                'parents' => array_values($allParents),
                'total' => count($allParents),
                'note' => 'JSON PDF payload (same as website get_parents_for_pdf). Render/download on client or use website PDF builder.',
            ]);
        }

        $subclassID = (int) ($scope['subclassID'] ?? 0);
        $payload = $this->callPdfPayload($subclassID);
        if (!($payload['success'] ?? false)) {
            $payload['error'] = $payload['message'] ?? $payload['error'] ?? 'PDF data failed';

            return response()->json($payload, 422);
        }

        $payload['title'] = 'Parents PDF data';
        $payload['total'] = count($payload['parents'] ?? []);
        $payload['note'] = 'JSON PDF payload (same as website get_parents_for_pdf).';

        return response()->json($payload);
    }

    /**
     * @param  array<string,mixed>  $scope
     * @return array<int,array<string,mixed>>
     */
    private function buildParentsList(int $schoolID, array $scope): array
    {
        $enrollmentService = app(StudentEnrollmentService::class);
        $studentIds = [];

        if (($scope['role'] ?? '') === 'coordinator') {
            $subclassIDs = Subclass::where('classID', $scope['classID'])
                ->where('status', 'Active')
                ->pluck('subclassID')
                ->map(fn ($id) => (int) $id)
                ->all();
            foreach ($subclassIDs as $subclassID) {
                $studentIds = array_merge(
                    $studentIds,
                    $enrollmentService->studentIDsInSubclass($subclassID, $schoolID, 'Active')
                );
            }
            $studentIds = array_values(array_unique(array_map('intval', $studentIds)));
        } else {
            $studentIds = $enrollmentService->studentIDsInSubclass(
                (int) $scope['subclassID'],
                $schoolID,
                'Active'
            );
        }

        if (empty($studentIds)) {
            return [];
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

        $phones = $parents->pluck('phone')->filter()->values()->all();
        $existingUsernames = $phones
            ? User::whereIn('name', $phones)->pluck('name')->all()
            : [];

        // Map studentID → class label from enrollments (subclassID often null on students)
        $placements = DB::table('student_enrollments as e')
            ->join('subclasses as sc', 'sc.subclassID', '=', 'e.subclassID')
            ->join('classes as c', 'c.classID', '=', 'sc.classID')
            ->whereIn('e.studentID', $studentIds)
            ->where('e.status', 'Active')
            ->orderByDesc('e.enrollmentID')
            ->get(['e.studentID', 'e.subclassID', 'c.class_name', 'sc.subclass_name']);

        $placementByStudent = [];
        foreach ($placements as $p) {
            $sid = (int) $p->studentID;
            if (!isset($placementByStudent[$sid])) {
                $placementByStudent[$sid] = $p;
            }
        }

        return $parents->map(function (ParentModel $parent) use ($existingUsernames, $placementByStudent, $studentIds) {
            $linked = $parent->students ? $parent->students->whereIn('studentID', $studentIds) : collect();
            $studentNames = $linked->map(function ($s) {
                return trim($s->first_name.' '.($s->middle_name ? $s->middle_name.' ' : '').$s->last_name);
            })->filter()->implode(', ');

            $photoUrl = $this->photoUrl($parent->photo, $parent->gender);

            return [
                'parentID' => (int) $parent->parentID,
                'first_name' => $parent->first_name,
                'middle_name' => $parent->middle_name,
                'last_name' => $parent->last_name,
                'full_name' => $this->fullName($parent),
                'phone' => $parent->phone,
                'email' => $parent->email,
                'occupation' => $parent->occupation,
                'national_id' => $parent->national_id,
                'address' => $parent->address,
                'gender' => $parent->gender,
                'photo' => $photoUrl,
                'photo_url' => $photoUrl,
                'student_count' => $linked->count(),
                'student_count_in_class' => $linked->count(),
                'parent_of' => $studentNames !== '' ? $studentNames : 'N/A',
                'has_account' => in_array($parent->phone, $existingUsernames, true),
                'students' => $linked->map(function ($s) use ($placementByStudent) {
                    $place = $placementByStudent[(int) $s->studentID] ?? null;
                    $label = $place
                        ? trim($place->class_name.' '.($place->subclass_name ?? ''))
                        : null;

                    return [
                        'studentID' => (int) $s->studentID,
                        'admission_number' => $s->admission_number,
                        'full_name' => trim($s->first_name.' '.($s->middle_name ? $s->middle_name.' ' : '').$s->last_name),
                        'subclassID' => $place ? (int) $place->subclassID : ($s->subclassID ? (int) $s->subclassID : null),
                        'subclass_name' => $label ?: 'N/A',
                    ];
                })->values()->all(),
                'actions' => [
                    'detail' => 'GET /my-class/parents/detail/'.(int) $parent->parentID,
                    'edit' => 'GET /my-class/parents/edit/'.(int) $parent->parentID,
                    'delete' => 'DELETE /my-class/parents/'.(int) $parent->parentID,
                ],
            ];
        })->values()->all();
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    private function parentStudentsWithPlacement(int $schoolID, int $parentID): array
    {
        $students = DB::table('students as s')
            ->where('s.schoolID', $schoolID)
            ->where('s.parentID', $parentID)
            ->select('s.studentID', 's.admission_number', 's.first_name', 's.middle_name', 's.last_name', 's.subclassID')
            ->orderBy('s.first_name')
            ->get();

        if ($students->isEmpty()) {
            return [];
        }

        $ids = $students->pluck('studentID')->map(fn ($id) => (int) $id)->all();
        $placements = DB::table('student_enrollments as e')
            ->join('subclasses as sc', 'sc.subclassID', '=', 'e.subclassID')
            ->join('classes as c', 'c.classID', '=', 'sc.classID')
            ->whereIn('e.studentID', $ids)
            ->where('e.status', 'Active')
            ->orderByDesc('e.enrollmentID')
            ->get(['e.studentID', 'e.subclassID', 'c.class_name', 'sc.subclass_name']);

        $byStudent = [];
        foreach ($placements as $p) {
            $sid = (int) $p->studentID;
            if (!isset($byStudent[$sid])) {
                $byStudent[$sid] = $p;
            }
        }

        return $students->map(function ($s) use ($byStudent) {
            $place = $byStudent[(int) $s->studentID] ?? null;
            $label = $place
                ? trim($place->class_name.' '.($place->subclass_name ?? ''))
                : null;

            return [
                'studentID' => (int) $s->studentID,
                'admission_number' => $s->admission_number,
                'full_name' => trim($s->first_name.' '.($s->middle_name ? $s->middle_name.' ' : '').$s->last_name),
                'subclassID' => $place ? (int) $place->subclassID : ($s->subclassID ? (int) $s->subclassID : null),
                'subclass_name' => $label ?: 'N/A',
            ];
        })->all();
    }

    /** @return array<string,mixed> */
    private function callPdfPayload(int $subclassID): array
    {
        try {
            $result = app()->call(
                [app(ManageParentsController::class), 'get_parents_for_pdf'],
                ['subclassID' => $subclassID]
            );
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            $result = $e->getResponse();
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        if ($result instanceof JsonResponse) {
            return $result->getData(true) ?: ['success' => false];
        }

        return ['success' => false, 'message' => 'Unexpected PDF response'];
    }

    private function fullName(ParentModel $parent): string
    {
        return trim(implode(' ', array_filter([
            $parent->first_name,
            $parent->middle_name,
            $parent->last_name,
        ])));
    }

    private function photoUrl(?string $photo, $gender = null): ?string
    {
        if (!$photo) {
            return null;
        }

        try {
            return UserImageUrl::forGender($photo, $gender);
        } catch (\Throwable $e) {
            if (str_starts_with($photo, 'http')) {
                return $photo;
            }

            return asset('userImages/'.ltrim($photo, '/'));
        }
    }

    /**
     * @return array{0:?array,1:?JsonResponse}
     */
    private function resolveScope(Request $request, int $teacherID, int $schoolID): array
    {
        $isCoordinator = filter_var($request->input('coordinator'), FILTER_VALIDATE_BOOLEAN)
            || $request->input('coordinator') === 'true';

        if ($isCoordinator) {
            $classID = (int) $request->input('classID', 0);
            if ($classID <= 0) {
                return [null, response()->json([
                    'success' => false,
                    'error' => 'classID is required for coordinator view',
                    'error_code' => 'class_required',
                ], 422)];
            }

            $mainClass = ClassModel::where('classID', $classID)
                ->where('schoolID', $schoolID)
                ->where('teacherID', $teacherID)
                ->first();

            if (!$mainClass) {
                return [null, response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access to this class',
                    'error_code' => 'forbidden_class',
                ], 403)];
            }

            return [[
                'role' => 'coordinator',
                'classID' => $classID,
                'subclassID' => null,
                'class' => [
                    'classID' => $classID,
                    'class_name' => $mainClass->class_name,
                    'display_name' => $mainClass->class_name.' (Coordinator)',
                ],
            ], null];
        }

        $subclassID = (int) $request->input('subclassID', $request->route('subclassID') ?: 0);
        if ($subclassID <= 0) {
            return [null, response()->json([
                'success' => false,
                'error' => 'subclassID is required',
                'error_code' => 'subclass_required',
            ], 422)];
        }

        $subclass = Subclass::with('class')->find($subclassID);
        if (!$subclass || !$subclass->class || (int) $subclass->class->schoolID !== $schoolID) {
            return [null, response()->json([
                'success' => false,
                'error' => 'Unauthorized access to this class',
                'error_code' => 'forbidden_subclass',
            ], 403)];
        }

        $isOwner = (int) $subclass->teacherID === $teacherID;
        $isCoord = ClassModel::where('classID', $subclass->classID)
            ->where('teacherID', $teacherID)
            ->where('schoolID', $schoolID)
            ->exists();

        if (!$isOwner && !$isCoord) {
            return [null, response()->json([
                'success' => false,
                'error' => 'Unauthorized access to this class',
                'error_code' => 'forbidden_subclass',
            ], 403)];
        }

        $stream = trim((string) $subclass->subclass_name);
        $display = $stream === ''
            ? $subclass->class->class_name
            : trim($subclass->class->class_name.' '.$stream);

        return [[
            'role' => 'class_teacher',
            'classID' => (int) $subclass->classID,
            'subclassID' => (int) $subclass->subclassID,
            'class' => [
                'subclassID' => (int) $subclass->subclassID,
                'subclass_name' => $subclass->subclass_name,
                'classID' => (int) $subclass->classID,
                'class_name' => $subclass->class->class_name,
                'display_name' => $display,
            ],
        ], null];
    }

    /** @param  array<string,mixed>  $scope */
    private function scopeQuery(array $scope): string
    {
        if (($scope['role'] ?? '') === 'coordinator') {
            return 'classID='.$scope['classID'].'&coordinator=true';
        }

        return 'subclassID='.$scope['subclassID'];
    }

    /** @return array{0:?int,1:?int,2:?JsonResponse} */
    private function auth(): array
    {
        $teacherID = (int) Session::get('teacherID');
        $schoolID = (int) Session::get('schoolID');
        $userType = Session::get('user_type');

        if ($userType !== 'Teacher' || !$teacherID || !$schoolID) {
            return [null, null, response()->json(['success' => false, 'error' => 'Unauthorized'], 401)];
        }

        return [$teacherID, $schoolID, null];
    }
}
