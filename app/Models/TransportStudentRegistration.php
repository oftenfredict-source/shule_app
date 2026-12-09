<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportStudentRegistration extends Model
{
    protected $table = 'transport_student_registrations';

    protected $fillable = [
        'schoolID',
        'studentID',
        'academic_yearID',
        'transport_route_id',
        'transport_pickup_point_id',
        'feeID',
        'transport_fee_amount',
        'payment_status',
        'pass_status',
        'pass_code',
        'pass_issued_at',
        'pass_activated_at',
        'pass_revoked_at',
        'status',
        'registered_at',
        'withdrawn_at',
        'notes',
        'withdraw_reason',
    ];

    protected $casts = [
        'transport_fee_amount' => 'decimal:2',
        'registered_at' => 'datetime',
        'withdrawn_at' => 'datetime',
        'pass_issued_at' => 'datetime',
        'pass_activated_at' => 'datetime',
        'pass_revoked_at' => 'datetime',
    ];

    public function ensurePassCode(): string
    {
        if (!empty($this->pass_code)) {
            return (string) $this->pass_code;
        }

        do {
            $code = sprintf(
                'TP%s-%s-%s',
                str_pad((string) $this->schoolID, 4, '0', STR_PAD_LEFT),
                str_pad((string) $this->id, 6, '0', STR_PAD_LEFT),
                strtoupper(substr(bin2hex(random_bytes(4)), 0, 8))
            );
        } while (static::where('pass_code', $code)->exists());

        $this->pass_code = $code;
        $this->save();

        return $code;
    }

    public function qrPayload(): string
    {
        $code = $this->ensurePassCode();

        return json_encode([
            'type' => 'transport_pass',
            'pass_code' => $code,
            'schoolID' => (int) $this->schoolID,
            'studentID' => (int) $this->studentID,
            'registration_id' => (int) $this->id,
        ], JSON_UNESCAPED_SLASHES);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'studentID', 'studentID');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_yearID', 'academic_yearID');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }

    public function pickupPoint(): BelongsTo
    {
        return $this->belongsTo(TransportPickupPoint::class, 'transport_pickup_point_id');
    }

    public function fee(): BelongsTo
    {
        return $this->belongsTo(Fee::class, 'feeID', 'feeID');
    }

    public function boardingLogs(): HasMany
    {
        return $this->hasMany(TransportBoardingLog::class, 'transport_student_registration_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}
