@extends('layouts.teacher_corp')

@section('title', __('teacher.pages.my_class').' - ShuleXpert')
@section('page_title', __('teacher.pages.my_class'))
@section('page_breadcrumb', __('teacher.pages.my_class_bc'))

@php
use Illuminate\Support\Facades\Crypt;
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
    .sx-my-class .btn-primary-custom {
        background-color: #940000;
        border: 1px solid #940000;
        border-radius: 0;
        color: #ffffff !important;
        font-weight: 700;
    }
    .sx-my-class .btn-primary-custom:hover {
        background-color: #7a0000;
        border-color: #7a0000;
        color: #ffffff !important;
    }
    .sx-my-class .sx-class-note {
        background: #fff;
        border: 1px solid #e6e6e6;
        border-top: 4px solid #940000;
        border-radius: 0;
        padding: 0.75rem 1rem;
        margin-bottom: 0.9rem;
        color: #111 !important;
        font-weight: 600;
    }
    .sx-my-class .sx-class-note i { color: #940000; }
    .sx-my-class .sx-class-row {
        align-items: flex-start !important;
    }
    .sx-my-class .class-card {
        background: #fff !important;
        border: 1px solid #e6e6e6 !important;
        border-top: 4px solid #940000 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        transition: border-color 0.15s ease;
        height: auto !important;
    }
    .sx-my-class .class-card:hover {
        transform: none;
        border-color: #940000 !important;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important;
    }
    .sx-my-class .class-card > .card-header {
        background: #940000 !important;
        color: #fff !important;
        border: 0 !important;
        border-radius: 0 !important;
    }
    .sx-my-class .class-card > .card-header,
    .sx-my-class .class-card > .card-header h5,
    .sx-my-class .class-card > .card-header i {
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-my-class .sx-stat {
        background: #fff !important;
        border: 1px solid #e6e6e6 !important;
        border-radius: 0 !important;
        padding: 0.65rem 0.4rem;
    }
    .sx-my-class .sx-stat i { color: #940000 !important; }
    .sx-my-class .sx-stat .n {
        color: #111 !important;
        font-weight: 800;
        font-size: 1.15rem;
        line-height: 1.2;
    }
    .sx-my-class .sx-stat .l {
        color: #262626 !important;
        font-size: 0.75rem;
        font-weight: 700;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-my-class,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-my-class p,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-my-class small,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-my-class strong,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-my-class .list-group-item,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-my-class .text-muted {
        color: #111 !important;
        -webkit-text-fill-color: #111 !important;
    }
    .sx-my-class .text-primary-custom { color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    .sx-my-class .card-footer {
        background: #fff !important;
        border-top: 1px solid #eee !important;
        border-radius: 0 !important;
    }
    .sx-my-class .view-more-btn {
        border-radius: 0;
        border-color: #940000;
        color: #940000 !important;
        font-weight: 700;
        background: #fff;
    }
    .sx-my-class .view-more-btn:hover {
        background: #940000;
        color: #fff !important;
    }
    .sx-my-class .list-group-item {
        border-radius: 0 !important;
        border-color: #eee;
    }
    html[data-sx-theme="dark"] .sx-my-class .class-card,
    html[data-bs-theme="dark"] .sx-my-class .class-card,
    html[data-sx-theme="dark"] .sx-my-class .sx-class-note,
    html[data-bs-theme="dark"] .sx-my-class .sx-class-note,
    html[data-sx-theme="dark"] .sx-my-class .card-footer,
    html[data-bs-theme="dark"] .sx-my-class .card-footer,
    html[data-sx-theme="dark"] .sx-my-class .sx-stat,
    html[data-bs-theme="dark"] .sx-my-class .sx-stat {
        background: #1a1a1a !important;
        border-color: #3a2a2a !important;
        color: #f2eaea !important;
    }
    html[data-sx-theme="dark"] .sx-my-class .sx-stat .n,
    html[data-bs-theme="dark"] .sx-my-class .sx-stat .n,
    html[data-sx-theme="dark"] .sx-my-class .sx-stat .l,
    html[data-bs-theme="dark"] .sx-my-class .sx-stat .l {
        color: #f2eaea !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-1 sx-my-class">
    <div class="row">
        <div class="col-12">
            <div class="sx-class-note">
                <i class="bi bi-people"></i>
                @if(isset($isCoordinatorView) && $isCoordinatorView)
                    {{ __('teacher.myclass.title_coordinator') }} ·
                @endif
                {{ __('teacher.myclass.student_counts_note') }}
                @if(!empty($academicYearLabel))
                    ({{ $academicYearLabel }})
                @endif
            </div>

            @if(isset($isCoordinatorView) && $isCoordinatorView)
                <!-- Main Classes Grid (Coordinator View) -->
                @if(isset($mainClasses) && count($mainClasses) > 0)
                    <div class="row g-4 sx-class-row">
                        @foreach($mainClasses as $mainClass)
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="card shadow-sm class-card">
                                    <!-- Card Header -->
                                    <div class="card-header text-white text-center py-3" style="background: linear-gradient(135deg, #20c997 0%, #17a2b8 50%, #138496 100%);">
                                        <div class="d-flex justify-content-center align-items-center mb-2">
                                            <i class="bi bi-mortarboard-fill" style="font-size: 2.5rem;"></i>
                                        </div>
                                        <h5 class="mb-0 fw-bold text-white">
                                            {{ $mainClass['class_name'] ?? __('teacher.myclass.na') }}
                                        </h5>
                                    </div>

                                    <!-- Card Body -->
                                    <div class="card-body p-3">
                                        <!-- Quick Stats -->
                                        <div class="row g-2 mb-3">
                                            <!-- Students Count -->
                                            <div class="col-6">
                                                <div class="text-center sx-stat">
                                                    <i class="bi bi-people-fill d-block mb-1" style="font-size: 1.35rem;"></i>
                                                    <div class="n">{{ $mainClass['student_count'] }}</div>
                                                    <div class="l">{{ __('teacher.myclass.active_enrolled') }}</div>
                                                </div>
                                            </div>
                                            <!-- Subclasses Count -->
                                            <div class="col-6">
                                                <div class="text-center sx-stat">
                                                    <i class="bi bi-layers-fill d-block mb-1" style="font-size: 1.35rem;"></i>
                                                    <div class="n">{{ $mainClass['subclasses_count'] }}</div>
                                                    <div class="l">{{ __('teacher.myclass.subclasses') }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Hidden Details Section (View More) -->
                                        <div class="mainclass-details-{{ $mainClass['classID'] }}" style="display: none;">
                                            <!-- Subclasses List -->
                                            @if(isset($mainClass['subclasses']) && count($mainClass['subclasses']) > 0)
                                                <div class="mb-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="bi bi-list-ul text-primary-custom me-2"></i>
                                                        <strong class="small">{{ __('teacher.myclass.subclasses_label') }}</strong>
                                                    </div>
                                                    <div class="list-group">
                                                        @foreach($mainClass['subclasses'] as $subclass)
                                                            <div class="list-group-item">
                                                                <div class="d-flex align-items-start">
                                                                    <i class="bi bi-bookmark-fill text-primary-custom me-2 mt-1"></i>
                                                                    <div class="flex-grow-1">
                                                                        <div class="fw-bold mb-1">{{ $subclass['subclass_name'] ?? __('teacher.myclass.na') }}</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <div class="text-center py-3">
                                                    <i class="bi bi-inbox text-muted" style="font-size: 1.5rem;"></i>
                                                    <p class="mt-2 mb-0 small text-muted">{{ __('teacher.myclass.no_subclasses') }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Card Footer -->
                                    <div class="card-footer bg-light p-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <!-- View More/Less Button -->
                                            <button class="btn btn-sm btn-outline-primary view-more-btn" data-class-id="{{ $mainClass['classID'] }}" data-expanded="false">
                                                <i class="bi bi-chevron-down"></i> {{ __('teacher.myclass.view_more') }}
                                            </button>

                                            <!-- Manage Button -->
                                            <a href="{{ route('ClassMangement', ['classID' => Crypt::encrypt($mainClass['classID']), 'coordinator' => 'true']) }}" class="btn btn-sm btn-primary-custom">
                                                <i class="bi bi-gear-fill"></i> {{ __('teacher.myclass.manage') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 48px; color: #940000;"></i>
                            <p class="mt-3 mb-0 text-muted">{{ __('teacher.myclass.no_main_classes') }}</p>
                        </div>
                    </div>
                @endif
            @else
                <!-- Subclasses Grid (Class Teacher View) -->
                @if(isset($subclasses) && count($subclasses) > 0)
                <div class="row g-4 sx-class-row">
                    @foreach($subclasses as $subclass)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card shadow-sm class-card">
                                <!-- Card Header -->
                                <div class="card-header text-white text-center py-3" style="background: linear-gradient(135deg, #940000 0%, #b30000 50%, #d40000 100%);">
                                    <div class="d-flex justify-content-center align-items-center mb-2">
                                        <i class="bi bi-mortarboard-fill" style="font-size: 2.5rem;"></i>
                                    </div>
                                    <h5 class="mb-0 fw-bold text-white">
                                        {{ $subclass['class_name'] ?? __('teacher.myclass.na') }} - {{ $subclass['subclass_name'] }}
                                    </h5>
                                </div>

                                <!-- Card Body -->
                                <div class="card-body p-3">
                                    <!-- Quick Stats -->
                                    <div class="row g-2 mb-3">
                                        <!-- Students Count -->
                                        <div class="col-6">
                                            <div class="text-center sx-stat">
                                                <i class="bi bi-people-fill d-block mb-1" style="font-size: 1.35rem;"></i>
                                                <div class="n">{{ $subclass['student_count'] }}</div>
                                                <div class="l">{{ __('teacher.myclass.active_enrolled') }}</div>
                                            </div>
                                        </div>
                                        <!-- Subjects Count -->
                                        <div class="col-6">
                                            <div class="text-center sx-stat">
                                                <i class="bi bi-book-fill d-block mb-1" style="font-size: 1.35rem;"></i>
                                                <div class="n">{{ $subclass['subject_count'] }}</div>
                                                <div class="l">{{ __('teacher.myclass.subjects') }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hidden Details Section (View More) -->
                                    <div class="subclass-details-{{ $subclass['subclassID'] }}" style="display: none;">
                                        <!-- Subjects List -->
                                        @if(isset($subclass['subjects']) && count($subclass['subjects']) > 0)
                                            <div class="mb-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-list-ul text-primary-custom me-2"></i>
                                                    <strong class="small">{{ __('teacher.myclass.subject_list') }}</strong>
                                                </div>
                                                <div class="list-group">
                                                    @foreach($subclass['subjects'] as $subject)
                                                        <div class="list-group-item">
                                                            <div class="d-flex align-items-start">
                                                                <i class="bi bi-book-fill text-primary-custom me-2 mt-1"></i>
                                                                <div class="flex-grow-1">
                                                                    <div class="fw-bold mb-1">{{ $subject['subject_name'] }}</div>
                                                                    @if($subject['subject_code'])
                                                                        <div class="mb-1">
                                                                            <small class="text-muted d-block">
                                                                                <i class="bi bi-code-square text-primary-custom me-1"></i>{{ __('teacher.myclass.code') }} {{ $subject['subject_code'] }}
                                                                            </small>
                                                                        </div>
                                                                    @endif
                                                                    @if($subject['teacher_name'] && $subject['teacher_name'] !== 'Not Assigned')
                                                                        <div>
                                                                            <small class="text-muted d-block">
                                                                                <i class="bi bi-person-badge text-info me-1"></i>{{ __('teacher.myclass.teacher') }} {{ $subject['teacher_name'] }}
                                                                            </small>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <div class="text-center py-3">
                                                <i class="bi bi-inbox text-muted" style="font-size: 1.5rem;"></i>
                                                <p class="mt-2 mb-0 small text-muted">{{ __('teacher.myclass.no_subjects') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div class="card-footer bg-light p-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <!-- View More/Less Button -->
                                        <button class="btn btn-sm btn-outline-primary view-more-btn" data-subclass-id="{{ $subclass['subclassID'] }}" data-expanded="false">
                                            <i class="bi bi-chevron-down"></i> {{ __('teacher.myclass.view_more') }}
                                        </button>

                                        <!-- Manage Button -->
                                        <a href="{{ route('ClassMangement', ['subclassID' => Crypt::encrypt($subclass['subclassID'])]) }}" class="btn btn-sm btn-primary-custom">
                                            <i class="bi bi-gear-fill"></i> {{ __('teacher.myclass.manage') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @else
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 48px; color: #940000;"></i>
                            <p class="mt-3 mb-0 text-muted">{{ __('teacher.myclass.no_classes') }}</p>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function($) {
    'use strict';

    if (typeof $ === 'undefined' || typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded!');
        return;
    }

    var i18n = @json(__('teacher.myclass'));

    $(document).ready(function() {
        // Handle View More/Less Button Click
        $(document).on('click', '.view-more-btn', function(e) {
            e.preventDefault();
            var subclassID = $(this).data('subclass-id');
            var classID = $(this).data('class-id');
            var isExpanded = $(this).data('expanded');
            var $btn = $(this);

            if (subclassID) {
                // Class teacher view - show subclass details
                var $details = $('.subclass-details-' + subclassID);
                if (isExpanded) {
                    // Collapse
                    $details.slideUp(300);
                    $btn.html('<i class="bi bi-chevron-down"></i> ' + i18n.view_more);
                    $btn.data('expanded', false);
                } else {
                    // Expand
                    $details.slideDown(300);
                    $btn.html('<i class="bi bi-chevron-up"></i> ' + i18n.view_less);
                    $btn.data('expanded', true);
                }
            } else if (classID) {
                // Coordinator view - show main class details
                var $details = $('.mainclass-details-' + classID);
                if (isExpanded) {
                    // Collapse
                    $details.slideUp(300);
                    $btn.html('<i class="bi bi-chevron-down"></i> ' + i18n.view_more);
                    $btn.data('expanded', false);
                } else {
                    // Expand
                    $details.slideDown(300);
                    $btn.html('<i class="bi bi-chevron-up"></i> ' + i18n.view_less);
                    $btn.data('expanded', true);
                }
            }
        });
    });
})(jQuery);
</script>
@endpush
