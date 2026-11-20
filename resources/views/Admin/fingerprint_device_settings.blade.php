@extends(($user_type == 'Admin' || $user_type == 'Staff') ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Fingerprint Device Settings - ShuleXpert')
@section('page_title', 'Fingerprint Devices')
@section('page_breadcrumb', 'Settings')
@section('content')

<style>
    .sx-fp-page,
    .sx-fp-page .btn,
    .sx-fp-page .form-control,
    .sx-fp-page .form-select,
    .sx-fp-page .table,
    .sx-fp-modal,
    .sx-fp-modal .btn,
    .sx-fp-modal .form-control,
    .sx-fp-modal .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-fp-page .fa,
    .sx-fp-modal .fa { font-family: FontAwesome !important; }
    .sx-fp-page,
    .sx-fp-page label,
    .sx-fp-page p,
    .sx-fp-page small,
    .sx-fp-page .text-muted,
    .sx-fp-page strong,
    .sx-fp-page h2,
    .sx-fp-page h3,
    .sx-fp-page h5,
    .sx-fp-page td,
    .sx-fp-page th { color: #000; }
    .sx-fp-page .btn,
    .sx-fp-page .form-control,
    .sx-fp-page .form-select,
    .sx-fp-page .card,
    .sx-fp-page .alert,
    .sx-fp-page .badge,
    .sx-fp-page .nav-tabs .nav-link,
    .sx-fp-modal .btn,
    .sx-fp-modal .form-control,
    .sx-fp-modal .form-select,
    .sx-fp-modal .modal-content,
    .sx-fp-modal .badge { border-radius: 0 !important; }

    .sx-fp-toolbar,
    .sx-fp-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-fp-toolbar { padding: 1rem 1.15rem; }
    .sx-fp-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-fp-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-fp-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-fp-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-fp-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 0.75rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid #f0e4e4;
    }
    .sx-fp-panel-head strong { font-size: 0.95rem; font-weight: 700; color: #000 !important; }
    .sx-fp-panel-head > strong > i { color: #940000; }
    .sx-fp-panel-body { padding: 1rem 1.15rem 1.25rem; }

    .bg-primary-custom { background-color: #940000 !important; color: #fff !important; }
    .text-primary-custom { color: #940000 !important; }
    .btn-primary-custom, .sx-fp-page .btn-primary {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
        border-radius: 0; font-weight: 700;
    }
    .btn-primary-custom:hover, .sx-fp-page .btn-primary:hover {
        background: #7a0000 !important; border-color: #7a0000 !important; color: #fff !important;
    }
    .sx-fp-page .btn-secondary,
    .sx-fp-modal .btn-secondary {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important;
        border-radius: 0 !important; font-weight: 700;
    }
    .sx-fp-page .btn-secondary:hover,
    .sx-fp-modal .btn-secondary:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-fp-page .form-control:focus,
    .sx-fp-page .form-select:focus,
    .sx-fp-modal .form-control:focus,
    .sx-fp-modal .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.18);
    }
    .sx-fp-page .table thead th {
        background: #fafafa !important; color: #000 !important; border-color: #eee !important;
        font-weight: 700; white-space: nowrap;
    }
    .sx-fp-page .table td { vertical-align: middle; border-color: #eee; }
    .sx-fp-page .alert {
        border: 1px solid #f0e4e4 !important;
        background: #fff5f5 !important;
        color: #000 !important;
        border-radius: 0 !important;
    }

    .sx-fp-page .nav-tabs { border-bottom: 1px solid #f0e4e4; gap: 0.25rem; display: flex; width: 100%; }
    .sx-fp-page .fp-tabs-two .nav-item { flex: 1; }
    .sx-fp-page .fp-tabs-two .nav-link { width: 100%; text-align: center; }
    .sx-fp-page .nav-tabs .nav-link {
        border: 1px solid #ddd !important; background: #fff !important; color: #000 !important;
        font-weight: 700; margin-bottom: -1px;
    }
    .sx-fp-page .nav-tabs .nav-link:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .sx-fp-page .nav-tabs .nav-link.active {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
    }

    .device-view-toggle .btn {
        background: #fff !important; border: 1px solid #ddd !important; color: #000 !important; min-width: 64px;
    }
    .device-view-toggle .btn:hover {
        border-color: #940000 !important; color: #940000 !important; background: #fff5f5 !important;
    }
    .device-view-toggle .btn.active {
        background: #940000 !important; border-color: #940000 !important; color: #fff !important;
    }

    .device-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 0.85rem;
        margin-top: 1rem;
    }
    .device-card {
        border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        padding: 1rem; background: #fff; position: relative;
    }
    .device-card:hover { background: #fff5f5; }
    .device-card-header {
        display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;
    }
    .device-card h5 { margin: 0; color: #000; font-weight: 800; flex: 1; }
    .device-card .meta { font-size: 13px; color: #000; margin-bottom: 4px; }
    .device-card .meta strong { color: #940000; }
    .device-status-active { color: #940000; font-weight: 800; }
    .device-status-inactive { color: #666; font-weight: 700; }

    .device-dots-btn {
        background: transparent; border: none; padding: 4px 8px; line-height: 1; color: #940000;
    }
    .device-dots-btn:hover, .device-dots-btn:focus { background: #fff5f5; outline: none; box-shadow: none; }
    .device-dots {
        display: inline-flex; flex-direction: column; gap: 3px; align-items: center; justify-content: center; width: 18px;
    }
    .device-dots span {
        display: block; width: 4px; height: 4px; border-radius: 50%; background: #940000;
    }
    .device-actions-menu {
        display: none; position: absolute; right: 0; top: calc(100% + 4px); z-index: 1050;
        background: #fff; border: 1px solid #f0e4e4; box-shadow: 0 4px 12px rgba(148,0,0,0.08);
        min-width: 140px; padding: 4px 0;
    }
    .device-actions-menu.show { display: block; }
    .device-actions-menu .dropdown-item {
        display: block; width: 100%; text-align: left; border: none; background: transparent;
        padding: 8px 16px; cursor: pointer; color: #000; font-size: 14px; font-weight: 600;
    }
    .device-actions-menu .dropdown-item:hover { background: #fff5f5; color: #940000; }
    .device-actions-menu .dropdown-item.text-danger { color: #940000 !important; }
    .device-actions-menu .dropdown-item i { width: 18px; margin-right: 8px; color: #940000; text-align: center; }
    .device-row-actions { position: relative; text-align: center; }

    #deviceModal .modal-body { position: relative; }
    .device-form-ajax-loading {
        position: absolute; inset: 0; z-index: 10; background: rgba(255,255,255,0.88);
        display: none; align-items: center; justify-content: center;
    }
    .device-form-ajax-loading-inner { text-align: center; color: #940000; font-weight: 700; }
    .device-form-ajax-loading .spinner-border {
        color: #940000 !important; border-color: #940000; border-right-color: transparent;
    }

    .result { margin-top: 20px; padding: 15px; display: none; border: 1px solid #f0e4e4; }
    .result.show { display: block; }
    .result.success { background: #fff5f5; border-color: #f0e4e4; color: #000; }
    .result.error { background: #fff5f5; border-color: #f0e4e4; color: #940000; }
    .result.info { background: #fff5f5; border-color: #f0e4e4; color: #000; }
    #testerDeviceSelect, .select2-container { width: 100% !important; }

    .swal2-container { z-index: 30000 !important; }
    .sx-fp-modal { z-index: 1080 !important; }
    .sx-fp-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem); margin: 0.75rem auto;
        display: flex; align-items: flex-start;
    }
    .sx-fp-modal .modal-content {
        border: 0 !important; border-radius: 0 !important;
        border-top: 4px solid #940000 !important;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18) !important;
        max-height: calc(100vh - 1.5rem); width: 100%;
        display: flex !important; flex-direction: column; overflow: hidden;
        background: #fff !important; color: #000 !important;
    }
    .sx-fp-modal .modal-header {
        background: #fff !important; color: #000 !important;
        border-bottom: 1px solid #f0e4e4 !important;
        align-items: flex-start; padding: 1rem 1.25rem; flex: 0 0 auto;
    }
    .sx-fp-modal .sx-reg-kicker {
        font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em;
        text-transform: uppercase; color: #940000 !important; margin-bottom: 0.2rem;
    }
    .sx-fp-modal .modal-title { color: #000 !important; font-weight: 700; font-size: 1.05rem; margin: 0; }
    .sx-fp-modal .btn-close { color: #000 !important; opacity: 1; }
    .sx-fp-modal .modal-body {
        flex: 1 1 auto; overflow-y: auto !important; min-height: 0;
        background: #fcfcfc !important; color: #000 !important; padding: 1.15rem 1.25rem;
    }
    .sx-fp-modal .modal-footer {
        flex: 0 0 auto !important; background: #fff !important;
        border-top: 1px solid #f0e4e4 !important;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
        padding: 0.85rem 1.25rem !important; gap: 0.5rem;
        display: flex !important; flex-wrap: wrap; justify-content: flex-end;
    }
</style>

<div class="sx-fp-page fp-settings">
    <div class="sx-fp-toolbar">
        <div class="sx-fp-toolbar-row">
            <div>
                <h2 class="section-title">Fingerprint Device Settings</h2>
                <p class="section-hint">Register and manage school biometric devices.</p>
            </div>
            <div class="sx-fp-btns">
                <a href="{{ route('zkteco.devices.school_sync_guide_pdf') }}" class="btn btn-secondary btn-sm" target="_blank">
                    <i class="fa fa-file-pdf"></i> Pakua Mwongozo UF200-S (PDF)
                </a>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs fp-tabs-two" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" data-toggle="tab" data-bs-toggle="tab" href="#schoolDevices" data-bs-target="#schoolDevices" role="tab">Devices</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" data-toggle="tab" data-bs-toggle="tab" href="#deviceTester" data-bs-target="#deviceTester" role="tab">Device Tester</a>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <div class="tab-pane fade show active" id="schoolDevices" role="tabpanel">
            <div class="sx-fp-panel">
                <div class="sx-fp-panel-head">
                    <strong><i class="fa fa-server"></i> School Fingerprint Devices</strong>
                    <button type="button" class="btn btn-primary-custom btn-sm" onclick="openDeviceModal()">Register New Device</button>
                </div>
                <div class="sx-fp-panel-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap:10px;">
                        <input type="text" id="deviceSearchInput" class="form-control flex-grow-1" style="min-width:200px;" placeholder="Search devices by label, IP, brand...">
                        <div class="btn-group device-view-toggle" role="group">
                            <button type="button" class="btn active" id="deviceListViewBtn" onclick="setDeviceView('list')">List</button>
                            <button type="button" class="btn" id="deviceGridViewBtn" onclick="setDeviceView('grid')">Grid</button>
                        </div>
                    </div>

                    <div id="devicesListView">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-0 fp-devices-table">
                                <thead>
                                    <tr>
                                        <th>Label</th>
                                        <th>Brand</th>
                                        <th>IP Address</th>
                                        <th>Status</th>
                                        <th style="width:70px;text-align:center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="devicesTableBody">
                                    <tr><td colspan="5" class="text-center">Loading devices...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div id="devicesGridView" class="device-grid" style="display:none;"></div>
                    <div id="devicesEmptyState" class="alert alert-info mt-3 mb-0" style="display:none;">
                        No devices registered yet. Click <strong>Register New Device</strong> to add one.
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="deviceTester" role="tabpanel">
            <div class="sx-fp-panel">
                <div class="sx-fp-panel-head">
                    <strong><i class="fa fa-plug"></i> Device Tester</strong>
                </div>
                <div class="sx-fp-panel-body">
                    <div class="alert alert-info">
                        Select a registered school device. Connection details load from the database.
                        <br>ShuleXpert server: <code>{{ request()->getSchemeAndHttpHost() }}</code>
                        <br>Fingerprint device port is usually <code>4370</code>.
                        <br><strong>Live hosting:</strong> Test Connection will not reach LAN IPs (e.g. <code>192.168.x.x</code>). Use school PC (Laragon) for UF200-S sync.
                        <a href="{{ route('zkteco.devices.school_sync_guide_pdf') }}" target="_blank" class="alert-link"><strong>PDF guide</strong></a>
                    </div>

                    <form id="deviceForm">
                        <div class="form-group">
                            <label for="testerDeviceSelect"><strong>Select Device</strong></label>
                            <select id="testerDeviceSelect" class="form-control">
                                <option value="">-- Select a registered device --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="ip"><strong>Device IP Address</strong></label>
                            <input type="text" id="ip" name="ip" class="form-control" readonly>
                        </div>
                        <div class="form-group">
                            <label for="port"><strong>Port</strong></label>
                            <input type="number" id="port" name="port" class="form-control" readonly>
                        </div>
                        <div class="form-group">
                            <label for="password"><strong>Comm Key (Password)</strong></label>
                            <input type="text" id="password" name="password" class="form-control" readonly>
                        </div>
                        <div class="sx-fp-btns mt-3">
                            <button type="button" class="btn btn-primary-custom" onclick="testConnection()">Test Connection</button>
                            <button type="button" class="btn btn-secondary" onclick="getDeviceInfo()">Get Device Info</button>
                            <button type="button" class="btn btn-secondary" onclick="getAttendance()">Get Attendance</button>
                        </div>
                    </form>

                    <div id="loading" class="text-center" style="display:none; margin-top: 20px;">
                        <p class="mb-0">Connecting to device...</p>
                    </div>
                    <div id="result" style="margin-top: 20px; display:none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-fp-modal" id="deviceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fingerprint</div>
                    <h5 class="modal-title" id="deviceModalTitle">Register New Device</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="deviceModalBody">
                <div id="deviceFormAjaxLoading" class="device-form-ajax-loading" aria-hidden="true">
                    <div class="device-form-ajax-loading-inner">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mb-0 mt-2" id="deviceFormLoadingText">Saving device...</p>
                    </div>
                </div>
                <form id="deviceRegisterForm">
                    <input type="hidden" id="deviceFormId" value="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceLabel"><strong>Device Label</strong> <span class="text-danger">*</span></label>
                                <input type="text" id="deviceLabel" class="form-control" maxlength="120" placeholder="e.g. Students Gate, DEV A" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceBrand"><strong>Brand</strong> <span class="text-danger">*</span></label>
                                <select id="deviceBrand" class="form-control" required>
                                    <option value="ZKTeco" selected>ZKTeco</option>
                                    <option value="Anviz">Anviz</option>
                                    <option value="Suprema">Suprema</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceIp"><strong>IP Address</strong> <span class="text-danger">*</span></label>
                                <input type="text" id="deviceIp" class="form-control" placeholder="192.168.100.108" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="devicePort"><strong>Port</strong> <span class="text-danger">*</span></label>
                                <input type="number" id="devicePort" class="form-control" value="4370" min="1" max="65535" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceCommKey"><strong>Comm Key</strong></label>
                                <input type="text" id="deviceCommKey" class="form-control" value="0" maxlength="16">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceUsageType"><strong>Usage / Category</strong></label>
                                <select id="deviceUsageType" class="form-control">
                                    <option value="">General</option>
                                    <option value="students">Students</option>
                                    <option value="teachers">Teachers</option>
                                    <option value="staff">Staff</option>
                                    <option value="classroom">Classroom</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceLocation"><strong>Location</strong></label>
                                <input type="text" id="deviceLocation" class="form-control" maxlength="150" placeholder="e.g. Main Gate, Block A">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceSerial"><strong>Serial Number</strong></label>
                                <input type="text" id="deviceSerial" class="form-control" maxlength="80">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="deviceStatus"><strong>Status</strong></label>
                                <select id="deviceStatus" class="form-control">
                                    <option value="active" selected>Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label for="deviceNotes"><strong>Notes</strong></label>
                                <textarea id="deviceNotes" class="form-control" rows="2" maxlength="2000"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelDeviceBtn" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary-custom" id="saveDeviceBtn" onclick="saveDevice()">Save Device</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade sx-fp-modal" id="deviceViewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Fingerprint</div>
                    <h5 class="modal-title">Device Details</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="deviceViewBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    const deviceRoutes = {
        index: '{{ route("zkteco.devices.index") }}',
        store: '{{ route("zkteco.devices.store") }}',
        show: '{{ url("zkteco/devices") }}',
        update: '{{ url("zkteco/devices") }}',
        destroy: '{{ url("zkteco/devices") }}'
    };

    let schoolDevices = [];
    let deviceViewMode = 'list';
    let deviceModalMode = 'create';

    function getCSRFToken() {
        const token = document.querySelector('meta[name="csrf-token"]');
        return token ? token.getAttribute('content') : '';
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatUsageType(value) {
        if (!value) return 'General';
        return value.charAt(0).toUpperCase() + value.slice(1);
    }

    function getFilteredDevices() {
        const q = (document.getElementById('deviceSearchInput')?.value || '').trim().toLowerCase();
        if (!q) return schoolDevices;
        return schoolDevices.filter(function (d) {
            return [d.label, d.brand, d.ip, d.usage_type, d.location, d.status]
                .join(' ')
                .toLowerCase()
                .includes(q);
        });
    }

    function setDeviceView(mode) {
        deviceViewMode = mode;
        document.getElementById('deviceListViewBtn').classList.toggle('active', mode === 'list');
        document.getElementById('deviceGridViewBtn').classList.toggle('active', mode === 'grid');
        document.getElementById('devicesListView').style.display = mode === 'list' ? 'block' : 'none';
        document.getElementById('devicesGridView').style.display = mode === 'grid' ? 'grid' : 'none';
        renderDevices();
    }

    function deviceActionsMenu(id) {
        return '<div class="dropdown device-row-actions">' +
            '<button type="button" class="btn btn-sm device-dots-btn" title="Actions" onclick="toggleDeviceActionsMenu(event, this)">' +
                '<span class="device-dots"><span></span><span></span><span></span></span>' +
            '</button>' +
            '<div class="dropdown-menu dropdown-menu-right device-actions-menu">' +
                '<button type="button" class="dropdown-item" onclick="closeDeviceActionMenus(); viewDevice(' + id + ')"><i class="fa fa-eye"></i> View</button>' +
                '<button type="button" class="dropdown-item" onclick="closeDeviceActionMenus(); openDeviceModal(' + id + ')"><i class="fa fa-pencil"></i> Edit</button>' +
                '<button type="button" class="dropdown-item text-danger" onclick="closeDeviceActionMenus(); deleteDevice(' + id + ')"><i class="fa fa-trash"></i> Delete</button>' +
            '</div>' +
        '</div>';
    }

    function closeDeviceActionMenus() {
        document.querySelectorAll('.device-actions-menu.show').forEach(function (menu) {
            menu.classList.remove('show');
        });
    }

    function toggleDeviceActionsMenu(event, button) {
        event.preventDefault();
        event.stopPropagation();
        const menu = button.nextElementSibling;
        const willOpen = !menu.classList.contains('show');
        closeDeviceActionMenus();
        if (willOpen) {
            menu.classList.add('show');
        }
    }

    function renderDevices() {
        const devices = getFilteredDevices();
        const tbody = document.getElementById('devicesTableBody');
        const grid = document.getElementById('devicesGridView');
        const empty = document.getElementById('devicesEmptyState');

        if (!devices.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No devices found.</td></tr>';
            grid.innerHTML = '';
            empty.style.display = schoolDevices.length ? 'none' : 'block';
            return;
        }

        empty.style.display = 'none';

        tbody.innerHTML = devices.map(function (d) {
            const statusClass = d.status === 'active' ? 'device-status-active' : 'device-status-inactive';
            return '<tr>' +
                '<td>' + escapeHtml(d.label) + '</td>' +
                '<td>' + escapeHtml(d.brand) + '</td>' +
                '<td>' + escapeHtml(d.ip) + '</td>' +
                '<td class="' + statusClass + '">' + escapeHtml(d.status) + '</td>' +
                '<td>' + deviceActionsMenu(d.id) + '</td>' +
            '</tr>';
        }).join('');

        grid.innerHTML = devices.map(function (d) {
            const statusClass = d.status === 'active' ? 'device-status-active' : 'device-status-inactive';
            return '<div class="device-card">' +
                '<div class="device-card-header">' +
                    '<h5>' + escapeHtml(d.label) + '</h5>' +
                    deviceActionsMenu(d.id) +
                '</div>' +
                '<div class="meta"><strong>Brand:</strong> ' + escapeHtml(d.brand) + '</div>' +
                '<div class="meta"><strong>IP:</strong> ' + escapeHtml(d.ip) + ':' + escapeHtml(d.port) + '</div>' +
                '<div class="meta"><strong>Status:</strong> <span class="' + statusClass + '">' + escapeHtml(d.status) + '</span></div>' +
                '<div class="meta"><strong>Usage:</strong> ' + escapeHtml(formatUsageType(d.usage_type)) + '</div>' +
            '</div>';
        }).join('');
    }

    function populateTesterDeviceSelect() {
        const $select = $('#testerDeviceSelect');
        const current = $select.val();
        $select.empty().append('<option value="">-- Select a registered device --</option>');

        schoolDevices.filter(function (d) { return d.status === 'active'; }).forEach(function (d) {
            const text = d.label + ' (' + d.ip + ')';
            $select.append('<option value="' + d.id + '">' + escapeHtml(text) + '</option>');
        });

        if ($select.hasClass('select2-hidden-accessible')) {
            $select.val(current).trigger('change');
            } else {
            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Search and select a device'
            });
            $select.val(current).trigger('change');
        }
    }

    function applySelectedTesterDevice() {
        const id = $('#testerDeviceSelect').val();
        const device = schoolDevices.find(function (d) { return String(d.id) === String(id); });

        document.getElementById('ip').value = device ? device.ip : '';
        document.getElementById('port').value = device ? device.port : '';
        document.getElementById('password').value = device ? (device.comm_key || '0') : '';
    }

    async function loadSchoolDevices() {
        try {
            const response = await fetch(deviceRoutes.index, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!data.success) throw new Error(data.message || 'Failed to load devices');

            schoolDevices = data.devices || [];
            renderDevices();
            populateTesterDeviceSelect();
        } catch (error) {
            document.getElementById('devicesTableBody').innerHTML =
                '<tr><td colspan="5" class="text-center text-danger">' + escapeHtml(error.message) + '</td></tr>';
        }
    }

    function resetDeviceForm() {
        document.getElementById('deviceFormId').value = '';
        document.getElementById('deviceLabel').value = '';
        document.getElementById('deviceBrand').value = 'ZKTeco';
        document.getElementById('deviceIp').value = '';
        document.getElementById('devicePort').value = '4370';
        document.getElementById('deviceCommKey').value = '0';
        document.getElementById('deviceUsageType').value = '';
        document.getElementById('deviceLocation').value = '';
        document.getElementById('deviceSerial').value = '';
        document.getElementById('deviceStatus').value = 'active';
        document.getElementById('deviceNotes').value = '';
    }

    function fillDeviceForm(device) {
        document.getElementById('deviceFormId').value = device.id;
        document.getElementById('deviceLabel').value = device.label || '';
        document.getElementById('deviceBrand').value = device.brand || 'ZKTeco';
        document.getElementById('deviceIp').value = device.ip || '';
        document.getElementById('devicePort').value = device.port || 4370;
        document.getElementById('deviceCommKey').value = device.comm_key || '0';
        document.getElementById('deviceUsageType').value = device.usage_type || '';
        document.getElementById('deviceLocation').value = device.location || '';
        document.getElementById('deviceSerial').value = device.serial_number || '';
        document.getElementById('deviceStatus').value = device.status || 'active';
        document.getElementById('deviceNotes').value = device.notes || '';
    }

    function collectDevicePayload() {
        return {
            label: document.getElementById('deviceLabel').value.trim(),
            brand: document.getElementById('deviceBrand').value,
            ip: document.getElementById('deviceIp').value.trim(),
            port: parseInt(document.getElementById('devicePort').value, 10) || 4370,
            comm_key: document.getElementById('deviceCommKey').value.trim() || '0',
            usage_type: document.getElementById('deviceUsageType').value || null,
            location: document.getElementById('deviceLocation').value.trim() || null,
            serial_number: document.getElementById('deviceSerial').value.trim() || null,
            status: document.getElementById('deviceStatus').value,
            notes: document.getElementById('deviceNotes').value.trim() || null
        };
    }

    function openDeviceModal(id = null) {
        deviceModalMode = id ? 'edit' : 'create';
        resetDeviceForm();
        setDeviceFormSaving(false);
        document.getElementById('deviceModalTitle').textContent = id ? 'Edit Device' : 'Register New Device';
        const saveBtn = document.getElementById('saveDeviceBtn');
        saveBtn.textContent = id ? 'Update Device' : 'Save Device';
        saveBtn.dataset.defaultHtml = saveBtn.textContent;

        if (id) {
            const device = schoolDevices.find(function (d) { return d.id === id; });
            if (device) fillDeviceForm(device);
        }

        $('#deviceModal').modal('show');
    }

    function setDeviceFormSaving(isSaving) {
        const btn = document.getElementById('saveDeviceBtn');
        const cancelBtn = document.getElementById('cancelDeviceBtn');
        const overlay = document.getElementById('deviceFormAjaxLoading');
        const loadingText = document.getElementById('deviceFormLoadingText');
        const closeBtn = document.querySelector('#deviceModal .close');
        const id = document.getElementById('deviceFormId').value;
        const isUpdate = !!id;
        const savingLabel = isUpdate ? 'Updating device...' : 'Saving device...';
        const btnIdleLabel = isUpdate ? 'Update Device' : 'Save Device';

        if (overlay) {
            overlay.style.display = isSaving ? 'flex' : 'none';
            overlay.setAttribute('aria-hidden', isSaving ? 'false' : 'true');
        }
        if (loadingText) {
            loadingText.textContent = savingLabel;
        }

        document.querySelectorAll('#deviceRegisterForm input, #deviceRegisterForm select, #deviceRegisterForm textarea')
            .forEach(function (el) {
                el.disabled = isSaving;
            });

        if (btn) {
            if (isSaving) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span> ' +
                    (isUpdate ? 'Updating...' : 'Saving...');
            } else {
                btn.disabled = false;
                btn.textContent = btn.dataset.defaultHtml || btnIdleLabel;
            }
        }

        if (cancelBtn) {
            cancelBtn.disabled = isSaving;
        }
        if (closeBtn) {
            closeBtn.disabled = isSaving;
            closeBtn.style.opacity = isSaving ? '0.45' : '1';
        }
    }

    async function saveDevice() {
        const payload = collectDevicePayload();
        if (!payload.label || !payload.ip) {
            alert('Please fill in required fields.');
            return;
        }

        const id = document.getElementById('deviceFormId').value;
        const url = id ? (deviceRoutes.update + '/' + id) : deviceRoutes.store;
        const method = id ? 'PUT' : 'POST';

        setDeviceFormSaving(true);

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCSRFToken(),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Failed to save device');
            }

            $('#deviceModal').modal('hide');
            await loadSchoolDevices();
        } catch (error) {
            alert(error.message);
        } finally {
            setDeviceFormSaving(false);
        }
    }

    async function viewDevice(id) {
        try {
            const response = await fetch(deviceRoutes.show + '/' + id, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!data.success) throw new Error(data.message || 'Failed to load device');

            const d = data.device;
            document.getElementById('deviceViewBody').innerHTML =
                '<table class="table table-sm table-bordered mb-0">' +
                '<tr><th>Label</th><td>' + escapeHtml(d.label) + '</td></tr>' +
                '<tr><th>Brand</th><td>' + escapeHtml(d.brand) + '</td></tr>' +
                '<tr><th>IP Address</th><td>' + escapeHtml(d.ip) + '</td></tr>' +
                '<tr><th>Port</th><td>' + escapeHtml(d.port) + '</td></tr>' +
                '<tr><th>Comm Key</th><td>' + escapeHtml(d.comm_key) + '</td></tr>' +
                '<tr><th>Usage</th><td>' + escapeHtml(formatUsageType(d.usage_type)) + '</td></tr>' +
                '<tr><th>Location</th><td>' + escapeHtml(d.location || '-') + '</td></tr>' +
                '<tr><th>Serial Number</th><td>' + escapeHtml(d.serial_number || '-') + '</td></tr>' +
                '<tr><th>Status</th><td>' + escapeHtml(d.status) + '</td></tr>' +
                '<tr><th>Notes</th><td>' + escapeHtml(d.notes || '-') + '</td></tr>' +
                '</table>';
            $('#deviceViewModal').modal('show');
        } catch (error) {
            alert(error.message);
        }
    }

    async function deleteDevice(id) {
        const device = schoolDevices.find(function (d) { return d.id === id; });
        if (!device) return;
        if (!confirm('Delete device "' + device.label + '"?')) return;

        try {
            const response = await fetch(deviceRoutes.destroy + '/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': getCSRFToken(),
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Failed to delete device');
            }
            await loadSchoolDevices();
            applySelectedTesterDevice();
        } catch (error) {
            alert(error.message);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadSchoolDevices();
        document.getElementById('deviceSearchInput').addEventListener('input', renderDevices);
        document.addEventListener('click', closeDeviceActionMenus);
        $('#testerDeviceSelect').on('change', applySelectedTesterDevice);
        $('a[href="#deviceTester"]').on('shown.bs.tab', function () {
            populateTesterDeviceSelect();
        });
    });

    // Device Tester Functions
    function showLoading(show) {
        var el = document.getElementById('loading');
        if (!el) return;
        el.style.display = show ? 'block' : 'none';
    }

    function showResult(success, message, data = null) {
        const resultDiv = document.getElementById('result');
        if (!resultDiv) return;
        resultDiv.style.display = 'block';
        
        let content = '<div class="alert ' + (success ? 'alert-success' : 'alert-danger') + '">';
        content += '<strong>' + (success ? 'Success' : 'Error') + '</strong><br>';
        content += message;
        content += '</div>';
        
        if (data) {
            content += '<pre class="small" style="background:#f8f9fa; padding:10px; border-radius:4px; margin-top:10px;">' +
                JSON.stringify(data, null, 2) + '</pre>';
        }
        
        resultDiv.innerHTML = content;
    }

    function getFormData() {
        const selectedId = $('#testerDeviceSelect').val();
        if (!selectedId) {
            return null;
        }
        return {
            ip: document.getElementById('ip').value.trim(),
            port: parseInt(document.getElementById('port').value, 10) || 4370,
            password: document.getElementById('password').value.trim() || '0',
            device_id: selectedId
        };
    }

    function requireSelectedDevice() {
        if (!getFormData()) {
            showResult(false, 'Please select a registered device first.');
            return false;
        }
        return true;
    }

    async function testConnection() {
        showLoading(true);
        document.getElementById('result').style.display = 'none';

        const formData = getFormData();
        if (!formData) {
            showResult(false, 'Please select a registered device first.');
            showLoading(false);
            return;
        }
        if (!formData.ip) {
            showResult(false, 'Please enter device IP address');
            showLoading(false);
            return;
        }

        try {
            const controller = new AbortController();
            const timeoutId = setTimeout(function () { controller.abort(); }, 20000);
            
            const response = await fetch('{{ route("test_device_connection") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCSRFToken(),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData),
                signal: controller.signal
            });

            clearTimeout(timeoutId);

            const result = await response.json();

            if (!response.ok && !result.message) {
                showResult(false, 'Request failed (HTTP ' + response.status + ')');
                return;
            }

            if (result.success) {
                let message = 'Device connection successful!';
                if (result.connection_method) {
                    message += ' (' + result.connection_method + ')';
                }
                if (result.device_info) {
                    const info = result.device_info;
                    if (info.device_name) message += '<br><strong>Device:</strong> ' + info.device_name;
                    if (info.serial_number) message += '<br><strong>Serial:</strong> ' + info.serial_number;
                    if (info.firmware_version) message += '<br><strong>Firmware:</strong> ' + info.firmware_version;
                }
                if (result.server_config && result.server_config.server_url) {
                    message += '<br><br><strong>ShuleXpert server:</strong> ' + result.server_config.server_url;
                }
                showResult(true, message, result);
        } else {
                let errMsg = result.message || 'Failed to connect to device';
                if (result.server_config && result.server_config.server_url && errMsg.indexOf('ShuleXpert server') === -1) {
                    errMsg += '<br><br><strong>ShuleXpert server:</strong> ' + result.server_config.server_url;
                }
                showResult(false, errMsg, result);
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                showResult(false, 'Connection test timed out after 20 seconds. Check device IP, port, Comm Key, and that the device is on the same network as this server.');
            } else {
                showResult(false, 'Error: ' + error.message);
            }
        } finally {
            showLoading(false);
        }
    }

    async function getDeviceInfo() {
        if (!requireSelectedDevice()) return;
        showLoading(true);
        document.getElementById('result').classList.remove('show');

        try {
            const formData = getFormData();
            const response = await fetch('{{ route("zkteco.device_info") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCSRFToken(),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();
            showResult(result.success, result.success ? 'Device information retrieved successfully!' : result.message, result);
        } catch (error) {
            showResult(false, 'Error: ' + error.message);
        } finally {
            showLoading(false);
        }
    }

    async function getAttendance() {
        if (!requireSelectedDevice()) return;
        showLoading(true);
        document.getElementById('result').classList.remove('show');

        try {
            const formData = getFormData();
            const response = await fetch('{{ route("zkteco.attendance") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCSRFToken(),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();
            const message = result.success 
                ? `Retrieved ${result.count || 0} attendance record(s)` 
                : result.message;
            showResult(result.success, message, result);
        } catch (error) {
            showResult(false, 'Error: ' + error.message);
        } finally {
            showLoading(false);
        }
    }
</script>
@endpush
