<?php

namespace App\Services;

use App\Models\OtherStaff;
use App\Models\StaffPermission;
use App\Models\StaffProfession;
use App\Models\User;
use App\Models\Watchman;
use Illuminate\Support\Facades\Hash;

/**
 * Keeps Watchman as an Other Staff position and syncs the Watchman system role.
 */
class WatchmanStaffService
{
    public const PROFESSION_NAME = 'Watchman';

    /** Gate-access permissions for the Watchman staff position. */
    public const DEFAULT_PERMISSIONS = [
        'school_visitors_create',
        'school_visitors_update',
        'school_visitors_read_only',
        'watchman_read_only',
    ];

    public function ensureWatchmanProfession($schoolID): ?StaffProfession
    {
        if (!$schoolID) {
            return null;
        }

        $profession = StaffProfession::where('schoolID', $schoolID)
            ->whereRaw('LOWER(name) = ?', [strtolower(self::PROFESSION_NAME)])
            ->first();

        if (!$profession) {
            $profession = StaffProfession::create([
                'name' => self::PROFESSION_NAME,
                'description' => 'Gate security / school visitors (Other Staff position with Watchman system role)',
                'schoolID' => $schoolID,
            ]);
        }

        $this->ensureDefaultPermissions($profession);

        return $profession;
    }

    public function ensureDefaultPermissions(StaffProfession $profession): void
    {
        $existing = StaffPermission::where('profession_id', $profession->id)
            ->pluck('name')
            ->map(fn ($n) => strtolower((string) $n))
            ->all();

        foreach (self::DEFAULT_PERMISSIONS as $permission) {
            if (in_array(strtolower($permission), $existing, true)) {
                continue;
            }
            StaffPermission::create([
                'profession_id' => $profession->id,
                'name' => $permission,
                'guard_name' => 'web',
                'permission_category' => $this->permissionCategory($permission),
            ]);
        }
    }

    public function isWatchmanProfession($professionId): bool
    {
        if (!$professionId) {
            return false;
        }

        $name = StaffProfession::where('id', $professionId)->value('name');

        return $name && strcasecmp(trim($name), self::PROFESSION_NAME) === 0;
    }

    /**
     * Assign / remove Watchman system role for an Other Staff member.
     */
    public function syncSystemRole(OtherStaff $staff, $professionId = null): void
    {
        $professionId = $professionId ?? $staff->profession_id;
        $isWatchman = $this->isWatchmanProfession($professionId);

        $user = null;
        if ($staff->email) {
            $user = User::where('email', $staff->email)->first();
        }
        if (!$user && $staff->phone_number) {
            $user = User::where('email', $staff->phone_number . '@staff.local')->first();
        }
        if (!$user && $staff->employee_number) {
            $user = User::where('name', $staff->employee_number)->first();
        }
        if (!$user && $staff->phone_number) {
            $user = User::where('name', $staff->phone_number)->first();
        }

        if ($isWatchman) {
            $this->ensureWatchmanProfession($staff->schoolID);
            $this->upsertWatchmanRecord($staff);

            if ($user) {
                $user->user_type = 'Watchman';
                // Login username: employee_number if set, otherwise phone
                $user->name = $staff->employee_number ?: $staff->phone_number;
                $user->email = $staff->email ?: ($staff->phone_number . '@staff.local');
                $user->save();
            }

            // Keep staff.position label in sync for ID cards / lists
            if (!$staff->position || strcasecmp((string) $staff->position, self::PROFESSION_NAME) !== 0) {
                $staff->position = self::PROFESSION_NAME;
                $staff->save();
            }
        } else {
            if ($user && $user->user_type === 'Watchman') {
                $user->user_type = 'Staff';
                $user->save();
            }
        }
    }

    public function upsertWatchmanRecord(OtherStaff $staff): Watchman
    {
        $email = $staff->email ?: ($staff->phone_number . '@watchman.local');

        $watchman = Watchman::where('schoolID', $staff->schoolID)
            ->where(function ($q) use ($staff, $email) {
                $q->where('phone_number', $staff->phone_number);
                if ($staff->email) {
                    $q->orWhere('email', $staff->email);
                }
                $q->orWhere('email', $email);
            })
            ->first();

        $payload = [
            'schoolID' => $staff->schoolID,
            'first_name' => $staff->first_name,
            'last_name' => $staff->last_name,
            'phone_number' => $staff->phone_number,
            'email' => $email,
            'status' => $staff->status ?: 'Active',
        ];

        if ($watchman) {
            $watchman->update($payload);
            return $watchman->fresh();
        }

        return Watchman::create($payload);
    }

    /**
     * Bring legacy watchmen table rows into Other Staff so they appear in Manage Staff.
     * (After Watchman registration moved to Other Staff, old accounts looked "missing".)
     */
    public function syncLegacyWatchmenToStaff($schoolID): int
    {
        if (!$schoolID) {
            return 0;
        }

        $profession = $this->ensureWatchmanProfession($schoolID);
        if (!$profession) {
            return 0;
        }

        $synced = 0;
        $watchmen = Watchman::where('schoolID', $schoolID)->get();
        foreach ($watchmen as $watchman) {
            $staff = $this->findStaffForWatchman($watchman);
            if (!$staff) {
                $staff = $this->createStaffFromWatchman($watchman, (int) $profession->id);
                $synced++;
            } elseif (!$this->isWatchmanProfession($staff->profession_id)) {
                $staff->profession_id = $profession->id;
                $staff->position = self::PROFESSION_NAME;
                $staff->save();
                $synced++;
            }

            $this->ensureWatchmanUser($watchman, $staff);
        }

        return $synced;
    }

