@extends('layouts.admin_corp')
@section('title', 'Teacher on Duties - ShuleXpert')
@section('page_title', 'Teacher on Duties')
@section('page_breadcrumb', 'Duties Book')

@push('styles')
<style>
    body {
        font-family: 'Century Gothic', CenturyGothic, AppleGothic, sans-serif;
        background-color: #FFFFFF;
    }
    .content-wrapper {
        background-color: #FFFFFF;
    }
    .card {
        border-radius: 0;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid rgba(0,0,0,.125);
        padding: 1rem 1.25rem;
    }
    .week-card {
        transition: transform 0.2s;
        border-radius: 0;
    }
    .week-card:hover {
        border-color: #940000 !important;
        box-shadow: 0 2px 10px rgba(148,0,0,0.1);
    }
    @keyframes pulse-indicator {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.1); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.8; }
    }
    .active-indicator {
        display: inline-block;
        background: #28a745;
        color: white;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: bold;
        margin-bottom: 5px;
        animation: pulse-indicator 2s infinite;
        text-transform: uppercase;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.4);
    }
    .active-week {
        border-left: 5px solid #28a745 !important;
        background-color: rgba(40, 167, 69, 0.05) !important;
    }
    .filter-card {
        background: #FFF5F5;
        border-left: 5px solid #940000 !important;
    }
    .modal-xl { max-width: 95%; }
    .transition-icon { transition: transform 0.3s ease; }
    .expandable-row[aria-expanded="true"] .transition-icon { transform: rotate(90deg); }
    .expandable-row:hover { background-color: #FFF5F5 !important; }
    #attendance_table input { width: 45px; text-align: center; border: 1px solid #eee; padding: 2px; }
    .btn-xs { padding: 0.1rem 0.3rem; font-size: 0.75rem; }
    .btn-primary { background-color: #940000; border-color: #940000; }
    .btn-primary:hover { background-color: #7b0000; border-color: #7b0000; }
    .btn-info { background-color: #2f2f2f; border-color: #2f2f2f; }
    .btn-outline-primary { color: #940000; border-color: #940000; }
    .btn-outline-primary:hover { background-color: #940000; color: white; }
    
    table thead th {
        background-color: #f8f9fa;
        color: #940000;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        border: none !important;
    }

    /* ===== Premium admin_corp shell ===== */
    .sx-duty-page, .sx-duty-page .btn, .sx-duty-page .form-control, .sx-duty-page .form-select,
    .sx-duty-page .table, .sx-duty-modal, .sx-duty-modal .btn, .sx-duty-modal .form-control {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-duty-page .fa, .sx-duty-modal .fa { font-family: FontAwesome !important; }
    .sx-duty-page, .sx-duty-page label, .sx-duty-page p, .sx-duty-page small,
    .sx-duty-page .text-muted, .sx-duty-page strong, .sx-duty-page h2,
    .sx-duty-page h4, .sx-duty-page td, .sx-duty-page th { color: #000; }
    .sx-duty-page .btn, .sx-duty-page .form-control, .sx-duty-page .form-select,
    .sx-duty-page .card, .sx-duty-page .alert, .sx-duty-page .badge,
    .sx-duty-modal .btn, .sx-duty-modal .form-control, .sx-duty-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-duty-toolbar, .sx-duty-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-duty-toolbar { padding: 1rem 1.15rem; }
    .sx-duty-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-duty-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-duty-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-duty-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-duty-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-duty-stats {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 767.98px) { .sx-duty-stats { grid-template-columns: 1fr; } }
    .sx-duty-stat {
        background: #fff; border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        padding: 0.9rem 1rem; text-align: center;
    }
    .sx-duty-stat .stat-label {
        display: block; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000; margin-bottom: 0.25rem;
    }
    .sx-duty-stat .stat-value { font-size: 1.35rem; font-weight: 800; color: #000; margin: 0; }
    .sx-duty-page .btn-primary-custom,
    .sx-duty-page .btn-primary {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .sx-duty-page .form-control, .sx-duty-modal .form-control, .sx-duty-modal textarea {
        color: #000 !important; -webkit-text-fill-color: #000 !important;
    }
    .sx-duty-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800; font-size: 0.72rem; letter-spacing: 0.04em; text-transform: uppercase;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-page .badge.badge-warning,
    .sx-duty-page .badge.badge-warning { background:#ffc107!important; color:#000!important; -webkit-text-fill-color:#000!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-page .badge.badge-info,
    .sx-duty-page .badge.badge-info { background:#0dcaf0!important; color:#000!important; -webkit-text-fill-color:#000!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-page .badge.badge-secondary,
    .sx-duty-page .badge.badge-secondary { background:#6c757d!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-page .badge.badge-success,
    .sx-duty-page .badge.badge-success { background:#198754!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }
    .sx-duty-page .sx-week-badge,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-page .sx-week-badge {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        font-weight: 800;
        font-size: 0.75rem;
        letter-spacing: 0.04em;
        border-radius: 0;
        background: #f8f9fa !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        border: 1px solid #f0e4e4;
    }
    .sx-duty-page .sx-week-badge.is-active,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-page .sx-week-badge.is-active {
        background: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
        border-color: #940000;
    }
    .swal2-container { z-index: 30000 !important; }
    .sx-duty-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-duty-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-duty-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-duty-modal .modal-content > form {
        display: flex !important; flex-direction: column; flex: 1 1 auto;
        min-height: 0; overflow: hidden; margin: 0;
    }
    .sx-duty-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-duty-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-duty-modal .modal-title {
        background: transparent !important; color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-duty-modal .modal-header .close, .sx-duty-modal .btn-close {
        color: #000 !important; opacity: 1; margin-left: auto;
    }
    .sx-duty-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        max-height: calc(100vh - 11rem); background: #fcfcfc !important;
        color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-duty-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-duty-modal .btn-secondary, .sx-duty-modal .btn-light {
        background: #fff !important; border: 1px solid #ddd !important;
        color: #000 !important; border-radius: 0 !important; font-weight: 700;
    }

</style>
@endpush

@section('content')
@php
    $weekCount = $duties->groupBy(function ($item) {
        return $item->start_date . '_' . $item->end_date;
    })->count();
@endphp
<div class="sx-duty-page">
    <div class="sx-duty-toolbar">
        <div class="sx-duty-toolbar-row">
            <div>
                <h2 class="section-title" id="sxDutyTitle">Teacher on Duties in <u>{{ $monthTitle }}</u></h2>
                <p class="section-hint">Monitor and manage weekly academic responsibilities.</p>
            </div>
            <div class="sx-duty-btns">
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAssignModal">
                    <i class="fa fa-plus"></i> Assign Teacher Duties
                </button>
                <button type="button" class="btn btn-dark btn-sm" id="downloadPdf" style="border-radius:0;font-weight:700;">
                    <i class="fa fa-file-pdf-o"></i> Download PDF
                </button>
            </div>
        </div>
    </div>

    <div class="sx-duty-stats">
        <div class="sx-duty-stat">
            <span class="stat-label">Current Month Assignments</span>
            <p class="stat-value" id="sxDutyWeekCount">{{ $weekCount }} Weeks</p>
        </div>
        <div class="sx-duty-stat">
            <span class="stat-label">Sent Reports (Sidebar Badge)</span>
            <p class="stat-value" style="color:{{ ($pendingSentReports->count() ?? 0) > 0 ? '#940000' : '#198754' }};">
                {{ $pendingSentReports->count() ?? 0 }}
            </p>
        </div>
    </div>

    @if(($pendingSentReports->count() ?? 0) > 0)
    <div class="sx-duty-panel">
        <div class="sx-duty-panel-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <strong style="color:#940000;"><i class="fa fa-exclamation-triangle"></i> Pending Sent Reports</strong>
                    <div class="small text-muted">These keep the Duties Book badge. Approve (View &amp; Sign) or Delete to clear.</div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Teacher</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingSentReports as $rep)
                            @php $dateStr = \Carbon\Carbon::parse($rep->report_date)->format('Y-m-d'); @endphp
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($rep->report_date)->format('d M Y') }}</td>
                                <td>
                                    @if($rep->teacher)
                                        {{ $rep->teacher->first_name }} {{ $rep->teacher->last_name }}
                                    @else
                                        #{{ $rep->teacherID }}
                                    @endif
                                </td>
                                <td><span class="badge" style="background:#940000;color:#fff;border-radius:0;">Sent</span></td>
                                <td class="text-end">
                                    <button class="btn btn-xs btn-primary view-sign-report"
                                            data-id="{{ $rep->reportID }}"
                                            data-date="{{ $dateStr }}">
                                        <i class="fa fa-pencil"></i> View &amp; Sign
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-danger delete-duty-report"
                                            data-id="{{ $rep->reportID }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <div class="sx-duty-panel">
        <div class="sx-duty-panel-body">
            <form id="filterForm" class="row g-2 align-items-end mb-3">
                <div class="col-md-4">
                    <label class="small fw-bold text-uppercase" style="letter-spacing:.04em;">From Date</label>
                    <input type="date" name="from_date" id="filter_from" class="form-control" value="{{ $fromDate }}">
                </div>
                <div class="col-md-4">
                    <label class="small fw-bold text-uppercase" style="letter-spacing:.04em;">To Date</label>
                    <input type="date" name="to_date" id="filter_to" class="form-control" value="{{ $toDate }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <button type="button" id="resetFilters" class="btn btn-outline-secondary w-100" style="border-radius:0;font-weight:700;">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Week</th>
                            <th>Teacher(s)</th>
                            <th>Dates</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="dutiesTableBody">
                        @include('Admin.teacher_duties.table_body')
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Assign Duty Modal -->
<div class="modal fade sx-duty-modal" id="assignDutyModal" tabindex="-1" role="dialog" aria-labelledby="assignDutyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Duties Book</div>
                    <h5 class="modal-title" id="assignDutyModalLabel">Assign Teacher Duties</h5>
                    <p class="small mb-0" style="color:#000;">Configure weekly academic responsibilities for staff members.</p>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="dutyForm">
                @csrf
                <div class="modal-body">
                    
                    @if($lastDutyEndDate)
                    <div class="card bg-light mb-3" id="continuityPrompt">
                        <div class="card-body">
                            <h6 class="card-title">Continuity Check</h6>
                            <p class="mb-2">Your last duty roster ended on <strong>{{ \Carbon\Carbon::parse($lastDutyEndDate)->format('d M Y') }}</strong>.</p>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons" data-bs-toggle="buttons">
                                <label class="btn btn-outline-primary active" id="btnContinue">
                                    <input type="radio" name="options" id="optContinue" autocomplete="off" checked> Continue Assignment
                                </label>
                                <label class="btn btn-outline-secondary" id="btnNewDate">
                                    <input type="radio" name="options" id="optNewDate" autocomplete="off"> Pick New Start Date
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group" id="startDateGroup">
                        <label for="start_date" class="form-control-label">Starting Date of Time Table <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="start_date" class="form-control" required @if($lastDutyEndDate) readonly value="{{ \Carbon\Carbon::parse($lastDutyEndDate)->addDay()->format('Y-m-d') }}" @endif>
                        <small class="form-text text-muted">Holidays will be automatically skipped based on school calendar.</small>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Weekly Schedule Assignment</h6>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-week-btn">
                            <i class="fa fa-plus"></i> Add Next Week
                        </button>
                    </div>

                    <div id="weeks-container">
                        <!-- Dynamic week rows will be appended here -->
                        <div class="text-center text-muted py-5" id="no-weeks-msg">Click "Add Next Week" to begin assigning teachers.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btnSaveRoster">Save Roster & Send SMS</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Template for Teachers Select (Hidden) -->
<div id="teacher-select-template" style="display:none;">
    <div class="teacher-row d-flex mb-2 align-items-center">
        <div style="flex-grow: 1;">
            <select class="form-control" required>
                <option value="">Select Teacher...</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="ml-2">
            <button type="button" class="btn btn-outline-danger btn-sm remove-teacher-btn" title="Remove this teacher"><i class="fa fa-times"></i></button>
        </div>
    </div>
</div>

@include('partials.duty_report_modal', ['classes' => $classes])
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

<script>
(function () {
    if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
    var $ = jQuery;
    if (!($.fn.modal && $.fn.modal._sxShim)) {
        $.fn.modal = function (action) {
            return this.each(function () {
                var el = this;
                var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
                if (action && typeof action === 'object') {
                    if (action.show !== false) instance.show();
                } else if (action === 'show') instance.show();
                else if (action === 'hide') instance.hide();
                else if (action === 'toggle') instance.toggle();
                else if (!action) instance.show();
            });
        };
        $.fn.modal._sxShim = true;
    }
    if (!($.fn.collapse && $.fn.collapse._sxShim) && bootstrap.Collapse) {
        $.fn.collapse = function (action) {
            return this.each(function () {
                var el = this;
                var instance = bootstrap.Collapse.getInstance(el) || new bootstrap.Collapse(el, { toggle: false });
                if (action === 'show') instance.show();
                else if (action === 'hide') instance.hide();
                else if (action === 'toggle') instance.toggle();
            });
        };
        $.fn.collapse._sxShim = true;
    }
})();
</script>
<script>
    jQuery(document).ready(function($) {
        let signaturePad;
        const canvas = document.getElementById('signature-pad');

        if (canvas && typeof SignaturePad !== 'undefined') {
            signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgb(255, 255, 255)',
                penColor: 'rgb(0, 0, 128)'
            });

            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear();
            }

            window.onresize = resizeCanvas;
            $('#dutyReportModal').on('shown.bs.modal', function() {
                resizeCanvas();
            });

            $('#clear-signature').click(function() {
                signaturePad.clear();
            });
        }
        
        let lastEndDate = "{{ $lastDutyEndDate }}";


        $('#btnContinue').click(function() {
            $('#start_date').prop('readonly', true).val(moment(lastEndDate).add(1, 'days').format('YYYY-MM-DD'));
            updateAllWeekIndices();
        });

        $('#btnNewDate').click(function() {
            $('#start_date').prop('readonly', false);
            updateAllWeekIndices();
        });

        $('#start_date').on('change', function() {
            updateAllWeekIndices();
        });

        $('#add-week-btn').click(function() {
            addWeekRow();
        });

        function addWeekRow() {
            let startDate = $('#start_date').val();
            if (!startDate) {
                Swal.fire('Info', "Please select a starting date first.", 'info');
                return;
            }

            $('#no-weeks-msg').hide();

            let rowHtml = `
                <div class="card week-card mb-3" style="border: 1px solid #e0e0e0; background-color: #fafafa;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <strong class="week-title">Week</strong>
                                <span class="badge badge-secondary ml-2 week-dates">Dates</span>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-week-btn" title="Remove Week"><i class="fa fa-trash"></i></button>
                        </div>
                        
                        <div class="week-teachers-list">
                            <!-- Teachers inputs go here -->
                        </div>

                        <button type="button" class="btn btn-sm btn-link pl-0 add-teacher-btn">
                            <i class="fa fa-user-plus"></i> Add Another Teacher
                        </button>
                    </div>
                </div>
            `;

            let $newRow = $(rowHtml);
            $('#weeks-container').append($newRow);
            
            addTeacherInput($newRow);
            updateAllWeekIndices();
        }

        $(document).on('click', '.add-teacher-btn', function() {
            let $weekCard = $(this).closest('.week-card');
            addTeacherInput($weekCard);
            let index = $('#weeks-container .week-card').index($weekCard);
            $weekCard.find('.week-teachers-list .teacher-row:last select').attr('name', 'weeks[' + index + '][teachers][]');
        });

        function addTeacherInput($weekCard) {
            let template = $('#teacher-select-template').html();
            let $teacherList = $weekCard.find('.week-teachers-list');
            $teacherList.append(template);
        }

        $(document).on('click', '.remove-teacher-btn', function() {
            let $list = $(this).closest('.week-teachers-list');
            if ($list.find('.teacher-row').length > 1) {
                $(this).closest('.teacher-row').remove();
            } else {
                Swal.fire('Info', "A week must have at least one teacher.", 'info');
            }
        });

        $(document).on('click', '.remove-week-btn', function() {
            $(this).closest('.week-card').remove();
            if ($('#weeks-container .week-card').length === 0) {
                $('#no-weeks-msg').show();
            }
            updateAllWeekIndices();
        });

        function updateAllWeekIndices() {
            let startDateVal = $('#start_date').val();
            if (!startDateVal) return;
            
            $('#weeks-container .week-card').each(function(index) {
                let startOfThisWeek = moment(startDateVal).add(index, 'weeks');
                let endOfThisWeek = moment(startOfThisWeek).add(6, 'days');
                let dateRangeStr = startOfThisWeek.format('DD/MM/YYYY') + ' - ' + endOfThisWeek.format('DD/MM/YYYY');
                let weekNum = index + 1;

                $(this).find('.week-title').text('Week ' + weekNum);
                $(this).find('.week-dates').text(dateRangeStr);
                $(this).find('select').attr('name', 'weeks[' + index + '][teachers][]');
            });
        }

        // AJAX Form Submission
        $('#dutyForm').on('submit', function(e) {
            e.preventDefault();
            
            if ($('#weeks-container .week-card').length === 0) {
                Swal.fire('Warning', "Please add at least one week.", 'warning');
                return;
            }

            Swal.fire({
                title: 'Saving Roster...',
                text: 'Please wait while we process the assignments and notify teachers via SMS.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            let $btn = $('#btnSaveRoster');
            $btn.prop('disabled', true).text('Saving...');
            
            $.ajax({
                url: "{{ route('admin.teacher_duties.store') }}",
                method: "POST",
                data: $(this).serialize(),
                timeout: 60000, 
                success: function(response) {
                    if (response.success) {
                        $('#assignDutyModal').modal('hide');
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            timer: 2500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Error occurred', 'error');
                        $btn.prop('disabled', false).text('Save Roster & Send SMS');
                    }
                },
                error: function(xhr, status, error) {
                    let msg = xhr.responseJSON ? xhr.responseJSON.message : (status === 'timeout' ? 'Request timed out. The SMS might be taking too long, but the roster might have been saved. Please refresh.' : 'Server error');
                    Swal.fire('Error', msg, 'error');
                    $btn.prop('disabled', false).text('Save Roster & Send SMS');
                }
            });
        });

        // EDIT FUNCTIONALITY
        $(document).on('click', '.edit-duty', function(e) {
            e.preventDefault();
            const startDate = $(this).data('start');
            const teacherIds = $(this).data('teachers'); 

            $('#dutyForm')[0].reset();
            $('#assignDutyModalLabel').text('Update Teacher Duty');
            $('#weeks-container').empty();
            $('#no-weeks-msg').hide();
            $('#continuityPrompt').hide(); 
            $('#add-week-btn').hide(); 
            
            $('#start_date').val(startDate).attr('readonly', true);
            
            addWeekRow(); // Using the correct function name
            const $firstWeek = $('#weeks-container .week-card').first();
            $firstWeek.find('.week-title').text('Editing Week (' + startDate + ')');
            $firstWeek.find('.remove-week-btn').hide(); 
            
            const $teacherList = $firstWeek.find('.week-teachers-list');
            $teacherList.empty(); // Clear default one added by addWeekRow
            
            if(Array.isArray(teacherIds)) {
                teacherIds.forEach(id => {
                    let template = $('#teacher-select-template').html();
                    let $row = $(template);
                    $row.find('select').attr('name', 'weeks[0][teachers][]').val(id);
                    $teacherList.append($row);
                });
            }

            $('#assignDutyModal').modal('show');
        });

        // DELETE FUNCTIONALITY
        $(document).on('click', '.delete-duty', function(e) {
            e.preventDefault();
            const startDate = $(this).data('start');
            const endDate = $(this).data('end');

            Swal.fire({
                title: 'Are you sure?',
                text: `Delete duties for the week starting ${startDate}? Unfinished Sent/Draft reports in that week will also be removed.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                cancelButtonColor: '#2f2f2f',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    $.ajax({
                        url: "{{ route('admin.teacher_duties.destroy') }}",
                        method: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}",
                            start_date: startDate,
                            end_date: endDate
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Deleted!', response.message, 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Error', response.message || 'Error occurred', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Failed to delete record.', 'error');
                        }
                    });
                }
            });
        });

        // DELETE individual Sent/Draft duty report (clears sidebar badge)
        $(document).on('click', '.delete-duty-report', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const reportID = $(this).data('id');

            Swal.fire({
                title: 'Delete this report?',
                text: 'This removes the Sent/Draft duty report and lowers the Duties Book badge.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                cancelButtonColor: '#2f2f2f',
                confirmButtonText: 'Yes, delete'
            }).then((result) => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ route('admin.teacher_duties.report.destroy') }}",
                    method: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}",
                        reportID: reportID
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', response.message || 'Error occurred', 'error');
                        }
                    },
                    error: function(xhr) {
                        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete report.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });
        });

        // Open Modal for New Assignment
        $('#openAssignModal').click(function() {
            $('#assignDutyModalLabel').text('Assign Teacher Duties');
            $('#dutyForm')[0].reset();
            $('#weeks-container').empty();
            $('#no-weeks-msg').show();
            $('#continuityPrompt').show(); 
            $('#add-week-btn').show();
            
            // Re-apply the initial date if it was set
            @if($lastDutyEndDate)
                $('#start_date').val(moment(lastEndDate).add(1, 'days').format('YYYY-MM-DD')).attr('readonly', true);
                $('#optContinue').parent().addClass('active').find('input').prop('checked', true);
                $('#optNewDate').parent().removeClass('active').find('input').prop('checked', false);
            @else
                $('#start_date').val('').attr('readonly', false);
            @endif

            $('#assignDutyModal').modal('show');
        });

        // FILTERING FUNCTIONALITY
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            const fromDate = $('#filter_from').val();
            const toDate = $('#filter_to').val();

            if (!fromDate || !toDate) {
                alert("Please select both dates.");
                return;
            }

            let $btn = $(this).find('button[type="submit"]');
            let originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Filtering...');

            // AJAX refresh table body and header
            $.ajax({
                url: "{{ route('admin.teacher_duties') }}",
                data: { from_date: fromDate, to_date: toDate },
                success: function(response) {
                    $('#dutiesTableBody').html(response.html);
                    
                    // Update Page Headers
                    if (response.title) {
                        $('#sxDutyTitle').html(response.title);
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to retrieve filtered data.', 'error');
                },
                complete: function() {
                    $btn.prop('disabled', false).html(originalText);
                }
            });
        });

        $('#resetFilters').click(function() {
            // Reload page to reset to current month
            window.location.href = "{{ route('admin.teacher_duties') }}";
        });

        $('#downloadPdf').click(function() {
            const fromDate = $('#filter_from').val();
            const toDate = $('#filter_to').val();
            
            if (!fromDate || !toDate) {
                Swal.fire('Info', "Please select date range for export.", 'info');
                return;
            }

            let $btn = $(this);
            let originalText = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Generating PDF...');

            // Fetch PDF via AJAX to show loading state
            fetch("{{ route('admin.teacher_duties.export_pdf') }}?from_date=" + fromDate + "&to_date=" + toDate)
                .then(response => {
                    if(!response.ok) throw new Error('Network response was not ok');
                    return response.blob();
                })
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = 'Teacher_Duty_Roster_' + fromDate + '_to_' + toDate + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                })
                .catch(error => {
                    console.error('Download error:', error);
                    Swal.fire('Error', 'Failed to generate PDF. Please try again.', 'error');
                })
                .finally(() => {
                    $btn.prop('disabled', false).html(originalText);
                });
        });
        // Duty Book Row Expansion Icon Toggle
        $(document).on('click', '.expandable-row', function() {
            $(this).find('.transition-icon').toggleClass('fa-chevron-right fa-chevron-down');
        });

        // Event for auto-calculating totals in the modal table (copied from teacher side)
        $(document).on('input', '#attendance_table input', function() {
            let $row = $(this).closest('tr');
            const categories = ['.reg', '.pres', '.shift', '.new', '.abs', '.perm', '.sick'];
            categories.forEach(cat => {
                let b = parseInt($row.find(cat + '-b').val()) || 0;
                let g = parseInt($row.find(cat + '-g').val()) || 0;
                $row.find(cat + '-t').val(b + g);
            });
            calculateModalFooterTotals();
        });

        function calculateModalFooterTotals() {
            const columns = ['.reg-b', '.reg-g', '.reg-t', '.pres-b', '.pres-g', '.pres-t', '.shift-b', '.shift-g', '.shift-t', '.new-b', '.new-g', '.new-t', '.abs-b', '.abs-g', '.abs-t', '.perm-b', '.perm-g', '.perm-t', '.sick-b', '.sick-g', '.sick-t'];
            columns.forEach((selector, index) => {
                let sum = 0;
                $('#dutyReportModal ' + selector).each(function() {
                    sum += parseInt($(this).val()) || 0;
                });
                $('#dutyReportModal #total-' + index).text(sum);
            });
        }

        // View & Sign Report Action
        $(document).on('click', '.view-sign-report, .view-report-admin', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const $btn = $(this);
            const reportID = $btn.data('id');
            const date = $btn.data('date');
            const isSigning = $btn.hasClass('view-sign-report');

            try {
                // Initialize Modal State
                $('#dutyReportModal').modal('show');
                $('#dailyDutyForm')[0].reset();
                $('#reportID').val(reportID || '');
                $('#report_date').val(date || '');
                
                if (typeof moment !== 'undefined' && date) {
                    $('#display_date').text(moment(date).format('DD/MM/YYYY'));
                    $('#display_day').text(moment(date).format('dddd').toUpperCase());
                }

                $('#dailyDutyForm input, #dailyDutyForm textarea').prop('readonly', true);
                $('#saveDraft, #saveAndSend, #syncFromAttendance').hide();
                $('#downloadReportPdf').show();
                
                // Show admin feedback section for both viewing and signing
                $('#adminFeedbackSection').show();
                
                if (isSigning) {
                    $('#approvalPrompt').show();
                    $('#signedDisplayArea').hide();
                    $('#btnApproveReport').show();
                } else {
                    $('#approvalPrompt').hide();
                    $('#signedDisplayArea').show();
                    $('#btnApproveReport').hide();
                }

                // Load Data
                $.get("{{ route('teacher.duty_book.report') }}", { 
                    date: date,
                    reportID: reportID
                }, function(response) {
                    if (response.success && response.report) {
                        const report = response.report;
                        $('#display_teacher_name').text(report.teacher_name || '---');
                        $('input[name="attendance_percentage"]').val(report.attendance_percentage);
                        $('input[name="school_environment"]').val(report.school_environment);
                        $('input[name="pupils_cleanliness"]').val(report.pupils_cleanliness);
                        $('textarea[name="teachers_attendance"]').val(report.teachers_attendance);
                        $('input[name="timetable_status"]').val(report.timetable_status);
                        $('input[name="outside_activities"]').val(report.outside_activities);
                        $('input[name="special_events"]').val(report.special_events);
                        $('textarea[name="teacher_comments"]').val(report.teacher_comments);
                        
                        // Populate Signed Display Area if already approved
                        if (report.status === 'Approved') {
                            $('#approvalPrompt').hide();
                            $('#signedDisplayArea').show();
                            $('#admin_comments_display').text(report.admin_comments || 'No comments left.');
                            $('#signed_by_display').text(report.signed_by || '---');
                            
                            if (report.signature_image) {
                                $('#signature-image-preview').attr('src', report.signature_image);
                                $('#view-only-signature').show();
                            } else {
                                $('#view-only-signature').show(); // Still show for name
                                $('#signature-image-preview').hide();
                            }

                            if (report.signed_at) {
                                $('#signedAtDate').text(moment(report.signed_at).format('DD/MM/YYYY HH:mm'));
                                $('#signedAtDisplay').show();
                            }
                        }

                        if (report.attendance_data) {
                            let data = typeof report.attendance_data === 'string' ? JSON.parse(report.attendance_data) : report.attendance_data;
                            $('.class-row').each(function() {
                                let cid = $(this).data('class-id');
                                if (data[cid]) {
                                    $(this).find('.reg-b').val(data[cid].reg_b);
                                    $(this).find('.reg-g').val(data[cid].reg_g);
                                    $(this).find('.pres-b').val(data[cid].pres_b);
                                    $(this).find('.pres-g').val(data[cid].pres_g);
                                    $(this).find('.shift-b').val(data[cid].shift_b || 0);
                                    $(this).find('.shift-g').val(data[cid].shift_g || 0);
                                    $(this).find('.new-b').val(data[cid].new_b || 0);
                                    $(this).find('.new-g').val(data[cid].new_g || 0);
                                    $(this).find('.abs-b').val(data[cid].abs_b || 0);
                                    $(this).find('.abs-g').val(data[cid].abs_g || 0);
                                    $(this).find('.perm-b').val(data[cid].perm_b || 0);
                                    $(this).find('.perm-g').val(data[cid].perm_g || 0);
                                    $(this).find('.sick-b').val(data[cid].sick_b || 0);
                                    $(this).find('.sick-g').val(data[cid].sick_g || 0);
                                }
                            });
                            refreshModalTableTotals();
                        }
                    }
                }).fail(function() {
                    Swal.fire('Error', 'Server connection failed.', 'error');
                });
            } catch (err) {
                console.error('Error in View/Sign handler:', err);
                alert("An error occurred while opening the report.");
            }
        });

        // Admin Approval/Sign logic (AUTO-SIGN)
        $('#btnApproveReport').click(function() {
            const reportID = $('#reportID').val();

            Swal.fire({
                title: 'Approving Report...',
                text: 'Wait as we apply digital credentials.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.post("{{ route('admin.duty_book.approve') }}", {
                _token: "{{ csrf_token() }}",
                reportID: reportID
            }, function(response) {
                Swal.fire({ title: 'Approved!', text: response.message, icon: 'success', timer: 2000, showConfirmButton: false })
                .then(() => { location.reload(); });
            }).fail(function(err) {
                Swal.fire('Error', 'Failed to approve report.', 'error');
            });
        });

        // Download PDF Handler (Individual Report) using AJAX
        $('#downloadReportPdf').click(function() {
            const date = $('#report_date').val();
            const reportID = $('#reportID').val();
            const $btn = $(this);
            const originalHtml = $btn.html();
            
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Generating PDF...');

            fetch("{{ route('teacher.duty_book.export_report') }}?date=" + date + "&reportID=" + reportID)
                .then(response => {
                    if(!response.ok) throw new Error('Network response was not ok');
                    return response.blob();
                })
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = 'Daily_Duty_Report_' + date + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    Swal.fire({
                        title: 'Downloaded',
                        text: 'Report generated successfully.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                })
                .catch(error => {
                    console.error('Download error:', error);
                    showAlert('danger', 'Failed to generate PDF. Please try again.');
                })
                .finally(() => {
                    $btn.prop('disabled', false).html(originalHtml);
                });
        });

        // Attendance Table Calculation Logic
        $(document).on('input', '#attendance_table input', function() {
            let $row = $(this).closest('tr');
            const categories = ['.reg', '.pres', '.shift', '.new', '.abs', '.perm', '.sick'];
            categories.forEach(cat => {
                let b = parseInt($row.find(cat + '-b').val()) || 0;
                let g = parseInt($row.find(cat + '-g').val()) || 0;
                $row.find(cat + '-t').val(b + g);
            });
            calculateModalFooterTotals();
        });

        function calculateModalFooterTotals() {
            const columns = [
                '.reg-b', '.reg-g', '.reg-t',
                '.pres-b', '.pres-g', '.pres-t',
                '.shift-b', '.shift-g', '.shift-t',
                '.new-b', '.new-g', '.new-t',
                '.abs-b', '.abs-g', '.abs-t',
                '.perm-b', '.perm-g', '.perm-t',
                '.sick-b', '.sick-g', '.sick-t'
            ];

            columns.forEach((selector, index) => {
                let sum = 0;
                $(selector).each(function() {
                    sum += parseInt($(this).val()) || 0;
                });
                $('#total-' + index).text(sum);
            });

            let totalPres = parseInt($('#total-5').text()) || 0;
            let totalReg = parseInt($('#total-2').text()) || 0;
            if (totalReg > 0) {
                let perc = (totalPres / totalReg) * 100;
                $('#attendance_percentage').val(perc.toFixed(2));
            }
        }

        function refreshModalTableTotals() {
            $('.class-row').each(function() {
                let $row = $(this);
                const categories = ['.reg', '.pres', '.shift', '.new', '.abs', '.perm', '.sick'];
                categories.forEach(cat => {
                    let b = parseInt($row.find(cat + '-b').val()) || 0;
                    let g = parseInt($row.find(cat + '-g').val()) || 0;
                    $row.find(cat + '-t').val(b + g);
                });
            });
            calculateModalFooterTotals();
        }


        function showAlert(type, message) {
            let html = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
            $('#alertPlaceholder').html(html);
        }
    });
</script>
@endpush
