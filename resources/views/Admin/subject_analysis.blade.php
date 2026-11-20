@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : (Session::get('user_type') === 'Staff' ? 'layouts.admin_corp' : 'layouts.teacher_corp'))
@section('title', 'Topic Analysis - ShuleXpert')
@section('page_title', 'Topic Analysis')
@section('page_breadcrumb', 'Academic Management')
@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">

<style>
    /* ===== Topic Analysis - premium shell ===== */
    .sx-ta-page,
    .sx-ta-page .card,
    .sx-ta-page .btn,
    .sx-ta-page .form-control,
    .sx-ta-page .form-select,
    .sx-ta-page .table,
    .sx-ta-page .dataTables_wrapper,
    .sx-ta-modal,
    .sx-ta-modal .btn,
    .sx-ta-modal .form-control,
    .sx-ta-modal .modal-content {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-ta-page,
    .sx-ta-page .card-body,
    .sx-ta-page .table,
    .sx-ta-page .table th,
    .sx-ta-page .table td,
    .sx-ta-page label,
    .sx-ta-page p,
    .sx-ta-page small,
    .sx-ta-page .text-muted,
    .sx-ta-page strong,
    .sx-ta-page .dataTables_wrapper,
    .sx-ta-page .dataTables_info,
    .sx-ta-page .dataTables_length,
    .sx-ta-page .dataTables_filter {
        color: #000 !important;
    }
    .sx-ta-page .btn,
    .sx-ta-page .form-control,
    .sx-ta-page .form-select,
    .sx-ta-page .card,
    .sx-ta-modal .btn,
    .sx-ta-modal .form-control,
    .sx-ta-modal .modal-content {
        border-radius: 0 !important;
    }
    .sx-ta-page .form-control,
    .sx-ta-page .form-select {
        min-height: 40px;
        border-color: #ddd;
        color: #000 !important;
        background: #fff;
    }
    .sx-ta-page label {
        font-size: 0.84rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
        color: #000 !important;
    }

    .sx-ta-toolbar,
    .sx-ta-panel,
    .sx-ta-page .analysis-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-ta-toolbar { padding: 1rem 1.15rem; }
    .sx-ta-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-ta-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-ta-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-ta-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-ta-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-ta-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-ta-panel .card-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-ta-filter-note {
        font-size: 0.84rem; font-weight: 600; color: #000 !important;
        margin-bottom: 0.85rem; padding-bottom: 0.65rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-ta-class-band {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-left: 4px solid #940000;
        padding: 0.75rem 1.15rem;
        margin-bottom: 0.85rem;
    }
    .sx-ta-class-band h5 {
        margin: 0; font-size: 0.98rem; font-weight: 800; color: #000 !important;
    }
    .sx-ta-page .analysis-card > .card-header {
        background: #fff !important;
        border-bottom: 1px solid #f0e4e4 !important;
        color: #000 !important;
        padding: 0.85rem 1.15rem;
    }
    .sx-ta-page .analysis-card > .card-header.bg-primary-custom,
    .sx-ta-page .analysis-card > .card-header.bg-light {
        background: #fff !important;
        color: #000 !important;
    }
    .sx-ta-page .analysis-title {
        color: #000 !important;
        font-weight: 700;
    }
    .sx-ta-page .analysis-class-title { color: #000 !important; }

    .bg-primary-custom {
        background: #940000 !important;
        color: #fff !important;
    }
    .btn-primary-custom {
        background-color: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background-color: #7a0000 !important;
        border-color: #7a0000 !important;
        color: #fff !important;
    }
    .btn-danger-custom,
    .sx-ta-page .btn-outline-dark {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0;
        font-weight: 700;
    }
    .btn-danger-custom:hover,
    .sx-ta-page .btn-outline-dark:hover {
        border-color: #940000 !important;
        color: #940000 !important;
        background: #fff5f5 !important;
    }
    .sx-ta-page .btn-outline-primary {
        color: #000 !important;
        border-color: #ddd !important;
        background: #fff !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-ta-page .btn-outline-primary:hover {
        color: #940000 !important;
        border-color: #940000 !important;
        background: #fff5f5 !important;
    }

    .question-stat {
        background: #fff5f5;
        border: 1px solid #f0e4e4;
        border-radius: 0;
        padding: 0.75rem;
        color: #000 !important;
    }
    .sx-ta-page .alert {
        border-radius: 0 !important;
        border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important;
        color: #000 !important;
    }
    .sx-ta-page .table thead,
    .sx-ta-page .table thead.bg-primary-custom,
    .sx-ta-page .table thead th {
        background: #fff5f5 !important;
        color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        font-weight: 700;
        white-space: nowrap;
    }
    .sx-ta-page .table tbody tr:hover > td {
        background: #fffafaf0 !important;
        color: #000 !important;
    }
    .sx-ta-page .badge {
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-ta-page .badge-success,
    .sx-ta-page .badge-primary,
    .sx-ta-page .badge-info,
    .sx-ta-page .badge-warning,
    .sx-ta-page .badge-danger,
    .sx-ta-page .badge-secondary {
        color: #000 !important;
        border: 1px solid #f0e4e4;
        background: #fff5f5 !important;
    }
    .sx-ta-comment {
        border: 1px solid #f0e4e4 !important;
        border-radius: 0 !important;
        background: #fff !important;
    }
    .sx-ta-page .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #940000 !important;
        color: #fff !important;
        border: 1px solid #940000 !important;
        border-radius: 0 !important;
    }
    .sx-ta-page .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #fff5f5 !important;
        color: #940000 !important;
        border: 1px solid #940000 !important;
    }

    /* Premium modal */
    .sx-ta-modal { z-index: 1080 !important; }
    .sx-ta-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        background: #fff !important; color: #000 !important;
    }
    .sx-ta-modal .modal-header {
        background: #fff !important; border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem;
    }
    .sx-ta-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-ta-modal .modal-title { color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0; }
    .sx-ta-modal .modal-title i { color: #940000 !important; }
    .sx-ta-modal .modal-body { background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem; }
    .sx-ta-modal .progress { border-radius: 0; background: #f0e4e4; height: 10px; }
    .sx-ta-modal .progress-bar { background: #940000 !important; }
    .animate-pulse { animation: sx-ta-pulse 1.5s infinite; }
    @keyframes sx-ta-pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.08); opacity: 0.75; }
        100% { transform: scale(1); opacity: 1; }
    }

    .sx-ta-loading {
        position: fixed; inset: auto 0 0 0; height: 0; background: transparent;
        display: block; pointer-events: none; z-index: 20000;
        opacity: 0; visibility: hidden;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }
    .sx-ta-loading.show { opacity: 1; visibility: visible; }
    .sx-ta-loading .sx-ta-load-bar {
        position: fixed; top: 0; left: 0; right: 0; height: 3px;
        background: #f0e4e4; overflow: hidden; z-index: 20001;
    }
    .sx-ta-loading .sx-ta-load-bar::after {
        content: ""; position: absolute; top: 0; left: 0; height: 100%; width: 35%;
        background: #940000; animation: sxTaBar 1s ease-in-out infinite;
    }
    @keyframes sxTaBar { 0% { left: -35%; } 100% { left: 100%; } }
    .sx-ta-loading .sx-ta-load-box {
        position: fixed; left: 50%; bottom: 18px; transform: translateX(-50%) translateY(12px);
        background: #fff; border: 1px solid #f0e4e4; border-top: 3px solid #940000;
        padding: 0.55rem 0.9rem; display: flex; align-items: center; gap: 0.55rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 20002;
        transition: transform 0.18s ease;
    }
    .sx-ta-loading.show .sx-ta-load-box { transform: translateX(-50%) translateY(0); }
    .sx-ta-loading .sx-ta-load-dot {
        width: 8px; height: 8px; border-radius: 50%; background: #940000;
        animation: sx-ta-pulse 0.9s ease-in-out infinite;
    }
    .sx-ta-loading .sx-ta-load-text {
        font-size: 0.82rem; font-weight: 700; color: #000; white-space: nowrap;
    }
</style>

<div class="container-fluid mt-4 sx-ta-page">
    <div class="sx-ta-toolbar">
        <div class="sx-ta-toolbar-row">
            <div>
                <div class="section-title">Topic Analysis</div>
                <p class="section-hint">Question performance by class and subject for Active enrollments in the selected academic year.</p>
            </div>
            <div class="sx-ta-btns">
                @if(!empty($hasSelectedAcademicYear) && $examID)
                <button id="downloadAnalysisPdf" class="btn btn-outline-dark" type="button">
                    <i class="fa fa-download"></i> Download PDF
                </button>
                @endif
            </div>
        </div>
    </div>

    <div class="sx-ta-panel">
        <div class="sx-ta-panel-head">
            <strong><i class="fa fa-filter"></i> Filters</strong>
        </div>
        <div class="card-body">
            <div class="sx-ta-filter-note">
                Active enrollments for academic year <strong>{{ $academicYearLabel ?? '-' }}</strong>
                <span>(from header)</span>
            </div>

            @if(empty($hasSelectedAcademicYear))
                <div class="alert mb-0">
                    <i class="fa fa-exclamation-triangle"></i>
                    Select an academic year in the header before running topic analysis.
                    Only students with <strong>Active</strong> enrollment in that year are included.
                </div>
            @else
            <form method="GET" action="{{ route('admin.subject_analysis') }}">
                <input type="hidden" name="year" id="analysis_year" value="{{ $year }}">
                <div class="row align-items-end">
                    <div class="col-md-2 mb-3">
                        <label>Academic year</label>
                        <input type="text" class="form-control" value="{{ $academicYearLabel }}" readonly>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Term</label>
                        <select class="form-control" name="term" id="analysis_term">
                            <option value="">All</option>
                            <option value="first_term" {{ $term == 'first_term' ? 'selected' : '' }}>First Term</option>
                            <option value="second_term" {{ $term == 'second_term' ? 'selected' : '' }}>Second Term</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Exam</label>
                        <select class="form-control" name="examID" id="analysis_exam" data-selected="{{ $examID }}">
                            <option value="">Select Exam</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="analysis_class">Class</label>
                        <select class="form-select" name="classID" id="analysis_class" style="appearance:auto;-webkit-appearance:menulist;cursor:pointer;">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->classID }}" {{ $classID == $class->classID ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Standard dropdown</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="analysis_subclass">Subclass</label>
                        <select class="form-select" name="subclassID" id="analysis_subclass" style="appearance:auto;-webkit-appearance:menulist;cursor:pointer;">
                            <option value="">All Subclasses</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="analysis_subject">Subject</label>
                        <select class="form-select" name="subjectID" id="analysis_subject" data-selected="{{ $subjectID }}" style="appearance:auto;-webkit-appearance:menulist;cursor:pointer;">
                            <option value="">All Subjects</option>
                        </select>
                        <small class="text-muted">Filtered by class / subclass</small>
                    </div>
                    <div class="col-md-2 mb-3">
                        <button class="btn btn-primary-custom w-100" type="submit">
                            <i class="fa fa-filter"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
            @endif
        </div>
    </div>

    <div class="modal fade sx-ta-modal" id="downloadProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">Topic Analysis</div>
                        <h5 class="modal-title"><i class="fa fa-file-pdf-o"></i> Generating PDF</h5>
                    </div>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <i class="fa fa-file-pdf-o fa-2x animate-pulse" style="color:#940000;"></i>
                    </div>
                    <div class="progress mb-2">
                        <div id="pdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                            role="progressbar" style="width: 0%;"></div>
                    </div>
                    <div id="pdfProgressPercent" class="font-weight-bold" style="font-size: 0.9rem;">0%</div>
                    <p class="mt-3 mb-0 small">Please wait — large reports can take a moment.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="sx-ta-loading" id="sxTaLoading" aria-live="polite" aria-busy="false" aria-hidden="true">
        <div class="sx-ta-load-bar"></div>
        <div class="sx-ta-load-box">
            <span class="sx-ta-load-dot"></span>
            <span class="sx-ta-load-text" id="sxTaLoadText">Loading…</span>
        </div>
    </div>

    @if(empty($hasSelectedAcademicYear))
        <div class="alert text-center">
            <i class="fa fa-exclamation-triangle"></i>
            No academic year selected. Use the header year selector, then filter an exam.
        </div>
    @elseif(!$examID)
        <div class="alert text-center">
            <i class="fa fa-info-circle"></i> Select filters and click Filter to view results.
            Cohort: Active enrollments for <strong>{{ $academicYearLabel }}</strong>.
        </div>
    @else
        @if(empty($analysisData))
            <div class="alert text-center">
                <i class="fa fa-exclamation-triangle"></i> No results found for Active enrollments in {{ $academicYearLabel }}.
            </div>
        @else
            @foreach($groupedAnalysis as $classDisplay => $subjects)
                <div class="sx-ta-class-band">
                    <h5 class="analysis-class-title">
                        <i class="fa fa-users"></i> {{ $classDisplay ?: 'All Classes' }}
                    </h5>
                </div>
                @foreach($subjects as $subjectGroup)
                    <div class="card analysis-card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0 analysis-title">
                                {{ $subjectGroup['subject_name'] }}
                            </h5>
                        </div>
                        <div class="card-body">
                        @php
                            $teacher = $subjectGroup['teacher'] ?? null;
                            $teacherName = $teacher
                                ? trim(($teacher->first_name ?? '').' '.($teacher->middle_name ?? '').' '.($teacher->last_name ?? ''))
                                : 'N/A';
                            $teacherPhone = $teacher->phone_number ?? 'N/A';
                            $teacherPhoto = $teacher && $teacher->image
                                ? asset('userImages/'.$teacher->image)
                                : asset('images/male.png');
                            $overall = $subjectGroup['overall_stats'] ?? null;
                        @endphp
                        <div class="row mb-3">
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $teacherPhoto }}" alt="Teacher" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
                                    <div class="ml-2">
                                        <div class="analysis-title">Teacher: {{ $teacherName }}</div>
                                        <small class="text-muted">Phone: {{ $teacherPhone }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center justify-content-md-end">
                                    <span class="mr-2">Overall:</span>
                                    <span class="badge badge-{{ $overall['remark_class'] ?? 'secondary' }}">
                                        {{ $overall['remark'] ?? 'N/A' }}
                                    </span>
                                </div>
                                <div class="text-muted mt-1 text-md-right">
                                    Pass: {{ $overall['pass'] ?? 0 }} ({{ $overall['pass_rate'] ?? 0 }}%) |
                                    Fail: {{ $overall['fail'] ?? 0 }} ({{ $overall['fail_rate'] ?? 0 }}%) |
                                    Answered: {{ $overall['answered'] ?? 0 }}
                                </div>
                            </div>
                        </div>

                        @php
                            $canSendComment = false;
                            if (isset($user_type) && $user_type == 'Admin') {
                                $canSendComment = true;
                            } elseif (isset($teacherPermissionsByCategory) && $teacherPermissionsByCategory->has('subject_analysis')) {
                                $subjectAnalysisPerms = $teacherPermissionsByCategory->get('subject_analysis');
                                // Allow if they have create, update, or delete. If only read_only, then false.
                                $canSendComment = $subjectAnalysisPerms->contains('subject_analysis_create') || 
                                                 $subjectAnalysisPerms->contains('subject_analysis_update') || 
                                                 $subjectAnalysisPerms->contains('subject_analysis_delete');
                            }
                        @endphp

                        @if($canSendComment)
                        <div class="card mb-3 sx-ta-comment">
                            <div class="card-body p-3">
                                <label class="mb-2">Send comment to teacher</label>
                                <div class="input-group">
                                    <textarea class="form-control subject-comment-text" rows="2" placeholder="Write comment based on topic / question performance..."></textarea>
                                    <div class="input-group-append">
                                        <button
                                            class="btn btn-primary-custom send-subject-comment"
                                            type="button"
                                            data-teacher-id="{{ $teacher->id ?? '' }}"
                                            data-class-subject-id="{{ $subjectGroup['class_subjectID'] }}"
                                            data-exam-id="{{ $examID }}"
                                        >
                                            Send
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1 comment-status"></small>
                            </div>
                        </div>
                        @else
                        <div class="alert mb-3 p-2">
                            <small><i class="fa fa-info-circle"></i> Read-only access — sending comments is restricted.</small>
                        </div>
                        @endif
                        @if(!empty($subjectGroup['question_stats']))
                            @php
                                $subjectKey = $subjectGroup['class_subjectID'].'-'.preg_replace('/[^a-zA-Z0-9]/', '', strtolower($subjectGroup['subject_name']));
                                $lineChartId = 'line-chart-'.$subjectKey;
                                $barChartId = 'bar-chart-'.$subjectKey;
                                $optionalSelections = [];
                                foreach ($subjectGroup['questions'] as $question) {
                                    if (!empty($question->is_optional)) {
                                        $count = 0;
                                        foreach ($subjectGroup['student_question_marks'] as $studentMarks) {
                                            $mark = $studentMarks[$question->exam_paper_questionID] ?? null;
                                            if ($mark !== null && $mark !== '') {
                                                $count++;
                                            }
                                        }
                                        $optionalSelections[] = [
                                            'label' => 'Qn '.$question->question_number,
                                            'count' => $count,
                                        ];
                                    }
                                }
                                $optionalSelections = collect($optionalSelections)->sortByDesc('count')->values()->all();
                                $totalStudents = max(1, count($subjectGroup['result_rows']));
                            @endphp
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="question-stat">
                                        <strong>Best Question:</strong>
                                        {{ $subjectGroup['best_question']['question']->question_description ?? 'N/A' }}
                                        ({{ $subjectGroup['best_question']['percent'] ?? 0 }}%)
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="question-stat">
                                        <strong>Worst Question:</strong>
                                        {{ $subjectGroup['worst_question']['question']->question_description ?? 'N/A' }}
                                        ({{ $subjectGroup['worst_question']['percent'] ?? 0 }}%)
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <h6 class="analysis-title">Question Performance</h6>
                                @foreach($subjectGroup['question_stats'] as $stat)
                                    <div class="d-flex justify-content-between border-bottom py-1">
                                        <span>Qn {{ $stat['question']->question_number }}: {{ $stat['question']->question_description }}</span>
                                        <strong>
                                            {{ $stat['percent'] === null ? 'N/A' : ($stat['percent'] . '%') }}
                                        </strong>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <h6 class="analysis-title">Pass vs Fail Trend</h6>
                                    <canvas id="{{ $lineChartId }}" height="220"></canvas>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6 class="analysis-title">Optional Question Choices</h6>
                                    <canvas id="{{ $barChartId }}" height="220"></canvas>
                                </div>
                            </div>
                        @else
                            <div class="alert">No question formats found for this subject.</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover analysis-students-table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                        <th>Remark</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subjectGroup['result_rows'] as $index => $row)
                                        @php
                                            $student = $row['student'];
                                            $photoUrl = $student && $student->photo
                                                ? asset('userImages/'.$student->photo)
                                                : asset('images/male.png');
                                            $studentName = trim(($student->first_name ?? '') . ' ' . ($student->middle_name ?? '') . ' ' . ($student->last_name ?? ''));
                                            $marks = $row['marks'];
                                            $grade = $marks === null ? 'Incomplete' : ($row['grade'] ?? 'N/A');
                                            $remark = $marks === null ? 'Incomplete' : ($row['remark'] ?? 'N/A');
                                            $detailId = 'student-detail-'.$subjectGroup['class_subjectID'].'-'.$student->studentID;
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <img src="{{ $photoUrl }}" alt="Student" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
                                                {{ $studentName }}
                                            </td>
                                            <td>{{ $subjectGroup['subject_name'] }}</td>
                                            <td>{{ $marks ?? 'Incomplete' }}</td>
                                            <td>{{ $grade }}</td>
                                            <td>{{ $remark }}</td>
                                            <td>
                                                <button
                                                    class="btn btn-sm btn-outline-dark toggle-student-details"
                                                    type="button"
                                                    data-target="#{{ $detailId }}"
                                                >
                                                    View
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="student-detail-row d-none" id="{{ $detailId }}">
                                            <td colspan="7">
                                                @if(!empty($subjectGroup['questions']))
                                                    <div class="table-responsive">
                                                        <table class="table table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>Question</th>
                                                                    <th>Marks</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($subjectGroup['questions'] as $question)
                                                                    @php
                                                                        $qMarks = $subjectGroup['student_question_marks'][$student->studentID][$question->exam_paper_questionID] ?? '-';
                                                                    @endphp
                                                                    <tr>
                                                                        <td>Qn {{ $question->question_number }}: {{ $question->question_description }}</td>
                                                                        <td>{{ $qMarks }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    <div class="text-muted">No question breakdown available.</div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        @endif
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on('click', '.send-subject-comment', function() {
        const $btn = $(this);
        const teacherId = $btn.data('teacher-id');
        const classSubjectId = $btn.data('class-subject-id');
        const examId = $btn.data('exam-id');
        const $wrapper = $btn.closest('.card-body');
        const $text = $wrapper.find('.subject-comment-text');
        const $status = $wrapper.find('.comment-status');
        const message = ($text.val() || '').trim();

        if (!teacherId) {
            $status.text('Teacher not available.').removeClass('text-success').addClass('text-danger');
            return;
        }

        if (!message) {
            $status.text('Please write a comment first.').removeClass('text-success').addClass('text-danger');
            return;
        }

        $status.text('Sending...').removeClass('text-danger text-success').addClass('text-muted');
        $.ajax({
            url: '{{ route("admin.send_subject_analysis_comment") }}',
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                teacherID: teacherId,
                class_subjectID: classSubjectId,
                examID: examId,
                message: message
            },
            success: function(response) {
                if (response.success) {
                    $status.text('Comment sent successfully.').removeClass('text-danger text-muted').addClass('text-success');
                    $text.val('');
                } else {
                    $status.text('Failed to send comment.').removeClass('text-success text-muted').addClass('text-danger');
                }
            },
            error: function(xhr) {
                const err = xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message) ? (xhr.responseJSON.error || xhr.responseJSON.message) : 'Failed to send comment.';
                $status.text(err).removeClass('text-success text-muted').addClass('text-danger');
            }
        });
    });
    if ($.fn.DataTable) {
        $('.analysis-students-table').each(function() {
            const $table = $(this);
            const detailMap = {};

            $table.find('tr.student-detail-row').each(function() {
                const detailId = $(this).attr('id');
                detailMap[detailId] = $(this).find('td').first().html();
                $(this).remove();
            });

            const dt = $table.DataTable({
                pageLength: 5,
                lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
                order: [],
                columnDefs: [{ orderable: false, targets: -1 }]
            });

            $table.data('detailMap', detailMap);
            $table.data('dtInstance', dt);
        });
    }

    $(document).on('click', '.toggle-student-details', function() {
        const $btn = $(this);
        let targetId = $btn.data('target');
        const $row = $btn.closest('tr');
        const $table = $btn.closest('table');
        const dt = $table.data('dtInstance');
        const detailMap = $table.data('detailMap') || {};

        if (typeof targetId === 'string' && targetId.charAt(0) === '#') {
            targetId = targetId.substring(1);
        }

        if (!dt || !targetId || !detailMap[targetId]) {
            return;
        }

        const row = dt.row($row);
        if (row.child.isShown()) {
            row.child.hide();
        } else {
            row.child(detailMap[targetId]).show();
        }
    });
    function loadSubclasses(classID, selectedId) {
        if (!classID) {
            $('#analysis_subclass').html('<option value="">All Subclasses</option>');
            return;
        }
        $.ajax({
            url: '{{ route("admin.get_subclasses_for_class") }}',
            method: 'GET',
            data: { classID: classID },
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">All Subclasses</option>';
                    response.subclasses.forEach(function(subclass) {
                        const selected = String(subclass.subclassID) === String(selectedId) ? 'selected' : '';
                        options += `<option value="${subclass.subclassID}" ${selected}>${subclass.subclass_name}</option>`;
                    });
                    $('#analysis_subclass').html(options);
                }
            }
        });
    }

    function loadExams(year, term, selectedExam) {
        if (!term) {
            $('#analysis_exam').html('<option value="">Select Exam</option>');
            return;
        }
        $.ajax({
            url: '{{ route("admin.get_exams_for_year_term") }}',
            method: 'GET',
            data: { year: year || '', term: term },
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">Select Exam</option>';
                    (response.exams || []).forEach(function(exam) {
                        const selected = String(exam.examID) === String(selectedExam) ? 'selected' : '';
                        options += `<option value="${exam.examID}" ${selected}>${exam.exam_name}</option>`;
                    });
                    $('#analysis_exam').html(options);
                } else {
                    $('#analysis_exam').html('<option value="">Select Exam</option>');
                }
            }
        });
    }

    function loadSubjects(classID, subclassID, selectedSubject) {
        if (!classID) {
            $('#analysis_subject').html('<option value="">All</option>');
            return;
        }
        $.ajax({
            url: '{{ route("admin.get_class_subjects_for_analysis") }}',
            method: 'GET',
            data: { classID: classID, subclassID: subclassID },
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">All</option>';
                    response.subjects.forEach(function(subject) {
                        const selected = String(subject.subjectID) === String(selectedSubject) ? 'selected' : '';
                        options += `<option value="${subject.subjectID}" ${selected}>${subject.subject_name}</option>`;
                    });
                    $('#analysis_subject').html(options);
                }
            }
        });
    }

    @if(!empty($hasSelectedAcademicYear))
    const initialClass = $('#analysis_class').val();
    const initialSubclass = '{{ $subclassID }}';
    const initialYear = $('#analysis_year').val();
    const initialTerm = $('#analysis_term').val();
    const initialExam = $('#analysis_exam').data('selected');
    const initialSubject = $('#analysis_subject').data('selected');
    if (initialTerm) {
        loadExams(initialYear, initialTerm, initialExam);
    }

    if (initialClass) {
        loadSubclasses(initialClass, initialSubclass);
        loadSubjects(initialClass, initialSubclass, initialSubject);
    }

    $('#analysis_class').on('change', function() {
        const classID = $(this).val();
        loadSubclasses(classID, '');
        if (classID) {
            loadSubjects(classID, '', '');
        } else {
            $('#analysis_subject').html('<option value="">All</option>');
        }
    });

    $('#analysis_subclass').on('change', function() {
        const classID = $('#analysis_class').val();
        if (!classID) {
            $('#analysis_subject').html('<option value="">All</option>');
            return;
        }
        loadSubjects(classID, $(this).val(), '');
    });

    $('#analysis_term').on('change', function() {
        loadExams($('#analysis_year').val(), $('#analysis_term').val(), '');
    });
    @endif

    @if(!empty($hasSelectedAcademicYear) && $examID && !empty($analysisData))
        @foreach($groupedAnalysis as $classDisplay => $subjects)
            @foreach($subjects as $subjectGroup)
                @if(!empty($subjectGroup['question_stats']))
                    @php
                        $subjectKey = $subjectGroup['class_subjectID'].'-'.preg_replace('/[^a-zA-Z0-9]/', '', strtolower($subjectGroup['subject_name']));
                        $lineChartId = 'line-chart-'.$subjectKey;
                        $barChartId = 'bar-chart-'.$subjectKey;
                    $lineLabels = [];
                    $linePass = [];
                    $lineFail = [];
                    foreach ($subjectGroup['question_stats'] as $stat) {
                        if ($stat['percent'] === null) {
                            continue;
                        }
                        $lineLabels[] = 'Qn '.$stat['question']->question_number;
                        $linePass[] = $stat['percent'];
                        $lineFail[] = max(0, 100 - $stat['percent']);
                    }
                        $optionalSelections = [];
                        foreach ($subjectGroup['questions'] as $question) {
                            if (!empty($question->is_optional)) {
                                $count = 0;
                                foreach ($subjectGroup['student_question_marks'] as $studentMarks) {
                                    $mark = $studentMarks[$question->exam_paper_questionID] ?? null;
                                    if ($mark !== null && $mark !== '') {
                                        $count++;
                                    }
                                }
                                $optionalSelections[] = [
                                    'label' => 'Qn '.$question->question_number,
                                    'count' => $count,
                                ];
                            }
                        }
                        $optionalSelections = collect($optionalSelections)->sortByDesc('count')->values()->all();
                        $barLabels = array_map(function ($item) { return $item['label']; }, $optionalSelections);
                        $barCounts = array_map(function ($item) { return $item['count']; }, $optionalSelections);
                        $totalStudents = max(1, count($subjectGroup['result_rows']));
                    @endphp
                    (function() {
                        const lineCtx = document.getElementById(@json($lineChartId));
                        if (lineCtx) {
                            new Chart(lineCtx, {
                                type: 'line',
                                data: {
                                    labels: @json($lineLabels),
                                    datasets: [
                                        {
                                            label: 'Pass %',
                                            data: @json($linePass),
                                            borderColor: '#28a745',
                                            backgroundColor: 'rgba(40, 167, 69, 0.15)',
                                            tension: 0.3,
                                            fill: true
                                        },
                                        {
                                            label: 'Fail %',
                                            data: @json($lineFail),
                                            borderColor: '#dc3545',
                                            backgroundColor: 'rgba(220, 53, 69, 0.15)',
                                            tension: 0.3,
                                            fill: true
                                        }
                                    ]
                                },
                                options: {
                                    responsive: true,
                                    plugins: {
                                        tooltip: { mode: 'index', intersect: false }
                                    },
                                    scales: {
                                        y: { min: 0, max: 100, ticks: { callback: v => v + '%' } }
                                    }
                                }
                            });
                        }

                        const barCtx = document.getElementById(@json($barChartId));
                        if (barCtx) {
                            new Chart(barCtx, {
                                type: 'bar',
                                data: {
                                    labels: @json($barLabels),
                                    datasets: [{
                                        label: 'Selected',
                                        data: @json($barCounts),
                                        backgroundColor: 'rgba(148, 0, 0, 0.6)'
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: {
                                        tooltip: {
                                            callbacks: {
                                                label: function(context) {
                                                    const count = context.raw || 0;
                                                    const percent = Math.round((count / @json($totalStudents)) * 100);
                                                    return `Selected by ${count} students (${percent}%)`;
                                                }
                                            }
                                        }
                                    },
                                    scales: {
                                        y: { beginAtZero: true }
                                    }
                                }
                            });
                        }
                    })();
                @endif
            @endforeach
        @endforeach
    @endif

    $('#downloadAnalysisPdf').on('click', function() {
        const year = $('#analysis_year').val();
        const term = $('#analysis_term').val();
        const examID = $('#analysis_exam').val();
        const classID = $('#analysis_class').val();
        const subclassID = $('#analysis_subclass').val();
        const subjectID = $('#analysis_subject').val();
        
        let url = '{{ route("admin.export_subject_analysis_pdf") }}';
        url += `?year=${year}&term=${term}&examID=${examID}&classID=${classID}&subclassID=${subclassID}&subjectID=${subjectID}`;
        
        // Show progress modal
        $('#downloadProgressModal').modal('show');
        $('#pdfProgressBar').css('width', '0%');
        $('#pdfProgressPercent').text('0%');

        let progress = 0;
        const interval = setInterval(function() {
            if (progress < 95) {
                // Slower increment as it gets higher to look more natural
                let inc = 2 + Math.random() * 5;
                if (progress > 50) inc = 1 + Math.random() * 2;
                if (progress > 80) inc = 0.5 + Math.random();
                
                progress += inc;
                if (progress > 95) progress = 95;
                
                $('#pdfProgressBar').css('width', progress + '%');
                $('#pdfProgressPercent').text(Math.round(progress) + '%');
            }
        }, 400);

        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error('Server error: ' + response.statusText);
                return response.blob();
            })
            .then(blob => {
                clearInterval(interval);
                $('#pdfProgressBar').css('width', '100%');
                $('#pdfProgressPercent').text('100%');
                
                setTimeout(() => {
                    const downloadUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = downloadUrl;
                    
                    // Try to extract filename from header if possible, or use default
                    const examName = $('#analysis_exam option:selected').text().trim().replace(/ /g, '_');
                    const timestamp = new Date().toISOString().slice(0, 19).replace(/:/g, '-');
                    a.download = `Subject_Analysis_${examName}_${timestamp}.pdf`;
                    
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    document.body.removeChild(a);
                    
                    // Small delay before hide
                    setTimeout(() => {
                        $('#downloadProgressModal').modal('hide');
                        // Reset for next time
                        setTimeout(() => {
                            $('#pdfProgressBar').css('width', '0%');
                            $('#pdfProgressPercent').text('0%');
                        }, 500);
                    }, 800);
                }, 400);
            })
            .catch(error => {
                clearInterval(interval);
                $('#downloadProgressModal').modal('hide');
                alert('Failed to generate PDF: ' + error.message);
                console.error('PDF Export Error:', error);
            });
    });

});
</script>

