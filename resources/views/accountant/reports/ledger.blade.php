@extends('layouts.admin_corp')
@section('title', 'Ledger Book - ShuleXpert')
@section('page_title', 'Ledger Book')
@section('page_breadcrumb', 'Accountant / Financial Reports')

@push('styles')
<style>
    .sx-led-page, .sx-led-page .btn, .sx-led-page .form-control, .sx-led-page .form-select, .sx-led-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-led-page .fa { font-family: FontAwesome !important; }
    .sx-led-page, .sx-led-page label, .sx-led-page p, .sx-led-page td, .sx-led-page th, .sx-led-page h2, .sx-led-page h3 { color: #000; }
    .sx-led-page .btn, .sx-led-page .form-control, .sx-led-page .form-select, .sx-led-page .card { border-radius: 0 !important; }
    .sx-led-toolbar, .sx-led-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        margin-bottom: 1.25rem;
    }
    .sx-led-toolbar { padding: 1rem 1.15rem; }
    .sx-led-toolbar-row { display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:0.85rem; }
    .sx-led-toolbar .section-title { font-weight:700; font-size:1.05rem; margin:0 0 0.2rem; }
    .sx-led-toolbar .section-hint { font-size:0.82rem; margin:0; }
    .sx-led-btns { display:flex; flex-wrap:wrap; gap:0.45rem; align-items:center; }
    .sx-led-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-led-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:0.85rem; margin-bottom:1.25rem; }
    @media (max-width:767.98px){ .sx-led-stats { grid-template-columns:1fr; } }
    .sx-led-stat { background:#fff; border:1px solid #f0e4e4; border-top:4px solid #940000; padding:0.9rem 1rem; }
    .sx-led-stat .stat-label { display:block; font-size:0.7rem; font-weight:800; letter-spacing:0.06em; text-transform:uppercase; color:#940000; margin-bottom:0.25rem; }
    .sx-led-stat .stat-value { font-size:1.2rem; font-weight:800; margin:0; }
    .sx-led-page .btn-primary-custom { background:#940000 !important; border-color:#940000 !important; color:#fff !important; font-weight:700; }
    .sx-led-page .btn-outline-secondary { border-color:#ddd !important; color:#000 !important; background:#fff !important; font-weight:700; }
    .sx-led-page .btn-outline-danger { border-color:#dc3545 !important; color:#dc3545 !important; background:#fff !important; font-weight:700; }
    .sx-led-page .table thead th { background:#fcf7f7 !important; color:#940000 !important; font-weight:800; font-size:0.72rem; text-transform:uppercase; }
    .sx-led-badge-in { background:#d1e7dd; color:#0f5132; font-size:0.7rem; font-weight:800; padding:0.2rem 0.45rem; }
    .sx-led-badge-ex { background:#f8d7da; color:#842029; font-size:0.7rem; font-weight:800; padding:0.2rem 0.45rem; }
    .sx-led-page .form-control, .sx-led-page .form-select { min-height:38px; border:1px solid #d4caca; font-weight:600; color:#000 !important; }
</style>
@endpush

@section('content')
<div class="sx-led-page">
    <div class="sx-led-toolbar">
        <div class="sx-led-toolbar-row">
            <div>
                <h2 class="section-title">Ledger Book</h2>
                <p class="section-hint">Chronological income &amp; expense journal with running balance.</p>
            </div>
            <div class="sx-led-btns">
                <a href="{{ route('accountant.reports.index', ['year' => $year]) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Reports Hub
                </a>
                <a href="{{ route('accountant.reports.ledger_pdf', ['from' => $from, 'to' => $to, 'year' => $year]) }}" class="btn btn-outline-danger btn-sm">
                    <i class="fa fa-file-pdf-o"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    <div class="sx-led-panel">
        <div class="sx-led-panel-body">
            <form method="GET" action="{{ route('accountant.reports.ledger') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label fw-bold">Year</label>
                    <select name="year" class="form-select" onchange="this.form.from.value=this.value+'-01-01'; this.form.to.value=this.value+'-12-31';">
                        @foreach($availableYears as $y)
                            <option value="{{ $y }}" {{ (int)$year === (int)$y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">From</label>
                    <input type="date" name="from" class="form-control" value="{{ $from }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">To</label>
                    <input type="date" name="to" class="form-control" value="{{ $to }}" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fa fa-filter"></i> Apply Period
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-led-stats">
        <div class="sx-led-stat">
            <span class="stat-label">Total Credits (Income)</span>
            <p class="stat-value text-success">{{ number_format($totalCredit, 2) }}</p>
        </div>
        <div class="sx-led-stat">
            <span class="stat-label">Total Debits (Expenses)</span>
            <p class="stat-value text-danger">{{ number_format($totalDebit, 2) }}</p>
        </div>
        <div class="sx-led-stat">
            <span class="stat-label">Closing Balance</span>
            <p class="stat-value" style="color:{{ $closingBalance >= 0 ? '#198754' : '#dc3545' }}">{{ number_format($closingBalance, 2) }}</p>
        </div>
    </div>

    <div class="sx-led-panel">
        <div class="sx-led-panel-body">
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Ref</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                            <th class="text-end">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                                <td><code>{{ $entry->ref }}</code></td>
                                <td>
                                    @if($entry->type === 'Income')
                                        <span class="sx-led-badge-in">Income</span>
                                    @else
                                        <span class="sx-led-badge-ex">Expense</span>
                                    @endif
                                </td>
                                <td>{{ $entry->category }}</td>
                                <td>{{ $entry->description }}</td>
                                <td class="text-end">{{ $entry->debit > 0 ? number_format($entry->debit, 2) : '—' }}</td>
                                <td class="text-end">{{ $entry->credit > 0 ? number_format($entry->credit, 2) : '—' }}</td>
                                <td class="text-end fw-bold">{{ number_format($entry->balance, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No ledger entries for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($entries->count())
                    <tfoot>
                        <tr style="background:#fcf7f7;font-weight:800;">
                            <td colspan="5" class="text-end">Totals</td>
                            <td class="text-end">{{ number_format($totalDebit, 2) }}</td>
                            <td class="text-end">{{ number_format($totalCredit, 2) }}</td>
                            <td class="text-end">{{ number_format($closingBalance, 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
