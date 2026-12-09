<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpsStaffAttendanceLog extends Model
{
    protected $table = 'gps_staff_attendance_logs';

    protected $fillable = [
        'schoolID',
        'person_type',
        'person_id',
        'action',
        'attendance_date',
        'punched_at',
        'latitude',
        'longitude',
        'accuracy_m',
        'distance_m',
        'radius_m',
        'is_mock_location',
        'is_within_geofence',
        'result',
        'reject_reason',
        'client_uuid',
        'device_info',
        'device_key',
        'was_offline',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'punched_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
        'accuracy_m' => 'float',
        'distance_m' => 'float',
        'radius_m' => 'integer',
        'is_mock_location' => 'boolean',
        'is_within_geofence' => 'boolean',
        'was_offline' => 'boolean',
    ];
}
