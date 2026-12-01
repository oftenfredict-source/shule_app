@include('includes.Admin_nav')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    body, .content, .card, .btn, .form-control, .table, .nav-tabs {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .card, .btn, .form-control, .modal-content, .nav-tabs .nav-link { border-radius: 0 !important; }
    .bg-primary-custom { background-color: #940000 !important; }
    .btn-primary-custom { background-color: #940000; border-color: #940000; color: #fff; }
    .btn-primary-custom:hover { background-color: #b30000; border-color: #b30000; color: #fff; }
    .section-title { font-weight: 600; margin-bottom: 12px; color: #940000; }
    .nav-tabs .nav-link.active { background: #940000; color: #fff !important; border-color: #940000; }
    .nav-tabs .nav-link { color: #940000; font-weight: 600; }
    .fee-input { min-width: 120px; text-align: right; }
    .badge-active { background: #2e7d32; }
    .badge-inactive { background: #6c757d; }
</style>

<div class="content mt-3">
    <div class="card">
        <div class="card-header bg-primary-custom text-white">
            <strong><i class="fa fa-bus"></i> Transport</strong>
        </div>
        <div class="card-body">
            <div id="transportAlert" class="alert d-none"></div>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#tabRoutes">Routes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tabPickups">Pickup Points</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#tabFees">Fee Structure</a>
                </li>
            </ul>

            <div class="tab-content">
                {{-- ROUTES --}}
                <div class="tab-pane fade show active" id="tabRoutes">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Transport Routes</div>
                        <button type="button" class="btn btn-primary-custom" id="openRouteModalBtn">
                            <i class="fa fa-plus"></i> Register
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-primary-custom text-white">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Pickup Points</th>
                                    <th>Fee Rows</th>
                                    <th>Status</th>
                                    <th width="140">Actions</th>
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
                                        <td>{{ $route->fee_structures_count }}</td>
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
                                    <tr><td colspan="7" class="text-center text-muted py-4">No routes yet. Click Register to add one.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PICKUP POINTS --}}
                <div class="tab-pane fade" id="tabPickups">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">Pickup Points</div>
                        <button type="button" class="btn btn-primary-custom" id="openPickupModalBtn" @disabled($routes->isEmpty())>
                            <i class="fa fa-plus"></i> Register
                        </button>
                    </div>
                    @if($routes->isEmpty())
                        <div class="alert alert-warning">Register a route first before adding pickup points.</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-primary-custom text-white">
                                <tr>
                                    <th>#</th>
                                    <th>Route</th>
                                    <th>Pickup Point</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th width="140">Actions</th>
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

                {{-- FEE STRUCTURE --}}
                <div class="tab-pane fade" id="tabFees">
                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                        <div>
                            <div class="section-title mb-1">Transport Fee Structure (TZS)</div>
                            <div class="small text-muted">Fees are charged by route and term period. Edit amounts then Save.</div>
                        </div>
                        <form method="GET" action="{{ route('admin.transport.setup') }}" class="d-flex gap-2 align-items-end">
                            <div>
                                <label class="fw-bold mb-0">Academic Year</label>
                                <select name="academic_yearID" class="form-control" onchange="this.form.submit()">
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->academic_yearID }}" @selected((int)$selectedYearID === (int)$year->academic_yearID)>
                                            {{ $year->year_name ?: $year->year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>

                    @if($routes->isEmpty())
                        <div class="alert alert-warning">Add at least one route before configuring fees.</div>
                    @elseif(!$selectedYearID)
                        <div class="alert alert-warning">Create an academic year first.</div>
                    @else
                        <form id="feeForm">
                            <input type="hidden" name="academic_yearID" value="{{ $selectedYearID }}">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm text-center align-middle">
                                    <thead class="bg-primary-custom text-white">
                                        <tr>
                                            <th>Term</th>
                                            <th>Period</th>
                                            @foreach($routes as $route)
                                                <th>{{ $route->name }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $feeIndex = 0; @endphp
                                        @foreach($defaultPeriods as $termNo => $period)
                                            <tr>
                                                <td class="fw-bold">{{ $period['term_label'] }}</td>
                                                <td>{{ $period['period_label'] }}</td>
                                                @foreach($routes as $route)
                                                    @php
                                                        $existing = $feeMatrix[$route->id][$termNo] ?? null;
                                                        $amount = $existing->amount ?? '';
                                                    @endphp
                                                    <td>
                                                        <input type="hidden" name="fees[{{ $feeIndex }}][transport_route_id]" value="{{ $route->id }}">
                                                        <input type="hidden" name="fees[{{ $feeIndex }}][term_number]" value="{{ $termNo }}">
                                                        <input type="hidden" name="fees[{{ $feeIndex }}][term_label]" value="{{ $period['term_label'] }}">
                                                        <input type="hidden" name="fees[{{ $feeIndex }}][period_label]" value="{{ $period['period_label'] }}">
                                                        <input type="hidden" name="fees[{{ $feeIndex }}][status]" value="Active">
                                                        <div class="input-group input-group-sm justify-content-center">
                                                            <input type="number" step="0.01" min="0" class="form-control fee-input"
                                                                name="fees[{{ $feeIndex }}][amount]"
                                                                value="{{ $amount }}" required>
                                                        </div>
                                                    </td>
                                                    @php $feeIndex++; @endphp
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        <tr class="bg-light fw-bold">
                                            <td colspan="2">Annual Total</td>
                                            @foreach($routes as $route)
                                                <td>
                                                    <span class="annual-total" data-route="{{ $route->id }}">
                                                        {{ number_format(collect($feeMatrix[$route->id] ?? [])->sum(fn($f) => (float)$f->amount), 0) }}
                                                    </span>
                                                </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fa fa-save"></i> Save Fee Structure
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Register / Edit Route Modal --}}
<div class="modal fade" id="routeModal" tabindex="-1" role="dialog" aria-labelledby="routeModalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="routeForm">
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="routeModalTitle">Register Route</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="route_id">
                    <div class="form-group mb-3">
                        <label class="fw-bold">Route Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="route_name" placeholder="e.g. Ruaha Route" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">Code</label>
                        <input type="text" class="form-control" name="code" id="route_code" placeholder="RUAHA">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">Description</label>
                        <input type="text" class="form-control" name="description" id="route_description">
                    </div>
                    <div class="form-group mb-0">
                        <label class="fw-bold">Status</label>
                        <select class="form-control" name="status" id="route_status">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div id="routeModalError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="routeSaveBtn">
                        <i class="fa fa-save"></i> Save Route
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Register / Edit Pickup Point Modal --}}
<div class="modal fade" id="pickupModal" tabindex="-1" role="dialog" aria-labelledby="pickupModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="pickupForm">
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="pickupModalTitle">Register Pickup Point</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="pickup_id">
                    <div class="form-group mb-3">
                        <label class="fw-bold">Route <span class="text-danger">*</span></label>
                        <select class="form-control" name="transport_route_id" id="pickup_route_id" required>
                            <option value="">Select route</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">Status</label>
                        <select class="form-control" name="status" id="pickup_status">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    {{-- Single fields for Edit mode --}}
                    <div id="pickupEditFields" class="d-none">
                        <div class="form-group mb-3">
                            <label class="fw-bold">Pickup Point <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="pickup_name" placeholder="e.g. Ruaha Stand">
                        </div>
                        <div class="form-group mb-0">
                            <label class="fw-bold">Description</label>
                            <input type="text" class="form-control" name="description" id="pickup_description">
                        </div>
                    </div>

                    {{-- Multi rows for Register mode --}}
                    <div id="pickupCreateFields">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-bold mb-0">Pickup Points <span class="text-danger">*</span></label>
                            <button type="button" class="btn btn-sm btn-primary-custom" id="addPickupRowBtn">
                                <i class="fa fa-plus"></i> Add another
                            </button>
                        </div>
                        <div id="pickupRows"></div>
                    </div>

                    <div id="pickupModalError" class="alert alert-danger mt-3 d-none mb-0"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="pickupSaveBtn">
                        <i class="fa fa-save"></i> Save Pickup Point
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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

    async function postJson(url, data, method) {
        const res = await fetch(url, {
            method: method || 'POST',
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

    function showRouteModal() {
        const el = document.getElementById('routeModal');
        if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal('show');
        } else if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
    }

    function hideRouteModal() {
        const el = document.getElementById('routeModal');
        if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal('hide');
        } else if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        }
    }

    function resetRouteForm() {
        const form = document.getElementById('routeForm');
        form.reset();
        document.getElementById('route_id').value = '';
        document.getElementById('routeModalTitle').textContent = 'Register Route';
        document.getElementById('routeSaveBtn').innerHTML = '<i class="fa fa-save"></i> Save Route';
        document.getElementById('routeModalError').classList.add('d-none');
        document.getElementById('route_status').value = 'Active';
    }

    // Routes
    document.getElementById('openRouteModalBtn').addEventListener('click', () => {
        resetRouteForm();
        showRouteModal();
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
            if (window.Swal) {
                Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
            }
            return;
        }
        hideRouteModal();
        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: isEdit ? 'Route updated' : 'Route registered',
                text: result.json.message || (isEdit ? 'Route updated successfully.' : 'Route registered successfully.'),
                confirmButtonColor: '#940000',
                timer: 1600,
                showConfirmButton: true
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
            showRouteModal();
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
                if (window.Swal) {
                    Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
                } else {
                    showAlert('danger', msg);
                }
                return;
            }
            if (window.Swal) {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted',
                    text: result.json.message || 'Route deleted successfully.',
                    confirmButtonColor: '#940000',
                    timer: 1400
                }).then(() => location.reload());
            } else {
                location.reload();
            }
        });
    });

    // Pickup points
    function showPickupModal() {
        const el = document.getElementById('pickupModal');
        if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal('show');
        } else if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
    }

    function hidePickupModal() {
        const el = document.getElementById('pickupModal');
        if (window.jQuery && jQuery.fn.modal) {
            jQuery(el).modal('hide');
        } else if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        }
    }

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
                    <label class="fw-bold small mb-1">Pickup Point <span class="text-danger">*</span></label>
                    <input type="text" class="form-control pickup-name" placeholder="e.g. Ruaha Stand" value="${name || ''}" required>
                </div>
                <div class="col-md-5">
                    <label class="fw-bold small mb-1">Description</label>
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
        const form = document.getElementById('pickupForm');
        form.reset();
        document.getElementById('pickup_id').value = '';
        document.getElementById('pickupModalTitle').textContent = 'Register Pickup Point';
        document.getElementById('pickupSaveBtn').innerHTML = '<i class="fa fa-save"></i> Save Pickup Points';
        document.getElementById('pickupModalError').classList.add('d-none');
        document.getElementById('pickup_status').value = 'Active';
        document.getElementById('pickupRows').innerHTML = '';
        addPickupRow();
        setPickupMode(false);
    }

    document.getElementById('addPickupRowBtn').addEventListener('click', () => {
        addPickupRow();
    });

    const openPickupBtn = document.getElementById('openPickupModalBtn');
    if (openPickupBtn) {
        openPickupBtn.addEventListener('click', () => {
            resetPickupForm();
            showPickupModal();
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
                if (name) {
                    pickup_points.push({ name, description: description || null });
                }
            });
            if (!pickup_points.length) {
                const msg = 'Add at least one pickup point name.';
                errBox.textContent = msg;
                errBox.classList.remove('d-none');
                if (window.Swal) {
                    Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
                }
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
            if (window.Swal) {
                Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
            }
            return;
        }
        hidePickupModal();
        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: isEdit ? 'Pickup point updated' : 'Pickup points registered',
                text: result.json.message || (isEdit ? 'Pickup point updated successfully.' : 'Pickup points registered successfully.'),
                confirmButtonColor: '#940000',
                timer: 1600,
                showConfirmButton: true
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
            showPickupModal();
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
                if (window.Swal) {
                    Swal.fire({ icon: 'error', title: 'Failed', text: msg, confirmButtonColor: '#940000' });
                } else {
                    showAlert('danger', msg);
                }
                return;
            }
            if (window.Swal) {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted',
                    text: result.json.message || 'Pickup point deleted successfully.',
                    confirmButtonColor: '#940000',
                    timer: 1400
                }).then(() => location.reload());
            } else {
                location.reload();
            }
        });
    });

    // Fees
    const feeForm = document.getElementById('feeForm');
    if (feeForm) {
        feeForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(feeForm);
            const payload = { academic_yearID: formData.get('academic_yearID'), fees: [] };
            const map = {};
            formData.forEach((value, key) => {
                const m = key.match(/^fees\[(\d+)\]\[(\w+)\]$/);
                if (!m) return;
                const idx = m[1];
                const field = m[2];
                map[idx] = map[idx] || {};
                map[idx][field] = value;
            });
            payload.fees = Object.values(map);

            const result = await postJson(@json(route('admin.transport.fees.save')), payload);
            if (!result.ok || !result.json.success) {
                showAlert('danger', firstError(result.json));
                return;
            }
            showAlert('success', result.json.message || 'Saved.');
            setTimeout(() => location.reload(), 600);
        });

        // Live annual totals
        feeForm.querySelectorAll('.fee-input').forEach(input => {
            input.addEventListener('input', () => {
                const routeTotals = {};
                feeForm.querySelectorAll('tbody tr').forEach(row => {
                    row.querySelectorAll('.fee-input').forEach(inp => {
                        const routeId = inp.name.match(/fees\[\d+\]\[transport_route_id\]/)
                            ? null
                            : inp.closest('td').querySelector('input[name*="[transport_route_id]"]')?.value;
                        const hiddenRoute = inp.closest('td').querySelector('input[name*="[transport_route_id]"]');
                        if (!hiddenRoute) return;
                        const rid = hiddenRoute.value;
                        routeTotals[rid] = (routeTotals[rid] || 0) + (parseFloat(inp.value) || 0);
                    });
                });
                document.querySelectorAll('.annual-total').forEach(el => {
                    const rid = el.dataset.route;
                    el.textContent = Math.round(routeTotals[rid] || 0).toLocaleString();
                });
            });
        });
    }
})();
</script>
