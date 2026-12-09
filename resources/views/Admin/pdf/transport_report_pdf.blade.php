<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transport Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; color: #940000; margin: 0 0 6px; }
        .meta { color: #555; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; }
        th { background: #f5f5f5; }
        .kpi { width: 100%; margin-bottom: 12px; }
        .kpi td { border: 1px solid #ddd; width: 25%; }
        .lbl { font-size: 9px; color: #666; text-transform: uppercase; }
        .val { font-size: 13px; font-weight: bold; color: #940000; }
    </style>
</head>
<body>
@php
    $s = $payload['summary'];
    $money = fn ($n) => 'TZS ' . number_format((float) $n, 0);
    $title = $reportTypes[$filters['report']] ?? 'Transport Report';
@endphp
<h1>{{ $schoolName }} — {{ $title }}</h1>
<div class="meta">
    Generated: {{ $generatedAt }}
    @if(!empty($filters['date_from']) || !empty($filters['date_to']))
        · Period: {{ $filters['date_from'] ?: '…' }} to {{ $filters['date_to'] ?: '…' }}
    @endif
</div>

<table class="kpi">
    <tr>
        <td><div class="lbl">Income</div><div class="val">{{ $money($s['income']) }}</div></td>
        <td><div class="lbl">Expenses</div><div class="val">{{ $money($s['expenses']) }}</div></td>
        <td><div class="lbl">Profit / Loss</div><div class="val">{{ $money($s['profit']) }}</div></td>
        <td><div class="lbl">Collection</div><div class="val">{{ $s['collection_pct'] }}%</div></td>
    </tr>
    <tr>
        <td><div class="lbl">Students</div><div class="val">{{ (int)$s['students'] }}</div></td>
        <td><div class="lbl">Outstanding</div><div class="val">{{ $money($s['outstanding']) }}</div></td>
        <td><div class="lbl">Drivers</div><div class="val">{{ (int)$s['workers'] }}</div></td>
        <td><div class="lbl">Expected</div><div class="val">{{ $money($s['expected']) }}</div></td>
    </tr>
</table>

@if(!empty($payload['by_route']))
    <h1 style="font-size:13px;margin-top:16px;">By route</h1>
    <table>
        <thead>
            <tr>
                <th>Route</th><th>Students</th><th>Expected</th><th>Paid</th><th>Outstanding</th><th>%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payload['by_route'] as $row)
                <tr>
                    <td>{{ $row['route_name'] }}</td>
                    <td>{{ $row['students'] }}</td>
                    <td>{{ $money($row['expected']) }}</td>
                    <td>{{ $money($row['paid']) }}</td>
                    <td>{{ $money($row['outstanding']) }}</td>
                    <td>{{ $row['collection_pct'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if(in_array($filters['report'], ['expenses', 'profit_loss'], true))
    <h1 style="font-size:13px;margin-top:16px;">Expenses</h1>
    <p style="margin:0 0 8px;">Period total: <strong>{{ $money($s['expenses']) }}</strong></p>
    <table>
        <thead><tr><th>Date</th><th>Route</th><th>Category</th><th>Description</th><th>Status</th><th>Amount</th></tr></thead>
        <tbody>
            @forelse($payload['expenses'] as $e)
                <tr>
                    <td>{{ $e['date_display'] }}</td>
                    <td>{{ $e['route_name'] ?? '—' }}</td>
                    <td>{{ $e['category'] }}</td>
                    <td>{{ $e['description'] }}</td>
                    <td>{{ $e['status'] ?? '—' }}</td>
                    <td>{{ $money($e['amount']) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No expenses</td></tr>
            @endforelse
        </tbody>
        @if(count($payload['expenses']))
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align:right;font-weight:bold;">Total</td>
                    <td style="font-weight:bold;">{{ $money($s['expenses']) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endif

@if($filters['report'] === 'outstanding')
    <h1 style="font-size:13px;margin-top:16px;">Outstanding</h1>
    <table>
        <thead><tr><th>Student</th><th>Route</th><th>Expected</th><th>Paid</th><th>Balance</th></tr></thead>
        <tbody>
            @forelse($payload['outstanding'] as $r)
                <tr>
                    <td>{{ $r['student'] }}</td>
                    <td>{{ $r['route'] }}</td>
                    <td>{{ $money($r['expected']) }}</td>
                    <td>{{ $money($r['paid']) }}</td>
                    <td>{{ $money($r['balance']) }}</td>
                </tr>
            @empty
                <tr><td colspan="5">None</td></tr>
            @endforelse
        </tbody>
    </table>
@endif

@if($filters['report'] === 'workers')
    <h1 style="font-size:13px;margin-top:16px;">Workers</h1>
    <table>
        <thead><tr><th>Vehicle</th><th>Route</th><th>Driver</th><th>Phone</th><th>Salary</th></tr></thead>
        <tbody>
            @foreach($payload['workers'] as $w)
                <tr>
                    <td>{{ $w['vehicle'] }}</td>
                    <td>{{ $w['route'] }}</td>
                    <td>{{ $w['driver_name'] }}</td>
                    <td>{{ $w['driver_phone'] }}</td>
                    <td>{{ $w['salary'] !== null ? $money($w['salary']) : 'Not set' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
</body>
</html>
