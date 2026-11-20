{{-- Shared header notification bell (same look as Admin, used everywhere) --}}
<style>
#header .header-left .dropdown.for-notification > .dropdown-toggle.header-notif-toggle,
#header .header-left .dropdown.for-notification > .dropdown-toggle#notification,
#header .header-left .dropdown.for-notification > .dropdown-toggle#sgpm-notifications,
#header .header-left .dropdown.for-notification > .dropdown-toggle#goal-notifications {
    position: relative;
    overflow: visible !important;
    width: 42px;
    height: 42px;
    min-width: 42px;
    padding: 0 !important;
    margin: 0 !important;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    border-radius: 8px !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: #fff !important;
}

#header .header-left .dropdown.for-notification > .dropdown-toggle.header-notif-toggle i,
#header .header-left .dropdown.for-notification > .dropdown-toggle#notification i,
#header .header-left .dropdown.for-notification > .dropdown-toggle#sgpm-notifications i,
#header .header-left .dropdown.for-notification > .dropdown-toggle#goal-notifications i,
#header .header-left .dropdown.for-notification > .dropdown-toggle .header-icon-muted {
    color: #fff !important;
    font-size: 1.15rem !important;
    line-height: 1 !important;
}

#header .header-left .dropdown.for-notification > .dropdown-toggle:hover {
    background: rgba(255, 255, 255, 0.12) !important;
}

#header .header-left .dropdown .dropdown-toggle .notification-count,
#header .header-left .dropdown .dropdown-toggle .count.notification-count {
    position: absolute;
    top: 2px;
    right: 0;
    min-width: 20px;
    width: auto;
    height: 20px;
    padding: 0 5px;
    margin: 0;
    border-radius: 999px;
    background: #940000 !important;
    color: #fff !important;
    font-size: 11px;
    font-weight: 700;
    line-height: 16px;
    text-align: center;
    letter-spacing: 0;
    border: 2px solid #fff;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.18);
    z-index: 3;
    box-sizing: border-box;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

#header .header-left .dropdown .dropdown-toggle .notification-count.bg-success {
    background: #198754 !important;
}

#header .header-notif-menu.dropdown-menu,
#visitorNotificationMenu.dropdown-menu {
    padding: 0 !important;
    min-width: 0;
    width: min(380px, calc(100vw - 20px));
    border: 1px solid #ececec !important;
    border-radius: 12px !important;
    overflow: hidden;
    box-shadow: 0 14px 36px rgba(0, 0, 0, 0.12);
    background: #fff !important;
}

#header .header-notif-menu .perm-bell-head,
.perm-bell-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    background: #fff;
    border-bottom: 1px solid #eee;
}

#header .header-notif-menu .perm-bell-head .red,
.perm-bell-head .red {
    padding: 0 !important;
    margin: 0;
    flex: 1 1 auto;
    font-size: 14px;
    font-weight: 700;
    color: #1f1f1f !important;
    line-height: 1.3;
}

#header .header-notif-list,
#visitorNotificationList {
    max-height: 62vh;
    overflow-y: auto;
    background: #fff;
}

#header .bell-note,
.bell-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-bottom: 1px solid #f0f0f0;
    text-decoration: none !important;
    color: inherit !important;
    white-space: normal;
}

#header .bell-note:hover,
.bell-note:hover {
    text-decoration: none !important;
}

#header .bell-note:last-child,
.bell-note:last-child {
    border-bottom: 0;
}

#header .bell-note.is-unread,
.bell-note.is-unread {
    background: #fff4f4;
    box-shadow: inset 4px 0 0 #940000;
}

#header .bell-note.is-read,
.bell-note.is-read {
    background: #f6f6f6;
    box-shadow: inset 4px 0 0 #d5d5d5;
}

#header .bell-note-icon,
.bell-note-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 34px;
    font-size: 14px;
}

#header .bell-note.is-unread .bell-note-icon,
.bell-note.is-unread .bell-note-icon {
    background: #940000;
    color: #fff;
}

#header .bell-note.is-read .bell-note-icon,
.bell-note.is-read .bell-note-icon {
    background: #e6e6e6;
    color: #8a8a8a;
}

#header .bell-note-main,
.bell-note-main {
    flex: 1 1 auto;
    min-width: 0;
}

#header .bell-note-top,
.bell-note-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
}

#header .bell-note-title,
.bell-note-title {
    font-size: 13px;
    line-height: 1.3;
    color: #1a1a1a !important;
    font-weight: 700;
}

#header .bell-note.is-read .bell-note-title,
.bell-note.is-read .bell-note-title {
    color: #8a8a8a !important;
    font-weight: 600;
}

#header .bell-note-time,
.bell-note-time {
    flex: 0 0 auto;
    font-size: 11px;
    color: #8a8a8a !important;
    white-space: nowrap;
}

#header .bell-note-meta,
.bell-note-meta {
    margin-top: 3px;
    font-size: 12px;
    line-height: 1.35;
    color: #555 !important;
}

#header .bell-note.is-read .bell-note-meta,
.bell-note.is-read .bell-note-meta {
    color: #9a9a9a !important;
}
</style>
