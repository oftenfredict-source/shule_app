@extends('layouts.teacher_corp')

@section('title', 'Leave Requests - ShuleXpert')
@section('page_title', 'Leave Requests')
@section('page_breadcrumb', 'Staff')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="alert alert-info">
            This section will allow staff to apply for leave and track approval status. Implementation is in progress.
        </div>
        <a href="{{ route('staffDashboard') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>
@endsection
