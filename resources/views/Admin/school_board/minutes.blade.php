@extends('layouts.admin_corp')
@section('title', 'Minutes - ShuleXpert')
@section('page_title', 'Minutes')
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

    .sx-board-page #boardMinutesTable th.col-actions,
    .sx-board-page #boardMinutesTable td.col-actions {
        position: sticky; right: 0; z-index: 2; min-width: 168px;
        background: #fff; box-shadow: -6px 0 10px rgba(0,0,0,0.06);
    }
    .sx-board-page #boardMinutesTable thead th.col-actions {
        background: #fcf7f7 !important; z-index: 3;
    }
    .sx-board-page #boardMinutesTable tbody tr:hover td.col-actions { background: #faf6f6; }
    .sx-board-page .minute-preview {
        max-width: 320px; white-space: pre-wrap; font-size: 0.82rem; color: #000;
    }
    .sx-board-page .meeting-meta,
    .sx-board-modal .meeting-meta { font-size: 0.8rem; color: #000; opacity: 0.7; }
    .sx-board-page .upcoming-box {
        border: 1px solid #ffe0a3; border-top: 4px solid #940000;
        background: #fffaf0; padding: 14px 16px; margin-bottom: 1.25rem;
    }
    .sx-board-page .upcoming-box h6 { margin: 0 0 10px; font-weight: 800; color: #000; }
    .sx-board-page .upcoming-box h6 i { color: #940000; margin-right: 0.35rem; }
    .sx-board-page .upcoming-item {
        display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px;
        padding: 10px 0; border-top: 1px solid #f0e2c0;
    }
    .sx-board-page .upcoming-item:first-of-type { border-top: 0; padding-top: 0; }
    .sx-board-page .lock-note { font-size: 0.82rem; color: #000; }
    .sx-board-page .alert { border-radius: 0; color: #000; }
    .sx-board-modal .sx-view-heading { color: #940000 !important; font-weight: 700; }
</style>
@endpush

@section('content')
@php
    $draftCount = $minutes->where('status', 'Draft')->count();
    $submittedCount = $minutes->where('status', 'Submitted')->count();
    $approvedCount = $minutes->where('status', 'Approved')->count();
    $canRecord = $recordableMeetings->isNotEmpty();
@endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title ?? 'Minutes' }}</h2>
                <p class="section-hint">{{ $subtitle ?? 'Record and archive official minutes from board meetings.' }}</p>
            </div>
            <div class="sx-board-btns">
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAddMinuteBtn"
                    @if(!$canRecord) disabled title="Available only for Ongoing or Completed meetings" @endif>
                    <i class="fa fa-plus"></i> Record Minutes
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
            <span class="stat-label">Total Minutes</span>
            <p class="stat-value">{{ $minutes->count() }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Draft</span>
            <p class="stat-value">{{ $draftCount }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Submitted</span>
            <p class="stat-value">{{ $submittedCount }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Approved</span>
            <p class="stat-value">{{ $approvedCount }}</p>
        </div>
    </div>

    @if($upcomingMeetings->isNotEmpty())
        <div class="upcoming-box">
            <h6><i class="fa fa-clock-o"></i> Upcoming Meetings - minutes locked</h6>
            <p class="lock-note mb-2">
                You can see these meetings here, but you cannot type minutes until the meeting start time arrives
                (status becomes <strong>Ongoing</strong>).
            </p>
            @foreach($upcomingMeetings as $um)
                @php
                    $startLabel = $um->start_time ? substr((string) $um->start_time, 0, 5) : '00:00';
                @endphp
                <div class="upcoming-item">
                    <div>
                        <strong>{{ $um->title }}</strong>
                        <div class="meeting-meta">
                            {{ $um->meeting_date->format('d M Y') }} · {{ $startLabel }}
                            · {{ $um->meeting_type }}
                            @if($um->committee) · {{ $um->committee->committee_name }} @endif
                            @if($um->venue) · {{ $um->venue }} @endif
                        </div>
                    </div>
                    <span class="sx-board-chip is-info align-self-center">Upcoming</span>
                </div>
            @endforeach
        </div>
    @endif

    @if($editableMeetings->isEmpty() && $upcomingMeetings->isEmpty())
        <div class="alert alert-warning">
            No meetings found. Schedule a meeting under <strong>Meetings</strong> first.
        </div>
    @elseif(!$canRecord && $upcomingMeetings->isNotEmpty())
        <div class="alert alert-info py-2">
            No meetings are ready for minutes yet. Wait until an upcoming meeting becomes <strong>Ongoing</strong>.
        </div>
    @endif

    <div class="sx-board-panel">
        <div class="sx-board-panel-body">
            <div class="sx-board-panel-head">
                <h5><i class="fa fa-file-text-o"></i> Minutes</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="boardMinutesTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Meeting</th>
                            <th>Prepared By</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($minutes as $index => $minute)
                            @php
                                $statusClass = match($minute->status) {
                                    'Approved' => 'is-ok',
                                    'Submitted' => 'is-info',
                                    default => 'is-muted',
                                };
                                $meeting = $minute->meeting;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $minute->title }}</strong>
                                    @if($minute->decisions_summary)
                                        <div class="minute-preview mt-1"><em>Decisions:</em> {{ \Illuminate\Support\Str::limit($minute->decisions_summary, 100) }}</div>
                                    @elseif($minute->content)
                                        <div class="minute-preview mt-1">{{ \Illuminate\Support\Str::limit($minute->content, 100) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($meeting)
                                        <strong>{{ $meeting->title }}</strong>
                                        <div class="meeting-meta">
                                            {{ $meeting->meeting_date ? $meeting->meeting_date->format('d M Y') : '-' }}
                                            · {{ $meeting->meeting_type }}
                                            @if($meeting->committee)
                                                · {{ $meeting->committee->committee_name }}
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">Meeting removed</span>
                                    @endif
                                </td>
                                <td>{{ optional($minute->preparer)->full_name ?: '-' }}</td>
                                <td>
                                    <span class="sx-board-chip {{ $statusClass }}">{{ $minute->status }}</span>
                                    @if($minute->status === 'Approved' && $minute->approved_at)
                                        <div class="meeting-meta mt-1">
                                            {{ optional($minute->approver)->full_name ?: '' }}
                                            {{ $minute->approved_at->format('d M Y') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="small">{{ $minute->updated_at ? $minute->updated_at->format('d M Y H:i') : '-' }}</td>
                                <td class="text-nowrap col-actions">
                                    <button type="button" class="btn btn-sm sx-board-action view-minute-btn" title="View"
                                        data-title="{{ $minute->title }}"
                                        data-content="{{ $minute->content }}"
                                        data-decisions="{{ $minute->decisions_summary }}"
                                        data-meeting="{{ optional($meeting)->title }}"
                                        data-date="{{ $meeting && $meeting->meeting_date ? $meeting->meeting_date->format('d M Y') : '' }}"
                                        data-status="{{ $minute->status }}">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    @if($meeting && $meeting->allowsMinutes())
                                        <button type="button" class="btn btn-sm sx-board-action edit-minute-btn" title="Edit"
                                            data-id="{{ $minute->minuteID }}"
                                            data-meeting="{{ $minute->meetingID }}"
                                            data-title="{{ $minute->title }}"
                                            data-content="{{ $minute->content }}"
                                            data-decisions="{{ $minute->decisions_summary }}"
                                            data-prepared="{{ $minute->prepared_by }}"
                                            data-approved="{{ $minute->approved_by }}"
                                            data-status="{{ $minute->status }}"
                                            data-notes="{{ $minute->notes }}">
                                            <i class="fa fa-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm sx-board-action delete-minute-btn" title="Delete"
                                            data-id="{{ $minute->minuteID }}"
                                            data-title="{{ $minute->title }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    @else
                                        <span class="sx-board-chip is-warn" title="Meeting still upcoming">Locked</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No minutes yet. Click <strong>Record Minutes</strong> after scheduling a meeting.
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

{{-- Create / Edit Minutes Modal --}}
<div class="modal fade sx-board-modal" id="minuteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="minuteModalTitle">Record Minutes</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="minuteForm">
                @csrf
                <input type="hidden" name="minuteID" id="minuteID">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Meeting <span class="text-danger">*</span></label>
                            <select class="form-select" name="meetingID" id="meetingID" required>
                                <option value="">- Select Ongoing / Completed meeting -</option>
                                @foreach($editableMeetings as $m)
                                    @php
                                        $hasMinute = $minutes->contains('meetingID', $m->meetingID);
                                        $startLabel = $m->start_time ? substr((string) $m->start_time, 0, 5) : '';
                                    @endphp
                                    <option value="{{ $m->meetingID }}"
                                        data-title="Minutes: {{ $m->title }}"
                                        data-has-minute="{{ $hasMinute ? '1' : '0' }}">
                                        {{ $m->meeting_date->format('d M Y') }}
                                        @if($startLabel) {{ $startLabel }} @endif
                                        - {{ $m->title }}
                                        ({{ $m->status }})
                                        @if($hasMinute) [has minutes] @endif
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Upcoming meetings are hidden here until start time.</small>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Minutes Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="Draft">Draft</option>
                                <option value="Submitted">Submitted</option>
                                <option value="Approved">Approved</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prepared By</label>
                            <select class="form-select" name="prepared_by" id="prepared_by">
                                <option value="">- Select -</option>
                                @foreach($boardMembers as $bm)
                                    <option value="{{ $bm->memberID }}">{{ $bm->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3" id="approverWrap" style="display:none;">
                            <label class="form-label">Approved By</label>
                            <select class="form-select" name="approved_by" id="approved_by">
                                <option value="">- Select -</option>
                                @foreach($boardMembers as $bm)
                                    <option value="{{ $bm->memberID }}">{{ $bm->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Minutes Content</label>
                            <textarea class="form-control" name="content" id="content" rows="8"
                                placeholder="Record discussion points, attendance notes, and proceedings..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Decisions / Resolutions Summary</label>
                            <textarea class="form-control" name="decisions_summary" id="decisions_summary" rows="3"
                                placeholder="Key decisions made in this meeting..."></textarea>
                        </div>
                        <div class="col-12 mb-1">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" id="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="minuteSubmitBtn">Save Minutes</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Minutes Modal --}}
<div class="modal fade sx-board-modal" id="viewMinuteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="viewMinuteTitle">Minutes</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2 text-muted" id="viewMinuteMeta"></p>
                <p><span class="sx-board-chip is-muted" id="viewMinuteStatus"></span></p>
                <h6 class="sx-view-heading">Content</h6>
                <div id="viewMinuteContent" style="white-space:pre-wrap;margin-bottom:1rem;"></div>
                <h6 class="sx-view-heading">Decisions</h6>
                <div id="viewMinuteDecisions" style="white-space:pre-wrap;"></div>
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
    const minuteForm = document.getElementById('minuteForm');
    const minuteModal = document.getElementById('minuteModal');
    if (!minuteForm || !minuteModal) return;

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

    function toggleApprover() {
        const wrap = document.getElementById('approverWrap');
        wrap.style.display = document.getElementById('status').value === 'Approved' ? '' : 'none';
    }

    function filterMeetingOptions(editingMeetingId) {
        const select = document.getElementById('meetingID');
        Array.from(select.options).forEach(function (opt) {
            if (!opt.value) {
                opt.hidden = false;
                return;
            }
            const has = opt.dataset.hasMinute === '1';
            const isCurrent = editingMeetingId && opt.value === String(editingMeetingId);
            opt.hidden = has && !isCurrent;
        });
    }

    function resetMinuteForm() {
        minuteForm.reset();
        document.getElementById('minuteID').value = '';
        document.getElementById('status').value = 'Draft';
        document.getElementById('minuteModalTitle').textContent = 'Record Minutes';
        document.getElementById('minuteSubmitBtn').textContent = 'Save Minutes';
        filterMeetingOptions(null);
        toggleApprover();
    }

    document.getElementById('status').addEventListener('change', toggleApprover);

    document.getElementById('meetingID').addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const titleInput = document.getElementById('title');
        if (opt && opt.dataset.title && !document.getElementById('minuteID').value) {
            if (!titleInput.value) titleInput.value = opt.dataset.title;
        }
    });

    const openBtn = document.getElementById('openAddMinuteBtn');
    if (openBtn && !openBtn.disabled) {
        openBtn.addEventListener('click', function () {
            resetMinuteForm();
            openModal(minuteModal);
        });
    } else if (openBtn) {
        openBtn.addEventListener('click', function () {
            Swal.fire('Upcoming', 'Minutes can only be typed after the meeting start time (status Ongoing or Completed).', 'info');
        });
    }

    document.querySelectorAll('.edit-minute-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('minuteID').value = btn.dataset.id || '';
            filterMeetingOptions(btn.dataset.meeting || '');
            document.getElementById('meetingID').value = btn.dataset.meeting || '';
            document.getElementById('title').value = btn.dataset.title || '';
            document.getElementById('content').value = btn.dataset.content || '';
            document.getElementById('decisions_summary').value = btn.dataset.decisions || '';
            document.getElementById('prepared_by').value = btn.dataset.prepared || '';
            document.getElementById('approved_by').value = btn.dataset.approved || '';
            document.getElementById('status').value = btn.dataset.status || 'Draft';
            document.getElementById('notes').value = btn.dataset.notes || '';
            document.getElementById('minuteModalTitle').textContent = 'Edit Minutes';
            document.getElementById('minuteSubmitBtn').textContent = 'Update Minutes';
            toggleApprover();
            openModal(minuteModal);
        });
    });

    document.querySelectorAll('.view-minute-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('viewMinuteTitle').textContent = btn.dataset.title || 'Minutes';
            document.getElementById('viewMinuteMeta').textContent =
                (btn.dataset.meeting || '') + (btn.dataset.date ? ' · ' + btn.dataset.date : '');
            const statusEl = document.getElementById('viewMinuteStatus');
            const st = btn.dataset.status || '';
            statusEl.textContent = st;
            statusEl.className = 'sx-board-chip ' + (st === 'Approved' ? 'is-ok' : (st === 'Submitted' ? 'is-info' : 'is-muted'));
            document.getElementById('viewMinuteContent').textContent = btn.dataset.content || '-';
            document.getElementById('viewMinuteDecisions').textContent = btn.dataset.decisions || '-';
            openModal(document.getElementById('viewMinuteModal'));
        });
    });

    minuteForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = document.getElementById('minuteID').value;
        const url = id
            ? @json(route('admin.school_board.minutes.update'))
            : @json(route('admin.school_board.minutes.store'));
        const fd = new FormData(minuteForm);

        fetch(url, { method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    Swal.fire('Error', parseErrorMessage(res.data, 'Could not save minutes.'), 'error');
                    return;
                }
                closeModal(minuteModal);
                Swal.fire({ icon: 'success', title: res.data.message, timer: 1400, showConfirmButton: false })
                    .then(function () { window.location.reload(); });
            })
            .catch(function () {
                Swal.fire('Error', 'Network error while saving minutes.', 'error');
            });
    });

    document.querySelectorAll('.delete-minute-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Delete minutes?',
                text: btn.dataset.title || 'This record will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('minuteID', btn.dataset.id || '');
                fetch(@json(route('admin.school_board.minutes.delete')), {
                    method: 'POST',
                    headers: jsonHeaders(),
                    body: fd,
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                .then(function (res) {
                    if (!res.ok || !res.data.success) {
                        Swal.fire('Error', parseErrorMessage(res.data, 'Could not delete minutes.'), 'error');
                        return;
                    }
                    Swal.fire({ icon: 'success', title: res.data.message, timer: 1200, showConfirmButton: false })
                        .then(function () { window.location.reload(); });
                })
                .catch(function () {
                    Swal.fire('Error', 'Network error while deleting minutes.', 'error');
                });
            });
        });
    });

    toggleApprover();
    });
})();
</script>
@endpush
