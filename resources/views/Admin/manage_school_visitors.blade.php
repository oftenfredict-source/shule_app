@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : (Session::get('user_type') === 'Staff' ? 'layouts.admin_corp' : 'layouts.teacher_corp'))
@section('title', 'School Visitors - ShuleXpert')
@section('page_title', 'School Visitors')
@section('page_breadcrumb', 'School Visitors')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* ===== School Visitors - premium (Century Gothic, black text, #940000 accents) ===== */
    .sx-sv-page,
    .sx-sv-page .card,
    .sx-sv-page .btn,
    .sx-sv-page .form-control,
    .sx-sv-page .form-select,
    .sx-sv-page .table,
    .sx-sv-modal,
    .sx-sv-modal .btn,
    .sx-sv-modal .form-control,
    .sx-sv-modal .form-select,
    .sx-sv-action-menu {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-sv-page,
    .sx-sv-page .section-title,
    .sx-sv-page .form-label,
    .sx-sv-page .card-body,
    .sx-sv-page .table,
    .sx-sv-page .table th,
    .sx-sv-page .table td,
    .sx-sv-page small,
    .sx-sv-page .text-muted,
    .sx-sv-page p,
    .sx-sv-page label,
    .sx-sv-page strong,
    .sx-sv-page .visitor-suggest-item,
    .sx-sv-page .visitor-suggest-item small {
        color: #000 !important;
    }
    .sx-sv-page .btn,
    .sx-sv-page .form-control,
    .sx-sv-page .form-select,
    .sx-sv-modal .btn,
    .sx-sv-modal .form-control,
    .sx-sv-modal .form-select,
    .sx-sv-modal .input-group-text { border-radius: 0 !important; }

    .sx-sv-page .section-title { font-weight: 700; font-size: 1.05rem; margin-bottom: 0; }

    /* Panels */
    .sx-sv-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-sv-panel .card-body { padding: 1rem 1.15rem 1.25rem; }

    /* Stat cards */
    .sx-sv-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.95rem 1rem;
        height: 100%;
    }
    .sx-sv-stat .stat-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #000 !important;
        margin-bottom: 0.25rem;
    }
    .sx-sv-stat .stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #940000 !important;
        margin: 0;
        line-height: 1.2;
    }

    /* Tabs */
    .sx-sv-page .visitor-tabs {
        border-bottom: 2px solid #f0e4e4;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }
    .sx-sv-page .visitor-tabs .nav-link {
        cursor: pointer;
        color: #000 !important;
        border: 0;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        font-weight: 700;
        padding: 0.65rem 1rem;
        margin-bottom: -2px;
        background: transparent;
    }
    .sx-sv-page .visitor-tabs .nav-link i { color: #940000 !important; margin-right: 4px; }
    .sx-sv-page .visitor-tabs .nav-link:hover { background: #fff8f8; }
    .sx-sv-page .visitor-tabs .nav-link.active {
        background: #fff5f5;
        border-bottom-color: #940000;
        color: #000 !important;
    }

    /* Toolbar */
    .sx-sv-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.95rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-sv-toolbar .sx-sv-btns { display: flex; flex-wrap: wrap; gap: 0.5rem; }

    /* Form controls */
    .sx-sv-page .form-label,
    .sx-sv-modal .form-label { font-size: 0.84rem; font-weight: 700; margin-bottom: 0.35rem; }
    .sx-sv-page .form-control,
    .sx-sv-page .form-select,
    .sx-sv-modal .form-control,
    .sx-sv-modal .form-select {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
        background-color: #fff;
    }
    .sx-sv-modal textarea.form-control { min-height: 80px; }
    .sx-sv-page .form-control:focus,
    .sx-sv-page .form-select:focus,
    .sx-sv-modal .form-control:focus,
    .sx-sv-modal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.2);
    }
    .sx-sv-modal .form-control.is-invalid { border-color: #dc3545; }
    .sx-sv-err {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.82rem;
        color: #dc3545 !important;
    }
    .sx-sv-page .form-control.is-invalid { border-color: #dc3545; }
    .sx-sv-dest { display: flex; flex-direction: column; gap: 0.4rem; min-width: 160px; }
    .sx-sv-type-pills { display: grid; grid-template-columns: 1fr 1fr; gap: 0.3rem; }
    .sx-sv-type-pill {
        border: 1px solid #e8d5d5; background: #fff; color: #444; font-size: 0.75rem; font-weight: 700;
        padding: 0.35rem 0.3rem; cursor: pointer; line-height: 1.1;
    }
    .sx-sv-type-pill.is-active { background: #940000; border-color: #940000; color: #fff; }
    .sx-sv-host-readonly { font-size: 0.84rem; line-height: 1.35; }
    .sx-sv-host-chip {
        display: inline-block; background: #fff5f5; border: 1px solid #f0d6d6; color: #940000;
        font-size: 0.72rem; font-weight: 700; padding: 0.1rem 0.4rem; margin-bottom: 0.15rem;
    }

    /* Buttons */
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
    .sx-sv-page .btn-light {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
        font-weight: 600;
    }
    .sx-sv-page .btn-light:hover { background: #fff5f5 !important; }
    .sx-sv-page .btn-danger,
    .sx-sv-page .btn-out {
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-sv-page .btn-out {
        background: #b45309 !important;
        border-color: #b45309 !important;
    }
    .sx-sv-page .btn-out:hover { background: #92400e !important; border-color: #92400e !important; }
    .sx-sv-modal .btn-secondary {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
    }
    .sx-sv-modal .btn-secondary:hover { background: #fff5f5 !important; color: #940000 !important; }

    /* Loading bar */
    .form-loading {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid rgba(148, 0, 0, 0.25);
        background: rgba(148, 0, 0, 0.05);
        margin-bottom: 12px;
    }
    .form-progress {
        position: relative;
        flex: 1;
        height: 8px;
        background: #f0f0f0;
        overflow: hidden;
    }
    .form-progress::after {
        content: "";
        position: absolute;
        left: -40%;
        width: 40%;
        height: 100%;
        background: #940000;
        animation: sxSvProgressSlide 1.1s linear infinite;
    }
    @keyframes sxSvProgressSlide {
        0% { left: -40%; }
        100% { left: 100%; }
    }

    /* Tables */
    .sx-sv-page .sx-sv-table {
        width: 100% !important;
        border-color: #f0e4e4;
        margin-bottom: 0;
    }
    .sx-sv-page .sx-sv-table thead th {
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
    }
    .sx-sv-page .sx-sv-table tbody td {
        vertical-align: middle;
        color: #000 !important;
        border-color: #f0e4e4 !important;
        padding: 0.8rem 0.85rem;
        background: #fff;
    }
    .sx-sv-page .sx-sv-table tbody tr:nth-child(even) td { background: #fcfcfc; }
    .sx-sv-page .sx-sv-table tbody tr:hover td { background: #fff8f8; }
    #visitorTable { min-width: 1180px; }
    #visitorListTable { min-width: 1280px; }
    .sx-sv-col-name { min-width: 230px; }
    .sx-sv-col-contact { min-width: 170px; }
    .sx-sv-col-wide { min-width: 170px; }
    .sx-sv-name { font-weight: 800; color: #000 !important; line-height: 1.35; white-space: normal; }
    .sx-sv-sub { display: block; font-size: 0.8rem; color: #000 !important; opacity: 0.75; margin-top: 2px; }
    .sx-sv-record-wrap { min-height: 280px; }
    .sx-sv-table td .form-control { width: 100%; }

    /* Signature */
    .signature-box {
        border: 1px dashed rgba(148, 0, 0, 0.4);
        height: 70px;
        width: 100%;
        min-width: 150px;
        background: #fff;
        touch-action: none;
        user-select: none;
        cursor: crosshair;
    }

    /* Suggestions */
    .visitor-suggest-wrap { position: relative; }
    .visitor-suggest-list {
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        z-index: 30;
        background: #fff;
        border: 1px solid #d0d0d0;
        max-height: 220px;
        overflow-y: auto;
        display: none;
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }
    .visitor-suggest-list.show { display: block; }
    .visitor-suggest-item {
        display: block;
        width: 100%;
        text-align: left;
        border: 0;
        background: #fff;
        padding: 8px 10px;
        cursor: pointer;
        font-size: 0.85rem;
    }
    .visitor-suggest-item:hover,
    .visitor-suggest-item:focus { background: #fff5f5; }
    .visitor-suggest-item small { display: block; font-size: 0.75rem; opacity: 0.75; }

    /* Badges: solid bg + white text (GXON white-badge rule) */
    .sx-sv-badge,
    .sx-sv-page .sx-sv-badge.badge {
        display: inline-block !important;
        border-radius: 0 !important;
        font-weight: 800 !important;
        font-size: 0.74rem !important;
        letter-spacing: 0.03em;
        padding: 0.4rem 0.65rem !important;
        border: 0 !important;
        line-height: 1.2 !important;
        white-space: nowrap;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-sv-badge-green { background: #198754 !important; }
    .sx-sv-badge-grey  { background: #6c757d !important; }
    .sx-sv-badge-dark  { background: #212529 !important; }
    .sx-sv-badge-amber { background: #b45309 !important; }

    /* 3-dot action menu */
    .sx-sv-action-dropdown { position: relative; display: inline-block; }
    .sx-sv-action-toggle {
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
    .sx-sv-action-toggle:hover,
    .sx-sv-action-dropdown.show .sx-sv-action-toggle { background: #f5f5f5; border-color: #940000; }
    .sx-sv-action-menu {
        display: none;
        position: fixed;
        min-width: 190px;
        background: #fff;
        border: 1px solid #dee2e6;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        z-index: 1070;
        padding: 4px 0;
    }
    .sx-sv-action-menu.show { display: block; }
    .sx-sv-action-menu .dropdown-item {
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
    .sx-sv-action-menu .dropdown-item:hover { background: #f5f5f5; color: #940000 !important; }
    .sx-sv-action-menu .dropdown-item i { color: #940000 !important; width: 16px; text-align: center; }
    .sx-sv-action-menu .dropdown-item.text-danger,
    .sx-sv-action-menu .dropdown-item.text-danger i { color: #dc3545 !important; }

    /* ===== Premium modals (white header, kicker, footer always visible) ===== */
    .sx-sv-modal { z-index: 1080 !important; pointer-events: auto !important; }
    .sx-sv-modal .modal-dialog {
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
        display: flex;
        pointer-events: auto !important;
    }
    .sx-sv-modal .modal-content {
        border: 0 !important;
        border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        color: #000 !important;
        max-height: calc(100vh - 2rem);
        display: flex !important;
        flex-direction: column;
        width: 100%;
        overflow: hidden;
        pointer-events: auto !important;
    }
    .sx-sv-modal form.sx-sv-form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    .sx-sv-modal .modal-header {
        background: #fff !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    .sx-sv-modal .sx-reg-kicker {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.2rem;
    }
    .sx-sv-modal .modal-title {
        color: #000 !important;
        font-weight: 700;
        font-size: 1.15rem;
        margin: 0;
    }
    .sx-sv-modal .modal-title i { color: #940000 !important; }
    .sx-sv-modal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: none !important;
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    .sx-sv-modal .modal-body,
    .sx-sv-modal .modal-body label,
    .sx-sv-modal .modal-body p,
    .sx-sv-modal .modal-body small,
    .sx-sv-modal .modal-body .text-muted,
    .sx-sv-modal .modal-body strong { color: #000 !important; }
    .sx-sv-modal .modal-body .text-danger,
    .sx-sv-modal .modal-body .sx-sv-err { color: #dc3545 !important; }
    .sx-sv-modal .sx-sv-info {
        background: #fff5f5;
        border: 1px solid #f0dada;
        border-left: 4px solid #940000;
        padding: 0.7rem 0.9rem;
        color: #000 !important;
        font-weight: 600;
    }
    .sx-sv-modal .modal-footer {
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
    .sx-sv-modal .sx-sv-sec-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #000 !important;
        padding-bottom: 0.4rem;
        margin: 0.25rem 0 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-sv-modal .sx-sv-sec-title i { color: #940000 !important; margin-right: 4px; }

    @media (max-width: 768px) {
        .sx-sv-page .visitor-tabs .nav-link { font-size: 0.9rem; padding: 8px 10px; }
        .signature-box { height: 60px; }
    }
</style>

<div class="sx-sv-page">

    {{-- Stats (today's visitors, computed from the loaded data) --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-sm-6">
            <div class="sx-sv-stat">
                <span class="stat-label">Today's Visitors</span>
                <p class="stat-value" id="statTodayTotal">0</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="sx-sv-stat">
                <span class="stat-label">Currently Inside</span>
                <p class="stat-value" id="statTodayInside">0</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="sx-sv-stat">
                <span class="stat-label">Signed Out</span>
                <p class="stat-value" id="statTodayOut">0</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="sx-sv-stat">
                <span class="stat-label">Not Yet Signed In</span>
                <p class="stat-value" id="statTodayPending">0</p>
            </div>
        </div>
    </div>

    <div class="card sx-sv-panel">
        <div class="card-body">
            <ul class="nav visitor-tabs">
                <li class="nav-item">
                    <a class="nav-link active" data-target="#section-record-visitors" href="#">
                        <i class="bi bi-pencil-square"></i> Record School Visitor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-target="#section-view-visitors" href="#">
                        <i class="bi bi-list-ul"></i> View / Manage Visitors
                    </a>
                </li>
            </ul>

            <div>
                {{-- ===== Record visitors (today) ===== --}}
                <div id="section-record-visitors" class="visitor-section">
                    <div class="sx-sv-toolbar">
                        <div class="section-title"><i class="bi bi-person-lines-fill me-1" style="color:#940000;"></i> Record Visitors (Today)</div>
                    </div>
                    <div class="form-loading" id="recordLoading">
                        <span><i class="bi bi-hourglass-split" style="color:#940000;"></i> Loading...</span>
                        <div class="form-progress"></div>
                    </div>
                    <form id="visitorForm">
                        <div class="table-responsive sx-sv-record-wrap">
                            <table class="table table-hover align-middle sx-sv-table" id="visitorTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th class="sx-sv-col-name">Name</th>
                                        <th class="sx-sv-col-contact">Phone / Email</th>
                                        <th class="sx-sv-col-wide">Occupation / Institution</th>
                                        <th class="sx-sv-col-wide">Reason for Visit</th>
                                        <th class="sx-sv-col-wide">Office</th>
                                        <th class="sx-sv-col-wide">Person Sought</th>
                                        <th>Signature</th>
                                        <th>Sign In / Out</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="visitorTableBody">
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mt-3">
                            <button type="button" class="btn btn-light" id="addVisitorRow">
                                <i class="bi bi-plus-circle"></i> Add Row
                            </button>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bi bi-save"></i> Save Visitors
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ===== View / manage visitors ===== --}}
                <div id="section-view-visitors" class="visitor-section" style="display:none;">
                    <div class="sx-sv-toolbar">
                        <div class="section-title"><i class="bi bi-people-fill me-1" style="color:#940000;"></i> View / Manage Visitors</div>
                    </div>
                    <div class="form-loading" id="viewLoading">
                        <span><i class="bi bi-hourglass-split" style="color:#940000;"></i> Loading...</span>
                        <div class="form-progress"></div>
                    </div>
                    <form id="visitorFilterForm" class="mb-3">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-2 col-sm-6">
                                <label class="form-label" for="visitorDateFrom">From</label>
                                <input type="date" class="form-control" name="date_from" id="visitorDateFrom">
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <label class="form-label" for="visitorDateTo">To</label>
                                <input type="date" class="form-control" name="date_to" id="visitorDateTo">
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button type="submit" class="btn btn-primary-custom w-100">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn btn-light w-100" type="button" id="selectAllBtn">
                                    Select All
                                </button>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <button class="btn btn-primary-custom w-100" type="button" id="openSmsModal">
                                    <i class="bi bi-envelope"></i> Send SMS
                                </button>
                            </div>
                            <div class="col-md-2 col-sm-12">
                                <label class="form-label" for="visitorListSearch">Search</label>
                                <input type="search" class="form-control" id="visitorListSearch" placeholder="Name, phone, reason...">
                            </div>
                        </div>
                        <div class="mt-2" id="smsLimitInfo">SMS limit: 200 / month</div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle sx-sv-table" id="visitorListTable">
                            <thead>
                                <tr>
                                    <th style="width:40px;"><input type="checkbox" id="selectAllVisitors"></th>
                                    <th>Date</th>
                                    <th class="sx-sv-col-name">Name</th>
                                    <th class="sx-sv-col-contact">Phone / Email</th>
                                    <th class="sx-sv-col-wide">Occupation</th>
                                    <th class="sx-sv-col-wide">Reason</th>
                                    <th>Office</th>
                                    <th>Person Sought</th>
                                    <th>Sign In</th>
                                    <th>Sign Out</th>
                                    <th>Status</th>
                                    <th>Signature</th>
                                    <th class="text-center" style="width:80px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="visitorListBody">
                                <tr>
                                    <td colspan="13" class="text-center text-muted">No data loaded.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        Selected recipients: <strong id="smsRecipientCountInline">0</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Visitor Modal -->
<div class="modal fade sx-sv-modal" id="editVisitorModal" tabindex="-1" aria-labelledby="editVisitorModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Visitors</div>
                    <h5 class="modal-title" id="editVisitorModalLabel"><i class="bi bi-pencil-square"></i> Edit Visitor</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editVisitorForm" class="sx-sv-form">
                <div class="modal-body">
                    <input type="hidden" name="visitorID" id="editVisitorID">
                    <div class="sx-sv-sec-title"><i class="bi bi-person"></i> Visitor Information</div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="editVisitorName">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="editVisitorName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editVisitorContact">Phone / Email</label>
                            <input type="text" class="form-control" name="contact" id="editVisitorContact" placeholder="255712345678 or email">
                            <small class="text-muted">Phone format: 255 + 9 digits (e.g., 255712345678)</small>
                            <div class="sx-sv-err" id="editVisitorContact_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editVisitorOccupation">Occupation / Institution</label>
                            <input type="text" class="form-control" name="occupation" id="editVisitorOccupation">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editVisitorReason">Reason</label>
                            <input type="text" class="form-control" name="reason" id="editVisitorReason">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editVisitorOffice">Office Visited</label>
                            <input type="text" class="form-control" name="office_visited" id="editVisitorOffice">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-circle"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Send SMS Modal -->
<div class="modal fade sx-sv-modal" id="smsModal" tabindex="-1" aria-labelledby="smsModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Visitors</div>
                    <h5 class="modal-title" id="smsModalLabel"><i class="bi bi-envelope"></i> Send SMS to Visitors</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="smsForm" class="sx-sv-form">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="smsMessage">Message (max 163 chars, no emojis)</label>
                        <textarea class="form-control" name="message" id="smsMessage" rows="3" maxlength="163" required>{{ $schoolName ?? 'School' }}: </textarea>
                        <small class="text-muted">Characters: <span id="smsCharCount">0</span>/163</small>
                    </div>
                    <div class="sx-sv-info">
                        Selected recipients: <span id="smsRecipientCount">0</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-send"></i> Send SMS</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var labels = {
        saved: 'Saved',
        successTitle: 'Success',
        failedTitle: 'Failed',
        failedSave: 'Failed to save visitors.',
        loading: 'Loading...',
        signedIn: 'Signed in',
        signedOut: 'Signed out',
        signIn: 'Sign In',
        signOut: 'Sign Out',
        officePrompt: 'Select office…',
        pickPerson: 'Select person…',
        teacher: 'Teacher',
        staff: 'Staff',
        noOffice: '-',
        searchHint: 'Type name or phone to search previous visitors',
        completed: 'Completed',
        noMatch: 'No previous visitor found',
        loadingPeople: 'Loading…',
        noPeople: 'No people found'
    };
    var TODAY = @json(date('Y-m-d'));
    var SMS_PREFIX = @json(($schoolName ?? 'School') . ': ');
    var visitOffices = @json($visitOffices ?? []);
    var ROUTES = {
        today: @json(route('admin.school_visitors.today')),
        store: @json(route('admin.school_visitors.store')),
        signIn: @json(route('admin.school_visitors.sign_in')),
        signOut: @json(route('admin.school_visitors.sign_out')),
        search: @json(route('admin.school_visitors.search')),
        hosts: @json(route('admin.school_visitors.hosts')),
        list: @json(route('admin.school_visitors.list')),
        update: @json(route('admin.school_visitors.update')),
        remove: @json(route('admin.school_visitors.delete')),
        sms: @json(route('admin.school_visitors.sms'))
    };

    // ===== Modal helpers (Bootstrap 5, hard unlock, z-index 1080) =====
    var MODAL_IDS = ['editVisitorModal', 'smsModal'];

    function hardUnlock() {
        document.querySelectorAll('.modal-backdrop').forEach(function (b) { b.remove(); });
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('padding-right');
        document.body.style.removeProperty('overflow');
    }

    function anyModalOpen() {
        return !!document.querySelector('.modal.show');
    }

    // Move modals to <body> so they are never trapped under the layout wrappers
    MODAL_IDS.forEach(function (id) {
        var el = document.getElementById(id);
        if (el && el.parentElement !== document.body) document.body.appendChild(el);
    });

    function openModal(el) {
        if (typeof el === 'string') el = document.getElementById(el);
        if (!el) return;
        if (!anyModalOpen()) hardUnlock();
        if (el.parentElement !== document.body) document.body.appendChild(el);
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el, { backdrop: 'static', keyboard: false }).show();
            el.style.pointerEvents = 'auto';
            el.style.zIndex = '1080';
            return;
        }
        el.classList.add('show');
        el.style.display = 'block';
        el.style.zIndex = '1080';
        el.removeAttribute('aria-hidden');
        document.body.classList.add('modal-open');
    }

    function closeModal(el, hard) {
        if (typeof el === 'string') el = document.getElementById(el);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            var inst = bootstrap.Modal.getInstance(el);
            if (inst) {
                try { inst.hide(); } catch (e) {}
                if (hard) { try { inst.dispose(); } catch (e2) {} }
            }
        }
        if (hard || !(window.bootstrap && bootstrap.Modal)) {
            el.classList.remove('show');
            el.style.display = 'none';
            el.setAttribute('aria-hidden', 'true');
            if (!document.querySelectorAll('.modal.show').length) hardUnlock();
        }
        setTimeout(function () { if (!anyModalOpen()) hardUnlock(); }, 450);
    }

    // Fallback dismiss handling (only when bootstrap JS is not available)
    if (!(window.bootstrap && bootstrap.Modal)) {
        document.addEventListener('click', function (e) {
            var d = e.target.closest('[data-bs-dismiss="modal"]');
            if (d) closeModal(d.closest('.modal'), true);
        });
    }

    MODAL_IDS.forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('hidden.bs.modal', function () {
            if (!anyModalOpen()) hardUnlock();
        });
    });

    // ===== 3-dot action menu (menu is moved to <body> while open so it never gets clipped) =====
    var openMenu = null;

    function closeActionMenus() {
        if (!openMenu) return;
        var menu = openMenu.menu, home = openMenu.home, toggle = openMenu.toggle;
        menu.classList.remove('show');
        if (home && document.body.contains(home)) {
            home.appendChild(menu);
            home.classList.remove('show');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        } else if (menu.parentElement) {
            menu.parentElement.removeChild(menu);
        }
        openMenu = null;
    }

    document.addEventListener('click', function (e) {
        var toggle = e.target.closest('.sx-sv-action-toggle');
        if (toggle) {
            e.preventDefault();
            e.stopPropagation();
            var dropdown = toggle.closest('.sx-sv-action-dropdown');
            var wasOpen = openMenu && openMenu.home === dropdown;
            closeActionMenus();
            if (wasOpen) return;
            var menu = dropdown.querySelector('.sx-sv-action-menu');
            if (!menu) return;
            document.body.appendChild(menu);
            menu.classList.add('show');
            dropdown.classList.add('show');
            toggle.setAttribute('aria-expanded', 'true');
            var r = toggle.getBoundingClientRect();
            var mw = menu.offsetWidth, mh = menu.offsetHeight;
            var left = Math.max(8, Math.min(r.right - mw, window.innerWidth - mw - 8));
            var top = r.bottom + 4;
            if (top + mh > window.innerHeight - 8) top = Math.max(8, r.top - mh - 4);
            menu.style.left = left + 'px';
            menu.style.top = top + 'px';
            openMenu = { menu: menu, home: dropdown, toggle: toggle };
            return;
        }
        // Any other click closes the menu (item handlers are delegated on document and still fire)
        closeActionMenus();
    });
    window.addEventListener('scroll', closeActionMenus, true);
    window.addEventListener('resize', closeActionMenus);

    // ===== Helpers =====
    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatPhone(phone) {
        var cleaned = String(phone || '').replace(/[^0-9]/g, '');
        if (cleaned.length === 10 && cleaned.charAt(0) === '0') return '255' + cleaned.substring(1);
        if (cleaned.length === 9) return '255' + cleaned;
        return cleaned;
    }

    function validatePhone(phone) {
        return /^255\d{9}$/.test(phone);
    }

    // Contact accepts a phone (255 + 9 digits) or an email. "255" alone (untouched default) and blank are allowed.
    // Returns { ok: bool, value: string }
    function normalizeContact(raw) {
        var v = String(raw || '').trim();
        if (v === '' || v === '255') return { ok: true, value: v };
        if (v.indexOf('@') !== -1) return { ok: true, value: v };
        var phone = formatPhone(v);
        if (!validatePhone(phone)) return { ok: false, value: v };
        return { ok: true, value: phone };
    }

    function swalErr(title, text) {
        Swal.fire({ icon: 'error', title: title, text: text, confirmButtonColor: '#940000' });
    }

    // ===== Tabs =====
    var menuLinks = document.querySelectorAll('.visitor-tabs .nav-link');
    var sections = document.querySelectorAll('.visitor-section');

    menuLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            menuLinks.forEach(function (item) { item.classList.remove('active'); });
            link.classList.add('active');
            sections.forEach(function (section) { section.style.display = 'none'; });
            var target = document.querySelector(link.getAttribute('data-target'));
            if (target) target.style.display = 'block';
            if (target && target.id === 'section-record-visitors') loadTodayVisitors();
            if (target && target.id === 'section-view-visitors') loadVisitorList();
        });
    });

    // ===== Signature canvas =====
    function initSignatureCanvas(canvas, hiddenInput) {
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        var drawing = false;

        var rect0 = canvas.getBoundingClientRect();
        canvas.width = rect0.width;
        canvas.height = rect0.height;
        canvas.dataset.blank = canvas.toDataURL('image/png');

        function getPos(e) {
            var rect = canvas.getBoundingClientRect();
            var clientX = e.touches ? e.touches[0].clientX : e.clientX;
            var clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return { x: clientX - rect.left, y: clientY - rect.top };
        }
        function startDraw(e) {
            drawing = true;
            var pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            e.preventDefault();
        }
        function draw(e) {
            if (!drawing) return;
            var pos = getPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 1.5;
            ctx.lineCap = 'round';
            ctx.stroke();
            e.preventDefault();
        }
        function stopDraw() {
            drawing = false;
            if (hiddenInput) hiddenInput.value = canvas.toDataURL('image/png');
        }

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDraw);
        canvas.addEventListener('mouseleave', stopDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        canvas.addEventListener('touchend', stopDraw);
    }

    function wireSignatureRow(row) {
        var canvas = row.querySelector('[data-signature]');
        var hiddenInput = row.querySelector('input[type="hidden"][name="signature[]"]');
        initSignatureCanvas(canvas, hiddenInput);
    }

    // ===== Visitor suggestions =====
    function hideSuggestLists(scope) {
        (scope || document).querySelectorAll('[data-suggest-list]').forEach(function (list) {
            list.classList.remove('show');
            list.innerHTML = '';
        });
    }

    function applyVisitorSuggestion(row, item) {
        if (!row || !item) return;
        var nameInput = row.querySelector('input[name="name[]"]');
        var contactInput = row.querySelector('input[name="contact[]"]');
        var occupationInput = row.querySelector('input[name="occupation[]"]');
        var officeInput = row.querySelector('input[name="office_visited[]"]');
        if (nameInput) nameInput.value = item.name || '';
        if (contactInput) contactInput.value = item.contact || '255';
        if (occupationInput) occupationInput.value = item.occupation || '';
        if (officeInput) officeInput.value = item.officeVisited || officeInput.value || '';
        hideSuggestLists(row);
    }

    function wireVisitorSearch(row) {
        var timer = null;
        var suppressBlurHide = false;
        row.querySelectorAll('.visitor-search-field').forEach(function (input) {
            var wrap = input.closest('.visitor-suggest-wrap');
            var list = wrap ? wrap.querySelector('[data-suggest-list]') : null;
            if (!list) return;

            input.addEventListener('input', function () {
                clearTimeout(timer);
                var q = (input.value || '').trim();
                if (q.length < 2 || (input.dataset.searchField === 'contact' && q.replace(/\D/g, '').length < 4)) {
                    hideSuggestLists(row);
                    return;
                }
                timer = setTimeout(function () {
                    fetch(ROUTES.search + '?q=' + encodeURIComponent(q), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        list.innerHTML = '';
                        if (!data.success || !data.data || data.data.length === 0) {
                            list.innerHTML = '<div class="visitor-suggest-item text-muted">' + labels.noMatch + '</div>';
                            list.classList.add('show');
                            return;
                        }
                        data.data.forEach(function (item) {
                            var btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'visitor-suggest-item';
                            btn.dataset.name = item.name || '';
                            btn.dataset.contact = item.contact || '';
                            btn.dataset.occupation = item.occupation || '';
                            btn.dataset.office = item.officeVisited || '';
                            btn.innerHTML = '<strong>' + escapeHtml(item.name || '') + '</strong><small>' + escapeHtml(item.contact || '') + (item.occupation ? ' &middot; ' + escapeHtml(item.occupation) : '') + '</small>';
                            // mousedown + preventDefault: stop input blur from wiping list before select
                            btn.addEventListener('mousedown', function (e) {
                                e.preventDefault();
                                e.stopPropagation();
                                suppressBlurHide = true;
                                applyVisitorSuggestion(row, {
                                    name: btn.dataset.name,
                                    contact: btn.dataset.contact,
                                    occupation: btn.dataset.occupation,
                                    officeVisited: btn.dataset.office
                                });
                                setTimeout(function () { suppressBlurHide = false; }, 50);
                            });
                            list.appendChild(btn);
                        });
                        list.classList.add('show');
                    })
                    .catch(function () { hideSuggestLists(row); });
                }, 280);
            });

            input.addEventListener('blur', function () {
                setTimeout(function () {
                    if (!suppressBlurHide) hideSuggestLists(row);
                }, 250);
            });
        });
    }

    // ===== Record (today) table =====
    function officeOptionsHtml(selectedKey) {
        var groups = {};
        (visitOffices || []).forEach(function (item) {
            var g = item.group || 'Office';
            if (!groups[g]) groups[g] = [];
            groups[g].push(item);
        });
        var html = '<option value="">' + escapeHtml(labels.officePrompt) + '</option>';
        Object.keys(groups).forEach(function (group) {
            html += '<optgroup label="' + escapeHtml(group) + '">';
            groups[group].forEach(function (item) {
                var sel = selectedKey && selectedKey === item.key ? ' selected' : '';
                html += '<option value="' + escapeHtml(item.key) + '" data-label="' + escapeHtml(item.label) + '"' + sel + '>' + escapeHtml(item.label) + '</option>';
            });
            html += '</optgroup>';
        });
        return html;
    }

    function officeLabelFromKey(key) {
        var found = (visitOffices || []).find(function (o) { return o.key === key; });
        return found ? found.label : (key || '');
    }

    function getHostType(row) {
        var hidden = row.querySelector('input[name="host_type[]"]');
        return (hidden && hidden.value) ? hidden.value : 'teacher';
    }

    function setHostType(row, type) {
        var hidden = row.querySelector('input[name="host_type[]"]');
        if (hidden) hidden.value = type;
        row.querySelectorAll('[data-type-pill]').forEach(function (btn) {
            btn.classList.toggle('is-active', btn.getAttribute('data-type-pill') === type);
        });
    }

    function loadHostsForRow(row) {
        var officeSelect = row.querySelector('[data-office-key]');
        var hostSelect = row.querySelector('[data-host-id]');
        var officeVisited = row.querySelector('input[name="office_visited[]"]');
        if (!hostSelect) return;

        var officeKey = officeSelect ? officeSelect.value : '';
        var hostType = getHostType(row);
        if (officeVisited) officeVisited.value = officeLabelFromKey(officeKey);

        hostSelect.innerHTML = '<option value="">' + escapeHtml(labels.loadingPeople) + '</option>';
        var params = new URLSearchParams();
        if (officeKey) params.set('office', officeKey);
        if (hostType) params.set('type', hostType);

        fetch(ROUTES.hosts + '?' + params.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                var people = (data.success && data.data) ? data.data : [];
                hostSelect.innerHTML = '<option value="">' + escapeHtml(labels.pickPerson) + '</option>';
                if (!people.length) {
                    hostSelect.innerHTML += '<option value="" disabled>' + escapeHtml(labels.noPeople) + '</option>';
                    return;
                }
                people.forEach(function (person) {
                    var opt = document.createElement('option');
                    opt.value = String(person.id);
                    opt.dataset.type = person.type;
                    opt.dataset.phone = person.phone || '';
                    opt.dataset.name = person.name || '';
                    opt.dataset.office = person.office || '';
                    opt.textContent = person.name || '';
                    hostSelect.appendChild(opt);
                });
            })
            .catch(function () {
                hostSelect.innerHTML = '<option value="">' + escapeHtml(labels.noPeople) + '</option>';
            });
    }

    function wireOfficeCell(row) {
        var officeSelect = row.querySelector('[data-office-key]');
        var hostSelect = row.querySelector('[data-host-id]');
        var officeVisited = row.querySelector('input[name="office_visited[]"]');

        row.querySelectorAll('[data-type-pill]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setHostType(row, btn.getAttribute('data-type-pill'));
                loadHostsForRow(row);
            });
        });

        if (officeSelect) {
            officeSelect.addEventListener('change', function () {
                if (officeVisited) officeVisited.value = officeLabelFromKey(officeSelect.value);
                if (officeSelect.value.indexOf('role:') === 0) setHostType(row, 'teacher');
                else if (officeSelect.value.indexOf('profession:') === 0) setHostType(row, 'staff');
                loadHostsForRow(row);
            });
        }

        if (hostSelect) {
            hostSelect.addEventListener('change', function () {
                var selected = hostSelect.options[hostSelect.selectedIndex];
                if (selected && selected.dataset && selected.dataset.type) {
                    setHostType(row, selected.dataset.type);
                }
                if (selected && selected.dataset && selected.dataset.office && officeVisited && !officeVisited.value) {
                    officeVisited.value = selected.dataset.office;
                }
            });
        }

        setHostType(row, getHostType(row) || 'teacher');
        loadHostsForRow(row);
    }

    function hostDisplay(item) {
        if (!item.hostName) return '<span class="text-muted">' + escapeHtml(labels.noOffice) + '</span>';
        var kind = item.hostType === 'staff' ? labels.staff : labels.teacher;
        return '<div class="sx-sv-host-readonly"><span class="sx-sv-host-chip">' + escapeHtml(kind) + '</span><div>' + escapeHtml(item.hostName) + '</div></div>';
    }

    function createEditableRow() {
        var row = document.createElement('tr');
        row.className = 'sx-sv-new-row';
        row.innerHTML =
            '<td><input type="date" class="form-control" value="' + TODAY + '" readonly></td>' +
            '<td class="sx-sv-col-name">' +
                '<div class="visitor-suggest-wrap">' +
                    '<input type="text" class="form-control visitor-search-field" name="name[]" data-search-field="name" placeholder="' + escapeHtml(labels.searchHint) + '" autocomplete="off">' +
                    '<div class="visitor-suggest-list" data-suggest-list></div>' +
                '</div>' +
            '</td>' +
            '<td class="sx-sv-col-contact">' +
                '<div class="visitor-suggest-wrap">' +
                    '<input type="text" class="form-control visitor-search-field" name="contact[]" value="255" data-search-field="contact" autocomplete="off">' +
                    '<div class="visitor-suggest-list" data-suggest-list></div>' +
                '</div>' +
                '<div class="sx-sv-err sx-sv-contact-err"></div>' +
            '</td>' +
            '<td><input type="text" class="form-control" name="occupation[]" data-fill="occupation"></td>' +
            '<td><input type="text" class="form-control" name="reason[]"></td>' +
            '<td>' +
                '<select class="form-select" data-office-key>' + officeOptionsHtml('') + '</select>' +
                '<input type="hidden" name="office_visited[]" value="" data-fill="office">' +
            '</td>' +
            '<td>' +
                '<div class="sx-sv-dest">' +
                    '<div class="sx-sv-type-pills">' +
                        '<button type="button" class="sx-sv-type-pill is-active" data-type-pill="teacher">' + escapeHtml(labels.teacher) + '</button>' +
                        '<button type="button" class="sx-sv-type-pill" data-type-pill="staff">' + escapeHtml(labels.staff) + '</button>' +
                    '</div>' +
                    '<select class="form-select" name="host_id[]" data-host-id><option value="">' + escapeHtml(labels.pickPerson) + '</option></select>' +
                    '<input type="hidden" name="host_type[]" value="teacher">' +
                '</div>' +
            '</td>' +
            '<td>' +
                '<canvas class="signature-box" data-signature></canvas>' +
                '<input type="hidden" name="signature[]">' +
            '</td>' +
            '<td class="text-muted small">-</td>' +
            '<td>' +
                '<button type="button" class="btn btn-sm btn-danger remove-row" title="Remove row">' +
                    '<i class="bi bi-trash"></i>' +
                '</button>' +
            '</td>';
        wireVisitorSearch(row);
        wireOfficeCell(row);
        return row;
    }

    function visitorAttendanceCell(item) {
        var signedIn = item.signedInAt || '';
        var signedOut = item.signedOutAt || '';
        var canSignIn = !signedIn;
        var canSignOut = !!signedIn && !signedOut;
        var actions = '';
        if (canSignIn) {
            actions += '<button type="button" class="btn btn-sm btn-primary-custom visitor-sign-in" data-visitor-id="' + escapeHtml(item.visitorID) + '" data-office="' + escapeHtml(item.officeVisited || '') + '">' + labels.signIn + '</button> ';
        }
        if (canSignOut) {
            actions += '<button type="button" class="btn btn-sm btn-out visitor-sign-out" data-visitor-id="' + escapeHtml(item.visitorID) + '">' + labels.signOut + '</button>';
        }
        if (!canSignIn && !canSignOut) {
            actions = '<span class="badge sx-sv-badge sx-sv-badge-dark">' + labels.completed + '</span>';
        }
        return '' +
            '<div class="small mb-1"><strong>' + labels.signedIn + ':</strong> ' + escapeHtml(signedIn || labels.noOffice) + '</div>' +
            '<div class="small mb-1"><strong>' + labels.signedOut + ':</strong> ' + escapeHtml(signedOut || labels.noOffice) + '</div>' +
            '<div>' + actions + '</div>';
    }

    function updateTodayStats(items) {
        items = items || [];
        var total = items.length;
        var inside = 0, out = 0, pending = 0;
        items.forEach(function (i) {
            if (!i.signedInAt) pending++;
            else if (!i.signedOutAt) inside++;
            else out++;
        });
        var set = function (id, v) { var el = document.getElementById(id); if (el) el.textContent = v; };
        set('statTodayTotal', total);
        set('statTodayInside', inside);
        set('statTodayOut', out);
        set('statTodayPending', pending);
    }

    function renderTodayVisitors(items) {
        var tbody = document.getElementById('visitorTableBody');
        tbody.innerHTML = '';
        updateTodayStats(items);
        if (items && items.length) {
            items.forEach(function (item) {
                var row = document.createElement('tr');
                row.dataset.visitorId = item.visitorID;
                row.dataset.office = item.officeVisited || '';
                row.innerHTML =
                    '<td>' + escapeHtml(item.visitDate || '') + '</td>' +
                    '<td class="sx-sv-col-name"><span class="sx-sv-name">' + escapeHtml(item.name || '') + '</span></td>' +
                    '<td>' + escapeHtml(item.contact || '') + '</td>' +
                    '<td>' + escapeHtml(item.occupation || '') + '</td>' +
                    '<td>' + escapeHtml(item.reason || '') + '</td>' +
                    '<td>' + escapeHtml(item.officeVisited || labels.noOffice) + '</td>' +
                    '<td>' + hostDisplay(item) + '</td>' +
                    '<td>' + (item.signature ? '<img src="' + escapeHtml(item.signature) + '" alt="Signature" style="max-height:50px;">' : 'N/A') + '</td>' +
                    '<td>' + visitorAttendanceCell(item) + '</td>' +
                    '<td><span class="badge sx-sv-badge sx-sv-badge-green">' + labels.saved + '</span></td>';
                tbody.appendChild(row);
            });
        }
        var newRow = createEditableRow();
        tbody.appendChild(newRow);
        wireSignatureRow(newRow);
    }

    function loadTodayVisitors() {
        var loading = document.getElementById('recordLoading');
        if (loading) loading.style.display = 'flex';
        fetch(ROUTES.today, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            renderTodayVisitors(data.success ? data.data : []);
        })
        .catch(function () { renderTodayVisitors([]); })
        .finally(function () {
            if (loading) loading.style.display = 'none';
        });
    }

    document.getElementById('addVisitorRow').addEventListener('click', function () {
        var tbody = document.getElementById('visitorTableBody');
        var row = createEditableRow();
        tbody.appendChild(row);
        wireSignatureRow(row);
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-row')) {
            var row = e.target.closest('tr');
            if (row) row.remove();
        }
    });

    document.getElementById('visitorForm').addEventListener('submit', function (e) {
        e.preventDefault();

        // Validate phone/email contacts (255 + 9 digits, or an email)
        var contactsOk = true;
        document.querySelectorAll('#visitorTableBody tr.sx-sv-new-row').forEach(function (row) {
            var input = row.querySelector('input[name="contact[]"]');
            var err = row.querySelector('.sx-sv-contact-err');
            if (!input) return;
            if (err) { err.style.display = 'none'; err.textContent = ''; }
            input.classList.remove('is-invalid');
            var nameVal = (row.querySelector('input[name="name[]"]').value || '').trim();
            if (nameVal === '') return;
            var res = normalizeContact(input.value);
            if (!res.ok) {
                contactsOk = false;
                input.classList.add('is-invalid');
                if (err) { err.textContent = 'Phone must be 255 followed by 9 digits (e.g., 255712345678) or a valid email'; err.style.display = 'block'; }
            } else {
                input.value = res.value;
            }
        });
        if (!contactsOk) return;

        document.querySelectorAll('[data-signature]').forEach(function (canvas) {
            var hidden = canvas.parentElement.querySelector('input[type="hidden"][name="signature[]"]');
            if (!hidden) return;
            var data = canvas.toDataURL('image/png');
            hidden.value = data !== canvas.dataset.blank ? data : '';
        });
        var formData = new FormData(e.target);
        var loading = document.getElementById('recordLoading');
        if (loading) loading.style.display = 'flex';
        fetch(ROUTES.store, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': CSRF
            },
            body: formData
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.success) {
                Swal.fire({ icon: 'success', title: labels.successTitle, text: data.message, confirmButtonColor: '#940000' });
                loadTodayVisitors();
            } else {
                swalErr(labels.failedTitle, data.message || labels.failedSave);
            }
        })
        .catch(function () { swalErr(labels.failedTitle, labels.failedSave); })
        .finally(function () {
            if (loading) loading.style.display = 'none';
        });
    });

    // ===== Manage list =====
    function renderVisitorList(items) {
        closeActionMenus();
        var tbody = document.getElementById('visitorListBody');
        var selectAll = document.getElementById('selectAllVisitors');
        if (selectAll) selectAll.checked = false;
        updateRecipientCounts();
        if (!items || items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="13" class="text-center">No visitors found.</td></tr>';
            return;
        }
        tbody.innerHTML = items.map(function (item) {
            var canSignIn = !item.signedInAt;
            var canSignOut = !!item.signedInAt && !item.signedOutAt;
            var statusBadge;
            if (canSignIn) statusBadge = '<span class="badge sx-sv-badge sx-sv-badge-grey">Pending</span>';
            else if (canSignOut) statusBadge = '<span class="badge sx-sv-badge sx-sv-badge-green">Inside</span>';
            else statusBadge = '<span class="badge sx-sv-badge sx-sv-badge-dark">' + labels.completed + '</span>';

            var id = escapeHtml(item.visitorID);
            var menuItems = '';
            if (canSignIn) {
                menuItems += '<button type="button" class="dropdown-item visitor-sign-in" role="menuitem" data-visitor-id="' + id + '" data-office="' + escapeHtml(item.officeVisited || '') + '"><i class="bi bi-box-arrow-in-right"></i> ' + labels.signIn + '</button>';
            }
            if (canSignOut) {
                menuItems += '<button type="button" class="dropdown-item visitor-sign-out" role="menuitem" data-visitor-id="' + id + '"><i class="bi bi-box-arrow-right"></i> ' + labels.signOut + '</button>';
            }
            menuItems +=
                '<button type="button" class="dropdown-item edit-visitor" role="menuitem"' +
                    ' data-visitor-id="' + id + '"' +
                    ' data-name="' + escapeHtml(item.name || '') + '"' +
                    ' data-contact="' + escapeHtml(item.contact || '') + '"' +
                    ' data-occupation="' + escapeHtml(item.occupation || '') + '"' +
                    ' data-reason="' + escapeHtml(item.reason || '') + '"' +
                    ' data-office="' + escapeHtml(item.officeVisited || '') + '"><i class="bi bi-pencil-square"></i> Edit</button>' +
                '<button type="button" class="dropdown-item text-danger delete-visitor" role="menuitem" data-visitor-id="' + id + '" data-name="' + escapeHtml(item.name || '') + '"><i class="bi bi-trash"></i> Delete</button>';

            var search = [item.name, item.contact, item.occupation, item.reason, item.officeVisited, item.hostName, item.visitDate].join(' ').toLowerCase();

            return '' +
            '<tr data-visitor-id="' + id + '" data-search="' + escapeHtml(search) + '"' +
                ' data-name="' + escapeHtml(item.name || '') + '"' +
                ' data-contact="' + escapeHtml(item.contact || '') + '"' +
                ' data-occupation="' + escapeHtml(item.occupation || '') + '"' +
                ' data-reason="' + escapeHtml(item.reason || '') + '"' +
                ' data-office="' + escapeHtml(item.officeVisited || '') + '">' +
                '<td><input type="checkbox" class="visitor-checkbox" value="' + id + '"></td>' +
                '<td>' + escapeHtml(item.visitDate || '') + '</td>' +
                '<td class="sx-sv-col-name"><span class="sx-sv-name">' + escapeHtml(item.name || '') + '</span></td>' +
                '<td>' + escapeHtml(item.contact || '') + '</td>' +
                '<td>' + escapeHtml(item.occupation || '') + '</td>' +
                '<td>' + escapeHtml(item.reason || '') + '</td>' +
                '<td>' + escapeHtml(item.officeVisited || labels.noOffice) + '</td>' +
                '<td>' + hostDisplay(item) + '</td>' +
                '<td>' + escapeHtml(item.signedInAt || labels.noOffice) + '</td>' +
                '<td>' + escapeHtml(item.signedOutAt || labels.noOffice) + '</td>' +
                '<td>' + statusBadge + '</td>' +
                '<td>' + (item.signature ? '<img src="' + escapeHtml(item.signature) + '" alt="Signature" style="max-height:40px;">' : 'N/A') + '</td>' +
                '<td class="text-center">' +
                    '<div class="sx-sv-action-dropdown">' +
                        '<button type="button" class="sx-sv-action-toggle" title="Actions" aria-haspopup="true" aria-expanded="false"><i class="bi bi-three-dots-vertical"></i></button>' +
                        '<div class="sx-sv-action-menu" role="menu">' + menuItems + '</div>' +
                    '</div>' +
                '</td>' +
            '</tr>';
        }).join('');
        applyListSearch();
    }

    function applyListSearch() {
        var input = document.getElementById('visitorListSearch');
        var q = input ? (input.value || '').trim().toLowerCase() : '';
        document.querySelectorAll('#visitorListBody tr[data-visitor-id]').forEach(function (tr) {
            tr.style.display = (q === '' || (tr.dataset.search || '').indexOf(q) !== -1) ? '' : 'none';
        });
    }

    var listSearchInput = document.getElementById('visitorListSearch');
    if (listSearchInput) {
        listSearchInput.addEventListener('input', applyListSearch);
        listSearchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') e.preventDefault();
        });
    }

    function visibleVisitorCheckboxes() {
        return Array.prototype.filter.call(document.querySelectorAll('.visitor-checkbox'), function (cb) {
            var tr = cb.closest('tr');
            return !tr || tr.style.display !== 'none';
        });
    }

    function updateRecipientCounts() {
        var count = document.querySelectorAll('.visitor-checkbox:checked').length;
        var a = document.getElementById('smsRecipientCount');
        var b = document.getElementById('smsRecipientCountInline');
        if (a) a.textContent = count;
        if (b) b.textContent = count;
    }

    function postVisitorAttendance(url, payload) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': CSRF,
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: new URLSearchParams(payload)
        }).then(function (res) { return res.json(); });
    }

    function loadVisitorList() {
        var loading = document.getElementById('viewLoading');
        if (loading) loading.style.display = 'flex';
        var form = document.getElementById('visitorFilterForm');
        var params = new URLSearchParams(new FormData(form));
        params.delete('visitorListSearch');
        fetch(ROUTES.list + '?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.success) {
                renderVisitorList(data.data);
                if (typeof data.used !== 'undefined') {
                    document.getElementById('smsLimitInfo').textContent = 'SMS limit: ' + data.used + ' / 200 (this month)';
                }
            } else {
                renderVisitorList([]);
            }
        })
        .catch(function () { renderVisitorList([]); })
        .finally(function () {
            if (loading) loading.style.display = 'none';
        });
    }

    var visitorFilterForm = document.getElementById('visitorFilterForm');
    if (visitorFilterForm) {
        visitorFilterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            loadVisitorList();
        });
    }

    // ===== Row actions (sign in / sign out / edit / delete) =====
    document.addEventListener('click', function (e) {
        var signInBtn = e.target.closest('.visitor-sign-in');
        if (signInBtn) {
            var visitorID = signInBtn.dataset.visitorId;
            var currentOffice = signInBtn.dataset.office || (signInBtn.closest('tr') && signInBtn.closest('tr').dataset.office) || '';
            Swal.fire({
                title: labels.signIn,
                input: 'text',
                inputLabel: labels.officePrompt,
                inputValue: currentOffice === '-' ? '' : currentOffice,
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: labels.signIn
            }).then(function (result) {
                if (!result.isConfirmed) return;
                postVisitorAttendance(ROUTES.signIn, {
                    visitorID: visitorID,
                    office_visited: result.value || ''
                }).then(function (data) {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: labels.successTitle, text: data.message, confirmButtonColor: '#940000' });
                        loadTodayVisitors();
                        if (document.getElementById('visitorListBody')) loadVisitorList();
                    } else {
                        swalErr(labels.failedTitle, data.message || labels.failedSave);
                    }
                }).catch(function () { swalErr(labels.failedTitle, labels.failedSave); });
            });
            return;
        }

        var signOutBtn = e.target.closest('.visitor-sign-out');
        if (signOutBtn) {
            var outID = signOutBtn.dataset.visitorId;
            Swal.fire({
                icon: 'question',
                title: labels.signOut + '?',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: labels.signOut
            }).then(function (result) {
                if (!result.isConfirmed) return;
                postVisitorAttendance(ROUTES.signOut, { visitorID: outID }).then(function (data) {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: labels.successTitle, text: data.message, confirmButtonColor: '#940000' });
                        loadTodayVisitors();
                        if (document.getElementById('visitorListBody')) loadVisitorList();
                    } else {
                        swalErr(labels.failedTitle, data.message || labels.failedSave);
                    }
                }).catch(function () { swalErr(labels.failedTitle, labels.failedSave); });
            });
            return;
        }

        var editBtn = e.target.closest('.edit-visitor');
        if (editBtn) {
            var d = editBtn.dataset;
            document.getElementById('editVisitorID').value = d.visitorId;
            document.getElementById('editVisitorName').value = d.name || '';
            document.getElementById('editVisitorContact').value = d.contact || '';
            document.getElementById('editVisitorOccupation').value = d.occupation || '';
            document.getElementById('editVisitorReason').value = d.reason || '';
            var officeField = document.getElementById('editVisitorOffice');
            if (officeField) officeField.value = d.office || '';
            var cErr = document.getElementById('editVisitorContact_error');
            if (cErr) { cErr.style.display = 'none'; cErr.textContent = ''; }
            document.getElementById('editVisitorContact').classList.remove('is-invalid');
            openModal('editVisitorModal');
            return;
        }

        var delBtn = e.target.closest('.delete-visitor');
        if (delBtn) {
            var delID = delBtn.dataset.visitorId;
            Swal.fire({
                icon: 'warning',
                title: 'Delete visitor?',
                text: delBtn.dataset.name ? 'Delete "' + delBtn.dataset.name + '"?' : '',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                fetch(ROUTES.remove, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: new URLSearchParams({ visitorID: delID })
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: 'Deleted', text: data.message, confirmButtonColor: '#940000' });
                        loadVisitorList();
                    } else {
                        swalErr('Failed', data.message || 'Delete failed.');
                    }
                })
                .catch(function () { swalErr('Failed', 'Delete failed.'); });
            });
        }
    });

    // ===== Edit visitor submit =====
    var editVisitorForm = document.getElementById('editVisitorForm');
    if (editVisitorForm) {
        editVisitorForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var contactInput = document.getElementById('editVisitorContact');
            var cErr = document.getElementById('editVisitorContact_error');
            if (cErr) { cErr.style.display = 'none'; cErr.textContent = ''; }
            contactInput.classList.remove('is-invalid');
            var res = normalizeContact(contactInput.value);
            if (!res.ok) {
                contactInput.classList.add('is-invalid');
                if (cErr) { cErr.textContent = 'Phone must be 255 followed by 9 digits (e.g., 255712345678) or a valid email'; cErr.style.display = 'block'; }
                return;
            }
            contactInput.value = res.value;

            var formData = new FormData(e.target);
            fetch(ROUTES.update, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': CSRF
                },
                body: formData
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    closeModal('editVisitorModal');
                    Swal.fire({ icon: 'success', title: 'Updated', text: data.message, confirmButtonColor: '#940000' });
                    loadVisitorList();
                } else {
                    swalErr('Failed', data.message || 'Update failed.');
                }
            })
            .catch(function () { swalErr('Failed', 'Update failed.'); });
        });
    }

    // ===== Selection + SMS =====
    var selectAllVisitors = document.getElementById('selectAllVisitors');
    if (selectAllVisitors) {
        selectAllVisitors.addEventListener('change', function (e) {
            visibleVisitorCheckboxes().forEach(function (cb) { cb.checked = e.target.checked; });
            updateRecipientCounts();
        });
    }

    var openSmsModalBtn = document.getElementById('openSmsModal');
    if (openSmsModalBtn) {
        openSmsModalBtn.addEventListener('click', function (ev) {
            ev.preventDefault();
            updateRecipientCounts();
            var smsMessage = document.getElementById('smsMessage');
            var smsCharCount = document.getElementById('smsCharCount');
            if (smsMessage) smsMessage.value = SMS_PREFIX;
            if (smsCharCount) smsCharCount.textContent = SMS_PREFIX.length;
            openModal('smsModal');
        });
    }

    var selectAllBtn = document.getElementById('selectAllBtn');
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function () {
            var checkboxes = visibleVisitorCheckboxes();
            var allSelected = checkboxes.length > 0 && checkboxes.every(function (cb) { return cb.checked; });
            checkboxes.forEach(function (cb) { cb.checked = !allSelected; });
            var box = document.getElementById('selectAllVisitors');
            if (box) box.checked = !allSelected && checkboxes.length > 0;
            updateRecipientCounts();
        });
    }

    document.addEventListener('change', function (e) {
        if (e.target.classList && e.target.classList.contains('visitor-checkbox')) {
            var all = visibleVisitorCheckboxes();
            var checkedVisible = all.filter(function (cb) { return cb.checked; }).length;
            var box = document.getElementById('selectAllVisitors');
            if (box) box.checked = all.length > 0 && checkedVisible === all.length;
            updateRecipientCounts();
        }
    });

    var smsMessageEl = document.getElementById('smsMessage');
    if (smsMessageEl) {
        smsMessageEl.addEventListener('input', function (e) {
            var smsCharCount = document.getElementById('smsCharCount');
            if (smsCharCount) smsCharCount.textContent = e.target.value.length;
        });
    }

    var smsForm = document.getElementById('smsForm');
    if (smsForm) {
        smsForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var selected = Array.prototype.map.call(document.querySelectorAll('.visitor-checkbox:checked'), function (cb) { return cb.value; });
            if (selected.length === 0) {
                Swal.fire({ icon: 'warning', title: 'Select recipients', text: 'Please select at least one visitor.', confirmButtonColor: '#940000' });
                return;
            }
            var message = document.getElementById('smsMessage').value.trim();
            Swal.fire({ icon: 'info', title: 'Sending...', text: 'Please wait', allowOutsideClick: false, didOpen: function () { Swal.showLoading(); } });
            fetch(ROUTES.sms, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ message: message, visitor_ids: selected })
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    closeModal('smsModal');
                    Swal.fire({ icon: 'success', title: 'Sent', text: data.message, confirmButtonColor: '#940000' });
                    loadVisitorList();
                } else {
                    swalErr('Failed', data.message || 'SMS failed.');
                }
            })
            .catch(function () { swalErr('Failed', 'SMS failed.'); });
        });
    }

    loadTodayVisitors();
})();
</script>
@endpush
