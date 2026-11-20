@extends('Watchman.layout')
@section('title', 'Wageni wa Shule')

@section('content')
<div class="wm-panel">
    <div class="wm-panel-head">
        <h2><i class="fa fa-pencil-square-o"></i> Sajili Wageni (Leo)</h2>
        <span class="wm-muted">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
    </div>
    <div class="wm-panel-body">
        <p class="wm-muted" style="margin:0 0 1rem;">
            Andika jina au simu kutafuta mgeni wa awali, kisha hifadhi. Unaweza pia kusajili Ingia / Toka kwa wageni wa leo.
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
                            <th>Simu / Barua pepe</th>
                            <th>Kazi / Taasisi</th>
                            <th>Sababu ya Ziara</th>
                            <th>Ofisi</th>
                            <th>Sahihi</th>
                            <th>Ingia / Toka</th>
                            <th>Kitendo</th>
                        </tr>
                    </thead>
                    <tbody id="visitorTableBody">
                        <tr>
                            <td colspan="9" class="text-center text-muted">Inapakia...</td>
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
    const todayDate = @json(date('Y-m-d'));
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
        officePrompt: 'Ofisi anayotembelea (si lazima)',
        noOffice: '-',
        searchHint: 'Andika jina au simu kutafuta mgeni wa awali',
        completed: 'Imekamilika',
        noMatch: 'Hakuna mgeni wa awali'
    };

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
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
        const officeInput = row.querySelector('input[name="office_visited[]"]');
        if (nameInput) nameInput.value = item.name || '';
        if (contactInput) contactInput.value = item.contact || '255';
        if (occupationInput) occupationInput.value = item.occupation || '';
        if (officeInput) officeInput.value = item.officeVisited || officeInput.value || '';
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
            <td><input type="text" class="form-control" name="office_visited[]" placeholder="${labels.officePrompt}"></td>
            <td>
                <canvas class="signature-box" data-signature></canvas>
                <input type="hidden" name="signature[]">
            </td>
            <td class="text-muted small">-</td>
            <td>
                <button type="button" class="wm-btn wm-btn-sm wm-btn-danger remove-row">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `;
        wireVisitorSearch(row);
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
                <td><input type="text" class="form-control" value="${escapeHtml(item.officeVisited || '')}" readonly></td>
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
