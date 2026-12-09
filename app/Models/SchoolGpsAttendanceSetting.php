<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolGpsAttendanceSetting extends Model
{
    protected $table = 'school_gps_attendance_settings';

    protected $fillable = [
        'schoolID',
        'latitude',
        'longitude',
        'location_name',
        'radius_meters',
        'is_enabled',
        'reject_mock_location',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_meters' => 'integer',
        'is_enabled' => 'boolean',
        'reject_mock_location' => 'boolean',
    ];

    public static function forSchool(int $schoolID): self
    {
        return static::firstOrCreate(
            ['schoolID' => $schoolID],
            [
                'latitude' => null,
                'longitude' => null,
                'radius_meters' => 150,
                'is_enabled' => false,
                'reject_mock_location' => true,
            ]
        );
    }

    public function isConfigured(): bool
    {
        return $this->latitude !== null
            && $this->longitude !== null
            && (int) $this->radius_meters > 0;
    }

    public function isReadyForMobile(): bool
    {
        return $this->is_enabled && $this->isConfigured();
    }
}
