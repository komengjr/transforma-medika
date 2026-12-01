@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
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

    .ent-table-surface {
        background-color: var(--ent-surface);
        color: var(--ent-text);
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
        letter-spacing: 0.01em;
        cursor: pointer;
        font-size: 0.8rem;
    }

    .ent-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover:not(:disabled) {
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        color: #ffffff;
    }

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover:not(:disabled) {
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    .ent-btn-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.22);
    }

    .ent-btn-warning:hover:not(:disabled) {
        box-shadow: 0 6px 16px rgba(217, 119, 6, 0.32);
        color: #ffffff;
    }

    .ent-form-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color, #64748b);
        margin-bottom: 5px;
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

    .ent-form .form-control,
    .ent-form .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--ent-text) !important;
        background-color: var(--ent-surface) !important;
        font-size: 0.82rem !important;
        padding: 8px 12px !important;
        transition: all 0.2s ease;
    }

    .ent-form .form-control:not(textarea),
    .ent-form .form-select {
        height: 40px !important;
    }

    .ent-form .form-control:focus,
    .ent-form .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-form .form-control[readonly] {
        background-color: rgba(79, 70, 229, 0.06) !important;
    }

    .select2-container--bootstrap-5 {
        width: 100% !important;
    }

    .ent-form .select2-container--bootstrap-5 .select2-selection--single {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--ent-text) !important;
        background-color: var(--ent-surface) !important;
        padding: 6px 34px 6px 12px !important;
        font-size: 0.82rem !important;
        height: 40px !important;
        min-height: 40px !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection--single,
    .select2-container--bootstrap-5.select2-container--open .select2-selection--single {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        padding: 0 !important;
        line-height: 1.25 !important;
        color: var(--ent-text) !important;
        font-weight: 600 !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        background-color: var(--ent-surface) !important;
        color: var(--ent-text) !important;
        box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.18) !important;
        overflow: hidden;
        z-index: 1075;
    }

    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 8px !important;
        background-color: var(--ent-surface) !important;
        color: var(--ent-text) !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        padding: 6px 10px !important;
    }

    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--ent-indigo) !important;
        outline: none;
        box-shadow: 0 0 0 2.5px rgba(79, 70, 229, 0.15) !important;
    }

    .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        padding: 8px 12px !important;
        color: var(--ent-text) !important;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: var(--ent-indigo) !important;
        color: #ffffff !important;
    }

    .select2-container--bootstrap-5 .select2-results__option[aria-selected="true"] {
        background-color: rgba(79, 70, 229, 0.14) !important;
        color: var(--ent-indigo) !important;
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

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--ent-text) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 11px 12px;
        letter-spacing: 0.04em;
    }

    .table-custom tbody tr {
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.05) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--ent-text) !important;
        padding: 9px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .jurnal-group-header td {
        background-color: rgba(79, 70, 229, 0.08) !important;
    }

    .jurnal-spacer td {
        padding: 3px !important;
        background-color: rgba(79, 70, 229, 0.02) !important;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--ent-surface) !important;
        color: var(--ent-text);
        overflow: hidden;
    }

    .ent-modal-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .print-card,
        .ent-card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection

@section('content')
<!-- HERO BANNER HEADER -->
<div class="row mb-3 no-print">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-pills fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-calculator me-1"></i> {{ env('APP_LABEL', 'FARMASI') }} ACCOUNTING
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Jurnal Umum Farmasi</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: white;">Jurnal Umum Farmasi</h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Pencatatan dan rekapitulasi jurnal double-entry farmasi (FAKTUR_BELI, BAYAR_FAKTUR, GRN_MASUK, PENJUALAN, PENYESUAIAN).</p>
                        </div>
                    </div>

                    <div class="col-lg-4 d-flex align-items-center justify-content-lg-end gap-2">
                        <button type="button" onclick="openInputJurnalModal()" class="btn ent-btn ent-btn-success px-3 py-2">
                            <i class="fas fa-plus-circle me-1"></i> Buat Jurnal Umum
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTER PERIODE, TIPE & PENCARIAN -->
<div class="ent-card ent-table-surface p-3 p-md-4 mb-3 no-print">
    <div class="row g-3 align-items-end ent-form">
        <div class="col-md-2">
            <label class="form-label ent-form-label">Tanggal Mulai</label>
            <input type="date" id="filter-tgl-mulai" class="form-control font-mono-code" value="{{ date('Y-m-01') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label ent-form-label">Tanggal Selesai</label>
            <input type="date" id="filter-tgl-selesai" class="form-control font-mono-code" value="{{ date('Y-m-t') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label ent-form-label">Tipe Jurnal</label>
            <select id="filter-tipe" class="form-select">
                <option value="">Semua Tipe</option>
                <option value="FAKTUR_BELI">FAKTUR_BELI</option>
                <option value="BAYAR_FAKTUR">BAYAR_FAKTUR</option>
                <option value="GRN_MASUK">GRN_MASUK</option>
                <option value="PENJUALAN">PENJUALAN</option>
                <option value="PENYESUAIAN">PENYESUAIAN</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label ent-form-label">Cari No. Jurnal / Ref / Akun / Deskripsi</label>
            <input type="text" id="filter-keyword" class="form-control" placeholder="Ketik kode jurnal, no ref, akun COA, atau deskripsi...">
        </div>
        <div class="col-md-2">
            <button type="button" onclick="loadJurnalUmumFarmasi()" class="btn ent-btn ent-btn-primary w-100 py-2">
                <i class="fas fa-sync-alt me-1"></i> Tampilkan
            </button>
        </div>
    </div>
