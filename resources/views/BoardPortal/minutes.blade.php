@extends('BoardPortal.layout')

@section('content')
    @php
        $bpSt = fn ($s) => \Illuminate\Support\Facades\Lang::has('board_portal.status.' . $s) ? __('board_portal.status.' . $s) : $s;
    @endphp
    <div class="bp-card">
        <div class="bp-card-head">
            <h2><i class="fa fa-file-text-o"></i> {{ __('board_portal.minutes.title') }}</h2>
            @if(!empty($caps['can_manage_minutes']))
                <button type="button" class="bp-btn" id="toggleCreateMinute"><i class="fa fa-plus"></i> {{ __('board_portal.minutes.record') }}</button>
            @endif
        </div>

        @if(!empty($caps['can_manage_minutes']))
            <div class="bp-create-panel" id="createMinutePanel">
                <form id="createMinuteForm">
                    <div class="bp-form-grid">
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.minutes.meeting') }}</label>
                            <select class="bp-select" name="meetingID" required>
                                <option value="">{{ __('board_portal.minutes.select_meeting') }}</option>
                                @foreach($eligibleMeetings as $m)
                                    <option value="{{ $m->meetingID }}">{{ $m->title }} ({{ $m->meeting_date?->format('d M Y') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.minutes.label_title') }}</label>
                            <input class="bp-input" type="text" name="title" required placeholder="{{ __('board_portal.minutes.title_placeholder') }}">
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.minutes.content') }}</label>
                            <textarea class="bp-textarea" name="content" style="min-height:120px;"></textarea>
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.minutes.decisions') }}</label>
                            <textarea class="bp-textarea" name="decisions_summary"></textarea>
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.minutes.status') }}</label>
                            <select class="bp-select" name="status">
                                <option value="Draft">{{ __('board_portal.status.Draft') }}</option>
                                <option value="Submitted">{{ __('board_portal.status.Submitted') }}</option>
                                <option value="Approved">{{ __('board_portal.status.Approved') }}</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top:0.85rem;">
                        <button type="submit" class="bp-btn"><i class="fa fa-save"></i> {{ __('board_portal.minutes.save') }}</button>
                    </div>
                </form>
            </div>
        @endif

        @if($minutes->isEmpty())
            <div class="bp-empty">{{ __('board_portal.minutes.empty') }}</div>
        @else
            <div style="overflow-x:auto;">
                <table class="bp-table">
                    <thead>
                        <tr>
                            <th>{{ __('board_portal.minutes.th_title') }}</th>
                            <th>{{ __('board_portal.minutes.th_meeting') }}</th>
                            <th>{{ __('board_portal.minutes.th_prepared') }}</th>
                            <th>{{ __('board_portal.minutes.th_status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($minutes as $minute)
                            <tr>
                                <td>
                                    <strong>{{ $minute->title }}</strong>
                                    @if($minute->decisions_summary)
                                        <div class="bp-muted" style="font-size:0.82rem;margin-top:4px;">{{ \Illuminate\Support\Str::limit(strip_tags($minute->decisions_summary), 140) }}</div>
                                    @endif
                                </td>
                                <td>{{ $minute->meeting->title ?? '—' }}</td>
                                <td>{{ $minute->preparer->full_name ?? '—' }}</td>
                                <td><span class="bp-badge">{{ $bpSt($minute->status) }}</span></td>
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
    const toggle = document.getElementById('toggleCreateMinute');
    const panel = document.getElementById('createMinutePanel');
    if (toggle && panel) toggle.addEventListener('click', () => panel.classList.toggle('is-open'));
    if (panel && new URLSearchParams(location.search).get('create') === '1') panel.classList.add('is-open');
    const form = document.getElementById('createMinuteForm');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        fetch(`{{ route('board.portal.minutes.store') }}`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form)
        }).then(r => r.json()).then(data => {
            if (!data.success) throw new Error(data.message || L.failed);
            location.reload();
        }).catch(err => alert(err.message || L.failed));
    });
})();
</script>
@endsection
