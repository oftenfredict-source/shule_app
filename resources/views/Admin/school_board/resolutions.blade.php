@extends('layouts.admin_corp')
@section('title', 'Resolutions - ShuleXpert')
@section('page_title', 'Resolutions')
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

    .sx-board-stats.is-five { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    @media (max-width: 991.98px) { .sx-board-stats.is-five { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 767.98px) { .sx-board-stats.is-five { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 420px) { .sx-board-stats.is-five { grid-template-columns: 1fr; } }

    .sx-board-page #boardResolutionsTable th.col-actions,
    .sx-board-page #boardResolutionsTable td.col-actions {
        position: sticky; right: 0; z-index: 2; min-width: 168px;
        background: #fff; box-shadow: -6px 0 10px rgba(0,0,0,0.06);
    }
    .sx-board-page #boardResolutionsTable thead th.col-actions {
        background: #fcf7f7 !important; z-index: 3;
    }
    .sx-board-page #boardResolutionsTable tbody tr:hover td.col-actions { background: #faf6f6; }
    .sx-board-page .res-preview {
        max-width: 300px; white-space: pre-wrap; font-size: 0.82rem; color: #000;
    }
    .sx-board-page .meeting-meta { font-size: 0.8rem; color: #000; opacity: 0.7; }
    .sx-board-page .upcoming-box {
        border: 1px solid #ffe0a3; border-top: 4px solid #940000;
        background: #fffaf0; padding: 14px 16px; margin-bottom: 1.25rem;
    }
    .sx-board-page .upcoming-box h6 { margin: 0 0 8px; font-weight: 800; color: #000; }
    .sx-board-page .upcoming-box h6 i { color: #940000; margin-right: 0.35rem; }
    .sx-board-page .lock-note { font-size: 0.82rem; color: #000; margin-bottom: 0; }
    .sx-board-page .alert { border-radius: 0; color: #000; }
    .sx-board-modal .sx-view-heading { color: #940000 !important; font-weight: 700; }
</style>
@endpush

@section('content')
@php
    $proposed = $resolutions->where('status', 'Proposed')->count();
    $adopted = $resolutions->where('status', 'Adopted')->count();
    $implemented = $resolutions->where('status', 'Implemented')->count();
    $other = $resolutions->whereIn('status', ['Rejected', 'Deferred'])->count();
    $canRecord = $sourceMeetings->isNotEmpty();
@endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title ?? 'Resolutions' }}</h2>
                <p class="section-hint">{{ $subtitle ?? 'Record board resolutions and track their implementation.' }}</p>
            </div>
            <div class="sx-board-btns">
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAddResolutionBtn"
                    @if(!$canRecord) disabled title="Need an Ongoing or Completed meeting" @endif>
                    <i class="fa fa-plus"></i> Add Resolution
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

    <div class="sx-board-stats is-five">
        <div class="sx-board-stat">
            <span class="stat-label">Total</span>
            <p class="stat-value">{{ $resolutions->count() }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Proposed</span>
            <p class="stat-value">{{ $proposed }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Adopted</span>
            <p class="stat-value">{{ $adopted }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Implemented</span>
            <p class="stat-value">{{ $implemented }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Rejected / Deferred</span>
            <p class="stat-value">{{ $other }}</p>
        </div>
    </div>

    @if($upcomingMeetings->isNotEmpty())
        <div class="upcoming-box">
            <h6><i class="fa fa-clock-o"></i> Upcoming meetings - resolutions locked</h6>
            <p class="lock-note">
                Resolutions can only be recorded from <strong>Ongoing</strong> or <strong>Completed</strong> meetings.
                {{ $upcomingMeetings->count() }} upcoming meeting(s) waiting for start time.
            </p>
        </div>
    @endif

    @if(!$canRecord)
        <div class="alert alert-info py-2">
            No Ongoing/Completed meetings available yet. Schedule a meeting and wait until it starts before adding resolutions.
        </div>
    @endif

    <div class="sx-board-panel">
        <div class="sx-board-panel-body">
            <div class="sx-board-panel-head">
                <h5><i class="fa fa-gavel"></i> Resolutions</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="boardResolutionsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Number</th>
                            <th>Title</th>
                            <th>Meeting</th>
                            <th>Proposed / Seconded</th>
                            <th>Assigned</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resolutions as $index => $res)
                            @php
                                $statusClass = match($res->status) {
                                    'Adopted' => 'is-ok',
                                    'Implemented' => 'is-info',
                                    'Rejected' => 'is-danger',
                                    'Deferred' => 'is-warn',
                                    default => 'is-muted',
                                };
                                $meeting = $res->meeting;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-nowrap"><strong>{{ $res->resolution_number ?: '-' }}</strong></td>
                                <td>
                                    <strong>{{ $res->title }}</strong>
                                    @if($res->description)
                                        <div class="res-preview mt-1">{{ \Illuminate\Support\Str::limit($res->description, 100) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($meeting)
                                        <strong>{{ $meeting->title }}</strong>
                                        <div class="meeting-meta">
                                            {{ $meeting->meeting_date ? $meeting->meeting_date->format('d M Y') : '-' }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="small">
                                    {{ optional($res->proposer)->full_name ?: '-' }}
                                    <br><span class="text-muted">2nd: {{ optional($res->seconder)->full_name ?: '-' }}</span>
                                </td>
                                <td>{{ optional($res->assignee)->full_name ?: '-' }}</td>
                                <td class="small">
                                    {{ $res->implementation_deadline ? $res->implementation_deadline->format('d M Y') : '-' }}
                                </td>
                                <td><span class="sx-board-chip {{ $statusClass }}">{{ $res->status }}</span></td>
                                <td class="text-nowrap col-actions">
                                    <button type="button" class="btn btn-sm sx-board-action view-resolution-btn" title="View"
                                        data-number="{{ $res->resolution_number }}"
                                        data-title="{{ $res->title }}"
                                        data-description="{{ $res->description }}"
                                        data-meeting="{{ optional($meeting)->title }}"
                                        data-status="{{ $res->status }}"
                                        data-date="{{ $res->resolution_date ? $res->resolution_date->format('d M Y') : '' }}"
                                        data-deadline="{{ $res->implementation_deadline ? $res->implementation_deadline->format('d M Y') : '' }}"
                                        data-proposer="{{ optional($res->proposer)->full_name }}"
                                        data-seconder="{{ optional($res->seconder)->full_name }}"
                                        data-assignee="{{ optional($res->assignee)->full_name }}"
                                        data-notes="{{ $res->notes }}">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm sx-board-action edit-resolution-btn" title="Edit"
                                        data-id="{{ $res->resolutionID }}"
                                        data-meeting="{{ $res->meetingID }}"
                                        data-number="{{ $res->resolution_number }}"
                                        data-title="{{ $res->title }}"
                                        data-description="{{ $res->description }}"
                                        data-proposed="{{ $res->proposed_by }}"
                                        data-seconded="{{ $res->seconded_by }}"
                                        data-assigned="{{ $res->assigned_to }}"
                                        data-date="{{ $res->resolution_date ? $res->resolution_date->format('Y-m-d') : '' }}"
                                        data-deadline="{{ $res->implementation_deadline ? $res->implementation_deadline->format('Y-m-d') : '' }}"
                                        data-status="{{ $res->status }}"
                                        data-notes="{{ $res->notes }}">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm sx-board-action delete-resolution-btn" title="Delete"
                                        data-id="{{ $res->resolutionID }}"
                                        data-title="{{ $res->title }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No resolutions yet. Click <strong>Add Resolution</strong> when a meeting is Ongoing or Completed.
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

{{-- Add / Edit Resolution Modal --}}
<div class="modal fade sx-board-modal" id="resolutionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="resolutionModalTitle">Add Resolution</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="resolutionForm">
                @csrf
                <input type="hidden" name="resolutionID" id="resolutionID">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Meeting <span class="text-danger">*</span></label>
                            <select class="form-select" name="meetingID" id="meetingID" required>
                                <option value="">- Select Ongoing / Completed meeting -</option>
                                @foreach($sourceMeetings as $m)
                                    <option value="{{ $m->meetingID }}" data-date="{{ $m->meeting_date->format('Y-m-d') }}">
                                        {{ $m->meeting_date->format('d M Y') }} - {{ $m->title }} ({{ $m->status }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Resolution No.</label>
                            <input type="text" class="form-control" name="resolution_number" id="resolution_number" placeholder="Auto if blank">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="Proposed">Proposed</option>
                                <option value="Adopted">Adopted</option>
                                <option value="Deferred">Deferred</option>
                                <option value="Rejected">Rejected</option>
                                <option value="Implemented">Implemented</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description / Decision Text</label>
                            <textarea class="form-control" name="description" id="description" rows="4"
                                placeholder="Full wording of the resolution..."></textarea>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Proposed By</label>
                            <select class="form-select" name="proposed_by" id="proposed_by">
                                <option value="">- Select -</option>
                                @foreach($boardMembers as $bm)
                                    <option value="{{ $bm->memberID }}">{{ $bm->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Seconded By</label>
                            <select class="form-select" name="seconded_by" id="seconded_by">
                                <option value="">- Select -</option>
                                @foreach($boardMembers as $bm)
                                    <option value="{{ $bm->memberID }}">{{ $bm->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Assigned To</label>
                            <select class="form-select" name="assigned_to" id="assigned_to">
                                <option value="">- Select -</option>
                                @foreach($boardMembers as $bm)
                                    <option value="{{ $bm->memberID }}">{{ $bm->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Resolution Date</label>
                            <input type="date" class="form-control" name="resolution_date" id="resolution_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Implementation Deadline</label>
                            <input type="date" class="form-control" name="implementation_deadline" id="implementation_deadline">
                        </div>
                        <div class="col-12 mb-1">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" id="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="resolutionSubmitBtn">Save Resolution</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Modal --}}
<div class="modal fade sx-board-modal" id="viewResolutionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="viewResTitle">Resolution</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong id="viewResNumber"></strong> · <span class="sx-board-chip is-muted" id="viewResStatus"></span></p>
                <p class="text-muted mb-3" id="viewResMeta"></p>
                <h6 class="sx-view-heading">Decision</h6>
                <div id="viewResDescription" style="white-space:pre-wrap;margin-bottom:1rem;"></div>
                <div class="row small">
                    <div class="col-md-4 mb-2"><strong>Proposed:</strong> <span id="viewResProposer"></span></div>
                    <div class="col-md-4 mb-2"><strong>Seconded:</strong> <span id="viewResSeconder"></span></div>
                    <div class="col-md-4 mb-2"><strong>Assigned:</strong> <span id="viewResAssignee"></span></div>
                    <div class="col-md-6 mb-2"><strong>Date:</strong> <span id="viewResDate"></span></div>
                    <div class="col-md-6 mb-2"><strong>Deadline:</strong> <span id="viewResDeadline"></span></div>
                </div>
                <h6 class="sx-view-heading" style="margin-top:8px;">Notes</h6>
                <div id="viewResNotes" style="white-space:pre-wrap;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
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
    const form = document.getElementById('resolutionForm');
    const modal = document.getElementById('resolutionModal');
    if (!form || !modal) return;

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
            try { return Object.values(data.errors).flat().join('\n'); } catch (e) {}
        }
        return fallback;
    }

    function resetForm() {
        form.reset();
        document.getElementById('resolutionID').value = '';
        document.getElementById('status').value = 'Proposed';
        document.getElementById('resolutionModalTitle').textContent = 'Add Resolution';
        document.getElementById('resolutionSubmitBtn').textContent = 'Save Resolution';
    }

    document.getElementById('meetingID').addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const dateInput = document.getElementById('resolution_date');
        if (opt && opt.dataset.date && !document.getElementById('resolutionID').value) {
            if (!dateInput.value) dateInput.value = opt.dataset.date;
        }
    });

    const openBtn = document.getElementById('openAddResolutionBtn');
    if (openBtn && !openBtn.disabled) {
        openBtn.addEventListener('click', function () {
            resetForm();
            openModal(modal);
        });
    } else if (openBtn) {
        openBtn.addEventListener('click', function () {
            Swal.fire('Locked', 'Resolutions can only be added for Ongoing or Completed meetings.', 'info');
        });
    }

    document.querySelectorAll('.edit-resolution-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('resolutionID').value = btn.dataset.id || '';
            document.getElementById('meetingID').value = btn.dataset.meeting || '';
            document.getElementById('resolution_number').value = btn.dataset.number || '';
            document.getElementById('title').value = btn.dataset.title || '';
            document.getElementById('description').value = btn.dataset.description || '';
            document.getElementById('proposed_by').value = btn.dataset.proposed || '';
            document.getElementById('seconded_by').value = btn.dataset.seconded || '';
            document.getElementById('assigned_to').value = btn.dataset.assigned || '';
            document.getElementById('resolution_date').value = btn.dataset.date || '';
            document.getElementById('implementation_deadline').value = btn.dataset.deadline || '';
            document.getElementById('status').value = btn.dataset.status || 'Proposed';
            document.getElementById('notes').value = btn.dataset.notes || '';
            document.getElementById('resolutionModalTitle').textContent = 'Edit Resolution';
            document.getElementById('resolutionSubmitBtn').textContent = 'Update Resolution';
            openModal(modal);
        });
    });

    document.querySelectorAll('.view-resolution-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('viewResTitle').textContent = btn.dataset.title || 'Resolution';
            document.getElementById('viewResNumber').textContent = btn.dataset.number || '';
            const statusEl = document.getElementById('viewResStatus');
            const st = btn.dataset.status || '';
            statusEl.textContent = st;
            const chipMap = { Adopted: 'is-ok', Implemented: 'is-info', Rejected: 'is-danger', Deferred: 'is-warn' };
            statusEl.className = 'sx-board-chip ' + (chipMap[st] || 'is-muted');
            document.getElementById('viewResMeta').textContent = btn.dataset.meeting
                ? ('Meeting: ' + btn.dataset.meeting)
                : '';
            document.getElementById('viewResDescription').textContent = btn.dataset.description || '-';
            document.getElementById('viewResProposer').textContent = btn.dataset.proposer || '-';
            document.getElementById('viewResSeconder').textContent = btn.dataset.seconder || '-';
            document.getElementById('viewResAssignee').textContent = btn.dataset.assignee || '-';
            document.getElementById('viewResDate').textContent = btn.dataset.date || '-';
            document.getElementById('viewResDeadline').textContent = btn.dataset.deadline || '-';
            document.getElementById('viewResNotes').textContent = btn.dataset.notes || '-';
            openModal(document.getElementById('viewResolutionModal'));
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = document.getElementById('resolutionID').value;
        const url = id
            ? @json(route('admin.school_board.resolutions.update'))
            : @json(route('admin.school_board.resolutions.store'));
        const fd = new FormData(form);

        fetch(url, { method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    Swal.fire('Error', parseErrorMessage(res.data, 'Could not save resolution.'), 'error');
                    return;
                }
                closeModal(modal);
                Swal.fire({ icon: 'success', title: res.data.message, timer: 1400, showConfirmButton: false })
                    .then(function () { window.location.reload(); });
            })
            .catch(function () {
                Swal.fire('Error', 'Network error while saving resolution.', 'error');
            });
    });

    document.querySelectorAll('.delete-resolution-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Delete resolution?',
                text: btn.dataset.title || 'This record will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('resolutionID', btn.dataset.id || '');
                fetch(@json(route('admin.school_board.resolutions.delete')), {
                    method: 'POST',
                    headers: jsonHeaders(),
                    body: fd,
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                .then(function (res) {
                    if (!res.ok || !res.data.success) {
                        Swal.fire('Error', parseErrorMessage(res.data, 'Could not delete resolution.'), 'error');
                        return;
                    }
                    Swal.fire({ icon: 'success', title: res.data.message, timer: 1200, showConfirmButton: false })
                        .then(function () { window.location.reload(); });
                })
                .catch(function () {
                    Swal.fire('Error', 'Network error while deleting resolution.', 'error');
                });
            });
        });
    });
    });
})();
</script>
@endpush
