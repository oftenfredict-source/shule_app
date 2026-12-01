@extends('layouts.admin_corp')
@section('title', 'Ticket #'.$ticket->id.' - ShuleXpert')
@section('page_title', 'Ticket #'.$ticket->id)
@section('page_breadcrumb', __('admin.nav.support_tickets'))

@section('content')
@include('Admin.system.partials.styles')
<div class="sx-sys-page">
    @if(session('success'))<div class="alert alert-success mb-3">{{ session('success') }}</div>@endif

    <div class="sx-sys-toolbar">
        <div class="sx-sys-toolbar-row">
            <div>
                <h2 class="section-title"><i class="fa fa-ticket text-primary-custom"></i> Ticket #{{ $ticket->id }}</h2>
                <p class="section-hint">{{ $ticket->subject }}</p>
            </div>
            <div class="sx-sys-btns">
                <a href="{{ route('admin.system.tickets') }}" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
                @if(!in_array($ticket->status, ['closed','resolved'], true))
                    <form method="POST" action="{{ route('admin.system.tickets.close', $ticket->id) }}" onsubmit="return confirm('Close this ticket?');">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm" type="submit"><i class="fa fa-times"></i> Close Ticket</button>
                    </form>
                @endif
            </div>
        </div>
        @include('Admin.system.partials.nav', ['sysNav' => 'tickets'])
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-info-circle"></i> {{ $ticket->subject }}</strong>
            <span>
                <span class="sx-sys-badge {{ $ticket->priority }}">{{ $ticket->priority }}</span>
                <span class="sx-sys-badge {{ $ticket->status }}">{{ str_replace('_',' ', $ticket->status) }}</span>
            </span>
        </div>
        <div class="sx-sys-panel-body">
            <div class="sx-sys-muted small mb-3">
                {{ \App\Models\SchoolSupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}
                · by {{ $ticket->created_by_name }}
                · {{ optional($ticket->created_at)->format('d M Y H:i') }}
            </div>
            <div style="white-space:pre-wrap;">{{ $ticket->description }}</div>
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-comments"></i> Conversation</strong>
            <span class="sx-sys-muted small">{{ $ticket->replies->count() }} reply(ies)</span>
        </div>
        <div class="sx-sys-panel-body">
            @forelse($ticket->replies as $reply)
                <div class="sx-sys-reply">
                    <div class="meta"><strong>{{ $reply->user_name }}</strong> ({{ $reply->user_type }}) · {{ optional($reply->created_at)->format('d M Y H:i') }}</div>
                    <div style="white-space:pre-wrap;">{{ $reply->message }}</div>
                </div>
            @empty
                <p class="sx-sys-muted mb-0">No replies yet.</p>
            @endforelse
        </div>
    </div>

    <div class="sx-sys-panel">
        <div class="sx-sys-panel-head">
            <strong><i class="fa fa-reply"></i> Add Reply</strong>
        </div>
        <div class="sx-sys-panel-body">
            <form method="POST" action="{{ route('admin.system.tickets.reply', $ticket->id) }}">
                @csrf
                <div class="mb-3">
                    <textarea name="message" rows="4" class="form-control" required maxlength="5000" placeholder="Write a reply…"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Update status (optional)</label>
                    <select name="status" class="form-select">
                        <option value="">Keep current ({{ str_replace('_',' ', $ticket->status) }})</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary-custom"><i class="fa fa-paper-plane"></i> Send Reply</button>
            </form>
        </div>
    </div>
</div>
@endsection
