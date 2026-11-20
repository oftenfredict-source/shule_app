@include('accountant.pdf.partials.school_pdf_assets')
@php
    extract(accountantPdfSchoolAssets($school));
@endphp

<style>
    .sx-fin-sig-wrap { margin-top: 36px; page-break-inside: avoid; }
    .sx-fin-sig-table { width: 100%; border-collapse: collapse; }
    .sx-fin-sig-table td { border: none; vertical-align: bottom; padding: 0 8px; text-align: center; width: 33.33%; }
    .sx-fin-sig-img { height: 48px; margin-bottom: 4px; }
    .sx-fin-sig-img img { max-width: 160px; max-height: 48px; }
    .sx-fin-stamp-img img { max-width: 100px; max-height: 100px; opacity: 0.88; }
    .sx-fin-sig-line { border-top: 1.5px solid #940000; width: 150px; margin: 0 auto; display: block; }
    .sx-fin-sig-label { font-size: 9px; color: #940000; font-weight: bold; padding-top: 5px; display: block; text-transform: uppercase; }
    .sx-fin-sig-sub { font-size: 8px; color: #777; display: block; margin-top: 2px; }
    .sx-fin-sig-date { font-size: 8px; color: #555; margin-top: 10px; display: block; }
</style>

<div class="sx-fin-sig-wrap">
    <table class="sx-fin-sig-table">
        <tr>
            <td>
                <div class="sx-fin-sig-img"></div>
                <span class="sx-fin-sig-line"></span>
                <span class="sx-fin-sig-label">School Secretary</span>
                <span class="sx-fin-sig-sub">Name &amp; Signature</span>
                <span class="sx-fin-sig-date">Date: ____________________</span>
            </td>
            <td>
                <div class="sx-fin-stamp-img">
                    @if(!empty($schoolStampBase64))
                        <img src="{{ $schoolStampBase64 }}" alt="Official Stamp">
                    @endif
                </div>
                <span class="sx-fin-sig-sub" style="margin-top:8px;">Official School Stamp</span>
            </td>
            <td>
                <div class="sx-fin-sig-img">
                    @if(!empty($schoolSignBase64))
                        <img src="{{ $schoolSignBase64 }}" alt="Headmaster Signature">
                    @endif
                </div>
                <span class="sx-fin-sig-line"></span>
                <span class="sx-fin-sig-label">Headmaster</span>
                <span class="sx-fin-sig-sub">Name &amp; Signature</span>
                <span class="sx-fin-sig-date">Date: ____________________</span>
            </td>
        </tr>
    </table>
</div>
