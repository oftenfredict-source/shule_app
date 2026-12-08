<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class PaymentRecord extends Model
{
    use HasFactory;

    protected $table = 'payment_records';
    protected $primaryKey = 'recordID';

    protected $fillable = [
        'paymentID',
        'receipt_number',
        'feeID',
        'paid_amount',
        'reference_number',
        'payment_date',
        'payment_source',
        'payment_by',
        'bank_name',
        'slip_path',
        'notes',
        'received_by',
        'is_verified',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'payment_date' => 'date',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    private static ?bool $hasReceiptColumns = null;

    private static function receiptColumnsReady(): bool
    {
        if (self::$hasReceiptColumns === null) {
            self::$hasReceiptColumns = Schema::hasColumn('payment_records', 'receipt_number');
        }

        return self::$hasReceiptColumns;
    }

    /**
     * Every payment that is recorded gets a receipt number automatically
     * (manual cash/bank entries and system/bank confirmations alike).
     */
    protected static function booted(): void
    {
        static::creating(function (PaymentRecord $record) {
            if (!self::receiptColumnsReady()) {
                unset($record->received_by, $record->receipt_number);
                return;
            }
            if (empty($record->received_by) && !app()->runningInConsole()) {
                $name = Session::get('user_name');
                if ($name) {
                    $record->received_by = mb_substr((string) $name, 0, 150);
                }
            }
        });

        static::created(function (PaymentRecord $record) {
            if (!self::receiptColumnsReady() || !empty($record->receipt_number)) {
                return;
            }
            $record->receipt_number = self::makeReceiptNumber($record);
            $record->saveQuietly();
        });
    }

    public static function makeReceiptNumber(PaymentRecord $record): string
    {
        $when = $record->created_at ?? now();

        // e.g. REC-2026-00452 (year of the payment + unique record number)
        return 'REC-' . $when->format('Y') . '-' . str_pad((string) $record->recordID, 5, '0', STR_PAD_LEFT);
    }

    // Relationships
    public function payment()
    {
        return $this->belongsTo(Payment::class, 'paymentID', 'paymentID');
    }
}
