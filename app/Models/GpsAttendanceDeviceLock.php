<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GpsAttendanceDeviceLock extends Model
{
    protected $table = 'gps_attendance_device_locks';

    protected $fillable = [
        'schoolID',
        'person_type',
        'person_id',
        'device_key',
        'device_name',
        'device_info',
        'is_locked',
        'bound_at',
        'last_seen_at',
        'unlocked_at',
        'unlocked_by',
        'unlock_reason',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'bound_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'unlocked_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function unlockedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'unlocked_by', 'id');
    }

    public static function forPerson(int $schoolID, string $personType, int $personId): self
    {
        return static::firstOrCreate(
            [
                'schoolID' => $schoolID,
                'person_type' => $personType,
                'person_id' => $personId,
            ],
            [
                'is_locked' => false,
            ]
        );
    }
}
