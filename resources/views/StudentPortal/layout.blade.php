<!DOCTYPE html>
@php
    $studentName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));
    if ($studentName === '') {
        $studentName = 'Student';
    }
    $initials = strtoupper(mb_substr($student->first_name ?? 'S', 0, 1) . mb_substr($student->last_name ?? 'P', 0, 1));
    $defaultStudentImg = (($student->gender ?? '') === 'Female')
        ? asset('images/female.png')
        : asset('images/male.png');
    $studentPhoto = null;
    if (!empty($student->photo)) {
        $rawPhoto = ltrim(str_replace('\\', '/', (string) $student->photo), '/');
        if (preg_match('#^https?://#i', $rawPhoto)) {
            $studentPhoto = $rawPhoto;
        } elseif (str_starts_with($rawPhoto, 'userImages/')) {
            $studentPhoto = asset($rawPhoto);
        } else {
            $studentPhoto = asset('userImages/' . $rawPhoto);
        }
    }
    $spSchoolName = $school->school_name ?? 'School';
    $spClassLabel = $classLabel ?? '';
    $spPageTitle = trim($__env->yieldContent('title')) ?: 'Home';
    $spLogo = asset('images/shuleXpert.jpg');
    $spLogoFallback = asset('shule.png');
    if (!empty($school->school_logo)) {
        $logoRel = ltrim(str_replace('\\', '/', $school->school_logo), '/');
        foreach ([$logoRel, 'schoolLogos/' . basename($logoRel)] as $rel) {
            if (is_file(public_path($rel))) {
                $spLogo = asset($rel);
                break;
            }
        }
    }
    $routeName = request()->route()?->getName() ?? '';
    $spMenu = [
        ['key' => 'home', 'label' => 'Home', 'route' => 'student_portal.home', 'icon' => 'fa-house', 'active' => $routeName === 'student_portal.home'],
        ['key' => 'notes', 'label' => 'Notes', 'route' => 'student_portal.notes', 'icon' => 'fa-file-lines', 'active' => str_starts_with($routeName, 'student_portal.note')],
        ['key' => 'books', 'label' => 'Books', 'route' => 'student_portal.books', 'icon' => 'fa-book', 'active' => str_starts_with($routeName, 'student_portal.book')],
        ['key' => 'quizzes', 'label' => 'Quizzes', 'route' => 'student_portal.quizzes', 'icon' => 'fa-pen-to-square', 'active' => str_starts_with($routeName, 'student_portal.quiz')],
        ['key' => 'math', 'label' => 'Math Space', 'route' => 'student_portal.math', 'icon' => 'fa-calculator', 'active' => $routeName === 'student_portal.math'],
    ];
