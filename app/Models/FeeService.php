<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeService extends Model
{
    protected $table = 'fee_services';
    protected $primaryKey = 'serviceID';

    protected $fillable = [
        'schoolID',
        'service_name',
        'service_key',
        'service_type',
        'status',
        'sort_order',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class, 'serviceID', 'serviceID');
    }

    public function isTransport(): bool
    {
        return $this->service_type === 'transport'
            || strcasecmp((string) $this->service_key, 'transport') === 0;
    }
}
