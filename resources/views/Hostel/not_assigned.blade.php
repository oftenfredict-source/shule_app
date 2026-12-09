@extends('layouts.teacher_corp')

@section('title', 'Hostel Dashboard - ShuleXpert')
@section('page_title', 'Hostel Dashboard')
@section('page_breadcrumb', 'Hostel')

@section('content')
<style>
    .hd-na { max-width: 760px; margin: 24px auto; text-align: center; }
    .hd-na .hd-na-card { background: #fff; border: 1px solid #e7e0e0; border-radius: 16px; padding: 38px 28px; box-shadow: 0 6px 22px rgba(0,0,0,.06); }
    html[data-sx-theme="dark"] .hd-na .hd-na-card, html[data-bs-theme="dark"] .hd-na .hd-na-card { background: #1f232b; border-color: #343a46; }
    .hd-na .hd-na-emoji { font-size: 2.4rem; color: #940000; }
    .hd-na h2 { font-size: 1.35rem; font-weight: 800; margin: 10px 0 8px; }
    .hd-na p { font-size: .95rem; margin-bottom: 8px; }
    html body .hd-na h2, html body .hd-na p { color: #000 !important; -webkit-text-fill-color: #000 !important; }
    html[data-sx-theme="dark"] body .hd-na h2, html[data-sx-theme="dark"] body .hd-na p,
    html[data-bs-theme="dark"] body .hd-na h2, html[data-bs-theme="dark"] body .hd-na p { color: #f1f1f1 !important; -webkit-text-fill-color: #f1f1f1 !important; }
    .hd-na .hd-na-btn { display: inline-flex; align-items: center; gap: 6px; margin-top: 14px; padding: 9px 18px; border-radius: 8px; background: #940000; font-weight: 700; font-size: .88rem; text-decoration: none; }
    html body .hd-na .hd-na-btn, html body .hd-na .hd-na-btn * { color: #fff !important; -webkit-text-fill-color: #fff !important; }
</style>
<div class="hd-na">
    <div class="hd-na-card">
        <div class="hd-na-emoji"><i class="fa-solid fa-building" aria-hidden="true"></i></div>
        <h2>Welcome, {{ $who['name'] }}</h2>
        <p>You have not been assigned to a hostel yet.</p>
        <p>Once the administrator assigns you as the matron or patron of a hostel (Accommodation → Hostels),
            your students, sick reports and hostel summary will appear here automatically.</p>
        <a href="{{ $classicDashboardUrl }}" class="hd-na-btn"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Main dashboard</a>
    </div>
</div>
@endsection
