@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Administrative Logbooks - ShuleXpert')
@section('page_title', 'Logbooks')
@section('page_breadcrumb', 'Academic')
@section('content')

<style>
    .sx-lb-page,
    .sx-lb-page .btn,
    .sx-lb-page .form-control,
    .sx-lb-page .form-select,
    .sx-lb-page .table,
    .sx-lb-modal,
    .sx-lb-modal .btn,
    .sx-lb-modal .form-control {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-lb-page,
    .sx-lb-page label,
    .sx-lb-page p,
    .sx-lb-page small,
    .sx-lb-page .text-muted,
    .sx-lb-page strong,
    .sx-lb-page h2,
    .sx-lb-page h4,
    .sx-lb-page h5,
    .sx-lb-page td,
    .sx-lb-page th {
        color: #000;
    }
    .sx-lb-page .btn,
    .sx-lb-page .form-control,
    .sx-lb-page .form-select,
    .sx-lb-page .card,
    .sx-lb-page .badge,
    .sx-lb-page .alert,
    .sx-lb-modal .btn,
    .sx-lb-modal .form-control,
    .sx-lb-modal .modal-content,
    .sx-lb-modal .badge {
        border-radius: 0 !important;
    }
    .sx-lb-toolbar,
    .sx-lb-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-lb-toolbar { padding: 1rem 1.15rem; }
    .sx-lb-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-lb-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-lb-toolbar .section-hint {
        font-size: 0.82rem; margin: 0; color: #000 !important;
    }
    .sx-lb-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-lb-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-lb-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-lb-panel-head i { color: #940000; }
    .sx-lb-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-lb-panel-body.p-0 { padding: 0 !important; }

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
    .sx-lb-page .btn-secondary,
    .sx-lb-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-lb-page .btn-secondary:hover,
    .sx-lb-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-lb-page .form-control:focus,
    .sx-lb-page .form-select:focus,
    .sx-lb-modal .form-control:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }
    .sx-lb-page .table { margin-bottom: 0; }
    .sx-lb-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap; text-transform: uppercase; font-size: 0.78rem;
    }
    .sx-lb-page .table td {
        vertical-align: middle; border-color: #eee; color: #000;
    }

    .sx-lb-badge-signed,
    .sx-lb-badge-commented {
        background: #940000 !important; color: #fff !important; border: 1px solid #940000 !important;
        font-weight: 800; padding: 0.4em 0.65em; display: inline-block; min-width: 86px; text-align: center;
    }
    .sx-lb-badge-pending {
        background: #fff !important; color: #000 !important; border: 2px solid #940000 !important;
        font-weight: 800; padding: 0.4em 0.65em; display: inline-block; min-width: 86px; text-align: center;
    }

    .sx-lb-placeholder {
        text-align: center; padding: 3rem 1rem; color: #000;
    }
    .sx-lb-placeholder i { color: #940000; opacity: 0.35; }

    .swal2-container { z-index: 30000 !important; }

    .sx-lb-modal { z-index: 1080 !important; }
    .sx-lb-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-lb-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-lb-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-lb-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-lb-modal .modal-title {
        color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0;
    }
    .sx-lb-modal .modal-title i { color: #940000 !important; }
    .sx-lb-modal .btn-close, .sx-lb-modal .close { color: #000 !important; opacity: 1; text-shadow: none; }
    .sx-lb-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-lb-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
    .sx-lb-modal form {
        display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;
    }
</style>

<div class="sx-lb-page">
    <div class="sx-lb-toolbar">
        <div class="sx-lb-toolbar-row">
            <div>
                <h2 class="section-title">Administrative Logbooks</h2>
                <p class="section-hint">Monitor teaching records and add headmaster comments.</p>
            </div>
        </div>
    </div>

    <div class="sx-lb-panel">
        <div class="sx-lb-panel-head">
            <strong><i class="fa fa-filter"></i> Filter</strong>
        </div>
        <div class="sx-lb-panel-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="adminSubjectSelect" class="form-label mb-1"><strong>Subject</strong></label>
                    <select id="adminSubjectSelect" class="form-control">
                        <option value="">-- Choose Subject --</option>
                        @foreach($subjects as $subj)
                            <option value="{{ $subj->subjectID }}">{{ $subj->subject_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="adminClassSelect" class="form-label mb-1"><strong>Class</strong></label>
                    <select id="adminClassSelect" class="form-control">
                        <option value="">-- Choose Class --</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->classID }}">{{ $cls->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="adminSubclassSelect" class="form-label mb-1"><strong>Stream</strong></label>
                    <select id="adminSubclassSelect" class="form-control">
                        <option value="">-- Choose Stream --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="button" id="adminLoadLogbookBtn" class="btn btn-primary-custom w-100">
                        <i class="fa fa-search"></i> View Logs
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="adminLogbookContainer" style="display: none;">
        <div class="sx-lb-panel">
            <div class="sx-lb-panel-head">
                <div>
                    <strong>Teaching Records</strong>
                    <div class="small mt-1" style="font-weight: 600; color: #000;">
                        <span id="h_Subject" class="text-primary-custom"></span>
                        <span> | </span>
                        <span id="h_Class"></span>
                        <span> | </span>
                        <span id="h_Teacher"></span>
                    </div>
                </div>
                <div class="sx-lb-btns">
                    <button type="button" id="adminDownloadPdfBtn" class="btn btn-secondary btn-sm" style="display: none;">
                        <i class="fa fa-file-pdf-o"></i> Download PDF
                    </button>
                </div>
            </div>
            <div class="sx-lb-panel-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="adminLogbookTable">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Topic</th>
                                <th>Subtopic</th>
                                <th>Content</th>
                                <th>Teacher Sign</th>
                                <th>HOD Comment</th>
                                <th>HM Comment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="adminLogbookBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="adminLogbookPlaceholder" class="sx-lb-placeholder">
        <i class="fa fa-book fa-3x mb-3"></i>
        <h4 class="font-weight-bold mb-0">Select subject, class, and stream to review records</h4>
    </div>
</div>

<div class="modal fade sx-lb-modal" id="hmCommentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Logbook</div>
                    <h5 class="modal-title"><i class="fa fa-commenting"></i> Headmaster Feedback</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="hmCommentForm">
                @csrf
                <input type="hidden" name="logbookID" id="hmLogbookID">
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label for="hmCommentText" class="form-label"><strong>HM Comment</strong></label>
                        <textarea name="hm_comment" id="hmCommentText" class="form-control" rows="4" required placeholder="Enter headmaster feedback..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Save Comment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<input type="hidden" id="admin_current_classSubjectID">

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    if (typeof jQuery === 'undefined' || typeof bootstrap === 'undefined') return;
    var $ = jQuery;
    if ($.fn.modal && $.fn.modal._sxShim) return;
    var orig = $.fn.modal;
    $.fn.modal = function (action) {
        return this.each(function () {
            var el = this;
            var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
            if (action === 'show') instance.show();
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
    (function($) {
        $(document).ready(function() {
            $('#adminClassSelect').on('change', function() {
                const classID = $(this).val();
                const subclassSelect = $('#adminSubclassSelect');
                subclassSelect.html('<option value="">-- Loading... --</option>');
                if (!classID) {
                    subclassSelect.html('<option value="">-- Choose Stream --</option>');
                    return;
                }
                $.get("{{ url('get_class_subclasses') }}/" + classID, function(response) {
                    let options = '<option value="">-- Choose Stream --</option>';
                    let data = [];
                    if (Array.isArray(response)) data = response;
                    else if (response.subclasses) data = response.subclasses;
                    if (data.length > 0) {
                        data.forEach(sub => {
                            options += `<option value="${sub.subclassID}">${sub.subclass_name || sub.display_name}</option>`;
                        });
                    }
                    subclassSelect.html(options);
                });
            });

            $('#adminLoadLogbookBtn').on('click', function() {
                const subjectID = $('#adminSubjectSelect').val();
                const classID = $('#adminClassSelect').val();
                const subclassID = $('#adminSubclassSelect').val();

                if (!subjectID || !classID || !subclassID) {
                    Swal.fire({ icon: 'warning', title: 'Selection Required', text: 'Please select Subject, Class, and Stream.', confirmButtonColor: '#940000' });
                    return;
                }

                const $btn = $(this);
                const originalHtml = $btn.html();
                $btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.getLogbookData') }}",
                    type: 'GET',
                    data: { subjectID: subjectID, classID: classID, subclassID: subclassID },
                    success: function(response) {
                        $btn.html(originalHtml).prop('disabled', false);
                        if (response.success) {
                            $('#adminLogbookPlaceholder').hide();
                            $('#adminLogbookContainer').show();
                            $('#adminDownloadPdfBtn').show();
                            $('#h_Subject').text(response.subjectName);
                            $('#h_Class').text(response.className + ' (' + (response.subclassName || 'N/A') + ')');
                            $('#h_Teacher').text('Teacher: ' + (response.teacherName || 'Not Assigned'));
                            $('#admin_current_classSubjectID').val(response.classSubjectID);

                            let rows = '';
                            if (response.logbookEntries && response.logbookEntries.length > 0) {
                                response.logbookEntries.forEach((entry, index) => {
                                    let teacherSign = entry.status === 'Active'
                                        ? `<span class="badge sx-lb-badge-signed">SIGNED</span>`
                                        : `<span class="badge sx-lb-badge-pending">PENDING</span>`;

                                    let hodStatus = entry.hod_comment
                                        ? `<span class="badge sx-lb-badge-commented">COMMENTED</span><div class="small mt-1 text-dark">${entry.hod_comment}</div>`
                                        : `<span class="badge sx-lb-badge-pending">PENDING</span>`;

                                    let hmStatus = entry.hm_comment
                                        ? `<span class="badge sx-lb-badge-commented">COMMENTED</span><div class="small mt-1 text-dark">${entry.hm_comment}</div>`
                                        : `<span class="badge sx-lb-badge-pending">PENDING</span>`;

                                    rows += `
                                        <tr class="text-center align-middle small">
                                            <td class="font-weight-bold">${index + 1}</td>
                                            <td>${entry.main_topic || ''}</td>
                                            <td>${entry.sub_topic || ''}</td>
                                            <td style="max-width: 250px; white-space: normal;">${entry.content_covered || ''}</td>
                                            <td>${teacherSign}</td>
                                            <td style="max-width: 150px;">${hodStatus}</td>
                                            <td style="max-width: 150px;">${hmStatus}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-secondary" onclick="openHmCommentModal(${entry.logbookID}, '${escapeJs(entry.hm_comment || '')}')">
                                                    <i class="fa fa-comment"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                });
                            } else {
                                rows = '<tr><td colspan="8" class="p-5 text-center font-weight-bold">No records found.</td></tr>';
                            }
                            $('#adminLogbookBody').html(rows);
                        } else {
                            Swal.fire('Notice', response.message || 'No data found', 'info');
                        }
                    },
                    error: function(xhr) {
                        $btn.html(originalHtml).prop('disabled', false);
                        let msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to load records.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });

            $('#hmCommentForm').on('submit', function(e) {
                e.preventDefault();
                const $btn = $(this).find('button[type="submit"]');
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
                $.ajax({
                    url: "{{ route('admin.adminSignLogbook') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#hmCommentModal').modal('hide');
                            Swal.fire({ icon: 'success', title: 'Saved', text: response.message, timer: 1500, showConfirmButton: false });
                            $('#adminLoadLogbookBtn').click();
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).text('Save Comment');
                    }
                });
            });

            $('#adminDownloadPdfBtn').on('click', function() {
                const classSubjectID = $('#admin_current_classSubjectID').val();
                if (!classSubjectID) return;
                window.open("{{ url('teacher/download-logbook-pdf') }}/" + classSubjectID, '_blank');
            });

            function escapeJs(text) {
                if (!text) return '';
                return text.replace(/'/g, "\\'").replace(/"/g, '\\"');
            }

            window.openHmCommentModal = function(id, comment) {
                $('#hmLogbookID').val(id);
                $('#hmCommentText').val(comment);
                $('#hmCommentModal').modal('show');
            };
        });
    })(jQuery);
</script>
@endpush
