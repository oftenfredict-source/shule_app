@extends('layouts.admin_corp')
@section('title', 'Teacher Duties Report - ShuleXpert')
@section('page_title', 'Teacher Duties Report')
@section('page_breadcrumb', 'Duties Book')

@push('styles')
<style>
    .sx-duty-report-page,
    .sx-duty-report-page .btn,
    .sx-duty-report-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-duty-report-page .fa { font-family: FontAwesome !important; }
    .sx-duty-report-page,
    .sx-duty-report-page label,
    .sx-duty-report-page p,
    .sx-duty-report-page small,
    .sx-duty-report-page .text-muted,
    .sx-duty-report-page strong,
    .sx-duty-report-page h2,
    .sx-duty-report-page td,
    .sx-duty-report-page th { color: #000; }
    .sx-duty-report-page .btn,
    .sx-duty-report-page .table,
    .sx-duty-report-page .card { border-radius: 0 !important; }

    .sx-duty-toolbar,
    .sx-duty-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-duty-toolbar { padding: 1rem 1.15rem; }
    .sx-duty-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-duty-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-duty-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-duty-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-duty-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .sx-duty-report-page .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .sx-duty-report-page .btn-outline-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-duty-report-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-duty-report-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    @media print {
        .app-header, .app-sidebar, .app-menubar, .sx-duty-btns, .btn {
            display: none !important;
        }
        .sx-duty-toolbar, .sx-duty-panel {
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
        }
        .sx-duty-panel-body { padding: 0 !important; }
    }
</style>
@endpush

@section('content')
<div class="sx-duty-report-page">
    <div class="sx-duty-toolbar">
        <div class="sx-duty-toolbar-row">
            <div>
                <h2 class="section-title">Duties Roster Report</h2>
                <p class="section-hint">Full roster of teacher duty assignments.</p>
            </div>
            <div class="sx-duty-btns">
                <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-print"></i> Print Report
                </button>
            </div>
        </div>
    </div>

    <div class="sx-duty-panel">
        <div class="sx-duty-panel-body">
            <div class="table-responsive">
                <table id="bootstrap-data-table" class="table table-striped table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Teacher Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Duration</th>
                            <th>Term / Year</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($duties as $key => $duty)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    @if($duty->teacher)
                                        <strong>{{ $duty->teacher->first_name }} {{ $duty->teacher->last_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $duty->teacher->employee_number }}</small>
                                    @else
                                        <span class="text-danger">Unknown Teacher</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($duty->start_date)->format('d M Y, l') }}</td>
                                <td>{{ \Carbon\Carbon::parse($duty->end_date)->format('d M Y, l') }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($duty->start_date)->diffInDays(\Carbon\Carbon::parse($duty->end_date)) + 1 }} Days
                                </td>
                                <td>
                                    {{ $duty->term ? $duty->term->term_name : '-' }}
                                    <small>({{ $duty->academicYear ? $duty->academicYear->year : '-' }})</small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No duty assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    if (typeof jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    var $table = jQuery('#bootstrap-data-table');
    if (!$table.length || jQuery.fn.DataTable.isDataTable($table)) return;
    $table.DataTable({
        pageLength: 25,
        order: [[2, 'desc']],
        language: { search: 'Search:', lengthMenu: 'Show _MENU_' }
    });
})();
</script>
@endpush
