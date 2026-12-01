<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionInvoice extends Model
{
    protected $table = 'subscription_invoices';

    protected $fillable = [
        'schoolID',
        'contract_id',
        'invoice_number',
        'period_start',
        'period_end',
        'as_of_date',
        'payment_frequency_months',
        'rate_per_student',
        'cycle_days',
        'active_students',
        'billable_students',
        'excluded_students',
        'students_1_cycle',
        'students_2_cycles',
        'students_full_frequency',
        'chargeable_cycles',
        'amount_due',
        'proration_savings',
        'currency',
        'status',
        'issued_at',
        'due_date',
        'paid_at',
        'paid_amount',
        'payment_reference',
        'payment_notes',
        'generated_by',
        'generated_by_user_id',
        'snapshot',
        'notes',
        'email_sent_at',
        'email_recipients',
        'email_error',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'as_of_date' => 'date',
        'due_date' => 'date',
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
        'email_sent_at' => 'datetime',
        'snapshot' => 'array',
        'payment_frequency_months' => 'integer',
        'rate_per_student' => 'integer',
        'cycle_days' => 'integer',
        'active_students' => 'integer',
        'billable_students' => 'integer',
        'excluded_students' => 'integer',
        'students_1_cycle' => 'integer',
        'students_2_cycles' => 'integer',
        'students_full_frequency' => 'integer',
        'chargeable_cycles' => 'integer',
        'amount_due' => 'integer',
        'proration_savings' => 'integer',
        'paid_amount' => 'integer',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(SchoolSubscriptionContract::class, 'contract_id');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['draft', 'issued', 'overdue'], true);
    }

    public function markOverdueIfNeeded(): void
    {
        if (
            in_array($this->status, ['issued'], true)
            && $this->due_date
            && $this->due_date->lt(now()->startOfDay())
        ) {
            $this->status = 'overdue';
            $this->save();
        }
    }
}
