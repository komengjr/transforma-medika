@php
    $urlStore = route('menu_news_data_blog_store', ['akses' => $akses, 'id' => $code]);
@endphp

<form id="formTambahBlog" action="{{ $urlStore }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column h-100">
    @csrf
    <div class="modal-header border-bottom px-4 py-3 flex-shrink-0">
        <div>
            <h6 class="modal-title fw-bold mb-0">Tulis Artikel / Informasi Baru</h6>
            <div class="small text-muted">Tambahkan artikel, berita, atau pembaruan informasi untuk publik.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body p-4 modal-body-scroll small">
        <div class="row g-3">
            <div class="col-md-8">
                <label for="blog_title" class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
                <input type="text" id="blog_title" name="title" class="form-control" required
                    placeholder="Masukkan judul yang menarik...">
            </div>

            <div class="col-md-4">
                <label for="blog_category" class="form-label fw-semibold">Kategori</label>
                <select id="blog_category" name="category_id" class="form-select">
                    <option value="">Tanpa Kategori</option>
                    @foreach($cat ?? [] as $c)
                        <option value="{{ $c->id }}">{{ $c->name ?? ($c->nama_kategori ?? $c->id) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="blog_slug" class="form-label fw-semibold">Slug URL</label>
                <input type="text" id="blog_slug" name="slug" class="form-control font-mono-code"
                    placeholder="Otomatis dari judul">
            </div>

            <div class="col-md-6">
                <label for="blog_thumbnail" class="form-label fw-semibold">Gambar Utama (Thumbnail)</label>
                <input type="file" id="blog_thumbnail" name="thumbnail"
                    accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control">
            </div>

            <div class="col-12 d-none" id="wrapPreviewThumb">
                <img id="previewThumbImg" src="" alt="Preview Thumbnail"
                    class="img-thumbnail rounded-3" style="max-height:170px;object-fit:cover;">
            </div>

            <div class="col-12">
                <label for="blog_content" class="form-label fw-semibold">Isi Konten <span class="text-danger">*</span></label>
                <textarea id="blog_content" name="content" placeholder="Tuliskan isi informasi di sini..."></textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer border-top px-4 py-3 flex-shrink-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary px-4" id="btnSimpanBlog">
            <i class="fas fa-paper-plane me-1"></i> Publikasikan Informasi
        </button>
    </div>
</form>
