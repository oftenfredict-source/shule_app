<?php

namespace App\Services;

use App\Models\Block;
use App\Models\OtherStaff;
use App\Models\StaffProfession;
use App\Models\Teacher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

/**
 * Who is a hostel matron / patron? The admin assigns a teacher or other staff member to a
 * hostel block (blocks.matron_type/matron_ref_id and patron_type/patron_ref_id); that person then
 * gets the Hostel dashboard in their own account.
 */
class HostelSupervisorService
{
    /**
     * The logged-in teacher / staff member as ['type' => teacher|staff, 'id', 'schoolID', 'name'].
     */
    public function current(): ?array
    {
        $schoolID = (int) Session::get('schoolID');
        if (!$schoolID) {
            return null;
        }

        $userType = Session::get('user_type');

        if ($userType === 'Teacher' && (int) Session::get('teacherID') > 0) {
            $id = (int) Session::get('teacherID');
            $person = Teacher::where('id', $id)->where('schoolID', $schoolID)->first();

            return [
                'type' => 'teacher',
                'id' => $id,
                'schoolID' => $schoolID,
                'name' => $person ? $this->fullName($person) : (string) Session::get('teacher_name'),
                'gender' => $person->gender ?? null,
            ];
        }

        if ($userType === 'Staff' && (int) Session::get('staffID') > 0) {
            $id = (int) Session::get('staffID');
            $person = OtherStaff::where('id', $id)->where('schoolID', $schoolID)->first();

            return [
                'type' => 'staff',
                'id' => $id,
                'schoolID' => $schoolID,
                'name' => $person ? $this->fullName($person) : 'Staff',
                'gender' => $person->gender ?? null,
            ];
        }

        return null;
    }

    /**
     * Active hostel blocks the given person supervises. Each block gets a `my_roles` array
     * (['Matron'], ['Patron'] or both).
     *
     * @return Collection<int, Block>
     */
    public function blocksFor(?array $who = null): Collection
    {
        $who = $who ?: $this->current();
        if (!$who || !Schema::hasTable('blocks') || !Schema::hasColumn('blocks', 'matron_type')) {
            return collect();
        }

        $blocks = Block::where('schoolID', $who['schoolID'])
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'Active');
            })
            ->where(function ($q) use ($who) {
                $q->where(function ($m) use ($who) {
                    $m->where('matron_type', $who['type'])->where('matron_ref_id', $who['id']);
                })->orWhere(function ($p) use ($who) {
                    $p->where('patron_type', $who['type'])->where('patron_ref_id', $who['id']);
                });
            })
            ->orderBy('block_name')
            ->get();

        return $blocks->each(function (Block $b) use ($who) {
            $roles = [];
            if ($b->matron_type === $who['type'] && (int) $b->matron_ref_id === (int) $who['id']) {
                $roles[] = 'Matron';
            }
            if ($b->patron_type === $who['type'] && (int) $b->patron_ref_id === (int) $who['id']) {
                $roles[] = 'Patron';
            }
            $b->setAttribute('my_roles', $roles);
        });
    }

    public function isSupervisor(): bool
    {
        return $this->blocksFor()->isNotEmpty();
    }

    /**
     * Staff whose profession is Matron / Patron (even before the admin has given them a hostel).
     */
    public function hasHostelProfession(?array $who = null): bool
    {
        $who = $who ?: $this->current();
        if (!$who || $who['type'] !== 'staff') {
            return false;
        }

        $professionID = OtherStaff::where('id', $who['id'])->where('schoolID', $who['schoolID'])->value('profession_id');
        if (!$professionID) {
            return false;
        }

        $name = StaffProfession::where('id', $professionID)->value('name');

        return (bool) preg_match('/matron|patron/i', (string) $name);
    }

    /**
     * Gets the hostel dashboard as their home: assigned to a hostel, or a Matron/Patron by profession.
     */
    public function isHostelStaff(): bool
    {
        return $this->isSupervisor() || $this->hasHostelProfession();
    }

    /**
     * @return array{type:string,id:int,name:string,phone:?string}|null
     */
    public function resolvePerson(int $schoolID, ?string $type, $refId): ?array
    {
        if (!$type || !$refId) {
            return null;
        }

        if ($type === 'teacher') {
            $person = Teacher::where('schoolID', $schoolID)->where('id', $refId)->first();
        } elseif ($type === 'staff') {
            $person = OtherStaff::where('schoolID', $schoolID)->where('id', $refId)->first();
        } else {
            return null;
        }

        if (!$person) {
            return null;
        }

        return [
            'type' => $type,
            'id' => (int) $person->id,
            'name' => $this->fullName($person),
            'phone' => $person->phone_number ?? null,
        ];
    }

    private function fullName($person): string
    {
        return trim(implode(' ', array_filter([$person->first_name, $person->middle_name ?? null, $person->last_name])));
    }
}
