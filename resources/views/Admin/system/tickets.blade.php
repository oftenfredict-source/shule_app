@extends('layouts.admin_corp')
@section('title', 'Support Tickets - ShuleXpert')
@section('page_title', __('admin.nav.support_tickets'))
@section('page_breadcrumb', __('admin.nav.system_settings'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    @if(session('success'))<div class="alert alert-success mb-3">{{ session('success') }}</div>@endif

    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-life-ring text-primary-custom"></i> Support Tickets</h2>
                <p class="section-hint">Raise and track school support requests with the platform team.</p>
            </div>
            <div class="sx-sys-btns">
                <a href="{{ route('admin.system.tickets.create') }}" class="btn btn-primary-custom btn-sm"><i class="fa fa-plus"></i> New Ticket</a>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'tickets'])
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="sx-sys-stat"><div class="label">Open</div><div class="value">{{ $counts['open'] }}</div></div></div>
        <div class="col-md-4"><div class="sx-sys-stat"><div class="label">In Progress</div><div class="value">{{ $counts['in_progress'] }}</div></div></div>
        <div class="col-md-4"><div class="sx-sys-stat"><div class="label">Resolved / Closed</div><div class="value">{{ $counts['closed'] }}</div></div></div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-filter"></i> Filter Tickets</strong>
        </div>
        <div class="sx-sys-panel-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search subject…">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(\App\Models\SchoolSupportTicket::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="sx-sys-btns">
                        <button class="btn btn-primary-custom" type="submit"><i class="fa fa-search"></i> Filter</button>
                        <a href="{{ route('admin.system.tickets') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-ticket"></i> Tickets</strong>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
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
                                    <strong>{{ $ticket->subject }}</strong>
                                    <div class="sx-sys-muted small">{{ $ticket->created_by_name }}</div>
                                </td>
                                <td>{{ \App\Models\SchoolSupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}</td>
                                <td><span class="sx-sys-badge {{ $ticket->priority }}">{{ $ticket->priority }}</span></td>
                                <td><span class="sx-sys-badge {{ $ticket->status }}">{{ str_replace('_',' ', $ticket->status) }}</span></td>
                                <td>{{ optional($ticket->created_at)->format('d M Y H:i') }}</td>
                                <td class="text-end pe-3">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.system.tickets.show', $ticket->id) }}">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center sx-sys-muted py-4">No support tickets yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($tickets->hasPages())
                <div class="p-3">{{ $tickets->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