@endphp
<html lang="en" class="light-style" dir="ltr" data-theme="theme-default" data-app-sidebar="full">
<head>
    @include('includes.theme_init')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="theme-color" content="#940000">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $spPageTitle }} | {{ $spSchoolName }}</title>
    @include('includes.site_favicon')

    <link rel="stylesheet" href="{{ asset('gxon/libs/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/lucide/lucide.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/simplebar/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/libs/node-waves/waves.css') }}">
    <link rel="stylesheet" href="{{ asset('gxon/css/styles.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    {{-- FA4 after FA6 so page content icons (fa fa-*-o) keep working --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @if(is_file(public_path('css/student-portal.css')))
        <link rel="stylesheet" href="{{ asset('css/student-portal.css') }}?v={{ filemtime(public_path('css/student-portal.css')) }}">
    @endif
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        :root {
            --bs-font-sans-serif: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif;
            --bs-body-font-family: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif;
            --bs-primary: #940000 !important;
            --bs-primary-rgb: 148, 0, 0 !important;
            --bs-link-color: #940000 !important;
            --bs-link-hover-color: #7a0000 !important;
            --sp-brand: #940000;
            --sp-ink: #000000;
            --sp-muted: #4a4a4a;
            --sp-line: #f0e4e4;
            --sp-soft: #faf8f8;
        }
        html, body,
        .app-header, .app-menubar, .app-wrapper,
        .btn, .form-control, .dropdown-menu, .card, .menu-link {
            font-family: "Century Gothic", CenturyGothic, AppleGothic, "Segoe UI", sans-serif !important;
        }
        .btn-primary, .bg-primary, .badge.bg-primary {
            background-color: #940000 !important;
            border-color: #940000 !important;
            color: #fff !important;
        }
        .text-primary { color: #940000 !important; }
        .menu-heading .menu-label { color: #940000 !important; opacity: .9; }

        /* Neutralize old top-nav shell when GXON is active */
        body.sp-body {
            margin: 0;
            min-height: 100vh;
            background: transparent !important;
            color: #000;
        }
        body.sp-body::before { display: none !important; }
        .sp-shell { display: contents; }
        .sp-header { display: none !important; }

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
            white-space: nowrap;
        }
        .app-header .sp-school-pill {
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
        .app-header .sx-theme-toggle.is-dark {
            background: transparent !important;
            border: none !important;
        }

        @media (max-width: 991.98px) {
            .app-header .sx-sa-header-date { display: none; }
        }
        @media (max-width: 575.98px) {
            .app-header .sp-school-pill { display: none; }
        }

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
            overflow: hidden;
        }
        .sx-sa-id-avatar img,
        .app-header .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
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
            cursor: pointer;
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
            color: inherit !important;
        }
        .app-navbar .menubar > li.menu-item > .menu-link:hover,
        .app-navbar .menubar > li.menu-item > .menu-link.active {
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

        /* Content helpers shared by portal pages */
        .sp-flash {
            margin-bottom: 1rem;
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            border: 1px solid;
            border-left-width: 4px;
            border-radius: 0;
            color: #000;
        }
        .sp-flash.ok { background: #f3fbf5; border-color: #b7e0c0; border-left-color: #1a7a3a; }
        .sp-flash.err { background: #fff5f5; border-color: #f0c2c2; border-left-color: #940000; }

        .sp-main {
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100%;
        }
        .sp-main--home { padding: 0 !important; }
        .sp-page-head h1 {
            margin: 0 0 0.25rem;
            font-size: 1.35rem;
            font-weight: 800;
            color: #000;
        }
        .sp-page-head p { margin: 0 0 1rem; color: var(--sp-muted); font-size: 0.92rem; }

        .sp-home-welcome {
            background: #fff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
            padding: 1.15rem 1.25rem;
            margin-bottom: 1rem;
            color: #000;
        }
        .sp-home-welcome .sp-kicker {
            display: inline-block;
            color: #940000;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
            opacity: 1;
        }
        .sp-home-welcome h2 {
            margin: 0 0 0.4rem;
            font-size: 1.35rem;
            font-weight: 800;
            color: #000;
        }
        .sp-home-welcome .sp-lead {
            margin: 0 0 0.85rem;
            color: var(--sp-muted);
            font-size: 0.95rem;
            max-width: none;
            opacity: 1;
        }
        .sp-home-welcome .sp-meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            font-size: 0.85rem;
            color: #000;
            opacity: 1;
        }
        .sp-home-welcome .sp-meta-row span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            background: #fff8f8;
            border: 1px solid #f0dada;
        }
        .sp-home-welcome .sp-meta-row strong { color: #940000; font-weight: 800; }
        .sp-home-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .sp-home-avatar {
            width: 72px;
            height: 72px;
            flex-shrink: 0;
            border-radius: 8px;
            overflow: hidden;
            background: #940000;
            color: #fff;
            font-weight: 800;
            font-size: 1.35rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #f0dada;
        }
        .sp-home-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .sp-home-profile-text { min-width: 0; flex: 1; }
        .sp-home-profile-text .sp-kicker { margin-bottom: 0.35rem; }
        .sp-home-profile-text h2 { margin-bottom: 0.3rem; }

        .sp-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 1rem;
        }
        .sp-stat {
            background: #fff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
            padding: 1rem 1.1rem;
            color: #000;
        }
        .sp-stat .label {
            font-size: 0.68rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #000;
        }
        .sp-stat .value {
            font-size: 1.65rem;
            font-weight: 800;
            color: #940000;
            margin-top: 4px;
            letter-spacing: -0.03em;
        }

        .sp-destinations {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            max-width: none;
            margin: 0;
            padding: 0;
            animation: none;
        }
        .sp-dest {
            min-height: 180px;
            padding: 1.15rem 1.2rem;
            background: #fff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
            border-radius: 0;
            backdrop-filter: none;
            color: #000;
            box-shadow: none;
        }
        .sp-dest::before { display: none; }
        .sp-dest:hover {
            transform: translateY(-3px);
            border-color: #e8c8c8;
            box-shadow: 0 10px 22px rgba(148, 0, 0, 0.08);
            color: #000;
            text-decoration: none;
        }
        .sp-dest-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff5f5;
            border: 1px solid #f0dada;
            color: #940000;
            margin-bottom: 0.85rem;
            font-size: 1.15rem;
        }
        .sp-dest h2 {
            margin: 0 0 0.4rem;
            font-size: 1.05rem;
            font-weight: 800;
            color: #000;
        }
        .sp-dest p {
            margin: 0;
            flex: 1;
            color: var(--sp-muted);
            font-size: 0.9rem;
        }
        .sp-dest-foot {
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.82rem;
            font-weight: 700;
            color: #940000;
        }
        .sp-count {
            min-width: 1.75rem;
            height: 1.75rem;
            padding: 0 0.4rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #940000;
            color: #fff;
            font-weight: 800;
        }

        .sp-list-item {
            border-top: 0;
            border-left: 0;
            border-right: 0;
            border-bottom: 1px solid #f0e4e4;
            border-radius: 0;
            background: #fff;
        }
        .sp-list {
            background: #fff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
        }
        .sp-empty {
            background: #fff;
            border: 1px solid #f0e4e4;
            border-top: 4px solid #940000;
            color: var(--sp-muted);
        }

        @media (max-width: 991.98px) {
            .sp-stats,
            .sp-destinations { grid-template-columns: 1fr; }
        }
        @media (min-width: 700px) and (max-width: 991.98px) {
            .sp-stats,
            .sp-destinations { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 699.98px) {
            .sp-stats { grid-template-columns: 1fr; }
            .sp-destinations { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
    @yield('head')
</head>
<body class="sp-body">
<div class="page-layout">

    <header class="app-header">
        <div class="app-header-inner">
            <button class="app-toggler" type="button" aria-label="Toggle menu">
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
                    <span class="sp-school-pill" title="{{ $spSchoolName }}">
                        <i class="fa-solid fa-school"></i> {{ $spSchoolName }}
                    </span>
                    <button type="button" class="sx-theme-toggle" aria-label="Switch to dark mode" title="Dark mode">
                        <i class="fi fi-rr-moon sx-theme-icon-moon" aria-hidden="true"></i>
                        <i class="fi fi-rr-sun sx-theme-icon-sun" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="vr my-3"></div>

                <div class="dropdown text-end ms-sm-3 ms-2 ms-lg-4">
                    <a href="#" class="d-flex align-items-center py-2 text-decoration-none" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="{{ $studentName }}">
                        <div class="avatar avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold overflow-hidden">
                            @if($studentPhoto)
                                <img src="{{ $studentPhoto }}" alt="{{ $studentName }}" onerror="this.onerror=null;this.src='{{ $defaultStudentImg }}';">
                            @else
                                {{ $initials }}
                            @endif
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end w-225px mt-1">
                        <li class="d-flex align-items-center p-2">
                            <div class="avatar avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold overflow-hidden">
                                @if($studentPhoto)
                                    <img src="{{ $studentPhoto }}" alt="{{ $studentName }}" onerror="this.onerror=null;this.src='{{ $defaultStudentImg }}';">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>
                            <div class="ms-2">
                                <div class="fw-bold text-dark sx-parent-id-name">{{ strtoupper($studentName) }}</div>
                                <small class="text-body d-block lh-sm sx-parent-id-role">{{ $spClassLabel !== '' ? $spClassLabel : 'Student' }}</small>
                            </div>
                        </li>
                        <li><div class="dropdown-divider my-1"></div></li>
                        <li>
                            <a href="{{ route('student_portal.logout') }}" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                <i class="fa-solid fa-right-from-bracket"></i> Sign out
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <div class="sx-sidebar-backdrop" id="sxSidebarBackdrop" aria-hidden="true"></div>
    <aside class="app-menubar" id="appMenubar" aria-label="Student portal navigation">
        <div class="app-navbar-brand">
            <a class="navbar-brand-logo sx-sa-brand-logo" href="{{ route('student_portal.home') }}" title="{{ $spSchoolName }}">
                <img src="{{ $spLogo }}" alt="{{ $spSchoolName }}" onerror="this.onerror=null;this.src='{{ $spLogoFallback }}';">
            </a>
        </div>

        <div class="sx-sa-sidebar-identity" aria-label="Signed in as">
            <div class="sx-sa-id-avatar" aria-hidden="true">
                @if($studentPhoto)
                    <img src="{{ $studentPhoto }}" alt="{{ $studentName }}" onerror="this.onerror=null;this.src='{{ $defaultStudentImg }}';">
                @else
                    {{ $initials }}
                @endif
            </div>
            <div class="sx-sa-id-text">
                <p class="sx-sa-id-name" title="{{ $studentName }}">{{ $studentName }}</p>
                <p class="sx-sa-id-role">{{ $spClassLabel !== '' ? $spClassLabel : 'Student' }}</p>
            </div>
        </div>

        <nav class="app-navbar" data-simplebar>
            <ul class="menubar">
                <li class="menu-heading"><span class="menu-label">Student Portal</span></li>
                @foreach($spMenu as $item)
                    <li class="menu-item">
                        <a class="menu-link {{ !empty($item['active']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                            <i class="fa-solid {{ $item['icon'] }}"></i>
                            <span class="menu-label">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
                <li class="menu-divider" aria-hidden="true"></li>
                <li class="menu-item">
                    <a class="menu-link" href="{{ route('student_portal.logout') }}">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="menu-label">Sign out</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <main class="app-wrapper">
        <div class="container sx-sa-content-wrap">
            <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
                <div class="clearfix">
                    <h1 class="app-page-title">{{ $spPageTitle }}</h1>
                    @hasSection('subtitle')
                        <span>@yield('subtitle')</span>
                    @else
                        <span>{{ $spSchoolName }}@if($spClassLabel !== '') · {{ $spClassLabel }}@endif</span>
                    @endif
                </div>
            </div>

            @if(session('success'))<div class="sp-flash ok">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="sp-flash err">{{ session('error') }}</div>@endif

            <div class="@yield('main_class', 'sp-main')">
                @yield('content')
            </div>

            <footer class="sx-sa-footer">
                &copy; {{ date('Y') }} ShuleXpert &mdash; {{ $spSchoolName }} Student Portal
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
