@php
    $skipSplash = true;
    $isPortalUser = auth('online_application')->check();
    $portalActive = 'apply';
    $schoolName = $school->school_name;
    $schoolLogoUrl = $school->school_logo
        ? url($school->school_logo)
        : url('/images/shuleXpert.jpg');
    $landingLogoUrl = \App\Models\School::publicAssetUrl($school->school_logo);
    $locationBits = array_filter([
        $school->school_type,
        $school->ownership,
        $school->region,
        $school->district,
    ]);
    $locationLine = implode(' · ', array_filter([
        $school->region,
        $school->district,
        $school->ward,
    ]));
    $phoneDisplay = $school->formattedPhones() ? $school->phone : null;
    $classCount = (int) ($card['classesWithSpaces']->count() ?? 0);
    $feeClassCount = (int) $feesByClass->count();
    $seoDesc = 'Apply online to ' . $schoolName
        . (!empty($locationBits) ? ' (' . implode(', ', $locationBits) . ')' : '')
        . '. View available classes, admission spaces, and fee structure, then submit your student admission application on ShuleXpert by EmCa Techonology.';
    // Public marketing landing is indexable; portal chrome (logged-in) stays noindex.
    $seo = [
        'title' => $schoolName . ' Online Application, Apply Now | ShuleXpert',
        'description' => \Illuminate\Support\Str::limit($seoDesc, 160, ''),
        'keywords' => implode(', ', array_filter([
            $schoolName,
            $school->region,
            $school->district,
            $school->school_type,
            'online school application Tanzania',
            'school admission',
            'apply to school online',
            'ShuleXpert',
            'EmCa Techonology',
        ])),
        'canonical' => $schoolUrl,
        'type' => 'website',
        'image' => $schoolLogoUrl,
        'favicon' => $school->school_logo ? $schoolLogoUrl : null,
        'robots' => $isPortalUser
            ? 'noindex, follow'
            : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
    ];
    $loginUrl = route('online_application.auth.login', ['redirect' => $schoolUrl ?? request()->getRequestUri()]);
    $registerUrl = route('online_application.auth.register', ['redirect' => $schoolUrl ?? request()->getRequestUri()]);
@endphp
@extends($isPortalUser ? 'layouts.online_application_portal' : 'layouts.site')

{{-- Inline so production still styles even if public/css assets are stale/missing. --}}
@push('styles')
<style id="sx-school-landing-css">
{!! file_get_contents(public_path('css/shulexpert-school-landing.css')) !!}
</style>
@endpush

