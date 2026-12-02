{{-- Unit & Packaging Setup panel shared by Add / Edit store item modals. $px = 'add' | 'edit' --}}
<div class="unit-pack-panel" id="{{ $px }}UnitPackPanel">
    <div class="unit-pack-title"><i class="fa fa-square" aria-hidden="true"></i> Unit &amp; Packaging Setup</div>

    {{-- Measurement type is no longer chosen by hand: it follows the chosen unit (set by JS). --}}
    <select class="d-none" name="measurement_typeID"
        id="{{ $px === 'add' ? 'itemMeasurementTypeSelect' : 'editItemType' }}">
        <option value="">-</option>
        @foreach($measurementTypes as $type)
            <option value="{{ $type->measurement_typeID }}">{{ $type->type_name }}</option>
        @endforeach
    </select>

    <div id="{{ $px }}UnitReady">
        {{-- Receiving package (purchased as) --}}
        <div class="form-group mb-2">
            <label class="unit-pack-label">Receiving Unit (Purchased as) <span class="text-danger">*</span></label>
            <div class="item-select-field">
                <select class="form-control item-form-select" id="{{ $px }}RecvSelect">
                    <option value="">Select Unit</option>
                </select>
            </div>
            <small class="unit-pack-hint">
                Pick from the units already registered in Measurement Types &amp; Units. Piece stays Piece (= 1). For a Dozen or Box, a conversion appears below to say how many Piece (or Box) are inside.
            </small>
        </div>

        <div id="{{ $px }}RecvPackWrap" class="unit-pack-box mb-3" style="display:none;">
            <div class="form-row">
                <div class="form-group col-md-6 mb-2">
                    <label class="unit-pack-label mb-1">One <span class="recv-pack-name">Package</span> contains <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="{{ $px }}RecvQty" min="0.0001" step="any" placeholder="e.g. 12">
                </div>
                <div class="form-group col-md-6 mb-2">
                    <label class="unit-pack-label mb-1">Counted in <span class="text-danger">*</span></label>
                    <div class="item-select-field">
                        <select class="form-control item-form-select" id="{{ $px }}RecvContentUnit">
                            <option value="">Select Unit</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="small" id="{{ $px }}RecvSummary" style="color:#333 !important;"></div>
        </div>

        {{-- Issuing package (issued as) --}}
        <div id="{{ $px }}IssueBlock" style="display:none;">
            <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="unit-pack-section mb-0">Issuing Package (Issued as) <span class="text-danger">*</span></div>
                <button type="button" class="btn btn-sm btn-outline-danger btn-issue-add" data-px="{{ $px }}" id="{{ $px }}IssueAdd" style="display:none;">
                    <i class="fa fa-plus"></i> Add
                </button>
            </div>
            <div class="form-row unit-pack-issue-head">
                <div class="col-7"><small class="unit-pack-hint mb-0">Issue unit</small></div>
                <div class="col-5"><small class="unit-pack-hint mb-0"><span class="recv-base-name">Stock units</span> in 1 issue unit</small></div>
            </div>
            <div id="{{ $px }}IssueRows"></div>
            <small class="unit-pack-hint d-block" id="{{ $px }}IssueHint">
                How the item is given out. Use + Add to allow more than one.
            </small>
        </div>

        @if($px === 'add')
            <div id="itemUnitChecks" class="d-none"></div>
            <select class="d-none" name="unitIDs[]" id="itemUnitSelect" multiple></select>
            <span class="d-none" id="itemUnitSelectedCount">0 selected</span>
        @endif
    </div>
</div>
