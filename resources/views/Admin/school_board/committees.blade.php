@extends('layouts.admin_corp')
@section('title', 'Committees - ShuleXpert')
@section('page_title', 'Committees')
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
    .sx-board-chip.is-info {
        border-color: #0d6efd; color: #0d6efd !important; -webkit-text-fill-color: #0d6efd !important;
        background: rgba(13,110,253,0.08);
    }
    .sx-board-chip.is-warn {
        border-color: #b35a00; color: #b35a00 !important; -webkit-text-fill-color: #b35a00 !important;
        background: rgba(179,90,0,0.08);
    }
    .sx-board-chip.is-danger {
        border-color: #dc3545; color: #dc3545 !important; -webkit-text-fill-color: #dc3545 !important;
        background: rgba(220,53,69,0.08);
    }
    .sx-board-chip.is-chair {
        border-color: #940000; background: #940000;
        color: #fff !important; -webkit-text-fill-color: #fff !important;
    }
    .sx-board-chip.is-secretary {
        border-color: #b35a00; color: #b35a00 !important; -webkit-text-fill-color: #b35a00 !important;
        background: #fff0e6;
    }

    .committee-card {
        border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        background: #fff; margin-bottom: 1rem; box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .committee-card-header {
        display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start;
        gap: 10px; padding: 14px 16px; border-bottom: 1px solid #f0e4e4;
    }
    .committee-card-header h5 {
        margin: 0; font-weight: 800; color: #000; font-size: 1.05rem;
    }
    .committee-card-header .meta { font-size: 0.82rem; color: #000; margin-top: 4px; }
    .committee-card-body { padding: 12px 16px 16px; }
    .sx-board-page .committee-members-table.table { min-width: 560px; }
    .sx-board-page .committee-members-table th,
    .sx-board-page .committee-members-table td { font-size: 0.88rem; vertical-align: middle; }
    .sx-board-actions-group { display: flex; flex-wrap: wrap; align-items: center; gap: 0.35rem; }
</style>
@endpush

@section('content')
@php
    $activeCount = $committees->where('status', 'Active')->count();
    $inactiveCount = $committees->where('status', 'Inactive')->count();
    $totalAssignments = $committees->sum(fn ($c) => $c->members->count());
    $withMembers = $committees->filter(fn ($c) => $c->members->count() > 0)->count();
@endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title ?? 'Committees' }}</h2>
                <p class="section-hint">{{ $subtitle ?? 'Organize board committees and assign members to each committee.' }}</p>
            </div>
            <div class="sx-board-btns">
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAddCommitteeBtn">
                    <i class="fa fa-plus"></i> Create Committee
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
            <span class="stat-label">Total Committees</span>
            <p class="stat-value">{{ $committees->count() }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Active</span>
            <p class="stat-value">{{ $activeCount }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">With Members</span>
            <p class="stat-value">{{ $withMembers }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Assignments</span>
            <p class="stat-value">{{ $totalAssignments }}</p>
        </div>
    </div>

    <div class="sx-board-panel">
        <div class="sx-board-panel-body">
            <div class="sx-board-panel-head">
                <h5><i class="fa fa-sitemap"></i> Committees</h5>
            </div>

            @forelse($committees as $committee)
                <div class="committee-card" data-committee-id="{{ $committee->committeeID }}">
                    <div class="committee-card-header">
                        <div>
                            <h5>
                                {{ $committee->committee_name }}
                                @if($committee->status === 'Active')
                                    <span class="sx-board-chip is-ok">Active</span>
                                @else
                                    <span class="sx-board-chip is-muted">Inactive</span>
                                @endif
                            </h5>
                            <div class="meta">
                                @if($committee->committee_code)
                                    Code: {{ $committee->committee_code }} ·
                                @endif
                                Formed: {{ $committee->formed_date ? $committee->formed_date->format('d M Y') : '-' }} ·
                                {{ $committee->members->count() }} member{{ $committee->members->count() === 1 ? '' : 's' }}
                            </div>
                            @if($committee->description)
                                <div class="meta" style="margin-top:6px;">{{ $committee->description }}</div>
                            @endif
                        </div>
                        <div class="sx-board-actions-group">
                            <button type="button" class="btn btn-sm btn-outline-secondary assign-member-btn"
                                data-id="{{ $committee->committeeID }}"
                                data-name="{{ $committee->committee_name }}">
                                <i class="fa fa-user-plus"></i> Assign
                            </button>
                            <button type="button" class="btn btn-sm sx-board-action edit-committee-btn"
                                data-id="{{ $committee->committeeID }}"
                                data-name="{{ $committee->committee_name }}"
                                data-code="{{ $committee->committee_code }}"
                                data-description="{{ $committee->description }}"
                                data-status="{{ $committee->status }}"
                                data-formed="{{ $committee->formed_date ? $committee->formed_date->format('Y-m-d') : '' }}"
                                title="Edit">
                                <i class="fa fa-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm sx-board-action delete-committee-btn"
                                data-id="{{ $committee->committeeID }}"
                                data-name="{{ $committee->committee_name }}"
                                title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="committee-card-body">
                        @if($committee->members->isEmpty())
                            <p class="text-muted mb-0 small">No members assigned yet. Click <strong>Assign</strong> to add board members.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0 committee-members-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Board Position</th>
                                            <th>Committee Role</th>
                                            <th>Assigned</th>
                                            <th style="width:70px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($committee->members->sortBy(function ($m) {
                                            $order = ['Chair' => 1, 'Secretary' => 2, 'Member' => 3];
                                            return ($order[$m->pivot->committee_role] ?? 9) . $m->full_name;
                                        }) as $member)
                                            @php
                                                $role = $member->pivot->committee_role ?? 'Member';
                                                $roleClass = $role === 'Chair' ? 'is-chair' : ($role === 'Secretary' ? 'is-secretary' : '');
                                            @endphp
                                            <tr>
                                                <td><strong>{{ $member->full_name }}</strong></td>
                                                <td>{{ optional($member->position)->position_name ?: '-' }}</td>
                                                <td><span class="sx-board-chip {{ $roleClass }}">{{ $role }}</span></td>
                                                <td>
                                                    {{ $member->pivot->assigned_date
                                                        ? \Carbon\Carbon::parse($member->pivot->assigned_date)->format('d M Y')
                                                        : '-' }}
                                                </td>
                                                <td class="text-nowrap">
                                                    <button type="button" class="btn btn-sm sx-board-action remove-member-btn"
                                                        data-committee="{{ $committee->committeeID }}"
                                                        data-member="{{ $member->memberID }}"
                                                        data-name="{{ $member->full_name }}"
                                                        data-committee-name="{{ $committee->committee_name }}"
                                                        title="Remove">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    No committees yet. Click <strong>Create Committee</strong> to add the first one.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Create / Edit Committee Modal --}}
