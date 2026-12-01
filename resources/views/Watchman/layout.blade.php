<!DOCTYPE html>
@php
    $wmName = $watchmanName ?? Session::get('watchman_name', 'Watchman');
    $wmSchoolName = $school->school_name ?? 'School';
    $wmPageTitle = trim($__env->yieldContent('title')) ?: 'Wageni wa Shule';
    $initials = collect(preg_split('/\s+/', trim($wmName)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = 'WM';
    }
    $wmLogo = asset('images/shuleXpert.jpg');
    $wmLogoFallback = asset('shule.png');
    if (!empty($school?->school_logo)) {
        $logoRel = ltrim(str_replace('\\', '/', $school->school_logo), '/');
        foreach ([$logoRel, 'schoolLogos/' . basename($logoRel)] as $rel) {
            if (is_file(public_path($rel))) {
                $wmLogo = asset($rel);
                break;
            }
        }
    }
@endphp
<html lang="sw" class="light-style" dir="ltr" data-theme="theme-default" data-app-sidebar="hidden">
<head>
    @include('includes.theme_init')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="theme-color" content="#940000">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $wmPageTitle }} | {{ $wmSchoolName }}</title>
    @include('includes.site_favicon')

    <link rel="stylesheet" href="{{ asset('gxon/libs/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/lucide/lucide.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/node-waves/waves.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        :root {
            --bs-font-sans-serif: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif;
            --bs-body-font-family: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif;
            --bs-primary: #940000 !important;
            --bs-primary-rgb: 148, 0, 0 !important;
            --wm-red: #940000;
            --wm-ink: #000;
            --wm-muted: #4a4a4a;
            --wm-line: #f0e4e4;
            --app-sidebar-width: 0px !important;
        }
        html, body, .app-header, .btn, .form-control, .dropdown-menu {
            font-family: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif !important;
        }

        /* No sidebar — full width content */
        .app-menubar,
        .sx-sidebar-backdrop,
        .app-toggler { display: none !important; }
        .page-layout,
        .app-wrapper {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .app-wrapper {
            padding-top: calc(var(--app-header-height, 70px) + 12px) !important;
        }
        .wm-shell {
            width: 100%;
            max-width: 100%;
            padding: 0 18px 28px;
        }
        @media (min-width: 1400px) {
            .wm-shell { padding-left: 28px; padding-right: 28px; }
        }

        .app-header {
            --app-header-bg: #940000;
            background-color: #940000 !important;
            border-bottom: none !important;
            color: #fff;
            left: 0 !important;
            width: 100% !important;
        }
        .app-header .wm-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            text-decoration: none;
            color: #fff !important;
        }
        .app-header .wm-brand img {
            height: 36px;
            width: auto;
            max-width: 120px;
            object-fit: contain;
            background: #fff;
            padding: 3px 6px;
        }
        .app-header .wm-brand-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.15;
        }
        .app-header .wm-brand-title {
            font-size: 0.95rem;
            font-weight: 800;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 220px;
        }
        .app-header .wm-brand-tag {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            opacity: 0.9;
        }
        .app-header .sx-sa-header-date {
            display: inline-flex;
            align-items: center;
            color: #fff !important;
            font-weight: 600;
            font-size: 0.88rem;
            white-space: nowrap;
        }
        .app-header .wm-school-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 240px;
            padding: 6px 12px;
            border: 1px solid rgba(255,255,255,.35);
            background: rgba(255,255,255,.12);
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
        .app-header .vr { background-color: rgba(255,255,255,.35) !important; opacity: 1; }
        .app-header .avatar.bg-primary {
            background: rgba(255,255,255,.2) !important;
            color: #fff !important;
        }
        .app-header .dropdown-menu { background: #fff; color: #000; }
        .app-header .dropdown-menu .fw-bold,
        .app-header .dropdown-menu .text-dark,
        .app-header .dropdown-menu .text-body,
        .app-header .dropdown-menu a { color: inherit !important; }
        .app-header .dropdown-menu .sx-parent-id-name,
        .app-header .dropdown-menu .sx-parent-id-role { color: #000 !important; }
        .app-header .dropdown-menu .text-danger { color: #dc3545 !important; }
        .app-header .dropdown-menu .avatar.bg-primary { background: #940000 !important; color: #fff !important; }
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
        }
        .app-header .sx-theme-toggle:hover,
        .app-header .sx-theme-toggle:focus,
        .app-header .sx-theme-toggle:active {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            opacity: 0.85;
        }
        .app-header .sx-theme-toggle .sx-theme-icon-sun { display: none !important; }
        .app-header .sx-theme-toggle.is-dark .sx-theme-icon-moon { display: none !important; }
        .app-header .sx-theme-toggle.is-dark .sx-theme-icon-sun { display: inline-flex !important; }
        .app-header .sx-theme-toggle.is-dark {
            background: transparent !important;
            border: none !important;
        }
        .app-header .wm-logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border: 1px solid rgba(255,255,255,.4);
            background: rgba(255,255,255,.12);
            color: #fff !important;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
        }
        .app-header .wm-logout-btn:hover { background: rgba(255,255,255,.22); color: #fff !important; }

        @media (max-width: 991.98px) {
            .app-header .sx-sa-header-date { display: none; }
            .app-header .wm-brand-copy { display: none; }
        }
        @media (max-width: 575.98px) {
            .app-header .wm-school-pill { display: none; }
        }

        html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .app-wrapper,
        html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .app-page-head,
        html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .app-page-title { color: #000 !important; }
        .app-page-head .app-page-title { font-weight: 800; }
        .sx-sa-footer {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid rgba(148,0,0,.12);
            font-size: 12px;
            color: #777;
            text-align: center;
        }

        .wm-flash {
            margin-bottom: 1rem;
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            border: 1px solid;
            border-left-width: 4px;
            color: #000;
        }
        .wm-flash.ok { background: #f3fbf5; border-color: #b7e0c0; border-left-color: #1a7a3a; }
        .wm-flash.err { background: #fff5f5; border-color: #f0c2c2; border-left-color: #940000; }

        .wm-panel {
            background: #fff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
            margin-bottom: 1rem;
            color: #000;
        }
        .wm-panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.95rem 1.15rem;
            border-bottom: 1px solid #f0e4e4;
            background: #fff8f8;
        }
        .wm-panel-head h2 {
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
            color: #940000;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .wm-panel-body { padding: 1.1rem 1.15rem; }
        .wm-muted { color: var(--wm-muted); font-size: 0.9rem; }
        .wm-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 0;
            background: #940000;
            color: #fff !important;
            padding: 0.55rem 1rem;
            font-size: 0.85rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
        }
        .wm-btn:hover { background: #7a0000; color: #fff !important; }
        .wm-btn-outline {
            background: #fff;
            color: #940000 !important;
            border: 1px solid #940000;
        }
        .wm-btn-outline:hover { background: #fff5f5; }
        .wm-btn-sm { padding: 0.35rem 0.65rem; font-size: 0.78rem; }
        .wm-btn-warn { background: #c47a00; }
        .wm-btn-warn:hover { background: #a36500; }
        .wm-btn-danger { background: #8b0000; }

        .wm-table-wrap { overflow-x: auto; }
        .wm-table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
            font-size: 0.9rem;
            color: #000;
            table-layout: fixed;
        }
        .wm-table th, .wm-table td {
            border-bottom: 1px solid #f0e4e4;
            padding: 0.7rem 0.5rem;
            vertical-align: top;
            text-align: left;
        }
        .wm-table th {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            background: #faf8f8;
            border-bottom: 2px solid #940000;
            white-space: nowrap;
        }
        .wm-table th:nth-child(1),
        .wm-table td:nth-child(1) { width: 9%; }
        .wm-table th:nth-child(2),
        .wm-table td:nth-child(2) { width: 14%; }
        .wm-table th:nth-child(3),
        .wm-table td:nth-child(3) { width: 13%; }
        .wm-table th:nth-child(4),
        .wm-table td:nth-child(4) { width: 12%; }
        .wm-table th:nth-child(5),
        .wm-table td:nth-child(5) { width: 13%; }
        .wm-table th:nth-child(6),
        .wm-table td:nth-child(6) { width: 11%; }
        .wm-table th:nth-child(7),
        .wm-table td:nth-child(7) { width: 10%; }
        .wm-table th:nth-child(8),
        .wm-table td:nth-child(8) { width: 12%; }
        .wm-table th:nth-child(9),
        .wm-table td:nth-child(9) { width: 6%; }
        .wm-table .form-control {
            border-radius: 0 !important;
            border-color: #e8d5d5;
            min-height: 42px;
            font-size: 0.92rem;
            color: #000;
            width: 100%;
        }
        .wm-table .form-control:focus {
            border-color: #940000;
            box-shadow: 0 0 0 2px rgba(148,0,0,.12);
        }
        .signature-box {
            border: 1px dashed rgba(148,0,0,.4);
            height: 78px;
            width: 100%;
            min-width: 140px;
            background: #fff;
            touch-action: none;
            user-select: none;
            cursor: crosshair;
        }
        .form-loading {
            display: none;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border: 1px solid rgba(148,0,0,.25);
            border-left: 4px solid #940000;
            background: rgba(148,0,0,.05);
            margin-bottom: 12px;
            color: #000;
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
            animation: wmProgress 1.1s linear infinite;
        }
        @keyframes wmProgress {
            0% { left: -40%; }
            100% { left: 100%; }
        }
        .visitor-suggest-wrap { position: relative; }
        .visitor-suggest-list {
            position: absolute;
            left: 0; right: 0; top: 100%;
            z-index: 40;
            background: #fff;
            border: 1px solid #e5dcdc;
            max-height: 220px;
            overflow-y: auto;
            display: none;
            box-shadow: 0 8px 20px rgba(80,0,0,.08);
        }
        .visitor-suggest-list.show { display: block; }
        .visitor-suggest-item {
            display: block;
            width: 100%;
            text-align: left;
            border: 0;
            background: #fff;
            padding: 8px 10px;
            cursor: pointer;
            font-size: 0.85rem;
            color: #000;
        }
        .visitor-suggest-item:hover,
        .visitor-suggest-item:focus { background: #fff5f5; color: #940000; }
        .visitor-suggest-item small { display: block; color: #777; font-size: 0.75rem; }
        .wm-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            align-items: center;
            justify-content: space-between;
            margin-top: 1rem;
        }
        .wm-badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 0.72rem;
            font-weight: 700;
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }

        /* ========== Dark mode ========== */
        html[data-sx-theme="dark"],
        html[data-bs-theme="dark"] {
            --bs-primary: #c43a3a !important;
            --bs-primary-rgb: 196, 58, 58 !important;
            --wm-muted: #c9b4b8;
            --wm-line: #3a2a2e;
            color-scheme: dark;
        }
        html[data-sx-theme="dark"] body,
        html[data-bs-theme="dark"] body {
            background: #140e10 !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .page-layout,
        html[data-bs-theme="dark"] .page-layout,
        html[data-sx-theme="dark"] .app-wrapper,
        html[data-bs-theme="dark"] .app-wrapper {
            background: #140e10 !important;
        }
        html[data-sx-theme="dark"] .app-page-title,
        html[data-bs-theme="dark"] .app-page-title,
        html[data-sx-theme="dark"] .app-page-head,
        html[data-bs-theme="dark"] .app-page-head,
        html[data-sx-theme="dark"] .app-page-head span,
        html[data-bs-theme="dark"] .app-page-head span {
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .sx-sa-footer,
        html[data-bs-theme="dark"] .sx-sa-footer {
            border-top-color: rgba(255, 180, 180, 0.16);
            color: #c9b4b8;
        }

        html[data-sx-theme="dark"] .wm-panel,
        html[data-bs-theme="dark"] .wm-panel {
            background: #1f1517 !important;
            border-color: #3a2a2e !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .wm-panel-head,
        html[data-bs-theme="dark"] .wm-panel-head {
            background: #2a1d20 !important;
            border-bottom-color: #3a2a2e !important;
        }
        html[data-sx-theme="dark"] .wm-panel-head h2,
        html[data-bs-theme="dark"] .wm-panel-head h2 {
            color: #ff8a8a !important;
        }
        html[data-sx-theme="dark"] .wm-muted,
        html[data-bs-theme="dark"] .wm-muted {
            color: #c9b4b8 !important;
        }

        html[data-sx-theme="dark"] .wm-flash,
        html[data-bs-theme="dark"] .wm-flash {
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .wm-flash.ok,
        html[data-bs-theme="dark"] .wm-flash.ok {
            background: #14261a !important;
            border-color: #1a5c2e !important;
            border-left-color: #3ecf6a !important;
        }
        html[data-sx-theme="dark"] .wm-flash.err,
        html[data-bs-theme="dark"] .wm-flash.err {
            background: #2a1216 !important;
            border-color: #5c2028 !important;
            border-left-color: #ff6b6b !important;
        }

        html[data-sx-theme="dark"] .wm-table,
        html[data-bs-theme="dark"] .wm-table {
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .wm-table th,
        html[data-bs-theme="dark"] .wm-table th {
            background: #2a1d20 !important;
            color: #f1e6e8 !important;
            border-bottom-color: #c43a3a !important;
        }
        html[data-sx-theme="dark"] .wm-table th,
        html[data-sx-theme="dark"] .wm-table td,
        html[data-bs-theme="dark"] .wm-table th,
        html[data-bs-theme="dark"] .wm-table td {
            border-bottom-color: #3a2a2e !important;
        }
        html[data-sx-theme="dark"] .wm-table tbody tr:hover td,
        html[data-bs-theme="dark"] .wm-table tbody tr:hover td {
            background: #2a1d20 !important;
        }

        html[data-sx-theme="dark"] .wm-table .form-control,
        html[data-bs-theme="dark"] .wm-table .form-control,
        html[data-sx-theme="dark"] .form-control,
        html[data-bs-theme="dark"] .form-control {
            background: #2a1d20 !important;
            border-color: #4a3a3e !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .wm-table .form-control:focus,
        html[data-bs-theme="dark"] .wm-table .form-control:focus,
        html[data-sx-theme="dark"] .form-control:focus,
        html[data-bs-theme="dark"] .form-control:focus {
            border-color: #c43a3a !important;
            box-shadow: 0 0 0 2px rgba(196, 58, 58, 0.25) !important;
        }
        html[data-sx-theme="dark"] .wm-table .form-control::placeholder,
        html[data-bs-theme="dark"] .wm-table .form-control::placeholder {
            color: #9a858a !important;
        }
        html[data-sx-theme="dark"] .wm-table .form-control[readonly],
        html[data-bs-theme="dark"] .wm-table .form-control[readonly] {
            background: #24191b !important;
            color: #d8c8cb !important;
        }

        html[data-sx-theme="dark"] .signature-box,
        html[data-bs-theme="dark"] .signature-box {
            background: #2a1d20 !important;
            border-color: rgba(196, 58, 58, 0.55) !important;
        }
        html[data-sx-theme="dark"] .form-loading,
        html[data-bs-theme="dark"] .form-loading {
            background: rgba(196, 58, 58, 0.12) !important;
            border-color: #5c2028 !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .form-progress,
        html[data-bs-theme="dark"] .form-progress {
            background: #3a2a2e !important;
        }

        html[data-sx-theme="dark"] .visitor-suggest-list,
        html[data-bs-theme="dark"] .visitor-suggest-list {
            background: #1f1517 !important;
            border-color: #4a3a3e !important;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45) !important;
        }
        html[data-sx-theme="dark"] .visitor-suggest-item,
        html[data-bs-theme="dark"] .visitor-suggest-item {
            background: #1f1517 !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .visitor-suggest-item:hover,
        html[data-sx-theme="dark"] .visitor-suggest-item:focus,
        html[data-bs-theme="dark"] .visitor-suggest-item:hover,
        html[data-bs-theme="dark"] .visitor-suggest-item:focus {
            background: #2a1d20 !important;
            color: #ff8a8a !important;
        }
        html[data-sx-theme="dark"] .visitor-suggest-item small,
        html[data-bs-theme="dark"] .visitor-suggest-item small {
            color: #c9b4b8 !important;
        }

        html[data-sx-theme="dark"] .wm-btn-outline,
        html[data-bs-theme="dark"] .wm-btn-outline {
            background: transparent !important;
            color: #ff8a8a !important;
            border-color: #c43a3a !important;
        }
        html[data-sx-theme="dark"] .wm-btn-outline:hover,
        html[data-bs-theme="dark"] .wm-btn-outline:hover {
            background: rgba(196, 58, 58, 0.18) !important;
        }
        html[data-sx-theme="dark"] .wm-badge,
        html[data-bs-theme="dark"] .wm-badge {
            background: #2a1d20 !important;
            color: #f1e6e8 !important;
            border-color: #4a3a3e !important;
        }

        html[data-sx-theme="dark"] .app-header .sx-theme-toggle.is-dark,
        html[data-bs-theme="dark"] .app-header .sx-theme-toggle.is-dark {
            background: transparent !important;
            border: none !important;
        }
        html[data-sx-theme="dark"] .swal2-popup,
        html[data-bs-theme="dark"] .swal2-popup {
            background: #1f1517 !important;
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .swal2-title,
        html[data-bs-theme="dark"] .swal2-title,
        html[data-sx-theme="dark"] .swal2-html-container,
        html[data-bs-theme="dark"] .swal2-html-container {
            color: #f1e6e8 !important;
        }
        html[data-sx-theme="dark"] .swal2-input,
        html[data-bs-theme="dark"] .swal2-input {
            background: #2a1d20 !important;
            border-color: #4a3a3e !important;
            color: #f1e6e8 !important;
        }
    </style>
    @stack('styles')
    @yield('head')
</head>
<body>
<div class="page-layout">
    <header class="app-header">
        <div class="app-header-inner">
            <div class="app-header-start d-flex align-items-center gap-3">
                <a href="{{ route('watchman.visitors') }}" class="wm-brand" title="{{ $wmSchoolName }}">
                    <img src="{{ $wmLogo }}" alt="{{ $wmSchoolName }}" onerror="this.onerror=null;this.src='{{ $wmLogoFallback }}';">
                    <span class="wm-brand-copy">
                        <span class="wm-brand-title">{{ $wmSchoolName }}</span>
                        <span class="wm-brand-tag">Watchman Portal</span>
                    </span>
                </a>
                <div class="sx-sa-header-date d-none d-xl-inline-flex">
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, F j, Y · g:i A') }}</span>
                </div>
            </div>

            <div class="app-header-end">
                <div class="px-lg-3 px-2 ps-0 d-flex align-items-center gap-2 flex-wrap justify-content-end">
                    <span class="wm-school-pill" title="{{ $wmName }}">
                        <i class="fa-solid fa-user-shield"></i> {{ $wmName }}
                    </span>
                    <button type="button" class="sx-theme-toggle" aria-label="Switch to dark mode" title="Dark mode">
                        <i class="fi fi-rr-moon sx-theme-icon-moon" aria-hidden="true"></i>
                        <i class="fi fi-rr-sun sx-theme-icon-sun" aria-hidden="true"></i>
                    </button>
                    <a href="{{ route('logout') }}" class="wm-logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i> Toka
                    </a>
                </div>
                <div class="vr my-3 d-none d-md-block"></div>
                <div class="dropdown text-end ms-sm-2">
                    <a href="#" class="d-flex align-items-center py-2 text-decoration-none" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="{{ $wmName }}">
                        <div class="avatar avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold overflow-hidden">{{ $initials }}</div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end w-225px mt-1">
                        <li class="d-flex align-items-center p-2">
                            <div class="avatar avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold overflow-hidden">{{ $initials }}</div>
                            <div class="ms-2">
                                <div class="fw-bold text-dark sx-parent-id-name">{{ strtoupper($wmName) }}</div>
                                <small class="text-body d-block lh-sm sx-parent-id-role">Watchman</small>
                            </div>
                        </li>
                        <li><div class="dropdown-divider my-1"></div></li>
                        <li>
                            <a href="{{ route('logout') }}" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                <i class="fa-solid fa-right-from-bracket"></i> Toka
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <main class="app-wrapper">
        <div class="wm-shell">
            <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
                <div class="clearfix">
                    <h1 class="app-page-title">{{ $wmPageTitle }}</h1>
                    <span>{{ $wmSchoolName }} · Usajili wa wageni wa leo</span>
                </div>
            </div>

            @if(session('success'))<div class="wm-flash ok">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="wm-flash err">{{ session('error') }}</div>@endif

            @yield('content')

            <footer class="sx-sa-footer">
                &copy; {{ date('Y') }} ShuleXpert &mdash; {{ $wmSchoolName }} Watchman Portal
            </footer>
        </div>
    </main>
</div>

<script src="{{ asset('gxon/libs/global/global.min.js') }}"></script>
<script src="{{ asset('gxon/libs/node-waves/waves.min.js') }}"></script>
<script>
(function () {
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Waves !== 'undefined' && Waves.init) { Waves.init(); }
    });
})();
</script>
<script>
(function () {
    if (window.__sxThemeToggleBound) return;
    window.__sxThemeToggleBound = true;
    function applyToggleState(theme) {
        var isDark = theme === 'dark';
        document.querySelectorAll('.sx-theme-toggle').forEach(function (btn) {
            btn.classList.toggle('is-dark', isDark);
            btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
            btn.setAttribute('title', isDark ? 'Light mode' : 'Dark mode');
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
@yield('scripts')
</body>
</html>
