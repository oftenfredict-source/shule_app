@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Outgoing Resources - ShuleXpert')
@section('page_title', 'Outgoing Resources')
@section('page_breadcrumb', 'Resources')
@section('content')

<style>
    .sx-or-page,
    .sx-or-page .btn,
    .sx-or-page .form-control,
    .sx-or-page .form-select,
    .sx-or-page .table,
    .sx-or-modal,
    .sx-or-modal .btn,
    .sx-or-modal .form-control,
    .sx-or-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-or-page .fa,
    .sx-or-modal .fa { font-family: FontAwesome !important; }
    .sx-or-page,
    .sx-or-page label,
    .sx-or-page p,
    .sx-or-page small,
    .sx-or-page .text-muted,
    .sx-or-page strong,
    .sx-or-page h2,
    .sx-or-page td,
    .sx-or-page th,
    .sx-or-page .section-title { color: #000; }
    .sx-or-page .btn,
    .sx-or-page .form-control,
    .sx-or-page .form-select,
    .sx-or-page .card,
    .sx-or-page .alert,
    .sx-or-page .badge,
    .sx-or-page .list-group-item,
    .sx-or-modal .btn,
    .sx-or-modal .form-control,
    .sx-or-modal .form-select,
    .sx-or-modal .modal-content,
    .sx-or-modal .badge { border-radius: 0 !important; }

    .sx-or-toolbar,
    .sx-or-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-or-toolbar { padding: 1rem 1.15rem; }
    .sx-or-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-or-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-or-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-or-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-or-page .form-control,
    .sx-or-page .form-select,
    .sx-or-modal .form-control,
    .sx-or-modal .form-select,
    .sx-or-modal textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sx-or-page .form-control:focus,
    .sx-or-page .form-select:focus,
    .sx-or-modal .form-control:focus,
    .sx-or-modal .form-select:focus {
        border-color: #940000 !important;
        box-shadow: 0 0 0 0.18rem rgba(148, 0, 0, 0.12) !important;
    }

    .sx-or-page .outgoing-menu {
        gap: 0.35rem;
        flex-wrap: wrap;
        border: 1px solid #f0e4e4 !important;
        background: #fff !important;
        padding: 0.45rem;
        margin-bottom: 1rem;
    }
    .sx-or-page .outgoing-menu .list-group-item {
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
    .sx-or-page .outgoing-menu .list-group-item.active {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .sx-or-page .outgoing-menu .list-group-item.active i { color: #fff !important; }
    .sx-or-page .outgoing-menu .list-group-item:not(.active) i { color: #940000 !important; }

    .sx-or-page .section-title {
        font-weight: 800;
        font-size: 0.82rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.85rem;
    }
    .sx-or-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-color: #f0e4e4 !important;
    }
    .sx-or-page .btn-outline-primary {
        border-radius: 0 !important;
        border-color: #940000 !important;
        color: #940000 !important;
        font-weight: 700;
    }
    .sx-or-page .btn-outline-primary:hover {
        background: #fff5f5 !important;
        color: #7a0000 !important;
    }
    .sx-or-page .btn-success {
        border-radius: 0 !important;
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
        font-weight: 700;
    }
    .sx-or-page .btn-success:hover {
        background: #fff5f5 !important;
        color: #7a0000 !important;
    }
    .sx-or-page .btn-danger { border-radius: 0 !important; font-weight: 700; }
    .sx-or-page .alert {
        border-radius: 0 !important;
        border-left: 4px solid #940000;
    }
    .sx-or-page .muted-help,
    .sx-or-modal .muted-help {
        color: #666 !important;
        font-size: 0.82rem;
        font-weight: 600;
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
        animation: sxOrProgressSlide 1.1s linear infinite;
    }
    @keyframes sxOrProgressSlide {
        0% { left: -40%; }
        100% { left: 100%; }
    }

    .swal2-container { z-index: 30000 !important; }
    .sx-or-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-or-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem);
        margin: 0.75rem auto;
        display: flex;
        align-items: flex-start;
        max-width: min(640px, 96vw);
        width: min(640px, 96vw);
    }
    .sx-or-modal .modal-content {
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
    .sx-or-modal .modal-content > form {
        display: flex !important;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        margin: 0;
    }
    .sx-or-modal .modal-header {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start;
        padding: 1rem 1.25rem;
        flex: 0 0 auto;
    }
    .sx-or-modal .sx-reg-kicker {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #940000 !important;
        margin-bottom: 0.2rem;
    }
    .sx-or-modal .modal-title {
        background: transparent !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700;
        font-size: 1.05rem;
        margin: 0;
    }
    .sx-or-modal .modal-title i { color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    .sx-or-modal .btn-close { opacity: 1; margin-left: auto; }
    .sx-or-modal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        min-height: 0;
        max-height: calc(100vh - 11rem);
        background: #fcfcfc !important;
        color: #000 !important;
        padding: 1.15rem 1.25rem;
    }
    .sx-or-modal .modal-footer {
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
    .sx-or-modal .btn-secondary,
    .sx-or-modal .btn-light {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
</style>

<div class="sx-or-page">
    <div class="sx-or-toolbar">
        <div class="sx-or-toolbar-row">
            <div>
                <h2 class="section-title">Outgoing Resources</h2>
                <p class="section-hint">Record permanent or temporary outgoing stock, returns, and reports.</p>
            </div>
        </div>
    </div>

    <div class="sx-or-panel">
        <div class="sx-or-panel-body">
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

            <div class="form-loading" id="outgoingLoading">
                <span><i class="fa fa-spinner fa-spin text-primary-custom"></i> Saving...</span>
                <div class="form-progress"></div>
            </div>

            <div class="list-group list-group-horizontal outgoing-menu">
                <a class="list-group-item active flex-fill text-center" data-target="#section-record-outgoing">
                    <i class="fa fa-upload"></i> Record Outgoing
                </a>
                <a class="list-group-item flex-fill text-center" data-target="#section-view-outgoing">
                    <i class="fa fa-list"></i> View Outgoing
                </a>
                <a class="list-group-item flex-fill text-center" data-target="#section-outgoing-report">
                    <i class="fa fa-bar-chart"></i> Report
                </a>
            </div>

            <div id="section-record-outgoing" class="outgoing-section">
                <div class="section-title">Record Outgoing Resource</div>
                <form method="POST" action="{{ route('outgoing_resources.store') }}" class="js-show-loading">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="outgoing_resource">Select Resource</label>
                            <select class="form-select" id="outgoing_resource" name="resourceID" required>
                                <option value="">-- Select Resource --</option>
                                @foreach(($resources ?? []) as $resource)
                                    <option
                                        value="{{ $resource->resourceID }}"
                                        data-requires="{{ $resource->requires_quantity ? 1 : 0 }}"
                                        data-requires-price="{{ $resource->requires_price ? 1 : 0 }}"
                                        data-price="{{ $resource->unit_price }}"
                                        data-available="{{ $resource->quantity ?? 0 }}"
                                    >
                                        {{ $resource->resource_name }} ({{ $resource->resource_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="outgoing_date">Date</label>
                            <input type="date" class="form-control" id="outgoing_date" name="outgoing_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="outgoing_type">Outgoing Type</label>
                            <select class="form-select" id="outgoing_type" name="outgoing_type" required>
                                <option value="permanent">Permanent (Imeondoka kabisa)</option>
                                <option value="temporary">Temporary (Imeazimwa / Imekodishwa)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="outgoing_quantity">Quantity</label>
                            <input type="number" class="form-control" id="outgoing_quantity" name="quantity" min="0" value="0">
                            <small class="muted-help" id="available_note">Available: 0</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="outgoing_unit_price">Price (Per Unit)</label>
                            <input type="number" class="form-control" id="outgoing_unit_price" name="unit_price" min="0" step="0.01" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="outgoing_total_price">Total Price</label>
                            <input type="number" class="form-control" id="outgoing_total_price" readonly value="0">
                        </div>
                        <div class="col-12 mb-3">
                            <label for="outgoing_description">Description (Used for what?)</label>
                            <textarea class="form-control" id="outgoing_description" name="description" rows="3" required></textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary-custom" type="submit">
                        <i class="fa fa-check"></i> Record Outgoing
                    </button>
                </form>
            </div>

            <div id="section-view-outgoing" class="outgoing-section d-none">
                <div class="section-title">Outgoing Resources List</div>
                @if(isset($outgoingRecords) && $outgoingRecords->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Resource</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($outgoingRecords as $record)
                                    @php
                                        $resource = ($resources ?? collect())->firstWhere('resourceID', $record->resourceID);
                                    @endphp
                                    <tr>
                                        <td>{{ $record->outgoing_date }}</td>
                                        <td>{{ $resource->resource_name ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($record->outgoing_type ?? 'permanent') }}</td>
                                        <td>
                                            @if($record->outgoing_type === 'temporary')
                                                @php
                                                    $returnedQty = $record->returned_quantity ?? 0;
                                                    $totalQty = $record->quantity ?? 0;
                                                    $remainingQty = max(0, $totalQty - $returnedQty);
                                                @endphp
                                                {{ $record->is_returned ? 'Returned' : 'Pending Return' }}
                                                @if(!$record->is_returned && $totalQty)
                                                    <br><small class="muted-help">Remaining: {{ $remainingQty }}</small>
                                                @endif
                                            @else
                                                Permanent
                                            @endif
                                        </td>
                                        <td>{{ $record->quantity ?? 'N/A' }}</td>
                                        <td>{{ $record->total_price > 0 ? number_format($record->total_price, 0) : 'N/A' }}</td>
                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-toggle="modal"
                                                data-bs-toggle="modal"
                                                data-target="#editOutgoingModal"
                                                data-bs-target="#editOutgoingModal"
                                                data-id="{{ $record->outgoing_resourceID }}"
                                                data-resource="{{ $record->resourceID }}"
                                                data-date="{{ $record->outgoing_date }}"
                                                data-type="{{ $record->outgoing_type }}"
                                                data-returned="{{ $record->is_returned ? 1 : 0 }}"
                                                data-returned-qty="{{ $record->returned_quantity ?? 0 }}"
                                                data-qty="{{ $record->quantity }}"
                                                data-price="{{ $record->unit_price }}"
                                                data-desc="{{ $record->description }}"
                                            >
                                                <i class="fa fa-pencil"></i> Edit
                                            </button>
                                            @if($record->outgoing_type === 'temporary' && !$record->is_returned)
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-success"
                                                    data-toggle="modal"
                                                    data-bs-toggle="modal"
                                                    data-target="#returnOutgoingModal"
                                                    data-bs-target="#returnOutgoingModal"
                                                    data-id="{{ $record->outgoing_resourceID }}"
                                                    data-resource="{{ $resource->resource_name ?? 'N/A' }}"
                                                    data-qty="{{ $record->quantity ?? 0 }}"
                                                    data-returned-qty="{{ $record->returned_quantity ?? 0 }}"
                                                >
                                                    <i class="fa fa-undo"></i> Return
                                                </button>
                                            @endif
                                            <form method="POST" action="{{ route('outgoing_resources.delete') }}" style="display:inline-block;" class="js-show-loading">
                                                @csrf
                                                <input type="hidden" name="outgoing_resourceID" value="{{ $record->outgoing_resourceID }}">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">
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
                    <div class="alert alert-info">No outgoing resources recorded.</div>
                @endif
            </div>

            <div id="section-outgoing-report" class="outgoing-section d-none">
                <div class="section-title">Resources Report</div>
                @if(isset($resources) && $resources->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Resource</th>
                                    <th>Current Quantity</th>
                                    <th>Total Outgoing</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($resources as $resource)
                                    @php
                                        $summary = ($outgoingSummary ?? collect())->get($resource->resourceID);
                                        $outQty = $summary ? ($summary->total_quantity ?? 0) : 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $resource->resource_name }}</td>
                                        <td>{{ $resource->requires_quantity ? ($resource->quantity ?? 0) : 'N/A' }}</td>
                                        <td>{{ $resource->requires_quantity ? $outQty : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">No resources found.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Return Outgoing Modal --}}
<div class="modal fade sx-or-modal" id="returnOutgoingModal" tabindex="-1" role="dialog" aria-labelledby="returnOutgoingModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Resources</div>
                    <h5 class="modal-title" id="returnOutgoingModalLabel"><i class="fa fa-undo"></i> Confirm Return</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('outgoing_resources.return') }}" class="js-show-loading">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="outgoing_resourceID" id="return_outgoing_id">
                    <div class="form-group mb-3">
                        <label>Resource</label>
                        <input type="text" class="form-control" id="return_resource_name" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label>Quantity Returned</label>
                        <input type="number" class="form-control" id="return_resource_qty" name="return_quantity" min="0" value="0">
                        <small class="muted-help" id="return_remaining_note">Remaining: 0</small>
                    </div>
                    <div class="form-group mb-3">
                        <label for="return_date">Return Date</label>
                        <input type="date" class="form-control" id="return_date" name="returned_at" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="return_description">Return Description</label>
                        <textarea class="form-control" id="return_description" name="return_description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom"><i class="fa fa-check"></i> Confirm Return</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Outgoing Modal --}}
<div class="modal fade sx-or-modal" id="editOutgoingModal" tabindex="-1" role="dialog" aria-labelledby="editOutgoingModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Resources</div>
                    <h5 class="modal-title" id="editOutgoingModalLabel"><i class="fa fa-pencil"></i> Update Outgoing</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('outgoing_resources.update') }}" class="js-show-loading">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="outgoing_resourceID" id="edit_outgoing_id">
                    <div class="form-group mb-3">
                        <label for="edit_outgoing_resource">Resource</label>
                        <select class="form-select" id="edit_outgoing_resource" name="resourceID" required disabled>
                            @foreach(($resources ?? []) as $resource)
                                <option value="{{ $resource->resourceID }}">{{ $resource->resource_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_outgoing_date">Date</label>
                        <input type="date" class="form-control" id="edit_outgoing_date" name="outgoing_date" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_outgoing_type">Outgoing Type</label>
                        <select class="form-select" id="edit_outgoing_type" name="outgoing_type" required>
                            <option value="permanent">Permanent (Imeondoka kabisa)</option>
                            <option value="temporary">Temporary (Imeazimwa / Imekodishwa)</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_outgoing_quantity">Quantity</label>
                        <input type="number" class="form-control" id="edit_outgoing_quantity" name="quantity" min="0">
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_outgoing_unit_price">Price (Per Unit)</label>
                        <input type="number" class="form-control" id="edit_outgoing_unit_price" name="unit_price" min="0" step="0.01">
                    </div>
                    <div class="form-group mb-3">
                        <label for="edit_outgoing_description">Description</label>
                        <textarea class="form-control" id="edit_outgoing_description" name="description" rows="3" required></textarea>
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
        const loadingBar = document.getElementById('outgoingLoading');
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

        const menuItems = document.querySelectorAll('.outgoing-menu .list-group-item');
        const sections = document.querySelectorAll('.outgoing-section');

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

        const outgoingResource = document.getElementById('outgoing_resource');
        const outgoingQty = document.getElementById('outgoing_quantity');
        const outgoingUnitPrice = document.getElementById('outgoing_unit_price');
        const outgoingTotal = document.getElementById('outgoing_total_price');
        const availableNote = document.getElementById('available_note');

        function updateOutgoingTotal() {
            if (!outgoingResource) return;
            const selected = outgoingResource.options[outgoingResource.selectedIndex];
            if (!selected) return;
            const requiresQty = selected.getAttribute('data-requires') === '1';
            const requiresPrice = selected.getAttribute('data-requires-price') === '1';
            const unitPrice = parseFloat(outgoingUnitPrice.value || 0);
            const qty = parseFloat(outgoingQty.value || 0);
            const available = parseFloat(selected.getAttribute('data-available') || 0);
            outgoingQty.disabled = !requiresQty;
            outgoingUnitPrice.disabled = !requiresPrice;
            if (!requiresQty) {
                outgoingQty.value = 0;
            }
            if (!requiresPrice) {
                outgoingUnitPrice.value = 0;
            }
            outgoingTotal.value = (requiresPrice ? (requiresQty ? unitPrice * qty : unitPrice) : 0).toFixed(2);
            if (availableNote) {
                availableNote.textContent = 'Available: ' + available;
            }
        }

        if (outgoingResource) {
            outgoingResource.addEventListener('change', () => {
                const selected = outgoingResource.options[outgoingResource.selectedIndex];
                if (!selected) return;
                const price = selected.getAttribute('data-price') || '0';
                outgoingUnitPrice.value = price;
                updateOutgoingTotal();
            });
        }
        if (outgoingQty) outgoingQty.addEventListener('input', updateOutgoingTotal);
        if (outgoingUnitPrice) outgoingUnitPrice.addEventListener('input', updateOutgoingTotal);

        const editButtons = document.querySelectorAll('[data-bs-target="#editOutgoingModal"], [data-target="#editOutgoingModal"]');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const isReturned = this.getAttribute('data-returned') === '1';
                if (isReturned) {
                    alert('Returned records cannot be edited.');
                    return;
                }
                document.getElementById('edit_outgoing_id').value = this.getAttribute('data-id');
                document.getElementById('edit_outgoing_resource').value = this.getAttribute('data-resource');
                document.getElementById('edit_outgoing_date').value = this.getAttribute('data-date');
                document.getElementById('edit_outgoing_type').value = this.getAttribute('data-type') || 'permanent';
                document.getElementById('edit_outgoing_quantity').value = this.getAttribute('data-qty') || 0;
                document.getElementById('edit_outgoing_unit_price').value = this.getAttribute('data-price') || 0;
                document.getElementById('edit_outgoing_description').value = this.getAttribute('data-desc') || '';
            });
        });

        const returnButtons = document.querySelectorAll('[data-bs-target="#returnOutgoingModal"], [data-target="#returnOutgoingModal"]');
        returnButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const totalQty = parseFloat(this.getAttribute('data-qty') || 0);
                const returnedQty = parseFloat(this.getAttribute('data-returned-qty') || 0);
                const remaining = Math.max(0, totalQty - returnedQty);
                document.getElementById('return_outgoing_id').value = this.getAttribute('data-id');
                document.getElementById('return_resource_name').value = this.getAttribute('data-resource');
                document.getElementById('return_resource_qty').value = remaining;
                document.getElementById('return_resource_qty').max = remaining;
                const remainingNote = document.getElementById('return_remaining_note');
                if (remainingNote) {
                    remainingNote.textContent = 'Remaining: ' + remaining;
                }
                document.getElementById('return_description').value = '';
            });
        });
    })();
</script>
@endpush