@section('content')
<section class="sx-sl {{ $isPortalUser ? 'sx-sl--portal sx-oa-portal' : '' }}">
    {{-- Full-bleed school hero --}}
    <div class="sx-sl-hero" aria-label="{{ $schoolName }} online application">
        <div class="sx-sl-hero__bg" aria-hidden="true"></div>
        <div class="sx-sl-hero__glow" aria-hidden="true"></div>
        <div class="container sx-sl-hero__inner">
            <nav class="sx-sl-crumb" aria-label="Breadcrumb">
                <a href="{{ route('site.home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('online_application') }}">Online Application</a>
                <span aria-hidden="true">/</span>
                <span>{{ $schoolName }}</span>
            </nav>

            <div class="sx-sl-hero__main">
                <div class="sx-sl-hero__brand">
                    @if($landingLogoUrl)
                        <img src="{{ $landingLogoUrl }}"
                             alt="{{ $schoolName }} logo"
                             class="sx-sl-logo"
                             width="112"
                             height="112"
                             onerror="this.style.display='none'; var p=this.nextElementSibling; if(p){ p.hidden=false; p.removeAttribute('hidden'); }">
                        <div class="sx-sl-logo sx-sl-logo--ph" hidden aria-hidden="true">
                            <i class="fa fa-university"></i>
                        </div>
                    @else
                        <div class="sx-sl-logo sx-sl-logo--ph" aria-hidden="true">
                            <i class="fa fa-university"></i>
                        </div>
                    @endif
                    <p class="sx-sl-kicker">Online admission · ShuleXpert</p>
                    <h1 class="sx-sl-name">{{ $schoolName }}</h1>
                    <p class="sx-sl-lead">
                        Apply for a place online — view classes and fees, then submit your student application.
                    </p>
                    @if($locationLine || $school->school_type)
                        <p class="sx-sl-place">
                            @if($school->school_type)
                                <span>{{ $school->school_type }}</span>
                            @endif
                            @if($school->ownership)
                                <span>{{ $school->ownership }}</span>
                            @endif
                            @if($locationLine)
                                <span><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $locationLine }}</span>
                            @endif
                        </p>
                    @endif
                </div>

                <div class="sx-sl-hero__cta">
                    @auth('online_application')
                        <a href="#sx-school-classes" class="sx-sl-btn sx-sl-btn--primary">
                            <i class="fa fa-graduation-cap" aria-hidden="true"></i> Choose a class
                        </a>
                        <a href="{{ route('online_application.portal.dashboard') }}" class="sx-sl-btn sx-sl-btn--ghost">
                            My Dashboard
                        </a>
                    @else
                        <a href="{{ $loginUrl }}" class="sx-sl-btn sx-sl-btn--primary">
                            <i class="fa fa-sign-in" aria-hidden="true"></i> Login to apply
                        </a>
                        <a href="{{ $registerUrl }}" class="sx-sl-btn sx-sl-btn--ghost">
                            Create account
                        </a>
                    @endauth
                    <div class="sx-sl-hero__links">
                        <a href="#sx-school-fees"><i class="fa fa-money" aria-hidden="true"></i> Fees</a>
                        <a href="#sx-school-classes"><i class="fa fa-list" aria-hidden="true"></i> Classes</a>
                        <button type="button" id="sxCopySchoolLink" data-url="{{ $schoolUrl }}">
                            <i class="fa fa-link" aria-hidden="true"></i> Copy link
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container sx-sl-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="sx-sl-pulse" aria-label="School snapshot">
            <div class="sx-sl-pulse__item">
                <span class="sx-sl-pulse__val">{{ $classCount }}</span>
                <span class="sx-sl-pulse__lab">Open classes</span>
            </div>
            <div class="sx-sl-pulse__item">
                <span class="sx-sl-pulse__val">{{ $feeClassCount }}</span>
                <span class="sx-sl-pulse__lab">Fee schedules</span>
            </div>
            @if($school->established_year)
                <div class="sx-sl-pulse__item">
                    <span class="sx-sl-pulse__val">{{ $school->established_year }}</span>
                    <span class="sx-sl-pulse__lab">Established</span>
                </div>
            @endif
            <div class="sx-sl-pulse__item sx-sl-pulse__item--wide">
                <span class="sx-sl-pulse__val sx-sl-pulse__val--sm">Free to apply</span>
                <span class="sx-sl-pulse__lab">No application fee on ShuleXpert</span>
            </div>
        </div>

        <div class="sx-sl-grid">
            <div class="sx-sl-main">
                <section class="sx-sl-panel" aria-labelledby="sx-school-info-title">
                    <header class="sx-sl-panel__head">
                        <h2 id="sx-school-info-title">School information</h2>
                        <p>Contact and location details for {{ $schoolName }}.</p>
                    </header>
                    <div class="sx-sl-facts">
                        @if($phoneDisplay)
                            <a class="sx-sl-fact" href="tel:{{ preg_replace('/\s+/', '', $phoneDisplay) }}">
                                <span class="sx-sl-fact__ico" aria-hidden="true"><i class="fa fa-phone"></i></span>
                                <span>
                                    <strong>Phone</strong>
                                    <em>{{ $phoneDisplay }}</em>
                                </span>
                            </a>
                        @endif
                        @if($school->email)
                            <a class="sx-sl-fact" href="mailto:{{ $school->email }}">
                                <span class="sx-sl-fact__ico" aria-hidden="true"><i class="fa fa-envelope"></i></span>
                                <span>
                                    <strong>Email</strong>
                                    <em>{{ $school->email }}</em>
                                </span>
                            </a>
                        @endif
                        @if($school->address)
                            <div class="sx-sl-fact">
                                <span class="sx-sl-fact__ico" aria-hidden="true"><i class="fa fa-map"></i></span>
                                <span>
                                    <strong>Address</strong>
                                    <em>{{ $school->address }}</em>
                                </span>
                            </div>
                        @endif
                        @if($school->ward)
                            <div class="sx-sl-fact">
                                <span class="sx-sl-fact__ico" aria-hidden="true"><i class="fa fa-map-o"></i></span>
                                <span>
                                    <strong>Ward</strong>
                                    <em>{{ $school->ward }}</em>
                                </span>
                            </div>
                        @endif
                        @if($school->village)
                            <div class="sx-sl-fact">
                                <span class="sx-sl-fact__ico" aria-hidden="true"><i class="fa fa-home"></i></span>
                                <span>
                                    <strong>Village</strong>
                                    <em>{{ $school->village }}</em>
                                </span>
                            </div>
                        @endif
                        @if($school->established_year)
                            <div class="sx-sl-fact">
                                <span class="sx-sl-fact__ico" aria-hidden="true"><i class="fa fa-calendar"></i></span>
                                <span>
                                    <strong>Established</strong>
                                    <em>{{ $school->established_year }}</em>
                                </span>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="sx-sl-panel" id="sx-school-classes" aria-labelledby="sx-school-classes-title">
                    <header class="sx-sl-panel__head">
                        <h2 id="sx-school-classes-title">{{ __('site.apply_available_classes') }}</h2>
                        <p>Select a class with open spaces to start your application.</p>
                    </header>

                    @guest('online_application')
                        <div class="sx-sl-gate">
                            <div class="sx-sl-gate__ico" aria-hidden="true"><i class="fa fa-lock"></i></div>
                            <h3>{{ __('site.apply_login_to_apply') }}</h3>
                            <p>{{ __('site.apply_login_gate_text') }}</p>
                            <div class="sx-sl-gate__actions">
                                <a href="{{ $loginUrl }}" class="sx-sl-btn sx-sl-btn--primary">
                                    <i class="fa fa-sign-in" aria-hidden="true"></i>
                                    {{ __('site.apply_login_to_apply') }}
                                </a>
                                <a href="{{ $registerUrl }}" class="sx-sl-btn sx-sl-btn--ghost sx-sl-btn--dark">
                                    Create account
                                </a>
                            </div>
                        </div>
                    @else
                        @if($classCount === 0)
                            <div class="sx-sl-empty sx-sl-empty--warn">
                                <i class="fa fa-info-circle" aria-hidden="true"></i>
                                <h3>{{ __('site.apply_no_classes') }}</h3>
                                <p>Check back later or contact the school for admission openings.</p>
                            </div>
                        @else
                            <div class="sx-sl-classes">
                                @foreach($card['classesWithSpaces'] as $class)
                                    @include('partials.online_application_class_row', [
                                        'class' => $class,
                                        'requireAuth' => false,
                                        'hideSpaces' => true,
                                    ])
                                @endforeach
                            </div>
                        @endif
                    @endguest
                </section>
            </div>

            <aside class="sx-sl-aside" id="sx-school-fees" aria-labelledby="sx-school-fees-title">
                <section class="sx-sl-panel sx-sl-panel--aside">
                    <header class="sx-sl-panel__head">
                        <h2 id="sx-school-fees-title">Fee structure</h2>
                        <p>Published fees by class. Download a PDF if you need a printed copy.</p>
                    </header>

                    @if($feesByClass->isEmpty())
                        <div class="sx-sl-empty">
                            <i class="fa fa-money" aria-hidden="true"></i>
                            <h3>No fee structure published</h3>
                            <p>Contact the school for current fees.</p>
                        </div>
                    @else
                        <div class="sx-sl-fee-toolbar">
                            <button type="button"
                                class="sx-sl-btn sx-sl-btn--ghost sx-sl-btn--dark sx-fee-pdf-btn"
                                data-class-ids="{{ $feesByClass->keys()->implode(',') }}"
                                data-label="All Classes">
                                <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Download all
                            </button>
                        </div>
                        @foreach($feesByClass as $classID => $fees)
                            @php
                                $classLabel = optional(optional($fees->first())->class)->class_name
                                    ?? optional($card['classesWithSpaces']->firstWhere('classID', (int) $classID))['className']
                                    ?? ('Class #' . $classID);
                            @endphp
                            <div class="sx-sl-fee">
                                <div class="sx-sl-fee__head">
                                    <h3>{{ $classLabel }}</h3>
                                    <button type="button"
                                        class="sx-sl-fee__pdf sx-fee-pdf-btn"
                                        data-class-ids="{{ (int) $classID }}"
                                        data-label="{{ $classLabel }}">
                                        <i class="fa fa-download" aria-hidden="true"></i> PDF
                                    </button>
                                </div>
                                <ul class="sx-sl-fee__list">
                                    @foreach($fees as $fee)
                                        <li>
                                            <div class="sx-sl-fee__row">
                                                <strong>{{ $fee->fee_name }}</strong>
                                                <span>{{ number_format((float) $fee->amount, 0) }} TZS</span>
                                            </div>
                                            @if($fee->relationLoaded('breakdowns') && $fee->breakdowns->count())
                                                <ul class="sx-sl-fee__break">
                                                    @foreach($fee->breakdowns as $b)
                                                        <li>
                                                            {{ $b->item_name ?? $b->name ?? 'Item' }}
                                                            · {{ number_format((float) ($b->amount ?? 0), 0) }} TZS
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    @endif
                </section>
            </aside>
        </div>
    </div>
