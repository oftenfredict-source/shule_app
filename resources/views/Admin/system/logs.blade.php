@extends('layouts.admin_corp')
@section('title', 'System Logs - ShuleXpert')
@section('page_title', __('admin.nav.system_logs'))
@section('page_breadcrumb', __('admin.nav.system_settings'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-list-alt text-primary-custom"></i> System Logs</h2>
                <p class="section-hint">Login history and activity trails for users of this school.</p>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'logs'])
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Total Logins</div><div class="value">{{ number_format($summary['total']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Today</div><div class="value">{{ number_format($summary['today']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Online Now</div><div class="value">{{ number_format($summary['online']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Failed Today</div><div class="value">{{ number_format($summary['failed_today']) }}</div></div></div>
    </div>

    @if($trackFailed)
    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-exclamation-triangle"></i> Recent Failed Logins</strong>
            <a href="{{ route('admin.system.security') }}" class="btn btn-sm btn-secondary">Security Overview</a>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Type</th>
                            <th>IP</th>
                            <th>Reason</th>
                            <th>When</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($failedAttempts as $fail)
                            <tr>
                                <td><strong>{{ $fail->username ?: '—' }}</strong></td>
                                <td>{{ $fail->user_type ?: '—' }}</td>
                                <td>{{ $fail->ip_address }}</td>
                                <td><small>{{ $fail->reason }}</small></td>
                                <td>{{ optional($fail->attempted_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center sx-sys-muted py-4">No failed logins recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-filter"></i> Filter Logs</strong>
        </div>
        <div class="sx-sys-panel-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Username, IP, browser…">
                </div>
                <div class="col-md-2">
                    <label class="form-label">User type</label>
                    <select name="user_type" class="form-select">
                        <option value="">All</option>
                        @foreach(['Admin','Teacher','Staff','Parent','Student'] as $t)
                            <option value="{{ $t }}" @selected(request('user_type')===$t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">From</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">To</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <div class="sx-sys-btns">
                        <button class="btn btn-primary-custom" type="submit"><i class="fa fa-search"></i> Filter</button>
                        <a href="{{ route('admin.system.logs') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-history"></i> Login &amp; Activity Logs</strong>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Type</th>
                            <th>IP / Device</th>
                            <th>Login</th>
                            <th>Logout</th>
                            <th>Activities</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    <strong>{{ $log->username ?: '—' }}</strong>
                                    @if(!$log->logout_at)<span class="sx-sys-badge online ms-1">Online</span>@endif
                                </td>
                                <td>{{ $log->user_type }}</td>
                                <td>
                                    <div>{{ $log->ip_address }}</div>
                                    <small class="sx-sys-muted">{{ trim(($log->device_type ?: '') . ' ' . ($log->browser ?: '') . ' / ' . ($log->os ?: '')) }}</small>
                                </td>
                                <td>{{ optional($log->login_at)->format('d M Y H:i') }}</td>
                                <td>{{ $log->logout_at ? \Carbon\Carbon::parse($log->logout_at)->format('d M Y H:i') : '—' }}</td>
                                <td>{{ $log->activities_count }}</td>
                                <td class="text-end pe-3">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.system.logs.show', $log->id) }}">Details</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center sx-sys-muted py-4">No logs found for this school.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="p-3">{{ $logs->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
