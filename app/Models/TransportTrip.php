<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportTrip extends Model
{
    protected $table = 'transport_trips';

    protected $fillable = [
        'schoolID',
        'transport_route_id',
        'transport_vehicle_id',
        'direction',
        'trip_date',
        'start_at',
        'status',
        'boarding_opened_at',
        'completed_at',
        'capacity',
        'driver_name',
        'driver_phone',
        'created_by_type',
        'created_by_id',
        'notes',
    ];

    protected $casts = [
        'trip_date' => 'date',
        'start_at' => 'datetime',
        'boarding_opened_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(TransportVehicle::class, 'transport_vehicle_id');
    }

    public function boardingLogs(): HasMany
    {
        return $this->hasMany(TransportBoardingLog::class, 'transport_trip_id');
    }

    public function isStartReached(): bool
    {
        return $this->start_at && Carbon::now()->greaterThanOrEqualTo($this->start_at);
    }

    public function openBoardingIfDue(): bool
    {
        if ($this->status !== 'scheduled') {
            return false;
        }
        if (!$this->isStartReached()) {
            return false;
        }
        $this->status = 'boarding';
        $this->boarding_opened_at = Carbon::now();
        $this->save();

        return true;
    }
}
