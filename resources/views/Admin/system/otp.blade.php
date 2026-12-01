@extends('layouts.admin_corp')
@section('title', 'OTP Management - ShuleXpert')
@section('page_title', __('admin.nav.otp_management'))
@section('page_breadcrumb', __('admin.nav.system_settings'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    @if(session('success'))<div class="alert alert-success mb-3">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger mb-3">{{ session('error') }}</div>@endif

    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-key text-primary-custom"></i> OTP Management</h2>
                <p class="section-hint">Manage two-factor OTP, remembered devices and phone blocks for this school.</p>
            </div>
            <div class="sx-sys-btns">
                <a href="{{ route('admin.system.settings') }}" class="btn btn-secondary btn-sm"><i class="fa fa-cog"></i> System Setting</a>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'otp'])
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="sx-sys-stat">
                <div class="label">Two-Factor (OTP)</div>
                <div class="value">{{ $school->two_factor_enabled ? 'ON' : 'OFF' }}</div>
                <div class="hint">Change this under System Setting.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sx-sys-stat">
                <div class="label">Remembered OTP Devices</div>
                <div class="value">{{ $usersWithRemember }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sx-sys-stat">
                <div class="label">Phone OTP Blocks</div>
                <div class="value">{{ $blocks->count() }}</div>
            </div>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-refresh"></i> Clear OTP Remember Tokens</strong>
        </div>
        <div class="sx-sys-panel-body">
            <p class="sx-sys-muted mb-3">Forces users to complete OTP again on next login when 2FA is enabled.</p>
            <form method="POST" action="{{ route('admin.system.otp.clear_remember') }}" onsubmit="return confirm('Clear all OTP remember tokens for this school?');" class="sx-sys-btns">
                @csrf
                <input type="hidden" name="scope" value="all">
                <button type="submit" class="btn btn-outline-danger"><i class="fa fa-eraser"></i> Clear All Remember Tokens ({{ $usersWithRemember }})</button>
                <a href="{{ route('admin.system.settings') }}" class="btn btn-secondary">Open System Setting</a>
            </form>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-ban"></i> OTP Phone Blocks</strong>
            <span class="sx-sys-muted small">{{ $blocks->count() }} record(s)</span>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Phone / Key</th>
                            <th>Reason / Meta</th>
                            <th>Created</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blocks as $block)
                            <tr>
                                <td>
                                    <strong>{{ $block->phone ?: ('#'.$block->id) }}</strong>
                                    <div class="sx-sys-muted small">{{ $block->context }}</div>
                                </td>
                                <td>
                                    <small class="sx-sys-muted">
                                        Sends: {{ $block->otp_send_count }}
                                        @if($block->block_reason)<br>{{ $block->block_reason }}@endif
                                        @if($block->blocked_at)<br>Blocked: {{ $block->blocked_at->format('d M Y H:i') }}@endif
                                    </small>
                                </td>
                                <td>{{ optional($block->created_at)->format('d M Y H:i') }}</td>
                                <td class="text-end pe-3">
                                    <form method="POST" action="{{ route('admin.system.otp.release_block', $block->id) }}" onsubmit="return confirm('Release this OTP block?');">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-primary" type="submit">Release</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center sx-sys-muted py-4">No active OTP phone blocks.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-sign-in"></i> Recent Admin Logins</strong>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>User</th><th>IP</th><th>When</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentLogins as $log)
                            <tr>
                                <td><strong>{{ $log->username }}</strong></td>
                                <td>{{ $log->ip_address }}</td>
                                <td>{{ optional($log->login_at)->format('d M Y H:i') }}</td>
                                <td>@if($log->logout_at)<span class="sx-sys-badge offline">Ended</span>@else<span class="sx-sys-badge online">Online</span>@endif</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center sx-sys-muted py-4">No recent admin logins.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
