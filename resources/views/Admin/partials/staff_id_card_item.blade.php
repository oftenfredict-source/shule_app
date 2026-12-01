@php
    $schoolLogo = idCardAssetUrl($person->id_card_logo_path);
    $defaultPhoto = strtolower($person->gender ?? 'male') === 'female'
        ? asset('images/female.png')
        : asset('images/male.png');
    $photo = !empty($person->id_card_photo) ? asset('userImages/' . $person->id_card_photo) : $defaultPhoto;
    $schoolName = $person->school->school_name ?? ($school->school_name ?? 'School');
    $schoolHeaderName = idCardSchoolHeaderName($schoolName);
    $cardTitle = $person->id_card_title ?? ((($kind ?? 'teachers') === 'staff') ? 'Staff Identity Card' : 'Teacher Identity Card');
    $downloadKind = ($kind ?? $person->id_card_kind ?? 'teachers') === 'staff' ? 'staff' : 'teachers';
@endphp
<div class="id-card-container" data-person-id="{{ $person->id }}" data-kind="{{ $downloadKind }}">
    <button type="button" data-id="{{ $person->id_card_encrypted_id }}" data-kind="{{ $downloadKind }}" class="download-card-btn" title="Download PDF"><i class="fa fa-download"></i></button>
    <button class="flip-btn" type="button"><i class="fa fa-rotate-right"></i></button>
    <div class="id-card-inner">
        <div class="id-card-front">
            <div class="corner-accent"></div>
            <div class="dot-grid">
                @for($d = 0; $d < 21; $d++)<span></span>@endfor
            </div>
            <div class="id-card-content">
                @if($schoolLogo)
                    <img src="{{ $schoolLogo }}" class="id-logo-watermark" alt="">
                @endif
                <div class="id-header">
                    @if($schoolLogo)
                        <img src="{{ $schoolLogo }}" alt="Logo">
                    @endif
                    <div class="id-header-text">
                        <h6>{{ $schoolHeaderName }}</h6>
                        <small>{{ $cardTitle }}</small>
                    </div>
                </div>
                <div class="id-body">
                    <img src="{{ $photo }}" class="id-photo" alt="Photo">
                    <div class="id-details">
                        <div class="id-name">{{ $person->id_card_full_name }}</div>
                        <div class="id-name-line"></div>
                        <div class="id-info-row">
                            <span class="id-info-icon"><i class="fa fa-id-card"></i></span>
                            <span><strong>Emp No:</strong> {{ $person->id_card_employee_no }}</span>
                        </div>
                        <div class="id-info-row">
                            <span class="id-info-icon"><i class="fa fa-briefcase"></i></span>
                            <span><strong>Role:</strong> {{ $person->id_card_role }}</span>
                        </div>
                        <div class="id-info-row">
                            <span class="id-info-icon"><i class="fa fa-user"></i></span>
                            <span><strong>Sex:</strong> {{ $person->id_card_sex }}</span>
                        </div>
                        <div class="id-info-row">
                            <span class="id-info-icon"><i class="fa fa-calendar"></i></span>
                            <span><strong>Expire:</strong> {{ $person->id_card_expire_date }}</span>
                        </div>
                    </div>
                </div>
                <div class="id-footer"><div class="id-footer-track"><div class="id-footer-fill"></div></div></div>
            </div>
        </div>
        <div class="id-card-back">
            <div class="id-card-content">
                @if($schoolLogo)
                    <img src="{{ $schoolLogo }}" class="id-logo-watermark" alt="">
                @endif
                <div class="id-back-top">
                    @if($schoolLogo)
                        <img src="{{ $schoolLogo }}" alt="Logo">
                    @endif
                </div>
                <div class="id-back-banner">
                    <span class="banner-line">This identity card is the property of</span>
                    <span class="banner-school">{{ strtoupper($schoolName) }}</span>
                    <span class="banner-line">and is not transferable. This card must be returned to the Headmaster</span>
                    <span class="banner-line">upon end of service. If found please return to address below:</span>
                </div>
                <div class="id-back-bottom">
                    <div class="id-back-contact">
                        <div class="id-back-contact-name">
                            <i class="fa fa-map-marker"></i>
                            <span>{{ strtoupper($schoolName) }}</span>
                        </div>
                        @if(!empty(($person->school->address ?? $school->address ?? null)))
                            <div>{{ $person->school->address ?? $school->address }}</div>
                        @endif
                        @php
                            $district = $person->school->district ?? $school->district ?? null;
                            $region = $person->school->region ?? $school->region ?? null;
                        @endphp
                        @if($district || $region)
                            <div>{{ trim(($district ?? '') . ($region ? ', ' . $region : '')) }}</div>
                        @endif
                        @if(!empty(($person->school->phone ?? $school->phone ?? null)))
                            <div><i class="fa fa-phone"></i> Tel: {{ $person->school->phone ?? $school->phone }}</div>
                        @endif
                    </div>
                </div>
                <div class="id-footer"><div class="id-footer-track"><div class="id-footer-fill"></div></div></div>
            </div>
        </div>
    </div>
</div>
