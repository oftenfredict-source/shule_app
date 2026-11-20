@php
    $bbUserType = Session::get('user_type');
    $bbUserHasManage = app(\App\Services\BlackBookAccessService::class)->currentUserHasManageAccess((int) Session::get('schoolID'));
@endphp
@extends(strtolower((string)$bbUserType) === 'teacher' ? 'layouts.teacher_corp' : 'layouts.admin_corp')
@section('title', 'Report Student Behaviour - ShuleXpert')
@section('page_title', 'Report Student Behaviour')
@section('page_breadcrumb', 'Black Book')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    .sx-bb-page,
    .sx-bb-page .card,
    .sx-bb-page .btn,
    .sx-bb-page .form-control,
    .sx-bb-page .table,
    .sx-bb-modal,
    .sx-bb-modal .btn,
    .sx-bb-modal .form-control {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-bb-page,
    .sx-bb-page .card-body,
    .sx-bb-page .table,
    .sx-bb-page .table th,
    .sx-bb-page .table td,
    .sx-bb-page label,
    .sx-bb-page p,
    .sx-bb-page small,
    .sx-bb-page .text-muted,
    .sx-bb-page strong {
        color: #000;
    }
    .sx-bb-page .btn,
    .sx-bb-page .form-control,
    .sx-bb-page .card,
    .sx-bb-modal .btn,
    .sx-bb-modal .form-control,
    .sx-bb-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-bb-page .form-control {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
    }
    .sx-bb-page label {
        font-weight: 700;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #000 !important;
    }

    .sx-bb-toolbar,
    .sx-bb-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-bb-toolbar { padding: 1rem 1.15rem; }
    .sx-bb-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-bb-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-bb-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-bb-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-bb-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-bb-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-bb-panel .card-body { padding: 1rem 1.15rem 1.25rem; }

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
    .sx-bb-page .btn-secondary,
    .sx-bb-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-bb-page .btn-secondary:hover,
    .sx-bb-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }

    .bb-status-pending { color: #b26a00; font-weight: 700; }
    .bb-status-viewed { color: #0d47a1; font-weight: 700; }
    .bb-status-resolved { color: #146c2e; font-weight: 700; }
    .bb-status-monitored { color: #6a1b9a; font-weight: 700; }
    .student-result-item { cursor: pointer; border-radius: 0 !important; }
    .student-result-item:hover { background: #fff5f5; color: #940000; }

    .bb-parent-sms-bar {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-left: 4px solid #940000;
        padding: 0.85rem 1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sx-bb-tabs {
        display: flex; flex-wrap: wrap; gap: 0.35rem; margin: 0; padding: 0; list-style: none;
    }
    .sx-bb-tabs .sx-bb-tab {
        border: 1px solid #ddd; background: #fff; color: #000; font-weight: 700;
        padding: 0.45rem 0.75rem; cursor: pointer; border-radius: 0;
        font-size: 0.82rem;
    }
    .sx-bb-tabs .sx-bb-tab:hover { border-color: #940000; color: #940000; background: #fff5f5; }
    .sx-bb-tabs .sx-bb-tab.active {
        background: #fff5f5; border-color: #940000; color: #940000;
        border-bottom: 3px solid #940000;
    }

    .bb-view-toggle .btn {
        border-radius: 0 !important; border-color: #ddd; color: #000; font-weight: 700;
    }
    .bb-view-toggle .btn.active {
        background: #940000 !important; color: #fff !important; border-color: #940000 !important;
    }

    .bb-reports-wrapper .bb-reports-list-view { display: none; }
    .bb-reports-wrapper .bb-reports-grid-view { display: flex; flex-wrap: wrap; }
    @media (min-width: 768px) {
        .bb-reports-wrapper:not([data-active-view="grid"]) .bb-reports-list-view { display: block; }
        .bb-reports-wrapper:not([data-active-view="grid"]) .bb-reports-grid-view { display: none; }
    }
    .bb-reports-wrapper[data-active-view="list"] .bb-reports-list-view { display: block !important; }
    .bb-reports-wrapper[data-active-view="list"] .bb-reports-grid-view { display: none !important; }
    .bb-reports-wrapper[data-active-view="grid"] .bb-reports-list-view { display: none !important; }
    .bb-reports-wrapper[data-active-view="grid"] .bb-reports-grid-view { display: flex !important; flex-wrap: wrap; }

    .bb-report-card {
        border: 1px solid #f0e4e4; padding: 14px; margin-bottom: 12px;
        background: #fff; height: 100%; border-top: 3px solid #940000;
    }
    .bb-report-card .bb-report-meta { font-size: 0.8rem; color: #555; margin-bottom: 6px; font-weight: 600; }
    .bb-report-card .bb-report-student { font-weight: 800; color: #000; font-size: 1rem; }
    .bb-report-card .bb-report-class { font-size: 0.85rem; color: #000; font-weight: 600; }
    .bb-report-card .bb-report-desc {
        font-size: 0.88rem; color: #000; margin: 8px 0;
        border-top: 1px solid #f0e4e4; padding-top: 8px;
    }
    .bb-report-card .bb-report-resolution {
        font-size: 0.82rem; color: #000; background: #fcfcfc;
        border: 1px solid #f0e4e4; padding: 6px 8px; margin-top: 8px;
    }
    .sx-bb-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-bb-page .alert {
        border-radius: 0 !important; border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important; color: #000 !important;
    }

    .swal2-container { z-index: 30000 !important; }
    .select2-container--open { z-index: 20060 !important; }
    .select2-dropdown { z-index: 20061 !important; }
    .select2-container--bootstrap-5 .select2-selection { border-radius: 0 !important; min-height: 40px; }
    .select2-search--dropdown .select2-search__field { border-radius: 0 !important; }

    .sx-bb-modal { z-index: 1080 !important; }
    .sx-bb-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-bb-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-bb-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-bb-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-bb-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-bb-modal .modal-title i { color: #940000 !important; }
    .sx-bb-modal .btn-close { color: #000 !important; opacity: 1; }
    .sx-bb-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-bb-modal .modal-body label,
    .sx-bb-modal .modal-body p,
    .sx-bb-modal .modal-body small,
    .sx-bb-modal .modal-body .text-muted,
    .sx-bb-modal .modal-body strong { color: #000 !important; }
    .sx-bb-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }

    .sx-bb-loading {
        position: fixed; inset: auto 0 0 0; height: 0; background: transparent;
        display: block; pointer-events: none; z-index: 20000;
        opacity: 0; visibility: hidden;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }
    .sx-bb-loading.show { opacity: 1; visibility: visible; }
    .sx-bb-loading .sx-bb-load-bar {
        position: absolute; left: 0; right: 0; bottom: 0; height: 3px;
        background: rgba(148,0,0,0.12); overflow: hidden;
    }
    .sx-bb-loading .sx-bb-load-bar::after {
        content: ""; position: absolute; left: -40%; width: 40%; height: 100%;
        background: #940000; animation: sxBbLoad 1s linear infinite;
    }
    @keyframes sxBbLoad {
        0% { left: -40%; }
        100% { left: 100%; }
    }
    .sx-bb-loading .sx-bb-load-box {
        position: absolute; left: 50%; bottom: 14px; transform: translateX(-50%) translateY(8px);
        display: inline-flex; align-items: center; gap: 0.55rem;
        background: #fff; border: 1px solid #f0e4e4; border-top: 3px solid #940000;
        padding: 0.45rem 0.75rem; box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        transition: transform 0.18s ease;
    }
    .sx-bb-loading.show .sx-bb-load-box { transform: translateX(-50%) translateY(0); }
    .sx-bb-loading .sx-bb-load-dot {
        width: 8px; height: 8px; background: #940000;
        animation: sxBbPulse 0.9s ease-in-out infinite;
    }
    @keyframes sxBbPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
    }
    .sx-bb-loading .sx-bb-load-text {
        font-size: 0.78rem; font-weight: 700; color: #000; white-space: nowrap;
    }
    body.bb-ajax-busy #submitReportBtn { pointer-events: none; opacity: 0.75; }
</style>

<div class="sx-bb-page">
    <div class="sx-bb-toolbar">
        <div class="sx-bb-toolbar-row">
            <div>
                <h2 class="section-title">Report student behaviour</h2>
                <p class="section-hint">Submit behaviour reports and track pending, viewed, monitored and resolved cases.</p>
            </div>
            <div class="sx-bb-btns">
                @if($bbUserHasManage || strtolower((string)$bbUserType) === 'admin')
                <a href="{{ route('manage_black_book') }}" class="btn btn-secondary">
                    <i class="fas fa-book"></i> Black Book
                </a>
                @endif
                <button type="button" class="btn btn-primary-custom" data-toggle="modal" data-bs-toggle="modal" data-target="#reportStudentModal" data-bs-target="#reportStudentModal">
                    <i class="fas fa-plus"></i> Report student
                </button>
            </div>
        </div>
    </div>

    <div class="sx-bb-panel">
        <div class="sx-bb-panel-head">
            <strong><i class="fas fa-list" style="color:#940000;"></i> My reports</strong>
            <div class="btn-group btn-group-sm bb-view-toggle" id="reportsViewToggle">
                <button type="button" class="btn btn-secondary" data-view="grid" title="Grid view"><i class="fas fa-th"></i></button>
                <button type="button" class="btn btn-secondary" data-view="list" title="List view"><i class="fas fa-list"></i></button>
            </div>
        </div>
        <div class="card-body">
            <div id="reportAlert" class="alert d-none"></div>

            <div class="bb-parent-sms-bar">
                <div>
                    <strong class="text-primary-custom"><i class="fas fa-envelope"></i> Notify parent via SMS</strong>
                    <div class="small mb-0">When ON, the parent receives an SMS when you submit a student report.</div>
                </div>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="notifyParentSmsToggle">
                    <label class="custom-control-label font-weight-bold" for="notifyParentSmsToggle" id="notifyParentSmsLabel">OFF</label>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap:10px;">
                <div class="sx-bb-tabs" id="myReportsTabs" role="tablist">
                    <button type="button" class="sx-bb-tab active" data-status="">All</button>
                    <button type="button" class="sx-bb-tab" data-status="pending">Pending</button>
                    <button type="button" class="sx-bb-tab" data-status="viewed">Viewed</button>
                    <button type="button" class="sx-bb-tab" data-status="monitored">Monitored</button>
                    <button type="button" class="sx-bb-tab" data-status="resolved">Resolved</button>
                </div>
            </div>

            <div class="bb-reports-wrapper" id="reportsDataWrapper">
                <div class="bb-reports-list-view">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Resolution</th>
                                </tr>
                            </thead>
                            <tbody id="myReportsBody"></tbody>
                        </table>
                    </div>
                </div>
                <div class="bb-reports-grid-view row" id="myReportsGrid"></div>
            </div>
        </div>
    </div>
</div>

{{-- Report Modal --}}
<div class="modal fade sx-bb-modal" id="reportStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Black Book</div>
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> Report student</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label>Search student</label>
                    <input type="text" id="studentSearchInput" class="form-control" placeholder="Type name or admission number...">
                    <input type="hidden" id="selectedStudentID">
                    <div id="studentSearchResults" class="list-group mt-2" style="max-height:200px;overflow:auto;"></div>
                    <div id="selectedStudentDisplay" class="mt-2 p-2 border d-none" style="background:#fff;border-color:#f0e4e4 !important;"></div>
                </div>
                <div class="form-group mb-3">
                    <label>Problem category</label>
                    <select id="problemCategorySelect" class="form-control bb-search-select">
                        <option value="">Search problem category...</option>
                        @foreach($categories->filter(fn ($c) => strcasecmp((string) $c->name, 'Other') !== 0) as $cat)
                        <option value="{{ $cat->categoryID }}">{{ $cat->name }} (Weight: {{ $cat->weight }}%)</option>
                        @endforeach
                        <option value="other">Other</option>
                    </select>
                    @if($categories->isEmpty())
                    <small class="d-block mt-1">No categories set — choose <strong>Other</strong> and type the problem.</small>
                    @endif
                </div>
                <div class="form-group mb-3 d-none" id="customProblemWrap">
                    <label>Write problem</label>
                    <input type="text" id="customProblemName" class="form-control" maxlength="150" placeholder="e.g. Fighting during break, Late to assembly...">
                </div>
                <div class="form-group mb-3">
                    <label>Description of problem</label>
                    <textarea id="reportDescription" class="form-control" rows="4" placeholder="Describe what happened..."></textarea>
                </div>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="notifyParentSmsModal">
                    <label class="custom-control-label" for="notifyParentSmsModal">Send SMS to parent when submitting this report</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="submitReportBtn">
                    <i class="fas fa-save"></i> Submit report
                </button>
            </div>
        </div>
    </div>
</div>

<div class="sx-bb-loading" id="sxBbLoading" aria-live="polite" aria-busy="false" aria-hidden="true">
    <div class="sx-bb-load-bar"></div>
    <div class="sx-bb-load-box">
        <span class="sx-bb-load-dot"></span>
        <span class="sx-bb-load-text" id="sxBbLoadText">Loading…</span>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
    document.querySelectorAll('.sx-bb-modal').forEach(function(m){
        if (m.parentElement !== document.body) document.body.appendChild(m);
    });
})();
</script>
<script>
(function() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfMeta ? csrfMeta.content : '';
    const searchUrl = @json(route('black_book.students.search'));
    const storeUrl = @json(route('black_book.reports.store'));
    const listUrl = @json(route('black_book.reports.index'));

    function initProblemCategorySelect() {
        const $ = window.jQuery;
        if (!$ || !$.fn.select2) return;
        const $sel = $('#problemCategorySelect');
        if (!$sel.length) return;
        if ($sel.hasClass('select2-hidden-accessible')) {
            try { $sel.select2('destroy'); } catch (e) {}
        }
        $sel.off('change.bbOther').on('change.bbOther', toggleCustomProblemField);
        $sel.select2({
            theme: 'bootstrap-5',
            placeholder: 'Search problem category...',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#reportStudentModal'),
            minimumResultsForSearch: 0,
            language: {
                noResults: function() { return 'No category found'; },
                searching: function() { return 'Searching...'; }
            }
        });
        toggleCustomProblemField();
    }

    function toggleCustomProblemField() {
        const val = window.jQuery
            ? String(window.jQuery('#problemCategorySelect').val() || '')
            : String(document.getElementById('problemCategorySelect').value || '');
        const wrap = document.getElementById('customProblemWrap');
        const input = document.getElementById('customProblemName');
        const isOther = val === 'other';
        if (wrap) wrap.classList.toggle('d-none', !isOther);
        if (!isOther && input) input.value = '';
        if (isOther && input) input.focus();
    }

    const PARENT_SMS_KEY = 'black_book_notify_parent_sms';

    function isParentSmsEnabled() {
        return localStorage.getItem(PARENT_SMS_KEY) === '1';
    }

    function setParentSmsEnabled(on) {
        localStorage.setItem(PARENT_SMS_KEY, on ? '1' : '0');
        syncParentSmsToggles();
    }

    function syncParentSmsToggles() {
        const on = isParentSmsEnabled();
        const pageToggle = document.getElementById('notifyParentSmsToggle');
        const modalToggle = document.getElementById('notifyParentSmsModal');
        const label = document.getElementById('notifyParentSmsLabel');
        if (pageToggle) pageToggle.checked = on;
        if (modalToggle) modalToggle.checked = on;
        if (label) {
            label.textContent = on ? 'ON' : 'OFF';
            label.style.color = on ? '#146c2e' : '#666';
        }
    }

    document.getElementById('notifyParentSmsToggle').addEventListener('change', function() {
        setParentSmsEnabled(this.checked);
    });
    document.getElementById('notifyParentSmsModal').addEventListener('change', function() {
        setParentSmsEnabled(this.checked);
    });
    $('#reportStudentModal').on('show.bs.modal', syncParentSmsToggles);
    $('#reportStudentModal').on('shown.bs.modal', initProblemCategorySelect);
    syncParentSmsToggles();

    let bbAjaxActive = 0;
    let bbAjaxFinishTimer = null;

    function bbLoadingStart(message) {
        bbAjaxActive += 1;
        clearTimeout(bbAjaxFinishTimer);
        var box = document.getElementById('sxBbLoading');
        var label = document.getElementById('sxBbLoadText');
        if (label) label.textContent = message || 'Loading…';
        if (box) {
            box.classList.add('show');
            box.setAttribute('aria-busy', 'true');
            box.setAttribute('aria-hidden', 'false');
        }
        document.body.classList.add('bb-ajax-busy');
    }

    function bbLoadingStop() {
        bbAjaxActive = Math.max(0, bbAjaxActive - 1);
        if (bbAjaxActive > 0) return;
        document.body.classList.remove('bb-ajax-busy');
        bbAjaxFinishTimer = setTimeout(function() {
            var box = document.getElementById('sxBbLoading');
            if (box) {
                box.classList.remove('show');
                box.setAttribute('aria-busy', 'false');
                box.setAttribute('aria-hidden', 'true');
            }
        }, 180);
    }

    async function bbApi(url, method, body, loadingOption) {
        const skipLoad = loadingOption === false;
        if (!skipLoad) bbLoadingStart(typeof loadingOption === 'string' ? loadingOption : (method === 'POST' ? 'Reporting student…' : 'Loading…'));
        try {
            const opts = { method: method || 'GET', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf } };
            if (body) {
                opts.method = method || 'POST';
                opts.headers['Content-Type'] = 'application/json';
                opts.body = JSON.stringify(body);
            }
            const res = await fetch(url, opts);
            return await res.json();
        } finally {
            if (!skipLoad) bbLoadingStop();
        }
    }

    let searchTimer;
    let allReports = @json($myReports);
    let filterStatus = '';

    function isMobile() { return window.matchMedia('(max-width: 767.98px)').matches; }

    function getReportsEffectiveView() {
        const wrapper = document.getElementById('reportsDataWrapper');
        const forced = wrapper.getAttribute('data-active-view');
        if (forced === 'grid' || forced === 'list') return forced;
        return isMobile() ? 'grid' : 'list';
    }

    function syncReportsViewToggle() {
        const view = getReportsEffectiveView();
        document.getElementById('reportsViewToggle').querySelectorAll('button').forEach(b => {
            b.classList.toggle('active', b.getAttribute('data-view') === view);
        });
    }

    function escapeHtml(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function getResolutionText(r) {
        if (r.status !== 'resolved' && r.status !== 'monitored') return '-';
        let resolution = r.resolve_method === 'parent_call'
            ? 'Parent Call, ' + (r.resolved_by_name || '')
            : ((r.punishment_category || 'Punishment') + ', ' + (r.punishment_description || '').substring(0, 80));
        if (r.status === 'monitored') {
            resolution += ' [Monitoring until ' + (r.monitoring_deadline || '-') + ']';
        }
        return resolution;
    }

    document.getElementById('reportsViewToggle').querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.getAttribute('data-view');
            const wrapper = document.getElementById('reportsDataWrapper');
            wrapper.setAttribute('data-active-view', view);
            wrapper.setAttribute('data-user-view', '1');
            syncReportsViewToggle();
        });
    });

    window.addEventListener('resize', function() {
        const wrapper = document.getElementById('reportsDataWrapper');
        if (!wrapper.hasAttribute('data-user-view')) {
            wrapper.removeAttribute('data-active-view');
        }
        syncReportsViewToggle();
    });

    function statusBadge(s) {
        const map = {
            resolved: ['bb-status-resolved', 'Resolved'],
            monitored: ['bb-status-monitored', 'Resolved (Monitored)'],
            viewed: ['bb-status-viewed', 'Viewed'],
            pending: ['bb-status-pending', 'Pending'],
        };
        const item = map[s] || map.pending;
        return '<span class="' + item[0] + '">' + item[1] + '</span>';
    }

    function renderReports() {
        const rows = filterStatus ? allReports.filter(r => r.status === filterStatus) : allReports;
        const tbody = document.getElementById('myReportsBody');
        const grid = document.getElementById('myReportsGrid');
        const emptyMsg = 'You have not reported any student yet.';

        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4">' + (filterStatus ? 'No reports found.' : emptyMsg) + '</td></tr>';
            grid.innerHTML = '<div class="col-12 text-center py-4">' + (filterStatus ? 'No reports found.' : emptyMsg) + '</div>';
            return;
        }

        tbody.innerHTML = rows.map(r => {
            const resolution = getResolutionText(r);
            return '<tr><td>' + escapeHtml(r.created_at) + '</td><td>' + escapeHtml(r.student_name) + '</td><td>' + escapeHtml(r.class_name) + '</td>' +
                '<td>' + escapeHtml(r.problem_category) + ' (' + r.problem_weight + '%)</td><td>' + escapeHtml((r.description || '').substring(0, 60)) + '</td>' +
                '<td>' + statusBadge(r.status) + '</td><td>' + escapeHtml(resolution) + '</td></tr>';
        }).join('');

        grid.innerHTML = rows.map(r => {
            const resolution = getResolutionText(r);
            return '<div class="col-md-6 col-lg-4 col-sm-12">' +
                '<div class="bb-report-card">' +
                '<div class="bb-report-meta"><i class="fas fa-clock"></i> ' + escapeHtml(r.created_at) + '</div>' +
                '<div class="bb-report-student">' + escapeHtml(r.student_name) + '</div>' +
                '<div class="bb-report-class"><i class="fas fa-graduation-cap"></i> ' + escapeHtml(r.class_name) + '</div>' +
                '<div class="mt-2"><span class="badge" style="background:#fff5f5;color:#940000;border:1px solid #f0dada;border-radius:0;font-weight:700;">' + escapeHtml(r.problem_category) + ' (' + r.problem_weight + '%)</span></div>' +
                '<div class="mt-2">' + statusBadge(r.status) + '</div>' +
                '<div class="bb-report-desc">' + escapeHtml(r.description || '') + '</div>' +
                (resolution !== '-' ? '<div class="bb-report-resolution"><strong>Resolution:</strong> ' + escapeHtml(resolution) + '</div>' : '') +
                '</div></div>';
        }).join('');
    }

    syncReportsViewToggle();
    renderReports();

    document.querySelectorAll('#myReportsTabs .sx-bb-tab').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('#myReportsTabs .sx-bb-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            filterStatus = this.getAttribute('data-status') || '';
            renderReports();
        });
    });

    document.getElementById('studentSearchInput').addEventListener('input', function() {
        clearTimeout(searchTimer);
        const q = this.value.trim();
        document.getElementById('selectedStudentID').value = '';
        document.getElementById('selectedStudentDisplay').classList.add('d-none');
        if (q.length < 2) {
            document.getElementById('studentSearchResults').innerHTML = '';
            return;
        }
        searchTimer = setTimeout(async () => {
            const res = await bbApi(searchUrl + '?search=' + encodeURIComponent(q) + '&for_report=1', 'GET', null, false);
            const box = document.getElementById('studentSearchResults');
            if (res.success === false && (res.error_code === 'no_academic_year' || res.error_code === 'no_active_enrollments')) {
                box.innerHTML = '<div class="list-group-item small">' + (res.message || 'No active enrollments for the selected academic year.') + '</div>';
                return;
            }
            const students = (res.students || []).filter(s => s.can_report !== false);
            if (!students.length) {
                box.innerHTML = '<div class="list-group-item small">No active enrolled students matched.</div>';
                return;
            }
            box.innerHTML = students.map(s =>
                '<button type="button" class="list-group-item list-group-item-action student-result-item" data-id="' + s.studentID + '" data-display="' + String(s.display || '').replace(/"/g, '&quot;') + '">' + escapeHtml(s.display) + '</button>'
            ).join('');
            box.querySelectorAll('.student-result-item').forEach(btn => {
                btn.onclick = () => {
                    document.getElementById('selectedStudentID').value = btn.getAttribute('data-id');
                    document.getElementById('selectedStudentDisplay').textContent = btn.getAttribute('data-display');
                    document.getElementById('selectedStudentDisplay').classList.remove('d-none');
                    document.getElementById('studentSearchResults').innerHTML = '';
                    document.getElementById('studentSearchInput').value = '';
                };
            });
        }, 300);
    });

    document.getElementById('problemCategorySelect').addEventListener('change', toggleCustomProblemField);

    document.getElementById('submitReportBtn').onclick = async () => {
        const studentID = document.getElementById('selectedStudentID').value;
        const problem_categoryID = window.jQuery ? window.jQuery('#problemCategorySelect').val() : document.getElementById('problemCategorySelect').value;
        const custom_problem_name = (document.getElementById('customProblemName').value || '').trim();
        const description = document.getElementById('reportDescription').value.trim();
        if (!studentID) return Swal.fire({ icon: 'error', title: 'Error', text: 'Select a student', confirmButtonColor: '#940000' });
        if (!problem_categoryID) return Swal.fire({ icon: 'error', title: 'Error', text: 'Select problem category', confirmButtonColor: '#940000' });
        if (problem_categoryID === 'other' && custom_problem_name.length < 2) {
            return Swal.fire({ icon: 'error', title: 'Error', text: 'Write the problem (min 2 characters)', confirmButtonColor: '#940000' });
        }
        if (description.length < 5) return Swal.fire({ icon: 'error', title: 'Error', text: 'Enter a description (min 5 characters)', confirmButtonColor: '#940000' });

        const btn = document.getElementById('submitReportBtn');
        btn.disabled = true;
        const payload = {
            studentID,
            problem_categoryID,
            description,
            send_parent_sms: isParentSmsEnabled(),
        };
        if (problem_categoryID === 'other') {
            payload.custom_problem_name = custom_problem_name;
        }
        const res = await bbApi(storeUrl, 'POST', payload, 'Reporting student…');
        btn.disabled = false;

        if (res.success) {
            Swal.fire({ icon: 'success', title: 'Success', text: res.message, confirmButtonColor: '#940000' });
            $('#reportStudentModal').modal('hide');
            document.getElementById('selectedStudentID').value = '';
            document.getElementById('reportDescription').value = '';
            document.getElementById('customProblemName').value = '';
            document.getElementById('selectedStudentDisplay').classList.add('d-none');
            if (window.jQuery) {
                try { window.jQuery('#problemCategorySelect').val(null).trigger('change'); } catch (e) {}
            }
            toggleCustomProblemField();
            const listRes = await bbApi(listUrl + '?mine=1', 'GET', null, 'Refreshing list…');
            if (listRes.success) { allReports = listRes.reports; renderReports(); }
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: res.message, confirmButtonColor: '#940000' });
        }
    };
})();
</script>
@endpush
