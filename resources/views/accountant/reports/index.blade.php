@extends('layouts.admin_corp')
@section('title', 'Financial Reports - ShuleXpert')
@section('page_title', 'Financial Reports')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-rep-page,
    .sx-rep-page .btn,
    .sx-rep-page .form-control,
    .sx-rep-page .form-select,
    .sx-rep-page .table,
    .sx-rep-modal,
    .sx-rep-modal .btn {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-rep-page .fa,
    .sx-rep-modal .fa { font-family: FontAwesome !important; }
    .sx-rep-page,
    .sx-rep-page label,
    .sx-rep-page p,
    .sx-rep-page small,
    .sx-rep-page .text-muted,
    .sx-rep-page strong,
    .sx-rep-page h2,
    .sx-rep-page h3,
    .sx-rep-page h5,
    .sx-rep-page td,
    .sx-rep-page th { color: #000; }
    .sx-rep-page .btn,
    .sx-rep-page .form-control,
    .sx-rep-page .form-select,
    .sx-rep-page .card,
    .sx-rep-page .alert,
    .sx-rep-page .badge,
    .sx-rep-modal .btn,
    .sx-rep-modal .modal-content { border-radius: 0 !important; }

    .sx-rep-toolbar,
    .sx-rep-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-rep-toolbar { padding: 1rem 1.15rem; }
    .sx-rep-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-rep-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-rep-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-rep-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-rep-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-rep-panel-title {
        font-size: 0.95rem; font-weight: 800; margin: 0 0 0.85rem; color: #000;
    }

    .sx-rep-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 991.98px) { .sx-rep-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { .sx-rep-stats { grid-template-columns: 1fr; } }
    .sx-rep-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.9rem 1rem;
    }
    .sx-rep-stat .stat-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000;
        margin-bottom: 0.25rem;
    }
    .sx-rep-stat .stat-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: #000;
        margin: 0;
    }

    .sx-rep-page .btn-primary-custom {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-rep-page .btn-outline-secondary,
    .sx-rep-page .btn-outline-danger,
    .sx-rep-page .btn-outline-success {
        border-radius: 0 !important;
        font-weight: 700;
        background: #fff !important;
    }
    .sx-rep-page .btn-outline-danger { border-color: #dc3545 !important; color: #dc3545 !important; }
    .sx-rep-page .btn-outline-success { border-color: #198754 !important; color: #198754 !important; }
    .sx-rep-page .btn-outline-secondary { border-color: #ddd !important; color: #000 !important; }
    .sx-rep-page .form-select {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 38px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-rep-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-rep-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .sx-rep-chart-wrap { height: 300px; position: relative; width: 100%; }
    .sx-rep-chart-wrap.is-tall { height: 400px; }
    .sx-rep-detail-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }
    .sx-rep-detail-close {
        border: 1px solid #940000;
        background: #fff;
        color: #940000;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-rep-detail-close:hover { background: #940000; color: #fff; }
    .sx-rep-mini-stat {
        background: #fcf7f7;
        border: 1px solid #f0e4e4;
        padding: 0.85rem 1rem;
        height: 100%;
    }
    .sx-rep-mini-stat small {
        display: block;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #940000;
        margin-bottom: 0.25rem;
    }
    .sx-rep-mini-stat h3 {
        font-size: 1.15rem;
        font-weight: 800;
        margin: 0;
        color: #000;
    }
    .sx-rep-page .progress { border-radius: 0; background: #f0e4e4; }
    .sx-rep-page .progress-bar { border-radius: 0; }

    .sx-rep-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 991.98px) { .sx-rep-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { .sx-rep-cards { grid-template-columns: 1fr; } }
    .sx-rep-card {
        display: block;
        text-decoration: none !important;
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 1rem 1.05rem;
        color: #000 !important;
        transition: box-shadow 0.15s ease, transform 0.15s ease;
    }
    .sx-rep-card:hover {
        box-shadow: 0 4px 14px rgba(148, 0, 0, 0.12);
        transform: translateY(-1px);
        color: #000 !important;
    }
    .sx-rep-card .card-kicker {
        display: block;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000;
        margin-bottom: 0.35rem;
    }
    .sx-rep-card .card-title {
        font-size: 1rem;
        font-weight: 800;
        margin: 0 0 0.35rem;
        color: #000;
    }
    .sx-rep-card .card-note {
        font-size: 0.8rem;
        margin: 0;
        color: #555;
    }

    .sx-rep-modal { z-index: 1080 !important; }
    .sx-rep-modal .modal-content {
        border: 0 !important;
        border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        color: #000 !important;
    }
    .animate-pulse { animation: sxRepPulse 1.5s infinite; }
    @keyframes sxRepPulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }
    #expenseDetailsValidation { transition: all 0.3s ease; }
</style>
@endpush

@section('content')
<div class="sx-rep-page">
    <div class="sx-rep-toolbar">
        <div class="sx-rep-toolbar-row">
            <div>
                <h2 class="section-title">Financial Reports</h2>
                <p class="section-hint">Overview for {{ $selectedYear }} — income, expenses, and budget performance.</p>
            </div>
            <div class="sx-rep-btns">
                <form method="GET" action="{{ route('accountant.reports.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 160px;">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>Fiscal Year {{ $year }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary-custom btn-sm">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm download-pdf-ajax" data-url="{{ route('accountant.reports.export_pdf', ['year' => $selectedYear]) }}" data-filename="Financial_Report_{{ $selectedYear }}">
                        <i class="fa fa-file-pdf-o"></i> PDF
                    </button>
                </form>
                <a href="{{ route('accountant.reports.export_expenses', ['year' => $selectedYear]) }}" class="btn btn-outline-danger btn-sm">
                    <i class="fa fa-file-excel-o"></i> Expenses
                </a>
                <a href="{{ route('accountant.reports.export_income', ['year' => $selectedYear]) }}" class="btn btn-outline-success btn-sm">
                    <i class="fa fa-file-excel-o"></i> Income
                </a>
            </div>
        </div>
    </div>

    <div class="sx-rep-cards">
        <a class="sx-rep-card" href="{{ route('accountant.reports.ledger', ['year' => $selectedYear]) }}">
            <span class="card-kicker">Ledger</span>
            <h3 class="card-title"><i class="fa fa-book"></i> Ledger Book</h3>
            <p class="card-note">Full income &amp; expense journal with running balance.</p>
        </a>
        <a class="sx-rep-card" href="{{ route('accountant.reports.profit_loss', ['year' => $selectedYear]) }}">
            <span class="card-kicker">Statement</span>
            <h3 class="card-title"><i class="fa fa-line-chart"></i> Profit &amp; Loss</h3>
            <p class="card-note">Generate P&amp;L by income and expense categories.</p>
        </a>
        <a class="sx-rep-card" href="{{ route('accountant.reports.export_income_pdf', ['year' => $selectedYear]) }}">
            <span class="card-kicker">Standard</span>
            <h3 class="card-title"><i class="fa fa-file-pdf-o"></i> Income Report</h3>
            <p class="card-note">PDF of all income receipts for {{ $selectedYear }}.</p>
        </a>
        <a class="sx-rep-card" href="{{ route('accountant.reports.export_expenses_pdf', ['year' => $selectedYear]) }}">
            <span class="card-kicker">Standard</span>
            <h3 class="card-title"><i class="fa fa-file-pdf-o"></i> Expense Report</h3>
            <p class="card-note">PDF of expenses for {{ $selectedYear }}.</p>
        </a>
    </div>

    <div class="sx-rep-stats">
        <div class="sx-rep-stat">
            <span class="stat-label">Income ({{ $selectedYear }})</span>
            <p class="stat-value">{{ number_format($totalIncome, 0) }}</p>
        </div>
        <div class="sx-rep-stat">
            <span class="stat-label">Approved Expenses ({{ $selectedYear }})</span>
            <p class="stat-value">{{ number_format($totalExpenses, 0) }}</p>
        </div>
        <div class="sx-rep-stat">
            <span class="stat-label">Budget Balance ({{ $selectedYear }})</span>
            <p class="stat-value">{{ number_format($budgetBalance, 0) }}</p>
        </div>
        <div class="sx-rep-stat">
            <span class="stat-label">Pending Approvals ({{ $selectedYear }})</span>
            <p class="stat-value">{{ $pendingExpensesCount }}</p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="sx-rep-panel mb-0">
                <div class="sx-rep-panel-body">
                    <h3 class="sx-rep-panel-title">Income vs Expenses Trends ({{ $selectedYear }})</h3>
                    <div class="sx-rep-chart-wrap">
                        <canvas id="trendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sx-rep-panel mb-0">
                <div class="sx-rep-panel-body">
                    <h3 class="sx-rep-panel-title">Expense Categories ({{ $selectedYear }})</h3>
                    <div class="sx-rep-chart-wrap">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sx-rep-panel">
        <div class="sx-rep-panel-body">
            <h3 class="sx-rep-panel-title">Budget vs Actual Expenses ({{ $selectedYear }})</h3>
            <div class="sx-rep-chart-wrap is-tall">
                <canvas id="budgetChart"></canvas>
            </div>
        </div>
    </div>

    <div class="row" id="expenseDetailsValidation" style="display:none;">
        <div class="col-12">
            <div class="sx-rep-panel mb-0">
                <div class="sx-rep-panel-body">
                    <div class="sx-rep-detail-head">
                        <h3 class="sx-rep-panel-title mb-0" id="selectedCategoryTitle">Expense Details</h3>
                        <button type="button" class="sx-rep-detail-close" onclick="document.getElementById('expenseDetailsValidation').style.display='none'" aria-label="Close">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="sx-rep-mini-stat">
                                <small>Allocated Budget</small>
                                <h3 id="detailAllocated">0</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="sx-rep-mini-stat">
                                <small>Total Spent</small>
                                <h3 id="detailSpent">0</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="sx-rep-mini-stat">
                                <small>Utilization</small>
                                <h3 id="detailPercentage">0%</h3>
                                <div class="progress mt-2" style="height: 5px;">
                                    <div class="progress-bar" role="progressbar" style="width: 0%;" id="detailProgressBar"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3" style="font-weight:800;font-size:0.95rem;">Transaction History</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Voucher</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody id="detailTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-rep-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <i class="fa fa-file-pdf-o fa-3x text-danger animate-pulse"></i>
                </div>
                <h5 class="mb-4" style="color: #940000; font-weight: bold;">Generating Financial Report</h5>
                <div class="progress mb-2" style="height: 12px; border-radius: 0;">
                    <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                        role="progressbar" style="width: 0%;"></div>
                </div>
                <div id="pdfProgressPercent" class="fw-bold text-muted" style="font-size: 14px;">0%</div>
                <p class="mt-3 text-muted small mb-0">Please wait, compiling financial data and generating charts...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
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
    const selectedYear = "{{ $selectedYear }}";
    let expenseDetailsData = {};

    fetch(`{{ route('accountant.reports.chart_data') }}?year=${selectedYear}`)
        .then(response => response.json())
        .then(data => {
            expenseDetailsData = data.budget_comparison.details;
            renderTrendsChart(data.trends);
            renderCategoryChart(data.categories);
            renderBudgetChart(data.budget_comparison);
        })
        .catch(error => {
            console.error('Error fetching report data:', error);
        });

    function renderTrendsChart(trends) {
        const ctx = document.getElementById('trendsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: trends.labels,
                datasets: [
                    {
                        label: 'Income',
                        data: trends.income,
                        backgroundColor: 'rgba(148, 0, 0, 0.55)',
                        borderColor: '#940000',
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: trends.expenses,
                        backgroundColor: 'rgba(47, 47, 47, 0.55)',
                        borderColor: '#2f2f2f',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

    function renderCategoryChart(categories) {
        const ctx = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: categories.labels,
                datasets: [{
                    data: categories.data,
                    backgroundColor: [
                        '#940000', '#2f2f2f', '#c43a3a', '#6c757d',
                        '#b30000', '#555555', '#d4caca'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    function renderBudgetChart(budgetData) {
        const ctx = document.getElementById('budgetChart').getContext('2d');
        const budgetChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: budgetData.labels,
                datasets: [
                    {
                        label: 'Allocated Budget',
                        data: budgetData.allocated,
                        backgroundColor: 'rgba(148, 0, 0, 0.45)',
                        borderColor: '#940000',
                        borderWidth: 1,
                    },
                    {
                        label: 'Actual Expenses',
                        data: budgetData.spent,
                        backgroundColor: function(context) {
                            const label = budgetData.labels[context.dataIndex];
                            const detail = budgetData.details[label];
                            return (detail && detail.is_over) ? 'rgba(220, 53, 69, 0.7)' : 'rgba(47, 47, 47, 0.65)';
                        },
                        borderColor: function(context) {
                            const label = budgetData.labels[context.dataIndex];
                            const detail = budgetData.details[label];
                            return (detail && detail.is_over) ? '#dc3545' : '#2f2f2f';
                        },
                        borderWidth: 1,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            afterLabel: function(context) {
                                if (context.dataset.label === 'Actual Expenses') {
                                    const label = budgetData.labels[context.dataIndex];
                                    const detail = budgetData.details[label];
                                    if (detail && detail.is_over && detail.overage > 0) {
                                        return '⚠️ Over Budget by ' + detail.overage.toLocaleString() + ' TZS';
                                    }
                                }
                                return '';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    }
                },
                onClick: (e) => {
                    const points = budgetChart.getElementsAtEventForMode(e, 'nearest', { intersect: true }, true);
                    if (points.length) {
                        const firstPoint = points[0];
                        const label = budgetChart.data.labels[firstPoint.index];
                        showExpenseDetails(label);
                    }
                }
            }
        });
    }

    function showExpenseDetails(categoryName) {
        const details = expenseDetailsData[categoryName];
        if (!details) return;

        document.getElementById('selectedCategoryTitle').innerText = categoryName + ' - Details';
        document.getElementById('detailAllocated').innerText = parseFloat(details.allocated).toLocaleString();
        document.getElementById('detailSpent').innerText = parseFloat(details.spent).toLocaleString();
        document.getElementById('detailPercentage').innerText = details.percentage + '%';

        const pBar = document.getElementById('detailProgressBar');
        pBar.style.width = Math.min(details.percentage, 100) + '%';
        pBar.className = 'progress-bar bg-' + (details.percentage > 100 ? 'danger' : (details.percentage > 90 ? 'warning' : 'success'));

        const tbody = document.getElementById('detailTableBody');
        tbody.innerHTML = '';

        if (details.items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No expenses recorded for this category yet.</td></tr>';
        } else {
            details.items.forEach(item => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${item.date}</td>
                    <td><small>${item.voucher_number}</small></td>
                    <td>${item.description ? item.description : '-'}</td>
                    <td class="text-end">${parseFloat(item.amount).toLocaleString()}</td>
                `;
                tbody.appendChild(tr);
            });
        }

        document.getElementById('expenseDetailsValidation').style.display = 'block';
        document.getElementById('expenseDetailsValidation').scrollIntoView({ behavior: 'smooth' });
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
                .catch(error => {
                    clearInterval(interval);
                    $('#downloadProgressModal').modal('hide');
                    alert('Failed to generate PDF. Please try again.');
                    console.error('PDF Export Error:', error);
                });
        });
    });
});
</script>
@endpush
