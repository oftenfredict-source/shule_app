@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : (Session::get('user_type') === 'Staff' ? 'layouts.admin_corp' : 'layouts.teacher_corp'))
@section('title', 'Fees Structure - ShuleXpert')
@section('page_title', 'Fees Structure')
@section('page_breadcrumb', 'Academic Management')
@section('content')

@php
    // Get school data for export
    use Illuminate\Support\Facades\Session;
    $schoolID = Session::get('schoolID');
    $school = \App\Models\School::where('schoolID', $schoolID)->first();
    $schoolName = $school ? $school->school_name : 'School Name';
    $schoolLogo = $school && $school->school_logo ? asset($school->school_logo) : '';
@endphp

<style>
    /* ===== Fees Structure - premium shell (Century Gothic, black text, #940000 accents) ===== */
    .sx-fees-page,
    .sx-fees-page .card,
    .sx-fees-page .btn,
    .sx-fees-page .form-control,
    .sx-fees-page .form-select,
    .sx-fees-page .table,
    .sx-fees-page .modal-content {
        font-family: "Century Gothic", CenturyGothic, AppleGothic, sans-serif !important;
    }
    .sx-fees-page,
    .sx-fees-page .section-title,
    .sx-fees-page .form-label,
    .sx-fees-page .card-body,
    .sx-fees-page .table,
    .sx-fees-page .table th,
    .sx-fees-page .table td,
    .sx-fees-page small,
    .sx-fees-page .text-muted,
    .sx-fees-page p,
    .sx-fees-page label,
    .sx-fees-page strong {
        color: #000 !important;
    }
    .sx-fees-page > .container-fluid > .row > .col-12 > .card,
    .sx-fees-panel {
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        border-radius: 0 !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        background: #fff;
        margin-bottom: 1.25rem;
    }
    .sx-fees-page .card { border-radius: 0 !important; }
    .sx-fees-page .table {
        margin-bottom: 0;
        color: #000 !important;
    }
    .sx-fees-page .table > :not(caption) > * > * {
        padding: 0.75rem 0.85rem;
        vertical-align: middle;
        border-color: #f0e4e4;
        color: #000 !important;
        background: transparent;
    }
    .sx-fees-page .table tbody tr:hover {
        background: #fffafaf0;
    }
    .sx-fees-page .table .bg-light {
        background: #fafafa !important;
    }
    .sx-fees-page .table tfoot td {
        background: #fff8f8 !important;
        border-top: 2px solid #f0dada !important;
    }
    .sx-fees-actions .btn {
        border-radius: 0 !important;
        border-color: #ddd;
        color: #000 !important;
        background: #fff;
        min-width: 32px;
    }
    .sx-fees-actions .btn:hover {
        border-color: #940000;
        color: #940000 !important;
        background: #fff5f5;
    }
    .sx-fees-actions .btn-outline-danger:hover {
        border-color: #dc3545;
        color: #dc3545 !important;
        background: #fff5f5;
    }
    .sx-fees-page .btn,
    .sx-fees-page .form-control,
    .sx-fees-page .form-select,
    .sx-fees-page .modal-content {
        border-radius: 0 !important;
    }
    .sx-fees-toolbar {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 1rem 1.15rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .sx-fees-toolbar-row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.85rem;
    }
    .sx-fees-toolbar .section-title {
        font-weight: 700;
        font-size: 1.05rem;
        margin: 0 0 0.2rem;
        color: #000 !important;
    }
    .sx-fees-toolbar .section-hint {
        font-size: 0.82rem;
        color: #000 !important;
        margin: 0;
    }
    .sx-fees-btns {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
    }
    .sx-fees-toolbar .btn {
        font-weight: 700;
        font-size: 0.84rem;
        min-height: 38px;
        border-radius: 0 !important;
    }
    .sx-fees-toolbar .btn-outline-dark {
        border-color: #ddd;
        color: #000 !important;
        background: #fff;
    }
    .sx-fees-toolbar .btn-outline-dark:hover {
        border-color: #940000;
        color: #940000 !important;
        background: #fff5f5;
    }
    .sx-fees-more { position: relative; }
    .sx-fees-more-toggle {
        width: 38px; height: 38px;
        border: 1px solid #ddd; background: #fff; color: #000;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; border-radius: 0; padding: 0;
    }
    .sx-fees-more-toggle:hover,
    .sx-fees-more.show .sx-fees-more-toggle {
        border-color: #940000; color: #940000; background: #fff5f5;
    }
    .sx-fees-more-menu {
        display: none; position: absolute; right: 0; top: calc(100% + 4px);
        min-width: 220px; background: #fff; border: 1px solid #dee2e6;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 1060; padding: 4px 0;
    }
    .sx-fees-more.show .sx-fees-more-menu { display: block; }
    .sx-fees-more-menu .dropdown-item {
        display: flex; align-items: center; gap: 10px; width: 100%;
        padding: 10px 14px; border: 0; background: transparent;
        color: #000 !important; text-align: left; font-weight: 600;
        font-size: 0.88rem; cursor: pointer; border-radius: 0;
        text-decoration: none;
    }
    .sx-fees-more-menu .dropdown-item:hover { background: #f5f5f5; color: #940000 !important; }
    .sx-fees-more-menu .dropdown-item i { color: #940000 !important; width: 16px; text-align: center; }
    .sx-fees-page .fee-account-tabs .nav-link {
        color: #000 !important;
        border-radius: 0 !important;
        border: 0 !important;
        font-weight: 700;
        padding: 0.85rem 1.1rem;
    }
    .sx-fees-page .fee-account-tabs .nav-link.active {
        color: #940000 !important;
        border-bottom: 3px solid #940000 !important;
        background: transparent !important;
    }
    .sx-fees-page #feesStructureTable thead th,
    .sx-fees-page #multiFeesStructureTable thead th {
        background: #fff5f5 !important;
        color: #000 !important;
        border-color: #f0dada !important;
        font-weight: 800;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Premium modals */
    .sx-fees-modal { z-index: 1080 !important; }
    /* SweetAlert (success/error/confirm) must always sit above the fee modals */
    .swal2-container,
    .swal2-container.sx-swal-on-top {
        z-index: 30000 !important;
    }
    .sx-fees-modal,
    .sx-fees-modal .btn,
    .sx-fees-modal .form-control,
    .sx-fees-modal .modal-content {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-fees-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem);
        margin: 0.75rem auto;
        display: flex;
        align-items: flex-start; /* keep footer on-screen (centered tall modals clip buttons) */
    }
    .sx-fees-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        color: #000 !important; max-height: calc(100vh - 1.5rem);
        width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important;
    }
    /* Form wrapping body+footer must flex so footer stays visible */
    .sx-fees-modal .modal-content > form {
        display: flex !important;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    .sx-fees-modal .modal-header {
        background: #fff !important; border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-fees-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-fees-modal .modal-title { color: #000 !important; font-weight: 700; font-size: 1.15rem; margin: 0; }
    .sx-fees-modal .modal-title i { color: #940000 !important; }
    .sx-fees-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        max-height: none !important; background: #fcfcfc !important;
        color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-fees-modal .modal-body,
    .sx-fees-modal .modal-body label,
    .sx-fees-modal .modal-body p,
    .sx-fees-modal .modal-body small,
    .sx-fees-modal .modal-body .text-muted,
    .sx-fees-modal .modal-body strong { color: #000 !important; }
    .sx-fees-modal .modal-body .text-danger { color: #dc3545 !important; }
    .sx-fees-modal .form-control,
    .sx-fees-modal .form-select {
        border-radius: 0 !important; border-color: #ddd; color: #000 !important; min-height: 40px;
    }
    .sx-fees-modal .btn { border-radius: 0 !important; font-weight: 700; }
    .sx-fees-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
    }
    .sx-fees-modal .modal-footer {
        flex: 0 0 auto !important;
        position: relative;
        z-index: 2;
        background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important;
        gap: 0.5rem;
        display: flex !important;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
    }
    .sx-fees-modal .modal-footer .btn {
        min-height: 40px;
        padding: 0.45rem 1rem;
    }

    /* Font Family Global */
    .sx-fees-page, .sx-fees-page div, .sx-fees-page h1, .sx-fees-page h2, .sx-fees-page h3, .sx-fees-page h4, .sx-fees-page h5, .sx-fees-page h6, .sx-fees-page p, .sx-fees-page span, .sx-fees-page table, .sx-fees-page button, .sx-fees-page input, .sx-fees-page select, .sx-fees-page textarea {
        font-family: 'Century Gothic', CenturyGothic, AppleGothic, sans-serif !important;
    }

    /* Corporate Color Scheme */
    :root {
        --primary-custom: #940000;
        --secondary-custom: #FFF5F5;
        --accent-soft: #FFF5F5;
        --header-gradient: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
    }

    .bg-primary-custom {
        background: #940000 !important;
    }
    .text-primary-custom {
        color: #940000 !important;
    }
    .btn-primary-custom {
        background-color: #940000;
        border-color: #940000;
        color: #ffffff;
        border-radius: 0;
    }
    .btn-primary-custom:hover {
        background-color: #7a0000;
        border-color: #7a0000;
        color: #ffffff;
    }

    /* Create Fee chooser, no overlap, brand hover */
    #feeTypeChooserModal .modal-dialog {
        z-index: 1060;
    }
    #feeTypeChooserModal .fee-type-chooser-options {
        display: block;
        width: 100%;
    }
    #feeTypeChooserModal .fee-type-choice-btn {
        display: block;
        width: 100%;
        margin: 0 0 12px 0;
        padding: 14px 16px;
        border: 2px solid #940000;
        border-radius: 0;
        background: #fff;
        color: #940000;
        text-align: left;
        white-space: normal;
        box-shadow: none;
        position: relative;
        z-index: 1;
    }
    #feeTypeChooserModal .fee-type-choice-btn:last-child {
        margin-bottom: 0;
    }
    #feeTypeChooserModal .fee-type-choice-title {
        font-weight: 700;
        color: #940000;
        margin-bottom: 4px;
    }
    #feeTypeChooserModal .fee-type-choice-desc {
        font-size: 0.85rem;
        color: #666;
        font-weight: 500;
    }
    #feeTypeChooserModal .fee-type-choice-btn:hover,
    #feeTypeChooserModal .fee-type-choice-btn:focus {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    #feeTypeChooserModal .fee-type-choice-btn:hover .fee-type-choice-title,
    #feeTypeChooserModal .fee-type-choice-btn:focus .fee-type-choice-title,
    #feeTypeChooserModal .fee-type-choice-btn:hover .fee-type-choice-desc,
    #feeTypeChooserModal .fee-type-choice-btn:focus .fee-type-choice-desc,
    #feeTypeChooserModal .fee-type-choice-btn:hover i,
    #feeTypeChooserModal .fee-type-choice-btn:focus i {
        color: #fff !important;
        font-weight: 700;
    }

    .header-gradient {
        background: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%) !important;
    }
    .accent-soft-red {
        background-color: #FFF5F5 !important;
    }

    .card {
        border-radius: 0 !important;
    }
    
    .setting-item {
        transition: all 0.3s ease;
        border: 1px solid transparent;
        border-radius: 0;
    }
    .setting-item:hover {
        background: #FFF5F5;
        transform: translateY(-3px);
    }

    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: whitesmoke;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cfcfcf;
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #940000;
    }

    .modal-content {
        border-radius: 0 !important;
        border: none !important;
    }
    
    .table-responsive {
        scrollbar-width: thin;
        scrollbar-color: #940000 #f1f1f1;
    }
    
    .agreement-students-list {
        max-height: 500px;
        overflow-y: auto;
        padding-right: 5px;
    }

    /* Slim non-blocking loader (top bar + bottom toast) */
    .loading-overlay {
        position: fixed;
        inset: auto 0 0 0;
        top: auto;
        height: 0;
        background: transparent;
        display: block;
        pointer-events: none;
        z-index: 20000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }
    .loading-overlay.show {
        opacity: 1;
        visibility: visible;
    }
    .loading-overlay .sx-fees-load-bar {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: #f0e4e4;
        overflow: hidden;
        z-index: 20001;
    }
    .loading-overlay .sx-fees-load-bar::after {
        content: "";
        position: absolute;
        top: 0; left: 0;
        height: 100%;
        width: 35%;
        background: #940000;
        animation: sxFeesLoadSlide 1s ease-in-out infinite;
    }
    @keyframes sxFeesLoadSlide {
        0% { left: -35%; width: 35%; }
        50% { left: 30%; width: 45%; }
        100% { left: 100%; width: 35%; }
    }
    .loading-overlay .loading-spinner {
        position: fixed;
        bottom: 1.25rem;
        left: 50%;
        transform: translateX(-50%) translateY(8px);
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.65rem 1rem;
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 3px solid #940000;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
        max-width: min(420px, calc(100vw - 2rem));
        font-family: "Century Gothic", CenturyGothic, AppleGothic, sans-serif;
        transition: transform 0.18s ease;
        text-align: left;
    }
    .loading-overlay.show .loading-spinner {
        transform: translateX(-50%) translateY(0);
    }
    .loading-overlay .sx-fees-load-dot {
        width: 10px; height: 10px; border-radius: 50%;
        background: #940000; flex-shrink: 0;
        animation: sxFeesLoadPulse 0.9s ease-in-out infinite;
    }
    @keyframes sxFeesLoadPulse {
        0%, 100% { opacity: 0.35; transform: scale(0.85); }
        50% { opacity: 1; transform: scale(1); }
    }
    .loading-overlay .loading-text {
        margin: 0 !important;
        font-weight: 700;
        font-size: 0.9rem;
        color: #000 !important;
    }
    .loading-overlay .spinner-border { display: none !important; }

    /* Modals: match Assign Condition look */
    .sx-fees-modal .modal-content[style*="border"] {
        border: 0 !important;
    }
    .sx-fees-modal .modal-title[style*="color"] {
        color: #000 !important;
    }
    .sx-fees-modal .list-group-item {
        border-radius: 0 !important;
        color: #000 !important;
        border-color: #f0e4e4;
    }
    .sx-fees-modal .list-group-item.active,
    .sx-fees-modal .list-group-item:active {
        background: #fff5f5 !important;
        border-color: #940000 !important;
        color: #000 !important;
    }
    .sx-fees-modal .table thead.bg-light th,
    .sx-fees-modal .table thead th {
        background: #fafafa !important;
        color: #000 !important;
        border-color: #f0e4e4 !important;
        font-weight: 700;
        font-size: 0.82rem;
    }
    .sx-fees-modal .border-end {
        border-color: #f0e4e4 !important;
    }
    .sx-fees-modal .badge.bg-primary-custom {
        background: #940000 !important;
        color: #fff !important;
        border-radius: 0 !important;
    }

    /* ── Theme overrides: remove Bootstrap blues, use whitesmoke/white/#940000 ── */
    .nav-pills .nav-link {
        color: #940000 !important;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0 !important;
        font-weight: 600;
        margin-right: 4px;
    }
    .nav-pills .nav-link.active {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .nav-pills .nav-link:hover:not(.active) {
        background: whitesmoke;
    }

    .fee-account-tabs .nav-link {
        color: #555 !important;
        font-weight: 700;
        border: 1px solid transparent;
        border-radius: 0 !important;
        background: transparent;
    }
    .fee-account-tabs .nav-link.active {
        color: #940000 !important;
        background: whitesmoke !important;
        border-color: #dee2e6 #dee2e6 #fff !important;
        border-bottom: 3px solid #940000 !important;
    }
    .fee-account-tabs .nav-link:hover:not(.active) {
        color: #940000 !important;
        background: whitesmoke;
    }

    .btn-outline-primary {
        color: #940000 !important;
        border-color: #940000 !important;
        background: #fff;
    }
    .btn-outline-primary:hover,
    .btn-outline-primary:focus,
    .btn-outline-primary:active {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        box-shadow: none !important;
    }
    .btn-outline-primary-custom {
        color: #940000;
        border: 1px solid #940000;
        background: #fff;
        border-radius: 0;
    }
    .btn-outline-primary-custom:hover {
        background: #940000;
        color: #fff;
    }

    .bg-info, .modal-header.bg-info {
        background-color: #940000 !important;
        color: #fff !important;
    }
    .badge.bg-info {
        background-color: whitesmoke !important;
        color: #940000 !important;
        border: 1px solid #940000;
    }
    .alert-info {
        background-color: whitesmoke !important;
        color: #333 !important;
        border: 1px solid #e0e0e0 !important;
        border-left: 4px solid #940000 !important;
    }

    .btn-success {
        background-color: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .btn-success:hover {
        background-color: #7a0000 !important;
        border-color: #7a0000 !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: #940000 !important;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.15) !important;
    }

    #registerAccountPane {
        position: relative;
        min-height: 320px;
    }
    .bank-account-ajax-loader {
        position: absolute;
        inset: 0;
        z-index: 20;
        display: none;
        align-items: flex-start;
        justify-content: center;
        padding-top: 2.5rem;
        background: rgba(255, 255, 255, 0.72);
        pointer-events: all;
    }
    .bank-account-ajax-loader.show {
        display: flex;
    }
    .bank-account-ajax-loader .sx-inline-load {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.55rem 0.9rem;
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 3px solid #940000;
        box-shadow: 0 6px 18px rgba(15,23,42,0.1);
        font-weight: 700;
        font-size: 0.88rem;
        color: #000;
    }
    .bank-account-ajax-loader .sx-inline-load-dot {
        width: 9px; height: 9px; border-radius: 50%;
        background: #940000;
        animation: sxFeesLoadPulse 0.9s ease-in-out infinite;
    }
    .bank-account-ajax-loader .spinner-border { display: none !important; }
    .otp-input-wrap {
        position: relative;
    }
    #regAccountOtp {
        height: 54px;
        color: #940000;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: .65rem;
        text-align: center;
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }
    #regAccountOtp.otp-complete {
        border-color: #940000 !important;
        box-shadow: 0 0 0 .2rem rgba(148, 0, 0, .15);
        animation: otpPulse .6s ease;
    }
    #regAccountOtp.otp-invalid {
        border-color: #dc3545 !important;
        animation: otpShake .35s ease;
    }
    .otp-auto-status {
        min-height: 22px;
        color: #666;
        font-size: .8rem;
    }
    .otp-auto-status.verifying {
        color: #940000;
        font-weight: 700;
    }
    @keyframes otpPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.015); }
    }
    @keyframes otpShake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-7px); }
        75% { transform: translateX(7px); }
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="sx-fees-page">
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="sx-fees-toolbar">
                <div class="sx-fees-toolbar-row">
                    <div>
                        <h2 class="section-title">Fees structure</h2>
                        <p class="section-hint">Ada kwa kila class · single &amp; multi account</p>
                    </div>
                    <div class="sx-fees-btns">
                        <button type="button" class="btn btn-primary-custom text-white" id="openAddFeeModalBtn_Exp">
                            <i class="bi bi-plus-lg"></i> Create fee
                        </button>
                        <a href="{{ route('view_payments') }}" class="btn btn-outline-dark">Payments</a>
                        <div class="sx-fees-more" id="sxFeesMore">
                            <button type="button" class="sx-fees-more-toggle" id="sxFeesMoreToggle" title="More" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <div class="sx-fees-more-menu" role="menu">
                                <button type="button" class="dropdown-item" id="openRegisterServiceModalBtn"><i class="bi bi-grid"></i> Register service</button>
                                <button type="button" class="dropdown-item" id="openConditionModalBtn_Exp"><i class="bi bi-tags"></i> Discounts</button>
                                <button type="button" class="dropdown-item" id="openAgreementModalBtn_Exp"><i class="bi bi-handshake"></i> Agreements</button>
                                <button type="button" class="dropdown-item" id="openSponsorModalBtn_Exp"><i class="bi bi-person-badge"></i> Assign sponsors</button>
                                <button type="button" class="dropdown-item" id="openInstallmentManagerBtn"><i class="bi bi-calendar3"></i> Installments</button>
                                <button type="button" class="dropdown-item" id="openDeadlineManagerBtn"><i class="bi bi-clock"></i> Deadlines</button>
                                @if(!empty($isAdmin))
                                <button type="button" class="dropdown-item" id="openAccountNumbersModalBtn"><i class="bi bi-bank"></i> Account numbers</button>
                                <button type="button" class="dropdown-item" id="openWithdrawPlaceholderBtn"><i class="bi bi-cash-stack"></i> Withdraw</button>
                                @endif
                                <button type="button" class="dropdown-item" id="exportPdfBtn_Exp"><i class="bi bi-file-earmark-pdf"></i> Export PDF</button>
                                <button type="button" class="dropdown-item" id="exportExcelBtn_Exp"><i class="bi bi-file-earmark-excel"></i> Export Excel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fees Structure Tabs -->
            @php
                $singleFeesByClass = $singleFeesByClass ?? $fees->filter(fn($f) => ($f->account_mode ?? 'single') !== 'multi')->groupBy('classID');
                $multiFeesByClass = $multiFeesByClass ?? $fees->filter(fn($f) => ($f->account_mode ?? 'single') === 'multi')->groupBy('classID');
                $transportRoutes = $transportRoutes ?? collect();
                $transportTerms = $transportTerms ?? collect();
                $transportFeeMatrix = $transportFeeMatrix ?? [];
                $selectedYearID = $selectedYearID ?? null;
                $selectedYear = $selectedYear ?? null;
                $feeServices = $feeServices ?? collect();
                $serviceFeeGroups = $serviceFeeGroups ?? collect();
            @endphp
                <div class="sx-fees-panel mb-3">
                    <div class="px-3 border-bottom" style="border-color:#f0e4e4 !important;">
                        <ul class="nav nav-tabs fee-account-tabs mb-0" role="tablist" style="border-bottom:0;">
                            <li class="nav-item">
                                <a class="nav-link active" id="singleAccountTab" data-bs-toggle="tab" data-toggle="tab" href="#singleAccountPane" role="tab">Single account</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="multiAccountTab" data-bs-toggle="tab" data-toggle="tab" href="#multiAccountPane" role="tab">Multi account</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="serviceFeeTab" data-bs-toggle="tab" data-toggle="tab" href="#serviceFeePane" role="tab">Service fees</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="transportFeeTab" data-bs-toggle="tab" data-toggle="tab" href="#transportFeePane" role="tab">Transport</a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content">
                    <div class="tab-pane fade show active" id="singleAccountPane" role="tabpanel">
                    @if(count($classes) > 0)
                    <div class="table-responsive">
                            <table id="feesStructureTable" class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 16%;">Class</th>
                                        <th>Fee</th>
                                        <th style="width: 16%;" class="text-end">Amount</th>
                                        <th style="width: 18%;">Deadline</th>
                                        <th style="width: 12%;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                @foreach($classes as $class)
                    @php
                        $classFees = $singleFeesByClass->get($class->classID, collect())->where('status', 'Active');
                        $feeCount = $classFees->count();
                        $rowSpan = $feeCount > 0 ? $feeCount : 1;
                    @endphp
                    
                    @if($feeCount > 0)
                        @foreach($classFees as $index => $fee)
                            <tr class="align-middle">
                                @if($index === 0)
                                    <td class="bg-light" rowspan="{{ $rowSpan }}">
                                        <strong>{{ $class->class_name }}</strong>
                                        <div class="small mt-1" style="color:#940000 !important;font-weight:700;">
                                            {{ number_format($classFees->sum('amount'), 0) }}/=
                                        </div>
                                    </td>
                                @endif
                                <td>
                                    <strong>{{ $fee->fee_name }}</strong>
                                    @if($fee->bankAccount)
                                        <div class="small">{{ $fee->bankAccount->displayLabel() }}</div>
                                    @endif
                                    @if($fee->description)
                                        <div class="small">{{ $fee->description }}</div>
                                    @endif
                                </td>
                                <td class="text-end"><strong>{{ number_format($fee->amount, 0) }}/=</strong></td>
                                <td>
                                    @if($fee->payment_deadline_amount || $fee->payment_deadline_date)
                                        @if($fee->payment_deadline_amount)
                                            <div class="small" style="color:#dc3545 !important;font-weight:700;">{{ number_format($fee->payment_deadline_amount, 0) }}/=</div>
                                        @endif
                                        @if($fee->payment_deadline_date)
                                            <div class="small">{{ $fee->payment_deadline_date->format('d/m/Y') }}</div>
                                        @endif
                                    @else
                                        <span class="small">—</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm sx-fees-actions" role="group">
                                        <button type="button" class="btn btn-sm view-installment-btn" data-fee-id="{{ $fee->feeID }}" title="Installments"><i class="bi bi-calendar3"></i></button>
                                        <button type="button" class="btn btn-sm edit-fee-btn" data-fee-id="{{ $fee->feeID }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-fee-btn" data-fee-id="{{ $fee->feeID }}" data-fee-name="{{ $fee->fee_name }}" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td class="bg-light"><strong>{{ $class->class_name }}</strong></td>
                            <td colspan="4" class="small">No fees for this class</td>
                        </tr>
                    @endif
                @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2"><strong>Total</strong></td>
                                        <td class="text-end" colspan="3">
                                            <strong style="color:#940000 !important;font-size:1.15rem;">
                                                {{ number_format($classes->sum(function($class) use ($singleFeesByClass) {
                                                    return $singleFeesByClass->get($class->classID, collect())->where('status', 'Active')->sum('amount');
                                                }), 0) }}/=
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                    </div>
                    @else
                        <div class="p-4 text-center">
                            <p class="mb-2"><strong>No classes yet</strong></p>
                            <p class="small mb-0">Create classes first, then add class fees here.</p>
                        </div>
                    @endif
                    </div>{{-- /singleAccountPane --}}

                    <div class="tab-pane fade" id="multiAccountPane" role="tabpanel">
                        @if(count($classes) > 0)
                        <div class="table-responsive">
                            <table id="multiFeesStructureTable" class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:16%;">Class</th>
                                        <th>Fee</th>
                                        <th>Account</th>
                                        <th class="text-end" style="width:14%;">Amount</th>
                                        <th>Breakdown</th>
                                        <th class="text-end" style="width:12%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($classes as $class)
                                    @php
                                        $classMultiFees = $multiFeesByClass->get($class->classID, collect())->where('status', 'Active');
                                        $mCount = $classMultiFees->count();
                                        $mRowSpan = $mCount > 0 ? $mCount : 1;
                                    @endphp
                                    @if($mCount > 0)
                                        @foreach($classMultiFees as $mindex => $fee)
                                            <tr class="align-middle">
                                                @if($mindex === 0)
                                                <td class="bg-light" rowspan="{{ $mRowSpan }}">
                                                    <strong>{{ $class->class_name }}</strong>
                                                    <div class="small mt-1" style="color:#940000 !important;font-weight:700;">{{ number_format($classMultiFees->sum('amount'), 0) }}/=</div>
                                                </td>
                                                @endif
                                                <td>
                                                    <strong>{{ $fee->fee_name }}</strong>
                                                    @if($fee->feeConditions->where('status', 'Active')->count())
                                                        <div class="small">{{ $fee->feeConditions->where('status', 'Active')->count() }} condition(s)</div>
                                                    @endif
                                                    @if($fee->description)
                                                        <div class="small">{{ $fee->description }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($fee->bankAccount)
                                                        {{ $fee->bankAccount->displayLabel() }}
                                                    @else
                                                        <span class="small">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-end"><strong>{{ number_format($fee->amount, 0) }}/=</strong></td>
                                                <td>
                                                    @if($fee->has_breakdown && $fee->breakdowns->count())
                                                        <ul class="mb-0 ps-3 small">
                                                            @foreach($fee->breakdowns as $bd)
                                                                <li>{{ $bd->item_name }}: {{ number_format($bd->amount, 0) }}/=</li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <span class="small">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <div class="btn-group btn-group-sm sx-fees-actions">
                                                        <button type="button" class="btn btn-sm manage-multi-condition-btn" data-fee-id="{{ $fee->feeID }}" title="Conditions"><i class="bi bi-tags"></i></button>
                                                        <button type="button" class="btn btn-sm manage-multi-agreement-btn" data-class-id="{{ $class->classID }}" title="Agreements"><i class="bi bi-handshake"></i></button>
                                                        <button type="button" class="btn btn-sm edit-multi-fee-btn" data-fee-id="{{ $fee->feeID }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger delete-fee-btn" data-fee-id="{{ $fee->feeID }}" data-fee-name="{{ $fee->fee_name }}" title="Delete"><i class="bi bi-trash"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td class="bg-light"><strong>{{ $class->class_name }}</strong></td>
                                            <td colspan="5" class="small">No multi-account fees for this class</td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <div class="p-4 text-center">
                                <p class="mb-2"><strong>No classes yet</strong></p>
                                <p class="small mb-0">Create classes first, then add multi-account fees here.</p>
                            </div>
                        @endif
                    </div>{{-- /multiAccountPane --}}

                    <div class="tab-pane fade" id="serviceFeePane" role="tabpanel">
                        @if(($serviceFeeGroups ?? collect())->isEmpty())
                            <div class="p-4 text-center">
                                <p class="mb-2"><strong>No service fees yet</strong></p>
                                <p class="small mb-0">Create a fee with Fee Type “Service Fee” (e.g. Transport). Service fees are listed here, separate from class/form fees.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="serviceFeesTable">
                                    <thead>
                                        <tr>
                                            <th style="width:16%;">Service</th>
                                            <th>Fee</th>
                                            <th style="width:22%;">Applies to</th>
                                            <th style="width:14%;" class="text-end">Amount</th>
                                            <th style="width:14%;">Deadline</th>
                                            <th style="width:12%;" class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($serviceFeeGroups as $group)
                                            <tr>
                                                <td><strong>{{ $group->service_name }}</strong></td>
                                                <td>
                                                    <strong>{{ $group->fee_name }}</strong>
                                                    @if($group->bankAccount)
                                                        <div class="small">{{ $group->bankAccount->displayLabel() }}</div>
                                                    @endif
                                                    @if($group->description)
                                                        <div class="small">{{ $group->description }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="small">{{ $group->class_label }}</span>
                                                </td>
                                                <td class="text-end"><strong>{{ number_format($group->amount, 0) }}/=</strong></td>
                                                <td>
                                                    @if($group->payment_deadline_amount || $group->payment_deadline_date)
                                                        @if($group->payment_deadline_amount)
                                                            <div class="small" style="color:#dc3545 !important;font-weight:700;">{{ number_format($group->payment_deadline_amount, 0) }}/=</div>
                                                        @endif
                                                        @if($group->payment_deadline_date)
                                                            <div class="small">{{ \Carbon\Carbon::parse($group->payment_deadline_date)->format('d/m/Y') }}</div>
                                                        @endif
                                                    @else
                                                        <span class="small">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <div class="btn-group btn-group-sm sx-fees-actions" role="group">
                                                        <button type="button" class="btn btn-sm view-installment-btn" data-fee-id="{{ $group->primary_feeID }}" title="Installments"><i class="bi bi-calendar3"></i></button>
                                                        <button type="button" class="btn btn-sm edit-fee-btn" data-fee-id="{{ $group->primary_feeID }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger delete-service-fee-group-btn"
                                                            data-fee-ids="{{ implode(',', $group->feeIDs) }}"
                                                            data-fee-name="{{ $group->fee_name }}"
                                                            title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3"><strong>Total</strong></td>
                                            <td class="text-end" colspan="3">
                                                <strong style="color:#940000 !important;font-size:1.15rem;">
                                                    {{ number_format(collect($serviceFeeGroups)->sum('amount'), 0) }}/=
                                                </strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    </div>{{-- /serviceFeePane --}}

                    <div class="tab-pane fade" id="transportFeePane" role="tabpanel">
                        @if($transportRoutes->isEmpty())
                            <div class="alert alert-warning m-3">
                                Register transport routes first in
                                <a href="{{ route('admin.transport.setup') }}" class="fw-bold">Transport Setup</a>,
                                then set route fees in Fee Installments.
                            </div>
                        @elseif(!$selectedYearID)
                            <div class="alert alert-warning m-3">Select an academic year in the header first.</div>
                        @elseif($transportTerms->isEmpty())
                            <div class="alert alert-warning m-3">
                                No terms registered for this academic year.
                            </div>
                        @else
                            <div class="table-responsive px-3 pb-3 pt-3">
                                <table class="table table-bordered table-hover align-middle mb-0 text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-start">Term</th>
                                            <th>Period</th>
                                            @foreach($transportRoutes as $route)
                                                <th>{{ $route->name }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($transportTerms as $term)
                                            <tr>
                                                <td class="fw-bold text-start">{{ $term->term_name }}</td>
                                                <td>{{ $term->period_label }}</td>
                                                @foreach($transportRoutes as $route)
                                                    @php $existing = $transportFeeMatrix[$route->id][$term->termID] ?? null; @endphp
                                                    <td>{{ $existing ? number_format((float) $existing->amount, 0) . '/=' : '—' }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        <tr class="fw-bold">
                                            <td colspan="2" class="text-start">Annual Total</td>
                                            @foreach($transportRoutes as $route)
                                                <td style="color:#940000 !important;">
                                                    {{ number_format(collect($transportFeeMatrix[$route->id] ?? [])->sum(fn($f) => (float) $f->amount), 0) }}/=
                                                </td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-start fw-bold">Actions</td>
                                            @foreach($transportRoutes as $route)
                                                @php
                                                    $routeHasFees = collect($transportFeeMatrix[$route->id] ?? [])->isNotEmpty();
                                                @endphp
                                                <td>
                                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-dark edit-transport-route-fees-btn"
                                                            data-route-id="{{ $route->id }}"
                                                            data-route-name="{{ $route->name }}"
                                                            title="Edit">
                                                            <i class="bi bi-pencil"></i> Edit
                                                        </button>
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger delete-transport-route-fees-btn"
                                                            data-route-id="{{ $route->id }}"
                                                            data-route-name="{{ $route->name }}"
                                                            @disabled(!$routeHasFees)
                                                            title="Delete">
                                                            <i class="bi bi-trash"></i> Delete
                                                        </button>
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>{{-- /transportFeePane --}}
                    </div>{{-- /tab-content --}}
                </div>
        </div>
    </div>
</div>

{{-- Fee type chooser --}}
<div class="modal fade sx-fees-modal" id="feeTypeChooserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Create Fee</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Choose account mode:</p>
                <div class="fee-type-chooser-options">
                    <button type="button" class="btn fee-type-choice-btn text-start" id="chooseSingleAccountFeeBtn">
                        <div class="fee-type-choice-title"><i class="bi bi-wallet2"></i> Single Account Fee</div>
                        <div class="fee-type-choice-desc">One school account receives all fee payments. Choose a service inside the form.</div>
                    </button>
                    <button type="button" class="btn fee-type-choice-btn text-start" id="chooseMultiAccountFeeBtn">
                        <div class="fee-type-choice-title"><i class="bi bi-bank"></i> Multi Account Fee</div>
                        <div class="fee-type-choice-desc">Each fee can use its own approved bank account and control number.</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Register Fee Service --}}
<div class="modal fade sx-fees-modal" id="registerServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="registerServiceForm">
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">Fees</div>
                        <h5 class="modal-title"><i class="bi bi-grid"></i> Register Service</h5>
                    </div>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Service Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="service_name" placeholder="e.g. Transport, Meals, Hostel" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Service Type <span class="text-danger">*</span></label>
                        <select class="form-select" name="service_type" required>
                            <option value="general">General</option>
                            <option value="transport">Transport</option>
                        </select>
                        <small class="text-muted">Transport services use route &amp; term fee amounts.</small>
                    </div>
                    <div id="registerServiceModalError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save"></i> Save Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Transport Term Modal --}}
