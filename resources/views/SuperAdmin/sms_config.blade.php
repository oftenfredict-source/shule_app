@extends('includes.superadmin_nav')

@section('page_title', __('superadmin.pages.sms_config'))
@section('page_breadcrumb', __('superadmin.pages.sms_config'))

@section('page_actions')
    <a href="{{ route('superAdminDashboard') }}" class="btn btn-primary waves-effect waves-light">
        <i class="fi fi-rr-apps me-1"></i> {{ __('superadmin.sms_config.dashboard') }}
    </a>
@endsection

@section('content')
<style>
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms p,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms span:not(.badge):not(.sx-badge),
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms small,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms strong,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms label,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms td,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sms th {
        color: #111 !important;
    }
    .sx-sms .sx-stat {
        background: #fff;
        border: 1px solid #e6e6e6;
        border-top: 4px solid #940000;
        border-radius: 0;
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
        padding: 1rem 1.1rem;
        height: 100%;
    }
    .sx-sms .sx-stat .l {
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #666 !important;
        margin-bottom: .35rem;
    }
    .sx-sms .sx-stat .v {
        font-size: 1.7rem;
        font-weight: 800;
        line-height: 1.1;
        color: #111 !important;
    }
    .sx-sms .sx-card {
        background: #fff;
        border: 1px solid #e6e6e6;
        border-top: 4px solid #940000;
        border-radius: 0;
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
    }
    .sx-sms .sx-card-head {
        display: flex;
        flex-wrap: wrap;
        gap: .75rem;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid #eee;
    }
    .sx-sms .sx-card-title {
        margin: 0;
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #940000 !important;
    }
    .sx-sms .form-label {
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #555 !important;
        margin-bottom: .3rem;
    }
    .sx-sms .form-control,
    .sx-sms .form-select,
    .sx-sms .btn { border-radius: 0 !important; }
    .sx-sms .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        font-weight: 700;
    }
    .sx-sms .btn-primary:hover { background: #7a0000 !important; border-color: #7a0000 !important; }
    .sx-sms .table { margin: 0; }
    .sx-sms .table thead th {
        background: #fff5f5 !important;
        color: #940000 !important;
        font-weight: 800;
        font-size: .72rem;
        letter-spacing: .04em;
        text-transform: uppercase;
        border-color: #f0e0e0 !important;
        white-space: nowrap;
    }
    .sx-sms .sx-badge {
        display: inline-flex;
        align-items: center;
        padding: .2rem .45rem;
        font-size: .68rem;
        font-weight: 800;
        border: 1px solid transparent;
    }
    .sx-sms .sx-badge.is-on { background: #e8f7ec; color: #145c2a !important; border-color: #b7e0c2; }
    .sx-sms .sx-badge.is-off { background: #f4f4f4; color: #555 !important; border-color: #ddd; }
    .sx-sms .sx-badge.is-live { background: #eef2ff; color: #3b4cc0 !important; border-color: #c9d0ff; }
    .sx-sms .sx-badge.is-demo { background: #fff7e8; color: #8a5a00 !important; border-color: #f0d9a8; }
    .sx-sms .sx-bar {
        height: 8px;
        background: #f0f0f0;
        border: 1px solid #e6e6e6;
        overflow: hidden;
        min-width: 90px;
    }
    .sx-sms .sx-bar > span {
        display: block;
        height: 100%;
        background: #940000;
    }
    .sx-sms .sx-bar.is-warn > span { background: #c97a00; }
    .sx-sms .sx-bar.is-danger > span { background: #b3001b; }
    .sx-sms .modal-content {
        border: 0;
        border-radius: 0;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(40,0,0,.28);
    }
    .sx-sms .sx-modal-hero {
        position: relative;
        background:
            linear-gradient(135deg, rgba(148,0,0,.92), rgba(70,0,0,.96)),
            repeating-linear-gradient(45deg, rgba(255,255,255,.04) 0 8px, transparent 8px 16px);
        color: #fff !important;
        border: 0;
        padding: 1.35rem 1.35rem 1.2rem;
        overflow: hidden;
    }
    .sx-sms .sx-modal-hero::after {
        content: "";
        position: absolute;
        right: -40px;
        top: -40px;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,.18), transparent 70%);
        pointer-events: none;
    }
    .sx-sms .sx-modal-hero .btn-close {
        position: absolute;
        top: .9rem;
        right: .9rem;
        z-index: 2;
        filter: invert(1) grayscale(100%);
        opacity: .85;
    }
    .sx-sms .sx-modal-hero-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        z-index: 1;
        padding-right: 2rem;
    }
    .sx-sms .sx-modal-avatar {
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        display: grid;
        place-items: center;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.28);
        color: #fff !important;
        font-weight: 800;
        font-size: 1.05rem;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    .sx-sms .sx-modal-kicker {
        margin: 0 0 .2rem;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: rgba(255,255,255,.72) !important;
    }
    .sx-sms .sx-modal-title {
        margin: 0;
        color: #fff !important;
        font-weight: 800;
        font-size: 1.15rem;
        line-height: 1.25;
    }
    .sx-sms .sx-modal-sub {
        margin: .25rem 0 0;
        color: rgba(255,255,255,.78) !important;
        font-size: .82rem;
    }
    .sx-sms .sx-modal-body { padding: 1.25rem 1.35rem; background: #faf8f7; }
    .sx-sms .sx-modal-footer {
        background: #fff;
        border-top: 1px solid #eee;
        padding: .9rem 1.35rem;
    }
    .sx-sms .sx-panel {
        background: #fff;
        border: 1px solid #ebe4e2;
        border-left: 3px solid #940000;
        padding: 1rem 1.05rem;
        margin-bottom: .9rem;
    }
    .sx-sms .sx-panel:last-child { margin-bottom: 0; }
    .sx-sms .sx-panel-title {
        margin: 0 0 .75rem;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #940000 !important;
    }
    .sx-sms .sx-toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .7rem .8rem;
        background: #fffaf9;
        border: 1px solid #f0e4e2;
        margin-bottom: .65rem;
    }
    .sx-sms .sx-toggle-row:last-child { margin-bottom: 0; }
    .sx-sms .sx-toggle-row .form-check-label {
        margin: 0;
        font-weight: 700;
        color: #222 !important;
    }
    .sx-sms .sx-toggle-row .form-check-input {
        width: 2.4em;
        height: 1.25em;
        margin: 0;
        cursor: pointer;
    }
    .sx-sms .sx-toggle-row .form-check-input:checked {
        background-color: #940000;
        border-color: #940000;
    }
    .sx-sms .sx-metric-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .75rem;
        margin-bottom: 1rem;
    }
    @media (max-width: 575.98px) {
        .sx-sms .sx-metric-grid { grid-template-columns: 1fr; }
    }
    .sx-sms .sx-metric {
        background: #fff;
        border: 1px solid #ebe4e2;
        padding: .95rem 1rem;
        position: relative;
        overflow: hidden;
        min-height: 96px;
    }
    .sx-sms .sx-metric::before {
        content: "";
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 3px;
        background: #940000;
    }
    .sx-sms .sx-metric.is-used::before { background: #c97a00; }
    .sx-sms .sx-metric.is-left::before { background: #1f7a3f; }
    .sx-sms .sx-metric .ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        background: #fff5f5;
        color: #940000 !important;
        margin-bottom: .55rem;
        font-size: .95rem;
    }
    .sx-sms .sx-metric.is-used .ico { background: #fff8eb; color: #a66a00 !important; }
    .sx-sms .sx-metric.is-left .ico { background: #eef8f1; color: #1f7a3f !important; }
    .sx-sms .sx-metric .l {
        font-size: .65rem;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
        color: #777 !important;
        margin-bottom: .2rem;
    }
    .sx-sms .sx-metric .v {
        font-size: 1.35rem;
        font-weight: 800;
        color: #111 !important;
        line-height: 1.1;
    }
    .sx-sms .sx-usage-wrap {
        background: #fff;
        border: 1px solid #ebe4e2;
        padding: 1rem 1.05rem 1.1rem;
        margin-bottom: 1rem;
    }
    .sx-sms .sx-usage-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: .75rem;
        margin-bottom: .55rem;
    }
    .sx-sms .sx-usage-top .l {
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #940000 !important;
        margin: 0;
    }
    .sx-sms .sx-usage-top .pct {
        font-size: .95rem;
        font-weight: 800;
        color: #111 !important;
    }
    .sx-sms .sx-usage-track {
        height: 10px;
        background: #f1eceb;
        border: 1px solid #e7dfdd;
        overflow: hidden;
    }
    .sx-sms .sx-usage-track > span {
        display: block;
        height: 100%;
        background: linear-gradient(90deg, #940000, #c43a3a);
        transition: width .45s ease;
    }
    .sx-sms .sx-usage-track.is-warn > span { background: linear-gradient(90deg, #c97a00, #e0a83a); }
    .sx-sms .sx-usage-track.is-danger > span { background: linear-gradient(90deg, #9b0018, #d62839); }
    .sx-sms .sx-hist-table-wrap {
        background: #fff;
        border: 1px solid #ebe4e2;
        overflow: hidden;
    }
    .sx-sms .sx-hist-table { margin: 0; }
    .sx-sms .sx-hist-table thead th {
        background: #fff5f5 !important;
        color: #940000 !important;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
        border-color: #f0e0e0 !important;
        padding: .7rem .85rem;
    }
    .sx-sms .sx-hist-table tbody td {
        padding: .65rem .85rem;
        border-color: #f2eceb !important;
        vertical-align: middle;
    }
    .sx-sms .sx-hist-table tbody tr:hover { background: #fffaf9; }
    .sx-sms .sx-month-chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-weight: 700;
    }
    .sx-sms .sx-month-dot {
        width: 8px;
        height: 8px;
        background: #940000;
        flex: 0 0 8px;
    }
    .sx-sms .sx-sent-pill {
        display: inline-flex;
        min-width: 2.4rem;
        justify-content: center;
        padding: .15rem .45rem;
        background: #fff5f5;
        border: 1px solid #f0d7d7;
        color: #940000 !important;
        font-weight: 800;
        font-size: .85rem;
    }
    .sx-sms .sx-fail-muted { color: #888 !important; font-weight: 600; }
    .sx-sms .sx-hist-empty {
        text-align: center;
        padding: 2.2rem 1rem;
        color: #777 !important;
    }
    .sx-sms .sx-hist-loading {
        display: grid;
        place-items: center;
        gap: .65rem;
        padding: 2.5rem 1rem;
        color: #666 !important;
    }
    .sx-sms .sx-spin {
        width: 28px;
        height: 28px;
        border: 3px solid #f0d7d7;
        border-top-color: #940000;
        border-radius: 50%;
        animation: sxSmsSpin .7s linear infinite;
    }
    @keyframes sxSmsSpin { to { transform: rotate(360deg); } }
    .sx-sms .form-control:focus {
        border-color: #940000;
        box-shadow: 0 0 0 .2rem rgba(148,0,0,.12);
    }
</style>

<div class="sx-sms">
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-4 col-xl">
            <div class="sx-stat">
                <div class="l">{{ __('superadmin.sms_config.stat_schools') }}</div>
                <div class="v">{{ number_format($totals['schools']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="sx-stat">
                <div class="l">{{ __('superadmin.sms_config.stat_sms_on') }}</div>
                <div class="v">{{ number_format($totals['sms_on']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="sx-stat">
                <div class="l">{{ __('superadmin.sms_config.stat_with_quota') }}</div>
                <div class="v">{{ number_format($totals['with_quota']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="sx-stat">
                <div class="l">{{ __('superadmin.sms_config.stat_sent_month') }}</div>
                <div class="v">{{ number_format($totals['sent_month']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="sx-stat">
                <div class="l">{{ __('superadmin.sms_config.stat_sent_year') }} ({{ $year }})</div>
                <div class="v">{{ number_format($totals['sent_year']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="sx-stat">
                <div class="l">{{ __('superadmin.sms_config.stat_near_limit') }}</div>
                <div class="v">{{ number_format($totals['near_limit']) }}</div>
            </div>
        </div>
    </div>

    <div class="sx-card">
        <div class="sx-card-head">
            <h5 class="sx-card-title">{{ __('superadmin.sms_config.schools_title') }} · {{ $monthLabel }} · {{ __('superadmin.sms_config.year_quota_hint', ['year' => $year]) }}</h5>
            <form method="get" action="{{ route('superadmin.sms_config') }}" class="d-flex flex-wrap gap-2 align-items-end">
                <div>
                    <label class="form-label" for="month">{{ __('superadmin.sms_config.month') }}</label>
                    <select name="month" id="month" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach($monthOptions as $opt)
                            <option value="{{ $opt['value'] }}" @selected($opt['value'] === $month)>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="sxSmsSearch">{{ __('superadmin.sms_config.search') }}</label>
                    <input type="text" id="sxSmsSearch" class="form-control form-control-sm" placeholder="{{ __('superadmin.sms_config.search_ph') }}">
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="sxSmsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('superadmin.sms_config.col_school') }}</th>
                        <th>{{ __('superadmin.sms_config.col_env') }}</th>
                        <th>{{ __('superadmin.sms_config.col_sms') }}</th>
                        <th>{{ __('superadmin.sms_config.col_sender') }}</th>
                        <th>{{ __('superadmin.sms_config.col_quota') }}</th>
                        <th>{{ __('superadmin.sms_config.col_sent_month') }}</th>
                        <th>{{ __('superadmin.sms_config.col_sent_year') }}</th>
                        <th>{{ __('superadmin.sms_config.col_remaining') }}</th>
                        <th>{{ __('superadmin.sms_config.col_usage') }}</th>
                        <th>{{ __('superadmin.sms_config.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $row)
                        <tr data-search="{{ strtolower($row['school_name'] . ' ' . ($row['registration_number'] ?? '') . ' ' . ($row['senderID'] ?? '')) }}">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <strong>{{ $row['school_name'] }}</strong>
                                @if($row['registration_number'])
                                    <div class="small text-muted">{{ $row['registration_number'] }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="sx-badge {{ strtolower($row['environment']) === 'live' ? 'is-live' : 'is-demo' }}">{{ $row['environment'] }}</span>
                            </td>
                            <td>
                                <span class="sx-badge {{ $row['sms_enabled'] ? 'is-on' : 'is-off' }}">
                                    {{ $row['sms_enabled'] ? __('superadmin.sms_config.on') : __('superadmin.sms_config.off') }}
                                </span>
                            </td>
                            <td>{{ $row['senderID'] ?: '—' }}</td>
                            <td>
                                @if($row['sms_yearly_quota'] === null)
                                    <span class="sx-badge is-on">{{ __('superadmin.sms_config.unlimited') }}</span>
                                @else
                                    {{ number_format($row['sms_yearly_quota']) }}
                                    <div class="small text-muted">/ {{ $row['year'] }}</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ number_format($row['sent_month']) }}</strong>
                                @if($row['failed_month'] > 0)
                                    <div class="small text-muted">{{ __('superadmin.sms_config.failed') }}: {{ number_format($row['failed_month']) }}</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ number_format($row['sent_year']) }}</strong>
                                @if($row['sms_yearly_quota'] !== null)
                                    <div class="small text-muted">{{ __('superadmin.sms_config.of_quota', ['quota' => number_format($row['sms_yearly_quota'])]) }}</div>
                                @endif
                            </td>
                            <td>
                                @if($row['remaining'] === null)
                                    ∞
                                @else
                                    {{ number_format($row['remaining']) }}
                                @endif
                            </td>
                            <td>
                                @if($row['usage_pct'] === null)
                                    <span class="small text-muted">—</span>
                                @else
                                    @php
                                        $barClass = $row['usage_pct'] >= 90 ? 'is-danger' : ($row['usage_pct'] >= 80 ? 'is-warn' : '');
                                    @endphp
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="sx-bar {{ $barClass }}" title="{{ $row['usage_pct'] }}%">
                                            <span style="width: {{ $row['usage_pct'] }}%;"></span>
                                        </div>
                                        <span class="small fw-bold">{{ $row['usage_pct'] }}%</span>
                                    </div>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-sm btn-primary sx-edit-btn"
                                    data-id="{{ $row['schoolID'] }}"
                                    data-name="{{ e($row['school_name']) }}"
                                    data-sender="{{ e($row['senderID'] ?? '') }}"
                                    data-enabled="{{ $row['sms_enabled'] ? 1 : 0 }}"
                                    data-quota="{{ $row['sms_yearly_quota'] === null ? '' : $row['sms_yearly_quota'] }}">
                                    <i class="fi fi-rr-edit"></i> {{ __('superadmin.sms_config.edit') }}
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary sx-history-btn"
                                    data-id="{{ $row['schoolID'] }}"
                                    data-name="{{ e($row['school_name']) }}"
                                    data-year="{{ $row['year'] }}">
                                    <i class="fi fi-rr-chart-histogram"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">{{ __('superadmin.sms_config.no_schools') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Edit modal --}}
<div class="modal fade sx-sms" id="sxSmsEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="sx-modal-hero">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="sx-modal-hero-row">
                    <div class="sx-modal-avatar" id="sxSmsEditAvatar">SX</div>
                    <div>
                        <p class="sx-modal-kicker">{{ __('superadmin.sms_config.edit_title') }}</p>
                        <h5 class="sx-modal-title" id="sxSmsEditTitle">—</h5>
                        <p class="sx-modal-sub">{{ __('superadmin.sms_config.yearly_quota_hint') }}</p>
                    </div>
                </div>
            </div>
            <form id="sxSmsEditForm">
                <div class="modal-body sx-modal-body">
                    <input type="hidden" name="schoolID" id="sxSmsSchoolID">
                    <div class="sx-panel">
                        <h6 class="sx-panel-title">{{ __('superadmin.sms_config.col_sender') }}</h6>
                        <input type="text" class="form-control" id="sxSmsSender" name="senderID" maxlength="11" pattern="[A-Za-z0-9]*" placeholder="e.g. ShuleXpert">
                        <div class="form-text">{{ __('superadmin.sms_config.sender_hint') }}</div>
                    </div>
                    <div class="sx-panel">
                        <h6 class="sx-panel-title">{{ __('superadmin.sms_config.col_sms') }}</h6>
                        <div class="sx-toggle-row">
                            <label class="form-check-label" for="sxSmsEnabled">{{ __('superadmin.sms_config.enable_sms') }}</label>
                            <input class="form-check-input" type="checkbox" role="switch" id="sxSmsEnabled" name="sms_enabled" value="1">
                        </div>
                        <div class="sx-toggle-row">
                            <label class="form-check-label" for="sxSmsUnlimited">{{ __('superadmin.sms_config.unlimited') }}</label>
                            <input class="form-check-input" type="checkbox" role="switch" id="sxSmsUnlimited" name="unlimited" value="1">
                        </div>
                    </div>
                    <div class="sx-panel" id="sxSmsQuotaWrap">
                        <h6 class="sx-panel-title">{{ __('superadmin.sms_config.yearly_quota') }}</h6>
                        <input type="number" class="form-control" id="sxSmsQuota" name="sms_yearly_quota" min="0" max="5000000" step="1" placeholder="e.g. 5000">
                        <div class="form-text">{{ __('superadmin.sms_config.yearly_quota_hint') }}</div>
                    </div>
                </div>
                <div class="modal-footer sx-modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('superadmin.sms_config.cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4" id="sxSmsSaveBtn">
                        <i class="fi fi-rr-disk me-1"></i> {{ __('superadmin.sms_config.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- History / statistics modal --}}
<div class="modal fade sx-sms" id="sxSmsHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="sx-modal-hero">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="sx-modal-hero-row">
                    <div class="sx-modal-avatar" id="sxSmsHistoryAvatar"><i class="fi fi-rr-chart-histogram"></i></div>
                    <div>
                        <p class="sx-modal-kicker">{{ __('superadmin.sms_config.history_title') }}</p>
                        <h5 class="sx-modal-title" id="sxSmsHistoryTitle">—</h5>
                        <p class="sx-modal-sub" id="sxSmsHistorySub">{{ __('superadmin.sms_config.loading') }}</p>
                    </div>
                </div>
            </div>
            <div class="modal-body sx-modal-body">
                <div id="sxSmsHistoryBody">
                    <div class="sx-hist-loading">
                        <div class="sx-spin"></div>
                        <div>{{ __('superadmin.sms_config.loading') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const saveUrl = @json(route('superadmin.sms_config.save'));
    const historyUrlTpl = @json(url('super-admin/sms-config'));
    const i18n = {
        loading: @json(__('superadmin.sms_config.loading')),
        unlimited: @json(__('superadmin.sms_config.unlimited')),
        failed: @json(__('superadmin.sms_config.failed')),
        colQuota: @json(__('superadmin.sms_config.col_quota')),
        colSentYear: @json(__('superadmin.sms_config.col_sent_year')),
        colRemaining: @json(__('superadmin.sms_config.col_remaining')),
        colUsage: @json(__('superadmin.sms_config.col_usage')),
        month: @json(__('superadmin.sms_config.month')),
        colSentMonth: @json(__('superadmin.sms_config.col_sent_month')),
        historyTitle: @json(__('superadmin.sms_config.history_title')),
        yearQuotaHint: @json(__('superadmin.sms_config.year_quota_hint', ['year' => ':year'])),
    };

    function showModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(el).show();
        else if (window.jQuery) jQuery(el).modal('show');
    }

    function initials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return 'SX';
        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
        return (parts[0][0] + parts[1][0]).toUpperCase();
    }

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, function (c) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
        });
    }

    document.getElementById('sxSmsSearch')?.addEventListener('keyup', function () {
        const q = (this.value || '').toLowerCase().trim();
        document.querySelectorAll('#sxSmsTable tbody tr[data-search]').forEach(function (tr) {
            tr.style.display = !q || (tr.getAttribute('data-search') || '').indexOf(q) !== -1 ? '' : 'none';
        });
    });

    function syncQuotaUi() {
        const unlimited = document.getElementById('sxSmsUnlimited').checked;
        const wrap = document.getElementById('sxSmsQuotaWrap');
        wrap.style.opacity = unlimited ? '0.45' : '1';
        wrap.style.pointerEvents = unlimited ? 'none' : '';
        document.getElementById('sxSmsQuota').disabled = unlimited;
    }
    document.getElementById('sxSmsUnlimited')?.addEventListener('change', syncQuotaUi);

    document.querySelectorAll('.sx-edit-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('sxSmsSchoolID').value = btn.dataset.id;
            document.getElementById('sxSmsEditTitle').textContent = btn.dataset.name;
            document.getElementById('sxSmsEditAvatar').textContent = initials(btn.dataset.name);
            document.getElementById('sxSmsSender').value = btn.dataset.sender || '';
            document.getElementById('sxSmsEnabled').checked = btn.dataset.enabled === '1';
            const quota = btn.dataset.quota;
            const unlimited = quota === '' || quota === null || typeof quota === 'undefined';
            document.getElementById('sxSmsUnlimited').checked = unlimited;
            document.getElementById('sxSmsQuota').value = unlimited ? '' : quota;
            syncQuotaUi();
            showModal('sxSmsEditModal');
        });
    });

    document.getElementById('sxSmsEditForm')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const btn = document.getElementById('sxSmsSaveBtn');
        btn.disabled = true;
        const payload = {
            schoolID: document.getElementById('sxSmsSchoolID').value,
            senderID: document.getElementById('sxSmsSender').value,
            sms_enabled: document.getElementById('sxSmsEnabled').checked ? 1 : 0,
            unlimited: document.getElementById('sxSmsUnlimited').checked ? 1 : 0,
            sms_yearly_quota: document.getElementById('sxSmsQuota').value,
        };
        fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify(payload),
        }).then(r => r.json()).then(function (res) {
            btn.disabled = false;
            if (!res.success) {
                Swal.fire('Error', res.message || 'Failed', 'error');
                return;
            }
            Swal.fire({ icon: 'success', title: 'Saved', text: res.message || 'OK', timer: 1400, showConfirmButton: false })
                .then(function () { window.location.reload(); });
        }).catch(function () {
            btn.disabled = false;
            Swal.fire('Error', 'Network error', 'error');
        });
    });

    function renderHistory(res) {
        const quotaLabel = res.quota === null ? i18n.unlimited : Number(res.quota).toLocaleString();
        const remLabel = res.remaining === null ? '∞' : Number(res.remaining).toLocaleString();
        const used = Number(res.sent_year || 0);
        let pct = null;
        let barClass = '';
        if (res.quota !== null && Number(res.quota) > 0) {
            pct = Math.min(100, Math.round((used / Number(res.quota)) * 1000) / 10);
            if (pct >= 90) barClass = 'is-danger';
            else if (pct >= 80) barClass = 'is-warn';
        }

        let html = '<div class="sx-metric-grid">' +
            '<div class="sx-metric"><div class="ico"><i class="fi fi-rr-layers"></i></div><div class="l">' + esc(i18n.colQuota) + '</div><div class="v">' + esc(quotaLabel) + '</div></div>' +
            '<div class="sx-metric is-used"><div class="ico"><i class="fi fi-rr-paper-plane"></i></div><div class="l">' + esc(i18n.colSentYear) + '</div><div class="v">' + used.toLocaleString() + '</div></div>' +
            '<div class="sx-metric is-left"><div class="ico"><i class="fi fi-rr-checkbox"></i></div><div class="l">' + esc(i18n.colRemaining) + '</div><div class="v">' + esc(remLabel) + '</div></div>' +
            '</div>';

        if (pct !== null) {
            html += '<div class="sx-usage-wrap"><div class="sx-usage-top"><p class="l">' + esc(i18n.colUsage) + '</p><div class="pct">' + pct + '%</div></div>' +
                '<div class="sx-usage-track ' + barClass + '"><span style="width:' + pct + '%"></span></div></div>';
        }

        html += '<div class="sx-hist-table-wrap"><table class="table sx-hist-table align-middle"><thead><tr>' +
            '<th>' + esc(i18n.month) + '</th><th>' + esc(i18n.colSentMonth) + '</th><th>' + esc(i18n.failed) + '</th>' +
            '</tr></thead><tbody>';

        const rows = res.history || [];
        if (!rows.length) {
            html += '<tr><td colspan="3"><div class="sx-hist-empty">' + esc(i18n.loading) + '</div></td></tr>';
        } else {
            rows.forEach(function (h) {
                html += '<tr>' +
                    '<td><span class="sx-month-chip"><span class="sx-month-dot"></span>' + esc(h.label) + '</span></td>' +
                    '<td><span class="sx-sent-pill">' + Number(h.sent || 0).toLocaleString() + '</span></td>' +
                    '<td><span class="sx-fail-muted">' + Number(h.failed || 0).toLocaleString() + '</span></td>' +
                    '</tr>';
            });
        }
        html += '</tbody></table></div>';
        return html;
    }

    document.querySelectorAll('.sx-history-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const year = btn.dataset.year || new Date().getFullYear();
            document.getElementById('sxSmsHistoryTitle').textContent = btn.dataset.name;
            document.getElementById('sxSmsHistorySub').textContent = String(i18n.yearQuotaHint).replace(':year', year);
            document.getElementById('sxSmsHistoryAvatar').innerHTML = '<i class="fi fi-rr-chart-histogram"></i>';
            document.getElementById('sxSmsHistoryBody').innerHTML =
                '<div class="sx-hist-loading"><div class="sx-spin"></div><div>' + esc(i18n.loading) + '</div></div>';
            showModal('sxSmsHistoryModal');
            fetch(historyUrlTpl + '/' + btn.dataset.id + '/history?year=' + encodeURIComponent(year), { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(function (res) {
                    if (!res.success) {
                        document.getElementById('sxSmsHistoryBody').innerHTML = '<div class="alert alert-danger mb-0">' + esc(res.message || 'Failed') + '</div>';
                        return;
                    }
                    document.getElementById('sxSmsHistoryBody').innerHTML = renderHistory(res);
                })
                .catch(function () {
                    document.getElementById('sxSmsHistoryBody').innerHTML = '<div class="alert alert-danger mb-0">Network error</div>';
                });
        });
    });
})();
</script>
@endpush
