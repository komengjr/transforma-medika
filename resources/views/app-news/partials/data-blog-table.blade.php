@php
    $rows = collect($blogs ?? []);
    $hasMediaRoute = \Illuminate\Support\Facades\Route::has('menu_news_blog_media');
    $fallbackImg = file_exists(public_path('asset/img/generic/4.jpg'))
        ? asset('asset/img/generic/4.jpg')
        : null;
@endphp

<div class="table-responsive">
    <table class="table table-hover table-bordered align-middle mb-0" id="table_data_blog">
        <thead class="table-light small text-uppercase">
            <tr>
                <th style="width:104px;">Thumb</th>
                <th>Judul &amp; Slug Publik</th>
                <th>Ringkasan</th>
                <th class="text-center">Views</th>
                <th class="text-center">Komentar</th>
                <th>Tanggal</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody class="small">
            @foreach($rows as $b)
                @php
                    $rawThumb = trim((string) ($b->thumbnail ?? ''));
                    $cleanThumb = ltrim(str_replace('\\', '/', $rawThumb), '/');
                    $filename = $cleanThumb !== '' ? basename($cleanThumb) : '';

                    $thumbUrl = $b->thumbnail_url ?? null;
                    if (!$thumbUrl && $filename !== '') {
                        $thumbUrl = $hasMediaRoute
                            ? route('menu_news_blog_media', ['filename' => $filename])
                            : url('media/blogs/' . $filename);
                    }

                    $plainText = trim(strip_tags((string) ($b->content ?? '')));
                    $excerpt   = \Illuminate\Support\Str::limit($plainText, 110);
                @endphp
                <tr>
                    <td>
                        @if($thumbUrl)
                            <img
                                src="{{ $thumbUrl }}"
                                alt="{{ $b->title }}"
                                class="blog-thumb"
                                loading="lazy"
                                @if($fallbackImg)
                                    onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                                @else
                                    onerror="this.onerror=null;this.classList.add('d-none');this.nextElementSibling?.classList.remove('d-none');"
                                @endif
                            >
                            @if(!$fallbackImg)
                                <div class="blog-thumb d-none d-flex align-items-center justify-content-center bg-light text-muted fs--2">
                                    404
                                </div>
                            @endif
                            @if(empty($b->thumbnail_exists))
                                <div class="text-danger font-mono-code mt-1" style="font-size:0.65rem;" title="{{ $rawThumb }}">
                                    cek file
                                </div>
                            @endif
                        @else
                            <div class="blog-thumb d-flex align-items-center justify-content-center bg-light text-muted fs--2">
                                No Img
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-bold">{{ $b->title }}</div>
                        <div class="font-mono-code text-primary" style="font-size:0.74rem;">/blog/{{ $b->slug }}</div>
                        @if(!empty($b->category_name))
                            <span class="badge bg-light text-dark border mt-1">{{ $b->category_name }}</span>
                        @endif
                    </td>
                    <td class="text-muted">{{ $excerpt ?: '-' }}</td>
                    <td class="text-center font-mono-code fw-semibold">{{ number_format((int) ($b->views ?? 0)) }}</td>
                    <td class="text-center font-mono-code">
                        <span class="badge bg-secondary">{{ (int) ($b->comments_count ?? 0) }}</span>
                        @if((int) ($b->pending_comments_count ?? 0) > 0)
                            <div class="text-warning fw-bold" style="font-size:0.7rem;">{{ $b->pending_comments_count }} pending</div>
                        @endif
                    </td>
                    <td class="font-mono-code text-nowrap">{{ !empty($b->created_at) ? \Carbon\Carbon::parse($b->created_at)->format('Y-m-d') : '-' }}</td>
                    <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-preview-blog" data-id="{{ $b->id }}" title="Preview & Komentar">
                            <i class="fas fa-eye"></i>
                        </button>
                        @if(\Illuminate\Support\Facades\Route::has('blog.show'))
                            <a href="{{ route('blog.show', $b->slug) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Buka Halaman Publik">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        @endif
                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-blog" data-id="{{ $b->id }}" data-title="{{ $b->title }}" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
