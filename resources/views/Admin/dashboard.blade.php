@extends('layouts.admin_corp')
@section('title', 'Admin Dashboard - ShuleXpert')
@section('page_title', 'Dashboard')
@section('page_breadcrumb', 'Dashboard')
@section('content')

{{-- Fetching Additional Data for Dashboard --}}
@php
    $schoolID = Session::get('schoolID');
    $currentDate = date('Y-m-d');

    // 1. Notification Counts
    $pendingExams = DB::table('exam_papers')
        ->join('examinations', 'exam_papers.examID', '=', 'examinations.examID')
        ->where('examinations.schoolID', $schoolID)
        ->where('exam_papers.status', 'wait_approval')
        ->count();

    $pendingResults = DB::table('result_approvals')
        ->join('examinations', 'result_approvals.examID', '=', 'examinations.examID')
        ->where('examinations.schoolID', $schoolID)
        ->where('result_approvals.status', 'Pending')
        ->count();

    // 2. Financial Summary
    $allPayments = DB::table('payments')->where('schoolID', $schoolID);

    $studentsWithDebtCount = (clone $allPayments)->where('balance', '>', 0)->count();
    $clearedFeesCount = (clone $allPayments)->where('balance', '<=', 0)->count();

    $todayCollection = DB::table('payment_records')
        ->join('payments', 'payment_records.paymentID', '=', 'payments.paymentID')
        ->where('payments.schoolID', $schoolID)
        ->whereDate('payment_records.created_at', $currentDate)
        ->sum('payment_records.paid_amount') ?? 0;

    $yearTotalCollection = DB::table('payment_records')
        ->join('payments', 'payment_records.paymentID', '=', 'payments.paymentID')
        ->where('payments.schoolID', $schoolID)
        ->whereYear('payment_records.created_at', date('Y'))
        ->sum('payment_records.paid_amount') ?? 0;

    $yearTotalExpenses = DB::table('expenses')
        ->where('schoolID', $schoolID)
        ->whereYear('date', date('Y'))
        ->where('status', 'Approved')
        ->sum('amount') ?? 0;

    // 3. Gender Distribution (same active-enrollment set as Total Students)
    $maleCount = (int) ($dashboardStats['male_students'] ?? 0);
    $femaleCount = (int) ($dashboardStats['female_students'] ?? 0);

    // 4. Monthly Collection (Last 6 months)
    $monthlyCollections = DB::table('payment_records')
        ->join('payments', 'payment_records.paymentID', '=', 'payments.paymentID')
        ->where('payments.schoolID', $schoolID)
        ->where('payment_records.created_at', '>=', now()->subMonths(6))
        ->select(DB::raw('MONTHNAME(payment_records.created_at) as month'), DB::raw('SUM(payment_records.paid_amount) as total'), DB::raw('MONTH(payment_records.created_at) as month_num'))
        ->groupBy('month', 'month_num')
        ->orderBy('month_num')
        ->get();

    // 5. Recent Activities
    $recentStudents = DB::table('students')
        ->join('subclasses', 'students.subclassID', '=', 'subclasses.subclassID')
        ->join('classes', 'subclasses.classID', '=', 'classes.classID')
        ->where('classes.schoolID', $schoolID)
        ->select('students.first_name', 'students.last_name', 'students.created_at', DB::raw("'New Student Registered' as activity_type"))
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();

    $recentPayments = DB::table('payment_records')
        ->join('payments', 'payment_records.paymentID', '=', 'payments.paymentID')
        ->join('students', 'payments.studentID', '=', 'students.studentID')
        ->where('payments.schoolID', $schoolID)
        ->select(DB::raw("CONCAT('Fee Payment from ', students.first_name) as activity_title"), 'payment_records.created_at', DB::raw("'Payment Received' as activity_type"))
        ->orderBy('payment_records.created_at', 'desc')
        ->limit(3)
        ->get();

    $activities = collect($recentStudents)->merge($recentPayments)->sortByDesc('created_at')->take(10);

    $schoolName = optional(\App\Models\School::where('schoolID', $schoolID)->first())->school_name ?? 'Administrator';
    $adminInitial = strtoupper(substr(trim($schoolName), 0, 1)) ?: 'A';

    $primaryStats = [
        [
            'label' => 'Total Students',
            'value' => number_format($dashboardStats['students_count'] ?? 0),
            'note' => 'Active enrollment',
            'href' => route('manage_student'),
        ],
        [
            'label' => 'Total Teachers',
            'value' => number_format($dashboardStats['teachers_count'] ?? 0),
            'note' => 'Active staff',
            'href' => route('manageTeachers'),
        ],
        [
            'label' => 'Weekly Sessions',
            'value' => number_format($dashboardStats['sessions_per_week'] ?? 0),
            'note' => 'Mon – Fri',
            'href' => route('timeTable'),
        ],
        [
            'label' => "Today's Collection",
            'value' => 'TZS ' . number_format($todayCollection),
            'note' => \Carbon\Carbon::now()->format('d M Y'),
            'href' => route('view_payments'),
        ],
    ];

    $financeStats = [
        [
            'label' => 'Unpaid Debtors',
            'value' => number_format($studentsWithDebtCount),
            'note' => 'Outstanding balances',
            'href' => route('manage_fees'),
        ],
        [
            'label' => 'Cleared Students',
            'value' => number_format($clearedFeesCount),
            'note' => 'Zero balance',
            'href' => route('view_payments'),
        ],
        [
            'label' => date('Y') . ' Expenses',
            'value' => 'TZS ' . number_format($yearTotalExpenses),
            'note' => 'Approved only',
            'href' => route('accountant.expenses.index'),
        ],
        [
            'label' => date('Y') . ' Collection',
            'value' => 'TZS ' . number_format($yearTotalCollection),
            'note' => 'Year to date',
            'href' => route('view_payments'),
        ],
    ];

    $quickTools = [
        ['label' => 'Examinations', 'note' => 'Papers & schedules', 'icon' => 'fi-rr-edit', 'href' => route('manageExamination'), 'badge' => $pendingExams],
        ['label' => 'Classes', 'note' => 'Class structure', 'icon' => 'fi-rr-apps', 'href' => route('manageClasses'), 'badge' => 0],
        ['label' => 'Attendance', 'note' => 'Student attendance', 'icon' => 'fi-rr-calendar-check', 'href' => route('manageAttendance'), 'badge' => 0],
        ['label' => 'Lesson Tasks', 'note' => 'Task management', 'icon' => 'fi-rr-list-check', 'href' => route('taskManagement'), 'badge' => 0],
        ['label' => 'Report Student', 'note' => 'Black Book', 'icon' => 'fi-rr-triangle-warning', 'href' => route('black_book.report_student'), 'badge' => 0],
        ['label' => 'Black Book Details', 'note' => 'Discipline records', 'icon' => 'fi-rr-book', 'href' => route('manage_black_book'), 'badge' => 0],
    ];
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash p,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash span:not(.badge),
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash small,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash strong,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash div,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash h5,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash h6,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .card-title,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .stat-label,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .stat-value,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .text-muted,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash a:not(.btn) {
        color: #000 !important;
    }
    .sx-admin-dash .btn-primary,
    .sx-admin-dash a.btn-primary,
    .sx-admin-dash .text-white,
    .sx-admin-dash .badge,
    .sx-admin-dash .avatar,
    .sx-admin-dash .avatar span,
    .sx-admin-dash .avatar i,
    .sx-admin-dash .pill-count {
        color: #fff !important;
    }
    .sx-admin-dash .card {
        border-radius: 0.35rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-admin-dash a.stat-card,
    .sx-admin-dash .stat-card {
        display: block;
        text-decoration: none;
        background: #fff !important;
        border: 1px solid #e6e6e6;
        border-top: 4px solid #940000;
        border-radius: 0;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        transition: box-shadow 0.15s ease, transform 0.15s ease;
        color: inherit;
    }
    .sx-admin-dash a.stat-card:hover {
        box-shadow: 0 4px 14px rgba(148, 0, 0, 0.12);
        transform: translateY(-1px);
        color: inherit;
    }
    .sx-admin-dash a.stat-card .card-body,
    .sx-admin-dash .stat-card .card-body {
        padding: 1rem 1.15rem 1.1rem;
    }
    .sx-admin-dash .stat-label {
        display: block;
        margin: 0 0 0.45rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        line-height: 1.2;
    }
    .sx-admin-dash .stat-value {
        display: block;
        margin: 0;
        font-size: 1.45rem;
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.02em;
        word-break: break-word;
    }
    .sx-admin-dash .stat-note {
        display: block;
        margin-top: 0.35rem;
        font-size: 0.75rem;
        color: #666 !important;
    }
    .sx-admin-dash .avatar {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        overflow: hidden;
    }
    .sx-admin-dash .bg-brand { background: #940000 !important; }
    .sx-admin-dash .panel-card .card-body { padding: 1.25rem 1.35rem; }
    .sx-admin-dash .btn-outline-light {
        border-color: #d9d9d9;
        color: #111 !important;
        background: #fff;
    }
    .sx-admin-dash .quick-tool-link { text-decoration: none; color: inherit; }
    .sx-admin-dash .quick-tool-link .list-row:hover {
        background: rgba(148, 0, 0, 0.05);
        border-radius: 0.75rem;
    }
    .sx-admin-dash .list-row {
        padding: 0.7rem 0.55rem;
        transition: background 0.15s ease;
    }
    .sx-admin-dash .alert-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 0.85rem 1rem;
        border: 1px solid #eee;
        border-left: 4px solid #940000;
        background: #fff;
        text-decoration: none;
        color: inherit;
        margin-bottom: 0.65rem;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .sx-admin-dash .alert-pill:hover {
        background: #fff5f5;
        border-color: #f0dada;
        color: inherit;
    }
    .sx-admin-dash .alert-pill:last-child { margin-bottom: 0; }
    .sx-admin-dash .pill-count {
        background: #940000;
        min-width: 28px;
        text-align: center;
        padding: 2px 8px;
        font-weight: 800;
        font-size: 0.85rem;
        border-radius: 999px;
    }
    .sx-admin-dash .chart-wrap {
        position: relative;
        width: 100%;
        height: 220px;
    }
    .sx-admin-dash .chart-wrap.is-pie { height: 180px; }
    .sx-admin-dash .activity-item {
        display: flex;
        gap: 12px;
        padding: 0.85rem 0;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-admin-dash .activity-item:last-child { border-bottom: 0; }
    .sx-admin-dash .activity-point {
        width: 8px;
        height: 8px;
        margin-top: 6px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #940000;
    }
    #extraActivities { display: none; }
    .sx-admin-dash .btn-link {
        font-weight: 600;
        text-decoration: none;
        color: #940000 !important;
    }

    html[data-sx-theme="dark"] .sx-admin-dash .card,
    html[data-bs-theme="dark"] .sx-admin-dash .card,
    html[data-sx-theme="dark"] .sx-admin-dash .panel-card,
    html[data-bs-theme="dark"] .sx-admin-dash .panel-card,
    html[data-sx-theme="dark"] .sx-admin-dash .alert-pill,
    html[data-bs-theme="dark"] .sx-admin-dash .alert-pill {
        background: #24181c !important;
        border-color: rgba(255, 180, 180, 0.16) !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash a.stat-card,
    html[data-bs-theme="dark"] .sx-admin-dash a.stat-card,
    html[data-sx-theme="dark"] .sx-admin-dash .stat-card,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-card {
        background: #24181c !important;
        border-color: rgba(255, 180, 180, 0.18) !important;
        border-top-color: #940000 !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash,
    html[data-bs-theme="dark"] .sx-admin-dash,
    html[data-sx-theme="dark"] .sx-admin-dash p,
    html[data-bs-theme="dark"] .sx-admin-dash p,
    html[data-sx-theme="dark"] .sx-admin-dash span:not(.badge):not(.avatar):not(.pill-count),
    html[data-bs-theme="dark"] .sx-admin-dash span:not(.badge):not(.avatar):not(.pill-count),
    html[data-sx-theme="dark"] .sx-admin-dash small,
    html[data-bs-theme="dark"] .sx-admin-dash small,
    html[data-sx-theme="dark"] .sx-admin-dash strong,
    html[data-bs-theme="dark"] .sx-admin-dash strong,
    html[data-sx-theme="dark"] .sx-admin-dash .stat-label,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-label,
    html[data-sx-theme="dark"] .sx-admin-dash .stat-value,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-value,
    html[data-sx-theme="dark"] .sx-admin-dash .text-muted,
    html[data-bs-theme="dark"] .sx-admin-dash .text-muted {
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .stat-note,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-note {
        color: #d7c4c8 !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .btn-outline-light,
    html[data-bs-theme="dark"] .sx-admin-dash .btn-outline-light {
        background: transparent !important;
        border-color: rgba(255, 180, 180, 0.35) !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .activity-item,
    html[data-bs-theme="dark"] .sx-admin-dash .activity-item {
        border-bottom-color: rgba(255, 180, 180, 0.12) !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .quick-tool-link .list-row:hover,
    html[data-bs-theme="dark"] .sx-admin-dash .quick-tool-link .list-row:hover {
        background: rgba(255, 180, 180, 0.08);
    }
</style>

<div class="sx-admin-dash">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fi fi-rr-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3">
        {{-- Primary metrics --}}
        @foreach($primaryStats as $card)
            <div class="col-sm-6 col-xl-3">
                <a class="card stat-card h-100" href="{{ $card['href'] }}">
                    <div class="card-body">
                        <span class="stat-label">{{ $card['label'] }}</span>
                        <span class="stat-value">{{ $card['value'] }}</span>
                        <span class="stat-note">{{ $card['note'] }}</span>
                    </div>
                </a>
            </div>
        @endforeach

        {{-- Finance metrics --}}
        @foreach($financeStats as $card)
            <div class="col-sm-6 col-xl-3">
                <a class="card stat-card h-100" href="{{ $card['href'] }}">
                    <div class="card-body">
                        <span class="stat-label">{{ $card['label'] }}</span>
                        <span class="stat-value">{{ $card['value'] }}</span>
                        <span class="stat-note">{{ $card['note'] }}</span>
                    </div>
                </a>
            </div>
        @endforeach

        {{-- Welcome --}}
        <div class="col-xl-4">
            <div class="card panel-card overflow-hidden z-1 h-100 position-relative">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar rounded-circle bg-brand fw-bold flex-shrink-0" style="width:56px;height:56px;font-size:1.25rem;">
                            <span>{{ $adminInitial }}</span>
                        </div>
                        <div class="min-w-0 pe-2">
                            <div class="small text-muted mb-1">{{ \Carbon\Carbon::now()->format('l, d M Y') }}</div>
                            <h5 class="card-title mb-0">Welcome back, Administrator</h5>
                        </div>
                    </div>
                    <p class="mb-0 small text-muted pe-5">Summary of school activity, fees, and approvals for today.</p>
                    <img src="{{ asset('gxon/images/media/svg/media1.svg') }}" alt="" class="position-absolute bottom-0 end-0 z-n1" style="max-width: 42%; opacity: .88;">
                </div>
                <div class="card-footer border-0 pt-0 d-flex flex-wrap gap-2">
                    <a href="{{ route('manage_student') }}" class="btn btn-primary waves-effect waves-light btn-sm">
                        <i class="fi fi-rr-user-add me-1"></i> Register Student
                    </a>
                    <a href="{{ route('view_payments') }}" class="btn btn-outline-light btn-shadow waves-effect btn-sm">
                        <i class="fi fi-rr-credit-card me-1"></i> Payments
                    </a>
                </div>
            </div>
        </div>

        {{-- Alerts & Approvals --}}
        <div class="col-xl-4">
            <div class="card panel-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between border-0 pb-0">
                    <h6 class="card-title mb-0">Alerts & Approvals</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('manageExamination') }}" class="alert-pill">
                        <span class="fw-semibold small">Papers Pending Approval</span>
                        <span class="pill-count">{{ $pendingExams }}</span>
                    </a>
                    <a href="{{ route('manage_fees') }}" class="alert-pill">
                        <span class="fw-semibold small">Outstanding Fee Dues</span>
                        <span class="pill-count">{{ $studentsWithDebtCount }}</span>
                    </a>
                    <a href="{{ route('manageResults') }}" class="alert-pill">
                        <span class="fw-semibold small">Result Submissions</span>
                        <span class="pill-count">{{ $pendingResults }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Recent Activities --}}
        <div class="col-xl-4">
            <div class="card panel-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between border-0 pb-0">
                    <h6 class="card-title mb-0">Recent Activities</h6>
                </div>
                <div class="card-body py-2">
                    @forelse($activities as $index => $activity)
                        @if($index == 4)
                            <div id="extraActivities">
                        @endif
                        <div class="activity-item">
                            <div class="activity-point"></div>
                            <div class="min-w-0">
                                <div class="small fw-bold">
                                    {{ $activity->first_name ?? '' }} {{ $activity->last_name ?? ($activity->activity_title ?? 'Activity Recorded') }}
                                </div>
                                <div class="small text-muted mt-1">{{ \Carbon\Carbon::parse($activity->created_at)->locale('en')->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="py-4 text-center text-muted small">No recent activity detected.</div>
                    @endforelse
                    @if($activities->count() > 4)
                            </div>
                    @endif
                </div>
                @if($activities->count() > 4)
                    <div class="card-footer border-0 pt-0 text-center">
                        <a href="javascript:void(0)" id="toggleActivities" class="btn-link small">
                            View All Activities <i class="fi fi-rr-angle-small-down ms-1"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Charts --}}
        <div class="col-lg-8">
            <div class="card panel-card h-100">
                <div class="card-header border-0 pb-0">
                    <h6 class="card-title mb-0">Fee Collection Trend (6 Months)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-wrap">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card panel-card h-100">
                <div class="card-header border-0 pb-0">
                    <h6 class="card-title mb-0">Gender Distribution</h6>
                </div>
                <div class="card-body">
                    <div class="chart-wrap is-pie">
                        <canvas id="genderPieChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-center gap-4 mt-3 pt-1">
                        <span class="small text-muted"><span class="text-primary me-1">●</span> Male: {{ $maleCount }}</span>
                        <span class="small text-muted"><span class="text-danger me-1">●</span> Female: {{ $femaleCount }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Access --}}
        <div class="col-12">
            <div class="card panel-card">
                <div class="card-header d-flex align-items-center justify-content-between border-0 pb-0">
                    <h6 class="card-title mb-0">Quick Access Modules</h6>
                    <a href="{{ route('manageExamination') }}" class="btn-link">Exams</a>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        @foreach($quickTools as $tool)
                            <div class="col-md-6 col-xl-4">
                                <a href="{{ $tool['href'] }}" class="quick-tool-link d-block">
                                    <div class="list-row d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-sm rounded-circle bg-brand text-white" style="width:42px;height:42px;">
                                                <i class="fi {{ $tool['icon'] }}"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $tool['label'] }}</div>
                                                <small class="text-muted">{{ $tool['note'] }}</small>
                                            </div>
                                        </div>
                                        @if(!empty($tool['badge']) && (int) $tool['badge'] > 0)
                                            <span class="badge bg-danger rounded-pill">{{ (int) $tool['badge'] > 99 ? '99+' : (int) $tool['badge'] }}</span>
                                        @else
                                            <i class="fi fi-rr-angle-small-right text-muted"></i>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var toggleBtn = document.getElementById('toggleActivities');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                var extra = document.getElementById('extraActivities');
                if (!extra) return;
                var open = extra.style.display === 'block';
                extra.style.display = open ? 'none' : 'block';
                toggleBtn.innerHTML = open
                    ? 'View All Activities <i class="fi fi-rr-angle-small-down ms-1"></i>'
                    : 'Show Less <i class="fi fi-rr-angle-small-up ms-1"></i>';
            });
        }

        function initDashboardCharts() {
            if (typeof Chart === 'undefined') return;

            ['revenueChart', 'genderPieChart'].forEach(function (id) {
                var existing = Chart.getChart(id);
                if (existing) existing.destroy();
            });

            var ctxRev = document.getElementById('revenueChart');
            if (ctxRev) {
                new Chart(ctxRev.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($monthlyCollections->pluck('month')) !!},
                        datasets: [{
                            label: 'Collection (TZS)',
                            data: {!! json_encode($monthlyCollections->pluck('total')) !!},
                            borderColor: '#940000',
                            backgroundColor: 'rgba(148, 0, 0, 0.05)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: '#940000'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { left: 5, right: 15, top: 10, bottom: 5 } },
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f1f1' },
                                ticks: { font: { size: 9 }, padding: 2 }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 9 }, padding: 2 }
                            }
                        }
                    }
                });
            }

            var ctxGen = document.getElementById('genderPieChart');
            if (ctxGen) {
                new Chart(ctxGen.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Male', 'Female'],
                        datasets: [{
                            data: [{{ $maleCount }}, {{ $femaleCount }}],
                            backgroundColor: ['#0d6efd', '#dc3545'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        layout: { padding: 0 },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        }

        if (document.readyState === 'complete') initDashboardCharts();
        else window.addEventListener('load', initDashboardCharts);
    })();
</script>

@endsection
