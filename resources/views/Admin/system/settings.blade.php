@extends('layouts.admin_corp')
@section('title', 'System Settings - ShuleXpert')
@section('page_title', __('admin.nav.system_setting'))
@section('page_breadcrumb', __('admin.nav.system_settings'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-3">{{ $errors->first() }}</div>
    @endif

    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-cog text-primary-custom"></i> System Setting</h2>
                <p class="section-hint">School feature switches, session preferences and admin notifications.</p>
            </div>
            <div class="sx-sys-btns">
                <a href="{{ route('admin.system.security') }}" class="btn btn-secondary btn-sm"><i class="fa fa-shield"></i> Security Overview</a>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'settings'])
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="sx-sys-stat">
                <div class="label">Active Sessions</div>
                <div class="value">{{ $stats['active_sessions'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sx-sys-stat">
                <div class="label">Logins Today</div>
                <div class="value">{{ $stats['logins_today'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sx-sys-stat">
                <div class="label">Failed Logins Today</div>
                <div class="value">{{ $stats['failed_logins_today'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sx-sys-stat">
                <div class="label">Open Tickets</div>
                <div class="value">{{ $stats['open_tickets'] }}</div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.system.settings.update') }}">
        @csrf

        <div class="sx-sys-panel">
            <div class="sx-sys-panel-head">
                <strong><i class="fa fa-toggle-on"></i> School Feature Switches</strong>
            </div>
            <div class="sx-sys-panel-body">
                <div class="sx-sys-switch-row">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="student_portal_enabled" name="student_portal_enabled" value="1" {{ $school->student_portal_enabled ? 'checked' : '' }}>
                        <label class="form-check-label" for="student_portal_enabled"><strong>Learning Portal (Student E-Learning)</strong></label>
                    </div>
                    <div class="sx-sys-muted small mt-1">Enable notes, books, quizzes and Math Space for students.</div>
                </div>
                <div class="sx-sys-switch-row">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="fingerprint_enabled" name="fingerprint_enabled" value="1" {{ !empty($school->fingerprint_enabled) ? 'checked' : '' }}>
                        <label class="form-check-label" for="fingerprint_enabled"><strong>Fingerprint Attendance</strong></label>
                    </div>
                    <div class="sx-sys-muted small mt-1">Show fingerprint column and device registration actions on Students List when this school uses biometric devices.</div>
                </div>
                <div class="sx-sys-switch-row">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="two_factor_enabled" name="two_factor_enabled" value="1" {{ $school->two_factor_enabled ? 'checked' : '' }}>
                        <label class="form-check-label" for="two_factor_enabled"><strong>Two-Factor Authentication (OTP)</strong></label>
                    </div>
                    <div class="sx-sys-muted small mt-1">Require OTP verification during login for school users.</div>
                </div>
                <div class="sx-sys-switch-row">
                    <span class="sx-sys-muted small">SMS enabled:</span>
                    <strong class="ms-1">{{ $school->isSmsEnabled() ? 'Yes' : 'No' }}</strong>
                    <span class="sx-sys-muted small ms-2">(managed with platform / school SMS settings)</span>
                </div>
            </div>
        </div>

        <div class="sx-sys-panel">
            <div class="sx-sys-panel-head">
                <strong><i class="fa fa-lock"></i> Security &amp; Session Preferences</strong>
            </div>
            <div class="sx-sys-panel-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="session_idle_minutes">Session idle guide (minutes)</label>
                        <input type="number" min="15" max="1440" class="form-control" id="session_idle_minutes" name="session_idle_minutes" value="{{ old('session_idle_minutes', $prefs['session_idle_minutes']) }}">
                        <div class="sx-sys-muted small mt-1">Used as a school preference reference for session reviews.</div>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="require_strong_password" name="require_strong_password" value="1" {{ $prefs['require_strong_password'] ? 'checked' : '' }}>
                            <label class="form-check-label" for="require_strong_password"><strong>Encourage strong passwords</strong></label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sx-sys-panel">
            <div class="sx-sys-panel-head">
                <strong><i class="fa fa-bell"></i> Admin Notifications</strong>
            </div>
            <div class="sx-sys-panel-body">
                <div class="sx-sys-switch-row">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="notify_new_tickets" name="notify_new_tickets" value="1" {{ $prefs['notify_new_tickets'] ? 'checked' : '' }}>
                        <label class="form-check-label" for="notify_new_tickets"><strong>Highlight new support tickets</strong></label>
                    </div>
                </div>
                <div class="sx-sys-switch-row">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="notify_failed_logins" name="notify_failed_logins" value="1" {{ $prefs['notify_failed_logins'] ? 'checked' : '' }}>
                        <label class="form-check-label" for="notify_failed_logins"><strong>Track unusual / failed login attention</strong></label>
                    </div>
                    <div class="sx-sys-muted small mt-1">
                        When enabled, wrong-password attempts for this school are saved and shown under
                        <a href="{{ route('admin.system.security') }}">Security Overview</a>
                        and
                        <a href="{{ route('admin.system.logs') }}">System Logs</a>.
                    </div>
                </div>
            </div>
        </div>

        <div class="sx-sys-btns mb-2">
            <button type="submit" class="btn btn-primary-custom"><i class="fa fa-save"></i> Save Settings</button>
            <a href="{{ route('admin.system.security') }}" class="btn btn-secondary">Security Overview</a>
        </div>
    </form>
</div>
@endsection