<div class="modal fade sx-fees-modal" id="transportTermModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="transportTermForm">
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">Fees</div>
                        <h5 class="modal-title"><i class="bi bi-calendar-plus"></i> Register Term</h5>
                    </div>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="academic_yearID" value="{{ $selectedYearID }}">
                    <p class="mb-3 text-muted">
                        Academic Year:
                        <strong style="color:#000;">
                            {{ optional($selectedYear)->year_name ?: optional($selectedYear)->year ?: '—' }}
                        </strong>
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Term Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="term_name" placeholder="e.g. Term 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Term Number <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="term_number" min="1" max="12" value="{{ ($transportTerms->max('term_number') ?? 0) + 1 }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Start Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">End Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="end_date" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Status</label>
                        <select class="form-select" name="status">
                            <option value="Active">Active</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>
                    <div id="transportTermModalError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save"></i> Save Term
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit single-route Transport Fee Structure Modal --}}
<div class="modal fade sx-fees-modal" id="transportRouteFeeEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form id="transportRouteFeeEditForm">
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">Fees</div>
                        <h5 class="modal-title">
                            <i class="bi bi-pencil"></i> Edit Route Fees —
                            <span id="transportRouteFeeEditName">Route</span>
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="academic_yearID" value="{{ $selectedYearID }}">
                    <input type="hidden" name="transport_route_id" id="transportRouteFeeEditRouteId" value="">
                    @if($transportTerms->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Term</th>
                                        <th>Period</th>
                                        <th style="width:180px;">Amount (TZS)</th>
                                    </tr>
                                </thead>
                                <tbody id="transportRouteFeeEditBody">
                                    @foreach($transportTerms as $term)
                                        <tr data-term-id="{{ $term->termID }}">
                                            <td class="fw-bold">{{ $term->term_name }}</td>
                                            <td>{{ $term->period_label }}</td>
                                            <td>
                                                <input type="text"
                                                    inputmode="numeric"
                                                    class="form-control form-control-sm transport-route-edit-amount text-start"
                                                    data-term-id="{{ $term->termID }}"
                                                    value=""
                                                    placeholder="0">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td colspan="2">Annual Total</td>
                                        <td id="transportRouteFeeEditTotal">0</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning mb-0">No terms available for this academic year.</div>
                    @endif
                    <div id="transportRouteFeeEditError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom text-white"
                        @disabled($transportTerms->isEmpty() || !$selectedYearID)>
                        <i class="bi bi-save"></i> Save Route Fees
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Account Numbers (Admin) --}}
<div class="modal fade sx-fees-modal" id="accountNumbersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title"><i class="bi bi-bank"></i> Account Numbers</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-pills mb-3" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#registerAccountPane">Register Account Number</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#registeredAccountsPane" id="registeredAccountsTabLink">Registered Account Numbers</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="registerAccountPane">
                        <div class="bank-account-ajax-loader" id="bankAccountAjaxLoader" aria-live="polite">
                            <div class="sx-inline-load">
                                <span class="sx-inline-load-dot" aria-hidden="true"></span>
                                <span id="bankAccountLoaderText">Please wait...</span>
                            </div>
                        </div>
                        <div class="alert alert-info border-0" style="background:#fff5f5;color:#333;border-left:4px solid #940000 !important;">
                            <strong>Note:</strong> This account will receive fee payments made via control numbers.
                        </div>
                        <input type="hidden" id="editBankAccountID" value="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Bank <span class="text-danger">*</span></label>
                            <select class="form-select" id="regBankID"><option value="">Loading banks...</option></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Account Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="regAccountNumber" placeholder="e.g. NBC223456789">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Account Name</label>
                            <input type="text" class="form-control" id="regAccountName" placeholder="Account holder name (optional)">
                        </div>
                        <div class="mb-3" id="otpSection" style="display:none;">
                            <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                <span>OTP sent to school phone <span id="otpMaskedPhone" class="text-muted"></span></span>
                                <span id="otpCountdown" class="badge" style="background:whitesmoke;color:#940000;border:1px solid #940000;font-size:.78rem;">
                                    <i class="bi bi-clock"></i> 10:00
                                </span>
                            </label>
                            <div class="otp-input-wrap">
                                <input type="text" class="form-control" id="regAccountOtp" placeholder="••••••"
                                    maxlength="6" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code"
                                    aria-describedby="otpAutoStatus">
                            </div>
                            <div class="otp-auto-status mt-1" id="otpAutoStatus">
                                <i class="bi bi-lightning-charge"></i> Verification starts automatically after all 6 digits are entered.
                            </div>
                            <input type="hidden" id="regOtpToken" value="">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary-custom" id="btnSendAccountOtp"><i class="bi bi-shield-lock"></i> Send OTP</button>
                            <button type="button" class="btn btn-success" id="btnVerifyAccountOtp" style="display:none;"><i class="bi bi-check2-circle"></i> Verify &amp; Register</button>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="registeredAccountsPane">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Account</th>
                                        <th>Bank</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="registeredAccountsBody">
                                    <tr><td colspan="5" class="text-center text-muted py-3">Loading...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Installment Manager --}}
<div class="modal fade sx-fees-modal" id="installmentManagerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title"><i class="bi bi-calendar3"></i> Fee Installments</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" id="installmentHelpText">
                    Installments are saved for the academic year selected in the header. Edit names and amounts, add more terms, and optionally set from/to dates.
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Class <span class="text-danger">*</span></label>
                        <select class="form-select" id="installmentClassSelect">
                            <option value="">Select class...</option>
                            <option value="all">All Classes</option>
                            @foreach(($classes ?? []) as $class)
                                <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Fee <span class="text-danger">*</span></label>
                        <select class="form-select" id="installmentFeeSelect" disabled>
                            <option value="">Select class first...</option>
                        </select>
                    </div>
                </div>
                <div class="row" id="installmentRouteWrap" style="display:none;">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Transport Route <span class="text-danger">*</span></label>
                        <select class="form-select" id="installmentRouteSelect">
                            <option value="">Select route...</option>
                            @foreach(($transportRoutes ?? []) as $route)
                                <option value="{{ $route->id }}">{{ $route->name }}@if($route->code) ({{ $route->code }})@endif</option>
                            @endforeach
                        </select>
                        <small class="text-muted" id="installmentRouteHint">Installments are configured per route. Fee total stays the service fee amount.</small>
                    </div>
                </div>
                <div id="installmentConfiguration" style="display:none;">
                    <div class="p-3 border mb-3" style="background:whitesmoke;border-left:4px solid #940000 !important;">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <span class="fw-bold">Fee Total</span>
                            <strong id="installmentFeeTotal" style="color:#940000;">TZS 0</strong>
                        </div>
                        <div class="d-flex justify-content-between flex-wrap gap-2 mt-1 small">
                            <span>Installments Total</span>
                            <strong id="installmentPreviewTotalLabel">TZS 0</strong>
                        </div>
                        <div id="installmentTotalHint" class="small text-muted mt-1"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                        <div class="flex-grow-1" style="min-width:220px;">
                            <label class="form-label fw-bold">Installment Cycle <span class="text-danger">*</span></label>
                            <select class="form-select" id="installmentTypeSelect">
                                <option value="Quarter">Quarter (starts with 4)</option>
                                <option value="Term">Term (starts with 2, add more as needed)</option>
                                <option value="Month">Month (starts with 12)</option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="resetInstallmentRowsBtn" title="Rebuild from cycle">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-dark" id="addInstallmentRowBtn">
                                <i class="bi bi-plus-lg"></i> Add more
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0" id="installmentEditorTable">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width:44px;">#</th>
                                    <th>Installment</th>
                                    <th style="width:150px;">Amount (TZS)</th>
                                    <th style="width:70px;" class="text-center">From</th>
                                    <th style="width:70px;" class="text-center">To</th>
                                    <th style="width:52px;"></th>
                                </tr>
                            </thead>
                            <tbody id="installmentPreviewBody"></tbody>
                            <tfoot style="background:whitesmoke;">
                                <tr>
                                    <th colspan="2">Total</th>
                                    <th id="installmentPreviewTotal">0</th>
                                    <th colspan="3"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
<style>
    #installmentEditorTable .inst-amount {
        text-align: left !important;
        -moz-appearance: textfield;
    }
    #installmentEditorTable .inst-amount::-webkit-outer-spin-button,
    #installmentEditorTable .inst-amount::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    #installmentEditorTable .inst-date-btn {
        width: 38px;
        height: 31px;
        padding: 0;
        border-radius: 0 !important;
        position: relative;
    }
    #installmentEditorTable .inst-date-btn.has-value {
        border-color: #198754;
        color: #198754;
        background: #e8f8ef;
    }
    #installmentEditorTable .inst-date-btn.has-value i {
        color: #198754;
    }
    #installmentEditorTable .inst-date-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
        width: 1px;
        height: 1px;
        left: 0;
        top: 0;
    }
