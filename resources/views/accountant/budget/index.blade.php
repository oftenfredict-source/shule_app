@extends('layouts.admin_corp')
@section('title', 'School Budget - ShuleXpert')
@section('page_title', 'School Budget')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-bud-page,
    .sx-bud-page .btn,
    .sx-bud-page .form-control,
    .sx-bud-page .form-select,
    .sx-bud-page .table,
    .sx-bud-modal,
    .sx-bud-modal .btn {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-bud-page .fa,
    .sx-bud-modal .fa { font-family: FontAwesome !important; }
    .sx-bud-page,
    .sx-bud-page label,
    .sx-bud-page p,
    .sx-bud-page small,
    .sx-bud-page .text-muted,
    .sx-bud-page strong,
    .sx-bud-page h2,
    .sx-bud-page td,
    .sx-bud-page th { color: #000; }
    .sx-bud-page .btn,
    .sx-bud-page .form-control,
    .sx-bud-page .form-select,
    .sx-bud-page .card,
    .sx-bud-page .alert,
    .sx-bud-page .badge,
    .sx-bud-modal .btn,
    .sx-bud-modal .modal-content { border-radius: 0 !important; }

    .sx-bud-toolbar,
    .sx-bud-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-bud-toolbar { padding: 1rem 1.15rem; }
    .sx-bud-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-bud-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-bud-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-bud-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-bud-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .sx-bud-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 991.98px) { .sx-bud-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { .sx-bud-stats { grid-template-columns: 1fr; } }
    .sx-bud-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.9rem 1rem;
    }
    .sx-bud-stat .stat-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000;
        margin-bottom: 0.25rem;
    }
    .sx-bud-stat .stat-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: #000;
        margin: 0;
    }

    .sx-bud-page .btn-primary-custom,
    .sx-bud-page .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-bud-page .btn-outline-danger {
        border-radius: 0 !important;
        font-weight: 700;
        border-color: #dc3545 !important;
        color: #dc3545 !important;
        background: #fff !important;
    }
    .sx-bud-page .form-control,
    .sx-bud-page .form-select {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 38px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-bud-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-bud-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-bud-page .badge.badge-success,
    .sx-bud-page .badge.badge-success { background:#198754!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-bud-page .badge.badge-info,
    .sx-bud-page .badge.badge-info { background:#0dcaf0!important; color:#000!important; -webkit-text-fill-color:#000!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-bud-page .badge.badge-secondary,
    .sx-bud-page .badge.badge-secondary { background:#6c757d!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }

    .sx-bud-page .sx-bud-action {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #940000 !important;
        background: #fff !important;
        color: #940000 !important;
        border-radius: 0 !important;
        margin-right: 0.25rem;
    }
    .sx-bud-page .sx-bud-action:hover {
        background: #940000 !important;
        color: #fff !important;
    }
    .sx-bud-page .progress {
        border-radius: 0;
        background: #f0e4e4;
        height: 20px;
    }
    .sx-bud-page .progress-bar {
        border-radius: 0;
        font-size: 0.7rem;
        font-weight: 700;
    }

    .swal2-container { z-index: 30000 !important; }
    .sx-bud-modal { z-index: 1080 !important; }
    .sx-bud-modal .modal-content {
        border: 0 !important;
        border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        color: #000 !important;
    }
    .animate-pulse { animation: sxBudPulse 1.5s infinite; }
    @keyframes sxBudPulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')
<div class="sx-bud-page">
    <div class="sx-bud-toolbar">
        <div class="sx-bud-toolbar-row">
            <div>
                <h2 class="section-title">Budget Overview ({{ $selectedYear }})</h2>
                <p class="section-hint">Monitor allocated, spent, and remaining budget by category.</p>
            </div>
            <div class="sx-bud-btns">
                <form action="{{ route('accountant.budget.index') }}" method="GET" id="yearFilterForm">
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 160px;">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>Fiscal Year {{ $year }}</option>
                        @endforeach
                    </select>
                </form>
                <button type="button"
                    class="btn btn-outline-danger btn-sm download-pdf-ajax"
                    data-url="{{ route('accountant.reports.export_budget_pdf', ['year' => $selectedYear]) }}"
                    data-filename="Budget_Report_{{ $selectedYear }}">
                    <i class="fa fa-file-pdf-o"></i> Download PDF
                </button>
                <a href="{{ route('accountant.budget.create') }}" class="btn btn-primary-custom btn-sm">
                    <i class="fa fa-plus"></i> Create New Budget
                </a>
            </div>
        </div>
    </div>

    <div class="sx-bud-stats">
        <div class="sx-bud-stat">
            <span class="stat-label">Total Allocated ({{ $selectedYear }})</span>
            <p class="stat-value">{{ number_format($totalAllocated) }}</p>
        </div>
        <div class="sx-bud-stat">
            <span class="stat-label">Total Spent ({{ $selectedYear }})</span>
            <p class="stat-value">{{ number_format($totalSpent) }}</p>
        </div>
        <div class="sx-bud-stat">
            <span class="stat-label">Remaining ({{ $selectedYear }})</span>
            <p class="stat-value">{{ number_format($totalRemaining) }}</p>
        </div>
        <div class="sx-bud-stat">
            <span class="stat-label">Active Budgets ({{ $selectedYear }})</span>
            <p class="stat-value">{{ $activeBudgets }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="sx-bud-panel">
        <div class="sx-bud-panel-body">
            <div class="table-responsive">
                <table id="bootstrap-data-table" class="table table-striped table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Fiscal Year</th>
                            <th>Category</th>
                            <th>Period</th>
                            <th>Allocated</th>
                            <th>Spent</th>
                            <th>Remaining</th>
                            <th>Utilization %</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($budgets as $budget)
                        @php
                            $utilization = $budget->allocated_amount > 0 ? ($budget->spent_amount / $budget->allocated_amount) * 100 : 0;
                        @endphp
                        <tr>
                            <td>{{ $budget->fiscal_year }}</td>
                            <td>{{ $budget->budget_category }}</td>
                            <td>{{ $budget->period ?? 'Annual' }}</td>
                            <td>{{ number_format($budget->allocated_amount, 2) }}</td>
                            <td>{{ number_format($budget->spent_amount, 2) }}</td>
                            <td>{{ number_format($budget->remaining_amount, 2) }}</td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar bg-{{ $utilization > 90 ? 'danger' : ($utilization > 70 ? 'warning' : 'success') }}"
                                         role="progressbar"
                                         style="width: {{ min($utilization, 100) }}%">
                                        {{ number_format($utilization, 1) }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $budget->status == 'Active' ? 'success' : ($budget->status == 'Completed' ? 'info' : 'secondary') }}">
                                    {{ $budget->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('accountant.budget.show', $budget->budgetID) }}" class="btn sx-bud-action" title="View">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="{{ route('accountant.budget.edit', $budget->budgetID) }}" class="btn sx-bud-action" title="Edit">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <form action="{{ route('accountant.budget.destroy', $budget->budgetID) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn sx-bud-action" title="Delete" onclick="return confirm('Are you sure you want to delete this budget?')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">No budgets found for this year.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-bud-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <i class="fa fa-file-pdf-o fa-3x text-danger animate-pulse"></i>
                </div>
                <h5 class="mb-4" style="color: #940000; font-weight: bold;">Generating Budget Report</h5>
                <div class="progress mb-2" style="height: 12px; border-radius: 0;">
                    <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                        role="progressbar" style="width: 0%;"></div>
                </div>
                <div id="pdfProgressPercent" class="fw-bold text-muted" style="font-size: 14px;">0%</div>
                <p class="mt-3 text-muted small mb-0">Please wait, preparing budget analysis...</p>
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
