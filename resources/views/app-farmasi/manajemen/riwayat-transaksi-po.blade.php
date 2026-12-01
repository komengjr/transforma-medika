@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

    /* Adaptive Enterprise Card (overflow visible agar dropdown tidak terpotong) */
    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: visible !important;
    }

    .ent-card>.card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
        border-radius: 16px 16px 0 0;
    }

    .ent-card>.card-body:last-child {
        border-radius: 0 0 16px 16px;
    }

    .ent-table-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
        border-radius: 0 0 16px 16px;
    }

    .ent-table-surface .table-responsive {
        overflow-x: auto;
        overflow-y: visible !important;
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

    .ent-btn-secondary {
        background-color: rgba(100, 116, 139, 0.14);
        border: 1px solid rgba(100, 116, 139, 0.35);
        color: var(--bs-body-color);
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
    }

    .form-control {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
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
        background-color: var(--bs-body-bg) !important;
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

    /* Avatar / Badge Supplier */
    .supplier-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.18), rgba(2, 132, 199, 0.18));
        border: 1px solid rgba(99, 102, 241, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #6366f1;
        font-size: 0.72rem;
        flex-shrink: 0;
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

    .badge-paid {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-partial {
        background-color: rgba(2, 132, 199, 0.15) !important;
        color: #0ea5e9 !important;
        border: 1px solid rgba(2, 132, 199, 0.35);
    }

    .badge-unpaid {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    /* =========================================================
       TABLE WITH COLORED GRID BORDERS & SOLID ACTION BUTTON
       ========================================================= */
    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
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
        transition: background-color 0.15s ease, transform 0.35s ease, opacity 0.35s ease;
        height: 1px;
    }

    .table-custom tbody tr.fade-out {
        opacity: 0;
        transform: scale(0.96);
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td:not(.action-cell-full) {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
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

    /* SOLID FULL-CELL ACTION BUTTON STYLING (NON-TRANSPARENT) */
    .table-custom td.action-cell-full {
        padding: 0 !important;
        height: 100%;
        vertical-align: stretch !important;
        background-color: var(--ent-action-bg) !important;
        position: relative;
        z-index: 2;
    }

    .table-custom td.action-cell-full:has(.dropdown .show) {
        z-index: 1085;
    }

    .table-custom td.action-cell-full>.dropdown,
    .table-custom td.action-cell-full>.btn-group {
        display: flex !important;
        width: 100% !important;
        height: 100% !important;
        background-color: var(--ent-action-bg);
    }

    .table-custom td.action-cell-full .dropdown>.btn,
    .table-custom td.action-cell-full .btn-group>.btn,
    .table-custom td.action-cell-full>.btn {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        height: 100% !important;
        min-height: 56px;
        border-radius: 0 !important;
        margin: 0 !important;
        border: none !important;
        background-color: var(--ent-action-bg) !important;
        color: var(--ent-action-color) !important;
        opacity: 1 !important;
        box-shadow: inset 0 0 0 1px rgba(79, 70, 229, 0.16);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .table-custom td.action-cell-full .dropdown>.btn:hover,
    .table-custom td.action-cell-full .dropdown>.btn:focus,
    .table-custom td.action-cell-full .dropdown>.btn.show,
    .table-custom td.action-cell-full .btn-group>.btn:hover,
    .table-custom td.action-cell-full>.btn:hover,
    .table-custom tbody tr:hover td.action-cell-full .dropdown>.btn {
        background-color: var(--ent-action-hover-bg) !important;
        color: var(--ent-action-hover-color) !important;
        opacity: 1 !important;
    }

    /* DataTables Top & Bottom Controls Padding */
    #tableRiwayat_wrapper>.row:first-child,
    #tableRiwayat_wrapper .dt-layout-row:first-child {
        padding: 16px 20px 12px 20px;
        margin: 0 !important;
    }

    #tableRiwayat_wrapper>.row:last-child,
    #tableRiwayat_wrapper .dt-layout-row:last-child {
        padding: 14px 20px 18px 20px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    #tableRiwayat_wrapper .dt-layout-table {
        margin: 0 !important;
    }

    #tableRiwayat_wrapper .dataTables_filter input,
    #tableRiwayat_wrapper .dt-search input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.82rem !important;
        height: 36px !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    #tableRiwayat_wrapper .dataTables_filter input:focus,
    #tableRiwayat_wrapper .dt-search input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    #tableRiwayat_wrapper .dataTables_length select,
    #tableRiwayat_wrapper .dt-length select {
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

    /* Dropdown & Modal Adaptive */
    .ent-dropdown-menu {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        box-shadow: 0 14px 30px -6px rgba(15, 23, 42, 0.32) !important;
        background-color: var(--ent-surface) !important;
        z-index: 1090 !important;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, #ffffff) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }

    /* Nota / Invoice Styling */
    .invoice-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 20px;
        background-color: var(--bs-body-bg, var(--ent-surface));
    }

    .invoice-meta-box {
        background: rgba(79, 70, 229, 0.05);
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 14px;
    }

    .invoice-total-box {
        background: rgba(79, 70, 229, 0.06);
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 14px 16px;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #modalPreview,
        #modalPreview * {
            visibility: visible;
        }

        #modalPreview {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .no-print {
            display: none !important;
        }
    }
</style>
@endsection

@section('content')
<!-- Banner Header Enterprise -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <img src="{{ asset('img/poli.png') }}" alt="Farmasi Logo" width="40" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-pills me-1"></i> {{ env('APP_LABEL', 'FARMASI') }} SYSTEM
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Manajemen Farmasi &amp; Pembelian</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">Riwayat Transaksi PO &amp; Faktur</h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Pantau riwayat faktur supplier, referensi GRN/PO, status pembayaran, dan nota rincian item.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" onclick="window.location.reload();" data-bs-toggle="tooltip" title="Refresh Data">
                            <span class="fas fa-sync-alt me-1"></span> Refresh Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card with Integrated Filter Bar -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4">
        <form id="form-filter" onsubmit="event.preventDefault(); applyFilters();">
            <div class="row g-2 align-items-center">
                <!-- Tombol Refresh -->
                <div class="col-auto">
                    <button type="button" onclick="window.location.reload();" class="btn ent-btn ent-btn-primary px-3 fw-semibold d-flex align-items-center gap-2" style="height: 44px;">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>

                <!-- Tanggal Awal -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterStart">Tanggal Awal</label>
                        <input class="form-control ent-input font-mono-code" type="date" id="filterStart" name="start_date" />
                    </div>
                </div>

                <!-- Tanggal Akhir -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterEnd">Tanggal Akhir</label>
                        <input class="form-control ent-input font-mono-code" type="date" id="filterEnd" name="end_date" />
                    </div>
                </div>

                <!-- No Faktur / PO / Supplier -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="searchInput">Faktur / PO / Supplier</label>
                        <input class="form-control ent-input" type="text" id="searchInput" name="keyword" placeholder="Cari Faktur, PO, GRN, Supplier..." />
                    </div>
                </div>

                <!-- Status Pembayaran -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterStatus">Status Faktur</label>
                        <select class="form-select ent-input" id="filterStatus" name="status">
                            <option value="">Semua Status</option>
                            <option value="UNPAID">UNPAID</option>
                            <option value="PARTIAL_PAID">PARTIAL_PAID</option>
                            <option value="PAID">PAID</option>
                        </select>
                    </div>
                </div>

                <!-- Tombol Filter & Reset -->
                <div class="col-auto d-flex gap-1">
                    <button type="submit" id="btnFilter" class="btn ent-btn ent-btn-warning px-3 d-flex align-items-center justify-content-center" style="height: 44px;" title="Terapkan Filter">
                        <i class="fas fa-search"></i>
                    </button>
                    <button type="button" id="btnReset" class="btn ent-btn ent-btn-secondary px-3 d-flex align-items-center justify-content-center" style="height: 44px;" title="Reset Filter">
                        <i class="fas fa-undo"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive pb-3">
            <table id="tableRiwayat" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">#</th>
                        <th class="text-center" style="width: 5%;">NO</th>
                        <th style="width: 18%;">NO. FAKTUR &amp; REFERENSI</th>
                        <th style="width: 22%;">SUPPLIER &amp; TANGGAL</th>
                        <th style="width: 13%;">JATUH TEMPO</th>
                        <th style="width: 13%;">STATUS</th>
                        <th class="text-end" style="width: 20%;">TOTAL &amp; SISA (RP)</th>
                    </tr>
                </thead>
                <tbody id="tbodyRiwayat">
                    @forelse (($riwayatFaktur ?? collect()) as $index => $row)
                    @php
                    $rawItems = $detailItems[$row->farm_faktur_code] ?? collect();
                    $itemsRow = [];
                    foreach ($rawItems as $it) {
                    $itemsRow[] = [
                    'obat_code' => $it->farm_data_obat_code,
                    'obat_name' => $it->farm_data_obat_name,
                    'batch_no' => $it->farm_grn_batch_no,
                    'exp_date' => $it->farm_grn_exp_date,
                    'qty' => $it->farm_faktur_qty,
                    'satuan' => $it->farm_faktur_satuan,
                    'harga' => $it->farm_faktur_harga_satuan,
                    'diskon' => $it->farm_faktur_diskon_item,
                    'subtotal' => $it->farm_faktur_subtotal,
                    ];
                    }

                    $words = preg_split('/\s+/', trim((string) $row->farm_supplier_name));
                    $initials = strtoupper(substr($words[0] ?? 'SP', 0, 1) . substr($words[1] ?? ($words[0] ?? 'P'), 0, 2));

                    switch ($row->farm_faktur_status) {
                    case 'PAID':
                    $statusClass = 'badge-paid';
                    break;
                    case 'PARTIAL_PAID':
                    $statusClass = 'badge-partial';
                    break;
                    default:
                    $statusClass = 'badge-unpaid';
                    break;
                    }
                    @endphp
                    <tr data-status="{{ $row->farm_faktur_status }}"
                        data-faktur="{{ $row->farm_faktur_code }}"
                        data-grn="{{ $row->farm_grn_code }}"
                        data-po="{{ $row->farm_po_code ?? '-' }}"
                        data-supplier="{{ $row->farm_supplier_name }}"
                        data-tanggal="{{ $row->farm_faktur_date }}"
                        data-jatuhtempo="{{ $row->farm_faktur_due_date ?? '-' }}"
                        data-subtotal="{{ $row->farm_faktur_subtotal }}"
                        data-diskon="{{ $row->farm_faktur_diskon }}"
                        data-ppn="{{ $row->farm_faktur_ppn }}"
                        data-total="{{ $row->farm_faktur_grand_total }}"
                        data-dibayar="{{ $row->farm_faktur_dibayar }}"
                        data-sisa="{{ $row->farm_faktur_sisa }}"
                        data-items='@json($itemsRow)'>
                        <td class="action-cell-full text-center align-middle">
                            <div class="dropdown">
                                <button class="btn" type="button" data-bs-toggle="dropdown"
                                    data-bs-boundary="viewport" aria-expanded="false" title="Menu Aksi">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu ent-dropdown-menu py-2">
                                    <li>
                                        <a class="dropdown-item fw-semibold py-2 btn-preview" href="#">
                                            <i class="fas fa-file-invoice me-2 text-primary"></i> Preview Nota / Faktur
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item fw-semibold py-2 text-danger btn-hapus" href="#">
                                            <i class="fas fa-trash-alt me-2"></i> Hapus Faktur
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td class="text-center fw-semibold font-mono-code">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold font-mono-code" style="font-size: 0.82rem;">{{ $row->farm_faktur_code }}</div>
                            <div class="mt-1 d-flex flex-wrap gap-1">
                                <span class="ent-badge font-mono-code" style="background: rgba(79, 70, 229, 0.14); color: #818cf8; border: 1px solid rgba(79, 70, 229, 0.3); font-size: 0.63rem;">
                                    <i class="fas fa-box-open me-1"></i> {{ $row->farm_grn_code }}
                                </span>
                                @if (!empty($row->farm_po_code))
                                <span class="ent-badge font-mono-code" style="background: rgba(2, 132, 199, 0.14); color: #0ea5e9; border: 1px solid rgba(2, 132, 199, 0.3); font-size: 0.63rem;">
                                    {{ $row->farm_po_code }}
                                </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="supplier-avatar">{{ $initials }}</div>
                                <div>
                                    <div class="fw-bold text-uppercase" style="font-size: 0.83rem;">{{ $row->farm_supplier_name }}</div>
                                    <div class="opacity-75 fw-medium font-mono-code mt-0.5" style="font-size: 0.72rem;">
                                        <i class="far fa-calendar-alt me-1"></i> {{ $row->farm_faktur_date }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-semibold font-mono-code" style="font-size: 0.8rem;">{{ $row->farm_faktur_due_date ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="ent-badge {{ $statusClass }}">{{ $row->farm_faktur_status }}</span>
                        </td>
                        <td class="text-end">
                            <div class="fw-bold font-mono-code" style="font-size: 0.88rem;">
                                Rp {{ number_format($row->farm_faktur_grand_total, 0, ',', '.') }}
                            </div>
                            <div class="mt-0.5 font-mono-code small opacity-75">
                                Sisa: Rp {{ number_format($row->farm_faktur_sisa, 0, ',', '.') }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="rowEmpty">
                        <td colspan="7" class="text-center text-muted py-4 fw-bold">Belum ada data transaksi faktur / PO.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<!-- Modal Preview Nota / Faktur Pembelian -->
<div class="modal fade" id="modalPreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4 no-print" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff; border-bottom: 1px solid var(--ent-grid-border);">
                <h5 class="modal-title fw-bold mb-0 text-white">
                    <i class="fas fa-receipt me-2 text-info"></i> Nota / Faktur Pembelian Supplier
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3 py-1.5" onclick="window.print();">
                        <i class="fas fa-print me-1"></i> Cetak Nota
                    </button>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-3 p-md-4">
                <div class="invoice-box" id="invoicePrintArea">
                    <!-- Kop & Nomor Faktur -->
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 mb-3" style="border-bottom: 1px dashed var(--ent-grid-border);">
                        <div>
                            <span class="ent-badge mb-1" style="background: rgba(79, 70, 229, 0.14); color: #818cf8; border: 1px solid rgba(79, 70, 229, 0.3);">
                                INVOICE / FAKTUR PEMBELIAN
                            </span>
                            <h4 class="fw-bolder font-mono-code mb-1" id="invNoFaktur">-</h4>
                            <div class="small opacity-75">Dokumen Transaksi Pembelian Obat &amp; Perbekalan Farmasi</div>
                        </div>
                        <div class="text-md-end">
                            <div class="mb-1" id="invStatusBadge"></div>
                            <div class="small font-mono-code">Tgl Faktur: <strong id="invTglFaktur">-</strong></div>
                            <div class="small font-mono-code">Jatuh Tempo: <strong id="invJatuhTempo">-</strong></div>
                        </div>
                    </div>

                    <!-- Info Supplier & Referensi GRN / PO -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="invoice-meta-box h-100">
                                <div class="small text-uppercase fw-bold opacity-75 mb-1" style="font-size: 0.68rem;">Supplier / PBF Pengirim</div>
                                <div class="fw-bolder fs-2" id="invSupplier">-</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="invoice-meta-box h-100">
                                <div class="small text-uppercase fw-bold opacity-75 mb-1" style="font-size: 0.68rem;">Referensi Dokumen</div>
                                <div class="small font-mono-code">No. GRN: <strong id="invNoGrn">-</strong></div>
                                <div class="small font-mono-code">No. PO: <strong id="invNoPo">-</strong></div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Item Nota -->
                    <div class="table-responsive mb-3">
                        <table class="table table-custom align-middle w-100">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 45px;">No</th>
                                    <th style="width: 110px;">Kode</th>
                                    <th>Nama Barang / Obat</th>
                                    <th>Batch / Exp</th>
                                    <th class="text-center" style="width: 90px;">Qty</th>
                                    <th class="text-end" style="width: 135px;">Harga Satuan</th>
                                    <th class="text-end" style="width: 120px;">Diskon</th>
                                    <th class="text-end" style="width: 145px;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="previewItemsBody"></tbody>
                        </table>
                    </div>

                    <!-- Ringkasan Total Nota -->
                    <div class="row justify-content-end">
                        <div class="col-md-6 col-lg-5">
                            <div class="invoice-total-box font-mono-code small">
                                <div class="d-flex justify-content-between py-1">
                                    <span class="opacity-75">Subtotal</span>
                                    <span class="fw-bold" id="invSubtotal">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="opacity-75">Diskon</span>
                                    <span class="fw-bold" id="invDiskon">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="opacity-75">PPN</span>
                                    <span class="fw-bold" id="invPpn">Rp 0</span>
                                </div>
                                <hr class="my-2" style="border-color: var(--ent-grid-border);">
                                <div class="d-flex justify-content-between py-1 fs-2">
                                    <span class="fw-bolder">Grand Total</span>
                                    <span class="fw-bolder text-primary" id="invGrandTotal">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span class="opacity-75">Sudah Dibayar</span>
                                    <span class="fw-bold" id="invDibayar">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between py-1 pt-2" style="border-top: 1px dashed var(--ent-grid-border);">
                                    <span class="fw-bolder">Sisa Tagihan</span>
                                    <span class="fw-bolder" id="invSisa">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script>
    const tbody = document.getElementById('tbodyRiwayat');
    const searchInput = document.getElementById('searchInput');
    const btnFilter = document.getElementById('btnFilter');
    const btnReset = document.getElementById('btnReset');
    const filterStart = document.getElementById('filterStart');
    const filterEnd = document.getElementById('filterEnd');
    const filterStatus = document.getElementById('filterStatus');
    const previewItemsBody = document.getElementById('previewItemsBody');
    const modalPreview = new bootstrap.Modal(document.getElementById('modalPreview'));

    function formatRp(num) {
        return 'Rp ' + (parseFloat(num) || 0).toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });
    }

    function applyFilters() {
        const keyword = (searchInput.value || '').toLowerCase().trim();
        const startVal = filterStart.value ? new Date(filterStart.value + 'T00:00:00') : null;
        const endVal = filterEnd.value ? new Date(filterEnd.value + 'T23:59:59') : null;
        const statusVal = (filterStatus.value || '').trim();

        [...tbody.querySelectorAll('tr[data-faktur]')].forEach(row => {
            const textMatch = !keyword || row.innerText.toLowerCase().includes(keyword);
            const rowDate = row.dataset.tanggal ? new Date(row.dataset.tanggal + 'T12:00:00') : null;
            const startMatch = !startVal || (rowDate && rowDate >= startVal);
            const endMatch = !endVal || (rowDate && rowDate <= endVal);
            const statusMatch = !statusVal || row.dataset.status === statusVal;

            row.style.display = (textMatch && startMatch && endMatch && statusMatch) ? '' : 'none';
        });
    }

    searchInput.addEventListener('keyup', applyFilters);
    btnFilter.addEventListener('click', applyFilters);
    filterStatus.addEventListener('change', applyFilters);

    btnReset.addEventListener('click', () => {
        searchInput.value = '';
        filterStart.value = '';
        filterEnd.value = '';
        filterStatus.value = '';
        applyFilters();
    });

    function updateNo() {
        let no = 1;
        [...tbody.querySelectorAll('tr[data-faktur]')].forEach(tr => {
            tr.cells[1].innerText = no++;
        });
    }

    tbody.addEventListener('click', e => {
        const btnHapus = e.target.closest('.btn-hapus');
        if (btnHapus) {
            e.preventDefault();
            const row = btnHapus.closest('tr');
            const noFaktur = row.dataset.faktur;

            Swal.fire({
                title: 'Hapus Faktur?',
                text: `Faktur ${noFaktur} akan dihapus dari riwayat.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ route('riwayat_faktur_hapus') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        no_faktur: noFaktur
                    },
                    success: function(res) {
                        row.classList.add('fade-out');
                        setTimeout(() => {
                            row.remove();
                            updateNo();
                        }, 350);
                        Swal.fire('Berhasil', res.message, 'success');
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus faktur.', 'error');
                    }
                });
            });
            return;
        }

        const btnPreview = e.target.closest('.btn-preview');
        if (btnPreview) {
            e.preventDefault();
            const tr = btnPreview.closest('tr');
            const d = tr.dataset;

            let badgeCls = 'badge-unpaid';
            if (d.status === 'PAID') badgeCls = 'badge-paid';
            else if (d.status === 'PARTIAL_PAID') badgeCls = 'badge-partial';

            document.getElementById('invNoFaktur').textContent = d.faktur || '-';
            document.getElementById('invStatusBadge').innerHTML = `<span class="ent-badge ${badgeCls}">${d.status || '-'}</span>`;
            document.getElementById('invTglFaktur').textContent = d.tanggal || '-';
            document.getElementById('invJatuhTempo').textContent = d.jatuhtempo || '-';
            document.getElementById('invSupplier').textContent = d.supplier || '-';
            document.getElementById('invNoGrn').textContent = d.grn || '-';
            document.getElementById('invNoPo').textContent = d.po || '-';

            document.getElementById('invSubtotal').textContent = formatRp(d.subtotal);
            document.getElementById('invDiskon').textContent = formatRp(d.diskon);
            document.getElementById('invPpn').textContent = formatRp(d.ppn);
            document.getElementById('invGrandTotal').textContent = formatRp(d.total);
            document.getElementById('invDibayar').textContent = formatRp(d.dibayar);
            document.getElementById('invSisa').textContent = formatRp(d.sisa);

            let items = [];
            try {
                items = JSON.parse(d.items || '[]');
            } catch (err) {
                items = [];
            }

            if (!items.length) {
                previewItemsBody.innerHTML = `<tr><td colspan="8" class="text-center text-muted py-3 fw-bold">Tidak ada rincian item pada faktur ini.</td></tr>`;
            } else {
                previewItemsBody.innerHTML = items.map((it, idx) => `
                    <tr>
                        <td class="text-center font-mono-code fw-bold">${idx + 1}</td>
                        <td class="font-mono-code">${it.obat_code || '-'}</td>
                        <td class="fw-semibold">${it.obat_name || '-'}</td>
                        <td class="font-mono-code small">${it.batch_no || '-'} / ${it.exp_date || '-'}</td>
                        <td class="text-center font-mono-code">${it.qty || 0} ${it.satuan || ''}</td>
                        <td class="text-end font-mono-code">${formatRp(it.harga)}</td>
                        <td class="text-end font-mono-code">${formatRp(it.diskon)}</td>
                        <td class="text-end font-mono-code fw-bold">${formatRp(it.subtotal)}</td>
                    </tr>
                `).join('');
            }

            modalPreview.show();
        }
    });
    document.querySelectorAll('.action-cell-full [data-bs-toggle="dropdown"]').forEach(function(el) {
        bootstrap.Dropdown.getOrCreateInstance(el, {
            popperConfig: {
                strategy: 'fixed'
            }
        });
    });
</script>
@endsection
