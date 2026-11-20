<?php

namespace App\Services;

use App\Models\BlackBookActor;
use App\Models\OtherStaff;
use App\Models\StaffPermission;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class BlackBookAccessService
{
    public function resolve(?string $requiredPrivilege = null): ?array
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID) {
            return null;
        }

        $userType = Session::get('user_type');

        if ($userType === 'Admin') {
            $access = $this->buildAdminAccess($schoolID);
        } else {
            $actor = $this->findActiveActor($schoolID, $userType);
            if ($actor) {
                $access = $this->buildActorAccess($schoolID, $actor);
            } else {
                $access = $this->buildPermissionAccess($schoolID, $userType);
                if (!$access) {
                    return null;
                }
            }
        }

        if ($requiredPrivilege && empty($access['privileges'][$requiredPrivilege])) {
            return null;
        }

        return $access;
    }

    public function can(array $access, string $privilege): bool
    {
        return !empty($access['privileges'][$privilege]);
    }

    public function isAdmin(array $access): bool
    {
        return ($access['role'] ?? '') === 'admin';
    }

    public function hasAnyManagePrivilege(array $access): bool
    {
        foreach (BlackBookActor::defaultPrivileges() as $key => $default) {
            if (!empty($access['privileges'][$key])) {
                return true;
            }
        }

        return false;
    }

    public function actorForCurrentUser(int $schoolID): ?BlackBookActor
    {
        return $this->findActiveActor($schoolID, Session::get('user_type'));
    }

    public function currentUserHasManageAccess(int $schoolID): bool
    {
        if (Session::get('user_type') === 'Admin') {
            return (int) Session::get('schoolID') === $schoolID;
        }

        $access = $this->resolve();
        if (!$access || (int) ($access['schoolID'] ?? 0) !== $schoolID) {
            return false;
        }

        return $this->hasAnyManagePrivilege($access);
    }

    public function canReportStudent(): bool
    {
        return in_array(Session::get('user_type'), ['Admin', 'Teacher'], true)
            && (int) Session::get('schoolID') > 0;
    }

    public function resolvePersonName(string $type, int $id, int $schoolID): ?string
    {
        if ($type === 'teacher') {
            $person = Teacher::where('id', $id)->where('schoolID', $schoolID)->where('status', 'Active')->first();
        } else {
            $person = OtherStaff::where('id', $id)->where('schoolID', $schoolID)->where('status', 'Active')->first();
        }

        if (!$person) {
            return null;
        }

        return trim(implode(' ', array_filter([
            $person->first_name,
            $person->middle_name,
            $person->last_name,
        ])));
    }

    public function firstAllowedSection(array $access): string
    {
        $map = [
            'view_dashboard' => 'dashboard',
            'manage_problem_categories' => 'categories',
            'manage_punishment_categories' => 'punishments',
            'manage_pending' => 'pending',
            'view_resolved' => 'resolved',
            'view_reports' => 'reports',
        ];

        foreach ($map as $privilege => $section) {
            if ($this->can($access, $privilege)) {
                return $section;
            }
        }

        if ($this->can($access, 'manage_pending')) {
            return 'monitoring';
        }

        return 'dashboard';
    }

    public function sectionPrivilege(string $section): ?string
    {
        if ($section === 'monitoring') {
            return 'manage_pending';
        }

        return match ($section) {
            'dashboard' => 'view_dashboard',
            'categories' => 'manage_problem_categories',
            'punishments' => 'manage_punishment_categories',
            'pending' => 'manage_pending',
            'resolved' => 'view_resolved',
            'reports' => 'view_reports',
            default => null,
        };
    }

    private function buildAdminAccess(int $schoolID): array
    {
        return [
            'schoolID' => $schoolID,
            'role' => 'admin',
            'actor_type' => null,
            'actor_ref_id' => null,
            'actor_name' => Session::get('admin_name') ?: Session::get('user_name') ?: 'Administrator',
            'privileges' => BlackBookActor::adminPrivileges(),
            'can_manage_actors' => true,
        ];
    }

    private function buildActorAccess(int $schoolID, BlackBookActor $actor): array
    {
        $privileges = array_merge(
            BlackBookActor::defaultPrivileges(),
            is_array($actor->privileges) ? $actor->privileges : []
        );

        return [
            'schoolID' => $schoolID,
            'role' => 'actor',
            'actorID' => (int) $actor->actorID,
            'actor_type' => $actor->actor_type,
            'actor_ref_id' => (int) $actor->actor_ref_id,
            'actor_name' => $actor->actor_name,
            'privileges' => $privileges,
            'can_manage_actors' => false,
        ];
    }

    /**
     * Grant Black Book manage access from role/position module permissions
     * (black_book_create / update / delete / read_only).
     */
    private function buildPermissionAccess(int $schoolID, ?string $userType): ?array
    {
        $permNames = $this->currentUserBlackBookPermissionNames($userType);
        if (empty($permNames)) {
            return null;
        }

        $privileges = $this->privilegesFromModulePermissions($permNames);
        if (!collect($privileges)->contains(true)) {
            return null;
        }

        $actorName = Session::get('user_name')
            ?: Session::get('teacher_name')
            ?: Session::get('staff_name')
            ?: 'User';

        return [
            'schoolID' => $schoolID,
            'role' => 'permission',
            'actor_type' => $userType === 'Teacher' ? 'teacher' : ($userType === 'Staff' ? 'staff' : null),
            'actor_ref_id' => $userType === 'Teacher'
                ? (int) Session::get('teacherID')
                : (int) Session::get('staffID'),
            'actor_name' => $actorName,
            'privileges' => $privileges,
            'can_manage_actors' => false,
        ];
    }

    private function privilegesFromModulePermissions(array $permNames): array
    {
        $has = fn (string $action) => in_array('black_book_' . $action, $permNames, true);
        $privileges = BlackBookActor::defaultPrivileges();

        if ($has('read_only') || $has('create') || $has('update') || $has('delete')) {
            $privileges['view_dashboard'] = true;
            $privileges['view_resolved'] = true;
            $privileges['view_reports'] = true;
        }

        if ($has('create') || $has('update') || $has('delete')) {
            $privileges['manage_pending'] = true;
        }

        if ($has('update') || $has('delete')) {
            $privileges['manage_problem_categories'] = true;
            $privileges['manage_punishment_categories'] = true;
        }

        if ($has('delete')) {
            return BlackBookActor::adminPrivileges();
        }

        return $privileges;
    }

    private function currentUserBlackBookPermissionNames(?string $userType): array
    {
        if ($userType === 'Teacher') {
            $teacherID = (int) Session::get('teacherID');
            if (!$teacherID) {
                return [];
            }

            $roleIds = DB::table('role_user')
                ->where('teacher_id', $teacherID)
                ->pluck('role_id')
                ->all();

            if (empty($roleIds)) {
                return [];
            }

            return DB::table('permissions')
                ->whereIn('role_id', $roleIds)
                ->where('name', 'like', 'black_book_%')
                ->pluck('name')
                ->map(fn ($n) => strtolower((string) $n))
                ->unique()
                ->values()
                ->all();
        }

        if ($userType === 'Staff') {
            $staffID = (int) Session::get('staffID');
            if (!$staffID) {
                return [];
            }

            $staff = OtherStaff::find($staffID);
            if (!$staff || !$staff->profession_id) {
                return [];
            }

            return StaffPermission::where('profession_id', $staff->profession_id)
                ->where('name', 'like', 'black_book_%')
                ->pluck('name')
                ->map(fn ($n) => strtolower((string) $n))
                ->unique()
                ->values()
                ->all();
        }

        return [];
    }

    private function findActiveActor(int $schoolID, ?string $userType): ?BlackBookActor
    {
        if ($userType === 'Teacher') {
            $id = (int) Session::get('teacherID');
            if (!$id) {
                return null;
            }

            return BlackBookActor::where('schoolID', $schoolID)
                ->where('actor_type', 'teacher')
                ->where('actor_ref_id', $id)
                ->where('status', 'active')
                ->first();
        }

        if ($userType === 'Staff') {
            $id = (int) Session::get('staffID');
            if (!$id) {
                return null;
            }

            return BlackBookActor::where('schoolID', $schoolID)
                ->where('actor_type', 'staff')
                ->where('actor_ref_id', $id)
                ->where('status', 'active')
                ->first();
        }

        return null;
    }
}
