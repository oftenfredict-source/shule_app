@extends('includes.superadmin_nav')

@section('page_title', __('superadmin.pages.gps_device_locks'))
@section('page_breadcrumb', __('superadmin.pages.gps_device_locks'))

@section('page_actions')
    <a href="{{ route('superAdminDashboard') }}" class="btn btn-primary waves-effect waves-light">
        <i class="fi fi-rr-apps me-1"></i> Dashboard
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="mb-1 text-primary">GPS attendance phone locks</h5>
        <p class="text-muted small mb-3">
            Each teacher’s GPS check-in is locked to the first phone used.
            Unlock here only when they change phones (anti-fraud / udanganyifu).
        </p>

        <form method="GET" action="{{ route('superadmin.gps_device_locks') }}" class="row g-2 align-items-end mb-3">
            <div class="col-md-6">
                <label class="form-label">School</label>
                <select name="schoolID" class="form-select">
                    <option value="">All schools</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->schoolID }}" {{ (int)$schoolID === (int)$school->schoolID ? 'selected' : '' }}>
                            {{ $school->school_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fi fi-rr-filter me-1"></i> Filter
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Person</th>
                        <th>Device</th>
                        <th>Bound</th>
                        <th>Last seen</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locks as $lock)
                        <tr>
                            <td>{{ $lock['school_name'] }}</td>
                            <td>
                                {{ $lock['person_name'] }}
                                <div class="small text-muted">{{ $lock['person_type'] }} #{{ $lock['person_id'] }}</div>
                            </td>
                            <td>
                                {{ $lock['device_name'] ?: '—' }}
                                <div class="small text-muted">{{ $lock['device_key_short'] }}</div>
                                @if($lock['device_info'])
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($lock['device_info'], 60) }}</div>
                                @endif
                            </td>
                            <td>{{ $lock['bound_at'] ?: '—' }}</td>
                            <td>{{ $lock['last_seen_at'] ?: '—' }}</td>
                            <td class="text-end">
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger js-unlock-gps"
                                    data-id="{{ $lock['id'] }}"
                                    data-name="{{ $lock['person_name'] }}">
                                    <i class="fi fi-rr-unlock"></i> Unlock
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No locked GPS phones found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.querySelectorAll('.js-unlock-gps').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name') || 'this person';

            Swal.fire({
                title: 'Unlock phone?',
                html: 'Unlock GPS attendance for <strong>' + name + '</strong>?<br><small>They can then bind a new phone on the next check-in.</small>',
                input: 'text',
                inputPlaceholder: 'Reason (optional)',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Unlock',
            }).then(function (result) {
                if (!result.isConfirmed) return;

                btn.disabled = true;
                fetch('{{ route("superadmin.gps_device_locks.unlock") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        lock_id: parseInt(id, 10),
                        reason: result.value || null,
                    }),
                })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.success) {
                        Swal.fire({ icon: 'success', title: 'Unlocked', text: res.message, confirmButtonColor: '#940000' })
                            .then(function () { window.location.reload(); });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Failed', text: res.message || 'Could not unlock', confirmButtonColor: '#940000' });
                        btn.disabled = false;
                    }
                })
                .catch(function () {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Request failed', confirmButtonColor: '#940000' });
                    btn.disabled = false;
                });
            });
        });
    });
})();
</script>
@endpush