</section>

{{-- Fees PDF download progress (same pattern as manage_fees) --}}
<div class="modal fade" id="sxFeePdfProgressModal" data-backdrop="static" tabindex="-1" style="z-index: 10000;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <i class="fa fa-file-pdf-o text-danger" style="font-size: 3rem; animation: sxFeePulse 1.5s infinite;"></i>
                </div>
                <h5 class="mb-4" style="color: #940000; font-weight: bold; font-family: 'Century Gothic', CenturyGothic, sans-serif;">
                    Generating Fees Structure Report
                </h5>
                <div class="progress mb-2" style="height: 12px; border-radius: 0 !important;">
                    <div id="sxFeePdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                        role="progressbar" style="width: 0%; border-radius: 0 !important;"></div>
                </div>
                <div id="sxFeePdfProgressPercent" class="font-weight-bold text-muted" style="font-size: 14px;">0%</div>
                <p class="mt-3 text-muted small mb-0">Sawa, tafadhali subiri kidogo wakati tunaandaa ripoti yako ya ada.</p>
            </div>
        </div>
    </div>
</div>
<style>
@keyframes sxFeePulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var copyBtn = document.getElementById('sxCopySchoolLink');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var url = copyBtn.getAttribute('data-url') || '';
            if (!url) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function () {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Link copied', text: 'You can forward this link for online applications.', timer: 2200, showConfirmButton: false });
                    } else {
                        alert('Link copied. You can forward it for online applications.');
                    }
                }).catch(function () {
                    window.prompt('Copy this application link:', url);
                });
            } else {
                window.prompt('Copy this application link:', url);
            }
        });
    }

    var feesPdfUrl = @json(route('online_application.fees_structure_pdf'));
    var schoolToken = @json($token);

    function showFeePdfError(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: 'Download failed', text: message || 'Could not generate fee structure PDF.' });
        } else {
            alert(message || 'Could not generate fee structure PDF.');
        }
    }

    function runFeesStructurePdfExport(classIDs, classLabel) {
        if (typeof jQuery === 'undefined') {
            showFeePdfError('Page scripts are not ready. Please refresh and try again.');
            return;
        }
        var $ = jQuery;
        var url = feesPdfUrl + '?token=' + encodeURIComponent(schoolToken);
        (classIDs || []).forEach(function (id) {
            if (id) url += '&classIDs[]=' + encodeURIComponent(id);
        });

        var safeName = String(classLabel || 'All_Classes').replace(/\s+/g, '_').replace(/[^\w\-]+/g, '');

        $('#sxFeePdfProgressModal').modal('show');
        $('#sxFeePdfProgressBar').css('width', '0%');
        $('#sxFeePdfProgressPercent').text('0%');

        var progress = 0;
        var interval = setInterval(function () {
            if (progress < 95) {
                progress += 2 + Math.random() * 5;
                if (progress > 95) progress = 95;
                $('#sxFeePdfProgressBar').css('width', progress + '%');
                $('#sxFeePdfProgressPercent').text(Math.round(progress) + '%');
            }
        }, 300);

        fetch(url, { headers: { 'Accept': 'application/pdf,application/json' } })
            .then(function (response) {
                if (!response.ok) {
                    return response.json().catch(function () { return {}; }).then(function (data) {
                        throw new Error((data && data.error) || ('Server error: ' + response.status));
                    });
                }
                return response.blob();
            })
            .then(function (blob) {
                clearInterval(interval);
                $('#sxFeePdfProgressBar').css('width', '100%');
                $('#sxFeePdfProgressPercent').text('100%');

                setTimeout(function () {
                    var downloadUrl = window.URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = downloadUrl;
                    a.download = 'Fees_Structure_' + safeName + '_' + new Date().toISOString().slice(0, 10) + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    document.body.removeChild(a);
                    setTimeout(function () {
                        $('#sxFeePdfProgressModal').modal('hide');
                    }, 500);
                }, 400);
            })
            .catch(function (error) {
                clearInterval(interval);
                $('#sxFeePdfProgressModal').modal('hide');
                showFeePdfError(error.message || 'Failed to generate PDF.');
            });
    }

    document.querySelectorAll('.sx-fee-pdf-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var raw = btn.getAttribute('data-class-ids') || '';
            var ids = raw.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
            var label = btn.getAttribute('data-label') || 'Fees';
            runFeesStructurePdfExport(ids, label);
        });
    });
});
</script>
@endpush

