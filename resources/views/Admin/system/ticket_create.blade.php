@extends('layouts.admin_corp')
@section('title', 'New Support Ticket - ShuleXpert')
@section('page_title', 'New Support Ticket')
@section('page_breadcrumb', __('admin.nav.support_tickets'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-plus-circle text-primary-custom"></i> New Support Ticket</h2>
                <p class="section-hint">Describe the issue clearly so the support team can respond quickly.</p>
            </div>
            <div class="sx-sys-btns">
                <a href="{{ route('admin.system.tickets') }}" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'tickets'])
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-edit"></i> Create Ticket</strong>
        </div>
        <div class="sx-sys-panel-body">
            @if($errors->any())
                <div class="alert alert-danger mb-3">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.system.tickets.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required maxlength="200">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category')===$key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select" required>
                            @foreach($priorities as $key => $label)
                                <option value="{{ $key }}" @selected(old('priority', 'normal')===$key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="6" class="form-control" required maxlength="5000">{{ old('description') }}</textarea>
                </div>
                <div class="sx-sys-btns">
                    <button type="submit" class="btn btn-primary-custom"><i class="fa fa-paper-plane"></i> Submit Ticket</button>
                    <a href="{{ route('admin.system.tickets') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
