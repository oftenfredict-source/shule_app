@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Pending Students - ShuleXpert')
@section('page_title', 'Pending Students')
@section('page_breadcrumb', 'Pending Students')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .sx-ps-page,
    .sx-ps-page .card,
    .sx-ps-page .btn,
    .sx-ps-page .form-control,
    .sx-ps-page .form-select,
    .sx-ps-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-ps-page,
    .sx-ps-page .section-title,
    .sx-ps-page .form-label,
    .sx-ps-page .form-control,
    .sx-ps-page .form-select,
    .sx-ps-page .card-body,
    .sx-ps-page .table,
    .sx-ps-page .table th,
    .sx-ps-page .table td,
    .sx-ps-page small,
    .sx-ps-page .text-muted,
    .sx-ps-page p,
    .sx-ps-page label,
    .sx-ps-page strong,
    .sx-ps-page li {
        color: #000 !important;
    }
    .sx-ps-page .text-danger { color: #dc3545 !important; }
    .sx-ps-page .btn,
    .sx-ps-page .form-control,
    .sx-ps-page .form-select,
    .sx-ps-page .modal-content { border-radius: 0 !important; }
    .sx-ps-page .section-title {
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 0;
    }
    .sx-ps-page .form-label {
        font-size: 0.84rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
    }
    .sx-ps-page .form-control,
    .sx-ps-page .form-select {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
        background: #fff;
    }
    .sx-ps-page .form-control:focus,
    .sx-ps-page .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.2);
    }
    .sx-ps-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .sx-ps-panel .card-body { padding: 1rem 1.15rem 1.25rem; }
    .student-stat-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.95rem 1rem;
        height: 100%;
    }
    .student-stat-card .stat-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #000 !important;
        margin-bottom: 0.25rem;
    }
    .student-stat-card .stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #940000 !important;
        margin: 0;
        line-height: 1.2;
    }
    .sx-ps-info {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-left: 4px solid #940000;
        padding: 0.85rem 1rem;
        font-size: 0.9rem;
        color: #000;
    }
    .sx-ps-list-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.95rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-ps-list-meta {
        font-size: 0.84rem;
        color: #000 !important;
    }
    .sx-ps-page #pendingTable {
        width: 100% !important;
        table-layout: auto;
        border-color: #f0e4e4;
        margin-bottom: 0;
    }
    .sx-ps-page #pendingTable thead th {
        background: #fff5f5 !important;
        color: #000 !important;
        border-color: #f0dada !important;
        border-bottom: 2px solid #f0dada !important;
        font-weight: 800;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap;
        padding: 0.75rem 0.85rem;
        position: sticky;
        top: 0;
        z-index: 2;
    }
    .sx-ps-page #pendingTable tbody td {
        vertical-align: middle;
        color: #000 !important;
        border-color: #f0e4e4 !important;
        padding: 0.9rem 0.85rem;
        background: #fff;
    }
    .sx-ps-page #pendingTable tbody tr:nth-child(even) td {
        background: #fcfcfc;
    }
    .sx-ps-page #pendingTable tbody tr:hover td {
        background: #fff8f8;
    }
    .sx-ps-page #pendingTable th.sx-ps-col-name,
    .sx-ps-page #pendingTable td.sx-ps-col-name {
        width: 22%;
        min-width: 220px;
        white-space: normal;
    }
    .sx-ps-name-main {
        font-weight: 800;
        color: #000 !important;
        line-height: 1.35;
        white-space: normal;
        word-break: break-word;
    }
    .sx-ps-name-sub {
        font-size: 0.78rem;
        color: #000 !important;
        margin-top: 0.2rem;
        opacity: 0.75;
        white-space: normal;
    }
    .sx-ps-pay {
        font-weight: 800;
        color: #000 !important;
        white-space: nowrap;
    }
    .sx-ps-pay-meta {
        font-size: 0.75rem;
        color: #000 !important;
        opacity: 0.75;
    }
    .btn-primary-custom {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .btn-primary-custom:hover {
        background: #b30000 !important;
        border-color: #b30000 !important;
        color: #fff !important;
    }
    .sx-ps-page .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
    }
    .sx-ps-action-dropdown {
        position: relative;
        display: inline-block;
    }
    .sx-ps-action-toggle {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid #dee2e6;
        color: #940000 !important;
        font-size: 1.15rem;
        cursor: pointer;
        border-radius: 0;
        padding: 0;
    }
    .sx-ps-action-toggle:hover,
    .sx-ps-action-dropdown.show .sx-ps-action-toggle {
        background: #f5f5f5;
        border-color: #940000;
        color: #940000 !important;
    }
    .sx-ps-action-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 4px);
        min-width: 190px;
        background: #fff;
        border: 1px solid #dee2e6;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        z-index: 20;
        padding: 4px 0;
    }
    .sx-ps-action-dropdown.show .sx-ps-action-menu {
        display: block;
    }
    .sx-ps-action-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 10px 14px;
        border: 0;
        background: transparent;
        color: #000 !important;
        text-align: left;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        border-radius: 0;
    }
    .sx-ps-action-menu .dropdown-item:hover {
        background: #f5f5f5;
        color: #940000 !important;
    }
    .sx-ps-action-menu .dropdown-item i {
        color: #940000 !important;
        width: 16px;
        text-align: center;
    }
    .sx-ps-action-menu .dropdown-item.text-danger,
    .sx-ps-action-menu .dropdown-item.text-danger i {
        color: #dc3545 !important;
    }
    /* Status: solid bg so GXON white badge text stays visible */
    .sx-ps-page .sx-ps-badge,
    .sx-sa-content-wrap .sx-ps-page .sx-ps-badge.badge {
        display: inline-block !important;
        border-radius: 0 !important;
        font-weight: 800 !important;
        font-size: 0.74rem !important;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        padding: 0.4rem 0.65rem !important;
        border: 0 !important;
        line-height: 1.2 !important;
        white-space: nowrap;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-ps-page .sx-ps-badge-pending,
    .sx-sa-content-wrap .sx-ps-page .sx-ps-badge-pending {
        background: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-ps-page .sx-ps-badge-paid,
    .sx-sa-content-wrap .sx-ps-page .sx-ps-badge-paid {
        background: #0d6efd !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-ps-page .sx-ps-badge-paylater,
    .sx-sa-content-wrap .sx-ps-page .sx-ps-badge-paylater {
        background: #c47a00 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-pay-mode {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .sx-pay-mode-btn {
        border: 1px solid #e8d5d5;
        background: #fff;
        color: #444;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 0.65rem 0.5rem;
        cursor: pointer;
        font-family: inherit;
        line-height: 1.25;
        text-align: center;
    }
    .sx-pay-mode-btn.is-active {
        background: #940000;
        border-color: #940000;
        color: #fff;
    }
    .sx-pay-mode-btn small {
        display: block;
        font-weight: 500;
        opacity: 0.85;
        margin-top: 0.15rem;
        font-size: 0.72rem;
    }
    .sx-ps-action-menu .dropdown-item.is-enroll-locked {
        opacity: 0.45;
        cursor: not-allowed;
        color: #888 !important;
    }
    #openBatchConfirmBtn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }
    .sx-ps-page .sx-ps-badge-enrolled,
    .sx-sa-content-wrap .sx-ps-page .sx-ps-badge-enrolled {
        background: #198754 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-ps-page .sx-ps-badge-other,
    .sx-sa-content-wrap .sx-ps-page .sx-ps-badge-other {
        background: #6c757d !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-ps-empty {
        text-align: center;
        padding: 2.5rem 1rem;
        color: #000 !important;
    }
    .sx-ps-empty i {
        font-size: 2rem;
        color: #940000 !important;
        display: block;
        margin-bottom: 0.65rem;
    }

    /* Standard premium modals */
    #pendingModal .modal-dialog,
    #importModal .modal-dialog,
    #paymentModal .modal-dialog,
    #confirmModal .modal-dialog {
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
        display: flex;
    }
    #pendingModal .modal-content,
    #importModal .modal-content,
    #paymentModal .modal-content,
    #confirmModal .modal-content {
        border: 0 !important;
        border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        font-family: "Century Gothic", Arial, sans-serif;
        color: #000 !important;
        max-height: calc(100vh - 2rem);
        display: flex !important;
        flex-direction: column;
        width: 100%;
        overflow: hidden;
    }
    /* Form wraps body+footer — keep footer always visible */
    #pendingModal form#pendingForm,
    #importModal form#importForm,
    #paymentModal form#paymentForm,
    #confirmModal form#confirmForm {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    #pendingModal .modal-body,
    #importModal .modal-body,
    #paymentModal .modal-body,
    #confirmModal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: none !important;
    }
    #pendingModal .modal-footer,
    #importModal .modal-footer,
    #paymentModal .modal-footer,
    #confirmModal .modal-footer {
        flex: 0 0 auto !important;
        position: relative;
        z-index: 6;
        background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    #pendingModal .modal-header,
    #importModal .modal-header,
    #paymentModal .modal-header,
    #confirmModal .modal-header {
        background: #fff !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    #pendingModal .sx-reg-kicker,
    #importModal .sx-reg-kicker,
    #paymentModal .sx-reg-kicker,
    #confirmModal .sx-reg-kicker {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.2rem;
    }
    #pendingModal .modal-title,
    #importModal .modal-title,
    #paymentModal .modal-title,
    #confirmModal .modal-title {
        color: #000 !important;
        font-weight: 700;
        font-size: 1.15rem;
        margin: 0;
    }
    #pendingModal .modal-title i,
    #importModal .modal-title i,
    #paymentModal .modal-title i,
    #confirmModal .modal-title i { color: #940000 !important; }
    #pendingModal .modal-body,
    #importModal .modal-body,
    #paymentModal .modal-body,
    #confirmModal .modal-body {
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    #pendingModal .modal-body,
    #pendingModal .modal-body label,
    #pendingModal .modal-body p,
    #pendingModal .modal-body .small,
    #pendingModal .modal-body .text-muted,
    #pendingModal .modal-body strong,
    #importModal .modal-body,
    #importModal .modal-body p,
    #importModal .modal-body .small,
    #importModal .modal-body .text-muted,
    #paymentModal .modal-body,
    #paymentModal .modal-body label,
    #paymentModal .modal-body p,
    #paymentModal .modal-body .small,
    #confirmModal .modal-body,
    #confirmModal .modal-body label,
    #confirmModal .modal-body p,
    #confirmModal .modal-body .small,
    #confirmModal .modal-body .text-muted {
        color: #000 !important;
    }
    #pendingModal,
    #importModal,
    #paymentModal,
    #confirmModal {
        z-index: 1080 !important;
        pointer-events: auto !important;
    }
    /* Keep SweetAlert above Bootstrap modals (1080) */
    .swal2-container {
        z-index: 20000 !important;
    }
    #pendingModal .modal-dialog,
    #importModal .modal-dialog,
    #paymentModal .modal-dialog,
    #confirmModal .modal-dialog,
    #pendingModal .modal-content,
    #importModal .modal-content,
    #paymentModal .modal-content,
    #confirmModal .modal-content {
        pointer-events: auto !important;
    }
    #pendingModal .alert,
    #importModal .alert,
    #paymentModal .alert,
    #confirmModal .alert {
        border-radius: 0 !important;
        background: #fff !important;
        border: 1px solid #f0e4e4 !important;
        border-left: 4px solid #940000 !important;
        color: #000 !important;
    }
    #pendingModal .btn-secondary,
    #importModal .btn-secondary,
    #paymentModal .btn-secondary,
    #confirmModal .btn-secondary {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
        border-radius: 0 !important;
    }
    #pendingModal .btn-close,
    #importModal .btn-close,
    #paymentModal .btn-close,
    #confirmModal .btn-close {
        background-image: none !important;
        opacity: 1;
    }
    #pendingModal .btn-close::before,
    #importModal .btn-close::before,
    #paymentModal .btn-close::before,
    #confirmModal .btn-close::before {
        content: "×";
        font-size: 1.75rem;
        line-height: 1;
        color: #940000;
        font-weight: 700;
    }
    #pendingModal .sx-ps-step-badge {
        border-radius: 0 !important;
        padding: 0.45rem 0.75rem;
        font-weight: 700;
        font-size: 0.82rem;
        background: #fff !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border: 1px solid #eee !important;
    }
    #pendingModal .sx-ps-step-badge.active {
        background: #fff5f5 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        border-color: #f0dada !important;
    }
    #pendingModal .sx-ps-section-title {
        color: #940000 !important;
        font-size: 0.82rem;
        font-weight: 800 !important;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-bottom: 1px solid #f0dada;
        padding-bottom: 0.55rem;
        margin-bottom: 1rem;
    }
    #pendingModal .form-label {
        font-size: 0.84rem;
        font-weight: 700;
        color: #000 !important;
    }
    #pendingModal .input-group-text {
        border-radius: 0 !important;
        background: #fff !important;
        border: 1px solid #ddd !important;
        font-weight: 700;
        color: #000 !important;
    }
    #pendingModal .form-control,
    #pendingModal .form-select {
        border-radius: 0 !important;
        border-color: #ddd !important;
        min-height: 40px;
        color: #000 !important;
        background: #fff !important;
    }
    #pendingModal textarea.form-control {
        min-height: 80px;
    }
    #pendingModal .form-control:focus,
    #pendingModal .form-select:focus {
        border-color: #940000 !important;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.2) !important;
    }
    #pendingModal .form-hint {
        font-size: 0.78rem;
        color: #000 !important;
        opacity: 0.75;
        margin-top: 0.25rem;
    }
