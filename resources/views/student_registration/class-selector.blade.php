<!-- Subclass Selector Modal -->
<div class="modal fade sx-reg-modal" id="classSelectorModal" tabindex="-1" aria-hidden="true"
    onclick="if(event.target===this){ var m=document.getElementById('classSelectorModal'); if(m){m.style.display='none';m.classList.remove('show');m.setAttribute('aria-hidden','true');} document.body.classList.remove('modal-open'); document.querySelectorAll('.modal-backdrop').forEach(b=>b.remove()); }">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 95vw; width: 95vw;">
        <div class="modal-content sx-reg-modal-content">
            <div class="modal-header sx-reg-modal-header">
                <div>
                    <div class="sx-reg-kicker">Registration</div>
                    <h5 class="modal-title mb-0">
                        <i class="bi bi-building me-1"></i> Select Class to Register Student
                    </h5>
                    <p class="sx-reg-subtitle mb-0">Choose the class first. You will pick the stream inside the registration form.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="var m=document.getElementById('classSelectorModal'); if(m){m.style.display='none';m.classList.remove('show');m.setAttribute('aria-hidden','true');} document.body.classList.remove('modal-open'); document.querySelectorAll('.modal-backdrop').forEach(b=>b.remove());"></button>
            </div>

            <div class="modal-body sx-reg-modal-body">
                <div class="sx-reg-search mb-3">
                    <i class="bi bi-search"></i>
                    <input type="search" id="classSearch" class="form-control" placeholder="Search class (e.g. Form One)...">
                </div>
                <div class="row g-3" id="classesContainer">
                    <div class="col-12 text-center py-4">
                        <div class="spinner-border text-danger" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Make loadSubclasses globally accessible so it can be called from manage_student.blade.php
    window.loadSubclasses = function() {
        const container = document.getElementById('classesContainer');
        if (!container) {
            console.error('classesContainer not found');
            return;
        }

        // Avoid double loading if already loaded
        if (container.dataset.loaded === 'true' && container.querySelectorAll('.small-card').length > 0) {
            console.log('Classes already loaded, skipping fetch');
            return;
        }

        // Show spinner
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading classes...</p>
            </div>
        `;

        const url = '{{ route("get_subclasses_with_stats") }}';
        console.log('Fetching subclasses from:', url);

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(response => {
                if (!response.ok) throw new Error('HTTP status ' + response.status);
                return response.json();
            })
            .then(data => {
                console.log('Subclasses data received:', data);
                if (data.success && data.subclasses && data.subclasses.length > 0) {
                    displayClasses(groupSubclassesByClass(data.subclasses));
                    container.dataset.loaded = 'true';
                } else if (data.success) {
                    showError('No classes found for your school.');
                    container.dataset.loaded = 'true';
                } else {
                    showError(data.message || 'Unknown error');
                }
            })
            .catch(err => {
                console.error('Fetch error in loadSubclasses:', err);
                showError(err.message || 'Failed to load classes. Please check your connection.');
            });
    };

    document.addEventListener('DOMContentLoaded', function() {
        const classSelectorModal = document.getElementById('classSelectorModal');
        if (classSelectorModal) {
            classSelectorModal.addEventListener('show.bs.modal', window.loadSubclasses);
            // Support for jQuery-based show
            if (window.jQuery) {
                $(classSelectorModal).on('show.bs.modal', window.loadSubclasses);
            }
        }

        // Search functionality (class name only)
        const searchInput = document.getElementById('classSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                const cards = document.querySelectorAll('#classesContainer .col-lg-3, #classesContainer .col-md-4');
                cards.forEach(cardCol => {
                    const card = cardCol.querySelector('.small-card');
                    if (!card) return;
                    const pclass = (card.getAttribute('data-class-name') || '').toLowerCase();
                    cardCol.style.display = !query || pclass.includes(query) ? '' : 'none';
                });
            });
        }
    });

    function classSortKey(name) {
        const n = String(name || '').toLowerCase().trim();
        const wordMap = {
            one: 1, two: 2, three: 3, four: 4, five: 5, six: 6, seven: 7, eight: 8, nine: 9, ten: 10,
            prem: 0, nursery: 0
        };
        for (const word in wordMap) {
            if (!Object.prototype.hasOwnProperty.call(wordMap, word)) continue;
            if (n.indexOf('form ' + word) !== -1 || n.indexOf('form' + word) !== -1 ||
                n.indexOf('std ' + word) !== -1 || n.indexOf('standard ' + word) !== -1) {
                return wordMap[word];
            }
        }
        const m = n.match(/(\d+)/);
        return m ? parseInt(m[1], 10) : 999;
    }

    function groupSubclassesByClass(subclasses) {
        const map = {};
        (subclasses || []).forEach(function (s) {
            const classKey = String(s.classID || s.class_name || 'unknown');
            if (!map[classKey]) {
                map[classKey] = {
                    classID: s.classID || null,
                    class_name: s.class_name || 'N/A',
                    total_students: 0,
                    male_count: 0,
                    female_count: 0,
                    streams: []
                };
            }
            map[classKey].total_students += Number(s.total_students || 0);
            map[classKey].male_count += Number(s.male_count || 0);
            map[classKey].female_count += Number(s.female_count || 0);
            map[classKey].streams.push({
                subclassID: s.subclassID,
                subclass_name: s.subclass_name,
                total_students: s.total_students,
                male_count: s.male_count,
                female_count: s.female_count
            });
        });

        return Object.keys(map).map(function (k) { return map[k]; }).sort(function (a, b) {
            const ka = classSortKey(a.class_name);
            const kb = classSortKey(b.class_name);
            if (ka !== kb) return ka - kb;
            return String(a.class_name).localeCompare(String(b.class_name));
        });
    }

    function showError(message) {
        const container = document.getElementById('classesContainer');
        if (container) {
            container.innerHTML = `<div class="col-12"><div class="alert alert-danger">${message}</div></div>`;
        }
    }

    function displayClasses(classes) {
        const container = document.getElementById('classesContainer');
        if (!container) return;
        container.innerHTML = '';

        classes.forEach(function (c) {
            const col = document.createElement('div');
            col.className = 'col-lg-3 col-md-4 col-sm-6';

            const streamCount = (c.streams || []).length;
            const card = document.createElement('div');
            card.className = 'sx-class-card small-card h-100';
            card.setAttribute('data-class-id', c.classID || '');
            card.setAttribute('data-class-name', c.class_name || '');
            card._streams = c.streams || [];

            card.innerHTML = `
                <div class="sx-class-card-top">
                    <span class="sx-class-card-icon"><i class="bi bi-mortarboard-fill"></i></span>
                    <button type="button" class="btn btn-sm sx-class-add-btn add-btn">Continue</button>
                </div>
                <div class="sx-class-card-label">Class</div>
                <div class="sx-class-card-title">${c.class_name || ''}</div>
                <div class="sx-class-card-stream">${streamCount} stream${streamCount === 1 ? '' : 's'} available</div>
                <div class="sx-class-card-stats">
                    <div class="sx-class-stat">
                        <span class="sx-class-stat-label">Total</span>
                        <span class="sx-class-stat-value">${c.total_students ?? 0}</span>
                    </div>
                    <div class="sx-class-stat">
                        <span class="sx-class-stat-label">Male</span>
                        <span class="sx-class-stat-value">${c.male_count ?? 0}</span>
                    </div>
                    <div class="sx-class-stat">
                        <span class="sx-class-stat-label">Female</span>
                        <span class="sx-class-stat-value">${c.female_count ?? 0}</span>
                    </div>
                </div>
            `;

            col.appendChild(card);
            container.appendChild(col);
        });

        function pickClass(card) {
            openRegistrationModal(
                card.getAttribute('data-class-id'),
                card.getAttribute('data-class-name'),
                card._streams || []
            );
        }

        document.querySelectorAll('#classesContainer .add-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                pickClass(this.closest('.small-card'));
            });
        });

        document.querySelectorAll('#classesContainer .small-card').forEach(function (card) {
            card.addEventListener('click', function () {
                pickClass(this);
            });
        });
    }

    function openRegistrationModal(classID, className, streams) {
        // Class first; stream is chosen inside registration form
        const input = document.getElementById('selectedSubclassID');
        const display = document.getElementById('selectedSubclassName');
        const streamSelect = document.getElementById('regStreamSelect');

        window._regSelectedClass = {
            classID: classID || null,
            className: className || '',
            streams: Array.isArray(streams) ? streams : []
        };

        if (input) input.value = '';
        if (display) {
            display.textContent = (className || '').toString().trim().toUpperCase() || 'N/A';
        }

        if (streamSelect) {
            const list = (window._regSelectedClass.streams || []).slice().sort(function (a, b) {
                return String(a.subclass_name || '').localeCompare(String(b.subclass_name || ''));
            });
            streamSelect.innerHTML = '<option value="">Select Stream</option>';
            list.forEach(function (s) {
                const opt = document.createElement('option');
                opt.value = s.subclassID;
                opt.textContent = s.subclass_name || ('Stream ' + s.subclassID);
                streamSelect.appendChild(opt);
            });
            // Auto-select if only one stream
            if (list.length === 1) {
                streamSelect.value = String(list[0].subclassID);
                if (input) input.value = String(list[0].subclassID);
            } else {
                streamSelect.value = '';
            }
        }

        const selectorEl = document.getElementById('classSelectorModal');
        const regEl = document.getElementById('registrationModal');

        if (!selectorEl || !regEl) return;

        if (regEl.parentElement !== document.body) {
            document.body.appendChild(regEl);
        }

        const hardUnlockBody = function () {
            document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('padding-right');
            document.body.style.removeProperty('overflow');
        };

        const showRegistrationModal = function () {
            hardUnlockBody();
            try {
                if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                    const reg = bootstrap.Modal.getOrCreateInstance(regEl, {
                        backdrop: 'static',
                        keyboard: false,
                        focus: true
                    });
                    reg.show();
                    return;
                }
                if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                    jQuery(regEl).modal('show');
                    return;
                }
            } catch (err) {
                console.error('Modal open failed:', err);
            }
            regEl.classList.add('show');
            regEl.style.display = 'block';
            regEl.removeAttribute('aria-hidden');
            document.body.classList.add('modal-open');
            var backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            backdrop.id = 'regBackdrop';
            document.body.appendChild(backdrop);
        };

        // Close selector cleanly, then open registration
        try {
            if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                const inst = bootstrap.Modal.getInstance(selectorEl);
                if (inst) {
                    selectorEl.addEventListener('hidden.bs.modal', function onHidden() {
                        selectorEl.removeEventListener('hidden.bs.modal', onHidden);
                        hardUnlockBody();
                        showRegistrationModal();
                    }, { once: true });
                    inst.hide();
                    // Safety if hidden event never fires
                    setTimeout(function () {
                        if (!regEl.classList.contains('show')) {
                            hardUnlockBody();
                            showRegistrationModal();
                        }
                    }, 450);
                    return;
                }
            }
            if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                jQuery(selectorEl).one('hidden.bs.modal', function () {
                    hardUnlockBody();
                    showRegistrationModal();
                });
                jQuery(selectorEl).modal('hide');
                setTimeout(function () {
                    if (!regEl.classList.contains('show')) {
                        hardUnlockBody();
                        showRegistrationModal();
                    }
                }, 450);
                return;
            }
        } catch (e) { console.warn('Modal hide failed', e); }

        selectorEl.classList.remove('show');
        selectorEl.style.display = 'none';
        selectorEl.setAttribute('aria-hidden', 'true');
        hardUnlockBody();
        setTimeout(showRegistrationModal, 50);
    }
</script>

<style>
.sx-reg-modal .sx-reg-modal-content {
    border: 0;
    border-radius: 0;
    border-top: 4px solid #940000;
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18);
    font-family: "Century Gothic", Arial, sans-serif;
}
.sx-reg-modal .sx-reg-modal-header {
    background: #fff;
    border-bottom: 1px solid #f0e4e4;
    padding: 1rem 1.25rem;
    align-items: flex-start;
}
.sx-reg-modal .sx-reg-kicker {
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #940000;
    margin-bottom: 0.2rem;
}
.sx-reg-modal .modal-title {
    color: #000;
    font-weight: 700;
    font-size: 1.15rem;
}
.sx-reg-modal .sx-reg-subtitle {
    margin-top: 0.35rem;
    font-size: 0.84rem;
    color: #666;
}
.sx-reg-modal .sx-reg-modal-body {
    padding: 1.15rem 1.25rem 1.35rem;
    background: #fcfcfc;
}
.sx-reg-search {
    position: relative;
}
.sx-reg-search i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #940000;
}
.sx-reg-search .form-control {
    border-radius: 0;
    border: 1px solid #ddd;
    min-height: 42px;
    padding-left: 2.2rem;
    color: #000;
}
.sx-reg-search .form-control:focus {
    border-color: #940000;
    box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.2);
}
.sx-class-card {
    cursor: pointer;
    background: #fff;
    border: 1px solid #e6e6e6;
    border-top: 4px solid #940000;
    border-radius: 0;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    padding: 0.95rem 1rem 1rem;
    height: 100%;
    transition: none;
}
.sx-class-card:hover {
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    border-color: #e6e6e6;
    border-top-color: #940000;
}
.sx-class-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.65rem;
}
.sx-class-card-icon {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #fff5f5;
    color: #940000;
    border: 1px solid #f0dada;
}
.sx-class-add-btn {
    border-radius: 0 !important;
    background: #940000 !important;
    border-color: #940000 !important;
    color: #fff !important;
    font-weight: 700;
    font-size: 0.78rem;
    padding: 0.25rem 0.7rem;
}
.sx-class-add-btn:hover {
    background: #b30000 !important;
    border-color: #b30000 !important;
    color: #fff !important;
}
.sx-class-card-label {
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: #888;
    margin-bottom: 0.15rem;
}
.sx-class-card-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: #000;
    line-height: 1.25;
}
.sx-class-card-stream {
    font-size: 0.86rem;
    color: #555;
    margin: 0.15rem 0 0.75rem;
}
.sx-class-card-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.4rem;
    border-top: 1px solid #f0e4e4;
    padding-top: 0.7rem;
}
.sx-class-stat-label {
    display: block;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #888;
}
.sx-class-stat-value {
    display: block;
    font-size: 1rem;
    font-weight: 800;
    color: #940000;
    line-height: 1.2;
}
.small-card { cursor: pointer; }
</style>
