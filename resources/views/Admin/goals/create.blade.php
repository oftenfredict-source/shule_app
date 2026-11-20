@extends('layouts.admin_corp')
@section('title', 'Create Goal - ShuleXpert')
@section('page_title', 'Create Goal')
@section('page_breadcrumb', 'Goals')

@push('styles')
<style>
    .sx-goal-create,
    .sx-goal-create .btn,
    .sx-goal-create .form-control,
    .sx-goal-create .form-select,
    .sx-goal-create .input-group-text {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-goal-create .fa { font-family: FontAwesome !important; }
    .sx-goal-create,
    .sx-goal-create label,
    .sx-goal-create p,
    .sx-goal-create small,
    .sx-goal-create .text-muted,
    .sx-goal-create strong,
    .sx-goal-create h2 { color: #000; }
    .sx-goal-create .btn,
    .sx-goal-create .form-control,
    .sx-goal-create .form-select,
    .sx-goal-create .input-group-text { border-radius: 0 !important; }

    .sx-goal-toolbar,
    .sx-goal-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-goal-toolbar { padding: 1rem 1.15rem; }
    .sx-goal-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-goal-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-goal-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-goal-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-goal-panel-body { padding: 1.15rem 1.25rem 1.35rem; }

    .sx-goal-create .btn-primary-custom,
    .sx-goal-create .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-goal-create .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-goal-create label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
        display: block;
        color: #000;
    }
    .sx-goal-create .form-control,
    .sx-goal-create .form-select {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-goal-create .input-group-text {
        background: #f7f2f2;
        border: 1px solid #d4caca;
        color: #000;
        font-weight: 700;
        min-height: 42px;
    }
    .sx-goal-create .sx-field { margin-bottom: 1rem; }
    .sx-goal-create .sx-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f0e4e4;
    }
    .sx-goal-create .text-danger { color: #940000 !important; }
</style>
@endpush

@section('content')
<div class="sx-goal-create">
    <div class="sx-goal-toolbar">
        <div class="sx-goal-toolbar-row">
            <div>
                <h2 class="section-title">Create New School Goal</h2>
                <p class="section-hint">Define a school objective with target weight and deadline.</p>
            </div>
            <div class="sx-goal-btns">
                <a href="{{ route('admin.goals.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-list"></i> View All Goals
                </a>
            </div>
        </div>
    </div>

    <div class="sx-goal-panel">
        <div class="sx-goal-panel-body">
            @if ($errors->any())
                <div class="alert alert-danger" style="border-radius:0; border:1px solid #f0caca; background:#fff5f5; color:#000;">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.goals.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <div class="sx-field">
                            <label for="goal_name">Goal Name <span class="text-danger">*</span></label>
                            <input type="text" name="goal_name" id="goal_name" class="form-control"
                                   value="{{ old('goal_name') }}"
                                   placeholder="e.g. Improve National Exam Performance" required>
                            <small class="text-muted">Enter a descriptive title for this objective.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="target_percentage">Target Percentage (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="target_percentage" id="target_percentage" class="form-control"
                                       value="{{ old('target_percentage') }}"
                                       min="1" max="100" placeholder="e.g. 95" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">The weight of this goal in the overall school progress.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="sx-field">
                            <label for="deadline">Deadline <span class="text-danger">*</span></label>
                            <input type="date" name="deadline" id="deadline" class="form-control"
                                   value="{{ old('deadline') }}" required>
                            <small class="text-muted">When should this goal be achieved?</small>
                        </div>
                    </div>
                </div>

                <div class="sx-form-actions">
                    <button type="submit" class="btn btn-primary-custom btn-sm">
                        <i class="fa fa-save"></i> Save Goal
                    </button>
                    <button type="reset" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-undo"></i> Clear
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
