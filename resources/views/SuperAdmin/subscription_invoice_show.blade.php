@extends('includes.superadmin_nav')
@section('page_title', $invoice->invoice_number)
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
    .sx-inv-toolbar h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 .35rem; }
    .sx-inv-toolbar p { font-size: .82rem; margin: 0; }
    .sx-inv-panel-head {
        padding: .85rem 1.15rem; border-bottom: 1px solid #f0e4e4; font-weight: 700;
        display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem;
    }
    .sx-inv-muted { color: #333 !important; opacity: 1; }
    .sx-inv .pagination { margin: 0; }
    .sx-inv .page-link { color: #940000; border-radius: 0 !important; }
    .sx-inv .page-item.active .page-link { background: #940000; border-color: #940000; color: #fff; }
    .sx-inv-panel-head i { color: #940000; }
    .sx-inv-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-inv-panel-body.no-pad { padding: 0; }
    .sx-inv-stat { padding: 1rem 1.1rem; height: 100%; }
    .sx-inv-stat .label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .sx-inv-stat .value { font-size: 1.25rem; font-weight: 800; color: #940000; margin-top: .25rem; }
    .sx-inv .btn-primary { background: #940000 !important; border-color: #940000 !important; font-weight: 700; }
    .sx-inv .btn-outline-primary { color: #940000; border-color: #940000; font-weight: 700; }
    .sx-inv .btn-secondary { background: #fff; border: 1px solid #ddd; color: #000; font-weight: 700; }
    .sx-inv .btn-danger { background: #940000; border-color: #940000; font-weight: 700; }
    .sx-inv .table thead th { background: #fafafa; font-weight: 700; white-space: nowrap; }
    .sx-inv-muted { color: #333 !important; opacity: 1; }
    .sx-badge-issued { background: #eef6ff; color: #0b5cad; border: 1px solid #c5dff7; }
    .sx-badge-overdue { background: #fff0f0; color: #940000; border: 1px solid #f0c2c2; }
    .sx-badge-paid { background: #eefaf0; color: #1b7a34; border: 1px solid #b9e3c2; }
    .sx-badge-cancelled { background: #f5f5f5; color: #666; border: 1px solid #ddd; }

    /* Independent sticky columns: scroll one side, the other stays put */
    @media (min-width: 992px) {
        .sx-inv-split {
            align-items: flex-start;
        }
        .sx-inv-col-main,
        .sx-inv-col-side {
            position: sticky;
            top: 0.75rem;
            max-height: calc(100vh - 1.25rem);
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            padding-bottom: 0.5rem;
            scrollbar-width: thin;
        }
        .sx-inv-col-main .sx-inv-panel {
            margin-bottom: 0;
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 1.25rem);
        }
        .sx-inv-col-main .sx-inv-panel-head {
            flex-shrink: 0;
            position: sticky;
            top: 0;
            z-index: 2;
            background: #fff;
        }
        .sx-inv-col-main .sx-inv-panel-body {
            flex: 1 1 auto;
            overflow: auto;
            overscroll-behavior: contain;
        }
        .sx-inv-col-main .table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #fafafa;
            box-shadow: 0 1px 0 #eee;
        }
        .sx-inv-col-side .sx-inv-panel:last-child {
            margin-bottom: 0;
        }
    }
</style>

<div class="sx-inv">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="sx-inv-toolbar d-flex flex-wrap justify-content-between gap-2">
        <div>
            <h2>
                {{ $invoice->invoice_number }}
                <span class="badge sx-badge-{{ $invoice->status }} ms-1">{{ ucfirst($invoice->status) }}</span>
            </h2>
            <p>
                {{ $invoice->school?->school_name ?? 'School #'.$invoice->schoolID }}
                · Period {{ $invoice->period_start->format('d M Y') }} → {{ $invoice->period_end->format('d M Y') }}
                · {{ $invoice->payment_frequency_months }}-month contract
                · Rate TZS {{ number_format($invoice->rate_per_student) }} / {{ $invoice->cycle_days }}-day period
            </p>
        </div>
        <div class="d-flex gap-2 align-items-start">
            <a href="{{ route('superadmin.subscription_invoices') }}" class="btn btn-secondary btn-sm">Back</a>
            <a href="{{ route('superadmin.student_billing.show', ['schoolID' => $invoice->schoolID, 'frequency' => $invoice->payment_frequency_months, 'month' => $invoice->as_of_date->format('Y-m')]) }}"
               class="btn btn-outline-primary btn-sm">Billing detail</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="sx-inv-stat"><div class="label">Amount due</div><div class="value">{{ number_format($invoice->amount_due) }}</div></div></div>
        <div class="col-md-3"><div class="sx-inv-stat"><div class="label">Billable students</div><div class="value">{{ number_format($invoice->billable_students) }}</div></div></div>
        <div class="col-md-3"><div class="sx-inv-stat"><div class="label">Chargeable periods</div><div class="value">{{ number_format($invoice->chargeable_cycles) }}</div></div></div>
        <div class="col-md-3"><div class="sx-inv-stat"><div class="label">Proration savings</div><div class="value">{{ number_format($invoice->proration_savings) }}</div></div></div>
    </div>

    <div class="row g-3 sx-inv-split">
        <div class="col-lg-8 sx-inv-col-main">
            <div class="sx-inv-panel">
                <div class="sx-inv-panel-head">
                    <span><i class="fi fi-rr-users"></i> Billable students (as of {{ $invoice->as_of_date->format('d M Y') }})</span>
                    @if(method_exists($students, 'total'))
                        <span class="sx-inv-muted small">{{ number_format($students->total()) }} total · page {{ $students->currentPage() }}/{{ max(1, $students->lastPage()) }}</span>
                    @endif
                </div>
                <div class="sx-inv-panel-body no-pad">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Admission #</th>
                                    <th>Registered</th>
                                    <th>Days</th>
                                    <th>Periods</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $s)
                                    <tr>
                                        <td class="sx-inv-muted small">{{ method_exists($students, 'firstItem') ? ($students->firstItem() + $loop->index) : ($loop->iteration) }}</td>
                                        <td>{{ $s->name }}</td>
                                        <td>{{ $s->admission_number }}</td>
                                        <td>{{ $s->registration_date }}</td>
                                        <td>{{ $s->days_registered }}</td>
                                        <td>{{ $s->chargeable_cycles }}</td>
                                        <td>{{ number_format($s->amount) }}</td>
                                        <td class="small">{{ $s->status_label }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center sx-inv-muted py-4">No billable students for this period.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(method_exists($students, 'links') && $students->hasPages())
                        <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="sx-inv-muted small">
                                Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ number_format($students->total()) }}
                            </div>
                            <div>{{ $students->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4 sx-inv-col-side">
            <div class="sx-inv-panel">
                <div class="sx-inv-panel-head"><i class="fi fi-rr-info"></i> Invoice details</div>
                <div class="sx-inv-panel-body small">
                    <div class="mb-2"><strong>Issued</strong><br>{{ optional($invoice->issued_at)->format('d M Y H:i') }} ({{ $invoice->generated_by }})</div>
                    <div class="mb-2"><strong>Due date</strong><br>{{ optional($invoice->due_date)->format('d M Y') }}</div>
                    <div class="mb-2"><strong>1 / 2 / full periods</strong><br>
                        {{ $invoice->students_1_cycle }} / {{ $invoice->students_2_cycles }} / {{ $invoice->students_full_frequency }}
                    </div>
                    @if($invoice->contract)
                        <div class="mb-2"><strong>Contract</strong><br>
                            #{{ $invoice->contract->id }} · start {{ $invoice->contract->contract_start_date->format('d M Y') }}
                            · {{ $invoice->contract->status }}
                        </div>
                    @endif
                    @if($invoice->isPaid())
                        <div class="mb-2"><strong>Paid</strong><br>
                            {{ optional($invoice->paid_at)->format('d M Y H:i') }}
                            · TZS {{ number_format($invoice->paid_amount ?? 0) }}
                            @if($invoice->payment_reference)<br>Ref: {{ $invoice->payment_reference }}@endif
                        </div>
                    @endif
                    @if($invoice->notes)
                        <div class="mb-2"><strong>Notes</strong><br>{{ $invoice->notes }}</div>
                    @endif
                    <div class="mb-2"><strong>Email</strong><br>
                        @if($invoice->email_sent_at)
                            Sent {{ $invoice->email_sent_at->format('d M Y H:i') }}
                            @if($invoice->email_recipients)
                                <div class="sx-inv-muted">To: {{ $invoice->email_recipients }}</div>
                            @endif
                        @elseif($invoice->email_error)
                            <span style="color:#940000;">Failed: {{ $invoice->email_error }}</span>
                        @else
                            Not sent yet
                        @endif
                    </div>
                </div>
            </div>

            @if($invoice->status !== 'cancelled')
                <div class="sx-inv-panel">
                    <div class="sx-inv-panel-head"><i class="fi fi-rr-envelope"></i> Email school</div>
                    <div class="sx-inv-panel-body">
                        <p class="small sx-inv-muted mb-2">
                            Sends invoice with <strong>total students</strong>
                            ({{ number_format($invoice->billable_students) }}) and
                            <strong>total payment</strong> (TZS {{ number_format($invoice->amount_due) }}).
                        </p>
                        <form method="POST" action="{{ route('superadmin.subscription_invoices.send_email', $invoice->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                {{ $invoice->email_sent_at ? 'Resend email' : 'Send email now' }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if(in_array($invoice->status, ['issued', 'overdue'], true))
                <div class="sx-inv-panel">
                    <div class="sx-inv-panel-head"><i class="fi fi-rr-check"></i> Record payment</div>
                    <div class="sx-inv-panel-body">
                        <form method="POST" action="{{ route('superadmin.subscription_invoices.mark_paid', $invoice->id) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Amount paid</label>
                                <input type="number" name="paid_amount" class="form-control" min="0" value="{{ $invoice->amount_due }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Payment reference</label>
                                <input type="text" name="payment_reference" class="form-control" placeholder="Bank / M-Pesa ref">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea name="payment_notes" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Mark paid</button>
                        </form>
                    </div>
                </div>

                <div class="sx-inv-panel">
                    <div class="sx-inv-panel-head"><i class="fi fi-rr-cross-circle"></i> Cancel invoice</div>
                    <div class="sx-inv-panel-body">
                        <form method="POST" action="{{ route('superadmin.subscription_invoices.cancel', $invoice->id) }}"
                              onsubmit="return confirm('Cancel this invoice?');">
                            @csrf
                            <input type="text" name="notes" class="form-control mb-2" placeholder="Cancellation reason">
                            <button type="submit" class="btn btn-danger w-100">Cancel invoice</button>
                        </form>
                    </div>
                </div>
            @endif

            @if($invoice->contract)
                <div class="sx-inv-panel">
                    <div class="sx-inv-panel-head"><i class="fi fi-rr-settings"></i> Update contract</div>
                    <div class="sx-inv-panel-body">
                        <form method="POST" action="{{ route('superadmin.subscription_contracts.update', $invoice->contract->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <label class="form-label">Frequency</label>
                                <select name="payment_frequency_months" class="form-select">
                                    @foreach([1,2,3,4,6,12] as $f)
                                        <option value="{{ $f }}" @selected((int)$invoice->contract->payment_frequency_months === $f)>{{ $f }} months</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    @foreach(['active','paused','ended'] as $st)
                                        <option value="{{ $st }}" @selected($invoice->contract->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="auto_invoice" value="1" id="auto2"
                                       @checked($invoice->contract->auto_invoice)>
                                <label class="form-check-label" for="auto2">Auto-invoice</label>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Rate override</label>
                                <input type="number" name="rate_per_student" class="form-control" min="0"
                                       value="{{ $invoice->contract->rate_per_student }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Due days</label>
                                <input type="number" name="invoice_due_days" class="form-control" min="0"
                                       value="{{ $invoice->contract->invoice_due_days }}">
                            </div>
                            <button type="submit" class="btn btn-secondary w-100">Save contract</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
