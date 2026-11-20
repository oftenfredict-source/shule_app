@extends('layouts.admin_corp')
@section('title', 'School Expenses - ShuleXpert')
@section('page_title', 'School Expenses')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-exp-page,
    .sx-exp-page .btn,
    .sx-exp-page .form-control,
    .sx-exp-page .form-select,
    .sx-exp-page .table,
    .sx-exp-modal,
    .sx-exp-modal .btn {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-exp-page .fa,
    .sx-exp-modal .fa { font-family: FontAwesome !important; }
    .sx-exp-page,
    .sx-exp-page label,
    .sx-exp-page p,
    .sx-exp-page small,
    .sx-exp-page .text-muted,
    .sx-exp-page strong,
    .sx-exp-page h2,
    .sx-exp-page td,
    .sx-exp-page th { color: #000; }
    .sx-exp-page .btn,
    .sx-exp-page .form-control,
    .sx-exp-page .form-select,
    .sx-exp-page .card,
    .sx-exp-page .alert,
    .sx-exp-page .badge,
    .sx-exp-modal .btn,
    .sx-exp-modal .modal-content { border-radius: 0 !important; }

    .sx-exp-toolbar,
    .sx-exp-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-exp-toolbar { padding: 1rem 1.15rem; }
    .sx-exp-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-exp-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-exp-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-exp-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-exp-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .sx-exp-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 991.98px) { .sx-exp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { .sx-exp-stats { grid-template-columns: 1fr; } }
    .sx-exp-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.9rem 1rem;
    }
    .sx-exp-stat .stat-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000;
        margin-bottom: 0.25rem;
    }
    .sx-exp-stat .stat-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: #000;
        margin: 0;
    }

    .sx-exp-page .btn-primary-custom,
    .sx-exp-page .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-exp-page .btn-outline-secondary,
    .sx-exp-page .btn-outline-primary,
    .sx-exp-page .btn-outline-danger {
        border-radius: 0 !important;
        font-weight: 700;
        color: #000 !important;
        background: #fff !important;
    }
    .sx-exp-page .btn-outline-primary { border-color: #940000 !important; color: #940000 !important; }
    .sx-exp-page .btn-outline-danger { border-color: #dc3545 !important; color: #dc3545 !important; }
    .sx-exp-page .form-control,
    .sx-exp-page .form-select {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 38px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-exp-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-exp-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-exp-page .badge.badge-warning,
    .sx-exp-page .badge.badge-warning { background:#ffc107!important; color:#000!important; -webkit-text-fill-color:#000!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-exp-page .badge.badge-success,
    .sx-exp-page .badge.badge-success { background:#198754!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-exp-page .badge.badge-danger,
    .sx-exp-page .badge.badge-danger { background:#dc3545!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }

    .swal2-container { z-index: 30000 !important; }
    .sx-exp-modal { z-index: 1080 !important; }
    .sx-exp-modal .modal-content {
        border: 0 !important;
        border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        color: #000 !important;
    }
    .animate-pulse { animation: sxExpPulse 1.5s infinite; }
    @keyframes sxExpPulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')
<div class="sx-exp-page">
    <div class="sx-exp-toolbar">
        <div class="sx-exp-toolbar-row">
            <div>
                <h2 class="section-title">Expense Records</h2>
                <p class="section-hint">Track, approve, and export school expense vouchers.</p>
            </div>
            <div class="sx-exp-btns">
                <form action="{{ route('accountant.expenses.index') }}" method="GET" id="yearFilterForm">
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 160px;">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>Fiscal Year {{ $year }}</option>
                        @endforeach
                    </select>
                </form>
                <button type="button"
                    class="btn btn-outline-danger btn-sm download-pdf-ajax"
                    data-url="{{ route('accountant.reports.export_expenses_pdf', ['year' => $selectedYear]) }}"
                    data-filename="Expenses_Report_{{ $selectedYear }}">
                    <i class="fa fa-file-pdf-o"></i> Download PDF
                </button>
                <a href="{{ route('accountant.expense_categories.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa fa-cogs"></i> Categories
                </a>
                <a href="{{ route('accountant.expenses.create') }}" class="btn btn-primary-custom btn-sm">
                    <i class="fa fa-plus"></i> Add New Expense
                </a>
            </div>
        </div>
    </div>

    <div class="sx-exp-stats">
        <div class="sx-exp-stat">
            <span class="stat-label">Today's Expenses</span>
            <p class="stat-value">{{ number_format($totalToday) }}</p>
        </div>
        <div class="sx-exp-stat">
            <span class="stat-label">This Week</span>
            <p class="stat-value">{{ number_format($totalWeek) }}</p>
        </div>
        <div class="sx-exp-stat">
            <span class="stat-label">This Month</span>
            <p class="stat-value">{{ number_format($totalMonth) }}</p>
        </div>
        <div class="sx-exp-stat">
            <span class="stat-label">This Year</span>
            <p class="stat-value">{{ number_format($totalYear) }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="sx-exp-panel">
        <div class="sx-exp-panel-body">
            <div class="table-responsive">
                <table id="bootstrap-data-table" class="table table-striped table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Voucher No</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Account</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->date }}</td>
                            <td>{{ $expense->voucher_number }}</td>
                            <td>{{ $expense->voucher_type }}</td>
                            <td>{{ $expense->expense_category }}</td>
                            <td>{{ Str::limit($expense->description, 30) }}</td>
                            <td>{{ number_format($expense->amount, 2) }}</td>
                            <td>{{ $expense->payment_account }}</td>
                            <td>
                                <span class="badge badge-{{ $expense->status == 'Approved' ? 'success' : ($expense->status == 'Rejected' ? 'danger' : 'warning') }}">
                                    {{ $expense->status }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('accountant.expenses.show', $expense->expenseID) }}" class="btn btn-info btn-sm" title="View Details">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @if($expense->status == 'Pending')
                                        <form action="{{ route('accountant.expenses.approve', $expense->expenseID) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" title="Approve" onclick="return confirm('Approve this expense?')">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('accountant.expenses.reject', $expense->expenseID) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" title="Reject" onclick="return confirm('Reject this expense?')">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('accountant.expenses.edit', $expense->expenseID) }}" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('accountant.expenses.destroy', $expense->expenseID) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this expense?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">No expense records found for this year.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-exp-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <i class="fa fa-file-pdf-o fa-3x text-danger animate-pulse"></i>
                </div>
                <h5 class="mb-4" style="color: #940000; font-weight: bold;">Generating Expenses Report</h5>
                <div class="progress mb-2" style="height: 12px; border-radius: 0;">
                    <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                        role="progressbar" style="width: 0%;"></div>
                </div>
                <div id="pdfProgressPercent" class="fw-bold text-muted" style="font-size: 14px;">0%</div>
                <p class="mt-3 text-muted small mb-0">Please wait, collecting expense records...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
    var $ = jQuery;
    if (!($.fn.modal && $.fn.modal._sxShim)) {
        $.fn.modal = function (action) {
            return this.each(function () {
                var el = this;
                var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
                if (action && typeof action === 'object') {
                    if (action.show !== false) instance.show();
                } else if (action === 'show') instance.show();
                else if (action === 'hide') instance.hide();
                else if (action === 'toggle') instance.toggle();
                else if (!action) instance.show();
            });
        };
        $.fn.modal._sxShim = true;
    }
})();

document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined' && jQuery.fn.DataTable) {
        var $table = jQuery('#bootstrap-data-table');
        if ($table.length && !jQuery.fn.DataTable.isDataTable($table) && $table.find('tbody tr td[colspan]').length === 0) {
            $table.DataTable({
                pageLength: 25,
                order: [[0, 'desc']],
                language: { search: 'Search:', lengthMenu: 'Show _MENU_' }
            });
        }
    }

    document.querySelectorAll('.download-pdf-ajax').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            const baseFileName = this.getAttribute('data-filename') || 'Report';
            const $ = window.jQuery;

            $('#downloadProgressModal').modal('show');
            $('#pdfProgressBar').css('width', '0%');
            $('#pdfProgressPercent').text('0%');

            let progress = 0;
            const interval = setInterval(function() {
                if (progress < 95) {
                    let inc = 2 + Math.random() * 5;
                    if (progress > 50) inc = 1 + Math.random() * 2;
                    if (progress > 80) inc = 0.5 + Math.random();
                    progress += inc;
                    if (progress > 95) progress = 95;
                    $('#pdfProgressBar').css('width', progress + '%');
                    $('#pdfProgressPercent').text(Math.round(progress) + '%');
                }
            }, 400);

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Server error');
                    return response.blob();
                })
                .then(blob => {
                    clearInterval(interval);
                    $('#pdfProgressBar').css('width', '100%');
                    $('#pdfProgressPercent').text('100%');

                    setTimeout(() => {
                        const downloadUrl = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.style.display = 'none';
                        a.href = downloadUrl;
                        const timestamp = new Date().toISOString().slice(0, 10);
                        a.download = `${baseFileName}_${timestamp}.pdf`;
                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(downloadUrl);
                        document.body.removeChild(a);

                        setTimeout(() => {
                            $('#downloadProgressModal').modal('hide');
                        }, 800);
                    }, 400);
                })
                .catch(() => {
                    clearInterval(interval);
                    $('#downloadProgressModal').modal('hide');
                    alert('Failed to generate PDF. Please try again.');
                });
        });
    });
});
</script>
@endpush