</div>

<!-- AREA KONTEN JURNAL UMUM -->
<div class="ent-card ent-table-surface mb-3 p-3 p-md-4 print-card" id="area-print-jurnal">
    <div id="konten-jurnal-dinamis"></div>
</div>

<!-- MODAL BUAT JURNAL UMUM FARMASI -->
<div class="modal fade no-print" id="modalInputJurnal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modal-ent-content">
            <div class="ent-modal-banner py-3 px-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="ent-badge mb-1" style="background: rgba(16, 185, 129, 0.22); border: 1px solid rgba(16, 185, 129, 0.45); color: #6ee7b7; font-size: 0.62rem;">
                        <i class="fas fa-book-medical me-1"></i> ENTRY JURNAL DOUBLE-ENTRY FARMASI
                    </span>
                    <h5 class="modal-title fw-bold text-white mb-0">Input Transaksi Jurnal Umum Farmasi</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 ent-form">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">Tanggal Jurnal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control font-mono-code" id="in_jurnal_tgl" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">Tipe Jurnal</label>
                        <select class="form-select" id="in_jurnal_tipe">
                            <option value="PENYESUAIAN">PENYESUAIAN</option>
                            <option value="FAKTUR_BELI">FAKTUR_BELI</option>
                            <option value="BAYAR_FAKTUR">BAYAR_FAKTUR</option>
                            <option value="GRN_MASUK">GRN_MASUK</option>
                            <option value="PENJUALAN">PENJUALAN</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">No. Referensi (Faktur/GRN/Bayar)</label>
                        <input type="text" class="form-control font-mono-code" id="in_jurnal_ref_code" placeholder="Opsional">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">No. Jurnal (Opsional / Auto)</label>
                        <input type="text" class="form-control font-mono-code" id="in_jurnal_no_bukti" placeholder="JRN-YYYYMMDD-XXX">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label ent-form-label">Deskripsi / Keterangan Jurnal <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="in_jurnal_keterangan" placeholder="Contoh: Penyesuaian stok obat / retur supplier / beban farmasi..." required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <h6 class="fw-bold mb-0 small text-uppercase">
                        <i class="fas fa-list-check me-2 text-success"></i>Rincian Baris Akun (Debit &amp; Kredit)
                    </h6>
                    <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3 py-1" onclick="tambahBarisJurnal('#tbody-input-jurnal', '#modalInputJurnal', 'in')">
                        <i class="fas fa-plus me-1"></i> Tambah Baris Akun
                    </button>
                </div>

                <div class="table-responsive rounded-3 mb-3" style="border: 1px solid var(--ent-grid-border);">
                    <table class="table table-custom align-middle mb-0 w-100">
                        <thead>
                            <tr>
                                <th style="width: 44%;">Akun Rekening (COA)</th>
                                <th style="width: 24%;" class="text-end">Debit (Rp)</th>
                                <th style="width: 24%;" class="text-end">Kredit (Rp)</th>
                                <th style="width: 8%;" class="text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-input-jurnal"></tbody>
                        <tfoot>
                            <tr style="background-color: rgba(79, 70, 229, 0.08);">
                                <td class="fw-bold text-uppercase text-end">Total Debit &amp; Kredit :</td>
                                <td class="text-end fw-bold text-success font-mono-code" id="in-total-debit">Rp 0</td>
                                <td class="text-end fw-bold text-danger font-mono-code" id="in-total-kredit">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div id="in-balance-indicator" class="alert py-2 px-3 small fw-bold mb-0 text-center rounded-3">
                    Menghitung keseimbangan jurnal...
                </div>
            </div>
            <div class="modal-footer px-4 py-3" style="background-color: rgba(79, 70, 229, 0.05); border-top: 1px solid var(--ent-grid-border);">
                <button type="button" class="btn ent-btn btn-secondary px-3 py-2" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn ent-btn ent-btn-success px-4 py-2" id="btn-simpan-jurnal-baru" onclick="simpanJurnalBaru()" disabled>
                    <i class="fas fa-save me-1"></i> Simpan Jurnal Umum
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT / KOREKSI JURNAL UMUM FARMASI -->
<div class="modal fade no-print" id="modalEditJurnal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modal-ent-content">
            <div class="ent-modal-banner py-3 px-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="ent-badge mb-1" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc; font-size: 0.62rem;">
                        <i class="fas fa-edit me-1"></i> KOREKSI JURNAL DOUBLE-ENTRY FARMASI
                    </span>
                    <h5 class="modal-title fw-bold text-white mb-0">Edit Transaksi Jurnal Umum</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 ent-form">
                <input type="hidden" id="edit_jurnal_no_bukti_lama">

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">Nomor Jurnal</label>
                        <input type="text" class="form-control fw-bold text-primary font-mono-code" id="edit_jurnal_no_bukti" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">Tanggal Jurnal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control font-mono-code" id="edit_jurnal_tgl" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">Tipe Jurnal</label>
                        <select class="form-select" id="edit_jurnal_tipe">
                            <option value="PENYESUAIAN">PENYESUAIAN</option>
                            <option value="FAKTUR_BELI">FAKTUR_BELI</option>
                            <option value="BAYAR_FAKTUR">BAYAR_FAKTUR</option>
                            <option value="GRN_MASUK">GRN_MASUK</option>
                            <option value="PENJUALAN">PENJUALAN</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label ent-form-label">No. Referensi</label>
                        <input type="text" class="form-control font-mono-code" id="edit_jurnal_ref_code">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label ent-form-label">Deskripsi / Keterangan Jurnal <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_jurnal_keterangan" placeholder="Keterangan jurnal..." required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0 small text-uppercase">
                        <i class="fas fa-list-ul me-2 text-primary"></i>Rincian Baris Akun (Debit &amp; Kredit)
                    </h6>
                    <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3 py-1" onclick="tambahBarisJurnal('#tbody-edit-jurnal', '#modalEditJurnal', 'edit')">
                        <i class="fas fa-plus me-1"></i> Tambah Baris Akun
                    </button>
                </div>

                <div class="table-responsive rounded-3 mb-3" style="border: 1px solid var(--ent-grid-border);">
                    <table class="table table-custom align-middle mb-0 w-100">
                        <thead>
                            <tr>
                                <th style="width: 44%;">Akun Rekening (COA)</th>
                                <th style="width: 24%;" class="text-end">Debit (Rp)</th>
                                <th style="width: 24%;" class="text-end">Kredit (Rp)</th>
                                <th style="width: 8%;" class="text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-edit-jurnal"></tbody>
                        <tfoot>
                            <tr style="background-color: rgba(79, 70, 229, 0.08);">
                                <td class="fw-bold text-uppercase text-end">Total Debit &amp; Kredit :</td>
                                <td class="text-end fw-bold text-success font-mono-code" id="edit-total-debit">Rp 0</td>
                                <td class="text-end fw-bold text-danger font-mono-code" id="edit-total-kredit">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div id="edit-balance-indicator" class="alert py-2 px-3 small fw-bold mb-0 text-center rounded-3">
                    Menghitung keseimbangan jurnal...
                </div>
            </div>
            <div class="modal-footer px-4 py-3" style="background-color: rgba(79, 70, 229, 0.05); border-top: 1px solid var(--ent-grid-border);">
                <button type="button" class="btn ent-btn btn-secondary px-3 py-2" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn ent-btn ent-btn-success px-4 py-2" id="btn-simpan-koreksi-jurnal" onclick="simpanKoreksiJurnal()">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan Jurnal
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
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let cachedGroupedJurnal = {};
    let modalInputJurnalInstance = null;
    let modalEditJurnalInstance = null;
    const daftarCoaMaster = @json($coa ?? []);

    function runWhenSelect2Ready(callback) {
        if (window.jQuery && $.fn.select2) {
            callback();
            return;
        }
        const loadSelect2 = () => {
            const s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            s.onload = callback;
            document.head.appendChild(s);
        };
        if (!window.jQuery) {
            const jq = document.createElement('script');
            jq.src = 'https://code.jquery.com/jquery-3.7.1.min.js';
            jq.onload = loadSelect2;
            document.head.appendChild(jq);
        } else {
            loadSelect2();
        }
    }

    function initSelect2OnElement(selectorOrEl, dropdownParentSelector = null, allowClear = true) {
        if (!(window.jQuery && $.fn.select2)) return;
        $(selectorOrEl).each(function() {
            const $el = $(this);
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            const opts = {
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: '-- Pilih Akun COA --',
                allowClear: allowClear,
                language: {
                    noResults: function() {
                        return 'Akun tidak ditemukan';
                    },
                    searching: function() {
                        return 'Mencari...';
                    }
                }
            };
            if (dropdownParentSelector) {
                opts.dropdownParent = $(dropdownParentSelector);
            }
            $el.select2(opts);
        });
    }

    function buildCoaOptionsHtml(selectedCode = '') {
        let options = `<option value="">-- Pilih Akun COA --</option>`;
        (daftarCoaMaster || []).forEach(c => {
            const isSelected = String(c.coa_code) === String(selectedCode) ? 'selected' : '';
            options += `<option value="${c.coa_code}" ${isSelected}>[${c.coa_code}] ${c.coa_name}</option>`;
        });
        return options;
    }

    function formatRupiahInput(rawValue) {
        if (rawValue === null || rawValue === undefined) return '0';
        let str = String(rawValue).trim();
        if (str === '') return '0';
        str = str.replace(/[^\d.,]/g, '');
        if (str === '') return '0';

        let parts = str.split(',');
        let intPart = parts[0].replace(/\./g, '');
        let decPart = parts.length > 1 ? parts.slice(1).join('').replace(/\./g, '') : '';

        if (parts.length === 1 && str.includes('.')) {
            const dotParts = str.split('.');
            const lastSeg = dotParts[dotParts.length - 1];
            if (dotParts.length === 2 && lastSeg.length > 0 && lastSeg.length <= 2) {
                intPart = dotParts[0].replace(/\./g, '');
                decPart = lastSeg;
            } else {
                intPart = str.replace(/\./g, '');
                decPart = '';
            }
        }

        intPart = intPart.replace(/^0+(?=\d)/, '');
        if (intPart === '') intPart = '0';

        const formattedInt = Number(intPart).toLocaleString('id-ID');
        return decPart !== '' ? `${formattedInt},${decPart}` : formattedInt;
    }

    function parseRupiahNumber(formattedValue) {
        if (formattedValue === null || formattedValue === undefined) return 0;
        let str = String(formattedValue).trim();
        if (str === '') return 0;
        str = str.replace(/[^\d.,]/g, '');
        if (str === '') return 0;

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

    function formatNominalDisplay(num) {
        return Number(num || 0).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    }

    function tambahBarisJurnal(tbodySelector, modalSelector, prefix, detail = null) {
        const tbody = document.querySelector(tbodySelector);
        const tr = document.createElement('tr');
        const idVal = detail && detail.id ? detail.id : '';
        const coaCode = detail ? detail.coa_code : '';
        const debitVal = detail ? Number(detail.debit || 0) : 0;
        const kreditVal = detail ? Number(detail.kredit || 0) : 0;

        tr.innerHTML = `
            <td>
                <input type="hidden" class="${prefix}-row-id" value="${idVal}">
                <select class="form-select ${prefix}-row-coa" required>
                    ${buildCoaOptionsHtml(coaCode)}
                </select>
            </td>
            <td>
                <input type="text" inputmode="decimal" class="form-control text-end font-mono-code ${prefix}-row-debit" value="${formatNominalDisplay(debitVal)}" oninput="onInputJurnalNominal(this, 'debit', '${tbodySelector}', '${prefix}')">
            </td>
            <td>
                <input type="text" inputmode="decimal" class="form-control text-end font-mono-code ${prefix}-row-kredit" value="${formatNominalDisplay(kreditVal)}" oninput="onInputJurnalNominal(this, 'kredit', '${tbodySelector}', '${prefix}')">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm ent-btn btn-outline-danger py-1 px-2" onclick="hapusBarisJurnal(this, '${tbodySelector}', '${prefix}')" title="Hapus Baris">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        runWhenSelect2Ready(() => initSelect2OnElement(tr.querySelector(`.${prefix}-row-coa`), modalSelector, true));
        hitungTotalJurnal(tbodySelector, prefix);
    }

    function onInputJurnalNominal(inputEl, tipe, tbodySelector, prefix) {
        const formatted = formatRupiahInput(inputEl.value);
        inputEl.value = formatted;
        const row = inputEl.closest('tr');
        const val = parseRupiahNumber(formatted);
        if (val > 0) {
            if (tipe === 'debit') row.querySelector(`.${prefix}-row-kredit`).value = '0';
            else row.querySelector(`.${prefix}-row-debit`).value = '0';
        }
        hitungTotalJurnal(tbodySelector, prefix);
    }

    function hapusBarisJurnal(btn, tbodySelector, prefix) {
        const tbody = document.querySelector(tbodySelector);
        if (tbody.querySelectorAll('tr').length <= 2) {
            Swal.fire('Minimal 2 Baris', 'Transaksi double-entry minimal memiliki 2 baris akun (Debit dan Kredit).', 'warning');
            return;
        }
        const tr = btn.closest('tr');
        if (window.jQuery && $.fn.select2) {
            const $sel = $(tr).find(`.${prefix}-row-coa`);
            if ($sel.hasClass('select2-hidden-accessible')) $sel.select2('destroy');
        }
        tr.remove();
        hitungTotalJurnal(tbodySelector, prefix);
    }

    function hitungTotalJurnal(tbodySelector, prefix) {
        let totalDebit = 0;
        let totalKredit = 0;
        document.querySelectorAll(`${tbodySelector} tr`).forEach(row => {
            totalDebit += parseRupiahNumber(row.querySelector(`.${prefix}-row-debit`).value);
            totalKredit += parseRupiahNumber(row.querySelector(`.${prefix}-row-kredit`).value);
        });

        document.getElementById(`${prefix}-total-debit`).textContent = 'Rp ' + formatNominalDisplay(totalDebit);
        document.getElementById(`${prefix}-total-kredit`).textContent = 'Rp ' + formatNominalDisplay(totalKredit);

        const indicator = document.getElementById(`${prefix}-balance-indicator`);
        const btnSave = document.getElementById(prefix === 'in' ? 'btn-simpan-jurnal-baru' : 'btn-simpan-koreksi-jurnal');
        const isBalanced = totalDebit > 0 && Math.abs(totalDebit - totalKredit) < 0.01;

        if (isBalanced) {
            indicator.className = 'alert alert-success py-2 px-3 small fw-bold mb-0 text-center rounded-3';
            indicator.innerHTML = `<i class="fas fa-check-circle me-1"></i> JURNAL SEIMBANG (BALANCE) — Rp ${formatNominalDisplay(totalDebit)}`;
            if (btnSave) btnSave.disabled = false;
        } else if (totalDebit === 0 && totalKredit === 0 && prefix === 'in') {
            indicator.className = 'alert alert-secondary py-2 px-3 small fw-bold mb-0 text-center rounded-3';
            indicator.innerHTML = `<i class="fas fa-info-circle me-1"></i> Silakan masukkan nominal Debit dan Kredit jurnal.`;
            if (btnSave) btnSave.disabled = true;
        } else {
            const selisih = Math.abs(totalDebit - totalKredit);
            indicator.className = 'alert alert-danger py-2 px-3 small fw-bold mb-0 text-center rounded-3';
            indicator.innerHTML = `<i class="fas fa-exclamation-triangle me-1"></i> TIDAK SEIMBANG (UNBALANCED) — Selisih: Rp ${formatNominalDisplay(selisih)}`;
            if (btnSave) btnSave.disabled = true;
        }
    }

    function openInputJurnalModal() {
        document.getElementById('in_jurnal_tgl').value = '{{ date("Y-m-d") }}';
        document.getElementById('in_jurnal_tipe').value = 'PENYESUAIAN';
        document.getElementById('in_jurnal_ref_code').value = '';
        document.getElementById('in_jurnal_no_bukti').value = '';
        document.getElementById('in_jurnal_keterangan').value = '';
        document.getElementById('tbody-input-jurnal').innerHTML = '';

        tambahBarisJurnal('#tbody-input-jurnal', '#modalInputJurnal', 'in');
        tambahBarisJurnal('#tbody-input-jurnal', '#modalInputJurnal', 'in');
        hitungTotalJurnal('#tbody-input-jurnal', 'in');

        if (!modalInputJurnalInstance) {
            modalInputJurnalInstance = new bootstrap.Modal(document.getElementById('modalInputJurnal'));
        }
        modalInputJurnalInstance.show();
    }

    function simpanJurnalBaru() {
        const tanggal = document.getElementById('in_jurnal_tgl').value;
        const tipe = document.getElementById('in_jurnal_tipe').value;
        const refCode = document.getElementById('in_jurnal_ref_code').value.trim();
        const noBukti = document.getElementById('in_jurnal_no_bukti').value.trim();
        const keterangan = document.getElementById('in_jurnal_keterangan').value.trim();

        if (!tanggal || !keterangan) {
            Swal.fire('Form Belum Lengkap', 'Tanggal dan deskripsi jurnal wajib diisi.', 'warning');
            return;
        }

        const details = [];
        let validRows = true;
        document.querySelectorAll('#tbody-input-jurnal tr').forEach(row => {
            const coaCode = row.querySelector('.in-row-coa').value;
            const debit = parseRupiahNumber(row.querySelector('.in-row-debit').value);
            const kredit = parseRupiahNumber(row.querySelector('.in-row-kredit').value);
            if (!coaCode || (debit === 0 && kredit === 0)) validRows = false;
            details.push({ coa_code: coaCode, jurnal_debit: debit, jurnal_kredit: kredit });
        });

        if (!validRows) {
            Swal.fire('Baris Tidak Valid', 'Pastikan setiap baris memiliki Akun COA dan nominal Debit atau Kredit lebih dari 0.', 'warning');
            return;
        }

        Swal.fire({ title: 'Menyimpan Jurnal...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        fetch(`{{ url('farmasi/manajemen/jurnal-umum/store') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                jurnal_tgl: tanggal,
                jurnal_tipe: tipe,
                jurnal_ref_code: refCode || null,
                jurnal_no_bukti: noBukti || null,
                jurnal_keterangan: keterangan,
                details: details
            })
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal menyimpan jurnal umum.');
            return data;
        })
        .then(res => {
            Swal.fire('Berhasil!', res.message || 'Jurnal umum farmasi berhasil disimpan.', 'success').then(() => {
                if (modalInputJurnalInstance) modalInputJurnalInstance.hide();
                loadJurnalUmumFarmasi();
            });
        })
        .catch(err => Swal.fire('Gagal Menyimpan', err.message, 'error'));
    }

    function openEditJurnalModal(noBukti) {
        const jurnal = cachedGroupedJurnal[noBukti];
        if (!jurnal) {
            Swal.fire('Perhatian', 'Data transaksi jurnal tidak ditemukan.', 'warning');
            return;
        }

        document.getElementById('edit_jurnal_no_bukti_lama').value = noBukti;
        document.getElementById('edit_jurnal_no_bukti').value = noBukti;
        document.getElementById('edit_jurnal_tgl').value = jurnal.tanggal;
        document.getElementById('edit_jurnal_tipe').value = jurnal.tipe || 'PENYESUAIAN';
        document.getElementById('edit_jurnal_ref_code').value = jurnal.ref_code || '';
        document.getElementById('edit_jurnal_keterangan').value = jurnal.keterangan || '';

        const tbody = document.getElementById('tbody-edit-jurnal');
        tbody.innerHTML = '';
        jurnal.details.forEach(detail => tambahBarisJurnal('#tbody-edit-jurnal', '#modalEditJurnal', 'edit', detail));
        hitungTotalJurnal('#tbody-edit-jurnal', 'edit');

        if (!modalEditJurnalInstance) {
            modalEditJurnalInstance = new bootstrap.Modal(document.getElementById('modalEditJurnal'));
        }
        modalEditJurnalInstance.show();
    }

    function simpanKoreksiJurnal() {
        const noBukti = document.getElementById('edit_jurnal_no_bukti').value;
        const tanggal = document.getElementById('edit_jurnal_tgl').value;
        const tipe = document.getElementById('edit_jurnal_tipe').value;
        const refCode = document.getElementById('edit_jurnal_ref_code').value.trim();
        const keterangan = document.getElementById('edit_jurnal_keterangan').value.trim();

        if (!tanggal || !keterangan) {
            Swal.fire('Form Belum Lengkap', 'Tanggal dan deskripsi jurnal wajib diisi.', 'warning');
            return;
        }

        const details = [];
        let validRows = true;
        document.querySelectorAll('#tbody-edit-jurnal tr').forEach(row => {
            const id = row.querySelector('.edit-row-id').value;
            const coaCode = row.querySelector('.edit-row-coa').value;
            const debit = parseRupiahNumber(row.querySelector('.edit-row-debit').value);
            const kredit = parseRupiahNumber(row.querySelector('.edit-row-kredit').value);
            if (!coaCode || (debit === 0 && kredit === 0)) validRows = false;
            details.push({ id: id, coa_code: coaCode, jurnal_debit: debit, jurnal_kredit: kredit });
        });

        if (!validRows) {
            Swal.fire('Baris Tidak Valid', 'Pastikan setiap baris memiliki Akun COA dan nominal Debit atau Kredit lebih dari 0.', 'warning');
            return;
        }

        Swal.fire({ title: 'Menyimpan Perubahan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        fetch(`{{ url('farmasi/manajemen/jurnal-umum/update') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                jurnal_no_bukti: noBukti,
                jurnal_tgl: tanggal,
                jurnal_tipe: tipe,
                jurnal_ref_code: refCode || null,
                jurnal_keterangan: keterangan,
                details: details
            })
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal memperbarui jurnal.');
            return data;
        })
        .then(res => {
            Swal.fire('Berhasil!', res.message || 'Perubahan jurnal berhasil disimpan.', 'success').then(() => {
                if (modalEditJurnalInstance) modalEditJurnalInstance.hide();
                loadJurnalUmumFarmasi();
            });
        })
        .catch(err => Swal.fire('Gagal Menyimpan', err.message, 'error'));
    }

    function hapusJurnal(noBukti) {
        Swal.fire({
            title: 'Hapus Jurnal Umum?',
            text: `Jurnal ${noBukti} beserta detailnya akan dihapus.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (!result.isConfirmed) return;
            fetch(`{{ url('farmasi/manajemen/jurnal-umum/delete') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ jurnal_no_bukti: noBukti })
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Gagal menghapus jurnal.');
                return data;
            })
            .then(res => {
                Swal.fire('Terhapus!', res.message || 'Jurnal berhasil dihapus.', 'success');
                loadJurnalUmumFarmasi();
            })
            .catch(err => Swal.fire('Gagal', err.message, 'error'));
        });
    }

    function renderJurnalTable(rows) {
        const container = document.getElementById('konten-jurnal-dinamis');
        const keyword = (document.getElementById('filter-keyword').value || '').toLowerCase().trim();

        const groupedJurnal = {};
        (rows || []).forEach(item => {
            const code = item.jurnal_no_bukti;
            if (!groupedJurnal[code]) {
                groupedJurnal[code] = {
                    tanggal: item.jurnal_tgl,
                    tipe: item.jurnal_tipe || '-',
                    ref_code: item.jurnal_ref_code || '-',
                    status: item.jurnal_status || 'POSTED',
                    keterangan: item.jurnal_keterangan || '',
                    details: []
                };
            }
            const debit = item.jurnal_debit !== undefined
                ? Number(item.jurnal_debit || 0)
                : (item.farm_posisi === 'DEBIT' ? Number(item.farm_nominal || 0) : 0);
            const kredit = item.jurnal_kredit !== undefined
                ? Number(item.jurnal_kredit || 0)
                : (item.farm_posisi === 'KREDIT' ? Number(item.farm_nominal || 0) : 0);

            groupedJurnal[code].details.push({
                id: item.id ?? item.id_jurnal_detail ?? '',
                coa_code: item.coa_code ?? item.farm_akun_code,
                coa_name: item.coa_name ?? item.farm_akun_name,
                debit: debit,
                kredit: kredit
            });
        });

        cachedGroupedJurnal = groupedJurnal;

        const keys = Object.keys(groupedJurnal).filter(noBukti => {
            if (!keyword) return true;
            const g = groupedJurnal[noBukti];
            const hay = `${noBukti} ${g.tanggal} ${g.tipe} ${g.ref_code} ${g.keterangan} ` + g.details.map(d => `${d.coa_code} ${d.coa_name}`).join(' ');
            return hay.toLowerCase().includes(keyword);
        });

        let html = `
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold m-0"><i class="fas fa-book me-2 text-primary"></i>Jurnal Umum Farmasi</h5>
            <span class="ent-badge" style="background: rgba(79, 70, 229, 0.14); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.35);">
                Metode Double-Entry
            </span>
        </div>
        <div class="table-responsive rounded-3" style="border: 1px solid var(--ent-grid-border);">
            <table class="table table-custom align-middle mb-0 w-100">
                <thead class="text-center">
                    <tr>
                        <th style="width: 15%;">Tanggal / No. Jurnal</th>
                        <th style="width: 35%;">Rekening / Akun COA &amp; Deskripsi</th>
                        <th style="width: 10%;">Ref COA</th>
                        <th style="width: 16%;" class="text-end">Debit</th>
                        <th style="width: 16%;" class="text-end">Kredit</th>
                        <th style="width: 8%;" class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>`;

        if (keys.length === 0) {
            html += `<tr><td colspan="6" class="text-center py-4 opacity-75">Tidak ada data transaksi jurnal umum farmasi pada filter ini.</td></tr>`;
        }

        keys.forEach(noBukti => {
            const jurnal = groupedJurnal[noBukti];
            const safeNoBukti = String(noBukti).replace(/'/g, "\\'");

            html += `
            <tr class="jurnal-group-header fw-bold">
                <td class="font-mono-code" style="font-size: 0.78rem;">
                    <i class="far fa-calendar-alt me-1 text-primary"></i> ${jurnal.tanggal}
                </td>
                <td colspan="4" class="text-primary text-uppercase font-mono-code">
                    <span class="opacity-75 small fw-normal">No. Jurnal:</span> ${noBukti}
                    <span class="ent-badge ms-2" style="background: rgba(2, 132, 199, 0.14); color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.3); font-size: 0.62rem;">${jurnal.tipe}</span>
                    <span class="opacity-75 small fw-normal ms-2">Ref: ${jurnal.ref_code}</span>
                </td>
                <td class="text-center no-print">
                    <div class="d-inline-flex gap-1">
                        <button type="button" class="btn btn-sm ent-btn ent-btn-warning px-2 py-1" onclick="openEditJurnalModal('${safeNoBukti}')" title="Edit Jurnal">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm ent-btn btn-outline-danger px-2 py-1" onclick="hapusJurnal('${safeNoBukti}')" title="Hapus Jurnal">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>`;

            jurnal.details.forEach((detail, index) => {
                const indentStyle = detail.kredit > 0 ? 'ps-4 opacity-75 fst-italic' : 'fw-semibold';
                const displayDebit = detail.debit > 0 ? `Rp ${detail.debit.toLocaleString('id-ID')}` : '-';
                const displayKredit = detail.kredit > 0 ? `Rp ${detail.kredit.toLocaleString('id-ID')}` : '-';
                const isLastRow = index === jurnal.details.length - 1;
                const keteranganTambahan = isLastRow
                    ? `<div class="opacity-75 text-capitalize mt-1 font-mono-code" style="font-size: 11px;">* Deskripsi: ${jurnal.keterangan}</div>`
                    : '';

                html += `
                <tr>
                    <td class="text-center opacity-50 small"></td>
                    <td class="${indentStyle}">
                        ${detail.coa_name}
                        ${keteranganTambahan}
                    </td>
                    <td class="text-center fw-semibold font-mono-code">${detail.coa_code}</td>
                    <td class="text-end text-success fw-semibold font-mono-code">${displayDebit}</td>
                    <td class="text-end text-danger fw-semibold font-mono-code">${displayKredit}</td>
                    <td class="no-print"></td>
                </tr>`;
            });

            html += `<tr class="jurnal-spacer"><td colspan="6"></td></tr>`;
        });

        html += `</tbody></table></div>`;
        container.innerHTML = html;
    }

    function loadJurnalUmumFarmasi() {
        const tglMulai = document.getElementById('filter-tgl-mulai').value;
        const tglSelesai = document.getElementById('filter-tgl-selesai').value;
        const tipe = document.getElementById('filter-tipe').value;
        const container = document.getElementById('konten-jurnal-dinamis');

        container.innerHTML = `<div class="py-4 text-center"><div class="spinner-border text-primary" role="status"></div><div class="small fw-semibold mt-2 opacity-75">Memuat data Jurnal Umum Farmasi...</div></div>`;

        const url = `{{ url('farmasi/manajemen/jurnal-umum/data') }}?tgl_mulai=${encodeURIComponent(tglMulai)}&tgl_selesai=${encodeURIComponent(tglSelesai)}&tipe=${encodeURIComponent(tipe)}`;

        fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(async res => {
            if (!res.ok) throw new Error('Gagal mengambil data jurnal.');
            return res.json();
        })
        .then(res => {
            const rows = Array.isArray(res) ? res : (Array.isArray(res.data) ? res.data : []);
            renderJurnalTable(rows);
        })
        .catch(err => {
            console.error(err);
            renderJurnalTable([]);
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('filter-keyword').addEventListener('keyup', function() {
            const allRows = [];
            Object.keys(cachedGroupedJurnal).forEach(noBukti => {
                const g = cachedGroupedJurnal[noBukti];
                g.details.forEach(d => {
                    allRows.push({
                        id: d.id,
                        jurnal_no_bukti: noBukti,
                        jurnal_tgl: g.tanggal,
                        jurnal_tipe: g.tipe,
                        jurnal_ref_code: g.ref_code,
                        jurnal_status: g.status,
                        jurnal_keterangan: g.keterangan,
                        coa_code: d.coa_code,
                        coa_name: d.coa_name,
                        jurnal_debit: d.debit,
                        jurnal_kredit: d.kredit
                    });
                });
            });
            renderJurnalTable(allRows);
        });

        loadJurnalUmumFarmasi();
    });
</script>
@endsection
