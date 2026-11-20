@extends('StudentPortal.layout')
@section('title', 'Home')
@section('subtitle')
Welcome back, {{ $student->first_name ?? 'Student' }}
@endsection
@section('main_class', 'sp-main sp-main--home')
@section('content')
<section class="sp-home-welcome">
    <span class="sp-kicker">Student Portal</span>
    <h2>{{ $school->school_name }}</h2>
    <p class="sp-lead">Your learning materials are ready — notes, books, quizzes, and a math calculation space for your class.</p>
    <div class="sp-meta-row">
        <span><strong>Admission</strong> {{ $student->admission_number }}</span>
        <span><strong>Class</strong> {{ $classLabel }}</span>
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
