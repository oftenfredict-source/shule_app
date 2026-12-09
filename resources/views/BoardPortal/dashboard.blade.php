@extends('BoardPortal.layout')

@section('content')
    @php
        $canCreateAnything = !empty($caps['can_manage_meetings'])
            || !empty($caps['can_manage_committees'])
            || !empty($caps['can_manage_minutes'])
            || !empty($caps['can_manage_resolutions'])
            || !empty($caps['can_manage_action_items'])
            || !empty($caps['can_manage_documents']);
        $bpSt = fn ($s) => \Illuminate\Support\Facades\Lang::has('board_portal.status.' . $s) ? __('board_portal.status.' . $s) : $s;
    @endphp

    @if($canCreateAnything)
        <div class="bp-card" style="margin-bottom:1.25rem;">
            <div class="bp-card-head">
                <h2><i class="fa fa-briefcase"></i> {{ __('board_portal.dashboard.officer_tools') }}</h2>
            </div>
            <p class="bp-muted" style="margin:0 0 0.85rem;font-size:0.9rem;">
                {{ __('board_portal.dashboard.officer_tools_desc') }}
            </p>
            <div style="display:flex;flex-wrap:wrap;gap:0.55rem;">
                @if(!empty($caps['can_manage_meetings']))
                    <a class="bp-btn" href="{{ route('board.portal.meetings', ['create' => 1]) }}"><i class="fa fa-plus"></i> {{ __('board_portal.dashboard.schedule_meeting') }}</a>
                @endif
                @if(!empty($caps['can_manage_committees']))
                    <a class="bp-btn" href="{{ route('board.portal.committees', ['create' => 1]) }}"><i class="fa fa-sitemap"></i> {{ __('board_portal.dashboard.new_committee') }}</a>
                @endif
                @if(!empty($caps['can_manage_minutes']))
                    <a class="bp-btn" href="{{ route('board.portal.minutes', ['create' => 1]) }}"><i class="fa fa-file-text-o"></i> {{ __('board_portal.dashboard.record_minutes') }}</a>
                @endif
                @if(!empty($caps['can_manage_resolutions']))
                    <a class="bp-btn" href="{{ route('board.portal.resolutions', ['create' => 1]) }}"><i class="fa fa-gavel"></i> {{ __('board_portal.dashboard.add_resolution') }}</a>
                @endif
                @if(!empty($caps['can_manage_action_items']))
                    <a class="bp-btn" href="{{ route('board.portal.action_items', ['create' => 1]) }}"><i class="fa fa-check-square-o"></i> {{ __('board_portal.dashboard.new_action') }}</a>
                @endif
                @if(!empty($caps['can_manage_documents']))
                    <a class="bp-btn" href="{{ route('board.portal.documents', ['create' => 1]) }}"><i class="fa fa-upload"></i> {{ __('board_portal.dashboard.upload_document') }}</a>
                @endif
                @if(!empty($caps['can_view_members']))
                    <a class="bp-btn" href="{{ route('board.portal.members') }}"><i class="fa fa-users"></i> {{ __('board_portal.dashboard.view_members') }}</a>
                @endif
                @if(!empty($caps['can_compose_messages']))
                    <a class="bp-btn" href="{{ route('board.portal.messages', ['compose' => 1]) }}"><i class="fa fa-envelope"></i> {{ __('board_portal.dashboard.compose_message') }}</a>
                @endif
                @if(!empty($caps['can_view_messages']))
                    <a class="bp-btn" href="{{ route('board.portal.messages') }}">
                        <i class="fa fa-inbox"></i> {{ __('board_portal.dashboard.inbox') }}
                        @if(($unreadMessages ?? 0) > 0)
                            <span class="bp-nav-badge">{{ $unreadMessages }}</span>
                        @endif
                    </a>
                @endif
                @if(!empty($caps['can_message_members']))
                    <a class="bp-btn" href="{{ route('board.portal.members', ['message' => 1]) }}"><i class="fa fa-mobile"></i> {{ __('board_portal.dashboard.send_sms') }}</a>
                @endif
            </div>
        </div>
    @endif

    <div class="bp-stats">
        <div class="bp-stat">
            <div class="label">{{ __('board_portal.dashboard.stat_upcoming') }}</div>
            <div class="value">{{ $stats['upcoming_meetings'] }}</div>
        </div>
        <div class="bp-stat">
            <div class="label">{{ __('board_portal.dashboard.stat_open_actions') }}</div>
            <div class="value">{{ $stats['open_actions'] }}</div>
        </div>
        <div class="bp-stat">
            <div class="label">{{ __('board_portal.dashboard.stat_assigned') }}</div>
            <div class="value">{{ $stats['my_actions'] }}</div>
        </div>
        <div class="bp-stat">
            <div class="label">{{ __('board_portal.dashboard.stat_committees') }}</div>
            <div class="value">{{ $stats['committees'] }}</div>
        </div>
    </div>

    <div class="bp-grid-2">
        <div class="bp-card">
            <h2><i class="fa fa-calendar"></i> {{ __('board_portal.dashboard.upcoming_meetings') }}</h2>
            @forelse($upcomingMeetings as $meeting)
                <div class="bp-list-row">
                    <strong>{{ $meeting->title }}</strong>
                    <div class="bp-muted" style="font-size:0.85rem;margin-top:4px;">
                        {{ $meeting->meeting_date?->format('d M Y') }}
                        @if($meeting->start_time) · {{ substr($meeting->start_time, 0, 5) }} @endif
                        · {{ $bpSt($meeting->status) }}
                        @if($meeting->venue) · {{ $meeting->venue }} @endif
                    </div>
                    @if($meeting->hasMeetingLink())
                        <div style="margin-top:0.45rem;">
                            <a class="bp-btn bp-btn-sm" href="{{ $meeting->joinUrl() }}" target="_blank" rel="noopener noreferrer">
                                <i class="fa fa-video-camera"></i> {{ __('board_portal.meetings.join') }} {{ $meeting->platformLabel() }}
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bp-empty">{{ __('board_portal.dashboard.no_upcoming') }}</div>
            @endforelse
            <div style="margin-top:1rem;">
                <a class="bp-btn" href="{{ route('board.portal.meetings') }}">
                    <i class="fa fa-arrow-right"></i> {{ __('board_portal.dashboard.view_meetings') }}
                </a>
            </div>
        </div>

        <div class="bp-card">
            <h2><i class="fa fa-check-square-o"></i> {{ __('board_portal.dashboard.my_actions') }}</h2>
            @forelse($myActions as $item)
                <div class="bp-list-row">
                    <strong>{{ $item->title }}</strong>
                    <div class="bp-muted" style="font-size:0.85rem;margin-top:4px;">
                        {{ $bpSt($item->status) }}
                        @if($item->due_date) · {{ __('board_portal.due') }} {{ $item->due_date->format('d M Y') }} @endif
                        @if($item->priority) · {{ $bpSt($item->priority) }} @endif
                    </div>
                </div>
            @empty
                <div class="bp-empty">{{ __('board_portal.dashboard.no_actions') }}</div>
            @endforelse
            <div style="margin-top:1rem;">
                <a class="bp-btn" href="{{ route('board.portal.action_items') }}">
                    <i class="fa fa-arrow-right"></i> {{ __('board_portal.dashboard.manage_actions') }}
                </a>
            </div>
        </div>
    </div>

    @if(($caps['is_secretary'] || $caps['is_chair']) && $pendingMinutes->count())
        <div class="bp-card">
            <h2><i class="fa fa-file-text-o"></i> {{ __('board_portal.dashboard.minutes_attention') }}</h2>
            <div style="overflow-x:auto;">
                <table class="bp-table">
                    <thead>
                        <tr>
                            <th>{{ __('board_portal.dashboard.th_title') }}</th>
                            <th>{{ __('board_portal.dashboard.th_meeting') }}</th>
                            <th>{{ __('board_portal.dashboard.th_status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingMinutes as $minute)
                            <tr>
                                <td>{{ $minute->title }}</td>
                                <td>{{ $minute->meeting->title ?? '—' }}</td>
                                <td><span class="bp-badge">{{ $bpSt($minute->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="bp-card">
        <h2><i class="fa fa-gavel"></i> {{ __('board_portal.dashboard.recent_resolutions') }}</h2>
        @if($recentResolutions->isEmpty())
            <div class="bp-empty">{{ __('board_portal.dashboard.no_resolutions') }}</div>
        @else
            <div style="overflow-x:auto;">
                <table class="bp-table">
                    <thead>
                        <tr>
                            <th>{{ __('board_portal.dashboard.th_number') }}</th>
                            <th>{{ __('board_portal.dashboard.th_title') }}</th>
                            <th>{{ __('board_portal.dashboard.th_date') }}</th>
                            <th>{{ __('board_portal.dashboard.th_status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentResolutions as $res)
                            <tr>
                                <td>{{ $res->resolution_number ?: '—' }}</td>
                                <td>{{ $res->title }}</td>
                                <td>{{ $res->resolution_date?->format('d M Y') ?: '—' }}</td>
                                <td><span class="bp-badge">{{ $bpSt($res->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
