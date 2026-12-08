@extends('layouts.teacher_corp')

@php
    $cmPageTitle = 'Class Management' . (!empty($subclassDisplayName) ? ' — ' . $subclassDisplayName : '');
@endphp
@section('title', 'Class Management - ShuleXpert')
@section('page_title', $cmPageTitle)
@section('page_breadcrumb', 'Class / Class Management')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    /* Class Management, brand color scheme */
    .class-mgmt-page {
        --cm-white: #FFFFFF;
        --cm-red: #940000;
        --cm-soft: #FFF5F5;
        --cm-header-gradient: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
        font-family: 'Century Gothic', CenturyGothic, AppleGothic, sans-serif;
        background: var(--cm-white);
    }
    .class-mgmt-page *:not(.fa):not(.bi) {
        font-family: 'Century Gothic', CenturyGothic, AppleGothic, sans-serif;
    }

    .bg-primary-custom,
    .class-mgmt-page .card-header.bg-primary-custom {
        background: var(--cm-header-gradient) !important;
        color: var(--cm-red) !important;
        border-bottom: 1px solid #f0e0e0 !important;
    }

    .text-primary-custom {
        color: #940000 !important;
    }

    .enrollment-inactive-row {
        background-color: #eceff1 !important;
        opacity: 0.75;
        color: #607d8b;
    }
    .enrollment-status-badge { font-size: 0.7rem; vertical-align: middle; }

    .border-primary-custom {
        border-color: #940000 !important;
    }

    .btn-primary-custom {
        background-color: #940000;
        border-color: #940000;
        color: #ffffff;
    }

    .btn-primary-custom:hover {
        background-color: #7a0000;
        border-color: #7a0000;
        color: #ffffff;
    }

    .class-mgmt-page .card {
        background: #FFFFFF;
        border-color: #f0e0e0;
    }

    .class-mgmt-page .widget-card:hover {
        background: #FFF5F5;
        box-shadow: 0 8px 25px rgba(148, 0, 0, 0.12) !important;
    }

    /*
     * Modals (outside .class-mgmt-page after corp migration):
     * Solid maroon headers + white titles, black body text.
     * Fixes white-on-pink titles and GXON grey body copy (151,161,192).
     */
    .modal .modal-header.bg-primary-custom,
    .modal .modal-header.view-student-modal-header,
    .class-mgmt-page .modal-header.bg-primary-custom {
        background: #940000 !important;
        color: #ffffff !important;
        border-bottom: none !important;
        border-radius: 0 !important;
    }
    .modal .modal-header.bg-primary-custom .modal-title,
    .modal .modal-header.bg-primary-custom.text-white,
    .modal .modal-header.bg-primary-custom .text-white,
    .modal .modal-header.bg-primary-custom i,
    .modal .modal-header.view-student-modal-header .modal-title,
    .modal .modal-header.view-student-modal-header .text-white,
    .class-mgmt-page .modal-header.bg-primary-custom .modal-title,
    .class-mgmt-page .modal-header.bg-primary-custom .close {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }
    .modal .modal-header.bg-primary-custom .btn-close,
    .modal .modal-header.view-student-modal-header .btn-close {
        filter: invert(1) grayscale(100%);
        opacity: 0.9;
    }
    .modal .modal-content {
        border-radius: 0 !important;
        border: 1px solid #e6e6e6;
    }
    .modal .modal-footer {
        background: #fff;
        border-top: 1px solid #eee;
    }

    /* Body / table / form text must be readable (not GXON placeholder grey) */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .modal-body {
        color: #111111 !important;
        background: #ffffff !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .modal-body :is(
        p, span, div, li, td, label, .form-label, .col-form-label,
        h1, h2, h3, h4, h5, h6, strong, b, dt, dd, legend
    ):not(.btn):not(.btn *):not(.badge):not(.badge *):not(.alert):not(.alert *):not(i):not(.bi):not(.fa):not([class*="text-success"]):not([class*="text-danger"]):not([class*="text-warning"]):not([class*="text-info"]):not([class*="text-primary"]):not(.text-primary-custom):not(.bg-success):not(.bg-success *):not(.bg-info):not(.bg-info *):not(.bg-warning):not(.bg-warning *):not(.bg-danger):not(.bg-danger *):not(.bg-primary):not(.bg-primary *) {
        color: #111111 !important;
        -webkit-text-fill-color: #111111 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .modal-body :is(.text-muted, .form-text, small.text-muted, .help-block) {
        color: #262626 !important;
        -webkit-text-fill-color: #262626 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .table,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .table td,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .table th {
        color: #111111 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal :is(
        .dataTables_wrapper, .dataTables_info, .dataTables_length, .dataTables_filter,
        .dataTables_paginate, .paginate_button, .select2-selection__rendered,
        .select2-results__option, .form-select, .form-control
    ) {
        color: #111111 !important;
        -webkit-text-fill-color: #111111 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .form-control:not(:placeholder-shown),
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .form-select:not(:has(option:checked[value=""])) {
        color: #000000 !important;
        -webkit-text-fill-color: #000000 !important;
    }
    .modal .table thead.bg-primary-custom th,
    .modal .table thead.bg-primary-custom.text-white th,
    .modal thead.bg-primary-custom th,
    .class-mgmt-page thead.bg-primary-custom th {
        background: #fff5f5 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        border-color: #f0e0e0 !important;
        font-weight: 800 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal .table thead:not(.bg-dark) th {
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800 !important;
        background: #fff5f5 !important;
        border-color: #f0e0e0 !important;
    }
    .modal .nav-tabs .nav-link,
    .class-mgmt-page .nav-tabs .nav-link {
        color: #940000 !important;
    }
    .modal .nav-tabs .nav-link.active,
    .class-mgmt-page .nav-tabs .nav-link.active {
        background: #fff5f5 !important;
        color: #940000 !important;
        font-weight: 700;
        border-color: #f0e0e0 #f0e0e0 #ffffff !important;
    }
    .modal .nav-tabs .nav-link:hover,
    .class-mgmt-page .nav-tabs .nav-link:hover {
        background: #fff5f5;
        color: #940000 !important;
    }
    .class-mgmt-page .table thead th {
        background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
        color: #940000;
        border-color: #f0e0e0;
    }
    .class-mgmt-page .table tbody tr:hover {
        background: #FFF5F5;
    }
    .class-mgmt-page .card-header.bg-primary-custom {
        color: #940000 !important;
        background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%) !important;
    }

    /* Dark theme: keep modal body readable */
    html[data-sx-theme="dark"] .modal .modal-body,
    html[data-bs-theme="dark"] .modal .modal-body {
        background: #1a1a1a !important;
        color: #f2eaea !important;
    }
    html[data-sx-theme="dark"] .modal .modal-body :is(p, span, div, li, td, th, label, h5, h6, small),
    html[data-bs-theme="dark"] .modal .modal-body :is(p, span, div, li, td, th, label, h5, h6, small) {
        color: #f2eaea !important;
        -webkit-text-fill-color: #f2eaea !important;
    }
    html[data-sx-theme="dark"] .modal .modal-footer,
    html[data-bs-theme="dark"] .modal .modal-footer {
        background: #1a1a1a;
        border-top-color: #3a2a2a;
    }
    .class-mgmt-page .attendance-device-bar {
        background: #FFF5F5;
        border: 1px solid #f0e0e0;
        border-radius: 4px;
        padding: 12px 16px;
    }

    /* View Student Modal */
    .view-student-modal-content {
        background: #FFFFFF;
        border: 1px solid #f0e0e0;
        border-radius: 0;
    }
    .view-student-modal-header {
        background: #940000 !important;
        color: #ffffff !important;
        border-bottom: none;
        border-radius: 0;
    }
    .view-student-modal-header .modal-title {
        color: #ffffff !important;
        font-weight: 600;
    }
    .view-student-modal-header .close,
    .view-student-modal-header .btn-close {
        color: #ffffff !important;
        opacity: 1;
    }
    .view-student-modal-body {
        overflow-y: scroll !important;
        max-height: 75vh;
        min-height: 70vh;
        background: #FFFFFF;
        scrollbar-width: thin;
        scrollbar-color: #940000 #FFF5F5;
    }
    .view-student-modal-body::-webkit-scrollbar {
        width: 10px;
    }
    .view-student-modal-body::-webkit-scrollbar-track {
        background: #FFF5F5;
    }
    .view-student-modal-body::-webkit-scrollbar-thumb {
        background: #940000;
        border-radius: 5px;
        border: 2px solid #FFF5F5;
    }
    .view-student-modal-footer {
        background: #FFFFFF;
        border-top: 1px solid #f0e0e0;
        border-radius: 0;
    }

    #viewStudentModal .school-details-card {
        background: #FFFFFF;
        padding: 25px;
    }
    #viewStudentModal .school-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding: 15px;
        border-bottom: 2px solid #940000;
        background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
    }
    #viewStudentModal .school-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #940000;
        margin: 0;
    }
    #viewStudentModal .school-logo-preview {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        background: #FFF5F5;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 2px solid #940000;
    }
    #viewStudentModal .school-logo-preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }
    #viewStudentModal .school-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        padding: 0 15px 15px;
    }
    #viewStudentModal .info-item {
        display: flex;
        align-items: flex-start;
        padding: 12px;
        background: #FFFFFF;
        border: 1px solid #f0e0e0;
        border-radius: 0;
    }
    #viewStudentModal .info-item:hover {
        background: #FFF5F5;
    }
    #viewStudentModal .info-item i {
        color: #940000;
        margin-right: 10px;
        margin-top: 3px;
        font-size: 18px;
        width: 20px;
    }
    #viewStudentModal .info-item-label {
        font-size: 0.75rem;
        color: #940000;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
        font-weight: 600;
    }
    #viewStudentModal .info-item-value {
        font-size: 0.95rem;
        color: #212529;
        font-weight: 500;
    }
    #viewStudentModal #studentDetailsTabs {
        border-bottom: 2px solid #940000;
        padding: 0 15px;
        background: #FFFFFF;
    }
    #viewStudentModal #studentDetailsTabs .nav-link {
        color: #940000;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
    }
    #viewStudentModal #studentDetailsTabs .nav-link.active {
        background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
        color: #940000;
        font-weight: 600;
        border-bottom: 3px solid #940000;
    }
    #viewStudentModal #studentDetailsTabs .nav-link:hover {
        background: #FFF5F5;
        color: #940000;
    }

    .widget-card {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }

    .widget-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(148, 0, 0, 0.12) !important;
    }

    /* Widget grid spacing (Bootstrap 4 safe, no gx/gy) */
    .class-mgmt-widgets {
        margin-left: -8px;
        margin-right: -8px;
    }
    .class-mgmt-widgets > [class*="col-"] {
        padding-left: 8px;
        padding-right: 8px;
        margin-bottom: 16px;
    }

    @media (max-width: 767.98px) {
        .class-mgmt-widgets {
            margin-left: -6px;
            margin-right: -6px;
        }
        .class-mgmt-widgets > [class*="col-"] {
            padding-left: 6px;
            padding-right: 6px;
            margin-bottom: 12px;
        }
        .class-mgmt-widgets .widget-card .card-body {
            padding: 0.85rem 0.5rem;
        }
        .class-mgmt-widgets .widget-card .mb-3 {
            margin-bottom: 0.5rem !important;
        }
        .class-mgmt-widgets .widget-card i {
            font-size: 2rem !important;
        }
        .class-mgmt-widgets .widget-card .card-title {
            font-size: 0.85rem;
            line-height: 1.25;
        }
        .class-mgmt-widgets .widget-card small {
            font-size: 0.7rem;
            display: block;
            line-height: 1.2;
        }
    }

    .exam-item:hover {
        background-color: #FFF5F5 !important;
    }

    .exam-item.active {
        background-color: #FFF5F5 !important;
        font-weight: 600;
        color: #940000;
    }

    /* Pulse animation for live sync indicator */
    .pulse-animation {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }

    /* Scrollbar for Modals */
    #teacherSubjectElectionModal .modal-body,
    #subjectManagementModal .modal-body {
        overflow-y: auto !important;
        max-height: 80vh;
        scrollbar-width: thin;
    }

    #teacherSubjectElectionModal .modal-body::-webkit-scrollbar,
    #subjectManagementModal .modal-body::-webkit-scrollbar {
        width: 8px;
        display: block !important;
    }

    #teacherSubjectElectionModal .modal-body::-webkit-scrollbar-track,
    #subjectManagementModal .modal-body::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    #teacherSubjectElectionModal .modal-body::-webkit-scrollbar-thumb,
    #subjectManagementModal .modal-body::-webkit-scrollbar-thumb {
        background: #940000;
        border-radius: 4px;
    }

    /* Responsive Table to Cards on Mobile */
    @media (max-width: 767.98px) {
        .mobile-card-table thead {
            display: none !important;
        }

        .mobile-card-table tbody tr {
            display: block;
            background: #ffffff;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            padding: 15px;
            border: 1px solid #e9ecef;
            position: relative;
        }

        .mobile-card-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .mobile-card-table tbody td:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        /* Make the TD act like a row with label */
        .mobile-card-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #6c757d;
            margin-right: 15px;
            flex-shrink: 0;
            display: block;
            min-width: 80px;
        }

        /* Full width for select dropdowns on mobile */
        .mobile-card-table tbody td select.attendance-status,
        .mobile-card-table tbody td input[type="text"] {
            width: 100% !important;
            max-width: 100% !important;
        }

        /* Specific layout for the photo and name to look like a header */
        .mobile-card-table tbody td.student-info-col {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 15px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 12px;
            margin-bottom: 8px;
        }

        .mobile-card-table tbody td.student-info-col::before {
            display: none;
        }

        .mobile-card-table tbody td.action-col {
            display: block;
            text-align: left;
        }

        .mobile-card-table tbody td.action-col::before {
            margin-bottom: 8px;
        }

        .mobile-card-table .dataTables_wrapper .row {
            margin-left: 0;
            margin-right: 0;
        }

        /* Hide stuff on mobile to put them inside accordion */
        .mobile-card-table tbody td.mobile-hide {
            display: none;
        }

        .mobile-card-table tbody td.mobile-show {
            display: block;
        }

        .mobile-card-table tbody td.mobile-action-bar {
            padding: 0;
            border: none;
        }
    }

    @media (min-width: 768px) {
        .desktop-hide {
            display: none !important;
        }
    }

    /* Corp action grid (replaces old shadow widget cards) */
    .sx-teacher-classmgmt .sx-class-panel {
        background: #fff !important;
        border: 1px solid #e6e6e6 !important;
        border-radius: 0 !important;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important;
        border-top: 4px solid #940000 !important;
        padding: 1rem 1.1rem;
    }
    .sx-teacher-classmgmt .sx-action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 0.55rem;
    }
    .sx-teacher-classmgmt .sx-action-btn {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
        min-height: 92px;
        padding: 0.85rem 0.95rem;
        border: 1px solid #e6e6e6;
        border-top: 3px solid #940000;
        background: #fff;
        color: #111;
        text-align: left;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
        width: 100%;
    }
    .sx-teacher-classmgmt .sx-action-btn:hover {
        background: #fcf7f7;
        border-color: #940000;
    }
    .sx-teacher-classmgmt .sx-action-btn i {
        color: #940000;
        font-size: 1.25rem;
        line-height: 1;
    }
    .sx-teacher-classmgmt .sx-action-btn .t {
        font-size: 0.88rem;
        font-weight: 800;
        color: #111;
        line-height: 1.25;
    }
    .sx-teacher-classmgmt .sx-action-btn .d {
        font-size: 0.72rem;
        color: #666;
        line-height: 1.3;
        font-weight: 500;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt p,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt small,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt strong,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt label,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt td,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt h5,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-teacher-classmgmt h6 {
        color: #000 !important;
    }
    html[data-sx-theme="dark"] .sx-teacher-classmgmt .sx-class-panel,
    html[data-bs-theme="dark"] .sx-teacher-classmgmt .sx-class-panel,
    html[data-sx-theme="dark"] .sx-teacher-classmgmt .sx-action-btn,
    html[data-bs-theme="dark"] .sx-teacher-classmgmt .sx-action-btn {
        background: #1a1a1a !important;
        border-color: #3a2a2a !important;
        color: #f0eaea !important;
    }
    html[data-sx-theme="dark"] .sx-teacher-classmgmt .sx-action-btn:hover,
    html[data-bs-theme="dark"] .sx-teacher-classmgmt .sx-action-btn:hover {
        background: #241818 !important;
        border-color: #940000 !important;
    }
    html[data-sx-theme="dark"] .sx-teacher-classmgmt .sx-action-btn .t,
    html[data-bs-theme="dark"] .sx-teacher-classmgmt .sx-action-btn .t {
        color: #fff !important;
    }
    html[data-sx-theme="dark"] .sx-teacher-classmgmt .sx-action-btn .d,
    html[data-bs-theme="dark"] .sx-teacher-classmgmt .sx-action-btn .d {
        color: #c9b4b8 !important;
    }
    .sx-teacher-classmgmt .modal-content { border-radius: 0 !important; }

</style>
@endpush

@section('content')
<div class="container-fluid mt-1 class-mgmt-page sx-teacher-classmgmt">
    <!-- Action Widgets -->
    <div class="sx-class-panel mb-3">
        @if(!empty($decryptedSubclassID) && empty($isCoordinatorView))
        <div class="sx-action-grid mb-2">
            <button type="button" class="sx-action-btn" id="quickRegisterStudentBtn">
                <i class="bi bi-lightning-charge-fill"></i>
                <span class="t">Quick Registration</span>
                <span class="d">Register into {{ $subclassDisplayName ?? 'this stream' }}</span>
            </button>
            <button type="button" class="sx-action-btn" id="quickTemplateDownloadBtn">
                <i class="bi bi-download"></i>
                <span class="t">Quick Template</span>
                <span class="d">Excel for this stream</span>
            </button>
            <button type="button" class="sx-action-btn" id="quickImportStudentBtn">
                <i class="bi bi-file-earmark-excel"></i>
                <span class="t">Quick Import</span>
                <span class="d">Import &amp; enroll here</span>
            </button>
            <button type="button" class="sx-action-btn" id="teacherEnrollStudentBtn">
                <i class="bi bi-person-check-fill"></i>
                <span class="t">Enroll Student</span>
                <span class="d">Enroll / manage class roster</span>
            </button>
        </div>
        @endif
        <div class="sx-action-grid">
            <button type="button" class="sx-action-btn" id="viewStudentsBtn">
                <i class="bi bi-people"></i>
                <span class="t">View Students</span>
                <span class="d">View all class students</span>
            </button>
            <button type="button" class="sx-action-btn" id="viewParentsBtn">
                <i class="bi bi-person-badge"></i>
                <span class="t">View Parents</span>
                <span class="d">View all parents</span>
            </button>
            <button type="button" class="sx-action-btn" id="viewResultsBtn">
                <i class="bi bi-clipboard-data"></i>
                <span class="t">View Results</span>
                <span class="d">View student results</span>
            </button>
            <button type="button" class="sx-action-btn" id="systemAttendanceBtn">
                <i class="bi bi-calendar-check"></i>
                <span class="t">System Attendance</span>
                <span class="d">Manual attendance marking</span>
            </button>
            <button type="button" class="sx-action-btn" id="fingerprintAttendanceBtn">
                <i class="bi bi-fingerprint"></i>
                <span class="t">Fingerprint Attendance</span>
                <span class="d">Live &amp; report from Local Agent</span>
            </button>
            <button type="button" class="sx-action-btn" id="sendAttendanceSmsBtn">
                <i class="bi bi-chat-dots"></i>
                <span class="t">Send Attendance SMS</span>
                <span class="d">Notify parents by SMS</span>
            </button>
            <button type="button" class="sx-action-btn" id="subjectManagementBtn">
                <i class="bi bi-book"></i>
                <span class="t">Subject Management</span>
                <span class="d">Manage class subjects</span>
            </button>
            <button type="button" class="sx-action-btn" id="teacherSignatureBtn">
                <i class="bi bi-pen"></i>
                <span class="t">Teacher Signature</span>
                <span class="d" id="teacherSignatureWidgetHint">
                    @if(!empty($teacherHasSignature))
                        Ready, View / Edit / Delete
                    @else
                        Add your signature for reports
                    @endif
                </span>
            </button>
        </div>
    </div>
</div>

{{-- Teacher Signature Modal --}}
<div class="modal fade" id="teacherSignatureModal" tabindex="-1" role="dialog" aria-labelledby="teacherSignatureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="teacherSignatureModalLabel">
                    <i class="bi bi-pen"></i> Teacher Signature
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="teacherSigViewBlock" style="{{ !empty($teacherHasSignature) ? '' : 'display:none;' }}">
                    <p class="text-muted mb-2">Your uploaded signature (used on individual student reports):</p>
                    <div class="text-center border rounded p-3 mb-3 bg-light">
                        <img id="teacherSigPreviewImg" src="{{ $teacherSignatureUrl ?? '' }}" alt="Signature"
                             style="max-height:120px; max-width:100%; {{ empty($teacherHasSignature) ? 'display:none;' : '' }}">
                        <p id="teacherSigEmptyPreview" class="text-muted mb-0" style="{{ !empty($teacherHasSignature) ? 'display:none;' : '' }}">No signature</p>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center" style="gap:8px;">
                        <button type="button" class="btn btn-primary" id="teacherSigEditBtn">
                            <i class="bi bi-pencil"></i> Edit / Replace
                        </button>
                        <button type="button" class="btn btn-danger" id="teacherSigDeleteBtn">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
                <div id="teacherSigUploadBlock" style="{{ !empty($teacherHasSignature) ? 'display:none;' : '' }}">
                    <p class="text-muted mb-2">Upload a clear PNG/JPG of your signature (max 5MB).</p>
                    <div class="form-group">
                        <label for="teacherSignatureFile">Signature file</label>
                        <input type="file" class="form-control-file" id="teacherSignatureFile" accept="image/png,image/jpeg,image/jpg,image/gif,image/webp,image/svg+xml">
                    </div>
                    <div class="text-center border rounded p-3 mb-2 bg-light" id="teacherSigLocalPreviewWrap" style="display:none;">
                        <img id="teacherSigLocalPreview" src="" alt="Preview" style="max-height:120px; max-width:100%;">
                    </div>
                    <button type="button" class="btn btn-success btn-block" id="teacherSigSaveBtn">
                        <i class="bi bi-upload"></i> Upload Signature
                    </button>
                    <button type="button" class="btn btn-link btn-block" id="teacherSigCancelEditBtn" style="display:none;">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Register Student Modal -->
<div class="modal fade" id="registerStudentModal" tabindex="-1" role="dialog"
    aria-labelledby="registerStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="registerStudentModalLabel">
                    <i class="bi bi-person-plus-fill"></i> Register New Student
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="registerStudentForm">
                <div class="modal-body">
                    @if(isset($isCoordinatorView) && $isCoordinatorView)
                        <input type="hidden" name="classID" value="{{ $decryptedClassID }}">
                        <input type="hidden" name="isCoordinator" value="true">
                    @else
                        <input type="hidden" name="subclassID" value="{{ $decryptedSubclassID }}">
                    @endif
                    <input type="hidden" name="schoolID" value="{{ Session::get('schoolID') }}">

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs mb-3" id="registerStudentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="student-info-tab" data-bs-toggle="tab" href="#student-info"
                                role="tab" aria-controls="student-info" aria-selected="true">
                                <i class="bi bi-person-fill"></i> Student Information
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="device-test-tab" data-bs-toggle="tab" href="#device-test" role="tab"
                                aria-controls="device-test" aria-selected="false">
                                <i class="bi bi-router-fill"></i> Device Connection Test
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="retrieve-users-tab" data-bs-toggle="tab" href="#retrieve-users"
                                role="tab" aria-controls="retrieve-users" aria-selected="false">
                                <i class="bi bi-download"></i> Retrieve Users from Device
                            </a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="registerStudentTabContent">
                        <!-- Student Information Tab -->
                        <div class="tab-pane fade show active" id="student-info" role="tabpanel"
                            aria-labelledby="student-info-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="first_name">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="middle_name">Middle Name</label>
                                        <input type="text" class="form-control" id="middle_name" name="middle_name">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gender">Gender <span class="text-danger">*</span></label>
                                        <select class="form-control" id="gender" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_birth">Date of Birth</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="admission_number">Admission Number</label>
                                        <input type="text" class="form-control" id="admission_number"
                                            name="admission_number" readonly placeholder="Auto-generated">
                                        <small class="form-text text-muted">Admission number will be generated
                                            automatically</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="admission_date">Admission Date</label>
                                        <input type="date" class="form-control" id="admission_date"
                                            name="admission_date">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="parentID">Parent/Guardian</label>
                                        <select class="form-control" id="parentID" name="parentID">
                                            <option value="">Select Parent (Optional)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            @if(isset($isCoordinatorView) && $isCoordinatorView)
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="subclassID">Assign to Subclass <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control" id="subclassID" name="subclassID" required>
                                                <option value="">Select Subclass</option>
                                            </select>
                                            <small class="form-text text-muted">Select the subclass to assign this student
                                                to</small>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="address">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="student_photo">Student Photo</label>
                                <input type="file" class="form-control-file" id="student_photo" name="photo"
                                    accept="image/*">
                                <small class="form-text text-muted">Max size: 2MB. Formats: JPG, JPEG, PNG</small>
                                <div id="student_photo_error" class="text-danger" style="display: none;"></div>
                            </div>

                            <!-- Health Information Section -->
                            <hr class="my-4">
                            <h6 class="mb-3 text-primary-custom"><i class="bi bi-heart-pulse"></i> Health Information
                            </h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tc_is_disabled"
                                            name="is_disabled" value="1">
                                        <label class="form-check-label" for="tc_is_disabled">
                                            Disabled
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tc_has_epilepsy"
                                            name="has_epilepsy" value="1">
                                        <label class="form-check-label" for="tc_has_epilepsy">
                                            Epilepsy/Seizure Disorder
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tc_has_allergies"
                                            name="has_allergies" value="1">
                                        <label class="form-check-label" for="tc_has_allergies">
                                            Allergies
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3" id="tcAllergiesDetailsContainer" style="display: none;">
                                <label for="tc_allergies_details">Allergies Details</label>
                                <textarea class="form-control" id="tc_allergies_details" name="allergies_details"
                                    rows="2" placeholder="Please specify the allergies"></textarea>
                            </div>
                        </div>

                        <!-- Device Connection Test Tab -->
                        <div class="tab-pane fade" id="device-test" role="tabpanel" aria-labelledby="device-test-tab">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="card-title mb-3 text-primary-custom">
                                        <i class="bi bi-router-fill"></i> Test Fingerprint Device Connection
                                    </h6>

                                    <div class="form-group">
                                        <label for="deviceTestSelect">Select Device</label>
                                        <select class="form-control" id="deviceTestSelect">
                                            <option value="">-- Select a registered device --</option>
                                        </select>
                                        <small class="form-text text-muted">Devices registered for your school</small>
                                    </div>

                                    <input type="hidden" id="device_ip" name="device_ip">
                                    <input type="hidden" id="device_port" name="device_port" value="4370">
                                    <input type="hidden" id="device_password" name="device_password" value="0">

                                    <button type="button" class="btn btn-primary-custom btn-block"
                                        id="testDeviceConnectionBtn">
                                        <i class="bi bi-wifi"></i> Test Connection
                                    </button>

                                    <!-- Connection Test Results -->
                                    <div id="connectionTestResults" class="mt-3" style="display: none;">
                                        <div class="alert" id="connectionTestAlert" role="alert">
                                            <div id="connectionTestMessage"></div>
                                        </div>
                                    </div>

                                    <small class="form-text text-muted mt-2">
                                        <i class="bi bi-info-circle"></i> Test connection to your registered ZKTeco device
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Retrieve Users from Device Tab -->
                        <div class="tab-pane fade" id="retrieve-users" role="tabpanel"
                            aria-labelledby="retrieve-users-tab">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="card-title mb-3 text-primary-custom">
                                        <i class="bi bi-download"></i> Retrieve Users from Fingerprint Device
                                    </h6>

                                    <div class="form-group">
                                        <label for="retrieveDeviceSelect">Select Device</label>
                                        <select class="form-control" id="retrieveDeviceSelect">
                                            <option value="">-- Select a registered device --</option>
                                        </select>
                                    </div>

                                    <input type="hidden" id="retrieve_device_ip" name="retrieve_device_ip">
                                    <input type="hidden" id="retrieve_device_port" name="retrieve_device_port" value="4370">
                                    <input type="hidden" id="retrieve_device_password" name="retrieve_device_password" value="0">

                                    <button type="button" class="btn btn-primary-custom btn-block"
                                        id="retrieveUsersBtn">
                                        <i class="bi bi-download"></i> Retrieve Users from Device
                                    </button>

                                    <!-- Retrieve Users Results -->
                                    <div id="retrieveUsersResults" class="mt-3" style="display: none;">
                                        <div class="alert" id="retrieveUsersAlert" role="alert">
                                            <div id="retrieveUsersMessage"></div>
                                        </div>

                                        <!-- Users List Table -->
                                        <div id="retrievedUsersTable" class="mt-3" style="display: none;">
                                            <h6 class="mb-2">Users Found on Device:</h6>
                                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                                <table class="table table-sm table-bordered table-striped">
                                                    <thead class="bg-primary-custom text-white">
                                                        <tr>
                                                            <th>UID</th>
                                                            <th>Name</th>
                                                            <th>Privilege</th>
                                                            <th>User ID</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="retrievedUsersList">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <small class="form-text text-muted mt-2">
                                        <i class="bi bi-info-circle"></i> Retrieve all users registered on the
                                        fingerprint device
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom">Register Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Register Parent Modal -->
<div class="modal fade" id="registerParentModal" tabindex="-1" role="dialog" aria-labelledby="registerParentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="registerParentModalLabel">
                    <i class="bi bi-people-fill"></i> Register Parent/Guardian
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="registerParentForm">
                <div class="modal-body">
                    <input type="hidden" name="schoolID" value="{{ Session::get('schoolID') }}">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="parent_first_name">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="parent_first_name" name="first_name"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="parent_middle_name">Middle Name</label>
                                <input type="text" class="form-control" id="parent_middle_name" name="middle_name">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="parent_last_name">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="parent_last_name" name="last_name" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="parent_gender">Gender</label>
                                <select class="form-control" id="parent_gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="parent_phone">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="parent_phone" name="phone" required
                                    pattern="^255[67]\d{8}$" maxlength="12" placeholder="255614863345">
                                <small class="form-text text-muted">Format: 255 + 6/7 + 8 digits (e.g., 255614863345 or
                                    255714863345)</small>
                                <div id="parent_phone_error" class="text-danger" style="display: none;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="parent_email">Email</label>
                                <input type="email" class="form-control" id="parent_email" name="email"
                                    pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                                <small class="form-text text-muted">Enter a valid email address</small>
                                <div id="parent_email_error" class="text-danger" style="display: none;"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="parent_occupation">Occupation</label>
                                <input type="text" class="form-control" id="parent_occupation" name="occupation">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="parent_national_id">National ID</label>
                                <input type="text" class="form-control" id="parent_national_id" name="national_id">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="parent_address">Address</label>
                                <textarea class="form-control" id="parent_address" name="address" rows="2"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="parent_photo">Parent Photo</label>
                        <input type="file" class="form-control-file" id="parent_photo" name="photo" accept="image/*">
                        <small class="form-text text-muted">Max size: 2MB. Formats: JPG, JPEG, PNG</small>
                        <div id="parent_photo_error" class="text-danger" style="display: none;"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom">Register Parent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Fingerprint Capture Modal -->
<div class="modal fade" id="fingerprintCaptureModal" tabindex="-1" role="dialog"
    aria-labelledby="fingerprintCaptureModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="fingerprintCaptureModalLabel">
                    <i class="bi bi-fingerprint"></i> Fingerprint Registration
                </h5>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <h5 class="text-primary-custom" id="fingerprintStudentName"></h5>
                    <p class="text-muted mb-2">
                        <strong>Fingerprint ID:</strong> <span id="fingerprintIdDisplay" class="badge badge-primary"
                            style="font-size: 1.3rem; padding: 0.6rem 1.2rem; font-weight: bold;"></span>
                    </p>
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-info-circle"></i> <strong>Muhimu:</strong> Tumia Fingerprint ID hii kusearch
                        kwenye device ya biometric na uweke fingerprint kwa mwanafunzi.
                    </div>
                    <div id="fingerprintSentStatus" class="alert alert-success mt-3" style="display: none;">
                        <i class="bi bi-check-circle"></i> <span id="fingerprintSentMessage"></span>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="mb-3">Please place your finger on the device three times</h6>

                    <!-- Fingerprint Progress Widget -->
                    <div class="fingerprint-progress-container" style="max-width: 400px; margin: 0 auto;">
                        <div class="progress" style="height: 40px; border-radius: 20px; background-color: #e9ecef;">
                            <div id="fingerprintProgress"
                                class="progress-bar progress-bar-striped progress-bar-animated bg-primary-custom"
                                role="progressbar" style="width: 0%; transition: width 0.5s ease;" aria-valuenow="0"
                                aria-valuemin="0" aria-valuemax="100">
                                <span id="fingerprintProgressText"
                                    style="line-height: 40px; font-weight: bold; color: white;">0%</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <p id="fingerprintInstruction" class="text-muted">
                                <i class="bi bi-hand-index"></i> Place your finger on the device (1st time)
                            </p>
                        </div>
                    </div>
                </div>

                <div id="fingerprintSuccessMessage" class="alert alert-success" style="display: none;">
                    <i class="bi bi-check-circle-fill"></i> <strong>Success!</strong> Fingerprint captured successfully!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="closeFingerprintModal"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Students Modal -->
<div class="modal fade" id="viewStudentsModal" tabindex="-1" role="dialog" aria-labelledby="viewStudentsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewStudentsModalLabel">
                    <i class="bi bi-people"></i> Class Students
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-danger" id="exportStudentsPdfBtn"
                        title="Export Students to PDF">
                        <i class="bi bi-file-pdf"></i> Export PDF
                    </button>
                    <button type="button" class="btn btn-sm btn-success" id="exportStudentsExcelBtn"
                        title="Export Students to Excel">
                        <i class="bi bi-file-excel"></i> Export Excel
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <!-- Filters and Statistics Section -->
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="mb-3"><i class="bi bi-funnel-fill"></i> Filters</h6>
                            </div>
                            @if(isset($isCoordinatorView) && $isCoordinatorView)
                                <div class="col-md-3">
                                    <label for="filterGender" class="form-label">Gender</label>
                                    <select class="form-control" id="filterGender">
                                        <option value="">All Genders</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filterSubclass" class="form-label">Subclass</label>
                                    <select class="form-control" id="filterSubclass">
                                        <option value="">All Subclasses</option>
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-sm btn-primary w-100" id="applyFiltersBtn">
                                    <i class="bi bi-search"></i> Apply Filters
                                </button>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="row" id="studentsStatistics">
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm"
                                    style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);">
                                    <div class="card-body text-center">
                                        <h5 class="mb-0" id="statTotalStudents">0</h5>
                                        <small class="text-muted">Active Enrolled</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm"
                                    style="background: linear-gradient(135deg, #cfe2ff 0%, #b6d4fe 100%);">
                                    <div class="card-body text-center">
                                        <h5 class="mb-0" id="statMaleStudents">0</h5>
                                        <small class="text-muted">Male</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm"
                                    style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%);">
                                    <div class="card-body text-center">
                                        <h5 class="mb-0" id="statFemaleStudents">0</h5>
                                        <small class="text-muted">Female</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 shadow-sm"
                                    style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);">
                                    <div class="card-body text-center">
                                        <h5 class="mb-0" id="statHealthIssues">0</h5>
                                        <small class="text-muted">Health Issues</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs (enrollment status for selected academic year) -->
                <ul class="nav nav-tabs mb-3" id="studentsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="active-students-tab" data-bs-toggle="tab" href="#active-students"
                            role="tab" aria-controls="active-students" aria-selected="true">
                            <i class="bi bi-check-circle"></i> Active Enrolled
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="transferred-students-tab" data-bs-toggle="tab" href="#transferred-students"
                            role="tab" aria-controls="transferred-students" aria-selected="false">
                            <i class="bi bi-clock-history"></i> Other Enrollments
                        </a>
                    </li>
                </ul>
                <p class="text-muted small mb-2">
                    Counts and Active tab use <strong>Active enrollments</strong> for the academic year selected in the header.
                    Other statuses (Transferred, Completed, Dropped, Cancelled) appear in the second tab.
                </p>

                <!-- Tab Content -->
                <div class="tab-content" id="studentsTabContent">
                    <!-- Active Students Tab -->
                    <div class="tab-pane fade show active" id="active-students" role="tabpanel"
                        aria-labelledby="active-students-tab">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="activeStudentsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Photo</th>
                                        <th>Admission No.</th>
                                        <th>Name</th>
                                        <th>Gender</th>
                                        @if(isset($isCoordinatorView) && $isCoordinatorView)
                                            <th>Subclass</th>
                                        @endif
                                        <th>Parent</th>
                                        <th>Fingerprint Status</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Active students will be loaded here via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Transferred Students Tab -->
                    <div class="tab-pane fade" id="transferred-students" role="tabpanel"
                        aria-labelledby="transferred-students-tab">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="transferredStudentsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Photo</th>
                                        <th>Admission No.</th>
                                        <th>Name</th>
                                        <th>Gender</th>
                                        @if(isset($isCoordinatorView) && $isCoordinatorView)
                                            <th>Subclass</th>
                                        @endif
                                        <th>Previous Class</th>
                                        <th>Grade/Division</th>
                                        <th>Parent</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Transferred students will be loaded here via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Parents Modal -->
