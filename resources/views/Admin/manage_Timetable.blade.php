@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Timetable Management - ShuleXpert')
@section('page_title', 'Timetable Management')
@section('page_breadcrumb', 'Academic')
@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* Color scheme for #940000 */
    .bg-primary-custom {
        background-color: #940000 !important;
    }
    .text-primary-custom {
        color: #940000 !important;
    }
    .border-primary-custom {
        border-color: #940000 !important;
    }
    .btn-primary-custom {
        background-color: #940000;
        border-color: #940000;
        color: #ffffff;
    }
    .btn-primary-custom:hover {
        background-color: #b30000;
        border-color: #b30000;
        color: #ffffff;
    }
    .form-control:focus, .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.25);
    }
    /* Create modal width overridden in premium create-modal CSS */
    #subjectSupervisorModal .modal-dialog {
        max-width: 90%;
        width: 90%;
    }
    @media (min-width: 992px) {
        #subjectSupervisorModal .modal-dialog {
            max-width: 95%;
            width: 95%;
        }
    }
    .widget-card {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .widget-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(148, 0, 0, 0.2) !important;
    }
    .nav-tabs .nav-link.active {
        background-color: #940000;
        color: white;
        border-color: #940000;
    }
    .nav-tabs .nav-link {
        color: #940000;
    }
    .nav-tabs .nav-link:hover {
        border-color: #940000;
        color: #940000;
    }
    .timetable-table {
        font-size: 0.9rem;
    }
    .timetable-table th {
        background-color: #940000;
        color: white;
        text-align: center;
        vertical-align: middle;
    }
    .timetable-table td {
        vertical-align: middle;
        text-align: center;
    }
    #schoolTimetableTable th.school-tt-break {
        background: #856404;
        color: #fff;
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        min-width: 28px;
    }
    #schoolTimetableTable td.school-tt-day {
        background: #f3e6e6;
        font-weight: 700;
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        letter-spacing: 2px;
        min-width: 32px;
    }
    #schoolTimetableTable td.school-tt-break {
        background: #fff3cd;
        color: #856404;
        font-weight: 700;
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        letter-spacing: 1px;
    }
    #schoolTimetableTable td.school-tt-prepo {
        background: #e8f4fd;
        color: #0c5460;
        font-weight: 600;
        font-size: 0.72rem;
    }

    /* Premium shell */
    .sx-tt-page,
    .sx-tt-page .btn,
    .sx-tt-page .form-control,
    .sx-tt-page .form-select,
    .sx-tt-page .table,
    .sx-tt-modal,
    .sx-tt-modal .btn,
    .sx-tt-modal .form-control,
    .sx-tt-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-tt-page,
    .sx-tt-page label,
    .sx-tt-page p,
    .sx-tt-page small,
    .sx-tt-page .text-muted,
    .sx-tt-page strong {
        color: #000;
    }
    .sx-tt-page .btn,
    .sx-tt-page .form-control,
    .sx-tt-page .form-select,
    .sx-tt-page .card,
    .sx-tt-modal .btn,
    .sx-tt-modal .form-control,
    .sx-tt-modal .form-select,
    .sx-tt-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-tt-toolbar {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
        padding: 1rem 1.15rem;
    }
    .sx-tt-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-tt-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-tt-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-tt-btns { display: flex; flex-wrap: wrap; gap: 0.45rem; }
    .sx-tt-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-tt-panel > .card-body { padding: 1rem 1.15rem 1.25rem; }

    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-tt-page .btn-secondary,
    .sx-tt-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-tt-page .btn-secondary:hover,
    .sx-tt-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }

    .sx-tt-tabs {
        display: flex; flex-wrap: wrap; gap: 0.35rem; margin: 0 0 1rem; padding: 0; list-style: none;
    }
    .sx-tt-tabs .sx-tt-tab {
        border: 1px solid #ddd; background: #fff; color: #000; font-weight: 700;
        padding: 0.45rem 0.75rem; cursor: pointer; border-radius: 0;
        font-size: 0.82rem; text-decoration: none !important;
    }
    .sx-tt-tabs .sx-tt-tab:hover { border-color: #940000; color: #940000; background: #fff5f5; }
    .sx-tt-tabs .sx-tt-tab.active {
        background: #fff5f5; border-color: #940000; color: #940000;
        border-bottom: 3px solid #940000;
    }

    .sx-tt-page .card {
        border: 1px solid #f0e4e4 !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04) !important;
        border-radius: 0 !important;
    }
    .sx-tt-page .card-header.bg-primary-custom,
    .sx-tt-page .card-header.bg-info {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
    }
    .sx-tt-page .card-header.bg-primary-custom h6,
    .sx-tt-page .card-header.bg-info h6,
    .sx-tt-page .card-header.bg-primary-custom i,
    .sx-tt-page .card-header.bg-info i {
        color: #940000 !important;
    }
    .sx-tt-page .table thead th,
    .sx-tt-page .timetable-table th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700;
    }
    .sx-tt-page label {
        font-weight: 700; font-size: 0.78rem; text-transform: uppercase;
        letter-spacing: 0.04em; color: #000 !important;
    }
    .sx-tt-page .form-control,
    .sx-tt-page .form-select {
        min-height: 40px; border-color: #ddd;
    }
    .sx-tt-page .alert {
        border-radius: 0 !important;
    }
    .swal2-container { z-index: 30000 !important; }
    .select2-container--open { z-index: 20060 !important; }
    .select2-dropdown { z-index: 20061 !important; }
    .select2-container--bootstrap-5 .select2-selection,
    .select2-container .select2-selection { border-radius: 0 !important; }

    .sx-tt-modal { z-index: 1080 !important; }
    .sx-tt-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-tt-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-tt-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-tt-modal .modal-header.bg-primary-custom,
    .sx-tt-modal .modal-header.bg-danger,
    .sx-tt-modal .modal-header.bg-info {
        background: #fff !important; color: #000 !important;
    }
    .sx-tt-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-tt-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-tt-modal .modal-title i { color: #940000 !important; }
    .sx-tt-modal .btn-close,
    .sx-tt-modal .close { color: #000 !important; opacity: 1; text-shadow: none; }
    .sx-tt-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-tt-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }

    /* Create Timetable modal layout */
    #createTimetableModal .modal-dialog {
        max-width: min(1100px, 96vw) !important;
        width: min(1100px, 96vw) !important;
        margin: 0.75rem auto;
        max-height: calc(100vh - 1.5rem);
        height: calc(100vh - 1.5rem);
    }
    #createTimetableModal .modal-content {
        max-height: 100%;
        height: 100%;
    }
    /* Form wraps body+footer — make it the flex scroll shell so footer stays visible */
    #createTimetableModal .modal-content > form {
        display: flex !important;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    #createTimetableModal .modal-body {
        flex: 1 1 auto !important;
        overflow-y: auto !important;
        min-height: 0 !important;
        -webkit-overflow-scrolling: touch;
    }
    #createTimetableModal .modal-footer {
        flex: 0 0 auto !important;
        position: sticky;
        bottom: 0;
        z-index: 2;
    }
    #createTimetableModal .sx-tt-choice {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.65rem;
        margin-bottom: 1.1rem;
    }
    @media (max-width: 575.98px) {
        #createTimetableModal .sx-tt-choice { grid-template-columns: 1fr; }
    }
    #createTimetableModal .sx-tt-choice-item {
        position: relative;
        margin: 0;
        cursor: pointer;
    }
    #createTimetableModal .sx-tt-choice-item input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    #createTimetableModal .sx-tt-choice-card {
        border: 1px solid #ddd;
        background: #fff;
        padding: 0.85rem 1rem;
        min-height: 78px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 0.2rem;
        transition: border-color .15s ease, background .15s ease;
    }
    #createTimetableModal .sx-tt-choice-card strong {
        font-size: 0.92rem;
        font-weight: 800;
        color: #000;
    }
    #createTimetableModal .sx-tt-choice-card span {
        font-size: 0.76rem;
        color: #444;
        font-weight: 600;
    }
    #createTimetableModal .sx-tt-choice-item:hover .sx-tt-choice-card {
        border-color: #940000;
        background: #fff8f8;
    }
    #createTimetableModal .sx-tt-choice-item input:checked + .sx-tt-choice-card {
        border-color: #940000;
        border-top: 3px solid #940000;
        background: #fff5f5;
    }
    #createTimetableModal .sx-tt-section {
        border: 1px solid #f0e4e4;
        border-top: 3px solid #940000;
        background: #fff;
        padding: 1rem 1.05rem 1.1rem;
        margin-bottom: 1rem;
    }
    #createTimetableModal .sx-tt-section-title {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #940000;
        margin: 0 0 0.85rem;
    }
    #createTimetableModal .sx-tt-step-title {
        font-size: 1rem;
        font-weight: 800;
        color: #000;
        margin: 0 0 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    #createTimetableModal .sx-tt-step-title i { color: #940000; }
    #createTimetableModal .form-group { margin-bottom: 0.95rem; }
    #createTimetableModal .form-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.85rem;
    }
    @media (max-width: 767.98px) {
        #createTimetableModal .form-row-2 { grid-template-columns: 1fr; }
    }
    #createTimetableModal .alert {
        border-radius: 0 !important;
        border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important;
        color: #000 !important;
    }
    #createTimetableModal .card-header.bg-primary-custom,
    #createTimetableModal .card-header.bg-success {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
    }
    #createTimetableModal .card-header h6 {
        color: #000 !important;
        font-weight: 800;
        margin: 0;
    }
    #createTimetableModal .card-header h6 i { color: #940000 !important; }
    #createTimetableModal .dashed-border {
        border: 1px dashed #940000 !important;
        background: #fff !important;
        color: #940000 !important;
        font-weight: 700;
        border-radius: 0 !important;
    }
    #createTimetableModal .dashed-border:hover {
        background: #fff5f5 !important;
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="sx-tt-page">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-dismiss="alert" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @php
                $canCreate = ($user_type ?? '') == 'Admin' || ($teacherPermissions ?? collect())->contains('timetable_create');
                $canUpdate = ($user_type ?? '') == 'Admin' || ($teacherPermissions ?? collect())->contains('timetable_update');
                $canDelete = ($user_type ?? '') == 'Admin' || ($teacherPermissions ?? collect())->contains('timetable_delete');
            @endphp

            <div class="sx-tt-toolbar">
                <div class="sx-tt-toolbar-row">
                    <div>
                        <h2 class="section-title">Timetable management</h2>
                        <p class="section-hint">Class, school, exam and test schedules.</p>
                    </div>
                    @if($canCreate)
                    <div class="sx-tt-btns">
                        <button type="button" class="btn btn-primary-custom btn-sm" id="createTimetableBtn">
                            <i class="bi bi-plus-circle"></i> Create timetable
                        </button>
                    </div>
                    @endif
                </div>
            </div>

            <!-- School-wide teacher session conflicts (already-created timetables) -->
            <div id="teacherSessionConflictAlert"
                 class="alert alert-danger mb-3 d-none"
                 role="button"
                 style="cursor: pointer; border-radius: 0 !important;"
                 title="Tap to view conflicting sessions">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong id="teacherSessionConflictAlertText">Teachers meet with session conflict, tap to view</strong>
            </div>

            <!-- Teacher session conflicts modal -->
            <div class="modal fade sx-tt-modal" id="teacherSessionConflictsModal" tabindex="-1" role="dialog" aria-labelledby="teacherSessionConflictsModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                    <div class="modal-content" style="border-radius: 0 !important;">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="teacherSessionConflictsModalLabel">
                                <i class="bi bi-exclamation-triangle"></i> Teacher Session Conflicts
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="teacherSessionConflictsList">
                                <div class="text-center text-muted py-4">Loading…</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-outline-danger" id="refreshTeacherConflictsBtn">
                                <i class="bi bi-arrow-clockwise"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Timetables Tabs -->
            <div class="sx-tt-panel">
                <div class="card-body">
                    <div class="sx-tt-tabs" id="timetableTabs" role="tablist">
                        <button type="button" class="sx-tt-tab active" id="class-timetable-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#class-timetable" data-bs-target="#class-timetable" role="tab">
                            <i class="bi bi-calendar-event"></i> Class timetable
                        </button>
                        <button type="button" class="sx-tt-tab" id="school-timetable-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#school-timetable" data-bs-target="#school-timetable" role="tab">
                            <i class="bi bi-building"></i> School timetable
                        </button>
                        <button type="button" class="sx-tt-tab" id="exam-timetable-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#exam-timetable" data-bs-target="#exam-timetable" role="tab">
                            <i class="bi bi-clipboard-check"></i> Exam timetable
                        </button>
                        <button type="button" class="sx-tt-tab" id="test-timetable-tab" data-toggle="tab" data-bs-toggle="tab" data-target="#test-timetable" data-bs-target="#test-timetable" role="tab">
                            <i class="bi bi-clock-history"></i> Test schedules
                        </button>
                    </div>

                    <div class="tab-content" id="timetableTabsContent">
                        <!-- Class Timetable Tab -->
                        <div class="tab-pane fade show active" id="class-timetable" role="tabpanel">
                            <!-- Filters -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="view_session_subclass_select">Select Class (Subclass)</label>
                                    <select class="form-control" id="view_session_subclass_select">
                                        <option value="">Select Class...</option>
                                        @foreach($subclasses ?? [] as $subclass)
                                            @php
                                                $className = $subclass->class->class_name ?? $subclass->class_name ?? '';
                                                $subclassName = trim($subclass->subclass_name ?? '');
                                                $displayName = $subclassName ? $className . ' ' . $subclassName : $className;
                                            @endphp
                                            <option value="{{ $subclass->subclassID }}">{{ $displayName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary-custom w-100" id="loadSessionTimetableBtn">
                                        <i class="bi bi-search"></i> Load Timetable
                                    </button>
                                </div>
                            </div>

                            <!-- Timetable Display -->
                            <div id="sessionTimetableDisplay" style="display: none;">
                                <!-- Timetable Definition Info -->
                                <div class="card mb-3" id="timetableDefinitionInfo">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="bi bi-info-circle"></i> Timetable Definition</h6>
                                    </div>
                                    <div class="card-body" id="definitionInfoContent">
                                        <!-- Definition info will be loaded here -->
                                    </div>
                                </div>

                                <!-- Timetable Table -->
                                <div class="card">
                                    <div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><i class="bi bi-calendar-week"></i> Session Timetable</h6>
                                        <div id="timetableActions" style="display: none;">
                                            <button type="button" class="btn btn-sm btn-success" id="exportTimetableExcelBtn" title="Export to Excel">
                                                <i class="bi bi-file-earmark-excel"></i> Excel
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" id="exportTimetablePdfBtn" title="Export to PDF">
                                                <i class="bi bi-file-earmark-pdf"></i> PDF
                                            </button>
                                            @if($canUpdate)
                                            <button type="button" class="btn btn-sm btn-warning" id="editTimetableBtn" title="Edit Timetable">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-info" id="shuffleSessionTimetableBtn" title="Shuffle Sessions">
                                                <i class="bi bi-shuffle"></i> Shuffle
                                            </button>
                                            <button type="button" class="btn btn-sm btn-secondary" id="swapSessionsBtn" title="Swap Sessions">
                                                <i class="bi bi-arrow-left-right"></i> Swap
                                            </button>
                                            @endif
                                            @if($canDelete)
                                            <button type="button" class="btn btn-sm btn-danger" id="deleteTimetableBtn" title="Delete Timetable">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered timetable-table" id="sessionTimetableTable">
                                                <thead>
                                                    <tr>
                                                        <th>Time</th>
                                                        <th>Monday</th>
                                                        <th>Tuesday</th>
                                                        <th>Wednesday</th>
                                                        <th>Thursday</th>
                                                        <th>Friday</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="sessionTimetableBody">
                                                    <tr>
                                                        <td colspan="6" class="text-center text-muted">Select a class to view timetable</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Empty State -->
                            <div id="sessionTimetableEmpty" class="text-center py-5">
                                <i class="bi bi-calendar-x" style="font-size: 4rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">Select a class to view session timetable</p>
                            </div>
                        </div>

                        <!-- School Timetable Tab (all class sessions grouped) -->
                        <div class="tab-pane fade" id="school-timetable" role="tabpanel">
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <p class="text-muted mb-0">
                                        Combined class session timetable for every class. Streams created as <strong>main class</strong> appear as one class row; streams created as <strong>subclass</strong> appear separately. Class colours stay on the class column.
                                    </p>
                                </div>
                                <div class="col-md-4 text-md-right">
                                    <button class="btn btn-primary-custom" id="loadSchoolTimetableBtn">
                                        <i class="bi bi-search"></i> Load School Timetable
                                    </button>
                                    <button class="btn btn-danger" id="exportSchoolTimetablePdfBtn" style="display:none;">
                                        <i class="bi bi-file-earmark-pdf"></i> PDF
                                    </button>
                                </div>
                            </div>
                            <div id="schoolTimetableDisplay" style="display:none;">
                                <div class="table-responsive">
                                    <table class="table table-bordered timetable-table mb-0" id="schoolTimetableTable" style="font-size: 0.78rem;"></table>
                                </div>
                            </div>
                            <div id="schoolTimetableEmpty" class="text-center py-5">
                                <i class="bi bi-calendar-week" style="font-size: 4rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">Click Load School Timetable to view the combined master timetable</p>
                            </div>
                        </div>

                        <!-- Exam Timetable Tab -->
                        <div class="tab-pane fade" id="exam-timetable" role="tabpanel">
                            <!-- View Options -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="view_exam_select">Select Examination</label>
                                    <select class="form-control" id="view_exam_select">
                                        <option value="">Select Examination</option>
                                        @foreach($examinations ?? [] as $exam)
                                            <option value="{{ $exam->examID }}" 
                                                    data-category="{{ $exam->exam_category }}" 
                                                    data-year="{{ $exam->year }}">
                                                {{ $exam->exam_name }} ({{ \Carbon\Carbon::parse($exam->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($exam->end_date)->format('M d, Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="view_type_select">View Type</label>
                                    <select class="form-control" id="view_type_select">
                                        <option value="class_specific">Class Specific</option>
                                        <option value="school_wide">School Wide</option>
                                    </select>
                                </div>
                                <div class="col-md-4" id="class_select_group" style="display: none;">
                                    <label for="view_class_select">Select Class</label>
                                    <select class="form-control" id="view_class_select">
                                        <option value="">Select Class</option>
                                        @foreach($classes ?? [] as $class)
                                            <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary-custom w-100" id="loadTimetableBtn">
                                        <i class="bi bi-search"></i> Load Timetable
                                    </button>
                                </div>
                            </div>

                            <!-- Timetable Display -->
                            <div id="timetableDisplay">
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-info-circle"></i> Please select an examination and view type to load timetable.
                                </div>
                            </div>
                        </div>

                        <!-- Test Schedules Tab -->
                        <div class="tab-pane fade" id="test-timetable" role="tabpanel">
                             <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="view_test_type">Test Type</label>
                                    <select class="form-control" id="view_test_type">
                                        <option value="weekly">Weekly Test</option>
                                        <option value="monthly">Monthly Test</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="view_test_scope">Scope</label>
                                    <select class="form-control" id="view_test_scope">
                                        <option value="school_wide" selected>All School</option>
                                        <option value="class">Specific Class</option>
                                        <option value="subclass">Specific Subclass</option>
                                    </select>
                                </div>
                                <div class="col-md-3" id="view_test_scope_id_group" style="display: none;">
                                    <label for="view_test_scope_id">Select Class/Subclass</label>
                                    <select class="form-control" id="view_test_scope_id">
                                        <option value="">Select...</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>&nbsp;</label>
                                     <button class="btn btn-primary-custom w-100" id="loadTestScheduleBtn">
                                        <i class="bi bi-search"></i> Load Schedule
                                    </button>
                                </div>
                             </div>
                             <div id="testScheduleDisplay">
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-info-circle"></i> Select test type and scope to view schedule.
                                </div>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
</div>

<!-- Timetable PDF download progress (same UX as fees structure) -->
<div class="modal fade sx-tt-modal" id="timetablePdfProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1" style="z-index: 10000;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <i class="bi bi-file-pdf text-danger" style="font-size: 3rem; animation: timetablePdfPulse 1.5s infinite;"></i>
                </div>
                <h5 class="mb-4" style="color: #940000; font-weight: bold; font-family: 'Century Gothic', sans-serif;">Generating Session Timetable PDF</h5>
                <div class="progress mb-2" style="height: 12px; border-radius: 0 !important;">
                    <div id="timetablePdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                        role="progressbar" style="width: 0%; border-radius: 0 !important;"></div>
                </div>
                <div id="timetablePdfProgressPercent" class="font-weight-bold text-muted" style="font-size: 14px;">0%</div>
                <p class="mt-3 text-muted small">Tafadhali subiri kidogo wakati tunaandaa PDF ya timetable...</p>
            </div>
        </div>
    </div>
</div>
<style>
    @keyframes timetablePdfPulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<!-- Create Timetable Modal -->
<div class="modal fade sx-tt-modal" id="createTimetableModal" tabindex="-1" role="dialog" aria-labelledby="createTimetableModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Timetable</div>
                    <h5 class="modal-title" id="createTimetableModalLabel">
                        <i class="bi bi-plus-circle"></i> Create timetable
                    </h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createTimetableForm">
                <div class="modal-body">
                    <div id="timetableFormErrors" class="alert alert-danger" style="display: none;"></div>

                    <div class="sx-tt-section">
                        <div class="sx-tt-section-title">Timetable category</div>
                        <div class="sx-tt-choice">
                            <label class="sx-tt-choice-item" for="exam_timetable_radio">
                                <input type="radio" name="timetable_category_main" id="exam_timetable_radio" value="exam" checked>
                                <span class="sx-tt-choice-card">
                                    <strong><i class="bi bi-clipboard-check"></i> Exam / Test</strong>
                                    <span>Seasonal exams and recurring test cycles</span>
                                </span>
                            </label>
                            <label class="sx-tt-choice-item" for="class_timetable_radio">
                                <input type="radio" name="timetable_category_main" id="class_timetable_radio" value="class">
                                <span class="sx-tt-choice-card">
                                    <strong><i class="bi bi-calendar-week"></i> Class session</strong>
                                    <span>Weekly teaching timetable for classes</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div id="examTimetableForm">
                        <div class="sx-tt-section">
                            <div class="sx-tt-section-title">Schedule type</div>
                            <div class="form-group mb-0">
                                <label for="exam_category_select">Schedule type <span class="text-danger">*</span></label>
                                <select class="form-control" id="exam_category_select" name="exam_category_select">
                                    <option value="school_exam">School exam (seasonal / termly)</option>
                                    <option value="test">Test (recurring / cycles)</option>
                                </select>
                            </div>
                        </div>

                        <div id="school_exam_section">
                            <div class="sx-tt-section">
                                <div class="sx-tt-section-title">Examination</div>
                                <div class="form-group mb-0">
                                    <label for="examID">Examination <span class="text-danger">*</span></label>
                                    <select class="form-control" id="examID" name="examID">
                                        <option value="">Select examination</option>
                                        @foreach($examinations ?? [] as $exam)
                                            <option value="{{ $exam->examID }}"
                                                    data-category="{{ $exam->exam_category }}"
                                                    data-year="{{ $exam->year }}">
                                                {{ $exam->exam_name }} ({{ \Carbon\Carbon::parse($exam->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($exam->start_date)->format('M d, Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id="test_schedule_section" style="display: none;">
                            <div class="sx-tt-section">
                                <div class="sx-tt-section-title">Test setup</div>
                                <div class="form-group">
                                    <label for="test_exam_id">Link to examination <span class="text-danger">*</span></label>
                                    <select class="form-control" id="test_exam_id" name="test_exam_id">
                                        <option value="">Select examination</option>
                                        @foreach($examinations ?? [] as $exam)
                                            <option value="{{ $exam->examID }}"
                                                    data-category="{{ $exam->exam_category }}"
                                                    data-year="{{ $exam->year }}"
                                                    data-start-date="{{ $exam->start_date }}">
                                                {{ $exam->exam_name }} ({{ \Carbon\Carbon::parse($exam->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($exam->start_date)->format('M d, Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-row-2">
                                    <div class="form-group mb-0">
                                        <label for="test_start_date">Cycle start date</label>
                                        <input type="date" class="form-control" id="test_start_date" name="start_date">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label for="test_type_select">Test type <span class="text-danger">*</span></label>
                                        <select class="form-control" id="test_type_select" name="test_type">
                                            <option value="">Select test type</option>
                                            <option value="weekly">Weekly test</option>
                                            <option value="monthly">Monthly test</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div id="test_builder_config" style="display: none;">
                                <div class="alert alert-info py-2" id="test_mode_alert">
                                    <i class="bi bi-info-circle"></i> <strong>Test mode:</strong> Create recurring cycles. This schedule will rotate automatically.
                                </div>

                                <div class="sx-tt-section">
                                    <div class="sx-tt-section-title">Audience & limits</div>
                                    <div class="form-group">
                                        <label for="test_scope">Target audience <span class="text-danger">*</span></label>
                                        <select class="form-control" id="test_scope" name="test_scope">
                                            <option value="">Select scope</option>
                                            <option value="school_wide">All school (school wide)</option>
                                            <option value="class">Specific main class</option>
                                            <option value="subclass">Specific subclass (stream)</option>
                                        </select>
                                    </div>
                                    <div class="form-group" id="scope_class_group" style="display: none;">
                                        <label for="test_class_id">Select class <span class="text-danger">*</span></label>
                                        <select class="form-control" id="test_class_id" name="test_class_id">
                                            <option value="">Select class</option>
                                            @foreach($classes ?? [] as $class)
                                                <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group" id="scope_subclass_group" style="display: none;">
                                        <label for="test_subclass_id">Select subclass <span class="text-danger">*</span></label>
                                        <select class="form-control subclass-select" id="test_subclass_id" name="test_subclass_id">
                                            <option value="">Select subclass</option>
                                            @foreach($subclasses ?? [] as $subclass)
                                                <option value="{{ $subclass->subclassID }}">
                                                    {{ $subclass->class->class_name ?? '' }} {{ $subclass->subclass_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-row-2">
                                        <div class="form-group mb-0">
                                            <label for="test_duration">Time per exam (minutes) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="test_duration" name="test_duration" min="15" max="300" value="60">
                                                <span class="input-group-text" style="border-radius:0;">min</span>
                                            </div>
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="exams_per_week_limit" id="limit_label">Max exams per cycle <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="exams_per_week_limit" name="exams_per_week_limit" min="1" max="20" placeholder="e.g. 2">
                                            <small class="d-none" id="limit_help">How many exams allowed in one cycle.</small>
                                        </div>
                                    </div>
                                </div>

                                <div id="test_slots_config_section" class="sx-tt-section" style="display: none;">
                                    <div class="sx-tt-section-title"><i class="bi bi-clock-history"></i> Default start times</div>
                                    <div id="test_slots_container" class="row gx-2 gy-2"></div>
                                </div>

                                <div class="sx-tt-section">
                                    <div class="sx-tt-section-title">Cycles</div>
                                    <div id="weeks_container"></div>
                                    <button type="button" class="btn dashed-border w-100 mt-3" id="add_week_btn">
                                        <i class="bi bi-plus-lg"></i> Add another cycle
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="standard_exam_additional_fields">
                            <div class="sx-tt-section">
                                <div class="sx-tt-section-title">Exam timetable options</div>
                                <div class="form-row-2">
                                    <div class="form-group mb-0">
                                        <label for="timetable_type">Timetable type <span class="text-danger">*</span></label>
                                        <select class="form-control" id="timetable_type" name="timetable_type" required>
                                            <option value="class_specific">Class specific</option>
                                            <option value="school_wide">School wide</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-0" id="creation_method_group" style="display: none;">
                                        <label for="creation_method">Creation method <span class="text-danger">*</span></label>
                                        <select class="form-control" id="creation_method" name="creation_method">
                                            <option value="custom">Custom, enter schedule manually</option>
                                            <option value="automatic">Automatic, system generates schedule</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="alert alert-info mt-3 mb-0" id="method_info_custom" style="display:none;">
                                    <i class="bi bi-pencil"></i> <strong>Custom mode:</strong> Enter subjects, dates and times for each exam day.
                                </div>
                                <div class="alert alert-success mt-3 mb-0" id="method_info_automatic" style="display:none;">
                                    <i class="bi bi-magic"></i> <strong>Automatic mode:</strong> Schedule is generated from subjects, duration, breaks and date range.
                                </div>
                            </div>

                            <div id="class_specific_fields">
                                <div class="sx-tt-section">
                                    <div class="sx-tt-section-title">Class specific entry</div>
                                    <div class="form-row-2">
                                        <div class="form-group">
                                            <label for="subclassID">Class <span class="text-danger">*</span></label>
                                            <select class="form-control" id="subclassID" name="subclassID">
                                                <option value="">Select class</option>
                                                @foreach($subclasses ?? [] as $subclass)
                                                    @php
                                                        $className = $subclass->class->class_name ?? $subclass->class_name ?? '';
                                                        $subclassName = trim($subclass->subclass_name ?? '');
                                                        $displayName = $subclassName ? $className . ' ' . $subclassName : $className;
                                                    @endphp
                                                    <option value="{{ $subclass->subclassID }}">
                                                        {{ $displayName }}
                                                        @if($subclass->stream_code)
                                                            ({{ $subclass->stream_code }})
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="class_subjectID">Subject <span class="text-danger">*</span></label>
                                            <select class="form-control" id="class_subjectID" name="class_subjectID">
                                                <option value="">Select class first</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="exam_date">Exam date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="exam_date" name="exam_date">
                                    </div>
                                    <div class="form-row-2">
                                        <div class="form-group mb-0">
                                            <label for="start_time">Start time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control" id="start_time" name="start_time">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="end_time">End time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control" id="end_time" name="end_time" max="12:00">
                                        </div>
                                    </div>
                                    <div class="form-group mb-0 mt-3">
                                        <label for="teacherID">Supervising teacher <span class="text-danger">*</span></label>
                                        <select class="form-control" id="teacherID" name="teacherID">
                                            <option value="">Select teacher</option>
                                            @foreach($teachers ?? [] as $teacher)
                                                <option value="{{ $teacher->id }}">
                                                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                                                    @if($teacher->employee_number)
                                                        ({{ $teacher->employee_number }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div id="school_wide_fields" style="display: none;">
                                <div class="sx-tt-section">
                                    <div class="sx-tt-section-title">School-wide exam window</div>
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> School-wide timetable applies across classes.
                                    </div>
                                    <div class="form-row-2">
                                        <div class="form-group mb-0">
                                            <label for="exam_start_date">Exam start date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="exam_start_date" name="exam_start_date">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="exam_end_date">Exam end date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="exam_end_date" name="exam_end_date">
                                        </div>
                                    </div>
                                    <div class="form-group mb-0 mt-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="include_weekends_exam" name="include_weekends">
                                            <label class="custom-control-label font-weight-bold" for="include_weekends_exam">Include weekends</label>
                                        </div>
                                        <div id="weekend_days_selection" class="mt-2 ml-4" style="display: none;">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input weekend-day-check" id="check_saturday" name="weekend_days[]" value="6">
                                                <label class="custom-control-label" for="check_saturday">Saturday</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input weekend-day-check" id="check_sunday" name="weekend_days[]" value="0">
                                                <label class="custom-control-label" for="check_sunday">Sunday</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="custom_timetable_section" style="display: none;">
                                    <div class="sx-tt-section">
                                        <div class="sx-tt-section-title"><i class="bi bi-calendar-week"></i> Exam schedule by day</div>
                                        <div id="days_timetable"></div>
                                        <div class="alert alert-warning mt-3 mb-0" id="days_info" style="display: none;">
                                            <i class="bi bi-info-circle"></i> Select exam dates above to see available days.
                                        </div>
                                    </div>
                                </div>

                                <div id="automatic_timetable_section" style="display: none;">
                                    <div class="sx-tt-section">
                                        <div class="sx-tt-section-title"><i class="bi bi-gear"></i> Automatic generation</div>
                                        <div class="form-group">
                                            <label for="exam_duration">Exam duration (minutes) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="exam_duration" name="exam_duration" value="120" min="30" max="300" step="15">
                                        </div>
                                        <div class="form-row-2">
                                            <div class="form-group mb-0">
                                                <label for="daily_start_time">Daily start time <span class="text-danger">*</span></label>
                                                <input type="time" class="form-control" id="daily_start_time" name="daily_start_time" value="08:00">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label for="daily_end_time">Daily end time <span class="text-danger">*</span></label>
                                                <input type="time" class="form-control" id="daily_end_time" name="daily_end_time" value="12:00">
                                            </div>
                                        </div>
                                        <div class="form-row-2 mt-3">
                                            <div class="form-group mb-0">
                                                <label for="break_start_time">Break start time</label>
                                                <input type="time" class="form-control" id="break_start_time" name="break_start_time">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label for="break_duration">Break duration (minutes)</label>
                                                <input type="number" class="form-control" id="break_duration" name="break_duration" value="15" min="5" max="60" step="5">
                                            </div>
                                        </div>
                                        <div class="form-group mt-3 mb-0">
                                            <label for="max_exams_per_day">Maximum exams per day <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="max_exams_per_day" name="max_exams_per_day" value="2" min="1" max="6">
                                        </div>
                                        <div id="automaticPreviewInfo" class="mt-3"></div>
                                    </div>
                                </div>

                                <div class="sx-tt-section">
                                    <div class="sx-tt-section-title">Hall supervisors</div>
                                    <div class="form-group mb-0">
                                        <label for="supervisor_assignment_method">Assignment method <span class="text-danger">*</span></label>
                                        <select class="form-control" id="supervisor_assignment_method" name="supervisor_assignment_method" required>
                                            <option value="automatic">Automatic, assign randomly</option>
                                            <option value="custom">Custom, assign later</option>
                                        </select>
                                    </div>
                                    <div class="alert alert-info mt-3 mb-0" id="supervisor_info_automatic">
                                        <i class="bi bi-info-circle"></i> Teachers with supervise permission will be assigned automatically.
                                    </div>
                                    <div class="alert alert-warning mt-3 mb-0" id="supervisor_info_custom" style="display:none;">
                                        <i class="bi bi-exclamation-triangle"></i> You will assign supervisors after creating the timetable.
                                    </div>
                                </div>
                            </div>

                            <div class="sx-tt-section">
                                <div class="sx-tt-section-title">Notes</div>
                                <div class="form-group mb-0">
                                    <label for="notes">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="classSessionTimetableForm" style="display: none;">
                        <div id="existingDefinitionDisplay" style="display: none;">
                            <div class="sx-tt-section">
                                <div class="sx-tt-step-title"><i class="bi bi-calendar-check"></i> Existing timetable definition</div>
                                <div id="definitionTableContainer"></div>
                                <div class="mt-3 d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-primary-custom" id="editDefinitionBtn">
                                        <i class="bi bi-pencil"></i> Edit definition
                                    </button>
                                    <button type="button" class="btn btn-secondary" id="continueWithDefinitionBtn">
                                        <i class="bi bi-arrow-right"></i> Continue to class sessions
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="sessionDefinitionStep">
                            <div class="sx-tt-section">
                                <div class="sx-tt-step-title"><i class="bi bi-1-circle"></i> Step 1, define settings</div>
                                <div class="form-row-2">
                                    <div class="form-group mb-0">
                                        <label for="session_start_time">Session start time <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" id="session_start_time" name="session_start_time" required>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label for="session_end_time">Session end time <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" id="session_end_time" name="session_end_time" required>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="has_prepo" name="has_prepo">
                                        <label class="form-check-label" for="has_prepo">Has prepo session</label>
                                    </div>
                                    <div id="prepoTimeSection" style="display: none;">
                                        <div class="form-row-2">
                                            <div class="form-group mb-0">
                                                <label for="prepo_start_time">Prepo start time <span class="text-danger">*</span></label>
                                                <input type="time" class="form-control" id="prepo_start_time" name="prepo_start_time">
                                            </div>
                                            <div class="form-group mb-0">
                                                <label for="prepo_end_time">Prepo end time <span class="text-danger">*</span></label>
                                                <input type="time" class="form-control" id="prepo_end_time" name="prepo_end_time">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="break_time_count">Break times per day <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="break_time_count" name="break_time_count" min="0" max="5" value="0" required>
                                </div>
                                <div id="breakTimesContainer"></div>

                                <div class="form-group mb-0">
                                    <label>Session types <span class="text-danger">*</span></label>
                                    <div class="mb-2">
                                        <button type="button" class="btn btn-sm btn-primary-custom" id="addSessionTypeBtn">
                                            <i class="bi bi-plus"></i> Add session type
                                        </button>
                                    </div>
                                    <div id="sessionTypesContainer"></div>
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary-custom" id="saveDefinitionBtn">
                                        <i class="bi bi-save"></i> Save timetable definition
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="sessionTimetableStep" style="display: none;">
                            <div class="sx-tt-section">
                                <div class="sx-tt-step-title"><i class="bi bi-2-circle"></i> Step 2, create for classes</div>
                                <div class="form-group">
                                    <label for="session_create_scope">Create for <span class="text-danger">*</span></label>
                                    <select class="form-control" id="session_create_scope" name="session_create_scope">
                                        <option value="subclass" selected>Subclass (stream)</option>
                                        <option value="main_class">Main class</option>
                                    </select>
                                </div>
                                <div id="classTimetableForms"></div>
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <button type="button" class="btn btn-primary-custom" id="addNewClassBtn">
                                        <i class="bi bi-plus"></i> Add new class
                                    </button>
                                    <button type="button" class="btn btn-secondary" id="saveAllTimetablesBtn" style="display: none;">
                                        <i class="bi bi-save"></i> Save all timetables
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle"></i> Create timetable
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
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
    document.querySelectorAll('.sx-tt-modal').forEach(function(m){
        if (m.parentElement !== document.body) document.body.appendChild(m);
    });
})();
</script>
<script>
(function($) {
// Store subclasses with timetables globally
let subclassesWithTimetables = [];

// Load all subclasses with timetables
function loadSubclassesWithTimetables() {
    $.ajax({
        url: '/admin/get-all-subclasses-with-timetables',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success && response.subclassIDs) {
                subclassesWithTimetables = response.subclassIDs;
                // Disable subclasses with timetables in all dropdowns
                disableSubclassesWithTimetables();
            }
        },
        error: function(xhr) {
            console.error('Error loading subclasses with timetables:', xhr);
        }
    });
}

// Disable subclasses with timetables in all subclass dropdowns
function disableSubclassesWithTimetables() {
    $('.subclass-select').each(function() {
        const select = $(this);
        subclassesWithTimetables.forEach(function(subclassID) {
            const option = select.find(`option[value="${subclassID}"]`);
            if (option.length > 0) {
                option.prop('disabled', true);
                let currentText = option.text();
                if (!currentText.includes('(READY)')) {
                    option.text(currentText + ' (READY)');
                }
                option.css('background-color', '#f8f9fa');
                option.css('color', '#6c757d');
            }
        });
    });
}

$(function() {
    // Utility for Select2 Initialization to prevent errors
    function initSelect2(selector, options) {
        if (typeof $.fn.select2 === 'function') {
            $(selector).select2(options || {
                placeholder: "Select Option",
                allowClear: true,
                width: '100%',
                dropdownParent: $(selector).closest('.modal').length ? $(selector).closest('.modal') : null
            });
        } else {
            console.warn('Select2 not found for:', selector);
        }
    }

    // ===== Draft cache (same idea as Add Results marks cache) =====
    // Saves form values so closing the modal does not lose entered data.
    const TIMETABLE_DRAFT_KEY = 'shulexpert_timetable_create_draft_v1';
    let timetableDraftTimer = null;
    let restoringTimetableDraft = false;
    let skipNextTimetableReset = false;

    function collectTimetableDraft() {
        const form = document.getElementById('createTimetableForm');
        if (!form) return null;

        const values = {};
        $(form).find('input, select, textarea').each(function () {
            const $el = $(this);
            const name = $el.attr('name');
            const id = $el.attr('id');
            const key = name || id;
            if (!key) return;
            if ($el.is(':disabled')) return;

            if ($el.is(':checkbox')) {
                if (!$el.attr('name')) {
                    values[key] = $el.is(':checked');
                } else if ($el.is(':checked')) {
                    if (!Array.isArray(values[key])) values[key] = [];
                    values[key].push($el.val());
                }
            } else if ($el.is(':radio')) {
                if ($el.is(':checked')) values[key] = $el.val();
            } else if ($el.prop('multiple')) {
                values[key] = $el.val() || [];
            } else {
                values[key] = $el.val();
            }
        });

        return {
            saved_at: Date.now(),
            values: values,
            visibility: {
                examForm: $('#examTimetableForm').is(':visible'),
                classForm: $('#classSessionTimetableForm').is(':visible'),
                classSpecific: $('#class_specific_fields').is(':visible'),
                schoolWide: $('#school_wide_fields').is(':visible'),
            }
        };
    }

    function saveTimetableDraft(showToast) {
        try {
            const draft = collectTimetableDraft();
            if (!draft) return;
            localStorage.setItem(TIMETABLE_DRAFT_KEY, JSON.stringify(draft));
            if (showToast && typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Draft saved, opens again with your data.',
                    showConfirmButton: false,
                    timer: 2500
                });
            }
        } catch (e) {
            console.warn('Failed to save timetable draft', e);
        }
    }

    function clearTimetableDraft() {
        try { localStorage.removeItem(TIMETABLE_DRAFT_KEY); } catch (e) {}
    }

    function getTimetableDraft() {
        try {
            const raw = localStorage.getItem(TIMETABLE_DRAFT_KEY);
            if (!raw) return null;
            return JSON.parse(raw);
        } catch (e) {
            return null;
        }
    }

    function applyTimetableDraftValues(values) {
        if (!values) return;
        const form = document.getElementById('createTimetableForm');
        if (!form) return;

        Object.keys(values).forEach(function (key) {
            const val = values[key];
            let $els = $(form).find('[name="' + key + '"]');
            if (!$els.length) $els = $(form).find('#' + key);
            if (!$els.length) return;

            const $el = $els.first();
            if ($el.is(':radio')) {
                $(form).find('[name="' + key + '"][value="' + val + '"]').prop('checked', true);
            } else if ($el.is(':checkbox')) {
                if (Array.isArray(val)) {
                    $els.each(function () {
                        $(this).prop('checked', val.indexOf($(this).val()) !== -1);
                    });
                } else if (typeof val === 'boolean') {
                    $el.prop('checked', val);
                }
            } else {
                $el.val(val);
            }
        });
    }

    function restoreTimetableDraft() {
        const draft = getTimetableDraft();
        if (!draft || !draft.values) return false;

        restoringTimetableDraft = true;
        try {
            applyTimetableDraftValues(draft.values);

            // Re-fire category / type changes so dependent panels show correctly
            const category = draft.values['timetable_category_main'] || $('input[name="timetable_category_main"]:checked').val();
            if (category) {
                $('input[name="timetable_category_main"][value="' + category + '"]').prop('checked', true).trigger('change');
            }
            if (draft.values['exam_category_select']) {
                $('#exam_category_select').val(draft.values['exam_category_select']).trigger('change');
            }
            if (draft.values['timetable_type']) {
                $('#timetable_type').val(draft.values['timetable_type']).trigger('change');
            }
            if (draft.values['creation_method']) {
                $('#creation_method').val(draft.values['creation_method']).trigger('change');
            }
            if (draft.values['test_type']) {
                $('#test_type_select').val(draft.values['test_type']).trigger('change');
            }
            if (draft.values['test_scope']) {
                $('#test_scope').val(draft.values['test_scope']).trigger('change');
            }

            // Re-apply values after dependent fields are shown
            setTimeout(function () {
                applyTimetableDraftValues(draft.values);
                restoringTimetableDraft = false;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: 'Unsaved timetable draft restored.',
                        showConfirmButton: false,
                        timer: 3500
                    });
                }
            }, 350);
        } catch (e) {
            restoringTimetableDraft = false;
            console.warn('Failed to restore timetable draft', e);
        }
        return true;
    }

    $(document).on('input change', '#createTimetableForm input, #createTimetableForm select, #createTimetableForm textarea', function () {
        if (restoringTimetableDraft) return;
        clearTimeout(timetableDraftTimer);
        timetableDraftTimer = setTimeout(function () {
            saveTimetableDraft(false);
        }, 400);
    });

    // Initialize Select2 for any existing supervisor dropdowns
    initSelect2('.test-supervisor-dropdown', {
        placeholder: "Select Supervisors",
        allowClear: true,
        width: '100%'
    });

    // Load subclasses with timetables on page load
    loadSubclassesWithTimetables();
    loadTeacherSessionConflicts();

    // ---- Teacher session conflicts (school-wide, already saved) ----
    let teacherSessionConflictsCache = [];

    function loadTeacherSessionConflicts() {
        $.ajax({
            url: '{{ route("admin.class_session_teacher_conflicts") }}',
            method: 'GET',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            success: function(res) {
                if (!res || !res.success) {
                    $('#teacherSessionConflictAlert').addClass('d-none');
                    teacherSessionConflictsCache = [];
                    return;
                }
                teacherSessionConflictsCache = res.conflicts || [];
                const n = res.teachers_with_conflicts || 0;
                if (n > 0) {
                    const label = n === 1
                        ? '1 teacher meets with session conflict, tap to view'
                        : (n + ' teachers meet with session conflict, tap to view');
                    $('#teacherSessionConflictAlertText').text(label);
                    $('#teacherSessionConflictAlert').removeClass('d-none');
                } else {
                    $('#teacherSessionConflictAlert').addClass('d-none');
                }
            },
            error: function() {
                $('#teacherSessionConflictAlert').addClass('d-none');
            }
        });
    }

    function renderTeacherSessionConflictsModal(conflicts) {
        const $box = $('#teacherSessionConflictsList');
        if (!conflicts || !conflicts.length) {
            $box.html('<div class="alert alert-success mb-0">No teacher session conflicts found.</div>');
            return;
        }
        let html = '';
        conflicts.forEach(function(c) {
            html += '<div class="card mb-3 border-danger" style="border-radius:0 !important;">';
            html += '<div class="card-header bg-light py-2"><strong>' + (c.teacher_name || 'Teacher') + '</strong>';
            html += ' <span class="badge badge-danger">' + (c.day || '') + '</span></div>';
            html += '<div class="card-body p-0"><table class="table table-sm table-striped mb-0">';
            html += '<thead><tr><th>Class</th><th>Subject</th><th>Time</th></tr></thead><tbody>';
            (c.sessions || []).forEach(function(s) {
                const cls = [s.class_name, s.subclass_name].filter(Boolean).join(' / ');
                const time = String(s.start_time || '').substring(0, 5) + ' - ' + String(s.end_time || '').substring(0, 5);
                html += '<tr><td>' + (cls || 'N/A') + '</td><td>' + (s.subject_name || 'N/A') + '</td><td>' + time + '</td></tr>';
            });
            html += '</tbody></table></div></div>';
        });
        $box.html(html);
    }

    $(document).on('click', '#teacherSessionConflictAlert', function() {
        renderTeacherSessionConflictsModal(teacherSessionConflictsCache);
        $('#teacherSessionConflictsModal').modal('show');
    });
    $(document).on('click', '#refreshTeacherConflictsBtn', function() {
        $('#teacherSessionConflictsList').html('<div class="text-center text-muted py-4">Refreshing…</div>');
        $.ajax({
            url: '{{ route("admin.class_session_teacher_conflicts") }}',
            method: 'GET',
            success: function(res) {
                teacherSessionConflictsCache = (res && res.conflicts) ? res.conflicts : [];
                renderTeacherSessionConflictsModal(teacherSessionConflictsCache);
                loadTeacherSessionConflicts();
            }
        });
    });

    
    $('#timetableTabs [data-toggle="tab"], #timetableTabs [data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        $('#timetableTabs .sx-tt-tab').removeClass('active');
        $(e.target).addClass('active');
    });

    $('#class-timetable-tab').on('shown.bs.tab', function() {
        loadTeacherSessionConflicts();
    });
    
    // Open create timetable modal
    $('#createTimetableBtn').on('click', function() {
        const hasDraft = !!getTimetableDraft();
        skipNextTimetableReset = hasDraft;
        $('#createTimetableModal').modal('show');
        // Reload subclasses with timetables when modal opens
        loadSubclassesWithTimetables();

        if (hasDraft) {
            // Restore draft instead of forcing defaults
            setTimeout(function () {
                restoreTimetableDraft();
            }, 200);
            return;
        }
        
        // Reset selections to default
        $('input[name="timetable_category_main"][value="exam"]').prop('checked', true).trigger('change');
        $('#exam_category_select').val('school_exam').trigger('change');
        
        // Ensure required attributes are set correctly based on selected category (Original logic preserved but updated for new structure)
        const category = $('input[name="timetable_category_main"]:checked').val();
        if (category === 'exam') {
            $('#session_start_time, #session_end_time, #prepo_start_time, #prepo_end_time').removeAttr('required').prop('disabled', true);
        } else {
            $('#session_start_time, #session_end_time').prop('disabled', false).attr('required', 'required');
            $('#prepo_start_time, #prepo_end_time').prop('disabled', false);
        }
    });

    // Check if Swal is defined, if not, define a simple fallback
    if (typeof Swal === 'undefined') {
        window.Swal = {
            fire: function(data) {
                alert(data.title + "\n" + data.text);
            }
        };
    }

    // --- TIMETABLE CATEGORY & TYPE HANDLING ---
    
    // Toggle between Exam/Test and Class Session Timetable logic (Top Level Radio)
    $('input[name="timetable_category_main"]').on('change', function() {
        const val = $(this).val();
        if (val === 'exam') {
            $('#examTimetableForm').show();
            $('#classSessionTimetableForm').hide();
            // Reset required attributes
            $('#session_start_time, #session_end_time, #prepo_start_time, #prepo_end_time').removeAttr('required').prop('disabled', true);
        } else {
            $('#examTimetableForm').hide();
            $('#classSessionTimetableForm').show();
            // Set required attributes
            $('#session_start_time, #session_end_time').prop('disabled', false).attr('required', 'required');
            // Prepo fields only required if has_prepo is checked
            $('#prepo_start_time, #prepo_end_time').prop('disabled', false);
            // Check if definition exists
            checkExistingDefinition();
        }
    });

    // Toggle between School Exam and Test (Recursive)
    $('#exam_category_select').on('change', function() {
        const type = $(this).val();
        
        if (type === 'test') {
            $('#school_exam_section').hide();
            $('#test_schedule_section').show();
            $('#standard_exam_additional_fields').hide();
            
            // Disable inputs in school exam to prevent validation errors
            $('#examID').removeAttr('required');
            $('#test_type_select').attr('required', 'required');
            $('#test_exam_id').attr('required', 'required'); // Enable test exam ID

            // Filter test_exam_id to show only category 'test'
            $('#test_exam_id option').each(function() {
                const opt = $(this);
                const val = opt.val();
                if (val === "") return;
                
                const cat = opt.data('category');
                
                if (cat === 'test') {
                    opt.show().prop('disabled', false);
                } else {
                    opt.hide().prop('disabled', true);
                }
            });
            $('#test_exam_id').val(''); // Reset selection
            
        } else {
            $('#school_exam_section').show();
            $('#test_schedule_section').hide();
            $('#standard_exam_additional_fields').show();
            
            $('#examID').attr('required', 'required');
            $('#test_type_select').removeAttr('required');
            $('#test_exam_id').removeAttr('required'); // Disable test exam ID

            // Filter examID to hide test category exams
            $('#examID option').each(function() {
                const opt = $(this);
                const val = opt.val();
                if (val === "") return;
                
                const cat = opt.data('category');
                
                // Show only school_exam (seasonal/termly)
                if (cat !== 'test') {
                    opt.show().prop('disabled', false);
                } else {
                    opt.hide().prop('disabled', true);
                }
            });
            $('#examID').val(''); // Reset
        }
    });

    // Toggle Test Types (Weekly vs Monthly)
    $('#test_type_select').on('change', function() {
        const val = $(this).val();
        if (val === 'weekly' || val === 'monthly') {
            $('#test_builder_config').show();
            const text = val === 'weekly' ? 'Week' : 'Month';
            $('#test_mode_alert').html(`<i class="bi bi-info-circle"></i> <strong>${text}ly Test Mode:</strong> Create a recurring cycle (e.g., ${text} 1, ${text} 2). This schedule will rotate automatically.`);
            $('#limit_label').html(`Max Exams Per ${text} <span class="text-danger">*</span>`);
            $('#limit_help').text(`You will be restricted to this number when adding exams below.`);
            $('#add_week_btn').html(`<i class="bi bi-plus-lg"></i> Add Another ${text} Cycle`);
        } else {
            $('#test_builder_config').hide();
        }
    });

    // Handle Scope Selection for Weekly Tests (Creation Modal)
    $('#test_scope').on('change', function() {
        const scope = $(this).val();
        $('#scope_class_group, #scope_subclass_group').hide();
        $('#test_class_id, #test_subclass_id').removeAttr('required');

        if (scope === 'class') {
            $('#scope_class_group').show();
            $('#test_class_id').attr('required', 'required');
        } else if (scope === 'subclass') {
            $('#scope_subclass_group').show();
            $('#test_subclass_id').attr('required', 'required');
        }

        // Automatic loading based on scope
        if (scope === 'school_wide') {
            loadTestSubjects('school_wide', null);
            loadExistingScheduleForBuilder('school_wide', null);
        }
    });

    // Restore listeners for class/subclass selection in builder
    $('#test_class_id').on('change', function() {
        if($(this).val()) {
            loadTestSubjects('class', $(this).val());
            loadExistingScheduleForBuilder('class', $(this).val());
        }
    });
    
    $('#test_subclass_id').on('change', function() {
        if($(this).val()) {
            loadTestSubjects('subclass', $(this).val());
            loadExistingScheduleForBuilder('subclass', $(this).val());
        }
    });

    // --- TEST BUILDER LOGIC ---
    let weekCount = 0;
    let cachedSubjects = []; // To store subjects for this scope
    const cachedTeachers = @json($teachers->map(function($t) { 
        return ['id' => $t->id, 'name' => $t->first_name . ' ' . $t->last_name]; 
    }));

    // Helper: Calculate end time based on start time and duration
    function calculateEndTime(startTime, durationMinutes) {
        if (!startTime) return '';
        const [hours, minutes] = startTime.split(':').map(Number);
        const date = new Date();
        date.setHours(hours, minutes, 0);
        date.setMinutes(date.getMinutes() + parseInt(durationMinutes));
        const h = String(date.getHours()).padStart(2, '0');
        const m = String(date.getMinutes()).padStart(2, '0');
        return `${h}:${m}`;
    }

    // Handle Auto-Time Slots Generation
    $('#exams_per_week_limit').on('input change', function() {
        const count = parseInt($(this).val());
        const container = $('#test_slots_container');
        const section = $('#test_slots_config_section');
        
        if (count > 0) {
            section.fadeIn();
            const existingValues = [];
            container.find('input').each(function() {
                existingValues.push($(this).val());
            });

            container.empty();
            for (let i = 1; i <= count; i++) {
                const val = existingValues[i-1] || '';
                container.append(`
                    <div class="col-md-2 col-6 mb-2">
                        <label class="small text-muted mb-0 d-block">Slot ${i} Start</label>
                        <input type="time" class="form-control form-control-sm slot-start-time" data-slot="${i}" value="${val}">
                    </div>
                `);
            }
        } else {
            section.fadeOut();
        }
    });

    // When a slot start time changes, update all existing rows for that slot in the builder
    $(document).on('input change', '.slot-start-time', function() {
        const slotIdx = $(this).data('slot');
        const startTime = $(this).val();
        const duration = parseInt($('#test_duration').val()) || 60;
        const endTime = calculateEndTime(startTime, duration);

        // Update every row that belongs to this slot across all weeks/cycles
        $(`.exam-row[data-slot="${slotIdx}"]`).each(function() {
            $(this).find('.row-start-time').val(startTime);
            $(this).find('.row-end-time').val(endTime);
        });
    });

    // Update all end times when duration changes
    $('#test_duration').on('change input', function() {
        const duration = parseInt($(this).val()) || 60;
        // Update slots visual end times? (They only have start)
        // Update all builder rows
        $('.exam-row').each(function() {
            const start = $(this).find('input[type="time"]').first().val();
            if (start) {
                $(this).find('input[type="time"]').last().val(calculateEndTime(start, duration));
            }
        });
        
        // Also trigger slot-start-time update to refresh cycles
        $('.slot-start-time').first().trigger('change');
    });

    $('#add_week_btn').on('click', function() {
        const testType = $('#test_type_select').val();
        const cycleLabel = testType === 'weekly' ? 'Week' : 'Month';
        
        weekCount++;
        const weekHtml = `
            <div class="card mb-3 week-card" id="week_card_${weekCount}" data-week="${weekCount}">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">${cycleLabel} ${weekCount} Cycle</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-week-btn" onclick="removeWeek(${weekCount})">
                        <i class="bi bi-trash"></i> Remove ${cycleLabel}
                    </button>
                </div>
                <div class="card-body">
                    <div class="exams-container" id="exams_container_week_${weekCount}">
                        <!-- Exams rows go here -->
                    </div>
                    <button type="button" class="btn btn-sm btn-primary-custom mt-2" onclick="addExamRow(${weekCount})">
                        <i class="bi bi-plus-circle"></i> Add Exam to ${cycleLabel} ${weekCount}
                    </button>
                </div>
            </div>
        `;
        $('#weeks_container').append(weekHtml);
        // Add first exam row automatically
        addExamRow(weekCount);
    });

    window.removeWeek = function(id) {
        $(`#week_card_${id}`).remove();
        // optionally re-index weeks
    };

    window.addExamRow = function(weekId) {
        // Validate against limit
        const limit = parseInt($('#exams_per_week_limit').val());
        const currentCount = $(`#exams_container_week_${weekId} .exam-row`).length;
        const testType = $('#test_type_select').val();
        const cycleLabel = testType === 'weekly' ? 'week' : 'month';

        if (!limit || limit <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Limit Required',
                text: `Please set the "Max Exams Per ${cycleLabel.charAt(0).toUpperCase() + cycleLabel.slice(1)}" first.`
            });
            return;
        }

        if (currentCount >= limit) {
            Swal.fire({
                icon: 'error',
                title: 'Limit Reached',
                text: `You can only add ${limit} exams per ${cycleLabel} as per your configuration.`
            });
            return;
        }

        const rowCount = Date.now(); // unique id
        
        // Auto-fill times based on slot
        const slotIdx = currentCount + 1;
        const defaultStart = $(`.slot-start-time[data-slot="${slotIdx}"]`).val() || '';
        const duration = parseInt($('#test_duration').val()) || 60;
        const defaultEnd = defaultStart ? calculateEndTime(defaultStart, duration) : '';

        let subjectOptions = '<option value="">Select Subject</option>';
        cachedSubjects.forEach(sub => {
            subjectOptions += `<option value="${sub.id}" data-teacher-id="${sub.teacher_id}" data-teacher-name="${sub.teacher_name}">${sub.name} (${sub.code})</option>`;
        });

        let teacherOptions = '';
        cachedTeachers.forEach(t => {
            teacherOptions += `<option value="${t.id}">${t.name}</option>`;
        });

        const rowHtml = `
            <div class="row align-items-end mb-3 border-bottom pb-3 exam-row" id="exam_row_${rowCount}" data-slot="${slotIdx}">
                <div class="col-md-2">
                    <label class="small text-muted">Day</label>
                    <select class="form-control form-control-sm" name="schedule[week_${weekId}][${rowCount}][day]" required>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                        <option value="Sunday">Sunday</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small text-muted">Subject</label>
                    <select class="form-control form-control-sm test-subject-dropdown" name="schedule[week_${weekId}][${rowCount}][subject_id]" onchange="preventDuplicateSubjects()" required>
                        ${subjectOptions}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small text-muted">Supervisor(s)</label>
                    <select class="form-control form-control-sm test-supervisor-dropdown" name="schedule[week_${weekId}][${rowCount}][supervisor_ids][]" multiple>
                        ${teacherOptions}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small text-muted">Time (Start - End)</label>
                    <div class="d-flex">
                        <input type="time" class="form-control form-control-sm mr-1 row-start-time" name="schedule[week_${weekId}][${rowCount}][start]" value="${defaultStart}" required>
                        <input type="time" class="form-control form-control-sm row-end-time" name="schedule[week_${weekId}][${rowCount}][end]" value="${defaultEnd}" required>
                    </div>
                </div>
                <div class="col-md-1 text-right">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeExamRow(${rowCount}); preventDuplicateSubjects();">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        `;
        $(`#exams_container_week_${weekId}`).append(rowHtml);

        // Add listener for row start time manual changes to auto-update end time
        $(`#exam_row_${rowCount} .row-start-time`).on('change', function() {
            const start = $(this).val();
            const dur = parseInt($('#test_duration').val()) || 60;
            $(`#exam_row_${rowCount} .row-end-time`).val(calculateEndTime(start, dur));
        });
        preventDuplicateSubjects();

        // Initialize Select2 for supervisors
        initSelect2(`#exam_row_${rowCount} .test-supervisor-dropdown`, {
            placeholder: "Select Supervisors",
            allowClear: true,
            width: '100%'
        });

        return rowCount;
    };

    window.preventDuplicateSubjects = function() {
        const selectedIds = [];
        $('.test-subject-dropdown').each(function() {
            const val = $(this).val();
            if (val) selectedIds.push(val);
        });

        $('.test-subject-dropdown').each(function() {
            const currentVal = $(this).val();
            $(this).find('option').each(function() {
                const optId = $(this).val();
                if (optId && optId !== currentVal && selectedIds.includes(optId)) {
                    $(this).prop('disabled', true).css('color', '#ccc');
                } else {
                    $(this).prop('disabled', false).css('color', '');
                }
            });
        });
    };

    window.loadExistingScheduleForBuilder = function(scope, scopeId) {
        const testType = $('#test_type_select').val();
        if (!testType) return;

        $('#weeks_container').html('<div class="text-center p-5"><i class="bi bi-hourglass-split fs-2"></i><br>Loading existing schedule...</div>');

        // First ensure subjects are loaded for this scope to populate dropdowns correctly
        $.ajax({
            url: '/admin/api/get-subjects-for-timetable',
            method: 'GET',
            data: { scope: scope, scope_id: scopeId },
            success: function(subResponse) {
                if (subResponse.success) {
                    cachedSubjects = subResponse.subjects;
                    
                    // Now load the actual schedule entries
                    $.ajax({
                        url: '/admin/api/get-test-schedules',
                        method: 'GET',
                        data: { test_type: testType, scope: scope, scope_id: scopeId },
                        success: function(response) {
                            if (response.success && Object.keys(response.schedules).length > 0) {
                                $('#weeks_container').empty();
                                
                                // Link to the correct examination automatically
                                for (const w in response.schedules) {
                                    if (response.schedules[w].length > 0) {
                                        const examID = response.schedules[w][0].examID;
                                        $('#test_exam_id').val(examID);
                                        
                                        // Fetch exam details to pre-fill start date if possible
                                        $.get('/get_exam_details_timetable', { examID: examID }, function(exRes) {
                                            if (exRes.success && exRes.examination) {
                                                const rawDate = exRes.examination.start_date;
                                                if (rawDate) {
                                                    const dateObj = new Date(rawDate);
                                                    const year = dateObj.getFullYear();
                                                    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                                                    const day = String(dateObj.getDate()).padStart(2, '0');
                                                    $('#test_start_date').val(`${year}-${month}-${day}`);
                                                }
                                            }
                                        });
                                        break;
                                    }
                                }
                                
                                // Calculate max exams found in any week to set the UI limit
                                let maxInWeek = 0;
                                for (const w in response.schedules) {
                                    maxInWeek = Math.max(maxInWeek, response.schedules[w].length);
                                }
                                $('#exams_per_week_limit').val(maxInWeek || 2).trigger('change');

                                // Fill Slot Config with times from the first week found
                                const firstWeekKey = Object.keys(response.schedules)[0];
                                if (firstWeekKey) {
                                    response.schedules[firstWeekKey].forEach((ex, idx) => {
                                        $(`.slot-start-time[data-slot="${idx + 1}"]`).val(ex.start_time.substring(0,5));
                                    });
                                }

                                const sortedWeeks = Object.keys(response.schedules).sort((a,b) => parseInt(a) - parseInt(b));
                                weekCount = 0;

                                sortedWeeks.forEach(weekNum => {
                                    weekCount = Math.max(weekCount, parseInt(weekNum));
                                    const exams = response.schedules[weekNum];
                                    
                                    const cycleLabel = testType === 'weekly' ? 'Week' : 'Month';
                                    const weekHtml = `
                                        <div class="card mb-3 week-card" id="week_card_${weekNum}" data-week="${weekNum}">
                                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0 fw-bold">${cycleLabel} ${weekNum} Cycle</h6>
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-week-btn" onclick="removeWeek(${weekNum})">
                                                    <i class="bi bi-trash"></i> Remove ${cycleLabel}
                                                </button>
                                            </div>
                                            <div class="card-body">
                                                <div class="exams-container" id="exams_container_week_${weekNum}"></div>
                                                <button type="button" class="btn btn-sm btn-primary-custom mt-2" onclick="addExamRow(${weekNum})">
                                                    <i class="bi bi-plus-circle"></i> Add Exam to ${cycleLabel} ${weekNum}
                                                </button>
                                            </div>
                                        </div>
                                    `;
                                    $('#weeks_container').append(weekHtml);
                                    
                                    exams.forEach(ex => {
                                        const rowId = addExamRow(weekNum);
                                        const row = $(`#exam_row_${rowId}`);
                                        if (row.length) {
                                            row.find('select[name*="[day]"]').val(ex.day);
                                            row.find('select[name*="[subject_id]"]').val(ex.subjectID);
                                            row.find('input[name*="[start]"]').val(ex.start_time.substring(0,5));
                                            row.find('input[name*="[end]"]').val(ex.end_time.substring(0,5));
                                            
                                            // Pre-fill supervisors
                                            if (ex.supervisor_ids) {
                                                let supIds = [];
                                                try {
                                                    supIds = JSON.parse(ex.supervisor_ids);
                                                } catch(e) {
                                                    supIds = String(ex.supervisor_ids).split(',');
                                                }
                                                // Handle case where it might be a single string or non-array
                                                if (!Array.isArray(supIds)) {
                                                    supIds = [String(supIds)];
                                                }
                                                row.find('select[name*="[supervisor_ids]"]').val(supIds);
                                            }
                                        }
                                    });
                                });
                                preventDuplicateSubjects();
                            } else {
                                $('#weeks_container').empty();
                                weekCount = 0;
                            }
                        }
                    });
                }
            }
        });
    };

    window.removeExamRow = function(rowId) {
        $(`#exam_row_${rowId}`).remove();
    };

    // Toggle Scope in View Tab
    $('#view_test_scope').on('change', function() {
        const scope = $(this).val();
        const showGroup = (scope === 'class' || scope === 'subclass');
        
        // Use flex/none for bootstrap behavior consistency
        if (showGroup) {
            $('#view_test_scope_id_group').show().css('display', 'block');
        } else {
            $('#view_test_scope_id_group').hide();
        }
        
        $('#view_test_scope_id').empty();

        if (scope === 'class') {
            const classes = @json($classes ?? []);
            $('#view_test_scope_id').append('<option value="">Select Class...</option>');
            classes.forEach(c => {
                $('#view_test_scope_id').append(`<option value="${c.classID}">${c.class_name}</option>`);
            });
        } else if (scope === 'subclass') {
            const subclasses = @json($subclasses ?? []);
            $('#view_test_scope_id').append('<option value="">Select Subclass...</option>');
            subclasses.forEach(s => {
                const className = s.class ? s.class.class_name : (s.class_name || '');
                $('#view_test_scope_id').append(`<option value="${s.subclassID}">${className} ${s.subclass_name}</option>`);
            });
        }
    }).trigger('change');

    // Load Test Schedule
    $('#loadTestScheduleBtn').on('click', function() {
        const type = $('#view_test_type').val();
        const scope = $('#view_test_scope').val();
        const scopeId = $('#view_test_scope_id').val();

        if (scope !== 'school_wide' && !scopeId) {
            Swal.fire('Selection Required', 'Please select a specific class/subclass first', 'warning');
            return;
        }

        const btn = $(this);
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Loading...');

        $.ajax({
            url: '/admin/api/get-test-schedules',
            method: 'GET',
            data: { test_type: type, scope: scope, scope_id: scopeId },
            success: function(response) {
                if (response.success) {
                    renderTestSchedule(response.schedules);
                } else {
                    Swal.fire('Error', 'Failed to load schedule', 'error');
                }
                btn.prop('disabled', false).html(originalHtml);
            },
            error: function() {
                Swal.fire('Error', 'Server error occurred while loading schedule', 'error');
                btn.prop('disabled', false).html(originalHtml);
            }
        });
    });

    function getWeekDates(weeksFromNow = 0) {
        const now = new Date();
        const day = now.getDay(); 
        const diff = now.getDate() - day + (day === 0 ? -6 : 1); 
        const monday = new Date(now.getFullYear(), now.getMonth(), diff + (weeksFromNow * 7));
        const sunday = new Date(now.getFullYear(), now.getMonth(), diff + (weeksFromNow * 7) + 6);
        
        const options = { day: 'numeric', month: 'short' };
        const startStr = monday.toLocaleDateString('en-GB', options);
        const endStr = sunday.toLocaleDateString('en-GB', options);
        const year = sunday.getFullYear();
        
        return `${startStr} to ${endStr}, ${year}`;
    }

    function renderTestSchedule(schedules) {
        const container = $('#testScheduleDisplay');
        container.empty();
        const testType = $('#view_test_type').val();
        const cycleLabel = testType === 'weekly' ? 'Week' : 'Month';

        if (!schedules || Object.keys(schedules).length === 0) {
            container.html('<div class="alert alert-info text-center py-5"><i class="bi bi-info-circle fs-2"></i><br>No schedule found for this selection.</div>');
            return;
        }

        let html = `
            <div class="d-flex justify-content-end mb-3 gap-2">
                <button class="btn btn-sm btn-danger mr-2" onclick="downloadTestSchedulePDF(window.lastLoadedSchedules)">
                    <i class="bi bi-file-earmark-pdf"></i> Download PDF
                </button>
                <button class="btn btn-sm btn-warning mr-2" onclick="triggerEditTestSchedule()">
                    <i class="bi bi-pencil"></i> Edit Schedule
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteTestSchedule()">
                    <i class="bi bi-trash"></i> Delete All
                </button>
            </div>
        `;
        const sortedWeeks = Object.keys(schedules).sort((a,b) => parseInt(a) - parseInt(b));
        window.lastLoadedSchedules = schedules;
        
        sortedWeeks.forEach(weekNum => {
            const exams = schedules[weekNum];
            const displayTitle = (testType === 'weekly') 
                ? `Week No ${weekNum} (${getWeekDates(parseInt(weekNum) - 1)})` 
                : `${cycleLabel} ${weekNum} Cycle`;

            html += `
                <div class="card mb-4 border-0 shadow-sm overflow-hidden animate__animated animate__fadeIn">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #940000; color: white; border: none;">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-calendar3 mr-2"></i> ${displayTitle}</h6>
                         <span class="badge bg-success text-white px-3 py-2" style="font-size: 0.85rem;">${exams.length} Exams scheduled</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th class="pl-4 border-0">Day</th>
                                    <th class="border-0">Subject</th>
                                    <th class="text-center border-0">Time Range</th>
                                </tr>
                            </thead>
                            <tbody>
            `;

            exams.forEach(ex => {
                html += `
                    <tr>
                        <td class="pl-4 fw-bold text-dark">${ex.day}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-2" style="width: 32px; height: 32px; color: #940000; border: 1px solid #eee;">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold">${ex.subject ? ex.subject.subject_name : 'N/A'}</span>
                                    <small class="text-muted">${ex.teacher ? ex.teacher.first_name + ' ' + ex.teacher.last_name : ''}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-pill py-2 px-3" style="background-color: #f8f9fa; color: #940000; border: 1px solid #94000022;">
                                <i class="bi bi-clock mr-1"></i> ${ex.start_time.substring(0,5)} - ${ex.end_time.substring(0,5)}
                            </span>
                        </td>
                    </tr>
                `;
            });

            html += `</tbody></table></div></div>`;
        });

        container.html(html);
    }

    window.lastLoadedSchedules = null;

    window.downloadTestSchedulePDF = function(schedules) {
        if (!schedules) {
            Swal.fire('Error', 'No schedule data available to download', 'error');
            return;
        }
        
        if (typeof window.jspdf === 'undefined') {
            Swal.fire('Error', 'PDF library not loaded', 'error');
            return;
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('p', 'mm', 'a4');
        const schoolName = '{{ $school->school_name ?? "SCHOOL TIMETABLE" }}';
        const testType = $('#view_test_type').val() === 'weekly' ? 'WEEKLY' : 'MONTHLY';
        const scope = $('#view_test_scope option:selected').text();
        const target = $('#view_test_scope_id option:selected').text();
        
        doc.setFontSize(18);
        doc.setTextColor(148, 0, 0); // #940000
        doc.text(schoolName.toUpperCase(), 105, 15, { align: 'center' });
        
        doc.setFontSize(14);
        doc.setTextColor(0, 0, 0);
        doc.text(`${testType} TEST SCHEDULE`, 105, 23, { align: 'center' });
        
        doc.setFontSize(11);
        doc.setTextColor(100, 100, 100);
        doc.text(`Scope: ${scope} ${target ? '- ' + target : ''}`, 105, 30, { align: 'center' });

        let yPos = 40;
        
        Object.keys(schedules).sort((a,b) => parseInt(a) - parseInt(b)).forEach(weekNum => {
            const exams = schedules[weekNum];
            const cycleLabel = $('#view_test_type').val() === 'weekly' ? 'Week' : 'Month';
            const displayTitle = ($('#view_test_type').val() === 'weekly') 
                ? `Week No ${weekNum} (${getWeekDates(parseInt(weekNum) - 1)})` 
                : `${cycleLabel} ${weekNum} Cycle`;
            
            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(0,0,0);
            doc.text(displayTitle, 14, yPos);
            yPos += 5;
            
            const tableData = exams.map(ex => [
                ex.day,
                ex.subject ? ex.subject.subject_name : 'N/A',
                ex.teacher ? ex.teacher.first_name + ' ' + ex.teacher.last_name : '',
                `${ex.start_time.substring(0,5)} - ${ex.end_time.substring(0,5)}`
            ]);
            
            doc.autoTable({
                startY: yPos,
                head: [['Day', 'Subject', 'Teacher', 'Time']],
                body: tableData,
                theme: 'grid',
                headStyles: { fillColor: [148, 0, 0] }, // #940000
                margin: { top: 10 },
                styles: { fontSize: 9 }
            });
            
            yPos = doc.lastAutoTable.finalY + 15;
            
            if (yPos > 260) {
                doc.addPage();
                yPos = 20;
            }
        });

        doc.save(`Test_Schedule_${testType}_${new Date().getTime()}.pdf`);
    };

    window.deleteTestSchedule = function() {
        const type = $('#view_test_type').val();
        const scope = $('#view_test_scope').val();
        const scopeId = $('#view_test_scope_id').val();

        Swal.fire({
            title: 'Are you sure?',
            text: "This will permanently delete all cycles for this test schedule.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/admin/api/delete-all-test-schedules',
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: { test_type: type, scope: scope, scope_id: scopeId },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', 'Schedule has been deleted.', 'success');
                            $('#loadTestScheduleBtn').click(); // Reload view
                        } else {
                            Swal.fire('Error', response.error || 'Failed to delete schedule', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Server error occurred', 'error');
                    }
                });
            }
        });
    };

    window.triggerEditTestSchedule = function() {
        const type = $('#view_test_type').val();
        const scope = $('#view_test_scope').val();
        const scopeId = $('#view_test_scope_id').val();

        $('#createTimetableBtn').click(); // Open modal
        
        // Switch to Test Tab if not already
        $('input[name="timetable_category_main"][value="exam"]').prop('checked', true).trigger('change');
        $('#exam_category_select').val('test').trigger('change');
        
        // Set values
        $('#test_type_select').val(type).trigger('change');
        $('#test_scope').val(scope).trigger('change');
        
        setTimeout(() => {
            if (scope === 'class') {
                $('#test_class_id').val(scopeId).trigger('change');
            } else if (scope === 'subclass') {
                $('#test_subclass_id').val(scopeId).trigger('change');
            } else {
                window.loadExistingScheduleForBuilder('school_wide', null);
            }
            
            // Scroll to the builder section
            $('#test_builder_config')[0].scrollIntoView({ behavior: 'smooth' });
        }, 500);
    };

    function loadTestSubjects(scope, id) {
        // Constructing AJAX payload
        $.ajax({
            url: '/admin/api/get-subjects-for-timetable',
            method: 'GET',
            data: { scope: scope, scope_id: id },
            success: function(response) {
                 if(response.success) {
                     cachedSubjects = response.subjects; // Expecting [{id, name, code, teacher_id, teacher_name}, ...]
                     // If weeks already exist, we might want to warn user that subjects might need re-selection
                     Swal.close();
                 } else {
                     Swal.fire('Error', 'Could not load subjects.', 'error');
                 }
            },
            error: function() {
                // Fallback for demonstration/mock if backend route not yet created by user
                console.warn('Backend route /admin/api/get-subjects-for-timetable not found. Using Mock Data.');
                cachedSubjects = [
                    {id: 1, name: 'Mathematics', code: 'MAT', teacher_id: 101, teacher_name: 'Mr. Juma'},
                    {id: 2, name: 'English', code: 'ENG', teacher_id: 102, teacher_name: 'Ms. Sarah'},
                    {id: 3, name: 'Kiswahili', code: 'KIS', teacher_id: 103, teacher_name: 'Mr. Baraka'},
                    {id: 4, name: 'Science', code: 'SCI', teacher_id: 104, teacher_name: 'Mrs. Komba'},
                    {id: 5, name: 'Geography', code: 'GEO', teacher_id: 105, teacher_name: 'Mr. John'}
                ];
                Swal.close();
            }
        });
    }

    // Load Session Timetable
    $('#loadSessionTimetableBtn').on('click', function() {
        const subclassID = $('#view_session_subclass_select').val();
        
        if (!subclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Select Class',
                    text: 'Please select a class/subclass first'
                });
            } else {
                alert('Please select a class/subclass first');
            }
            return;
        }

        const btn = $(this);
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Loading...');

        $.ajax({
            url: '/admin/get-session-timetable',
            method: 'GET',
            data: { subclassID: subclassID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    displaySessionTimetable(response, subclassID);
                    $('#sessionTimetableDisplay').show();
                    $('#sessionTimetableEmpty').hide();
                    $('#timetableActions').show();
                } else {
                    // Check if it's "no timetable" error
                    if (response.has_timetable === false) {
                        $('#sessionTimetableDisplay').hide();
                        $('#sessionTimetableEmpty').html(
                            '<div class="text-center py-5">' +
                            '<i class="bi bi-calendar-x" style="font-size: 4rem; color: #ccc;"></i>' +
                            '<p class="text-muted mt-3">No timetable defined for this class</p>' +
                            '<p class="text-muted"><small>Please create a timetable for this class first</small></p>' +
                            '</div>'
                        ).show();
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.error || 'Failed to load timetable'
                            });
                        } else {
                            alert(response.error || 'Failed to load timetable');
                        }
                        $('#sessionTimetableDisplay').hide();
                        $('#sessionTimetableEmpty').show();
                    }
                }
                btn.prop('disabled', false).html(originalHtml);
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.error || 'Failed to load timetable';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                } else {
                    alert(errorMsg);
                }
                btn.prop('disabled', false).html(originalHtml);
                $('#sessionTimetableDisplay').hide();
                $('#sessionTimetableEmpty').show();
            }
        });
    });

    // Store current subclass ID for edit/delete
    let currentSubclassID = null;
    // Store current timetable data for export
    let currentTimetableData = null;

    // Display Session Timetable
    function displaySessionTimetable(data, subclassID) {
        currentSubclassID = subclassID;
        currentTimetableData = data; // Store for export
        // Display definition info
        let definitionHtml = '<div class="row">';
        definitionHtml += '<div class="col-md-3"><strong>Session Time:</strong><br>' + data.definition.session_start_time + ' - ' + data.definition.session_end_time + '</div>';
        
        if (data.definition.has_prepo) {
            definitionHtml += '<div class="col-md-3"><strong>Prepo Time:</strong><br>' + data.definition.prepo_start_time + ' - ' + data.definition.prepo_end_time + '</div>';
        }
        
        if (data.break_times && data.break_times.length > 0) {
            definitionHtml += '<div class="col-md-6"><strong>Break Times:</strong><br>';
            data.break_times.forEach(function(bt, index) {
                definitionHtml += 'Break ' + (index + 1) + ': ' + bt.start_time + ' - ' + bt.end_time;
                if (index < data.break_times.length - 1) definitionHtml += ', ';
            });
            definitionHtml += '</div>';
        }
        definitionHtml += '</div>';
        $('#definitionInfoContent').html(definitionHtml);

        // 1. Process all sessions into regular and prepo categories, removing exact duplicates
        const regularSessions = [];
        const prepoSessions = [];
        const processed = new Set();
        
        // Helper to normalize time to HH:mm:ss for consistent comparison
        function normT(t) {
            if (!t) return '00:00:00';
            const parts = t.split(':');
            const h = parts[0].padStart(2, '0');
            const m = (parts[1] || '00').padStart(2, '0');
            const s = (parts[2] || '00').padStart(2, '0');
            return `${h}:${m}:${s}`;
        }

        data.sessions.forEach(function(s) {
            const key = s.day + '-' + normT(s.start_time) + '-' + normT(s.end_time) + '-' + (s.class_subjectID || s.subjectID || '') + '-' + s.teacherID;
            if (processed.has(key)) return;
            processed.add(key);
            
            const isPrepo = s.is_prepo == 1 || s.is_prepo === true;
            if (isPrepo) {
                prepoSessions.push(s);
            } else {
                regularSessions.push(s);
            }
        });

        // 2. Generate Boundaries for Regular Sessions
        const regBoundaries = new Set();
        regularSessions.forEach(s => {
            regBoundaries.add(normT(s.start_time));
            regBoundaries.add(normT(s.end_time));
        });
        if (data.break_times) {
            data.break_times.forEach(bt => {
                regBoundaries.add(normT(bt.start_time));
                regBoundaries.add(normT(bt.end_time));
            });
        }
        // Also add overall session start/end as boundaries
        if (data.definition) {
            regBoundaries.add(normT(data.definition.session_start_time));
            regBoundaries.add(normT(data.definition.session_end_time));
        }

        const sortedRegBoundaries = Array.from(regBoundaries).sort();
        const regularSlots = [];
        for (let i = 0; i < sortedRegBoundaries.length - 1; i++) {
            const start = sortedRegBoundaries[i];
            const end = sortedRegBoundaries[i+1];
            
            // Check if this slot is a break
            let isBreak = false;
            if (data.break_times) {
                isBreak = data.break_times.some(bt => normT(bt.start_time) <= start && normT(bt.end_time) >= end);
            }
            
            regularSlots.push({ start, end, isBreak });
        }

        // 3. Generate Boundaries for Prepo Sessions
        const prepoBoundaries = new Set();
        prepoSessions.forEach(s => {
            prepoBoundaries.add(normT(s.start_time));
            prepoBoundaries.add(normT(s.end_time));
        });
        if (data.definition && data.definition.has_prepo) {
            prepoBoundaries.add(normT(data.definition.prepo_start_time));
            prepoBoundaries.add(normT(data.definition.prepo_end_time));
        }
        
        const sortedPrepoBoundaries = Array.from(prepoBoundaries).sort();
        const prepoSlots = [];
        for (let i = 0; i < sortedPrepoBoundaries.length - 1; i++) {
            prepoSlots.push({ start: sortedPrepoBoundaries[i], end: sortedPrepoBoundaries[i+1] });
        }

        // 4. Build Table HTML
        let tableHtml = '';
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        if (regularSlots.length === 0 && prepoSlots.length === 0) {
            tableHtml = '<tr><td colspan="6" class="text-center text-muted">No sessions found for this class</td></tr>';
        } else {
            // Render Regular Sessions
            regularSlots.forEach(function(slot) {
                if (slot.isBreak) {
                    tableHtml += '<tr class="table-warning">';
                    tableHtml += '<td class="fw-bold text-center">' + slot.start.substring(0, 5) + '<br>' + slot.end.substring(0, 5) + '</td>';
                    tableHtml += '<td colspan="5" class="text-center fw-bold" style="background-color: #fff3cd; color: #856404; padding: 20px 10px;">';
                    tableHtml += '<i class="bi bi-clock"></i> <span style="letter-spacing: 3px;">BREAK TIME</span>';
                    tableHtml += '</td>';
                    tableHtml += '</tr>';
                } else {
                    tableHtml += '<tr>';
                    tableHtml += '<td class="fw-bold">' + slot.start.substring(0, 5) + '<br>' + slot.end.substring(0, 5) + '</td>';
                    
                    days.forEach(function(day) {
                        const matches = regularSessions.filter(s => 
                            s.day === day && 
                            normT(s.start_time) <= slot.start && 
                            normT(s.end_time) >= slot.end
                        );

                        if (matches.length > 0) {
                            let cellHtml = '';
                            // Remove logical duplicates for display (e.g. if the exact same session info is repeated)
                            const uniqueDisplay = [];
                            const seen = new Set();
                            matches.forEach(m => {
                                const isFree = m.is_free === true || 
                                              (m.session_type && m.session_type.toLowerCase() === 'free') ||
                                              (m.subject_name && m.subject_name.toUpperCase() === 'FREE');
                                
                                const key = isFree ? 'FREE' : (m.subject_name + m.teacher_name);
                                if (!seen.has(key)) {
                                    seen.add(key);
                                    uniqueDisplay.push({ ...m, isFree });
                                }
                            });

                            uniqueDisplay.forEach(function(session) {
                                if (session.isFree) {
                                    cellHtml += '<div class="mb-1"><strong class="text-primary" style="font-size: 1.1em;">FREE</strong><br>';
                                    cellHtml += '<small class="text-muted">Free Session</small></div>';
                                } else {
                                    cellHtml += '<div class="mb-1"><strong>' + (session.subject_name || 'N/A') + '</strong><br>';
                                    cellHtml += '<small class="text-muted">' + (session.teacher_name || 'N/A') + '</small><br>';
                                    cellHtml += '<small class="text-info">' + (session.class_name || '') + ' ' + (session.subclass_name || '') + '</small></div>';
                                }
                            });
                            tableHtml += '<td>' + cellHtml + '</td>';
                        } else {
                            tableHtml += '<td class="bg-light"></td>';
                        }
                    });
                    tableHtml += '</tr>';
                }
            });

            // Render Prepo Sessions
            if (prepoSlots.length > 0) {
                tableHtml += '<tr class="bg-dark text-white"><td colspan="6" class="text-center py-2 fw-bold"><i class="bi bi-moon-stars"></i> PREPO SESSIONS</td></tr>';
                prepoSlots.forEach(function(slot) {
                    tableHtml += '<tr>';
                    tableHtml += '<td class="fw-bold">' + slot.start.substring(0, 5) + '<br>' + slot.end.substring(0, 5) + '</td>';
                    
                    days.forEach(function(day) {
                        const matches = prepoSessions.filter(s => 
                            s.day === day && 
                            normT(s.start_time) <= slot.start && 
                            normT(s.end_time) >= slot.end
                        );

                        if (matches.length > 0) {
                            let cellHtml = '';
                            const uniqueDisplay = [];
                            const seen = new Set();
                            matches.forEach(m => {
                                const isFree = m.is_free === true || 
                                              (m.session_type && m.session_type.toLowerCase() === 'free') ||
                                              (m.subject_name && m.subject_name.toUpperCase() === 'FREE');
                                const key = isFree ? 'FREE' : (m.subject_name + m.teacher_name);
                                if (!seen.has(key)) {
                                    seen.add(key);
                                    uniqueDisplay.push({ ...m, isFree });
                                }
                            });

                            uniqueDisplay.forEach(function(session) {
                                if (session.isFree) {
                                    cellHtml += '<div class="mb-1"><strong class="text-success">FREE</strong></div>';
                                } else {
                                    cellHtml += '<div class="mb-1"><strong>' + (session.subject_name || 'N/A') + '</strong><br>';
                                    cellHtml += '<small class="text-muted">' + (session.teacher_name || 'N/A') + '</small></div>';
                                }
                            });
                            tableHtml += '<td>' + cellHtml + '</td>';
                        } else {
                            tableHtml += '<td class="bg-light"></td>';
                        }
                    });
                    tableHtml += '</tr>';
                });
            }
        }
        
        $('#sessionTimetableBody').html(tableHtml);
    }


    // Handle Export to Excel button
    $('#exportTimetableExcelBtn').on('click', function() {
        if (!currentTimetableData || !currentSubclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Timetable',
                    text: 'Please load a timetable first'
                });
            }
            return;
        }
        exportTimetableToExcel(currentTimetableData, currentSubclassID);
    });

    // Handle Export to PDF button
    $('#exportTimetablePdfBtn').on('click', function() {
        if (!currentTimetableData || !currentSubclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Timetable',
                    text: 'Please load a timetable first'
                });
            }
            return;
        }
        exportTimetableToPdf(currentTimetableData, currentSubclassID);
    });

    // Export Timetable to Excel
    function exportTimetableToExcel(data, subclassID) {
        if (typeof XLSX === 'undefined') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Excel export library not loaded'
                });
            }
            return;
        }

        try {
            // Get subclass name
            const subclassSelect = $('#view_session_subclass_select');
            const subclassName = subclassSelect.find('option:selected').text() || 'Class';
            
            // Get school name
            const schoolName = '{{ $school_details->school_name ?? "School" }}';
            
            // Create workbook
            const wb = XLSX.utils.book_new();
            
            // Prepare data for regular sessions
            const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            const regularSessionsByDay = {};
            const prepoSessionsByDay = {};
            
            days.forEach(function(day) {
                regularSessionsByDay[day] = {};
                prepoSessionsByDay[day] = {};
            });
            
            data.sessions.forEach(function(session) {
                const day = session.day;
                const timeKey = session.start_time + '-' + session.end_time;
                const isPrepo = session.is_prepo == 1 || session.is_prepo === true;
                
                const targetSessions = isPrepo ? prepoSessionsByDay[day] : regularSessionsByDay[day];
                
                if (!targetSessions[timeKey]) {
                    targetSessions[timeKey] = [];
                }
                
                targetSessions[timeKey].push({
                    subject: session.subject_name || 'N/A',
                    teacher: session.teacher_name || 'N/A',
                    class: (session.class_name || '') + ' ' + (session.subclass_name || ''),
                    is_prepo: isPrepo
                });
            });
            
            // Get all unique time slots
            const regularTimeSlots = new Set();
            days.forEach(function(day) {
                Object.keys(regularSessionsByDay[day]).forEach(function(timeKey) {
                    regularTimeSlots.add(timeKey);
                });
            });
            
            if (data.break_times && data.break_times.length > 0) {
                data.break_times.forEach(function(bt) {
                    regularTimeSlots.add(bt.start_time + '-' + bt.end_time + '-BREAK');
                });
            }
            
            const sortedRegularTimeSlots = Array.from(regularTimeSlots).sort(function(a, b) {
                const aStart = a.replace('-BREAK', '').split('-')[0];
                const bStart = b.replace('-BREAK', '').split('-')[0];
                return aStart.localeCompare(bStart);
            });
            
            // Build Excel data
            const excelData = [];
            
            // Header row
            excelData.push(['TIME', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']);
            
            // Regular sessions
            sortedRegularTimeSlots.forEach(function(timeSlot) {
                if (timeSlot.includes('-BREAK')) {
                    const [startTime, endTime] = timeSlot.replace('-BREAK', '').split('-');
                    const row = [startTime + ' - ' + endTime, 'BREAK TIME', 'BREAK TIME', 'BREAK TIME', 'BREAK TIME', 'BREAK TIME'];
                    excelData.push(row);
                } else {
                    const [startTime, endTime] = timeSlot.split('-');
                    const row = [startTime + ' - ' + endTime];
                    
                    days.forEach(function(day) {
                        const sessions = regularSessionsByDay[day][timeSlot] || [];
                        if (sessions.length > 0) {
                            let cellText = '';
                            const uniqueSessions = [];
                            const seenSubjects = new Set();
                            
                            sessions.forEach(function(session) {
                                const sessionKey = session.subject + '-' + session.teacher;
                                if (!seenSubjects.has(sessionKey)) {
                                    seenSubjects.add(sessionKey);
                                    uniqueSessions.push(session);
                                }
                            });
                            
                            uniqueSessions.forEach(function(session, index) {
                                if (index > 0) cellText += '\n';
                                cellText += session.subject + '\n' + session.teacher + '\n' + session.class;
                            });
                            row.push(cellText);
                        } else {
                            row.push('');
                        }
                    });
                    excelData.push(row);
                }
            });
            
            // Prepo sessions if any
            const prepoTimeSlots = new Set();
            if (data.definition.has_prepo) {
                days.forEach(function(day) {
                    Object.keys(prepoSessionsByDay[day]).forEach(function(timeKey) {
                        prepoTimeSlots.add(timeKey);
                    });
                });
            }
            
            const sortedPrepoTimeSlots = Array.from(prepoTimeSlots).sort(function(a, b) {
                const aStart = a.split('-')[0];
                const bStart = b.split('-')[0];
                return aStart.localeCompare(bStart);
            });
            
            if (sortedPrepoTimeSlots.length > 0) {
                // Prepo header
                excelData.push([]);
                excelData.push(['PREPO SESSION', '', '', '', '', '']);
                
                sortedPrepoTimeSlots.forEach(function(timeSlot) {
                    const [startTime, endTime] = timeSlot.split('-');
                    const row = [startTime + ' - ' + endTime];
                    
                    days.forEach(function(day) {
                        const sessions = prepoSessionsByDay[day][timeSlot] || [];
                        if (sessions.length > 0) {
                            let cellText = '';
                            const uniqueSessions = [];
                            const seenSubjects = new Set();
                            
                            sessions.forEach(function(session) {
                                const sessionKey = session.subject + '-' + session.teacher;
                                if (!seenSubjects.has(sessionKey)) {
                                    seenSubjects.add(sessionKey);
                                    uniqueSessions.push(session);
                                }
                            });
                            
                            uniqueSessions.forEach(function(session, index) {
                                if (index > 0) cellText += '\n';
                                cellText += 'Prepo ' + session.subject + '\n' + session.teacher + '\n' + session.class;
                            });
                            row.push(cellText);
                        } else {
                            row.push('');
                        }
                    });
                    excelData.push(row);
                });
            }
            
            // Create worksheet
            const ws = XLSX.utils.aoa_to_sheet(excelData);
            
            // Set column widths
            ws['!cols'] = [
                { wch: 15 }, // Time column
                { wch: 25 }, // Monday
                { wch: 25 }, // Tuesday
                { wch: 25 }, // Wednesday
                { wch: 25 }, // Thursday
                { wch: 25 }  // Friday
            ];
            
            // Style header row
            const headerRange = XLSX.utils.decode_range(ws['!ref']);
            for (let col = headerRange.s.c; col <= headerRange.e.c; col++) {
                const cellAddress = XLSX.utils.encode_cell({ r: 0, c: col });
                if (!ws[cellAddress]) continue;
                ws[cellAddress].s = {
                    font: { bold: true, color: { rgb: 'FFFFFF' } },
                    fill: { fgColor: { rgb: '940000' } },
                    alignment: { horizontal: 'center', vertical: 'center' }
                };
            }
            
            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, 'Timetable');
            
            // Generate filename
            const fileName = 'Session_Timetable_' + subclassName.replace(/\s+/g, '_') + '_' + new Date().toISOString().split('T')[0] + '.xlsx';
            
            // Save file
            XLSX.writeFile(wb, fileName);
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Exported!',
                    text: 'Timetable exported to Excel successfully',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        } catch (error) {
            console.error('Error exporting to Excel:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Export Failed',
                    text: 'Failed to export timetable to Excel: ' + error.message
                });
            }
        }
    }

    // Export Timetable to PDF (server-side like fees structure: logo, watermark, progress)
    function exportTimetableToPdf(data, subclassID) {
        if (!subclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Class Selected',
                    text: 'Please load a timetable first'
                });
            }
            return;
        }

        const subclassSelect = $('#view_session_subclass_select');
        const subclassName = subclassSelect.find('option:selected').text() || 'Class';
        const safeName = subclassName.replace(/\s+/g, '_').replace(/[^\w\-]+/g, '');

        $('#timetablePdfProgressModal').modal('show');
        $('#timetablePdfProgressBar').css('width', '0%');
        $('#timetablePdfProgressPercent').text('0%');

        let progress = 0;
        const interval = setInterval(function() {
            if (progress < 95) {
                progress += 2 + Math.random() * 5;
                if (progress > 95) progress = 95;
                $('#timetablePdfProgressBar').css('width', progress + '%');
                $('#timetablePdfProgressPercent').text(Math.round(progress) + '%');
            }
        }, 300);

        const url = '{{ route("admin.export_session_timetable_pdf") }}?subclassID=' + encodeURIComponent(subclassID);

        fetch(url, {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/pdf,application/json'
            }
        })
            .then(function(response) {
                if (!response.ok) {
                    return response.json().catch(function() { return {}; }).then(function(err) {
                        throw new Error(err.error || err.message || ('Server error: ' + response.status));
                    });
                }
                return response.blob();
            })
            .then(function(blob) {
                clearInterval(interval);
                $('#timetablePdfProgressBar').css('width', '100%');
                $('#timetablePdfProgressPercent').text('100%');

                setTimeout(function() {
                    const downloadUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = downloadUrl;
                    a.download = 'Session_Timetable_' + safeName + '_' + new Date().toISOString().slice(0, 10) + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    document.body.removeChild(a);

                    setTimeout(function() {
                        $('#timetablePdfProgressModal').modal('hide');
                    }, 500);
                }, 400);
            })
            .catch(function(error) {
                clearInterval(interval);
                $('#timetablePdfProgressModal').modal('hide');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Export Failed',
                        text: error.message || 'Failed to generate timetable PDF',
                        confirmButtonColor: '#940000'
                    });
                }
                console.error('Timetable PDF Export Error:', error);
            });
    }

    function renderSchoolMasterTable(data) {
        const days = data.days || [];
        const periods = data.periods || [];
        const classRows = data.class_rows || [];
        const grid = data.grid || {};
        if (!classRows.length) {
            return '<thead><tr><th>No classes</th></tr></thead>';
        }
        let html = '<thead><tr><th rowspan="2">Day</th><th rowspan="2">Class</th>';
        periods.forEach(function(p) {
            if (p.is_break) {
                html += '<th rowspan="2" class="school-tt-break">' + (p.break_label || 'Break') + '</th>';
            } else if (p.is_prepo) {
                html += '<th rowspan="2">' + (p.break_label || 'PREPARATION') + '<br><small>' + String(p.start || '').substring(0, 5) + '<br>' + String(p.end || '').substring(0, 5) + '</small></th>';
            } else {
                html += '<th>' + String(p.start || '').substring(0, 5) + '<br>' + String(p.end || '').substring(0, 5) + '</th>';
            }
        });
        html += '</tr><tr>';
        periods.forEach(function(p) {
            if (!p.is_break && !p.is_prepo) {
                html += '<th>' + (p.number || '') + '</th>';
            }
        });
        html += '</tr></thead><tbody>';
        days.forEach(function(day) {
            classRows.forEach(function(row, i) {
                html += '<tr>';
                if (i === 0) {
                    html += '<td class="school-tt-day" rowspan="' + classRows.length + '">' + day.toUpperCase() + '</td>';
                }
                html += '<td class="fw-bold" style="background:' + (row.color || '#f8f8f8') + ';">' + (row.label || '') + '</td>';
                periods.forEach(function(p) {
                    if (p.is_break) {
                        if (i === 0) {
                            html += '<td class="school-tt-break" rowspan="' + classRows.length + '">' + (p.break_label || 'BREAK') + '</td>';
                        }
                    } else {
                        const key = day + '|' + row.key + '|' + p.start + '-' + p.end;
                        const items = grid[key] || [];
                        const cell = items.map(function(it) { return '<div>' + (it.text || '') + '</div>'; }).join('');
                        const extra = p.is_prepo ? ' class="school-tt-prepo"' : '';
                        html += '<td' + extra + '>' + (cell || '&nbsp;') + '</td>';
                    }
                });
                html += '</tr>';
            });
        });
        html += '</tbody>';
        return html;
    }

    $('#loadSchoolTimetableBtn').on('click', function() {
        const btn = $(this);
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Loading...');
        $.ajax({
            url: '{{ route("admin.get_school_session_timetable") }}',
            method: 'GET',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    $('#schoolTimetableTable').html(renderSchoolMasterTable(response));
                    $('#schoolTimetableDisplay').show();
                    $('#schoolTimetableEmpty').hide();
                    $('#exportSchoolTimetablePdfBtn').show();
                } else {
                    $('#schoolTimetableDisplay').hide();
                    $('#exportSchoolTimetablePdfBtn').hide();
                    $('#schoolTimetableEmpty').html(
                        '<i class="bi bi-calendar-x" style="font-size: 4rem; color: #ccc;"></i>' +
                        '<p class="text-muted mt-3">' + (response.error || 'No school timetable found') + '</p>'
                    ).show();
                }
                btn.prop('disabled', false).html(originalHtml);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalHtml);
                const msg = (xhr.responseJSON && xhr.responseJSON.error) || 'Failed to load school timetable';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Error', text: msg, confirmButtonColor: '#940000' });
                }
            }
        });
    });

    $('#school-timetable-tab').on('shown.bs.tab', function() {
        if (!$('#schoolTimetableDisplay').is(':visible')) {
            $('#loadSchoolTimetableBtn').trigger('click');
        }
    });

    $('#exportSchoolTimetablePdfBtn').on('click', function() {
        $('#timetablePdfProgressModal').modal('show');
        $('#timetablePdfProgressBar').css('width', '0%');
        $('#timetablePdfProgressPercent').text('0%');
        let progress = 0;
        const interval = setInterval(function() {
            if (progress < 95) {
                progress += 2 + Math.random() * 5;
                if (progress > 95) progress = 95;
                $('#timetablePdfProgressBar').css('width', progress + '%');
                $('#timetablePdfProgressPercent').text(Math.round(progress) + '%');
            }
        }, 300);
        fetch('{{ route("admin.export_school_session_timetable_pdf") }}', {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/pdf,application/json'
            }
        })
        .then(function(response) {
            if (!response.ok) {
                return response.json().catch(function() { return {}; }).then(function(err) {
                    throw new Error(err.error || err.message || ('Server error: ' + response.status));
                });
            }
            return response.blob();
        })
        .then(function(blob) {
            clearInterval(interval);
            $('#timetablePdfProgressBar').css('width', '100%');
            $('#timetablePdfProgressPercent').text('100%');
            setTimeout(function() {
                const downloadUrl = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = downloadUrl;
                a.download = 'School_Session_Timetable_' + new Date().toISOString().slice(0, 10) + '.pdf';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(downloadUrl);
                document.body.removeChild(a);
                setTimeout(function() { $('#timetablePdfProgressModal').modal('hide'); }, 500);
            }, 400);
        })
        .catch(function(error) {
            clearInterval(interval);
            $('#timetablePdfProgressModal').modal('hide');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Export Failed',
                    text: error.message || 'Failed to generate school timetable PDF',
                    confirmButtonColor: '#940000'
                });
            }
        });
    });
    // Handle Shuffle Session Timetable button
    $('#shuffleSessionTimetableBtn').on('click', function() {
        if (!currentSubclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Class Selected',
                    text: 'Please select a class first'
                });
            }
            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'question',
                title: 'Shuffle Sessions?',
                text: 'This will randomly redistribute all sessions across days and times. This action cannot be undone.',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Shuffle',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    shuffleSessionTimetable(currentSubclassID);
                }
            });
        } else {
            if (confirm('Shuffle all sessions for this class? This action cannot be undone.')) {
                shuffleSessionTimetable(currentSubclassID);
            }
        }
    });

    // Handle Swap Sessions button
    $('#swapSessionsBtn').on('click', function() {
        if (!currentSubclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Class Selected',
                    text: 'Please select a class first'
                });
            }
            return;
        }

        // Load sessions for swap selection
        loadSessionsForSwap(currentSubclassID);
    });

    // Shuffle session timetable
    function shuffleSessionTimetable(subclassID) {
        const btn = $('#shuffleSessionTimetableBtn');
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Shuffling...');

        $.ajax({
            url: '/admin/shuffle-session-timetable',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: { subclassID: subclassID },
            success: function(response) {
                btn.prop('disabled', false).html(originalHtml);
                
                if (response.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Shuffled!',
                            text: response.message || 'Sessions shuffled successfully',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(function() {
                            // Reload the timetable display
                            $('#view_session_subclass_select').val(currentSubclassID);
                            $('#loadSessionTimetableBtn').click();
                        });
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.error || 'Failed to shuffle sessions'
                        });
                    }
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalHtml);
                let errorMsg = xhr.responseJSON?.error || 'Failed to shuffle sessions';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                }
            }
        });
    }

    // Load sessions for swap
    function loadSessionsForSwap(subclassID) {
        $.ajax({
            url: '/admin/get-session-timetable',
            method: 'GET',
            data: { subclassID: subclassID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.sessions && response.sessions.length >= 2) {
                    showSwapSessionsModal(response.sessions);
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Not Enough Sessions',
                            text: 'You need at least 2 sessions to swap'
                        });
                    }
                }
            },
            error: function(xhr) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load sessions'
                    });
                }
            }
        });
    }

    // Show swap sessions modal
    function showSwapSessionsModal(sessions) {
        // Separate prepo and regular sessions
        const prepoSessions = [];
        const regularSessions = [];
        
        sessions.forEach(function(session) {
            const isPrepo = session.is_prepo == 1 || session.is_prepo === true;
            const sessionData = {
                id: session.session_timetableID || session.id,
                subject: session.subject_name || 'N/A',
                teacher: session.teacher_name || 'N/A',
                time: session.start_time + ' - ' + session.end_time,
                day: session.day,
                is_prepo: isPrepo
            };
            
            if (isPrepo) {
                prepoSessions.push(sessionData);
            } else {
                regularSessions.push(sessionData);
            }
        });

        // Group sessions by day for regular sessions
        const regularSessionsByDay = {};
        regularSessions.forEach(function(session) {
            const day = session.day;
            if (!regularSessionsByDay[day]) {
                regularSessionsByDay[day] = [];
            }
            regularSessionsByDay[day].push(session);
        });

        // Group sessions by day for prepo sessions
        const prepoSessionsByDay = {};
        prepoSessions.forEach(function(session) {
            const day = session.day;
            if (!prepoSessionsByDay[day]) {
                prepoSessionsByDay[day] = [];
            }
            prepoSessionsByDay[day].push(session);
        });

        // Combine regular and prepo sessions by day for display
        const allSessionsByDay = {};
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        days.forEach(function(day) {
            allSessionsByDay[day] = [];
            if (regularSessionsByDay[day]) {
                allSessionsByDay[day] = allSessionsByDay[day].concat(regularSessionsByDay[day]);
            }
            if (prepoSessionsByDay[day]) {
                allSessionsByDay[day] = allSessionsByDay[day].concat(prepoSessionsByDay[day]);
            }
        });

        let modalHtml = '<div class="swap-sessions-modal-content">';
        modalHtml += '<p class="text-muted">Select exactly 2 sessions to swap their days and times:</p>';
        modalHtml += '<div class="row mt-3" style="max-height: 400px; overflow-y: auto;">';
        
        days.forEach(function(day) {
            if (allSessionsByDay[day] && allSessionsByDay[day].length > 0) {
                modalHtml += '<div class="col-md-6 mb-3">';
                modalHtml += '<h6><strong>' + day + '</strong></h6>';
                modalHtml += '<div class="list-group">';
                
                allSessionsByDay[day].forEach(function(session) {
                    const prepoBadge = session.is_prepo ? '<span class="badge bg-success">Prepo</span> ' : '';
                    const sessionType = session.is_prepo ? 'prepo' : 'regular';
                    modalHtml += '<label class="list-group-item swap-session-item" style="cursor: pointer;">';
                    modalHtml += '<div class="d-flex justify-content-between align-items-center">';
                    modalHtml += '<div>';
                    modalHtml += prepoBadge + '<strong>' + session.subject + '</strong><br>';
                    modalHtml += '<small class="text-muted">' + session.teacher + '</small><br>';
                    modalHtml += '<small class="text-info">' + session.time + '</small>';
                    modalHtml += '</div>';
                    modalHtml += '<input type="checkbox" class="session-checkbox" data-session-id="' + session.id + '" data-session-type="' + sessionType + '" style="cursor: pointer;">';
                    modalHtml += '</div>';
                    modalHtml += '</label>';
                });
                
                modalHtml += '</div>';
                modalHtml += '</div>';
            }
        });
        
        modalHtml += '</div>';
        modalHtml += '<div class="mt-3 text-center">';
        modalHtml += '<button type="button" class="btn btn-primary" id="confirmSwapBtn" disabled>';
        modalHtml += '<i class="bi bi-arrow-left-right"></i> Swap Selected Sessions';
        modalHtml += '</button>';
        modalHtml += '<button type="button" class="btn btn-secondary ms-2" id="cancelSwapBtn">Cancel</button>';
        modalHtml += '</div>';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Swap Sessions',
                html: modalHtml,
                width: '900px',
                showCancelButton: false,
                showConfirmButton: false,
                didOpen: () => {
                    let selectedSessions = [];

                    // Handle checkbox clicks
                    $('.session-checkbox').on('change', function() {
                        const sessionID = $(this).data('session-id');
                        const sessionType = $(this).data('session-type');
                        const isChecked = $(this).is(':checked');
                        
                        if (isChecked) {
                            // Check if we already have 2 sessions selected
                            if (selectedSessions.length >= 2) {
                                $(this).prop('checked', false);
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Maximum 2 Sessions',
                                    text: 'Please select only 2 sessions to swap',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                return;
                            }
                            
                            // If we already have 1 session selected, check if types match
                            if (selectedSessions.length === 1) {
                                const firstSessionType = selectedSessions[0].type;
                                if (firstSessionType !== sessionType) {
                                    $(this).prop('checked', false);
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Session Type Mismatch',
                                        text: 'You can only swap sessions of the same type (Prepo with Prepo, Regular with Regular)',
                                        timer: 3000,
                                        showConfirmButton: false
                                    });
                                    return;
                                }
                            }
                            
                            selectedSessions.push({ id: sessionID, type: sessionType });
                        } else {
                            selectedSessions = selectedSessions.filter(s => s.id !== sessionID);
                        }
                        
                        // Update swap button state
                        $('#confirmSwapBtn').prop('disabled', selectedSessions.length !== 2);
                    });

                    // Handle confirm swap
                    $('#confirmSwapBtn').on('click', function() {
                        if (selectedSessions.length === 2) {
                            // Ensure both sessions are of the same type
                            if (selectedSessions[0].type !== selectedSessions[1].type) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Invalid Selection',
                                    text: 'Cannot swap sessions of different types'
                                });
                                return;
                            }
                            swapSessions(currentSubclassID, selectedSessions[0].id, selectedSessions[1].id);
                            Swal.close();
                        }
                    });

                    // Handle cancel
                    $('#cancelSwapBtn').on('click', function() {
                        Swal.close();
                    });
                }
            });
        }
    }

    // Swap two sessions
    function swapSessions(subclassID, session1ID, session2ID) {
        $.ajax({
            url: '/admin/swap-session-timetable',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                subclassID: subclassID,
                session1ID: session1ID,
                session2ID: session2ID
            },
            success: function(response) {
                if (response.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Swapped!',
                            text: response.message || 'Sessions swapped successfully',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(function() {
                            // Reload the timetable display
                            $('#view_session_subclass_select').val(currentSubclassID);
                            $('#loadSessionTimetableBtn').click();
                        });
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.error || 'Failed to swap sessions'
                        });
                    }
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.error || 'Failed to swap sessions';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                }
            }
        });
    }

    // Handle Edit Timetable button
    $('#editTimetableBtn').on('click', function() {
        if (!currentSubclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Class Selected',
                    text: 'Please select a class first'
                });
            }
            return;
        }

        // Load existing timetable data for editing
        loadTimetableForEditing(currentSubclassID);
    });

    // Store editing state
    let isEditingMode = false;
    let editingSubclassID = null;

    // Load timetable data for editing
    function loadTimetableForEditing(subclassID) {
        editingSubclassID = subclassID;
        isEditingMode = true;
        
        $.ajax({
            url: '/admin/get-session-timetable',
            method: 'GET',
            data: { subclassID: subclassID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Open create modal and switch to class session timetable
                    $('#createTimetableModal').modal('show');
                    $('input[name="timetable_category_main"][value="class"]').prop('checked', true).trigger('change');
                    
                    // Wait for form to be ready
                    setTimeout(function() {
                        // Check if definition exists - if not, show error
                        if (!response.definition) {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Timetable definition not found. Please create definition first.'
                                });
                            }
                            return;
                        }
                        
                        // Store definition globally
                        timetableDefinition = {
                            definitionID: response.definition.definitionID || null,
                            session_start_time: response.definition.session_start_time,
                            session_end_time: response.definition.session_end_time,
                            has_prepo: response.definition.has_prepo,
                            prepo_start_time: response.definition.prepo_start_time || '',
                            prepo_end_time: response.definition.prepo_end_time || '',
                            break_times: response.break_times || [],
                            session_types: response.session_types ? (Array.isArray(response.session_types) ? response.session_types : Object.values(response.session_types)) : []
                        };
                        
                        // Ensure Step 2 is shown (skip definition if exists)
                        $('#existingDefinitionDisplay').show();
                        $('#sessionDefinitionStep').hide();
                        $('#sessionTimetableStep').show();
                        
                        // Hide "Add New Class" button in edit mode
                        $('#addNewClassBtn').hide();
                        
                        // Hide "Save All" and default submit button, show "Update Timetable"
                        $('#saveAllTimetablesBtn').hide();
                        $('#createTimetableForm button[type="submit"]').hide();
                        
                        if ($('#updateTimetableBtn').length === 0) {
                            $('#saveAllTimetablesBtn').after('<button type="button" class="btn btn-success mt-3" id="updateTimetableBtn" style="display: none;"><i class="bi bi-check-circle"></i> Update Timetable</button>');
                        }
                        $('#updateTimetableBtn').show();
                        
                        // Clear existing forms
                        $('#classTimetableForms').empty();
                        classTimetableCounter = 0;
                        
                        // Add class form
                        addClassTimetableForm();
                        
                        const classIndex = $('.class-timetable-form').first().data('class-index');
                        
                        // Select subclass - this will trigger loading of subjects
                        const subclassSelect = $(`.subclass-select[data-class-index="${classIndex}"]`);
                        subclassSelect.val(subclassID).attr('disabled', true); // Disable in edit mode
                        
                        // Trigger change to load subjects and initialize days
                        subclassSelect.trigger('change');
                        
                        // Wait for subjects and days to initialize, then load sessions
                        setTimeout(function() {
                            loadExistingSessionsIntoForm(classIndex, subclassID, response.sessions || [], response.definition);
                            
                            // Highlight the form
                            $(`.class-timetable-form[data-class-index="${classIndex}"]`).css('border', '2px solid #ffc107');
                            
                            // Scroll to form
                            $('html, body').animate({
                                scrollTop: $(`.class-timetable-form[data-class-index="${classIndex}"]`).offset().top - 100
                            }, 500);
                        }, 1500);
                    }, 500);
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.error || 'No timetable data found for editing'
                        });
                    }
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.error || 'Failed to load timetable for editing';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                }
            }
        });
    }

    // Handle Update Timetable button
    $(document).on('click', '#updateTimetableBtn', function() {
        if (!editingSubclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'No class selected for editing'
                });
            }
            return;
        }

        const classIndex = $('.class-timetable-form').first().data('class-index');
        if (!classIndex) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'No timetable form found'
                });
            }
            return;
        }

        // Collect timetable data (same as save all, but for one class)
        const timetables = [];
        let hasErrors = false;
        
        $('.form-control').removeClass('is-invalid');
        $('.form-select').removeClass('is-invalid');
        $('.day-timetable').removeClass('border-danger');

        // Get subclass
        const subclassSelect = $(`.subclass-select[data-class-index="${classIndex}"]`);
        const subclassID = editingSubclassID || subclassSelect.val();
        
        if (!subclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'Please select a class'
                });
            }
            return;
        }

        // Collect sessions for this class
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        days.forEach(function(day) {
            // Regular sessions
            $(`#sessions-${classIndex}-${day} .session-form-row`).each(function() {
                const collected = collectSessionData($(this), subclassID, day, false);
                if (!pushCollectedSessions(timetables, null, day, collected)) {
                    hasErrors = true;
                    validateSessionInputs($(this), classIndex, day);
                }
            });

            // Prepo sessions
            $(`#prepo-${classIndex}-${day} .session-form-row`).each(function() {
                const collected = collectSessionData($(this), subclassID, day, true);
                if (!pushCollectedSessions(timetables, null, day, collected)) {
                    hasErrors = true;
                    validateSessionInputs($(this), classIndex, day);
                }
            });
        });

        if (hasErrors || timetables.length === 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'Please fill all required fields for all sessions'
                });
            }
            return;
        }

        // Show loading
        const btn = $(this);
        const originalText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Checking...');

        revalidateAllTeacherConflicts().then(function() {
            if (hasVisibleTeacherConflictErrors()) {
                btn.prop('disabled', false).html(originalText);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Teacher session conflict',
                        text: 'This teacher already has a session at this time. Fix the red alerts before updating.'
                    });
                }
                return;
            }

            btn.html('<span class="spinner-border spinner-border-sm"></span> Updating...');

            // Send update request as JSON (avoids max_input_vars truncating large timetables)
            $.ajax({
                url: '/admin/save-class-session-timetables',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                data: JSON.stringify({
                    timetables: timetables
                }),
                success: function(response) {
                    btn.prop('disabled', false).html(originalText);
                    
                    if (response.success) {
                        loadTeacherSessionConflicts();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message || 'Timetable updated successfully',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(function() {
                                $('#createTimetableModal').modal('hide');
                                resetEditMode();
                                
                                // Reload the timetable display
                                if (currentSubclassID) {
                                    // Set the select to current subclass and trigger load
                                    $('#view_session_subclass_select').val(currentSubclassID);
                                    $('#loadSessionTimetableBtn').click();
                                }
                            });
                        } else {
                            $('#createTimetableModal').modal('hide');
                            resetEditMode();
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.error || 'Failed to update timetable'
                            });
                        }
                        if (response.error_code === 'teacher_session_conflict') {
                            loadTeacherSessionConflicts();
                        }
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(originalText);
                    let errorMsg = xhr.responseJSON?.error || 'Failed to update timetable';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                    if (xhr.responseJSON?.error_code === 'teacher_session_conflict') {
                        loadTeacherSessionConflicts();
                    }
                }
            });
        });
    });


    // Reset edit mode
    function resetEditMode() {
        isEditingMode = false;
        editingSubclassID = null;
        $('#updateTimetableBtn').hide();
        $('#saveAllTimetablesBtn').show();
        $('#addNewClassBtn').show();
        $('#createTimetableForm button[type="submit"]').show();
        $('.subclass-select').prop('disabled', false);
    }

    // Reset edit mode when modal is closed (add to existing handler)
    $('#createTimetableModal').on('hidden.bs.modal', function() {
        // Keep draft when closing, do not wipe user's unsaved work
        saveTimetableDraft(true);
        if (skipNextTimetableReset) {
            skipNextTimetableReset = false;
            return;
        }
        // Only fully reset when there is no draft (fresh open next time)
        if (getTimetableDraft()) {
            resetEditMode();
            return;
        }
        resetEditMode();
        // Also reset form
        $('#createTimetableForm')[0].reset();
        $('#timetableFormErrors').hide();
        $('#class_subjectID').html('<option value="">Select Class First</option>');
        $('#days_timetable').html('');
        $('#days_info').hide();
        // Reset required attributes based on selected category
        const category = $('input[name="timetable_category_main"]:checked').val();
        if (category === 'exam') {
            $('#session_start_time, #session_end_time, #prepo_start_time, #prepo_end_time').removeAttr('required').prop('disabled', true);
        } else {
            $('#session_start_time, #session_end_time').prop('disabled', false).attr('required', 'required');
            $('#prepo_start_time, #prepo_end_time').prop('disabled', false);
        }
    });

    // Load existing sessions into form
    function loadExistingSessionsIntoForm(classIndex, subclassID, sessions, definition) {
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        
        // Clear any existing sessions first to prevent duplicates
        days.forEach(function(day) {
            $(`#sessions-${classIndex}-${day}`).empty();
            $(`#prepo-${classIndex}-${day}`).empty();
        });
        
        // Wait a bit more for subjects to be loaded
        let attempts = 0;
        const maxAttempts = 25; // 5 seconds max (25 * 200ms)
        
        // Track loaded sessions to prevent duplicates
        const loadedSessions = new Set();
        
        const checkSubjects = setInterval(function() {
            attempts++;
            const subjects = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subjects') || [];
            const sessionTypes = timetableDefinition ? timetableDefinition.session_types : [];
            
            if (subjects.length === 0 && attempts < maxAttempts) {
                // Subjects not loaded yet, wait more
                return;
            }
            
            clearInterval(checkSubjects);
            
            if (subjects.length === 0) {
                console.error('Subjects not loaded after maximum attempts');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load subjects. Please try again.'
                    });
                }
                return;
            }
            
            // Get subjects map for quick lookup
            const subjectsMap = {};
            subjects.forEach(function(subj) {
                const groupedId = subj.class_subjectID || subj.subjectID;
                if (groupedId) {
                    subjectsMap[groupedId] = subj;
                }
                (subj.stream_assignments || []).forEach(function(a) {
                    if (a && a.class_subjectID) {
                        subjectsMap[a.class_subjectID] = subj;
                    }
                });
            });
            
            // Get session types map
            const sessionTypesMap = {};
            if (sessionTypes && sessionTypes.length > 0) {
                sessionTypes.forEach(function(st) {
                    const typeID = st.session_typeID || st.id;
                    sessionTypesMap[typeID] = st;
                });
            }

            // Group parallel Optional subjects that share the same period
            const periodGroups = {};
            const periodOrder = [];
            sessions.forEach(function(session) {
                const sessionKey = `${session.day}-${session.start_time}-${session.end_time}-${session.class_subjectID || session.subjectID}-${session.teacherID}-${session.is_prepo ? 'prepo' : 'regular'}`;
                if (loadedSessions.has(sessionKey)) {
                    return;
                }
                loadedSessions.add(sessionKey);

                const periodKey = [
                    session.day,
                    session.start_time,
                    session.end_time,
                    session.session_typeID,
                    session.is_prepo ? 1 : 0
                ].join('|');

                if (!periodGroups[periodKey]) {
                    periodGroups[periodKey] = [];
                    periodOrder.push(periodKey);
                }
                periodGroups[periodKey].push(session);
            });

            periodOrder.forEach(function(periodKey) {
                const group = periodGroups[periodKey];
                const first = group[0];
                const day = first.day;
                const isPrepo = first.is_prepo == 1 || first.is_prepo === true;
                const sessionTypeID = first.session_typeID;
                const sessionType = sessionTypesMap[sessionTypeID];
                const sessionTypeName = sessionType ? (sessionType.name || sessionType.type || '').toLowerCase() : '';
                const isFreeSession = sessionTypeName.includes('free');
                const mainClassMode = isMainClassCreateScope()
                    || $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('create-scope') === 'main_class';

                if (!sessionType) {
                    console.warn('Session type not found for session:', first);
                    return;
                }

                if (mainClassMode && !isFreeSession) {
                    const uniqueEntries = [];
                    const seenGrouped = new Set();
                    group.forEach(function(session) {
                        const rawId = session.class_subjectID || session.subjectID;
                        const subject = subjectsMap[rawId];
                        const groupedId = subject ? (subject.class_subjectID || subject.subjectID) : rawId;
                        if (!groupedId || seenGrouped.has(String(groupedId))) {
                            return;
                        }
                        seenGrouped.add(String(groupedId));
                        uniqueEntries.push({
                            subjectID: groupedId,
                            teacherID: session.teacherID,
                            teacherName: session.teacher_name || session.teacherName || ''
                        });
                    });
                    if (uniqueEntries.length === 0) {
                        return;
                    }
                    const sessionCounter = Date.now() + Math.random() + Math.random();
                    renderSessionFormWithData(classIndex, day, isPrepo, subjects, sessionTypes, definition, sessionCounter, {
                        subjects: uniqueEntries,
                        sessionTypeID: sessionTypeID,
                        startTime: first.start_time,
                        endTime: first.end_time
                    });
                    return;
                }

                const subjectEntries = [];
                let allOptional = group.length > 0;

                group.forEach(function(session) {
                    const subjectID = session.class_subjectID || session.subjectID;
                    const subject = subjectsMap[subjectID];
                    if (!subject && !isFreeSession) {
                        allOptional = false;
                        return;
                    }
                    if (subject && subject.student_status !== 'Optional') {
                        allOptional = false;
                    }
                    subjectEntries.push({
                        subjectID: subjectID,
                        teacherID: session.teacherID,
                        teacherName: session.teacher_name || session.teacherName || ''
                    });
                });

                // Merge into one period card only when 2+ Optional subjects share the slot
                if (!isFreeSession && group.length > 1 && allOptional && subjectEntries.length === group.length) {
                    const sessionCounter = Date.now() + Math.random() + Math.random();
                    renderSessionFormWithData(classIndex, day, isPrepo, subjects, sessionTypes, definition, sessionCounter, {
                        subjects: subjectEntries,
                        sessionTypeID: sessionTypeID,
                        startTime: first.start_time,
                        endTime: first.end_time
                    });
                    return;
                }

                // Otherwise render each session as its own card
                group.forEach(function(session) {
                    const subjectID = session.class_subjectID || session.subjectID;
                    const subject = subjectsMap[subjectID];
                    if (!subject && !isFreeSession) {
                        console.warn('Subject not found for non-free session:', session);
                        return;
                    }
                    const sessionCounter = Date.now() + Math.random() + Math.random();
                    renderSessionFormWithData(classIndex, day, isPrepo, subjects, sessionTypes, definition, sessionCounter, {
                        subjectID: subjectID,
                        sessionTypeID: session.session_typeID,
                        startTime: session.start_time,
                        endTime: session.end_time,
                        teacherID: session.teacherID,
                        teacherName: session.teacher_name || session.teacherName || ''
                    });
                });
            });
        }, 200);
        
        // Timeout after 5 seconds
        setTimeout(function() {
            clearInterval(checkSubjects);
        }, 5000);
    }

    // Render session form with pre-filled data
    function renderSessionFormWithData(classIndex, day, isPrepo, subjects, sessionTypes, definition, sessionCounter, sessionData) {
        const sessionTypeOptions = (Array.isArray(sessionTypes) ? sessionTypes : Object.values(sessionTypes || {})).map(st => 
            `<option value="${st.session_typeID || st.id}" data-minutes="${st.minutes}">${st.name || st.type} (${st.minutes} min)</option>`
        ).join('');

        // Support single subject (legacy) or multiple optional subjects in one period
        const subjectEntries = sessionData.subjects && sessionData.subjects.length
            ? sessionData.subjects
            : [{
                subjectID: sessionData.subjectID,
                teacherID: sessionData.teacherID,
                teacherName: sessionData.teacherName
            }];

        let subjectPairsHtml = '';
        if (subjects.length > 0) {
            const selectedIds = subjectEntries.map(e => String(e.subjectID || '')).filter(Boolean);
            subjectEntries.forEach(function(entry, idx) {
                const excludeIds = selectedIds.filter(id => id !== String(entry.subjectID || ''));
                subjectPairsHtml += buildSubjectPairHtml(
                    subjects,
                    entry.subjectID,
                    idx > 0,
                    excludeIds,
                    idx > 0
                );
                // Prefer saved teacher name/id over subject defaults
                // Applied after append below
            });
        } else {
            subjectPairsHtml = `<div class="session-subject-pair mb-2"><select class="form-control session-subject" required><option value="">No subjects available</option></select></div>`;
        }

        // Get session start/end times from definition
        const sessionStart = definition ? definition.session_start_time : '08:00';
        const sessionEnd = definition ? definition.session_end_time : '15:00';
        const prepoStart = definition && definition.has_prepo ? definition.prepo_start_time : '';
        const prepoEnd = definition && definition.has_prepo ? definition.prepo_end_time : '';

        // Use provided session data or defaults
        const initialStartTime = sessionData.startTime || (isPrepo ? prepoStart : sessionStart);
        const initialEndTime = sessionData.endTime || (isPrepo ? prepoEnd : sessionEnd);
        
        const sessionHtml = `
            <div class="card mb-2 session-form-row" data-session-id="${sessionCounter}" data-is-prepo="${isPrepo}">
                <div class="card-body">
                    <div class="row align-items-start">
                        <div class="col-md-4 session-subjects-col">
                            <label>Subject <span class="text-danger">*</span></label>
                            <div class="session-subject-pairs">
                                ${subjectPairsHtml}
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary add-optional-to-period mt-1" style="display:none;">
                                <i class="bi bi-plus-circle"></i> Add optional subject to this period
                            </button>
                            <small class="text-info optional-period-hint d-none d-block mt-1">
                                <i class="bi bi-info-circle"></i> Optional subjects can share one period (e.g. Physics &amp; History).
                            </small>
                        </div>
                        <div class="col-md-2">
                            <label>Session Type <span class="text-danger">*</span></label>
                            <select class="form-control session-type-select" required>
                                <option value="">Select Type</option>
                                ${sessionTypeOptions}
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Start Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control session-start-time" 
                                   value="${initialStartTime}" required>
                        </div>
                        <div class="col-md-2">
                            <label>End Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control session-end-time" 
                                   value="${initialEndTime}" required>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-sm btn-danger remove-session d-block" data-class-index="${classIndex}" data-day="${day}">
                                <i class="bi bi-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                    <div class="alert alert-danger mt-2 session-validation-error" style="display: none;"></div>
                </div>
            </div>
        `;

        const container = isPrepo ? 
            $(`#prepo-${classIndex}-${day}`) : 
            $(`#sessions-${classIndex}-${day}`);
        
        container.append(sessionHtml);

        const sessionRow = container.find(`.session-form-row[data-session-id="${sessionCounter}"]`);

        // Apply saved teacher info per pair
        sessionRow.find('.session-subject-pair').each(function(idx) {
            const entry = subjectEntries[idx];
            if (!entry) return;
            if (entry.subjectID) {
                $(this).find('.session-subject').val(entry.subjectID);
            }
            if (entry.teacherID) {
                $(this).find('.session-teacher-id').val(entry.teacherID);
            }
            if (entry.teacherName) {
                $(this).find('.session-teacher-display').val(entry.teacherName);
                $(this).find('.session-teacher-info').text('Assigned to this subject');
            }
        });
        
        if (sessionData.sessionTypeID) {
            sessionRow.find('.session-type-select').val(sessionData.sessionTypeID);
        }
        
        // Set times immediately
        if (sessionData.startTime) {
            sessionRow.find('.session-start-time').val(sessionData.startTime);
        }
        if (sessionData.endTime) {
            sessionRow.find('.session-end-time').val(sessionData.endTime);
        }

        // Attach event handlers first
        attachSessionEventHandlers(sessionRow, classIndex, day, isPrepo, definition);
        
        // Then trigger change events after handlers are attached (small delay to ensure handlers are ready)
        setTimeout(function() {
            // Check if this is a free session first
            const sessionTypeName = sessionRow.find('.session-type-select option:selected').text().toLowerCase();
            const isFreeSession = sessionTypeName.includes('free');
            
            if (isFreeSession) {
                sessionRow.find('.session-subjects-col').hide();
                sessionRow.find('.session-subject').removeAttr('required');
                sessionRow.find('.session-teacher-id').removeAttr('required');
            }
            
            refreshOptionalPeriodControls(sessionRow);
            updateAllSubjectDropdowns(classIndex);

            if (!isFreeSession) {
                sessionRow.find('.session-subject').each(function() {
                    if ($(this).val()) {
                        $(this).trigger('change');
                    }
                });
            }
            if (sessionData.sessionTypeID) {
                sessionRow.find('.session-type-select').trigger('change');
            }
        }, 50);
    }

    // Attach event handlers for session form
    function attachSessionEventHandlers(sessionRow, classIndex, day, isPrepo, definition) {
        bindSubjectPairEvents(sessionRow, classIndex, day);

        // Auto-calculate end time when session type changes
        sessionRow.find('.session-type-select').off('change').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const sessionTypeName = selectedOption.text().toLowerCase();
            const isFreeSession = sessionTypeName.includes('free');
            
            const subjectsCol = sessionRow.find('.session-subjects-col');
            
            if (isFreeSession) {
                subjectsCol.hide();
                sessionRow.find('.session-subject').removeAttr('required');
                sessionRow.find('.session-teacher-id').removeAttr('required');
                sessionRow.find('.session-subject').val('');
                sessionRow.find('.session-teacher-id').val('');
                sessionRow.find('.session-teacher-display').val('');
                sessionRow.find('.add-optional-to-period').hide();
                sessionRow.find('.optional-period-hint').addClass('d-none').hide();
            } else {
                subjectsCol.show();
                sessionRow.find('.session-subject').attr('required', 'required');
                refreshOptionalPeriodControls(sessionRow);
            }
            
            const startTime = sessionRow.find('.session-start-time').val();
            const minutes = selectedOption.data('minutes');
            if (startTime && minutes) {
                const endTime = calculateEndTime(startTime, minutes);
                sessionRow.find('.session-end-time').val(endTime);
                validateSession(sessionRow, classIndex, day);
            }
        });

        // Validate on time change
        sessionRow.find('.session-start-time, .session-end-time').off('change').on('change', function() {
            validateSession(sessionRow, classIndex, day);
            recalculateSubsequentSessions(classIndex, day, isPrepo);
        });
    }

    // Handle Delete Timetable button
    $('#deleteTimetableBtn').on('click', function() {
        if (!currentSubclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Class Selected',
                    text: 'Please select a class first'
                });
            }
            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Delete Timetable?',
                text: 'Are you sure you want to delete the timetable for this class? This action cannot be undone.',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteClassTimetable(currentSubclassID);
                }
            });
        } else {
            if (confirm('Are you sure you want to delete the timetable for this class?')) {
                deleteClassTimetable(currentSubclassID);
            }
        }
    });

    // Delete class timetable
    function deleteClassTimetable(subclassID) {
        $.ajax({
            url: '/admin/delete-class-session-timetable',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: { subclassID: subclassID },
            success: function(response) {
                if (response.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message || 'Timetable deleted successfully',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                    loadTeacherSessionConflicts();
                    // Clear display
                    $('#sessionTimetableDisplay').hide();
                    $('#sessionTimetableEmpty').html(
                        '<div class="text-center py-5">' +
                        '<i class="bi bi-calendar-x" style="font-size: 4rem; color: #ccc;"></i>' +
                        '<p class="text-muted mt-3">No timetable defined for this class</p>' +
                        '<p class="text-muted"><small>Please create a timetable for this class first</small></p>' +
                        '</div>'
                    ).show();
                    $('#timetableActions').hide();
                    currentSubclassID = null;
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.error || 'Failed to delete timetable'
                        });
                    }
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.error || 'Failed to delete timetable';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                }
            }
        });
    }

    // Consolidated listener at line 944 handles this now

    // Check for existing timetable definition
    function checkExistingDefinition() {
        if (isEditingMode) return;
        $.ajax({
            url: '/admin/get-session-timetable-definition',
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.definition) {
                    // Display existing definition
                    displayExistingDefinition(response.definition);
                    $('#existingDefinitionDisplay').show();
                    $('#sessionDefinitionStep').hide();
                    $('#sessionTimetableStep').hide();
                } else {
                    // No definition exists, show form
                    $('#existingDefinitionDisplay').hide();
                    $('#sessionDefinitionStep').show();
                    $('#sessionTimetableStep').hide();
                }
            },
            error: function(xhr) {
                console.error('Error checking definition:', xhr);
                // On error, show form to create new
                $('#existingDefinitionDisplay').hide();
                $('#sessionDefinitionStep').show();
                $('#sessionTimetableStep').hide();
            }
        });
    }

    // Display existing definition in table
    function displayExistingDefinition(definition) {
        let html = '<table class="table table-bordered">';
        html += '<thead class="table-light"><tr><th>Setting</th><th>Value</th></tr></thead>';
        html += '<tbody>';
        
        // Session Times
        html += '<tr><td><strong>Session Start Time</strong></td><td>' + definition.session_start_time + '</td></tr>';
        html += '<tr><td><strong>Session End Time</strong></td><td>' + definition.session_end_time + '</td></tr>';
        
        // Prepo
        if (definition.has_prepo) {
            html += '<tr><td><strong>Has Prepo</strong></td><td>Yes</td></tr>';
            html += '<tr><td><strong>Prepo Start Time</strong></td><td>' + definition.prepo_start_time + '</td></tr>';
            html += '<tr><td><strong>Prepo End Time</strong></td><td>' + definition.prepo_end_time + '</td></tr>';
        } else {
            html += '<tr><td><strong>Has Prepo</strong></td><td>No</td></tr>';
        }
        
        // Break Times
        if (definition.break_times && definition.break_times.length > 0) {
            html += '<tr><td><strong>Break Times</strong></td><td>';
            definition.break_times.forEach(function(bt, index) {
                html += 'Break ' + (index + 1) + ': ' + bt.start_time + ' - ' + bt.end_time + '<br>';
            });
            html += '</td></tr>';
        } else {
            html += '<tr><td><strong>Break Times</strong></td><td>None</td></tr>';
        }
        
        // Session Types
        if (definition.session_types && definition.session_types.length > 0) {
            html += '<tr><td><strong>Session Types</strong></td><td>';
            definition.session_types.forEach(function(st) {
                html += '<span class="badge bg-primary me-1">' + st.name + ' (' + st.minutes + ' min)</span>';
            });
            html += '</td></tr>';
        }
        
        html += '</tbody></table>';
        $('#definitionTableContainer').html(html);
    }

    // Handle Edit Definition button
    $('#editDefinitionBtn').on('click', function() {
        $('#existingDefinitionDisplay').hide();
        $('#sessionDefinitionStep').show();
        
        // Load existing definition into form
        $.ajax({
            url: '/admin/get-session-timetable-definition',
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.definition) {
                    const def = response.definition;
                    
                    // Load session times
                    $('#session_start_time').val(def.session_start_time);
                    $('#session_end_time').val(def.session_end_time);
                    
                    // Load prepo
                    if (def.has_prepo == 1 || def.has_prepo === true || def.has_prepo == '1') {
                        $('#has_prepo').prop('checked', true).trigger('change');
                        $('#prepo_start_time').val(def.prepo_start_time);
                        $('#prepo_end_time').val(def.prepo_end_time);
                    } else {
                        // Ensure checkbox is unchecked if has_prepo is false
                        $('#has_prepo').prop('checked', false).trigger('change');
                        $('#prepo_start_time').val('');
                        $('#prepo_end_time').val('');
                    }
                    
                    // Load break times
                    if (def.break_times && def.break_times.length > 0) {
                        $('#break_time_count').val(def.break_times.length).trigger('change');
                        setTimeout(function() {
                            def.break_times.forEach(function(bt, index) {
                                $(`#break_${index + 1}_start_time`).val(bt.start_time);
                                $(`#break_${index + 1}_end_time`).val(bt.end_time);
                            });
                        }, 100);
                    }
                    
                    // Load session types
                    if (def.session_types && def.session_types.length > 0) {
                        def.session_types.forEach(function(st) {
                            addSessionTypeRow();
                            setTimeout(function() {
                                const lastRow = $('.session-type-row').last();
                                lastRow.find('.session-type-select').val(st.type);
                                if (st.type === 'custom') {
                                    lastRow.find('.session-type-select').trigger('change');
                                    const index = lastRow.find('.session-type-select').data('index');
                                    $(`#custom-name-${index}`).val(st.name);
                                }
                                lastRow.find('.session-minutes').val(st.minutes);
                            }, 50);
                        });
                    }
                }
            },
            error: function(xhr) {
                console.error('Error loading definition:', xhr);
            }
        });
    });

    // Handle Continue with Definition button
    $('#continueWithDefinitionBtn').on('click', function() {
        loadDefinitionData();
        $('#existingDefinitionDisplay').hide();
        $('#sessionDefinitionStep').hide();
        $('#sessionTimetableStep').show();
    });

    // Store definition data globally
    let timetableDefinition = null;
    let classTimetableCounter = 0;
    let selectedClasses = [];

    function isMainClassCreateScope() {
        return $('#session_create_scope').val() === 'main_class';
    }

    $('#session_create_scope').on('change', function() {
        $('#classTimetableForms').empty();
        classTimetableCounter = 0;
        $('#saveAllTimetablesBtn').hide();
    });

    // Load definition data when Step 2 is shown
    function loadDefinitionData() {
        $.ajax({
            url: '/admin/get-session-timetable-definition',
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.definition) {
                    timetableDefinition = response.definition;
                    // Load session types with IDs
                    loadSessionTypes();
                }
            },
            error: function(xhr) {
                console.error('Error loading definition:', xhr);
            }
        });
    }

    // Load session types from database
    function loadSessionTypes(callback) {
        if (!timetableDefinition || !timetableDefinition.id) {
            if (callback) callback([]);
            return;
        }

        $.ajax({
            url: '/admin/get-session-types',
            method: 'GET',
            data: { definitionID: timetableDefinition.id },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.types) {
                    if (callback) callback(response.types);
                } else {
                    if (callback) callback([]);
                }
            },
            error: function(xhr) {
                console.error('Error loading session types:', xhr);
                if (callback) callback([]);
            }
        });
    }

    // Handle Add New Class button
    $('#addNewClassBtn').on('click', function() {
        addClassTimetableForm();
    });

    // Add class timetable form
    function addClassTimetableForm() {
        classTimetableCounter++;
        const mainClassMode = isMainClassCreateScope();
        const classSelectHtml = mainClassMode ? `
                    <div class="form-group mb-3">
                        <label>Select Main Class <span class="text-danger">*</span></label>
                        <select class="form-control main-class-select" data-class-index="${classTimetableCounter}" required>
                            <option value="">Select Main Class...</option>
                            @foreach($classes ?? [] as $class)
                                <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">All streams in this class. One period can include different subjects per stream.</small>
                        <div class="main-class-conflict-msg text-danger small mt-1" style="display:none;"></div>
                    </div>
        ` : `
                    <div class="form-group mb-3">
                        <label>Select Class (Subclass) <span class="text-danger">*</span></label>
                        <select class="form-control subclass-select" data-class-index="${classTimetableCounter}" required>
                            <option value="">Select Class...</option>
                            @foreach($subclasses ?? [] as $subclass)
                                @php
                                    $className = $subclass->class->class_name ?? $subclass->class_name ?? '';
                                    $subclassName = trim($subclass->subclass_name ?? '');
                                    $displayName = $subclassName ? $className . ' ' . $subclassName : $className;
                                @endphp
                                <option value="{{ $subclass->subclassID }}"
                                        data-class-name="{{ $className }}"
                                        data-subclass-name="{{ $subclassName }}">
                                    {{ $displayName }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Select the class/subclass for this timetable</small>
                    </div>
        `;
        const classFormHtml = `
            <div class="card mb-3 class-timetable-form" data-class-index="${classTimetableCounter}" data-create-scope="${mainClassMode ? 'main_class' : 'subclass'}">
                <div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">${mainClassMode ? 'Main Class Timetable' : 'Class Timetable'} ${classTimetableCounter}</h6>
                    <button type="button" class="btn btn-sm btn-light remove-class-form">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
                <div class="card-body">
                    ${classSelectHtml}

                    <!-- Days Container -->
                    <div class="days-container" id="days-container-${classTimetableCounter}">
                        <!-- Days will be added dynamically -->
                    </div>
                </div>
            </div>
        `;
        
        $('#classTimetableForms').append(classFormHtml);
        $('#saveAllTimetablesBtn').show();
        
        // Disable subclasses with timetables in the new dropdown
        setTimeout(function() {
            disableSubclassesWithTimetables();
        }, 100);

        if (mainClassMode) {
            $(`.main-class-select[data-class-index="${classTimetableCounter}"]`).on('change', function() {
                const classID = $(this).val();
                const classIndex = $(this).data('class-index');
                const form = $(`.class-timetable-form[data-class-index="${classIndex}"]`);
                form.find('.main-class-conflict-msg').hide().empty();
                if (classID) {
                    checkMainClassStreamTimetables(classID, classIndex);
                } else {
                    $(`#days-container-${classIndex}`).empty();
                }
            });
        } else {
            $(`.subclass-select[data-class-index="${classTimetableCounter}"]`).on('change', function() {
                const subclassID = $(this).val();
                const classIndex = $(this).data('class-index');
                if (subclassID) {
                    checkSubclassTimetableStatus(subclassID, classIndex);
                    initializeDaysForClass(classIndex, subclassID);
                    updateSubclassDropdowns(classIndex);
                } else {
                    $(`#days-container-${classIndex}`).empty();
                }
            });
        }
    }

    // Update subclass dropdowns to disable classes with sessions
    function updateSubclassDropdowns(excludeClassIndex) {
        $('.class-timetable-form').each(function() {
            const classIndex = $(this).data('class-index');
            const subclassID = $(this).find('.subclass-select').val();
            
            if (!subclassID) return;
            
            // Check if this subclass has any sessions
            const hasSessions = checkClassHasSessions(classIndex);
            
            // Update all subclass dropdowns
            $('.subclass-select').each(function() {
                const parentClassIndex = $(this).data('class-index');
                const option = $(this).find(`option[value="${subclassID}"]`);
                
                if (option.length > 0) {
                    if (hasSessions && parentClassIndex != classIndex) {
                        // Disable in other forms
                        option.prop('disabled', true);
                        let currentText = option.text();
                        if (!currentText.includes('(Has Sessions)')) {
                            option.text(currentText.replace(' (Has Timetable)', '') + ' (Has Sessions)');
                        }
                    } else if (parentClassIndex == classIndex) {
                        // Enable in current form
                        option.prop('disabled', false);
                    }
                }
            });
        });
    }

    // Check if a class has any sessions
    function checkClassHasSessions(classIndex) {
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        let hasSessions = false;
        
        days.forEach(function(day) {
            if ($(`#sessions-${classIndex}-${day} .session-form-row`).length > 0) {
                hasSessions = true;
            }
            if ($(`#prepo-${classIndex}-${day} .session-form-row`).length > 0) {
                hasSessions = true;
            }
        });
        
        return hasSessions;
    }

    // Check if subclass has timetable and disable if it does
    function checkSubclassTimetableStatus(subclassID, classIndex) {
        if (isEditingMode) return;
        $.ajax({
            url: '/admin/check-subclass-has-timetable',
            method: 'GET',
            data: { subclassID: subclassID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.hasTimetable) {
                    const select = $(`.subclass-select[data-class-index="${classIndex}"]`);
                    select.prop('disabled', true);
                    select.after('<small class="text-warning d-block mt-1">This class already has a timetable. Please edit existing timetable badala ya kuunda mpya.</small>');
                }
            },
            error: function(xhr) {
                console.error('Error checking timetable status:', xhr);
            }
        });
    }

    function checkMainClassStreamTimetables(classID, classIndex) {
        const form = $(`.class-timetable-form[data-class-index="${classIndex}"]`);
        const msg = form.find('.main-class-conflict-msg');
        const select = form.find('.main-class-select');
        $.ajax({
            url: '{{ route("check_main_class_stream_timetables") }}',
            method: 'GET',
            data: { classID: classID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.hasConflict) {
                    $(`#days-container-${classIndex}`).empty();
                    const names = (response.subclasses || []).map(function(s) { return s.name; }).join(', ');
                    const text = response.message || ('Cannot create. There is a subclass (stream) in this class that already has a timetable: ' + names + '. To resolve, delete those stream timetables first.');
                    msg.text(text).show();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Cannot create main class timetable',
                            html: text + '<br><br>Delete the existing stream timetable(s), then try again.'
                        });
                    }
                    return;
                }
                msg.hide().empty();
                initializeDaysForMainClass(classIndex, classID);
            },
            error: function(xhr) {
                msg.text((xhr.responseJSON && xhr.responseJSON.error) || 'Failed to validate this class').show();
            }
        });
    }

    function initializeDaysForMainClass(classIndex, classID) {
        $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('classID', classID);
        $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subclassID', 'main-' + classID);
        initializeDaysForClass(classIndex, 'main-' + classID);
    }

    function loadSubjectsForMainClass(classIndex, classID) {
        $.ajax({
            url: '{{ route("get_main_class_subjects_timetable") }}',
            method: 'GET',
            data: { classID: classID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.subjects) {
                    $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subjects', response.subjects);
                    updateAllSubjectDropdowns(classIndex);
                }
            },
            error: function(xhr) {
                console.error('Error loading main class subjects:', xhr);
            }
        });
    }

    // Remove class form
    $(document).on('click', '.remove-class-form', function() {
        $(this).closest('.class-timetable-form').remove();
        if ($('.class-timetable-form').length === 0) {
            $('#saveAllTimetablesBtn').hide();
        }
    });

    // Initialize days for a class
    function initializeDaysForClass(classIndex, subclassID) {
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        const container = $(`#days-container-${classIndex}`);
        container.empty();

        // Get break times from definition
        const breakTimes = timetableDefinition && timetableDefinition.break_times ? timetableDefinition.break_times : [];
        
        // Sort break times by start time
        const sortedBreakTimes = [...breakTimes].sort((a, b) => {
            return a.start_time.localeCompare(b.start_time);
        });

        days.forEach(function(day) {
            // Build break times display HTML
            let breakTimesHtml = '';
            if (sortedBreakTimes.length > 0) {
                breakTimesHtml = '<div class="break-times-section mb-3 p-2" style="background-color: #fff3cd; border-left: 4px solid #ffc107;">';
                breakTimesHtml += '<h6 class="small mb-2"><i class="bi bi-clock"></i> Break Times</h6>';
                sortedBreakTimes.forEach(function(breakTime, index) {
                    breakTimesHtml += `
                        <div class="d-flex justify-content-between align-items-center mb-2 break-time-item" 
                             style="background-color: #fff; padding: 8px; border-radius: 4px;">
                            <div>
                                <strong>Break ${index + 1}:</strong> ${breakTime.start_time} - ${breakTime.end_time}
                            </div>
                            <button type="button" class="btn btn-sm btn-warning add-session-after-break-btn" 
                                    data-class-index="${classIndex}" 
                                    data-day="${day}" 
                                    data-break-end="${breakTime.end_time}"
                                    data-is-prepo="0">
                                <i class="bi bi-plus-circle"></i> Add Session After Break
                            </button>
                        </div>
                    `;
                });
                breakTimesHtml += '</div>';
            }

            const dayHtml = `
                <div class="card mb-2 day-timetable" data-day="${day}" data-class-index="${classIndex}">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">${day}</h6>
                    </div>
                    <div class="card-body">
                        <!-- Prepo Session (if enabled) - BEFORE regular sessions -->
                        ${timetableDefinition && (timetableDefinition.has_prepo == 1 || timetableDefinition.has_prepo === true || timetableDefinition.has_prepo == '1') ? `
                        <div class="prepo-session mb-3" id="prepo-${classIndex}-${day}">
                            <h6 class="small mb-2"><i class="bi bi-clock-history"></i> Prepo Session</h6>
                            <!-- Prepo sessions will be added here -->
                        </div>
                        <!-- Add Prepo Session Button - Below prepo sessions -->
                        <div class="mb-3">
                            <button type="button" class="btn btn-sm btn-success add-prepo-btn" 
                                    data-class-index="${classIndex}" data-day="${day}" data-is-prepo="1">
                                <i class="bi bi-plus"></i> Add Prepo Session
                            </button>
                        </div>
                        ` : ''}
                        
                        <!-- Regular Sessions -->
                        <div class="regular-sessions mb-3" id="sessions-${classIndex}-${day}">
                            <h6 class="small mb-2"><i class="bi bi-calendar-check"></i> Regular Sessions</h6>
                            <!-- Sessions will be added here -->
                        </div>
                        <!-- Add Session Button - Below sessions -->
                        <div class="mb-3">
                            <button type="button" class="btn btn-sm btn-primary-custom add-session-btn" 
                                    data-class-index="${classIndex}" data-day="${day}" data-is-prepo="0">
                                <i class="bi bi-plus"></i> Add Session
                            </button>
                        </div>

                        <!-- Break Times Display with "After Break" buttons -->
                        ${breakTimesHtml}
                    </div>
                </div>
            `;
            container.append(dayHtml);
        });

        // Load subjects for this subclass / main class
        if (String(subclassID).indexOf('main-') === 0) {
            loadSubjectsForMainClass(classIndex, String(subclassID).replace('main-', ''));
        } else {
            loadSubjectsForSubclass(classIndex, subclassID);
        }
    }

    // Load subjects for subclass
    function loadSubjectsForSubclass(classIndex, subclassID) {
        $.ajax({
            url: '/get_subclass_subjects_timetable',
            method: 'GET',
            data: { subclassID: subclassID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.subjects) {
                    // Store subjects with teacher info for this class index
                    const subjectsData = response.subjects.map(subj => ({
                        class_subjectID: subj.class_subjectID,
                        subjectID: subj.subjectID,
                        name: subj.subject_name,
                        subject_name: subj.subject_name,
                        teacherID: subj.teacherID,
                        teacher_name: subj.teacher_name,
                        student_status: subj.student_status || null
                    }));
                    $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subjects', subjectsData);
                    $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subclassID', subclassID);
                    
                    // Load already selected subjects for this subclass to disable them
                    loadSelectedSubjectsForSubclass(classIndex, subclassID);
                    
                    // Update all existing session subject dropdowns for this class
                    updateAllSubjectDropdowns(classIndex);
                }
            },
            error: function(xhr) {
                console.error('Error loading subjects:', xhr);
            }
        });
    }

    // Build subject <option> list (supports Optional filter / exclude already-picked in period)
    function buildSubjectOptionsHtml(subjects, selectedId, excludeIds, onlyOptional) {
        excludeIds = (excludeIds || []).map(String);
        let options = '<option value="">Select Subject</option>';
        subjects.forEach(function(subj) {
            const subjectID = String(subj.class_subjectID || subj.subjectID);
            if (excludeIds.includes(subjectID) && subjectID !== String(selectedId || '')) {
                return;
            }
            if (onlyOptional && subj.student_status !== 'Optional') {
                return;
            }
            const selected = subjectID == String(selectedId || '') ? 'selected' : '';
            const status = subj.student_status || '';
            const statusLabel = status === 'Optional' ? ' [Optional]' : (status === 'Required' ? ' [Required]' : '');
            const name = subj.subject_name || subj.name || 'N/A';
            const assignments = Array.isArray(subj.stream_assignments) && subj.stream_assignments.length
                ? subj.stream_assignments
                : (subj.subclassID ? [{
                    class_subjectID: subj.class_subjectID,
                    subclassID: subj.subclassID,
                    teacherID: subj.teacherID || null
                }] : []);
            const subclassAttr = subj.subclassID ? ` data-subclass-id="${subj.subclassID}"` : '';
            const streamAttr = subj.stream_name ? ` data-stream-name="${subj.stream_name}"` : '';
            const assignsJson = JSON.stringify(assignments).replace(/'/g, '&#39;');
            options += `<option value="${subjectID}" ${selected} data-teacher-id="${subj.teacherID || ''}" data-teacher-name="${subj.teacher_name || 'Not Assigned'}" data-student-status="${status}" data-subject-id="${subj.subjectID || ''}" data-stream-assignments='${assignsJson}'${subclassAttr}${streamAttr}>${name}${statusLabel}</option>`;
        });
        return options;
    }

    function getSubjectStatusFromData(subjects, subjectID) {
        if (!subjectID) return null;
        const found = (subjects || []).find(s => String(s.class_subjectID || s.subjectID) === String(subjectID));
        return found ? (found.student_status || null) : null;
    }

    function buildSubjectPairHtml(subjects, selectedId, onlyOptional, excludeIds, showRemove) {
        const options = buildSubjectOptionsHtml(subjects, selectedId, excludeIds, onlyOptional);
        const selectedSubj = (subjects || []).find(s => String(s.class_subjectID || s.subjectID) === String(selectedId || ''));
        const teacherID = selectedSubj ? (selectedSubj.teacherID || '') : '';
        const teacherName = selectedSubj ? (selectedSubj.teacher_name || '') : '';
        return `
            <div class="session-subject-pair mb-2 pb-2" style="border-bottom: 1px dashed #dee2e6;">
                <select class="form-control session-subject" required>
                    ${options}
                </select>
                <input type="hidden" class="session-teacher-id" value="${teacherID}">
                <input type="text" class="form-control form-control-sm mt-1 session-teacher-display" readonly
                       placeholder="Select subject first" value="${teacherName}">
                <small class="text-muted session-teacher-info">${teacherName ? 'Assigned to this subject' : ''}</small>
                <button type="button" class="btn btn-sm btn-outline-danger remove-optional-subject mt-1" ${showRemove ? '' : 'style="display:none;"'}>
                    <i class="bi bi-x-circle"></i> Remove
                </button>
            </div>
        `;
    }

    function refreshOptionalPeriodControls(sessionRow) {
        const classIndex = sessionRow.closest('.day-timetable').data('class-index');
        const subjects = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subjects') || [];
        const pairs = sessionRow.find('.session-subject-pair');
        const firstSelect = pairs.first().find('.session-subject');
        const firstStatus = firstSelect.find('option:selected').data('student-status')
            || getSubjectStatusFromData(subjects, firstSelect.val());
        const addBtn = sessionRow.find('.add-optional-to-period');
        const hint = sessionRow.find('.optional-period-hint');
        const mainClassMode = isMainClassCreateScope()
            || sessionRow.closest('.class-timetable-form').data('create-scope') === 'main_class';

        if (mainClassMode && firstSelect.val()) {
            addBtn.show();
            addBtn.html('<i class="bi bi-plus-circle"></i> Add another subject to this period');
            hint.removeClass('d-none').show()
                .text('Main class: add another stream subject in this same period (e.g. PCM Physics, PCB Biology).');
        } else if (firstStatus === 'Optional' && firstSelect.val()) {
            addBtn.show();
            addBtn.html('<i class="bi bi-plus-circle"></i> Add optional subject to this period');
            hint.removeClass('d-none').show();
        } else {
            addBtn.hide();
            hint.addClass('d-none').hide();
            if (firstStatus !== 'Optional') {
                pairs.slice(1).remove();
            }
        }

        sessionRow.find('.session-subject-pair').each(function(idx) {
            $(this).find('.remove-optional-subject').toggle(idx > 0);
        });
    }

    function bindSubjectPairEvents(sessionRow, classIndex, day) {
        sessionRow.find('.session-subject').off('change.optionalPair').on('change.optionalPair', function() {
            const selectedOption = $(this).find('option:selected');
            const teacherID = selectedOption.data('teacher-id');
            const teacherName = selectedOption.data('teacher-name');
            const pair = $(this).closest('.session-subject-pair');
            const currentSessionRow = $(this).closest('.session-form-row');
            const status = selectedOption.data('student-status');

            if (teacherID && teacherName) {
                pair.find('.session-teacher-id').val(teacherID);
                pair.find('.session-teacher-display').val(teacherName);
                pair.find('.session-teacher-info').text('Assigned to this subject');
            } else {
                pair.find('.session-teacher-id').val('');
                pair.find('.session-teacher-display').val('');
                pair.find('.session-teacher-info').text('');
            }

            // If first subject changed away from Optional, drop extra pairs (subclass mode only)
            const mainClassMode = isMainClassCreateScope()
                || currentSessionRow.closest('.class-timetable-form').data('create-scope') === 'main_class';
            if (!mainClassMode && pair.is(currentSessionRow.find('.session-subject-pair').first()) && status !== 'Optional') {
                currentSessionRow.find('.session-subject-pair').slice(1).remove();
            }

            refreshOptionalPeriodControls(currentSessionRow);
            validateTeacherConflict(currentSessionRow, classIndex, day);
            updateAllSubjectDropdowns(classIndex);
        });
    }

    // Get live selected subjects (from current form, not DB)
    function getLiveSelectedSubjects(classIndex, day, isPrepo, excludeSessionID) {
        const selectedSubjects = [];
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        
        days.forEach(function(checkDay) {
            // Check regular sessions
            $(`#sessions-${classIndex}-${checkDay} .session-form-row`).each(function() {
                const sessionID = $(this).data('session-id');
                if (sessionID && sessionID != excludeSessionID) {
                    const subjectID = $(this).find('.session-subject').val();
                    if (subjectID) {
                        selectedSubjects.push(subjectID);
                    }
                }
            });

            // Check prepo sessions
            $(`#prepo-${classIndex}-${checkDay} .session-form-row`).each(function() {
                const sessionID = $(this).data('session-id');
                if (sessionID && sessionID != excludeSessionID) {
                    const subjectID = $(this).find('.session-subject').val();
                    if (subjectID) {
                        selectedSubjects.push(subjectID);
                    }
                }
            });
        });
        
        return selectedSubjects;
    }

    // Update all subject dropdowns for a class (when new session is added or subject is changed)
    // Note: Subjects can now be selected multiple times (even on same day) - no restrictions
    // Extra picks inside one period must be Optional only
    function updateAllSubjectDropdowns(classIndex) {
        const subjects = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subjects') || [];
        
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        
        days.forEach(function(day) {
            [`#sessions-${classIndex}-${day}`, `#prepo-${classIndex}-${day}`].forEach(function(selector) {
                $(`${selector} .session-form-row`).each(function() {
                    const sessionRow = $(this);
                    const selectedInPeriod = [];
                    sessionRow.find('.session-subject').each(function() {
                        if ($(this).val()) selectedInPeriod.push(String($(this).val()));
                    });

                    sessionRow.find('.session-subject-pair').each(function(pairIdx) {
                        const select = $(this).find('.session-subject');
                        const currentValue = select.val();
                        const onlyOptional = pairIdx > 0 && !(isMainClassCreateScope()
                            || sessionRow.closest('.class-timetable-form').data('create-scope') === 'main_class');
                        const excludeIds = selectedInPeriod.filter(id => id !== String(currentValue || ''));
                        select.html(buildSubjectOptionsHtml(subjects, currentValue, excludeIds, onlyOptional));
                        if (currentValue) {
                            select.val(currentValue);
                        }
                    });
                });
            });
        });
    }

    // Load already selected subjects for subclass to disable them
    function loadSelectedSubjectsForSubclass(classIndex, subclassID) {
        $.ajax({
            url: '/admin/get-selected-subjects-for-subclass',
            method: 'GET',
            data: { subclassID: subclassID },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.selectedSubjects) {
                    $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('selectedSubjects', response.selectedSubjects);
                }
            },
            error: function(xhr) {
                console.error('Error loading selected subjects:', xhr);
            }
        });
    }

    // Handle Add Session button
    $(document).on('click', '.add-session-btn, .add-prepo-btn, .add-session-after-break-btn', function() {
        const classIndex = $(this).data('class-index');
        const day = $(this).data('day');
        const isPrepo = $(this).data('is-prepo') == 1;
        const breakEndTime = $(this).data('break-end'); // For "After Break" button
        
        const subclassSelect = $(`.subclass-select[data-class-index="${classIndex}"]`);
        const mainClassSelect = $(`.main-class-select[data-class-index="${classIndex}"]`);
        let subclassID = subclassSelect.val();
        const formScope = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('create-scope');
        
        if (formScope === 'main_class' || isMainClassCreateScope()) {
            subclassID = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subclassID')
                || (mainClassSelect.val() ? ('main-' + mainClassSelect.val()) : '');
        }
        
        // If val() is empty but we are in edit mode, use the editingSubclassID
        if (!subclassID && isEditingMode && editingSubclassID) {
            subclassID = editingSubclassID;
        }
        
        if (!subclassID) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Select Class First',
                    text: formScope === 'main_class'
                        ? 'Please select a main class first before adding sessions'
                        : 'Please select a class/subclass first before adding sessions'
                });
            } else {
                alert('Please select a class first');
            }
            return;
        }

        // Get subjects for this subclass
        const subjects = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subjects') || [];
        
        // Get session types from definition
        const sessionTypes = timetableDefinition ? timetableDefinition.session_types : [];
        
        // Create session form with optional break end time
        addSessionForm(classIndex, day, isPrepo, subjects, sessionTypes, timetableDefinition, breakEndTime);
    });

    // Add another Optional subject into the same period card
    $(document).on('click', '.add-optional-to-period', function() {
        const sessionRow = $(this).closest('.session-form-row');
        const classIndex = sessionRow.closest('.day-timetable').data('class-index');
        const day = sessionRow.closest('.day-timetable').data('day');
        const subjects = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('subjects') || [];
        const selectedInPeriod = [];
        sessionRow.find('.session-subject').each(function() {
            if ($(this).val()) selectedInPeriod.push(String($(this).val()));
        });

        const firstStatus = sessionRow.find('.session-subject-pair').first()
            .find('.session-subject option:selected').data('student-status');
        const mainClassMode = isMainClassCreateScope()
            || sessionRow.closest('.class-timetable-form').data('create-scope') === 'main_class';
        if (!mainClassMode && firstStatus !== 'Optional') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'Optional subjects only',
                    text: 'You can only add more subjects to this period when the first subject is Optional.'
                });
            }
            return;
        }

        const availableExtra = subjects.filter(s => {
            const id = String(s.class_subjectID || s.subjectID);
            if (selectedInPeriod.includes(id)) return false;
            if (mainClassMode) return true;
            return s.student_status === 'Optional';
        });
        if (availableExtra.length === 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: mainClassMode ? 'No more subjects' : 'No more optional subjects',
                    text: mainClassMode
                        ? 'All subjects for this class are already in this period.'
                        : 'All optional subjects for this class are already in this period.'
                });
            }
            return;
        }

        sessionRow.find('.session-subject-pairs').append(
            buildSubjectPairHtml(subjects, null, !mainClassMode, selectedInPeriod, true)
        );
        bindSubjectPairEvents(sessionRow, classIndex, day);
        refreshOptionalPeriodControls(sessionRow);
        updateAllSubjectDropdowns(classIndex);
    });

    $(document).on('click', '.remove-optional-subject', function() {
        const pair = $(this).closest('.session-subject-pair');
        const sessionRow = pair.closest('.session-form-row');
        const classIndex = sessionRow.closest('.day-timetable').data('class-index');
        if (sessionRow.find('.session-subject-pair').length <= 1) {
            return;
        }
        pair.remove();
        refreshOptionalPeriodControls(sessionRow);
        updateAllSubjectDropdowns(classIndex);
    });

    // Add session form
    function addSessionForm(classIndex, day, isPrepo, subjects, sessionTypes, definition, breakEndTime) {
        const sessionCounter = Date.now();
        
        // Load session types from database if not already loaded
        if (!sessionTypes || sessionTypes.length === 0) {
            loadSessionTypes(function(types) {
                renderSessionForm(classIndex, day, isPrepo, subjects, types, definition, sessionCounter, breakEndTime);
            });
            return;
        }
        
        renderSessionForm(classIndex, day, isPrepo, subjects, sessionTypes, definition, sessionCounter, breakEndTime);
    }

    // Render session form
    function renderSessionForm(classIndex, day, isPrepo, subjects, sessionTypes, definition, sessionCounter, breakEndTime) {
        const sessionTypeOptions = (Array.isArray(sessionTypes) ? sessionTypes : Object.values(sessionTypes || {})).map(st => 
            `<option value="${st.session_typeID || st.id}" data-minutes="${st.minutes}">${st.name || st.type} (${st.minutes} min)</option>`
        ).join('');

        // Get selected subjects for this subclass from DB
        const selectedSubjects = $(`.class-timetable-form[data-class-index="${classIndex}"]`).data('selectedSubjects') || [];
        const selectedSubjectIDs = selectedSubjects.map(s => s.class_subjectID || s.subjectID);

        const subjectPairHtml = subjects.length > 0
            ? buildSubjectPairHtml(subjects, null, false, [], false)
            : `<div class="session-subject-pair mb-2"><select class="form-control session-subject" required><option value="">No subjects available</option></select></div>`;

        // Get session start/end times from definition
        const sessionStart = definition ? definition.session_start_time : '08:00';
        const sessionEnd = definition ? definition.session_end_time : '15:00';
        const prepoStart = definition && definition.has_prepo ? definition.prepo_start_time : '';
        const prepoEnd = definition && definition.has_prepo ? definition.prepo_end_time : '';

        // Determine initial start time - if breakEndTime is provided, use it
        const initialStartTime = breakEndTime ? breakEndTime : (isPrepo ? prepoStart : sessionStart);
        
        const sessionHtml = `
            <div class="card mb-2 session-form-row" data-session-id="${sessionCounter}" data-is-prepo="${isPrepo}" data-break-end-time="${breakEndTime || ''}">
                <div class="card-body">
                    <div class="row align-items-start">
                        <div class="col-md-4 session-subjects-col">
                            <label>Subject <span class="text-danger">*</span></label>
                            <div class="session-subject-pairs">
                                ${subjectPairHtml}
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary add-optional-to-period mt-1" style="display:none;">
                                <i class="bi bi-plus-circle"></i> Add optional subject to this period
                            </button>
                            <small class="text-info optional-period-hint d-none d-block mt-1">
                                <i class="bi bi-info-circle"></i> Optional subjects can share one period (e.g. Physics &amp; History).
                            </small>
                        </div>
                        <div class="col-md-2">
                            <label>Session Type <span class="text-danger">*</span></label>
                            <select class="form-control session-type-select" required>
                                <option value="">Select Type</option>
                                ${sessionTypeOptions}
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Start Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control session-start-time" 
                                   value="${initialStartTime}" required>
                        </div>
                        <div class="col-md-2">
                            <label>End Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control session-end-time" 
                                   value="${isPrepo ? prepoEnd : sessionEnd}" required>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-sm btn-danger remove-session d-block" data-class-index="${classIndex}" data-day="${day}">
                                <i class="bi bi-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                    ${breakEndTime ? '<small class="text-info"><i class="bi bi-info-circle"></i> Session after break</small>' : ''}
                    <div class="alert alert-danger mt-2 session-validation-error" style="display: none;"></div>
                </div>
            </div>
        `;

        const container = isPrepo ? 
            $(`#prepo-${classIndex}-${day}`) : 
            $(`#sessions-${classIndex}-${day}`);
        
        container.append(sessionHtml);

        const sessionRow = container.find(`.session-form-row[data-session-id="${sessionCounter}"]`);

        // Auto-display teacher when subject is selected - use event delegation to ensure it works for all sessions
        bindSubjectPairEvents(sessionRow, classIndex, day);

        // Auto-calculate start time based on previous sessions or break end time
        if (breakEndTime && !isPrepo) {
            // If adding after break, start from break end time
            sessionRow.find('.session-start-time').val(breakEndTime);
        } else {
            calculateSessionStartTime(sessionRow, classIndex, day, isPrepo, definition);
        }

        // Auto-calculate end time when session type changes
        sessionRow.find('.session-type-select').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const sessionTypeName = selectedOption.text().toLowerCase();
            const isFreeSession = sessionTypeName.includes('free');
            
            const subjectsCol = sessionRow.find('.session-subjects-col');
            
            if (isFreeSession) {
                subjectsCol.hide();
                sessionRow.find('.session-subject').removeAttr('required');
                sessionRow.find('.session-teacher-id').removeAttr('required');
                sessionRow.find('.session-subject').val('');
                sessionRow.find('.session-teacher-id').val('');
                sessionRow.find('.session-teacher-display').val('');
                sessionRow.find('.add-optional-to-period').hide();
                sessionRow.find('.optional-period-hint').addClass('d-none').hide();
            } else {
                subjectsCol.show();
                sessionRow.find('.session-subject').attr('required', 'required');
                refreshOptionalPeriodControls(sessionRow);
            }
            
            // Check if this is an "after break" session
            const breakEndTime = sessionRow.data('break-end-time');
            
            // Get the correct start time - use break end time if available, otherwise use current start time
            let startTime;
            if (breakEndTime) {
                // Force use break end time for "after break" sessions - NEVER use previous session end time
                startTime = breakEndTime;
                // Always set start time to break end time for "after break" sessions
                sessionRow.find('.session-start-time').val(breakEndTime);
            } else {
                // Normal session - use calculated start time from previous sessions
                startTime = sessionRow.find('.session-start-time').val();
            }
            
            const minutes = selectedOption.data('minutes');
            if (startTime && minutes) {
                const endTime = calculateEndTime(startTime, minutes);
                sessionRow.find('.session-end-time').val(endTime);
                // Validate after calculating
                validateSession(sessionRow, classIndex, day);
            }
        });
        
        // Also handle when start time is manually changed - but preserve break end time for "after break" sessions
        sessionRow.find('.session-start-time').on('change', function() {
            const breakEndTime = sessionRow.data('break-end-time');
            if (breakEndTime) {
                // Always force break end time for "after break" sessions
                const newValue = $(this).val();
                if (newValue !== breakEndTime) {
                    // User tried to change it, force it back to break end time
                    $(this).val(breakEndTime);
                }
                
                // If session type is selected, recalculate end time using break end time
                const sessionTypeSelect = sessionRow.find('.session-type-select');
                const selectedOption = sessionTypeSelect.find('option:selected');
                if (selectedOption.length > 0 && selectedOption.val()) {
                    const minutes = selectedOption.data('minutes');
                    if (minutes) {
                        const endTime = calculateEndTime(breakEndTime, minutes);
                        sessionRow.find('.session-end-time').val(endTime);
                    }
                }
            } else {
                // Normal session - calculate based on current start time
                const sessionTypeSelect = sessionRow.find('.session-type-select');
                const selectedOption = sessionTypeSelect.find('option:selected');
                if (selectedOption.length > 0 && selectedOption.val()) {
                    const minutes = selectedOption.data('minutes');
                    const currentStartTime = $(this).val();
                    if (minutes && currentStartTime) {
                        const endTime = calculateEndTime(currentStartTime, minutes);
                        sessionRow.find('.session-end-time').val(endTime);
                    }
                }
            }
            validateSession(sessionRow, classIndex, day);
        });
        
        // Recalculate next sessions when this session changes - BUT skip for "after break" sessions
        sessionRow.find('.session-start-time, .session-end-time, .session-type-select').on('change', function() {
            validateSession(sessionRow, classIndex, day);
            
            // Don't recalculate subsequent sessions for "after break" sessions
            // They should remain independent
            const breakEndTime = sessionRow.data('break-end-time');
            if (!breakEndTime) {
                // Only recalculate for normal sessions
                recalculateSubsequentSessions(classIndex, day, isPrepo);
            }
        });
        
        // Update all dropdowns when session is added
        updateAllSubjectDropdowns(classIndex);
        refreshOptionalPeriodControls(sessionRow);
    }

    // Calculate session start time based on previous sessions
    function calculateSessionStartTime(sessionRow, classIndex, day, isPrepo, definition) {
        const container = isPrepo ? 
            $(`#prepo-${classIndex}-${day}`) : 
            $(`#sessions-${classIndex}-${day}`);
        
        const allSessions = container.find('.session-form-row').toArray();
        const currentIndex = allSessions.indexOf(sessionRow[0]);
        
        if (currentIndex === 0) {
            // First session - use definition start time or prepo start time
            const startTime = isPrepo ? 
                (definition && definition.has_prepo ? definition.prepo_start_time : '') :
                (definition ? definition.session_start_time : '08:00');
            sessionRow.find('.session-start-time').val(startTime);
        } else {
            // Get end time of previous session
            const previousSession = $(allSessions[currentIndex - 1]);
            const previousEndTime = previousSession.find('.session-end-time').val();
            if (previousEndTime) {
                sessionRow.find('.session-start-time').val(previousEndTime);
            }
        }
    }

    // Recalculate subsequent sessions - but skip "after break" sessions
    function recalculateSubsequentSessions(classIndex, day, isPrepo) {
        const container = isPrepo ? 
            $(`#prepo-${classIndex}-${day}`) : 
            $(`#sessions-${classIndex}-${day}`);
        
        const allSessions = container.find('.session-form-row').toArray();
        
        for (let i = 1; i < allSessions.length; i++) {
            const currentSession = $(allSessions[i]);
            
            // Skip "after break" sessions - they should remain independent
            const breakEndTime = currentSession.data('break-end-time');
            if (breakEndTime) {
                continue; // Skip this session, it's an "after break" session
            }
            
            const previousSession = $(allSessions[i - 1]);
            
            // Also skip if previous session is "after break" - don't chain from it
            const prevBreakEndTime = previousSession.data('break-end-time');
            if (prevBreakEndTime) {
                continue; // Skip this session, previous one is "after break"
            }
            
            const previousEndTime = previousSession.find('.session-end-time').val();
            
            if (previousEndTime) {
                currentSession.find('.session-start-time').val(previousEndTime);
                
                // Recalculate end time if session type is selected
                const sessionTypeSelect = currentSession.find('.session-type-select');
                const minutes = sessionTypeSelect.find('option:selected').data('minutes');
                if (minutes) {
                    const newEndTime = calculateEndTime(previousEndTime, minutes);
                    currentSession.find('.session-end-time').val(newEndTime);
                    validateSession(currentSession, classIndex, day);
                }
            }
        }
    }

    // Validate teacher conflict - DOM (open forms) + debounced DB (already-saved sessions)
    var teacherConflictDbTimers = {};

    function isTeacherConflictMessage(line) {
        const t = (line || '').trim();
        return t.includes('Teacher has a session')
            || t.includes('Teacher has a prepo session')
            || t.includes('Same teacher cannot teach two subjects')
            || t.includes('already has a session at this time');
    }

    function applyTeacherConflictMessages(errorDiv, conflictMessages) {
        const uniqueConflictMessages = [...new Set(conflictMessages)];
        let currentHtml = errorDiv.html() || '';
        const lines = currentHtml.split('<br>').filter(function(line) {
            const trimmed = line.trim();
            return trimmed && !isTeacherConflictMessage(trimmed);
        });

        if (uniqueConflictMessages.length > 0) {
            const allMessages = [...lines, ...uniqueConflictMessages];
            const finalHtml = allMessages.join('<br>');
            if (errorDiv.html() !== finalHtml) {
                errorDiv.html(finalHtml).show();
            }
            errorDiv.data('teacher-conflict', true);
        } else {
            const filtered = lines.join('<br>');
            if (errorDiv.html() !== filtered) {
                if (filtered.trim()) {
                    errorDiv.html(filtered).show();
                } else {
                    errorDiv.hide().html('');
                }
            }
            errorDiv.data('teacher-conflict', false);
        }
    }

    function checkTeacherConflictAgainstDb(sessionRow, classIndex, day) {
        const startTime = sessionRow.find('.session-start-time').val();
        const endTime = sessionRow.find('.session-end-time').val();
        const errorDiv = sessionRow.find('.session-validation-error');
        const subclassID = $(`.subclass-select[data-class-index="${classIndex}"]`).val()
            || (typeof editingSubclassID !== 'undefined' ? editingSubclassID : null);

        const teacherIDs = [];
        sessionRow.find('.session-teacher-id').each(function() {
            if ($(this).val()) teacherIDs.push(String($(this).val()));
        });

        if (!startTime || !endTime || teacherIDs.length === 0) {
            return Promise.resolve(false);
        }

        const checks = teacherIDs.map(function(tid) {
            return $.ajax({
                url: '{{ route("admin.class_session_teacher_conflicts") }}',
                method: 'GET',
                data: {
                    teacherID: tid,
                    day: day,
                    start_time: startTime,
                    end_time: endTime,
                    excludeSubclassID: subclassID || ''
                }
            }).then(function(res) {
                if (res && res.success && res.has_conflict) {
                    const first = (res.conflicts && res.conflicts[0]) ? res.conflicts[0] : null;
                    let detail = '';
                    if (first && first.sessions && first.sessions[0]) {
                        const s = first.sessions[0];
                        const cls = [s.class_name, s.subclass_name].filter(Boolean).join(' / ');
                        detail = ' (' + (cls || 'another class') + ', '
                            + String(s.start_time || '').substring(0, 5) + '-'
                            + String(s.end_time || '').substring(0, 5) + ')';
                    }
                    return 'This teacher already has a session at this time' + detail;
                }
                return null;
            }).catch(function() { return null; });
        });

        return Promise.all(checks).then(function(msgs) {
            const dbMsgs = msgs.filter(Boolean);
            // Merge with existing DOM conflict lines
            let currentHtml = errorDiv.html() || '';
            const keep = currentHtml.split('<br>').filter(function(line) {
                const trimmed = line.trim();
                return trimmed && !trimmed.includes('already has a session at this time');
            });
            const domConflicts = keep.filter(isTeacherConflictMessage);
            const nonConflict = keep.filter(function(l) { return !isTeacherConflictMessage(l); });
            const allConflict = [...domConflicts, ...dbMsgs];
            applyTeacherConflictMessages(errorDiv, allConflict.length ? allConflict : []);
            // restore non-conflict messages
            if (nonConflict.length) {
                const merged = [...nonConflict, ...(allConflict.length ? allConflict : [])].join('<br>');
                errorDiv.html(merged).show();
            }
            return dbMsgs.length > 0 || domConflicts.length > 0;
        });
    }

    function validateTeacherConflict(sessionRow, classIndex, day) {
        const startTime = sessionRow.find('.session-start-time').val();
        const endTime = sessionRow.find('.session-end-time').val();
        const errorDiv = sessionRow.find('.session-validation-error');
        
        if (!startTime || !endTime) {
            return;
        }

        const teacherIDs = [];
        sessionRow.find('.session-teacher-id').each(function() {
            const tid = $(this).val();
            if (tid) teacherIDs.push(String(tid));
        });

        if (teacherIDs.length === 0) {
            // Clear teacher conflict messages if teacher cleared
            applyTeacherConflictMessages(errorDiv, []);
            return;
        }

        let hasConflict = false;
        let conflictMessages = [];

        // Same teacher twice in one optional period
        const seenTeachers = new Set();
        teacherIDs.forEach(function(tid) {
            if (seenTeachers.has(tid)) {
                hasConflict = true;
                conflictMessages.push('Same teacher cannot teach two subjects in the same period');
            }
            seenTeachers.add(tid);
        });

        function collectTeachers($row) {
            const ids = [];
            $row.find('.session-teacher-id').each(function() {
                if ($(this).val()) ids.push(String($(this).val()));
            });
            return ids;
        }

        function timesOverlap(aStart, aEnd, bStart, bEnd) {
            return (aStart >= bStart && aStart < bEnd) ||
                (aEnd > bStart && aEnd <= bEnd) ||
                (aStart <= bStart && aEnd >= bEnd);
        }

        function teachersOverlap(listA, listB) {
            return listA.some(function(tid) { return listB.includes(tid); });
        }

        // Check regular sessions on the same day
        $(`#sessions-${classIndex}-${day} .session-form-row`).each(function() {
            if ($(this)[0] === sessionRow[0]) return;
            const otherTeachers = collectTeachers($(this));
            const otherStart = $(this).find('.session-start-time').val();
            const otherEnd = $(this).find('.session-end-time').val();
            if (otherTeachers.length && otherStart && otherEnd &&
                teachersOverlap(teacherIDs, otherTeachers) &&
                timesOverlap(startTime, endTime, otherStart, otherEnd)) {
                hasConflict = true;
                const conflictMsg = `Teacher has a session on ${day} from ${otherStart} to ${otherEnd}`;
                if (!conflictMessages.includes(conflictMsg)) conflictMessages.push(conflictMsg);
            }
        });

        // Check prepo sessions on the same day
        $(`#prepo-${classIndex}-${day} .session-form-row`).each(function() {
            if ($(this)[0] === sessionRow[0]) return;
            const otherTeachers = collectTeachers($(this));
            const otherStart = $(this).find('.session-start-time').val();
            const otherEnd = $(this).find('.session-end-time').val();
            if (otherTeachers.length && otherStart && otherEnd &&
                teachersOverlap(teacherIDs, otherTeachers) &&
                timesOverlap(startTime, endTime, otherStart, otherEnd)) {
                hasConflict = true;
                const conflictMsg = `Teacher has a prepo session on ${day} from ${otherStart} to ${otherEnd}`;
                if (!conflictMessages.includes(conflictMsg)) conflictMessages.push(conflictMsg);
            }
        });

        // Also check other classes on the same day (open forms)
        $('.class-timetable-form').each(function() {
            const otherClassIndex = $(this).data('class-index');
            if (otherClassIndex == classIndex) return;
            
            $(`#sessions-${otherClassIndex}-${day} .session-form-row`).each(function() {
                const otherTeachers = collectTeachers($(this));
                const otherStart = $(this).find('.session-start-time').val();
                const otherEnd = $(this).find('.session-end-time').val();
                if (otherTeachers.length && otherStart && otherEnd &&
                    teachersOverlap(teacherIDs, otherTeachers) &&
                    timesOverlap(startTime, endTime, otherStart, otherEnd)) {
                    hasConflict = true;
                    const otherSubclass = $(`.subclass-select[data-class-index="${otherClassIndex}"] option:selected`).text();
                    const conflictMsg = `Teacher has a session in ${otherSubclass} on ${day} from ${otherStart} to ${otherEnd}`;
                    if (!conflictMessages.includes(conflictMsg)) conflictMessages.push(conflictMsg);
                }
            });

            $(`#prepo-${otherClassIndex}-${day} .session-form-row`).each(function() {
                const otherTeachers = collectTeachers($(this));
                const otherStart = $(this).find('.session-start-time').val();
                const otherEnd = $(this).find('.session-end-time').val();
                if (otherTeachers.length && otherStart && otherEnd &&
                    teachersOverlap(teacherIDs, otherTeachers) &&
                    timesOverlap(startTime, endTime, otherStart, otherEnd)) {
                    hasConflict = true;
                    const otherSubclass = $(`.subclass-select[data-class-index="${otherClassIndex}"] option:selected`).text();
                    const conflictMsg = `Teacher has a prepo session in ${otherSubclass} on ${day} from ${otherStart} to ${otherEnd}`;
                    if (!conflictMessages.includes(conflictMsg)) conflictMessages.push(conflictMsg);
                }
            });
        });

        applyTeacherConflictMessages(errorDiv, hasConflict ? conflictMessages : []);

        // Debounced DB check against already-saved sessions in other classes
        const rowKey = classIndex + '-' + day + '-' + (sessionRow.data('row-index') || sessionRow.index());
        if (teacherConflictDbTimers[rowKey]) {
            clearTimeout(teacherConflictDbTimers[rowKey]);
        }
        teacherConflictDbTimers[rowKey] = setTimeout(function() {
            checkTeacherConflictAgainstDb(sessionRow, classIndex, day);
        }, 300);
    }

    function revalidateAllTeacherConflicts() {
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        const promises = [];
        $('.class-timetable-form').each(function() {
            const classIndex = $(this).data('class-index');
            days.forEach(function(day) {
                $(`#sessions-${classIndex}-${day} .session-form-row, #prepo-${classIndex}-${day} .session-form-row`).each(function() {
                    const $row = $(this);
                    validateTeacherConflict($row, classIndex, day);
                    promises.push(checkTeacherConflictAgainstDb($row, classIndex, day));
                });
            });
        });
        return Promise.all(promises);
    }

    function hasVisibleTeacherConflictErrors() {
        let found = false;
        $('.session-validation-error:visible').each(function() {
            if (isTeacherConflictMessage($(this).html() || '') || $(this).data('teacher-conflict')) {
                found = true;
                return false;
            }
        });
        return found;
    }

    // Calculate end time from start time and minutes
    function calculateEndTime(startTime, minutes) {
        const [hours, mins] = startTime.split(':').map(Number);
        const totalMinutes = hours * 60 + mins + minutes;
        const endHours = Math.floor(totalMinutes / 60);
        const endMins = totalMinutes % 60;
        return `${String(endHours).padStart(2, '0')}:${String(endMins).padStart(2, '0')}`;
    }

    // Remove session
    $(document).on('click', '.remove-session', function() {
        const sessionRow = $(this).closest('.session-form-row');
        const classIndex = $(this).data('class-index') || $(this).closest('.class-timetable-form').data('class-index');
        const day = $(this).data('day') || $(this).closest('.card').data('day') || $(this).closest('[data-day]').data('day');
        const isPrepo = sessionRow.data('is-prepo') == 1;
        
        sessionRow.remove();
        
        // Update all subject dropdowns after removal
        if (classIndex) {
            updateAllSubjectDropdowns(classIndex);
            // Recalculate subsequent sessions
            if (day) {
                recalculateSubsequentSessions(classIndex, day, isPrepo);
            }
            // Update subclass dropdowns
            updateSubclassDropdowns(classIndex);
        }
    });

    // Validate session (check break times, conflicts, etc.)
    function validateSession(sessionRow, classIndex, day) {
        const startTime = sessionRow.find('.session-start-time').val();
        const endTime = sessionRow.find('.session-end-time').val();
        const errorDiv = sessionRow.find('.session-validation-error');
        
        if (!startTime || !endTime) {
            return;
        }

        let errors = [];

        // Check if end time is after start time
        if (startTime >= endTime) {
            errors.push('End time must be after start time');
        }

        // Check break times conflict
        if (timetableDefinition && timetableDefinition.break_times) {
            timetableDefinition.break_times.forEach(function(bt) {
                if ((startTime >= bt.start_time && startTime < bt.end_time) ||
                    (endTime > bt.start_time && endTime <= bt.end_time) ||
                    (startTime <= bt.start_time && endTime >= bt.end_time)) {
                    errors.push(`Time for this session meets with break time (${bt.start_time} - ${bt.end_time}). Please select another session type or update session type time.`);
                }
            });
        }

        // Check session times within definition bounds
        if (timetableDefinition) {
            const isPrepo = sessionRow.data('is-prepo') == 1;
            if (!isPrepo) {
                if (startTime < timetableDefinition.session_start_time) {
                    errors.push(`Start time must be after ${timetableDefinition.session_start_time}`);
                }
                if (endTime > timetableDefinition.session_end_time) {
                    errors.push(`End time must be before ${timetableDefinition.session_end_time}`);
                }
            }
        }

        // Validate teacher conflict
        validateTeacherConflict(sessionRow, classIndex, day);

        // Display errors
        if (errors.length > 0) {
            const currentHtml = errorDiv.html();
            errorDiv.html((currentHtml ? currentHtml + '<br>' : '') + errors.join('<br>')).show();
        } else {
            // Only hide if no teacher conflict errors
            const teacherConflict = isTeacherConflictMessage(errorDiv.html() || '');
            if (!teacherConflict) {
                errorDiv.hide();
            }
        }
    }

    // Handle Save All Timetables button
    $('#saveAllTimetablesBtn').on('click', function() {
        saveAllClassTimetables();
    });

    // Save all class timetables
    function saveAllClassTimetables() {
        const timetables = [];
        let hasErrors = false;
        
        // Clear field/day errors (keep teacher conflict lines until revalidation)
        $('.form-control').removeClass('is-invalid');
        $('.form-select').removeClass('is-invalid');
        $('.subclass-select').removeClass('is-invalid');
        $('.day-timetable').removeClass('border-danger');
        $('.day-timetable .card-header .text-danger').remove();

        $('.class-timetable-form').each(function() {
            const classIndex = $(this).data('class-index');
            const form = $(this);
            const mainClassMode = form.data('create-scope') === 'main_class' || isMainClassCreateScope();
            const subclassSelect = $(this).find('.subclass-select');
            const mainClassSelect = $(this).find('.main-class-select');
            const subclassID = mainClassMode
                ? (form.data('subclassID') || (mainClassSelect.val() ? ('main-' + mainClassSelect.val()) : ''))
                : subclassSelect.val();
            
            // Validate subclass selection
            if (!subclassID || (mainClassMode && !mainClassSelect.val())) {
                hasErrors = true;
                const target = mainClassMode ? mainClassSelect : subclassSelect;
                target.addClass('is-invalid');
                target.closest('.form-group').find('.invalid-feedback').remove();
                target.after('<div class="invalid-feedback d-block">Please select a class</div>');
                
                // Scroll to first error
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
                return;
            }

            const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            let sessionsByDay = {};
            
            days.forEach(function(day) {
                sessionsByDay[day] = [];
                
                // Collect regular sessions
                $(`#sessions-${classIndex}-${day} .session-form-row`).each(function() {
                    const collected = collectSessionData($(this), subclassID, day, false);
                    if (!pushCollectedSessions(timetables, sessionsByDay, day, collected)) {
                        hasErrors = true;
                        validateSessionInputs($(this), classIndex, day);
                    }
                });
                
                // Collect prepo sessions
                $(`#prepo-${classIndex}-${day} .session-form-row`).each(function() {
                    const collected = collectSessionData($(this), subclassID, day, true);
                    if (!pushCollectedSessions(timetables, sessionsByDay, day, collected)) {
                        hasErrors = true;
                        validateSessionInputs($(this), classIndex, day);
                    }
                });
                
                // Validate: Each day must have at least one session
                if (sessionsByDay[day].length === 0) {
                    hasErrors = true;
                    const dayCard = $(`[data-day="${day}"][data-class-index="${classIndex}"]`);
                    dayCard.addClass('border-danger');
                    dayCard.find('.card-header').append('<small class="text-danger d-block mt-1"><i class="bi bi-exclamation-triangle"></i> Please add at least one session for ' + day + '</small>');
                } else {
                    // Validate: Sessions end time should not exceed definition end time
                    if (timetableDefinition) {
                        let maxEndTime = null;
                        sessionsByDay[day].forEach(function(session) {
                            if (!session.is_prepo) { // Only check regular sessions, not prepo
                                if (!maxEndTime || session.end_time > maxEndTime) {
                                    maxEndTime = session.end_time;
                                }
                            }
                        });
                        
                        // Check if max end time exceeds definition end time
                        if (maxEndTime && timetableDefinition.session_end_time && maxEndTime > timetableDefinition.session_end_time) {
                            hasErrors = true;
                            const dayCard = $(`[data-day="${day}"][data-class-index="${classIndex}"]`);
                            dayCard.addClass('border-danger');
                            const existingError = dayCard.find('.card-header .text-danger');
                            if (existingError.length === 0) {
                                dayCard.find('.card-header').append('<small class="text-danger d-block mt-1"><i class="bi bi-exclamation-triangle"></i> Sessions end time (' + maxEndTime + ') exceeds definition end time (' + timetableDefinition.session_end_time + ')</small>');
                            }
                        }
                    }
                }
            });
        });

        if (hasErrors || timetables.length === 0) {
            // Scroll to first error field or day card
            const firstError = $('.is-invalid').first();
            const firstDayError = $('.day-timetable.border-danger').first();
            
            if (firstError.length > 0) {
                $('html, body').animate({
                    scrollTop: firstError.offset().top - 100
                }, 500);
            } else if (firstDayError.length > 0) {
                $('html, body').animate({
                    scrollTop: firstDayError.offset().top - 100
                }, 500);
            }
            return;
        }

        const btn = $('#saveAllTimetablesBtn');
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Checking conflicts...');

        revalidateAllTeacherConflicts().then(function() {
            if (hasVisibleTeacherConflictErrors()) {
                btn.prop('disabled', false).html(originalHtml);
                const firstConflict = $('.session-validation-error:visible').filter(function() {
                    return isTeacherConflictMessage($(this).html() || '');
                }).first();
                if (firstConflict.length) {
                    $('html, body').animate({ scrollTop: firstConflict.offset().top - 100 }, 500);
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Teacher session conflict',
                        text: 'This teacher already has a session at this time. Fix the red alerts before saving.'
                    });
                }
                return;
            }

            btn.html('<i class="bi bi-hourglass-split"></i> Saving...');

            $.ajax({
                url: '/admin/save-class-session-timetables',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                data: JSON.stringify({
                    timetables: timetables,
                    create_scope: $('#session_create_scope').val() || 'subclass'
                }),
                success: function(response) {
                    if (response.success) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'All timetables saved successfully!'
                            });
                        }
                        loadTeacherSessionConflicts();
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.error || 'Failed to save timetables'
                            });
                        }
                        if (response.error_code === 'teacher_session_conflict') {
                            loadTeacherSessionConflicts();
                        }
                    }
                    btn.prop('disabled', false).html(originalHtml);
                },
                error: function(xhr) {
                    let errorMsg = xhr.responseJSON?.error || 'Failed to save timetables';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Error', text: errorMsg });
                    }
                    if (xhr.responseJSON?.error_code === 'teacher_session_conflict') {
                        loadTeacherSessionConflicts();
                    }
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        });
    }

    // Validate session inputs and show inline errors
    function validateSessionInputs(row, classIndex, day) {
        const sessionTypeSelect = row.find('.session-type-select');
        const sessionTypeName = sessionTypeSelect.find('option:selected').text().toLowerCase();
        const isFreeSession = sessionTypeName.includes('free');
        const startTimeInput = row.find('.session-start-time');
        const endTimeInput = row.find('.session-end-time');
        const errorDiv = row.find('.session-validation-error');
        
        let errors = [];
        
        // Clear previous validation classes
        row.find('.session-subject').removeClass('is-invalid');
        sessionTypeSelect.removeClass('is-invalid');
        startTimeInput.removeClass('is-invalid');
        endTimeInput.removeClass('is-invalid');
        row.find('.session-teacher-display').removeClass('is-invalid');
        
        // Validate each field
        // For free sessions, subject and teacher are not required
        if (!isFreeSession) {
            const statuses = [];
            row.find('.session-subject-pair').each(function() {
                const subjectSelect = $(this).find('.session-subject');
                const teacherInput = $(this).find('.session-teacher-id');
                if (!subjectSelect.val()) {
                    subjectSelect.addClass('is-invalid');
                    errors.push('Subject is required');
                } else {
                    statuses.push(subjectSelect.find('option:selected').data('student-status'));
                }
                if (!teacherInput.val()) {
                    $(this).find('.session-teacher-display').addClass('is-invalid');
                    errors.push('Teacher is required (select subject first)');
                }
            });

            if (row.find('.session-subject-pair').length > 1 && statuses.some(s => s !== 'Optional')) {
                errors.push('Only Optional subjects can share the same period');
            }
        }
        
        if (!sessionTypeSelect.val()) {
            sessionTypeSelect.addClass('is-invalid');
            errors.push('Session type is required');
        }
        
        if (!startTimeInput.val()) {
            startTimeInput.addClass('is-invalid');
            errors.push('Start time is required');
        }
        
        if (!endTimeInput.val()) {
            endTimeInput.addClass('is-invalid');
            errors.push('End time is required');
        }
        
        // Show errors
        if (errors.length > 0) {
            errorDiv.html('<strong>Please fill in:</strong><br>' + [...new Set(errors)].join('<br>')).show();
        } else {
            errorDiv.hide();
        }
    }

    // Collect session data, one period card may yield multiple Optional subjects
    function collectSessionData(row, subclassID, day, isPrepo) {
        // Prefer the period's own session-type select (not definition-step selects)
        const sessionTypeSelect = row.find('select.session-type-select').first();
        const sessionTypeID = sessionTypeSelect.val();
        const sessionTypeName = sessionTypeSelect.find('option:selected').text().toLowerCase();
        const isFreeSession = sessionTypeName.includes('free');
        const startTime = row.find('.session-start-time').val();
        const endTime = row.find('.session-end-time').val();

        // For free sessions, subject and teacher are not required
        if (isFreeSession) {
            if (!sessionTypeID || !startTime || !endTime) {
                return null;
            }
            const mainClassMode = isMainClassCreateScope()
                || row.closest('.class-timetable-form').data('create-scope') === 'main_class';
            const freePayload = {
                class_subjectID: null,
                subjectID: null,
                session_typeID: String(sessionTypeID),
                day: day,
                start_time: startTime,
                end_time: endTime,
                teacherID: null,
                is_prepo: isPrepo ? 1 : 0
            };
            if (mainClassMode) {
                const form = row.closest('.class-timetable-form');
                const subjects = form.data('subjects') || [];
                const streamIds = [];
                subjects.forEach(function(s) {
                    if (s.subclassID && streamIds.indexOf(s.subclassID) === -1) {
                        streamIds.push(s.subclassID);
                    }
                });
                if (streamIds.length === 0) {
                    return null;
                }
                return streamIds.map(function(sid) {
                    return Object.assign({}, freePayload, { subclassID: sid });
                });
            }
            return [Object.assign({}, freePayload, { subclassID: subclassID })];
        }

        if (!sessionTypeID || !startTime || !endTime) {
            return null;
        }

        const results = [];
        let hasIncomplete = false;
        const statuses = [];

        row.find('.session-subject-pair').each(function() {
            const subjectID = $(this).find('.session-subject').val();
            const selectedOption = $(this).find('.session-subject option:selected');
            const teacherID = $(this).find('.session-teacher-id').val();
            const status = selectedOption.data('student-status');

            if (!subjectID || !teacherID) {
                hasIncomplete = true;
                return false;
            }

            let assignments = selectedOption.data('streamAssignments');
            if (typeof assignments === 'string') {
                try { assignments = JSON.parse(assignments); } catch (e) { assignments = null; }
            }
            if (!Array.isArray(assignments) || assignments.length === 0) {
                const pairSubclass = selectedOption.data('subclass-id') || subclassID;
                assignments = pairSubclass && String(pairSubclass).indexOf('main-') !== 0
                    ? [{ class_subjectID: subjectID, subclassID: pairSubclass, teacherID: teacherID }]
                    : [];
            }

            if (assignments.length === 0) {
                hasIncomplete = true;
                return false;
            }

            statuses.push(status || null);
            assignments.forEach(function(a) {
                if (!a || !a.subclassID || !a.class_subjectID) {
                    hasIncomplete = true;
                    return;
                }
                results.push({
                    subclassID: a.subclassID,
                    class_subjectID: a.class_subjectID,
                    subjectID: selectedOption.data('subject-id') || null,
                    session_typeID: String(sessionTypeID),
                    day: day,
                    start_time: startTime,
                    end_time: endTime,
                    teacherID: a.teacherID || teacherID,
                    is_prepo: isPrepo ? 1 : 0
                });
            });
        });

        if (hasIncomplete || results.length === 0) {
            return null;
        }

        // Multiple subjects in one period: subclass mode = Optional only;
        // main class = different streams can share the period
        const mainClassMode = isMainClassCreateScope()
            || row.closest('.class-timetable-form').data('create-scope') === 'main_class';
        if (results.length > 1 && !mainClassMode && statuses.some(s => s !== 'Optional')) {
            row.find('.session-validation-error')
                .html('<strong>Only Optional subjects can share the same period.</strong>')
                .show();
            return null;
        }

        return results;
    }

    function pushCollectedSessions(timetables, sessionsByDay, day, collected) {
        if (!collected) {
            return false;
        }
        collected.forEach(function(session) {
            timetables.push(session);
            if (sessionsByDay && day) {
                sessionsByDay[day].push(session);
            }
        });
        return true;
    }

    // Initialize: show exam form by default
    $('#examTimetableForm').show();
    $('#classSessionTimetableForm').hide();

    // Handle prepo checkbox
    $('#has_prepo').on('change', function() {
        if ($(this).is(':checked')) {
            $('#prepoTimeSection').show();
            // Only add required if class session timetable is selected
            if ($('input[name="timetable_category_main"]:checked').val() === 'class') {
                $('#prepo_start_time, #prepo_end_time').prop('required', true).prop('disabled', false);
            }
        } else {
            $('#prepoTimeSection').hide();
            $('#prepo_start_time, #prepo_end_time').prop('required', false);
        }
    });

    // Handle break time count change
    $('#break_time_count').on('change', function() {
        const count = parseInt($(this).val()) || 0;
        generateBreakTimeInputs(count);
    });

    // Generate break time inputs
    function generateBreakTimeInputs(count) {
        const container = $('#breakTimesContainer');
        container.empty();
        
        for (let i = 1; i <= count; i++) {
            const breakHtml = `
                <div class="card mb-2 break-time-row" data-break-index="${i}">
                    <div class="card-body">
                        <h6 class="card-title">Break Time ${i}</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="break_${i}_start_time">Start Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control break-start-time" 
                                       id="break_${i}_start_time" 
                                       name="break_${i}_start_time" required>
                            </div>
                            <div class="col-md-6">
                                <label for="break_${i}_end_time">End Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control break-end-time" 
                                       id="break_${i}_end_time" 
                                       name="break_${i}_end_time" required>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.append(breakHtml);
        }
    }

    // Session type counter
    let sessionTypeCounter = 0;

    // Handle add session type button
    $('#addSessionTypeBtn').on('click', function() {
        addSessionTypeRow();
    });

    // Add session type row
    function addSessionTypeRow() {
        sessionTypeCounter++;
        const sessionHtml = `
            <div class="card mb-2 session-type-row" data-session-index="${sessionTypeCounter}">
                <div class="card-body">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <label>Session Type <span class="text-danger">*</span></label>
                            <select class="form-control session-type-select" required data-index="${sessionTypeCounter}">
                                <option value="">Select Type</option>
                                <option value="single">Single</option>
                                <option value="double">Double</option>
                                <option value="triple">Triple</option>
                                <option value="free">Free</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                        <div class="col-md-3" id="custom-name-container-${sessionTypeCounter}" style="display: none;">
                            <label>Custom Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control session-custom-name" 
                                   id="custom-name-${sessionTypeCounter}"
                                   placeholder="e.g., Extended Session">
                        </div>
                        <div class="col-md-3">
                            <label>Minutes <span class="text-danger">*</span></label>
                            <input type="number" class="form-control session-minutes" 
                                   min="1" step="1" required placeholder="e.g., 60">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-session-type">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('#sessionTypesContainer').append(sessionHtml);
    }

    // Handle session type select change (show/hide custom name input)
    $(document).on('change', '.session-type-select', function() {
        const selectedValue = $(this).val();
        const index = $(this).data('index');
        const customNameContainer = $(`#custom-name-container-${index}`);
        const customNameInput = $(`#custom-name-${index}`);
        
        if (selectedValue === 'custom') {
            customNameContainer.show();
            customNameInput.prop('required', true);
        } else {
            customNameContainer.hide();
            customNameInput.prop('required', false);
            customNameInput.val(''); // Clear the value
        }
    });

    // Remove session type
    $(document).on('click', '.remove-session-type', function() {
        $(this).closest('.session-type-row').remove();
    });

    // Handle Save Timetable Definition button
    $('#saveDefinitionBtn').on('click', function(e) {
        e.preventDefault();
        
        // Validate required fields
        const sessionStartTime = $('#session_start_time').val();
        const sessionEndTime = $('#session_end_time').val();
        const breakTimeCount = parseInt($('#break_time_count').val()) || 0;
        
        if (!sessionStartTime || !sessionEndTime) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please fill in session start time and end time'
                });
            } else {
                alert('Please fill in session start time and end time');
            }
            return;
        }

        // Validate session end time is after start time
        if (sessionStartTime >= sessionEndTime) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Session end time must be after start time'
                });
            } else {
                alert('Session end time must be after start time');
            }
            return;
        }

        // Validate prepo times if enabled
        if ($('#has_prepo').is(':checked')) {
            const prepoStart = $('#prepo_start_time').val();
            const prepoEnd = $('#prepo_end_time').val();
            
            if (!prepoStart || !prepoEnd) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please fill in prepo start and end times'
                    });
                } else {
                    alert('Please fill in prepo start and end times');
                }
                return;
            }

            if (prepoStart >= prepoEnd) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Prepo end time must be after start time'
                    });
                } else {
                    alert('Prepo end time must be after start time');
                }
                return;
            }
        }

        // Validate break times
        let breakTimesValid = true;
        const breakTimes = [];
        for (let i = 1; i <= breakTimeCount; i++) {
            const breakStart = $(`#break_${i}_start_time`).val();
            const breakEnd = $(`#break_${i}_end_time`).val();
            
            if (!breakStart || !breakEnd) {
                breakTimesValid = false;
                break;
            }
            
            if (breakStart >= breakEnd) {
                breakTimesValid = false;
                break;
            }

            breakTimes.push({
                start_time: breakStart,
                end_time: breakEnd
            });
        }

        if (breakTimeCount > 0 && !breakTimesValid) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please fill in all break times correctly'
                });
            } else {
                alert('Please fill in all break times correctly');
            }
            return;
        }

        // Validate session types
        const sessionTypes = [];
        let hasSessionTypes = false;
        $('.session-type-row').each(function() {
            const typeSelect = $(this).find('.session-type-select');
            const minutes = $(this).find('.session-minutes').val();
            const selectedType = typeSelect.val();
            
            if (selectedType && minutes) {
                hasSessionTypes = true;
                let typeName = selectedType;
                
                // If custom, get the custom name
                if (selectedType === 'custom') {
                    const index = typeSelect.data('index');
                    const customName = $(`#custom-name-${index}`).val().trim();
                    if (!customName) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: 'Please provide a custom name for custom session type'
                            });
                        } else {
                            alert('Please provide a custom name for custom session type');
                        }
                        return false; // Break the loop
                    }
                    typeName = customName;
                }

                sessionTypes.push({
                    type: selectedType === 'custom' ? 'custom' : selectedType,
                    name: typeName,
                    minutes: parseInt(minutes)
                });
            }
        });

        if (!hasSessionTypes) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please add at least one session type'
                });
            } else {
                alert('Please add at least one session type');
            }
            return;
        }

        // Prepare data for saving
        // Explicitly set has_prepo to true or false (not just when checked)
        const hasPrepoChecked = $('#has_prepo').is(':checked');
        const definitionData = {
            session_start_time: sessionStartTime,
            session_end_time: sessionEndTime,
            has_prepo: hasPrepoChecked ? '1' : '0', // Explicitly send as string '1' or '0'
            prepo_start_time: hasPrepoChecked ? $('#prepo_start_time').val() : null,
            prepo_end_time: hasPrepoChecked ? $('#prepo_end_time').val() : null,
            break_times: breakTimes,
            session_types: sessionTypes
        };

        // Disable button and show loading
        const btn = $(this);
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Saving...');

        // Save via AJAX
        $.ajax({
            url: '/admin/save-session-timetable-definition',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: definitionData,
            success: function(response) {
                if (response.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Timetable definition saved successfully!',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(function() {
                            // Load definition data for Step 2
                            loadDefinitionData();
                            // Hide definition step and show timetable step
                            $('#sessionDefinitionStep').hide();
                            $('#sessionTimetableStep').show();
                            btn.prop('disabled', false).html(originalHtml);
                        });
                    } else {
                        alert(response.message || 'Timetable definition saved successfully!');
                        $('#sessionDefinitionStep').hide();
                        $('#sessionTimetableStep').show();
                        btn.prop('disabled', false).html(originalHtml);
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.error || 'Failed to save timetable definition'
                        });
                    } else {
                        alert(response.error || 'Failed to save timetable definition');
                    }
                    btn.prop('disabled', false).html(originalHtml);
                }
            },
            error: function(xhr) {
                let errorMsg = 'Failed to save timetable definition';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = 'Validation errors: ' + JSON.stringify(xhr.responseJSON.errors);
                }
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                } else {
                    alert(errorMsg);
                }
                btn.prop('disabled', false).html(originalHtml);
            }
        });
    });

    // Handle timetable type change
    $('#timetable_type').on('change', function() {
        const type = $(this).val();
        if (type === 'class_specific') {
            $('#class_specific_fields').show();
            $('#school_wide_fields').hide();
            $('#creation_method_group').hide();
            $('#method_info_custom, #method_info_automatic').hide();
            // Set required attributes
            $('#subclassID, #class_subjectID, #exam_date, #start_time, #end_time, #teacherID').prop('required', true);
            $('#exam_start_date, #exam_end_date').prop('required', false);
        } else {
            $('#class_specific_fields').hide();
            $('#school_wide_fields').show();
            $('#creation_method_group').show();
            // Trigger creation method change to show appropriate fields
            $('#creation_method').trigger('change');
            // Set required attributes
            $('#subclassID, #class_subjectID, #exam_date, #start_time, #end_time, #teacherID').prop('required', false);
            $('#exam_start_date, #exam_end_date').prop('required', true);
            
            // If exam is already selected, load its dates
            const examID = $('#examID').val();
            if (examID) {
                // Fetch exam details to auto-populate dates
                $.ajax({
                    url: '/get_exam_details_timetable',
                    method: 'GET',
                    data: { examID: examID },
                    success: function(response) {
                        if (response.success && response.exam) {
                            // Auto-populate exam dates
                            if (response.exam.start_date) {
                                $('#exam_start_date').val(response.exam.start_date);
                            }
                            if (response.exam.end_date) {
                                $('#exam_end_date').val(response.exam.end_date);
                            }
                            // Generate days timetable
                            generateDaysTimetable();
                        }
                    },
                    error: function(xhr) {
                        console.error('Error loading exam details:', xhr);
                    }
                });
            }
            
            // Set up date change handlers
            $('#exam_start_date, #exam_end_date').off('change').on('change', generateDaysTimetable);
        }
    });

    // Handle timetable creation method change
    $('#creation_method').on('change', function() {
        const method = $(this).val();
        if (method === 'custom') {
            $('#method_info_custom').show();
            $('#method_info_automatic').hide();
            $('#custom_timetable_section').show();
            $('#automatic_timetable_section').hide();
            // If dates are already selected, generate days
            if ($('#exam_start_date').val() && $('#exam_end_date').val()) {
                generateDaysTimetable();
            }
        } else {
            $('#method_info_custom').hide();
            $('#method_info_automatic').show();
            $('#custom_timetable_section').hide();
            $('#automatic_timetable_section').show();
        }
    });

    // Handle supervisor assignment method change
    $('#supervisor_assignment_method').on('change', function() {
        const method = $(this).val();
        if (method === 'automatic') {
            $('#supervisor_info_automatic').show();
            $('#supervisor_info_custom').hide();
        } else {
            $('#supervisor_info_automatic').hide();
            $('#supervisor_info_custom').show();
        }
    });

    // Load exam dates when exam is selected
    $('#examID').on('change', function() {
        const examID = $(this).val();
        if (!examID) {
            // Clear dates if no exam selected
            $('#exam_start_date, #exam_end_date').val('');
            $('#days_timetable').html('');
            $('#days_info').hide();
            return;
        }

        // Fetch exam details to auto-populate dates
        $.ajax({
            url: '/get_exam_details_timetable',
            method: 'GET',
            data: { examID: examID },
            success: function(response) {
                if (response.success && response.exam) {
                    // Auto-populate exam dates
                    if (response.exam.start_date) {
                        $('#exam_start_date').val(response.exam.start_date);
                    }
                    if (response.exam.end_date) {
                        $('#exam_end_date').val(response.exam.end_date);
                    }

                    // If school-wide is selected, generate days timetable
                    if ($('#timetable_type').val() === 'school_wide') {
                        generateDaysTimetable();
                    }
                }
            },
            error: function(xhr) {
                console.error('Error loading exam details:', xhr);
                // Don't show error to user, just log it
            }
        });

        if ($('#timetable_type').val() === 'school_wide') {
            // Set up date change handlers
            $('#exam_start_date, #exam_end_date').off('change').on('change', generateDaysTimetable);
        }
    });

    // Weekend Inclusion Event Handlers
    $('#include_weekends_exam').on('change', function() {
        if ($(this).is(':checked')) {
            $('#weekend_days_selection').slideDown();
        } else {
            $('#weekend_days_selection').slideUp();
            $('.weekend-day-check').prop('checked', false);
        }
        if ($('#timetable_type').val() === 'school_wide') {
            generateDaysTimetable();
        }
    });

    $('.weekend-day-check').on('change', function() {
        if ($('#timetable_type').val() === 'school_wide') {
            generateDaysTimetable();
        }
    });

    // Generate days timetable based on date range
    function generateDaysTimetable() {
        const startDate = $('#exam_start_date').val();
        const endDate = $('#exam_end_date').val();
        const includeWeekends = $('#include_weekends_exam').is(':checked');
        const saturdayCheck = $('#check_saturday').is(':checked');
        const sundayCheck = $('#check_sunday').is(':checked');

        if (!startDate || !endDate) {
            $('#days_info').show();
            $('#days_timetable').html('');
            return;
        }

        if (new Date(startDate) > new Date(endDate)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Date Range',
                text: 'Start date must be before end date'
            });
            return;
        }

        $('#days_info').hide();

        const days = [];
        const start = new Date(startDate);
        const end = new Date(endDate);
        const current = new Date(start);

        while (current <= end) {
            const dayOfWeek = current.getDay(); // 0 = Sunday, 6 = Saturday
            let shouldInclude = true;

            if (dayOfWeek === 0 || dayOfWeek === 6) { // It's a weekend
                if (!includeWeekends) {
                    shouldInclude = false;
                } else {
                    // Check specific weekends selected
                    if (dayOfWeek === 6 && !saturdayCheck) shouldInclude = false;
                    if (dayOfWeek === 0 && !sundayCheck) shouldInclude = false;
                }
            }

            if (shouldInclude) {
                const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                const dateStr = current.toISOString().split('T')[0];
                const dayName = dayNames[dayOfWeek];
                
                days.push({
                    date: dateStr,
                    day: dayName
                });
            }
            current.setDate(current.getDate() + 1);
        }

        if (days.length === 0) {
            $('#days_timetable').html('<div class="alert alert-warning">No selected days found in the range.</div>');
            return;
        }

        // Generate HTML for each day
        let daysHtml = '';
        days.forEach(function(dayData, index) {
            daysHtml += generateDayCard(dayData, index);
        });

        $('#days_timetable').html(daysHtml);
    }

    // Generate day card HTML
    function generateDayCard(dayData, dayIndex) {
        const subjectOptions = getSubjectOptions();
        
        return `
            <div class="card mb-3 day-card" data-date="${dayData.date}" data-day="${dayData.day}">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="bi bi-calendar-day"></i> ${dayData.day} (${formatDateDisplay(dayData.date)})
                    </h6>
                    <button type="button" class="btn btn-sm btn-primary add-subject-btn" data-day-index="${dayIndex}">
                        <i class="bi bi-plus-circle"></i> Add Subject
                        </button>
                    </div>
                <div class="card-body">
                    <div class="subjects-container" data-day-index="${dayIndex}">
                        <!-- Subjects will be added here -->
                            </div>
                    <div class="text-center mt-2">
                        <button type="button" class="btn btn-sm btn-outline-primary add-subject-btn" data-day-index="${dayIndex}">
                            <i class="bi bi-plus-circle"></i> Add Subject
                        </button>
                        </div>
                            </div>
                        </div>
        `;
    }

    // Get subject options HTML
    function getSubjectOptions() {
        let options = '<option value="">Select Subject</option>';
        @if(isset($schoolSubjects))
            @foreach($schoolSubjects ?? [] as $subject)
                options += `<option value="{{ $subject->subjectID }}">{{ $subject->subject_name }}</option>`;
            @endforeach
        @endif
        return options;
    }

    // Format date for display
    function formatDateDisplay(dateStr) {
        const date = new Date(dateStr);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }

    // Debounce function
    function debounce(func, timeout = 500) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => { func.apply(this, args); }, timeout);
        };
    }

    // Helper to add a subject row with predefined data
    function addSubjectRow(container, dayIndex, subjectIndex, data = null) {
        const row = `
            <div class="row mb-2 subject-row" data-day-index="${dayIndex}" data-subject-index="${subjectIndex}">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Subject <span class="text-danger">*</span></label>
                        <select class="form-control day-subject" data-day-index="${dayIndex}" data-subject-index="${subjectIndex}" required>
                            ${getSubjectOptions()}
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Start Time <span class="text-danger">*</span></label>
                        <input type="time" class="form-control day-start-time" data-day-index="${dayIndex}" data-subject-index="${subjectIndex}" 
                               value="${data ? data.start_time : ''}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>End Time <span class="text-danger">*</span></label>
                        <input type="time" class="form-control day-end-time" data-day-index="${dayIndex}" data-subject-index="${subjectIndex}" 
                               value="${data ? data.end_time : ''}" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-sm btn-danger w-100 remove-subject-btn" data-day-index="${dayIndex}" data-subject-index="${subjectIndex}">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        const $row = $(row);
        if (data && data.subjectID) {
            $row.find('.day-subject').val(data.subjectID);
        }
        container.append($row);
    }

    // Trigger Automatic Preview
    const triggerAutomaticPreview = debounce(function() {
        // Only trigger if we are ON the automatic tab
        if (!$('#automatic').hasClass('active')) return;
        if ($('#timetable_type').val() !== 'school_wide') return;
        
        const examID = $('#examID').val();
        const examStartDate = $('#exam_start_date').val();
        const examEndDate = $('#exam_end_date').val();

        if (!examStartDate || !examEndDate) return;

        const requestData = {
            examID: examID,
            exam_start_date: examStartDate,
            exam_end_date: examEndDate,
            exam_duration: $('#exam_duration').val() || 120,
            daily_start_time: $('#daily_start_time').val() || '08:00',
            daily_end_time: $('#daily_end_time').val() || '12:00',
            max_exams_per_day: $('#max_exams_per_day').val() || 2,
            break_duration: $('#break_duration').val() || 15,
            include_weekends: $('#include_weekends_exam').is(':checked'),
            check_saturday: $('#check_saturday').is(':checked'),
            check_sunday: $('#check_sunday').is(':checked')
        };

        $('#automaticPreviewInfo').html('<div class="alert alert-light text-center"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating preview...</div>');

        $.ajax({
            url: '/preview_automatic_timetable',
            method: 'POST',
            data: JSON.stringify(requestData),
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.schedule) {
                    // Update Warning/Status
                    let infoHtml = '';
                    if (response.warnings && response.warnings.length > 0) {
                        infoHtml = `<div class="alert alert-warning py-2 mb-2"><i class="bi bi-exclamation-triangle"></i> ${response.warnings.join('<br>')}</div>`;
                    } else {
                        infoHtml = `<div class="alert alert-success py-2 mb-2"><i class="bi bi-check-circle"></i> Perfect! All ${response.total_count} subjects scheduled successfully.</div>`;
                    }
                    $('#automaticPreviewInfo').html(infoHtml);

                    // Populate manual entries (SILENTLY, don't show success alert every time)
                    generateDaysTimetable();
                    response.schedule.forEach((daySchedule, dayIdx) => {
                        const dayCard = $(`.day-card[data-date="${daySchedule.date}"]`);
                        if (dayCard.length > 0) {
                            const subjectsContainer = dayCard.find('.subjects-container');
                            const dayIndex = dayCard.find('.add-subject-btn').first().data('day-index');
                            daySchedule.subjects.forEach((subject, subIdx) => {
                                addSubjectRow(subjectsContainer, dayIndex, subIdx, subject);
                            });
                        }
                    });
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON ? xhr.responseJSON.error : 'Failed to generate preview.';
                $('#automaticPreviewInfo').html(`<div class="alert alert-danger py-2 mb-2"><i class="bi bi-x-circle"></i> Error: ${error}</div>`);
            }
        });
    });

    // Listeners for automatic preview inputs
    $('#automatic input').on('change input', triggerAutomaticPreview);
    $('#exam_start_date, #exam_end_date').on('change', function() {
        if ($('#timetable_type').val() === 'school_wide') {
            generateDaysTimetable();
            triggerAutomaticPreview();
        }
    });

    // Trigger on tab switch if on school-wide
    $('[data-toggle="tab"], [data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        if (e.target.id === 'automatic-tab' && $('#timetable_type').val() === 'school_wide') {
            triggerAutomaticPreview();
        }
    });

    // Refactor existing add button to use helper
    $(document).on('click', '.add-subject-btn', function() {
        const dayIndex = $(this).data('day-index');
        const dayCard = $(this).closest('.day-card');
        const subjectsContainer = dayCard.find('.subjects-container');
        const subjectCounter = subjectsContainer.children().length;
        addSubjectRow(subjectsContainer, dayIndex, subjectCounter);
    });

    // Remove subject from a day
    $(document).on('click', '.remove-subject-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Find the closest subject-row and remove it
        const subjectRow = $(this).closest('.subject-row');
        if (subjectRow.length > 0) {
            subjectRow.remove();
        } else {
            // Fallback: try using data attributes
            const dayIndex = $(this).data('day-index');
            const subjectIndex = $(this).data('subject-index');
            if (dayIndex !== undefined && subjectIndex !== undefined) {
                $(`.subject-row[data-day-index="${dayIndex}"][data-subject-index="${subjectIndex}"]`).remove();
            }
        }
    });

    // Initialize date change handlers
    $('#exam_start_date, #exam_end_date').on('change', function() {
        if ($('#timetable_type').val() === 'school_wide') {
            generateDaysTimetable();
        }
    });



    // Select all classes
    $('#selectAllClassesBtn').on('click', function() {
        $('.class-checkbox').prop('checked', true);
        updateClassesTeachersList();
    });

    // Deselect all classes
    $('#deselectAllClassesBtn').on('click', function() {
        $('.class-checkbox').prop('checked', false);
        updateClassesTeachersList();
    });

    // Handle class checkbox change
    $(document).on('change', '.class-checkbox', function() {
        updateClassesTeachersList();
    });

    // Update classes and teachers list
    function updateClassesTeachersList() {
        const selectedClasses = $('.class-checkbox:checked');
        const html = $('#classes_teachers_list');

        if (selectedClasses.length === 0) {
            html.html('<div class="alert alert-info"><i class="bi bi-info-circle"></i> Please select classes first, then assign teachers for each class.</div>');
            return;
        }

        let listHtml = '';
        selectedClasses.each(function() {
            const subclassID = $(this).val();
            const subclassName = $(this).data('subclass-name');

            // Build teacher checkboxes
            let teacherCheckboxes = '';
            @foreach($teachers ?? [] as $teacher)
                teacherCheckboxes += `
                    <div class="form-check mb-2">
                        <input class="form-check-input teacher-checkbox" type="checkbox"
                               value="{{ $teacher->id }}"
                               id="teacher_${subclassID}_{{ $teacher->id }}"
                               data-subclass-id="${subclassID}">
                        <label class="form-check-label" for="teacher_${subclassID}_{{ $teacher->id }}">
                            {{ $teacher->first_name }} {{ $teacher->last_name }}
                            @if($teacher->employee_number)
                                ({{ $teacher->employee_number }})
                            @endif
                        </label>
                    </div>
                `;
            @endforeach

            listHtml += `
                <div class="card mb-3 class-teacher-card" data-subclass-id="${subclassID}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <strong>${subclassName}</strong>
                        <div>
                            <button type="button" class="btn btn-sm btn-secondary btn-sm select-all-teachers" data-subclass-id="${subclassID}">
                                <i class="bi bi-check-all"></i> Select All
                            </button>
                            <button type="button" class="btn btn-sm btn-secondary btn-sm deselect-all-teachers" data-subclass-id="${subclassID}">
                                <i class="bi bi-x-square"></i> Deselect All
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <label>Supervising Teachers <span class="text-danger">*</span></label>
                        <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                            ${teacherCheckboxes}
                        </div>
                    </div>
                </div>
            `;
        });

        html.html(listHtml);
    }

    // Select all teachers for a class
    $(document).on('click', '.select-all-teachers', function() {
        const subclassID = $(this).data('subclass-id');
        $(`.teacher-checkbox[data-subclass-id="${subclassID}"]`).prop('checked', true);
    });

    // Deselect all teachers for a class
    $(document).on('click', '.deselect-all-teachers', function() {
        const subclassID = $(this).data('subclass-id');
        $(`.teacher-checkbox[data-subclass-id="${subclassID}"]`).prop('checked', false);
    });

    // Load subjects when subclass is selected
    $('#subclassID').on('change', function() {
        const subclassID = $(this).val();
        if (subclassID && $('#timetable_type').val() === 'class_specific') {
            loadSubclassSubjects(subclassID);
        }
    });

    // Load subjects when exam is selected (to get date range)
    $('#examID').on('change', function() {
        const examID = $(this).val();
        if (examID) {
            // Get exam details to set date range
            const examOption = $(this).find('option:selected');
            // Extract dates from option text or make AJAX call
            // For now, we'll set min/max based on exam selection
        }
    });

    // Load subclass subjects
    function loadSubclassSubjects(subclassID) {
        $.ajax({
            url: '/get_subclass_subjects_timetable',
            method: 'GET',
            data: { subclassID: subclassID },
            success: function(response) {
                if (response.success && response.subjects) {
                    let options = '<option value="">Select Subject</option>';
                    response.subjects.forEach(function(subject) {
                        options += `<option value="${subject.class_subjectID}">${subject.subject_name}${subject.subject_code ? ' (' + subject.subject_code + ')' : ''}</option>`;
                    });
                    $('#class_subjectID').html(options);
                } else {
                    $('#class_subjectID').html('<option value="">No subjects found</option>');
                }
            },
            error: function(xhr) {
                $('#class_subjectID').html('<option value="">Error loading subjects</option>');
                console.error('Error loading subjects:', xhr);
            }
        });
    }

    // Load school subjects
    function loadSchoolSubjects() {
        $.ajax({
            url: '/get_school_subjects_timetable',
            method: 'GET',
            success: function(response) {
                if (response.success && response.subjects) {
                    let options = '<option value="">Select Subject</option>';
                    response.subjects.forEach(function(subject) {
                        options += `<option value="${subject.subjectID}">${subject.subject_name}${subject.subject_code ? ' (' + subject.subject_code + ')' : ''}</option>`;
                    });
                    $('#subjectID').html(options);
                } else {
                    $('#subjectID').html('<option value="">No subjects found</option>');
                }
            },
            error: function(xhr) {
                $('#subjectID').html('<option value="">Error loading subjects</option>');
                console.error('Error loading subjects:', xhr);
            }
        });
    }

    // Handle view type change
    $('#view_type_select').on('change', function() {
        const viewType = $(this).val();
        if (viewType === 'class_specific') {
            $('#class_select_group').show();
        } else {
            $('#class_select_group').hide();
        }
    });

    // Load timetable
    $('#loadTimetableBtn').on('click', function() {
        const examID = $('#view_exam_select').val();
        const viewType = $('#view_type_select').val();
        const classID = $('#view_class_select').val();

        if (!examID) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please select an examination'
            });
            return;
        }

        if (viewType === 'class_specific' && !classID) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please select a class'
            });
            return;
        }

        loadExamTimetable(examID, viewType, classID);
    });

    // Load exam timetable
    function loadExamTimetable(examID, viewType, classID) {
        $('#timetableDisplay').html('<div class="text-center py-5"><div class="spinner-border text-primary-custom" role="status"></div><p class="mt-3">Loading timetable...</p></div>');

        $.ajax({
            url: '/get_exam_timetables',
            method: 'GET',
            data: {
                examID: examID,
                view_type: viewType,
                classID: classID
            },
            success: function(response) {
                if (response.success && response.timetables) {
                    displayTimetable(response.timetables, viewType, examID);
                } else {
                    $('#timetableDisplay').html('<div class="alert alert-info">No timetable found for the selected criteria.</div>');
                }
            },
            error: function(xhr) {
                $('#timetableDisplay').html('<div class="alert alert-danger">Error loading timetable.</div>');
                console.error('Error loading timetable:', xhr);
            }
        });
    }

    // Display timetable
    function displayTimetable(timetables, viewType, examID) {
        if (timetables.length === 0) {
            $('#timetableDisplay').html('<div class="alert alert-info">No timetable entries found.</div>');
            return;
        }

        // Helper function to format date as DD/MM/YYYY
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }

        // Helper function to get day name
        function getDayName(dateStr) {
            const date = new Date(dateStr);
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return days[date.getDay()];
        }

        if (viewType === 'school_wide') {
            // School-wide timetable display
            // Group by date and day
            const groupedByDate = {};
            timetables.forEach(function(tt) {
                const date = tt.exam_date;
                const day = tt.day || getDayName(date);
                
                if (!groupedByDate[date]) {
                    groupedByDate[date] = {
                        day: day,
                        subjects: []
                    };
                }
                
                const subjectName = tt.subject?.subject_name || 'N/A';
                // Format time properly - handle both string and datetime formats
                let startTime = 'N/A';
                let endTime = 'N/A';
                
                if (tt.start_time) {
                    if (typeof tt.start_time === 'string') {
                        // If it's already in HH:mm format, use it directly
                        if (tt.start_time.match(/^\d{2}:\d{2}/)) {
                            startTime = tt.start_time.substring(0, 5);
                        } else {
                            // Try to parse as datetime
                            const timeObj = new Date(tt.start_time);
                            if (!isNaN(timeObj.getTime())) {
                                startTime = String(timeObj.getHours()).padStart(2, '0') + ':' + String(timeObj.getMinutes()).padStart(2, '0');
                            }
                        }
                    } else if (tt.start_time.time) {
                        // If it's an object with time property
                        startTime = tt.start_time.time.substring(0, 5);
                    }
                }
                
                if (tt.end_time) {
                    if (typeof tt.end_time === 'string') {
                        // If it's already in HH:mm format, use it directly
                        if (tt.end_time.match(/^\d{2}:\d{2}/)) {
                            endTime = tt.end_time.substring(0, 5);
                        } else {
                            // Try to parse as datetime
                            const timeObj = new Date(tt.end_time);
                            if (!isNaN(timeObj.getTime())) {
                                endTime = String(timeObj.getHours()).padStart(2, '0') + ':' + String(timeObj.getMinutes()).padStart(2, '0');
                            }
                        }
                    } else if (tt.end_time.time) {
                        // If it's an object with time property
                        endTime = tt.end_time.time.substring(0, 5);
                    }
                }
                
                groupedByDate[date].subjects.push({
                    subjectID: tt.subjectID,
                    subject_name: subjectName,
                    start_time: startTime,
                    end_time: endTime,
                    exam_timetableID: tt.exam_timetableID
                });
            });

            // Get exam details
            const firstEntry = timetables[0];
            const examStartDate = firstEntry.examination?.start_date;
            const examEndDate = firstEntry.examination?.end_date;

            let html = `
                <div class="card mb-3">
                    <div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-range"></i> School Wide Exam Timetable
                            ${examStartDate && examEndDate ? `(${formatDate(examStartDate)} - ${formatDate(examEndDate)})` : ''}
                        </h5>
                        <div>
                            <button class="btn btn-sm btn-light me-2" id="downloadTimetablePdf" data-exam-name="${firstEntry.examination?.exam_name || 'Exam'}" data-exam-start="${examStartDate || ''}" data-exam-end="${examEndDate || ''}">
                                <i class="bi bi-download"></i> Download PDF
                            </button>
                            <button class="btn btn-sm btn-warning me-2" id="shuffleTimetableBtn" data-exam-id="${examID}">
                                <i class="bi bi-shuffle"></i> Shuffle Timetable
                            </button>
                            <button class="btn btn-sm btn-danger" id="deleteAllTimetableBtn" data-exam-id="${examID}">
                                <i class="bi bi-trash-fill"></i> Delete ALL Timetable
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="timetableTableContent">
                            <table class="table table-bordered timetable-table" id="timetableTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Subject</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Hall Supervisors</th>
                                        <th>Subject Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;

            // Sort dates
            const sortedDates = Object.keys(groupedByDate).sort();
            
            sortedDates.forEach(function(dateStr) {
                const dateData = groupedByDate[dateStr];
                const formattedDate = formatDate(dateStr);
                const dayName = dateData.day;
                
                // First row with date and day, spanning all subjects
                if (dateData.subjects.length > 0) {
                    const firstSubject = dateData.subjects[0];
                    html += `
                        <tr>
                            <td rowspan="${dateData.subjects.length}">${formattedDate}</td>
                            <td rowspan="${dateData.subjects.length}">${dayName}</td>
                            <td><strong>${firstSubject.subject_name}</strong></td>
                            <td>${firstSubject.start_time}</td>
                            <td>${firstSubject.end_time}</td>
                            <td>
                                <button class="btn btn-sm btn-info view-subject-supervisors-btn" 
                                    data-timetable-id="${firstSubject.exam_timetableID}" 
                                    data-subject-name="${firstSubject.subject_name}"
                                    data-start-time="${firstSubject.start_time}"
                                    data-end-time="${firstSubject.end_time}">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-subject-timetable-btn" 
                                    data-timetable-id="${firstSubject.exam_timetableID}"
                                    data-subject-id="${firstSubject.subjectID}"
                                    data-subject-name="${firstSubject.subject_name}"
                                    data-start-time="${firstSubject.start_time}"
                                    data-end-time="${firstSubject.end_time}"
                                    data-date="${dateStr}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-info swap-subject-btn me-1" 
                                    data-timetable-id="${firstSubject.exam_timetableID}"
                                    data-subject-name="${firstSubject.subject_name}"
                                    data-date="${dateStr}"
                                    data-start-time="${firstSubject.start_time}"
                                    data-end-time="${firstSubject.end_time}">
                                    <i class="bi bi-arrow-left-right"></i> Swap
                                </button>
                                <button class="btn btn-sm btn-danger delete-subject-timetable-btn" 
                                    data-timetable-id="${firstSubject.exam_timetableID}"
                                    data-subject-name="${firstSubject.subject_name}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                    `;
                    
                    // Additional rows for more subjects on the same day
                    for (let i = 1; i < dateData.subjects.length; i++) {
                        const subject = dateData.subjects[i];
                        html += `
                            <tr>
                                <td><strong>${subject.subject_name}</strong></td>
                                <td>${subject.start_time}</td>
                                <td>${subject.end_time}</td>
                                <td>
                                    <button class="btn btn-sm btn-info view-subject-supervisors-btn" 
                                        data-timetable-id="${subject.exam_timetableID}" 
                                        data-subject-name="${subject.subject_name}"
                                        data-start-time="${subject.start_time}"
                                        data-end-time="${subject.end_time}">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-subject-timetable-btn" 
                                        data-timetable-id="${subject.exam_timetableID}"
                                        data-subject-id="${subject.subjectID}"
                                        data-subject-name="${subject.subject_name}"
                                        data-start-time="${subject.start_time}"
                                        data-end-time="${subject.end_time}"
                                        data-date="${dateStr}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-info swap-subject-btn me-1" 
                                        data-timetable-id="${subject.exam_timetableID}"
                                        data-subject-name="${subject.subject_name}"
                                        data-date="${dateStr}"
                                        data-start-time="${subject.start_time}"
                                        data-end-time="${subject.end_time}">
                                        <i class="bi bi-arrow-left-right"></i> Swap
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-subject-timetable-btn" 
                                        data-timetable-id="${subject.exam_timetableID}"
                                        data-subject-name="${subject.subject_name}">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        `;
                    }
                }
            });

            html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;

            $('#timetableDisplay').html(html);
        } else {
            // Class-specific timetable display (existing logic)
            const firstEntry = timetables[0];
            const examStartDate = firstEntry.examination?.start_date;
            const examEndDate = firstEntry.examination?.end_date;

        let html = `
            <div class="card mb-3">
                <div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-range"></i> Class Timetable
                        ${examStartDate && examEndDate ? `(${formatDate(examStartDate)} - ${formatDate(examEndDate)})` : ''}
                    </h5>
                    <div>
                        <button class="btn btn-sm btn-warning me-2" id="shuffleTimetableBtn" data-exam-id="${examID}">
                            <i class="bi bi-shuffle"></i> Shuffle Timetable
                        </button>
                        <button class="btn btn-sm btn-danger" id="deleteAllTimetableBtn" data-exam-id="${examID}">
                            <i class="bi bi-trash-fill"></i> Delete ALL Timetable
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered timetable-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Subject</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Supervising Teacher</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
        `;

        timetables.forEach(function(entry) {
            const dateStr = entry.exam_date;
            const dayName = getDayName(dateStr);
            const formattedDate = formatDate(dateStr);
                const subjectName = entry.class_subject?.subject?.subject_name || 'N/A';
            const teacherName = entry.teacher ? (entry.teacher.first_name + ' ' + entry.teacher.last_name) : 'N/A';
            const startTime = entry.start_time ? entry.start_time.substring(0, 5) : 'N/A';
            const endTime = entry.end_time ? entry.end_time.substring(0, 5) : 'N/A';

            html += `
                <tr>
                    <td>${formattedDate}</td>
                    <td>${dayName}</td>
                    <td>${subjectName}</td>
                    <td>${startTime}</td>
                    <td>${endTime}</td>
                    <td>${teacherName}</td>
                    <td>
                        <button class="btn btn-sm btn-info swap-subject-btn me-1" 
                            data-timetable-id="${entry.exam_timetableID}"
                            data-subject-name="${subjectName}"
                            data-date="${dateStr}"
                            data-start-time="${startTime}"
                            data-end-time="${endTime}">
                            <i class="bi bi-arrow-left-right"></i> Swap
                        </button>
                        <button class="btn btn-sm btn-danger delete-timetable-btn" data-timetable-id="${entry.exam_timetableID}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;

        $('#timetableDisplay').html(html);
        }
    }

    // Submit create timetable form
    $('#createTimetableForm').on('submit', function(e) {
        e.preventDefault();

        // Remove required from hidden fields before validation
        const mainCategory = $('input[name="timetable_category_main"]:checked').val();
        const subCategory = $('#exam_category_select').val();

        if (mainCategory === 'exam') {
            // Ensure session fields are not required
            $('#session_start_time, #session_end_time, #prepo_start_time, #prepo_end_time').removeAttr('required').prop('disabled', true);
        }

        const timetableType = $('#timetable_type').val();
        let requestData = {};

        // --- BRANCH FOR TEST SCHEDULE ---
        if (mainCategory === 'exam' && subCategory === 'test') {
            const schedule = {};
            $('.week-card').each(function() {
                const weekNum = $(this).data('week');
                const weekExams = [];
                $(this).find('.exam-row').each(function() {
                    const row = $(this);
                    weekExams.push({
                        day: row.find('select[name*="[day]"]').val(),
                        subject_id: row.find('select[name*="[subject_id]"]').val(),
                        teacher_id: row.find('select[name*="[subject_id]"] option:selected').data('teacher-id'),
                        supervisor_ids: row.find('select[name*="[supervisor_ids]"]').val(), // Multi-select array
                        start: row.find('input[name*="[start]"]').val(),
                        end: row.find('input[name*="[end]"]').val()
                    });
                });
                if (weekExams.length > 0) {
                    schedule[`week_${weekNum}`] = weekExams;
                }
            });

            requestData = {
                exam_category_select: 'test',
                test_type: $('#test_type_select').val(),
                test_scope: $('#test_scope').val(),
                test_class_id: $('#test_class_id').val(),
                test_subclass_id: $('#test_subclass_id').val(),
                test_exam_id: $('#test_exam_id').val(),
                start_date: $('#test_start_date').val(),
                schedule: schedule
            };
        } 
        else if (timetableType === 'class_specific') {
            // Class specific - simple form data
            requestData = {
                examID: $('#examID').val(),
                subclassID: $('#subclassID').val(),
                exam_date: $('#exam_date').val(),
                start_time: $('#start_time').val(),
                end_time: $('#end_time').val(),
                teacherID: $('#teacherID').val(),
                timetable_type: timetableType,
                class_subjectID: $('#class_subjectID').val(),
                notes: $('#notes').val()
            };
        } 
        else if (mainCategory === 'class') {
           // If we are in editing mode, trigger the update button click
           if (isEditingMode) {
               $('#updateTimetableBtn').click();
               return;
           }
           // Otherwise, trigger the save all button click
           $('#saveAllTimetablesBtn').click();
           return;
        }
        else {
            // School wide - check creation method
            const creationMethod = $('#creation_method').val();
            const supervisorMethod = $('#supervisor_assignment_method').val();
            const examStartDate = $('#exam_start_date').val();
            const examEndDate = $('#exam_end_date').val();

            if (!examStartDate || !examEndDate) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Please select exam start and end dates.',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
                return;
            }

            if (creationMethod === 'automatic') {
                // Automatic generation - send settings
                requestData = {
                    examID: $('#examID').val(),
                    timetable_type: timetableType,
                    creation_method: 'automatic',
                    exam_start_date: examStartDate,
                    exam_end_date: examEndDate,
                    exam_duration: $('#exam_duration').val() || 120,
                    daily_start_time: $('#daily_start_time').val() || '08:00',
                    daily_end_time: $('#daily_end_time').val() || '12:00',
                    max_exams_per_day: $('#max_exams_per_day').val() || 2,
                    break_start_time: $('#break_start_time').val() || null,
                    break_duration: $('#break_duration').val() || 15,
                    supervisor_assignment_method: supervisorMethod,
                    notes: $('#notes').val(),
                    include_weekends: $('#include_weekends_exam').is(':checked'),
                    check_saturday: $('#check_saturday').is(':checked'),
                    check_sunday: $('#check_sunday').is(':checked')
                };
            } else {
                // Custom/manual entry - collect days with subjects
                const days = [];
                $('.day-card').each(function() {
                const dayCard = $(this);
                const date = dayCard.data('date');
                const day = dayCard.data('day');
                const subjects = [];

                // Collect subjects for this day and check for duplicates
                const seenSubjectsForDay = {}; // Track seen subjects to avoid duplicates
                dayCard.find('.subject-row').each(function() {
                    const subjectID = $(this).find('.day-subject').val();
                    const startTime = $(this).find('.day-start-time').val();
                    const endTime = $(this).find('.day-end-time').val();

                    if (subjectID && startTime && endTime) {
                        // Validate end time is after start time
                        if (startTime >= endTime) {
                            Swal.fire({
                                title: 'Error!',
                                text: `End time must be after start time for ${day}.`,
                                icon: 'error',
                                confirmButtonColor: '#940000'
                            });
                            return false;
                        }

                        // Create unique key for this subject/time combination
                        const subjectKey = `${subjectID}_${startTime}_${endTime}`;
                        
                        // Check if this subject/time combination already exists for this day
                        if (!seenSubjectsForDay[subjectKey]) {
                            seenSubjectsForDay[subjectKey] = true;
                            subjects.push({
                                subjectID: subjectID,
                                start_time: startTime,
                                end_time: endTime
                            });
                        }
                    }
                });

                if (subjects.length > 0) {
                    days.push({
                        date: date,
                        day: day,
                        subjects: subjects
                    });
                }
            });

                if (days.length === 0) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Please add at least one subject to at least one day.',
                        icon: 'error',
                        confirmButtonColor: '#940000'
                    });
                    return;
                }

                requestData = {
                    examID: $('#examID').val(),
                    timetable_type: timetableType,
                    creation_method: 'custom',
                    days: days,
                    supervisor_assignment_method: supervisorMethod,
                    notes: $('#notes').val()
                };
            }
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Show progress bar
        const submitBtn = $('#createTimetableForm button[type="submit"]');
        const originalBtnText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Creating Timetable...');
        
        // Add progress bar to modal
        if ($('#timetableProgressBar').length === 0) {
            $('#createTimetableModal .modal-body').prepend(`
                <div id="timetableProgressBar" class="progress mb-3" style="display: none;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%">
                        Creating Timetable...
                    </div>
                </div>
            `);
        }
        $('#timetableProgressBar').show();

        $.ajax({
            url: '/store_exam_timetable',
            method: 'POST',
            data: JSON.stringify(requestData),
            contentType: 'application/json',
            success: function(response) {
                $('#timetableProgressBar').hide();
                submitBtn.prop('disabled', false).html(originalBtnText);
                clearTimetableDraft();
                $('#createTimetableModal').modal('hide');
                Swal.fire({
                    title: 'Success!',
                    text: response.message || 'Timetable created successfully',
                    icon: 'success',
                    confirmButtonColor: '#940000'
                }).then(() => {
                    $('#createTimetableForm')[0].reset();
                    $('.class-checkbox').prop('checked', false);
                    updateClassesTeachersList();
                    // Reload timetable if viewing
                    const examID = $('#view_exam_select').val();
                    const viewType = $('#view_type_select').val();
                    const classID = $('#view_class_select').val();
                    if (examID) {
                        loadExamTimetable(examID, viewType, classID);
                    }
                });
            },
            error: function(xhr) {
                $('#timetableProgressBar').hide();
                submitBtn.prop('disabled', false).html(originalBtnText);
                console.error('Error creating timetable:', xhr);
                let errorMessage = '';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    let errorHtml = '<ul class="mb-0">';
                    for (let field in errors) {
                        if (Array.isArray(errors[field])) {
                            errors[field].forEach(function(msg) {
                                errorHtml += '<li>' + msg + '</li>';
                            });
                        } else {
                            errorHtml += '<li>' + errors[field] + '</li>';
                        }
                    }
                    errorHtml += '</ul>';
                    errorMessage = errorHtml;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                } else {
                    errorMessage = 'Failed to create timetable. Please try again.';
                    if (xhr.status === 0) {
                        errorMessage += ' (Network error - please check your connection)';
                    } else if (xhr.status === 500) {
                        errorMessage += ' (Server error - please check the logs)';
                    }
                }
                
                // Show error in both the form and as an alert
                $('#timetableFormErrors').html(errorMessage).show();
                
                // Also show in SweetAlert for better visibility
                Swal.fire({
                    title: 'Error!',
                    html: errorMessage,
                    icon: 'error',
                    confirmButtonColor: '#940000',
                    width: '600px'
                });
                
                setTimeout(function() {
                    $('#timetableFormErrors').hide();
                }, 15000);
            }
        });
    });

    // Delete timetable
    $(document).on('click', '.delete-timetable-btn', function() {
        const timetableID = $(this).data('timetable-id');

        Swal.fire({
            title: 'Delete Timetable?',
            text: 'Are you sure you want to delete this timetable entry?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/delete_exam_timetable/' + timetableID,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message || 'Timetable deleted successfully',
                            icon: 'success',
                            confirmButtonColor: '#940000'
                        }).then(() => {
                            // Reload timetable
                            const examID = $('#view_exam_select').val();
                            const viewType = $('#view_type_select').val();
                            const classID = $('#view_class_select').val();
                            if (examID) {
                                loadExamTimetable(examID, viewType, classID);
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON?.error || 'Failed to delete timetable',
                            icon: 'error',
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            }
        });
    });

    // Delete all timetable for an exam
    $(document).on('click', '#deleteAllTimetableBtn', function() {
        const examID = $(this).data('exam-id');

        Swal.fire({
            title: '⚠️ Delete ALL Timetable?',
            html: `
                <div class="text-start">
                    <p class="text-danger fw-bold mb-3">This will permanently delete:</p>
                    <ul class="text-start">
                        <li>✘ ALL School-Wide timetable entries</li>
                        <li>✘ ALL Class-Specific timetable entries</li>
                        <li>✘ ALL assigned supervising teachers</li>
                        <li>✘ ALL hall supervisor assignments</li>
                    </ul>
                    <p class="text-warning fw-bold mt-3">⚠️ This action CANNOT be undone!</p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, DELETE EVERYTHING!',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn-lg',
                cancelButton: 'btn-lg'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/delete_all_exam_timetable/' + examID,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message || 'All timetable entries deleted successfully',
                            icon: 'success',
                            confirmButtonColor: '#940000'
                        }).then(() => {
                            // Reload timetable
                            const viewType = $('#view_type_select').val();
                            const classID = $('#view_class_select').val();
                            if (examID) {
                                loadExamTimetable(examID, viewType, classID);
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON?.error || 'Failed to delete all timetable entries',
                            icon: 'error',
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            }
        });
    });

    // View supervisors for school-wide timetable
    $(document).on('click', '.view-supervisors-btn', function() {
        const timetableID = $(this).data('timetable-id');
        const date = $(this).data('date');
        const examID = $('#view_exam_select').val(); // Get examID from the view select
        
        // Make AJAX call to get supervisors for all subjects on this date
        $.ajax({
            url: '/get_exam_supervisors',
            method: 'GET',
            data: {
                date: date,
                examID: examID // Pass examID to get all subjects for this date
            },
            success: function(response) {
                if (response.success) {
                    let supervisorHtml = '';
                    
                    // Display date information if available
                    if (response.date) {
                        const displayDate = new Date(response.date);
                        const day = String(displayDate.getDate()).padStart(2, '0');
                        const month = String(displayDate.getMonth() + 1).padStart(2, '0');
                        const year = displayDate.getFullYear();
                        const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                        const dayName = dayNames[displayDate.getDay()];
                        
                        supervisorHtml += '<div class="alert alert-info mb-3">';
                        supervisorHtml += `<strong><i class="bi bi-calendar"></i> Date:</strong> ${dayName}, ${day}/${month}/${year}`;
                        supervisorHtml += '</div>';
                    }
                    
                    if (response.supervisors && response.supervisors.length > 0) {
                        // Display by subject and halls
                        response.supervisors.forEach(function(subject) {
                            // Format time display
                            const startTime = subject.start_time || 'N/A';
                            const endTime = subject.end_time || 'N/A';
                            let timeDisplay = 'N/A';
                            if (startTime !== 'N/A' && endTime !== 'N/A') {
                                // Extract time part if it's a full datetime string
                                const start = startTime.toString().substring(0, 5);
                                const end = endTime.toString().substring(0, 5);
                                timeDisplay = start + ' - ' + end;
                            }
                            
                            supervisorHtml += `<div class="card mb-3">`;
                            supervisorHtml += `<div class="card-header bg-primary-custom text-white">`;
                            supervisorHtml += `<h6 class="mb-0"><i class="bi bi-book"></i> ${subject.subject_name} (${timeDisplay})</h6>`;
                            supervisorHtml += `</div>`;
                            supervisorHtml += `<div class="card-body">`;
                            
                            if (subject.halls && subject.halls.length > 0) {
                                subject.halls.forEach(function(hall) {
                                    supervisorHtml += `<div class="mb-3 pb-2 border-bottom">`;
                                    supervisorHtml += `<strong><i class="bi bi-door-open"></i> ${hall.hall_name}</strong>`;
                                    supervisorHtml += ` <span class="badge bg-secondary">${hall.class_name}</span>`;
                                    supervisorHtml += ` <small class="text-muted">Capacity: ${hall.capacity}, Gender: ${hall.gender_allowed}</small>`;
                                    
                                    if (hall.supervisors && hall.supervisors.length > 0) {
                                        supervisorHtml += `<ul class="mt-2">`;
                                        hall.supervisors.forEach(function(teacher) {
                                            supervisorHtml += `<li>${teacher.teacher_name}`;
                                            if (teacher.teacher_phone) {
                                                supervisorHtml += ` <small class="text-muted">(${teacher.teacher_phone})</small>`;
                                            }
                                            supervisorHtml += `</li>`;
                                        });
                                        supervisorHtml += `</ul>`;
                                    } else {
                                        supervisorHtml += `<p class="text-muted mt-2">No supervisors assigned</p>`;
                                    }
                                    
                                    supervisorHtml += `</div>`;
                                });
                            } else {
                                supervisorHtml += `<p class="text-muted">No halls assigned for this subject</p>`;
                            }
                            
                            supervisorHtml += `</div></div>`;
                        });
                        
                        supervisorHtml += '';
                        
                        // Store data for editing
                        window.supervisorData = {
                            supervisors: response.supervisors,
                            all_teachers: response.all_teachers || [],
                            all_subclasses: response.all_subclasses || []
                        };
                    } else {
                        supervisorHtml += '<div class="alert alert-info">No supervising teachers assigned yet for this date.</div>';
                    }

                    Swal.fire({
                        title: 'Supervising Teachers',
                        html: supervisorHtml,
                        width: '800px',
                        confirmButtonColor: '#940000',
                        didOpen: function() {
                            // Attach edit button handlers
                            $('.edit-supervisor-btn').on('click', function() {
                                const superviseID = $(this).data('supervise-id');
                                const currentTeacherID = $(this).data('teacher-id');
                                const currentSubclassID = $(this).data('subclass-id');
                                
                                showEditSupervisorModal(superviseID, currentTeacherID, currentSubclassID);
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'No Supervisors',
                        text: 'No supervising teachers assigned yet.',
                        icon: 'info',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.error || 'Failed to load supervising teachers.',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        });
    });

    // Show edit supervisor modal
    function showEditSupervisorModal(superviseID, currentTeacherID, currentSubclassID) {
        const data = window.supervisorData;
        if (!data) {
            Swal.fire({
                title: 'Error!',
                text: 'Data not available. Please refresh and try again.',
                icon: 'error',
                confirmButtonColor: '#940000'
            });
            return;
        }

        // Build teacher options
        let teacherOptions = '';
        data.all_teachers.forEach(function(teacher) {
            const selected = teacher.id == currentTeacherID ? 'selected' : '';
            teacherOptions += `<option value="${teacher.id}" ${selected}>${teacher.name}${teacher.employee_number ? ' (' + teacher.employee_number + ')' : ''}</option>`;
        });

        // Build subclass options - show only subclass name
        let subclassOptions = '';
        data.all_subclasses.forEach(function(subclass) {
            const selected = subclass.subclassID == currentSubclassID ? 'selected' : '';
            subclassOptions += `<option value="${subclass.subclassID}" ${selected}>${subclass.subclass_name}</option>`;
        });

        Swal.fire({
            title: 'Edit Supervising Teacher',
            html: `
                <form id="editSupervisorForm">
                    <div class="form-group">
                        <label>Teacher <span class="text-danger">*</span></label>
                        <select class="form-control" id="edit_teacher_id" required>
                            ${teacherOptions}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Class <span class="text-danger">*</span></label>
                        <select class="form-control" id="edit_subclass_id" required>
                            ${subclassOptions}
                        </select>
                    </div>
                </form>
            `,
            width: '600px',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Update',
            cancelButtonText: 'Cancel',
            preConfirm: function() {
                const teacherID = $('#edit_teacher_id').val();
                const subclassID = $('#edit_subclass_id').val();
                
                if (!teacherID || !subclassID) {
                    Swal.showValidationMessage('Please select both teacher and class');
                    return false;
                }
                
                return {
                    exam_supervise_teacherID: superviseID,
                    teacherID: teacherID,
                    subclassID: subclassID
                };
            }
        }).then(function(result) {
            if (result.isConfirmed && result.value) {
                // Update supervisor
                $.ajax({
                    url: '/update_supervise_teacher',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: result.value,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Supervising teacher updated successfully',
                                icon: 'success',
                                confirmButtonColor: '#940000'
                            }).then(function() {
                                // Reload supervisors
                                $('.view-supervisors-btn').first().click();
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON?.error || 'Failed to update supervising teacher',
                            icon: 'error',
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            }
        });
    }

    // Edit timetable (placeholder for now)
    $(document).on('click', '.edit-timetable-btn', function() {
        const date = $(this).data('date');
        Swal.fire({
            title: 'Edit Timetable',
            text: 'Edit functionality will be implemented soon.',
            icon: 'info',
            confirmButtonColor: '#940000'
        });
    });

    // Reset form when modal is closed
    $('#createTimetableModal').on('hidden.bs.modal.ttDraftKeep', function() {
        // Second close handler: avoid wiping draft. First handler already saved it.
        if (getTimetableDraft()) {
            return;
        }
        $('#createTimetableForm')[0].reset();
        $('#timetableFormErrors').hide();
        $('#class_subjectID').html('<option value="">Select Class First</option>');
        $('#days_timetable').html('');
        $('#days_info').hide();
        $('#timetable_type').val('class_specific');
        $('#class_specific_fields').show();
        $('#school_wide_fields').hide();
    });

    // View hall supervisors for a specific subject
    $(document).on('click', '.view-subject-supervisors-btn', function() {
        const timetableID = $(this).data('timetable-id');
        const subjectName = $(this).data('subject-name');
        const startTime = $(this).data('start-time');
        const endTime = $(this).data('end-time');
        
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Fetching hall supervisors',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Fetch supervisors for this specific timetable entry
        $.ajax({
            url: '/get_subject_hall_supervisors',
            method: 'GET',
            data: {
                exam_timetableID: timetableID
            },
            success: function(response) {
                Swal.close();
                
                if (response.success && response.supervisors && response.supervisors.length > 0) {
                    // Display in modal
                    let html = `
                        <div class="modal fade sx-tt-modal" id="subjectSupervisorModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
                                <div class="modal-content">
                                    <div class="modal-header bg-info text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-people"></i> Hall Supervisors
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="alert alert-info">
                                            <strong>Subject:</strong> ${subjectName}<br>
                                            <strong>Time:</strong> ${startTime} - ${endTime}
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Teacher Name</th>
                                                        <th>Hall Number</th>
                                                        <th>Class</th>
                                                        <th>Gender</th>
                                                        <th>Capacity</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                    `;
                    
                    response.supervisors.forEach(function(supervisor, index) {
                        const teacherName = supervisor.teacher ? 
                            `${supervisor.teacher.first_name} ${supervisor.teacher.last_name}` : 'N/A';
                        const hallName = supervisor.exam_hall ? supervisor.exam_hall.hall_name : 'N/A';
                        const className = supervisor.exam_hall && supervisor.exam_hall.class ? 
                            supervisor.exam_hall.class.class_name : 'N/A';
                        
                        // Safe gender handling
                        let gender = 'N/A';
                        if (supervisor.exam_hall && supervisor.exam_hall.gender_allowed) {
                            if (supervisor.exam_hall.gender_allowed === 'both') {
                                gender = 'Mixed';
                            } else {
                                gender = supervisor.exam_hall.gender_allowed.charAt(0).toUpperCase() + supervisor.exam_hall.gender_allowed.slice(1);
                            }
                        }
                        
                        const capacity = supervisor.exam_hall ? supervisor.exam_hall.capacity : 'N/A';
                        
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td><strong>${teacherName}</strong></td>
                                <td>${hallName}</td>
                                <td>${className}</td>
                                <td>${gender}</td>
                                <td>${capacity} students</td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-hall-supervisor-btn" 
                                        data-supervisor-id="${supervisor.exam_hall_supervisorID}"
                                        data-teacher-id="${supervisor.teacherID}"
                                        data-hall-id="${supervisor.exam_hallID}">
                                        <i class="bi bi-pencil"></i> Change
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                    
                    html += `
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
                    `;
                    
                    // Remove any existing modal
                    $('#subjectSupervisorModal').remove();
                    
                    // Append and show modal
                    $('body').append(html);
                    $('#subjectSupervisorModal').modal('show');
                    
                    // Clean up on close
                    $('#subjectSupervisorModal').on('hidden.bs.modal', function() {
                        $(this).remove();
                    });
                } else {
                    Swal.fire({
                        title: 'No Supervisors',
                        text: 'No hall supervisors have been assigned for this subject yet.',
                        icon: 'info',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: xhr.responseJSON?.error || 'Failed to load hall supervisors',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        });
    });

    // Edit Hall Supervisor
    $(document).on('click', '.edit-hall-supervisor-btn', function() {
        const supervisorID = $(this).data('supervisor-id');
        const currentTeacherID = $(this).data('teacher-id');
        const hallID = $(this).data('hall-id');
        
        // Show loading
        Swal.fire({
            title: 'Loading...',
            text: 'Fetching available teachers',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Get list of teachers with supervise_exams permission
        $.ajax({
            url: '/get_supervise_teachers',
            method: 'GET',
            success: function(response) {
                if (response.success && response.teachers && response.teachers.length > 0) {
                    // Build teacher options
                    let teacherOptions = '';
                    response.teachers.forEach(function(teacher) {
                        const selected = teacher.id == currentTeacherID ? 'selected' : '';
                        teacherOptions += `<option value="${teacher.id}" ${selected}>${teacher.first_name} ${teacher.last_name}</option>`;
                    });
                    
                    Swal.fire({
                        title: 'Change Supervisor',
                        html: `
                            <div class="text-left">
                                <div class="form-group">
                                    <label><strong>Select New Supervising Teacher:</strong></label>
                                    <select id="new_teacher_id" class="form-control">
                                        ${teacherOptions}
                                    </select>
                                </div>
                                <div class="alert alert-info mt-3">
                                    <small><i class="bi bi-info-circle"></i> Select any active teacher to supervise this hall.</small>
                                </div>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonColor: '#940000',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Change Teacher',
                        cancelButtonText: 'Cancel',
                        preConfirm: () => {
                            const newTeacherID = $('#new_teacher_id').val();
                            
                            if (!newTeacherID) {
                                Swal.showValidationMessage('Please select a teacher');
                                return false;
                            }
                            
                            if (newTeacherID == currentTeacherID) {
                                Swal.showValidationMessage('Please select a different teacher');
                                return false;
                            }
                            
                            return { teacherID: newTeacherID };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Update supervisor
                            $.ajax({
                                url: `/update_hall_supervisor/${supervisorID}`,
                                method: 'PUT',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: JSON.stringify({
                                    teacher_id: result.value.teacherID
                                }),
                                contentType: 'application/json',
                                success: function(response) {
                                    Swal.fire({
                                        title: 'Updated!',
                                        text: 'Supervisor changed successfully',
                                        icon: 'success',
                                        confirmButtonColor: '#940000'
                                    }).then(() => {
                                        // Close and reopen the supervisors modal to refresh data
                                        $('#subjectSupervisorModal').modal('hide');
                                        
                                        // Re-trigger the view supervisors button
                                        setTimeout(function() {
                                            $(`[data-timetable-id="${response.exam_timetableID}"]`).first().trigger('click');
                                        }, 300);
                                    });
                                },
                                error: function(xhr) {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: xhr.responseJSON?.error || 'Failed to update supervisor',
                                        icon: 'error',
                                        confirmButtonColor: '#940000'
                                    });
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'No Teachers Available',
                        text: 'No active teachers found in your school.',
                        icon: 'warning',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to load teachers',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        });
    });

    // Edit Subject Timetable (Time/Subject)
    $(document).on('click', '.edit-subject-timetable-btn', function() {
        const timetableID = $(this).data('timetable-id');
        const subjectID = $(this).data('subject-id');
        const subjectName = $(this).data('subject-name');
        const startTime = $(this).data('start-time');
        const endTime = $(this).data('end-time');
        const date = $(this).data('date');
        
        Swal.fire({
            title: 'Edit Subject Time',
            html: `
                <div class="text-left">
                    <p><strong>Subject:</strong> ${subjectName}</p>
                    <p><strong>Date:</strong> ${date}</p>
                    <div class="form-group mt-3">
                        <label>Start Time</label>
                        <input type="time" id="edit_start_time" class="form-control" value="${startTime}">
                    </div>
                    <div class="form-group">
                        <label>End Time</label>
                        <input type="time" id="edit_end_time" class="form-control" value="${endTime}">
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Save Changes',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const newStartTime = $('#edit_start_time').val();
                const newEndTime = $('#edit_end_time').val();
                
                if (!newStartTime || !newEndTime) {
                    Swal.showValidationMessage('Please enter both start and end times');
                    return false;
                }
                
                if (newStartTime >= newEndTime) {
                    Swal.showValidationMessage('End time must be after start time');
                    return false;
                }
                
                return { startTime: newStartTime, endTime: newEndTime };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Update timetable
                $.ajax({
                    url: `/update_exam_timetable_time/${timetableID}`,
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: JSON.stringify({
                        start_time: result.value.startTime,
                        end_time: result.value.endTime
                    }),
                    contentType: 'application/json',
                    success: function(response) {
                        Swal.fire({
                            title: 'Updated!',
                            text: 'Subject time updated successfully',
                            icon: 'success',
                            confirmButtonColor: '#940000'
                        }).then(() => {
                            // Reload timetable
                            const examID = $('#view_exam_select').val();
                            const viewType = $('#view_type_select').val();
                            const classID = $('#view_class_select').val();
                            if (examID) {
                                loadExamTimetable(examID, viewType, classID);
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON?.error || 'Failed to update time',
                            icon: 'error',
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            }
        });
    });

    // Delete Subject from Timetable
    $(document).on('click', '.delete-subject-timetable-btn', function() {
        const timetableID = $(this).data('timetable-id');
        const subjectName = $(this).data('subject-name');
        
        Swal.fire({
            title: 'Delete Subject?',
            text: `Are you sure you want to delete "${subjectName}" from the timetable?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/delete_exam_timetable/${timetableID}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Subject deleted from timetable successfully',
                            icon: 'success',
                            confirmButtonColor: '#940000'
                        }).then(() => {
                            // Reload timetable
                            const examID = $('#view_exam_select').val();
                            const viewType = $('#view_type_select').val();
                            const classID = $('#view_class_select').val();
                            if (examID) {
                                loadExamTimetable(examID, viewType, classID);
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON?.error || 'Failed to delete subject',
                            icon: 'error',
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            }
        });
    });

    // ============================================
    // SHUFFLE TIMETABLE - Random Redistribution
    // ============================================
    let shuffleInProgress = false;

    $(document).on('click', '#shuffleTimetableBtn', function() {
        if (shuffleInProgress) {
            Swal.fire({
                title: 'Shuffle in Progress',
                text: 'Please wait for the current shuffle operation to complete',
                icon: 'warning',
                confirmButtonColor: '#940000'
            });
            return;
        }

        const examID = $(this).data('exam-id');
        
        if (!examID) {
            Swal.fire({
                title: 'Error!',
                text: 'Exam ID not found. Please reload the page and try again.',
                icon: 'error',
                confirmButtonColor: '#940000'
            });
            return;
        }
        
        Swal.fire({
            title: 'Shuffle Timetable?',
            html: `
                <p>This will <strong>randomly redistribute</strong> all subjects across different dates and times.</p>
                <p><strong>⚠️ Hall Supervisors will remain assigned to their subjects.</strong></p>
                <p>Are you sure you want to shuffle the entire timetable?</p>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Shuffle It!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                shuffleInProgress = true;
                const shuffleBtn = $('#shuffleTimetableBtn');
                shuffleBtn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spinner-border spinner-border-sm"></i> Shuffling...');

                $.ajax({
                    url: '/shuffle_exam_timetable/' + examID,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        shuffleInProgress = false;
                        shuffleBtn.prop('disabled', false).html('<i class="bi bi-shuffle"></i> Shuffle Timetable');
                        
                        Swal.fire({
                            title: 'Shuffled Successfully!',
                            text: response.message || 'Timetable has been shuffled successfully',
                            icon: 'success',
                            confirmButtonColor: '#940000'
                        }).then(() => {
                            // Reload timetable
                            const viewType = $('#view_type_select').val();
                            const classID = $('#view_class_select').val();
                            loadExamTimetable(examID, viewType, classID);
                        });
                    },
                    error: function(xhr) {
                        shuffleInProgress = false;
                        shuffleBtn.prop('disabled', false).html('<i class="bi bi-shuffle"></i> Shuffle Timetable');
                        
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON?.error || 'Failed to shuffle timetable',
                            icon: 'error',
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            }
        });
    });

    // ============================================
    // SWAP SUBJECTS - Manual Exchange
    // ============================================
    let firstSelectedSubject = null;

    $(document).on('click', '.swap-subject-btn', function() {
        const timetableID = $(this).data('timetable-id');
        const subjectName = $(this).data('subject-name');
        const date = $(this).data('date');
        const startTime = $(this).data('start-time');
        const endTime = $(this).data('end-time');

        const subjectInfo = {
            timetableID: timetableID,
            subjectName: subjectName,
            date: date,
            startTime: startTime,
            endTime: endTime
        };

        // First click: Select first subject
        if (firstSelectedSubject === null) {
            firstSelectedSubject = subjectInfo;
            
            // Highlight selected subject row
            $('.swap-subject-btn').removeClass('btn-success').addClass('btn-info').html('<i class="bi bi-arrow-left-right"></i> Swap');
            $(this).removeClass('btn-info').addClass('btn-success').html('<i class="bi bi-check2"></i> Selected');
            
            Swal.fire({
                title: 'First Subject Selected',
                html: `
                    <p><strong>${subjectName}</strong></p>
                    <p>📅 ${date} | ⏰ ${startTime} - ${endTime}</p>
                    <p class="text-info mt-3">Now select the <strong>second subject</strong> to swap with.</p>
                `,
                icon: 'info',
                confirmButtonColor: '#940000',
                confirmButtonText: 'OK',
                showCancelButton: true,
                cancelButtonText: 'Cancel Selection'
            }).then((result) => {
                if (!result.isConfirmed) {
                    // User canceled - reset selection
                    firstSelectedSubject = null;
                    $('.swap-subject-btn').removeClass('btn-success').addClass('btn-info').html('<i class="bi bi-arrow-left-right"></i> Swap');
                }
            });
        } 
        // Second click: Perform swap
        else {
            // Prevent swapping with itself
            if (firstSelectedSubject.timetableID === timetableID) {
                Swal.fire({
                    title: 'Invalid Selection',
                    text: 'You cannot swap a subject with itself. Please select a different subject.',
                    icon: 'warning',
                    confirmButtonColor: '#940000'
                });
                return;
            }

            const secondSubject = subjectInfo;

            Swal.fire({
                title: 'Confirm Swap',
                html: `
                    <div class="text-start">
                        <h6 class="text-primary">Subject 1:</h6>
                        <p><strong>${firstSelectedSubject.subjectName}</strong><br>
                        📅 ${firstSelectedSubject.date} | ⏰ ${firstSelectedSubject.startTime} - ${firstSelectedSubject.endTime}</p>
                        
                        <h6 class="text-primary mt-3">Subject 2:</h6>
                        <p><strong>${secondSubject.subjectName}</strong><br>
                        📅 ${secondSubject.date} | ⏰ ${secondSubject.startTime} - ${secondSubject.endTime}</p>
                        
                        <hr>
                        
                        <h6 class="text-success">After Swap:</h6>
                        <p>📘 <strong>${firstSelectedSubject.subjectName}</strong> → ${secondSubject.date} ${secondSubject.startTime}-${secondSubject.endTime}</p>
                        <p>📗 <strong>${secondSubject.subjectName}</strong> → ${firstSelectedSubject.date} ${firstSelectedSubject.startTime}-${firstSelectedSubject.endTime}</p>
                        
                        <p class="text-muted mt-3"><small>⚠️ Hall supervisors will remain with their subjects.</small></p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Swap Them!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Perform swap via AJAX
                    $.ajax({
                        url: '/swap_exam_subjects',
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            timetable1_id: firstSelectedSubject.timetableID,
                            timetable2_id: secondSubject.timetableID
                        },
                        success: function(response) {
                            firstSelectedSubject = null;
                            $('.swap-subject-btn').removeClass('btn-success').addClass('btn-info').html('<i class="bi bi-arrow-left-right"></i> Swap');
                            
                            Swal.fire({
                                title: 'Swapped Successfully!',
                                text: response.message || 'Subjects have been swapped successfully',
                                icon: 'success',
                                confirmButtonColor: '#940000'
                            }).then(() => {
                                // Reload timetable
                                const examID = $('#view_exam_select').val();
                                const viewType = $('#view_type_select').val();
                                const classID = $('#view_class_select').val();
                                if (examID) {
                                    loadExamTimetable(examID, viewType, classID);
                                }
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: 'Error!',
                                text: xhr.responseJSON?.error || 'Failed to swap subjects',
                                icon: 'error',
                                confirmButtonColor: '#940000'
                            });
                        }
                    });
                } else {
                    // Reset selection
                    firstSelectedSubject = null;
                    $('.swap-subject-btn').removeClass('btn-success').addClass('btn-info').html('<i class="bi bi-arrow-left-right"></i> Swap');
                }
            });
        }
    });
    });
})(window.jQuery);
</script>
@endpush
