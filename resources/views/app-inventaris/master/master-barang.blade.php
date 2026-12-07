@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    /* =========================================
       MODERN ENTERPRISE UI STYLES
       (ADAPTIVE LIGHT & DARK MODE BOOTSTRAP 5)
       ========================================= */
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --ent-action-bg: #eef2ff;
        --ent-action-color: #3730a3;
        --ent-action-hover-bg: #4f46e5;
        --ent-action-hover-color: #ffffff;
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-action-bg: #1e293b;
        --ent-action-color: #a5b4fc;
        --ent-action-hover-bg: #4f46e5;
        --ent-action-hover-color: #ffffff;
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    /* Adaptive Enterprise Card */
    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-table-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
    }

    /* Hero Banner */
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

    /* Modern Buttons */
    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        cursor: pointer;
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

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover {
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    /* Soft Badges */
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

    /* =========================================================
       FULL-WIDTH FIT TABLE (NO HORIZONTAL SCROLL)
       ========================================================= */
    .ent-table-wrap {
        width: 100%;
        overflow-x: hidden !important;
    }

    .table-custom {
        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 10px 8px;
        letter-spacing: 0.03em;
        white-space: normal;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
    }

    .table-custom tbody tr {
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 9px 8px;
        vertical-align: middle;
        font-size: 0.78rem;
        white-space: normal;
        word-break: break-word;
    }

    .table-custom td:last-child {
        white-space: nowrap;
        word-break: normal;
    }

    .table-custom td img {
        max-width: 48px;
        max-height: 48px;
        object-fit: cover;
        border-radius: 8px;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
    }

    /* DataTables Top & Bottom Controls Padding */
    #example_wrapper > .row:first-child,
    #example_wrapper .dt-layout-row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
    }

    #example_wrapper > .row:last-child,
    #example_wrapper .dt-layout-row:last-child {
        padding: 12px 18px 16px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    #example_wrapper .dt-layout-table {
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    #example_wrapper .dataTables_filter input,
    #example_wrapper .dt-search input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.82rem !important;
        height: 36px !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    #example_wrapper .dataTables_length select,
    #example_wrapper .dt-length select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 8px !important;
        padding: 4px 28px 4px 10px !important;
        height: 34px !important;
        font-size: 0.82rem !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    .page-item.active .page-link {
        background-color: var(--ent-indigo) !important;
        border-color: var(--ent-indigo) !important;
        color: #ffffff !important;
        border-radius: 8px;
    }

    .page-link {
        color: var(--bs-body-color);
        border-radius: 8px;
        margin: 0 2px;
        border: 1px solid var(--ent-grid-border);
        font-weight: 600;
        font-size: 0.8rem;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>
@endsection

@section('content')
<!-- 1. BANNER HEADER ENTERPRISE -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-boxes fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-warehouse me-1"></i> TRANS MANAGEMENT SYSTEM
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Database Aset &amp; Barang Terpusat</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master <span class="fw-normal" style="color: #cbd5e1;">Barang Inventaris</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola data aset &amp; barang perusahaan secara terpusat, tambah barang baru, atau import dari file Excel.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="d-inline-flex gap-2 flex-wrap justify-content-lg-end">
                            <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                                data-bs-toggle="modal" data-bs-target="#modal-master-barang-xl"
                                id="button-add-barang">
                                <i class="fas fa-plus-circle me-1"></i> Tambah Barang
                            </button>
                            <button type="button" class="btn ent-btn ent-btn-success px-3 py-2"
                                data-bs-toggle="modal" data-bs-target="#modal-cabang"
                                id="button-data-barang-cabang">
                                <i class="fas fa-file-excel me-1"></i> Import Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. MAIN DATA TABLE CARD -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Inventaris</h6>
        </div>
        <div class="text-muted small">
            <i class="fas fa-info-circle me-1 text-primary"></i> Kelola data aset &amp; barang perusahaan secara terpusat
        </div>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="ent-table-wrap">
            <table id="example" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>No Inventaris</th>
                        <th>Klasifikasi</th>
                        <th>Merk / Type</th>
                        <th>Tgl Pembelian</th>
                        <th class="text-end">Harga Perolehan</th>
                        <th>Lokasi</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<div class="modal fade" id="modal-master-barang" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 95%;">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close btn-close-white shadow-sm rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-master-barang"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-master-barang-xl" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close btn-close-white shadow-sm rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-master-barang-xl"></div>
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
    $(document).on("click", "#button-add-barang", function(e) {
        e.preventDefault();
        $('#menu-master-barang-xl').html(
            '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Form Barang...</p></div>'
        );
        $.ajax({
            url: "{{ route('master_barang_add') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": 0
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-master-barang-xl').html(data);
        }).fail(function() {
            $('#menu-master-barang-xl').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat form data.</div>');
        });
    });

    $(document).on("click", "#button-simpan-data", function(e) {
        e.preventDefault();
        var data = $("#form-add-data-barang").serialize();
        var nama = $("#nama_barang").val();
        var klasifikasi = $("#klasifikasi").val();
        var tgl_beli = $("#tgl_beli").val();
        var harga_perolehan = $("#dengan-rupiah").val();
        var suplier = $("#suplier").val();
        var lokasi = $("#lokasi").val();

        if (!nama || !klasifikasi || !tgl_beli || !harga_perolehan || !suplier || !lokasi) {
            Swal.fire({
                icon: "error",
                title: "Data Belum Lengkap",
                text: "Mohon lengkapi seluruh field yang wajib diisi!",
                confirmButtonColor: '#4f46e5'
            });
        } else {
            $('#menu-simpan-data').html(
                '<div class="text-center py-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>'
            );
            $.ajax({
                url: "{{ route('master_barang_add_save_data') }}",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf"]').attr("content"),
                },
                type: "POST",
                cache: false,
                data: data,
                dataType: 'html',
            }).done(function(data) {
                $('#menu-simpan-data').html(data);
                location.reload();
            }).fail(function() {
                $('#menu-simpan-data').html('<div class="alert alert-danger rounded-3">Gagal menyimpan data.</div>');
            });
        }
    });

    $(document).on("click", "#button-update-barang", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-master-barang-xl').html(
            '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Data Barang...</p></div>'
        );
        $.ajax({
            url: "{{ route('master_barang_edit') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-master-barang-xl').html(data);
        }).fail(function(xhr) {
            let msg = xhr.responseText || 'Gagal memuat form edit barang.';
            $('#menu-master-barang-xl').html('<div class="alert alert-danger m-3 rounded-3">' + msg + '</div>');
        });
    });

    $(document).on("click", "#button-simpan-update-barang", function(e) {
        e.preventDefault();
        var nama = $("#edit_nama_barang").val();
        var klasifikasi = $("#edit_klasifikasi").val();
        var tgl_beli = $("#edit_tgl_beli").val();
        var harga_perolehan = $("#edit-dengan-rupiah").val();
        var suplier = $("#edit_suplier").val();
        var lokasi = $("#edit_lokasi").val();

        if (!nama || !klasifikasi || !tgl_beli || !harga_perolehan || !suplier || !lokasi) {
            Swal.fire({
                icon: "error",
                title: "Data Belum Lengkap",
                text: "Mohon lengkapi seluruh field yang wajib diisi!",
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        var formData = $("#form-edit-data-barang").serialize();
        var btnContainer = $('#menu-update-data');
        var originalBtnHtml = btnContainer.html();

        btnContainer.html(
            '<button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" disabled><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</button>'
        );

        $.ajax({
            url: "{{ route('master_barang_update_save_data') }}",
            type: "POST",
            cache: false,
            data: formData,
            dataType: 'json',
        }).done(function(res) {
            if (res.status) {
                $('#modal-master-barang-xl').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message || 'Data barang berhasil diperbarui.',
                    timer: 1500,
                    showConfirmButton: false
                });
                $('#example').DataTable().ajax.reload(null, false);
            } else {
                btnContainer.html(originalBtnHtml);
                Swal.fire('Gagal', res.message || 'Gagal memperbarui data.', 'error');
            }
        }).fail(function(xhr) {
            btnContainer.html(originalBtnHtml);
            let msg = xhr.responseJSON?.message || 'Terjadi kesalahan sistem saat memperbarui data.';
            Swal.fire('Error', msg, 'error');
        });
    });

    $(document).ready(function() {
        $('#example').DataTable({
            responsive: false,
            autoWidth: false,
            processing: true,
            serverSide: true,
            ajax: "{{ route('master_barang_show_data') }}",
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari barang / inventaris / lokasi...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            },
            columns: [{
                    data: 'id',
                    width: "4%"
                },
                {
                    data: 'gambar',
                    width: "7%"
                },
                {
                    data: 'nama_barang',
                    width: "13%"
                },
                {
                    data: 'no_inventaris',
                    width: "14%"
                },
                {
                    data: 'kd_inventaris',
                    width: "9%"
                },
                {
                    data: 'merk',
                    width: "11%"
                },
                {
                    data: 'tglbeli',
                    width: "10%"
                },
                {
                    data: 'harga_perolehan',
                    className: 'text-end',
                    width: "12%"
                },
                {
                    data: 'kd_lokasi',
                    width: "6%"
                },
                {
                    data: 'status',
                    className: 'text-center',
                    width: "8%"
                },
                {
                    data: 'btn',
                    className: 'text-center',
                    width: "6%"
                }
            ]
        });
    });
</script>
@endsection
