<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportRoute extends Model
{
    protected $table = 'transport_routes';

    protected $fillable = [
        'schoolID',
        'name',
        'code',
        'description',
        'sort_order',
        'status',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function pickupPoints(): HasMany
    {
        return $this->hasMany(TransportPickupPoint::class, 'transport_route_id')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function feeStructures(): HasMany
    {
        return $this->hasMany(TransportFeeStructure::class, 'transport_route_id')
            ->orderBy('term_number');
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(TransportVehicle::class, 'transport_route_id');
    }
}
