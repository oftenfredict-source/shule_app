@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', __('admin.nav.hostel_report') . ' - ShuleXpert')
@section('page_title', __('admin.nav.hostel_report'))
@section('page_breadcrumb', __('admin.nav.hostel'))

@section('content')
<style>
    .sx-sick-page { color: #111; }
    .sx-sick-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
    .sx-sick-toolbar h2 {
        margin: 0 0 4px;
        font-size: 1.2rem;
        font-weight: 800;
        color: #111;
    }
    .sx-sick-toolbar p {
        margin: 0;
        color: #555;
        font-size: .9rem;
    }
    .sx-sick-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .sx-sick-filters a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border: 1px solid #e8d3d3;
        background: #fff;
        color: #333;
        text-decoration: none;
        font-size: .85rem;
        font-weight: 600;
    }
    .sx-sick-filters a.active {
        background: #940000;
        border-color: #940000;
        color: #fff;
    }
    .sx-sick-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 1rem;
    }
    @media (max-width: 900px) {
        .sx-sick-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    .sx-sick-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 3px solid #940000;
        padding: 12px 14px;
    }
    .sx-sick-stat.warn { border-top-color: #d97706; }
    .sx-sick-stat.danger { border-top-color: #b91c1c; }
    .sx-sick-stat.ok { border-top-color: #2e7d32; }
    .sx-sick-stat .label { font-size: .75rem; color: #666; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .sx-sick-stat .value { font-size: 1.5rem; font-weight: 800; color: #111; line-height: 1.2; margin-top: 4px; }
    .sx-sick-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        margin-bottom: 1rem;
    }
    .sx-sick-card-head {
        padding: 12px 16px;
        border-bottom: 1px solid #f0e4e4;
        font-weight: 800;
        color: #111;
        display: flex;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }
    .sx-sick-card-body { padding: 12px 16px; }
    .sx-sick-item {
        border: 1px solid #eee;
        border-left: 5px solid #940000;
        padding: 12px 14px;
        margin-bottom: 12px;
        background: #fafafa;
    }
    .sx-sick-item.sev-mild { border-left-color: #2e7d32; }
    .sx-sick-item.sev-moderate { border-left-color: #d97706; }
    .sx-sick-item.sev-severe { border-left-color: #b91c1c; }
    .sx-sick-item:last-child { margin-bottom: 0; }
    .sx-sick-top {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
    }
    .sx-sick-who { display: flex; gap: 12px; align-items: center; min-width: 0; }
    .sx-sick-avatar {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        overflow: hidden;
        background: #940000;
        color: #fff;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .sx-sick-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .sx-sick-name { font-weight: 800; color: #111; }
    .sx-sick-meta { font-size: .82rem; color: #666; }
    .sx-sick-badges { display: flex; flex-wrap: wrap; gap: 6px; }
    .sx-sick-badge {
        display: inline-block;
        padding: 3px 8px;
        font-size: .72rem;
        font-weight: 700;
        border: 1px solid #ddd;
        background: #fff;
        color: #333;
        text-transform: uppercase;
        letter-spacing: .03em;
    }
    .sx-sick-badge.sev-mild { background: #e8f5e9; border-color: #a5d6a7; color: #1b5e20; }
    .sx-sick-badge.sev-moderate { background: #fff8e1; border-color: #ffe082; color: #e65100; }
    .sx-sick-badge.sev-severe { background: #ffebee; border-color: #ef9a9a; color: #b71c1c; }
    .sx-sick-badge.st-Sick { background: #fff3e0; border-color: #ffcc80; color: #e65100; }
    .sx-sick-badge.st-Hospital { background: #e3f2fd; border-color: #90caf9; color: #0d47a1; }
    .sx-sick-badge.st-Recovered { background: #e8f5e9; border-color: #a5d6a7; color: #1b5e20; }
    .sx-sick-body { margin-top: 8px; font-size: .88rem; color: #222; }
    .sx-sick-body strong { color: #111; }
    .sx-sick-empty {
        text-align: center;
        padding: 28px 12px;
        color: #666;
    }
    .sx-sick-empty strong { display: block; color: #111; margin-bottom: 4px; }
</style>

<div class="sx-sick-page">
    <div class="sx-sick-toolbar">
        <div>
            <h2><i class="fa fa-clipboard" style="color:#940000;"></i> {{ __('admin.nav.hostel_report') }}</h2>
            <p>All reports from matron / patron: roll call (present / absent / permission) and sick students.</p>
        </div>
        <div class="sx-sick-filters">
            <a href="{{ route('admin.hostel.reports', ['status' => 'active']) }}" class="{{ $filter === 'active' ? 'active' : '' }}">Open ({{ $activeCount }})</a>
            <a href="{{ route('admin.hostel.reports', ['status' => 'rollcall', 'date' => $rollcallDate ?? now()->toDateString(), 'session' => $rollcallSession ?? 'Night']) }}" class="{{ $filter === 'rollcall' ? 'active' : '' }}">Roll call</a>
            <a href="{{ route('admin.hostel.reports', ['status' => 'recovered']) }}" class="{{ $filter === 'recovered' ? 'active' : '' }}">Closed</a>
            <a href="{{ route('admin.hostel.reports', ['status' => 'all']) }}" class="{{ $filter === 'all' ? 'active' : '' }}">All</a>
            <a href="{{ route('manage_accomodation') }}"><i class="fa fa-bed"></i> {{ __('admin.nav.hostel') }}</a>
        </div>
    </div>

    @if(!$hasSickTable && empty($hasRollcallTable))
        <div class="alert alert-warning">Hostel reports are not set up yet. Run migrations.</div>
    @else
        <div class="sx-sick-stats">
            <div class="sx-sick-stat">
                <div class="label">Sick (open)</div>
                <div class="value">{{ $stats['sick'] }}</div>
            </div>
            <div class="sx-sick-stat warn">
                <div class="label">At hospital</div>
                <div class="value">{{ $stats['hospital'] }}</div>
            </div>
            <div class="sx-sick-stat danger">
                <div class="label">Absent (roll call)</div>
                <div class="value">{{ $rollcallStats['absent'] ?? 0 }}</div>
            </div>
            <div class="sx-sick-stat ok">
                <div class="label">Present (roll call)</div>
                <div class="value">{{ $rollcallStats['present'] ?? 0 }}</div>
            </div>
        </div>

        @if(!empty($hasRollcallTable) && in_array($filter, ['rollcall', 'all', 'active'], true))
            <div class="sx-sick-card">
                <div class="sx-sick-card-head">
                    <span>Roll call — {{ \Carbon\Carbon::parse($rollcallDate)->format('d M Y') }} ({{ $rollcallSession }})</span>
                    <div class="sx-sick-filters" style="margin:0;">
                        <a href="{{ route('admin.hostel.reports', ['status' => $filter === 'all' ? 'all' : 'rollcall', 'date' => $rollcallDate, 'session' => 'Morning']) }}" class="{{ ($rollcallSession ?? '') === 'Morning' ? 'active' : '' }}">Morning</a>
                        <a href="{{ route('admin.hostel.reports', ['status' => $filter === 'all' ? 'all' : 'rollcall', 'date' => $rollcallDate, 'session' => 'Night']) }}" class="{{ ($rollcallSession ?? '') === 'Night' ? 'active' : '' }}">Night</a>
                    </div>
                </div>
                <div class="sx-sick-card-body">
                    <div class="sx-sick-meta mb-2" style="font-size:.85rem;color:#666;">
                        Showing Absent &amp; Permission only ·
                        {{ $rollcallStats['present'] ?? 0 }} present (on cards) ·
                        {{ $rollcallStats['absent'] ?? 0 }} absent ·
                        {{ $rollcallStats['permission'] ?? 0 }} permission
                        @if(($rollcallStats['total'] ?? 0) > 0)
                            · {{ $rollcallStats['total'] }} marked total
                        @endif
                    </div>
                    @forelse($rollcallRows as $r)
                        <div class="sx-sick-item sev-{{ $r['status'] === 'Absent' ? 'severe' : 'moderate' }}">
                            <div class="sx-sick-top">
                                <div>
                                    <div class="sx-sick-name">{{ $r['name'] }}</div>
                                    <div class="sx-sick-meta">
                                        {{ $r['admission'] ? ('Adm: ' . $r['admission'] . ' · ') : '' }}{{ $r['class'] ?: 'No class' }}
                                        · {{ $r['block'] }} · {{ $r['bed'] }}
                                    </div>
                                </div>
                                <div class="sx-sick-badges">
                                    <span class="sx-sick-badge">Roll call</span>
                                    <span class="sx-sick-badge st-{{ $r['status'] === 'Absent' ? 'Sick' : 'Hospital' }}">{{ $r['status'] }}</span>
                                </div>
                            </div>
                            <div class="sx-sick-body">
                                @if($r['notes'])<div><strong>Note:</strong> {{ $r['notes'] }}</div>@endif
                                <div class="sx-sick-meta mt-1">Taken by {{ $r['taken_by'] }} @if($r['taken_at']) · {{ $r['taken_at'] }}@endif</div>
                            </div>
                        </div>
                    @empty
                        <div class="sx-sick-empty">
                            @if(($rollcallStats['total'] ?? 0) > 0)
                                <strong>No absent or permission students</strong>
                                <span>{{ $rollcallStats['present'] ?? 0 }} present — shown on the cards above.</span>
                            @else
                                <strong>No roll call for this session yet</strong>
                                <span>When matron/patron saves roll call, absent &amp; permission appear here.</span>
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        @if($hasSickTable && in_array($filter, ['active', 'all'], true))
            <div class="sx-sick-card">
                <div class="sx-sick-card-head">
                    <span>Open reports ({{ $activeRows->count() }})</span>
                </div>
                <div class="sx-sick-card-body">
                    @forelse($activeRows as $r)
                        @php
                            $initials = strtoupper(mb_substr($r['name'], 0, 1));
                        @endphp
                        <div class="sx-sick-item sev-{{ $r['severity'] }}">
                            <div class="sx-sick-top">
                                <div class="sx-sick-who">
                                    <div class="sx-sick-avatar">
                                        @if($r['photo'])
                                            <img src="{{ $r['photo'] }}" alt="">
                                        @else
                                            {{ $initials }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="sx-sick-name">{{ $r['name'] }}</div>
                                        <div class="sx-sick-meta">
                                            {{ $r['admission'] ? ('Adm: ' . $r['admission'] . ' · ') : '' }}{{ $r['class'] ?: 'No class' }}
                                            · {{ $r['block'] }} · {{ $r['bed'] }}
                                        </div>
                                    </div>
                                </div>
                                <div class="sx-sick-badges">
                                    <span class="sx-sick-badge st-Sick">Sick</span>
                                    <span class="sx-sick-badge sev-{{ $r['severity'] }}">{{ ucfirst($r['severity']) }}</span>
                                    <span class="sx-sick-badge st-{{ $r['status'] }}">{{ $r['status'] === 'Hospital' ? 'At hospital' : 'Unwell' }}</span>
                                </div>
                            </div>
                            <div class="sx-sick-body">
                                <div><strong>Symptoms:</strong> {{ $r['symptoms'] }}</div>
                                @if($r['details'])<div><strong>Details:</strong> {{ $r['details'] }}</div>@endif
                                @if($r['action_taken'])<div><strong>Action taken:</strong> {!! nl2br(e($r['action_taken'])) !!}</div>@endif
                                <div class="sx-sick-meta mt-1">Reported {{ $r['reported_ago'] }} ({{ $r['reported_at'] }}) by {{ $r['reported_by'] }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="sx-sick-empty">
                            <strong>No open hostel reports</strong>
                            <span>When matron/patron submits a report, it will appear here.</span>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        @if($hasSickTable && in_array($filter, ['recovered', 'all'], true))
            <div class="sx-sick-card">
                <div class="sx-sick-card-head">
                    <span>Closed reports ({{ $historyRows->count() }})</span>
                </div>
                <div class="sx-sick-card-body">
                    @forelse($historyRows as $r)
                        @php
                            $initials = strtoupper(mb_substr($r['name'], 0, 1));
                        @endphp
                        <div class="sx-sick-item sev-mild">
                            <div class="sx-sick-top">
                                <div class="sx-sick-who">
                                    <div class="sx-sick-avatar">
                                        @if($r['photo'])
                                            <img src="{{ $r['photo'] }}" alt="">
                                        @else
                                            {{ $initials }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="sx-sick-name">{{ $r['name'] }}</div>
                                        <div class="sx-sick-meta">
                                            {{ $r['class'] ?: 'No class' }} · {{ $r['block'] }}
                                        </div>
                                    </div>
                                </div>
                                <div class="sx-sick-badges">
                                    <span class="sx-sick-badge st-Sick">Sick</span>
                                    <span class="sx-sick-badge st-Recovered">Recovered</span>
                                </div>
                            </div>
                            <div class="sx-sick-body">
                                <div><strong>Symptoms:</strong> {{ $r['symptoms'] }}</div>
                                @if($r['resolution_notes'])<div><strong>Notes:</strong> {{ $r['resolution_notes'] }}</div>@endif
                                <div class="sx-sick-meta mt-1">
                                    Reported {{ $r['reported_at'] }} · Closed {{ $r['resolved_at'] }}
                                    @if($r['resolved_by'] && $r['resolved_by'] !== '—') by {{ $r['resolved_by'] }}@endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="sx-sick-empty">
                            <strong>No closed reports yet</strong>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
