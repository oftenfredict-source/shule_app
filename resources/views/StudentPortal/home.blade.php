@extends('StudentPortal.layout')
@section('title', 'Home')
@section('subtitle')
Welcome back, {{ $student->first_name ?? 'Student' }}
@endsection
@section('main_class', 'sp-main sp-main--home')
@section('content')
@php
    $homeInitials = strtoupper(mb_substr($student->first_name ?? 'S', 0, 1) . mb_substr($student->last_name ?? 'P', 0, 1));
    $homeDefaultImg = (($student->gender ?? '') === 'Female') ? asset('images/female.png') : asset('images/male.png');
    $homePhoto = null;
    if (!empty($student->photo)) {
        $raw = ltrim(str_replace('\\', '/', (string) $student->photo), '/');
        if (preg_match('#^https?://#i', $raw)) {
            $homePhoto = $raw;
        } elseif (str_starts_with($raw, 'userImages/')) {
            $homePhoto = asset($raw);
        } else {
            $homePhoto = asset('userImages/' . $raw);
        }
    }
    $homeName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: 'Student';
@endphp
<section class="sp-home-welcome">
    <div class="sp-home-profile">
        <div class="sp-home-avatar" aria-hidden="true">
            @if($homePhoto)
                <img src="{{ $homePhoto }}" alt="{{ $homeName }}" onerror="this.onerror=null;this.src='{{ $homeDefaultImg }}';">
            @else
                <span>{{ $homeInitials }}</span>
            @endif
        </div>
        <div class="sp-home-profile-text">
            <span class="sp-kicker">Student Portal</span>
            <h2>{{ $homeName }}</h2>
            <p class="sp-lead">{{ $school->school_name }} — notes, books, quizzes, and a math calculation space for your class.</p>
            <div class="sp-meta-row">
                <span><strong>Admission</strong> {{ $student->admission_number }}</span>
                <span><strong>Class</strong> {{ $classLabel }}</span>
            </div>
        </div>
    </div>
</section>

<div class="sp-stats">
    <div class="sp-stat">
        <div class="label">Notes</div>
        <div class="value">{{ $noteCount }}</div>
    </div>
    <div class="sp-stat">
        <div class="label">Books &amp; files</div>
        <div class="value">{{ $bookCount }}</div>
    </div>
    <div class="sp-stat">
        <div class="label">Quizzes</div>
        <div class="value">{{ $quizCount }}</div>
    </div>
</div>

<div class="sp-destinations">
    <a class="sp-dest" href="{{ route('student_portal.notes') }}">
        <span class="sp-dest-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
        <h2>Notes</h2>
        <p>Lesson notes and attachments shared by your teachers.</p>
        <div class="sp-dest-foot">
            <span class="sp-count">{{ $noteCount }}</span>
            <span>Open <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
    </a>

    <a class="sp-dest" href="{{ route('student_portal.books') }}">
        <span class="sp-dest-icon"><i class="fa fa-book" aria-hidden="true"></i></span>
        <h2>Books &amp; Files</h2>
        <p>Reading materials, handouts, and media for your class.</p>
        <div class="sp-dest-foot">
            <span class="sp-count">{{ $bookCount }}</span>
            <span>Browse <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
    </a>

    <a class="sp-dest" href="{{ route('student_portal.quizzes') }}">
        <span class="sp-dest-icon"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span>
        <h2>Quizzes</h2>
        <p>Practice assessments with instant scoring after you submit.</p>
        <div class="sp-dest-foot">
            <span class="sp-count">{{ $quizCount }}</span>
            <span>Start <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
    </a>

    <a class="sp-dest" href="{{ route('student_portal.math') }}">
        <span class="sp-dest-icon"><i class="fa fa-calculator" aria-hidden="true"></i></span>
        <h2>Math Space</h2>
        <p>Interactive calculator and workspace for mathematics calculations and working out.</p>
        <div class="sp-dest-foot">
            <span class="sp-count"><i class="fa fa-superscript" aria-hidden="true"></i></span>
            <span>Open <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
    </a>
</div>
@endsection
