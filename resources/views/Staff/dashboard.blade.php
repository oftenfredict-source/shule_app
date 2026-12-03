@extends('layouts.teacher_corp')

@section('title', 'Staff Dashboard - ShuleXpert')
@section('page_title', 'Dashboard')
@section('page_breadcrumb', 'Staff')

@section('content')
@php
    $hostelSvc = app(\App\Services\HostelSupervisorService::class);
    $hostelBlocksForStaff = $hostelSvc->blocksFor();
    $isHostelStaff = $hostelSvc->isHostelStaff();
    $staffFullName = trim(($staff->first_name ?? '').' '.($staff->last_name ?? ''));
    $professionName = $staffProfession->name ?? null;

    $quickCards = [
        ['title' => 'Suggestions', 'note' => 'Share new ideas', 'icon' => 'fi-rr-bulb', 'route' => 'staff.suggestions'],
        ['title' => 'Incidents', 'note' => 'Report incidents', 'icon' => 'fi-rr-triangle-warning', 'route' => 'staff.incidents'],
        ['title' => 'Permission', 'note' => 'Request permission', 'icon' => 'fi-rr-checkbox', 'route' => 'staff.permissions'],
        ['title' => 'Leave', 'note' => 'Apply for leave', 'icon' => 'fi-rr-calendar', 'route' => 'staff.leave'],
        ['title' => 'Payroll', 'note' => 'View payroll info', 'icon' => 'fi-rr-money', 'route' => 'staff.payroll'],
        ['title' => 'Item Requisition', 'note' => 'Request store items', 'icon' => 'fi-rr-clipboard', 'route' => 'staff.store_requisitions'],
    ];
@endphp

