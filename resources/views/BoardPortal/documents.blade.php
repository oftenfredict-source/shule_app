@extends('BoardPortal.layout')

@section('content')
    <div class="bp-card">
        <div class="bp-card-head">
            <h2><i class="fa fa-folder-open-o"></i> {{ __('board_portal.documents.title') }}</h2>
            @if(!empty($caps['can_manage_documents']))
                <button type="button" class="bp-btn" id="toggleUploadDoc"><i class="fa fa-upload"></i> {{ __('board_portal.documents.upload') }}</button>
            @endif
        </div>

        @if(!empty($caps['can_manage_documents']))
            <div class="bp-create-panel" id="uploadDocPanel">
                <form id="uploadDocForm" enctype="multipart/form-data">
                    <div class="bp-form-grid">
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.documents.label_title') }}</label>
                            <input class="bp-input" type="text" name="title" required>
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.documents.category') }}</label>
                            <input class="bp-input" type="text" name="category" placeholder="{{ __('board_portal.documents.category_placeholder') }}">
                        </div>
                        <div>
                            <label class="bp-label">{{ __('board_portal.documents.file') }}</label>
                            <input class="bp-input" type="file" name="file" required>
                        </div>
                        <div class="full">
                            <label class="bp-label">{{ __('board_portal.documents.description') }}</label>
                            <textarea class="bp-textarea" name="description"></textarea>
                        </div>
                    </div>
                    <div style="margin-top:0.85rem;">
                        <button type="submit" class="bp-btn"><i class="fa fa-save"></i> {{ __('board_portal.documents.upload_document') }}</button>
                    </div>
                </form>
            </div>
        @endif

        @if($documents->isEmpty())
            <div class="bp-empty">{{ __('board_portal.documents.empty') }}</div>
        @else
            <div style="overflow-x:auto;">
                <table class="bp-table">
                    <thead>
                        <tr>
                            <th>{{ __('board_portal.documents.th_title') }}</th>
                            <th>{{ __('board_portal.documents.th_category') }}</th>
                            <th>{{ __('board_portal.documents.th_uploaded') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $doc)
                            <tr>
                                <td>
                                    <strong>{{ $doc->title }}</strong>
                                    @if($doc->description)
                                        <div class="bp-muted" style="font-size:0.82rem;margin-top:4px;">{{ \Illuminate\Support\Str::limit(strip_tags($doc->description), 100) }}</div>
                                    @endif
                                </td>
                                <td>{{ $doc->category ?: '—' }}</td>
                                <td>{{ $doc->created_at?->format('d M Y') ?: '—' }}</td>
                                <td>
                                    <a class="bp-btn" href="{{ route('board.portal.documents.download', $doc->documentID) }}">
                                        <i class="fa fa-download"></i> {{ __('board_portal.download') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    @php $bpJsL = ['failed' => __('board_portal.failed')]; @endphp
    const L = @json($bpJsL);
    const toggle = document.getElementById('toggleUploadDoc');
    const panel = document.getElementById('uploadDocPanel');
    if (toggle && panel) toggle.addEventListener('click', () => panel.classList.toggle('is-open'));
    if (panel && new URLSearchParams(location.search).get('create') === '1') panel.classList.add('is-open');
    const form = document.getElementById('uploadDocForm');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        fetch(`{{ route('board.portal.documents.store') }}`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form)
        }).then(r => r.json()).then(data => {
            if (!data.success) throw new Error(data.message || L.failed);
            location.reload();
        }).catch(err => alert(err.message || L.failed));
    });
})();
</script>
@endsection
