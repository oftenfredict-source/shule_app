@extends('layouts.admin_corp')
@section('title', 'Board Roles - ShuleXpert')
@section('page_title', 'Board Roles')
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
    .sx-board-page .btn-outline-danger {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-board-page .btn-outline-danger:hover {
        background: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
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
    .sx-board-page .perm-item { display: flex; }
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
    .sx-board-page .table-responsive > .table { margin-bottom: 0; min-width: 520px; }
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
    .sx-board-page .member-role-chip { margin: 2px 4px 2px 0; }
    .sx-board-page .remove-member-role-btn {
        color: #940000 !important; -webkit-text-fill-color: #940000 !important;
        line-height: 1; text-decoration: none; border: 0;
    }
    .swal2-container { z-index: 30000 !important; }

    /* Roles page layout */
    .sx-board-page .role-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 1rem;
        align-items: start;
    }
    .sx-board-page .role-layout > * { min-width: 0; }
    .sx-board-page .role-list-item {
        display: block;
        width: 100%;
        text-align: left;
        border: 1px solid #f0e4e4;
        background: #fff;
        padding: 12px 14px;
        margin-bottom: 8px;
        cursor: pointer;
        font-family: inherit;
        border-radius: 0;
        color: #000;
    }
    .sx-board-page .role-list-item:hover { border-color: #940000; }
    .sx-board-page .role-list-item.active {
        border-color: #940000;
        background: #fff5f5;
        box-shadow: inset 3px 0 0 #940000;
    }
    .sx-board-page .role-list-item .name { font-weight: 800; color: #000; font-size: 0.92rem; }
    .sx-board-page .role-list-item .meta { font-size: 0.75rem; color: #000; opacity: 0.7; margin-top: 4px; }
    .sx-board-page .perm-cat { margin-bottom: 1rem; }
    .sx-board-page .perm-cat h6 {
        font-size: 0.78rem; font-weight: 800; color: #940000;
        text-transform: uppercase; letter-spacing: 0.04em;
        margin: 0 0 8px; padding-bottom: 4px; border-bottom: 1px solid #f0e4e4;
    }
    .sx-board-page .perm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 6px 12px;
    }
    .sx-board-page .perm-item {
        align-items: flex-start; gap: 8px;
        font-size: 0.85rem; padding: 4px 0;
        text-transform: none; letter-spacing: 0; font-weight: 600; margin-bottom: 0;
    }
    .sx-board-page .perm-item input { margin-top: 3px; }
    @media (max-width: 900px) {
        .sx-board-page .role-layout { grid-template-columns: 1fr; }
    }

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
    .sx-board-modal .text-danger { color: #940000 !important; }
</style>
@endpush

@section('content')
@php
    $tablesReady = $tablesReady ?? true;
@endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title ?? 'Board Roles' }}</h2>
                <p class="section-hint">{{ $subtitle ?? 'Manage board roles, permissions and member assignments.' }}</p>
            </div>
            @if($tablesReady)
                <div class="sx-board-btns">
                    <button type="button" class="btn btn-primary-custom btn-sm" id="openCreateRoleBtn">
                        <i class="fa fa-plus"></i> New Role
                    </button>
                </div>
            @endif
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

    @if(!$tablesReady)
        <div class="alert alert-warning">Database tables for board roles are missing. Run the migration first.</div>
    @else
        @php
            $activeRoleCount = $roles->where('is_active', true)->count();
            $systemRoleCount = $roles->where('is_system', true)->count();
            $membersWithRole = $members->filter(function ($m) { return $m->boardRoles->count() > 0; })->count();
        @endphp
        <div class="sx-board-stats">
            <div class="sx-board-stat">
                <span class="stat-label">Total Roles</span>
                <p class="stat-value">{{ $roles->count() }}</p>
            </div>
            <div class="sx-board-stat">
                <span class="stat-label">Active</span>
                <p class="stat-value">{{ $activeRoleCount }}</p>
            </div>
            <div class="sx-board-stat">
                <span class="stat-label">System Roles</span>
                <p class="stat-value">{{ $systemRoleCount }}</p>
            </div>
            <div class="sx-board-stat">
                <span class="stat-label">Members With Role</span>
                <p class="stat-value">{{ $membersWithRole }}</p>
            </div>
        </div>

        <div class="role-layout">
            <div class="sx-board-panel">
                <div class="sx-board-panel-body">
                    <div class="sx-board-panel-head">
                        <h5><i class="fa fa-lock"></i> Roles</h5>
                    </div>
                    <div id="rolesList">
                        @forelse($roles as $role)
                            <button type="button"
                                class="role-list-item {{ $loop->first ? 'active' : '' }}"
                                data-role-id="{{ $role->boardRoleID }}"
                                data-role-name="{{ $role->role_name }}"
                                data-role-desc="{{ $role->description }}"
                                data-role-active="{{ $role->is_active ? '1' : '0' }}"
                                data-role-system="{{ $role->is_system ? '1' : '0' }}"
                                data-permissions='@json($role->permissions->pluck('name')->values())'>
                                <div class="name">{{ $role->role_name }}</div>
                                <div class="meta">
                                    {{ $role->permissions->count() }} permissions ·
                                    {{ $role->members->count() }} members
                                    @if($role->is_system) · system @endif
                                    @if(!$role->is_active) · inactive @endif
                                </div>
                            </button>
                        @empty
                            <p class="text-muted small mb-0">No roles yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div>
                <div class="sx-board-panel" id="roleEditorCard">
                    <div class="sx-board-panel-body">
                        <div class="sx-board-panel-head">
                            <h5><i class="fa fa-cog"></i> Edit role permissions</h5>
                        </div>
                        <form id="rolePermissionsForm">
                            @csrf
                            <input type="hidden" name="boardRoleID" id="editBoardRoleID">
                            <div class="row g-2 mb-3">
                                <div class="col-md-6 mb-2">
                                    <label>Role name</label>
                                    <input type="text" class="form-control" name="role_name" id="editRoleName" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label>Description</label>
                                    <input type="text" class="form-control" name="description" id="editRoleDesc">
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Active</label>
                                    <select class="form-select" name="is_active" id="editRoleActive">
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>

                            @foreach($permissionCatalog as $category => $perms)
                                <div class="perm-cat">
                                    <h6>{{ $category }}</h6>
                                    <div class="perm-grid">
                                        @foreach($perms as $permName => $permLabel)
                                            <label class="perm-item">
                                                <input type="checkbox" name="permissions[]" value="{{ $permName }}" class="role-perm-cb">
                                                <span>{{ $permLabel }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <button type="submit" class="btn btn-primary-custom" id="saveRolePermsBtn">
                                    <i class="fa fa-save"></i> Save permissions
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm" id="deleteRoleBtn">
                                    <i class="fa fa-trash"></i> Delete role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="sx-board-panel">
                    <div class="sx-board-panel-body">
                        <div class="sx-board-panel-head">
                            <h5><i class="fa fa-user-plus"></i> Assign role to member</h5>
                        </div>
                        <form id="assignRoleForm" class="row g-2 align-items-end mb-3">
                            @csrf
                            <div class="col-md-5">
                                <label>Member</label>
                                <select class="form-select" name="memberID" id="assignMemberID" required>
                                    <option value="">— Select member —</option>
                                    @foreach($members as $m)
                                        <option value="{{ $m->memberID }}">{{ $m->full_name }}@if($m->position) ({{ $m->position->position_name }})@endif</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label>Role</label>
                                <select class="form-select" name="boardRoleID" id="assignBoardRoleID" required>
                                    <option value="">— Select role —</option>
                                    @foreach($roles->where('is_active', true) as $role)
                                        <option value="{{ $role->boardRoleID }}">{{ $role->role_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary-custom w-100">Assign</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0" id="boardMemberRolesTable">
                                <thead>
                                    <tr>
                                        <th>Member</th>
                                        <th>Position</th>
                                        <th>Assigned roles</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($members as $m)
                                        <tr>
                                            <td><strong>{{ $m->full_name }}</strong></td>
                                            <td>{{ $m->position->position_name ?? '—' }}</td>
                                            <td>
                                                @forelse($m->boardRoles as $br)
                                                    <span class="sx-board-chip member-role-chip">
                                                        {{ $br->role_name }}
                                                        <button type="button" class="btn btn-link btn-sm p-0 ms-1 remove-member-role-btn"
                                                            data-member="{{ $m->memberID }}"
                                                            data-role="{{ $br->boardRoleID }}"
                                                            data-name="{{ $m->full_name }}"
                                                            data-role-name="{{ $br->role_name }}"
                                                            title="Remove">
                                                            <i class="fa fa-times"></i>
                                                        </button>
                                                    </span>
                                                @empty
                                                    <span class="text-muted small">No role — portal uses position defaults</span>
                                                @endforelse
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">No active members.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Create Role Modal --}}
<div class="modal fade sx-board-modal" id="createRoleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title">Create board role</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createRoleForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Role name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="role_name" required placeholder="e.g. Finance Committee Lead">
                    </div>
                    <div class="mb-1">
                        <label>Description</label>
                        <input type="text" class="form-control" name="description" placeholder="Optional">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Create</button>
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
        const csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        if (!document.getElementById('rolePermissionsForm')) return;

        function jsonHeaders() {
            return {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            };
        }

        function openModal(el) {
            if (!el) return;
            if (window.jQuery && jQuery.fn && jQuery.fn.modal) { jQuery(el).modal('show'); return; }
            if (window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(el).show();
        }

        function loadRole(btn) {
            if (!btn) return;
            document.querySelectorAll('.role-list-item').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            document.getElementById('editBoardRoleID').value = btn.dataset.roleId || '';
            document.getElementById('editRoleName').value = btn.dataset.roleName || '';
            document.getElementById('editRoleDesc').value = btn.dataset.roleDesc || '';
            document.getElementById('editRoleActive').value = btn.dataset.roleActive === '1' ? '1' : '0';

            let selected = [];
            try { selected = JSON.parse(btn.dataset.permissions || '[]'); } catch (e) { selected = []; }
            document.querySelectorAll('.role-perm-cb').forEach(function (cb) {
                cb.checked = selected.indexOf(cb.value) !== -1;
            });

            const delBtn = document.getElementById('deleteRoleBtn');
            if (delBtn) delBtn.style.display = btn.dataset.roleSystem === '1' ? 'none' : '';
        }

        const first = document.querySelector('.role-list-item');
        if (first) loadRole(first);

        document.querySelectorAll('.role-list-item').forEach(function (btn) {
            btn.addEventListener('click', function () { loadRole(btn); });
        });

        document.getElementById('openCreateRoleBtn').addEventListener('click', function () {
            openModal(document.getElementById('createRoleModal'));
        });

        document.getElementById('createRoleForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(this);
            if (!fd.get('_token') && csrf) fd.append('_token', csrf);
            fetch(`{{ route('admin.school_board.roles.store') }}`, {
                method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin'
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) throw new Error(data.message || 'Failed');
                Swal.fire({ icon: 'success', title: 'Created', text: data.message, confirmButtonColor: '#940000' })
                    .then(function () { location.reload(); });
            })
            .catch(function (err) {
                Swal.fire({ icon: 'error', title: 'Failed', text: err.message || 'Failed', confirmButtonColor: '#940000' });
            });
        });

        document.getElementById('rolePermissionsForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(this);
            if (!fd.get('_token') && csrf) fd.append('_token', csrf);
            fetch(`{{ route('admin.school_board.roles.permissions') }}`, {
                method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin'
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) throw new Error(data.message || 'Failed');
                Swal.fire({ icon: 'success', title: 'Saved', text: data.message, confirmButtonColor: '#940000' })
                    .then(function () { location.reload(); });
            })
            .catch(function (err) {
                Swal.fire({ icon: 'error', title: 'Failed', text: err.message || 'Failed', confirmButtonColor: '#940000' });
            });
        });

        document.getElementById('deleteRoleBtn').addEventListener('click', function () {
            const id = document.getElementById('editBoardRoleID').value;
            if (!id) return;
            Swal.fire({
                icon: 'warning', title: 'Delete this role?', showCancelButton: true,
                confirmButtonColor: '#940000', confirmButtonText: 'Delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                fetch(`{{ route('admin.school_board.roles.delete') }}`, {
                    method: 'POST',
                    headers: Object.assign({ 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' }, jsonHeaders()),
                    body: new URLSearchParams({ boardRoleID: id, _token: csrf })
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (!data.success) throw new Error(data.message || 'Failed');
                    Swal.fire({ icon: 'success', title: 'Deleted', text: data.message, confirmButtonColor: '#940000' })
                        .then(function () { location.reload(); });
                })
                .catch(function (err) {
                    Swal.fire({ icon: 'error', title: 'Failed', text: err.message || 'Failed', confirmButtonColor: '#940000' });
                });
            });
        });

        document.getElementById('assignRoleForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const fd = new FormData(this);
            if (!fd.get('_token') && csrf) fd.append('_token', csrf);
            fetch(`{{ route('admin.school_board.roles.assign') }}`, {
                method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin'
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) throw new Error(data.message || 'Failed');
                Swal.fire({ icon: 'success', title: 'Assigned', text: data.message, confirmButtonColor: '#940000' })
                    .then(function () { location.reload(); });
            })
            .catch(function (err) {
                Swal.fire({ icon: 'error', title: 'Failed', text: err.message || 'Failed', confirmButtonColor: '#940000' });
            });
        });

        document.querySelectorAll('.remove-member-role-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                Swal.fire({
                    icon: 'question',
                    title: 'Remove role?',
                    text: (btn.dataset.roleName || '') + ' from ' + (btn.dataset.name || ''),
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    confirmButtonText: 'Remove'
                }).then(function (result) {
                    if (!result.isConfirmed) return;
                    fetch(`{{ route('admin.school_board.roles.remove') }}`, {
                        method: 'POST',
                        headers: Object.assign({ 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' }, jsonHeaders()),
                        body: new URLSearchParams({
                            memberID: btn.dataset.member,
                            boardRoleID: btn.dataset.role,
                            _token: csrf
                        })
                    })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (!data.success) throw new Error(data.message || 'Failed');
                        location.reload();
                    })
                    .catch(function (err) {
                        Swal.fire({ icon: 'error', title: 'Failed', text: err.message || 'Failed', confirmButtonColor: '#940000' });
                    });
                });
            });
        });
    });
})();
</script>
@endpush
