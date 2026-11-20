@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'School - ShuleXpert')
@section('page_title', 'School')
@section('page_breadcrumb', 'School')
@section('content')

@php
    $isAdminUser = Session::get('user_type') === 'Admin';

    // Cards link to management pages only for Admin and only when the route exists.
    $schoolCardHref = function (string $routeName) use ($isAdminUser) {
        return ($isAdminUser && \Illuminate\Support\Facades\Route::has($routeName)) ? route($routeName) : null;
    };

    $mainStats = [
        ['label' => 'Students',  'value' => $totalStudents,  'note' => 'Registered students', 'icon' => 'fi-rr-users',         'href' => $schoolCardHref('manage_student')],
        ['label' => 'Teachers',  'value' => $totalTeachers,  'note' => 'Teaching staff',      'icon' => 'fi-rr-chalkboard-user', 'href' => $schoolCardHref('manageTeachers')],
        ['label' => 'Parents',   'value' => $totalParents,   'note' => 'Registered parents',  'icon' => 'fi-rr-family',        'href' => $schoolCardHref('manage_parents')],
        ['label' => 'Subjects',  'value' => $totalSubjects,  'note' => 'Offered subjects',    'icon' => 'fi-rr-book-alt',      'href' => $schoolCardHref('manageSubjects')],
        ['label' => 'Classes',   'value' => $totalClasses,   'note' => 'Class levels',        'icon' => 'fi-rr-apps',          'href' => $schoolCardHref('manageClasses')],
        ['label' => 'Subclasses','value' => $totalSubclasses,'note' => 'Streams / sections',  'icon' => 'fi-rr-layers',        'href' => $schoolCardHref('manageClasses')],
        ['label' => 'Active Students', 'value' => $activeStudents, 'note' => 'Currently enrolled', 'icon' => 'fi-rr-check-circle', 'href' => $schoolCardHref('manage_student')],
        ['label' => 'Active Teachers', 'value' => $activeTeachers, 'note' => 'Currently active',   'icon' => 'fi-rr-user-check',   'href' => $schoolCardHref('manageTeachers')],
    ];

    $extraStats = [
        ['label' => 'Inactive Students', 'value' => $inactiveStudents, 'icon' => 'fi-rr-cross-circle'],
        ['label' => 'Inactive Teachers', 'value' => $inactiveTeachers, 'icon' => 'fi-rr-user-slash'],
        ['label' => 'Recent Admissions (30 Days)', 'value' => $recentAdmissions, 'icon' => 'fi-rr-user-add'],
    ];

    $studentsByClassList = collect($studentsByClass);
    $schoolSocialLinks = $school->socialMediaLinks();
@endphp

