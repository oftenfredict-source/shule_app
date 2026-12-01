@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : (Session::get('user_type') === 'Staff' ? 'layouts.admin_corp' : 'layouts.teacher_corp'))
@section('title', 'Library - ShuleXpert')
@section('page_title', 'Library')
@section('page_breadcrumb', 'Academic Management')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    /* ===== Library - premium shell (Century Gothic, black text, #940000 accents) ===== */
    .sx-lib-page,
    .sx-lib-page .card,
    .sx-lib-page .btn,
    .sx-lib-page .form-control,
    .sx-lib-page .form-select,
    .sx-lib-page .table,
    .sx-lib-page .modal-content {
        font-family: "Century Gothic", CenturyGothic, AppleGothic, sans-serif !important;
    }
    .sx-lib-page,
    .sx-lib-page .section-title,
    .sx-lib-page .form-label,
    .sx-lib-page .card-body,
    .sx-lib-page .table,
    .sx-lib-page .table th,
    .sx-lib-page .table td,
    .sx-lib-page small,
    .sx-lib-page .text-muted,
    .sx-lib-page p,
    .sx-lib-page label,
    .sx-lib-page strong {
        color: #000 !important;
    }
    .sx-lib-page .card {
        border-top: 4px solid #940000;
        border-radius: 0 !important;
    }
    .sx-lib-page .btn,
    .sx-lib-page .form-control,
    .sx-lib-page .form-select,
    .sx-lib-page .modal-content {
        border-radius: 0 !important;
    }

    /* Global Typography & Corporate Theme */
    .sx-lib-page, .sx-lib-page h1, .sx-lib-page h2, .sx-lib-page h3, .sx-lib-page h4, .sx-lib-page h5, .sx-lib-page h6, .sx-lib-page p, .sx-lib-page span, .sx-lib-page table, .sx-lib-page button, .sx-lib-page input, .sx-lib-page select, .sx-lib-page textarea, .sx-lib-page .list-group-item {
        font-family: 'Century Gothic', CenturyGothic, AppleGothic, sans-serif !important;
    }

    :root {
        --primary-custom: #940000;
        --secondary-custom: #FFF5F5;
        --accent-soft: #FFF5F5;
        --header-gradient: linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%);
    }

    .bg-primary-custom { background: #940000 !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom { background: #940000; color: #fff; border: none; border-radius: 0; font-weight: 700; }

    .btn-primary-custom:hover { background: #7a0000; color: #fff; }

    .sx-lib-toolbar,
    .sx-lib-panel,
    .sx-lib-summary {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        margin-bottom: 1.25rem;
    }
    .sx-lib-toolbar { padding: 1rem 1.15rem; }
    .sx-lib-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-lib-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-lib-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-lib-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-lib-toolbar .btn {
        font-weight: 700; font-size: 0.84rem; min-height: 38px; border-radius: 0 !important;
    }
    .sx-lib-toolbar .btn-outline-dark {
        border-color: #ddd; color: #000 !important; background: #fff;
    }
    .sx-lib-toolbar .btn-outline-dark:hover {
        border-color: #940000; color: #940000 !important; background: #fff5f5;
    }
    .sx-lib-more { position: relative; }
    .sx-lib-more-toggle {
        width: 38px; height: 38px; border: 1px solid #ddd; background: #fff; color: #000;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; border-radius: 0; padding: 0;
    }
    .sx-lib-more-toggle:hover,
    .sx-lib-more.show .sx-lib-more-toggle {
        border-color: #940000; color: #940000; background: #fff5f5;
    }
    .sx-lib-more-menu {
        display: none; position: absolute; right: 0; top: calc(100% + 4px);
        min-width: 220px; background: #fff; border: 1px solid #dee2e6;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 1060; padding: 4px 0;
    }
    .sx-lib-more.show .sx-lib-more-menu { display: block; }
    .sx-lib-more-menu .dropdown-item {
        display: flex; align-items: center; gap: 10px; width: 100%;
        padding: 10px 14px; border: 0; background: transparent;
        color: #000 !important; text-align: left; font-weight: 600;
        font-size: 0.88rem; cursor: pointer; text-decoration: none;
    }
    .sx-lib-more-menu .dropdown-item:hover { background: #f5f5f5; color: #940000 !important; }
    .sx-lib-more-menu .dropdown-item i { color: #940000 !important; width: 16px; text-align: center; }

    .sx-lib-summary {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 0;
    }
    .sx-lib-summary-item {
        padding: 0.85rem 1rem;
        border-right: 1px solid #f0e4e4;
        min-width: 0;
    }
    .sx-lib-summary-item:last-child { border-right: 0; }
    .sx-lib-summary-item .lbl {
        display: block; font-size: 0.72rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.04em; color: #000 !important;
        margin-bottom: 0.25rem;
    }
    .sx-lib-summary-item .val {
        display: block; font-size: 1.05rem; font-weight: 800; color: #000 !important;
    }
    .sx-lib-summary-item .val.is-accent { color: #940000 !important; }
    @media (max-width: 991.98px) {
        .sx-lib-summary { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .sx-lib-summary-item:nth-child(3n) { border-right: 0; }
        .sx-lib-summary-item { border-bottom: 1px solid #f0e4e4; }
    }

    .sx-lib-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-lib-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-lib-panel .card-body { padding: 1rem 1.15rem; }
    .sx-lib-legend {
        display: flex; flex-wrap: wrap; gap: 0.65rem 1rem;
        padding: 0.65rem 1.15rem; border-bottom: 1px solid #f0e4e4;
        font-size: 0.75rem; font-weight: 700; color: #000 !important;
    }
    .sx-lib-legend span { display: inline-flex; align-items: center; gap: 0.35rem; }
    .sx-lib-dot {
        width: 8px; height: 8px; border-radius: 50%; display: inline-block; flex-shrink: 0;
    }

    .sx-lib-modal { z-index: 1080 !important; }
    .sx-lib-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem);
        margin: 0.75rem auto;
        display: flex;
        align-items: flex-start;
    }
    .sx-lib-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-lib-modal .modal-content > form {
        display: flex !important; flex-direction: column;
        flex: 1 1 auto; min-height: 0; overflow: hidden;
    }
    .sx-lib-modal .modal-header {
        background: #fff !important; border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-lib-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-lib-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.15rem; margin: 0;
    }
    .sx-lib-modal .modal-title i { color: #940000 !important; }
    .sx-lib-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-lib-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-lib-modal .btn { border-radius: 0 !important; font-weight: 700; }
    .sx-lib-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
    }

    .sx-lib-loading {
        position: fixed; inset: auto 0 0 0; height: 0; background: transparent;
        display: block; pointer-events: none; z-index: 20000;
        opacity: 0; visibility: hidden;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }
    .sx-lib-loading.show { opacity: 1; visibility: visible; }
    .sx-lib-loading .sx-lib-load-bar {
        position: fixed; top: 0; left: 0; right: 0; height: 3px;
        background: #f0e4e4; overflow: hidden; z-index: 20001;
    }
    .sx-lib-loading .sx-lib-load-bar::after {
        content: ""; position: absolute; top: 0; left: 0; height: 100%; width: 35%;
        background: #940000; animation: sxLibLoadSlide 1s ease-in-out infinite;
    }
    @keyframes sxLibLoadSlide {
        0% { left: -35%; width: 35%; }
        50% { left: 30%; width: 45%; }
        100% { left: 100%; width: 35%; }
    }
    .sx-lib-loading .sx-lib-load-box {
        position: fixed; bottom: 1.25rem; left: 50%;
        transform: translateX(-50%) translateY(8px);
        display: inline-flex; align-items: center; gap: 0.65rem;
        padding: 0.65rem 1rem; background: #fff;
        border: 1px solid #f0e4e4; border-top: 3px solid #940000;
        box-shadow: 0 8px 24px rgba(15,23,42,0.12);
        max-width: min(420px, calc(100vw - 2rem));
        transition: transform 0.18s ease;
    }
    .sx-lib-loading.show .sx-lib-load-box { transform: translateX(-50%) translateY(0); }
    .sx-lib-loading .sx-lib-load-dot {
        width: 10px; height: 10px; border-radius: 50%; background: #940000; flex-shrink: 0;
        animation: sxLibLoadPulse 0.9s ease-in-out infinite;
    }
    @keyframes sxLibLoadPulse {
        0%, 100% { opacity: 0.35; transform: scale(0.85); }
        50% { opacity: 1; transform: scale(1); }
    }
    .sx-lib-loading .sx-lib-load-text {
        margin: 0; font-weight: 700; font-size: 0.9rem; color: #000;
    }

    /* Book information modal */
    .sx-lib-details-hero {
        display: flex; align-items: flex-start; justify-content: space-between;
        gap: 0.85rem; margin-bottom: 1rem; padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-lib-details-hero h3 {
        font-size: 1.05rem; font-weight: 800; color: #000 !important;
        margin: 0 0 0.25rem; line-height: 1.3;
    }
    .sx-lib-details-hero .author {
        font-size: 0.84rem; color: #000 !important; margin: 0;
    }
    .sx-lib-status-pill {
        flex: 0 0 auto;
        display: inline-block;
        font-size: 0.72rem; font-weight: 800;
        padding: 0.28rem 0.55rem;
        border: 1px solid #ddd; background: #fafafa;
        color: #000 !important; text-transform: uppercase;
        letter-spacing: 0.03em; white-space: nowrap;
    }
    .sx-lib-status-pill.is-available { border-color: #c8e6c9; background: #f1f8f2; }
    .sx-lib-status-pill.is-borrowed { border-color: #e8d48b; background: #fffaf0; }
    .sx-lib-status-pill.is-overdue { border-color: #f0dada; background: #fff5f5; color: #940000 !important; }
    .sx-lib-status-pill.is-lost { border-color: #d7c6ef; background: #f8f4ff; }
    .sx-lib-status-pill.is-damaged { border-color: #f5d0b5; background: #fff8f2; }
    .sx-lib-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    @media (max-width: 575.98px) {
        .sx-lib-meta-grid { grid-template-columns: 1fr; }
    }
    .sx-lib-meta-item {
        border: 1px solid #f0e4e4;
        background: #fff;
        padding: 0.7rem 0.8rem;
    }
    .sx-lib-meta-item .lbl {
        display: block; font-size: 0.7rem; font-weight: 800;
        text-transform: uppercase; letter-spacing: 0.04em;
        color: #000 !important; margin-bottom: 0.2rem;
    }
    .sx-lib-meta-item .val {
        display: block; font-size: 0.9rem; font-weight: 700;
        color: #000 !important; word-break: break-word;
    }
    .sx-lib-section-label {
        font-size: 0.72rem; font-weight: 800; text-transform: uppercase;
        letter-spacing: 0.04em; color: #000 !important;
        margin: 0 0 0.55rem; padding-bottom: 0.35rem;
        border-bottom: 1px solid #f0e4e4;
    }
    .sx-lib-occ-list { display: flex; flex-direction: column; gap: 0.5rem; }
    .sx-lib-occ-row {
        display: flex; align-items: center; justify-content: space-between;
        gap: 0.65rem; padding: 0.7rem 0.8rem;
        border: 1px solid #f0e4e4; background: #fff;
    }
    .sx-lib-occ-row .name {
        font-size: 0.88rem; font-weight: 800; color: #000 !important; margin: 0 0 0.15rem;
    }
    .sx-lib-occ-row .meta {
        font-size: 0.75rem; color: #000 !important; margin: 0;
    }
    .sx-lib-occ-row .btn {
        border-radius: 0 !important; font-weight: 700; font-size: 0.78rem;
        border: 1px solid #ddd; background: #fff; color: #000 !important;
        white-space: nowrap;
    }
    .sx-lib-occ-row .btn:hover {
        border-color: #940000; color: #940000 !important; background: #fff5f5;
    }
    .sx-lib-empty-state {
        border: 1px solid #f0e4e4; background: #fff; padding: 0.85rem;
        font-size: 0.86rem; font-weight: 700; color: #000 !important;
    }
    .sx-lib-empty-state.is-ok { border-left: 4px solid #28a745; }
    .sx-lib-empty-state.is-warn { border-left: 4px solid #940000; }
    .sx-lib-details-footer {
        justify-content: stretch !important;
    }
    .sx-lib-details-actions {
        display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem;
        justify-content: flex-end;
    }
    .sx-lib-details-actions .btn {
        border-radius: 0 !important; font-weight: 700; min-height: 36px;
    }
    .sx-lib-details-actions .btn-outline-dark,
    .sx-lib-details-actions .btn-outline-secondary,
    .sx-lib-details-actions .btn-outline-danger {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
    }
    .sx-lib-details-actions .btn-outline-danger:hover {
        border-color: #dc3545 !important; color: #dc3545 !important; background: #fff5f5 !important;
    }
    .sx-lib-details-actions .btn-outline-dark:hover,
    .sx-lib-details-actions .btn-outline-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-lib-details-actions .me-auto { margin-right: auto !important; }

    
    .card { border-radius: 0 !important; border: none !important; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    
    .setting-item {
        transition: all 0.3s ease;
        border: 1px solid transparent;
        padding: 15px;
    }
    .setting-item:hover {
        background: #FFF5F5;
        transform: translateY(-5px);
    }
    
    /* Stats Card Modernization */
    .stat-card-new {
        background: #fff;
        border-top: 4px solid #940000;
        padding: 20px;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 140px;
    }
    .stat-card-new:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(148, 0, 0, 0.1);
        background: #FFF5F5;
    }
    .stat-card-new i {
        color: #940000;
        margin-bottom: 15px;
        opacity: 0.8;
    }
    .stat-card-new h4 {
        color: #940000;
        font-weight: 800;
        margin-bottom: 5px;
    }
    .stat-card-new p {
        color: #444;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 11px;
    }

    /* Table & UI Standardization */
    .table-responsive { border-radius: 0; }
    .table thead th { background: #fff5f5 !important; color: #000 !important; border-bottom: 1px solid #f0dada !important; font-weight: 800; text-transform: uppercase; font-size: 0.78rem; letter-spacing: 0.04em; }

    /* Unique ID generator list */
    .unique-id-list-scroll {
        max-height: 280px;
        overflow-y: auto;
        border-radius: 0 !important;
        background: #fff !important;
    }
    .unique-id-list-scroll .isbn-row label {
        font-size: 0.8rem;
        margin-bottom: 2px;
    }
    .unique-id-list-scroll .isbn-input {
        font-family: Consolas, Monaco, monospace;
    }
    
    /* Search Filter Section */
    .search-filter-section {
        background: white;
        padding: 20px;
        margin-bottom: 20px;
        border-bottom: 2px solid #FFF5F5;
    }

    .form-label {
        font-weight: 700;
        color: #000 !important;
        margin-bottom: 8px;
        font-size: 0.82rem;
        text-transform: none;
    }

    .library-menu .list-group-item {
        cursor: pointer;
        border-radius: 0 !important;
        border: none;
        border-left: 4px solid transparent;
        padding: 12px 20px;
        transition: all 0.2s;
    }
    .library-menu .list-group-item.active {
        border-left-color: #940000;
        background: #fff5f5;
        color: #940000;
        font-weight: 700;
    }

    .library-management-body {
        max-height: 80vh;
        overflow-y: auto;
    }

    /* Book & Student Widgets */
    .book-widget, .student-widget {
        border-radius: 0 !important;
        border: 1px solid #eee;
        transition: all 0.3s;
    }
    .book-widget:hover { border-color: #940000; box-shadow: 0 5px 15px rgba(148,0,0,0.05); }

    .book-widget.available { border-left: 4px solid #28a745; background: #fafffa; }
    .book-widget.borrowed { border-left: 4px solid #ffc107; background: #fffdf5; }
    .book-widget.overdue { border-left: 4px solid #dc3545; background: #fffafa; }
    .book-widget.lost { border-left: 4px solid #6f42c1; background: #f9f5ff; }
    .book-widget.damaged { border-left: 4px solid #fd7e14; background: #fff9f5; }

    .student-widget { border: 1px solid #eee; background: #fff; }
    .student-header { background: #fff5f5; border-bottom: 1px solid #f0e4e4; padding: 15px; }
    .student-body h3 { color: #000 !important; font-weight: 800; margin-top: 10px; }

    /* DataTable Customization */
    .dataTables_wrapper .dataTables_filter input, 
    .dataTables_wrapper .dataTables_length select {
        border-radius: 0 !important;
        border: 1px solid #940000 !important;
        font-family: 'Century Gothic', sans-serif;
    }
    .page-item.active .page-link { background-color: #940000; border-color: #940000; }
    .page-link { color: #940000; }

    .student-body .form {
        font-weight: bold;
        color: #444;
        margin-bottom: 10px;
    }

    .student-body .info p {
        margin: 6px 0;
        font-size: 14px;
    }

    .return-date {
        color: #940000;
        font-weight: bold;
    }

    /* New Sidebar Layout Styles */
    .library-main-container {
        display: flex;
        gap: 25px;
        align-items: flex-start;
    }
    
    .library-content-area {
        flex-grow: 1;
        min-width: 0;
    }

    /* Book Grid System */
    .book-grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 0.85rem;
        padding: 1rem 1.15rem;
    }

    .book-card-widget {
        background: #fff;
        padding: 0.85rem 0.75rem 0.9rem;
        text-align: left;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        transition: box-shadow 0.2s ease;
        cursor: pointer;
        position: relative;
        overflow: visible;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        min-height: 140px;
        display: flex;
        flex-direction: column;
    }
    .book-card-widget:hover {
        transform: none;
        box-shadow: 0 4px 14px rgba(148,0,0,0.1);
        border-color: #f0e4e4;
        border-top-color: #940000;
    }
    .book-card-widget .book-icon {
        font-size: 1.6rem;
        margin-bottom: 0.55rem;
        display: block;
        color: #940000 !important;
    }
    .book-card-widget .book-title {
        font-size: 0.86rem;
        font-weight: 800;
        color: #000 !important;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow: hidden;
        white-space: normal;
        margin-bottom: 0.35rem;
        line-height: 1.25;
        min-height: 2.2em;
    }
    .book-card-widget .book-author {
        font-size: 0.72rem;
        color: #000 !important;
        font-weight: 600;
        text-transform: none;
        margin-top: auto;
    }
    .book-status-badge { display: none !important; }
    .book-card-widget.available,
    .book-card-widget.borrowed,
    .book-card-widget.overdue,
    .book-card-widget.lost,
    .book-card-widget.lost_resolved,
    .book-card-widget.damaged,
    .book-card-widget.damaged_resolved {
        background: #fff;
    }
    .book-card-widget.available { border-top-color: #28a745; }
    .book-card-widget.borrowed { border-top-color: #c9a227; }
    .book-card-widget.overdue { border-top-color: #dc3545; }
    .book-card-widget.lost { border-top-color: #6f42c1; }
    .book-card-widget.lost_resolved { border-top-color: #a29bfe; }
    .book-card-widget.damaged { border-top-color: #fd7e14; }
    .book-card-widget.damaged_resolved { border-top-color: #ffbe76; }
    .book-card-widget.available .book-icon,
    .book-card-widget.borrowed .book-icon,
    .book-card-widget.overdue .book-icon,
    .book-card-widget.lost .book-icon,
    .book-card-widget.lost_resolved .book-icon,
    .book-card-widget.damaged .book-icon,
    .book-card-widget.damaged_resolved .book-icon { color: #940000 !important; }
    .book-bulk-edit-bar {
        border: 1px solid #f0e4e4;
        border-left: 4px solid #940000;
        background: #fff;
        margin: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }
    .report-card {
        background: #fff;
        padding: 0;
        margin-bottom: 1.25rem;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }


    /* Graph Container */
    .report-card {
        background: #fff;
        padding: 25px;
        margin-bottom: 25px;
        border-top: 4px solid #940000;
    }
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

    @media (max-width: 991px) {
        .library-main-container {
            flex-direction: column;
        }
        .library-sidebar {
            width: 100%;
            position: relative;
            top: 0;
        }
    }
</style>

<div class="sx-lib-page">
<div class="container-fluid mt-4">
    <div class="sx-lib-toolbar">
        <div class="sx-lib-toolbar-row">
            <div>
                <h2 class="section-title">Library</h2>
                <p class="section-hint">Vitabu · borrow · inventory · academic year from header</p>
            </div>
            <div class="sx-lib-btns">
                <button type="button" class="btn btn-primary-custom text-white" onclick="showAddBookModal()">
                    <i class="bi bi-plus-lg"></i> Add book
                </button>
                <button type="button" class="btn btn-outline-dark" onclick="showBorrowBookModal()">
                    <i class="bi bi-hand-index"></i> Borrow
                </button>
                <div class="sx-lib-more" id="sxLibMore">
                    <button type="button" class="sx-lib-more-toggle" id="sxLibMoreToggle" title="More" aria-haspopup="true" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="sx-lib-more-menu" role="menu">
                        <button type="button" class="dropdown-item" onclick="showDamagedBookModal()"><i class="bi bi-tools"></i> Record damage</button>
                        <button type="button" class="dropdown-item" onclick="showLostBookModal()"><i class="bi bi-x-circle"></i> Record loss</button>
                        <button type="button" class="dropdown-item" id="bulkEditBookDetailsBtn"><i class="bi bi-pencil"></i> Edit details</button>
                        <button type="button" class="dropdown-item" onclick="loadBooks()"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
                        <button type="button" class="dropdown-item" onclick="exportLibraryPdf()"><i class="bi bi-file-earmark-pdf"></i> Export PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sx-lib-summary">
        <div class="sx-lib-summary-item">
            <span class="lbl">Total</span>
            <span class="val is-accent">{{ $totalBooks ?? 0 }}</span>
        </div>
        <div class="sx-lib-summary-item">
            <span class="lbl">Available</span>
            <span class="val">{{ $availableBooks ?? 0 }}</span>
        </div>
        <div class="sx-lib-summary-item">
            <span class="lbl">Borrowed</span>
            <span class="val">{{ $issuedBooks ?? 0 }}</span>
        </div>
        <div class="sx-lib-summary-item">
            <span class="lbl">Overdue</span>
            <span class="val">{{ $overdueBooks ?? 0 }}</span>
        </div>
        <div class="sx-lib-summary-item">
            <span class="lbl">Lost</span>
            <span class="val">{{ $lostBooks ?? 0 }}</span>
        </div>
        <div class="sx-lib-summary-item">
            <span class="lbl">Damaged</span>
            <span class="val">{{ $damagedBooks ?? 0 }}</span>
        </div>
    </div>

    <div class="sx-lib-panel mb-3">
        <div class="sx-lib-panel-head">
            <strong>Filters</strong>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="document.getElementById('filterClass').value='';document.getElementById('filterSubject').value='';document.getElementById('filterStatus').value='';document.getElementById('searchBook').value='';loadBooks();">
                <i class="bi bi-x-circle"></i> Clear
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold mb-2">Class</label>
                    <select class="form-select form-control" id="filterClass">
                        <option value="">All classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold mb-2">Subject</label>
                    <select class="form-select form-control" id="filterSubject">
                        <option value="">All subjects</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->subjectID }}">{{ $subject->subject_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold mb-2">Status</label>
                    <select class="form-select form-control" id="filterStatus">
                        <option value="">Any status</option>
                        <option value="available">Available</option>
                        <option value="borrowed">Borrowed</option>
                        <option value="overdue">Overdue</option>
                        <option value="lost">Lost</option>
                        <option value="damaged">Damaged</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold mb-2">Search</label>
                    <input type="text" class="form-control" id="searchBook" placeholder="Title, unique ID, author...">
                </div>
            </div>
        </div>
    </div>

    <div class="sx-lib-panel mb-0">
        <div class="sx-lib-panel-head">
            <strong>Books catalog</strong>
            <span class="small" id="booksCountInfo">Loading inventory...</span>
        </div>

        <div class="book-bulk-edit-bar p-3 d-none" id="bookBulkEditBar">
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <strong>Edit book details</strong>
                <span class="small" id="bookBulkSelectionCount">0 selected</span>
                <button type="button" class="btn btn-sm btn-outline-dark ms-md-auto" id="bulkSelectAllBooksBtn">Select all filtered</button>
                <button type="button" class="btn btn-sm btn-outline-dark" id="bulkClearBookSelectionBtn">Clear</button>
                <button type="button" class="btn btn-sm btn-primary-custom" id="openBulkBookEditModalBtn" disabled>
                    <i class="bi bi-pencil"></i> Edit selected
                </button>
                <button type="button" class="btn btn-sm btn-secondary" id="cancelBulkBookEditBtn">Cancel</button>
            </div>
            <div class="small mt-2">Filtered books start checked. Unique IDs will not change.</div>
        </div>

        <div class="sx-lib-legend">
            <span><i class="sx-lib-dot" style="background:#28a745;"></i> Available</span>
            <span><i class="sx-lib-dot" style="background:#c9a227;"></i> Borrowed</span>
            <span><i class="sx-lib-dot" style="background:#dc3545;"></i> Overdue</span>
            <span><i class="sx-lib-dot" style="background:#6f42c1;"></i> Lost</span>
            <span><i class="sx-lib-dot" style="background:#a29bfe;"></i> Lost resolved</span>
            <span><i class="sx-lib-dot" style="background:#fd7e14;"></i> Damaged</span>
            <span><i class="sx-lib-dot" style="background:#ffbe76;"></i> Damaged resolved</span>
        </div>

        <div class="position-relative" style="min-height: 280px;">
            <div id="loaderOverlay" style="display:none;"></div>
            <div id="booksGrid" class="book-grid-container">
                <!-- Widgets will be loaded here -->
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="sx-lib-loading" id="sxLibLoading" aria-live="polite" aria-busy="false" aria-hidden="true">
    <div class="sx-lib-load-bar" aria-hidden="true"></div>
    <div class="sx-lib-load-box">
        <span class="sx-lib-load-dot" aria-hidden="true"></span>
        <p class="sx-lib-load-text" id="sxLibLoadingText">Loading...</p>
    </div>
</div>

<!-- View Books Modal -->
    <!-- Download Progress Modal -->
    <div class="modal fade sx-lib-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">Library</div>
                        <h5 class="modal-title"><i class="bi bi-file-earmark-pdf"></i> Generating PDF</h5>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="progress mb-2" style="height: 8px; border-radius: 0; background: #f0e4e4;">
                        <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                            role="progressbar" style="width: 0%; border-radius: 0; background: #940000;"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small" id="pdfProgressTitle">Generating report…</span>
                        <strong id="pdfProgressPercent" class="small" style="color:#940000 !important;">0%</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="modal fade sx-lib-modal" id="viewBooksModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title" id="viewBooksModalTitle"><i class="bi bi-grid"></i> View Books</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 d-flex flex-wrap align-items-center">
                    <span class="me-2"><strong>Pattern Key:</strong></span>
                    <span class="pattern-key">
                        <span class="pattern-swatch available"></span> Available
                    </span>
                    <span class="pattern-key">
                        <span class="pattern-swatch borrowed"></span> Occupied
                    </span>
                    <span class="pattern-key">
                        <span class="pattern-swatch overdue"></span> Overdue
                    </span>
                    <span class="pattern-key">
                        <span class="pattern-swatch lost"></span> Lost
                    </span>
                    <span class="pattern-key">
                        <span class="pattern-swatch damaged"></span> Damaged
                    </span>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" id="viewBooksSearch" placeholder="Search by Unique ID, title, author...">
                </div>
                <div class="mb-3">
                    <select class="form-control" id="viewBooksFilter" style="width: 240px; display: inline-block;">
                        <option value="">All</option>
                        <option value="free">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="overdue">Overdue</option>
                        <option value="lost">Lost</option>
                        <option value="damaged">Damaged</option>
                    </select>
                </div>
                <div class="row" id="viewBooksWidgetContainer">
                    <div class="col-12 text-center">Loading...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Book Modal -->
<div class="modal fade sx-lib-modal" id="bookModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title" id="bookModalTitle"><i class="bi bi-book"></i> Add New Book</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning d-none" id="bulkBookEditNotice" style="border-radius:0;">
                    Updating details for <strong id="bulkBookEditModalCount">0</strong> selected books.
                    Unique IDs, borrowing status, and copy status will remain unchanged.
                </div>
                <form id="bookForm">
                    <input type="hidden" id="bookID">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Book Type <span class="text-danger">*</span></label>
                            <select class="form-control" id="bookType" onchange="toggleBookTypeFields()" required>
                                <option value="Class">Class Book (Curriculum)</option>
                                <option value="Other">Other (Story, Novel, Play, etc.)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3" id="classSelectionDiv">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select class="form-control" id="bookClassID" onchange="getSubjects(this.value)" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3" id="subjectSelectionDiv">
                            <label class="form-label">Subject <span class="text-danger">*</span></label>
                            <select class="form-control" id="bookSubjectID" required>
                                <option value="">Select Subject</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Book Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="bookTitle" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" class="form-control" id="bookAuthor">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Publisher</label>
                            <input type="text" class="form-control" id="bookPublisher">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Publication Year</label>
                            <input type="number" class="form-control" id="bookPublicationYear" min="1900" max="{{ date('Y') }}">
                        </div>
                        <div class="col-md-6 mb-3" id="bookStatusDiv" style="display: none;">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="bookStatus">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="bookDescription" rows="3"></textarea>
                        </div>
                    </div>
                </form>
                <div id="bookEntriesSection" class="mt-3">
                    <h6 class="mb-2">Unique ID Generator</h6>
                    <div class="row align-items-end mb-3">
                        <div class="col-md-4 mb-2">
                            <label class="form-label font-weight-bold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="bookCopyQuantity" min="1" max="2000" placeholder="e.g. 200">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label font-weight-bold">Group <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-uppercase" id="bookCopyGroup" maxlength="10" placeholder="e.g. A">
                        </div>
                        <div class="col-md-4 mb-2">
                            <button type="button" class="btn btn-primary-custom btn-block" id="generateUniqueIdsBtn">
                                <i class="fa fa-magic"></i> Generate Unique IDs
                            </button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Unique ID List <small class="text-muted" id="uniqueIdCountLabel">(0)</small></h6>
                        <small class="text-muted">Format: no/total-group &nbsp; e.g. <strong>1/200-A</strong></small>
                    </div>
                    <div id="isbnList" class="unique-id-list-scroll border p-2 bg-light">
                        <div class="text-muted small py-3 text-center">Weka Quantity na Group ili Unique ID zijazwe automatically.</div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" id="addIsbnRowBtn">
                        <i class="fa fa-plus"></i> Add One Unique ID
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary-custom" id="saveBooksBtn" onclick="saveBooks()">
                    <i class="fa fa-save"></i> Save All
                </button>
                <button type="button" class="btn btn-primary-custom d-none" id="saveBookBtn" onclick="saveBook()">
                    <i class="fa fa-save"></i> <span id="saveBookBtnText">Save</span>
                </button>
                <button type="button" class="btn btn-primary-custom d-none" id="saveBulkBookDetailsBtn">
                    <i class="fa fa-save"></i> Update Selected Books
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Borrow Book Modal -->
<div class="modal fade sx-lib-modal" id="borrowModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title"><i class="bi bi-hand-index"></i> Borrow / Lend</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="borrowForm">
                    <div class="mb-4">
                        <label class="form-label">Book Unique ID <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="borrowISBN" placeholder="Scan or type Unique ID..." required>
                            <div class="input-group-append d-none" id="borrowIsbnSpinner">
                                <span class="input-group-text bg-white"><i class="fa fa-spinner fa-spin text-primary"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" id="borrowBookInfo" style="display: none;">
                        <div class="p-3 border rounded shadow-sm" id="borrowBookDetailCard">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong id="borrowBookTitle" class="h6 mb-0 text-primary"></strong>
                                <span id="borrowBookStatusBadge" class="badge"></span>
                            </div>
                            <div class="small">
                                <div><strong>Class:</strong> <span id="borrowBookClass"></span></div>
                                <div><strong>Subject:</strong> <span id="borrowBookSubject"></span></div>
                                <div id="occupiedByDiv" class="mt-2 p-2 bg-warning-light rounded d-none" style="border-left: 4px solid #ffc107;">
                                    <i class="fa fa-user"></i> <strong>Occupied By:</strong> <span id="borrowOccupiedBy"></span>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="isBookAvailableForBorrow" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Borrower Type <span class="text-danger">*</span></label>
                        <select class="form-control" id="borrowerType" onchange="toggleBorrowerSearch()" style="font-weight:700;">
                            <option value="" selected disabled>SELECT BORROWER TYPE</option>
                            <option value="student">STUDENT</option>
                            <option value="teacher">TEACHER</option>
                            <option value="staff">OTHER STAFF</option>
                        </select>
                    </div>
                    <div class="mb-3" id="borrowerSelectionContainer" style="display: none;">
                        <div class="mb-2" id="enrollmentStatusWrap" style="display: none;">
                            <label class="form-label">Enrollment Status (selected year)</label>
                            <select class="form-control" id="borrowEnrollmentStatus">
                                <option value="Active" selected>Active (required to borrow)</option>
                                <option value="all">All statuses (view only)</option>
                                <option value="Completed">Completed</option>
                                <option value="Transferred">Transferred</option>
                                <option value="Dropped">Dropped</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                            <small class="text-muted d-block mt-1">New borrows require Active enrollment. Returns and lost/damaged settlements are always allowed.</small>
                            <small class="text-muted">Students are loaded from enrollments for the academic year in the header.</small>
                        </div>
                        <label class="form-label" id="borrowerSearchLabel">Select Borrowers <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchStudent" placeholder="Type to search and add...">
                            <div class="input-group-append">
                                <span class="input-group-text bg-white"><i class="fa fa-users"></i></span>
                            </div>
                        </div>
                        <div id="selectedBorrowersList" class="mt-2 d-flex flex-wrap gap-2">
                            <!-- Chips of selected borrowers will appear here -->
                        </div>
                        <div id="studentResults" class="mt-1 shadow border rounded bg-white" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; width: 93%; z-index: 1050;"></div>
                    </div>
                    <input type="hidden" id="borrowStudentID"> <!-- Legacy placeholder, we will use a different way to collect multiple IDs -->
                
                    <div class="mb-3">
                        <label class="form-label">Expected Return Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="expectedReturnDate" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" id="borrowNotes" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary-custom" id="saveBorrowBtn" onclick="saveBorrow()">
                    <i class="fa fa-save"></i> <span id="saveBorrowBtnText">Save</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Lost Book Modal -->
<div class="modal fade sx-lib-modal" id="lostModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title"><i class="bi bi-x-circle"></i> Record Lost Book</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="lostForm">
                    <div class="mb-4">
                        <label class="form-label">Book Unique ID <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="lostIsbn" placeholder="Scan or type Unique ID..." required>
                            <div class="input-group-append d-none" id="lostIsbnSpinner">
                                <span class="input-group-text bg-white"><i class="fa fa-spinner fa-spin text-indigo"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" id="lostBookInfo" style="display:none;">
                        <div class="p-2 border rounded bg-light">
                            <div><strong>Title:</strong> <span id="lostBookTitle"></span></div>
                            <div><strong>Class:</strong> <span id="lostBookClass"></span></div>
                            <div><strong>Subject:</strong> <span id="lostBookSubject"></span></div>
                            <div><strong>Status:</strong> <span id="lostBookStatus"></span></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lost By <span class="text-danger">*</span></label>
                        <select class="form-control" id="lostBy" onchange="toggleIncidentBy('lost')" style="font-weight: 700;">
                            <option value="" selected disabled>SELECT LOSTER</option>
                            <option value="student">Student</option>
                            <option value="teacher">Teacher</option>
                            <option value="staff">Other Staff</option>
                            <option value="other">General / Other</option>
                        </select>
                    </div>
                    <div class="mb-3" id="lostStudentSection" style="display: none;">
                        <div class="mb-2" id="lostEnrollmentStatusWrap" style="display: none;">
                            <label class="form-label">Enrollment Status (selected year)</label>
                            <select class="form-control" id="lostEnrollmentStatus">
                                <option value="all" selected>All statuses</option>
                                <option value="Active">Active</option>
                                <option value="Completed">Completed</option>
                                <option value="Transferred">Transferred</option>
                                <option value="Dropped">Dropped</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                            <small class="text-muted d-block mt-1">Non-Active students may still be recorded for loss and can settle payment.</small>
                        </div>
                        <label class="form-label" id="lostSearchLabel">Search Student <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lostStudentSearch" placeholder="Search by name or reference...">
                        <input type="hidden" id="lostStudentID">
                        <input type="hidden" id="lostTeacherID">
                        <input type="hidden" id="lostStaffID">
                        <input type="hidden" id="lostEnrollmentID">
                        <div id="lostStudentResults" class="mt-2 shadow-sm border rounded bg-white" style="max-height: 200px; overflow-y: auto; display: none; position: relative; z-index: 100;"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea class="form-control" id="lostReason" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary-custom" onclick="saveLostBook()">
                    <i class="fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Damaged Book Modal -->
<div class="modal fade sx-lib-modal" id="damagedModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title"><i class="bi bi-tools"></i> Record Damaged Book</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="damagedForm">
                    <div class="mb-4">
                        <label class="form-label">Book Unique ID <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="damagedIsbn" placeholder="Scan or type Unique ID..." required>
                            <div class="input-group-append d-none" id="damagedIsbnSpinner">
                                <span class="input-group-text bg-white"><i class="fa fa-spinner fa-spin text-orange"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" id="damagedBookInfo" style="display:none;">
                        <div class="p-2 border rounded bg-light">
                            <div><strong>Title:</strong> <span id="damagedBookTitle"></span></div>
                            <div><strong>Class:</strong> <span id="damagedBookClass"></span></div>
                            <div><strong>Subject:</strong> <span id="damagedBookSubject"></span></div>
                            <div><strong>Status:</strong> <span id="damagedBookStatus"></span></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Damaged By <span class="text-danger">*</span></label>
                        <select class="form-control" id="damagedBy" onchange="toggleIncidentBy('damaged')" style="font-weight: 700;">
                            <option value="" selected disabled>SELECT DAMAGER</option>
                            <option value="student">Student</option>
                            <option value="teacher">Teacher</option>
                            <option value="staff">Other Staff</option>
                            <option value="other">General / Other</option>
                        </select>
                    </div>
                    <div class="mb-3" id="damagedStudentSection" style="display: none;">
                        <div class="mb-2" id="damagedEnrollmentStatusWrap" style="display: none;">
                            <label class="form-label">Enrollment Status (selected year)</label>
                            <select class="form-control" id="damagedEnrollmentStatus">
                                <option value="all" selected>All statuses</option>
                                <option value="Active">Active</option>
                                <option value="Completed">Completed</option>
                                <option value="Transferred">Transferred</option>
                                <option value="Dropped">Dropped</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                            <small class="text-muted d-block mt-1">Non-Active students may still be recorded for damage and can settle payment.</small>
                        </div>
                        <label class="form-label" id="damagedSearchLabel">Search Student <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="damagedStudentSearch" placeholder="Search by name or reference...">
                        <input type="hidden" id="damagedStudentID">
                        <input type="hidden" id="damagedTeacherID">
                        <input type="hidden" id="damagedStaffID">
                        <input type="hidden" id="damagedEnrollmentID">
                        <div id="damagedStudentResults" class="mt-2 shadow-sm border rounded bg-white" style="max-height: 200px; overflow-y: auto; display: none; position: relative; z-index: 100;"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea class="form-control" id="damagedReason" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary-custom" onclick="saveDamagedBook()">
                    <i class="fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Book Details Popup Modal -->
<div class="modal fade sx-lib-modal" id="bookDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title" id="bookDetailsModalTitle"><i class="bi bi-book"></i> Book information</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="bookDetailsContent">
                <div class="small text-center py-4">Loading…</div>
            </div>
            <div class="modal-footer sx-lib-details-footer">
                <div id="bookActionFooter" class="sx-lib-details-actions w-100"></div>
            </div>
        </div>
    </div>
</div>

<!-- Return Book Modal -->
<div class="modal fade sx-lib-modal" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title"><i class="bi bi-arrow-return-left"></i> Return Book</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="returnBorrowID">
                <div class="mb-2"><strong>Expected Return:</strong> <span id="returnExpectedDate"></span></div>
                <div class="mb-3">
                    <label class="form-label">Actual Return Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="actualReturnDate" value="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary-custom" onclick="submitReturn()">
                    <i class="fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Resolve Incident Modal -->
<div class="modal fade sx-lib-modal" id="resolveIncidentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Library</div>
                    <h5 class="modal-title"><i class="bi bi-check2-circle"></i> Resolve incident</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="resolveIncidentID">
                <input type="hidden" id="resolveIncidentType">
                <input type="hidden" id="resolveBookID">

                <div class="mb-3">
                    <label class="form-label font-weight-bold">Resolution Method <span class="text-danger">*</span></label>
                    <select class="form-control" id="resolutionMethod" onchange="toggleResolutionFields()" style="font-weight: 700;">
                        <option value="returned">Returned / Found / Fixed</option>
                        <option value="replacenew">Replace New (Provide New ISBN)</option>
                        <option value="cash">Cash Payment (Tsh)</option>
                    </select>
                </div>

                <div class="mb-3 d-none" id="replacementIsbnSection">
                    <label class="form-label font-weight-bold">New ISBN for Replacement <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="replacementIsbn" placeholder="Enter new ISBN">
                </div>

                <div class="mb-3 d-none" id="paymentAmountSection">
                    <label class="form-label font-weight-bold">Amount Paid (Tsh) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="paymentAmount" placeholder="Enter amount">
                </div>
                
                <div class="mb-3">
                    <label class="form-label font-weight-bold">Resolution Notes</label>
                    <textarea class="form-control" id="resolveNotes" rows="2" placeholder="Notes..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-primary-custom" onclick="submitResolution()">
                    <i class="fa fa-check"></i> SUBMIT RESOLUTION
                </button>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function() {
    [
        'downloadProgressModal', 'viewBooksModal', 'bookModal', 'borrowModal', 'lostModal',
        'damagedModal', 'bookDetailsModal', 'returnModal', 'resolveIncidentModal', 'sxLibLoading'
    ].forEach(function (id) {
        var el = document.getElementById(id);
        if (el && el.parentElement !== document.body) document.body.appendChild(el);
    });
    if (window.jQuery && typeof bootstrap !== 'undefined') {
        var $sx = window.jQuery;
        if (!$sx.fn.modal || !$sx.fn.modal._sxBs5) {
            $sx.fn.modal = function (action) {
                return this.each(function () {
                    var inst = bootstrap.Modal.getOrCreateInstance(this);
                    if (action === 'show') inst.show();
                    else if (action === 'hide') inst.hide();
                    else if (action === 'toggle') inst.toggle();
                });
            };
            $sx.fn.modal._sxBs5 = true;
        }
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.sx-lib-modal [data-bs-dismiss="modal"], .sx-lib-modal .btn-close');
        if (!btn) return;
        var modal = btn.closest('.modal');
        if (!modal || typeof bootstrap === 'undefined') return;
        e.preventDefault();
        bootstrap.Modal.getOrCreateInstance(modal).hide();
    });
    (function () {
        var more = document.getElementById('sxLibMore');
        var toggle = document.getElementById('sxLibMoreToggle');
        if (!more || !toggle) return;
        toggle.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            more.classList.toggle('show');
            toggle.setAttribute('aria-expanded', more.classList.contains('show') ? 'true' : 'false');
        });
        document.addEventListener('click', function () { more.classList.remove('show'); });
        more.querySelectorAll('.dropdown-item').forEach(function (item) {
            item.addEventListener('click', function () { more.classList.remove('show'); });
        });
    })();
    window.sxLibShowLoading = function (text) {
        var ov = document.getElementById('sxLibLoading');
        if (!ov) return;
        var tx = document.getElementById('sxLibLoadingText');
        if (tx) tx.textContent = text || 'Loading...';
        ov.classList.add('show');
        ov.setAttribute('aria-busy', 'true');
        ov.setAttribute('aria-hidden', 'false');
    };
    window.sxLibHideLoading = function () {
        var ov = document.getElementById('sxLibLoading');
        if (!ov) return;
        ov.classList.remove('show');
        ov.setAttribute('aria-busy', 'false');
        ov.setAttribute('aria-hidden', 'true');
    };

        let searchTimer = null;
        let allBooks = [];
        let selectedBookID = null;
        let selectedBorrowers = [];
        let bulkBookSelectionMode = false;
        let bulkSelectedBookIDs = new Set();
        let $;
        
        function initLibrary() {
            if (typeof jQuery === 'undefined') {
                setTimeout(initLibrary, 100);
                return;
            }
            $ = jQuery;
            
            $(document).ready(function() {
                loadBooks();
                loadBorrows();
                
                $('#filterClass, #filterSubject, #filterStatus').on('change', loadBooks);
                $('#searchBook').on('input', () => {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(loadBooks, 500);
                });

                $('#bulkEditBookDetailsBtn').on('click', startBulkBookSelection);
                $('#bulkSelectAllBooksBtn').on('click', selectAllFilteredBooks);
                $('#bulkClearBookSelectionBtn').on('click', function() {
                    bulkSelectedBookIDs.clear();
                    renderBooksGrid(allBooks, $('#filterStatus').val());
                });
                $('#cancelBulkBookEditBtn').on('click', stopBulkBookSelection);
                $('#openBulkBookEditModalBtn').on('click', openBulkBookEditModal);
                $('#saveBulkBookDetailsBtn').on('click', saveBulkBookDetails);
                $(document).on('change', '.book-bulk-checkbox', function(event) {
                    event.stopPropagation();
                    const bookID = Number($(this).val());
                    if ($(this).is(':checked')) {
                        bulkSelectedBookIDs.add(bookID);
                    } else {
                        bulkSelectedBookIDs.delete(bookID);
                    }
                    updateBulkBookSelectionUi();
                    $(this).closest('.book-card-widget').toggleClass('bulk-edit-selected', $(this).is(':checked'));
                });

                $('#bookModal').on('hidden.bs.modal', function() {
                    $('#bookForm')[0].reset();
                    $('#bookID').val('');
                    $('#bookCopyQuantity').val('');
                    $('#bookCopyGroup').val('');
                    $('#uniqueIdCountLabel').text('(0)');
                    $('#isbnList').html('<div class="text-muted small py-3 text-center">Weka Quantity na Group ili Unique ID zijazwe automatically.</div>');
                    $('#bulkBookEditNotice').addClass('d-none');
                    $('#saveBulkBookDetailsBtn').addClass('d-none').prop('disabled', false)
                        .html('<i class="fa fa-save"></i> Update Selected Books');
                });

                $('#addIsbnRowBtn').on('click', addIsbnRow);
                $(document).on('click', '.remove-isbn-btn', function() {
                    $(this).closest('.isbn-row').remove();
                    updateUniqueIdCountLabel();
                });
                $('#generateUniqueIdsBtn').on('click', function() {
                    generateUniqueIdsFromQuantityGroup(true);
                });
                let uniqueIdGenTimer = null;
                $('#bookCopyQuantity, #bookCopyGroup').on('input', function() {
                    if ($(this).attr('id') === 'bookCopyGroup') {
                        $(this).val(String($(this).val() || '').toUpperCase().replace(/[^A-Z0-9]/g, ''));
                    }
                    clearTimeout(uniqueIdGenTimer);
                    uniqueIdGenTimer = setTimeout(function() {
                        generateUniqueIdsFromQuantityGroup(false);
                    }, 350);
                });
                $('#borrowerType').on('change', toggleBorrowerSearch);
                $('#bookType').on('change', toggleBookTypeFields);
                
                $(document).on('input', '#searchStudent', function() {
                    const search = $(this).val();
                    if (searchTimer) clearTimeout(searchTimer);
                    if (search.length >= 2) searchTimer = setTimeout(() => searchStudents(search), 300);
                    else $('#studentResults').hide();
                });

                $(document).on('change', '#borrowEnrollmentStatus, #lostEnrollmentStatus, #damagedEnrollmentStatus', function() {
                    const isBorrow = $(this).attr('id') === 'borrowEnrollmentStatus';
                    if (isBorrow) {
                        const search = $('#searchStudent').val();
                        if (search && search.length >= 2) searchStudents(search);
                    } else {
                        const prefix = $(this).attr('id').replace('EnrollmentStatus', '');
                        const search = $(`#${prefix}StudentSearch`).val();
                        const type = $(`#${prefix}By`).val();
                        if (search && search.length >= 2 && type === 'student') searchStudents(search, prefix, type);
                    }
                });

                $('#lostIsbn, #damagedIsbn').on('input', function() {
                    const isbn = $(this).val();
                    const prefix = $(this).attr('id').replace('Isbn', '');
                    if (isbn.length >= 1) lookupBookByIsbn(isbn, false, prefix);
                    else $(`#${prefix}BookInfo`).hide();
                });

                $('#lostStudentSearch, #damagedStudentSearch').on('input', function() {
                    const search = $(this).val();
                    const prefix = $(this).attr('id').replace('StudentSearch', '');
                    const type = $(`#${prefix}By`).val();
                    if (search.length >= 2) searchStudents(search, prefix, type);
                    else $(`#${prefix}StudentResults`).hide();
                });

                $('#borrowISBN').on('input', function() {
                    const isbn = $(this).val();
                    if (isbn.length >= 1) {
                        clearTimeout(searchTimer);
                        searchTimer = setTimeout(() => lookupBookByIsbn(isbn, false, 'borrow'), 500);
                    } else {
                        $('#borrowBookInfo').hide();
                    }
                });
            });
        }

        function loadBooks() {
            const data = { 
                classID: $('#filterClass').val(), 
                subjectID: $('#filterSubject').val(), 
                search: $('#searchBook').val() 
            };
            if (window.sxLibShowLoading) window.sxLibShowLoading('Syncing library...');
            $.get('{{ route("get_books") }}', data, function(res) {
                if (res.success) {
                    allBooks = res.books;
                    if (bulkBookSelectionMode) {
                        selectAllFilteredBooks(false);
                    }
                    renderBooksGrid(allBooks, $('#filterStatus').val());
                }
            }).fail(function(err) {
                console.error("Failed to load books:", err);
                Swal.fire('Error', 'Failed to sync library inventory. Please try again.', 'error');
            }).always(function() {
                if (window.sxLibHideLoading) window.sxLibHideLoading();;
            });
        }

        function exportLibraryPdf() {
            const classID = $('#filterClass').val() || '';
            const subjectID = $('#filterSubject').val() || '';
            const status = $('#filterStatus').val() || '';
            const search = $('#searchBook').val() || '';
            
            const url = `{{ route('export_library_pdf') }}?classID=${classID}&subjectID=${subjectID}&status=${status}&search=${encodeURIComponent(search)}`;
            
            // Show progress modal
            const progressModal = new bootstrap.Modal(document.getElementById('downloadProgressModal'));
            progressModal.show();
            
            $('#pdfProgressBar').css('width', '0%');
            $('#pdfProgressPercent').text('0%');

            let progress = 0;
            const interval = setInterval(function() {
                if (progress < 95) {
                    let inc = 2 + Math.random() * 5;
                    if (progress > 80) inc = 0.5 + Math.random();
                    progress += inc;
                    if (progress > 95) progress = 95;
                    $('#pdfProgressBar').css('width', progress + '%');
                    $('#pdfProgressPercent').text(Math.round(progress) + '%');
                }
            }, 400);

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Server error: ' + response.statusText);
                    return response.blob();
                })
                .then(blob => {
                    clearInterval(interval);
                    $('#pdfProgressBar').css('width', '100%');
                    $('#pdfProgressPercent').text('100%');
                    
                    setTimeout(() => {
                        const downloadUrl = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.style.display = 'none';
                        a.href = downloadUrl;
                        a.download = `Library_Report_${new Date().getTime()}.pdf`;
                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(downloadUrl);
                        document.body.removeChild(a);
                        
                        setTimeout(() => {
                            progressModal.hide();
                            setTimeout(() => {
                                $('#pdfProgressBar').css('width', '0%');
                                $('#pdfProgressPercent').text('0%');
                            }, 500);
                        }, 800);
                    }, 400);
                })
                .catch(error => {
                    clearInterval(interval);
                    progressModal.hide();
                    Swal.fire('Error', 'Failed to generate PDF: ' + error.message, 'error');
                });
        }

        function getCurrentlyFilteredBooks(books = allBooks, statusFilter = $('#filterStatus').val()) {
            return statusFilter
                ? books.filter(b => {
                    const s = b.is_lost ? 'lost' : (b.is_damaged ? 'damaged' : (b.is_overdue ? 'overdue' : (b.is_available ? 'available' : 'borrowed')));
                    return s === statusFilter;
                })
                : books;
        }

        function renderBooksGrid(books, statusFilter) {
            let html = '';
            const filtered = getCurrentlyFilteredBooks(books, statusFilter);
            $('#booksCountInfo').text(`Showing ${filtered.length} Books`);

            if (filtered.length === 0) {
                $('#booksGrid').html('<div class="col-12 text-center py-5"><h6>NO BOOKS FOUND</h6></div>');
                updateBulkBookSelectionUi();
                return;
            }

            filtered.forEach(book => {
                let s = 'available';
                if (book.is_lost) s = (book.loss_info && book.loss_info.payment_status === 'paid') ? 'lost_resolved' : 'lost';
                else if (book.is_damaged) s = (book.damage_info && book.damage_info.payment_status === 'paid') ? 'damaged_resolved' : 'damaged';
                else if (book.is_overdue) s = 'overdue';
                else if (!book.is_available) s = 'borrowed';

                const bookID = Number(book.bookID);
                const selected = bulkSelectedBookIDs.has(bookID);
                const selectionClasses = bulkBookSelectionMode
                    ? ` bulk-edit-selectable${selected ? ' bulk-edit-selected' : ''}`
                    : '';
                const checkbox = bulkBookSelectionMode
                    ? `<input type="checkbox" class="book-bulk-checkbox" value="${bookID}" ${selected ? 'checked' : ''} onclick="event.stopPropagation()" aria-label="Select book">`
                    : '';
                const clickAction = bulkBookSelectionMode
                    ? `toggleBulkBookSelection('${book.bookID}')`
                    : `openBookDetails('${book.bookID}')`;

                html += `
                    <div class="book-card-widget ${s}${selectionClasses}" onclick="${clickAction}">
                        ${checkbox}
                        <div class="book-status-badge"></div>
                        <i class="fa fa-book book-icon"></i>
                        <span class="book-title">${book.book_title}</span>
                        <span class="book-author">${book.author || 'N/A'}</span>
                        <div class="mt-3 small font-weight-bold" style="font-size: 8px; color: #999;">${book.isbn}</div>
                    </div>`;
            });
            $('#booksGrid').html(html);
            updateBulkBookSelectionUi();
        }

        function openBookDetails(bookID) {
            console.log("Opening details for bookID:", bookID);
            const book = allBooks.find(b => b.bookID == bookID);
            if (!book) {
                console.warn("Book not found in allBooks array. ID:", bookID);
                return;
            }

            let s = 'available';
            if (book.is_lost) s = (book.loss_info && book.loss_info.payment_status === 'paid') ? 'lost_resolved' : 'lost';
            else if (book.is_damaged) s = (book.damage_info && book.damage_info.payment_status === 'paid') ? 'damaged_resolved' : 'damaged';
            else if (book.is_overdue) s = 'overdue';
            else if (!book.is_available) s = 'borrowed';

            const statusLabel = s.replace(/_/g, ' ');
            const statusCls = 'sx-lib-status-pill is-' + (s.indexOf('lost') === 0 ? 'lost' : (s.indexOf('damaged') === 0 ? 'damaged' : s));
            const possessionLabel = book.is_lost ? 'Lost by' : (book.is_damaged ? 'Damaged by' : (!book.is_available ? 'Currently with' : 'Possession'));

            const className = (book.class && book.class.class_name) ? book.class.class_name : '';
            const subjectName = (book.subject && book.subject.subject_name) ? book.subject.subject_name : '';
            const bookType = book.book_type || book.type || ((book.classID || (book.class && book.class.classID)) ? 'Class' : 'Other');

            let possessionHtml = '';
            if (book.occupants && book.occupants.length > 0) {
                possessionHtml = `<div class="sx-lib-occ-list">${book.occupants.map(occ => `
                    <div class="sx-lib-occ-row">
                        <div style="min-width:0;">
                            <p class="name">${occ.name || '—'}</p>
                            <p class="meta">${(occ.type || 'Student')} · Due ${formatDate(occ.expected_return_date)}</p>
                        </div>
                        <button type="button" class="btn btn-sm" onclick="openReturnModal('${occ.borrowID}', '${occ.expected_return_date}')">
                            <i class="bi bi-arrow-return-left"></i> Return
                        </button>
                    </div>`).join('')}</div>`;
            } else if (book.loss_info && book.loss_info.student) {
                possessionHtml = `<div class="sx-lib-empty-state is-warn"><strong>Lost by:</strong> ${book.loss_info.student.name}</div>`;
            } else if (book.damage_info && book.damage_info.student) {
                possessionHtml = `<div class="sx-lib-empty-state is-warn"><strong>Damaged by:</strong> ${book.damage_info.student.name}</div>`;
            } else {
                possessionHtml = `<div class="sx-lib-empty-state is-ok">Available in library</div>`;
            }

            const content = `
                <div class="sx-lib-details-hero">
                    <div style="min-width:0;">
                        <h3>${book.book_title || 'Untitled'}</h3>
                        <p class="author">${book.author || 'Author not set'}</p>
                    </div>
                    <span class="${statusCls}">${statusLabel}</span>
                </div>
                <div class="sx-lib-meta-grid">
                    <div class="sx-lib-meta-item">
                        <span class="lbl">Unique ID</span>
                        <span class="val">${book.isbn || '—'}</span>
                    </div>
                    <div class="sx-lib-meta-item">
                        <span class="lbl">Type</span>
                        <span class="val">${bookType || '—'}</span>
                    </div>
                    <div class="sx-lib-meta-item">
                        <span class="lbl">Class</span>
                        <span class="val">${className || '—'}</span>
                    </div>
                    <div class="sx-lib-meta-item">
                        <span class="lbl">Subject</span>
                        <span class="val">${subjectName || '—'}</span>
                    </div>
                </div>
                <div class="sx-lib-section-label">${possessionLabel}</div>
                ${possessionHtml}`;

            $('#bookDetailsModalTitle').html('<i class="bi bi-book"></i> Book information');
            $('#bookDetailsContent').html(content);

            let buttons = `
                <button type="button" class="btn btn-outline-danger btn-sm me-auto" onclick="deleteBook('${book.bookID}', 'details')">
                    <i class="bi bi-trash"></i> Delete
                </button>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-outline-dark btn-sm" onclick="editBook('${book.bookID}')">
                    <i class="bi bi-pencil"></i> Edit
                </button>`;
            if (!book.is_available && !book.is_lost && !book.is_damaged) {
                buttons += `<button type="button" class="btn btn-primary-custom btn-sm" onclick="lookupBookByIsbn('${book.isbn}', true)">
                    <i class="bi bi-arrow-return-left"></i> Quick return
                </button>`;
            }
            if (book.is_available) {
                buttons += `<button type="button" class="btn btn-primary-custom btn-sm" onclick="borrowSpecificBook('${book.isbn}')">
                    <i class="bi bi-hand-index"></i> Lend book
                </button>`;
            }
            if (book.is_lost || book.is_damaged) {
                buttons += `<button type="button" class="btn btn-primary-custom btn-sm" onclick="showResolveModal('${book.bookID}', '${book.is_lost ? 'loss' : 'damage'}')">
                    <i class="bi bi-check2-circle"></i> Resolve
                </button>`;
            }

            $('#bookActionFooter').html(buttons);
            $('#bookDetailsModal').modal('show');
        }

        function borrowSpecificBook(isbn) { $('#bookDetailsModal').modal('hide'); showBorrowBookModal(isbn); }

        function loadBorrows() {
            $.get('{{ route("get_book_borrows") }}', { status: 'borrowed' }, function(res) {
                if (res.success) {
                    let html = '';
                    res.borrows.forEach((b, i) => {
                        let name = b.student ? b.student.first_name + ' ' + b.student.last_name : (b.teacher ? b.teacher.first_name : 'Staff');
                        html += `<tr><td>${i+1}</td><td>${name}</td><td>${b.book.book_title}</td><td>${formatDate(b.borrow_date)}</td><td><span class="badge badge-warning">BORROWED</span></td><td><button class="btn btn-xs btn-success" onclick="openReturnModal('${b.borrowID}', '${b.expected_return_date}')">RETURN</button></td></tr>`;
                    });
                    $('#borrowsTableBody').html(html || '<tr><td colspan="6" class="text-center">No active borrows found</td></tr>');
                }
            });
        }

        function formatDate(d) { return d ? new Date(d).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) : '-'; }

        function showBorrowBookModal(isbn = '') {
            $('#borrowForm')[0].reset();
            $('#borrowBookInfo').hide();
            selectedBorrowers = [];
            $('#selectedBorrowersList').empty();
            if (isbn) { $('#borrowISBN').val(isbn); lookupBookByIsbn(isbn); }
            $('#borrowModal').modal('show');
        }

        function lookupBookByIsbn(isbn, autoReturn = false, prefix = 'borrow') {
            $(`#${prefix}IsbnSpinner`).removeClass('d-none');
            $.get('{{ route("get_book_by_isbn") }}', { isbn }, function(res) {
                console.log("ISBN Lookup Response:", res);
                if (res.success) {
                    if (res.multiple) {
                        let html = '<div class="p-2 border mb-2 bg-light rounded"><h6 class="font-weight-bold mb-3 text-primary"><i class="fa fa-copy"></i> Multiple Books Found:</h6>';
                        res.results.forEach(it => {
                            const b = it.book;
                            const cls = (b.class && b.class.class_name) ? b.class.class_name : 'N/A';
                            const sub = (b.subject && b.subject.subject_name) ? b.subject.subject_name : 'N/A';
                            
                            let statusText = 'AVAILABLE';
                            let statusClass = 'badge-success';
                            let borderStyle = 'border-left: 5px solid #28a745 !important;';
                            let canSelect = it.is_available;
                            
                            if (!it.is_available) {
                                if (b.is_lost || b.status === 'Lost') { statusText = 'LOST'; statusClass = 'badge-dark'; borderStyle = 'border-left: 4px solid #6f42c1 !important; opacity: 0.8;'; }
                                else if (b.is_damaged || b.status === 'Damaged') { statusText = 'DAMAGED'; statusClass = 'badge-warning'; borderStyle = 'border-left: 4px solid #fd7e14 !important; opacity: 0.8;'; }
                                else { statusText = 'OCCUPIED'; statusClass = 'badge-danger'; borderStyle = 'border-left: 4px solid #dc3545 !important; opacity: 0.8;'; }
                            }
                            
                            let clickHandler = canSelect ? `displayBookInfo(${JSON.stringify(it).replace(/"/g, '&quot;')}, '${prefix}', ${autoReturn})` : 'void(0)';
                            
                            html += `
                                <div class="p-3 border rounded mb-3 bg-white shadow-sm ${canSelect ? 'hover-select-card' : ''}" 
                                     style="${borderStyle} cursor:${canSelect ? 'pointer' : 'not-allowed'}; position: relative;">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div style="max-width: 70%;">
                                            <strong class="text-dark d-block" style="font-size: 14px;">${b.book_title}</strong>
                                            <small class="text-muted">ISBN: ${b.isbn}</small>
                                        </div>
                                        <span class="badge ${statusClass} px-2 py-1">${statusText}</span>
                                    </div>
                                    <div class="small text-muted mt-2">
                                        <div><i class="fa fa-tag"></i> <strong>Class:</strong> ${cls} | <strong>Subject:</strong> ${sub}</div>
                                        ${!it.is_available && it.borrower ? `<div class="mt-1 text-danger fw-bold"><i class="fa fa-user-clock"></i> With: ${it.borrower.name} (${it.borrower.type.toUpperCase()})</div>` : ''}
                                    </div>
                                    <div class="mt-3">
                                        ${canSelect ? 
                                            `<button class="btn btn-sm btn-primary btn-block shadow-sm" onclick="${clickHandler}">
                                                <i class="fa fa-check"></i> SELECT THIS COPY
                                            </button>` : 
                                            `<button class="btn btn-sm btn-secondary btn-block" disabled>
                                                <i class="fa fa-lock"></i> ${statusText}
                                            </button>`
                                        }
                                    </div>
                                </div>`;
                        });
                        $(`#${prefix}BookInfo`).html(html + '</div>').slideDown();
                    } else {
                        displayBookInfo(res, prefix, autoReturn);
                    }
                }
            }).fail(function(err) {
                $(`#${prefix}BookInfo`).html('<div class="p-2 text-danger small"><i class="fa fa-exclamation-circle"></i> Book not found or invalid ID</div>').show();
                if(autoReturn) Swal.fire('Error', 'Book not found with this ISBN', 'error');
            }).always(function() {
                $(`#${prefix}IsbnSpinner`).addClass('d-none');
            });
        }

        function displayBookInfo(res, prefix, autoReturn) {
            console.log("Displaying Book Info:", res);
            const book = res.book;
            selectedBookID = book.bookID;
            const cls = (book.class && book.class.class_name) ? book.class.class_name : 'N/A';
            const sub = (book.subject && book.subject.subject_name) ? book.subject.subject_name : 'N/A';
            
            // Clear input and hide multiple results if it was a selection
            if (prefix === 'borrow') {
                $(`#borrowISBN`).val(book.isbn); // Keep ISBN but selection is confirmed
            }

            let html = `
                <div class="p-3 border rounded shadow-sm bg-white animate__animated animate__pulse" style="border-left: 8px solid ${res.is_available ? '#28a745' : '#dc3545'} !important; background: #fdfdfd;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="badge badge-success mb-1 shadow-sm px-3"><i class="fa fa-check-circle"></i> CONFIRMED SELECTION</span>
                            <strong class="h5 d-block mb-0 text-primary mt-1">${book.book_title}</strong>
                        </div>
                        <span class="badge ${res.is_available ? 'badge-success' : 'badge-danger'} px-3 py-2">${res.is_available ? 'AVAILABLE' : 'BUSY / OCCUPIED'}</span>
                    </div>
                    <div class="small">
                        <div class="mb-1"><strong>Class:</strong> ${cls} | <strong>Subject:</strong> ${sub}</div>
                        <div class="mb-1"><strong>Author:</strong> ${book.author || 'N/A'} | <strong>ISBN:</strong> ${book.isbn}</div>
                    </div>
                    ${!res.is_available && res.borrower ? `
                        <div class="mt-3 p-2 bg-warning-light rounded border-left border-warning" style="background: #fffdf5; border-left: 3px solid #ffc107 !important;">
                            <small class="d-block text-muted font-weight-bold uppercase" style="font-size: 10px;">CURRENTLY WITH</small>
                            <div class="font-weight-bold text-dark" style="font-size: 13px;">${res.borrower.name}</div>
                            <small class="text-muted">${res.borrower.type.toUpperCase()} | Due: ${formatDate(res.borrower.expected_return_date)}</small>
                        </div>
                    ` : ''}
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <button class="btn btn-xs btn-outline-danger" onclick="deleteBook(${book.bookID}, '${prefix}')">
                            <i class="fa fa-trash"></i> DELETE BOOK
                        </button>
                        <button class="btn btn-xs btn-outline-secondary" onclick="clearBookSelection('${prefix}')">
                            <i class="fa fa-times"></i> REMOVE SELECTION
                        </button>
                    </div>
                </div>`;
            $(`#${prefix}BookInfo`).html(html).slideDown();
            $(`#isBookAvailableForBorrow`).val(res.is_available ? '1' : '0');
            if (autoReturn && res.borrower) openReturnModal(res.borrower.borrowID, res.borrower.expected_return_date);
        }

        function clearBookSelection(prefix) {
            selectedBookID = null;
            $(`#${prefix}ISBN`).val('');
            $(`#${prefix}BookInfo`).slideUp().html('');
            $(`#isBookAvailableForBorrow`).val('0');
        }

        function deleteBook(bookID, prefix) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This book will be permanently deleted from the inventory!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('delete_book') }}/${bookID}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            if (res.success) {
                                Swal.fire('Deleted!', 'The book has been deleted.', 'success');
                                if (prefix === 'details') {
                                    $('#bookDetailsModal').modal('hide');
                                    loadBooks();
                                } else {
                                    clearBookSelection(prefix);
                                }
                            } else {
                                Swal.fire('Error', res.message || 'Could not delete book', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'An error occurred while deleting the book.', 'error');
                        }
                    });
                }
            });
        }

        function searchStudents(search, prefix = '', forcedType = null) {
            const type = forcedType || (prefix ? $(`#${prefix}By`).val() : $('#borrowerType').val());
            const url = type === 'teacher' ? '{{ route("search_teachers") }}' : (type === 'staff' ? '{{ route("search_staff") }}' : '{{ route("get_students") }}');
            const params = { search };
            if (type === 'student') {
                const statusSel = prefix
                    ? $(`#${prefix}EnrollmentStatus`).val()
                    : $('#borrowEnrollmentStatus').val();
                params.enrollment_status = statusSel || 'Active';
            }
            $.get(url, params, function(res) {
                if (res.success) {
                    let html = '';
                    const items = type === 'teacher' ? res.teachers : (type === 'staff' ? res.staff : res.students);
                    if (items && items.length > 0) {
                        items.forEach(it => {
                            let name = it.name || `${it.first_name} ${it.last_name}`;
                            const classLabel = it.class_label ? ` · ${it.class_label}` : '';
                            const enrBadge = (type === 'student' && it.enrollment_status)
                                ? ` <span class="badge badge-secondary">${it.enrollment_status}</span>`
                                : '';
                            const enrollmentID = it.enrollmentID || '';
                            const safeName = name.replace(/'/g, "\\'");
                            html += `<div class="p-2 border-bottom" style="cursor:pointer" onclick="selectStudent(${it.studentID || it.id}, '${safeName}', '${prefix}', '${type}', '${enrollmentID}', '${(it.enrollment_status||'').replace(/'/g, "\\'")}')">
                                        <strong>${name}</strong>${enrBadge}<div class="small text-muted">${it.admission_number || ''}${classLabel}</div>
                                     </div>`;
                        });
                    } else {
                        html = '<div class="p-2 text-muted text-center small">' +
                            (res.message || 'No matches found for this enrollment status / year') +
                            '</div>';
                    }
                    $(`#${prefix ? prefix + 'StudentResults' : 'studentResults'}`).html(html).show();
                }
            });
        }

        function selectStudent(id, name, prefix, type, enrollmentID = null, enrollmentStatus = '') {
            if (prefix) {
                $(`#${prefix}StudentID, #${prefix}TeacherID, #${prefix}StaffID`).val('');
                if (type === 'student') {
                    $(`#${prefix}StudentID`).val(id);
                    $(`#${prefix}EnrollmentID`).val(enrollmentID || '');
                } else if (type === 'teacher') {
                    $(`#${prefix}TeacherID`).val(id);
                } else {
                    $(`#${prefix}StaffID`).val(id);
                }
                $(`#${prefix}StudentSearch`).val(name);
                $(`#${prefix}StudentResults`).hide();
            } else {
                if (!selectedBorrowers.some(b => b.id == id && b.type == type)) {
                    selectedBorrowers.push({
                        id,
                        name,
                        type,
                        enrollmentID: enrollmentID || null,
                        enrollment_status: enrollmentStatus || null
                    });
                    renderBorrowerChips();
                }
                $('#searchStudent').val(''); $('#studentResults').hide();
            }
        }

        function renderBorrowerChips() {
            let html = '';
            selectedBorrowers.forEach((b, i) => {
                const enr = b.enrollment_status ? ` · ${b.enrollment_status}` : '';
                html += `<div class="badge badge-primary p-2 mr-1 mb-1 shadow-sm d-inline-flex align-items-center">
                            <span class="mr-2">${b.name} (${b.type.toUpperCase()}${enr})</span>
                            <i class="fa fa-times-circle cursor-pointer" onclick="removeBorrower(${i})" style="font-size: 14px;"></i>
                         </div>`;
            });
            $('#selectedBorrowersList').html(html);
        }

        function removeBorrower(index) {
            selectedBorrowers.splice(index, 1);
            renderBorrowerChips();
        }

        function toggleBorrowerSearch() {
            const type = $('#borrowerType').val();
            if (!type) {
                $('#borrowerSelectionContainer').hide();
                return;
            }
            $('#borrowerSelectionContainer').show();
            $('#borrowerSearchLabel').text('Search ' + type.charAt(0).toUpperCase() + type.slice(1));
            $('#searchStudent').attr('placeholder', 'Enter ' + type + ' name...').val('');
            $('#studentResults').hide();
            if (type === 'student') {
                $('#enrollmentStatusWrap').show();
            } else {
                $('#enrollmentStatusWrap').hide();
            }
        }

        function saveBorrow() {
            if ($('#isBookAvailableForBorrow').val() === '0') { Swal.fire('Error', 'Book is currently unavailable', 'error'); return; }
            if (selectedBorrowers.length === 0) { Swal.fire('Error', 'Please select at least one borrower', 'warning'); return; }
            const expectedReturnDate = $('#expectedReturnDate').val();
            if (!expectedReturnDate) { Swal.fire('Error', 'Please select an expected return date', 'warning'); return; }

            $('#saveBorrowBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> SAVING...');
            $.post('{{ route("borrow_book") }}', {
                _token: '{{ csrf_token() }}',
                bookID: selectedBookID,
                isbn: $('#borrowISBN').val(),
                borrower_ids: selectedBorrowers.map(b => b.id),
                borrower_types: selectedBorrowers.map(b => b.type),
                borrower_enrollment_ids: selectedBorrowers.map(b => b.enrollmentID || null),
                expected_return_date: expectedReturnDate
            }, function(res) {
                $('#saveBorrowBtn').prop('disabled', false).html('<i class="fa fa-save"></i> SAVE');
                if (res.success) {
                    Swal.fire({ icon: 'success', title: 'Borrowed', text: res.message, timer: 2000, showConfirmButton: false });
                    $('#borrowModal').modal('hide');
                    loadBooks();
                    loadBorrows();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }).fail(() => {
                $('#saveBorrowBtn').prop('disabled', false).html('<i class="fa fa-save"></i> SAVE');
                Swal.fire('Error', 'Server connection failed', 'error');
            });
        }

        function submitReturn() {
            const borrowID = $('#returnBorrowID').val();
            const actualDate = $('#actualReturnDate').val();
            if(!borrowID || !actualDate) { Swal.fire('Error', 'Missing required data', 'warning'); return; }
            $.post(`{{ url('return_book') }}/${borrowID}`, { _token: '{{ csrf_token() }}', return_date: actualDate }, function(res) {
                if(res.success) {
                    Swal.fire({ icon: 'success', title: 'Returned', text: 'Book returned successfully', timer: 2000, showConfirmButton: false });
                    $('#returnModal').modal('hide'); $('#bookDetailsModal').modal('hide');
                    loadBooks(); loadBorrows();
                } else Swal.fire('Error', res.message, 'error');
            });
        }

        function hasBookFilterApplied() {
            return Boolean(
                $('#filterClass').val() ||
                $('#filterSubject').val() ||
                $('#filterStatus').val() ||
                String($('#searchBook').val() || '').trim()
            );
        }

        function startBulkBookSelection() {
            if (!hasBookFilterApplied()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Filter books first',
                    text: 'Choose Class, Subject, Status, or enter a search keyword before editing book details in bulk.',
                    confirmButtonColor: '#940000'
                });
                return;
            }

            const filtered = getCurrentlyFilteredBooks();
            if (!filtered.length) {
                Swal.fire('No Books', 'No books match the current filters.', 'info');
                return;
            }

            bulkBookSelectionMode = true;
            bulkSelectedBookIDs.clear();
            filtered.forEach(book => bulkSelectedBookIDs.add(Number(book.bookID)));
            $('#bookBulkEditBar').removeClass('d-none');
            $('#bulkEditBookDetailsBtn').prop('disabled', true);
            renderBooksGrid(allBooks, $('#filterStatus').val());
        }

        function stopBulkBookSelection() {
            bulkBookSelectionMode = false;
            bulkSelectedBookIDs.clear();
            $('#bookBulkEditBar').addClass('d-none');
            $('#bulkEditBookDetailsBtn').prop('disabled', false);
            renderBooksGrid(allBooks, $('#filterStatus').val());
        }

        function selectAllFilteredBooks(render = true) {
            bulkSelectedBookIDs.clear();
            getCurrentlyFilteredBooks().forEach(book => {
                bulkSelectedBookIDs.add(Number(book.bookID));
            });
            if (render) {
                renderBooksGrid(allBooks, $('#filterStatus').val());
            } else {
                updateBulkBookSelectionUi();
            }
        }

        function toggleBulkBookSelection(bookID) {
            if (!bulkBookSelectionMode) return;
            const id = Number(bookID);
            if (bulkSelectedBookIDs.has(id)) {
                bulkSelectedBookIDs.delete(id);
            } else {
                bulkSelectedBookIDs.add(id);
            }
            renderBooksGrid(allBooks, $('#filterStatus').val());
        }

        function updateBulkBookSelectionUi() {
            const count = bulkSelectedBookIDs.size;
            $('#bookBulkSelectionCount').text(count + ' selected');
            $('#openBulkBookEditModalBtn').prop('disabled', count === 0);
        }

        function openBulkBookEditModal() {
            const selectedBooks = allBooks.filter(book => bulkSelectedBookIDs.has(Number(book.bookID)));
            if (!selectedBooks.length) {
                Swal.fire('Select Books', 'Select at least one book to edit.', 'warning');
                return;
            }

            const first = selectedBooks[0];
            const bookType = first.book_type || (first.classID ? 'Class' : 'Other');

            $('#bookForm')[0].reset();
            $('#bookID').val('');
            $('#bookType').val(bookType);
            $('#bookClassID').val(first.classID || '');
            $('#bookTitle').val(first.book_title || '');
            $('#bookAuthor').val(first.author || '');
            $('#bookPublisher').val(first.publisher || '');
            $('#bookPublicationYear').val(first.publication_year || '');
            $('#bookDescription').val(first.description || '');

            toggleBookTypeFields();
            if (bookType === 'Class' && first.classID) {
                getSubjects(first.classID, first.subjectID);
            } else {
                $('#bookSubjectID').html('<option value="">Select Subject</option>');
            }

            $('#bookEntriesSection').addClass('d-none');
            $('#bookStatusDiv').hide();
            $('#bulkBookEditNotice').removeClass('d-none');
            $('#bulkBookEditModalCount').text(selectedBooks.length);
            $('#bookModalTitle').html('<i class="fa fa-pencil"></i> Edit Selected Book Details');
            $('#saveBooksBtn, #saveBookBtn').addClass('d-none');
            $('#saveBulkBookDetailsBtn').removeClass('d-none').prop('disabled', false)
                .html('<i class="fa fa-save"></i> Update Selected Books');
            $('#bookModal').modal('show');
        }

        function saveBulkBookDetails() {
            const bookIDs = Array.from(bulkSelectedBookIDs);
            const bookType = $('#bookType').val();
            const title = String($('#bookTitle').val() || '').trim();

            if (!bookIDs.length) {
                Swal.fire('Select Books', 'No books are selected.', 'warning');
                return;
            }
            if (!title) {
                Swal.fire('Required', 'Book title is required.', 'warning');
                return;
            }
            if (bookType === 'Class' && (!$('#bookClassID').val() || !$('#bookSubjectID').val())) {
                Swal.fire('Required', 'Class and Subject are required for a Class Book.', 'warning');
                return;
            }

            Swal.fire({
                icon: 'question',
                title: 'Update selected books?',
                html: 'Update details for <strong>' + bookIDs.length + '</strong> selected book(s)?' +
                    '<br><small>Unique IDs and circulation records will not change.</small>',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Update All Selected'
            }).then(function(result) {
                if (!result.isConfirmed) return;

                const $button = $('#saveBulkBookDetailsBtn');
                $button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');

                $.ajax({
                    url: '{{ route("bulk_update_book_details") }}',
                    type: 'POST',
                    contentType: 'application/json',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: JSON.stringify({
                        bookIDs: bookIDs,
                        book_type: bookType,
                        classID: $('#bookClassID').val() || null,
                        subjectID: $('#bookSubjectID').val() || null,
                        book_title: title,
                        author: $('#bookAuthor').val() || null,
                        publisher: $('#bookPublisher').val() || null,
                        publication_year: $('#bookPublicationYear').val() || null,
                        description: $('#bookDescription').val() || null
                    })
                }).done(function(res) {
                    if (!res.success) {
                        Swal.fire('Error', res.message || 'Failed to update books.', 'error');
                        return;
                    }

                    $('#bookModal').modal('hide');
                    bulkBookSelectionMode = false;
                    bulkSelectedBookIDs.clear();
                    $('#bookBulkEditBar').addClass('d-none');
                    $('#bulkEditBookDetailsBtn').prop('disabled', false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        text: res.message,
                        confirmButtonColor: '#940000'
                    });
                    loadBooks();
                }).fail(function(xhr) {
                    Swal.fire(
                        'Error',
                        (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to update selected books.',
                        'error'
                    );
                }).always(function() {
                    $button.prop('disabled', false)
                        .html('<i class="fa fa-save"></i> Update Selected Books');
                });
            });
        }

        function showAddBookModal() {
            $('#bookForm')[0].reset();
            $('#bookID').val('');
            $('#bookCopyQuantity').val('');
            $('#bookCopyGroup').val('');
            $('#uniqueIdCountLabel').text('(0)');
            $('#isbnList').html('<div class="text-muted small py-3 text-center">Weka Quantity na Group ili Unique ID zijazwe automatically.</div>');
            $('#bookEntriesSection').removeClass('d-none');
            $('#bookModalTitle').html('<i class="fa fa-book"></i> Add New Book Entries');
            $('#saveBooksBtn').removeClass('d-none');
            $('#saveBookBtn, #saveBulkBookDetailsBtn').addClass('d-none');
            $('#bulkBookEditNotice').addClass('d-none');
            $('#bookStatusDiv').hide();
            $('#bookModal').modal('show');
        }

        function updateUniqueIdCountLabel() {
            const count = $('#isbnList .isbn-input').length;
            $('#uniqueIdCountLabel').text('(' + count + ')');
        }

        function generateUniqueIdsFromQuantityGroup(showAlertOnInvalid) {
            const qty = parseInt($('#bookCopyQuantity').val(), 10);
            const group = String($('#bookCopyGroup').val() || '').trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
            $('#bookCopyGroup').val(group);

            if (!qty || qty < 1 || !group) {
                if (showAlertOnInvalid) {
                    Swal.fire('Required', 'Weka Quantity na Group (mfano Quantity=200, Group=A).', 'warning');
                }
                return;
            }
            if (qty > 2000) {
                Swal.fire('Limit', 'Quantity haitakiwi kuzidi 2000.', 'warning');
                return;
            }

            const fragment = document.createDocumentFragment();
            const wrap = document.createElement('div');
            for (let i = 1; i <= qty; i++) {
                const uniqueId = i + '/' + qty + '-' + group;
                wrap.insertAdjacentHTML('beforeend', getIsbnRowHtml(true, uniqueId, i));
            }
            while (wrap.firstChild) fragment.appendChild(wrap.firstChild);
            $('#isbnList').empty().append(fragment);
            updateUniqueIdCountLabel();

            if (showAlertOnInvalid) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: qty + ' Unique IDs generated (' + '1/' + qty + '-' + group + ' …)',
                    showConfirmButton: false,
                    timer: 2500
                });
            }
        }

        function addIsbnRow() {
            const qty = parseInt($('#bookCopyQuantity').val(), 10) || $('#isbnList .isbn-input').length + 1;
            const group = String($('#bookCopyGroup').val() || 'A').trim().toUpperCase() || 'A';
            const nextNo = $('#isbnList .isbn-input').length + 1;
            const uniqueId = nextNo + '/' + qty + '-' + group;
            // Replace empty placeholder message if present
            if (!$('#isbnList .isbn-input').length) {
                $('#isbnList').empty();
            }
            $('#isbnList').append(getIsbnRowHtml(true, uniqueId, nextNo));
            updateUniqueIdCountLabel();
        }

        function getIsbnRowHtml(withRemove = false, value = '', index = null) {
            const label = index != null ? ('Unique ID #' + index) : 'Unique ID';
            const safeVal = (value || '').replace(/"/g, '&quot;');
            return `<div class="row align-items-end isbn-row mb-2">
                <div class="${withRemove ? 'col-md-10' : 'col-md-12'}">
                    <label class="form-label font-weight-bold">${label} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control isbn-input" value="${safeVal}" placeholder="e.g. 1/200-A" required>
                </div>
                ${withRemove ? `<div class="col-md-2 text-right"><button type="button" class="btn btn-danger btn-sm remove-isbn-btn"><i class="fa fa-trash"></i></button></div>` : ''}
            </div>`;
        }

        function showDamagedBookModal() {
            $('#damagedForm')[0].reset();
            $('#damagedBookInfo').hide();
            $('#damagedStudentSection').hide();
            $('#damagedModal').modal('show');
        }

        function showLostBookModal() {
            $('#lostForm')[0].reset();
            $('#lostBookInfo').hide();
            $('#lostStudentSection').hide();
            $('#lostModal').modal('show');
        }

        function toggleIncidentBy(prefix) {
            const val = $(`#${prefix}By`).val();
            if (val === 'other') $(`#${prefix}StudentSection`).slideUp();
            else $(`#${prefix}StudentSection`).slideDown();
            $(`#${prefix}SearchLabel`).text('Search ' + val.charAt(0).toUpperCase() + val.slice(1));
            $(`#${prefix}StudentID, #${prefix}TeacherID, #${prefix}StaffID, #${prefix}EnrollmentID`).val('');
            $(`#${prefix}StudentSearch`).val('').attr('placeholder', 'Search ' + val + ' name...');
            if (val === 'student') {
                $(`#${prefix}EnrollmentStatusWrap`).show();
            } else {
                $(`#${prefix}EnrollmentStatusWrap`).hide();
            }
        }

        function saveDamagedBook() {
            const isbn = $('#damagedIsbn').val();
            const damaged_by = $('#damagedBy').val();
            const studentID = $('#damagedStudentID').val();
            const teacherID = $('#damagedTeacherID').val();
            const staffID = $('#damagedStaffID').val();
            const enrollmentID = $('#damagedEnrollmentID').val();
            if(!isbn) { Swal.fire('Error', 'ISBN is required', 'warning'); return; }
            $.post('{{ route("store_book_damage") }}', { _token: '{{ csrf_token() }}', isbn, bookID: selectedBookID, damaged_by, studentID, teacherID, staffID, enrollmentID, notes: $('#damagedReason').val() }, function(res) {
                if(res.success) { Swal.fire('Saved', 'Damage recorded', 'success'); $('#damagedModal').modal('hide'); loadBooks(); }
                else Swal.fire('Error', res.message, 'error');
            });
        }

        function saveLostBook() {
            const isbn = $('#lostIsbn').val();
            const lost_by = $('#lostBy').val();
            const studentID = $('#lostStudentID').val();
            const teacherID = $('#lostTeacherID').val();
            const staffID = $('#lostStaffID').val();
            const enrollmentID = $('#lostEnrollmentID').val();
            if(!isbn) { Swal.fire('Error', 'ISBN is required', 'warning'); return; }
            $.post('{{ route("store_book_loss") }}', { _token: '{{ csrf_token() }}', isbn, bookID: selectedBookID, lost_by, studentID, teacherID, staffID, enrollmentID, notes: $('#lostReason').val() }, function(res) {
                if(res.success) { Swal.fire('Saved', 'Loss recorded', 'success'); $('#lostModal').modal('hide'); loadBooks(); }
                else Swal.fire('Error', res.message, 'error');
            });
        }

        function saveBooks() {
            let isbns = [];
            $('.isbn-input').each(function() {
                const v = String($(this).val() || '').trim();
                if (v) isbns.push(v);
            });
            if (isbns.length === 0 || !$('#bookTitle').val()) {
                Swal.fire('Error', 'Title and at least one Unique ID are required. Weka Quantity + Group kisha Generate.', 'warning');
                return;
            }
            // Guard against accidental duplicates before submit
            const uniqueSet = new Set(isbns.map(v => v.toUpperCase()));
            if (uniqueSet.size !== isbns.length) {
                Swal.fire('Error', 'Kuna Unique ID zinazorudiwa. Hakikisha kila ID ni unique.', 'warning');
                return;
            }
            $('#saveBooksBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
            $.post('{{ route("store_book") }}', {
                _token: '{{ csrf_token() }}', book_type: $('#bookType').val(), classID: $('#bookClassID').val(), subjectID: $('#bookSubjectID').val(),
                book_title: $('#bookTitle').val(), author: $('#bookAuthor').val(), publisher: $('#bookPublisher').val(),
                publication_year: $('#bookPublicationYear').val(), description: $('#bookDescription').val(), isbns
            }, function(res) {
                $('#saveBooksBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Save All');
                if(res.success) { Swal.fire('Saved', 'Books added successfully', 'success'); $('#bookModal').modal('hide'); loadBooks(); }
                else Swal.fire('Error', res.message, 'error');
            }).fail(function(xhr) {
                $('#saveBooksBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Save All');
                Swal.fire('Error', (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to save books', 'error');
            });
        }

        function saveBook() {
            const bookID = $('#bookID').val();
            $.post('{{ url("update_book") }}/' + bookID, {
                _token: '{{ csrf_token() }}', book_type: $('#bookType').val(), classID: $('#bookClassID').val(), subjectID: $('#bookSubjectID').val(),
                book_title: $('#bookTitle').val(), author: $('#bookAuthor').val(), publisher: $('#bookPublisher').val(),
                publication_year: $('#bookPublicationYear').val(), description: $('#bookDescription').val(), status: $('#bookStatus').val(),
                isbn: $('.isbn-input').first().val()
            }, function(res) {
                if(res.success) { Swal.fire('Updated', 'Book updated successfully', 'success'); $('#bookModal').modal('hide'); loadBooks(); }
                else Swal.fire('Error', res.message, 'error');
            });
        }

        function showResolveModal(bookID, type) {
            const book = allBooks.find(b => b.bookID == bookID);
            if (!book) return;
            $('#resolveBookID').val(book.bookID);
            $('#resolveIncidentType').val(type);
            $('#resolveIncidentID').val(type === 'loss' ? book.loss_info.lossID : book.damage_info.damageID);
            $('#resolutionMethod').val('returned');
            $('#resolveNotes').val(''); $('#replacementIsbn').val(''); $('#paymentAmount').val('');
            toggleResolutionFields(); $('#bookDetailsModal').modal('hide'); $('#resolveIncidentModal').modal('show');
        }

        function editBook(bookID) {
            const book = allBooks.find(b => b.bookID == bookID);
            if (!book) return;
            $('#bookForm')[0].reset();
            $('#bookID').val(book.bookID); $('#bookType').val(book.book_type); $('#bookClassID').val(book.classID);
            $('#bookTitle').val(book.book_title); $('#bookAuthor').val(book.author);
            $('#bookPublisher').val(book.publisher); $('#bookPublicationYear').val(book.publication_year);
            $('#bookDescription').val(book.description); $('#bookStatus').val(book.status);
            if (book.classID) getSubjects(book.classID, book.subjectID);
            $('#isbnList').html(`<div class="row isbn-row mb-2"><div class="col-12"><label class="form-label font-weight-bold">ISBN</label><input type="text" class="form-control isbn-input" value="${book.isbn}" required></div></div>`);
            $('#bookEntriesSection').addClass('d-none'); $('#bookModalTitle').text('Edit Book');
            $('#saveBooksBtn, #saveBulkBookDetailsBtn').addClass('d-none'); $('#saveBookBtn').removeClass('d-none');
            $('#bulkBookEditNotice').addClass('d-none');
            $('#bookStatusDiv').show(); $('#bookDetailsModal').modal('hide'); $('#bookModal').modal('show');
        }

        function getSubjects(classID, selectedID = null) {
            $.get('{{ route("get_subjects_by_class") }}', { classID }, function(res) {
                if(res.success) {
                    let html = '<option value="">Select Subject</option>';
                    res.subjects.forEach(s => { html += `<option value="${s.subjectID}" ${selectedID == s.subjectID ? 'selected' : ''}>${s.subject_name}</option>`; });
                    $('#bookSubjectID').html(html);
                }
            });
        }

        function toggleResolutionFields() {
            const method = $('#resolutionMethod').val();
            $('#replacementIsbnSection').toggleClass('d-none', method !== 'replacenew');
            $('#paymentAmountSection').toggleClass('d-none', method !== 'cash');
        }

        function submitResolution() {
            const type = $('#resolveIncidentType').val();
            const method = $('#resolutionMethod').val();
            if (method === 'replacenew' && !$('#replacementIsbn').val()) { Swal.fire('Error', 'New ISBN is required for replacement', 'warning'); return; }
            if (method === 'cash' && !$('#paymentAmount').val()) { Swal.fire('Error', 'Payment amount is required', 'warning'); return; }
            $.post('{{ route("resolve_book_incident") }}', {
                _token: '{{ csrf_token() }}', incident_type: type, incidentID: $('#resolveIncidentID').val(), bookID: $('#resolveBookID').val(),
                method, replacement_isbn: $('#replacementIsbn').val(), amount: $('#paymentAmount').val(), notes: $('#resolveNotes').val()
            }, function(res) {
                if(res.success) { Swal.fire('Resolved', 'Incident has been resolved', 'success'); $('#resolveIncidentModal').modal('hide'); loadBooks(); }
                else Swal.fire('Error', res.message, 'error');
            });
        }

        function toggleBookTypeFields() {
            const type = $('#bookType').val();
            if (type === 'Other') {
                $('#classSelectionDiv, #subjectSelectionDiv').slideUp();
                $('#bookClassID, #bookSubjectID').val('').prop('required', false);
            } else {
                $('#classSelectionDiv, #subjectSelectionDiv').slideDown();
                $('#bookClassID, #bookSubjectID').prop('required', true);
            }
        }

        // Global exports
        window.openBookDetails = openBookDetails;
        window.toggleBulkBookSelection = toggleBulkBookSelection;
        window.openReturnModal = (id, date) => { $('#returnBorrowID').val(id); $('#returnExpectedDate').text(formatDate(date)); $('#returnModal').modal('show'); };
        window.loadBooks = loadBooks;
        window.showBorrowBookModal = showBorrowBookModal;
        window.showAddBookModal = showAddBookModal;
        window.showDamagedBookModal = showDamagedBookModal;
        window.showLostBookModal = showLostBookModal;
        window.borrowSpecificBook = borrowSpecificBook;
        window.selectStudent = selectStudent;
        window.lookupBookByIsbn = lookupBookByIsbn;
        window.saveBorrow = saveBorrow;
        window.submitReturn = submitReturn;
        window.saveBooks = saveBooks;
        window.saveBook = saveBook;
        window.saveDamagedBook = saveDamagedBook;
        window.saveLostBook = saveLostBook;
        window.showResolveModal = showResolveModal;
        window.editBook = editBook;
        window.toggleResolutionFields = toggleResolutionFields;
        window.submitResolution = submitResolution;
        window.toggleIncidentBy = toggleIncidentBy;
        window.toggleBorrowerSearch = toggleBorrowerSearch;
        window.toggleBookTypeFields = toggleBookTypeFields;
        window.displayBookInfo = displayBookInfo;
        window.clearBookSelection = clearBookSelection;
        window.deleteBook = deleteBook;
        window.getSubjects = getSubjects;
        window.removeBorrower = removeBorrower;
        window.exportLibraryPdf = exportLibraryPdf;

        initLibrary();
    })();
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('inventoryChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Borrowed', 'Lost', 'Damaged'],
                    datasets: [{
                        data: [{{ $availableBooks }}, {{ $issuedBooks }}, {{ $lostBooks }}, {{ $damagedBooks }}],
                        backgroundColor: ['#28a745', '#ffc107', '#6f42c1', '#fd7e14'],
                        borderWidth: 0
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } } }
                }
            });
        }
    });
</script>
@endpush
