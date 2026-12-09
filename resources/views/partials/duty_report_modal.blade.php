<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<style>
    #dutyReportModal {
        --maroon: #940000;
        --line: #e8e0e0;
        --soft: #faf7f7;
        --muted: #666;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    #dutyReportModal .modal-dialog { max-width: min(1180px, 96vw); }
    @media (min-width: 1200px) {
        #dutyReportModal .modal-xl { max-width: 95% !important; }
    }
    #dutyReportModal .modal-content {
        border: 1px solid var(--line) !important;
        border-radius: 0 !important;
        box-shadow: 0 18px 48px rgba(80,0,0,.16) !important;
        overflow: hidden;
    }
    #dutyReportModal .sx-duty-head {
        background: linear-gradient(180deg, #fff8f8, #fff);
        border-bottom: 1px solid var(--line);
        border-top: 4px solid var(--maroon);
        padding: 1rem 1.25rem;
    }
    #dutyReportModal .sx-duty-head .modal-title {
        color: var(--maroon);
        font-weight: 800;
        font-size: 1.05rem;
        letter-spacing: .03em;
        margin: 0;
    }
    #dutyReportModal .sx-duty-head .sx-duty-sub {
        color: var(--muted);
        font-size: .8rem;
        font-weight: 600;
        margin: .2rem 0 0;
    }
    #dutyReportModal .sx-duty-meta {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .65rem;
        margin-top: .9rem;
    }
    @media (max-width: 767.98px) {
        #dutyReportModal .sx-duty-meta { grid-template-columns: 1fr; }
    }
    #dutyReportModal .sx-duty-chip {
        background: #fff;
        border: 1px solid var(--line);
        border-left: 3px solid var(--maroon);
        padding: .55rem .75rem;
        min-height: 58px;
    }
    #dutyReportModal .sx-duty-chip span {
        display: block;
        font-size: .65rem;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: .15rem;
    }
    #dutyReportModal .sx-duty-chip strong {
        color: var(--maroon);
        font-size: .92rem;
        font-weight: 800;
        word-break: break-word;
    }
    #dutyReportModal .modal-body {
        background: var(--soft);
        padding: 1rem 1.15rem 1.25rem;
        max-height: calc(100vh - 210px);
        overflow-y: auto;
    }
    #dutyReportModal .sx-duty-section {
        background: #fff;
        border: 1px solid var(--line);
        border-top: 3px solid var(--maroon);
        margin-bottom: 1rem;
        box-shadow: 0 1px 4px rgba(80,0,0,.04);
    }
    #dutyReportModal .sx-duty-section-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: .75rem;
        padding: .85rem 1rem;
        background: linear-gradient(180deg, #fff, var(--soft));
        border-bottom: 1px solid var(--line);
    }
    #dutyReportModal .sx-duty-section-head h6 {
        margin: 0;
        color: var(--maroon);
        font-weight: 800;
        font-size: .88rem;
    }
    #dutyReportModal .sx-duty-section-head p {
        margin: .2rem 0 0;
        color: var(--muted);
        font-size: .75rem;
        font-weight: 600;
    }
    #dutyReportModal .sx-duty-section-body { padding: 1rem; }
    #dutyReportModal .sx-duty-section-body.is-flush { padding: 0; }

    #dutyReportModal .sx-att-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: .85rem 1rem;
        background: linear-gradient(135deg, #f1faf2, #fff);
        border: 1px solid #d7eadb;
        margin-bottom: .9rem;
    }
    #dutyReportModal .sx-att-hero .sx-att-label {
        font-size: .7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #2e7d32;
        margin-bottom: .2rem;
    }
    #dutyReportModal .sx-att-hero .input-group {
        max-width: 160px;
    }
    #dutyReportModal #attendance_percentage {
        background: #e8f5e9 !important;
        color: #1b5e20 !important;
        font-weight: 800;
        font-size: 1.05rem;
        border-color: #c8e6c9;
        min-height: 42px;
        border-radius: 0 !important;
    }
    #dutyReportModal .sx-att-hero .input-group-text {
        background: #2e7d32;
        color: #fff;
        border: 0;
        border-radius: 0 !important;
        font-weight: 800;
    }

    #dutyReportModal .sx-ep-table-wrap {
        border: 1px solid var(--line);
        overflow: auto;
        background: #fff;
        max-height: 340px;
    }
    #dutyReportModal #attendance_table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        min-width: 980px;
    }
    #dutyReportModal #attendance_table thead th {
        background: linear-gradient(180deg, #f7f2f2, #f1eaea);
        color: #333;
        font-size: .65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .03em;
        padding: .55rem .4rem;
        border: 1px solid #eadfdf;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 2;
    }
    #dutyReportModal #attendance_table thead tr:first-child th:first-child,
    #dutyReportModal #attendance_table tbody td:first-child,
    #dutyReportModal #attendance_table tfoot td:first-child {
        position: sticky;
        left: 0;
        z-index: 3;
        background: #faf7f7;
        min-width: 88px;
    }
    #dutyReportModal #attendance_table thead tr:first-child th:first-child { z-index: 4; }
    #dutyReportModal #attendance_table td {
        padding: .28rem;
        border: 1px solid #f0e8e8;
        vertical-align: middle;
        background: #fff;
    }
    #dutyReportModal #attendance_table tbody tr:hover td { background: #fffafa; }
    #dutyReportModal #attendance_table tbody tr:hover td:first-child { background: #fff5f5; }
    #dutyReportModal #attendance_table input.form-control-sm {
        min-width: 46px;
        text-align: center;
        font-weight: 700;
        font-size: .78rem;
        border-radius: 0 !important;
        border-color: #e0d5d5;
        padding: .25rem .2rem;
    }
    #dutyReportModal #attendance_table tfoot td {
        background: #f7f2f2;
        font-weight: 800;
        font-size: .78rem;
        color: #333;
        text-align: center;
        padding: .5rem .35rem;
    }

    #dutyReportModal .sx-obs-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .85rem 1rem;
    }
    @media (max-width: 767.98px) {
        #dutyReportModal .sx-obs-grid { grid-template-columns: 1fr; }
    }
    #dutyReportModal .sx-obs-field { margin: 0; }
    #dutyReportModal .sx-obs-field.is-wide { grid-column: 1 / -1; }
    #dutyReportModal .sx-obs-field label,
    #dutyReportModal .form-label,
    #dutyReportModal .font-weight-bold.sx-obs-label {
        display: block;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #666;
        margin-bottom: .35rem;
    }
    #dutyReportModal .form-control,
    #dutyReportModal .form-select,
    #dutyReportModal textarea.form-control {
        border-radius: 0 !important;
        border-color: #d4caca;
        min-height: 42px;
        font-weight: 600;
        color: #111;
        background: #fff;
    }
    #dutyReportModal textarea.form-control { min-height: 78px; }
    #dutyReportModal .form-control:focus,
    #dutyReportModal textarea.form-control:focus {
        border-color: var(--maroon);
        box-shadow: 0 0 0 .15rem rgba(148,0,0,.12);
    }

    #dutyReportModal .table thead th {
        font-size: .7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #333;
        background: #f7f2f2;
        border-color: var(--line);
        white-space: nowrap;
    }
    #dutyReportModal .btn {
        border-radius: 0 !important;
        font-weight: 700;
        min-height: 40px;
    }
    #dutyReportModal .btn-primary,
    #dutyReportModal .btn-primary:hover,
    #dutyReportModal .btn-primary:focus {
        background: linear-gradient(180deg, #a80000, #940000 55%, #7f0000) !important;
        border-color: #7a0000 !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(148,0,0,.18);
    }
    #dutyReportModal .btn-outline-maroon {
        background: #fff;
        border: 1px solid var(--maroon);
        color: var(--maroon);
    }
    #dutyReportModal .btn-outline-maroon:hover {
        background: #fff5f5;
        color: #7a0000;
    }
    #dutyReportModal .modal-footer {
        background: #fff;
        border-top: 1px solid var(--line);
        padding: .85rem 1.15rem;
        gap: .5rem;
        flex-wrap: wrap;
    }
    #dutyReportModal .modal-footer .sx-footer-left,
    #dutyReportModal .modal-footer .sx-footer-right {
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
        align-items: center;
    }
    #dutyReportModal .mr-1 { margin-right: .25rem !important; }
    #dutyReportModal .mr-2 { margin-right: .5rem !important; }
    #dutyReportModal .text-right { text-align: right !important; }
    #dutyReportModal .font-weight-bold { font-weight: 700 !important; }
    #dutyReportModal .form-group { margin-bottom: 1rem; }
    #dutyReportModal .input-group-append { display: flex; }
    #dutyReportModal .modal-header .btn-close,
    #dutyReportModal .sx-duty-head .btn-close { opacity: .75; }

    /* Dark */
    html[data-sx-theme="dark"] #dutyReportModal,
    html[data-bs-theme="dark"] #dutyReportModal {
        --line: #3a2a2e;
        --soft: #1c1417;
        --muted: #d7c4c8;
    }
    html[data-sx-theme="dark"] #dutyReportModal .modal-content,
    html[data-bs-theme="dark"] #dutyReportModal .modal-content,
    html[data-sx-theme="dark"] #dutyReportModal .sx-duty-section,
    html[data-bs-theme="dark"] #dutyReportModal .sx-duty-section,
    html[data-sx-theme="dark"] #dutyReportModal .sx-duty-chip,
    html[data-bs-theme="dark"] #dutyReportModal .sx-duty-chip,
    html[data-sx-theme="dark"] #dutyReportModal .modal-footer,
    html[data-bs-theme="dark"] #dutyReportModal .modal-footer {
        background: #24181c !important;
        border-color: #3a2a2e !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] #dutyReportModal .sx-duty-head,
    html[data-bs-theme="dark"] #dutyReportModal .sx-duty-head,
    html[data-sx-theme="dark"] #dutyReportModal .sx-duty-section-head,
    html[data-bs-theme="dark"] #dutyReportModal .sx-duty-section-head,
    html[data-sx-theme="dark"] #dutyReportModal .modal-body,
    html[data-bs-theme="dark"] #dutyReportModal .modal-body {
        background: #1c1417 !important;
        border-color: #3a2a2e !important;
    }
    html[data-sx-theme="dark"] #dutyReportModal .sx-duty-head .modal-title,
    html[data-bs-theme="dark"] #dutyReportModal .sx-duty-head .modal-title,
    html[data-sx-theme="dark"] #dutyReportModal .sx-duty-section-head h6,
    html[data-bs-theme="dark"] #dutyReportModal .sx-duty-section-head h6,
    html[data-sx-theme="dark"] #dutyReportModal .sx-duty-chip strong,
    html[data-bs-theme="dark"] #dutyReportModal .sx-duty-chip strong,
    html[data-sx-theme="dark"] #dutyReportModal .sx-obs-field label,
    html[data-bs-theme="dark"] #dutyReportModal .sx-obs-field label {
        color: #ffb4b4 !important;
    }
    html[data-sx-theme="dark"] #dutyReportModal .form-control,
    html[data-bs-theme="dark"] #dutyReportModal .form-control,
    html[data-sx-theme="dark"] #dutyReportModal textarea.form-control,
    html[data-bs-theme="dark"] #dutyReportModal textarea.form-control,
    html[data-sx-theme="dark"] #dutyReportModal #attendance_table input,
    html[data-bs-theme="dark"] #dutyReportModal #attendance_table input {
        background: #1c1417 !important;
        border-color: #4a383c !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] #dutyReportModal #attendance_table thead th,
    html[data-bs-theme="dark"] #dutyReportModal #attendance_table thead th,
    html[data-sx-theme="dark"] #dutyReportModal #attendance_table tfoot td,
    html[data-bs-theme="dark"] #dutyReportModal #attendance_table tfoot td,
    html[data-sx-theme="dark"] #dutyReportModal #attendance_table thead tr:first-child th:first-child,
    html[data-bs-theme="dark"] #dutyReportModal #attendance_table thead tr:first-child th:first-child,
    html[data-sx-theme="dark"] #dutyReportModal #attendance_table tbody td:first-child,
    html[data-bs-theme="dark"] #dutyReportModal #attendance_table tbody td:first-child {
        background: #2a1c20 !important;
        color: #ffb4b4 !important;
        border-color: #3a2a2e !important;
    }
    html[data-sx-theme="dark"] #dutyReportModal #attendance_table td,
    html[data-bs-theme="dark"] #dutyReportModal #attendance_table td {
        background: #24181c !important;
        border-color: #3a2a2e !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] #dutyReportModal .sx-att-hero,
    html[data-bs-theme="dark"] #dutyReportModal .sx-att-hero {
        background: #1a2420 !important;
        border-color: #2d4036 !important;
    }
    html[data-sx-theme="dark"] #dutyReportModal .sx-ep-table-wrap,
    html[data-bs-theme="dark"] #dutyReportModal .sx-ep-table-wrap {
        border-color: #3a2a2e !important;
        background: #24181c !important;
    }
