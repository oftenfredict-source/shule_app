@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Academic Years - ShuleXpert')
@section('page_title', 'Academic Years')
@section('page_breadcrumb', 'Academic')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css" />

@php
    $isSecondary = $school && strcasecmp((string) $school->school_type, 'Secondary') === 0;
@endphp


<style>
    .sx-ay-page,
    .sx-ay-page .btn,
    .sx-ay-page .form-control,
    .sx-ay-page .form-select,
    .sx-ay-page .table,
    .sx-ay-modal,
    .sx-ay-modal .btn,
    .sx-ay-modal .form-control,
    .sx-ay-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-ay-page,
    .sx-ay-page label,
    .sx-ay-page p,
    .sx-ay-page small,
    .sx-ay-page .text-muted,
    .sx-ay-page strong,
    .sx-ay-page h2,
    .sx-ay-page td,
    .sx-ay-page th {
        color: #000;
    }
    .sx-ay-page .btn,
    .sx-ay-page .form-control,
    .sx-ay-page .form-select,
    .sx-ay-page .card,
    .sx-ay-page .alert,
    .sx-ay-page .badge,
    .sx-ay-modal .btn,
    .sx-ay-modal .form-control,
    .sx-ay-modal .form-select,
    .sx-ay-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-ay-toolbar,
    .sx-ay-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-ay-toolbar { padding: 1rem 1.15rem; }
    .sx-ay-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-ay-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-ay-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-ay-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-ay-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-ay-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-ay-panel-head > strong > i { color: #940000; }
    .sx-ay-panel-body { padding: 1rem 1.15rem 1.25rem; }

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
    .sx-ay-page .btn-secondary,
    .sx-ay-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-ay-page .btn-secondary:hover,
    .sx-ay-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .ay-view-toggle .btn {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        min-width: 36px;
    }
    .ay-view-toggle .btn i {
        color: #000 !important;
    }
    .ay-view-toggle .btn:hover {
        border-color: #940000 !important;
        background: #fff5f5 !important;
        color: #940000 !important;
    }
    .ay-view-toggle .btn:hover i {
        color: #940000 !important;
    }
    .ay-view-toggle .btn.active {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .ay-view-toggle .btn.active i {
        color: #fff !important;
    }
    .sx-ay-page .form-control:focus,
    .sx-ay-page .form-select:focus,
    .sx-ay-modal .form-control:focus,
    .sx-ay-modal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }
    .sx-ay-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-ay-alert {
        border: 1px solid #f0e4e4 !important;
        border-left: 4px solid #940000 !important;
        background: #fff5f5 !important;
        color: #000 !important;
        border-radius: 0 !important;
    }

    .ay-current-badge {
        display: inline-block; background: #940000; color: #fff;
        font-size: 0.75rem; font-weight: 800; padding: 0.4em 0.7em; min-width: 72px; text-align: center;
    }
    .ay-badge-muted {
        display: inline-block; background: #fff; color: #000; border: 2px solid #940000;
        font-size: 0.75rem; font-weight: 800; padding: 0.35em 0.7em; min-width: 72px; text-align: center;
    }
    .ay-level-badge {
        display: inline-block; background: #fff5f5; color: #940000; border: 1px solid #f0e4e4;
        font-size: 0.75rem; font-weight: 700; padding: 0.35em 0.65em;
    }
    .ay-swal-popup { font-family: "Century Gothic", Arial, sans-serif !important; border-radius: 0 !important; }
    .ay-swal-confirm { border-radius: 0 !important; }
    .ay-level-box { display: none; }
    .ay-level-box.is-visible { display: block; }

    .ay-data-wrapper .ay-list-view { display: none; }
    .ay-data-wrapper .ay-grid-view { display: flex; flex-wrap: wrap; }
    @media (min-width: 768px) {
        .ay-data-wrapper:not([data-active-view="grid"]) .ay-list-view { display: block; }
        .ay-data-wrapper:not([data-active-view="grid"]) .ay-grid-view { display: none; }
    }
    .ay-data-wrapper[data-active-view="list"] .ay-list-view { display: block !important; }
    .ay-data-wrapper[data-active-view="list"] .ay-grid-view { display: none !important; }
    .ay-data-wrapper[data-active-view="grid"] .ay-list-view { display: none !important; }
    .ay-data-wrapper[data-active-view="grid"] .ay-grid-view { display: flex !important; flex-wrap: wrap; }
    .ay-card-item {
        border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        padding: 1rem; margin-bottom: 0; background: #fff; height: 100%;
    }
    .ay-card-item .ay-card-year { font-weight: 800; font-size: 1.05rem; color: #000; margin-bottom: 0.5rem; }
    .ay-card-item .ay-card-meta { font-size: 0.85rem; color: #000; margin-bottom: 0.75rem; }
    .ay-grid-search-wrap { width: 100%; margin-bottom: 12px; }

    .ay-list-view .dataTables_wrapper .dataTables_filter input,
    .ay-list-view .dataTables_wrapper .dataTables_length select {
        border-radius: 0 !important; border: 1px solid #ddd;
    }
    .ay-list-view .dataTables_wrapper .dataTables_filter input:focus,
    .ay-list-view .dataTables_wrapper .dataTables_length select:focus {
        border-color: #940000; box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }
    .ay-list-view .dataTables_wrapper .page-item.active .page-link {
        background-color: #940000; border-color: #940000; color: #fff;
    }
    .ay-list-view .dataTables_wrapper .page-link {
        color: #000; border-radius: 0 !important;
    }
    .ay-list-view .dataTables_info,
    .ay-list-view .dataTables_length,
    .ay-list-view .dataTables_filter,
    .ay-list-view .dataTables_paginate {
        font-size: 0.85rem; margin-top: 8px; margin-bottom: 8px; color: #000; font-weight: 600;
    }
    @media (max-width: 767.98px) {
        .ay-list-view .dataTables_wrapper .dataTables_filter,
        .ay-list-view .dataTables_wrapper .dataTables_length {
            text-align: left !important; float: none !important; width: 100%;
        }
        .ay-list-view .dataTables_wrapper .dataTables_filter label,
        .ay-list-view .dataTables_wrapper .dataTables_length label { width: 100%; display: block; }
        .ay-list-view .dataTables_wrapper .dataTables_filter input {
            width: 100% !important; margin: 6px 0 0 0 !important; display: block;
        }
        .ay-list-view .dataTables_wrapper .dataTables_length select {
            width: 100% !important; margin-top: 6px;
        }
    }

    .swal2-container { z-index: 30000 !important; }

    .sx-ay-modal { z-index: 1080 !important; }
    .sx-ay-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-ay-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-ay-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-ay-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-ay-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-ay-modal .modal-title i { color: #940000 !important; }
    .sx-ay-modal .btn-close { color: #000 !important; opacity: 1; }
    .sx-ay-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-ay-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-ay-modal form {
        display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;
    }
</style>

<div class="sx-ay-page">
    @if(session('error') || session('require_academic_year') || $academicYears->isEmpty())
        <div class="alert alert-danger sx-ay-alert">
            <strong><i class="fa fa-exclamation-triangle"></i> Academic Year required</strong>
            <div class="mt-1">
                @if($academicYears->isEmpty())
                    This school has no Academic Year yet. Register at least one Academic Year before using the system (students, exams, attendance, fees, etc.).
                @else
                    {{ session('error') }}
                @endif
            </div>
            @if($academicYears->isEmpty() && session('user_type') === 'Admin')
                <button type="button" class="btn btn-primary-custom btn-sm mt-2" data-toggle="modal" data-target="#registerYearModal" data-bs-toggle="modal" data-bs-target="#registerYearModal">
                    <i class="fa fa-plus"></i> Register Academic Year now
                </button>
            @endif
        </div>
    @endif
    <div class="sx-ay-toolbar">
        <div class="sx-ay-toolbar-row">
            <div>
                <h2 class="section-title">Academic Years</h2>
                <p class="section-hint">Register and manage school academic years.</p>
            </div>
            <div class="sx-ay-btns">
                <button type="button" class="btn btn-primary-custom btn-sm" data-toggle="modal" data-target="#registerYearModal" data-bs-toggle="modal" data-bs-target="#registerYearModal">
                    <i class="fa fa-plus"></i> Register Academic Year
                </button>
            </div>
        </div>
    </div>

    <div class="sx-ay-panel">
        <div class="sx-ay-panel-head">
            <strong><i class="fa fa-calendar-check-o"></i> Registered Academic Years</strong>
            <div class="btn-group btn-group-sm ay-view-toggle" data-wrapper="academicYearsWrapper">
                <button type="button" class="btn btn-secondary" data-view="grid" title="Grid view"><i class="fa fa-th"></i></button>
                <button type="button" class="btn btn-secondary" data-view="list" title="List view"><i class="fa fa-list"></i></button>
            </div>
        </div>
        <div class="sx-ay-panel-body">

            <div class="ay-data-wrapper" id="academicYearsWrapper">
                <div class="ay-list-view">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="academicYearsTable">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Year Name</th>
                                    @if($isSecondary)
                                        <th>Level</th>
                                    @endif
                                    <th>Current</th>
                                    <th width="160">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="academicYearsBody">
                                @foreach($academicYears as $index => $year)
                                    @php
                                        $isALevel = str_contains((string) ($year->year_name ?: ''), '/');
                                        $levelLabel = $isALevel ? 'A Level' : 'O Level';
                                    @endphp
                                    <tr data-id="{{ $year->academic_yearID }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td class="font-weight-bold">{{ $year->year_name ?: $year->year }}</td>
                                        @if($isSecondary)
                                            <td><span class="ay-level-badge">{{ $levelLabel }}</span></td>
                                        @endif
                                        <td>
                                            @if($year->is_current)
                                                <span class="ay-current-badge">Current</span>
                                            @else
                                                <span class="ay-badge-muted">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-secondary btn-view-year" data-id="{{ $year->academic_yearID }}" title="View">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-primary-custom btn-edit-year" data-id="{{ $year->academic_yearID }}" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-year" data-id="{{ $year->academic_yearID }}" data-name="{{ $year->year_name ?: $year->year }}" title="Delete" @if($year->is_current) disabled @endif>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="ay-grid-view row" id="academicYearsGrid">
                    <div class="col-12 ay-grid-search-wrap">
                        <input type="text" id="ayGridSearch" class="form-control" placeholder="Search academic year...">
                    </div>
                    @forelse($academicYears as $year)
                        @php
                            $isALevel = str_contains((string) ($year->year_name ?: ''), '/');
                            $levelLabel = $isALevel ? 'A Level' : 'O Level';
                            $searchText = strtolower(trim(($year->year_name ?: $year->year) . ' ' . ($isSecondary ? $levelLabel : '') . ' ' . ($year->is_current ? 'current' : '')));
                        @endphp
                        <div class="col-12 col-sm-6 col-lg-4 mb-3 ay-grid-item" data-search="{{ $searchText }}">
                            <div class="ay-card-item">
                                <div class="ay-card-year">{{ $year->year_name ?: $year->year }}</div>
                                <div class="ay-card-meta">
                                    @if($isSecondary)
                                        <span class="ay-level-badge">{{ $levelLabel }}</span>
                                        &nbsp;
                                    @endif
                                    @if($year->is_current)
                                        <span class="ay-current-badge">Current</span>
                                    @else
                                        <span class="ay-badge-muted">No</span>
                                    @endif
                                </div>
                                <div>
                                    <button type="button" class="btn btn-sm btn-secondary btn-view-year" data-id="{{ $year->academic_yearID }}" title="View">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary-custom btn-edit-year" data-id="{{ $year->academic_yearID }}" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-year" data-id="{{ $year->academic_yearID }}" data-name="{{ $year->year_name ?: $year->year }}" title="Delete" @if($year->is_current) disabled @endif>
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 ay-grid-empty">
                            <div class="alert alert-light border text-center text-muted mb-0">No academic years registered yet.</div>
                        </div>
                    @endforelse
                    <div class="col-12 ay-grid-no-results d-none">
                        <div class="alert alert-light border text-center text-muted mb-0">No matching academic years.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Register Modal --}}
<div class="modal fade sx-ay-modal" id="registerYearModal" tabindex="-1" role="dialog" aria-labelledby="registerYearModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Academic Years</div>
                    <h5 class="modal-title" id="registerYearModalLabel"><i class="fa fa-plus"></i> Register Academic Year</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="registerYearForm">
                <div class="modal-body">
                    @if($isSecondary)
                        <div class="form-group">
                            <label class="font-weight-bold">Academic Level <span class="text-danger">*</span></label>
                            <select name="level_type" id="reg_level_type" class="form-control" required>
                                <option value="">-- Select Level --</option>
                                <option value="O_Level">O Level</option>
                                <option value="A_Level">A Level</option>
                            </select>
                        </div>

                        <div id="regOLevelBox" class="ay-level-box">
                            <div class="form-group">
                                <label class="font-weight-bold">Year <span class="text-danger">*</span></label>
                                <input type="number" name="year" id="reg_year" class="form-control" min="1990" max="2100" step="1" value="2026" placeholder="e.g. 2026">
</div>
                        </div>

                        <div id="regALevelBox" class="ay-level-box">
                            <div class="form-group">
                                <label class="font-weight-bold">Start Year <span class="text-danger">*</span></label>
                                <input type="number" name="start_year" id="reg_start_year" class="form-control" min="1990" max="2100" step="1" value="2025" placeholder="e.g. 2025">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">End Year <span class="text-danger">*</span></label>
                                <input type="number" name="end_year" id="reg_end_year" class="form-control" min="1990" max="2100" step="1" value="2026" placeholder="e.g. 2026">
</div>
                        </div>
                    @else
                        <div class="form-group">
                            <label class="font-weight-bold">Year <span class="text-danger">*</span></label>
                            <input type="number" name="year" id="reg_year" class="form-control" min="1990" max="2100" step="1" value="2026" placeholder="e.g. 2026" required>
</div>
                    @endif

                    <div class="form-group mb-0">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="reg_is_current" name="is_current" value="1">
                            <label class="form-check-label" for="reg_is_current">Set as current academic year</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="fa fa-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade sx-ay-modal" id="editYearModal" tabindex="-1" role="dialog" aria-labelledby="editYearModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Academic Years</div>
                    <h5 class="modal-title" id="editYearModalLabel"><i class="fa fa-edit"></i> Edit Academic Year</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editYearForm">
                <input type="hidden" id="edit_academic_yearID" name="academic_yearID">
                <div class="modal-body">
                    @if($isSecondary)
                        <div class="form-group">
                            <label class="font-weight-bold">Academic Level <span class="text-danger">*</span></label>
                            <select name="level_type" id="edit_level_type" class="form-control" required>
                                <option value="">-- Select Level --</option>
                                <option value="O_Level">O Level</option>
                                <option value="A_Level">A Level</option>
                            </select>
                        </div>

                        <div id="editOLevelBox" class="ay-level-box">
                            <div class="form-group">
                                <label class="font-weight-bold">Year <span class="text-danger">*</span></label>
                                <input type="number" name="year" id="edit_year" class="form-control" min="1990" max="2100" step="1">
                            </div>
                        </div>

                        <div id="editALevelBox" class="ay-level-box">
                            <div class="form-group">
                                <label class="font-weight-bold">Start Year <span class="text-danger">*</span></label>
                                <input type="number" name="start_year" id="edit_start_year" class="form-control" min="1990" max="2100" step="1">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">End Year <span class="text-danger">*</span></label>
                                <input type="number" name="end_year" id="edit_end_year" class="form-control" min="1990" max="2100" step="1">
                            </div>
                        </div>
                    @else
                        <div class="form-group">
                            <label class="font-weight-bold">Year <span class="text-danger">*</span></label>
                            <input type="number" name="year" id="edit_year" class="form-control" min="1990" max="2100" step="1" required>
                        </div>
                    @endif

                    <div class="form-group mb-0">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="edit_is_current" name="is_current" value="1">
                            <label class="form-check-label" for="edit_is_current">Set as current academic year</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="fa fa-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Modal --}}
<div class="modal fade sx-ay-modal" id="viewYearModal" tabindex="-1" role="dialog" aria-labelledby="viewYearModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Academic Years</div>
                    <h5 class="modal-title" id="viewYearModalLabel"><i class="fa fa-eye"></i> Academic Year Details</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="40%">Year Name</th>
                        <td id="view_year_name">-</td>
                    </tr>
                    <tr>
                        <th>Current</th>
                        <td id="view_is_current">-</td>
                    </tr>
                    @if($isSecondary)
                    <tr>
                        <th>Level</th>
                        <td id="view_level_type">-</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Created</th>
                        <td id="view_created_at">-</td>
                    </tr>
                    <tr>
                        <th>Updated</th>
                        <td id="view_updated_at">-</td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
(function () {
    if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
    var $ = jQuery;
    if ($.fn.modal && $.fn.modal._sxShim) return;
    var orig = $.fn.modal;
    $.fn.modal = function (action) {
        return this.each(function () {
            var el = this;
            var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
            if (action === 'show') instance.show();
            else if (action === 'hide') instance.hide();
            else if (action === 'toggle') instance.toggle();
            else if (!action) instance.show();
        });
    };
    $.fn.modal._sxShim = true;
    if (orig) $.fn.modal.Constructor = orig.Constructor;
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
<script>
(function ($) {
    var isSecondary = @json($isSecondary);
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    var routes = {
        store: @json(route('admin.academicYears.store')),
        show: @json(url('admin/academic-years')),
        update: @json(url('admin/academic-years')),
        destroy: @json(url('admin/academic-years'))
    };
    var ayTable = null;
    var actionsCol = isSecondary ? 4 : 3;

    function swalOpts(extra) {
        return Object.assign({
            customClass: {
                popup: 'ay-swal-popup',
                confirmButton: 'ay-swal-confirm'
            }
        }, extra || {});
    }

    function initAyDataTable() {
        if (!$.fn.DataTable) return;
        if ($.fn.DataTable.isDataTable('#academicYearsTable')) {
            ayTable = $('#academicYearsTable').DataTable();
            return;
        }
        ayTable = $('#academicYearsTable').DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
            order: [[1, 'desc']],
            columnDefs: [
                { orderable: false, targets: [actionsCol] },
                { searchable: false, targets: [0, actionsCol] }
            ],
            language: {
                emptyTable: 'No academic years registered yet.',
                search: 'Search:',
                lengthMenu: 'Show _MENU_',
                info: 'Showing _START_ to _END_ of _TOTAL_',
                zeroRecords: 'No matching academic years'
            }
        });
    }

    function adjustAyDataTable() {
        if (ayTable) {
            setTimeout(function () {
                ayTable.columns.adjust();
            }, 50);
        }
    }

    function filterAyGrid(term) {
        term = (term || '').toLowerCase().trim();
        var visible = 0;
        $('#academicYearsGrid .ay-grid-item').each(function () {
            var hay = ($(this).attr('data-search') || '').toLowerCase();
            var show = !term || hay.indexOf(term) !== -1;
            $(this).toggle(show);
            if (show) visible++;
        });
        var hasItems = $('#academicYearsGrid .ay-grid-item').length > 0;
        $('.ay-grid-no-results').toggleClass('d-none', !hasItems || visible > 0);
    }

    function syncAyViewToggleButtons() {
        $('.ay-view-toggle').each(function () {
            var wrapperId = $(this).data('wrapper');
            var $wrapper = $('#' + wrapperId);
            var forced = $wrapper.attr('data-active-view');
            var view = forced || (window.matchMedia('(min-width: 768px)').matches ? 'list' : 'grid');
            $(this).find('[data-view]').each(function () {
                $(this).toggleClass('active', $(this).attr('data-view') === view);
            });
            if (view === 'list') {
                adjustAyDataTable();
            }
        });
    }

    $(document).on('click', '.ay-view-toggle [data-view]', function () {
        var view = $(this).attr('data-view');
        var wrapperId = $(this).closest('.ay-view-toggle').data('wrapper');
        var $wrapper = $('#' + wrapperId);
        $wrapper.attr('data-active-view', view);
        $(this).closest('.ay-view-toggle').find('[data-view]').removeClass('active');
        $(this).addClass('active');
        if (view === 'list') {
            adjustAyDataTable();
        }
    });

    $('#ayGridSearch').on('input', function () {
        filterAyGrid($(this).val());
    });

    initAyDataTable();
    syncAyViewToggleButtons();
    $(window).on('resize', syncAyViewToggleButtons);

    function toggleLevelBoxes(prefix, levelType) {
        var oBox = $('#' + prefix + 'OLevelBox');
        var aBox = $('#' + prefix + 'ALevelBox');
        oBox.removeClass('is-visible');
        aBox.removeClass('is-visible');
        if (levelType === 'O_Level') {
            oBox.addClass('is-visible');
        } else if (levelType === 'A_Level') {
            aBox.addClass('is-visible');
        }
    }

    function collectPayload($form, isEdit) {
        var payload = {
            is_current: $form.find('[name="is_current"]').is(':checked') ? 1 : 0,
            _token: csrfToken
        };

        if (isSecondary) {
            var levelType = $form.find('[name="level_type"]').val();
            payload.level_type = levelType;
            if (levelType === 'O_Level') {
                payload.year = $form.find('[name="year"]').val();
            } else if (levelType === 'A_Level') {
                payload.start_year = $form.find('[name="start_year"]').val();
                payload.end_year = $form.find('[name="end_year"]').val();
            }
        } else {
            payload.year = $form.find('[name="year"]').val();
        }

        return payload;
    }

    function reloadPageList() {
        window.location.reload();
    }

    if (isSecondary) {
        $('#reg_level_type').on('change', function () {
            toggleLevelBoxes('reg', $(this).val());
        });
        $('#edit_level_type').on('change', function () {
            toggleLevelBoxes('edit', $(this).val());
        });
        $('#reg_start_year').on('input', function () {
            var start = parseInt($(this).val(), 10);
            if (!isNaN(start)) {
                $('#reg_end_year').val(start + 1);
            }
        });
        $('#edit_start_year').on('input', function () {
            var start = parseInt($(this).val(), 10);
            if (!isNaN(start)) {
                $('#edit_end_year').val(start + 1);
            }
        });
    }

    $('#registerYearForm').on('submit', function (e) {
        e.preventDefault();
        var payload = collectPayload($(this), false);

        $.ajax({
            url: routes.store,
            method: 'POST',
            data: payload,
            success: function (res) {
                $('#registerYearModal').modal('hide');
                Swal.fire(swalOpts({
                    icon: 'success',
                    title: 'Saved',
                    text: res.message || 'Academic year registered successfully.'
                })).then(function () {
                    reloadPageList();
                });
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to register academic year.';
                Swal.fire(swalOpts({ icon: 'error', title: 'Error', text: msg }));
            }
        });
    });

    $('#registerYearModal').on('hidden.bs.modal', function () {
        $('#registerYearForm')[0].reset();
        $('#reg_year').val('2026');
        if (isSecondary) {
            $('#reg_start_year').val('2025');
            $('#reg_end_year').val('2026');
            toggleLevelBoxes('reg', '');
        }
    });

    $('#registerYearModal').on('show.bs.modal', function () {
        $('#reg_year').val('2026');
        if (isSecondary) {
            $('#reg_start_year').val('2025');
            $('#reg_end_year').val('2026');
        }
    });

    $(document).on('click', '.btn-view-year', function () {
        var id = $(this).data('id');
        $.get(routes.show + '/' + id, function (res) {
            if (!res.success) {
                Swal.fire(swalOpts({ icon: 'error', title: 'Error', text: res.message || 'Not found' }));
                return;
            }
            var y = res.year;
            $('#view_year_name').text(y.year_name || y.year);
            $('#view_is_current').html(y.is_current ? '<span class="ay-current-badge">Current</span>' : '<span class="ay-badge-muted">No</span>');
            if (isSecondary) {
                $('#view_level_type').text(y.level_type === 'A_Level' ? 'A Level' : 'O Level');
            }
            $('#view_created_at').text(y.created_at || '-');
            $('#view_updated_at').text(y.updated_at || '-');
            $('#viewYearModal').modal('show');
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load academic year.';
            Swal.fire(swalOpts({ icon: 'error', title: 'Error', text: msg }));
        });
    });

    $(document).on('click', '.btn-edit-year', function () {
        var id = $(this).data('id');
        $.get(routes.show + '/' + id, function (res) {
            if (!res.success) {
                Swal.fire(swalOpts({ icon: 'error', title: 'Error', text: res.message || 'Not found' }));
                return;
            }
            var y = res.year;
            $('#edit_academic_yearID').val(y.academic_yearID);
            $('#edit_is_current').prop('checked', !!y.is_current);

            if (isSecondary) {
                $('#edit_level_type').val(y.level_type || '');
                toggleLevelBoxes('edit', y.level_type || '');
                if (y.level_type === 'A_Level') {
                    $('#edit_start_year').val(y.start_year || y.year);
                    $('#edit_end_year').val(y.end_year || '');
                } else {
                    $('#edit_year').val(y.year);
                }
            } else {
                $('#edit_year').val(y.year);
            }

            $('#editYearModal').modal('show');
        }).fail(function (xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to load academic year.';
            Swal.fire(swalOpts({ icon: 'error', title: 'Error', text: msg }));
        });
    });

    $('#editYearForm').on('submit', function (e) {
        e.preventDefault();
        var id = $('#edit_academic_yearID').val();
        var payload = collectPayload($(this), true);

        $.ajax({
            url: routes.update + '/' + id + '/update',
            method: 'POST',
            data: payload,
            success: function (res) {
                $('#editYearModal').modal('hide');
                Swal.fire(swalOpts({
                    icon: 'success',
                    title: 'Updated',
                    text: res.message || 'Academic year updated successfully.'
                })).then(function () {
                    reloadPageList();
                });
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to update academic year.';
                Swal.fire(swalOpts({ icon: 'error', title: 'Error', text: msg }));
            }
        });
    });

    $(document).on('click', '.btn-delete-year', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');

        Swal.fire(swalOpts({
            icon: 'warning',
            title: 'Delete Academic Year?',
            text: 'Delete "' + name + '"? This cannot be undone.',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            confirmButtonColor: '#940000',
            cancelButtonText: 'Cancel'
        })).then(function (result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: routes.destroy + '/' + id + '/delete',
                method: 'POST',
                data: { _token: csrfToken },
                success: function (res) {
                    Swal.fire(swalOpts({
                        icon: 'success',
                        title: 'Deleted',
                        text: res.message || 'Academic year deleted successfully.'
                    })).then(function () {
                        reloadPageList();
                    });
                },
                error: function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete academic year.';
                    Swal.fire(swalOpts({ icon: 'error', title: 'Error', text: msg }));
                }
            });
        });
    });
})(jQuery);
</script>
@endpush
