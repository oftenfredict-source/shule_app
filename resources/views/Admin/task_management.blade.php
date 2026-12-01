@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Task Management - ShuleXpert')
@section('page_title', 'Task Management')
@section('page_breadcrumb', 'Academic')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">

<style>
    .sx-tm-page,
    .sx-tm-page .btn,
    .sx-tm-page .form-control,
    .sx-tm-page .form-select,
    .sx-tm-page .table,
    .sx-tm-modal,
    .sx-tm-modal .btn,
    .sx-tm-modal .form-control {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-tm-page,
    .sx-tm-page label,
    .sx-tm-page p,
    .sx-tm-page small,
    .sx-tm-page .text-muted,
    .sx-tm-page strong,
    .sx-tm-page h2,
    .sx-tm-page h4,
    .sx-tm-page td,
    .sx-tm-page th {
        color: #000;
    }
    .sx-tm-page .btn,
    .sx-tm-page .form-control,
    .sx-tm-page .form-select,
    .sx-tm-page .card,
    .sx-tm-page .alert,
    .sx-tm-page .badge,
    .sx-tm-page .nav-tabs .nav-link,
    .sx-tm-modal .btn,
    .sx-tm-modal .form-control,
    .sx-tm-modal .modal-content,
    .sx-tm-modal .badge {
        border-radius: 0 !important;
    }
    .sx-tm-toolbar,
    .sx-tm-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-tm-toolbar { padding: 1rem 1.15rem; }
    .sx-tm-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-tm-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-tm-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-tm-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-tm-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-tm-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-tm-panel-head > strong > i { color: #940000; }
    .sx-tm-panel-body { padding: 1rem 1.15rem 1.25rem; }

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
    .sx-tm-page .btn-secondary,
    .sx-tm-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-tm-page .btn-secondary:hover,
    .sx-tm-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-tm-page .form-control:focus,
    .sx-tm-page .form-select:focus,
    .sx-tm-modal .form-control:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }
    .sx-tm-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-tm-page .table td { vertical-align: middle; border-color: #eee; }
    .sx-tm-page .alert {
        border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important;
        color: #000 !important;
        border-radius: 0 !important;
    }
    .sx-tm-page .alert i { color: #940000; }

    .sx-tm-page .nav-tabs {
        border-bottom: 1px solid #f0e4e4;
        gap: 0.25rem;
    }
    .sx-tm-page .nav-tabs .nav-link {
        border: 1px solid #ddd !important;
        background: #fff !important;
        color: #000 !important;
        font-weight: 700;
        margin-bottom: -1px;
    }
    .sx-tm-page .nav-tabs .nav-link i { color: #000; }
    .sx-tm-page .nav-tabs .nav-link:hover {
        border-color: #940000 !important;
        color: #940000 !important;
        background: #fff5f5 !important;
    }
    .sx-tm-page .nav-tabs .nav-link:hover i { color: #940000; }
    .sx-tm-page .nav-tabs .nav-link.active {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
    }
    .sx-tm-page .nav-tabs .nav-link.active i { color: #fff !important; }

    .sx-tm-badge-approved {
        background: #940000 !important; color: #fff !important; border: 1px solid #940000 !important;
        font-weight: 800; padding: 0.4em 0.7em; display: inline-block; min-width: 86px; text-align: center;
    }
    .sx-tm-badge-pending {
        background: #fff !important; color: #000 !important; border: 2px solid #940000 !important;
        font-weight: 800; padding: 0.4em 0.7em; display: inline-block; min-width: 86px; text-align: center;
    }
    .sx-tm-badge-rejected {
        background: #222 !important; color: #fff !important; border: 1px solid #222 !important;
        font-weight: 800; padding: 0.4em 0.7em; display: inline-block; min-width: 86px; text-align: center;
    }

    .sx-tm-page .dataTables_wrapper .dataTables_filter input,
    .sx-tm-page .dataTables_wrapper .dataTables_length select {
        border-radius: 0 !important; border: 1px solid #ddd;
    }
    .sx-tm-page .dataTables_wrapper .page-item.active .page-link {
        background-color: #940000; border-color: #940000; color: #fff;
    }
    .sx-tm-page .dataTables_wrapper .page-link {
        color: #000; border-radius: 0 !important;
    }

    .swal2-container { z-index: 30000 !important; }

    .sx-tm-modal { z-index: 1080 !important; }
    .sx-tm-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-tm-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-tm-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-tm-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-tm-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-tm-modal .modal-title i { color: #940000 !important; }
    .sx-tm-modal .btn-close { color: #000 !important; opacity: 1; }
    .sx-tm-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-tm-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-tm-modal form {
        display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;
    }
</style>

<div class="sx-tm-page">
    <div class="sx-tm-toolbar">
        <div class="sx-tm-toolbar-row">
            <div>
                <h2 class="section-title">Task Management</h2>
                <p class="section-hint">Review and approve tasks assigned by teachers.</p>
            </div>
        </div>
    </div>

    <div class="sx-tm-panel">
        <div class="sx-tm-panel-head">
            <strong><i class="bi bi-funnel"></i> Filters</strong>
        </div>
        <div class="sx-tm-panel-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="filter_teacher"><strong>Teacher</strong></label>
                    <select class="form-control" id="filter_teacher">
                        <option value="">All Teachers</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">
                                {{ $teacher->first_name }} {{ $teacher->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filter_date"><strong>Date</strong></label>
                    <input type="date" class="form-control" id="filter_date">
                </div>
                <div class="col-md-4">
                    <label for="filter_status"><strong>Status</strong></label>
                    <select class="form-control" id="filter_status">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>
            <div class="sx-tm-btns mt-3">
                <button type="button" class="btn btn-primary-custom" onclick="loadTasks()">
                    <i class="bi bi-search"></i> Apply Filters
                </button>
                <button type="button" class="btn btn-secondary" onclick="resetFilters()">
                    <i class="bi bi-x-circle"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs" id="taskTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="teacher-tasks-tab" data-toggle="tab" data-bs-toggle="tab" href="#teacher-tasks" data-bs-target="#teacher-tasks" role="tab" aria-controls="teacher-tasks" aria-selected="true">
                <i class="bi bi-person-check"></i> Teacher Tasks
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="other-staff-tab" data-toggle="tab" data-bs-toggle="tab" href="#other-staff" data-bs-target="#other-staff" role="tab" aria-controls="other-staff" aria-selected="false">
                <i class="bi bi-people"></i> Other Staff
            </a>
        </li>
    </ul>

    <div class="tab-content mt-3" id="taskTabsContent">
        <div class="tab-pane fade show active" id="teacher-tasks" role="tabpanel" aria-labelledby="teacher-tasks-tab">
            <div class="sx-tm-panel">
                <div class="sx-tm-panel-head">
                    <strong><i class="bi bi-list-task"></i> Teacher tasks</strong>
                </div>
                <div class="sx-tm-panel-body">
                    <div id="teacherTasksContainer">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary-custom" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="other-staff" role="tabpanel" aria-labelledby="other-staff-tab">
            <div class="sx-tm-panel">
                <div class="sx-tm-panel-body">
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Other Staff tasks will be displayed here in future updates.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-tm-modal" id="taskActionModal" tabindex="-1" role="dialog" aria-labelledby="taskActionModalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Task Management</div>
                    <h5 class="modal-title" id="taskActionModalTitle">
                        <i class="bi bi-check-circle"></i> Approve Task
                    </h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="taskActionForm">
                <div class="modal-body">
                    <input type="hidden" id="task_action_id" name="taskID">
                    <input type="hidden" id="task_action_type" name="actionType">
                    <div class="form-group mb-0">
                        <label for="admin_comment" id="comment_label"><strong>Comment</strong></label>
                        <textarea class="form-control" id="admin_comment" name="admin_comment" rows="4" placeholder=""></textarea>
                        <small class="form-text" id="comment_help" style="color:#000;font-weight:600;"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="taskActionSubmitBtn">
                        <i class="bi bi-check-circle"></i> Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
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
<script>
function loadTasks() {
    const teacherID = $('#filter_teacher').val();
    const date = $('#filter_date').val();
    const status = $('#filter_status').val();

    $('#teacherTasksContainer').html('<div class="text-center py-4"><div class="spinner-border text-primary-custom" role="status"><span class="visually-hidden">Loading...</span></div></div>');

    $.ajax({
        url: '/admin/get-teacher-tasks',
        method: 'GET',
        data: {
            teacherID: teacherID,
            date: date,
            status: status
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                displayTasks(response.tasks);
            } else {
                $('#teacherTasksContainer').html('<div class="alert alert-danger">' + response.error + '</div>');
            }
        },
        error: function() {
            $('#teacherTasksContainer').html('<div class="alert alert-danger">Failed to load tasks</div>');
        }
    });
}

function displayTasks(tasks) {
    if (tasks.length === 0) {
        $('#teacherTasksContainer').html('<div class="alert alert-info text-center mb-0"><i class="bi bi-info-circle"></i> No tasks found</div>');
        return;
    }

    let html = '<div class="table-responsive">';
    html += '<table class="table table-bordered table-hover" id="tasksTable">';
    html += '<thead>';
    html += '<tr>';
    html += '<th>Teacher</th>';
    html += '<th>Class-Subclass</th>';
    html += '<th>Subject</th>';
    html += '<th>Topic</th>';
    html += '<th>Subtopic</th>';
    html += '<th>Time</th>';
    html += '<th>Date</th>';
    html += '<th>Day</th>';
    html += '<th>Actions</th>';
    html += '</tr>';
    html += '</thead>';
    html += '<tbody>';

    tasks.forEach(function(task) {
        let statusClass = 'sx-tm-badge-pending';
        if (task.status === 'approved') statusClass = 'sx-tm-badge-approved';
        else if (task.status === 'rejected') statusClass = 'sx-tm-badge-rejected';

        html += '<tr>';
        html += '<td>' + task.teacher_name + '</td>';
        html += '<td>' + task.class_name + '</td>';
        html += '<td>' + task.subject_name + '</td>';
        html += '<td>' + (task.topic || 'N/A') + '</td>';
        html += '<td>' + (task.subtopic || 'N/A') + '</td>';
        html += '<td>' + task.time_display + '</td>';
        html += '<td>' + task.task_date_display + '</td>';
        html += '<td>' + task.day + '</td>';
        html += '<td>';

        if (task.status === 'pending') {
            html += '<button type="button" class="btn btn-primary-custom btn-sm me-1" onclick="approveTask(' + task.session_taskID + ')" title="Approve">';
            html += '<i class="bi bi-check-circle"></i>';
            html += '</button>';
            html += '<button type="button" class="btn btn-secondary btn-sm" onclick="rejectTask(' + task.session_taskID + ')" title="Reject">';
            html += '<i class="bi bi-x-circle"></i>';
            html += '</button>';
        } else {
            html += '<span class="badge ' + statusClass + '">' + String(task.status || '').toUpperCase() + '</span>';
        }

        html += '</td>';
        html += '</tr>';
    });

    html += '</tbody>';
    html += '</table>';
    html += '</div>';

    $('#teacherTasksContainer').html(html);

    if ($.fn.DataTable) {
        if ($.fn.DataTable.isDataTable('#tasksTable')) {
            $('#tasksTable').DataTable().destroy();
        }
        $('#tasksTable').DataTable({
            "pageLength": 25,
            "order": [[6, "desc"]],
            "language": {
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "No entries found",
                "infoFiltered": "(filtered from _MAX_ total entries)"
            }
        });
    }
}

function approveTask(taskID) {
    if ($('#taskActionModal').hasClass('show')) {
        return;
    }

    function executeWhenReady() {
        if (typeof jQuery === 'undefined' || typeof $ === 'undefined' || typeof $.fn.modal === 'undefined') {
            setTimeout(executeWhenReady, 50);
            return;
        }

        $('#task_action_id').val(taskID);
        $('#task_action_type').val('approve');
        $('#taskActionModalTitle').html('<i class="bi bi-check-circle"></i> Approve Task');
        $('#taskActionSubmitBtn').html('<i class="bi bi-check-circle"></i> Approve Task');
        $('#comment_label').html('<strong>Comment</strong>');
        $('#comment_help').html('');
        $('#admin_comment').attr('required', false);
        $('#admin_comment').attr('placeholder', 'Add an optional comment...');
        $('#admin_comment').val('');
        $('#taskActionSubmitBtn').prop('disabled', false).removeAttr('disabled');
        $('#taskActionModal').modal({
            backdrop: true,
            keyboard: true,
            show: true
        });
    }
    executeWhenReady();
}

function rejectTask(taskID) {
    if ($('#taskActionModal').hasClass('show')) {
        return;
    }

    function executeWhenReady() {
        if (typeof jQuery === 'undefined' || typeof $ === 'undefined' || typeof $.fn.modal === 'undefined') {
            setTimeout(executeWhenReady, 50);
            return;
        }

        $('#task_action_id').val(taskID);
        $('#task_action_type').val('reject');
        $('#taskActionModalTitle').html('<i class="bi bi-x-circle"></i> Reject Task');
        $('#taskActionSubmitBtn').html('<i class="bi bi-x-circle"></i> Reject Task');
        $('#comment_label').html('<strong>Reason <span class="text-danger">*</span></strong>');
        $('#comment_help').html('Reason is required for rejection');
        $('#admin_comment').attr('required', true);
        $('#admin_comment').attr('placeholder', 'Enter reason for rejection...');
        $('#admin_comment').val('');
        $('#taskActionSubmitBtn').prop('disabled', false).removeAttr('disabled');
        $('#taskActionModal').modal({
            backdrop: true,
            keyboard: true,
            show: true
        });
    }
    executeWhenReady();
}

function resetFilters() {
    $('#filter_teacher').val('');
    $('#filter_date').val('');
    $('#filter_status').val('');
    loadTasks();
}

$('#taskActionForm').on('submit', function(e) {
    e.preventDefault();
    e.stopPropagation();

    const submitBtn = $('#taskActionSubmitBtn');
    const originalText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Processing...');

    const taskID = $('#task_action_id').val();
    const actionType = $('#task_action_type').val();
    const comment = $('#admin_comment').val().trim();

    if (actionType === 'reject' && !comment) {
        submitBtn.prop('disabled', false).html(originalText);
        Swal.fire({
            title: 'Error!',
            text: 'Reason is required for rejection',
            icon: 'error',
            confirmButtonColor: '#940000'
        });
        return;
    }

    const url = actionType === 'approve'
        ? '/approve-task/' + taskID
        : '/reject-task/' + taskID;

    $.ajax({
        url: url,
        method: 'POST',
        data: {
            admin_comment: comment || null
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonColor: '#940000'
                }).then(() => {
                    $('#taskActionModal').modal('hide');
                    submitBtn.prop('disabled', false).html(originalText);
                    loadTasks();
                });
            } else {
                submitBtn.prop('disabled', false).html(originalText);
                Swal.fire({
                    title: 'Error!',
                    text: response.error || 'Failed to process task',
                    icon: 'error',
                    confirmButtonColor: '#940000'
                });
            }
        },
        error: function(xhr) {
            submitBtn.prop('disabled', false).html(originalText);
            const error = (xhr.responseJSON && xhr.responseJSON.error) || 'Failed to process task';
            Swal.fire({
                title: 'Error!',
                text: error,
                icon: 'error',
                confirmButtonColor: '#940000'
            });
        }
    });
});

$('#taskActionModal').on('shown.bs.modal', function() {
    $('#taskActionSubmitBtn').prop('disabled', false).removeAttr('disabled');
});

$('#taskActionModal').on('hidden.bs.modal', function() {
    $('#taskActionSubmitBtn').prop('disabled', false).removeAttr('disabled');
    $('#admin_comment').val('');
});

$(document).ready(function() {
    loadTasks();
});
</script>
@endpush
