@extends('layouts.admin_corp')
@section('title', 'Income Categories - ShuleXpert')
@section('page_title', 'Income Categories')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-icat-page,
    .sx-icat-page .btn,
    .sx-icat-page .form-control,
    .sx-icat-page .form-select,
    .sx-icat-page .table,
    .sx-icat-modal,
    .sx-icat-modal .btn,
    .sx-icat-modal .form-control,
    .sx-icat-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-icat-page .fa,
    .sx-icat-modal .fa { font-family: FontAwesome !important; }
    .sx-icat-page,
    .sx-icat-page label,
    .sx-icat-page p,
    .sx-icat-page small,
    .sx-icat-page .text-muted,
    .sx-icat-page strong,
    .sx-icat-page h2,
    .sx-icat-page td,
    .sx-icat-page th { color: #000; }
    .sx-icat-page .btn,
    .sx-icat-page .form-control,
    .sx-icat-page .form-select,
    .sx-icat-page .card,
    .sx-icat-page .alert,
    .sx-icat-page .badge,
    .sx-icat-modal .btn,
    .sx-icat-modal .form-control,
    .sx-icat-modal .form-select,
    .sx-icat-modal .modal-content { border-radius: 0 !important; }

    .sx-icat-toolbar,
    .sx-icat-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-icat-toolbar { padding: 1rem 1.15rem; }
    .sx-icat-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-icat-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-icat-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-icat-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-icat-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-icat-panel-title {
        font-size: 0.95rem; font-weight: 800; margin: 0 0 0.85rem; color: #000;
    }

    .sx-icat-page .btn-primary-custom,
    .sx-icat-page .btn-primary,
    .sx-icat-modal .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-icat-page .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-icat-page .form-control,
    .sx-icat-page .form-select,
    .sx-icat-modal .form-control,
    .sx-icat-modal .form-select,
    .sx-icat-modal textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-icat-page label,
    .sx-icat-modal label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.3rem;
    }
    .sx-icat-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-icat-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-icat-page .badge.badge-success,
    .sx-icat-page .badge.badge-success { background:#198754!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-icat-page .badge.badge-secondary,
    .sx-icat-page .badge.badge-secondary { background:#6c757d!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }

    .sx-icat-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-icat-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem);
        margin: 0.75rem auto;
        display: flex;
        align-items: flex-start;
    }
    .sx-icat-modal .modal-content {
        border: 0 !important;
        border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem);
        width: 100%;
        display: flex !important;
        flex-direction: column;
        overflow: hidden;
        background: #fff !important;
        color: #000 !important;
    }
    .sx-icat-modal .modal-content > form {
        display: flex !important;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        margin: 0;
    }
    .sx-icat-modal .modal-header {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    .sx-icat-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-icat-modal .modal-title {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-icat-modal .btn-close { color: #000 !important; opacity: 1; margin-left: auto; }
    .sx-icat-modal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: calc(100vh - 11rem);
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    .sx-icat-modal .modal-footer {
        flex: 0 0 auto !important;
        background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important;
        gap: 0.5rem;
        display: flex !important;
        flex-wrap: wrap;
        justify-content: flex-end;
    }
    .sx-icat-modal .btn-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
</style>
@endpush

@section('content')
<div class="sx-icat-page">
    <div class="sx-icat-toolbar">
        <div class="sx-icat-toolbar-row">
            <div>
                <h2 class="section-title">Income Categories</h2>
                <p class="section-hint">Define and manage categories used when recording school income.</p>
            </div>
            <div class="sx-icat-btns">
                <a href="{{ route('accountant.income.create') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-plus"></i> Record Income
                </a>
                <a href="{{ route('accountant.income.index') }}" class="btn btn-primary-custom btn-sm">
                    <i class="fa fa-list"></i> Back to Income
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="sx-icat-panel">
                <div class="sx-icat-panel-body">
                    <h3 class="sx-icat-panel-title">Add New Category</h3>
                    <form action="{{ route('accountant.income_categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name">Category Name</label>
                            <input id="name" name="name" type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom btn-sm">
                            <i class="fa fa-save"></i> Save Category
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="sx-icat-panel">
                <div class="sx-icat-panel-body">
                    <h3 class="sx-icat-panel-title">Income Categories List</h3>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ Str::limit($category->description, 50) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $category->status == 'Active' ? 'success' : 'secondary' }}">
                                            {{ $category->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-bs-toggle="modal" data-target="#editModal{{ $category->id }}" data-bs-target="#editModal{{ $category->id }}">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <form action="{{ route('accountant.income_categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to remove this category?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No categories defined yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach($categories as $category)
<div class="modal fade sx-icat-modal" id="editModal{{ $category->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $category->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Accountant</div>
                    <h5 class="modal-title" id="editModalLabel{{ $category->id }}">Edit Category</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('accountant.income_categories.update', $category->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Category Name</label>
                        <input name="name" type="text" class="form-control" value="{{ $category->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="Active" {{ $category->status == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ $category->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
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
</script>
@endpush
