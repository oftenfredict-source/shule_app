@extends('includes.superadmin_nav')
@section('page_title', 'Ticket #'.$ticket->id)
@section('page_breadcrumb', __('superadmin.pages.support_tickets'))

@section('content')
<style>
    .sx-st-page, .sx-st-page .btn, .sx-st-page .form-control, .sx-st-page .form-select {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-st-page, .sx-st-page label, .sx-st-page p, .sx-st-page small, .sx-st-page strong { color: #000; }
    .sx-st-page .btn, .sx-st-page .form-control, .sx-st-page .form-select { border-radius: 0 !important; }
    .sx-st-toolbar, .sx-st-panel {
        background: #fff; border: 1px solid #f0e4e4; border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,.04); margin-bottom: 1.15rem;
    }
    .sx-st-toolbar { padding: 1rem 1.15rem; }
    .sx-st-toolbar-row { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .85rem; }
    .sx-st-toolbar h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 .2rem; }
    .sx-st-toolbar p { font-size: .82rem; margin: 0; }
    .sx-st-panel-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: .75rem; padding: .85rem 1.15rem; border-bottom: 1px solid #f0e4e4; font-weight: 700;
    }
    .sx-st-panel-head i { color: #940000; }
    .sx-st-panel-body { padding: 1rem 1.15rem 1.25rem; }
    .sx-st-page .btn-primary { background: #940000 !important; border-color: #940000 !important; font-weight: 700; }
    .sx-st-page .btn-secondary { background: #fff; border: 1px solid #ddd; color: #000; font-weight: 700; }
    .sx-st-badge { display: inline-block; padding: .3em .65em; font-size: .72rem; font-weight: 800; text-transform: uppercase; border: 1px solid #f0e4e4; background: #fff5f5; color: #940000; }
    .sx-st-badge.resolved, .sx-st-badge.closed { background: #e8f5ee; color: #0f5132; border-color: #c3e6cb; }
    .sx-st-reply { border: 1px solid #f0e4e4; border-left: 4px solid #940000; padding: .85rem 1rem; margin-bottom: .75rem; background: #fff; }
    .sx-st-reply.is-internal { border-left-color: #856404; background: #fffdf5; }
    .sx-st-reply .meta { font-size: .78rem; opacity: .75; margin-bottom: .4rem; }
    .sx-st-muted { opacity: .7; }
</style>

<div class="sx-st-page">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="sx-st-toolbar">
        <div class="sx-st-toolbar-row">
            <div>
                <h2><i class="fi fi-rr-ticket" style="color:#940000;"></i> Ticket #{{ $ticket->id }}</h2>
                <p>
                    {{ $ticket->school->school_name ?? ('School #'.$ticket->schoolID) }}
                    @if(!empty($ticket->school->registration_number))
                        · {{ $ticket->school->registration_number }}
                    @endif
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('superadmin.support_tickets') }}" class="btn btn-secondary btn-sm"><i class="fi fi-rr-arrow-left"></i> Back</a>
            </div>
        </div>
    </div>

    <div class="sx-st-panel">
        <div class="sx-st-panel-head">
            <span><i class="fi fi-rr-info"></i> {{ $ticket->subject }}</span>
            <span>
                <span class="sx-st-badge {{ $ticket->priority }}">{{ $ticket->priority }}</span>
                <span class="sx-st-badge {{ $ticket->status }}">{{ str_replace('_', ' ', $ticket->status) }}</span>
            </span>
        </div>
        <div class="sx-st-panel-body">
            <div class="sx-st-muted small mb-3">
                {{ \App\Models\SchoolSupportTicket::CATEGORIES[$ticket->category] ?? $ticket->category }}
                · by {{ $ticket->created_by_name }}
                · {{ optional($ticket->created_at)->format('d M Y H:i') }}
            </div>
            <div style="white-space:pre-wrap;">{{ $ticket->description }}</div>

            <form method="POST" action="{{ route('superadmin.support_tickets.status', $ticket->id) }}" class="row g-2 align-items-end mt-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Update status</label>
                    <select name="status" class="form-select">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($ticket->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Save Status</button>
                </div>
            </form>
        </div>
    </div>

    <div class="sx-st-panel">
        <div class="sx-st-panel-head">
            <span><i class="fi fi-rr-comment"></i> Conversation</span>
            <span class="sx-st-muted small">{{ $ticket->replies->count() }} reply(ies)</span>
        </div>
        <div class="sx-st-panel-body">
            @forelse($ticket->replies as $reply)
                <div class="sx-st-reply {{ $reply->is_internal ? 'is-internal' : '' }}">
                    <div class="meta">
                        <strong>{{ $reply->user_name }}</strong> ({{ $reply->user_type }})
                        · {{ optional($reply->created_at)->format('d M Y H:i') }}
                        @if($reply->is_internal)
                            · <em>Internal note</em>
                        @endif
                    </div>
                    <div style="white-space:pre-wrap;">{{ $reply->message }}</div>
                </div>
            @empty
                <p class="sx-st-muted mb-0">No replies yet.</p>
            @endforelse
        </div>
    </div>

    <div class="sx-st-panel">
        <div class="sx-st-panel-head"><span><i class="fi fi-rr-reply"></i> Add Reply</span></div>
        <div class="sx-st-panel-body">
            <form method="POST" action="{{ route('superadmin.support_tickets.reply', $ticket->id) }}">
                @csrf
                <div class="mb-3">
                    <textarea name="message" rows="4" class="form-control" required maxlength="5000" placeholder="Write a reply to the school…"></textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Update status (optional)</label>
                        <select name="status" class="form-select">
                            <option value="">Keep current ({{ str_replace('_', ' ', $ticket->status) }})</option>
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="is_internal" name="is_internal">
                            <label class="form-check-label" for="is_internal">Internal note (for Super Admin team)</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fi fi-rr-paper-plane"></i> Send Reply</button>
            </form>
        </div>
    </div>
</div>
@endsection