<div class="modal fade" id="viewParentsModal" tabindex="-1" role="dialog" aria-labelledby="viewParentsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewParentsModalLabel">
                    <i class="bi bi-person-badge"></i> Parents/Guardians
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 text-end">
                    @if(isset($decryptedSubclassID))
                        <button class="btn btn-sm btn-danger" id="downloadParentsPdfBtn">
                            <i class="bi bi-file-pdf"></i> Download PDF
                        </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="parentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Occupation</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Parents will be loaded here via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Subject Management Modal -->
<div class="modal fade" id="subjectManagementModal" tabindex="-1" role="dialog"
    aria-labelledby="subjectManagementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="subjectManagementModalLabel">
                    <i class="bi bi-book"></i> Subject Management
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="teacherSubjectsContainer">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary-custom" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading subjects...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Subject Election Modal for Teacher -->
<div class="modal fade" id="teacherSubjectElectionModal" tabindex="-1"
    aria-labelledby="teacherSubjectElectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl"
        style="max-width: 95%; width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="teacherSubjectElectionModalLabel">
                    <i class="bi bi-person-check"></i> <span id="teacherElectionSubjectTitle">Subject Election</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded border">
                    <div class="small text-muted">
                        <i class="bi bi-info-circle"></i> Use the buttons to bulk select/deselect students.
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-outline-success" id="electionSelectAllBtn">
                            <i class="bi bi-check-all"></i> Select All
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="electionDeselectAllBtn">
                            <i class="bi bi-dash-circle"></i> Deselect All
                        </button>
                    </div>
                </div>
                <div id="teacherElectionStudentsContainer">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary-custom" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading students...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary-custom" id="teacherSaveElectionBtn">
                    <i class="bi bi-save"></i> Save Election
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Student Details Modal - Included from partial blade -->
@include('student_registration.view-student-modal')

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" role="dialog" aria-labelledby="editStudentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editStudentModalLabel">
                    <i class="bi bi-pencil-square"></i> Edit Student
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStudentForm">
                <div class="modal-body" id="editStudentContent">
                    <!-- Edit form will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Parent Details Modal -->
<div class="modal fade" id="viewParentDetailsModal" tabindex="-1" role="dialog"
    aria-labelledby="viewParentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewParentDetailsModalLabel">
                    <i class="bi bi-person-circle"></i> Parent Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="parentDetailsContent">
                <!-- Parent details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Parent Modal -->
<div class="modal fade" id="editParentModal" tabindex="-1" role="dialog" aria-labelledby="editParentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editParentModalLabel">
                    <i class="bi bi-pencil-square"></i> Edit Parent
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editParentForm">
                <div class="modal-body" id="editParentContent">
                    <!-- Edit form will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom">Update Parent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Results Modal -->
<div class="modal fade" id="viewResultsModal" tabindex="-1" role="dialog" aria-labelledby="viewResultsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewResultsModalLabel">
                    <i class="bi bi-clipboard-data"></i> Student Results
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="resultsModalBody" style="max-height: 80vh; overflow-y: auto;">
                <!-- Search and Select Examination Section -->
                <div class="mb-4">
                    <div class="form-group">
                        <label for="examSearchInput"><i class="bi bi-search"></i> Search Examination:</label>
                        <input type="text" class="form-control" id="examSearchInput"
                            placeholder="Search by exam name, year, or status...">
                    </div>
                    <div id="examinationsList" class="mt-3"
                        style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.25rem; padding: 10px;">
                        <div class="text-center">
                            <div class="spinner-border text-primary-custom" role="status">
                                <span class="sr-only">Loading examinations...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results Section -->
                <div id="resultsContent">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Please select an examination to view results.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View More Results Modal -->
<div class="modal fade" id="viewMoreResultsModal" tabindex="-1" role="dialog"
    aria-labelledby="viewMoreResultsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewMoreResultsModalLabel">
                    <i class="bi bi-graph-up"></i> Student Detailed Results
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="moreResultsModalBody" style="max-height: 80vh; overflow-y: auto;">
                <div class="text-center">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Management Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1" role="dialog" aria-labelledby="attendanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="attendanceModalLabel">
                    <i class="bi bi-calendar-check"></i> System Attendance
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="attendanceTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="collect-attendance-tab" data-bs-toggle="tab"
                            href="#collect-attendance" role="tab" aria-controls="collect-attendance"
                            aria-selected="true">
                            <i class="bi bi-plus-circle"></i> Collect Attendance
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="collected-attendance-tab" data-bs-toggle="tab" href="#collected-attendance"
                            role="tab" aria-controls="collected-attendance" aria-selected="false">
                            <i class="bi bi-list-check"></i> Collected Attendance
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="attendance-overview-tab" data-bs-toggle="tab" href="#attendance-overview"
                            role="tab" aria-controls="attendance-overview" aria-selected="false">
                            <i class="bi bi-bar-chart"></i> Attendance Overview
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="attendanceTabContent">
                    <!-- Collect Attendance Tab -->
                    <div class="tab-pane fade show active" id="collect-attendance" role="tabpanel"
                        aria-labelledby="collect-attendance-tab">
                        <form id="collectAttendanceForm">
                            @if(isset($isCoordinatorView) && $isCoordinatorView)
                                <input type="hidden" name="classID" value="{{ $decryptedClassID }}" id="attendanceClassID">
                                <input type="hidden" name="coordinator" value="true">
                                <div class="form-group mb-3">
                                    <label for="attendanceSubclassSelect">Select Subclass <span
                                            class="text-danger">*</span></label>
                                    <select class="form-control" id="attendanceSubclassSelect" name="subclassID" required>
                                        <option value="">Select Subclass</option>
                                        <!-- Options will be loaded via AJAX -->
                                    </select>
                                </div>
                            @else
                                <input type="hidden" name="subclassID" value="{{ $decryptedSubclassID }}"
                                    id="attendanceSubclassID">
                            @endif
                            <input type="hidden" name="schoolID" value="{{ Session::get('schoolID') }}">

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attendance_date">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="attendance_date"
                                            name="attendance_date" required value="{{ date('Y-m-d') }}"
                                            max="{{ date('Y-m-d') }}">
                                        <small class="form-text text-muted"><i class="bi bi-info-circle"></i> Today or past date</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attendance_enrollment_status">Enrollment Status</label>
                                        <select class="form-control" id="attendance_enrollment_status" name="enrollment_status">
                                            <option value="Active" selected>Active</option>
                                            <option value="Completed">Completed</option>
                                            <option value="Transferred">Transferred</option>
                                            <option value="Dropped">Dropped</option>
                                            <option value="Cancelled">Cancelled</option>
                                            <option value="all">All enrollments</option>
                                        </select>
                                        <small class="form-text text-muted">Uses academic year from header</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Quick Actions</label>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-success" id="markAllPresent">
                                                <i class="bi bi-check-all"></i> Mark All Present
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" id="markAllAbsent">
                                                <i class="bi bi-x-circle"></i> Mark All Absent
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive" style="overflow-x: hidden;">
                                <table class="table table-striped table-hover w-100 mobile-card-table"
                                    id="attendanceCollectionTable">
                                    <thead class="bg-primary-custom text-white">
                                        <tr>
                                            <th>#</th>
                                            <th>Student</th>
                                            <th class="mobile-hide">Admission No.</th>
                                            <th class="mobile-hide">Status</th>
                                            <th class="mobile-hide">Remark</th>
                                            <th class="desktop-hide">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="attendanceStudentsList">
                                        <!-- Students will be loaded here -->
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3 text-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="bi bi-save"></i> Save Attendance
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Collected Attendance Tab -->
                    <div class="tab-pane fade" id="collected-attendance" role="tabpanel"
                        aria-labelledby="collected-attendance-tab">
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="searchAttendanceDate">Search by Date</label>
                                        <input type="date" class="form-control" id="searchAttendanceDate">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="searchAttendanceStatus">Filter by Status</label>
                                        <select class="form-control" id="searchAttendanceStatus">
                                            <option value="">All Status</option>
                                            <option value="Present">Present</option>
                                            <option value="Absent">Absent</option>
                                            <option value="Late">Late</option>
                                            <option value="Excused">Excused</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="button" class="btn btn-primary-custom btn-block"
                                                id="searchAttendanceBtn">
                                                <i class="bi bi-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="collectedAttendanceTable">
                                <thead class="bg-primary-custom text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Photo</th>
                                        <th>Admission No.</th>
                                        <th>Student Name</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Remark</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="collectedAttendanceList">
                                    <!-- Collected attendance will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Attendance Overview Tab -->
                    <div class="tab-pane fade" id="attendance-overview" role="tabpanel"
                        aria-labelledby="attendance-overview-tab">
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="overviewSearchType">Search Type</label>
                                        <select class="form-control" id="overviewSearchType">
                                            <option value="day">By Day</option>
                                            <option value="week">By Week</option>
                                            <option value="month">By Month</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="overviewSearchDate">Select Date</label>
                                        <input type="date" class="form-control" id="overviewSearchDate"
                                            value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="button" class="btn btn-primary-custom btn-block"
                                                id="generateOverviewBtn">
                                                <i class="bi bi-search"></i> Generate Overview
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="attendanceOverviewContent">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Please select search type and date to generate
                                attendance overview.
                            </div>
                        </div>

                        <!-- Charts Container -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary-custom text-white">
                                        <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Attendance Chart</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="attendanceChart" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary-custom text-white">
                                        <h6 class="mb-0"><i class="bi bi-pie-chart"></i> Status Distribution</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="statusChart" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Attendance Overview Table Container -->
                        <div id="attendanceOverviewTableContainer" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('Teacher.partials.student_fingerprint_attendance_modal')

<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" role="dialog" aria-labelledby="editAttendanceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editAttendanceModalLabel">
                    <i class="bi bi-pencil-square"></i> Edit Attendance
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editAttendanceForm">
                <div class="modal-body">
                    <input type="hidden" name="attendanceID" id="edit_attendanceID">
                    <div class="form-group">
                        <label for="edit_attendance_date">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="edit_attendance_date" name="attendance_date"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="edit_attendance_status">Status <span class="text-danger">*</span></label>
                        <select class="form-control" id="edit_attendance_status" name="status" required>
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                            <option value="Late">Late</option>
                            <option value="Excused">Excused</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_attendance_remark">Remark</label>
                        <textarea class="form-control" id="edit_attendance_remark" name="remark" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom">Update Attendance</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include Student Registration Modal (Steps) -->
@include('student_registration.modal')
{{-- Class teacher: Quick Reg/Import auto-enrolls into locked stream. Coordinator: enroll only (multi-stream). --}}
@include('Admin.partials.quick_enroll_student_modals', [
    'qeMode' => 'teacher',
    'qeLockedSubclassID' => (!empty($isCoordinatorView) ? null : ($decryptedSubclassID ?? null)),
    'qeLockedSubclassLabel' => $subclassDisplayName ?? '',
    'qeCanQuickRegister' => !empty($decryptedSubclassID) && empty($isCoordinatorView),
])

