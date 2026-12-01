<!DOCTYPE html>
@php
    $memberName = $member->full_name ?? Session::get('board_member_name', 'Board Member');
    $positionName = $member->position->position_name ?? Session::get('board_position_name', 'Member');
    $initials = collect(preg_split('/\s+/', trim($memberName)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = 'BM';
    }
    $bpSchoolName = $schoolName ?? 'School';
    $bpLogo = asset('images/shuleXpert.jpg');
    $bpLogoFallback = asset('shule.png');
    $bpHomeRoute = \Illuminate\Support\Facades\Route::has('board.portal.dashboard') ? route('board.portal.dashboard') : '#';

    // Board menu icons use FA4 names; the GXON shell uses Font Awesome 6 (fa-solid). Map them for the shell only.
    $bpIconMap = [
        'fa-dashboard'      => 'fa-gauge',
        'fa-tachometer'     => 'fa-gauge',
        'fa-envelope'       => 'fa-envelope',
        'fa-users'          => 'fa-users',
        'fa-sitemap'        => 'fa-sitemap',
        'fa-calendar'       => 'fa-calendar-days',
        'fa-file-text-o'    => 'fa-file-lines',
        'fa-file-text'      => 'fa-file-lines',
        'fa-gavel'          => 'fa-gavel',
        'fa-check-square-o' => 'fa-square-check',
        'fa-folder-open-o'  => 'fa-folder-open',
        'fa-sign-out'       => 'fa-right-from-bracket',
    ];
    $bpMapIcon = function ($icon) use ($bpIconMap) {
        $icon = trim((string) $icon);
        if ($icon === '') {
            return 'fa-circle';
        }
        $icon = trim(preg_replace('/^fa\s+/', '', $icon));
        if (isset($bpIconMap[$icon])) {
            return $bpIconMap[$icon];
        }
        return preg_replace('/-o$/', '', $icon);
    };
@endphp
<html lang="en" class="light-style" dir="ltr" data-theme="theme-default" data-app-sidebar="full">
<head>
    @include('includes.theme_init')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="theme-color" content="#940000">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('board_portal.school_board_portal') }} — {{ $schoolName ?? 'ShuleXpert' }}</title>
    @include('includes.site_favicon')

    {{-- GXON required styles (same shell as Teacher / Super Admin portals) --}}
    <link rel="stylesheet" href="{{ asset('gxon/libs/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/lucide/lucide.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/simplebar/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/node-waves/waves.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/bootstrap-select/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/css/styles.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    {{-- Font Awesome 4.7 loaded AFTER GXON FA6: child pages use FA4 names (class="fa fa-*-o"). Shell icons use FA6 "fa-solid", so there is no clash. --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        /* ========== ShuleXpert brand on GXON ========== */
        :root {
            --bs-font-sans-serif: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif;
            --bs-body-font-family: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif;
            --bs-primary: #940000 !important;
            --bs-primary-rgb: 148, 0, 0 !important;
            --bs-primary-text-emphasis: #5c0000 !important;
            --bs-primary-bg-subtle: #fff5f5 !important;
            --bs-primary-border-subtle: #f0dada !important;
            --bs-link-color: #940000 !important;
            --bs-link-hover-color: #7a0000 !important;

            --bp-red: #940000;
            --bp-red-mid: #b30000;
            --bp-red-dark: #5c0000;
            --bp-ink: #000000;
            --bp-muted: #4a4a4a;
            --bp-line: #f0e4e4;
            --bp-paper: #f7f5f5;
            --bp-soft: #faf8f8;
            --bp-card: #ffffff;
        }
        html, body,
        .app-header,
        .app-menubar,
        .app-wrapper,
        .btn, .form-control, .dropdown-menu, .card, .menu-link,
        .bp-btn, .bp-input, .bp-select, .bp-textarea {
            font-family: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif !important;
        }
        html[data-bs-theme="dark"],
        html[data-sx-theme="dark"] {
            --bs-primary: #c43a3a !important;
            --bs-primary-rgb: 196, 58, 58 !important;
            --bs-primary-bg-subtle: #2a1216 !important;
            --bs-primary-border-subtle: #5c2028 !important;
        }
        .btn-primary {
            --bs-btn-color: #fff !important;
            --bs-btn-bg: #940000 !important;
            --bs-btn-border-color: #940000 !important;
            --bs-btn-hover-color: #fff !important;
            --bs-btn-hover-bg: #7a0000 !important;
            --bs-btn-hover-border-color: #7a0000 !important;
            --bs-btn-active-color: #fff !important;
            --bs-btn-active-bg: #7a0000 !important;
            --bs-btn-active-border-color: #7a0000 !important;
        }
        .btn-primary, .bg-primary, .badge.bg-primary {
            background-color: #940000 !important;
            border-color: #940000 !important;
            color: #fff !important;
        }
        .text-primary { color: #940000 !important; }
        .menu-heading .menu-label { color: #940000 !important; opacity: .9; }

        /* ========== Header (maroon) ========== */
        .app-header {
            --app-header-bg: #940000;
            background-color: #940000 !important;
            border-bottom: none !important;
            color: #fff;
        }
        .app-header .app-toggler span { background-color: #fff !important; }
        .app-header .sx-sa-header-date {
            display: inline-flex;
            align-items: center;
            color: #fff !important;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }
        .app-header .bp-school-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 240px;
            padding: 6px 12px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.12);
            color: #fff !important;
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 999px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .app-header .btn:not(.sx-lang-btn),
        .app-header .fi,
        .app-header .fw-bold,
        .app-header .text-dark,
        .app-header .text-body,
        .app-header a { color: #fff !important; }
        .app-header .vr { background-color: rgba(255, 255, 255, 0.35) !important; opacity: 1; }
        .app-header .avatar.bg-primary {
            background: rgba(255, 255, 255, 0.2) !important;
            color: #fff !important;
        }
        .app-header .dropdown-menu { color: var(--bs-body-color); background: #fff; }
        .app-header .dropdown-menu .fw-bold,
        .app-header .dropdown-menu .text-dark,
        .app-header .dropdown-menu .text-body,
        .app-header .dropdown-menu a,
        .app-header .dropdown-menu .fi,
        .app-header .dropdown-menu .fa-solid { color: inherit !important; }
        .app-header .dropdown-menu .sx-parent-id-name,
        .app-header .dropdown-menu .sx-parent-id-role { color: #000 !important; }
        .app-header .dropdown-menu .text-danger,
        .app-header .dropdown-menu .text-danger .fa-solid { color: #dc3545 !important; }
        .app-header .dropdown-menu .avatar.bg-primary { background: #940000 !important; color: #fff !important; }
        .app-header .dropdown-menu .avatar { color: #fff !important; }

        /* Theme toggle */
        .app-header .sx-theme-toggle {
            width: auto !important;
            height: auto !important;
            min-width: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            color: #fff !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            padding: 0.4rem 0.45rem !important;
            flex-shrink: 0;
        }
        .app-header .sx-theme-toggle:hover,
        .app-header .sx-theme-toggle:focus,
        .app-header .sx-theme-toggle:active {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            opacity: 0.85;
        }
        .app-header .sx-theme-toggle i { color: #fff !important; font-size: 1.15rem; line-height: 1; }
        .app-header .sx-theme-toggle .sx-theme-icon-sun { display: none !important; }
        .app-header .sx-theme-toggle.is-dark .sx-theme-icon-moon { display: none !important; }
        .app-header .sx-theme-toggle.is-dark .sx-theme-icon-sun { display: inline-flex !important; }
        .app-header .sx-theme-toggle.is-dark { background: transparent !important; border: none !important; }

        @media (max-width: 991.98px) {
            .app-header .sx-sa-header-date { display: none; }
        }
        @media (max-width: 575.98px) {
            .app-header .bp-school-pill { display: none; }
        }

        /* ========== Sidebar: white brand + identity ========== */
        .app-navbar-brand {
            background: #ffffff !important;
            border-bottom: 1px solid #eee !important;
            border-right-color: #eee !important;
            justify-content: center !important;
            align-items: center !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
            gap: 0 !important;
        }
        .sx-sa-brand-logo {
            display: flex !important;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin: 0 auto;
        }
        .sx-sa-brand-logo img {
            display: block;
            max-height: 46px;
            width: auto;
            max-width: 170px;
            object-fit: contain;
            margin: 0 auto;
        }
        [data-app-sidebar="mini"] .app-navbar-brand { padding-left: 8px !important; padding-right: 8px !important; }
        [data-app-sidebar="mini"] .sx-sa-brand-logo img { max-height: 32px; max-width: 48px; }

        .sx-sa-sidebar-identity {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px 16px;
            background: #ffffff;
            border-bottom: 1px solid #ececec;
            border-right: 1px solid #eee;
        }
        .sx-sa-id-avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 4px;
            background: #940000;
            color: #fff !important;
            font-weight: 800;
            font-size: 1.05rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sx-sa-id-text { min-width: 0; }
        .sx-sa-id-name {
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #000 !important;
            line-height: 1.2;
            margin: 0;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sx-sa-id-role {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #000 !important;
            line-height: 1.25;
            margin: 2px 0 0;
        }
        /* Dark sidebar identity colors are defined with the dark-mode block below */
        [data-app-sidebar="mini"] .sx-sa-sidebar-identity { justify-content: center; padding: 12px 8px; }
        [data-app-sidebar="mini"] .sx-sa-id-text { display: none; }

        .app-menubar .app-navbar { height: calc(100% - (var(--app-header-height) + 140px)) !important; }
        [data-app-sidebar="mini"] .app-menubar .app-navbar { height: calc(100% - (var(--app-header-height) + 120px)) !important; }

        html[data-app-sidebar="full"],
        html[data-app-sidebar="mini-hover"] { --app-sidebar-width: 280px; }
        html[data-app-sidebar="mini"] { --app-sidebar-width: 80px; }
        html[data-app-sidebar="mini"] .app-menubar .menu-label,
        html[data-app-sidebar="mini"] .app-menubar .badge,
        html[data-app-sidebar="mini"] .app-menubar .menu-heading .menu-label { display: none !important; }

        @media (max-width: 1199.98px) {
            .app-menubar { left: -300px; width: min(280px, 86vw); }
            .app-menubar.open { left: 0; }
            .sx-sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                z-index: 8;
                background: rgba(0, 0, 0, 0.35);
            }
            .sx-sidebar-backdrop.show { display: block; }
        }

        .app-navbar { padding: 10px 12px 18px !important; }
        .app-navbar .menubar { list-style: none; margin: 0; padding: 0; }
        .app-navbar .menubar > li { margin-bottom: 2px !important; }
        .app-navbar .menubar .menu-heading {
            padding: 14px 12px 8px !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase;
        }
        .app-navbar .menu-item .menu-link {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            width: 100%;
            min-height: 42px !important;
            padding: 10px 14px !important;
            border: 0;
            background: transparent;
            text-align: left;
            text-decoration: none;
            border-radius: 10px !important;
            font-size: 13.5px !important;
            font-weight: 650 !important;
            line-height: 1.25 !important;
            color: #1f1f1f !important;
        }
        .app-navbar .menu-item .menu-link > i {
            flex: 0 0 20px !important;
            width: 20px !important;
            margin-right: 0 !important;
            font-size: 16px !important;
            color: #6b6b6b !important;
            text-align: center;
        }
        .app-navbar .menu-item .menu-link .menu-label {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
            line-height: 1.3 !important;
            color: inherit !important;
        }
        .app-navbar .menu-item .menu-link .badge {
            margin-left: auto;
            color: #fff !important;
            font-size: 10px;
        }
        .app-navbar .menubar > li.menu-item > .menu-link:hover,
        .app-navbar .menubar > li.menu-item > .menu-link.active,
        .app-navbar .menubar > li.menu-item > button.menu-link:hover {
            color: #fff !important;
            background-color: #940000 !important;
            box-shadow: 0 6px 14px rgba(148, 0, 0, 0.18) !important;
        }
        .app-navbar .menubar > li.menu-item > .menu-link:hover > i,
        .app-navbar .menubar > li.menu-item > .menu-link.active > i,
        .app-navbar .menubar > li.menu-item > .menu-link:hover .menu-label,
        .app-navbar .menubar > li.menu-item > .menu-link.active .menu-label { color: #fff !important; }
        .app-navbar .menu-item form { margin: 0; }
        .app-navbar .menu-divider { height: 1px; background: #f0dada; margin: 10px 8px; list-style: none; }

        /* ========== Content area ========== */
        .sx-sa-content-wrap { padding-bottom: 24px; }
        html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .app-wrapper,
        html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .app-page-head,
        html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .app-page-title,
        html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .app-page-head span { color: #000 !important; }
        .app-page-head .app-page-title { font-weight: 800; }
        .sx-sa-footer {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid rgba(148, 0, 0, 0.12);
            font-size: 12px;
            color: #777;
            text-align: center;
        }
        html[data-sx-theme="dark"] .sx-sa-footer,
        html[data-bs-theme="dark"] .sx-sa-footer { border-top-color: rgba(255, 180, 180, 0.16); color: #c9b4b8; }
        html[data-sx-theme="dark"] body,
        html[data-bs-theme="dark"] body { color-scheme: dark; background: #140e10 !important; }
        html[data-sx-theme="dark"] .page-layout,
        html[data-bs-theme="dark"] .page-layout,
        html[data-sx-theme="dark"] .app-wrapper,
        html[data-bs-theme="dark"] .app-wrapper { background: #140e10 !important; }
        html[data-sx-theme="dark"] .app-page-title,
        html[data-bs-theme="dark"] .app-page-title,
        html[data-sx-theme="dark"] .app-page-head,
        html[data-bs-theme="dark"] .app-page-head,
        html[data-sx-theme="dark"] .app-page-head span,
        html[data-bs-theme="dark"] .app-page-head span { color: #f1e6e8 !important; }

        .app-header .sx-lang-switch {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .app-header .sx-lang-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.12);
            color: #fff !important;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
        }
        .app-header .sx-lang-btn:hover { background: rgba(255, 255, 255, 0.22); color: #fff !important; }
        .app-header .sx-lang-btn.is-active {
            background: #fff !important;
            border-color: #fff !important;
            color: #940000 !important;
        }
        .app-header .sx-lang-flag {
            width: 18px;
            height: 12px;
            object-fit: cover;
            border-radius: 2px;
            display: block;
        }

        /* ========== Board Portal shared content styles (bp-*) ========== */
        .bp-flash {
            padding: 0.85rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            border: 1px solid;
            border-left-width: 4px;
            border-radius: 0;
            color: #000;
        }
        .bp-flash.ok { background: #f3fbf5; border-color: #b7e0c0; border-left-color: #1a7a3a; color: #000; }
        .bp-flash.err { background: #fff5f5; border-color: #f0c2c2; border-left-color: #940000; color: #000; }

        .bp-card {
            background: #ffffff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
            border-radius: 0;
            padding: 1.15rem 1.25rem;
            margin-bottom: 1rem;
            box-shadow: none;
            color: #000;
        }
        .bp-card h2,
        .bp-card .bp-card-title {
            margin: 0 0 0.9rem;
            font-size: 1rem;
            color: var(--bp-red);
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .bp-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 1.15rem;
        }
        .bp-stat {
            background: #ffffff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
            border-radius: 0;
            padding: 1rem 1.1rem;
            position: relative;
            overflow: hidden;
            box-shadow: none;
        }
        .bp-stat .label {
            font-size: 0.68rem;
            color: #000;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.06em;
        }
        .bp-stat .value {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--bp-red);
            margin-top: 4px;
            letter-spacing: -0.03em;
        }
        .bp-badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 0.72rem;
            font-weight: 700;
            background: #fff5f5;
            color: var(--bp-red);
            border: 1px solid rgba(148,0,0,0.2);
            border-radius: 0;
        }
        .bp-badge-ok { background: #f3fbf5; color: #1a5c2e; border-color: #b7e0c0; }
        .bp-badge-warn { background: #fffaf0; color: #7a5200; border-color: #f0d9a8; }
        .bp-badge-muted { background: #f7f5f5; color: #000; border-color: #e5dcdc; }
        .bp-badge-solid { background: #940000; color: #fff; border-color: #940000; }
        .bp-nav-badge {
            margin-left: auto;
            min-width: 1.35rem;
            height: 1.35rem;
            padding: 0 0.35rem;
            border-radius: 999px;
            background: #ff6b6b;
            color: #fff;
            font-size: 0.68rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
        .bp-btn .bp-nav-badge { margin-left: 0.35rem; vertical-align: middle; }
        .bp-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; color: #000; }
        .bp-table th, .bp-table td {
            border-bottom: 1px solid var(--bp-line);
            padding: 0.7rem 0.45rem;
            text-align: left;
            vertical-align: top;
        }
        .bp-table th {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #000;
            font-weight: 700;
            background: var(--bp-soft);
            border-bottom: 2px solid #940000;
        }
        .bp-table tbody tr:hover td { background: var(--bp-soft); }
        .bp-msg-row:hover { background: var(--bp-soft) !important; }
        .bp-muted { color: var(--bp-muted); }
        .bp-empty { text-align: center; padding: 1.75rem 1rem; color: var(--bp-muted); font-size: 0.9rem; }
        .bp-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 0;
            background: var(--bp-red);
            color: #fff !important;
            padding: 0.55rem 1rem;
            font-size: 0.82rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            border-radius: 0;
            box-shadow: none;
            transition: background 0.15s;
        }
        .bp-btn:hover { background: var(--bp-red-mid); color: #fff !important; }
        .bp-btn:disabled { opacity: 0.6; cursor: not-allowed; }
        .bp-btn-outline {
            background: #fff;
            color: var(--bp-red) !important;
            border: 1px solid #940000;
        }
        .bp-btn-outline:hover { background: #fff5f5; color: var(--bp-red) !important; }
        .bp-btn-sm { padding: 0.35rem 0.65rem; font-size: 0.78rem; gap: 5px; }
        .bp-select {
            font-family: inherit;
            font-size: 0.85rem;
            padding: 5px 8px;
            border: 1px solid #e5dcdc;
            border-radius: 0;
            background: #fff;
            color: #000;
        }
        .bp-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .bp-list-row { padding: 0.7rem 0; border-bottom: 1px solid var(--bp-line); }
        .bp-list-row:last-child { border-bottom: 0; }
        .bp-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem 1rem; }
        .bp-form-grid .full { grid-column: 1 / -1; }
        .bp-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .bp-input, .bp-textarea, .bp-select {
            width: 100%;
            font-family: inherit;
            font-size: 0.9rem;
            padding: 0.55rem 0.7rem;
            border: 1px solid #e5dcdc;
            border-radius: 0;
            box-shadow: none;
            background: #fff;
            color: #000;
        }
        .bp-input:focus, .bp-textarea:focus, .bp-select:focus {
            outline: none;
            border-color: #940000;
            box-shadow: 0 0 0 2px rgba(148,0,0,0.12);
        }
        .bp-textarea { min-height: 88px; resize: vertical; }
        .bp-check-list {
            max-height: 140px;
            overflow-y: auto;
            border: 1px solid #e5dcdc;
            padding: 0.5rem 0.65rem;
            background: var(--bp-soft);
            color: #000;
        }
        .bp-check-list label { display: flex; gap: 8px; align-items: center; font-size: 0.85rem; padding: 3px 0; }
        .bp-card-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }
        .bp-card-head h2 { margin: 0; }
        .bp-create-panel {
            border-top: 1px solid var(--bp-line);
            margin-top: 1rem;
            padding: 1rem;
            background: var(--bp-soft);
            border: 1px solid var(--bp-line);
            display: none;
        }
        .bp-create-panel.is-open { display: block; }
        .bp-message-detail { background: var(--bp-soft) !important; scroll-margin-top: 90px; }
        .bp-list-row, .bp-empty { color: #000; }
        .bp-empty { color: var(--bp-muted); }

        /* Dark mode for shared bp-* surfaces (pages hardcode light colours) */
        html[data-sx-theme="dark"] .bp-card,
        html[data-sx-theme="dark"] .bp-stat,
        html[data-sx-theme="dark"] .bp-create-panel,
        html[data-sx-theme="dark"] .bp-check-list,
        html[data-sx-theme="dark"] .bp-message-detail {
            background: #1f1517 !important;
            border-color: #3a2a2e !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .bp-card h2,
        html[data-sx-theme="dark"] .bp-card .bp-card-title,
        html[data-sx-theme="dark"] .bp-stat .value { color: #ff8a8a; }
        html[data-sx-theme="dark"] .bp-stat .label,
        html[data-sx-theme="dark"] .bp-label,
        html[data-sx-theme="dark"] .bp-table,
        html[data-sx-theme="dark"] .bp-table th,
        html[data-sx-theme="dark"] .bp-list-row,
        html[data-sx-theme="dark"] .bp-flash { color: #f1e6e8; }
        html[data-sx-theme="dark"] .bp-table th,
        html[data-sx-theme="dark"] .bp-table tbody tr:hover td,
        html[data-sx-theme="dark"] .bp-msg-row:hover { background: #2a1d20 !important; }
        html[data-sx-theme="dark"] .bp-table th,
        html[data-sx-theme="dark"] .bp-table td,
        html[data-sx-theme="dark"] .bp-list-row { border-color: #3a2a2e; }
        html[data-sx-theme="dark"] .bp-muted,
        html[data-sx-theme="dark"] .bp-empty { color: #c9b4b8; }
        html[data-sx-theme="dark"] .bp-input,
        html[data-sx-theme="dark"] .bp-textarea,
        html[data-sx-theme="dark"] .bp-select {
            background: #2a1d20;
            border-color: #4a3a3e;
            color: #f1e6e8;
        }
        html[data-sx-theme="dark"] .bp-flash.ok,
        html[data-bs-theme="dark"] .bp-flash.ok { background: #14261a; border-color: #1a5c2e; border-left-color: #3ecf6a; color: #f1e6e8; }
        html[data-sx-theme="dark"] .bp-flash.err,
        html[data-bs-theme="dark"] .bp-flash.err { background: #2a1216; border-color: #5c2028; border-left-color: #ff6b6b; color: #f1e6e8; }
        html[data-sx-theme="dark"] .bp-btn-outline,
        html[data-bs-theme="dark"] .bp-btn-outline { background: transparent; color: #ff8a8a !important; border-color: #c43a3a; }
        html[data-sx-theme="dark"] .bp-badge,
        html[data-bs-theme="dark"] .bp-badge {
            background: #2a1d20 !important;
            color: #ff8a8a !important;
            border-color: #4a3a3e !important;
        }
        html[data-sx-theme="dark"] .bp-badge-ok,
        html[data-bs-theme="dark"] .bp-badge-ok { background: #14261a !important; color: #3ecf6a !important; border-color: #1a5c2e !important; }
        html[data-sx-theme="dark"] .bp-badge-warn,
        html[data-bs-theme="dark"] .bp-badge-warn { background: #2a2210 !important; color: #f0c070 !important; border-color: #5c4a20 !important; }
        html[data-sx-theme="dark"] .bp-badge-muted,
        html[data-bs-theme="dark"] .bp-badge-muted { background: #2a1d20 !important; color: #c9b4b8 !important; border-color: #4a3a3e !important; }
        html[data-sx-theme="dark"] .bp-badge-solid,
        html[data-bs-theme="dark"] .bp-badge-solid { background: #c43a3a !important; color: #fff !important; border-color: #c43a3a !important; }
        html[data-sx-theme="dark"] .bp-btn,
        html[data-bs-theme="dark"] .bp-btn { background: #c43a3a; }
        html[data-sx-theme="dark"] .bp-btn:hover,
        html[data-bs-theme="dark"] .bp-btn:hover { background: #a82f2f; }
        html[data-sx-theme="dark"] .bp-card-head,
        html[data-bs-theme="dark"] .bp-card-head { color: #f1e6e8; }
        html[data-sx-theme="dark"] .bp-soft,
        html[data-bs-theme="dark"] .bp-soft,
        html[data-sx-theme="dark"] .bp-create-panel,
        html[data-bs-theme="dark"] .bp-create-panel { background: #2a1d20 !important; }
        html[data-sx-theme="dark"] .swal2-popup,
        html[data-bs-theme="dark"] .swal2-popup { background: #1f1517 !important; color: #f1e6e8 !important; }
        html[data-sx-theme="dark"] .swal2-title,
        html[data-bs-theme="dark"] .swal2-title,
        html[data-sx-theme="dark"] .swal2-html-container,
        html[data-bs-theme="dark"] .swal2-html-container { color: #f1e6e8 !important; }
        html[data-sx-theme="dark"] .swal2-input,
        html[data-bs-theme="dark"] .swal2-input,
        html[data-sx-theme="dark"] .swal2-textarea,
        html[data-bs-theme="dark"] .swal2-textarea {
            background: #2a1d20 !important;
            border-color: #4a3a3e !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .app-menubar,
        html[data-bs-theme="dark"] .app-menubar,
        html[data-sx-theme="dark"] .app-navbar,
        html[data-bs-theme="dark"] .app-navbar {
            background: #1a1214 !important;
            border-color: #3a2a2e !important;
        }
        /* Logo strip stays white in dark mode so the logo remains clear */
        html[data-sx-theme="dark"] .app-navbar-brand,
        html[data-bs-theme="dark"] .app-navbar-brand {
            background: #ffffff !important;
            border-bottom-color: #eee !important;
            border-right-color: #eee !important;
        }
        html[data-sx-theme="dark"] .sx-sa-brand-logo img,
        html[data-bs-theme="dark"] .sx-sa-brand-logo img {
            background: #ffffff !important;
        }
        html[data-sx-theme="dark"] .sx-sa-sidebar-identity,
        html[data-bs-theme="dark"] .sx-sa-sidebar-identity {
            background: #ffffff !important;
            border-bottom-color: #ececec !important;
            border-right-color: #eee !important;
        }
        html[data-sx-theme="dark"] .sx-sa-sidebar-identity .sx-sa-id-name,
        html[data-bs-theme="dark"] .sx-sa-sidebar-identity .sx-sa-id-name,
        html[data-sx-theme="dark"] .sx-sa-sidebar-identity .sx-sa-id-role,
        html[data-bs-theme="dark"] .sx-sa-sidebar-identity .sx-sa-id-role { color: #000000 !important; }
        html[data-sx-theme="dark"] .app-navbar .menu-item .menu-link,
        html[data-bs-theme="dark"] .app-navbar .menu-item .menu-link { color: #f1e6e8 !important; }
        html[data-sx-theme="dark"] .app-navbar .menu-item .menu-link > i,
        html[data-bs-theme="dark"] .app-navbar .menu-item .menu-link > i { color: #c9b4b8 !important; }
        html[data-sx-theme="dark"] .app-navbar .menu-divider,
        html[data-bs-theme="dark"] .app-navbar .menu-divider { background: #3a2a2e; }
        html[data-sx-theme="dark"] .menu-heading .menu-label,
        html[data-bs-theme="dark"] .menu-heading .menu-label { color: #ff8a8a !important; }

        @media (max-width: 1100px) {
            .bp-stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 900px) {
            .bp-grid-2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 700px) {
            .bp-form-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .bp-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .bp-stat .value { font-size: 1.35rem; }
            .bp-table { display: block; overflow-x: auto; }
        }
    </style>
    @stack('styles')
    @yield('head')
</head>
<body>
<div class="page-layout">

    {{-- Header --}}
    <header class="app-header">
        <div class="app-header-inner">
            @php $bpLocale = app()->getLocale() === 'sw' ? 'sw' : 'en'; @endphp
            <button class="app-toggler" type="button" aria-label="{{ __('board_portal.toggle_menu') }}">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="app-header-start d-flex align-items-center">
                <div class="sx-sa-header-date">
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, F j, Y · g:i A') }}</span>
                </div>
            </div>

            <div class="app-header-end">
                <div class="px-lg-3 px-2 ps-0 d-flex align-items-center gap-2 flex-wrap justify-content-end">
                    <span class="bp-school-pill" title="{{ $bpSchoolName }}">
                        <i class="fa-solid fa-building-columns"></i> {{ $bpSchoolName }}
                    </span>
                    <div class="sx-lang-switch" role="group" aria-label="Language">
                        <button type="button" class="sx-lang-btn{{ $bpLocale === 'en' ? ' is-active' : '' }}" data-locale="en" title="English">
                            <img class="sx-lang-flag" src="https://flagcdn.com/w40/gb.png" alt="" width="18" height="12"> EN
                        </button>
                        <button type="button" class="sx-lang-btn{{ $bpLocale === 'sw' ? ' is-active' : '' }}" data-locale="sw" title="Kiswahili">
                            <img class="sx-lang-flag" src="https://flagcdn.com/w40/tz.png" alt="" width="18" height="12"> SW
                        </button>
                    </div>
                    <button type="button" class="sx-theme-toggle" aria-label="{{ __('board_portal.switch_dark') }}" title="{{ __('board_portal.dark_mode') }}">
                        <i class="fi fi-rr-moon sx-theme-icon-moon" aria-hidden="true"></i>
                        <i class="fi fi-rr-sun sx-theme-icon-sun" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="vr my-3"></div>

                <div class="dropdown text-end ms-sm-3 ms-2 ms-lg-4">
                    <a href="#" class="d-flex align-items-center py-2 text-decoration-none" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="{{ $memberName }}">
                        <div class="avatar avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold overflow-hidden">{{ $initials }}</div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end w-225px mt-1">
                        <li class="d-flex align-items-center p-2">
                            <div class="avatar avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold overflow-hidden">{{ $initials }}</div>
                            <div class="ms-2">
                                <div class="fw-bold text-dark sx-parent-id-name">{{ strtoupper($memberName) }}</div>
                                <small class="text-body d-block lh-sm sx-parent-id-role">{{ $positionName }}</small>
                            </div>
                        </li>
                        <li><div class="dropdown-divider my-1"></div></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger w-100 border-0 bg-transparent">
                                    <i class="fa-solid fa-right-from-bracket"></i> {{ __('board_portal.sign_out') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    {{-- Sidebar --}}
    <div class="sx-sidebar-backdrop" id="sxSidebarBackdrop" aria-hidden="true"></div>
    <aside class="app-menubar" id="appMenubar" aria-label="{{ __('board_portal.portal_nav') }}">
        <div class="app-navbar-brand">
            <a class="navbar-brand-logo sx-sa-brand-logo" href="{{ $bpHomeRoute }}" title="ShuleXpert">
                <img src="{{ $bpLogo }}" alt="ShuleXpert" onerror="this.onerror=null;this.src='{{ $bpLogoFallback }}';">
            </a>
        </div>

        <div class="sx-sa-sidebar-identity" aria-label="{{ __('board_portal.signed_in_as') }}">
            <div class="sx-sa-id-avatar" aria-hidden="true">{{ $initials }}</div>
            <div class="sx-sa-id-text">
                <p class="sx-sa-id-name" title="{{ $memberName }}">{{ $memberName }}</p>
                <p class="sx-sa-id-role">{{ $positionName }}</p>
            </div>
        </div>

        <nav class="app-navbar" data-simplebar>
            <ul class="menubar" id="boardMenubar">
                <li class="menu-heading"><span class="menu-label">{{ __('board_portal.portal_name') }}</span></li>
                @foreach(($menu ?? []) as $item)
                    <li class="menu-item">
                        <a class="menu-link {{ ($section ?? '') === $item['key'] ? 'active' : '' }}" href="{{ route($item['route']) }}">
                            <i class="fa-solid {{ $bpMapIcon($item['icon'] ?? '') }}"></i>
                            <span class="menu-label">{{ $item['label'] }}</span>
                            @if(!empty($item['badge']))
                                <span class="badge bg-danger rounded-pill">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
                <li class="menu-divider" aria-hidden="true"></li>
                <li class="menu-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="menu-link">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="menu-label">{{ __('board_portal.sign_out') }}</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </aside>

    {{-- Main content --}}
    <main class="app-wrapper">
        <div class="container sx-sa-content-wrap">
            <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
                <div class="clearfix">
                    <h1 class="app-page-title">{{ $title ?? __('board_portal.menu.dashboard') }}</h1>
                    @if(!empty($subtitle))
                        <span>{{ $subtitle }}</span>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="bp-flash ok">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bp-flash err">{{ session('error') }}</div>
            @endif

            @yield('content')

            <footer class="sx-sa-footer">
                &copy; {{ date('Y') }} {{ __('board_portal.footer', ['school' => $bpSchoolName]) }}
            </footer>
        </div>
    </main>
</div>

<script src="{{ asset('gxon/libs/global/global.min.js') }}"></script>
<script src="{{ asset('gxon/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('gxon/libs/node-waves/waves.min.js') }}"></script>
<script>
(function () {
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Waves !== 'undefined' && Waves.init) { Waves.init(); }

        var togglers = document.querySelectorAll('.app-toggler');
        var menubar = document.getElementById('appMenubar');
        var backdrop = document.getElementById('sxSidebarBackdrop');

        function isDesktopSidebar() { return window.innerWidth >= 1200; }

        function setMobileOpen(open) {
            if (!menubar) return;
            menubar.classList.toggle('open', open);
            togglers.forEach(function (t) { t.classList.toggle('active', open); });
            if (backdrop) backdrop.classList.toggle('show', open);
        }

        if (menubar && togglers.length) {
            togglers.forEach(function (toggler) {
                toggler.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (isDesktopSidebar()) {
                        var current = document.documentElement.getAttribute('data-app-sidebar') || 'full';
                        var collapsed = current === 'mini' || current === 'mini-hover';
                        var next = collapsed ? 'full' : 'mini';
                        document.documentElement.setAttribute('data-app-sidebar', next);
                        togglers.forEach(function (t) { t.classList.toggle('active', next === 'mini'); });
                    } else {
                        setMobileOpen(!menubar.classList.contains('open'));
                    }
                });
            });

            if (backdrop) {
                backdrop.addEventListener('click', function () { setMobileOpen(false); });
            }
            window.addEventListener('resize', function () {
                if (isDesktopSidebar()) setMobileOpen(false);
            });
            menubar.addEventListener('mouseenter', function () {
                if (!isDesktopSidebar()) return;
                if (document.documentElement.getAttribute('data-app-sidebar') === 'mini') {
                    document.documentElement.setAttribute('data-app-sidebar', 'mini-hover');
                }
            });
            menubar.addEventListener('mouseleave', function () {
                if (!isDesktopSidebar()) return;
                if (document.documentElement.getAttribute('data-app-sidebar') === 'mini-hover') {
                    document.documentElement.setAttribute('data-app-sidebar', 'mini');
                }
            });
            menubar.querySelectorAll('a.menu-link').forEach(function (a) {
                a.addEventListener('click', function () {
                    if (!isDesktopSidebar()) setMobileOpen(false);
                });
            });
        }
    });
})();
</script>

<script>
(function () {
    if (window.__sxThemeToggleBound) return;
    window.__sxThemeToggleBound = true;
    var labels = {
        switchDark: @json(__('board_portal.switch_dark')),
        switchLight: @json(__('board_portal.switch_light')),
        darkMode: @json(__('board_portal.dark_mode')),
        lightMode: @json(__('board_portal.light_mode'))
    };
    function applyToggleState(theme) {
        var isDark = theme === 'dark';
        document.querySelectorAll('.sx-theme-toggle').forEach(function (btn) {
            btn.classList.toggle('is-dark', isDark);
            btn.setAttribute('aria-label', isDark ? labels.switchLight : labels.switchDark);
            btn.setAttribute('title', isDark ? labels.lightMode : labels.darkMode);
        });
    }
    function setTheme(theme) {
        theme = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-sx-theme', theme);
        document.documentElement.setAttribute('data-bs-theme', theme);
        try { localStorage.setItem('sx-theme', theme); } catch (e) {}
        applyToggleState(theme);
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.sx-theme-toggle');
        if (!btn) return;
        e.preventDefault();
        setTheme((document.documentElement.getAttribute('data-sx-theme') || 'light') === 'dark' ? 'light' : 'dark');
    });
    var theme = 'light';
    try {
        var saved = localStorage.getItem('sx-theme');
        if (saved === 'dark' || saved === 'light') theme = saved;
    } catch (e) {}
    setTheme(theme);
})();
</script>
<script>
(function () {
    if (window.__sxBpLangBound) return;
    window.__sxBpLangBound = true;
    var csrf = document.querySelector('meta[name="csrf-token"]');
    var token = csrf ? csrf.getAttribute('content') : '';
    function setLocale(locale, btn) {
        var allBtns = document.querySelectorAll('.sx-lang-btn');
        allBtns.forEach(function (b) { b.disabled = true; });
        fetch(@json(route('change_language')), {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ locale: locale })
        })
        .then(function (r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(function (data) {
            if (data && data.success) {
                try { localStorage.setItem('sx-locale', locale); } catch (e) {}
                window.location.reload();
                return;
            }
            allBtns.forEach(function (b) { b.disabled = false; });
            alert((data && data.message) ? data.message : 'Language change failed');
        })
        .catch(function () {
            allBtns.forEach(function (b) { b.disabled = false; });
            alert('Language change failed');
        });
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.sx-lang-btn');
        if (!btn) return;
        e.preventDefault();
        e.stopPropagation();
        var locale = btn.getAttribute('data-locale');
        if (!locale || btn.classList.contains('is-active') || btn.disabled) return;
        setLocale(locale, btn);
    });
})();
</script>
@yield('scripts')
</body>
</html>