</style>

<div class="modal fade" id="dutyReportModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content border-0">
            <div class="sx-duty-head">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div class="pe-2">
                        <h5 class="modal-title"><i class="fa fa-clipboard me-1"></i> {{ __('teacher.duty.modal_title') }}</h5>
                        <p class="sx-duty-sub">{{ __('teacher.duty.modal_subtitle') }}</p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <span id="modal_status_badge"></span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="{{ __('teacher.close') }}"></button>
                    </div>
                </div>
                <div class="sx-duty-meta">
                    <div class="sx-duty-chip">
                        <span>{{ __('teacher.duty.teacher_on_duty') }}</span>
                        <strong id="display_teacher_name">---</strong>
                    </div>
                    <div class="sx-duty-chip">
                        <span>{{ __('teacher.duty.day_label') }}</span>
                        <strong id="display_day" class="text-uppercase">---</strong>
                    </div>
                    <div class="sx-duty-chip">
                        <span>{{ __('teacher.duty.date_label') }}</span>
                        <strong id="display_date">---</strong>
                    </div>
                </div>
            </div>

            <div class="modal-body">
                <form id="dailyDutyForm">
                    @csrf
                    <input type="hidden" name="report_date" id="report_date">
                    <input type="hidden" name="attendance_data" id="attendance_data">
                    <input type="hidden" name="reportID" id="reportID">

                    {{-- Attendance --}}
                    <div class="sx-duty-section">
                        <div class="sx-duty-section-head">
                            <div>
                                <h6><i class="fa fa-users me-1"></i> {{ __('teacher.duty.section_attendance') }}</h6>
                                <p id="duty_enrollment_scope_note">{{ __('teacher.duty.counts_note_default') }}</p>
                            </div>
                            <button type="button" class="btn btn-outline-maroon btn-sm" id="syncFromAttendance" style="display: none;">
                                <i class="fa fa-refresh"></i> {{ __('teacher.duty.sync_attendance') }}
                            </button>
                        </div>
                        <div class="sx-duty-section-body">
                            <div class="sx-att-hero">
                                <div>
                                    <div class="sx-att-label"><i class="fa fa-calculator me-1"></i> {{ __('teacher.duty.att_pct') }}</div>
                                    <small class="text-muted">{{ __('teacher.duty.att_pct_hint') }}</small>
                                </div>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.01" name="attendance_percentage" id="attendance_percentage" class="form-control" readonly tabindex="-1">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>

                            <p class="small text-muted mb-2 font-weight-bold" id="duty_enrollment_scope_note">
                                <i class="fa fa-info-circle mr-1" style="color: #940000;"></i>
                                {{ __('teacher.duty.counts_note_default') }}
                            </p>

                            <div class="table-responsive sx-ep-table-wrap">
                                <table class="table table-sm table-bordered mb-0 text-center" id="attendance_table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th rowspan="2" class="align-middle">{{ __('teacher.duty.class') }}</th>
                                            <th colspan="3">{{ __('teacher.duty.registered') }}</th>
                                            <th colspan="3">{{ __('teacher.duty.present') }}</th>
                                            <th colspan="3">{{ __('teacher.duty.shifted') }}</th>
                                            <th colspan="3">{{ __('teacher.duty.new_comers') }}</th>
                                            <th colspan="3">{{ __('teacher.duty.absent') }}</th>
                                            <th colspan="3">{{ __('teacher.duty.permission') }}</th>
                                            <th colspan="3">{{ __('teacher.duty.sick') }}</th>
                                        </tr>
                                        <tr>
                                            @for($i=0; $i<7; $i++)
                                                <th>{{ __('teacher.duty.boy') }}</th>
                                                <th>{{ __('teacher.duty.girl') }}</th>
                                                <th>{{ __('teacher.duty.total_short') }}</th>
                                            @endfor
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($classes as $cls)
                                        <tr class="class-row" data-class-id="{{ $cls->classID }}">
                                            <td class="bg-light font-weight-bold text-start px-2">{{ $cls->class_name }}</td>
                                            <td><input type="number" min="0" class="form-control form-control-sm reg-b" value="0"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm reg-g" value="0"></td>
                                            <td><input type="number" class="form-control form-control-sm reg-t" readonly tabindex="-1" value="0" style="background-color: #f8f9fa;"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm pres-b" value="0"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm pres-g" value="0"></td>
                                            <td><input type="number" class="form-control form-control-sm pres-t" readonly tabindex="-1" value="0" style="background-color: #f8f9fa;"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm shift-b" value="0"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm shift-g" value="0"></td>
                                            <td><input type="number" class="form-control form-control-sm shift-t" readonly tabindex="-1" value="0" style="background-color: #f8f9fa;"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm new-b" value="0"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm new-g" value="0"></td>
                                            <td><input type="number" class="form-control form-control-sm new-t" readonly tabindex="-1" value="0" style="background-color: #f8f9fa;"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm abs-b" value="0"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm abs-g" value="0"></td>
                                            <td><input type="number" class="form-control form-control-sm abs-t" readonly tabindex="-1" value="0" style="background-color: #f8f9fa;"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm perm-b" value="0"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm perm-g" value="0"></td>
                                            <td><input type="number" class="form-control form-control-sm perm-t" readonly tabindex="-1" value="0" style="background-color: #f8f9fa;"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm sick-b" value="0"></td>
                                            <td><input type="number" min="0" class="form-control form-control-sm sick-g" value="0"></td>
                                            <td><input type="number" class="form-control form-control-sm sick-t" readonly tabindex="-1" value="0" style="background-color: #f8f9fa;"></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td>{{ __('teacher.duty.total') }}</td>
                                            @for($i=0; $i<21; $i++)
                                                <td id="total-{{ $i }}">0</td>
                                            @endfor
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Observations --}}
                    <div class="sx-duty-section">
                        <div class="sx-duty-section-head">
                            <div>
                                <h6><i class="fa fa-edit me-1"></i> {{ __('teacher.duty.section_observations') }}</h6>
                                <p>{{ __('teacher.duty.section_observations_hint') }}</p>
                            </div>
                        </div>
                        <div class="sx-duty-section-body">
                            <div class="sx-obs-grid">
                                <div class="sx-obs-field">
                                    <label class="sx-obs-label">{{ __('teacher.duty.school_env') }}</label>
                                    <input type="text" name="school_environment" class="form-control" placeholder="{{ __('teacher.duty.school_env_ph') }}">
                                </div>
                                <div class="sx-obs-field">
                                    <label class="sx-obs-label">{{ __('teacher.duty.cleanliness', ['whose' => (isset($school_details) && $school_details->school_type == 'Secondary') ? __('teacher.duty.student_poss') : __('teacher.duty.pupil_poss')]) }}</label>
                                    <input type="text" name="pupils_cleanliness" class="form-control" placeholder="{{ __('teacher.duty.cleanliness_ph') }}">
                                </div>
                                <div class="sx-obs-field">
                                    <label class="sx-obs-label">{{ __('teacher.duty.timetable') }}</label>
                                    <input type="text" name="timetable_status" class="form-control" placeholder="{{ __('teacher.duty.timetable_ph') }}">
                                </div>
                                <div class="sx-obs-field">
                                    <label class="sx-obs-label">{{ __('teacher.duty.outside') }}</label>
                                    <input type="text" name="outside_activities" class="form-control" placeholder="{{ __('teacher.duty.outside_ph') }}">
                                </div>
                                <div class="sx-obs-field">
                                    <label class="sx-obs-label">{{ __('teacher.duty.special') }}</label>
                                    <input type="text" name="special_events" class="form-control">
                                </div>
                                <div class="sx-obs-field">
                                    <label class="sx-obs-label">{{ __('teacher.duty.english') }}</label>
                                    <input type="text" name="english_speaking" class="form-control" placeholder="{{ __('teacher.duty.english_ph') }}">
                                </div>
                                <div class="sx-obs-field is-wide">
                                    <label class="sx-obs-label">{{ __('teacher.duty.meals') }}</label>
                                    <textarea name="meals" class="form-control" rows="2" placeholder="{{ __('teacher.duty.meals_ph') }}"></textarea>
                                </div>
                                <div class="sx-obs-field is-wide">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1 flex-wrap">
                                        <label class="sx-obs-label mb-0">{{ __('teacher.duty.sick_list', ['who' => (isset($school_details) && $school_details->school_type == 'Secondary') ? __('teacher.duty.students') : __('teacher.duty.pupils')]) }}</label>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshSickStudentsBtn" title="{{ __('teacher.duty.sick_refresh') }}">
                                            <i class="fa fa-refresh"></i> {{ __('teacher.duty.sick_refresh') }}
                                        </button>
                                    </div>
                                    <p class="small text-muted mb-1" id="sickStudentsAutoNote">{{ __('teacher.duty.sick_auto_hint') }}</p>
                                    <div class="table-responsive mb-2" id="sickStudentsAutoTableWrap" style="display:none;">
                                        <table class="table table-sm table-bordered mb-0" id="sickStudentsAutoTable">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('teacher.duty.sick_col_name') }}</th>
                                                    <th>{{ __('teacher.duty.sick_col_class') }}</th>
                                                    <th>{{ __('teacher.duty.sick_col_time') }}</th>
                                                    <th>{{ __('teacher.duty.sick_col_condition') }}</th>
                                                    <th>{{ __('teacher.duty.sick_col_source') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                    <textarea name="sick_students_list" class="form-control" rows="3" placeholder="{{ __('teacher.duty.sick_list_ph') }}"></textarea>
                                </div>
                                <div class="sx-obs-field is-wide">
                                    <label class="sx-obs-label">{{ __('teacher.duty.comments') }}</label>
                                    <textarea name="teacher_comments" class="form-control" rows="3" placeholder="{{ __('teacher.duty.comments_ph') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Parent permissions --}}
                    <div class="sx-duty-section" id="dutyParentPermissionsCard">
                        <div class="sx-duty-section-head">
                            <div>
                                <h6><i class="fa fa-file-text-o me-1"></i> {{ __('teacher.duty.parent_perms_title') }}</h6>
                                <p>{{ __('teacher.duty.parent_perms_hint') }}</p>
                            </div>
                        </div>
                        <div class="sx-duty-section-body is-flush">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('teacher.duty.perm_col_student') }}</th>
                                            <th>{{ __('teacher.duty.perm_col_parent') }}</th>
                                            <th>{{ __('teacher.duty.perm_col_class') }}</th>
                                            <th>{{ __('teacher.duty.perm_col_permission') }}</th>
                                            <th>{{ __('teacher.duty.perm_col_status') }}</th>
                                            <th class="text-end">{{ __('teacher.duty.perm_col_action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="dutyParentPermissionsBody">
                                        <tr><td colspan="6" class="text-center text-muted py-4">{{ __('teacher.duty.perm_open_day') }}</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Admin review --}}
                    <div class="sx-duty-section border-warning" id="adminFeedbackSection" style="display: none; border-top-color: #f0ad4e !important;">
                        <div class="sx-duty-section-head">
                            <div>
                                <h6 class="text-warning"><i class="fa fa-gavel me-1"></i> {{ __('teacher.duty.admin_review') }}</h6>
                            </div>
                        </div>
                        <div class="sx-duty-section-body">
                            <div id="approvalPrompt" class="text-center py-2">
                                <p class="mb-1 text-muted">{{ __('teacher.duty.approve_prompt') }}</p>
                                <small class="text-info"><i class="fa fa-info-circle"></i> {{ __('teacher.duty.stamp_hint') }}</small>
                            </div>
                            <div id="signedDisplayArea" style="display: none;">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-6">
                                        <label class="sx-obs-label">{{ __('teacher.duty.admin_comments') }}</label>
                                        <div id="admin_comments_display" class="p-2 border" style="min-height: 50px; font-style: italic; background:#fff;">---</div>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <div id="view-only-signature" style="display: inline-block; text-align: center;">
                                            <img id="signature-image-preview" src="" style="max-height: 80px; max-width: 200px;" alt="">
                                            <div class="mt-1 border-top pt-1">
                                                <span id="signed_by_display" class="font-weight-bold" style="color: #000080;"></span><br>
                                                <small id="signedAtDisplay" class="text-success font-weight-bold">
                                                    <i class="fa fa-check-circle"></i> {{ __('teacher.duty.signed_on') }} <span id="signedAtDate"></span>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer d-flex justify-content-between">
                <div class="sx-footer-left">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" data-dismiss="modal">{{ __('teacher.close') }}</button>
                    <button type="button" class="btn btn-outline-danger" id="downloadReportPdf" style="display: none;">
                        <i class="fa fa-file-pdf-o"></i> {{ __('teacher.duty.download_pdf') }}
                    </button>
                </div>
                <div class="sx-footer-right">
                    <button type="button" class="btn btn-outline-maroon" id="saveDraft">{{ __('teacher.duty.save_draft') }}</button>
                    <button type="button" class="btn btn-primary" id="saveAndSend">{{ __('teacher.duty.send_to_admin') }}</button>
                    <button type="button" class="btn btn-success" id="btnApproveReport" style="display: none;">
                        <i class="fa fa-check-square-o"></i> {{ __('teacher.duty.approve_sign') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function ($) {
    var i18n = window.dutyI18n || @json(__('teacher.duty'));
    i18n.approved = i18n.approved || @json(__('teacher.approved'));
    i18n.pending = i18n.pending || @json(__('teacher.pending'));
    i18n.rejected = i18n.rejected || @json(__('teacher.rejected'));
    i18n.success = i18n.success || @json(__('teacher.duty.success'));
    i18n.error = i18n.error || @json(__('teacher.duty.error'));
    window.dutyI18n = i18n;

    function dutyPermEscape(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    window.loadDutyParentPermissions = function (date) {
        if (!date) {
            return;
        }
        $('#dutyParentPermissionsBody').html('<tr><td colspan="6" class="text-center py-3"><i class="fa fa-spinner fa-spin"></i></td></tr>');
        $.get('{{ route("duty_book.parent_permissions") }}', { date: date }, function (res) {
            var rows = (res && res.permissions) ? res.permissions : [];
            if (!rows.length) {
                $('#dutyParentPermissionsBody').html('<tr><td colspan="6" class="text-center text-muted py-3">' + i18n.perm_none_date + '</td></tr>');
                return;
            }
            var html = '';
            rows.forEach(function (item) {
                var badge = item.status === 'approved'
                    ? '<span class="badge bg-success">' + i18n.approved + '</span>'
                    : (item.status === 'rejected'
                        ? '<span class="badge bg-danger">' + i18n.rejected + '</span>'
                        : '<span class="badge bg-warning text-dark">' + i18n.pending + '</span>');
                var action = '<span class="text-muted small">' + i18n.view_only + '</span>';
                if (item.can_act) {
                    action = '<button type="button" class="btn btn-sm btn-success duty-perm-approve" data-id="' + item.id + '">' + i18n.approve + '</button> '
                        + '<button type="button" class="btn btn-sm btn-outline-danger duty-perm-reject" data-id="' + item.id + '">' + i18n.reject + '</button>';
                }
                html += '<tr>'
                    + '<td>' + dutyPermEscape(item.student_name) + '</td>'
                    + '<td>' + dutyPermEscape(item.parent_name) + '</td>'
                    + '<td>' + dutyPermEscape(item.class_name) + '</td>'
                    + '<td>' + dutyPermEscape(item.reason_type) + '<br><small class="text-muted">' + dutyPermEscape(item.start_date) + ' - ' + dutyPermEscape(item.end_date) + '</small></td>'
                    + '<td>' + badge + '</td>'
                    + '<td class="text-end">' + action + '</td>'
                    + '</tr>';
            });
            $('#dutyParentPermissionsBody').html(html);
        }).fail(function () {
            $('#dutyParentPermissionsBody').html('<tr><td colspan="6" class="text-center text-danger py-3">' + i18n.perm_fail_load + '</td></tr>');
        });
    };

    var dutyPermLastLoad = 0;
    function dutyPermOnShown() {
        var now = Date.now();
        if (now - dutyPermLastLoad < 400) {
            return;
        }
        dutyPermLastLoad = now;
        window.loadDutyParentPermissions($('#report_date').val());
    }
    $('#dutyReportModal').on('shown.bs.modal', dutyPermOnShown);
    var dutyModalEl = document.getElementById('dutyReportModal');
    if (dutyModalEl) {
        dutyModalEl.addEventListener('shown.bs.modal', dutyPermOnShown);
    }

    function sendDutyPermission(url, id, title) {
        Swal.fire({
            title: title,
            input: 'textarea',
            inputPlaceholder: i18n.comments_ph_swal,
            showCancelButton: true,
            confirmButtonColor: '#940000',
            confirmButtonText: i18n.send,
            inputValidator: function (value) {
                if (!value || value.trim().length < 2) {
                    return i18n.need_comments;
                }
            }
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }
            $.post(url, {
                _token: $('#dailyDutyForm input[name="_token"]').val(),
                permissionID: id,
                admin_response: result.value,
                is_student_permission: 1
            }).done(function (res) {
                Swal.fire(i18n.success, (res && res.message) ? res.message : i18n.done_ok, 'success');
                window.loadDutyParentPermissions($('#report_date').val());
            }).fail(function (xhr) {
                var message = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : i18n.fail_generic;
                Swal.fire(i18n.error, message, 'error');
            });
        });
    }

    $(document).on('click', '.duty-perm-approve', function () {
        sendDutyPermission('{{ route("admin.permissions.approve") }}', $(this).data('id'), i18n.approve_perm);
    });
    $(document).on('click', '.duty-perm-reject', function () {
        sendDutyPermission('{{ route("admin.permissions.reject") }}', $(this).data('id'), i18n.reject_perm);
    });
})(jQuery);
</script>
