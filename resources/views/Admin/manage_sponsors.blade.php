@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : (Session::get('user_type') === 'Staff' ? 'layouts.admin_corp' : 'layouts.teacher_corp'))
@section('title', 'Sponsors - ShuleXpert')
@section('page_title', 'Sponsors')
@section('page_breadcrumb', 'Manage Sponsors')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@php
    $sponsorTotal = $sponsors->count();
    $sponsorActive = $sponsors->where('status', 'Active')->count();
    $sponsorInactive = $sponsorTotal - $sponsorActive;
    $sponsorWithContact = $sponsors->filter(function ($s) {
        return !empty($s->phone) || !empty($s->email);
    })->count();
@endphp

<style>
    /* ===== Manage Sponsors - premium (Century Gothic, black text, #940000 accents) ===== */
    .sx-sp-page,
    .sx-sp-page .card,
    .sx-sp-page .btn,
    .sx-sp-page .form-control,
    .sx-sp-page .form-select,
    .sx-sp-page .table,
    .sx-sp-page .dataTables_wrapper,
    .sx-sp-modal,
    .sx-sp-modal .btn,
    .sx-sp-modal .form-control,
    .sx-sp-modal .form-select,
    .sx-sp-action-menu {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-sp-page,
    .sx-sp-page .section-title,
    .sx-sp-page .form-label,
    .sx-sp-page .card-body,
    .sx-sp-page .table,
    .sx-sp-page .table th,
    .sx-sp-page .table td,
    .sx-sp-page small,
    .sx-sp-page .text-muted,
    .sx-sp-page p,
    .sx-sp-page label,
    .sx-sp-page strong,
    .sx-sp-page .dataTables_wrapper,
    .sx-sp-page .dataTables_wrapper label,
    .sx-sp-page .dataTables_info,
    .sx-sp-page .page-link {
        color: #000 !important;
    }
    .sx-sp-page .btn,
    .sx-sp-page .form-control,
    .sx-sp-page .form-select,
    .sx-sp-modal .btn,
    .sx-sp-modal .form-control,
    .sx-sp-modal .form-select,
    .sx-sp-modal .input-group-text { border-radius: 0 !important; }

    .sx-sp-page .section-title { font-weight: 700; font-size: 1.05rem; margin-bottom: 0; }

    /* Panels */
    .sx-sp-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-sp-panel .card-body { padding: 1rem 1.15rem 1.25rem; }

    /* Stat cards */
    .sx-sp-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.95rem 1rem;
        height: 100%;
    }
    .sx-sp-stat .stat-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #000 !important;
        margin-bottom: 0.25rem;
    }
    .sx-sp-stat .stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #940000 !important;
        margin: 0;
        line-height: 1.2;
    }

    /* Toolbar */
    .sx-sp-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.95rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-sp-toolbar .sx-sp-btns { display: flex; flex-wrap: wrap; gap: 0.5rem; }

    /* Form controls */
    .sx-sp-page .form-label,
    .sx-sp-modal .form-label { font-size: 0.84rem; font-weight: 700; margin-bottom: 0.35rem; }
    .sx-sp-page .form-control,
    .sx-sp-page .form-select,
    .sx-sp-modal .form-control,
    .sx-sp-modal .form-select {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
        background-color: #fff;
    }
    .sx-sp-modal textarea.form-control { min-height: 80px; }
    .sx-sp-page .form-control:focus,
    .sx-sp-page .form-select:focus,
    .sx-sp-modal .form-control:focus,
    .sx-sp-modal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.2);
    }
    .sx-sp-modal .form-control.is-invalid,
    .sx-sp-modal .form-select.is-invalid { border-color: #dc3545; }
    .sx-sp-err {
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
    .sx-sp-modal .btn-secondary {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
    }
    .sx-sp-modal .btn-secondary:hover { background: #fff5f5 !important; color: #940000 !important; }

    /* Table */
    .sx-sp-page #sponsorsTable {
        width: 100% !important;
        border-color: #f0e4e4;
        margin-bottom: 0;
    }
    .sx-sp-page #sponsorsTable thead th {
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
    .sx-sp-page #sponsorsTable tbody td {
        vertical-align: middle;
        color: #000 !important;
        border-color: #f0e4e4 !important;
        padding: 0.8rem 0.85rem;
        background: #fff;
    }
    .sx-sp-page #sponsorsTable tbody tr:nth-child(even) td { background: #fcfcfc; }
    .sx-sp-page #sponsorsTable tbody tr:hover td { background: #fff8f8; }
    .sx-sp-name { font-weight: 800; color: #000 !important; line-height: 1.35; }
    .sx-sp-desc { display: block; font-size: 0.8rem; color: #000 !important; opacity: 0.75; margin-top: 2px; max-width: 320px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sx-sp-page .dataTables_wrapper .dataTables_filter input,
    .sx-sp-page .dataTables_wrapper .dataTables_length select {
        border: 1px solid #ddd;
        border-radius: 0;
        min-height: 36px;
        color: #000 !important;
    }
    .sx-sp-page .page-item.active .page-link {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }

    /* Badges: solid bg + white text (GXON white-badge rule) */
    .sx-sp-badge,
    .sx-sp-page .sx-sp-badge.badge {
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
    .sx-sp-badge-green { background: #198754 !important; }
    .sx-sp-badge-grey  { background: #6c757d !important; }

    /* 3-dot action menu */
    .sx-sp-action-dropdown { position: relative; display: inline-block; }
    .sx-sp-action-toggle {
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
    .sx-sp-action-toggle:hover,
    .sx-sp-action-dropdown.show .sx-sp-action-toggle { background: #f5f5f5; border-color: #940000; }
    .sx-sp-action-menu {
        display: none;
        position: fixed;
        min-width: 190px;
        background: #fff;
        border: 1px solid #dee2e6;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        z-index: 1070;
        padding: 4px 0;
    }
    .sx-sp-action-menu.show { display: block; }
    .sx-sp-action-menu .dropdown-item {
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
    .sx-sp-action-menu .dropdown-item:hover { background: #f5f5f5; color: #940000 !important; }
    .sx-sp-action-menu .dropdown-item i { color: #940000 !important; width: 16px; text-align: center; }
    .sx-sp-action-menu .dropdown-item.text-danger,
    .sx-sp-action-menu .dropdown-item.text-danger i { color: #dc3545 !important; }

    /* ===== Premium modals (white header, kicker, footer always visible) ===== */
    .sx-sp-modal { z-index: 1080 !important; pointer-events: auto !important; }
    .sx-sp-modal .modal-dialog {
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
        display: flex;
        pointer-events: auto !important;
    }
    .sx-sp-modal .modal-content {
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
    .sx-sp-modal form.sx-sp-form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    .sx-sp-modal .modal-header {
        background: #fff !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    .sx-sp-modal .sx-reg-kicker {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.2rem;
    }
    .sx-sp-modal .modal-title {
        color: #000 !important;
        font-weight: 700;
        font-size: 1.15rem;
        margin: 0;
    }
    .sx-sp-modal .modal-title i { color: #940000 !important; }
    .sx-sp-modal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: none !important;
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    .sx-sp-modal .modal-body,
    .sx-sp-modal .modal-body label,
    .sx-sp-modal .modal-body p,
    .sx-sp-modal .modal-body small,
    .sx-sp-modal .modal-body .text-muted,
    .sx-sp-modal .modal-body strong { color: #000 !important; }
    .sx-sp-modal .modal-body .text-danger,
    .sx-sp-modal .modal-body .sx-sp-err { color: #dc3545 !important; }
    .sx-sp-modal .input-group-text {
        background: #fff5f5;
        color: #000 !important;
        border-color: #ddd;
        font-weight: 700;
    }
    .sx-sp-modal .modal-footer {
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
    .sx-sp-modal .sx-sp-sec-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #000 !important;
        padding-bottom: 0.4rem;
        margin: 0.25rem 0 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-sp-modal .sx-sp-sec-title i { color: #940000 !important; margin-right: 4px; }
</style>

<div class="sx-sp-page">

    {{-- Stats --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-sm-6">
            <div class="sx-sp-stat">
                <span class="stat-label">Total Sponsors</span>
                <p class="stat-value" id="statTotalSponsors">{{ $sponsorTotal }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="sx-sp-stat">
                <span class="stat-label">Active</span>
                <p class="stat-value" id="statActiveSponsors">{{ $sponsorActive }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="sx-sp-stat">
                <span class="stat-label">Inactive</span>
                <p class="stat-value" id="statInactiveSponsors">{{ $sponsorInactive }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="sx-sp-stat">
                <span class="stat-label">With Contact Details</span>
                <p class="stat-value" id="statWithContact">{{ $sponsorWithContact }}</p>
            </div>
        </div>
    </div>

    <div class="card sx-sp-panel">
        <div class="card-body">
            <div class="sx-sp-toolbar">
                <div class="section-title"><i class="bi bi-people-fill me-1" style="color:#940000;"></i> Sponsors List</div>
                <div class="sx-sp-btns">
                    <button class="btn btn-primary-custom" type="button" id="addSponsorBtn">
                        <i class="bi bi-plus-circle"></i> Register New Sponsor
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="sponsorsTable" class="table table-hover align-middle mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sponsor Name</th>
                            <th>Contact Person</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-center" style="width:80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sponsors as $index => $sponsor)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="sx-sp-name">{{ $sponsor->sponsor_name }}</span>
                                @if(!empty($sponsor->description))
                                    <span class="sx-sp-desc" title="{{ $sponsor->description }}">{{ $sponsor->description }}</span>
                                @endif
                            </td>
                            <td>{{ $sponsor->contact_person ?? '-' }}</td>
                            <td>{{ $sponsor->phone ?? '-' }}</td>
                            <td>{{ $sponsor->email ?? '-' }}</td>
                            <td>
                                @if($sponsor->status == 'Active')
                                    <span class="badge sx-sp-badge sx-sp-badge-green">Active</span>
                                @else
                                    <span class="badge sx-sp-badge sx-sp-badge-grey">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="sx-sp-action-dropdown">
                                    <button type="button" class="sx-sp-action-toggle" title="Actions" aria-haspopup="true" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div class="sx-sp-action-menu" role="menu">
                                        <button type="button" class="dropdown-item edit-sponsor-btn" role="menuitem"
                                            data-id="{{ $sponsor->sponsorID }}"
                                            data-name="{{ $sponsor->sponsor_name }}"
                                            data-description="{{ $sponsor->description }}"
                                            data-contact="{{ $sponsor->contact_person }}"
                                            data-phone="{{ $sponsor->phone }}"
                                            data-email="{{ $sponsor->email }}"
                                            data-status="{{ $sponsor->status }}">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <button type="button" class="dropdown-item text-danger delete-sponsor-btn" role="menuitem"
                                            data-id="{{ $sponsor->sponsorID }}"
                                            data-name="{{ $sponsor->sponsor_name }}">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </div>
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

<!-- Add Sponsor Modal -->
<div class="modal fade sx-sp-modal" id="addSponsorModal" tabindex="-1" aria-labelledby="addSponsorModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Sponsors</div>
                    <h5 class="modal-title" id="addSponsorModalLabel"><i class="bi bi-plus-circle"></i> Register New Sponsor</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addSponsorForm" class="sx-sp-form">
                @csrf
                <div class="modal-body">
                    <div class="sx-sp-sec-title"><i class="bi bi-building"></i> Sponsor Information</div>
                    <div class="row g-3 mb-2">
                        <div class="col-12">
                            <label for="sponsor_name" class="form-label">Sponsor Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="sponsor_name" name="sponsor_name" required>
                            <div class="sx-sp-err" id="sponsor_name_error"></div>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            <div class="sx-sp-err" id="description_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                            <div class="sx-sp-err" id="status_error"></div>
                        </div>
                    </div>

                    <div class="sx-sp-sec-title"><i class="bi bi-telephone"></i> Contact Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="contact_person" class="form-label">Contact Person</label>
                            <input type="text" class="form-control" id="contact_person" name="contact_person">
                            <div class="sx-sp-err" id="contact_person_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="255712345678" pattern="255[0-9]{9}" maxlength="12" inputmode="numeric">
                            <small class="text-muted">Format: 255 + 9 digits (e.g., 255712345678)</small>
                            <div class="sx-sp-err" id="phone_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                            <div class="sx-sp-err" id="email_error"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle"></i> Register Sponsor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Sponsor Modal -->
<div class="modal fade sx-sp-modal" id="editSponsorModal" tabindex="-1" aria-labelledby="editSponsorModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Sponsors</div>
                    <h5 class="modal-title" id="editSponsorModalLabel"><i class="bi bi-pencil-square"></i> Edit Sponsor</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editSponsorForm" class="sx-sp-form">
                @csrf
                <input type="hidden" id="edit_sponsor_id" name="sponsor_id">
                <div class="modal-body">
                    <div class="sx-sp-sec-title"><i class="bi bi-building"></i> Sponsor Information</div>
                    <div class="row g-3 mb-2">
                        <div class="col-12">
                            <label for="edit_sponsor_name" class="form-label">Sponsor Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_sponsor_name" name="sponsor_name" required>
                            <div class="sx-sp-err" id="edit_sponsor_name_error"></div>
                        </div>
                        <div class="col-12">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                            <div class="sx-sp-err" id="edit_description_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_status" name="status" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                            <div class="sx-sp-err" id="edit_status_error"></div>
                        </div>
                    </div>

                    <div class="sx-sp-sec-title"><i class="bi bi-telephone"></i> Contact Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_contact_person" class="form-label">Contact Person</label>
                            <input type="text" class="form-control" id="edit_contact_person" name="contact_person">
                            <div class="sx-sp-err" id="edit_contact_person_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit_phone" name="phone" placeholder="255712345678" pattern="255[0-9]{9}" maxlength="12" inputmode="numeric">
                            <small class="text-muted">Format: 255 + 9 digits (e.g., 255712345678)</small>
                            <div class="sx-sp-err" id="edit_phone_error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                            <div class="sx-sp-err" id="edit_email_error"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle"></i> Update Sponsor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    var CSRF = $('meta[name="csrf-token"]').attr('content');

    function respMsg(xhr, fallback) {
        return (xhr && xhr.responseJSON && xhr.responseJSON.message) || fallback;
    }

    // ===== Modal helpers (Bootstrap 5, hard unlock, z-index 1080) =====
    var MODAL_IDS = ['addSponsorModal', 'editSponsorModal'];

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
            if (!document.querySelectorAll('.modal.show').length) hardUnlock();
        }
        setTimeout(function () { if (!anyModalOpen()) hardUnlock(); }, 450);
    }

    // Fallback dismiss handling (only when bootstrap JS is not available)
    if (!(window.bootstrap && bootstrap.Modal)) {
        $(document).on('click', '[data-bs-dismiss="modal"]', function () {
            closeModal($(this).closest('.modal')[0], true);
        });
    }

    MODAL_IDS.forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('hidden.bs.modal', function () {
            if (!anyModalOpen()) hardUnlock();
        });
    });

    // ===== DataTable (rows rendered server-side) =====
    var table = $('#sponsorsTable').DataTable({
        order: [[1, 'asc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        autoWidth: false,
        responsive: false,
        columnDefs: [{ orderable: false, targets: [6] }],
        language: {
            emptyTable: "No sponsors found",
            search: "Search:",
            lengthMenu: "Show _MENU_ records per page",
            info: "Showing _START_ to _END_ of _TOTAL_ records",
            infoEmpty: "No records available",
            infoFiltered: "(filtered from _MAX_ total records)",
            zeroRecords: "No matching records found"
        }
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
        var toggle = e.target.closest('.sx-sp-action-toggle');
        if (toggle) {
            e.preventDefault();
            e.stopPropagation();
            var dropdown = toggle.closest('.sx-sp-action-dropdown');
            var wasOpen = openMenu && openMenu.home === dropdown;
            closeActionMenus();
            if (wasOpen) return;
            var menu = dropdown.querySelector('.sx-sp-action-menu');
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
    $('#sponsorsTable').on('draw.dt', closeActionMenus);

    // ===== Phone helpers (255 + 9 digits; optional field) =====
    function formatPhone(phone) {
        var cleaned = String(phone || '').replace(/[^0-9]/g, '');
        if (cleaned.length === 10 && cleaned.charAt(0) === '0') return '255' + cleaned.substring(1);
        if (cleaned.length === 9) return '255' + cleaned;
        return cleaned;
    }

    function validatePhone(phone) {
        return /^255\d{9}$/.test(phone);
    }

    function clearErrors(form) {
        $(form).find('.sx-sp-err').hide().text('');
        $(form).find('.form-control, .form-select').removeClass('is-invalid');
    }

    function showFieldErrors(errors, prefix) {
        $.each(errors || {}, function(key, value) {
            $('#' + prefix + key + '_error').text(Array.isArray(value) ? value[0] : value).show();
            $('#' + prefix + key).addClass('is-invalid');
        });
    }

    // ===== Open Add Sponsor =====
    $('#addSponsorBtn').on('click', function() {
        openModal('addSponsorModal');
    });

    // ===== Add Sponsor Form Submit =====
    $('#addSponsorForm').on('submit', function(e) {
        e.preventDefault();
        clearErrors(this);

        var rawPhone = $.trim($('#phone').val());
        if (rawPhone !== '') {
            var phone = formatPhone(rawPhone);
            if (!validatePhone(phone)) {
                $('#phone_error').text('Phone must be 255 followed by 9 digits (e.g., 255712345678)').show();
                $('#phone').addClass('is-invalid');
                return false;
            }
            $('#phone').val(phone);
        }

        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Registering...');

        $.ajax({
            url: '{{ route("sponsors.store") }}',
            type: 'POST',
            data: $(this).serialize(),
            headers: { 'X-CSRF-TOKEN': CSRF },
            success: function(response) {
                submitBtn.prop('disabled', false).html(originalText);
                if (response.success) {
                    closeModal('addSponsorModal');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonColor: '#940000'
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(originalText);
                if (xhr.status === 422 && xhr.responseJSON) {
                    showFieldErrors(xhr.responseJSON.errors, '');
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: respMsg(xhr, 'Failed to register sponsor'),
                    confirmButtonColor: '#940000'
                });
            }
        });
    });

    // ===== Edit Sponsor Button Click =====
    $(document).on('click', '.edit-sponsor-btn', function() {
        var $btn = $(this);
        // use .attr() (not .data()) so numeric-looking values like phone stay strings
        var phone = String($btn.attr('data-phone') || '');

        $('#edit_sponsor_id').val($btn.attr('data-id'));
        $('#edit_sponsor_name').val($btn.attr('data-name'));
        $('#edit_description').val($btn.attr('data-description') || '');
        $('#edit_contact_person').val($btn.attr('data-contact') || '');
        $('#edit_phone').val(phone);
        $('#edit_email').val($btn.attr('data-email') || '');
        $('#edit_status').val($btn.attr('data-status') || 'Active');

        clearErrors($('#editSponsorForm')[0]);
        openModal('editSponsorModal');
    });

    // ===== Edit Sponsor Form Submit =====
    $('#editSponsorForm').on('submit', function(e) {
        e.preventDefault();
        clearErrors(this);

        var sponsorId = $('#edit_sponsor_id').val();

        var rawPhone = $.trim($('#edit_phone').val());
        if (rawPhone !== '') {
            var phone = formatPhone(rawPhone);
            if (!validatePhone(phone)) {
                $('#edit_phone_error').text('Phone must be 255 followed by 9 digits (e.g., 255712345678)').show();
                $('#edit_phone').addClass('is-invalid');
                return false;
            }
            $('#edit_phone').val(phone);
        }

        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

        $.ajax({
            url: '{{ url("sponsors/update") }}/' + sponsorId,
            type: 'POST',
            data: $(this).serialize(),
            headers: { 'X-CSRF-TOKEN': CSRF },
            success: function(response) {
                submitBtn.prop('disabled', false).html(originalText);
                if (response.success) {
                    closeModal('editSponsorModal');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonColor: '#940000'
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html(originalText);
                if (xhr.status === 422 && xhr.responseJSON) {
                    showFieldErrors(xhr.responseJSON.errors, 'edit_');
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: respMsg(xhr, 'Failed to update sponsor'),
                    confirmButtonColor: '#940000'
                });
            }
        });
    });

    // ===== Delete Sponsor Button Click =====
    $(document).on('click', '.delete-sponsor-btn', function() {
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');

        Swal.fire({
            title: 'Are you sure?',
            text: 'Delete sponsor "' + name + '"?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("sponsors/delete") }}/' + id,
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    headers: { 'X-CSRF-TOKEN': CSRF },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                confirmButtonColor: '#940000'
                            }).then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: respMsg(xhr, 'Failed to delete sponsor'),
                            confirmButtonColor: '#940000'
                        });
                    }
                });
            }
        });
    });

    // ===== Reset forms when modals close =====
    document.getElementById('addSponsorModal').addEventListener('hidden.bs.modal', function() {
        $('#addSponsorForm')[0].reset();
        clearErrors($('#addSponsorForm')[0]);
    });
    document.getElementById('editSponsorModal').addEventListener('hidden.bs.modal', function() {
        $('#editSponsorForm')[0].reset();
        clearErrors($('#editSponsorForm')[0]);
    });
});
</script>
@endpush
