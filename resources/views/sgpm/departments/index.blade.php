@php
    $userType = $user_type ?? Session::get('user_type');
@endphp
@extends(($userType == 'Teacher') ? 'layouts.teacher_corp' : 'layouts.admin_corp')
@section('title', 'Departments Management - ShuleXpert')
@section('page_title', 'Departments Management')
@section('page_breadcrumb', 'SGPM')
@section('content')

<style>
    .sx-dept-page,
    .sx-dept-page .btn,
    .sx-dept-page .form-control,
    .sx-dept-page .form-select,
    .sx-dept-page .table,
    .sx-dept-modal,
    .sx-dept-modal .btn,
    .sx-dept-modal .form-control,
    .sx-dept-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-dept-page,
    .sx-dept-page label,
    .sx-dept-page p,
    .sx-dept-page small,
    .sx-dept-page .text-muted,
    .sx-dept-page strong,
    .sx-dept-page td,
    .sx-dept-page th {
        color: #000;
    }
    .sx-dept-page .btn,
    .sx-dept-page .form-control,
    .sx-dept-page .form-select,
    .sx-dept-page .card,
    .sx-dept-modal .btn,
    .sx-dept-modal .form-control,
    .sx-dept-modal .form-select,
    .sx-dept-modal .modal-content,
    .sx-dept-modal .badge {
        border-radius: 0 !important;
    }
    .sx-dept-toolbar,
    .sx-dept-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-dept-toolbar { padding: 1rem 1.15rem; }
    .sx-dept-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-dept-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-dept-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-dept-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-dept-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-dept-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-dept-panel .card-body { padding: 1rem 1.15rem 1.25rem; }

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
    .sx-dept-page .btn-secondary,
    .sx-dept-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-dept-page .btn-secondary:hover,
    .sx-dept-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-dept-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-dept-page .alert {
        border-radius: 0 !important; border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important; color: #000 !important;
    }
    .sx-dept-page .form-control,
    .sx-dept-page .form-select,
    .sx-dept-modal .form-control,
    .sx-dept-modal .form-select {
        min-height: 40px; border-color: #ddd; color: #000 !important;
    }
    .sx-dept-modal label,
    .sx-dept-page label {
        font-weight: 700; font-size: 0.78rem; text-transform: uppercase;
        letter-spacing: 0.04em; color: #000 !important;
    }
    .swal2-container { z-index: 30000 !important; }
    .select2-container--open { z-index: 20060 !important; }
    .select2-dropdown { z-index: 20061 !important; }

    .sx-dept-modal { z-index: 1080 !important; }
    .sx-dept-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-dept-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-dept-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-dept-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-dept-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-dept-modal .modal-title i { color: #940000 !important; }
    .sx-dept-modal .btn-close { color: #000 !important; opacity: 1; }
    .sx-dept-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-dept-modal .modal-body label,
    .sx-dept-modal .modal-body p,
    .sx-dept-modal .modal-body small,
    .sx-dept-modal .modal-body .text-muted,
    .sx-dept-modal .modal-body strong { color: #000 !important; }
    .sx-dept-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
</style>

<div class="sx-dept-page">
    <div class="sx-dept-toolbar">
        <div class="sx-dept-toolbar-row">
            <div>
                <h2 class="section-title">Departments management</h2>
                <p class="section-hint">Manage school academic and administrative departments.</p>
            </div>
            @if($userType == 'Admin')
            <div class="sx-dept-btns">
                <button type="button" class="btn btn-secondary btn-sm" data-toggle="modal" data-bs-toggle="modal" data-target="#smsHodModal" data-bs-target="#smsHodModal">
                    <i class="fas fa-envelope"></i> SMS to HODs
                </button>
                <button type="button" class="btn btn-primary-custom btn-sm" data-toggle="modal" data-bs-toggle="modal" data-target="#addDeptModal" data-bs-target="#addDeptModal">
                    <i class="fas fa-plus"></i> Add department
                </button>
            </div>
            @endif
        </div>
    </div>

    <div class="sx-dept-panel">
        <div class="sx-dept-panel-head">
            <strong><i class="fas fa-building" style="color:#940000;"></i> Departments</strong>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            @if($userType == 'Admin')
                            <th style="width: 30px;" class="text-center">
                                <input type="checkbox" id="checkAllDepts" style="cursor: pointer;">
                            </th>
                            @endif
                            <th>#</th>
                            <th>Department name</th>
                            <th>Type</th>
                            <th>Head of department</th>
                            <th>Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            <tr>
                                @if($userType == 'Admin')
                                <td class="text-center">
                                    <input type="checkbox" class="dept-checkbox"
                                           id="dept_{{ $dept->departmentID }}"
                                           value="{{ $dept->departmentID }}"
                                           style="cursor: pointer;">
                                </td>
                                @endif
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-bold">
                                    {{ $dept->department_name }}
                                    @php
                                        $curT = Session::get('teacherID');
                                        $curS = Session::get('staffID');
                                        $isDeptHOD = ($dept->head_teacherID == $curT && $curT) || ($dept->head_staffID == $curS && $curS);
                                    @endphp
                                    @if($isDeptHOD)
                                        <br><span class="badge bg-success" style="font-size: 0.7rem; border-radius:0;"><i class="fas fa-star"></i> You are HOD</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $dept->type == 'Academic' ? 'bg-info' : 'bg-secondary' }}" style="border-radius:0;">
                                        {{ $dept->type }}
                                    </span>
                                </td>
                                <td>
                                    @if($dept->type == 'Academic')
                                        {{ $dept->headTeacher->first_name ?? 'Not Assigned' }} {{ $dept->headTeacher->last_name ?? '' }}
                                    @else
                                        {{ $dept->headStaff->first_name ?? 'Not Assigned' }} {{ $dept->headStaff->last_name ?? '' }}
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary" style="border-radius:0;">{{ $dept->members->count() }} Members</span>
                                    <br>
                                    <button type="button" class="btn btn-sm btn-link p-0 view-members" data-id="{{ $dept->departmentID }}" data-name="{{ $dept->department_name }}">
                                        <i class="fas fa-eye"></i> {{ $user_type == 'Admin' ? 'Manage details' : 'View details' }}
                                    </button>
                                </td>
                                <td>
                                    @if($user_type == 'Admin')
                                    <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-bs-toggle="modal" data-target="#editDeptModal{{ $dept->departmentID }}" data-bs-target="#editDeptModal{{ $dept->departmentID }}">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <form action="{{ route('sgpm.departments.destroy', $dept->departmentID) }}" method="POST" class="d-inline ajax-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-secondary confirm-delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @else
                                    <span class="small">No actions</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $userType == 'Admin' ? 7 : 6 }}" class="text-center py-4">No departments found. Create one to get started.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($departments as $dept)
    <div class="modal fade sx-dept-modal" id="editDeptModal{{ $dept->departmentID }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <form action="{{ route('sgpm.departments.update', $dept->departmentID) }}" method="POST" class="ajax-form">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <div>
                            <div class="sx-reg-kicker">Departments</div>
                            <h5 class="modal-title"><i class="fas fa-pen"></i> Edit department</h5>
                        </div>
                        <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Department name</label>
                            <input type="text" name="department_name" class="form-control" value="{{ $dept->department_name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select edit-dept-type" required>
                                <option value="Academic" {{ $dept->type == 'Academic' ? 'selected' : '' }}>Academic</option>
                                <option value="Administrative" {{ $dept->type == 'Administrative' ? 'selected' : '' }}>Administrative</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Head of department</label>
                            <select name="head_id" class="form-select edit-head-select">
                                <option value="">-- Select Head --</option>
                                @php
                                    $currentHeadID = $dept->head_teacherID ? 't_'.$dept->head_teacherID : ($dept->head_staffID ? 's_'.$dept->head_staffID : '');
                                    $eligibleHeads = ($dept->type == 'Academic') ? $teachers->map(fn($t) => ['id' => 't_'.$t->id, 'name' => $t->first_name.' '.$t->last_name]) :
                                        $staff->map(fn($s) => ['id' => 's_'.$s->id, 'name' => $s->first_name.' '.$s->last_name.' (Staff)'])->concat(
                                        $teachers->map(fn($t) => ['id' => 't_'.$t->id, 'name' => $t->first_name.' '.$t->last_name.' (Teacher)']));
                                @endphp
                                @foreach($eligibleHeads as $head)
                                    <option value="{{ $head['id'] }}" {{ $currentHeadID == $head['id'] ? 'selected' : '' }}>{{ $head['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 edit-subjects-container" style="display: {{ $dept->type == 'Academic' ? 'block' : 'none' }};">
                            <label class="form-label">School subjects (academic only)</label>
                            <div class="subject-list d-flex flex-wrap gap-1 mb-2 p-2 border" id="edit_subjects_list_{{ $dept->departmentID }}" style="min-height: 40px; border-style: dashed !important; background-color: #fcfcfc;">
                                @php $deptSubjectIds = isset($dept->subjects) ? $dept->subjects->pluck('subjectID')->toArray() : []; @endphp
                                @foreach($schoolSubjects as $subject)
                                    @if(in_array($subject->subjectID, $deptSubjectIds))
                                        <span class="badge subject-badge px-3 py-2 text-white d-flex align-items-center gap-2 mb-1 mr-1" data-id="{{ $subject->subjectID }}" style="background: #940000; border-radius: 0; font-size: 11px; white-space: nowrap;">
                                            {{ $subject->subject_name }}
                                            <i class="fas fa-times cursor-pointer ms-2" style="cursor: pointer;" onclick="$(this).parent().remove(); window.syncSubjectDropdown('{{ $dept->departmentID }}');"></i>
                                            <input type="hidden" name="subjects[]" value="{{ $subject->subjectID }}">
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                            <div class="input-group input-group-sm">
                                <select class="form-control edit-subject-select-{{ $dept->departmentID }}">
                                    <option value="">Choose subject...</option>
                                    @foreach($schoolSubjects as $subject)
                                        <option value="{{ $subject->subjectID }}">{{ $subject->subject_name }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-primary-custom font-weight-bold" type="button" onclick="addSubjectToDept('{{ $dept->departmentID }}')">+ ADD</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom">Update department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@if($user_type == 'Admin')
<div class="modal fade sx-dept-modal" id="smsHodModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Departments</div>
                    <h5 class="modal-title"><i class="fas fa-envelope"></i> SMS to HODs</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert py-2" style="font-size: 0.85rem;">
                    <i class="fas fa-info-circle"></i> Ujumbe utatumwa kwa Marais/Wakuu wa idara zilizochaguliwa.
                    Ili kutuma kwa WOTE, usi-tick kibox chochote kwenye table.
                </div>
                <div class="mb-3">
                    <label class="form-label">Ujumbe</label>
                    <textarea id="hod_sms_message" class="form-control" rows="4" placeholder="Andika ujumbe kwa HODs..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="sendSmsHodBtn">
                    <i class="fas fa-paper-plane"></i> Send SMS to HODs
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<div class="modal fade sx-dept-modal" id="membersModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content" id="membersModalContent">
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-2x" style="color:#940000;"></i>
                <p class="mt-2 mb-0">Loading members...</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-dept-modal" id="addDeptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('sgpm.departments.store') }}" method="POST" class="ajax-form">
                @csrf
                <div class="modal-header">
                    <div>
                        <div class="sx-reg-kicker">Departments</div>
                        <h5 class="modal-title"><i class="fas fa-plus"></i> Add department</h5>
                    </div>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Department name</label>
                        <input type="text" name="department_name" class="form-control" placeholder="e.g., Mathematics, Finance" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select" id="dept_type" required>
                            <option value="Academic">Academic</option>
                            <option value="Administrative">Administrative</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Head of department</label>
                        <select name="head_id" class="form-select" id="head_select">
                            <option value="">-- Select Head --</option>
                        </select>
                    </div>
                    <div class="mb-3" id="subjects_container" style="display: block;">
                        <label class="form-label">School subjects (academic only)</label>
                        <div class="subject-list d-flex flex-wrap gap-1 mb-2 p-2 border" id="add_subjects_list" style="min-height: 40px; border-style: dashed !important; background-color: #fcfcfc;">
                        </div>
                        <div class="input-group input-group-sm">
                            <select class="form-control add-subject-select">
                                <option value="">Choose subject...</option>
                                @foreach($schoolSubjects as $subject)
                                    <option value="{{ $subject->subjectID }}">{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary-custom font-weight-bold" type="button" onclick="addSubjectToDept('add')">+ ADD</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Save department</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    var $sx = window.jQuery || window.$;
    if (!$sx) return;
    if (typeof $sx.fn.modal !== 'function') {
        $sx.fn.modal = function(action){
            return this.each(function(){
                var el = this;
                if (!(window.bootstrap && bootstrap.Modal)) return;
                var opts = {};
                if (el.getAttribute('data-backdrop') === 'static' || el.getAttribute('data-bs-backdrop') === 'static') {
                    opts.backdrop = 'static';
                    opts.keyboard = false;
                }
                var inst = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el, opts);
                if (action === 'hide' || action === 'dispose') inst.hide();
                else inst.show();
            });
        };
        $sx.fn.modal._sxBs5 = true;
    }
    document.querySelectorAll('.sx-dept-modal').forEach(function(m){
        if (m.parentElement !== document.body) document.body.appendChild(m);
    });
})();
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure jQuery is available
        if (typeof jQuery === 'undefined') {
            console.error('jQuery is not loaded!');
            return;
        }
        
        const $ = jQuery; // Alias jQuery to $ locally
        
        const teachers = @json($teachers);
        const staff = @json($staff);

        function populateHeads(type, selectElement) {
            selectElement.innerHTML = '<option value="">-- Select Head --</option>';
            if (type === 'Academic') {
                teachers.forEach(item => {
                    selectElement.innerHTML += `<option value="t_${item.id}">${item.first_name} ${item.last_name}</option>`;
                });
            } else {
                // Administrative brings both staff and teachers
                staff.forEach(item => {
                    selectElement.innerHTML += `<option value="s_${item.id}">${item.first_name} ${item.last_name} (Staff)</option>`;
                });
                teachers.forEach(item => {
                    selectElement.innerHTML += `<option value="t_${item.id}">${item.first_name} ${item.last_name} (Teacher)</option>`;
                });
            }
        }

        window.addSubjectToDept = function(mode) {
            const listId = mode === 'add' ? '#add_subjects_list' : '#edit_subjects_list_' + mode;
            const selectClass = mode === 'add' ? '.add-subject-select' : '.edit-subject-select-' + mode;
            
            const select = $(selectClass);
            const subjectId = select.val();
            if (!subjectId) return;
            const subjectName = select.find('option:selected').text();

            // Prevent duplicate
            if ($(`${listId} .subject-badge[data-id="${subjectId}"]`).length) return;

            const badge = `
                <span class="badge subject-badge px-3 py-2 text-white d-flex align-items-center gap-2 mb-1 mr-1" data-id="${subjectId}" style="background: #940000; border-radius: 0; font-size: 11px; white-space: nowrap;">
                    ${subjectName}
                    <i class="fas fa-times cursor-pointer ms-2" style="cursor: pointer;" onclick="$(this).parent().remove(); window.syncSubjectDropdown('${mode}');"></i>
                    <input type="hidden" name="subjects[]" value="${subjectId}">
                </span>`;
            $(listId).append(badge);
            select.val('');
            window.syncSubjectDropdown(mode);
        }

        window.syncSubjectDropdown = function(mode) {
            const listId = mode === 'add' ? '#add_subjects_list' : '#edit_subjects_list_' + mode;
            const selectClass = mode === 'add' ? '.add-subject-select' : '.edit-subject-select-' + mode;
            const select = $(selectClass);
            
            // Get selected subject IDs in this list
            const selectedIds = [];
            $(listId).find('.subject-badge').each(function() {
                selectedIds.push($(this).data('id').toString());
            });
            
            select.find('option').each(function() {
                const opt = $(this);
                const val = opt.val();
                if (!val) return;
                
                let labelText = opt.text().replace(' (Added)', '');
                
                if (selectedIds.includes(val)) {
                    opt.text(labelText + ' (Added)');
                    opt.css({ 'color': '#999', 'font-style': 'italic' });
                    opt.prop('disabled', true);
                } else {
                    opt.text(labelText);
                    opt.css({ 'color': '#000', 'font-style': 'normal' });
                    opt.prop('disabled', false);
                }
            });
        };
        
        // Initial sync for all edit modals
        $('.subject-list[id^="edit_subjects_list_"]').each(function() {
            const idParts = $(this).attr('id').split('_');
            const deptId = idParts[idParts.length - 1];
            window.syncSubjectDropdown(deptId);
        });

        // Add Dept Modal Listener
        const deptTypeSelect = document.getElementById('dept_type');
        const headSelect = document.getElementById('head_select');
        const subjectsContainer = document.getElementById('subjects_container');
        if(deptTypeSelect) {
            deptTypeSelect.addEventListener('change', function() {
                populateHeads(this.value, headSelect);
                if(this.value === 'Academic') {
                    subjectsContainer.style.display = 'block';
                } else {
                    subjectsContainer.style.display = 'none';
                }
            });
            // Initial trigger
            populateHeads(deptTypeSelect.value, headSelect);
            if(deptTypeSelect.value === 'Academic') {
                subjectsContainer.style.display = 'block';
            } else {
                subjectsContainer.style.display = 'none';
            }
        }

        // Edit Modal Listeners (Dynamic)
        $(document).on('change', '.edit-dept-type', function() {
            const $modal = $(this).closest('.modal');
            const $headSelect = $modal.find('.edit-head-select');
            const $subjectsContainer = $modal.find('.edit-subjects-container');
            populateHeads(this.value, $headSelect[0]);
            
            if(this.value === 'Academic') {
                $subjectsContainer.show();
            } else {
                $subjectsContainer.hide();
            }
        });

        // Fix for the backdrop issue: ensure modals are not nested
        $(document).on('show.bs.modal', '.modal', function() {
            $(this).appendTo('body');
        });

        // Members Management AJAX
        $(document).on('click', '.view-members', function() {
            const deptId = $(this).data('id');
            $('#membersModal').modal('show');
            loadMembers(deptId);
        });

        function loadMembers(deptId) {
            $('#membersModalContent').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x text-primary"></i><br><p class="mt-2">Loading members...</p></div>');
            $.get(`/sgpm/departments/${deptId}/members`, function(response) {
                if (response.success) {
                    $('#membersModalContent').html(response.html);
                }
            }).fail(function() {
                $('#membersModalContent').html('<div class="alert alert-danger mx-3">Failed to load members.</div>');
            });
        }

        // AJAX handle add member
        $(document).on('submit', '#addMemberForm', function(e) {
            e.preventDefault();
            const activeDeptId = window.currentDeptId;
            const $form = $(this);
            const $btn = $form.find('button[type="submit"]');
            
            // Collect all selected member IDs
            const selectedMembers = [];
            $('.member-select').each(function() {
                if ($(this).val()) selectedMembers.push($(this).val());
            });

            if (selectedMembers.length === 0) return;

            // Show loading state
            const originalBtnHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Assigning...');

            $.post(`/sgpm/departments/${activeDeptId}/members`, {
                _token: '{{ csrf_token() }}',
                members: selectedMembers
            }, function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success', 
                        title: 'Assigned!', 
                        text: response.message, 
                        timer: 1500, 
                        showConfirmButton: false
                    });
                    loadMembers(activeDeptId);
                } else {
                    Swal.fire('Error', response.message || 'Something went wrong', 'error');
                    $btn.prop('disabled', false).html(originalBtnHtml);
                }
            }).fail(function() {
                Swal.fire('Error', 'Server error occurred', 'error');
                $btn.prop('disabled', false).html(originalBtnHtml);
            });
        });

        $(document).on('click', '.remove-member', function() {
            const memberId = $(this).data('id');
            const activeDeptId = window.currentDeptId;
            
            Swal.fire({
                title: 'Remove member?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, remove'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/sgpm/departments/members/${memberId}`,
                        type: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                loadMembers(activeDeptId);
                            }
                        }
                    });
                }
            });
        });

        $(document).on('click', '.remove-subject', function() {
            const subjectId = $(this).data('id');
            const deptId = $(this).data('dept-id');
            
            Swal.fire({
                title: 'Remove subject from department?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, remove'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/sgpm/departments/${deptId}/subjects/${subjectId}`,
                        type: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success', 
                                    title: 'Removed!', 
                                    text: response.message, 
                                    timer: 1500, 
                                    showConfirmButton: false
                                });
                                loadMembers(deptId);
                                setTimeout(() => window.location.reload(), 1500); // Reload to reflect changes in index UI
                            }
                        }
                    });
                }
            });
        });

        $(document).on('click', '.view-members', function() {
            window.currentDeptId = $(this).data('id');
        });

        // Group SMS Handler
        $(document).on('click', '#sendSmsBtn', function(e) {
            e.preventDefault();
            const activeDeptId = window.currentDeptId;
            const $btn = $(this);
            const message = $('#sms_message').val();
            
            // Collect checked member IDs
            const selectedMemberIds = [];
            $('.member-checkbox:checked').each(function() {
                selectedMemberIds.push($(this).val());
            });

            if (selectedMemberIds.length === 0) {
                Swal.fire('Selection Required', 'Please select at least one member to send SMS.', 'warning');
                return;
            }

            if (!message) {
                Swal.fire('Required', 'Please enter a message.', 'warning');
                return;
            }

            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');

            const url = "{{ route('sgpm.departments.members.sms', ':id') }}".replace(':id', activeDeptId);
            
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    message: message,
                    member_ids: selectedMemberIds
                },
                timeout: 60000, // 60 seconds timeout
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Sent!', response.message, 'success');
                        $('#sms_message').val('');
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                    $btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Send SMS');
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server error occurred';
                    Swal.fire('Error', msg, 'error');
                    $btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Send SMS');
                }
            });
        });

        // Admin SMS to HODs Handler
        $(document).on('change', '#checkAllDepts', function() {
            $('.dept-checkbox').prop('checked', $(this).prop('checked'));
        });

        $(document).on('click', '#sendSmsHodBtn', function() {
            const message = $('#hod_sms_message').val();
            if (!message) {
                Swal.fire('Required', 'Tafadhali andika ujumbe kwanza.', 'warning');
                return;
            }

            const selectedDepts = [];
            $('.dept-checkbox:checked').each(function() {
                selectedDepts.push($(this).val());
            });

            const $btn = $(this);
            const originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');

            $.ajax({
                url: `{{ route('sgpm.departments.hods.sms') }}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    message: message,
                    department_ids: selectedDepts.length > 0 ? selectedDepts : null
                },
                timeout: 60000,
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Sent!', response.message, 'success');
                        $('#smsHodModal').modal('hide');
                        $('#hod_sms_message').val('');
                        $('.dept-checkbox, #checkAllDepts').prop('checked', false);
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                    $btn.prop('disabled', false).html(originalHtml);
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server error';
                    Swal.fire('Error', msg, 'error');
                    $btn.prop('disabled', false).html(originalHtml);
                }
            });
        });

        // Local ajax-form / confirm-delete (corp layouts no longer include legacy footer handlers)
        $(document).on('submit', 'form.ajax-form', function(e) {
            e.preventDefault();
            const $form = $(this);
            const $submitBtn = $form.find('button[type="submit"]');
            const originalBtnText = $submitBtn.html();
            $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
            $.ajax({
                url: $form.attr('action'),
                method: $form.attr('method') || 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false,
                            confirmButtonColor: '#940000'
                        }).then(function() {
                            if (response.redirect) window.location.href = response.redirect;
                            else location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Something went wrong', 'error');
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'An error occurred';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            if (Array.isArray(xhr.responseJSON.errors)) errorMsg = xhr.responseJSON.errors.join('<br>');
                            else errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        } else if (xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                    }
                    Swal.fire({ icon: 'error', title: 'Error', html: errorMsg });
                },
                complete: function() {
                    $submitBtn.html(originalBtnText).prop('disabled', false);
                }
            });
        });

        $(document).on('click', '.confirm-delete', function(e) {
            e.preventDefault();
            const $form = $(this).closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                if ($form.hasClass('ajax-form')) $form.trigger('submit');
                else if ($form[0]) $form[0].submit();
            });
        });
    });
</script>
@endpush
