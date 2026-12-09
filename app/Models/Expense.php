<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'expenseID';

    protected $fillable = [
        'schoolID',
        'voucher_number',
        'date',
        'voucher_type',
        'expense_category',
        'is_transport',
        'transport_route_id',
        'transport_vehicle_id',
        'description',
        'amount',
        'payment_account',
        'entered_by',
        'approved_by',
        'status',
        'attachment',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date',
        'is_transport' => 'boolean',
    ];

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function transportRoute()
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }

    public function transportVehicle()
    {
        return $this->belongsTo(TransportVehicle::class, 'transport_vehicle_id');
    }
}
