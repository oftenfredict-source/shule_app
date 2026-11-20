@extends('layouts.admin_corp')
@section('title', ($isDashboard ?? false) ? 'Board Dashboard - ShuleXpert' : 'Board Reports - ShuleXpert')
@section('page_title', $title ?? 'School Board')
@section('page_breadcrumb', 'School Board')

@push('styles')
<style>
    .sx-board-page,
    .sx-board-page .btn,
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-board-page .fa { font-family: FontAwesome !important; }
    .sx-board-page,
    .sx-board-page label,
    .sx-board-page p,
    .sx-board-page small,
    .sx-board-page .text-muted,
    .sx-board-page strong,
    .sx-board-page h2,
    .sx-board-page h5,
    .sx-board-page td,
    .sx-board-page th { color: #000; }
    .sx-board-page .btn,
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-page .card { border-radius: 0 !important; }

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
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 1199.98px) { .sx-board-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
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
    .sx-board-stat .stat-sub {
        font-size: 0.72rem; color: #000; margin-top: 0.15rem; opacity: 0.75;
    }

    .sx-board-page .btn-primary-custom,
    .sx-board-page .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-board-page .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-board-page label {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.04em;
        text-transform: uppercase; margin-bottom: 0.3rem; display: block; color: #000;
    }
    .sx-board-page .form-control,
    .sx-board-page .form-select {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 38px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-board-filters {
        display: flex; flex-wrap: wrap; gap: 0.65rem; align-items: flex-end;
        padding: 0.85rem 1rem; margin-bottom: 1rem;
        background: #fff; border: 1px solid #f0e4e4; border-top: 4px solid #940000;
    }
    .sx-board-filters .sx-field { margin: 0; min-width: 150px; }

    .sx-board-panel-body { padding: 1rem 1.1rem 1.15rem; }
    .sx-board-panel h5 {
        color: #000 !important; font-weight: 800; font-size: 0.95rem;
        margin: 0 0 0.75rem; border-bottom: 1px solid #f0e4e4; padding-bottom: 0.5rem;
    }
    .sx-board-panel h5 i { color: #940000 !important; margin-right: 0.35rem; }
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
    .sx-board-empty { color: #000; font-size: 0.88rem; padding: 0.75rem 0; opacity: 0.7; }
    .sx-board-chip {
        display: inline-block;
        border: 1px solid #940000;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        background: rgba(148,0,0,0.05);
        font-weight: 800;
        font-size: 0.72rem;
        padding: 0.15rem 0.45rem;
        border-radius: 0;
        white-space: nowrap;
    }
    .sx-board-chip.is-ok {
        border-color: #198754; color: #198754 !important; -webkit-text-fill-color: #198754 !important;
        background: rgba(25,135,84,0.08);
    }
    .sx-board-chip.is-info {
        border-color: #0d6efd; color: #0d6efd !important; -webkit-text-fill-color: #0d6efd !important;
        background: rgba(13,110,253,0.08);
    }
    .sx-board-chip.is-muted {
        border-color: #999; color: #555 !important; -webkit-text-fill-color: #555 !important;
        background: #f5f5f5;
    }
    .sx-board-meta { font-size: 0.85rem; color: #000; margin-bottom: 1rem; }
    .sx-board-meta a { color: #940000 !important; font-weight: 700; }
    .sx-board-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; margin-bottom: 1rem; }
    @media (max-width: 991.98px) { .sx-board-grid { grid-template-columns: 1fr; } }

    @media print {
        .sx-board-nav-wrap, .sx-board-filters, .no-print, .app-sidebar, .app-header, .app-menubar { display: none !important; }
        .sx-board-page { padding: 0; }
        .sx-board-panel { box-shadow: none !important; }
    }
</style>
@endpush

@section('content')
@php $isDashboard = $isDashboard ?? false; @endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title }}</h2>
                <p class="section-hint">{{ $subtitle }}</p>
            </div>
            <div class="sx-board-btns no-print">
                @if($isDashboard)
                    <a href="{{ route('admin.school_board.reports') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-bar-chart"></i> Full Reports
                    </a>
                @endif
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="fa fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>

    <div class="sx-board-nav-wrap no-print">
        <div class="sx-board-nav">
            @foreach($menu as $item)
                <a href="{{ route($item['route']) }}" class="{{ $section === $item['key'] ? 'active' : '' }}">
                    <i class="fa {{ $item['icon'] }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    @if(!$isDashboard)
        <form method="GET" action="{{ route('admin.school_board.reports') }}" class="sx-board-filters no-print">
            <div class="sx-field">
                <label for="from">From</label>
                <input type="date" id="from" class="form-control form-control-sm" name="from" value="{{ $from }}">
            </div>
            <div class="sx-field">
                <label for="to">To</label>
                <input type="date" id="to" class="form-control form-control-sm" name="to" value="{{ $to }}">
            </div>
            <button type="submit" class="btn btn-primary-custom btn-sm">
                <i class="fa fa-filter"></i> Apply
            </button>
        </form>
        <p class="sx-board-meta">
            Period: <strong>{{ \Carbon\Carbon::parse($from)->format('d M Y') }}</strong>
            &ndash; <strong>{{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong>
        </p>
    @else
        <p class="sx-board-meta no-print">
            Snapshot (last 3 months) &middot;
            <a href="{{ route('admin.school_board.reports') }}">Open full Reports</a>
        </p>
    @endif

    <div class="sx-board-stats">
        <div class="sx-board-stat">
            <span class="stat-label">Members</span>
            <p class="stat-value">{{ $summary['members_total'] }}</p>
            <div class="stat-sub">{{ $summary['members_active'] }} active</div>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Committees</span>
            <p class="stat-value">{{ $summary['committees_total'] }}</p>
            <div class="stat-sub">{{ $summary['committees_active'] }} active</div>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Meetings</span>
            <p class="stat-value">{{ $summary['meetings_total'] }}</p>
            <div class="stat-sub">{{ $summary['meetings_completed'] }} completed &middot; {{ $summary['meetings_ongoing'] }} ongoing</div>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Minutes</span>
            <p class="stat-value">{{ $summary['minutes_total'] }}</p>
            <div class="stat-sub">{{ $summary['minutes_approved'] }} approved &middot; {{ $summary['minutes_draft'] }} draft</div>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Resolutions</span>
            <p class="stat-value">{{ $summary['resolutions_total'] }}</p>
            <div class="stat-sub">{{ $summary['resolutions_adopted'] }} adopted &middot; {{ $summary['resolutions_implemented'] }} done</div>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Action Items</span>
            <p class="stat-value">{{ $summary['actions_total'] }}</p>
            <div class="stat-sub">{{ $summary['actions_open'] }} open &middot; {{ $summary['actions_overdue'] }} overdue</div>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Documents</span>
            <p class="stat-value">{{ $summary['documents_total'] }}</p>
            <div class="stat-sub">in period</div>
        </div>
    </div>

    <div class="sx-board-grid">
        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-clock"></i> Upcoming Meetings</h5>
                @if($upcomingMeetings->isEmpty())
                    <div class="sx-board-empty">No upcoming scheduled meetings.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>Date</th><th>Title</th><th>Type</th></tr></thead>
                            <tbody>
                                @foreach($upcomingMeetings as $m)
                                    <tr>
                                        <td class="text-nowrap small">
                                            {{ $m->meeting_date->format('d M Y') }}
                                            @if($m->start_time)<br>{{ substr((string)$m->start_time, 0, 5) }}@endif
                                        </td>
                                        <td>{{ $m->title }}</td>
                                        <td class="small">{{ $m->meeting_type }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-exclamation-triangle"></i> Overdue Action Items</h5>
                @if($overdueActions->isEmpty())
                    <div class="sx-board-empty">No overdue action items.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>Task</th><th>Assigned</th><th>Due</th></tr></thead>
                            <tbody>
                                @foreach($overdueActions as $a)
                                    <tr>
                                        <td>{{ $a->title }}</td>
                                        <td class="small">{{ optional($a->assignee)->full_name ?: '-' }}</td>
                                        <td class="text-nowrap small" style="color:#940000;font-weight:700;">{{ $a->due_date->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="sx-board-grid">
        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-sitemap"></i> Committees</h5>
                @if($committees->isEmpty())
                    <div class="sx-board-empty">No committees registered.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>Committee</th><th>Members</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($committees as $c)
                                    <tr>
                                        <td>{{ $c->committee_name }}</td>
                                        <td>{{ $c->members_count }}</td>
                                        <td><span class="sx-board-chip {{ $c->status === 'Active' ? 'is-ok' : 'is-muted' }}">{{ $c->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-gavel"></i> Resolutions (period)</h5>
                @if($resolutions->isEmpty())
                    <div class="sx-board-empty">No resolutions in this period.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>No.</th><th>Title</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($resolutions as $r)
                                    <tr>
                                        <td class="text-nowrap small">{{ $r->resolution_number ?: '-' }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($r->title, 50) }}</td>
                                        <td><span class="sx-board-chip is-muted">{{ $r->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="sx-board-grid">
        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-calendar"></i> Meetings (period)</h5>
                @if($meetings->isEmpty())
                    <div class="sx-board-empty">No meetings in this period.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>Date</th><th>Title</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($meetings as $m)
                                    @php
                                        $chip = $m->status === 'Completed' ? 'is-ok' : ($m->status === 'Ongoing' ? 'is-info' : '');
                                        $label = $m->status === 'Scheduled' ? 'Upcoming' : $m->status;
                                    @endphp
                                    <tr>
                                        <td class="text-nowrap small">{{ $m->meeting_date->format('d M Y') }}</td>
                                        <td>{{ $m->title }}</td>
                                        <td><span class="sx-board-chip {{ $chip }}">{{ $label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-check-square"></i> Action Items (period)</h5>
                @if($actionItems->isEmpty())
                    <div class="sx-board-empty">No action items in this period.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>Task</th><th>Priority</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($actionItems as $a)
                                    <tr>
                                        <td>{{ \Illuminate\Support\Str::limit($a->title, 45) }}</td>
                                        <td class="small">{{ $a->priority }}</td>
                                        <td><span class="sx-board-chip is-muted">{{ $a->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="sx-board-grid">
        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-file-text"></i> Minutes (period)</h5>
                @if($minutes->isEmpty())
                    <div class="sx-board-empty">No minutes in this period.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>Title</th><th>Meeting</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($minutes as $min)
                                    <tr>
                                        <td>{{ \Illuminate\Support\Str::limit($min->title, 40) }}</td>
                                        <td class="small">{{ optional($min->meeting)->title ?: '-' }}</td>
                                        <td><span class="sx-board-chip is-muted">{{ $min->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="sx-board-panel">
            <div class="sx-board-panel-body">
                <h5><i class="fa fa-folder-open"></i> Documents (period)</h5>
                @if($documents->isEmpty())
                    <div class="sx-board-empty">No documents uploaded in this period.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead><tr><th>Title</th><th>Category</th><th>Date</th></tr></thead>
                            <tbody>
                                @foreach($documents as $d)
                                    <tr>
                                        <td>{{ \Illuminate\Support\Str::limit($d->title, 40) }}</td>
                                        <td class="small">{{ $d->category }}</td>
                                        <td class="small text-nowrap">{{ $d->created_at?->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="sx-board-panel">
        <div class="sx-board-panel-body">
            <h5><i class="fa fa-users"></i> Board Members</h5>
            @if($members->isEmpty())
                <div class="sx-board-empty">No board members registered.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead><tr><th>Name</th><th>Position</th><th>Phone</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($members->sortBy('full_name') as $mem)
                                <tr>
                                    <td>{{ $mem->full_name }}</td>
                                    <td>{{ optional($mem->position)->position_name ?: '-' }}</td>
                                    <td>{{ $mem->phone ?: '-' }}</td>
                                    <td><span class="sx-board-chip {{ $mem->status === 'Active' ? 'is-ok' : 'is-muted' }}">{{ $mem->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