@push('schema')
@php
    $schoolSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        '@id' => $schoolUrl . '#school',
        'name' => $schoolName,
        'url' => $schoolUrl,
        'image' => $schoolLogoUrl,
        'logo' => $schoolLogoUrl,
        'description' => $seo['description'],
        'telephone' => $school->formattedPhones() ?: null,
        'email' => $school->email ?: null,
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $school->address ?: null,
            'addressLocality' => $school->district ?: ($school->ward ?: null),
            'addressRegion' => $school->region ?: null,
            'addressCountry' => 'TZ',
        ]),
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Tanzania',
        ],
    ];

    $webpageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => $schoolUrl . '#webpage',
        'url' => $schoolUrl,
        'name' => $seo['title'],
        'description' => $seo['description'],
        'inLanguage' => 'en-TZ',
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => 'ShuleXpert',
            'url' => url('/'),
        ],
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => $schoolLogoUrl,
        ],
        'about' => ['@id' => $schoolUrl . '#school'],
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $schoolName . ' Online Application',
                'item' => $schoolUrl,
            ],
        ],
    ];

    $offerSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Offer',
        'name' => 'Online admission application | ' . $schoolName,
        'url' => $schoolUrl,
        'description' => 'Submit a student admission application online to ' . $schoolName . ' via ShuleXpert.',
        'availability' => 'https://schema.org/InStock',
        'price' => '0',
        'priceCurrency' => 'TZS',
        'seller' => ['@id' => $schoolUrl . '#school'],
        'offeredBy' => [
            '@type' => 'Organization',
            'name' => 'EmCa Techonology',
            'url' => url('/'),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schoolSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($webpageSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($offerSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