</style>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="saveInstallmentScheduleBtn" disabled>
                    <i class="bi bi-save"></i> Save Installments
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Deadline Manager --}}
<div class="modal fade sx-fees-modal" id="deadlineManagerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title"><i class="bi bi-clock"></i> Fee Deadlines</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    Deadlines use the academic year selected in the header.
                    Choose <strong>Fixed</strong> (TZS for that period) or <strong>Percent</strong> (share of the fee for that period).
                    All percent rows must add up to <strong>100%</strong> (e.g. 70% then 30%). Percent applies to discount/agreement students automatically; fixed amounts are scaled to their reduced bill.
                </div>
                <ul class="nav nav-pills mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#registerDeadlinePane" id="registerDeadlineTab">Register New</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#registeredDeadlinePane" id="registeredDeadlineTab">Registered</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="registerDeadlinePane">
                        <div class="row align-items-end mb-3">
                            <div class="col-md-5">
                                <label class="form-label fw-bold">Class <span class="text-danger">*</span></label>
                                <select class="form-select" id="deadlineClassSelect">
                                    <option value="">Select class...</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold">Fee <span class="text-danger">*</span></label>
                                <select class="form-select" id="deadlineFeeSelect" disabled>
                                    <option value="">Select class first...</option>
                                </select>
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="button" class="btn btn-outline-primary-custom" id="addDeadlineRowBtn" disabled>
                                    <i class="bi bi-plus-circle"></i> Add Another
                                </button>
                            </div>
                        </div>
                        <div id="deadlineAcademicYearInfo" class="small text-muted mb-3"></div>
                        <div id="deadlineRowsContainer"></div>
                        <div id="deadlineRealtimeValidation" class="alert alert-danger py-2 mb-3" style="display:none;"></div>
                        <div id="deadlineEmptyState" class="text-center text-muted py-4 border" style="background:whitesmoke;">
                            Select a class and fee to register deadlines.
                        </div>
                    </div>
                    <div class="tab-pane fade" id="registeredDeadlinePane">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Class</label>
                                <select class="form-select" id="registeredDeadlineClassSelect">
                                    <option value="">Select class...</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Fee</label>
                                <select class="form-select" id="registeredDeadlineFeeSelect" disabled>
                                    <option value="">Select class first...</option>
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Type</th>
                                        <th>Period</th>
                                        <th class="text-end">Required</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="registeredDeadlineBody">
                                    <tr><td colspan="4" class="text-center text-muted py-4">Select class and fee.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="saveDeadlinesBtn" disabled>
                    <i class="bi bi-save"></i> Save Deadlines
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Multi Account Fee Modal --}}
<div class="modal fade sx-fees-modal" id="addMultiFeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title"><i class="bi bi-bank"></i> Create Multi Account Fee</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addMultiFeeForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Class <span class="text-danger">*</span></label>
                        <select class="form-select" name="classID" id="multi_fee_classID" required>
                            <option value="">Select class...</option>
                            @foreach($classes as $class)
                                @php
                                    $hasSingleFees = $singleFeesByClass->get($class->classID, collect())->isNotEmpty();
                                @endphp
                                <option value="{{ $class->classID }}"
                                        data-mode-conflict="{{ $hasSingleFees ? 'single' : '' }}">
                                    {{ $class->class_name }}{{ $hasSingleFees ? ' (Already defined as Single Account Fee)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="small text-danger fw-bold mt-1 fee-mode-conflict-message" id="multiClassModeConflict" style="display:none;"></div>
                    </div>
                    <input type="hidden" name="duration" id="multi_fee_duration" value="Year">
                    <div id="multi_fees_rows"></div>
                    <button type="button" class="btn btn-outline-primary-custom btn-sm" id="add_multi_fee_row_btn">
                        <i class="bi bi-plus-circle"></i> Add Another Fee
                    </button>
                    <div class="mt-3 p-2 border" style="background:whitesmoke;">
                        <strong>Total:</strong> <span id="multi_total_fees_display" class="text-primary-custom fw-bold">TZS 0.00</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Save Multi Account Fees</button>
                </div>
            </form>
        </div>
    </div>
</div>

            <!-- Add Fee Modal -->
<div class="modal fade sx-fees-modal" id="addFeeModal" tabindex="-1" aria-labelledby="addFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="addFeeModalLabel"><i class="bi bi-plus-circle"></i> Add Fee to Class</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addFeeForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fee Type <span class="text-danger">*</span></label>
                        <select name="fee_kind" id="fee_kind_select" class="form-select" required>
                            <option value="general">General Fee</option>
                            <option value="service">Service Fee</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="fee_service_wrap">
                        <label class="form-label fw-bold">Service <span class="text-danger">*</span></label>
                        <select name="serviceID" id="fee_service_select" class="form-select">
                            <option value="">Select service...</option>
                            @foreach($feeServices as $service)
                                <option value="{{ $service->serviceID }}"
                                    data-service-type="{{ $service->service_type }}"
                                    data-service-name="{{ $service->service_name }}">
                                    {{ $service->service_name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Choose a registered service (e.g. Transport). Add more via More → Register service.</small>
                    </div>

                    <!-- Select Class -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Class <span class="text-danger">*</span></label>
                        <select name="classID" id="fee_class_select" class="form-select" required>
                            <option value="">Select class...</option>
                            <option value="all">All Classes</option>
                            @foreach($classes as $class)
                                @php
                                    $hasMultiFees = $multiFeesByClass->get($class->classID, collect())->isNotEmpty();
                                @endphp
                                <option value="{{ $class->classID }}"
                                        data-mode-conflict="{{ $hasMultiFees ? 'multi' : '' }}">
                                    {{ $class->class_name }}{{ $hasMultiFees ? ' (Already defined as Multi Account Fee)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="small text-danger fw-bold mt-1 fee-mode-conflict-message" id="singleClassModeConflict" style="display:none;"></div>
                    </div>

                    <!-- Single Account Number -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Account Number</label>
                        <select name="bank_account_id" id="single_fee_bank_account" class="form-select">
                            <option value="">-- Select approved account --</option>
                            @foreach(($approvedBankAccounts ?? collect()) as $acc)
                                <option value="{{ $acc->accountID }}">{{ $acc->displayLabel() }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">One account receives all payments for this class. The same account number can be used by more than one class.</small>
                    </div>

                    <hr>

                    <!-- Fees List Container -->
                    <div id="fees_list_container">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0"><i class="bi bi-list-ul"></i> Fees</h6>
                            <button type="button" class="btn btn-sm btn-primary-custom" id="add_fee_row_btn">
                                <i class="bi bi-plus-circle"></i> Add Fee
                            </button>
                        </div>

                        <!-- Fees will be added here dynamically -->
                        <div id="fees_rows">
                            <!-- Initial fee row will be added by JavaScript -->
                        </div>
                    </div>

                    <hr>

                    <div class="p-3 mb-0 border" style="background:#fff8f8;border-color:#f0e4e4 !important;border-left:4px solid #940000 !important;">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total Fees</strong>
                            <strong style="color:#940000 !important;font-size:1.15rem;" id="total_fees_display">TZS 0.00</strong>
                        </div>
                    </div>

                    <input type="hidden" name="duration" id="fee_duration_select" value="Year">
                    <div id="addFeeFormError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom" id="addFeeSaveBtn">
                        <i class="bi bi-save"></i> Save Fee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Fee Modal -->
<div class="modal fade sx-fees-modal" id="editFeeModal" tabindex="-1" aria-labelledby="editFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="editFeeModalLabel"><i class="bi bi-pencil"></i> Edit Fee</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editFeeForm">
                @csrf
                <input type="hidden" name="feeID" id="edit_fee_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Class <span class="text-danger">*</span></label>
                        <select name="classID" id="edit_fee_class_select" class="form-select" required>
                            <option value="">Choose a class...</option>
                            @foreach($classes as $class)
                                @php
                                    $hasMultiFees = $multiFeesByClass->get($class->classID, collect())->isNotEmpty();
                                @endphp
                                <option value="{{ $class->classID }}"
                                        data-mode-conflict="{{ $hasMultiFees ? 'multi' : '' }}">
                                    {{ $class->class_name }}{{ $hasMultiFees ? ' (Already defined as Multi Account Fee)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="small text-danger fw-bold mt-1 fee-mode-conflict-message" id="editSingleClassModeConflict" style="display:none;"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Account Number</label>
                        <select name="bank_account_id" id="edit_single_fee_bank_account" class="form-select">
                            <option value="">-- Select approved account --</option>
                            @foreach(($approvedBankAccounts ?? collect()) as $acc)
                                <option value="{{ $acc->accountID }}">{{ $acc->displayLabel() }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">One account receives all payments for this class. The same account number can be used by more than one class.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fee Name <span class="text-danger">*</span></label>
                        <input type="text" name="fee_name" id="edit_fee_name" class="form-control" placeholder="e.g. Tuition Fee, Bus Fee" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Amount (TZS) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="edit_fee_amount" class="form-control" placeholder="0.00" step="0.01" min="0" required>
                    </div>

                    <input type="hidden" name="duration" id="edit_fee_duration_select" value="Year">

                    <!-- Fee Condition Fields -->
                    <div class="mb-3">
                        <hr>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="edit_has_conditions" value="1">
                            <label class="form-check-label fw-bold" for="edit_has_conditions">
                                <i class="bi bi-tags-fill text-primary-custom"></i> Define Fee Conditions (Discounts)
                            </label>
                        </div>
                        <small class="text-muted text-primary-custom">Manage specific discount conditions for this fee</small>
                    </div>
                    
                    <div id="edit_conditions_details" style="display: none;" class="mb-3">
                        <div class="card border-primary-custom bg-light-info">
                            <div class="card-body">
                                <div id="edit_conditions_container">
                                    <!-- Conditions rows will be added here -->
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary-custom mt-2" id="add_edit_condition_btn">
                                    <i class="bi bi-plus-circle-fill"></i> Add New Condition
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" id="edit_fee_description" class="form-control" rows="3" placeholder="Optional description about this fee"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Update Fee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Fee Details Modal -->
<div class="modal fade sx-fees-modal" id="viewFeeModal" tabindex="-1" aria-labelledby="viewFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="viewFeeModalLabel"><i class="bi bi-eye"></i> Fee Details</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewFeeContent">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Installments Modal -->
<div class="modal fade sx-fees-modal" id="viewInstallmentModal" tabindex="-1" aria-labelledby="viewInstallmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="viewInstallmentModalLabel"><i class="bi bi-calendar3"></i> Installments — <span id="installmentClassName"></span></h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewInstallmentContent">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Slim loading (non-blocking) -->
<div class="loading-overlay" id="loadingOverlay" aria-live="polite" aria-busy="false" aria-hidden="true">
    <div class="sx-fees-load-bar" aria-hidden="true"></div>
    <div class="loading-spinner">
        <span class="sx-fees-load-dot" aria-hidden="true"></span>
        <p class="loading-text">Saving...</p>
    </div>
</div>

<!-- Fee Agreement Modal -->
<div class="modal fade sx-fees-modal" id="agreementModal" tabindex="-1" aria-labelledby="agreementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="agreementModalLabel"><i class="bi bi-handshake"></i> Student Fee Agreements</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 border-end">
                        <div class="mb-3">
                            <label class="form-label fw-bold">1. Select Class</label>
                            <select class="form-select" id="agreement_class_select">
                                <option value="">Choose class...</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 d-none" id="agreement_search_block">
                            <label class="form-label fw-bold">2. Find Student</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" id="agreement_student_search" class="form-control" placeholder="Name or Adm No...">
                            </div>
                        </div>
                        <div class="d-none" id="agreement_save_actions">
                            <p class="small mb-2">Changes update student balances automatically.</p>
                            <button type="button" class="btn btn-primary-custom w-100" id="save_agreements_btn">
                                <i class="bi bi-save"></i> Save All Agreements
                            </button>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div id="agreement_placeholder" class="text-center py-5 text-muted">
                            <i class="bi bi-arrow-left-circle display-4"></i>
                            <p class="mt-2 mb-0">Please select a class first to see students and agreements.</p>
                        </div>
                        <div id="agreement_results_container" class="d-none">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label fw-bold mb-0">3. Students in <span id="agreement_target_class_name">Class</span></label>
                                <span class="badge bg-primary-custom" id="agreement_student_count">0 Students</span>
                            </div>
                            <div class="agreement-students-list" id="agreement_students_list"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Assign Sponsor Modal -->
<div class="modal fade sx-fees-modal" id="assignSponsorModal" tabindex="-1" aria-labelledby="assignSponsorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="assignSponsorModalLabel"><i class="bi bi-person-badge"></i> Assign Student Sponsors</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignSponsorForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <!-- Left Panel: Select Sponsor & Class -->
                        <div class="col-md-4 border-end">
                            <div class="mb-3">
                                <label class="form-label fw-bold">1. Select Sponsor</label>
                                <div class="input-group">
                                    <select name="sponsorID" id="sponsor_select" class="form-select" required>
                                        <option value="">Loading sponsors...</option>
                                    </select>
                                    <button class="btn btn-outline-secondary" type="button" id="addNewSponsorBtn" title="Register New Sponsor">
                                        <i class="bi bi-plus-circle"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">2. Select Class</label>
                                <select name="classID" id="sponsor_class_select" class="form-select" required disabled>
                                    <option value="">Choose class...</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- Right Panel: Student Selection -->
                        <div class="col-md-8">
                            <div id="sponsor_students_container" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="form-label fw-bold mb-0">3. Select Students & Set %</label>
                                    <div class="input-group input-group-sm w-50">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" id="sponsor_student_search" class="form-control" placeholder="Search student...">
                                    </div>
                                </div>
                                
                                <div class="table-responsive agreement-students-list">
                                    <table class="table table-sm table-hover border">
                                        <thead class="bg-light sticky-top">
                                            <tr>
                                                <th width="40" class="text-center align-middle">
                                                    <div class="d-flex justify-content-center align-items-center m-0 p-0">
                                                        <input class="form-check-input m-0 shadow-none" type="checkbox" id="selectAllSponsorStudents" style="position: static; transform: scale(1.1);">
                                                    </div>
                                                </th>
                                                <th>Student Name</th>
                                                <th>ADM No.</th>
                                                <th style="min-width: 100px;">Coverage %</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sponsor_students_list">
                                            <!-- Dynamic Students -->
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3 p-3 bg-light rounded border">
                                    <h6 class="small fw-bold mb-2">Selection Status:</h6>
                                    <div id="selected_sponsor_count" class="badge bg-primary-custom mb-2">
                                        0 students assigned
                                    </div>
                                    <p class="text-muted small mb-0">Unchecking a student will remove them from this sponsor.</p>
                                </div>
                            </div>
                            
                            <div id="no_sponsor_class_placeholder" class="text-center py-5 text-muted">
                                <i class="bi bi-arrow-left-circle display-4"></i>
                                <p class="mt-2 text-center w-100">Please select a sponsor and a class to view students.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom" id="saveSponsorAssignmentBtn" disabled>
                        <i class="bi bi-save"></i> Save Assignments
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Sponsor Modal (Inline) -->
<div class="modal fade sx-fees-modal" id="addSponsorInlineModal" tabindex="-1" aria-labelledby="addSponsorInlineModalLabel" aria-hidden="true" style="z-index: 1090;">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="addSponsorInlineModalLabel"><i class="bi bi-plus-circle"></i> Register New Sponsor</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addSponsorInlineForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="inline_sponsor_name" class="form-label">Sponsor Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="inline_sponsor_name" name="sponsor_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="inline_description" class="form-label">Description</label>
                        <textarea class="form-control" id="inline_description" name="description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="inline_contact_person" class="form-label">Contact Person</label>
                            <input type="text" class="form-control" id="inline_contact_person" name="contact_person">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="inline_phone" class="form-label">Phone</label>
                            <div class="input-group">
                                <span class="input-group-text">255</span>
                                <input type="text" class="form-control" id="inline_phone" name="phone" placeholder="7XXXXXXXX" pattern="[0-9]{9}" maxlength="9">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="inline_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="inline_email" name="email">
                        </div>
                        <input type="hidden" name="status" value="Active">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="submitInlineSponsorBtn">
                        <i class="bi bi-check-circle"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade sx-fees-modal" id="assignConditionModal" tabindex="-1" aria-labelledby="assignConditionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title" id="assignConditionModalLabel"><i class="bi bi-tags"></i> Assign Fee Condition & Discount</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignConditionForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <!-- Left Panel: Select Class & Conditions -->
                        <div class="col-md-4 border-end">
                            <div class="mb-3">
                                <label class="form-label fw-bold">1. Select Class</label>
                                <select name="classID" id="condition_class_select" class="form-select" required>
                                    <option value="">Choose class...</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="conditions_container" style="display: none;">
                                <label class="form-label fw-bold mt-3">2. Select Conditions (Discounts)</label>
                                <div id="class_conditions_list" class="list-group">
                                    <!-- Dynamic Conditions -->
                                </div>
                            </div>
                        </div>

                        <!-- Right Panel: Student Selection -->
                        <div class="col-md-8">
                            <div id="students_selection_container" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="form-label fw-bold mb-0">3. Select Students for this Discount</label>
                                    <div class="input-group input-group-sm w-50">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" id="student_search_input" class="form-control" placeholder="Search student name...">
                                    </div>
                                </div>

                                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                    <table class="table table-sm table-hover border">
                                        <thead class="bg-light sticky-top">
                                            <tr>
                                                <th width="40">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="selectAllStudents">
                                                    </div>
                                                </th>
                                                <th>Student Name</th>
                                                <th>ADM No.</th>
                                            </tr>
                                        </thead>
                                        <tbody id="students_list_body">
                                            <!-- Dynamic Students -->
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-3 p-3 bg-light rounded border">
                                    <h6 class="small fw-bold mb-2">Selected Students:</h6>
                                    <div id="selected_students_sum" class="mb-2">
                                        <span id="selected_students_count" class="badge bg-primary-custom">0 students selected</span>
                                    </div>
                                    <div id="selected_students_names" class="small text-muted" style="max-height: 60px; overflow-y: auto;">
                                        None selected
                                    </div>
                                </div>
                            </div>

                            <div id="no_class_placeholder" class="text-center py-5 text-muted">
                                <i class="bi bi-arrow-left-circle display-4"></i>
                                <p class="mt-2 text-center w-100">Please select a class first to see conditions and students.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom" id="saveConditionBtn" disabled>
                        <i class="bi bi-save"></i> Save Condition Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    {{-- Export Fees Structure PDF: choose classes (multi) --}}
    <div class="modal fade sx-fees-modal" id="exportFeesPdfClassModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fees</div>
                    <h5 class="modal-title"><i class="bi bi-file-earmark-pdf"></i> Export Fees Structure PDF</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                    <p class="text-muted mb-2">Select one or more classes to include in the PDF:</p>
                    <div class="border p-2 mb-2" style="background:#fff5f5;">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="exportPdfSelectAllClasses" checked>
                            <label class="form-check-label fw-bold" for="exportPdfSelectAllClasses" style="color:#940000;">
                                Select All Classes
                            </label>
                        </div>
                    </div>
                    <div id="exportPdfClassCheckList" class="border p-2" style="max-height:280px;overflow-y:auto;">
                        @forelse(($classes ?? []) as $class)
                            <div class="form-check mb-2">
                                <input type="checkbox"
                                       class="form-check-input export-pdf-class-cb"
                                       id="exportPdfClass_{{ $class->classID }}"
                                       value="{{ $class->classID }}"
                                       data-class-name="{{ $class->class_name }}"
                                       checked>
                                <label class="form-check-label" for="exportPdfClass_{{ $class->classID }}">
                                    {{ $class->class_name }}
                                </label>
                            </div>
                        @empty
                            <div class="text-muted small">No classes available.</div>
                        @endforelse
                    </div>
                    <small class="text-muted d-block mt-2">Unaweza kuchagua class moja, mbili, au zote.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn text-white" id="confirmExportFeesPdfBtn" style="background:#940000;border:none;font-weight:700;">
                        <i class="fa fa-download"></i> Export PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade sx-fees-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1" style="z-index: 10000;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">Fees</div>
                        <h5 class="modal-title"><i class="bi bi-file-earmark-pdf"></i> Generating PDF</h5>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="progress mb-2" style="height: 8px; border-radius: 0; background: #f0e4e4;">
                        <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                            role="progressbar" style="width: 0%; border-radius: 0; background: #940000;"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Please wait…</span>
                        <strong id="pdfProgressPercent" class="small" style="color:#940000 !important;">0%</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    [
        'feeTypeChooserModal', 'accountNumbersModal', 'installmentManagerModal', 'deadlineManagerModal',
        'addMultiFeeModal', 'addFeeModal', 'editFeeModal', 'viewFeeModal', 'viewInstallmentModal',
        'agreementModal', 'assignSponsorModal', 'addSponsorInlineModal', 'assignConditionModal',
        'exportFeesPdfClassModal', 'downloadProgressModal', 'loadingOverlay'
    ].forEach(function (id) {
        var el = document.getElementById(id);
        if (el && el.parentElement !== document.body) document.body.appendChild(el);
    });
    if (window.jQuery && typeof bootstrap !== 'undefined') {
        var $sx = window.jQuery;
        if (!$sx.fn.modal || !$sx.fn.modal._sxBs5) {
            $sx.fn.modal = function (action) {
                return this.each(function () {
                    var opts = { backdrop: true, keyboard: true, focus: true };
                    var cmd = action;
                    if (action && typeof action === 'object') {
                        if (action.backdrop !== undefined) opts.backdrop = action.backdrop;
                        if (action.keyboard !== undefined) opts.keyboard = action.keyboard;
                        if (action.focus !== undefined) opts.focus = action.focus;
                        cmd = (action.show === false) ? null : 'show';
                    }
                    var existing = bootstrap.Modal.getInstance(this);
                    if (existing && cmd === 'show' && action && typeof action === 'object') {
                        try { existing.dispose(); } catch (e) {}
                        existing = null;
                    }
                    var inst = existing || bootstrap.Modal.getOrCreateInstance(this, opts);
                    if (cmd === 'show') inst.show();
                    else if (cmd === 'hide') inst.hide();
                    else if (cmd === 'toggle') inst.toggle();
                    else if (cmd == null && (!action || typeof action !== 'object')) inst.show();
                });
            };
            $sx.fn.modal._sxBs5 = true;
        }
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.sx-fees-modal [data-bs-dismiss="modal"], .sx-fees-modal .btn-close');
        if (!btn) return;
        var modalEl = btn.closest('.modal');
        if (!modalEl || typeof bootstrap === 'undefined') return;
        e.preventDefault();
        (bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl)).hide();
        setTimeout(function () {
            if (!document.querySelector('.modal.show')) {
                document.querySelectorAll('.modal-backdrop').forEach(function (b) { b.remove(); });
                document.body.classList.remove('modal-open');
                document.body.style.removeProperty('padding-right');
                document.body.style.removeProperty('overflow');
            }
        }, 400);
    });
</script>
<script>
// Wait for jQuery and Bootstrap to be loaded
(function() {
    function initFeesManagement() {
        // Check if jQuery is loaded
        if (typeof jQuery === 'undefined') {
            console.error('jQuery is not loaded!');
            setTimeout(initFeesManagement, 100);
            return;
        }

        // Use jQuery
        var $ = jQuery;

        // CSRF Token setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // More actions menu
        $(document).on('click', '#sxFeesMoreToggle', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('#sxFeesMore').toggleClass('show');
            $(this).attr('aria-expanded', $('#sxFeesMore').hasClass('show') ? 'true' : 'false');
        });
        $(document).on('click', '.sx-fees-more-menu', function (e) { e.stopPropagation(); });
        $(document).on('click', '.sx-fees-more-menu .dropdown-item', function () {
            $('#sxFeesMore').removeClass('show');
            $('#sxFeesMoreToggle').attr('aria-expanded', 'false');
        });
        $(document).on('click', function () {
            $('#sxFeesMore').removeClass('show');
            $('#sxFeesMoreToggle').attr('aria-expanded', 'false');
        });

        // Create Fee -> chooser (Single / Multi)
        $(document).on('click', '#openAddFeeModalBtn, #openAddFeeModalBtn_Exp', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $('#feeTypeChooserModal').modal('show');
        });

        $(document).on('click', '#chooseSingleAccountFeeBtn', function() {
            $('#feeTypeChooserModal').modal('hide');
            setTimeout(function() {
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
                $('#addFeeModal').modal('show');
            }, 320);
        });

        $(document).on('click', '#chooseMultiAccountFeeBtn', function() {
            $('#feeTypeChooserModal').modal('hide');
            setTimeout(function() {
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
                $('#addMultiFeeModal').modal('show');
            }, 320);
        });

        function activateFeesTab(tabId) {
            const el = document.getElementById(tabId);
            if (!el) return;
            if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                new bootstrap.Tab(el).show();
            } else {
                $(el).tab('show');
            }
        }

        function applyAddFeeKindSelection() {
            const kind = $('#fee_kind_select').val();
            if (kind === 'service') {
                $('#fee_service_wrap').removeClass('d-none');
                $('#fee_service_select').prop('required', true);
            } else {
                $('#fee_service_wrap').addClass('d-none');
                $('#fee_service_select').prop('required', false).val('');
            }
        }

        $(document).on('change', '#fee_kind_select', applyAddFeeKindSelection);

        $(document).on('change', '#fee_service_select', function() {
            const serviceName = $('#fee_service_select option:selected').data('service-name') || '';
            const firstName = $('#fees_rows .fee-name').first();
            if (serviceName && firstName.length && !firstName.val()) {
                firstName.val(serviceName);
            }
        });

        $(document).on('click', '#openRegisterServiceModalBtn', function() {
            $('#registerServiceModalError').addClass('d-none');
            $('#registerServiceForm')[0].reset();
            $('#registerServiceModal').modal('show');
        });

        $('#registerServiceForm').on('submit', function(e) {
            e.preventDefault();
            const errBox = $('#registerServiceModalError');
            errBox.addClass('d-none');
            const payload = Object.fromEntries(new FormData(this).entries());
            $.ajax({
                url: @json(route('fees.services.store')),
                method: 'POST',
                data: payload,
                success: function(res) {
                    if (!res.success) {
                        errBox.text(res.message || 'Failed to register service.').removeClass('d-none');
                        return;
                    }
                    $('#registerServiceModal').modal('hide');
                    if (window.Swal) {
                        Swal.fire({ icon: 'success', title: 'Service registered', text: res.message || 'Service registered successfully.', confirmButtonColor: '#940000', timer: 1400 })
                            .then(function() { location.reload(); });
                    } else {
                        location.reload();
                    }
                },
                error: function(xhr) {
                    const res = xhr.responseJSON || {};
                    let msg = res.message || 'Failed to register service.';
                    if (res.errors) {
                        const key = Object.keys(res.errors)[0];
                        msg = (res.errors[key] && res.errors[key][0]) || msg;
                    }
                    errBox.text(msg).removeClass('d-none');
                }
            });
        });

        $(document).on('click', '#openTransportTermModalBtn', function() {
            activateFeesTab('transportFeeTab');
            $('#transportTermModalError').addClass('d-none');
            $('#transportTermModal').modal('show');
        });

        $('#transportTermForm').on('submit', function(e) {
            e.preventDefault();
            const errBox = $('#transportTermModalError');
            errBox.addClass('d-none');
            const payload = {};
            $(this).serializeArray().forEach(function(item) {
                payload[item.name] = item.value;
            });
            $.ajax({
                url: @json(route('admin.transport.terms.store')),
                method: 'POST',
                data: JSON.stringify(payload),
                contentType: 'application/json',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res) {
                    if (!res.success) {
                        errBox.text(res.message || 'Failed to save term.').removeClass('d-none');
                        return;
                    }
                    $('#transportTermModal').modal('hide');
                    if (window.Swal) {
                        Swal.fire({ icon: 'success', title: 'Term registered', text: res.message || 'Term registered successfully.', confirmButtonColor: '#940000', timer: 1400 })
                            .then(function() { location.reload(); });
                    } else {
                        location.reload();
                    }
                },
                error: function(xhr) {
                    const res = xhr.responseJSON || {};
                    let msg = res.message || 'Failed to save term.';
                    if (res.errors) {
                        const key = Object.keys(res.errors)[0];
                        msg = (res.errors[key] && res.errors[key][0]) || msg;
                    }
                    errBox.text(msg).removeClass('d-none');
                }
            });
        });

        @php
            $transportFeeMatrixJs = [];
            foreach (($transportFeeMatrix ?? []) as $routeId => $byTerm) {
                foreach ($byTerm as $termKey => $feeRow) {
                    $transportFeeMatrixJs[$routeId][(string) ($feeRow->termID ?? $termKey)] = (int) round((float) $feeRow->amount);
                }
            }
        @endphp
        const transportFeeMatrixData = @json($transportFeeMatrixJs);
        const transportSelectedYearID = @json($selectedYearID);

        function updateTransportRouteEditTotal() {
            let total = 0;
            $('#transportRouteFeeEditBody .transport-route-edit-amount').each(function() {
                total += parseInt(String($(this).val() || '0').replace(/[^\d]/g, ''), 10) || 0;
            });
            $('#transportRouteFeeEditTotal').text(total.toLocaleString());
        }

        $(document).on('click', '.edit-transport-route-fees-btn', function() {
            const routeId = String($(this).data('route-id'));
            const routeName = $(this).data('route-name') || 'Route';
            $('#transportRouteFeeEditName').text(routeName);
            $('#transportRouteFeeEditRouteId').val(routeId);
            $('#transportRouteFeeEditError').addClass('d-none').text('');
            const amounts = transportFeeMatrixData[routeId] || {};
            $('#transportRouteFeeEditBody .transport-route-edit-amount').each(function() {
                const termId = String($(this).data('term-id'));
                const amount = amounts[termId];
                $(this).val(amount != null ? amount : '');
            });
            updateTransportRouteEditTotal();
            $('#transportRouteFeeEditModal').modal('show');
        });

        $(document).on('input', '.transport-route-edit-amount', function() {
            const cleaned = String($(this).val() || '').replace(/[^\d]/g, '');
            if ($(this).val() !== cleaned) $(this).val(cleaned);
            updateTransportRouteEditTotal();
        });

        $('#transportRouteFeeEditForm').on('submit', function(e) {
            e.preventDefault();
            const errBox = $('#transportRouteFeeEditError');
            errBox.addClass('d-none');
            const routeId = $('#transportRouteFeeEditRouteId').val();
            const academicYearID = $(this).find('input[name="academic_yearID"]').val();
            if (!routeId || !academicYearID) {
                errBox.text('Route or academic year is missing.').removeClass('d-none');
                return;
            }
            const fees = [];
            $('#transportRouteFeeEditBody .transport-route-edit-amount').each(function() {
                fees.push({
                    transport_route_id: Number(routeId),
                    termID: Number($(this).data('term-id')),
                    amount: parseInt(String($(this).val() || '0').replace(/[^\d]/g, ''), 10) || 0,
                    status: 'Active'
                });
            });
            $.ajax({
                url: @json(route('admin.transport.fees.save')),
                method: 'POST',
                data: JSON.stringify({ academic_yearID: Number(academicYearID), fees: fees }),
                contentType: 'application/json',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(res) {
                    if (!res.success) {
                        errBox.text(res.message || 'Failed to save route fees.').removeClass('d-none');
                        return;
                    }
                    $('#transportRouteFeeEditModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Route Fees Saved',
                        text: res.message || 'Route fee structure updated.',
                        confirmButtonColor: '#940000',
                        heightAuto: false,
                        didOpen: function() {
                            const container = document.querySelector('.swal2-container');
                            if (container) container.style.zIndex = '20050';
                        }
                    }).then(function() { location.reload(); });
                },
                error: function(xhr) {
                    const res = xhr.responseJSON || {};
                    let msg = res.message || 'Failed to save route fees.';
                    if (res.errors) {
                        const key = Object.keys(res.errors)[0];
                        msg = (res.errors[key] && res.errors[key][0]) || msg;
                    }
                    errBox.text(msg).removeClass('d-none');
                }
            });
        });

        $(document).on('click', '.delete-transport-route-fees-btn', function() {
            const routeId = $(this).data('route-id');
            const routeName = $(this).data('route-name') || 'this route';
            if (!transportSelectedYearID) {
                bankAccountError('Select an academic year in the header first.');
                return;
            }
            Swal.fire({
                icon: 'warning',
                title: 'Delete route fees?',
                text: 'Remove the fee structure for "' + routeName + '" in the selected academic year?',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete',
                heightAuto: false,
                didOpen: function() {
                    const container = document.querySelector('.swal2-container');
                    if (container) container.style.zIndex = '20050';
                }
            }).then(function(result) {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: @json(route('admin.transport.fees.route.destroy')),
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        academic_yearID: transportSelectedYearID,
                        transport_route_id: routeId
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted',
                            text: res.message || 'Route fee structure deleted.',
                            confirmButtonColor: '#940000',
                            heightAuto: false,
                            didOpen: function() {
                                const container = document.querySelector('.swal2-container');
                                if (container) container.style.zIndex = '20050';
                            }
                        }).then(function() { location.reload(); });
                    },
                    error: function(xhr) {
                        bankAccountError(xhr.responseJSON?.message || 'Failed to delete route fees.');
                    }
                });
            });
        });

        function validateFeeClassMode(selectSelector, requestedMode, messageSelector, formSelector) {
            const $select = $(selectSelector);
            const selectedValue = String($select.val() || '');
            const $message = $(messageSelector);

            // "All Classes" is validated on the server (compatible classes only)
            if (selectedValue === 'all') {
                $message.hide().text('');
                $select.removeClass('is-invalid');
                $(formSelector).find('button[type="submit"]').prop('disabled', false);
                return true;
            }

            const conflictMode = $select.find('option:selected').data('mode-conflict') || '';
            const hasConflict = conflictMode !== '';

            if (hasConflict) {
                const existingLabel = conflictMode === 'multi'
                    ? 'Multi Account Fee'
                    : 'Single Account Fee';
                const requestedLabel = requestedMode === 'multi'
                    ? 'Multi Account Fee'
                    : 'Single Account Fee';
                const message = 'This class is already defined under ' + existingLabel +
                    '. It cannot also be defined under ' + requestedLabel + '.';

                $message.text(message).show();
                $select.addClass('is-invalid');
                $(formSelector).find('button[type="submit"]').prop('disabled', true);

                Swal.fire({
                    icon: 'warning',
                    title: 'Class Already Defined',
                    text: message,
                    confirmButtonColor: '#940000'
                });
                return false;
            }

            $message.hide().text('');
            $select.removeClass('is-invalid');
            $(formSelector).find('button[type="submit"]').prop('disabled', false);
            return true;
        }

        $(document).on('change', '#multi_fee_classID', function() {
            validateFeeClassMode(
                '#multi_fee_classID',
                'multi',
                '#multiClassModeConflict',
                '#addMultiFeeForm'
            );
        });

        $(document).on('change', '#fee_class_select', function() {
            validateFeeClassMode(
                '#fee_class_select',
                'single',
                '#singleClassModeConflict',
                '#addFeeForm'
            );
        });

        $(document).on('change', '#edit_fee_class_select', function() {
            validateFeeClassMode(
                '#edit_fee_class_select',
                'single',
                '#editSingleClassModeConflict',
                '#editFeeForm'
            );
        });

        $(document).on('click', '#openWithdrawPlaceholderBtn', function(e) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Withdraw',
                text: 'Withdraw will be available after bank API integration.',
                confirmButtonColor: '#940000'
            });
        });

        // ── Installment Manager ───────────────────────────────────────────
        let installmentSelectedFee = null;
        let installmentFeeGroups = [];
        let installmentRows = [];
        let installmentSkipTypeChange = false;
        let installmentTerms = [];
        let installmentRouteFees = {};
        let installmentIsTransport = false;
        @php
            $installmentAllClassIDs = ($classes ?? collect())->pluck('classID')->map(function ($id) {
                return (string) $id;
            })->values();
        @endphp
        const installmentAllClassIDs = @json($installmentAllClassIDs);

        function money(value) {
            return Number(value || 0).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function moneyInt(value) {
            return Math.round(Number(value || 0)).toLocaleString(undefined, {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        }

        function safeText(value) {
            return $('<div>').text(value == null ? '' : value).html();
        }

        function formatDateLabel(value) {
            if (!value) return '';
            const parts = String(value).slice(0, 10).split('-');
            if (parts.length !== 3) return value;
            return parts[2] + '/' + parts[1];
        }

        function getSelectedInstallmentClassIDs() {
            const value = $('#installmentClassSelect').val();
            if (!value) return [];
            if (value === 'all') return (installmentAllClassIDs || []).map(String);
            return [String(value)];
        }

        function defaultInstallmentCount(type) {
            return ({ Quarter: 4, Term: 2, Month: 12 })[type] || 2;
        }

        function defaultInstallmentName(type, index) {
            return type + ' ' + index;
        }

        function splitFeeAmounts(count) {
            const total = Math.round(Number(installmentSelectedFee?.amount || 0));
            const safeCount = Math.max(1, count);
            const base = Math.floor(total / safeCount);
            const remainder = total - (base * safeCount);
            const amounts = [];
            for (let i = 1; i <= safeCount; i++) {
                amounts.push(base + (i === safeCount ? remainder : 0));
            }
            return amounts;
        }

        function buildDefaultInstallmentRows(type, count) {
            const amounts = splitFeeAmounts(count);
            return amounts.map(function(amount, idx) {
                return {
                    installment_name: defaultInstallmentName(type, idx + 1),
                    amount: amount,
                    start_date: '',
                    end_date: ''
                };
            });
        }

        function mapSavedInstallments(list) {
            return (list || []).map(function(row) {
                return {
                    installment_name: row.installment_name || row.term_name || row.term_label || '',
                    amount: Math.round(Number(row.amount || 0)),
                    start_date: row.start_date ? String(row.start_date).slice(0, 10) : '',
                    end_date: row.end_date ? String(row.end_date).slice(0, 10) : '',
                    termID: row.termID || null
                };
            });
        }

        function buildRowsFromTerms(terms, amountsByTermId) {
            return (terms || []).map(function(term, idx) {
                const key = String(term.termID);
                const amount = amountsByTermId && amountsByTermId[key] != null
                    ? Math.round(Number(amountsByTermId[key]))
                    : 0;
                return {
                    installment_name: term.term_name || ('Term ' + (term.term_number || (idx + 1))),
                    amount: amount,
                    start_date: term.start_date ? String(term.start_date).slice(0, 10) : '',
                    end_date: term.end_date ? String(term.end_date).slice(0, 10) : '',
                    termID: term.termID || null
                };
            });
        }

        function parseAmountInput(value) {
            const digits = String(value || '').replace(/[^\d]/g, '');
            if (!digits) return 0;
            return parseInt(digits, 10) || 0;
        }

        function collectInstallmentRowsFromDom() {
            const rows = [];
            $('#installmentPreviewBody tr').each(function() {
                const $tr = $(this);
                const termID = $tr.data('term-id');
                rows.push({
                    installment_name: String($tr.find('.inst-name').val() || '').trim(),
                    amount: parseAmountInput($tr.find('.inst-amount').val()),
                    start_date: $tr.find('.inst-start').val() || '',
                    end_date: $tr.find('.inst-end').val() || '',
                    termID: termID ? Number(termID) : null
                });
            });
            installmentRows = rows;
            return rows;
        }

        function datePickerCell(fieldClass, value) {
            const hasValue = !!value;
            const title = hasValue ? formatDateLabel(value) : 'Pick date';
            return '<td class="text-center">' +
                '<button type="button" class="btn btn-sm btn-outline-secondary inst-date-btn' + (hasValue ? ' has-value' : '') + '" title="' + safeText(title) + '">' +
                '<i class="bi bi-calendar3"></i>' +
                '<input type="date" class="inst-date-input ' + fieldClass + '" value="' + safeText(value || '') + '">' +
                '</button></td>';
        }

        function updateInstallmentTotalHint() {
            if (!installmentSelectedFee) return;
            const rows = collectInstallmentRowsFromDom();
            const total = rows.reduce(function(sum, row) { return sum + Number(row.amount || 0); }, 0);
            const feeTotal = Math.round(Number(installmentSelectedFee.amount || 0));
            const diff = total - feeTotal;
            $('#installmentPreviewTotal').text(moneyInt(total));
            $('#installmentPreviewTotalLabel').text('TZS ' + moneyInt(total));
            if (feeTotal <= 0) {
                $('#installmentFeeTotal').text('TZS ' + moneyInt(total) + ' (from installments)');
            }
            const $hint = $('#installmentTotalHint');
            if (feeTotal <= 0) {
                $hint.removeClass('text-danger').addClass('text-muted')
                    .text(total > 0
                        ? 'Fee amount was not set. Saving will use this installment total as the fee total.'
                        : 'Enter installment amounts. They will become the fee total on save.');
            } else if (diff === 0) {
                $hint.removeClass('text-danger').addClass('text-muted').text('Installment total matches the fee total.');
            } else if (diff > 0) {
                $hint.removeClass('text-muted').addClass('text-danger').text('Installments exceed fee total by TZS ' + moneyInt(diff) + '.');
            } else {
                $hint.removeClass('text-muted').addClass('text-danger').text('Installments are short of fee total by TZS ' + moneyInt(Math.abs(diff)) + '.');
            }
        }

        function renderInstallmentPreview() {
            if (!installmentSelectedFee) return;
            if (!installmentRows.length) {
                const type = $('#installmentTypeSelect').val();
                installmentRows = buildDefaultInstallmentRows(type, defaultInstallmentCount(type));
            }
            let html = '';
            installmentRows.forEach(function(row, idx) {
                html += '<tr data-index="' + idx + '"' + (row.termID ? ' data-term-id="' + row.termID + '"' : '') + '>' +
                    '<td class="inst-index">' + (idx + 1) + '</td>' +
                    '<td><input type="text" class="form-control form-control-sm inst-name" value="' + safeText(row.installment_name) + '" maxlength="100"></td>' +
                    '<td><input type="text" inputmode="numeric" class="form-control form-control-sm inst-amount" value="' + Math.round(Number(row.amount || 0)) + '"></td>' +
                    datePickerCell('inst-start', row.start_date) +
                    datePickerCell('inst-end', row.end_date) +
                    '<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-installment-row" title="Remove"' +
                    (installmentRows.length <= 1 ? ' disabled' : '') + '><i class="bi bi-trash"></i></button></td>' +
                    '</tr>';
            });
            $('#installmentPreviewBody').html(html);
            updateInstallmentTotalHint();
        }

        function redistributeInstallmentAmounts(syncFromDom) {
            if (syncFromDom !== false) {
                collectInstallmentRowsFromDom();
            }
            const feeTotal = Math.round(Number(installmentSelectedFee?.amount || 0));
            // If fee amount was left blank, keep manually entered installment amounts.
            if (feeTotal > 0) {
                const amounts = splitFeeAmounts(Math.max(1, installmentRows.length));
                installmentRows = installmentRows.map(function(row, idx) {
                    return Object.assign({}, row, { amount: amounts[idx] || 0 });
                });
            }
            renderInstallmentPreview();
        }

        function resetInstallmentFeeUi() {
            installmentSelectedFee = null;
            installmentFeeGroups = [];
            installmentRows = [];
            installmentTerms = [];
            installmentRouteFees = {};
            installmentIsTransport = false;
            $('#installmentRouteWrap').hide();
            $('#installmentRouteSelect').val('');
            $('#installmentConfiguration').hide();
            $('#saveInstallmentScheduleBtn').prop('disabled', true);
            $('#installmentFeeSelect').prop('disabled', true).html('<option value="">Select class first...</option>');
            $('#installmentHelpText').text('Installments are saved for the academic year selected in the header. Edit names and amounts, add more terms, and optionally set from/to dates.');
        }

        function transportUsesRouteAmounts() {
            // Named service fees (e.g. Transport test = 100,000) keep their own total.
            // Only blank/zero transport fees are filled from the Transport route matrix.
            const base = Number((installmentSelectedFee && installmentSelectedFee.baseAmount != null)
                ? installmentSelectedFee.baseAmount
                : ((installmentSelectedFee && installmentSelectedFee.amount != null) ? installmentSelectedFee.amount : 0));
            return installmentIsTransport && Math.round(base) <= 0;
        }

        function buildTransportRowsForFeeAmount() {
            const feeAmount = Math.round(Number((installmentSelectedFee && installmentSelectedFee.baseAmount != null)
                ? installmentSelectedFee.baseAmount
                : ((installmentSelectedFee && installmentSelectedFee.amount != null) ? installmentSelectedFee.amount : 0)));
            installmentSelectedFee.amount = feeAmount;
            if (installmentTerms.length) {
                const split = splitFeeAmounts(installmentTerms.length);
                return installmentTerms.map(function(term, idx) {
                    return {
                        installment_name: term.term_name || ('Term ' + (term.term_number || (idx + 1))),
                        amount: split[idx] || 0,
                        start_date: term.start_date ? String(term.start_date).slice(0, 10) : '',
                        end_date: term.end_date ? String(term.end_date).slice(0, 10) : '',
                        termID: term.termID || null
                    };
                });
            }
            return buildDefaultInstallmentRows('Term', defaultInstallmentCount('Term'));
        }

        function applyTransportRouteStructure(savedInstallments) {
            if (!installmentSelectedFee || !installmentIsTransport) return;

            const routeID = $('#installmentRouteSelect').val();
            if (!routeID) {
                $('#installmentConfiguration').hide();
                $('#saveInstallmentScheduleBtn').prop('disabled', true);
                return;
            }

            const usesRouteAmounts = transportUsesRouteAmounts();
            const routeRows = installmentRouteFees[routeID] || [];
            const amountsByTermId = {};
            if (usesRouteAmounts) {
                routeRows.forEach(function(row) {
                    if (row.termID) amountsByTermId[String(row.termID)] = row.amount;
                });
            }

            installmentSkipTypeChange = true;
            $('#installmentTypeSelect').val('Term');

            if (savedInstallments && savedInstallments.length) {
                const savedType = savedInstallments[0].installment_type;
                if (['Quarter', 'Term', 'Month'].includes(savedType)) {
                    $('#installmentTypeSelect').val(savedType);
                }
                installmentRows = mapSavedInstallments(savedInstallments);
                if (!usesRouteAmounts) {
                    installmentSelectedFee.amount = Math.round(Number(installmentSelectedFee.baseAmount || 0));
                } else {
                    installmentSelectedFee.amount = installmentRows.reduce(function(sum, row) {
                        return sum + Math.round(Number(row.amount || 0));
                    }, 0);
                }
            } else if (usesRouteAmounts) {
                if (installmentTerms.length) {
                    installmentRows = buildRowsFromTerms(installmentTerms, amountsByTermId);
                } else if (routeRows.length) {
                    installmentRows = mapSavedInstallments(routeRows);
                } else {
                    installmentRows = buildDefaultInstallmentRows('Term', defaultInstallmentCount('Term'));
                }
                installmentSelectedFee.amount = installmentRows.reduce(function(sum, row) {
                    return sum + Math.round(Number(row.amount || 0));
                }, 0);
            } else {
                installmentRows = buildTransportRowsForFeeAmount();
            }

            $('#installmentFeeTotal').text(
                Math.round(Number(installmentSelectedFee.amount || 0)) > 0
                    ? ('TZS ' + moneyInt(installmentSelectedFee.amount))
                    : 'TZS 0 (set per term below)'
            );
            $('#installmentRouteHint').text(usesRouteAmounts
                ? 'Amounts come from the Transport route matrix for the selected route.'
                : 'Configure installments for this route. Fee total stays TZS ' + moneyInt(installmentSelectedFee.baseAmount || installmentSelectedFee.amount || 0) + '.');
            renderInstallmentPreview();
            $('#installmentConfiguration').fadeIn();
            $('#saveInstallmentScheduleBtn').prop('disabled', false);
            installmentSkipTypeChange = false;
        }

        function loadTransportRouteInstallments() {
            if (!installmentSelectedFee || !installmentIsTransport) return;
            const routeID = $('#installmentRouteSelect').val();
            if (!routeID) {
                $('#installmentConfiguration').hide();
                $('#saveInstallmentScheduleBtn').prop('disabled', true);
                return;
            }

            showOverlay('Loading route installments...');
            $.get('{{ url("fees/installments") }}/' + installmentSelectedFee.feeID, {
                transport_route_id: routeID
            }).done(function(res) {
                installmentTerms = res.terms || installmentTerms || [];
                installmentRouteFees = res.route_fees || installmentRouteFees || {};
                applyTransportRouteStructure(res.installments || []);
            }).fail(function(xhr) {
                bankAccountError(xhr.responseJSON?.message || 'Failed to load route installments.');
                applyTransportRouteStructure([]);
            }).always(hideOverlay);
        }

        function buildFeeGroupsFromClassFees(results) {
            const classCount = results.length;
            const byName = {};
            results.forEach(function(res) {
                (res.fees || []).forEach(function(fee) {
                    const name = String(fee.fee_name || '').trim();
                    if (!name) return;
                    if (!byName[name]) byName[name] = [];
                    byName[name].push(fee);
                });
            });

            return Object.keys(byName).sort().map(function(name) {
                const fees = byName[name];
                const classIDs = Array.from(new Set(fees.map(function(f) { return String(f.classID); })));
                const inAllClasses = classIDs.length === classCount;
                const amounts = fees.map(function(f) { return Math.round(Number(f.amount || 0)); });
                const amount = amounts[0] || 0;
                const sameAmount = amounts.every(function(a) { return a === amount; });
                const isTransport = fees.some(function(f) { return !!f.is_transport; });
                return {
                    fee_name: name,
                    fees: fees,
                    feeIDs: fees.map(function(f) { return f.feeID; }),
                    amount: amount,
                    sameAmount: sameAmount || isTransport,
                    inAllClasses: inAllClasses,
                    account_mode: fees[0].account_mode || 'single',
                    is_transport: isTransport
                };
            }).filter(function(group) {
                return group.inAllClasses;
            });
        }

        function loadInstallmentFeesForSelectedClasses() {
            const classIDs = getSelectedInstallmentClassIDs();
            resetInstallmentFeeUi();
            if (!classIDs.length) return;

            showOverlay('Loading class fees...');
            Promise.all(classIDs.map(function(classID) {
                return $.get('{{ url("get_class_fees") }}/' + classID);
            })).then(function(results) {
                installmentFeeGroups = buildFeeGroupsFromClassFees(results);
                let html = '<option value="">Select fee...</option>';
                installmentFeeGroups.forEach(function(group, idx) {
                    const mode = group.account_mode === 'multi' ? 'Multi' : 'Single';
                    const kind = group.is_transport ? 'Transport' : mode;
                    let amountLabel;
                    if (group.is_transport && Math.round(Number(group.amount || 0)) <= 0) {
                        amountLabel = 'set by route';
                    } else if (group.sameAmount || group.is_transport) {
                        amountLabel = 'TZS ' + moneyInt(group.amount);
                    } else {
                        amountLabel = 'mixed amounts';
                    }
                    html += '<option value="' + idx + '">' + safeText(group.fee_name) +
                        ', ' + amountLabel + ' (' + kind + ')</option>';
                });
                if (!installmentFeeGroups.length) {
                    html = '<option value="">No common fees in selected classes...</option>';
                }
                $('#installmentFeeSelect').html(html).prop('disabled', !installmentFeeGroups.length);
            }).catch(function(xhr) {
                bankAccountError(xhr?.responseJSON?.message || 'Failed to load fees.');
            }).finally(hideOverlay);
        }

        $(document).on('click', '#openInstallmentManagerBtn', function(e) {
            e.preventDefault();
            installmentSelectedFee = null;
            installmentRows = [];
            installmentFeeGroups = [];
            $('#installmentClassSelect').val('');
            resetInstallmentFeeUi();
            $('#installmentManagerModal').modal('show');
        });

        $('#installmentClassSelect').on('change', function() {
            loadInstallmentFeesForSelectedClasses();
        });

        $('#installmentFeeSelect').on('change', function() {
            const idx = $(this).val();
            installmentSelectedFee = null;
            installmentRows = [];
            installmentIsTransport = false;
            $('#installmentRouteWrap').hide();
            $('#installmentRouteSelect').val('');
            $('#installmentConfiguration').hide();
            $('#saveInstallmentScheduleBtn').prop('disabled', true);
            if (idx === '' || idx == null) return;

            const group = installmentFeeGroups[Number(idx)];
            if (!group || !group.fees.length) return;
            if (!group.is_transport && !group.sameAmount) {
                bankAccountError('Selected fee has different amounts across classes. Use matching fee amounts, or select one class.');
                $(this).val('');
                return;
            }

            const templateFee = group.fees[0];
            showOverlay('Loading installment schedule...');
            $.get('{{ url("fees/installments") }}/' + templateFee.feeID)
                .done(function(res) {
                    installmentIsTransport = !!(res.is_transport || group.is_transport || res.fee?.is_transport);
                    installmentTerms = res.terms || [];
                    installmentRouteFees = res.route_fees || {};
                    const feeAmount = Math.round(Number(group.amount || 0));
                    installmentSelectedFee = {
                        feeID: templateFee.feeID,
                        fee_name: group.fee_name,
                        amount: feeAmount,
                        baseAmount: feeAmount,
                        account_mode: group.account_mode,
                        feeIDs: group.feeIDs,
                        classIDs: group.fees.map(function(f) { return f.classID; }),
                        is_transport: installmentIsTransport
                    };

                    if (installmentIsTransport) {
                        if (res.routes && res.routes.length) {
                            let routeHtml = '<option value="">Select route...</option>';
                            res.routes.forEach(function(route) {
                                routeHtml += '<option value="' + route.id + '">' + safeText(route.name) +
                                    (route.code ? (' (' + safeText(route.code) + ')') : '') + '</option>';
                            });
                            $('#installmentRouteSelect').html(routeHtml);
                        }
                        $('#installmentHelpText').text(feeAmount > 0
                            ? 'Choose a transport route, then configure installments for that route. Fee total stays TZS ' + moneyInt(feeAmount) + '.'
                            : 'This transport fee has no fixed amount. Choose a route to load its term fee structure.');
                        $('#installmentRouteWrap').show();
                        $('#installmentConfiguration').hide();
                        $('#saveInstallmentScheduleBtn').prop('disabled', true);
                        $('#installmentFeeTotal').text(feeAmount > 0
                            ? ('TZS ' + moneyInt(feeAmount))
                            : 'TZS 0 (set by route)');
                        return;
                    }

                    $('#installmentHelpText').text('Installments are saved for the academic year selected in the header. Edit names and amounts, add more terms, and optionally set from/to dates.');
                    $('#installmentRouteWrap').hide();
                    $('#installmentRouteSelect').val('');
                    $('#installmentFeeTotal').text('TZS ' + moneyInt(feeAmount));
                    installmentSkipTypeChange = true;
                    if (res.installments && res.installments.length) {
                        const savedType = res.installments[0].installment_type;
                        if (['Quarter', 'Term', 'Month'].includes(savedType)) {
                            $('#installmentTypeSelect').val(savedType);
                        }
                        installmentRows = mapSavedInstallments(res.installments);
                    } else {
                        const type = $('#installmentTypeSelect').val();
                        installmentRows = buildDefaultInstallmentRows(type, defaultInstallmentCount(type));
                    }
                    renderInstallmentPreview();
                    $('#installmentConfiguration').fadeIn();
                    $('#saveInstallmentScheduleBtn').prop('disabled', false);
                    installmentSkipTypeChange = false;
                })
                .fail(function(xhr) {
                    bankAccountError(xhr.responseJSON?.message || 'Failed to load installments.');
                })
                .always(hideOverlay);
        });

        $('#installmentRouteSelect').on('change', function() {
            loadTransportRouteInstallments();
        });

        $('#installmentTypeSelect').on('change', function() {
            if (!installmentSelectedFee || installmentSkipTypeChange) return;
            if (installmentIsTransport && !$('#installmentRouteSelect').val()) {
                bankAccountError('Select a transport route first.');
                return;
            }
            if (transportUsesRouteAmounts() && installmentTerms.length && $(this).val() === 'Term') {
                applyTransportRouteStructure([]);
                return;
            }
            const type = $(this).val();
            if (installmentIsTransport && !transportUsesRouteAmounts() && type === 'Term' && installmentTerms.length) {
                installmentRows = buildTransportRowsForFeeAmount();
                renderInstallmentPreview();
                return;
            }
            installmentRows = buildDefaultInstallmentRows(type, defaultInstallmentCount(type));
            renderInstallmentPreview();
        });

        $('#resetInstallmentRowsBtn').on('click', function() {
            if (!installmentSelectedFee) return;
            if (installmentIsTransport) {
                if (!$('#installmentRouteSelect').val()) {
                    bankAccountError('Select a transport route first.');
                    return;
                }
                applyTransportRouteStructure([]);
                return;
            }
            const type = $('#installmentTypeSelect').val();
            installmentRows = buildDefaultInstallmentRows(type, defaultInstallmentCount(type));
            renderInstallmentPreview();
        });

        $(document).on('click', '#addInstallmentRowBtn', function(e) {
            e.preventDefault();
            if (!installmentSelectedFee) return;
            collectInstallmentRowsFromDom();
            const type = $('#installmentTypeSelect').val();
            const next = installmentRows.length + 1;
            installmentRows.push({
                installment_name: defaultInstallmentName(type, next),
                amount: 0,
                start_date: '',
                end_date: '',
                termID: null
            });
            redistributeInstallmentAmounts(false);
        });

        $(document).on('click', '.remove-installment-row', function(e) {
            e.preventDefault();
            if (!installmentSelectedFee) return;
            collectInstallmentRowsFromDom();
            if (installmentRows.length <= 1) return;
            const index = Number($(this).closest('tr').data('index'));
            installmentRows.splice(index, 1);
            redistributeInstallmentAmounts(false);
        });

        $(document).on('click', '#installmentPreviewBody .inst-date-btn', function(e) {
            e.preventDefault();
            const input = $(this).find('input[type="date"]')[0];
            if (!input) return;
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        });

        $(document).on('change', '#installmentPreviewBody .inst-start, #installmentPreviewBody .inst-end', function() {
            const $btn = $(this).closest('.inst-date-btn');
            const value = $(this).val();
            $btn.toggleClass('has-value', !!value);
            $btn.attr('title', value ? formatDateLabel(value) : 'Pick date');
            updateInstallmentTotalHint();
        });

        $(document).on('input', '#installmentPreviewBody .inst-amount', function() {
            const cleaned = String($(this).val() || '').replace(/[^\d]/g, '');
            if ($(this).val() !== cleaned) {
                $(this).val(cleaned);
            }
            updateInstallmentTotalHint();
        });

        $(document).on('input change', '#installmentPreviewBody .inst-name', function() {
            updateInstallmentTotalHint();
        });

        $('#saveInstallmentScheduleBtn').on('click', function() {
            if (!installmentSelectedFee) return;
            const usesRouteAmounts = transportUsesRouteAmounts();
            const transportRouteId = installmentIsTransport ? $('#installmentRouteSelect').val() : '';
            if (installmentIsTransport && !transportRouteId) {
                bankAccountError('Select a transport route first.');
                return;
            }
            const rows = collectInstallmentRowsFromDom();
            if (!rows.length) {
                bankAccountError('Add at least one installment.');
                return;
            }
            for (let i = 0; i < rows.length; i++) {
                if (!rows[i].installment_name) {
                    bankAccountError('Installment #' + (i + 1) + ' needs a name.');
                    return;
                }
                if (Number(rows[i].amount) < 0) {
                    bankAccountError('Installment #' + (i + 1) + ' amount cannot be negative.');
                    return;
                }
                if (rows[i].start_date && rows[i].end_date && rows[i].start_date > rows[i].end_date) {
                    bankAccountError('Installment #' + (i + 1) + ': From date cannot be after To date.');
                    return;
                }
            }
            let total = rows.reduce(function(sum, row) { return sum + Number(row.amount || 0); }, 0);
            const feeTotal = usesRouteAmounts
                ? Math.round(Number(installmentSelectedFee.amount || 0))
                : Math.round(Number(
                    (installmentSelectedFee.baseAmount != null)
                        ? installmentSelectedFee.baseAmount
                        : (installmentSelectedFee.amount || 0)
                ));
            if (!usesRouteAmounts) {
                installmentSelectedFee.amount = feeTotal;
            }
            if (usesRouteAmounts || feeTotal <= 0) {
                if (total <= 0) {
                    bankAccountError('Enter installment amounts to set the fee total.');
                    return;
                }
            } else if (total !== feeTotal) {
                // Auto-balance the last installment so the schedule always matches the fee total.
                const last = rows[rows.length - 1];
                const adjusted = Math.max(0, Number(last.amount || 0) + (feeTotal - total));
                last.amount = adjusted;
                total = rows.reduce(function(sum, row) { return sum + Number(row.amount || 0); }, 0);
                installmentRows = rows;
                renderInstallmentPreview();
                if (total !== feeTotal) {
                    bankAccountError('Installment total (TZS ' + moneyInt(total) + ') must equal fee total (TZS ' + moneyInt(feeTotal) + ').');
                    return;
                }
            }

            const $button = $(this);
            const original = $button.html();
            $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
            showOverlay(installmentIsTransport ? 'Saving route fee structure...' : 'Saving installment schedule...');
            const payload = {
                _token: '{{ csrf_token() }}',
                classIDs: installmentSelectedFee.classIDs || getSelectedInstallmentClassIDs(),
                feeIDs: installmentSelectedFee.feeIDs || [installmentSelectedFee.feeID],
                feeID: installmentSelectedFee.feeID,
                classID: (installmentSelectedFee.classIDs || getSelectedInstallmentClassIDs())[0],
                installment_type: $('#installmentTypeSelect').val(),
                installments: rows,
                sync_route_structure: installmentIsTransport ? 1 : 0
            };
            if (transportRouteId) {
                payload.transport_route_id = transportRouteId;
            }
            $.ajax({
                url: '{{ route("fees.installments.store") }}',
                method: 'POST',
                data: payload
            }).done(function(res) {
                const wasRouteStructure = installmentIsTransport;
                $('#installmentManagerModal').modal('hide');
                installmentSelectedFee = null;
                installmentRows = [];
                installmentFeeGroups = [];
                $('#installmentClassSelect').val('');
                resetInstallmentFeeUi();
                Swal.fire({
                    icon: 'success',
                    title: wasRouteStructure ? 'Route Fee Structure Saved' : 'Installments Saved',
                    text: res.message,
                    confirmButtonColor: '#940000',
                    heightAuto: false,
                    didOpen: function() {
                        const container = document.querySelector('.swal2-container');
                        if (container) container.style.zIndex = '20050';
                    }
                }).then(function() {
                    if (wasTransport) location.reload();
                });
            }).fail(function(xhr) {
                bankAccountError(xhr.responseJSON?.message || 'Failed to save installments.');
            }).always(function() {
                hideOverlay();
                $button.prop('disabled', false).html(original);
            });
        });

        // ── Deadline Manager ──────────────────────────────────────────────
        let deadlineFeesCache = [];
        let deadlineDataCache = [];
        let deadlineAcademicYear = null;
        let deadlineRowCounter = 0;

        function deadlineFeeOptions(selected) {
            let html = '<option value="">Select fee...</option>';
            deadlineFeesCache.forEach(function(fee) {
                html += '<option value="' + fee.feeID + '"' +
                    (String(selected) === String(fee.feeID) ? ' selected' : '') + '>' +
                    safeText(fee.fee_name) + ', TZS ' + money(fee.amount) + '</option>';
            });
            return html;
        }

        function createDeadlineRow(data) {
            deadlineRowCounter++;
            const type = data?.deadline_type || 'date';
            const amountType = data?.amount_type || 'fixed';
            const startDate = data?.start_date ? String(data.start_date).slice(0, 10) : '';
            const endDate = data?.end_date ? String(data.end_date).slice(0, 10) : '';
            const startDateParts = startDate ? startDate.split('-') : [];
            const endDateParts = endDate ? endDate.split('-') : [];
            const dateStartMonth = startDateParts.length === 3 ? Number(startDateParts[1]) : '';
            const dateStartDay = startDateParts.length === 3 ? Number(startDateParts[2]) : '';
            const dateEndMonth = endDateParts.length === 3 ? Number(endDateParts[1]) : '';
            const dateEndDay = endDateParts.length === 3 ? Number(endDateParts[2]) : '';
            const months = [
                [1, 'January'], [2, 'February'], [3, 'March'], [4, 'April'],
                [5, 'May'], [6, 'June'], [7, 'July'], [8, 'August'],
                [9, 'September'], [10, 'October'], [11, 'November'], [12, 'December']
            ];
            const monthOptions = function(selected) {
                return '<option value="">Select month...</option>' + months.map(function(month) {
                    return '<option value="' + month[0] + '"' +
                        (String(selected || '') === String(month[0]) ? ' selected' : '') + '>' +
                        month[1] + '</option>';
                }).join('');
            };
            const dayOptions = function(selected) {
                let html = '<option value="">Day...</option>';
                for (let day = 1; day <= 31; day++) {
                    html += '<option value="' + day + '"' +
                        (String(selected || '') === String(day) ? ' selected' : '') + '>' + day + '</option>';
                }
                return html;
            };
            const isPercent = amountType === 'percent';
            return `<div class="deadline-row card mb-3 border-primary-custom" data-row="${deadlineRowCounter}">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <strong><i class="bi bi-clock"></i> Deadline #${deadlineRowCounter}</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-deadline-row"><i class="bi bi-trash"></i></button>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small">Deadline Type *</label>
                            <select class="form-select deadline-type">
                                <option value="date" ${type === 'date' ? 'selected' : ''}>Date Range</option>
                                <option value="month" ${type === 'month' ? 'selected' : ''}>Month Range</option>
                            </select>
                        </div>
                        <div class="col-md-5 deadline-date-inputs" style="display:${type === 'date' ? 'block' : 'none'};">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">From (Month / Day) *</label>
                                    <div class="d-flex gap-1">
                                        <select class="form-select deadline-date-start-month">${monthOptions(dateStartMonth)}</select>
                                        <select class="form-select deadline-start-day">${dayOptions(dateStartDay)}</select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Until (Month / Day) *</label>
                                    <div class="d-flex gap-1">
                                        <select class="form-select deadline-date-end-month">${monthOptions(dateEndMonth)}</select>
                                        <select class="form-select deadline-end-day">${dayOptions(dateEndDay)}</select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 deadline-month-inputs" style="display:${type === 'month' ? 'block' : 'none'};">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">From Month *</label>
                                    <select class="form-select deadline-start-month">${monthOptions(data?.start_month)}</select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Until Month *</label>
                                    <select class="form-select deadline-end-month">${monthOptions(data?.end_month)}</select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">Amount Type *</label>
                            <select class="form-select deadline-amount-type">
                                <option value="fixed" ${!isPercent ? 'selected' : ''}>Fixed (TZS)</option>
                                <option value="percent" ${isPercent ? 'selected' : ''}>Percent (%)</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small deadline-amount-label">${isPercent ? 'Period % *' : 'Amount (TZS) *'}</label>
                            <div class="input-group">
                                <input type="number" class="form-control deadline-amount"
                                    min="0.01" step="0.01" max="${isPercent ? '100' : ''}"
                                    value="${data?.amount || ''}">
                                <span class="input-group-text deadline-amount-suffix">${isPercent ? '%' : 'TZS'}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        $(document).on('click', '#openDeadlineManagerBtn', function(e) {
            e.preventDefault();
            deadlineFeesCache = [];
            deadlineDataCache = [];
            deadlineAcademicYear = null;
            deadlineRowCounter = 0;
            $('#deadlineClassSelect').val('');
            $('#deadlineFeeSelect').prop('disabled', true).html('<option value="">Select class first...</option>');
            $('#registeredDeadlineClassSelect').val('');
            $('#registeredDeadlineFeeSelect').prop('disabled', true).html('<option value="">Select class first...</option>');
            $('#registeredDeadlineBody').html('<tr><td colspan="4" class="text-center text-muted py-4">Select class and fee.</td></tr>');
            $('#registerDeadlineTab').tab('show');
            $('#deadlineRowsContainer').empty();
            $('#deadlineRealtimeValidation').hide().text('');
            $('#deadlineAcademicYearInfo').empty();
            $('#deadlineEmptyState').show().text('Select a class and fee to register deadlines.');
            $('#addDeadlineRowBtn,#saveDeadlinesBtn').prop('disabled', true);
            $('#deadlineManagerModal').modal('show');
        });

        $('#deadlineClassSelect').on('change', function() {
            const classID = $(this).val();
            deadlineFeesCache = [];
            deadlineDataCache = [];
            deadlineAcademicYear = null;
            deadlineRowCounter = 0;
            $('#deadlineRowsContainer').empty();
            $('#deadlineRealtimeValidation').hide().text('');
            $('#deadlineFeeSelect').prop('disabled', true).html('<option value="">Select class first...</option>');
            $('#addDeadlineRowBtn,#saveDeadlinesBtn').prop('disabled', true);
            if (!classID) {
                $('#deadlineEmptyState').show().text('Select a class and fee to register deadlines.');
                return;
            }

            showOverlay('Loading fees and deadlines...');
            Promise.all([
                $.get('{{ url("get_class_fees") }}/' + classID),
                $.get('{{ url("fees/deadlines/class") }}/' + classID)
            ]).then(function(results) {
                deadlineFeesCache = results[0].fees || [];
                deadlineDataCache = results[1].deadlines || [];
                deadlineAcademicYear = results[1].academic_year || null;
                $('#deadlineAcademicYearInfo').text(deadlineAcademicYear
                    ? 'Academic Year: ' + (deadlineAcademicYear.year_name || '') + ' (' + deadlineAcademicYear.start_date + ' to ' + deadlineAcademicYear.end_date + ')'
                    : '');
                if (!deadlineFeesCache.length) {
                    $('#deadlineEmptyState').show().text('No active fees found for this class.');
                    return;
                }
                $('#deadlineFeeSelect').html(deadlineFeeOptions()).prop('disabled', false);
                $('#deadlineEmptyState').show().text('Select a fee to register its deadlines.');
            }).catch(function(xhr) {
                bankAccountError(xhr.responseJSON?.message || 'Failed to load deadlines.');
                $('#deadlineEmptyState').show().text('Failed to load deadlines.');
            }).finally(hideOverlay);
        });

        $('#deadlineFeeSelect').on('change', function() {
            const feeID = $(this).val();
            deadlineRowCounter = 0;
            $('#deadlineRowsContainer').empty();
            $('#addDeadlineRowBtn,#saveDeadlinesBtn').prop('disabled', !feeID);
            if (!feeID) {
                $('#deadlineEmptyState').show().text('Select a fee to register its deadlines.');
                return;
            }
            const selected = deadlineDataCache.filter(row => String(row.feeID) === String(feeID));
            if (selected.length) {
                selected.forEach(row => $('#deadlineRowsContainer').append(createDeadlineRow(row)));
            } else {
                $('#deadlineRowsContainer').append(createDeadlineRow({}));
            }
            $('#deadlineEmptyState').hide();
            validateDeadlineRangesRealtime();
        });

        $('#addDeadlineRowBtn').on('click', function() {
            $('#deadlineRowsContainer').append(createDeadlineRow({}));
            validateDeadlineRangesRealtime();
        });

        $(document).on('click', '.remove-deadline-row', function() {
            $(this).closest('.deadline-row').remove();
            validateDeadlineRangesRealtime();
        });

        $(document).on('change', '.deadline-type', function() {
            const $row = $(this).closest('.deadline-row');
            const monthType = $(this).val() === 'month';
            $row.find('.deadline-date-inputs').toggle(!monthType);
            $row.find('.deadline-month-inputs').toggle(monthType);
            validateDeadlineRangesRealtime();
        });

        $(document).on('change', '.deadline-amount-type', function() {
            const $row = $(this).closest('.deadline-row');
            const isPercent = $(this).val() === 'percent';
            $row.find('.deadline-amount-label').text(isPercent ? 'Period % *' : 'Amount (TZS) *');
            $row.find('.deadline-amount-suffix').text(isPercent ? '%' : 'TZS');
            $row.find('.deadline-amount').attr('max', isPercent ? '100' : null);
            validateDeadlineRangesRealtime();
        });

        $(document).on(
            'change input',
            '.deadline-date-start-month,.deadline-start-day,.deadline-date-end-month,.deadline-end-day,' +
            '.deadline-start-month,.deadline-end-month,.deadline-amount,.deadline-amount-type',
            validateDeadlineRangesRealtime
        );

        function resolveDeadlineMonths(startMonth, endMonth) {
            if (!deadlineAcademicYear?.start_date || !deadlineAcademicYear?.end_date) return null;
            const yearStart = new Date(deadlineAcademicYear.start_date + 'T00:00:00');
            const yearEnd = new Date(deadlineAcademicYear.end_date + 'T00:00:00');
            let cursor = new Date(yearStart.getFullYear(), yearStart.getMonth(), 1);
            let start = null;
            let end = null;
            while (cursor <= yearEnd) {
                const month = cursor.getMonth() + 1;
                if (!start && month === Number(startMonth)) {
                    start = new Date(Math.max(cursor.getTime(), yearStart.getTime()));
                }
                if (start && month === Number(endMonth)) {
                    const monthEnd = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 0);
                    end = new Date(Math.min(monthEnd.getTime(), yearEnd.getTime()));
                    if (end >= start) break;
                }
                cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
            }
            if (!start || !end || end < start) return null;
            const format = date => {
                const y = date.getFullYear();
                const m = String(date.getMonth() + 1).padStart(2, '0');
                const d = String(date.getDate()).padStart(2, '0');
                return y + '-' + m + '-' + d;
            };
            return { start_date: format(start), end_date: format(end) };
        }

        function resolveDeadlineDateParts(startMonth, startDay, endMonth, endDay) {
            if (!deadlineAcademicYear?.start_date || !deadlineAcademicYear?.end_date) return null;
            const yearStart = new Date(deadlineAcademicYear.start_date + 'T00:00:00');
            const yearEnd = new Date(deadlineAcademicYear.end_date + 'T00:00:00');
            let cursor = new Date(yearStart.getFullYear(), yearStart.getMonth(), 1);
            let start = null;
            let end = null;

            while (cursor <= yearEnd) {
                const month = cursor.getMonth() + 1;
                if (!start && month === Number(startMonth)) {
                    const candidate = new Date(cursor.getFullYear(), cursor.getMonth(), Number(startDay));
                    if (
                        candidate.getMonth() === cursor.getMonth()
                        && candidate >= yearStart
                        && candidate <= yearEnd
                    ) {
                        start = candidate;
                    }
                }
                if (start && month === Number(endMonth)) {
                    const candidate = new Date(cursor.getFullYear(), cursor.getMonth(), Number(endDay));
                    if (
                        candidate.getMonth() === cursor.getMonth()
                        && candidate >= start
                        && candidate <= yearEnd
                    ) {
                        end = candidate;
                        break;
                    }
                }
                cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
            }

            if (!start || !end) return null;
            const format = date => {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return year + '-' + month + '-' + day;
            };
            return { start_date: format(start), end_date: format(end) };
        }

        function validateDeadlineRangesRealtime() {
            const ranges = [];
            let message = '';
            $('.deadline-row').removeClass('border-danger');
            const selectedFee = deadlineFeesCache.find(item => String(item.feeID) === String($('#deadlineFeeSelect').val()));
            const feeTotal = Number(selectedFee?.amount || 0);

            let fixedTotal = 0;
            let percentTotal = 0;
            let percentRowCount = 0;
            $('.deadline-row').each(function(index) {
                const $row = $(this);
                const type = $row.find('.deadline-type').val();
                const amountType = $row.find('.deadline-amount-type').val() || 'fixed';
                const amount = Number($row.find('.deadline-amount').val() || 0);

                if (amount > 0) {
                    if (amountType === 'percent') {
                        percentRowCount++;
                        if (amount > 100) {
                            $row.addClass('border-danger');
                            message = 'Percent on Deadline #' + (index + 1) + ' cannot exceed 100%.';
                            return false;
                        }
                        percentTotal += amount;
                        if (percentTotal > 100) {
                            $row.addClass('border-danger');
                            message = 'Total percent deadlines cannot exceed 100% (now ' +
                                percentTotal.toFixed(2) + '%). Example: 70% then 30%, not 70% then 40%.';
                            return false;
                        }
                    } else {
                        fixedTotal += amount;
                        if (feeTotal > 0 && fixedTotal > feeTotal) {
                            $row.addClass('border-danger');
                            message = 'Total fixed deadline amounts (TZS ' + money(fixedTotal) +
                                ') exceed the fee total (TZS ' + money(feeTotal) +
                                '). Reduce the amount on Deadline #' + (index + 1) + '.';
                            return false;
                        }
                    }
                }

                let range = null;
                if (type === 'month') {
                    const startMonth = $row.find('.deadline-start-month').val();
                    const endMonth = $row.find('.deadline-end-month').val();
                    if (!startMonth || !endMonth) return;
                    range = resolveDeadlineMonths(startMonth, endMonth);
                } else {
                    const startMonth = $row.find('.deadline-date-start-month').val();
                    const startDay = $row.find('.deadline-start-day').val();
                    const endMonth = $row.find('.deadline-date-end-month').val();
                    const endDay = $row.find('.deadline-end-day').val();
                    if (!startMonth || !startDay || !endMonth || !endDay) return;
                    range = resolveDeadlineDateParts(startMonth, startDay, endMonth, endDay);
                }

                if (!range) {
                    $row.addClass('border-danger');
                    message = 'Deadline #' + (index + 1) +
                        ' has an invalid range for the selected academic year. The Until value must be after the From value.';
                    return false;
                }
                ranges.push({
                    row: $row,
                    number: index + 1,
                    start: range.start_date,
                    end: range.end_date,
                    amountType: amountType,
                    amount: amount
                });
            });

            if (!message) {
                ranges.sort((a, b) => a.start.localeCompare(b.start));
                for (let index = 1; index < ranges.length; index++) {
                    if (ranges[index].start <= ranges[index - 1].end) {
                        ranges[index - 1].row.addClass('border-danger');
                        ranges[index].row.addClass('border-danger');
                        message = 'Deadline #' + ranges[index].number + ' overlaps Deadline #' +
                            ranges[index - 1].number + '. The next range must start after ' +
                            ranges[index - 1].end + '; using the same ending date is not allowed.';
                        break;
                    }
                }
            }

            if (!message && percentRowCount > 0 && Math.abs(percentTotal - 100) > 0.009) {
                $('.deadline-row').each(function() {
                    if (($(this).find('.deadline-amount-type').val() || 'fixed') === 'percent') {
                        $(this).addClass('border-danger');
                    }
                });
                const remaining = (100 - percentTotal).toFixed(2);
                message = percentTotal < 100
                    ? ('Percent deadlines must total 100%. Current total: ' + percentTotal.toFixed(2) +
                        '%. Remaining to allocate: ' + remaining + '%.')
                    : ('Percent deadlines must total 100%. Current total: ' + percentTotal.toFixed(2) + '%.');
            }

            $('#deadlineRealtimeValidation').toggle(Boolean(message)).text(message);
            const feeSelected = Boolean($('#deadlineFeeSelect').val());
            $('#saveDeadlinesBtn').prop('disabled', !feeSelected || Boolean(message));
            return !message;
        }

        function collectAndValidateDeadlines() {
            const rows = [];
            let error = '';
            const feeID = $('#deadlineFeeSelect').val();
            const fee = deadlineFeesCache.find(item => String(item.feeID) === String(feeID));
            if (!feeID || !fee) return { error: 'Select a fee first.' };

            $('.deadline-row').each(function() {
                const type = $(this).find('.deadline-type').val();
                const amountType = $(this).find('.deadline-amount-type').val() || 'fixed';
                const startMonth = type === 'month'
                    ? $(this).find('.deadline-start-month').val()
                    : $(this).find('.deadline-date-start-month').val();
                const endMonth = type === 'month'
                    ? $(this).find('.deadline-end-month').val()
                    : $(this).find('.deadline-date-end-month').val();
                const startDay = $(this).find('.deadline-start-day').val();
                const endDay = $(this).find('.deadline-end-day').val();
                const amount = Number($(this).find('.deadline-amount').val());
                let start = '';
                let end = '';
                if (type === 'month') {
                    const range = resolveDeadlineMonths(startMonth, endMonth);
                    if (!startMonth || !endMonth || !range) {
                        error = 'Select a valid month range within the header academic year.';
                        return false;
                    }
                    start = range.start_date;
                    end = range.end_date;
                } else {
                    const range = resolveDeadlineDateParts(startMonth, startDay, endMonth, endDay);
                    if (!startMonth || !startDay || !endMonth || !endDay || !range) {
                        error = 'Select a valid From and Until month/day within the header academic year.';
                        return false;
                    }
                    start = range.start_date;
                    end = range.end_date;
                }
                if (!start || !end || !amount) {
                    error = 'Complete every deadline field.';
                    return false;
                }
                if (amountType === 'percent' && amount > 100) {
                    error = 'Percent deadlines cannot exceed 100%.';
                    return false;
                }
                if (end < start) {
                    error = 'Until Date cannot be earlier than From Date.';
                    return false;
                }
                rows.push({
                    deadline_type: type,
                    start_date: '',
                    end_date: '',
                    start_month: startMonth,
                    end_month: endMonth,
                    start_day: type === 'date' ? startDay : '',
                    end_day: type === 'date' ? endDay : '',
                    resolved_start: start,
                    resolved_end: end,
                    amount_type: amountType,
                    amount: amount
                });
            });
            if (error) return { error: error };
            if (rows.length === 0) {
                return { error: 'Add at least one deadline before saving.' };
            }

            const feeRows = rows.sort((a, b) => a.resolved_start.localeCompare(b.resolved_start));
            for (let i = 0; i < feeRows.length; i++) {
                if (i > 0 && feeRows[i].resolved_start <= feeRows[i - 1].resolved_end) {
                    return { error: 'Deadline ranges cannot overlap. The next deadline must begin after the previous Until value.' };
                }
            }
            let fixedTotal = 0;
            let percentTotal = 0;
            let hasPercent = false;
            for (let i = 0; i < feeRows.length; i++) {
                if (feeRows[i].amount_type === 'percent') {
                    hasPercent = true;
                    percentTotal += Number(feeRows[i].amount);
                } else {
                    fixedTotal += Number(feeRows[i].amount);
                }
            }
            if (percentTotal > 100) {
                return {
                    error: 'Total percent deadlines cannot exceed 100% (now ' +
                        percentTotal.toFixed(2) + '%). Use 70% then 30%, not 70% then 40%.'
                };
            }
            if (hasPercent && Math.abs(percentTotal - 100) > 0.009) {
                return {
                    error: 'Percent deadlines must total exactly 100%. Current total: ' +
                        percentTotal.toFixed(2) + '%. Remaining: ' + (100 - percentTotal).toFixed(2) + '%.'
                };
            }
            if (fixedTotal > Number(fee?.amount || 0)) {
                return {
                    error: 'Total fixed deadline amounts (TZS ' + money(fixedTotal) +
                        ') exceed the fee total (TZS ' + money(Number(fee?.amount || 0)) + ').'
                };
            }
            rows.forEach(row => {
                delete row.resolved_start;
                delete row.resolved_end;
            });
            return { rows: rows };
        }

        $('#saveDeadlinesBtn').on('click', function() {
            const result = collectAndValidateDeadlines();
            if (result.error) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Check Deadlines',
                    text: result.error,
                    confirmButtonColor: '#940000'
                });
                return;
            }
            const $button = $(this);
            const original = $button.html();
            $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
            showOverlay('Validating and saving deadlines...');
            $.ajax({
                url: '{{ route("fees.deadlines.store") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    classID: $('#deadlineClassSelect').val(),
                    feeID: $('#deadlineFeeSelect').val(),
                    deadlines: result.rows
                }
            }).done(function(res) {
                const selectedFeeID = String($('#deadlineFeeSelect').val());
                deadlineDataCache = deadlineDataCache
                    .filter(row => String(row.feeID) !== selectedFeeID)
                    .concat(res.deadlines || []);
                Swal.fire({
                    icon: 'success',
                    title: 'Deadlines Saved',
                    text: res.message,
                    confirmButtonColor: '#940000'
                });
            }).fail(function(xhr) {
                bankAccountError(xhr.responseJSON?.message || 'Failed to save deadlines.');
            }).always(function() {
                hideOverlay();
                $button.prop('disabled', false).html(original);
            });
        });

        function renderRegisteredDeadlines(feeID) {
            const rows = deadlineDataCache.filter(row => String(row.feeID) === String(feeID || ''));
            if (!feeID) {
                $('#registeredDeadlineBody').html('<tr><td colspan="4" class="text-center text-muted py-4">Select a fee.</td></tr>');
                return;
            }
            if (!rows.length) {
                $('#registeredDeadlineBody').html('<tr><td colspan="4" class="text-center text-muted py-4">No deadlines registered for this fee and academic year.</td></tr>');
                return;
            }
            const monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'];
            const formatMonthDay = function(value) {
                const parts = String(value || '').slice(0, 10).split('-');
                if (parts.length !== 3) return value || '';
                return monthNames[Number(parts[1])] + ' ' + Number(parts[2]);
            };
            let html = '';
            rows.sort((a, b) => String(a.start_date).localeCompare(String(b.start_date))).forEach(function(row) {
                const isMonth = row.deadline_type === 'month';
                const isPercent = (row.amount_type || 'fixed') === 'percent';
                const period = isMonth
                    ? monthNames[Number(row.start_month)] + ' to ' + monthNames[Number(row.end_month)]
                    : formatMonthDay(row.start_date) + ' to ' + formatMonthDay(row.end_date);
                html += '<tr>' +
                    '<td><span class="badge" style="background:whitesmoke;color:#940000;border:1px solid #940000;">' +
                        (isMonth ? 'Month Range' : 'Date Range') + '</span></td>' +
                    '<td>' + period + '</td>' +
                    '<td class="text-end fw-bold">' +
                        (isPercent
                            ? (Number(row.amount).toFixed(2) + '% of period')
                            : ('TZS ' + money(row.amount))) +
                    '</td>' +
                    '<td class="text-center text-nowrap">' +
                        '<button type="button" class="btn btn-sm btn-outline-primary edit-registered-deadline" data-id="' + row.deadlineID + '" title="Edit"><i class="bi bi-pencil"></i></button> ' +
                        '<button type="button" class="btn btn-sm btn-outline-danger delete-registered-deadline" data-id="' + row.deadlineID + '" title="Delete"><i class="bi bi-trash"></i></button>' +
                    '</td></tr>';
            });
            $('#registeredDeadlineBody').html(html);
        }

        $('#registeredDeadlineClassSelect').on('change', function() {
            const classID = $(this).val();
            $('#registeredDeadlineFeeSelect').prop('disabled', true).html('<option value="">Select class first...</option>');
            $('#registeredDeadlineBody').html('<tr><td colspan="4" class="text-center text-muted py-4">Loading...</td></tr>');
            if (!classID) {
                $('#registeredDeadlineBody').html('<tr><td colspan="4" class="text-center text-muted py-4">Select class and fee.</td></tr>');
                return;
            }
            showOverlay('Loading registered deadlines...');
            Promise.all([
                $.get('{{ url("get_class_fees") }}/' + classID),
                $.get('{{ url("fees/deadlines/class") }}/' + classID)
            ]).then(function(results) {
                deadlineFeesCache = results[0].fees || [];
                deadlineDataCache = results[1].deadlines || [];
                deadlineAcademicYear = results[1].academic_year || null;
                $('#registeredDeadlineFeeSelect').html(deadlineFeeOptions()).prop('disabled', false);
                $('#registeredDeadlineBody').html('<tr><td colspan="4" class="text-center text-muted py-4">Select a fee.</td></tr>');
            }).catch(function(xhr) {
                bankAccountError(xhr.responseJSON?.message || 'Failed to load registered deadlines.');
            }).finally(hideOverlay);
        });

        $('#registeredDeadlineFeeSelect').on('change', function() {
            renderRegisteredDeadlines($(this).val());
        });

        $('#registeredDeadlineTab').on('shown.bs.tab', function() {
            $('#saveDeadlinesBtn').hide();
        });
        $('#registerDeadlineTab').on('shown.bs.tab', function() {
            $('#saveDeadlinesBtn').show();
        });

        $(document).on('click', '.edit-registered-deadline', function() {
            const deadlineID = $(this).data('id');
            const deadline = deadlineDataCache.find(row => String(row.deadlineID) === String(deadlineID));
            if (!deadline) return;
            const classID = $('#registeredDeadlineClassSelect').val();
            const feeID = deadline.feeID;
            $('#deadlineClassSelect').val(classID);
            $('#deadlineFeeSelect').html(deadlineFeeOptions(feeID)).prop('disabled', false).val(String(feeID));
            $('#deadlineAcademicYearInfo').text(deadlineAcademicYear
                ? 'Academic Year: ' + (deadlineAcademicYear.year_name || '') + ' (' + deadlineAcademicYear.start_date + ' to ' + deadlineAcademicYear.end_date + ')'
                : '');
            deadlineRowCounter = 0;
            $('#deadlineRowsContainer').empty();
            deadlineDataCache.filter(row => String(row.feeID) === String(feeID))
                .forEach(row => $('#deadlineRowsContainer').append(createDeadlineRow(row)));
            $('#deadlineEmptyState').hide();
            $('#addDeadlineRowBtn,#saveDeadlinesBtn').prop('disabled', false);
            $('#registerDeadlineTab').tab('show');
            validateDeadlineRangesRealtime();
        });

        $(document).on('click', '.delete-registered-deadline', function() {
            const deadlineID = $(this).data('id');
            Swal.fire({
                icon: 'warning',
                title: 'Delete Deadline?',
                text: 'Student required amounts will be recalculated.',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Delete'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                showOverlay('Deleting deadline...');
                $.ajax({
                    url: '{{ url("fees/deadlines") }}/' + deadlineID,
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' }
                }).done(function(res) {
                    deadlineDataCache = deadlineDataCache.filter(row => String(row.deadlineID) !== String(deadlineID));
                    renderRegisteredDeadlines($('#registeredDeadlineFeeSelect').val());
                    Swal.fire({ icon: 'success', title: 'Deleted', text: res.message, confirmButtonColor: '#940000' });
                }).fail(function(xhr) {
                    bankAccountError(xhr.responseJSON?.message || 'Failed to delete deadline.');
                }).always(hideOverlay);
            });
        });

        // ── Account Numbers (Admin) ──
        let approvedAccountsCache = @json(($approvedBankAccounts ?? collect())->map(fn($a) => [
            'accountID' => $a->accountID,
            'display_label' => $a->displayLabel(),
        ])->values());

        function loadActiveBanksSelect() {
            $.get('{{ route("fees.active_banks") }}', function(res) {
                const $sel = $('#regBankID').empty().append('<option value="">Select bank...</option>');
                if (res.success) {
                    res.banks.forEach(function(b) {
                        $sel.append('<option value="' + b.bankID + '">' + b.bank_name + (b.bank_code ? ' (' + b.bank_code + ')' : '') + '</option>');
                    });
                }
            });
        }

        function loadRegisteredAccounts() {
            const $body = $('#registeredAccountsBody').html('<tr><td colspan="5" class="text-center py-3">Loading...</td></tr>');
            $.get('{{ route("fees.school_bank_accounts") }}', function(res) {
                if (!res.success || !res.accounts.length) {
                    $body.html('<tr><td colspan="5" class="text-center text-muted py-3">No accounts registered yet.</td></tr>');
                    return;
                }
                let html = '';
                res.accounts.forEach(function(a) {
                    let badge = a.status === 'approved' ? 'success' : (a.status === 'rejected' ? 'danger' : 'warning text-dark');
                    let notes = a.status === 'rejected' && a.rejection_reason
                        ? '<span class="text-danger small">' + a.rejection_reason + '</span>'
                        : (a.otp_verified_at || '-');
                    html += '<tr>' +
                        '<td class="fw-bold">' + a.account_number + (a.account_name ? '<br><small class="text-muted">' + a.account_name + '</small>' : '') + '</td>' +
                        '<td>' + a.bank_name + (a.bank_code ? ' <small>(' + a.bank_code + ')</small>' : '') + '</td>' +
                        '<td><span class="badge bg-' + badge + '">' + a.status + '</span></td>' +
                        '<td>' + notes + '</td>' +
                        '<td class="text-end text-nowrap">' +
                            '<button type="button" class="btn btn-sm btn-outline-primary btn-edit-bank-acc" data-id="' + a.accountID + '" data-bank="' + a.bankID + '" data-number="' + a.account_number + '" data-name="' + (a.account_name || '') + '"><i class="bi bi-pencil"></i></button> ' +
                            '<button type="button" class="btn btn-sm btn-outline-danger btn-del-bank-acc" data-id="' + a.accountID + '"><i class="bi bi-trash"></i></button>' +
                        '</td></tr>';
                });
                $body.html(html);
            }).fail(function() {
                $body.html('<tr><td colspan="5" class="text-center text-danger py-3">Failed to load accounts.</td></tr>');
            });
        }

        $(document).on('click', '#openAccountNumbersModalBtn', function(e) {
            e.preventDefault();
            $('#editBankAccountID').val('');
            $('#regAccountNumber,#regAccountName,#regAccountOtp,#regOtpToken').val('');
            $('#otpSection,#btnVerifyAccountOtp').hide();
            $('#regAccountOtp').removeClass('otp-complete otp-invalid');
            $('#otpAutoStatus').removeClass('verifying')
                .html('<i class="bi bi-lightning-charge"></i> Verification starts automatically after all 6 digits are entered.');
            $('#btnSendAccountOtp').show().html('<i class="bi bi-shield-lock"></i> Send OTP');
            bankOtpVerifying = false;
            stopOtpCountdown();
            setBankAccountLoading(false);
            loadActiveBanksSelect();
            loadRegisteredAccounts();
            $('#accountNumbersModal').modal('show');
        });

        $(document).on('click', '#registeredAccountsTabLink', function() {
            loadRegisteredAccounts();
        });

        let bankOtpVerifying = false;
        let otpCountdownTimer = null;

        function stopOtpCountdown() {
            if (otpCountdownTimer) {
                clearInterval(otpCountdownTimer);
                otpCountdownTimer = null;
            }
        }

        function startOtpCountdown(seconds) {
            stopOtpCountdown();
            let remaining = seconds;
            const $badge = $('#otpCountdown');

            function render() {
                const m = Math.floor(remaining / 60);
                const s = remaining % 60;
                $badge.html('<i class="bi bi-clock"></i> ' + m + ':' + String(s).padStart(2, '0'));
                if (remaining <= 60) {
                    $badge.css({ background: '#940000', color: '#fff' });
                } else {
                    $badge.css({ background: 'whitesmoke', color: '#940000' });
                }
            }

            render();
            otpCountdownTimer = setInterval(function() {
                remaining--;
                if (remaining <= 0) {
                    stopOtpCountdown();
                    $badge.html('<i class="bi bi-clock"></i> Expired').css({ background: '#940000', color: '#fff' });
                    $('#regAccountOtp').val('').removeClass('otp-complete otp-invalid');
                    $('#otpAutoStatus').removeClass('verifying')
                        .html('<i class="bi bi-exclamation-circle"></i> OTP expired. Click Resend OTP to get a new code.');
                    return;
                }
                render();
            }, 1000);
        }

        function setBankAccountLoading(show, message) {
            $('#bankAccountLoaderText').text(message || 'Please wait...');
            $('#bankAccountAjaxLoader').toggleClass('show', show);
            $('#registerAccountPane :input, #registerAccountPane button').prop('disabled', show);
        }

        function bankAccountError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Action Failed',
                text: message,
                confirmButtonColor: '#940000',
                heightAuto: false,
                target: document.body,
                customClass: {
                    container: 'sx-swal-on-top'
                },
                didOpen: function() {
                    const container = document.querySelector('.swal2-container');
                    if (container) container.style.zIndex = '20050';
                }
            });
        }

        function verifyBankAccountOtp() {
            const otp = $('#regAccountOtp').val().replace(/\D/g, '');
            const token = $('#regOtpToken').val();
            if (bankOtpVerifying || otp.length !== 6 || !token) {
                return;
            }

            bankOtpVerifying = true;
            $('#regAccountOtp').removeClass('otp-invalid').addClass('otp-complete');
            $('#otpAutoStatus').addClass('verifying')
                .html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Verifying OTP automatically...');
            setBankAccountLoading(true, 'Verifying OTP and registering account...');

            $.post('{{ route("fees.bank_accounts.verify_otp") }}', {
                otp: otp,
                otp_token: token
            }, function(res) {
                if (!res.success) {
                    bankAccountError(res.message || 'Verification failed.');
                    return;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Account Registered',
                    text: res.message,
                    confirmButtonColor: '#940000'
                });
                stopOtpCountdown();
                $('#editBankAccountID').val('');
                $('#regAccountNumber,#regAccountName,#regAccountOtp,#regOtpToken').val('');
                $('#regAccountOtp').removeClass('otp-complete otp-invalid');
                $('#otpSection,#btnVerifyAccountOtp').hide();
                $('#otpAutoStatus').removeClass('verifying')
                    .html('<i class="bi bi-lightning-charge"></i> Verification starts automatically after all 6 digits are entered.');
                loadRegisteredAccounts();
                $('#registeredAccountsTabLink').tab('show');
            }).fail(function(xhr) {
                $('#regAccountOtp').removeClass('otp-complete').addClass('otp-invalid').trigger('focus').select();
                $('#otpAutoStatus').removeClass('verifying')
                    .html('<i class="bi bi-exclamation-circle"></i> ' + (xhr.responseJSON?.message || 'Verification failed. Please try again.'));
                bankAccountError(xhr.responseJSON?.message || 'Verification failed.');
            }).always(function() {
                bankOtpVerifying = false;
                setBankAccountLoading(false);
            });
        }

        $(document).on('click', '#btnSendAccountOtp', function() {
            const $btn = $(this).prop('disabled', true);
            setBankAccountLoading(true, 'Sending a secure OTP to the school phone...');
            $.post('{{ route("fees.bank_accounts.send_otp") }}', {
                bankID: $('#regBankID').val(),
                account_number: $('#regAccountNumber').val(),
                account_name: $('#regAccountName').val(),
                accountID: $('#editBankAccountID').val() || null
            }, function(res) {
                if (res.success) {
                    $('#regOtpToken').val(res.otp_token);
                    $('#otpMaskedPhone').text(res.masked_phone || '');
                    $('#otpSection,#btnVerifyAccountOtp').show();
                    $('#regAccountOtp').val('').removeClass('otp-complete otp-invalid');
                    $('#otpAutoStatus').removeClass('verifying')
                        .html('<i class="bi bi-lightning-charge"></i> Verification starts automatically after all 6 digits are entered.');
                    $btn.html('<i class="bi bi-arrow-clockwise"></i> Resend OTP');
                    startOtpCountdown(10 * 60);
                    Swal.fire({
                        icon: 'success',
                        title: 'OTP Sent',
                        text: res.message,
                        confirmButtonColor: '#940000',
                        didClose: function() { $('#regAccountOtp').trigger('focus'); }
                    });
                } else {
                    bankAccountError(res.message || 'Failed to send OTP.');
                }
            }).fail(function(xhr) {
                bankAccountError(xhr.responseJSON?.message || 'Failed to send OTP.');
            }).always(function() {
                setBankAccountLoading(false);
                $btn.prop('disabled', false);
            });
        });

        $(document).on('click', '#btnVerifyAccountOtp', function() {
            verifyBankAccountOtp();
        });

        $(document).on('input', '#regAccountOtp', function() {
            const digits = $(this).val().replace(/\D/g, '').slice(0, 6);
            $(this).val(digits).removeClass('otp-invalid');
            if (digits.length < 6) {
                $(this).removeClass('otp-complete');
                $('#otpAutoStatus').removeClass('verifying')
                    .html('<i class="bi bi-lightning-charge"></i> Verification starts automatically after all 6 digits are entered.');
                return;
            }

            $(this).addClass('otp-complete');
            window.setTimeout(verifyBankAccountOtp, 250);
        });

        $(document).on('click', '.btn-edit-bank-acc', function() {
            $('#editBankAccountID').val($(this).data('id'));
            $('#regBankID').val($(this).data('bank'));
            $('#regAccountNumber').val($(this).data('number'));
            $('#regAccountName').val($(this).data('name') || '');
            $('#otpSection,#btnVerifyAccountOtp').hide();
            $('#regAccountOtp,#regOtpToken').val('');
            $('#regAccountOtp').removeClass('otp-complete otp-invalid');
            $('#btnSendAccountOtp').html('<i class="bi bi-shield-lock"></i> Send OTP');
            stopOtpCountdown();
            $('a[href="#registerAccountPane"]').tab('show');
            Swal.fire({ icon: 'info', title: 'Edit Account', text: 'Update details then Send OTP again. Status will return to pending after verification.', confirmButtonColor: '#940000' });
        });

        $(document).on('click', '.btn-del-bank-acc', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Delete account?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, delete'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: '{{ url("fees/bank_accounts") }}/' + id,
                    method: 'DELETE',
                    success: function(res) {
                        if (res.success) {
                            loadRegisteredAccounts();
                            Swal.fire({ icon: 'success', title: 'Deleted', timer: 1200, showConfirmButton: false });
                        } else {
                            Swal.fire('Error', res.message || 'Failed', 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', xhr.responseJSON?.message || 'Failed', 'error');
                    }
                });
            });
        });

        // ── Multi Account Fee form ──
        let multiFeeRowCounter = 0;
        let openMultiConditionsAfterLoad = false;

        function approvedAccountOptionsHtml(selected) {
            let html = '<option value="">Select approved account...</option>';
            (approvedAccountsCache || []).forEach(function(a) {
                html += '<option value="' + a.accountID + '"' + (String(selected) === String(a.accountID) ? ' selected' : '') + '>' + a.display_label + '</option>';
            });
            return html;
        }

        function refreshApprovedAccountsCache(cb) {
            $.get('{{ route("fees.approved_bank_accounts") }}', function(res) {
                if (res.success) approvedAccountsCache = res.accounts || [];
                if (typeof cb === 'function') cb();
            });
        }

        function createMultiFeeRow() {
            multiFeeRowCounter++;
            const idx = multiFeeRowCounter;
            return `
                <div class="multi-fee-row card border-primary-custom mb-3" data-fee-index="${idx}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <strong><i class="bi bi-receipt"></i> Multi Fee #${idx}</strong>
                        <button type="button" class="btn btn-sm btn-danger remove-multi-fee-row" ${idx === 1 ? 'style="display:none;"' : ''}><i class="bi bi-trash"></i></button>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Fee Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control multi-fee-name" name="fees[${idx}][name]" placeholder="e.g. Tuition Fee" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Bank Account <span class="text-danger">*</span></label>
                                <select class="form-select multi-fee-account" name="fees[${idx}][bank_account_id]" required>${approvedAccountOptionsHtml()}</select>
                                <small class="text-muted">Only approved accounts are listed</small>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input multi-breakdown-toggle" type="checkbox" id="multi_bd_${idx}" data-fee-index="${idx}">
                                    <label class="form-check-label fw-bold" for="multi_bd_${idx}">Sub-fee Breakdown</label>
                                </div>
                                <input type="hidden" name="fees[${idx}][has_breakdown]" class="multi-has-breakdown" value="0">
                            </div>
                            <div class="col-md-6 multi-amount-wrap">
                                <label class="form-label fw-bold small">Amount (TZS) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control multi-fee-amount" name="fees[${idx}][amount]" min="0" step="0.01" required>
                            </div>
                            <div class="col-12 multi-breakdown-wrap" style="display:none;">
                                <div class="border p-2" style="background:#fafafa;">
                                    <div class="multi-breakdown-items" data-fee-index="${idx}"></div>
                                    <button type="button" class="btn btn-sm btn-outline-primary-custom mt-2 add-breakdown-item" data-fee-index="${idx}"><i class="bi bi-plus"></i> Add Breakdown Item</button>
                                    <div class="mt-2 small">Breakdown total: <strong class="multi-bd-total text-primary-custom">0</strong>/=</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Description</label>
                                <textarea class="form-control" name="fees[${idx}][description]" rows="1"></textarea>
                            </div>
                            <div class="col-12">
                                <hr>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input condition-toggle" type="checkbox"
                                        data-fee-index="${idx}" id="multi_condition_toggle_${idx}">
                                    <label class="form-check-label fw-bold" for="multi_condition_toggle_${idx}">
                                        <i class="bi bi-tags-fill text-primary-custom"></i> Define Fee Conditions (Discounts)
                                    </label>
                                </div>
                                <small class="text-muted">Define a discount condition for this specific fee. Assigned students will receive a control number with the reduced amount.</small>
                            </div>
                            <div class="col-12 condition-details" style="display:none;">
                                <div class="card border-primary-custom">
                                    <div class="card-body">
                                        <div class="conditions-container" id="multi_conditions_container_${idx}"></div>
                                        <button type="button" class="btn btn-sm btn-outline-primary-custom mt-2 add-condition-row-btn" data-fee-index="${idx}">
                                            <i class="bi bi-plus-circle-fill"></i> Add New Condition
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center p-2 border" style="background:whitesmoke;border-left:4px solid #940000 !important;">
                                    <span class="small fw-bold">Fee Total <small class="text-muted">(control number amount)</small></span>
                                    <strong class="multi-fee-row-total" style="color:#940000;font-size:1.05rem;">TZS 0.00</strong>
                                </div>
                            </div>
                            <input type="hidden" name="fees[${idx}][account_mode]" value="multi">
                        </div>
                    </div>
                </div>`;
        }

        function rowTotal($row) {
            if ($row.find('.multi-breakdown-toggle').is(':checked')) {
                let t = 0;
                $row.find('.bd-item-amount').each(function() { t += parseFloat($(this).val()) || 0; });
                return t;
            }
            return parseFloat($row.find('.multi-fee-amount').val()) || 0;
        }

        function fmtTZS(n) {
            return 'TZS ' + n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        function calcMultiTotal() {
            let total = 0;
            $('#multi_fees_rows .multi-fee-row').each(function() {
                const $row = $(this);
                const t = rowTotal($row);
                $row.find('.multi-fee-row-total').text(fmtTZS(t));
                total += t;
            });
            $('#multi_total_fees_display').text(fmtTZS(total));
        }

        function syncBreakdownTotal($row) {
            let t = 0;
            $row.find('.bd-item-amount').each(function() { t += parseFloat($(this).val()) || 0; });
            $row.find('.multi-bd-total').text(t.toLocaleString());
            $row.find('.multi-fee-amount').val(t.toFixed(2));
            calcMultiTotal();
        }

        $('#addMultiFeeModal').on('shown.bs.modal', function() {
            refreshApprovedAccountsCache(function() {
                if ($('#multi_fees_rows').children().length === 0) {
                    $('#multi_fees_rows').html(createMultiFeeRow());
                } else {
                    $('#multi_fees_rows .multi-fee-account').each(function() {
                        const v = $(this).val();
                        $(this).html(approvedAccountOptionsHtml(v));
                    });
                }
                calcMultiTotal();
            });
        });
        $('#addMultiFeeModal').on('hidden.bs.modal', function() {
            multiFeeRowCounter = 0;
            $('#multi_fees_rows').empty();
            $('#addMultiFeeForm')[0].reset();
            $('#multi_fee_classID').removeClass('is-invalid');
            $('#multiClassModeConflict').hide().text('');
            $('#addMultiFeeForm button[type="submit"]').prop('disabled', false);
            $('#addMultiFeeModal .modal-title').html('<i class="bi bi-bank"></i> Create Multi Account Fee');
        });
        $(document).on('click', '#add_multi_fee_row_btn', function() {
            $('#multi_fees_rows').append(createMultiFeeRow());
            calcMultiTotal();
        });
        $(document).on('click', '.remove-multi-fee-row', function() {
            $(this).closest('.multi-fee-row').remove();
            calcMultiTotal();
        });
        $(document).on('change', '.multi-breakdown-toggle', function() {
            const $row = $(this).closest('.multi-fee-row');
            const on = $(this).is(':checked');
            $row.find('.multi-has-breakdown').val(on ? '1' : '0');
            $row.find('.multi-breakdown-wrap').toggle(on);
            $row.find('.multi-amount-wrap').toggle(!on);
            $row.find('.multi-fee-amount').prop('readonly', on).prop('required', !on);
            // Hidden required breakdown inputs silently block native form submission,
            // so disable them (also excludes them from serialization) when toggle is OFF.
            $row.find('.multi-breakdown-wrap :input').prop('disabled', !on);
            if (on && $row.find('.bd-item-row').length === 0) {
                $row.find('.add-breakdown-item').trigger('click');
            }
            if (on) syncBreakdownTotal($row); else calcMultiTotal();
        });
        $(document).on('click', '.add-breakdown-item', function() {
            const idx = $(this).data('fee-index');
            const bi = Date.now() + Math.floor(Math.random() * 1000);
            const html = `<div class="row g-2 mb-2 bd-item-row align-items-end">
                <div class="col-md-6"><input type="text" class="form-control form-control-sm" name="fees[${idx}][breakdowns][${bi}][item_name]" placeholder="e.g. Examination" required></div>
                <div class="col-md-5"><input type="number" class="form-control form-control-sm bd-item-amount" name="fees[${idx}][breakdowns][${bi}][amount]" min="0" step="0.01" placeholder="Amount" required></div>
                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger remove-bd-item"><i class="bi bi-x"></i></button></div>
            </div>`;
            $(this).siblings('.multi-breakdown-items').append(html);
        });
        $(document).on('click', '.remove-bd-item', function() {
            const $row = $(this).closest('.multi-fee-row');
            $(this).closest('.bd-item-row').remove();
            syncBreakdownTotal($row);
        });
        $(document).on('input', '.multi-fee-amount, .bd-item-amount', function() {
            const $row = $(this).closest('.multi-fee-row');
            if ($row.find('.multi-breakdown-toggle').is(':checked')) syncBreakdownTotal($row);
            else calcMultiTotal();
        });

        $('#addMultiFeeForm').on('submit', function(e) {
            e.preventDefault();
            if (!validateFeeClassMode(
                '#multi_fee_classID',
                'multi',
                '#multiClassModeConflict',
                '#addMultiFeeForm'
            )) {
                return;
            }
            if (!approvedAccountsCache.length) {
                Swal.fire('No approved accounts', 'Register and get at least one bank account approved first.', 'warning');
                return;
            }
            const $form = $(this);
            const submitBtn = $form.find('button[type="submit"]').prop('disabled', true);
            showOverlay('Saving multi account fees...');
            $.ajax({
                url: '{{ route("store_fee") }}',
                method: 'POST',
                data: $form.serialize() + '&account_mode=multi',
                success: function(res) {
                    hideOverlay();
                    if (res.success) {
                        Swal.fire({ icon: 'success', title: 'Success', text: res.message, confirmButtonColor: '#940000' })
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Error', res.message || 'Failed', 'error');
                    }
                },
                error: function(xhr) {
                    hideOverlay();
                    Swal.fire('Error', xhr.responseJSON?.message || 'Failed to save', 'error');
                },
                complete: function() { submitBtn.prop('disabled', false); }
            });
        });

        $(document).on('click', '.manage-multi-condition-btn', function() {
            openMultiConditionsAfterLoad = true;
            $('.edit-multi-fee-btn[data-fee-id="' + $(this).data('fee-id') + '"]').trigger('click');
        });

        $(document).on('click', '.edit-multi-fee-btn', function() {
            const feeID = $(this).data('fee-id');
            // Reuse get_fee then open multi modal prefilled simply via edit flow redirect to single edit for now if get_fee returns multi fields
            $.get('{{ url("get_fee") }}/' + feeID, function(res) {
                if (!res.success || !res.fee) {
                    Swal.fire('Error', 'Fee not found', 'error');
                    return;
                }
                const fee = res.fee;
                $('#multi_fees_rows').empty();
                multiFeeRowCounter = 0;
                refreshApprovedAccountsCache(function() {
                    $('#multi_fees_rows').html(createMultiFeeRow());
                    const $row = $('#multi_fees_rows .multi-fee-row').first();
                    $('#multi_fee_classID').val(fee.classID);
                    $('#multi_fee_duration').val(fee.duration || 'Year');
                    $row.find('.multi-fee-name').val(fee.fee_name);
                    $row.find('.multi-fee-account').val(fee.bank_account_id);
                    $row.find('.multi-fee-amount').val(fee.amount);
                    $row.append('<input type="hidden" name="edit_feeID" value="' + fee.feeID + '">');
                    const activeConditions = (fee.fee_conditions || []).filter(function(c) {
                        return c.status === 'Active';
                    });
                    if (activeConditions.length) {
                        const $conditionToggle = $row.find('.condition-toggle');
                        $conditionToggle.prop('checked', true).trigger('change');
                        const $container = $row.find('.conditions-container').empty();
                        activeConditions.forEach(function(condition) {
                            $container.append(createEditConditionRow(condition, 1, true));
                        });
                    }
                    if (fee.has_breakdown && fee.breakdowns && fee.breakdowns.length) {
                        $row.find('.multi-breakdown-toggle').prop('checked', true).trigger('change');
                        $row.find('.multi-breakdown-items').empty();
                        fee.breakdowns.forEach(function(bd) {
                            const bi = bd.breakdownID || (Date.now() + Math.floor(Math.random() * 1000));
                            $row.find('.multi-breakdown-items').append(
                                `<div class="row g-2 mb-2 bd-item-row align-items-end">
                                    <div class="col-md-6"><input type="text" class="form-control form-control-sm" name="fees[1][breakdowns][${bi}][item_name]" value="${bd.item_name}" required></div>
                                    <div class="col-md-5"><input type="number" class="form-control form-control-sm bd-item-amount" name="fees[1][breakdowns][${bi}][amount]" value="${bd.amount}" min="0" step="0.01" required></div>
                                    <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger remove-bd-item"><i class="bi bi-x"></i></button></div>
                                </div>`
                            );
                        });
                        syncBreakdownTotal($row);
                    }
                    $('#addMultiFeeModal .modal-title').html('<i class="bi bi-bank"></i> Edit Multi Account Fee');
                    $('#addMultiFeeModal').modal('show');
                    if (openMultiConditionsAfterLoad) {
                        openMultiConditionsAfterLoad = false;
                        window.setTimeout(function() {
                            const $toggle = $row.find('.condition-toggle');
                            if (!$toggle.is(':checked')) {
                                $toggle.prop('checked', true).trigger('change');
                            }
                            $row.find('.condition-details')[0]?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }, 400);
                    }
                });
            });
        });

        // ==================== NEW FEE STRUCTURE LOGIC ====================
        
        let feeRowCounter = 0;
        
        // Condition Row Template
        function createConditionRow(feeIndex) {
            const condIndex = Date.now() + Math.floor(Math.random() * 1000);
            return `
                <div class="condition-row bg-white p-3 border rounded-0 mb-3" data-cond-id="${condIndex}">
                    <div class="row g-2 align-items-end mb-2">
                        <div class="col-md-5">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Condition Name *</label>
                            <input type="text" class="form-control form-control-sm fee-condition-name" name="fees[${feeIndex}][conditions][${condIndex}][name]" placeholder="e.g. Merit Award" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Amount *</label>
                            <input type="number" class="form-control form-control-sm fee-discount-amount" name="fees[${feeIndex}][conditions][${condIndex}][amount]" placeholder="0.00" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Type</label>
                            <select class="form-select form-select-sm fee-discount-type" name="fees[${feeIndex}][conditions][${condIndex}][type]">
                                <option value="Fixed">Fixed (TZS)</option>
                                <option value="Percentage">Percentage (%)</option>
                            </select>
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-condition-row" title="Delete Condition">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Description (Optional)</label>
                            <textarea class="form-control form-control-sm" name="fees[${feeIndex}][conditions][${condIndex}][description]" rows="1" placeholder="Short description why this discount is given..."></textarea>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Fee Row Template
        function createFeeRow() {
            feeRowCounter++;
            return `
                <div class="fee-row card border-primary-custom mb-3" data-fee-index="${feeRowCounter}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <strong><i class="bi bi-receipt"></i> Fee #${feeRowCounter}</strong>
                        <button type="button" class="btn btn-sm btn-danger remove-fee-row" ${feeRowCounter === 1 ? 'style="display:none;"' : ''}>
                            <i class="bi bi-trash"></i> Remove Fee
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <!-- Fee Name -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Fee Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control fee-name" name="fees[${feeRowCounter}][name]" placeholder="e.g. Tuition, Transport" required>
                                <small class="text-muted">Short name for this fee</small>
                            </div>
                            
                            <!-- Amount -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Amount (TZS)</label>
                                <input type="number" class="form-control fee-amount" name="fees[${feeRowCounter}][amount]" placeholder="Optional — can set in Installments" step="0.01" min="0">
                                <small class="text-muted">Optional. Leave blank and set amounts in Fee Installments.</small>
                            </div>
                            
                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-bold small">Description</label>
                                <textarea class="form-control fee-description" name="fees[${feeRowCounter}][description]" rows="2" placeholder="Fee description (optional)"></textarea>
                            </div>
                            
                            <!-- Multi-Condition Section -->
                            <div class="col-md-12">
                                <hr>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input condition-toggle" type="checkbox" data-fee-index="${feeRowCounter}" id="condition_toggle_${feeRowCounter}">
                                    <label class="form-check-label fw-bold" for="condition_toggle_${feeRowCounter}">
                                        <i class="bi bi-tags-fill text-primary-custom"></i> Define Fee Conditions (Discounts)
                                    </label>
                                </div>
                                <small class="text-muted text-primary-custom">Define one or more specific conditions for this fee</small>
                            </div>
                            
                            <div class="col-12 condition-details" style="display: none;">
                                <div class="card border-primary-custom bg-light-info">
                                    <div class="card-body">
                                        <div class="conditions-container" id="conditions_container_${feeRowCounter}">
                                            <!-- Additional conditions will land here -->
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary-custom mt-2 add-condition-row-btn" data-fee-index="${feeRowCounter}">
                                            <i class="bi bi-plus-circle-fill"></i> Add New Condition
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Initialize with one fee row when modal opens
        $('#addFeeModal').on('shown.bs.modal', function() {
            applyAddFeeKindSelection();
            if ($('#fees_rows').children().length === 0) {
                $('#fees_rows').html(createFeeRow());
                calculateTotalFees();
            }
        });
        
        // Reset form when modal closes
        $('#addFeeModal').on('hidden.bs.modal', function() {
            feeRowCounter = 0;
            $('#fees_rows').empty();
            $('#addFeeForm')[0].reset();
            $('#total_fees_display').text('TZS 0.00');
            $('#fee_class_select').removeClass('is-invalid');
            $('#single_fee_bank_account').val('');
            $('#singleClassModeConflict').hide().text('');
            $('#fee_service_wrap').addClass('d-none');
            $('#fee_service_select').prop('required', false).val('');
            $('#addFeeFormError').addClass('d-none').text('');
            $('#addFeeForm button[type="submit"]').prop('disabled', false);
            $('#addFeeForm').find('input, select, textarea').prop('disabled', false);
        });
        
        // Add Fee Row
        $(document).on('click', '#add_fee_row_btn', function() {
            $('#fees_rows').append(createFeeRow());
            updateDeleteButtons();
            calculateTotalFees();
        });
        
        // Remove Fee Row
        $(document).on('click', '.remove-fee-row', function() {
            $(this).closest('.fee-row').remove();
            updateDeleteButtons();
            calculateTotalFees();
        });
        
        // Update delete buttons visibility (hide if only one row)
        function updateDeleteButtons() {
            const rowCount = $('.fee-row').length;
            if (rowCount <= 1) {
                $('.remove-fee-row').hide();
            } else {
                $('.remove-fee-row').show();
            }
        }
        
        // Toggle Deadline Details
        $(document).on('change', '.deadline-toggle', function() {
            const row = $(this).closest('.fee-row');
            const deadlineDetails = row.find('.deadline-details');
            
            if ($(this).is(':checked')) {
                deadlineDetails.slideDown();
            } else {
                deadlineDetails.slideUp();
                // Clear deadline fields
                row.find('.fee-deadline-amount').val('');
                row.find('.fee-deadline-date').val('');
            }
        });

        // Overlay Helpers (slim non-blocking)
        function showOverlay(text = "Loading...") {
            var $ov = $('#loadingOverlay');
            $ov.find('.loading-text').text(text);
            $ov.addClass('show').attr({'aria-busy': 'true', 'aria-hidden': 'false'});
        }
        function hideOverlay() {
            $('#loadingOverlay').removeClass('show').attr({'aria-busy': 'false', 'aria-hidden': 'true'});
        }

        // Toggle Condition Details
        $(document).on('change', '.condition-toggle', function() {
            const feeRow = $(this).closest('.fee-row');
            const multiFeeRow = $(this).closest('.multi-fee-row');
            const targetRow = feeRow.length ? feeRow : multiFeeRow;
            const feeIndex = $(this).attr('data-fee-index');
            const conditionDetails = targetRow.find('.condition-details');
            const container = targetRow.find('.conditions-container');
            
            if ($(this).is(':checked')) {
                conditionDetails.slideDown();
                if (container.children().length === 0) {
                    container.append(createConditionRow(feeIndex));
                }
                conditionDetails.find(':input').prop('disabled', false);
            } else {
                conditionDetails.slideUp();
                // Hidden required inputs must not block native form submission.
                conditionDetails.find(':input').prop('disabled', true);
            }
        });

        // Add Condition Row
        $(document).on('click', '.add-condition-row-btn', function() {
            const feeIndex = $(this).attr('data-fee-index');
            const container = $(this).siblings('.conditions-container');
            container.append(createConditionRow(feeIndex));
        });

        // Remove Condition Row
        $(document).on('click', '.remove-condition-row', function() {
            $(this).closest('.condition-row').fadeOut(300, function() {
                $(this).remove();
            });
        });
        
        // Calculate Total Fees
        function calculateTotalFees() {
            let total = 0;
            $('.fee-amount').each(function() {
                const amount = parseFloat($(this).val()) || 0;
                total += amount;
            });
            
            $('#total_fees_display').text('TZS ' + total.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }));
            
            // Recalculate installments if enabled
            if ($('#allow_installments').is(':checked')) {
                calculateInstallments();
            }
        }
        
        // Update total when fee amounts change
        $(document).on('input', '.fee-amount', function() {
            calculateTotalFees();
        });
        
        // Update calculateInstallments to use total from all fees
        const originalCalculateInstallments = calculateInstallments;
        function calculateInstallments() {
            // Override amount to use total from all fees
            let totalAmount = 0;
            $('.fee-amount').each(function() {
                totalAmount += parseFloat($(this).val()) || 0;
            });
            
            const numberOfInstallments = parseInt($('#number_of_installments').val()) || 0;
            const installmentType = $('#default_installment_type').val();
            
            if (totalAmount > 0 && numberOfInstallments > 0 && installmentType) {
                const container = $('#installment_amounts_container');
                let html = '<div class="table-responsive"><table class="table table-sm table-bordered mb-0">';
                html += '<thead><tr><th>Installment</th><th>Amount (TZS)</th></tr></thead><tbody>';
                
                let totalCalculated = 0;
                const baseAmount = totalAmount / numberOfInstallments;
                
                for (let i = 1; i <= numberOfInstallments; i++) {
                    let installmentName = '';
                    switch(installmentType) {
                        case 'Semester': installmentName = 'Semester ' + i; break;
                        case 'Month': installmentName = 'Month ' + i; break;
                        case 'Two Months': installmentName = '2 Months (' + i + ')'; break;
                        case 'Term': installmentName = 'Term ' + i; break;
                        case 'Quarter': installmentName = 'Quarter ' + i; break;
                        default: installmentName = 'Installment ' + i;
                    }
                    
                    let installmentAmount = baseAmount;
                    if (i === numberOfInstallments) {
                        installmentAmount = totalAmount - totalCalculated;
                    } else {
                        installmentAmount = Math.floor(baseAmount * 100) / 100;
                    }
                    
                    totalCalculated += installmentAmount;
                    html += `<tr><td><strong>${installmentName}</strong></td><td>TZS ${installmentAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td></tr>`;
                }
                
                html += '</tbody></table></div>';
                html += `<div class="mt-2"><strong>Total: TZS ${totalCalculated.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong></div>`;
                
                container.html(html);
                
                const difference = Math.abs(totalCalculated - totalAmount);
                const validationDiv = $('#installment_total_validation');
                
                if (difference < 0.01) {
                    validationDiv.html('<div class="alert alert-success mb-0 py-2"><i class="bi bi-check-circle"></i> Installment total matches fee total</div>');
                } else {
                    validationDiv.html('<div class="alert alert-danger mb-0 py-2"><i class="bi bi-exclamation-triangle"></i> Warning: Installment total does not match fee total</div>');
                }
            } else {
                $('#installment_amounts_container').html('<small class="text-muted">Installments will be calculated automatically based on fee total and number of installments.</small>');
                $('#installment_total_validation').html('');
            }
        }
        
        // ==================== END NEW FEE STRUCTURE LOGIC ====================


        // Show/hide installment options based on checkbox - only if partial payment is allowed
        function toggleInstallmentOptions() {
            const allowPartial = $('#allow_partial_payment').is(':checked');
            const allowInstallments = $('#allow_installments').is(':checked');
            
            if (!allowPartial) {
                // If partial payment is not allowed, disable and hide installments
                $('#allow_installments').prop('checked', false);
                $('#installment_options').slideUp();
            } else if (allowInstallments) {
                $('#installment_options').slideDown();
                calculateInstallments();
            } else {
                $('#installment_options').slideUp();
            }
        }

        function toggleEditInstallmentOptions() {
            const allowPartial = $('#edit_allow_partial_payment').is(':checked');
            const allowInstallments = $('#edit_allow_installments').is(':checked');
            
            if (!allowPartial) {
                // If partial payment is not allowed, disable and hide installments
                $('#edit_allow_installments').prop('checked', false);
                $('#edit_installment_options').slideUp();
            } else if (allowInstallments) {
                $('#edit_installment_options').slideDown();
                calculateEditInstallments();
            } else {
                $('#edit_installment_options').slideUp();
            }
        }

        $('#allow_partial_payment').on('change', toggleInstallmentOptions);
        $('#allow_installments').on('change', toggleInstallmentOptions);
        
        $('#edit_allow_partial_payment').on('change', toggleEditInstallmentOptions);
        $('#edit_allow_installments').on('change', toggleEditInstallmentOptions);


        function calculateEditInstallments() {
            const totalAmount = parseFloat($('#edit_fee_amount').val()) || 0;
            const numberOfInstallments = parseInt($('#edit_number_of_installments').val()) || 0;
            const installmentType = $('#edit_default_installment_type').val();
            
            if (totalAmount > 0 && numberOfInstallments > 0 && installmentType) {
                const container = $('#edit_installment_amounts_container');
                let html = '<div class="table-responsive"><table class="table table-sm table-bordered mb-0">';
                html += '<thead><tr><th>Installment</th><th>Amount (TZS)</th></tr></thead><tbody>';
                
                let totalCalculated = 0;
                const baseAmount = totalAmount / numberOfInstallments;
                
                for (let i = 1; i <= numberOfInstallments; i++) {
                    let installmentName = '';
                    switch(installmentType) {
                        case 'Semester': installmentName = 'Semester ' + i; break;
                        case 'Month': installmentName = 'Month ' + i; break;
                        case 'Two Months': installmentName = 'Two Months ' + i; break;
                        case 'Term': installmentName = 'Term ' + i; break;
                        case 'Quarter': installmentName = 'Quarter ' + i; break;
                        case 'One-time': installmentName = 'One-time Payment'; break;
                        default: installmentName = 'Installment ' + i;
                    }
                    
                    // For the last installment, add any remainder to ensure total matches
                    let installmentAmount = baseAmount;
                    if (i === numberOfInstallments) {
                        installmentAmount = totalAmount - totalCalculated;
                    } else {
                        installmentAmount = Math.floor(baseAmount * 100) / 100; // Round to 2 decimals
                    }
                    
                    totalCalculated += installmentAmount;
                    html += `<tr><td><strong>${installmentName}</strong></td><td>TZS ${installmentAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td></tr>`;
                }
                
                html += '</tbody></table></div>';
                html += `<div class="mt-2"><strong>Total: TZS ${totalCalculated.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong></div>`;
                
                container.html(html);
                
                // Validate total
                const difference = Math.abs(totalCalculated - totalAmount);
                const validationDiv = $('#edit_installment_total_validation');
                
                if (difference < 0.01) { // Allow small floating point differences
                    validationDiv.html('<div class="alert alert-success mb-0 py-2"><i class="bi bi-check-circle"></i> Installment total matches fee amount</div>');
                } else {
                    validationDiv.html('<div class="alert alert-danger mb-0 py-2"><i class="bi bi-exclamation-triangle"></i> Warning: Installment total does not match fee amount</div>');
                }
            } else {
                $('#edit_installment_amounts_container').html('<small class="text-muted">Enter fee amount, installment type, and number of installments to calculate amounts.</small>');
                $('#edit_installment_total_validation').html('');
            }
        }

        // Show/hide other fees details section based on fee type
        $('#fee_type_select').on('change', function() {
            if ($(this).val() === 'Other Fees') {
                $('#other_fees_details_section').slideDown();
                $('#amount_help_text').text('Total will be calculated from Other Fees Details below');
            } else {
                $('#other_fees_details_section').slideUp();
                $('#amount_help_text').text('Total fee amount');
                // Clear other fees details
                $('#other_fees_details_list').empty();
                updateOtherFeesTotal();
            }
        });

        // Add Other Fee Detail
        let otherFeeDetailCounter = 0;
        $(document).on('click', '#add_other_fee_detail_btn', function() {
            otherFeeDetailCounter++;
            const detailHtml = `
                <div class="other-fee-detail-item border rounded p-3 mb-3" data-detail-index="${otherFeeDetailCounter}">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Item Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm other-fee-detail-name" placeholder="e.g., Food, Study Tour, Library" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Amount (TZS) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-sm other-fee-detail-amount" placeholder="0.00" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">&nbsp;</label>
                            <button type="button" class="btn btn-sm btn-danger w-100 remove-other-fee-detail" title="Remove">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Description (Optional)</label>
                            <textarea class="form-control form-control-sm other-fee-detail-description" rows="2" placeholder="Optional description"></textarea>
                        </div>
                    </div>
                </div>
            `;
            $('#other_fees_details_list').append(detailHtml);
            updateOtherFeesTotal();
        });

        // Remove Other Fee Detail
        $(document).on('click', '.remove-other-fee-detail', function() {
            $(this).closest('.other-fee-detail-item').remove();
            updateOtherFeesTotal();
        });

        // Add Edit Other Fee Detail
        let editOtherFeeDetailCounter = 0;
        $(document).on('click', '#add_edit_other_fee_detail_btn', function() {
            editOtherFeeDetailCounter++;
            const detailHtml = `
                <div class="edit-other-fee-detail-item border rounded p-3 mb-3" data-detail-index="${editOtherFeeDetailCounter}">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Item Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm edit-other-fee-detail-name" placeholder="e.g., Food, Study Tour, Library" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Amount (TZS) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-sm edit-other-fee-detail-amount" placeholder="0.00" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">&nbsp;</label>
                            <button type="button" class="btn btn-sm btn-danger w-100 remove-edit-other-fee-detail" title="Remove">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Description (Optional)</label>
                            <textarea class="form-control form-control-sm edit-other-fee-detail-description" rows="2" placeholder="Optional description"></textarea>
                        </div>
                    </div>
                </div>
            `;
            $('#edit_other_fees_details_list').append(detailHtml);
            updateEditOtherFeesTotal();
        });

        // Remove Edit Other Fee Detail
        $(document).on('click', '.remove-edit-other-fee-detail', function() {
            $(this).closest('.edit-other-fee-detail-item').remove();
            updateEditOtherFeesTotal();
        });

        // Update total when other fee detail amounts change
        $(document).on('input', '.other-fee-detail-amount', function() {
            updateOtherFeesTotal();
        });

        $(document).on('input', '.edit-other-fee-detail-amount', function() {
            updateEditOtherFeesTotal();
        });

        // Function to calculate and update edit other fees total
        function updateEditOtherFeesTotal() {
            let total = 0;
            $('.edit-other-fee-detail-amount').each(function() {
                const amount = parseFloat($(this).val()) || 0;
                total += amount;
            });
            
            $('#edit_other_fees_total').text('TZS ' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            
            // Update the main amount field if fee type is Other Fees
            if ($('#edit_fee_type_select').val() === 'Other Fees') {
                $('#edit_fee_amount').val(total.toFixed(2));
                calculateEditInstallments();
            }
        }

        // Function to calculate and update other fees total
        function updateOtherFeesTotal() {
            let total = 0;
            $('.other-fee-detail-amount').each(function() {
                const amount = parseFloat($(this).val()) || 0;
                total += amount;
            });
            
            $('#other_fees_total').text('TZS ' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            
            // Update the main amount field if fee type is Other Fees
            if ($('#fee_type_select').val() === 'Other Fees') {
                $('#fee_amount_input').val(total.toFixed(2));
                calculateInstallments();
            }
        }

        // Real-time calculation on input change
        $('input[name="amount"]').on('input', calculateInstallments);
        $('#number_of_installments').on('input', calculateInstallments);
        $('#default_installment_type').on('change', calculateInstallments);
        
        $('#edit_fee_amount').on('input', calculateEditInstallments);
        $('#edit_number_of_installments').on('input', calculateEditInstallments);
        $('#edit_default_installment_type').on('change', calculateEditInstallments);

    // Add Fee Form Submission
    $('#addFeeForm').on('submit', function(e) {
        e.preventDefault();

        const errBox = $('#addFeeFormError');
        errBox.addClass('d-none').text('');

        const feeKind = $('#fee_kind_select').val();
        if (feeKind === 'service' && !$('#fee_service_select').val()) {
            errBox.text('Select a service for this service fee.').removeClass('d-none');
            return;
        }

        if (!validateFeeClassMode(
            '#fee_class_select',
            'single',
            '#singleClassModeConflict',
            '#addFeeForm'
        )) {
            return;
        }

        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        const modal = $('#addFeeModal');

        // Ensure checkbox values are properly set
        $('#allow_installments').val($('#allow_installments').is(':checked') ? 1 : 0);
        $('#allow_partial_payment').val($('#allow_partial_payment').is(':checked') ? 1 : 0);
        
        // Collect checkboxes status as numeric values
        // New single-account fees use fixed defaults: yearly, partial payments
        // allowed, and no installment plan.
        const allowInstallmentsCheckbox = 0;
        const allowPartialCheckbox = 1;
        
        let formData = $(this).serializeArray();

        // General fee should not send a serviceID
        if (feeKind !== 'service') {
            formData = formData.filter(function(item) {
                return item.name !== 'serviceID';
            });
            formData.push({ name: 'serviceID', value: '' });
        }
        
        // Ensure checkboxes are present in form data even if unchecked
        formData.push({name: 'allow_installments', value: allowInstallmentsCheckbox});
        formData.push({name: 'allow_partial_payment', value: allowPartialCheckbox});
        
        console.log('Form Data to be sent:', formData);
        
        // Show loading state
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...');
        
        // Show loading overlay
        showOverlay("Saving fee...");
        
        // Disable all form inputs during submission
        modal.find('input, select, textarea').prop('disabled', true);
        
        console.log('Sending request to server...');
        
        $.ajax({
            url: '{{ route("store_fee") }}',
            method: 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: function() {
                console.log('Request sent, waiting for response...');
            },
            success: function(response) {
                console.log('Server response received:', response);
                hideOverlay();
                
                if (response && response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Fee assigned successfully',
                        timer: 2500,
                        showConfirmButton: true,
                        confirmButtonColor: '#940000'
                    }).then((result) => {
                        modal.modal('hide');
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning!',
                        text: response.message || 'Saved but uncertain response',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error occurred:', xhr, status, error);
                
                let errorMessage = 'Failed to assign fee. Please try again.';
                
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        // Handle validation errors
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        errorMessage = errors.join('<br>');
                    }
                } else if (xhr.status === 0) {
                    errorMessage = 'No connection to server. Please check your connection.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Please contact administrator.';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage,
                    confirmButtonColor: '#940000'
                });
            },
            complete: function() {
                console.log('Request completed');
                // Hide loading overlay
                hideOverlay();
                // Re-enable form inputs
                modal.find('input, select, textarea').prop('disabled', false);
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });

    // View Fee Button Click
    $(document).on('click', '.view-fee-btn', function() {
        const feeID = $(this).data('fee-id');
        const feeType = $(this).data('fee-type');
        
        $.ajax({
            url: `/get_fee/${feeID}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const fee = response.fee;
                    let html = '';
                    
                    // Fee Basic Information
                    html += '<div class="card mb-3">';
                    html += '<div class="card-header bg-light">';
                    html += '<h6 class="mb-0"><i class="bi bi-info-circle"></i> Fee Information</h6>';
                    html += '</div>';
                    html += '<div class="card-body">';
                    html += '<div class="row">';
                    html += '<div class="col-md-6 mb-2"><strong>Fee Name:</strong> ' + (fee.fee_name || 'N/A') + '</div>';
                    html += '<div class="col-md-6 mb-2"><strong>Fee Type:</strong> <span class="badge bg-' + (fee.fee_type === 'Tuition Fees' ? 'success' : 'warning text-dark') + '">' + (fee.fee_type || 'N/A') + '</span></div>';
                    html += '<div class="col-md-6 mb-2"><strong>Total Amount:</strong> <span class="text-primary fw-bold">TZS ' + parseFloat(fee.amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</span></div>';
                    html += '<div class="col-md-6 mb-2"><strong>Duration:</strong> ' + (fee.duration || 'N/A') + '</div>';
                    if (fee.description) {
                        html += '<div class="col-12 mb-2"><strong>Description:</strong> ' + fee.description + '</div>';
                    }
                    html += '</div>';
                    html += '</div>';
                    html += '</div>';
                    
                    // Installments Section (for both Tuition and Other Fees)
                    if (fee.allow_installments && fee.installments && fee.installments.length > 0) {
                        html += '<div class="card mb-3">';
                        html += '<div class="card-header bg-success text-white">';
                        html += '<h6 class="mb-0"><i class="bi bi-calendar-range"></i> Payment Installments</h6>';
                        html += '</div>';
                        html += '<div class="card-body">';
                        html += '<div class="table-responsive">';
                        html += '<table class="table table-bordered table-hover">';
                        html += '<thead class="table-light">';
                        html += '<tr><th>Installment</th><th>Type</th><th>Amount (TZS)</th></tr>';
                        html += '</thead>';
                        html += '<tbody>';
                        
                        let installmentTotal = 0;
                        fee.installments.forEach(function(installment) {
                            installmentTotal += parseFloat(installment.amount || 0);
                            html += '<tr>';
                            html += '<td><strong>' + (installment.installment_name || 'N/A') + '</strong></td>';
                            html += '<td><span class="badge bg-info">' + (installment.installment_type || 'N/A') + '</span></td>';
                            html += '<td class="text-success fw-bold">TZS ' + parseFloat(installment.amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</td>';
                            html += '</tr>';
                        });
                        
                        html += '</tbody>';
                        html += '<tfoot class="table-light">';
                        html += '<tr><th colspan="2">Total</th><th class="text-primary">TZS ' + installmentTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</th></tr>';
                        html += '</tfoot>';
                        html += '</table>';
                        html += '</div>';
                        html += '<div class="mt-2">';
                        html += '<small class="text-muted">';
                        if (fee.allow_partial_payment) {
                            html += '<i class="bi bi-check-circle text-success"></i> Partial payments are allowed';
                        } else {
                            html += '<i class="bi bi-x-circle text-danger"></i> Full installment amount must be paid (no partial payments)';
                        }
                        html += '</small>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                    } else {
                        // No installments - show message
                        html += '<div class="card mb-3 border-warning">';
                        html += '<div class="card-body">';
                        html += '<div class="alert alert-warning mb-0">';
                        html += '<i class="bi bi-exclamation-triangle"></i> <strong>Full Payment Required</strong><br>';
                        html += 'This fee must be paid in full. No installment plan is available.';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                    }
                    
                    // Other Fees Details Section (only for Other Fees)
                    if (feeType === 'Other Fees' && fee.other_fee_details && fee.other_fee_details.length > 0) {
                        html += '<div class="card mb-3">';
                        html += '<div class="card-header bg-warning text-dark">';
                        html += '<h6 class="mb-0"><i class="bi bi-list-ul"></i> Other Fees Breakdown</h6>';
                        html += '</div>';
                        html += '<div class="card-body">';
                        html += '<div class="table-responsive">';
                        html += '<table class="table table-bordered table-hover">';
                        html += '<thead class="table-light">';
                        html += '<tr><th>Item Name</th><th>Description</th><th>Amount (TZS)</th></tr>';
                        html += '</thead>';
                        html += '<tbody>';
                        
                        let otherFeesTotal = 0;
                        fee.other_fee_details.forEach(function(detail) {
                            otherFeesTotal += parseFloat(detail.amount || 0);
                            html += '<tr>';
                            html += '<td><strong>' + (detail.fee_detail_name || 'N/A') + '</strong></td>';
                            html += '<td>' + (detail.description || '-') + '</td>';
                            html += '<td class="text-warning fw-bold">TZS ' + parseFloat(detail.amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</td>';
                            html += '</tr>';
                        });
                        
                        html += '</tbody>';
                        html += '<tfoot class="table-light">';
                        html += '<tr><th colspan="2">Total Other Fees</th><th class="text-primary">TZS ' + otherFeesTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</th></tr>';
                        html += '</tfoot>';
                        html += '</table>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                    }
                    
                    $('#viewFeeContent').html(html);
                    $('#viewFeeModal').modal('show');
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load fee details'
                });
            }
        });
    });

        // Condition row for edit modal
        function createEditConditionRow(condition = null, feeIndex = null, nestedInFee = false) {
            const condId = condition ? condition.conditionID : (Date.now() + Math.floor(Math.random() * 1000));
            const prefix = nestedInFee
                ? `fees[${feeIndex}][conditions][${condId}]`
                : `conditions[${condId}]`;
            return `
                <div class="condition-row bg-white p-3 border rounded-0 mb-3" data-cond-id="${condId}">
                    <input type="hidden" name="${prefix}[id]" value="${condition ? condition.conditionID : ''}">
                    <div class="row g-2 align-items-end mb-2">
                        <div class="col-md-5">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Condition Name *</label>
                            <input type="text" class="form-control form-control-sm" name="${prefix}[name]" value="${condition ? condition.condition_name : ''}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Amount *</label>
                            <input type="number" class="form-control form-control-sm" name="${prefix}[amount]" value="${condition ? condition.discount_amount : ''}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Type</label>
                            <select class="form-select form-select-sm" name="${prefix}[type]">
                                <option value="Fixed" ${condition && condition.discount_type === 'Fixed' ? 'selected' : ''}>Fixed</option>
                                <option value="Percentage" ${condition && condition.discount_type === 'Percentage' ? 'selected' : ''}>Percentage</option>
                            </select>
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-condition-row" title="Delete Condition">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label mb-1 fw-bold small text-primary-custom">Description (Optional)</label>
                            <textarea class="form-control form-control-sm" name="${prefix}[description]" rows="1" placeholder="Why this discount?">${condition ? (condition.description || '') : ''}</textarea>
                        </div>
                    </div>
                </div>
            `;
        }

    // Edit Fee Button Click
    $(document).on('click', '.edit-fee-btn', function() {
        const feeID = $(this).data('fee-id');
        showOverlay("Loading details...");
        
        $.get("{{ url('get_fee') }}/" + feeID, function(response) {
            hideOverlay();
            if (response.success) {
                const fee = response.fee;
                $('#edit_fee_id').val(fee.feeID);
                $('#edit_fee_class_select').val(fee.classID);
                $('#edit_single_fee_bank_account').val(fee.bank_account_id || '');
                $('#edit_fee_name').val(fee.fee_name);
                $('#edit_must_start_pay').prop('checked', fee.must_start_pay == 1);
                $('#edit_fee_amount').val(fee.amount);
                $('#edit_deadline_amount').val(fee.payment_deadline_amount || '');
                $('#edit_deadline_date').val(fee.payment_deadline_date);
                $('#edit_fee_duration_select').val(fee.duration);
                
                // Populate Conditions
                const editConditionsContainer = $('#edit_conditions_container');
                editConditionsContainer.empty();
                const activeConditions = fee.fee_conditions && fee.fee_conditions.filter(c => c.status === 'Active');
                
                if (activeConditions && activeConditions.length > 0) {
                    $('#edit_has_conditions').prop('checked', true);
                    $('#edit_conditions_details').show();
                    activeConditions.forEach(cond => {
                        editConditionsContainer.append(createEditConditionRow(cond));
                    });
                } else {
                    $('#edit_has_conditions').prop('checked', false);
                    $('#edit_conditions_details').hide();
                }
                
                $('#edit_fee_description').val(fee.description || '');
                $('#editFeeModal').modal('show');
            }
        }).fail(function() {
            hideOverlay();
            Swal.fire('Error', 'Failed to load fee details', 'error');
        });
    });

    // Toggle condition in edit modal
    $('#edit_has_conditions').on('change', function() {
        const container = $('#edit_conditions_container');
        if ($(this).is(':checked')) {
            $('#edit_conditions_details').slideDown();
            if (container.children().length === 0) {
                container.append(createEditConditionRow());
            }
        } else {
            $('#edit_conditions_details').slideUp();
        }
    });

    $(document).on('click', '#add_edit_condition_btn', function() {
        $('#edit_conditions_container').append(createEditConditionRow());
    });

    // Open Assign Fee Modal
    window.openAssignFeeModal = function() {
        $('#addFeeForm')[0].reset();
        $('#fee_class_select').val(''); // Reset class selection
        $('#addFeeModal').modal('show');
    };

    // Edit Fee Form Submission
    $('#editFeeForm').on('submit', function(e) {
        e.preventDefault();

        if (!validateFeeClassMode(
            '#edit_fee_class_select',
            'single',
            '#editSingleClassModeConflict',
            '#editFeeForm'
        )) {
            return;
        }
        
        let formData = $(this).serializeArray();

        const feeID = $('#edit_fee_id').val();
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        const modal = $('#editFeeModal');
        
        // Show loading state
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Updating...');
        
        // Show loading overlay
        showOverlay("Saving changes...");
        
        // Disable all form inputs during submission
        modal.find('input, select, textarea').prop('disabled', true);
        
        console.log('Sending update request to server...');
        
        $.ajax({
            url: `/update_fee/${feeID}`,
            method: 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: function() {
                console.log('Update request sent, waiting for response...');
            },
            success: function(response) {
                console.log('Server response received:', response);
                
                if (response && response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Fee updated successfully',
                        timer: 2500,
                        showConfirmButton: true,
                        confirmButtonColor: '#940000'
                    }).then((result) => {
                        modal.modal('hide');
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning!',
                        text: response.message || 'Updated but received no definitive response',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error occurred:', xhr, status, error);
                
                let errorMessage = 'Failed to update fee. Please try again.';
                
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        errorMessage = errors.join('<br>');
                    }
                } else if (xhr.status === 0) {
                    errorMessage = 'No server connection. Please check your internet.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error. Please contact administrator.';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage,
                    confirmButtonColor: '#940000'
                });
            },
            complete: function() {
                console.log('Update request completed');
                // Hide loading overlay
                hideOverlay();
                // Re-enable form inputs
                modal.find('input, select, textarea').prop('disabled', false);
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });

    // Delete Service Fee group (same fee across one or more classes)
    $(document).on('click', '.delete-service-fee-group-btn', function() {
        const feeIds = $(this).data('fee-ids');
        const feeName = $(this).data('fee-name');
        const deleteBtn = $(this);

        Swal.fire({
            title: 'Are you sure?',
            text: `Delete service fee "${feeName}" for all linked classes?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (!result.isConfirmed) return;

            const originalHtml = deleteBtn.html();
            deleteBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

            $.ajax({
                url: '{{ route("delete_service_fee_group") }}',
                method: 'DELETE',
                dataType: 'json',
                data: {
                    fee_ids: feeIds,
                    _token: $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response && response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message || 'Service fee deleted successfully',
                            timer: 2000,
                            showConfirmButton: true,
                            confirmButtonColor: '#940000'
                        }).then(() => location.reload());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: (response && response.message) ? response.message : 'Failed to delete service fee',
                            confirmButtonColor: '#940000'
                        });
                        deleteBtn.prop('disabled', false).html(originalHtml);
                    }
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete service fee';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: msg,
                        confirmButtonColor: '#940000'
                    });
                    deleteBtn.prop('disabled', false).html(originalHtml);
                }
            });
        });
    });

    // Delete Fee Button Click
    $(document).on('click', '.delete-fee-btn', function() {
        const feeID = $(this).data('fee-id');
        const feeName = $(this).data('fee-name');
        const deleteBtn = $(this);
        
        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to delete "${feeName}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading on button
                const originalHtml = deleteBtn.html();
                deleteBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                
                console.log('Sending delete request to server...');
                
                $.ajax({
                    url: `/delete_fee/${feeID}`,
                    method: 'DELETE',
                    dataType: 'json',
                    beforeSend: function() {
                        console.log('Delete request sent, waiting for response...');
                    },
                    success: function(response) {
                        console.log('Server response received:', response);
                        
                        if (response && response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message || 'Fee deleted successfully',
                                timer: 2000,
                                showConfirmButton: true,
                                confirmButtonColor: '#940000'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Warning!',
                                text: response.message || 'Attempted to delete but received no definitive response',
                                confirmButtonColor: '#940000'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error occurred:', xhr, status, error);
                        
                        let errorMessage = 'Failed to delete fee. Please try again.';
                        
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 0) {
                            errorMessage = 'No server connection. Please check your internet.';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error. Please contact administrator.';
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            html: errorMessage,
                            confirmButtonColor: '#940000'
                        });
                    },
                    complete: function() {
                        console.log('Delete request completed');
                        deleteBtn.prop('disabled', false).html(originalHtml);
                    }
                });
            }
        });
    });

        // View Installment Button Click - For individual fee
        $(document).on('click', '.view-installment-btn', function() {
            const feeID = $(this).data('fee-id');
            const feeType = $(this).data('fee-type');
            
            $('#viewInstallmentContent').html('<div class="text-center py-5"><div class="spinner-border text-primary-custom" role="status"></div><p class="mt-3">Loading...</p></div>');
            $('#viewInstallmentModal').modal('show');
            
            // Get fee details with installments
            $.ajax({
                url: `/get_fee/${feeID}`,
                method: 'GET',
                success: function(feeResponse) {
                    if (feeResponse.success) {
                        const fee = feeResponse.fee;
                        $('#installmentClassName').text(fee.fee_name);
                        
                        // Use installments from fee response if available
                        let installments = [];
                        if (feeResponse.fee && feeResponse.fee.installments) {
                            installments = feeResponse.fee.installments;
                        } else if (feeResponse.installments) {
                            installments = feeResponse.installments;
                        }
                        
                        // Process installments
                        const response = { success: true, installments: installments };
                        if (response.success) {
                            let html = '';
                            
                            if (response.installments && response.installments.length > 0) {
                                // Sort installments by installment_number
                                response.installments.sort(function(a, b) {
                                    return (a.installment_number || 0) - (b.installment_number || 0);
                                });
                                
                                html += '<div class="table-responsive">';
                                html += '<table class="table table-bordered table-hover mb-0">';
                                html += '<thead style="background-color: #940000; color: white;">';
                                html += '<tr>';
                                html += '<th style="width: 60%; color: white;">Installment</th>';
                                html += '<th style="width: 40%; color: white;" class="text-end">Amount (TZS)</th>';
                                html += '</tr>';
                                html += '</thead>';
                                html += '<tbody>';
                                
                                let total = 0;
                                response.installments.forEach(function(inst) {
                                    const amount = parseFloat(inst.amount || 0);
                                    total += amount;
                                    
                                    html += '<tr>';
                                    html += '<td><strong>' + (inst.installment_name || 'N/A') + '</strong></td>';
                                    html += '<td class="text-end"><strong>' + amount.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0}) + '/=</strong></td>';
                                    html += '</tr>';
                                });
                                
                                html += '</tbody>';
                                html += '<tfoot class="table-light">';
                                html += '<tr>';
                                html += '<th class="text-end">Total:</th>';
                                html += '<th class="text-end text-primary">' + total.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0}) + '/=</th>';
                                html += '</tr>';
                                html += '</tfoot>';
                                html += '</table>';
                                html += '</div>';
                            } else {
                                html = '<div class="alert alert-warning mb-0">';
                                html += '<i class="bi bi-exclamation-triangle"></i> No installments allowed';
                                html += '</div>';
                            }
                            
                            $('#viewInstallmentContent').html(html);
                        } else {
                            $('#viewInstallmentContent').html('<div class="alert alert-danger">Failed to retrieve installments. ' + (response.message || '') + '</div>');
                        }
                    } else {
                        $('#viewInstallmentContent').html('<div class="alert alert-danger">Failed to retrieve fee details.</div>');
                    }
                },
                error: function(xhr) {
                    $('#viewInstallmentContent').html('<div class="alert alert-danger">Failed to retrieve fee details.</div>');
                }
            });
        });

        // Edit Class Fees Button Click - Opens Add Fee Modal with class pre-selected (for empty classes)
        $(document).on('click', '.edit-class-fees-btn', function() {
            const classID = $(this).data('class-id');
            $('#fee_class_select').val(classID);
            $('#addFeeModal').modal('show');
    });

        // Reset forms when modals are closed
        $('#addFeeModal').on('hidden.bs.modal', function() {
            $('#addFeeForm')[0].reset();
        });
        
        $('#editFeeModal').on('hidden.bs.modal', function() {
            $('#editFeeForm')[0].reset();
        });

        // Export PDF, multi-class checkboxes, then generate
        function runFeesStructurePdfExport(classIDs, classLabel) {
            let url = '{{ route("admin.export_fees_structure_pdf") }}';
            const params = [];
            (classIDs || []).forEach(function(id) {
                if (id) params.push('classIDs[]=' + encodeURIComponent(id));
            });
            if (params.length) {
                url += '?' + params.join('&');
            }

            const safeName = (classLabel || 'All_Classes').replace(/\s+/g, '_').replace(/[^\w\-]+/g, '');

            $('#downloadProgressModal').modal('show');
            $('#pdfProgressBar').css('width', '0%');
            $('#pdfProgressPercent').text('0%');

            let progress = 0;
            const interval = setInterval(function() {
                if (progress < 95) {
                    let inc = 2 + Math.random() * 5;
                    progress += inc;
                    if (progress > 95) progress = 95;

                    $('#pdfProgressBar').css('width', progress + '%');
                    $('#pdfProgressPercent').text(Math.round(progress) + '%');
                }
            }, 300);

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Server error: ' + response.statusText);
                    return response.blob();
                })
                .then(blob => {
                    clearInterval(interval);
                    $('#pdfProgressBar').css('width', '100%');
                    $('#pdfProgressPercent').text('100%');

                    setTimeout(() => {
                        const downloadUrl = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.style.display = 'none';
                        a.href = downloadUrl;

                        const timestamp = new Date().toISOString().slice(0, 10);
                        a.download = `Fees_Structure_${safeName}_${timestamp}.pdf`;

                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(downloadUrl);
                        document.body.removeChild(a);

                        setTimeout(() => {
                            $('#downloadProgressModal').modal('hide');
                        }, 500);
                    }, 400);
                })
                .catch(error => {
                    clearInterval(interval);
                    $('#downloadProgressModal').modal('hide');
                    Swal.fire({
                        icon: 'error',
                        title: 'Export Failed',
                        text: 'Failed to generate PDF. ' + error.message,
                        confirmButtonColor: '#940000'
                    });
                    console.error('PDF Export Error:', error);
                });
        }

        function syncExportPdfSelectAllState() {
            const total = $('.export-pdf-class-cb').length;
            const checked = $('.export-pdf-class-cb:checked').length;
            $('#exportPdfSelectAllClasses').prop('checked', total > 0 && checked === total);
        }

        $(document).on('change', '#exportPdfSelectAllClasses', function() {
            $('.export-pdf-class-cb').prop('checked', $(this).is(':checked'));
        });

        $(document).on('change', '.export-pdf-class-cb', function() {
            syncExportPdfSelectAllState();
        });

        $(document).on('click', '#exportPdfBtn, #exportPdfBtn_Exp', function(e) {
            if (e) e.preventDefault();
            $('.export-pdf-class-cb').prop('checked', true);
            syncExportPdfSelectAllState();
            $('#exportFeesPdfClassModal').modal('show');
        });

        $(document).on('click', '#confirmExportFeesPdfBtn', function(e) {
            if (e) e.preventDefault();

            const selected = $('.export-pdf-class-cb:checked');
            const total = $('.export-pdf-class-cb').length;

            if (selected.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Select Class',
                    text: 'Please select at least one class.',
                    confirmButtonColor: '#940000'
                });
                return;
            }

            const classIDs = selected.map(function() { return $(this).val(); }).get();
            const names = selected.map(function() { return $(this).data('class-name'); }).get();
            const allSelected = selected.length === total;
            const classLabel = allSelected
                ? 'All Classes'
                : (names.length <= 3 ? names.join(' + ') : (names.length + ' Classes'));

            $('#exportFeesPdfClassModal').modal('hide');
            setTimeout(function() {
                // If all selected, send no filter (all classes)
                runFeesStructurePdfExport(allSelected ? [] : classIDs, classLabel);
            }, 300);
        });

        // Export Excel Function
        $(document).on('click', '#exportExcelBtn, #exportExcelBtn_Exp', function(e) {
            if (e) e.preventDefault();
            // Get school name from blade variables
            const schoolName = '{{ $schoolName }}';
            
            // Collect fee data directly from table
            const feesData = [];
            
            let currentClassName = '';
            
            $('table tbody tr').each(function() {
                // Check for "No fees"
                if ($(this).text().includes('No fees assigned')) return;
                
                let row = {
                    className: '',
                    feeName: '',
                    amount: '',
                    deadline: ''
                };
                
                let hasClassColumn = $(this).find('td[rowspan]').length > 0;
                
                if (hasClassColumn) {
                    let classCell = $(this).find('td[rowspan]').clone();
                    classCell.find('div.mt-2').remove(); // Remove total block
                    currentClassName = classCell.text().trim();
                }
                
                row.className = currentClassName;
                
                // Fee Name
                let feeNameCell;
                if (hasClassColumn) {
                    feeNameCell = $(this).find('td').eq(1);
                } else {
                    feeNameCell = $(this).find('td').eq(0);
                }
                let feeName = feeNameCell.find('span.fw-bold').text().trim();
                let feeDesc = feeNameCell.find('small.text-muted').text().trim();
                row.feeName = feeName + (feeDesc ? ' (' + feeDesc + ')' : '');
                
                // Amount
                let amountCell;
                if (hasClassColumn) {
                    amountCell = $(this).find('td').eq(2);
                } else {
                    amountCell = $(this).find('td').eq(1);
                }
                row.amount = amountCell.text().trim();
                
                // Deadline
                let deadlineCell;
                if (hasClassColumn) {
                    deadlineCell = $(this).find('td').eq(3);
                } else {
                    deadlineCell = $(this).find('td').eq(2);
                }
                row.deadline = deadlineCell.text().trim();
                
                feesData.push(row);
            });
            
            // Prepare data with header
            const data = [];
            
            // Add school name (centered)
            data.push([schoolName]);
            data.push(['FEES STRUCTURE FOR ALL CLASSES']);
            data.push(['']); // Empty row
            
            // Create headers
            const tableHeaders = ['Class', 'Fee Name', 'Amount', 'Deadline'];
            data.push(tableHeaders);
            
            // Add data rows
            feesData.forEach(function(row) {
                data.push([row.className, row.feeName, row.amount, row.deadline]);
            });
            
            // Add footer row
            const totalText = $('table tfoot strong.text-primary-custom').text().trim();
            data.push(['', '', 'TOTAL', totalText]);
            
            // Create workbook
            const wb = XLSX.utils.book_new();
            
            // Create worksheet
            const ws = XLSX.utils.aoa_to_sheet(data);
            
            // Set column widths
            ws['!cols'] = [
                { wch: 15 }, // Class
                { wch: 40 }, // Fee Name
                { wch: 20 }, // Amount
                { wch: 20 }  // Deadline
            ];
            
            // Merge cells for header
            if (!ws['!merges']) ws['!merges'] = [];
            ws['!merges'].push({ s: { r: 0, c: 0 }, e: { r: 0, c: tableHeaders.length - 1 } }); // School name
            ws['!merges'].push({ s: { r: 1, c: 0 }, e: { r: 1, c: tableHeaders.length - 1 } }); // Title
            
            // Style header cells
            if (ws['A1']) {
                ws['A1'].s = { font: { bold: true, sz: 16 }, alignment: { horizontal: 'center' } };
            }
            if (ws['A2']) {
                ws['A2'].s = { font: { bold: true, sz: 14 }, alignment: { horizontal: 'center' } };
            }
            
            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, 'Fees Structure');
            
            // Save file
            XLSX.writeFile(wb, 'Fees_Structure_' + new Date().toISOString().split('T')[0] + '.xlsx');
        });

        // ==================== FEE CONDITION MANAGEMENT ====================
        
        let allStudentsForClass = [];
        let selectedStudentIDs = new Set();
        let allConditionsData = []; // Store full condition objects including assigned students

        // Open Condition Modal
        $(document).on('click', '#openConditionModalBtn, #openConditionModalBtn_Exp', function(e) {
            if (e) e.preventDefault();
            $('#assignConditionModal').modal('show');
        });

        // On Class selection in Condition Modal
        $('#condition_class_select').on('change', function() {
            const classID = $(this).val();
            if (!classID) {
                $('#conditions_container, #students_selection_container').hide();
                $('#no_class_placeholder').show();
                return;
            }

            $('#no_class_placeholder').hide();
            showOverlay("Loading...");

            // Load Conditions and Students for this class (Active enrollments / header year)
            Promise.all([
                $.get("{{ url('get_class_conditions') }}/" + classID),
                $.get("{{ url('get_class_students') }}/" + classID)
            ]).then(([conditionsRes, studentsRes]) => {
                hideOverlay();

                if (studentsRes.success === false || studentsRes.error_code === 'no_academic_year') {
                    Swal.fire('Academic year required', studentsRes.message || 'Select an academic year in the header.', 'warning');
                    $('#conditions_container, #students_selection_container').hide();
                    $('#no_class_placeholder').show();
                    return;
                }
                
                // 1. Store and Render Conditions
                allConditionsData = conditionsRes.conditions || [];
                renderConditions(allConditionsData);
                
                // 2. Setup Students
                allStudentsForClass = studentsRes.students || [];
                selectedStudentIDs.clear();
                $('#selectAllStudents').prop('checked', false);
                renderStudents(allStudentsForClass, studentsRes.error_code);
                
                $('#conditions_container, #students_selection_container').fadeIn();
                updateAssignmentUI();
            }).catch(err => {
                hideOverlay();
                const msg = (err && err.responseJSON && err.responseJSON.message)
                    ? err.responseJSON.message
                    : 'Failed to load data for this class';
                Swal.fire('Error', msg, 'error');
                $('#conditions_container, #students_selection_container').hide();
                $('#no_class_placeholder').show();
            });
        });

        function renderConditions(conditions) {
            const container = $('#class_conditions_list');
            container.empty();

            if (!conditions || conditions.length === 0) {
                container.append('<div class="alert alert-warning small">No conditional fees defined for this class yet. Define them in the "Assign Fee to Class" modal.</div>');
                return;
            }

            conditions.forEach(cond => {
                const discountText = cond.discount_type === 'Percentage' ? cond.discount_amount + '%' : 'TZS ' + parseFloat(cond.discount_amount).toLocaleString();
                const assignedCount = cond.assigned_student_ids ? cond.assigned_student_ids.length : 0;
                
                container.append(`
                    <div class="list-group-item list-group-item-action flex-column align-items-start border-info bg-light-info mb-2">
                        <div class="form-check">
                            <input class="form-check-input condition-checkbox" type="checkbox" value="${cond.conditionID}" id="cond_${cond.conditionID}">
                            <label class="form-check-label w-100" for="cond_${cond.conditionID}">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <h6 class="mb-1 fw-bold text-primary-custom small">${cond.condition_name}</h6>
                                    <span class="badge badge-primary-custom small">${assignedCount} Assigned</span>
                                </div>
                                <p class="mb-1 small">
                                    <strong>Fee:</strong> ${cond.fee.fee_name}<br>
                                    <strong>Discount:</strong> <span class="badge bg-success">${discountText} OFF</span>
                                </p>
                            </label>
                        </div>
                    </div>
                `);
            });
        }

        function renderStudents(students, errorCode) {
            const body = $('#students_list_body');
            body.empty();

            if (!students || students.length === 0) {
                const emptyMsg = errorCode === 'no_active_enrollments'
                    ? 'No Active enrollments for this class in the selected academic year.'
                    : 'No Active enrollments found for this class.';
                body.append(`<tr><td colspan="3" class="text-center py-3 text-muted">${emptyMsg}</td></tr>`);
                return;
            }

            students.forEach(student => {
                const isSelected = selectedStudentIDs.has(parseInt(student.studentID));
                const canAssign = student.can_assign !== false;
                body.append(`
                    <tr class="${canAssign ? '' : 'table-secondary text-muted'}">
                        <td>
                            <div class="form-check">
                                <input class="form-check-input student-assignment-checkbox" type="checkbox" value="${student.studentID}" ${isSelected ? 'checked' : ''} ${canAssign ? '' : 'disabled'} data-name="${student.first_name} ${student.last_name}">
                            </div>
                        </td>
                        <td class="small fw-bold">${student.first_name} ${student.middle_name || ''} ${student.last_name}</td>
                        <td class="small text-muted">${student.admission_number || '-'}</td>
                    </tr>
                `);
            });
        }

        // Handle Condition selection change
        $(document).on('change', '.condition-checkbox', function() {
            const checkedConditions = $('.condition-checkbox:checked').map(function() { return parseInt($(this).val()); }).get();
            
            // Clear current set and rebuild it based on all checked conditions
            selectedStudentIDs.clear();
            
            checkedConditions.forEach(condID => {
                const cond = allConditionsData.find(c => c.conditionID === condID);
                if (cond && cond.assigned_student_ids) {
                    cond.assigned_student_ids.forEach(sid => selectedStudentIDs.add(parseInt(sid)));
                }
            });
            
            // Re-render student list to show checked checkboxes
            renderStudents(allStudentsForClass);
            updateAssignmentUI();
        });

        // Student Search
        $('#student_search_input').on('keyup', function() {
            const term = $(this).val().toLowerCase();
            const filtered = allStudentsForClass.filter(s => 
                (s.first_name + ' ' + (s.middle_name || '') + ' ' + s.last_name).toLowerCase().includes(term) ||
                (s.admission_number || '').toLowerCase().includes(term)
            );
            renderStudents(filtered);
        });

        // Select All Students
        $('#selectAllStudents').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.student-assignment-checkbox:visible').each(function() {
                const id = parseInt($(this).val());
                if (isChecked) selectedStudentIDs.add(id);
                else selectedStudentIDs.delete(id);
                $(this).prop('checked', isChecked);
            });
            updateAssignmentUI();
        });

        // Individual Student Toggle
        $(document).on('change', '.student-assignment-checkbox', function() {
            const id = parseInt($(this).val());
            if ($(this).is(':checked')) {
                selectedStudentIDs.add(id);
            } else {
                selectedStudentIDs.delete(id);
                $('#selectAllStudents').prop('checked', false);
            }
            updateAssignmentUI();
        });

        function updateAssignmentUI() {
            const selectedCount = selectedStudentIDs.size;
            const conditionsCount = $('.condition-checkbox:checked').length;
            
            $('#selected_students_count').text(`${selectedCount} students selected`);
            
            // Render names
            const names = [];
            selectedStudentIDs.forEach(id => {
                const student = allStudentsForClass.find(s => s.studentID === id);
                if (student) names.push(student.first_name + ' ' + student.last_name);
            });
            $('#selected_students_names').text(names.length > 0 ? names.join(', ') : 'None selected');

            // Enable/Disable Save button
            $('#saveConditionBtn').prop('disabled', selectedCount === 0 || conditionsCount === 0);
        }

        // Toggle condition in edit modal
        $('#edit_has_condition').on('change', function() {
            if ($(this).is(':checked')) {
                $('#edit_condition_details').slideDown();
                $('#edit_condition_name, #edit_discount_amount').prop('required', true);
            } else {
                $('#edit_condition_details').slideUp();
                $('#edit_condition_name, #edit_discount_amount').prop('required', false);
            }
        });

        // Handle Condition Form Submission
        $('#assignConditionForm').on('submit', function(e) {
            e.preventDefault();
            
            const studentIDsArray = Array.from(selectedStudentIDs);
            const conditionIDs = $('.condition-checkbox:checked').map(function() { return $(this).val(); }).get();
            const classID = $('#condition_class_select').val();

            showOverlay('Saving assignments...');

            $.ajax({
                url: "{{ route('assign_students_to_conditions') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    classID: classID,
                    studentIDs: studentIDsArray,
                    conditionIDs: conditionIDs
                },
                success: function(response) {
                    hideOverlay();
                    if (response.success) {
                        $('#assignConditionModal').modal('hide');
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonColor: '#940000'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', 'Failed to save assignments: ' + (xhr.responseJSON?.message || 'Unknown error'), 'error');
                },
                complete: function() {
                    hideOverlay();
                }
            });
        });
        // Agreement Modal Logic
        let classStudentsForAgreement = [];
        let classFeesForAgreement = [];

        $(document).on('click', '#openAgreementModalBtn, #openAgreementModalBtn_Exp', function(e) {
            if (e) e.preventDefault();
            $('#agreementModal').modal('show');
        });

        $(document).on('click', '.manage-multi-agreement-btn', function() {
            const classID = $(this).data('class-id');
            $('#agreementModal').modal('show');
            window.setTimeout(function() {
                $('#agreement_class_select').val(String(classID)).trigger('change');
            }, 250);
        });

        $('#agreement_class_select').on('change', function() {
            const classID = $(this).val();
            if (!classID) {
                $('#agreement_placeholder').removeClass('d-none');
                $('#agreement_results_container').addClass('d-none');
                $('#agreement_search_block, #agreement_save_actions').addClass('d-none');
                return;
            }

            $('#agreement_target_class_name').text($(this).find('option:selected').text());
            showOverlay("Loading data...");

            // Fetch students, fees and existing agreements (Active enrollments / header year)
            Promise.all([
                $.get("{{ url('get_class_students') }}/" + classID),
                $.get("{{ url('get_class_fees') }}/" + classID),
                $.get("{{ url('get_existing_agreements') }}/" + classID)
            ]).then(([studentsRes, feesRes, agreementsRes]) => {
                hideOverlay();

                if (studentsRes.success === false || studentsRes.error_code === 'no_academic_year') {
                    Swal.fire('Academic year required', studentsRes.message || 'Select an academic year in the header.', 'warning');
                    $('#agreement_placeholder').removeClass('d-none');
                    $('#agreement_results_container, #agreement_search_block, #agreement_save_actions').addClass('d-none');
                    return;
                }

                classStudentsForAgreement = studentsRes.students || [];
                classFeesForAgreement = feesRes.fees || [];
                const existingAgreements = agreementsRes.agreements || [];
                const emptyCode = studentsRes.error_code || agreementsRes.error_code || null;
                
                $('#agreement_student_count').text(classStudentsForAgreement.length + ' Students');
                $('#agreement_placeholder').addClass('d-none');
                $('#agreement_results_container').removeClass('d-none');
                $('#agreement_search_block, #agreement_save_actions').removeClass('d-none');
                
                renderAgreementStudents(classStudentsForAgreement, existingAgreements, emptyCode);
            }).catch(err => {
                hideOverlay();
                const msg = (err && err.responseJSON && err.responseJSON.message)
                    ? err.responseJSON.message
                    : 'Failed to load class data';
                Swal.fire('Error', msg, 'error');
                $('#agreement_placeholder').removeClass('d-none');
                $('#agreement_results_container, #agreement_search_block, #agreement_save_actions').addClass('d-none');
            });
        });

        function renderAgreementStudents(students, existingAgreements = [], emptyCode = null) {
            const container = $('#agreement_students_list');
            container.empty();

            if (students.length === 0) {
                const emptyMsg = emptyCode === 'no_active_enrollments'
                    ? 'No Active enrollments for this class in the selected academic year.'
                    : 'No students found matching your search.';
                container.html(`<div class="alert alert-info border-0 rounded-0">${emptyMsg}</div>`);
                return;
            }

            students.forEach(student => {
                // Find all agreements for this student
                const studentAgreements = existingAgreements.filter(a => String(a.studentID) === String(student.studentID));
                const hasAgreements = studentAgreements.length > 0;
                
                const name = `${student.first_name} ${student.middle_name || ''} ${student.last_name}`;
                const card = `
                    <div class="student-agreement-card border bg-white mb-2 p-0 overflow-hidden shadow-sm" data-id="${student.studentID}">
                        <div class="p-3 d-flex align-items-center justify-content-between cursor-pointer student-header" style="background: ${hasAgreements ? 'linear-gradient(135deg, #FFF0F0 0%, #FFFFFF 100%)' : 'linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%)'};">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input student-check" type="checkbox" data-id="${student.studentID}" ${hasAgreements ? 'checked' : ''}>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">${name}</h6>
                                    <small class="text-muted">Adm No: ${student.admission_number || 'N/A'}</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge ${hasAgreements ? 'bg-primary-custom text-white' : 'bg-white text-primary-custom border border-primary-custom'} small ${hasAgreements ? '' : 'd-none'}" id="agreement_count_${student.studentID}">${studentAgreements.length} Agreement${studentAgreements.length !== 1 ? 's' : ''}</span>
                                <i class="bi bi-chevron-down text-muted transition-icon"></i>
                            </div>
                        </div>
                        
                        <div class="student-details p-3 border-top" style="display: ${hasAgreements ? 'block' : 'none'}; background: #fafafa;">
                            <p class="small fw-bold text-primary-custom mb-3 border-bottom pb-1">
                                <i class="bi bi-list-check me-1"></i> Class Fees - Select to Override
                            </p>
                            <div class="row g-2">
                                ${classFeesForAgreement.map(fee => {
                                    const ag = studentAgreements.find(a => String(a.feeID) === String(fee.feeID));
                                    const amount = ag ? parseFloat(ag.agreed_amount).toFixed(0) : '';
                                    
                                    return `
                                        <div class="col-12 fee-agreement-line mb-1 border bg-white transition-all ${ag ? 'border-primary-custom shadow-sm' : ''}">
                                            <div class="d-flex justify-content-between align-items-center p-2 cursor-pointer fee-toggle-header">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi ${ag ? 'bi-caret-down-fill text-dark' : 'bi-caret-right-fill text-primary-custom'} me-2 fee-caret"></i>
                                                    <span class="small fw-bold text-dark">${fee.fee_name}</span>
                                                    <span class="badge ms-2 ${fee.account_mode === 'multi' ? 'bg-primary-custom text-white' : 'bg-light text-dark border'}">
                                                        ${fee.account_mode === 'multi' ? 'Multi Account' : 'Single Account'}
                                                    </span>
                                                </div>
                                                <span class="badge bg-light text-dark border extra-small">Std: TZS ${parseFloat(fee.amount).toLocaleString()}</span>
                                            </div>
                                            
                                            <div class="fee-input-section p-3 border-top bg-light" style="display: ${ag ? 'block' : 'none'};">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-white text-primary-custom border-primary-custom fw-bold">Agreed Amount (TZS)</span>
                                                    <input type="number" class="form-control border-primary-custom agreed-amount-input" 
                                                           data-student-id="${student.studentID}" 
                                                           data-fee-id="${fee.feeID}"
                                                           data-had-agreement="${ag ? '1' : '0'}"
                                                           placeholder="Enter negotiated amount..." 
                                                           value="${amount}"
                                                           min="0" step="1000">
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-2">
                                                    <small class="text-muted extra-small">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        Custom price for this student only.${fee.account_mode === 'multi' && fee.account_display ? ' Control number account: ' + fee.account_display + '.' : ''}
                                                    </small>
                                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 extra-small clear-agreement-btn">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                    </div>
                `;
                container.append(card);
            });
        }

        // Toggle student cards
        $(document).on('click', '.student-header', function(e) {
            if ($(e.target).hasClass('form-check-input')) return;
            
            const card = $(this).closest('.student-agreement-card');
            const details = card.find('.student-details');
            const icon = $(this).find('.transition-icon');
            const checkbox = card.find('.student-check');

            details.slideToggle(200);
            icon.toggleClass('bi-chevron-down bi-chevron-up');
            
            // Auto check if opening
            if (details.css('display') === 'none') {
                checkbox.prop('checked', true);
            }
        });

        // Toggle Fee sections
        $(document).on('click', '.fee-toggle-header', function() {
            const section = $(this).closest('.fee-agreement-line').find('.fee-input-section');
            const caret = $(this).find('.fee-caret');
            
            section.slideToggle(150);
            caret.toggleClass('bi-caret-right-fill bi-caret-down-fill text-primary-custom text-dark');
            $(this).closest('.fee-agreement-line').toggleClass('border-primary-custom shadow-sm');
        });

        $(document).on('click', '.clear-agreement-btn', function() {
            $(this).closest('.fee-input-section').find('.agreed-amount-input').val('');
            updateAgreementBadgeInternal($(this).closest('.student-agreement-card'));
        });

        $(document).on('input', '.agreed-amount-input', function() {
            updateAgreementBadgeInternal($(this).closest('.student-agreement-card'));
        });

        function updateAgreementBadgeInternal(card) {
            const studentID = card.data('id');
            const count = card.find('.agreed-amount-input').filter(function() { return $(this).val() !== ''; }).length;
            const badge = $(`#agreement_count_${studentID}`);
            
            if (count > 0) {
                badge.removeClass('d-none').text(`${count} Agreement${count > 1 ? 's' : ''}`);
            } else {
                badge.addClass('d-none');
            }
        }

        $(document).on('change', '.student-check', function() {
            const details = $(this).closest('.student-agreement-card').find('.student-details');
            if ($(this).is(':checked')) {
                details.slideDown(200);
            } else {
                details.slideUp(200);
            }
        });

        $('#agreement_student_search').on('input', function() {
            const term = $(this).val().toLowerCase();
            const filtered = classStudentsForAgreement.filter(s => 
                (s.first_name + ' ' + (s.middle_name || '') + ' ' + s.last_name).toLowerCase().includes(term) ||
                (s.admission_number || '').toLowerCase().includes(term)
            );
            renderAgreementStudents(filtered);
        });

        $('#save_agreements_btn').on('click', function() {
            const agreements = [];
            $('.agreed-amount-input').each(function() {
                const val = $(this).val();
                const hadAgreement = String($(this).data('had-agreement') || '0') === '1';
                if (val !== '' && val !== null) {
                    agreements.push({
                        studentID: $(this).data('student-id'),
                        feeID: $(this).data('fee-id'),
                        amount: val,
                        clear: 0
                    });
                } else if (hadAgreement) {
                    // Cleared input for a previously saved agreement
                    agreements.push({
                        studentID: $(this).data('student-id'),
                        feeID: $(this).data('fee-id'),
                        amount: '',
                        clear: 1
                    });
                }
            });

            if (agreements.length === 0) {
                Swal.fire('Info', 'No agreed amounts entered to save.', 'info');
                return;
            }

            const saveBtn = $(this);
            const originalText = saveBtn.html();

            saveBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...');
            showOverlay("Saving...");

            $.ajax({
                url: "{{ route('store_fee_agreements') }}",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    classID: $('#agreement_class_select').val(),
                    agreements: agreements
                },
                success: function(response) {
                    hideOverlay();
                    saveBtn.prop('disabled', false).html(originalText);
                    if (response.success) {
                        Swal.fire({
                            title: 'Agreements Saved!',
                            text: response.message || 'Balances updated.',
                            icon: 'success',
                            confirmButtonColor: '#940000'
                        });
                    }
                },
                error: function(xhr) {
                    hideOverlay();
                    saveBtn.prop('disabled', false).html(originalText);
                    Swal.fire('Error', 'Failed to save. ' + (xhr.responseJSON?.message || ''), 'error');
                },
                complete: function() {
                    hideOverlay();
                    saveBtn.prop('disabled', false).html(originalText);
                }
            });
        });

        // ==================== SPONSOR ASSIGNMENT LOGIC ====================
        let classStudentsForSponsor = [];

        function loadSponsors(selectedId = null) {
            $.get("{{ route('get_sponsors') }}", function(res) {
                if (res.success) {
                    let html = '<option value="">Choose a sponsor...</option>';
                    res.sponsors.forEach(function(sp) {
                        html += `<option value="${sp.sponsorID}" ${selectedId == sp.sponsorID ? 'selected' : ''}>${sp.sponsor_name} (${sp.status})</option>`;
                    });
                    $('#sponsor_select').html(html);
                }
            });
        }

        $('#openSponsorModalBtn, #openSponsorModalBtn_Exp').on('click', function(e) {
            if (e) e.preventDefault();
            e.preventDefault();
            loadSponsors();
            // Reset modal
            $('#sponsor_class_select').val('').prop('disabled', true);
            $('#sponsor_students_container').hide();
            $('#no_sponsor_class_placeholder').show();
            // Show modal
            $('#assignSponsorModal').modal('show');
        });

        $('#addNewSponsorBtn').on('click', function() {
            // Option to add directly without leaving
            $('#addSponsorInlineForm')[0].reset();
            $('#addSponsorInlineModal').modal('show');
        });

        $('#addSponsorInlineForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#submitInlineSponsorBtn');
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm"></i> Saving...');
            
            $.ajax({
                url: '{{ route("sponsors.store") }}',
                method: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    btn.prop('disabled', false).html(originalHtml);
                    if (res.success) {
                        $('#addSponsorInlineModal').modal('hide');
                        Swal.fire({
                            icon: 'success', title: 'Sponsor Created',
                            text: res.message, timer: 1500, showConfirmButton: false
                        });
                        // reload sponsors and select the new one
                        loadSponsors(res.sponsor.sponsorID);
                        $('#sponsor_class_select').prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(originalHtml);
                    Swal.fire('Error', xhr.responseJSON?.message || 'Failed to save sponsor', 'error');
                }
            });
        });

        $('#sponsor_select').on('change', function() {
            if ($(this).val()) {
                $('#sponsor_class_select').prop('disabled', false);
                if ($('#sponsor_class_select').val()) {
                    $('#sponsor_class_select').trigger('change');
                }
            } else {
                $('#sponsor_class_select').val('').prop('disabled', true);
                $('#sponsor_students_container').hide();
                $('#no_sponsor_class_placeholder').show();
            }
        });

        $('#sponsor_class_select').on('change', function() {
            const classID = $(this).val();
            const sponsorID = $('#sponsor_select').val();
            
            if (!classID || !sponsorID) {
                $('#sponsor_students_container').hide();
                $('#no_sponsor_class_placeholder').show();
                return;
            }

            showOverlay("Loading students...");
            $('#saveSponsorAssignmentBtn').prop('disabled', true);
            
            $.get("{{ url('get_class_students') }}/" + classID, function(res) {
                hideOverlay();
                if (res.success === false || res.error_code === 'no_academic_year') {
                    Swal.fire('Academic year required', res.message || 'Select an academic year in the header.', 'warning');
                    return;
                }
                if (res.success) {
                    classStudentsForSponsor = res.students || [];
                    renderSponsorStudents(classStudentsForSponsor, sponsorID, res.error_code);
                    $('#no_sponsor_class_placeholder').hide();
                    $('#sponsor_students_container').show();
                    $('#saveSponsorAssignmentBtn').prop('disabled', classStudentsForSponsor.length === 0);
                } else {
                    Swal.fire('Error', 'Failed to load students', 'error');
                }
            }).fail(function(xhr) {
                hideOverlay();
                Swal.fire('Error', xhr.responseJSON?.message || 'Failed to load students', 'error');
            });
        });

        function renderSponsorStudents(students, sponsorID, errorCode) {
            const container = $('#sponsor_students_list');
            container.empty();
            let assignedCount = 0;

            if (students.length === 0) {
                const emptyMsg = errorCode === 'no_active_enrollments'
                    ? 'No Active enrollments for this class in the selected academic year.'
                    : 'No students found.';
                container.html(`<tr><td colspan="4" class="text-center text-muted py-3">${emptyMsg}</td></tr>`);
            } else {
                students.forEach(function(student) {
                    // Pre-check if assigned to THIS sponsor
                    const isAssignedToThisSponsor = (String(student.sponsor_id) === String(sponsorID));
                    const isAssignedToOtherSponsor = student.sponsor_id && !isAssignedToThisSponsor;
                    
                    if (isAssignedToThisSponsor) assignedCount++;
                    
                    const pct = isAssignedToThisSponsor ? student.sponsorship_percentage : 100;

                    const row = `
                        <tr class="${isAssignedToOtherSponsor ? 'table-light' : ''}">
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center align-items-center m-0 p-0">
                                    <input class="form-check-input m-0 shadow-none sponsor-student-check" 
                                        type="checkbox" 
                                        value="${student.studentID}" 
                                        ${isAssignedToThisSponsor ? 'checked' : ''}
                                        style="position: static; transform: scale(1.1);">
                                </div>
                            </td>
                            <td>
                                ${student.first_name} ${student.middle_name || ''} ${student.last_name}
                                ${isAssignedToOtherSponsor ? '<br><small class="badge bg-warning-light text-dark extra-small">Sponsored by another</small>' : ''}
                            </td>
                            <td>${student.admission_number || 'N/A'}</td>
                            <td>
                                <div class="input-group input-group-sm flex-nowrap" style="min-width: 80px;">
                                    <input type="number" 
                                        class="form-control sponsor-student-pct" 
                                        min="1" max="100" 
                                        value="${pct}"
                                        ${isAssignedToThisSponsor ? '' : 'disabled'}>
                                    <span class="input-group-text px-1">%</span>
                                </div>
                            </td>
                        </tr>
                    `;
                    container.append(row);
                });
            }

            updateSponsorSelectionCount();
        }

        $(document).on('change', '.sponsor-student-check', function() {
            const tr = $(this).closest('tr');
            const pctInput = tr.find('.sponsor-student-pct');
            // Toggle PCT input
            if ($(this).is(':checked')) {
                pctInput.prop('disabled', false);
            } else {
                pctInput.prop('disabled', true);
            }
            updateSponsorSelectionCount();
            
            // Uncheck SelectAll if all not selected
            const total = $('.sponsor-student-check').length;
            const checked = $('.sponsor-student-check:checked').length;
            $('#selectAllSponsorStudents').prop('checked', total === checked && total > 0);
        });

        $('#selectAllSponsorStudents').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.sponsor-student-check').prop('checked', isChecked).trigger('change');
        });

        function updateSponsorSelectionCount() {
            const count = $('.sponsor-student-check:checked').length;
            $('#selected_sponsor_count').text(`${count} students assigned`);
        }

        $('#sponsor_student_search').on('input', function() {
            const term = $(this).val().toLowerCase();
            $('#sponsor_students_list tr').each(function() {
                if ($(this).text().toLowerCase().indexOf(term) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        $('#assignSponsorForm').on('submit', function(e) {
            e.preventDefault();
            
            const sponsorID = $('#sponsor_select').val();
            const classID = $('#sponsor_class_select').val();
            const assignments = [];
            
            $('.sponsor-student-check:checked').each(function() {
                const tr = $(this).closest('tr');
                const studentID = $(this).val();
                const pct = tr.find('.sponsor-student-pct').val() || 100;
                
                assignments.push({
                    studentID: studentID,
                    percentage: pct
                });
            });

            const btn = $('#saveSponsorAssignmentBtn');
            const origHtml = btn.html();
            btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm"></i> Saving...');
            showOverlay('Saving Assignments...');
            
            $.ajax({
                url: "{{ route('assign_sponsor_students') }}",
                method: "POST",
                data: {
                    sponsorID: sponsorID,
                    classID: classID,
                    assignments: assignments
                },
                success: function(res) {
                    hideOverlay();
                    btn.prop('disabled', false).html(origHtml);
                    if (res.success) {
                        $('#assignSponsorModal').modal('hide');
                        Swal.fire('Success', res.message, 'success');
                    } else {
                        Swal.fire('Error', res.message || 'Error occurred', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'An error occurred', 'error');
                },
                complete: function() {
                    hideOverlay();
                    btn.prop('disabled', false).html(origHtml);
                }
            });
        });

    }



    // Init
    if (typeof jQuery !== 'undefined') {
        jQuery(document).ready(function() {
            initFeesManagement();
        });
    } else {
        window.addEventListener('load', () => { if (typeof jQuery !== 'undefined') initFeesManagement(); });
    }
})();
</script>
@endpush
