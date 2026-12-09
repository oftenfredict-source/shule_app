@extends('layouts.admin_corp')
@section('title', 'Transport Students - ShuleXpert')
@section('page_title', 'Transport Student Registration')
@section('page_breadcrumb', 'Services')
@section('page_actions')
    <a href="{{ route('admin.transport.boarding') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:0;">
        Boarding Log
    </a>
    <a href="{{ route('admin.transport.setup') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:0;">
        Routes &amp; Pickups
    </a>
@endsection
@section('content')

<style>
    .sx-tr-page,
    .sx-tr-page .btn,
    .sx-tr-page .form-control,
    .sx-tr-page .form-select,
    .sx-tr-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-tr-page,
    .sx-tr-page label,
    .sx-tr-page p,
    .sx-tr-page small,
    .sx-tr-page .text-muted,
    .sx-tr-page strong,
    .sx-tr-page td,
    .sx-tr-page th {
        color: #000;
    }
    .sx-tr-page .card {
        border: 1px solid #e6e6e6;
        border-radius: 0.35rem;
        border-top: 4px solid #940000;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-tr-page .btn,
    .sx-tr-page .form-control,
    .sx-tr-page .form-select {
        border-radius: 0 !important;
    }
    .sx-tr-page .section-title {
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 0;
        color: #940000;
    }
    .sx-tr-page .form-control,
    .sx-tr-page .form-select {
        min-height: 40px;
        border-color: #ddd;
    }
    .sx-tr-page .form-control:focus,
    .sx-tr-page .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.25);
    }
    .btn-primary-custom {
        background-color: #940000;
        border-color: #940000;
        color: #fff !important;
    }
    .btn-primary-custom:hover {
        background-color: #b30000;
        border-color: #b30000;
        color: #fff !important;
    }
    .sx-tr-page .nav-tabs {
        border-bottom: 1px solid #f0dada;
    }
    .sx-tr-page .nav-tabs .nav-link {
        color: #940000;
        font-weight: 600;
        border-radius: 0 !important;
        border: 1px solid transparent;
    }
    .sx-tr-page .nav-tabs .nav-link.active {
        background: #940000;
        color: #fff !important;
        border-color: #940000;
    }
    .sx-tr-page .table {
        margin: 0;
        color: #000;
    }
    .sx-tr-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        border-bottom: 1px solid #f0dada !important;
        white-space: nowrap;
        vertical-align: middle;
        padding: 0.75rem 0.7rem;
    }
    .sx-tr-page .table tbody td {
        vertical-align: middle;
        padding: 0.7rem;
        font-size: 0.9rem;
    }
    .sx-tr-page .table tbody tr:hover {
        background: #fff8f8;
    }
    .sx-tr-page .dataTables_wrapper .dataTables_filter input,
    .sx-tr-page .dataTables_wrapper .dataTables_length select {
        border-radius: 0 !important;
        border-color: #ddd;
        min-height: 36px;
    }
    .sx-tr-page .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .sx-tr-photo {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border: 1px solid #eee;
        background: #fafafa;
    }
    .sx-tr-photo-lg {
        width: 88px;
        height: 88px;
        object-fit: cover;
        border: 1px solid #eee;
        background: #fafafa;
    }
    .sx-tr-preview {
        display: none;
        border: 1px solid #f0e4e4;
        background: #fffafa;
        padding: 1rem;
        margin-top: 0.75rem;
        cursor: pointer;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        color: #000000 !important;
    }
    .sx-tr-preview.is-visible {
        display: block;
    }
    .sx-tr-preview.is-active {
        border-color: #940000;
        box-shadow: 0 0 0 0.15rem rgba(148, 0, 0, 0.12);
    }
    .sx-tr-preview.is-registered {
        cursor: default;
        border-color: #198754;
        background: #f6fff9;
    }
    .sx-tr-preview,
    .sx-tr-preview small,
    .sx-tr-preview strong,
    .sx-tr-preview .text-muted,
    .sx-tr-preview #previewName,
    .sx-tr-preview #previewSchool,
    .sx-tr-preview #previewClass,
    .sx-tr-preview #previewStudentId,
    .sx-tr-preview #previewParent,
    .sx-tr-preview #previewExisting {
        color: #000000 !important;
    }
    .sx-tr-preview .sx-tr-preview-hint {
        font-size: 0.8rem;
        color: #940000 !important;
        margin-top: 0.65rem;
        font-weight: 600;
    }
    .sx-tr-preview.is-registered .sx-tr-preview-hint {
        color: #198754 !important;
    }
    .sx-tr-registered-badge {
        display: inline-block;
        background: #198754;
        color: #fff !important;
        font-weight: 700;
        padding: 0.25em 0.55em;
        font-size: 0.78rem;
    }
    .sx-tr-search-wrap {
        max-width: 560px;
        position: relative;
    }
    .sx-tr-search-field {
        position: relative;
    }
    .sx-tr-search-field .form-control {
        padding-right: 2.75rem;
        color: #000000 !important;
        caret-color: #000000;
        background: #fff;
    }
    .sx-tr-search-field .form-control::placeholder {
        color: #000000 !important;
        opacity: 1;
    }
    .sx-tr-search-field .form-control::-webkit-input-placeholder {
        color: #000000 !important;
        opacity: 1;
    }
    .sx-tr-search-field .form-control::-moz-placeholder {
        color: #000000 !important;
        opacity: 1;
    }
    .sx-tr-search-field .form-control:-ms-input-placeholder {
        color: #000000 !important;
        opacity: 1;
    }
    .sx-tr-search-status {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        width: 1.15rem;
        height: 1.15rem;
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sx-tr-search-icon {
        color: #000000;
        font-size: 0.95rem;
        line-height: 1;
        opacity: 0.85;
    }
    .sx-tr-search-loader {
        display: none;
        width: 1.1rem;
        height: 1.1rem;
        border: 2.5px solid #e8d0d0;
        border-top-color: #940000;
        border-right-color: #940000;
        border-radius: 50%;
        animation: sx-tr-spin 0.65s linear infinite;
    }
    .sx-tr-search-field.is-loading .sx-tr-search-icon {
        display: none;
    }
    .sx-tr-search-field.is-loading .sx-tr-search-loader {
        display: block;
    }
    @keyframes sx-tr-spin {
        to { transform: rotate(360deg); }
    }
    .sx-tr-matches {
        display: none;
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        z-index: 20;
        background: #fff;
        border: 1px solid #e6e6e6;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        max-height: 280px;
        overflow-y: auto;
    }
    .sx-tr-matches.is-visible {
        display: block;
    }
    .sx-tr-match-empty {
        padding: 0.9rem 1rem;
        color: #000000;
        font-weight: 600;
        background: #fff8f8;
        border-left: 3px solid #940000;
    }
    .sx-tr-match-empty small {
        display: block;
        margin-top: 0.2rem;
        font-weight: 500;
        color: #555;
    }
    .sx-tr-match-item {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        width: 100%;
        border: 0;
        background: #fff;
        text-align: left;
        padding: 0.7rem 0.85rem;
        border-bottom: 1px solid #f3f3f3;
        cursor: pointer;
        color: #000;
    }
    .sx-tr-match-item:hover {
        background: #fff8f8;
    }
    .sx-tr-match-item img {
        width: 36px;
        height: 36px;
        object-fit: cover;
        border: 1px solid #eee;
    }
    .sx-tr-steps {
        margin-top: 0.85rem;
    }
    .sx-tr-step {
        display: none;
        border: 1px solid #eee;
        background: #fff;
        margin-bottom: 0.55rem;
        overflow: hidden;
    }
    .sx-tr-step.is-unlocked {
        display: block;
    }
    .sx-tr-step.is-open .sx-tr-step-body {
        display: block;
    }
    .sx-tr-step-head {
        width: 100%;
        border: 0;
        background: #fcf7f7;
        color: #000;
        text-align: left;
        padding: 0.75rem 0.9rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
        cursor: pointer;
    }
    .sx-tr-step-head:hover {
        background: #fff0f0;
    }
    .sx-tr-step-head .sx-tr-step-meta {
        font-weight: 500;
        color: #666;
        font-size: 0.85rem;
    }
    .sx-tr-step-body {
        display: none;
        padding: 0.85rem 0.9rem 1rem;
        border-top: 1px solid #f0e4e4;
    }
    .sx-badge {
        display: inline-block;
        font-weight: 650;
        padding: 0.3em 0.55em;
        font-size: 0.78rem;
        color: #fff !important;
    }
    .sx-badge-paid { background: #198754; }
    .sx-badge-partial { background: #fd7e14; }
    .sx-badge-unpaid { background: #6c757d; }
    .sx-badge-pass-active { background: #198754; }
    .sx-badge-pass-not { background: #6c757d; }
    .sx-badge-pass-suspended { background: #fd7e14; }
    .sx-badge-pass-revoked { background: #dc3545; }
    .sx-badge-status-active { background: #198754; }
    .sx-badge-status-withdrawn { background: #6c757d; }
    .sx-badge-status-inactive { background: #adb5bd; }
    .sx-tr-actions .dropdown-toggle {
        border-radius: 0 !important;
        color: #000000 !important;
        border-color: #ccc;
        background: #fff;
        min-width: 88px;
    }
    .sx-tr-actions .dropdown-toggle:hover,
    .sx-tr-actions .dropdown-toggle:focus,
    .sx-tr-actions .dropdown-toggle.show {
        background: #fcf7f7;
        border-color: #940000;
        color: #000000 !important;
        box-shadow: none;
    }
    .sx-tr-actions .dropdown-menu {
        border-radius: 0;
        border-color: #e6e6e6;
        min-width: 150px;
        padding: 0.25rem 0;
        z-index: 1055;
    }
    .sx-tr-actions .dropdown-item {
        color: #000000 !important;
        font-weight: 600;
        padding: 0.5rem 0.9rem;
    }
    .sx-tr-actions .dropdown-item:hover {
        background: #fff8f8;
        color: #000000 !important;
    }
    .sx-tr-actions .dropdown-item.text-danger {
        color: #dc3545 !important;
    }
    .sx-tr-view-modal .modal-content,
    .sx-tr-edit-modal .modal-content {
        color: #000000 !important;
    }
    .sx-tr-view-modal .modal-title,
    .sx-tr-edit-modal .modal-title,
    .sx-tr-view-modal .modal-body,
    .sx-tr-edit-modal .modal-body,
    .sx-tr-view-modal .modal-body *,
    .sx-tr-edit-modal .modal-body label,
    .sx-tr-edit-modal .modal-body .form-label,
    .sx-tr-edit-modal .modal-body .form-control,
    .sx-tr-edit-modal .modal-body .form-select,
    .sx-tr-edit-modal .modal-body option {
        color: #000000 !important;
    }
    .sx-tr-view-table {
        margin: 0;
        border: 1px solid #eee;
    }
    .sx-tr-view-table th,
    .sx-tr-view-table td {
        color: #000000 !important;
        vertical-align: middle;
        padding: 0.7rem 0.85rem;
        border-color: #f0e4e4 !important;
    }
    .sx-tr-view-table th {
        width: 38%;
        background: #fcf7f7;
        font-weight: 700;
        white-space: nowrap;
    }
    .sx-tr-view-table td {
        font-weight: 600;
    }
    .sx-tr-view-head {
        display: flex;
        gap: 0.9rem;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    #tabRegistered .table-responsive {
        overflow: visible;
    }
    #tabRegistered .dataTables_wrapper {
        overflow: visible;
    }
</style>

@php
    $routesPayload = $routes->map(function ($route) {
        return [
            'id' => $route->id,
            'name' => $route->name,
            'pickup_points' => $route->pickupPoints->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
            ])->values(),
        ];
    })->values();
@endphp

<div class="sx-tr-page">
    <div class="card">
        <div class="card-body">
            <div id="transportStudentAlert" class="alert d-none"></div>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-register-btn" data-bs-toggle="tab" data-bs-target="#tabRegister" type="button" role="tab">
                        Register Student
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-registered-btn" data-bs-toggle="tab" data-bs-target="#tabRegistered" type="button" role="tab">
                        Registered Transport Students
                        <span class="badge bg-secondary ms-1" style="border-radius:0;">{{ $registrations->count() }}</span>
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tabRegister" role="tabpanel">
            <form id="transportRegisterForm" autocomplete="off">
                <input type="hidden" id="regStudentID" name="studentID" value="">
                <input type="hidden" id="regAcademicYearID" name="academic_yearID" value="{{ $selectedYearID }}">
                <input type="hidden" id="regFeeAmount" name="transport_fee_amount" value="0">

                <div class="sx-tr-search-wrap">
                    <label class="form-label fw-bold">Search Student <span class="text-danger">*</span></label>
                    <div class="sx-tr-search-field" id="studentSearchField">
                        <input type="text" class="form-control" id="studentIdInput"
                               placeholder="Student ID, admission number, or name"
                               autocomplete="off" required>
                        <span class="sx-tr-search-status" aria-hidden="true">
                            <i class="fa fa-search sx-tr-search-icon"></i>
                            <span class="sx-tr-search-loader" id="studentSearchSpinner"></span>
                        </span>
                    </div>
                    <div class="sx-tr-matches" id="studentMatches"></div>
                </div>

                <div class="sx-tr-preview" id="studentPreview" title="Click to open the next field">
                    <div class="row g-3">
                        <div class="col-auto">
                            <img src="{{ asset('images/male.png') }}" alt="Student" class="sx-tr-photo-lg" id="previewPhoto">
                        </div>
                        <div class="col">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Full Name</small>
                                    <strong id="previewName">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">School</small>
                                    <strong id="previewSchool">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Class / Form</small>
                                    <strong id="previewClass">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Student ID</small>
                                    <strong id="previewStudentId">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Parent / Guardian Contact</small>
                                    <strong id="previewParent">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="d-block">Registration</small>
                                    <strong id="previewExisting">Not registered</strong>
                                </div>
                            </div>
                            <div class="sx-tr-preview-hint" id="previewHint">Click here to open Assigned Route</div>
                        </div>
                    </div>
                </div>

                <div class="sx-tr-steps" id="registrationSteps">
                    <div class="sx-tr-step" data-step="route" id="stepRoute">
                        <button type="button" class="sx-tr-step-head" data-open-step="route">
                            <span>Assigned Route <span class="text-danger">*</span></span>
                            <span class="sx-tr-step-meta" id="metaRoute">Not selected</span>
                        </button>
                        <div class="sx-tr-step-body">
                            <select class="form-select" id="regRoute" name="transport_route_id">
                                <option value="">Select route</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ $route->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="sx-tr-step" data-step="pickup" id="stepPickup">
                        <button type="button" class="sx-tr-step-head" data-open-step="pickup">
                            <span>Pickup Point</span>
                            <span class="sx-tr-step-meta" id="metaPickup">Optional</span>
                        </button>
                        <div class="sx-tr-step-body">
                            <select class="form-select" id="regPickup" name="transport_pickup_point_id">
                                <option value="">Select pickup</option>
                            </select>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="skipPickupBtn" style="border-radius:0;">
                                    Skip / Continue
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sx-tr-step" data-step="fee" id="stepFee">
                        <button type="button" class="sx-tr-step-head" data-open-step="fee">
                            <span>Transport Fee</span>
                            <span class="sx-tr-step-meta" id="metaFee">—</span>
                        </button>
                        <div class="sx-tr-step-body">
                            <input type="text" class="form-control" id="regFeeDisplay" value="—" readonly>
                            <small class="text-muted">Loaded from the selected route fee structure.</small>
                        </div>
                    </div>

                    <div class="sx-tr-step" data-step="payment" id="stepPayment">
                        <button type="button" class="sx-tr-step-head" data-open-step="payment">
                            <span>Payment Status</span>
                            <span class="sx-tr-step-meta" id="metaPayment">Unpaid</span>
                        </button>
                        <div class="sx-tr-step-body">
                            <select class="form-select" id="regPaymentStatus" name="payment_status">
                                <option value="Unpaid">Unpaid</option>
                                <option value="Partial">Partial</option>
                                <option value="Paid">Paid</option>
                            </select>
                        </div>
                    </div>

                    <div class="sx-tr-step" data-step="pass" id="stepPass">
                        <button type="button" class="sx-tr-step-head" data-open-step="pass">
                            <span>Transport PASS Status</span>
                            <span class="sx-tr-step-meta" id="metaPass">Not Issued</span>
                        </button>
                        <div class="sx-tr-step-body">
                            <select class="form-select" id="regPassStatus" name="pass_status">
                                <option value="Not Issued">Not Issued</option>
                                <option value="Active">Active</option>
                                <option value="Suspended">Suspended</option>
                                <option value="Revoked">Revoked</option>
                            </select>
                        </div>
                    </div>

                    <div class="sx-tr-step" data-step="submit" id="stepSubmit">
                        <button type="button" class="sx-tr-step-head" data-open-step="submit">
                            <span>Notes &amp; Register</span>
                            <span class="sx-tr-step-meta">Final step</span>
                        </button>
                        <div class="sx-tr-step-body">
                            <label class="form-label fw-bold">Notes</label>
                            <input type="text" class="form-control mb-3" id="regNotes" name="notes" maxlength="500" placeholder="Optional">
                            <button type="submit" class="btn btn-primary-custom" id="registerStudentBtn">
                                Register
                            </button>
                        </div>
                    </div>
                </div>
            </form>
                </div>

                <div class="tab-pane fade" id="tabRegistered" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle mb-0" id="registrationsTable" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Photo</th>
                                    <th>Student</th>
                                    <th>Route</th>
                                    <th>Payment</th>
                                    <th>PASS</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrations as $i => $row)
                                    @php
                                        $passClass = match($row['pass_status']) {
                                            'Active' => 'sx-badge-pass-active',
                                            'Suspended' => 'sx-badge-pass-suspended',
                                            'Revoked' => 'sx-badge-pass-revoked',
                                            default => 'sx-badge-pass-not',
                                        };
                                        $payClass = $row['payment_status'] === 'Paid'
                                            ? 'sx-badge-paid'
                                            : ($row['payment_status'] === 'Partial' ? 'sx-badge-partial' : 'sx-badge-unpaid');
                                    @endphp
                                    <tr data-id="{{ $row['id'] }}">
                                        <td>{{ $i + 1 }}</td>
                                        <td><img src="{{ $row['photo'] }}" alt="" class="sx-tr-photo"></td>
                                        <td>
                                            <div class="fw-bold">{{ $row['full_name'] }}</div>
                                            <div class="small text-muted">{{ $row['admission_number'] ?: $row['studentID'] }}</div>
                                        </td>
                                        <td>{{ $row['route_name'] }}</td>
                                        <td><span class="sx-badge {{ $payClass }}">{{ $row['payment_status'] }}</span></td>
                                        <td><span class="sx-badge {{ $passClass }}">{{ $row['pass_status'] }}</span></td>
                                        <td>
                                            <div class="dropdown sx-tr-actions">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown" data-toggle="dropdown" aria-expanded="false">
                                                    Action
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <button type="button" class="dropdown-item btn-view-reg"
                                                            data-id="{{ $row['id'] }}"
                                                            data-photo="{{ $row['photo'] }}"
                                                            data-student-id="{{ $row['admission_number'] ?: $row['studentID'] }}"
                                                            data-full-name="{{ e($row['full_name']) }}"
                                                            data-school="{{ e($row['school']) }}"
                                                            data-class="{{ e($row['class_name']) }}"
                                                            data-parent="{{ e($row['parent_contact']) }}"
                                                            data-route-name="{{ e($row['route_name']) }}"
                                                            data-pickup-name="{{ e($row['pickup_point_name']) }}"
                                                            data-fee="{{ number_format((float)$row['transport_fee'], 0) }}"
                                                            data-payment="{{ $row['payment_status'] }}"
                                                            data-pass="{{ $row['pass_status'] }}"
                                                            data-pass-code="{{ e($row['pass_code'] ?? '') }}"
                                                            data-status="{{ $row['status'] }}"
                                                            data-notes="{{ e($row['notes'] ?? '') }}"
                                                            data-withdraw-reason="{{ e($row['withdraw_reason'] ?? '') }}"
                                                            data-route="{{ $row['route_id'] }}"
                                                            data-pickup="{{ $row['pickup_point_id'] }}">
                                                            View more
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button type="button" class="dropdown-item btn-edit-reg"
                                                            data-id="{{ $row['id'] }}"
                                                            data-route="{{ $row['route_id'] }}"
                                                            data-pickup="{{ $row['pickup_point_id'] }}"
                                                            data-payment="{{ $row['payment_status'] }}"
                                                            data-pass="{{ $row['pass_status'] }}"
                                                            data-status="{{ $row['status'] }}"
                                                            data-notes="{{ e($row['notes'] ?? '') }}">
                                                            Edit
                                                        </button>
                                                    </li>
                                                    @if($row['status'] !== 'Withdrawn')
                                                        <li><hr class="dropdown-divider my-1"></li>
                                                        @if($row['pass_status'] === 'Not Issued' || empty($row['pass_code']))
                                                            <li>
                                                                <button type="button" class="dropdown-item btn-issue-pass" data-id="{{ $row['id'] }}">
                                                                    Issue &amp; Activate PASS
                                                                </button>
                                                            </li>
                                                        @endif
                                                        @if(in_array($row['pass_status'], ['Suspended', 'Revoked'], true))
                                                            <li>
                                                                <button type="button" class="dropdown-item btn-activate-pass" data-id="{{ $row['id'] }}">
                                                                    Activate PASS
                                                                </button>
                                                            </li>
                                                        @endif
                                                        @if($row['pass_status'] === 'Active')
                                                            <li>
                                                                <button type="button" class="dropdown-item btn-suspend-pass" data-id="{{ $row['id'] }}">
                                                                    Suspend PASS
                                                                </button>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('admin.transport.students.pass.print', ['id' => $row['id']]) }}" target="_blank" rel="noopener">
                                                                Print PASS
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider my-1"></li>
                                                        <li>
                                                            <button type="button" class="dropdown-item text-danger btn-withdraw-reg" data-id="{{ $row['id'] }}">
                                                                Withdraw
                                                            </button>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Withdraw Modal --}}
<div class="modal fade sx-tr-edit-modal" id="withdrawRegistrationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:0; border-top:4px solid #940000;">
            <form id="withdrawRegistrationForm">
                <div class="modal-header">
                    <h5 class="modal-title">Withdraw Transport Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="withdrawRegId">
                    <p style="color:#000000;">Transport PASS will be revoked if currently active.</p>
                    <label class="form-label fw-bold" for="withdrawReason">Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="withdrawReason" rows="3" maxlength="500"
                              placeholder="Enter withdraw reason" required style="border-radius:0; color:#000000;"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:0; color:#000000;">Cancel</button>
                    <button type="submit" class="btn btn-danger" style="border-radius:0;">Withdraw</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View More Modal --}}
<div class="modal fade sx-tr-view-modal" id="viewRegistrationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:0; border-top:4px solid #940000;">
            <div class="modal-header">
                <h5 class="modal-title">Transport Student Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="sx-tr-view-head">
                    <img src="{{ asset('images/male.png') }}" alt="" class="sx-tr-photo-lg" id="viewPhoto">
                    <div>
                        <div class="fw-bold fs-5" id="viewFullName" style="color:#000000;">—</div>
                        <div id="viewStudentId" style="color:#000000;">—</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered sx-tr-view-table">
                        <tbody>
                            <tr>
                                <th>Student ID</th>
                                <td id="viewStudentIdCell">—</td>
                            </tr>
                            <tr>
                                <th>Full Name</th>
                                <td id="viewFullNameCell">—</td>
                            </tr>
                            <tr>
                                <th>School</th>
                                <td id="viewSchool">—</td>
                            </tr>
                            <tr>
                                <th>Class / Form</th>
                                <td id="viewClass">—</td>
                            </tr>
                            <tr>
                                <th>Parent / Guardian Contact</th>
                                <td id="viewParent">—</td>
                            </tr>
                            <tr>
                                <th>Assigned Route</th>
                                <td id="viewRoute">—</td>
                            </tr>
                            <tr>
                                <th>Pickup Point</th>
                                <td id="viewPickup">—</td>
                            </tr>
                            <tr>
                                <th>Transport Fee</th>
                                <td id="viewFee">—</td>
                            </tr>
                            <tr>
                                <th>Payment Status</th>
                                <td id="viewPayment">—</td>
                            </tr>
                            <tr>
                                <th>Transport PASS Status</th>
                                <td id="viewPass">—</td>
                            </tr>
                            <tr>
                                <th>PASS Code</th>
                                <td id="viewPassCode">—</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td id="viewStatus">—</td>
                            </tr>
                            <tr>
                                <th>Notes</th>
                                <td id="viewNotes">—</td>
                            </tr>
                            <tr id="viewWithdrawReasonRow" style="display:none;">
                                <th>Withdraw Reason</th>
                                <td id="viewWithdrawReason">—</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:0; color:#000000;">Close</button>
                <a href="#" class="btn btn-outline-secondary" id="viewPrintBtn" target="_blank" rel="noopener" style="border-radius:0; color:#000000; display:none;">Print PASS</a>
                <button type="button" class="btn btn-primary-custom" id="viewEditBtn">Edit</button>
            </div>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade sx-tr-edit-modal" id="editRegistrationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:0; border-top:4px solid #940000;">
            <form id="editRegistrationForm">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Transport Registration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editRegId">
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="editRoute">Assigned Route</label>
                        <select class="form-select" id="editRoute" required>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="editPickup">Pickup Point</label>
                        <select class="form-select" id="editPickup">
                            <option value="">Select pickup</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="editPayment">Payment Status</label>
                        <select class="form-select" id="editPayment">
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partial">Partial</option>
                            <option value="Paid">Paid</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="editPass">Transport PASS Status</label>
                        <select class="form-select" id="editPass">
                            <option value="Not Issued">Not Issued</option>
                            <option value="Active">Active</option>
                            <option value="Suspended">Suspended</option>
                            <option value="Revoked">Revoked</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="editStatus">Status</label>
                        <select class="form-select" id="editStatus">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Withdrawn">Withdrawn</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold" for="editNotes">Notes</label>
                        <input type="text" class="form-control" id="editNotes" maxlength="500">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:0; color:#000000;">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    const routes = @json($routesPayload);
    const csrf = @json(csrf_token());
    const urls = {
        lookup: @json(route('admin.transport.students.lookup')),
        routeFee: @json(route('admin.transport.students.route_fee')),
        store: @json(route('admin.transport.students.store')),
        update: @json(route('admin.transport.students.update', ['id' => '__ID__'])),
        destroy: @json(route('admin.transport.students.destroy', ['id' => '__ID__'])),
        issuePass: @json(route('admin.transport.students.pass.issue', ['id' => '__ID__'])),
        activatePass: @json(route('admin.transport.students.pass.activate', ['id' => '__ID__'])),
        suspendPass: @json(route('admin.transport.students.pass.suspend', ['id' => '__ID__'])),
        printPass: @json(route('admin.transport.students.pass.print', ['id' => '__ID__'])),
    };
    const academicYearID = @json($selectedYearID);
    const stepOrder = ['route', 'pickup', 'fee', 'payment', 'pass', 'submit'];
    let unlockedThrough = -1;
    let pendingExisting = null;
    let registrationsTable = null;
    let registrationsTableReady = false;

    function initRegistrationsTable() {
        if (!$.fn.DataTable || registrationsTableReady) {
            if (registrationsTable) {
                registrationsTable.columns.adjust();
            }
            return;
        }
        registrationsTable = $('#registrationsTable').DataTable({
            pageLength: 10,
            order: [[2, 'asc']],
            autoWidth: false,
            columnDefs: [
                { orderable: false, targets: [1, 6] },
                { searchable: false, targets: [0, 1, 6] }
            ],
            language: {
                search: 'Search:',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'No entries found',
                infoFiltered: '(filtered from _MAX_ total entries)',
                zeroRecords: 'No transport students registered for this year.'
            }
        });
        registrationsTableReady = true;
    }

    $('#tab-registered-btn').on('shown.bs.tab', function() {
        initRegistrationsTable();
        setTimeout(function() {
            if (registrationsTable) {
                registrationsTable.columns.adjust().draw(false);
            }
        }, 50);
    });

    function showAlert(message, type) {
        const $el = $('#transportStudentAlert');
        $el.removeClass('d-none alert-success alert-danger alert-warning')
            .addClass('alert-' + (type || 'danger'))
            .text(message);
        if (window.Swal) {
            Swal.fire({
                toast: true,
                position: 'top',
                icon: type === 'success' ? 'success' : (type === 'warning' ? 'warning' : 'error'),
                title: message,
                showConfirmButton: false,
                timer: 2800,
                customClass: { container: 'swal-over-modal' }
            });
        }
    }

    function formatMoney(n) {
        const v = Math.round(Number(n) || 0);
        return v.toLocaleString('en-US');
    }

    function fillPickups($select, routeId, selectedId) {
        const route = routes.find(r => String(r.id) === String(routeId));
        $select.empty().append('<option value="">Select pickup</option>');
        if (!route) return;
        (route.pickup_points || []).forEach(function(p) {
            $select.append(
                $('<option>').val(p.id).text(p.name).prop('selected', String(p.id) === String(selectedId || ''))
            );
        });
    }

    function closeMatches() {
        $('#studentMatches').removeClass('is-visible').empty();
    }

    function resetSteps() {
        unlockedThrough = -1;
        pendingExisting = null;
        $('.sx-tr-step').removeClass('is-unlocked is-open');
        $('#metaRoute').text('Not selected');
        $('#metaPickup').text('Optional');
        $('#metaFee').text('—');
        $('#metaPayment').text('Unpaid');
        $('#metaPass').text('Not Issued');
        $('#regRoute').val('');
        $('#regPickup').empty().append('<option value="">Select pickup</option>');
        $('#regPaymentStatus').val('Unpaid');
        $('#regPassStatus').val('Not Issued');
        $('#regNotes').val('');
        $('#regFeeDisplay').val('—');
        $('#regFeeAmount').val('0');
        $('#registerStudentBtn').text('Register');
        $('#previewHint').text('Click here to open Assigned Route');
        $('#studentPreview').removeClass('is-active is-registered');
        $('#registrationSteps').show();
    }

    function resetPreview() {
        $('#regStudentID').val('');
        $('#studentPreview').removeClass('is-visible is-active is-registered');
        $('#previewExisting').text('Not registered');
        closeMatches();
        resetSteps();
    }

    function unlockStep(index) {
        if (index < 0 || index >= stepOrder.length) return;
        if (index > unlockedThrough) {
            unlockedThrough = index;
        }
        for (let i = 0; i <= unlockedThrough; i++) {
            $('#step' + capitalize(stepOrder[i])).addClass('is-unlocked');
        }
    }

    function capitalize(s) {
        return s.charAt(0).toUpperCase() + s.slice(1);
    }

    function openStep(stepName) {
        const idx = stepOrder.indexOf(stepName);
        if (idx < 0 || idx > unlockedThrough) return;
        $('.sx-tr-step').removeClass('is-open');
        $('#step' + capitalize(stepName)).addClass('is-open is-unlocked');
        $('#studentPreview').removeClass('is-active');
        const $focus = $('#step' + capitalize(stepName)).find('select, input').first();
        if ($focus.length) {
            setTimeout(function() { $focus.trigger('focus'); }, 50);
        }
    }

    function openNextField() {
        if (!$('#regStudentID').val()) return;
        if (unlockedThrough < 0) {
            unlockStep(0);
            openStep('route');
            $('#previewHint').text('Continue by completing each field below');
            $('#studentPreview').addClass('is-active');
            return;
        }
        const next = Math.min(unlockedThrough + 1, stepOrder.length - 1);
        unlockStep(next);
        openStep(stepOrder[next]);
    }

    function loadRouteFee(routeId) {
        if (!routeId || !academicYearID) {
            $('#regFeeDisplay').val('—');
            $('#regFeeAmount').val('0');
            $('#metaFee').text('—');
            return;
        }
        $.get(urls.routeFee, {
            transport_route_id: routeId,
            academic_yearID: academicYearID
        }).done(function(res) {
            if (!res.success) return;
            const amount = res.transport_fee || 0;
            $('#regFeeAmount').val(amount);
            $('#regFeeDisplay').val(formatMoney(amount) + ' TZS');
            $('#metaFee').text(formatMoney(amount) + ' TZS');
            if (Array.isArray(res.pickup_points)) {
                const current = $('#regPickup').val();
                $('#regPickup').empty().append('<option value="">Select pickup</option>');
                res.pickup_points.forEach(function(p) {
                    $('#regPickup').append(
                        $('<option>').val(p.id).text(p.name).prop('selected', String(p.id) === String(current || ''))
                    );
                });
            }
        });
    }

    function applyStudent(student, existing) {
        closeMatches();
        resetSteps();
        $('#regStudentID').val(student.studentID);
        $('#previewPhoto').attr('src', student.photo);
        $('#previewName').text(student.full_name || '—');
        $('#previewSchool').text(student.school || '—');
        $('#previewClass').text(student.class_name || '—');
        $('#previewStudentId').text(student.admission_number || student.studentID);
        $('#previewParent').text(student.parent_contact || '—');
        $('#studentPreview').addClass('is-visible').removeClass('is-active is-registered');
        $('#registerStudentBtn').text('Register');

        const alreadyRegistered = !!(existing && (existing.is_registered || ['Active', 'Inactive'].indexOf(existing.status) !== -1));

        if (alreadyRegistered) {
            pendingExisting = null;
            $('#previewExisting').html('<span class="sx-tr-registered-badge">Registered</span>');
            $('#previewHint').text('This student is already registered for transport. Route selection is not allowed.');
            $('#studentPreview').addClass('is-registered');
            $('#registrationSteps').hide();
            showAlert('This student is already registered for transport.', 'warning');
            return;
        }

        $('#registrationSteps').show();
        if (existing && existing.status === 'Withdrawn') {
            pendingExisting = null;
            $('#previewExisting').text('Withdrawn previously · can re-register');
            $('#previewHint').text('Click here to open Assigned Route');
            showAlert('Student was withdrawn earlier. You can register again.', 'success');
            return;
        }

        pendingExisting = null;
        $('#previewExisting').text('Not registered');
        $('#previewHint').text('Click here to open Assigned Route');
        showAlert('Student found. Click the student card to open fields one by one.', 'success');
    }

    function applyExistingToForm(existing) {
        if (!existing) return;
        if (existing.route_id) {
            $('#regRoute').val(String(existing.route_id));
            $('#metaRoute').text($('#regRoute option:selected').text() || 'Selected');
            fillPickups($('#regPickup'), existing.route_id, existing.pickup_point_id);
            if (existing.pickup_point_id) {
                $('#metaPickup').text($('#regPickup option:selected').text() || 'Selected');
            }
            $('#regFeeAmount').val(existing.transport_fee || 0);
            $('#regFeeDisplay').val(formatMoney(existing.transport_fee || 0) + ' TZS');
            $('#metaFee').text(formatMoney(existing.transport_fee || 0) + ' TZS');
            loadRouteFee(existing.route_id);
        }
        $('#regPaymentStatus').val(existing.payment_status || 'Unpaid');
        $('#metaPayment').text(existing.payment_status || 'Unpaid');
        $('#regPassStatus').val(existing.pass_status || 'Not Issued');
        $('#metaPass').text(existing.pass_status || 'Not Issued');
    }

    let searchTimer = null;
    let searchRequest = null;
    let searchSeq = 0;

    function setSearchLoading(on) {
        $('#studentSearchField').toggleClass('is-loading', !!on);
    }

    function selectMatch(student) {
        setSearchLoading(true);
        $.get(urls.lookup, {
            student_id: student.admission_number || student.studentID,
            academic_yearID: academicYearID
        }).done(function(res) {
            if (res.success && res.student) {
                applyStudent(res.student, res.existing_registration);
                $('#studentIdInput').val(res.student.admission_number || res.student.full_name || '');
            } else {
                applyStudent(student, null);
                $('#studentIdInput').val(student.admission_number || student.full_name || '');
            }
        }).fail(function() {
            applyStudent(student, null);
            $('#studentIdInput').val(student.admission_number || student.full_name || '');
        }).always(function() {
            setSearchLoading(false);
            closeMatches();
        });
    }

    function clearSelectedStudentQuiet() {
        if ($('#regStudentID').val()) {
            $('#regStudentID').val('');
            $('#studentPreview').removeClass('is-visible is-active');
            resetSteps();
        }
    }

    function showNotFound(query) {
        const $box = $('#studentMatches').empty();
        $box.append(
            $('<div class="sx-tr-match-empty"></div>').append(
                $('<div>').text('Student not found'),
                $('<small>').text('No match for “' + query + '”. Try another ID, admission number, or name.')
            )
        );
        $box.addClass('is-visible');
    }

    function renderMatches(matches) {
        const $box = $('#studentMatches').empty();
        if (!matches || !matches.length) {
            closeMatches();
            return;
        }
        matches.forEach(function(s) {
            const $btn = $('<button type="button" class="sx-tr-match-item"></button>');
            $btn.append($('<img>').attr('src', s.photo).attr('alt', ''));
            $btn.append(
                $('<div>').append(
                    $('<strong>').text(s.full_name || '—'),
                    $('<div class="small text-muted">').text(
                        (s.admission_number || s.studentID) + ' · ' + (s.class_name || '—')
                    )
                )
            );
            $btn.on('click', function() {
                selectMatch(s);
            });
            $box.append($btn);
        });
        $box.addClass('is-visible');
    }

    function liveSearchStudents() {
        const query = $.trim($('#studentIdInput').val());
        if (searchRequest && searchRequest.readyState !== 4) {
            searchRequest.abort();
        }

        if (!query) {
            setSearchLoading(false);
            closeMatches();
            if ($('#regStudentID').val()) {
                resetPreview();
            }
            return;
        }

        // Allow single-digit IDs; require 2+ chars for name search
        if (!/^\d+$/.test(query) && query.length < 2) {
            setSearchLoading(false);
            closeMatches();
            return;
        }

        const seq = ++searchSeq;
        setSearchLoading(true);

        searchRequest = $.get(urls.lookup, {
            q: query,
            student_id: query,
            academic_yearID: academicYearID
        }).done(function(res) {
            if (seq !== searchSeq) return;

            if (!res.success) {
                clearSelectedStudentQuiet();
                showNotFound(query);
                return;
            }

            if (res.match_type === 'multiple') {
                clearSelectedStudentQuiet();
                if (!res.matches || !res.matches.length) {
                    showNotFound(query);
                    return;
                }
                renderMatches(res.matches);
                return;
            }

            if (res.student) {
                // Exact / single match: show one result; auto-select on exact ID/admission
                if (res.match_type === 'exact') {
                    applyStudent(res.student, res.existing_registration);
                    closeMatches();
                } else {
                    renderMatches([res.student]);
                }
                return;
            }

            clearSelectedStudentQuiet();
            showNotFound(query);
        }).fail(function(xhr) {
            if (seq !== searchSeq) return;
            if (xhr.statusText === 'abort') return;
            clearSelectedStudentQuiet();
            if (xhr.status === 404) {
                showNotFound(query);
            } else {
                showNotFound(query);
            }
        }).always(function() {
            if (seq === searchSeq) {
                setSearchLoading(false);
            }
        });
    }

    $('#studentIdInput').on('input', function() {
        if ($('#regStudentID').val()) {
            $('#regStudentID').val('');
            $('#studentPreview').removeClass('is-visible is-active');
            resetSteps();
        }
        closeMatches();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(liveSearchStudents, 280);
    });

    $('#studentIdInput').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            liveSearchStudents();
        }
    });

    $('#studentPreview').on('click', function() {
        if (!$(this).hasClass('is-visible')) return;
        if ($(this).hasClass('is-registered')) {
            showAlert('This student is already registered for transport.', 'warning');
            return;
        }
        openNextField();
        if (pendingExisting && unlockedThrough === 0) {
            applyExistingToForm(pendingExisting);
        }
    });

    $(document).on('click', '[data-open-step]', function(e) {
        e.preventDefault();
        const step = $(this).data('open-step');
        const idx = stepOrder.indexOf(step);
        if (idx < 0) return;
        if (idx > unlockedThrough) {
            showAlert('Open the previous field first by clicking the student card or completing the current step.', 'warning');
            return;
        }
        openStep(step);
        // Clicking an unlocked step also reveals the next one.
        if (idx < stepOrder.length - 1) {
            unlockStep(idx + 1);
        }
    });

    $('#regRoute').on('change', function() {
        const routeId = $(this).val();
        const label = $('#regRoute option:selected').text();
        $('#metaRoute').text(routeId ? label : 'Not selected');
        fillPickups($('#regPickup'), routeId, null);
        $('#metaPickup').text('Optional');
        loadRouteFee(routeId);
        if (routeId) {
            unlockStep(stepOrder.indexOf('pickup'));
            openStep('pickup');
        }
    });

    $('#regPickup').on('change', function() {
        const pickupId = $(this).val();
        $('#metaPickup').text(pickupId ? $('#regPickup option:selected').text() : 'Optional');
        if (pickupId) {
            unlockStep(stepOrder.indexOf('fee'));
            openStep('fee');
        }
    });

    $('#skipPickupBtn').on('click', function() {
        unlockStep(stepOrder.indexOf('fee'));
        openStep('fee');
    });

    $('#regPaymentStatus').on('change', function() {
        $('#metaPayment').text($(this).val() || 'Unpaid');
        unlockStep(stepOrder.indexOf('pass'));
        openStep('pass');
    });

    $('#regPassStatus').on('change', function() {
        $('#metaPass').text($(this).val() || 'Not Issued');
        unlockStep(stepOrder.indexOf('submit'));
        openStep('submit');
    });

    $('#transportRegisterForm').on('submit', function(e) {
        e.preventDefault();
        if (!$('#regStudentID').val()) {
            showAlert('Search and select a student first.', 'warning');
            return;
        }
        if ($('#studentPreview').hasClass('is-registered')) {
            showAlert('This student is already registered for transport.', 'warning');
            return;
        }
        if (!$('#regRoute').val()) {
            showAlert('Select an assigned route.', 'warning');
            unlockStep(0);
            openStep('route');
            return;
        }

        const payload = {
            _token: csrf,
            studentID: $('#regStudentID').val(),
            academic_yearID: academicYearID,
            transport_route_id: $('#regRoute').val(),
            transport_pickup_point_id: $('#regPickup').val() || null,
            payment_status: $('#regPaymentStatus').val(),
            pass_status: $('#regPassStatus').val(),
            notes: $('#regNotes').val()
        };

        $('#registerStudentBtn').prop('disabled', true);
        $.post(urls.store, payload).done(function(res) {
            if (!res.success) {
                showAlert(res.message || 'Registration failed.', 'danger');
                return;
            }
            showAlert(res.message || 'Registered.', 'success');
            setTimeout(function() { window.location.reload(); }, 700);
        }).fail(function(xhr) {
            showAlert((xhr.responseJSON && xhr.responseJSON.message) || 'Registration failed.', 'danger');
        }).always(function() {
            $('#registerStudentBtn').prop('disabled', false);
        });
    });

    let viewEditPayload = null;

    $(document).on('click', '.btn-view-reg', function() {
        const $btn = $(this);
        viewEditPayload = {
            id: $btn.data('id'),
            route: $btn.data('route'),
            pickup: $btn.data('pickup'),
            payment: $btn.data('payment'),
            pass: $btn.data('pass'),
            status: $btn.data('status'),
            notes: $btn.data('notes') || ''
        };
        if ($btn.data('status') !== 'Withdrawn') {
            $('#viewPrintBtn')
                .attr('href', urls.printPass.replace('__ID__', $btn.data('id')))
                .show();
        } else {
            $('#viewPrintBtn').hide().attr('href', '#');
        }
        const fullName = $btn.data('full-name') || '—';
        const studentId = $btn.data('student-id') || '—';
        $('#viewPhoto').attr('src', $btn.data('photo'));
        $('#viewFullName').text(fullName);
        $('#viewStudentId').text(studentId);
        $('#viewFullNameCell').text(fullName);
        $('#viewStudentIdCell').text(studentId);
        $('#viewSchool').text($btn.data('school') || '—');
        $('#viewClass').text($btn.data('class') || '—');
        $('#viewParent').text($btn.data('parent') || '—');
        $('#viewRoute').text($btn.data('route-name') || '—');
        $('#viewPickup').text($btn.data('pickup-name') || '—');
        $('#viewFee').text(($btn.data('fee') || '0') + ' TZS');
        $('#viewPayment').text($btn.data('payment') || '—');
        $('#viewPass').text($btn.data('pass') || '—');
        $('#viewPassCode').text($btn.data('pass-code') || 'Not issued');
        $('#viewStatus').text($btn.data('status') || '—');
        $('#viewNotes').text($btn.data('notes') || '—');
        const withdrawReason = $btn.data('withdraw-reason') || '';
        if ($btn.data('status') === 'Withdrawn' && withdrawReason) {
            $('#viewWithdrawReason').text(withdrawReason);
            $('#viewWithdrawReasonRow').show();
        } else {
            $('#viewWithdrawReason').text('—');
            $('#viewWithdrawReasonRow').hide();
        }
        const modal = new bootstrap.Modal(document.getElementById('viewRegistrationModal'));
        modal.show();
    });

    $('#viewEditBtn').on('click', function() {
        if (!viewEditPayload) return;
        const viewModalEl = document.getElementById('viewRegistrationModal');
        const viewModal = bootstrap.Modal.getInstance(viewModalEl);
        if (viewModal) viewModal.hide();
        openEditRegistration(viewEditPayload);
    });

    function openEditRegistration(data) {
        $('#editRegId').val(data.id);
        $('#editRoute').val(String(data.route || ''));
        fillPickups($('#editPickup'), data.route, data.pickup);
        $('#editPayment').val(data.payment);
        $('#editPass').val(data.pass);
        $('#editStatus').val(data.status);
        $('#editNotes').val(data.notes || '');
        const modal = new bootstrap.Modal(document.getElementById('editRegistrationModal'));
        modal.show();
    }

    $(document).on('click', '.btn-edit-reg', function() {
        const $btn = $(this);
        openEditRegistration({
            id: $btn.data('id'),
            route: $btn.data('route'),
            pickup: $btn.data('pickup'),
            payment: $btn.data('payment'),
            pass: $btn.data('pass'),
            status: $btn.data('status'),
            notes: $btn.data('notes') || ''
        });
    });

    $('#editRoute').on('change', function() {
        fillPickups($('#editPickup'), $(this).val(), null);
    });

    $('#editRegistrationForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#editRegId').val();
        const url = urls.update.replace('__ID__', id);
        $.post(url, {
            _token: csrf,
            transport_route_id: $('#editRoute').val(),
            transport_pickup_point_id: $('#editPickup').val() || null,
            payment_status: $('#editPayment').val(),
            pass_status: $('#editPass').val(),
            status: $('#editStatus').val(),
            notes: $('#editNotes').val()
        }).done(function(res) {
            if (!res.success) {
                showAlert(res.message || 'Update failed.', 'danger');
                return;
            }
            showAlert(res.message || 'Updated.', 'success');
            setTimeout(function() { window.location.reload(); }, 600);
        }).fail(function(xhr) {
            showAlert((xhr.responseJSON && xhr.responseJSON.message) || 'Update failed.', 'danger');
        });
    });

    function postPassAction(urlTemplate, id, successMessage) {
        const url = urlTemplate.replace('__ID__', id);
        $.post(url, { _token: csrf }).done(function(res) {
            if (!res.success) {
                showAlert(res.message || 'PASS action failed.', 'danger');
                return;
            }
            showAlert(res.message || successMessage, 'success');
            if (res.print_url) {
                setTimeout(function() {
                    window.open(res.print_url, '_blank');
                    window.location.reload();
                }, 500);
            } else {
                setTimeout(function() { window.location.reload(); }, 600);
            }
        }).fail(function(xhr) {
            showAlert((xhr.responseJSON && xhr.responseJSON.message) || 'PASS action failed.', 'danger');
        });
    }

    $(document).on('click', '.btn-issue-pass', function() {
        postPassAction(urls.issuePass, $(this).data('id'), 'PASS issued.');
    });
    $(document).on('click', '.btn-activate-pass', function() {
        postPassAction(urls.activatePass, $(this).data('id'), 'PASS activated.');
    });
    $(document).on('click', '.btn-suspend-pass', function() {
        postPassAction(urls.suspendPass, $(this).data('id'), 'PASS suspended.');
    });

    $(document).on('click', '.btn-withdraw-reg', function() {
        $('#withdrawRegId').val($(this).data('id'));
        $('#withdrawReason').val('');
        const modal = new bootstrap.Modal(document.getElementById('withdrawRegistrationModal'));
        modal.show();
    });

    $('#withdrawRegistrationForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#withdrawRegId').val();
        const reason = $.trim($('#withdrawReason').val());
        if (!reason || reason.length < 3) {
            showAlert('Enter a withdraw reason.', 'warning');
            return;
        }
        const url = urls.destroy.replace('__ID__', id);
        $.post(url, {
            _token: csrf,
            withdraw_reason: reason
        }).done(function(res) {
            if (!res.success) {
                showAlert(res.message || 'Withdraw failed.', 'danger');
                return;
            }
            showAlert(res.message || 'Withdrawn.', 'success');
            setTimeout(function() { window.location.reload(); }, 600);
        }).fail(function(xhr) {
            showAlert((xhr.responseJSON && xhr.responseJSON.message) || 'Withdraw failed.', 'danger');
        });
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.sx-tr-search-wrap').length) {
            closeMatches();
        }
    });
})();
</script>
@endpush
