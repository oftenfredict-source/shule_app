@extends('layouts.admin_corp')
@section('title', 'Security Overview - ShuleXpert')
@section('page_title', __('admin.nav.security_overview'))
@section('page_breadcrumb', __('admin.nav.system_settings'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-shield text-primary-custom"></i> Security Overview</h2>
                <p class="section-hint">Quick snapshot of school security posture, sessions and recent logins.</p>
            </div>
            <div class="sx-sys-btns">
                <a href="{{ route('admin.change_password') }}" class="btn btn-secondary btn-sm"><i class="fa fa-key"></i> Change Password</a>
                <a href="{{ route('school') }}" class="btn btn-secondary btn-sm"><i class="fa fa-building"></i> School Profile</a>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'security'])
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">2FA / OTP</div><div class="value">{{ $overview['two_factor'] ? 'ON' : 'OFF' }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Learning Portal</div><div class="value">{{ $overview['portal'] ? 'ON' : 'OFF' }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Active Sessions</div><div class="value">{{ $overview['active_sessions'] }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Open Tickets</div><div class="value">{{ $overview['open_tickets'] }}</div></div></div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">SMS</div><div class="value" style="font-size:1.15rem;">{{ $overview['sms'] ? 'Enabled' : 'Disabled' }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Login Status</div><div class="value" style="font-size:1.15rem;">{{ $overview['login_status'] }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Failed Today</div><div class="value">{{ $overview['failed_today'] }}</div></div></div>
        <div class="col-md-3"><div class="sx-sys-stat"><div class="label">Failed (7 days)</div><div class="value">{{ $overview['failed_7d'] }}</div></div></div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-exclamation-triangle"></i> Failed Login Attention</strong>
            @if($trackFailed)
                <span class="sx-sys-badge high">Tracking ON</span>
            @else
                <span class="sx-sys-badge offline">Tracking OFF</span>
            @endif
        </div>
        <div class="sx-sys-panel-body {{ $trackFailed ? 'no-pad' : '' }}">
            @if(!$trackFailed)
                <p class="mb-2">Failed login tracking is currently off for this school.</p>
                <a href="{{ route('admin.system.settings') }}" class="btn btn-primary-custom btn-sm"><i class="fa fa-cog"></i> Enable in System Setting</a>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Type</th>
                                <th>IP / Device</th>
                                <th>Reason</th>
                                <th>When</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($failedAttempts as $fail)
                                <tr>
                                    <td><strong>{{ $fail->username ?: '—' }}</strong></td>
                                    <td>{{ $fail->user_type ?: '—' }}</td>
                                    <td>
                                        <div>{{ $fail->ip_address }}</div>
                                        <small class="sx-sys-muted">{{ trim(($fail->device_type ?: '') . ' · ' . ($fail->browser ?: '') . ' · ' . ($fail->os ?: ''), ' ·') }}</small>
                                    </td>
                                    <td><small>{{ $fail->reason }}</small></td>
                                    <td>{{ optional($fail->attempted_at)->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center sx-sys-muted py-4">No failed login attempts recorded yet. Try a wrong password on the login page, then refresh here.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-external-link"></i> Quick Links</strong>
        </div>
        <div class="sx-sys-panel-body">
            <div class="sx-sys-btns">
                <a href="{{ route('admin.system.settings') }}" class="btn btn-outline-primary btn-sm">System Setting</a>
                <a href="{{ route('admin.system.sessions') }}" class="btn btn-outline-primary btn-sm">User Sessions</a>
                <a href="{{ route('admin.system.otp') }}" class="btn btn-outline-primary btn-sm">OTP Management</a>
                <a href="{{ route('admin.system.logs') }}" class="btn btn-outline-primary btn-sm">Logs</a>
                <a href="{{ route('admin.change_password') }}" class="btn btn-secondary btn-sm">Change Password</a>
                <a href="{{ route('school') }}" class="btn btn-secondary btn-sm">School Profile</a>
            </div>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-sign-in"></i> Recent Logins</strong>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>User</th><th>Type</th><th>IP</th><th>When</th></tr></thead>
                    <tbody>
                        @forelse($recent as $log)
                            <tr>
                                <td><strong>{{ $log->username }}</strong></td>
                                <td>{{ $log->user_type }}</td>
                                <td>{{ $log->ip_address }}</td>
                                <td>{{ optional($log->login_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center sx-sys-muted py-4">No recent logins.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
