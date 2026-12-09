<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportVehicleLocation extends Model
{
    protected $table = 'transport_vehicle_locations';

    protected $fillable = [
        'schoolID',
        'transport_vehicle_id',
        'latitude',
        'longitude',
        'accuracy_m',
        'speed_kmh',
        'heading',
        'recorded_at',
        'source',
        'logged_by_type',
        'logged_by_id',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'accuracy_m' => 'float',
        'speed_kmh' => 'float',
        'recorded_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(TransportVehicle::class, 'transport_vehicle_id');
    }

    public function mapUrl(): string
    {
        return sprintf(
            'https://www.openstreetmap.org/?mlat=%s&mlon=%s#map=16/%s/%s',
            $this->latitude,
            $this->longitude,
            $this->latitude,
            $this->longitude
        );
    }
}
