@php
    $rawThumb = trim((string) ($blog->thumbnail ?? ''));
    $thumbUrl = null;
    if ($rawThumb !== '') {
        if (preg_match('/^https?:\/\//i', $rawThumb)) {
            $thumbUrl = $rawThumb;
        } else {
            $clean = ltrim($rawThumb, '/');
            if (strpos($clean, 'public/') === 0) {
                $clean = substr($clean, 7);
            }
            if (is_file(public_path($clean))) {
                $thumbUrl = asset($clean);
            } elseif (strpos($clean, 'storage/') !== 0 && is_file(public_path('storage/' . $clean))) {
                $thumbUrl = asset('storage/' . $clean);
            } else {
                $thumbUrl = asset($clean);
            }
        }
    }
@endphp

<div class="modal-flex-wrap">
    <div class="modal-header border-bottom px-4 py-3 flex-shrink-0">
        <div>
            <h6 class="modal-title fw-bold mb-0">{{ $blog->title }}</h6>
            <div class="small text-muted font-mono-code">
                Slug: /blog/{{ $blog->slug }} &bull; Views: {{ number_format((int) ($blog->views ?? 0)) }}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body p-4 modal-body-scroll small">
        @if($thumbUrl)
            <div class="mb-3 text-center">
                <img src="{{ $thumbUrl }}" alt="{{ $blog->title }}" class="img-fluid rounded-3"
                    style="max-height:280px;object-fit:cover;"
                    onerror="this.onerror=null;this.src='{{ asset('asset/img/generic/4.jpg') }}';">
            </div>
        @endif

        <div class="border rounded-3 p-3 mb-4">
            {!! $blog->content !!}
        </div>

        <h6 class="fw-bold text-uppercase text-primary mb-2">Moderasi Komentar ({{ $comments->count() }})</h6>
        <div class="list-group">
            @forelse($comments as $cm)
                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <div class="fw-bold">{{ $cm->name }} <span class="text-muted fw-normal font-mono-code">&lt;{{ $cm->email }}&gt;</span></div>
                        <div class="mt-1">{{ $cm->message }}</div>
                        <div class="text-muted font-mono-code mt-1" style="font-size:0.72rem;">{{ $cm->created_at }}</div>
                    </div>
                    <select class="form-select form-select-sm select-comment-status" style="width:130px;" data-id="{{ $cm->id }}">
                        @foreach(['approved', 'pending', 'spam'] as $st)
                            <option value="{{ $st }}" {{ $cm->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
            @empty
                <div class="list-group-item text-muted">Belum ada komentar pada artikel ini.</div>
            @endforelse
        </div>
    </div>

    <div class="modal-footer border-top px-4 py-3 flex-shrink-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
    </div>
</div>
