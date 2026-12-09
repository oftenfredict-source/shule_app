@extends('layouts.admin_corp')
@section('title', 'Transport Reports - ShuleXpert')
@section('page_title', 'Transport Reports')
@section('page_breadcrumb', 'Services')
@section('page_actions')
    <a href="{{ route('admin.transport.boarding') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:0;">Boarding</a>
    <a href="{{ route('admin.transport.students') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:0;">Students</a>
    <a href="{{ route('admin.transport.setup') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:0;">Setup</a>
@endsection
@section('content')

@php
    $f = $filters;
    $s = $payload['summary'];
    $d = $payload['daily'] ?? null;
    $money = fn ($n) => 'TZS ' . number_format((float) $n, 0);
    $reportLabel = $reportTypes[$f['report']] ?? 'Report';
    $yearLabel = $selectedYear ? ($selectedYear->year_name ?: $selectedYear->year) : '—';
@endphp

<style>
    .sx-tr-rep, .sx-tr-rep .btn, .sx-tr-rep .form-control, .sx-tr-rep .form-select, .sx-tr-rep .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-tr-rep, .sx-tr-rep label, .sx-tr-rep td, .sx-tr-rep th { color: #000; }
    .sx-tr-rep .card {
        border: 1px solid #e6e6e6;
        border-radius: 0.35rem;
        border-top: 4px solid #940000;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-tr-rep .btn, .sx-tr-rep .form-control, .sx-tr-rep .form-select { border-radius: 0 !important; }
    .sx-tr-rep .btn-primary-custom { background-color: #940000; border-color: #940000; color: #fff !important; }
    .sx-tr-rep .btn-primary-custom:hover { background-color: #b30000; border-color: #b30000; color: #fff !important; }
    .sx-tr-rep .btn-outline-pdf {
        color: #940000 !important;
        border-color: #940000 !important;
        background: #fff !important;
    }
    .sx-tr-rep .btn-outline-excel {
        color: #198754 !important;
        border-color: #198754 !important;
        background: #fff !important;
    }
    .sx-filter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 0.75rem 1rem;
        padding: 0.85rem 1rem;
        border-bottom: 2px solid #940000;
        background: #fff;
    }
    .sx-filter-bar .fld label {
        display: block;
        font-weight: 700;
        font-size: 0.82rem;
        margin-bottom: 0.25rem;
        color: #333;
    }
    .sx-filter-bar .fld .form-control,
    .sx-filter-bar .fld .form-select {
        min-width: 170px;
        height: 38px;
    }
    .sx-filter-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
    }
    .sx-daily-head {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        margin-bottom: 1rem;
    }
    .sx-daily-head .ico {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f3f5;
        color: #940000;
        font-size: 1.1rem;
    }
    .sx-daily-head h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: #111;
    }
    .sx-daily-head .sub {
        margin-top: 0.2rem;
        color: #6c757d;
        font-size: 0.9rem;
    }
    .sx-daily-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }
    .sx-daily-table th,
    .sx-daily-table td {
        padding: 0.7rem 0.85rem;
        border-bottom: 1px solid #ececec;
        vertical-align: middle;
    }
    .sx-daily-table thead th {
        background: #495057;
        color: #fff !important;
        font-weight: 700;
        border-bottom: 0;
    }
    .sx-daily-table .sec {
        background: #f1f3f5;
        font-weight: 800;
        font-size: 0.78rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #343a40 !important;
    }
    .sx-daily-table .num {
        text-align: right;
        font-weight: 650;
        white-space: nowrap;
    }
    .sx-daily-table .empty {
        text-align: center;
        color: #868e96;
        padding: 1.1rem;
    }
    .sx-section-title { font-weight: 700; font-size: 1.05rem; color: #940000; margin-bottom: 0.75rem; }
    .badge-paid { background: #198754; }
    .badge-partial { background: #e67700; }
    .badge-unpaid { background: #c92a2a; }
</style>

<div class="sx-tr-rep">
    <form method="GET" action="{{ route('admin.transport.reports') }}" id="transportReportForm" class="card">
        <input type="hidden" name="academic_yearID" value="{{ $f['academic_yearID'] }}">
        <div class="sx-filter-bar">
            <div class="fld">
                <label for="report">Select Report</label>
                <select name="report" id="report" class="form-select">
                    @foreach($reportTypes as $key => $label)
                        <option value="{{ $key }}" {{ $f['report'] === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="fld">
                <label for="date_from">From</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $f['date_from'] }}">
            </div>
            <div class="fld">
                <label for="date_to">To</label>
                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ $f['date_to'] }}">
            </div>
            <div class="fld">
                <label for="route_id">Route</label>
                <select name="route_id" id="route_id" class="form-select">
                    <option value="">All routes</option>
                    @foreach($routes as $r)
                        <option value="{{ $r->id }}" {{ (int)($f['route_id'] ?? 0) === (int)$r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sx-filter-actions">
                <button type="submit" class="btn btn-primary-custom">Submit</button>
            </div>
        </div>

        <div class="card-body">
            @if($f['report'] === 'daily' && $d)
                <div class="sx-daily-head">
                    <div class="ico"><i class="fa fa-bus"></i></div>
                    <div>
                        <h3>Transport Daily Report</h3>
                        <div class="sub">
                            {{ $f['period_caption'] ?? ($d['period_label'] ?? '') }}
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="sx-daily-table">
                        <thead>
                            <tr>
                                <th style="width:40%;"></th>
                                <th class="num">{{ $d['day_label'] }}</th>
                                <th class="num">{{ $d['period_label'] }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="sec" colspan="3">Transport operations</td></tr>
                            <tr>
                                <td>Students boarded</td>
                                <td class="num">{{ (int)($d['day']['boarded'] ?? $d['day']['orders']) }}</td>
                                <td class="num">{{ (int)($d['period']['boarded'] ?? $d['period']['orders']) }}</td>
                            </tr>
                            <tr>
                                <td>Trips run</td>
                                <td class="num">{{ (int)($d['day']['trips'] ?? 0) }}</td>
                                <td class="num">{{ (int)($d['period']['trips'] ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>New transport registrations</td>
                                <td class="num">{{ (int)($d['day']['new_registrations'] ?? 0) }}</td>
                                <td class="num">{{ (int)($d['period']['new_registrations'] ?? 0) }}</td>
                            </tr>

                            <tr><td class="sec" colspan="3">Transport fees</td></tr>
                            <tr>
                                <td>Expected fees (new regs)</td>
                                <td class="num">{{ $money($d['day']['expected_fees'] ?? $d['day']['gross_sales']) }}</td>
                                <td class="num">{{ $money($d['period']['expected_fees'] ?? $d['period']['gross_sales']) }}</td>
                            </tr>
                            <tr>
                                <td>Fees collected</td>
                                <td class="num">{{ $money($d['day']['fees_collected'] ?? $d['day']['collected']) }}</td>
                                <td class="num">{{ $money($d['period']['fees_collected'] ?? $d['period']['collected']) }}</td>
                            </tr>
                            <tr>
                                <td>Outstanding transport fees</td>
                                <td class="num">{{ $money($d['day']['outstanding']) }}</td>
                                <td class="num">{{ $money($d['period']['outstanding']) }}</td>
                            </tr>

                            <tr><td class="sec" colspan="3">Transport fee payments</td></tr>
                            @forelse($d['payments'] as $p)
                                <tr>
                                    <td>
                                        {{ $p['student'] }}
                                        @if($p['admission_number'])
                                            <span class="text-muted small">({{ $p['admission_number'] }})</span>
                                        @endif
                                        <div class="small text-muted">{{ $p['date'] }} · {{ $p['reference'] }}</div>
                                    </td>
                                    <td class="num">{{ $money($p['amount']) }}</td>
                                    <td class="num">—</td>
                                </tr>
                            @empty
                                <tr><td class="empty" colspan="3">No transport fee payments in this period.</td></tr>
                            @endforelse

                            <tr><td class="sec" colspan="3">Transport performance</td></tr>
                            <tr>
                                <td>Transport expenses</td>
                                <td class="num">{{ $money($d['day']['expenses'] ?? 0) }}</td>
                                <td class="num">{{ $money($d['period']['expenses'] ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>Transport profit / loss</td>
                                <td class="num">{{ $money($d['day']['profit']) }}</td>
                                <td class="num">{{ $money($d['period']['profit']) }}</td>
                            </tr>
                            <tr>
                                <td>Active transport students</td>
                                <td class="num">{{ (int)($d['day']['active_students'] ?? $s['students']) }}</td>
                                <td class="num">{{ (int)($d['period']['active_students'] ?? $s['students']) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="sx-section-title">{{ $reportLabel }}</div>

                @if(in_array($f['report'], ['income', 'profit_loss', 'collection'], true))
                    <div class="row g-2 mb-3">
                        <div class="col-md-3"><div class="border p-3 text-center"><div class="fw-bold text-success">{{ $money($s['income']) }}</div><div class="small text-muted">Income</div></div></div>
                        <div class="col-md-3"><div class="border p-3 text-center"><div class="fw-bold text-danger">{{ $money($s['expenses_approved'] ?? $s['expenses']) }}</div><div class="small text-muted">Approved expenses</div></div></div>
                        <div class="col-md-3"><div class="border p-3 text-center"><div class="fw-bold">{{ $money($s['profit']) }}</div><div class="small text-muted">Profit / Loss</div></div></div>
                        <div class="col-md-3"><div class="border p-3 text-center"><div class="fw-bold">{{ $s['collection_pct'] }}%</div><div class="small text-muted">Collection</div></div></div>
                    </div>
                @endif

                @if(in_array($f['report'], ['students_by_route', 'collection', 'income'], true))
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover">
                            <thead><tr><th>Route</th><th>Students</th><th>Expected</th><th>Paid</th><th>Outstanding</th><th>%</th></tr></thead>
                            <tbody>
                                @forelse($payload['by_route'] as $row)
                                    <tr>
                                        <td>{{ $row['route_name'] }}</td>
                                        <td>{{ $row['students'] }}</td>
                                        <td>{{ $money($row['expected']) }}</td>
                                        <td>{{ $money($row['paid']) }}</td>
                                        <td>{{ $money($row['outstanding']) }}</td>
                                        <td>{{ $row['collection_pct'] }}%</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-muted text-center">No data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif

                @if(in_array($f['report'], ['expenses', 'profit_loss'], true))
                    @if($f['report'] === 'expenses')
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <div class="border p-3 text-center">
                                    <div class="fw-bold text-danger">{{ $money($s['expenses']) }}</div>
                                    <div class="small text-muted">Total expenses</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border p-3 text-center">
                                    <div class="fw-bold">{{ count($payload['expenses']) }}</div>
                                    <div class="small text-muted">Expense records</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border p-3 text-center">
                                    <div class="fw-bold">{{ $f['route_id'] ? (optional($routes->firstWhere('id', (int)$f['route_id']))->name ?? 'Selected route') : 'All routes' }}</div>
                                    <div class="small text-muted">Route filter</div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Route</th>
                                    <th>Vehicle</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payload['expenses'] as $e)
                                    <tr>
                                        <td>{{ $e['date_display'] }}</td>
                                        <td>{{ $e['route_name'] ?? '—' }}</td>
                                        <td>{{ $e['vehicle_name'] ?? '—' }}</td>
                                        <td>{{ $e['category'] }}</td>
                                        <td>{{ $e['description'] }}</td>
                                        <td>{{ $e['status'] ?? '—' }}</td>
                                        <td class="text-end">{{ $money($e['amount']) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-muted text-center">No transport expenses in this period</td></tr>
                                @endforelse
                            </tbody>
                            @if(count($payload['expenses']))
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td colspan="6" class="text-end">Total</td>
                                        <td class="text-end text-danger">{{ $money($s['expenses']) }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                @endif

                @if($f['report'] === 'students')
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover">
                            <thead><tr><th>Student</th><th>Route</th><th>Expected</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($payload['students'] as $r)
                                    <tr>
                                        <td>{{ $r['student'] }}</td>
                                        <td>{{ $r['route'] }}</td>
                                        <td>{{ $money($r['expected']) }}</td>
                                        <td>{{ $money($r['paid']) }}</td>
                                        <td>{{ $money($r['balance']) }}</td>
                                        <td>{{ $r['payment_status'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-muted text-center">No students</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif

                @if($f['report'] === 'outstanding')
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover">
                            <thead><tr><th>Student</th><th>Route</th><th>Expected</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($payload['outstanding'] as $r)
                                    <tr>
                                        <td>{{ $r['student'] }}</td>
                                        <td>{{ $r['route'] }}</td>
                                        <td>{{ $money($r['expected']) }}</td>
                                        <td>{{ $money($r['paid']) }}</td>
                                        <td>{{ $money($r['balance']) }}</td>
                                        <td>{{ $r['payment_status'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-muted text-center">No outstanding balances</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif

                @if($f['report'] === 'workers')
                    <p class="small text-muted">Driver contacts from vehicles. Salaries are not set up yet.</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead><tr><th>Vehicle</th><th>Route</th><th>Driver</th><th>Phone</th><th>Salary</th></tr></thead>
                            <tbody>
                                @forelse($payload['workers'] as $w)
                                    <tr>
                                        <td>{{ $w['vehicle'] }}</td>
                                        <td>{{ $w['route'] }}</td>
                                        <td>{{ $w['driver_name'] }}</td>
                                        <td>{{ $w['driver_phone'] }}</td>
                                        <td>{{ $w['salary'] !== null ? $money($w['salary']) : 'Not set' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-muted text-center">No drivers</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </form>
</div>
@endsection
