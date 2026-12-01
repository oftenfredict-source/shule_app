@php
    $userID = Session::get('userID');
    $sgpmNotificationCount = 0;
    $sgpmNotifications = collect();
    if ($userID) {
        $sgpmNotificationsRaw = \App\Models\SgpmNotification::where('user_id', $userID)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
        $sgpmNotificationCount = $sgpmNotificationsRaw->count();
        $sgpmNotifications = $sgpmNotificationsRaw->take(5);
    }
@endphp

<div class="dropdown for-notification">
    <button class="btn btn-secondary dropdown-toggle position-relative header-notif-toggle" type="button" id="sgpm-notifications" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-bullseye header-icon-muted"></i>
        @if($sgpmNotificationCount > 0)
            <span class="count bg-danger notification-count">{{ $sgpmNotificationCount }}</span>
        @endif
    </button>
    <div class="dropdown-menu header-notif-menu" aria-labelledby="sgpm-notifications">
        <div class="perm-bell-head">
            <p class="red">Strategic Management: {{ $sgpmNotificationCount }}</p>
            @if($sgpmNotificationCount > 0)
                <button type="button" id="mark-all-sgpm-read" style="border:0;background:transparent;color:#940000;font-size:12px;font-weight:700;padding:0;cursor:pointer;">Mark all as read</button>
            @endif
        </div>
        <div class="header-notif-list">
            @forelse($sgpmNotifications as $notification)
                <a class="bell-note is-unread sgpm-notification-item" href="{{ $notification->link ?? '#' }}" data-id="{{ $notification->notificationID }}">
                    <div class="bell-note-icon"><i class="fa fa-bullseye"></i></div>
                    <div class="bell-note-main">
                        <div class="bell-note-top">
                            <div class="bell-note-title">{{ $notification->title }}</div>
                            <div class="bell-note-time">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="bell-note-meta">{{ $notification->message }}</div>
                    </div>
                </a>
            @empty
                <div class="bell-note is-read">
                    <div class="bell-note-main">
                        <div class="bell-note-title">No notifications.</div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery === 'undefined') return; // Exit if jQuery is not loaded
    const $ = jQuery;

    $('.sgpm-notification-item').on('click', function(e) {
        const id = $(this).data('id');
        $.post('{{ route("sgpm.notifications.read") }}', {
            _token: '{{ csrf_token() }}',
            notificationID: id
        });
    });

    $('#mark-all-sgpm-read').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $.post('{{ route("sgpm.notifications.read_all") }}', {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            if(response.success) {
                location.reload();
            }
        });
    });
});
</script>
