<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Expense;
use App\Models\PaymentRecord;
use App\Models\StudentFeePayment;
use App\Models\TransportBoardingLog;
use App\Models\TransportRoute;
use App\Models\TransportStudentRegistration;
use App\Models\TransportTrip;
use App\Models\TransportVehicle;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class TransportReportController extends Controller
{
    private const REPORT_TYPES = [
        'daily' => 'Daily Report',
        'income' => 'Transport Income',
        'expenses' => 'Transport Expenses',
        'profit_loss' => 'Profit / Loss',
        'students' => 'Transport Students',
        'students_by_route' => 'Students per Route',
        'workers' => 'Workers & Salaries',
        'outstanding' => 'Outstanding Payments',
        'collection' => 'Collection Performance',
    ];

    private function authorizeAdmin()
    {
        if (Session::get('user_type') !== 'Admin') {
            return redirect()->route('login')->with('error', 'Unauthorized access. Please login as Admin.');
        }
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return redirect()->route('login')->with('error', 'School session missing.');
        }

        return (int) $schoolID;
    }

    public function index(Request $request)
    {
        $schoolID = $this->authorizeAdmin();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $filters = $this->resolveFilters($request, $schoolID);
        $payload = $this->buildReport($schoolID, $filters);

        $academicYears = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->get(['academic_yearID', 'year', 'year_name', 'is_current']);

        $selectedYear = $academicYears->firstWhere('academic_yearID', $filters['academic_yearID'])
            ?: $academicYears->first();

        $routes = TransportRoute::where('schoolID', $schoolID)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'status']);

        return view('Admin.transport_reports', [
            'reportTypes' => self::REPORT_TYPES,
            'filters' => $filters,
            'payload' => $payload,
            'academicYears' => $academicYears,
            'selectedYear' => $selectedYear,
            'routes' => $routes,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $schoolID = $this->authorizeAdmin();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $filters = $this->resolveFilters($request, $schoolID);
        $payload = $this->buildReport($schoolID, $filters);
        $type = $filters['report'];
        $rows = $this->excelRows($type, $payload);

        $filename = 'transport_' . $type . '_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $schoolID = $this->authorizeAdmin();
        if (!is_int($schoolID)) {
            return $schoolID;
        }

        $filters = $this->resolveFilters($request, $schoolID);
        $payload = $this->buildReport($schoolID, $filters);
        $schoolName = Session::get('school_name') ?: 'School';

        try {
            $pdf = Pdf::loadView('Admin.pdf.transport_report_pdf', [
                'reportTypes' => self::REPORT_TYPES,
                'filters' => $filters,
                'payload' => $payload,
                'schoolName' => $schoolName,
                'generatedAt' => Carbon::now()->format('d M Y H:i'),
            ])->setPaper('a4', 'portrait');

            return $pdf->download('transport_' . $filters['report'] . '_' . date('Ymd_His') . '.pdf');
        } catch (\Throwable $e) {
            $dompdf = new \Dompdf\Dompdf();
            $html = view('Admin.pdf.transport_report_pdf', [
                'reportTypes' => self::REPORT_TYPES,
                'filters' => $filters,
                'payload' => $payload,
                'schoolName' => $schoolName,
                'generatedAt' => Carbon::now()->format('d M Y H:i'),
            ])->render();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="transport_' . $filters['report'] . '_' . date('Ymd_His') . '.pdf"',
            ]);
        }
    }

    private function resolveFilters(Request $request, int $schoolID): array
    {
        $report = (string) $request->input('report', 'daily');
        if (!array_key_exists($report, self::REPORT_TYPES)) {
            $report = 'daily';
        }

        $years = AcademicYear::where('schoolID', $schoolID)
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->get(['academic_yearID', 'is_current']);

        $yearID = (int) ($request->input('academic_yearID')
            ?: optional($years->firstWhere('is_current', 1))->academic_yearID
            ?: optional($years->first())->academic_yearID);

        $routeID = $request->filled('route_id') ? (int) $request->input('route_id') : null;

        $today = Carbon::today();
        $from = $request->input('date_from') ?: $request->input('report_date');
        $to = $request->input('date_to') ?: $request->input('report_date');
        try {
            $to = $to ? Carbon::parse($to)->toDateString() : $today->toDateString();
        } catch (\Throwable $e) {
            $to = $today->toDateString();
        }
        try {
            $from = $from
                ? Carbon::parse($from)->toDateString()
                : Carbon::parse($to)->startOfMonth()->toDateString();
        } catch (\Throwable $e) {
            $from = Carbon::parse($to)->startOfMonth()->toDateString();
        }
        if ($to < $from) {
            $from = $to;
        }

        $end = Carbon::parse($to);

        return [
            'report' => $report,
            'academic_yearID' => $yearID ?: null,
            'route_id' => $routeID,
            'report_date' => $to,
            'date_from' => $from,
            'date_to' => $to,
            'day_label' => $end->format('d-M'),
            'period_label' => Carbon::parse($from)->format('d-M') . ' to ' . $end->format('d-M'),
            'period_caption' => Carbon::parse($from)->format('d M Y') . ' to ' . $end->format('d M Y'),
        ];
    }

    private function buildReport(int $schoolID, array $filters): array
    {
        $regsQuery = TransportStudentRegistration::with(['route', 'student'])
            ->where('schoolID', $schoolID)
            ->where('status', 'Active');

        if ($filters['academic_yearID']) {
            $regsQuery->where('academic_yearID', $filters['academic_yearID']);
        }
        if ($filters['route_id']) {
            $regsQuery->where('transport_route_id', $filters['route_id']);
        }

        $registrations = $regsQuery->get();
        $studentIds = $registrations->pluck('studentID')->unique()->filter()->values();
        $feeIds = $registrations->pluck('feeID')->unique()->filter()->values();

        $paidByStudentFee = $this->paidMap($schoolID, $studentIds, $feeIds);
        $collectedInPeriod = $this->collectedInPeriod($schoolID, $registrations, $studentIds, $feeIds, $filters, $paidByStudentFee);

        $expected = 0.0;
        $paidTotal = 0.0;
        $outstanding = 0.0;
        $paidCount = 0;
        $partialCount = 0;
        $unpaidCount = 0;

        $byRoute = [];
        $outstandingRows = [];

        foreach ($registrations as $reg) {
            $exp = (float) ($reg->transport_fee_amount ?? 0);
            $key = $reg->studentID . ':' . ($reg->feeID ?: 0);
            $paid = (float) ($paidByStudentFee[$key] ?? 0);
            // Fallback to registration payment_status when fee ledger has no rows yet
            if ($paid <= 0) {
                $paid = $this->paidFromRegistrationStatus($reg, $exp);
            }
            $bal = max(0, $exp - $paid);
            $status = $this->statusFromAmounts($exp, $paid);
            if ($exp <= 0 && strcasecmp((string) $reg->payment_status, 'Paid') === 0) {
                $status = 'Paid';
            }

            $expected += $exp;
            $paidTotal += min($paid, $exp > 0 ? $exp : $paid);
            $outstanding += $bal;

            if ($status === 'Paid') {
                $paidCount++;
            } elseif ($status === 'Partial') {
                $partialCount++;
            } else {
                $unpaidCount++;
            }

            $rid = (int) ($reg->transport_route_id ?: 0);
            if (!isset($byRoute[$rid])) {
                $byRoute[$rid] = [
                    'route_id' => $rid ?: null,
                    'route_name' => optional($reg->route)->name ?: 'Unassigned',
                    'students' => 0,
                    'expected' => 0.0,
                    'paid' => 0.0,
                    'outstanding' => 0.0,
                    'paid_count' => 0,
                    'partial_count' => 0,
                    'unpaid_count' => 0,
                ];
            }
            $byRoute[$rid]['students']++;
            $byRoute[$rid]['expected'] += $exp;
            $byRoute[$rid]['paid'] += min($paid, $exp > 0 ? $exp : $paid);
            $byRoute[$rid]['outstanding'] += $bal;
            if ($status === 'Paid') {
                $byRoute[$rid]['paid_count']++;
            } elseif ($status === 'Partial') {
                $byRoute[$rid]['partial_count']++;
            } else {
                $byRoute[$rid]['unpaid_count']++;
            }

            if ($bal > 0.009 || $status !== 'Paid') {
                $outstandingRows[] = [
                    'student' => $this->studentName($reg->student),
                    'admission_number' => $reg->student->admission_number ?? null,
                    'route' => optional($reg->route)->name ?: '—',
                    'expected' => $exp,
                    'paid' => $paid,
                    'balance' => $bal,
                    'payment_status' => $status,
                ];
            }
        }

        $routeRows = collect($byRoute)->map(function ($row) {
            $row['collection_pct'] = $row['expected'] > 0
                ? round(($row['paid'] / $row['expected']) * 100, 1)
                : ($row['paid'] > 0 ? 100.0 : 0.0);

            return $row;
        })->sortBy('route_name')->values()->all();

        $expenses = $this->transportExpenses($schoolID, $filters, true);
        $expenseTotal = (float) collect($expenses)->sum('amount');
        $expenseApprovedTotal = (float) collect($expenses)
            ->where('status', 'Approved')
            ->sum('amount');
        $incomeCollected = $filters['date_from'] || $filters['date_to']
            ? $collectedInPeriod
            : $paidTotal;
        $profit = $incomeCollected - $expenseApprovedTotal;
        $collectionPct = $expected > 0 ? round(($paidTotal / $expected) * 100, 1) : 0.0;

        $workers = TransportVehicle::with('route')
            ->where('schoolID', $schoolID)
            ->when($filters['route_id'], fn ($q) => $q->where('transport_route_id', $filters['route_id']))
            ->orderBy('name')
            ->orderBy('plate_number')
            ->get()
            ->map(function (TransportVehicle $v) {
                return [
                    'vehicle' => trim(($v->name ? $v->name . ' · ' : '') . $v->plate_number),
                    'route' => optional($v->route)->name ?: '—',
                    'driver_name' => $v->driver_name ?: '—',
                    'driver_phone' => $v->driver_phone ?: '—',
                    'salary' => null,
                    'status' => $v->status,
                ];
            })->values()->all();

        $studentRows = $registrations->map(function ($reg) use ($paidByStudentFee) {
            $exp = (float) ($reg->transport_fee_amount ?? 0);
            $key = $reg->studentID . ':' . ($reg->feeID ?: 0);
            $paid = (float) ($paidByStudentFee[$key] ?? 0);
            $status = $this->statusFromAmounts($exp, $paid);

            return [
                'student' => $this->studentName($reg->student),
                'admission_number' => $reg->student->admission_number ?? null,
                'route' => optional($reg->route)->name ?: '—',
                'expected' => $exp,
                'paid' => $paid,
                'balance' => max(0, $exp - $paid),
                'payment_status' => $status,
            ];
        })->sortBy('student')->values()->all();

        usort($outstandingRows, fn ($a, $b) => $b['balance'] <=> $a['balance']);

        $daySlice = $this->dailySlice($schoolID, $registrations, $studentIds, $feeIds, $filters['date_to'], $filters['date_to'], $filters, $outstanding, $paidByStudentFee);
        $periodSlice = $this->dailySlice($schoolID, $registrations, $studentIds, $feeIds, $filters['date_from'], $filters['date_to'], $filters, $outstanding, $paidByStudentFee);
        $dayPayments = $this->paymentRows($schoolID, $registrations, $studentIds, $feeIds, $filters['date_from'], $filters['date_to'], $filters, $paidByStudentFee);

        return [
            'summary' => [
                'students' => $registrations->count(),
                'routes' => count($routeRows),
                'expected' => round($expected, 2),
                'income' => round($incomeCollected, 2),
                'paid_total' => round($paidTotal, 2),
                'expenses' => round($expenseTotal, 2),
                'expenses_approved' => round($expenseApprovedTotal, 2),
                'profit' => round($profit, 2),
                'outstanding' => round($outstanding, 2),
                'collection_pct' => $collectionPct,
                'paid_count' => $paidCount,
                'partial_count' => $partialCount,
                'unpaid_count' => $unpaidCount,
                'workers' => count(array_filter($workers, fn ($w) => $w['driver_name'] !== '—')),
                'salary_total' => 0.0,
            ],
            'daily' => [
                'day_label' => $filters['day_label'],
                'period_label' => $filters['period_label'],
                'day' => $daySlice,
                'period' => $periodSlice,
                'payments' => $dayPayments,
            ],
            'by_route' => $routeRows,
            'students' => $studentRows,
            'outstanding' => $outstandingRows,
            'expenses' => $expenses,
            'workers' => $workers,
        ];
    }

    private function dailySlice(
        int $schoolID,
        $registrations,
        $studentIds,
        $feeIds,
        string $from,
        string $to,
        array $filters,
        float $outstandingSnapshot,
        array $paidByStudentFee
    ): array {
        $boarded = 0;
        if (Schema::hasTable('transport_boarding_logs')) {
            $boarded = (int) TransportBoardingLog::where('schoolID', $schoolID)
                ->where('event_type', 'board')
                ->whereDate('trip_date', '>=', $from)
                ->whereDate('trip_date', '<=', $to)
                ->when($filters['route_id'], fn ($q) => $q->where('transport_route_id', $filters['route_id']))
                ->count();
        }

        $trips = 0;
        if (Schema::hasTable('transport_trips')) {
            $trips = (int) TransportTrip::where('schoolID', $schoolID)
                ->whereDate('trip_date', '>=', $from)
                ->whereDate('trip_date', '<=', $to)
                ->when($filters['route_id'], fn ($q) => $q->where('transport_route_id', $filters['route_id']))
                ->count();
        }

        $newRegs = $registrations->filter(function ($reg) use ($from, $to) {
            $at = $reg->registered_at ?: $reg->created_at;
            if (!$at) {
                return false;
            }
            try {
                $d = Carbon::parse($at)->toDateString();
            } catch (\Throwable $e) {
                return false;
            }

            return $d >= $from && $d <= $to;
        });
        $expectedFees = (float) $newRegs->sum(fn ($reg) => (float) ($reg->transport_fee_amount ?? 0));

        $collected = $this->collectedInPeriod(
            $schoolID,
            $registrations,
            $studentIds,
            $feeIds,
            array_merge($filters, ['date_from' => $from, 'date_to' => $to]),
            $paidByStudentFee
        );

        $expenseFilters = array_merge($filters, ['date_from' => $from, 'date_to' => $to]);
        $expenseTotal = (float) collect($this->transportExpenses($schoolID, $expenseFilters, false))->sum('amount');
        $profit = $collected - $expenseTotal;

        return [
            'boarded' => $boarded,
            'trips' => $trips,
            'new_registrations' => $newRegs->count(),
            'expected_fees' => round($expectedFees, 2),
            'fees_collected' => round($collected, 2),
            'outstanding' => round($outstandingSnapshot, 2),
            'profit' => round($profit, 2),
            'expenses' => round($expenseTotal, 2),
            'active_students' => $registrations->count(),
            // legacy keys (exports)
            'orders' => $boarded,
            'gross_sales' => round($expectedFees, 2),
            'collected' => round($collected, 2),
            'circulation' => round($collected, 2),
        ];
    }

    private function paymentRows(
        int $schoolID,
        $registrations,
        $studentIds,
        $feeIds,
        string $from,
        string $to,
        array $filters,
        array $paidByStudentFee
    ): array {
        if (Schema::hasTable('payment_records') && Schema::hasTable('payments') && $studentIds->isNotEmpty() && $feeIds->isNotEmpty()) {
            $q = PaymentRecord::query()
                ->join('payments', 'payments.paymentID', '=', 'payment_records.paymentID')
                ->leftJoin('students', 'students.studentID', '=', 'payments.studentID')
                ->where('payments.schoolID', $schoolID)
                ->whereIn('payments.studentID', $studentIds)
                ->whereIn('payment_records.feeID', $feeIds)
                ->whereDate('payment_records.payment_date', '>=', $from)
                ->whereDate('payment_records.payment_date', '<=', $to);

            if ($filters['academic_yearID']) {
                $q->where('payments.academic_yearID', $filters['academic_yearID']);
            }

            $rows = $q->orderByDesc('payment_records.payment_date')
                ->limit(100)
                ->get([
                    'payment_records.payment_date',
                    'payment_records.paid_amount',
                    'payment_records.reference_number',
                    'payments.studentID',
                    'students.first_name',
                    'students.middle_name',
                    'students.last_name',
                    'students.admission_number',
                ])
                ->map(function ($row) {
                    $name = trim(implode(' ', array_filter([
                        $row->first_name ?? null,
                        $row->middle_name ?? null,
                        $row->last_name ?? null,
                    ]))) ?: '—';

                    return [
                        'date' => $row->payment_date ? Carbon::parse($row->payment_date)->format('d M Y') : '—',
                        'student' => $name,
                        'admission_number' => $row->admission_number ?? null,
                        'reference' => $row->reference_number ?: '—',
                        'amount' => (float) $row->paid_amount,
                    ];
                })->all();

            if (!empty($rows)) {
                return $rows;
            }
        }

        // Fallback: Paid / Partial registrations dated in range
        return $registrations->filter(function ($reg) use ($from, $to, $paidByStudentFee) {
            $exp = (float) ($reg->transport_fee_amount ?? 0);
            $key = $reg->studentID . ':' . ($reg->feeID ?: 0);
            $paid = (float) ($paidByStudentFee[$key] ?? 0);
            if ($paid <= 0) {
                $paid = $this->paidFromRegistrationStatus($reg, $exp);
            }
            if ($paid <= 0) {
                return false;
            }
            $at = $reg->registered_at ?: $reg->created_at;
            if (!$at) {
                return false;
            }
            try {
                $d = Carbon::parse($at)->toDateString();
            } catch (\Throwable $e) {
                return false;
            }

            return $d >= $from && $d <= $to;
        })->map(function ($reg) use ($paidByStudentFee) {
            $exp = (float) ($reg->transport_fee_amount ?? 0);
            $key = $reg->studentID . ':' . ($reg->feeID ?: 0);
            $paid = (float) ($paidByStudentFee[$key] ?? 0);
            if ($paid <= 0) {
                $paid = $this->paidFromRegistrationStatus($reg, $exp);
            }
            $at = $reg->registered_at ?: $reg->created_at;

            return [
                'date' => $at ? Carbon::parse($at)->format('d M Y') : '—',
                'student' => $this->studentName($reg->student),
                'admission_number' => $reg->student->admission_number ?? null,
                'reference' => $reg->payment_status ?: 'Transport fee',
                'amount' => $paid,
            ];
        })->values()->all();
    }

    private function paidFromRegistrationStatus(TransportStudentRegistration $reg, float $expected): float
    {
        $status = (string) ($reg->payment_status ?: 'Unpaid');
        if (strcasecmp($status, 'Paid') === 0) {
            return max($expected, 0);
        }
        if (strcasecmp($status, 'Partial') === 0) {
            return $expected > 0 ? round($expected * 0.5, 2) : 0;
        }

        return 0.0;
    }

    private function paidMap(int $schoolID, $studentIds, $feeIds): array
    {
        if ($studentIds->isEmpty() || $feeIds->isEmpty() || !Schema::hasTable('student_fee_payments')) {
            return [];
        }

        $rows = StudentFeePayment::where('schoolID', $schoolID)
            ->whereIn('studentID', $studentIds)
            ->whereIn('feeID', $feeIds)
            ->select('studentID', 'feeID', DB::raw('SUM(amount_paid) as paid'))
            ->groupBy('studentID', 'feeID')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[$row->studentID . ':' . $row->feeID] = (float) $row->paid;
        }

        return $map;
    }

    private function collectedInPeriod(
        int $schoolID,
        $registrations,
        $studentIds,
        $feeIds,
        array $filters,
        array $paidByStudentFee = []
    ): float {
        $from = $filters['date_from'] ?? null;
        $to = $filters['date_to'] ?? null;

        if ($studentIds->isNotEmpty() && $feeIds->isNotEmpty() && Schema::hasTable('payment_records') && Schema::hasTable('payments')) {
            $q = PaymentRecord::query()
                ->join('payments', 'payments.paymentID', '=', 'payment_records.paymentID')
                ->where('payments.schoolID', $schoolID)
                ->whereIn('payments.studentID', $studentIds)
                ->whereIn('payment_records.feeID', $feeIds);

            if ($filters['academic_yearID']) {
                $q->where('payments.academic_yearID', $filters['academic_yearID']);
            }
            if ($from) {
                $q->whereDate('payment_records.payment_date', '>=', $from);
            }
            if ($to) {
                $q->whereDate('payment_records.payment_date', '<=', $to);
            }

            $sum = (float) $q->sum('payment_records.paid_amount');
            if ($sum > 0) {
                return $sum;
            }
        }

        if ($studentIds->isNotEmpty() && $feeIds->isNotEmpty() && Schema::hasTable('student_fee_payments')) {
            $q = StudentFeePayment::where('schoolID', $schoolID)
                ->whereIn('studentID', $studentIds)
                ->whereIn('feeID', $feeIds);
            if ($from) {
                $q->whereDate('last_payment_date', '>=', $from);
            }
            if ($to) {
                $q->whereDate('last_payment_date', '<=', $to);
            }
            $sum = (float) $q->sum('amount_paid');
            if ($sum > 0) {
                return $sum;
            }
        }

        // Fallback: paid amounts from registration status, dated by registered_at
        return (float) $registrations->sum(function ($reg) use ($from, $to, $paidByStudentFee) {
            $at = $reg->registered_at ?: $reg->created_at;
            if ($at) {
                try {
                    $d = Carbon::parse($at)->toDateString();
                } catch (\Throwable $e) {
                    $d = null;
                }
                if ($d) {
                    if ($from && $d < $from) {
                        return 0;
                    }
                    if ($to && $d > $to) {
                        return 0;
                    }
                }
            }
            $exp = (float) ($reg->transport_fee_amount ?? 0);
            $key = $reg->studentID . ':' . ($reg->feeID ?: 0);
            $paid = (float) ($paidByStudentFee[$key] ?? 0);
            if ($paid <= 0) {
                $paid = $this->paidFromRegistrationStatus($reg, $exp);
            }

            return $paid;
        });
    }

    private function transportExpenses(int $schoolID, array $filters, bool $includePending = true): array
    {
        if (!Schema::hasTable('expenses')) {
            return [];
        }

        $hasTransportLink = Schema::hasColumn('expenses', 'is_transport');
        $linkedStatuses = $includePending ? ['Pending', 'Approved'] : ['Approved'];

        $q = Expense::query()->where('schoolID', $schoolID);

        // Linked transport expenses appear once created (Pending/Approved).
        // Soft-matched older expenses still require Approved.
        $q->where(function ($query) use ($hasTransportLink, $linkedStatuses) {
            if ($hasTransportLink) {
                $query->where(function ($linked) use ($linkedStatuses) {
                    $linked->where('is_transport', 1)
                        ->whereIn('status', $linkedStatuses);
                });
            }

            $query->orWhere(function ($legacy) {
                $legacy->where('status', 'Approved')
                    ->where(function ($match) {
                        $match->where('expense_category', 'like', '%Transport%')
                            ->orWhere('expense_category', 'like', '%Logistics%')
                            ->orWhere('description', 'like', '%transport%')
                            ->orWhere('description', 'like', '%bus%');
                    });
            });
        });

        if (!empty($filters['route_id']) && Schema::hasColumn('expenses', 'transport_route_id')) {
            $q->where('transport_route_id', (int) $filters['route_id']);
        }

        if (!empty($filters['date_from'])) {
            $q->whereDate('date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $q->whereDate('date', '<=', $filters['date_to']);
        }

        if ($hasTransportLink) {
            $q->with([
                'transportRoute:id,name,code',
                'transportVehicle:id,plate_number,name',
            ]);
        }

        return $q->orderByDesc('date')
            ->orderByDesc('expenseID')
            ->limit(500)
            ->get()
            ->map(function (Expense $e) {
                $route = $e->relationLoaded('transportRoute') ? $e->transportRoute : null;
                $vehicle = $e->relationLoaded('transportVehicle') ? $e->transportVehicle : null;
                $routeName = $route
                    ? trim($route->name . ($route->code ? ' (' . $route->code . ')' : ''))
                    : '—';
                $vehicleName = $vehicle
                    ? trim($vehicle->plate_number . ($vehicle->name ? ' — ' . $vehicle->name : ''))
                    : '—';

                return [
                    'id' => (int) $e->expenseID,
                    'date' => optional($e->date)->format('Y-m-d') ?: (string) $e->date,
                    'date_display' => $e->date ? Carbon::parse($e->date)->format('d M Y') : '—',
                    'category' => $e->expense_category,
                    'description' => $e->description,
                    'voucher' => $e->voucher_number,
                    'status' => $e->status,
                    'amount' => (float) $e->amount,
                    'is_transport' => (bool) ($e->is_transport ?? false),
                    'route_id' => $e->transport_route_id ?? null,
                    'route_name' => $routeName,
                    'vehicle_id' => $e->transport_vehicle_id ?? null,
                    'vehicle_name' => $vehicleName,
                ];
            })->all();
    }

    private function statusFromAmounts(float $expected, float $paid): string
    {
        if ($expected <= 0) {
            return $paid > 0 ? 'Paid' : 'Unpaid';
        }
        if ($paid <= 0) {
            return 'Unpaid';
        }
        if ($paid + 0.009 >= $expected) {
            return 'Paid';
        }

        return 'Partial';
    }

    private function studentName($student): string
    {
        if (!$student) {
            return '—';
        }

        return trim(implode(' ', array_filter([
            $student->first_name ?? null,
            $student->middle_name ?? null,
            $student->last_name ?? null,
        ]))) ?: '—';
    }

    private function excelRows(string $type, array $payload): array
    {
        $s = $payload['summary'];
        if ($type === 'expenses') {
            $rows = [['Date', 'Route', 'Vehicle', 'Category', 'Description', 'Status', 'Voucher', 'Amount']];
            foreach ($payload['expenses'] as $e) {
                $rows[] = [
                    $e['date_display'],
                    $e['route_name'] ?? '—',
                    $e['vehicle_name'] ?? '—',
                    $e['category'],
                    $e['description'],
                    $e['status'] ?? '—',
                    $e['voucher'],
                    $e['amount'],
                ];
            }
            $rows[] = ['', '', '', '', '', '', 'TOTAL', $payload['summary']['expenses'] ?? 0];

            return $rows;
        }
        if ($type === 'outstanding') {
            $rows = [['Student', 'Admission', 'Route', 'Expected', 'Paid', 'Balance', 'Status']];
            foreach ($payload['outstanding'] as $r) {
                $rows[] = [$r['student'], $r['admission_number'], $r['route'], $r['expected'], $r['paid'], $r['balance'], $r['payment_status']];
            }

            return $rows;
        }
        if ($type === 'students' || $type === 'collection') {
            $rows = [['Student', 'Admission', 'Route', 'Expected', 'Paid', 'Balance', 'Status']];
            foreach ($payload['students'] as $r) {
                $rows[] = [$r['student'], $r['admission_number'], $r['route'], $r['expected'], $r['paid'], $r['balance'], $r['payment_status']];
            }

            return $rows;
        }
        if ($type === 'students_by_route') {
            $rows = [['Route', 'Students', 'Expected', 'Paid', 'Outstanding', 'Collection %', 'Paid', 'Partial', 'Unpaid']];
            foreach ($payload['by_route'] as $r) {
                $rows[] = [$r['route_name'], $r['students'], $r['expected'], $r['paid'], $r['outstanding'], $r['collection_pct'], $r['paid_count'], $r['partial_count'], $r['unpaid_count']];
            }

            return $rows;
        }
        if ($type === 'workers') {
            $rows = [['Vehicle', 'Route', 'Driver', 'Phone', 'Salary', 'Status']];
            foreach ($payload['workers'] as $w) {
                $rows[] = [$w['vehicle'], $w['route'], $w['driver_name'], $w['driver_phone'], $w['salary'] ?? 'Not set', $w['status']];
            }

            return $rows;
        }
        if ($type === 'income') {
            $rows = [['Metric', 'Amount'], ['Expected', $s['expected']], ['Collected', $s['income']], ['Outstanding', $s['outstanding']], ['Collection %', $s['collection_pct']]];
            $rows[] = [];
            $rows[] = ['Route', 'Students', 'Expected', 'Paid', 'Outstanding', 'Collection %'];
            foreach ($payload['by_route'] as $r) {
                $rows[] = [$r['route_name'], $r['students'], $r['expected'], $r['paid'], $r['outstanding'], $r['collection_pct']];
            }

            return $rows;
        }
        if ($type === 'profit_loss') {
            return [
                ['Item', 'Amount'],
                ['Transport Income', $s['income']],
                ['Transport Expenses', $s['expenses']],
                ['Profit / Loss', $s['profit']],
            ];
        }

        // daily (default)
        $d = $payload['daily'] ?? null;
        if ($d) {
            return [
                ['Metric', $d['day_label'], $d['period_label']],
                ['Students boarded', $d['day']['boarded'] ?? $d['day']['orders'], $d['period']['boarded'] ?? $d['period']['orders']],
                ['Trips run', $d['day']['trips'] ?? 0, $d['period']['trips'] ?? 0],
                ['New registrations', $d['day']['new_registrations'] ?? 0, $d['period']['new_registrations'] ?? 0],
                ['Expected fees', $d['day']['expected_fees'] ?? $d['day']['gross_sales'], $d['period']['expected_fees'] ?? $d['period']['gross_sales']],
                ['Fees collected', $d['day']['fees_collected'] ?? $d['day']['collected'], $d['period']['fees_collected'] ?? $d['period']['collected']],
                ['Outstanding fees', $d['day']['outstanding'], $d['period']['outstanding']],
                ['Transport expenses', $d['day']['expenses'] ?? 0, $d['period']['expenses'] ?? 0],
                ['Profit / loss', $d['day']['profit'], $d['period']['profit']],
            ];
        }

        return [['Metric', 'Value'], ['Students', $s['students']], ['Income', $s['income']]];
    }
}
