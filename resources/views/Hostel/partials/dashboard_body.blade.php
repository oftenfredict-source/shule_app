@php
    $roleLabel = implode(' & ', $block->my_roles ?? []) ?: 'Hostel supervisor';
    $firstName = trim(explode(' ', (string) ($who['name'] ?? ''))[0] ?? '') ?: 'there';
    $healthyStudents = $students->filter(fn ($s) => empty($s['sick']))->values();
    $blockTypeLabel = ($block->block_type ?? '') === 'with_rooms' ? 'With rooms' : (($block->block_type ?? '') === 'without_rooms' ? 'Open dormitory' : '—');
    $initials = function ($name) {
        $parts = preg_split('/\s+/', trim((string) $name));
        return strtoupper(mb_substr($parts[0] ?? '?', 0, 1).mb_substr($parts[count($parts) - 1] ?? '', 0, 1));
    };
    $thisIsMe = function (?array $p) use ($who) {
        return $p && $p['type'] === $who['type'] && (int) $p['id'] === (int) $who['id'];
    };
@endphp

<style>
    .hd-page {
        --hd-ink: #000;
        --hd-muted: #3f3f46;
        --hd-card: #fff;
        --hd-line: #e7e0e0;
        --hd-soft: #fff7f7;
        --hd-maroon: #940000;
        --hd-maroon-dark: #6f0000;
        --hd-field: #fff;
        font-family: "Century Gothic", Arial, sans-serif;
        color: var(--hd-ink);
    }
    html[data-sx-theme="dark"] .hd-page,
    html[data-bs-theme="dark"] .hd-page {
        --hd-ink: #f1f1f1;
        --hd-muted: #b9bec7;
        --hd-card: #1f232b;
        --hd-line: #343a46;
        --hd-soft: #2a1f22;
        --hd-field: #161a21;
    }
    .hd-page, .hd-page * { box-sizing: border-box; }
    .hd-page h1, .hd-page h2, .hd-page h3, .hd-page h4, .hd-page h5, .hd-page p, .hd-page span, .hd-page div,
    .hd-page label, .hd-page td, .hd-page th, .hd-page small, .hd-page li, .hd-page a:not(.hd-btn) {
        color: var(--hd-ink);
    }
    .hd-page .hd-muted, .hd-page .hd-muted * { color: var(--hd-muted) !important; }

    /* Hero */
    .hd-hero {
        background: linear-gradient(135deg, #940000 0%, #5c0000 100%);
        border-radius: 14px; padding: 22px 26px; margin-bottom: 20px;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
        box-shadow: 0 10px 28px rgba(148, 0, 0, .25);
    }
    html body .hd-page .hd-hero, html body .hd-page .hd-hero * { color: #fff !important; -webkit-text-fill-color: #fff !important; }
    .hd-hero .hd-hello { font-size: 1.45rem; font-weight: 700; margin: 4px 0; }
    .hd-hero .hd-sub { opacity: .9; font-size: .92rem; }
    .hd-hero .hd-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .hd-chip {
        display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 999px;
        background: rgba(255, 255, 255, .18); font-size: .8rem; font-weight: 700;
    }
    .hd-hero .hd-hero-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }

    /* Buttons */
    .hd-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer;
        border: 1px solid transparent; border-radius: 8px; padding: 8px 16px; font-weight: 700; font-size: .85rem;
        text-decoration: none; line-height: 1.2; transition: filter .15s, transform .05s;
    }
    .hd-btn:hover { filter: brightness(1.08); text-decoration: none; }
    .hd-btn:active { transform: translateY(1px); }
    .hd-btn:disabled { opacity: .5; cursor: not-allowed; }
    html body .hd-page .hd-btn-primary, html body .hd-page .hd-btn-primary * { background: #940000; border-color: #6f0000; color: #fff !important; -webkit-text-fill-color: #fff !important; }
    html body .hd-page .hd-btn-light { background: #fff; border-color: #fff; }
    html body .hd-page .hd-btn-light, html body .hd-page .hd-btn-light * { color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    html body .hd-page .hd-btn-green, html body .hd-page .hd-btn-green * { background: #15803d; border-color: #166534; color: #fff !important; -webkit-text-fill-color: #fff !important; }
    html body .hd-page .hd-btn-blue, html body .hd-page .hd-btn-blue * { background: #1d4ed8; border-color: #1e40af; color: #fff !important; -webkit-text-fill-color: #fff !important; }
    html body .hd-page .hd-btn-ghost { background: transparent; border-color: #940000; }
    html body .hd-page .hd-btn-ghost, html body .hd-page .hd-btn-ghost * { color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    html[data-sx-theme="dark"] body .hd-page .hd-btn-ghost, html[data-sx-theme="dark"] body .hd-page .hd-btn-ghost *,
    html[data-bs-theme="dark"] body .hd-page .hd-btn-ghost, html[data-bs-theme="dark"] body .hd-page .hd-btn-ghost * { color: #ff9b9b !important; -webkit-text-fill-color: #ff9b9b !important; }
    html[data-sx-theme="dark"] body .hd-page .hd-btn-ghost, html[data-bs-theme="dark"] body .hd-page .hd-btn-ghost { border-color: #ff9b9b; }
    .hd-btn-sm { padding: 5px 10px; font-size: .78rem; border-radius: 6px; }

    /* Stats */
    .hd-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(178px, 1fr)); gap: 14px; margin-bottom: 20px; }
    .hd-stat {
        background: var(--hd-card); border: 1px solid var(--hd-line); border-radius: 12px; padding: 16px 18px;
        display: flex; gap: 14px; align-items: center; box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
    }
    .hd-stat .hd-ico {
        width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem; background: #fdecec; flex: 0 0 46px;
    }
    .hd-stat .hd-ico i { line-height: 1; }
    html body .hd-page .hd-stat .hd-ico, html body .hd-page .hd-stat .hd-ico * { color: #940000 !important; }
    .hd-title i, .hd-chip i, .hd-btn i, .hd-empty .hd-big i { margin-right: 6px; }
    .hd-empty .hd-big { font-size: 1.8rem; color: #940000; }
    .hd-empty .hd-big i { margin-right: 0; }
    .hd-stat.hd-warn .hd-ico { background: #fdecec; }
    html body .hd-page .hd-stat.hd-warn .hd-ico, html body .hd-page .hd-stat.hd-warn .hd-ico * { color: #b91c1c !important; }
    .hd-stat.hd-ok .hd-ico { background: #e7f6ec; }
    html body .hd-page .hd-stat.hd-ok .hd-ico, html body .hd-page .hd-stat.hd-ok .hd-ico * { color: #15803d !important; }
    .hd-stat.hd-info .hd-ico { background: #e8f0fe; }
    html body .hd-page .hd-stat.hd-info .hd-ico, html body .hd-page .hd-stat.hd-info .hd-ico * { color: #1d4ed8 !important; }
    .hd-stat .hd-num { font-size: 1.7rem; font-weight: 800; line-height: 1.1; }
    .hd-stat .hd-lbl { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    .hd-stat .hd-note { font-size: .78rem; }
    .hd-bar { height: 6px; background: var(--hd-line); border-radius: 99px; overflow: hidden; margin-top: 6px; }
    .hd-bar > i { display: block; height: 100%; background: #940000; border-radius: 99px; }

    /* Cards */
    .hd-grid { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); gap: 20px; margin-bottom: 20px; }
    @media (max-width: 991px) { .hd-grid { grid-template-columns: minmax(0, 1fr); } }
    .hd-card { background: var(--hd-card); border: 1px solid var(--hd-line); border-radius: 12px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, .04); }
    .hd-grid .hd-card { margin-bottom: 0; }
    .hd-card-head {
        background: #940000; padding: 12px 18px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;
    }
    html body .hd-page .hd-card-head,
    html body .hd-page .hd-card-head *:not(.hd-btn):not(.hd-btn *):not(input):not(.hd-roll-session):not(.hd-roll-session *) {
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .hd-card-head .hd-title { font-weight: 700; font-size: .98rem; }
    .hd-card-head input {
        border: 0; border-radius: 8px; padding: 6px 12px; font-size: .85rem; min-width: 280px; background: #fff;
        color: #000 !important; -webkit-text-fill-color: #000 !important;
    }
    .hd-card-body { padding: 16px 18px; }
    .hd-empty { padding: 28px 12px; text-align: center; }
    .hd-empty .hd-big { font-size: 2.2rem; }

    /* Sick list */
    .hd-sick-item { border: 1px solid var(--hd-line); border-left: 5px solid #b91c1c; border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; background: var(--hd-card); }
    .hd-sick-item.hd-sev-mild { border-left-color: #2e7d32; }
    .hd-sick-item.hd-sev-moderate { border-left-color: #d97706; }
    .hd-sick-item.hd-sev-severe { border-left-color: #b91c1c; }
    .hd-sick-top { display: flex; gap: 12px; align-items: flex-start; flex-wrap: wrap; }
    .hd-who { display: flex; gap: 12px; align-items: center; flex: 1 1 220px; min-width: 0; }
    .hd-avatar {
        width: 42px; height: 42px; border-radius: 50%; background: #940000; flex: 0 0 42px;
        display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .85rem; overflow: hidden;
    }
    html body .hd-page .hd-avatar, html body .hd-page .hd-avatar * { color: #fff !important; -webkit-text-fill-color: #fff !important; }
    .hd-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .hd-name { font-weight: 700; }
    .hd-meta { font-size: .8rem; }
    .hd-sick-body { margin-top: 8px; font-size: .88rem; }
    .hd-sick-actions { margin-top: 10px; display: flex; flex-wrap: wrap; gap: 8px; }
    .hd-badge { display: inline-block; padding: 2px 10px; border-radius: 99px; font-size: .72rem; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; }
    html body .hd-page .hd-badge.sev-mild { background: #e7f6ec; color: #166534 !important; }
    html body .hd-page .hd-badge.sev-moderate { background: #fff1de; color: #9a5200 !important; }
    html body .hd-page .hd-badge.sev-severe { background: #fdecec; color: #b91c1c !important; }
    html body .hd-page .hd-badge.st-Sick { background: #fdecec; color: #b91c1c !important; }
    html body .hd-page .hd-badge.st-Hospital { background: #e8f0fe; color: #1d4ed8 !important; }
    html body .hd-page .hd-badge.st-ok { background: #e7f6ec; color: #166534 !important; }
    html body .hd-page .hd-badge.hd-health { background: #fff1de; color: #9a5200 !important; text-transform: none; font-weight: 700; margin: 1px 2px 1px 0; }

    /* Info card */
    .hd-info-row { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-bottom: 1px dashed var(--hd-line); font-size: .9rem; }
    .hd-info-row:last-child { border-bottom: 0; }
    .hd-info-row .hd-k { font-weight: 700; }
    .hd-info-row .hd-v { text-align: right; }
    .hd-you { display: inline-block; background: #940000; padding: 1px 8px; border-radius: 99px; font-size: .68rem; font-weight: 800; margin-left: 6px; }
    html body .hd-page .hd-you { color: #fff !important; }
    .hd-class-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
    .hd-class-chip { background: var(--hd-soft); border: 1px solid var(--hd-line); border-radius: 99px; padding: 3px 10px; font-size: .78rem; font-weight: 700; }

    /* Students table */
    .hd-table-wrap { max-height: 560px; overflow: auto; }
    .hd-table { width: 100%; border-collapse: collapse; font-size: .88rem; }
    .hd-table th { position: sticky; top: 0; background: var(--hd-soft); text-align: left; padding: 10px 14px; font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; border-bottom: 2px solid var(--hd-line); z-index: 1; }
    .hd-table td { padding: 10px 14px; border-bottom: 1px solid var(--hd-line); vertical-align: middle; }
    .hd-table tr:hover td { background: var(--hd-soft); }

    /* Block switcher */
    .hd-switch { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .hd-switch a { text-decoration: none; padding: 6px 14px; border-radius: 99px; border: 1px solid var(--hd-line); font-weight: 700; font-size: .85rem; background: var(--hd-card); }
    html body .hd-page .hd-switch a.hd-on { background: #940000; border-color: #940000; color: #fff !important; }

    /* Modal (own overlay: works in every portal layout) */
    .hd-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, .55); z-index: 2000; display: none; align-items: flex-start; justify-content: center; overflow-y: auto; padding: 24px 12px; }
    .hd-overlay.hd-open { display: flex; }
    .hd-modal { background: var(--hd-card); width: 100%; max-width: 620px; border-radius: 14px; overflow: hidden; box-shadow: 0 24px 60px rgba(0, 0, 0, .35); margin: auto 0; }
    .hd-modal-head { background: #940000; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
    html body .hd-page .hd-modal-head, html body .hd-page .hd-modal-head * { color: #fff !important; -webkit-text-fill-color: #fff !important; }
    .hd-modal-head button { background: transparent; border: 0; font-size: 1.5rem; line-height: 1; cursor: pointer; }
    .hd-modal-body { padding: 18px 20px; }
    .hd-modal-foot { padding: 14px 20px; border-top: 1px solid var(--hd-line); display: flex; justify-content: flex-end; gap: 10px; background: var(--hd-soft); }
    .hd-field { margin-bottom: 14px; }
    .hd-field label { display: block; font-weight: 700; font-size: .85rem; margin-bottom: 5px; }
    .hd-field input[type=text], .hd-field select, .hd-field textarea {
        width: 100%; border: 1px solid #b9b2b2; border-radius: 8px; padding: 9px 12px; font-size: .9rem; background: var(--hd-field); font-family: inherit;
    }
    html body .hd-page .hd-field input[type=text], html body .hd-page .hd-field select, html body .hd-page .hd-field textarea {
        color: var(--hd-ink) !important; -webkit-text-fill-color: var(--hd-ink) !important;
    }
    .hd-field textarea { min-height: 70px; resize: vertical; }
    .hd-field input:focus, .hd-field select:focus, .hd-field textarea:focus { outline: 2px solid rgba(148, 0, 0, .35); border-color: #940000; }
    .hd-sev { display: flex; gap: 8px; flex-wrap: wrap; }
    .hd-sev label { margin: 0; cursor: pointer; }
    .hd-sev input { position: absolute; opacity: 0; pointer-events: none; }
    .hd-sev span { display: inline-block; padding: 7px 16px; border-radius: 99px; border: 2px solid var(--hd-line); font-weight: 700; font-size: .83rem; }
    .hd-sev input:checked + span.s-mild { border-color: #2e7d32; background: #e7f6ec; }
    .hd-sev input:checked + span.s-moderate { border-color: #d97706; background: #fff1de; }
    .hd-sev input:checked + span.s-severe { border-color: #b91c1c; background: #fdecec; }
    html body .hd-page .hd-sev input + span { color: var(--hd-ink) !important; -webkit-text-fill-color: var(--hd-ink) !important; }
    /* Dark theme: tinted (not light) backgrounds so the light text stays readable */
    html[data-sx-theme="dark"] .hd-page .hd-sev input:checked + span.s-mild,
    html[data-bs-theme="dark"] .hd-page .hd-sev input:checked + span.s-mild { background: rgba(46, 125, 50, .45); }
    html[data-sx-theme="dark"] .hd-page .hd-sev input:checked + span.s-moderate,
    html[data-bs-theme="dark"] .hd-page .hd-sev input:checked + span.s-moderate { background: rgba(217, 119, 6, .45); }
    html[data-sx-theme="dark"] .hd-page .hd-sev input:checked + span.s-severe,
    html[data-bs-theme="dark"] .hd-page .hd-sev input:checked + span.s-severe { background: rgba(185, 28, 28, .5); }
    .hd-quick { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 7px; }
    .hd-quick button { border: 1px solid var(--hd-line); background: var(--hd-soft); border-radius: 99px; padding: 3px 11px; font-size: .76rem; font-weight: 700; cursor: pointer; }
    html body .hd-page .hd-quick button { color: var(--hd-ink) !important; }
    .hd-check { display: flex; gap: 8px; align-items: center; font-size: .88rem; font-weight: 600; }
    .hd-req { color: #b91c1c !important; }
    .hd-note-banner { background: #fff4e5; border: 1px solid #f3d3a3; border-radius: 10px; padding: 10px 14px; margin-bottom: 16px; font-size: .88rem; }
    html body .hd-page .hd-note-banner, html body .hd-page .hd-note-banner * { color: #7a4a00 !important; }
    .hd-roll-toolbar { display:flex; flex-wrap:wrap; gap:10px; align-items:center; justify-content:space-between; margin-bottom:12px; }
    .hd-roll-session { display:inline-flex; flex-wrap:wrap; gap:8px; align-items:center; }
    html body .hd-page .hd-card-head .hd-roll-session a {
        display:inline-flex; align-items:center; padding:5px 12px; border-radius:8px; text-decoration:none;
        font-weight:700; font-size:.82rem; line-height:1.2;
        background: rgba(255, 255, 255, 0.16) !important;
        border: 1px solid rgba(255, 255, 255, 0.55) !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    html body .hd-page .hd-card-head .hd-roll-session a.hd-on {
        background: #fff !important;
        border-color: #fff !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
    }
    html body .hd-page .hd-card-head .hd-roll-session a:hover {
        background: rgba(255, 255, 255, 0.28) !important;
    }
    html body .hd-page .hd-card-head .hd-roll-session a.hd-on:hover {
        background: #fff !important;
        color: #6f0000 !important;
        -webkit-text-fill-color: #6f0000 !important;
    }
    .hd-att {
        display:inline-flex; flex-wrap:wrap; gap:4px;
    }
    .hd-att label {
        display:inline-flex; align-items:center; gap:4px; padding:4px 8px; border:1px solid var(--hd-line); border-radius:6px;
        font-size:.75rem; font-weight:700; cursor:pointer; background:var(--hd-field);
    }
    .hd-att label input { margin:0; }
    .hd-att label.is-present { border-color:#86efac; background:#f0fdf4; }
    .hd-att label.is-absent { border-color:#fca5a5; background:#fef2f2; }
    .hd-att label.is-permission { border-color:#fcd34d; background:#fffbeb; }
    .hd-att-note { width:100%; max-width:160px; border:1px solid var(--hd-line); border-radius:6px; padding:4px 8px; font-size:.78rem; background:var(--hd-field); color:var(--hd-ink); }
    .hd-badge.st-Present { background:#e8f5e9; color:#1b5e20; }
    .hd-badge.st-Absent { background:#ffebee; color:#b71c1c; }
    .hd-badge.st-Permission { background:#fff8e1; color:#e65100; }
</style>

<div class="hd-page" id="hdPage">

    {{-- Hero --}}
    <div class="hd-hero">
        <div>
            <div class="hd-sub">{{ now()->format('l, d M Y') }}</div>
            <div class="hd-hello">Hello, {{ $firstName }}</div>
            <div class="hd-sub">Your hostel at a glance: roll call, who is unwell, and reports for admin.</div>
            <div class="hd-chips">
                <span class="hd-chip"><i class="fa-solid fa-building" aria-hidden="true"></i> {{ $block->block_name }}</span>
                <span class="hd-chip"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> {{ $roleLabel }}</span>
                @if(!empty($block->block_sex))
                    <span class="hd-chip"><i class="fa-solid fa-venus-mars" aria-hidden="true"></i> {{ $block->block_sex }} hostel</span>
                @endif
            </div>
        </div>
        <div class="hd-hero-actions">
            <a href="{{ $classicDashboardUrl }}" class="hd-btn hd-btn-light"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Main dashboard</a>
            <a href="{{ route('hostel.reports', ['block' => $block->blockID, 'date' => $rollcallDate ?? now()->toDateString(), 'session' => $rollcallSession ?? 'Night']) }}" class="hd-btn hd-btn-light"><i class="fa-solid fa-file-lines" aria-hidden="true"></i> My hostel report</a>
            @if(!empty($hasRollcallTable))
                <a href="#hdRollcall" class="hd-btn hd-btn-light"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Take roll call</a>
            @endif
            @if($hasSickTable)
                <button type="button" class="hd-btn hd-btn-light" id="hdOpenReport"><i class="fa-solid fa-plus" aria-hidden="true"></i> Report sick student</button>
            @endif
        </div>
    </div>

    @if(!$hasSickTable)
        <div class="hd-note-banner">Sick reporting is not set up yet. Ask your administrator to run <code>php artisan migrate</code>.</div>
    @endif

    {{-- Block switcher (when assigned to more than one hostel) --}}
    @if($blocks->count() > 1)
        <div class="hd-switch">
            @foreach($blocks as $b)
                <a href="{{ route('hostel.dashboard', ['block' => $b->blockID]) }}" class="{{ (int) $b->blockID === (int) $block->blockID ? 'hd-on' : '' }}">
                    {{ $b->block_name }} <small>({{ implode(' & ', $b->my_roles ?? []) }})</small>
                </a>
            @endforeach
        </div>
    @endif

    {{-- Stats --}}
    <div class="hd-stats">
        <div class="hd-stat">
            <div class="hd-ico"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></div>
            <div>
                <div class="hd-num">{{ $stats['students'] }}</div>
                <div class="hd-lbl">Students in hostel</div>
                <div class="hd-note hd-muted"><span>{{ $stats['boys'] }} boys · {{ $stats['girls'] }} girls</span></div>
            </div>
        </div>
        <div class="hd-stat hd-info">
            <div class="hd-ico"><i class="fa-solid fa-bed" aria-hidden="true"></i></div>
            <div style="flex:1;min-width:0;">
                <div class="hd-num">{{ $stats['beds_occupied'] }}<small style="font-size:.9rem;font-weight:700;"> / {{ $stats['beds_total'] }}</small></div>
                <div class="hd-lbl">Beds occupied</div>
                <div class="hd-bar"><i style="width: {{ $stats['occupancy_pct'] }}%"></i></div>
                <div class="hd-note hd-muted"><span>{{ $stats['beds_available'] }} free · {{ $stats['occupancy_pct'] }}% full</span></div>
            </div>
        </div>
        <div class="hd-stat {{ $stats['sick'] > 0 ? 'hd-warn' : 'hd-ok' }}">
            <div class="hd-ico"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i></div>
            <div>
                <div class="hd-num">{{ $stats['sick'] }}</div>
                <div class="hd-lbl">Sick right now</div>
                <div class="hd-note hd-muted">
                    <span>
                        @if($stats['sick'] === 0)
                            Everyone is well
                        @else
                            {{ $stats['hospital'] }} at hospital · {{ $stats['severe'] }} severe
                        @endif
                    </span>
                </div>
            </div>
        </div>
        <div class="hd-stat {{ ($stats['absent'] ?? 0) > 0 ? 'hd-warn' : 'hd-info' }}">
            <div class="hd-ico"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></div>
            <div>
                <div class="hd-num">{{ $stats['rollcall_marked'] ?? 0 }}<small style="font-size:.9rem;font-weight:700;"> / {{ $stats['students'] }}</small></div>
                <div class="hd-lbl">Roll call ({{ $rollcallSession ?? 'Night' }})</div>
                <div class="hd-note hd-muted">
                    <span>{{ $stats['present'] ?? 0 }} present · {{ $stats['absent'] ?? 0 }} absent · {{ $stats['permission'] ?? 0 }} permission</span>
                </div>
            </div>
        </div>
        <div class="hd-stat hd-ok">
            <div class="hd-ico"><i class="fa-solid fa-heart" aria-hidden="true"></i></div>
            <div>
                <div class="hd-num">{{ $stats['recovered_30'] }}</div>
                <div class="hd-lbl">Recovered (30 days)</div>
                <div class="hd-note hd-muted"><span>Closed sick reports</span></div>
            </div>
        </div>
        <div class="hd-stat">
            <div class="hd-ico"><i class="fa-solid fa-notes-medical" aria-hidden="true"></i></div>
            <div>
                <div class="hd-num">{{ $stats['health_alerts'] }}</div>
                <div class="hd-lbl">Health alerts</div>
                <div class="hd-note hd-muted"><span>Students with a known condition</span></div>
            </div>
        </div>
    </div>

    <div class="hd-grid">
        {{-- Sick students --}}
        <div class="hd-card">
            <div class="hd-card-head">
                <span class="hd-title"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i> Students who are unwell ({{ $stats['sick'] }})</span>
                @if($hasSickTable)
                    <button type="button" class="hd-btn hd-btn-light hd-btn-sm" data-hd-report=""><i class="fa-solid fa-plus" aria-hidden="true"></i> Report</button>
                @endif
            </div>
            <div class="hd-card-body">
                @forelse($sickRows as $r)
                    <div class="hd-sick-item hd-sev-{{ $r['severity'] }}">
                        <div class="hd-sick-top">
                            <div class="hd-who">
                                <div class="hd-avatar">
                                    @if($r['photo'])<img src="{{ $r['photo'] }}" alt="">@else{{ $initials($r['name']) }}@endif
                                </div>
                                <div style="min-width:0;">
                                    <div class="hd-name">{{ $r['name'] }}</div>
                                    <div class="hd-meta hd-muted"><span>{{ $r['class'] ?: 'No class' }} · {{ $r['bed'] }}</span></div>
                                </div>
                            </div>
                            <div>
                                <span class="hd-badge sev-{{ $r['severity'] }}">{{ ucfirst($r['severity']) }}</span>
                                <span class="hd-badge st-{{ $r['status'] }}">{{ $r['status'] === 'Hospital' ? 'At hospital' : 'Sick' }}</span>
                            </div>
                        </div>
                        <div class="hd-sick-body">
                            <div><strong>Symptoms:</strong> {{ $r['symptoms'] }}</div>
                            @if($r['details'])<div><strong>Details:</strong> {{ $r['details'] }}</div>@endif
                            @if($r['action_taken'])<div><strong>Action taken:</strong> {!! nl2br(e($r['action_taken'])) !!}</div>@endif
                            <div class="hd-meta hd-muted" style="margin-top:4px;"><span>Reported {{ $r['reported_ago'] }} ({{ $r['reported_at'] }}) by {{ $r['reported_by'] ?: 'unknown' }}</span></div>
                        </div>
                        <div class="hd-sick-actions">
                            @if($r['status'] === 'Sick')
                                <button type="button" class="hd-btn hd-btn-blue hd-btn-sm" data-hd-status="Hospital" data-id="{{ $r['id'] }}" data-name="{{ $r['name'] }}"><i class="fa-solid fa-hospital" aria-hidden="true"></i> Taken to hospital</button>
                            @endif
                            <button type="button" class="hd-btn hd-btn-green hd-btn-sm" data-hd-status="Recovered" data-id="{{ $r['id'] }}" data-name="{{ $r['name'] }}"><i class="fa-solid fa-check" aria-hidden="true"></i> Mark recovered</button>
                        </div>
                    </div>
                @empty
                    <div class="hd-empty">
                        <div class="hd-big"><i class="fa-solid fa-face-smile" aria-hidden="true"></i></div>
                        <div style="font-weight:700;">No one is reported sick</div>
                        <div class="hd-muted"><span>If a student feels unwell, use “Report sick student”.</span></div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Hostel info --}}
        <div class="hd-card">
            <div class="hd-card-head"><span class="hd-title"><i class="fa-solid fa-building" aria-hidden="true"></i> My hostel</span></div>
            <div class="hd-card-body">
                <div class="hd-info-row"><span class="hd-k">Hostel</span><span class="hd-v">{{ $block->block_name }}</span></div>
                <div class="hd-info-row"><span class="hd-k">Location</span><span class="hd-v">{{ $block->location ?: '—' }}</span></div>
                <div class="hd-info-row"><span class="hd-k">Type</span><span class="hd-v">{{ $blockTypeLabel }}@if($stats['rooms'] > 0) · {{ $stats['rooms'] }} rooms @endif</span></div>
                <div class="hd-info-row"><span class="hd-k">For</span><span class="hd-v">{{ $block->block_sex ?: '—' }}</span></div>
                <div class="hd-info-row">
                    <span class="hd-k">Matron</span>
                    <span class="hd-v">
                        @if($matron){{ $matron['name'] }}@if($thisIsMe($matron))<span class="hd-you">YOU</span>@endif @if($matron['phone'])<br><small class="hd-muted"><span>{{ $matron['phone'] }}</span></small>@endif @else — @endif
                    </span>
                </div>
                <div class="hd-info-row">
                    <span class="hd-k">Patron</span>
                    <span class="hd-v">
                        @if($patron){{ $patron['name'] }}@if($thisIsMe($patron))<span class="hd-you">YOU</span>@endif @if($patron['phone'])<br><small class="hd-muted"><span>{{ $patron['phone'] }}</span></small>@endif @else — @endif
                    </span>
                </div>
                <div style="margin-top:14px;font-weight:700;font-size:.85rem;">Students by class</div>
                <div class="hd-class-chips">
                    @forelse($classBreakdown as $cls => $n)
                        <span class="hd-class-chip">{{ $cls }}: {{ $n }}</span>
                    @empty
                        <span class="hd-muted"><span>No students assigned to beds yet.</span></span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Roll call --}}
    @if(!empty($hasRollcallTable))
    <div class="hd-card" id="hdRollcall">
        <div class="hd-card-head">
            <span class="hd-title"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Roll call — {{ \Carbon\Carbon::parse($rollcallDate)->format('d M Y') }} ({{ $rollcallSession }})</span>
            <div class="hd-roll-session">
                <a href="{{ route('hostel.dashboard', ['block' => $block->blockID, 'date' => $rollcallDate, 'session' => 'Morning']) }}" class="{{ ($rollcallSession ?? '') === 'Morning' ? 'hd-on' : '' }}">Morning</a>
                <a href="{{ route('hostel.dashboard', ['block' => $block->blockID, 'date' => $rollcallDate, 'session' => 'Night']) }}" class="{{ ($rollcallSession ?? '') === 'Night' ? 'hd-on' : '' }}">Night</a>
            </div>
        </div>
        <div class="hd-card-body">
            <div class="hd-roll-toolbar">
                <div class="hd-muted"><span>Mark Present / Absent / Permission, then save. You can review it under My Hostel Report; Admin also sees it.</span></div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    <button type="button" class="hd-btn hd-btn-green hd-btn-sm" id="hdMarkAllPresent">Mark all Present</button>
                    <button type="button" class="hd-btn hd-btn-primary hd-btn-sm" id="hdSaveRollcall">Save roll call</button>
                </div>
            </div>
            <div class="hd-table-wrap" style="max-height:420px;">
                <table class="hd-table" id="hdRollTable">
                    <thead>
                        <tr><th>Student</th><th>Class / Bed</th><th>Attendance</th><th>Note</th></tr>
                    </thead>
                    <tbody>
                        @forelse($students as $s)
                            @php $attStatus = $s['attendance']['status'] ?? 'Present'; @endphp
                            <tr data-student-id="{{ $s['studentID'] }}" data-bed-id="{{ $s['bedID'] }}">
                                <td>
                                    <div class="hd-who">
                                        <div class="hd-avatar">@if($s['photo'])<img src="{{ $s['photo'] }}" alt="">@else{{ $initials($s['name']) }}@endif</div>
                                        <div style="min-width:0;">
                                            <div class="hd-name">{{ $s['name'] }}</div>
                                            <div class="hd-meta hd-muted"><span>{{ $s['admission'] ?: '—' }}</span></div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $s['class'] ?: '—' }}<div class="hd-meta hd-muted"><span>{{ $s['bed'] }}</span></div></td>
                                <td>
                                    <div class="hd-att" data-att-group="{{ $s['studentID'] }}">
                                        @foreach(['Present','Absent','Permission'] as $st)
                                            <label class="{{ $attStatus === $st ? 'is-'.strtolower($st) : '' }}">
                                                <input type="radio" name="att_{{ $s['studentID'] }}" value="{{ $st }}" {{ $attStatus === $st ? 'checked' : '' }}>
                                                {{ $st }}
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="hd-att-note" maxlength="500" placeholder="Optional…" value="{{ $s['attendance']['notes'] ?? '' }}">
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="hd-empty">No students to mark yet.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
        <div class="hd-note-banner">Roll call is not set up yet. Ask your administrator to run <code>php artisan migrate</code>.</div>
    @endif

    {{-- Students --}}
    <div class="hd-card">
        <div class="hd-card-head">
            <span class="hd-title"><i class="fa-solid fa-users" aria-hidden="true"></i> Students in {{ $block->block_name }} ({{ $stats['students'] }})</span>
            <input type="text" id="hdSearch" placeholder="Search name, admission no, class, bed…" autocomplete="off">
        </div>
        <div class="hd-table-wrap">
            <table class="hd-table" id="hdStudents">
                <thead>
                    <tr><th>Student</th><th>Class</th><th>Bed</th><th>Health notes</th><th>Health</th><th>Roll call</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($students as $s)
                        <tr data-search="{{ strtolower($s['name'].' '.$s['admission'].' '.$s['class'].' '.$s['bed']) }}">
                            <td>
                                <div class="hd-who">
                                    <div class="hd-avatar">@if($s['photo'])<img src="{{ $s['photo'] }}" alt="">@else{{ $initials($s['name']) }}@endif</div>
                                    <div style="min-width:0;">
                                        <div class="hd-name">{{ $s['name'] }}</div>
                                        <div class="hd-meta hd-muted"><span>{{ $s['admission'] ?: '—' }}</span></div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $s['class'] ?: '—' }}</td>
                            <td>{{ $s['bed'] }}</td>
                            <td>
                                @forelse($s['health'] as $h)<span class="hd-badge hd-health">{{ $h }}</span>@empty<span class="hd-muted"><span>—</span></span>@endforelse
                            </td>
                            <td>
                                @if($s['sick'])
                                    <span class="hd-badge st-{{ $s['sick']['status'] }}">{{ $s['sick']['status'] === 'Hospital' ? 'At hospital' : 'Sick' }}</span>
                                @else
                                    <span class="hd-badge st-ok">Well</span>
                                @endif
                            </td>
                            <td>
                                @if(!empty($s['attendance']))
                                    <span class="hd-badge st-{{ $s['attendance']['status'] }}">{{ $s['attendance']['status'] }}</span>
                                @else
                                    <span class="hd-muted"><span>Not marked</span></span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                @if($hasSickTable && !$s['sick'])
                                    <button type="button" class="hd-btn hd-btn-ghost hd-btn-sm" data-hd-report="{{ $s['studentID'] }}">Report sick</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="hd-empty"><div class="hd-big"><i class="fa-solid fa-bed" aria-hidden="true"></i></div><div style="font-weight:700;">No students are assigned to beds in this hostel yet.</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="hd-empty" id="hdNoMatch" style="display:none;">No student matches your search.</div>
        </div>
    </div>

    {{-- Recent recoveries --}}
    @if($historyRows->count() > 0)
        <div class="hd-card">
            <div class="hd-card-head"><span class="hd-title"><i class="fa-solid fa-heart" aria-hidden="true"></i> Recently recovered</span></div>
            <div class="hd-table-wrap" style="max-height:none;">
                <table class="hd-table">
                    <thead><tr><th>Student</th><th>Symptoms</th><th>Reported</th><th>Recovered</th><th>Notes</th></tr></thead>
                    <tbody>
                        @foreach($historyRows as $h)
                            <tr>
                                <td class="hd-name">{{ $h['name'] }}</td>
                                <td>{{ $h['symptoms'] }}</td>
                                <td>{{ $h['reported_at'] }}</td>
                                <td>{{ $h['resolved_at'] }}</td>
                                <td>{{ $h['resolution_notes'] ?: '—' }}@if($h['resolved_by'])<div class="hd-meta hd-muted"><span>by {{ $h['resolved_by'] }}</span></div>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Report modal --}}
    @if($hasSickTable)
    <div class="hd-overlay" id="hdOverlay" aria-hidden="true">
        <div class="hd-modal" role="dialog" aria-modal="true" aria-labelledby="hdModalTitle">
            <div class="hd-modal-head">
                <strong id="hdModalTitle"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i> Report a sick student</strong>
                <button type="button" id="hdClose" aria-label="Close">&times;</button>
            </div>
            <form id="hdReportForm" novalidate>
                <div class="hd-modal-body">
                    <div class="hd-field">
                        <label for="hdFilter">Student <span class="hd-req">*</span></label>
                        <input type="text" id="hdFilter" placeholder="Type to find a student…" autocomplete="off" style="margin-bottom:6px;">
                        <select id="hdStudent" size="1"></select>
                        <div class="hd-meta hd-muted" id="hdStudentHint" style="margin-top:4px;"><span></span></div>
                    </div>
                    <div class="hd-field">
                        <label>How serious is it? <span class="hd-req">*</span></label>
                        <div class="hd-sev">
                            <label><input type="radio" name="severity" value="mild" checked><span class="s-mild"><i class="fa-solid fa-circle" style="color:#2e7d32;font-size:.65rem;" aria-hidden="true"></i> Mild</span></label>
                            <label><input type="radio" name="severity" value="moderate"><span class="s-moderate"><i class="fa-solid fa-circle" style="color:#d97706;font-size:.65rem;" aria-hidden="true"></i> Moderate</span></label>
                            <label><input type="radio" name="severity" value="severe"><span class="s-severe"><i class="fa-solid fa-circle" style="color:#b91c1c;font-size:.65rem;" aria-hidden="true"></i> Severe</span></label>
                        </div>
                    </div>
                    <div class="hd-field">
                        <label for="hdSymptoms">Symptoms / what is wrong <span class="hd-req">*</span></label>
                        <input type="text" id="hdSymptoms" maxlength="255" placeholder="e.g. Fever and headache">
                        <div class="hd-quick">
                            @foreach(['Fever', 'Headache', 'Stomach ache', 'Vomiting', 'Diarrhoea', 'Cough / flu', 'Injury', 'Malaria signs', 'Toothache'] as $q)
                                <button type="button" data-hd-quick="{{ $q }}">{{ $q }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="hd-field">
                        <label for="hdDetails">More details</label>
                        <textarea id="hdDetails" maxlength="2000" placeholder="Since when, temperature, anything the school nurse or parent should know…"></textarea>
                    </div>
                    <div class="hd-field">
                        <label for="hdAction">Action taken so far</label>
                        <textarea id="hdAction" maxlength="2000" placeholder="e.g. Gave paracetamol, informed the class teacher, resting in the dormitory"></textarea>
                    </div>
                    <label class="hd-check"><input type="checkbox" id="hdHospital"> Already taken to hospital / clinic</label>
                </div>
                <div class="hd-modal-foot">
                    <button type="button" class="hd-btn hd-btn-ghost" id="hdCancel">Cancel</button>
                    <button type="submit" class="hd-btn hd-btn-primary" id="hdSubmit">Save report</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>

<script>
(function () {
    var page = document.getElementById('hdPage');
    if (!page) { return; }
    var csrf = @json(csrf_token());
    var urls = {
        store: @json(route('hostel.sick.store')),
        update: @json(route('hostel.sick.update', ['sickReportID' => '__ID__'])),
        rollcall: @json(route('hostel.rollcall.store'))
    };
    var blockID = @json((int) $block->blockID);
    var rollcallDate = @json($rollcallDate ?? now()->toDateString());
    var rollcallSession = @json($rollcallSession ?? 'Night');
    var healthy = @json($healthyStudents->map(fn ($s) => [
        'id' => $s['studentID'],
        'label' => $s['name'].($s['class'] ? ' — '.$s['class'] : '').' ('.$s['bed'].')',
    ])->values());

    function post(url, payload) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (json) {
                if (!res.ok) {
                    var msg = json.message || 'Something went wrong. Please try again.';
                    if (json.errors) {
                        msg = Object.keys(json.errors).map(function (k) { return json.errors[k][0]; }).join('\n');
                    }
                    throw new Error(msg);
                }
                return json;
            });
        });
    }

    function toast(icon, title) {
        if (window.Swal) {
            return Swal.fire({ icon: icon, title: title, confirmButtonColor: '#940000', timer: icon === 'success' ? 1600 : undefined });
        }
        alert(title);
        return Promise.resolve();
    }

    // ----- Student search -----
    var search = document.getElementById('hdSearch');
    if (search) {
        search.addEventListener('input', function () {
            var q = search.value.trim().toLowerCase();
            var rows = document.querySelectorAll('#hdStudents tbody tr[data-search]');
            var shown = 0;
            rows.forEach(function (tr) {
                var hit = !q || tr.getAttribute('data-search').indexOf(q) !== -1;
                tr.style.display = hit ? '' : 'none';
                if (hit) { shown++; }
            });
            var none = document.getElementById('hdNoMatch');
            if (none) { none.style.display = (rows.length && !shown) ? 'block' : 'none'; }
        });
    }

    // ----- Report modal -----
    var overlay = document.getElementById('hdOverlay');
    if (overlay) {
        var select = document.getElementById('hdStudent');
        var filter = document.getElementById('hdFilter');
        var hint = document.querySelector('#hdStudentHint span');
        var form = document.getElementById('hdReportForm');
        var submit = document.getElementById('hdSubmit');

        function fillOptions(q, keepId) {
            q = (q || '').trim().toLowerCase();
            select.innerHTML = '';
            var list = healthy.filter(function (s) { return !q || s.label.toLowerCase().indexOf(q) !== -1; });
            if (!list.length) {
                select.appendChild(new Option(healthy.length ? 'No student matches' : 'Every student already has an open report', '', true, true));
                return;
            }
            select.appendChild(new Option('Choose a student…', '', true, true));
            list.forEach(function (s) {
                select.appendChild(new Option(s.label, s.id, false, String(s.id) === String(keepId)));
            });
            if (list.length === 1) { select.value = list[0].id; }
        }

        function openModal(studentId) {
            form.reset();
            filter.value = '';
            fillOptions('', studentId);
            if (studentId) { select.value = studentId; }
            hint.textContent = healthy.length + ' student(s) available to report';
            overlay.classList.add('hd-open');
            overlay.setAttribute('aria-hidden', 'false');
            setTimeout(function () { (studentId ? document.getElementById('hdSymptoms') : filter).focus(); }, 50);
        }
        function closeModal() {
            overlay.classList.remove('hd-open');
            overlay.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('[data-hd-report], #hdOpenReport').forEach(function (btn) {
            btn.addEventListener('click', function () { openModal(btn.getAttribute('data-hd-report') || ''); });
        });
        document.getElementById('hdClose').addEventListener('click', closeModal);
        document.getElementById('hdCancel').addEventListener('click', closeModal);
        overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) { closeModal(); } });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeModal(); } });
        filter.addEventListener('input', function () { fillOptions(filter.value, select.value); });

        document.querySelectorAll('[data-hd-quick]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById('hdSymptoms');
                var word = btn.getAttribute('data-hd-quick');
                var cur = input.value.trim();
                if (cur.toLowerCase().indexOf(word.toLowerCase()) === -1) {
                    input.value = cur ? cur + ', ' + word : word;
                }
                input.focus();
            });
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var studentID = select.value;
            var symptoms = document.getElementById('hdSymptoms').value.trim();
            if (!studentID) { toast('warning', 'Please choose a student.'); return; }
            if (!symptoms) { toast('warning', 'Please write the symptoms.'); return; }

            submit.disabled = true;
            post(urls.store, {
                blockID: blockID,
                studentID: parseInt(studentID, 10),
                severity: (form.querySelector('input[name=severity]:checked') || {}).value || 'mild',
                symptoms: symptoms,
                details: document.getElementById('hdDetails').value.trim(),
                action_taken: document.getElementById('hdAction').value.trim(),
                status: document.getElementById('hdHospital').checked ? 'Hospital' : 'Sick'
            }).then(function (json) {
                closeModal();
                return toast('success', json.message || 'Report saved').then(function () { window.location.reload(); });
            }).catch(function (err) {
                submit.disabled = false;
                toast('error', err.message);
            });
        });
    }

    // ----- Roll call -----
    function refreshAttLabel(group) {
        group.querySelectorAll('label').forEach(function (lab) {
            lab.classList.remove('is-present', 'is-absent', 'is-permission');
            var input = lab.querySelector('input');
            if (input && input.checked) {
                lab.classList.add('is-' + String(input.value).toLowerCase());
            }
        });
    }
    document.querySelectorAll('[data-att-group]').forEach(function (group) {
        group.addEventListener('change', function () { refreshAttLabel(group); });
        refreshAttLabel(group);
    });
    var markAllBtn = document.getElementById('hdMarkAllPresent');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', function () {
            document.querySelectorAll('#hdRollTable tbody tr[data-student-id]').forEach(function (tr) {
                var present = tr.querySelector('input[value="Present"]');
                if (present) { present.checked = true; }
                var group = tr.querySelector('[data-att-group]');
                if (group) { refreshAttLabel(group); }
            });
        });
    }
    var saveRollBtn = document.getElementById('hdSaveRollcall');
    if (saveRollBtn) {
        saveRollBtn.addEventListener('click', function () {
            var entries = [];
            document.querySelectorAll('#hdRollTable tbody tr[data-student-id]').forEach(function (tr) {
                var checked = tr.querySelector('input[type=radio]:checked');
                if (!checked) { return; }
                entries.push({
                    studentID: parseInt(tr.getAttribute('data-student-id'), 10),
                    bedID: parseInt(tr.getAttribute('data-bed-id'), 10) || null,
                    status: checked.value,
                    notes: (tr.querySelector('.hd-att-note') || {}).value || ''
                });
            });
            if (!entries.length) {
                toast('warning', 'No students to save.');
                return;
            }
            saveRollBtn.disabled = true;
            post(urls.rollcall, {
                blockID: blockID,
                attendance_date: rollcallDate,
                session: rollcallSession,
                entries: entries
            }).then(function (json) {
                return toast('success', json.message || 'Roll call saved').then(function () { window.location.reload(); });
            }).catch(function (err) {
                saveRollBtn.disabled = false;
                toast('error', err.message);
            });
        });
    }

    // ----- Follow-up: hospital / recovered -----
    document.querySelectorAll('[data-hd-status]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var status = btn.getAttribute('data-hd-status');
            var id = btn.getAttribute('data-id');
            var name = btn.getAttribute('data-name');
            var recovered = status === 'Recovered';
            if (!window.Swal) { return; }
            Swal.fire({
                title: recovered ? name + ' has recovered?' : 'Taken ' + name + ' to hospital?',
                input: 'textarea',
                inputLabel: recovered ? 'Notes (optional) — e.g. back to class, medicine finished' : 'Notes (optional) — e.g. which hospital, who escorted',
                inputAttributes: { maxlength: 2000 },
                showCancelButton: true,
                confirmButtonText: recovered ? 'Yes, mark recovered' : 'Yes, save',
                confirmButtonColor: recovered ? '#15803d' : '#1d4ed8'
            }).then(function (result) {
                if (!result.isConfirmed) { return; }
                btn.disabled = true;
                post(urls.update.replace('__ID__', id), { status: status, notes: (result.value || '').trim() })
                    .then(function (json) {
                        return toast('success', json.message || 'Saved').then(function () { window.location.reload(); });
                    })
                    .catch(function (err) { btn.disabled = false; toast('error', err.message); });
            });
        });
    });
})();
</script>
