@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Scheme of Work - ShuleXpert')
@section('page_title', 'Scheme of Work')
@section('page_breadcrumb', 'Academic')
@section('content')

<style>
    .sx-sow-page,
    .sx-sow-page .btn,
    .sx-sow-page .form-control,
    .sx-sow-page .form-select,
    .sx-sow-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-sow-page,
    .sx-sow-page label,
    .sx-sow-page p,
    .sx-sow-page small,
    .sx-sow-page .text-muted,
    .sx-sow-page strong,
    .sx-sow-page h2,
    .sx-sow-page td,
    .sx-sow-page th {
        color: #000;
    }
    .sx-sow-page .btn,
    .sx-sow-page .form-control,
    .sx-sow-page .form-select,
    .sx-sow-page .card,
    .sx-sow-page .badge,
    .sx-sow-page .progress,
    .sx-sow-page .alert {
        border-radius: 0 !important;
    }
    .sx-sow-toolbar,
    .sx-sow-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-sow-toolbar { padding: 1rem 1.15rem; }
    .sx-sow-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-sow-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-sow-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-sow-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-sow-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-sow-panel-head i { color: #940000; }
    .sx-sow-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-sow-page .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-sow-page .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-sow-page .table {
        margin-bottom: 0;
        border-color: #eee;
    }
    .sx-sow-page .table thead th {
        background: #fafafa !important;
        color: #000 !important;
        border-color: #eee !important;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }
    .sx-sow-page .table td {
        vertical-align: middle;
        border-color: #eee;
    }
    .sx-sow-progress {
        min-width: 170px;
        max-width: 240px;
    }
    .sx-sow-progress-meta {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 0.5rem;
        margin-bottom: 0.35rem;
        font-weight: 800;
        color: #000;
        font-size: 0.82rem;
        line-height: 1.2;
    }
    .sx-sow-progress-meta .sx-sow-pct { color: #940000; }
    .sx-sow-progress-meta .sx-sow-count { color: #000; font-weight: 700; }
    .sx-sow-page .progress {
        height: 10px;
        background: #eee;
        border: 1px solid #ddd;
        overflow: hidden;
    }
    .progress-bar-custom {
        background-color: #940000 !important;
        color: transparent !important;
        font-size: 0;
        min-width: 0;
    }
    .sx-sow-page .badge {
        font-weight: 800;
        font-size: 0.78rem;
        letter-spacing: 0.02em;
        padding: 0.45em 0.7em;
        border: 1px solid transparent;
        display: inline-block;
        min-width: 78px;
        text-align: center;
    }
    .sx-sow-page .badge-success,
    .sx-sow-page .badge.bg-success {
        background: #940000 !important;
        color: #fff !important;
        border-color: #940000 !important;
    }
    .sx-sow-page .badge-warning,
    .sx-sow-page .badge.bg-warning {
        background: #fff !important;
        color: #000 !important;
        border: 2px solid #940000 !important;
    }
    .sx-sow-page .badge-secondary,
    .sx-sow-page .badge.bg-secondary,
    .sx-sow-page .sx-sow-badge-empty {
        background: #222 !important;
        color: #fff !important;
        border: 1px solid #222 !important;
    }
    .sx-sow-page .alert {
        border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important;
        color: #000 !important;
        margin-bottom: 0;
    }
    .sx-sow-page .alert i { color: #940000; }

    .sx-sow-pagination {
        display: flex; flex-wrap: wrap; align-items: center;
        justify-content: space-between; gap: 0.75rem;
        margin-top: 1rem; padding-top: 0.85rem;
        border-top: 1px solid #f0e4e4;
    }
    .sx-sow-pagination-meta {
        font-size: 0.82rem; font-weight: 700; color: #000; margin: 0;
    }
    .sx-sow-page .pagination { margin: 0; gap: 0.25rem; flex-wrap: wrap; }
    .sx-sow-page .pagination .page-link {
        border-radius: 0 !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        background: #fff !important;
        font-weight: 700;
        min-width: 36px;
        text-align: center;
    }
    .sx-sow-page .pagination .page-item.active .page-link,
    .sx-sow-page .pagination .page-link:hover {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .sx-sow-page .pagination .page-item.disabled .page-link {
        opacity: 0.45;
        background: #fafafa !important;
        color: #666 !important;
    }
</style>

<div class="sx-sow-page">
    <div class="sx-sow-toolbar">
        <div class="sx-sow-toolbar-row">
            <div>
                <h2 class="section-title">Scheme of Work Progress</h2>
                <p class="section-hint">Teacher scheme of work progress by subject and class.</p>
            </div>
        </div>
    </div>

    <div class="sx-sow-panel">
        <div class="sx-sow-panel-head">
            <strong><i class="fa fa-book"></i> All schemes</strong>
        </div>
        <div class="sx-sow-panel-body">
            @if($classSubjectsWithSchemes->total() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Teacher</th>
                                <th>Year</th>
                                <th>Progress</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($classSubjectsWithSchemes as $index => $item)
                                <tr>
                                    <td>{{ $classSubjectsWithSchemes->firstItem() + $index }}</td>
                                    <td><strong>{{ $item['subject_name'] }}</strong></td>
                                    <td>{{ $item['class_name'] }}</td>
                                    <td>{{ $item['teacher_name'] }}</td>
                                    <td>{{ $item['year'] }}</td>
                                    <td>
                                        <div class="sx-sow-progress">
                                            <div class="sx-sow-progress-meta">
                                                <span class="sx-sow-pct">{{ $item['progress'] }}%</span>
                                                <span class="sx-sow-count">{{ $item['doneItems'] }}/{{ $item['totalItems'] }}</span>
                                            </div>
                                            <div class="progress" role="progressbar"
                                                 aria-valuenow="{{ $item['progress'] }}"
                                                 aria-valuemin="0"
                                                 aria-valuemax="100"
                                                 aria-label="Progress {{ $item['progress'] }} percent">
                                                <div class="progress-bar progress-bar-custom"
                                                     style="width: {{ max(0, min(100, (float) $item['progress'])) }}%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item['scheme'])
                                            <span class="badge badge-{{ $item['scheme']->status === 'Active' ? 'success' : ($item['scheme']->status === 'Draft' ? 'warning' : 'secondary') }}">
                                                {{ $item['scheme']->status }}
                                            </span>
                                        @else
                                            <span class="badge sx-sow-badge-empty">No Scheme</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item['scheme'])
                                            <a href="{{ route('admin.viewSchemeOfWork', $item['scheme']->scheme_of_workID) }}"
                                               target="_blank"
                                               class="btn btn-primary-custom btn-sm">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                        @else
                                            <span class="text-muted">No scheme available</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="sx-sow-pagination">
                    <p class="sx-sow-pagination-meta">
                        Showing {{ $classSubjectsWithSchemes->firstItem() }}–{{ $classSubjectsWithSchemes->lastItem() }}
                        of {{ $classSubjectsWithSchemes->total() }}
                    </p>
                    @if($classSubjectsWithSchemes->hasPages())
                        {{ $classSubjectsWithSchemes->onEachSide(1)->links('pagination::bootstrap-5') }}
                    @endif
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No schemes of work found for this school.
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
