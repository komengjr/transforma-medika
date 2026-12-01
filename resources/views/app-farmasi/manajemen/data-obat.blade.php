@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.24);
        --ent-card-bg: #ffffff;
        --ent-surface-soft: rgba(79, 70, 229, 0.06);
        --ent-input-bg: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-card-bg: #0f172a;
        --ent-surface-soft: rgba(99, 102, 241, 0.12);
        --ent-input-bg: #1e293b;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--ent-card-bg);
        color: var(--bs-body-color);
        overflow: hidden;
        height: 100%;
    }

    .ent-card>.card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-panel-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
        border-bottom: 1px solid rgba(148, 163, 184, 0.22) !important;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        cursor: pointer;
        font-size: 0.78rem;
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff !important;
    }

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff !important;
    }

    .ent-btn-warning {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        border: none;
        color: #ffffff !important;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.02em;
    }

    .ent-input,
    .form-control,
    .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--ent-input-bg) !important;
        font-size: 0.8rem !important;
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        background-color: transparent !important;
        --bs-table-bg: transparent;
        --bs-table-accent-bg: transparent;
        --bs-table-color: var(--bs-body-color);
        --bs-table-border-color: var(--ent-grid-border);
    }

    .table-custom thead th {
        background-color: var(--ent-surface-soft) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border: 1px solid var(--ent-grid-border) !important;
        padding: 11px 10px;
        text-align: center;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 10px;
        vertical-align: middle;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .panel-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 380px;
        text-align: center;
        padding: 2rem 1.25rem;
        border: 1px dashed var(--ent-grid-border);
        border-radius: 12px;
        background-color: var(--ent-surface-soft);
    }
</style>
@endsection

@section('content')
<!-- HEADER BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-pills text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge bg-primary text-white">
                                    <i class="fas fa-capsules me-1"></i> MANAJEMEN FARMASI
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Katalog Obat &amp; Batch Kedaluwarsa</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="color: #ffffff;">
                                Master Data Obat &amp; <span class="fw-normal" style="color: #cbd5e1;">Monitoring Batch</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="fw-bold" style="font-size: 0.82rem; color: #ffffff;">
                                <i class="fas fa-boxes-stacked me-2 text-info"></i> Total Master: {{ count($data) }} Obat
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN DUAL-PANEL LAYOUT -->
<div class="row g-3 mb-4">

    <!-- KOLOM KIRI: MASTER DATA OBAT -->
    <div class="col-lg-6">
        <div class="ent-card">
            <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-table-list text-primary"></i>
                    <h6 class="fw-bold mb-0">Daftar Master Obat</h6>
                </div>
                <button class="btn btn-sm ent-btn ent-btn-success px-3 py-2" data-bs-toggle="modal" data-bs-target="#modal-obat" id="button-add-obat">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Master Baru
                </button>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive" id="data-table-obat">
                    <table id="example" class="table table-custom align-middle w-100 mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 45px;">No</th>
                                <th class="text-start">Nama Obat</th>
                                <th class="text-start">Kategori &amp; Satuan</th>
                                <th class="text-center">Stok Min</th>
                                <th class="text-center" style="width: 115px;">Data Batch</th>
                                <th class="text-center" style="width: 75px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataBody">
                            @php $no = 1; @endphp
                            @foreach ($data as $datas)
                            <tr>
                                <td class="text-center font-mono-code fw-bold">{{ $no++ }}</td>
                                <td class="text-start">
                                    <div class="fw-bold">{{ $datas->farm_data_obat_name }}</div>
                                    <small class="text-secondary fw-semibold">{{ $datas->farm_data_jenis_name ?? '-' }}</small>
                                </td>
                                <td class="text-start">
                                    <div class="fw-semibold mb-1">{{ $datas->farm_data_obat_cat ?? '-' }}</div>
                                    <span class="ent-badge bg-primary text-white">{{ $datas->farm_data_satuan_name ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="ent-badge bg-danger text-white font-mono-code">{{ $datas->farm_data_obat_stok_minimum ?? 0 }}</span>
                                </td>
                                <td class="text-center">
                                    @php
                                    $totalBatch = DB::table('farm_penerimaan_barang_detail as d')
                                    ->join('farm_penerimaan_barang as g', 'g.farm_grn_code', '=', 'd.farm_grn_code')
                                    ->where('d.farm_data_obat_code', $datas->farm_data_obat_code)
                                    ->count();
                                    @endphp
                                    <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-2 py-1 btn-load-batch" data-code="{{ $datas->farm_data_obat_code }}" title="Lihat List Batch">
                                        <i class="fas fa-list me-1"></i> {{ $totalBatch }} Batch
                                    </button>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm ent-btn ent-btn-warning px-2 py-1 btn-update-data-obat" data-bs-toggle="modal" data-bs-target="#modal-obat" data-code="{{ $datas->farm_data_obat_code }}" title="Edit Master Obat">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: PANEL DETAIL BATCH DINAMIS -->
    <div class="col-lg-6">
        <div class="ent-card">
            <div class="card-header ent-panel-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-boxes-packing text-info"></i>
                    <h6 class="fw-bold mb-0 text-white">Detail Batch Obat</h6>
                </div>
                <span class="ent-badge bg-info text-dark">Panel Batch</span>
            </div>
            <div class="card-body p-3" id="panel-kanan-batch">
                <div class="panel-placeholder">
                    <i class="fas fa-box-open fs-2 text-primary mb-3"></i>
                    <h6 class="fw-bold mb-1">Pilih Obat di Tabel Samping</h6>
                    <small class="text-secondary">Klik tombol <strong>Batch</strong> pada salah satu obat untuk melihat rincian batch, stok, dan tanggal kedaluwarsa dari penerimaan barang.</small>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('base.js')
<!-- MODAL CONTAINER (Hanya untuk Tambah/Edit Master Obat Utama) -->
<div class="modal fade" id="modal-obat" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content ent-card h-auto">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <!-- <button type="button" class="btn-close btn btn-sm d-flex align-items-center justify-content-center" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <div id="menu-obat"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#example').DataTable({
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Cari master obat..."
            }
        });
    });
