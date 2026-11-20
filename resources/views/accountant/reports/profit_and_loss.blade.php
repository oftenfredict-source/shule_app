@extends('layouts.admin_corp')
@section('title', 'Profit & Loss - ShuleXpert')
@section('page_title', 'Profit & Loss')
@section('page_breadcrumb', 'Accountant / Financial Reports')

@push('styles')
<style>
    .sx-pl-page, .sx-pl-page .btn, .sx-pl-page .form-control, .sx-pl-page .form-select, .sx-pl-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-pl-page .fa { font-family: FontAwesome !important; }
    .sx-pl-page, .sx-pl-page label, .sx-pl-page p, .sx-pl-page td, .sx-pl-page th, .sx-pl-page h2, .sx-pl-page h3 { color: #000; }
    .sx-pl-page .btn, .sx-pl-page .form-control, .sx-pl-page .form-select { border-radius: 0 !important; }
    .sx-pl-toolbar, .sx-pl-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        margin-bottom: 1.25rem;
    }
    .sx-pl-toolbar { padding: 1rem 1.15rem; }
    .sx-pl-toolbar-row { display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:0.85rem; }
    .sx-pl-toolbar .section-title { font-weight:700; font-size:1.05rem; margin:0 0 0.2rem; }
    .sx-pl-toolbar .section-hint { font-size:0.82rem; margin:0; }
    .sx-pl-btns { display:flex; flex-wrap:wrap; gap:0.45rem; align-items:center; }
    .sx-pl-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-pl-panel-title { font-size:0.95rem; font-weight:800; margin:0 0 0.85rem; color:#940000; text-transform:uppercase; letter-spacing:0.04em; }
    .sx-pl-page .btn-primary-custom { background:#940000 !important; border-color:#940000 !important; color:#fff !important; font-weight:700; }
    .sx-pl-page .btn-outline-secondary { border-color:#ddd !important; color:#000 !important; background:#fff !important; font-weight:700; }
    .sx-pl-page .btn-outline-danger { border-color:#dc3545 !important; color:#dc3545 !important; background:#fff !important; font-weight:700; }
    .sx-pl-page .table thead th { background:#fcf7f7 !important; color:#940000 !important; font-weight:800; font-size:0.72rem; text-transform:uppercase; }
    .sx-pl-net {
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 1rem 1.15rem;
        background: #fcf7f7;
        display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:0.75rem;
        margin-top: 1rem;
    }
    .sx-pl-net .label { font-weight:800; text-transform:uppercase; letter-spacing:0.04em; font-size:0.85rem; }
    .sx-pl-net .value { font-size:1.45rem; font-weight:800; }
    .sx-pl-page .form-control, .sx-pl-page .form-select { min-height:38px; border:1px solid #d4caca; font-weight:600; color:#000 !important; }
</style>
@endpush

@section('content')
<div class="sx-pl-page">
    <div class="sx-pl-toolbar">
        <div class="sx-pl-toolbar-row">
            <div>
                <h2 class="section-title">Profit &amp; Loss Statement</h2>
                <p class="section-hint">
                    {{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
                </p>
            </div>
            <div class="sx-pl-btns">
                <a href="{{ route('accountant.reports.index', ['year' => $year]) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Reports Hub
                </a>
                <a href="{{ route('accountant.reports.profit_loss_pdf', ['from' => $from, 'to' => $to, 'year' => $year]) }}" class="btn btn-outline-danger btn-sm">
                    <i class="fa fa-file-pdf-o"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    <div class="sx-pl-panel">
        <div class="sx-pl-panel-body">
            <form method="GET" action="{{ route('accountant.reports.profit_loss') }}" class="row g-2 align-items-end">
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
                        <i class="fa fa-filter"></i> Generate Statement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="sx-pl-panel mb-0 h-100">
                <div class="sx-pl-panel-body">
                    <h3 class="sx-pl-panel-title"><i class="fa fa-arrow-up"></i> Income</h3>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($incomeRows as $row)
                                    <tr>
                                        <td>{{ $row->category }}</td>
                                        <td class="text-end">{{ number_format($row->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-muted text-center py-3">No income recorded.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr style="background:#fcf7f7;font-weight:800;">
                                    <td>Total Income</td>
                                    <td class="text-end text-success">{{ number_format($totalIncome, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="sx-pl-panel mb-0 h-100">
                <div class="sx-pl-panel-body">
                    <h3 class="sx-pl-panel-title"><i class="fa fa-arrow-down"></i> Expenses</h3>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenseRows as $row)
                                    <tr>
                                        <td>{{ $row->category }}</td>
                                        <td class="text-end">{{ number_format($row->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-muted text-center py-3">No approved expenses recorded.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr style="background:#fcf7f7;font-weight:800;">
                                    <td>Total Expenses</td>
                                    <td class="text-end text-danger">{{ number_format($totalExpenses, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sx-pl-net">
        <div class="label">
            {{ $netResult >= 0 ? 'Net Profit' : 'Net Loss' }}
        </div>
        <div class="value" style="color:{{ $netResult >= 0 ? '#198754' : '#dc3545' }}">
            {{ number_format(abs($netResult), 2) }}
            <small style="font-size:0.75rem;font-weight:700;color:#666;">TZS</small>
        </div>
    </div>
</div>
@endsection
