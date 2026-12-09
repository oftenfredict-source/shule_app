<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportBoardingLog extends Model
{
    protected $table = 'transport_boarding_logs';

    protected $fillable = [
        'schoolID',
        'transport_student_registration_id',
        'studentID',
        'transport_vehicle_id',
        'transport_route_id',
        'transport_trip_id',
        'event_type',
        'direction',
        'trip_date',
        'logged_at',
        'pass_code',
        'source',
        'logged_by_type',
        'logged_by_id',
        'notes',
    ];

    protected $casts = [
        'trip_date' => 'date',
        'logged_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'studentID', 'studentID');
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(TransportStudentRegistration::class, 'transport_student_registration_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(TransportVehicle::class, 'transport_vehicle_id');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(TransportTrip::class, 'transport_trip_id');
    }
}
