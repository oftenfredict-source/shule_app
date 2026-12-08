<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsUsageLog extends Model
{
    public $timestamps = false;

    protected $table = 'sms_usage_logs';

    protected $fillable = [
        'schoolID',
        'status',
        'source',
        'recipient_phone',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public static function countSentForSchoolMonth(int $schoolID, ?string $yearMonth = null): int
    {
        [$start, $end] = self::monthBounds($yearMonth);

        return static::query()
            ->where('schoolID', $schoolID)
            ->where('status', 'sent')
            ->whereBetween('created_at', [$start, $end])
            ->count();
    }

    public static function countSentForSchoolYear(int $schoolID, ?string $yearOrMonth = null): int
    {
        [$start, $end] = self::yearBounds($yearOrMonth);

        return static::query()
            ->where('schoolID', $schoolID)
            ->where('status', 'sent')
            ->whereBetween('created_at', [$start, $end])
            ->count();
    }

    /**
     * @return array{0: \Carbon\Carbon, 1: \Carbon\Carbon}
     */
    public static function monthBounds(?string $yearMonth = null): array
    {
        $ym = $yearMonth && preg_match('/^\d{4}-\d{2}$/', $yearMonth)
            ? $yearMonth
            : now()->format('Y-m');

        $start = \Carbon\Carbon::createFromFormat('Y-m-d', $ym . '-01')->startOfDay();
        $end = (clone $start)->endOfMonth();

        return [$start, $end];
    }

    /**
     * Calendar-year bounds. Accepts "YYYY" or "YYYY-MM".
     *
     * @return array{0: \Carbon\Carbon, 1: \Carbon\Carbon}
     */
    public static function yearBounds(?string $yearOrMonth = null): array
    {
        $year = now()->year;
        if ($yearOrMonth && preg_match('/^(\d{4})(?:-\d{2})?$/', $yearOrMonth, $m)) {
            $year = (int) $m[1];
        }

        $start = \Carbon\Carbon::create($year, 1, 1)->startOfDay();
        $end = \Carbon\Carbon::create($year, 12, 31)->endOfDay();

        return [$start, $end];
    }

    public static function monthlyTotalsBySchool(?string $yearMonth = null): array
    {
        [$start, $end] = self::monthBounds($yearMonth);

        return static::query()
            ->selectRaw("schoolID, SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_count, SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count, SUM(CASE WHEN status = 'blocked' THEN 1 ELSE 0 END) as blocked_count")
            ->whereNotNull('schoolID')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('schoolID')
            ->get()
            ->keyBy('schoolID')
            ->toArray();
    }

    public static function yearlyTotalsBySchool(?string $yearOrMonth = null): array
    {
        [$start, $end] = self::yearBounds($yearOrMonth);

        return static::query()
            ->selectRaw("schoolID, SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_count, SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count, SUM(CASE WHEN status = 'blocked' THEN 1 ELSE 0 END) as blocked_count")
            ->whereNotNull('schoolID')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('schoolID')
            ->get()
            ->keyBy('schoolID')
            ->toArray();
    }
}
