@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'School Calendar - ShuleXpert')
@section('page_title', 'School Calendar')
@section('page_breadcrumb', 'Academic')
@section('content')


<style>
    .sx-cal-page,
    .sx-cal-page .btn,
    .sx-cal-page .form-control,
    .sx-cal-page .form-select,
    .sx-cal-page .table,
    .sx-cal-modal,
    .sx-cal-modal .btn,
    .sx-cal-modal .form-control,
    .sx-cal-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-cal-page,
    .sx-cal-page label,
    .sx-cal-page p,
    .sx-cal-page small,
    .sx-cal-page .text-muted,
    .sx-cal-page strong,
    .sx-cal-page h2,
    .sx-cal-page h5,
    .sx-cal-page h6,
    .sx-cal-page td,
    .sx-cal-page th {
        color: #000;
    }
    .sx-cal-page .btn,
    .sx-cal-page .form-control,
    .sx-cal-page .form-select,
    .sx-cal-page .card,
    .sx-cal-modal .btn,
    .sx-cal-modal .form-control,
    .sx-cal-modal .form-select,
    .sx-cal-modal .modal-content,
    .sx-cal-modal .badge {
        border-radius: 0 !important;
    }
    .sx-cal-toolbar,
    .sx-cal-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-cal-toolbar { padding: 1rem 1.15rem; }
    .sx-cal-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-cal-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-cal-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-cal-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-cal-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-cal-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-cal-panel-head i { color: #940000; }
    .sx-cal-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-cal-page .btn-secondary,
    .sx-cal-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-cal-page .btn-secondary:hover,
    .sx-cal-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-cal-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-cal-page .form-control:focus,
    .sx-cal-page .form-select:focus,
    .sx-cal-modal .form-control:focus,
    .sx-cal-modal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
        width: 100%;
    }
    .stat-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 1rem 1.05rem;
        min-height: 100px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .stat-number {
        font-size: 1.85rem;
        font-weight: 800;
        color: #940000;
        margin: 0.25rem 0 0;
        line-height: 1.2;
    }
    .stat-label {
        font-size: 0.72rem;
        color: #000;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .year-selector {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }
    .year-selector .form-label { font-weight: 700; margin: 0; }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.5rem;
        width: 100%;
    }
    .month-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 1rem 1.05rem 1.1rem;
        min-height: 320px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .month-title {
        font-weight: 800;
        font-size: 1rem;
        color: #000;
        margin-bottom: 0.75rem;
        text-align: left;
        padding-bottom: 0.55rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .month-working-days {
        background: #fff5f5;
        color: #000;
        border: 1px solid #f0e4e4;
        border-left: 4px solid #940000;
        padding: 0.65rem 0.85rem;
        margin-bottom: 0.85rem;
        text-align: left;
        font-weight: 700;
    }
    .month-working-days .label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        display: block;
        margin-bottom: 0.15rem;
        color: #940000;
        font-weight: 800;
    }
    .month-working-days .number {
        font-size: 1.45rem;
        font-weight: 800;
        color: #000;
    }
    .holiday-badge {
        background: #fff8e6;
        color: #000;
        border: 1px solid #f0e4e4;
        padding: 2px 8px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }
    .event-badge {
        background: #fff5f5;
        color: #940000;
        border: 1px solid #f0e4e4;
        padding: 2px 8px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }
    .holidays-list, .events-list {
        max-height: 200px;
        overflow-y: auto;
    }
    .list-item {
        padding: 0.55rem 0.65rem;
        margin-bottom: 0.35rem;
        background: #fcfcfc;
        border: 1px solid #f0e4e4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
    }
    .list-item:hover { background: #fff5f5; }
    .list-item-actions { display: flex; gap: 0.25rem; flex-shrink: 0; }
    .sx-cal-page .btn-sm { border-radius: 0 !important; }
    .sx-cal-bulk-item {
        border: 1px solid #f0e4e4 !important;
        border-top: 3px solid #940000 !important;
        background: #fff;
        border-radius: 0 !important;
    }

    .animate-pulse { animation: sxCalPulse 1.5s infinite; }
    @keyframes sxCalPulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.08); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }

    .swal2-container { z-index: 30000 !important; }

    .sx-cal-modal { z-index: 1080 !important; }
    .sx-cal-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-cal-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-cal-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-cal-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-cal-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-cal-modal .modal-title i { color: #940000 !important; }
    .sx-cal-modal .btn-close { color: #000 !important; opacity: 1; }
    .sx-cal-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-cal-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
</style>



<div class="sx-cal-page">
    <div class="sx-cal-toolbar">
        <div class="sx-cal-toolbar-row">
            <div>
                <h2 class="section-title">School Calendar — {{ $currentYear }}</h2>
                <p class="section-hint">
                    @php
                        $oY = $headerAcademicYear['selected_o_level_year'] ?? null;
                        $sY = $headerAcademicYear['selected_year'] ?? null;
                        $aY = $headerAcademicYear['selected_a_level_year'] ?? null;
                        $ayLabel = ($oY->year_name ?? null) ?: ($oY->year ?? null)
                            ?: (($sY->year_name ?? null) ?: ($sY->year ?? null));
                    @endphp
                    @if($ayLabel)
                        Academic year: {{ $ayLabel }}
                    @endif
                    @if($aY)
                        | A-Level: {{ $aY->year_name ?? $aY->year }}
                    @endif
                </p>
            </div>
        </div>
    </div>

<!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Days</div>
            <div class="stat-number">{{ $stats->total_days }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Working Days</div>
            <div class="stat-number">{{ $stats->working_days }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Weekend Days</div>
            <div class="stat-number">{{ $stats->weekend_days }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Holiday Days</div>
            <div class="stat-number">{{ $stats->holiday_days }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Events</div>
            <div class="stat-number">{{ $stats->event_days }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Teacher Sessions/Year</div>
            <div class="stat-number">{{ $stats->total_sessions }}</div>
        </div>
    </div>

    <!-- All Holidays Widget -->
    <div class="sx-cal-panel">
        <div class="sx-cal-panel-head">
            <strong><i class="fa fa-calendar-check"></i> All Holidays for {{ $currentYear }}</strong>
        </div>
        <div class="sx-cal-panel-body">
            <div class="row">
                <!-- Auto-Detected Holidays (country public holidays) -->
                <div class="col-md-6">
                    <h6 class="text-success mb-3">
                        <i class="fa fa-magic"></i> Auto-Detected Public Holidays
                        <small class="text-muted">({{ $holidayCountryName ?? 'Tanzania' }})</small>
                    </h6>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Holiday Name</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($autoHolidays as $autoHoliday)
                                    <tr>
                                        <td>{{ $autoHoliday['date']->format('d/m/Y') }}</td>
                                        <td><strong>{{ $autoHoliday['name'] }}</strong></td>
                                        <td><span class="badge bg-success">{{ $autoHoliday['type'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Manual Holidays (School Defined) -->
                <div class="col-md-6">
                    <h6 class="text-warning mb-3">
                        <i class="fa fa-edit"></i> School Defined Holidays
                    </h6>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date Range</th>
                                    <th>Holiday Name</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($holidays->count() > 0)
                                    @foreach($holidays as $holiday)
                                        <tr>
                                            <td>
                                                {{ \Carbon\Carbon::parse($holiday->start_date)->format('d/m/Y') }}
                                                @if($holiday->start_date != $holiday->end_date)
                                                    - {{ \Carbon\Carbon::parse($holiday->end_date)->format('d/m/Y') }}
                                                @endif
                                            </td>
                                            <td><strong>{{ $holiday->holiday_name }}</strong></td>
                                            <td><span class="badge bg-warning">{{ $holiday->type }}</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-info" onclick="editHoliday({{ $holiday->holidayID }})">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="deleteHoliday({{ $holiday->holidayID }})">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            <i class="fa fa-info-circle"></i> No school holidays defined yet
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Year Selector & Actions -->
    <div class="sx-cal-toolbar sx-cal-actions-bar">
        <div class="sx-cal-toolbar-row">
            <div class="year-selector">
                <label for="yearSelect" class="form-label mb-0">Year</label>
                <select class="form-select" id="yearSelect" style="width: 150px;">
                    @for($y = date('Y') - 2; $y <= date('Y') + 2; $y++)
                        <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="calendar-actions sx-cal-btns">
                <button type="button" class="btn btn-primary-custom" onclick="showAddHolidayModal()">
                    <i class="fa fa-plus"></i> Add Holiday
                </button>
                <button type="button" class="btn btn-secondary" onclick="showBulkHolidayModal()">
                    <i class="fa fa-calendar-plus"></i> Add Multiple Holidays
                </button>
                <button type="button" class="btn btn-primary-custom" onclick="showAddEventModal()">
                    <i class="fa fa-plus"></i> Add Event
                </button>
                <button type="button" id="downloadCalendarPdf" class="btn btn-secondary">
                    <i class="fa fa-file-pdf"></i> Export PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Download Progress Modal -->
    <div class="modal fade sx-cal-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fa fa-file-pdf fa-3x text-danger animate-pulse"></i>
                    </div>
                    <h5 class="mb-4" style="color: #940000; font-weight: bold;">Generating School Calendar Report</h5>
                    <div class="progress mb-2" style="height: 12px; border-radius: 6px;">
                        <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger" 
                            role="progressbar" style="width: 0%;"></div>
                    </div>
                    <div id="pdfProgressPercent" class="font-weight-bold text-muted" style="font-size: 14px;">0%</div>
                    <p class="mt-3 text-muted small">Please wait, this might take a moment if the calendar has many events.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Grid (12 Months) -->
    <div class="calendar-grid">
        @php
            $months = ['January', 'February', 'March', 'April', 'May', 'June', 
                      'July', 'August', 'September', 'October', 'November', 'December'];
        @endphp
        @foreach($months as $index => $month)
            @php
                $monthNum = $index + 1;
                // Get manual holidays for this month
                $monthHolidays = $holidays->filter(function($h) use ($currentYear, $monthNum) {
                    $start = \Carbon\Carbon::parse($h->start_date);
                    $end = \Carbon\Carbon::parse($h->end_date);
                    return ($start->year == $currentYear && $start->month == $monthNum) ||
                           ($end->year == $currentYear && $end->month == $monthNum) ||
                           ($start->year <= $currentYear && $end->year >= $currentYear && 
                            $start->month <= $monthNum && $end->month >= $monthNum);
                });
                
                // Get auto-detected holidays for this month
                $monthAutoHolidays = collect($autoHolidays)->filter(function($h) use ($currentYear, $monthNum) {
                    return $h['date']->year == $currentYear && $h['date']->month == $monthNum;
                });
                $monthEvents = $events->filter(function($e) use ($currentYear, $monthNum) {
                    return \Carbon\Carbon::parse($e->event_date)->year == $currentYear &&
                           \Carbon\Carbon::parse($e->event_date)->month == $monthNum;
                });
                $monthWorkingDays = $monthlyStats[$monthNum]['working_days'] ?? 0;
            @endphp
            <div class="month-card">
                <div class="month-title">{{ $month }}</div>
                <div class="month-working-days">
                    <span class="label">Working Days</span>
                    <span class="number">{{ $monthWorkingDays }}</span>
                </div>
                <div class="holidays-list">
                    <strong class="text-warning">School Holidays:</strong>
                    @if($monthHolidays->count() > 0)
                        @foreach($monthHolidays as $holiday)
                            <div class="list-item">
                                <div>
                                    <span class="holiday-badge">{{ $holiday->holiday_name }}</span>
                                    <small class="text-muted">
                                        ({{ \Carbon\Carbon::parse($holiday->start_date)->format('M d') }} - 
                                         {{ \Carbon\Carbon::parse($holiday->end_date)->format('M d') }})
                                    </small>
                                </div>
                                <div class="list-item-actions">
                                    <button class="btn btn-sm btn-info" onclick="editHoliday({{ $holiday->holidayID }})">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteHoliday({{ $holiday->holidayID }})">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted small">No school holidays</p>
                    @endif
                    
                    @if($monthAutoHolidays->count() > 0)
                        <strong class="text-success mt-2 d-block">Public Holidays:</strong>
                        @foreach($monthAutoHolidays as $autoHoliday)
                            <div class="list-item">
                                <div>
                                    <span class="badge bg-success">{{ $autoHoliday['name'] }}</span>
                                    <small class="text-muted">
                                        ({{ $autoHoliday['date']->format('M d') }})
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="events-list mt-2">
                    <strong class="text-info">Events:</strong>
                    @if($monthEvents->count() > 0)
                        @foreach($monthEvents as $event)
                            <div class="list-item">
                                <div>
                                    <span class="event-badge">{{ $event->event_name }}</span>
                                    <small class="text-muted">
                                        ({{ \Carbon\Carbon::parse($event->event_date)->format('M d') }})
                                    </small>
                                </div>
                                <div class="list-item-actions">
                                    <button class="btn btn-sm btn-info" onclick="editEvent({{ $event->eventID }})">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteEvent({{ $event->eventID }})">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted small">No events</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Add/Edit Holiday Modal -->
<div class="modal fade sx-cal-modal" id="holidayModal" tabindex="-1" role="dialog" aria-labelledby="holidayModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Calendar</div>
                    <h5 class="modal-title" id="holidayModalTitle">Add Holiday</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="holidayForm">
                    <input type="hidden" id="holidayID" name="holidayID">
                    @if(($headerAcademicYear['mode'] ?? '') === 'secondary_dual')
                    <div class="mb-3">
                        <label class="form-label">Academic Year *</label>
                        <select class="form-select" id="holiday_academic_yearID" name="academic_yearID">
                            <optgroup label="O Level">
                                @foreach(($headerAcademicYear['o_level_years'] ?? []) as $y)
                                    <option value="{{ $y->academic_yearID }}" @selected((int)($headerAcademicYear['selected_o_level_academic_yearID'] ?? 0) === (int)$y->academic_yearID)>
                                        {{ $y->year_name ?: $y->year }}
                                    </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="A Level">
                                @foreach(($headerAcademicYear['a_level_years'] ?? []) as $y)
                                    <option value="{{ $y->academic_yearID }}" @selected((int)($headerAcademicYear['selected_a_level_academic_yearID'] ?? 0) === (int)$y->academic_yearID)>
                                        {{ $y->year_name ?: $y->year }}
                                    </option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Holiday Name *</label>
                        <input type="text" class="form-control" id="holiday_name" name="holiday_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Start Date *</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Date *</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type *</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="Public Holiday">Public Holiday</option>
                            <option value="School Holiday">School Holiday</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-2 form-check">
                        <input type="checkbox" class="form-check-input" id="has_working_days" name="has_working_days">
                        <label class="form-check-label" for="has_working_days">
                            There is working days during this holiday?
                        </label>
                    </div>
                    <div class="mb-2" id="workingDaysCountWrap" style="display:none;">
                        <label class="form-label mb-1">How many working days in this holiday?</label>
                        <input type="number" class="form-control" id="working_days_count" name="working_days_count" min="0" step="1" placeholder="e.g. 5">
                        <div class="form-text">
                            Holiday length: <strong id="holidayTotalDaysLabel">0</strong> day(s).
                            <span class="text-danger d-none" id="holidayWorkingDaysError">Working days count exceeds holiday length.</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" onclick="saveHoliday()">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Add Holidays Modal -->
<div class="modal fade sx-cal-modal" id="bulkHolidayModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Calendar</div>
                    <h5 class="modal-title">Add Multiple Holidays for {{ $currentYear }}</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
<div id="bulkHolidaysContainer">
                    <div class="bulk-holiday-item mb-3 p-3 sx-cal-bulk-item">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="form-label">Holiday Name *</label>
                                <input type="text" class="form-control bulk-holiday-name" placeholder="e.g., Christmas Holiday" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Start Date *</label>
                                <input type="date" class="form-control bulk-start-date" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label">End Date *</label>
                                <input type="date" class="form-control bulk-end-date" required>
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="form-label">Type *</label>
                                <select class="form-select bulk-holiday-type" required>
                                    <option value="Public Holiday">Public Holiday</option>
                                    <option value="School Holiday">School Holiday</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control bulk-description" rows="2" placeholder="Optional description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-success" onclick="addBulkHolidayRow()">
                    <i class="fa fa-plus"></i> Add Another Holiday
                </button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" onclick="saveBulkHolidays()">
                    <i class="fa fa-save"></i> Save All Holidays
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Event Modal -->
<div class="modal fade sx-cal-modal" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Calendar</div>
                    <h5 class="modal-title" id="eventModalTitle">Add Event</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="eventForm">
                    <input type="hidden" id="eventID" name="eventID">
                    <div class="mb-3">
                        <label class="form-label">Event Name *</label>
                        <input type="text" class="form-control" id="event_name" name="event_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Event Date *</label>
                        <input type="date" class="form-control" id="event_date" name="event_date" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="start_time" name="start_time">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Time</label>
                            <input type="time" class="form-control" id="end_time" name="end_time">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type *</label>
                        <select class="form-select" id="event_type" name="type" required>
                            <option value="School Event">School Event</option>
                            <option value="Sports">Sports</option>
                            <option value="Academic">Academic</option>
                            <option value="Cultural">Cultural</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="event_description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_non_working_day" name="is_non_working_day">
                        <label class="form-check-label" for="is_non_working_day">
                            Non-Working Day (Exclude from working days calculation)
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" onclick="saveEvent()">Save</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // jQuery modal shim (BS4-style) when Bootstrap 5 is present
    (function () {
        if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
        var $ = jQuery;
        if ($.fn.modal && $.fn.modal.Constructor && !$.fn.modal._sxShim) return;
        var orig = $.fn.modal;
        $.fn.modal = function (action) {
            return this.each(function () {
                var el = this;
                var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
                if (action === 'show') instance.show();
                else if (action === 'hide') instance.hide();
                else if (action === 'toggle') instance.toggle();
            });
        };
        $.fn.modal._sxShim = true;
        if (orig) $.fn.modal.Constructor = orig.Constructor;
    })();
</script>

<script>
    // Ensure $ is available as jQuery
    if (typeof $ !== 'function' && typeof jQuery !== 'undefined') {
        window.$ = jQuery;
    }

    // Export PDF
    jQuery('#downloadCalendarPdf').on('click', function() {
        const year = jQuery('#yearSelect').val();
        
        let url = '{{ route("admin.export_calendar_pdf") }}';
        url += `?year=${year}`;
        
        // Show progress modal
        const progressModal = new bootstrap.Modal(document.getElementById('downloadProgressModal'));
        progressModal.show();
        
        jQuery('#pdfProgressBar').css('width', '0%');
        jQuery('#pdfProgressPercent').text('0%');

        let progress = 0;
        const interval = setInterval(function() {
            if (progress < 95) {
                let inc = 2 + Math.random() * 5;
                if (progress > 50) inc = 1 + Math.random() * 2;
                if (progress > 80) inc = 0.5 + Math.random();
                
                progress += inc;
                if (progress > 95) progress = 95;
                
                jQuery('#pdfProgressBar').css('width', progress + '%');
                jQuery('#pdfProgressPercent').text(Math.round(progress) + '%');
            }
        }, 400);

        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error('Server error: ' + response.statusText);
                return response.blob();
            })
            .then(blob => {
                clearInterval(interval);
                jQuery('#pdfProgressBar').css('width', '100%');
                jQuery('#pdfProgressPercent').text('100%');
                
                setTimeout(() => {
                    const downloadUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = downloadUrl;
                    a.download = `School_Calendar_${year}_${new Date().getTime()}.pdf`;
                    
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    document.body.removeChild(a);
                    
                    setTimeout(() => {
                        progressModal.hide();
                        setTimeout(() => {
                            jQuery('#pdfProgressBar').css('width', '0%');
                            jQuery('#pdfProgressPercent').text('0%');
                        }, 500);
                    }, 800);
                }, 400);
            })
            .catch(error => {
                clearInterval(interval);
                progressModal.hide();
                Swal.fire('Error', 'Failed to generate PDF: ' + error.message, 'error');
                console.error('PDF Export Error:', error);
            });
    });

    // Year selector change
    jQuery('#yearSelect').on('change', function() {
        const year = jQuery(this).val();
        window.location.href = '{{ route("admin.calendar") }}?year=' + year;
    });

    jQuery(document).on('change', '#has_working_days', toggleWorkingDaysInputs);
    jQuery(document).on('input change', '#working_days_count, #start_date, #end_date', function () {
        validateHolidayWorkingDays();
    });

    // Holiday Functions
    function showAddHolidayModal() {
        jQuery('#holidayModalTitle').text('Add Holiday');
        jQuery('#holidayForm')[0].reset();
        jQuery('#holidayID').val('');
        jQuery('#has_working_days').prop('checked', false);
        jQuery('#working_days_count').val('');
        toggleWorkingDaysInputs();
        new bootstrap.Modal(document.getElementById('holidayModal')).show();
    }

    function getHolidayTotalDays() {
        const start = jQuery('#start_date').val();
        const end = jQuery('#end_date').val();
        if (!start || !end) return 0;
        const s = new Date(start + 'T00:00:00');
        const e = new Date(end + 'T00:00:00');
        if (isNaN(s.getTime()) || isNaN(e.getTime()) || e < s) return 0;
        const diff = Math.floor((e - s) / (1000 * 60 * 60 * 24));
        return diff + 1;
    }

    function validateHolidayWorkingDays() {
        const total = getHolidayTotalDays();
        jQuery('#holidayTotalDaysLabel').text(total);

        const enabled = jQuery('#has_working_days').is(':checked');
        const countRaw = jQuery('#working_days_count').val();
        const count = countRaw === '' ? 0 : parseInt(countRaw, 10);
        const invalid = enabled && (isNaN(count) || count < 0 || count > total);

        jQuery('#holidayWorkingDaysError').toggleClass('d-none', !invalid);
        return !invalid;
    }

    function toggleWorkingDaysInputs() {
        const enabled = jQuery('#has_working_days').is(':checked');
        jQuery('#workingDaysCountWrap').toggle(enabled);
        if (!enabled) {
            jQuery('#working_days_count').val('');
            jQuery('#holidayWorkingDaysError').addClass('d-none');
        }
        validateHolidayWorkingDays();
    }

    function editHoliday(holidayID) {
        jQuery.ajax({
            url: '{{ url("holidays") }}/' + holidayID,
            method: 'GET',
            success: function(response) {
                jQuery('#holidayModalTitle').text('Edit Holiday');
                jQuery('#holidayID').val(response.holidayID);
                jQuery('#holiday_name').val(response.holiday_name);
                const startDate = response && response.start_date ? String(response.start_date).slice(0, 10) : '';
                const endDate = response && response.end_date ? String(response.end_date).slice(0, 10) : '';
                jQuery('#start_date').val(startDate);
                jQuery('#end_date').val(endDate);
                jQuery('#type').val(response.type);
                jQuery('#description').val(response.description);
                const hasWorking = response && (response.has_working_days === true || response.has_working_days == 1);
                jQuery('#has_working_days').prop('checked', !!hasWorking);

                const wdc = (response && response.working_days_count !== null && response.working_days_count !== undefined)
                    ? response.working_days_count
                    : '';
                jQuery('#working_days_count').val(wdc);
                if (jQuery('#holiday_academic_yearID').length && response.academic_yearID) {
                    jQuery('#holiday_academic_yearID').val(response.academic_yearID);
                }
                toggleWorkingDaysInputs();
                new bootstrap.Modal(document.getElementById('holidayModal')).show();
            },
            error: function() {
                Swal.fire('Error', 'Failed to load holiday data', 'error');
            }
        });
    }

    function saveHoliday() {
        if (!validateHolidayWorkingDays()) {
            Swal.fire('Error', 'Working days count exceeds holiday length.', 'error');
            return;
        }

        const formData = {
            holiday_name: jQuery('#holiday_name').val(),
            start_date: jQuery('#start_date').val(),
            end_date: jQuery('#end_date').val(),
            type: jQuery('#type').val(),
            description: jQuery('#description').val(),
            has_working_days: jQuery('#has_working_days').is(':checked') ? 1 : 0,
            working_days_count: jQuery('#has_working_days').is(':checked') ? (jQuery('#working_days_count').val() || 0) : '',
            academic_yearID: (jQuery('#holiday_academic_yearID').length ? jQuery('#holiday_academic_yearID').val() : null)
                || (window.headerAcademicYearIds && window.headerAcademicYearIds[0])
                || {{ (int) (($headerAcademicYear['selected_academic_yearID'] ?? null) ?: ($headerAcademicYear['selected_o_level_academic_yearID'] ?? 0) ?: 0) }},
            _token: jQuery('meta[name="csrf-token"]').attr('content')
        };

        const holidayID = jQuery('#holidayID').val();
        const url = holidayID ? '{{ url("holidays") }}/' + holidayID : '{{ url("holidays") }}';
        const method = holidayID ? 'PUT' : 'POST';

        jQuery.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {
                Swal.fire('Success', response.message, 'success').then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errorMsg = 'Failed to save holiday';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    } else if (xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }
                }
                Swal.fire('Error', errorMsg, 'error');
            }
        });
    }

    function deleteHoliday(holidayID) {
        Swal.fire({
            title: 'Delete Holiday?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                jQuery.ajax({
                    url: '{{ url("holidays") }}/' + holidayID,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire('Deleted!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMsg = 'Failed to delete holiday';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.error) {
                                errorMsg = xhr.responseJSON.error;
                            } else if (xhr.responseJSON.errors) {
                                errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                            }
                        }
                        Swal.fire('Error', errorMsg, 'error');
                    }
                });
            }
        });
    }

    // Bulk Holiday Functions
    function showBulkHolidayModal() {
        // Reset container to one row
        jQuery('#bulkHolidaysContainer').html(`
            <div class="bulk-holiday-item mb-3 p-3 sx-cal-bulk-item">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Holiday Name *</label>
                        <input type="text" class="form-control bulk-holiday-name" placeholder="e.g., Christmas Holiday" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Start Date *</label>
                        <input type="date" class="form-control bulk-start-date" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">End Date *</label>
                        <input type="date" class="form-control bulk-end-date" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">Type *</label>
                        <select class="form-select bulk-holiday-type" required>
                            <option value="Public Holiday">Public Holiday</option>
                            <option value="School Holiday">School Holiday</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control bulk-description" rows="2" placeholder="Optional description"></textarea>
                    </div>
                </div>
            </div>
        `);
        new bootstrap.Modal(document.getElementById('bulkHolidayModal')).show();
    }

    function addBulkHolidayRow() {
        const newRow = `
            <div class="bulk-holiday-item mb-3 p-3 sx-cal-bulk-item">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-primary">Holiday Entry</strong>
                    <button type="button" class="btn btn-sm btn-danger" onclick="jQuery(this).closest('.bulk-holiday-item').remove()">
                        <i class="fa fa-trash"></i> Remove
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Holiday Name *</label>
                        <input type="text" class="form-control bulk-holiday-name" placeholder="e.g., Christmas Holiday" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Start Date *</label>
                        <input type="date" class="form-control bulk-start-date" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">End Date *</label>
                        <input type="date" class="form-control bulk-end-date" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">Type *</label>
                        <select class="form-select bulk-holiday-type" required>
                            <option value="Public Holiday">Public Holiday</option>
                            <option value="School Holiday">School Holiday</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control bulk-description" rows="2" placeholder="Optional description"></textarea>
                    </div>
                </div>
            </div>
        `;
        jQuery('#bulkHolidaysContainer').append(newRow);
    }

    function saveBulkHolidays() {
        const holidays = [];
        let isValid = true;

        jQuery('.bulk-holiday-item').each(function() {
            const name = jQuery(this).find('.bulk-holiday-name').val();
            const startDate = jQuery(this).find('.bulk-start-date').val();
            const endDate = jQuery(this).find('.bulk-end-date').val();
            const type = jQuery(this).find('.bulk-holiday-type').val();
            const description = jQuery(this).find('.bulk-description').val();

            if (!name || !startDate || !endDate || !type) {
                isValid = false;
                return false;
            }

            if (new Date(startDate) > new Date(endDate)) {
                isValid = false;
                Swal.fire('Error', 'Start date cannot be after end date', 'error');
                return false;
            }

            holidays.push({
                holiday_name: name,
                start_date: startDate,
                end_date: endDate,
                type: type,
                description: description || ''
            });
        });

        if (!isValid) {
            Swal.fire('Error', 'Please fill all required fields correctly', 'error');
            return;
        }

        if (holidays.length === 0) {
            Swal.fire('Error', 'Please add at least one holiday', 'error');
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Saving Holidays...',
            html: `Saving ${holidays.length} holiday(s)`,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        jQuery.ajax({
            url: '{{ url("holidays/bulk") }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
            },
            data: {
                holidays: holidays,
                academic_yearID: (window.headerAcademicYearIds && window.headerAcademicYearIds[0])
                    || {{ (int) (($headerAcademicYear['selected_academic_yearID'] ?? null) ?: ($headerAcademicYear['selected_o_level_academic_yearID'] ?? 0) ?: 0) }}
            },
            success: function(response) {
                Swal.fire('Success', response.message, 'success').then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errorMsg = 'Failed to save holidays';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    } else if (xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }
                }
                Swal.fire('Error', errorMsg, 'error');
            }
        });
    }

    // Event Functions
    function showAddEventModal() {
        jQuery('#eventModalTitle').text('Add Event');
        jQuery('#eventForm')[0].reset();
        jQuery('#eventID').val('');
        jQuery('#is_non_working_day').prop('checked', false);
        new bootstrap.Modal(document.getElementById('eventModal')).show();
    }

    function editEvent(eventID) {
        jQuery.ajax({
            url: '{{ url("events") }}/' + eventID,
            method: 'GET',
            success: function(response) {
                jQuery('#eventModalTitle').text('Edit Event');
                jQuery('#eventID').val(response.eventID);
                jQuery('#event_name').val(response.event_name);
                jQuery('#event_date').val(response.event_date);
                jQuery('#start_time').val(response.start_time ? response.start_time.substring(0, 5) : '');
                jQuery('#end_time').val(response.end_time ? response.end_time.substring(0, 5) : '');
                jQuery('#event_type').val(response.type);
                jQuery('#event_description').val(response.description);
                jQuery('#is_non_working_day').prop('checked', response.is_non_working_day == 1);
                new bootstrap.Modal(document.getElementById('eventModal')).show();
            },
            error: function() {
                Swal.fire('Error', 'Failed to load event data', 'error');
            }
        });
    }

    function saveEvent() {
        const formData = {
            event_name: jQuery('#event_name').val(),
            event_date: jQuery('#event_date').val(),
            start_time: jQuery('#start_time').val(),
            end_time: jQuery('#end_time').val(),
            type: jQuery('#event_type').val(),
            description: jQuery('#event_description').val(),
            is_non_working_day: jQuery('#is_non_working_day').is(':checked') ? 1 : 0,
            academic_yearID: (window.headerAcademicYearIds && window.headerAcademicYearIds[0])
                || {{ (int) (($headerAcademicYear['selected_academic_yearID'] ?? null) ?: ($headerAcademicYear['selected_o_level_academic_yearID'] ?? 0) ?: 0) }},
            _token: jQuery('meta[name="csrf-token"]').attr('content')
        };

        const eventID = jQuery('#eventID').val();
        const url = eventID ? '{{ url("events") }}/' + eventID : '{{ url("events") }}';
        const method = eventID ? 'PUT' : 'POST';

        jQuery.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {
                Swal.fire('Success', response.message, 'success').then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                let errorMsg = 'Failed to save event';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    } else if (xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }
                }
                Swal.fire('Error', errorMsg, 'error');
            }
        });
    }

    function deleteEvent(eventID) {
        Swal.fire({
            title: 'Delete Event?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                jQuery.ajax({
                    url: '{{ url("events") }}/' + eventID,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire('Deleted!', response.message, 'success').then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMsg = 'Failed to delete event';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.error) {
                                errorMsg = xhr.responseJSON.error;
                            } else if (xhr.responseJSON.errors) {
                                errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                            }
                        }
                        Swal.fire('Error', errorMsg, 'error');
                    }
                });
            }
        });
    }
</script>
@endpush