</style>

<div class="sx-ps-page">
    <div class="sx-ps-panel mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="section-title mb-1"><i class="bi bi-person-plus-fill me-1"></i> Pending Student Registrations</div>
                <div class="small">Pre-register for upcoming year {{ $nextYearNumber ?? 'next' }}, record payment or Pay Later, then Enroll when that year becomes current.</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.pending_students.template') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-download"></i> Excel Template
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="openImportBtn">
                    <i class="bi bi-upload"></i> Import Excel
                </button>
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAddBtn">
                    <i class="bi bi-plus-lg"></i> Add Manually
                </button>
                <button type="button"
                    class="btn btn-primary-custom btn-sm"
                    id="openBatchConfirmBtn"
                    @if(empty($anyEnrollOpen))
                        disabled
                        title="Enroll opens when academic year becomes {{ $nextYearNumber ?? 'the next year' }}"
                    @endif>
                    <i class="bi bi-check2-all"></i> Enroll Selected
                </button>
            </div>
        </div>
    </div>

    <div class="sx-ps-info mb-3">
        <strong><i class="bi bi-info-circle"></i> Workflow:</strong>
        <strong>1. Pending</strong> → for upcoming year <strong>{{ $nextYearNumber ?? 'next' }}</strong>
        (current: {{ $currentYearNumber ?? '-' }}) &nbsp;|&nbsp;
        <strong>2. Payment</strong> → Paid / Pay Later &nbsp;|&nbsp;
        <strong>3. Enroll</strong> → opens when current year reaches the student's frozen target year (stays 2027 even after you set 2027 current; it will not jump to 2028).
        @if(empty($anyEnrollOpen))
            <br><span class="text-danger">Enroll is locked until current year &gt;= student target year.</span>
        @endif
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3 col-xl">
            <div class="student-stat-card">
                <span class="stat-label">Pending</span>
                <h4 class="stat-value">{{ $pendingCount }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl">
            <div class="student-stat-card">
                <span class="stat-label">Pay Later</span>
                <h4 class="stat-value">{{ $payLaterCount ?? 0 }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl">
            <div class="student-stat-card">
                <span class="stat-label">Paid</span>
                <h4 class="stat-value">{{ $paidCount ?? 0 }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl">
            <div class="student-stat-card">
                <span class="stat-label">Enrolled</span>
                <h4 class="stat-value">{{ $confirmedCount }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3 col-xl">
            <div class="student-stat-card">
                <span class="stat-label">Total Listed</span>
                <h4 class="stat-value">{{ $pending->count() }}</h4>
            </div>
        </div>
    </div>

    <div class="sx-ps-panel">
        <div class="card-body">
            <div class="sx-ps-list-toolbar">
                <div>
                    <div class="section-title"><i class="bi bi-list-ul me-1"></i> Prospective Students</div>
                    <div class="sx-ps-list-meta mt-1">{{ $pending->count() }} record{{ $pending->count() === 1 ? '' : 's' }} listed</div>
                </div>
            </div>
            <div class="table-responsive" style="max-height: 70vh; width: 100%;">
                <table class="table table-bordered mb-0 w-100" id="pendingTable">
                    <thead>
                        <tr>
                            <th style="width:40px;"><input type="checkbox" id="selectAllPending" title="Select all"></th>
                            <th style="width:48px;">#</th>
                            <th class="sx-ps-col-name">Name</th>
                            <th>Gender</th>
                            <th>Previous Level</th>
                            <th>Intended Class</th>
                            <th>Parent / Phone</th>
                            <th>Pay Amount</th>
                            <th style="width:120px;">Status</th>
                            <th style="width:56px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pending as $i => $row)
                            @php
                                $parentName = trim(($row->parent_first_name ?? '') . ' ' . ($row->parent_last_name ?? ''));
                            @endphp
                            <tr>
                                <td>
                                    @if(in_array($row->status, ['Pending', 'Paid', 'PayLater'], true))
                                        <input type="checkbox" class="pending-check" value="{{ $row->pendingID }}"
                                            data-class="{{ $row->intended_classID }}"
                                            data-class-name="{{ $row->intendedClass->class_name ?? '' }}">
                                    @endif
                                </td>
                                <td>{{ $i + 1 }}</td>
                                <td class="sx-ps-col-name">
                                    <div class="sx-ps-name-main">{{ $row->full_name }}</div>
                                    @if($row->previous_school)
                                        <div class="sx-ps-name-sub">{{ $row->previous_school }}</div>
                                    @endif
                                </td>
                                <td>{{ $row->gender ?: '-' }}</td>
                                <td>{{ $row->previous_level ?: '-' }}</td>
                                <td>
                                    @if($row->intendedClass)
                                        <strong>{{ $row->intendedClass->class_name }}</strong>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $parentName !== '' ? $parentName : '-' }}</strong>
                                    @if($row->parent_phone)
                                        <div class="sx-ps-name-sub">{{ $row->parent_phone }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($row->status === 'PayLater' || strcasecmp((string) $row->payment_method, 'Pay Later') === 0)
                                        <div class="sx-ps-pay">Pay Later</div>
                                        @if($row->payment_reference)
                                            <div class="sx-ps-pay-meta">{{ $row->payment_reference }}</div>
                                        @endif
                                    @elseif($row->pay_amount !== null)
                                        <div class="sx-ps-pay">{{ number_format((float) $row->pay_amount, 0) }}</div>
                                        @if($row->payment_method)
                                            <div class="sx-ps-pay-meta">{{ $row->payment_method }}</div>
                                        @endif
                                        @if($row->payment_reference)
                                            <div class="sx-ps-pay-meta">Ref: {{ $row->payment_reference }}</div>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($row->status === 'Pending')
                                        <span class="badge sx-ps-badge sx-ps-badge-pending">Pending</span>
                                    @elseif($row->status === 'PayLater')
                                        <span class="badge sx-ps-badge sx-ps-badge-paylater">Pay Later</span>
                                    @elseif($row->status === 'Paid')
                                        <span class="badge sx-ps-badge sx-ps-badge-paid">Paid</span>
                                    @elseif($row->status === 'Confirmed')
                                        <span class="badge sx-ps-badge sx-ps-badge-enrolled">Enrolled</span>
                                    @else
                                        <span class="badge sx-ps-badge sx-ps-badge-other">{{ $row->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if(in_array($row->status, ['Pending', 'Paid', 'PayLater'], true))
                                        <div class="sx-ps-action-dropdown">
                                            <button type="button" class="sx-ps-action-toggle" title="Actions" aria-haspopup="true" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <div class="sx-ps-action-menu" role="menu">
                                                <button type="button" class="dropdown-item record-pay-btn" role="menuitem"
                                                    data-id="{{ $row->pendingID }}"
                                                    data-name="{{ $row->full_name }}"
                                                    data-pay="{{ $row->pay_amount !== null ? $row->pay_amount : '' }}"
                                                    data-pref="{{ $row->payment_reference }}"
                                                    data-pmethod="{{ $row->payment_method }}"
                                                    data-status="{{ $row->status }}">
                                                    <i class="bi bi-cash-coin"></i> Payment / Pay Later
                                                </button>
                                                @php
                                                    $rowCanEnroll = !empty($enrollFlags[$row->pendingID]);
                                                    $rowTargetYear = $targetYears[$row->pendingID] ?? $nextYearNumber;
                                                @endphp
                                                <button type="button"
                                                    class="dropdown-item confirm-one-btn{{ $rowCanEnroll ? '' : ' is-enroll-locked' }}"
                                                    role="menuitem"
                                                    aria-disabled="{{ $rowCanEnroll ? 'false' : 'true' }}"
                                                    title="{{ $rowCanEnroll ? 'Enroll student' : ('Enroll opens when academic year becomes '.($rowTargetYear ?? 'target year')) }}"
                                                    data-id="{{ $row->pendingID }}"
                                                    data-name="{{ $row->full_name }}"
                                                    data-class="{{ $row->intended_classID }}"
                                                    data-class-name="{{ $row->intendedClass->class_name ?? '' }}"
                                                    data-status="{{ $row->status }}"
                                                    data-can-enroll="{{ $rowCanEnroll ? '1' : '0' }}"
                                                    data-target-year="{{ $rowTargetYear }}">
                                                    <i class="bi bi-person-plus"></i> Enroll{{ $rowCanEnroll ? '' : ' (locked)' }}
                                                </button>
                                                <button type="button" class="dropdown-item edit-btn" role="menuitem"
                                                    data-id="{{ $row->pendingID }}"
                                                    data-first="{{ $row->first_name }}"
                                                    data-middle="{{ $row->middle_name }}"
                                                    data-last="{{ $row->last_name }}"
                                                    data-gender="{{ $row->gender }}"
                                                    data-dob="{{ $row->date_of_birth ? $row->date_of_birth->format('Y-m-d') : '' }}"
                                                    data-level="{{ $row->previous_level }}"
                                                    data-school="{{ $row->previous_school }}"
                                                    data-class="{{ $row->intended_classID }}"
                                                    data-year="{{ $row->intended_academic_yearID }}"
                                                    data-pfirst="{{ $row->parent_first_name }}"
                                                    data-pmiddle="{{ $row->parent_middle_name }}"
                                                    data-plast="{{ $row->parent_last_name }}"
                                                    data-pgender="{{ $row->parent_gender }}"
                                                    data-pphone="{{ $row->parent_phone }}"
                                                    data-pemail="{{ $row->parent_email }}"
                                                    data-prel="{{ $row->parent_relationship }}"
                                                    data-phone="{{ $row->phone }}"
                                                    data-notes="{{ $row->notes }}">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button type="button" class="dropdown-item text-danger delete-btn" role="menuitem"
                                                    data-id="{{ $row->pendingID }}"
                                                    data-name="{{ $row->full_name }}">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <span class="badge sx-ps-badge sx-ps-badge-enrolled">Enrolled</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="sx-ps-empty">
                                        <i class="bi bi-people"></i>
                                        <strong>No pending registrations yet</strong>
                                        <div class="mt-1">Download the Excel template or add manually.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Add / Edit Modal (2-step like Quick Registration) --}}
<div class="modal fade" id="pendingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Pending Students</div>
                    <h5 class="modal-title" id="pendingModalTitle"><i class="bi bi-person-plus"></i> Add Pending Student</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="pendingForm">
                @csrf
                <input type="hidden" name="pendingID" id="pendingID">
                <input type="hidden" name="parent_phone" id="parent_phone_full" value="">
                <div class="modal-body">
                    <div class="d-flex mb-3" style="gap:8px;">
                        <span class="badge sx-ps-step-badge active" data-pstep="1">1. Student</span>
                        <span class="badge sx-ps-step-badge" data-pstep="2">2. Parent</span>
                    </div>

                    <div class="ps-reg-step" id="psRegStep1">
                        <h6 class="sx-ps-section-title"><i class="bi bi-person-lines-fill"></i> Student Particulars</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="first_name" id="first_name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middle_name" id="middle_name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="last_name" id="last_name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender" id="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="date_of_birth" id="date_of_birth">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Previous Level</label>
                                <select class="form-select" name="previous_level" id="previous_level">
                                    <option value="">Select Level</option>
                                    <option value="Std 7">Std 7</option>
                                    <option value="Form 4">Form 4</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Previous School</label>
                                <input type="text" class="form-control" name="previous_school" id="previous_school" placeholder="e.g. Mtaa Primary">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Intended Class</label>
                                <select class="form-select" name="intended_classID" id="intended_classID">
                                    <option value="">Select Class</option>
                                    @foreach($classes as $c)
                                        <option value="{{ $c->classID }}">{{ $c->class_name }}</option>
                                    @endforeach
                                </select>
                                <div class="form-hint">Form One → Form Six. Stream itachaguliwa wakati wa Enroll.</div>
                            </div>
                            <div class="col-12">
                                <p class="form-hint mb-0">Saved as Pending for upcoming year {{ $nextYearNumber ?? 'next' }}. Enroll opens when that year becomes current.</p>
                            </div>
                        </div>
                    </div>

                    <div class="ps-reg-step d-none" id="psRegStep2">
                        <h6 class="sx-ps-section-title"><i class="bi bi-people-fill"></i> Parent / Guardian</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Parent Phone</label>
                                <div class="input-group">
                                    <span class="input-group-text">255</span>
                                    <input type="text" class="form-control" id="parent_phone" inputmode="numeric" maxlength="9" placeholder="7XXXXXXXX" autocomplete="off">
                                </div>
                                <div class="form-hint">Enter 9 digits only (e.g. 712345678).</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Parent Email</label>
                                <input type="email" class="form-control" name="parent_email" id="parent_email" placeholder="parent@email.com">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="parent_first_name" id="parent_first_name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="parent_last_name" id="parent_last_name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="parent_gender" id="parent_gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Relationship</label>
                                <select class="form-select" name="parent_relationship" id="parent_relationship">
                                    <option value="">Select Relationship</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Father">Father</option>
                                    <option value="Guardian">Guardian</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" name="notes" id="notes" rows="2" placeholder="Optional notes"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-outline-secondary d-none" id="psRegBackBtn">Back</button>
                    <button type="button" class="btn btn-primary-custom" id="psRegNextBtn">Next</button>
                    <button type="submit" class="btn btn-primary-custom d-none" id="pendingSubmitBtn">
                        <i class="bi bi-check-circle"></i> Save Pending
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Import Modal --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Pending Students</div>
                    <h5 class="modal-title"><i class="bi bi-file-earmark-excel"></i> Import Excel</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="importForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="small mb-3">Use the official template. Imported rows stay <strong>Pending</strong> and do not enroll students.</p>
                    <input type="file" class="form-control" name="excel_file" accept=".xlsx,.xls,.csv" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Record Payment Modal --}}
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Pending Students</div>
                    <h5 class="modal-title"><i class="bi bi-cash-coin"></i> Payment</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="paymentForm">
                @csrf
                <input type="hidden" id="paymentPendingID">
                <input type="hidden" id="pay_later" value="0">
                <div class="modal-body">
                    <p id="paymentText" class="mb-3"></p>
                    <div class="sx-pay-mode" role="group" aria-label="Payment mode">
                        <button type="button" class="sx-pay-mode-btn is-active" data-pay-mode="now" id="payModeNowBtn">
                            Pay Now
                            <small>Parent pays today</small>
                        </button>
                        <button type="button" class="sx-pay-mode-btn" data-pay-mode="later" id="payModeLaterBtn">
                            Pay Later
                            <small>Confirmed — pay after</small>
                        </button>
                    </div>
                    <div class="alert mb-3" id="paymentModeHint">
                        Marks status as <strong>Paid</strong>. Student stays off class until you use <strong>Enroll</strong>.
                    </div>
                    <div id="payNowFields">
                        <div class="mb-3">
                            <label class="form-label">Pay Amount <span class="text-danger">*</span></label>
                            <input type="number" min="0.01" step="0.01" class="form-control" id="pay_amount" placeholder="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" id="payment_method">
                                <option value="">-</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank</option>
                                <option value="Mobile Money">Mobile Money</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Payment Reference</label>
                            <input type="text" class="form-control" id="payment_reference" placeholder="Receipt / control no.">
                        </div>
                    </div>
                    <div id="payLaterFields" class="d-none">
                        <div class="mb-0">
                            <label class="form-label">Note (optional)</label>
                            <input type="text" class="form-control" id="pay_later_note" placeholder="e.g. Parent confirmed — will pay next week">
                        </div>
                        <p class="small mt-2 mb-0">No amount needed. Student can be enrolled now; payment can be recorded later.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="paymentSubmitBtn">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Enroll Modal --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Pending Students</div>
                    <h5 class="modal-title"><i class="bi bi-person-check"></i> Enroll Student</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="confirmForm">
                @csrf
                <input type="hidden" id="confirmPendingID">
                <input type="hidden" id="confirmMode" value="one">
                <div class="modal-body">
                    <p id="confirmText" class="mb-3"></p>
                    <div class="mb-3">
                        <label class="form-label">Intended Class</label>
                        <input type="text" class="form-control" id="confirmClassName" readonly placeholder="Class from registration">
                        <input type="hidden" id="confirmClassID" value="">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Stream <span class="text-danger">*</span></label>
                        <select class="form-select" id="confirmSubclassID" required>
                            <option value="">- Select stream -</option>
                        </select>
                    </div>
                    <p class="small mt-2 mb-0">Chagua stream ya darasa alilochagua wakati wa usajili pekee.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Enroll</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const subclassesByClass = @json($classes->mapWithKeys(function ($c) {
        return [$c->classID => $c->subclasses->map(fn ($s) => [
            'id' => $s->subclassID,
            'name' => $s->subclass_name,
        ])->values()];
    }));

    function hardUnlock() {
        document.querySelectorAll('.modal-backdrop').forEach(function (b) { b.remove(); });
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('padding-right');
        document.body.style.removeProperty('overflow');
    }

    function openModal(el) {
        if (!el) return;
        hardUnlock();
        if (el.parentElement !== document.body) document.body.appendChild(el);
        if (window.bootstrap && bootstrap.Modal) {
            try {
                var prev = bootstrap.Modal.getInstance(el);
                if (prev) prev.dispose();
            } catch (e) {}
            bootstrap.Modal.getOrCreateInstance(el, { backdrop: 'static', keyboard: false }).show();
            el.style.pointerEvents = 'auto';
            el.style.zIndex = '1080';
            return;
        }
        if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal({ backdrop: 'static', keyboard: false, show: true });
            return;
        }
        el.classList.add('show');
        el.style.display = 'block';
        document.body.classList.add('modal-open');
    }

    function closeModal(el) {
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            try {
                var inst = bootstrap.Modal.getInstance(el);
                if (inst) { inst.hide(); try { inst.dispose(); } catch (e2) {} }
            } catch (e) {}
        } else if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal('hide');
        }
        el.classList.remove('show');
        el.style.display = 'none';
        el.setAttribute('aria-hidden', 'true');
        hardUnlock();
    }

    function headers() {
        return { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf };
    }
    function errMsg(data, fb) {
        if (!data) return fb;
        if (data.message) return data.message;
        if (data.errors) { try { return Object.values(data.errors).flat().join('\n'); } catch (e) {} }
        return fb;
    }

    ['pendingModal', 'importModal', 'paymentModal', 'confirmModal'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el && el.parentElement !== document.body) document.body.appendChild(el);
    });

    function fillEnrollStreams(classId, selected) {
        const sel = document.getElementById('confirmSubclassID');
        sel.innerHTML = '<option value="">- Select stream -</option>';
        const list = subclassesByClass[classId] || [];
        if (!classId) {
            sel.innerHTML = '<option value="">- Intended class required -</option>';
            return;
        }
        if (!list.length) {
            sel.innerHTML = '<option value="">- No streams for this class -</option>';
            return;
        }
        list.forEach(function (s) {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name || '(default)';
            if (selected && String(selected) === String(s.id)) opt.selected = true;
            sel.appendChild(opt);
        });
    }

    let psRegStep = 1;
    function digitsOnly(val) {
        return String(val || '').replace(/\D+/g, '');
    }
    function normalizeLocalPhone(raw) {
        let d = digitsOnly(raw);
        if (d.indexOf('255') === 0) d = d.slice(3);
        if (d.indexOf('0') === 0) d = d.slice(1);
        return d.slice(0, 9);
    }
    function syncParentPhoneHidden() {
        const local = normalizeLocalPhone(document.getElementById('parent_phone').value);
        document.getElementById('parent_phone').value = local;
        const full = local.length === 9 ? ('255' + local) : (local ? ('255' + local) : '');
        document.getElementById('parent_phone_full').value = full;
        return full;
    }
    function setPsStep(step) {
        psRegStep = step;
        document.querySelectorAll('#pendingModal .sx-ps-step-badge').forEach(function (el) {
            const n = parseInt(el.getAttribute('data-pstep'), 10);
            el.classList.toggle('active', n === step);
        });
        document.getElementById('psRegStep1').classList.toggle('d-none', step !== 1);
        document.getElementById('psRegStep2').classList.toggle('d-none', step !== 2);
        document.getElementById('psRegBackBtn').classList.toggle('d-none', step === 1);
        document.getElementById('psRegNextBtn').classList.toggle('d-none', step !== 1);
        document.getElementById('pendingSubmitBtn').classList.toggle('d-none', step !== 2);
    }

    document.getElementById('parent_phone').addEventListener('input', function () {
        this.value = normalizeLocalPhone(this.value);
        syncParentPhoneHidden();
    });

    document.getElementById('psRegNextBtn').addEventListener('click', function () {
        const fn = (document.getElementById('first_name').value || '').trim();
        const ln = (document.getElementById('last_name').value || '').trim();
        if (!fn || !ln) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'First name and last name are required.', confirmButtonColor: '#940000' });
            return;
        }
        setPsStep(2);
        setTimeout(function () { document.getElementById('parent_phone').focus(); }, 120);
    });
    document.getElementById('psRegBackBtn').addEventListener('click', function () {
        setPsStep(1);
    });

    document.getElementById('selectAllPending').addEventListener('change', function () {
        document.querySelectorAll('.pending-check').forEach(function (cb) {
            cb.checked = document.getElementById('selectAllPending').checked;
        });
    });

    // ⋮ actions menu
    document.addEventListener('click', function (e) {
        var toggle = e.target.closest('.sx-ps-action-toggle');
        if (toggle) {
            e.preventDefault();
            e.stopPropagation();
            var dropdown = toggle.closest('.sx-ps-action-dropdown');
            var wasOpen = dropdown.classList.contains('show');
            document.querySelectorAll('.sx-ps-action-dropdown.show').forEach(function (el) {
                el.classList.remove('show');
                var t = el.querySelector('.sx-ps-action-toggle');
                if (t) t.setAttribute('aria-expanded', 'false');
            });
            if (!wasOpen) {
                dropdown.classList.add('show');
                toggle.setAttribute('aria-expanded', 'true');
            }
            return;
        }
        if (e.target.closest('.sx-ps-action-menu')) {
            e.stopPropagation();
            var item = e.target.closest('.dropdown-item');
            if (item) {
                var open = item.closest('.sx-ps-action-dropdown');
                if (open) {
                    open.classList.remove('show');
                    var t2 = open.querySelector('.sx-ps-action-toggle');
                    if (t2) t2.setAttribute('aria-expanded', 'false');
                }
            }
            return;
        }
        document.querySelectorAll('.sx-ps-action-dropdown.show').forEach(function (el) {
            el.classList.remove('show');
            var t3 = el.querySelector('.sx-ps-action-toggle');
            if (t3) t3.setAttribute('aria-expanded', 'false');
        });
    });

    function resetForm() {
        document.getElementById('pendingForm').reset();
        document.getElementById('pendingID').value = '';
        document.getElementById('parent_phone').value = '';
        document.getElementById('parent_phone_full').value = '';
        document.getElementById('pendingModalTitle').innerHTML = '<i class="bi bi-person-plus"></i> Add Pending Student';
        document.getElementById('pendingSubmitBtn').innerHTML = '<i class="bi bi-check-circle"></i> Save Pending';
        setPsStep(1);
    }

    document.getElementById('openAddBtn').addEventListener('click', function () {
        resetForm();
        openModal(document.getElementById('pendingModal'));
    });

    document.getElementById('openImportBtn').addEventListener('click', function () {
        document.getElementById('importForm').reset();
        openModal(document.getElementById('importModal'));
    });

    document.querySelectorAll('.edit-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('pendingID').value = btn.dataset.id || '';
            document.getElementById('first_name').value = btn.dataset.first || '';
            document.getElementById('middle_name').value = btn.dataset.middle || '';
            document.getElementById('last_name').value = btn.dataset.last || '';
            document.getElementById('gender').value = btn.dataset.gender || '';
            document.getElementById('date_of_birth').value = btn.dataset.dob || '';
            document.getElementById('previous_level').value = btn.dataset.level || '';
            document.getElementById('previous_school').value = btn.dataset.school || '';
            document.getElementById('intended_classID').value = btn.dataset.class || '';
            document.getElementById('parent_first_name').value = btn.dataset.pfirst || '';
            document.getElementById('parent_last_name').value = btn.dataset.plast || '';
            document.getElementById('parent_gender').value = btn.dataset.pgender || '';
            document.getElementById('parent_phone').value = normalizeLocalPhone(btn.dataset.pphone || '');
            syncParentPhoneHidden();
            document.getElementById('parent_email').value = btn.dataset.pemail || '';
            var rel = btn.dataset.prel || '';
            var relSel = document.getElementById('parent_relationship');
            if (rel && !Array.from(relSel.options).some(function (o) { return o.value === rel; })) {
                var opt = document.createElement('option');
                opt.value = rel;
                opt.textContent = rel;
                relSel.appendChild(opt);
            }
            relSel.value = rel;
            document.getElementById('notes').value = btn.dataset.notes || '';
            document.getElementById('pendingModalTitle').innerHTML = '<i class="bi bi-pencil"></i> Edit Pending Student';
            document.getElementById('pendingSubmitBtn').innerHTML = '<i class="bi bi-check-circle"></i> Update';
            setPsStep(1);
            openModal(document.getElementById('pendingModal'));
        });
    });

    document.getElementById('pendingForm').addEventListener('submit', function (e) {
        e.preventDefault();
        syncParentPhoneHidden();
        const id = document.getElementById('pendingID').value;
        const url = id
            ? @json(route('admin.pending_students.update'))
            : @json(route('admin.pending_students.store'));
        fetch(url, { method: 'POST', headers: headers(), body: new FormData(this), credentials: 'same-origin' })
            .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
            .then(res => {
                if (!res.ok || !res.data.success) {
                    Swal.fire('Error', errMsg(res.data, 'Save failed'), 'error');
                    return;
                }
                closeModal(document.getElementById('pendingModal'));
                Swal.fire({ icon: 'success', title: res.data.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .catch(() => Swal.fire('Error', 'Network error', 'error'));
    });

    document.getElementById('importForm').addEventListener('submit', function (e) {
        e.preventDefault();
        fetch(@json(route('admin.pending_students.import')), {
            method: 'POST', headers: headers(), body: new FormData(this), credentials: 'same-origin'
        })
        .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
        .then(res => {
            if (!res.ok || !res.data.success) {
                Swal.fire('Error', errMsg(res.data, 'Import failed'), 'error');
                return;
            }
            let extra = '';
            if (res.data.warnings && res.data.warnings.length) {
                extra = '\n\nWarnings:\n' + res.data.warnings.slice(0, 8).join('\n');
            }
            closeModal(document.getElementById('importModal'));
            Swal.fire('Imported', res.data.message + extra, 'success').then(() => location.reload());
        })
        .catch(() => Swal.fire('Error', 'Network error', 'error'));
    });

    function setPayMode(mode) {
        const later = mode === 'later';
        document.getElementById('pay_later').value = later ? '1' : '0';
        document.getElementById('payModeNowBtn').classList.toggle('is-active', !later);
        document.getElementById('payModeLaterBtn').classList.toggle('is-active', later);
        document.getElementById('payNowFields').classList.toggle('d-none', later);
        document.getElementById('payLaterFields').classList.toggle('d-none', !later);
        document.getElementById('paymentModeHint').innerHTML = later
            ? 'Marks status as <strong>Pay Later</strong>. Parent confirmed admission; you can <strong>Enroll</strong> without payment now.'
            : 'Marks status as <strong>Paid</strong>. Student stays off class until you use <strong>Enroll</strong>.';
        document.getElementById('paymentSubmitBtn').textContent = later ? 'Save Pay Later' : 'Save Payment';
        document.getElementById('pay_amount').required = !later;
    }

    document.getElementById('payModeNowBtn').addEventListener('click', function () { setPayMode('now'); });
    document.getElementById('payModeLaterBtn').addEventListener('click', function () { setPayMode('later'); });

    document.querySelectorAll('.record-pay-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('paymentPendingID').value = btn.dataset.id || '';
            document.getElementById('paymentText').textContent = 'Payment for: ' + (btn.dataset.name || 'student');
            const isLater = (btn.dataset.status || '') === 'PayLater' || (btn.dataset.pmethod || '') === 'Pay Later';
            document.getElementById('pay_amount').value = isLater ? '' : (btn.dataset.pay || '');
            document.getElementById('payment_method').value = isLater ? '' : (btn.dataset.pmethod || '');
            document.getElementById('payment_reference').value = isLater ? '' : (btn.dataset.pref || '');
            document.getElementById('pay_later_note').value = isLater ? (btn.dataset.pref || '') : '';
            setPayMode(isLater ? 'later' : 'now');
            openModal(document.getElementById('paymentModal'));
        });
    });

    document.getElementById('paymentForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const payLater = document.getElementById('pay_later').value === '1';
        const amount = document.getElementById('pay_amount').value;
        if (!payLater && (!amount || Number(amount) <= 0)) {
            Swal.fire('Required', 'Enter a valid pay amount, or choose Pay Later.', 'warning');
            return;
        }
        const fd = new FormData();
        fd.append('_token', csrf);
        fd.append('pendingID', document.getElementById('paymentPendingID').value);
        fd.append('pay_later', payLater ? '1' : '0');
        if (payLater) {
            fd.append('payment_method', 'Pay Later');
            fd.append('payment_reference', document.getElementById('pay_later_note').value || '');
            fd.append('pay_amount', '');
        } else {
            fd.append('pay_amount', amount);
            fd.append('payment_method', document.getElementById('payment_method').value || '');
            fd.append('payment_reference', document.getElementById('payment_reference').value || '');
        }
        fetch(@json(route('admin.pending_students.record_payment')), {
            method: 'POST', headers: headers(), body: fd, credentials: 'same-origin'
        })
        .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
        .then(res => {
            closeModal(document.getElementById('paymentModal'));
            if (!res.ok || !res.data.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Payment failed',
                    text: errMsg(res.data, 'Payment failed'),
                    confirmButtonColor: '#940000'
                });
                return;
            }
            Swal.fire({ icon: 'success', title: res.data.message, timer: 1800, showConfirmButton: false })
                .then(() => location.reload());
        })
        .catch(() => {
            closeModal(document.getElementById('paymentModal'));
            Swal.fire({
                icon: 'error',
                title: 'Payment failed',
                text: 'Network error',
                confirmButtonColor: '#940000'
            });
        });
    });

    function openConfirm(mode, id, name, classId, className) {
        document.getElementById('confirmMode').value = mode;
        document.getElementById('confirmPendingID').value = id || '';
        document.getElementById('confirmClassID').value = classId || '';
        document.getElementById('confirmClassName').value = className || '';
        fillEnrollStreams(classId || '', null);
        document.getElementById('confirmText').textContent = mode === 'batch'
            ? ('Enroll selected students into a stream of: ' + (className || 'same intended class'))
            : ('Enroll ' + (name || 'student') + ' — choose stream for intended class.');
        openModal(document.getElementById('confirmModal'));
    }

    document.querySelectorAll('.confirm-one-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.dataset.canEnroll === '0') {
                const targetYear = btn.dataset.targetYear || @json((string) ($nextYearNumber ?? 'unaokuja'));
                Swal.fire({
                    icon: 'info',
                    title: 'Enroll bado haijafunguliwa',
                    text: 'Pending huyu ni wa muhula ' + targetYear + '. Enroll itafunguka pale mwaka wa masomo wa sasa utakapokuwa ' + targetYear + ' (sio mwaka unaofuata tena).',
                    confirmButtonColor: '#940000'
                });
                return;
            }
            if (!btn.dataset.class) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Intended class missing',
                    text: 'Edit pending student and set Intended Class first.',
                    confirmButtonColor: '#940000'
                });
                return;
            }
            openConfirm('one', btn.dataset.id, btn.dataset.name, btn.dataset.class, btn.dataset.className);
        });
    });

    document.getElementById('openBatchConfirmBtn').addEventListener('click', function () {
        if (this.disabled) {
            Swal.fire({
                icon: 'info',
                title: 'Enroll bado haijafunguliwa',
                text: this.title || 'Badilisha mwaka wa masomo kwanza.',
                confirmButtonColor: '#940000'
            });
            return;
        }
        const checked = Array.from(document.querySelectorAll('.pending-check:checked'));
        if (!checked.length) {
            Swal.fire('Select students', 'Tick one or more Pending / Paid / Pay Later students first.', 'info');
            return;
        }
        const classIds = checked.map(function (cb) { return cb.dataset.class || ''; });
        const uniqueClasses = Array.from(new Set(classIds));
        if (uniqueClasses.length !== 1 || !uniqueClasses[0]) {
            Swal.fire({
                icon: 'info',
                title: 'Same intended class required',
                text: 'Batch enroll inahitaji wanafunzi wenye Intended Class moja. Chagua wanafunzi wa darasa moja, au enroll mmoja-mmoja.',
                confirmButtonColor: '#940000'
            });
            return;
        }
        openConfirm(
            'batch',
            checked.map(function (cb) { return cb.value; }).join(','),
            null,
            uniqueClasses[0],
            checked[0].dataset.className || ''
        );
    });

    document.getElementById('confirmForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const mode = document.getElementById('confirmMode').value;
        const subclassID = document.getElementById('confirmSubclassID').value;
        if (!subclassID) {
            Swal.fire('Required', 'Select a stream for the intended class.', 'warning');
            return;
        }
        const fd = new FormData();
        fd.append('_token', csrf);
        fd.append('subclassID', subclassID);
        let url;
        if (mode === 'batch') {
            url = @json(route('admin.pending_students.confirm_batch'));
            document.getElementById('confirmPendingID').value.split(',').filter(Boolean).forEach(function (id) {
                fd.append('pendingIDs[]', id);
            });
        } else {
            url = @json(route('admin.pending_students.confirm'));
            fd.append('pendingID', document.getElementById('confirmPendingID').value);
        }
        fetch(url, { method: 'POST', headers: headers(), body: fd, credentials: 'same-origin' })
            .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
            .then(res => {
                closeModal(document.getElementById('confirmModal'));
                if (!res.ok || !res.data.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Enroll failed',
                        text: errMsg(res.data, 'Enroll failed'),
                        confirmButtonColor: '#940000'
                    });
                    return;
                }
                Swal.fire({
                    icon: 'success',
                    title: res.data.message,
                    timer: 1800,
                    showConfirmButton: false
                }).then(() => location.reload());
            })
            .catch(() => {
                closeModal(document.getElementById('confirmModal'));
                Swal.fire({
                    icon: 'error',
                    title: 'Enroll failed',
                    text: 'Network error',
                    confirmButtonColor: '#940000'
                });
            });
    });

    document.querySelectorAll('.delete-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Remove pending record?',
                text: btn.dataset.name || '',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, remove'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('pendingID', btn.dataset.id || '');
                fetch(@json(route('admin.pending_students.delete')), {
                    method: 'POST', headers: headers(), body: fd, credentials: 'same-origin'
                })
                .then(r => r.json().then(d => ({ ok: r.ok, data: d })))
                .then(res => {
                    if (!res.ok || !res.data.success) {
                        Swal.fire('Error', errMsg(res.data, 'Delete failed'), 'error');
                        return;
                    }
                    location.reload();
                });
            });
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (document.querySelector('.modal.show')) return;
        hardUnlock();
    });
})();
</script>
@endpush
