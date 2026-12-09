<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportVehicle extends Model
{
    protected $table = 'transport_vehicles';

    protected $fillable = [
        'schoolID',
        'transport_route_id',
        'plate_number',
        'name',
        'vehicle_type',
        'capacity',
        'driver_name',
        'driver_phone',
        'status',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }

    public function boardingLogs(): HasMany
    {
        return $this->hasMany(TransportBoardingLog::class, 'transport_vehicle_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}
