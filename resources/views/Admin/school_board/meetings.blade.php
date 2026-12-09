@extends('layouts.admin_corp')
@section('title', 'Meetings - ShuleXpert')
@section('page_title', 'Meetings')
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

    .sx-board-page #boardMeetingsTable th.col-actions,
    .sx-board-page #boardMeetingsTable td.col-actions {
        position: sticky; right: 0; z-index: 2; min-width: 96px;
        background: #fff; box-shadow: -6px 0 10px rgba(0,0,0,0.06);
    }
    .sx-board-page #boardMeetingsTable thead th.col-actions {
        background: #fcf7f7 !important; z-index: 3;
    }
    .sx-board-page #boardMeetingsTable tbody tr:hover td.col-actions { background: #faf6f6; }
    .sx-board-page .meeting-agenda {
        max-width: 280px; white-space: pre-wrap; font-size: 0.82rem; color: #000;
    }
    .sx-board-page .attendee-list { font-size: 0.8rem; }
    .sx-board-page .attendee-list .sx-board-chip { margin: 2px; cursor: pointer; }
    .sx-board-modal .attendees-checkboxes {
        max-height: 180px; overflow-y: auto; border: 1px solid #d4caca; padding: 10px; background: #fff;
    }
    .sx-board-modal .attendees-checkboxes label {
        display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.88rem;
        text-transform: none; letter-spacing: 0;
    }
</style>
@endpush

@section('content')
@php
    $today = now()->toDateString();
    $upcoming = $meetings->where('status', 'Scheduled')->count();
    $ongoing = $meetings->where('status', 'Ongoing')->count();
    $completed = $meetings->where('status', 'Completed')->count();
    $cancelled = $meetings->whereIn('status', ['Cancelled', 'Postponed'])->count();
@endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title ?? 'Meetings' }}</h2>
                <p class="section-hint">{{ $subtitle ?? 'Schedule and track school board meetings and agendas.' }}</p>
            </div>
            <div class="sx-board-btns">
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAddMeetingBtn">
                    <i class="fa fa-plus"></i> Schedule Meeting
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
            <span class="stat-label">Total Meetings</span>
            <p class="stat-value">{{ $meetings->count() }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Upcoming</span>
            <p class="stat-value">{{ $upcoming }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Ongoing</span>
            <p class="stat-value">{{ $ongoing }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Completed</span>
            <p class="stat-value">{{ $completed }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Cancelled / Postponed</span>
            <p class="stat-value">{{ $cancelled }}</p>
        </div>
    </div>

    <div class="sx-board-panel">
        <div class="sx-board-panel-body">
            <div class="sx-board-panel-head">
                <h5><i class="fa fa-calendar"></i> Meetings</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="boardMeetingsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Date &amp; Time</th>
                            <th>Type</th>
                            <th>Venue</th>
                            <th>Chair</th>
                            <th>Attendees</th>
                            <th>Status</th>
                            <th>Comments</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($meetings as $index => $meeting)
                            @php
                                $start = $meeting->start_time ? substr((string) $meeting->start_time, 0, 5) : '';
                                $end = $meeting->end_time ? substr((string) $meeting->end_time, 0, 5) : '';
                                $attendeeIds = $meeting->attendees->pluck('memberID')->implode(',');
                                $statusClass = match($meeting->status) {
                                    'Completed' => 'is-ok',
                                    'Ongoing' => 'is-info',
                                    'Cancelled' => 'is-danger',
                                    'Postponed' => 'is-warn',
                                    default => '',
                                };
                                $statusLabel = $meeting->status === 'Scheduled' ? 'Upcoming' : $meeting->status;
                                $meetingCommentsList = ($meeting->relationLoaded('comments')
                                    ? $meeting->comments
                                    : collect())->sortBy('created_at')->values();
                                // Fallback if count exists but eager-load came back empty
                                if ($meetingCommentsList->isEmpty() && (int) ($meeting->comments_count ?? 0) > 0) {
                                    $meetingCommentsList = $meeting->comments()
                                        ->with(['member.position'])
                                        ->orderBy('created_at')
                                        ->get()
                                        ->values();
                                }
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $meeting->title }}</strong>
                                    @if($meeting->agenda)
                                        <div class="meeting-agenda mt-1">{{ \Illuminate\Support\Str::limit($meeting->agenda, 120) }}</div>
                                    @endif
                                </td>
                                <td class="small text-nowrap">
                                    {{ $meeting->meeting_date->format('d M Y') }}
                                    @if($start)
                                        <br>{{ $start }}@if($end) - {{ $end }}@endif
                                    @endif
                                </td>
                                <td>
                                    {{ $meeting->meeting_type }}
                                    @if($meeting->committee)
                                        <br><span class="sx-board-chip">{{ $meeting->committee->committee_name }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $meeting->venue ?: '-' }}
                                    @if($meeting->hasMeetingLink())
                                        <div class="mt-1">
                                            <a href="{{ $meeting->joinUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary-custom" style="padding:2px 8px;font-size:0.75rem;">
                                                <i class="fa fa-video-camera"></i> Join {{ $meeting->platformLabel() }}
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ optional($meeting->chair)->full_name ?: '-' }}</td>
                                <td class="attendee-list">
                                    @if($meeting->attendees->isEmpty())
                                        <span class="text-muted">None</span>
                                    @else
                                        @foreach($meeting->attendees as $att)
                                            @php
                                                $aStatus = $att->pivot->attendance_status ?? 'Expected';
                                                $aClass = match($aStatus) {
                                                    'Present' => 'is-ok',
                                                    'Absent' => 'is-danger',
                                                    'Excused' => 'is-muted',
                                                    default => 'is-info',
                                                };
                                            @endphp
                                            <span class="sx-board-chip {{ $aClass }}"
                                                title="Click to change attendance"
                                                style="cursor:pointer;"
                                                data-meeting="{{ $meeting->meetingID }}"
                                                data-member="{{ $att->memberID }}"
                                                data-status="{{ $aStatus }}"
                                                data-name="{{ $att->full_name }}"
                                                onclick="cycleAttendance(this)">
                                                {{ $att->first_name }} ({{ substr($aStatus, 0, 1) }})
                                            </span>
                                        @endforeach
                                    @endif
                                </td>
                                <td><span class="sx-board-chip {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                <td>
                                    <strong>{{ $meeting->comments_count ?? 0 }}</strong>
                                    @if(($meeting->absent_comments_count ?? 0) > 0)
                                        <div class="small mt-1"><span class="sx-board-chip is-danger">{{ $meeting->absent_comments_count }} absent</span></div>
                                    @endif
                                    @if(($meeting->comments_count ?? 0) > 0 || $meetingCommentsList->isNotEmpty())
                                        <button type="button"
                                            class="btn btn-sm btn-outline-secondary mt-1 view-meeting-comments-btn"
                                            data-title="{{ $meeting->title }}"
                                            data-target="#meetingCommentsPanel{{ $meeting->meetingID }}">
                                            <i class="fa fa-comments"></i> View
                                        </button>
                                        <div id="meetingCommentsPanel{{ $meeting->meetingID }}" class="d-none">
                                            @php
                                                $absentList = $meetingCommentsList->where('was_absent', true)->values();
                                                $otherList = $meetingCommentsList->where('was_absent', false)->values();
                                            @endphp
                                            @if($absentList->isNotEmpty())
                                                <div class="mb-3 p-3" style="border:1px solid #f0caca;background:#fff8f8;">
                                                    <div class="small fw-bold text-uppercase mb-2" style="color:#940000;letter-spacing:.04em;">
                                                        Absent member notes ({{ $absentList->count() }})
                                                    </div>
                                                    @foreach($absentList as $c)
                                                        <div class="mb-2 p-2" style="background:#fff;border:1px solid #f0caca;border-left:4px solid #940000;">
                                                            <div class="small mb-1">
                                                                <strong>{{ $c->member->full_name ?? 'Member' }}</strong>
                                                                @if($c->member && $c->member->position)
                                                                    · {{ $c->member->position->position_name }}
                                                                @endif
                                                                @if($c->created_at)
                                                                    · {{ $c->created_at->format('d M Y H:i') }}
                                                                @endif
                                                                · <span class="sx-board-chip is-danger">Absent</span>
                                                            </div>
                                                            <div style="white-space:pre-wrap;color:#000;">{{ $c->body }}</div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @forelse($otherList as $c)
                                                <div class="mb-2 p-2" style="background:#fff;border:1px solid #f0e4e4;">
                                                    <div class="small mb-1">
                                                        <strong>{{ $c->member->full_name ?? 'Member' }}</strong>
                                                        @if($c->member && $c->member->position)
                                                            · {{ $c->member->position->position_name }}
                                                        @endif
                                                        @if($c->created_at)
                                                            · {{ $c->created_at->format('d M Y H:i') }}
                                                        @endif
                                                    </div>
                                                    <div style="white-space:pre-wrap;color:#000;">{{ $c->body }}</div>
                                                </div>
                                            @empty
                                                @if($absentList->isEmpty())
                                                    <div class="text-muted py-3">No comments yet.</div>
                                                @endif
                                            @endforelse
                                        </div>
                                    @endif
                                </td>
                                <td class="text-nowrap col-actions">
                                    <button type="button" class="btn btn-sm sx-board-action edit-meeting-btn"
                                        data-id="{{ $meeting->meetingID }}"
                                        data-title="{{ $meeting->title }}"
                                        data-type="{{ $meeting->meeting_type }}"
                                        data-committee="{{ $meeting->committeeID }}"
                                        data-date="{{ $meeting->meeting_date->format('Y-m-d') }}"
                                        data-start="{{ $start }}"
                                        data-end="{{ $end }}"
                                        data-venue="{{ $meeting->venue }}"
                                        data-meeting-link="{{ $meeting->meeting_link }}"
                                        data-meeting-platform="{{ $meeting->meeting_platform }}"
                                        data-agenda="{{ $meeting->agenda }}"
                                        data-status="{{ $meeting->status }}"
                                        data-chair="{{ $meeting->chair_memberID }}"
                                        data-notes="{{ $meeting->notes }}"
                                        data-attendees="{{ $attendeeIds }}"
                                        title="Edit">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm sx-board-action delete-meeting-btn"
                                        data-id="{{ $meeting->meetingID }}"
                                        data-title="{{ $meeting->title }}"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    No meetings yet. Click <strong>Schedule Meeting</strong> to add the first one.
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

