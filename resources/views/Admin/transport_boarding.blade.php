@extends('layouts.admin_corp')
@section('title', 'Transport Boarding - ShuleXpert')
@section('page_title', 'Transport Boarding Log')
@section('page_breadcrumb', 'Services')
@section('page_actions')
    <a href="{{ route('admin.transport.students') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:0;">Students</a>
    <a href="{{ route('admin.transport.setup') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:0;">Setup</a>
@endsection
@section('content')

<style>
    .sx-tr-page, .sx-tr-page .btn, .sx-tr-page .form-control, .sx-tr-page .form-select, .sx-tr-page .table,
    .sx-tr-modal .btn, .sx-tr-modal .form-control, .sx-tr-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-tr-page, .sx-tr-page label, .sx-tr-page td, .sx-tr-page th, .sx-tr-page strong,
    .sx-tr-modal label, .sx-tr-modal .modal-title, .sx-tr-modal .modal-body { color: #000; }
    .sx-tr-page .card {
        border: 1px solid #e6e6e6;
        border-radius: 0.35rem;
        border-top: 4px solid #940000;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-tr-page .btn, .sx-tr-page .form-control, .sx-tr-page .form-select,
    .sx-tr-modal .modal-content, .sx-tr-modal .btn, .sx-tr-modal .form-control, .sx-tr-modal .form-select {
        border-radius: 0 !important;
    }
    .sx-tr-page .form-control,
    .sx-tr-page .form-select,
    .sx-tr-modal .form-control,
    .sx-tr-modal .form-select {
        color: #000 !important;
        background-color: #fff !important;
        border-color: #ced4da !important;
        opacity: 1 !important;
        -webkit-text-fill-color: #000 !important;
    }
    .sx-tr-page .form-control::placeholder,
    .sx-tr-modal .form-control::placeholder {
        color: #6c757d !important;
        opacity: 1 !important;
    }
    .sx-tr-page .form-select option,
    .sx-tr-modal .form-select option {
        color: #000 !important;
        background-color: #fff !important;
    }
    .sx-tr-modal .btn-outline-secondary {
        color: #000 !important;
        border-color: #940000 !important;
        background: #fff !important;
    }
    .sx-tr-modal #tripStartAtIcon {
        color: #198754 !important;
        font-size: 1.55rem;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        background: transparent;
        vertical-align: middle;
    }
    .sx-tr-modal #tripStartAtIcon:hover {
        color: #146c43 !important;
    }
    .sx-tr-modal #tripStartAtDisplay {
        color: #000 !important;
    }
    .sx-tr-page .section-title { font-weight: 700; font-size: 1.05rem; color: #940000; margin-bottom: 0; white-space: nowrap; }
    .btn-primary-custom { background-color: #940000; border-color: #940000; color: #fff !important; }
    .btn-primary-custom:hover { background-color: #b30000; border-color: #b30000; color: #fff !important; }
    .sx-tr-page .nav-tabs {
        border-bottom: 2px solid #f0dada;
        gap: 0.25rem;
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    .sx-tr-page .nav-tabs .nav-link {
        color: #940000;
        font-weight: 600;
        border-radius: 0 !important;
        border: 0 !important;
        margin-bottom: 0;
        padding: 0.65rem 1rem;
        white-space: nowrap;
        line-height: 1.2;
    }
    .sx-tr-page .nav-tabs .nav-link.active {
        background: #940000;
        color: #fff !important;
        border: 0 !important;
    }
    .sx-tr-page .sx-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .sx-tr-page .sx-toolbar-actions {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 0.5rem;
        margin-left: auto;
    }
    .sx-tr-page .sx-toolbar-actions .form-control {
        width: 155px;
        min-width: 140px;
        height: 38px;
        padding: 0.375rem 0.5rem;
    }
    .sx-tr-page .sx-toolbar-actions .btn {
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        padding: 0.375rem 0.85rem;
    }
    .sx-tr-page .sx-toolbar-actions .btn-icon {
        width: 38px;
        padding: 0;
    }
    .sx-tr-page #tripsTable {
        table-layout: fixed;
        width: 100%;
    }
    .sx-tr-page #tripsTable th,
    .sx-tr-page #tripsTable td {
        vertical-align: middle;
        word-wrap: break-word;
    }
    .sx-tr-page #tripsTable th:nth-child(1),
    .sx-tr-page #tripsTable td:nth-child(1) { width: 12%; }
    .sx-tr-page #tripsTable th:nth-child(2),
    .sx-tr-page #tripsTable td:nth-child(2) { width: 18%; }
    .sx-tr-page #tripsTable th:nth-child(3),
    .sx-tr-page #tripsTable td:nth-child(3) { width: 22%; }
    .sx-tr-page #tripsTable th:nth-child(4),
    .sx-tr-page #tripsTable td:nth-child(4) { width: 10%; }
    .sx-tr-page #tripsTable th:nth-child(5),
    .sx-tr-page #tripsTable td:nth-child(5) { width: 10%; }
    .sx-tr-page #tripsTable th:nth-child(6),
    .sx-tr-page #tripsTable td:nth-child(6) { width: 10%; }
    .sx-tr-page #tripsTable th:nth-child(7),
    .sx-tr-page #tripsTable td:nth-child(7) { width: 14%; }
    .sx-tr-page .sx-actions {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: nowrap;
    }
    .sx-tr-page .sx-act {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0 !important;
        line-height: 1;
        font-size: 0.95rem;
    }
    .sx-tr-page .sx-act-start {
        background: #198754;
        border-color: #198754;
        color: #fff !important;
    }
    .sx-tr-page .sx-act-start:hover {
        background: #157347;
        border-color: #146c43;
        color: #fff !important;
    }
    .sx-tr-page .sx-act-accept {
        background: #940000;
        border-color: #940000;
        color: #fff !important;
    }
    .sx-tr-page .sx-act-accept:hover {
        background: #b30000;
        border-color: #b30000;
        color: #fff !important;
    }
    .sx-tr-page .sx-act-complete {
        background: #fff;
        border: 1px solid #198754;
        color: #198754 !important;
    }
    .sx-tr-page .sx-act-complete:hover {
        background: #198754;
        color: #fff !important;
    }
    .sx-tr-page .sx-act-view {
        background: #fff;
        border: 1px solid #6c757d;
        color: #6c757d !important;
    }
    .sx-tr-page .sx-wait-hint {
        font-size: 0.75rem;
        color: #888;
        white-space: nowrap;
    }
    .sx-tr-modal .modal-header { border-bottom: 1px solid #f0e4e4; border-top: 4px solid #940000; }
    .sx-stat { border: 1px solid #eee; padding: 0.85rem 1rem; text-align: center; background: #fafafa; }
    .sx-stat .num { font-size: 1.5rem; font-weight: 800; color: #940000; line-height: 1.1; }
    .sx-stat .lbl { font-size: 0.75rem; font-weight: 650; color: #555; text-transform: uppercase; }
    .badge-board { background: #0d6efd; }
    .badge-alight { background: #198754; }
    .badge-scheduled { background: #6c757d; }
    .badge-boarding { background: #940000; }
    .badge-completed { background: #198754; }
    .sx-trip-details {
        border: 1px solid #f0dada;
        background: #fff8f8;
        padding: 0.85rem;
        display: none;
    }
    .sx-trip-details.show { display: block; }
    .sx-trip-details .row-label { font-size: 0.72rem; font-weight: 700; color: #777; text-transform: uppercase; }
    .sx-trip-details .row-value { font-weight: 700; color: #000; }
    .sx-search-results { max-height: 200px; overflow-y: auto; border: 1px solid #eee; }
    .sx-search-results .list-group-item { cursor: pointer; border-radius: 0 !important; color: #000; }
    .sx-search-results .list-group-item:hover,
    .sx-search-results .list-group-item.active { background: #f8eaea; }
    .sx-search-results .list-group-item.is-paid {
        background: #e8f8ee !important;
        border-left: 4px solid #198754;
    }
    .sx-search-results .list-group-item.is-paid:hover,
    .sx-search-results .list-group-item.is-paid.active {
        background: #d6f3e0 !important;
    }
    .sx-search-results .list-group-item.is-unpaid {
        background: #fff5f5;
        border-left: 4px solid #dc3545;
    }
    .sx-selected-student { border: 1px solid #940000; background: #fff8f8; padding: 0.65rem 0.75rem; }
    .sx-selected-student.is-paid {
        border-color: #198754;
        background: #e8f8ee;
    }
    .sx-qr-wrap { background: #111; border: 1px solid #333; min-height: 200px; }
    #acceptQrReader video { width: 100% !important; }
    .sx-countdown { font-weight: 800; color: #940000; }
    .sx-live-map {
        width: 100%;
        height: 380px;
        border: 1px solid #e6e6e6;
        background: #f4f4f4;
        margin-bottom: 1rem;
    }
    .sx-live-map .leaflet-container { width: 100%; height: 100%; font-family: inherit; }
    .sx-live-badge {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.15rem 0.4rem;
        background: #198754;
        color: #fff;
    }
    .sx-live-badge.off { background: #6c757d; }
    .sx-onbus-card {
        border: 1px solid #f0dada;
        background: #fff;
        margin-bottom: 0.85rem;
        overflow: hidden;
    }
    .sx-onbus-card .hd {
        background: #fff8f8;
        border-bottom: 1px solid #f0dada;
        padding: 0.55rem 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .sx-onbus-card .bd { padding: 0.35rem 0.5rem; }
    .sx-journey {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        min-width: 0;
    }
    .sx-journey-meta { min-width: 0; }
    .sx-journey-label {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        padding: 0.18rem 0.45rem;
        color: #fff;
        background: #6c757d;
    }
    .sx-journey-hint { display: none; }
    .sx-j-on_road .sx-journey-label { background: #198754; }
    .sx-j-boarding .sx-journey-label { background: #940000; }
    .sx-j-waiting .sx-journey-label { background: #6c757d; }
    .sx-j-arrived .sx-journey-label { background: #0d6efd; }
    .sx-j-no_signal .sx-journey-label { background: #dc3545; }
    .sx-j-parked .sx-journey-label { background: #868e96; }
    .sx-bus-track {
        position: relative;
        width: 140px;
        height: 46px;
        border-radius: 0;
        background:
            linear-gradient(#7a8a4a, #7a8a4a) 0 0 / 100% 10px no-repeat,
            linear-gradient(#5c5c5c, #5c5c5c) 0 10px / 100% 26px no-repeat,
            linear-gradient(#7a8a4a, #7a8a4a) 0 36px / 100% 10px no-repeat;
        overflow: hidden;
        flex: 0 0 auto;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.08);
    }
    .sx-bus-track .sx-road-line {
        position: absolute;
        left: 0;
        top: 22px;
        width: 200%;
        height: 3px;
        background: repeating-linear-gradient(90deg, #fff 0 16px, transparent 16px 30px);
        opacity: 0.95;
        pointer-events: none;
    }
    .sx-bus-car {
        position: absolute;
        top: 8px;
        left: 18px;
        width: 46px;
        height: 22px;
        z-index: 2;
    }
    .sx-bus-car .body {
        position: absolute;
        left: 0; right: 0; top: 0; bottom: 5px;
        background: linear-gradient(180deg, #2f9e44 0%, #198754 70%, #146c43 100%);
        border-radius: 4px 10px 3px 3px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.25);
    }
    .sx-bus-car .body::before {
        content: "";
        position: absolute;
        top: 4px; left: 6px;
        width: 22px; height: 7px;
        background: rgba(200, 235, 255, 0.9);
        border-radius: 2px;
        box-shadow: 16px 0 0 rgba(200, 235, 255, 0.75);
    }
    .sx-bus-car .body::after {
        content: "";
        position: absolute;
        right: 3px; top: 5px;
        width: 6px; height: 6px;
        background: #ffd43b;
        border-radius: 50%;
        box-shadow: 0 0 4px #ffd43b;
    }
    .sx-bus-car .wheel {
        position: absolute;
        bottom: 0;
        width: 8px; height: 8px;
        background: #222;
        border: 2px solid #bbb;
        border-radius: 50%;
    }
    .sx-bus-car .wheel.w1 { left: 7px; }
    .sx-bus-car .wheel.w2 { right: 8px; }
    .sx-j-on_road .sx-road-line {
        animation: sx-road-scroll 0.45s linear infinite;
    }
    .sx-j-on_road .sx-bus-car {
        animation: sx-bus-run 0.35s ease-in-out infinite;
    }
    .sx-j-on_road .sx-bus-car .wheel {
        animation: sx-wheel-spin 0.35s linear infinite;
    }
    .sx-j-on_road .sx-bus-car .body::after {
        animation: sx-headlight 0.8s ease-in-out infinite;
    }
    .sx-j-boarding .sx-bus-car {
        left: 16px;
    }
    .sx-j-boarding .sx-bus-car .body {
        background: linear-gradient(180deg, #c92a2a 0%, #940000 70%, #7a0000 100%);
        animation: sx-bus-pulse 1.2s ease-in-out infinite;
    }
    .sx-j-waiting .sx-bus-car {
        left: 10px;
        opacity: 0.75;
    }
    .sx-j-waiting .sx-bus-car .body {
        background: linear-gradient(180deg, #adb5bd 0%, #868e96 100%);
        animation: sx-bus-blink 1.6s ease-in-out infinite;
    }
    .sx-j-arrived .sx-bus-car { left: 78px; }
    .sx-j-arrived .sx-bus-car .body {
        background: linear-gradient(180deg, #4dabf7 0%, #0d6efd 100%);
    }
    .sx-j-no_signal .sx-bus-car { left: 48px; }
    .sx-j-no_signal .sx-bus-car .body {
        background: linear-gradient(180deg, #ff8787 0%, #dc3545 100%);
        animation: sx-bus-blink 0.9s steps(2, end) infinite;
    }
    .sx-j-parked .sx-bus-car { left: 10px; }
    .sx-j-parked .sx-bus-car .body {
        background: linear-gradient(180deg, #ced4da 0%, #868e96 100%);
    }
    @keyframes sx-road-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-30px); }
    }
    @keyframes sx-bus-run {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-2px); }
    }
    @keyframes sx-wheel-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    @keyframes sx-headlight {
        0%, 100% { box-shadow: 0 0 3px #ffd43b; opacity: 1; }
        50% { box-shadow: 0 0 8px #ffe066; opacity: 0.7; }
    }
    @keyframes sx-bus-pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.06); opacity: 0.85; }
    }
    @keyframes sx-bus-blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">

@php
    $activeVehicles = $vehicles->where('status', 'Active')->values();
    $activeRoutes = $routes->where('status', 'Active')->values();
    $vehiclesJson = $activeVehicles->map(function ($v) {
        return [
            'id' => (int) $v->id,
            'label' => trim(($v->name ? $v->name.' · ' : '').$v->plate_number),
            'name' => $v->name,
            'plate_number' => $v->plate_number,
            'transport_route_id' => $v->transport_route_id ? (int) $v->transport_route_id : null,
            'capacity' => $v->capacity,
            'driver_name' => $v->driver_name,
            'driver_phone' => $v->driver_phone,
            'vehicle_type' => $v->vehicle_type,
        ];
    })->values();
@endphp

<div class="sx-tr-page">
    <div class="card">
        <div class="card-body">
            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-overview-btn" data-bs-toggle="tab" data-bs-target="#tabOverview" type="button" role="tab">Overview</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-trips-btn" data-bs-toggle="tab" data-bs-target="#tabTrips" type="button" role="tab">Trips</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-onbus-btn" data-bs-toggle="tab" data-bs-target="#tabOnBus" type="button" role="tab">On Bus Now</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-live-btn" data-bs-toggle="tab" data-bs-target="#tabLive" type="button" role="tab">Live Tracking</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-records-btn" data-bs-toggle="tab" data-bs-target="#tabRecords" type="button" role="tab">Boarding Records</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tabOverview" role="tabpanel">
                    <div class="sx-toolbar">
                        <div class="section-title">Overview</div>
                        <div class="sx-toolbar-actions">
                            <button type="button" class="btn btn-primary-custom" id="openCreateTripBtn">
                                <i class="fa fa-plus"></i> Create Trip
                            </button>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <div class="sx-stat">
                                <div class="num" id="statTripsWaiting">{{ (int) ($summary['trips_scheduled'] ?? 0) }}</div>
                                <div class="lbl">Waiting trips</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sx-stat">
                                <div class="num" id="statTripsBoarding">{{ (int) ($summary['trips_boarding'] ?? 0) }}</div>
                                <div class="lbl">Boarding now</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sx-stat">
                                <div class="num" id="statBoarded">{{ (int) ($summary['boarded'] ?? 0) }}</div>
                                <div class="lbl">Accepted today</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sx-stat">
                                <div class="num" id="statOnBus">{{ (int) ($summary['on_bus'] ?? 0) }}</div>
                                <div class="lbl">Still on bus</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabTrips" role="tabpanel">
                    <div class="sx-toolbar">
                        <div class="section-title">Trips</div>
                        <div class="sx-toolbar-actions">
                            <input type="date" class="form-control" id="tripFilterDate" value="{{ $today }}" title="Trip date">
                            <button type="button" class="btn btn-outline-secondary btn-icon" id="btnReloadTrips" title="Refresh">
                                <i class="fa fa-refresh"></i>
                            </button>
                            <button type="button" class="btn btn-primary-custom" id="openCreateTripBtn2">
                                <i class="fa fa-plus"></i> Create Trip
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0" id="tripsTable">
                            <thead>
                                <tr>
                                    <th>Start</th>
                                    <th>Route</th>
                                    <th>Vehicle / Driver</th>
                                    <th>Direction</th>
                                    <th>Capacity</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tripsBody">
                                <tr><td colspan="7" class="text-center text-muted py-4">Loading…</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabOnBus" role="tabpanel">
                    <div class="sx-toolbar">
                        <div class="section-title">Who is on the bus</div>
                        <div class="sx-toolbar-actions">
                            <input type="date" class="form-control" id="onBusFilterDate" value="{{ $today }}" title="Date">
                            <button type="button" class="btn btn-outline-secondary btn-icon" id="btnReloadOnBus" title="Refresh">
                                <i class="fa fa-refresh"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4"><div class="sx-stat"><div class="num" id="onBusCount">0</div><div class="lbl">Currently on bus</div></div></div>
                        <div class="col-md-4"><div class="sx-stat"><div class="num" id="alightedCount">0</div><div class="lbl">Already alighted</div></div></div>
                        <div class="col-md-4"><div class="sx-stat"><div class="num" id="activeTripsCount">0</div><div class="lbl">Active trips</div></div></div>
                    </div>
                    <div id="onBusGroups"><div class="text-muted py-3">Loading…</div></div>
                    <hr>
                    <div class="section-title mb-2">Already alighted</div>
                    <div id="alightedGroups"><div class="text-muted py-2">—</div></div>
                </div>

                <div class="tab-pane fade" id="tabLive" role="tabpanel">
                    <div class="sx-toolbar">
                        <div class="section-title">Live vehicle map</div>
                        <div class="sx-toolbar-actions">
                            <span class="small text-muted" id="liveUpdatedAt">—</span>
                            <button type="button" class="btn btn-outline-secondary btn-icon" id="btnReloadLive" title="Refresh">
                                <i class="fa fa-refresh"></i>
                            </button>
                        </div>
                    </div>
                    <div id="liveMap" class="sx-live-map" aria-label="Live vehicle map"></div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Vehicle</th><th>Route</th><th>On bus</th><th>Tracking</th><th>Last GPS</th><th>When</th>
                                </tr>
                            </thead>
                            <tbody id="liveBody">
                                <tr><td colspan="6" class="text-center text-muted py-4">Loading…</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabRecords" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="section-title">Boarding Records</div>
                        <span class="text-muted small" id="logCount">0 records</span>
                    </div>
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Date</label>
                            <input type="date" class="form-control" id="filterDate" value="{{ $today }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Vehicle</label>
                            <select class="form-select" id="filterVehicle">
                                <option value="">All vehicles</option>
                                @foreach($vehicles as $v)
                                    <option value="{{ $v->id }}">{{ trim(($v->name ? $v->name.' · ' : '').$v->plate_number) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Route</label>
                            <select class="form-select" id="filterRoute">
                                <option value="">All routes</option>
                                @foreach($routes as $r)
                                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Event</label>
                            <select class="form-select" id="filterEvent">
                                <option value="">All</option>
                                <option value="board">Board</option>
                                <option value="alight">Alight</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Direction</label>
                            <select class="form-select" id="filterDirection">
                                <option value="">All</option>
                                <option value="morning">Morning</option>
                                <option value="evening">Evening</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-primary-custom w-100" id="btnReload"><i class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="filterQ" placeholder="Search name, admission, pass code…">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Time</th><th>Event</th><th>Student</th><th>Vehicle</th><th>Route</th><th>Direction</th><th>Source</th>
                                </tr>
                            </thead>
                            <tbody id="logBody">
                                <tr><td colspan="7" class="text-center text-muted py-4">Loading…</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Create Trip Modal --}}
<div class="modal fade sx-tr-modal" id="createTripModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Trip</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Route <span class="text-danger">*</span></label>
                    <select class="form-select" id="tripRoute">
                        <option value="">Select route</option>
                        @foreach($activeRoutes as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}{{ $r->code ? ' ('.$r->code.')' : '' }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sx-trip-details mb-3" id="tripVehiclePanel">
                    <div class="mb-2 fw-bold" style="color:#940000;">Vehicle &amp; driver</div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Vehicle <span class="text-danger">*</span></label>
                        <select class="form-select" id="tripVehicle">
                            <option value="">Select vehicle</option>
                        </select>
                    </div>
                    <div class="row g-2" id="tripVehicleMeta">
                        <div class="col-4">
                            <div class="row-label">Driver</div>
                            <div class="row-value" id="tripDriverName">—</div>
                        </div>
                        <div class="col-4">
                            <div class="row-label">Phone</div>
                            <div class="row-value" id="tripDriverPhone">—</div>
                        </div>
                        <div class="col-4">
                            <div class="row-label">Capacity</div>
                            <div class="row-value" id="tripCapacity">—</div>
                        </div>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Direction <span class="text-danger">*</span></label>
                        <select class="form-select" id="tripDirection">
                            <option value="morning">Morning</option>
                            <option value="evening">Evening</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold d-block" title="Start time">&nbsp;</label>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa fa-calendar" id="tripStartAtIcon" title="Start time" role="button" tabindex="0" aria-label="Pick start time"></i>
                            <span class="small fw-bold" id="tripStartAtDisplay">—</span>
                            <input type="datetime-local" id="tripStartAt" required title="Start time" aria-label="Start time"
                                   style="position:absolute; opacity:0; width:1px; height:1px; pointer-events:none;">
                        </div>
                    </div>
                </div>
                <div id="tripAlert" class="alert d-none mb-0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="btnCreateTrip">
                    <i class="fa fa-save"></i> Create Trip
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Accept Students Modal (after trip starts) --}}
<div class="modal fade sx-tr-modal" id="acceptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Accept students</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3" id="acceptTripSummary" style="border:1px solid #f0dada;background:#fff8f8;padding:0.75rem;"></div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Search student</label>
                        <input type="text" class="form-control mb-2" id="acceptSearchQ" placeholder="Name / admission / pass…">
                        <div id="acceptSearchStatus" class="small text-muted mb-2"></div>
                        <div id="acceptSearchResults" class="list-group sx-search-results mb-2 d-none"></div>
                        <div id="acceptSelectedBox" class="sx-selected-student d-none">
                            <div class="fw-bold" id="acceptSelectedName">—</div>
                            <div class="small text-muted" id="acceptSelectedMeta">—</div>
                            <input type="hidden" id="acceptRegistrationId" value="">
                        </div>
                        <button type="button" class="btn btn-primary-custom w-100 mt-2" id="btnAcceptStudent">
                            <i class="fa fa-check"></i> Accept on bus
                        </button>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Scan PASS QR</label>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnAcceptCamera">Start camera</button>
                        </div>
                        <div class="sx-qr-wrap mb-2"><div id="acceptQrReader"></div></div>
                        <input type="text" class="form-control" id="acceptPass" placeholder="Or paste pass / QR JSON">
                    </div>
                </div>
                <div id="acceptAlert" class="alert d-none mt-3 mb-0"></div>
                <hr>
                <div class="section-title mb-2">Accepted on this trip (<span id="acceptCount">0</span>)</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Time</th><th>Student</th><th>Pass</th></tr></thead>
                        <tbody id="acceptListBody">
                            <tr><td colspan="3" class="text-muted text-center py-3">None yet</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" id="btnCompleteTrip">Complete trip</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- View Trip Details (completed / read-only) --}}
<div class="modal fade sx-tr-modal" id="viewTripModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Trip details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3" id="viewTripSummary" style="border:1px solid #f0dada;background:#fff8f8;padding:0.75rem;"></div>
                <div class="row g-2 mb-3" id="viewTripMeta"></div>
                <div class="section-title mb-2">Accepted students (<span id="viewAcceptCount">0</span>)</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Time</th><th>Student</th><th>Pass</th></tr></thead>
                        <tbody id="viewAcceptListBody">
                            <tr><td colspan="3" class="text-muted text-center py-3">None</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(function() {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const vehicles = @json($vehiclesJson);
    const listUrl = @json(route('admin.transport.boarding.list'));
    const onBusUrl = @json(route('admin.transport.boarding.on_bus'));
    const liveUrl = @json(route('admin.transport.boarding.live'));
    const tripsUrl = @json(route('admin.transport.boarding.trips'));
    const storeTripUrl = @json(route('admin.transport.boarding.trips.store'));
    const searchUrl = @json(route('admin.transport.boarding.search'));
    const storeUrl = @json(route('admin.transport.boarding.store'));
    const scanUrl = @json(route('admin.transport.boarding.scan'));
    const locationUrl = @json(route('admin.transport.boarding.location'));
    const today = @json($today);

    let activeTripId = null;
    let activeTripRouteId = null;
    let acceptSearchTimer = null;
    let acceptQr = null;
    let acceptCamOn = false;
    let acceptBusy = false;
    let tripsPoll = null;
    let onBusPoll = null;
    let livePoll = null;
    let trackingWatchId = null;
    let trackingVehicleId = null;
    let dueReloadPending = false;
    let liveMap = null;
    let liveMarkers = {};
    let liveMapReady = false;

    function showModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(el).show();
        else if (window.jQuery) jQuery(el).modal('show');
    }
    function hideModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            const inst = bootstrap.Modal.getInstance(el);
            if (inst) inst.hide();
        } else if (window.jQuery) jQuery(el).modal('hide');
    }
    function alertBox(id, type, msg) {
        const el = document.getElementById(id);
        if (!el) return;
        el.className = 'alert alert-' + type + (id === 'acceptAlert' ? ' mt-3 mb-0' : ' mb-0');
        el.textContent = msg;
        el.classList.remove('d-none');
    }
    function pad(n) { return String(n).padStart(2, '0'); }
    function defaultStartAt() {
        const d = new Date();
        d.setMinutes(d.getMinutes() + 5 - (d.getMinutes() % 5));
        d.setSeconds(0, 0);
        return d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
    }
    function statusBadge(status) {
        if (status === 'boarding') return '<span class="badge badge-boarding">BOARDING</span>';
        if (status === 'completed') return '<span class="badge badge-completed">COMPLETED</span>';
        if (status === 'cancelled') return '<span class="badge bg-dark">CANCELLED</span>';
        return '<span class="badge badge-scheduled">WAITING</span>';
    }
    function formatCountdown(sec) {
        const h = Math.floor(sec / 3600);
        const m = Math.floor((sec % 3600) / 60);
        const s = sec % 60;
        if (h > 0) return h + 'h ' + pad(m) + 'm ' + pad(s) + 's';
        return pad(m) + ':' + pad(s);
    }

    function vehiclesForRoute(routeId) {
        return vehicles.filter(function(v) {
            return !routeId || !v.transport_route_id || String(v.transport_route_id) === String(routeId);
        });
    }

    function fillTripVehicles() {
        const routeId = document.getElementById('tripRoute').value;
        const panel = document.getElementById('tripVehiclePanel');
        const select = document.getElementById('tripVehicle');
        select.innerHTML = '<option value="">Select vehicle</option>';
        if (!routeId) {
            panel.classList.remove('show');
            updateVehicleMeta(null);
            return;
        }
        panel.classList.add('show');
        const list = vehiclesForRoute(routeId);
        if (!list.length) {
            select.innerHTML = '<option value="">No vehicle on this route</option>';
            updateVehicleMeta(null);
            return;
        }
        list.forEach(function(v) {
            const opt = document.createElement('option');
            opt.value = v.id;
            opt.textContent = v.label + (v.capacity ? ' (' + v.capacity + ' seats)' : '');
            select.appendChild(opt);
        });
        if (list.length === 1) {
            select.value = list[0].id;
            updateVehicleMeta(list[0]);
        } else {
            updateVehicleMeta(null);
        }
    }

    function updateVehicleMeta(v) {
        document.getElementById('tripDriverName').textContent = (v && v.driver_name) ? v.driver_name : '—';
        document.getElementById('tripDriverPhone').textContent = (v && v.driver_phone) ? v.driver_phone : '—';
        document.getElementById('tripCapacity').textContent = (v && v.capacity) ? v.capacity : '—';
    }

    function openCreateTrip() {
        document.getElementById('tripAlert').classList.add('d-none');
        document.getElementById('tripRoute').value = '';
        document.getElementById('tripDirection').value = 'morning';
        document.getElementById('tripStartAt').value = defaultStartAt();
        syncStartAtDisplay();
        fillTripVehicles();
        showModal('createTripModal');
    }

    async function createTrip() {
        const payload = {
            transport_route_id: document.getElementById('tripRoute').value,
            transport_vehicle_id: document.getElementById('tripVehicle').value,
            direction: document.getElementById('tripDirection').value,
            start_at: document.getElementById('tripStartAt').value
        };
        if (!payload.transport_route_id) return alertBox('tripAlert', 'danger', 'Select a route.');
        if (!payload.transport_vehicle_id) return alertBox('tripAlert', 'danger', 'Select a vehicle.');
        if (!payload.start_at) return alertBox('tripAlert', 'danger', 'Choose start time.');

        const btn = document.getElementById('btnCreateTrip');
        btn.disabled = true;
        try {
            const res = await fetch(storeTripUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (!json.success) {
                alertBox('tripAlert', 'danger', json.message || 'Failed.');
                return;
            }
            hideModal('createTripModal');
            if (window.Swal) {
                Swal.fire({ icon: 'success', title: 'Trip created', text: json.message, confirmButtonColor: '#940000', timer: 1600 });
            }
            // Show the date the trip belongs to (start date), not only "today"
            const tripDate = (json.data && json.data.trip_date) ? json.data.trip_date : null;
            if (tripDate) {
                const tripDateEl = document.getElementById('tripFilterDate');
                const filterDateEl = document.getElementById('filterDate');
                const onBusDateEl = document.getElementById('onBusFilterDate');
                if (tripDateEl) tripDateEl.value = tripDate;
                if (filterDateEl) filterDateEl.value = tripDate;
                if (onBusDateEl) onBusDateEl.value = tripDate;
            }
            document.getElementById('tab-trips-btn')?.click();
            await loadTrips();
        } finally {
            btn.disabled = false;
        }
    }

    function tripsDate() {
        return document.getElementById('tripFilterDate')?.value
            || document.getElementById('filterDate')?.value
            || today;
    }
    async function loadTrips() {
        const date = tripsDate();
        const res = await fetch(tripsUrl + '?date=' + encodeURIComponent(date), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        const body = document.getElementById('tripsBody');
        if (!json.success) {
            body.innerHTML = '<tr><td colspan="7" class="text-danger text-center py-4">' + (json.message || 'Failed') + '</td></tr>';
            return;
        }
        document.getElementById('statTripsWaiting').textContent = json.data.summary.scheduled ?? 0;
        document.getElementById('statTripsBoarding').textContent = json.data.summary.boarding ?? 0;
        const trips = json.data.trips || [];
        if (!trips.length) {
            body.innerHTML = '<tr><td colspan="7" class="text-muted text-center py-4">No trips for ' + date + '. Create a trip or pick another date.</td></tr>';
            return;
        }
        body.innerHTML = trips.map(function(t) {
            const wait = t.status === 'scheduled'
                ? ('<div class="sx-countdown" data-sec="' + t.seconds_to_start + '">' + (t.start_reached ? 'Due now' : formatCountdown(t.seconds_to_start)) + '</div>')
                : (t.start_at_display || '');
            const vehicle = t.vehicle ? t.vehicle.label : '—';
            const driver = t.driver_name ? ('<div class="small text-muted">' + t.driver_name + '</div>') : '';
            const cap = (t.accepted_count || 0) + (t.capacity != null ? (' / ' + t.capacity) : '');
            let actions = '<div class="sx-actions">';
            if (t.status === 'scheduled') {
                if (t.start_reached) {
                    actions += '<button type="button" class="btn sx-act sx-act-start btn-open-trip" data-id="' + t.id + '" title="Start journey">' +
                        '<i class="fa fa-play"></i></button>';
                } else {
                    actions += '<span class="sx-wait-hint" title="Waiting for start time"><i class="fa fa-clock-o"></i></span>';
                }
            } else if (t.status === 'boarding') {
                actions += '<button type="button" class="btn sx-act sx-act-accept btn-accept-trip" data-id="' + t.id + '" title="Accept students">' +
                    '<i class="fa fa-user-plus"></i></button>';
                actions += '<button type="button" class="btn sx-act sx-act-complete btn-complete-trip" data-id="' + t.id + '" title="Complete trip">' +
                    '<i class="fa fa-check"></i></button>';
            } else {
                actions += '<button type="button" class="btn sx-act sx-act-view btn-view-trip" data-id="' + t.id + '" title="View trip">' +
                    '<i class="fa fa-eye"></i></button>';
            }
            actions += '</div>';
            return '<tr>' +
                '<td>' + wait + '</td>' +
                '<td>' + (t.route ? t.route.name : '—') + '</td>' +
                '<td>' + vehicle + driver + '</td>' +
                '<td class="text-capitalize">' + (t.direction || '') + '</td>' +
                '<td>' + cap + '</td>' +
                '<td>' + statusBadge(t.status) + '</td>' +
                '<td>' + actions + '</td>' +
                '</tr>';
        }).join('');

        body.querySelectorAll('.btn-open-trip').forEach(function(btn) {
            btn.addEventListener('click', function() { openTrip(btn.getAttribute('data-id')); });
        });
        body.querySelectorAll('.btn-accept-trip').forEach(function(btn) {
            btn.addEventListener('click', function() { openAccept(btn.getAttribute('data-id')); });
        });
        body.querySelectorAll('.btn-view-trip').forEach(function(btn) {
            btn.addEventListener('click', function() { openViewTrip(btn.getAttribute('data-id')); });
        });
        body.querySelectorAll('.btn-complete-trip').forEach(function(btn) {
            btn.addEventListener('click', function() { completeTrip(btn.getAttribute('data-id')); });
        });
    }

    function tickCountdowns() {
        document.querySelectorAll('.sx-countdown[data-sec]').forEach(function(el) {
            let sec = parseInt(el.getAttribute('data-sec'), 10);
            if (isNaN(sec)) return;
            if (sec <= 0) {
                el.textContent = 'Due now';
                if (!dueReloadPending) {
                    dueReloadPending = true;
                    setTimeout(function() {
                        dueReloadPending = false;
                        loadTrips();
                    }, 400);
                }
                return;
            }
            sec -= 1;
            el.setAttribute('data-sec', String(sec));
            el.textContent = formatCountdown(sec);
        });
    }

    function stopTripTracking() {
        if (trackingWatchId != null && navigator.geolocation) {
            try { navigator.geolocation.clearWatch(trackingWatchId); } catch (e) {}
        }
        trackingWatchId = null;
        trackingVehicleId = null;
    }

    function startTripTracking(vehicleId) {
        if (!vehicleId || !navigator.geolocation) return;
        stopTripTracking();
        trackingVehicleId = vehicleId;
        trackingWatchId = navigator.geolocation.watchPosition(function(pos) {
            if (!trackingVehicleId) return;
            fetch(locationUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    transport_vehicle_id: trackingVehicleId,
                    latitude: pos.coords.latitude,
                    longitude: pos.coords.longitude,
                    accuracy_m: pos.coords.accuracy,
                    speed_kmh: pos.coords.speed != null ? (pos.coords.speed * 3.6) : null,
                    heading: pos.coords.heading
                })
            }).catch(function() {});
        }, function() {}, { enableHighAccuracy: true, maximumAge: 10000, timeout: 20000 });
    }

    async function openTrip(id) {
        const res = await fetch(tripsUrl + '/' + id + '/open', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        if (!json.success) {
            if (window.Swal) Swal.fire({ icon: 'warning', title: 'Not yet', text: json.message, confirmButtonColor: '#940000' });
            loadTrips();
            return;
        }
        const vehicleId = json.data && json.data.vehicle ? json.data.vehicle.id : null;
        startTripTracking(vehicleId);
        if (window.Swal) {
            Swal.fire({ icon: 'success', title: 'Journey started', text: json.message, confirmButtonColor: '#940000', timer: 1600 });
        }
        await loadTrips();
    }

    async function completeTrip(id) {
        const res = await fetch(tripsUrl + '/' + id + '/complete', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        if (!json.success) {
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: json.message, confirmButtonColor: '#940000' });
            return;
        }
        hideModal('acceptModal');
        stopAcceptCamera();
        stopTripTracking();
        loadTrips();
        loadOnBus();
        loadLogs();
    }

    async function openAccept(id) {
        activeTripId = id;
        const res = await fetch(tripsUrl + '/' + id, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        if (!json.success) {
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: json.message, confirmButtonColor: '#940000' });
            return;
        }
        const t = json.data.trip;
        if (t.status !== 'boarding') {
            openViewTrip(id, json);
            return;
        }
        activeTripRouteId = t.route ? t.route.id : null;
        document.getElementById('acceptTripSummary').innerHTML =
            '<strong>' + (t.route ? t.route.name : 'Route') + '</strong> · ' +
            (t.vehicle ? t.vehicle.label : '') +
            (t.driver_name ? (' · Driver: ' + t.driver_name) : '') +
            ' · ' + (t.accepted_count || 0) + (t.capacity != null ? ('/' + t.capacity) : '') + ' seats' +
            ' · <span class="text-capitalize">' + t.direction + '</span> · ' + statusBadge(t.status);

        document.getElementById('acceptAlert').classList.add('d-none');
        document.getElementById('acceptSearchQ').value = '';
        document.getElementById('acceptPass').value = '';
        document.getElementById('acceptRegistrationId').value = '';
        document.getElementById('acceptSelectedBox').classList.add('d-none');
        document.getElementById('acceptSelectedBox').classList.remove('is-paid');
        document.getElementById('acceptSearchResults').classList.add('d-none');
        renderAccepted(json.data.accepted || []);
        document.getElementById('btnCompleteTrip').style.display = '';
        document.getElementById('btnAcceptStudent').disabled = false;
        showModal('acceptModal');
        setTimeout(startAcceptCamera, 350);
    }

    async function openViewTrip(id, preloaded) {
        let json = preloaded || null;
        if (!json) {
            const res = await fetch(tripsUrl + '/' + id, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            json = await res.json();
        }
        if (!json.success) {
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: json.message, confirmButtonColor: '#940000' });
            return;
        }
        const t = json.data.trip;
        const accepted = json.data.accepted || [];
        document.getElementById('viewTripSummary').innerHTML =
            '<strong>' + (t.route ? t.route.name : 'Route') + '</strong> · ' +
            (t.vehicle ? t.vehicle.label : '—') +
            ' · <span class="text-capitalize">' + (t.direction || '') + '</span> · ' + statusBadge(t.status);

        document.getElementById('viewTripMeta').innerHTML =
            '<div class="col-md-3"><div class="small text-muted">Start</div><div class="fw-bold">' + (t.start_at_display || '—') + '</div></div>' +
            '<div class="col-md-3"><div class="small text-muted">Driver</div><div class="fw-bold">' + (t.driver_name || '—') + '</div></div>' +
            '<div class="col-md-3"><div class="small text-muted">Capacity</div><div class="fw-bold">' + (t.accepted_count || 0) + (t.capacity != null ? (' / ' + t.capacity) : '') + '</div></div>' +
            '<div class="col-md-3"><div class="small text-muted">Completed</div><div class="fw-bold">' + (t.completed_at || '—') + '</div></div>';

        document.getElementById('viewAcceptCount').textContent = accepted.length;
        const body = document.getElementById('viewAcceptListBody');
        if (!accepted.length) {
            body.innerHTML = '<tr><td colspan="3" class="text-muted text-center py-3">No students accepted on this trip</td></tr>';
        } else {
            body.innerHTML = accepted.map(function(r) {
                return '<tr><td>' + (r.logged_at_display || '') + '</td><td>' +
                    ((r.student && r.student.name) || '—') +
                    (r.student && r.student.admission_number ? (' <small class="text-muted">(' + r.student.admission_number + ')</small>') : '') +
                    '</td><td>' + (r.pass_code || '—') + '</td></tr>';
            }).join('');
        }
        showModal('viewTripModal');
    }

    function renderAccepted(rows) {
        document.getElementById('acceptCount').textContent = rows.length;
        const body = document.getElementById('acceptListBody');
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="3" class="text-muted text-center py-3">None yet</td></tr>';
            return;
        }
        body.innerHTML = rows.map(function(r) {
            return '<tr><td>' + (r.logged_at_display || '') + '</td><td>' +
                ((r.student && r.student.name) || '—') +
                (r.student && r.student.admission_number ? (' <small class="text-muted">(' + r.student.admission_number + ')</small>') : '') +
                '</td><td>' + (r.pass_code || '—') + '</td></tr>';
        }).join('');
    }

    async function searchAcceptStudents() {
        const q = (document.getElementById('acceptSearchQ').value || '').trim();
        const status = document.getElementById('acceptSearchStatus');
        const box = document.getElementById('acceptSearchResults');
        if (q.length < 2) {
            status.textContent = '';
            box.classList.add('d-none');
            return;
        }
        status.textContent = 'Searching…';
        const params = new URLSearchParams({ q: q });
        if (activeTripRouteId) params.set('transport_route_id', activeTripRouteId);
        const res = await fetch(searchUrl + '?' + params.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        if (!json.success) {
            status.textContent = json.message || 'No matches';
            box.classList.add('d-none');
            return;
        }
        const matches = json.data.matches || [];
        status.textContent = matches.length + ' found — click one';
        box.innerHTML = matches.map(function(m) {
            const pay = m.payment_status || '—';
            const isPaid = String(pay).toLowerCase() === 'paid';
            const payCls = isPaid ? 'text-success fw-bold' : 'text-danger fw-bold';
            const rowCls = isPaid ? 'is-paid' : 'is-unpaid';
            const block = !m.can_board ? (' <span class="text-danger">(' + (m.block_reason || 'blocked') + ')</span>') : '';
            return '<button type="button" class="list-group-item list-group-item-action ' + rowCls + '" data-reg="' + m.registration_id + '" data-paid="' + (isPaid ? '1' : '0') + '">' +
                '<strong>' + ((m.student && m.student.name) || '—') + '</strong>' + block +
                '<div class="small text-muted">' +
                [m.student && m.student.admission_number, m.pass_code, m.route && m.route.name].filter(Boolean).join(' · ') +
                ' · <span class="' + payCls + '">Fee: ' + pay + '</span></div></button>';
        }).join('');
        box.classList.remove('d-none');
        box.querySelectorAll('[data-reg]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = parseInt(btn.getAttribute('data-reg'), 10);
                const m = matches.find(function(x) { return x.registration_id === id; });
                if (!m) return;
                if (!m.can_board) {
                    alertBox('acceptAlert', 'danger', m.block_reason
                        ? ('Cannot accept: ' + m.block_reason)
                        : 'Student cannot board (pass or payment).');
                }
                document.getElementById('acceptRegistrationId').value = m.registration_id;
                document.getElementById('acceptSelectedName').textContent = (m.student && m.student.name) || '—';
                document.getElementById('acceptSelectedMeta').textContent = [
                    m.student && m.student.admission_number,
                    m.route && m.route.name,
                    m.pass_code,
                    'Fee: ' + (m.payment_status || '—')
                ].filter(Boolean).join(' · ');
                const selectedBox = document.getElementById('acceptSelectedBox');
                selectedBox.classList.toggle('is-paid', String(m.payment_status || '').toLowerCase() === 'paid');
                selectedBox.classList.remove('d-none');
                // Hide search list so selected student is not shown twice
                box.classList.add('d-none');
                box.innerHTML = '';
                status.textContent = 'Selected — ready to accept';
            });
        });
        if (matches.length === 1) box.querySelector('.list-group-item')?.click();
    }

    async function acceptStudent(opts) {
        opts = opts || {};
        if (acceptBusy || !activeTripId) return;
        let payload = {
            transport_trip_id: parseInt(activeTripId, 10),
            transport_route_id: activeTripRouteId ? parseInt(activeTripRouteId, 10) : null,
            event_type: 'board',
            source: opts.fromCamera ? 'qr' : 'manual'
        };
        let url = storeUrl;
        if (opts.pass) {
            url = scanUrl;
            payload.pass_code = opts.pass.charAt(0) === '{' ? null : opts.pass;
            payload.qr = opts.pass.charAt(0) === '{' ? opts.pass : null;
            payload.source = 'qr';
        } else {
            const regId = document.getElementById('acceptRegistrationId').value;
            if (!regId) {
                alertBox('acceptAlert', 'danger', 'Select a student or scan a PASS.');
                return;
            }
            payload.registration_id = parseInt(regId, 10);
        }

        const btn = document.getElementById('btnAcceptStudent');
        const prevHtml = btn ? btn.innerHTML : '';
        acceptBusy = true;
        if (btn && !opts.fromCamera) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Checking…';
        }
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (!json.success) {
                alertBox('acceptAlert', 'danger', json.message || 'Failed');
                if (window.Swal) {
                    Swal.fire({ icon: 'error', title: 'Not accepted', text: json.message || 'Failed', confirmButtonColor: '#940000' });
                }
                return;
            }
            alertBox('acceptAlert', json.duplicate ? 'warning' : 'success', json.message || 'Done');
            if (btn && !opts.fromCamera && !json.duplicate) {
                btn.innerHTML = '<i class="fa fa-check"></i> Done';
            }
            if (window.Swal) {
                Swal.fire({
                    icon: json.duplicate ? 'info' : 'success',
                    title: json.duplicate ? 'Already recorded' : 'Done',
                    text: json.message || 'Student accepted.',
                    confirmButtonColor: '#940000',
                    timer: json.duplicate ? 1800 : 1400
                });
            }
            document.getElementById('acceptRegistrationId').value = '';
            document.getElementById('acceptSelectedBox').classList.add('d-none');
            document.getElementById('acceptSearchQ').value = '';
            document.getElementById('acceptPass').value = '';
            document.getElementById('acceptSearchResults').classList.add('d-none');
            openAccept(activeTripId);
            loadTrips();
            loadOnBus();
            loadLogs();
        } finally {
            setTimeout(function() {
                acceptBusy = false;
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = prevHtml || '<i class="fa fa-check"></i> Accept on bus';
                }
            }, 900);
        }
    }

    async function startAcceptCamera() {
        if (typeof Html5Qrcode === 'undefined') return;
        if (acceptCamOn) return;
        if (!acceptQr) acceptQr = new Html5Qrcode('acceptQrReader');
        try {
            await acceptQr.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 200, height: 200 } },
                function(text) {
                    document.getElementById('acceptPass').value = text;
                    acceptStudent({ pass: text, fromCamera: true });
                },
                function() {}
            );
            acceptCamOn = true;
            document.getElementById('btnAcceptCamera').textContent = 'Stop camera';
        } catch (e) {
            try {
                const cams = await Html5Qrcode.getCameras();
                if (cams && cams[0]) {
                    await acceptQr.start(cams[0].id, { fps: 10, qrbox: { width: 200, height: 200 } }, function(text) {
                        document.getElementById('acceptPass').value = text;
                        acceptStudent({ pass: text, fromCamera: true });
                    }, function() {});
                    acceptCamOn = true;
                    document.getElementById('btnAcceptCamera').textContent = 'Stop camera';
                }
            } catch (e2) {}
        }
    }

    async function stopAcceptCamera() {
        try {
            if (acceptQr && acceptCamOn) {
                await acceptQr.stop();
                await acceptQr.clear();
            }
        } catch (e) {}
        acceptCamOn = false;
        const btn = document.getElementById('btnAcceptCamera');
        if (btn) btn.textContent = 'Start camera';
    }

    function eventBadge(type) {
        return type === 'board' ? '<span class="badge badge-board">BOARD</span>' : '<span class="badge badge-alight">ALIGHT</span>';
    }

    async function loadLogs() {
        const params = new URLSearchParams();
        params.set('date', document.getElementById('filterDate').value || today);
        ['filterVehicle:vehicle_id', 'filterRoute:route_id', 'filterEvent:event_type', 'filterDirection:direction'].forEach(function(pair) {
            const parts = pair.split(':');
            const val = document.getElementById(parts[0])?.value;
            if (val) params.set(parts[1], val);
        });
        const q = document.getElementById('filterQ')?.value.trim();
        if (q) params.set('q', q);
        const res = await fetch(listUrl + '?' + params.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        const body = document.getElementById('logBody');
        if (!json.success) {
            body.innerHTML = '<tr><td colspan="7" class="text-danger text-center py-4">' + (json.message || 'Failed') + '</td></tr>';
            return;
        }
        const logs = json.data.logs || [];
        document.getElementById('logCount').textContent = logs.length + ' records';
        document.getElementById('statBoarded').textContent = json.data.summary.boarded ?? 0;
        if (!logs.length) {
            body.innerHTML = '<tr><td colspan="7" class="text-muted text-center py-4">No boarding records.</td></tr>';
            return;
        }
        body.innerHTML = logs.map(function(row) {
            return '<tr><td>' + (row.logged_at_display || '') + '</td><td>' + eventBadge(row.event_type) + '</td><td>' +
                ((row.student && row.student.name) || '—') + '</td><td>' + (row.vehicle ? row.vehicle.label : '—') +
                '</td><td>' + (row.route ? row.route.name : '—') + '</td><td class="text-capitalize">' +
                (row.direction || '') + '</td><td class="text-uppercase small">' + (row.source || '') + '</td></tr>';
        }).join('');
    }

    function onBusDate() {
        return document.getElementById('onBusFilterDate')?.value
            || document.getElementById('tripFilterDate')?.value
            || document.getElementById('filterDate')?.value
            || today;
    }

    function journeyBadge(g) {
        const status = g.journey_status || 'parked';
        const label = g.journey_label || status;
        return '<div class="sx-journey sx-j-' + status + '">' +
            '<div class="sx-bus-track" title="' + label + '">' +
            '<div class="sx-road-line"></div>' +
            '<div class="sx-bus-car"><div class="body"></div><div class="wheel w1"></div><div class="wheel w2"></div></div>' +
            '</div>' +
            '<div class="sx-journey-meta"><span class="sx-journey-label">' + label + '</span></div></div>';
    }

    function renderStudentGroups(groups, opts) {
        opts = opts || {};
        if (!groups || !groups.length) return '<div class="text-muted py-2">None right now</div>';
        return groups.map(function(g) {
            const cap = (g.count || 0) + (g.capacity != null ? (' / ' + g.capacity) : '');
            const rows = (g.students || []).map(function(s) {
                return '<tr><td>' + (s.logged_at_display || '') + '</td><td>' +
                    ((s.student && s.student.name) || '—') +
                    (s.student && s.student.admission_number ? (' <small class="text-muted">(' + s.student.admission_number + ')</small>') : '') +
                    '</td><td>' + (s.route ? s.route.name : '—') +
                    '</td><td class="text-capitalize">' + (s.direction || '') + '</td></tr>';
            }).join('');
            const emptyStudents = !(g.students && g.students.length)
                ? '<div class="text-muted small px-2 py-2">No students accepted yet</div>'
                : ('<div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Time</th><th>Student</th><th>Route</th><th>Direction</th></tr></thead><tbody>' +
                    rows + '</tbody></table></div>');
            return '<div class="sx-onbus-card"><div class="hd">' +
                '<div><strong>' + (g.vehicle_label || 'Vehicle') + '</strong>' +
                (g.route_name ? (' <span class="small text-muted">· ' + g.route_name + '</span>') : '') +
                (g.trip && g.trip.direction ? (' <span class="small text-muted text-capitalize">· ' + g.trip.direction + '</span>') : '') +
                '<div class="small text-muted mt-1">On board: ' + cap + '</div></div>' +
                (opts.showJourney !== false ? journeyBadge(g) : '<span class="badge bg-secondary">' + (g.count || 0) + '</span>') +
                '</div><div class="bd">' + emptyStudents + '</div></div>';
        }).join('');
    }

    async function loadOnBus() {
        const date = onBusDate();
        const res = await fetch(onBusUrl + '?date=' + encodeURIComponent(date), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        if (!json.success) {
            document.getElementById('onBusGroups').innerHTML = '<div class="text-danger py-2">' + (json.message || 'Failed') + '</div>';
            return;
        }
        document.getElementById('onBusCount').textContent = json.data.summary.on_bus ?? 0;
        document.getElementById('alightedCount').textContent = json.data.summary.alighted ?? 0;
        const activeEl = document.getElementById('activeTripsCount');
        if (activeEl) activeEl.textContent = json.data.summary.active_trips ?? 0;
        document.getElementById('statOnBus').textContent = json.data.summary.on_bus ?? 0;
        document.getElementById('onBusGroups').innerHTML = renderStudentGroups(json.data.on_bus, { showJourney: true });
        document.getElementById('alightedGroups').innerHTML = renderStudentGroups(json.data.alighted, { showJourney: false });
    }

    function ensureLiveMap() {
        if (liveMapReady || typeof L === 'undefined') return liveMap;
        const el = document.getElementById('liveMap');
        if (!el) return null;
        liveMap = L.map(el, { zoomControl: true }).setView([-6.3690, 34.8888], 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(liveMap);
        liveMapReady = true;
        setTimeout(function() { try { liveMap.invalidateSize(); } catch (e) {} }, 200);
        return liveMap;
    }

    function updateLiveMap(markers) {
        const map = ensureLiveMap();
        if (!map) return;
        const seen = {};
        const bounds = [];
        (markers || []).forEach(function(m) {
            if (m.latitude == null || m.longitude == null) return;
            const id = String(m.vehicle_id);
            seen[id] = true;
            const latLng = [m.latitude, m.longitude];
            bounds.push(latLng);
            const popup = '<strong>' + (m.label || 'Vehicle') + '</strong><br>' +
                (m.route ? (m.route + '<br>') : '') +
                'On bus: ' + (m.on_bus_count || 0) + '<br>' +
                (m.recorded_at_display || m.recorded_at || '') +
                (m.is_tracking ? '<br><span style="color:#198754;font-weight:700;">LIVE</span>' : '');
            if (liveMarkers[id]) {
                liveMarkers[id].setLatLng(latLng);
                liveMarkers[id].setPopupContent(popup);
            } else {
                liveMarkers[id] = L.marker(latLng).addTo(map).bindPopup(popup);
            }
        });
        Object.keys(liveMarkers).forEach(function(id) {
            if (!seen[id]) {
                map.removeLayer(liveMarkers[id]);
                delete liveMarkers[id];
            }
        });
        if (bounds.length === 1) {
            map.setView(bounds[0], 15);
        } else if (bounds.length > 1) {
            try { map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 }); } catch (e) {}
        }
        setTimeout(function() { try { map.invalidateSize(); } catch (e) {} }, 120);
    }

    async function loadLive() {
        const res = await fetch(liveUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
        const json = await res.json();
        const body = document.getElementById('liveBody');
        if (!json.success) {
            body.innerHTML = '<tr><td colspan="6" class="text-danger text-center py-4">' + (json.message || 'Failed') + '</td></tr>';
            return;
        }
        const vehiclesLive = json.data.vehicles || [];
        const markers = json.data.markers || [];
        updateLiveMap(markers);
        const upd = document.getElementById('liveUpdatedAt');
        if (upd) upd.textContent = 'Updated ' + (json.data.server_time || new Date().toLocaleTimeString());
        if (!vehiclesLive.length) {
            body.innerHTML = '<tr><td colspan="6" class="text-muted text-center py-4">No active vehicles.</td></tr>';
            return;
        }
        body.innerHTML = vehiclesLive.map(function(v) {
            const loc = v.location;
            return '<tr><td><strong>' + (v.label || '') + '</strong></td><td>' + (v.route ? v.route.name : '—') +
                '</td><td>' + (v.on_bus_count || 0) + '</td><td>' +
                (v.is_tracking
                    ? '<span class="sx-live-badge">LIVE</span>'
                    : '<span class="sx-live-badge off">Idle</span>') +
                '</td><td>' +
                (loc ? (Number(loc.latitude).toFixed(5) + ', ' + Number(loc.longitude).toFixed(5)) : '—') +
                '</td><td>' + (loc ? (loc.recorded_at_display || loc.recorded_at) : 'No ping yet') +
                '</td></tr>';
        }).join('');
    }

    document.getElementById('openCreateTripBtn')?.addEventListener('click', openCreateTrip);
    document.getElementById('openCreateTripBtn2')?.addEventListener('click', openCreateTrip);
    document.getElementById('tripRoute')?.addEventListener('change', fillTripVehicles);
    document.getElementById('tripVehicle')?.addEventListener('change', function() {
        const v = vehicles.find(function(x) { return String(x.id) === String(document.getElementById('tripVehicle').value); });
        updateVehicleMeta(v || null);
    });
    function syncStartAtDisplay() {
        const el = document.getElementById('tripStartAt');
        const disp = document.getElementById('tripStartAtDisplay');
        if (!el || !disp) return;
        if (!el.value) {
            disp.textContent = '—';
            return;
        }
        const d = new Date(el.value);
        if (isNaN(d.getTime())) {
            disp.textContent = el.value;
            return;
        }
        disp.textContent = pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear()
            + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
    }
    function openStartAtPicker() {
        const el = document.getElementById('tripStartAt');
        if (!el) return;
        try {
            if (typeof el.showPicker === 'function') el.showPicker();
            else { el.style.pointerEvents = 'auto'; el.focus(); el.click(); }
        } catch (e) {
            el.style.pointerEvents = 'auto';
            el.focus();
        }
    }
    document.getElementById('tripStartAtIcon')?.addEventListener('click', openStartAtPicker);
    document.getElementById('tripStartAtIcon')?.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            openStartAtPicker();
        }
    });
    document.getElementById('tripStartAt')?.addEventListener('change', syncStartAtDisplay);
    document.getElementById('btnCreateTrip')?.addEventListener('click', createTrip);
    document.getElementById('btnReloadTrips')?.addEventListener('click', loadTrips);
    document.getElementById('tripFilterDate')?.addEventListener('change', loadTrips);
    document.getElementById('btnReloadOnBus')?.addEventListener('click', loadOnBus);
    document.getElementById('onBusFilterDate')?.addEventListener('change', loadOnBus);
    document.getElementById('btnReloadLive')?.addEventListener('click', loadLive);
    document.getElementById('btnReload')?.addEventListener('click', loadLogs);
    document.getElementById('btnAcceptStudent')?.addEventListener('click', function() { acceptStudent({}); });
    document.getElementById('btnCompleteTrip')?.addEventListener('click', function() {
        if (activeTripId) completeTrip(activeTripId);
    });
    document.getElementById('btnAcceptCamera')?.addEventListener('click', function() {
        if (acceptCamOn) stopAcceptCamera();
        else startAcceptCamera();
    });
    document.getElementById('acceptSearchQ')?.addEventListener('input', function() {
        clearTimeout(acceptSearchTimer);
        acceptSearchTimer = setTimeout(searchAcceptStudents, 280);
    });
    document.getElementById('acceptPass')?.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const pass = document.getElementById('acceptPass').value.trim();
            if (pass) acceptStudent({ pass: pass });
        }
    });

    document.getElementById('acceptModal')?.addEventListener('hidden.bs.modal', stopAcceptCamera);
    document.getElementById('tab-trips-btn')?.addEventListener('shown.bs.tab', loadTrips);
    document.getElementById('tab-onbus-btn')?.addEventListener('shown.bs.tab', function() {
        loadOnBus();
    });
    document.getElementById('tab-live-btn')?.addEventListener('shown.bs.tab', function() {
        ensureLiveMap();
        loadLive();
        setTimeout(function() { try { liveMap && liveMap.invalidateSize(); } catch (e) {} }, 250);
    });
    document.getElementById('tab-records-btn')?.addEventListener('shown.bs.tab', loadLogs);
    ['filterDate', 'filterVehicle', 'filterRoute', 'filterEvent', 'filterDirection'].forEach(function(id) {
        document.getElementById(id)?.addEventListener('change', function() {
            loadLogs();
            loadTrips();
            if (id === 'filterDate') {
                const d = document.getElementById('filterDate')?.value;
                if (d && document.getElementById('onBusFilterDate')) document.getElementById('onBusFilterDate').value = d;
            }
            loadOnBus();
        });
    });
    let qTimer = null;
    document.getElementById('filterQ')?.addEventListener('input', function() {
        clearTimeout(qTimer);
        qTimer = setTimeout(loadLogs, 350);
    });

    loadTrips();
    loadOnBus();
    loadLogs();
    setInterval(tickCountdowns, 1000);
    tripsPoll = setInterval(function() {
        if (document.getElementById('tabTrips')?.classList.contains('active') ||
            document.getElementById('tabOverview')?.classList.contains('active')) {
            loadTrips();
        }
    }, 20000);
    onBusPoll = setInterval(function() {
        if (document.getElementById('tabOnBus')?.classList.contains('active') ||
            document.getElementById('tabOverview')?.classList.contains('active')) {
            loadOnBus();
        }
    }, 8000);
    livePoll = setInterval(function() {
        if (document.getElementById('tabLive')?.classList.contains('active')) {
            loadLive();
        }
    }, 5000);
})();
</script>
@endpush
