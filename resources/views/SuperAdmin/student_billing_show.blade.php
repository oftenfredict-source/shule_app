@extends('includes.superadmin_nav')
@section('page_title', $school->school_name.' — Billing')
@section('page_breadcrumb', __('superadmin.pages.student_billing'))

@section('content')
<style>
    .sx-bill, .sx-bill .btn, .sx-bill .form-control, .sx-bill .form-select, .sx-bill .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-bill, .sx-bill label, .sx-bill p, .sx-bill small, .sx-bill strong, .sx-bill td, .sx-bill th { color: #000; }
    .sx-bill .btn, .sx-bill .form-control, .sx-bill .form-select, .sx-bill .badge { border-radius: 0 !important; }
    .sx-bill-toolbar, .sx-bill-panel, .sx-bill-stat {
        background: #fff; border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,.04); margin-bottom: 1.15rem;
    }
    .sx-bill-toolbar { padding: 1rem 1.15rem; }
    .sx-bill-toolbar-row { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .85rem; }
    .sx-bill-toolbar h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 .25rem; }
    .sx-bill-toolbar p { font-size: .82rem; margin: 0; }
    .sx-bill-panel-head {
        padding: .85rem 1.15rem; border-bottom: 1px solid #f0e4e4; font-weight: 700;
        display: flex; flex-wrap: wrap; justify-content: space-between; gap: .75rem;
    }
    .sx-bill-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-bill-panel-body.no-pad { padding: 0; }
    .sx-bill-stat { padding: 1rem 1.1rem; height: 100%; }
    .sx-bill-stat .label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .sx-bill-stat .value { font-size: 1.35rem; font-weight: 800; color: #940000; margin-top: .25rem; }
    .sx-bill .btn-primary { background: #940000 !important; border-color: #940000 !important; font-weight: 700; }
    .sx-bill .btn-outline-primary { color: #940000; border-color: #940000; font-weight: 700; }
    .sx-bill .btn-outline-primary:hover, .sx-bill .btn-outline-primary.active { background: #940000; color: #fff; }
    .sx-bill .btn-secondary { background: #fff; border: 1px solid #ddd; color: #000; font-weight: 700; }
    .sx-bill .table thead th { background: #fafafa; font-weight: 700; white-space: nowrap; }
    .sx-bill-badge { display: inline-block; padding: .3em .65em; font-size: .72rem; font-weight: 800; text-transform: uppercase; border: 1px solid #f0e4e4; background: #fff5f5; color: #940000; }
    .sx-bill-badge.ok { background: #e8f5ee; color: #0f5132; border-color: #c3e6cb; }
    .sx-bill-badge.prorated { background: #fff8e6; color: #856404; border-color: #ffe8a1; }
    .sx-bill-muted { color: #333 !important; opacity: 1; }
    .sx-bill .pagination { margin: 0; }
    .sx-bill .page-link { color: #940000; border-radius: 0 !important; }
    .sx-bill .page-item.active .page-link { background: #940000; border-color: #940000; color: #fff; }
</style>

<div class="sx-bill">
    <div class="sx-bill-toolbar">
        <div class="sx-bill-toolbar-row">
            <div>
                <h2><i class="fi fi-rr-user" style="color:#940000;"></i> {{ $school->school_name }}</h2>
                <p>
                    {{ $frequency }}-month contract · TZS {{ number_format($rate) }} per completed {{ $cycleDays }}-day period
                    · as of <strong>{{ $asOf->format('d M Y') }}</strong>
                </p>
            </div>
            <div>
                <a href="{{ route('superadmin.student_billing', ['month' => $month, 'frequency' => $frequency]) }}" class="btn btn-secondary btn-sm">
                    <i class="fi fi-rr-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Active</div><div class="value">{{ number_format($summary->active_students ?? 0) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Billable</div><div class="value">{{ number_format($summary->billable_students ?? 0) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Chargeable Periods</div><div class="value">{{ number_format($summary->chargeable_cycles ?? 0) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Amount (TZS)</div><div class="value">{{ number_format($summary->estimated_amount ?? 0) }}</div></div></div>
        <div class="col-md-4"><div class="sx-bill-stat"><div class="label">1-Period (TZS {{ number_format($rate) }})</div><div class="value">{{ number_format($summary->students_1_cycle ?? 0) }}</div></div></div>
        <div class="col-md-4"><div class="sx-bill-stat"><div class="label">2-Period (TZS {{ number_format($rate * 2) }})</div><div class="value">{{ number_format($summary->students_2_cycles ?? 0) }}</div></div></div>
        <div class="col-md-4"><div class="sx-bill-stat"><div class="label">Full {{ $frequency }}-Period (TZS {{ number_format($rate * $frequency) }})</div><div class="value">{{ number_format($summary->students_full_frequency ?? 0) }}</div></div></div>
    </div>

    <div class="sx-bill-panel">
        <div class="sx-bill-panel-head">
            <span><i class="fi fi-rr-filter"></i> Filter Students</span>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-primary {{ !$filter ? 'active' : '' }}"
                   href="{{ route('superadmin.student_billing.show', ['schoolID' => $school->schoolID, 'month' => $month, 'frequency' => $frequency]) }}">All active</a>
                <a class="btn btn-sm btn-outline-primary {{ $filter === 'billable' ? 'active' : '' }}"
                   href="{{ route('superadmin.student_billing.show', ['schoolID' => $school->schoolID, 'month' => $month, 'frequency' => $frequency, 'filter' => 'billable']) }}">Billable</a>
                <a class="btn btn-sm btn-outline-primary {{ $filter === 'prorated' ? 'active' : '' }}"
                   href="{{ route('superadmin.student_billing.show', ['schoolID' => $school->schoolID, 'month' => $month, 'frequency' => $frequency, 'filter' => 'prorated']) }}">Prorated (1–{{ max(1, $frequency - 1) }})</a>
                <a class="btn btn-sm btn-outline-primary {{ $filter === 'excluded' ? 'active' : '' }}"
                   href="{{ route('superadmin.student_billing.show', ['schoolID' => $school->schoolID, 'month' => $month, 'frequency' => $frequency, 'filter' => 'excluded']) }}">Excluded</a>
            </div>
        </div>
        <div class="sx-bill-panel-body">
            <form method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <div class="col-md-3">
                    <label class="form-label">Month</label>
                    <input type="month" name="month" value="{{ $month }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Frequency</label>
                    <select name="frequency" class="form-select">
                        @foreach([1,2,3,4,6,12] as $f)
                            <option value="{{ $f }}" @selected((int) $frequency === $f)>{{ $f }} month{{ $f > 1 ? 's' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary" type="submit">Apply</button>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-bill-panel">
        <div class="sx-bill-panel-head">
            <span>
                <i class="fi fi-rr-list"></i>
                Active Students ({{ method_exists($students, 'total') ? number_format($students->total()) : $students->count() }})
            </span>
            <span class="sx-bill-muted small">
                Total line amount: TZS {{ number_format($studentsTotalAmount ?? $students->sum('amount')) }}
                @if(method_exists($students, 'currentPage'))
                    · page {{ $students->currentPage() }}/{{ max(1, $students->lastPage()) }}
                @endif
            </span>
        </div>
        <div class="sx-bill-panel-body no-pad">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Admission No.</th>
                            <th>Registration Date</th>
                            <th>Days</th>
                            <th>Completed</th>
                            <th>Charged</th>
                            <th>Amount (TZS)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $s)
                            <tr>
                                <td class="sx-bill-muted small">{{ method_exists($students, 'firstItem') ? ($students->firstItem() + $loop->index) : $loop->iteration }}</td>
                                <td><strong>{{ $s->name }}</strong></td>
                                <td>{{ $s->admission_number ?: '—' }}</td>
                                <td>{{ $s->registration_date ? \Carbon\Carbon::parse($s->registration_date)->format('d M Y') : '—' }}</td>
                                <td>{{ $s->days_registered }}</td>
                                <td>{{ $s->completed_cycles }}</td>
                                <td>{{ $s->chargeable_cycles }}/{{ $frequency }}</td>
                                <td><strong>{{ number_format($s->amount) }}</strong></td>
                                <td>
                                    @if(!$s->billable)
                                        <span class="sx-bill-badge">Excluded</span>
                                    @elseif($s->is_prorated)
                                        <span class="sx-bill-badge prorated">Prorated</span>
                                    @else
                                        <span class="sx-bill-badge ok">Full</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center sx-bill-muted py-4">No active students for this filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(method_exists($students, 'links') && $students->hasPages())
                <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="sx-bill-muted small">
                        Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ number_format($students->total()) }}
                    </div>
                    <div>{{ $students->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
