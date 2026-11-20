@extends('includes.superadmin_nav')
@section('page_title', __('superadmin.pages.student_billing'))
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
    .sx-bill-toolbar h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 .25rem; }
    .sx-bill-toolbar p { font-size: .82rem; margin: 0; }
    .sx-bill-panel-head {
        padding: .85rem 1.15rem; border-bottom: 1px solid #f0e4e4; font-weight: 700;
        display: flex; flex-wrap: wrap; justify-content: space-between; gap: .75rem;
    }
    .sx-bill-panel-head i { color: #940000; }
    .sx-bill-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-bill-panel-body.no-pad { padding: 0; }
    .sx-bill-stat { padding: 1rem 1.1rem; height: 100%; }
    .sx-bill-stat .label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .sx-bill-stat .value { font-size: 1.35rem; font-weight: 800; color: #940000; margin-top: .25rem; }
    .sx-bill .btn-primary { background: #940000 !important; border-color: #940000 !important; font-weight: 700; }
    .sx-bill .btn-outline-primary { color: #940000; border-color: #940000; font-weight: 700; }
    .sx-bill .btn-outline-primary:hover { background: #940000; color: #fff; }
    .sx-bill .btn-secondary { background: #fff; border: 1px solid #ddd; color: #000; font-weight: 700; }
    .sx-bill .table thead th { background: #fafafa; font-weight: 700; white-space: nowrap; }
    .sx-bill-muted { opacity: .7; }
</style>

<div class="sx-bill">
    <div class="sx-bill-toolbar d-flex flex-wrap justify-content-between gap-2">
        <div>
            <h2><i class="fi fi-rr-calculator" style="color:#940000;"></i> {{ __('superadmin.pages.student_billing') }}</h2>
            <p>
                Contracts use a <strong>{{ $frequency }}-month</strong> payment frequency.
                Charge = <strong>TZS {{ number_format($rate) }} × each completed {{ $cycleDays }}-day period</strong>,
                capped at {{ $frequency }} periods (full quarter = TZS {{ number_format($rate * $frequency) }}).
                Students with only 1 or 2 completed periods are prorated.
                Registration date = <code>admission_date</code> (else <code>created_at</code>).
                As of <strong>{{ $asOf->format('d M Y') }}</strong>.
            </p>
        </div>
        <div>
            <a href="{{ route('superadmin.subscription_invoices') }}" class="btn btn-outline-primary btn-sm">Subscription invoices</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Active Students</div><div class="value">{{ number_format($totals['active']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Billable (≥ 1 period)</div><div class="value">{{ number_format($totals['billable']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Chargeable Periods</div><div class="value">{{ number_format($totals['cycles']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Prorated Amount (TZS)</div><div class="value">{{ number_format($totals['amount']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">1-Period Students</div><div class="value">{{ number_format($totals['students_1_cycle']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">2-Period Students</div><div class="value">{{ number_format($totals['students_2_cycles']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Full {{ $frequency }}-Period Students</div><div class="value">{{ number_format($totals['students_full_frequency']) }}</div></div></div>
        <div class="col-md-3"><div class="sx-bill-stat"><div class="label">Proration Savings (TZS)</div><div class="value">{{ number_format($totals['proration_savings']) }}</div></div></div>
    </div>

    <div class="sx-bill-panel">
        <div class="sx-bill-panel-head"><span><i class="fi fi-rr-filter"></i> Billing Period</span></div>
        <div class="sx-bill-panel-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Payment as-of month</label>
                    <input type="month" name="month" value="{{ $month }}" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Frequency (months)</label>
                    <select name="frequency" class="form-select">
                        @foreach([1,2,3,4,6,12] as $f)
                            <option value="{{ $f }}" @selected((int) $frequency === $f)>{{ $f }} month{{ $f > 1 ? 's' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">School</label>
                    <select name="schoolID" class="form-select">
                        <option value="">All schools</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->schoolID }}" @selected((string) $selectedSchoolID === (string) $school->schoolID)>
                                {{ $school->school_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Apply</button>
                    <a href="{{ route('superadmin.student_billing') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-bill-panel">
        <div class="sx-bill-panel-head">
            <span><i class="fi fi-rr-school"></i> School Prorated Billing</span>
            <span class="sx-bill-muted small">As of {{ $asOf->format('d M Y') }} · {{ $frequency }}-month contracts</span>
        </div>
        <div class="sx-bill-panel-body no-pad">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>School</th>
                            <th>Active</th>
                            <th>Billable</th>
                            <th>1 mo</th>
                            <th>2 mo</th>
                            <th>Full {{ $frequency }}</th>
                            <th>Periods</th>
                            <th>Amount (TZS)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summaries as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row->school_name }}</strong>
                                    <div class="sx-bill-muted small">{{ $row->registration_number }}</div>
                                </td>
                                <td>{{ number_format($row->active_students) }}</td>
                                <td><strong>{{ number_format($row->billable_students) }}</strong></td>
                                <td>{{ number_format($row->students_1_cycle) }}</td>
                                <td>{{ number_format($row->students_2_cycles) }}</td>
                                <td>{{ number_format($row->students_full_frequency) }}</td>
                                <td>{{ number_format($row->chargeable_cycles) }}</td>
                                <td><strong>{{ number_format($row->estimated_amount) }}</strong></td>
                                <td class="text-end pe-3">
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="{{ route('superadmin.student_billing.show', ['schoolID' => $row->schoolID, 'month' => $month, 'frequency' => $frequency]) }}">
                                        Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center sx-bill-muted py-4">No schools found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
