<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportFeeStructure extends Model
{
    protected $table = 'transport_fee_structures';

    protected $fillable = [
        'schoolID',
        'academic_yearID',
        'transport_route_id',
        'termID',
        'term_number',
        'term_label',
        'period_label',
        'amount',
        'currency',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'term_number' => 'integer',
        'termID' => 'integer',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_yearID', 'academic_yearID');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class, 'termID', 'termID');
    }
}
