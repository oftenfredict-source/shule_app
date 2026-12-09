@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Teacher & Staff Attendance - ShuleXpert')
@section('page_title', 'Teacher & Staff Attendance')
@section('page_breadcrumb', 'Attendance')
@section('content')

<style>
    :root { --primary-color: #940000; }
    /* corp layout background */
    .section-header {
        font-size: 1.5rem;
        font-weight: 600;
        color: #212529;
        margin-bottom: 0;
    }
    .section-header i { color: var(--primary-color); margin-right: 8px; }
    .bg-primary-custom { background-color: var(--primary-color) !important; }
    .text-primary-custom { color: var(--primary-color) !important; }
    .btn-primary-custom {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
    }
    .btn-primary-custom:hover {
        background-color: #b30000;
        border-color: #b30000;
        color: #fff;
    }
    .attendance-device-bar {
        background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
        border: 1px solid #f0d0d0;
        border-radius: 6px;
        padding: 16px;
    }
    .stat-card {
        border-radius: 6px;
        border: 1px solid #e9ecef;
        background: #fff;
        padding: 16px;
        text-align: center;
    }
    .stat-card h4 { color: var(--primary-color); margin-bottom: 4px; font-weight: 700; }
    .nav-tabs .nav-link.active { color: var(--primary-color); border-color: #dee2e6 #dee2e6 #fff; font-weight: 600; }
    .pulse-animation { animation: pulse 1s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
    .ts-report-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--primary-color);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .ts-person-img {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #eee;
    }
    .ts-late-cell { color: #dc3545 !important; font-weight: 600; }
    .ts-row-late { background-color: #fff5f5 !important; }
    .ts-row-weekend { background-color: #f3e8ff !important; }
    .ts-row-nonwork { background-color: #fff8e1 !important; }
    .ts-action-menu { min-width: 140px; }
    .ts-detail-stat {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 12px;
        text-align: center;
        background: #fff;
    }
    .ts-detail-stat h5 { margin: 0; font-weight: 700; }
    .ts-detail-stat.late h5 { color: #dc3545; }
    #tsReportTable thead th { background-color: var(--primary-color) !important; color: #fff !important; white-space: nowrap; }
    #tsLiveTable thead th,
    #tsRecordsTable thead th { background-color: var(--primary-color) !important; color: #fff !important; white-space: nowrap; }
    #tsReportTable_wrapper .dataTables_filter input,
    #tsLiveTable_wrapper .dataTables_filter input,
    #tsRecordsTable_wrapper .dataTables_filter input { margin-left: 8px; }
    #tsReportDetailDailyTable thead th { background-color: #f8f9fa; white-space: nowrap; }
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input { border-radius: 0; }
    .ts-toast-container {
        position: fixed;
        top: 16px;
        right: 16px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: min(360px, calc(100vw - 32px));
        pointer-events: none;
    }
    .ts-toast {
        pointer-events: auto;
        background: #fff;
        border: 1px solid #e9ecef;
        border-left: 5px solid var(--primary-color);
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        padding: 12px 14px;
        animation: tsToastIn 180ms ease-out;
    }
    @keyframes tsToastIn {
        from { transform: translateY(-6px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .ts-toast.signout { border-left-color: #198754; }
    .ts-toast.permitted { border-left-color: #6f42c1; }
    .ts-toast.ready { border-left-color: #0d6efd; }
    .ts-toast.unknown { border-left-color: #fd7e14; }
    .ts-toast-title { font-weight: 700; font-size: 14px; margin: 0; }
    .ts-toast-meta { font-size: 12px; color: #666; margin-top: 3px; }
    .ts-toast-msg { font-size: 12px; font-weight: 600; margin-top: 6px; color: #1e7e45; }
    .ts-toast.ready .ts-toast-msg { color: #0d6efd; }
    .ts-toast.permitted .ts-toast-msg { color: #6f42c1; }
    .ts-toast.unknown .ts-toast-msg { color: #b45309; }
    .ts-people-collapse .collapse-toggle {
        width: 100%;
        text-align: left;
        padding: 10px 14px;
        border: none;
        background: #fff;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .ts-people-collapse .collapse-toggle:hover { background: #f8f9fa; }
    .ts-people-collapse .collapse-toggle .chevron {
        transition: transform 0.2s ease;
        font-size: 12px;
    }
    .ts-people-collapse .collapse-toggle[aria-expanded="true"] .chevron {
        transform: rotate(180deg);
    }
    .ts-people-collapse .collapse-panel {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 8px;
        background: #fff;
    }
    .ts-people-collapse .collapse-body {
        max-height: 280px;
        overflow-y: auto;
        padding: 8px 14px 12px;
        border-top: 1px solid #e9ecef;
        background: #fafbfc;
    }
    .ts-people-collapse .collapse-body ul { margin-bottom: 0; padding-left: 1.2rem; }
    .ts-people-collapse .collapse-body li { margin-bottom: 4px; }

    /* Premium shell */
    .sx-ts-page,
    .sx-ts-page .btn,
    .sx-ts-page .form-control,
    .sx-ts-page .table,
    .sx-ts-modal,
    .sx-ts-modal .btn,
    .sx-ts-modal .form-control {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-ts-page,
    .sx-ts-page label,
    .sx-ts-page p,
    .sx-ts-page small,
    .sx-ts-page .text-muted,
    .sx-ts-page strong,
    .sx-ts-page h2,
    .sx-ts-page h5,
    .sx-ts-page h6 {
        color: #000;
    }
    .sx-ts-page .btn,
    .sx-ts-page .form-control,
    .sx-ts-page .card,
    .sx-ts-modal .btn,
    .sx-ts-modal .form-control,
    .sx-ts-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-ts-toolbar,
    .sx-ts-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-ts-toolbar { padding: 1rem 1.15rem; }
    .sx-ts-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-ts-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-ts-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-ts-stats { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .sx-ts-stat {
        min-width: 110px; text-align: center; background: #fff;
        border: 1px solid #f0e4e4; border-top: 3px solid #940000; padding: 0.55rem 0.75rem;
    }
    .sx-ts-stat h4 { color: #940000; margin: 0; font-weight: 700; font-size: 1.15rem; }
    .sx-ts-stat small { color: #000 !important; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; font-size: 0.68rem; }

    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-ts-page .btn-secondary,
    .sx-ts-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-ts-page .btn-secondary:hover,
    .sx-ts-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }

    .sx-ts-tabs {
        display: flex; flex-wrap: wrap; gap: 0.35rem; margin: 0 0 1rem; padding: 0; list-style: none;
    }
    .sx-ts-tabs .sx-ts-tab {
        border: 1px solid #ddd; background: #fff; color: #000; font-weight: 700;
        padding: 0.45rem 0.75rem; cursor: pointer; border-radius: 0;
        font-size: 0.82rem; text-decoration: none !important;
    }
    .sx-ts-tabs .sx-ts-tab:hover { border-color: #940000; color: #940000; background: #fff5f5; }
    .sx-ts-tabs .sx-ts-tab.active {
        background: #fff5f5; border-color: #940000; color: #940000;
        border-bottom: 3px solid #940000;
    }

    .attendance-device-bar {
        background: #fff !important;
        border: 1px solid #f0e4e4 !important;
        border-top: 3px solid #940000 !important;
        border-radius: 0 !important;
        padding: 1rem 1.15rem !important;
    }
    .stat-card {
        border-radius: 0 !important;
        border: 1px solid #f0e4e4 !important;
        border-top: 3px solid #940000 !important;
    }
    .ts-detail-stat { border-radius: 0 !important; border-color: #f0e4e4 !important; }
    .ts-people-collapse .collapse-panel { border-radius: 0 !important; border-color: #f0e4e4 !important; }
    .ts-toast { border-radius: 0 !important; }
    #tsReportTable thead th,
    #tsLiveTable thead th,
    #tsRecordsTable thead th {
        background-color: #fafafa !important; color: #000 !important; border-color: #eee !important;
    }
    .sx-ts-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important; font-weight: 700;
    }
    .sx-ts-page .card {
        border: 1px solid #f0e4e4 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04) !important;
    }
    .swal2-container { z-index: 30000 !important; }

    .sx-ts-modal { z-index: 1080 !important; }
    .sx-ts-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-ts-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-ts-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-ts-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-ts-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-ts-modal .modal-title i { color: #940000 !important; }
    .sx-ts-modal .btn-close { color: #000 !important; opacity: 1; }
    .sx-ts-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-ts-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
</style>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<div class="ts-toast-container" id="tsToastContainer" aria-live="polite" aria-atomic="true"></div>

<div class="sx-ts-page">
    @include('partials.fingerprint_setup_download')

    <div class="sx-ts-toolbar">
        <div class="sx-ts-toolbar-row">
            <div>
                <h2 class="section-title">Teacher and staff attendance</h2>
                <p class="section-hint">Fingerprint attendance from ZKTeco, plus GPS System Attendance for schools without biometric devices.</p>
            </div>
            <div class="sx-ts-stats">
                <div class="sx-ts-stat">
                    <h4>{{ $teacherCount ?? 0 }}</h4>
                    <small>Active teachers</small>
                </div>
                <div class="sx-ts-stat">
                    <h4>{{ $staffCount ?? 0 }}</h4>
                    <small>Active staff</small>
                </div>
            </div>
        </div>
    </div>

    <div class="sx-ts-tabs" id="tsAttendanceTabs" role="tablist">
        <button type="button" class="sx-ts-tab active" id="ts-live-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#ts-live" data-bs-target="#ts-live" role="tab">
            <i class="bi bi-broadcast"></i> Live today
        </button>
        <button type="button" class="sx-ts-tab" id="ts-records-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#ts-records" data-bs-target="#ts-records" role="tab">
            <i class="bi bi-list-ul"></i> Saved records
        </button>
        <button type="button" class="sx-ts-tab" id="ts-report-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#ts-report" data-bs-target="#ts-report" role="tab">
            <i class="bi bi-bar-chart"></i> Report
        </button>
        <button type="button" class="sx-ts-tab" id="ts-worktime-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#ts-worktime" data-bs-target="#ts-worktime" role="tab">
            <i class="bi bi-clock"></i> Working time
        </button>
        <button type="button" class="sx-ts-tab" id="ts-gps-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#ts-gps" data-bs-target="#ts-gps" role="tab">
            <i class="bi bi-geo-alt"></i> GPS campus
        </button>
    </div>

    <div class="tab-content">
        <!-- Live Today -->
        <div class="tab-pane fade show active" id="ts-live" role="tabpanel">
            <div class="attendance-device-bar mb-3">
                <div class="row align-items-end">
                    <div class="col-md-4" style="display:none;">
                        <label for="tsLiveDeviceSelect" class="mb-1 text-primary-custom fw-bold">
                            <i class="bi bi-router"></i> Fingerprint Device
                        </label>
                        <select id="tsLiveDeviceSelect" class="form-control">
                            <option value="">Loading devices...</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Show</label>
                        <select id="tsPersonTypeFilter" class="form-control">
                            <option value="all">All</option>
                            <option value="teacher">Teachers</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary-custom btn-block" id="tsSyncLiveNow" title="Refresh live table">
                            <i class="bi bi-arrow-repeat"></i> Refresh
                        </button>
                    </div>
                    <div class="col-md-4 d-flex align-items-center justify-content-end gap-2 flex-wrap">
                        <span class="badge bg-secondary" id="tsLiveStatusBadge">
                            <i class="bi bi-circle-fill"></i> Waiting Local Agent
                        </span>
                        <button type="button" class="btn btn-sm btn-secondary d-none" id="tsStopLive" title="Pause live updates">
                            <i class="bi bi-stop-circle"></i> Stop
                        </button>
                        <small class="text-muted" id="tsLiveLastUpdate"></small>
                    </div>
                </div>
            </div>
            <div id="tsLiveContent">
                <div id="tsLiveTableArea">
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Live attendance updates are received from the Local Agent (school LAN).
                        Historical sync is handled by the Local Agent, not on this page.
                    </div>
                </div>
            </div>
        </div>

        <!-- Saved Records -->
        <div class="tab-pane fade" id="ts-records" role="tabpanel">
            <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="mb-0"><i class="bi bi-fingerprint"></i> Teacher Fingerprint Attendance (Database)</h6>
                <div class="d-flex align-items-center gap-2">
                    <input type="date" class="form-control form-control-sm" id="tsRecordsDateFilter" style="width: 180px;">
                    <button type="button" class="btn btn-sm btn-primary-custom" id="tsRefreshRecords">
                        <i class="bi bi-arrow-repeat"></i> Refresh
                    </button>
                </div>
            </div>
            <div id="tsRecordsContent">
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Click <strong>Refresh</strong> to load saved teacher and staff attendance records.
                </div>
            </div>
        </div>

        <!-- Report -->
        <div class="tab-pane fade" id="ts-report" role="tabpanel">
            <div class="attendance-device-bar mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label class="mb-1 fw-bold text-primary-custom">Report Type</label>
                        <select id="tsReportFilterType" class="form-control">
                            <option value="day" selected>Day</option>
                            <option value="date_range">Date Range</option>
                            <option value="month">Month</option>
                            <option value="year">Year</option>
                        </select>
                    </div>
                    <div class="col-md-2 ts-report-filter" id="tsReportDayWrap">
                        <label class="mb-1">Date</label>
                        <input type="date" id="tsReportDate" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 ts-report-filter" id="tsReportFromWrap" style="display:none;">
                        <label class="mb-1">From Date</label>
                        <input type="date" id="tsReportFromDate" class="form-control">
                    </div>
                    <div class="col-md-2 ts-report-filter" id="tsReportToWrap" style="display:none;">
                        <label class="mb-1">To Date</label>
                        <input type="date" id="tsReportToDate" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 ts-report-filter" id="tsReportMonthWrap" style="display:none;">
                        <label class="mb-1">Month</label>
                        <select id="tsReportMonth" class="form-control">
                            @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $m == (int)date('n') ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2 ts-report-filter" id="tsReportYearWrap" style="display:none;">
                        <label class="mb-1">Year</label>
                        <input type="number" id="tsReportYear" class="form-control" value="{{ date('Y') }}" min="2000" max="2100">
                    </div>
                    <div class="col-md-2">
                        <label class="mb-1">Person Type</label>
                        <select id="tsReportPersonType" class="form-control">
                            <option value="all">All</option>
                            <option value="teacher">Teachers</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="mb-1 fw-bold text-primary-custom">Status</label>
                        <select id="tsReportStatus" class="form-control">
                            <option value="all" selected>All</option>
                            <option value="Present">Present only</option>
                            <option value="Absent">Absent only</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary-custom btn-block" id="tsGenerateReport">
                            <i class="bi bi-funnel"></i> Generate Report
                        </button>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-secondary btn-block" id="tsDownloadAllReportPdf" disabled>
                            <i class="bi bi-file-pdf"></i> Download All PDF
                        </button>
                    </div>
                </div>
            </div>
            <div id="tsReportMeta" class="mb-2"></div>
            <div id="tsReportContent">
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Choose the filters above (Day / Month / … + Person Type + <strong>Status</strong>), then click <strong>Generate Report</strong>.
                    Status options: <strong>All</strong>, <strong>Present only</strong>, or <strong>Absent only</strong> - the matching count will be shown.
                </div>
            </div>
        </div>

        <!-- Working Time -->
        <div class="tab-pane fade" id="ts-worktime" role="tabpanel">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="text-primary-custom mb-3"><i class="bi bi-clock"></i> Official Working Time</h5>
                            <p class="text-muted small">Set the official work start and end times. These are used for late/early reports and for <strong>GPS System Attendance</strong> sign-in / sign-out windows.</p>
                            <div class="alert alert-light border small mb-3">
                                <strong><i class="bi bi-info-circle"></i> Check-in window:</strong>
                                From 3 hours before start time until 2 hours after start time
                                (e.g. start 8:00 AM → window 5:00 AM-10:00 AM). Fingerprint punches in that window = <strong>Sign In</strong>;
                                after that window = <strong>Sign Out</strong>.
                                GPS mobile sign-in and sign-out are allowed at any time on working days; these hours are for late/early reports only.
                                Weekends and public holidays block GPS punches. Missing sign-outs are auto-closed at work end the next day.
                            </div>
                            <div class="form-group">
                                <label>Work Start Time</label>
                                <input type="time" id="tsWorkStartTime" class="form-control"
                                    value="{{ substr($workTime->work_start_time ?? '08:00:00', 0, 5) }}">
                            </div>
                            <div class="form-group">
                                <label>Work End Time</label>
                                <input type="time" id="tsWorkEndTime" class="form-control"
                                    value="{{ substr($workTime->work_end_time ?? '15:00:00', 0, 5) }}">
                            </div>
                            <button type="button" class="btn btn-primary-custom" id="tsSaveWorkTime">
                                <i class="bi bi-save"></i> Save Working Time
                            </button>
                            <div id="tsWorkTimeMsg" class="mt-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GPS Campus (System Attendance) -->
        <div class="tab-pane fade" id="ts-gps" role="tabpanel">
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="text-primary-custom mb-2"><i class="bi bi-geo-alt-fill"></i> Campus geofence</h5>
                            <p class="text-muted small mb-3">
                                Configure school coordinates and allowed radius. Staff using the mobile app must be inside this radius to check in or out.
                            </p>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="tsGpsEnabled"
                                    {{ !empty($gpsSettings->is_enabled) ? 'checked' : '' }}>
                                <label class="form-check-label" for="tsGpsEnabled">Enable GPS System Attendance</label>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label">Campus latitude</label>
                                    <input type="number" step="0.0000001" class="form-control" id="tsGpsLatitude"
                                        value="{{ $gpsSettings->latitude ?? '' }}" placeholder="-6.1630000">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Campus longitude</label>
                                    <input type="number" step="0.0000001" class="form-control" id="tsGpsLongitude"
                                        value="{{ $gpsSettings->longitude ?? '' }}" placeholder="35.7516000">
                                </div>
                                <div class="col-12">
                                    <div id="tsGpsLocationNameBox" class="small mt-1"
                                         style="min-height:1.4em;color:#333;">
                                        @if(!empty($gpsSettings->location_name))
                                            <i class="bi bi-geo"></i>
                                            <span id="tsGpsLocationNameText">{{ $gpsSettings->location_name }}</span>
                                        @else
                                            <span id="tsGpsLocationNameText" class="text-muted">Location name will appear here after coordinates are set.</span>
                                        @endif
                                    </div>
                                    <input type="hidden" id="tsGpsLocationName" value="{{ $gpsSettings->location_name ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Allowed radius (meters)</label>
                                    <input type="number" min="20" max="5000" class="form-control" id="tsGpsRadius"
                                        value="{{ (int) ($gpsSettings->radius_meters ?? 150) }}">
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="tsGpsRejectMock"
                                            {{ ($gpsSettings->reject_mock_location ?? true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tsGpsRejectMock">Reject mock / fake GPS</label>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h6 class="text-primary-custom mb-2"><i class="bi bi-clock"></i> Sign-in / sign-out times</h6>
                            <p class="text-muted small mb-3">
                                Same official hours used for GPS windows and reports. Also editable under the Working time tab.
                            </p>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label">Work start (sign-in reference)</label>
                                    <input type="time" class="form-control" id="tsGpsWorkStartTime"
                                        value="{{ substr($workTime->work_start_time ?? '08:00:00', 0, 5) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Work end (sign-out reference)</label>
                                    <input type="time" class="form-control" id="tsGpsWorkEndTime"
                                        value="{{ substr($workTime->work_end_time ?? '15:00:00', 0, 5) }}">
                                </div>
                                <div class="col-12">
                                    <div id="tsGpsWindowPreview" class="small border rounded p-2 bg-light" style="color:#222;">
                                        <!-- filled by JS -->
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="small text-muted">
                                        <i class="bi bi-calendar-event"></i>
                                        Weekends are blocked automatically.
                                        School / public holidays:
                                        <a href="{{ route('admin.calendar') }}" target="_blank" rel="noopener">open Calendar</a>
                                        to add or edit them.
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button type="button" class="btn btn-outline-secondary" id="tsGpsUseMyLocation">
                                    <i class="bi bi-crosshair"></i> Use my current location
                                </button>
                                <button type="button" class="btn btn-primary-custom" id="tsSaveGpsSettings">
                                    <i class="bi bi-save"></i> Save GPS settings
                                </button>
                            </div>
                            <div id="tsGpsSettingsMsg" class="mt-3"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <h5 class="text-primary-custom mb-0"><i class="bi bi-list-check"></i> GPS punch log</h5>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="date" class="form-control form-control-sm" id="tsGpsLogsDate" value="{{ date('Y-m-d') }}" style="width:160px;">
                                    <button type="button" class="btn btn-sm btn-primary-custom" id="tsRefreshGpsLogs">
                                        <i class="bi bi-arrow-repeat"></i> Refresh
                                    </button>
                                </div>
                            </div>
                            <div id="tsGpsLogsContent">
                                <div class="alert alert-info mb-0">
                                    <i class="bi bi-info-circle"></i> Open this tab and click <strong>Refresh</strong> to load today's GPS check-in / check-out attempts.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PDF Download Progress Modal -->
<div class="modal fade sx-ts-modal" id="tsDownloadProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Report</div>
                    <h5 class="modal-title" id="tsPdfProgressTitle"><i class="bi bi-file-earmark-pdf"></i> Generating attendance report</h5>
                </div>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="bi bi-file-earmark-pdf-fill" style="font-size: 2.4rem; color:#940000;"></i>
                </div>
                <div class="progress mb-2" style="height: 10px; border-radius: 0;">
                    <div id="tsPdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                        role="progressbar" style="width: 0%; background:#940000;"></div>
                </div>
                <div id="tsPdfProgressPercent" class="fw-bold" style="font-size: 14px; color:#000;">0%</div>
                <p class="mt-3 small mb-0">Please wait, this might take a moment for large reports.</p>
            </div>
        </div>
    </div>
</div>

<!-- Send SMS Modal -->
<div class="modal fade sx-ts-modal" id="tsReportSmsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Attendance SMS</div>
                    <h5 class="modal-title"><i class="bi bi-chat-dots"></i> Send attendance SMS</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2"><strong>Recipient:</strong> <span id="tsSmsRecipientName"></span></p>
                <p class="mb-3 small"><strong>Phone:</strong> <span id="tsSmsRecipientPhone"></span></p>
                <div class="form-group mb-0">
                    <label>Message</label>
                    <textarea id="tsSmsMessage" class="form-control" rows="5" placeholder="Leave blank to use default attendance summary message."></textarea>
                </div>
                <div id="tsSmsStatus" class="mt-2 small"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="tsSendSmsBtn">
                    <i class="bi bi-send"></i> Send SMS
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Report Detail Modal -->
<div class="modal fade sx-ts-modal" id="tsReportDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Report</div>
                    <h5 class="modal-title"><i class="bi bi-person-lines-fill"></i> Attendance details</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="tsReportDetailBody">
                <div class="text-center py-4"><div class="spinner-border text-primary-custom"></div></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script>
(function(){
    var $sx = window.jQuery || window.$;
    if (!$sx) return;
    if (typeof $sx.fn.modal !== 'function') {
        $sx.fn.modal = function(action){
            return this.each(function(){
                var el = this;
                if (!(window.bootstrap && bootstrap.Modal)) return;
                var opts = {};
                if (el.getAttribute('data-backdrop') === 'static' || el.getAttribute('data-bs-backdrop') === 'static') {
                    opts.backdrop = 'static';
                    opts.keyboard = false;
                }
                var inst = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el, opts);
                if (action === 'hide' || action === 'dispose') inst.hide();
                else inst.show();
            });
        };
        $sx.fn.modal._sxBs5 = true;
    }
    document.querySelectorAll('.sx-ts-modal').forEach(function(m){
        if (m.parentElement !== document.body) document.body.appendChild(m);
    });
})();
</script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
(function ($) {
    if (typeof $ !== 'function') {
        if (window.console && console.error) {
            console.error('jQuery is not available for teacher/staff attendance page.');
        }
        return;
    }
    var LIVE_DB_POLL_MS = 2000;
    var LIVE_DEVICE_SYNC_MS = 6000;
    var tsLastDeviceSyncAt = 0;
    var tsLiveInterval = null;
    var tsDeviceSyncInterval = null;
    var tsManualSyncActive = false;
    var tsPendingLiveStart = false;
    var tsLiveDbRequest = null;
    var tsLiveDeviceRequest = null;
    var tsDbPollInFlight = false;
    var tsDeviceSyncInFlight = false;
    var tsLiveStopped = false;
    var tsLiveHasData = false;
    var tsSeenEventIds = {};

    function tsLiveEventsStorageKey() {
        return 'sx_ts_central_events_' + '{{ date("Y-m-d") }}';
    }

    function loadTsSeenEventIds() {
        try {
            var raw = sessionStorage.getItem(tsLiveEventsStorageKey());
            tsSeenEventIds = raw ? JSON.parse(raw) : {};
        } catch (e) {
            tsSeenEventIds = {};
        }
    }

    function saveTsSeenEventIds() {
        try {
            sessionStorage.setItem(tsLiveEventsStorageKey(), JSON.stringify(tsSeenEventIds));
        } catch (e) { /* ignore */ }
    }

    function formatTsLiveTime(recordTime) {
        if (!recordTime) return '';
        var parts = String(recordTime).split(' ');
        return parts.length === 2 ? parts[1] : recordTime;
    }

    function tsLiveEventMessage(item) {
        if (item.action === 'Sign In') return 'Signed in successfully.';
        if (item.action === 'Sign Out') return 'Signed out successfully.';
        if (item.action === 'Permitted') return 'Approved permission, counted as Permitted.';
        if (item.action === 'Ignored') return 'Duplicate punch ignored (check-in window).';
        if (item.action === 'Ready') return 'This user already signed in and signed out.';
        if (item.action === 'Unknown' || item.matched === false) {
            return item.message || 'Enroll ID not found in school teachers/staff.';
        }
        return item.message || 'Recorded.';
    }

    function showTsToast(ev) {
        var container = document.getElementById('tsToastContainer');
        if (!container || !ev) return;

        var action = ev.action || 'Sign In';
        var type = 'signin';
        if (action === 'Sign Out') type = 'signout';
        if (action === 'Permitted') type = 'permitted';
        if (action === 'Ready') type = 'ready';
        if (action === 'Unknown' || ev.matched === false) type = 'unknown';

        var toast = document.createElement('div');
        toast.className = 'ts-toast ' + type;
        toast.innerHTML =
            '<div class="ts-toast-title">' + escapeHtml((ev.user_name || ('ID ' + ev.user_id)) + ', ' + action) + '</div>' +
            '<div class="ts-toast-meta">' + escapeHtml((ev.person_type ? ev.person_type + ' • ' : '') + formatTsLiveTime(ev.record_time)) + '</div>' +
            '<div class="ts-toast-msg">' + escapeHtml(tsLiveEventMessage(ev)) + '</div>';

        container.prepend(toast);
        while (container.children.length > 6) {
            container.removeChild(container.lastElementChild);
        }

        setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-4px)';
            toast.style.transition = 'opacity 180ms ease, transform 180ms ease';
            setTimeout(function () {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 220);
        }, 4500);
    }

    function processTsRecentEvents(events) {
        if (!events || !events.length) return;

        var added = false;
        events.slice().reverse().forEach(function (ev) {
            if (!ev || !ev.id || tsSeenEventIds[ev.id]) return;
            tsSeenEventIds[ev.id] = true;
            showTsToast(ev);
            added = true;
        });

        if (added) {
            saveTsSeenEventIds();
        }
    }

    function seedTsSeenEvents(events) {
        if (!events || !events.length) return;
        events.forEach(function (ev) {
            if (ev && ev.id) tsSeenEventIds[ev.id] = true;
        });
        saveTsSeenEventIds();
    }

    function getCsrf() {
        return $('meta[name="csrf-token"]').attr('content');
    }

    function getSelectedLiveDeviceId() {
        return $('#tsLiveDeviceSelect').val() || '';
    }

    function getPersonTypeFilter() {
        return $('#tsPersonTypeFilter').val() || 'all';
    }

    function isTsLiveTabActive() {
        return $('#ts-live').hasClass('active') ||
            $('#ts-live-tab').hasClass('active') ||
            $('a[href="#ts-live"]').hasClass('active');
    }

    function updateLiveBadge(state) {
        var $badge = $('#tsLiveStatusBadge');
        if (state === 'live') {
            $badge.removeClass('bg-secondary bg-warning').addClass('bg-success')
                .html('<i class="bi bi-circle-fill pulse-animation"></i> Live');
        } else if (state === 'syncing') {
            $badge.removeClass('bg-secondary').addClass('bg-warning')
                .html('<i class="bi bi-circle-fill pulse-animation"></i> Syncing...');
        } else if (state === 'stopped') {
            $badge.removeClass('bg-success bg-warning').addClass('bg-secondary')
                .html('<i class="bi bi-circle-fill"></i> Paused');
        } else {
            $badge.removeClass('bg-success bg-warning').addClass('bg-secondary')
                .html('<i class="bi bi-circle-fill"></i> Waiting Local Agent');
        }
    }

    function setLastUpdateLabel() {
        var now = new Date();
        var t = now.toLocaleTimeString();
        $('#tsLiveLastUpdate').text('Updated ' + t);
    }

    function restoreOrDefault($select, previous) {
        if (previous && $select.find('option[value="' + previous + '"]').length) {
            $select.val(previous);
        } else if ($select.find('option[value!=""]').length === 1) {
            $select.val($select.find('option[value!=""]').first().val());
        }
    }

    function abortTsLiveRequests() {
        if (tsLiveDbRequest && tsLiveDbRequest.readyState !== 4) {
            tsLiveDbRequest.abort();
            tsLiveDbRequest = null;
        }
        if (tsLiveDeviceRequest && tsLiveDeviceRequest.readyState !== 4) {
            tsLiveDeviceRequest.abort();
            tsLiveDeviceRequest = null;
        }
    }

    function clearTsLiveQueue() {
        // kept for compatibility with stopTsLivePolling
    }

    function pollTsDbInBackground() {
        if (!isTsLiveTabActive() || tsLiveStopped || tsDbPollInFlight) {
            return;
        }
        tsDbPollInFlight = true;
        loadTsLiveAttendance(false, false, function () {
            tsDbPollInFlight = false;
        });
    }

    function syncTsDeviceInBackground(force) {
        if (!isTsLiveTabActive() || tsLiveStopped) {
            return;
        }
        if (tsDeviceSyncInFlight) {
            if (!force) {
                return;
            }
            if (tsLiveDeviceRequest && tsLiveDeviceRequest.readyState !== 4) {
                return;
            }
        }
        tsDeviceSyncInFlight = true;
        loadTsLiveAttendance(false, true, function () {
            tsDeviceSyncInFlight = false;
        });
    }

    function loadFingerprintDevices() {
        return $.ajax({
            url: '{{ route("zkteco.devices.index") }}',
            type: 'GET',
            dataType: 'json',
            timeout: 15000
        }).done(function (res) {
            var devices = (res && res.success && res.devices) ? res.devices : [];
            var liveCurrent = $('#tsLiveDeviceSelect').val();
            var options = '<option value="">-- Select device --</option>';

            devices = devices.filter(function (d) { return d.status !== 'inactive'; });

            if (!devices.length) {
                options = '<option value="">No active devices found</option>';
            } else {
                devices.forEach(function (d) {
                    options += '<option value="' + d.id + '">' + d.label + ' (' + d.ip + ':' + d.port + ')</option>';
                });
            }

            $('#tsLiveDeviceSelect').html(options);
            restoreOrDefault($('#tsLiveDeviceSelect'), liveCurrent);

            if (isTsLiveTabActive() && !tsLiveStopped) {
                startTsLivePolling();
            }
        }).fail(function () {
            $('#tsLiveTableArea').html('<div class="alert alert-danger mb-0"><i class="bi bi-exclamation-triangle"></i> Failed to load fingerprint devices. Refresh page and try again.</div>');
        });
    }

    function formatTimeOnly(datetime) {
        if (!datetime) return '';
        var parts = datetime.split(' ');
        return parts.length === 2 ? parts[1] : datetime;
    }

    function personTypeBadge(type) {
        return type === 'staff'
            ? '<span class="badge bg-info">Staff</span>'
            : '<span class="badge bg-primary">Teacher</span>';
    }

    function renderTsLiveEmpty(date, meta) {
        destroyTsAttendanceDataTable('#tsLiveTable');
        tsLiveDataTable = null;
        meta = meta || {};
        var msg = meta.deviceFailed
            ? 'Device is unavailable. No attendance records for today in the database yet.'
            : 'No attendance for today yet. Waiting for someone to punch fingerprint.';
        $('#tsLiveTableArea').html(
            '<div class="alert ' + (meta.deviceFailed ? 'alert-warning' : 'alert-info') + ' mb-0">' +
            '<i class="bi bi-info-circle"></i> ' + msg +
            '<div class="small text-muted mt-1">Date: ' + (date || '{{ date("Y-m-d") }}') + '</div></div>'
        );
    }

    function tsDataTableLanguage() {
        return {
            search: 'Search:',
            lengthMenu: 'Show _MENU_',
            info: 'Showing _START_ to _END_ of _TOTAL_',
            infoEmpty: 'No records',
            infoFiltered: '(filtered from _MAX_)',
            zeroRecords: 'No matching records found',
            emptyTable: 'No data available in table',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
        };
    }

    function destroyTsAttendanceDataTable(selector) {
        if (!$.fn.DataTable) return;
        if ($.fn.DataTable.isDataTable(selector)) {
            try { $(selector).DataTable().destroy(); } catch (e) {}
        }
    }

    function tsDataTableDrawRowNumbers(api) {
        api.column(0, { page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1 + api.page.info().start;
        });
    }

    function initTsAttendanceDataTable(selector) {
        if (!$(selector).length || !$.fn.DataTable) return null;
        return $(selector).DataTable({
            order: [[2, 'asc']],
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
            autoWidth: false,
            responsive: true,
            language: tsDataTableLanguage(),
            columnDefs: [
                { orderable: false, targets: [0] },
                { className: 'align-middle', targets: '_all' }
            ],
            drawCallback: function () {
                tsDataTableDrawRowNumbers(this.api());
            }
        });
    }

    function buildTsAttendanceRowHtml(rec, index) {
        var checkIn = formatTimeOnly(rec.check_in_time || '');
        var checkOut = formatTimeOnly(rec.check_out_time || '');
        var hasCheckOut = !!(rec.check_out_time || checkOut);
        var isPermitted = rec.status === 'Permitted' || rec.attendance_status === 'Permitted';
        var status = isPermitted
            ? '<span class="badge bg-purple" style="background-color:#6f42c1;">Permitted</span>'
            : ((hasCheckOut || rec.status === 'Complete' || rec.status === 1 || rec.status === '1')
            ? '<span class="badge bg-success">Complete</span>'
            : '<span class="badge bg-info">Check In Only</span>');
        var newBadge = rec.is_new ? '<span class="badge bg-success">New</span>' : '-';
        var persistedNote = rec.persisted === false ? ' <small class="text-muted">(live)</small>' : '';

        return '<tr' + (rec.is_new ? ' class="table-success"' : '') + '>' +
            '<td>' + (index + 1) + '</td>' +
            '<td>' + personTypeBadge(rec.person_type) + '</td>' +
            '<td>' + escapeHtml(rec.user_name || 'N/A') + persistedNote + '</td>' +
            '<td>' + escapeHtml(rec.role_label || '-') + '</td>' +
            '<td>' + escapeHtml(rec.employee_number || '-') + '</td>' +
            '<td>' + escapeHtml(rec.fingerprint_id || rec.enroll_id || '-') + '</td>' +
            '<td>' + (checkIn || '-') + '</td>' +
            '<td>' + (checkOut || '-') + '</td>' +
            '<td>' + status + '</td>' +
            '<td>' + escapeHtml(rec.device_ip || '-') + '</td>' +
            '<td>' + newBadge + '</td></tr>';
    }

    var tsLiveDataTable = null;
    var tsRecordsDataTable = null;

    function renderTsAttendanceTable(records, date, meta, container) {
        meta = meta || {};
        container = container || '#tsLiveTableArea';
        var isLive = container === '#tsLiveTableArea';
        var tableId = isLive ? 'tsLiveTable' : 'tsRecordsTable';
        var selector = '#' + tableId;

        if (!records || !records.length) {
            if (isLive) {
                renderTsLiveEmpty(date, meta);
            } else {
                destroyTsAttendanceDataTable(selector);
                tsRecordsDataTable = null;
                $(container).html('<div class="alert alert-info mb-0">No teacher attendance records found.</div>');
            }
            return;
        }

        var savedSearch = '';
        var savedPageLen = 25;
        var savedPage = 0;
        if (isLive && tsLiveDataTable && $.fn.DataTable.isDataTable(selector)) {
            savedSearch = tsLiveDataTable.search();
            savedPageLen = tsLiveDataTable.page.len();
            savedPage = tsLiveDataTable.page();
        } else if (!isLive && tsRecordsDataTable && $.fn.DataTable.isDataTable(selector)) {
            savedSearch = tsRecordsDataTable.search();
            savedPageLen = tsRecordsDataTable.page.len();
            savedPage = tsRecordsDataTable.page();
        }

        destroyTsAttendanceDataTable(selector);

        var bodyHtml = '';
        records.forEach(function (rec, index) {
            bodyHtml += buildTsAttendanceRowHtml(rec, index);
        });

        var html = '<div class="table-responsive"><table id="' + tableId + '" class="table table-striped table-hover table-sm mb-0 w-100">' +
            '<thead><tr>' +
            '<th>#</th><th>Type</th><th>Name</th><th>Role</th><th>Emp. No</th><th>Fingerprint ID</th>' +
            '<th>Check In</th><th>Check Out</th><th>Status</th><th>Device IP</th><th>New</th>' +
            '</tr></thead><tbody>' + bodyHtml + '</tbody></table></div>';
        html += '<div class="mt-2 small text-muted" id="' + tableId + 'Meta">Date: ' + date + ' &bullet; Records: ' + records.length;
        if (meta.source && !isLive) html += ' &bullet; ' + meta.source;
        html += '</div>';

        $(container).html(html);

        var dt = initTsAttendanceDataTable(selector);
        if (isLive) {
            tsLiveDataTable = dt;
            tsLiveHasData = true;
            setLastUpdateLabel();
        } else {
            tsRecordsDataTable = dt;
        }

        if (dt && savedSearch) {
            dt.search(savedSearch).draw(false);
        }
        if (dt) {
            dt.page.len(savedPageLen).page(savedPage).draw(false);
        }
    }

    function loadTsLiveAttendance(showLoader, syncFromDevice, onComplete) {
        if (typeof showLoader === 'undefined') showLoader = false;
        if (typeof syncFromDevice === 'undefined') syncFromDevice = false;

        var deviceId = getSelectedLiveDeviceId();
        var $container = $('#tsLiveTableArea');
        var dbOnly = !syncFromDevice;
        var isBackground = !showLoader;
        var hasTable = $container.find('table').length > 0;

        if (showLoader && !hasTable) {
            $container.html('<div class="text-center py-4"><div class="spinner-border text-primary-custom"></div>' +
                '<p class="mt-2 mb-0">Loading live attendance...</p></div>');
        }

        if (dbOnly) {
            if (tsLiveDbRequest && tsLiveDbRequest.readyState !== 4) {
                if (onComplete) onComplete(false);
                return;
            }
        } else if (tsLiveDeviceRequest && tsLiveDeviceRequest.readyState !== 4) {
            if (onComplete) onComplete(false);
            return;
        }

        var ajaxOptions = {
            url: '{{ route("zkteco.attendance.teacher-staff-live-today-from-db") }}',
            type: 'GET',
            data: {
                person_type: getPersonTypeFilter()
            },
            dataType: 'json',
            timeout: 15000
        };

        var xhr = $.ajax(ajaxOptions);

        if (dbOnly) {
            tsLiveDbRequest = xhr;
        } else {
            tsLiveDeviceRequest = xhr;
        }

        xhr.done(function (response) {
            tsManualSyncActive = false;
            if (syncFromDevice) {
                tsLastDeviceSyncAt = Date.now();
            }
            if (!response || !response.success) {
                if (!isBackground && !hasTable) {
                    $container.html('<div class="alert alert-danger mb-0">' + ((response && response.message) || 'Failed to load live attendance.') + '</div>');
                }
                if (onComplete) onComplete(false);
                return;
            }

            var records = response.data || [];
            processTsRecentEvents(response.recent_events || []);

            if (records.length || !isBackground || !hasTable || showLoader) {
                renderTsAttendanceTable(records, response.date, {
                    deviceFailed: response.device_failed
                });
                if (records.length) {
                    tsLiveHasData = true;
                }
            }

            if (!tsLiveStopped) updateLiveBadge('live');
            if (onComplete) onComplete(true, response);
        }).fail(function (xhr, status) {
            tsManualSyncActive = false;
            if (status === 'abort') {
                if (onComplete) onComplete(false);
                return;
            }
            if (!isBackground && !hasTable) {
                var msg = 'Error loading live attendance.';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                $container.html('<div class="alert alert-danger mb-0">' + msg + '</div>');
            }
            if (onComplete) onComplete(false);
        }).always(function () {
            if (dbOnly) tsLiveDbRequest = null;
            else tsLiveDeviceRequest = null;
        });
    }

    function stopTsLivePolling(paused) {
        if (tsLiveInterval) clearInterval(tsLiveInterval);
        if (tsDeviceSyncInterval) clearInterval(tsDeviceSyncInterval);
        tsLiveInterval = null;
        tsDeviceSyncInterval = null;
        abortTsLiveRequests();
        tsDbPollInFlight = false;
        tsDeviceSyncInFlight = false;
        tsManualSyncActive = false;
        tsLiveStopped = !!paused;
        if (paused) updateLiveBadge('stopped');
    }

    function startTsLivePolling() {
        if (!isTsLiveTabActive()) {
            tsPendingLiveStart = true;
            return;
        }

        tsPendingLiveStart = false;
        tsLiveStopped = false;
        tsLiveHasData = false;

        if (tsLiveInterval) clearInterval(tsLiveInterval);
        if (tsDeviceSyncInterval) clearInterval(tsDeviceSyncInterval);
        abortTsLiveRequests();
        tsDbPollInFlight = false;
        tsDeviceSyncInFlight = false;

        loadTsSeenEventIds();
        updateLiveBadge('live');

        loadTsLiveAttendance(true, false, function (ok, response) {
            if (ok && response && response.recent_events) {
                seedTsSeenEvents(response.recent_events);
            }
        });

        tsLiveInterval = setInterval(function () {
            if (!isTsLiveTabActive() || tsLiveStopped) {
                return;
            }
            pollTsDbInBackground();
        }, LIVE_DB_POLL_MS);
    }

    function loadTsSavedRecords() {
        var dateFilter = $('#tsRecordsDateFilter').val();
        var container = '#tsRecordsContent';

        destroyTsAttendanceDataTable('#tsRecordsTable');
        tsRecordsDataTable = null;
        $(container).html('<div class="text-center py-4"><div class="spinner-border text-primary-custom"></div><p class="mt-2 mb-0">Loading records...</p></div>');

        $.ajax({
            url: '{{ route("attendance.teacher_staff_fingerprint") }}',
            type: 'GET',
            data: { page: 1, per_page: 'all', date: dateFilter },
            dataType: 'json',
            success: function (data) {
                if (!data.success) {
                    $(container).html('<div class="alert alert-danger mb-0">' + (data.message || 'Failed to load records.') + '</div>');
                    return;
                }
                var records = data.data || [];
                if (!records.length) {
                    $(container).html('<div class="alert alert-info mb-0">No teacher or staff attendance records found.</div>');
                    return;
                }

                var mapped = records.map(function (r) {
                    var t = r.teacher_info || {};
                    var s = r.staff_info || {};
                    var isStaff = r.person_type === 'staff';
                    var info = isStaff ? s : t;
                    return {
                        person_type: r.person_type || (isStaff ? 'staff' : 'teacher'),
                        user_name: r.user && r.user.name ? r.user.name : (info.full_name || 'N/A'),
                        role_label: info.position || (isStaff ? 'Staff' : 'Teacher'),
                        employee_number: info.employee_number,
                        fingerprint_id: info.fingerprint_id || (r.user && r.user.enroll_id),
                        check_in_time: r.check_in_time,
                        check_out_time: r.check_out_time,
                        status: r.status,
                        device_ip: r.device_ip,
                        is_new: false,
                        persisted: true
                    };
                });

                renderTsAttendanceTable(mapped, dateFilter || '{{ date("Y-m-d") }}', { source: 'Database' }, '#tsRecordsContent');
            },
            error: function () {
                $(container).html('<div class="alert alert-danger mb-0">Error loading saved records.</div>');
            }
        });
    }

    window.tsLoadRecordsPage = loadTsSavedRecords;

    var tsLastReportParams = null;
    var tsLastReportMeta = null;
    var tsReportDataTable = null;
    var tsReportDetailDataTable = null;
    var tsSmsTarget = null;

    function destroyTsReportDataTable() {
        if (tsReportDataTable) {
            try { tsReportDataTable.destroy(); } catch (e) {}
            tsReportDataTable = null;
        } else if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tsReportTable')) {
            $('#tsReportTable').DataTable().destroy();
        }
    }

    function destroyTsReportDetailDataTable() {
        if (tsReportDetailDataTable) {
            try { tsReportDetailDataTable.destroy(); } catch (e) {}
            tsReportDetailDataTable = null;
        } else if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tsReportDetailDailyTable')) {
            $('#tsReportDetailDailyTable').DataTable().destroy();
        }
    }

    function initTsReportDataTable(showCompleteCol, isDayReport) {
        destroyTsReportDataTable();
        if (!$('#tsReportTable').length) return;

        if (isDayReport) {
            tsReportDataTable = $('#tsReportTable').DataTable({
                order: [[2, 'asc']],
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                autoWidth: false,
                responsive: true,
                language: tsDataTableLanguage(),
                columnDefs: [
                    { orderable: false, targets: [0, 1, 10] },
                    { className: 'text-center align-middle', targets: [0, 3, 4, 5, 6, 7, 8, 9, 10] }
                ],
                drawCallback: function () {
                    tsDataTableDrawRowNumbers(this.api());
                }
            });
            return;
        }

        var actionCol = showCompleteCol ? 10 : 9;
        var centerCols = showCompleteCol ? [0, 3, 4, 5, 6, 7, 8, 9, 10] : [0, 3, 4, 5, 6, 7, 8, 9];

        tsReportDataTable = $('#tsReportTable').DataTable({
            order: [[2, 'asc']],
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
            autoWidth: false,
            responsive: true,
            language: tsDataTableLanguage(),
            columnDefs: [
                { orderable: false, targets: [0, 1, actionCol] },
                { className: 'text-center align-middle', targets: centerCols },
                { className: 'align-middle', targets: '_all' }
            ],
            drawCallback: function () {
                tsDataTableDrawRowNumbers(this.api());
            }
        });
    }

    function initTsReportDetailDataTable() {
        destroyTsReportDetailDataTable();
        if (!$('#tsReportDetailDailyTable').length) return;

        tsReportDetailDataTable = $('#tsReportDetailDailyTable').DataTable({
            order: [[0, 'asc']],
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
            autoWidth: false,
            responsive: true,
            language: tsDataTableLanguage(),
            columnDefs: [
                { orderData: [0], targets: 0 },
                { className: 'text-center', targets: [1, 2, 3] }
            ]
        });
    }

    function updateTsReportFilterVisibility() {
        var type = $('#tsReportFilterType').val();
        $('.ts-report-filter').hide();
        if (type === 'day') {
            $('#tsReportDayWrap').show();
        } else if (type === 'date_range') {
            $('#tsReportFromWrap, #tsReportToWrap').show();
        } else if (type === 'month') {
            $('#tsReportMonthWrap, #tsReportYearWrap').show();
        } else if (type === 'year') {
            $('#tsReportYearWrap').show();
        }
    }

    function getTsReportParams() {
        var type = $('#tsReportFilterType').val();
        var params = {
            filter_type: type,
            person_type: $('#tsReportPersonType').val(),
            attendance_status: $('#tsReportStatus').val() || 'all'
        };
        if (type === 'day') {
            params.date = $('#tsReportDate').val();
        } else if (type === 'date_range') {
            params.from_date = $('#tsReportFromDate').val();
            params.to_date = $('#tsReportToDate').val();
        } else if (type === 'month') {
            params.month = $('#tsReportMonth').val();
            params.year = $('#tsReportYear').val();
        } else if (type === 'year') {
            params.year = $('#tsReportYear').val();
        }
        return params;
    }

    function filterTsReportRowsByStatus(rows, statusFilter, isDayReport) {
        if (!statusFilter || statusFilter === 'all') return rows || [];
        return (rows || []).filter(function (row) {
            if (isDayReport) {
                var st = row.day_status || 'Absent';
                if (statusFilter === 'Present') {
                    return ['Present', 'Late', 'Early'].indexOf(st) >= 0;
                }
                if (statusFilter === 'Absent') {
                    return st === 'Absent';
                }
                return true;
            }
            if (statusFilter === 'Present') {
                return Number(row.present_days || 0) > 0;
            }
            if (statusFilter === 'Absent') {
                return Number(row.absent_days || 0) > 0;
            }
            return true;
        });
    }

    function buildTsPeopleCollapsePanel(panelId, title, people, titleClass) {
        if (!people || !people.length) return '';
        var html = '<div class="collapse-panel">';
        html += '<button type="button" class="collapse-toggle ' + (titleClass || '') + '" data-toggle="collapse" data-bs-toggle="collapse" data-target="#' + panelId + '" data-bs-target="#' + panelId + '" aria-expanded="false" aria-controls="' + panelId + '">';
        html += '<span><i class="bi bi-chevron-down chevron mr-1"></i> ' + title + ' (' + people.length + ')</span>';
        html += '</button>';
        html += '<div id="' + panelId + '" class="collapse"><div class="collapse-body"><ul>';
        people.forEach(function (p) {
            var typeLbl = p.person_type === 'staff' ? 'Staff' : 'Teacher';
            var timeLbl = p.check_in_time ? formatAmPm(p.check_in_time) : '';
            html += '<li>' + escapeHtml(p.name) + ' <span class="text-muted">(' + typeLbl + (timeLbl ? ', ' + timeLbl : '') + ')</span></li>';
        });
        html += '</ul></div></div></div>';
        return html;
    }

    function loadTsAttendanceReport() {
        var params = getTsReportParams();
        var $content = $('#tsReportContent');
        var $meta = $('#tsReportMeta');

        destroyTsReportDataTable();
        $content.html('<div class="text-center py-4"><div class="spinner-border text-primary-custom"></div><p class="mt-2 mb-0">Generating report...</p></div>');
        $meta.empty();
        $('#tsDownloadAllReportPdf').prop('disabled', true);

        $.ajax({
            url: '{{ route("attendance.teacher_staff_report") }}',
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function (res) {
                if (!res.success) {
                    $content.html('<div class="alert alert-danger mb-0">' + (res.message || 'Failed to generate report.') + '</div>');
                    return;
                }

                tsLastReportParams = params;
                tsLastReportMeta = res;

                var metaHtml = '<div class="ts-report-title text-center mb-2">' + (res.title || 'ATTENDANCE REPORT') + '</div>';
                metaHtml += '<div class="card border-0 shadow-sm mb-3"><div class="card-body py-2 px-3">';
                metaHtml += '<div class="row text-center small g-2">';

                if (res.filter_type === 'day' && res.day_summary) {
                    var ds = res.day_summary;
                    metaHtml += '<div class="col-md-3"><strong>Date</strong><br><span class="text-primary-custom fw-bold">' + escapeHtml(ds.date_label || ds.date || '') + '</span></div>';
                    metaHtml += '<div class="col-md-3"><strong>Present</strong><br><span class="text-success fs-4 fw-bold">' + (ds.present_count || 0) + '</span> / ' + (ds.total_people || 0) + '</div>';
                    metaHtml += '<div class="col-md-3"><strong>Late</strong><br><span class="text-danger fs-4 fw-bold">' + (ds.late_count || 0) + '</span></div>';
                    metaHtml += '<div class="col-md-3"><strong>Early</strong><br><span class="text-info fs-4 fw-bold">' + (ds.early_count || 0) + '</span></div>';
                    metaHtml += '</div><div class="row text-center small g-2 mt-2 pt-2 border-top">';
                    metaHtml += '<div class="col"><strong>Absent</strong><br><span class="text-danger fs-5">' + (ds.absent_count || 0) + '</span></div>';
                    metaHtml += '<div class="col"><strong>Permitted</strong><br><span style="color:#6f42c1;" class="fs-5">' + (ds.permitted_count || 0) + '</span></div>';
                    metaHtml += '<div class="col"><strong>On Time</strong><br><span class="text-success fs-5">' + (ds.on_time_count || 0) + '</span></div>';
                    metaHtml += '<div class="col"><strong>Working Day</strong><br>' + (ds.is_working_day ? '<span class="text-success">Yes</span>' : '<span class="text-muted">No</span>') + '</div>';
                    metaHtml += '</div>';
                    if ((ds.teachers_present || 0) > 0 || (ds.staff_present || 0) > 0) {
                        metaHtml += '<div class="row text-center small g-2 mt-2 pt-2 border-top">';
                        metaHtml += '<div class="col"><strong>Teachers Present</strong><br>' + (ds.teachers_present || 0) + '</div>';
                        metaHtml += '<div class="col"><strong>Staff Present</strong><br>' + (ds.staff_present || 0) + '</div>';
                        metaHtml += '</div>';
                    }
                    if ((ds.late_people && ds.late_people.length) || (ds.early_people && ds.early_people.length)) {
                        metaHtml += '<div class="ts-people-collapse mt-2 pt-2 border-top text-start small">';
                        metaHtml += buildTsPeopleCollapsePanel('tsLatePeopleList', '<i class="bi bi-clock-history"></i> Late Arrivals', ds.late_people || [], 'text-danger');
                        metaHtml += buildTsPeopleCollapsePanel('tsEarlyPeopleList', '<i class="bi bi-sunrise"></i> Early Arrivals', ds.early_people || [], 'text-info');
                        metaHtml += '</div>';
                    }
                    metaHtml += '<p class="small text-muted mb-0 mt-2 text-center"><i class="bi bi-info-circle"></i> ' +
                        '<strong>Present</strong> = fingerprint punch recorded (check-in is enough). ' +
                        '<strong>Late</strong> = checked in after official start time. ' +
                        '<strong>Early</strong> = checked in before official start time.</p>';
                } else {
                    metaHtml += '<div class="col-md-3"><strong>Working Days (Month)</strong><br><span class="text-primary-custom fs-5">' + res.total_working_days + '</span></div>';
                    if (res.period_incomplete && res.complete_working_days !== undefined) {
                        metaHtml += '<div class="col-md-3"><strong>Complete W/days</strong><br><span class="fs-5 text-warning">' + res.complete_working_days + '</span><br><small class="text-muted">Past working days only</small></div>';
                    }
                    metaHtml += '<div class="col-md-3"><strong>Official Time</strong><br>' + formatAmPm(res.work_start_time) + ' - ' + formatAmPm(res.work_end_time) + '</div>';
                    metaHtml += '<div class="col-md-3"><strong>Period</strong><br>' + (res.period_incomplete ? '<span class="text-warning">In progress</span>' : 'Complete') + '</div>';
                    metaHtml += '</div>';
                    if (res.period_incomplete) {
                        metaHtml += '<p class="small text-muted mb-0 mt-2 text-center"><i class="bi bi-info-circle"></i> ' +
                            '<strong>Present</strong> = days with a fingerprint punch. ' +
                            '<strong>Permitted</strong> = working days with an approved leave/permission. ' +
                            '<strong>Absent</strong> = past working days with no punch and no permission.</p>';
                    }
                }
                metaHtml += '</div></div>';

                var statusFilter = params.attendance_status || 'all';
                var isDayReport = res.filter_type === 'day';
                var allRows = res.data || [];
                var rows = filterTsReportRowsByStatus(allRows, statusFilter, isDayReport);

                if (statusFilter !== 'all') {
                    var statusLabel = statusFilter === 'Absent' ? 'Absent only' : 'Present only';
                    metaHtml += '<div class="alert alert-light border py-2 px-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">';
                    metaHtml += '<div><strong><i class="bi bi-funnel"></i> Status filter:</strong> ' + statusLabel + '</div>';
                    metaHtml += '<div><strong>Matched:</strong> <span class="badge bg-primary-custom" style="background:#940000;font-size:1rem;">' + rows.length + '</span>';
                    metaHtml += ' <span class="text-muted small">/ ' + allRows.length + ' total</span></div>';
                    metaHtml += '</div>';
                }

                $meta.html(metaHtml);

                if (!rows.length) {
                    $content.html('<div class="alert alert-info mb-0">No teachers or staff found for this filter' +
                        (statusFilter !== 'all' ? ' (Status: ' + statusFilter + ')' : '') + '.</div>');
                    return;
                }

                var showCompleteCol = !!res.period_incomplete && !isDayReport;
                var html = '<div class="table-responsive"><table id="tsReportTable" class="table table-striped table-hover table-sm mb-0 w-100">' +
                    '<thead><tr>' +
                    '<th>#</th><th>Photo</th><th>Name</th>';
                if (isDayReport) {
                    html += '<th>Status</th><th>Check In</th><th>Check Out</th><th>Late</th><th>Early</th>';
                } else {
                    html += '<th>Present</th><th>Permitted</th><th>Absent</th><th>Working Days</th>';
                }
                if (showCompleteCol) {
                    html += '<th>Complete W/days</th>';
                }
                html += '<th>Late</th><th>Early</th><th>Action</th></tr></thead><tbody>';

                rows.forEach(function (row, i) {
                    var lateClass = row.late_days > 0 ? ' ts-late-cell' : '';
                    var typeBadge = row.person_type === 'staff'
                        ? '<span class="badge bg-info ms-1">Staff</span>'
                        : '<span class="badge bg-primary ms-1">Teacher</span>';
                    var statusBadge = '';
                    if (isDayReport) {
                        var st = row.day_status || 'Absent';
                        var stLabel = {
                            'Present': 'Present',
                            'Late': 'Late',
                            'Early': 'Early',
                            'Absent': 'Absent',
                            'Permitted': 'Permitted',
                            'Off Day': 'Off Day'
                        }[st] || st;
                        var badgeClass = 'bg-secondary';
                        if (st === 'Present') badgeClass = 'bg-success';
                        else if (st === 'Late') badgeClass = 'bg-danger';
                        else if (st === 'Early') badgeClass = 'bg-info';
                        else if (st === 'Absent') badgeClass = 'bg-danger';
                        else if (st === 'Permitted') badgeClass = 'bg-purple';
                        else if (st === 'Off Day') badgeClass = 'bg-secondary';
                        var badgeStyle = st === 'Permitted' ? ' style="background-color:#6f42c1;"' : '';
                        statusBadge = '<span class="badge ' + badgeClass + '"' + badgeStyle + '>' + escapeHtml(stLabel) + '</span>';
                    }
                    html += '<tr' + (isDayReport && row.day_status === 'Late' ? ' class="ts-row-late"' : (isDayReport && ['Present', 'Early'].indexOf(row.day_status) >= 0 ? ' class="table-success"' : '')) + '>' +
                        '<td>' + (i + 1) + '</td>' +
                        '<td><img src="' + row.image_url + '" class="ts-person-img" alt=""></td>' +
                        '<td>' + escapeHtml(row.name) + typeBadge + '</td>';
                    if (isDayReport) {
                        var isLate = row.day_status === 'Late';
                        var isEarly = row.day_status === 'Early';
                        html += '<td>' + statusBadge + '</td>' +
                            '<td>' + (row.check_in_time ? formatAmPm(row.check_in_time) : '-') + '</td>' +
                            '<td>' + (row.check_out_time ? formatAmPm(row.check_out_time) : '-') + '</td>' +
                            '<td class="text-center">' + (isLate ? '<span class="badge bg-danger">Yes</span>' : '<span class="text-muted">-</span>') + '</td>' +
                            '<td class="text-center">' + (isEarly ? '<span class="badge bg-info">Yes</span>' : '<span class="text-muted">-</span>') + '</td>';
                    } else {
                        html += '<td><span class="badge bg-success">' + row.present_days + '</span></td>' +
                            '<td><span class="badge" style="background-color:#6f42c1;">' + (row.permitted_days || 0) + '</span></td>' +
                            '<td><span class="badge bg-danger">' + row.absent_days + '</span></td>' +
                            '<td>' + row.total_working_days + '</td>';
                    }
                    if (showCompleteCol) {
                        html += '<td><span class="badge bg-warning text-dark">' + (row.complete_working_days || row.elapsed_working_days || 0) + '</span></td>';
                    }
                    html += '<td class="' + lateClass + '">' + row.late_days + '</td>' +
                        '<td>' + row.early_days + '</td>' +
                        '<td class="text-nowrap">' +
                        '<div class="dropdown">' +
                        '<button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>' +
                        '<div class="dropdown-menu dropdown-menu-right">' +
                        '<a class="dropdown-item ts-action-view-more" href="#" data-person-type="' + row.person_type + '" data-person-id="' + row.person_id + '">' +
                        '<i class="bi bi-eye"></i> View More</a>' +
                        '<a class="dropdown-item ts-action-sms" href="#" data-person-type="' + row.person_type + '" data-person-id="' + row.person_id + '" ' +
                        'data-name="' + escapeHtml(row.name) + '" data-phone="' + escapeHtml(row.phone_number || '') + '" ' +
                        'data-present="' + row.present_days + '" data-absent="' + row.absent_days + '" data-late="' + row.late_days + '" data-early="' + row.early_days + '">' +
                        '<i class="bi bi-chat-dots"></i> Send SMS</a>' +
                        '<a class="dropdown-item ts-action-pdf" href="#" data-person-type="' + row.person_type + '" data-person-id="' + row.person_id + '" data-name="' + escapeHtml(row.name) + '">' +
                        '<i class="bi bi-file-pdf text-danger"></i> Download PDF</a>' +
                        '</div></div></td></tr>';
                });

                html += '</tbody></table></div>';
                $content.html(html);
                initTsReportDataTable(showCompleteCol, isDayReport);
                $('#tsDownloadAllReportPdf').prop('disabled', false);
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error generating report.';
                $content.html('<div class="alert alert-danger mb-0">' + msg + '</div>');
            }
        });
    }

    function openTsReportDetail(personType, personId) {
        if (!tsLastReportParams) return;
        destroyTsReportDetailDataTable();
        var params = $.extend({}, tsLastReportParams, {
            person_type: personType,
            person_id: personId
        });

        $('#tsReportDetailBody').html('<div class="text-center py-4"><div class="spinner-border text-primary-custom"></div></div>');
        $('#tsReportDetailModal').modal('show');

        $.ajax({
            url: '{{ route("attendance.teacher_staff_report_detail") }}',
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function (res) {
                if (!res.success) {
                    $('#tsReportDetailBody').html('<div class="alert alert-danger mb-0">' + (res.message || 'Failed to load details.') + '</div>');
                    return;
                }

                var p = res.person || {};
                var s = res.statistics || {};
                var html = '<div class="d-flex align-items-center mb-3 gap-3">' +
                    '<img src="' + (p.image_url || '') + '" class="ts-person-img" style="width:64px;height:64px;" alt="">' +
                    '<div><h5 class="mb-0">' + (p.name || '') + '</h5>' +
                    '<small class="text-muted">' + (p.role_label || '') + ' &bullet; ' + (p.employee_number || '-') + '</small></div></div>';

                html += '<div class="row g-2 mb-3">';
                html += statBox('Present', s.present_days, '');
                html += statBox('Permitted', s.permitted_days, '');
                html += statBox('Absent', s.absent_days, '');
                html += statBox('Working Days', s.total_working_days, '');
                if (res.period_incomplete) {
                    html += statBox('Complete W/days', s.complete_working_days || s.elapsed_working_days, '');
                }
                html += statBox('Late Days', s.late_days, 'late');
                html += statBox('Early Days', s.early_days, '');
                html += '</div>';

                if (res.period_incomplete) {
                    html += '<p class="small text-muted"><i class="bi bi-info-circle"></i> Absent = past working days with no fingerprint record in the database.</p>';
                }

                html += '<p class="small text-muted">Official time: <strong>' + formatAmPm(res.work_start_time) + ' - ' + formatAmPm(res.work_end_time) + '</strong></p>';
                html += '<p class="small text-muted mb-2"><span class="badge" style="background:#fff3cd;color:#856404;border:1px solid #ffc107;">Sio siku ya kazi</span> &nbsp; <span class="badge" style="background:#f3e8ff;color:#6f42c1;border:1px solid #6f42c1;">Weekend</span></p>';
                html += '<div class="table-responsive"><table id="tsReportDetailDailyTable" class="table table-sm table-bordered table-striped mb-0 w-100">' +
                    '<thead><tr><th>Date</th><th>Check In</th><th>Check Out</th><th>Status</th></tr></thead><tbody>';

                (res.daily_records || []).forEach(function (day) {
                    var rowClass = '';
                    if (day.is_late) rowClass = ' class="ts-row-late"';
                    else if (day.day_kind === 'weekend' || day.status === 'Weekend') rowClass = ' class="ts-row-weekend"';
                    else if (day.day_kind === 'non_working' || day.status === 'Not a working day') rowClass = ' class="ts-row-nonwork"';

                    var statusBadge = day.status === 'Permitted'
                        ? '<span class="badge" style="background-color:#6f42c1;">Permitted</span>'
                        : (day.status === 'Weekend'
                        ? '<span class="badge" style="background:#6f42c1;">Weekend</span><div class="small" style="color:#6f42c1;">Ni weekend</div>'
                        : (day.status === 'Not a working day'
                        ? '<span class="badge" style="background:#ffc107;color:#333;">Not a working day</span><div class="small" style="color:#856404;">Sio siku ya kazi</div>'
                        : (day.status === 'Absent'
                        ? '<span class="badge bg-danger">Absent</span>'
                        : (day.status === 'Late'
                            ? '<span class="badge bg-danger">Late</span>'
                            : (day.status === 'Early'
                                ? '<span class="badge bg-info">Early</span>'
                                : (day.status === 'Present (Off Day)'
                                    ? '<span class="badge bg-secondary">Present (Off Day)</span>'
                                    : '<span class="badge bg-success">Present</span>'))))));
                    html += '<tr' + rowClass + '>' +
                        '<td data-order="' + (day.date || '') + '">' + day.date_label + '</td>' +
                        '<td>' + (day.check_in_time ? formatAmPm(day.check_in_time) : '-') + '</td>' +
                        '<td>' + (day.check_out_time ? formatAmPm(day.check_out_time) : '-') + '</td>' +
                        '<td>' + statusBadge + '</td></tr>';
                });

                html += '</tbody></table></div>';
                $('#tsReportDetailBody').html(html);
                initTsReportDetailDataTable();
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error loading details.';
                $('#tsReportDetailBody').html('<div class="alert alert-danger mb-0">' + msg + '</div>');
            }
        });
    }

    function statBox(label, value, extraClass) {
        return '<div class="col"><div class="ts-detail-stat ' + (extraClass || '') + '">' +
            '<h5>' + (value || 0) + '</h5><small class="text-muted">' + label + '</small></div></div>';
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function buildTsReportQueryString(extra) {
        var params = $.extend({}, tsLastReportParams || {}, extra || {});
        return $.param(params);
    }

    function formatAmPm(timeStr) {
        if (!timeStr) return '';
        // Values may arrive as full datetimes (e.g. "2026-07-15 07:23:45");
        // extract only the time portion so the hour is parsed correctly.
        var str = String(timeStr).trim();
        var timeMatch = str.match(/(\d{1,2}):(\d{2})(?::\d{2})?\s*$/);
        if (!timeMatch) return timeStr;
        var h = parseInt(timeMatch[1], 10);
        var m = timeMatch[2];
        if (isNaN(h) || h > 23) return timeStr;
        var ampm = h >= 12 ? 'PM' : 'AM';
        var hr12 = h % 12;
        if (hr12 === 0) hr12 = 12;
        return String(hr12).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ' ' + ampm;
    }

    var tsSmsSchoolPrefix = @json($school_details->sms_prefix ?? '');

    function withSchoolSmsPrefix(message) {
        var body = (message || '').trim();
        var prefix = tsSmsSchoolPrefix || '';
        if (!prefix || body.indexOf(prefix) === 0) {
            return body;
        }
        return prefix + body;
    }

    function buildDefaultTsSmsMessage(data) {
        var meta = tsLastReportMeta || {};
        var period = meta.period_label || '';
        var workStart = meta.work_start_time || '';
        var workEnd = meta.work_end_time || '';
        var body = 'Habari ' + (data.name || '') + ', ripoti ya mahudhurio (' + period + '): ' +
            'Present ' + (data.present || 0) + ', Absent ' + (data.absent || 0) + ', ' +
            'Late ' + (data.late || 0) + ', Early ' + (data.early || 0) + '. ' +
            'Siku za kazi (mwezi): ' + (meta.total_working_days || 0) + '. ' +
            (meta.period_incomplete ? ('Siku zilizopita: ' + (meta.complete_working_days || meta.elapsed_working_days || 0) + '. ') : '') +
            'Muda rasmi: ' + workStart + ' - ' + workEnd + '.';
        return withSchoolSmsPrefix(body);
    }

    function downloadTsAttendancePdf(url, title, filename) {
        $('#tsPdfProgressTitle').text(title || 'Generating Attendance Report');
        $('#tsDownloadProgressModal').modal('show');
        $('#tsPdfProgressBar').css('width', '0%');
        $('#tsPdfProgressPercent').text('0%');

        var progress = 0;
        var interval = setInterval(function () {
            if (progress < 95) {
                var inc = 2 + Math.random() * 5;
                if (progress > 50) inc = 1 + Math.random() * 2;
                if (progress > 80) inc = 0.5 + Math.random();
                progress += inc;
                if (progress > 95) progress = 95;
                $('#tsPdfProgressBar').css('width', progress + '%');
                $('#tsPdfProgressPercent').text(Math.round(progress) + '%');
            }
        }, 400);

        fetch(url)
            .then(function (response) {
                if (!response.ok) throw new Error('Server error: ' + response.statusText);
                return response.blob();
            })
            .then(function (blob) {
                clearInterval(interval);
                $('#tsPdfProgressBar').css('width', '100%');
                $('#tsPdfProgressPercent').text('100%');

                setTimeout(function () {
                    var downloadUrl = window.URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = downloadUrl;
                    a.download = filename || ('Attendance_Report_' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.pdf');
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    document.body.removeChild(a);

                    setTimeout(function () {
                        $('#tsDownloadProgressModal').modal('hide');
                        setTimeout(function () {
                            $('#tsPdfProgressBar').css('width', '0%');
                            $('#tsPdfProgressPercent').text('0%');
                        }, 500);
                    }, 800);
                }, 400);
            })
            .catch(function (error) {
                clearInterval(interval);
                $('#tsDownloadProgressModal').modal('hide');
                alert('Failed to generate PDF: ' + error.message);
            });
    }

    function openTsSmsModal(personType, personId, $el) {
        if (!tsLastReportParams) return;
        var phone = ($el.data('phone') || '').toString().trim();
        var name = ($el.data('name') || '').toString();
        tsSmsTarget = {
            person_type: personType,
            person_id: personId,
            name: name,
            phone: phone,
            present: $el.data('present'),
            absent: $el.data('absent'),
            late: $el.data('late'),
            early: $el.data('early')
        };

        $('#tsSmsRecipientName').text(name);
        $('#tsSmsRecipientPhone').text(phone || 'Not on file');
        $('#tsSmsMessage').val(buildDefaultTsSmsMessage(tsSmsTarget));
        $('#tsSmsStatus').text('').removeClass('text-danger text-success');
        $('#tsReportSmsModal').modal('show');
    }

    function sendTsAttendanceSms() {
        if (!tsSmsTarget || !tsLastReportParams) return;
        if (!tsSmsTarget.phone) {
            $('#tsSmsStatus').text('No phone number on file for this person.').addClass('text-danger');
            return;
        }

        var $btn = $('#tsSendSmsBtn');
        var $status = $('#tsSmsStatus');
        $btn.prop('disabled', true);
        $status.text('Sending...').removeClass('text-danger text-success').addClass('text-muted');

        $.ajax({
            url: '{{ route("attendance.teacher_staff_report_sms") }}',
            type: 'POST',
            data: $.extend({}, tsLastReportParams, {
                _token: getCsrf(),
                person_type: tsSmsTarget.person_type,
                person_id: tsSmsTarget.person_id,
                message: withSchoolSmsPrefix($('#tsSmsMessage').val() || '')
            }),
            success: function (res) {
                if (res.success) {
                    $status.text(res.message || 'SMS sent.').removeClass('text-muted text-danger').addClass('text-success');
                    setTimeout(function () { $('#tsReportSmsModal').modal('hide'); }, 1200);
                } else {
                    $status.text(res.message || 'Failed to send SMS.').removeClass('text-muted text-success').addClass('text-danger');
                }
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error sending SMS.';
                $status.text(msg).removeClass('text-muted text-success').addClass('text-danger');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    }

    function saveTsWorkTime() {
        var $msg = $('#tsWorkTimeMsg');
        var start = $('#tsWorkStartTime').val();
        var end = $('#tsWorkEndTime').val();
        if (!start || !end) {
            $msg.html('<div class="alert alert-warning mb-0">Please set both start and end time.</div>');
            return;
        }
        $('#tsSaveWorkTime').prop('disabled', true);
        $.ajax({
            url: '{{ route("attendance.teacher_staff_work_time.save") }}',
            type: 'POST',
            data: { _token: getCsrf(), work_start_time: start, work_end_time: end },
            success: function (res) {
                if (res.success) {
                    syncGpsWorkTimesFromMain();
                    $msg.html('<div class="alert alert-success mb-0">' + (res.message || 'Saved.') + '</div>');
                } else {
                    $msg.html('<div class="alert alert-danger mb-0">' + (res.message || 'Failed.') + '</div>');
                }
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error saving.';
                $msg.html('<div class="alert alert-danger mb-0">' + msg + '</div>');
            },
            complete: function () {
                $('#tsSaveWorkTime').prop('disabled', false);
            }
        });
    }

    var tsGpsGeocodeTimer = null;

    function setTsGpsLocationName(name) {
        var text = (name || '').trim();
        $('#tsGpsLocationName').val(text);
        if (text) {
            $('#tsGpsLocationNameText').removeClass('text-muted').html('<i class="bi bi-geo"></i> ' + $('<div>').text(text).html());
        } else {
            $('#tsGpsLocationNameText').addClass('text-muted').text('Location name will appear here after coordinates are set.');
        }
    }

    function lookupTsGpsLocationName() {
        var lat = $('#tsGpsLatitude').val();
        var lng = $('#tsGpsLongitude').val();
        if (!lat || !lng) {
            setTsGpsLocationName('');
            return;
        }
        $('#tsGpsLocationNameText').removeClass('text-muted').html('<i class="bi bi-hourglass-split"></i> Looking up location…');
        $.ajax({
            url: '{{ route("attendance.teacher_staff_gps_reverse") }}',
            type: 'GET',
            data: { latitude: lat, longitude: lng },
            success: function (res) {
                if (res.success && res.location_name) {
                    setTsGpsLocationName(res.location_name);
                } else {
                    $('#tsGpsLocationNameText').addClass('text-muted').text('No place name found for these coordinates.');
                    $('#tsGpsLocationName').val('');
                }
            },
            error: function () {
                $('#tsGpsLocationNameText').addClass('text-muted').text('Could not resolve location name.');
            }
        });
    }

    function scheduleTsGpsLocationLookup() {
        if (tsGpsGeocodeTimer) clearTimeout(tsGpsGeocodeTimer);
        tsGpsGeocodeTimer = setTimeout(lookupTsGpsLocationName, 600);
    }

    function minutesToClock(totalMins) {
        var h = Math.floor(((totalMins % (24 * 60)) + (24 * 60)) % (24 * 60) / 60);
        var m = ((totalMins % 60) + 60) % 60;
        return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
    }

    function parseTimeToMinutes(val) {
        if (!val || val.indexOf(':') < 0) return null;
        var p = val.split(':');
        return (parseInt(p[0], 10) * 60) + parseInt(p[1], 10);
    }

    function refreshTsGpsWindowPreview() {
        var start = parseTimeToMinutes($('#tsGpsWorkStartTime').val());
        var end = parseTimeToMinutes($('#tsGpsWorkEndTime').val());
        var $box = $('#tsGpsWindowPreview');
        if (start === null || end === null) {
            $box.html('<span class="text-muted">Set work start and end to preview GPS windows.</span>');
            return;
        }
        var winStart = minutesToClock(start - (3 * 60));
        var winEnd = minutesToClock(start + (2 * 60));
        var outDeadline = minutesToClock(end + (3 * 60));
        $box.html(
            '<strong>Official hours:</strong> start ' + minutesToClock(start) + ' · end ' + minutesToClock(end) + '<br>' +
            '<span class="text-muted">GPS sign-in and sign-out are allowed at any time on working days. ' +
            'These hours are used for late/early reports only (reference window ' + winStart + '–' + winEnd +
            ', checkout reference ' + outDeadline + ').</span>'
        );
    }

    function syncGpsWorkTimesFromMain() {
        $('#tsGpsWorkStartTime').val($('#tsWorkStartTime').val());
        $('#tsGpsWorkEndTime').val($('#tsWorkEndTime').val());
        refreshTsGpsWindowPreview();
    }

    function syncMainWorkTimesFromGps() {
        $('#tsWorkStartTime').val($('#tsGpsWorkStartTime').val());
        $('#tsWorkEndTime').val($('#tsGpsWorkEndTime').val());
    }

    function saveTsGpsSettings() {
        var $msg = $('#tsGpsSettingsMsg');
        var lat = $('#tsGpsLatitude').val();
        var lng = $('#tsGpsLongitude').val();
        var radius = $('#tsGpsRadius').val();
        var enabled = $('#tsGpsEnabled').is(':checked') ? 1 : 0;
        var rejectMock = $('#tsGpsRejectMock').is(':checked') ? 1 : 0;
        var locationName = $('#tsGpsLocationName').val();
        var workStart = $('#tsGpsWorkStartTime').val();
        var workEnd = $('#tsGpsWorkEndTime').val();

        if (enabled && (!lat || !lng)) {
            $msg.html('<div class="alert alert-warning mb-0">Set latitude and longitude before enabling GPS attendance.</div>');
            return;
        }
        if (!workStart || !workEnd) {
            $msg.html('<div class="alert alert-warning mb-0">Set work start and end times.</div>');
            return;
        }
        if (workEnd <= workStart) {
            $msg.html('<div class="alert alert-warning mb-0">Work end must be after work start.</div>');
            return;
        }

        syncMainWorkTimesFromGps();
        $('#tsSaveGpsSettings').prop('disabled', true);

        var gpsDone = false;
        var timeDone = false;
        var gpsOk = false;
        var timeOk = false;
        var errMsg = '';

        function finish() {
            if (!gpsDone || !timeDone) return;
            $('#tsSaveGpsSettings').prop('disabled', false);
            if (gpsOk && timeOk) {
                refreshTsGpsWindowPreview();
                $msg.html('<div class="alert alert-success mb-0">GPS campus and sign-in / sign-out times saved.</div>');
            } else {
                $msg.html('<div class="alert alert-danger mb-0">' + (errMsg || 'Failed to save.') + '</div>');
            }
        }

        $.ajax({
            url: '{{ route("attendance.teacher_staff_gps_settings.save") }}',
            type: 'POST',
            data: {
                _token: getCsrf(),
                latitude: lat || null,
                longitude: lng || null,
                location_name: locationName || null,
                radius_meters: radius,
                is_enabled: enabled,
                reject_mock_location: rejectMock
            },
            success: function (res) {
                gpsOk = !!(res && res.success);
                if (gpsOk && res.settings && res.settings.location_name) {
                    setTsGpsLocationName(res.settings.location_name);
                }
                if (!gpsOk) errMsg = (res && res.message) || 'Failed to save GPS settings.';
            },
            error: function (xhr) {
                errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error saving GPS settings.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var first = Object.values(xhr.responseJSON.errors)[0];
                    if (first && first[0]) errMsg = first[0];
                }
            },
            complete: function () {
                gpsDone = true;
                finish();
            }
        });

        $.ajax({
            url: '{{ route("attendance.teacher_staff_work_time.save") }}',
            type: 'POST',
            data: {
                _token: getCsrf(),
                work_start_time: workStart,
                work_end_time: workEnd
            },
            success: function (res) {
                timeOk = !!(res && res.success);
                if (!timeOk) errMsg = errMsg || (res && res.message) || 'Failed to save work times.';
            },
            error: function (xhr) {
                errMsg = errMsg || ((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error saving work times.');
            },
            complete: function () {
                timeDone = true;
                finish();
            }
        });
    }

    function useMyLocationForGps() {
        var $msg = $('#tsGpsSettingsMsg');
        if (!navigator.geolocation) {
            $msg.html('<div class="alert alert-warning mb-0">Geolocation is not supported in this browser.</div>');
            return;
        }
        $msg.html('<div class="alert alert-info mb-0">Reading your current location…</div>');
        navigator.geolocation.getCurrentPosition(function (pos) {
            $('#tsGpsLatitude').val(pos.coords.latitude.toFixed(7));
            $('#tsGpsLongitude').val(pos.coords.longitude.toFixed(7));
            $msg.html('<div class="alert alert-success mb-0">Coordinates filled from your device. Review radius, then save.</div>');
            lookupTsGpsLocationName();
        }, function (err) {
            $msg.html('<div class="alert alert-danger mb-0">Could not read location: ' + (err.message || 'permission denied') + '</div>');
        }, { enableHighAccuracy: true, timeout: 15000 });
    }

    function loadTsGpsLogs() {
        var $box = $('#tsGpsLogsContent');
        var date = $('#tsGpsLogsDate').val() || '';
        $box.html('<div class="text-muted small"><i class="bi bi-hourglass-split"></i> Loading…</div>');
        $.ajax({
            url: '{{ route("attendance.teacher_staff_gps_logs") }}',
            type: 'GET',
            data: { date: date },
            success: function (res) {
                if (!res.success) {
                    $box.html('<div class="alert alert-danger mb-0">' + (res.message || 'Failed.') + '</div>');
                    return;
                }
                var logs = res.logs || [];
                if (!logs.length) {
                    $box.html('<div class="alert alert-light border mb-0">No GPS punches for ' + (res.date || date) + '.</div>');
                    return;
                }
                var html = '<div class="table-responsive"><table class="table table-sm table-hover mb-0"><thead><tr>' +
                    '<th>Time</th><th>Name</th><th>Action</th><th>Distance</th><th>Result</th><th></th></tr></thead><tbody>';
                logs.forEach(function (log) {
                    var badge = log.result === 'accepted'
                        ? '<span class="badge bg-success">Accepted</span>'
                        : '<span class="badge bg-danger">Rejected</span>';
                    if (log.is_mock_location) badge += ' <span class="badge bg-warning text-dark">Mock GPS</span>';
                    if (log.was_offline) badge += ' <span class="badge bg-secondary">Offline sync</span>';
                    html += '<tr>' +
                        '<td>' + (log.punched_at || '—') + '</td>' +
                        '<td>' + (log.person_name || '—') + ' <small class="text-muted">(' + log.person_type + ')</small></td>' +
                        '<td>' + (log.action === 'check_in' ? 'Check in' : 'Check out') + '</td>' +
                        '<td>' + (log.distance_m != null ? Math.round(log.distance_m) + ' m / ' + (log.radius_m || '—') + ' m' : '—') + '</td>' +
                        '<td>' + badge + '</td>' +
                        '<td class="small text-muted">' + (log.reject_reason || '') + '</td>' +
                        '</tr>';
                });
                html += '</tbody></table></div>';
                $box.html(html);
            },
            error: function () {
                $box.html('<div class="alert alert-danger mb-0">Failed to load GPS logs.</div>');
            }
        });
    }

    $(document).ready(function () {
        // Bind all UI handlers FIRST so a failure in optional initialisation
        // (e.g. loading fingerprint devices) can never leave buttons dead.
        $('#tsLiveDeviceSelect').on('change', function () {
            tsLiveStopped = false;
            startTsLivePolling();
        });

        $('#tsPersonTypeFilter').on('change', function () {
            if (isTsLiveTabActive() && !tsLiveStopped) {
                pollTsDbInBackground();
            }
        });

        $('#tsStopLive').on('click', function () { stopTsLivePolling(true); });

        $('#tsSyncLiveNow').on('click', function () {
            tsManualSyncActive = true;
            loadTsLiveAttendance(true, false);
            setTimeout(function () { tsManualSyncActive = false; }, 3000);
        });

        $('#tsRefreshRecords').on('click', function () {
            loadTsSavedRecords();
        });

        $('#tsAttendanceTabs [data-toggle="tab"], #tsAttendanceTabs [data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            var targetId = e.target ? e.target.id : '';
            $('#tsAttendanceTabs .sx-ts-tab').removeClass('active');
            $(e.target).addClass('active');
            if (targetId === 'ts-live-tab') {
                tsLiveStopped = false;
                startTsLivePolling();
            } else {
                stopTsLivePolling(false);
            }
            if (targetId === 'ts-records-tab') {
                loadTsSavedRecords();
            }
            if (targetId === 'ts-report-tab') {
                updateTsReportFilterVisibility();
            }
        });

        $('#tsReportFilterType').on('change', updateTsReportFilterVisibility);
        $('#tsGenerateReport').on('click', loadTsAttendanceReport);
        $(document).on('click', '.ts-action-view-more', function (e) {
            e.preventDefault();
            openTsReportDetail($(this).data('person-type'), $(this).data('person-id'));
        });
        $(document).on('click', '.ts-action-sms', function (e) {
            e.preventDefault();
            openTsSmsModal($(this).data('person-type'), $(this).data('person-id'), $(this));
        });
        $(document).on('click', '.ts-action-pdf', function (e) {
            e.preventDefault();
            if (!tsLastReportParams) return;
            var personType = $(this).data('person-type');
            var personId = $(this).data('person-id');
            var personName = ($(this).data('name') || 'Person').toString().replace(/[^A-Za-z0-9_\-]/g, '_');
            var url = '{{ route("attendance.teacher_staff_report_person_pdf") }}?' +
                buildTsReportQueryString({ person_type: personType, person_id: personId });
            downloadTsAttendancePdf(url, 'Generating Individual Attendance Report', 'Attendance_' + personName + '.pdf');
        });
        $('#tsDownloadAllReportPdf').on('click', function () {
            if (!tsLastReportParams) return;
            var url = '{{ route("attendance.teacher_staff_report_pdf") }}?' + buildTsReportQueryString();
            downloadTsAttendancePdf(url, 'Generating Full Attendance Report', 'Teacher_Staff_Attendance_Report.pdf');
        });
        $('#tsSendSmsBtn').on('click', sendTsAttendanceSms);
        $('#tsSaveWorkTime').on('click', saveTsWorkTime);
        $('#tsSaveGpsSettings').on('click', saveTsGpsSettings);
        $('#tsGpsUseMyLocation').on('click', useMyLocationForGps);
        $('#tsGpsLatitude, #tsGpsLongitude').on('change input', scheduleTsGpsLocationLookup);
        $('#tsGpsWorkStartTime, #tsGpsWorkEndTime').on('change input', function () {
            syncMainWorkTimesFromGps();
            refreshTsGpsWindowPreview();
        });
        $('#tsWorkStartTime, #tsWorkEndTime').on('change input', syncGpsWorkTimesFromMain);
        $('#tsRefreshGpsLogs').on('click', loadTsGpsLogs);
        refreshTsGpsWindowPreview();
        $('#ts-gps-tab').on('shown.bs.tab shown', function () {
            syncGpsWorkTimesFromMain();
            loadTsGpsLogs();
            var existing = ($('#tsGpsLocationName').val() || '').trim();
            var lat = $('#tsGpsLatitude').val();
            var lng = $('#tsGpsLongitude').val();
            if (lat && lng && !existing) {
                lookupTsGpsLocationName();
            }
        });

        // Non-critical initialisation, guarded so any runtime error here does
        // not stop the handlers above from working.
        try {
            $('#tsRecordsDateFilter').val('{{ date("Y-m-d") }}');
            updateTsReportFilterVisibility();
            loadTsSeenEventIds();
            loadFingerprintDevices();
        } catch (initErr) {
            if (window.console && console.error) {
                console.error('TS attendance init error:', initErr);
            }
        }
    });
})(window.jQuery);
</script>
@endpush
