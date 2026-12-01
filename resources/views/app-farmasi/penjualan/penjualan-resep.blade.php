@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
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
        --ent-dropdown-bg: #ffffff;
        --ent-dropdown-text: #0f172a;
        --ent-card-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-dropdown-bg: #0f172a;
        --ent-dropdown-text: #f8fafc;
        --ent-card-surface: #1e293b;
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

    .ent-card-dropdown-safe,
    .ent-card-dropdown-safe .card-body {
        overflow: visible !important;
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

    /* Adaptive Floating Filters & Inputs */
    .form-floating-custom {
        position: relative;
        z-index: 1;
    }

    .form-floating-custom:focus-within,
    .form-floating-custom.is-open {
        z-index: 1085 !important;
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
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    /* Choices.js Adaptive & High Z-Index Styling */
    .form-floating-custom .choices {
        position: relative;
        margin-bottom: 0 !important;
    }

    .form-floating-custom .choices.is-open {
        z-index: 1090 !important;
    }

    .form-floating-custom .choices__inner {
        min-height: 44px !important;
        height: 44px !important;
        padding: 15px 28px 4px 11px !important;
        border-radius: 10px !important;
        background-color: var(--ent-dropdown-bg) !important;
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--ent-dropdown-text) !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        display: flex;
        align-items: center;
    }

    .form-floating-custom .choices.is-focused .choices__inner,
    .form-floating-custom .choices.is-open .choices__inner {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
    }

    .form-floating-custom .choices__list--dropdown,
    .form-floating-custom .choices__list[aria-expanded] {
        position: absolute !important;
        top: calc(100% + 4px) !important;
        left: 0 !important;
        right: 0 !important;
        background-color: var(--ent-dropdown-bg) !important;
        color: var(--ent-dropdown-text) !important;
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        box-shadow: 0 16px 32px -6px rgba(15, 23, 42, 0.28) !important;
        max-height: 240px !important;
        overflow-y: auto !important;
        z-index: 1095 !important;
    }

    .form-floating-custom .choices__input {
        background-color: var(--ent-dropdown-bg) !important;
        color: var(--ent-dropdown-text) !important;
        font-size: 0.8rem !important;
        margin-bottom: 0 !important;
    }

    .form-floating-custom .choices__list--dropdown .choices__item--selectable.is-highlighted {
        background-color: var(--ent-indigo) !important;
        color: #ffffff !important;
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
        padding: 12px 12px;
        letter-spacing: 0.04em;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 16px !important;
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
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 16px !important;
    }

    /* Summary Card Enterprise */
    .ent-summary-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #1d4ed8 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        padding: 1.5rem;
        color: #ffffff;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
    }

    .ent-summary-amount {
        font-family: 'JetBrains Mono', monospace;
        font-weight: 700;
        color: #93c5fd;
        margin: 0.5rem 0 0 0;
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

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--ent-dropdown-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    /* Lebar Modal Katalog Hampir Fullscreen (Sisakan Ruang Margin Kiri-Kanan) */
    .modal-katalog-dialog {
        max-width: 96vw !important;
        width: 96vw !important;
        margin: 1.25rem auto;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    /* Katalog Obat Modal Cards */
    .katalog-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--ent-card-surface);
        transition: all 0.2s ease;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .katalog-card:hover {
        transform: translateY(-3px);
        border-color: var(--ent-indigo);
        box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.22);
    }

    .katalog-thumb-wrap {
        position: relative;
        height: 140px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(14, 165, 233, 0.08) 100%);
        border-bottom: 1px solid var(--ent-grid-border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .katalog-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Sidebar Kategori Katalog Obat */
    .katalog-sidebar {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--ent-card-surface);
        padding: 12px;
        height: 100%;
    }

    .katalog-cat-item {
        width: 100%;
        text-align: left;
        border: 1px solid transparent;
        background-color: transparent;
        color: var(--bs-body-color);
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 0.78rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        transition: all 0.15s ease;
        cursor: pointer;
    }

    .katalog-cat-item:hover {
        background-color: rgba(79, 70, 229, 0.08);
        border-color: var(--ent-grid-border);
    }

    .katalog-cat-item.active {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
    }

    .katalog-cat-count {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 9999px;
        background-color: rgba(79, 70, 229, 0.12);
        color: var(--ent-indigo);
    }

    .katalog-cat-item.active .katalog-cat-count {
        background-color: rgba(255, 255, 255, 0.2);
        color: #ffffff;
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
                            <img src="{{ asset('img/poli.png') }}" alt="Logo" class="img-fluid" width="38" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-bolt me-1"></i> LIVE SYSTEM
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">{{ Env('APP_LABEL') }} Management System</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Penjualan <span class="fw-normal" style="color: #cbd5e1;">Dengan Resep</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-prescription me-2 text-info"></i> Kasir Resep Dokter
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FORM DATA RESEP -->
<div class="ent-card ent-card-dropdown-safe mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-file-prescription text-primary"></i>
            <h6 class="fw-bold mb-0">Data Resep</h6>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-primary font-mono-code">
            No. Transaksi: <span id="display-no-reg">{{ date('Ymdhis') }}</span>
        </span>
    </div>

    <div class="card-body p-3 p-md-4">
        <form id="formResep" class="row g-2 align-items-center">
            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="noResep">Nomor Resep</label>
                    <input type="text" class="form-control ent-input font-mono-code" id="noResep" placeholder="Contoh: RX-2025-001">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="namaPasien">Nama Pasien</label>
                    <input type="text" class="form-control ent-input" id="namaPasien" placeholder="Nama pasien">
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="form-floating-custom">
                    <label for="namaDokter">Dokter</label>
                    <select name="namaDokter" class="form-select ent-input choices-single-doctor" id="namaDokter">
                        <option value="">Pilih Dokter</option>
                        @foreach ($doctor as $doc)
                        <option value="{{ $doc->master_doctor_code }}">{{ $doc->master_doctor_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="tglResep">Tanggal Resep</label>
                    <input type="date" class="form-control ent-input font-mono-code" id="tglResep">
                </div>
            </div>

            <div class="col-12 col-md-8">
                <div class="form-floating-custom">
                    <label for="keteranganResep">Keterangan</label>
                    <input type="text" class="form-control ent-input" id="keteranganResep" placeholder="Contoh: Resep dari Klinik Medika">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- FORM TAMBAH OBAT DARI RESEP -->
<div class="ent-card ent-card-dropdown-safe mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-capsules text-primary"></i>
            <h6 class="fw-bold mb-0">Tambah Obat Dari Resep</h6>
        </div>
        <span class="badge bg-info bg-opacity-15 text-info font-mono-code">
            Draft List (<span id="draft-item-count">0</span> Item)
        </span>
    </div>

    <div class="card-body p-3 p-md-4">
        <form id="formObat" class="row g-2 align-items-center">
            @csrf
            <input type="text" name="no_reg" id="no_reg" value="{{ date('Ymdhis') }}" hidden>

            <!-- SELECT OPTION OBAT + TOMBOL KATALOG -->
            <div class="col-12 col-md-4">
                <div class="d-flex align-items-stretch gap-2">
                    <div class="form-floating-custom flex-grow-1">
                        <label for="namaObat">Nama Obat</label>
                        <select name="namaObat" class="form-select ent-input choices-single-company" id="namaObat">
                            <option value="">Ketik nama obat...</option>
                            @foreach ($data as $datas)
                            <option value="{{ $datas->farm_data_obat_code }}">{{ $datas->farm_data_obat_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button"
                        class="btn ent-btn ent-btn-primary d-flex align-items-center justify-content-center gap-1 px-3 flex-shrink-0"
                        style="height: 44px;"
                        data-bs-toggle="modal"
                        data-bs-target="#modal-katalog-obat"
                        title="Buka Katalog Obat (Cari berdasarkan nama, kategori & gambar)">
                        <i class="fas fa-th-large"></i>
                        <span class="d-none d-xl-inline">Katalog</span>
                    </button>
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="hargaObatx">Harga</label>
                    <input type="number" class="form-control" id="hargaObat" name="hargaObat" placeholder="0" hidden>
                    <input type="text" class="form-control ent-input font-mono-code" id="hargaObatx" placeholder="Rp 0" readonly>
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="jumlahObat">Jumlah</label>
                    <input type="number" class="form-control ent-input font-mono-code" id="jumlahObat" value="1" min="1" name="jumlahObat">
                </div>
            </div>

            <div class="col-12 col-md-2">
                <div class="form-floating-custom">
                    <label for="subtotalObat">Subtotal</label>
                    <input type="text" class="form-control ent-input font-mono-code" id="subtotalObat" placeholder="0" readonly>
                </div>
            </div>

            <div class="col-12 col-md-2" id="loading-button-tambah">
                <div class="d-flex gap-1">
                    <button type="button" class="btn ent-btn ent-btn-primary flex-grow-1 d-flex align-items-center justify-content-center gap-1 px-2" style="height: 44px;" id="tambahBtn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah</span>
                    </button>
                    <button type="button" class="btn ent-btn btn-outline-primary d-flex align-items-center justify-content-center px-2.5 flex-shrink-0" style="height: 44px;" data-bs-toggle="modal" data-bs-target="#modal-racikan-obat" title="Buat Obat Racikan">
                        <i class="fas fa-mortar-pestle"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- TABEL OBAT RESEP & RINGKASAN TOTAL -->
<div class="row g-3">
    <div class="col-lg-8">
        <div class="ent-card mb-3">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-shopping-cart text-primary"></i>
                    <h6 class="fw-bold mb-0">Daftar Obat Resep</h6>
                </div>
                <small class="text-secondary fw-semibold">Disimpan ke database saat pembayaran dikonfirmasi</small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle text-center" id="tabelPenjualan">
                        <thead>
                            <tr>
                                <th style="width: 55px;">No</th>
                                <th class="text-start">Nama Obat</th>
                                <th class="text-end">Harga Satuan</th>
                                <th style="width: 90px;">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                                <th style="width: 90px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-list-harga">
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    <i class="fas fa-list me-1"></i> Belum ada obat di list resep. Silakan pilih obat dan klik <strong>Tambah</strong>.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ent-summary-card text-center">
            <span class="ent-badge mb-2" style="background: rgba(147, 197, 253, 0.16); border: 1px solid rgba(147, 197, 253, 0.35); color: #93c5fd;">
                <i class="fas fa-receipt me-1"></i> Ringkasan Resep
            </span>
            <h6 class="fw-semibold text-white-50 mb-0">Total Pembayaran Resep</h6>
            <h2 class="ent-summary-amount" id="totalHarga">Rp 0</h2>
            <button type="button" class="btn ent-btn btn-light text-primary btn-lg w-100 mt-4 py-2.5" id="button-show-data-list-obat">
                <i class="fas fa-check-circle me-1"></i> Simpan Penjualan
            </button>
            <button data-bs-toggle="modal" data-bs-target="#modal-penjualan" id="klik-button-penjualan"
                style="display: none;">klik</button>
        </div>
    </div>
</div>
@endsection

@section('base.js')
@php
$katalogCategories = $data->pluck('farm_data_obat_cat')
->filter(fn($c) => !empty(trim((string) $c)))
->unique()
->sort()
->values();
@endphp

<!-- MODAL KATALOG HARGA & PENCARIAN OBAT -->
<div class="modal fade" id="modal-katalog-obat" tabindex="-1" aria-labelledby="modalKatalogObatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-katalog-dialog modal-dialog-scrollable">
        <div class="modal-content modal-ent-content">
            <!-- Header Banner Modal -->
            <div class="modal-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%); color: #ffffff;">
                <div class="d-flex align-items-center gap-3">
                    <div class="ent-glass-pill d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-th-large text-info fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white" id="modalKatalogObatLabel">
                            Katalog Harga &amp; Stok Obat Resep
                        </h5>
                        <small style="color: #cbd5e1;">Cari berdasarkan nama obat, zat aktif/generik, kode, atau ketik/pilih kategori</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Search Bar Atas: Cari Obat + Ketik Kategori -->
            <div class="px-4 py-3 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: var(--ent-dropdown-bg); border: 1px solid var(--ent-grid-border); border-radius: 10px 0 0 10px;">
                                <i class="fas fa-search text-primary"></i>
                            </span>
                            <input type="text"
                                id="katalogSearchInput"
                                class="form-control"
                                style="background-color: var(--ent-dropdown-bg); color: var(--bs-body-color); border: 1px solid var(--ent-grid-border); border-left: none; border-radius: 0 10px 10px 0; height: 42px; font-weight: 600; font-size: 0.84rem;"
                                placeholder="Ketik nama obat, generik, pabrik, atau kode obat...">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: var(--ent-dropdown-bg); border: 1px solid var(--ent-grid-border); border-radius: 10px 0 0 10px;">
                                <i class="fas fa-layer-group text-primary"></i>
                            </span>
                            <input type="text"
                                id="katalogCategoryTypeInput"
                                class="form-control"
                                list="katalogCategoryDatalist"
                                style="background-color: var(--ent-dropdown-bg); color: var(--bs-body-color); border: 1px solid var(--ent-grid-border); border-left: none; border-radius: 0 10px 10px 0; height: 42px; font-weight: 600; font-size: 0.84rem;"
                                placeholder="Ketik atau pilih nama kategori...">
                            <datalist id="katalogCategoryDatalist">
                                @foreach($katalogCategories as $cat)
                                <option value="{{ $cat }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div class="col-md-2 text-md-end">
                        <span class="ent-badge bg-primary text-white font-mono-code w-100 justify-content-center py-2" id="katalogResultCount">
                            {{ count($data) }} Obat
                        </span>
                    </div>
                </div>
            </div>

            <!-- Body Modal: Kiri Kategori, Kanan List Obat -->
            <div class="modal-body p-3 p-md-4" style="max-height: 70vh;">
                <div class="row g-3 h-100">
                    <!-- Kolom Kiri: Daftar Kategori -->
                    <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                        <div class="katalog-sidebar">
                            <div class="d-flex align-items-center justify-content-between px-2 pb-2 mb-2 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                                <span class="fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                                    <i class="fas fa-layer-group text-primary me-1"></i> Kategori Obat
                                </span>
                            </div>

                            <div class="d-flex flex-column gap-1" style="max-height: 56vh; overflow-y: auto;" id="katalogSidebarList">
                                <button type="button" class="katalog-cat-item active" data-cat="" data-cat-label="">
                                    <span>Semua Kategori</span>
                                    <span class="katalog-cat-count">{{ count($data) }}</span>
                                </button>

                                @foreach($katalogCategories as $cat)
                                @php
                                $catLower = strtolower($cat);
                                $catTotal = $data->filter(fn($d) => strtolower($d->farm_data_obat_cat ?? 'Umum') === $catLower)->count();
                                @endphp
                                <button type="button" class="katalog-cat-item" data-cat="{{ $catLower }}" data-cat-label="{{ $cat }}">
                                    <span class="text-truncate">{{ $cat }}</span>
                                    <span class="katalog-cat-count">{{ $catTotal }}</span>
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Grid List Barang -->
                    <div class="col-12 col-md-8 col-lg-9 col-xl-10">
                        <div class="row g-3" id="katalogGridContainer">
                            @foreach($data as $item)
                            @php
                            $kode = $item->farm_data_obat_code;
                            $nama = $item->farm_data_obat_name;
                            $generik = $item->farm_data_obat_generik ?? '';
                            $kategori = $item->farm_data_obat_cat ?? 'Umum';
                            $golongan = $item->farm_data_obat_golongan ?? '';
                            $satuan = $item->farm_data_obat_satuan ?? 'PCS';
                            $pabrik = $item->farm_data_obat_pabrik ?? '';
                            $gambar = !empty($item->farm_data_obat_gambar) ? asset($item->farm_data_obat_gambar) : '';
                            $hargaKatalog = (float) ($item->harga_katalog ?? 0);
                            $stokKatalog = (int) ($item->stok_katalog ?? $item->farm_data_obat_stok ?? 0);
                            $searchBlob = strtolower($kode . ' ' . $nama . ' ' . $generik . ' ' . $kategori . ' ' . $pabrik);
                            @endphp
                            <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 katalog-item-col"
                                data-search="{{ $searchBlob }}"
                                data-cat="{{ strtolower($kategori) }}">
                                <div class="katalog-card">
                                    <div class="katalog-thumb-wrap">
                                        @if($gambar)
                                        <img src="{{ $gambar }}" alt="{{ $nama }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="flex-column align-items-center justify-content-center text-primary" style="display: none;">
                                            <i class="fas fa-capsules fa-2x mb-1 opacity-75"></i>
                                            <span class="font-mono-code" style="font-size: 0.68rem; font-weight: 700;">{{ $kode }}</span>
                                        </div>
                                        @else
                                        <div class="d-flex flex-column align-items-center justify-content-center text-primary">
                                            <i class="fas fa-capsules fa-2x mb-1 opacity-75"></i>
                                            <span class="font-mono-code" style="font-size: 0.68rem; font-weight: 700;">{{ $kode }}</span>
                                        </div>
                                        @endif

                                        <span class="badge bg-primary text-white position-absolute top-0 start-0 m-2" style="font-size: 0.65rem;">
                                            {{ $kategori }}
                                        </span>

                                        <span class="badge {{ $stokKatalog > 0 ? 'bg-success' : 'bg-danger' }} text-white position-absolute top-0 end-0 m-2 font-mono-code" style="font-size: 0.65rem;">
                                            Stok: {{ number_format($stokKatalog, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                            <span class="font-mono-code text-primary fw-bold" style="font-size: 0.7rem;">{{ $kode }}</span>
                                            @if($golongan)
                                            <span class="badge bg-secondary bg-opacity-25 text-body" style="font-size: 0.62rem;">{{ $golongan }}</span>
                                            @endif
                                        </div>

                                        <h6 class="fw-bold mb-1" style="font-size: 0.85rem; line-height: 1.3;">
                                            {{ $nama }}
                                        </h6>

                                        @if($generik)
                                        <small class="text-muted d-block mb-1" style="font-size: 0.72rem;">
                                            <i class="fas fa-flask me-1"></i>{{ $generik }}
                                        </small>
                                        @endif

                                        <div class="mt-auto pt-2 border-top" style="border-color: var(--ent-grid-border) !important;">
                                            <div class="d-flex align-items-baseline justify-content-between mb-2">
                                                <span class="text-muted" style="font-size: 0.7rem;">Harga / {{ $satuan }}</span>
                                                <span class="font-mono-code fw-bold text-success" style="font-size: 0.9rem;">
                                                    {{ $hargaKatalog > 0 ? 'Rp ' . number_format($hargaKatalog, 0, ',', '.') : 'Cek Tarif' }}
                                                </span>
                                            </div>

                                            <button type="button"
                                                class="btn ent-btn ent-btn-primary w-100 py-1.5 btn-pilih-dari-katalog"
                                                data-code="{{ $kode }}">
                                                <i class="fas fa-check-circle me-1"></i> Pilih Obat
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div id="katalogEmptyState" class="text-center py-5" style="display: none;">
                            <i class="fas fa-search fa-2x text-muted mb-2"></i>
                            <h6 class="fw-bold mb-1">Obat tidak ditemukan</h6>
                            <small class="text-muted">Coba kata kunci nama obat, zat aktif lain, atau ubah kategori di sebelah kiri.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL BUAT OBAT RACIKAN -->
<div class="modal fade" id="modal-racikan-obat" tabindex="-1" aria-labelledby="modalRacikanObatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content modal-ent-content">
            <div class="modal-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <div class="d-flex align-items-center gap-3">
                    <div class="ent-glass-pill d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <i class="fas fa-mortar-pestle text-info fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white" id="modalRacikanObatLabel">
                            Form Racikan Obat Resep
                        </h5>
                        <small style="color: #cbd5e1;">Gabungkan beberapa obat, atur jumlah bungkus/paket, kemasan &amp; jasa racik</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-3 p-md-4">
                <form id="formRacikanModal">
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-5">
                            <div class="form-floating-custom">
                                <label for="racikanNama">Nama Racikan</label>
                                <input type="text" class="form-control ent-input" id="racikanNama" placeholder="Contoh: R/1 Puyer Batuk">
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="form-floating-custom">
                                <label for="racikanJumlahPaket">Jml Paket/Bks</label>
                                <input type="number" class="form-control ent-input font-mono-code racikan-recalc" id="racikanJumlahPaket" value="1" min="1">
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="form-floating-custom">
                                <label for="racikanKemasan">Kemasan (Rp)</label>
                                <input type="number" class="form-control ent-input font-mono-code racikan-recalc" id="racikanKemasan" value="0" min="0" step="100">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-floating-custom">
                                <label for="racikanJasa">Jasa Racik (Rp)</label>
                                <input type="number" class="form-control ent-input font-mono-code racikan-recalc" id="racikanJasa" value="0" min="0" step="100">
                            </div>
                        </div>
                    </div>

                    <!-- Tambah Bahan Obat ke Dalam Racikan -->
                    <div class="p-3 rounded-3 mb-3" style="border: 1px solid var(--ent-grid-border); background: rgba(79, 70, 229, 0.04);">
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-6">
                                <div class="form-floating-custom">
                                    <label for="racikanBahanSelect">Pilih Obat Bahan</label>
                                    <select class="form-select ent-input" id="racikanBahanSelect">
                                        <option value="">-- Pilih Obat --</option>
                                        @foreach ($data as $datas)
                                            <option value="{{ $datas->farm_data_obat_code }}"
                                                data-nama="{{ $datas->farm_data_obat_name }}"
                                                data-harga="{{ (float) ($datas->harga_katalog ?? 0) }}"
                                                data-stok="{{ (int) ($datas->stok_katalog ?? $datas->farm_data_obat_stok ?? 0) }}">
                                                {{ $datas->farm_data_obat_name }} (Stok: {{ (int) ($datas->stok_katalog ?? $datas->farm_data_obat_stok ?? 0) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="form-floating-custom">
                                    <label for="racikanBahanQty">Qty Bahan</label>
                                    <input type="number" class="form-control ent-input font-mono-code" id="racikanBahanQty" value="1" min="1">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <button type="button" class="btn ent-btn ent-btn-primary w-100" style="height: 44px;" id="btnTambahBahanRacikan">
                                    <i class="fas fa-plus me-1"></i> Tambah Bahan
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Komposisi Racikan -->
                    <div class="table-responsive rounded-3 mb-3" style="border: 1px solid var(--ent-grid-border);">
                        <table class="table table-custom align-middle text-center mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">No</th>
                                    <th class="text-start">Obat Bahan</th>
                                    <th class="text-end">Harga</th>
                                    <th style="width: 75px;">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th style="width: 65px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="racikanBahanTbody">
                                <tr>
                                    <td colspan="6" class="text-secondary py-3">Belum ada bahan obat ditambahkan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Ringkasan Harga Paket Racikan -->
                    <div class="p-3 rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: rgba(79, 70, 229, 0.07); border: 1px solid var(--ent-grid-border);">
                        <div class="small">
                            <div>Subtotal Bahan: <strong class="font-mono-code" id="racikanSubtotalBahan">Rp 0</strong></div>
                            <div class="text-secondary">Kemasan + Jasa Racik: <strong class="font-mono-code" id="racikanBiayaTambahan">Rp 0</strong></div>
                        </div>
                        <div class="text-end">
                            <div class="small text-secondary fw-bold text-uppercase">Total Harga Racikan</div>
                            <div class="fs-5 fw-bold text-success font-mono-code" id="racikanGrandTotal">Rp 0</div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer px-4 py-3 d-flex justify-content-end gap-2" style="border-top: 1px solid var(--ent-grid-border);">
                <button type="button" class="btn btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn ent-btn ent-btn-primary px-4" id="btnSimpanRacikanKeDraft">
                    <i class="fas fa-check me-1"></i> Masukkan ke List Resep
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-poliklinik-full" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 95%;">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close shadow-sm rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-poliklinik-full"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-penjualan" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close shadow-sm rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-penjualan"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let choiceObat = null;
    let choiceDokter = null;
    let selectedKatalogCat = '';
    let stokTersedia = 0;
    let draftItemsResep = [];
    let draftBahanRacikan = [];

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const obatEl = document.querySelector(".choices-single-company");
        const dokterEl = document.querySelector(".choices-single-doctor");

        if (obatEl && typeof Choices !== 'undefined') {
            choiceObat = new Choices(obatEl, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Obat tidak ditemukan',
                noChoicesText: 'Tidak ada pilihan obat'
            });
            obatEl.addEventListener('showDropdown', function() {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });
            obatEl.addEventListener('hideDropdown', function() {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }

        if (dokterEl && typeof Choices !== 'undefined') {
            choiceDokter = new Choices(dokterEl, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Dokter tidak ditemukan',
                noChoicesText: 'Tidak ada pilihan dokter'
            });
            dokterEl.addEventListener('showDropdown', function() {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });
            dokterEl.addEventListener('hideDropdown', function() {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }

        renderDraftListResep();
        renderRacikanBahanTable();
    });

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    function hitungSubtotal() {
        const harga = parseFloat(document.getElementById("hargaObat").value) || 0;
        const jumlah = parseInt(document.getElementById("jumlahObat").value, 10) || 1;
        document.getElementById("subtotalObat").value = (harga * jumlah).toLocaleString('id-ID');
    }

    function getTotalDraftResep() {
        return draftItemsResep.reduce((sum, item) => sum + (parseFloat(item.subtotal) || 0), 0);
    }

    function renderDraftListResep() {
        const tbody = $('#table-list-harga');
        const total = getTotalDraftResep();

        $('#draft-item-count').text(draftItemsResep.length);
        $('#totalHarga').text(formatRupiah(total));

        if (!draftItemsResep.length) {
            tbody.html(
                '<tr><td colspan="6" class="text-center text-secondary py-4"><i class="fas fa-list me-1"></i> Belum ada obat di list resep. Silakan pilih obat dan klik <strong>Tambah</strong>.</td></tr>'
            );
            return;
        }

        let rowsHtml = '';
        draftItemsResep.forEach((item, idx) => {
            const isRacikan = item.type === 'RACIKAN';
            const subInfo = isRacikan
                ? `<span class="badge bg-info text-dark ms-1">RACIKAN</span><div class="small text-secondary mt-0.5"><i class="fas fa-mortar-pestle me-1"></i>${escapeHtml(item.catatan_bahan || '')}</div>`
                : `<small class="text-secondary font-mono-code">${escapeHtml(item.code)}</small>`;

            rowsHtml += `
                <tr>
                    <td class="font-mono-code fw-bold">${idx + 1}</td>
                    <td class="text-start">
                        <div class="fw-bold">${escapeHtml(item.nama)}</div>
                        ${subInfo}
                    </td>
                    <td class="text-end font-mono-code">${formatRupiah(item.harga)}</td>
                    <td class="font-mono-code fw-bold">${item.jumlah}</td>
                    <td class="text-end font-mono-code fw-bold text-primary">${formatRupiah(item.subtotal)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1" id="button-remove-list-obat" data-code="${escapeHtml(item.code)}" title="Hapus dari list">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        tbody.html(rowsHtml);
    }

    function getRacikanTotals() {
        const subtotalBahan = draftBahanRacikan.reduce((sum, b) => sum + (parseFloat(b.subtotal) || 0), 0);
        const kemasan = Math.max(0, parseFloat(document.getElementById("racikanKemasan")?.value) || 0);
        const jasa = Math.max(0, parseFloat(document.getElementById("racikanJasa")?.value) || 0);
        const tambahan = kemasan + jasa;
        return {
            subtotalBahan: subtotalBahan,
            tambahan: tambahan,
            grandTotal: subtotalBahan + tambahan,
        };
    }

    function renderRacikanBahanTable() {
        const tbody = $('#racikanBahanTbody');
        const totals = getRacikanTotals();

        $('#racikanSubtotalBahan').text(formatRupiah(totals.subtotalBahan));
        $('#racikanBiayaTambahan').text(formatRupiah(totals.tambahan));
        $('#racikanGrandTotal').text(formatRupiah(totals.grandTotal));

        if (!draftBahanRacikan.length) {
            tbody.html('<tr><td colspan="6" class="text-secondary py-3">Belum ada bahan obat ditambahkan.</td></tr>');
            return;
        }

        let html = '';
        draftBahanRacikan.forEach((b, idx) => {
            html += `
                <tr>
                    <td class="font-mono-code fw-bold">${idx + 1}</td>
                    <td class="text-start">
                        <div class="fw-bold">${escapeHtml(b.nama)}</div>
                        <small class="text-secondary font-mono-code">${escapeHtml(b.code)}</small>
                    </td>
                    <td class="text-end font-mono-code">${formatRupiah(b.harga)}</td>
                    <td class="font-mono-code fw-bold">${b.jumlah}</td>
                    <td class="text-end font-mono-code fw-bold text-primary">${formatRupiah(b.subtotal)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1 btn-hapus-bahan-racikan" data-idx="${idx}">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        tbody.html(html);
    }

    $(document).on('input change', '.racikan-recalc', function() {
        renderRacikanBahanTable();
    });

    $(document).on('click', '#btnTambahBahanRacikan', function() {
        const sel = document.getElementById('racikanBahanSelect');
        const opt = sel.options[sel.selectedIndex];
        const code = String(sel.value || '').trim();
        const nama = opt ? String(opt.dataset.nama || opt.text || '').trim() : '';
        const harga = parseFloat(opt?.dataset.harga) || 0;
        const stok = parseInt(opt?.dataset.stok, 10) || 0;
        const qty = parseInt(document.getElementById('racikanBahanQty').value, 10) || 0;

        if (!code) {
            Swal.fire({ icon: "warning", title: "Pilih Obat", text: "Pilih obat bahan terlebih dahulu." });
            return;
        }
        if (harga <= 0) {
            Swal.fire({ icon: "error", title: "Harga Belum Di-set", text: "Obat bahan ini belum memiliki harga jual." });
            return;
        }
        if (qty <= 0) {
            Swal.fire({ icon: "warning", title: "Qty Tidak Valid", text: "Jumlah bahan minimal 1." });
            return;
        }

        const idxExist = draftBahanRacikan.findIndex(x => String(x.code) === code);
        const totalQty = (idxExist !== -1 ? draftBahanRacikan[idxExist].jumlah : 0) + qty;

        if (stok > 0 && totalQty > stok) {
            Swal.fire({ icon: "warning", title: "Stok Tidak Cukup", text: "Total qty bahan (" + totalQty + ") melebihi stok (" + stok + ")." });
            return;
        }

        if (idxExist !== -1) {
            draftBahanRacikan[idxExist].jumlah = totalQty;
            draftBahanRacikan[idxExist].subtotal = totalQty * harga;
        } else {
            draftBahanRacikan.push({
                code: code,
                nama: nama,
                harga: harga,
                jumlah: qty,
                subtotal: qty * harga,
            });
        }

        sel.value = '';
        document.getElementById('racikanBahanQty').value = '1';
        renderRacikanBahanTable();
    });

    $(document).on('click', '.btn-hapus-bahan-racikan', function() {
        const idx = parseInt($(this).data('idx'), 10);
        if (!Number.isNaN(idx)) {
            draftBahanRacikan.splice(idx, 1);
            renderRacikanBahanTable();
        }
    });

    $(document).on('click', '#btnSimpanRacikanKeDraft', function() {
        const namaRacikan = String(document.getElementById('racikanNama').value || '').trim();
        const jumlahPaket = parseInt(document.getElementById('racikanJumlahPaket').value, 10) || 1;
        const kemasan = Math.max(0, parseFloat(document.getElementById('racikanKemasan').value) || 0);
        const jasa = Math.max(0, parseFloat(document.getElementById('racikanJasa').value) || 0);
        const totals = getRacikanTotals();

        if (!namaRacikan) {
            Swal.fire({ icon: "warning", title: "Nama Racikan Kosong", text: "Isi nama racikan terlebih dahulu." });
            return;
        }
        if (!draftBahanRacikan.length) {
            Swal.fire({ icon: "warning", title: "Bahan Kosong", text: "Tambahkan minimal 1 obat bahan untuk racikan." });
            return;
        }

        const uid = 'RCK-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        const ringkasanBahan = draftBahanRacikan.map(b => `${b.nama} (${b.jumlah})`).join(', ');

        draftItemsResep.push({
            type: 'RACIKAN',
            code: uid,
            nama: `${namaRacikan} [${jumlahPaket} bks]`,
            harga: totals.grandTotal,
            jumlah: 1,
            jumlah_paket: jumlahPaket,
            biaya_kemasan: kemasan,
            jasa_racik: jasa,
            subtotal: totals.grandTotal,
            komposisi: draftBahanRacikan.map(b => ({ ...b })),
            catatan_bahan: ringkasanBahan,
        });

        renderDraftListResep();

        draftBahanRacikan = [];
        document.getElementById('racikanNama').value = '';
        document.getElementById('racikanJumlahPaket').value = '1';
        document.getElementById('racikanKemasan').value = '0';
        document.getElementById('racikanJasa').value = '0';
        renderRacikanBahanTable();

        const modalEl = document.getElementById('modal-racikan-obat');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) modalInstance.hide();
    });

    function filterSidebarKategoriList(catKeyword) {
        const kw = (catKeyword || '').toLowerCase().trim();
        $('#katalogSidebarList .katalog-cat-item').each(function() {
            const catVal = String($(this).data('cat') || '');
            if (catVal === '') {
                $(this).show();
                return;
            }
            if (kw === '' || catVal.indexOf(kw) !== -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    function filterKatalogObat() {
        const keyword = ($('#katalogSearchInput').val() || '').toLowerCase().trim();
        const typedCat = ($('#katalogCategoryTypeInput').val() || '').toLowerCase().trim();
        const activeCat = typedCat !== '' ? typedCat : selectedKatalogCat;
        let visibleCount = 0;

        $('.katalog-item-col').each(function() {
            const searchData = String($(this).data('search') || '');
            const catData = String($(this).data('cat') || '');

            const matchSearch = keyword === '' || searchData.indexOf(keyword) !== -1;
            const matchCat = activeCat === '' || catData.indexOf(activeCat) !== -1;

            if (matchSearch && matchCat) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        $('#katalogResultCount').text(visibleCount + ' Obat');
        if (visibleCount === 0) {
            $('#katalogEmptyState').show();
        } else {
            $('#katalogEmptyState').hide();
        }
    }

    $('#katalogSearchInput').on('input', filterKatalogObat);

    $('#katalogCategoryTypeInput').on('input change', function() {
        const typed = String($(this).val() || '').trim();
        const typedLower = typed.toLowerCase();

        filterSidebarKategoriList(typedLower);

        if (typedLower === '') {
            selectedKatalogCat = '';
            $('.katalog-cat-item').removeClass('active');
            $('.katalog-cat-item[data-cat=""]').addClass('active');
        } else {
            let exactMatch = null;
            $('.katalog-cat-item').each(function() {
                if (String($(this).data('cat') || '') === typedLower) {
                    exactMatch = $(this);
                }
            });
            $('.katalog-cat-item').removeClass('active');
            if (exactMatch) {
                selectedKatalogCat = typedLower;
                exactMatch.addClass('active');
            } else {
                selectedKatalogCat = typedLower;
            }
        }

        filterKatalogObat();
    });

    $(document).on('click', '.katalog-cat-item', function() {
        selectedKatalogCat = String($(this).data('cat') || '');
        const catLabel = String($(this).data('cat-label') || '');

        $('.katalog-cat-item').removeClass('active');
        $(this).addClass('active');

        $('#katalogCategoryTypeInput').val(catLabel);
        filterSidebarKategoriList(selectedKatalogCat);
        filterKatalogObat();
    });

    $('#modal-katalog-obat').on('shown.bs.modal', function() {
        $('#katalogSearchInput').trigger('focus');
    });

    $(document).on('click', '.btn-pilih-dari-katalog', function() {
        const code = String($(this).data('code') || '').trim();
        if (!code) return;

        const modalEl = document.getElementById('modal-katalog-obat');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) {
            modalInstance.hide();
        }

        if (choiceObat) {
            choiceObat.removeActiveItems();
            choiceObat.setChoiceByValue(code);
        }
        $('#namaObat').val(code).trigger('change');
    });

    document.getElementById("hargaObat").addEventListener("input", hitungSubtotal);
    document.getElementById("jumlahObat").addEventListener("input", hitungSubtotal);

    $('#namaObat').on("change", function() {
        const dataid = String($(this).val() || document.getElementById("namaObat").value || '').trim();
        if (dataid === "") {
            stokTersedia = 0;
            document.getElementById('hargaObat').value = "";
            document.getElementById('hargaObatx').value = "";
            document.getElementById("subtotalObat").value = "";
            return;
        }

        $.ajax({
            url: "{{ route('penjualan_non_resep_cari_data') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": dataid,
            },
            dataType: 'json',
        }).done(function(res) {
            if (!res || res.status === 'no_price' || res.status === 'not_found') {
                resetFormObat();
                Swal.fire({
                    icon: "error",
                    title: "Harga Belum Di-set",
                    text: (res && res.message) ? res.message : "Setting harga terlebih dahulu."
                });
                return;
            }

            stokTersedia = parseInt(res.stok, 10) || 0;
            const numericHarga = parseFloat(res.harga) || 0;

            if (stokTersedia <= 0) {
                resetFormObat();
                Swal.fire({
                    icon: "warning",
                    title: "Stok Obat Kosong",
                    text: "Stok obat ini sedang kosong (0)."
                });
                return;
            }

            if (numericHarga <= 0) {
                resetFormObat();
                Swal.fire({
                    icon: "error",
                    title: "Harga Belum Di-set",
                    text: "Harga jual obat ini belum diatur atau masih Rp 0."
                });
                return;
            }

            const jumlahEl = document.getElementById("jumlahObat");
            document.getElementById('hargaObat').value = numericHarga;
            document.getElementById('hargaObatx').value = formatRupiah(numericHarga);
            jumlahEl.setAttribute("max", stokTersedia);
            if ((parseInt(jumlahEl.value, 10) || 1) > stokTersedia) {
                jumlahEl.value = stokTersedia;
            }
            hitungSubtotal();
            jumlahEl.focus();
            jumlahEl.select();
        }).fail(function(xhr) {
            console.error('Gagal mengambil data obat:', xhr.responseText || xhr.statusText);
            Swal.fire({
                icon: "error",
                title: "Gagal Memuat Data",
                text: "Tidak dapat mengambil harga dan stok obat dari server."
            });
        });
    });

    function resetFormObat() {
        const jumlahEl = document.getElementById("jumlahObat");
        stokTersedia = 0;
        jumlahEl.value = "1";
        jumlahEl.removeAttribute("max");
        document.getElementById("hargaObat").value = "";
        document.getElementById("hargaObatx").value = "";
        document.getElementById("subtotalObat").value = "";

        if (choiceObat) {
            choiceObat.removeActiveItems();
            choiceObat.setChoiceByValue("");
        } else {
            document.getElementById("namaObat").value = "";
        }
    }

    $(document).on("click", "#tambahBtn", function(e) {
        e.preventDefault();
        const selectEl = document.getElementById("namaObat");
        const code = String(selectEl.value || '').trim();
        const nama = selectEl.options[selectEl.selectedIndex] ?
            String(selectEl.options[selectEl.selectedIndex].text || '').trim() :
            '';
        const harga = parseFloat(document.getElementById("hargaObat").value) || 0;
        const jumlah = parseInt(document.getElementById("jumlahObat").value, 10) || 0;

        if (!code || harga <= 0) {
            Swal.fire({
                icon: "warning",
                title: "Oops...",
                text: "Pilih obat yang valid dan sudah memiliki harga terlebih dahulu."
            });
            return;
        }

        if (jumlah <= 0) {
            Swal.fire({
                icon: "warning",
                title: "Jumlah Tidak Valid",
                text: "Jumlah obat minimal 1."
            });
            return;
        }

        const existingIdx = draftItemsResep.findIndex(item => (item.type || 'NON_RACIK') === 'NON_RACIK' && String(item.code) === code);
        const jumlahLama = existingIdx !== -1 ? (parseInt(draftItemsResep[existingIdx].jumlah, 10) || 0) : 0;
        const jumlahBaru = jumlahLama + jumlah;

        if (stokTersedia > 0 && jumlahBaru > stokTersedia) {
            Swal.fire({
                icon: "warning",
                title: "Stok Tidak Cukup",
                text: "Total jumlah (" + jumlahBaru + ") melebihi stok tersedia (" + stokTersedia + ")."
            });
            return;
        }

        if (existingIdx !== -1) {
            draftItemsResep[existingIdx].jumlah = jumlahBaru;
            draftItemsResep[existingIdx].harga = harga;
            draftItemsResep[existingIdx].subtotal = jumlahBaru * harga;
        } else {
            draftItemsResep.push({
                type: 'NON_RACIK',
                code: code,
                nama: nama,
                harga: harga,
                jumlah: jumlah,
                subtotal: jumlah * harga,
                stok: stokTersedia
            });
        }

        renderDraftListResep();
        resetFormObat();
    });

    $(document).on("click", "#button-remove-list-obat", function(e) {
        e.preventDefault();
        const code = String($(this).data("code") || '').trim();
        draftItemsResep = draftItemsResep.filter(item => String(item.code) !== code);
        renderDraftListResep();
    });

    $(document).on("click", "#button-show-data-list-obat", function(e) {
        e.preventDefault();
        const code = document.getElementById('no_reg').value;
        const noResep = document.getElementById('noResep').value;
        const namaPasien = document.getElementById('namaPasien').value;
        const namaDokter = document.getElementById('namaDokter').value;
        const tglResep = document.getElementById('tglResep').value;
        const keteranganResep = document.getElementById('keteranganResep').value;

        if (noResep == "" || namaPasien == "" || namaDokter == "" || tglResep == "") {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Lengkapi data resep (No. Resep, Nama Pasien, Dokter, Tanggal Resep) terlebih dahulu."
            });
            return;
        }

        if (!draftItemsResep.length) {
            Swal.fire({
                icon: "warning",
                title: "List Obat Kosong",
                text: "Tambahkan minimal satu obat ke daftar resep sebelum menyimpan penjualan."
            });
            return;
        }

        $("#klik-button-penjualan").click();
        $('#menu-penjualan').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('penjualan_resep_show_data_list') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code,
                "noResep": noResep,
                "namaPasien": namaPasien,
                "namaDokter": namaDokter,
                "tglResep": tglResep,
                "keteranganResep": keteranganResep,
                "items": draftItemsResep,
                "total": getTotalDraftResep(),
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-penjualan').html(data);
        }).fail(function() {
            $('#menu-penjualan').html('<div class="alert alert-danger m-3">Gagal memuat rincian resep.</div>');
        });
    });

    $(document).on("click", "#button-confirm-payment-obat", function(e) {
        e.preventDefault();
        const formData = $("#form-pembayaran-obat").serializeArray();
        const payload = {
            "_token": "{{ csrf_token() }}",
            "code": document.getElementById('no_reg').value,
            "noResep": document.getElementById('noResep').value,
            "namaPasien": document.getElementById('namaPasien').value,
            "namaDokter": document.getElementById('namaDokter').value,
            "tglResep": document.getElementById('tglResep').value,
            "keteranganResep": document.getElementById('keteranganResep').value,
            "items": draftItemsResep,
            "total": getTotalDraftResep(),
        };

        formData.forEach(field => {
            if (field.name in payload) {
                payload[field.name + '_bayar'] = field.value;
            } else {
                payload[field.name] = field.value;
            }
        });

        $('#menu-button-confrim').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );

        $.ajax({
            url: "{{ route('penjualan_resep_payment_confrim') }}",
            type: "POST",
            cache: false,
            data: payload,
            dataType: 'text',
        }).done(function(data) {
            let parsedJson = null;
            try {
                parsedJson = JSON.parse(data);
            } catch (_) {
                parsedJson = null;
            }

            if (parsedJson && parsedJson.status === 'error') {
                $('#menu-button-confrim').html('');
                Swal.fire({
                    icon: "error",
                    title: "Gagal Memproses Pembayaran",
                    text: parsedJson.message || "Terjadi kesalahan saat menyimpan transaksi."
                });
                return;
            }

            draftItemsResep = [];
            renderDraftListResep();

            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "success",
                title: "Pembayaran Berhasil"
            });
            $('#tombol-non-resep').html('<button class="btn ent-btn ent-btn-primary btn-sm" onclick="location.reload()">Selesai</button>');
            $('#menu-data-list-obat').html('<iframe src="data:application/pdf;base64, ' + data.trim() + '" style="width:100%; height:533px;" frameborder="0"></iframe>');
        }).fail(function(xhr) {
            let errMsg = "Terjadi kesalahan saat konfirmasi pembayaran.";
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errMsg = xhr.responseJSON.message;
            } else if (xhr.responseText) {
                try {
                    const j = JSON.parse(xhr.responseText);
                    if (j.message) errMsg = j.message;
                } catch (_) {}
            }
            $('#menu-button-confrim').html('');
            Swal.fire({
                icon: "error",
                title: "Pembayaran Gagal",
                text: errMsg
            });
        });
    });
</script>
@endsection
