@extends('includes.superadmin_nav')
@section('page_title', __('superadmin.pages.support_tickets'))
@section('page_breadcrumb', __('superadmin.pages.support_tickets'))

@section('content')
<style>
    .sx-st-page, .sx-st-page .btn, .sx-st-page .form-control, .sx-st-page .form-select, .sx-st-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-st-page, .sx-st-page label, .sx-st-page p, .sx-st-page small, .sx-st-page strong, .sx-st-page td, .sx-st-page th { color: #000; }
    .sx-st-page .btn, .sx-st-page .form-control, .sx-st-page .form-select, .sx-st-page .badge { border-radius: 0 !important; }
    .sx-st-toolbar, .sx-st-panel, .sx-st-stat {
        background: #fff; border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,.04); margin-bottom: 1.15rem;
    }
    .sx-st-toolbar { padding: 1rem 1.15rem; }
    .sx-st-toolbar h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 .2rem; }
    .sx-st-toolbar p { font-size: .82rem; margin: 0; }
    .sx-st-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: .75rem; padding: .85rem 1.15rem; border-bottom: 1px solid #f0e4e4; font-weight: 700;
    }
    .sx-st-panel-head i { color: #940000; }
    .sx-st-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-st-panel-body.no-pad { padding: 0; }
    .sx-st-stat { padding: 1rem 1.1rem; height: 100%; }
    .sx-st-stat .label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .sx-st-stat .value { font-size: 1.55rem; font-weight: 800; color: #940000; margin-top: .25rem; }
    .sx-st-page .btn-primary { background: #940000 !important; border-color: #940000 !important; font-weight: 700; }
    .sx-st-page .btn-outline-primary { color: #940000; border-color: #940000; font-weight: 700; }
    .sx-st-page .btn-outline-primary:hover { background: #940000; color: #fff; }
    .sx-st-page .btn-secondary { background: #fff; border: 1px solid #ddd; color: #000; font-weight: 700; }
    .sx-st-page .table thead th { background: #fafafa; font-weight: 700; white-space: nowrap; }
    .sx-st-badge { display: inline-block; padding: .3em .65em; font-size: .72rem; font-weight: 800; text-transform: uppercase; border: 1px solid #f0e4e4; background: #fff5f5; color: #940000; }
    .sx-st-badge.resolved, .sx-st-badge.closed { background: #e8f5ee; color: #0f5132; border-color: #c3e6cb; }
    .sx-st-badge.waiting { background: #fff8e6; color: #856404; border-color: #ffe8a1; }
    .sx-st-badge.urgent, .sx-st-badge.high { background: #fff5f5; color: #940000; }
    .sx-st-muted { opacity: .7; }
</style>

<div class="sx-st-page">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="sx-st-toolbar">
        <h2><i class="fi fi-rr-life-ring" style="color:#940000;"></i> {{ __('superadmin.pages.support_tickets') }}</h2>
        <p>{{ __('superadmin.support_tickets.subtitle') }}</p>
    </div>

    @if(!empty($tableMissing))
        <div class="sx-st-panel">
            <div class="sx-st-panel-body">Support tickets table is not installed yet.</div>
        </div>
    @else
        <div class="row g-3 mb-3">
            <div class="col-md-3"><div class="sx-st-stat"><div class="label">Open</div><div class="value">{{ $counts['open'] }}</div></div></div>
            <div class="col-md-3"><div class="sx-st-stat"><div class="label">In Progress</div><div class="value">{{ $counts['in_progress'] }}</div></div></div>
            <div class="col-md-3"><div class="sx-st-stat"><div class="label">Waiting</div><div class="value">{{ $counts['waiting'] }}</div></div></div>
            <div class="col-md-3"><div class="sx-st-stat"><div class="label">Resolved / Closed</div><div class="value">{{ $counts['closed'] }}</div></div></div>
        </div>

        <div class="sx-st-panel">
            <div class="sx-st-panel-head"><span><i class="fi fi-rr-filter"></i> Filter</span></div>
            <div class="sx-st-panel-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Subject, description…">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">School</label>
                        <select name="schoolID" class="form-select">
                            <option value="">All schools</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->schoolID }}" @selected((string) request('schoolID') === (string) $school->schoolID)>
                                    {{ $school->school_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All</option>
                            @foreach(\App\Models\SchoolSupportTicket::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="">All</option>
                            @foreach(\App\Models\SchoolSupportTicket::PRIORITIES as $key => $label)
                                <option value="{{ $key }}" @selected(request('priority') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        <a href="{{ route('superadmin.support_tickets') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="sx-st-panel">
            <div class="sx-st-panel-head"><span><i class="fi fi-rr-ticket"></i> School Support Tickets</span></div>
            <div class="sx-st-panel-body no-pad">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>School</th>
                                <th>Subject</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->id }}</td>
                                    <td>
                                        <strong>{{ $ticket->school->school_name ?? ('School #'.$ticket->schoolID) }}</strong>
                                        <div class="sx-st-muted small">{{ $ticket->school->registration_number ?? '' }}</div>
                                    </td>
                                    <td>
                                        <strong>{{ $ticket->subject }}</strong>
                                        <div class="sx-st-muted small">{{ $ticket->created_by_name }}</div>
                                    </td>
                                    <td>{{ \App\Models\SchoolSupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}</td>
                                    <td><span class="sx-st-badge {{ $ticket->priority }}">{{ $ticket->priority }}</span></td>
                                    <td><span class="sx-st-badge {{ $ticket->status }}">{{ str_replace('_', ' ', $ticket->status) }}</span></td>
                                    <td>{{ optional($ticket->created_at)->format('d M Y H:i') }}</td>
                                    <td class="text-end pe-3">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('superadmin.support_tickets.show', $ticket->id) }}">Open</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center sx-st-muted py-4">No school support tickets yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($tickets, 'hasPages') && $tickets->hasPages())
                    <div class="p-3">{{ $tickets->links() }}</div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
