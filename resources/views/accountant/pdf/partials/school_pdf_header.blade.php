@include('accountant.pdf.partials.school_pdf_assets')
@php
    extract(accountantPdfSchoolAssets($school));
@endphp

<style>
    .sx-fin-header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #940000; padding-bottom: 10px; }
    .sx-fin-logo-row { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
    .sx-fin-logo-row td { border: none; vertical-align: middle; padding: 0; }
    .sx-fin-logo-side { width: 22%; text-align: center; }
    .sx-fin-logo-side img { max-height: 70px; max-width: 110px; }
    .sx-fin-logo-center { width: 56%; text-align: center; padding: 0 8px; }
    .sx-fin-school-name { font-size: 17px; font-weight: bold; color: #940000; text-transform: uppercase; line-height: 1.25; }
    .sx-fin-school-meta { font-size: 10px; color: #444; line-height: 1.35; margin-top: 2px; }
    .sx-fin-report-title { font-size: 13px; font-weight: bold; margin-top: 8px; background: #f8f9fa; padding: 5px 8px; text-transform: uppercase; }
</style>

<div class="sx-fin-header">
    <table class="sx-fin-logo-row">
        <tr>
            <td class="sx-fin-logo-side">
                @if($schoolOrgLogoBase64)
                    <img src="{{ $schoolOrgLogoBase64 }}" alt="Organization Logo">
                @elseif($schoolLogoBase64)
                    <img src="{{ $schoolLogoBase64 }}" alt="School Logo">
                @endif
            </td>
            <td class="sx-fin-logo-center">
                <div class="sx-fin-school-name">{{ $school->school_name ?? 'School' }}</div>
                <div class="sx-fin-school-meta">
                    @if(!empty($school->registration_number))
                        Reg. No: {{ $school->registration_number }}
                        @if(!empty($school->exam_center_number)) | @endif
                    @endif
                    @if(!empty($school->exam_center_number))
                        Exam Centre: {{ $school->exam_center_number }}
                    @endif
                </div>
                <div class="sx-fin-school-meta">
                    @if(!empty($school->address)){{ $school->address }}@endif
                    @if(!empty($school->ward) || !empty($school->district) || !empty($school->region))
                        @if(!empty($school->address)) · @endif
                        {{ collect([$school->ward ?? null, $school->district ?? null, $school->region ?? null])->filter()->implode(', ') }}
                    @endif
                    @if(!empty($school->country_code))
                        · {{ \App\Services\PublicHolidaysService::countryName($school->country_code) }}
                    @endif
                </div>
                <div class="sx-fin-school-meta">
                    @if($schoolPhones) Phone: {{ $schoolPhones }} @endif
                    @if(!empty($school->email))
                        @if($schoolPhones) | @endif Email: {{ $school->email }}
                    @endif
                </div>
                @if(!empty($school->is_under_organization) && !empty($school->organization_name))
                    <div class="sx-fin-school-meta"><strong>Under:</strong> {{ $school->organization_name }}</div>
                @endif
            </td>
            <td class="sx-fin-logo-side">
                @if($schoolOrgLogoBase64 && $schoolLogoBase64)
                    <img src="{{ $schoolLogoBase64 }}" alt="School Logo">
                @elseif($schoolStampBase64)
                    <img src="{{ $schoolStampBase64 }}" alt="School Stamp" style="opacity:0.9;">
                @endif
            </td>
        </tr>
    </table>
    <div class="sx-fin-report-title">{{ $reportTitle ?? ($title ?? 'Financial Report') }}</div>
</div>
