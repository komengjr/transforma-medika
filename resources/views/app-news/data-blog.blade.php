@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.14);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --ent-purple: #7c3aed;
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark,
    body.dark-mode {
        --ent-surface: #0f172a;
        --ent-grid-border: rgba(148, 163, 184, 0.16);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1rem;
    }

    .fs-2 { font-size: 1rem !important; line-height: 1.55; }
    .fs-1 { font-size: 1.15rem !important; line-height: 1.4; }
    .fs--1 { font-size: 0.875rem !important; line-height: 1.5; }
    .fs--2 { font-size: 0.75rem !important; line-height: 1.4; }
    .ent-mono, .font-mono-code { font-family: 'JetBrains Mono', monospace; }

    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        transition: background-color 0.25s ease, border-color 0.25s ease;
    }

    .ent-card>.card-header { border-bottom: 1px solid var(--ent-grid-border) !important; }

    .ent-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px 14px 0 0;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 9999px;
        color: #f8fafc;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        letter-spacing: 0.03em;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
    }

    .ent-btn:hover { transform: translateY(-1px); }

    .ent-stat-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 14px 16px;
        background-color: rgba(79, 70, 229, 0.03);
        height: 100%;
    }

    .ent-section-head {
        background-color: rgba(79, 70, 229, 0.04);
        border-bottom: 1px solid var(--ent-grid-border);
    }

    .icon-badge {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
        color: #ffffff;
    }

    .icon-indigo { background: linear-gradient(135deg, #4f46e5, #4338ca); }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.08) !important;
        color: var(--bs-body-color) !important;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        padding: 10px 12px;
        letter-spacing: 0.04em;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.05) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 11px 12px;
        vertical-align: middle;
    }

    .blog-thumb {
        width: 78px;
        height: 52px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid var(--ent-grid-border);
    }

    /* Layout Flex Scroll Modal agar header & footer selalu terkunci */
    #modalBlogDetail .modal-dialog {
        margin: 1rem auto;
        height: calc(100vh - 2rem);
    }

    #modalBlogDetail .modal-content.ent-card {
        height: 100%;
        max-height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modalBlogDetail #bodyModalBlogDetail {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        height: 100%;
        overflow: hidden;
    }

    #modalBlogDetail #formTambahBlog,
    #modalBlogDetail .modal-flex-wrap {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        height: 100%;
        overflow: hidden;
    }

    #modalBlogDetail .modal-header,
    #modalBlogDetail .modal-footer {
        flex: 0 0 auto;
        background-color: var(--bs-body-bg, var(--ent-surface));
        z-index: 2;
    }

    #modalBlogDetail .modal-body,
    #modalBlogDetail .modal-body-scroll {
        flex: 1 1 auto;
        min-height: 0;
        max-height: none;
        overflow-y: auto !important;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
    }

    #modalBlogDetail .ck.ck-toolbar {
        border-top-left-radius: 12px !important;
        border-top-right-radius: 12px !important;
        background-color: rgba(79, 70, 229, 0.05) !important;
        border-color: var(--ent-grid-border) !important;
    }

    #modalBlogDetail .ck-editor__editable_inline {
        min-height: 180px;
        max-height: 260px;
        overflow-y: auto;
        border-bottom-left-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
    }
</style>
@endsection

@section('content')
@php
    $urlAdd     = route('menu_news_data_blog_add', ['akses' => $akses, 'id' => $code]);
    $urlStore   = route('menu_news_data_blog_store', ['akses' => $akses, 'id' => $code]);
    $urlFind    = route('menu_news_data_blog_find', ['akses' => $akses, 'id' => $code]);
    $urlDetail  = route('menu_news_data_blog_detail', ['akses' => $akses, 'id' => $code]);
    $urlDelete  = route('menu_news_data_blog_delete', ['akses' => $akses, 'id' => $code]);
    $urlComment = route('menu_news_comments_status', ['akses' => $akses, 'id' => $code]);
    $urlMedia   = \Illuminate\Support\Facades\Route::has('menu_news_blog_media')
        ? route('menu_news_blog_media', ['filename' => '__FILE__'])
        : url('media/blogs/__FILE__');
@endphp

