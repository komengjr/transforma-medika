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

    /* Khusus card yang memiliki dropdown select agar popup tidak terpotong */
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
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #065f46 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        padding: 1.5rem;
        color: #ffffff;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
    }

    .ent-summary-amount {
        font-family: 'JetBrains Mono', monospace;
        font-weight: 700;
        color: #6ee7b7;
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
                                Penjualan <span class="fw-normal" style="color: #cbd5e1;">Non Resep</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-cash-register me-2 text-info"></i> Kasir Obat Bebas
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FORM TAMBAH OBAT -->
<div class="ent-card ent-card-dropdown-safe mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-capsules text-primary"></i>
            <h6 class="fw-bold mb-0">Tambah Obat</h6>
        </div>
        <span class="badge bg-primary text-white font-mono-code">
            No. Transaksi: <span id="display-no-reg">{{ date('Ymdhis') }}</span>
        </span>
    </div>

    <div class="card-body p-3 p-md-4">
        <form id="formObat" class="row g-2 align-items-center">
            @csrf
            <input type="text" name="no_reg" id="no_reg" value="{{ date('Ymdhis') }}" hidden>

            <!-- PILIH OBAT + TOMBOL KATALOG -->
            <div class="col-12 col-md-4">
                <div class="d-flex align-items-stretch gap-2">
                    <div class="form-floating-custom flex-grow-1">
                        <label for="namaObat">Nama Obat</label>
                        <select name="namaObat" class="form-select ent-input" id="namaObat">
                            <option value="">Pilih Obat</option>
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
                    <label for="hargaObatx">Harga Satuan</label>
                    <input type="number" class="form-control" id="hargaObat" name="hargaObat" placeholder="0" hidden>
                    <input type="text" class="form-control ent-input font-mono-code" id="hargaObatx" placeholder="Rp 0" readonly>
                </div>
            </div>

            <div class="col-6 col-md-1">
                <div class="form-floating-custom">
                    <label for="stokObat">Stok</label>
                    <input type="text" class="form-control ent-input font-mono-code" id="stokObat" placeholder="0" readonly>
                </div>
            </div>

            <div class="col-6 col-md-1">
                <div class="form-floating-custom">
                    <label for="jumlahObat">Jumlah</label>
                    <input type="number" class="form-control ent-input font-mono-code" id="jumlahObat" value="1" min="1" name="jumlahObat">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="subtotalObat">Subtotal</label>
                    <input type="text" class="form-control ent-input font-mono-code" id="subtotalObat" placeholder="0" readonly>
                </div>
            </div>

            <div class="col-12 col-md-2" id="loading-button-tambah">
                <button type="button" class="btn ent-btn ent-btn-success w-100 d-flex align-items-center justify-content-center gap-2" style="height: 44px;" id="tambahBtn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- TABEL DAFTAR PENJUALAN & RINGKASAN TOTAL -->
<div class="row g-3">
    <div class="col-lg-8">
        <div class="ent-card mb-3">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-shopping-cart text-primary"></i>
                    <h6 class="fw-bold mb-0">Daftar Penjualan</h6>
                </div>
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
                            <!-- item akan ditambahkan via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ent-summary-card text-center">
            <span class="ent-badge mb-2" style="background: rgba(110, 231, 183, 0.16); border: 1px solid rgba(110, 231, 183, 0.35); color: #6ee7b7;">
                <i class="fas fa-receipt me-1"></i> Ringkasan Kasir
            </span>
            <h6 class="fw-semibold text-white-50 mb-0">Total Pembayaran</h6>
            <h2 class="ent-summary-amount" id="totalHarga">Rp 0</h2>
            <button type="button" class="btn ent-btn ent-btn-primary btn-lg w-100 mt-4 py-2.5" data-bs-toggle="modal" data-bs-target="#modal-penjualan"
                id="button-show-data-list-obat">
                <i class="fas fa-check-circle me-1"></i> Simpan Transaksi
            </button>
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
                            Katalog Harga &amp; Stok Obat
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

                                        <!-- Badge Kategori Kiri Atas -->
                                        <span class="badge bg-primary text-white position-absolute top-0 start-0 m-2" style="font-size: 0.65rem;">
                                            {{ $kategori }}
                                        </span>

                                        <!-- Badge Stok Kanan Atas -->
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

                        <!-- Empty State Saat Filter Tidak Cocok -->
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

<div class="modal fade" id="modal-penjualan-full" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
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
    let stokTersedia = 0;
    let selectedKatalogCat = '';

    document.addEventListener('DOMContentLoaded', function() {
        const obatSelectEl = document.getElementById('namaObat');
        if (obatSelectEl && typeof Choices !== 'undefined') {
            choiceObat = new Choices(obatSelectEl, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Obat tidak ditemukan',
                noChoicesText: 'Tidak ada pilihan obat'
            });

            obatSelectEl.addEventListener('showDropdown', function() {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });

            obatSelectEl.addEventListener('hideDropdown', function() {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }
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

    function resetFormObat() {
        const select = document.getElementById('namaObat');
        const jumlahEl = document.getElementById("jumlahObat");
        stokTersedia = 0;
        jumlahEl.value = "1";
        jumlahEl.removeAttribute("max");
        document.getElementById("hargaObat").value = "";
        document.getElementById("hargaObatx").value = "";
        document.getElementById("stokObat").value = "";
        document.getElementById("subtotalObat").value = "";

        if (choiceObat) {
            choiceObat.setChoiceByValue('');
        } else if (select) {
            select.value = "";
        }
    }

    function renderTombolTambah() {
        $('#loading-button-tambah').html(
            '<button type="button" class="btn ent-btn ent-btn-success w-100 d-flex align-items-center justify-content-center gap-2" style="height: 44px;" id="tambahBtn"><i class="fas fa-plus-circle"></i> <span>Tambah</span></button>'
        );
    }

    // Filter sidebar kategori berdasarkan ketikan di input kategori atas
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

    // Filter Katalog Obat (Pencarian Nama/Generik/Kode + Filter Kategori Ketikan / Sidebar)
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

    // Fokus otomatis ke input pencarian saat modal katalog dibuka
    $('#modal-katalog-obat').on('shown.bs.modal', function() {
        $('#katalogSearchInput').trigger('focus');
    });

    // Pilih Obat dari Kartu Katalog -> Set Dropdown + Trigger Lookup Harga & Stok
    $(document).on('click', '.btn-pilih-dari-katalog', function() {
        const code = String($(this).data('code') || '');
        if (!code) return;

        if (choiceObat) {
            choiceObat.setChoiceByValue(code);
        }
        $('#namaObat').val(code).trigger('change');

        const modalEl = document.getElementById('modal-katalog-obat');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) {
            modalInstance.hide();
        }
    });

    document.getElementById("hargaObat").addEventListener("input", hitungSubtotal);
    document.getElementById("jumlahObat").addEventListener("input", hitungSubtotal);

    $('#namaObat').on("change", function() {
        const dataid = document.getElementById("namaObat").value;
        if (dataid == "") {
            resetFormObat();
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
                    title: "Oops...",
                    text: (res && res.message) ? res.message : "Setting harga terlebih dahulu."
                });
                return;
            }

            stokTersedia = parseInt(res.stok, 10) || 0;
            document.getElementById('stokObat').value = stokTersedia.toLocaleString('id-ID');

            if (stokTersedia <= 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Barang Kosong",
                    text: "Stok obat ini sedang kosong di gudang."
                });
                resetFormObat();
                return;
            }

            const numericHarga = parseFloat(res.harga) || 0;
            const rupiah = formatRupiah(numericHarga);
            const jumlahEl = document.getElementById("jumlahObat");

            document.getElementById('hargaObat').value = numericHarga;
            document.getElementById('hargaObatx').value = rupiah;
            jumlahEl.setAttribute("max", stokTersedia);
            if ((parseInt(jumlahEl.value, 10) || 1) > stokTersedia) {
                jumlahEl.value = stokTersedia;
            }
            hitungSubtotal();
            jumlahEl.focus();
            jumlahEl.select();
        }).fail(function() {
            console.log('eror');
        });
    });

    $(document).on("click", "#tambahBtn", function(e) {
        e.preventDefault();
        const obatDipilih = document.getElementById("namaObat").value;
        const jumlahInput = parseInt(document.getElementById("jumlahObat").value, 10) || 0;

        if (!obatDipilih) {
            Swal.fire({
                icon: "warning",
                title: "Oops...",
                text: "Pilih obat yang valid terlebih dahulu."
            });
            return;
        }

        if (stokTersedia <= 0) {
            Swal.fire({
                icon: "warning",
                title: "Barang Kosong",
                text: "Stok obat kosong, tidak dapat ditambahkan."
            });
            return;
        }

        if (jumlahInput > stokTersedia) {
            Swal.fire({
                icon: "warning",
                title: "Stok Tidak Cukup",
                text: "Jumlah melebihi stok tersedia (" + stokTersedia + ")."
            });
            return;
        }

        var data = $("#formObat").serialize();
        $('#loading-button-tambah').html(
            '<button type="button" class="btn ent-btn ent-btn-success w-100" style="height: 44px;" disabled><i class="fas fa-spinner fa-spin me-1"></i> Proses...</button>'
        );

        $.ajax({
            url: "{{ route('penjualan_non_resep_save_data') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function(data) {
            if (data == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Oops...",
                    text: "Pilih obat yang valid terlebih dahulu."
                });
            } else {
                $('#table-list-harga').html(data);
                resetFormObat();
            }
            renderTombolTambah();
        }).fail(function() {
            $('#table-list-harga').html('<tr><td colspan="6" class="text-danger py-3">Terjadi kesalahan saat memuat data.</td></tr>');
            renderTombolTambah();
        });
    });

    $(document).on("click", "#button-remove-list-obat", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        const no_reg = document.getElementById('no_reg').value;
        $.ajax({
            url: "{{ route('penjualan_non_resep_remove_data') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code,
                "no_reg": no_reg,
            },
            dataType: 'html',
        }).done(function(data) {
            $('#table-list-harga').html(data);
        }).fail(function() {
            $('#table-list-harga').html('<tr><td colspan="6" class="text-danger py-3">Gagal menghapus item.</td></tr>');
        });
    });

    $(document).on("click", "#button-show-data-list-obat", function(e) {
        e.preventDefault();
        const code = document.getElementById('no_reg').value;
        $('#menu-penjualan').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('penjualan_non_resep_show_data_list') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-penjualan').html(data);
        }).fail(function() {
            $('#menu-penjualan').html('<div class="alert alert-danger m-3">Gagal memuat rincian transaksi.</div>');
        });
    });

    $(document).on("click", "#button--payment-penjualan-obat", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-data-list-obat').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('penjualan_non_resep_payment_data_list') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-data-list-obat').html(data);
        }).fail(function() {
            $('#menu-data-list-obat').html('eror');
        });
    });

    $(document).on("click", "#button-pilih-method", function(e) {
        e.preventDefault();
        var key = $(this).data("key");
        const code = document.getElementById('no_reg').value;
        $('#menu-payment-method').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('penjualan_non_resep_payment_pilih') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "key": key,
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-payment-method').html(data);
        }).fail(function() {
            $('#menu-payment-method').html('eror');
        });
    });

    $(document).on("click", "#button-confirm-payment-obat", function(e) {
        e.preventDefault();
        var data = $("#form-pembayaran-obat").serialize();
        $('#menu-button-confrim').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('penjualan_non_resep_payment_confrim') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function(data) {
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
            $('#menu-data-list-obat').html('<iframe src="data:application/pdf;base64, ' + data + '" style="width:100%; height:533px;" frameborder="0"></iframe>');
        }).fail(function() {
            $('#menu-button-confrim').html('eror');
        });
    });
</script>
@endsection