<script>
(function(){
    var $sx = window.jQuery || window.$;
    if (!$sx) return;
    if (!$sx.fn.modal || !$sx.fn.modal._sxBs5) {
        $sx.fn.modal = function(action){
            return this.each(function(){
                var el = this;
                var inst = (window.bootstrap && bootstrap.Modal)
                    ? (bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el))
                    : null;
                if (!inst) return;
                if (action === 'hide' || action === 'dispose') inst.hide();
                else inst.show();
            });
        };
        $sx.fn.modal._sxBs5 = true;
    }
    document.querySelectorAll('.sx-ta-modal').forEach(function(m){
        if (m.parentElement !== document.body) document.body.appendChild(m);
    });
    window.sxTaShowLoading = function(text){
        var box = document.getElementById('sxTaLoading');
        var label = document.getElementById('sxTaLoadText');
        if (label && text) label.textContent = text;
        if (box) {
            box.classList.add('show');
            box.setAttribute('aria-busy', 'true');
            box.setAttribute('aria-hidden', 'false');
        }
    };
    window.sxTaHideLoading = function(){
        var box = document.getElementById('sxTaLoading');
        if (box) {
            box.classList.remove('show');
            box.setAttribute('aria-busy', 'false');
            box.setAttribute('aria-hidden', 'true');
        }
    };
})();
</script>

@endpush