<div class="modal fade sx-board-modal" id="committeeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="committeeModalTitle">Create Committee</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="committeeForm">
                @csrf
                <input type="hidden" name="committeeID" id="committeeID">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Committee Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="committee_name" id="committee_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" class="form-control" name="committee_code" id="committee_code" placeholder="e.g. FINANCE">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Formed Date</label>
                            <input type="date" class="form-control" name="formed_date" id="formed_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="committeeSubmitBtn">Save Committee</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Assign Member Modal --}}
<div class="modal fade sx-board-modal" id="assignMemberModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title">Assign Member</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignMemberForm">
                @csrf
                <input type="hidden" name="committeeID" id="assignCommitteeID">
                <div class="modal-body">
                    <p class="mb-3">Committee: <strong id="assignCommitteeName"></strong></p>
                    @if($boardMembers->isEmpty())
                        <div class="alert alert-warning mb-0">
                            No active board members found. Register members first under <strong>Board Members</strong>.
                        </div>
                    @else
                        <div class="mb-3">
                            <label class="form-label">Board Member <span class="text-danger">*</span></label>
                            <select class="form-select" name="memberID" id="assignMemberID" required>
                                <option value="">- Select member -</option>
                                @foreach($boardMembers as $bm)
                                    <option value="{{ $bm->memberID }}">
                                        {{ $bm->full_name }}
                                        @if($bm->position) ({{ $bm->position->position_name }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Committee Role <span class="text-danger">*</span></label>
                            <select class="form-select" name="committee_role" id="committee_role" required>
                                <option value="Member">Member</option>
                                <option value="Chair">Chair</option>
                                <option value="Secretary">Secretary</option>
                            </select>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Assigned Date</label>
                            <input type="date" class="form-control" name="assigned_date" id="assigned_date" value="{{ date('Y-m-d') }}">
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    @if($boardMembers->isNotEmpty())
                        <button type="submit" class="btn btn-primary-custom">Assign Member</button>
                    @endif
                </div>
            </form>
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
    const committeeForm = document.getElementById('committeeForm');
    const committeeModal = document.getElementById('committeeModal');
    const assignForm = document.getElementById('assignMemberForm');
    if (!committeeForm || !committeeModal) return;

    function openModal(el) {
        if (!el) return;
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

    function resetCommitteeForm() {
        committeeForm.reset();
        document.getElementById('committeeID').value = '';
        document.getElementById('status').value = 'Active';
        document.getElementById('committeeModalTitle').textContent = 'Create Committee';
        document.getElementById('committeeSubmitBtn').textContent = 'Save Committee';
    }

    document.getElementById('openAddCommitteeBtn').addEventListener('click', function () {
        resetCommitteeForm();
        openModal(committeeModal);
    });

    document.querySelectorAll('.edit-committee-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('committeeID').value = btn.dataset.id || '';
            document.getElementById('committee_name').value = btn.dataset.name || '';
            document.getElementById('committee_code').value = btn.dataset.code || '';
            document.getElementById('description').value = btn.dataset.description || '';
            document.getElementById('status').value = btn.dataset.status || 'Active';
            document.getElementById('formed_date').value = btn.dataset.formed || '';
            document.getElementById('committeeModalTitle').textContent = 'Edit Committee';
            document.getElementById('committeeSubmitBtn').textContent = 'Update Committee';
            openModal(committeeModal);
        });
    });

    document.querySelectorAll('.assign-member-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('assignCommitteeID').value = btn.dataset.id || '';
            document.getElementById('assignCommitteeName').textContent = btn.dataset.name || '';
            const memberSelect = document.getElementById('assignMemberID');
            if (memberSelect) memberSelect.value = '';
            const roleSelect = document.getElementById('committee_role');
            if (roleSelect) roleSelect.value = 'Member';
            const dateInput = document.getElementById('assigned_date');
            if (dateInput && !dateInput.value) {
                dateInput.value = new Date().toISOString().slice(0, 10);
            }
            openModal(document.getElementById('assignMemberModal'));
        });
    });

    committeeForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = document.getElementById('committeeID').value;
        const url = id
            ? @json(route('admin.school_board.committees.update'))
            : @json(route('admin.school_board.committees.store'));
        const fd = new FormData(committeeForm);

        fetch(url, { method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    Swal.fire('Error', parseErrorMessage(res.data, 'Could not save committee.'), 'error');
                    return;
                }
                closeModal(committeeModal);
                Swal.fire({ icon: 'success', title: res.data.message, timer: 1400, showConfirmButton: false })
                    .then(function () { window.location.reload(); });
            })
            .catch(function () {
                Swal.fire('Error', 'Network error while saving committee.', 'error');
            });
    });

    if (assignForm) {
        assignForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(assignForm);
            fetch(@json(route('admin.school_board.committees.assign_member')), {
                method: 'POST',
                headers: jsonHeaders(),
                body: fd,
                credentials: 'same-origin'
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    Swal.fire('Error', parseErrorMessage(res.data, 'Could not assign member.'), 'error');
                    return;
                }
                closeModal(document.getElementById('assignMemberModal'));
                Swal.fire({ icon: 'success', title: res.data.message, timer: 1400, showConfirmButton: false })
                    .then(function () { window.location.reload(); });
            })
            .catch(function () {
                Swal.fire('Error', 'Network error while assigning member.', 'error');
            });
        });
    }

    document.querySelectorAll('.remove-member-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Remove member?',
                text: (btn.dataset.name || 'Member') + ' from ' + (btn.dataset.committeeName || 'committee'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, remove'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('committeeID', btn.dataset.committee || '');
                fd.append('memberID', btn.dataset.member || '');
                fetch(@json(route('admin.school_board.committees.remove_member')), {
                    method: 'POST',
                    headers: jsonHeaders(),
                    body: fd,
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                .then(function (res) {
                    if (!res.ok || !res.data.success) {
                        Swal.fire('Error', parseErrorMessage(res.data, 'Could not remove member.'), 'error');
                        return;
                    }
                    Swal.fire({ icon: 'success', title: res.data.message, timer: 1200, showConfirmButton: false })
                        .then(function () { window.location.reload(); });
                })
                .catch(function () {
                    Swal.fire('Error', 'Network error while removing member.', 'error');
                });
            });
        });
    });

    document.querySelectorAll('.delete-committee-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Delete committee?',
                text: btn.dataset.name || 'This committee will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('committeeID', btn.dataset.id || '');
                fetch(@json(route('admin.school_board.committees.delete')), {
                    method: 'POST',
                    headers: jsonHeaders(),
                    body: fd,
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                .then(function (res) {
                    if (!res.ok || !res.data.success) {
                        Swal.fire('Error', parseErrorMessage(res.data, 'Could not delete committee.'), 'error');
                        return;
                    }
                    Swal.fire({ icon: 'success', title: res.data.message, timer: 1200, showConfirmButton: false })
                        .then(function () { window.location.reload(); });
                })
                .catch(function () {
                    Swal.fire('Error', 'Network error while deleting committee.', 'error');
                });
            });
        });
    });
    });
})();
</script>
@endpush
