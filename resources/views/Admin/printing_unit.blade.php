@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Printing Unit - ShuleXpert')
@section('page_title', 'Printing Unit')
@section('page_breadcrumb', 'Services')
@section('content')

<style>
    .sx-pu-page,
    .sx-pu-page .btn,
    .sx-pu-page .form-control,
    .sx-pu-page .form-select,
    .sx-pu-page .table {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-pu-page .fa { font-family: FontAwesome !important; }
    .sx-pu-page,
    .sx-pu-page label,
    .sx-pu-page p,
    .sx-pu-page small,
    .sx-pu-page .text-muted,
    .sx-pu-page strong,
    .sx-pu-page h2,
    .sx-pu-page td,
    .sx-pu-page th { color: #000; }
    .sx-pu-page .btn,
    .sx-pu-page .form-control,
    .sx-pu-page .form-select,
    .sx-pu-page .card,
    .sx-pu-page .alert,
    .sx-pu-page .badge,
    .sx-pu-page .exam-card,
    .sx-pu-page .exam-paper-item { border-radius: 0 !important; }

    .sx-pu-toolbar,
    .sx-pu-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-pu-toolbar { padding: 1rem 1.15rem; }
    .sx-pu-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-pu-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-pu-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-pu-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-pu-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-pu-panel-head > strong > i { color: #940000; }
    .sx-pu-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .border-primary-custom { border-color: #940000 !important; }
    .btn-primary-custom {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-pu-page .btn-success {
        background: #fff !important; border: 1px solid #940000 !important; color: #940000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-pu-page .btn-success:hover {
        background: #fff5f5 !important; color: #7a0000 !important;
    }
    .sx-pu-page .form-control,
    .sx-pu-page .form-select {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        min-height: 42px;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sx-pu-page .form-control:focus,
    .sx-pu-page .form-select:focus {
        border-color: #940000 !important;
        box-shadow: 0 0 0 0.18rem rgba(148, 0, 0, 0.12) !important;
    }

    .sx-pu-page .exam-card {
        background: #fff !important;
        border: 1px solid #f0e4e4 !important;
        border-top: 3px solid #940000 !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04) !important;
        margin-bottom: 0.85rem;
        transform: none !important;
    }
    .sx-pu-page .exam-card:hover {
        background: #fff5f5 !important;
        transform: none !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06) !important;
    }
    .sx-pu-page .exam-card-header {
        cursor: pointer;
        background: #fcfcfc !important;
        border-bottom: 1px solid #f0e4e4 !important;
        padding: 0.9rem 1rem;
    }
    .sx-pu-page .exam-card-header:hover { background: #fff5f5 !important; }
    .sx-pu-page .exam-card-body {
        display: none;
        padding: 0.85rem 1rem 1rem;
        background: #fff !important;
    }
    .sx-pu-page .exam-card-body.show { display: block; }
    .sx-pu-page .exam-paper-item {
        padding: 0.85rem 1rem;
        margin-bottom: 0.65rem;
        border: 1px solid #f0e4e4;
        border-left: 3px solid #940000;
        background: #fff;
    }
    .sx-pu-page .exam-paper-item:hover { background: #fff5f5; }
    .sx-pu-page .badge-info {
        background: #940000 !important; color: #fff !important;
        border-radius: 0 !important; font-weight: 800;
    }
    .sx-pu-page .chevron-icon {
        transition: transform 0.3s ease;
        float: right;
        color: #940000 !important;
    }
    .sx-pu-page .chevron-icon.rotated { transform: rotate(180deg); }
    .sx-pu-page .alert {
        border-radius: 0 !important;
        border-left: 4px solid #940000;
    }
</style>

<div class="sx-pu-page">
    <div class="sx-pu-toolbar">
        <div class="sx-pu-toolbar-row">
            <div>
                <h2 class="section-title">Printing Unit</h2>
                <p class="section-hint">Filter and print approved exam papers by year, term, class, and examination.</p>
            </div>
        </div>
    </div>

    <div class="sx-pu-panel">
        <div class="sx-pu-panel-head">
            <strong><i class="fa fa-filter"></i> Filters</strong>
        </div>
        <div class="sx-pu-panel-body">
            <form id="filterForm">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label for="academic_year" class="form-label">Academic Year</label>
                        <select class="form-control" id="academic_year" name="academic_year">
                            <option value="">All Years</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year }}" {{ $selectedAcademicYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="term" class="form-label">Term</label>
                        <select class="form-control" id="term" name="term">
                            <option value="">All Terms</option>
                            @foreach($terms as $termItem)
                                @php
                                    $termLabel = ucfirst(str_replace('_', ' ', $termItem));
                                @endphp
                                <option value="{{ $termItem }}" {{ $selectedTerm == $termItem ? 'selected' : '' }}>{{ $termLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label for="classID" class="form-label">Class</label>
                        <select class="form-control" id="classID" name="classID">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->classID }}" {{ $selectedClassID == $class->classID ? 'selected' : '' }}>{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label for="subclassID" class="form-label">Subclass</label>
                        <select class="form-control" id="subclassID" name="subclassID">
                            <option value="">All Subclasses</option>
                            @foreach($subclasses as $subclass)
                                <option value="{{ $subclass->subclassID }}" {{ $selectedSubclassID == $subclass->subclassID ? 'selected' : '' }}>{{ $subclass->subclass_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label for="examID" class="form-label">Examination</label>
                        <select class="form-control" id="examID" name="examID">
                            <option value="">All Examinations</option>
                            @foreach($examsForDropdown as $exam)
                                <option value="{{ $exam->examID }}" {{ $selectedExamID == $exam->examID ? 'selected' : '' }}>
                                    {{ $exam->exam_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-primary-custom" id="filterBtn">
                        <i class="fa fa-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-pu-panel">
        <div class="sx-pu-panel-head">
            <strong><i class="fa fa-file-text-o"></i> Classes &amp; Subjects</strong>
        </div>
        <div class="sx-pu-panel-body" id="classesContent">
            <div class="text-center py-5">
                <div class="spinner-border text-primary-custom" role="status"></div>
                <p class="mt-2">Loading...</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    (function() {
        function initPrintingUnit() {
            if (typeof jQuery === 'undefined') {
                setTimeout(initPrintingUnit, 100);
                return;
            }

            var $ = jQuery;

            function toggleClassCard(key) {
                const cardBody = document.getElementById('class-body-' + key);
                const chevron = document.getElementById('chevron-' + key);

                if (cardBody.classList.contains('show')) {
                    cardBody.classList.remove('show');
                    chevron.classList.remove('rotated');
                } else {
                    cardBody.classList.add('show');
                    chevron.classList.add('rotated');
                }
            }

            window.toggleClassCard = toggleClassCard;

            $(document).on('click', '.print-exam-paper-btn', function() {
                const paperID = $(this).data('paper-id');
                const downloadUrl = '{{ route("download_exam_paper", ":id") }}'.replace(':id', paperID);
                const printWindow = window.open(downloadUrl, '_blank');

                printWindow.onload = function() {
                    setTimeout(function() {
                        try {
                            printWindow.print();
                        } catch (e) {
                            console.error('Print error:', e);
                            printWindow.print();
                        }
                    }, 1000);
                };
            });

            $(document).ready(function() {
                let filterTimeout;

                function filterData() {
                    const formData = {
                        academic_year: $('#academic_year').val(),
                        term: $('#term').val(),
                        classID: $('#classID').val(),
                        subclassID: $('#subclassID').val(),
                        examID: $('#examID').val()
                    };

                    $('#classesContent').html('<div class="text-center py-5"><div class="spinner-border text-primary-custom" role="status"></div><p class="mt-2">Loading...</p></div>');

                    $.ajax({
                        url: '{{ route("admin.printing_unit.filter") }}',
                        method: 'GET',
                        data: formData,
                        dataType: 'json',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        success: function(response) {
                            if (response.success) {
                                const currentSubclassID = formData.subclassID || $('#subclassID').val();

                                if (response.subclasses) {
                                    $('#subclassID').html('<option value="">All Subclasses</option>');
                                    if (response.subclasses.length > 0) {
                                        response.subclasses.forEach(function(subclass) {
                                            const selected = (currentSubclassID && currentSubclassID == subclass.subclassID) ? 'selected' : '';
                                            $('#subclassID').append('<option value="' + subclass.subclassID + '" ' + selected + '>' + subclass.subclass_name + '</option>');
                                        });
                                    }
                                }

                                const currentExamID = $('#examID').val();

                                if (response.examsForDropdown) {
                                    $('#examID').html('<option value="">All Examinations</option>');
                                    response.examsForDropdown.forEach(function(exam) {
                                        const selected = (currentExamID && currentExamID == exam.examID) ? 'selected' : (formData.examID == exam.examID ? 'selected' : '');
                                        $('#examID').append('<option value="' + exam.examID + '" ' + selected + '>' + exam.exam_name + '</option>');
                                    });
                                }

                                renderClassesContent(response.groupedByClass);
                            } else {
                                $('#classesContent').html('<div class="alert alert-danger">' + (response.error || 'Failed to load data') + '</div>');
                            }
                        },
                        error: function(xhr) {
                            console.error('Filter error:', xhr);
                            $('#classesContent').html('<div class="alert alert-danger">Error loading data. Please try again.</div>');
                        }
                    });
                }

                function renderClassesContent(groupedByClass) {
                    if (!groupedByClass || Object.keys(groupedByClass).length === 0) {
                        $('#classesContent').html('<div class="alert alert-info"><i class="fa fa-info-circle"></i> No classes found with approved exam papers for the selected filters.</div>');
                        return;
                    }

                    let html = '';
                    for (let key in groupedByClass) {
                        const group = groupedByClass[key];

                        let startDateStr = group.start_date ? new Date(group.start_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : 'N/A';
                        let endDateStr = group.end_date ? new Date(group.end_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : 'N/A';

                        html += '<div class="exam-card">';
                        html += '<div class="exam-card-header" onclick="toggleClassCard(\'' + key + '\')">';
                        html += '<div class="row align-items-center">';
                        html += '<div class="col-md-10">';
                        html += '<strong>' + group.className + ' ' + group.subclassName + '</strong>';
                        if (group.exam_name && group.exam_name !== 'N/A') {
                            html += '<br><span class="text-muted"><i class="fa fa-file-text-o"></i> ' + group.exam_name + '</span>';
                        }
                        if (group.start_date || group.end_date) {
                            html += '<br><small class="text-muted"><i class="fa fa-calendar"></i> ' + startDateStr + ' - ' + endDateStr + '</small>';
                        }
                        html += '<span class="badge badge-info ml-2">' + group.papers.length + ' Papers</span>';
                        html += '</div>';
                        html += '<div class="col-md-2 text-right">';
                        html += '<i class="fa fa-chevron-down chevron-icon" id="chevron-' + key + '"></i>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '<div class="exam-card-body" id="class-body-' + key + '">';

                        group.papers.forEach(function(item) {
                            const paper = item.paper;
                            const exam = item.exam;
                            const subject = paper.class_subject && paper.class_subject.subject ? paper.class_subject.subject.subject_name : 'N/A';
                            const teacherName = paper.teacher ? (paper.teacher.first_name + ' ' + paper.teacher.last_name) : 'N/A';
                            const teacherPhone = paper.teacher ? (paper.teacher.phone_number || paper.teacher.phone || 'N/A') : 'N/A';

                            html += '<div class="exam-paper-item">';
                            html += '<div class="row align-items-center">';
                            html += '<div class="col-md-3"><strong>Subject:</strong> ' + subject + '</div>';
                            html += '<div class="col-md-2"><strong>Exam:</strong> ' + exam.exam_name + '</div>';
                            html += '<div class="col-md-2"><strong>Teacher:</strong> ' + teacherName + '</div>';
                            html += '<div class="col-md-2"><strong>Phone:</strong> ' + teacherPhone + '</div>';
                            html += '<div class="col-md-3 text-right">';
                            html += '<a href="/download_exam_paper/' + paper.exam_paperID + '" class="btn btn-sm btn-success" target="_blank"><i class="fa fa-download"></i> Download</a> ';
                            html += '<button type="button" class="btn btn-sm btn-primary-custom print-exam-paper-btn" ';
                            html += 'data-paper-id="' + paper.exam_paperID + '" ';
                            html += 'data-class-name="' + group.className + '" ';
                            html += 'data-subclass-name="' + group.subclassName + '">';
                            html += '<i class="fa fa-print"></i> Print</button>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';
                        });

                        html += '</div>';
                        html += '</div>';
                    }

                    $('#classesContent').html(html);
                }

                $('#classID').on('change', function() {
                    const classID = $(this).val();
                    const subclassSelect = $('#subclassID');

                    subclassSelect.val('');

                    if (classID) {
                        subclassSelect.html('<option value="">Loading...</option>');

                        $.ajax({
                            url: '/get_class_subclasses/' + classID,
                            method: 'GET',
                            dataType: 'json',
                            success: function(response) {
                                if (response.success && response.subclasses && response.subclasses.length > 0) {
                                    subclassSelect.html('<option value="">All Subclasses</option>');
                                    response.subclasses.forEach(function(subclass) {
                                        subclassSelect.append('<option value="' + subclass.subclassID + '">' + subclass.subclass_name + '</option>');
                                    });
                                } else {
                                    subclassSelect.html('<option value="">All Subclasses</option>');
                                }

                                clearTimeout(filterTimeout);
                                filterTimeout = setTimeout(function() {
                                    filterData();
                                }, 300);
                            },
                            error: function() {
                                subclassSelect.html('<option value="">All Subclasses</option>');
                                clearTimeout(filterTimeout);
                                filterTimeout = setTimeout(function() {
                                    filterData();
                                }, 300);
                            }
                        });
                    } else {
                        loadAllSubclasses();
                        clearTimeout(filterTimeout);
                        filterTimeout = setTimeout(function() {
                            filterData();
                        }, 300);
                    }
                });

                function loadAllSubclasses() {
                    const subclassSelect = $('#subclassID');
                    $.ajax({
                        url: '{{ route("admin.printing_unit.filter") }}',
                        method: 'GET',
                        data: { load_subclasses_only: true },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success && response.subclasses) {
                                subclassSelect.html('<option value="">All Subclasses</option>');
                                response.subclasses.forEach(function(subclass) {
                                    subclassSelect.append('<option value="' + subclass.subclassID + '">' + subclass.subclass_name + '</option>');
                                });
                            } else {
                                subclassSelect.html('<option value="">All Subclasses</option>');
                            }
                        },
                        error: function() {
                            subclassSelect.html('<option value="">All Subclasses</option>');
                        }
                    });
                }

                $('#academic_year, #term, #subclassID, #examID').on('change', function() {
                    clearTimeout(filterTimeout);
                    filterTimeout = setTimeout(function() {
                        filterData();
                    }, 300);
                });

                $('#filterBtn').on('click', function() {
                    filterData();
                });

                filterData();
            });
        }

        initPrintingUnit();
    })();
</script>
@endpush
