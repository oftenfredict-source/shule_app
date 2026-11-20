@extends('layouts.admin_corp')
@section('title', 'Board Documents - ShuleXpert')
@section('page_title', 'Board Documents')
@section('page_breadcrumb', 'School Board')

@push('styles')
<style>
    .sx-board-page,
    .sx-board-page .btn,
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-page .table,
    .sx-board-modal,
    .sx-board-modal .btn,
    .sx-board-modal .form-control,
    .sx-board-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-board-page .fa,
    .sx-board-modal .fa { font-family: FontAwesome !important; }
    .sx-board-page,
    .sx-board-page label,
    .sx-board-page p,
    .sx-board-page small,
    .sx-board-page .text-muted,
    .sx-board-page strong,
    .sx-board-page h2,
    .sx-board-page h5,
    .sx-board-page td,
    .sx-board-page th,
    .sx-board-modal,
    .sx-board-modal label,
    .sx-board-modal p,
    .sx-board-modal small { color: #000; }
    .sx-board-page .btn,
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-page .card,
    .sx-board-modal .btn,
    .sx-board-modal .form-control,
    .sx-board-modal .form-select,
    .sx-board-modal .modal-content { border-radius: 0 !important; }

    .sx-board-toolbar,
    .sx-board-panel,
    .sx-board-nav-wrap {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-board-toolbar { padding: 1rem 1.15rem; }
    .sx-board-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-board-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-board-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-board-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }

    .sx-board-nav-wrap { padding: 0.75rem 1rem; }
    .sx-board-nav { display: flex; flex-wrap: wrap; gap: 8px; }
    .sx-board-nav a {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 12px; border: 1px solid #f0e4e4; background: #fff;
        color: #000 !important; -webkit-text-fill-color: #000 !important;
        text-decoration: none; font-size: 0.82rem; font-weight: 700;
    }
    .sx-board-nav a:hover { border-color: #940000; color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    .sx-board-nav a.active,
    .sx-board-nav a.active i {
        background: #940000 !important; border-color: #940000 !important;
        color: #fff !important; -webkit-text-fill-color: #fff !important;
    }

    .sx-board-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 767.98px) { .sx-board-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 420px) { .sx-board-stats { grid-template-columns: 1fr; } }
    .sx-board-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        padding: 0.85rem 1rem;
    }
    .sx-board-stat .stat-label {
        display: block; font-size: 0.68rem; font-weight: 800;
        letter-spacing: 0.06em; text-transform: uppercase;
        color: #940000; margin-bottom: 0.2rem;
    }
    .sx-board-stat .stat-value {
        font-size: 1.25rem; font-weight: 800; color: #000; margin: 0;
    }

    .sx-board-page .btn-primary-custom,
    .sx-board-page .btn-primary,
    .sx-board-modal .btn-primary-custom,
    .sx-board-modal .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-board-page .btn-outline-secondary,
    .sx-board-modal .btn-secondary,
    .sx-board-modal .btn-light {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-board-page .sx-board-action {
        width: 34px; height: 34px; padding: 0;
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid #940000 !important;
        background: #fff !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        border-radius: 0 !important;
    }
    .sx-board-page .sx-board-action i {
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
    }
    .sx-board-page .sx-board-action:hover,
    .sx-board-page .sx-board-action:hover i {
        background: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-board-page label,
    .sx-board-modal label {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.04em;
        text-transform: uppercase; margin-bottom: 0.3rem; display: block; color: #000;
    }
    .sx-board-page .form-control,
    .sx-board-page .form-select,
    .sx-board-modal .form-control,
    .sx-board-modal .form-select,
    .sx-board-modal textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
        border-radius: 0 !important;
    }
    .sx-board-panel-body { padding: 1rem 1.1rem 1.15rem; }
    .sx-board-panel-head {
        display: flex; flex-wrap: wrap; justify-content: space-between;
        align-items: center; gap: 0.75rem; margin-bottom: 0.85rem;
    }
    .sx-board-panel-head h5 {
        margin: 0; font-weight: 800; font-size: 0.95rem; color: #000;
    }
    .sx-board-panel-head h5 i { color: #940000; margin-right: 0.35rem; }

    .sx-board-page .table-responsive {
        display: block; width: 100%; max-width: 100%;
        overflow-x: auto; -webkit-overflow-scrolling: touch;
    }
    .sx-board-page .table-responsive > .table { margin-bottom: 0; min-width: 920px; }
    .sx-board-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-board-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-bottom: 1px solid #f0e4e4 !important;
        white-space: nowrap;
    }
    .sx-board-page .table td {
        vertical-align: middle; border-color: #f3eaea; color: #000; font-size: 0.9rem;
    }
    .sx-board-page #boardDocumentsTable th.col-actions,
    .sx-board-page #boardDocumentsTable td.col-actions {
        position: sticky; right: 0; z-index: 2; min-width: 150px;
        background: #fff; box-shadow: -6px 0 10px rgba(0,0,0,0.06);
    }
    .sx-board-page #boardDocumentsTable thead th.col-actions {
        background: #fcf7f7 !important; z-index: 3;
    }
    .sx-board-page #boardDocumentsTable tbody tr:hover td.col-actions { background: #faf6f6; }
    .sx-board-page .table-scroll-hint {
        font-size: 0.78rem; color: #000; opacity: 0.65; margin-top: 6px; text-align: right;
    }
    @media (min-width: 1201px) { .sx-board-page .table-scroll-hint { display: none; } }
    .sx-board-page .doc-preview {
        max-width: 280px; white-space: pre-wrap; font-size: 0.82rem; color: #000; opacity: 0.75;
    }
    .sx-board-page .meeting-meta,
    .sx-board-modal .meeting-meta { font-size: 0.8rem; color: #000; opacity: 0.7; }

    .sx-board-chip {
        display: inline-block;
        border: 1px solid #940000;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        background: rgba(148,0,0,0.05);
        font-weight: 800; font-size: 0.72rem;
        padding: 0.15rem 0.45rem; border-radius: 0; white-space: nowrap;
    }
    .sx-board-chip.is-ok {
        border-color: #198754; color: #198754 !important; -webkit-text-fill-color: #198754 !important;
        background: rgba(25,135,84,0.08);
    }
    .sx-board-chip.is-muted {
        border-color: #999; color: #555 !important; -webkit-text-fill-color: #555 !important;
        background: #f5f5f5;
    }
    .swal2-container { z-index: 30000 !important; }

    .sx-board-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-board-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-board-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-board-modal .modal-content > form {
        display: flex !important; flex-direction: column; flex: 1 1 auto;
        min-height: 0; overflow: hidden; margin: 0;
    }
    .sx-board-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-board-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-board-modal .modal-title {
        background: transparent !important; color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-board-modal .btn-close { color: #000 !important; opacity: 1; margin-left: auto; }
    .sx-board-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        max-height: calc(100vh - 11rem); background: #fcfcfc !important;
        color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-board-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-board-modal .text-danger { color: #940000 !important; }
</style>
@endpush

@section('content')
@php
    $activeCount = $documents->where('status', 'Active')->count();
    $archivedCount = $documents->where('status', 'Archived')->count();
    $byCategory = $documents->groupBy('category')->map->count();
@endphp
<div class="sx-board-page">
    <div class="sx-board-toolbar">
        <div class="sx-board-toolbar-row">
            <div>
                <h2 class="section-title">{{ $title ?? 'Board Documents' }}</h2>
                <p class="section-hint">{{ $subtitle ?? 'Upload and manage school board documents.' }}</p>
            </div>
            <div class="sx-board-btns">
                <button type="button" class="btn btn-primary-custom btn-sm" id="openAddDocumentBtn">
                    <i class="fa fa-upload"></i> Upload Document
                </button>
            </div>
        </div>
    </div>

    <div class="sx-board-nav-wrap">
        <div class="sx-board-nav">
            @foreach($menu as $item)
                <a href="{{ route($item['route']) }}" class="{{ $section === $item['key'] ? 'active' : '' }}">
                    <i class="fa {{ $item['icon'] }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="sx-board-stats">
        <div class="sx-board-stat">
            <span class="stat-label">Total Files</span>
            <p class="stat-value">{{ $documents->count() }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Active</span>
            <p class="stat-value">{{ $activeCount }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Archived</span>
            <p class="stat-value">{{ $archivedCount }}</p>
        </div>
        <div class="sx-board-stat">
            <span class="stat-label">Categories</span>
            <p class="stat-value">{{ $byCategory->count() }}</p>
        </div>
    </div>

    <div class="sx-board-panel">
        <div class="sx-board-panel-body">
            <div class="sx-board-panel-head">
                <h5><i class="fa fa-folder-open-o"></i> Documents</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="boardDocumentsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Linked To</th>
                            <th>File</th>
                            <th>Uploaded</th>
                            <th>Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $index => $doc)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $doc->title }}</strong>
                                    @if($doc->description)
                                        <div class="doc-preview mt-1">{{ \Illuminate\Support\Str::limit($doc->description, 90) }}</div>
                                    @endif
                                </td>
                                <td><span class="sx-board-chip">{{ $doc->category }}</span></td>
                                <td class="small">
                                    @if($doc->meeting)
                                        <div><i class="fa fa-calendar"></i> {{ $doc->meeting->title }}</div>
                                    @endif
                                    @if($doc->resolution)
                                        <div><i class="fa fa-gavel"></i> {{ $doc->resolution->resolution_number ?: $doc->resolution->title }}</div>
                                    @endif
                                    @if($doc->committee)
                                        <div><i class="fa fa-sitemap"></i> {{ $doc->committee->committee_name }}</div>
                                    @endif
                                    @if(!$doc->meeting && !$doc->resolution && !$doc->committee)
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="small">
                                    {{ $doc->original_filename ?: '-' }}
                                    <div class="meeting-meta">{{ $doc->file_size_label }}</div>
                                </td>
                                <td class="small">
                                    {{ $doc->created_at ? $doc->created_at->format('d M Y H:i') : '-' }}
                                    @if($doc->uploaded_by_name)
                                        <div class="meeting-meta">by {{ $doc->uploaded_by_name }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($doc->status === 'Active')
                                        <span class="sx-board-chip is-ok">Active</span>
                                    @else
                                        <span class="sx-board-chip is-muted">Archived</span>
                                    @endif
                                </td>
                                <td class="text-nowrap col-actions">
                                    <a href="{{ route('admin.school_board.documents.download', $doc->documentID) }}"
                                       class="btn btn-sm sx-board-action" title="Download">
                                        <i class="fa fa-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm sx-board-action edit-document-btn"
                                        data-id="{{ $doc->documentID }}"
                                        data-title="{{ $doc->title }}"
                                        data-category="{{ $doc->category }}"
                                        data-description="{{ $doc->description }}"
                                        data-meeting="{{ $doc->meetingID }}"
                                        data-resolution="{{ $doc->resolutionID }}"
                                        data-committee="{{ $doc->committeeID }}"
                                        data-status="{{ $doc->status }}"
                                        data-filename="{{ $doc->original_filename }}"
                                        title="Edit">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm sx-board-action delete-document-btn"
                                        data-id="{{ $doc->documentID }}"
                                        data-title="{{ $doc->title }}"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No documents yet. Click <strong>Upload Document</strong> to add the first file.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="table-scroll-hint mb-0"><i class="fa fa-arrows-h"></i> Scroll table sideways to see all columns — action buttons stay on the right.</p>
        </div>
    </div>
</div>

{{-- Upload / Edit Modal --}}
<div class="modal fade sx-board-modal" id="documentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">School Board</div>
                    <h5 class="modal-title" id="documentModalTitle">Upload Document</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="documentForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="documentID" id="documentID">
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-8 mb-2">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Category</label>
                            <select class="form-select" name="category" id="category">
                                <option value="General">General</option>
                                <option value="Agenda">Agenda</option>
                                <option value="Minutes">Minutes</option>
                                <option value="Resolution">Resolution</option>
                                <option value="Policy">Policy</option>
                                <option value="Report">Report</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-12 mb-2">
                            <label>Description</label>
                            <textarea class="form-control" name="description" id="description" rows="2"></textarea>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Link Meeting</label>
                            <select class="form-select" name="meetingID" id="meetingID">
                                <option value="">- None -</option>
                                @foreach($meetings as $m)
                                    <option value="{{ $m->meetingID }}">
                                        {{ $m->meeting_date ? $m->meeting_date->format('d M Y') : '' }} - {{ $m->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Link Resolution</label>
                            <select class="form-select" name="resolutionID" id="resolutionID">
                                <option value="">- None -</option>
                                @foreach($resolutions as $r)
                                    <option value="{{ $r->resolutionID }}">
                                        {{ $r->resolution_number ?: '#' . $r->resolutionID }} - {{ \Illuminate\Support\Str::limit($r->title, 35) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Link Committee</label>
                            <select class="form-select" name="committeeID" id="committeeID">
                                <option value="">- None -</option>
                                @foreach($committees as $c)
                                    <option value="{{ $c->committeeID }}">{{ $c->committee_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8 mb-2">
                            <label>
                                File <span class="text-danger" id="fileRequiredMark">*</span>
                            </label>
                            <input type="file" class="form-control" name="document_file" id="document_file"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.txt,.csv,.zip">
                            <small class="text-muted" id="fileHint">Max 10MB. PDF, Office, images, ZIP.</small>
                            <div class="meeting-meta mt-1" id="currentFileLabel" style="display:none;"></div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="Active">Active</option>
                                <option value="Archived">Archived</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="documentSubmitBtn">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
    if (typeof jQuery !== 'undefined' && typeof bootstrap !== 'undefined') {
        var $ = jQuery;
        if (!($.fn.modal && $.fn.modal._sxShim)) {
            $.fn.modal = function (action) {
                return this.each(function () {
                    var el = this;
                    var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
                    if (action === 'show') instance.show();
                    else if (action === 'hide') instance.hide();
                    else if (action === 'toggle') instance.toggle();
                });
            };
            $.fn.modal._sxShim = true;
        }
    }
})();
</script>
<script>
(function () {
    function ready(fn) {
        if (document.readyState !== 'loading') fn();
        else document.addEventListener('DOMContentLoaded', fn);
    }

    ready(function () {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
    const form = document.getElementById('documentForm');
    const modal = document.getElementById('documentModal');
    if (!form || !modal) return;

    function openModal(el) {
        if (!el) return;
        if (window.jQuery && jQuery.fn && typeof jQuery.fn.modal === 'function') {
            jQuery(el).modal('show');
            return;
        }
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
    }

    function closeModal(el) {
        if (!el) return;
        if (window.jQuery && jQuery.fn && typeof jQuery.fn.modal === 'function') {
            jQuery(el).modal('hide');
            return;
        }
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        }
    }

    function jsonHeaders() {
        return {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf
        };
    }

    function parseErrorMessage(data, fallback) {
        if (!data) return fallback;
        if (data.message) return data.message;
        if (data.errors) {
            try { return Object.values(data.errors).flat().join('\n'); } catch (e) {}
        }
        return fallback;
    }

    function resetForm() {
        form.reset();
        document.getElementById('documentID').value = '';
        document.getElementById('category').value = 'General';
        document.getElementById('status').value = 'Active';
        document.getElementById('document_file').required = true;
        document.getElementById('fileRequiredMark').style.display = '';
        document.getElementById('currentFileLabel').style.display = 'none';
        document.getElementById('documentModalTitle').textContent = 'Upload Document';
        document.getElementById('documentSubmitBtn').textContent = 'Upload';
    }

    document.getElementById('openAddDocumentBtn').addEventListener('click', function () {
        resetForm();
        openModal(modal);
    });

    document.querySelectorAll('.edit-document-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('documentID').value = btn.dataset.id || '';
            document.getElementById('title').value = btn.dataset.title || '';
            document.getElementById('category').value = btn.dataset.category || 'General';
            document.getElementById('description').value = btn.dataset.description || '';
            document.getElementById('meetingID').value = btn.dataset.meeting || '';
            document.getElementById('resolutionID').value = btn.dataset.resolution || '';
            document.getElementById('committeeID').value = btn.dataset.committee || '';
            document.getElementById('status').value = btn.dataset.status || 'Active';
            document.getElementById('document_file').value = '';
            document.getElementById('document_file').required = false;
            document.getElementById('fileRequiredMark').style.display = 'none';
            const label = document.getElementById('currentFileLabel');
            label.style.display = '';
            label.textContent = 'Current file: ' + (btn.dataset.filename || '-') + ' (leave empty to keep)';
            document.getElementById('documentModalTitle').textContent = 'Edit Document';
            document.getElementById('documentSubmitBtn').textContent = 'Update';
            openModal(modal);
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = document.getElementById('documentID').value;
        const url = id
            ? @json(route('admin.school_board.documents.update'))
            : @json(route('admin.school_board.documents.store'));
        const fd = new FormData(form);

        fetch(url, { method: 'POST', headers: jsonHeaders(), body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    Swal.fire('Error', parseErrorMessage(res.data, 'Could not save document.'), 'error');
                    return;
                }
                closeModal(modal);
                Swal.fire({ icon: 'success', title: res.data.message, timer: 1400, showConfirmButton: false })
                    .then(function () { window.location.reload(); });
            })
            .catch(function () {
                Swal.fire('Error', 'Network error while saving document.', 'error');
            });
    });

    document.querySelectorAll('.delete-document-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Delete document?',
                text: btn.dataset.title || 'File will be permanently removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                const fd = new FormData();
                fd.append('_token', csrf);
                fd.append('documentID', btn.dataset.id || '');
                fetch(@json(route('admin.school_board.documents.delete')), {
                    method: 'POST',
                    headers: jsonHeaders(),
                    body: fd,
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                .then(function (res) {
                    if (!res.ok || !res.data.success) {
                        Swal.fire('Error', parseErrorMessage(res.data, 'Could not delete document.'), 'error');
                        return;
                    }
                    Swal.fire({ icon: 'success', title: res.data.message, timer: 1200, showConfirmButton: false })
                        .then(function () { window.location.reload(); });
                })
                .catch(function () {
                    Swal.fire('Error', 'Network error while deleting document.', 'error');
                });
            });
        });
    });
    });
})();
</script>
@endpush
