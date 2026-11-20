@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Incoming Resources - ShuleXpert')
@section('page_title', 'Incoming Resources')
@section('page_breadcrumb', 'Resources')
@section('content')

<style>
    .sx-ir-page,
    .sx-ir-page .btn,
    .sx-ir-page .form-control,
    .sx-ir-page .form-select,
    .sx-ir-page .table,
    .sx-ir-modal,
    .sx-ir-modal .btn,
    .sx-ir-modal .form-control,
    .sx-ir-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-ir-page .fa,
    .sx-ir-modal .fa { font-family: FontAwesome !important; }
    .sx-ir-page,
    .sx-ir-page label,
    .sx-ir-page p,
    .sx-ir-page small,
    .sx-ir-page .text-muted,
    .sx-ir-page strong,
    .sx-ir-page h2,
    .sx-ir-page td,
    .sx-ir-page th,
    .sx-ir-page .section-title { color: #000; }
    .sx-ir-page .btn,
    .sx-ir-page .form-control,
    .sx-ir-page .form-select,
    .sx-ir-page .card,
    .sx-ir-page .alert,
    .sx-ir-page .badge,
    .sx-ir-page .list-group-item,
    .sx-ir-modal .btn,
    .sx-ir-modal .form-control,
    .sx-ir-modal .form-select,
    .sx-ir-modal .modal-content,
    .sx-ir-modal .badge { border-radius: 0 !important; }

    .sx-ir-toolbar,
    .sx-ir-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-ir-toolbar { padding: 1rem 1.15rem; }
    .sx-ir-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-ir-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-ir-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-ir-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-ir-page .form-control,
    .sx-ir-page .form-select,
    .sx-ir-modal .form-control,
    .sx-ir-modal .form-select,
    .sx-ir-modal textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sx-ir-page .form-control:focus,
    .sx-ir-page .form-select:focus,
    .sx-ir-modal .form-control:focus,
    .sx-ir-modal .form-select:focus {
        border-color: #940000 !important;
        box-shadow: 0 0 0 0.18rem rgba(148, 0, 0, 0.12) !important;
    }

    .sx-ir-page .resources-menu {
        gap: 0.35rem;
        flex-wrap: wrap;
        border: 1px solid #f0e4e4 !important;
        border-top: 1px solid #f0e4e4 !important;
        background: #fff !important;
        padding: 0.45rem;
        margin-bottom: 1rem;
    }
    .sx-ir-page .resources-menu .list-group-item {
        cursor: pointer;
        border: 1px solid #e6e6e6 !important;
        border-radius: 0 !important;
        background: #fff !important;
        color: #000 !important;
        font-weight: 800;
        font-size: 0.78rem;
        letter-spacing: 0.03em;
        padding: 0.65rem 0.85rem;
    }
    .sx-ir-page .resources-menu .list-group-item.active {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .sx-ir-page .resources-menu .list-group-item.active i { color: #fff !important; }
    .sx-ir-page .resources-menu .list-group-item:not(.active) i { color: #940000 !important; }

    .sx-ir-page .section-title {
        font-weight: 800;
        font-size: 0.82rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.85rem;
    }
    .sx-ir-page .resource-row-block {
        border: 1px solid #f0e4e4 !important;
        border-top: 3px solid #940000 !important;
        border-left: 1px solid #f0e4e4 !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04) !important;
        border-radius: 0 !important;
        background: #fff !important;
    }
    .sx-ir-page .table thead.bg-primary-custom th,
    .sx-ir-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-color: #f0e4e4 !important;
    }
    .sx-ir-page .btn-outline-primary {
        border-radius: 0 !important;
        border-color: #940000 !important;
        color: #940000 !important;
        font-weight: 700;
    }
    .sx-ir-page .btn-outline-primary:hover {
        background: #fff5f5 !important;
        color: #7a0000 !important;
    }
    .sx-ir-page .btn-danger {
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-ir-page .alert {
        border-radius: 0 !important;
        border-left: 4px solid #940000;
    }

    .form-loading {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid rgba(148, 0, 0, 0.25);
        background: rgba(148, 0, 0, 0.05);
        margin-bottom: 12px;
    }
    .form-progress {
        position: relative;
        flex: 1;
        height: 8px;
        background: #f0f0f0;
        overflow: hidden;
    }
    .form-progress::after {
        content: "";
        position: absolute;
        left: -40%;
        width: 40%;
        height: 100%;
        background: #940000;
        animation: sxIrProgressSlide 1.1s linear infinite;
    }
    @keyframes sxIrProgressSlide {
        0% { left: -40%; }
        100% { left: 100%; }
    }

    .swal2-container { z-index: 30000 !important; }
    .sx-ir-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-ir-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem);
        margin: 0.75rem auto;
        display: flex;
        align-items: flex-start;
        max-width: min(640px, 96vw);
        width: min(640px, 96vw);
    }
    .sx-ir-modal .modal-content {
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
    .sx-ir-modal .modal-content > form {
        display: flex !important;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        margin: 0;
    }
    .sx-ir-modal .modal-header {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    .sx-ir-modal .sx-reg-kicker {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.2rem;
    }
    .sx-ir-modal .modal-title {
        background: transparent !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700;
        font-size: 1.05rem;
        margin: 0;
    }
    .sx-ir-modal .modal-title i { color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    .sx-ir-modal .btn-close { opacity: 1; margin-left: auto; }
    .sx-ir-modal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: calc(100vh - 11rem);
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    .sx-ir-modal .modal-footer {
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
    .sx-ir-modal .btn-secondary,
    .sx-ir-modal .btn-light {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
</style>

<div class="sx-ir-page">
    <div class="sx-ir-toolbar">
        <div class="sx-ir-toolbar-row">
            <div>
                <h2 class="section-title">Incoming Resources</h2>
                <p class="section-hint">Register resources, record receipts, and update inventory items.</p>
            </div>
        </div>
    </div>

    <div class="sx-ir-panel">
        <div class="sx-ir-panel-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                </div>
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

            <div class="form-loading" id="resourcesLoading">
                <span><i class="fa fa-spinner fa-spin text-primary-custom"></i> Saving...</span>
                <div class="form-progress"></div>
            </div>

            <div class="list-group list-group-horizontal resources-menu">
                <a class="list-group-item active flex-fill text-center" data-target="#section-add-resources">
                    <i class="fa fa-plus-circle"></i> Add New Resources
                </a>
                <a class="list-group-item flex-fill text-center" data-target="#section-view-resources">
                    <i class="fa fa-list"></i> View Resources
                </a>
                <a class="list-group-item flex-fill text-center" data-target="#section-record-incoming">
                    <i class="fa fa-download"></i> Record Incoming Resources
                </a>
            </div>

            <div id="section-add-resources" class="resources-section">
                <div class="section-title d-flex justify-content-between align-items-center flex-wrap" style="gap:0.5rem;">
                    <span>Add New Resources</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addResourceRow">
                        <i class="fa fa-plus"></i> Add Another Resource
                    </button>
                </div>
                <form method="POST" action="{{ route('school_resources.store') }}" class="js-show-loading">
                    @csrf
                    <div id="resourcesContainer">
                        <div class="resource-row-block card mb-3">
                            <div class="card-body p-3">
                                <div class="row align-items-center">
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold">Resource Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="resources[0][resource_name]" placeholder="e.g. Chairs, Laptops" required>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold">Type <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" name="resources[0][resource_type]" required>
                                            <option value="">Select Type</option>
                                            <option value="Physical">Physical</option>
                                            <option value="Learning">Learning</option>
                                            <option value="ICT">ICT</option>
                                            <option value="Utility">Utility</option>
                                            <option value="Consumable">Consumable</option>
                                            <option value="Financial">Financial</option>
                                            <option value="Human">Human</option>
                                            <option value="Laboratory Apparatus">Laboratory Apparatus</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="small font-weight-bold">Requires Qty</label>
                                        <select class="form-select form-select-sm requires-qty" name="resources[0][requires_quantity]">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold">Quantity</label>
                                        <input type="number" class="form-control form-control-sm qty-input" name="resources[0][quantity]" min="0" value="0">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="small font-weight-bold">Requires Price</label>
                                        <select class="form-select form-select-sm requires-price" name="resources[0][requires_price]">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold">Price (Per Unit)</label>
                                        <input type="number" class="form-control form-control-sm price-input" name="resources[0][unit_price]" min="0" step="0.01" value="0">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold">Total Price</label>
                                        <input type="number" class="form-control form-control-sm total-input" readonly value="0">
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end mb-2">
                                        <button type="button" class="btn btn-sm btn-danger remove-row w-100" style="display:none;">
                                            <i class="fa fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-primary-custom" type="submit">
                            <i class="fa fa-save"></i> Save All Resources
                        </button>
                    </div>
                </form>
            </div>

            <div id="section-view-resources" class="resources-section d-none">
                <div class="section-title">Resources List</div>
                @if(isset($resources) && $resources->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($resources as $resource)
                                    <tr>
                                        <td>{{ $resource->resource_name }}</td>
                                        <td>{{ $resource->resource_type }}</td>
                                        <td>{{ $resource->requires_quantity ? ($resource->quantity ?? 0) : 'N/A' }}</td>
                                        <td>{{ $resource->requires_price ? number_format($resource->unit_price, 0) : 'N/A' }}</td>
                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-toggle="modal"
                                                data-bs-toggle="modal"
                                                data-target="#editResourceModal"
                                                data-bs-target="#editResourceModal"
                                                data-id="{{ $resource->resourceID }}"
                                                data-name="{{ $resource->resource_name }}"
                                                data-type="{{ $resource->resource_type }}"
                                                data-requires="{{ $resource->requires_quantity ? 1 : 0 }}"
                                                data-requires-price="{{ $resource->requires_price ? 1 : 0 }}"
                                                data-qty="{{ $resource->quantity }}"
                                                data-price="{{ $resource->unit_price }}"
                                            >
                                                <i class="fa fa-pencil"></i> Edit
                                            </button>
                                            <form method="POST" action="{{ route('school_resources.delete') }}" style="display:inline-block;" class="js-show-loading">
                                                @csrf
                                                <input type="hidden" name="resourceID" value="{{ $resource->resourceID }}">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this resource?')">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">No resources found.</div>
                @endif
            </div>

            <div id="section-record-incoming" class="resources-section d-none">
                <div class="section-title">Record Incoming Resources</div>
                <form method="POST" action="{{ route('incoming_resources.store') }}" class="js-show-loading">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="incoming_resource">Select Resource</label>
                            <select class="form-select" id="incoming_resource" name="resourceID" required>
                                <option value="">-- Select Resource --</option>
                                @foreach(($resources ?? []) as $resource)
                                    <option
                                        value="{{ $resource->resourceID }}"
                                        data-requires="{{ $resource->requires_quantity ? 1 : 0 }}"
                                        data-requires-price="{{ $resource->requires_price ? 1 : 0 }}"
                                        data-price="{{ $resource->unit_price }}"
                                    >
                                        {{ $resource->resource_name }} ({{ $resource->resource_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="received_date">Date Received</label>
                            <input type="date" class="form-control" id="received_date" name="received_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="incoming_quantity">Quantity</label>
                            <input type="number" class="form-control" id="incoming_quantity" name="quantity" min="0" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="incoming_unit_price">Price (Per Unit)</label>
                            <input type="number" class="form-control" id="incoming_unit_price" name="unit_price" min="0" step="0.01" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="incoming_total_price">Total Price</label>
                            <input type="number" class="form-control" id="incoming_total_price" readonly value="0">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" for="incoming_note">Note</label>
                            <textarea class="form-control" id="incoming_note" name="note" rows="2"></textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary-custom" type="submit">
                        <i class="fa fa-check"></i> Record Incoming
                    </button>
                </form>

                @if(isset($incomingRecords) && $incomingRecords->count() > 0)
                    <div class="section-title mt-4">Recent Incoming</div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Resource</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($incomingRecords as $record)
                                    @php
                                        $resource = ($resources ?? collect())->firstWhere('resourceID', $record->resourceID);
                                    @endphp
                                    <tr>
                                        <td>{{ $record->received_date }}</td>
                                        <td>{{ $resource->resource_name ?? 'N/A' }}</td>
                                        <td>{{ $record->quantity ?? 'N/A' }}</td>
                                        <td>{{ $record->total_price > 0 ? number_format($record->total_price, 0) : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Edit Resource Modal --}}
<div class="modal fade sx-ir-modal" id="editResourceModal" tabindex="-1" role="dialog" aria-labelledby="editResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Resources</div>
                    <h5 class="modal-title" id="editResourceModalLabel"><i class="fa fa-pencil"></i> Update Resource</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('school_resources.update') }}" class="js-show-loading">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="resourceID" id="edit_resource_id">
                    <div class="form-group mb-3">
                        <label for="edit_resource_name">Resource Name</label>
                        <input type="text" class="form-control" id="edit_resource_name" name="resource_name" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_resource_type">Type</label>
                        <select class="form-select" id="edit_resource_type" name="resource_type" required>
                            <option value="Physical">Physical</option>
                            <option value="Learning">Learning</option>
                            <option value="ICT">ICT</option>
                            <option value="Utility">Utility</option>
                            <option value="Consumable">Consumable</option>
                            <option value="Financial">Financial</option>
                            <option value="Human">Human</option>
                            <option value="Laboratory Apparatus">Laboratory Apparatus</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_requires_quantity">Requires Quantity</label>
                        <select class="form-select" id="edit_requires_quantity" name="requires_quantity">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_requires_price">Requires Price</label>
                        <select class="form-select" id="edit_requires_price" name="requires_price">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_quantity">Quantity</label>
                        <input type="number" class="form-control" id="edit_quantity" name="quantity" min="0">
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_unit_price">Price (Per Unit)</label>
                        <input type="number" class="form-control" id="edit_unit_price" name="unit_price" min="0" step="0.01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="fa fa-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
    var $ = jQuery;
    if ($.fn.modal && $.fn.modal._sxShim) return;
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
})();
</script>
<script>
    (function() {
        const loadingBar = document.getElementById('resourcesLoading');
        const loadingForms = document.querySelectorAll('.js-show-loading');
        if (loadingForms.length) {
            loadingForms.forEach(form => {
                form.addEventListener('submit', () => {
                    if (loadingBar) {
                        loadingBar.style.display = 'flex';
                    }
                });
            });
        }

        const menuItems = document.querySelectorAll('.resources-menu .list-group-item');
        const sections = document.querySelectorAll('.resources-section');

        function showSection(targetId) {
            sections.forEach(section => {
                if (section.id === targetId) {
                    section.classList.remove('d-none');
                } else {
                    section.classList.add('d-none');
                }
            });
        }

        menuItems.forEach(item => {
            item.addEventListener('click', function() {
                menuItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                const target = this.getAttribute('data-target');
                if (target) {
                    showSection(target.replace('#', ''));
                }
            });
        });

        const resourcesContainer = document.getElementById('resourcesContainer');
        const addResourceRow = document.getElementById('addResourceRow');

        function updateRowTotal(row) {
            const requiresQtyElem = row.querySelector('.requires-qty');
            const requiresPriceElem = row.querySelector('.requires-price');
            if (!requiresQtyElem || !requiresPriceElem) return;

            const requiresQty = requiresQtyElem.value === '1';
            const requiresPrice = requiresPriceElem.value === '1';
            const qtyInput = row.querySelector('.qty-input');
            const priceInput = row.querySelector('.price-input');
            const totalInput = row.querySelector('.total-input');
            const qty = parseFloat(qtyInput.value || 0);
            const price = parseFloat(priceInput.value || 0);
            const total = requiresPrice ? (requiresQty ? qty * price : price) : 0;
            totalInput.value = total.toFixed(2);
            qtyInput.disabled = !requiresQty;
            priceInput.disabled = !requiresPrice;
            if (!requiresQty) qtyInput.value = 0;
            if (!requiresPrice) priceInput.value = 0;
        }

        function bindRowEvents(row) {
            row.querySelector('.requires-qty').addEventListener('change', () => updateRowTotal(row));
            row.querySelector('.requires-price').addEventListener('change', () => updateRowTotal(row));
            row.querySelector('.qty-input').addEventListener('input', () => updateRowTotal(row));
            row.querySelector('.price-input').addEventListener('input', () => updateRowTotal(row));
            const removeBtn = row.querySelector('.remove-row');
            if (removeBtn) {
                removeBtn.addEventListener('click', () => {
                    const count = resourcesContainer.querySelectorAll('.resource-row-block').length;
                    if (count > 1) {
                        row.remove();
                        updateRemoveButtons();
                    }
                });
            }
            updateRowTotal(row);
        }

        function updateRemoveButtons() {
            const blocks = resourcesContainer.querySelectorAll('.resource-row-block');
            blocks.forEach((block) => {
                const btn = block.querySelector('.remove-row');
                if (btn) {
                    btn.style.display = blocks.length > 1 ? 'block' : 'none';
                }
            });
        }

        if (resourcesContainer) {
            resourcesContainer.querySelectorAll('.resource-row-block').forEach(bindRowEvents);
        }

        if (addResourceRow) {
            addResourceRow.addEventListener('click', () => {
                const index = resourcesContainer.querySelectorAll('.resource-row-block').length;
                const block = document.createElement('div');
                block.className = 'resource-row-block card mb-3';
                block.innerHTML = `
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-2">
                                <label class="small font-weight-bold">Resource Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="resources[${index}][resource_name]" placeholder="e.g. Chairs, Laptops" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold">Type <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" name="resources[${index}][resource_type]" required>
                                    <option value="">Select Type</option>
                                    <option value="Physical">Physical</option>
                                    <option value="Learning">Learning</option>
                                    <option value="ICT">ICT</option>
                                    <option value="Utility">Utility</option>
                                    <option value="Consumable">Consumable</option>
                                    <option value="Financial">Financial</option>
                                    <option value="Human">Human</option>
                                    <option value="Laboratory Apparatus">Laboratory Apparatus</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="small font-weight-bold">Requires Qty</label>
                                <select class="form-select form-select-sm requires-qty" name="resources[${index}][requires_quantity]">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold">Quantity</label>
                                <input type="number" class="form-control form-control-sm qty-input" name="resources[${index}][quantity]" min="0" value="0">
                            </div>
                            <div class="col-md-2 mb-2">
                                <label class="small font-weight-bold">Requires Price</label>
                                <select class="form-select form-select-sm requires-price" name="resources[${index}][requires_price]">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold">Price (Per Unit)</label>
                                <input type="number" class="form-control form-control-sm price-input" name="resources[${index}][unit_price]" min="0" step="0.01" value="0">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="small font-weight-bold">Total Price</label>
                                <input type="number" class="form-control form-control-sm total-input" readonly value="0">
                            </div>
                            <div class="col-md-4 d-flex align-items-end mb-2">
                                <button type="button" class="btn btn-sm btn-danger remove-row w-100">
                                    <i class="fa fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                resourcesContainer.appendChild(block);
                bindRowEvents(block);
                updateRemoveButtons();
            });
        }

        const incomingResource = document.getElementById('incoming_resource');
        const incomingQty = document.getElementById('incoming_quantity');
        const incomingUnitPrice = document.getElementById('incoming_unit_price');
        const incomingTotal = document.getElementById('incoming_total_price');

        function updateIncomingTotal() {
            if (!incomingResource) return;
            const selected = incomingResource.options[incomingResource.selectedIndex];
            if (!selected) return;
            const requiresQty = selected.getAttribute('data-requires') === '1';
            const requiresPrice = selected.getAttribute('data-requires-price') === '1';
            const unitPrice = parseFloat(incomingUnitPrice.value || 0);
            const qty = parseFloat(incomingQty.value || 0);
            incomingQty.disabled = !requiresQty;
            incomingUnitPrice.disabled = !requiresPrice;
            if (!requiresQty) {
                incomingQty.value = 0;
            }
            if (!requiresPrice) {
                incomingUnitPrice.value = 0;
            }
            incomingTotal.value = (requiresPrice ? (requiresQty ? unitPrice * qty : unitPrice) : 0).toFixed(2);
        }

        if (incomingResource) {
            incomingResource.addEventListener('change', () => {
                const selected = incomingResource.options[incomingResource.selectedIndex];
                if (!selected) return;
                const price = selected.getAttribute('data-price') || '0';
                incomingUnitPrice.value = price;
                updateIncomingTotal();
            });
        }
        if (incomingQty) incomingQty.addEventListener('input', updateIncomingTotal);
        if (incomingUnitPrice) incomingUnitPrice.addEventListener('input', updateIncomingTotal);

        const editButtons = document.querySelectorAll('[data-bs-target="#editResourceModal"], [data-target="#editResourceModal"]');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_resource_id').value = this.getAttribute('data-id');
                document.getElementById('edit_resource_name').value = this.getAttribute('data-name') || '';
                document.getElementById('edit_resource_type').value = this.getAttribute('data-type') || '';
                document.getElementById('edit_requires_quantity').value = this.getAttribute('data-requires') || '1';
                document.getElementById('edit_requires_price').value = this.getAttribute('data-requires-price') || '1';
                document.getElementById('edit_quantity').value = this.getAttribute('data-qty') || 0;
                document.getElementById('edit_unit_price').value = this.getAttribute('data-price') || 0;
            });
        });
    })();
</script>
@endpush
