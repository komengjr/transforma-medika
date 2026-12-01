@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    /* =========================================
       MODERN ENTERPRISE HEALTHCARE UI STYLES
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
        --ent-dropdown-bg: #ffffff;
        --ent-dropdown-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-dropdown-bg: #0f172a;
        --ent-dropdown-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Adaptive Enterprise Card */
    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: transparent;
        overflow: hidden;
    }

    .ent-card>.card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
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

    .ent-header-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -5%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
        pointer-events: none;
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

    .ent-btn-warning {
        background-color: rgba(245, 158, 11, 0.15);
        border: 1px solid rgba(245, 158, 11, 0.4);
        color: #d97706;
    }

    .ent-btn-warning:hover {
        background-color: #f59e0b;
        border-color: #f59e0b;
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

    /* Adaptive Floating Filters */
    .form-floating-custom {
        position: relative;
    }

    .form-floating-custom label {
        position: absolute;
        top: 5px;
        left: 11px;
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color, #64748b);
        pointer-events: none;
        z-index: 5;
        background: transparent;
    }

    .form-control {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--ent-dropdown-bg) !important;
        font-size: 0.82rem !important;
        min-height: 38px;
        transition: all 0.2s ease;
    }

    .ent-input,
    .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--ent-dropdown-bg) !important;
        padding-top: 18px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        font-size: 0.8rem !important;
        height: 44px !important;
        transition: all 0.2s ease;
    }

    .ent-input:focus,
    .form-control:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    /* Transparent Table with Colored Grid Borders */
    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        background-color: transparent !important;
        --bs-table-bg: transparent;
        --bs-table-accent-bg: transparent;
        --bs-table-striped-bg: rgba(99, 102, 241, 0.03);
        --bs-table-hover-bg: rgba(79, 70, 229, 0.08);
        --bs-table-color: var(--bs-body-color);
        --bs-table-border-color: var(--ent-grid-border);
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.09) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 13px 12px;
        letter-spacing: 0.04em;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 18px !important;
    }

    .table-custom tbody tr {
        background-color: transparent !important;
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 11px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 18px !important;
    }

    /* DataTables Top & Bottom Controls Padding (Adaptive Transparent) */
    #table-order-internal_wrapper>.row:first-child,
    #table-order-internal_wrapper .dt-layout-row:first-child {
        padding: 16px 20px 12px 20px;
        margin: 0 !important;
        background-color: transparent;
    }

    #table-order-internal_wrapper>.row:last-child,
    #table-order-internal_wrapper .dt-layout-row:last-child {
        padding: 14px 20px 18px 20px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
        background-color: transparent;
    }

    #table-order-internal_wrapper .dt-layout-table {
        margin: 0 !important;
    }

    #table-order-internal_wrapper .dataTables_filter input,
    #table-order-internal_wrapper .dt-search input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.82rem !important;
        height: 36px !important;
        background-color: var(--ent-dropdown-bg) !important;
        color: var(--bs-body-color) !important;
    }

    #table-order-internal_wrapper .dataTables_filter input:focus,
    #table-order-internal_wrapper .dt-search input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    #table-order-internal_wrapper .dataTables_length select,
    #table-order-internal_wrapper .dt-length select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 8px !important;
        padding: 4px 28px 4px 10px !important;
        height: 34px !important;
        font-size: 0.82rem !important;
        background-color: var(--ent-dropdown-bg) !important;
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
        background-color: transparent;
        border-radius: 8px;
        margin: 0 2px;
        border: 1px solid var(--ent-grid-border);
        font-weight: 600;
        font-size: 0.8rem;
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

    /* Modal Adaptive */
    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--ent-dropdown-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .modal-ent-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%) !important;
        color: #ffffff !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 16px 22px;
    }

    .ent-info-box {
        background-color: rgba(79, 70, 229, 0.05);
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 16px;
    }

    .ent-row-disabled td {
        opacity: 0.65;
        background-color: rgba(148, 163, 184, 0.08) !important;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }
</style>
@endsection

