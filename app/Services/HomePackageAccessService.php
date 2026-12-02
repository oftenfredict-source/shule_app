<?php

namespace App\Services;

use App\Models\HomePackageReleaser;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

/**
 * Who may release (upload) home packages: the school admin, or a teacher the admin assigned.
 */
class HomePackageAccessService
{
    public function isAdmin(): bool
    {
        return Session::get('user_type') === 'Admin' && (int) Session::get('schoolID') > 0;
    }

    public function isAssignedTeacher(?int $schoolID = null, ?int $teacherID = null): bool
    {
        $schoolID = $schoolID ?: (int) Session::get('schoolID');
        $teacherID = $teacherID ?: (int) Session::get('teacherID');

        if (!$schoolID || !$teacherID || Session::get('user_type') !== 'Teacher') {
            return false;
        }

        if (!Schema::hasTable('home_package_releasers')) {
            return false;
        }

        return HomePackageReleaser::where('schoolID', $schoolID)
            ->where('teacherID', $teacherID)
            ->where('is_active', true)
            ->exists();
    }

    public function canRelease(): bool
    {
        return $this->isAdmin() || $this->isAssignedTeacher();
    }
}
