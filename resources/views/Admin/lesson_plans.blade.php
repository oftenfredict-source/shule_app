@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Lesson Plans - ShuleXpert')
@section('page_title', 'Lesson Plans')
@section('page_breadcrumb', 'Academic')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">


<style>
    .sx-lp-page,
    .sx-lp-page .btn,
    .sx-lp-page .form-control,
    .sx-lp-page .form-select,
    .sx-lp-page .table,
    .sx-lp-modal,
    .sx-lp-modal .btn,
    .sx-lp-modal .form-control,
    .sx-lp-modal .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-lp-page,
    .sx-lp-page label,
    .sx-lp-page p,
    .sx-lp-page small,
    .sx-lp-page .text-muted,
    .sx-lp-page strong,
    .sx-lp-page h2,
    .sx-lp-page h5,
    .sx-lp-page td,
    .sx-lp-page th {
        color: #000;
    }
    .sx-lp-page .btn,
    .sx-lp-page .form-control,
    .sx-lp-page .form-select,
    .sx-lp-page .card,
    .sx-lp-page .alert,
    .sx-lp-page .badge,
    .sx-lp-page .progress,
    .sx-lp-modal .btn,
    .sx-lp-modal .modal-content,
    .sx-lp-modal .badge {
        border-radius: 0 !important;
    }
    .sx-lp-toolbar,
    .sx-lp-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-lp-toolbar { padding: 1rem 1.15rem; }
    .sx-lp-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-lp-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-lp-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-lp-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-lp-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-lp-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-lp-panel-head i { color: #940000; }
    .sx-lp-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-lp-page .btn-secondary,
    .sx-lp-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-lp-page .btn-secondary:hover,
    .sx-lp-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-lp-page .form-control:focus,
    .sx-lp-page .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }
    .sx-lp-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-lp-page .table td { vertical-align: middle; border-color: #eee; }
    .sx-lp-page .alert {
        border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important;
        color: #000 !important;
    }
    .sx-lp-page .alert i { color: #940000; }

    .sx-lp-progress-meta {
        display: flex; justify-content: space-between; align-items: baseline;
        gap: 0.5rem; margin-bottom: 0.35rem; font-weight: 700; font-size: 0.85rem;
    }
    .sx-lp-progress-meta .sx-lp-pct { color: #940000; font-weight: 800; }
    .sx-lp-page .progress {
        height: 10px; background: #eee; border: 1px solid #ddd; overflow: hidden;
    }
    .progress-bar-custom {
        background-color: #940000 !important; color: transparent !important; font-size: 0;
    }

    .sx-lp-badge-approved {
        background: #940000 !important; color: #fff !important; border: 1px solid #940000 !important;
        font-weight: 800; padding: 0.45em 0.7em; min-width: 78px; display: inline-block; text-align: center;
    }
    .sx-lp-badge-pending {
        background: #fff !important; color: #000 !important; border: 2px solid #940000 !important;
        font-weight: 800; padding: 0.45em 0.7em; min-width: 78px; display: inline-block; text-align: center;
    }

    .sx-lp-empty { color: #000; }
    .sx-lp-empty i { color: #940000; }

    .signature-canvas {
        border: 2px solid #212529; cursor: crosshair; background: #fff;
        width: 100%; max-width: 400px; touch-action: none; user-select: none; border-radius: 0;
    }
    .signature-preview {
        border: 2px solid #212529; max-width: 100%; height: auto; border-radius: 0;
    }

    /* DataTables */
    .sx-lp-page .dataTables_wrapper .dataTables_length,
    .sx-lp-page .dataTables_wrapper .dataTables_filter,
    .sx-lp-page .dataTables_wrapper .dataTables_info,
    .sx-lp-page .dataTables_wrapper .dataTables_paginate {
        color: #000 !important; font-weight: 600;
    }
    .sx-lp-page .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 0 !important; border: 1px solid #ddd !important;
        background: #fff !important; color: #000 !important;
        font-weight: 700;
    }
    .sx-lp-page .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .sx-lp-page .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
    }

    .swal2-container { z-index: 30000 !important; }

    .sx-lp-modal { z-index: 1080 !important; }
    .sx-lp-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    #lessonPlanModal .modal-dialog { max-width: min(1100px, 96vw); width: min(1100px, 96vw); }
    .sx-lp-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-lp-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-lp-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-lp-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-lp-modal .modal-title i { color: #940000 !important; }
    .sx-lp-modal .btn-close, .sx-lp-modal .close { color: #000 !important; opacity: 1; text-shadow: none; }
    .sx-lp-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
</style>


<div class="sx-lp-page">
    <div class="sx-lp-toolbar">
        <div class="sx-lp-toolbar-row">
            <div>
                <h2 class="section-title">Lesson Plans</h2>
                <p class="section-hint">View, approve, and download teacher lesson plans.</p>
            </div>
        </div>
    </div>

    <div class="sx-lp-panel">
        <div class="sx-lp-panel-head">
            <strong><i class="fa fa-filter"></i> Filter</strong>
        </div>
        <div class="sx-lp-panel-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label for="classFilter"><strong>Class</strong></label>
                        <select class="form-control" id="classFilter">
                            <option value="">-- Select Class --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->classID }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label for="subclassFilter"><strong>Subclass</strong></label>
                        <select class="form-control" id="subclassFilter" disabled>
                            <option value="all">All subclasses</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label for="subjectFilter"><strong>Subject</strong></label>
                        <select class="form-control" id="subjectFilter" disabled>
                            <option value="">-- Select Subject --</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="lessonPlansContainer">
        <div class="sx-lp-empty text-center py-5">
            <i class="fa fa-info-circle" style="font-size: 2.5rem;"></i>
            <p class="mt-3 mb-0">Select class, subclass, and subject to view lesson plans.</p>
        </div>
    </div>
</div>

<div class="modal fade sx-lp-modal" id="lessonPlansPdfProgressModal" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <i class="fa fa-file-pdf-o fa-3x mb-3" style="color: #940000;"></i>
                <h5 class="mb-3" style="color: #940000; font-weight: bold;">Downloading lesson plans</h5>
                <div class="progress mb-2" style="height: 14px;">
                    <div id="lessonPlansPdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%; background-color: #940000;"></div>
                </div>
                <div id="lessonPlansPdfProgressPercent" class="font-weight-bold" style="color: #940000;">0%</div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-lp-modal" id="lessonPlanModal" tabindex="-1" role="dialog" data-backdrop="true" data-bs-backdrop="true" data-keyboard="true" data-bs-keyboard="true" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Lesson Plans</div>
                    <h5 class="modal-title"><i class="fa fa-file-text"></i> Lesson Plan Details</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="lessonPlanModalContent"></div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script>
(function () {
    if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
    var $ = jQuery;
    if ($.fn.modal && $.fn.modal._sxShim) return;
    var orig = $.fn.modal;
    $.fn.modal = function (action) {
        var opts = action;
        return this.each(function () {
            var el = this;
            var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
            if (opts && typeof opts === 'object') {
                if (opts.show !== false) instance.show();
            } else if (action === 'show') instance.show();
            else if (action === 'hide') instance.hide();
            else if (action === 'toggle') instance.toggle();
            else if (!action) instance.show();
        });
    };
    $.fn.modal._sxShim = true;
    if (orig) $.fn.modal.Constructor = orig.Constructor;
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
if (window.jQuery) {
    window.$ = window.jQuery;
}
</script>
<script>
let currentLessonPlanID = null;
const schoolStampUrl = @json($schoolStampUrl ?? null);
const schoolSignatureUrl = @json($schoolSignatureUrl ?? null);

function currentFilters() {
    return {
        classID: $('#classFilter').val() || '',
        subclassID: $('#subclassFilter').val() || 'all',
        subjectID: $('#subjectFilter').val() || ''
    };
}

function resetSubjectSelect(placeholder) {
    $('#subjectFilter').html('<option value="">' + (placeholder || '-- Select Subject --') + '</option>').prop('disabled', true);
}

$('#classFilter').on('change', function() {
    const classID = $(this).val();
    $('#subclassFilter').html('<option value="all">All subclasses</option>').prop('disabled', !classID);
    resetSubjectSelect();
    if (!classID) {
        return;
    }
    loadFilterOptions(classID, 'all', true);
});

$('#subclassFilter').on('change', function() {
    const classID = $('#classFilter').val();
    if (!classID) return;
    loadFilterOptions(classID, $(this).val() || 'all', false);
});

$('#subjectFilter').on('change', function() {
    if ($(this).val()) {
        loadLessonPlans();
    }
});

function loadFilterOptions(classID, subclassID, refreshSubclasses) {
    $.ajax({
        url: '{{ route("admin.lesson_plan_filter_options") }}',
        method: 'GET',
        data: { classID: classID, subclassID: subclassID },
        success: function(res) {
            if (!res.success) {
                return;
            }
            if (refreshSubclasses) {
                let html = '<option value="all">All subclasses</option>';
                (res.subclasses || []).forEach(function(s) {
                    html += '<option value="' + s.subclassID + '">' + (s.subclass_name || '') + '</option>';
                });
                $('#subclassFilter').html(html).prop('disabled', false);
            }
            let subj = '<option value="">-- Select Subject --</option>';
            (res.subjects || []).forEach(function(s) {
                subj += '<option value="' + s.subjectID + '">' + (s.subject_name || '') + '</option>';
            });
            $('#subjectFilter').html(subj).prop('disabled', false);
        }
    });
}

function loadLessonPlans() {
    const f = currentFilters();

    if (!f.subjectID || !f.classID) {
        return;
    }

    $('#lessonPlansContainer').html(`
        <div class="sx-lp-empty text-center py-5">
            <div class="spinner-border text-danger" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 mb-0">Loading lesson plans...</p>
        </div>
    `);

    $.ajax({
        url: '{{ route("admin.get_lesson_plans") }}',
        method: 'GET',
        data: f,
        success: function(response) {
            if (response.success) {
                renderLessonPlansList(
                    response.lesson_plans || [],
                    response.subject_name,
                    response.class_name,
                    response.progress || []
                );
            } else {
                $('#lessonPlansContainer').html(`
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-circle"></i> ${response.error || 'Failed to load lesson plans'}
                    </div>
                `);
            }
        },
        error: function(xhr) {
            const error = (xhr.responseJSON && xhr.responseJSON.error) || 'Failed to load lesson plans';
            $('#lessonPlansContainer').html(`
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle"></i> ${error}
                </div>
            `);
        }
    });
}

function renderProgressBars(progress) {
    if (!progress || !progress.length) {
        return '';
    }
    let html = '<div class="mb-3">';
    progress.forEach(function(row) {
        const plans = parseInt(row.lesson_plans, 10) || 0;
        const periods = parseInt(row.periods, 10) || 0;
        const rawPct = periods > 0 ? Math.round((plans / periods) * 100) : (plans > 0 ? 100 : 0);
        const pct = Math.max(0, Math.min(100, rawPct));
        const width = pct;
        const source = periods > 0
            ? 'all timetable sessions for this subject, all subclasses of this class'
            : 'sessions not set';
        const ratio = periods > 0
            ? (plans + ' / ' + periods + ' sessions')
            : (plans + ' lesson plan(s)');
        html += `
            <div class="sx-lp-progress mb-3">
                <div class="sx-lp-progress-meta">
                    <strong>${row.teacher_name || 'Teacher'}</strong>
                    <span><span class="sx-lp-pct">${pct}%</span> · ${ratio}</span>
                </div>
                <div class="progress" role="progressbar" aria-valuenow="${width}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-custom" style="width: ${width}%;"></div>
                </div>
            </div>
        `;
    });
    html += '</div>';
    return html;
}

function renderLessonPlansList(lessonPlans, subjectName, className, progress) {
    const bars = renderProgressBars(progress);
    if (!lessonPlans || !lessonPlans.length) {
        $('#lessonPlansContainer').html(`
            <div class="sx-lp-panel">
                <div class="sx-lp-panel-head">
                    <strong><i class="fa fa-list"></i> ${subjectName || 'Subject'} - ${className || 'Class'}</strong>
                </div>
                <div class="sx-lp-panel-body">
                    ${bars}
                    <div class="alert alert-info mb-0">
                        <i class="fa fa-info-circle"></i> No lesson plans found for ${subjectName || 'selected subject'} - ${className || 'selected class'}.
                    </div>
                </div>
            </div>
        `);
        return;
    }
    const pendingCount = lessonPlans.filter(function(p) { return !p.is_approved && !p.supervisor_signature; }).length;
    let html = `
        <div class="sx-lp-panel">
            <div class="sx-lp-panel-head">
                <strong><i class="fa fa-list"></i> ${subjectName} - ${className} (${lessonPlans.length} lesson plan(s))</strong>
                <div class="sx-lp-btns">
                    <button type="button" class="btn btn-sm btn-primary-custom" onclick="approveAllLessonPlans()" ${pendingCount === 0 ? 'disabled' : ''}>
                        <i class="fa fa-check-double"></i> Approve All
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="downloadAllLessonPlans()">
                        <i class="fa fa-download"></i> Download All
                    </button>
                </div>
            </div>
            <div class="sx-lp-panel-body">
                ${bars}
                <div class="table-responsive">
                    <table id="adminLessonPlansTable" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Teacher</th>
                                <th>Subclass</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
    `;

    lessonPlans.forEach(function(plan, index) {
        const dateObj = new Date(plan.lesson_date);
        const formattedDate = dateObj.toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' });
        const formatTime = (timeStr) => {
            if (!timeStr) return 'N/A';
            const parts = String(timeStr).split(':');
            const hours = parseInt(parts[0], 10);
            const minutes = parts[1] || '00';
            const ampm = hours >= 12 ? 'PM' : 'AM';
            const displayHours = hours % 12 || 12;
            return displayHours + ':' + minutes + ' ' + ampm;
        };

        const isApproved = !!(plan.is_approved || plan.supervisor_signature);

        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${formattedDate}</td>
                <td>${plan.teacher_name || 'N/A'}</td>
                <td>${plan.subclass_name || '-'}</td>
                <td>${formatTime(plan.lesson_time_start)} - ${formatTime(plan.lesson_time_end)}</td>
                <td>
                    ${isApproved ?
                        '<span class="badge sx-lp-badge-approved">Approved</span>' :
                        '<span class="badge sx-lp-badge-pending">Pending</span>'
                    }
                </td>
                <td>
                    <button class="btn btn-sm btn-primary-custom" onclick="viewLessonPlan(${plan.lesson_planID})">
                        <i class="fa fa-eye"></i> View
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="downloadOneLessonPlan(${plan.lesson_planID})">
                        <i class="fa fa-download"></i> Download
                    </button>
                    ${!isApproved ? `
                    <button class="btn btn-sm btn-success" onclick="approveLessonPlan(${plan.lesson_planID})">
                        <i class="fa fa-check"></i> Approve
                    </button>` : ''}
                </td>
            </tr>
        `;
    });

    html += `
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    `;

    if ($.fn.dataTable && $.fn.dataTable.isDataTable('#adminLessonPlansTable')) {
        $('#adminLessonPlansTable').DataTable().destroy();
    }
    $('#lessonPlansContainer').html(html);
    $('#adminLessonPlansTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        order: [],
        autoWidth: false,
        columnDefs: [
            { orderable: false, targets: [0, 6] }
        ]
    });
}

function viewLessonPlan(lessonPlanID) {
    // Prevent multiple clicks
    if ($('#lessonPlanModal').hasClass('show')) {
        return;
    }
    
    // Store current lesson plan ID
    currentLessonPlanID = lessonPlanID;
    
    $.ajax({
        url: '{{ route("admin.get_lesson_plan") }}',
        method: 'GET',
        data: { lesson_planID: lessonPlanID },
        success: function(response) {
            if (response.success) {
                renderLessonPlanView(response.data);
                
                // Clean up any existing backdrops first
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
                $('body').css('padding-right', '');
                
                // Show modal with proper settings
                $('#lessonPlanModal').modal({
                    backdrop: true,
                    keyboard: true,
                    show: true
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.error || 'Failed to load lesson plan',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Error!',
                text: 'Failed to load lesson plan',
                icon: 'error',
                confirmButtonColor: '#940000'
            });
        }
    });
}

function renderLessonPlanView(data) {
    const schoolType = '{{ $schoolTypeDisplay }}';
    const formatTime = (timeStr) => {
        if (!timeStr) return 'N/A';
        const parts = timeStr.split(':');
        const hours = parseInt(parts[0]);
        const minutes = parts[1];
        const ampm = hours >= 12 ? 'PM' : 'AM';
        const displayHours = hours % 12 || 12;
        return displayHours + ':' + minutes + ' ' + ampm;
    };
    
    const startTime = formatTime(data.lesson_time_start);
    const endTime = formatTime(data.lesson_time_end);
    const dateObj = new Date(data.lesson_date);
    const formattedDate = dateObj.toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' });
    
    let html = `
        <div style="text-align: center; font-weight: bold; font-size: 18px; margin: 20px 0;">LESSON PLAN</div>
        <div style="text-align: center; font-weight: bold; font-size: 18px; margin-bottom: 20px;">${schoolType}</div>
        
        <table class="table table-bordered" style="font-size: 0.9rem;">
            <tr>
                <th style="background-color: #f5f5f5;">SUBJECT:</th>
                <td>${data.subject || 'N/A'}</td>
                <th style="background-color: #f5f5f5;">CLASS:</th>
                <td>${data.class_name || 'N/A'}</td>
                <th style="background-color: #f5f5f5;">YEAR:</th>
                <td>${data.year}</td>
            </tr>
            <tr>
                <th style="background-color: #f5f5f5;">TEACHER'S NAME</th>
                <td colspan="2">${data.teacher_name || 'N/A'}</td>
                <td colspan="3">
                    <table class="table table-bordered table-sm" style="margin: 0;">
                        <tr>
                            <th colspan="3" style="background-color: #f5f5f5; text-align: center;">NUMBER OF PUPILS</th>
                        </tr>
                        <tr>
                            <th colspan="3" style="background-color: #f5f5f5; text-align: center;">REGISTERED</th>
                            <th colspan="3" style="background-color: #f5f5f5; text-align: center;">PRESENT</th>
                        </tr>
                        <tr>
                            <th style="background-color: #f5f5f5;">GIRLS</th>
                            <th style="background-color: #f5f5f5;">BOYS</th>
                            <th style="background-color: #f5f5f5;">TOTAL</th>
                            <th style="background-color: #f5f5f5;">GIRLS</th>
                            <th style="background-color: #f5f5f5;">BOYS</th>
                            <th style="background-color: #f5f5f5;">TOTAL</th>
                        </tr>
                        <tr>
                            <td>${data.registered_girls || 0}</td>
                            <td>${data.registered_boys || 0}</td>
                            <td>${data.registered_total || 0}</td>
                            <td>${data.present_girls || 0}</td>
                            <td>${data.present_boys || 0}</td>
                            <td>${data.present_total || 0}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <th style="background-color: #f5f5f5;">TIME</th>
                <td>${startTime} - ${endTime}</td>
                <th style="background-color: #f5f5f5;">DATE</th>
                <td colspan="3">${formattedDate}</td>
            </tr>
        </table>
        
        <table class="table table-bordered" style="font-size: 0.9rem;">
            <tr>
                <th style="background-color: #f5f5f5; width: 200px;">MAIN COMPETENCE</th>
                <td>${data.main_competence || ''}</td>
            </tr>
            <tr>
                <th style="background-color: #f5f5f5;">SPECIFIC COMPETENCE</th>
                <td>${data.specific_competence || ''}</td>
            </tr>
            <tr>
                <th style="background-color: #f5f5f5;">MAIN ACTIVITY</th>
                <td>${data.main_activity || ''}</td>
            </tr>
            <tr>
                <th style="background-color: #f5f5f5;">SPECIFIC ACTIVITY</th>
                <td>${data.specific_activity || ''}</td>
            </tr>
            <tr>
                <th style="background-color: #f5f5f5;">TEACHING & LEARNING RESOURCES</th>
                <td>${data.teaching_learning_resources || ''}</td>
            </tr>
            <tr>
                <th style="background-color: #f5f5f5;">REFERENCES</th>
                <td>${data.references || ''}</td>
            </tr>
        </table>
        
        <h5 class="mt-4 mb-3">LESSON DEVELOPMENT</h5>
        <table class="table table-bordered" style="font-size: 0.9rem;">
            <thead>
                <tr>
                    <th style="background-color: #f5f5f5;">STAGE</th>
                    <th style="background-color: #f5f5f5;">TIME</th>
                    <th style="background-color: #f5f5f5;">TEACHING ACTIVITIES</th>
                    <th style="background-color: #f5f5f5;">LEARNING ACTIVITIES</th>
                    <th style="background-color: #f5f5f5;">ASSESSMENT CRITERIA</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    const stages = data.lesson_stages || [];
    const stageNames = ['Introduction', 'Competence development', 'Design', 'Realization'];
    
    stageNames.forEach((stageName) => {
        const stage = stages.find(s => s.stage === stageName) || {};
        html += `
            <tr>
                <td>${stageName}</td>
                <td>${stage.time || ''}</td>
                <td>${stage.teaching_activities || ''}</td>
                <td>${stage.learning_activities || ''}</td>
                <td>${stage.assessment_criteria || ''}</td>
            </tr>
        `;
    });
    
    html += `
            </tbody>
        </table>
        
        <div class="mt-3">
            <label><strong>Remarks:</strong></label>
            <div style="border-bottom: 2px dotted #212529; min-height: 30px; padding: 5px 0;">
                <p style="margin: 0;">${data.remarks || ''}</p>
            </div>
        </div>
        
        <div class="mt-3">
            <label><strong>Reflection:</strong></label>
            <div style="border-bottom: 2px dotted #212529; min-height: 30px; padding: 5px 0;">
                <p style="margin: 0;">${data.reflection || ''}</p>
            </div>
        </div>
        
        <div class="mt-3">
            <label><strong>Evaluation:</strong></label>
            <div style="border-bottom: 2px dotted #212529; min-height: 30px; padding: 5px 0;">
                <p style="margin: 0;">${data.evaluation || ''}</p>
            </div>
        </div>
        
        <div class="mt-4">
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="mb-2">
                        <label><strong>Subject Teacher's Signature:</strong></label>
                    </div>
                    ${data.teacher_signature ?
                        `<img src="${data.teacher_signature}" class="signature-preview" style="max-width: 100%;">` :
                        `<div style="border: 2px solid #212529; min-height: 120px; padding: 10px; background-color: #f9f9f9; display: flex; align-items: center; justify-content: center;">
                            <p class="text-muted mb-0">No signature</p>
                        </div>`
                    }
                    <div class="small mt-1">${data.teacher_name || ''}</div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-2">
                        <label><strong>School Stamp:</strong></label>
                    </div>
                    ${(data.is_approved || data.supervisor_signature) && schoolStampUrl ?
                        `<img src="${schoolStampUrl}" style="max-height: 110px;">` :
                        `<div style="border: 1px dashed #ccc; min-height: 110px; display: flex; align-items: center; justify-content: center;">
                            <p class="text-muted mb-0 small">Appears after approval</p>
                        </div>`
                    }
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-2">
                        <label><strong>Headmaster's Signature:</strong></label>
                    </div>
                    ${(data.is_approved || data.supervisor_signature) ?
                        `<img src="${data.supervisor_signature && String(data.supervisor_signature).indexOf('data:image') === 0 ? data.supervisor_signature : (schoolSignatureUrl || '')}" class="signature-preview" style="max-width: 100%;">` :
                        `<div style="border: 1px dashed #ccc; min-height: 110px; display: flex; align-items: center; justify-content: center;">
                            <p class="text-muted mb-0 small">Appears after approval</p>
                        </div>`
                    }
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-center">
            ${(data.is_approved || data.supervisor_signature) ? `
                <button class="btn btn-success btn-lg" disabled>
                    <i class="fa fa-check"></i> Approved
                </button>
                <button class="btn btn-outline-danger btn-lg" onclick="removeSignature(${data.lesson_planID})">
                    <i class="fa fa-undo"></i> Remove Approval
                </button>
            ` : `
                <button class="btn btn-primary-custom btn-lg" onclick="approveLessonPlan(${data.lesson_planID})">
                    <i class="fa fa-check"></i> Approve (apply headmaster signature &amp; stamp)
                </button>
            `}
        </div>
    `;
    
    $('#lessonPlanModalContent').html(html);
}

function approveLessonPlan(lessonPlanID) {
    Swal.fire({
        title: 'Approve Lesson Plan?',
        text: 'Headmaster signature and school stamp will be applied.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#940000',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Approve',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (!result.isConfirmed) return;
        $.ajax({
            url: '{{ route("admin.sign_lesson_plan") }}',
            method: 'POST',
            data: {
                lesson_planID: lessonPlanID,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Approved',
                        text: response.message,
                        icon: 'success',
                        confirmButtonColor: '#940000'
                    }).then(() => {
                        $('#lessonPlanModal').modal('hide');
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open');
                        loadLessonPlans();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.error || 'Failed to approve',
                        icon: 'error',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: (xhr.responseJSON && xhr.responseJSON.error) || 'Failed to approve',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        });
    });
}

function approveAllLessonPlans() {
    const f = currentFilters();
    if (!f.classID || !f.subjectID) {
        Swal.fire({
            title: 'Select filters',
            text: 'Choose class and subject first.',
            icon: 'info',
            confirmButtonColor: '#940000'
        });
        return;
    }
    Swal.fire({
        title: 'Approve All?',
        text: 'All pending lesson plans in this filter will get the headmaster signature and stamp.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#940000',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Approve All'
    }).then((result) => {
        if (!result.isConfirmed) return;
        $.ajax({
            url: '{{ route("admin.approve_all_lesson_plans") }}',
            method: 'POST',
            data: Object.assign({}, f, { _token: $('meta[name="csrf-token"]').attr('content') }),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Done',
                        text: response.message,
                        icon: 'success',
                        confirmButtonColor: '#940000'
                    }).then(() => loadLessonPlans());
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.error || 'Failed to approve',
                        icon: 'error',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: (xhr.responseJSON && xhr.responseJSON.error) || 'Failed to approve all',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        });
    });
}

function downloadLessonPlanFile(url, fallbackName) {
    $('#lessonPlansPdfProgressModal').modal('show');
    $('#lessonPlansPdfProgressBar').css('width', '0%');
    $('#lessonPlansPdfProgressPercent').text('0%');
    let progress = 0;
    const interval = setInterval(function() {
        if (progress < 90) {
            progress += 2 + Math.random() * 5;
            if (progress > 90) progress = 90;
            $('#lessonPlansPdfProgressBar').css('width', progress + '%');
            $('#lessonPlansPdfProgressPercent').text(Math.round(progress) + '%');
        }
    }, 300);

    fetch(url, {
        headers: {
            'Accept': 'application/pdf, application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .then(function(response) {
        const type = (response.headers.get('content-type') || '').toLowerCase();
        if (!response.ok || type.indexOf('application/pdf') === -1) {
            return response.json().catch(function() { return {}; }).then(function(err) {
                throw new Error(err.error || err.message || 'Failed to generate lesson plans PDF');
            });
        }
        let filename = fallbackName;
        const disposition = response.headers.get('content-disposition') || '';
        const match = disposition.match(/filename="?([^";]+)"?/i);
        if (match && match[1]) {
            filename = match[1];
        }
        return response.blob().then(function(blob) {
            return { blob: blob, filename: filename };
        });
    })
    .then(function(file) {
        clearInterval(interval);
        $('#lessonPlansPdfProgressBar').css('width', '100%');
        $('#lessonPlansPdfProgressPercent').text('100%');
        setTimeout(function() {
            const objectUrl = window.URL.createObjectURL(file.blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = objectUrl;
            a.download = file.filename;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(objectUrl);
            document.body.removeChild(a);
            $('#lessonPlansPdfProgressModal').modal('hide');
        }, 400);
    })
    .catch(function(error) {
        clearInterval(interval);
        $('#lessonPlansPdfProgressModal').modal('hide');
        Swal.fire({
            title: 'Download failed',
            text: error.message || 'Failed to generate lesson plans PDF',
            icon: 'error',
            confirmButtonColor: '#940000'
        });
    });
}

function downloadOneLessonPlan(lessonPlanID) {
    downloadLessonPlanFile(
        '{{ url("admin/lesson-plans/download") }}/' + lessonPlanID,
        'Lesson_Plan_' + lessonPlanID + '.pdf'
    );
}

function downloadAllLessonPlans() {
    const f = currentFilters();
    if (!f.classID || !f.subjectID) {
        Swal.fire({
            title: 'Select filters',
            text: 'Choose class and subject first.',
            icon: 'info',
            confirmButtonColor: '#940000'
        });
        return;
    }

    const params = new URLSearchParams(f).toString();
    downloadLessonPlanFile(
        '{{ route("admin.download_all_lesson_plans") }}?' + params,
        'Lesson_Plans.pdf'
    );
}

function removeSignature(lessonPlanID) {
    Swal.fire({
        title: 'Remove Approval?',
        text: 'Headmaster signature and stamp will be removed from this lesson plan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Remove',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (!result.isConfirmed) return;
        $.ajax({
            url: '{{ route("admin.remove_lesson_plan_signature") }}',
            method: 'POST',
            data: {
                lesson_planID: lessonPlanID,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Removed',
                        text: response.message || 'Approval removed',
                        icon: 'success',
                        confirmButtonColor: '#940000'
                    }).then(() => {
                        if (currentLessonPlanID) {
                            viewLessonPlan(currentLessonPlanID);
                        }
                        loadLessonPlans();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.error || 'Failed to remove approval',
                        icon: 'error',
                        confirmButtonColor: '#940000'
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: 'Error!',
                    text: (xhr.responseJSON && xhr.responseJSON.error) || 'Failed to remove approval',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        });
    });
}

$('#lessonPlanModal').on('hidden.bs.modal', function() {
    $('.modal-backdrop').remove();
    $('body').removeClass('modal-open');
    $('body').css('padding-right', '');
    $('body').css('overflow', '');
});

$('#lessonPlanModal').on('click', function(e) {
    if ($(e.target).hasClass('modal') || $(e.target).hasClass('modal-dialog')) {
        $('#lessonPlanModal').modal('hide');
    }
});

$(document).on('click', '#lessonPlanModal button, #lessonPlanModal a', function(e) {
    e.stopPropagation();
});
</script>
@endpush