</script>

<script>
    // ================= AKSI MASTER DATA OBAT (Tampil di Modal) ================= //
    // ================= AKSI MASTER DATA OBAT (Tampil di Modal) ================= //

    $(document).on("click", "#button-add-obat", function(e) {
        e.preventDefault();
        $('#menu-obat').html('<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"></div></div>');
        $.ajax({
            url: "{{ route('manajemen_farmasi_data_obat_add') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-obat').html(data);
        }).fail(function() {
            $('#menu-obat').html('<div class="alert alert-danger fw-semibold m-3">Gagal memuat form tambah obat.</div>');
        });
    });

    $(document).on("click", ".btn-update-data-obat", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-obat').html('<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"></div></div>');
        $.ajax({
            url: "{{ route('manajemen_farmasi_data_obat_update') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-obat').html(data);
        }).fail(function() {
            $('#menu-obat').html('<div class="alert alert-danger fw-semibold m-3">Gagal memuat form update obat.</div>');
        });
    });

    $(document).on("click", "#button-simpan-data-obat", function(e) {
        e.preventDefault();
        const formEl = document.getElementById("form-input-obat");
        if (!formEl) return;

        if (!formEl.checkValidity()) {
            formEl.reportValidity();
            return;
        }

        const btn = $(this);
        const originalHtml = btn.html();
        btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');

        const formData = new FormData(formEl);
        if ($("#is_active_obat").length) {
            formData.set("is_active", $("#is_active_obat").is(":checked") ? "1" : "0");
        }

        $.ajax({
            url: "{{ route('manajemen_farmasi_data_obat_save') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'html',
        }).done(function(data) {
            btn.prop("disabled", false).html(originalHtml);
            if (String(data).trim() == "0") {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Kesalahan menyimpan data!"
                });
            } else {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Master obat disimpan!",
                    timer: 1800,
                    showConfirmButton: false
                });
                $('#modal-obat').modal('hide');
                location.reload();
            }
        }).fail(function() {
            btn.prop("disabled", false).html(originalHtml);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Terjadi kesalahan saat mengirim data obat."
            });
        });
    });

    $(document).on("click", "#button-save-update-data-obat", function(e) {
        e.preventDefault();
        const formEl = document.getElementById("form-update-obat");
        if (!formEl) return;

        if (!formEl.checkValidity()) {
            formEl.reportValidity();
            return;
        }

        const btn = $(this);
        const originalHtml = btn.html();
        btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin me-1"></i> Memperbarui...');

        const formData = new FormData(formEl);
        if ($("#is_active_obat_update").length) {
            formData.set("is_active", $("#is_active_obat_update").is(":checked") ? "1" : "0");
        }

        $.ajax({
            url: "{{ route('manajemen_farmasi_data_obat_update_save') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'html',
        }).done(function(data) {
            btn.prop("disabled", false).html(originalHtml);
            if (String(data).trim() == "0") {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Gagal memperbarui data!"
                });
            } else {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Master obat diperbarui!",
                    timer: 1800,
                    showConfirmButton: false
                });
                $('#modal-obat').modal('hide');
                location.reload();
            }
        }).fail(function() {
            btn.prop("disabled", false).html(originalHtml);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Terjadi kesalahan saat memperbarui data obat."
            });
        });
    });

    // ================= AKSI DETAIL BATCH (Tampil di Kolom Kanan) ================= //

    $(document).on("click", ".btn-load-batch", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#panel-kanan-batch').html('<div class="py-5 text-center"><div class="spinner-border text-primary mb-2" role="status"></div><p class="fw-semibold mb-0">Memuat data batch...</p></div>');

        $.ajax({
            url: "{{ route('manajemen_farmasi_data_obat_batch_detail') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#panel-kanan-batch').html(data);
        }).fail(function() {
            $('#panel-kanan-batch').html('<div class="alert alert-danger fw-semibold m-2">Gagal memuat detail batch.</div>');
        });
    });
</script>
@endsection
