@extends('layouts.admin_corp')
@section('title', 'Create Budget - ShuleXpert')
@section('page_title', 'Create Budget')
@section('page_breadcrumb', 'Accountant')

@push('styles')
<style>
    .sx-bud-create,
    .sx-bud-create .btn,
    .sx-bud-create .form-control,
    .sx-bud-create .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-bud-create .fa { font-family: FontAwesome !important; }
    .sx-bud-create,
    .sx-bud-create label,
    .sx-bud-create p,
    .sx-bud-create small,
    .sx-bud-create .text-muted,
    .sx-bud-create strong,
    .sx-bud-create h2 { color: #000; }
    .sx-bud-create .btn,
    .sx-bud-create .form-control,
    .sx-bud-create .form-select { border-radius: 0 !important; }

    .sx-bud-toolbar,
    .sx-bud-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-bud-toolbar { padding: 1rem 1.15rem; }
    .sx-bud-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-bud-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-bud-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-bud-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-bud-panel-body { padding: 1.15rem 1.25rem 1.35rem; }

    .sx-bud-create .btn-primary-custom,
    .sx-bud-create .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-bud-create .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-bud-create label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
        display: block;
        color: #000;
    }
    .sx-bud-create .form-control,
    .sx-bud-create .form-select,
    .sx-bud-create textarea {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-bud-create .sx-field { margin-bottom: 1rem; }
    .sx-bud-create .sx-form-actions {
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
<div class="sx-bud-create">
    <div class="sx-bud-toolbar">
        <div class="sx-bud-toolbar-row">
            <div>
                <h2 class="section-title">New Budget Entry</h2>
                <p class="section-hint">Allocate budget by fiscal year, category, and period.</p>
            </div>
            <div class="sx-bud-btns">
                <a href="{{ route('accountant.budget.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to Budget
                </a>
            </div>
        </div>
    </div>

    <div class="sx-bud-panel">
        <div class="sx-bud-panel-body">
            <form action="{{ route('accountant.budget.store') }}" method="post">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="fiscal_year">Fiscal Year</label>
                            <select name="fiscal_year" id="fiscal_year" class="form-select" required>
                                <option value="">Select Year</option>
                                @for($year = date('Y') - 1; $year <= date('Y') + 2; $year++)
                                    <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="budget_category">Budget Category</label>
                            <select name="budget_category" id="budget_category" class="form-select" required>
                                <option value="">Please select</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="period">Budget Period</label>
                            <select name="period" id="period" class="form-select">
                                <option value="Annual">Annual</option>
                                <option value="Quarterly">Quarterly</option>
                                <option value="Monthly">Monthly</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="allocated_amount">Allocated Amount</label>
                            <input type="number" id="allocated_amount" name="allocated_amount" placeholder="0.00" class="form-control" required min="1" step="0.01">
                            <small class="text-muted">Total budget allocation for this category</small>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="sx-field">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" rows="3" placeholder="Additional information or breakdown..." class="form-control"></textarea>
                        </div>
                    </div>
                </div>

                <div class="sx-form-actions">
                    <button type="submit" class="btn btn-primary-custom btn-sm">
                        <i class="fa fa-check"></i> Create Budget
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