@section('content')
<!-- HEADER HERO BANNER ENTERPRISE -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-pills fs-4 text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-prescription-bottle-alt me-1"></i> MANAJEMEN FARMASI
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">E-Resep Internal</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Order Pasien Internal <span class="fw-normal" style="color: #cbd5e1;">(E-Resep)</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-list-alt me-2 text-info"></i> Antrean Order Resep Internal
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN DATA TABLE CARD -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4">
        <form id="form-filter" onsubmit="event.preventDefault(); reloadTable();">
            <div class="row align-items-center g-2">

                <!-- TOMBOL AKSI UTAMA -->
                <div class="col-12 col-md-auto d-flex align-items-center justify-content-between gap-2">
                    <button class="btn btn-sm ent-btn ent-btn-primary px-3 py-2 d-flex align-items-center gap-2" style="height: 44px;"
                        type="submit" id="button-filter-data" data-bs-toggle="tooltip" title="Terapkan Filter Data">
                        <i class="fas fa-search"></i>
                        <span class="d-sm-inline fw-semibold">Filter</span>
                    </button>

                    <button class="btn btn-sm ent-btn ent-btn-warning px-3 py-2 d-md-none d-flex align-items-center gap-1" style="height: 44px;"
                        type="button" data-bs-toggle="collapse" data-bs-target="#collapseFilterMobile" aria-expanded="false" aria-controls="collapseFilterMobile">
                        <i class="fas fa-filter"></i>
                        <span>Filter</span>
                        <i class="fas fa-chevron-down ms-1"></i>
                    </button>
                </div>

                <!-- CONTAINER DERETAN FILTER -->
                <div class="col-12 col-md collapse d-md-block" id="collapseFilterMobile">
                    <div class="row g-2 align-items-center mt-2 mt-md-0 pt-2 pt-md-0 border-top border-md-0">

                        <!-- Filter Dari Tanggal -->
                        <div class="col-12 col-sm-6 col-md">
                            <div class="form-floating-custom">
                                <label for="start_date">Dari Tanggal</label>
                                <input class="form-control ent-input font-mono-code" type="date" id="start_date" name="start_date" value="{{ date('Y-m-01') }}" />
                            </div>
                        </div>

                        <!-- Filter Sampai Tanggal -->
                        <div class="col-12 col-sm-6 col-md">
                            <div class="form-floating-custom">
                                <label for="end_date">Sampai Tanggal</label>
                                <input class="form-control ent-input font-mono-code" type="date" id="end_date" name="end_date" value="{{ date('Y-m-d') }}" />
                            </div>
                        </div>

                        <!-- Filter Kategori Layanan -->
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="kategori_layanan">Kategori Layanan</label>
                                <select class="form-select ent-input" id="kategori_layanan" name="kategori_layanan">
                                    <option value="ALL">-- Semua Layanan --</option>
                                    <option value="IGD">IGD (Gawat Darurat)</option>
                                    <option value="RANAP">Rawat Inap</option>
                                    <option value="POLIKLINIK">Rawat Jalan / Poliklinik</option>
                                </select>
                            </div>
                        </div>

                        <!-- Filter Pencarian -->
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="keyword">Pencarian</label>
                                <input class="form-control ent-input" type="text" id="keyword" name="keyword" placeholder="Cari No Reg / Nama / RM..." />
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive pb-3">
            <table id="table-order-internal" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 55px;">No</th>
                        <th>Tgl Order &amp; No Reg</th>
                        <th>Pasien &amp; RM</th>
                        <th>Kategori &amp; Ruangan</th>
                        <th>Dokter DPJP</th>
                        <th class="text-center">Status Order</th>
                        <th class="text-center" style="width: 155px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data dimuat via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DETAIL ORDER RESEP -->
