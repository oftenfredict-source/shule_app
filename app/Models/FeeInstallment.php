<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeInstallment extends Model
{
    use HasFactory;

    protected $table = 'fee_installments';
    protected $primaryKey = 'installmentID';

    protected $fillable = [
        'feeID',
        'academic_yearID',
        'transport_route_id',
        'installment_name',
        'installment_type',
        'installment_number',
        'amount',
        'due_date',
        'start_date',
        'end_date',
        'description',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'academic_yearID' => 'integer',
        'transport_route_id' => 'integer',
    ];

    // Relationships
    public function fee()
    {
        return $this->belongsTo(Fee::class, 'feeID', 'feeID');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_yearID', 'academic_yearID');
    }

    public function transportRoute()
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }
}
