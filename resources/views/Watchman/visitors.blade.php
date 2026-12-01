@extends('Watchman.layout')
@section('title', 'Wageni wa Shule')

@section('content')
<style>
    #visitorTable.wm-table {
        min-width: 1280px;
        table-layout: fixed;
    }
    #visitorTable.wm-table th:nth-child(1),
    #visitorTable.wm-table td:nth-child(1) { width: 7%; }
    #visitorTable.wm-table th:nth-child(2),
    #visitorTable.wm-table td:nth-child(2) { width: 12%; }
    #visitorTable.wm-table th:nth-child(3),
    #visitorTable.wm-table td:nth-child(3) { width: 11%; }
    #visitorTable.wm-table th:nth-child(4),
    #visitorTable.wm-table td:nth-child(4) { width: 10%; }
    #visitorTable.wm-table th:nth-child(5),
    #visitorTable.wm-table td:nth-child(5) { width: 11%; }
    #visitorTable.wm-table th:nth-child(6),
    #visitorTable.wm-table td:nth-child(6) { width: 14%; }
    #visitorTable.wm-table th:nth-child(7),
    #visitorTable.wm-table td:nth-child(7) { width: 16%; }
    #visitorTable.wm-table th:nth-child(8),
    #visitorTable.wm-table td:nth-child(8) { width: 9%; }
    #visitorTable.wm-table th:nth-child(9),
    #visitorTable.wm-table td:nth-child(9) { width: 10%; }
    #visitorTable.wm-table th:nth-child(10),
    #visitorTable.wm-table td:nth-child(10) { width: 5%; }

    #visitorTable .form-select {
        border-radius: 0 !important;
        border: 1px solid #e8d5d5;
        min-height: 42px;
        font-size: 0.88rem;
        color: #111;
        width: 100%;
        background: #fff;
        padding: 0.4rem 0.55rem;
    }
    #visitorTable .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 2px rgba(148,0,0,.12);
        outline: none;
    }

    .wm-dest {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .wm-type-pills {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.35rem;
    }
    .wm-type-pill {
        border: 1px solid #e8d5d5;
        background: #fff;
        color: #444;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.4rem 0.35rem;
        cursor: pointer;
        font-family: inherit;
        line-height: 1.1;
    }
    .wm-type-pill.is-active {
        background: #940000;
        border-color: #940000;
        color: #fff;
    }
    .wm-dest-readonly {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
        font-size: 0.84rem;
        color: #222;
        line-height: 1.35;
    }
    .wm-dest-readonly .wm-chip {
        display: inline-block;
        background: #fff5f5;
        border: 1px solid #f0d6d6;
        color: #940000;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.12rem 0.4rem;
        margin-bottom: 0.15rem;
        width: fit-content;
    }
    .wm-help {
        margin: 0 0 1rem;
        color: #666;
        font-size: 0.9rem;
        line-height: 1.45;
    }
</style>
<div class="wm-panel">
    <div class="wm-panel-head">
        <h2><i class="fa fa-pencil-square-o"></i> Sajili Wageni (Leo)</h2>
        <span class="wm-muted">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
    </div>
    <div class="wm-panel-body">
        <p class="wm-help">
            Chagua ofisi, kisha mwalimu au staff anayetafutwa. Baada ya kuhifadhi, mtu huyo anapata SMS.
        </p>

        <div class="form-loading" id="recordLoading">
            <span><i class="fa fa-spinner fa-spin" style="color:#940000;"></i> Inapakia...</span>
            <div class="form-progress"></div>
        </div>

        <form id="visitorForm">
            <div class="wm-table-wrap">
                <table class="wm-table" id="visitorTable">
                    <thead>
                        <tr>
                            <th>Tarehe</th>
                            <th>Jina</th>
                            <th>Simu</th>
                            <th>Kazi</th>
                            <th>Sababu</th>
                            <th>Ofisi</th>
                            <th>Anayetafutwa</th>
                            <th>Sahihi</th>
                            <th>Ingia / Toka</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="visitorTableBody">
                        <tr>
                            <td colspan="10" class="text-center text-muted">Inapakia...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="wm-actions">
                <button type="button" class="wm-btn wm-btn-outline" id="addVisitorRow">
                    <i class="fa fa-plus"></i> Ongeza Mstari
                </button>
                <button type="submit" class="wm-btn">
                    <i class="fa fa-save"></i> Hifadhi Wageni
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const todayRoute = @json(route('watchman.school_visitors.today'));
    const storeRoute = @json(route('watchman.school_visitors.store'));
    const signInRoute = @json(route('watchman.school_visitors.sign_in'));
    const signOutRoute = @json(route('watchman.school_visitors.sign_out'));
    const searchRoute = @json(route('watchman.school_visitors.search'));
    const hostsRoute = @json(route('watchman.school_visitors.hosts'));
    const todayDate = @json(date('Y-m-d'));
    const visitOffices = @json($visitOffices ?? []);
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const labels = {
        saved: 'Imehifadhiwa',
        successTitle: 'Imefanikiwa',
        failedTitle: 'Imeshindikana',
        failedSave: 'Imeshindikana kuhifadhi wageni.',
        signedIn: 'Ameingia',
        signedOut: 'Ametoka',
        signIn: 'Ingia',
        signOut: 'Toka',
        officePrompt: 'Chagua ofisi…',
        pickPerson: 'Chagua mtu…',
        teacher: 'Mwalimu',
        staff: 'Staff',
        noOffice: '-',
        searchHint: 'Jina au simu',
        completed: 'Imekamilika',
        noMatch: 'Hakuna mgeni wa awali',
        loadingPeople: 'Inatafuta…',
        noPeople: 'Hakuna mtu',
    };

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function officeOptionsHtml(selectedKey) {
        const groups = {};
        visitOffices.forEach(item => {
            const g = item.group || 'Ofisi';
            if (!groups[g]) groups[g] = [];
            groups[g].push(item);
        });
        let html = `<option value="">${labels.officePrompt}</option>`;
        Object.keys(groups).forEach(group => {
            html += `<optgroup label="${escapeHtml(group)}">`;
            groups[group].forEach(item => {
                const sel = selectedKey && selectedKey === item.key ? ' selected' : '';
                html += `<option value="${escapeHtml(item.key)}" data-label="${escapeHtml(item.label)}"${sel}>${escapeHtml(item.label)}</option>`;
            });
            html += '</optgroup>';
        });
        return html;
    }

    function officeLabelFromKey(key) {
        const found = visitOffices.find(o => o.key === key);
        return found ? found.label : (key || '');
    }

    function initSignatureCanvas(canvas, hiddenInput) {
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let drawing = false;
        const resizeCanvas = () => {
            const rect = canvas.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = rect.height;
            canvas.dataset.blank = canvas.toDataURL('image/png');
        };
        resizeCanvas();
        const getPos = (e) => {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return { x: clientX - rect.left, y: clientY - rect.top };
        };
        const startDraw = (e) => {
            drawing = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            e.preventDefault();
        };
        const draw = (e) => {
            if (!drawing) return;
            const pos = getPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 1.5;
            ctx.lineCap = 'round';
            ctx.stroke();
            e.preventDefault();
        };
        const stopDraw = () => {
            drawing = false;
            if (hiddenInput) hiddenInput.value = canvas.toDataURL('image/png');
        };
        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDraw);
        canvas.addEventListener('mouseleave', stopDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        canvas.addEventListener('touchend', stopDraw);
    }

    function wireSignatureRow(row) {
        const canvas = row.querySelector('[data-signature]');
        const hiddenInput = row.querySelector('input[type="hidden"][name="signature[]"]');
        initSignatureCanvas(canvas, hiddenInput);
    }

    function hideSuggestLists(scope) {
        (scope || document).querySelectorAll('[data-suggest-list]').forEach(list => {
            list.classList.remove('show');
            list.innerHTML = '';
        });
    }

    function applyVisitorSuggestion(row, item) {
        if (!row || !item) return;
        const nameInput = row.querySelector('input[name="name[]"]');
        const contactInput = row.querySelector('input[name="contact[]"]');
        const occupationInput = row.querySelector('input[name="occupation[]"]');
        if (nameInput) nameInput.value = item.name || '';
        if (contactInput) contactInput.value = item.contact || '255';
        if (occupationInput) occupationInput.value = item.occupation || '';
        hideSuggestLists(row);
    }

    function wireVisitorSearch(row) {
        let timer = null;
        let suppressBlurHide = false;
        row.querySelectorAll('.visitor-search-field').forEach(input => {
            const wrap = input.closest('.visitor-suggest-wrap');
            const list = wrap ? wrap.querySelector('[data-suggest-list]') : null;
            if (!list) return;

            input.addEventListener('input', () => {
                clearTimeout(timer);
                const q = (input.value || '').trim();
                if (q.length < 2 || (input.dataset.searchField === 'contact' && q.replace(/\D/g, '').length < 4)) {
                    hideSuggestLists(row);
                    return;
                }
                timer = setTimeout(() => {
                    fetch(`${searchRoute}?q=${encodeURIComponent(q)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        list.innerHTML = '';
                        if (!data.success || !data.data || data.data.length === 0) {
                            list.innerHTML = `<div class="visitor-suggest-item text-muted">${labels.noMatch}</div>`;
                            list.classList.add('show');
                            return;
                        }
                        data.data.forEach(item => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'visitor-suggest-item';
                            btn.innerHTML = `<strong>${escapeHtml(item.name || '')}</strong><small>${escapeHtml(item.contact || '')}${item.occupation ? ' · ' + escapeHtml(item.occupation) : ''}</small>`;
                            btn.addEventListener('mousedown', (e) => {
                                e.preventDefault();
                                e.stopPropagation();
                                suppressBlurHide = true;
                                applyVisitorSuggestion(row, item);
                                setTimeout(() => { suppressBlurHide = false; }, 50);
                            });
                            list.appendChild(btn);
                        });
                        list.classList.add('show');
                    })
                    .catch(() => hideSuggestLists(row));
                }, 280);
            });

            input.addEventListener('blur', () => {
                setTimeout(() => {
                    if (!suppressBlurHide) hideSuggestLists(row);
                }, 250);
            });
        });
    }

    function getHostType(row) {
        const hidden = row.querySelector('input[name="host_type[]"]');
        return (hidden && hidden.value) ? hidden.value : 'teacher';
    }

    function setHostType(row, type) {
        const hidden = row.querySelector('input[name="host_type[]"]');
        if (hidden) hidden.value = type;
        row.querySelectorAll('[data-type-pill]').forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.typePill === type);
        });
    }

    function loadHostsForRow(row) {
        const officeSelect = row.querySelector('[data-office-key]');
        const hostSelect = row.querySelector('[data-host-id]');
        const officeVisited = row.querySelector('input[name="office_visited[]"]');
        if (!hostSelect) return;

        const officeKey = officeSelect ? officeSelect.value : '';
        const hostType = getHostType(row);
        if (officeVisited) {
            officeVisited.value = officeLabelFromKey(officeKey);
        }

        hostSelect.innerHTML = `<option value="">${labels.loadingPeople}</option>`;

        const params = new URLSearchParams();
        if (officeKey) params.set('office', officeKey);
        if (hostType) params.set('type', hostType);

        fetch(`${hostsRoute}?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            const people = (data.success && data.data) ? data.data : [];
            hostSelect.innerHTML = `<option value="">${labels.pickPerson}</option>`;
            if (!people.length) {
                hostSelect.innerHTML += `<option value="" disabled>${labels.noPeople}</option>`;
                return;
            }
            people.forEach(person => {
                const opt = document.createElement('option');
                opt.value = String(person.id);
                opt.dataset.type = person.type;
                opt.dataset.phone = person.phone || '';
                opt.dataset.name = person.name || '';
                opt.dataset.office = person.office || '';
                opt.textContent = person.name || '';
                hostSelect.appendChild(opt);
            });
        })
        .catch(() => {
            hostSelect.innerHTML = `<option value="">${labels.noPeople}</option>`;
        });
    }

    function wireOfficeCell(row) {
        const officeSelect = row.querySelector('[data-office-key]');
        const hostSelect = row.querySelector('[data-host-id]');
        const officeVisited = row.querySelector('input[name="office_visited[]"]');

        row.querySelectorAll('[data-type-pill]').forEach(btn => {
            btn.addEventListener('click', () => {
                setHostType(row, btn.dataset.typePill);
                loadHostsForRow(row);
            });
        });

        if (officeSelect) {
            officeSelect.addEventListener('change', () => {
                if (officeVisited) officeVisited.value = officeLabelFromKey(officeSelect.value);
                if (officeSelect.value.startsWith('role:')) {
                    setHostType(row, 'teacher');
                } else if (officeSelect.value.startsWith('profession:')) {
                    setHostType(row, 'staff');
                }
                loadHostsForRow(row);
            });
        }

        if (hostSelect) {
            hostSelect.addEventListener('change', () => {
                const selected = hostSelect.options[hostSelect.selectedIndex];
                if (selected && selected.dataset && selected.dataset.type) {
                    setHostType(row, selected.dataset.type);
                }
                if (selected && selected.dataset && selected.dataset.office && officeVisited && !officeVisited.value) {
                    officeVisited.value = selected.dataset.office;
                }
            });
        }

        setHostType(row, getHostType(row) || 'teacher');
        loadHostsForRow(row);
    }

    function createEditableRow() {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="date" class="form-control" value="${todayDate}" readonly></td>
            <td>
                <div class="visitor-suggest-wrap">
                    <input type="text" class="form-control visitor-search-field" name="name[]" data-search-field="name" placeholder="${labels.searchHint}" autocomplete="off">
                    <div class="visitor-suggest-list" data-suggest-list></div>
                </div>
            </td>
            <td>
                <div class="visitor-suggest-wrap">
                    <input type="text" class="form-control visitor-search-field" name="contact[]" value="255" data-search-field="contact" autocomplete="off">
                    <div class="visitor-suggest-list" data-suggest-list></div>
                </div>
            </td>
            <td><input type="text" class="form-control" name="occupation[]"></td>
            <td><input type="text" class="form-control" name="reason[]"></td>
            <td>
                <select class="form-select" data-office-key>${officeOptionsHtml('')}</select>
                <input type="hidden" name="office_visited[]" value="">
            </td>
            <td>
                <div class="wm-dest">
                    <div class="wm-type-pills">
                        <button type="button" class="wm-type-pill is-active" data-type-pill="teacher">${labels.teacher}</button>
                        <button type="button" class="wm-type-pill" data-type-pill="staff">${labels.staff}</button>
                    </div>
                    <select class="form-select" name="host_id[]" data-host-id>
                        <option value="">${labels.pickPerson}</option>
                    </select>
                    <input type="hidden" name="host_type[]" value="teacher">
                </div>
            </td>
            <td>
                <canvas class="signature-box" data-signature></canvas>
                <input type="hidden" name="signature[]">
            </td>
            <td class="text-muted small">-</td>
            <td>
                <button type="button" class="wm-btn wm-btn-sm wm-btn-danger remove-row" title="Ondoa">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `;
        wireVisitorSearch(row);
        wireOfficeCell(row);
        return row;
    }

    function visitorAttendanceCell(item) {
        const signedIn = item.signedInAt || '';
        const signedOut = item.signedOutAt || '';
        const canSignIn = !signedIn;
        const canSignOut = !!signedIn && !signedOut;
        let actions = '';
        if (canSignIn) {
            actions += `<button type="button" class="wm-btn wm-btn-sm visitor-sign-in" data-visitor-id="${item.visitorID}">${labels.signIn}</button> `;
        }
        if (canSignOut) {
            actions += `<button type="button" class="wm-btn wm-btn-sm wm-btn-warn visitor-sign-out" data-visitor-id="${item.visitorID}">${labels.signOut}</button>`;
        }
        if (!canSignIn && !canSignOut) {
            actions = `<span class="wm-badge">${labels.completed}</span>`;
        }
        return `
            <div class="small mb-1"><strong>${labels.signedIn}:</strong> ${escapeHtml(signedIn || labels.noOffice)}</div>
            <div class="small mb-1"><strong>${labels.signedOut}:</strong> ${escapeHtml(signedOut || labels.noOffice)}</div>
            <div>${actions}</div>
        `;
    }

    function officeDisplay(item) {
        const office = item.officeVisited || labels.noOffice;
        return `<div class="wm-dest-readonly"><span class="wm-chip">Ofisi</span>${escapeHtml(office)}</div>`;
    }

    function hostDisplay(item) {
        if (!item.hostName) {
            return `<span class="wm-muted">${labels.noOffice}</span>`;
        }
        const kind = item.hostType === 'staff' ? labels.staff : labels.teacher;
        return `
            <div class="wm-dest-readonly">
                <span class="wm-chip">${escapeHtml(kind)}</span>
                ${escapeHtml(item.hostName)}
            </div>
        `;
    }

    function renderTodayVisitors(items) {
        const tbody = document.getElementById('visitorTableBody');
        tbody.innerHTML = '';
        if (!items || items.length === 0) {
            const row = createEditableRow();
            tbody.appendChild(row);
            wireSignatureRow(row);
            return;
        }
        items.forEach(item => {
            const row = document.createElement('tr');
            row.dataset.visitorId = item.visitorID;
            row.dataset.office = item.officeVisited || '';
            row.innerHTML = `
                <td><input type="date" class="form-control" value="${escapeHtml(item.visitDate || '')}" readonly></td>
                <td><input type="text" class="form-control" value="${escapeHtml(item.name || '')}" readonly></td>
                <td><input type="text" class="form-control" value="${escapeHtml(item.contact || '')}" readonly></td>
                <td><input type="text" class="form-control" value="${escapeHtml(item.occupation || '')}" readonly></td>
                <td><input type="text" class="form-control" value="${escapeHtml(item.reason || '')}" readonly></td>
                <td>${officeDisplay(item)}</td>
                <td>${hostDisplay(item)}</td>
                <td>${item.signature ? `<img src="${item.signature}" alt="Signature" style="max-height:50px;">` : 'N/A'}</td>
                <td>${visitorAttendanceCell(item)}</td>
                <td><span class="wm-muted">${labels.saved}</span></td>
            `;
            tbody.appendChild(row);
        });
        const newRow = createEditableRow();
        tbody.appendChild(newRow);
        wireSignatureRow(newRow);
    }

    function loadTodayVisitors() {
        const loading = document.getElementById('recordLoading');
        if (loading) loading.style.display = 'flex';
        fetch(todayRoute, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(data => renderTodayVisitors(data.success ? data.data : []))
            .catch(() => renderTodayVisitors([]))
            .finally(() => { if (loading) loading.style.display = 'none'; });
    }

    function postVisitorAttendance(url, payload) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf,
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: new URLSearchParams(payload)
        }).then(res => res.json());
    }

    document.getElementById('addVisitorRow').addEventListener('click', () => {
        const tbody = document.getElementById('visitorTableBody');
        const row = createEditableRow();
        tbody.appendChild(row);
        wireSignatureRow(row);
    });

    document.addEventListener('click', (e) => {
        if (e.target.closest('.remove-row')) {
            const row = e.target.closest('tr');
            if (row) row.remove();
            return;
        }

        if (e.target.closest('.visitor-sign-in')) {
            const btn = e.target.closest('.visitor-sign-in');
            const visitorID = btn.dataset.visitorId;
            const currentOffice = btn.closest('tr')?.dataset?.office || '';
            Swal.fire({
                title: labels.signIn,
                input: 'text',
                inputLabel: labels.officePrompt,
                inputValue: currentOffice === '-' ? '' : currentOffice,
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: labels.signIn
            }).then(result => {
                if (!result.isConfirmed) return;
                postVisitorAttendance(signInRoute, {
                    visitorID,
                    office_visited: result.value || ''
                }).then(data => {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: labels.successTitle, text: data.message, confirmButtonColor: '#940000' });
                        loadTodayVisitors();
                    } else {
                        Swal.fire({ icon: 'error', title: labels.failedTitle, text: data.message || labels.failedSave, confirmButtonColor: '#940000' });
                    }
                }).catch(() => {
                    Swal.fire({ icon: 'error', title: labels.failedTitle, text: labels.failedSave, confirmButtonColor: '#940000' });
                });
            });
            return;
        }

        if (e.target.closest('.visitor-sign-out')) {
            const btn = e.target.closest('.visitor-sign-out');
            const visitorID = btn.dataset.visitorId;
            Swal.fire({
                icon: 'question',
                title: labels.signOut + '?',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                confirmButtonText: labels.signOut
            }).then(result => {
                if (!result.isConfirmed) return;
                postVisitorAttendance(signOutRoute, { visitorID }).then(data => {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: labels.successTitle, text: data.message, confirmButtonColor: '#940000' });
                        loadTodayVisitors();
                    } else {
                        Swal.fire({ icon: 'error', title: labels.failedTitle, text: data.message || labels.failedSave, confirmButtonColor: '#940000' });
                    }
                }).catch(() => {
                    Swal.fire({ icon: 'error', title: labels.failedTitle, text: labels.failedSave, confirmButtonColor: '#940000' });
                });
            });
        }
    });

    document.getElementById('visitorForm').addEventListener('submit', (e) => {
        e.preventDefault();
        document.querySelectorAll('[data-signature]').forEach(canvas => {
            const hidden = canvas.parentElement.querySelector('input[type="hidden"][name="signature[]"]');
            if (!hidden) return;
            const data = canvas.toDataURL('image/png');
            hidden.value = data !== canvas.dataset.blank ? data : '';
        });

        document.querySelectorAll('#visitorTableBody tr').forEach(row => {
            const hostSelect = row.querySelector('[data-host-id]');
            const hostTypeHidden = row.querySelector('input[name="host_type[]"]');
            const officeSelect = row.querySelector('[data-office-key]');
            const officeVisited = row.querySelector('input[name="office_visited[]"]');
            if (hostSelect && hostTypeHidden) {
                const selected = hostSelect.options[hostSelect.selectedIndex];
                if (selected && selected.dataset && selected.dataset.type) {
                    hostTypeHidden.value = selected.dataset.type;
                }
            }
            if (officeSelect && officeVisited) {
                officeVisited.value = officeLabelFromKey(officeSelect.value) || officeVisited.value;
            }
        });

        const formData = new FormData(e.target);
        const loading = document.getElementById('recordLoading');
        if (loading) loading.style.display = 'flex';
        fetch(storeRoute, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: labels.successTitle, text: data.message, confirmButtonColor: '#940000' });
                loadTodayVisitors();
            } else {
                Swal.fire({ icon: 'error', title: labels.failedTitle, text: data.message || labels.failedSave, confirmButtonColor: '#940000' });
            }
        })
        .catch(() => {
            Swal.fire({ icon: 'error', title: labels.failedTitle, text: labels.failedSave, confirmButtonColor: '#940000' });
        })
        .finally(() => {
            if (loading) loading.style.display = 'none';
        });
    });

    loadTodayVisitors();
})();
</script>
@endsection
