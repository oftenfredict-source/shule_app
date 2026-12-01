<style>
    .sx-sys-page,
    .sx-sys-page .btn,
    .sx-sys-page .form-control,
    .sx-sys-page .form-select,
    .sx-sys-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-sys-page .fa { font-family: FontAwesome !important; }
    .sx-sys-page,
    .sx-sys-page label,
    .sx-sys-page p,
    .sx-sys-page small,
    .sx-sys-page .text-muted,
    .sx-sys-page strong,
    .sx-sys-page h2,
    .sx-sys-page h3,
    .sx-sys-page h5,
    .sx-sys-page td,
    .sx-sys-page th { color: #000; }

    .sx-sys-page .btn,
    .sx-sys-page .form-control,
    .sx-sys-page .form-select,
    .sx-sys-page .card,
    .sx-sys-page .alert,
    .sx-sys-page .badge { border-radius: 0 !important; }

    .sx-sys-toolbar,
    .sx-sys-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-sys-toolbar { padding: 1rem 1.15rem; }
    .sx-sys-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-sys-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-sys-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-sys-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }

    .sx-sys-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-sys-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-sys-panel-head > strong > i { color: #940000; }
    .sx-sys-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-sys-panel-body.no-pad { padding: 0; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom,
    .sx-sys-page .btn-primary {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover,
    .sx-sys-page .btn-primary:hover {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-sys-page .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-sys-page .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-sys-page .btn-outline-danger,
    .sx-sys-page .btn-outline-primary,
    .sx-sys-page .btn-outline-secondary {
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-sys-page .btn-outline-primary {
        color: #940000 !important; border-color: #940000 !important; background: #fff !important;
    }
    .sx-sys-page .btn-outline-primary:hover {
        background: #940000 !important; color: #fff !important;
    }
    .sx-sys-page .btn-outline-danger {
        color: #940000 !important; border-color: #940000 !important; background: #fff !important;
    }
    .sx-sys-page .btn-outline-danger:hover {
        background: #940000 !important; color: #fff !important;
    }
    .sx-sys-page .btn-outline-secondary {
        color: #000 !important; border-color: #ddd !important; background: #fff !important;
    }
    .sx-sys-page .btn-outline-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }

    .sx-sys-page .form-control:focus,
    .sx-sys-page .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }
    .sx-sys-page .form-check-input:checked {
        background-color: #940000; border-color: #940000;
    }
    .sx-sys-page .form-label { font-weight: 600; color: #000; }

    .sx-sys-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-sys-page .table td { vertical-align: middle; border-color: #eee; }

    .sx-sys-alert,
    .sx-sys-page .alert {
        border: 1px solid #f0e4e4 !important;
        border-left: 4px solid #940000 !important;
        background: #fff5f5 !important;
        color: #000 !important;
        border-radius: 0 !important;
    }
    .sx-sys-page .alert-success {
        border-left-color: #28a745 !important;
        background: #f0fff4 !important;
        border-color: #c3e6cb !important;
    }
    .sx-sys-page .alert-danger {
        border-left-color: #940000 !important;
    }

    .sx-sys-stat {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        padding: 1rem 1.1rem;
        height: 100%;
        margin-bottom: 0;
    }
    .sx-sys-stat .label {
        font-size: 0.78rem; color: #000; text-transform: uppercase;
        letter-spacing: .04em; font-weight: 700; margin: 0;
    }
    .sx-sys-stat .value {
        font-size: 1.55rem; font-weight: 800; color: #940000; margin-top: 0.35rem; line-height: 1.2;
    }
    .sx-sys-stat .hint { font-size: 0.78rem; color: #000; margin-top: 0.35rem; opacity: 0.75; }

    .sx-sys-badge {
        display: inline-block; padding: 0.3em 0.65em; font-size: 0.72rem;
        font-weight: 800; text-transform: uppercase; letter-spacing: .02em;
        border: 1px solid transparent;
    }
    .sx-sys-badge.open, .sx-sys-badge.in_progress { background: #fff5f5; color: #940000; border-color: #f0e4e4; }
    .sx-sys-badge.waiting { background: #fff8e6; color: #856404; border-color: #ffe8a1; }
    .sx-sys-badge.resolved, .sx-sys-badge.closed { background: #e8f5ee; color: #0f5132; border-color: #c3e6cb; }
    .sx-sys-badge.online { background: #e8f5ee; color: #0f5132; border-color: #c3e6cb; }
    .sx-sys-badge.offline { background: #f5f5f5; color: #000; border-color: #ddd; }
    .sx-sys-badge.urgent, .sx-sys-badge.high { background: #fff5f5; color: #940000; border-color: #f0e4e4; }
    .sx-sys-badge.normal, .sx-sys-badge.low { background: #f5f5f5; color: #000; border-color: #ddd; }

    .sx-sys-muted { color: #000; opacity: 0.7; }
    .sx-sys-reply {
        border: 1px solid #f0e4e4; border-left: 4px solid #940000;
        padding: 0.85rem 1rem; margin-bottom: 0.75rem; background: #fff;
    }
    .sx-sys-reply .meta { font-size: 0.78rem; color: #000; margin-bottom: 0.4rem; opacity: 0.75; }

    .sx-sys-nav {
        display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.85rem;
    }
    .sx-sys-nav a {
        display: inline-block; padding: 0.35rem 0.7rem; border: 1px solid #ddd;
        background: #fff; color: #000 !important; text-decoration: none; font-size: 0.8rem; font-weight: 700;
    }
    .sx-sys-nav a:hover { border-color: #940000; color: #940000 !important; background: #fff5f5; }
    .sx-sys-nav a.active { background: #940000; border-color: #940000; color: #fff !important; }

    .sx-sys-switch-row {
        border: 1px solid #f0e4e4; background: #fafafa; padding: 0.9rem 1rem; margin-bottom: 0.75rem;
    }
    .sx-sys-switch-row:last-child { margin-bottom: 0; }
    .sx-sys-meta-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 0.85rem;
    }
    .sx-sys-meta-grid .meta-label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; opacity: 0.7; }
    .sx-sys-meta-grid .meta-value { font-weight: 700; margin-top: 0.15rem; }
</style>
