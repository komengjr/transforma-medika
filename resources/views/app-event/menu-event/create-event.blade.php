@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.82rem;
    }

    .ent-btn:hover {
        transform: translateY(-1px);
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover {
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        color: #ffffff;
    }

    .ent-input,
    .ent-textarea {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        font-size: 0.82rem !important;
    }

    .ent-input:focus,
    .ent-textarea:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .cover-image-container {
        position: relative;
        max-height: 260px;
        overflow: hidden;
    }

    .cover-image-container img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .cover-image-container:hover img {
        transform: scale(1.02);
    }

    .cover-image-overlay {
        position: absolute;
        bottom: 14px;
        right: 14px;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(8px);
        color: #ffffff;
        padding: 8px 16px;
        border-radius: 9999px;
        cursor: pointer;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.22);
        transition: all 0.2s ease;
    }

    .cover-image-overlay:hover {
        background: rgba(15, 23, 42, 0.95);
        transform: translateY(-1px);
    }

    .custom-upload-box {
        border: 2px dashed rgba(99, 102, 241, 0.45);
        border-radius: 12px;
        padding: 18px;
        text-align: center;
        background: rgba(79, 70, 229, 0.04);
        cursor: pointer;
        transition: all 0.2s ease;
        display: block;
    }

    .custom-upload-box:hover {
        border-color: #4f46e5;
        background: rgba(79, 70, 229, 0.09);
    }

    .preview-card-sticky {
        position: sticky;
        top: 20px;
    }

    .preview-event-card {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--ent-grid-border);
    }

    .preview-event-card img {
        height: 180px;
        object-fit: cover;
    }

    input[type="file"] {
        display: none;
    }
</style>
@endsection

