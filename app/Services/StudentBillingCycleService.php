<?php

namespace App\Services;

use App\Models\School;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentBillingCycleService
{
    public const CYCLE_DAYS = 30;
    public const DEFAULT_PAYMENT_FREQUENCY_MONTHS = 1;

    public function ratePerStudent(): int
    {
        return (int) config('services.billing.per_student_month', 500);
    }

    public function cycleDays(): int
    {
        return (int) config('services.billing.cycle_days', self::CYCLE_DAYS);
    }

    public function paymentFrequencyMonths(): int
    {
        return max(1, (int) config('services.billing.payment_frequency_months', self::DEFAULT_PAYMENT_FREQUENCY_MONTHS));
    }

    /**
     * Resolve the registration/billing start date for a student.
     */
    public function registrationDate($student): ?Carbon
    {
        $admission = $student->admission_date ?? null;
        if ($admission) {
            return Carbon::parse($admission)->startOfDay();
        }

        $created = $student->created_at ?? null;
        if ($created) {
            return Carbon::parse($created)->startOfDay();
        }

        return null;
    }

    /**
     * Days elapsed from registration to as-of date.
     */
    public function daysRegistered(?Carbon $registrationDate, Carbon $asOf): int
    {
        if (!$registrationDate) {
            return 0;
        }

        if ($registrationDate->gt($asOf->copy()->startOfDay())) {
            return 0;
        }

        return $registrationDate->diffInDays($asOf->copy()->startOfDay());
    }

    public function isBillable(?Carbon $registrationDate, Carbon $asOf): bool
    {
        return $this->daysRegistered($registrationDate, $asOf) >= $this->cycleDays();
    }

    public function completedCycles(?Carbon $registrationDate, Carbon $asOf): int
    {
        $days = $this->daysRegistered($registrationDate, $asOf);
        $cycle = $this->cycleDays();

        return $cycle > 0 ? intdiv($days, $cycle) : 0;
    }

    /**
     * Chargeable 30-day periods for a payment frequency (e.g. 3-month contract).
     * Students with 0 completed periods are not charged.
     * Students with 1 or 2 periods are prorated; 3+ are capped at the frequency.
     */
    public function chargeableCycles(?Carbon $registrationDate, Carbon $asOf, ?int $frequencyMonths = null): int
    {
        $frequency = max(1, $frequencyMonths ?? $this->paymentFrequencyMonths());
        $completed = $this->completedCycles($registrationDate, $asOf);

        if ($completed < 1) {
            return 0;
        }

        return min($completed, $frequency);
    }

    public function chargeAmount(?Carbon $registrationDate, Carbon $asOf, ?int $frequencyMonths = null): int
    {
        return $this->chargeableCycles($registrationDate, $asOf, $frequencyMonths) * $this->ratePerStudent();
    }

    /**
     * Summaries per school for a billing as-of date and payment frequency.
     *
     * @return Collection<int, object>
     */
    public function schoolSummaries(?int $schoolID, Carbon $asOf, ?int $frequencyMonths = null): Collection
    {
        if (!Schema::hasTable('students')) {
            return collect();
        }

        $cycleDays = $this->cycleDays();
        $rate = $this->ratePerStudent();
        $frequency = max(1, $frequencyMonths ?? $this->paymentFrequencyMonths());
        $asOfDate = $asOf->copy()->startOfDay()->toDateString();
        $regExpr = 'COALESCE(admission_date, DATE(created_at))';
        // Each "?" below is bound in order.
        $completed = "FLOOR(DATEDIFF(?, {$regExpr}) / {$cycleDays})";

        $query = DB::table('students')
            ->selectRaw(
                "schoolID,
                COUNT(*) as total_students,
                SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active_students,
                SUM(CASE WHEN status = 'Active' AND {$completed} >= 1 THEN 1 ELSE 0 END) as billable_students,
                SUM(CASE WHEN status = 'Active' AND {$completed} < 1 THEN 1 ELSE 0 END) as excluded_students,
                SUM(CASE WHEN status = 'Active' AND {$completed} = 1 THEN 1 ELSE 0 END) as students_1_cycle,
                SUM(CASE WHEN status = 'Active' AND {$completed} = 2 THEN 1 ELSE 0 END) as students_2_cycles,
                SUM(CASE WHEN status = 'Active' AND {$completed} >= ? THEN 1 ELSE 0 END) as students_full_frequency,
                SUM(CASE
                    WHEN status = 'Active' AND {$completed} >= 1 THEN LEAST({$completed}, ?)
                    ELSE 0
                END) as chargeable_cycles",
                [
                    $asOfDate, // billable
                    $asOfDate, // excluded
                    $asOfDate, // 1 cycle
                    $asOfDate, // 2 cycles
                    $asOfDate, $frequency, // full frequency
                    $asOfDate, $asOfDate, $frequency, // chargeable cycles
                ]
            )
            ->groupBy('schoolID');

        if ($schoolID) {
            $query->where('schoolID', $schoolID);
        }

        $rows = $query->get()->keyBy('schoolID');
        $schools = School::query()
            ->when($schoolID, fn ($q) => $q->where('schoolID', $schoolID))
            ->orderBy('school_name')
            ->get(['schoolID', 'school_name', 'registration_number']);

        return $schools->map(function ($school) use ($rows, $rate, $asOf, $cycleDays, $frequency) {
            $row = $rows->get($school->schoolID);
            $billable = (int) ($row->billable_students ?? 0);
            $excluded = (int) ($row->excluded_students ?? 0);
            $active = (int) ($row->active_students ?? 0);
            $total = (int) ($row->total_students ?? 0);
            $chargeableCycles = (int) ($row->chargeable_cycles ?? 0);
            $fullIfAll = $billable * $frequency * $rate;
            $amount = $chargeableCycles * $rate;

            return (object) [
                'schoolID' => (int) $school->schoolID,
                'school_name' => $school->school_name,
                'registration_number' => $school->registration_number,
                'total_students' => $total,
                'active_students' => $active,
                'billable_students' => $billable,
                'excluded_students' => $excluded,
                'students_1_cycle' => (int) ($row->students_1_cycle ?? 0),
                'students_2_cycles' => (int) ($row->students_2_cycles ?? 0),
                'students_full_frequency' => (int) ($row->students_full_frequency ?? 0),
                'chargeable_cycles' => $chargeableCycles,
                'estimated_amount' => $amount,
                'full_frequency_amount' => $fullIfAll,
                'proration_savings' => max(0, $fullIfAll - $amount),
                'rate' => $rate,
                'cycle_days' => $cycleDays,
                'payment_frequency_months' => $frequency,
                'as_of' => $asOf->toDateString(),
            ];
        });
    }

    /**
     * Student-level breakdown for one school (with prorated charge).
     */
    public function schoolStudentBreakdown(
        int $schoolID,
        Carbon $asOf,
        ?string $filter = null,
        ?int $frequencyMonths = null
    ): Collection {
        $frequency = max(1, $frequencyMonths ?? $this->paymentFrequencyMonths());
        $rate = $this->ratePerStudent();

        $students = Student::where('schoolID', $schoolID)
            ->where('status', 'Active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get([
                'studentID',
                'first_name',
                'middle_name',
                'last_name',
                'admission_number',
                'admission_date',
                'status',
                'created_at',
            ]);

        return $students->map(function ($student) use ($asOf, $frequency, $rate) {
            $reg = $this->registrationDate($student);
            $days = $this->daysRegistered($reg, $asOf);
            $completed = $this->completedCycles($reg, $asOf);
            $chargeCycles = $this->chargeableCycles($reg, $asOf, $frequency);
            $billable = $chargeCycles > 0;
            $fullAmount = $frequency * $rate;
            $amount = $chargeCycles * $rate;

            return (object) [
                'studentID' => $student->studentID,
                'name' => trim(implode(' ', array_filter([
                    $student->first_name,
                    $student->middle_name,
                    $student->last_name,
                ]))),
                'admission_number' => $student->admission_number,
                'registration_date' => $reg?->toDateString(),
                'days_registered' => $days,
                'completed_cycles' => $completed,
                'chargeable_cycles' => $chargeCycles,
                'amount' => $amount,
                'full_frequency_amount' => $fullAmount,
                'is_prorated' => $billable && $chargeCycles < $frequency,
                'billable' => $billable,
                'status_label' => !$billable
                    ? 'Excluded (< ' . $this->cycleDays() . ' days)'
                    : ($chargeCycles < $frequency
                        ? "Prorated ({$chargeCycles}/{$frequency} periods)"
                        : "Full ({$frequency} periods)"),
            ];
        })->when($filter === 'billable', fn ($c) => $c->where('billable', true)->values())
          ->when($filter === 'excluded', fn ($c) => $c->where('billable', false)->values())
          ->when($filter === 'prorated', fn ($c) => $c->where('is_prorated', true)->values())
          ->values();
    }
}
