@extends('BoardPortal.layout')

@section('content')
    @php
        $bpSt = fn ($s) => \Illuminate\Support\Facades\Lang::has('board_portal.status.' . $s) ? __('board_portal.status.' . $s) : $s;
    @endphp
    <div class="bp-card">
        <div class="bp-card-head">
            <h2><i class="fa fa-sitemap"></i> {{ __('board_portal.committees.title') }}</h2>
            @if(!empty($caps['can_manage_committees']))
                <button type="button" class="bp-btn" id="toggleCreateCommittee"><i class="fa fa-plus"></i> {{ __('board_portal.committees.new') }}</button>
            @endif
        </div>

        @if(!empty($caps['can_manage_committees']))
            <div class="bp-create-panel" id="createCommitteePanel">
                <form id="createCommitteeForm">
                    <div class="bp-form-grid">
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.committees.name') }}</label>
                            <input class="bp-input" type="text" name="committee_name" required>
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.committees.formed_date') }}</label>
                            <input class="bp-input" type="date" name="formed_date" value="{{ date('Y-m-d') }}">
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.committees.status') }}</label>
                            <select class="bp-select" name="status">
                                <option value="Active">{{ __('board_portal.status.Active') }}</option>
                                <option value="Inactive">{{ __('board_portal.status.Inactive') }}</option>
                            </select>
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.committees.description') }}</label>
                            <textarea class="bp-textarea" name="description"></textarea>
                        </div>
                    </div>
                    <div style="margin-top:0.85rem;">
                        <button type="submit" class="bp-btn"><i class="fa fa-save"></i> {{ __('board_portal.committees.save') }}</button>
                    </div>
                </form>
            </div>
        @endif

        @if($committees->isEmpty())
            <div class="bp-empty">{{ __('board_portal.committees.empty') }}</div>
        @else
            <div style="overflow-x:auto;">
                <table class="bp-table">
                    <thead>
                        <tr>
                            <th>{{ __('board_portal.committees.th_name') }}</th>
                            <th>{{ __('board_portal.committees.th_status') }}</th>
                            <th>{{ __('board_portal.committees.th_members') }}</th>
                            <th>{{ __('board_portal.committees.th_formed') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($committees as $c)
                            <tr>
                                <td>
                                    <strong>{{ $c->committee_name }}</strong>
                                    @if($c->description)
                                        <div class="bp-muted" style="font-size:0.82rem;margin-top:4px;">{{ \Illuminate\Support\Str::limit($c->description, 100) }}</div>
                                    @endif
                                </td>
                                <td><span class="bp-badge">{{ $bpSt($c->status) }}</span></td>
                                <td>{{ $c->members_count ?? 0 }}</td>
                                <td>{{ $c->formed_date ? \Carbon\Carbon::parse($c->formed_date)->format('d M Y') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    @php $bpJsL = ['failed' => __('board_portal.failed')]; @endphp
    const L = @json($bpJsL);
    const toggle = document.getElementById('toggleCreateCommittee');
    const panel = document.getElementById('createCommitteePanel');
    const form = document.getElementById('createCommitteeForm');
    if (toggle && panel) {
        toggle.addEventListener('click', function () {
            panel.classList.toggle('is-open');
        });
    }
    if (panel && new URLSearchParams(location.search).get('create') === '1') panel.classList.add('is-open');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const fd = new FormData(form);
        fetch(`{{ route('board.portal.committees.store') }}`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        }).then(r => r.json()).then(data => {
            if (!data.success) throw new Error(data.message || L.failed);
            location.reload();
        }).catch(err => alert(err.message || L.failed));
    });
})();
</script>
@endsection
