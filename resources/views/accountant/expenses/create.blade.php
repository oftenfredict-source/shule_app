@extends('layouts.admin_corp')
@section('title', 'Record Expense - ShuleXpert')
@section('page_title', 'Record Expense')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-exp-create,
    .sx-exp-create .btn,
    .sx-exp-create .form-control,
    .sx-exp-create .form-select,
    .sx-exp-create .form-check-label {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-exp-create .fa { font-family: FontAwesome !important; }
    .sx-exp-create,
    .sx-exp-create label,
    .sx-exp-create p,
    .sx-exp-create small,
    .sx-exp-create .text-muted,
    .sx-exp-create strong,
    .sx-exp-create h2 { color: #000; }
    .sx-exp-create .btn,
    .sx-exp-create .form-control,
    .sx-exp-create .form-select { border-radius: 0 !important; }

    .sx-exp-toolbar,
    .sx-exp-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-exp-toolbar { padding: 1rem 1.15rem; }
    .sx-exp-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-exp-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-exp-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-exp-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-exp-panel-body { padding: 1.15rem 1.25rem 1.35rem; }

    .sx-exp-create .btn-primary-custom,
    .sx-exp-create .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-exp-create .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-exp-create label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
        display: block;
        color: #000;
    }
    .sx-exp-create .form-control,
    .sx-exp-create .form-select,
    .sx-exp-create textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-exp-create .form-check-label {
        text-transform: none;
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 0;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-right: 1.25rem;
        margin-bottom: 0;
        cursor: pointer;
    }
    .sx-exp-create .form-check-input {
        margin-top: 0;
    }
    .sx-exp-create .sx-field {
        margin-bottom: 1rem;
    }
    .sx-exp-create .sx-voucher-preview {
        font-weight: 700;
        color: #940000 !important;
        margin: 0;
    }
    .sx-exp-create .sx-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f0e4e4;
    }
    .swal2-container { z-index: 30000 !important; }
</style>
@endpush

