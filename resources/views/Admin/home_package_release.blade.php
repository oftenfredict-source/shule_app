@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Home Package - ShuleXpert')
@section('page_title', 'Home Package')
@section('page_breadcrumb', 'Academic Management')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<style>
    .sx-hp-page .card { border-radius: 0; }
    .sx-hp-page .card-header { background: #940000; color: #fff !important; font-weight: 700; border-radius: 0; }
    /* Card titles (text + icon) must be white on the maroon header in every layout (teacher and admin). */
    html body .sx-hp-page .card-header > span,
    html body .sx-hp-page .card-header > div,
    html body .sx-hp-page .card-header > i,
    html body .sx-hp-page .card-header i {
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-hp-page .btn, .sx-hp-page .form-control, .sx-hp-page .form-select { border-radius: 0; }
    .sx-hp-page .btn-maroon { background: #940000; border-color: #7a0000; color: #fff; }
    .sx-hp-page .btn-maroon:hover { background: #7a0000; color: #fff; }
    /* Admin layout forces .btn text to #000 !important; keep maroon buttons readable (white text) in every mode. */
    html body .sx-hp-page .btn.btn-maroon,
    html body .sx-hp-page .btn.btn-maroon:hover,
    html body .sx-hp-page .btn.btn-maroon:focus,
    html body .sx-hp-page .btn.btn-maroon:active,
    html body .sx-hp-page .btn.btn-maroon *,
    html[data-sx-theme="dark"] body .sx-hp-page .btn.btn-maroon,
    html[data-bs-theme="dark"] body .sx-hp-page .btn.btn-maroon {
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
    }
    .sx-hp-page .hp-hint { font-size: .8rem; opacity: .75; }
    .sx-hp-page .hp-empty { padding: 1.5rem; text-align: center; opacity: .7; }
    /* Light mode: the admin layout paints labels and table text pure black (#000).
       Use the app's maroon for labels and a soft ink for the rest. Dark mode keeps its own colours. */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page label,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .form-label {
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .form-select,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .form-control,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page td,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page th,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .fw-semibold,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .hp-hint,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .alert,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .card-body {
        color: #333 !important;
        -webkit-text-fill-color: #333 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .sx-hp-page .hp-hint {
        color: #666 !important;
        -webkit-text-fill-color: #666 !important;
    }
    #releaserForm .select2-container { width: 100% !important; }
    #releaserForm .select2-container--default .select2-selection--single {
        height: calc(2.25rem + 2px); border: 1px solid #ced4da; border-radius: 0;
    }
    #releaserForm .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 2.25rem; padding-left: .75rem; }
    #releaserForm .select2-container--default .select2-selection--single .select2-selection__arrow { height: 2.25rem; }
</style>
@endpush

@section('content')
<div class="sx-hp-page">
    <div class="alert alert-info rounded-0 d-flex align-items-start gap-2">
        <i class="bi bi-info-circle mt-1"></i>
        <div>
            Choose a class, pick the holiday and upload the home package (PDF or Word). Parents of students in that class
            will see it right away and get a notification.
            @if($isAdmin)
                You can also assign a teacher below who will release home packages from their own dashboard.
            @endif
        </div>
    </div>

    {{-- Release form --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-upload me-1"></i> Release Home Package</div>
        <div class="card-body">
            <form id="releaseForm" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Class <span class="text-danger">*</span></label>
                        <select name="classID" id="hpClass" class="form-select" required>
                            <option value="">Choose a class...</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->classID }}">{{ $c->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                        <select name="subjectID" id="hpSubject" class="form-select" required disabled>
                            <option value="">Choose a class first...</option>
                        </select>
                        <div class="hp-hint mt-1" id="hpSubjectHint"></div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Stream</label>
                        <select name="subclassID" id="hpSubclass" class="form-select" disabled>
                            <option value="">All streams</option>
                        </select>
                        <div class="hp-hint mt-1">Leave on "All streams" to reach every stream of the class.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Holiday <span class="text-danger">*</span></label>
                        <select name="holidayID" id="hpHoliday" class="form-select" required disabled>
                            <option value="">Choose a class first...</option>
                        </select>
                        <div class="hp-hint mt-1" id="hpHolidayHint"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" id="hpTitle" class="form-control" maxlength="255" placeholder="e.g. Mathematics holiday assignment">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">File (PDF / DOC / DOCX, max 10 MB) <span class="text-danger">*</span></label>
                        <input type="file" name="file" id="hpFile" class="form-control" accept=".pdf,.doc,.docx" required>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" id="hpSubmit" class="btn btn-maroon">
                            <i class="bi bi-send me-1"></i> Release to parents
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Released list --}}
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span style="color:#fff !important;-webkit-text-fill-color:#fff !important;"><i class="bi bi-folder2-open me-1"></i> Released Home Packages</span>
            <select id="hpFilterClass" class="form-select form-select-sm w-auto">
                <option value="">All classes</option>
                @foreach($classes as $c)
                    <option value="{{ $c->classID }}">{{ $c->class_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Subject / Title / File</th>
                            <th>Class</th>
                            <th>Holiday</th>
                            <th>Released by</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="hpListBody">
                        <tr><td colspan="6" class="hp-empty">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($isAdmin)
    {{-- Assigned releasers (admin only) --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-check me-1"></i> Teachers assigned to release Home Package</div>
        <div class="card-body">
            <form id="releaserForm" class="row g-2 align-items-end mb-3">
                @csrf
                <div class="col-md-8">
                    <label class="form-label fw-bold">Select Teacher</label>
                    <select name="teacher_id" id="releaserTeacher" class="form-select">
                        <option value="">Choose a teacher...</option>
                        @foreach($availableTeachers as $t)
                            <option value="{{ $t->id }}">{{ trim($t->first_name.' '.$t->middle_name.' '.$t->last_name) }}@if($t->employee_number) ({{ $t->employee_number }})@endif</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-maroon w-100"><i class="bi bi-plus-circle me-1"></i> Assign</button>
                </div>
                <div class="col-12 hp-hint">An assigned teacher sees "Release Home Package" in their dashboard menu and can release for any class.</div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Teacher</th><th>Employee No.</th><th>Assigned by</th><th class="text-end">Action</th></tr></thead>
                    <tbody id="releaserBody">
                        @forelse($releasers as $r)
                            <tr data-releaser="{{ $r->releaserID }}">
                                <td>{{ trim(($r->teacher->first_name ?? '').' '.($r->teacher->last_name ?? '')) ?: '-' }}</td>
                                <td>{{ $r->teacher->employee_number ?? '-' }}</td>
                                <td>{{ $r->assigned_by ?: '-' }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger js-remove-releaser" data-id="{{ $r->releaserID }}">
                                        <i class="bi bi-x-circle"></i> Remove
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="js-no-releaser"><td colspan="4" class="hp-empty">No teacher assigned yet. Only the admin can release.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
@php
    $streamsJs = [];
    foreach ($subclassesByClass as $classKey => $rows) {
        $streamsJs[$classKey] = $rows->map(function ($s) {
            return ['id' => $s->subclassID, 'name' => $s->subclass_name];
        })->values()->all();
    }
    $subjectsJs = [];
    foreach ($subjectsByClass as $classKey => $rows) {
        $subjectsJs[$classKey] = $rows->values()->all();
    }
@endphp
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if($isAdmin)
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endif
<script>
(function () {
    var csrf = @json(csrf_token());
    var routes = {
        holidays: @json(route('home_packages.release.holidays')),
        list: @json(route('home_packages.release.list')),
        store: @json(route('home_packages.release.store')),
        destroyBase: @json(url('home-package-release')),
        releaserStore: @json(route('home_packages.release.releasers.store')),
        releaserBase: @json(url('home-package-release/releasers'))
    };
    var streams = @json($streamsJs);
    var subjects = @json($subjectsJs);

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function toast(icon, text) {
        if (window.Swal) { Swal.fire({ icon: icon, text: text, timer: icon === 'success' ? 2200 : undefined, showConfirmButton: icon !== 'success' }); }
        else { alert(text); }
    }

    function api(url, options) {
        options = options || {};
        options.headers = Object.assign({ 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, options.headers || {});
        return fetch(url, options).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                if (!res.ok) {
                    var msg = data.error || data.message || 'Request failed';
                    if (data.errors) { msg = Object.keys(data.errors).map(function (k) { return data.errors[k][0]; }).join('\n'); }
                    throw new Error(msg);
                }
                return data;
            });
        });
    }

    var classSel = document.getElementById('hpClass');
    var streamSel = document.getElementById('hpSubclass');
    var subjectSel = document.getElementById('hpSubject');
    var subjectHint = document.getElementById('hpSubjectHint');
    var holidaySel = document.getElementById('hpHoliday');
    var holidayHint = document.getElementById('hpHolidayHint');
    var filterSel = document.getElementById('hpFilterClass');

    function resetSubject(message) {
        subjectSel.innerHTML = '<option value="">' + esc(message) + '</option>';
        subjectSel.disabled = true;
        subjectHint.textContent = '';
    }

    classSel.addEventListener('change', function () {
        var classID = classSel.value;

        streamSel.innerHTML = '<option value="">All streams</option>';
        (streams[classID] || []).forEach(function (s) {
            streamSel.insertAdjacentHTML('beforeend', '<option value="' + esc(s.id) + '">' + esc(s.name) + '</option>');
        });
        streamSel.disabled = !classID;

        var classSubjects = subjects[classID] || [];
        if (!classID) {
            resetSubject('Choose a class first...');
        } else if (!classSubjects.length) {
            resetSubject('No subjects found for this class');
            subjectHint.textContent = 'Assign subjects to this class first (Academic Management → Subjects).';
        } else {
            subjectSel.innerHTML = '<option value="">Choose a subject...</option>' + classSubjects.map(function (s) {
                return '<option value="' + esc(s.id) + '">' + esc(s.name) + (s.code ? ' (' + esc(s.code) + ')' : '') + '</option>';
            }).join('');
            subjectSel.disabled = false;
        }

        holidaySel.innerHTML = '<option value="">Loading...</option>';
        holidaySel.disabled = true;
        holidayHint.textContent = '';
        if (!classID) {
            holidaySel.innerHTML = '<option value="">Choose a class first...</option>';
            return;
        }

        api(routes.holidays + '?classID=' + encodeURIComponent(classID)).then(function (res) {
            var rows = res.holidays || [];
            if (!rows.length) {
                holidaySel.innerHTML = '<option value="">No holidays found</option>';
                holidayHint.textContent = res.message || 'Add holidays in the school Calendar for the selected academic year.';
                return;
            }
            holidaySel.innerHTML = '<option value="">Choose a holiday...</option>' + rows.map(function (h) {
                return '<option value="' + esc(h.holidayID) + '">' + esc(h.holiday_name) + ' (' + esc(h.start_date) + ' - ' + esc(h.end_date) + ')</option>';
            }).join('');
            holidaySel.disabled = false;
        }).catch(function (e) {
            holidaySel.innerHTML = '<option value="">Could not load holidays</option>';
            holidayHint.textContent = e.message;
        });
    });

    function loadList() {
        var body = document.getElementById('hpListBody');
        var q = filterSel.value ? '?classID=' + encodeURIComponent(filterSel.value) : '';
        api(routes.list + q).then(function (res) {
            var rows = res.packages || [];
            if (!rows.length) {
                body.innerHTML = '<tr><td colspan="6" class="hp-empty">No home package released yet.</td></tr>';
                return;
            }
            body.innerHTML = rows.map(function (p) {
                return '<tr>' +
                    '<td><div class="fw-semibold">' + esc(p.subject_name) + '</div>' +
                    '<div>' + esc(p.title) + '</div>' +
                    '<div class="hp-hint"><i class="bi bi-file-earmark me-1"></i>' + esc(p.original_filename) + '</div></td>' +
                    '<td>' + esc(p.class_label) + '<div class="hp-hint">' + esc(p.level_label) + '</div></td>' +
                    '<td>' + esc(p.holiday_name) + '<div class="hp-hint">' + esc(p.holiday_dates) + '</div></td>' +
                    '<td>' + esc(p.released_by) + '</td>' +
                    '<td>' + esc(p.created_at) + '</td>' +
                    '<td class="text-end text-nowrap">' +
                    '<a class="btn btn-sm btn-outline-secondary me-1" target="_blank" rel="noopener" href="' + esc(p.view_url) + '"><i class="bi bi-eye"></i></a>' +
                    '<a class="btn btn-sm btn-outline-primary me-1" href="' + esc(p.download_url) + '"><i class="bi bi-download"></i></a>' +
                    '<button type="button" class="btn btn-sm btn-outline-danger js-delete-package" data-id="' + esc(p.home_packageID) + '"><i class="bi bi-trash"></i></button>' +
                    '</td></tr>';
            }).join('');
        }).catch(function (e) {
            body.innerHTML = '<tr><td colspan="6" class="hp-empty text-danger">' + esc(e.message) + '</td></tr>';
        });
    }

    filterSel.addEventListener('change', loadList);

    document.getElementById('hpListBody').addEventListener('click', function (e) {
        var btn = e.target.closest('.js-delete-package');
        if (!btn) { return; }
        var id = btn.getAttribute('data-id');
        var run = function () {
            api(routes.destroyBase + '/' + id, { method: 'DELETE' })
                .then(function (res) { toast('success', res.message || 'Deleted'); loadList(); })
                .catch(function (err) { toast('error', err.message); });
        };
        if (window.Swal) {
            Swal.fire({ icon: 'warning', title: 'Delete this home package?', text: 'Parents will no longer see it.', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#940000' })
                .then(function (r) { if (r.isConfirmed) { run(); } });
        } else if (confirm('Delete this home package?')) { run(); }
    });

    document.getElementById('releaseForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var form = e.target;
        if (!classSel.value) { toast('error', 'Please choose a class.'); return; }
        if (!subjectSel.value) { toast('error', 'Please choose a subject.'); return; }
        if (!holidaySel.value) { toast('error', 'Please choose a holiday.'); return; }
        if (!document.getElementById('hpFile').files.length) { toast('error', 'Please choose a file to upload.'); return; }

        var btn = document.getElementById('hpSubmit');
        var original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Releasing...';

        api(routes.store, { method: 'POST', body: new FormData(form) })
            .then(function (res) {
                toast('success', res.message || 'Released');
                form.reset();
                streamSel.innerHTML = '<option value="">All streams</option>';
                streamSel.disabled = true;
                resetSubject('Choose a class first...');
                holidaySel.innerHTML = '<option value="">Choose a class first...</option>';
                holidaySel.disabled = true;
                loadList();
            })
            .catch(function (err) { toast('error', err.message); })
            .then(function () { btn.disabled = false; btn.innerHTML = original; });
    });

    loadList();

    // ---- Assigned releasers (admin only) ----
    var releaserForm = document.getElementById('releaserForm');
    if (releaserForm) {
        var initSelect = function () {
            var $ = window.jQuery;
            if ($ && $.fn && $.fn.select2) {
                $('#releaserTeacher').select2({
                    width: '100%',
                    placeholder: 'Search teacher by name or employee number...',
                    allowClear: true
                }).on('select2:open', function () {
                    setTimeout(function () {
                        var f = document.querySelector('.select2-container--open .select2-search__field');
                        if (f) { f.focus(); }
                    }, 0);
                });
            }
        };
        if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', initSelect); }
        else { initSelect(); }

        releaserForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var teacherId = document.getElementById('releaserTeacher').value;
            if (!teacherId) { toast('error', 'Please choose a teacher.'); return; }
            var fd = new FormData();
            fd.append('teacher_id', teacherId);
            api(routes.releaserStore, { method: 'POST', body: fd })
                .then(function (res) {
                    toast('success', res.message || 'Assigned');
                    setTimeout(function () { window.location.reload(); }, 900);
                })
                .catch(function (err) { toast('error', err.message); });
        });

        document.getElementById('releaserBody').addEventListener('click', function (e) {
            var btn = e.target.closest('.js-remove-releaser');
            if (!btn) { return; }
            var id = btn.getAttribute('data-id');
            var run = function () {
                api(routes.releaserBase + '/' + id, { method: 'DELETE' })
                    .then(function (res) {
                        toast('success', res.message || 'Removed');
                        setTimeout(function () { window.location.reload(); }, 900);
                    })
                    .catch(function (err) { toast('error', err.message); });
            };
            if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Remove this teacher?', text: 'They will no longer see the Release Home Package menu.', showCancelButton: true, confirmButtonText: 'Remove', confirmButtonColor: '#940000' })
                    .then(function (r) { if (r.isConfirmed) { run(); } });
            } else if (confirm('Remove this teacher?')) { run(); }
        });
    }
})();
</script>
@endpush
