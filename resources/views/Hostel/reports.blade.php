@extends('layouts.teacher_corp')

@section('title', 'My Hostel Report - ShuleXpert')
@section('page_title', 'My Hostel Report')
@section('page_breadcrumb', 'Hostel')

@section('content')
@php
    $initials = function ($name) {
        $parts = preg_split('/\s+/', trim((string) $name));
        return strtoupper(mb_substr($parts[0] ?? '?', 0, 1).mb_substr($parts[count($parts) - 1] ?? '', 0, 1));
    };
@endphp
<style>
    .hr-page { font-family: "Century Gothic", Arial, sans-serif; color: #111; }
    .hr-toolbar { display:flex; flex-wrap:wrap; gap:12px; align-items:flex-start; justify-content:space-between; margin-bottom:1rem; }
    .hr-toolbar h2 { margin:0 0 4px; font-size:1.2rem; font-weight:800; }
    .hr-toolbar p { margin:0; color:#555; font-size:.9rem; }
    .hr-filters { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
    .hr-filters a, .hr-filters button {
        display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border:1px solid #e8d3d3;
        background:#fff; color:#333; text-decoration:none; font-size:.85rem; font-weight:600; cursor:pointer;
    }
    .hr-filters a.active, .hr-filters a.hr-on { background:#940000; border-color:#940000; color:#fff; }
    .hr-filters input[type=date] {
        border:1px solid #e8d3d3; padding:6px 10px; font-size:.85rem; font-weight:600;
    }
    .hr-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin-bottom:1rem; }
    @media (max-width:900px){ .hr-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    .hr-stat { background:#fff; border:1px solid #f0e4e4; border-top:3px solid #940000; padding:12px 14px; }
    .hr-stat.warn { border-top-color:#d97706; }
    .hr-stat.danger { border-top-color:#b91c1c; }
    .hr-stat.ok { border-top-color:#2e7d32; }
    .hr-stat .label { font-size:.75rem; color:#666; font-weight:700; text-transform:uppercase; }
    .hr-stat .value { font-size:1.5rem; font-weight:800; margin-top:4px; }
    .hr-card { background:#fff; border:1px solid #f0e4e4; margin-bottom:1rem; }
    .hr-card-head { padding:12px 16px; border-bottom:1px solid #f0e4e4; font-weight:800; background:#940000; color:#fff; }
    .hr-card-body { padding:12px 16px; }
    .hr-row { border:1px solid #eee; border-left:5px solid #940000; padding:10px 12px; margin-bottom:10px; background:#fafafa; }
    .hr-row.absent { border-left-color:#b91c1c; }
    .hr-row.permission { border-left-color:#d97706; }
    .hr-row.present { border-left-color:#2e7d32; }
    .hr-row.sick { border-left-color:#b91c1c; }
    .hr-name { font-weight:800; }
    .hr-meta { font-size:.82rem; color:#666; }
    .hr-badge { display:inline-block; padding:2px 8px; font-size:.72rem; font-weight:700; border:1px solid #ddd; background:#fff; margin-left:6px; }
    .hr-empty { text-align:center; padding:24px; color:#666; }
    @media print {
        .hr-filters, .app-header, .app-menubar, .sx-sa-footer, .hr-noprint { display:none !important; }
        .hr-card { break-inside: avoid; }
    }
</style>

<div class="hr-page">
    <div class="hr-toolbar">
        <div>
            <h2><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> My Hostel Report</h2>
            <p>{{ $block->block_name }} — roll call &amp; sick reports you submitted. Admin also sees these under Hostel Report.</p>
        </div>
        <div class="hr-filters hr-noprint">
            <a href="{{ route('hostel.dashboard', ['block' => $block->blockID]) }}">← Hostel dashboard</a>
            <form method="get" action="{{ route('hostel.reports') }}" style="display:inline-flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <input type="hidden" name="block" value="{{ $block->blockID }}">
                <input type="date" name="date" value="{{ $rollcallDate }}" onchange="this.form.submit()">
                <a href="{{ route('hostel.reports', ['block' => $block->blockID, 'date' => $rollcallDate, 'session' => 'Morning']) }}" class="{{ ($rollcallSession ?? '') === 'Morning' ? 'active' : '' }}">Morning</a>
                <a href="{{ route('hostel.reports', ['block' => $block->blockID, 'date' => $rollcallDate, 'session' => 'Night']) }}" class="{{ ($rollcallSession ?? '') === 'Night' ? 'active' : '' }}">Night</a>
            </form>
            <button type="button" onclick="window.print()">Print</button>
        </div>
    </div>

    @if($blocks->count() > 1)
        <div class="hr-filters hr-noprint" style="margin-bottom:1rem;">
            @foreach($blocks as $b)
                <a href="{{ route('hostel.reports', ['block' => $b->blockID, 'date' => $rollcallDate, 'session' => $rollcallSession]) }}" class="{{ (int)$b->blockID === (int)$block->blockID ? 'active' : '' }}">{{ $b->block_name }}</a>
            @endforeach
        </div>
    @endif

    <div class="hr-stats">
        <div class="hr-stat ok">
            <div class="label">Present</div>
            <div class="value">{{ $stats['present'] ?? 0 }}</div>
        </div>
        <div class="hr-stat danger">
            <div class="label">Absent</div>
            <div class="value">{{ $stats['absent'] ?? 0 }}</div>
        </div>
        <div class="hr-stat warn">
            <div class="label">Permission</div>
            <div class="value">{{ $stats['permission'] ?? 0 }}</div>
        </div>
        <div class="hr-stat">
            <div class="label">Sick (open)</div>
            <div class="value">{{ $stats['sick'] ?? 0 }}</div>
        </div>
    </div>

    <div class="hr-card">
        <div class="hr-card-head">Roll call — {{ \Carbon\Carbon::parse($rollcallDate)->format('d M Y') }} ({{ $rollcallSession }})</div>
        <div class="hr-card-body">
            @if(($stats['rollcall_marked'] ?? 0) === 0)
                <div class="hr-empty">No roll call saved for this date/session yet. Take it on the Hostel dashboard.</div>
            @else
                @foreach($absentRows as $s)
                    <div class="hr-row absent">
                        <div class="hr-name">{{ $s['name'] }} <span class="hr-badge">Absent</span></div>
                        <div class="hr-meta">{{ $s['class'] ?: '—' }} · {{ $s['bed'] }}@if(!empty($s['attendance']['notes'])) · {{ $s['attendance']['notes'] }}@endif</div>
                    </div>
                @endforeach
                @foreach($permissionRows as $s)
                    <div class="hr-row permission">
                        <div class="hr-name">{{ $s['name'] }} <span class="hr-badge">Permission</span></div>
                        <div class="hr-meta">{{ $s['class'] ?: '—' }} · {{ $s['bed'] }}@if(!empty($s['attendance']['notes'])) · {{ $s['attendance']['notes'] }}@endif</div>
                    </div>
                @endforeach
                @if($absentRows->isEmpty() && $permissionRows->isEmpty())
                    <div class="hr-empty">All marked students are Present ({{ $presentRows->count() }}).</div>
                @endif
                <div class="hr-meta" style="margin-top:8px;">Marked: {{ $stats['rollcall_marked'] }} / {{ $stats['students'] }} · Present: {{ $stats['present'] }}</div>
            @endif
        </div>
    </div>

    <div class="hr-card">
        <div class="hr-card-head">Sick reports (open)</div>
        <div class="hr-card-body">
            @forelse($sickRows as $r)
                <div class="hr-row sick">
                    <div class="hr-name">{{ $r['name'] }}
                        <span class="hr-badge">{{ $r['status'] === 'Hospital' ? 'At hospital' : 'Sick' }}</span>
                        <span class="hr-badge">{{ ucfirst($r['severity']) }}</span>
                    </div>
                    <div class="hr-meta">{{ $r['class'] ?: '—' }} · {{ $r['bed'] }}</div>
                    <div class="hr-meta"><strong>Symptoms:</strong> {{ $r['symptoms'] }}</div>
                    <div class="hr-meta">Reported {{ $r['reported_ago'] }} by {{ $r['reported_by'] ?: '—' }}</div>
                </div>
            @empty
                <div class="hr-empty">No open sick reports.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