@section('content')
<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <img src="{{ asset('img/app.png') }}" alt="App Logo" width="38" height="38" class="img-fluid" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-calendar-plus me-1"></i> EVENT CREATOR
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Publikasi &amp; Jadwal Acara</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                {{ env('APP_NAME') }} <span class="fw-normal" style="color: #cbd5e1;">Tambah Event Baru</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Buat dan publikasikan acara baru lengkap dengan rincian jadwal, lokasi, dan template visual.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="ent-badge" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff;">
                            <i class="fas fa-barcode me-1"></i> Kode: {{ date('YmdHis') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PROGRESS BAR UPLOAD COVER -->
<div class="progress_cover mb-3" style="height: 10px; display: none; border-radius: 10px; overflow: hidden;">
    <div class="progress-bar progress-bar-striped progress-bar-animated bg-info loadings"
        role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
        style="width: 0%; height: 100%">0%</div>
</div>

<!-- 2. COVER IMAGE SECTION -->
<div class="ent-card mb-3">
    <div class="cover-image-container ent-body-surface">
        <img id="card-img-top" src="{{ asset('asset/img/generic/13.jpg') }}" alt="Cover Preview" />
        <input class="d-none" id="upload-cover-image" type="file" />
        <label class="cover-image-overlay mb-0" for="upload-cover-image">
            <i class="fas fa-camera me-2"></i>Ganti Foto Sampul
        </label>
    </div>
</div>

<!-- 3. FORM INPUT EVENT -->
<form id="formEvent" method="post">
    @csrf
    <div class="row g-3">
        <!-- LEFT COLUMN: EVENT DETAILS -->
        <div class="col-lg-8">
            <div class="ent-card mb-3">
                <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
                    <i class="fas fa-info-circle text-primary"></i>
                    <h6 class="mb-0 fw-bold">Detail Informasi Acara</h6>
                </div>
                <div class="card-body p-3 p-md-4 ent-body-surface">
                    <div class="row gx-3 gy-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="event-name">
                                Judul Event <span class="text-danger">*</span>
                            </label>
                            <input class="form-control ent-input" id="event-name" name="title" type="text"
                                placeholder="Masukkan judul acara menarik..." />
                            <input type="text" name="data_code" value="{{ date('YmdHis') }}" hidden>
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="start-date-picker">
                                Waktu Mulai <span class="text-danger">*</span>
                            </label>
                            <input class="form-control ent-input datetimepicker" name="start_date" id="start-date-picker"
                                type="text" placeholder="dd/mm/yy H:i"
                                data-options='{"enableTime":true,"dateFormat":"d/m/y H:i","disableMobile":true}' />
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="end-date-picker">
                                Waktu Selesai <span class="text-danger">*</span>
                            </label>
                            <input class="form-control ent-input datetimepicker" name="end_date" id="end-date-picker"
                                type="text" placeholder="dd/mm/yy H:i"
                                data-options='{"enableTime":true,"dateFormat":"d/m/y H:i","disableMobile":true}' />
                        </div>

                        <div class="col-sm-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-bold small text-uppercase mb-0" style="font-size: 0.65rem;" for="event-venue">
                                    Lokasi / Tempat
                                </label>
                                <button class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" type="button" id="btn-online-event">
                                    <i class="fas fa-globe me-1"></i>Online Event
                                </button>
                            </div>
                            <input class="form-control ent-input" name="venue" id="event-venue" type="text"
                                placeholder="Nama Gedung / Ruangan" />
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="event-address">
                                Alamat Lengkap
                            </label>
                            <input class="form-control ent-input" name="address" id="event-address" type="text"
                                placeholder="Jalan, No. Bangunan, RT/RW" />
                        </div>

                        <div class="col-sm-4">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="event-city">Kota</label>
                            <input class="form-control ent-input" name="city" id="event-city" type="text" placeholder="Nama Kota" />
                        </div>

                        <div class="col-sm-4">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="event-state">Provinsi</label>
                            <input class="form-control ent-input" name="state" id="event-state" type="text" placeholder="Provinsi" />
                        </div>

                        <div class="col-sm-4">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="event-country">Negara</label>
                            <input class="form-control ent-input" name="country" id="event-country" type="text" placeholder="Negara" />
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;" for="event-description">
                                Deskripsi Lengkap Acara
                            </label>
                            <textarea class="form-control ent-textarea" name="desc" id="event-description" rows="5"
                                placeholder="Tuliskan gambaran umum, kriteria peserta, atau hal penting lainnya..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: SIDEBAR UPLOAD & LIVE PREVIEW -->
        <div class="col-lg-4">
            <div class="preview-card-sticky">
                <div class="ent-card mb-3">
                    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
                        <i class="fas fa-image text-primary"></i>
                        <h6 class="mb-0 fw-bold">Template &amp; Preview</h6>
                    </div>
                    <div class="card-body p-3 ent-body-surface">
                        <div class="mb-3">
                            <label class="custom-upload-box mb-0" id="upload-container" for="browseFile">
                                <input type="file" id="browseFile" />
                                <div class="mb-2 text-primary">
                                    <i class="fas fa-cloud-upload-alt fa-2x"></i>
                                </div>
                                <span class="fw-bold d-block small">Upload Template Event</span>
                                <span class="text-muted" style="font-size: 0.72rem;">Format: JPG, JPEG, PNG</span>
                            </label>

                            <div class="progress mt-3" style="height: 10px; display: none; border-radius: 9999px; overflow: hidden;" id="loading-prgress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary loading"
                                    role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                    style="width: 0%; height: 100%">0%</div>
                            </div>

                            <input id="link" type="text" name="link" hidden>
                            <input id="link_cover" type="text" name="link_cover" hidden>
                        </div>

                        <div>
                            <span class="text-uppercase text-muted fw-bold d-block mb-2" style="font-size: 0.65rem; letter-spacing: 0.04em;">
                                <i class="fas fa-eye me-1 text-primary"></i>Tampilan Visual Kartu
                            </span>
                            <div class="preview-event-card ent-body-surface">
                                <img class="w-100" id="videoPreview"
                                    src="https://i.pinimg.com/736x/a5/c2/8a/a5c28a83e4929a3f4775287888cd32f9.jpg"
                                    alt="Preview Template" />
                                <div class="p-3">
                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle mb-1" style="font-size: 0.65rem;">
                                        Live Preview
                                    </span>
                                    <h6 class="fw-bold mb-1 text-truncate" id="preview-event-title">Nama Event Utama</h6>
                                    <div class="text-muted small mb-2" id="preview-event-venue">Lokasi / Tempat Acara</div>
                                    <p class="text-muted small mb-0" id="preview-event-desc"
                                        style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        Deskripsi ringkas event akan muncul secara otomatis pada pratinjau kartu ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- 4. BOTTOM SAVE ACTION BAR -->
<div class="ent-card mt-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <div class="row justify-content-between align-items-center gy-2">
            <div class="col-md">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-check-circle fa-2x text-success d-none d-sm-block"></i>
                    <div>
                        <h6 class="mb-0 fw-bold">Sudah Selesai Mengisi Data?</h6>
                        <p class="text-muted small mb-0">Pastikan seluruh tanggal, informasi lokasi, dan detail acara sudah dikonfirmasi.</p>
                    </div>
                </div>
            </div>
            <div class="col-auto" id="proses-save-event">
                <button type="button" class="btn ent-btn ent-btn-primary px-4 py-2" id="button-save-event">
                    <i class="fas fa-paper-plane me-2"></i>Simpan &amp; Terbitkan Event
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $('#event-name').on('input', function() {
        const val = $(this).val().trim();
        $('#preview-event-title').text(val || 'Nama Event Utama');
    });

    $('#event-venue').on('input', function() {
        const val = $(this).val().trim();
        $('#preview-event-venue').text(val || 'Lokasi / Tempat Acara');
    });

    $('#event-description').on('input', function() {
        const val = $(this).val().trim();
        $('#preview-event-desc').text(val || 'Deskripsi ringkas event akan muncul secara otomatis pada pratinjau kartu ini.');
    });

    $('#btn-online-event').on('click', function() {
        $('#event-venue').val('Online Event').trigger('input');
    });

    $(document).on("click", "#button-save-event", function(e) {
        e.preventDefault();
        var data = $("#formEvent").serialize();
        $('#proses-save-event').html(
            '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_create_save') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function(data) {
            if (data == 1) {
                Swal.fire({
                    title: "Simpan Data Berhasil!",
                    icon: "success",
                    draggable: true
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Something went wrong!"
                });
                $('#proses-save-event').html(
                    '<button type="button" class="btn ent-btn ent-btn-primary px-4 py-2" id="button-save-event"><i class="fas fa-paper-plane me-2"></i>Simpan &amp; Terbitkan Event</button>'
                );
            }
        }).fail(function() {
            $('#proses-save-event').html('<span class="text-danger fw-bold small">Gagal Menyimpan Data</span>');
        });
    });
</script>

<script type="text/javascript">
    var browseFile = $('#browseFile');
    if (typeof Resumable !== 'undefined' && browseFile.length) {
        var resumable = new Resumable({
            target: "{{ route('menu_event_data_upload_template') }}",
            query: {
                _token: '{{ csrf_token() }}'
            },
            fileType: ['jpg', 'jpeg', 'png'],
            headers: {
                'Accept': 'application/json'
            },
            testChunks: false,
            throttleProgressCallbacks: 1,
        });

        resumable.assignBrowse(browseFile[0]);

        resumable.on('fileAdded', function() {
            showProgres();
            resumable.upload();
        });

        resumable.on('fileProgress', function(file) {
            updateProgres(Math.floor(file.progress() * 100));
        });

        resumable.on('fileSuccess', function(file, response) {
            response = JSON.parse(response);
            $('#videoPreview').attr('src', response.path);
            $('#link').val(response.filename);
            hideProgres();
        });

        resumable.on('fileError', function() {
            Swal.fire('Error', 'Gagal mengunggah template.', 'error');
            hideProgres();
        });
    }

    var progress = $('#loading-prgress');

    function showProgres() {
        progress.find('.loading').css('width', '0%').html('0%').removeClass('bg-info');
        progress.show();
    }

    function updateProgres(value) {
        progress.find('.loading').css('width', `${value}%`).html(`${value}%`);
    }

    function hideProgres() {
        progress.hide();
    }
</script>

<script type="text/javascript">
    var CoverFile = $('#upload-cover-image');
    if (typeof Resumable !== 'undefined' && CoverFile.length) {
        var resumableCover = new Resumable({
            target: "{{ route('menu_event_data_upload_cover') }}",
            query: {
                _token: '{{ csrf_token() }}'
            },
            fileType: ['jpg', 'jpeg', 'png'],
            headers: {
                'Accept': 'application/json'
            },
            testChunks: false,
            throttleProgressCallbacks: 1,
        });

        resumableCover.assignBrowse(CoverFile[0]);

        resumableCover.on('fileAdded', function() {
            showProgress();
            resumableCover.upload();
        });

        resumableCover.on('fileProgress', function(file) {
            updateProgress(Math.floor(file.progress() * 100));
        });

        resumableCover.on('fileSuccess', function(file, response) {
            response = JSON.parse(response);
            $('#card-img-top').attr('src', response.path);
            $('#link_cover').val(response.filename);
            hideProgress();
        });

        resumableCover.on('fileError', function() {
            Swal.fire('Error', 'Gagal mengunggah foto sampul.', 'error');
            hideProgress();
        });
    }

    var progress_cover = $('.progress_cover');

    function showProgress() {
        progress_cover.find('.loadings').css('width', '0%').html('0%').removeClass('bg-info');
        progress_cover.show();
    }

    function updateProgress(value) {
        progress_cover.find('.loadings').css('width', `${value}%`).html(`${value}%`);
    }

    function hideProgress() {
        progress_cover.hide();
    }
</script>
@endsection
