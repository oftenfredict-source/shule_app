<script>
(function () {
    var i18n = window.i18nReq || @json(__('teacher.req'));
    i18n.cancel = i18n.cancel || @json(__('teacher.cancel'));
    i18n.loading = i18n.loading || @json(__('teacher.loading'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let availableStockList = @json($availableStockList);
    const reportItemsList = @json($reportItemsList);
    const portalStoreUrl = '{{ $portalStoreRoute }}';

    function initIssueSelect2() {
        $('#requestItemModal .issue-form-select').each(function () {
            const $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $select.find('option:first').text() || (i18n.select || 'Select...'),
                allowClear: true,
                minimumResultsForSearch: 0,
                dropdownParent: $('#requestItemModal'),
            });
        });
    }

    function showAlert(message, type) {
        const isSuccess = type === 'success';
        const isWarning = type === 'warning';
        Swal.fire({
            icon: isSuccess ? 'success' : (isWarning ? 'warning' : 'error'),
            title: isSuccess ? (i18n.success || 'Success') : (isWarning ? (i18n.notice || 'Notice') : (i18n.error || 'Error')),
            text: message || (isSuccess ? (i18n.done_ok || 'Done successfully.') : (i18n.something_wrong || 'Something went wrong.')),
            confirmButtonColor: '#940000',
            confirmButtonText: i18n.ok || 'OK',
            customClass: {
                popup: 'store-swal-popup',
                confirmButton: 'store-swal-confirm',
            },
        });
    }

    async function storeConfirm(message, title) {
        const result = await Swal.fire({
            icon: 'warning',
            title: title || (i18n.are_you_sure || 'Are you sure?'),
            text: message,
            showCancelButton: true,
            confirmButtonColor: '#940000',
            cancelButtonColor: '#6c757d',
            confirmButtonText: i18n.yes_continue || 'Yes, continue',
            cancelButtonText: i18n.cancel || 'Cancel',
            reverseButtons: true,
            customClass: {
                popup: 'store-swal-popup',
                confirmButton: 'store-swal-confirm',
            },
        });
        return result.isConfirmed;
    }

    let storeAjaxActive = 0;
    let storeAjaxFinishTimer = null;

    function storeLoadingMessage(url, method) {
        const u = String(url || '').toLowerCase();
        if (u.includes('/delete') || u.includes('delete')) return i18n.deleting || 'Deleting...';
        if (u.includes('/update') || u.includes('update')) return i18n.updating || 'Updating...';
        if (u.includes('/return')) return i18n.processing_return || 'Processing return...';
        if (u.includes('requisition')) return i18n.saving_requisition || 'Saving requisition...';
        if (u.includes('/stock')) return i18n.saving_stock || 'Saving stock...';
        if (u.includes('/items')) return method === 'GET' ? (i18n.loading_items || 'Loading items...') : (i18n.saving_item || 'Saving item...');
        if (u.includes('report')) return i18n.generating_report || 'Generating report...';
        if (u.includes('package')) return i18n.saving_package || 'Saving package...';
        if (u.includes('categor')) return i18n.saving_category || 'Saving category...';
        if (u.includes('measurement') || u.includes('/units') || u.includes('/unit')) return i18n.saving || 'Saving...';
        return method === 'GET' ? (i18n.loading || 'Loading...') : (i18n.saving || 'Saving...');
    }

    function storeLoadingStart(message) {
        storeAjaxActive += 1;
        clearTimeout(storeAjaxFinishTimer);
        const $bar = $('#storeAjaxBar');
        const $overlay = $('#storeAjaxOverlay');
        $bar.removeClass('is-finishing').addClass('is-active').attr('aria-hidden', 'false');
        $('#storeAjaxText').text(message || (i18n.working || 'Working...'));
        $overlay.addClass('is-active').attr('aria-hidden', 'false');
        $('body').addClass('store-ajax-busy');
    }

    function storeLoadingStop() {
        storeAjaxActive = Math.max(0, storeAjaxActive - 1);
        if (storeAjaxActive > 0) return;

        const $bar = $('#storeAjaxBar');
        const $overlay = $('#storeAjaxOverlay');
        $bar.addClass('is-finishing');
        $overlay.removeClass('is-active').attr('aria-hidden', 'true');
        $('body').removeClass('store-ajax-busy');

        storeAjaxFinishTimer = setTimeout(function () {
            $bar.removeClass('is-active is-finishing').attr('aria-hidden', 'true');
        }, 220);
    }

    async function postJson(url, data, loadingMessage) {
        storeLoadingStart(loadingMessage || storeLoadingMessage(url, 'POST'));
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data),
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || (i18n.request_failed || 'Request failed'));
            return json;
        } finally {
            storeLoadingStop();
        }
    }

    async function getJson(url, loadingMessage) {
        storeLoadingStart(loadingMessage || storeLoadingMessage(url, 'GET'));
        try {
            const res = await fetch(url, {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || (i18n.request_failed || 'Request failed'));
            return json;
        } finally {
            storeLoadingStop();
        }
    }

    const ADD_CATEGORY_OPT = '__add_category__';
    const ADD_TYPE_OPT = '__add_type__';
    const ADD_UNIT_OPT = '__add_unit__';
    let returnToAddItemAfter = null;

    function setStoreCheckboxGroupChecked(targetSelector, checked) {
        $(targetSelector).find('input[type="checkbox"]:not(:disabled)').each(function () {
            $(this).prop('checked', checked).trigger('change');
        });
    }

    $(document).on('click', '.store-check-all-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const target = $(this).data('target');
        if (target) setStoreCheckboxGroupChecked(target, true);
    });

    $(document).on('click', '.store-check-none-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const target = $(this).data('target');
        if (target) setStoreCheckboxGroupChecked(target, false);
    });

    function isAddOption(value) {
        return value === ADD_CATEGORY_OPT || value === ADD_TYPE_OPT || value === ADD_UNIT_OPT;
    }

    function select2AddOptionTemplate(data) {
        if (!data.id) return data.text;
        if (isAddOption(data.id)) {
            return $('<span class="text-primary-custom font-weight-bold">' + data.text + '</span>');
        }
        return data.text;
    }

    function ensureAddOptionLast($select, value, label) {
        $select.find(`option[value="${value}"]`).remove();
        $select.append(new Option(label, value, false, false));
    }

    function initItemFormSelect2($el) {
        $el.each(function () {
            const $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            const $parent = $select.closest('.modal');
            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $select.find('option:first').text() || 'Select...',
                allowClear: true,
                minimumResultsForSearch: 0,
                dropdownAutoWidth: false,
                dropdownParent: $parent.length ? $parent : $(document.body),
                templateResult: select2AddOptionTemplate,
            });
        });
    }

    function initUnitMultiSelect($unitSelect, selectedUnitIds) {
        if ($unitSelect.hasClass('select2-hidden-accessible')) {
            $unitSelect.select2('destroy');
        }
        const $parent = $unitSelect.closest('.modal');
        $unitSelect.select2({
            theme: 'bootstrap-5',
            width: '100%',
            multiple: true,
            placeholder: 'Select one or more units...',
            allowClear: true,
            minimumResultsForSearch: 0,
            closeOnSelect: false,
            dropdownParent: $parent.length ? $parent : $(document.body),
            templateResult: select2AddOptionTemplate,
        });
        const ids = (selectedUnitIds || []).map(String).filter(id => !isAddOption(id));
        if (ids.length) {
            $unitSelect.val(ids).trigger('change');
        }
    }

    function openAddUnitFromItemForm() {
        const typeId = $('#itemMeasurementTypeSelect').val();
        const typeName = $('#itemMeasurementTypeSelect option:selected').text();
        if (!typeId || isAddOption(typeId)) return;
        returnToAddItemAfter = 'unit';
        if (window.bootstrap && bootstrap.Modal) {
            const addItemEl = document.getElementById('addItemModal');
            const addUnitEl = document.getElementById('addUnitModal');
            if (addItemEl) bootstrap.Modal.getOrCreateInstance(addItemEl).hide();
            if (addUnitEl) bootstrap.Modal.getOrCreateInstance(addUnitEl).show();
        } else {
            $('#addItemModal').modal('hide');
            $('#addUnitModal').modal('show');
        }
        $('#addUnitTypeId').val(typeId);
        $('#addUnitTypeName').text(typeName);
    }

    $(document).on('select2:open', '#addItemModal .item-form-select, #editItemModal .item-form-select, #addItemModal .item-unit-select, #editItemModal .item-unit-select', function () {
        setTimeout(function () {
            const $open = $('.select2-container--open');
            const searchField = $open.find('.select2-search__field')[0];
            if (searchField) {
                searchField.focus();
            }
        }, 0);
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }


    // ----- Request form: Item -> Unit -> Quantity -----
    // The requester picks an item, the unit it is issued in (Box, Piece, Dozen...),
    // then a whole-number quantity. Stock labels are picked automatically, in order.
    let issueUnitChoices = [];

    function tr(key, fallback, repl) {
        let s = i18n[key] || fallback;
        Object.keys(repl || {}).forEach(function (k) { s = s.split(':' + k).join(repl[k]); });
        return s;
    }

    function populateIssueItemSelect() {
        const cat = $('#issueCategoryFilter').val();
        const itemMap = {};
        availableStockList.forEach(u => {
            if (cat && String(u.categoryID) !== String(cat)) return;
            if (!itemMap[u.itemID]) {
                itemMap[u.itemID] = u.item_name;
            }
        });
        const $sel = $('#issueItemSelect');
        const prev = $sel.val();
        $sel.find('option:not(:first)').remove();
        Object.keys(itemMap).sort((a, b) => itemMap[a].localeCompare(itemMap[b])).forEach(itemID => {
            $sel.append(new Option(itemMap[itemID], itemID, false, String(itemID) === String(prev)));
        });
        if (!itemMap[prev]) {
            $sel.val('');
        }
        if ($sel.hasClass('select2-hidden-accessible')) {
            $sel.trigger('change.select2');
        }
    }

    function getIssueTakeOptions(unit) {
        const structure = unit.take_structure;
        if (structure && structure.take_options && structure.take_options.length) {
            return structure.take_options;
        }
        return unit.take_options || [];
    }

    // One choice per unit name (Box, Piece, Dozen...). Each stock label can give at most one take.
    function buildIssueUnitChoices(itemID) {
        const units = availableStockList.filter(u => String(u.itemID) === String(itemID));
        const byKey = {};
        units.forEach(function (u) {
            getIssueTakeOptions(u).forEach(function (o) {
                const max = parseFloat(o.max_qty) || 0;
                if (max <= 0) return;
                const label = (o.level === 'full' || !o.label ? (u.leaf_unit_name || 'item') : o.label).trim();
                const key = label.toLowerCase();
                if (!byKey[key]) {
                    byKey[key] = { key: key, label: label, total: 0, parts: [] };
                }
                const choice = byKey[key];
                if (choice.parts.some(p => p.unit === u)) return;
                choice.parts.push({ unit: u, take_key: o.key, max_qty: max });
                choice.total += max;
            });
        });
        return Object.keys(byKey)
            .map(k => byKey[k])
            .sort((a, b) => a.label.localeCompare(b.label));
    }

    // Splits the requested quantity over the labels of one unit, oldest label first.
    function allocateIssue(choice, qty) {
        let left = qty;
        const takes = [];
        choice.parts.forEach(function (p) {
            if (left <= 0) return;
            const take = Math.min(left, p.max_qty);
            takes.push({ stock_unitID: p.unit.stock_unitID, take_key: p.take_key, quantity: take, unit: p.unit });
            left -= take;
        });
        return left > 0 ? null : takes;
    }

    function readIssueQty() {
        const raw = String($('#issueSimpleQty').val()).trim();
        const n = Number(raw);
        return raw !== '' && Number.isInteger(n) && n > 0 ? n : null;
    }

    function getSelectedIssueChoice() {
        const key = $('#issueUnitSelect').val();
        return issueUnitChoices.find(c => c.key === key) || null;
    }

    function getIssueAllocation() {
        const choice = getSelectedIssueChoice();
        const qty = readIssueQty();
        if (!choice || qty === null || qty > choice.total) return null;
        return allocateIssue(choice, qty);
    }

    function setIssueQtyError(message) {
        const $input = $('#issueSimpleQty');
        if (message) {
            $('#issueSimpleQtyError').text(message).show();
            $input.addClass('is-invalid');
        } else {
            $('#issueSimpleQtyError').text('').hide();
            $input.removeClass('is-invalid');
        }
    }

    function checkIssueQtyInput() {
        const choice = getSelectedIssueChoice();
        if (!choice) {
            setIssueQtyError('');
            return;
        }
        const qty = readIssueQty();
        if (qty === null) {
            setIssueQtyError(tr('qty_whole', 'Enter a whole number (1 or more).'));
        } else if (qty > choice.total) {
            setIssueQtyError(tr('max_unit', 'Maximum :n :unit', { n: choice.total, unit: choice.label }));
        } else {
            setIssueQtyError('');
        }
    }

    function renderIssueQty() {
        const choice = getSelectedIssueChoice();
        const $qty = $('#issueSimpleQty');
        setIssueQtyError('');
        if (!choice) {
            $qty.val('').prop('disabled', true).removeAttr('max');
            $('#issueSimpleQtyLabel').html(escapeHtml(i18n.quantity || 'Quantity') + ' <span class="text-danger">*</span>');
            $('#issueSimpleQtyHint').text(issueUnitChoices.length
                ? tr('pick_unit_first', 'Choose a unit first.')
                : tr('pick_item_first', 'Choose an item first.'));
        } else {
            let qty = readIssueQty();
            if (qty === null) qty = 1;
            if (qty > choice.total) qty = choice.total;
            $qty.val(qty).prop('disabled', false).attr('max', choice.total);
            $('#issueSimpleQtyLabel').html(escapeHtml(tr('quantity_of', 'Quantity (:unit)', { unit: choice.label })) + ' <span class="text-danger">*</span>');
            $('#issueSimpleQtyHint').text(tr('max_unit', 'Maximum :n :unit', { n: choice.total, unit: choice.label }));
        }
        updateIssueButton();
    }

    function renderIssueUnitChoices() {
        const itemID = $('#issueItemSelect').val();
        issueUnitChoices = itemID ? buildIssueUnitChoices(itemID) : [];
        const $unit = $('#issueUnitSelect').empty();
        if (!issueUnitChoices.length) {
            $unit.append($('<option>', { value: '', text: tr('pick_item_first', 'Choose an item first.') }));
            $unit.prop('disabled', true);
        } else {
            $unit.append($('<option>', { value: '', text: tr('choose_unit', 'Choose unit (Box, Piece...)') }));
            issueUnitChoices.forEach(function (c) {
                $unit.append($('<option>', {
                    value: c.key,
                    text: tr('unit_available_fmt', ':unit (:n available)', { unit: c.label, n: c.total }),
                }));
            });
            $unit.prop('disabled', false);
        }
        $unit.val('');
        renderIssueQty();
    }

    function updateIssueButton() {
        const alloc = getIssueAllocation();
        const needsReturn = !!alloc && alloc.some(t => t.unit.requisition_status === 'can_return');
        $('#issueExpectedReturnSection').toggle(needsReturn);
        const returnOk = !needsReturn || !!$('#issueExpectedReturnDate').val();
        $('#btnIssueItem').prop('disabled', !(alloc && returnOk));
    }

    function resetIssueForm() {
        $('#issueCategoryFilter').val('');
        $('#issueItemSelect').empty().append('<option value="">' + (i18n.select_item_ph || 'Search or select item in stock...') + '</option>');
        $('#issueExpectedReturnSection').hide();
        $('#issueExpectedReturnDate').val('');
        $('#issueNotes').val('');
        $('#btnIssueItem').prop('disabled', true);
        populateIssueItemSelect();
        renderIssueUnitChoices();
    }

    // Bound on DOM ready: global.min.js replaces window.$ after this script runs,
    // and select2 triggers change via the final jQuery instance.
    function bindIssueEvents() {
        $('#issueCategoryFilter').on('change', function () {
            populateIssueItemSelect();
            $('#issueItemSelect').val('').trigger('change');
        });
        $('#issueItemSelect').on('change', function () {
            $('#issueSimpleQty').val('');
            renderIssueUnitChoices();
        });
        $('#issueUnitSelect').on('change', function () {
            renderIssueQty();
        });
        $('#issueSimpleQty').on('input change', function () {
            checkIssueQtyInput();
            updateIssueButton();
        });
        $('#issueExpectedReturnDate').on('change', updateIssueButton);

        $('#issueItemForm').on('submit', async function (e) {
            e.preventDefault();
            checkIssueQtyInput();
            const alloc = getIssueAllocation();
            if (!alloc) {
                showAlert(tr('check_qty', 'Choose an item, a unit and a valid quantity.'), 'danger');
                return;
            }
            const needsReturn = alloc.some(t => t.unit.requisition_status === 'can_return');
            if (needsReturn && !$('#issueExpectedReturnDate').val()) {
                showAlert(tr('return_date_required', 'Choose the expected return date.'), 'danger');
                return;
            }
            try {
                const payload = {
                    issues: alloc.map(t => ({
                        stock_unitID: t.stock_unitID,
                        take_key: t.take_key,
                        quantity: t.quantity,
                    })),
                    notes: $('#issueNotes').val() || null,
                };
                if (needsReturn) {
                    payload.expected_return_date = $('#issueExpectedReturnDate').val();
                }
                const json = await postJson(portalStoreUrl, payload);
                resetIssueForm();
                if (window.bootstrap && bootstrap.Modal) {
                    const modalEl = document.getElementById('requestItemModal');
                    if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                } else {
                    $('#requestItemModal').modal('hide');
                }
                if (typeof window.onPortalRequestSubmitted === 'function') {
                    window.onPortalRequestSubmitted(json);
                }
                showAlert(json.message, 'success');
            } catch (err) {
                showAlert(err.message, 'danger');
            }
        });
    }

    $(function () {
        bindIssueEvents();
        resetIssueForm();
        $('#requestItemModal').on('show.bs.modal', function () {
            resetIssueForm();
            initIssueSelect2();
        });
        $('#requestItemModal').on('hidden.bs.modal', function () {
            resetIssueForm();
        });
    });
})();
</script>
