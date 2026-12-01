<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportPickupPoint extends Model
{
    protected $table = 'transport_pickup_points';

    protected $fillable = [
        'schoolID',
        'transport_route_id',
        'name',
        'description',
        'sort_order',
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
}