<div class="ent-card mb-4 fs-2">
    <div class="ent-hero-banner p-4 p-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative" style="z-index: 2;">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="ent-badge fs--2" style="background: rgba(14, 165, 233, 0.2); border: 1px solid rgba(125, 211, 252, 0.35); color: #7dd3fc;">
                        <i class="fas fa-newspaper me-1"></i>Publikasi &amp; Konten
                    </span>
                    <span class="ent-glass-pill px-3 py-1 fs--2 ent-mono">
                        <i class="fas fa-key me-1 text-warning"></i>{{ $code }}
                    </span>
                </div>
                <h4 class="mb-1 fw-bold" style="letter-spacing: -0.02em; color: #cbd5e1;">Data Blog Publik</h4>
                <p class="fs--1 mb-0" style="color: #cbd5e1;">
                    Kelola artikel blog yang tampil ke publik, pantau jumlah views, dan moderasi komentar pengunjung.
                </p>
            </div>
            <button type="button" class="btn btn-light text-primary ent-btn px-4 py-2 shadow-sm border-0" id="btnBukaModalTambahBlog">
                <i class="fas fa-plus me-1"></i> Tambah Blog
            </button>
        </div>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-primary">
                    <div class="fw-bold text-uppercase text-primary fs--2" style="letter-spacing: 0.04em;">Total Artikel</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-primary ent-mono">{{ number_format($totalBlogs ?? 0) }}</span>
                        <span class="ent-badge fs--2" style="background: rgba(79, 70, 229, 0.12); color: #6366f1;">Publik</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-success">
                    <div class="fw-bold text-uppercase text-success fs--2" style="letter-spacing: 0.04em;">Total Views</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-success ent-mono">{{ number_format($totalViews ?? 0) }}</span>
                        <span class="ent-badge fs--2" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">Traffic</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-info">
                    <div class="fw-bold text-uppercase text-info fs--2" style="letter-spacing: 0.04em;">Total Komentar</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-info ent-mono">{{ number_format($totalComments ?? 0) }}</span>
                        <span class="ent-badge fs--2" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">Diskusi</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-warning">
                    <div class="fw-bold text-uppercase text-warning fs--2" style="letter-spacing: 0.04em;">Pending Moderasi</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-warning ent-mono">{{ number_format($pendingCom ?? 0) }}</span>
                        <span class="ent-badge fs--2" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">Antrian</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ent-card fs-2">
    <div class="p-3 px-4 ent-section-head d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <div class="icon-badge icon-indigo"><i class="fas fa-table"></i></div>
            <h6 class="mb-0 fw-bold fs-1">Daftar Artikel Blog</h6>
        </div>
        <span class="ent-badge fs--2" style="background: rgba(79, 70, 229, 0.12); color: #6366f1;">AJAX Filter</span>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="row g-3 align-items-end mb-3">
            <div class="col-md-5">
                <label class="form-label fw-bold fs--1 mb-1">Cari Judul / Slug / Konten</label>
                <input type="text" class="form-control fs--1" id="filter_keyword" placeholder="Ketik kata kunci (opsional)...">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold fs--1 mb-1">Kategori</label>
                <select class="form-select fs--1" id="filter_category">
                    <option value="">Semua Kategori</option>
                    @foreach($cat ?? [] as $c)
                        <option value="{{ $c->id }}">{{ $c->name ?? ($c->nama_kategori ?? $c->id) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold fs--1 mb-1">Urutan</label>
                <select class="form-select fs--1" id="filter_sort">
                    <option value="latest">Terbaru</option>
                    <option value="views">Views Terbanyak</option>
                    <option value="comments">Komentar Terbanyak</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-primary ent-btn" id="btnMuatBlog">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
        </div>

        <div id="areaDataBlog" class="pt-3" style="border-top: 1px solid var(--ent-grid-border);">
            <div class="text-center py-4 opacity-75 fs--1">Memuat data blog...</div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<div class="modal fade" id="modalBlogDetail" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content ent-card border-0 shadow-lg fs-2">
            <div id="bodyModalBlogDetail"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
(function () {
    const URL_ADD     = "{{ $urlAdd }}";
    const URL_STORE   = "{{ $urlStore }}";
    const URL_FIND    = "{{ $urlFind }}";
    const URL_DETAIL  = "{{ $urlDetail }}";
    const URL_DELETE  = "{{ $urlDelete }}";
    const URL_COMMENT = "{{ $urlComment }}";
    const URL_MEDIA   = "{{ $urlMedia }}";
    const CSRF        = "{{ csrf_token() }}";
    const OPEN_ADD    = {{ !empty($openAddModal) ? 'true' : 'false' }};

    let blogEditorInstance = null;

    function destroyBlogEditor() {
        if (blogEditorInstance) {
            blogEditorInstance.destroy().catch(function () {});
            blogEditorInstance = null;
        }
    }

    function initBlogEditor() {
        destroyBlogEditor();
        const target = document.querySelector('#blog_content');
        if (!target || typeof ClassicEditor === 'undefined') return;

        ClassicEditor.create(target, {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link',
                'bulletedList', 'numberedList', 'blockQuote', '|',
                'undo', 'redo'
            ]
        }).then(function (editor) {
            blogEditorInstance = editor;
        }).catch(function (err) {
            console.error(err);
        });
    }

    function slugifyText(text) {
        return (text || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function muatDataBlog() {
        $('#areaDataBlog').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
        $.post(URL_FIND, {
            _token: CSRF,
            keyword: ($('#filter_keyword').val() || '').trim(),
            category_id: $('#filter_category').val(),
            sort_by: $('#filter_sort').val()
        }).done(function (html) {
            $('#areaDataBlog').html(html);
            $('#areaDataBlog table').addClass('table-custom');
            if ($.fn.DataTable.isDataTable('#table_data_blog')) {
                $('#table_data_blog').DataTable().clear().destroy();
            }
            if ($('#table_data_blog tbody tr').length > 0) {
                $('#table_data_blog').DataTable({ responsive: true, pageLength: 15 });
            }
        }).fail(function () {
            $('#areaDataBlog').html('<div class="alert alert-danger fs--1">Gagal memuat data blog.</div>');
        });
    }

    function bukaModalTambahBlog() {
        destroyBlogEditor();
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBlogDetail'));
        $('#bodyModalBlogDetail').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
        modal.show();

        $.get(URL_ADD)
            .done(function (html) {
                $('#bodyModalBlogDetail').html(html);
                initBlogEditor();

                let slugManual = false;
                $('#bodyModalBlogDetail').off('input', '#blog_slug').on('input', '#blog_slug', function () {
                    slugManual = $(this).val().trim().length > 0;
                });
                $('#bodyModalBlogDetail').off('input', '#blog_title').on('input', '#blog_title', function () {
                    if (!slugManual) {
                        $('#blog_slug').val(slugifyText($(this).val()));
                    }
                });
                $('#bodyModalBlogDetail').off('change', '#blog_thumbnail').on('change', '#blog_thumbnail', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        $('#wrapPreviewThumb').addClass('d-none');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#previewThumbImg').attr('src', e.target.result);
                        $('#wrapPreviewThumb').removeClass('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            })
            .fail(function () {
                $('#bodyModalBlogDetail').html('<div class="p-4 text-danger fs--1">Gagal memuat form tambah blog.</div>');
            });
    }

    $(document).ready(function () {
        muatDataBlog();
        if (OPEN_ADD) {
            bukaModalTambahBlog();
        }
    });

    $('#btnBukaModalTambahBlog').on('click', bukaModalTambahBlog);
    $('#btnMuatBlog').on('click', muatDataBlog);
    $('#filter_keyword').on('keypress', function (e) {
        if (e.which === 13) { e.preventDefault(); muatDataBlog(); }
    });

    $(document).on('submit', '#formTambahBlog', function (e) {
        e.preventDefault();
        if (blogEditorInstance) {
            blogEditorInstance.updateSourceElement();
        }

        const formEl    = this;
        const formData  = new FormData(formEl);
        const actionUrl = $(formEl).attr('action') || URL_STORE;
        const $btn      = $('#btnSimpanBlog').prop('disabled', true);

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false
        }).done(function (res) {
            bootstrap.Modal.getInstance(document.getElementById('modalBlogDetail'))?.hide();
            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1200, showConfirmButton: false })
                .then(function () { muatDataBlog(); });
        }).fail(function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menyimpan blog.'
            });
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });

    $(document).on('click', '.btn-preview-blog', function () {
        destroyBlogEditor();
        const blogId = $(this).data('id');
        const modal  = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBlogDetail'));
        $('#bodyModalBlogDetail').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
        modal.show();

        $.post(URL_DETAIL, { _token: CSRF, blog_id: blogId })
            .done(function (html) { $('#bodyModalBlogDetail').html(html); })
            .fail(function () { $('#bodyModalBlogDetail').html('<div class="p-4 text-danger fs--1">Gagal memuat preview blog.</div>'); });
    });

    $(document).on('change', '.select-comment-status', function () {
        const commentId = $(this).data('id');
        const status    = $(this).val();
        $.post(URL_COMMENT, { _token: CSRF, comment_id: commentId, status: status })
            .done(function (res) {
                Swal.fire({ icon: 'success', title: 'Diperbarui', text: res.message, timer: 1000, showConfirmButton: false });
            });
    });

    $(document).on('click', '.btn-hapus-blog', function () {
        const blogId = $(this).data('id');
        const title  = $(this).data('title');
        Swal.fire({
            title: 'Hapus Blog?',
            text: 'Artikel "' + title + '" beserta komentarnya akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $.post(URL_DELETE, { _token: CSRF, blog_id: blogId })
                .done(function (res) {
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1100, showConfirmButton: false })
                        .then(muatDataBlog);
                });
        });
    });

    document.getElementById('modalBlogDetail')?.addEventListener('hidden.bs.modal', function () {
        destroyBlogEditor();
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    });
})();
</script>
@endsection