<style>
    /* ===== School page (GXON / sx-admin-dash look) ===== */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash p,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash span:not(.badge),
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash small,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash strong,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash div,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash h5,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash h6,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .card-title,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .stat-label,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .stat-value,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash .text-muted,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-admin-dash a:not(.btn) {
        color: #000 !important;
    }
    .sx-admin-dash .btn-primary,
    .sx-admin-dash a.btn-primary,
    .sx-admin-dash .text-white,
    .sx-admin-dash .badge,
    .sx-admin-dash .avatar,
    .sx-admin-dash .avatar span,
    .sx-admin-dash .avatar i,
    .sx-admin-dash .school-sm-display-icon,
    .sx-admin-dash .school-sm-display-icon i {
        color: #fff !important;
    }
    .sx-admin-dash .card {
        border-radius: 0.35rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-admin-dash a.stat-card,
    .sx-admin-dash .stat-card {
        display: block;
        text-decoration: none;
        background: #fff !important;
        border: 1px solid #e6e6e6;
        border-top: 4px solid #940000;
        border-radius: 0;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        transition: box-shadow 0.15s ease, transform 0.15s ease;
        color: inherit;
    }
    .sx-admin-dash a.stat-card:hover {
        box-shadow: 0 4px 14px rgba(148, 0, 0, 0.12);
        transform: translateY(-1px);
        color: inherit;
    }
    .sx-admin-dash .stat-card .card-body {
        padding: 1rem 1.15rem 1.1rem;
    }
    .sx-admin-dash .stat-label {
        display: block;
        margin: 0 0 0.45rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        line-height: 1.2;
    }
    .sx-admin-dash .stat-value {
        display: block;
        margin: 0;
        font-size: 1.45rem;
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.02em;
        word-break: break-word;
    }
    .sx-admin-dash .stat-note {
        display: block;
        margin-top: 0.35rem;
        font-size: 0.75rem;
        color: #666 !important;
    }
    .sx-admin-dash .avatar {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        overflow: hidden;
    }
    .sx-admin-dash .bg-brand { background: #940000 !important; }
    .sx-admin-dash .panel-card .card-body { padding: 1.25rem 1.35rem; }
    .sx-admin-dash .btn-outline-light {
        border: 1px solid #940000 !important;
        color: #940000 !important;
        background: #fff !important;
        border-radius: 0;
        font-weight: 600;
    }
    .sx-admin-dash .btn-outline-light:hover,
    .sx-admin-dash .btn-outline-light:focus {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .sx-admin-dash .chart-wrap {
        position: relative;
        width: 100%;
        height: 240px;
    }
    .sx-admin-dash .chart-wrap.is-wide { height: 300px; }

    /* School identity */
    .sx-admin-dash .school-logo-preview {
        width: 72px;
        height: 72px;
        min-width: 72px;
        border-radius: 10px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid #e6e6e6;
        flex-shrink: 0;
    }
    .sx-admin-dash .school-logo-preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .sx-admin-dash .school-title {
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .sx-admin-dash .school-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
        gap: 12px;
    }
    .sx-admin-dash .info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 0.75rem 0.85rem;
        background: #f8f9fa;
        border: 1px solid #eee;
        border-left: 4px solid #940000;
        min-width: 0;
    }
    .sx-admin-dash .info-item .avatar {
        width: 34px;
        height: 34px;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .sx-admin-dash .info-item-content { flex: 1; min-width: 0; }
    .sx-admin-dash .info-item-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
        margin-bottom: 2px;
    }
    .sx-admin-dash .info-item-value {
        font-size: 0.95rem;
        font-weight: 500;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .sx-admin-dash .gender-pill {
        border: 1px solid #eee;
        border-left: 4px solid #940000;
        background: #fff;
        padding: 0.65rem 0.9rem;
        text-align: center;
    }
    .sx-admin-dash .gender-pill .gp-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
    }
    .sx-admin-dash .gender-pill .gp-value {
        font-size: 1.25rem;
        font-weight: 700;
    }

    /* Edit School modal — keep footer (Save) always visible */
    #editSchoolModal .modal-dialog {
        max-height: calc(100vh - 2rem);
        margin: 1rem auto;
    }
    #editSchoolModal .modal-content {
        max-height: calc(100vh - 2rem);
        overflow: hidden;
    }
    #editSchoolModal .edit-school-form {
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 2rem);
        min-height: 0;
    }
    #editSchoolModal .modal-header {
        border-bottom: 1px solid #eee;
        align-items: flex-start;
        flex-shrink: 0;
    }
    #editSchoolModal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto;
        min-height: 0;
        max-height: none;
    }
    #editSchoolModal .modal-footer {
        flex-shrink: 0;
        background: #fff;
        border-top: 1px solid #eee;
        position: sticky;
        bottom: 0;
        z-index: 5;
        gap: 0.5rem;
    }
    #editSchoolModal .sx-reg-kicker {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #940000;
        margin-bottom: 0.15rem;
    }
    #editSchoolModal .modal-title {
        font-weight: 700;
        color: #111;
    }
    #editSchoolModal .form-section {
        border: 1px solid #eee;
        background: #fff;
        padding: 1rem 1.1rem 1.15rem;
        margin-bottom: 1rem;
    }
    #editSchoolModal .form-section:last-child { margin-bottom: 0; }
    #editSchoolModal .form-section-title {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin: 0 0 0.85rem;
        padding-bottom: 0.55rem;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        color: #940000;
    }
    #editSchoolModal .form-label {
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 0.35rem;
        color: #222;
    }
    #editSchoolModal .form-control,
    #editSchoolModal .form-select {
        border-radius: 0;
        min-height: 38px;
    }
    #editSchoolModal textarea.form-control {
        min-height: auto;
    }
    #editSchoolModal .form-text,
    #editSchoolModal .form-hint {
        display: block;
        margin-top: 0.3rem;
        font-size: 0.75rem;
        color: #6c757d;
    }
    #editSchoolModal .form-control:focus,
    #editSchoolModal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.15rem rgba(148, 0, 0, 0.12);
    }
    #editSchoolModal .org-fields-box {
        border: 1px solid #eee;
        background: #fafafa;
        padding: 0.9rem 1rem;
    }
    #editSchoolModal .modal-footer .btn {
        border-radius: 0;
        font-weight: 600;
        min-width: 120px;
        padding: 0.55rem 1.1rem;
    }
    #editSchoolModal .btn-save {
        background: #940000 !important;
        border: 1px solid #940000 !important;
        color: #fff !important;
    }
    #editSchoolModal .btn-save:hover,
    #editSchoolModal .btn-save:focus {
        background: #7a0000 !important;
        border-color: #7a0000 !important;
        color: #fff !important;
    }
    #editSchoolModal .modal-footer .btn-secondary,
    #editSchoolModal .btn-close-school {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
    }
    #editSchoolModal .modal-footer .btn-secondary:hover,
    #editSchoolModal .btn-close-school:hover {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }

    /* Dark mode */
    html[data-sx-theme="dark"] .sx-admin-dash .card,
    html[data-bs-theme="dark"] .sx-admin-dash .card,
    html[data-sx-theme="dark"] .sx-admin-dash .panel-card,
    html[data-bs-theme="dark"] .sx-admin-dash .panel-card,
    html[data-sx-theme="dark"] .sx-admin-dash .gender-pill,
    html[data-bs-theme="dark"] .sx-admin-dash .gender-pill {
        background: #24181c !important;
        border-color: rgba(255, 180, 180, 0.16) !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .info-item,
    html[data-bs-theme="dark"] .sx-admin-dash .info-item {
        background: #2c1d22 !important;
        border-color: rgba(255, 180, 180, 0.16) !important;
        border-left-color: #940000 !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .school-logo-preview,
    html[data-bs-theme="dark"] .sx-admin-dash .school-logo-preview {
        background: #2c1d22;
        border-color: rgba(255, 180, 180, 0.16);
    }
    html[data-sx-theme="dark"] .sx-admin-dash a.stat-card,
    html[data-bs-theme="dark"] .sx-admin-dash a.stat-card,
    html[data-sx-theme="dark"] .sx-admin-dash .stat-card,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-card {
        background: #24181c !important;
        border-color: rgba(255, 180, 180, 0.18) !important;
        border-top-color: #940000 !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash,
    html[data-bs-theme="dark"] .sx-admin-dash,
    html[data-sx-theme="dark"] .sx-admin-dash p,
    html[data-bs-theme="dark"] .sx-admin-dash p,
    html[data-sx-theme="dark"] .sx-admin-dash span:not(.badge):not(.avatar),
    html[data-bs-theme="dark"] .sx-admin-dash span:not(.badge):not(.avatar),
    html[data-sx-theme="dark"] .sx-admin-dash small,
    html[data-bs-theme="dark"] .sx-admin-dash small,
    html[data-sx-theme="dark"] .sx-admin-dash strong,
    html[data-bs-theme="dark"] .sx-admin-dash strong,
    html[data-sx-theme="dark"] .sx-admin-dash .stat-label,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-label,
    html[data-sx-theme="dark"] .sx-admin-dash .stat-value,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-value,
    html[data-sx-theme="dark"] .sx-admin-dash .text-muted,
    html[data-bs-theme="dark"] .sx-admin-dash .text-muted {
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .stat-note,
    html[data-bs-theme="dark"] .sx-admin-dash .stat-note {
        color: #d7c4c8 !important;
    }
    html[data-sx-theme="dark"] #editSchoolModal .btn-save,
    html[data-bs-theme="dark"] #editSchoolModal .btn-save {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    html[data-sx-theme="dark"] #editSchoolModal .modal-footer .btn-secondary,
    html[data-bs-theme="dark"] #editSchoolModal .modal-footer .btn-secondary {
        background: transparent !important;
        border-color: #c43a3a !important;
        color: #ffb4b4 !important;
    }
    html[data-sx-theme="dark"] .sx-admin-dash .btn-outline-light,
    html[data-bs-theme="dark"] .sx-admin-dash .btn-outline-light {
        background: transparent !important;
        border-color: rgba(255, 180, 180, 0.35) !important;
        color: #f3e9eb !important;
    }
</style>

<div class="sx-admin-dash">

    <div class="row g-3">

        {{-- School details --}}
        <div class="col-12">
            <div class="card panel-card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 border-0 pb-0">
                    <h6 class="card-title mb-0"><i class="fi fi-rr-school me-2"></i>School Information</h6>
                    <button type="button" class="btn btn-outline-light btn-shadow waves-effect btn-sm" data-bs-toggle="modal" data-bs-target="#editSchoolModal">
                        <i class="fi fi-rr-edit me-1"></i> Edit Details
                    </button>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="school-logo-preview">
                            @if($school->school_logo)
                                <img src="{{ asset($school->school_logo) }}" alt="School Logo">
                            @else
                                <i class="fi fi-rr-school text-muted" style="font-size: 32px;"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h5 class="school-title mb-1">{{ $school->school_name }}</h5>
                            <small class="text-muted">ID: {{ $school->registration_number ?? 'N/A' }}</small>
                        </div>
                    </div>

                    <div class="school-info-grid">
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-bookmark"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">School Type</div>
                                <div class="info-item-value">{{ $school->school_type }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-shield-check"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Ownership</div>
                                <div class="info-item-value">{{ $school->ownership }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-globe"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Country</div>
                                <div class="info-item-value">
                                    {{ \App\Services\PublicHolidaysService::countryName($school->country_code ?? 'TZ') }}
                                    <small class="text-muted">({{ strtoupper($school->country_code ?? 'TZ') }})</small>
                                </div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-marker"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Region</div>
                                <div class="info-item-value">{{ $school->region }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-map-marker"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">District</div>
                                <div class="info-item-value">{{ $school->district }}</div>
                            </div>
                        </div>
                        @if($school->ward)
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-map"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Ward</div>
                                <div class="info-item-value">{{ $school->ward }}</div>
                            </div>
                        </div>
                        @endif
                        @if($school->email)
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-envelope"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Email</div>
                                <div class="info-item-value">{{ $school->email }}</div>
                            </div>
                        </div>
                        @endif
                        @if($school->phone)
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-phone-call"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Phone</div>
                                <div class="info-item-value">{{ $school->phone }}</div>
                            </div>
                        </div>
                        @endif
                        @if($school->established_year)
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-calendar"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Established Year</div>
                                <div class="info-item-value">{{ $school->established_year }}</div>
                            </div>
                        </div>
                        @endif
                        <div class="info-item">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-check-circle"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">Status</div>
                                <div class="info-item-value">
                                    <span class="badge bg-{{ $school->status == 'Active' ? 'success' : 'secondary' }}">
                                        {{ $school->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @if(!empty($schoolSocialLinks))
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <div class="avatar rounded-circle bg-brand"><i class="fi fi-rr-share"></i></div>
                            <div class="info-item-content">
                                <div class="info-item-label">School Social Media</div>
                                <div class="info-item-value d-flex flex-wrap gap-2 mt-1">
                                    @foreach($schoolSocialLinks as $sm)
                                        <a href="{{ $sm['href'] }}" target="_blank" rel="noopener noreferrer"
                                           title="{{ $sm['label'] }}"
                                           class="school-sm-display-icon"
                                           style="width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;border:none;color:#fff !important;text-decoration:none;background:{{ $sm['color'] ?? '#940000' }};">
                                            <i class="bx {{ $sm['icon'] }}" style="font-size:18px;color:#fff !important;"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Main statistics --}}
        @foreach($mainStats as $card)
            <div class="col-sm-6 col-xl-3">
                @if($card['href'])
                    <a class="card stat-card h-100" href="{{ $card['href'] }}">
                @else
                    <div class="card stat-card h-100">
                @endif
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="min-w-0">
                                <span class="stat-label">{{ $card['label'] }}</span>
                                <span class="stat-value">{{ number_format($card['value']) }}</span>
                                <span class="stat-note">{{ $card['note'] }}</span>
                            </div>
                            <div class="avatar rounded-circle bg-brand flex-shrink-0">
                                <i class="fi {{ $card['icon'] }}"></i>
                            </div>
                        </div>
                    </div>
                @if($card['href'])
                    </a>
                @else
                    </div>
                @endif
            </div>
        @endforeach

        {{-- Gender charts --}}
        <div class="col-lg-6">
            <div class="card panel-card h-100">
                <div class="card-header border-0 pb-0">
                    <h6 class="card-title mb-0"><i class="fi fi-rr-chart-line-up me-2"></i>Students Gender Distribution</h6>
                </div>
                <div class="card-body">
                    <div class="chart-wrap">
                        <canvas id="studentsGenderChart"></canvas>
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="gender-pill">
                                <div class="gp-label">Male</div>
                                <div class="gp-value">{{ number_format($maleStudents) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gender-pill">
                                <div class="gp-label">Female</div>
                                <div class="gp-value">{{ number_format($femaleStudents) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card panel-card h-100">
                <div class="card-header border-0 pb-0">
                    <h6 class="card-title mb-0"><i class="fi fi-rr-chart-line-up me-2"></i>Teachers Gender Distribution</h6>
                </div>
                <div class="card-body">
                    <div class="chart-wrap">
                        <canvas id="teachersGenderChart"></canvas>
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="gender-pill">
                                <div class="gp-label">Male</div>
                                <div class="gp-value">{{ number_format($maleTeachers) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="gender-pill">
                                <div class="gp-label">Female</div>
                                <div class="gp-value">{{ number_format($femaleTeachers) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Additional statistics --}}
        <div class="col-12">
            <div class="card panel-card">
                <div class="card-header border-0 pb-0">
                    <h6 class="card-title mb-0"><i class="fi fi-rr-info me-2"></i>Additional Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($extraStats as $extra)
                            <div class="col-md-6 col-xl-4">
                                <div class="info-item">
                                    <div class="avatar rounded-circle bg-brand"><i class="fi {{ $extra['icon'] }}"></i></div>
                                    <div class="info-item-content">
                                        <div class="info-item-label">{{ $extra['label'] }}</div>
                                        <div class="info-item-value fs-5 fw-bold">{{ number_format($extra['value']) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Students by class --}}
        @if($studentsByClassList->count() > 0)
        <div class="col-12">
            <div class="card panel-card">
                <div class="card-header border-0 pb-0">
                    <h6 class="card-title mb-0"><i class="fi fi-rr-chart-histogram me-2"></i>Students Distribution by Class</h6>
                </div>
                <div class="card-body">
                    <div class="chart-wrap is-wide">
                        <canvas id="studentsByClassChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

<!-- Edit School Modal -->
@php
    $schoolCountry = strtoupper($school->country_code ?? config('public_holidays.default_country', 'TZ'));
    $holidayCountries = config('public_holidays.countries', []);
@endphp
<div class="modal fade" id="editSchoolModal" tabindex="-1" aria-labelledby="editSchoolModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <form id="editSchoolForm" class="edit-school-form" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">School</div>
                        <h5 class="modal-title" id="editSchoolModalLabel">
                            <i class="fi fi-rr-edit me-1"></i>Edit School Information
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Basic details --}}
                    <div class="form-section">
                        <h6 class="form-section-title"><i class="fi fi-rr-school"></i> Basic Details</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">School Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="school_name" value="{{ $school->school_name }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Registration Number</label>
                                <input type="text" class="form-control" name="registration_number" value="{{ $school->registration_number }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Exam Center No.</label>
                                <input type="text" class="form-control" name="exam_center_number" value="{{ $school->exam_center_number ?? '' }}" placeholder="e.g. S0101">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">School Type <span class="text-danger">*</span></label>
                                <select class="form-select" name="school_type" required>
                                    <option value="Primary" {{ $school->school_type == 'Primary' ? 'selected' : '' }}>Primary</option>
                                    <option value="Secondary" {{ $school->school_type == 'Secondary' ? 'selected' : '' }}>Secondary</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ownership <span class="text-danger">*</span></label>
                                <select class="form-select" name="ownership" required>
                                    <option value="Public" {{ $school->ownership == 'Public' ? 'selected' : '' }}>Public</option>
                                    <option value="Private" {{ $school->ownership == 'Private' ? 'selected' : '' }}>Private</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" required>
                                    <option value="Active" {{ $school->status == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ $school->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Established Year</label>
                                <input type="number" class="form-control" name="established_year" value="{{ $school->established_year }}" min="1900" max="{{ date('Y') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ $school->email }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ $school->phone }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">School Logo</label>
                                <input type="file" class="form-control" name="school_logo" accept="image/*">
                                <span class="form-hint">JPG/PNG only, max 2MB</span>
                            </div>
                        </div>
                    </div>

                    {{-- Location --}}
                    <div class="form-section">
                        <h6 class="form-section-title"><i class="fi fi-rr-marker"></i> Location</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Country <span class="text-danger">*</span></label>
                                <select class="form-select" name="country_code" required>
                                    @foreach($holidayCountries as $code => $label)
                                        <option value="{{ $code }}" {{ $schoolCountry === $code ? 'selected' : '' }}>
                                            {{ $label }} ({{ $code }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="form-hint">Used for public holidays on calendars</span>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Region <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="region" value="{{ $school->region }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">District <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="district" value="{{ $school->district }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ward</label>
                                <input type="text" class="form-control" name="ward" value="{{ $school->ward }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Village</label>
                                <input type="text" class="form-control" name="village" value="{{ $school->village }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2">{{ $school->address }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Organization --}}
                    <div class="form-section">
                        <h6 class="form-section-title"><i class="fi fi-rr-building"></i> Organization</h6>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_under_organization" name="is_under_organization" value="1" {{ !empty($school->is_under_organization) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_under_organization">Is under organization?</label>
                        </div>
                        <span class="form-hint mb-3">e.g. diocese / church / trust that owns the school</span>
                        <div id="organizationFieldsWrap" class="org-fields-box mt-3" style="{{ !empty($school->is_under_organization) ? '' : 'display:none;' }}">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Organization Name</label>
                                    <input type="text" class="form-control" name="organization_name" value="{{ $school->organization_name ?? '' }}" placeholder="e.g. Roman Catholic Diocese">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Organization Logo</label>
                                    <input type="file" class="form-control" name="organization_logo" accept="image/*">
                                    <span class="form-hint">JPG/PNG only, max 2MB. Shown above school logo on exports.</span>
                                    @if(!empty($school->organization_logo))
                                        <div class="mt-2">
                                            <img src="{{ asset($school->organization_logo) }}" alt="Org Logo" style="max-height:48px;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Social media --}}
                    <div class="form-section">
                        <h6 class="form-section-title"><i class="fi fi-rr-share"></i> Social Media</h6>
                        @include('SuperAdmin.partials.school_social_media_fields', [
                            'ssmId' => 'schoolEditSsm',
                            'ssmEnabled' => (bool) ($school->enable_social_media ?? false),
                            'ssmItems' => is_array($school->social_media) ? $school->social_media : [],
                        ])
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-close-school" data-bs-dismiss="modal">
                        <i class="fi fi-rr-cross-small me-1"></i>Close
                    </button>
                    <button type="submit" class="btn btn-save btn-primary">
                        <i class="fi fi-rr-disk me-1"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
(function () {
    // ---------- Charts ----------
    function destroyIfExists(id) {
        if (typeof Chart === 'undefined' || !Chart.getChart) return;
        var existing = Chart.getChart(id);
        if (existing) existing.destroy();
    }

    function genderLineChart(canvasId, label, male, female, color, fillColor) {
        var el = document.getElementById(canvasId);
        if (!el) return;
        destroyIfExists(canvasId);
        var total = male + female;
        new Chart(el.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Male', 'Female'],
                datasets: [{
                    label: label,
                    data: [male, female],
                    borderColor: color,
                    backgroundColor: fillColor,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointBackgroundColor: color,
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                var pct = total > 0 ? Math.round(context.parsed.y / total * 100) : 0;
                                return context.label + ': ' + context.parsed.y + ' (' + pct + '%)';
                            }
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0, 0, 0, 0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    function initSchoolCharts() {
        if (typeof Chart === 'undefined') return;

        genderLineChart('studentsGenderChart', 'Students', {{ (int) $maleStudents }}, {{ (int) $femaleStudents }}, '#2563eb', 'rgba(37, 99, 235, 0.1)');
        genderLineChart('teachersGenderChart', 'Teachers', {{ (int) $maleTeachers }}, {{ (int) $femaleTeachers }}, '#10b981', 'rgba(16, 185, 129, 0.1)');

        @if($studentsByClassList->count() > 0)
        var classEl = document.getElementById('studentsByClassChart');
        if (classEl) {
            destroyIfExists('studentsByClassChart');
            new Chart(classEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($studentsByClassList->pluck('class_name')->values()) !!},
                    datasets: [{
                        label: 'Students',
                        data: {!! json_encode($studentsByClassList->pluck('student_count')->map(function ($v) { return (int) $v; })->values()) !!},
                        backgroundColor: '#940000',
                        borderColor: '#7a0000',
                        borderWidth: 2,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { ticks: { autoSkip: true, maxRotation: 45, minRotation: 0 } }
                    }
                }
            });
        }
        @endif
    }

    if (document.readyState === 'complete') initSchoolCharts();
    else window.addEventListener('load', initSchoolCharts);

    // ---------- Modal / form ----------
    function initSchoolForm() {
        // Organization toggle
        var orgToggle = document.getElementById('is_under_organization');
        var orgWrap = document.getElementById('organizationFieldsWrap');
        if (orgToggle && orgWrap) {
            orgToggle.addEventListener('change', function () {
                orgWrap.style.display = this.checked ? '' : 'none';
            });
        }

        // Edit School Form Submission
        var editForm = document.getElementById('editSchoolForm');
        if (!editForm) return;

        editForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var formData = new FormData(this);
            var orgCheck = document.getElementById('is_under_organization');
            if (!orgCheck || !orgCheck.checked) {
                formData.set('is_under_organization', '0');
            }
            var ssmEnable = document.getElementById('schoolEditSsm_enable');
            if (!ssmEnable || !ssmEnable.checked) {
                formData.set('enable_social_media', '0');
            }
            var submitBtn = this.querySelector('button[type="submit"]');
            var originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Updating...';

            fetch('{{ route("update_school") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function (response) {
                if (!response.ok) {
                    return response.json().then(function (err) { throw err; });
                }
                return response.json();
            })
            .then(function (data) {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'School information updated successfully',
                        confirmButtonColor: '#940000'
                    }).then(function () {
                        location.reload();
                    });
                } else {
                    throw new Error(data.message || 'An error occurred');
                }
            })
            .catch(function (error) {
                var errorMessage = 'An error occurred while updating information';

                if (error && error.errors) {
                    var errors = Object.keys(error.errors).reduce(function (acc, k) {
                        return acc.concat(error.errors[k]);
                    }, []);
                    errorMessage = errors.join('<br>');
                } else if (error && error.message) {
                    errorMessage = error.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage,
                    confirmButtonColor: '#940000'
                });
            })
            .finally(function () {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initSchoolForm);
    else initSchoolForm();
})();
</script>
@endpush