    /**
     * Resolve a Watchman portal identity from login username / user account.
     *
     * @return array{watchman: Watchman, staff: ?OtherStaff}|null
     */
    public function resolveWatchmanLogin(string $username, ?User $userLogin = null): ?array
    {
        $watchman = Watchman::where('phone_number', $username)->first();

        if (!$watchman && $userLogin && $userLogin->email) {
            $watchman = Watchman::where('email', $userLogin->email)->first();
        }

        $staff = null;
        if (!$watchman) {
            $staffQuery = OtherStaff::query()->with('profession');
            $staffQuery->where(function ($q) use ($username, $userLogin) {
                $q->where('employee_number', $username)
                    ->orWhere('phone_number', $username);
                if ($userLogin && $userLogin->email) {
                    $q->orWhere('email', $userLogin->email);
                }
            });
            $staff = $staffQuery->first();

            if ($staff && $this->isWatchmanProfession($staff->profession_id)) {
                $watchman = $this->upsertWatchmanRecord($staff);
            }
        } else {
            $staff = $this->findStaffForWatchman($watchman);
            // Legacy watchman row without Other Staff profile — recreate staff link.
            if (!$staff) {
                $profession = $this->ensureWatchmanProfession($watchman->schoolID);
                if ($profession) {
                    $staff = $this->createStaffFromWatchman($watchman, (int) $profession->id);
                }
            }
            $this->ensureWatchmanUser($watchman, $staff);
        }

        if (!$watchman) {
            return null;
        }

        return [
            'watchman' => $watchman,
            'staff' => $staff,
        ];
    }

    private function findStaffForWatchman(Watchman $watchman): ?OtherStaff
    {
        return OtherStaff::where('schoolID', $watchman->schoolID)
            ->where(function ($q) use ($watchman) {
                $q->where('phone_number', $watchman->phone_number);
                if ($watchman->email) {
                    $q->orWhere('email', $watchman->email);
                }
            })
            ->first();
    }

    private function createStaffFromWatchman(Watchman $watchman, int $professionId): OtherStaff
    {
        do {
            $fingerprintId = (string) random_int(1000, 9999);
        } while (
            User::where('fingerprint_id', $fingerprintId)->exists()
            || OtherStaff::where('fingerprint_id', $fingerprintId)->exists()
            || OtherStaff::where('id', (int) $fingerprintId)->exists()
        );

        $email = $watchman->email ?: null;
        if ($email && str_ends_with(strtolower($email), '@watchman.local')) {
            $email = null;
        }

        return OtherStaff::create([
            'id' => (int) $fingerprintId,
            'schoolID' => $watchman->schoolID,
            'profession_id' => $professionId,
            'first_name' => $watchman->first_name,
            'last_name' => $watchman->last_name,
            'phone_number' => $watchman->phone_number,
            'email' => $email,
            'position' => self::PROFESSION_NAME,
            'status' => $watchman->status ?: 'Active',
            'gender' => 'Male',
            'fingerprint_id' => $fingerprintId,
        ]);
    }

    private function ensureWatchmanUser(Watchman $watchman, ?OtherStaff $staff = null): void
    {
        $phone = (string) $watchman->phone_number;
        $email = $watchman->email ?: ($phone . '@watchman.local');

        $user = User::where('user_type', 'Watchman')
            ->where(function ($q) use ($phone, $email, $watchman) {
                $q->where('name', $phone);
                if ($watchman->email) {
                    $q->orWhere('email', $watchman->email);
                }
                $q->orWhere('email', $email);
            })
            ->first();

        if (!$user && $staff) {
            $user = User::where(function ($q) use ($staff, $phone) {
                $q->where('name', $phone);
                if ($staff->employee_number) {
                    $q->orWhere('name', $staff->employee_number);
                }
                if ($staff->email) {
                    $q->orWhere('email', $staff->email);
                }
                $q->orWhere('email', $phone . '@staff.local');
            })->first();
        }

        if ($user) {
            $user->user_type = 'Watchman';
            $user->name = $staff && $staff->employee_number ? $staff->employee_number : $phone;
            if (!$user->email) {
                $user->email = $email;
            }
            if ($staff && $staff->fingerprint_id && !$user->fingerprint_id) {
                $user->fingerprint_id = $staff->fingerprint_id;
            }
            $user->save();
            return;
        }

        User::create([
            'name' => $phone,
            'email' => $email,
            'password' => Hash::make((string) $watchman->first_name),
            'user_type' => 'Watchman',
            'fingerprint_id' => $staff?->fingerprint_id,
        ]);
    }

    private function permissionCategory(string $permissionName): string
    {
        $permissionName = strtolower($permissionName);
        if (str_contains($permissionName, 'school_visitors')) {
            return 'school_visitors';
        }
        if (str_contains($permissionName, 'watchman')) {
            return 'watchman';
        }

        $parts = explode('_', $permissionName);

        return $parts[0] ?? 'watchman';
    }
}
