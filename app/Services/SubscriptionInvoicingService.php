<?php

namespace App\Services;

use App\Mail\SubscriptionInvoiceMail;
use App\Models\School;
use App\Models\SchoolSubscriptionContract;
use App\Models\SubscriptionInvoice;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class SubscriptionInvoicingService
{
    public function __construct(private StudentBillingCycleService $billing)
    {
    }

    public function tablesReady(): bool
    {
        return Schema::hasTable('school_subscription_contracts')
            && Schema::hasTable('subscription_invoices');
    }

    /**
     * Build consecutive calendar-month subscription periods from the contract start month.
     * Frequency 1 = one calendar month; frequency 3 = three calendar months, etc.
     *
     * @return Collection<int, object{period_start: Carbon, period_end: Carbon, index: int}>
     */
    public function periodsThrough(SchoolSubscriptionContract $contract, Carbon $through): Collection
    {
        $frequency = $contract->resolvedFrequency();
        $through = $through->copy()->startOfDay();
        $cursor = Carbon::parse($contract->contract_start_date)->startOfMonth();
        $periods = collect();

        if ($frequency < 1 || $cursor->gt($through)) {
            return $periods;
        }

        $index = 1;
        while ($cursor->lte($through)) {
            $periodStart = $cursor->copy()->startOfDay();
            $periodEnd = $cursor->copy()
                ->addMonthsNoOverflow($frequency - 1)
                ->endOfMonth()
                ->startOfDay();

            $periods->push((object) [
                'index' => $index,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ]);

            if ($periodEnd->gte($through)) {
                break;
            }

            $cursor = $periodEnd->copy()->addDay()->startOfMonth();
            $index++;

            if ($index > 240) {
                break;
            }
        }

        return $periods;
    }

    /**
     * Periods that have ended on/before $asOf and still need an invoice.
     */
    public function duePeriods(SchoolSubscriptionContract $contract, ?Carbon $asOf = null): Collection
    {
        $asOf = ($asOf ?? now())->copy()->startOfDay();
        $existing = SubscriptionInvoice::query()
            ->where('schoolID', $contract->schoolID)
            ->where('status', '!=', 'cancelled')
            ->get(['period_start', 'period_end'])
            ->map(fn ($inv) => $inv->period_start->toDateString() . '|' . $inv->period_end->toDateString())
            ->flip();

        return $this->periodsThrough($contract, $asOf)
            ->filter(function ($period) use ($asOf, $existing) {
                if ($period->period_end->gt($asOf)) {
                    return false; // period not finished yet
                }
                $key = $period->period_start->toDateString() . '|' . $period->period_end->toDateString();

                return !$existing->has($key);
            })
            ->values();
    }

    public function nextInvoiceNumber(?Carbon $forDate = null): string
    {
        $forDate = $forDate ?? now();
        $prefix = 'SX-' . $forDate->format('Ym') . '-';

        $last = SubscriptionInvoice::query()
            ->where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $seq = 1;
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create an invoice for one contract period using live student billing totals.
     */
    public function generateInvoiceForPeriod(
        SchoolSubscriptionContract $contract,
        Carbon $periodStart,
        Carbon $periodEnd,
        string $generatedBy = 'system',
        ?int $userId = null,
        bool $forceZero = false
    ): ?SubscriptionInvoice {
        $periodStart = $periodStart->copy()->startOfDay();
        $periodEnd = $periodEnd->copy()->startOfDay();

        $existing = SubscriptionInvoice::query()
            ->where('schoolID', $contract->schoolID)
            ->whereDate('period_start', $periodStart)
            ->whereDate('period_end', $periodEnd)
            ->where('status', '!=', 'cancelled')
            ->first();

        if ($existing) {
            return $existing;
        }

        $frequency = $contract->resolvedFrequency();
        $rate = $contract->resolvedRate();
        $cycleDays = $contract->resolvedCycleDays();

        // Temporarily honour contract rate/cycle via config overlay for summary math
        $summary = $this->billingSummaryForContract($contract, $periodEnd);

        $amount = (int) ($summary->estimated_amount ?? 0);
        if ($amount <= 0 && !$forceZero) {
            // Still create a zero invoice so the period is marked processed
            // (school may have no billable students yet).
        }

        $dueDays = max(0, (int) $contract->invoice_due_days);

        return DB::transaction(function () use (
            $contract,
            $periodStart,
            $periodEnd,
            $summary,
            $frequency,
            $rate,
            $cycleDays,
            $dueDays,
            $generatedBy,
            $userId
        ) {
            $invoice = SubscriptionInvoice::create([
                'schoolID' => $contract->schoolID,
                'contract_id' => $contract->id,
                'invoice_number' => $this->nextInvoiceNumber($periodEnd),
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'as_of_date' => $periodEnd,
                'payment_frequency_months' => $frequency,
                'rate_per_student' => $rate,
                'cycle_days' => $cycleDays,
                'active_students' => (int) ($summary->active_students ?? 0),
                'billable_students' => (int) ($summary->billable_students ?? 0),
                'excluded_students' => (int) ($summary->excluded_students ?? 0),
                'students_1_cycle' => (int) ($summary->students_1_cycle ?? 0),
                'students_2_cycles' => (int) ($summary->students_2_cycles ?? 0),
                'students_full_frequency' => (int) ($summary->students_full_frequency ?? 0),
                'chargeable_cycles' => (int) ($summary->chargeable_cycles ?? 0),
                'amount_due' => (int) ($summary->estimated_amount ?? 0),
                'proration_savings' => (int) ($summary->proration_savings ?? 0),
                'currency' => 'TZS',
                'status' => 'issued',
                'issued_at' => now(),
                'due_date' => $periodEnd->copy()->addDays($dueDays),
                'generated_by' => $generatedBy,
                'generated_by_user_id' => $userId,
                'snapshot' => [
                    'school_name' => $summary->school_name ?? null,
                    'registration_number' => $summary->registration_number ?? null,
                    'full_frequency_amount' => (int) ($summary->full_frequency_amount ?? 0),
                    'contract_status' => $contract->status,
                ],
            ]);

            $this->refreshContractNextPeriodEnd($contract);

            return $invoice;
        });
    }

    /**
     * Generate all due invoices for one contract (or all active auto contracts).
     *
     * @return Collection<int, SubscriptionInvoice>
     */
    public function generateDueInvoices(
        ?SchoolSubscriptionContract $contract = null,
        ?Carbon $asOf = null,
        string $generatedBy = 'system',
        ?int $userId = null
    ): Collection {
        $asOf = ($asOf ?? now())->copy()->startOfDay();
        $created = collect();

        $contracts = $contract
            ? collect([$contract])
            : SchoolSubscriptionContract::query()
                ->where('status', 'active')
                ->where('auto_invoice', true)
                ->where(function ($q) use ($asOf) {
                    $q->whereNull('next_period_end')
                        ->orWhereDate('next_period_end', '<=', $asOf);
                })
                ->orderBy('id')
                ->get();

        foreach ($contracts as $c) {
            foreach ($this->duePeriods($c, $asOf) as $period) {
                $invoice = $this->generateInvoiceForPeriod(
                    $c,
                    $period->period_start,
                    $period->period_end,
                    $generatedBy,
                    $userId,
                    true
                );
                if ($invoice) {
                    $created->push($invoice);
                    $this->sendInvoiceEmail($invoice);
                }
            }
            $this->refreshContractNextPeriodEnd($c);
        }

        return $created;
    }

    /**
     * Month-end run: invoices for every completed calendar period ending on/before
     * the last day of the target month (default: previous calendar month), then email schools.
     *
     * @return Collection<int, SubscriptionInvoice>
     */
    public function generateMonthEndInvoices(
        ?Carbon $forMonth = null,
        ?int $schoolID = null,
        string $generatedBy = 'system',
        ?int $userId = null,
        bool $sendEmail = true
    ): Collection {
        // Target the completed month (e.g. on 1 Dec run for November).
        $month = ($forMonth ?? now()->subMonthNoOverflow())->copy()->startOfMonth();
        $asOf = $month->copy()->endOfMonth()->startOfDay();

        $contracts = SchoolSubscriptionContract::query()
            ->where('status', 'active')
            ->where('auto_invoice', true)
            ->when($schoolID, fn ($q) => $q->where('schoolID', $schoolID))
            ->orderBy('id')
            ->get();

        $created = collect();

        foreach ($contracts as $contract) {
            // Skip schools whose contract starts after this month
            if (Carbon::parse($contract->contract_start_date)->startOfMonth()->gt($month)) {
                continue;
            }

            // All completed periods through month end (includes catch-up for missed months)
            foreach ($this->duePeriods($contract, $asOf) as $period) {
                $invoice = $this->generateInvoiceForPeriod(
                    $contract,
                    $period->period_start,
                    $period->period_end,
                    $generatedBy,
                    $userId,
                    true
                );

                if ($invoice) {
                    $created->push($invoice);
                    if ($sendEmail) {
                        $this->sendInvoiceEmail($invoice);
                    }
                }
            }

            $this->refreshContractNextPeriodEnd($contract);
        }

        return $created;
    }

    /**
     * Resolve email recipients: contract billing contact, then school email.
     *
     * @return array<int, string>
     */
    public function resolveInvoiceRecipients(SubscriptionInvoice $invoice): array
    {
        $invoice->loadMissing(['school', 'contract']);
        $emails = [];

        $contact = trim((string) ($invoice->contract?->billing_contact_email ?? ''));
        if ($contact !== '' && filter_var($contact, FILTER_VALIDATE_EMAIL)) {
            $emails[] = strtolower($contact);
        }

        $schoolEmail = trim((string) ($invoice->school?->email ?? ''));
        if ($schoolEmail !== '' && filter_var($schoolEmail, FILTER_VALIDATE_EMAIL)) {
            $emails[] = strtolower($schoolEmail);
        }

        return array_values(array_unique($emails));
    }

    /**
     * Email invoice to the school (total students + total payment in body).
     * Skips if already sent unless $force is true.
     */
    public function sendInvoiceEmail(SubscriptionInvoice $invoice, bool $force = false): bool
    {
        if (!$force && $invoice->email_sent_at) {
            return true;
        }

        if ($invoice->status === 'cancelled') {
            return false;
        }

        $recipients = $this->resolveInvoiceRecipients($invoice);
        if (empty($recipients)) {
            $invoice->email_error = 'No valid school/billing email address.';
            $invoice->save();
            Log::warning('Subscription invoice email skipped: no recipients', [
                'invoice_id' => $invoice->id,
                'schoolID' => $invoice->schoolID,
            ]);

            return false;
        }

        try {
            Mail::to($recipients)->send(new SubscriptionInvoiceMail($invoice));
            $invoice->email_sent_at = now();
            $invoice->email_recipients = implode(', ', $recipients);
            $invoice->email_error = null;
            $invoice->save();

            return true;
        } catch (\Throwable $e) {
            $invoice->email_error = $e->getMessage();
            $invoice->save();
            Log::error('Subscription invoice email failed: ' . $e->getMessage(), [
                'invoice_id' => $invoice->id,
                'schoolID' => $invoice->schoolID,
            ]);

            return false;
        }
    }

    public function refreshContractNextPeriodEnd(SchoolSubscriptionContract $contract): void
    {
        $asOf = now()->startOfDay();
        $periods = $this->periodsThrough($contract, $asOf->copy()->addYears(2));
        $next = null;

        foreach ($periods as $period) {
            $exists = SubscriptionInvoice::query()
                ->where('schoolID', $contract->schoolID)
                ->whereDate('period_start', $period->period_start)
                ->whereDate('period_end', $period->period_end)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if (!$exists) {
                $next = $period->period_end;
                break;
            }
        }

        $contract->next_period_end = $next;
        $contract->save();
    }

    /**
     * Billing summary using contract rate/frequency/cycle overrides.
     */
    public function billingSummaryForContract(SchoolSubscriptionContract $contract, Carbon $asOf): object
    {
        $frequency = $contract->resolvedFrequency();
        $rate = $contract->resolvedRate();
        $cycleDays = $contract->resolvedCycleDays();

        // StudentBillingCycleService reads rate/cycle from config — overlay for this call.
        $prevRate = config('services.billing.per_student_month');
        $prevCycle = config('services.billing.cycle_days');
        config([
            'services.billing.per_student_month' => $rate,
            'services.billing.cycle_days' => $cycleDays,
        ]);

        try {
            $summary = $this->billing->schoolSummaries((int) $contract->schoolID, $asOf, $frequency)->first();
        } finally {
            config([
                'services.billing.per_student_month' => $prevRate,
                'services.billing.cycle_days' => $prevCycle,
            ]);
        }

        if (!$summary) {
            $school = School::find($contract->schoolID);

            return (object) [
                'schoolID' => (int) $contract->schoolID,
                'school_name' => $school?->school_name,
                'registration_number' => $school?->registration_number,
                'active_students' => 0,
                'billable_students' => 0,
                'excluded_students' => 0,
                'students_1_cycle' => 0,
                'students_2_cycles' => 0,
                'students_full_frequency' => 0,
                'chargeable_cycles' => 0,
                'estimated_amount' => 0,
                'full_frequency_amount' => 0,
                'proration_savings' => 0,
            ];
        }

        return $summary;
    }

    /**
     * Ensure an active contract exists for a school (defaults from global billing config).
     */
    public function ensureContract(
        int $schoolID,
        ?Carbon $startDate = null,
        ?int $frequencyMonths = null
    ): SchoolSubscriptionContract {
        $existing = SchoolSubscriptionContract::query()
            ->where('schoolID', $schoolID)
            ->where('status', 'active')
            ->latest('id')
            ->first();

        if ($existing) {
            return $existing;
        }

        $frequency = max(1, $frequencyMonths ?? $this->billing->paymentFrequencyMonths());
        $start = ($startDate ?? now())->copy()->startOfDay();
        $periodEnd = $start->copy()
            ->startOfMonth()
            ->addMonthsNoOverflow($frequency - 1)
            ->endOfMonth()
            ->startOfDay();

        $contract = SchoolSubscriptionContract::create([
            'schoolID' => $schoolID,
            'payment_frequency_months' => $frequency,
            'rate_per_student' => null,
            'cycle_days' => null,
            'contract_start_date' => $start,
            'next_period_end' => $periodEnd,
            'invoice_due_days' => (int) config('services.billing.invoice_due_days', 14),
            'auto_invoice' => true,
            'status' => 'active',
        ]);

        return $contract;
    }

    public function markPaid(
        SubscriptionInvoice $invoice,
        ?int $paidAmount = null,
        ?string $reference = null,
        ?string $notes = null
    ): SubscriptionInvoice {
        $invoice->status = 'paid';
        $invoice->paid_at = now();
        $invoice->paid_amount = $paidAmount ?? $invoice->amount_due;
        $invoice->payment_reference = $reference;
        $invoice->payment_notes = $notes;
        $invoice->save();

        return $invoice;
    }

    public function cancel(SubscriptionInvoice $invoice, ?string $notes = null): SubscriptionInvoice
    {
        if (!$invoice->isCancellable()) {
            return $invoice;
        }

        $invoice->status = 'cancelled';
        if ($notes) {
            $invoice->notes = trim(($invoice->notes ? $invoice->notes . "\n" : '') . $notes);
        }
        $invoice->save();

        if ($invoice->contract_id) {
            $contract = SchoolSubscriptionContract::find($invoice->contract_id);
            if ($contract) {
                $this->refreshContractNextPeriodEnd($contract);
            }
        }

        return $invoice;
    }

    public function refreshOverdueStatuses(): int
    {
        return SubscriptionInvoice::query()
            ->where('status', 'issued')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);
    }
}
