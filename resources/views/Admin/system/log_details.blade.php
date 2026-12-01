@extends('layouts.admin_corp')
@section('title', 'Log Details - ShuleXpert')
@section('page_title', 'Log Details')
@section('page_breadcrumb', __('admin.nav.system_logs'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-file-text-o text-primary-custom"></i> Log Details</h2>
                <p class="section-hint">Session details and activity trail for {{ $log->username }}.</p>
            </div>
            <div class="sx-sys-btns">
                <a href="{{ route('admin.system.logs') }}" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Back to logs</a>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'logs'])
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-user"></i> Session</strong>
            @if(!$log->logout_at)
                <span class="sx-sys-badge online">Online</span>
            @else
                <span class="sx-sys-badge offline">Ended</span>
            @endif
        </div>
        <div class="sx-sys-panel-body">
            <div class="sx-sys-meta-grid">
                <div>
                    <div class="meta-label">User</div>
                    <div class="meta-value">{{ $log->username }}</div>
                </div>
                <div>
                    <div class="meta-label">Type</div>
                    <div class="meta-value">{{ $log->user_type }}</div>
                </div>
                <div>
                    <div class="meta-label">IP</div>
                    <div class="meta-value">{{ $log->ip_address }}</div>
                </div>
                <div>
                    <div class="meta-label">Device</div>
                    <div class="meta-value">{{ $log->device_type }} · {{ $log->browser }} · {{ $log->os }}</div>
                </div>
                <div>
                    <div class="meta-label">Login</div>
                    <div class="meta-value">{{ optional($log->login_at)->format('d M Y H:i:s') }}</div>
                </div>
                <div>
                    <div class="meta-label">Logout</div>
                    <div class="meta-value">{{ $log->logout_at ? \Carbon\Carbon::parse($log->logout_at)->format('d M Y H:i:s') : 'Still online / open' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-history"></i> Activity Trail</strong>
            <span class="sx-sys-muted small">{{ $log->activities->count() }} event(s)</span>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>When</th><th>Method</th><th>Action</th><th>URL</th></tr></thead>
                    <tbody>
                        @forelse($log->activities as $act)
                            <tr>
                                <td>{{ optional($act->created_at)->format('d M H:i:s') }}</td>
                                <td>{{ $act->method }}</td>
                                <td>{{ $act->friendly_description }}</td>
                                <td><small class="sx-sys-muted">{{ \Illuminate\Support\Str::limit($act->url, 80) }}</small></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center sx-sys-muted py-4">No activity recorded for this session.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