@section('content')
<div class="sx-exp-create">
    <div class="sx-exp-toolbar">
        <div class="sx-exp-toolbar-row">
            <div>
                <h2 class="section-title">New Expense Entry</h2>
                <p class="section-hint">Record a petty cash or payment voucher expense.</p>
            </div>
            <div class="sx-exp-btns">
                <a href="{{ route('accountant.expense_categories.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-cogs"></i> Categories
                </a>
                <a href="{{ route('accountant.expenses.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-list"></i> Back to Expenses
                </a>
            </div>
        </div>
    </div>

    <div class="sx-exp-panel">
        <div class="sx-exp-panel-body">
            <form action="{{ route('accountant.expenses.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="date">Date</label>
                            <input type="date" id="date" name="date" value="{{ date('Y-m-d') }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="expense_category">Expense Category</label>
                            <select name="expense_category" id="expense_category" class="form-select" required>
                                <option value="">Please select</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category['name'] }}" data-remaining="{{ $category['remaining'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="sx-field">
                            <label>Voucher Type</label>
                            <div>
                                <label for="voucher_petty" class="form-check-label">
                                    <input type="radio" id="voucher_petty" name="voucher_type" value="Petty Cash Voucher" class="form-check-input" checked onchange="toggleAccountOptions()">
                                    Petty Cash Voucher
                                </label>
                                <label for="voucher_payment" class="form-check-label">
                                    <input type="radio" id="voucher_payment" name="voucher_type" value="Payment Voucher" class="form-check-input" onchange="toggleAccountOptions()">
                                    Payment Voucher
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="payment_account">Payment Account</label>
                            <select name="payment_account" id="payment_account" class="form-select" required>
                                <option value="Cash">Cash</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label>Voucher Number</label>
                            <p class="sx-voucher-preview" id="voucher_preview">{{ $voucherPreview }}</p>
                            <small class="text-muted">Auto-generated by system</small>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="sx-field">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" rows="3" placeholder="Enter expense details..." class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="amount">Amount</label>
                            <input type="number" id="amount" name="amount" placeholder="0.00" class="form-control" required min="1" step="0.01">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="attachment">Attachment (Optional)</label>
                            <input type="file" id="attachment" name="attachment" class="form-control">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="sx-field" style="border: 1px solid #f0e4e4; padding: 1rem; background: #fffaf9;">
                            <label for="is_transport" class="form-check-label" style="text-transform: none; letter-spacing: 0; font-size: 0.95rem;">
                                <input type="checkbox" id="is_transport" name="is_transport" value="1" class="form-check-input" {{ old('is_transport') ? 'checked' : '' }} onchange="toggleTransportLink()">
                                Link as Transport Expense
                            </label>
                            <small class="text-muted d-block" style="margin: 0.35rem 0 0.85rem;">
                                Marks this expense for Transport Reports. Optionally attach a route or vehicle.
                            </small>
                            <div id="transport_link_fields" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="sx-field mb-0">
                                            <label for="transport_route_id">Transport Route (Optional)</label>
                                            <select name="transport_route_id" id="transport_route_id" class="form-select">
                                                <option value="">— All / General —</option>
                                                @foreach(($transportRoutes ?? []) as $route)
                                                    <option value="{{ $route->id }}" {{ (string) old('transport_route_id') === (string) $route->id ? 'selected' : '' }}>
                                                        {{ $route->name }}@if($route->code) ({{ $route->code }})@endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="sx-field mb-0">
                                            <label for="transport_vehicle_id">Vehicle (Optional)</label>
                                            <select name="transport_vehicle_id" id="transport_vehicle_id" class="form-select">
                                                <option value="">— Not specified —</option>
                                                @foreach(($transportVehicles ?? []) as $vehicle)
                                                    <option value="{{ $vehicle->id }}" {{ (string) old('transport_vehicle_id') === (string) $vehicle->id ? 'selected' : '' }}>
                                                        {{ $vehicle->plate_number }}@if($vehicle->name) — {{ $vehicle->name }}@endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sx-form-actions">
                    <button type="submit" class="btn btn-primary-custom btn-sm">
                        <i class="fa fa-check"></i> Submit
                    </button>
                    <button type="reset" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-undo"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleTransportLink() {
        var checked = document.getElementById('is_transport').checked;
        var fields = document.getElementById('transport_link_fields');
        if (fields) {
            fields.style.display = checked ? 'block' : 'none';
        }
        if (!checked) {
            var routeSelect = document.getElementById('transport_route_id');
            var vehicleSelect = document.getElementById('transport_vehicle_id');
            if (routeSelect) routeSelect.value = '';
            if (vehicleSelect) vehicleSelect.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const amountInput = document.getElementById('amount');
        const categorySelect = document.getElementById('expense_category');

        function checkBudget() {
            const amount = parseFloat(amountInput.value);
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];

            if (!selectedOption.value || isNaN(amount)) return;

            const remaining = parseFloat(selectedOption.getAttribute('data-remaining'));

            if (!isNaN(remaining) && amount > remaining) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Budget Low!',
                    text: 'The entered amount (' + amount.toLocaleString() + ') exceeds the remaining budget (' + remaining.toLocaleString() + ') for ' + selectedOption.text + '.',
                    confirmButtonColor: '#ffc107',
                    confirmButtonText: 'OK, I Understand'
                });
            }
        }

        amountInput.addEventListener('change', checkBudget);
        categorySelect.addEventListener('change', checkBudget);
        toggleTransportLink();
    });

    function toggleAccountOptions() {
        var voucherType = document.querySelector('input[name="voucher_type"]:checked').value;
        var accountSelect = document.getElementById('payment_account');
        var voucherPreview = document.getElementById('voucher_preview');
        var currentYear = new Date().getFullYear();

        accountSelect.innerHTML = '';

        if (voucherType === 'Petty Cash Voucher') {
            var option = document.createElement('option');
            option.value = 'Cash';
            option.text = 'Cash';
            option.selected = true;
            accountSelect.add(option);
            voucherPreview.innerText = "PCV-" + currentYear + "-XXX";
        } else {
            var accounts = ['CRDB', 'NMB', 'NBC', 'Mobile Money'];
            accounts.forEach(function(acc) {
                var option = document.createElement('option');
                option.value = 'Bank - ' + acc;
                option.text = 'Bank - ' + acc;
                accountSelect.add(option);
            });
            voucherPreview.innerText = "PV-" + currentYear + "-XXX";
        }
    }
</script>
@endpush
