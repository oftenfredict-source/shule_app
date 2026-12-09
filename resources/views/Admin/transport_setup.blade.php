@extends('layouts.admin_corp')
@section('title', 'Transport - ShuleXpert')
@section('page_title', 'Transport')
@section('page_breadcrumb', 'Services')
@section('page_actions')
    <a href="{{ route('admin.transport.students') }}" class="btn btn-sm btn-primary-custom" style="border-radius:0; background:#940000; border-color:#940000; color:#fff;">
        Student Registration
    </a>
@endsection
@section('content')

<style>
    .sx-tr-page,
    .sx-tr-page .btn,
    .sx-tr-page .form-control,
    .sx-tr-page .form-select,
    .sx-tr-page .table,
    .sx-tr-modal .btn,
    .sx-tr-modal .form-control,
    .sx-tr-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-tr-page,
    .sx-tr-page label,
    .sx-tr-page p,
    .sx-tr-page small,
    .sx-tr-page .text-muted,
    .sx-tr-page strong,
    .sx-tr-page td,
    .sx-tr-page th {
        color: #000;
    }
    .sx-tr-page .card {
        border: 1px solid #e6e6e6;
        border-radius: 0.35rem;
        border-top: 4px solid #940000;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-tr-page .btn,
    .sx-tr-page .form-control,
    .sx-tr-page .form-select,
    .sx-tr-modal .modal-content,
    .sx-tr-modal .btn,
    .sx-tr-modal .form-control,
    .sx-tr-modal .form-select {
        border-radius: 0 !important;
    }
    .sx-tr-page .section-title {
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 0;
        color: #940000;
    }
    .sx-tr-page .form-control,
    .sx-tr-page .form-select,
    .sx-tr-modal .form-control,
    .sx-tr-modal .form-select {
        min-height: 40px;
        border-color: #ddd;
    }
    .sx-tr-page .form-control:focus,
    .sx-tr-page .form-select:focus,
    .sx-tr-modal .form-control:focus,
    .sx-tr-modal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.25);
    }
    .bg-primary-custom { background-color: #940000 !important; }
    .btn-primary-custom {
        background-color: #940000;
        border-color: #940000;
        color: #fff !important;
    }
    .btn-primary-custom:hover {
        background-color: #b30000;
        border-color: #b30000;
        color: #fff !important;
    }
    .sx-tr-page .nav-tabs {
        border-bottom: 1px solid #f0dada;
    }
    .sx-tr-page .nav-tabs .nav-link {
        color: #940000;
        font-weight: 600;
        border-radius: 0 !important;
        border: 1px solid transparent;
    }
    .sx-tr-page .nav-tabs .nav-link.active {
        background: #940000;
        color: #fff !important;
        border-color: #940000;
    }
    .sx-tr-page .sx-tr-table-wrap {
        border: 1px solid #eee;
        background: #fff;
        overflow-x: auto;
    }
    .sx-tr-page .table {
        margin: 0;
    }
    .sx-tr-page .table thead th {
        background: #fcf7f7 !important;
        color: #940000 !important;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        border-bottom: 1px solid #f0dada !important;
        white-space: nowrap;
        vertical-align: middle;
        padding: 0.85rem 0.9rem;
    }
    .sx-tr-page .table tbody td {
        vertical-align: middle;
        padding: 0.85rem 0.9rem;
        border-bottom: 1px solid #f3f3f3;
        font-size: 0.92rem;
    }
    .sx-tr-page .table tbody tr:hover {
        background: #fff8f8;
    }
    .sx-tr-page .badge-active {
        background: #198754;
        color: #fff !important;
        font-weight: 650;
        padding: 0.35em 0.55em;
    }
    .sx-tr-page .badge-inactive {
        background: #6c757d;
        color: #fff !important;
        font-weight: 650;
        padding: 0.35em 0.55em;
    }
    .sx-tr-page .fee-input {
        min-width: 120px;
        text-align: right;
    }
    .sx-tr-modal .modal-content {
        background: #fff !important;
        color: #000000 !important;
        border-top: 4px solid #940000;
    }
    .sx-tr-modal .modal-header {
        border-radius: 0;
        background: #ffffff !important;
        color: #000000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
    }
    .sx-tr-modal .modal-header .modal-title,
    .sx-tr-modal .modal-header * {
        color: #000000 !important;
    }
    .sx-tr-modal .modal-body,
    .sx-tr-modal .modal-body .form-label,
    .sx-tr-modal .modal-body label,
    .sx-tr-modal .modal-body .form-control,
    .sx-tr-modal .modal-body .form-select,
    .sx-tr-modal .modal-body small,
    .sx-tr-modal .modal-body strong {
        color: #000000 !important;
    }
    .sx-tr-modal .modal-footer {
        background: #ffffff !important;
        border-top: 1px solid #f0e4e4 !important;
    }
    .sx-tr-modal .btn-close {
        color: #000000 !important;
        opacity: 1;
    }
</style>

<div class="sx-tr-page">
    <div class="card">
        <div class="card-body">
            <div id="transportAlert" class="alert d-none"></div>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-routes-btn" data-bs-toggle="tab" data-bs-target="#tabRoutes" type="button" role="tab">Routes</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-pickups-btn" data-bs-toggle="tab" data-bs-target="#tabPickups" type="button" role="tab">Pickup Points</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-vehicles-btn" data-bs-toggle="tab" data-bs-target="#tabVehicles" type="button" role="tab">Vehicles</button>
                </li>
            </ul>

            <div class="tab-content">
                {{-- ROUTES --}}
                <div class="tab-pane fade show active" id="tabRoutes" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title">Transport Routes</div>
                        <button type="button" class="btn btn-primary-custom" id="openRouteModalBtn">
                            <i class="fa fa-plus"></i> Register
                        </button>
                    </div>

                    <div class="sx-tr-table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Pickup Points</th>
                                    <th>Status</th>
                                    <th width="160">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($routes as $i => $route)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <strong>{{ $route->name }}</strong>
                                            @if($route->description)
                                                <div class="small text-muted">{{ $route->description }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $route->code ?: '—' }}</td>
                                        <td>{{ $route->pickup_points_count }}</td>
                                        <td>
                                            <span class="badge {{ $route->status === 'Active' ? 'badge-active' : 'badge-inactive' }}">
                                                {{ $route->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary edit-route"
                                                data-id="{{ $route->id }}"
                                                data-name="{{ $route->name }}"
                                                data-code="{{ $route->code }}"
                                                data-description="{{ $route->description }}"
                                                data-status="{{ $route->status }}">
                                                Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-route" data-id="{{ $route->id }}">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No routes yet. Click Register to add one.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PICKUP POINTS --}}
                <div class="tab-pane fade" id="tabPickups" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title">Pickup Points</div>
                        <button type="button" class="btn btn-primary-custom" id="openPickupModalBtn" @disabled($routes->isEmpty())>
                            <i class="fa fa-plus"></i> Register
                        </button>
                    </div>
                    @if($routes->isEmpty())
                        <div class="alert alert-warning">Register a route first before adding pickup points.</div>
                    @endif

                    <div class="sx-tr-table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Route</th>
                                    <th>Pickup Point</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th width="160">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pickupPoints as $i => $point)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ optional($point->route)->name }}</td>
                                        <td><strong>{{ $point->name }}</strong></td>
                                        <td>{{ $point->description ?: '—' }}</td>
                                        <td>
                                            <span class="badge {{ $point->status === 'Active' ? 'badge-active' : 'badge-inactive' }}">
                                                {{ $point->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary edit-pickup"
                                                data-id="{{ $point->id }}"
                                                data-route="{{ $point->transport_route_id }}"
                                                data-name="{{ $point->name }}"
                                                data-description="{{ $point->description }}"
                                                data-status="{{ $point->status }}">
                                                Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-pickup" data-id="{{ $point->id }}">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No pickup points yet. Click Register to add one.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- VEHICLES --}}
                <div class="tab-pane fade" id="tabVehicles" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title">Transport Vehicles</div>
                        <button type="button" class="btn btn-primary-custom" id="openVehicleModalBtn">
                            <i class="fa fa-plus"></i> Register
                        </button>
                    </div>

                    <div class="sx-tr-table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Plate</th>
                                    <th>Type</th>
                                    <th>Route</th>
                                    <th>Capacity</th>
                                    <th>Driver</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicles as $i => $vehicle)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <strong>{{ $vehicle->plate_number }}</strong>
                                            @if($vehicle->name)
                                                <div class="small text-muted">{{ $vehicle->name }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $vehicle->vehicle_type }}</td>
                                        <td>{{ $vehicle->route?->name ?: '—' }}</td>
                                        <td>{{ $vehicle->capacity ?: '—' }}</td>
                                        <td>
                                            {{ $vehicle->driver_name ?: '—' }}
                                            @if($vehicle->driver_phone)
                                                <div class="small text-muted">{{ $vehicle->driver_phone }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $vehicle->status === 'Active' ? 'badge-active' : 'badge-inactive' }}">
                                                {{ $vehicle->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary edit-vehicle"
                                                data-id="{{ $vehicle->id }}"
                                                data-plate="{{ $vehicle->plate_number }}"
                                                data-name="{{ $vehicle->name }}"
                                                data-type="{{ $vehicle->vehicle_type }}"
                                                data-capacity="{{ $vehicle->capacity }}"
                                                data-route="{{ $vehicle->transport_route_id }}"
                                                data-driver-name="{{ $vehicle->driver_name }}"
                                                data-driver-phone="{{ $vehicle->driver_phone }}"
                                                data-status="{{ $vehicle->status }}">
                                                Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-vehicle" data-id="{{ $vehicle->id }}">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center text-muted py-4">No vehicles yet. Click Register to add one.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Register / Edit Route Modal --}}
