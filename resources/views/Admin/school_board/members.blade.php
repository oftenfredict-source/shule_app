@extends('layouts.admin_corp')
@section('title', 'Board Members - ShuleXpert')
@section('page_title', 'Board Members')
@section('page_breadcrumb', 'School Board')

@push('styles')
<style>
    .sx-board-page,
    .sx-board-page .btn,
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-page .table,
    .sx-board-modal,
    .sx-board-modal .btn,
    .sx-board-modal .form-control,
    .sx-board-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-board-page .fa,
    .sx-board-modal .fa { font-family: FontAwesome !important; }
    .sx-board-page,
    .sx-board-page label,
    .sx-board-page p,
    .sx-board-page small,
    .sx-board-page .text-muted,
    .sx-board-page strong,
    .sx-board-page h2,
    .sx-board-page h5,
    .sx-board-page td,
    .sx-board-page th,
    .sx-board-modal,
    .sx-board-modal label,
    .sx-board-modal p,
    .sx-board-modal small { color: #000; }
    .sx-board-page .btn,
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-page .card,
    .sx-board-modal .btn,
    .sx-board-modal .form-control,
    .sx-board-modal .form-select,
    .sx-board-modal .modal-content { border-radius: 0 !important; }

    .sx-board-toolbar,
    .sx-board-panel,
    .sx-board-nav-wrap {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-board-toolbar { padding: 1rem 1.15rem; }
    .sx-board-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-board-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-board-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-board-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }

    .sx-board-nav-wrap { padding: 0.75rem 1rem; }
    .sx-board-nav { display: flex; flex-wrap: wrap; gap: 8px; }
    .sx-board-nav a {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 12px; border: 1px solid #f0e4e4; background: #fff;
        color: #000 !important; -webkit-text-fill-color: #000 !important;
        text-decoration: none; font-size: 0.82rem; font-weight: 700;
    }
    .sx-board-nav a:hover { border-color: #940000; color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    .sx-board-nav a.active,
    .sx-board-nav a.active i {
        background: #940000 !important; border-color: #940000 !important;
        color: #fff !important; -webkit-text-fill-color: #fff !important;
    }

    .sx-board-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 767.98px) { .sx-board-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 420px) { .sx-board-stats { grid-template-columns: 1fr; } }
    .sx-board-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.85rem 1rem;
    }
    .sx-board-stat .stat-label {
        display: block; font-size: 0.68rem; font-weight: 800;
        letter-spacing: 0.06em; text-transform: uppercase;
        color: #940000; margin-bottom: 0.2rem;
    }
    .sx-board-stat .stat-value {
        font-size: 1.25rem; font-weight: 800; color: #000; margin: 0;
    }

    .sx-board-page .btn-primary-custom,
    .sx-board-page .btn-primary,
    .sx-board-modal .btn-primary-custom,
    .sx-board-modal .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-board-page .btn-outline-secondary,
    .sx-board-modal .btn-secondary,
    .sx-board-modal .btn-light {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-board-page .sx-board-action {
        width: 34px; height: 34px; padding: 0;
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid #940000 !important;
        background: #fff !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        border-radius: 0 !important;
    }
    .sx-board-page .sx-board-action i {
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
    }
    .sx-board-page .sx-board-action:hover,
    .sx-board-page .sx-board-action:hover i {
        background: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-board-page label,
    .sx-board-modal label {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.04em;
        text-transform: uppercase; margin-bottom: 0.3rem; display: block; color: #000;
    }
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-modal .form-control,
    .sx-board-modal .form-select,
    .sx-board-modal textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
        border-radius: 0 !important;
    }
    .sx-board-panel-body { padding: 1rem 1.1rem 1.15rem; }
    .sx-board-panel-head {
        display: flex; flex-wrap: wrap; justify-content: space-between;
        align-items: center; gap: 0.75rem; margin-bottom: 0.85rem;
    }
    .sx-board-panel-head h5 {
        margin: 0; font-weight: 800; font-size: 0.95rem; color: #000;
    }
    .sx-board-panel-head h5 i { color: #940000; margin-right: 0.35rem; }

    .sx-board-page .table-responsive {
        display: block; width: 100%; max-width: 100%;
        overflow-x: auto; -webkit-overflow-scrolling: touch;
    }
    .sx-board-page .table-responsive > .table { margin-bottom: 0; min-width: 920px; }
    .sx-board-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-board-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-bottom: 1px solid #f0e4e4 !important;
        white-space: nowrap;
    }
    .sx-board-page .table td {
        vertical-align: middle; border-color: #f3eaea; color: #000; font-size: 0.9rem;
    }
    .sx-board-page #boardMembersTable .col-email {
        max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .sx-board-page #boardMembersTable th.col-actions,
    .sx-board-page #boardMembersTable td.col-actions {
        position: sticky; right: 0; z-index: 2; min-width: 168px;
        background: #fff; box-shadow: -6px 0 10px rgba(0,0,0,0.06);
    }
    .sx-board-page #boardMembersTable thead th.col-actions {
        background: #fcf7f7 !important; z-index: 3;
    }
    .sx-board-page #boardMembersTable tbody tr:hover td.col-actions { background: #faf6f6; }
    .sx-board-page .table-scroll-hint {
        font-size: 0.78rem; color: #000; opacity: 0.65; margin-top: 6px; text-align: right;
    }
    @media (min-width: 1201px) { .sx-board-page .table-scroll-hint { display: none; } }

    .sx-board-chip {
        display: inline-block;
        border: 1px solid #940000;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        background: rgba(148,0,0,0.05);
        font-weight: 800; font-size: 0.72rem;
        padding: 0.15rem 0.45rem; border-radius: 0; white-space: nowrap;
    }
    .sx-board-chip.is-ok {
        border-color: #198754; color: #198754 !important; -webkit-text-fill-color: #198754 !important;
        background: rgba(25,135,84,0.08);
    }
    .sx-board-chip.is-muted {
        border-color: #999; color: #555 !important; -webkit-text-fill-color: #555 !important;
        background: #f5f5f5;
    }
    .swal2-container { z-index: 30000 !important; }

    .sx-board-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-board-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-board-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-board-modal .modal-content > form {
        display: flex !important; flex-direction: column; flex: 1 1 auto;
        min-height: 0; overflow: hidden; margin: 0;
    }
    .sx-board-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-board-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-board-modal .modal-title {
        background: transparent !important; color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-board-modal .btn-close { color: #000 !important; opacity: 1; margin-left: auto; }
    .sx-board-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        max-height: calc(100vh - 11rem); background: #fcfcfc !important;
        color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-board-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-board-modal .list-group-item {
        border-radius: 0 !important; border-color: #f0e4e4; color: #000;
    }
    .sx-board-modal .text-danger { color: #940000 !important; }
    .sx-board-login-box {
        border: 1px solid #f0e4e4; background: #fff; padding: 0.75rem 1rem;
    }
</style>
@endpush

@section('content')
@php
    $activeCount = $members->where('status', 'Active')->count();
    $inactiveCount = $members->where('status', 'Inactive')->count();
    $formerCount = $members->where('status', 'Former')->count();
    $withPosition = $members->whereNotNull('positionID')->count();
@endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title ?? 'Board Members' }}</h2>
                <p class="section-hint">{{ $subtitle ?? 'Register and manage school board members.' }}</p>
            </div>
            <div class="sx-board-btns">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="openPositionModalBtn">
                    <i class="fa fa-briefcase"></i> Manage Positions
                </button>
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAddMemberBtn">
                    <i class="fa fa-plus"></i> Register Member
                </button>
            </div>
        </div>
    </div>

    <div class="sx-board-nav-wrap">
        <div class="sx-board-nav">
            @foreach($menu as $item)
                <a href="{{ route($item['route']) }}" class="{{ $section === $item['key'] ? 'active' : '' }}">
                    <i class="fa {{ $item['icon'] }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="sx-board-stats">
        <div class="sx-board-stat">
            <span class="stat-label">Total Members</span>
            <p class="stat-value">{{ $members->count() }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Active</span>
            <p class="stat-value">{{ $activeCount }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">With Position</span>
            <p class="stat-value">{{ $withPosition }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Inactive / Former</span>
            <p class="stat-value">{{ $inactiveCount + $formerCount }}</p>
        </div>
    </div>

    <div class="sx-board-panel">
        <div class="sx-board-panel-body">
            <div class="sx-board-panel-head">
                <h5><i class="fa fa-users"></i> Board Members</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="boardMembersTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Phone</th>
                            <th class="col-email">Email</th>
                            <th class="d-none d-xl-table-cell">Occupation</th>
                            <th>Term</th>
                            <th>Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $index => $member)
                            <tr data-member-id="{{ $member->memberID }}">
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $member->full_name }}</strong>
                                    @if($member->gender)
                                        <br><small class="text-muted">{{ $member->gender }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($member->position)
                                        <span class="sx-board-chip">{{ $member->position->position_name }}</span>
                                    @else
                                        <span class="text-muted">Not assigned</span>
                                    @endif
                                </td>
                                <td>{{ $member->phone ?: '—' }}</td>
                                <td class="col-email" title="{{ $member->email ?: '' }}">{{ $member->email ?: '—' }}</td>
                                <td class="d-none d-xl-table-cell">{{ $member->occupation ?: '—' }}</td>
                                <td class="small">
                                    {{ $member->appointed_date ? $member->appointed_date->format('d M Y') : '-' }}
                                    @if($member->term_end_date)
                                        <br>to {{ $member->term_end_date->format('d M Y') }}
                                    @endif
                                </td>
                                <td>
                                    @if($member->status === 'Active')
                                        <span class="sx-board-chip is-ok">Active</span>
                                    @elseif($member->status === 'Inactive')
                                        <span class="sx-board-chip is-muted">Inactive</span>
                                    @else
                                        <span class="sx-board-chip is-muted">Former</span>
                                    @endif
                                </td>
                                <td class="text-nowrap col-actions">
                                    <button type="button" class="btn btn-sm sx-board-action assign-position-btn"
                                        data-id="{{ $member->memberID }}"
                                        data-name="{{ $member->full_name }}"
                                        data-position="{{ $member->positionID }}"
                                        title="Assign position">
                                        <i class="fa fa-briefcase"></i>
                                    </button>
                                    @if($member->user_id || $member->username)
                                        <button type="button" class="btn btn-sm sx-board-action generate-member-password-btn"
                                            data-id="{{ $member->memberID }}"
                                            data-name="{{ $member->full_name }}"
                                            title="Reset password to surname (UPPERCASE)">
                                            <i class="fa fa-key"></i>
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm sx-board-action edit-member-btn"
                                        data-id="{{ $member->memberID }}"
                                        data-first="{{ $member->first_name }}"
                                        data-middle="{{ $member->middle_name }}"
                                        data-last="{{ $member->last_name }}"
                                        data-gender="{{ $member->gender }}"
                                        data-phone="{{ $member->phone }}"
                                        data-email="{{ $member->email }}"
                                        data-occupation="{{ $member->occupation }}"
                                        data-organization="{{ $member->organization }}"
                                        data-national="{{ $member->national_id }}"
                                        data-address="{{ $member->address }}"
                                        data-position="{{ $member->positionID }}"
                                        data-appointed="{{ $member->appointed_date ? $member->appointed_date->format('Y-m-d') : '' }}"
                                        data-term-end="{{ $member->term_end_date ? $member->term_end_date->format('Y-m-d') : '' }}"
                                        data-status="{{ $member->status }}"
                                        data-notes="{{ $member->notes }}"
                                        data-username="{{ $member->username }}"
                                        data-has-login="{{ $member->user_id ? '1' : '0' }}"
                                        title="Edit">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm sx-board-action delete-member-btn"
                                        data-id="{{ $member->memberID }}"
                                        data-name="{{ $member->full_name }}"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No board members yet. Click <strong>Register Member</strong> to add the first one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="table-scroll-hint mb-0"><i class="fa fa-arrows-h"></i> Scroll table sideways to see all columns — action buttons stay on the right.</p>
        </div>
    </div>
</div>

{{-- Register / Edit Member Modal --}}
<div class="modal fade sx-board-modal" id="memberModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="memberModalTitle">Register Board Member</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="memberForm">
                @csrf
                <input type="hidden" name="memberID" id="memberID">
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-4 mb-2">
                            <label>First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="first_name" id="first_name" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Middle Name</label>
                            <input type="text" class="form-control" name="middle_name" id="middle_name">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="last_name" id="last_name" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Gender</label>
                            <select class="form-select" name="gender" id="gender">
                                <option value="">- Select -</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="phone" id="phone" placeholder="255..." required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="email" required placeholder="Used as portal username">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Occupation</label>
                            <input type="text" class="form-control" name="occupation" id="occupation">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Organization / Institution</label>
                            <input type="text" class="form-control" name="organization" id="organization">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>National ID / Passport <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="national_id" id="national_id" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Position</label>
                            <select class="form-select" name="positionID" id="positionID">
                                <option value="">- Assign later -</option>
                                @foreach($positions->where('is_active', true) as $pos)
                                    <option value="{{ $pos->positionID }}">{{ $pos->position_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Appointed Date</label>
                            <input type="date" class="form-control" name="appointed_date" id="appointed_date">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Term End Date</label>
                            <input type="date" class="form-control" name="term_end_date" id="term_end_date">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Former">Former</option>
                            </select>
                        </div>
                        <div class="col-12 mb-2">
                            <label>Address</label>
                            <textarea class="form-control" name="address" id="address" rows="2"></textarea>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="border-top pt-3">
                                <h6 style="color:#940000;font-weight:800;margin-bottom:0.75rem;">
                                    <i class="fa fa-key"></i> Portal login
                                </h6>
                                <p class="small text-muted mb-2">
                                    Sign in at the main login page. Dashboard content depends on position.
                                </p>
                                <div class="sx-board-login-box" id="portalLoginPreview">
                                    <div><strong>Username:</strong> <span id="previewLoginEmail" class="text-muted">Enter email above</span></div>
                                    <div class="mt-1"><strong>Password:</strong> <span id="previewLoginPassword" class="text-muted">LAST NAME in capitals (e.g. FRED)</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-1">
                            <label>Notes</label>
                            <textarea class="form-control" name="notes" id="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="memberSubmitBtn">Save Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Assign Position Modal --}}
<div class="modal fade sx-board-modal" id="assignPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title">Assign Position</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignPositionForm">
                @csrf
                <input type="hidden" name="memberID" id="assignMemberID">
                <div class="modal-body">
                    <p class="mb-2">Member: <strong id="assignMemberName"></strong></p>
                    <label>Position</label>
                    <select class="form-select" name="positionID" id="assignPositionID">
                        <option value="">- No position -</option>
                        @foreach($positions->where('is_active', true) as $pos)
                            <option value="{{ $pos->positionID }}">{{ $pos->position_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Manage Positions Modal --}}
<div class="modal fade sx-board-modal" id="positionsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title">Board Positions</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group mb-3" id="positionsList">
                    @foreach($positions as $pos)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $pos->position_name }}</span>
                            <span class="sx-board-chip {{ $pos->is_active ? 'is-ok' : 'is-muted' }}">
                                {{ $pos->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
                <form id="addPositionForm" class="border-top pt-3">
                    @csrf
                    <label>Add custom position</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="position_name" id="newPositionName" placeholder="e.g. Legal Advisor" required>
                        <button type="submit" class="btn btn-primary-custom">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
    if (typeof jQuery !== 'undefined' && typeof bootstrap !== 'undefined') {
        var $ = jQuery;
        if (!($.fn.modal && $.fn.modal._sxShim)) {
            $.fn.modal = function (action) {
                return this.each(function () {
                    var el = this;
                    var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
                    if (action === 'show') instance.show();
                    else if (action === 'hide') instance.hide();
                    else if (action === 'toggle') instance.toggle();
                });
            };
            $.fn.modal._sxShim = true;
        }
    }
})();
</script>
<script>
(function () {
    function ready(fn) {
        if (document.readyState !== 'loading') fn();
        else document.addEventListener('DOMContentLoaded', fn);
    }

    ready(function () {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
    const memberForm = document.getElementById('memberForm');
    const memberModal = document.getElementById('memberModal');
    const assignForm = document.getElementById('assignPositionForm');
    const positionForm = document.getElementById('addPositionForm');
    if (!memberForm || !memberModal) return;

    function openModal(el) {
        if (!el) return;
        // Prefer Bootstrap 4 / jQuery path used by Admin layout
        if (window.jQuery && jQuery.fn && typeof jQuery.fn.modal === 'function') {
            jQuery(el).modal('show');
            return;
        }
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
    }

    function closeModal(el) {
        if (!el) return;
        if (window.jQuery && jQuery.fn && typeof jQuery.fn.modal === 'function') {
            jQuery(el).modal('hide');
            return;
        }
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        }
    }

    function defaultPasswordFromLastName(lastName) {
        const s = (lastName || '').trim().toUpperCase();
        return s || 'MEMBER';
    }

    function updatePortalLoginPreview() {
        const emailEl = document.getElementById('email');
        const lastEl = document.getElementById('last_name');
        const previewEmail = document.getElementById('previewLoginEmail');
        const previewPassword = document.getElementById('previewLoginPassword');
        if (!previewEmail || !previewPassword) return;
        const email = (emailEl && emailEl.value) ? emailEl.value.trim() : '';
        const last = (lastEl && lastEl.value) ? lastEl.value.trim() : '';
        previewEmail.textContent = email || 'Enter email above';
        previewEmail.className = email ? '' : 'text-muted';
        previewPassword.textContent = last ? defaultPasswordFromLastName(last) : 'LAST NAME in capitals (e.g. FRED)';
        previewPassword.className = last ? '' : 'text-muted';
    }

    function resetMemberForm() {
        memberForm.reset();
        document.getElementById('memberID').value = '';
        document.getElementById('status').value = 'Active';
        document.getElementById('memberModalTitle').textContent = 'Register Board Member';
        document.getElementById('memberSubmitBtn').textContent = 'Save Member';
        updatePortalLoginPreview();
    }

    function jsonHeaders() {
        return {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf
        };
    }

    function parseErrorMessage(data, fallback) {
        if (!data) return fallback;
        if (data.message) return data.message;
        if (data.errors) {
            try {
                return Object.values(data.errors).flat().join('\n');
            } catch (e) {}
        }
        return fallback;
    }

    ['email', 'last_name'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', updatePortalLoginPreview);
    });

    document.getElementById('openAddMemberBtn').addEventListener('click', function () {
        resetMemberForm();
        openModal(memberModal);
    });

    document.getElementById('openPositionModalBtn').addEventListener('click', function () {
        openModal(document.getElementById('positionsModal'));
    });

    document.querySelectorAll('.edit-member-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('memberID').value = btn.dataset.id || '';
            document.getElementById('first_name').value = btn.dataset.first || '';
            document.getElementById('middle_name').value = btn.dataset.middle || '';
            document.getElementById('last_name').value = btn.dataset.last || '';
            document.getElementById('gender').value = btn.dataset.gender || '';
            document.getElementById('phone').value = btn.dataset.phone || '';
            document.getElementById('email').value = btn.dataset.email || '';
            document.getElementById('occupation').value = btn.dataset.occupation || '';
            document.getElementById('organization').value = btn.dataset.organization || '';
            document.getElementById('national_id').value = btn.dataset.national || '';
            document.getElementById('address').value = btn.dataset.address || '';
            document.getElementById('positionID').value = btn.dataset.position || '';
            document.getElementById('appointed_date').value = btn.dataset.appointed || '';
            document.getElementById('term_end_date').value = btn.dataset.termEnd || '';
            document.getElementById('status').value = btn.dataset.status || 'Active';
            document.getElementById('notes').value = btn.dataset.notes || '';
            document.getElementById('memberModalTitle').textContent = 'Edit Board Member';
            document.getElementById('memberSubmitBtn').textContent = 'Update Member';
            updatePortalLoginPreview();
            openModal(memberModal);
        });
    });

    document.querySelectorAll('.assign-position-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('assignMemberID').value = btn.dataset.id || '';
            document.getElementById('assignMemberName').textContent = btn.dataset.name || '';
            document.getElementById('assignPositionID').value = btn.dataset.position || '';
            openModal(document.getElementById('assignPositionModal'));
        });
    });

    document.querySelectorAll('.generate-member-password-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                icon: 'question',
                title: 'Reset password to surname?',
                text: (btn.dataset.name || 'Member') + ' — password will be LAST NAME in capitals.',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Generate'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                fetch(`{{ route('admin.school_board.members.generate_password') }}`, {
                    method: 'POST',
                    headers: Object.assign({ 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' }, jsonHeaders()),
                    body: new URLSearchParams({ memberID: btn.dataset.id, _token: csrf })
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (!data.success) {
                        Swal.fire({ icon: 'error', title: 'Failed', text: parseErrorMessage(data, 'Could not generate password.'), confirmButtonColor: '#940000' });
                        return;
                    }
                    Swal.fire({
                        icon: 'success',
                        title: 'Password generated',
                        html: '<p><strong>Username:</strong> ' + (data.username || '') + '</p>'
                            + '<p><strong>Password:</strong> <code>' + (data.password || '') + '</code></p>'
                            + '<p class="small text-muted mb-0">' + (data.sms_note || '') + '</p>',
                        confirmButtonColor: '#940000'
                    });
                })
                .catch(function () {
                    Swal.fire({ icon: 'error', title: 'Failed', text: 'Could not generate password.', confirmButtonColor: '#940000' });
                });
            });
        });
    });

    document.querySelectorAll('.delete-member-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                icon: 'warning',
                title: 'Delete member?',
                text: btn.dataset.name || '',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                fetch(`{{ route('admin.school_board.members.delete') }}`, {
                    method: 'POST',
                    headers: Object.assign({ 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' }, jsonHeaders()),
                    body: new URLSearchParams({ memberID: btn.dataset.id, _token: csrf })
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: 'Deleted', text: data.message, confirmButtonColor: '#940000' })
                            .then(function () { location.reload(); });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Failed', text: parseErrorMessage(data, 'Delete failed'), confirmButtonColor: '#940000' });
                    }
                })
                .catch(function () {
                    Swal.fire({ icon: 'error', title: 'Failed', text: 'Delete failed', confirmButtonColor: '#940000' });
                });
            });
        });
    });

    memberForm.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const submitBtn = document.getElementById('memberSubmitBtn');
        const memberID = document.getElementById('memberID').value;
        const url = memberID
            ? `{{ route('admin.school_board.members.update') }}`
            : `{{ route('admin.school_board.members.store') }}`;
        const formData = new FormData(memberForm);
        if (!formData.get('_token') && csrf) {
            formData.append('_token', csrf);
        }
        // Empty select must not break integer validation
        if (!formData.get('positionID')) {
            formData.set('positionID', '');
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';
        }

        fetch(url, {
            method: 'POST',
            headers: jsonHeaders(),
            body: formData,
            credentials: 'same-origin'
        })
        .then(async function (res) {
            let data = {};
            try { data = await res.json(); } catch (err) { data = {}; }
            if (!res.ok || !data.success) {
                throw new Error(parseErrorMessage(data, 'Save failed (HTTP ' + res.status + ')'));
            }
            return data;
        })
        .then(function (data) {
            closeModal(memberModal);
            let html = data.message || 'Saved.';
            if (data.username && data.password) {
                html = '<p>' + (data.message || 'Saved.') + '</p>'
                    + '<p><strong>Username:</strong> ' + data.username + '</p>'
                    + '<p><strong>Password:</strong> <code>' + data.password + '</code></p>';
            }
            Swal.fire({ icon: 'success', title: 'Success', html: html, confirmButtonColor: '#940000' })
                .then(function () { location.reload(); });
        })
        .catch(function (err) {
            Swal.fire({ icon: 'error', title: 'Failed', text: (err && err.message) ? err.message : 'Save failed', confirmButtonColor: '#940000' });
        })
        .finally(function () {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = memberID ? 'Update Member' : 'Save Member';
            }
        });
    });

    if (assignForm) {
        assignForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(assignForm);
            if (!formData.get('_token') && csrf) formData.append('_token', csrf);
            fetch(`{{ route('admin.school_board.members.assign_position') }}`, {
                method: 'POST',
                headers: jsonHeaders(),
                body: formData,
                credentials: 'same-origin'
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'Success', text: data.message, confirmButtonColor: '#940000' })
                        .then(function () { location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Failed', text: parseErrorMessage(data, 'Assign failed'), confirmButtonColor: '#940000' });
                }
            })
            .catch(function () {
                Swal.fire({ icon: 'error', title: 'Failed', text: 'Assign failed', confirmButtonColor: '#940000' });
            });
        });
    }

    if (positionForm) {
        positionForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(positionForm);
            if (!formData.get('_token') && csrf) formData.append('_token', csrf);
            fetch(`{{ route('admin.school_board.positions.store') }}`, {
                method: 'POST',
                headers: jsonHeaders(),
                body: formData,
                credentials: 'same-origin'
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'Success', text: data.message, confirmButtonColor: '#940000' })
                        .then(function () { location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Failed', text: parseErrorMessage(data, 'Could not add position'), confirmButtonColor: '#940000' });
                }
            })
            .catch(function () {
                Swal.fire({ icon: 'error', title: 'Failed', text: 'Could not add position', confirmButtonColor: '#940000' });
            });
        });
    }
    });
})();
</script>
@endpush
