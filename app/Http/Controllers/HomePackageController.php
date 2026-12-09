<?php

namespace App\Http\Controllers;

use App\Models\HomePackage;
use App\Models\Holiday;
use App\Models\ParentHomePackageNotification;
use App\Models\School;
use App\Models\Student;
use App\Support\ClassLevelOrder;
use App\Models\ClassSubject;
use App\Models\ClassModel;
use App\Models\HomePackageReleaser;
use App\Models\Subclass;
use App\Models\Teacher;
use App\Services\HomePackageAccessService;
use App\Services\SelectedAcademicYearService;
use App\Support\MobileApi;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class HomePackageController extends Controller
{
    private function ayService(): SelectedAcademicYearService
    {
        return app(SelectedAcademicYearService::class);
    }

    private function resolveYearIdForLevel(string $level, ?int $schoolID = null): ?int
    {
        $ctx = $this->ayService()->headerContext($schoolID);

        if ($level === 'A_Level') {
            return $ctx['selected_a_level_academic_yearID']
                ? (int) $ctx['selected_a_level_academic_yearID']
                : null;
        }

        if ($level === 'Primary') {
            return $ctx['selected_academic_yearID']
                ? (int) $ctx['selected_academic_yearID']
                : null;
        }

        return $ctx['selected_o_level_academic_yearID']
            ? (int) $ctx['selected_o_level_academic_yearID']
            : ($ctx['selected_academic_yearID'] ? (int) $ctx['selected_academic_yearID'] : null);
    }

    private function normalizeLevel(?string $level, ?int $schoolID = null): string
    {
        $ctx = $this->ayService()->headerContext($schoolID);
        $mode = $ctx['mode'] ?? 'none';

        if ($mode === 'primary') {
            return 'Primary';
        }

        if ($level === 'A_Level' && ($ctx['has_a_level'] ?? false)) {
            return 'A_Level';
        }

        return 'O_Level';
    }

    private function levelFromClassName(?string $className, ?int $schoolID = null): string
    {
        $ctx = $this->ayService()->headerContext($schoolID);
        if (($ctx['mode'] ?? '') === 'primary') {
            return 'Primary';
        }
        if ($this->ayService()->isALevelClassName($className)) {
            return 'A_Level';
        }

        return 'O_Level';
    }

    /**
     * Class subject owned/taught by this teacher.
     */
    private function ownedClassSubject(int $classSubjectID, int $teacherID): ?ClassSubject
    {
        return ClassSubject::with(['subject', 'class', 'subclass.class'])
            ->where('class_subjectID', $classSubjectID)
            ->where('status', 'Active')
            ->where(function ($q) use ($teacherID) {
                $q->where('teacherID', $teacherID)
                    ->orWhereHas('componentTeachers', function ($cq) use ($teacherID) {
                        $cq->where('teacherID', $teacherID);
                    });
            })
            ->first();
    }

    /**
     * Class-subject IDs relevant to a parent's active children.
     *
     * @return array{class_subject_ids: list<int>, subject_ids: list<int>, subclass_ids: list<int>}
     */
    private function parentChildrenSubjectScope(int $parentID, int $schoolID): array
    {
        $students = Student::where('parentID', $parentID)
            ->where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->get(['studentID', 'subclassID']);

        $subclassIds = $students->pluck('subclassID')->filter()->map(fn ($id) => (int) $id)->unique()->values()->all();

        if (empty($subclassIds)) {
            return ['class_subject_ids' => [], 'subject_ids' => [], 'subclass_ids' => [], 'class_ids' => []];
        }

        $childClassIds = \App\Models\Subclass::whereIn('subclassID', $subclassIds)
            ->pluck('classID')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $classSubjects = ClassSubject::where('status', 'Active')
            ->where(function ($q) use ($subclassIds) {
                $q->whereIn('subclassID', $subclassIds)
                    ->orWhere(function ($q2) use ($subclassIds) {
                        // Whole-class assignments (all streams)
                        $classIds = \App\Models\Subclass::whereIn('subclassID', $subclassIds)
                            ->pluck('classID')
                            ->filter()
                            ->unique()
                            ->all();
                        if (!empty($classIds)) {
                            $q2->whereNull('subclassID')->whereIn('classID', $classIds);
                        } else {
                            $q2->whereRaw('1=0');
                        }
                    });
            })
            ->get(['class_subjectID', 'subjectID']);

        return [
            'class_subject_ids' => $classSubjects->pluck('class_subjectID')->map(fn ($id) => (int) $id)->unique()->values()->all(),
            'subject_ids' => $classSubjects->pluck('subjectID')->map(fn ($id) => (int) $id)->unique()->values()->all(),
            'subclass_ids' => $subclassIds,
            'class_ids' => $childClassIds,
        ];
    }

    /**
     * Limit a HomePackage query to what a parent may see:
     *  - legacy per-subject packages for the children's class subjects, and
     *  - packages released for the whole class (all streams) or the child's stream.
     */
    private function applyParentVisibility($query, array $scope)
    {
        $classSubjectIds = $scope['class_subject_ids'] ?? [];
        $subclassIds = $scope['subclass_ids'] ?? [];
        $classIds = $scope['class_ids'] ?? [];

        return $query->where(function ($q) use ($classSubjectIds, $subclassIds, $classIds) {
            $hasCondition = false;

            if (!empty($classSubjectIds)) {
                $q->whereIn('class_subjectID', $classSubjectIds);
                $hasCondition = true;
            }

            if (!empty($subclassIds) || !empty($classIds)) {
                $method = $hasCondition ? 'orWhere' : 'where';
                $q->{$method}(function ($rq) use ($subclassIds, $classIds) {
                    $rq->whereNull('class_subjectID')
                        ->where(function ($cq) use ($subclassIds, $classIds) {
                            if (!empty($subclassIds)) {
                                $cq->whereIn('subclassID', $subclassIds);
                            }
                            if (!empty($classIds)) {
                                $cq->orWhere(function ($aq) use ($classIds) {
                                    $aq->whereNull('subclassID')->whereIn('classID', $classIds);
                                });
                            }
                        });
                });
                $hasCondition = true;
            }

            if (!$hasCondition) {
                $q->whereRaw('1=0');
            }
        });
    }

    private function packageClassLabel(HomePackage $p): string
    {
        if ($p->classSubject) {
            if ($p->classSubject->subclass && $p->classSubject->subclass->class) {
                return $p->classSubject->subclass->class->class_name.' - '.$p->classSubject->subclass->subclass_name;
            }
            if ($p->classSubject->class) {
                return $p->classSubject->class->class_name.' - All';
            }
        }

        if ($p->subclass && $p->subclass->class) {
            return $p->subclass->class->class_name.' - '.$p->subclass->subclass_name;
        }

        if ($p->classModel) {
            return $p->classModel->class_name.' - All';
        }

        return '-';
    }

    private function packageReleasedByLabel(HomePackage $p): string
    {
        if ($p->teacher) {
            $name = trim(($p->teacher->first_name ?? '').' '.($p->teacher->last_name ?? ''));
            if ($name !== '') {
                return $name;
            }
        }

        if (!empty($p->released_by_name)) {
            return $p->released_by_name;
        }

        return $p->released_by_type === 'admin' ? 'School Administration' : '-';
    }

    /**
     * Subjects the teacher can open Home Package for (picker — same cards as /teacherSubjects).
     */
    public function teacherSubjects(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        $teacherID = (int) Session::get('teacherID');
        if (!$schoolID || !$teacherID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $yearIds = $this->ayService()->selectedYearIds($schoolID);

        $classSubjects = ClassSubject::with([
            'subject',
            'class',
            'subclass.class',
        ])
            ->where('status', 'Active')
            ->where(function ($q) use ($teacherID) {
                $q->where('teacherID', $teacherID)
                    ->orWhereHas('componentTeachers', function ($cq) use ($teacherID) {
                        $cq->where('teacherID', $teacherID);
                    });
            })
            ->whereHas('subject', function ($q) {
                $q->where('status', 'Active');
            })
            ->orderBy('class_subjectID')
            ->get()
            ->filter(fn ($cs) => $cs->subject !== null)
            ->values();

        $packageCounts = [];
        if ($classSubjects->isNotEmpty()) {
            $ids = $classSubjects->pluck('class_subjectID')->map(fn ($id) => (int) $id)->all();
            $countQuery = HomePackage::where('schoolID', $schoolID)
                ->where('teacherID', $teacherID)
                ->whereIn('class_subjectID', $ids);
            if (!empty($yearIds)) {
                $countQuery->whereIn('academic_yearID', $yearIds);
            }
            $packageCounts = $countQuery
                ->selectRaw('class_subjectID, COUNT(*) as packages_count')
                ->groupBy('class_subjectID')
                ->pluck('packages_count', 'class_subjectID')
                ->map(fn ($n) => (int) $n)
                ->all();
        }

        $subjects = $classSubjects->map(function (ClassSubject $cs) use ($schoolID, $packageCounts) {
            $className = null;
            if ($cs->subclass && $cs->subclass->class) {
                $className = $cs->subclass->class->class_name.' - '.$cs->subclass->subclass_name;
            } elseif ($cs->class) {
                $className = $cs->class->class_name.' - All subclasses';
            } else {
                $className = 'N/A';
            }

            $level = $this->normalizeLevel(
                $this->levelFromClassName(
                    optional(optional($cs->subclass)->class)->class_name ?? optional($cs->class)->class_name,
                    $schoolID
                ),
                $schoolID
            );

            return [
                'class_subjectID' => (int) $cs->class_subjectID,
                'subjectID' => (int) $cs->subjectID,
                'subject_name' => $cs->subject->subject_name ?? 'N/A',
                'subject_code' => $cs->subject->subject_code ?? '',
                'class_label' => $className,
                'classID' => $cs->classID ? (int) $cs->classID : null,
                'subclassID' => $cs->subclassID ? (int) $cs->subclassID : null,
                'level' => $level,
                'packages_count' => (int) ($packageCounts[(int) $cs->class_subjectID] ?? 0),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'subjects' => $subjects,
            'message' => $subjects->isEmpty()
                ? 'No teaching subjects assigned'
                : 'Select a subject to manage Home Package',
        ]);
    }

    /**
     * Holidays for teacher Home Package modal (by subject + level → header academic year).
     */
    public function holidaysForLevel(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        $teacherID = (int) Session::get('teacherID');
        if (!$schoolID || !$teacherID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $classSubjectID = (int) ($request->input('class_subjectID') ?: $request->route('classSubjectID') ?: 0);

        // Mobile (and preferred web): subject must be selected first.
        if ($classSubjectID <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }

        $classSubject = $this->ownedClassSubject($classSubjectID, $teacherID);
        if (!$classSubject) {
            return response()->json([
                'success' => false,
                'error' => 'You do not have permission for this subject',
            ], 403);
        }

        $className = optional(optional($classSubject->subclass)->class)->class_name
            ?? optional($classSubject->class)->class_name;

        $level = $this->normalizeLevel($this->levelFromClassName($className, $schoolID), $schoolID);

        $yearId = $this->resolveYearIdForLevel($level, $schoolID);
        if (!$yearId) {
            return response()->json([
                'success' => true,
                'holidays' => [],
                'message' => 'No academic year selected in the header',
                'academic_yearID' => null,
                'level' => $level,
            ]);
        }

        $holidays = Holiday::where('schoolID', $schoolID)
            ->where(function ($q) use ($yearId) {
                $q->where('academic_yearID', $yearId)->orWhereNull('academic_yearID');
            })
            ->orderBy('start_date')
            ->get(['holidayID', 'holiday_name', 'start_date', 'end_date', 'type', 'academic_yearID']);

        $existing = HomePackage::where('schoolID', $schoolID)
            ->where('teacherID', $teacherID)
            ->where('academic_yearID', $yearId)
            ->where('class_subjectID', $classSubjectID)
            ->pluck('holidayID')
            ->map(fn ($id) => (int) $id)
            ->all();

        $items = $holidays->map(function ($h) use ($existing) {
            return [
                'holidayID' => (int) $h->holidayID,
                'holiday_name' => $h->holiday_name,
                'start_date' => optional($h->start_date)->format('Y-m-d'),
                'end_date' => optional($h->end_date)->format('Y-m-d'),
                'type' => $h->type,
                'has_package' => in_array((int) $h->holidayID, $existing, true),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'holidays' => $items,
            'academic_yearID' => $yearId,
            'level' => $level,
            'subject_name' => $classSubject->subject->subject_name ?? null,
            'class_subjectID' => $classSubjectID ?: null,
        ]);
    }

    /**
     * List teacher's home packages for a subject (filter by holiday / year from header).
     */
    public function teacherIndex(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        $teacherID = (int) Session::get('teacherID');
        if (!$schoolID || !$teacherID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $yearIds = $this->ayService()->selectedYearIds($schoolID);
        $holidayID = (int) $request->input('holidayID', 0);
        $classSubjectID = (int) ($request->input('class_subjectID') ?: $request->route('classSubjectID') ?: 0);

        if ($classSubjectID <= 0) {
            return response()->json([
                'success' => false,
                'error' => 'Select a subject first (class_subjectID is required).',
                'error_code' => 'subject_required',
            ], 422);
        }

        $classSubject = $this->ownedClassSubject($classSubjectID, $teacherID);
        if (!$classSubject) {
            return response()->json([
                'success' => false,
                'error' => 'You do not have permission for this subject',
            ], 403);
        }

        $query = HomePackage::with(['holiday', 'academicYear', 'subject', 'classSubject.subclass.class', 'classSubject.class'])
            ->where('schoolID', $schoolID)
            ->where('teacherID', $teacherID)
            ->where('class_subjectID', $classSubjectID);

        if (!empty($yearIds)) {
            $query->whereIn('academic_yearID', $yearIds);
        }

        if ($holidayID > 0) {
            $query->where('holidayID', $holidayID);
        }

        $packages = $query->orderByDesc('created_at')->get()->map(function (HomePackage $p) {
            $classLabel = '-';
            if ($p->classSubject) {
                if ($p->classSubject->subclass && $p->classSubject->subclass->class) {
                    $classLabel = $p->classSubject->subclass->class->class_name.' - '.$p->classSubject->subclass->subclass_name;
                } elseif ($p->classSubject->class) {
                    $classLabel = $p->classSubject->class->class_name.' - All';
                }
            }

            return [
                'home_packageID' => $p->home_packageID,
                'title' => $p->title ?? '',
                'original_filename' => $p->original_filename,
                'level' => $p->level,
                'level_label' => $p->levelLabel(),
                'subject_name' => $p->subject->subject_name ?? '-',
                'class_label' => $classLabel,
                'class_subjectID' => $p->class_subjectID,
                'holidayID' => $p->holidayID,
                'holiday_name' => $p->holiday->holiday_name ?? '-',
                'holiday_dates' => $p->holiday
                    ? (optional($p->holiday->start_date)->format('d/m/Y') . ' - ' . optional($p->holiday->end_date)->format('d/m/Y'))
                    : '-',
                'academic_yearID' => $p->academic_yearID,
                'year_label' => $p->academicYear->year_name
                    ?? ($p->academicYear->year ?? '-'),
                'mime_type' => $p->mime_type,
                'created_at' => optional($p->created_at)->format('d/m/Y H:i'),
                'view_url' => MobileApi::packageViewUrl((int) $p->home_packageID),
                'download_url' => MobileApi::packageDownloadUrl((int) $p->home_packageID),
            ];
        });

        return response()->json(['success' => true, 'packages' => $packages]);
    }

    public function store(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        $teacherID = (int) Session::get('teacherID');
        if (!$schoolID || !$teacherID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Home packages are now released per class by the admin or an assigned teacher.
        return response()->json([
            'error' => 'Home packages are released from the Home Package Release page by the admin or an assigned teacher.',
        ], 403);
    }

    public function update(Request $request, $homePackageID)
    {
        $schoolID = (int) Session::get('schoolID');
        $teacherID = (int) Session::get('teacherID');
        if (!$schoolID || !$teacherID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $package = HomePackage::where('home_packageID', $homePackageID)
            ->where('schoolID', $schoolID)
            ->where('teacherID', $teacherID)
            ->first();

        if (!$package) {
            return response()->json(['error' => 'Home package not found'], 404);
        }

        $request->validate([
            'title' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'holidayID' => 'nullable|integer',
            'class_subjectID' => 'nullable|integer',
        ]);

        try {
            if ($request->filled('title')) {
                $package->title = $request->input('title');
            }

            $classSubjectID = (int) ($request->input('class_subjectID') ?: $package->class_subjectID);
            $classSubject = $this->ownedClassSubject($classSubjectID, $teacherID);
            if (!$classSubject) {
                return response()->json(['error' => 'You do not have permission for this subject'], 403);
            }

            $className = optional(optional($classSubject->subclass)->class)->class_name
                ?? optional($classSubject->class)->class_name;
            $level = $this->normalizeLevel($this->levelFromClassName($className, $schoolID), $schoolID);
            $yearId = $this->resolveYearIdForLevel($level, $schoolID) ?: (int) $package->academic_yearID;
            $holidayID = (int) ($request->input('holidayID') ?: $package->holidayID);

            $holiday = Holiday::where('schoolID', $schoolID)
                ->where('holidayID', $holidayID)
                ->where(function ($q) use ($yearId) {
                    $q->where('academic_yearID', $yearId)->orWhereNull('academic_yearID');
                })
                ->first();

            if (!$holiday) {
                return response()->json(['error' => 'Holiday not found'], 404);
            }

            $dup = HomePackage::where('teacherID', $teacherID)
                ->where('holidayID', $holiday->holidayID)
                ->where('class_subjectID', $classSubject->class_subjectID)
                ->where('home_packageID', '!=', $package->home_packageID)
                ->exists();
            if ($dup) {
                return response()->json(['error' => 'A home package already exists for this subject and holiday'], 422);
            }

            $package->holidayID = $holiday->holidayID;
            $package->level = $level;
            $package->academic_yearID = $yearId;
            $package->subjectID = $classSubject->subjectID;
            $package->class_subjectID = $classSubject->class_subjectID;

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $originalName = $file->getClientOriginalName();
                $mimeType = $file->getClientMimeType();
                $fileSize = $file->getSize();
                $fileName = time().'_'.$originalName;
                $uploadPath = $this->resolveHomePackageUploadPath();

                if ($package->file_path) {
                    $this->deleteHomePackageFile($package->file_path, $uploadPath);
                }

                $file->move($uploadPath, $fileName);
                $package->file_path = 'home_packages/'.$fileName;
                $package->original_filename = $originalName;
                $package->mime_type = $mimeType;
                $package->file_size = $fileSize;
                if (!$request->filled('title')) {
                    $package->title = pathinfo($originalName, PATHINFO_FILENAME);
                }
            }

            $package->save();

            return response()->json([
                'success' => true,
                'message' => 'Home package updated successfully',
                'package' => $package,
            ]);
        } catch (\Exception $e) {
            Log::error('Home package update failed: '.$e->getMessage());

            return response()->json([
                'error' => 'Failed to update. Please try again.',
            ], 500);
        }
    }

    public function destroy($homePackageID)
    {
        $schoolID = (int) Session::get('schoolID');
        $teacherID = (int) Session::get('teacherID');
        if (!$schoolID || !$teacherID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $package = HomePackage::where('home_packageID', $homePackageID)
            ->where('schoolID', $schoolID)
            ->where('teacherID', $teacherID)
            ->first();

        if (!$package) {
            return response()->json(['error' => 'Home package not found'], 404);
        }

        ParentHomePackageNotification::where('home_packageID', $package->home_packageID)->delete();

        if ($package->file_path) {
            $this->deleteHomePackageFile(
                $package->file_path,
                $this->resolveHomePackageUploadPath()
            );
        }

        $package->delete();

        return response()->json(['success' => true, 'message' => 'Home package deleted successfully']);
    }

    // ------------------------------------------------------------------
    // Home Package Release (admin or assigned teacher releases per class)
    // ------------------------------------------------------------------

    private function releaseAccess(): HomePackageAccessService
    {
        return app(HomePackageAccessService::class);
    }

    /**
     * @return array{type:string,name:string,teacherID:?int}
     */
    private function releaseActor(int $schoolID): array
    {
        if ($this->releaseAccess()->isAdmin()) {
            return [
                'type' => 'admin',
                'name' => (string) (Session::get('admin_name') ?: Session::get('user_name') ?: 'School Administration'),
                'teacherID' => null,
            ];
        }

        $teacherID = (int) Session::get('teacherID');
        $teacher = Teacher::where('id', $teacherID)->where('schoolID', $schoolID)->first();
        $name = $teacher
            ? trim(($teacher->first_name ?? '').' '.($teacher->last_name ?? ''))
            : (string) Session::get('teacher_name');

        return ['type' => 'teacher', 'name' => $name ?: 'Teacher', 'teacherID' => $teacherID];
    }

    private function releaseDenied(Request $request)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['error' => 'You are not allowed to release home packages.'], 403);
        }

        $userType = Session::get('user_type');
        $target = $userType === 'Admin'
            ? 'AdminDashboard'
            : ($userType === 'Teacher' ? 'teachersDashboard' : 'login');

        return redirect()->route($target)->with('error', 'You are not allowed to release home packages.');
    }

    public function releaseIndex(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID || !$this->releaseAccess()->canRelease()) {
            return $this->releaseDenied($request);
        }

        $classes = $this->releaseClasses($schoolID);

        $subclassesByClass = Subclass::whereIn('classID', $classes->pluck('classID'))
            ->where('status', 'Active')
            ->orderBy('subclass_name')
            ->get(['subclassID', 'classID', 'subclass_name'])
            ->groupBy('classID');

        $subjectsByClass = $classes->mapWithKeys(function ($c) {
            return [(int) $c->classID => $this->releaseSubjectsForClass((int) $c->classID)];
        });

        $isAdmin = $this->releaseAccess()->isAdmin();
        $releasers = collect();
        $availableTeachers = collect();

        if ($isAdmin && Schema::hasTable('home_package_releasers')) {
            $releasers = HomePackageReleaser::with('teacher')
                ->where('schoolID', $schoolID)
                ->orderByDesc('created_at')
                ->get();

            $assignedIds = $releasers->pluck('teacherID')->all();
            $availableTeachers = Teacher::where('schoolID', $schoolID)
                ->where('status', 'Active')
                ->whereNotIn('id', $assignedIds)
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(['id', 'first_name', 'middle_name', 'last_name', 'employee_number']);
        }

        return view('Admin.home_package_release', compact(
            'classes',
            'subclassesByClass',
            'subjectsByClass',
            'isAdmin',
            'releasers',
            'availableTeachers'
        ));
    }

    /**
     * Classes this school offers, ordered Form One → Form Four (O-Level),
     * Form One → Form Six (when the school has A-Level), or Standard 1 → Standard 7 (Primary).
     */
    private function releaseClasses(int $schoolID)
    {
        $schoolType = (string) (School::where('schoolID', $schoolID)->value('school_type') ?: 'Secondary');
        $hasALevel = (bool) ($this->ayService()->headerContext($schoolID)['has_a_level'] ?? false)
            || strcasecmp($schoolType, 'Advanced') === 0;

        return ClassModel::where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->get(['classID', 'class_name'])
            ->filter(fn ($c) => ClassLevelOrder::isAllowed((string) $c->class_name, $schoolType, $hasALevel))
            ->sortBy(fn ($c) => ClassLevelOrder::number((string) $c->class_name, $schoolType))
            ->values();
    }

    /**
     * Subjects taught in a class (whole-class assignments and every stream).
     *
     * @return \Illuminate\Support\Collection<int, array{id:int,name:string,code:?string}>
     */
    private function releaseSubjectsForClass(int $classID)
    {
        $streamIds = Subclass::where('classID', $classID)->pluck('subclassID');

        return ClassSubject::with('subject:subjectID,subject_name,subject_code')
            ->where('status', 'Active')
            ->where(function ($q) use ($classID, $streamIds) {
                $q->where('classID', $classID)->orWhereIn('subclassID', $streamIds);
            })
            ->get()
            ->pluck('subject')
            ->filter()
            ->unique('subjectID')
            ->sortBy('subject_name')
            ->values()
            ->map(fn ($s) => [
                'id' => (int) $s->subjectID,
                'name' => (string) $s->subject_name,
                'code' => $s->subject_code,
            ]);
    }

    /**
     * Holidays (header academic year for the class level) for the release form.
     */
    public function releaseHolidays(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID || !$this->releaseAccess()->canRelease()) {
            return $this->releaseDenied($request);
        }

        $class = ClassModel::where('schoolID', $schoolID)
            ->where('classID', (int) $request->input('classID', 0))
            ->first();

        if (!$class) {
            return response()->json(['success' => true, 'holidays' => [], 'message' => 'Select a class first']);
        }

        $level = $this->normalizeLevel($this->levelFromClassName($class->class_name, $schoolID), $schoolID);
        $yearId = $this->resolveYearIdForLevel($level, $schoolID);
        if (!$yearId) {
            return response()->json([
                'success' => true,
                'holidays' => [],
                'message' => 'No academic year selected in the header',
                'academic_yearID' => null,
                'level' => $level,
            ]);
        }

        $holidays = Holiday::where('schoolID', $schoolID)
            ->where(function ($q) use ($yearId) {
                $q->where('academic_yearID', $yearId)->orWhereNull('academic_yearID');
            })
            ->orderBy('start_date')
            ->get(['holidayID', 'holiday_name', 'start_date', 'end_date', 'type']);

        return response()->json([
            'success' => true,
            'academic_yearID' => $yearId,
            'level' => $level,
            'holidays' => $holidays->map(fn ($h) => [
                'holidayID' => (int) $h->holidayID,
                'holiday_name' => $h->holiday_name,
                'start_date' => optional($h->start_date)->format('d/m/Y'),
                'end_date' => optional($h->end_date)->format('d/m/Y'),
                'type' => $h->type,
            ])->values(),
        ]);
    }

    public function releaseList(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID || !$this->releaseAccess()->canRelease()) {
            return $this->releaseDenied($request);
        }

        $yearIds = $this->ayService()->selectedYearIds($schoolID);
        $classID = (int) $request->input('classID', 0);
        $holidayID = (int) $request->input('holidayID', 0);

        $query = HomePackage::with(['holiday', 'academicYear', 'teacher', 'classModel', 'subclass.class', 'subject'])
            ->where('schoolID', $schoolID)
            ->whereNull('class_subjectID')
            ->whereNotNull('classID');

        if (!empty($yearIds)) {
            $query->whereIn('academic_yearID', $yearIds);
        }
        if ($classID > 0) {
            $query->where('classID', $classID);
        }
        if ($holidayID > 0) {
            $query->where('holidayID', $holidayID);
        }

        $packages = $query->orderByDesc('created_at')->get()->map(function (HomePackage $p) {
            return [
                'home_packageID' => $p->home_packageID,
                'title' => $p->title ?: $p->original_filename,
                'original_filename' => $p->original_filename,
                'subject_name' => $p->subject->subject_name ?? '-',
                'class_label' => $this->packageClassLabel($p),
                'level_label' => $p->levelLabel(),
                'holiday_name' => $p->holiday->holiday_name ?? '-',
                'holiday_dates' => $p->holiday
                    ? (optional($p->holiday->start_date)->format('d/m/Y').' - '.optional($p->holiday->end_date)->format('d/m/Y'))
                    : '-',
                'released_by' => $this->packageReleasedByLabel($p),
                'created_at' => optional($p->created_at)->format('d/m/Y H:i'),
                'view_url' => route('home_packages.view', $p->home_packageID),
                'download_url' => route('home_packages.download', $p->home_packageID),
            ];
        })->values();

        return response()->json(['success' => true, 'packages' => $packages]);
    }

    public function releaseStore(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID || !$this->releaseAccess()->canRelease()) {
            return $this->releaseDenied($request);
        }

        $request->validate([
            'classID' => 'required|integer',
            'subjectID' => 'required|integer',
            'subclassID' => 'nullable|integer',
            'holidayID' => 'required|integer',
            'title' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $class = ClassModel::where('schoolID', $schoolID)
            ->where('classID', (int) $request->classID)
            ->first();
        if (!$class) {
            return response()->json(['error' => 'Class not found'], 404);
        }

        $offeredClassIDs = $this->releaseClasses($schoolID)->pluck('classID')->map(fn ($id) => (int) $id)->all();
        if (!in_array((int) $class->classID, $offeredClassIDs, true)) {
            return response()->json(['error' => 'This class is not one of the levels offered by your school'], 422);
        }

        $subjectID = (int) $request->subjectID;
        $subjectTaught = $this->releaseSubjectsForClass((int) $class->classID)->contains('id', $subjectID);
        if (!$subjectTaught) {
            return response()->json(['error' => 'Selected subject is not taught in this class'], 422);
        }

        $subclassID = (int) $request->input('subclassID', 0);
        if ($subclassID > 0) {
            $subclass = Subclass::where('subclassID', $subclassID)->where('classID', $class->classID)->first();
            if (!$subclass) {
                return response()->json(['error' => 'Stream not found for this class'], 404);
            }
        }

        $level = $this->normalizeLevel($this->levelFromClassName($class->class_name, $schoolID), $schoolID);
        $yearId = $this->resolveYearIdForLevel($level, $schoolID);
        if (!$yearId) {
            return response()->json(['error' => 'Please select an academic year in the header first'], 422);
        }

        $holiday = Holiday::where('schoolID', $schoolID)
            ->where('holidayID', (int) $request->holidayID)
            ->where(function ($q) use ($yearId) {
                $q->where('academic_yearID', $yearId)->orWhereNull('academic_yearID');
            })
            ->first();
        if (!$holiday) {
            return response()->json(['error' => 'Holiday not found for this academic year'], 404);
        }

        $actor = $this->releaseActor($schoolID);

        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();
            $fileName = time().'_'.preg_replace('/[^A-Za-z0-9._-]+/', '_', $originalName);
            $uploadPath = $this->resolveHomePackageUploadPath();
            $file->move($uploadPath, $fileName);

            $package = HomePackage::create([
                'schoolID' => $schoolID,
                'academic_yearID' => $yearId,
                'holidayID' => $holiday->holidayID,
                'subjectID' => $subjectID,
                'class_subjectID' => null,
                'classID' => $class->classID,
                'subclassID' => $subclassID > 0 ? $subclassID : null,
                'teacherID' => $actor['teacherID'],
                'released_by_type' => $actor['type'],
                'released_by_name' => $actor['name'],
                'level' => $level,
                'title' => $request->input('title') ?: pathinfo($originalName, PATHINFO_FILENAME),
                'file_path' => 'home_packages/'.$fileName,
                'original_filename' => $originalName,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
            ]);

            if (!$holiday->academic_yearID) {
                $holiday->academic_yearID = $yearId;
                $holiday->save();
            }

            $this->notifyParents($package);

            return response()->json([
                'success' => true,
                'message' => 'Home package released. Parents of the selected class can now see it.',
            ]);
        } catch (\Exception $e) {
            Log::error('Home package release failed: '.$e->getMessage());

            return response()->json(['error' => 'Failed to upload file. Please try again.'], 500);
        }
    }

    public function releaseDestroy(Request $request, $homePackageID)
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID || !$this->releaseAccess()->canRelease()) {
            return $this->releaseDenied($request);
        }

        $package = HomePackage::where('home_packageID', (int) $homePackageID)
            ->where('schoolID', $schoolID)
            ->whereNull('class_subjectID')
            ->whereNotNull('classID')
            ->first();

        if (!$package) {
            return response()->json(['error' => 'Home package not found'], 404);
        }

        ParentHomePackageNotification::where('home_packageID', $package->home_packageID)->delete();

        if ($package->file_path) {
            $this->deleteHomePackageFile($package->file_path, $this->resolveHomePackageUploadPath());
        }

        $package->delete();

        return response()->json(['success' => true, 'message' => 'Home package deleted']);
    }

    public function releaserStore(Request $request)
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID || !$this->releaseAccess()->isAdmin()) {
            return $this->releaseDenied($request);
        }

        $request->validate(['teacher_id' => 'required|integer']);

        $teacher = Teacher::where('id', (int) $request->teacher_id)
            ->where('schoolID', $schoolID)
            ->first();
        if (!$teacher) {
            return response()->json(['error' => 'Teacher not found'], 404);
        }

        HomePackageReleaser::updateOrCreate(
            ['schoolID' => $schoolID, 'teacherID' => $teacher->id],
            ['is_active' => true, 'assigned_by' => (string) (Session::get('admin_name') ?: Session::get('user_name') ?: 'Admin')]
        );

        return response()->json([
            'success' => true,
            'message' => trim($teacher->first_name.' '.$teacher->last_name).' can now release home packages.',
        ]);
    }

    public function releaserDestroy(Request $request, $releaserID)
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID || !$this->releaseAccess()->isAdmin()) {
            return $this->releaseDenied($request);
        }

        $releaser = HomePackageReleaser::where('releaserID', (int) $releaserID)
            ->where('schoolID', $schoolID)
            ->first();
        if (!$releaser) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $releaser->delete();

        return response()->json(['success' => true, 'message' => 'Assignment removed']);
    }

    public function viewFile($homePackageID)
    {
        return $this->serveHomePackageFile((int) $homePackageID, true);
    }

    public function downloadFile($homePackageID)
    {
        return $this->serveHomePackageFile((int) $homePackageID, false);
    }

    /**
     * Serve home package file (inline view or forced download) - same path resolution as exam papers.
     */
    private function serveHomePackageFile(int $homePackageID, bool $inline)
    {
        try {
            $package = $this->authorizePackageAccess($homePackageID);
            if (!$package || !$package->file_path) {
                abort(404, 'File not found');
            }

            $foundPath = $this->resolveExistingHomePackagePath($package->file_path);
            if (!$foundPath) {
                abort(404, 'File not found');
            }

            $fileName = $package->original_filename ?: basename($package->file_path);

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $foundPath) ?: ($package->mime_type ?: 'application/octet-stream');
            finfo_close($finfo);

            if ($inline || $mimeType === 'application/pdf') {
                return response()->file($foundPath, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="'.$fileName.'"',
                ]);
            }

            return response()->download($foundPath, $fileName);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error serving home package: '.$e->getMessage());
            abort(404, 'File not found');
        }
    }

    /**
     * Parent page: holidays that have uploaded home packages for children's subjects.
     */
    public function parentIndex()
    {
        $userType = strtolower((string) Session::get('user_type'));
        $schoolID = (int) Session::get('schoolID');
        $parentID = (int) Session::get('parentID');

        if ($userType !== 'parent' || !$schoolID || !$parentID) {
            return redirect()->route('login')->with('error', 'Unauthorized');
        }

        $yearIds = $this->ayService()->selectedYearIds($schoolID);
        $scope = $this->parentChildrenSubjectScope($parentID, $schoolID);

        $holidays = collect();
        if (!empty($scope['subclass_ids'])) {
            $query = $this->applyParentVisibility(
                HomePackage::with('holiday')->where('schoolID', $schoolID),
                $scope
            );

            if (!empty($yearIds)) {
                $query->whereIn('academic_yearID', $yearIds);
            }

            $holidays = $query->get()
                ->pluck('holiday')
                ->filter()
                ->unique('holidayID')
                ->sortBy('start_date')
                ->values();
        }

        if (request()->attributes->get('mobile_api')) {
            return response()->json([
                'success' => true,
                'message' => 'Home packages retrieved successfully',
                'data' => [
                    'holidays' => $holidays->map(function ($holiday) {
                        return [
                            'holidayID' => $holiday->holidayID,
                            'holiday_name' => $holiday->holiday_name,
                            'start_date' => optional($holiday->start_date)->format('Y-m-d'),
                            'end_date' => optional($holiday->end_date)->format('Y-m-d'),
                        ];
                    })->values(),
                ],
            ]);
        }

        return view('Parents.home_packages', compact('holidays', 'yearIds'));
    }

    /**
     * Parent AJAX: packages for a holiday across all of the child's subjects.
     */
    public function parentHolidayPackages(Request $request, $holidayID)
    {
        $schoolID = (int) Session::get('schoolID');
        $parentID = (int) Session::get('parentID');
        if (!$schoolID || !$parentID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $yearIds = $this->ayService()->selectedYearIds($schoolID);
        $scope = $this->parentChildrenSubjectScope($parentID, $schoolID);
        $classSubjectIds = $scope['class_subject_ids'];

        $holiday = Holiday::where('schoolID', $schoolID)
            ->where('holidayID', (int) $holidayID)
            ->first();

        if (!$holiday) {
            return response()->json(['error' => 'Holiday not found'], 404);
        }

        if (empty($scope['subclass_ids'])) {
            return response()->json([
                'success' => true,
                'holiday' => [
                    'holidayID' => $holiday->holidayID,
                    'holiday_name' => $holiday->holiday_name,
                    'dates' => optional($holiday->start_date)->format('d/m/Y').' - '.optional($holiday->end_date)->format('d/m/Y'),
                ],
                'packages' => [],
            ]);
        }

        $query = $this->applyParentVisibility(
            HomePackage::with([
                'subject', 'teacher', 'classSubject.subclass.class', 'classSubject.class',
                'classModel', 'subclass.class',
            ])
                ->where('schoolID', $schoolID)
                ->where('holidayID', $holiday->holidayID),
            $scope
        );

        if (!empty($yearIds)) {
            $query->whereIn('academic_yearID', $yearIds);
        }

        $packages = $query->orderBy('subjectID')->orderByDesc('created_at')->get()->map(function (HomePackage $p) {
            $classLabel = $this->packageClassLabel($p);

            return [
                'home_packageID' => $p->home_packageID,
                'title' => $p->title ?: $p->original_filename,
                'original_filename' => $p->original_filename,
                'subject_name' => $p->subject->subject_name ?? __('parent.home_package'),
                'subject_code' => $p->subject->subject_code ?? null,
                'class_label' => $classLabel,
                'teacher_name' => $this->packageReleasedByLabel($p),
                'view_url' => MobileApi::packageViewUrl((int) $p->home_packageID),
                'download_url' => MobileApi::packageDownloadUrl((int) $p->home_packageID),
            ];
        });

        return response()->json([
            'success' => true,
            'holiday' => [
                'holidayID' => $holiday->holidayID,
                'holiday_name' => $holiday->holiday_name,
                'dates' => optional($holiday->start_date)->format('d/m/Y').' - '.optional($holiday->end_date)->format('d/m/Y'),
            ],
            'packages' => $packages,
        ]);
    }

    public function parentNotifications()
    {
        $schoolID = (int) Session::get('schoolID');
        $parentID = (int) Session::get('parentID');
        if (!$schoolID || !$parentID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $notifications = ParentHomePackageNotification::with([
            'homePackage.holiday',
            'homePackage.teacher',
            'homePackage.subject',
            'homePackage.academicYear',
        ])
            ->where('schoolID', $schoolID)
            ->where('parentID', $parentID)
            ->orderByDesc('created_at')
            ->limit(30)
            ->get()
            ->map(function (ParentHomePackageNotification $n) {
                $p = $n->homePackage;
                $subject = $p->subject->subject_name ?? 'somo';
                $holiday = $p->holiday->holiday_name ?? '';
                $mime = strtolower((string) ($p->mime_type ?? ''));
                $filename = strtolower((string) ($p->original_filename ?? ''));
                $isPdf = str_contains($mime, 'pdf') || str_ends_with($filename, '.pdf');
                $isDoc = str_contains($mime, 'word')
                    || str_contains($mime, 'msword')
                    || str_contains($mime, 'officedocument')
                    || str_ends_with($filename, '.doc')
                    || str_ends_with($filename, '.docx');
                $fileKind = $isPdf ? 'pdf' : ($isDoc ? 'doc' : 'file');

                return [
                    'id' => $n->id,
                    'is_viewed' => (bool) $n->is_viewed,
                    'created_at' => optional($n->created_at)->diffForHumans(),
                    'message' => 'Kifurushi kipya cha masomo ya nyumbani'
                        . ($subject ? ' - '.$subject : '')
                        . ($holiday ? ' ('.$holiday.')' : ''),
                    'holiday_name' => $holiday ?: '-',
                    'subject_name' => $subject,
                    'level_label' => $p ? $p->levelLabel() : '-',
                    'teacher_name' => $p && $p->teacher
                        ? trim(($p->teacher->first_name ?? '') . ' ' . ($p->teacher->last_name ?? ''))
                        : '-',
                    'home_packageID' => $p->home_packageID ?? null,
                    'original_filename' => $p->original_filename ?? null,
                    'mime_type' => $p->mime_type ?? null,
                    'file_kind' => $fileKind,
                    'view_url' => $p ? route('home_packages.view', $p->home_packageID) : null,
                    'download_url' => $p ? route('home_packages.download', $p->home_packageID) : null,
                ];
            });

        $unread = ParentHomePackageNotification::where('schoolID', $schoolID)
            ->where('parentID', $parentID)
            ->where('is_viewed', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread' => $unread,
            'notifications' => $notifications,
        ]);
    }

    public function markNotificationRead(Request $request, $id = null)
    {
        $schoolID = (int) Session::get('schoolID');
        $parentID = (int) Session::get('parentID');
        if (!$schoolID || !$parentID) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($request->boolean('all') || $id === 'all') {
            ParentHomePackageNotification::where('schoolID', $schoolID)
                ->where('parentID', $parentID)
                ->where('is_viewed', false)
                ->update(['is_viewed' => true]);

            return response()->json(['success' => true, 'message' => 'Arifa zote zimesomwa']);
        }

        $n = ParentHomePackageNotification::where('id', $id)
            ->where('schoolID', $schoolID)
            ->where('parentID', $parentID)
            ->first();

        if (!$n) {
            return response()->json(['error' => 'Notification not found'], 404);
        }

        $n->is_viewed = true;
        $n->save();

        return response()->json(['success' => true]);
    }

    private function authorizePackageAccess(int $homePackageID): ?HomePackage
    {
        $schoolID = (int) Session::get('schoolID');
        $userType = strtolower((string) Session::get('user_type'));
        $teacherID = (int) Session::get('teacherID');
        $parentID = (int) Session::get('parentID');

        $package = HomePackage::where('home_packageID', $homePackageID)
            ->where('schoolID', $schoolID)
            ->first();

        if (!$package) {
            return null;
        }

        if (in_array($userType, ['admin', 'teacher', 'staff'], true)) {
            if ($userType === 'teacher' && (int) $package->teacherID !== $teacherID) {
                // Teachers may view their own packages, and class-wide releases
                // when they are assigned to release home packages.
                if (!$package->class_subjectID
                    && app(HomePackageAccessService::class)->isAssignedTeacher($schoolID, $teacherID)) {
                    return $package;
                }

                return null;
            }
            return $package;
        }

        if ($userType === 'parent' && $parentID) {
            $scope = $this->parentChildrenSubjectScope($parentID, $schoolID);
            if (empty($scope['subclass_ids'])) {
                return null;
            }
            if ($package->class_subjectID && in_array((int) $package->class_subjectID, $scope['class_subject_ids'], true)) {
                return $package;
            }
            // Released for a whole class or a stream
            if (!$package->class_subjectID && ($package->classID || $package->subclassID)) {
                if ($package->subclassID && in_array((int) $package->subclassID, $scope['subclass_ids'], true)) {
                    return $package;
                }
                if (!$package->subclassID && in_array((int) $package->classID, $scope['class_ids'], true)) {
                    return $package;
                }
            }
            // Legacy packages without class_subjectID: allow by subject if child takes it
            if (!$package->class_subjectID && $package->subjectID
                && in_array((int) $package->subjectID, $scope['subject_ids'], true)) {
                return $package;
            }

            return null;
        }

        return null;
    }

    private function notifyParents(HomePackage $package): void
    {
        $package->loadMissing(['classSubject']);
        $cs = $package->classSubject;

        // Class-wide release (no class subject) or legacy per-subject package
        $targetSubclassID = $cs ? $cs->subclassID : $package->subclassID;
        $targetClassID = $cs ? $cs->classID : $package->classID;

        if (!$cs && !$targetSubclassID && !$targetClassID) {
            return;
        }

        $studentQuery = Student::where('schoolID', $package->schoolID)
            ->where('status', 'Active')
            ->whereNotNull('parentID');

        if ($targetSubclassID) {
            $studentQuery->where('subclassID', $targetSubclassID);
        } elseif ($targetClassID) {
            $subclassIds = \App\Models\Subclass::where('classID', $targetClassID)->pluck('subclassID');
            $studentQuery->whereIn('subclassID', $subclassIds);
        } else {
            return;
        }

        $parentIds = $studentQuery->pluck('parentID')->unique()->filter()->values();

        foreach ($parentIds as $parentID) {
            ParentHomePackageNotification::updateOrCreate(
                [
                    'parentID' => (int) $parentID,
                    'home_packageID' => $package->home_packageID,
                ],
                [
                    'schoolID' => $package->schoolID,
                    'is_viewed' => false,
                ]
            );
        }
    }

    /**
     * Same strategy as exam papers: works on local, cPanel main domain, and subdomain.
     */
    private function resolveHomePackageUploadPath(): string
    {
        $folder = 'home_packages';
        $basePath = base_path();
        $parentDir = dirname($basePath);
        $scriptDir = isset($_SERVER['SCRIPT_FILENAME']) ? dirname($_SERVER['SCRIPT_FILENAME']) : null;

        $candidates = array_values(array_unique(array_filter([
            $scriptDir ? $scriptDir.'/'.$folder : null,
            isset($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], '/').'/'.$folder : null,
            public_path($folder),
            $parentDir.'/public_html/'.$folder,
        ])));

        foreach ($candidates as $candidate) {
            if ($this->ensureWritableUploadDirectory($candidate)) {
                return $candidate;
            }
        }

        $fallback = public_path($folder);
        if (!is_dir($fallback)) {
            @mkdir($fallback, 0777, true);
        }
        $this->ensureWritableUploadDirectory($fallback);

        return $fallback;
    }

    private function ensureWritableUploadDirectory(string $dir): bool
    {
        if (!is_dir($dir) && !@mkdir($dir, 0777, true)) {
            return false;
        }

        $probe = $dir.'/.upload_probe_'.uniqid('', true);
        if (@file_put_contents($probe, '1') !== false) {
            @unlink($probe);

            return true;
        }

        $referenceDir = dirname($dir).'/userImages';
        if (is_dir($referenceDir)) {
            $refPerms = fileperms($referenceDir) & 0777;
            if ($refPerms > 0) {
                @chmod($dir, $refPerms);
            } else {
                @chmod($dir, 0777);
            }

            if (@file_put_contents($probe, '1') !== false) {
                @unlink($probe);

                return true;
            }
        }

        @chmod($dir, 0777);

        if (@file_put_contents($probe, '1') !== false) {
            @unlink($probe);

            return true;
        }

        return false;
    }

    /**
     * Find stored file across local / cPanel / storage-link locations (exam paper style).
     */
    private function resolveExistingHomePackagePath(string $relativePath): ?string
    {
        $scriptPath = isset($_SERVER['SCRIPT_FILENAME'])
            ? dirname($_SERVER['SCRIPT_FILENAME']).'/'.$relativePath
            : null;

        $basePath = base_path();
        $parentDir = dirname($basePath);

        $pathsToCheck = [
            $scriptPath,
            public_path($relativePath),
            isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'].'/'.$relativePath : null,
            Storage::disk('public')->path($relativePath),
            $parentDir.'/public_html/'.$relativePath,
        ];

        foreach ($pathsToCheck as $path) {
            if ($path && file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    private function deleteHomePackageFile(string $relativePath, string $uploadPath): void
    {
        $oldFilePath = $uploadPath.'/'.basename($relativePath);
        if (file_exists($oldFilePath)) {
            @unlink($oldFilePath);
        }

        $resolved = $this->resolveExistingHomePackagePath($relativePath);
        if ($resolved && file_exists($resolved)) {
            @unlink($resolved);
        }

        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
