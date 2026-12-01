@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : (Session::get('user_type') === 'Staff' ? 'layouts.admin_corp' : 'layouts.teacher_corp'))
@section('title', 'Parents - ShuleXpert')
@section('page_title', 'Parents')
@section('page_breadcrumb', 'Manage Parents')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* ===== Manage Parents - premium (Century Gothic, black text, #940000 accents) ===== */
    .sx-pr-page,
    .sx-pr-page .card,
    .sx-pr-page .btn,
    .sx-pr-page .form-control,
    .sx-pr-page .form-select,
    .sx-pr-page .table,
    .sx-pr-page .dataTables_wrapper,
    .sx-pr-modal,
    .sx-pr-modal .btn,
    .sx-pr-modal .form-control,
    .sx-pr-modal .form-select,
    .sx-pr-modal .table,
    .sx-pr-modal .dataTables_wrapper,
    .sx-pr-action-menu {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-pr-page,
    .sx-pr-page .section-title,
    .sx-pr-page .form-label,
    .sx-pr-page .card-body,
    .sx-pr-page .table,
    .sx-pr-page .table th,
    .sx-pr-page .table td,
    .sx-pr-page small,
    .sx-pr-page .text-muted,
    .sx-pr-page p,
    .sx-pr-page label,
    .sx-pr-page strong,
    .sx-pr-page .dataTables_wrapper,
    .sx-pr-page .dataTables_wrapper label,
    .sx-pr-page .dataTables_info,
    .sx-pr-page .page-link {
        color: #000 !important;
    }
    .sx-pr-page .btn,
    .sx-pr-page .form-control,
    .sx-pr-page .form-select,
    .sx-pr-modal .btn,
    .sx-pr-modal .form-control,
    .sx-pr-modal .form-select { border-radius: 0 !important; }

    .sx-pr-page .section-title {
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 0;
    }

    /* Panels */
    .sx-pr-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-pr-panel .card-body { padding: 1rem 1.15rem 1.25rem; }

    /* Stat cards */
    .sx-pr-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.95rem 1rem;
        height: 100%;
    }
    .sx-pr-stat .stat-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #000 !important;
        margin-bottom: 0.25rem;
    }
    .sx-pr-stat .stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #940000 !important;
        margin: 0;
        line-height: 1.2;
    }

    /* Toolbar */
    .sx-pr-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.95rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-pr-toolbar .sx-pr-btns { display: flex; flex-wrap: wrap; gap: 0.5rem; }

    /* Form controls */
    .sx-pr-page .form-label,
    .sx-pr-modal .form-label {
        font-size: 0.84rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
    }
    .sx-pr-page .form-control,
    .sx-pr-page .form-select,
    .sx-pr-modal .form-control,
    .sx-pr-modal .form-select {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
        background-color: #fff;
    }
    .sx-pr-page .form-control:focus,
    .sx-pr-page .form-select:focus,
    .sx-pr-modal .form-control:focus,
    .sx-pr-modal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.2);
    }
    .sx-pr-modal .form-control.is-invalid,
    .sx-pr-modal .form-select.is-invalid { border-color: #dc3545; }
    .sx-pr-modal .form-control.is-valid { border-color: #198754; }
    .sx-pr-err {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.82rem;
        color: #dc3545 !important;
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
    .sx-pr-page .btn-outline-primary-custom,
    .sx-pr-modal .btn-secondary {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
    }
    .sx-pr-page .btn-outline-primary-custom:hover,
    .sx-pr-modal .btn-secondary:hover {
        background: #fff5f5 !important;
        color: #940000 !important;
    }

    /* Table */
    .sx-pr-page #parentsTable {
        width: 100% !important;
        border-color: #f0e4e4;
        margin-bottom: 0;
    }
    .sx-pr-page #parentsTable thead th {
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
    .sx-pr-page #parentsTable tbody td {
        vertical-align: middle;
        color: #000 !important;
        border-color: #f0e4e4 !important;
        padding: 0.8rem 0.85rem;
        background: #fff;
    }
    .sx-pr-page #parentsTable tbody tr:nth-child(even) td { background: #fcfcfc; }
    .sx-pr-page #parentsTable tbody tr:hover td { background: #fff8f8; }
    .sx-pr-avatar {
        width: 46px;
        height: 46px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #940000;
    }
    .sx-pr-name { font-weight: 800; color: #000 !important; line-height: 1.35; }
    .sx-pr-page .dataTables_wrapper .dataTables_filter input,
    .sx-pr-page .dataTables_wrapper .dataTables_length select,
    .sx-pr-modal .dataTables_wrapper .dataTables_filter input,
    .sx-pr-modal .dataTables_wrapper .dataTables_length select {
        border: 1px solid #ddd;
        border-radius: 0;
        min-height: 36px;
        color: #000 !important;
    }
    .sx-pr-page .page-item.active .page-link {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }

    /* Badges: solid bg + white text (GXON white-badge rule) */
    .sx-pr-badge,
    .sx-pr-page .sx-pr-badge.badge,
    .sx-pr-modal .sx-pr-badge.badge {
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
    .sx-pr-badge-primary { background: #940000 !important; }
    .sx-pr-badge-blue    { background: #0d6efd !important; }
    .sx-pr-badge-green   { background: #198754 !important; }
    .sx-pr-badge-grey    { background: #6c757d !important; }

    /* 3-dot action menu */
    .sx-pr-action-dropdown { position: relative; display: inline-block; }
    .sx-pr-action-toggle {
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
    .sx-pr-action-toggle:hover,
    .sx-pr-action-dropdown.show .sx-pr-action-toggle {
        background: #f5f5f5;
        border-color: #940000;
    }
    .sx-pr-action-menu {
        display: none;
        position: fixed;
        min-width: 210px;
        background: #fff;
        border: 1px solid #dee2e6;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        z-index: 1070;
        padding: 4px 0;
    }
    .sx-pr-action-menu.show { display: block; }
    .sx-pr-action-menu .dropdown-item {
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
    .sx-pr-action-menu .dropdown-item:hover { background: #f5f5f5; color: #940000 !important; }
    .sx-pr-action-menu .dropdown-item i { color: #940000 !important; width: 16px; text-align: center; }
    .sx-pr-action-menu .dropdown-item.text-danger,
    .sx-pr-action-menu .dropdown-item.text-danger i { color: #dc3545 !important; }

    /* ===== Premium modals (white header, kicker, footer always visible) ===== */
    .sx-pr-modal { z-index: 1080 !important; pointer-events: auto !important; }
    .sx-pr-modal .modal-dialog {
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
        display: flex;
        pointer-events: auto !important;
    }
    .sx-pr-modal .modal-content {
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
    /* Form wraps body + footer: keep footer pinned */
    .sx-pr-modal form.sx-pr-form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    .sx-pr-modal .modal-header {
        background: #fff !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    .sx-pr-modal .sx-reg-kicker {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.2rem;
    }
    .sx-pr-modal .modal-title {
        color: #000 !important;
        font-weight: 700;
        font-size: 1.15rem;
        margin: 0;
    }
    .sx-pr-modal .modal-title i { color: #940000 !important; }
    .sx-pr-modal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: none !important;
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    .sx-pr-modal .modal-body,
    .sx-pr-modal .modal-body label,
    .sx-pr-modal .modal-body p,
    .sx-pr-modal .modal-body .small,
    .sx-pr-modal .modal-body small,
    .sx-pr-modal .modal-body .text-muted,
    .sx-pr-modal .modal-body strong,
    .sx-pr-modal .modal-body th,
    .sx-pr-modal .modal-body td,
    .sx-pr-modal .modal-body .dataTables_wrapper,
    .sx-pr-modal .modal-body .dataTables_wrapper label,
    .sx-pr-modal .modal-body .dataTables_info {
        color: #000 !important;
    }
    .sx-pr-modal .modal-body .text-danger,
    .sx-pr-modal .modal-body .sx-pr-err { color: #dc3545 !important; }
    .sx-pr-modal .modal-body .text-success { color: #198754 !important; }
    .sx-pr-modal .modal-footer {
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
    .sx-pr-modal .sx-pr-sec-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #000 !important;
        padding-bottom: 0.4rem;
        margin: 0.25rem 0 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-pr-modal .sx-pr-sec-title i { color: #940000 !important; margin-right: 4px; }
    .sx-pr-modal .alert {
        border-radius: 0 !important;
        background: #fff !important;
        border: 1px solid #f0e4e4 !important;
        border-left: 4px solid #940000 !important;
        color: #000 !important;
    }
    .sx-pr-modal .table thead th {
        background: #fff5f5 !important;
        color: #000 !important;
        border-color: #f0dada !important;
        font-weight: 800;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .sx-pr-modal .page-item.active .page-link {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .sx-pr-modal .progress { border-radius: 0 !important; }

    /* Parent detail view (inside view modal) */
    .sx-pr-modal .school-details-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 1.1rem 1.25rem;
        margin-bottom: 1.25rem;
    }
    .sx-pr-modal .school-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-pr-modal .school-title { font-size: 1.3rem; font-weight: 800; color: #000 !important; margin: 0; }
    .sx-pr-modal .school-logo-preview {
        width: 80px;
        height: 80px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 3px solid #940000;
        border-radius: 50%;
    }
    .sx-pr-modal .school-logo-preview img { width: 100%; height: 100%; object-fit: cover; }
    .sx-pr-modal .school-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 12px;
    }
    .sx-pr-modal .info-item {
        display: flex;
        align-items: flex-start;
        padding: 0.7rem 0.85rem;
        background: #fff8f8;
        border: 1px solid #f0e4e4;
    }
    .sx-pr-modal .info-item i { color: #940000 !important; margin-right: 10px; margin-top: 2px; font-size: 18px; width: 20px; }
    .sx-pr-modal .info-item-content { flex: 1; }
    .sx-pr-modal .info-item-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #000 !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 3px;
    }
    .sx-pr-modal .info-item-value { font-size: 0.95rem; color: #000 !important; font-weight: 600; word-break: break-word; }
    .sx-pr-modal .card-header-custom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.9rem;
        padding-bottom: 0.7rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-pr-modal .card-title-custom {
        font-size: 1.05rem;
        font-weight: 700;
        color: #000 !important;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sx-pr-modal .card-title-custom i { color: #940000 !important; }
</style>

<div class="sx-pr-page">

    {{-- Stats --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4 col-sm-6">
            <div class="sx-pr-stat">
                <span class="stat-label">Total Parents</span>
                <p class="stat-value" id="statTotalParents">0</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="sx-pr-stat">
                <span class="stat-label">Parents With Children</span>
                <p class="stat-value" id="statWithChildren">0</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="sx-pr-stat">
                <span class="stat-label">Total Children Linked</span>
                <p class="stat-value" id="statTotalChildren">0</p>
            </div>
        </div>
    </div>

    <div class="card sx-pr-panel">
        <div class="card-body">
            <div class="sx-pr-toolbar">
                <div class="section-title"><i class="bi bi-people-fill me-1" style="color:#940000;"></i> Parents List</div>
                <div class="sx-pr-btns">
                    <button class="btn btn-primary-custom" id="btnBulkSendSms" type="button">
                        <i class="bi bi-send-fill"></i> Send Bulk Credentials
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="parentsTable" class="table table-hover align-middle mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Full Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Number of Children</th>
                            <th class="text-center" style="width:80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Parent Modal -->
<div class="modal fade sx-pr-modal" id="editParentModal" tabindex="-1" aria-labelledby="editParentModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Parents</div>
                    <h5 class="modal-title" id="editParentModalLabel"><i class="bi bi-pencil-square"></i> Edit Parent</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editParentForm" class="sx-pr-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="edit_parentID" name="parentID">
                <div class="modal-body">
                    <div class="sx-pr-sec-title"><i class="bi bi-person"></i> Personal Information</div>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label for="edit_first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_first_name" name="first_name" required>
                            <div class="sx-pr-err" id="edit_first_name_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_middle_name" class="form-label">Middle Name</label>
                            <input type="text" class="form-control" id="edit_middle_name" name="middle_name">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_last_name" name="last_name" required>
                            <div class="sx-pr-err" id="edit_last_name_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_gender" class="form-label">Gender</label>
                            <select class="form-select" id="edit_gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="sx-pr-sec-title"><i class="bi bi-telephone"></i> Contact Details</div>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label for="edit_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_phone" name="phone" placeholder="255614863345" required>
                            <small class="text-muted">Format: 255 + 6 or 7 + 8 digits (e.g., 255614863345)</small>
                            <div class="sx-pr-err" id="edit_phone_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                            <div class="sx-pr-err" id="edit_email_error"></div>
                        </div>
                        <div class="col-12">
                            <label for="edit_address" class="form-label">Address</label>
                            <textarea class="form-control" id="edit_address" name="address" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="sx-pr-sec-title"><i class="bi bi-card-checklist"></i> Additional Information</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_occupation" class="form-label">Occupation</label>
                            <input type="text" class="form-control" id="edit_occupation" name="occupation">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_national_id" class="form-label">National ID</label>
                            <input type="text" class="form-control" id="edit_national_id" name="national_id">
                        </div>
                        <div class="col-12">
                            <label for="edit_photo" class="form-label">Photo</label>
                            <input type="file" class="form-control" id="edit_photo" name="photo" accept="image/*">
                            <small class="text-muted">Max size: 2MB (jpg, jpeg, png). Leave empty to keep current photo.</small>
                            <div id="current_photo_preview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle"></i> Update Parent
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View More Modal -->
<div class="modal fade sx-pr-modal" id="viewParentModal" tabindex="-1" aria-labelledby="viewParentModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Parents</div>
                    <h5 class="modal-title" id="viewParentModalLabel"><i class="bi bi-eye"></i> Parent Details</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewParentContent">
                <div class="text-center py-4">
                    <div class="spinner-border" style="color:#940000;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary-custom" id="signNewStudentBtn">
                    <i class="bi bi-person-plus"></i> Sign New Student
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Sign New Student Modal (will be opened from view more) -->
<div class="modal fade sx-pr-modal" id="signNewStudentModal" tabindex="-1" aria-labelledby="signNewStudentModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Parents</div>
                    <h5 class="modal-title" id="signNewStudentModalLabel"><i class="bi bi-person-plus"></i> Sign New Student for <span id="signStudentParentName"></span></h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">This will redirect you to the student registration page with this parent pre-selected.</p>
                <p><strong>Parent:</strong> <span id="signStudentParentInfo"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="confirmSignStudentBtn">
                    <i class="bi bi-check-circle"></i> Continue to Student Registration
                </button>
            </div>
        </div>
    </div>
</div>

<!-- SMS Progress Modal -->
<div class="modal fade sx-pr-modal" id="smsProgressModal" tabindex="-1" role="dialog" aria-labelledby="smsProgressModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Parents</div>
                    <h5 class="modal-title" id="smsProgressModalLabel"><i class="bi bi-send-check"></i> Send Parent Credentials (SMS)</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert mb-3">
                    <i class="bi bi-info-circle-fill" style="color:#940000;"></i> Send login credentials (username &amp; password) to selected parents.
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="selectAllParents">
                        <label class="form-check-label fw-bold" for="selectAllParents">Select All</label>
                    </div>
                    <span class="badge sx-pr-badge sx-pr-badge-green" id="selectedCount" style="font-size: 0.9rem !important;">Receivers: 0</span>
                </div>

                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm table-hover" id="parentSmsTable">
                        <thead>
                            <tr>
                                <th style="width: 40px;"></th>
                                <th>Parent Name</th>
                                <th>Parent Of</th>
                                <th>Phone Number</th>
                                <th class="text-center" style="width: 120px;">Status</th>
                            </tr>
                        </thead>
                        <tbody id="parentSmsList">
                            <!-- Populated via JS -->
                        </tbody>
                    </table>
                </div>

                <div id="smsProgressArea" class="progress-container mt-4 d-none">
                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold" style="color:#940000;">Sending Progress</span>
                        <span id="smsProgressText" class="small">0 / 0</span>
                    </div>
                    <div class="progress" style="height: 25px; border: 1px solid #ddd;">
                        <div id="smsProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%; color:#fff; -webkit-text-fill-color:#fff;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                    </div>
                    <div id="smsDeliverySummary" class="text-center small mt-2"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnCancelSms">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="startSendingSms">
                    <i class="bi bi-send"></i> Start Sending SMS
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    var CSRF = $('meta[name="csrf-token"]').attr('content');
    var MALE_IMG = '{{ asset("images/male.png") }}';
    var FEMALE_IMG = '{{ asset("images/female.png") }}';

    function esc(v) {
        return String(v === null || v === undefined ? '' : v)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function respMsg(xhr, fallback) {
        return (xhr && xhr.responseJSON && xhr.responseJSON.message) || fallback;
    }

    // ===== Modal helpers (Bootstrap 5, hard unlock, z-index 1080) =====
    var MODAL_IDS = ['editParentModal', 'viewParentModal', 'signNewStudentModal', 'smsProgressModal'];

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
        // Fallback (no bootstrap JS)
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
            if (!anyModalOpen() || hard) {
                // remove stray backdrops only when nothing else is open
                var others = document.querySelectorAll('.modal.show');
                if (!others.length) hardUnlock();
            }
        }
        // Safety net once the fade transition is done
        setTimeout(function () { if (!anyModalOpen()) hardUnlock(); }, 450);
    }

    // Fallback dismiss handling (only when bootstrap JS is not available)
    if (!(window.bootstrap && bootstrap.Modal)) {
        $(document).on('click', '[data-bs-dismiss="modal"]', function () {
            closeModal($(this).closest('.modal')[0], true);
        });
    }

    // Cleanup after any of our modals is hidden
    MODAL_IDS.forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('hidden.bs.modal', function () {
            if (!anyModalOpen()) hardUnlock();
        });
    });

    // ===== DataTable for Parents =====
    var table = $('#parentsTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '{{ route("get_parents") }}',
            type: 'GET',
            dataSrc: function(json) {
                if (json.success && json.parents) {
                    var withChildren = 0, totalChildren = 0;
                    json.parents.forEach(function(parent) {
                        if (!parent.student_count) parent.student_count = 0;
                        var c = parseInt(parent.student_count, 10) || 0;
                        if (c > 0) withChildren++;
                        totalChildren += c;
                    });
                    $('#statTotalParents').text(json.parents.length);
                    $('#statWithChildren').text(withChildren);
                    $('#statTotalChildren').text(totalChildren);
                    return json.parents;
                }
                $('#statTotalParents, #statWithChildren, #statTotalChildren').text('0');
                return [];
            }
        },
        columns: [
            {
                data: 'photo',
                render: function(data, type, row) {
                    var imgSrc = data || (row.gender === 'Female' ? FEMALE_IMG : MALE_IMG);
                    return '<img src="' + esc(imgSrc) + '" class="sx-pr-avatar" alt="Parent">';
                }
            },
            {
                data: null,
                render: function(data, type, row) {
                    return '<span class="sx-pr-name">' + esc(row.first_name) + ' ' + esc(row.middle_name || '') + ' ' + esc(row.last_name) + '</span>';
                }
            },
            { data: 'phone' },
            {
                data: 'email',
                render: function(data) {
                    return data ? esc(data) : 'N/A';
                }
            },
            {
                data: 'student_count',
                render: function(data, type, row) {
                    return '<span class="badge sx-pr-badge sx-pr-badge-blue">' + (parseInt(data, 10) || 0) + ' Child(ren)</span>';
                }
            },
            {
                data: null,
                orderable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    var id = esc(row.parentID);
                    return '<div class="sx-pr-action-dropdown">' +
                        '<button type="button" class="sx-pr-action-toggle" title="Actions" aria-haspopup="true" aria-expanded="false">' +
                            '<i class="bi bi-three-dots-vertical"></i>' +
                        '</button>' +
                        '<div class="sx-pr-action-menu" role="menu">' +
                            '<button type="button" class="dropdown-item view-parent-btn" role="menuitem" data-parent-id="' + id + '"><i class="bi bi-eye-fill"></i> View More</button>' +
                            '<button type="button" class="dropdown-item register-account-btn" role="menuitem" data-parent-id="' + id + '"><i class="bi bi-person-plus-fill"></i> Register / Update Account</button>' +
                            '<button type="button" class="dropdown-item send-password-btn" role="menuitem" data-parent-id="' + id + '"><i class="bi bi-key-fill"></i> Send Password</button>' +
                            '<button type="button" class="dropdown-item edit-parent-btn" role="menuitem" data-parent-id="' + id + '"><i class="bi bi-pencil-square"></i> Edit</button>' +
                            '<button type="button" class="dropdown-item text-danger delete-parent-btn" role="menuitem" data-parent-id="' + id + '"><i class="bi bi-trash"></i> Delete</button>' +
                        '</div>' +
                    '</div>';
                }
            }
        ],
        order: [[1, 'asc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        autoWidth: false,
        responsive: false,
        language: {
            emptyTable: "No parents found",
            search: "Search:",
            lengthMenu: "Show _MENU_ records per page",
            info: "Showing _START_ to _END_ of _TOTAL_ records",
            infoEmpty: "No records available",
            infoFiltered: "(filtered from _MAX_ total records)",
            zeroRecords: "No matching records found"
        },
        columnDefs: [
            { "orderable": false, "targets": [5] }
        ]
    });

    function loadParents() {
        closeActionMenus();
        table.ajax.reload(null, false);
    }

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
        var toggle = e.target.closest('.sx-pr-action-toggle');
        if (toggle) {
            e.preventDefault();
            e.stopPropagation();
            var dropdown = toggle.closest('.sx-pr-action-dropdown');
            var wasOpen = openMenu && openMenu.home === dropdown;
            closeActionMenus();
            if (wasOpen) return;
            var menu = dropdown.querySelector('.sx-pr-action-menu');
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
    $('#parentsTable').on('draw.dt', closeActionMenus);

    // ===== Phone validation =====
    function validatePhone(phone) {
        var cleaned = phone.replace(/[^0-9]/g, '');
        if (cleaned.length === 10 && cleaned.startsWith('0')) {
            cleaned = '255' + cleaned.substring(1);
        }
        return /^255[67]\d{8}$/.test(cleaned);
    }

    function formatPhone(phone) {
        var cleaned = phone.replace(/[^0-9]/g, '');
        if (cleaned.length === 10 && cleaned.startsWith('0')) {
            return '255' + cleaned.substring(1);
        }
        return cleaned;
    }

    function clearErrors(form) {
        $(form).find('.sx-pr-err').hide().text('');
        $(form).find('.form-control, .form-select').removeClass('is-invalid');
    }

    // ===== Edit Parent Button =====
    $(document).on('click', '.edit-parent-btn', function() {
        var parentID = $(this).data('parent-id');

        $.ajax({
            url: '{{ route("get_parent", ":id") }}'.replace(':id', parentID),
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var parent = response.parent;
                    $('#edit_parentID').val(parent.parentID);
                    $('#edit_first_name').val(parent.first_name);
                    $('#edit_middle_name').val(parent.middle_name || '');
                    $('#edit_last_name').val(parent.last_name);
                    $('#edit_gender').val(parent.gender || '');
                    $('#edit_phone').val(parent.phone);
                    $('#edit_email').val(parent.email || '');
                    $('#edit_occupation').val(parent.occupation || '');
                    $('#edit_national_id').val(parent.national_id || '');
                    $('#edit_address').val(parent.address || '');

                    if (parent.photo) {
                        $('#current_photo_preview').html('<img src="' + esc(parent.photo) + '" class="img-thumbnail" style="max-width: 150px;" alt="Current Photo">');
                    } else {
                        $('#current_photo_preview').html('');
                    }

                    openModal('editParentModal');
                } else {
                    Swal.fire('Error', response.message || 'Failed to load parent details', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to load parent details', 'error');
            }
        });
    });

    // ===== Update Parent Form =====
    $('#editParentForm').on('submit', function(e) {
        e.preventDefault();
        clearErrors(this);

        var phone = formatPhone($('#edit_phone').val());
        if (!validatePhone(phone)) {
            $('#edit_phone_error').text('Phone number must be valid (e.g., 0614863345 or 255614863345)').show();
            $('#edit_phone').addClass('is-invalid');
            return false;
        }
        $('#edit_phone').val(phone);

        var formData = new FormData(this);
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();

        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

        $.ajax({
            url: '{{ route("update_parent") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': CSRF },
            dataType: 'json',
            success: function(response) {
                submitBtn.prop('disabled', false).html(originalText);
                if (response.success) {
                    closeModal('editParentModal');
                    Swal.fire('Success', response.message || 'Parent updated successfully', 'success')
                        .then(function() { loadParents(); });
                } else {
                    if (response.errors) {
                        $.each(response.errors, function(key, value) {
                            $('#edit_' + key + '_error').text(Array.isArray(value) ? value[0] : value).show();
                            $('#edit_' + key).addClass('is-invalid');
                        });
                    }
                    Swal.fire('Error', response.message || 'Failed to update parent', 'error');
                }
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(originalText);
                if (xhr.status === 422 && xhr.responseJSON) {
                    var errors = xhr.responseJSON.errors || {};
                    $.each(errors, function(key, value) {
                        $('#edit_' + key + '_error').text(Array.isArray(value) ? value[0] : value).show();
                        $('#edit_' + key).addClass('is-invalid');
                    });
                }
                Swal.fire('Error', respMsg(xhr, 'Failed to update parent'), 'error');
            }
        });
    });

    // ===== View More Button =====
    var studentsDataTable = null;
    $(document).on('click', '.view-parent-btn', function() {
        var parentID = $(this).data('parent-id');

        $('#viewParentContent').html('<div class="text-center py-5"><div class="spinner-border" style="color:#940000;" role="status"><span class="visually-hidden">Loading...</span></div></div>');
        openModal('viewParentModal');

        $.ajax({
            url: '{{ route("get_parent_details", ":id") }}'.replace(':id', parentID),
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var parent = response.parent;
                    var html = '<div>';

                    // Header
                    html += '<div class="school-details-card">';
                    html += '<div class="school-header">';
                    html += '<div class="d-flex align-items-center">';
                    var imgSrc = parent.photo || (parent.gender === 'Female' ? FEMALE_IMG : MALE_IMG);
                    html += '<div class="school-logo-preview me-3"><img src="' + esc(imgSrc) + '" alt="' + esc(parent.full_name) + '"></div>';
                    html += '<div>';
                    html += '<h3 class="school-title">' + esc(parent.full_name) + '</h3>';
                    html += '<small class="text-muted">Parent ID: ' + esc(parent.parentID) + '</small>';
                    html += '</div></div></div>';

                    html += '<div class="school-info-grid">';
                    html += '<div class="info-item"><i class="bi bi-telephone"></i><div class="info-item-content"><div class="info-item-label">Phone</div><div class="info-item-value">' + esc(parent.phone) + '</div></div></div>';

                    if (parent.email) {
                        html += '<div class="info-item"><i class="bi bi-envelope"></i><div class="info-item-content"><div class="info-item-label">Email</div><div class="info-item-value">' + esc(parent.email) + '</div></div></div>';
                    }

                    html += '<div class="info-item"><i class="bi bi-gender-ambiguous"></i><div class="info-item-content"><div class="info-item-label">Gender</div><div class="info-item-value">' + esc(parent.gender || 'N/A') + '</div></div></div>';

                    if (parent.occupation) {
                        html += '<div class="info-item"><i class="bi bi-briefcase"></i><div class="info-item-content"><div class="info-item-label">Occupation</div><div class="info-item-value">' + esc(parent.occupation) + '</div></div></div>';
                    }
                    if (parent.national_id) {
                        html += '<div class="info-item"><i class="bi bi-card-text"></i><div class="info-item-content"><div class="info-item-label">National ID</div><div class="info-item-value">' + esc(parent.national_id) + '</div></div></div>';
                    }
                    if (parent.address) {
                        html += '<div class="info-item"><i class="bi bi-geo-alt"></i><div class="info-item-content"><div class="info-item-label">Address</div><div class="info-item-value">' + esc(parent.address) + '</div></div></div>';
                    }

                    html += '<div class="info-item"><i class="bi bi-people-fill"></i><div class="info-item-content"><div class="info-item-label">Active Children</div><div class="info-item-value">' + esc(parent.student_count) + '</div></div></div>';

                    html += '</div>'; // info grid
                    html += '</div>'; // card

                    // Classes
                    if (parent.classes && parent.classes.length > 0) {
                        html += '<div class="school-details-card">';
                        html += '<div class="card-header-custom"><h5 class="card-title-custom"><i class="bi bi-book"></i> Classes</h5></div>';
                        html += '<div class="d-flex flex-wrap gap-2">';
                        parent.classes.forEach(function(className) {
                            html += '<span class="badge sx-pr-badge sx-pr-badge-primary">' + esc(className) + '</span>';
                        });
                        html += '</div></div>';
                    }

                    // Students
                    html += '<div class="school-details-card">';
                    html += '<div class="card-header-custom"><h5 class="card-title-custom"><i class="bi bi-people"></i> Active Students (' + (parent.students ? parent.students.length : 0) + ')</h5></div>';

                    if (parent.students && parent.students.length > 0) {
                        html += '<div class="table-responsive">';
                        html += '<table id="parentStudentsTable" class="table table-hover" style="width:100%">';
                        html += '<thead><tr><th>#</th><th>Photo</th><th>Admission Number</th><th>Full Name</th><th>Class</th><th>Gender</th></tr></thead>';
                        html += '<tbody>';
                        parent.students.forEach(function(student, index) {
                            var studentImg = student.photo || (student.gender === 'Female' ? FEMALE_IMG : MALE_IMG);
                            html += '<tr>';
                            html += '<td>' + (index + 1) + '</td>';
                            html += '<td><img src="' + esc(studentImg) + '" class="sx-pr-avatar" style="width:40px;height:40px;" alt="Student"></td>';
                            html += '<td>' + esc(student.admission_number) + '</td>';
                            html += '<td>' + esc(student.full_name) + '</td>';
                            html += '<td>' + esc(student.full_class) + '</td>';
                            html += '<td>' + esc(student.gender || 'N/A') + '</td>';
                            html += '</tr>';
                        });
                        html += '</tbody></table></div>';
                    } else {
                        html += '<div class="alert mb-0"><i class="bi bi-info-circle" style="color:#940000;"></i> No active students found for this parent.</div>';
                    }
                    html += '</div>'; // students card
                    html += '</div>';

                    $('#viewParentContent').html(html);
                    $('#signNewStudentBtn').data('parent-id', parentID);
                    $('#signStudentParentName').text(parent.full_name);
                    $('#signStudentParentInfo').text(parent.full_name + ' (' + parent.phone + ')');

                    if (parent.students && parent.students.length > 0) {
                        setTimeout(function() {
                            if (studentsDataTable) {
                                studentsDataTable.destroy();
                            }
                            studentsDataTable = $('#parentStudentsTable').DataTable({
                                "order": [[3, "asc"]],
                                "pageLength": 10,
                                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                                "responsive": true,
                                "language": {
                                    "search": "Search:",
                                    "lengthMenu": "Show _MENU_ records per page",
                                    "info": "Showing _START_ to _END_ of _TOTAL_ records",
                                    "infoEmpty": "No records available",
                                    "infoFiltered": "(filtered from _MAX_ total records)",
                                    "zeroRecords": "No matching records found"
                                }
                            });
                        }, 100);
                    }
                } else {
                    $('#viewParentContent').html('<div class="alert">' + esc(response.message || 'Failed to load parent details') + '</div>');
                }
            },
            error: function() {
                $('#viewParentContent').html('<div class="alert">Failed to load parent details</div>');
            }
        });
    });

    // Destroy students DataTable when view modal is closed
    document.getElementById('viewParentModal').addEventListener('hidden.bs.modal', function() {
        if (studentsDataTable) {
            studentsDataTable.destroy();
            studentsDataTable = null;
        }
    });

    // ===== Sign New Student =====
    $('#signNewStudentBtn').on('click', function() {
        var parentID = $(this).data('parent-id');
        $('#signNewStudentModal').data('parent-id', parentID);
        closeModal('viewParentModal', true);
        if (studentsDataTable) {
            studentsDataTable.destroy();
            studentsDataTable = null;
        }
        openModal('signNewStudentModal');
    });

    $('#confirmSignStudentBtn').on('click', function() {
        var parentID = $('#signNewStudentModal').data('parent-id');
        window.location.href = '{{ route("ClassMangement") }}?parentID=' + parentID;
    });

    // ===== Delete Parent =====
    $(document).on('click', '.delete-parent-btn', function() {
        var parentID = $(this).data('parent-id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("delete_parent", ":id") }}'.replace(':id', parentID),
                    type: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': CSRF },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Deleted!', response.message || 'Parent has been deleted.', 'success')
                                .then(function() { loadParents(); });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to delete parent', 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', respMsg(xhr, 'Failed to delete parent'), 'error');
                    }
                });
            }
        });
    });

    // ===== Manage Parent Account =====
    $(document).on('click', '.register-account-btn', function() {
        var parentID = $(this).data('parent-id');

        Swal.fire({
            title: 'Register / Update Account?',
            text: "Username will be the phone number and password will be the first name. If the account already exists it will be reset. No SMS will be sent.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Save Account'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Saving account...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                $.ajax({
                    url: '{{ route("register_parent_account") }}',
                    type: 'POST',
                    data: { parentID: parentID },
                    headers: { 'X-CSRF-TOKEN': CSRF },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success', response.message, 'success');
                            loadParents();
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', respMsg(xhr, 'Failed to register account'), 'error');
                    }
                });
            }
        });
    });

    $(document).on('click', '.send-password-btn', function() {
        var parentID = $(this).data('parent-id');

        Swal.fire({
            title: 'Send Credentials?',
            text: "Username and Password will be sent to the parent via SMS.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Send SMS'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Sending SMS...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajax({
                    url: '{{ route("send_password_sms") }}',
                    type: 'POST',
                    data: { parentID: parentID },
                    headers: { 'X-CSRF-TOKEN': CSRF },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Sent!', response.message, 'success');
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', respMsg(xhr, 'Failed to send credentials'), 'error');
                    }
                });
            }
        });
    });

    // ===== Bulk SMS logic =====
    let stopSmsRequest = false;

    $('#btnBulkSendSms').on('click', function() {
        Swal.fire({
            title: 'Loading parents list...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        $.ajax({
            url: '{{ route("get_parents") }}',
            type: 'GET',
            success: function(response) {
                Swal.close();
                if (response.success) {
                    const list = $('#parentSmsList');

                    if ($.fn.DataTable.isDataTable('#parentSmsTable')) {
                        $('#parentSmsTable').DataTable().destroy();
                    }
                    list.empty();

                    response.parents.forEach(parent => {
                        const phone = parent.phone ? String(parent.phone).trim() : '';
                        const disabledAttr = phone ? '' : 'disabled="disabled"';
                        const statusHtml = phone
                            ? '<span class="status-marker text-muted small"><i class="bi bi-hourglass"></i> Pending...</span>'
                            : '<span class="text-danger small"><i class="bi bi-telephone-x"></i> No Phone</span>';

                        list.append(`
                            <tr data-parent-id="${esc(parent.parentID)}" data-phone="${esc(phone)}">
                                <td class="text-center">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input parent-checkbox" data-id="${esc(parent.parentID)}" ${disabledAttr}>
                                    </div>
                                </td>
                                <td>${esc(parent.first_name)} ${esc(parent.last_name)}</td>
                                <td>${esc(parent.parent_of || 'N/A')}</td>
                                <td>${phone ? esc(phone) : '<span class="text-danger small">No Phone</span>'}</td>
                                <td class="text-center status-col">${statusHtml}</td>
                            </tr>
                        `);
                    });

                    $('#parentSmsTable').DataTable({
                        paging: true,
                        lengthChange: false,
                        pageLength: 50,
                        language: { searchPlaceholder: "Quick Search..." }
                    });

                    $('#selectAllParents').prop('checked', false).prop('disabled', false);
                    updateSelectedCount();
                    $('#smsProgressArea').addClass('d-none');
                    $('#smsProgressBar').css('width', '0%').text('0%');
                    $('#startSendingSms').prop('disabled', true).html('<i class="bi bi-send"></i> Start Sending SMS');
                    openModal('smsProgressModal');
                }
            },
            error: function() {
                Swal.close();
                Swal.fire('Error', 'Failed to load parents list', 'error');
            }
        });
    });

    $('#selectAllParents').on('change', function() {
        const isChecked = $(this).is(':checked');
        const t = $('#parentSmsTable').DataTable();
        const rows = t.rows({ search: 'applied' }).nodes();
        $('input.parent-checkbox:not(:disabled)', rows).prop('checked', isChecked);
        updateSelectedCount();
    });

    $(document).on('change', '.parent-checkbox', function() {
        updateSelectedCount();
    });

    function updateSelectedCount() {
        const t = $('#parentSmsTable').DataTable();
        const count = t.$('.parent-checkbox:checked').length;
        $('#selectedCount').text('Receivers: ' + count);
        $('#startSendingSms').prop('disabled', count === 0);
    }

    $('#startSendingSms').on('click', async function() {
        const t = $('#parentSmsTable').DataTable();
        const selectedRows = t.$('.parent-checkbox:checked').closest('tr');
        if (selectedRows.length === 0) return;

        const confirmed = await Swal.fire({
            title: 'Send SMS Credentials?',
            text: `You are about to send credentials to ${selectedRows.length} parents.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            confirmButtonText: 'Yes, Send Now'
        });

        if (!confirmed.isConfirmed) return;

        stopSmsRequest = false;
        $('#startSendingSms').prop('disabled', true).html('<i class="spinner-border spinner-border-sm"></i> Sending...');
        $('.parent-checkbox, #selectAllParents').prop('disabled', true);
        $('#smsProgressArea').removeClass('d-none');

        const total = selectedRows.length;
        let delivered = 0;
        let failed = 0;

        $('#smsProgressText').text(`0 / ${total}`);
        $('#smsDeliverySummary').empty();

        for (let i = 0; i < total; i++) {
            if (stopSmsRequest) break;

            const row = $(selectedRows[i]);
            const checkbox = row.find('.parent-checkbox');
            const parentID = checkbox.data('id') || row.data('parent-id');
            const statusCol = row.find('.status-col');

            row.addClass('table-warning');
            statusCol.html('<div class="spinner-border spinner-border-sm" style="color:#940000;" role="status"></div> <span class="small fw-bold" style="color:#940000;">Sending...</span>');

            if (row[0].scrollIntoViewIfNeeded) {
                row[0].scrollIntoViewIfNeeded();
            }

            try {
                const response = await $.ajax({
                    url: '{{ route("send_password_sms") }}',
                    type: 'POST',
                    data: { parentID: parentID },
                    headers: { 'X-CSRF-TOKEN': CSRF },
                    timeout: 45000
                });

                row.removeClass('table-warning');
                if (response.success) {
                    statusCol.html('<span class="text-success small fw-bold"><i class="bi bi-check-circle-fill"></i> Delivered</span>');
                    delivered++;
                    row.addClass('table-success');
                } else {
                    const errMsg = response.message || 'Failed';
                    statusCol.html(`<span class="text-danger small fw-bold" title="${esc(errMsg)}"><i class="bi bi-exclamation-circle-fill"></i> Failed</span>`);
                    failed++;
                    row.addClass('table-danger');
                }
            } catch (err) {
                console.error("SMS Error:", err);
                row.removeClass('table-warning').addClass('table-danger');
                let errText = 'Error';
                if (err.statusText === 'timeout') errText = 'Timeout';
                statusCol.html(`<span class="text-danger small fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> ${errText}</span>`);
                failed++;
            }

            const currentCount = delivered + failed;
            const percent = Math.round((currentCount / total) * 100);
            $('#smsProgressBar').css('width', percent + '%').text(percent + '%');
            $('#smsProgressText').text(`${currentCount} / ${total}`);
            $('#smsDeliverySummary').html(`<span class="text-success fw-bold">${delivered} Sent</span> | <span class="text-danger fw-bold">${failed} Failed</span>`);
        }

        $('.parent-checkbox, #selectAllParents').prop('disabled', false);
        $('#startSendingSms').html('<i class="bi bi-send"></i> Start Sending SMS');
        Swal.fire({ title: 'Completed', text: `SMS processing finished. Sent: ${delivered}, Failed: ${failed}`, icon: 'info' });
        loadParents();
    });

    // ===== Reset forms when modals close =====
    document.getElementById('editParentModal').addEventListener('hidden.bs.modal', function() {
        $('#editParentForm')[0].reset();
        clearErrors($('#editParentForm')[0]);
        $('#current_photo_preview').html('');
    });

});
</script>
@endpush
