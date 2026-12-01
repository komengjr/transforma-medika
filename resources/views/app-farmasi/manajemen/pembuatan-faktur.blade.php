@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-dropdown-bg: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-dropdown-bg: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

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

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        cursor: pointer;
        font-size: 0.8rem;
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

    /* NAV PILLS: Kontras di Mode Terang & Mode Gelap (Aktif maupun Tidak Aktif) */
    .ent-tab-pills .nav-link {
        background-color: #ffffff !important;
        color: #312e81 !important;
        border: 1.5px solid rgba(79, 70, 229, 0.45) !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }

    .ent-tab-pills .nav-link:hover:not(.active) {
        background-color: rgba(79, 70, 229, 0.08) !important;
        color: #4338ca !important;
        border-color: #4f46e5 !important;
    }

    [data-bs-theme="dark"] .ent-tab-pills .nav-link,
    .dark .ent-tab-pills .nav-link {
        background-color: #1e293b !important;
        color: #c7d2fe !important;
        border: 1.5px solid rgba(129, 140, 248, 0.4) !important;
    }

    [data-bs-theme="dark"] .ent-tab-pills .nav-link:hover:not(.active),
    .dark .ent-tab-pills .nav-link:hover:not(.active) {
        background-color: #312e81 !important;
        color: #ffffff !important;
    }

    .ent-tab-pills .nav-link.active,
    [data-bs-theme="dark"] .ent-tab-pills .nav-link.active,
    .dark .ent-tab-pills .nav-link.active {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%) !important;
        color: #ffffff !important;
        border: 1.5px solid #4338ca !important;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.3) !important;
    }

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

    .ent-input,
    .form-control,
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
    }

    .table-custom .ent-input,
    .table-custom .form-control {
        padding-top: 6px !important;
        padding-bottom: 6px !important;
        height: 36px !important;
        font-size: 0.76rem !important;
    }

    /* Select2 terintegrasi dengan gaya ent-input */
    .select2-container--bootstrap-5 {
        width: 100% !important;
    }

    .select2-container--bootstrap-5 .select2-selection--single {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--ent-dropdown-bg) !important;
        padding-top: 16px !important;
        padding-bottom: 4px !important;
        padding-left: 11px !important;
        padding-right: 32px !important;
        font-size: 0.8rem !important;
        height: 44px !important;
        min-height: 44px !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: none !important;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        padding: 0 !important;
        line-height: 1.2 !important;
        color: var(--bs-body-color) !important;
        font-weight: 600 !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        background-color: var(--ent-dropdown-bg) !important;
        color: var(--bs-body-color) !important;
        z-index: 1075;
    }

    .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        padding: 7px 12px !important;
        color: var(--bs-body-color) !important;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: var(--ent-indigo) !important;
        color: #ffffff !important;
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
        background-color: rgba(79, 70, 229, 0.09) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        padding: 12px;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        color: #ffffff !important;
    }

    .summary-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        color: #ffffff;
        padding: 1.25rem;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .summary-card .form-floating-custom label.summary-diskon-label {
        color: #64748b !important;
        z-index: 6;
    }

    [data-bs-theme="dark"] .summary-card .form-floating-custom label.summary-diskon-label,
    .dark .summary-card .form-floating-custom label.summary-diskon-label {
        color: #94a3b8 !important;
    }

    .summary-card .form-control.ent-input.summary-diskon-input {
        background-color: #ffffff !important;
        color: #be123c !important;
        border-color: rgba(148, 163, 184, 0.55) !important;
        caret-color: #be123c !important;
    }

    [data-bs-theme="dark"] .summary-card .form-control.ent-input.summary-diskon-input,
    .dark .summary-card .form-control.ent-input.summary-diskon-input {
        background-color: #1e293b !important;
        color: #fda4af !important;
        border-color: rgba(129, 140, 248, 0.45) !important;
        caret-color: #fda4af !important;
    }

    .summary-card .form-control.ent-input.summary-diskon-input:focus {
        background-color: #ffffff !important;
        color: #be123c !important;
        border-color: #818cf8 !important;
        box-shadow: 0 0 0 3.5px rgba(129, 140, 248, 0.35) !important;
    }

    [data-bs-theme="dark"] .summary-card .form-control.ent-input.summary-diskon-input:focus,
    .dark .summary-card .form-control.ent-input.summary-diskon-input:focus {
        background-color: #1e293b !important;
        color: #fda4af !important;
    }
