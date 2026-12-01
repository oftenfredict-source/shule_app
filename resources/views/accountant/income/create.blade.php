@extends('layouts.admin_corp')
@section('title', 'Record Income - ShuleXpert')
@section('page_title', 'Record Income')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-inc-create,
    .sx-inc-create .btn,
    .sx-inc-create .form-control,
    .sx-inc-create .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-inc-create .fa { font-family: FontAwesome !important; }
    .sx-inc-create,
    .sx-inc-create label,
    .sx-inc-create p,
    .sx-inc-create small,
    .sx-inc-create .text-muted,
    .sx-inc-create strong,
    .sx-inc-create h2 { color: #000; }
    .sx-inc-create .btn,
    .sx-inc-create .form-control,
    .sx-inc-create .form-select { border-radius: 0 !important; }

    .sx-inc-toolbar,
    .sx-inc-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-inc-toolbar { padding: 1rem 1.15rem; }
    .sx-inc-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-inc-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-inc-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-inc-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-inc-panel-body { padding: 1.15rem 1.25rem 1.35rem; }

    .sx-inc-create .btn-primary-custom,
    .sx-inc-create .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-inc-create .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-inc-create label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
        display: block;
        color: #000;
    }
    .sx-inc-create .form-control,
    .sx-inc-create .form-select,
    .sx-inc-create textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-inc-create .sx-field { margin-bottom: 1rem; }
    .sx-inc-create .sx-receipt-preview {
        font-weight: 700;
        color: #940000 !important;
        margin: 0;
    }
    .sx-inc-create .sx-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f0e4e4;
    }
</style>
@endpush

@section('content')
<div class="sx-inc-create">
    <div class="sx-inc-toolbar">
        <div class="sx-inc-toolbar-row">
            <div>
                <h2 class="section-title">New Income Entry</h2>
                <p class="section-hint">Record a cash, bank, or mobile money income receipt.</p>
            </div>
            <div class="sx-inc-btns">
                <a href="{{ route('accountant.income_categories.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-list"></i> Categories
                </a>
                <a href="{{ route('accountant.income.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to Income
                </a>
            </div>
        </div>
    </div>

    <div class="sx-inc-panel">
        <div class="sx-inc-panel-body">
            <form action="{{ route('accountant.income.store') }}" method="post" enctype="multipart/form-data">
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
                            <label for="income_category">Income Category</label>
                            <select name="income_category" id="income_category" class="form-select" required>
                                <option value="">Please select</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="payer_name">Payer Name / Student</label>
                            <input type="text" id="payer_name" name="payer_name" placeholder="Enter student name or payer..." class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="payment_method">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-select" required onchange="toggleAccountOptions()">
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank Deposit</option>
                                <option value="Mobile Money">Mobile Money</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6" id="account_div" style="display:none;">
                        <div class="sx-field">
                            <label for="payment_account">Deposit To Account</label>
                            <select name="payment_account" id="payment_account" class="form-select">
                                <option value="">Select Account</option>
                                <option value="CRDB Bank">CRDB Bank</option>
                                <option value="NMB Bank">NMB Bank</option>
                                <option value="NBC Bank">NBC Bank</option>
                                <option value="M-Pesa">M-Pesa</option>
                                <option value="Tigo Pesa">Tigo Pesa</option>
                                <option value="Airtel Money">Airtel Money</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="sx-field">
                            <label>Receipt Number</label>
                            <p class="sx-receipt-preview">{{ $receiptPreview }}</p>
                            <small class="text-muted">Auto-generated by system</small>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="sx-field">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" rows="3" placeholder="Enter income details..." class="form-control"></textarea>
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
                            <small class="text-muted">e.g. Bank slip, payment proof</small>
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
    function toggleAccountOptions() {
        var method = document.getElementById('payment_method').value;
        var accountDiv = document.getElementById('account_div');

        if (method === 'Cash') {
            accountDiv.style.display = 'none';
        } else {
            accountDiv.style.display = '';
        }
    }
</script>
@endpush
