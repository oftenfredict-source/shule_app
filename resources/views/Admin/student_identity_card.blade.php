@php
    $user_type = Session::get('user_type');
@endphp
@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Student Identity Cards - ShuleXpert')
@section('page_title', 'Student Identity Cards')
@section('page_breadcrumb', 'Students')
@section('content')

@include('Admin.partials.student_id_card_helpers')

<style>
    :root {
        --id-primary-color: #940000;
        --id-secondary-color: #ffffff;
        --id-accent-color: #2f2f2f;
    }

    /* corp layout background; card chrome uses Century Gothic below */

    .id-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (max-width: 1200px) {
        .id-cards-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .id-cards-grid { grid-template-columns: 1fr; }
    }

    .id-card-container {
        perspective: 1000px;
        width: 100%;
        aspect-ratio: 1.585;
        max-width: 340px;
        margin: 0 auto;
    }

    .id-card-inner {
        position: relative;
        width: 100%;
        height: 100%;
        text-align: center;
        transition: transform 0.8s;
        transform-style: preserve-3d;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        border-radius: 8px;
    }

    .id-card-container.flipped .id-card-inner {
        transform: rotateY(180deg);
    }

    .id-card-front {
        transform: rotateY(0deg);
    }

    .id-card-front, .id-card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background-color: #fff;
        border: 1px solid rgba(0,0,0,0.1);
    }

    .id-card-back { transform: rotateY(180deg); }

    .id-logo-watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 42%;
        max-height: 55%;
        object-fit: contain;
        opacity: 0.08;
        z-index: 0;
        pointer-events: none;
    }

    .id-card-content {
        position: relative;
        z-index: 1;
        height: 100%;
        width: 100%;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
    }

    .flip-btn, .download-card-btn {
        position: absolute;
        z-index: 100;
        background: rgba(255,255,255,0.9);
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 50%;
        width: 34px;
        height: 34px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: all 0.3s;
        color: var(--id-primary-color);
        padding: 0;
        outline: none;
    }

    .flip-btn { top: 10px; right: 10px; }
    .flip-btn:hover { background: var(--id-primary-color); color: #fff; transform: rotate(180deg) scale(1.1); }

    .download-card-btn {
        bottom: 10px;
        right: 10px;
        background: #fff;
        border-color: #000;
        color: #000;
    }
    .download-card-btn i,
    .download-card-btn:hover,
    .download-card-btn:hover i {
        color: #000;
    }
    .download-card-btn:hover { background: #f2f2f2; transform: scale(1.15); }
    #downloadAllBtn,
    #downloadAllBtn:hover,
    #downloadAllBtn:focus {
        background: #000;
        border-color: #000;
        color: #fff;
    }
    #downloadAllBtn i,
    #downloadAllBtn:hover i {
        color: #fff;
    }

    .corner-accent {
        position: absolute;
        top: 0;
        right: 0;
        width: 52px;
        height: 28px;
        background: var(--id-primary-color);
        border-top-right-radius: 8px;
        border-bottom-left-radius: 24px;
        z-index: 2;
    }
    .dot-grid {
        position: absolute;
        top: 32px;
        right: 8px;
        display: grid;
        grid-template-columns: repeat(7, 4px);
        gap: 3px;
        z-index: 2;
    }
    .dot-grid span {
        width: 4px;
        height: 4px;
        background: #d5d5d5;
        border-radius: 50%;
        display: block;
    }

    /* FRONT */
    .id-header {
        background: transparent;
        color: var(--id-primary-color);
        padding: 10px 12px 4px;
        min-height: 52px;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
        z-index: 1;
    }
    .id-header img {
        height: 36px;
        width: 36px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .id-header-text { flex: 1; text-align: left; }
    .id-header h6 {
        margin: 0;
        font-weight: 700;
        font-size: 0.8rem;
        line-height: 1.15;
        text-transform: uppercase;
        color: var(--id-primary-color);
        white-space: nowrap;
    }
    .id-header small {
        font-size: 0.58rem;
        font-weight: 400;
        color: #888;
        display: block;
        margin-top: 2px;
        text-transform: none;
    }

    .id-body {
        flex: 1 1 auto;
        display: flex;
        padding: 6px 12px 4px;
        gap: 12px;
        background: transparent;
        align-items: center;
        min-height: 0;
        position: relative;
        z-index: 1;
    }

    .id-photo {
        width: 88px;
        height: 108px;
        border: 2px solid #b8d4f0;
        border-radius: 8px;
        object-fit: cover;
        background: #e8f2fc;
        flex-shrink: 0;
    }

    .id-details {
        flex: 1;
        text-align: left;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }

    .id-name {
        font-weight: 700;
        font-size: 0.82rem;
        color: #1a1a1a;
        margin-bottom: 4px;
        line-height: 1.1;
        text-transform: uppercase;
    }
    .id-name-line {
        height: 2px;
        background: var(--id-primary-color);
        margin-bottom: 8px;
        width: 100%;
    }

    .id-info-row {
        font-size: 0.6rem;
        margin-bottom: 4px;
        color: #222;
        display: flex;
        align-items: center;
        gap: 6px;
        line-height: 1.3;
    }
    .id-info-icon {
        width: 18px;
        height: 18px;
        min-width: 18px;
        background: var(--id-primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.48rem;
    }
    .id-info-row strong {
        color: var(--id-primary-color);
        font-weight: 700;
    }

    .id-footer {
        margin-top: auto;
        flex-shrink: 0;
        width: 100%;
        position: relative;
        z-index: 6;
        background: transparent;
    }
    .id-footer-track {
        width: 100%;
        height: 6px;
        background: #e6e6e6;
        position: relative;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.14);
        border-radius: 0 0 8px 8px;
        overflow: hidden;
    }
    .id-footer-fill {
        position: absolute;
        left: 0;
        top: 0;
        width: 78%;
        height: 100%;
        background: var(--id-primary-color);
        border-radius: 0 6px 6px 0;
    }

    /* BACK */
    .id-card-back .id-card-content {
        justify-content: flex-start;
        min-height: 0;
    }
    .id-back-top {
        flex: 0 0 auto;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px 4px;
        position: relative;
        z-index: 1;
    }
    .id-back-top img {
        height: 36px;
        width: auto;
        max-width: 75%;
        object-fit: contain;
    }

    .id-back-banner {
        background: var(--id-primary-color);
        color: #fff;
        text-align: center;
        padding: 7px 10px;
        flex: 0 0 auto;
        width: 100%;
    }
    .id-back-banner .banner-line {
        display: block;
        font-size: 0.46rem;
        line-height: 1.3;
        font-weight: 400;
    }
    .id-back-banner .banner-school {
        display: block;
        font-size: 0.58rem;
        font-weight: 700;
        margin: 2px 0;
        text-transform: uppercase;
        line-height: 1.1;
    }

    .id-back-bottom {
        flex: 1 1 auto;
        background: transparent;
        padding: 4px 10px 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 0;
        overflow: visible;
        position: relative;
        z-index: 1;
    }
    .id-back-contact {
        text-align: center;
        font-size: 0.52rem;
        line-height: 1.35;
        color: #222;
        width: 100%;
    }
    .id-back-contact-name {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-size: 0.58rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 3px;
    }
    .id-back-contact-name i {
        color: var(--id-primary-color);
        font-size: 0.72rem;
    }
    .id-back-phone-row {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        margin-top: 4px;
    }
    .id-back-phone-icon {
        width: 18px;
        height: 18px;
        border: 1.5px solid var(--id-primary-color);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--id-primary-color);
        font-size: 0.5rem;
        flex-shrink: 0;
    }

    .breadcrumb-custom {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 0.9rem;
    }
    .breadcrumb-custom i { color: var(--id-primary-color); }

    .controls-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 30px;
        border: 1px solid rgba(148,0,0,0.1);
    }
    .color-picker-group {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #f8f9fa;
        padding: 10px 15px;
        border-radius: 8px;
    }
    .color-input-wrapper { display: flex; align-items: center; gap: 5px; }
    input[type="color"] {
        border: none;
        width: 30px;
        height: 30px;
        cursor: pointer;
        background: none;
    }

    /* Premium page shell */
    .sx-id-page,
    .sx-id-page .btn,
    .sx-id-page .form-control,
    .sx-id-modal,
    .sx-id-modal .btn {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-id-page,
    .sx-id-page label,
    .sx-id-page p,
    .sx-id-page small,
    .sx-id-page .text-muted,
    .sx-id-page strong {
        color: #000;
    }
    .sx-id-page .btn,
    .sx-id-page .form-control,
    .sx-id-modal .btn,
    .sx-id-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-id-toolbar,
    .sx-id-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-id-toolbar { padding: 1rem 1.15rem; }
    .sx-id-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-id-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-id-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-id-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-id-panel { padding: 1rem 1.15rem 1.15rem; }
    .sx-id-panel label {
        font-weight: 700;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #000 !important;
        margin-bottom: 0.35rem;
    }
    .sx-id-page .form-control {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
    }
    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-id-page .btn-secondary,
    .sx-id-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-id-page .btn-secondary:hover,
    .sx-id-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .controls-card {
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin-bottom: 0 !important;
        border-radius: 0 !important;
    }
    .color-picker-group {
        background: #fff !important;
        border: 1px solid #f0e4e4 !important;
        border-radius: 0 !important;
        padding: 8px 12px !important;
    }
    .breadcrumb-custom { display: none !important; }
    .sx-id-page .alert {
        border-radius: 0 !important; border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important; color: #000 !important;
    }
    .swal2-container { z-index: 30000 !important; }

    .sx-id-modal { z-index: 1080 !important; }
    .sx-id-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        background: #fff !important; color: #000 !important;
    }
    .sx-id-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem;
    }
    .sx-id-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-id-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-id-modal .modal-title i { color: #940000 !important; }
    .sx-id-modal .modal-body {
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    #pdfProgressChip {
        border-radius: 0 !important;
        border: 1px solid #f0e4e4 !important;
        border-top: 3px solid #940000 !important;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08) !important;
        font-family: "Century Gothic", Arial, sans-serif;
        font-weight: 700;
        color: #000 !important;
    }
</style>

<div class="sx-id-page">
    <div class="sx-id-toolbar">
        <div class="sx-id-toolbar-row">
            <div>
                <h2 class="section-title">Student identity cards</h2>
                <p class="section-hint">Preview, flip and download student ID cards.</p>
            </div>
            <div class="sx-id-btns">
                <button type="button" id="downloadAllBtn" class="btn btn-primary-custom btn-sm">
                    <i class="fas fa-download"></i> Download all (PDF)
                </button>
                <button type="button" class="btn btn-secondary btn-sm" id="flipAllBtn">
                    <i class="fas fa-sync-alt"></i> Flip all
                </button>
            </div>
        </div>
    </div>

    <div class="sx-id-panel">
        <div class="controls-card">
            <form action="{{ route('admin.student_id_cards', $encryptedClassID) }}" method="GET" id="filterForm">
                <div class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label>Card colors</label>
                        <div class="color-picker-group">
                            <div class="color-input-wrapper">
                                <input type="color" id="primaryColorPicker" value="#940000">
                                <span class="small">Primary</span>
                            </div>
                            <div class="color-input-wrapper">
                                <input type="color" id="secondaryColorPicker" value="#ffffff">
                                <span class="small">Text/BG</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label>Filter by subclass</label>
                        <select name="subclassID" class="form-control" onchange="this.form.submit()">
                            <option value="">All subclasses</option>
                            @foreach($subclasses as $sub)
                                <option value="{{ $sub->subclassID }}" {{ $selectedSubclassID == $sub->subclassID ? 'selected' : '' }}>
                                    {{ $sub->subclass_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($students->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No active enrollments found for the selected class/year.
        </div>
    @else
        <p id="idCardsCountLabel" class="small mb-2">Showing {{ $students->count() }} of {{ $idCardTotal }} cards.</p>
        <div class="id-cards-grid" id="idCardsGrid">
            @foreach($students as $student)
                @include('Admin.partials.student_id_card_item')
            @endforeach
        </div>
        <div id="idCardsScrollSentinel" class="text-center small py-3">
            @if($idCardTotal > $students->count())
                Scroll for more cards
            @endif
        </div>
    @endif
</div>

<div class="modal fade sx-id-modal" id="downloadProgressModal" tabindex="-1" aria-hidden="true" data-backdrop="static" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Identity cards</div>
                    <h5 class="modal-title"><i class="fas fa-file-pdf"></i> Generating PDF</h5>
                </div>
                <button type="button" class="btn-close" id="pdfProgressClose" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-file-pdf fa-2x mb-3" style="color:#940000;"></i>
                <h6 class="mb-3">Generating ID card PDF...</h6>
                <div class="progress" style="height: 8px; border-radius:0;">
                    <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%; background:#940000;"></div>
                </div>
                <div id="pdfProgressPercent" class="font-weight-bold mt-2" style="font-size: 14px; color:#000;">0%</div>
                <div id="pdfProgressNote" class="small mt-2"></div>
                <div class="small mt-3">You can close this. The download continues in the background.</div>
            </div>
        </div>
    </div>
</div>
<button type="button" id="pdfProgressChip" class="is-hidden" aria-label="Show download progress">
    <i class="fas fa-file-pdf" style="color:#940000;"></i>
    <span id="pdfProgressChipNote">Generating PDF</span>
    <strong id="pdfProgressChipPercent">0%</strong>
</button>
<style>
    #pdfProgressChip {
        position: fixed;
        right: 16px;
        bottom: 16px;
        z-index: 1040;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 0;
        border-radius: 999px;
        background: #fff;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.18);
        padding: 10px 14px;
        font-size: 13px;
        color: #333;
        cursor: pointer;
    }
    #pdfProgressChip.is-hidden { display: none; }
</style>

@endsection

@push('scripts')
<script>
(function(){
    var $sx = window.jQuery || window.$;
    if (!$sx) return;
    if (typeof $sx.fn.modal !== 'function') {
        $sx.fn.modal = function(action){
            return this.each(function(){
                var el = this;
                if (!(window.bootstrap && bootstrap.Modal)) return;
                var opts = {};
                if (el.getAttribute('data-backdrop') === 'static' || el.getAttribute('data-bs-backdrop') === 'static') {
                    opts.backdrop = 'static';
                    opts.keyboard = false;
                }
                var inst = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el, opts);
                if (action === 'hide' || action === 'dispose') inst.hide();
                else inst.show();
            });
        };
        $sx.fn.modal._sxBs5 = true;
    }
    document.querySelectorAll('.sx-id-modal').forEach(function(m){
        if (m.parentElement !== document.body) document.body.appendChild(m);
    });
})();
</script>
<script>
    $(document).ready(function() {
        const downloadBase = @json(url('admin/student-id-cards/download'));
        const cardsUrl = @json(route('admin.student_id_cards_page'));
        const encryptedClassID = @json($encryptedClassID);
        const subclassID = "{{ $selectedSubclassID }}";
        const pageSize = 9;
        let cardOffset = {{ (int) ($students->count() ?? 0) }};
        let cardTotal = {{ (int) ($idCardTotal ?? 0) }};
        let cardsLoading = false;
        let cardsHasMore = cardOffset < cardTotal;
        let downloadRunning = false;

        function setPdfProgress(percent, note) {
            const pct = Math.max(0, Math.min(100, Math.round(percent)));
            const label = note || '';
            $('#pdfProgressBar').css('width', pct + '%');
            $('#pdfProgressPercent').text(pct + '%');
            $('#pdfProgressNote').text(label);
            $('#pdfProgressChipPercent').text(pct + '%');
            $('#pdfProgressChipNote').text(label);
        }

        function openPdfProgress(note) {
            setPdfProgress(0, note);
            $('#pdfProgressChip').addClass('is-hidden');
            $('#downloadProgressModal').modal('show');
        }

        function finishPdfProgress(note) {
            downloadRunning = false;
            setPdfProgress(100, note);
            setTimeout(function() {
                $('#downloadProgressModal').modal('hide');
                $('#pdfProgressChip').addClass('is-hidden');
            }, 800);
        }

        function buildDownloadUrl(id, extra) {
            const primary = $('#primaryColorPicker').val();
            const secondary = $('#secondaryColorPicker').val();
            let url = downloadBase + '/' + encodeURIComponent(id);
            url += `?primaryColor=${encodeURIComponent(primary)}&secondaryColor=${encodeURIComponent(secondary)}`;
            if (id === 'all') {
                url += `&classID=${encodeURIComponent(encryptedClassID || '')}&subclassID=${encodeURIComponent(subclassID || '')}`;
            }
            if (extra) {
                url += extra;
            }
            return url;
        }

        function shortPdfError(text) {
            const raw = String(text || '');
            if (raw.indexOf('<') !== -1 || raw.length > 180) {
                return 'The file was too large for one download. It is now split into smaller files. Try again.';
            }
            return raw || 'Could not generate the ID card file.';
        }

        function saveBlob(blob, filename) {
            const downloadUrl = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = downloadUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(downloadUrl);
            document.body.removeChild(a);
        }

        function fetchPdf(url) {
            return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/pdf, application/json' } })
                .then(async function(response) {
                    const type = (response.headers.get('content-type') || '').toLowerCase();
                    if (!response.ok || type.indexOf('application/pdf') === -1) {
                        const body = await response.json().catch(function() { return {}; });
                        throw new Error(body.error || 'Could not generate the ID card file.');
                    }
                    let filename = 'Student_ID_Card.pdf';
                    const disposition = response.headers.get('content-disposition') || '';
                    const match = disposition.match(/filename="?([^";]+)"?/i);
                    if (match && match[1]) filename = match[1];
                    return response.blob().then(function(blob) { return { blob: blob, filename: filename }; });
                });
        }

        function downloadPdf(url, filename) {
            if (downloadRunning) {
                $('#downloadProgressModal').modal('show');
                return;
            }
            downloadRunning = true;
            openPdfProgress('Preparing one card');

            let progress = 0;
            const interval = setInterval(function() {
                if (progress < 90) {
                    progress += 4;
                    setPdfProgress(progress, 'Preparing one card');
                }
            }, 400);

            fetchPdf(url)
                .then(function(file) {
                    clearInterval(interval);
                    saveBlob(file.blob, filename || file.filename);
                    finishPdfProgress('Download complete');
                })
                .catch(function(error) {
                    clearInterval(interval);
                    downloadRunning = false;
                    $('#downloadProgressModal').modal('hide');
                    $('#pdfProgressChip').addClass('is-hidden');
                    alert(shortPdfError(error.message));
                });
        }

        function downloadAllCards() {
            if (downloadRunning) {
                $('#downloadProgressModal').modal('show');
                return;
            }
            downloadRunning = true;
            const countUrl = buildDownloadUrl('all', '&count=1');
            openPdfProgress('Counting students');

            fetch(countUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function(response) { return response.json(); })
                .then(async function(info) {
                    const total = parseInt(info.total, 10) || 0;
                    if (!total) {
                        downloadRunning = false;
                        $('#downloadProgressModal').modal('hide');
                        $('#pdfProgressChip').addClass('is-hidden');
                        alert('No students found for this filter.');
                        return;
                    }
                    const chunk = 20;
                    const parts = Math.ceil(total / chunk);
                    for (let i = 0; i < parts; i++) {
                        const startPct = Math.round((i / parts) * 100);
                        const endPct = Math.round(((i + 1) / parts) * 100);
                        let shown = startPct;
                        const fileNote = 'File ' + (i + 1) + ' of ' + parts;
                        setPdfProgress(Math.max(shown, 1), fileNote);
                        const creep = setInterval(function() {
                            if (shown < endPct - 1) {
                                shown += 1;
                                setPdfProgress(shown, fileNote);
                            }
                        }, 700);
                        try {
                            const file = await fetchPdf(buildDownloadUrl('all', '&offset=' + (i * chunk) + '&limit=' + chunk));
                            saveBlob(file.blob, file.filename);
                        } finally {
                            clearInterval(creep);
                        }
                        setPdfProgress(endPct, fileNote);
                    }
                    finishPdfProgress('Downloaded ' + parts + ' file(s)');
                })
                .catch(function(error) {
                    downloadRunning = false;
                    $('#downloadProgressModal').modal('hide');
                    $('#pdfProgressChip').addClass('is-hidden');
                    alert(shortPdfError(error.message));
                });
        }

        function updateCardsLabel() {
            const shown = $('#idCardsGrid .id-card-container').length;
            $('#idCardsCountLabel').text('Showing ' + shown + ' of ' + cardTotal + ' cards. Scroll to load more.');
            $('#idCardsScrollSentinel').text(cardsHasMore ? 'Scroll for more cards' : '');
        }

        function loadMoreCards() {
            if (cardsLoading || !cardsHasMore) return;
            cardsLoading = true;
            $('#idCardsScrollSentinel').text('Loading more cards...');
            const url = cardsUrl
                + '?offset=' + encodeURIComponent(cardOffset)
                + '&classID=' + encodeURIComponent(encryptedClassID || '')
                + '&subclassID=' + encodeURIComponent(subclassID || '');
            fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.html) {
                        $('#idCardsGrid').append(data.html);
                    }
                    cardOffset = parseInt(data.next, 10) || cardOffset;
                    cardTotal = parseInt(data.total, 10) || cardTotal;
                    cardsHasMore = !!data.hasMore;
                    updateCardsLabel();
                })
                .catch(function() {
                    $('#idCardsScrollSentinel').text('Could not load more cards.');
                })
                .finally(function() {
                    cardsLoading = false;
                });
        }

        $('#pdfProgressClose').on('click', function() {
            $('#downloadProgressModal').modal('hide');
        });
        $('#downloadProgressModal').on('hidden.bs.modal', function() {
            if (downloadRunning) {
                $('#pdfProgressChip').removeClass('is-hidden');
            }
        });
        $('#downloadProgressModal').on('shown.bs.modal', function() {
            $('#pdfProgressChip').addClass('is-hidden');
        });
        $('#pdfProgressChip').on('click', function() {
            if (downloadRunning) {
                $('#downloadProgressModal').modal('show');
            }
        });

        $('#downloadAllBtn').on('click', function() {
            downloadAllCards();
        });

        $(document).on('click', '.download-card-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const id = $(this).data('id');
            if (!id) return;
            downloadPdf(buildDownloadUrl(id), 'Student_ID_Card.pdf');
        });

        $(document).on('click', '.flip-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).closest('.id-card-container').toggleClass('flipped');
        });

        if (cardsHasMore && 'IntersectionObserver' in window) {
            const sentinel = document.getElementById('idCardsScrollSentinel');
            if (sentinel) {
                const observer = new IntersectionObserver(function(entries) {
                    if (entries[0] && entries[0].isIntersecting) {
                        loadMoreCards();
                    }
                }, { rootMargin: '200px' });
                observer.observe(sentinel);
            }
        }

        $('#flipAllBtn').on('click', function() {
            $('.id-card-container').toggleClass('flipped');
            if ($('.id-card-container').first().hasClass('flipped')) {
                $(this).html('<i class="fas fa-eye"></i> Show front');
            } else {
                $(this).html('<i class="fas fa-sync-alt"></i> Flip all');
            }
        });

        $('#primaryColorPicker').on('input', function() {
            document.documentElement.style.setProperty('--id-primary-color', $(this).val());
        });

        $('#secondaryColorPicker').on('input', function() {
            document.documentElement.style.setProperty('--id-secondary-color', $(this).val());
        });
    });
</script>
@endpush
