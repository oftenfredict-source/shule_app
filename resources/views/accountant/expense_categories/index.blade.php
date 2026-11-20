@extends('layouts.admin_corp')
@section('title', 'Expense Categories - ShuleXpert')
@section('page_title', 'Expense Categories')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-ecat-page,
    .sx-ecat-page .btn,
    .sx-ecat-page .form-control,
    .sx-ecat-page .form-select,
    .sx-ecat-page .table,
    .sx-ecat-modal,
    .sx-ecat-modal .btn,
    .sx-ecat-modal .form-control,
    .sx-ecat-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-ecat-page .fa,
    .sx-ecat-modal .fa { font-family: FontAwesome !important; }
    .sx-ecat-page,
    .sx-ecat-page label,
    .sx-ecat-page p,
    .sx-ecat-page small,
    .sx-ecat-page .text-muted,
    .sx-ecat-page strong,
    .sx-ecat-page h2,
    .sx-ecat-page td,
    .sx-ecat-page th { color: #000; }
    .sx-ecat-page .btn,
    .sx-ecat-page .form-control,
    .sx-ecat-page .form-select,
    .sx-ecat-page .card,
    .sx-ecat-page .alert,
    .sx-ecat-page .badge,
    .sx-ecat-modal .btn,
    .sx-ecat-modal .form-control,
    .sx-ecat-modal .form-select,
    .sx-ecat-modal .modal-content { border-radius: 0 !important; }

    .sx-ecat-toolbar,
    .sx-ecat-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-ecat-toolbar { padding: 1rem 1.15rem; }
    .sx-ecat-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-ecat-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-ecat-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-ecat-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-ecat-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-ecat-panel-title {
        font-size: 0.95rem; font-weight: 800; margin: 0 0 0.85rem; color: #000;
    }

    .sx-ecat-page .btn-primary-custom,
    .sx-ecat-page .btn-primary,
    .sx-ecat-modal .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-ecat-page .btn-outline-primary {
        border-radius: 0 !important;
        font-weight: 700;
        border-color: #940000 !important;
        color: #940000 !important;
        background: #fff !important;
    }
    .sx-ecat-page .sx-ecat-action {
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
    .sx-ecat-page .sx-ecat-action:hover {
        background: #940000 !important;
        color: #fff !important;
    }
    .sx-ecat-page .sx-ecat-action.is-danger {
        border-color: #940000 !important;
        color: #940000 !important;
    }
    .sx-ecat-page .sx-ecat-action.is-danger:hover {
        background: #940000 !important;
        color: #fff !important;
    }
    .sx-ecat-page .form-control,
    .sx-ecat-page .form-select,
    .sx-ecat-modal .form-control,
    .sx-ecat-modal .form-select,
    .sx-ecat-modal textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-ecat-page label,
    .sx-ecat-modal label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.3rem;
    }
    .sx-ecat-page .table thead th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-ecat-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-ecat-page .badge.badge-success,
    .sx-ecat-page .badge.badge-success { background:#198754!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-sa-content-wrap .sx-ecat-page .badge.badge-secondary,
    .sx-ecat-page .badge.badge-secondary { background:#6c757d!important; color:#fff!important; -webkit-text-fill-color:#fff!important; }

    .swal2-container { z-index: 30000 !important; }
    .sx-ecat-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-ecat-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem);
        margin: 0.75rem auto;
        display: flex;
        align-items: flex-start;
    }
    .sx-ecat-modal .modal-content {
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
    .sx-ecat-modal .modal-content > form {
        display: flex !important;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        margin: 0;
    }
    .sx-ecat-modal .modal-header {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    .sx-ecat-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-ecat-modal .modal-title {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-ecat-modal .btn-close { color: #000 !important; opacity: 1; margin-left: auto; }
    .sx-ecat-modal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: calc(100vh - 11rem);
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    .sx-ecat-modal .modal-footer {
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
    .sx-ecat-modal .btn-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
</style>
@endpush

@section('content')
<div class="sx-ecat-page">
    <div class="sx-ecat-toolbar">
        <div class="sx-ecat-toolbar-row">
            <div>
                <h2 class="section-title">Expense Categories</h2>
                <p class="section-hint">Define and manage categories used when recording school expenses.</p>
            </div>
            <div class="sx-ecat-btns">
                <a href="{{ route('accountant.expenses.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa fa-file-text-o"></i> Record Expense
                </a>
                <a href="{{ route('accountant.expenses.index') }}" class="btn btn-primary-custom btn-sm">
                    <i class="fa fa-list"></i> Back to Expenses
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
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="sx-ecat-panel">
                <div class="sx-ecat-panel-body">
                    <h3 class="sx-ecat-panel-title">Add New Category</h3>
                    <form method="POST" action="{{ route('accountant.expense_categories.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required maxlength="150" placeholder="e.g., Utilities" />
                        </div>
                        <div class="mb-3">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="2" maxlength="500" placeholder="Optional hint about this category.">{{ old('description') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom btn-sm">
                            <i class="fa fa-plus"></i> Add Category
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="sx-ecat-panel">
                <div class="sx-ecat-panel-body">
                    <h3 class="sx-ecat-panel-title">Categories</h3>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td>
                                            <span class="badge badge-{{ $category->status == 'Active' ? 'success' : 'secondary' }}">{{ $category->status }}</span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm sx-ecat-action" title="Edit" data-toggle="modal" data-bs-toggle="modal" data-target="#editModal{{ $category->expense_categoryID }}" data-bs-target="#editModal{{ $category->expense_categoryID }}">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <form action="{{ route('accountant.expense_categories.destroy', $category->expense_categoryID) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this category? If it is in use, it will be set to Inactive instead.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm sx-ecat-action is-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No categories defined yet.</td>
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
<div class="modal fade sx-ecat-modal" id="editModal{{ $category->expense_categoryID }}" tabindex="-1" aria-labelledby="editModalLabel{{ $category->expense_categoryID }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Accountant</div>
                    <h5 class="modal-title" id="editModalLabel{{ $category->expense_categoryID }}">Edit Category</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('accountant.expense_categories.update', $category->expense_categoryID) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name{{ $category->expense_categoryID }}">Name</label>
                        <input type="text" class="form-control" id="name{{ $category->expense_categoryID }}" name="name" value="{{ $category->name }}" required maxlength="150">
                    </div>
                    <div class="mb-3">
                        <label for="description{{ $category->expense_categoryID }}">Description</label>
                        <textarea class="form-control" id="description{{ $category->expense_categoryID }}" name="description" rows="2" maxlength="500">{{ $category->description }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label for="status{{ $category->expense_categoryID }}">Status</label>
                        <select class="form-select" id="status{{ $category->expense_categoryID }}" name="status">
                            <option value="Active" {{ $category->status == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ $category->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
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