@include('partials.attendance_sms_modal')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
window.sxShowModal = window.sxShowModal || function(el) {
    var node = typeof el === 'string' ? document.querySelector(el) : (el && el.jquery ? el[0] : el);
    if (!node) return;
    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(node).show();
        return;
    }
    if (window.jQuery && jQuery.fn.modal) jQuery(node).modal('show');
};
window.sxHideModal = window.sxHideModal || function(el) {
    var node = typeof el === 'string' ? document.querySelector(el) : (el && el.jquery ? el[0] : el);
    if (!node) return;
    if (window.bootstrap && bootstrap.Modal) {
        var inst = bootstrap.Modal.getInstance(node) || bootstrap.Modal.getOrCreateInstance(node);
        inst.hide();
        return;
    }
    if (window.jQuery && jQuery.fn.modal) jQuery(node).modal('hide');
};
</script>
<script>
    (function ($) {
        'use strict';

        if (typeof $ === 'undefined' || typeof jQuery === 'undefined') {
            console.error('jQuery is not loaded!');
            return;
        }

        // Global variables for export functions
        var subclassID = {!! json_encode($decryptedSubclassID ?? null) !!};
        var classID = {!! json_encode($decryptedClassID ?? null) !!};
        var isCoordinatorView = {!! json_encode($isCoordinatorView ?? false) !!};
        var schoolFingerprintDevices = [];
        var fingerprintDeviceRoutes = {
            index: '{{ route("zkteco.devices.index") }}'
        };

        function applyDeviceToHiddenFields(device, prefix) {
            if (!device) {
                $('#' + prefix + 'device_ip').val('');
                $('#' + prefix + 'device_port').val('4370');
                $('#' + prefix + 'device_password').val('0');
                return;
            }
            $('#' + prefix + 'device_ip').val(device.ip);
            $('#' + prefix + 'device_port').val(device.port || 4370);
            $('#' + prefix + 'device_password').val(device.comm_key || '0');
        }

        function populateFingerprintDeviceSelects() {
            var activeDevices = schoolFingerprintDevices.filter(function (d) {
                return d.status === 'active';
            });

            var testCurrent = $('#deviceTestSelect').val();
            var retrieveCurrent = $('#retrieveDeviceSelect').val();

            $('#deviceTestSelect').empty().append('<option value="">-- Select a registered device --</option>');
            $('#retrieveDeviceSelect').empty().append('<option value="">-- Select a registered device --</option>');
            activeDevices.forEach(function (d) {
                var text = d.label + ' (' + d.ip + ')';
                $('#deviceTestSelect').append('<option value="' + d.id + '">' + text + '</option>');
                $('#retrieveDeviceSelect').append('<option value="' + d.id + '">' + text + '</option>');
            });

            if (testCurrent && $('#deviceTestSelect').find('option[value="' + testCurrent + '"]').length) {
                $('#deviceTestSelect').val(testCurrent);
            } else if (activeDevices.length === 1) {
                $('#deviceTestSelect').val(String(activeDevices[0].id));
            }

            if (retrieveCurrent && $('#retrieveDeviceSelect').find('option[value="' + retrieveCurrent + '"]').length) {
                $('#retrieveDeviceSelect').val(retrieveCurrent);
            } else if (activeDevices.length === 1) {
                $('#retrieveDeviceSelect').val(String(activeDevices[0].id));
            }

            syncDeviceTestHiddenFields();
            syncRetrieveDeviceHiddenFields();
        }

        function findSchoolDeviceById(id) {
            return schoolFingerprintDevices.find(function (d) {
                return String(d.id) === String(id);
            }) || null;
        }

        function syncDeviceTestHiddenFields() {
            var device = findSchoolDeviceById($('#deviceTestSelect').val());
            applyDeviceToHiddenFields(device, '');
        }

        function syncRetrieveDeviceHiddenFields() {
            var device = findSchoolDeviceById($('#retrieveDeviceSelect').val());
            applyDeviceToHiddenFields(device, 'retrieve_');
        }

        function loadSchoolFingerprintDevices() {
            return $.ajax({
                url: fingerprintDeviceRoutes.index,
                type: 'GET',
                dataType: 'json'
            }).done(function (response) {
                if (response.success) {
                    schoolFingerprintDevices = response.devices || [];
                    populateFingerprintDeviceSelects();
                } else {
                    $('#deviceTestSelect, #retrieveDeviceSelect').html('<option value="">No devices found</option>');
                }
            }).fail(function () {
                $('#deviceTestSelect, #retrieveDeviceSelect').html('<option value="">Failed to load devices</option>');
            });
        }

        $(document).ready(function () {
            loadSchoolFingerprintDevices();

            $('#deviceTestSelect').on('change', syncDeviceTestHiddenFields);
            $('#retrieveDeviceSelect').on('change', syncRetrieveDeviceHiddenFields);

            // Store all students data globally for statistics and filtering
            var allStudentsData = [];

            // Initialize global export data
            window.allStudentsForExport = [];

            // Show/hide allergies details based on checkbox
            $('#tc_has_allergies').on('change', function () {
                if ($(this).is(':checked')) {
                    $('#tcAllergiesDetailsContainer').slideDown();
                } else {
                    $('#tcAllergiesDetailsContainer').slideUp();
                    $('#tc_allergies_details').val('');
                }
            });

            // Register Student Button
            // Register Student Button - Open registration modal (steps) with pre-selected subclass
            $('#registerStudentBtn').on('click', function () {
                if (subclassID) {
                    // Get subclass name for display
                    let subclassName = '{{ isset($subclassDisplayName) ? $subclassDisplayName : "" }}';
                    if (!subclassName) {
                        subclassName = 'Class'; // Fallback
                    }

                    // Set subclassID and name in the registration modal
                    const selectedSubclassIDInput = document.getElementById('selectedSubclassID');
                    const selectedSubclassNameDisplay = document.getElementById('selectedSubclassName');

                    if (selectedSubclassIDInput) {
                        selectedSubclassIDInput.value = subclassID;
                    }
                    if (selectedSubclassNameDisplay) {
                        selectedSubclassNameDisplay.textContent = subclassName.toUpperCase();
                    }

                    // Open registration modal
                    setTimeout(function () {
                        const modal = document.getElementById('registrationModal');
                        if (modal) {
                            if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                                const bsModal = new bootstrap.Modal(modal, {
                                    backdrop: 'static',
                                    keyboard: false
                                });
                                bsModal.show();
                            } else if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                                jQuery(modal).modal('show');
                            } else {
                                // Manual fallback
                                modal.style.display = 'block';
                                modal.classList.add('show');
                                document.body.classList.add('modal-open');
                                const backdrop = document.createElement('div');
                                backdrop.className = 'modal-backdrop fade show';
                                document.body.appendChild(backdrop);
                            }

                            // Focus first input after modal is shown
                            setTimeout(() => {
                                const firstInput = modal.querySelector('input[name="first_name"]');
                                if (firstInput) firstInput.focus();
                            }, 300);
                        }
                    }, 100);
                } else {
                    Swal.fire('Error', 'Class ID not found', 'error');
                }
            });

            // Function to load registration form data with pre-selected subclass
            function loadRegistrationFormData(preSelectSubclassID) {
                // Load subclasses
                $.ajax({
                    url: '{{ route("get_subclasses_for_school") }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            let subclassSelect = $('#addStudentModal #subclassID');

                            // Destroy existing Select2 if it exists
                            if (subclassSelect.hasClass('select2-hidden-accessible')) {
                                subclassSelect.select2('destroy');
                            }

                            subclassSelect.html('<option value="">Choose a class...</option>');

                            // Filter subclasses if preSelectSubclassID is provided
                            let filteredSubclasses = response.subclasses;
                            if (preSelectSubclassID) {
                                filteredSubclasses = response.subclasses.filter(function (subclass) {
                                    return subclass.subclassID == preSelectSubclassID;
                                });
                            }

                            filteredSubclasses.forEach(function (subclass) {
                                const displayName = subclass.display_name || (subclass.class_name + ' ' + subclass.subclass_name) || subclass.subclass_name;
                                subclassSelect.append('<option value="' + subclass.subclassID + '">' + displayName + '</option>');
                            });

                            // Initialize Select2
                            subclassSelect.select2({
                                theme: 'bootstrap-5',
                                placeholder: preSelectSubclassID ? 'Class (Pre-selected)' : 'Search and select a class...',
                                allowClear: !preSelectSubclassID,
                                width: '100%',
                                dropdownParent: $('#addStudentModal')
                            });

                            // Pre-select subclass if provided
                            if (preSelectSubclassID) {
                                subclassSelect.val(preSelectSubclassID).trigger('change');
                                subclassSelect.prop('disabled', true); // Disable selection for teacher
                            }
                        }
                    }
                });

                // Load parents
                $.ajax({
                    url: '{{ route("get_parents") }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            let parentSelect = $('#addStudentModal #parentID');
                            parentSelect.html('<option value="">Choose a parent...</option>');
                            response.parents.forEach(function (parent) {
                                let fullName = (parent.first_name || '') + ' ' + (parent.middle_name || '') + ' ' + (parent.last_name || '');
                                fullName = fullName.trim().replace(/\s+/g, ' ');
                                let displayText = fullName + (parent.phone ? ' (' + parent.phone + ')' : '');
                                parentSelect.append('<option value="' + parent.parentID + '">' + displayText + '</option>');
                            });

                            if (parentSelect.length) {
                                if (parentSelect.hasClass('select2-hidden-accessible')) {
                                    parentSelect.select2('destroy');
                                }

                                parentSelect.select2({
                                    theme: 'bootstrap-5',
                                    placeholder: 'Search and select a parent...',
                                    allowClear: true,
                                    width: '100%',
                                    dropdownParent: $('#addStudentModal')
                                });
                            }
                        }
                    }
                });
            }

            function hideModal(modalId) {
                const el = document.getElementById(modalId);
                if (!el) return;
                try {
                    if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                        const inst = bootstrap.Modal.getInstance(el);
                        if (inst) inst.hide();
                    }
                } catch (e) { }
                if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                    jQuery(el).modal('hide');
                }
            }

            function closeAllStudentModals() {
                hideModal('viewStudentModal');
                hideModal('editStudentModal');
                hideModal('fingerprintCaptureModal');
                hideModal('viewParentDetailsModal');
                hideModal('editParentModal');
            }

            function showModal(modalId) {
                closeAllStudentModals();
                const el = document.getElementById(modalId);
                if (!el) return;
                if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                    jQuery(el).modal('show');
                    return;
                }
                if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                    const bsModal = bootstrap.Modal.getOrCreateInstance
                        ? bootstrap.Modal.getOrCreateInstance(el)
                        : new bootstrap.Modal(el, { backdrop: true, keyboard: true });
                    bsModal.show();
                }
            }

            function initViewStudentModalTabs() {
                var $tabs = $('#studentDetailsTabs a[data-bs-toggle="tab"]');
                if ($tabs.length && typeof $tabs.tab === 'function') {
                    $tabs.off('click.viewStudentTab').on('click.viewStudentTab', function (e) {
                        e.preventDefault();
                        $(this).tab('show');
                    });
                }
            }

            // Show/hide allergies details based on checkbox (for addStudentModal)
            $(document).on('change', '#addStudentModal #has_allergies', function () {
                if ($(this).is(':checked')) {
                    $('#addStudentModal #allergiesDetailsContainer').slideDown();
                } else {
                    $('#addStudentModal #allergiesDetailsContainer').slideUp();
                    $('#addStudentModal #allergies_details').val('');
                }
            });

            // Register Student Form Submission Handler (for addStudentModal)
            $(document).on('submit', '#addStudentForm', function (e) {
                e.preventDefault();

                // Client-side validation
                let first_name = $('#addStudentModal #first_name').val().trim();
                let last_name = $('#addStudentModal #last_name').val().trim();
                let gender = $('#addStudentModal #gender').val();
                let subclassID = $('#addStudentModal #subclassID').val();
                let admission_number = $('#addStudentModal #admission_number').val().trim();

                // Clear previous error messages
                $('#addStudentModal .text-danger.validation-error').remove();
                $('#addStudentModal .form-control, #addStudentModal .form-select').removeClass('is-invalid');

                let hasErrors = false;

                // Validate required fields
                if (!first_name) {
                    $('#addStudentModal #first_name').addClass('is-invalid').after('<div class="text-danger validation-error small">First name is required</div>');
                    hasErrors = true;
                }

                if (!last_name) {
                    $('#addStudentModal #last_name').addClass('is-invalid').after('<div class="text-danger validation-error small">Last name is required</div>');
                    hasErrors = true;
                }

                if (!gender) {
                    $('#addStudentModal #gender').addClass('is-invalid').after('<div class="text-danger validation-error small">Gender is required</div>');
                    hasErrors = true;
                }

                if (!subclassID) {
                    $('#addStudentModal #subclassID').addClass('is-invalid').after('<div class="text-danger validation-error small">Class is required</div>');
                    hasErrors = true;
                }

                if (hasErrors) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        text: 'Please fill in all required fields',
                        confirmButtonColor: '#940000'
                    });
                    return;
                }

                let formData = new FormData(this);
                let submitBtn = $(this).find('button[type="submit"]');
                let originalBtnText = submitBtn.html();

                // Show loading state
                submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Registering...');

                $.ajax({
                    url: '{{ route("save_student") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        // Show loading overlay
                        $('body').append('<div id="formLoadingOverlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; display: flex; align-items: center; justify-content: center;"><div style="background: white; padding: 30px; border-radius: 10px; text-align: center;"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-3">Registering student...</p></div></div>');
                    },
                    success: function (response) {
                        $('#formLoadingOverlay').remove();
                        submitBtn.prop('disabled', false).html(originalBtnText);

                        if (response.success) {
                            // Close the registration modal first
                            if ($('#addStudentModal #parentID').hasClass('select2-hidden-accessible')) {
                                $('#addStudentModal #parentID').select2('destroy');
                            }
                            if ($('#addStudentModal #subclassID').hasClass('select2-hidden-accessible')) {
                                $('#addStudentModal #subclassID').select2('destroy');
                            }

                            // Close modal using Bootstrap
                            const modalElement = document.getElementById('addStudentModal');
                            if (modalElement) {
                                if (window.bootstrap && typeof bootstrap.Modal !== 'undefined') {
                                    const bsModal = bootstrap.Modal.getInstance(modalElement);
                                    if (bsModal) {
                                        bsModal.hide();
                                    }
                                } else if (window.jQuery && typeof jQuery.fn.modal !== 'undefined') {
                                    jQuery(modalElement).modal('hide');
                                }
                            }

                            $('#addStudentForm')[0].reset();
                            $('#addStudentModal .is-invalid').removeClass('is-invalid');
                            $('#addStudentModal .validation-error').remove();

                            // Show success message with fingerprintID
                            var fingerprintId = response.fingerprint_id || '';
                            Swal.fire({
                                title: 'Student Registered Successfully!',
                                html: '<div class="text-center">' +
                                    '<p class="mb-3">Student registered successfully</p>' +
                                    '<p class="mb-0">Please continue register user in fingerprint device ID <strong style="font-size: 1.2rem; color: #940000;">' + fingerprintId + '</strong></p>' +
                                    '</div>',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#940000',
                                width: '500px'
                            }).then(() => {
                                // Reload page or refresh students list
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'Failed to register student',
                                confirmButtonColor: '#940000'
                            });
                        }
                    },
                    error: function (xhr) {
                        $('#formLoadingOverlay').remove();
                        submitBtn.prop('disabled', false).html(originalBtnText);

                        let errors = xhr.responseJSON?.errors || {};
                        let errorMessage = xhr.responseJSON?.message || 'Failed to register student';

                        // Handle admission number duplicate error
                        if (xhr.responseJSON?.errors?.admission_number) {
                            $('#addStudentModal #admission_number').addClass('is-invalid').after('<div class="text-danger validation-error small">' + xhr.responseJSON.errors.admission_number[0] + '</div>');
                        }

                        if (Object.keys(errors).length > 0) {
                            let errorList = Object.entries(errors).map(([field, msg]) => {
                                if (Array.isArray(msg)) {
                                    return msg[0];
                                }
                                return msg;
                            }).join('<br>');
                            errorMessage = errorList;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error!',
                            html: errorMessage,
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            });

            // Register Parent Button
            $('#registerParentBtn').on('click', function () {
                $('#registerParentModal').modal('show');
            });

            // View Students Button
            $('#viewStudentsBtn').on('click', function () {
                if (isCoordinatorView && !classID) {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }
                if (!isCoordinatorView && !subclassID) {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }
                $('#viewStudentsModal').modal('show');
                // Load filters first
                loadFilterOptions();
                // Then load students
                loadStudents();
            });

            // Reinitialize DataTables when tab is switched
            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                var target = $(e.target).attr("href");
                if (target === '#active-students') {
                    if ($.fn.DataTable.isDataTable('#activeStudentsTable')) {
                        $('#activeStudentsTable').DataTable().columns.adjust().responsive.recalc();
                    }
                } else if (target === '#transferred-students') {
                    if ($.fn.DataTable.isDataTable('#transferredStudentsTable')) {
                        $('#transferredStudentsTable').DataTable().columns.adjust().responsive.recalc();
                    }
                }
            });

            // View Parents Button
            $('#viewParentsBtn').on('click', function () {
                $('#viewParentsModal').modal('show');
                loadParents();
            });

            // View Results Button - Redirect to manageResults
            $('#viewResultsBtn').on('click', function () {
                if (isCoordinatorView && classID) {
                    // Coordinator: all streams of this main class (not class-teacher subclass lock)
                    const coordinatorQs = 'classID=' + encodeURIComponent(classID) + '&coordinator=true';
                    window.location.href = '{{ route("manageResults") }}?' + coordinatorQs + '&payload=' + btoa(coordinatorQs);
                } else if (subclassID) {
                    // Class teacher view - redirect with subclassID parameter
                    window.location.href = '{{ route("manageResults") }}?payload=' + btoa('subclassID=' + subclassID);
                } else {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }
            });

            // Subject Management Button
            $('#subjectManagementBtn').on('click', function () {
                if (isCoordinatorView && classID) {
                    // Coordinator view
                    $('#subjectManagementModal').modal('show');
                    loadTeacherClassSubjects();
                } else if (subclassID) {
                    // Class teacher view
                    $('#subjectManagementModal').modal('show');
                    loadTeacherClassSubjects();
                } else {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }
            });

            // Teacher Signature (add / view / edit / delete, no duplicate uploads)
            var teacherHasSignature = {{ !empty($teacherHasSignature) ? 'true' : 'false' }};

            function setTeacherSigUi(hasSig, url) {
                teacherHasSignature = !!hasSig;
                if (hasSig && url) {
                    $('#teacherSigPreviewImg').attr('src', url).show();
                    $('#teacherSigEmptyPreview').hide();
                    $('#teacherSignatureWidgetHint').text('Ready, View / Edit / Delete');
                    $('#teacherSigViewBlock').show();
                    $('#teacherSigUploadBlock').hide();
                    $('#teacherSigCancelEditBtn').hide();
                } else {
                    $('#teacherSigPreviewImg').attr('src', '').hide();
                    $('#teacherSigEmptyPreview').show();
                    $('#teacherSignatureWidgetHint').text('Add your signature for reports');
                    $('#teacherSigViewBlock').hide();
                    $('#teacherSigUploadBlock').show();
                    $('#teacherSigCancelEditBtn').hide();
                }
                $('#teacherSignatureFile').val('');
                $('#teacherSigLocalPreviewWrap').hide();
                $('#teacherSigLocalPreview').attr('src', '');
            }

            $('#teacherSignatureBtn').on('click', function () {
                if (teacherHasSignature) {
                    setTeacherSigUi(true, $('#teacherSigPreviewImg').attr('src'));
                } else {
                    setTeacherSigUi(false, null);
                }
                $('#teacherSignatureModal').modal('show');
            });

            $('#teacherSigEditBtn').on('click', function () {
                $('#teacherSigViewBlock').hide();
                $('#teacherSigUploadBlock').show();
                $('#teacherSigCancelEditBtn').show();
                $('#teacherSignatureFile').val('');
                $('#teacherSigLocalPreviewWrap').hide();
            });

            $('#teacherSigCancelEditBtn').on('click', function () {
                setTeacherSigUi(true, $('#teacherSigPreviewImg').attr('src'));
            });

            $('#teacherSignatureFile').on('change', function () {
                var file = this.files && this.files[0];
                if (!file) {
                    $('#teacherSigLocalPreviewWrap').hide();
                    return;
                }
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#teacherSigLocalPreview').attr('src', e.target.result);
                    $('#teacherSigLocalPreviewWrap').show();
                };
                reader.readAsDataURL(file);
            });

            $('#teacherSigSaveBtn').on('click', function () {
                var fileInput = $('#teacherSignatureFile')[0];
                if (!fileInput.files || !fileInput.files[0]) {
                    Swal.fire('Required', 'Please choose a signature image first.', 'warning');
                    return;
                }
                var formData = new FormData();
                formData.append('signature', fileInput.files[0]);
                var $btn = $(this);
                var original = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Uploading...');
                $.ajax({
                    url: '{{ route("teacher.upload_signature") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val()
                    },
                    dataType: 'json',
                    success: function (res) {
                        $btn.prop('disabled', false).html(original);
                        if (res.success) {
                            setTeacherSigUi(true, res.signature_url);
                            Swal.fire('Success', res.message || 'Signature saved.', 'success');
                        } else {
                            Swal.fire('Error', res.message || 'Upload failed.', 'error');
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(original);
                        var msg = 'Upload failed.';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
                            else if (xhr.responseJSON.errors && xhr.responseJSON.errors.signature) {
                                msg = [].concat(xhr.responseJSON.errors.signature).join(' ');
                            }
                        }
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });

            $('#teacherSigDeleteBtn').on('click', function () {
                Swal.fire({
                    title: 'Delete signature?',
                    text: 'This removes your signature from student reports until you upload again.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    confirmButtonText: 'Yes, delete'
                }).then(function (result) {
                    if (!result.isConfirmed && !result.value) return;
                    $.ajax({
                        url: '{{ route("teacher.delete_signature") }}',
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val()
                        },
                        dataType: 'json',
                        success: function (res) {
                            if (res.success) {
                                setTeacherSigUi(false, null);
                                $('#teacherSignatureModal').modal('hide');
                                Swal.fire('Deleted', res.message || 'Signature deleted.', 'success');
                            } else {
                                Swal.fire('Error', res.message || 'Delete failed.', 'error');
                            }
                        },
                        error: function (xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Delete failed.';
                            Swal.fire('Error', msg, 'error');
                        }
                    });
                });
            });

            // Register Student Form
            $('#registerStudentForm').on('submit', function (e) {
                e.preventDefault();

                // Clear previous errors
                $('.text-danger').hide().text('');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                var formData = new FormData(this);
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Registering...');

                $.ajax({
                    url: '{{ route("save_student") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val()
                    },
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.prop('disabled', false).html(originalText);
                        if (response.success) {
                            // Close the registration modal first
                            $('#registerStudentModal').modal('hide');
                            $('#registerStudentForm')[0].reset();
                            $('#student_photo').val('');

                            // Simple message - user will proceed to capture fingerprint directly on device
                            if (response.fingerprint_id) {
                                var fid = response.fingerprint_id;
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Student Registered Successfully',
                                    html:
                                        '<div class="text-left">' +
                                        '<p class="mb-2">Student registered successfully.</p>' +
                                        '<p class="mb-1">Please proceed to capture fingerprint of this student in the biometric device with ID ' +
                                        '<strong style="font-size: 1.2rem; color: #940000;">' + fid + '</strong>' +
                                        '.</p>' +
                                        '<hr>' +
                                        '<p class="mb-1"><strong>Steps on the device:</strong></p>' +
                                        '<ol class="mb-2 pl-3">' +
                                        '<li>Open <strong>User Mgt → All Users</strong>.</li>' +
                                        '<li>Type or search this ID: <strong>' + fid + '</strong>.</li>' +
                                        '<li>Click on the student that is displayed.</li>' +
                                        '<li>Select <strong>Edit → Fingerprint</strong>.</li>' +
                                        '<li>Ask the student to place the finger on the device <strong>three times</strong>.</li>' +
                                        '</ol>' +
                                        '<p class="mb-0 text-muted"><strong>Note:</strong> If you do not see this student in the list, please register the user manually in the device with ID <strong>' + fid + '</strong>.</p>' +
                                        '</div>',
                                    confirmButtonColor: '#940000',
                                    width: 600
                                });
                            } else {
                                Swal.fire('Success', response.message || 'Student registered successfully', 'success');
                            }
                        } else {
                            Swal.fire('Error', response.message || 'Failed to register student', 'error');
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalText);

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            // Display field-specific errors
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function (field, message) {
                                var input = $('#' + field);
                                if (input.length === 0) {
                                    // Try alternative field names
                                    if (field === 'admission_number') {
                                        input = $('#admission_number');
                                    } else if (field === 'photo') {
                                        input = $('#student_photo');
                                        $('#student_photo_error').text(message).show();
                                    } else {
                                        input = $('[name="' + field + '"]');
                                    }
                                }
                                if (input.length > 0) {
                                    input.addClass('is-invalid');
                                    input.after('<div class="invalid-feedback">' + message + '</div>');
                                }
                            });
                            Swal.fire('Validation Error', 'Please check the form for errors', 'error');
                        } else {
                            var errorMsg = 'Network error occurred';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            Swal.fire('Error', errorMsg, 'error');
                        }
                    }
                });
            });

            // Show Fingerprint Capture Modal
            function showFingerprintCaptureModal(fingerprintId, firstName, sentToDevice, apiResponse) {
                $('#fingerprintIdDisplay').text(fingerprintId);
                $('#fingerprintStudentName').text(firstName);

                // Show API response if available
                if (sentToDevice && apiResponse && apiResponse.success) {
                    $('#fingerprintSentStatus').show();
                    var enrollId = apiResponse.data && apiResponse.data.enroll_id ? apiResponse.data.enroll_id : fingerprintId;
                    var registeredAt = apiResponse.data && apiResponse.data.device_registered_at ? apiResponse.data.device_registered_at : '';
                    var message = '<div class="text-left">' +
                        '<p class="mb-2"><i class="bi bi-check-circle"></i> <strong>' + (apiResponse.message || 'User registered to biometric device successfully') + '</strong></p>' +
                        '<p class="mb-1"><strong>Fingerprint ID:</strong> ' + fingerprintId + '</p>' +
                        '<p class="mb-1"><strong>Enroll ID:</strong> ' + enrollId + '</p>';
                    if (registeredAt) {
                        message += '<p class="mb-0"><strong>Registered At:</strong> ' + registeredAt + '</p>';
                    }
                    message += '</div>';
                    $('#fingerprintSentMessage').html(message);
                } else {
                    $('#fingerprintSentStatus').hide();
                }

                // Reset progress
                $('#fingerprintProgress').css('width', '0%').attr('aria-valuenow', 0);
                $('#fingerprintProgressText').text('0%');
                $('#fingerprintInstruction').html('<i class="bi bi-hand-index"></i> Place your finger on the device (1st time)');
                $('#fingerprintSuccessMessage').hide();

                // Show modal (we now use real-time polling instead of pure simulation)
                showModal('fingerprintCaptureModal');
            }

            // Function to update fingerprint capture progress
            function updateFingerprintProgress(captureCount) {
                const progress = (captureCount / 3) * 100;
                $('#fingerprintProgress').css('width', progress + '%').attr('aria-valuenow', progress);
                $('#fingerprintProgressText').text(Math.round(progress) + '%');

                if (captureCount === 1) {
                    $('#fingerprintInstruction').html('<i class="bi bi-hand-index"></i> Place your finger on the device (2nd time)');
                } else if (captureCount === 2) {
                    $('#fingerprintInstruction').html('<i class="bi bi-hand-index"></i> Place your finger on the device (3rd time - final)');
                } else if (captureCount >= 3) {
                    $('#fingerprintInstruction').html('<i class="bi bi-check-circle text-success"></i> Fingerprint capture complete!');
                    $('#fingerprintSuccessMessage').show();
                    $('#fingerprintProgress').removeClass('progress-bar-animated');
                }
            }

            // Poll for fingerprint capture updates (real-time via backend)
            let fingerprintPollInterval = null;
            $('#fingerprintCaptureModal').on('shown.bs.modal', function () {
                const fingerprintId = $('#fingerprintIdDisplay').text();
                let lastCount = 0;

                fingerprintPollInterval = setInterval(function () {
                    $.ajax({
                        url: '{{ route("check_fingerprint_progress") }}',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val()
                        },
                        data: {
                            fingerprint_id: fingerprintId
                        },
                        success: function (res) {
                            if (!res.success) {
                                return;
                            }
                            const count = res.count || 0;
                            if (count !== lastCount) {
                                lastCount = count;
                                const capped = Math.min(count, 3);
                                updateFingerprintProgress(capped);
                            }
                            if (count >= 3) {
                                clearInterval(fingerprintPollInterval);
                                fingerprintPollInterval = null;
                                // Auto-close modal after short delay
                                setTimeout(function () {
                                    hideModal('fingerprintCaptureModal');
                                }, 2000);
                            }
                        },
                        error: function () {
                            // ignore single errors, keep polling
                        }
                    });
                }, 2000);
            });

            $('#fingerprintCaptureModal').on('hidden.bs.modal', function () {
                if (fingerprintPollInterval) {
                    clearInterval(fingerprintPollInterval);
                    fingerprintPollInterval = null;
                }
            });

            // Test Device Connection (AJAX)
            $('#testDeviceConnectionBtn').on('click', function (e) {
                e.preventDefault();
                var deviceId = $('#deviceTestSelect').val();
                var deviceIp = $('#device_ip').val().trim();
                var devicePort = $('#device_port').val().trim() || '4370';
                var devicePassword = $('#device_password').val().trim() || '0';

                if (!deviceId || !deviceIp) {
                    Swal.fire('Error', 'Please select a registered fingerprint device', 'error');
                    return false;
                }

                // Validate IP format (basic)
                var ipPattern = /^(\d{1,3}\.){3}\d{1,3}$/;
                if (!ipPattern.test(deviceIp)) {
                    Swal.fire('Error', 'Please enter a valid IP address', 'error');
                    return false;
                }

                // Show loading state
                var $btn = $(this);
                var originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Testing...');

                $('#connectionTestResults').hide();
                $('#connectionTestAlert').removeClass('alert-success alert-danger alert-warning');

                // Make AJAX request
                $.ajax({
                    url: '{{ route("test_device_connection") }}',
                    method: 'POST',
                    data: {
                        ip: deviceIp,
                        port: devicePort,
                        password: devicePassword,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        $btn.prop('disabled', false).html(originalHtml);

                        if (response.success) {
                            var message = '<h6 class="alert-heading"><i class="bi bi-check-circle"></i> Connection Successful!</h6>';
                            message += '<hr>';
                            message += '<p class="mb-1"><strong>Device IP:</strong> ' + response.device_info.ip + '</p>';
                            message += '<p class="mb-1"><strong>Port:</strong> ' + response.device_info.port + '</p>';

                            if (response.device_info.serial_number) {
                                message += '<p class="mb-1"><strong>Serial Number:</strong> ' + response.device_info.serial_number + '</p>';
                            }
                            if (response.device_info.firmware_version) {
                                message += '<p class="mb-1"><strong>Firmware Version:</strong> ' + response.device_info.firmware_version + '</p>';
                            }
                            if (response.device_info.device_name) {
                                message += '<p class="mb-1"><strong>Device Name:</strong> ' + response.device_info.device_name + '</p>';
                            }

                            if (response.connection_method) {
                                message += '<p class="mb-0"><small><strong>Connection Method:</strong> ' + response.connection_method + '</small></p>';
                            }

                            $('#connectionTestAlert').addClass('alert-success').html(message);
                            $('#connectionTestResults').show();
                        } else {
                            var message = '<h6 class="alert-heading"><i class="bi bi-x-circle"></i> Connection Failed</h6>';
                            message += '<hr>';
                            message += '<p class="mb-0">' + (response.message || 'Failed to connect to device. Please check your settings.') + '</p>';

                            $('#connectionTestAlert').addClass('alert-danger').html(message);
                            $('#connectionTestResults').show();
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(originalHtml);

                        var message = '<h6 class="alert-heading"><i class="bi bi-x-circle"></i> Connection Error</h6>';
                        message += '<hr>';
                        message += '<p class="mb-0">' + (xhr.responseJSON?.message || 'An error occurred while testing connection.') + '</p>';

                        $('#connectionTestAlert').addClass('alert-danger').html(message);
                        $('#connectionTestResults').show();
                    }
                });
            });

            // Retrieve Users from Device
            $('#retrieveUsersBtn').on('click', function (e) {
                e.preventDefault();
                var deviceId = $('#retrieveDeviceSelect').val();
                var deviceIp = $('#retrieve_device_ip').val().trim();
                var devicePort = $('#retrieve_device_port').val().trim() || '4370';
                var devicePassword = $('#retrieve_device_password').val().trim() || '0';

                if (!deviceId || !deviceIp) {
                    Swal.fire('Error', 'Please select a registered fingerprint device', 'error');
                    return false;
                }

                // Validate IP format (basic)
                var ipPattern = /^(\d{1,3}\.){3}\d{1,3}$/;
                if (!ipPattern.test(deviceIp)) {
                    Swal.fire('Error', 'Please enter a valid IP address', 'error');
                    return false;
                }

                // Show loading state
                var $btn = $(this);
                var originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Retrieving...');

                $('#retrieveUsersResults').hide();
                $('#retrieveUsersAlert').removeClass('alert-success alert-danger alert-warning');
                $('#retrievedUsersTable').hide();
                $('#retrievedUsersList').empty();

                // Make AJAX request
                $.ajax({
                    url: '{{ route("retrieve_users_from_device") }}',
                    method: 'POST',
                    data: {
                        ip: deviceIp,
                        port: devicePort,
                        password: devicePassword,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        $btn.prop('disabled', false).html(originalHtml);

                        if (response.success) {
                            var message = '<h6 class="alert-heading"><i class="bi bi-check-circle"></i> Users Retrieved Successfully!</h6>';
                            message += '<hr>';
                            message += '<p class="mb-1"><strong>Total Users:</strong> ' + response.count + '</p>';

                            $('#retrieveUsersAlert').addClass('alert-success').html(message);
                            $('#retrieveUsersResults').show();

                            // Display users in table
                            if (response.users && response.users.length > 0) {
                                var tableRows = '';
                                response.users.forEach(function (user) {
                                    var privilegeText = user.privilege == 14 ? 'Admin' : 'User';
                                    tableRows += '<tr>';
                                    tableRows += '<td>' + user.uid + '</td>';
                                    tableRows += '<td>' + (user.name || 'N/A') + '</td>';
                                    tableRows += '<td>' + privilegeText + '</td>';
                                    tableRows += '<td>' + (user.user_id || 'N/A') + '</td>';
                                    tableRows += '</tr>';
                                });
                                $('#retrievedUsersList').html(tableRows);
                                $('#retrievedUsersTable').show();
                            } else {
                                $('#retrievedUsersList').html('<tr><td colspan="4" class="text-center">No users found on device</td></tr>');
                                $('#retrievedUsersTable').show();
                            }
                        } else {
                            var message = '<h6 class="alert-heading"><i class="bi bi-x-circle"></i> Failed to Retrieve Users</h6>';
                            message += '<hr>';
                            message += '<p class="mb-0">' + (response.message || 'Failed to retrieve users from device. Please check your settings.') + '</p>';

                            $('#retrieveUsersAlert').addClass('alert-danger').html(message);
                            $('#retrieveUsersResults').show();
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(originalHtml);

                        var errorMessage = 'Failed to retrieve users from device.';
                        var errorDetails = '';

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            if (xhr.responseJSON.error_code) {
                                errorDetails += '<p class="mb-1"><strong>Error Code:</strong> ' + xhr.responseJSON.error_code + '</p>';
                            }

                            if (xhr.responseJSON.error_string) {
                                errorDetails += '<p class="mb-1"><strong>Error:</strong> ' + xhr.responseJSON.error_string + '</p>';
                            }

                            if (xhr.responseJSON.recent_logs && xhr.responseJSON.recent_logs.length > 0) {
                                errorDetails += '<hr><h6 class="mb-2">Recent Log Entries:</h6>';
                                errorDetails += '<div style="max-height: 200px; overflow-y: auto; font-size: 0.85em; background: #f8f9fa; padding: 10px; border-radius: 4px;">';
                                xhr.responseJSON.recent_logs.forEach(function (log) {
                                    errorDetails += '<div class="mb-1">' + log.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
                                });
                                errorDetails += '</div>';
                            }
                        } else if (xhr.status === 0) {
                            errorMessage = 'Network error. Please check your connection.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error. Please check logs for details.';
                        }

                        var message = '<h6 class="alert-heading"><i class="bi bi-x-circle"></i> Error</h6>';
                        message += '<hr>';
                        message += '<p class="mb-2">' + errorMessage + '</p>';
                        message += errorDetails;

                        $('#retrieveUsersAlert').addClass('alert-danger').html(message);
                        $('#retrieveUsersResults').show();
                    }
                });
            });

            // Realtime Phone Validation
            // Format: 255 + 6/7 + 8 digits = 12 total (e.g., 255614863345 or 255714863345)
            $('#parent_phone').on('input', function () {
                var phone = $(this).val().replace(/[^0-9]/g, '');
                $(this).val(phone);

                var errorDiv = $('#parent_phone_error');
                if (phone.length > 0) {
                    if (!phone.match(/^255[67]\d{8}$/)) {
                        if (phone.length < 12) {
                            errorDiv.text('Phone number must be 12 digits (e.g., 255614863345)').show();
                            $(this).addClass('is-invalid');
                        } else if (!phone.startsWith('255')) {
                            errorDiv.text('Phone number must start with 255').show();
                            $(this).addClass('is-invalid');
                        } else if (!phone.match(/^255[67]/)) {
                            errorDiv.text('After 255, must start with 6 or 7').show();
                            $(this).addClass('is-invalid');
                        } else if (phone.length > 12) {
                            errorDiv.text('Phone number must be exactly 12 digits').show();
                            $(this).addClass('is-invalid');
                        } else {
                            errorDiv.text('Invalid format. Use: 255614863345 or 255714863345').show();
                            $(this).addClass('is-invalid');
                        }
                    } else {
                        errorDiv.hide();
                        $(this).removeClass('is-invalid');
                    }
                } else {
                    errorDiv.hide();
                    $(this).removeClass('is-invalid');
                }
            });

            // Realtime Email Validation
            $('#parent_email').on('blur', function () {
                var email = $(this).val();
                var errorDiv = $('#parent_email_error');

                if (email.length > 0) {
                    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                    if (!emailPattern.test(email)) {
                        errorDiv.text('Please enter a valid email address').show();
                        $(this).addClass('is-invalid');
                    } else {
                        errorDiv.hide();
                        $(this).removeClass('is-invalid');
                    }
                } else {
                    errorDiv.hide();
                    $(this).removeClass('is-invalid');
                }
            });

            // Register Parent Form
            $('#registerParentForm').on('submit', function (e) {
                e.preventDefault();

                // Clear previous errors
                $('.text-danger').hide().text('');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                // Validate phone before submit
                // Format: 255 + 6/7 + 8 digits = 12 total (e.g., 255614863345 or 255714863345)
                var phone = $('#parent_phone').val().replace(/[^0-9]/g, '');
                if (!phone.match(/^255[67]\d{8}$/)) {
                    $('#parent_phone_error').text('Phone number must be 12 digits: 255 + 6 or 7 + 8 more digits (e.g., 255614863345 or 255714863345)').show();
                    $('#parent_phone').addClass('is-invalid');
                    Swal.fire('Validation Error', 'Please enter a valid phone number (e.g., 255614863345 or 255714863345)', 'error');
                    return false;
                }

                // Validate email if provided
                var email = $('#parent_email').val();
                if (email.length > 0) {
                    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                    if (!emailPattern.test(email)) {
                        $('#parent_email_error').text('Please enter a valid email address').show();
                        $('#parent_email').addClass('is-invalid');
                        Swal.fire('Validation Error', 'Please enter a valid email address', 'error');
                        return false;
                    }
                }

                var formData = new FormData(this);
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Registering...');

                $.ajax({
                    url: '{{ route("save_parent") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val()
                    },
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.prop('disabled', false).html(originalText);
                        if (response.success) {
                            Swal.fire('Success', response.message || 'Parent registered successfully', 'success')
                                .then(function () {
                                    $('#registerParentModal').modal('hide');
                                    $('#registerParentForm')[0].reset();
                                    $('#parent_photo').val('');
                                    loadParentsDropdown();
                                });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to register parent', 'error');
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalText);

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            // Display field-specific errors
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function (field, message) {
                                var input = $('#' + field);
                                if (input.length === 0) {
                                    // Try alternative field names
                                    if (field === 'phone') {
                                        input = $('#parent_phone');
                                    } else if (field === 'email') {
                                        input = $('#parent_email');
                                    } else if (field === 'photo') {
                                        input = $('#parent_photo');
                                        $('#parent_photo_error').text(message).show();
                                    } else {
                                        input = $('[name="' + field + '"]');
                                    }
                                }
                                if (input.length > 0) {
                                    input.addClass('is-invalid');
                                    input.after('<div class="invalid-feedback">' + message + '</div>');
                                }
                            });
                            Swal.fire('Validation Error', 'Please check the form for errors', 'error');
                        } else {
                            var errorMsg = 'Network error occurred';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            Swal.fire('Error', errorMsg, 'error');
                        }
                    }
                });
            });

            // Load Subclasses for Coordinator
            function loadSubclassesForCoordinator(classID) {
                if (!classID) return;

                $.ajax({
                    url: '{{ url("get_class_subclasses") }}/' + classID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        var $subclassSelect = $('#subclassID');
                        $subclassSelect.empty();
                        $subclassSelect.append('<option value="">Select Subclass</option>');

                        if (response.subclasses && response.subclasses.length > 0) {
                            $.each(response.subclasses, function (index, subclass) {
                                var displayName = subclass.subclass_name
                                    ? subclass.class_name + ' ' + subclass.subclass_name
                                    : subclass.class_name;
                                $subclassSelect.append('<option value="' + subclass.subclassID + '">' + displayName + '</option>');
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading subclasses:', error);
                        Swal.fire('Error', 'Failed to load subclasses', 'error');
                    }
                });
            }

            // Load Filter Options
            function loadFilterOptions() {
                // Load subclasses for coordinator view only
                if (isCoordinatorView && classID) {
                    var $subclassSelect = $('#filterSubclass');
                    if ($subclassSelect.length > 0) {
                        $.ajax({
                            url: '{{ url("get_class_subclasses") }}/' + classID,
                            type: 'GET',
                            dataType: 'json',
                            success: function (response) {
                                $subclassSelect.empty();
                                $subclassSelect.append('<option value="">All Subclasses</option>');

                                if (response.subclasses && response.subclasses.length > 0) {
                                    $.each(response.subclasses, function (index, subclass) {
                                        var displayName = subclass.subclass_name
                                            ? subclass.class_name + ' - ' + subclass.subclass_name
                                            : subclass.class_name;
                                        $subclassSelect.append('<option value="' + subclass.subclassID + '">' + displayName + '</option>');
                                    });
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error('Error loading subclasses for filter:', error);
                            }
                        });
                    }
                }
            }

            // Calculate and Update Statistics (from all students data, not just visible rows)
            function updateStatistics(filteredData) {
                // Use filtered data if provided, otherwise use all students data
                var studentsToCount = filteredData || allStudentsData;

                // Calculate statistics from all students (not just visible in table)
                var totalStudents = studentsToCount.length;
                var maleCount = studentsToCount.filter(function (s) { return s.gender === 'Male'; }).length;
                var femaleCount = studentsToCount.filter(function (s) { return s.gender === 'Female'; }).length;
                var healthIssuesCount = studentsToCount.filter(function (s) { return s.has_health_issues === true || s.has_health_issues === 'true'; }).length;

                // Update statistics display
                $('#statTotalStudents').text(totalStudents);
                $('#statMaleStudents').text(maleCount);
                $('#statFemaleStudents').text(femaleCount);
                $('#statHealthIssues').text(healthIssuesCount);
            }

            // Apply Filters and Update Statistics
            function applyFiltersAndUpdateStats() {
                console.log('=== APPLYING FILTERS ===');
                console.log('allStudentsData:', allStudentsData);
                console.log('allStudentsData length:', allStudentsData ? allStudentsData.length : 0);

                if (!allStudentsData || allStudentsData.length === 0) {
                    console.error('ERROR: No students data available!');
                    Swal.fire('Info', 'Please wait for students to load first', 'info');
                    return;
                }

                var genderFilter = $('#filterGender').val() || '';
                var subclassFilter = $('#filterSubclass').val() || '';

                console.log('Filter values:', {
                    gender: genderFilter,
                    subclass: subclassFilter,
                    totalStudents: allStudentsData.length
                });

                // Filter all students data
                var filteredStudents = allStudentsData.filter(function (student, index) {
                    var matches = true;
                    var debugInfo = {
                        index: index,
                        admission_number: student.admission_number,
                        matches: true,
                        reasons: []
                    };

                    // Gender filter (only for coordinator view)
                    if (genderFilter) {
                        console.log('Checking gender - Student:', student.admission_number, '- Gender:', student.gender, '- Filter:', genderFilter);
                        if (student.gender !== genderFilter) {
                            matches = false;
                            debugInfo.reasons.push('Gender mismatch: ' + student.gender + ' != ' + genderFilter);
                        }
                    }

                    // Subclass filter (only for coordinator view)
                    if (subclassFilter) {
                        console.log('Checking subclass - Student:', student.admission_number, '- SubclassID:', student.subclassID, '- Filter:', subclassFilter);
                        if (!student.subclassID) {
                            matches = false;
                            debugInfo.reasons.push('No subclassID');
                        } else if (student.subclassID.toString() !== subclassFilter) {
                            matches = false;
                            debugInfo.reasons.push('Subclass mismatch: ' + student.subclassID + ' != ' + subclassFilter);
                        }
                    }

                    debugInfo.matches = matches;
                    if (!matches && debugInfo.reasons.length > 0) {
                        console.log('Student filtered out:', debugInfo);
                    }

                    return matches;
                });

                console.log('=== FILTERING RESULTS ===');
                console.log('Total students:', allStudentsData.length);
                console.log('Filtered students:', filteredStudents.length);
                console.log('Filtered students data:', filteredStudents);

                // Update statistics with filtered data
                updateStatistics(filteredStudents);

                // Get DataTable instances
                var activeTable = $('#activeStudentsTable').DataTable();
                var transferredTable = $('#transferredStudentsTable').DataTable();

                // Store filtered admission numbers for quick lookup
                var filteredAdmissionNumbers = {};
                filteredStudents.forEach(function (s) {
                    // Handle both string and number admission numbers, trim whitespace
                    var admNum = s.admission_number ? s.admission_number.toString().trim() : '';
                    if (admNum && admNum !== 'N/A') {
                        filteredAdmissionNumbers[admNum] = true;
                    }
                });

                console.log('=== FILTERED ADMISSION NUMBERS ===');
                console.log('Filtered admission numbers:', filteredAdmissionNumbers);
                console.log('Number of filtered admission numbers:', Object.keys(filteredAdmissionNumbers).length);
                console.log('Sample filtered admission numbers:', Object.keys(filteredAdmissionNumbers).slice(0, 10));

                // Also log all students admission numbers for comparison
                console.log('=== ALL STUDENTS ADMISSION NUMBERS (for comparison) ===');
                var allAdmNumbers = allStudentsData.map(function (s) {
                    return s.admission_number ? s.admission_number.toString().trim() : 'N/A';
                });
                console.log('Total all admission numbers:', allAdmNumbers.length);
                console.log('Sample all admission numbers:', allAdmNumbers.slice(0, 10));

                console.log('=== FILTERED ADMISSION NUMBERS ===');
                console.log('Filtered admission numbers:', filteredAdmissionNumbers);
                console.log('Number of filtered admission numbers:', Object.keys(filteredAdmissionNumbers).length);
                console.log('Sample filtered admission numbers:', Object.keys(filteredAdmissionNumbers).slice(0, 10));

                // Also log all students admission numbers for comparison
                console.log('=== ALL STUDENTS ADMISSION NUMBERS (for comparison) ===');
                var allAdmNumbers = allStudentsData.map(function (s) {
                    return s.admission_number ? s.admission_number.toString().trim() : 'N/A';
                });
                console.log('Total all admission numbers:', allAdmNumbers.length);
                console.log('Sample all admission numbers:', allAdmNumbers.slice(0, 10));

                if (activeTable) {
                    console.log('Applying filter to active table...');

                    // Store reference to filtered data for the filter function (use closure)
                    var activeFilterData = filteredAdmissionNumbers;

                    // Remove any existing custom filters for this table
                    if ($.fn.dataTable.ext.search) {
                        var originalExtSearch = $.fn.dataTable.ext.search;
                        $.fn.dataTable.ext.search = originalExtSearch.filter(function (fn) {
                            var fnStr = fn.toString();
                            return !(fnStr.indexOf('activeStudentsTable') !== -1 && fnStr.indexOf('admission_number') !== -1);
                        });
                    } else {
                        $.fn.dataTable.ext.search = [];
                    }

                    console.log('Remaining ext.search functions:', $.fn.dataTable.ext.search.length);

                    // Apply custom filter
                    $.fn.dataTable.ext.search.push(
                        function (settings, data, dataIndex) {
                            if (settings.nTable.id !== 'activeStudentsTable') {
                                return true;
                            }

                            try {
                                var row = activeTable.row(dataIndex).node();
                                if (!row) return false;

                                // Get admission number - it's always in column index 2 (after #, Photo, Admission No.)
                                var admissionNumber = $(row).find('td:eq(2)').text().trim();

                                // Debug: log first few rows to verify column index and matching
                                if (dataIndex < 5) {
                                    var allCells = [];
                                    $(row).find('td').each(function (i) {
                                        allCells.push('[' + i + ']: "' + $(this).text().trim() + '"');
                                    });
                                    console.log('Active Row', dataIndex, '- All cells:', allCells.join(', '));
                                    console.log('Active Row', dataIndex, '- Admission number from cell 2:', '"' + admissionNumber + '"');
                                    console.log('Active Row', dataIndex, '- In filter?', activeFilterData.hasOwnProperty(admissionNumber));
                                    if (!activeFilterData.hasOwnProperty(admissionNumber)) {
                                        console.log('Active Row', dataIndex, '- Available filter keys (first 5):', Object.keys(activeFilterData).slice(0, 5));
                                    }
                                }

                                var shouldShow = activeFilterData[admissionNumber] === true;

                                if (!shouldShow && dataIndex < 5) {
                                    console.log('Hiding row', dataIndex, '- Admission:', '"' + admissionNumber + '"', '- Available keys:', Object.keys(activeFilterData).slice(0, 5));
                                }

                                return shouldShow;
                            } catch (e) {
                                console.error('Error in active table filter:', e, 'at dataIndex:', dataIndex);
                                return true;
                            }
                        }
                    );

                    console.log('Total ext.search functions after push:', $.fn.dataTable.ext.search.length);
                    console.log('Drawing active table...');

                    // Clear existing search and redraw
                    activeTable.search('').draw();

                    console.log('Active table drawn. Visible rows:', activeTable.rows({ search: 'applied' }).count());
                } else {
                    console.error('ERROR: activeTable is not initialized!');
                }

                if (transferredTable) {
                    console.log('Applying filter to transferred table...');

                    // Store reference to filtered data for the filter function (use closure)
                    var transferredFilterData = filteredAdmissionNumbers;

                    // Remove any existing custom filters for this table
                    if ($.fn.dataTable.ext.search) {
                        var originalExtSearch = $.fn.dataTable.ext.search;
                        $.fn.dataTable.ext.search = originalExtSearch.filter(function (fn) {
                            var fnStr = fn.toString();
                            return !(fnStr.indexOf('transferredStudentsTable') !== -1 && fnStr.indexOf('admission_number') !== -1);
                        });
                    } else {
                        $.fn.dataTable.ext.search = [];
                    }

                    // Apply custom filter
                    $.fn.dataTable.ext.search.push(
                        function (settings, data, dataIndex) {
                            if (settings.nTable.id !== 'transferredStudentsTable') {
                                return true;
                            }

                            try {
                                var row = transferredTable.row(dataIndex).node();
                                if (!row) return false;

                                // Get admission number - it's always in column index 2 (after #, Photo, Admission No.)
                                var admissionNumber = $(row).find('td:eq(2)').text().trim();

                                // Debug: log all cells to verify column index
                                if (dataIndex < 3) {
                                    var allCells = [];
                                    $(row).find('td').each(function (i) {
                                        allCells.push('[' + i + ']: ' + $(this).text().trim());
                                    });
                                    console.log('Transferred Row', dataIndex, '- All cells:', allCells);
                                    console.log('Transferred Row', dataIndex, '- Admission number from cell 2:', admissionNumber);
                                }

                                var shouldShow = transferredFilterData[admissionNumber] === true;

                                if (!shouldShow) {
                                    console.log('Hiding transferred row', dataIndex, 'with admission number:', admissionNumber, '- Available in filter:', transferredFilterData.hasOwnProperty(admissionNumber));
                                } else {
                                    console.log('Showing transferred row', dataIndex, 'with admission number:', admissionNumber);
                                }

                                return shouldShow;
                            } catch (e) {
                                console.error('Error in transferred table filter:', e, 'at dataIndex:', dataIndex);
                                return true;
                            }
                        }
                    );

                    console.log('Drawing transferred table...');

                    // Clear existing search and redraw
                    transferredTable.search('').draw();

                    console.log('Transferred table drawn. Visible rows:', transferredTable.rows({ search: 'applied' }).count());
                } else {
                    console.log('INFO: transferredTable is not initialized (might be empty)');
                }

                console.log('=== FILTERING COMPLETE ===');
            }

            // Apply Filters Button - Use AJAX for server-side filtering
            $(document).on('click', '#applyFiltersBtn', function () {
                if (isCoordinatorView && classID) {
                    // Coordinator view - use AJAX filtering
                    applyFiltersWithAjax();
                } else {
                    // Class teacher view - use client-side filtering for now
                    applyFiltersAndUpdateStats();
                }
            });

            // Apply Filters with AJAX (for coordinator view)
            function applyFiltersWithAjax() {
                if (!classID) {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }

                var genderFilter = $('#filterGender').val() || '';
                var subclassFilter = $('#filterSubclass').val() || '';

                console.log('=== APPLYING FILTERS WITH AJAX ===');
                console.log('Filters:', {
                    gender: genderFilter,
                    subclass: subclassFilter,
                    classID: classID
                });

                // Show loading
                var $btn = $('#applyFiltersBtn');
                var originalText = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');

                $.ajax({
                    url: '{{ url("get_subclass_students") }}/0',
                    type: 'GET',
                    data: {
                        classID: classID,
                        coordinator: 'true',
                        subclassFilter: subclassFilter,
                        genderFilter: genderFilter,
                        enrollment_status: 'all'
                    },
                    dataType: 'json',
                    success: function (response) {
                        $btn.prop('disabled', false).html(originalText);

                        console.log('=== AJAX RESPONSE ===');
                        console.log('Response:', response);

                        if (response.success && response.students) {
                            // Update statistics from Active enrollments
                            var activeStudents = response.students.filter(function (s) {
                                return (s.enrollment_status || '') === 'Active';
                            });

                            // Calculate statistics from active students only
                            var activeTotal = activeStudents.length;
                            var activeMale = activeStudents.filter(function (s) { return s.gender === 'Male'; }).length;
                            var activeFemale = activeStudents.filter(function (s) { return s.gender === 'Female'; }).length;
                            var activeHealthIssues = activeStudents.filter(function (s) { return s.has_health_issues === true || s.has_health_issues === 'true'; }).length;

                            // Update statistics display (only active students)
                            $('#statTotalStudents').text(activeTotal);
                            $('#statMaleStudents').text(activeMale);
                            $('#statFemaleStudents').text(activeFemale);
                            $('#statHealthIssues').text(activeHealthIssues);

                            // Reload students table with filtered data (will filter again for safety)
                            renderStudentsTable(response.students);
                        } else {
                            Swal.fire('Error', response.error || 'Failed to filter students', 'error');
                        }
                    },
                    error: function (xhr, status, error) {
                        $btn.prop('disabled', false).html(originalText);
                        console.error('AJAX Error:', error);
                        console.error('Response:', xhr.responseText);
                        Swal.fire('Error', 'Failed to filter students: ' + error, 'error');
                    }
                });
            }

            // Render Students Table (reusable function)
            function renderStudentsTable(students) {
                var activeTbody = $('#activeStudentsTable tbody');
                var transferredTbody = $('#transferredStudentsTable tbody');
                activeTbody.empty();
                transferredTbody.empty();

                if (!students || students.length === 0) {
                    window.allStudentsForExport = [];
                    $('#statTotalStudents').text(0);
                    $('#statMaleStudents').text(0);
                    $('#statFemaleStudents').text(0);
                    $('#statHealthIssues').text(0);
                    activeTbody.append('<tr><td colspan="10" class="text-center">No students found</td></tr>');
                    transferredTbody.append('<tr><td colspan="10" class="text-center">No other enrollments found</td></tr>');
                    return;
                }

                // Filter Active enrollments for export
                var activeStudentsForExport = students.filter(function (s) {
                    return (s.enrollment_status || '') === 'Active';
                });

                // Store only active students data globally for export
                allStudentsData = activeStudentsForExport.map(function (s) {
                    return {
                        studentID: s.studentID,
                        admission_number: s.admission_number || 'N/A',
                        first_name: s.first_name || '',
                        middle_name: s.middle_name || '',
                        last_name: s.last_name || '',
                        full_name: (s.first_name || '') + ' ' + (s.middle_name || '') + ' ' + (s.last_name || ''),
                        gender: s.gender || 'N/A',
                        date_of_birth: s.date_of_birth || 'N/A',
                        admission_date: s.admission_date || 'N/A',
                        subclassID: s.subclassID,
                        subclass_display: s.subclass_display || (s.class_name && s.subclass_name ? s.class_name + ' - ' + s.subclass_name : (s.subclass_name || 'N/A')),
                        parent_name: s.parent_name || 'Not Assigned',
                        address: s.address || 'N/A',
                        status: s.status || 'Active',
                        has_health_issues: s.has_health_issues || false,
                        photo: s.photo || null
                    };
                });

                // Store full students data globally for export (only active)
                window.allStudentsForExport = allStudentsData;
                console.log('Active students data stored for export:', window.allStudentsForExport.length, 'students');

                // Filter Active enrollments for display / stats
                var activeStudentsForDisplay = students.filter(function (s) {
                    return (s.enrollment_status || '') === 'Active';
                });
                var otherStudentsForDisplay = students.filter(function (s) {
                    return (s.enrollment_status || '') !== 'Active';
                });

                // Update statistics with only Active enrollments
                if (activeStudentsForDisplay && activeStudentsForDisplay.length > 0) {
                    var activeTotal = activeStudentsForDisplay.length;
                    var activeMale = activeStudentsForDisplay.filter(function (s) { return s.gender === 'Male'; }).length;
                    var activeFemale = activeStudentsForDisplay.filter(function (s) { return s.gender === 'Female'; }).length;
                    var activeHealthIssues = activeStudentsForDisplay.filter(function (s) { return s.has_health_issues === true || s.has_health_issues === 'true'; }).length;

                    // Update statistics display
                    $('#statTotalStudents').text(activeTotal);
                    $('#statMaleStudents').text(activeMale);
                    $('#statFemaleStudents').text(activeFemale);
                    $('#statHealthIssues').text(activeHealthIssues);
                } else {
                    // Reset statistics if no active students
                    $('#statTotalStudents').text(0);
                    $('#statMaleStudents').text(0);
                    $('#statFemaleStudents').text(0);
                    $('#statHealthIssues').text(0);
                }

                var activeIndex = 0;
                var transferredIndex = 0;
                var schoolType = '{{ isset($school_details) ? $school_details->school_type : "Secondary" }}';

                // Function to generate random color based on student name (deterministic)
                function getColorFromName(name) {
                    if (!name) return '#940000';
                    var colors = [
                        '#940000', '#007bff', '#28a745', '#ffc107', '#dc3545',
                        '#17a2b8', '#6f42c1', '#e83e8c', '#fd7e14', '#20c997',
                        '#6610f2', '#6c757d', '#343a40', '#f8f9fa', '#212529',
                        '#1abc9c', '#3498db', '#9b59b6', '#e74c3c', '#f39c12',
                        '#16a085', '#2980b9', '#8e44ad', '#c0392b', '#d35400',
                        '#27ae60', '#34495e', '#e67e22', '#95a5a6', '#2c3e50'
                    ];
                    var hash = 0;
                    for (var i = 0; i < name.length; i++) {
                        hash = name.charCodeAt(i) + ((hash << 5) - hash);
                    }
                    return colors[Math.abs(hash) % colors.length];
                }

                $.each(students, function (index, student) {
                        var baseUrl = '{{ asset("") }}';
                        var photoUrl = '';

                        // Get first letter of student name
                        var firstName = student.first_name || '';
                        var firstLetter = firstName ? firstName.charAt(0).toUpperCase() : 'N';

                        // Generate color based on student name
                        var studentFullName = (student.first_name || '') + ' ' + (student.last_name || '');
                        var placeholderColor = getColorFromName(studentFullName);

                        // Determine photo URL
                        if (student.photo) {
                            photoUrl = baseUrl + 'userImages/' + student.photo;
                        } else {
                            photoUrl = '';
                        }

                        // Create photo HTML
                        var photoHtml = '';
                        if (photoUrl) {
                            photoHtml = '<div style="position: relative; display: inline-block;">' +
                                '<img src="' + photoUrl + '" alt="Student Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #940000; cursor: pointer;" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                                '<div class="rounded-circle d-none align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>' +
                                '</div>';
                        } else {
                            photoHtml = '<div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>';
                        }

                        // Get subclass display
                        var subclassDisplay = student.subclass_display || (student.class_name && student.subclass_name ? student.class_name + ' - ' + student.subclass_name : (student.subclass_name || 'N/A'));

                        var actionButtons = '<button class="btn btn-sm btn-info view-student-btn" data-student-id="' + student.studentID + '" title="View Details"><i class="bi bi-eye"></i></button> ' +
                            '<button class="btn btn-sm btn-warning edit-student-btn" data-student-id="' + student.studentID + '" title="Edit"><i class="bi bi-pencil-square"></i></button> ';

                        var enrollmentStatus = student.enrollment_status || '';
                        var isActiveEnrolled = enrollmentStatus === 'Active';

                        // Other enrollments tab
                        if (!isActiveEnrolled) {
                            if (student.status === 'Transferred') {
                                actionButtons += '<button class="btn btn-sm btn-success activate-student-btn" data-student-id="' + student.studentID + '" title="Activate Student"><i class="bi bi-check-circle"></i></button> ';
                                if (student.old_subclassID && student.old_subclass_info) {
                                    actionButtons += '<button class="btn btn-sm btn-secondary revert-transfer-btn" data-student-id="' + student.studentID + '" title="Revert to ' + (student.old_subclass_info.display_name || 'Previous Class') + '"><i class="bi bi-arrow-left-circle"></i></button> ';
                                }
                            }
                            actionButtons += '<button class="btn btn-sm btn-danger delete-student-btn" data-student-id="' + student.studentID + '" title="Delete"><i class="bi bi-trash-fill"></i></button>';

                            var gradeDisplay = '<span class="text-muted">N/A</span>';
                            var gradeClass = '';
                            if (student.student_grade) {
                                var grade = student.student_grade;
                                if (grade.startsWith('I.')) {
                                    gradeClass = 'bg-success text-white';
                                } else if (grade.startsWith('II.')) {
                                    gradeClass = 'bg-info text-white';
                                } else if (grade.startsWith('III.')) {
                                    gradeClass = 'bg-warning text-dark';
                                } else if (grade.startsWith('IV.')) {
                                    gradeClass = 'bg-danger text-white';
                                } else if (grade.startsWith('0.')) {
                                    gradeClass = 'bg-secondary text-white';
                                } else if (grade === 'Division One') {
                                    gradeClass = 'bg-success text-white';
                                } else if (grade === 'Division Two') {
                                    gradeClass = 'bg-info text-white';
                                } else if (grade === 'Division Three') {
                                    gradeClass = 'bg-warning text-dark';
                                } else if (grade === 'Division Four') {
                                    gradeClass = 'bg-danger text-white';
                                } else {
                                    gradeClass = 'bg-secondary text-white';
                                }
                                gradeDisplay = '<span class="badge ' + gradeClass + '">' + grade + '</span>';
                            }

                            var previousClass = '<span class="text-muted">N/A</span>';
                            if (student.old_subclass_info) {
                                previousClass = '<strong>' + (student.old_subclass_info.subclass_name || student.old_subclass_info.display_name || 'N/A') + '</strong>';
                            } else if (enrollmentStatus) {
                                previousClass = '<span class="badge badge-secondary">' + enrollmentStatus + '</span>';
                            }

                            var subclassIDForFilter = student.subclassID || '';
                            var row = $('<tr class="enrollment-inactive-row">')
                                .attr('data-subclass-id', subclassIDForFilter)
                                .attr('data-admission-date', student.admission_date || '')
                                .attr('data-has-health-issues', student.has_health_issues || false)
                                .html(
                                    '<td>' + (transferredIndex + 1) + '</td>' +
                                    '<td>' + photoHtml + '</td>' +
                                    '<td>' + (student.admission_number || 'N/A') + '</td>' +
                                    '<td>' + (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '') + '</td>' +
                                    '<td>' + (student.gender || 'N/A') + '</td>' +
                                    '<td>' + subclassDisplay + '</td>' +
                                    '<td>' + previousClass + '</td>' +
                                    '<td>' + gradeDisplay + '</td>' +
                                    '<td>' + (student.parent_name || 'Not Assigned') + '</td>' +
                                    '<td>' + actionButtons + '</td>'
                                );
                            transferredTbody.append(row);
                            transferredIndex++;
                        } else {
                            // Active enrolled
                            actionButtons += '<a href="#" class="btn btn-sm btn-success text-white send-student-to-fingerprint-btn" data-student-id="' + student.studentID + '" data-student-name="' + (student.first_name || '') + '" data-fingerprint-id="' + (student.fingerprint_id || '') + '" title="Send to Fingerprint Device"><i class="bi bi-fingerprint"></i></a> ';

                            if (student.status !== 'Active') {
                                actionButtons += '<button class="btn btn-sm btn-danger delete-student-btn" data-student-id="' + student.studentID + '" title="Delete"><i class="bi bi-trash-fill"></i></button>';
                            }

                            var statusBadge = '<span class="badge badge-success">' + (enrollmentStatus || student.status || 'Active') + '</span>';

                            var fingerprintStatus = '';
                            if (student.fingerprint_id) {
                                if (student.sent_to_device) {
                                    var captureCount = student.fingerprint_capture_count || 0;
                                    if (captureCount >= 3) {
                                        fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Captured (ID: ' + student.fingerprint_id + ')</span>';
                                    } else if (captureCount > 0) {
                                        fingerprintStatus = '<span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> In Progress (' + captureCount + '/3) - ID: ' + student.fingerprint_id + '</span>';
                                    } else {
                                        fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Sent (ID: ' + student.fingerprint_id + ')</span>';
                                    }
                                } else {
                                    fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Sent (ID: ' + student.fingerprint_id + ')</span>';
                                }
                            } else {
                                fingerprintStatus = '<span class="badge badge-secondary"><i class="bi bi-dash"></i> No ID</span>';
                            }

                            var subclassIDForFilter = student.subclassID || '';
                            var row = $('<tr>')
                                .attr('data-subclass-id', subclassIDForFilter)
                                .attr('data-admission-date', student.admission_date || '')
                                .attr('data-has-health-issues', student.has_health_issues || false)
                                .html(
                                    '<td>' + (activeIndex + 1) + '</td>' +
                                    '<td>' + photoHtml + '</td>' +
                                    '<td>' + (student.admission_number || 'N/A') + '</td>' +
                                    '<td>' + (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '') + '</td>' +
                                    '<td>' + (student.gender || 'N/A') + '</td>' +
                                    '<td>' + subclassDisplay + '</td>' +
                                    '<td>' + (student.parent_name || 'Not Assigned') + '</td>' +
                                    '<td>' + fingerprintStatus + '</td>' +
                                    '<td>' + statusBadge + '</td>' +
                                    '<td><div class="d-flex justify-content-center align-items-center gap-2">' + actionButtons + '</div></td>'
                                );
                            activeTbody.append(row);
                            activeIndex++;
                        }
                    });

                    // Reinitialize DataTables
                    if ($.fn.DataTable.isDataTable('#activeStudentsTable')) {
                        $('#activeStudentsTable').DataTable().destroy();
                    }
                    if ($.fn.DataTable.isDataTable('#transferredStudentsTable')) {
                        $('#transferredStudentsTable').DataTable().destroy();
                    }

                    $('#activeStudentsTable').DataTable({
                        responsive: true,
                        pageLength: 10,
                        order: [[3, 'asc']]
                    });

                    $('#transferredStudentsTable').DataTable({
                        responsive: true,
                        pageLength: 10,
                        order: [[3, 'asc']]
                    });
            }

            // Load Students for Coordinator (all subclasses in main class)
            function loadStudentsForCoordinator(classID) {
                if (!classID) return;

                $.ajax({
                    url: '{{ url("get_subclass_students") }}/0?classID=' + classID + '&coordinator=true&enrollment_status=all',
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.students) {
                            // Filter Active enrollments before calculating statistics
                            var activeStudents = response.students.filter(function (s) {
                                return (s.enrollment_status || '') === 'Active';
                            });

                            // Calculate statistics from active students only
                            var activeTotal = activeStudents.length;
                            var activeMale = activeStudents.filter(function (s) { return s.gender === 'Male'; }).length;
                            var activeFemale = activeStudents.filter(function (s) { return s.gender === 'Female'; }).length;
                            var activeHealthIssues = activeStudents.filter(function (s) { return s.has_health_issues === true || s.has_health_issues === 'true'; }).length;

                            // Update statistics display (only active students)
                            $('#statTotalStudents').text(activeTotal);
                            $('#statMaleStudents').text(activeMale);
                            $('#statFemaleStudents').text(activeFemale);
                            $('#statHealthIssues').text(activeHealthIssues);

                            // Use renderStudentsTable to display students (will filter again for safety)
                            renderStudentsTable(response.students);

                            var activeIndex = 0;
                            var transferredIndex = 0;
                            var schoolType = '{{ isset($school_details) ? $school_details->school_type : "Secondary" }}';

                            // Function to generate random color based on student name (deterministic)
                            function getColorFromName(name) {
                                if (!name) return '#940000';
                                var colors = [
                                    '#940000', '#007bff', '#28a745', '#ffc107', '#dc3545',
                                    '#17a2b8', '#6f42c1', '#e83e8c', '#fd7e14', '#20c997',
                                    '#6610f2', '#6c757d', '#343a40', '#f8f9fa', '#212529',
                                    '#1abc9c', '#3498db', '#9b59b6', '#e74c3c', '#f39c12',
                                    '#16a085', '#2980b9', '#8e44ad', '#c0392b', '#d35400',
                                    '#27ae60', '#34495e', '#e67e22', '#95a5a6', '#2c3e50'
                                ];
                                var hash = 0;
                                for (var i = 0; i < name.length; i++) {
                                    hash = name.charCodeAt(i) + ((hash << 5) - hash);
                                }
                                return colors[Math.abs(hash) % colors.length];
                            }

                            $.each(response.students, function (index, student) {
                                var baseUrl = '{{ asset("") }}';
                                var photoUrl = '';

                                // Get first letter of student name
                                var firstName = student.first_name || '';
                                var firstLetter = firstName ? firstName.charAt(0).toUpperCase() : 'N';

                                // Generate color based on student name
                                var studentFullName = (student.first_name || '') + ' ' + (student.last_name || '');
                                var placeholderColor = getColorFromName(studentFullName);

                                // Determine photo URL - path is public/userImages
                                if (student.photo) {
                                    photoUrl = baseUrl + 'userImages/' + student.photo;
                                } else {
                                    photoUrl = '';
                                }

                                // Create photo HTML with proper error handling and placeholder
                                var photoHtml = '';
                                if (photoUrl) {
                                    photoHtml = '<div style="position: relative; display: inline-block;">' +
                                        '<img src="' + photoUrl + '" alt="Student Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #940000; cursor: pointer;" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                                        '<div class="rounded-circle d-none align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>' +
                                        '</div>';
                                } else {
                                    photoHtml = '<div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>';
                                }

                                // Get subclass display (mainclass-subclass format)
                                var subclassDisplay = student.subclass_display || (student.class_name && student.subclass_name ? student.class_name + ' - ' + student.subclass_name : (student.subclass_name || 'N/A'));

                                var actionButtons = '<button class="btn btn-sm btn-info view-student-btn" data-student-id="' + student.studentID + '" title="View Details"><i class="bi bi-eye"></i></button> ' +
                                    '<button class="btn btn-sm btn-warning edit-student-btn" data-student-id="' + student.studentID + '" title="Edit"><i class="bi bi-pencil-square"></i></button> ';

                                // Only show in Transferred tab if status is explicitly "Transferred"
                                if (student.status === 'Transferred') {
                                    actionButtons += '<button class="btn btn-sm btn-success activate-student-btn" data-student-id="' + student.studentID + '" title="Activate Student"><i class="bi bi-check-circle"></i></button> ';
                                    if (student.old_subclassID && student.old_subclass_info) {
                                        actionButtons += '<button class="btn btn-sm btn-secondary revert-transfer-btn" data-student-id="' + student.studentID + '" title="Revert to ' + (student.old_subclass_info.display_name || 'Previous Class') + '"><i class="bi bi-arrow-left-circle"></i></button> ';
                                    }
                                    actionButtons += '<button class="btn btn-sm btn-danger delete-student-btn" data-student-id="' + student.studentID + '" title="Delete"><i class="bi bi-trash-fill"></i></button>';

                                    var gradeDisplay = '<span class="text-muted">N/A</span>';
                                    var gradeClass = '';
                                    if (student.student_grade) {
                                        var grade = student.student_grade;
                                        if (grade.startsWith('I.')) {
                                            gradeClass = 'bg-success text-white';
                                        } else if (grade.startsWith('II.')) {
                                            gradeClass = 'bg-info text-white';
                                        } else if (grade.startsWith('III.')) {
                                            gradeClass = 'bg-warning text-dark';
                                        } else if (grade.startsWith('IV.')) {
                                            gradeClass = 'bg-danger text-white';
                                        } else if (grade.startsWith('0.')) {
                                            gradeClass = 'bg-secondary text-white';
                                        } else if (grade === 'Division One') {
                                            gradeClass = 'bg-success text-white';
                                        } else if (grade === 'Division Two') {
                                            gradeClass = 'bg-info text-white';
                                        } else if (grade === 'Division Three') {
                                            gradeClass = 'bg-warning text-dark';
                                        } else if (grade === 'Division Four') {
                                            gradeClass = 'bg-danger text-white';
                                        } else {
                                            gradeClass = 'bg-secondary text-white';
                                        }
                                        gradeDisplay = '<span class="badge ' + gradeClass + '">' + grade + '</span>';
                                    }

                                    var previousClass = '<span class="text-muted">N/A</span>';
                                    if (student.old_subclass_info) {
                                        previousClass = '<strong>' + (student.old_subclass_info.subclass_name || student.old_subclass_info.display_name || 'N/A') + '</strong>';
                                    }

                                    var row = '<tr>' +
                                        '<td>' + (transferredIndex + 1) + '</td>' +
                                        '<td>' + photoHtml + '</td>' +
                                        '<td>' + (student.admission_number || 'N/A') + '</td>' +
                                        '<td>' + (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '') + '</td>' +
                                        '<td>' + (student.gender || 'N/A') + '</td>' +
                                        '<td>' + subclassDisplay + '</td>' +
                                        '<td>' + previousClass + '</td>' +
                                        '<td>' + gradeDisplay + '</td>' +
                                        '<td>' + (student.parent_name || 'Not Assigned') + '</td>' +
                                        '<td>' + actionButtons + '</td>' +
                                        '</tr>';
                                    transferredTbody.append(row);
                                    transferredIndex++;
                                } else {
                                    // Active Students
                                    actionButtons += '<a href="#" class="btn btn-sm btn-success text-white send-student-to-fingerprint-btn" data-student-id="' + student.studentID + '" data-student-name="' + (student.first_name || '') + '" data-fingerprint-id="' + (student.fingerprint_id || '') + '" title="Send to Fingerprint Device"><i class="bi bi-fingerprint"></i></a> ';

                                    if (student.status !== 'Active') {
                                        actionButtons += '<button class="btn btn-sm btn-danger delete-student-btn" data-student-id="' + student.studentID + '" title="Delete"><i class="bi bi-trash-fill"></i></button>';
                                    }

                                    var statusBadge = '<span class="badge badge-success">' + (student.status || 'Active') + '</span>';

                                    var fingerprintStatus = '';
                                    if (student.fingerprint_id) {
                                        if (student.sent_to_device) {
                                            var captureCount = student.fingerprint_capture_count || 0;
                                            if (captureCount >= 3) {
                                                fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Captured (ID: ' + student.fingerprint_id + ')</span>';
                                            } else if (captureCount > 0) {
                                                fingerprintStatus = '<span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> In Progress (' + captureCount + '/3) - ID: ' + student.fingerprint_id + '</span>';
                                            } else {
                                                fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Sent (ID: ' + student.fingerprint_id + ')</span>';
                                            }
                                        } else {
                                            fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Sent (ID: ' + student.fingerprint_id + ')</span>';
                                        }
                                    } else {
                                        fingerprintStatus = '<span class="badge badge-secondary"><i class="bi bi-dash"></i> No ID</span>';
                                    }

                                    // Get subclassID for filtering
                                    var subclassIDForFilter = student.subclassID || '';

                                    var row = $('<tr>')
                                        .attr('data-subclass-id', subclassIDForFilter)
                                        .attr('data-admission-date', student.admission_date || '')
                                        .attr('data-has-health-issues', student.has_health_issues || false)
                                        .html(
                                            '<td>' + (activeIndex + 1) + '</td>' +
                                            '<td>' + photoHtml + '</td>' +
                                            '<td>' + (student.admission_number || 'N/A') + '</td>' +
                                            '<td>' + (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '') + '</td>' +
                                            '<td>' + (student.gender || 'N/A') + '</td>' +
                                            '<td>' + subclassDisplay + '</td>' +
                                            '<td>' + (student.parent_name || 'Not Assigned') + '</td>' +
                                            '<td>' + fingerprintStatus + '</td>' +
                                            '<td>' + statusBadge + '</td>' +
                                            '<td><div class="d-flex justify-content-center align-items-center gap-2">' + actionButtons + '</div></td>'
                                        );
                                    activeTbody.append(row);
                                    activeIndex++;
                                }
                            });

                            // Initialize DataTables
                            if ($.fn.DataTable.isDataTable('#activeStudentsTable')) {
                                $('#activeStudentsTable').DataTable().destroy();
                            }
                            if ($.fn.DataTable.isDataTable('#transferredStudentsTable')) {
                                $('#transferredStudentsTable').DataTable().destroy();
                            }

                            $('#activeStudentsTable').DataTable({
                                responsive: true,
                                pageLength: 10,
                                order: [[3, 'asc']]
                            });

                            $('#transferredStudentsTable').DataTable({
                                responsive: true,
                                pageLength: 10,
                                order: [[3, 'asc']]
                            });

                        } else {
                            // No students found
                            window.allStudentsForExport = [];
                            renderStudentsTable([]);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading students:', error);
                        Swal.fire('Error', 'Failed to load students', 'error');
                    }
                });
            }

            // Load Students
            function loadStudents() {
                if (isCoordinatorView && classID) {
                    // Load students for all subclasses in the main class
                    loadStudentsForCoordinator(classID);
                    return;
                }

                if (!subclassID) return;

                $.ajax({
                    url: '{{ url("get_subclass_students") }}/' + subclassID,
                    type: 'GET',
                    data: { enrollment_status: 'all' },
                    dataType: 'json',
                    success: function (response) {
                        var activeTbody = $('#activeStudentsTable tbody');
                        var transferredTbody = $('#transferredStudentsTable tbody');
                        activeTbody.empty();
                        transferredTbody.empty();

                        if (response.error_code === 'no_enrollments') {
                            activeTbody.html('<tr><td colspan="10" class="text-center text-muted">' + (response.message || 'No enrollments for selected year.') + '</td></tr>');
                            $('#statTotalStudents').text(0);
                            $('#statMaleStudents').text(0);
                            $('#statFemaleStudents').text(0);
                            $('#statHealthIssues').text(0);
                            window.allStudentsForExport = [];
                            return;
                        }

                        if (response.students && response.students.length > 0) {
                            // Active enrollments only for stats / export
                            var activeStudents = response.students.filter(function (s) {
                                return (s.enrollment_status || '') === 'Active';
                            });

                            // Calculate statistics from active enrollments only
                            var activeTotal = activeStudents.length;
                            var activeMale = activeStudents.filter(function (s) { return s.gender === 'Male'; }).length;
                            var activeFemale = activeStudents.filter(function (s) { return s.gender === 'Female'; }).length;
                            var activeHealthIssues = activeStudents.filter(function (s) { return s.has_health_issues === true || s.has_health_issues === 'true'; }).length;

                            // Update statistics display (only active students)
                            $('#statTotalStudents').text(activeTotal);
                            $('#statMaleStudents').text(activeMale);
                            $('#statFemaleStudents').text(activeFemale);
                            $('#statHealthIssues').text(activeHealthIssues);

                            // Store all students data globally for statistics and filtering (only active)
                            allStudentsData = activeStudents.map(function (s) {
                                return {
                                    studentID: s.studentID,
                                    admission_number: s.admission_number,
                                    gender: s.gender,
                                    admission_date: s.admission_date,
                                    subclassID: s.subclassID,
                                    has_health_issues: s.has_health_issues || false,
                                    status: s.status || 'Active',
                                    enrollment_status: s.enrollment_status || 'Active'
                                };
                            });

                            // Store full students data globally for export (only active)
                            window.allStudentsForExport = activeStudents.map(function (s) {
                                return {
                                    studentID: s.studentID,
                                    admission_number: s.admission_number || 'N/A',
                                    first_name: s.first_name || '',
                                    middle_name: s.middle_name || '',
                                    last_name: s.last_name || '',
                                    full_name: (s.first_name || '') + ' ' + (s.middle_name || '') + ' ' + (s.last_name || ''),
                                    gender: s.gender || 'N/A',
                                    date_of_birth: s.date_of_birth || 'N/A',
                                    admission_date: s.admission_date || 'N/A',
                                    subclassID: s.subclassID,
                                    subclass_display: s.subclass_display || (s.class_name && s.subclass_name ? s.class_name + ' - ' + s.subclass_name : (s.subclass_name || 'N/A')),
                                    parent_name: s.parent_name || 'Not Assigned',
                                    address: s.address || 'N/A',
                                    status: s.status || 'Active',
                                    enrollment_status: s.enrollment_status || 'Active',
                                    has_health_issues: s.has_health_issues || false,
                                    photo: s.photo || null
                                };
                            });
                            console.log('Students data stored for export (loadStudents):', window.allStudentsForExport.length, 'students');

                            var activeIndex = 0;
                            var transferredIndex = 0;
                            var schoolType = '{{ isset($school_details) ? $school_details->school_type : "Secondary" }}';

                            // Function to generate random color based on student name (deterministic)
                            function getColorFromName(name) {
                                if (!name) return '#940000';
                                var colors = [
                                    '#940000', '#007bff', '#28a745', '#ffc107', '#dc3545',
                                    '#17a2b8', '#6f42c1', '#e83e8c', '#fd7e14', '#20c997',
                                    '#6610f2', '#6c757d', '#343a40', '#f8f9fa', '#212529',
                                    '#1abc9c', '#3498db', '#9b59b6', '#e74c3c', '#f39c12',
                                    '#16a085', '#2980b9', '#8e44ad', '#c0392b', '#d35400',
                                    '#27ae60', '#34495e', '#e67e22', '#95a5a6', '#2c3e50'
                                ];
                                var hash = 0;
                                for (var i = 0; i < name.length; i++) {
                                    hash = name.charCodeAt(i) + ((hash << 5) - hash);
                                }
                                return colors[Math.abs(hash) % colors.length];
                            }

                            $.each(response.students, function (index, student) {
                                var baseUrl = '{{ asset("") }}';
                                var photoUrl = '';

                                // Get first letter of student name
                                var firstName = student.first_name || '';
                                var firstLetter = firstName ? firstName.charAt(0).toUpperCase() : 'N';

                                // Generate color based on student name
                                var studentFullName = (student.first_name || '') + ' ' + (student.last_name || '');
                                var placeholderColor = getColorFromName(studentFullName);

                                // Determine photo URL - path is public/userImages
                                if (student.photo) {
                                    // Ensure we use correct path: public/userImages/filename
                                    photoUrl = baseUrl + 'userImages/' + student.photo;
                                } else {
                                    photoUrl = '';
                                }

                                // Create photo HTML with proper error handling and placeholder
                                // If image fails to load or doesn't exist, show first letter with random color
                                var photoHtml = '';
                                if (photoUrl) {
                                    photoHtml = '<div style="position: relative; display: inline-block;">' +
                                        '<img src="' + photoUrl + '" alt="Student Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #940000; cursor: pointer;" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                                        '<div class="rounded-circle d-none align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>' +
                                        '</div>';
                                } else {
                                    photoHtml = '<div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>';
                                }

                                var actionButtons = '<button class="btn btn-sm btn-info view-student-btn" data-student-id="' + student.studentID + '" title="View Details"><i class="bi bi-eye"></i></button> ' +
                                    '<button class="btn btn-sm btn-warning edit-student-btn" data-student-id="' + student.studentID + '" title="Edit"><i class="bi bi-pencil-square"></i></button> ';

                                var enrollmentStatus = student.enrollment_status || '';
                                var isActiveEnrolled = enrollmentStatus === 'Active';

                                // Other enrollments tab (non-Active enrollment for selected year)
                                if (!isActiveEnrolled) {
                                    // Transferred Students
                                    if (student.status === 'Transferred') {
                                        actionButtons += '<button class="btn btn-sm btn-success activate-student-btn" data-student-id="' + student.studentID + '" title="Activate Student"><i class="bi bi-check-circle"></i></button> ';
                                        // Always show revert button if old_subclassID exists (student came from another class)
                                        if (student.old_subclassID && student.old_subclass_info) {
                                            actionButtons += '<button class="btn btn-sm btn-secondary revert-transfer-btn" data-student-id="' + student.studentID + '" title="Revert to ' + (student.old_subclass_info.display_name || 'Previous Class') + '"><i class="bi bi-arrow-left-circle"></i></button> ';
                                        }
                                    }
                                    actionButtons += '<button class="btn btn-sm btn-danger delete-student-btn" data-student-id="' + student.studentID + '" title="Delete"><i class="bi bi-trash-fill"></i></button>';

                                    // Display grade/division
                                    var gradeDisplay = '<span class="text-muted">N/A</span>';
                                    var gradeClass = '';
                                    if (student.student_grade) {
                                        var grade = student.student_grade;

                                        // Determine grade class based on grade format
                                        if (grade.startsWith('I.')) {
                                            gradeClass = 'bg-success text-white';
                                        } else if (grade.startsWith('II.')) {
                                            gradeClass = 'bg-info text-white';
                                        } else if (grade.startsWith('III.')) {
                                            gradeClass = 'bg-warning text-dark';
                                        } else if (grade.startsWith('IV.')) {
                                            gradeClass = 'bg-danger text-white';
                                        } else if (grade.startsWith('0.')) {
                                            gradeClass = 'bg-secondary text-white';
                                        } else if (grade === 'Division One') {
                                            gradeClass = 'bg-success text-white';
                                        } else if (grade === 'Division Two') {
                                            gradeClass = 'bg-info text-white';
                                        } else if (grade === 'Division Three') {
                                            gradeClass = 'bg-warning text-dark';
                                        } else if (grade === 'Division Four') {
                                            gradeClass = 'bg-danger text-white';
                                        } else {
                                            gradeClass = 'bg-secondary text-white';
                                        }

                                        gradeDisplay = '<span class="badge ' + gradeClass + '">' + grade + '</span>';
                                    }

                                    // Previous class info - show subclass_name only
                                    var previousClass = '<span class="text-muted">N/A</span>';
                                    if (student.old_subclass_info) {
                                        previousClass = '<strong>' + (student.old_subclass_info.subclass_name || student.old_subclass_info.display_name || 'N/A') + '</strong>';
                                    } else if (enrollmentStatus) {
                                        previousClass = '<span class="badge badge-secondary">' + enrollmentStatus + '</span>';
                                    }

                                    var subclassIDForFilter = student.subclassID || '';
                                    var subclassDisplayOther = student.subclass_display || (student.class_name && student.subclass_name ? student.class_name + ' - ' + student.subclass_name : (student.subclass_name || 'N/A'));
                                    var row = $('<tr class="enrollment-inactive-row">')
                                        .attr('data-subclass-id', subclassIDForFilter)
                                        .attr('data-admission-date', student.admission_date || '')
                                        .attr('data-has-health-issues', student.has_health_issues || false)
                                        .html(
                                            '<td>' + (transferredIndex + 1) + '</td>' +
                                            '<td>' + photoHtml + '</td>' +
                                            '<td>' + (student.admission_number || 'N/A') + '</td>' +
                                            '<td>' + (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '') + '</td>' +
                                            '<td>' + (student.gender || 'N/A') + '</td>' +
                                            (isCoordinatorView ? '<td>' + subclassDisplayOther + '</td>' : '') +
                                            '<td>' + previousClass + '</td>' +
                                            '<td>' + gradeDisplay + '</td>' +
                                            '<td>' + (student.parent_name || 'Not Assigned') + '</td>' +
                                            '<td>' + actionButtons + '</td>'
                                        );
                                    transferredTbody.append(row);
                                    transferredIndex++;
                                } else {
                                    // Active enrolled students
                                    // Add Send to Fingerprint Device button (always show, backend will check if already has fingerprint_id)
                                    actionButtons += '<a href="#" class="btn btn-sm btn-success text-white send-student-to-fingerprint-btn" data-student-id="' + student.studentID + '" data-student-name="' + (student.first_name || '') + '" data-fingerprint-id="' + (student.fingerprint_id || '') + '" title="Send to Fingerprint Device"><i class="bi bi-fingerprint"></i></a> ';

                                    // Only show delete button for non-active students
                                    if (student.status !== 'Active') {
                                        actionButtons += '<button class="btn btn-sm btn-danger delete-student-btn" data-student-id="' + student.studentID + '" title="Delete"><i class="bi bi-trash-fill"></i></button>';
                                    }

                                    var statusBadge = '<span class="badge badge-success">' + (enrollmentStatus || student.status || 'Active') + '</span>';

                                    // Fingerprint Status
                                    var fingerprintStatus = '';
                                    if (student.fingerprint_id) {
                                        if (student.sent_to_device) {
                                            var captureCount = student.fingerprint_capture_count || 0;
                                            if (captureCount >= 3) {
                                                fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Captured (ID: ' + student.fingerprint_id + ')</span>';
                                            } else if (captureCount > 0) {
                                                fingerprintStatus = '<span class="badge badge-warning"><i class="bi bi-hourglass-split"></i> In Progress (' + captureCount + '/3) - ID: ' + student.fingerprint_id + '</span>';
                                            } else {
                                                fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Sent (ID: ' + student.fingerprint_id + ')</span>';
                                            }
                                        } else {
                                            fingerprintStatus = '<span class="badge badge-success"><i class="bi bi-check-circle"></i> Sent (ID: ' + student.fingerprint_id + ')</span>';
                                        }
                                    } else {
                                        fingerprintStatus = '<span class="badge badge-secondary"><i class="bi bi-dash"></i> No ID</span>';
                                    }

                                    var subclassIDForFilter = student.subclassID || '';
                                    var subclassDisplay = student.subclass_display || (student.class_name && student.subclass_name ? student.class_name + ' - ' + student.subclass_name : (student.subclass_name || 'N/A'));

                                    var row = $('<tr>')
                                        .attr('data-subclass-id', subclassIDForFilter)
                                        .attr('data-admission-date', student.admission_date || '')
                                        .attr('data-has-health-issues', student.has_health_issues || false)
                                        .html(
                                            '<td>' + (activeIndex + 1) + '</td>' +
                                            '<td>' + photoHtml + '</td>' +
                                            '<td>' + (student.admission_number || 'N/A') + '</td>' +
                                            '<td>' + (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '') + '</td>' +
                                            '<td>' + (student.gender || 'N/A') + '</td>' +
                                            (isCoordinatorView ? '<td>' + subclassDisplay + '</td>' : '') +
                                            '<td>' + (student.parent_name || 'Not Assigned') + '</td>' +
                                            '<td>' + fingerprintStatus + '</td>' +
                                            '<td>' + statusBadge + '</td>' +
                                            '<td><div class="d-flex justify-content-center align-items-center gap-2">' + actionButtons + '</div></td>'
                                        );
                                    activeTbody.append(row);
                                    activeIndex++;
                                }
                            });

                            // Initialize DataTables
                            // Destroy existing DataTable instances if they exist
                            if ($.fn.DataTable.isDataTable('#activeStudentsTable')) {
                                $('#activeStudentsTable').DataTable().destroy();
                            }
                            if ($.fn.DataTable.isDataTable('#transferredStudentsTable')) {
                                $('#transferredStudentsTable').DataTable().destroy();
                            }

                            // Initialize DataTable for Active Students
                            $('#activeStudentsTable').DataTable({
                                pageLength: 25,
                                order: [[3, 'asc']], // Sort by Name column
                                language: {
                                    search: "Search:",
                                    lengthMenu: "Show _MENU_ students per page",
                                    info: "Showing _START_ to _END_ of _TOTAL_ students",
                                    infoEmpty: "No active students found",
                                    infoFiltered: "(filtered from _MAX_ total students)",
                                    emptyTable: "No active students found",
                                    zeroRecords: "No matching students found",
                                    paginate: {
                                        first: "First",
                                        last: "Last",
                                        next: "Next",
                                        previous: "Previous"
                                    }
                                },
                                responsive: true,
                                columnDefs: [
                                    { orderable: false, targets: [1, 8] } // Disable sorting on Photo and Actions columns
                                ]
                            });

                            // Initialize DataTable for Transferred Students
                            $('#transferredStudentsTable').DataTable({
                                pageLength: 25,
                                order: [[3, 'asc']], // Sort by Name column
                                language: {
                                    search: "Search:",
                                    lengthMenu: "Show _MENU_ students per page",
                                    info: "Showing _START_ to _END_ of _TOTAL_ students",
                                    infoEmpty: "No transferred students found",
                                    infoFiltered: "(filtered from _MAX_ total students)",
                                    emptyTable: "No transferred students found",
                                    zeroRecords: "No matching students found",
                                    paginate: {
                                        first: "First",
                                        last: "Last",
                                        next: "Next",
                                        previous: "Previous"
                                    }
                                },
                                responsive: true,
                                columnDefs: [
                                    { orderable: false, targets: [1, 8] } // Disable sorting on Photo and Actions columns
                                ]
                            });
                        } else {
                            // No students at all - initialize empty DataTables
                            if ($.fn.DataTable.isDataTable('#activeStudentsTable')) {
                                $('#activeStudentsTable').DataTable().destroy();
                            }
                            if ($.fn.DataTable.isDataTable('#transferredStudentsTable')) {
                                $('#transferredStudentsTable').DataTable().destroy();
                            }

                            // Initialize empty DataTable for Active Students
                            $('#activeStudentsTable').DataTable({
                                pageLength: 25,
                                language: {
                                    search: "Search:",
                                    lengthMenu: "Show _MENU_ students per page",
                                    info: "Showing _START_ to _END_ of _TOTAL_ students",
                                    infoEmpty: "No students found",
                                    infoFiltered: "(filtered from _MAX_ total students)",
                                    emptyTable: "No students found",
                                    zeroRecords: "No matching students found",
                                    paginate: {
                                        first: "First",
                                        last: "Last",
                                        next: "Next",
                                        previous: "Previous"
                                    }
                                },
                                responsive: true,
                                columnDefs: [
                                    { orderable: false, targets: [1, 8] }
                                ]
                            });

                            // Initialize empty DataTable for Transferred Students
                            $('#transferredStudentsTable').DataTable({
                                pageLength: 25,
                                language: {
                                    search: "Search:",
                                    lengthMenu: "Show _MENU_ students per page",
                                    info: "Showing _START_ to _END_ of _TOTAL_ students",
                                    infoEmpty: "No students found",
                                    infoFiltered: "(filtered from _MAX_ total students)",
                                    emptyTable: "No students found",
                                    zeroRecords: "No matching students found",
                                    paginate: {
                                        first: "First",
                                        last: "Last",
                                        next: "Next",
                                        previous: "Previous"
                                    }
                                },
                                responsive: true,
                                columnDefs: [
                                    { orderable: false, targets: [1, 8] }
                                ]
                            });
                        }
                    },
                    error: function (xhr) {
                        var errorMessage = 'Error loading students';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMessage = xhr.responseJSON.error;
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 403) {
                            errorMessage = 'You do not have permission to view students.';
                        } else if (xhr.status === 404) {
                            errorMessage = 'Subclass not found.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error occurred. Please try again.';
                        }
                        $('#activeStudentsTable tbody').html('<tr><td colspan="8" class="text-center text-danger"><i class="bi bi-exclamation-triangle"></i> ' + errorMessage + '</td></tr>');
                        $('#transferredStudentsTable tbody').html('<tr><td colspan="9" class="text-center text-danger"><i class="bi bi-exclamation-triangle"></i> ' + errorMessage + '</td></tr>');
                    }
                });
            }

            // Load Parents
            function loadParents() {
                var requestData = {};

                if (isCoordinatorView && classID) {
                    // Coordinator view - load parents for all subclasses in main class
                    requestData = {
                        classID: classID,
                        coordinator: 'true'
                    };
                } else if (subclassID) {
                    // Class teacher view - load parents for specific subclass
                    requestData = {
                        subclassID: subclassID,
                        filterBySubclass: true
                    };
                } else {
                    $('#parentsTable tbody').html('<tr><td colspan="7" class="text-center text-danger">Class ID not found</td></tr>');
                    return;
                }

                console.log('Loading parents:', requestData);

                $.ajax({
                    url: '{{ route("get_parents") }}',
                    type: 'GET',
                    data: requestData,
                    dataType: 'json',
                    success: function (response) {
                        console.log('Parents response:', response);
                        var tbody = $('#parentsTable tbody');
                        tbody.empty();

                        if (response.success && response.parents && response.parents.length > 0) {
                            $.each(response.parents, function (index, parent) {
                                var photoHtml = '<img src="' + (parent.photo || '{{ asset("images/default-avatar.png") }}') + '" alt="Parent Photo" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">';
                                if (!parent.photo) {
                                    photoHtml = '<div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"><i class="bi bi-person text-white" style="font-size: 1.5rem;"></i></div>';
                                }

                                var row = '<tr>' +
                                    '<td>' + (index + 1) + '</td>' +
                                    '<td>' + photoHtml + '</td>' +
                                    '<td>' + (parent.first_name || '') + ' ' + (parent.middle_name || '') + ' ' + (parent.last_name || '') + '</td>' +
                                    '<td>' + (parent.phone || 'N/A') + '</td>' +
                                    '<td>' + (parent.email || 'N/A') + '</td>' +
                                    '<td>' + (parent.occupation || 'N/A') + '</td>' +
                                    '<td>' +
                                    '<button class="btn btn-sm btn-info view-parent-btn" data-parent-id="' + parent.parentID + '" title="View Details"><i class="bi bi-eye"></i></button> ' +
                                    '<button class="btn btn-sm btn-warning edit-parent-btn" data-parent-id="' + parent.parentID + '" title="Edit"><i class="bi bi-pencil-square"></i></button> ' +
                                    '<button class="btn btn-sm btn-danger delete-parent-btn" data-parent-id="' + parent.parentID + '" title="Delete"><i class="bi bi-trash-fill"></i></button>' +
                                    '</td>' +
                                    '</tr>';
                                tbody.append(row);
                            });
                        } else {
                            tbody.append('<tr><td colspan="7" class="text-center">Hakuna wazazi walioorodheshwa kwenye darasa hili</td></tr>');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading parents:', xhr, status, error);
                        $('#parentsTable tbody').html('<tr><td colspan="7" class="text-center text-danger">Error loading parents: ' + error + '</td></tr>');
                    }
                });
            }

            // View Parent Details
            $(document).on('click', '.view-parent-btn', function () {
                var parentID = $(this).data('parent-id');
                $.ajax({
                    url: '{{ url("get_parent") }}/' + parentID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.parent) {
                            var parent = response.parent;
                            var photoHtml = '';
                            if (parent.photo) {
                                photoHtml = '<div class="col-md-12 text-center mb-3">' +
                                    '<img src="' + parent.photo + '" alt="Parent Photo" class="img-fluid rounded" style="max-width: 200px; max-height: 200px;">' +
                                    '</div>';
                            }
                            var studentsHtml = '';
                            if (parent.students && parent.students.length > 0) {
                                studentsHtml = '<div class="col-md-12 mt-3"><strong><i class="bi bi-people"></i> Students:</strong><ul class="list-group mt-2">';
                                $.each(parent.students, function (i, student) {
                                    studentsHtml += '<li class="list-group-item">' + student.full_name + ' (' + student.admission_number + ') - ' + student.subclass_name + '</li>';
                                });
                                studentsHtml += '</ul></div>';
                            }
                            var html = photoHtml + '<div class="row">' +
                                '<div class="col-md-6"><strong><i class="bi bi-person"></i> Full Name:</strong></div><div class="col-md-6">' +
                                (parent.first_name || '') + ' ' + (parent.middle_name || '') + ' ' + (parent.last_name || '') + '</div>' +
                                '<div class="col-md-6"><strong><i class="bi bi-phone"></i> Phone:</strong></div><div class="col-md-6">' + (parent.phone || 'N/A') + '</div>' +
                                '<div class="col-md-6"><strong><i class="bi bi-envelope"></i> Email:</strong></div><div class="col-md-6">' + (parent.email || 'N/A') + '</div>' +
                                '<div class="col-md-6"><strong><i class="bi bi-briefcase"></i> Occupation:</strong></div><div class="col-md-6">' + (parent.occupation || 'N/A') + '</div>' +
                                '<div class="col-md-6"><strong><i class="bi bi-card-text"></i> National ID:</strong></div><div class="col-md-6">' + (parent.national_id || 'N/A') + '</div>' +
                                '<div class="col-md-6"><strong><i class="bi bi-gender-ambiguous"></i> Gender:</strong></div><div class="col-md-6">' + (parent.gender || 'N/A') + '</div>' +
                                '<div class="col-md-6"><strong><i class="bi bi-geo-alt"></i> Address:</strong></div><div class="col-md-6">' + (parent.address || 'N/A') + '</div>' +
                                studentsHtml +
                                '</div>';
                            $('#parentDetailsContent').html(html);
                            showModal('viewParentDetailsModal');
                        }
                    }
                });
            });

            // Edit Parent
            $(document).on('click', '.edit-parent-btn', function () {
                var parentID = $(this).data('parent-id');
                $.ajax({
                    url: '{{ url("get_parent") }}/' + parentID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.parent) {
                            var parent = response.parent;
                            var photoPreview = '';
                            if (parent.photo) {
                                photoPreview = '<div class="mb-3"><img src="' + parent.photo + '" alt="Current Photo" class="img-fluid rounded" style="max-width: 150px; max-height: 150px;"></div>';
                            }
                            var html = '<input type="hidden" name="parentID" value="' + parent.parentID + '">' +
                                photoPreview +
                                '<div class="row">' +
                                '<div class="col-md-4">' +
                                '<div class="form-group">' +
                                '<label>First Name <span class="text-danger">*</span></label>' +
                                '<input type="text" class="form-control" name="first_name" value="' + (parent.first_name || '') + '" required>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-4">' +
                                '<div class="form-group">' +
                                '<label>Middle Name</label>' +
                                '<input type="text" class="form-control" name="middle_name" value="' + (parent.middle_name || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-4">' +
                                '<div class="form-group">' +
                                '<label>Last Name <span class="text-danger">*</span></label>' +
                                '<input type="text" class="form-control" name="last_name" value="' + (parent.last_name || '') + '" required>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Gender</label>' +
                                '<select class="form-control" name="gender">' +
                                '<option value="">Select Gender</option>' +
                                '<option value="Male" ' + (parent.gender === 'Male' ? 'selected' : '') + '>Male</option>' +
                                '<option value="Female" ' + (parent.gender === 'Female' ? 'selected' : '') + '>Female</option>' +
                                '</select>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Phone Number <span class="text-danger">*</span></label>' +
                                '<input type="text" class="form-control" name="phone" value="' + (parent.phone || '') + '" required>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Email</label>' +
                                '<input type="email" class="form-control" name="email" value="' + (parent.email || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Occupation</label>' +
                                '<input type="text" class="form-control" name="occupation" value="' + (parent.occupation || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>National ID</label>' +
                                '<input type="text" class="form-control" name="national_id" value="' + (parent.national_id || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Address</label>' +
                                '<textarea class="form-control" name="address" rows="2">' + (parent.address || '') + '</textarea>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Update Photo</label>' +
                                '<input type="file" class="form-control-file" name="photo" accept="image/*">' +
                                '<small class="form-text text-muted">Max size: 2MB. Formats: JPG, JPEG, PNG</small>' +
                                '</div>';
                            $('#editParentContent').html(html);
                            showModal('editParentModal');
                        }
                    }
                });
            });

            // Delete Parent
            $(document).on('click', '.delete-parent-btn', function () {
                var parentID = $(this).data('parent-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This will permanently delete this parent',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("delete_parent") }}/' + parentID,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Deleted!', response.message || 'Parent deleted successfully', 'success')
                                        .then(function () {
                                            loadParents();
                                        });
                                } else {
                                    Swal.fire('Error', response.message || 'Failed to delete parent', 'error');
                                }
                            },
                            error: function (xhr) {
                                var errorMsg = 'Network error occurred';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.fire('Error', errorMsg, 'error');
                            }
                        });
                    }
                });
            });

            // Edit Parent Form
            $('#editParentForm').on('submit', function (e) {
                e.preventDefault();

                $('.text-danger').hide().text('');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                var formData = new FormData(this);
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: '{{ route("update_parent") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.prop('disabled', false).html(originalText);
                        if (response.success) {
                            Swal.fire('Success', response.message || 'Parent updated successfully', 'success')
                                .then(function () {
                                    $('#editParentModal').modal('hide');
                                    loadParents();
                                });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to update parent', 'error');
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalText);

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function (field, message) {
                                var input = $('[name="' + field + '"]');
                                if (input.length > 0) {
                                    input.addClass('is-invalid');
                                    input.after('<div class="invalid-feedback">' + message + '</div>');
                                }
                            });
                            Swal.fire('Validation Error', 'Please check the form for errors', 'error');
                        } else {
                            var errorMsg = 'Network error occurred';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            Swal.fire('Error', errorMsg, 'error');
                        }
                    }
                });
            });

            // Load Parents Dropdown
            function loadParentsDropdown() {
                $.ajax({
                    url: '{{ route("get_parents") }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        var select = $('#parentID');
                        select.empty().append('<option value="">Select Parent (Optional)</option>');
                        if (response.parents && response.parents.length > 0) {
                            $.each(response.parents, function (index, parent) {
                                select.append('<option value="' + parent.parentID + '">' +
                                    (parent.first_name || '') + ' ' + (parent.last_name || '') +
                                    ' (' + (parent.phone || '') + ')' +
                                    '</option>');
                            });
                        }
                    }
                });
            }

            // View Student Details - Using same handler as manage_student.blade.php
            $(document).on('click', '.view-student-btn', function () {
                let studentID = $(this).data('student-id');
                let currentStudentID = studentID; // Store for use in other functions

                $.ajax({
                    url: '{{ route("get_student_details", ":id") }}'.replace(':id', studentID),
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            let student = response.student;

                            // Create tab structure
                            let html = '<ul class="nav nav-tabs mb-3" id="studentDetailsTabs" role="tablist" style="border-radius: 0;">';
                            html += '<li class="nav-item" role="presentation">';
                            html += '<a class="nav-link active" id="particulars-tab" data-bs-toggle="tab" href="#particulars-pane" role="tab" aria-controls="particulars-pane" aria-selected="true">';
                            html += '<i class="bi bi-person-vcard"></i> Student Particulars';
                            html += '</a>';
                            html += '</li>';
                            html += '<li class="nav-item" role="presentation">';
                            html += '<a class="nav-link" id="academic-tab" data-bs-toggle="tab" href="#academic-pane" role="tab" aria-controls="academic-pane" aria-selected="false">';
                            html += '<i class="bi bi-book"></i> Academic Details';
                            html += '</a>';
                            html += '</li>';
                            html += '</ul>';

                            html += '<div class="tab-content" id="studentDetailsTabContent">';

                            // Tab 1: Student Particulars
                            html += '<div class="tab-pane fade show active" id="particulars-pane" role="tabpanel" aria-labelledby="particulars-tab">';
                            html += '<div class="school-details-card" style="border-radius: 0;">';
                            html += '<div class="school-header">';
                            html += '<div class="d-flex align-items-center">';
                            html += '<div class="school-logo-preview me-3">';
                            html += '<img src="' + student.photo + '" alt="' + student.full_name + '">';
                            html += '</div>';
                            html += '<div>';
                            // Check for bad health conditions - support both boolean and integer values
                            let hasBadHealth = false;
                            let healthConditions = [];

                            // Check is_disabled (can be true, 1, or "1")
                            if (student.is_disabled === true || student.is_disabled == 1 || student.is_disabled === "1") {
                                hasBadHealth = true;
                                healthConditions.push('Disabled');
                            }

                            // Check has_epilepsy (can be true, 1, or "1")
                            if (student.has_epilepsy === true || student.has_epilepsy == 1 || student.has_epilepsy === "1") {
                                hasBadHealth = true;
                                healthConditions.push('Epilepsy/Seizure Disorder');
                            }

                            // Check has_allergies (can be true, 1, or "1")
                            if (student.has_allergies === true || student.has_allergies == 1 || student.has_allergies === "1") {
                                hasBadHealth = true;
                                healthConditions.push('Allergies');
                            }

                            // Check has_disability (can be true, 1, or "1")
                            if (student.has_disability === true || student.has_disability == 1 || student.has_disability === "1") {
                                hasBadHealth = true;
                                if (!healthConditions.includes('Disabled')) {
                                    healthConditions.push('Disability');
                                }
                            }

                            // Check has_chronic_illness (can be true, 1, or "1")
                            if (student.has_chronic_illness === true || student.has_chronic_illness == 1 || student.has_chronic_illness === "1") {
                                hasBadHealth = true;
                                healthConditions.push('Chronic Illness');
                            }

                            let healthAlertIcon = '';
                            if (hasBadHealth) {
                                healthAlertIcon = ' <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 1.2rem;" title="Health Condition Alert - This student has health conditions: ' + healthConditions.join(', ') + '"></i>';
                            }

                            html += '<h3 class="school-title">' + student.full_name + healthAlertIcon + '</h3>';
                            html += '<small class="text-muted">Admission: ' + student.admission_number + '</small>';
                            html += '</div>';
                            html += '</div>';
                            html += '<span class="badge bg-' + (student.status === 'Active' ? 'success' : 'secondary') + '">' + student.status + '</span>';
                            html += '</div>';

                            html += '<div class="school-info-grid">';
                            html += '<div class="info-item"><i class="bi bi-gender-ambiguous"></i><div class="info-item-content"><div class="info-item-label">Gender</div><div class="info-item-value">' + student.gender + '</div></div></div>';
                            html += '<div class="info-item"><i class="bi bi-calendar-event"></i><div class="info-item-content"><div class="info-item-label">Date of Birth</div><div class="info-item-value">' + student.date_of_birth + '</div></div></div>';
                            html += '<div class="info-item"><i class="bi bi-calendar-check"></i><div class="info-item-content"><div class="info-item-label">Admission Date</div><div class="info-item-value">' + student.admission_date + '</div></div></div>';
                            html += '<div class="info-item"><i class="bi bi-book"></i><div class="info-item-content"><div class="info-item-label">Class</div><div class="info-item-value">' + student.class + '</div></div></div>';
                            html += '<div class="info-item"><i class="bi bi-geo-alt"></i><div class="info-item-content"><div class="info-item-label">Address</div><div class="info-item-value">' + student.address + '</div></div></div>';

                            // Health Information Section - Rebuild health conditions array
                            let healthConditionsList = [];

                            // Check is_disabled (can be true, 1, or "1")
                            if (student.is_disabled === true || student.is_disabled == 1 || student.is_disabled === "1") {
                                let disabledText = '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i> Disabled</span>';
                                if (student.disability_details) {
                                    disabledText += '<br><small class="text-danger mt-1 d-block">Details: ' + student.disability_details + '</small>';
                                }
                                healthConditionsList.push(disabledText);
                            }

                            // Check has_disability (can be true, 1, or "1")
                            if (student.has_disability === true || student.has_disability == 1 || student.has_disability === "1") {
                                let disabilityText = '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i> Disability</span>';
                                if (student.disability_details) {
                                    disabilityText += '<br><small class="text-danger mt-1 d-block">Details: ' + student.disability_details + '</small>';
                                }
                                healthConditionsList.push(disabilityText);
                            }

                            // Check has_epilepsy (can be true, 1, or "1")
                            if (student.has_epilepsy === true || student.has_epilepsy == 1 || student.has_epilepsy === "1") {
                                healthConditionsList.push('<span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i> Epilepsy/Seizure Disorder</span>');
                            }

                            // Check has_allergies (can be true, 1, or "1")
                            if (student.has_allergies === true || student.has_allergies == 1 || student.has_allergies === "1") {
                                let allergiesText = '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i> Allergies</span>';
                                if (student.allergies_details) {
                                    allergiesText += '<br><small class="text-danger mt-1 d-block">Details: ' + student.allergies_details + '</small>';
                                }
                                healthConditionsList.push(allergiesText);
                            }

                            // Check has_chronic_illness (can be true, 1, or "1")
                            if (student.has_chronic_illness === true || student.has_chronic_illness == 1 || student.has_chronic_illness === "1") {
                                let chronicText = '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill"></i> Chronic Illness</span>';
                                if (student.chronic_illness_details) {
                                    chronicText += '<br><small class="text-danger mt-1 d-block">Details: ' + student.chronic_illness_details + '</small>';
                                }
                                healthConditionsList.push(chronicText);
                            }

                            // Check general_health_condition - separate good health from bad health
                            let generalHealthCondition = '';
                            let isGoodHealth = false;
                            if (student.general_health_condition && student.general_health_condition !== 'N/A' && student.general_health_condition.trim() !== '') {
                                let healthConditionLower = student.general_health_condition.toLowerCase().trim();
                                // Check if it's a positive/good health condition
                                if (healthConditionLower === 'good' || healthConditionLower === 'excellent' || healthConditionLower === 'fine' || healthConditionLower === 'healthy') {
                                    isGoodHealth = true;
                                    generalHealthCondition = student.general_health_condition;
                                } else {
                                    // Bad health condition - add to alert list
                                    healthConditionsList.push('<span class="badge bg-warning text-dark"><i class="bi bi-info-circle-fill"></i> General Health: ' + student.general_health_condition + '</span>');
                                }
                            }

                            // Display health conditions alert if there are bad conditions
                            if (healthConditionsList.length > 0) {
                                html += '<div class="info-item" style="grid-column: 1 / -1; background-color: #fff5f5; border: 2px solid #dc3545; border-radius: 0; padding: 15px;">';
                                html += '<i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 1.5rem;"></i>';
                                html += '<div class="info-item-content">';
                                html += '<div class="info-item-label" style="color: #dc3545; font-weight: 700; font-size: 0.9rem;">HEALTH CONDITIONS ALERT</div>';
                                html += '<div class="info-item-value mt-2">' + healthConditionsList.join('<br>') + '</div>';
                                html += '</div>';
                                html += '</div>';
                            } else {
                                // Display good health status (green) ONLY if there are NO bad health conditions
                                html += '<div class="info-item" style="grid-column: 1 / -1; background-color: #f0f9f0; border: 2px solid #28a745; border-radius: 0; padding: 15px;">';
                                html += '<i class="bi bi-heart-pulse-fill text-success" style="font-size: 1.5rem;"></i>';
                                html += '<div class="info-item-content">';
                                html += '<div class="info-item-label" style="color: #28a745; font-weight: 700; font-size: 0.9rem;">HEALTH STATUS</div>';
                                if (isGoodHealth && generalHealthCondition) {
                                    html += '<div class="info-item-value mt-2"><span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> ' + generalHealthCondition + '</span></div>';
                                } else {
                                    html += '<div class="info-item-value mt-2"><span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Good Health</span></div>';
                                }
                                html += '</div>';
                                html += '</div>';
                            }

                            // Parent Information
                            if (student.parent) {
                                html += '<div class="info-item" style="grid-column: 1 / -1; background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6;">';
                                html += '<i class="bi bi-person-heart text-primary-custom" style="font-size: 1.5rem;"></i>';
                                html += '<div class="info-item-content">';
                                html += '<div class="info-item-label" style="font-weight: 700; font-size: 0.9rem; color: #940000;">PARENT INFORMATION</div>';
                                html += '<div class="row mt-2">';
                                html += '<div class="col-md-6"><div class="info-item-label">Name</div><div class="info-item-value">' + student.parent.full_name + '</div></div>';
                                html += '<div class="col-md-6"><div class="info-item-label">Phone</div><div class="info-item-value">' + student.parent.phone + '</div></div>';
                                html += '<div class="col-md-6"><div class="info-item-label">Email</div><div class="info-item-value">' + student.parent.email + '</div></div>';
                                html += '<div class="col-md-6"><div class="info-item-label">Occupation</div><div class="info-item-value">' + student.parent.occupation + '</div></div>';
                                if (student.parent.relationship) {
                                    html += '<div class="col-md-6"><div class="info-item-label">Relationship</div><div class="info-item-value">' + student.parent.relationship + '</div></div>';
                                }
                                html += '</div>';
                                html += '</div>';
                                html += '</div>';
                            }

                            // Emergency Contact (Next of Kin)
                            if (student.emergency_contact_name && student.emergency_contact_name !== 'N/A') {
                                html += '<div class="info-item" style="grid-column: 1 / -1; background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6;">';
                                html += '<i class="bi bi-telephone-forward text-warning" style="font-size: 1.5rem;"></i>';
                                html += '<div class="info-item-content">';
                                html += '<div class="info-item-label" style="font-weight: 700; font-size: 0.9rem; color: #940000;">EMERGENCY CONTACT (NEXT OF KIN)</div>';
                                html += '<div class="row mt-2">';
                                html += '<div class="col-md-4"><div class="info-item-label">Name</div><div class="info-item-value">' + (student.emergency_contact_name || 'N/A') + '</div></div>';
                                html += '<div class="col-md-4"><div class="info-item-label">Relationship</div><div class="info-item-value">' + (student.emergency_contact_relationship || 'N/A') + '</div></div>';
                                html += '<div class="col-md-4"><div class="info-item-label">Phone</div><div class="info-item-value">' + (student.emergency_contact_phone || 'N/A') + '</div></div>';
                                html += '</div>';
                                html += '</div>';
                                html += '</div>';
                            }

                            // Registration Information
                            if (student.registering_officer_name && student.registering_officer_name !== 'N/A') {
                                html += '<div class="info-item" style="grid-column: 1 / -1; background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6;">';
                                html += '<i class="bi bi-person-check text-info" style="font-size: 1.5rem;"></i>';
                                html += '<div class="info-item-content">';
                                html += '<div class="info-item-label" style="font-weight: 700; font-size: 0.9rem; color: #940000;">REGISTRATION INFORMATION</div>';
                                html += '<div class="row mt-2">';
                                html += '<div class="col-md-6"><div class="info-item-label">Registered By</div><div class="info-item-value">' + (student.registering_officer_name || 'N/A') + '</div></div>';
                                html += '<div class="col-md-6"><div class="info-item-label">Registration Date</div><div class="info-item-value">' + (student.declaration_date || 'N/A') + '</div></div>';
                                html += '</div>';
                                html += '</div>';
                                html += '</div>';
                            }

                            // Additional Student Details
                            html += '<div class="info-item"><i class="bi bi-card-text"></i><div class="info-item-content"><div class="info-item-label">Birth Certificate Number</div><div class="info-item-value">' + (student.birth_certificate_number || 'N/A') + '</div></div></div>';
                            html += '<div class="info-item"><i class="bi bi-heart"></i><div class="info-item-content"><div class="info-item-label">Religion</div><div class="info-item-value">' + (student.religion || 'N/A') + '</div></div></div>';
                            html += '<div class="info-item"><i class="bi bi-globe"></i><div class="info-item-content"><div class="info-item-label">Nationality</div><div class="info-item-value">' + (student.nationality || 'N/A') + '</div></div></div>';
                            if (student.immunization_details && student.immunization_details !== 'N/A') {
                                html += '<div class="info-item" style="grid-column: 1 / -1;"><i class="bi bi-shield-check"></i><div class="info-item-content"><div class="info-item-label">Immunization Details</div><div class="info-item-value">' + student.immunization_details + '</div></div></div>';
                            }

                            html += '</div></div>'; // Close school-details-card
                            html += '</div>'; // Close particulars-pane

                            // Tab 2: Academic Details
                            html += '<div class="tab-pane fade" id="academic-pane" role="tabpanel" aria-labelledby="academic-tab">';
                            html += '<div class="p-4" style="border-radius: 0;">';
                            html += '<div class="mb-4">';
                            html += '<label class="form-label fw-bold mb-2"><i class="bi bi-calendar"></i> Academic Year</label>';
                            html += '<select class="form-control" id="academicYearSelector" data-student-id="' + studentID + '" style="border-radius: 0;">';
                            html += '<option value="">Loading...</option>';
                            html += '</select>';
                            html += '</div>';

                            // Class Widget (Expandable)
                            html += '<div class="card mb-3 academic-widget" id="classWidget" style="border-radius: 0; cursor: pointer; border: 2px solid #dee2e6;" data-expanded="false">';
                            html += '<div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center" style="border-radius: 0;">';
                            html += '<div><i class="bi bi-book"></i> <strong>Class</strong></div>';
                            html += '<i class="bi bi-chevron-down widget-toggle-icon"></i>';
                            html += '</div>';
                            html += '<div class="card-body widget-content" style="display: none;">';
                            html += '<div id="classWidgetContent">';
                            html += '<p class="text-muted text-center py-3">Select Academic Year first</p>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';

                            // Results Widget (Expandable)
                            html += '<div class="card mb-3 academic-widget" id="resultsWidget" style="border-radius: 0; cursor: pointer; border: 2px solid #dee2e6;" data-expanded="false">';
                            html += '<div class="card-header bg-info text-white d-flex justify-content-between align-items-center" style="border-radius: 0;">';
                            html += '<div><i class="bi bi-file-earmark-text"></i> <strong>Results</strong></div>';
                            html += '<i class="bi bi-chevron-down widget-toggle-icon"></i>';
                            html += '</div>';
                            html += '<div class="card-body widget-content" style="display: none;">';
                            html += '<div id="resultsWidgetContent">';
                            html += '<p class="text-muted text-center py-3">Select Academic Year first</p>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';

                            // Attendance Widget (Expandable)
                            html += '<div class="card mb-3 academic-widget" id="attendanceWidget" style="border-radius: 0; cursor: pointer; border: 2px solid #dee2e6;" data-expanded="false">';
                            html += '<div class="card-header bg-success text-white d-flex justify-content-between align-items-center" style="border-radius: 0;">';
                            html += '<div><i class="bi bi-calendar-check"></i> <strong>Attendance</strong></div>';
                            html += '<i class="bi bi-chevron-down widget-toggle-icon"></i>';
                            html += '</div>';
                            html += '<div class="card-body widget-content" style="display: none;">';
                            html += '<div id="attendanceWidgetContent">';
                            html += '<p class="text-muted text-center py-3">Select Academic Year first</p>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';

                            // Payments Widget (Expandable)
                            html += '<div class="card mb-3 academic-widget" id="paymentsWidget" style="border-radius: 0; cursor: pointer; border: 2px solid #dee2e6;" data-expanded="false">';
                            html += '<div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center" style="border-radius: 0;">';
                            html += '<div><i class="bi bi-cash-coin"></i> <strong>Payments</strong></div>';
                            html += '<i class="bi bi-chevron-down widget-toggle-icon"></i>';
                            html += '</div>';
                            html += '<div class="card-body widget-content" style="display: none;">';
                            html += '<div id="paymentsWidgetContent">';
                            html += '<p class="text-muted text-center py-3">Select Academic Year first</p>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';

                            // Debits (Madeni) Widget (Expandable)
                            html += '<div class="card mb-3 academic-widget" id="debitsWidget" style="border-radius: 0; cursor: pointer; border: 2px solid #dee2e6;" data-expanded="false">';
                            html += '<div class="card-header bg-danger text-white d-flex justify-content-between align-items-center" style="border-radius: 0;">';
                            html += '<div><i class="bi bi-exclamation-triangle"></i> <strong>Debts (Madeni)</strong></div>';
                            html += '<i class="bi bi-chevron-down widget-toggle-icon"></i>';
                            html += '</div>';
                            html += '<div class="card-body widget-content" style="display: none;">';
                            html += '<div id="debitsWidgetContent">';
                            html += '<p class="text-muted text-center py-3">Select Academic Year first</p>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';

                            html += '</div>'; // Close p-4
                            html += '</div>'; // Close academic-pane

                            html += '</div>'; // Close tab-content

                            $('#studentDetailsContent').html(html);
                            initViewStudentModalTabs();
                            showModal('viewStudentModal');

                            setTimeout(function () {
                                if (typeof loadAcademicYearsForStudent === 'function') {
                                    loadAcademicYearsForStudent(studentID);
                                }
                            }, 100);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading student details:', error);
                        console.error('Response:', xhr.responseText);
                        console.error('Status:', status);
                        let errorMessage = 'Failed to load student details';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            try {
                                let errorData = JSON.parse(xhr.responseText);
                                if (errorData.message) {
                                    errorMessage = errorData.message;
                                }
                            } catch (e) {
                                // Not JSON, use response text if short
                                if (xhr.responseText.length < 200) {
                                    errorMessage = xhr.responseText;
                                }
                            }
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage,
                            footer: 'Status: ' + xhr.status + ' | Error: ' + error
                        });
                    }
                });
            });

            // Edit Student
            $(document).on('click', '.edit-student-btn', function () {
                var studentID = $(this).data('student-id');
                $.ajax({
                    url: '{{ url("get_student") }}/' + studentID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.student) {
                            var student = response.student;
                            var photoPreview = '';
                            if (student.photo) {
                                photoPreview = '<div class="mb-3"><img src="' + student.photo + '" alt="Current Photo" class="img-fluid rounded" style="max-width: 150px; max-height: 150px;"></div>';
                            }
                            var html = '<input type="hidden" name="studentID" value="' + student.studentID + '">' +
                                photoPreview +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>First Name <span class="text-danger">*</span></label>' +
                                '<input type="text" class="form-control" name="first_name" value="' + (student.first_name || '') + '" required>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Middle Name</label>' +
                                '<input type="text" class="form-control" name="middle_name" value="' + (student.middle_name || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Last Name <span class="text-danger">*</span></label>' +
                                '<input type="text" class="form-control" name="last_name" value="' + (student.last_name || '') + '" required>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Gender <span class="text-danger">*</span></label>' +
                                '<select class="form-control" name="gender" required>' +
                                '<option value="">Select Gender</option>' +
                                '<option value="Male" ' + (student.gender === 'Male' ? 'selected' : '') + '>Male</option>' +
                                '<option value="Female" ' + (student.gender === 'Female' ? 'selected' : '') + '>Female</option>' +
                                '</select>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Admission Number <span class="text-danger">*</span></label>' +
                                '<input type="text" class="form-control" name="admission_number" value="' + (student.admission_number || '') + '" required>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Date of Birth</label>' +
                                '<input type="date" class="form-control" name="date_of_birth" value="' + (student.date_of_birth || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Admission Date</label>' +
                                '<input type="date" class="form-control" name="admission_date" value="' + (student.admission_date || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Status</label>' +
                                '<select class="form-control" name="status">' +
                                '<option value="Active" ' + (student.status === 'Active' ? 'selected' : '') + '>Active</option>' +
                                '<option value="Transferred" ' + (student.status === 'Transferred' ? 'selected' : '') + '>Transferred</option>' +
                                '<option value="Graduated" ' + (student.status === 'Graduated' ? 'selected' : '') + '>Graduated</option>' +
                                '<option value="Inactive" ' + (student.status === 'Inactive' ? 'selected' : '') + '>Inactive</option>' +
                                '</select>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Parent/Guardian</label>' +
                                '<select class="form-control" name="parentID" id="edit_parentID">' +
                                '<option value="">Select Parent (Optional)</option>' +
                                '</select>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Address</label>' +
                                '<textarea class="form-control" name="address" rows="2">' + (student.address || '') + '</textarea>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Birth Certificate Number</label>' +
                                '<input type="text" class="form-control" name="birth_certificate_number" value="' + (student.birth_certificate_number || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Religion</label>' +
                                '<input type="text" class="form-control" name="religion" value="' + (student.religion || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Nationality</label>' +
                                '<input type="text" class="form-control" name="nationality" value="' + (student.nationality || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>General Health Condition</label>' +
                                '<input type="text" class="form-control" name="general_health_condition" value="' + (student.general_health_condition || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-4">' +
                                '<div class="form-check">' +
                                '<input class="form-check-input" type="checkbox" name="has_disability" value="1" ' + ((student.has_disability == 1 || student.has_disability === true) ? 'checked' : '') + '>' +
                                '<label class="form-check-label">Has Disability</label>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-4">' +
                                '<div class="form-check">' +
                                '<input class="form-check-input" type="checkbox" name="has_chronic_illness" value="1" ' + ((student.has_chronic_illness == 1 || student.has_chronic_illness === true) ? 'checked' : '') + '>' +
                                '<label class="form-check-label">Has Chronic Illness</label>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-4">' +
                                '<div class="form-check">' +
                                '<input class="form-check-input" type="checkbox" name="is_disabled" value="1" ' + ((student.is_disabled == 1 || student.is_disabled === true) ? 'checked' : '') + '>' +
                                '<label class="form-check-label">Disabled</label>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-4">' +
                                '<div class="form-check">' +
                                '<input class="form-check-input" type="checkbox" name="has_epilepsy" value="1" ' + ((student.has_epilepsy == 1 || student.has_epilepsy === true) ? 'checked' : '') + '>' +
                                '<label class="form-check-label">Epilepsy</label>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-4">' +
                                '<div class="form-check">' +
                                '<input class="form-check-input" type="checkbox" name="has_allergies" value="1" ' + ((student.has_allergies == 1 || student.has_allergies === true) ? 'checked' : '') + '>' +
                                '<label class="form-check-label">Allergies</label>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Disability Details</label>' +
                                '<textarea class="form-control" name="disability_details" rows="2">' + (student.disability_details || '') + '</textarea>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Chronic Illness Details</label>' +
                                '<textarea class="form-control" name="chronic_illness_details" rows="2">' + (student.chronic_illness_details || '') + '</textarea>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Allergies Details</label>' +
                                '<textarea class="form-control" name="allergies_details" rows="2">' + (student.allergies_details || '') + '</textarea>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Immunization Details</label>' +
                                '<textarea class="form-control" name="immunization_details" rows="2">' + (student.immunization_details || '') + '</textarea>' +
                                '</div>' +
                                '<hr>' +
                                '<div class="row">' +
                                '<div class="col-md-4">' +
                                '<div class="form-group">' +
                                '<label>Emergency Contact Name</label>' +
                                '<input type="text" class="form-control" name="emergency_contact_name" value="' + (student.emergency_contact_name || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-4">' +
                                '<div class="form-group">' +
                                '<label>Emergency Relationship</label>' +
                                '<input type="text" class="form-control" name="emergency_contact_relationship" value="' + (student.emergency_contact_relationship || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-4">' +
                                '<div class="form-group">' +
                                '<label>Emergency Phone</label>' +
                                '<input type="text" class="form-control" name="emergency_contact_phone" value="' + (student.emergency_contact_phone || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<hr>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Declaration Date</label>' +
                                '<input type="date" class="form-control" name="declaration_date" value="' + (student.declaration_date || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Registering Officer Name</label>' +
                                '<input type="text" class="form-control" name="registering_officer_name" value="' + (student.registering_officer_name || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Registering Officer Title</label>' +
                                '<input type="text" class="form-control" name="registering_officer_title" value="' + (student.registering_officer_title || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-md-6">' +
                                '<div class="form-group">' +
                                '<label>Sponsor ID</label>' +
                                '<input type="number" class="form-control" name="sponsor_id" value="' + (student.sponsor_id || '') + '">' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Sponsorship Percentage</label>' +
                                '<input type="number" class="form-control" name="sponsorship_percentage" min="0" max="100" value="' + (student.sponsorship_percentage || '') + '">' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label>Update Photo</label>' +
                                '<input type="file" class="form-control-file" name="photo" accept="image/*">' +
                                '<small class="form-text text-muted">Max size: 2MB. Formats: JPG, JPEG, PNG</small>' +
                                '</div>';
                            $('#editStudentContent').html(html);

                            // Load parents dropdown
                            loadParentsDropdownForEdit(student.parentID);

                            showModal('editStudentModal');
                        }
                    }
                });
            });

            // Load Parents Dropdown for Edit
            function loadParentsDropdownForEdit(selectedParentID) {
                $.ajax({
                    url: '{{ route("get_parents") }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        var select = $('#edit_parentID');
                        select.empty().append('<option value="">Select Parent (Optional)</option>');
                        if (response.parents && response.parents.length > 0) {
                            $.each(response.parents, function (index, parent) {
                                var selected = (selectedParentID && parent.parentID == selectedParentID) ? 'selected' : '';
                                select.append('<option value="' + parent.parentID + '" ' + selected + '>' +
                                    (parent.first_name || '') + ' ' + (parent.last_name || '') +
                                    ' (' + (parent.phone || '') + ')' +
                                    '</option>');
                            });
                        }
                    }
                });
            }

            // Delete Student
            // Handle Send Student to Fingerprint Device Button Click
            $(document).off('click', '.send-student-to-fingerprint-btn').on('click', '.send-student-to-fingerprint-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                console.log('Fingerprint button clicked');

                var studentId = $(this).data('student-id');
                var studentName = $(this).data('student-name');
                var fingerprintId = $(this).data('fingerprint-id') || '';
                var $btn = $(this);
                var originalHtml = $btn.html();

                console.log('Student ID:', studentId, 'Name:', studentName, 'Fingerprint ID:', fingerprintId);

                // Check if student already has a fingerprint ID
                if (fingerprintId && fingerprintId.toString().trim() !== '') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Fingerprint ID Already Assigned',
                        html: 'This student already has a <strong>FINGERPRINT ID</strong>.<br><br>' +
                            'Please if it is not found on the device, register student to the device with this ID: <strong>' + fingerprintId + '</strong>',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#3085d6'
                    });
                    return false;
                }

                Swal.fire({
                    title: 'Send to Fingerprint Device?',
                    html: 'Are you sure you want to send <strong>' + studentName + '</strong> to the fingerprint device?<br><br><small class="text-muted">This will generate a unique fingerprint ID and register the student to the biometric device.</small>',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-fingerprint"></i> Yes, Send',
                    cancelButtonText: '<i class="bi bi-x-circle"></i> Cancel',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Sending...');

                        return $.ajax({
                            url: "{{ route('send_student_to_fingerprint') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                student_id: studentId
                            },
                            success: function (response) {
                                return response;
                            },
                            error: function (xhr) {
                                var errorMsg = 'Failed to send student to fingerprint device.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.showValidationMessage(errorMsg);
                                $btn.prop('disabled', false).html(originalHtml);
                            }
                        });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        var response = result.value;
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                html: 'Student <strong>' + studentName + '</strong> has been successfully sent to the fingerprint device.<br><br><small class="text-muted">Fingerprint ID: <strong>' + (response.fingerprint_id || 'N/A') + '</strong></small>',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Reload the page to show updated data
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Partial Success',
                                html: response.message || 'Student was processed but there may have been issues with the fingerprint device.',
                                confirmButtonText: 'OK'
                            });
                            $btn.prop('disabled', false).html(originalHtml);
                        }
                    } else {
                        $btn.prop('disabled', false).html(originalHtml);
                    }
                });

                return false;
            });

            $(document).on('click', '.delete-student-btn', function () {
                var studentID = $(this).data('student-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This will permanently delete this student',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("delete_student") }}/' + studentID,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Deleted!', response.message || 'Student deleted successfully', 'success')
                                        .then(function () {
                                            loadStudents();
                                        });
                                } else {
                                    Swal.fire('Error', response.message || 'Failed to delete student', 'error');
                                }
                            },
                            error: function (xhr) {
                                var errorMsg = 'Network error occurred';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.fire('Error', errorMsg, 'error');
                            }
                        });
                    }
                });
            });

            // Edit Student Form
            $('#editStudentForm').on('submit', function (e) {
                e.preventDefault();

                $('.text-danger').hide().text('');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                var formData = new FormData(this);
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: '{{ route("update_student") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.prop('disabled', false).html(originalText);
                        if (response.success) {
                            Swal.fire('Success', response.message || 'Student updated successfully', 'success')
                                .then(function () {
                                    $('#editStudentModal').modal('hide');
                                    loadStudents();
                                });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to update student', 'error');
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalText);

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function (field, message) {
                                var input = $('[name="' + field + '"]');
                                if (input.length > 0) {
                                    input.addClass('is-invalid');
                                    input.after('<div class="invalid-feedback">' + message + '</div>');
                                }
                            });
                            Swal.fire('Validation Error', 'Please check the form for errors', 'error');
                        } else {
                            var errorMsg = 'Network error occurred';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                            Swal.fire('Error', errorMsg, 'error');
                        }
                    }
                });
            });

            // Activate Student (for transferred students)
            $(document).on('click', '.activate-student-btn', function () {
                var studentID = $(this).data('student-id');
                Swal.fire({
                    title: 'Activate Student?',
                    text: 'This will activate the student in the current class',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, activate!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("activate_student") }}/' + studentID,
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Success', response.message || 'Student activated successfully', 'success')
                                        .then(function () {
                                            loadStudents();
                                        });
                                } else {
                                    Swal.fire('Error', response.message || 'Failed to activate student', 'error');
                                }
                            },
                            error: function (xhr) {
                                var errorMsg = 'Network error occurred';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.fire('Error', errorMsg, 'error');
                            }
                        });
                    }
                });
            });

            // Activate Student from Modal (for transferred students)
            $(document).on('click', '.activate-student-modal-btn', function () {
                var studentID = $(this).data('student-id');
                Swal.fire({
                    title: 'Activate Student?',
                    text: 'This will activate the student in the current class',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, activate!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("activate_student") }}/' + studentID,
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Success', response.message || 'Student activated successfully', 'success')
                                        .then(function () {
                                            $('#viewStudentDetailsModal').modal('hide');
                                            loadStudents();
                                        });
                                } else {
                                    Swal.fire('Error', response.message || 'Failed to activate student', 'error');
                                }
                            },
                            error: function (xhr) {
                                var errorMsg = 'Network error occurred';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.fire('Error', errorMsg, 'error');
                            }
                        });
                    }
                });
            });

            // Revert Transfer from Modal (for transferred students)
            $(document).on('click', '.revert-transfer-modal-btn', function () {
                var studentID = $(this).data('student-id');
                Swal.fire({
                    title: 'Revert Transfer?',
                    text: 'This will return the student to their previous class',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, revert!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("revert_transfer") }}/' + studentID,
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Success', response.message || 'Student reverted to previous class successfully', 'success')
                                        .then(function () {
                                            $('#viewStudentDetailsModal').modal('hide');
                                            loadStudents();
                                        });
                                } else {
                                    Swal.fire('Error', response.message || 'Failed to revert transfer', 'error');
                                }
                            },
                            error: function (xhr) {
                                var errorMsg = 'Network error occurred';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.fire('Error', errorMsg, 'error');
                            }
                        });
                    }
                });
            });

            // Revert Transfer (for transferred students)
            $(document).on('click', '.revert-transfer-btn', function () {
                var studentID = $(this).data('student-id');
                Swal.fire({
                    title: 'Revert Transfer?',
                    text: 'This will return the student to their previous class',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, revert!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url("revert_transfer") }}/' + studentID,
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Success', response.message || 'Student reverted to previous class successfully', 'success')
                                        .then(function () {
                                            loadStudents();
                                        });
                                } else {
                                    Swal.fire('Error', response.message || 'Failed to revert transfer', 'error');
                                }
                            },
                            error: function (xhr) {
                                var errorMsg = 'Network error occurred';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                Swal.fire('Error', errorMsg, 'error');
                            }
                        });
                    }
                });
            });


            // Download Parents PDF
            $('#downloadParentsPdfBtn').on('click', function () {
                if (!subclassID) {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }

                var btn = $(this);
                var originalText = btn.html();
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Generating PDF...');

                $.ajax({
                    url: '{{ url("get_parents_for_pdf") }}/' + subclassID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        btn.prop('disabled', false).html(originalText);

                        if (response.success) {
                            generateParentsPDF(response);
                        } else {
                            Swal.fire('Error', response.message || 'Failed to fetch data', 'error');
                        }
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html(originalText);
                        Swal.fire('Error', 'Failed to fetch data for PDF', 'error');
                    }
                });
            });

            // Store all examinations for search
            var allExaminations = [];
            var selectedExamID = null;

            // Load Examinations for Class
            function loadExaminationsForClass() {
                if (!subclassID) return;

                $('#examinationsList').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

                $.ajax({
                    url: '/get_examinations_for_subclass/' + subclassID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.examinations) {
                            allExaminations = response.examinations;
                            displayExaminations(allExaminations);
                            initializeExamSearch();
                        } else {
                            $('#examinationsList').html('<div class="alert alert-info">No examinations found for this school.</div>');
                        }
                    },
                    error: function (xhr) {
                        $('#examinationsList').html('<div class="alert alert-danger">Failed to load examinations.</div>');
                        Swal.fire('Error', 'Failed to load examinations', 'error');
                    }
                });
            }

            // Display examinations list
            function displayExaminations(exams) {
                if (!exams || exams.length === 0) {
                    $('#examinationsList').html('<div class="alert alert-info">No examinations found.</div>');
                    return;
                }

                var html = '<div class="list-group">';
                exams.forEach(function (exam) {
                    var examTypeText = exam.exam_type ? exam.exam_type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'N/A';
                    var statusClass = exam.status === 'Active' ? 'badge-success' : 'badge-secondary';
                    var isSelected = selectedExamID == exam.examID ? 'active' : '';

                    html += '<a href="#" class="list-group-item list-group-item-action exam-item ' + isSelected + '" data-exam-id="' + exam.examID + '" style="cursor: pointer; border-left: 4px solid ' + (isSelected ? '#940000' : '#dee2e6') + ';">';
                    html += '<div class="d-flex w-100 justify-content-between">';
                    html += '<h6 class="mb-1">' + exam.exam_name + '</h6>';
                    html += '<span class="badge ' + statusClass + '">' + exam.status + '</span>';
                    html += '</div>';
                    html += '<p class="mb-1"><small class="text-muted">Year: ' + exam.year + ' | Type: ' + examTypeText + '</small></p>';
                    if (exam.start_date && exam.end_date) {
                        html += '<small class="text-muted">' + exam.start_date + ' to ' + exam.end_date + '</small>';
                    }
                    html += '</a>';
                });
                html += '</div>';

                $('#examinationsList').html(html);

                // Add click handlers
                $('.exam-item').on('click', function (e) {
                    e.preventDefault();
                    var examID = $(this).data('exam-id');
                    selectExamination(examID);
                });
            }

            // Select examination
            function selectExamination(examID) {
                selectedExamID = examID;

                // Update UI
                $('.exam-item').removeClass('active').css('border-left-color', '#dee2e6');
                $('.exam-item[data-exam-id="' + examID + '"]').addClass('active').css('border-left-color', '#940000');

                // Load results for selected examination
                loadClassResults(examID);
            }

            // Initialize exam search
            function initializeExamSearch() {
                $('#examSearchInput').off('keyup').on('keyup', function () {
                    var searchTerm = $(this).val().toLowerCase();
                    var filtered = allExaminations.filter(function (exam) {
                        return exam.exam_name.toLowerCase().includes(searchTerm) ||
                            exam.year.toString().includes(searchTerm) ||
                            exam.status.toLowerCase().includes(searchTerm) ||
                            (exam.exam_type && exam.exam_type.toLowerCase().includes(searchTerm));
                    });
                    displayExaminations(filtered);
                });
            }

            // Load Class Results
            function loadClassResults(examID) {
                if (!subclassID) return;

                $('#resultsContent').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

                var url = examID ? '/get_subclass_results/' + subclassID + '/' + examID : '/get_subclass_results/' + subclassID;

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.results) {
                            var schoolType = response.school_type || 'Secondary';
                            var baseUrl = '{{ asset("") }}';

                            var html = '';
                            if (response.active_enrollment_count != null) {
                                html += '<div class="mb-2 small text-muted"><i class="bi bi-info-circle"></i> Ranking uses <strong>Active enrollments</strong> only (' + response.active_enrollment_count + '). Non-Active rows are greyed.</div>';
                            }
                            html += '<div class="table-responsive">';
                            html += '<table class="table table-hover table-striped table-bordered">';
                            html += '<thead class="bg-primary-custom text-white">';
                            html += '<tr>';
                            html += '<th>#</th>';
                            html += '<th>Photo</th>';
                            html += '<th>Admission No.</th>';
                            html += '<th>Student Name</th>';
                            html += '<th>Enrollment</th>';
                            html += '<th>Total Marks</th>';
                            html += '<th>Average</th>';
                            html += '<th>' + (schoolType === 'Primary' ? 'Division' : 'Grade') + '</th>';
                            html += '<th>Position</th>';
                            html += '<th>Actions</th>';
                            html += '</tr>';
                            html += '</thead>';
                            html += '<tbody>';

                            response.results.forEach(function (result, index) {
                                var photoUrl = '';
                                if (result.photo) {
                                    photoUrl = baseUrl + 'userImages/' + result.photo;
                                } else {
                                    photoUrl = result.gender === 'Female'
                                        ? baseUrl + 'images/female.png'
                                        : baseUrl + 'images/male.png';
                                }
                                var fallbackPhoto = result.gender === 'Female' ? baseUrl + 'images/female.png' : baseUrl + 'images/male.png';
                                var canEnter = result.can_enter_result !== false && (result.enrollment_status || 'Active') === 'Active';
                                var rowClass = canEnter ? '' : 'enrollment-inactive-row';
                                var enrBadge = canEnter
                                    ? '<span class="badge badge-success enrollment-status-badge">Active</span>'
                                    : '<span class="badge badge-secondary enrollment-status-badge">' + (result.enrollment_status || 'Inactive') + '</span>';

                                var gradeOrDivision = '';
                                var gradeClass = '';
                                var className = response.class_name ? response.class_name.toLowerCase() : '';
                                var isSecondaryWithDivision = schoolType === 'Secondary' && ['form_one', 'form_two', 'form_three', 'form_four', 'form_five', 'form_six'].includes(className);

                                if (schoolType === 'Primary' || isSecondaryWithDivision) {
                                    // Display division for Primary or Secondary O-Level/A-Level
                                    gradeOrDivision = result.total_division || (schoolType === 'Primary' ? 'Division Zero' : '0.0');

                                    // Handle division format (I.7, II.20, etc. or Division One, etc.)
                                    if (gradeOrDivision.startsWith('I.')) {
                                        gradeClass = 'bg-success text-white';
                                    } else if (gradeOrDivision.startsWith('II.')) {
                                        gradeClass = 'bg-info text-white';
                                    } else if (gradeOrDivision.startsWith('III.')) {
                                        gradeClass = 'bg-warning text-dark';
                                    } else if (gradeOrDivision.startsWith('IV.')) {
                                        gradeClass = 'bg-danger text-white';
                                    } else if (gradeOrDivision.startsWith('0.')) {
                                        gradeClass = 'bg-secondary text-white';
                                    } else if (gradeOrDivision === 'Division One') {
                                        gradeClass = 'bg-success text-white';
                                    } else if (gradeOrDivision === 'Division Two') {
                                        gradeClass = 'bg-info text-white';
                                    } else if (gradeOrDivision === 'Division Three') {
                                        gradeClass = 'bg-warning text-dark';
                                    } else if (gradeOrDivision === 'Division Four') {
                                        gradeClass = 'bg-danger text-white';
                                    } else {
                                        gradeClass = 'bg-secondary text-white';
                                    }
                                } else {
                                    // Display grade for other secondary schools
                                    gradeOrDivision = result.total_grade || 'Incomplete';
                                    if (gradeOrDivision === 'A') {
                                        gradeClass = 'bg-success text-white';
                                    } else if (gradeOrDivision === 'F' || gradeOrDivision === 'E' || gradeOrDivision === 'S/F') {
                                        gradeClass = 'bg-danger text-white';
                                    } else if (gradeOrDivision === 'Incomplete') {
                                        gradeClass = 'bg-warning text-dark';
                                    } else {
                                        gradeClass = 'bg-info text-white';
                                    }
                                }

                                html += '<tr class="' + rowClass + '">';
                                html += '<td>' + (index + 1) + '</td>';
                                html += '<td>';
                                html += '<img src="' + photoUrl + '" alt="Student Photo" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #940000; cursor: pointer;" onerror="this.src=\'' + fallbackPhoto + '\'">';
                                html += '</td>';
                                html += '<td><strong>' + (result.admission_number || 'N/A') + '</strong></td>';
                                html += '<td>' + (result.first_name || '') + ' ' + (result.middle_name || '') + ' ' + (result.last_name || '') + '</td>';
                                html += '<td>' + enrBadge + '</td>';
                                html += '<td><strong>' + (result.total_marks || 0) + '</strong></td>';
                                html += '<td><strong>' + (result.average_marks ? result.average_marks.toFixed(2) : '0.00') + '</strong></td>';
                                html += '<td><span class="badge ' + gradeClass + '" style="font-size: 0.9rem; padding: 0.4rem 0.6rem;">' + gradeOrDivision + '</span></td>';
                                var classPosText = '-';
                                if (canEnter && result.class_position) {
                                    classPosText = result.class_position;
                                    if (result.total_class_students) {
                                        classPosText = result.class_position + ' out of ' + result.total_class_students;
                                    }
                                }
                                html += '<td><strong class="text-info">' + classPosText + '</strong></td>';
                                html += '<td>';
                                html += '<button class="btn btn-sm btn-info view-more-results-btn" data-student-id="' + result.studentID + '" data-exam-id="' + (examID || '') + '" title="View More Results">';
                                html += '<i class="bi bi-eye"></i> View More';
                                html += '</button>';
                                html += '</td>';
                                html += '</tr>';
                            });

                            html += '</tbody>';
                            html += '</table>';
                            html += '</div>';

                            $('#resultsContent').html(html);
                        } else {
                            $('#resultsContent').html('<div class="alert alert-info">No results found for this class.</div>');
                        }
                    },
                    error: function (xhr) {
                        var errorMsg = 'Error loading results.';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMsg = xhr.responseJSON.error;
                        } else if (xhr.status === 404) {
                            errorMsg = 'Results not found for this class.';
                        } else if (xhr.status === 403) {
                            errorMsg = 'Unauthorized access.';
                        }
                        var alertClass = (xhr.status === 422) ? 'alert-warning' : 'alert-danger';
                        $('#resultsContent').html('<div class="alert ' + alertClass + '">' + errorMsg + '</div>');
                        console.error('Error loading results:', xhr);
                    }
                });
            }

            // View More Results
            $(document).on('click', '.view-more-results-btn', function () {
                var studentID = $(this).data('student-id');
                var examID = $(this).data('exam-id') || '';

                $('#viewMoreResultsModal').modal('show');
                $('#moreResultsModalBody').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

                var url = examID ? '/get_student_detailed_results/' + studentID + '/' + examID : '/get_student_detailed_results/' + studentID;

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            var schoolType = response.school_type || 'Secondary';
                            var student = response.student;

                            // Store student data and exam results for PDF generation
                            currentStudentData = student;
                            currentExamResults = response.results || [];

                            var baseUrl = '{{ asset("") }}';

                            var photoUrl = '';
                            if (student.photo) {
                                photoUrl = baseUrl + 'userImages/' + student.photo;
                            } else {
                                photoUrl = student.gender === 'Female'
                                    ? baseUrl + 'images/female.png'
                                    : baseUrl + 'images/male.png';
                            }
                            var fallbackPhoto = student.gender === 'Female' ? baseUrl + 'images/female.png' : baseUrl + 'images/male.png';

                            var html = '<div class="mb-4">';
                            html += '<div class="row mb-3">';
                            html += '<div class="col-md-2 text-center">';
                            html += '<img src="' + photoUrl + '" alt="Student Photo" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #940000;" onerror="this.src=\'' + fallbackPhoto + '\'">';
                            html += '</div>';
                            html += '<div class="col-md-10">';
                            html += '<h5 class="text-primary-custom">' + (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '') + '</h5>';
                            html += '<p class="mb-1"><strong>Admission No.:</strong> ' + (student.admission_number || 'N/A') + '</p>';
                            html += '<p class="mb-1"><strong>Class:</strong> ' + (student.subclass ? (student.subclass.subclass_name || 'N/A') : 'N/A') + '</p>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';

                            if (response.results && response.results.length > 0) {
                                response.results.forEach(function (examResult) {
                                    var gradeOrDivision = '';
                                    var gradeClass = '';
                                    var className = response.class_name ? response.class_name.toLowerCase() : '';
                                    var isSecondaryWithDivision = schoolType === 'Secondary' && ['form_one', 'form_two', 'form_three', 'form_four', 'form_five', 'form_six'].includes(className);

                                    if (schoolType === 'Primary' || isSecondaryWithDivision) {
                                        // Display division for Primary or Secondary O-Level/A-Level
                                        gradeOrDivision = examResult.total_division || (schoolType === 'Primary' ? 'Division Zero' : '0.0');

                                        // Handle division format (I.7, II.20, etc. or Division One, etc.)
                                        if (gradeOrDivision.startsWith('I.')) {
                                            gradeClass = 'bg-success text-white';
                                        } else if (gradeOrDivision.startsWith('II.')) {
                                            gradeClass = 'bg-info text-white';
                                        } else if (gradeOrDivision.startsWith('III.')) {
                                            gradeClass = 'bg-warning text-dark';
                                        } else if (gradeOrDivision.startsWith('IV.')) {
                                            gradeClass = 'bg-danger text-white';
                                        } else if (gradeOrDivision.startsWith('0.')) {
                                            gradeClass = 'bg-secondary text-white';
                                        } else if (gradeOrDivision === 'Division One') {
                                            gradeClass = 'bg-success text-white';
                                        } else if (gradeOrDivision === 'Division Two') {
                                            gradeClass = 'bg-info text-white';
                                        } else if (gradeOrDivision === 'Division Three') {
                                            gradeClass = 'bg-warning text-dark';
                                        } else if (gradeOrDivision === 'Division Four') {
                                            gradeClass = 'bg-danger text-white';
                                        } else {
                                            gradeClass = 'bg-secondary text-white';
                                        }
                                    } else {
                                        // Display grade for other secondary schools
                                        gradeOrDivision = examResult.total_grade || 'Incomplete';
                                        if (gradeOrDivision === 'A') {
                                            gradeClass = 'bg-success text-white';
                                        } else if (gradeOrDivision === 'F' || gradeOrDivision === 'E' || gradeOrDivision === 'S/F') {
                                            gradeClass = 'bg-danger text-white';
                                        } else if (gradeOrDivision === 'Incomplete') {
                                            gradeClass = 'bg-warning text-dark';
                                        } else {
                                            gradeClass = 'bg-info text-white';
                                        }
                                    }

                                    html += '<div class="card mb-4">';
                                    html += '<div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">';
                                    html += '<h6 class="mb-0">' + examResult.exam_name + ' (' + examResult.year + ')</h6>';
                                    html += '<button class="btn btn-sm btn-light download-pdf-btn" data-student-id="' + studentID + '" data-exam-id="' + examResult.examID + '" title="Download PDF">';
                                    html += '<i class="bi bi-file-pdf"></i> Download PDF';
                                    html += '</button>';
                                    html += '</div>';
                                    html += '<div class="card-body">';
                                    html += '<div class="row mb-3">';
                                    html += '<div class="col-md-3"><strong>Total Marks:</strong> ' + examResult.total_marks + '</div>';
                                    html += '<div class="col-md-3"><strong>Average:</strong> ' + examResult.average_marks.toFixed(2) + '</div>';
                                    html += '<div class="col-md-3"><strong>Subjects:</strong> ' + examResult.subject_count + '</div>';
                                    // Removed subclass position - using class position only
                                    html += '</div>';
                                    html += '<div class="row mb-3">';
                                    var classPosText = (examResult.class_position || 'N/A');
                                    if (examResult.total_class_students && examResult.class_position) {
                                        classPosText = examResult.class_position + ' out of ' + examResult.total_class_students;
                                    }
                                    html += '<div class="col-md-3"><strong>Position:</strong> <span class="text-info">' + classPosText + '</span></div>';
                                    // Check if secondary school to display Division instead of Grade
                                    var displayLabel = 'Grade';
                                    if (schoolType === 'Primary') {
                                        displayLabel = 'Division';
                                    } else if (isSecondaryWithDivision) {
                                        displayLabel = 'Division';
                                    }
                                    html += '<div class="col-md-3"><strong>Total ' + displayLabel + ':</strong> ';
                                    html += '<span class="badge ' + gradeClass + '">' + gradeOrDivision + '</span></div>';
                                    html += '</div>';

                                    html += '<div class="table-responsive">';
                                    html += '<table class="table table-hover table-striped">';
                                    html += '<thead class="bg-light">';
                                    html += '<tr>';
                                    html += '<th>#</th>';
                                    html += '<th>Subject</th>';
                                    html += '<th>Code</th>';
                                    html += '<th>Marks</th>';
                                    html += '<th>' + (schoolType === 'Primary' ? 'Division' : 'Grade') + '</th>';
                                    html += '<th>Remark</th>';
                                    html += '</tr>';
                                    html += '</thead>';
                                    html += '<tbody>';

                                    examResult.subjects.forEach(function (subject, idx) {
                                        var subGradeOrDivision = '';
                                        var subGradeClass = '';
                                        if (schoolType === 'Primary') {
                                            subGradeOrDivision = subject.division || 'Division Zero';
                                            if (subGradeOrDivision === 'Division One') {
                                                subGradeClass = 'bg-success text-white';
                                            } else if (subGradeOrDivision === 'Division Two') {
                                                subGradeClass = 'bg-info text-white';
                                            } else if (subGradeOrDivision === 'Division Three') {
                                                subGradeClass = 'bg-warning text-dark';
                                            } else if (subGradeOrDivision === 'Division Four') {
                                                subGradeClass = 'bg-danger text-white';
                                            } else {
                                                subGradeClass = 'bg-secondary text-white';
                                            }
                                        } else {
                                            subGradeOrDivision = subject.grade || 'Incomplete';
                                            if (subGradeOrDivision === 'A') {
                                                subGradeClass = 'bg-success text-white';
                                            } else if (subGradeOrDivision === 'F' || subGradeOrDivision === 'E') {
                                                subGradeClass = 'bg-danger text-white';
                                            } else if (subGradeOrDivision === 'Incomplete') {
                                                subGradeClass = 'bg-warning text-dark';
                                            } else {
                                                subGradeClass = 'bg-info text-white';
                                            }
                                        }

                                        html += '<tr>';
                                        html += '<td>' + (idx + 1) + '</td>';
                                        html += '<td>' + (subject.subject_name || 'N/A') + '</td>';
                                        html += '<td>' + (subject.subject_code || 'N/A') + '</td>';
                                        html += '<td><strong>' + (subject.marks !== null ? subject.marks : '-') + '</strong></td>';
                                        html += '<td><span class="badge ' + subGradeClass + '">' + subGradeOrDivision + '</span></td>';
                                        html += '<td>' + (subject.remark || '-') + '</td>';
                                        html += '</tr>';
                                    });

                                    html += '</tbody>';
                                    html += '</table>';
                                    html += '</div>';
                                    html += '</div>';
                                    html += '</div>';
                                });
                            } else {
                                html += '<div class="alert alert-info">No results found for this student.</div>';
                            }

                            $('#moreResultsModalBody').html(html);
                        } else {
                            $('#moreResultsModalBody').html('<div class="alert alert-info">No results found.</div>');
                        }
                    },
                    error: function (xhr) {
                        Swal.fire('Error', xhr.responseJSON?.error || 'Failed to load detailed results', 'error');
                        $('#viewMoreResultsModal').modal('hide');
                    }
                });
            });

            // Store student data and exam results globally for PDF generation
            var currentStudentData = null;
            var currentExamResults = null;

            // Download PDF using jsPDF (with images)
            $(document).on('click', '.download-pdf-btn', function () {
                var $button = $(this);
                var examID = $button.data('exam-id');
                var studentID = $button.data('student-id');

                // Check if jsPDF is available
                var jsPDFLib = window.jspdf || window.jsPDF;
                var JSPDF = null;

                if (jsPDFLib && jsPDFLib.jsPDF) {
                    JSPDF = jsPDFLib.jsPDF;
                } else if (typeof jsPDF !== 'undefined') {
                    JSPDF = jsPDF;
                } else if (typeof window.jsPDF !== 'undefined') {
                    JSPDF = window.jsPDF;
                }

                if (!JSPDF) {
                    Swal.fire('Error', 'PDF library not loaded. Please refresh the page.', 'error');
                    return;
                }

                // Show loading
                Swal.fire({
                    title: 'Generating PDF...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Get exam result data from stored data or fetch it
                var examResult = null;
                if (currentExamResults && examID) {
                    examResult = currentExamResults.find(function (r) {
                        return r.examID == examID;
                    });
                }

                // If not found, try to get from card
                if (!examResult) {
                    var $card = $button.closest('.card');
                    if ($card.length === 0) {
                        Swal.fire('Error', 'Could not find results card', 'error');
                        Swal.close();
                        return;
                    }

                    // Extract from card (fallback)
                    var $cardBody = $card.find('.card-body');
                    var $examHeader = $card.find('.card-header h6');
                    var examName = '';
                    var examYear = '';
                    if ($examHeader.length) {
                        var examText = $examHeader.text();
                        var match = examText.match(/(.+?)\s*\((\d+)\)/);
                        if (match) {
                            examName = match[1];
                            examYear = match[2];
                        }
                    }

                    examResult = {
                        examID: examID,
                        exam_name: examName,
                        year: examYear,
                        total_marks: 0,
                        average_marks: 0,
                        subject_count: 0,
                        total_division: 'N/A',
                        total_grade: 'N/A',
                        class_position: 'N/A',
                        total_class_students: 0,
                        subjects: []
                    };

                    // Extract summary
                    $cardBody.find('.row').each(function () {
                        var $row = $(this);
                        var text = $row.text();
                        if (text.includes('Total Marks:')) {
                            var match = text.match(/Total Marks:\s*(\d+\.?\d*)/);
                            if (match) examResult.total_marks = parseFloat(match[1]);
                        }
                        if (text.includes('Average:')) {
                            var match = text.match(/Average:\s*(\d+\.?\d*)/);
                            if (match) examResult.average_marks = parseFloat(match[1]);
                        }
                        if (text.includes('Subjects:')) {
                            var match = text.match(/Subjects:\s*(\d+)/);
                            if (match) examResult.subject_count = parseInt(match[1]);
                        }
                        if (text.includes('Position:')) {
                            var match = text.match(/Position:\s*(\d+|N\/A)(?:\s+out of\s+(\d+))?/);
                            if (match) {
                                examResult.class_position = match[1];
                                if (match[2]) examResult.total_class_students = parseInt(match[2]);
                            }
                        }
                    });

                    // Get grade/division
                    var $gradeBadge = $cardBody.find('.badge');
                    if ($gradeBadge.length) {
                        examResult.total_division = $gradeBadge.text().trim();
                        examResult.total_grade = examResult.total_division;
                    }

                    // Get subjects from table
                    $cardBody.find('table tbody tr').each(function () {
                        var $row = $(this);
                        var cols = $row.find('td');
                        if (cols.length >= 5) {
                            examResult.subjects.push({
                                number: $(cols[0]).text().trim(),
                                subject_name: $(cols[1]).text().trim(),
                                subject_code: $(cols[2]).text().trim(),
                                marks: $(cols[3]).text().trim(),
                                grade: $(cols[4]).find('.badge').text().trim() || $(cols[4]).text().trim(),
                                remark: $(cols[5]).text().trim()
                            });
                        }
                    });
                }

                // Get student info
                var studentName = 'Student';
                var admissionNumber = 'N/A';
                var studentClass = 'N/A';
                var studentPhoto = null;

                if (currentStudentData) {
                    studentName = (currentStudentData.first_name || '') + ' ' + (currentStudentData.middle_name || '') + ' ' + (currentStudentData.last_name || '');
                    admissionNumber = currentStudentData.admission_number || 'N/A';
                    if (currentStudentData.subclass) {
                        studentClass = currentStudentData.subclass.subclass_name || 'N/A';
                    }
                    studentPhoto = currentStudentData.photo ? '{{ asset("userImages/") }}/' + currentStudentData.photo : null;
                }

                // Get school info
                var schoolName = '{{ $school_details->school_name ?? "School" }}';
                var schoolLogo = '{{ $school_details->school_logo ?? "" }}';
                var logoUrl = schoolLogo ? '{{ asset("logos") }}/' + schoolLogo : null;
                var schoolType = '{{ $school_details->school_type ?? "Secondary" }}';

                try {
                    var doc = new JSPDF('p', 'mm', 'a4');
                    var pageWidth = doc.internal.pageSize.getWidth();
                    var pageHeight = doc.internal.pageSize.getHeight();
                    var margin = 15;
                    var yPos = margin;
                    var lineHeight = 7;

                    // Load images (logo and student photo)
                    var logoPromise = Promise.resolve(null);
                    if (logoUrl) {
                        logoPromise = new Promise(function (resolve) {
                            var img = new Image();
                            img.crossOrigin = 'anonymous';
                            img.onload = function () {
                                resolve(img);
                            };
                            img.onerror = function () {
                                resolve(null);
                            };
                            img.src = logoUrl + (logoUrl.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
                        });
                    }

                    var photoPromise = Promise.resolve(null);
                    if (studentPhoto) {
                        photoPromise = new Promise(function (resolve) {
                            var img = new Image();
                            img.crossOrigin = 'anonymous';
                            img.onload = function () {
                                resolve(img);
                            };
                            img.onerror = function () {
                                resolve(null);
                            };
                            img.src = studentPhoto + (studentPhoto.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
                        });
                    }

                    Promise.all([logoPromise, photoPromise]).then(function (images) {
                        var logoImg = images[0];
                        var photoImg = images[1];

                        // Header with logo
                        var logoWidth = 0;
                        var logoHeight = 0;
                        var logoX = margin;
                        var logoY = margin;

                        if (logoImg) {
                            try {
                                logoWidth = 25;
                                logoHeight = (logoImg.height / logoImg.width) * logoWidth;
                                // Try different image formats
                                var imgFormat = 'PNG';
                                if (logoUrl && logoUrl.toLowerCase().endsWith('.jpg')) imgFormat = 'JPEG';
                                if (logoUrl && logoUrl.toLowerCase().endsWith('.jpeg')) imgFormat = 'JPEG';
                                doc.addImage(logoImg, imgFormat, logoX, logoY, logoWidth, logoHeight);
                            } catch (e) {
                                console.log('Could not add logo:', e);
                                logoImg = null;
                            }
                        }

                        // School name and title (centered, logo on left)
                        var titleX = pageWidth / 2;
                        var titleY = logoImg ? (margin + logoHeight / 2 - lineHeight * 1.5) : margin;
                        yPos = titleY;

                        doc.setFontSize(14);
                        doc.setFont('helvetica', 'bold');
                        doc.setTextColor(148, 0, 0); // #940000
                        doc.text(String(schoolName).toUpperCase(), titleX, yPos, { align: 'center' });
                        yPos += lineHeight;

                        doc.setFontSize(12);
                        doc.text('STUDENT RESULTS', titleX, yPos, { align: 'center' });
                        yPos += lineHeight * 2;

                        // Adjust yPos if logo extends below title
                        if (logoImg && (logoY + logoHeight) > yPos) {
                            yPos = logoY + logoHeight + lineHeight;
                        }

                        // Student info table with borders and photo (rowspan effect)
                        var infoTableY = yPos;
                        var infoTableWidth = pageWidth - (margin * 2);
                        var cellHeight = 7;
                        var infoTableHeight = cellHeight * 4; // 4 rows
                        var leftColWidth = infoTableWidth * 0.6; // 60% for info
                        var rightColWidth = infoTableWidth * 0.4; // 40% for photo

                        // Draw table borders
                        doc.setDrawColor(0, 0, 0);
                        doc.setLineWidth(0.1);

                        // Outer border
                        doc.rect(margin, infoTableY, infoTableWidth, infoTableHeight);

                        // Vertical line separating info and photo
                        doc.line(margin + leftColWidth, infoTableY, margin + leftColWidth, infoTableY + infoTableHeight);

                        // Horizontal lines (4 rows)
                        for (var i = 1; i < 4; i++) {
                            // Only draw line on left side (info side)
                            doc.line(margin, infoTableY + (cellHeight * i), margin + leftColWidth, infoTableY + (cellHeight * i));
                        }

                        // Student photo (right side, spanning all 4 rows - rowspan effect)
                        var photoWidth = 0;
                        var photoHeight = 0;
                        var photoX = margin + leftColWidth + 2;
                        var photoY = infoTableY + 2;
                        var photoAreaHeight = infoTableHeight - 4;

                        if (photoImg) {
                            try {
                                photoWidth = rightColWidth - 4;
                                photoHeight = (photoImg.height / photoImg.width) * photoWidth;
                                // Fit photo in available space
                                if (photoHeight > photoAreaHeight) {
                                    photoHeight = photoAreaHeight;
                                    photoWidth = (photoImg.width / photoImg.height) * photoHeight;
                                }
                                // Center photo vertically
                                var photoYCentered = infoTableY + (infoTableHeight / 2) - (photoHeight / 2);
                                doc.addImage(photoImg, 'PNG', photoX, photoYCentered, photoWidth, photoHeight);
                            } catch (e) {
                                console.log('Could not add photo:', e);
                                photoImg = null;
                            }
                        }

                        // Student info table content (left side)
                        doc.setFontSize(9);
                        doc.setFont('helvetica', 'normal');
                        doc.setTextColor(0, 0, 0);

                        var infoTableData = [
                            ['Student Name:', studentName],
                            ['Admission Number:', admissionNumber],
                            ['Class:', studentClass],
                            ['Examination:', (examResult.exam_name || '') + ' (' + (examResult.year || '') + ')']
                        ];

                        var infoTableX = margin + 2;
                        var infoTableStartY = infoTableY + 5;

                        infoTableData.forEach(function (row, idx) {
                            doc.setFont('helvetica', 'bold');
                            var labelWidth = 35;
                            doc.text(String(row[0]), infoTableX, infoTableStartY);
                            doc.setFont('helvetica', 'normal');
                            var valueX = infoTableX + labelWidth;
                            var valueText = String(row[1]);
                            // Truncate if too long
                            var maxWidth = leftColWidth - labelWidth - 4;
                            if (valueText.length > 30) {
                                valueText = valueText.substring(0, 27) + '...';
                            }
                            doc.text(valueText, valueX, infoTableStartY);
                            infoTableStartY += cellHeight;
                        });

                        yPos = infoTableY + infoTableHeight + lineHeight;

                        // Summary/Grades table (before results table) with borders
                        var summaryTableY = yPos;
                        var summaryTableWidth = pageWidth - (margin * 2);
                        var summaryRowHeight = 6;
                        var summaryTableHeight = summaryRowHeight * 3; // 3 rows

                        // Draw summary table borders
                        doc.setDrawColor(0, 0, 0);
                        doc.setLineWidth(0.1);
                        doc.rect(margin, summaryTableY, summaryTableWidth, summaryTableHeight);

                        // Vertical lines (3 columns)
                        var summaryCol1 = margin + (summaryTableWidth / 3);
                        var summaryCol2 = margin + (summaryTableWidth / 3 * 2);
                        doc.line(summaryCol1, summaryTableY, summaryCol1, summaryTableY + summaryTableHeight);
                        doc.line(summaryCol2, summaryTableY, summaryCol2, summaryTableY + summaryTableHeight);

                        // Horizontal lines
                        for (var i = 1; i < 3; i++) {
                            doc.line(margin, summaryTableY + (summaryRowHeight * i), margin + summaryTableWidth, summaryTableY + (summaryRowHeight * i));
                        }

                        // Header row background
                        doc.setFillColor(148, 0, 0); // #940000
                        doc.rect(margin, summaryTableY, summaryTableWidth, summaryRowHeight, 'F');

                        // Summary table content
                        doc.setFontSize(9);
                        doc.setFont('helvetica', 'bold');
                        doc.setTextColor(255, 255, 255);
                        doc.text('SUMMARY', margin + summaryTableWidth / 2, summaryTableY + 4, { align: 'center' });

                        doc.setTextColor(0, 0, 0);
                        doc.setFont('helvetica', 'normal');
                        var summaryY = summaryTableY + summaryRowHeight + 4;

                        // Row 1
                        doc.setFont('helvetica', 'bold');
                        doc.text('Total Marks:', margin + 2, summaryY);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(examResult.total_marks || 0), summaryCol1 + 2, summaryY);

                        doc.setFont('helvetica', 'bold');
                        doc.text('Average:', summaryCol2 + 2, summaryY);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String((examResult.average_marks || 0).toFixed(2)), margin + summaryTableWidth - 2, summaryY, { align: 'right' });

                        summaryY += summaryRowHeight;

                        // Row 2
                        doc.setFont('helvetica', 'bold');
                        doc.text('Subjects:', margin + 2, summaryY);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(examResult.subject_count || 0), summaryCol1 + 2, summaryY);

                        doc.setFont('helvetica', 'bold');
                        var gradeLabel = 'Total ' + (schoolType === 'Primary' ? 'Division' : 'Grade') + ':';
                        doc.text(gradeLabel, summaryCol2 + 2, summaryY);
                        doc.setFont('helvetica', 'normal');
                        doc.text(String(examResult.total_division || examResult.total_grade || 'N/A'), margin + summaryTableWidth - 2, summaryY, { align: 'right' });

                        summaryY += summaryRowHeight;

                        // Row 3
                        doc.setFont('helvetica', 'bold');
                        doc.text('Position:', margin + 2, summaryY);
                        doc.setFont('helvetica', 'normal');
                        var positionText = String(examResult.class_position || 'N/A');
                        if (examResult.total_class_students) {
                            positionText = positionText + ' out of ' + examResult.total_class_students;
                        }
                        doc.text(positionText, summaryCol1 + 2, summaryY);

                        // Empty cell for alignment
                        doc.text('', summaryCol2 + 2, summaryY);

                        yPos = summaryTableY + summaryTableHeight + lineHeight;

                        // Results table with borders (same width as other tables)
                        var tableStartY = yPos;
                        var tableWidth = pageWidth - (margin * 2); // Same width as other tables
                        var colWidths = [8, 50, 20, 20, 25, 30];
                        var totalColWidth = colWidths.reduce(function (a, b) { return a + b; }, 0);
                        // Scale column widths to fit table width
                        var scaleFactor = tableWidth / totalColWidth;
                        colWidths = colWidths.map(function (w) { return w * scaleFactor; });
                        var headers = ['#', 'Subject', 'Code', 'Marks', schoolType === 'Primary' ? 'Division' : 'Grade', 'Remark'];
                        var tableX = margin;

                        // Calculate number of rows needed
                        var numRows = (examResult.subjects || []).length;
                        var rowHeight = 6;
                        var tableHeight = rowHeight * (numRows + 1); // +1 for header

                        // Draw table borders
                        doc.setDrawColor(0, 0, 0);
                        doc.setLineWidth(0.1);
                        doc.rect(tableX, tableStartY, tableWidth, tableHeight);

                        // Draw header background
                        doc.setFillColor(148, 0, 0); // #940000
                        doc.rect(tableX, tableStartY, tableWidth, rowHeight, 'F');

                        // Draw vertical lines
                        var xPos = tableX;
                        for (var i = 0; i < colWidths.length; i++) {
                            xPos += colWidths[i];
                            if (i < colWidths.length - 1) {
                                doc.line(xPos, tableStartY, xPos, tableStartY + tableHeight);
                            }
                        }

                        // Draw horizontal lines
                        for (var i = 1; i <= numRows; i++) {
                            doc.line(tableX, tableStartY + (rowHeight * i), tableX + tableWidth, tableStartY + (rowHeight * i));
                        }

                        // Header text
                        doc.setFontSize(9);
                        doc.setFont('helvetica', 'bold');
                        doc.setTextColor(255, 255, 255);
                        xPos = tableX + 2;
                        headers.forEach(function (header, i) {
                            doc.text(String(header), xPos, tableStartY + 4, { align: 'left' });
                            xPos += colWidths[i];
                        });
                        yPos = tableStartY + rowHeight;
                        doc.setTextColor(0, 0, 0);

                        // Table rows
                        doc.setFont('helvetica', 'normal');
                        doc.setFontSize(8);

                        (examResult.subjects || []).forEach(function (subject, index) {
                            // Check if we need a new page
                            if (yPos > pageHeight - 30) {
                                doc.addPage();
                                yPos = margin;
                            }

                            xPos = tableX + 2;
                            doc.text(String(subject.number || (index + 1)), xPos, yPos + 4);
                            xPos += colWidths[0];

                            var subjectName = String(subject.subject_name || subject.name || 'N/A');
                            if (subjectName.length > 20) subjectName = subjectName.substring(0, 17) + '...';
                            doc.text(subjectName, xPos, yPos + 4);
                            xPos += colWidths[1];

                            var subjectCode = String(subject.subject_code || subject.code || 'N/A');
                            if (subjectCode.length > 8) subjectCode = subjectCode.substring(0, 5) + '...';
                            doc.text(subjectCode, xPos, yPos + 4);
                            xPos += colWidths[2];

                            doc.text(String(subject.marks || '-'), xPos, yPos + 4);
                            xPos += colWidths[3];

                            var grade = String(subject.grade || subject.division || '-');
                            if (grade.length > 10) grade = grade.substring(0, 7) + '...';
                            doc.text(grade, xPos, yPos + 4);
                            xPos += colWidths[4];

                            var remark = String(subject.remark || '-');
                            if (remark.length > 15) remark = remark.substring(0, 12) + '...';
                            doc.text(remark, xPos, yPos + 4);

                            yPos += rowHeight;
                        });

                        // Footer
                        var totalPages = doc.internal.getNumberOfPages();
                        for (var i = 1; i <= totalPages; i++) {
                            doc.setPage(i);
                            doc.setFontSize(8);
                            doc.setFont('helvetica', 'italic');
                            doc.setTextColor(100, 100, 100);
                            doc.text('Generated on: ' + new Date().toLocaleDateString('en-GB') + ' ' + new Date().toLocaleTimeString('en-GB'), pageWidth / 2, pageHeight - 10, { align: 'center' });
                            doc.setFont('helvetica', 'bold');
                            doc.setTextColor(148, 0, 0); // #940000
                            doc.text('Powered by: EmCa Technologies LTD', pageWidth / 2, pageHeight - 5, { align: 'center' });
                        }

                        // Save PDF
                        var filename = 'student_results_' + admissionNumber.replace(/\s+/g, '_') + '_' + (examResult.exam_name || 'exam').replace(/\s+/g, '_') + '.pdf';
                        doc.save(filename);

                        Swal.close();
                    }).catch(function (error) {
                        console.error('PDF generation error:', error);
                        Swal.fire('Error', 'Failed to generate PDF: ' + error.message, 'error');
                    });
                } catch (error) {
                    console.error('PDF generation error:', error);
                    Swal.fire('Error', 'Failed to generate PDF: ' + error.message, 'error');
                }
            });

            // Generate PDF using jsPDF
            function generateParentsPDF(data) {
                // Check if jsPDF is available
                var jsPDFLib = window.jspdf || window.jsPDF;
                var JSPDF = null;

                if (jsPDFLib && jsPDFLib.jsPDF) {
                    JSPDF = jsPDFLib.jsPDF;
                } else if (typeof jsPDF !== 'undefined') {
                    JSPDF = jsPDF;
                } else if (typeof window.jsPDF !== 'undefined') {
                    JSPDF = window.jsPDF;
                }

                if (!JSPDF) {
                    Swal.fire('Error', 'PDF library not loaded. Please refresh the page.', 'error');
                    return;
                }

                try {
                    var doc = new JSPDF('p', 'mm', 'a4');
                    var pageWidth = doc.internal.pageSize.getWidth();
                    var pageHeight = doc.internal.pageSize.getHeight();
                    var margin = 15;
                    var yPos = margin;
                    var lineHeight = 7;

                    // Load school logo if available
                    var logoPromise = Promise.resolve(null);
                    if (data.school.school_logo) {
                        logoPromise = new Promise(function (resolve) {
                            var img = new Image();
                            img.crossOrigin = 'anonymous';
                            img.onload = function () {
                                resolve(img);
                            };
                            img.onerror = function () {
                                console.log('Logo load error, continuing without logo');
                                resolve(null);
                            };
                            // Add timestamp to avoid cache issues
                            img.src = data.school.school_logo + (data.school.school_logo.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
                        });
                    }

                    logoPromise.then(function (logoImg) {
                        // Header with logo on the left side
                        var logoWidth = 0;
                        var logoHeight = 0;
                        var logoX = margin;
                        var logoY = margin;

                        if (logoImg) {
                            try {
                                logoWidth = 25;
                                logoHeight = (logoImg.height / logoImg.width) * logoWidth;
                                // Position logo on the left side
                                doc.addImage(logoImg, 'PNG', logoX, logoY, logoWidth, logoHeight);
                            } catch (e) {
                                console.log('Could not add logo:', e);
                                logoImg = null;
                            }
                        }

                        // Title - centered, logo on left side
                        var titleX = pageWidth / 2;
                        var titleY = logoImg ? (margin + logoHeight / 2 - lineHeight * 2) : margin;
                        yPos = titleY;

                        doc.setFontSize(14);
                        doc.setFont('helvetica', 'bold');
                        doc.text('JAMUHURI YA MUUNGANO WA TANZANIA', titleX, yPos, { align: 'center' });
                        yPos += lineHeight;

                        doc.setFontSize(12);
                        doc.setFont('helvetica', 'normal');
                        doc.text('TAWALA ZA MIKOA NA SERIKALI ZA MITAA', titleX, yPos, { align: 'center' });
                        yPos += lineHeight;

                        doc.setFont('helvetica', 'bold');
                        doc.text('TAMISEMI ' + data.school.school_name.toUpperCase(), titleX, yPos, { align: 'center' });
                        yPos += lineHeight;

                        doc.text('WAZAZI WA DARASA ' + data.subclassName.toUpperCase(), titleX, yPos, { align: 'center' });
                        yPos += lineHeight * 2;

                        // Adjust yPos if logo extends below title
                        if (logoImg && (logoY + logoHeight) > yPos) {
                            yPos = logoY + logoHeight + lineHeight;
                        }

                        // Table headers
                        doc.setFontSize(10);
                        doc.setFont('helvetica', 'bold');
                        var tableStartY = yPos;
                        var colWidths = [10, 50, 30, 35, 30, 35];
                        var headers = ['#', 'Jina la Mzazi', 'Namba ya Simu', 'Barua Pepe', 'Kazi', 'Wanafunzi'];
                        var xPos = margin;

                        // Draw header background
                        doc.setFillColor(148, 0, 0); // #940000
                        doc.rect(margin, tableStartY - 5, pageWidth - (margin * 2), 8, 'F');

                        // Header text
                        doc.setTextColor(255, 255, 255);
                        for (var i = 0; i < headers.length; i++) {
                            doc.text(headers[i], xPos, tableStartY, { align: 'left' });
                            xPos += colWidths[i];
                        }
                        yPos = tableStartY + 8;
                        doc.setTextColor(0, 0, 0);

                        // Table rows
                        doc.setFont('helvetica', 'normal');
                        doc.setFontSize(9);

                        if (data.parents && data.parents.length > 0) {
                            data.parents.forEach(function (parent, index) {
                                // Check if we need a new page
                                if (yPos > pageHeight - 30) {
                                    doc.addPage();
                                    yPos = margin;
                                }

                                var fullName = parent.first_name + (parent.middle_name ? ' ' + parent.middle_name : '') + ' ' + parent.last_name;
                                var studentsList = '';
                                if (parent.students && parent.students.length > 0) {
                                    studentsList = parent.students.map(function (s) {
                                        return s.full_name + ' (' + s.admission_number + ')';
                                    }).join(', ');
                                } else {
                                    studentsList = 'N/A';
                                }

                                xPos = margin;
                                doc.text((index + 1).toString(), xPos, yPos);
                                xPos += colWidths[0];

                                doc.text(fullName.substring(0, 25), xPos, yPos);
                                xPos += colWidths[1];

                                doc.text(parent.phone || 'N/A', xPos, yPos);
                                xPos += colWidths[2];

                                doc.text((parent.email || 'N/A').substring(0, 20), xPos, yPos);
                                xPos += colWidths[3];

                                doc.text((parent.occupation || 'N/A').substring(0, 15), xPos, yPos);
                                xPos += colWidths[4];

                                // Students list - may need to wrap
                                var studentsLines = doc.splitTextToSize(studentsList, colWidths[5]);
                                doc.text(studentsLines[0], xPos, yPos);

                                yPos += Math.max(lineHeight, studentsLines.length * lineHeight);
                            });
                        } else {
                            doc.text('Hakuna wazazi walioorodheshwa', pageWidth / 2, yPos, { align: 'center' });
                        }

                        // Footer
                        var totalPages = doc.internal.getNumberOfPages();
                        for (var i = 1; i <= totalPages; i++) {
                            doc.setPage(i);
                            doc.setFontSize(8);
                            doc.setFont('helvetica', 'italic');
                            doc.setTextColor(100, 100, 100);
                            doc.text('Powered by: EmCa Technologies LTD', pageWidth / 2, pageHeight - 10, { align: 'center' });
                            doc.text('Generated on: ' + new Date().toLocaleDateString('en-GB') + ' ' + new Date().toLocaleTimeString('en-GB'), pageWidth / 2, pageHeight - 5, { align: 'center' });
                        }

                        // Save PDF
                        var filename = 'Wazazi_Darasa_' + data.subclassName.replace(/\s+/g, '_') + '_' + new Date().toISOString().split('T')[0] + '.pdf';
                        doc.save(filename);
                    });
                } catch (error) {
                    console.error('PDF generation error:', error);
                    Swal.fire('Error', 'Failed to generate PDF: ' + error.message, 'error');
                }
            }

            // ==================== ATTENDANCE MANAGEMENT ====================

            // Format date function (e.g., "11 November 2025")
            function formatDate(dateString) {
                if (!dateString) return 'N/A';

                try {
                    var date = new Date(dateString);
                    if (isNaN(date.getTime())) {
                        // If dateString is already formatted, try to parse it
                        var parts = dateString.split('-');
                        if (parts.length === 3) {
                            date = new Date(parts[0], parts[1] - 1, parts[2]);
                        } else {
                            return dateString; // Return as is if can't parse
                        }
                    }

                    var months = ['January', 'February', 'March', 'April', 'May', 'June',
                        'July', 'August', 'September', 'October', 'November', 'December'];

                    var day = date.getDate();
                    var month = months[date.getMonth()];
                    var year = date.getFullYear();

                    return day + ' ' + month + ' ' + year;
                } catch (e) {
                    return dateString; // Return original if error
                }
            }

            // System Attendance Button Click
            $('#systemAttendanceBtn').on('click', function () {
                if (isCoordinatorView && classID) {
                    window.location.href = '{{ route("manageAttendance") }}?classID=' + classID + '&coordinator=true';
                } else if (subclassID) {
                    $('#attendanceModal').modal('show');
                    loadStudentsForAttendance();
                } else {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }

                var today = new Date().toISOString().split('T')[0];
                $('#attendance_date').attr('max', today);
            });

            // Fingerprint Attendance, separate modal (Local Agent / API, same as admin)
            $('#fingerprintAttendanceBtn').on('click', function () {
                if (typeof window.openTeacherFingerprintAttendanceModal === 'function') {
                    window.openTeacherFingerprintAttendanceModal();
                } else {
                    $('#fingerprintAttendanceModal').modal('show');
                }
            });

            $('#sendAttendanceSmsBtn').on('click', function () {
                let smsSubclassID = null;
                if (typeof isCoordinatorView !== 'undefined' && isCoordinatorView) {
                    smsSubclassID = $('#attendanceSubclassSelect').val();
                    if (!smsSubclassID) {
                        Swal.fire('Chagua Darasa', 'Tafadhali chagua subclass kwenye Attendance kwanza.', 'info');
                        return;
                    }
                } else if (typeof subclassID !== 'undefined' && subclassID) {
                    smsSubclassID = subclassID;
                } else {
                    Swal.fire('Error', 'Class not found', 'error');
                    return;
                }
                const refDate = $('#attendance_date').val() || null;
                if (typeof openAttendanceSmsModal === 'function') {
                    openAttendanceSmsModal({ subclassID: smsSubclassID, referenceDate: refDate });
                }
            });

            $.get('{{ route("attendance_sms.schedule_info") }}', function (info) {
                if (info && info.success && info.auto_enabled) {
                    $('#sendAttendanceSmsBtn .d').text('Notify parents (auto + manual)');
                }
            });

            // Reload students when date changes
            $('#attendance_date').on('change', function () {
                var selectedDate = $(this).val();
                var today = new Date().toISOString().split('T')[0];
                if (selectedDate > today) {
                    $(this).val(today);
                    Swal.fire('Error', 'Future dates are not allowed for attendance', 'error');
                }
                if (typeof isCoordinatorView !== 'undefined' && isCoordinatorView) {
                    var subclassSelector = $('#attendanceSubclassSelect').val();
                    if (subclassSelector) {
                        loadStudentsForAttendance(subclassSelector);
                    }
                } else {
                    loadStudentsForAttendance();
                }
            });

            $('#attendance_enrollment_status').on('change', function () {
                if (typeof isCoordinatorView !== 'undefined' && isCoordinatorView) {
                    var subclassSelector = $('#attendanceSubclassSelect').val();
                    if (subclassSelector) {
                        loadStudentsForAttendance(subclassSelector);
                    }
                } else {
                    loadStudentsForAttendance();
                }
            });

            // Load Students for Attendance Collection
            // Load Subclasses for Attendance (Coordinator View)
            function loadSubclassesForAttendance() {
                if (!classID) {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }

                $.ajax({
                    url: '{{ url("get_class_subclasses") }}/' + classID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        var $subclassSelect = $('#attendanceSubclassSelect');
                        $subclassSelect.empty();
                        $subclassSelect.append('<option value="">Select Subclass</option>');

                        if (response.subclasses && response.subclasses.length > 0) {
                            $.each(response.subclasses, function (index, subclass) {
                                var displayName = subclass.subclass_name
                                    ? subclass.class_name + ' - ' + subclass.subclass_name
                                    : subclass.class_name;
                                $subclassSelect.append('<option value="' + subclass.subclassID + '">' + displayName + '</option>');
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error loading subclasses for attendance:', error);
                        Swal.fire('Error', 'Failed to load subclasses', 'error');
                    }
                });

                // When subclass is selected, load students
                $('#attendanceSubclassSelect').off('change').on('change', function () {
                    var selectedSubclassID = $(this).val();
                    if (selectedSubclassID) {
                        // Update global subclassID for consistency
                        if (isCoordinatorView) {
                            subclassID = selectedSubclassID;
                        }
                        loadStudentsForAttendance(selectedSubclassID);
                    } else {
                        $('#attendanceStudentsList').html('<tr><td colspan="6" class="text-center text-muted">Please select a subclass</td></tr>');
                        if (isCoordinatorView) {
                            subclassID = null;
                        }
                    }
                });
            }

            function loadStudentsForAttendance(subclassIDParam) {
                var targetSubclassID = subclassIDParam || subclassID;

                if (!targetSubclassID) {
                    $('#attendanceStudentsList').html('<tr><td colspan="6" class="text-center text-warning">Please select a class first</td></tr>');
                    return;
                }

                var attendanceDate = $('#attendance_date').val();
                var enrollmentStatus = $('#attendance_enrollment_status').val() || 'Active';

                $.ajax({
                    url: '{{ url("get_subclass_students") }}/' + targetSubclassID,
                    type: 'GET',
                    data: {
                        attendance_date: attendanceDate,
                        enrollment_status: enrollmentStatus,
                        coordinator: isCoordinatorView ? 'true' : 'false',
                        classID: typeof classID !== 'undefined' ? classID : null
                    },
                    dataType: 'json',
                    success: function (response) {
                        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#attendanceCollectionTable')) {
                            $('#attendanceCollectionTable').DataTable().destroy();
                        }
                        var tbody = $('#attendanceStudentsList');
                        tbody.empty();

                        if (response.success && response.students && response.students.length > 0) {
                            var baseUrl = '{{ asset("") }}';
                            var studentIndex = 0;

                            $.each(response.students, function (index, student) {
                                // Roster already filtered by enrollment status (header year)
                                // Skip only if student record is Transferred AND enrollment filter is Active
                                if (enrollmentStatus === 'Active' && student.status === 'Transferred' && !student.enrollment_status) return;

                                var photoUrl = '';
                                var firstLetter = (student.first_name || 'N').charAt(0).toUpperCase();
                                var placeholderColor = '#940000';

                                if (student.photo) {
                                    photoUrl = baseUrl + 'userImages/' + student.photo;
                                }

                                var photoHtml = '';
                                if (photoUrl) {
                                    photoHtml = '<div style="position: relative; display: inline-block;">' +
                                        '<img src="' + photoUrl + '" alt="Student Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #940000; cursor: pointer;" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                                        '<div class="rounded-circle d-none align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>' +
                                        '</div>';
                                } else {
                                    photoHtml = '<div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>';
                                }

                                var status = student.attendance_status || 'Present';
                                var remark = student.attendance_remark || '';
                                var studentName = (student.first_name || '') + ' ' + (student.middle_name || '') + ' ' + (student.last_name || '');
                                var admissionNo = (student.admission_number || 'N/A');
                                var enrBadge = student.enrollment_status
                                    ? '<span class="badge badge-secondary ml-1">' + student.enrollment_status + '</span>'
                                    : '';
                                var canMark = !student.enrollment_status || student.enrollment_status === 'Active';
                                var permissionLocked = !!student.permission_locked;
                                var permissionLabel = student.permission_label || (status === 'Sick' ? 'Sick' : 'Permission');
                                var statusDisabled = (!canMark || permissionLocked) ? ' disabled' : '';
                                var lockedClass = permissionLocked ? ' permission-locked' : '';
                                var nameStyle = permissionLocked ? ' style="text-decoration: line-through;"' : '';
                                var lockNote = permissionLocked
                                    ? '<small class="text-muted d-block">' + permissionLabel + '</small>'
                                    : (!canMark ? '<small class="text-muted">View only (past enrollment)</small>' : '');

                                var row = '<tr>' +
                                    '<td data-label="#" class="mobile-hide">' + (studentIndex + 1) + '</td>' +
                                    '<td class="student-info-col" data-label="Student">' +
                                    '<div class="d-flex align-items-center gap-2">' +
                                    photoHtml +
                                    '<div><strong' + nameStyle + '>' + studentName + '</strong> ' + enrBadge +
                                    (student.enrollmentID ? '<div class="small text-muted">Enr #' + student.enrollmentID + '</div>' : '') +
                                    '</div>' +
                                    '</div>' +
                                    '</td>' +
                                    '<td class="mobile-hide toggle-row-' + student.studentID + '" data-label="Adm No.">' + admissionNo + '</td>' +
                                    '<td class="action-col" data-label="Status">' +
                                    '<select class="form-control form-control-sm attendance-status w-100' + lockedClass + '" name="attendance[' + student.studentID + '][status]" data-student-id="' + student.studentID + '"' + statusDisabled + ' style="' + (permissionLocked ? 'pointer-events:none;' : '') + '">' +
                                    '<option value="Present"' + (status === 'Present' ? ' selected' : '') + '>Present</option>' +
                                    '<option value="Absent"' + (status === 'Absent' ? ' selected' : '') + '>Absent</option>' +
                                    '<option value="Sick"' + (status === 'Sick' ? ' selected' : '') + '>Sick</option>' +
                                    '<option value="Excused"' + (status === 'Excused' ? ' selected' : '') + '>Permission</option>' +
                                    '</select>' +
                                    lockNote +
                                    '</td>' +
                                    '<td class="mobile-hide toggle-row-' + student.studentID + '" data-label="Remark">' +
                                    '<input type="text" class="form-control form-control-sm w-100" name="attendance[' + student.studentID + '][remark]" placeholder="Optional remark" value="' + remark + '"' + (permissionLocked ? ' disabled' : '') + '>' +
                                    '<input type="hidden" name="attendance[' + student.studentID + '][studentID]" value="' + student.studentID + '">' +
                                    '</td>' +
                                    '<td class="desktop-hide mobile-action-bar">' +
                                    '<button class="btn btn-sm btn-outline-secondary w-100 mt-2 toggler-btn" type="button" data-target=".toggle-row-' + student.studentID + '"><i class="bi bi-chevron-down"></i> More Info</button>' +
                                    '</td>' +
                                    '</tr>';
                                tbody.append(row);
                                studentIndex++;
                            });

                            // Add JS event for the mobile toggle button
                            $('.toggler-btn').off('click').on('click', function () {
                                var target = $(this).data('target');
                                $(target).toggleClass('mobile-hide').toggleClass('mobile-show');
                                var icon = $(this).find('i');
                                if (icon.hasClass('bi-chevron-down')) {
                                    icon.removeClass('bi-chevron-down').addClass('bi-chevron-up');
                                } else {
                                    icon.removeClass('bi-chevron-up').addClass('bi-chevron-down');
                                }
                            });

                            if (studentIndex === 0) {
                                tbody.append('<tr><td colspan="6" class="text-center text-muted">No active students found</td></tr>');
                            } else {
                                if ($.fn.DataTable) {
                                    $('#attendanceCollectionTable').DataTable({
                                        "pageLength": 25,
                                        "order": [[1, "asc"]],
                                        "columnDefs": [
                                            { "orderable": false, "targets": [0, 5] },
                                            { "searchable": false, "targets": [0, 5] }
                                        ]
                                    });
                                }
                            }
                        } else {
                            tbody.append('<tr><td colspan="6" class="text-center text-muted">No active students found</td></tr>');
                        }
                    },
                    error: function (xhr) {
                        console.error('Error loading students for attendance:', xhr);
                        var errorMsg = 'Error loading students';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.status === 404) {
                            errorMsg = 'Class not found';
                        } else if (xhr.status === 500) {
                            errorMsg = 'Server error. Please try again.';
                        }
                        $('#attendanceStudentsList').html('<tr><td colspan="6" class="text-center text-danger">' + errorMsg + '</td></tr>');
                    }
                });
            }

            // Mark All Present
            $('#markAllPresent').on('click', function () {
                if (typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#attendanceCollectionTable')) {
                    var table = $('#attendanceCollectionTable').DataTable();
                    table.$('.attendance-status').not('.permission-locked').not(':disabled').val('Present');
                } else {
                    $('.attendance-status').not('.permission-locked').not(':disabled').val('Present');
                }
            });

            // Mark All Absent
            $('#markAllAbsent').on('click', function () {
                if (typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#attendanceCollectionTable')) {
                    var table = $('#attendanceCollectionTable').DataTable();
                    table.$('.attendance-status').not('.permission-locked').not(':disabled').val('Absent');
                } else {
                    $('.attendance-status').not('.permission-locked').not(':disabled').val('Absent');
                }
            });

            // Collect Attendance Form Submit
            $('#collectAttendanceForm').on('submit', function (e) {
                e.preventDefault();

                // For coordinator view, ensure subclass is selected
                if (isCoordinatorView && classID) {
                    var selectedSubclass = $('#attendanceSubclassSelect').val();
                    if (!selectedSubclass) {
                        Swal.fire('Error', 'Please select a subclass', 'error');
                        return;
                    }
                }

                // Build form data combining normal inputs and DataTable hidden rows to ensure full serialization
                var formData = $(this).serialize();
                if (typeof $.fn.DataTable !== 'undefined' && $.fn.DataTable.isDataTable('#attendanceCollectionTable')) {
                    var table = $('#attendanceCollectionTable').DataTable();
                    var data = table.$('input,select,textarea').serialize();
                    var nonTableInputs = $(this).find(':input').not('#attendanceCollectionTable :input').serialize();
                    formData = nonTableInputs + (nonTableInputs && data ? '&' : '') + data;
                }
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

                $.ajax({
                    url: '{{ route("save_attendance") }}',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.prop('disabled', false).html(originalText);
                        if (response.success) {
                            Swal.fire('Success', response.message || 'Attendance saved successfully', 'success')
                                .then(function () {
                                    // Switch to collected attendance tab
                                    $('#collected-attendance-tab').tab('show');
                                    loadCollectedAttendance();
                                });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to save attendance', 'error');
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalText);
                        var errorMsg = 'Network error occurred';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMsg, 'error');
                    }
                });
            });

            // Load Collected Attendance
            function loadCollectedAttendance(date, status) {
                if (!subclassID) return;

                var data = {
                    subclassID: subclassID
                };
                if (date) data.date = date;
                if (status) data.status = status;

                $.ajax({
                    url: '{{ route("get_attendance") }}',
                    type: 'GET',
                    data: data,
                    dataType: 'json',
                    success: function (response) {
                        var tbody = $('#collectedAttendanceList');
                        tbody.empty();

                        if (response.success && response.attendances && response.attendances.length > 0) {
                            var baseUrl = '{{ asset("") }}';

                            $.each(response.attendances, function (index, attendance) {
                                var photoUrl = '';
                                var firstLetter = (attendance.first_name || 'N').charAt(0).toUpperCase();
                                var placeholderColor = '#940000';

                                if (attendance.photo) {
                                    photoUrl = baseUrl + 'userImages/' + attendance.photo;
                                }

                                var photoHtml = '';
                                if (photoUrl) {
                                    photoHtml = '<div style="position: relative; display: inline-block;">' +
                                        '<img src="' + photoUrl + '" alt="Student Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #940000; cursor: pointer;" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                                        '<div class="rounded-circle d-none align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>' +
                                        '</div>';
                                } else {
                                    photoHtml = '<div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; background-color: ' + placeholderColor + '; font-size: 16px; font-weight: bold; border: 2px solid #940000;">' + firstLetter + '</div>';
                                }

                                var statusBadge = '';
                                if (attendance.status === 'Present') {
                                    statusBadge = '<span class="badge badge-success">Present</span>';
                                } else if (attendance.status === 'Absent') {
                                    statusBadge = '<span class="badge badge-danger">Absent</span>';
                                } else if (attendance.status === 'Late') {
                                    statusBadge = '<span class="badge badge-warning">Late</span>';
                                } else {
                                    statusBadge = '<span class="badge badge-info">Excused</span>';
                                }

                                // Format attendance date
                                var formattedDate = formatDate(attendance.attendance_date);

                                var row = '<tr>' +
                                    '<td>' + (index + 1) + '</td>' +
                                    '<td>' + photoHtml + '</td>' +
                                    '<td><strong>' + (attendance.admission_number || 'N/A') + '</strong></td>' +
                                    '<td>' + (attendance.first_name || '') + ' ' + (attendance.middle_name || '') + ' ' + (attendance.last_name || '') + '</td>' +
                                    '<td>' + formattedDate + '</td>' +
                                    '<td>' + statusBadge + '</td>' +
                                    '<td>' + (attendance.remark || '-') + '</td>' +
                                    '<td>' +
                                    '<button class="btn btn-sm btn-warning edit-attendance-btn" data-attendance-id="' + attendance.attendanceID + '" title="Edit"><i class="bi bi-pencil-square"></i></button>' +
                                    '</td>' +
                                    '</tr>';
                                tbody.append(row);
                            });
                        } else {
                            tbody.append('<tr><td colspan="8" class="text-center text-muted">No attendance records found</td></tr>');
                        }
                    },
                    error: function (xhr) {
                        $('#collectedAttendanceList').html('<tr><td colspan="8" class="text-center text-danger">Error loading attendance</td></tr>');
                    }
                });
            }

            // Search Attendance
            $('#searchAttendanceBtn').on('click', function () {
                var date = $('#searchAttendanceDate').val();
                var status = $('#searchAttendanceStatus').val();
                loadCollectedAttendance(date, status);
            });

            // Load collected attendance when tab is shown
            $('#collected-attendance-tab').on('shown.bs.tab', function () {
                loadCollectedAttendance();
            });

            // Edit Attendance
            $(document).on('click', '.edit-attendance-btn', function () {
                var attendanceID = $(this).data('attendance-id');
                $.ajax({
                    url: '{{ url("get_attendance") }}/' + attendanceID,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.attendance) {
                            var attendance = response.attendance;
                            $('#edit_attendanceID').val(attendance.attendanceID);
                            $('#edit_attendance_date').val(attendance.attendance_date);
                            $('#edit_attendance_status').val(attendance.status);
                            $('#edit_attendance_remark').val(attendance.remark || '');
                            $('#editAttendanceModal').modal('show');
                        }
                    }
                });
            });

            // Edit Attendance Form
            $('#editAttendanceForm').on('submit', function (e) {
                e.preventDefault();

                var formData = $(this).serialize();
                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: '{{ route("update_attendance") }}',
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.prop('disabled', false).html(originalText);
                        if (response.success) {
                            Swal.fire('Success', response.message || 'Attendance updated successfully', 'success')
                                .then(function () {
                                    $('#editAttendanceModal').modal('hide');
                                    loadCollectedAttendance();
                                });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to update attendance', 'error');
                        }
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalText);
                        var errorMsg = 'Network error occurred';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMsg, 'error');
                    }
                });
            });


            // Generate Attendance Overview
            $('#generateOverviewBtn').on('click', function () {
                var searchType = $('#overviewSearchType').val();
                var searchDate = $('#overviewSearchDate').val();

                if (!searchDate) {
                    Swal.fire('Error', 'Please select a date', 'error');
                    return;
                }

                if (!subclassID) {
                    Swal.fire('Error', 'Class ID not found', 'error');
                    return;
                }

                $('#attendanceOverviewContent').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

                $.ajax({
                    url: '{{ route("get_attendance_overview") }}',
                    type: 'GET',
                    data: {
                        subclassID: subclassID,
                        searchType: searchType,
                        searchDate: searchDate
                    },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            displayAttendanceOverview(response.data, searchType);
                            generateAttendanceCharts(response.data, searchType);
                        } else {
                            $('#attendanceOverviewContent').html('<div class="alert alert-danger">' + (response.message || 'Failed to generate overview') + '</div>');
                        }
                    },
                    error: function (xhr) {
                        $('#attendanceOverviewContent').html('<div class="alert alert-danger">Error loading attendance overview</div>');
                    }
                });
            });

            // Display Attendance Overview
            function displayAttendanceOverview(data, searchType) {
                var html = '<div class="row mb-3">';
                html += '<div class="col-md-3"><div class="card bg-success"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + (data.present || 0) + '</h4><p class="mb-0" style="color: #ffffff;">Present</p></div></div></div>';
                html += '<div class="col-md-3"><div class="card bg-danger"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + (data.absent || 0) + '</h4><p class="mb-0" style="color: #ffffff;">Absent</p></div></div></div>';
                html += '<div class="col-md-3"><div class="card bg-warning"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + (data.late || 0) + '</h4><p class="mb-0" style="color: #ffffff;">Late</p></div></div></div>';
                html += '<div class="col-md-3"><div class="card bg-info"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + (data.excused || 0) + '</h4><p class="mb-0" style="color: #ffffff;">Excused</p></div></div></div>';
                html += '</div>';

                html += '<div class="card mb-3">';
                html += '<div class="card-header bg-primary-custom text-white"><h6 class="mb-0">Summary</h6></div>';
                html += '<div class="card-body">';
                html += '<p><strong>Total Students:</strong> ' + (data.total_students || 0) + '</p>';
                html += '<p><strong>Total Present:</strong> ' + (data.present || 0) + '</p>';
                html += '<p><strong>Total Absent:</strong> ' + (data.absent || 0) + '</p>';
                html += '<p><strong>Attendance Rate:</strong> ' + (data.attendance_rate || 0) + '%</p>';
                html += '</div></div>';

                $('#attendanceOverviewContent').html(html);

                // Build attendance overview table under the charts (one row per period)
                displayAttendanceOverviewTable(data, searchType);
            }

            // Display Attendance Overview Table (below charts)
            function displayAttendanceOverviewTable(data, searchType) {
                var labels = data.chart_labels || [];
                var presentData = data.chart_present || [];
                var absentData = data.chart_absent || [];

                if (!labels || labels.length === 0) {
                    $('#attendanceOverviewTableContainer').html('');
                    return;
                }

                var html = '<div class="card">';
                html += '<div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">';
                html += '<h6 class="mb-0"><i class="bi bi-table"></i> Attendance Records</h6>';
                html += '</div>';
                html += '<div class="card-body">';
                html += '<div class="table-responsive">';
                html += '<table class="table table-striped table-hover mb-0">';
                html += '<thead class="bg-light">';
                html += '<tr>';
                html += '<th>#</th>';
                html += '<th>Date</th>';
                html += '<th>Present</th>';
                html += '<th>Absent</th>';
                html += '<th>Total</th>';
                html += '</tr>';
                html += '</thead>';
                html += '<tbody>';

                for (var i = 0; i < labels.length; i++) {
                    var dateLabel = labels[i];
                    var present = presentData[i] || 0;
                    var absent = absentData[i] || 0;
                    var total = present + absent;

                    html += '<tr>';
                    html += '<td>' + (i + 1) + '</td>';
                    html += '<td>' + dateLabel + '</td>';
                    html += '<td><span class="badge bg-success">' + present + '</span></td>';
                    html += '<td><span class="badge bg-danger">' + absent + '</span></td>';
                    html += '<td>' + total + '</td>';
                    html += '</tr>';
                }

                html += '</tbody>';
                html += '</table>';
                html += '</div>';
                html += '</div>';
                html += '</div>';

                $('#attendanceOverviewTableContainer').html(html);
            }

            // Generate Attendance Charts
            var attendanceChart = null;
            var statusChart = null;

            function generateAttendanceCharts(data, searchType) {
                // Destroy existing charts if they exist
                if (attendanceChart) {
                    attendanceChart.destroy();
                }
                if (statusChart) {
                    statusChart.destroy();
                }

                // Check if Chart.js is available
                if (typeof Chart === 'undefined') {
                    console.warn('Chart.js is not loaded. Please include Chart.js library.');
                    return;
                }

                var ctx1 = document.getElementById('attendanceChart');
                var ctx2 = document.getElementById('statusChart');

                if (!ctx1 || !ctx2) return;

                // Attendance Chart (Bar Chart)
                attendanceChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: data.chart_labels || [],
                        datasets: [{
                            label: 'Present',
                            data: data.chart_present || [],
                            backgroundColor: '#28a745'
                        }, {
                            label: 'Absent',
                            data: data.chart_absent || [],
                            backgroundColor: '#dc3545'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });

                // Status Distribution Chart (Pie Chart)
                statusChart = new Chart(ctx2, {
                    type: 'pie',
                    data: {
                        labels: ['Present', 'Absent', 'Late', 'Excused'],
                        datasets: [{
                            data: [
                                data.present || 0,
                                data.absent || 0,
                                data.late || 0,
                                data.excused || 0
                            ],
                            backgroundColor: [
                                '#28a745',
                                '#dc3545',
                                '#ffc107',
                                '#17a2b8'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }

            // Load Teacher Class Subjects
            function loadTeacherClassSubjects() {
                var url = '';
                var requestData = {};

                if (isCoordinatorView && classID) {
                    // Coordinator view - load subjects for all subclasses in main class
                    url = "{{ url('get_class_subjects_by_subclass') }}/0";
                    requestData = {
                        classID: classID,
                        coordinator: 'true'
                    };
                } else if (subclassID) {
                    // Class teacher view - load subjects for specific subclass
                    url = "{{ url('get_class_subjects_by_subclass') }}/" + subclassID;
                } else {
                    $('#teacherSubjectsContainer').html(
                        '<div class="alert alert-danger">Class ID not found.</div>'
                    );
                    return;
                }

                $('#teacherSubjectsContainer').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading subjects...</p>
                </div>
            `);

                $.ajax({
                    url: url,
                    type: "GET",
                    data: requestData,
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success && response.subjects) {
                            var html = '<div class="table-responsive">';
                            html += '<table class="table table-hover table-bordered" id="teacherSubjectsTable">';
                            html += '<thead class="bg-primary-custom text-white">';
                            html += '<tr>';
                            html += '<th>#</th>';
                            html += '<th>Subject Name</th>';
                            if (isCoordinatorView && classID) {
                                html += '<th>Subclass</th>';
                            }
                            html += '<th>Student Status</th>';
                            html += '<th>Election Stats</th>';
                            html += '<th>Actions</th>';
                            html += '</tr>';
                            html += '</thead>';
                            html += '<tbody>';

                            if (response.subjects.length > 0) {
                                response.subjects.forEach(function (subject, index) {
                                    html += '<tr>';
                                    html += '<td>' + (index + 1) + '</td>';
                                    html += '<td><strong>' + (subject.subject_name || 'N/A') + '</strong></td>';
                                    if (isCoordinatorView && classID) {
                                        html += '<td>' + (subject.subclass_display || 'N/A') + '</td>';
                                    }

                                    // Student Status Badge
                                    var studentStatusBadge = '';
                                    if (subject.student_status === 'Required') {
                                        studentStatusBadge = '<span class="badge bg-warning text-dark">Required</span>';
                                    } else if (subject.student_status === 'Optional') {
                                        studentStatusBadge = '<span class="badge bg-info text-white">Optional</span>';
                                    } else {
                                        studentStatusBadge = '<span class="badge bg-secondary">Not Set</span>';
                                    }
                                    html += '<td>' + studentStatusBadge + '</td>';

                                    // Election Stats
                                    var electionStats = '';
                                    if (subject.student_status === 'Optional') {
                                        var electedCount = subject.elected_count || 0;
                                        var nonElectedCount = subject.non_elected_count || 0;
                                        var totalStudents = subject.total_students || 0;
                                        electionStats = '<div class="small">';
                                        electionStats += '<span class="badge bg-success me-1">Elected: ' + electedCount + '</span>';
                                        electionStats += '<span class="badge bg-secondary">Not Elected: ' + nonElectedCount + '</span>';
                                        electionStats += '<div class="mt-1"><small class="text-muted">Total: ' + totalStudents + ' students</small></div>';
                                        electionStats += '</div>';
                                    } else {
                                        electionStats = '<span class="text-muted small">N/A</span>';
                                    }
                                    html += '<td>' + electionStats + '</td>';

                                    // Actions
                                    html += '<td>';
                                    html += '<div class="d-flex gap-1">';

                                    // Election button for optional subjects
                                    if (subject.student_status === 'Optional' && subject.class_subjectID) {
                                        var subjectSubclassID = isCoordinatorView && classID ? (subject.subclassID || '') : subclassID;
                                        html += '<button class="btn btn-sm btn-primary election-subject-btn" ';
                                        html += 'data-class-subject-id="' + subject.class_subjectID + '" ';
                                        html += 'data-subclass-id="' + subjectSubclassID + '" ';
                                        html += 'data-subject-name="' + (subject.subject_name || 'N/A') + '" ';
                                        html += 'title="Manage Subject Election">';
                                        html += '<i class="bi bi-person-check"></i> Election';
                                        html += '</button>';
                                    }

                                    html += '</div>';
                                    html += '</td>';
                                    html += '</tr>';
                                });
                            } else {
                                var colspan = isCoordinatorView && classID ? 6 : 5;
                                html += '<tr><td colspan="' + colspan + '" class="text-center">No subjects found for this class.</td></tr>';
                            }

                            html += '</tbody>';
                            html += '</table>';
                            html += '</div>';

                            $('#teacherSubjectsContainer').html(html);

                            // Initialize DataTable
                            if ($.fn.DataTable) {
                                $('#teacherSubjectsTable').DataTable({
                                    "pageLength": 25,
                                    "order": [[1, "asc"]],
                                    "language": {
                                        "search": "Search subjects:"
                                    }
                                });
                            }
                        } else {
                            $('#teacherSubjectsContainer').html(
                                '<div class="alert alert-info text-center">' +
                                '<i class="bi bi-info-circle"></i> No subjects found for this class.' +
                                '</div>'
                            );
                        }
                    },
                    error: function (xhr) {
                        console.error('Error loading subjects:', xhr);
                        $('#teacherSubjectsContainer').html(
                            '<div class="alert alert-danger">' +
                            '<i class="bi bi-exclamation-triangle"></i> Failed to load subjects. Please try again.' +
                            '</div>'
                        );
                    }
                });
            }

            // Handle Election Button Click (Teacher)
            $(document).on('click', '#teacherSubjectsContainer .election-subject-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var classSubjectID = $(this).data('class-subject-id');
                var subjectName = $(this).data('subject-name');
                var subclassID = $(this).data('subclass-id');

                console.log('Teacher Election clicked for classSubjectID:', classSubjectID, 'subjectName:', subjectName);

                // Set modal title
                $('#teacherElectionSubjectTitle').text(subjectName + ' Election');

                // Show loading
                $('#teacherElectionStudentsContainer').html(
                    '<div class="text-center py-4">' +
                    '<div class="spinner-border text-primary-custom" role="status">' +
                    '<span class="visually-hidden">Loading...</span>' +
                    '</div>' +
                    '<p class="mt-2">Loading students...</p>' +
                    '</div>'
                );

                // Store classSubjectID for save button
                $('#teacherSaveElectionBtn').data('class-subject-id', classSubjectID);
                $('#teacherSaveElectionBtn').data('subclass-id', subclassID);

                // Open modal
                $('#teacherSubjectElectionModal').modal('show');

                // Load students for election
                loadTeacherStudentsForElection(classSubjectID, subclassID);
            });

            // Function to load students for election (Teacher)
            function loadTeacherStudentsForElection(classSubjectID, subclassID) {
                $.ajax({
                    url: "{{ url('get_subclass_students') }}/" + subclassID,
                    type: "GET",
                    dataType: 'json',
                    success: function (response) {
                        console.log('Students data received:', response);

                        if (response.success && response.students && response.students.length > 0) {
                            // Fetch already elected students
                            $.ajax({
                                url: "{{ url('get_subject_electors') }}/" + classSubjectID,
                                type: "GET",
                                dataType: 'json',
                                success: function (electorsResponse) {
                                    console.log('Electors data received:', electorsResponse);

                                    var electedStudentIDs = [];
                                    if (electorsResponse.success && electorsResponse.electors) {
                                        electedStudentIDs = electorsResponse.electors.map(function (e) {
                                            return e.studentID;
                                        });
                                    }

                                    // Build table
                                    var html = '<div class="table-responsive">';
                                    html += '<table class="table table-hover table-bordered" id="teacherElectionStudentsTable">';
                                    html += '<thead class="bg-primary-custom text-white">';
                                    html += '<tr>';
                                    html += '<th style="width: 50px;">#</th>';
                                    html += '<th>Student Name</th>';
                                    html += '<th>Admission Number</th>';
                                    html += '<th style="width: 100px; text-align: center;">Election</th>';
                                    html += '</tr>';
                                    html += '</thead>';
                                    html += '<tbody>';

                                    response.students.forEach(function (student, index) {
                                        var sid = String(student.studentID);
                                        var isElected = electedStudentIDs.some(function (id) {
                                            return String(id) === sid;
                                        });
                                        html += '<tr data-student-id="' + sid + '">';
                                        html += '<td>' + (index + 1) + '</td>';
                                        html += '<td>' + student.first_name + ' ' + student.last_name + '</td>';
                                        html += '<td>' + (student.admission_number || 'N/A') + '</td>';
                                        html += '<td style="text-align: center;">';
                                        html += '<input type="checkbox" class="form-check-input election-checkbox" ';
                                        html += 'data-student-id="' + sid + '" ';
                                        html += 'value="' + sid + '"';
                                        if (isElected) {
                                            html += ' checked';
                                        }
                                        html += '>';
                                        html += '</td>';
                                        html += '</tr>';
                                    });

                                    html += '</tbody>';
                                    html += '</table>';
                                    html += '</div>';

                                    if ($.fn.DataTable && $.fn.DataTable.isDataTable('#teacherElectionStudentsTable')) {
                                        $('#teacherElectionStudentsTable').DataTable().destroy();
                                    }
                                    $('#teacherElectionStudentsContainer').html(html);

                                    // Initialize DataTable
                                    if ($.fn.DataTable) {
                                        $('#teacherElectionStudentsTable').DataTable({
                                            "pageLength": 25,
                                            "order": [[1, "asc"]],
                                            "deferRender": false,
                                            "language": {
                                                "search": "Search students:"
                                            }
                                        });
                                    }
                                },
                                error: function (xhr) {
                                    console.error('Error fetching electors:', xhr);
                                    var electedStudentIDs = [];

                                    var html = '<div class="table-responsive">';
                                    html += '<table class="table table-hover table-bordered" id="teacherElectionStudentsTable">';
                                    html += '<thead class="bg-primary-custom text-white">';
                                    html += '<tr>';
                                    html += '<th style="width: 50px;">#</th>';
                                    html += '<th>Student Name</th>';
                                    html += '<th>Admission Number</th>';
                                    html += '<th style="width: 100px; text-align: center;">Election</th>';
                                    html += '</tr>';
                                    html += '</thead>';
                                    html += '<tbody>';

                                    response.students.forEach(function (student, index) {
                                        html += '<tr data-student-id="' + student.studentID + '">';
                                        html += '<td>' + (index + 1) + '</td>';
                                        html += '<td>' + student.first_name + ' ' + student.last_name + '</td>';
                                        html += '<td>' + (student.admission_number || 'N/A') + '</td>';
                                        html += '<td style="text-align: center;">';
                                        html += '<input type="checkbox" class="form-check-input election-checkbox" ';
                                        html += 'data-student-id="' + student.studentID + '" ';
                                        html += 'value="' + student.studentID + '" ';
                                        html += '>';
                                        html += '</td>';
                                        html += '</tr>';
                                    });

                                    html += '</tbody>';
                                    html += '</table>';
                                    html += '</div>';

                                    $('#teacherElectionStudentsContainer').html(html);

                                    if ($.fn.DataTable) {
                                        $('#teacherElectionStudentsTable').DataTable({
                                            "pageLength": 25,
                                            "order": [[1, "asc"]],
                                            "language": {
                                                "search": "Search students:"
                                            }
                                        });
                                    }
                                }
                            });
                        } else {
                            $('#teacherElectionStudentsContainer').html(
                                '<div class="alert alert-info text-center">' +
                                '<i class="bi bi-info-circle"></i> No students found in this subclass.' +
                                '</div>'
                            );
                        }
                    },
                    error: function (xhr) {
                        console.error('Error fetching students:', xhr);
                        $('#teacherElectionStudentsContainer').html(
                            '<div class="alert alert-danger">' +
                            '<i class="bi bi-exclamation-triangle"></i> Failed to load students. Please try again.' +
                            '</div>'
                        );
                    }
                });
            }

            // Handle Save Election Button Click (Teacher)
            $(document).on('click', '#teacherSaveElectionBtn', function (e) {
                e.preventDefault();

                var classSubjectID = $(this).data('class-subject-id');
                var subclassID = $(this).data('subclass-id');

                if (!classSubjectID || !subclassID) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Missing required data. Please try again.',
                        confirmButtonColor: '#940000'
                    });
                    return false;
                }

                var selectedStudents = [];
                var seen = {};
                function pushStudentId(rawId) {
                    if (rawId === undefined || rawId === null || rawId === '') return;
                    var id = String(rawId);
                    if (seen[id]) return;
                    seen[id] = true;
                    selectedStudents.push(id);
                }
                if ($.fn.DataTable.isDataTable('#teacherElectionStudentsTable')) {
                    var table = $('#teacherElectionStudentsTable').DataTable();
                    table.rows({ page: 'all' }).every(function () {
                        var $row = $(this.node());
                        var $checkbox = $row.find('.election-checkbox');
                        if ($checkbox.length && $checkbox.is(':checked')) {
                            pushStudentId($checkbox.val() || $checkbox.data('student-id') || $row.data('student-id'));
                        }
                    });
                } else {
                    $('#teacherElectionStudentsContainer .election-checkbox:checked').each(function () {
                        pushStudentId($(this).val() || $(this).data('student-id'));
                    });
                }

                var $btn = $(this);
                var originalText = $btn.html();
                $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Saving...');

                $.ajax({
                    url: "{{ route('save_subject_election') }}",
                    type: "POST",
                    data: {
                        classSubjectID: classSubjectID,
                        subclassID: subclassID,
                        selectedStudents: selectedStudents,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $btn.prop('disabled', false).html(originalText);

                        if (response && response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.success,
                                confirmButtonColor: '#940000',
                                timer: 2000
                            }).then(function () {
                                $('#teacherSubjectElectionModal').modal('hide');
                                if ($('#subjectManagementModal').hasClass('show')) {
                                    loadTeacherClassSubjects();
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Unexpected response format.',
                                confirmButtonColor: '#940000'
                            });
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(originalText);

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                            let errorMsg = 'Validation errors:\n';
                            for (let field in errors) {
                                if (Array.isArray(errors[field])) {
                                    errorMsg += '- ' + errors[field][0] + '\n';
                                } else {
                                    errorMsg += '- ' + errors[field] + '\n';
                                }
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorMsg,
                                confirmButtonColor: '#940000'
                            });
                        } else {
                            let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                                ? xhr.responseJSON.error
                                : 'Something went wrong. Please try again.';
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMsg,
                                confirmButtonColor: '#940000'
                            });
                        }
                    }
                });
            });

            // Handle Deselect Student Button Click (Teacher)
            $(document).on('click', '#teacherSubjectElectionModal .deselect-student-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var $btn = $(this);
                var studentID = $btn.data('student-id');
                var classSubjectID = $btn.data('class-subject-id');
                var studentName = $btn.data('student-name');

                Swal.fire({
                    title: 'Deselect Student?',
                    html: 'Are you sure you want to deselect <strong>' + studentName + '</strong> from this subject election?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, deselect!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var originalText = $btn.html();
                        $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Removing...');

                        $.ajax({
                            url: "{{ route('deselect_student') }}",
                            type: "POST",
                            data: {
                                classSubjectID: classSubjectID,
                                studentID: studentID,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (response) {
                                if (response && response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success!',
                                        text: response.success,
                                        confirmButtonColor: '#940000',
                                        timer: 1500
                                    }).then(function () {
                                        var $row = $btn.closest('tr');
                                        var $td = $row.find('td:last');
                                        $td.html(
                                            '<input type="checkbox" class="form-check-input election-checkbox" ' +
                                            'data-student-id="' + studentID + '" ' +
                                            'value="' + studentID + '">'
                                        );

                                        if ($('#subjectManagementModal').hasClass('show')) {
                                            loadTeacherClassSubjects();
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Unexpected response format.',
                                        confirmButtonColor: '#940000'
                                    });
                                    $btn.prop('disabled', false).html(originalText);
                                }
                            },
                            error: function (xhr) {
                                $btn.prop('disabled', false).html(originalText);

                                let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                                    ? xhr.responseJSON.error
                                    : 'Something went wrong. Please try again.';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: errorMsg,
                                    confirmButtonColor: '#940000'
                                });
                            }
                        });
                    }
                });
            });

            // Select All Button for Election
            $(document).on('click', '#electionSelectAllBtn', function () {
                if ($.fn.DataTable.isDataTable('#teacherElectionStudentsTable')) {
                    var table = $('#teacherElectionStudentsTable').DataTable();
                    table.rows({ page: 'all' }).every(function () {
                        $(this.node()).find('.election-checkbox').prop('checked', true);
                    });
                } else {
                    $('#teacherElectionStudentsContainer .election-checkbox').prop('checked', true);
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Selected All',
                    text: 'All students have been selected. You can uncheck individuals if needed.',
                    timer: 1500,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true
                });
            });

            // Deselect All Button for Election
            $(document).on('click', '#electionDeselectAllBtn', function () {
                if ($.fn.DataTable.isDataTable('#teacherElectionStudentsTable')) {
                    var table = $('#teacherElectionStudentsTable').DataTable();
                    table.rows({ page: 'all' }).every(function () {
                        $(this.node()).find('.election-checkbox').prop('checked', false);
                    });
                } else {
                    $('#teacherElectionStudentsContainer .election-checkbox').prop('checked', false);
                }

                Swal.fire({
                    icon: 'info',
                    title: 'Deselected All',
                    text: 'All checkboxes have been cleared.',
                    timer: 1500,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true
                });
            });
        });

        // Export Student Details to PDF
        $(document).on('click', '.export-student-pdf-btn', function () {
            if (!window.currentStudentDetailsData) {
                Swal.fire('Error', 'Student data not available', 'error');
                return;
            }

            var studentData = window.currentStudentDetailsData;

            // Check if jsPDF is available
            var jsPDFLib = window.jspdf || window.jsPDF;
            var JSPDF = null;

            if (jsPDFLib && jsPDFLib.jsPDF) {
                JSPDF = jsPDFLib.jsPDF;
            } else if (typeof jsPDF !== 'undefined') {
                JSPDF = jsPDF;
            } else if (typeof window.jsPDF !== 'undefined') {
                JSPDF = window.jsPDF;
            }

            if (!JSPDF) {
                Swal.fire('Error', 'PDF library not loaded. Please refresh the page.', 'error');
                return;
            }

            try {
                var doc = new JSPDF('p', 'mm', 'a4');
                var pageWidth = doc.internal.pageSize.getWidth();
                var margin = 15;
                var yPos = margin;
                var lineHeight = 7;

                // Get school info
                var schoolName = '{{ isset($school_details) ? $school_details->school_name : "School" }}';
                var schoolLogo = '{{ isset($school_details) ? $school_details->school_logo : "" }}';
                var logoUrl = schoolLogo ? '{{ asset("logos") }}/' + schoolLogo : null;

                // Load logo if available
                var logoPromise = Promise.resolve(null);
                if (logoUrl) {
                    logoPromise = new Promise(function (resolve) {
                        var img = new Image();
                        img.crossOrigin = 'anonymous';
                        img.onload = function () { resolve(img); };
                        img.onerror = function () { resolve(null); };
                        img.src = logoUrl + (logoUrl.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
                    });
                }

                // Load student photo if available
                var photoPromise = Promise.resolve(null);
                if (studentData.photo) {
                    var photoUrl = '{{ asset("userImages/") }}/' + studentData.photo;
                    photoPromise = new Promise(function (resolve) {
                        var img = new Image();
                        img.crossOrigin = 'anonymous';
                        img.onload = function () { resolve(img); };
                        img.onerror = function () { resolve(null); };
                        img.src = photoUrl + (photoUrl.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
                    });
                }

                Promise.all([logoPromise, photoPromise]).then(function (images) {
                    var logo = images[0];
                    var photo = images[1];

                    // Header with logo
                    if (logo) {
                        doc.addImage(logo, 'PNG', margin, yPos, 20, 20);
                    }
                    doc.setFontSize(16);
                    doc.setFont('helvetica', 'bold');
                    doc.text(schoolName, logo ? margin + 25 : margin, yPos + 10);
                    doc.setFontSize(12);
                    doc.setFont('helvetica', 'normal');
                    doc.text('Student Details Report', logo ? margin + 25 : margin, yPos + 16);
                    yPos += 30;

                    // Student Photo
                    if (photo) {
                        var photoSize = 40;
                        doc.addImage(photo, 'PNG', pageWidth - margin - photoSize, margin, photoSize, photoSize);
                    }

                    // Student Information
                    doc.setFontSize(14);
                    doc.setFont('helvetica', 'bold');
                    doc.text('Student Information', margin, yPos);
                    yPos += lineHeight + 2;

                    doc.setFontSize(10);
                    doc.setFont('helvetica', 'normal');

                    var details = [
                        ['Admission Number:', studentData.admission_number],
                        ['Full Name:', studentData.full_name],
                        ['Gender:', studentData.gender],
                        ['Date of Birth:', studentData.date_of_birth],
                        ['Admission Date:', studentData.admission_date],
                        ['Parent/Guardian:', studentData.parent_name],
                        ['Address:', studentData.address],
                        ['Status:', studentData.status]
                    ];

                    details.forEach(function (detail) {
                        doc.setFont('helvetica', 'bold');
                        doc.text(detail[0], margin, yPos);
                        doc.setFont('helvetica', 'normal');
                        doc.text(detail[1] || 'N/A', margin + 50, yPos);
                        yPos += lineHeight;

                        if (yPos > 270) {
                            doc.addPage();
                            yPos = margin;
                        }
                    });

                    // Footer
                    var pageCount = doc.internal.getNumberOfPages();
                    for (var i = 1; i <= pageCount; i++) {
                        doc.setPage(i);
                        doc.setFontSize(8);
                        doc.text('Generated on: ' + new Date().toLocaleString(), margin, doc.internal.pageSize.getHeight() - 10);
                        doc.text('Page ' + i + ' of ' + pageCount, pageWidth - margin - 20, doc.internal.pageSize.getHeight() - 10);
                    }

                    // Save PDF
                    var fileName = 'Student_' + studentData.admission_number.replace(/\s+/g, '_') + '_' + new Date().toISOString().split('T')[0] + '.pdf';
                    doc.save(fileName);

                    Swal.fire('Success', 'PDF exported successfully', 'success');
                });
            } catch (error) {
                console.error('PDF Export Error:', error);
                Swal.fire('Error', 'Failed to export PDF: ' + error.message, 'error');
            }
        });

        // Export Student Details to Excel
        $(document).on('click', '.export-student-excel-btn', function () {
            if (!window.currentStudentDetailsData) {
                Swal.fire('Error', 'Student data not available', 'error');
                return;
            }

            // Check if XLSX is available
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel library not loaded. Please refresh the page.', 'error');
                return;
            }

            var studentData = window.currentStudentDetailsData;

            try {
                // Create workbook
                var wb = XLSX.utils.book_new();

                // Prepare data
                var data = [
                    ['Student Details Report'],
                    [''],
                    ['Admission Number', studentData.admission_number],
                    ['Full Name', studentData.full_name],
                    ['First Name', studentData.first_name],
                    ['Middle Name', studentData.middle_name || ''],
                    ['Last Name', studentData.last_name],
                    ['Gender', studentData.gender],
                    ['Date of Birth', studentData.date_of_birth],
                    ['Admission Date', studentData.admission_date],
                    ['Parent/Guardian', studentData.parent_name],
                    ['Address', studentData.address],
                    ['Status', studentData.status],
                    [''],
                    ['Generated on', new Date().toLocaleString()]
                ];

                // Create worksheet
                var ws = XLSX.utils.aoa_to_sheet(data);

                // Set column widths
                ws['!cols'] = [
                    { wch: 20 },
                    { wch: 30 }
                ];

                // Add worksheet to workbook
                XLSX.utils.book_append_sheet(wb, ws, 'Student Details');

                // Generate filename
                var fileName = 'Student_' + studentData.admission_number.replace(/\s+/g, '_') + '_' + new Date().toISOString().split('T')[0] + '.xlsx';

                // Save file
                XLSX.writeFile(wb, fileName);

                Swal.fire('Success', 'Excel file exported successfully', 'success');
            } catch (error) {
                console.error('Excel Export Error:', error);
                Swal.fire('Error', 'Failed to export Excel: ' + error.message, 'error');
            }
        });

        // Export Students List to PDF
        $(document).on('click', '#exportStudentsPdfBtn', function (e) {
            e.preventDefault();
            console.log('Export PDF clicked');
            console.log('window.allStudentsForExport:', window.allStudentsForExport);

            if (!window.allStudentsForExport || window.allStudentsForExport.length === 0) {
                console.error('No students data available');
                Swal.fire('Error', 'No students data available to export. Please load students first.', 'error');
                return;
            }

            var students = window.allStudentsForExport;
            var isCoordinatorView = {{ isset($isCoordinatorView) && $isCoordinatorView ? 'true' : 'false' }};
            var className = isCoordinatorView && classID ? '{{ isset($selectedClass) ? $selectedClass->class_name : "Class" }}' : '{{ isset($subclassDisplayName) ? $subclassDisplayName : "Class" }}';

            // Check if jsPDF is available
            var jsPDFLib = window.jspdf || window.jsPDF;
            var JSPDF = null;

            if (jsPDFLib && jsPDFLib.jsPDF) {
                JSPDF = jsPDFLib.jsPDF;
            } else if (typeof jsPDF !== 'undefined') {
                JSPDF = jsPDF;
            } else if (typeof window.jsPDF !== 'undefined') {
                JSPDF = window.jsPDF;
            }

            if (!JSPDF) {
                Swal.fire('Error', 'PDF library not loaded. Please refresh the page.', 'error');
                return;
            }

            try {
                var doc = new JSPDF('p', 'mm', 'a4');
                var pageWidth = doc.internal.pageSize.getWidth();
                var pageHeight = doc.internal.pageSize.getHeight();
                var margin = 15;
                var yPos = margin;

                // Calculate available width for tables (used for both stats and main table)
                var availableWidth = pageWidth - (margin * 2);

                // Get school info
                var schoolName = '{{ isset($school_details) ? $school_details->school_name : "School" }}';
                var schoolLogo = '{{ isset($school_details) && $school_details->school_logo ? asset($school_details->school_logo) : "" }}';
                var logoUrl = schoolLogo || null;

                // Load logo if available
                var logoPromise = Promise.resolve(null);
                if (logoUrl) {
                    logoPromise = new Promise(function (resolve) {
                        var img = new Image();
                        img.crossOrigin = 'anonymous';
                        img.onload = function () { resolve(img); };
                        img.onerror = function () { resolve(null); };
                        img.src = logoUrl + (logoUrl.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
                    });
                }

                Promise.all([logoPromise]).then(function (images) {
                    var logo = images[0];

                    // Header with logo
                    if (logo) {
                        try {
                            doc.addImage(logo, 'PNG', margin, yPos, 20, 20);
                        } catch (e) {
                            console.warn('Failed to add logo:', e);
                        }
                    }

                    // School name (centered, with color #940000)
                    doc.setFontSize(18);
                    doc.setTextColor(148, 0, 0); // #940000
                    doc.setFont('helvetica', 'bold');
                    var centerX = pageWidth / 2;
                    doc.text(schoolName.toUpperCase(), centerX, yPos + 12, { align: 'center' });

                    // Title - Use className variable (already defined above) in CAPS
                    var displayClassName = className && className !== 'Class' ? className.toUpperCase().trim() : '';

                    // Title with class name and "STUDENT INFORMATION" (all caps, no "CLASS" prefix)
                    doc.setFontSize(14);
                    doc.setTextColor(0, 0, 0);
                    doc.setFont('helvetica', 'bold');
                    var titleText = displayClassName ? (displayClassName + ' STUDENT INFORMATION') : 'STUDENT INFORMATION';
                    doc.text(titleText, centerX, yPos + 20, { align: 'center' });
                    yPos += 30;

                    // Filter only active students (for both statistics and table)
                    var activeStudents = students.filter(function (s) {
                        return s.status === 'Active' || s.status === 'active' || !s.status;
                    });

                    // Statistics in tabular form (only active students)
                    var totalStudents = activeStudents.length;
                    var maleCount = activeStudents.filter(function (s) { return s.gender === 'Male'; }).length;
                    var femaleCount = activeStudents.filter(function (s) { return s.gender === 'Female'; }).length;
                    var healthIssuesCount = activeStudents.filter(function (s) { return s.has_health_issues; }).length;

                    // Create statistics table using autoTable
                    if (typeof doc.autoTable !== 'undefined') {
                        doc.autoTable({
                            startY: yPos,
                            head: [['Total Students', 'Male', 'Female', 'Health Issues']],
                            body: [[totalStudents.toString(), maleCount.toString(), femaleCount.toString(), healthIssuesCount.toString()]],
                            theme: 'plain',
                            headStyles: {
                                fillColor: [148, 0, 0], // #940000
                                textColor: 255,
                                fontStyle: 'bold',
                                fontSize: 10
                            },
                            bodyStyles: {
                                fontSize: 10,
                                fontStyle: 'bold'
                            },
                            margin: { left: margin, right: margin },
                            tableWidth: availableWidth,
                            columnStyles: {
                                0: { cellWidth: availableWidth * 0.25, halign: 'center' },
                                1: { cellWidth: availableWidth * 0.25, halign: 'center' },
                                2: { cellWidth: availableWidth * 0.25, halign: 'center' },
                                3: { cellWidth: availableWidth * 0.25, halign: 'center' }
                            },
                            styles: { cellPadding: 5 }
                        });

                        yPos = doc.lastAutoTable.finalY + 10;
                    } else {
                        // Fallback if autoTable not available
                        doc.setFontSize(10);
                        doc.text('Total Students: ' + totalStudents + ' | Male: ' + maleCount + ' | Female: ' + femaleCount + ' | Health Issues: ' + healthIssuesCount, margin, yPos);
                        yPos += 10;
                    }

                    // Prepare table data (only active students)
                    var tableHeaders = ['#', 'Admission No.', 'Full Name', 'Gender', 'Admission Date', 'Parent/Guardian'];
                    if (isCoordinatorView) {
                        tableHeaders.splice(4, 0, 'Subclass');
                    }

                    var tableData = [];
                    activeStudents.forEach(function (student, index) {
                        var row = [
                            (index + 1).toString(),
                            student.admission_number || 'N/A',
                            student.full_name || 'N/A',
                            student.gender || 'N/A',
                            student.admission_date || 'N/A',
                            student.parent_name || 'Not Assigned'
                        ];

                        if (isCoordinatorView) {
                            row.splice(4, 0, student.subclass_display || 'N/A');
                        }

                        tableData.push(row);
                    });

                    // Table margin (availableWidth already defined above)
                    var tableMargin = { left: margin, right: margin, top: 5, bottom: 25 };

                    // Column styles based on coordinator view (Status column removed)
                    var columnStyles = {};
                    if (isCoordinatorView) {
                        columnStyles = {
                            0: { cellWidth: availableWidth * 0.05, halign: 'center' }, // #
                            1: { cellWidth: availableWidth * 0.12 }, // Admission No.
                            2: { cellWidth: availableWidth * 0.25, fontStyle: 'bold' }, // Full Name
                            3: { cellWidth: availableWidth * 0.08, halign: 'center' }, // Gender
                            4: { cellWidth: availableWidth * 0.15 }, // Subclass
                            5: { cellWidth: availableWidth * 0.12 }, // Admission Date
                            6: { cellWidth: availableWidth * 0.23 } // Parent/Guardian
                        };
                    } else {
                        columnStyles = {
                            0: { cellWidth: availableWidth * 0.05, halign: 'center' }, // #
                            1: { cellWidth: availableWidth * 0.12 }, // Admission No.
                            2: { cellWidth: availableWidth * 0.30, fontStyle: 'bold' }, // Full Name
                            3: { cellWidth: availableWidth * 0.08, halign: 'center' }, // Gender
                            4: { cellWidth: availableWidth * 0.15 }, // Admission Date
                            5: { cellWidth: availableWidth * 0.30 } // Parent/Guardian
                        };
                    }

                    // Check if jsPDF-autoTable plugin is available
                    if (typeof doc.autoTable !== 'undefined') {
                        // Use autoTable plugin for main students table
                        doc.autoTable({
                            startY: yPos,
                            head: [tableHeaders],
                            body: tableData,
                            theme: 'striped',
                            headStyles: {
                                fillColor: [148, 0, 0], // #940000
                                textColor: 255,
                                fontStyle: 'bold',
                                fontSize: 9
                            },
                            styles: {
                                fontSize: 8,
                                cellPadding: 3
                            },
                            margin: tableMargin,
                            tableWidth: availableWidth,
                            columnStyles: columnStyles,
                            overflow: 'linebreak',
                            showHead: 'everyPage',
                            didDrawPage: function (data) {
                                // Footer on each page
                                var pageNumber = data.pageNumber;
                                var totalPages = doc.internal.getNumberOfPages();
                                var footerY = pageHeight - 8;
                                var dateY = footerY - 5;

                                // Generated date
                                doc.setFontSize(8);
                                doc.setTextColor(100, 100, 100);
                                doc.text('Generated on: ' + new Date().toLocaleString(), centerX, dateY, { align: 'center' });

                                // Page number
                                doc.text('Page ' + pageNumber + ' of ' + totalPages, pageWidth - tableMargin.right - 5, pageHeight - 10, { align: 'right' });

                                // Powered by: EmCa Technologies LTD
                                doc.setFontSize(8);
                                doc.setTextColor(148, 0, 0); // #940000
                                doc.setFont('helvetica', 'bold');
                                doc.text('Powered by: EmCa Technologies LTD', centerX, footerY, { align: 'center' });
                            }
                        });
                    } else {
                        // Fallback: Show error if autoTable is not available
                        Swal.fire('Error', 'Table plugin not loaded. Please refresh the page.', 'error');
                        return;
                    }

                    // Save PDF
                    var fileName = 'Students_' + className.replace(/\s+/g, '_') + '_' + new Date().toISOString().split('T')[0] + '.pdf';
                    doc.save(fileName);

                    Swal.fire('Success', 'PDF exported successfully', 'success');
                });
            } catch (error) {
                console.error('PDF Export Error:', error);
                Swal.fire('Error', 'Failed to export PDF: ' + error.message, 'error');
            }
        });

        // Export Students List to Excel
        $(document).on('click', '#exportStudentsExcelBtn', function (e) {
            e.preventDefault();
            console.log('Export Excel clicked');
            console.log('window.allStudentsForExport:', window.allStudentsForExport);

            if (!window.allStudentsForExport || window.allStudentsForExport.length === 0) {
                console.error('No students data available');
                Swal.fire('Error', 'No students data available to export. Please load students first.', 'error');
                return;
            }

            // Check if XLSX is available
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel library not loaded. Please refresh the page.', 'error');
                return;
            }

            var students = window.allStudentsForExport;
            var isCoordinatorView = {{ isset($isCoordinatorView) && $isCoordinatorView ? 'true' : 'false' }};
            var className = isCoordinatorView && classID ? '{{ isset($selectedClass) ? $selectedClass->class_name : "Class" }}' : '{{ isset($subclassDisplayName) ? $subclassDisplayName : "Class" }}';

            try {
                // Create workbook
                var wb = XLSX.utils.book_new();

                // Prepare data
                var data = [
                    ['Students List - ' + className],
                    [''],
                    ['Total Students', students.length],
                    ['Male Students', students.filter(function (s) { return s.gender === 'Male'; }).length],
                    ['Female Students', students.filter(function (s) { return s.gender === 'Female'; }).length],
                    ['Health Issues', students.filter(function (s) { return s.has_health_issues; }).length],
                    [''],
                    ['#', 'Admission Number', 'First Name', 'Middle Name', 'Last Name', 'Gender', 'Date of Birth', 'Admission Date', 'Parent/Guardian', 'Address', 'Status']
                ];

                if (isCoordinatorView) {
                    data[7].splice(7, 0, 'Subclass');
                }

                // Add student rows
                students.forEach(function (student, index) {
                    var row = [
                        index + 1,
                        student.admission_number,
                        student.first_name,
                        student.middle_name || '',
                        student.last_name,
                        student.gender,
                        student.date_of_birth,
                        student.admission_date,
                        student.parent_name,
                        student.address,
                        student.status
                    ];

                    if (isCoordinatorView) {
                        row.splice(7, 0, student.subclass_display);
                    }

                    data.push(row);
                });

                data.push(['']);
                data.push(['Generated on', new Date().toLocaleString()]);

                // Create worksheet
                var ws = XLSX.utils.aoa_to_sheet(data);

                // Set column widths
                var colWidths = isCoordinatorView
                    ? [{ wch: 5 }, { wch: 15 }, { wch: 15 }, { wch: 15 }, { wch: 15 }, { wch: 10 }, { wch: 12 }, { wch: 12 }, { wch: 25 }, { wch: 30 }, { wch: 15 }, { wch: 10 }]
                    : [{ wch: 5 }, { wch: 15 }, { wch: 15 }, { wch: 15 }, { wch: 15 }, { wch: 10 }, { wch: 12 }, { wch: 12 }, { wch: 25 }, { wch: 30 }, { wch: 10 }];
                ws['!cols'] = colWidths;

                // Add worksheet to workbook
                XLSX.utils.book_append_sheet(wb, ws, 'Students');

                // Generate filename
                var fileName = 'Students_' + className.replace(/\s+/g, '_') + '_' + new Date().toISOString().split('T')[0] + '.xlsx';

                // Save file
                XLSX.writeFile(wb, fileName);

                Swal.fire('Success', 'Excel file exported successfully', 'success');
            } catch (error) {
                console.error('Excel Export Error:', error);
                Swal.fire('Error', 'Failed to export Excel: ' + error.message, 'error');
            }
        });

        @include('student_registration.view-student-academic-scripts')
    })(jQuery);
</script>

<!-- Chart.js Library for Attendance Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<!-- jsPDF Library for PDF generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- jsPDF AutoTable plugin for tables in PDF -->
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.5.31/dist/jspdf.plugin.autotable.min.js"></script>
<script>
    // Ensure jsPDF is available globally
    if (typeof window.jspdf !== 'undefined' && !window.jsPDF) {
        window.jsPDF = window.jspdf.jsPDF;
    }

    // SheetJS for Excel export (if not already loaded)
    if (typeof XLSX === 'undefined') {
        var sheetJsScript = document.createElement('script');
        sheetJsScript.src = 'https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js';
        document.head.appendChild(sheetJsScript);
    }
</script>
@endpush