{{-- Schedule / Edit Meeting Modal --}}
{{-- Shared meeting comments (from board portal, including absent notes) --}}
<div class="modal fade sx-board-modal" id="meetingCommentsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="meetingCommentsModalTitle">Meeting Comments</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" style="color:#000;">Comments posted in the Board Portal are visible to all members. Absent-member notes are highlighted.</p>
                <div id="meetingCommentsModalBody"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-board-modal" id="meetingModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="meetingModalTitle">Schedule Meeting</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="meetingForm">
                @csrf
                <input type="hidden" name="meetingID" id="meetingID">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="Scheduled">Upcoming (Scheduled)</option>
                                <option value="Ongoing">Ongoing</option>
                                <option value="Completed">Completed</option>
                                <option value="Postponed">Postponed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Meeting Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="meeting_type" id="meeting_type" required>
                                <option value="Full Board">Full Board</option>
                                <option value="Committee">Committee</option>
                            </select>
                        </div>
                        <div class="col-md-8 mb-3" id="committeeWrap" style="display:none;">
                            <label class="form-label">Committee <span class="text-danger">*</span></label>
                            <select class="form-select" name="committeeID" id="committeeID">
                                <option value="">- Select committee -</option>
                                @foreach($committees as $c)
                                    <option value="{{ $c->committeeID }}">{{ $c->committee_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="meeting_date" id="meeting_date" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" class="form-control" name="start_time" id="start_time">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">End Time</label>
                            <input type="time" class="form-control" name="end_time" id="end_time">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Venue</label>
                            <input type="text" class="form-control" name="venue" id="venue" placeholder="e.g. Board Room">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Chairperson</label>
                            <select class="form-select" name="chair_memberID" id="chair_memberID">
                                <option value="">- Select -</option>
                                @foreach($boardMembers as $bm)
                                    <option value="{{ $bm->memberID }}">{{ $bm->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Meeting platform</label>
                            <select class="form-select" name="meeting_platform" id="meeting_platform">
                                <option value="">- Auto-detect / Other -</option>
                                <option value="google_meet">Google Meet</option>
                                <option value="zoom">Zoom</option>
                                <option value="microsoft_teams">Microsoft Teams</option>
                                <option value="webex">Webex</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Meeting link</label>
                            <input type="url" class="form-control" name="meeting_link" id="meeting_link" placeholder="https://meet.google.com/... or Zoom / Teams link">
                            <small class="text-muted">Members can click this to join Google Meet, Zoom, Teams, etc.</small>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Agenda</label>
                            <textarea class="form-control" name="agenda" id="agenda" rows="3" placeholder="List agenda items..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Expected Attendees</label>
                            @if($boardMembers->isEmpty())
                                <p class="text-muted small mb-0">No active board members. Register them under Board Members first.</p>
                            @else
                                <div class="attendees-checkboxes" id="attendeesBox">
                                    @foreach($boardMembers as $bm)
                                        <label>
                                            <input type="checkbox" name="attendee_ids[]" value="{{ $bm->memberID }}" class="attendee-cb">
                                            {{ $bm->full_name }}
                                            @if($bm->position) <span class="text-muted">({{ $bm->position->position_name }})</span> @endif
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="col-12 mb-1">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" id="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="meetingSubmitBtn">Save Meeting</button>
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

    const attendanceCycle = ['Expected', 'Present', 'Absent', 'Excused'];

    document.querySelectorAll('.view-meeting-comments-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const title = btn.getAttribute('data-title') || 'Meeting';
            const targetSel = btn.getAttribute('data-target');
            const panel = targetSel ? document.querySelector(targetSel) : null;
            const titleEl = document.getElementById('meetingCommentsModalTitle');
            const bodyEl = document.getElementById('meetingCommentsModalBody');
            if (titleEl) titleEl.textContent = 'Comments: ' + title;
            if (!bodyEl) return;

            if (panel && panel.innerHTML.trim()) {
                bodyEl.innerHTML = panel.innerHTML;
            } else {
                bodyEl.innerHTML = '<div class="text-muted py-3">No comments yet.</div>';
            }

            const modalEl = document.getElementById('meetingCommentsModal');
            if (!modalEl) return;
            if (window.jQuery && jQuery.fn && typeof jQuery.fn.modal === 'function') {
                jQuery(modalEl).modal('show');
            } else if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    });

    window.cycleAttendance = function (el) {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
        const current = el.dataset.status || 'Expected';
        const idx = attendanceCycle.indexOf(current);
        const next = attendanceCycle[(idx + 1) % attendanceCycle.length];

        const fd = new FormData();
        fd.append('_token', csrf);
        fd.append('meetingID', el.dataset.meeting || '');
        fd.append('memberID', el.dataset.member || '');
        fd.append('attendance_status', next);

        fetch(@json(route('admin.school_board.meetings.attendance')), {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: fd,
            credentials: 'same-origin'
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            if (!res.ok || !res.data.success) {
                Swal.fire('Error', (res.data && res.data.message) || 'Could not update attendance.', 'error');
                return;
            }
            window.location.reload();
        })
        .catch(function () {
            Swal.fire('Error', 'Network error while updating attendance.', 'error');
        });
    };

    ready(function () {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
    const meetingForm = document.getElementById('meetingForm');
    const meetingModal = document.getElementById('meetingModal');
    if (!meetingForm || !meetingModal) return;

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

    function toggleCommittee() {
        const type = document.getElementById('meeting_type').value;
        const wrap = document.getElementById('committeeWrap');
        const select = document.getElementById('committeeID');
        if (type === 'Committee') {
            wrap.style.display = '';
            select.required = true;
        } else {
            wrap.style.display = 'none';
            select.required = false;
            select.value = '';
        }
    }

    function clearAttendees() {
        document.querySelectorAll('.attendee-cb').forEach(function (cb) { cb.checked = false; });
    }

    function setAttendees(idsCsv) {
        clearAttendees();
        const ids = (idsCsv || '').split(',').filter(Boolean);
        document.querySelectorAll('.attendee-cb').forEach(function (cb) {
            if (ids.indexOf(cb.value) !== -1) cb.checked = true;
        });
    }

    function resetMeetingForm() {
        meetingForm.reset();
        document.getElementById('meetingID').value = '';
        document.getElementById('status').value = 'Scheduled';
        document.getElementById('meeting_type').value = 'Full Board';
        document.getElementById('meetingModalTitle').textContent = 'Schedule Meeting';
        document.getElementById('meetingSubmitBtn').textContent = 'Save Meeting';
        clearAttendees();
        toggleCommittee();
    }

    document.getElementById('meeting_type').addEventListener('change', toggleCommittee);

    document.getElementById('openAddMeetingBtn').addEventListener('click', function () {
        resetMeetingForm();
        openModal(meetingModal);
    });

    document.querySelectorAll('.edit-meeting-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('meetingID').value = btn.dataset.id || '';
            document.getElementById('title').value = btn.dataset.title || '';
            document.getElementById('meeting_type').value = btn.dataset.type || 'Full Board';
            document.getElementById('committeeID').value = btn.dataset.committee || '';
            document.getElementById('meeting_date').value = btn.dataset.date || '';
            document.getElementById('start_time').value = btn.dataset.start || '';
            document.getElementById('end_time').value = btn.dataset.end || '';
            document.getElementById('venue').value = btn.dataset.venue || '';
            document.getElementById('meeting_link').value = btn.dataset.meetingLink || '';
            document.getElementById('meeting_platform').value = btn.dataset.meetingPlatform || '';
            document.getElementById('agenda').value = btn.dataset.agenda || '';
            document.getElementById('status').value = btn.dataset.status || 'Scheduled';
            document.getElementById('chair_memberID').value = btn.dataset.chair || '';
            document.getElementById('notes').value = btn.dataset.notes || '';
            setAttendees(btn.dataset.attendees || '');
            document.getElementById('meetingModalTitle').textContent = 'Edit Meeting';
            document.getElementById('meetingSubmitBtn').textContent = 'Update Meeting';
            toggleCommittee();
            openModal(meetingModal);
        });
    });

    meetingForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = document.getElementById('meetingID').value;
        const url = id
            ? @json(route('admin.school_board.meetings.update'))
            : @json(route('admin.school_board.meetings.store'));
        const fd = new FormData(meetingForm);

        fetch(url, { method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    Swal.fire('Error', parseErrorMessage(res.data, 'Could not save meeting.'), 'error');
                    return;
                }
                closeModal(meetingModal);
                Swal.fire({ icon: 'success', title: res.data.message, timer: 1400, showConfirmButton: false })
                    .then(function () { window.location.reload(); });
            })
            .catch(function () {
                Swal.fire('Error', 'Network error while saving meeting.', 'error');
            });
    });

    document.querySelectorAll('.delete-meeting-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Delete meeting?',
                text: btn.dataset.title || 'This meeting will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('meetingID', btn.dataset.id || '');
                fetch(@json(route('admin.school_board.meetings.delete')), {
                    method: 'POST',
                    headers: jsonHeaders(),
                    body: fd,
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                .then(function (res) {
                    if (!res.ok || !res.data.success) {
                        Swal.fire('Error', parseErrorMessage(res.data, 'Could not delete meeting.'), 'error');
                        return;
                    }
                    Swal.fire({ icon: 'success', title: res.data.message, timer: 1200, showConfirmButton: false })
                        .then(function () { window.location.reload(); });
                })
                .catch(function () {
                    Swal.fire('Error', 'Network error while deleting meeting.', 'error');
                });
            });
        });
    });

    toggleCommittee();
    });
})();
</script>
@endpush
