@extends('BoardPortal.layout')

@section('content')
    @php
        $bpSt = fn ($s) => \Illuminate\Support\Facades\Lang::has('board_portal.status.' . $s) ? __('board_portal.status.' . $s) : $s;
        $bpType = function ($t) {
            if ($t === 'Full Board') {
                return __('board_portal.meetings.full_board');
            }
            if ($t === 'Committee') {
                return __('board_portal.meetings.committee_type');
            }
            return $t;
        };
    @endphp
    <div class="bp-card">
        <div class="bp-card-head">
            <h2><i class="fa fa-calendar"></i> {{ __('board_portal.meetings.title') }}</h2>
            @if(!empty($caps['can_manage_meetings']))
                <button type="button" class="bp-btn" id="toggleCreateMeeting"><i class="fa fa-plus"></i> {{ __('board_portal.meetings.schedule') }}</button>
            @endif
        </div>

        @if(!empty($caps['can_manage_meetings']))
            <div class="bp-create-panel" id="createMeetingPanel">
                <form id="createMeetingForm">
                    <div class="bp-form-grid">
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.meetings.label_title') }}</label>
                            <input class="bp-input" type="text" name="title" required>
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.meetings.type') }}</label>
                            <select class="bp-select" name="meeting_type" id="meetingType" required>
                                <option value="Full Board">{{ __('board_portal.meetings.full_board') }}</option>
                                <option value="Committee">{{ __('board_portal.meetings.committee_type') }}</option>
                            </select>
                        </div>
                        <div id="committeeWrap" style="display:none;">
                            <label class="bp-label">{{ __('board_portal.meetings.committee') }}</label>
                            <select class="bp-select" name="committeeID">
                                <option value="">{{ __('board_portal.select') }}</option>
                                @foreach($committees as $c)
                                    <option value="{{ $c->committeeID }}">{{ $c->committee_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.meetings.date') }}</label>
                            <input class="bp-input" type="date" name="meeting_date" required>
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.meetings.start_time') }}</label>
                            <input class="bp-input" type="time" name="start_time">
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.meetings.end_time') }}</label>
                            <input class="bp-input" type="time" name="end_time">
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.meetings.venue') }}</label>
                            <input class="bp-input" type="text" name="venue">
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.meetings.chair') }}</label>
                            <select class="bp-select" name="chair_memberID">
                                <option value="{{ $member->memberID }}">{{ $member->full_name }} {{ __('board_portal.me') }}</option>
                                @foreach($boardMembers as $m)
                                    @if((int)$m->memberID !== (int)$member->memberID)
                                        <option value="{{ $m->memberID }}">{{ $m->full_name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.meetings.agenda') }}</label>
                            <textarea class="bp-textarea" name="agenda"></textarea>
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.meetings.invite') }}</label>
                            <div class="bp-check-list">
                                @foreach($boardMembers as $m)
                                    <label>
                                        <input type="checkbox" name="attendee_ids[]" value="{{ $m->memberID }}" @checked((int)$m->memberID === (int)$member->memberID)>
                                        {{ $m->full_name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div style="margin-top:0.85rem;">
                        <button type="submit" class="bp-btn"><i class="fa fa-save"></i> {{ __('board_portal.meetings.save') }}</button>
                    </div>
                </form>
            </div>
        @endif

        @if($openMeeting)
            <div class="bp-message-detail" id="meetingDetail" style="border:1px solid var(--bp-line);padding:1rem;margin-bottom:1.1rem;background:#faf8f8;scroll-margin-top:90px;">
                <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
                    <div>
                        <h3 style="margin:0 0 0.35rem;font-size:1.05rem;">{{ $openMeeting->title }}</h3>
                        <div class="bp-muted" style="font-size:0.82rem;">
                            {{ $openMeeting->meeting_date?->format('d M Y') }}
                            @if($openMeeting->start_time) · {{ substr($openMeeting->start_time, 0, 5) }} @endif
                            · {{ $openMeeting->meeting_type ? $bpType($openMeeting->meeting_type) : __('board_portal.meetings.meeting') }}
                            @if($openMeeting->venue) · {{ $openMeeting->venue }} @endif
                            · <span class="bp-badge">{{ $bpSt($openMeeting->status) }}</span>
                        </div>
                        <div class="bp-muted" style="font-size:0.82rem;margin-top:4px;">
                            {{ __('board_portal.meetings.chair_label') }} {{ $openMeeting->chair->full_name ?? '—' }}
                            @if(!empty($viewerWasAbsent))
                                · <span class="bp-badge bp-badge-muted">{{ __('board_portal.meetings.absent_not_present') }}</span>
                            @elseif(!empty($isAttendeeOfOpen))
                                · <span class="bp-badge">{{ __('board_portal.meetings.you_were_listed') }}</span>
                            @else
                                · <span class="bp-badge bp-badge-muted">{{ __('board_portal.meetings.absent_not_invited') }}</span>
                            @endif
                        </div>
                    </div>
                    <a class="bp-btn" href="{{ route('board.portal.meetings') }}">{{ __('board_portal.close') }}</a>
                </div>

                @if($openMeeting->agenda)
                    <div style="margin-top:0.85rem;">
                        <div class="bp-label">{{ __('board_portal.meetings.agenda') }}</div>
                        <div style="white-space:pre-wrap;line-height:1.5;">{{ $openMeeting->agenda }}</div>
                    </div>
                @endif

                @php
                    $absentComments = $meetingComments->where('was_absent', true)->values();
                    $otherComments = $meetingComments->where('was_absent', false)->values();
                @endphp

                <div style="margin-top:1.1rem;border-top:1px solid var(--bp-line);padding-top:0.9rem;">
                    <div class="bp-card-head" style="margin-bottom:0.65rem;">
                        <h2 style="font-size:1rem;margin:0;"><i class="fa fa-comments"></i> {{ __('board_portal.meetings.shared_comments') }} ({{ $meetingComments->count() }})</h2>
                    </div>
                    <p class="bp-muted" style="font-size:0.82rem;margin:0 0 0.75rem;">
                        {{ __('board_portal.meetings.shared_comments_help') }}
                    </p>

                    @if($absentComments->isNotEmpty())
                        <div style="margin-bottom:0.85rem;padding:0.75rem;border:1px solid #f0caca;background:#fff8f8;">
                            <div class="bp-label" style="color:#940000;margin-bottom:0.55rem;">
                                <i class="fa fa-user-times"></i> {{ __('board_portal.meetings.absent_comments') }} ({{ $absentComments->count() }})
                            </div>
                            <div id="absentCommentsList">
                                @foreach($absentComments as $c)
                                    <div class="bp-meeting-comment is-absent" style="padding:0.7rem 0.8rem;margin-bottom:0.5rem;background:#fff;border:1px solid #f0caca;border-left:4px solid #940000;">
                                        <div class="bp-muted" style="font-size:0.78rem;margin-bottom:0.35rem;">
                                            <strong style="color:#000;">{{ $c->member->full_name ?? __('board_portal.member') }}</strong>
                                            @if($c->member && $c->member->position)
                                                · {{ $c->member->position->position_name }}
                                            @endif
                                            · {{ $c->created_at?->format('d M Y H:i') }}
                                            · <span class="bp-badge">{{ __('board_portal.meetings.absent_note') }}</span>
                                        </div>
                                        <div style="white-space:pre-wrap;line-height:1.5;color:#000;">{{ $c->body }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($meetingComments->isEmpty())
                        <div class="bp-empty" style="padding:0.75rem 0;" id="meetingCommentsEmpty">{{ __('board_portal.meetings.no_comments') }}</div>
                        <div id="meetingCommentsList"></div>
                    @else
                        <div id="meetingCommentsEmpty" style="display:none;"></div>
                        <div id="meetingCommentsList">
                            @foreach($otherComments as $c)
                                <div class="bp-meeting-comment" style="padding:0.7rem 0.8rem;margin-bottom:0.5rem;background:#fff;border:1px solid var(--bp-line);">
                                    <div class="bp-muted" style="font-size:0.78rem;margin-bottom:0.35rem;">
                                        <strong style="color:#000;">{{ $c->member->full_name ?? __('board_portal.member') }}</strong>
                                        @if($c->member && $c->member->position)
                                            · {{ $c->member->position->position_name }}
                                        @endif
                                        · {{ $c->created_at?->format('d M Y H:i') }}
                                    </div>
                                    <div style="white-space:pre-wrap;line-height:1.5;color:#000;">{{ $c->body }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if(!empty($caps['can_comment_meetings']))
                        <form id="meetingCommentForm" style="margin-top:0.85rem;">
                            <input type="hidden" name="meetingID" value="{{ $openMeeting->meetingID }}">
                            <label class="bp-label">{{ __('board_portal.meetings.add_comment') }}</label>
                            <textarea class="bp-textarea" name="body" id="meetingCommentBody" required maxlength="5000" placeholder="{{ __('board_portal.meetings.comment_placeholder') }}" style="min-height:90px;"></textarea>
                            <div style="margin-top:0.65rem;display:flex;flex-wrap:wrap;gap:0.55rem;align-items:center;">
                                <button type="submit" class="bp-btn" id="meetingCommentBtn">
                                    <i class="fa fa-comment"></i> {{ __('board_portal.meetings.post_comment') }}
                                </button>
                                <span class="bp-muted" style="font-size:0.82rem;" id="meetingCommentStatus"></span>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        @if($meetings->isEmpty())
            <div class="bp-empty">{{ __('board_portal.meetings.empty') }}</div>
        @else
            <div style="overflow-x:auto;">
                <table class="bp-table">
                    <thead>
                        <tr>
                            <th>{{ __('board_portal.meetings.th_title') }}</th>
                            <th>{{ __('board_portal.meetings.th_date') }}</th>
                            <th>{{ __('board_portal.meetings.th_type') }}</th>
                            <th>{{ __('board_portal.meetings.th_venue') }}</th>
                            <th>{{ __('board_portal.meetings.th_chair') }}</th>
                            <th>{{ __('board_portal.meetings.th_status') }}</th>
                            <th>{{ __('board_portal.meetings.th_comments') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($meetings as $meeting)
                            @php $openUrl = route('board.portal.meetings', ['id' => $meeting->meetingID]); @endphp
                            <tr class="bp-msg-row" data-href="{{ $openUrl }}" style="cursor:pointer;">
                                <td>
                                    <a class="bp-msg-link" href="{{ $openUrl }}" style="color:var(--bp-red);font-weight:700;text-decoration:underline;">
                                        {{ $meeting->title }}
                                    </a>
                                    @if($meeting->agenda)
                                        <div class="bp-muted" style="font-size:0.82rem;margin-top:4px;">{{ \Illuminate\Support\Str::limit(strip_tags($meeting->agenda), 100) }}</div>
                                    @endif
                                </td>
                                <td>
                                    {{ $meeting->meeting_date?->format('d M Y') }}
                                    @if($meeting->start_time)<br><span class="bp-muted">{{ substr($meeting->start_time, 0, 5) }}</span>@endif
                                </td>
                                <td>{{ $meeting->meeting_type ? $bpType($meeting->meeting_type) : '—' }}</td>
                                <td>{{ $meeting->venue ?: '—' }}</td>
                                <td>{{ $meeting->chair->full_name ?? '—' }}</td>
                                <td><span class="bp-badge">{{ $bpSt($meeting->status) }}</span></td>
                                <td>
                                    <strong>{{ $meeting->comments_count ?? 0 }}</strong>
                                </td>
                                <td>
                                    <a class="bp-btn bp-btn-sm" href="{{ $openUrl }}"><i class="fa fa-comments"></i> {{ __('board_portal.open') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<style>
    .bp-btn-sm {
        padding: 0.35rem 0.65rem;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .bp-msg-row:hover { background: #faf8f8 !important; }
</style>
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    @php
        $bpJsL = [
            'failed' => __('board_portal.failed'),
            'failed_comment' => __('board_portal.meetings.failed_comment'),
            'posting' => __('board_portal.posting'),
        ];
    @endphp
    const L = @json($bpJsL);
    const toggle = document.getElementById('toggleCreateMeeting');
    const panel = document.getElementById('createMeetingPanel');
    const typeEl = document.getElementById('meetingType');
    const committeeWrap = document.getElementById('committeeWrap');
    const detail = document.getElementById('meetingDetail');

    if (detail) detail.scrollIntoView({ behavior: 'smooth', block: 'start' });

    document.querySelectorAll('.bp-msg-row[data-href]').forEach(function (row) {
        row.addEventListener('click', function (e) {
            if (e.target.closest('a, button')) return;
            var href = row.getAttribute('data-href');
            if (href) location.href = href;
        });
    });

    if (toggle && panel) toggle.addEventListener('click', () => panel.classList.toggle('is-open'));
    if (panel && new URLSearchParams(location.search).get('create') === '1') panel.classList.add('is-open');
    if (typeEl && committeeWrap) {
        typeEl.addEventListener('change', function () {
            committeeWrap.style.display = typeEl.value === 'Committee' ? '' : 'none';
        });
    }

    const form = document.getElementById('createMeetingForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            fetch(`{{ route('board.portal.meetings.store') }}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form)
            }).then(r => r.json()).then(data => {
                if (!data.success) throw new Error(data.message || L.failed);
                location.reload();
            }).catch(err => alert(err.message || L.failed));
        });
    }

    const commentForm = document.getElementById('meetingCommentForm');
    const commentBtn = document.getElementById('meetingCommentBtn');
    const commentStatus = document.getElementById('meetingCommentStatus');
    if (commentForm) {
        commentForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (commentBtn) commentBtn.disabled = true;
            if (commentStatus) commentStatus.textContent = L.posting;
            fetch(`{{ route('board.portal.meetings.comment') }}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(commentForm)
            }).then(r => r.json()).then(data => {
                if (!data.success) throw new Error(data.message || L.failed);
                // Reload so every member sees the shared thread (including absent notes)
                location.href = `{{ route('board.portal.meetings') }}?id=` + encodeURIComponent(data.meetingID || '');
            }).catch(err => {
                if (commentStatus) commentStatus.textContent = '';
                if (commentBtn) commentBtn.disabled = false;
                alert(err.message || L.failed_comment);
            });
        });
    }
})();
</script>
@endsection
