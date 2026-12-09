<?php

namespace App\Support;

class MobileApi
{
    public static function active(): bool
    {
        return (bool) request()->attributes->get('mobile_api');
    }

    public static function noteViewUrl(int $noteID, ?string $kind = null): string
    {
        if (!self::active()) {
            return route('subject_notes.view', $noteID);
        }

        $userType = strtolower((string) session('user_type'));
        if ($userType === 'teacher') {
            $base = ($kind === 'past_paper') ? 'past-papers' : 'subject-notes';

            return url('api/v1/teacher/'.$base.'/'.$noteID.'/view');
        }

        return url('api/v1/parent/files/notes/'.$noteID.'?inline=1');
    }

    public static function noteDownloadUrl(int $noteID, ?string $kind = null): string
    {
        if (!self::active()) {
            return route('subject_notes.download', $noteID);
        }

        $userType = strtolower((string) session('user_type'));
        if ($userType === 'teacher') {
            $base = ($kind === 'past_paper') ? 'past-papers' : 'subject-notes';

            return url('api/v1/teacher/'.$base.'/'.$noteID.'/download');
        }

        return url('api/v1/parent/files/notes/'.$noteID);
    }

    public static function packageViewUrl(int $packageID): string
    {
        if (!self::active()) {
            return route('home_packages.view', $packageID);
        }

        $userType = strtolower((string) session('user_type'));
        if ($userType === 'teacher') {
            return url('api/v1/teacher/home-packages/'.$packageID.'/view');
        }

        return url('api/v1/parent/files/home-packages/'.$packageID.'?inline=1');
    }

    public static function packageDownloadUrl(int $packageID): string
    {
        if (!self::active()) {
            return route('home_packages.download', $packageID);
        }

        $userType = strtolower((string) session('user_type'));
        if ($userType === 'teacher') {
            return url('api/v1/teacher/home-packages/'.$packageID.'/download');
        }

        return url('api/v1/parent/files/home-packages/'.$packageID);
    }
}
