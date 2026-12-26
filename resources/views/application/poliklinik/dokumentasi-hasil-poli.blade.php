@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-solid-bg: #ffffff;
    }
    [data-bs-theme="dark"], .dark { --ent-solid-bg: #0f172a; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .font-mono-code { font-family: 'JetBrains Mono', monospace; }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }
    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 18px;
        color: #fff;
    }
    .form-floating-custom { position: relative; }
    .form-floating-custom label {
        position: absolute; top: 5px; left: 11px;
        font-size: 0.64rem; font-weight: 700; text-transform: uppercase;
        color: var(--bs-secondary-color, #64748b); pointer-events: none; z-index: 5;
    }
    .form-floating-custom .form-control,
    .form-floating-custom .form-select {
        padding-top: 18px; padding-bottom: 5px; padding-left: 11px;
        font-size: 0.8rem; font-weight: 600; height: 44px;
        border: 1px solid var(--ent-grid-border) !important; border-radius: 10px !important;
    }
    .btn-search-modern {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none; border-radius: 10px; color: #fff; font-weight: 600; height: 44px;
    }
    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        max-height: calc(100vh - 2rem);
        display: flex; flex-direction: column; overflow: hidden;
    }
    #modal-dokumentasi-poli .modal-body { overflow-y: auto; max-height: calc(100vh - 9.5rem); }

    @media print {
        body * { visibility: hidden !important; }
        #areaRekapanPoli, #areaRekapanPoli * { visibility: visible !important; }
        #areaRekapanPoli { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>
@endsection

@section('content')
@php
    $urlFind   = route('verifikasi_poliklinik_dokumentasi_hasil_find', ['akses' => $akses, 'id' => $code]);
    $urlDetail = route('verifikasi_poliklinik_dokumentasi_hasil_detail', ['akses' => $akses, 'id' => $code]);
    $urlSave   = route('verifikasi_poliklinik_dokumentasi_hasil_save', ['akses' => $akses, 'id' => $code]);
    $urlVerify = route('verifikasi_poliklinik_dokumentasi_hasil_verify', ['akses' => $akses, 'id' => $code]);
@endphp

<div class="card ent-header-banner mb-3 no-print">
    <div class="card-body p-3 p-lg-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge rounded-pill bg-info text-dark mb-1">Poliklinik &bull; Dokumentasi &amp; Rekapan</span>
            <h4 class="fw-bold mb-0 text-white">Dokumentasi &amp; Rekapan Hasil Poliklinik</h4>
            <div class="small" style="color:#cbd5e1;">Pencatatan SOAP/diagnosa, verifikasi hasil poli, dan rekapitulasi per unit poliklinik.</div>
        </div>
        <button type="button" class="btn btn-light text-primary fw-semibold rounded-3 px-3" id="btnCetakRekapan">
            <i class="fas fa-print me-1"></i> Cetak Rekapan Poli
        </button>
    </div>
</div>

<div class="card ent-card mb-4 no-print">
    <div class="card-body p-3 p-lg-4">
        <div class="row g-2.5 align-items-end mb-3">
            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label>Poliklinik</label>
                    <select class="form-select select2-poli" id="filter_poli" data-placeholder="Semua Poliklinik">
                        <option value="">Semua Poliklinik</option>
                        @foreach($poliList ?? [] as $pl)
                            <option value="{{ $pl->id }}">{{ $pl->nama_poli }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-2">
                <div class="form-floating-custom">
                    <label>Dokter Pemeriksa</label>
                    <select class="form-select select2-poli" id="filter_dokter" data-placeholder="Semua Dokter">
                        <option value="">Semua Dokter</option>
                        @foreach($dokterList ?? [] as $dk)
                            @php
                                $namaDokter = $dk->nama_lengkap ?? ($dk->nama_dokter ?? '-');
                                $spesialis  = $dk->nama_spesialis ?? '';
                                $kodeDokter = $dk->kode_dokter ?? '';
                            @endphp
                            <option value="{{ $dk->id }}">
                                {{ $namaDokter }}{{ $spesialis ? ' — ' . $spesialis : '' }}{{ $kodeDokter ? ' (' . $kodeDokter . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-2">
                <div class="form-floating-custom">
                    <label>Status Hasil</label>
                    <select class="form-select" id="filter_status_hasil">
                        <option value="">Semua Status</option>
                        <option value="BELUM_DIISI">BELUM DIISI</option>
                        <option value="DRAFT">DRAFT</option>
                        <option value="REVISI">REVISI</option>
                        <option value="VERIFIED">VERIFIED</option>
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label>Rentang Tanggal</label>
                    <input type="text" class="form-control datetimepicker" id="filter_tanggal"
                        value="{{ date('Y-m-d') }} to {{ date('Y-m-d') }}"
                        data-options='{"mode":"range","dateFormat":"Y-m-d","disableMobile":true}'>
                </div>
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button type="button" class="btn btn-search-modern" id="btnTampilkanHasil">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
        </div>

        <div class="row g-2 align-items-center mb-3">
            <div class="col-md-5">
                <input type="text" class="form-control form-control-sm" id="filter_keyword"
                    placeholder="Cari No. Registrasi / Nama Pasien / PID (opsional)...">
            </div>
            <div class="col-md-7 d-flex flex-wrap justify-content-md-end align-items-center gap-2 small text-muted font-mono-code">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3" id="btnResetFilterPoli">
                    <i class="fas fa-undo me-1"></i> Reset
                </button>
                <span>Kode Akses: {{ $code }}</span>
            </div>
        </div>

        <div id="areaRekapanPoli" class="pt-3 border-top">
            <div class="text-center py-5 text-muted">
                <i class="fas fa-notes-medical fs-2 mb-2 text-primary"></i>
                <div class="fw-semibold">Silakan pilih filter lalu klik <strong>Tampilkan</strong> untuk memuat dokumentasi &amp; rekapan hasil poli.</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<div class="modal fade" id="modal-dokumentasi-poli" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content modal-ent-content">
            <div id="body-modal-dokumentasi-poli"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
(function () {
    const URL_FIND   = "{{ $urlFind }}";
    const URL_DETAIL = "{{ $urlDetail }}";
    const URL_SAVE   = "{{ $urlSave }}";
    const URL_VERIFY = "{{ $urlVerify }}";
    const CSRF       = "{{ csrf_token() }}";

    if (window.jQuery && $.fn.select2) {
        $('.select2-poli').each(function () {
            const $el = $(this);
            $el.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $el.data('placeholder') || 'Pilih',
                allowClear: true
            });
        });
    }

    function muatHasilPoli() {
        $('#areaRekapanPoli').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
        $.post(URL_FIND, {
            _token: CSRF,
            poli_id: $('#filter_poli').val(),
            doctor_id: $('#filter_dokter').val(),
            status_hasil: $('#filter_status_hasil').val(),
            keyword: ($('#filter_keyword').val() || '').trim(),
            tanggal: ($('#filter_tanggal').val() || '').trim()
        }).done(function (html) {
            $('#areaRekapanPoli').html(html);
            if ($.fn.DataTable.isDataTable('#table_dokumentasi_poli')) {
                $('#table_dokumentasi_poli').DataTable().clear().destroy();
            }
            if ($('#table_dokumentasi_poli tbody tr').length > 0) {
                $('#table_dokumentasi_poli').DataTable({ responsive: true, pageLength: 25 });
            }
        }).fail(function () {
            $('#areaRekapanPoli').html('<div class="alert alert-danger">Gagal memuat rekapan hasil poliklinik.</div>');
        });
    }

    $('#btnTampilkanHasil').on('click', muatHasilPoli);
    $('#filter_keyword').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            muatHasilPoli();
        }
    });
    $('#btnResetFilterPoli').on('click', function () {
        $('#filter_poli').val('').trigger('change');
        $('#filter_dokter').val('').trigger('change');
        $('#filter_status_hasil').val('');
        $('#filter_keyword').val('');
        $('#filter_tanggal').val("{{ date('Y-m-d') }} to {{ date('Y-m-d') }}");
    });
    $('#btnCetakRekapan').on('click', function () { window.print(); });

    $(document).on('click', '.btn-buka-dokumentasi', function () {
        const regId = $(this).data('reg-id');
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-dokumentasi-poli'));
        $('#body-modal-dokumentasi-poli').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');
        modal.show();

        $.post(URL_DETAIL, { _token: CSRF, registrasi_id: regId })
            .done(function (html) { $('#body-modal-dokumentasi-poli').html(html); })
            .fail(function () { $('#body-modal-dokumentasi-poli').html('<div class="p-4 text-danger">Gagal memuat form dokumentasi.</div>'); });
    });

    $(document).on('submit', '#formSimpanDokumentasiPoli', function (e) {
        e.preventDefault();
        $.post(URL_SAVE, $(this).serialize())
            .done(function (res) {
                Swal.fire({ icon: 'success', title: 'Tersimpan', text: res.message, timer: 1200, showConfirmButton: false })
                    .then(function () { muatHasilPoli(); });
            })
            .fail(function (xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menyimpan.' });
            });
    });

    $(document).on('submit', '#formVerifikasiDokumentasiPoli', function (e) {
        e.preventDefault();
        $.post(URL_VERIFY, $(this).serialize())
            .done(function (res) {
                Swal.fire({ icon: 'success', title: 'Terverifikasi', text: res.message, timer: 1200, showConfirmButton: false })
                    .then(function () {
                        bootstrap.Modal.getInstance(document.getElementById('modal-dokumentasi-poli'))?.hide();
                        muatHasilPoli();
                    });
            })
            .fail(function (xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal verifikasi.' });
            });
    });

    document.getElementById('modal-dokumentasi-poli')?.addEventListener('hidden.bs.modal', function () {
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    });
})();
</script>
@endsection