<div class="modal fade" id="modalDetailOrder" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content modal-ent-content">
            <div class="modal-header modal-ent-header">
                <h6 class="modal-title fw-bold text-white d-flex align-items-center mb-0">
                    <i class="fas fa-prescription-bottle-alt text-info me-2"></i>
                    Rincian Order Resep: <span id="detail_nama_pasien" class="text-info ms-1"></span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4">
                <div class="row g-3 mb-3 align-items-center">
                    <div class="col-md-7">
                        <div class="ent-info-box">
                            <table class="table table-sm table-borderless mb-0 small fw-semibold">
                                <tr>
                                    <td width="135" class="text-muted py-1">No. Registrasi</td>
                                    <td width="14" class="py-1">:</td>
                                    <td id="lbl_no_reg" class="fw-bold text-primary font-mono-code py-1">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Kategori Layanan</td>
                                    <td class="py-1">:</td>
                                    <td id="lbl_kategori_layanan" class="fw-bold py-1">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Dokter Pengirim</td>
                                    <td class="py-1">:</td>
                                    <td id="lbl_dokter" class="fw-bold py-1">-</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <span class="ent-badge bg-info bg-opacity-15 text-white border border-info border-opacity-25" id="lbl_status_verifikasi">
                            Status: Menunggu
                        </span>
                    </div>
                </div>

                <div class="table-responsive rounded-3 mb-2" style="border: 1px solid var(--ent-grid-border);">
                    <table class="table table-custom align-middle text-center w-100">
                        <thead>
                            <tr>
                                <th class="py-2 px-3 text-start">Nama Obat</th>
                                <th class="py-2 px-3 text-center" style="width: 65px;">Qty</th>
                                <th class="py-2 px-3 text-start" style="width: 150px;">Signa</th>
                                <th class="py-2 px-3 text-end" style="width: 125px;">Harga Satuan</th>
                                <th class="py-2 px-3 text-end" style="width: 130px;">Subtotal</th>
                                <th class="py-2 px-3 text-center" style="width: 90px;">Sedia?</th>
                                <th class="py-2 px-3 text-start" style="width: 190px;">Keterangan / Notes</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-detail-resep">
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Memuat rincian obat...</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr style="background-color: rgba(79, 70, 229, 0.06);">
                                <td colspan="4" class="text-end fw-bold px-3 py-2 text-uppercase small">Total Biaya Resep (Tersedia):</td>
                                <td class="text-end fw-bold text-success font-mono-code px-3 py-2" id="total-resep-text">Rp 0</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer px-4 py-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid var(--ent-grid-border);">
                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold px-3" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-sm ent-btn ent-btn-success py-2 px-4" id="btn-proses-farmasi">
                    <i class="fas fa-check-circle me-1"></i> Proses Penjualan Farmasi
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let tableOrderInternal;
    let currentRegistrasiId = null;

    $(document).ready(function() {
        tableOrderInternal = $('#table-order-internal').DataTable({
            processing: true,
            serverSide: false,
            responsive: true,
            ajax: {
                url: "{{ route('farmasi.order.internal.data') }}",
                type: "GET",
                data: function(d) {
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.kategori_layanan = $('#kategori_layanan').val();
                    d.keyword = $('#keyword').val();
                }
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    },
                    orderable: false,
                    searchable: false,
                    className: 'text-center font-mono-code fw-semibold'
                },
                {
                    data: 'no_registrasi',
                    render: function(data, type, row) {
                        return `<span class="fw-bold text-primary font-mono-code">${data}</span><br>
                                <small class="text-muted font-mono-code"><i class="far fa-clock me-1"></i>${row.tgl_order}</small>`;
                    }
                },
                {
                    data: 'nama_pasien',
                    render: function(data, type, row) {
                        return `<span class="fw-bold">${data}</span><br>
                                <small class="text-muted font-mono-code">RM: ${row.pid}</small>`;
                    }
                },
                {
                    data: 'kategori',
                    render: function(data, type, row) {
                        let badgeClass = data === 'IGD' ?
                            'bg-danger bg-opacity-15 text-white' :
                            (data === 'RANAP' ?
                                'bg-warning bg-opacity-20 text-white' :
                                'bg-primary bg-opacity-15 text-white');
                        return `<span class="ent-badge ${badgeClass} mb-1">${data}</span><br>
                                <small class="fw-semibold">${row.nama_ruangan}</small>`;
                    }
                },
                {
                    data: 'nama_dokter',
                    name: 'nama_dokter',
                    className: 'fw-semibold'
                },
                {
                    data: 'status_order',
                    className: 'text-center',
                    render: function(data) {
                        let badgeClass = data === 'Selesai' ?
                            'bg-success bg-opacity-15 text-white' :
                            'bg-warning bg-opacity-20 text-white';
                        return `<span class="ent-badge ${badgeClass}">${data}</span>`;
                    }
                },
                {
                    data: null,
                    className: 'text-center',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        const regId = row.registrasi_id ?? '';
                        const namaPasien = row.nama_pasien ?? '-';
                        const kategori = row.kategori ?? '-';
                        const dokter = row.nama_dokter ?? '-';
                        const noReg = row.no_registrasi ?? '-';

                        return `
            <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3 py-1.5" onclick="lihatDetailOrder('${regId}', '${namaPasien}', '${kategori}', '${dokter}', '${noReg}')">
                <i class="fas fa-eye me-1"></i> Detail Order
            </button>
        `;
                    }
                }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari nama, RM, atau No Reg...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ order",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "<i class='fas fa-chevron-right'></i>",
                    previous: "<i class='fas fa-chevron-left'></i>"
                },
                processing: `
                    <div class="py-4 text-center">
                        <div class="spinner-border text-primary mb-2" style="width: 2rem; height: 2rem;" role="status"></div>
                        <span class="fw-semibold small d-block">Memuat data order resep...</span>
                    </div>
                `
            }
        });

        $(document).on('change', '.switch-ketersediaan', function() {
            hitungUlangTotalResep();
        });
    });

    function reloadTable() {
        tableOrderInternal.ajax.reload(null, false);
    }

    function lihatDetailOrder(registrasiId, namaPasien, kategori, dokter, noReg) {
        currentRegistrasiId = registrasiId;
        $('#detail_nama_pasien').text(namaPasien);
        $('#lbl_no_reg').text(noReg);
        $('#lbl_kategori_layanan').text(kategori);
        $('#lbl_dokter').text(dokter);

        $('#tbody-detail-resep').html('<tr><td colspan="7" class="text-center py-4 text-muted">Memuat data order resep...</td></tr>');
        $('#total-resep-text').text('Rp 0');

        $('#modalDetailOrder').modal('show');

        $.ajax({
            url: "{{ route('farmasi.order.internal.detail') }}",
            type: "GET",
            data: {
                registrasi_id: registrasiId,
                kategori: kategori
            },
            success: function(res) {
                if (res.success) {
                    let resepRows = '';

                    if (res.data.length > 0) {
                        res.data.forEach(function(item) {
                            let qty = parseFloat(item.qty) || 1;
                            let harga = parseFloat(item.harga) || 0;
                            let subtotal = qty * harga;

                            resepRows += `
                                <tr data-kode="${item.farm_data_obat_code}">
                                    <td class="fw-semibold text-start">${item.nama_obat}</td>
                                    <td class="text-center fw-bold font-mono-code">${qty}</td>
                                    <td class="text-start">${item.signa || '-'}</td>
                                    <td class="text-end font-mono-code">Rp ${harga.toLocaleString('id-ID')}</td>
                                    <td class="text-end fw-bold text-success font-mono-code subtotal-cell" data-subtotal="${subtotal}">Rp ${subtotal.toLocaleString('id-ID')}</td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center mb-0">
                                            <input class="form-check-input switch-ketersediaan" type="checkbox" checked>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm input-keterangan" placeholder="Tulis alasan jika kosong...">
                                    </td>
                                </tr>`;
                        });
                    } else {
                        resepRows = '<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada obat pada order resep ini.</td></tr>';
                    }

                    $('#tbody-detail-resep').html(resepRows);
                    hitungUlangTotalResep();
                }
            },
            error: function() {
                Swal.fire('Error', 'Gagal memuat rincian order resep.', 'error');
            }
        });
    }

    function hitungUlangTotalResep() {
        let totalBiaya = 0;
        $('#tbody-detail-resep tr').each(function() {
            let row = $(this);
            let switchEl = row.find('.switch-ketersediaan');
            if (switchEl.length === 0) return;

            let isSedia = switchEl.is(':checked');
            let subtotal = parseFloat(row.find('.subtotal-cell').attr('data-subtotal')) || 0;

            if (isSedia) {
                totalBiaya += subtotal;
                row.find('.input-keterangan').prop('disabled', true).val('');
                row.removeClass('ent-row-disabled');
            } else {
                row.find('.input-keterangan').prop('disabled', false);
                row.addClass('ent-row-disabled');
            }
        });
        $('#total-resep-text').text('Rp ' + totalBiaya.toLocaleString('id-ID'));
    }

    $('#btn-proses-farmasi').off('click').on('click', function() {
        if (!currentRegistrasiId) return;

        let orderProsesData = [];
        $('#tbody-detail-resep tr').each(function() {
            let row = $(this);
            let kodeObat = row.attr('data-kode');

            if (kodeObat) {
                orderProsesData.push({
                    kode_obat: kodeObat,
                    tersedia: row.find('.switch-ketersediaan').is(':checked') ? 1 : 0,
                    keterangan: row.find('.input-keterangan').val()
                });
            }
        });

        Swal.fire({
            title: 'Proses Farmasi',
            text: "Lanjutkan memproses obat yang tersedia ke faktur penjualan?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Proses Sekarang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log("Data Order yang diproses: ", orderProsesData);

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Data kesediaan obat telah disimpan. Silakan lanjutkan ke transaksi kasir.'
                });
            }
        });
    });
</script>
@endsection
