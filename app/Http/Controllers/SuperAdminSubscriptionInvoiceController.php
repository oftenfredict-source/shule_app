<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SchoolSubscriptionContract;
use App\Models\SubscriptionInvoice;
use App\Services\StudentBillingCycleService;
use App\Services\SubscriptionInvoicingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SuperAdminSubscriptionInvoiceController extends Controller
{
    public function __construct(
        private SubscriptionInvoicingService $invoicing,
        private StudentBillingCycleService $billing
    ) {
    }

    private function ensureSuperAdmin()
    {
        if (Session::get('user_type') !== 'SuperAdmin') {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized access. Please login as Super Admin.',
                ], 403);
            }

            return redirect()->route('login')->with('error', 'Unauthorized access. Please login as Super Admin.');
        }

        return null;
    }

    private function sessionUserId(): ?int
    {
        $id = Session::get('userID') ?: Session::get('id') ?: Session::get('user_id');

        return $id ? (int) $id : null;
    }

    public function index(Request $request)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->invoicing->tablesReady()) {
            return view('SuperAdmin.subscription_invoices', [
                'invoices' => collect(),
                'contracts' => collect(),
                'schools' => collect(),
                'counts' => [
                    'issued' => 0,
                    'overdue' => 0,
                    'paid' => 0,
                    'amount_open' => 0,
                    'emailed' => 0,
                    'students_open' => 0,
                ],
                'tableMissing' => true,
                'filters' => [],
            ]);
        }

        $this->invoicing->refreshOverdueStatuses();

        $q = SubscriptionInvoice::with(['school:schoolID,school_name,registration_number,email', 'contract'])
            ->latest('id');

        if ($request->filled('status')) {
            $q->where('status', $request->input('status'));
        }
        if ($request->filled('schoolID')) {
            $q->where('schoolID', (int) $request->input('schoolID'));
        }
        if ($request->input('received') === 'yes') {
            $q->whereNotNull('email_sent_at');
        } elseif ($request->input('received') === 'no') {
            $q->whereNull('email_sent_at')->where('status', '!=', 'cancelled');
        }
        if ($request->filled('search')) {
            $term = '%' . $request->input('search') . '%';
            $q->where(function ($inner) use ($term) {
                $inner->where('invoice_number', 'like', $term)
                    ->orWhere('payment_reference', 'like', $term)
                    ->orWhere('notes', 'like', $term)
                    ->orWhere('email_recipients', 'like', $term);
            });
        }

        $invoices = $q->paginate(25)->withQueryString();

        $openQuery = SubscriptionInvoice::whereIn('status', ['issued', 'overdue']);
        $counts = [
            'issued' => SubscriptionInvoice::where('status', 'issued')->count(),
            'overdue' => SubscriptionInvoice::where('status', 'overdue')->count(),
            'paid' => SubscriptionInvoice::where('status', 'paid')->count(),
            'amount_open' => (int) (clone $openQuery)->sum('amount_due'),
            'emailed' => SubscriptionInvoice::whereNotNull('email_sent_at')->count(),
            'students_open' => (int) (clone $openQuery)->sum('billable_students'),
        ];

        $contracts = SchoolSubscriptionContract::with('school:schoolID,school_name')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $schools = School::orderBy('school_name')->get(['schoolID', 'school_name', 'registration_number', 'email']);

        return view('SuperAdmin.subscription_invoices', [
            'invoices' => $invoices,
            'contracts' => $contracts,
            'schools' => $schools,
            'counts' => $counts,
            'tableMissing' => false,
            'filters' => [
                'status' => $request->input('status'),
                'schoolID' => $request->input('schoolID'),
                'search' => $request->input('search'),
                'received' => $request->input('received'),
            ],
            'defaultFrequency' => $this->billing->paymentFrequencyMonths(),
            'defaultRate' => $this->billing->ratePerStudent(),
            'defaultCycleDays' => $this->billing->cycleDays(),
        ]);
    }

    public function show(Request $request, $id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->invoicing->tablesReady()) {
            return redirect()->route('superadmin.subscription_invoices')
                ->with('error', 'Subscription billing tables are missing.');
        }

        $invoice = SubscriptionInvoice::with(['school', 'contract'])->findOrFail($id);
        $invoice->markOverdueIfNeeded();

        $students = collect();
        if ($invoice->schoolID) {
            $prevRate = config('services.billing.per_student_month');
            $prevCycle = config('services.billing.cycle_days');
            config([
                'services.billing.per_student_month' => (int) $invoice->rate_per_student,
                'services.billing.cycle_days' => (int) $invoice->cycle_days,
            ]);
            try {
                $students = $this->billing->schoolStudentBreakdown(
                    (int) $invoice->schoolID,
                    Carbon::parse($invoice->as_of_date),
                    'billable',
                    (int) $invoice->payment_frequency_months
                );
            } finally {
                config([
                    'services.billing.per_student_month' => $prevRate,
                    'services.billing.cycle_days' => $prevCycle,
                ]);
            }
        }

        $perPage = max(10, min(100, (int) $request->input('per_page', 25)));
        $page = max(1, (int) $request->input('page', 1));
        $total = $students->count();
        $students = new LengthAwarePaginator(
            $students->forPage($page, $perPage)->values(),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('SuperAdmin.subscription_invoice_show', [
            'invoice' => $invoice,
            'students' => $students,
        ]);
    }

    public function storeContract(Request $request)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->invoicing->tablesReady()) {
            return back()->with('error', 'Subscription billing tables are missing. Run migrations.');
        }

        $validator = Validator::make($request->all(), [
            'schoolID' => 'required|integer',
            'payment_frequency_months' => 'required|integer|min:1|max:12',
            'contract_start_date' => 'required|date',
            'rate_per_student' => 'nullable|integer|min:0',
            'cycle_days' => 'nullable|integer|min:1|max:90',
            'invoice_due_days' => 'nullable|integer|min:0|max:90',
            'billing_contact_name' => 'nullable|string|max:160',
            'billing_contact_email' => 'nullable|email|max:160',
            'billing_contact_phone' => 'nullable|string|max:40',
            'notes' => 'nullable|string|max:2000',
            'auto_invoice' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $school = School::find($request->input('schoolID'));
        if (!$school) {
            return back()->with('error', 'School not found.')->withInput();
        }

        // End any existing active contract for this school
        SchoolSubscriptionContract::where('schoolID', $school->schoolID)
            ->where('status', 'active')
            ->update(['status' => 'ended']);

        $frequency = (int) $request->input('payment_frequency_months');
        $start = Carbon::parse($request->input('contract_start_date'))->startOfDay();
        $periodEnd = $start->copy()
            ->startOfMonth()
            ->addMonthsNoOverflow($frequency - 1)
            ->endOfMonth()
            ->startOfDay();

        $contract = SchoolSubscriptionContract::create([
            'schoolID' => $school->schoolID,
            'payment_frequency_months' => $frequency,
            'rate_per_student' => $request->filled('rate_per_student') ? (int) $request->input('rate_per_student') : null,
            'cycle_days' => $request->filled('cycle_days') ? (int) $request->input('cycle_days') : null,
            'contract_start_date' => $start,
            'next_period_end' => $periodEnd,
            'invoice_due_days' => (int) ($request->input('invoice_due_days') ?? config('services.billing.invoice_due_days', 14)),
            'auto_invoice' => $request->boolean('auto_invoice', true),
            'status' => 'active',
            'billing_contact_name' => $request->input('billing_contact_name'),
            'billing_contact_email' => $request->input('billing_contact_email'),
            'billing_contact_phone' => $request->input('billing_contact_phone'),
            'notes' => $request->input('notes'),
        ]);

        return redirect()
            ->route('superadmin.subscription_invoices')
            ->with('success', 'Subscription contract saved for ' . $school->school_name . '. Next invoice period ends ' . $contract->next_period_end->format('d M Y') . '.');
    }

    public function updateContract(Request $request, $id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $contract = SchoolSubscriptionContract::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'payment_frequency_months' => 'required|integer|min:1|max:12',
            'status' => 'required|in:active,paused,ended',
            'rate_per_student' => 'nullable|integer|min:0',
            'cycle_days' => 'nullable|integer|min:1|max:90',
            'invoice_due_days' => 'nullable|integer|min:0|max:90',
            'auto_invoice' => 'nullable|boolean',
            'billing_contact_name' => 'nullable|string|max:160',
            'billing_contact_email' => 'nullable|email|max:160',
            'billing_contact_phone' => 'nullable|string|max:40',
            'notes' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $contract->fill([
            'payment_frequency_months' => (int) $request->input('payment_frequency_months'),
            'status' => $request->input('status'),
            'rate_per_student' => $request->filled('rate_per_student') ? (int) $request->input('rate_per_student') : null,
            'cycle_days' => $request->filled('cycle_days') ? (int) $request->input('cycle_days') : null,
            'invoice_due_days' => (int) ($request->input('invoice_due_days') ?? $contract->invoice_due_days),
            'auto_invoice' => $request->boolean('auto_invoice'),
            'billing_contact_name' => $request->input('billing_contact_name'),
            'billing_contact_email' => $request->input('billing_contact_email'),
            'billing_contact_phone' => $request->input('billing_contact_phone'),
            'notes' => $request->input('notes'),
        ]);
        $contract->save();
        $this->invoicing->refreshContractNextPeriodEnd($contract);

        return back()->with('success', 'Contract updated.');
    }

    public function generate(Request $request)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        if (!$this->invoicing->tablesReady()) {
            return back()->with('error', 'Subscription billing tables are missing.');
        }

        $schoolID = $request->filled('schoolID') ? (int) $request->input('schoolID') : null;
        $asOf = $request->filled('as_of')
            ? Carbon::parse($request->input('as_of'))->startOfDay()
            : now()->startOfDay();

        if ($schoolID) {
            $contract = SchoolSubscriptionContract::where('schoolID', $schoolID)
                ->where('status', 'active')
                ->latest('id')
                ->first();

            if (!$contract) {
                if (!$request->boolean('create_contract')) {
                    return back()->with('error', 'No active subscription contract for this school. Create a contract first.');
                }
                $contract = $this->invoicing->ensureContract($schoolID, null, $this->billing->paymentFrequencyMonths());
            }

            $created = $this->invoicing->generateDueInvoices(
                $contract,
                $asOf,
                'user',
                $this->sessionUserId()
            );
        } else {
            $created = $this->invoicing->generateDueInvoices(
                null,
                $asOf,
                'user',
                $this->sessionUserId()
            );
        }

        $msg = $created->isEmpty()
            ? 'No new invoices were due for the selected period.'
            : 'Generated ' . $created->count() . ' invoice(s): ' . $created->pluck('invoice_number')->implode(', ');

        return redirect()
            ->route('superadmin.subscription_invoices')
            ->with($created->isEmpty() ? 'info' : 'success', $msg);
    }

    public function markPaid(Request $request, $id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $invoice = SubscriptionInvoice::findOrFail($id);

        if ($invoice->status === 'cancelled') {
            return back()->with('error', 'Cancelled invoices cannot be marked paid.');
        }

        $validator = Validator::make($request->all(), [
            'paid_amount' => 'nullable|integer|min:0',
            'payment_reference' => 'nullable|string|max:120',
            'payment_notes' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $this->invoicing->markPaid(
            $invoice,
            $request->filled('paid_amount') ? (int) $request->input('paid_amount') : null,
            $request->input('payment_reference'),
            $request->input('payment_notes')
        );

        return back()->with('success', 'Invoice ' . $invoice->invoice_number . ' marked as paid.');
    }

    public function cancel(Request $request, $id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $invoice = SubscriptionInvoice::findOrFail($id);
        if (!$invoice->isCancellable()) {
            return back()->with('error', 'This invoice cannot be cancelled.');
        }

        $this->invoicing->cancel($invoice, $request->input('notes'));

        return redirect()
            ->route('superadmin.subscription_invoices')
            ->with('success', 'Invoice ' . $invoice->invoice_number . ' cancelled.');
    }

    public function sendEmail(Request $request, $id)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $invoice = SubscriptionInvoice::with(['school', 'contract'])->findOrFail($id);
        $ok = $this->invoicing->sendInvoiceEmail($invoice, true);

        if ($ok) {
            return back()->with(
                'success',
                'Invoice emailed to ' . ($invoice->email_recipients ?: 'school') .
                ' (students: ' . number_format($invoice->billable_students) .
                ', total: TZS ' . number_format($invoice->amount_due) . ').'
            );
        }

        return back()->with('error', $invoice->email_error ?: 'Failed to send invoice email.');
    }
}