<style>
    .sd-page { --sd-ink:#000; --sd-muted:#3f3f46; --sd-card:#fff; --sd-line:#e7e0e0; --sd-soft:#fff7f7; font-family:"Century Gothic",Arial,sans-serif; }
    html[data-sx-theme="dark"] .sd-page, html[data-bs-theme="dark"] .sd-page { --sd-ink:#f1f1f1; --sd-muted:#b9bec7; --sd-card:#1f232b; --sd-line:#343a46; --sd-soft:#2a1f22; }
    .sd-page h1,.sd-page h2,.sd-page h3,.sd-page h4,.sd-page h5,.sd-page p,.sd-page span,.sd-page div,.sd-page li,.sd-page small { color: var(--sd-ink); }
    .sd-page .sd-muted, .sd-page .sd-muted * { color: var(--sd-muted) !important; }
    .sd-hero { background: linear-gradient(135deg,#940000 0%,#5c0000 100%); border-radius:14px; padding:22px 26px; margin-bottom:20px; display:flex; flex-wrap:wrap; gap:16px; align-items:center; justify-content:space-between; box-shadow:0 10px 28px rgba(148,0,0,.25); }
    html body .sd-page .sd-hero, html body .sd-page .sd-hero *:not(.sd-btn):not(.sd-btn *) { color:#fff !important; -webkit-text-fill-color:#fff !important; }
    .sd-hero .sd-hello { font-size:1.45rem; font-weight:700; margin:4px 0; }
    .sd-chip { display:inline-flex; gap:6px; align-items:center; padding:4px 12px; border-radius:999px; background:rgba(255,255,255,.18); font-size:.8rem; font-weight:700; margin-top:8px; }
    .sd-btn { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; font-weight:700; font-size:.85rem; text-decoration:none; border:1px solid transparent; }
    html body .sd-page .sd-btn-light { background:#fff; }
    html body .sd-page .sd-btn-light, html body .sd-page .sd-btn-light * { color:#940000 !important; -webkit-text-fill-color:#940000 !important; }
    html body .sd-page .sd-btn-ghost { background:transparent; border-color:#fff; }
    html body .sd-page .sd-btn-ghost, html body .sd-page .sd-btn-ghost * { color:#fff !important; -webkit-text-fill-color:#fff !important; }
    .sd-actions { display:flex; gap:10px; flex-wrap:wrap; }
    .sd-hostel { background:var(--sd-card); border:1px solid #940000; border-left:6px solid #940000; border-radius:12px; padding:16px 20px; margin-bottom:20px; display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; }
    .sd-hostel strong { font-size:1rem; }
    html body .sd-page .sd-btn-primary { background:#940000; border-color:#6f0000; }
    html body .sd-page .sd-btn-primary, html body .sd-page .sd-btn-primary * { color:#fff !important; -webkit-text-fill-color:#fff !important; }
    .sd-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(230px,1fr)); gap:16px; margin-bottom:20px; }
    .sd-card { background:var(--sd-card); border:1px solid var(--sd-line); border-radius:12px; padding:16px 18px; box-shadow:0 2px 8px rgba(0,0,0,.04); display:flex; flex-direction:column; gap:12px; }
    .sd-card .sd-top { display:flex; justify-content:space-between; align-items:flex-start; gap:10px; }
    .sd-card .sd-title { font-weight:800; }
    .sd-card .sd-ico { width:44px; height:44px; border-radius:12px; background:#fdecec; display:flex; align-items:center; justify-content:center; font-size:1.25rem; flex:0 0 44px; }
    html body .sd-page .sd-card .sd-ico, html body .sd-page .sd-card .sd-ico * { color:#940000 !important; }
    .sd-section { background:var(--sd-card); border:1px solid var(--sd-line); border-radius:12px; overflow:hidden; margin-bottom:20px; }
    .sd-section-head { background:#940000; padding:12px 18px; font-weight:700; }
    html body .sd-page .sd-section-head, html body .sd-page .sd-section-head * { color:#fff !important; -webkit-text-fill-color:#fff !important; }
    .sd-section-body { padding:16px 18px; }
    .sd-perm-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); gap:14px; }
    .sd-perm { border:1px solid var(--sd-line); border-radius:10px; padding:12px 14px; background:var(--sd-soft); }
    .sd-perm .sd-cat { font-weight:800; text-transform:capitalize; margin-bottom:6px; }
    html body .sd-page .sd-perm .sd-cat { color:#940000 !important; }
    html[data-sx-theme="dark"] body .sd-page .sd-perm .sd-cat, html[data-bs-theme="dark"] body .sd-page .sd-perm .sd-cat { color:#ff9b9b !important; }
    .sd-perm ul { margin:0; padding-left:18px; font-size:.85rem; }
</style>

<div class="sd-page">
    <div class="sd-hero">
        <div>
            <div style="opacity:.9;font-size:.9rem;">{{ now()->format('l, d M Y') }}</div>
            <div class="sd-hello">Hello, {{ $staff->first_name ?? 'Staff' }}</div>
            <div style="opacity:.9;font-size:.92rem;">Quick access to your staff tools and requests.</div>
            @if($professionName)<span class="sd-chip">🛡️ {{ $professionName }}</span>@endif
        </div>
        <div class="sd-actions">
            <a href="{{ route('staff.permissions') }}" class="sd-btn sd-btn-light">Permission</a>
            <a href="{{ route('staff.leave') }}" class="sd-btn sd-btn-ghost">Leave</a>
        </div>
    </div>

    @if($isHostelStaff)
        <div class="sd-hostel">
            <div>
                <strong>🏠 Your hostel dashboard</strong>
                <div class="sd-muted" style="font-size:.88rem;">
                    <span>
                        @if($hostelBlocksForStaff->isNotEmpty())
                            You are the {{ $hostelBlocksForStaff->pluck('my_roles')->flatten()->unique()->implode(' & ') }} of {{ $hostelBlocksForStaff->pluck('block_name')->implode(', ') }}.
                        @else
                            You have not been assigned to a hostel yet.
                        @endif
                    </span>
                </div>
            </div>
            <a href="{{ route('hostel.dashboard') }}" class="sd-btn sd-btn-primary">Open My Hostel</a>
        </div>
    @endif

    <div class="sd-grid">
        @foreach($quickCards as $card)
            <div class="sd-card">
                <div class="sd-top">
                    <div>
                        <div class="sd-title">{{ $card['title'] }}</div>
                        <div class="sd-muted" style="font-size:.85rem;"><span>{{ $card['note'] }}</span></div>
                    </div>
                    <div class="sd-ico"><i class="fi {{ $card['icon'] }}"></i></div>
                </div>
                <a href="{{ route($card['route']) }}" class="sd-btn sd-btn-primary" style="justify-content:center;">Open</a>
            </div>
        @endforeach
    </div>

    <div class="sd-section">
        <div class="sd-section-head">Management Access <small style="opacity:.85;font-weight:400;">(based on your assigned profession)</small></div>
        <div class="sd-section-body">
            @if(isset($staffPermissionsByCategory) && $staffPermissionsByCategory->count() > 0)
                <div class="sd-perm-grid">
                    @foreach($staffPermissionsByCategory as $category => $permissions)
                        <div class="sd-perm">
                            <div class="sd-cat">{{ str_replace('_', ' ', $category ?: 'General') }}</div>
                            <ul>
                                @foreach($permissions as $permission)
                                    <li>{{ str_replace('_', ' ', is_object($permission) ? ($permission->name ?? '') : $permission) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="sd-muted"><span>No management permissions assigned yet. Contact admin to set your role permissions.</span></div>
            @endif
        </div>
    </div>
</div>
@endsection
