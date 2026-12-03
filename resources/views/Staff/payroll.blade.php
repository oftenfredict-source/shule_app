@extends('layouts.teacher_corp')

@section('title', 'Payroll - ShuleXpert')
@section('page_title', 'Payroll')
@section('page_breadcrumb', 'Staff')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="alert alert-info">
            This section will show payroll details and history. Implementation is in progress.
        </div>
        <a href="{{ route('staffDashboard') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>
@endsection
