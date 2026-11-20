@php
    $sysNav = $sysNav ?? '';
@endphp
<div class="sx-sys-nav">
    <a href="{{ route('admin.system.settings') }}" class="{{ $sysNav === 'settings' ? 'active' : '' }}"><i class="fa fa-cog"></i> System Setting</a>
    <a href="{{ route('admin.system.logs') }}" class="{{ $sysNav === 'logs' ? 'active' : '' }}"><i class="fa fa-list-alt"></i> Logs</a>
    <a href="{{ route('admin.system.sessions') }}" class="{{ $sysNav === 'sessions' ? 'active' : '' }}"><i class="fa fa-desktop"></i> User Sessions</a>
    <a href="{{ route('admin.system.otp') }}" class="{{ $sysNav === 'otp' ? 'active' : '' }}"><i class="fa fa-key"></i> OTP</a>
    <a href="{{ route('admin.system.tickets') }}" class="{{ $sysNav === 'tickets' ? 'active' : '' }}"><i class="fa fa-life-ring"></i> Support Tickets</a>
    <a href="{{ route('admin.system.security') }}" class="{{ $sysNav === 'security' ? 'active' : '' }}"><i class="fa fa-shield"></i> Security</a>
</div>
