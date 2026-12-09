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
                        <div>
                            <label class="bp-label">{{ __('board_portal.meetings.platform') }}</label>
                            <select class="bp-select" name="meeting_platform">
                                <option value="">{{ __('board_portal.meetings.platform_auto') }}</option>
                                <option value="google_meet">{{ __('board_portal.meetings.platform_google_meet') }}</option>
                                <option value="zoom">{{ __('board_portal.meetings.platform_zoom') }}</option>
                                <option value="microsoft_teams">{{ __('board_portal.meetings.platform_teams') }}</option>
                                <option value="webex">{{ __('board_portal.meetings.platform_webex') }}</option>
                                <option value="other">{{ __('board_portal.meetings.platform_other') }}</option>
                            </select>
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.meetings.meeting_link') }}</label>
                            <input class="bp-input" type="url" name="meeting_link" placeholder="https://meet.google.com/...">
                            <div class="bp-muted" style="font-size:0.8rem;margin-top:4px;">{{ __('board_portal.meetings.meeting_link_help') }}</div>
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
                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:flex-start;">
                        @if($openMeeting->hasMeetingLink())
                            <a class="bp-btn" href="{{ $openMeeting->joinUrl() }}" target="_blank" rel="noopener noreferrer">
                                <i class="fa fa-video-camera"></i> {{ __('board_portal.meetings.join') }} {{ $openMeeting->platformLabel() }}
                            </a>
                        @endif
                        <a class="bp-btn" href="{{ route('board.portal.meetings') }}">{{ __('board_portal.close') }}</a>
                    </div>
                </div>

                <div style="margin-top:0.85rem;padding:0.85rem;border:1px solid var(--bp-line);background:#fff;" id="meetingLinkBox">
                    <div class="bp-label" style="margin-bottom:0.45rem;"><i class="fa fa-link"></i> {{ __('board_portal.meetings.meeting_link') }}</div>
                    @if($openMeeting->hasMeetingLink())
                        <div style="margin-bottom:0.55rem;">
                            <a id="meetingJoinLink" href="{{ $openMeeting->joinUrl() }}" target="_blank" rel="noopener noreferrer" style="color:var(--bp-red);font-weight:700;word-break:break-all;">
                                {{ $openMeeting->joinUrl() }}
                            </a>
                            <div class="bp-muted" style="font-size:0.8rem;margin-top:4px;" id="meetingPlatformLabel">{{ $openMeeting->platformLabel() }}</div>
                        </div>
                    @else
                        <div class="bp-muted" style="font-size:0.85rem;margin-bottom:0.55rem;" id="meetingNoLink">{{ __('board_portal.meetings.no_link_yet') }}</div>
                        <div style="margin-bottom:0.55rem;display:none;" id="meetingLinkPreview">
                            <a id="meetingJoinLink" href="#" target="_blank" rel="noopener noreferrer" style="color:var(--bp-red);font-weight:700;word-break:break-all;"></a>
                            <div class="bp-muted" style="font-size:0.8rem;margin-top:4px;" id="meetingPlatformLabel"></div>
                        </div>
                    @endif
                    @if(!empty($caps['can_manage_meetings']))
                        <form id="meetingLinkForm">
                            <input type="hidden" name="meetingID" value="{{ $openMeeting->meetingID }}">
                            <div class="bp-form-grid">
                                <div>
                                    <label class="bp-label">{{ __('board_portal.meetings.platform') }}</label>
                                    <select class="bp-select" name="meeting_platform" id="editMeetingPlatform">
                                        <option value="">{{ __('board_portal.meetings.platform_auto') }}</option>
                                        <option value="google_meet" @selected($openMeeting->meeting_platform === 'google_meet')>{{ __('board_portal.meetings.platform_google_meet') }}</option>
                                        <option value="zoom" @selected($openMeeting->meeting_platform === 'zoom')>{{ __('board_portal.meetings.platform_zoom') }}</option>
                                        <option value="microsoft_teams" @selected($openMeeting->meeting_platform === 'microsoft_teams')>{{ __('board_portal.meetings.platform_teams') }}</option>
                                        <option value="webex" @selected($openMeeting->meeting_platform === 'webex')>{{ __('board_portal.meetings.platform_webex') }}</option>
                                        <option value="other" @selected($openMeeting->meeting_platform === 'other')>{{ __('board_portal.meetings.platform_other') }}</option>
                                    </select>
                                </div>
                                <div class="full">
                                    <label class="bp-label">{{ __('board_portal.meetings.set_link') }}</label>
                                    <input class="bp-input" type="url" name="meeting_link" id="editMeetingLink" value="{{ $openMeeting->meeting_link }}" placeholder="https://meet.google.com/...">
                                </div>
                            </div>
                            <div style="margin-top:0.65rem;display:flex;flex-wrap:wrap;gap:0.55rem;align-items:center;">
                                <button type="submit" class="bp-btn" id="meetingLinkBtn"><i class="fa fa-save"></i> {{ __('board_portal.meetings.save_link') }}</button>
                                <span class="bp-muted" style="font-size:0.82rem;" id="meetingLinkStatus"></span>
                            </div>
                        </form>
                    @endif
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
                            <th>{{ __('board_portal.meetings.th_link') }}</th>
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
                                <td>
                                    @if($meeting->hasMeetingLink())
                                        <a class="bp-btn bp-btn-sm" href="{{ $meeting->joinUrl() }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">
                                            <i class="fa fa-video-camera"></i> {{ __('board_portal.meetings.join') }} {{ $meeting->platformLabel() }}
                                        </a>
                                    @else
                                        <span class="bp-muted">—</span>
                                    @endif
                                </td>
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
            'failed_link' => __('board_portal.meetings.failed_link'),
            'link_saved' => __('board_portal.meetings.link_saved'),
            'posting' => __('board_portal.posting'),
            'saving' => __('board_portal.sending'),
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

    const linkForm = document.getElementById('meetingLinkForm');
    const linkBtn = document.getElementById('meetingLinkBtn');
    const linkStatus = document.getElementById('meetingLinkStatus');
    if (linkForm) {
        linkForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (linkBtn) linkBtn.disabled = true;
            if (linkStatus) linkStatus.textContent = L.saving;
            fetch(`{{ route('board.portal.meetings.update_link') }}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(linkForm)
            }).then(r => r.json()).then(data => {
                if (!data.success) throw new Error(data.message || L.failed);
                if (linkStatus) linkStatus.textContent = data.message || L.link_saved;
                const join = document.getElementById('meetingJoinLink');
                const noLink = document.getElementById('meetingNoLink');
                const preview = document.getElementById('meetingLinkPreview');
                const platformLabel = document.getElementById('meetingPlatformLabel');
                if (data.meeting_link && join) {
                    join.href = data.meeting_link;
                    join.textContent = data.meeting_link;
                    if (noLink) noLink.style.display = 'none';
                    if (preview) preview.style.display = '';
                    if (platformLabel) platformLabel.textContent = data.platform_label || '';
                } else {
                    location.reload();
                }
                if (linkBtn) linkBtn.disabled = false;
            }).catch(err => {
                if (linkStatus) linkStatus.textContent = '';
                if (linkBtn) linkBtn.disabled = false;
                alert(err.message || L.failed_link);
            });
        });
    }
})();
</script>
@endsection
