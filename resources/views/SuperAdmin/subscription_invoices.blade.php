@extends('includes.superadmin_nav')
@section('page_title', __('superadmin.pages.subscription_invoices'))
@section('page_breadcrumb', __('superadmin.pages.subscription_invoices'))

@section('content')
<style>
    .sx-inv, .sx-inv .btn, .sx-inv .form-control, .sx-inv .form-select, .sx-inv .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-inv, .sx-inv label, .sx-inv p, .sx-inv small, .sx-inv strong, .sx-inv td, .sx-inv th { color: #000; }
    .sx-inv .btn, .sx-inv .form-control, .sx-inv .form-select, .sx-inv .badge { border-radius: 0 !important; }
    .sx-inv-toolbar, .sx-inv-panel, .sx-inv-stat {
        background: #fff; border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,.04); margin-bottom: 1.15rem;
    }
    .sx-inv-toolbar { padding: 1rem 1.15rem; }
    .sx-inv-toolbar h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 .25rem; }
    .sx-inv-toolbar p { font-size: .82rem; margin: 0; }
    .sx-inv-panel-head {
        padding: .85rem 1.15rem; border-bottom: 1px solid #f0e4e4; font-weight: 700;
        display: flex; flex-wrap: wrap; justify-content: space-between; gap: .75rem;
    }
    .sx-inv-panel-head i { color: #940000; }
    .sx-inv-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-inv-panel-body.no-pad { padding: 0; }
    .sx-inv-stat { padding: 1rem 1.1rem; height: 100%; }
    .sx-inv-stat .label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .sx-inv-stat .value { font-size: 1.35rem; font-weight: 800; color: #940000; margin-top: .25rem; }
    .sx-inv .btn-primary { background: #940000 !important; border-color: #940000 !important; font-weight: 700; }
    .sx-inv .btn-outline-primary { color: #940000; border-color: #940000; font-weight: 700; }
    .sx-inv .btn-outline-primary:hover { background: #940000; color: #fff; }
    .sx-inv .btn-secondary { background: #fff; border: 1px solid #ddd; color: #000; font-weight: 700; }
    .sx-inv .table thead th { background: #fafafa; font-weight: 700; white-space: nowrap; }
    .sx-inv-muted { color: #333 !important; opacity: 1; }
    .sx-inv .badge {
        display: inline-block;
        font-size: .78rem !important;
        font-weight: 800 !important;
        padding: .35rem .55rem !important;
        line-height: 1.2 !important;
        border: 1px solid transparent;
    }
    .sx-badge-issued { background: #dceeff !important; color: #063a6e !important; border-color: #7eb6e8 !important; }
    .sx-badge-overdue { background: #940000 !important; color: #fff !important; border-color: #6d0000 !important; }
    .sx-badge-paid { background: #1b7a34 !important; color: #fff !important; border-color: #145a26 !important; }
    .sx-badge-cancelled { background: #e8e8e8 !important; color: #222 !important; border-color: #bbb !important; }
    .sx-badge-received { background: #1b7a34 !important; color: #fff !important; border-color: #145a26 !important; }
    .sx-badge-pending-mail { background: #8a5a00 !important; color: #fff !important; border-color: #6b4500 !important; }
    .sx-inv-email-meta { color: #111 !important; font-size: .8rem; font-weight: 600; margin-top: .35rem; line-height: 1.35; }
    .sx-inv-email-meta .sx-inv-email-to { color: #000 !important; font-weight: 700; word-break: break-all; }
    .sx-inv-amount { font-size: 1.05rem; font-weight: 800; color: #940000; }
    .sx-inv-students { font-size: 1.05rem; font-weight: 800; }
</style>

<div class="sx-inv">
    <div class="sx-inv-toolbar">
        <h2><i class="fi fi-rr-file-invoice-dollar" style="color:#940000;"></i> {{ __('superadmin.pages.subscription_invoices') }}</h2>
        <p>
            Mwisho wa kila mwezi, system hutengeneza invoice na kuituma kwa email ya shule
            pamoja na <strong>total students</strong> na <strong>total payment</strong>
            (TZS {{ number_format($defaultRate ?? 500) }} kwa kila mzunguko wa siku {{ $defaultCycleDays ?? 30 }}).
            Auto: siku ya 1 ya mwezi mpya · <code>php artisan billing:generate-subscription-invoices</code>
        </p>
    </div>

    @if(!empty($tableMissing))
        <div class="alert alert-warning">Subscription billing tables are missing. Run <code>php artisan migrate</code>.</div>
    @else
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-2"><div class="sx-inv-stat"><div class="label">Issued</div><div class="value">{{ number_format($counts['issued']) }}</div></div></div>
            <div class="col-md-2"><div class="sx-inv-stat"><div class="label">Overdue</div><div class="value">{{ number_format($counts['overdue']) }}</div></div></div>
            <div class="col-md-2"><div class="sx-inv-stat"><div class="label">Paid</div><div class="value">{{ number_format($counts['paid']) }}</div></div></div>
            <div class="col-md-2"><div class="sx-inv-stat"><div class="label">Emailed to schools</div><div class="value">{{ number_format($counts['emailed'] ?? 0) }}</div></div></div>
            <div class="col-md-2"><div class="sx-inv-stat"><div class="label">Open students</div><div class="value">{{ number_format($counts['students_open'] ?? 0) }}</div></div></div>
            <div class="col-md-2"><div class="sx-inv-stat"><div class="label">Open amount (TZS)</div><div class="value">{{ number_format($counts['amount_open']) }}</div></div></div>
        </div>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="sx-inv-panel">
                    <div class="sx-inv-panel-head">
                        <span><i class="fi fi-rr-filter"></i> Invoices</span>
                        <form method="POST" action="{{ route('superadmin.subscription_invoices.generate') }}" class="d-flex gap-2 align-items-center">
                            @csrf
                            <select name="schoolID" class="form-select form-select-sm" style="min-width:180px;">
                                <option value="">All due contracts</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->schoolID }}">{{ $school->school_name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="create_contract" value="0">
                            <button type="submit" class="btn btn-sm btn-primary">Generate due</button>
                        </form>
                    </div>
                    <div class="sx-inv-panel-body">
                        <form method="GET" class="row g-2 align-items-end mb-3">
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All</option>
                                    @foreach(['issued','overdue','paid','cancelled'] as $st)
                                        <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Received email</label>
                                <select name="received" class="form-select">
                                    <option value="">All</option>
                                    <option value="yes" @selected(($filters['received'] ?? '') === 'yes')>Received</option>
                                    <option value="no" @selected(($filters['received'] ?? '') === 'no')>Not received</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">School</label>
                                <select name="schoolID" class="form-select">
                                    <option value="">All schools</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->schoolID }}" @selected((string)($filters['schoolID'] ?? '') === (string)$school->schoolID)>
                                            {{ $school->school_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Invoice # / email">
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button class="btn btn-primary" type="submit">Apply</button>
                            </div>
                        </form>
                    </div>
                    <div class="sx-inv-panel-body no-pad">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>School / Invoice</th>
                                        <th>Period</th>
                                        <th>Students</th>
                                        <th>Amount to pay (TZS)</th>
                                        <th>Email to school</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($invoices as $inv)
                                        <tr>
                                            <td>
                                                <strong>{{ $inv->school?->school_name ?? 'School #'.$inv->schoolID }}</strong>
                                                <div class="sx-inv-muted small">{{ $inv->invoice_number }} · {{ $inv->school?->registration_number }}</div>
                                            </td>
                                            <td class="small">
                                                {{ $inv->period_start->format('d M Y') }}
                                                <br>→ {{ $inv->period_end->format('d M Y') }}
                                            </td>
                                            <td>
                                                <div class="sx-inv-students">{{ number_format($inv->billable_students) }}</div>
                                                <div class="sx-inv-muted small">Active {{ number_format($inv->active_students) }}</div>
                                            </td>
                                            <td>
                                                <div class="sx-inv-amount">{{ number_format($inv->amount_due) }}</div>
                                                <div class="sx-inv-muted small">Due {{ optional($inv->due_date)->format('d M Y') }}</div>
                                            </td>
                                            <td>
                                                @if($inv->email_sent_at)
                                                    <span class="badge sx-badge-received">Received</span>
                                                    <div class="sx-inv-email-meta">
                                                        {{ $inv->email_sent_at->format('d M Y H:i') }}
                                                        @if($inv->email_recipients)
                                                            <div class="sx-inv-email-to">{{ $inv->email_recipients }}</div>
                                                        @endif
                                                    </div>
                                                @elseif($inv->email_error)
                                                    <span class="badge sx-badge-overdue">Failed</span>
                                                    <div class="sx-inv-email-meta">{{ \Illuminate\Support\Str::limit($inv->email_error, 60) }}</div>
                                                @else
                                                    <span class="badge sx-badge-pending-mail">Pending</span>
                                                    <div class="sx-inv-email-meta">Not sent yet</div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge sx-badge-{{ $inv->status }}">{{ ucfirst($inv->status) }}</span>
                                            </td>
                                            <td class="text-end pe-3">
                                                <a class="btn btn-sm btn-outline-primary" href="{{ route('superadmin.subscription_invoices.show', $inv->id) }}">Open</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center sx-inv-muted py-4">No invoices yet. Auto month-end will create and email them.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if(method_exists($invoices, 'links'))
                            <div class="p-3">{{ $invoices->links('pagination::bootstrap-5') }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sx-inv-panel">
                    <div class="sx-inv-panel-head"><span><i class="fi fi-rr-file-contract"></i> New / replace contract</span></div>
                    <div class="sx-inv-panel-body">
                        <form method="POST" action="{{ route('superadmin.subscription_contracts.store') }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">School *</label>
                                <select name="schoolID" class="form-select" required>
                                    <option value="">Select school</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->schoolID }}">{{ $school->school_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label">Frequency (months) *</label>
                                    <select name="payment_frequency_months" class="form-select" required>
                                        @foreach([1,2,3,4,6,12] as $f)
                                            <option value="{{ $f }}" @selected($f === (int)($defaultFrequency ?? 1))>{{ $f }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Start date *</label>
                                    <input type="date" name="contract_start_date" class="form-control" value="{{ now()->toDateString() }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Rate / student (optional)</label>
                                    <input type="number" name="rate_per_student" class="form-control" min="0" placeholder="{{ $defaultRate ?? 500 }}">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Due days</label>
                                    <input type="number" name="invoice_due_days" class="form-control" min="0" value="14">
                                </div>
                            </div>
                            <div class="form-check my-2">
                                <input class="form-check-input" type="checkbox" name="auto_invoice" value="1" id="auto_invoice" checked>
                                <label class="form-check-label" for="auto_invoice">Auto-generate invoices when period ends</label>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Billing contact</label>
                                <input type="text" name="billing_contact_name" class="form-control mb-1" placeholder="Name">
                                <input type="email" name="billing_contact_email" class="form-control mb-1" placeholder="Email">
                                <input type="text" name="billing_contact_phone" class="form-control" placeholder="Phone">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save contract</button>
                            <p class="sx-inv-muted small mt-2 mb-0">Saving replaces any active contract for that school.</p>
                        </form>
                    </div>
                </div>

                <div class="sx-inv-panel">
                    <div class="sx-inv-panel-head"><span><i class="fi fi-rr-list"></i> Active contracts</span></div>
                    <div class="sx-inv-panel-body no-pad">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>School</th>
                                        <th>Freq</th>
                                        <th>Next end</th>
                                        <th>Auto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($contracts->where('status','active') as $c)
                                        <tr>
                                            <td class="small"><strong>{{ $c->school?->school_name ?? '#'.$c->schoolID }}</strong></td>
                                            <td>{{ $c->payment_frequency_months }}m</td>
                                            <td class="small">{{ optional($c->next_period_end)->format('d M Y') }}</td>
                                            <td>{{ $c->auto_invoice ? 'Yes' : 'No' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center sx-inv-muted py-3">No active contracts.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="text-center mb-3">
                    <a href="{{ route('superadmin.student_billing') }}" class="btn btn-secondary btn-sm">Open billing calculator</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
