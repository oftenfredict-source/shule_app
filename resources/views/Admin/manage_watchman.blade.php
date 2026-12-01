@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Watchman - ShuleXpert')
@section('page_title', 'Watchman')
@section('page_breadcrumb', 'Watchman')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .sx-wm-page,
    .sx-wm-page .card,
    .sx-wm-page .btn,
    .sx-wm-page .form-control,
    .sx-wm-page .form-select,
    .sx-wm-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-wm-page,
    .sx-wm-page .section-title,
    .sx-wm-page .form-label,
    .sx-wm-page .form-control,
    .sx-wm-page .form-select,
    .sx-wm-page .card-body,
    .sx-wm-page .table,
    .sx-wm-page .table th,
    .sx-wm-page .table td,
    .sx-wm-page small,
    .sx-wm-page .text-muted {
        color: #000 !important;
    }
    .sx-wm-page .text-danger {
        color: #dc3545 !important;
    }
    .sx-wm-page .card {
        border: 1px solid #e6e6e6;
        border-radius: 0.35rem;
        border-top: 4px solid #940000;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-wm-page .btn,
    .sx-wm-page .form-control,
    .sx-wm-page .form-select,
    .sx-wm-page .modal-content {
        border-radius: 0 !important;
    }
    .sx-wm-page .section-title {
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 0.85rem;
        letter-spacing: 0;
        text-transform: none;
    }
    .sx-wm-page .form-label {
        font-size: 0.84rem;
        margin-bottom: 0.35rem;
    }
    .sx-wm-page .form-control,
    .sx-wm-page .form-select {
        min-height: 40px;
        border-color: #ddd;
    }
    .sx-wm-page .form-control:focus,
    .sx-wm-page .form-select:focus {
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
    .sx-wm-page .sx-wm-panel {
        border: 1px solid #f0e4e4;
        background: #fcfbfb;
        padding: 1rem 1.1rem 1.15rem;
        margin-bottom: 1.25rem;
    }
    .sx-wm-page .sx-wm-table-wrap {
        border: 1px solid #eee;
        background: #fff;
        overflow-x: auto;
    }
    .sx-wm-page .table {
        margin: 0;
    }
    .sx-wm-page .table thead th {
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
    .sx-wm-page .table tbody td {
        vertical-align: middle;
        padding: 0.85rem 0.9rem;
        border-bottom: 1px solid #f3f3f3;
        font-size: 0.92rem;
    }
    .sx-wm-page .table tbody tr:hover {
        background: #fff8f8;
    }
    .sx-wm-page .badge-status-active {
        background: #198754;
        color: #fff !important;
        font-weight: 650;
        padding: 0.35em 0.55em;
    }
    .sx-wm-page .badge-status-inactive {
        background: #6c757d;
        color: #fff !important;
        font-weight: 650;
        padding: 0.35em 0.55em;
    }
    .form-loading {
        display: none;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid rgba(148, 0, 0, 0.25);
        background: rgba(148, 0, 0, 0.05);
        margin-bottom: 12px;
        color: #000 !important;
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
        animation: wmProgressSlide 1.1s linear infinite;
    }
    @keyframes wmProgressSlide {
        0% { left: -40%; }
        100% { left: 100%; }
    }
    #editWatchmanModal .modal-header,
    #editWatchmanModal .modal-header * {
        color: #fff !important;
    }
    #editWatchmanModal .form-label,
    #editWatchmanModal .form-control,
    #editWatchmanModal .form-select,
    #editWatchmanModal small {
        color: #000 !important;
    }
</style>

<div class="sx-wm-page">
    <div class="card">
        <div class="card-body">
            <div class="section-title"><i class="bi bi-shield-lock me-1"></i> Register Watchman</div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-loading" id="watchmanLoading">
                <span><i class="bi bi-arrow-repeat"></i> Saving...</span>
                <div class="form-progress"></div>
            </div>

            <div class="sx-wm-panel">
                <form method="POST" action="{{ route('save_watchman') }}" id="watchmanForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="phone_number"
                                   id="watchman_phone_number"
                                   class="form-control"
                                   value="{{ old('phone_number', '255') }}"
                                   placeholder="255XXXXXXXXX"
                                   maxlength="12"
                                   required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Email (optional)</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-save"></i> Save Watchman
                        </button>
                    </div>
                </form>
            </div>

            <div class="section-title"><i class="bi bi-people me-1"></i> Registered Watchmen</div>
            <div class="sx-wm-table-wrap table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:56px;">#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th style="width:110px;">Status</th>
                            <th style="width:180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($watchmen as $index => $watchman)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $watchman->first_name }} {{ $watchman->last_name }}</strong></td>
                                <td>{{ $watchman->phone_number }}</td>
                                <td>{{ $watchman->email ?? '-' }}</td>
                                <td>
                                    @php $isActive = strtolower((string) $watchman->status) === 'active'; @endphp
                                    <span class="badge {{ $isActive ? 'badge-status-active' : 'badge-status-inactive' }}">
                                        {{ $watchman->status }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary-custom edit-watchman-btn" data-watchman-id="{{ $watchman->id }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger delete-watchman-btn" data-watchman-id="{{ $watchman->id }}" data-watchman-name="{{ $watchman->first_name }} {{ $watchman->last_name }}">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 42px; color: #940000;"></i>
                                    <p class="mb-0 mt-2">No watchmen registered.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Edit Watchman Modal --}}
<div class="modal fade" id="editWatchmanModal" tabindex="-1" aria-labelledby="editWatchmanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editWatchmanModalLabel">
                    <i class="bi bi-pencil-square"></i> Edit Watchman
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editWatchmanForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_watchman_id">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="edit_first_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="edit_last_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" id="edit_phone_number" class="form-control" maxlength="12" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email (optional)</label>
                            <input type="email" name="email" id="edit_email" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary-custom" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="updateWatchmanBtn">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    // BS4 -> BS5 modal shim (jQuery .modal)
    if (window.jQuery && typeof bootstrap !== 'undefined') {
        var $ = window.jQuery;
        if (!$.fn.modal || !$.fn.modal._sxBs5) {
            $.fn.modal = function (action) {
                return this.each(function () {
                    var inst = bootstrap.Modal.getOrCreateInstance(this);
                    if (action === 'show') inst.show();
                    else if (action === 'hide') inst.hide();
                    else if (action === 'toggle') inst.toggle();
                });
            };
            $.fn.modal._sxBs5 = true;
        }
    }

    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function keepPhone255(input) {
        if (!input) return;
        input.addEventListener('input', function () {
            var v = (input.value || '').replace(/\D/g, '');
            if (!v.startsWith('255')) {
                v = '255' + v.replace(/^255*/, '');
            }
            if (v.length > 12) v = v.substring(0, 12);
            input.value = v;
        });
        input.addEventListener('blur', function () {
            var v = (input.value || '').replace(/\D/g, '');
            if (!v.startsWith('255')) input.value = '255';
        });
    }

    keepPhone255(document.getElementById('watchman_phone_number'));
    keepPhone255(document.getElementById('edit_phone_number'));

    var watchmanForm = document.getElementById('watchmanForm');
    var watchmanLoading = document.getElementById('watchmanLoading');
    if (watchmanForm) {
        watchmanForm.addEventListener('submit', function () {
            if (watchmanLoading) watchmanLoading.style.display = 'flex';
        });
    }

    document.addEventListener('click', function (e) {
        var editBtn = e.target.closest('.edit-watchman-btn');
        if (editBtn) {
            var id = editBtn.getAttribute('data-watchman-id');
            fetch(`{{ route('get_watchman', ':id') }}`.replace(':id', id), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (!data.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to load watchman.' });
                    } else {
                        alert(data.message || 'Failed to load watchman.');
                    }
                    return;
                }
                var w = data.watchman;
                document.getElementById('edit_watchman_id').value = w.id;
                document.getElementById('edit_first_name').value = w.first_name || '';
                document.getElementById('edit_last_name').value = w.last_name || '';
                document.getElementById('edit_phone_number').value = w.phone_number || '255';
                document.getElementById('edit_email').value = w.email || '';
                document.getElementById('edit_status').value = w.status || 'Active';

                var modalEl = document.getElementById('editWatchmanModal');
                if (window.jQuery) {
                    $('#editWatchmanModal').modal('show');
                } else if (typeof bootstrap !== 'undefined' && modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            })
            .catch(function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load watchman.' });
                } else {
                    alert('Failed to load watchman.');
                }
            });
        }

        var deleteBtn = e.target.closest('.delete-watchman-btn');
        if (deleteBtn) {
            var delId = deleteBtn.getAttribute('data-watchman-id');
            var name = deleteBtn.getAttribute('data-watchman-name') || 'this watchman';

            var proceed = function () {
                fetch(`{{ route('delete_watchman', ':id') }}`.replace(':id', delId), {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'Content-Type': 'application/json'
                    }
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.success) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'success', title: 'Deleted', text: data.message || 'Deleted successfully.', confirmButtonColor: '#940000' })
                                .then(function () { location.reload(); });
                        } else {
                            alert(data.message || 'Deleted successfully.');
                            location.reload();
                        }
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Failed', text: data.message || 'Delete failed.' });
                    } else {
                        alert(data.message || 'Delete failed.');
                    }
                })
                .catch(function () {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Failed', text: 'Delete failed.' });
                    } else {
                        alert('Delete failed.');
                    }
                });
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Delete watchman?',
                    text: 'Delete ' + name + '?',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    confirmButtonColor: '#d33'
                }).then(function (r) { if (r.isConfirmed) proceed(); });
            } else if (confirm('Delete ' + name + '?')) {
                proceed();
            }
        }
    });

    var editWatchmanForm = document.getElementById('editWatchmanForm');
    if (editWatchmanForm) {
        editWatchmanForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = document.getElementById('updateWatchmanBtn');
            var original = btn ? btn.innerHTML : null;
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
            }

            var formData = new FormData(editWatchmanForm);
            formData.append('_token', getCsrfToken());

            fetch(`{{ route('update_watchman') }}`, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(async function (res) {
                var data = await res.json().catch(function () { return {}; });
                return { ok: res.ok, status: res.status, data: data };
            })
            .then(function (result) {
                if (btn) {
                    btn.disabled = false;
                    if (original !== null) btn.innerHTML = original;
                }

                if (result.ok && result.data.success) {
                    if (window.jQuery) {
                        $('#editWatchmanModal').modal('hide');
                    } else if (typeof bootstrap !== 'undefined') {
                        var modalEl = document.getElementById('editWatchmanModal');
                        if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Updated', text: result.data.message || 'Watchman updated.', confirmButtonColor: '#940000' })
                            .then(function () { location.reload(); });
                    } else {
                        alert(result.data.message || 'Watchman updated.');
                        location.reload();
                    }
                    return;
                }

                var msg = result.data.message || 'Failed to update watchman.';
                if (result.status === 422 && result.data.errors) {
                    msg = Object.values(result.data.errors).map(function (v) {
                        return Array.isArray(v) ? v[0] : v;
                    }).join('\n');
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Failed', text: msg });
                } else {
                    alert(msg);
                }
            })
            .catch(function () {
                if (btn) {
                    btn.disabled = false;
                    if (original !== null) btn.innerHTML = original;
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Failed', text: 'Failed to update watchman.' });
                } else {
                    alert('Failed to update watchman.');
                }
            });
        });
    }
})();
</script>
@endpush
