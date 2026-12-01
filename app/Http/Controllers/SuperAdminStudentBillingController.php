<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Services\StudentBillingCycleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Session;

class SuperAdminStudentBillingController extends Controller
{
    public function __construct(private StudentBillingCycleService $billing)
    {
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

    /**
     * Resolve as-of date for a billing month (YYYY-MM).
     * Current month → today; past/future months → last day of that month.
     */
    private function resolveAsOf(?string $month): Carbon
    {
        try {
            $monthStart = $month
                ? Carbon::createFromFormat('Y-m', $month)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable $e) {
            $monthStart = now()->startOfMonth();
        }

        $monthEnd = $monthStart->copy()->endOfMonth()->startOfDay();
        $today = now()->startOfDay();

        if ($monthStart->isSameMonth($today)) {
            return $today;
        }

        return $monthEnd;
    }

    private function resolveFrequency(Request $request): int
    {
        $freq = (int) $request->input('frequency', $this->billing->paymentFrequencyMonths());

        return max(1, min(12, $freq));
    }

    public function index(Request $request)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $month = $request->input('month', now()->format('Y-m'));
        $schoolID = $request->filled('schoolID') ? (int) $request->input('schoolID') : null;
        $frequency = $this->resolveFrequency($request);
        $asOf = $this->resolveAsOf($month);

        $summaries = $this->billing->schoolSummaries($schoolID, $asOf, $frequency);
        $totals = [
            'active' => (int) $summaries->sum('active_students'),
            'billable' => (int) $summaries->sum('billable_students'),
            'excluded' => (int) $summaries->sum('excluded_students'),
            'cycles' => (int) $summaries->sum('chargeable_cycles'),
            'amount' => (int) $summaries->sum('estimated_amount'),
            'proration_savings' => (int) $summaries->sum('proration_savings'),
            'students_1_cycle' => (int) $summaries->sum('students_1_cycle'),
            'students_2_cycles' => (int) $summaries->sum('students_2_cycles'),
            'students_full_frequency' => (int) $summaries->sum('students_full_frequency'),
        ];

        $schools = School::orderBy('school_name')->get(['schoolID', 'school_name']);

        return view('SuperAdmin.student_billing', [
            'summaries' => $summaries,
            'totals' => $totals,
            'schools' => $schools,
            'month' => $asOf->format('Y-m'),
            'asOf' => $asOf,
            'cycleDays' => $this->billing->cycleDays(),
            'rate' => $this->billing->ratePerStudent(),
            'frequency' => $frequency,
            'selectedSchoolID' => $schoolID,
        ]);
    }

    public function show(Request $request, $schoolID)
    {
        if ($resp = $this->ensureSuperAdmin()) {
            return $resp;
        }

        $school = School::findOrFail($schoolID);
        $month = $request->input('month', now()->format('Y-m'));
        $filter = $request->input('filter'); // billable|excluded|prorated|null
        $frequency = $this->resolveFrequency($request);
        $asOf = $this->resolveAsOf($month);

        $summary = $this->billing->schoolSummaries((int) $schoolID, $asOf, $frequency)->first();
        $students = $this->billing->schoolStudentBreakdown((int) $schoolID, $asOf, $filter, $frequency);
        $studentsTotalAmount = (int) $students->sum('amount');

        $perPage = max(10, min(100, (int) $request->input('per_page', 25)));
        $page = max(1, (int) $request->input('page', 1));
        $students = new LengthAwarePaginator(
            $students->forPage($page, $perPage)->values(),
            $students->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('SuperAdmin.student_billing_show', [
            'school' => $school,
            'summary' => $summary,
            'students' => $students,
            'studentsTotalAmount' => $studentsTotalAmount,
            'month' => $asOf->format('Y-m'),
            'asOf' => $asOf,
            'filter' => $filter,
            'cycleDays' => $this->billing->cycleDays(),
            'rate' => $this->billing->ratePerStudent(),
            'frequency' => $frequency,
        ]);
    }
}