</style>
@endsection

@section('content')
@php
$coaList = $coa ?? collect();
@endphp

<!-- HEADER BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-file-invoice-dollar text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge bg-primary text-white">
                                    <i class="fas fa-file-contract me-1"></i> MANAJEMEN FARMASI
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">GRN Billing, AP &amp; Jurnal Otomatis</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="color: #ffffff;">
                                Penerbitan Faktur &amp; <span class="fw-normal" style="color: #cbd5e1;">Pembayaran Supplier</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.85rem; color: #ffffff;">
                                <i class="fas fa-book-open me-2 text-info"></i> Otomatis Masuk Jurnal
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- NAVIGASI TAB -->
<ul class="nav nav-pills ent-tab-pills gap-2 mb-3" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active ent-btn px-4 py-2" id="tab-faktur-btn"
            data-bs-toggle="pill" data-bs-target="#pane-faktur" type="button" role="tab">
            <i class="fas fa-file-circle-plus me-1"></i> 1. Terbitkan Faktur (Dari GRN)
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link ent-btn px-4 py-2" id="tab-bayar-btn"
            data-bs-toggle="pill" data-bs-target="#pane-bayar" type="button" role="tab">
            <i class="fas fa-money-check-dollar me-1"></i> 2. Pembayaran Faktur
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- TAB 1: PENERBITAN FAKTUR DARI GRN -->
    <div class="tab-pane fade show active" id="pane-faktur" role="tabpanel">
        <form id="formFaktur">
            <div class="ent-card mb-3">
                <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-barcode text-primary"></i>
                        <h6 class="fw-bold mb-0">Referensi Penerimaan Barang (GRN), Identitas Faktur &amp; Akun COA</h6>
                    </div>
                    <span class="ent-badge bg-primary text-white">Basis GRN</span>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div class="row g-2">
                        <div class="col-12 col-md-4">
                            <div class="d-flex gap-1">
                                <div class="form-floating-custom flex-grow-1">
                                    <label for="kodeGRN">No. GRN / No. PO (Enter)</label>
                                    <input type="text" class="form-control ent-input font-mono-code" id="kodeGRN"
                                        list="listGrnTersedia" placeholder="Ketik GRN-... lalu Enter...">
                                    <datalist id="listGrnTersedia">
                                        @foreach (($daftarGrnTersedia ?? collect()) as $g)
                                        <option value="{{ $g->farm_grn_code }}">PO: {{ $g->farm_po_code }} | {{ $g->farm_supplier_name }}</option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <button type="button" id="btnCariGRN" class="btn ent-btn ent-btn-primary px-3" style="height:44px;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="form-floating-custom">
                                <label for="noFaktur">Nomor Faktur Supplier</label>
                                <input type="text" class="form-control ent-input font-mono-code" id="noFaktur"
                                    placeholder="Contoh: INV-PBF-2026-001" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <div class="form-floating-custom">
                                <label for="supplierFaktur">Supplier / PBF</label>
                                <input type="text" class="form-control ent-input" id="supplierFaktur"
                                    placeholder="Otomatis dari GRN..." required>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="tglFaktur">Tanggal Faktur</label>
                                <input type="date" class="form-control ent-input font-mono-code" id="tglFaktur"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="topDays">Termin (TOP Hari)</label>
                                <input type="number" class="form-control ent-input font-mono-code" id="topDays"
                                    value="30" min="0">
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="tglJatuhTempo">Jatuh Tempo</label>
                                <input type="date" class="form-control ent-input font-mono-code" id="tglJatuhTempo"
                                    value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="ppnPersen">PPN (%)</label>
                                <input type="number" class="form-control ent-input font-mono-code" id="ppnPersen"
                                    value="11" min="0" max="100" step="0.1">
                            </div>
                        </div>

                        <!-- PILIHAN COA DEBIT (PERSEDIAAN / HPP) & COA KREDIT (UTANG USAHA) -->
                        <div class="col-12 col-md-6">
                            <div class="form-floating-custom">
                                <label for="coaFakturDebit">COA Debit (Persediaan Obat / Pembelian)</label>
                                <select class="form-select ent-input select2-coa" id="coaFakturDebit" required>
                                    <option value="">-- Pilih No. COA Debit --</option>
                                    @foreach ($coaList as $c)
                                    @php
                                    $noCoa = $c->acc_coa_data_no ?? $c->coa_code ?? '';
                                    $nmCoa = $c->acc_coa_data_name ?? $c->coa_name ?? '';
                                    @endphp
                                    <option value="{{ $noCoa }}" data-coa-name="{{ $nmCoa }}">{{ $noCoa }} - {{ $nmCoa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-floating-custom">
                                <label for="coaFakturKredit">COA Kredit (Utang Usaha Supplier)</label>
                                <select class="form-select ent-input select2-coa" id="coaFakturKredit" required>
                                    <option value="">-- Pilih No. COA Kredit --</option>
                                    @foreach ($coaList as $c)
                                    @php
                                    $noCoa = $c->acc_coa_data_no ?? $c->coa_code ?? '';
                                    $nmCoa = $c->acc_coa_data_name ?? $c->coa_name ?? '';
                                    @endphp
                                    <option value="{{ $noCoa }}" data-coa-name="{{ $nmCoa }}">{{ $noCoa }} - {{ $nmCoa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL ITEM FAKTUR -->
            <div class="ent-card mb-3">
                <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-list-check text-primary"></i>
                        <h6 class="fw-bold mb-0">Rincian Barang Diterima (GRN) &amp; Harga Faktur</h6>
                    </div>
                    <span class="ent-badge bg-primary text-white" id="badgeGrnRef">Belum Ada GRN</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle text-center w-100" id="tabelFakturItem">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Kode Obat</th>
                                    <th class="text-start">Nama Barang</th>
                                    <th>Batch / Exp</th>
                                    <th style="width: 85px;">Qty GRN</th>
                                    <th style="width: 85px;">Satuan</th>
                                    <th class="text-end" style="width: 145px;">Harga Satuan</th>
                                    <th class="text-end" style="width: 135px;">Diskon (Rp)</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyFakturItem">
                                <tr>
                                    <td colspan="9" class="text-muted py-4 fw-bold">
                                        Ketik No. GRN atau No. PO lalu tekan Enter untuk menarik barang yang sudah diterima di gudang.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- RINGKASAN TAGIHAN FAKTUR -->
            <div class="summary-card mb-3">
                <div class="row align-items-center gy-3">
                    <div class="col-md-4">
                        <div class="form-floating-custom">
                            <label for="diskonGlobal" class="summary-diskon-label">Diskon Global Faktur (Rp)</label>
                            <input type="text" inputmode="numeric" class="form-control ent-input font-mono-code summary-diskon-input"
                                id="diskonGlobal" value="0">
                        </div>
                    </div>
                    <div class="col-md-4 text-md-center">
                        <span class="ent-badge bg-primary text-white mb-1">TOTAL TAGIHAN FAKTUR</span>
                        <div class="small" style="color:#cbd5e1;">Subtotal: <span id="lblSubtotalFaktur" class="font-mono-code">Rp 0</span> | PPN: <span id="lblPpnFaktur" class="font-mono-code">Rp 0</span></div>
                        <h3 id="lblGrandTotalFaktur" class="fw-bolder mb-0 font-mono-code text-white mt-1">Rp 0</h3>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <button type="submit" id="btnSimpanFaktur" class="btn ent-btn ent-btn-success px-4 py-2">
                            <i class="fas fa-check-double me-1"></i> Terbitkan Faktur
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- TAB 2: PEMBAYARAN FAKTUR -->
    <div class="tab-pane fade" id="pane-bayar" role="tabpanel">
        <form id="formBayarFaktur">
            <div class="ent-card mb-3">
                <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-wallet text-primary"></i>
                        <h6 class="fw-bold mb-0">Pembayaran Tagihan Faktur Supplier &amp; Akun COA</h6>
                    </div>
                    <span class="ent-badge bg-primary text-white">Accounts Payable</span>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div class="row g-2">
                        <div class="col-12 col-md-4">
                            <div class="d-flex gap-1">
                                <div class="form-floating-custom flex-grow-1">
                                    <label for="bayarNoFaktur">Pilih / Ketik No. Faktur</label>
                                    <input type="text" class="form-control ent-input font-mono-code" id="bayarNoFaktur"
                                        list="listFakturTagihan" placeholder="Ketik No. Faktur lalu Enter..." required>
                                    <datalist id="listFakturTagihan">
                                        @foreach (($daftarFakturTagihan ?? collect()) as $f)
                                        <option value="{{ $f->farm_faktur_code }}">{{ $f->farm_supplier_name }} | Sisa: Rp {{ number_format($f->farm_faktur_sisa, 0, ',', '.') }}</option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <button type="button" id="btnCariTagihan" class="btn ent-btn ent-btn-primary px-3" style="height:44px;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="form-floating-custom">
                                <label>Supplier</label>
                                <input type="text" class="form-control ent-input" id="bayarSupplier" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="form-floating-custom">
                                <label>Sisa Tagihan Faktur (Rp)</label>
                                <input type="text" class="form-control ent-input font-mono-code" id="bayarSisaFaktur" value="Rp 0" readonly>
                                <input type="hidden" id="bayarSisaRaw" value="0">
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="tglBayar">Tanggal Bayar</label>
                                <input type="date" class="form-control ent-input font-mono-code" id="tglBayar"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="form-floating-custom">
                                <label for="metodeBayar">Metode Pembayaran</label>
                                <select class="form-select ent-input" id="metodeBayar">
                                    <option value="TRANSFER_BANK" selected>TRANSFER BANK</option>
                                    <option value="VIRTUAL_ACCOUNT">VIRTUAL ACCOUNT</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="CASH">CASH / TUNAI</option>
                                    <option value="GIRO_CEK">GIRO / CEK</option>
                                </select>
                            </div>
                        </div>

                        <!-- PILIHAN COA DEBIT (PELUNASAN UTANG) & COA KREDIT (KAS / BANK SUMBER) -->
                        <div class="col-12 col-md-3">
                            <div class="form-floating-custom">
                                <label for="coaBayarDebit">COA Debit (Pelunasan Utang)</label>
                                <select class="form-select ent-input select2-coa" id="coaBayarDebit" required>
                                    <option value="">-- Pilih No. COA Debit --</option>
                                    @foreach ($coaList as $c)
                                    @php
                                    $noCoa = $c->acc_coa_data_no ?? $c->coa_code ?? '';
                                    $nmCoa = $c->acc_coa_data_name ?? $c->coa_name ?? '';
                                    @endphp
                                    <option value="{{ $noCoa }}" data-coa-name="{{ $nmCoa }}">{{ $noCoa }} - {{ $nmCoa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-floating-custom">
                                <label for="coaBayarKredit">COA Kredit (Kas / Bank Sumber)</label>
                                <select class="form-select ent-input select2-coa" id="coaBayarKredit" required>
                                    <option value="">-- Pilih No. COA Kredit --</option>
                                    @foreach ($coaList as $c)
                                    @php
                                    $noCoa = $c->acc_coa_data_no ?? $c->coa_code ?? '';
                                    $nmCoa = $c->acc_coa_data_name ?? $c->coa_name ?? '';
                                    @endphp
                                    <option value="{{ $noCoa }}" data-coa-name="{{ $nmCoa }}">{{ $noCoa }} - {{ $nmCoa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="form-floating-custom">
                                <label for="akunKas">Keterangan Rekening / Kas</label>
                                <input type="text" class="form-control ent-input" id="akunKas" placeholder="Contoh: BNI Operasional">
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="form-floating-custom">
                                <label for="noRefBayar">No. Referensi Bank / Bukti</label>
                                <input type="text" class="form-control ent-input font-mono-code" id="noRefBayar" placeholder="Opsional...">
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="form-floating-custom">
                                <label for="nominalBayar">Nominal Bayar (Rp)</label>
                                <input type="text" inputmode="numeric" class="form-control ent-input font-mono-code" id="nominalBayar" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating-custom">
                                <label for="catatanBayar">Catatan Pembayaran</label>
                                <input type="text" class="form-control ent-input" id="catatanBayar" placeholder="Catatan tambahan (opsional)...">
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" id="btnSimpanBayar" class="btn ent-btn ent-btn-success px-4 py-2">
                            <i class="fas fa-money-bill-transfer me-1"></i> Simpan Pembayaran &amp; Jurnal
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- RIWAYAT JURNAL OTOMATIS FAKTUR & PEMBAYARAN -->
<div class="ent-card mt-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-book text-primary"></i>
            <h6 class="fw-bold mb-0">Jurnal Keuangan Otomatis (Faktur &amp; Pembayaran)</h6>
        </div>
        <span class="ent-badge bg-primary text-white">Ledger Auto-Post</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom align-middle text-center w-100">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>No. Jurnal</th>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>No. Ref</th>
                        <th class="text-start">Deskripsi</th>
                        <th class="text-end">Total Debit</th>
                        <th class="text-end">Total Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (($daftarJurnalTerbaru ?? collect()) as $idx => $jrn)
                    <tr>
                        <td class="font-mono-code fw-bold">{{ $idx + 1 }}</td>
                        <td class="font-mono-code fw-bold">{{ $jrn->farm_jurnal_code }}</td>
                        <td class="font-mono-code">{{ $jrn->farm_jurnal_date }}</td>
                        <td><span class="ent-badge bg-primary text-white">{{ $jrn->farm_jurnal_tipe }}</span></td>
                        <td class="font-mono-code">{{ $jrn->farm_jurnal_ref_code }}</td>
                        <td class="text-start">{{ $jrn->farm_jurnal_deskripsi }}</td>
                        <td class="text-end font-mono-code fw-bold">Rp {{ number_format($jrn->farm_total_debit, 0, ',', '.') }}</td>
                        <td class="text-end font-mono-code fw-bold">Rp {{ number_format($jrn->farm_total_kredit, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-muted py-3 fw-bold">Belum ada jurnal faktur atau pembayaran yang tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let currentGrnData = null;

    function initCoaSelect2() {
        const initNow = () => {
            $('.select2-coa').each(function() {
                const $el = $(this);
                if ($el.hasClass('select2-hidden-accessible')) {
                    $el.select2('destroy');
                }
                $el.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: '-- Pilih No. COA --',
                    allowClear: true
                });
            });
        };

        if (window.jQuery && $.fn.select2) {
            initNow();
        } else if (window.jQuery) {
            const s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            s.onload = initNow;
            document.head.appendChild(s);
        }
    }

    function getSelectedCoaInfo(selector) {
        const val = ($(selector).val() || '').trim();
        const opt = $(selector).find('option:selected');
        const name = (opt.data('coa-name') || '').toString().trim();
        return {
            code: val,
            name: name
        };
    }

    function parseAngkaId(val) {
        if (val === null || val === undefined) return 0;
        let str = String(val).trim();
        if (str === '') return 0;

        str = str.replace(/[^\d.,-]/g, '');
        if (str === '' || str === '-') return 0;

        if (str.includes(',')) {
            const parts = str.split(',');
            const intPart = parts[0].replace(/\./g, '') || '0';
            const decPart = parts.slice(1).join('').replace(/\./g, '');
            const num = parseFloat(`${intPart}.${decPart}`);
            return Number.isNaN(num) ? 0 : num;
        }

        if (str.includes('.')) {
            const dotParts = str.split('.');
            const lastSeg = dotParts[dotParts.length - 1];
            if (dotParts.length === 2 && lastSeg.length > 0 && lastSeg.length <= 2) {
                const intPart = dotParts[0].replace(/\./g, '') || '0';
                const num = parseFloat(`${intPart}.${lastSeg}`);
                return Number.isNaN(num) ? 0 : num;
            }
            const num = parseFloat(str.replace(/\./g, ''));
            return Number.isNaN(num) ? 0 : num;
        }

        const num = parseFloat(str);
        return Number.isNaN(num) ? 0 : num;
    }

    function formatRibuanId(val) {
        const num = Math.max(0, parseAngkaId(val));
        return num.toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });
    }

    function formatInputSeparator(el) {
        const raw = $(el).val();
        const clean = raw.replace(/[^\d,]/g, '');
        if (!clean) {
            $(el).val('');
            return;
        }

        const parts = clean.split(',');
        const intDigits = (parts[0] || '0').replace(/^0+(?=\d)/, '') || '0';
        const formattedInt = Number(intDigits).toLocaleString('id-ID');
        const decPart = parts.length > 1 ? ',' + parts.slice(1).join('').replace(/,/g, '') : '';

        $(el).val(formattedInt + decPart);
    }

    function rupiah(val) {
        return 'Rp ' + (parseFloat(val) || 0).toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });
    }

    function hitungUlangFaktur() {
        let subtotalNetto = 0;

        $('#tbodyFakturItem tr.item-faktur-row').each(function() {
            const qty = parseAngkaId($(this).find('.f-qty').val());
            const harga = parseAngkaId($(this).find('.f-harga').val());
            const diskon = parseAngkaId($(this).find('.f-diskon').val());
            const sub = Math.max(0, (qty * harga) - diskon);

            $(this).find('.f-subtotal-text').text(rupiah(sub));
            subtotalNetto += sub;
        });

        const diskonGlobal = parseAngkaId($('#diskonGlobal').val());
        const dpp = Math.max(0, subtotalNetto - diskonGlobal);
        const ppnPersen = parseAngkaId($('#ppnPersen').val());
        const ppnNominal = dpp * (ppnPersen / 100);
        const grandTotal = dpp + ppnNominal;

        $('#lblSubtotalFaktur').text(rupiah(subtotalNetto));
        $('#lblPpnFaktur').text(rupiah(ppnNominal));
        $('#lblGrandTotalFaktur').text(rupiah(grandTotal));
    }

    function cariGRN() {
        const kode = ($('#kodeGRN').val() || '').trim();
        if (!kode) {
            Swal.fire('Perhatian', 'Masukkan Nomor GRN atau Nomor PO terlebih dahulu.', 'warning');
            return;
        }

        $.ajax({
            url: "{{ route('faktur_cari_grn') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                kode_grn: kode
            },
            success: function(res) {
                currentGrnData = res.grn;
                $('#kodeGRN').val(res.grn.farm_grn_code);
                $('#supplierFaktur').val(res.grn.farm_supplier_name);
                $('#badgeGrnRef').text('GRN: ' + res.grn.farm_grn_code + ' | PO: ' + res.grn.farm_po_code);

                const tbody = $('#tbodyFakturItem');
                tbody.empty();

                (res.details || []).forEach((d, idx) => {
                    const qty = parseInt(d.farm_grn_qty_terima, 10) || 0;
                    const harga = parseFloat(d.harga_satuan_po) || 0;
                    const sub = qty * harga;

                    tbody.append(`
                        <tr class="item-faktur-row"
                            data-code="${d.farm_data_obat_code}"
                            data-name="${d.farm_data_obat_name}"
                            data-batch="${d.farm_grn_batch_no || ''}"
                            data-exp="${d.farm_grn_exp_date || ''}"
                            data-satuan="${d.farm_grn_satuan || 'PCS'}">
                            <td class="font-mono-code fw-bold">${idx + 1}</td>
                            <td class="font-mono-code fw-bold">${d.farm_data_obat_code}</td>
                            <td class="text-start fw-bold">${d.farm_data_obat_name}</td>
                            <td class="font-mono-code small">${d.farm_grn_batch_no || '-'} / ${d.farm_grn_exp_date || '-'}</td>
                            <td><input type="number" class="form-control ent-input font-mono-code text-center f-qty" value="${qty}" min="1"></td>
                            <td class="font-mono-code">${d.farm_grn_satuan || 'PCS'}</td>
                            <td><input type="number" class="form-control ent-input font-mono-code text-end f-harga" value="${harga}" min="0" step="0.01"></td>
                            <td><input type="number" class="form-control ent-input font-mono-code text-end f-diskon" value="0" min="0" step="0.01"></td>
                            <td class="text-end fw-bold font-mono-code f-subtotal-text">${rupiah(sub)}</td>
                        </tr>
                    `);
                });

                hitungUlangFaktur();
            },
            error: function(xhr) {
                const msg = xhr.responseJSON?.message || 'Data GRN tidak ditemukan.';
                Swal.fire(xhr.status === 409 ? 'Sudah Difakturkan' : 'Tidak Ditemukan', msg, xhr.status === 409 ? 'warning' : 'error');
            }
        });
    }

    $('#kodeGRN').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            cariGRN();
        }
    });
    $('#btnCariGRN').on('click', cariGRN);

    $('#diskonGlobal').on('input', function() {
        formatInputSeparator(this);
        hitungUlangFaktur();
    });

    $('#diskonGlobal').on('blur', function() {
        $(this).val(formatRibuanId($(this).val()));
        hitungUlangFaktur();
    });

    $('#nominalBayar').on('input', function() {
        formatInputSeparator(this);
    });

    $('#nominalBayar').on('blur', function() {
        if ($(this).val() !== '') {
            $(this).val(formatRibuanId($(this).val()));
        }
    });

    $(document).on('input', '.f-qty, .f-harga, .f-diskon, #ppnPersen', hitungUlangFaktur);

    $('#topDays, #tglFaktur').on('change', function() {
        const tgl = $('#tglFaktur').val();
        const top = parseInt($('#topDays').val(), 10) || 0;
        if (tgl) {
            const dt = new Date(tgl + 'T00:00:00');
            dt.setDate(dt.getDate() + top);
            $('#tglJatuhTempo').val(dt.toISOString().slice(0, 10));
        }
    });

    $('#formFaktur').on('submit', function(e) {
        e.preventDefault();
        if (!currentGrnData) {
            Swal.fire('Perhatian', 'Cari dan muat data GRN terlebih dahulu.', 'warning');
            return;
        }

        const coaDeb = getSelectedCoaInfo('#coaFakturDebit');
        const coaKre = getSelectedCoaInfo('#coaFakturKredit');
        if (!coaDeb.code || !coaKre.code) {
            Swal.fire('Perhatian', 'Pilih COA Debit dan COA Kredit terlebih dahulu.', 'warning');
            return;
        }

        const items = [];
        $('#tbodyFakturItem tr.item-faktur-row').each(function() {
            items.push({
                obat_code: $(this).data('code'),
                obat_name: $(this).data('name'),
                batch_no: $(this).data('batch'),
                exp_date: $(this).data('exp'),
                satuan: $(this).data('satuan'),
                qty: $(this).find('.f-qty').val(),
                harga: $(this).find('.f-harga').val(),
                diskon: $(this).find('.f-diskon').val(),
            });
        });

        $.ajax({
            url: "{{ route('faktur_pembelian_store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                no_faktur: $('#noFaktur').val().trim(),
                grn_code: currentGrnData.farm_grn_code,
                po_code: currentGrnData.farm_po_code,
                supplier: $('#supplierFaktur').val().trim(),
                tgl_faktur: $('#tglFaktur').val(),
                top_days: $('#topDays').val(),
                tgl_jatuh_tempo: $('#tglJatuhTempo').val(),
                coa_debit_code: coaDeb.code,
                coa_debit_name: coaDeb.name,
                coa_kredit_code: coaKre.code,
                coa_kredit_name: coaKre.name,
                diskon_global: parseAngkaId($('#diskonGlobal').val()),
                ppn_persen: $('#ppnPersen').val(),
                items: items
            },
            success: function(res) {
                Swal.fire({
                        icon: 'success',
                        title: 'Faktur Terbit',
                        text: res.message,
                        timer: 1600,
                        showConfirmButton: false
                    })
                    .then(() => location.reload());
            },
            error: function(xhr) {
                Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menerbitkan faktur.', 'error');
            }
        });
    });

    function cariTagihan() {
        const noFaktur = ($('#bayarNoFaktur').val() || '').trim();
        if (!noFaktur) return;

        $.ajax({
            url: "{{ route('faktur_cari_tagihan') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                no_faktur: noFaktur
            },
            success: function(res) {
                const f = res.faktur;
                $('#bayarSupplier').val(f.farm_supplier_name);
                $('#bayarSisaFaktur').val(rupiah(f.farm_faktur_sisa));
                $('#bayarSisaRaw').val(f.farm_faktur_sisa);
                $('#nominalBayar').val(formatRibuanId(f.farm_faktur_sisa));
            },
            error: function(xhr) {
                Swal.fire('Tidak Ditemukan', xhr.responseJSON?.message || 'Faktur tidak ditemukan.', 'error');
            }
        });
    }

    $('#bayarNoFaktur').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            cariTagihan();
        }
    });
    $('#btnCariTagihan').on('click', cariTagihan);

    $('#formBayarFaktur').on('submit', function(e) {
        e.preventDefault();
        const coaDeb = getSelectedCoaInfo('#coaBayarDebit');
        const coaKre = getSelectedCoaInfo('#coaBayarKredit');
        if (!coaDeb.code || !coaKre.code) {
            Swal.fire('Perhatian', 'Pilih COA Debit dan COA Kredit pembayaran terlebih dahulu.', 'warning');
            return;
        }

        const nominalBayar = parseAngkaId($('#nominalBayar').val());
        const sisaTagihan = parseFloat($('#bayarSisaRaw').val()) || 0;
        if (nominalBayar <= 0) {
            Swal.fire('Perhatian', 'Nominal bayar harus lebih dari 0.', 'warning');
            return;
        }
        if (sisaTagihan > 0 && nominalBayar > sisaTagihan) {
            Swal.fire('Perhatian', 'Nominal bayar tidak boleh melebihi sisa tagihan faktur (' + rupiah(sisaTagihan) + ').', 'warning');
            return;
        }

        const btnBayar = $('#btnSimpanBayar');
        btnBayar.prop('disabled', true);

        $.ajax({
            url: "{{ route('faktur_pembayaran_store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                no_faktur: $('#bayarNoFaktur').val().trim(),
                tgl_bayar: $('#tglBayar').val(),
                metode_bayar: $('#metodeBayar').val(),
                coa_debit_code: coaDeb.code,
                coa_debit_name: coaDeb.name,
                coa_kredit_code: coaKre.code,
                coa_kredit_name: coaKre.name,
                akun_kas: ($('#akunKas').val() || '').trim() || coaKre.name,
                no_ref_bank: $('#noRefBayar').val().trim(),
                nominal_bayar: nominalBayar,
                catatan: $('#catatanBayar').val().trim(),
            },
            success: function(res) {
                Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran & Jurnal Tercatat',
                        text: res.message,
                        timer: 1800,
                        showConfirmButton: false
                    })
                    .then(() => location.reload());
            },
            error: function(xhr) {
                btnBayar.prop('disabled', false);
                Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan pembayaran.', 'error');
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        initCoaSelect2();
        $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function() {
            initCoaSelect2();
        });
    });
</script>
@endsection
