@extends('layouts.admin_corp')
@section('title', 'User Sessions - ShuleXpert')
@section('page_title', __('admin.nav.user_sessions'))
@section('page_breadcrumb', __('admin.nav.system_settings'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    @if(session('success'))<div class="alert alert-success mb-3">{{ session('success') }}</div>@endif

    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-desktop text-primary-custom"></i> User Sessions</h2>
                <p class="section-hint">Active login sessions for this school. End a session to force re-login.</p>
            </div>
            <div class="sx-sys-btns">
                <form method="POST" action="{{ route('admin.system.sessions.logout_all') }}" onsubmit="return confirm('End all other active sessions for this school?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa fa-power-off"></i> End All Other Sessions</button>
                </form>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'sessions'])
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-filter"></i> Filter Sessions</strong>
        </div>
        <div class="sx-sys-panel-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Username or IP">
                </div>
                <div class="col-md-3">
                    <label class="form-label">User type</label>
                    <select name="user_type" class="form-select">
                        <option value="">All</option>
                        @foreach(['Admin','Teacher','Staff','Parent'] as $t)
                            <option value="{{ $t }}" @selected(request('user_type')===$t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="sx-sys-btns">
                        <button class="btn btn-primary-custom" type="submit"><i class="fa fa-search"></i> Filter</button>
                        <a href="{{ route('admin.system.sessions') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-users"></i> Active Sessions</strong>
            <span class="sx-sys-muted small">{{ $sessions->total() }} total</span>
        </div>
        <div class="sx-sys-panel-body no-pad">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Type / Role</th>
                            <th>IP</th>
                            <th>Device</th>
                            <th>Logged in</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $s)
                            <tr>
                                <td><strong>{{ $s->username }}</strong> <span class="sx-sys-badge online">Online</span></td>
                                <td>{{ $s->user_type }}{{ $s->role ? ' · '.$s->role : '' }}</td>
                                <td>{{ $s->ip_address }}</td>
                                <td><small>{{ $s->device_type }} · {{ $s->browser }} · {{ $s->os }}</small></td>
                                <td>
                                    {{ optional($s->login_at)->diffForHumans() }}
                                    <br><small class="sx-sys-muted">{{ optional($s->login_at)->format('d M Y H:i') }}</small>
                                </td>
                                <td class="text-end pe-3">
                                    <form method="POST" action="{{ route('admin.system.sessions.logout', $s->id) }}" onsubmit="return confirm('End this session?');">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" type="submit">End</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center sx-sys-muted py-4">No active sessions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sessions->hasPages())
                <div class="p-3">{{ $sessions->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