<div class="modal fade sx-tr-modal" id="routeModal" tabindex="-1" aria-labelledby="routeModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="routeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="routeModalTitle">Register Route</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="route_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Route Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="route_name" placeholder="e.g. Ruaha Route" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Code</label>
                        <input type="text" class="form-control" name="code" id="route_code" placeholder="RUAHA">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <input type="text" class="form-control" name="description" id="route_description">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Status</label>
                        <select class="form-select" name="status" id="route_status">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div id="routeModalError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="routeSaveBtn">
                        <i class="fa fa-save"></i> Save Route
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Register / Edit Pickup Point Modal --}}
<div class="modal fade sx-tr-modal" id="pickupModal" tabindex="-1" aria-labelledby="pickupModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="pickupForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="pickupModalTitle">Register Pickup Point</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="pickup_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Route <span class="text-danger">*</span></label>
                        <select class="form-select" name="transport_route_id" id="pickup_route_id" required>
                            <option value="">Select route</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select class="form-select" name="status" id="pickup_status">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div id="pickupEditFields" class="d-none">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pickup Point <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="pickup_name" placeholder="e.g. Ruaha Stand">
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold">Description</label>
                            <input type="text" class="form-control" name="description" id="pickup_description">
                        </div>
                    </div>

                    <div id="pickupCreateFields">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Pickup Points <span class="text-danger">*</span></label>
                            <button type="button" class="btn btn-sm btn-primary-custom" id="addPickupRowBtn">
                                <i class="fa fa-plus"></i> Add another
                            </button>
                        </div>
                        <div id="pickupRows"></div>
                    </div>

                    <div id="pickupModalError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="pickupSaveBtn">
                        <i class="fa fa-save"></i> Save Pickup Points
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Register / Edit Vehicle Modal --}}
<div class="modal fade sx-tr-modal" id="vehicleModal" tabindex="-1" aria-labelledby="vehicleModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="vehicleForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="vehicleModalTitle">Register Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="vehicle_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Plate Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="plate_number" id="vehicle_plate" placeholder="e.g. T 123 ABC" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Vehicle Name</label>
                        <input type="text" class="form-control" name="name" id="vehicle_name" placeholder="e.g. Bus 1">
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="vehicle_type" id="vehicle_type" required>
                                <option value="Bus">Bus</option>
                                <option value="Minibus">Minibus</option>
                                <option value="Van">Van</option>
                                <option value="Car">Car</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Capacity</label>
                            <input type="number" class="form-control" name="capacity" id="vehicle_capacity" min="1" max="200" placeholder="Seats">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Assigned Route</label>
                        <select class="form-select" name="transport_route_id" id="vehicle_route_id">
                            <option value="">No route</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Driver Name</label>
                            <input type="text" class="form-control" name="driver_name" id="vehicle_driver_name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Driver Phone</label>
                            <input type="text" class="form-control" name="driver_phone" id="vehicle_driver_phone">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Status</label>
                        <select class="form-select" name="status" id="vehicle_status">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div id="vehicleModalError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="vehicleSaveBtn">
                        <i class="fa fa-save"></i> Save Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

    function showAlert(type, message) {
        const el = document.getElementById('transportAlert');
        el.className = 'alert alert-' + type;
        el.textContent = message;
        el.classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function firstError(payload) {
        if (payload.message) return payload.message;
        if (payload.errors) {
            const key = Object.keys(payload.errors)[0];
            return payload.errors[key][0];
        }
        return 'Request failed.';
    }

    async function postJson(url, data) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        });
        const json = await res.json().catch(() => ({}));
        return { ok: res.ok, status: res.status, json };
    }

    function showModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        } else if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal('show');
        }
    }

    function hideModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        } else if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal('hide');
        }
    }

    function resetRouteForm() {
        document.getElementById('routeForm').reset();
        document.getElementById('route_id').value = '';
        document.getElementById('routeModalTitle').textContent = 'Register Route';
        document.getElementById('routeSaveBtn').innerHTML = '<i class="fa fa-save"></i> Save Route';
        document.getElementById('routeModalError').classList.add('d-none');
        document.getElementById('route_status').value = 'Active';
    }

    document.getElementById('openRouteModalBtn').addEventListener('click', () => {
        resetRouteForm();
        showModal('routeModal');
    });

    document.getElementById('routeForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const errBox = document.getElementById('routeModalError');
        errBox.classList.add('d-none');
        const id = document.getElementById('route_id').value;
        const isEdit = !!id;
        const payload = {
            name: document.getElementById('route_name').value,
            code: document.getElementById('route_code').value,
            description: document.getElementById('route_description').value,
            sort_order: 0,
            status: document.getElementById('route_status').value
        };
        const url = isEdit
            ? @json(url('/admin/transport/routes')) + '/' + id + '/update'
            : @json(route('admin.transport.routes.store'));
        const result = await postJson(url, payload);
        if (!result.ok || !result.json.success) {
            const msg = firstError(result.json);
            errBox.textContent = msg;
            errBox.classList.remove('d-none');
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
            return;
        }
        hideModal('routeModal');
        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: isEdit ? 'Route updated' : 'Route registered',
                text: result.json.message || (isEdit ? 'Route updated successfully.' : 'Route registered successfully.'),
                confirmButtonColor: '#940000',
                timer: 1600
            }).then(() => location.reload());
        } else {
            location.reload();
        }
    });

    document.querySelectorAll('.edit-route').forEach(btn => {
        btn.addEventListener('click', () => {
            resetRouteForm();
            document.getElementById('route_id').value = btn.dataset.id;
            document.getElementById('route_name').value = btn.dataset.name || '';
            document.getElementById('route_code').value = btn.dataset.code || '';
            document.getElementById('route_description').value = btn.dataset.description || '';
            document.getElementById('route_status').value = btn.dataset.status || 'Active';
            document.getElementById('routeModalTitle').textContent = 'Edit Route';
            document.getElementById('routeSaveBtn').innerHTML = '<i class="fa fa-save"></i> Update Route';
            showModal('routeModal');
        });
    });

    document.querySelectorAll('.delete-route').forEach(btn => {
        btn.addEventListener('click', async () => {
            let confirmed = true;
            if (window.Swal) {
                const ask = await Swal.fire({
                    icon: 'warning',
                    title: 'Delete route?',
                    text: 'This will also remove its pickup points and fee rows.',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete'
                });
                confirmed = ask.isConfirmed;
            } else {
                confirmed = confirm('Delete this route and its pickup points / fee rows?');
            }
            if (!confirmed) return;
            const result = await postJson(@json(url('/admin/transport/routes')) + '/' + btn.dataset.id + '/delete', {});
            if (!result.ok || !result.json.success) {
                const msg = firstError(result.json);
                if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
                else showAlert('danger', msg);
                return;
            }
            if (window.Swal) {
                Swal.fire({ icon: 'success', title: 'Deleted', text: result.json.message || 'Route deleted successfully.', confirmButtonColor: '#940000', timer: 1400 })
                    .then(() => location.reload());
            } else location.reload();
        });
    });

    function setPickupMode(isEdit) {
        document.getElementById('pickupCreateFields').classList.toggle('d-none', isEdit);
        document.getElementById('pickupEditFields').classList.toggle('d-none', !isEdit);
        document.getElementById('pickup_name').required = isEdit;
    }

    function addPickupRow(name, description) {
        const wrap = document.getElementById('pickupRows');
        const row = document.createElement('div');
        row.className = 'pickup-row border p-2 mb-2';
        row.innerHTML = `
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold small mb-1">Pickup Point <span class="text-danger">*</span></label>
                    <input type="text" class="form-control pickup-name" placeholder="e.g. Ruaha Stand" value="${name || ''}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold small mb-1">Description</label>
                    <input type="text" class="form-control pickup-description" placeholder="Optional" value="${description || ''}">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-pickup-row">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        wrap.appendChild(row);
        row.querySelector('.remove-pickup-row').addEventListener('click', () => {
            if (wrap.querySelectorAll('.pickup-row').length <= 1) {
                row.querySelector('.pickup-name').value = '';
                row.querySelector('.pickup-description').value = '';
                return;
            }
            row.remove();
        });
    }

    function resetPickupForm() {
        document.getElementById('pickupForm').reset();
        document.getElementById('pickup_id').value = '';
        document.getElementById('pickupModalTitle').textContent = 'Register Pickup Point';
        document.getElementById('pickupSaveBtn').innerHTML = '<i class="fa fa-save"></i> Save Pickup Points';
        document.getElementById('pickupModalError').classList.add('d-none');
        document.getElementById('pickup_status').value = 'Active';
        document.getElementById('pickupRows').innerHTML = '';
        addPickupRow();
        setPickupMode(false);
    }

    document.getElementById('addPickupRowBtn').addEventListener('click', () => addPickupRow());

    const openPickupBtn = document.getElementById('openPickupModalBtn');
    if (openPickupBtn) {
        openPickupBtn.addEventListener('click', () => {
            resetPickupForm();
            showModal('pickupModal');
        });
    }

    document.getElementById('pickupForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const errBox = document.getElementById('pickupModalError');
        errBox.classList.add('d-none');
        const id = document.getElementById('pickup_id').value;
        const isEdit = !!id;
        let payload;
        let url;

        if (isEdit) {
            payload = {
                transport_route_id: document.getElementById('pickup_route_id').value,
                name: document.getElementById('pickup_name').value,
                description: document.getElementById('pickup_description').value,
                sort_order: 0,
                status: document.getElementById('pickup_status').value
            };
            url = @json(url('/admin/transport/pickup-points')) + '/' + id + '/update';
        } else {
            const pickup_points = [];
            document.querySelectorAll('#pickupRows .pickup-row').forEach(row => {
                const name = (row.querySelector('.pickup-name').value || '').trim();
                const description = (row.querySelector('.pickup-description').value || '').trim();
                if (name) pickup_points.push({ name, description: description || null });
            });
            if (!pickup_points.length) {
                const msg = 'Add at least one pickup point name.';
                errBox.textContent = msg;
                errBox.classList.remove('d-none');
                if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
                return;
            }
            payload = {
                transport_route_id: document.getElementById('pickup_route_id').value,
                status: document.getElementById('pickup_status').value,
                pickup_points
            };
            url = @json(route('admin.transport.pickup_points.store'));
        }

        const result = await postJson(url, payload);
        if (!result.ok || !result.json.success) {
            const msg = firstError(result.json);
            errBox.textContent = msg;
            errBox.classList.remove('d-none');
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
            return;
        }
        hideModal('pickupModal');
        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: isEdit ? 'Pickup point updated' : 'Pickup points registered',
                text: result.json.message || (isEdit ? 'Pickup point updated successfully.' : 'Pickup points registered successfully.'),
                confirmButtonColor: '#940000',
                timer: 1600
            }).then(() => location.reload());
        } else {
            location.reload();
        }
    });

    document.querySelectorAll('.edit-pickup').forEach(btn => {
        btn.addEventListener('click', () => {
            resetPickupForm();
            setPickupMode(true);
            document.getElementById('pickup_id').value = btn.dataset.id;
            document.getElementById('pickup_route_id').value = btn.dataset.route;
            document.getElementById('pickup_name').value = btn.dataset.name || '';
            document.getElementById('pickup_description').value = btn.dataset.description || '';
            document.getElementById('pickup_status').value = btn.dataset.status || 'Active';
            document.getElementById('pickupModalTitle').textContent = 'Edit Pickup Point';
            document.getElementById('pickupSaveBtn').innerHTML = '<i class="fa fa-save"></i> Update Pickup Point';
            showModal('pickupModal');
        });
    });

    document.querySelectorAll('.delete-pickup').forEach(btn => {
        btn.addEventListener('click', async () => {
            let confirmed = true;
            if (window.Swal) {
                const ask = await Swal.fire({
                    icon: 'warning',
                    title: 'Delete pickup point?',
                    text: 'This pickup point will be removed from the route.',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete'
                });
                confirmed = ask.isConfirmed;
            } else {
                confirmed = confirm('Delete this pickup point?');
            }
            if (!confirmed) return;
            const result = await postJson(@json(url('/admin/transport/pickup-points')) + '/' + btn.dataset.id + '/delete', {});
            if (!result.ok || !result.json.success) {
                const msg = firstError(result.json);
                if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
                else showAlert('danger', msg);
                return;
            }
            if (window.Swal) {
                Swal.fire({ icon: 'success', title: 'Deleted', text: result.json.message || 'Pickup point deleted successfully.', confirmButtonColor: '#940000', timer: 1400 })
                    .then(() => location.reload());
            } else location.reload();
        });
    });

    function resetVehicleForm() {
        document.getElementById('vehicleForm').reset();
        document.getElementById('vehicle_id').value = '';
        document.getElementById('vehicleModalTitle').textContent = 'Register Vehicle';
        document.getElementById('vehicleSaveBtn').innerHTML = '<i class="fa fa-save"></i> Save Vehicle';
        document.getElementById('vehicleModalError').classList.add('d-none');
        document.getElementById('vehicle_type').value = 'Bus';
        document.getElementById('vehicle_status').value = 'Active';
        document.getElementById('vehicle_route_id').value = '';
    }

    document.getElementById('openVehicleModalBtn')?.addEventListener('click', () => {
        resetVehicleForm();
        showModal('vehicleModal');
    });

    document.getElementById('vehicleForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const errBox = document.getElementById('vehicleModalError');
        errBox.classList.add('d-none');
        const id = document.getElementById('vehicle_id').value;
        const payload = {
            plate_number: document.getElementById('vehicle_plate').value,
            name: document.getElementById('vehicle_name').value,
            vehicle_type: document.getElementById('vehicle_type').value,
            capacity: document.getElementById('vehicle_capacity').value || null,
            transport_route_id: document.getElementById('vehicle_route_id').value || null,
            driver_name: document.getElementById('vehicle_driver_name').value,
            driver_phone: document.getElementById('vehicle_driver_phone').value,
            status: document.getElementById('vehicle_status').value
        };
        const url = id
            ? @json(url('/admin/transport/vehicles')) + '/' + id + '/update'
            : @json(route('admin.transport.vehicles.store'));
        const result = await postJson(url, payload);
        if (!result.ok || !result.json.success) {
            const msg = firstError(result.json);
            errBox.textContent = msg;
            errBox.classList.remove('d-none');
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
            return;
        }
        hideModal('vehicleModal');
        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: id ? 'Vehicle updated' : 'Vehicle registered',
                text: result.json.message || 'Saved successfully.',
                confirmButtonColor: '#940000',
                timer: 1600
            }).then(() => location.reload());
        } else {
            location.reload();
        }
    });

    document.querySelectorAll('.edit-vehicle').forEach(btn => {
        btn.addEventListener('click', () => {
            resetVehicleForm();
            document.getElementById('vehicle_id').value = btn.dataset.id;
            document.getElementById('vehicle_plate').value = btn.dataset.plate || '';
            document.getElementById('vehicle_name').value = btn.dataset.name || '';
            document.getElementById('vehicle_type').value = btn.dataset.type || 'Bus';
            document.getElementById('vehicle_capacity').value = btn.dataset.capacity || '';
            document.getElementById('vehicle_route_id').value = btn.dataset.route || '';
            document.getElementById('vehicle_driver_name').value = btn.dataset.driverName || '';
            document.getElementById('vehicle_driver_phone').value = btn.dataset.driverPhone || '';
            document.getElementById('vehicle_status').value = btn.dataset.status || 'Active';
            document.getElementById('vehicleModalTitle').textContent = 'Edit Vehicle';
            document.getElementById('vehicleSaveBtn').innerHTML = '<i class="fa fa-save"></i> Update Vehicle';
            showModal('vehicleModal');
        });
    });

    document.querySelectorAll('.delete-vehicle').forEach(btn => {
        btn.addEventListener('click', async () => {
            let confirmed = true;
            if (window.Swal) {
                const ask = await Swal.fire({
                    icon: 'warning',
                    title: 'Delete vehicle?',
                    text: 'This vehicle will be removed from transport.',
                    showCancelButton: true,
                    confirmButtonColor: '#940000',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete'
                });
                confirmed = ask.isConfirmed;
            } else {
                confirmed = confirm('Delete this vehicle?');
            }
            if (!confirmed) return;
            const result = await postJson(@json(url('/admin/transport/vehicles')) + '/' + btn.dataset.id + '/delete', {});
            if (!result.ok || !result.json.success) {
                const msg = firstError(result.json);
                if (window.Swal) Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
                else showAlert('danger', msg);
                return;
            }
            if (window.Swal) {
                Swal.fire({ icon: 'success', title: 'Deleted', text: result.json.message || 'Vehicle deleted.', confirmButtonColor: '#940000', timer: 1400 })
                    .then(() => location.reload());
            } else location.reload();
        });
    });
})();
</script>
@endpush
