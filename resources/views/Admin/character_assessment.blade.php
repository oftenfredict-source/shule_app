@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : (Session::get('user_type') === 'Staff' ? 'layouts.admin_corp' : 'layouts.teacher_corp'))
@section('title', 'Character Assessment - ShuleXpert')
@section('page_title', 'Character Assessment')
@section('page_breadcrumb', 'Academic Management')
@section('content')

<style>
    /* ===== Character Assessment - premium shell ===== */
    .sx-ca-page,
    .sx-ca-page .card,
    .sx-ca-page .btn,
    .sx-ca-page .form-control,
    .sx-ca-page .table,
    .sx-ca-modal,
    .sx-ca-modal .btn,
    .sx-ca-modal .form-control,
    .sx-ca-modal .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-ca-page,
    .sx-ca-page .card-body,
    .sx-ca-page .table,
    .sx-ca-page .table th,
    .sx-ca-page .table td,
    .sx-ca-page label,
    .sx-ca-page p,
    .sx-ca-page small,
    .sx-ca-page .text-muted,
    .sx-ca-page strong,
    .sx-ca-page h2,
    .sx-ca-page h3,
    .sx-ca-page h4,
    .sx-ca-page h5,
    .sx-ca-page h6,
    .sx-ca-page span:not(.badge):not(.fa) {
        color: #000;
    }
    .sx-ca-page .btn,
    .sx-ca-page .form-control,
    .sx-ca-page .card,
    .sx-ca-modal .btn,
    .sx-ca-modal .form-control,
    .sx-ca-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-ca-page .form-control {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
    }

    .sx-ca-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-ca-panel .card-body { padding: 1rem 1.15rem 1.25rem; }

    .sx-ca-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 1rem;
        height: 100%;
        text-align: center;
    }
    .sx-ca-stat .stat-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.35rem;
    }
    .sx-ca-stat .stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #000 !important;
        margin: 0;
        line-height: 1.2;
    }
    .sx-ca-stat .stat-value.text-success { color: #28a745 !important; }

    .sx-ca-toolbar {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
        padding: 1rem 1.15rem;
    }
    .sx-ca-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-ca-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-ca-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-ca-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-ca-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
        background: #fff;
    }
    .sx-ca-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }

    .bg-primary-custom {
        background: #940000 !important;
        color: #fff !important;
    }
    .btn-primary-custom {
        background-color: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background-color: #7a0000 !important;
        border-color: #7a0000 !important;
        color: #fff !important;
    }
    .sx-ca-page .btn-secondary,
    .sx-ca-modal .btn-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-ca-page .btn-secondary:hover,
    .sx-ca-modal .btn-secondary:hover {
        border-color: #940000 !important;
        color: #940000 !important;
        background: #fff5f5 !important;
    }

    .sx-ca-page .custom-scrollbar::-webkit-scrollbar { width: 8px; }
    .sx-ca-page .custom-scrollbar::-webkit-scrollbar-track { background: #f5f5f5; }
    .sx-ca-page .custom-scrollbar::-webkit-scrollbar-thumb { background: #cfcfcf; border-radius: 0; }
    .sx-ca-page .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #940000; }

    .sx-ca-page .setting-item {
        transition: background 0.15s ease, border-color 0.15s ease;
        border: 1px solid transparent;
        border-radius: 0;
        color: #000 !important;
    }
    .sx-ca-page .setting-item:hover {
        background: #fff5f5;
        border-color: #f0e4e4;
    }
    .sx-ca-page .setting-item h6 { color: #000 !important; }
    .sx-ca-page .gap-3 { gap: 1rem; }
    .sx-ca-page .category-checkbox-item {
        user-select: none;
        cursor: pointer;
    }
    .sx-ca-page .category-checkbox-item:hover {
        border-color: #940000 !important;
    }
    .sx-ca-page .category-checkbox-item.border-danger {
        box-shadow: 0 2px 8px rgba(148, 0, 0, 0.1);
    }
    .sx-ca-page .pointer-events-none { pointer-events: none; }
    .sx-ca-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-ca-page .alert {
        border-radius: 0 !important; border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important; color: #000 !important;
    }
    .sx-ca-page label {
        font-weight: 700; font-size: 0.78rem; text-transform: uppercase;
        letter-spacing: 0.04em; color: #000 !important;
    }

    .swal2-container { z-index: 30000 !important; }

    /* Premium modals */
    .sx-ca-modal { z-index: 1080 !important; }
    .sx-ca-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-ca-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-ca-modal .modal-content > form {
        display: flex !important; flex-direction: column;
        flex: 1 1 auto; min-height: 0; overflow: hidden;
    }
    .sx-ca-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-ca-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-ca-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-ca-modal .modal-title i { color: #940000 !important; }
    .sx-ca-modal .modal-header .close,
    .sx-ca-modal .btn-close {
        color: #000 !important; opacity: 1; text-shadow: none;
    }
    .sx-ca-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-ca-modal .modal-body label,
    .sx-ca-modal .modal-body p,
    .sx-ca-modal .modal-body small,
    .sx-ca-modal .modal-body .text-muted,
    .sx-ca-modal .modal-body strong { color: #000 !important; }
    .sx-ca-modal .form-control,
    .sx-ca-modal .form-select {
        border-radius: 0 !important; border-color: #ddd; color: #000 !important; min-height: 40px;
    }
    .sx-ca-modal .btn { border-radius: 0 !important; font-weight: 700; }
    .sx-ca-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-ca-modal .progress { border-radius: 0; background: #f0e4e4; height: 10px; }
    .sx-ca-modal .progress-bar { background: #940000 !important; }

    .sx-ca-loading {
        position: fixed; inset: auto 0 0 0; height: 0; background: transparent;
        display: block; pointer-events: none; z-index: 20000;
        opacity: 0; visibility: hidden;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }
    .sx-ca-loading.show { opacity: 1; visibility: visible; }
    .sx-ca-loading .sx-ca-load-bar {
        position: absolute; left: 0; right: 0; bottom: 0; height: 3px;
        background: rgba(148,0,0,0.12); overflow: hidden;
    }
    .sx-ca-loading .sx-ca-load-bar::after {
        content: ""; position: absolute; left: -40%; width: 40%; height: 100%;
        background: #940000; animation: sxCaLoad 1s linear infinite;
    }
    @keyframes sxCaLoad {
        0% { left: -40%; }
        100% { left: 100%; }
    }
    .sx-ca-loading .sx-ca-load-box {
        position: absolute; left: 50%; bottom: 14px; transform: translateX(-50%) translateY(8px);
        display: inline-flex; align-items: center; gap: 0.55rem;
        background: #fff; border: 1px solid #f0e4e4; border-top: 3px solid #940000;
        padding: 0.45rem 0.75rem; box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        transition: transform 0.18s ease;
    }
    .sx-ca-loading.show .sx-ca-load-box { transform: translateX(-50%) translateY(0); }
    .sx-ca-loading .sx-ca-load-dot {
        width: 8px; height: 8px; background: #940000;
        animation: sxCaPulse 0.9s ease-in-out infinite;
    }
    @keyframes sxCaPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
    }
    .sx-ca-loading .sx-ca-load-text {
        font-size: 0.78rem; font-weight: 700; color: #000; white-space: nowrap;
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .animate-pulse { animation: sxCaPulse 1.5s infinite; }

    .sx-ca-analytics-card {
        border: 1px solid #f0e4e4 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }
    .sx-ca-analytics-card > .card-header {
        background: #fff !important;
        border-bottom: 1px solid #f0e4e4 !important;
        padding: 0.75rem 1rem;
        flex: 0 0 auto;
    }
    .sx-ca-analytics-card > .card-header h6 { color: #000 !important; margin: 0; }
    .sx-ca-analytics-card > .card-body {
        flex: 1 1 auto;
        min-height: 0;
        padding: 0.85rem 1rem;
    }
    .sx-ca-chart-wrap {
        position: relative;
        width: 100%;
        height: 200px;
        max-height: 200px;
    }
    .sx-ca-chart-wrap canvas {
        width: 100% !important;
        height: 100% !important;
    }
    .sx-ca-analytics-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 120px;
        max-height: 140px;
        padding: 1rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #000;
        background: #fcfcfc;
        border: 1px dashed #f0e4e4;
        text-align: center;
    }
    .sx-ca-page .setting-item i {
        display: block;
        line-height: 1;
        min-height: 2rem;
    }

    .sx-ca-tt-filters {
        display: flex; flex-wrap: wrap; align-items: flex-end; gap: 0.75rem;
        padding: 1rem 1.15rem; background: #fff; border-bottom: 1px solid #f0e4e4;
    }
    .sx-ca-tt-filters .sx-ca-tt-field { min-width: 150px; flex: 0 0 auto; }
    .sx-ca-tt-filters label {
        display: block; margin-bottom: 0.35rem;
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.05em;
        text-transform: uppercase; color: #000 !important;
    }
    .sx-ca-tt-list {
        padding: 1rem 1.15rem;
        background: #fcfcfc;
        min-height: 180px;
    }
    .sx-ca-tt-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 3px solid #940000;
        margin-bottom: 0.85rem;
        padding: 1rem 1.1rem;
    }
    .sx-ca-tt-card:last-child { margin-bottom: 0; }
    .sx-ca-tt-card-top {
        display: flex; flex-wrap: wrap; justify-content: space-between;
        align-items: flex-start; gap: 0.75rem; margin-bottom: 0.85rem;
    }
    .sx-ca-tt-title {
        margin: 0 0 0.25rem; font-size: 1rem; font-weight: 800; color: #000 !important;
    }
    .sx-ca-tt-meta {
        margin: 0 0 0.55rem; font-size: 0.82rem; font-weight: 600; color: #000 !important;
    }
    .sx-ca-tt-meta i { color: #940000 !important; margin-right: 0.25rem; }
    .sx-ca-tt-label {
        display: block; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.05em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.35rem;
    }
    .sx-ca-tt-badge {
        display: inline-block; margin: 0 0.25rem 0.25rem 0;
        padding: 0.2rem 0.45rem; font-size: 0.72rem; font-weight: 700;
        background: #fff5f5; color: #940000; border: 1px solid #f0dada;
    }
    .sx-ca-tt-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .sx-ca-tt-empty {
        text-align: center; padding: 2rem 1rem; font-weight: 700; color: #000;
        border: 1px dashed #f0e4e4; background: #fff;
    }
    .sx-ca-tt-section {
        border: 1px solid #f0e4e4; background: #fff; padding: 0.9rem 1rem; margin-bottom: 1rem;
    }
    .sx-ca-tt-section:last-child { margin-bottom: 0; }
    .sx-ca-tt-section-title {
        margin: 0 0 0.75rem; font-size: 0.85rem; font-weight: 800; color: #000 !important;
    }
    .sx-ca-tt-section-title span { color: #940000 !important; margin-right: 0.35rem; }
</style>

<div class="sx-ca-page">
    <div class="content mt-3">
        <div class="animated fadeIn">
            <div class="sx-ca-toolbar">
                <div class="sx-ca-toolbar-row">
                    <div>
                        <h2 class="section-title">Character Assessment</h2>
                        <p class="section-hint">Configure categories, choices and timetables, then review student assessment reports.</p>
                    </div>
                    <div class="sx-ca-btns">
                        <button type="button" class="btn btn-primary-custom" id="toggleSettingsBtn">
                            <i class="fa fa-cog"></i> Settings
                        </button>
                    </div>
                </div>

                <div id="expandedSettings" style="display: none; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f0e4e4; position: relative;">
                    <button type="button" class="btn-close" onclick="$('#expandedSettings').slideUp(300);" aria-label="Close" style="position: absolute; right: 0; top: 0.35rem;"></button>

                    <div class="row align-items-end mb-4 pb-3" style="border-bottom: 1px solid #f0e4e4;">
                        <div class="col-md-5">
                            <label class="mb-1">Categories limit</label>
                            <p class="small mb-2 mb-md-0">Max categories selectable when creating a timetable (reports show up to 5 columns per row).</p>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <input type="number" id="categoriesLimitInput" class="form-control font-weight-bold" min="1" max="20"
                                       value="{{ (int) ($categoriesLimit ?? 5) }}">
                                <button type="button" class="btn btn-primary-custom" id="saveCategoriesLimitBtn">Save limit</button>
                            </div>
                            <small id="categoriesLimitFeedback" class="d-block mt-1"></small>
                        </div>
                    </div>

                    <div class="row text-center g-2">
                        <div class="col-6 col-md-2">
                            <button type="button" class="btn setting-item w-100 py-3" onclick="openAddCategoryModal()">
                                <i class="fa fa-plus-circle fa-2x mb-2" style="color: #940000;"></i>
                                <h6 class="font-weight-bold mb-0 small">Define categories</h6>
                            </button>
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="button" class="btn setting-item w-100 py-3" onclick="openViewCategoriesModal()">
                                <i class="fa fa-table fa-2x mb-2" style="color: #940000;"></i>
                                <h6 class="font-weight-bold mb-0 small">View categories</h6>
                            </button>
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="button" class="btn setting-item w-100 py-3" onclick="openAddChoicesModal()">
                                <i class="fa fa-pencil-square fa-2x mb-2" style="color: #940000;"></i>
                                <h6 class="font-weight-bold mb-0 small">Define choices</h6>
                            </button>
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="button" class="btn setting-item w-100 py-3" onclick="openViewChoicesModal()">
                                <i class="fa fa-list-ul fa-2x mb-2" style="color: #940000;"></i>
                                <h6 class="font-weight-bold mb-0 small">View choices</h6>
                            </button>
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="button" class="btn setting-item w-100 py-3" onclick="openAddTimetableModal()">
                                <i class="fas fa-calendar-plus fa-2x mb-2" style="color: #940000;"></i>
                                <h6 class="font-weight-bold mb-0 small">Define timetable</h6>
                            </button>
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="button" class="btn setting-item w-100 py-3" onclick="openViewTimetablesModal()">
                                <i class="fas fa-calendar-check fa-2x mb-2" style="color: #940000;"></i>
                                <h6 class="font-weight-bold mb-0 small">View timetable</h6>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="sx-ca-stat">
                        <span class="stat-label">Active categories</span>
                        <h2 class="stat-value">{{ is_array($categories) ? count($categories) : $categories->count() }}</h2>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="sx-ca-stat">
                        <span class="stat-label">Rating choices</span>
                        <h2 class="stat-value">{{ $globalChoices->count() }}</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sx-ca-stat">
                        <span class="stat-label">Status</span>
                        <h2 class="stat-value text-success">Ready</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="sx-ca-panel">
                        <div class="sx-ca-panel-head">
                            <strong><i class="fa fa-filter" style="color:#940000;"></i> Assessment report filters</strong>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-end g-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Year</label>
                                    <select id="filterYear" class="form-control">
                                        @foreach($academicYears as $ay)
                                            <option value="{{ $ay->year }}"
                                                data-academic-year-id="{{ $ay->academic_yearID }}"
                                                {{ (isset($defaultYear) && (int)$ay->year === (int)$defaultYear) || (isset($defaultAcademicYearID) && (int)$ay->academic_yearID === (int)$defaultAcademicYearID) ? 'selected' : '' }}>
                                                {{ $ay->year_name ?? $ay->year }} @if($ay->status) ({{ $ay->status }}) @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="mb-2">Term</label>
                                    <select id="filterTerm" class="form-control">
                                        <option value="">-- Choose term --</option>
                                        <option value="first_term">First Term</option>
                                        <option value="second_term">Second Term</option>
                                        <option value="all_terms">All Terms</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="mb-2">Assessment period</label>
                                    <select id="filterTimetable" class="form-control" disabled>
                                        <option value="">-- Select period --</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="mb-2">Target class</label>
                                    <select id="filterClass" class="form-control" disabled>
                                        <option value="">-- Select class --</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-primary-custom w-100" id="searchReportBtn" title="Search">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="border-top" id="reportResultContainer">
                            <div class="py-5 text-center px-3" id="dashboardWelcome">
                                <div class="p-3 mx-auto mb-3" style="background:#fff5f5; width:fit-content; border:1px solid #f0e4e4;">
                                    <i class="fa fa-shield fa-3x" style="color:#940000;"></i>
                                </div>
                                <h3 class="font-weight-bold mb-2" style="color:#000;">Assessment reporting</h3>
                                <p class="mb-0 small" style="max-width: 560px; margin: 0 auto;">
                                    Select the filters above to view and analyze student character assessment data.
                                </p>
                            </div>

                            <div id="reportLoading" style="display: none;" class="py-5 text-center">
                                <i class="fa fa-spinner fa-spin fa-2x mb-3" style="color: #940000;"></i>
                                <h5 class="font-weight-bold mb-0">Compiling report data…</h5>
                            </div>

                            <!-- Report Content (Initially Hidden) -->
                            <div id="dashboardReportSection" style="display: none;">
                                <!-- Summary Cards -->
                                <div class="p-4" style="background: #FFF5F5; border-bottom: 1px solid rgba(148,0,0,0.05);">
                                    <div class="row d-flex align-items-stretch">
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <div class="d-flex align-items-center bg-white p-3 shadow-sm h-100" style="border-left: 4px solid #940000; border-radius:0; min-height: 85px;">
                                                <div class="mr-3"><i class="fa fa-users fa-2x text-muted opacity-50"></i></div>
                                                <div>
                                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Total Enrollment</span>
                                                    <h4 class="mb-0 font-weight-bold" id="statTotalStudents">0</h4>
                                                    <small class="text-muted"><span id="statMales">0</span> M | <span id="statFemales">0</span> F</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <div class="d-flex align-items-center bg-white p-3 shadow-sm h-100" style="border-left: 4px solid #28a745; border-radius:0; min-height: 85px;">
                                                <div class="mr-3"><i class="fa fa-check-circle fa-2x text-success opacity-50"></i></div>
                                                <div>
                                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Assessed</span>
                                                    <h4 class="mb-0 font-weight-bold text-success" id="statAssessed">0</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <div class="d-flex align-items-center bg-white p-3 shadow-sm cursor-pointer h-100" onclick="togglePendingList()" style="border-left: 4px solid #dc3545; border-radius:0; min-height: 85px;">
                                                <div class="mr-3"><i class="fa fa-exclamation-triangle fa-2x text-danger opacity-50"></i></div>
                                                <div>
                                                    <span class="text-muted small font-weight-bold text-uppercase d-block">Pending <i class="fa fa-chevron-down ml-1"></i></span>
                                                    <h4 class="mb-0 font-weight-bold text-danger" id="statPending">0</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="d-flex align-items-center justify-content-end h-100">
                                                <button class="btn btn-outline-danger font-weight-bold py-3 px-4 w-100" style="border-radius:0; border: 2px solid #940000; min-height: 85px;" onclick="printFullClassReport()">
                                                    <i class="fa fa-file-pdf-o"></i> EXPORT CLASS REPORT
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Expandable Pending Students List -->
                                    <div id="pendingStudentsWrapper" style="display:none;" class="mt-3">
                                        <div class="card border-0" style="border:1px solid #f0e4e4; border-radius:0;">
                                            <div class="card-header bg-white py-2" style="border-bottom:1px solid #f0e4e4; border-top:3px solid #940000;">
                                                <h6 class="mb-0 font-weight-bold small text-uppercase" style="color:#000;">Students with missing assessments</h6>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive" style="max-height: 250px;">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead class="bg-light">
                                                            <tr class="small text-uppercase font-weight-bold">
                                                                <th class="pl-3">Admission</th>
                                                                <th>Name</th>
                                                                <th>Gender</th>
                                                                <th class="text-right pr-3">Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="pendingStudentsBody">
                                                            <!-- Managed via JS -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>

                                <!-- Analytics Section -->
                                <div class="p-4">
                                    <div class="row g-3 mb-4 align-items-stretch">
                                        <div class="col-md-7 d-flex">
                                            <div class="card sx-ca-analytics-card w-100">
                                                <div class="card-header">
                                                    <h6 class="mb-0 font-weight-bold small text-uppercase" style="letter-spacing:1px;">
                                                        <i class="fas fa-chart-bar me-2" style="color:#940000;"></i> Performance distribution by category
                                                    </h6>
                                                </div>
                                                <div class="card-body d-flex flex-column">
                                                    <div id="categoryChartEmpty" class="sx-ca-analytics-empty d-none">
                                                        No assessment data to chart yet.
                                                    </div>
                                                    <div id="categoryChartWrap" class="sx-ca-chart-wrap">
                                                        <canvas id="categoryChart"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5 d-flex">
                                            <div class="card sx-ca-analytics-card w-100">
                                                <div class="card-header">
                                                    <h6 class="mb-0 font-weight-bold small text-uppercase" style="letter-spacing:1px;">
                                                        <i class="fas fa-table me-2" style="color:#940000;"></i> Statistical analysis
                                                    </h6>
                                                </div>
                                                <div class="card-body p-0 d-flex flex-column">
                                                    <div id="statsTableEmpty" class="sx-ca-analytics-empty d-none">
                                                        No statistics available yet.
                                                    </div>
                                                    <div class="table-responsive flex-grow-1" id="statsTableWrap">
                                                        <table class="table table-hover small mb-0" id="statsTable">
                                                            <thead>
                                                                <tr id="statsTableHeader">
                                                                    <th>Category</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="statsTableBody"></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Student List Table -->
                                    <div class="card border-0 shadow-none">
                                        <div class="card-header bg-white py-3 px-0 d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <h6 class="mb-0 font-weight-bold text-uppercase small mr-4" style="letter-spacing:1px; color:#2f2f2f;">
                                                    <i class="fa fa-list mr-2 text-danger"></i> Detailed Student Records
                                                </h6>
                                                <div class="btn-group">
                                                    <button class="btn btn-sm btn-outline-danger font-weight-bold" style="border-radius:0;" onclick="printFullClassReport()">
                                                        <i class="fa fa-file-pdf-o"></i> PDF
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-success font-weight-bold" style="border-radius:0;" onclick="exportToExcel()">
                                                        <i class="fa fa-file-excel-o"></i> EXCEL
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="has-search" style="width: 250px;">
                                                <span class="fa fa-search form-control-feedback"></span>
                                                <input type="text" id="studentSearch" class="form-control form-control-sm" placeholder="Search students..." style="border-radius:0;">
                                            </div>
                                        </div>
                                        <div class="table-responsive mt-3">
                                            <table class="table table-hover border-bottom mb-0" id="mainStudentTable">
                                                <thead style="background-color: #f8f9fa;">
                                                    <tr class="small font-weight-bold text-uppercase text-muted">
                                                        <th class="py-3 pl-4 border-0">Student Info</th>
                                                        <th class="py-3 border-0">Class</th>
                                                        <th class="py-3 border-0">Status</th>
                                                        <th class="py-3 border-0">Assessment Summary</th>
                                                        <th class="py-3 pr-4 border-0 text-right">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="studentReportBody">
                                                    <!-- Students will be injected here -->
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="p-4 text-center border-top">
                                            <p class="text-muted small mb-0">Showing <span id="displayedCount">0</span> of <span id="totalClassCount">0</span> students</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- PDF progress modal -->
<div class="modal fade sx-ca-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Character Assessment</div>
                    <h5 class="modal-title"><i class="fa fa-file-pdf-o"></i> Generating report</h5>
                </div>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="fa fa-file-pdf-o animate-pulse" style="font-size:2.4rem;color:#940000;"></i>
                </div>
                <div class="progress mb-2">
                    <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width:0%;"></div>
                </div>
                <div id="pdfProgressPercent" class="fw-bold">0%</div>
                <p class="mt-3 mb-0 small">Please wait while we compile the assessment report.</p>
            </div>
        </div>
    </div>
</div>

<!-- Category Entry Modal -->
<div class="modal fade sx-ca-modal" id="categoryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Character Assessment</div>
                    <h5 class="modal-title" id="categoryModalTitle"><i class="fa fa-plus-circle"></i> Define categories</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="categoryForm">
                <input type="hidden" id="categoryID">
                <div class="modal-body custom-scrollbar">
                    <p class="small mb-3">Configure multiple assessment sectors in one session.</p>
                    <div id="categoriesContainer">
                        <!-- Rows populated via JS -->
                    </div>
                    
                    <button type="button" class="btn btn-link p-0 font-weight-bold small text-decoration-none mt-3" style="color: #940000;" onclick="addCategoryRow()">
                        <i class="fa fa-plus-circle"></i> Add another category
                    </button>

                    <div id="editCategoryWarning" class="alert small mt-3 d-none">
                        <i class="fa fa-warning mr-2"></i> Update mode: batch entry is disabled.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Save categories</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Categories Modal -->
<div class="modal fade sx-ca-modal" id="viewCategoriesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Character Assessment</div>
                    <h5 class="modal-title"><i class="fa fa-table"></i> Assessment categories</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 custom-scrollbar">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">#</th>
                                <th>Sector name</th>
                                <th>Type</th>
                                <th class="text-end px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTableBody">
                            <!-- Populated via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Choice Entry Modal -->
<div class="modal fade sx-ca-modal" id="choicesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Character Assessment</div>
                    <h5 class="modal-title"><i class="fa fa-pencil-square"></i> Define global choices</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="choiceForm">
                <div class="modal-body custom-scrollbar">
                    <p class="small mb-3">Configure ratings that apply to all behavior sectors.</p>
                    <div id="choicesContainer">
                        <!-- Rows populated via JS -->
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <button type="button" class="btn btn-link p-0 font-weight-bold small text-decoration-none" style="color: #940000;" onclick="addChoiceRow()">
                            <i class="fa fa-plus-circle"></i> Add another choice
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="loadStandardChoices()">
                            <i class="fa fa-magic"></i> Load standard template
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Save ratings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Choices Modal -->
<div class="modal fade sx-ca-modal" id="viewChoicesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Character Assessment</div>
                    <h5 class="modal-title"><i class="fa fa-list-ul"></i> Global rating choices</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-hover mb-0 text-center">
                    <thead>
                        <tr>
                            <th>Rank / weight</th>
                            <th>Rating label</th>
                        </tr>
                    </thead>
                    <tbody id="choicesTableBody">
                        <!-- Populated via JS -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Timetable Entry Modal -->
<div class="modal fade sx-ca-modal" id="timetableModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Character Assessment</div>
                    <h5 class="modal-title"><i class="fas fa-calendar-plus"></i> Create assessment timetable</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="timetableForm">
                <input type="hidden" id="ttID" name="timetableID">
                <div class="modal-body custom-scrollbar">
                    <p class="small mb-3">Schedule assessment periods and assign responsible teachers.</p>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label small font-weight-bold text-uppercase" style="color:#666;">Year</label>
                            <select class="form-control" name="year" id="ttYear" required style="border-radius: 0;">
                                <option value="">Select Year</option>
                                @foreach($academicYears as $ay)
                                    <option value="{{ $ay->year }}"
                                        {{ (isset($defaultYear) && (int)$ay->year === (int)$defaultYear) ? 'selected' : '' }}>
                                        {{ $ay->year_name ?? $ay->year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small font-weight-bold text-uppercase" style="color:#666;">Select Term</label>
                            <select class="form-control" name="term" id="ttTerm" required style="border-radius: 0;">
                                <option value="">Select Term</option>
                                <option value="first_term">First Term</option>
                                <option value="second_term">Second Term</option>
                                <option value="all_terms">All Terms</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small font-weight-bold text-uppercase" style="color:#666;">Start Date</label>
                            <input type="date" class="form-control" name="start_date" id="ttStart" required style="border-radius: 0;">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small font-weight-bold text-uppercase" style="color:#666;">End Date</label>
                            <input type="date" class="form-control" name="end_date" id="ttEnd" required style="border-radius: 0;">
                        </div>
                    </div>

                    <div class="sx-ca-tt-section">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h6 class="sx-ca-tt-section-title mb-0"><span>1.</span> Select target classes</h6>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="selectAllClasses">
                                <label class="custom-control-label small font-weight-bold" for="selectAllClasses">Select all</label>
                            </div>
                        </div>
                        <div class="row mx-0" id="classesCheckboxes">
                            @foreach($classes as $cls)
                            <div class="col-md-3 mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input class-selector" id="cls_{{ $cls->classID }}" value="{{ $cls->classID }}">
                                    <label class="custom-control-label small font-weight-bold" for="cls_{{ $cls->classID }}">{{ $cls->class_name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="sx-ca-tt-section">
                        <h6 class="sx-ca-tt-section-title"><span>2.</span> Assign teacher responsibilities</h6>
                        <div id="teacherAssignmentsContainer">
                            <!-- Dynamic Rows -->
                        </div>
                        <button type="button" class="btn btn-link p-0 font-weight-bold small text-decoration-none mt-2" style="color: #940000;" onclick="addAssignmentRow()">
                            <i class="fas fa-plus-circle"></i> Add class assignment
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Save timetable</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Timetables Modal -->
<div class="modal fade sx-ca-modal" id="viewTimetablesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Character Assessment</div>
                    <h5 class="modal-title"><i class="fas fa-calendar-check"></i> Assessment schedules</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="sx-ca-tt-filters">
                    <div class="sx-ca-tt-field">
                        <label for="filterTtYear">Year</label>
                        <select class="form-control" id="filterTtYear" onchange="loadTimetables()">
                            <option value="">All years</option>
                            @foreach($academicYears as $ay)
                                <option value="{{ $ay->year }}"
                                    {{ (isset($defaultYear) && (int)$ay->year === (int)$defaultYear) ? 'selected' : '' }}>
                                    {{ $ay->year_name ?? $ay->year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sx-ca-tt-field">
                        <label for="filterTtTerm">Term</label>
                        <select class="form-control" id="filterTtTerm" onchange="loadTimetables()">
                            <option value="">All terms</option>
                            <option value="first_term">First Term</option>
                            <option value="second_term">Second Term</option>
                            <option value="all_terms">All Terms</option>
                        </select>
                    </div>
                </div>
                <div class="sx-ca-tt-list custom-scrollbar" id="timetablesListContainer">
                    <div class="sx-ca-tt-empty">Loading schedules…</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="sx-ca-loading" id="sxCaLoading" aria-live="polite" aria-busy="false" aria-hidden="true">
    <div class="sx-ca-load-bar"></div>
    <div class="sx-ca-load-box">
        <span class="sx-ca-load-dot"></span>
        <span class="sx-ca-load-text" id="sxCaLoadText">Loading…</span>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    document.querySelectorAll('.sx-ca-modal').forEach(function(m){
        if (m.parentElement !== document.body) document.body.appendChild(m);
    });
    window.sxCaShowLoading = function(text){
        var box = document.getElementById('sxCaLoading');
        var label = document.getElementById('sxCaLoadText');
        if (label && text) label.textContent = text;
        if (box) {
            box.classList.add('show');
            box.setAttribute('aria-busy', 'true');
            box.setAttribute('aria-hidden', 'false');
        }
    };
    window.sxCaHideLoading = function(){
        var box = document.getElementById('sxCaLoading');
        if (box) {
            box.classList.remove('show');
            box.setAttribute('aria-busy', 'false');
            box.setAttribute('aria-hidden', 'true');
        }
    };
})();
</script>
<script>
    const categoryModal = $('#categoryModal');
    const viewCategoriesModal = $('#viewCategoriesModal');
    const choicesModal = $('#choicesModal');
    const viewChoicesModal = $('#viewChoicesModal');
    const timetableModal = $('#timetableModal');
    const viewTimetablesModal = $('#viewTimetablesModal');

    $('#toggleSettingsBtn').on('click', function() {
        $('#expandedSettings').slideToggle(300);
    });

    let categoriesList = @json($categories);
    let choicesList = @json($globalChoices);
    const classesData = @json($classes);
    const subclassesData = @json($subclasses);
    const teachersData = @json($teachers);
    let categoriesLimit = {{ (int) ($categoriesLimit ?? 5) }};

    $('#saveCategoriesLimitBtn').on('click', function() {
        const val = parseInt($('#categoriesLimitInput').val(), 10);
        const $fb = $('#categoriesLimitFeedback');
        if (!val || val < 1 || val > 20) {
            $fb.removeClass('text-success').addClass('text-danger').text('Enter a limit between 1 and 20.');
            $('#categoriesLimitInput').css('border-color', '#dc3545');
            return;
        }
        const $btn = $(this);
        const original = $btn.html();
        $btn.prop('disabled', true).text('Saving...');
        $.ajax({
            url: '{{ route("update_character_categories_limit") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                character_categories_limit: val
            },
            success: function(res) {
                $btn.prop('disabled', false).html(original);
                if (res.success) {
                    categoriesLimit = res.character_categories_limit;
                    $('#categoriesLimitInput').css('border-color', '');
                    $fb.removeClass('text-danger').addClass('text-success').text(res.message || 'Saved.');
                } else {
                    $fb.removeClass('text-success').addClass('text-danger').text(res.message || 'Save failed.');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(original);
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                $fb.removeClass('text-success').addClass('text-danger').text(msg);
            }
        });
    });

    // --- CATEGORY ACTIONS ---
    function openAddCategoryModal() {
        $('#categoryModalTitle').text('DEFINE ASSESSMENT CATEGORIES');
        $('#categoryID').val('');
        $('#categoriesContainer').html('');
        addCategoryRow();
        $('#addMoreCategoryContainer').show();
        $('#editCategoryWarning').addClass('d-none');
        categoryModal.modal('show');
    }

    function addCategoryRow() {
        const row = `
            <div class="category-row row mb-3 align-items-center animate__animated animate__fadeIn">
                <div class="col-md-7">
                    <label class="small font-weight-bold text-uppercase pb-1" style="color:#666; font-size:10px;">Sector Name</label>
                    <input type="text" class="form-control category-name" placeholder="e.g., Cleanliness" required style="border-radius: 0;">
                </div>
                <div class="col-md-4">
                    <label class="small font-weight-bold text-uppercase pb-1" style="color:#666; font-size:10px;">Type</label>
                    <select class="form-control category-type" required style="border-radius: 0;">
                        <option value="choice">Choices</option>
                        <option value="text">Free Text</option>
                    </select>
                </div>
                <div class="col-md-1 text-center pt-3">
                    <button type="button" class="btn btn-link text-danger p-0 remove-cat-btn" onclick="$(this).closest('.category-row').remove(); toggleCatRemove();">
                        <i class="fa fa-times-circle fa-lg"></i>
                    </button>
                </div>
            </div>`;
        $('#categoriesContainer').append(row);
        toggleCatRemove();
    }

    function toggleCatRemove() {
        const rows = $('.category-row');
        $('.remove-cat-btn').toggle(rows.length > 1);
    }

    function openViewCategoriesModal() {
        let html = '';
        categoriesList.forEach((cat, index) => {
            html += `
                <tr style="border-left: 3px solid transparent;" onmouseover="this.style.borderLeft='3px solid #940000'; this.style.backgroundColor='#FFF5F5'" onmouseout="this.style.borderLeft='3px solid transparent'; this.style.backgroundColor='transparent'">
                    <td class="px-4 align-middle font-weight-bold">${index + 1}</td>
                    <td class="align-middle font-weight-bold" style="color: #2f2f2f;">${cat.name}</td>
                    <td class="align-middle">
                        <span class="badge px-3 py-2 text-white" style="border-radius:0; background: ${cat.type == 'choice' ? '#28a745' : '#007bff'}; font-size: 9px; font-weight: 800;">${cat.type.toUpperCase()}</span>
                    </td>
                    <td class="text-right px-4 align-middle">
                        <button class="btn btn-sm btn-link font-weight-bold" style="color: #2f2f2f;" onclick="openEditCategoryModal(${JSON.stringify(cat).replace(/"/g, '&quot;')})"><i class="fa fa-edit"></i> EDIT</button>
                        <button class="btn btn-sm btn-link font-weight-bold text-danger" onclick="deleteCategory(${cat.categoryID})"><i class="fa fa-trash"></i> DELETE</button>
                    </td>
                </tr>`;
        });
        if (categoriesList.length === 0) html = '<tr><td colspan="4" class="text-center py-5 text-muted font-weight-bold">No categories defined.</td></tr>';
        $('#categoriesTableBody').html(html);
        viewCategoriesModal.modal('show');
    }

    function openEditCategoryModal(cat) {
        viewCategoriesModal.modal('hide');
        $('#categoryModalTitle').text('EDIT ASSESSMENT CATEGORY');
        $('#categoryID').val(cat.categoryID);
        const row = `
            <div class="category-row row mb-2 align-items-center">
                <div class="col-md-7">
                    <label class="small font-weight-bold" style="color: #940000;">Sector Name</label>
                    <input type="text" class="form-control category-name" value="${cat.name}" required style="border-radius: 0;">
                </div>
                <div class="col-md-4">
                    <label class="small font-weight-bold" style="color: #940000;">Type</label>
                    <select class="form-control category-type" required style="border-radius: 0;">
                        <option value="choice" ${cat.type === 'choice' ? 'selected' : ''}>Choices</option>
                        <option value="text" ${cat.type === 'text' ? 'selected' : ''}>Free Text</option>
                    </select>
                </div>
                <div class="col-md-1"></div>
            </div>`;
        $('#categoriesContainer').html(row);
        $('#addMoreCategoryContainer').hide();
        $('#editCategoryWarning').removeClass('d-none');
        categoryModal.modal('show');
    }

    $('#categoryForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#categoryID').val();
        const data = id ? { _token: '{{ csrf_token() }}', name: $('.category-name').val(), type: $('.category-type').val() } : { _token: '{{ csrf_token() }}', categories: getCategoryRowsData() };
        const url = id ? `{{ url('update_assessment_category') }}/${id}` : `{{ route('store_assessment_category') }}`;
        
        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            beforeSend: function() { Swal.showLoading(); },
            success: handleResponse
        });
    });

    function getCategoryRowsData() {
        const categories = [];
        $('.category-row').each(function() {
            categories.push({ name: $(this).find('.category-name').val(), type: $(this).find('.category-type').val() });
        });
        return categories;
    }

    // --- CHOICE ACTIONS ---
    function openAddChoicesModal() {
        $('#choicesContainer').html('');
        if (choicesList.length > 0) {
            choicesList.forEach(c => addChoiceRow(c.choice_name, c.weight));
        } else {
            addChoiceRow();
        }
        choicesModal.modal('show');
    }

    function addChoiceRow(name = '', weight = 1) {
        const row = `
            <div class="choice-row row mb-3 align-items-center animate__animated animate__fadeIn">
                <div class="col-md-8">
                    <label class="small font-weight-bold text-uppercase pb-1" style="color:#666; font-size:10px;">Rating Label</label>
                    <input type="text" class="form-control choice-name" placeholder="e.g., Perfect" value="${name}" required style="border-radius: 0;">
                </div>
                <div class="col-md-3">
                    <label class="small font-weight-bold text-uppercase pb-1" style="color:#666; font-size:10px;">Rank/Weight</label>
                    <input type="number" class="form-control choice-weight" value="${weight}" min="1" required style="border-radius: 0;">
                </div>
                <div class="col-md-1 text-center pt-3">
                    <button type="button" class="btn btn-link text-danger p-0 remove-choice-btn" onclick="$(this).closest('.choice-row').remove(); toggleChoiceRemove();">
                        <i class="fa fa-times-circle fa-lg"></i>
                    </button>
                </div>
            </div>`;
        $('#choicesContainer').append(row);
        toggleChoiceRemove();
    }

    function toggleChoiceRemove() {
        const rows = $('.choice-row');
        $('.remove-choice-btn').toggle(rows.length > 1);
    }

    function openViewChoicesModal() {
        let html = '';
        choicesList.forEach(c => {
            html += `<tr onmouseover="this.style.backgroundColor='#FFF5F5'" onmouseout="this.style.backgroundColor='transparent'"><td class="align-middle font-weight-bold px-4 pt-3 pb-3" style="color: #940000; font-size:1.1rem;">${c.weight}</td><td class="align-middle font-weight-bold" style="color: #2f2f2f;">${c.choice_name}</td></tr>`;
        });
        if (choicesList.length === 0) html = '<tr><td colspan="2" class="py-5 text-muted font-weight-bold">No global ratings defined.</td></tr>';
        $('#choicesTableBody').html(html);
        viewChoicesModal.modal('show');
    }

    function loadStandardChoices() {
        const template = [
            { name: 'Perfect', weight: 1 }, { name: 'Excellent', weight: 2 }, { name: 'Very Good', weight: 3 },
            { name: 'Good', weight: 4 }, { name: 'Fair', weight: 5 }, { name: 'Poor', weight: 6 }
        ];
        $('#choicesContainer').html('');
        template.forEach(c => addChoiceRow(c.name, c.weight));
    }

    $('#choiceForm').on('submit', function(e) {
        e.preventDefault();
        const choices = [];
        $('.choice-row').each(function() {
            choices.push({ name: $(this).find('.choice-name').val(), weight: $(this).find('.choice-weight').val() });
        });
        $.ajax({
            url: `{{ route('store_assessment_choice') }}`,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', choices },
            beforeSend: function() { Swal.showLoading(); },
            success: handleResponse
        });
    });

    // --- TIMETABLE ACTIONS ---
    function openAddTimetableModal() {
        $('#timetableForm')[0].reset();
        $('#ttID').val('');
        $('#teacherAssignmentsContainer').html('');
        $('#selectAllClasses').prop('checked', false);
        $('.class-selector').prop('checked', false);
        addAssignmentRow();
        timetableModal.modal('show');
    }

    $('#selectAllClasses').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.class-selector').prop('checked', isChecked).trigger('change');
    });

    $('.class-selector').on('change', function() {
        syncClassDropdowns();
    });

    function syncClassDropdowns() {
        const selectedClasses = [];
        $('.class-selector:checked').each(function() {
            selectedClasses.push({ 
                id: $(this).val(), 
                name: $(this).closest('div').find('label').text().trim() 
            });
        });

        $('.tt-class-select').each(function() {
            const currentSelect = $(this);
            const currentVal = currentSelect.val();
            
            let options = '<option value="">Select Target Class</option>';
            selectedClasses.forEach(c => {
                options += `<option value="${c.id}" ${c.id == currentVal ? 'selected' : ''}>${c.name}</option>`;
            });
            currentSelect.html(options);
        });
        checkClassAvailability();
    }

    function checkClassAvailability() {
        const assignedClasses = [];
        $('.tt-class-select').each(function() {
            const val = $(this).val();
            if (val) assignedClasses.push(val);
        });

        $('.tt-class-select').each(function() {
            const currentSelect = $(this);
            const currentVal = currentSelect.val();

            currentSelect.find('option').each(function() {
                const opt = $(this);
                const val = opt.val();
                if (!val) return;

                const isAlreadySelected = assignedClasses.includes(val) && val != currentVal;
                if (isAlreadySelected) {
                    opt.text(opt.text().replace(' (Assigned)', '') + ' (Assigned)');
                    opt.css({ 'color': '#999', 'font-style': 'italic' });
                } else {
                    opt.text(opt.text().replace(' (Assigned)', ''));
                    opt.css({ 'color': '#000', 'font-style': 'normal' });
                }
            });

            // Add visual feedback to the row if it's "Ready" (fully assigned)
            const row = currentSelect.closest('.assignment-row');
            if (currentVal && row.find('.teacher-badge').length > 0) {
                row.css({
                    'background-color': '#f8fff9',
                    'box-shadow': '0 4px 15px rgba(40, 167, 69, 0.1)',
                    'border-color': '#28a745'
                });
                if (!row.find('.ready-badge').length) {
                    row.append('<span class="badge badge-success ready-badge" style="position: absolute; right: 40px; top: 10px; border-radius: 0; font-size: 10px;">READY <i class="fa fa-check"></i></span>');
                }
            } else {
                row.css({
                    'background-color': '#fff',
                    'box-shadow': 'none',
                    'border-color': '#ced4da'
                });
                row.find('.ready-badge').remove();
            }
        });
    }

    function addAssignmentRow() {
        const rowId = 'row_' + Date.now();
        const selectedClasses = [];
        $('.class-selector:checked').each(function() {
            const id = $(this).val();
            const name = $(this).closest('div').find('label').text().trim();
            selectedClasses.push({ id, name });
        });

        if (selectedClasses.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Classes Selected',
                text: 'Please select at least one target class first from step 1.',
                confirmButtonColor: '#940000'
            });
            return;
        }

        let classOptions = '<option value="">Select Target Class</option>';
        selectedClasses.forEach(c => {
            classOptions += `<option value="${c.id}">${c.name}</option>`;
        });

        const row = `
            <div class="assignment-row mb-3 p-3 bg-white shadow-sm border animate__animated animate__fadeInUp" id="${rowId}" style="position: relative; border-left: 5px solid #940000 !important;">
                <button type="button" class="close text-danger" onclick="$('#${rowId}').remove()" style="position: absolute; right: 10px; top: 10px; font-size: 1.2rem; z-index: 10;">&times;</button>
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">1. Target Class</label>
                        <select class="form-control form-control-sm tt-class-select" required onchange="filterTtSubclasses('${rowId}', this.value); checkClassAvailability();" style="border-radius: 0; font-weight: bold;">
                            ${classOptions}
                        </select>
                    </div>
                    <div class="col-md-3 border-left">
                        <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">2. Subclass</label>
                        <select class="form-control form-control-sm tt-subclass-select" style="border-radius: 0;">
                            <option value="all">Apply to All Subclasses</option>
                        </select>
                    </div>
                    <div class="col-md-6 border-left">
                        <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">3. Assign Teachers</label>
                        <div class="teacher-list d-flex flex-wrap gap-1 mb-2 p-2 border bg-light" id="teachers_${rowId}" style="min-height: 40px; border-style: dashed !important; background-color: #fcfcfc;">
                            <!-- Selected teachers badges go here -->
                        </div>
                        <div class="input-group input-group-sm">
                            <select class="form-control tt-teacher-select" style="border-radius: 0;" onchange="if(this.value){ addTeacherToAsgn('${rowId}'); }">
                                <option value="">Choose Teacher...</option>
                                ${getTeacherOptions()}
                            </select>
                            <div class="input-group-append">
                                <button class="btn btn-outline-danger font-weight-bold" type="button" onclick="addTeacherToAsgn('${rowId}')" style="border-radius: 0; border: 1px solid #ced4da; border-left: none; background: #940000; color: white;">+ ADD</button>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 10px;">Chagua mwalimu — ataongezwa kiotomatiki. Lazima badge ionekane hapo juu.</small>
                    </div>
                    <div class="row mt-3 border-top pt-3">
                        <div class="col-md-12">
                            <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">4. Select Assessment Sectors (Order of Assessment), max <span class="cat-limit-label">${categoriesLimit}</span></label>
                            <div class="d-flex flex-wrap gap-2 category-selection-grid" id="categories_${rowId}">
                                ${getCategoryCheckboxesHtml(rowId)}
                            </div>
                            <div class="category-limit-error text-danger font-weight-bold small mt-1" id="cat_limit_err_${rowId}" style="display:none;"></div>
                        </div>
                    </div>
                </div>
            </div>`;
        $('#teacherAssignmentsContainer').append(row);
    }

    function normalizeSelectedCategoryIds(selectedCategories) {
        if (!Array.isArray(selectedCategories) || !selectedCategories.length) return [];
        // Support both plain IDs and {categoryID, number} objects, keep order
        const sorted = selectedCategories.slice().sort((a, b) => {
            const ao = (typeof a === 'object' && a !== null) ? (a.number || 0) : 0;
            const bo = (typeof b === 'object' && b !== null) ? (b.number || 0) : 0;
            return ao - bo;
        });
        return sorted.map(item => {
            if (typeof item === 'object' && item !== null) {
                return String(item.categoryID ?? item.id ?? '');
            }
            return String(item);
        }).filter(Boolean);
    }

    function getCategoryCheckboxesHtml(rowId, selectedCategories = []) {
        let html = '';
        const selectedIds = normalizeSelectedCategoryIds(selectedCategories);
        categoriesList.forEach(cat => {
            const selectedIdx = selectedIds.indexOf(cat.categoryID.toString());
            const isChecked = selectedIdx !== -1;
            const sequenceNum = isChecked ? selectedIdx + 1 : '';
            
            html += `
                <div class="category-checkbox-item p-2 border mb-2 d-flex align-items-center bg-white cursor-pointer" 
                     onclick="handleCategoryToggle('${rowId}', ${cat.categoryID})" 
                     style="min-width: 180px; border-radius: 0; transition: 0.3s; position: relative;"
                     id="cat_wrap_${rowId}_${cat.categoryID}">
                    <div class="custom-control custom-checkbox mr-2 pointer-events-none">
                        <input type="checkbox" class="custom-control-input cat-check" 
                               id="check_${rowId}_${cat.categoryID}" 
                               data-id="${cat.categoryID}" 
                               ${isChecked ? 'checked' : ''}>
                        <label class="custom-control-label" for="check_${rowId}_${cat.categoryID}"></label>
                    </div>
                    <span class="small font-weight-bold" style="font-size: 11px;">${cat.name}</span>
                    <span class="seq-badge badge badge-dark ml-auto" style="border-radius: 0; display: ${isChecked ? 'inline-block' : 'none'};">${sequenceNum}</span>
                </div>`;
        });
        return html;
    }

    function clearCategoryLimitError(rowId) {
        const $err = $(`#cat_limit_err_${rowId}`);
        $err.hide().text('');
        $(`#categories_${rowId}`).css('border', '');
    }

    function showCategoryLimitError(rowId) {
        const $err = $(`#cat_limit_err_${rowId}`);
        $err.show().text(`Haiwezi: max categories limit ni ${categoriesLimit}. Ondoa category nyingine kwanza.`);
        $(`#categories_${rowId}`).css('border', '1px solid #dc3545');
    }

    function handleCategoryToggle(rowId, catId) {
        const checkbox = $(`#check_${rowId}_${catId}`);
        const wrapper = $(`#cat_wrap_${rowId}_${catId}`);
        const badge = wrapper.find('.seq-badge');
        
        const isCurrentlyChecked = checkbox.is(':checked');
        
        if (!isCurrentlyChecked) {
            const willBe = $(`#categories_${rowId} .cat-check:checked`).length + 1;
            if (willBe > categoriesLimit) {
                showCategoryLimitError(rowId);
                return;
            }
            clearCategoryLimitError(rowId);

            // Check it
            checkbox.prop('checked', true);
            wrapper.addClass('border-danger').css('background-color', '#fff5f5');
            
            const currentSelectedCount = $(`#categories_${rowId} .cat-check:checked`).length;
            badge.text(currentSelectedCount).show();
        } else {
            // Uncheck it
            const currentNum = parseInt(badge.text());
            checkbox.prop('checked', false);
            wrapper.removeClass('border-danger').css('background-color', '#fff');
            badge.hide().text('');
            clearCategoryLimitError(rowId);
            
            // Reorder others
            $(`#categories_${rowId} .seq-badge`).each(function() {
                const num = parseInt($(this).text());
                if (num > currentNum) {
                    $(this).text(num - 1);
                }
            });
        }
    }

    function getTeacherOptions() {
        let options = '';
        teachersData.forEach(t => {
            options += `<option value="${t.id}">${t.first_name} ${t.last_name}</option>`;
        });
        return options;
    }

    function filterTtSubclasses(rowId, classId) {
        let options = '<option value="all">Apply to All Subclasses</option>';
        const filtered = subclassesData.filter(s => s.classID == classId);
        filtered.forEach(s => {
            options += `<option value="${s.subclassID}">${s.subclass_name}</option>`;
        });
        $('#' + rowId + ' .tt-subclass-select').html(options);
    }

    // addTeacherToAsgn is defined below (after checkTeacherAvailability)

    $('#timetableForm').on('submit', function(e) {
        e.preventDefault();

        const yearOption = $('#ttYear').val();
        if (!yearOption || yearOption === '') {
            Swal.fire('Error', 'Tafadhali chagua mwaka wa masomo.', 'error');
            $('#ttYear').css('border-color', '#940000').focus();
            return;
        }

        const targetClasses = [];
        $('.class-selector:checked').each(function() {
            targetClasses.push($(this).val());
        });

        if (targetClasses.length === 0) {
            Swal.fire('Error', 'Please select at least one target class', 'error');
            return;
        }

        let limitExceeded = false;
        $('.assignment-row').each(function() {
            const rowId = $(this).attr('id');
            const checkedCount = $(`#categories_${rowId} .cat-check:checked`).length;
            if (checkedCount > categoriesLimit) {
                showCategoryLimitError(rowId);
                limitExceeded = true;
            }
        });
        if (limitExceeded) {
            Swal.fire({
                icon: 'error',
                title: 'Categories Limit',
                text: `Haiwezi kuchagua zaidi ya ${categoriesLimit} assessment categories.`,
                confirmButtonColor: '#940000'
            });
            return;
        }

        if ($('.assignment-row').length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Assignment required',
                text: 'Bofya "ADD CLASS ASSIGNMENT", chagua class na mwalimu, kisha hakikisha badge ya mwalimu inaonekana.',
                confirmButtonColor: '#940000'
            });
            return;
        }

        const assignments = [];
        let missingClass = false;
        let missingTeacher = false;
        $('.assignment-row').each(function() {
            const rowId = $(this).attr('id');
            const classID = $(this).find('.tt-class-select').val();
            const subclassID = $(this).find('.tt-subclass-select').val();
            const teacherBadges = $(this).find('.teacher-badge');

            if (!classID) {
                missingClass = true;
                return;
            }
            if (teacherBadges.length === 0) {
                missingTeacher = true;
                return;
            }
            
            teacherBadges.each(function() {
                // Get categories in order
                const catPairs = [];
                $(`#categories_${rowId} .cat-check:checked`).each(function() {
                    const cid = $(this).data('id');
                    const order = parseInt($(`#cat_wrap_${rowId}_${cid} .seq-badge`).text());
                    catPairs.push({ id: cid, order: order });
                });
                catPairs.sort((a, b) => a.order - b.order);
                const finalSelectedCategories = catPairs.map(p => ({
                    categoryID: p.id,
                    number: p.order
                }));

                assignments.push({
                    classID: classID,
                    subclassID: subclassID,
                    teacherID: $(this).data('id'),
                    selected_categories: finalSelectedCategories
                });
            });
        });

        if (missingClass) {
            Swal.fire({
                icon: 'error',
                title: 'Class required',
                text: 'Chagua target class kwenye kila assignment row.',
                confirmButtonColor: '#940000'
            });
            return;
        }

        if (missingTeacher || assignments.length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Teacher required',
                text: 'Chagua mwalimu kwenye dropdown — badge lazima ionekane chini ya "Assign Teachers". Bila hii, account ya mwalimu haitaona assessment.',
                confirmButtonColor: '#940000'
            });
            return;
        }

        const data = {
            _token: '{{ csrf_token() }}',
            timetableID: $('#ttID').val(),
            year: $('#ttYear').val(),
            term: $('#ttTerm').val(),
            start_date: $('#ttStart').val(),
            end_date: $('#ttEnd').val(),
            target_classes: targetClasses,
            assignments: assignments
        };

        const jsonData = {
            timetableID: data.timetableID,
            year: data.year,
            term: data.term,
            start_date: data.start_date,
            end_date: data.end_date,
            target_classes: data.target_classes,
            assignments: data.assignments
        };

        $.ajax({
            url: `{{ route('store_assessment_timetable') }}`,
            type: 'POST',
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            data: JSON.stringify(jsonData),
            beforeSend: function() { Swal.showLoading(); },
            success: handleResponse,
            error: function(xhr) {
                Swal.close();
                let msg = 'An error occurred. Please try again.';
                try {
                    const res = JSON.parse(xhr.responseText);
                    msg = res.message || msg;
                } catch(e) {}
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            }
        });
    });

    function openViewTimetablesModal() {
        loadTimetables();
        viewTimetablesModal.modal('show');
    }

    function loadTimetables() {
        const year = $('#filterTtYear').val();
        const term = $('#filterTtTerm').val();
        $('#timetablesListContainer').html('<div class="sx-ca-tt-empty">Loading schedules…</div>');

        $.get(`{{ url('get_assessment_timetables') }}`, { year, term }, function(res) {
            if (res.success) {
                renderTimetables(res.timetables || []);
            } else {
                $('#timetablesListContainer').html('<div class="sx-ca-tt-empty">Could not load schedules.</div>');
            }
        }).fail(function() {
            $('#timetablesListContainer').html('<div class="sx-ca-tt-empty">Could not load schedules.</div>');
        });
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return dateString;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
    }

    function renderTimetables(timetables) {
        if (!timetables.length) {
            $('#timetablesListContainer').html('<div class="sx-ca-tt-empty">No schedules found for the selected filters.</div>');
            return;
        }

        let html = '';
        timetables.forEach(tt => {
            const ay = tt.academic_year || tt.academicYear;
            const yearLabel = ay ? (ay.year_name || ay.year) : 'N/A';
            const termLabel = tt.term ? tt.term.replace(/_/g, ' ') : 'N/A';
            const targetClassIds = Array.isArray(tt.target_classes) ? tt.target_classes.map(id => parseInt(id, 10)) : [];
            const classBadges = targetClassIds.length > 0
                ? targetClassIds.map(id => {
                    const found = classesData.find(c => c.classID == id);
                    const name = found ? found.class_name : '#' + id;
                    return '<span class="sx-ca-tt-badge">' + name + '</span>';
                }).join('')
                : '<span class="small">None</span>';
            const assignmentRows = renderAssignmentTableRows(tt.assignments);

            html += `
                <div class="sx-ca-tt-card">
                    <div class="sx-ca-tt-card-top">
                        <div>
                            <h5 class="sx-ca-tt-title">${termLabel} · ${yearLabel}</h5>
                            <p class="sx-ca-tt-meta">
                                <i class="fas fa-calendar-alt"></i>${formatDate(tt.start_date)} – ${formatDate(tt.end_date)}
                            </p>
                            <span class="sx-ca-tt-label">Target classes</span>
                            <div>${classBadges}</div>
                        </div>
                        <div class="sx-ca-tt-actions">
                            <button type="button" class="btn btn-sm btn-secondary" onclick="openEditTimetable(${tt.timetableID})">Edit</button>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="deleteTimetable(${tt.timetableID})" style="border-color:#f5c6cb;color:#b71c1c;">Delete</button>
                        </div>
                    </div>
                    <span class="sx-ca-tt-label">Assigned teachers &amp; groups</span>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0 small">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Subclass</th>
                                    <th>Teachers</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${assignmentRows || '<tr><td colspan="3" class="text-center py-3">No teacher assignments.</td></tr>'}
                            </tbody>
                        </table>
                    </div>
                </div>`;
        });
        $('#timetablesListContainer').html(html);
    }

    function renderAssignmentTableRows(assignments) {
        const grouped = {};
        if (assignments && Array.isArray(assignments)) {
            assignments.forEach(a => {
                const ttClass = a.class || a.Class;
                const className = (ttClass ? ttClass.class_name : 'N/A');
                const ttSubclass = a.subclass || a.Subclass;
                const key = className + ' - ' + (ttSubclass ? ttSubclass.subclass_name : 'All');
                if (!grouped[key]) grouped[key] = { class: ttClass, subclass: ttSubclass, teachers: [] };
                
                const ttTeacher = a.teacher || a.Teacher;
                const fullName = ttTeacher ? `${ttTeacher.first_name} ${ttTeacher.last_name}` : 'N/A';
                const teacherId = ttTeacher ? ttTeacher.id : null;
                if (teacherId) {
                    grouped[key].teachers.push({ id: teacherId, name: fullName });
                }
            });
        }

        let rows = '';
        for (const key in grouped) {
            const className = grouped[key].class ? grouped[key].class.class_name : 'N/A';
            rows += `
                <tr>
                    <td class="font-weight-bold">${className}</td>
                    <td>${grouped[key].subclass ? grouped[key].subclass.subclass_name : '<span class="sx-ca-tt-badge">All</span>'}</td>
                    <td>${grouped[key].teachers.map(t => t.name).join(', ') || '—'}</td>
                </tr>`;
        }
        return rows;
    }

    function openEditTimetable(id) {
        $.get(`{{ url('get_assessment_timetables') }}`, { id: id }, function(res) {
            if (res.success && res.timetables.length > 0) {
                const tt = res.timetables[0];
                viewTimetablesModal.modal('hide');
                
                $('#timetableForm')[0].reset();
                $('#ttID').val(tt.timetableID);
                $('#ttYear').val(tt.year);
                $('#ttTerm').val(tt.term);
                $('#ttStart').val(tt.start_date);
                $('#ttEnd').val(tt.end_date);
                
                $('.class-selector').prop('checked', false);
                if (tt.target_classes) {
                    tt.target_classes.forEach(cid => {
                        $(`#cls_${cid}`).prop('checked', true);
                    });
                }
                
                $('#teacherAssignmentsContainer').html('');
                const rowGroups = {};
                const assignments = tt.assignments || tt.Assignments;
                if (assignments) {
                    assignments.forEach(a => {
                        const classID = a.classID || a.ClassID;
                        const subclassID = a.subclassID || a.SubclassID;
                        const key = classID + '_' + (subclassID || 'all');
                        if (!rowGroups[key]) rowGroups[key] = { 
                            classID: classID, 
                            subclassID: subclassID || 'all', 
                            teachers: [],
                            selected_categories: a.selected_categories || []
                        };
                        rowGroups[key].teachers.push(a.teacher || a.Teacher);
                    });
                }
                
                for (const key in rowGroups) {
                    const grp = rowGroups[key];
                    const rowId = 'row_' + Date.now() + Math.random().toString(36).substr(2, 5);
                    let classOptions = '<option value="">Select Main Class</option>';
                    classesData.forEach(c => {
                        classOptions += `<option value="${c.classID}" ${c.classID == grp.classID ? 'selected' : ''}>${c.class_name}</option>`;
                    });

                    const row = `
                        <div class="assignment-row mb-3 p-3 bg-white shadow-sm border animate__animated animate__fadeInUp" id="${rowId}" style="position: relative; border-left: 5px solid #940000 !important;">
                            <button type="button" class="close text-danger" onclick="$('#${rowId}').remove()" style="position: absolute; right: 10px; top: 10px; font-size: 1.2rem; z-index: 10;">&times;</button>
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">1. Target Class</label>
                                    <select class="form-control form-control-sm tt-class-select" required onchange="filterTtSubclasses('${rowId}', this.value); checkClassAvailability();" style="border-radius: 0; font-weight: bold;">
                                        ${classOptions}
                                    </select>
                                </div>
                                <div class="col-md-3 border-left">
                                    <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">2. Subclass</label>
                                    <select class="form-control form-control-sm tt-subclass-select" style="border-radius: 0;">
                                        ${getTtSubclassOptions(grp.classID, grp.subclassID)}
                                    </select>
                                </div>
                                <div class="col-md-6 border-left">
                                    <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">3. Assign Teachers</label>
                                    <div class="teacher-list d-flex flex-wrap gap-1 mb-2 p-2 border bg-light" id="teachers_${rowId}" style="min-height: 40px; border-style: dashed !important; background-color: #fcfcfc;">
                                        ${grp.teachers.map(t => `
                                            <span class="badge teacher-badge px-3 py-2 text-white d-flex align-items-center gap-2" data-id="${t.id}" style="background: #940000; border-radius: 0; font-size: 11px;">
                                                ${t.first_name} ${t.last_name}
                                                <i class="fa fa-times cursor-pointer" onclick="$(this).parent().remove(); checkTeacherAvailability();"></i>
                                            </span>
                                        `).join('')}
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <select class="form-control tt-teacher-select" style="border-radius: 0;" onchange="if(this.value){ addTeacherToAsgn('${rowId}'); }">
                                            <option value="">Choose Teacher...</option>
                                            ${getTeacherOptions()}
                                        </select>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-danger font-weight-bold" type="button" onclick="addTeacherToAsgn('${rowId}')" style="border-radius: 0; border: 1px solid #ced4da; border-left: none; background: #940000; color: white;">+ ADD</button>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 10px;">Chagua mwalimu — ataongezwa kiotomatiki. Lazima badge ionekane hapo juu.</small>
                                </div>
                            </div>
                            <div class="row mt-3 border-top pt-3">
                                <div class="col-md-12">
                                    <label class="small font-weight-bold text-uppercase" style="font-size: 9px; color: #940000;">4. Select Assessment Sectors (Order of Assessment), max <span class="cat-limit-label">${categoriesLimit}</span></label>
                                    <div class="d-flex flex-wrap gap-2 category-selection-grid" id="categories_${rowId}">
                                        ${getCategoryCheckboxesHtml(rowId, normalizeSelectedCategoryIds(grp.selected_categories || []))}
                                    </div>
                                    <div class="category-limit-error text-danger font-weight-bold small mt-1" id="cat_limit_err_${rowId}" style="display:none;"></div>
                                </div>
                            </div>
                        </div>`;
                    $('#teacherAssignmentsContainer').append(row);
                }
                
                checkTeacherAvailability();
                timetableModal.modal('show');
            }
        });
    }

    function getTtSubclassOptions(classId, selectedId = 'all') {
        let options = `<option value="all" ${selectedId == 'all' ? 'selected' : ''}>Apply to All Subclasses</option>`;
        const filtered = subclassesData.filter(s => s.classID == classId);
        filtered.forEach(s => {
            options += `<option value="${s.subclassID}" ${selectedId == s.subclassID ? 'selected' : ''}>${s.subclass_name}</option>`;
        });
        return options;
    }

    function checkTeacherAvailability() {
        const assignedIds = [];
        $('.teacher-badge').each(function() {
            assignedIds.push(parseInt($(this).data('id')));
        });

        $('.tt-teacher-select option').each(function() {
            const id = $(this).val();
            if (id && assignedIds.includes(parseInt(id))) {
                if (!$(this).text().includes('(Assigned)')) {
                    $(this).text($(this).text() + ' (Assigned)');
                }
                $(this).css({ 'color': '#999', 'font-style': 'italic', 'opacity': '0.7' });
            } else {
                $(this).text($(this).text().replace(' (Assigned)', ''));
                $(this).css({ 'color': '#000', 'font-style': 'normal', 'opacity': '1' });
            }
        });
    }

    // Call checkTeacherAvailability whenever a badge is added or removed
    function addTeacherToAsgn(rowId) {
        const select = $('#' + rowId + ' .tt-teacher-select');
        const teacherId = select.val();
        if (!teacherId) return;

        const teacherName = select.find('option:selected').text().replace(' (Assigned)', '');
        
        if ($(`#${rowId} .teacher-badge[data-id="${teacherId}"]`).length) return;

        const badge = `
            <span class="badge teacher-badge px-3 py-2 text-white d-flex align-items-center gap-2" data-id="${teacherId}" style="background: #940000; border-radius: 0; font-size: 11px;">
                ${teacherName}
                <i class="fa fa-times cursor-pointer" onclick="$(this).parent().remove(); checkTeacherAvailability();"></i>
            </span>`;
        $('#teachers_' + rowId).append(badge);
        select.val('');
        checkTeacherAvailability();
        checkClassAvailability();
    }

    function deleteTimetable(id) {
        Swal.fire({
            title: 'Delete Timetable?',
            text: "This will remove the current assessment schedule.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            confirmButtonText: 'Yes, Delete'
        }).then((res) => {
            if (res.isConfirmed) {
                $.ajax({ url: `{{ url('delete_assessment_timetable') }}/${id}`, type: 'DELETE', data: { _token: '{{ csrf_token() }}' }, success: handleResponse });
            }
        });
    }

    function handleResponse(res) {
        if (res.success) {
            Swal.fire({ icon: 'success', title: 'Action Successful', text: res.message, showConfirmButton: false, timer: 1500 });
            // Instead of reloading, we refresh the UI parts
            if (timetableModal.is(':visible')) timetableModal.modal('hide');
            if (viewTimetablesModal.is(':visible')) loadTimetables();
        } else {
            Swal.fire({ icon: 'error', title: 'System Error', text: res.message });
        }
    }

    function deleteCategory(id) {
        Swal.fire({
            title: 'Delete this category?',
            text: "All associated progress data will be permanently removed.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            confirmButtonText: 'Yes, Delete Permanentally'
        }).then((res) => {
            if (res.isConfirmed) {
                $.ajax({ url: `{{ url('delete_assessment_category') }}/${id}`, type: 'DELETE', data: { _token: '{{ csrf_token() }}' }, success: handleResponse });
            }
        });
    }

    /* Character Assessment Dashboard JS */
    let myCategoryChart = null;

    $(document).ready(function() {

        function loadReportTimetables() {
            const termID = $('#filterTerm').val();
            const year = $('#filterYear').val();
            if (!termID) {
                $('#filterTimetable').html('<option value="">-- Select Period --</option>').prop('disabled', true);
                $('#filterClass').html('<option value="">-- Select Class --</option>').prop('disabled', true);
                return;
            }

            $('#filterTimetable').html('<option value="">Loading periods...</option>').prop('disabled', true);
            $('#filterClass').html('<option value="">-- Select Class --</option>').prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.character.timetables_by_term') }}",
                type: 'GET',
                data: { termID: termID, year: year },
                success: function(res) {
                    if (res.success) {
                        let html = '<option value="">-- Select Period --</option>';
                        res.timetables.forEach(t => {
                            html += `<option value="${t.timetableID}">${formatDate(t.start_date)} - ${formatDate(t.end_date)}</option>`;
                        });
                        $('#filterTimetable').html(html).prop('disabled', false);
                    }
                }
            });
        }

        // Year / Term filter change -> Load Timetables
        $('#filterYear').on('change', function() {
            if ($('#filterTerm').val()) {
                loadReportTimetables();
            }
        });
        $('#filterTerm').on('change', loadReportTimetables);

        // Timetable change -> Load Classes
        $('#filterTimetable').on('change', function() {
            const ttID = $(this).val();
            if(!ttID) {
                $('#filterClass').val("").prop('disabled', true);
                return;
            }

            // Show loading state
            $('#filterClass').html('<option value="">Loading classes...</option>').prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.character.classes_by_timetable') }}",
                type: 'GET',
                data: { timetableID: ttID },
                success: function(res) {
                    if(res.success) {
                        let html = '<option value="">-- Select Class --</option>';
                        res.classes.forEach(c => {
                            html += `<option value="${c.classID}">${c.class_name}</option>`;
                        });
                        $('#filterClass').html(html).prop('disabled', false);
                    }
                }
            });
        });

        // Search Report
        $('#searchReportBtn').on('click', function() {
            const ttID = $('#filterTimetable').val();
            const classID = $('#filterClass').val();

            if(!ttID || !classID) {
                Swal.fire('Filter Missing', 'Please select both Period and Class.', 'warning');
                return;
            }

            $('#dashboardWelcome').hide();
            $('#dashboardReportSection').hide();
            $('#reportLoading').show();
            if (typeof window.sxCaShowLoading === 'function') window.sxCaShowLoading('Compiling report…');

            $.ajax({
                url: "{{ route('admin.character.report_data') }}",
                type: 'GET',
                data: { timetableID: ttID, classID: classID },
                success: function(res) {
                    $('#reportLoading').hide();
                    if (typeof window.sxCaHideLoading === 'function') window.sxCaHideLoading();
                    if(res.success) {
                        displayReport(res);
                        $('#dashboardReportSection').fadeIn(300);
                    } else {
                        Swal.fire('No Data', res.message || 'No Active enrollments for the selected academic year.', 'info');
                        $('#dashboardWelcome').show();
                    }
                },
                error: function(xhr) {
                    $('#reportLoading').hide();
                    if (typeof window.sxCaHideLoading === 'function') window.sxCaHideLoading();
                    const msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Internal Server error.';
                    Swal.fire(xhr.status === 422 ? 'No Active Enrollment' : 'Error', msg, xhr.status === 422 ? 'info' : 'error');
                    $('#dashboardWelcome').show();
                }
            });
        });

        // Local Search
        $('#studentSearch').on('keyup', function() {
            const val = $(this).val().toLowerCase();
            let count = 0;
            $('#studentReportBody tr').each(function() {
                const text = $(this).text().toLowerCase();
                if(text.indexOf(val) > -1) {
                    $(this).show();
                    count++;
                } else {
                    $(this).hide();
                }
            });
            $('#displayedCount').text(count);
        });
    });

    function displayReport(data) {
        // 1. Stats
        $('#statTotalStudents').text(data.summary.total);
        $('#statMales').text(data.summary.males);
        $('#statFemales').text(data.summary.females);
        $('#statAssessed').text(data.summary.assessed);
        $('#statPending').text(data.summary.pending);
        
        $('#totalClassCount').text(data.summary.total);
        if (data.studentList) {
            $('#displayedCount').text(data.studentList.length);
        }

        // Note: cohort is Active enrollments for header-selected academic year
        if (!$('#caEnrollmentNote').length) {
            $('#dashboardReportSection .card-header').first().append(
                '<div id="caEnrollmentNote" class="small text-muted mt-2"><i class="fa fa-info-circle"></i> Counts and list use <strong>Active enrollments</strong> for the academic year selected in the header.</div>'
            );
        }

        // 2. Pending List
        renderPendingStudents(data.studentList);

        // 3. Chart
        renderChart(data);

        // 4. Stats Table
        renderStatsTable(data);

        // 5. Student List
        renderStudentTable(data);
    }

    function togglePendingList() {
        $('#pendingStudentsWrapper').slideToggle();
    }

    function renderPendingStudents(list) {
        const pending = list.filter(s => !s.is_ready);
        let html = '';
        if (pending.length === 0) {
            html = '<tr><td colspan="4" class="text-center py-3 text-success font-weight-bold">All students have been assessed!</td></tr>';
        } else {
            pending.forEach(s => {
                html += `
                    <tr class="small">
                        <td class="pl-3 font-weight-bold text-danger">${s.admission_number}</td>
                        <td class="font-weight-bold">${s.first_name} ${s.last_name}</td>
                        <td>${s.gender}</td>
                        <td class="text-right pr-3"><span class="badge badge-danger">PENDING</span></td>
                    </tr>
                `;
            });
        }
        $('#pendingStudentsBody').html(html);
    }

    function renderChart(data) {
        if (myCategoryChart) {
            myCategoryChart.destroy();
            myCategoryChart = null;
        }

        const hasData = data.chartData && data.chartData.length > 0 && data.allChoices && data.allChoices.length > 0;
        if (!hasData) {
            $('#categoryChartWrap').addClass('d-none');
            $('#categoryChartEmpty').removeClass('d-none');
            return;
        }

        $('#categoryChartEmpty').addClass('d-none');
        $('#categoryChartWrap').removeClass('d-none');

        const ctx = document.getElementById('categoryChart').getContext('2d');
        const datasets = data.allChoices.map((choice, index) => {
            const colors = ['#940000', '#2f2f2f', '#0d47a1', '#146c2e', '#b26a00', '#17a2b8'];
            return {
                label: choice.choice_name,
                backgroundColor: colors[index % colors.length],
                data: data.chartData.map(cat => {
                    const found = cat.choices.find(c => c.name === choice.choice_name);
                    return found ? found.count : 0;
                })
            };
        });

        myCategoryChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.chartData.map(c => c.category_name),
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 12, padding: 10, font: { weight: 'bold', size: 11 } } }
                }
            }
        });
    }

    function renderStatsTable(data) {
        const hasStats = data.statsTable && data.statsTable.length > 0 && data.allChoices && data.allChoices.length > 0;
        if (!hasStats) {
            $('#statsTableWrap').addClass('d-none');
            $('#statsTableEmpty').removeClass('d-none');
            $('#statsTableHeader').html('<th>Category</th>');
            $('#statsTableBody').html('');
            return;
        }

        $('#statsTableEmpty').addClass('d-none');
        $('#statsTableWrap').removeClass('d-none');

        let headerHtml = '<th>Category</th>';
        data.allChoices.forEach(c => {
            headerHtml += `<th>${c.choice_name} (%)</th>`;
        });
        $('#statsTableHeader').html(headerHtml);

        let bodyHtml = '';
        data.statsTable.forEach(row => {
            bodyHtml += `<tr><td class="font-weight-bold">${row.category}</td>`;
            row.choices.forEach(ch => {
                bodyHtml += `
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1 me-2" style="height: 6px; border-radius:0;">
                                <div class="progress-bar" style="width: ${ch.percentage}%; background-color:#940000;"></div>
                            </div>
                            <span class="font-weight-bold">${ch.percentage}%</span>
                        </div>
                    </td>`;
            });
            bodyHtml += '</tr>';
        });
        $('#statsTableBody').html(bodyHtml);
    }

    function renderStudentTable(data) {
        let html = '';
        data.studentList.forEach(s => {
            const fullName = `${s.first_name} ${s.last_name}`;
            const photo = s.photo ? `{{ asset('userImages/') }}/${s.photo}` : (s.gender === 'Female' ? `{{ asset('images/female.png') }}` : `{{ asset('images/male.png') }}`);
            const status = s.is_ready ? `<span class="badge badge-success px-3 py-1" style="border-radius:0;">ASSESSED</span>` : `<span class="badge badge-light text-muted border px-3 py-1" style="border-radius:0;">PENDING</span>`;
            const enrStatus = s.enrollment_status || 'Active';
            const enrBadge = enrStatus === 'Active'
                ? '<span class="badge badge-success ml-1" style="border-radius:0; font-size:10px;">Active</span>'
                : `<span class="badge badge-secondary ml-1" style="border-radius:0; font-size:10px;">${enrStatus}</span>`;
            const classLabel = s.subclass_name
                ? ($('#filterClass option:selected').text() + ', ' + s.subclass_name)
                : $('#filterClass option:selected').text();
            
            html += `
                <tr id="row_st_${s.studentID}">
                    <td class="pl-4">
                        <div class="d-flex align-items-center">
                            <img src="${photo}" class="rounded-circle mr-3" style="width:35px; height:35px; border:1px solid #eee;">
                            <div>
                                <h6 class="mb-0 font-weight-bold" style="font-size: 0.9rem;">${fullName} ${enrBadge}</h6>
                                <span class="text-muted" style="font-size: 11px;">ADM: ${s.admission_number}</span>
                            </div>
                        </div>
                    </td>
                    <td><span class="small font-weight-bold">${classLabel}</span></td>
                    <td>${status}</td>
                    <td>
                        <div class="small text-muted" style="font-style: italic;">
                            ${s.summary.length ? s.summary.join(' | ') : 'No data yet'}
                        </div>
                    </td>
                    <td class="pr-4 text-right">
                        <button class="btn btn-sm btn-light border" style="border-radius:0;" onclick="toggleStudentDetail(${s.studentID})">
                            <i class="fa fa-eye"></i> VIEW
                        </button>
                        <button class="btn btn-sm text-white" style="border-radius:0; background:#940000;" onclick="downloadSinglePDF(${s.studentID}, '${fullName}')">
                            <i class="fa fa-download"></i> PDF
                        </button>
                    </td>
                </tr>
                <tr id="detail_st_${s.studentID}" style="display:none; background:#fafafa;">
                    <td colspan="5" class="p-4 border-top">
                        <div class="px-4">
                            <h6 class="font-weight-bold mb-3 small text-uppercase" style="letter-spacing:1px; color:#940000;">Full Character Profile</h6>
                            <div class="row" id="detail_content_${s.studentID}">
                                <div class="col-12 text-center py-3"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
        });
        $('#studentReportBody').html(html);
    }

    function toggleStudentDetail(studentID) {
        const row = $(`#detail_st_${studentID}`);
        if(row.is(':visible')) {
            row.fadeOut(200);
        } else {
            row.fadeIn(300);
            // Load detail content via AJAX or from local data if available
            fetchStudentDetail(studentID);
        }
    }

    function fetchStudentDetail(studentID) {
        const ttID = $('#filterTimetable').val();
        $.ajax({
            url: "{{ route('teacher.get_student_assessment_history') }}",
            type: 'GET',
            data: { studentID: studentID, timetableID: ttID },
            success: function(res) {
                let html = '';
                if(res.history.length === 0) {
                    html = '<div class="col-12"><p class="text-muted">No records found for this period.</p></div>';
                } else {
                    res.history.forEach(item => {
                        html += `
                            <div class="col-md-4 mb-3">
                                <div class="p-3 bg-white border border-left-danger" style="border-left-width:3px !important;">
                                    <span class="small text-muted text-uppercase d-block mb-1" style="font-size:10px;">${item.category.name}</span>
                                    <div class="font-weight-bold" style="color:#2f2f2f;">${item.choice ? item.choice.choice_name : 'No Rating'}</div>
                                    <p class="small text-muted mb-0 mt-2">${item.description || ''}</p>
                                </div>
                            </div>
                        `;
                    });
                }
                $(`#detail_content_${studentID}`).html(html);
            }
        });
    }

    function downloadAssessmentPdf(params, filename) {
        let url = "{{ route('admin.character.download_pdf') }}";
        const query = new URLSearchParams(params).toString();
        url += '?' + query;

        $('#downloadProgressModal').modal('show');
        $('#pdfProgressBar').css('width', '0%').attr('aria-valuenow', 0);
        $('#pdfProgressPercent').text('0%');

        let progress = 0;
        const interval = setInterval(() => {
            if (progress < 95) {
                let inc = 2 + Math.random() * 5;
                if (progress > 50) inc = 1 + Math.random() * 2;
                progress += inc;
                if (progress > 95) progress = 95;
                $('#pdfProgressBar').css('width', progress + '%').attr('aria-valuenow', Math.round(progress));
                $('#pdfProgressPercent').text(Math.round(progress) + '%');
            }
        }, 400);

        fetch(url)
            .then(res => {
                if (!res.ok) throw new Error('Generation failed');
                return res.blob();
            })
            .then(blob => {
                clearInterval(interval);
                $('#pdfProgressBar').css('width', '100%').attr('aria-valuenow', 100);
                $('#pdfProgressPercent').text('100%');
                
                setTimeout(() => {
                    const downloadUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = downloadUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    $('#downloadProgressModal').modal('hide');
                }, 400);
            })
            .catch(err => {
                clearInterval(interval);
                $('#downloadProgressModal').modal('hide');
                alert('Failed to generate PDF. Please try again.');
            });
    }

    function downloadSinglePDF(studentID, name) {
        const ttID = $('#filterTimetable').val();
        if (!ttID) return;
        downloadAssessmentPdf(
            { scope: 'student', timetableID: ttID, studentID: studentID },
            `Assessment_Report_${name ? name.replace(/ /g, '_') : studentID}.pdf`
        );
    }

    function printFullClassReport() {
        const ttID = $('#filterTimetable').val();
        const classID = $('#filterClass').val();
        if (!ttID || !classID) return;

        downloadAssessmentPdf(
            { scope: 'class', timetableID: ttID, classID: classID },
            `Class_Assessment_Report_${classID}.pdf`
        );
    }

    function exportToExcel() {
        const ttID = $('#filterTimetable').val();
        const classID = $('#filterClass').val();
        if (!ttID || !classID) {
            Swal.fire('Filter Missing', 'Select Period and Class first.', 'warning');
            return;
        }

        window.location.href = `{{ route('admin.character.download_excel') }}?timetableID=${ttID}&classID=${classID}`;
    }
</script>
@endpush
