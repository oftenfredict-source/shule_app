@extends('layouts.admin_corp')
@section('title', 'School Goals - ShuleXpert')
@section('page_title', 'School Goals')
@section('page_breadcrumb', 'Goals')

@push('styles')
<style>
    .sx-goal-page,
    .sx-goal-page .btn,
    .sx-goal-page .form-control,
    .sx-goal-page .form-select,
    .sx-goal-page .table,
    .sx-goal-modal,
    .sx-goal-modal .btn,
    .sx-goal-modal .form-control,
    .sx-goal-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-goal-page .fa,
    .sx-goal-modal .fa { font-family: FontAwesome !important; }
    .sx-goal-page,
    .sx-goal-page label,
    .sx-goal-page p,
    .sx-goal-page small,
    .sx-goal-page .text-muted,
    .sx-goal-page strong,
    .sx-goal-page h2,
    .sx-goal-page td,
    .sx-goal-page th,
    .sx-goal-modal,
    .sx-goal-modal label,
    .sx-goal-modal p,
    .sx-goal-modal small,
    .sx-goal-modal .text-muted { color: #000; }
    .sx-goal-page .btn,
    .sx-goal-page .form-control,
    .sx-goal-page .form-select,
    .sx-goal-page .badge,
    .sx-goal-modal .btn,
    .sx-goal-modal .form-control,
    .sx-goal-modal .form-select,
    .sx-goal-modal .modal-content { border-radius: 0 !important; }

    .sx-goal-toolbar,
    .sx-goal-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-goal-toolbar { padding: 1rem 1.15rem; }
    .sx-goal-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-goal-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-goal-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-goal-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-goal-panel-body { padding: 0; }

    .sx-goal-page .btn-primary-custom,
    .sx-goal-page .btn-primary,
    .sx-goal-modal .btn-primary-custom,
    .sx-goal-modal .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-goal-page .btn-outline-secondary,
    .sx-goal-page .btn-outline-primary,
    .sx-goal-modal .btn-secondary,
    .sx-goal-modal .btn-light {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-goal-page .btn-outline-maroon {
        background: #fff !important;
        border: 1px solid #940000 !important;
        color: #940000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-goal-page .sx-goal-action {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #940000 !important;
        background: #fff !important;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        border-radius: 0 !important;
    }
    .sx-goal-page .sx-goal-action i,
    .sx-goal-page .sx-goal-action.is-danger i {
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
    }
    .sx-goal-page .sx-goal-action:hover,
    .sx-goal-page .sx-goal-action.is-danger:hover {
        background: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-goal-page .sx-goal-action:hover i,
    .sx-goal-page .sx-goal-action.is-danger:hover i {
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-goal-page .btn-icon {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        min-width: 34px;
    }

    .sx-goal-page .table thead th {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #000 !important;
        background: #faf6f6 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        white-space: nowrap;
        padding: 0.85rem 1rem;
    }
    .sx-goal-page .table td {
        vertical-align: middle;
        border-color: #f3eaea;
        padding: 0.85rem 1rem;
        color: #000;
    }
    .sx-goal-pct {
        display: inline-block;
        border: 1px solid #940000;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        background: rgba(148,0,0,0.05);
        font-weight: 800;
        font-size: 0.8rem;
        padding: 0.2rem 0.5rem;
        border-radius: 0;
    }
    .sx-goal-progress {
        height: 6px;
        border-radius: 0;
        background: #f0f0f0;
        overflow: hidden;
    }
    .sx-goal-progress > span {
        display: block;
        height: 100%;
        background: #940000;
    }
    .sx-goal-progress-label {
        font-size: 0.78rem;
        font-weight: 800;
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
        margin-bottom: 0.25rem;
    }
    .sx-goal-actions { display: flex; flex-wrap: wrap; gap: 0.35rem; justify-content: flex-end; }

    @media (min-width: 768px) {
        .sx-goal-mobile { display: none; }
        .sx-goal-desktop { display: block; }
    }
    @media (max-width: 767.98px) {
        .sx-goal-desktop { display: none; }
        .sx-goal-mobile { display: block; padding: 0.85rem; }
    }
    .sx-goal-card {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-left: 4px solid #940000;
        margin-bottom: 0.75rem;
        padding: 0.95rem 1rem;
    }
    .sx-goal-card h6 {
        font-weight: 800;
        margin: 0;
        color: #000;
        word-break: break-word;
    }
    .swal2-container { z-index: 30000 !important; }

    .sx-goal-modal { z-index: 1080 !important; overflow: visible !important; }
    .sx-goal-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-goal-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-goal-modal .modal-content > form {
        display: flex !important; flex-direction: column; flex: 1 1 auto;
        min-height: 0; overflow: hidden; margin: 0;
    }
    .sx-goal-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
        gap: 0.75rem;
    }
    .sx-goal-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-goal-modal .modal-title {
        background: transparent !important; color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-goal-modal .modal-header .close,
    .sx-goal-modal .btn-close {
        color: #000 !important; opacity: 1; margin-left: auto;
    }
    .sx-goal-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        max-height: calc(100vh - 11rem); background: #fcfcfc !important;
        color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-goal-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
        align-items: center;
    }
    .sx-goal-modal label {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.04em;
        text-transform: uppercase; margin-bottom: 0.35rem; display: block; color: #000;
    }
    .sx-goal-modal .form-control,
    .sx-goal-modal .form-select {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
        border-radius: 0 !important;
    }
    .sx-goal-budget {
        border: 1px solid #f0e4e4;
        background: #faf6f6;
        padding: 0.35rem 0.7rem;
        font-size: 0.8rem;
        font-weight: 800;
        color: #000;
        white-space: nowrap;
    }
    .sx-goal-task-row {
        border: 1px solid #f0e4e4;
        background: #fff;
        padding: 0.95rem;
        margin-bottom: 0.85rem;
    }
    .sx-goal-modal .list-group-item {
        border-radius: 0 !important;
        border-color: #f0e4e4;
        color: #000;
    }
    .sx-goal-modal .uppercase { text-transform: uppercase; letter-spacing: 0.04em; }
</style>
@endpush

@section('content')
<div class="sx-goal-page">
    <div class="sx-goal-toolbar">
        <div class="sx-goal-toolbar-row">
            <div>
                <h2 class="section-title">School Goals</h2>
                <p class="section-hint">Track objectives, assign tasks, and monitor progress.</p>
            </div>
            <div class="sx-goal-btns">
                <a href="{{ route('admin.goals.create') }}" class="btn btn-primary-custom btn-sm">
                    <i class="fa fa-plus-circle"></i> New Goal
                </a>
            </div>
        </div>
    </div>

    <div class="sx-goal-panel">
        <div class="sx-goal-panel-body">
            <div class="sx-goal-desktop">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Goal Name</th>
                                <th>Target</th>
                                <th>Deadline</th>
                                <th style="width:180px;">Progress</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($goals as $goal)
                                @php
                                    $prog = (float) $goal->progress;
                                    $progLabel = $prog == (int) $prog
                                        ? number_format($prog, 0)
                                        : rtrim(rtrim(number_format($prog, 2, '.', ''), '0'), '.');
                                @endphp
                                <tr>
                                    <td class="fw-bold">{{ $goal->goal_name }}</td>
                                    <td><span class="sx-goal-pct">{{ $goal->target_percentage }}%</span></td>
                                    <td class="small">{{ \Carbon\Carbon::parse($goal->deadline)->format('d M, Y') }}</td>
                                    <td>
                                        <div class="sx-goal-progress-label">{{ $progLabel }}%</div>
                                        <div class="sx-goal-progress"><span style="width: {{ min(100, $prog) }}%;"></span></div>
                                    </td>
                                    <td class="text-end">
                                        <div class="sx-goal-actions">
                                            <button type="button" class="btn btn-sm btn-outline-maroon btn-assign-task" data-id="{{ $goal->id }}" data-name="{{ $goal->goal_name }}">
                                                <i class="fa fa-tasks"></i> Assign
                                            </button>
                                            <a href="{{ route('admin.goals.show', $goal->id) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm sx-goal-action btn-edit-goal" data-id="{{ $goal->id }}" title="Edit">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm sx-goal-action is-danger btn-delete-goal" data-id="{{ $goal->id }}" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-5 text-muted">No goals found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="sx-goal-mobile">
                @forelse($goals as $goal)
                    @php $prog = (float) $goal->progress; @endphp
                    <div class="sx-goal-card">
                        <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
                            <h6>{{ $goal->goal_name }}</h6>
                            <span class="sx-goal-pct">{{ $goal->target_percentage }}%</span>
                        </div>
                        <div class="small mb-2"><i class="fa fa-calendar-o me-1"></i> Ends: {{ \Carbon\Carbon::parse($goal->deadline)->format('d M, Y') }}</div>
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Current Progress</span>
                            <span class="sx-goal-progress-label mb-0">{{ number_format($prog, 2) }}%</span>
                        </div>
                        <div class="sx-goal-progress mb-3"><span style="width: {{ min(100, $prog) }}%;"></span></div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-primary-custom btn-assign-task flex-grow-1" data-id="{{ $goal->id }}" data-name="{{ $goal->goal_name }}">
                                <i class="fa fa-plus-circle"></i> Assign
                            </button>
                            <a href="{{ route('admin.goals.show', $goal->id) }}" class="btn btn-sm btn-outline-maroon flex-grow-1">
                                <i class="fa fa-line-chart"></i> Detail
                            </a>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon" type="button" data-toggle="dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item small btn-edit-goal" href="javascript:void(0)" data-id="{{ $goal->id }}"><i class="fa fa-pencil me-2"></i> Edit</a></li>
                                    <li><a class="dropdown-item small btn-delete-goal" href="javascript:void(0)" data-id="{{ $goal->id }}" style="color:#940000;"><i class="fa fa-trash me-2"></i> Delete</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">No goals planned.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Assign Tasks Modal --}}
<div class="modal fade sx-goal-modal" id="assignTaskModal" tabindex="-1" role="dialog" aria-labelledby="assignTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="flex-grow-1">
                    <div class="sx-reg-kicker">Goals</div>
                    <h5 class="modal-title" id="assignTaskModalLabel">Assign Tasks: <span id="modal_goal_name"></span></h5>
                </div>
                <div id="goal_budget_display" class="sx-goal-budget me-2">
                    Budget: <span id="budget_goal_weight">0</span>% |
                    Left: <span id="budget_remaining">0</span>%
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignTaskForm">
                @csrf
                <input type="hidden" name="goal_id" id="modal_goal_id">
                <div class="modal-body">
                    <div id="existing_tasks_section" class="mb-4" style="display:none;">
                        <h6 class="fw-bold mb-2 text-muted small uppercase">Current Delegations</h6>
                        <div id="existing_tasks_list" class="list-group list-group-flush border bg-white"></div>
                    </div>

                    <h6 class="fw-bold mb-3 small uppercase" style="color:#940000;">Add New Tasks</h6>
                    <div id="tasks_container"></div>
                    <button type="button" id="add_task_row" class="btn btn-outline-secondary btn-sm mt-2">
                        <i class="fa fa-plus-circle"></i> Add Task Row
                    </button>
                </div>
                <div class="modal-footer justify-content-between">
                    <div id="assign_progress_container" class="flex-grow-1 me-3" style="display:none;">
                        <div class="progress" style="height:18px;border-radius:0;">
                            <div id="assign_progress_bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width:0%;background:#940000;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                        </div>
                        <small class="text-muted" id="assign_status_text">Creating tasks...</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="btn_save_tasks" class="btn btn-primary-custom">
                            <i class="fa fa-save"></i> Save All Tasks
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Goal Modal --}}
<div class="modal fade sx-goal-modal" id="editGoalModal" tabindex="-1" role="dialog" aria-labelledby="editGoalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Goals</div>
                    <h5 class="modal-title" id="editGoalModalLabel"><i class="fa fa-pencil"></i> Edit School Goal</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editGoalForm">
                @csrf
                <input type="hidden" name="id" id="edit_goal_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_goal_name">Goal Name</label>
                        <input type="text" name="goal_name" id="edit_goal_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_target_percentage">Target Weight (%)</label>
                        <input type="number" name="target_percentage" id="edit_target_percentage" class="form-control" required min="1" max="100">
                    </div>
                    <div class="mb-3">
                        <label for="edit_deadline">Deadline</label>
                        <input type="date" name="deadline" id="edit_deadline" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Update Goal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
    var $ = jQuery;
    if (!($.fn.modal && $.fn.modal._sxShim)) {
        $.fn.modal = function (action) {
            return this.each(function () {
                var el = this;
                var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
                if (action === 'show') instance.show();
                else if (action === 'hide') instance.hide();
                else if (action === 'toggle') instance.toggle();
            });
        };
        $.fn.modal._sxShim = true;
    }

    $(document).ready(function () {
        var taskRowCount = 0;
        var global_goal_weight = 0;
        var global_assigned_weight = 0;

        $('.btn-edit-goal').click(function () {
            var id = $(this).data('id');
            $.get('{{ url("goals/edit") }}/' + id, function (goal) {
                $('#edit_goal_id').val(goal.id);
                $('#edit_goal_name').val(goal.goal_name);
                $('#edit_target_percentage').val(goal.target_percentage);
                $('#edit_deadline').val(goal.deadline);
                $('#editGoalModal').modal('show');
            });
        });

        $('#editGoalForm').submit(function (e) {
            e.preventDefault();
            var id = $('#edit_goal_id').val();
            $.post('{{ url("goals/update") }}/' + id, $(this).serialize(), function (response) {
                if (response.success) {
                    Swal.fire('Success', response.message, 'success').then(function () { location.reload(); });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            });
        });

        $('.btn-delete-goal').click(function () {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This will delete the goal and ALL associated tasks!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: 'Yes, delete it!'
            }).then(function (result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ url("goals/delete") }}/' + id,
                        type: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire('Deleted!', response.message, 'success').then(function () { location.reload(); });
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        }
                    });
                }
            });
        });

        function updateBudgetDisplay() {
            var currentModalWeight = 0;
            $('.task-weight-input').each(function () {
                currentModalWeight += parseFloat($(this).val()) || 0;
            });
            var totalUsed = global_assigned_weight + currentModalWeight;
            var remaining = global_goal_weight - totalUsed;
            $('#budget_goal_weight').text(global_goal_weight);
            $('#budget_remaining').text(remaining.toFixed(1));
            if (remaining < 0) {
                $('#budget_remaining').addClass('text-danger').removeClass('text-success').css('text-decoration', 'underline');
                $('#btn_save_tasks').prop('disabled', true).addClass('bg-secondary');
            } else {
                $('#budget_remaining').addClass('text-success').removeClass('text-danger').css('text-decoration', 'none');
                $('#btn_save_tasks').prop('disabled', false).removeClass('bg-secondary');
            }
        }

        function updateRemoveButtons() {
            $('.remove-task-row').prop('disabled', $('.task-row').length <= 1);
        }

        function addTaskRow() {
            var row =
                '<div class="task-row sx-goal-task-row">' +
                    '<div class="row g-2">' +
                        '<div class="col-md-3 mb-2">' +
                            '<label>Task Name</label>' +
                            '<input type="text" name="tasks[' + taskRowCount + '][task_name]" class="form-control" required placeholder="Task name">' +
                        '</div>' +
                        '<div class="col-md-3 mb-2">' +
                            '<label>Assign To Type</label>' +
                            '<select name="tasks[' + taskRowCount + '][assigned_to_type]" class="form-select assigned_to_type" required>' +
                                '<option value="">Select Type</option>' +
                                '<option value="Department">Department</option>' +
                                '<option value="Teacher">Teacher</option>' +
                                '<option value="Staff">Staff</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-3 mb-2">' +
                            '<label>Target Entity</label>' +
                            '<select name="tasks[' + taskRowCount + '][assigned_to_id]" class="form-select assigned_to_id" required disabled>' +
                                '<option value="">Select Target</option>' +
                            '</select>' +
                        '</div>' +
                        '<div class="col-md-2 mb-2">' +
                            '<label>Weight (%)</label>' +
                            '<input type="number" name="tasks[' + taskRowCount + '][weight]" class="form-control task-weight-input" required min="1" max="100">' +
                        '</div>' +
                        '<div class="col-md-1 d-flex align-items-end mb-2">' +
                            '<button type="button" class="btn btn-sm btn-icon text-danger remove-task-row"><i class="fa fa-times"></i></button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="mb-0 mt-1">' +
                        '<label>Description</label>' +
                        '<textarea name="tasks[' + taskRowCount + '][description]" class="form-control" rows="1" placeholder="Optional description"></textarea>' +
                    '</div>' +
                '</div>';
            $('#tasks_container').append(row);
            taskRowCount++;
            updateRemoveButtons();
            updateBudgetDisplay();
        }

        $('.btn-assign-task').click(function () {
            var id = $(this).data('id');
            $('#modal_goal_id').val(id);
            $('#modal_goal_name').text($(this).data('name'));

            $.get('{{ url("goals/tasks") }}/' + id, function (response) {
                global_goal_weight = parseFloat(response.goal.target_percentage);
                global_assigned_weight = parseFloat(response.total_assigned_weight);

                var $existingList = $('#existing_tasks_list').empty();
                if (response.tasks && response.tasks.length > 0) {
                    $('#existing_tasks_section').show();
                    response.tasks.forEach(function (task) {
                        $existingList.append(
                            '<div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 small">' +
                                '<span><i class="fa fa-tasks text-muted me-2"></i><strong>' + task.task_name + '</strong> &rarr; ' + task.assigned_name + ' (' + task.assigned_to_type + ')</span>' +
                                '<span class="sx-goal-pct">' + task.weight + '%</span>' +
                            '</div>'
                        );
                    });
                } else {
                    $('#existing_tasks_section').hide();
                }

                updateBudgetDisplay();
                $('#tasks_container').empty();
                taskRowCount = 0;

                if (global_assigned_weight >= global_goal_weight) {
                    $('#tasks_container').append(
                        '<div class="alert alert-warning border-0 text-center py-4" style="border-radius:0;color:#000;">' +
                            '<i class="fa fa-info-circle fa-2x mb-2"></i><br><b>Budget Depleted!</b><br>' +
                            'This goal is already fully assigned. You cannot add more tasks unless you delete existing ones.' +
                        '</div>'
                    );
                    $('#add_task_row').hide();
                    $('#btn_save_tasks').hide();
                } else {
                    $('#add_task_row').show();
                    $('#btn_save_tasks').show();
                    addTaskRow();
                }
            });

            $('#assignTaskModal').modal('show');
        });

        $('#add_task_row').click(function () {
            var currentModalWeight = 0;
            $('.task-weight-input').each(function () {
                currentModalWeight += parseFloat($(this).val()) || 0;
            });
            if ((global_assigned_weight + currentModalWeight) >= global_goal_weight) {
                Swal.fire({
                    title: 'Budget Full',
                    text: 'Huwezi kuongeza jukumu jipya kwa sababu umeshafikia ukomo wa asilimia za dhumuni hili.',
                    icon: 'warning'
                });
                return;
            }
            addTaskRow();
        });

        $(document).on('click', '.remove-task-row', function () {
            $(this).closest('.task-row').remove();
            updateRemoveButtons();
            updateBudgetDisplay();
        });

        $(document).on('input change', '.task-weight-input', updateBudgetDisplay);

        $(document).on('change', '.assigned_to_type', function () {
            var $row = $(this).closest('.task-row');
            var type = $(this).val();
            var $targetSelect = $row.find('.assigned_to_id');
            $targetSelect.empty().append('<option value="">Loading...</option>').prop('disabled', true);
            if (!type) return;
            $.get('{{ url("goals/fetch-targets") }}/' + type, function (data) {
                $targetSelect.empty().append('<option value="">Select Target</option>');
                data.forEach(function (item) {
                    $targetSelect.append('<option value="' + item.id + '">' + item.name + '</option>');
                });
                $targetSelect.prop('disabled', false);
            });
        });

        $('#assignTaskForm').submit(function (e) {
            e.preventDefault();
            var currentModalWeight = 0;
            $('.task-weight-input').each(function () {
                currentModalWeight += parseFloat($(this).val()) || 0;
            });
            if ((global_assigned_weight + currentModalWeight) > global_goal_weight) {
                Swal.fire('Budget Exceeded', 'Total tasks weight cannot exceed goal budget of ' + global_goal_weight + '%', 'error');
                return;
            }

            var $btn = $('#btn_save_tasks');
            var $progressContainer = $('#assign_progress_container');
            var $progressBar = $('#assign_progress_bar');
            var $statusText = $('#assign_status_text');

            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
            $progressContainer.show();

            var progress = 0;
            var interval = setInterval(function () {
                if (progress < 90) {
                    progress += Math.random() * 10;
                    $progressBar.css('width', progress + '%').text(Math.round(progress) + '%');
                }
            }, 300);

            $.ajax({
                url: '{{ route("admin.goals.assignTask") }}',
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    clearInterval(interval);
                    if (response.success) {
                        $progressBar.css('width', '100%').text('100%');
                        $statusText.text('Tasks created successfully!');
                        setTimeout(function () {
                            Swal.fire('Success', response.message, 'success').then(function () { location.reload(); });
                        }, 500);
                    } else {
                        $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save All Tasks');
                        $progressContainer.hide();
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function () {
                    clearInterval(interval);
                    $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save All Tasks');
                    $progressContainer.hide();
                    Swal.fire('Error', 'Something went wrong', 'error');
                }
            });
        });
    });
})();
</script>
@endpush
