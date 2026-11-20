<?php

namespace App\Console\Commands;

use App\Models\SchoolSubscriptionContract;
use App\Services\SubscriptionInvoicingService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateSubscriptionInvoices extends Command
{
    protected $signature = 'billing:generate-subscription-invoices
                            {--school= : Limit to one schoolID}
                            {--month= : Billing month to close (Y-m). Default: previous calendar month}
                            {--as-of= : Legacy as-of date (Y-m-d); ignored when --month is used}
                            {--send-email=1 : Email each invoice to the school (1/0)}
                            {--resend : Re-send email even if already sent}
                            {--dry-run : List due periods without creating invoices}';

    protected $description = 'At month end: generate subscription invoices and email schools (students + total payment)';

    public function handle(SubscriptionInvoicingService $invoicing): int
    {
        if (!$invoicing->tablesReady()) {
            $this->error('Subscription billing tables are missing. Run migrations first.');

            return self::FAILURE;
        }

        $invoicing->refreshOverdueStatuses();

        $schoolID = $this->option('school') ? (int) $this->option('school') : null;
        $sendEmail = !in_array((string) $this->option('send-email'), ['0', 'false', 'no'], true);

        if ($this->option('month')) {
            $forMonth = Carbon::createFromFormat('Y-m', $this->option('month'))->startOfMonth();
        } elseif ($this->option('as-of')) {
            $forMonth = Carbon::parse($this->option('as-of'))->startOfMonth();
        } else {
            // Default month-end behaviour: close the previous calendar month
            $forMonth = now()->subMonthNoOverflow()->startOfMonth();
        }

        $asOf = $forMonth->copy()->endOfMonth()->startOfDay();

        if ($this->option('dry-run')) {
            $contracts = SchoolSubscriptionContract::query()
                ->where('status', 'active')
                ->where('auto_invoice', true)
                ->when($schoolID, fn ($q) => $q->where('schoolID', $schoolID))
                ->with('school:schoolID,school_name,email')
                ->get();

            $rows = [];
            foreach ($contracts as $contract) {
                if (Carbon::parse($contract->contract_start_date)->startOfMonth()->gt($forMonth)) {
                    continue;
                }
                foreach ($invoicing->duePeriods($contract, $asOf) as $period) {
                    $rows[] = [
                        $contract->schoolID,
                        $contract->school?->school_name,
                        $contract->school?->email ?: ($contract->billing_contact_email ?: '—'),
                        $period->period_start->toDateString(),
                        $period->period_end->toDateString(),
                        $contract->resolvedFrequency() . ' mo',
                    ];
                }
            }

            if (empty($rows)) {
                $this->info('No month-end invoices due for ' . $forMonth->format('Y-m'));
            } else {
                $this->table(
                    ['School ID', 'School', 'Email', 'Period start', 'Period end', 'Frequency'],
                    $rows
                );
                $this->info(count($rows) . ' invoice(s) would be generated for ' . $forMonth->format('F Y') . '.');
            }

            return self::SUCCESS;
        }

        $created = $invoicing->generateMonthEndInvoices(
            $forMonth,
            $schoolID,
            'system',
            null,
            $sendEmail
        );

        // Optionally re-email existing invoices for this month that were not emailed
        if ($sendEmail || $this->option('resend')) {
            $pending = \App\Models\SubscriptionInvoice::query()
                ->where('status', '!=', 'cancelled')
                ->whereDate('period_end', '>=', $forMonth->toDateString())
                ->whereDate('period_end', '<=', $asOf->toDateString())
                ->when($schoolID, fn ($q) => $q->where('schoolID', $schoolID))
                ->when(!$this->option('resend'), fn ($q) => $q->whereNull('email_sent_at'))
                ->get();

            foreach ($pending as $invoice) {
                if ($created->contains('id', $invoice->id)) {
                    continue; // already emailed during create
                }
                $ok = $invoicing->sendInvoiceEmail($invoice, (bool) $this->option('resend'));
                $this->line(($ok ? 'Emailed' : 'Email failed') . ' ' . $invoice->invoice_number);
            }
        }

        $this->info(sprintf(
            'Month-end %s: generated %d invoice(s)%s.',
            $forMonth->format('Y-m'),
            $created->count(),
            $sendEmail ? ' and emailed schools' : ''
        ));

        foreach ($created as $invoice) {
            $this->line(sprintf(
                '  %s · school #%d · students=%d · TZS %s · email=%s',
                $invoice->invoice_number,
                $invoice->schoolID,
                $invoice->billable_students,
                number_format($invoice->amount_due),
                $invoice->email_sent_at ? 'sent' : ($invoice->email_error ?: 'pending')
            ));
        }

        return self::SUCCESS;
    }
}
