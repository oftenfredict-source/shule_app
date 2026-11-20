<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolSubscriptionContract extends Model
{
    protected $table = 'school_subscription_contracts';

    protected $fillable = [
        'schoolID',
        'payment_frequency_months',
        'rate_per_student',
        'cycle_days',
        'contract_start_date',
        'next_period_end',
        'invoice_due_days',
        'auto_invoice',
        'status',
        'billing_contact_name',
        'billing_contact_email',
        'billing_contact_phone',
        'notes',
    ];

    protected $casts = [
        'contract_start_date' => 'date',
        'next_period_end' => 'date',
        'auto_invoice' => 'boolean',
        'payment_frequency_months' => 'integer',
        'rate_per_student' => 'integer',
        'cycle_days' => 'integer',
        'invoice_due_days' => 'integer',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(SubscriptionInvoice::class, 'contract_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function resolvedCycleDays(): int
    {
        return max(1, (int) ($this->cycle_days ?: config('services.billing.cycle_days', 30)));
    }

    public function resolvedRate(): int
    {
        return max(0, (int) ($this->rate_per_student ?: config('services.billing.per_student_month', 500)));
    }

    public function resolvedFrequency(): int
    {
        return max(1, (int) $this->payment_frequency_months);
    }

    /**
     * First calendar period end (end of the last month in the frequency window).
     */
    public function firstPeriodEnd(): Carbon
    {
        $frequency = $this->resolvedFrequency();

        return Carbon::parse($this->contract_start_date)
            ->startOfMonth()
            ->addMonthsNoOverflow($frequency - 1)
            ->endOfMonth()
            ->startOfDay();
    }
}
