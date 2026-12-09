<?php

namespace App\Services;

use App\Models\Department;
use App\Models\DepartmentMember;
use App\Models\OtherStaff;
use App\Models\Role;
use App\Models\StaffProfession;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

class SchoolVisitorOfficeService
{
    public function buildOffices($schoolID): array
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
                'group' => 'Teacher Roles',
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
                'group' => 'Staff Positions',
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

    public function parseOfficeKey(?string $officeKey): array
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

    public function resolveHost($schoolID, string $hostType, int $hostId): ?array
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

    public function listHosts($schoolID, string $type = '', string $officeKey = '', string $q = '')
    {
        $people = collect();
        $type = strtolower(trim($type));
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
                        'label' => 'Teacher',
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

        return $people->values()->take(50);
    }

    public function officeLabelFromKey($schoolID, ?string $keyOrLabel): ?string
    {
        $value = trim((string) $keyOrLabel);
        if ($value === '') {
            return null;
        }
        if (str_contains($value, ':')) {
            $meta = collect($this->buildOffices($schoolID))->firstWhere('key', $value);
            if ($meta) {
                return $meta['label'];
            }
        }

        return $value;
    }
}
