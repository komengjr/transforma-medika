@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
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
        --ent-grid-border: rgba(99, 102, 241, 0.28);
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

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        cursor: pointer;
        font-size: 0.8rem;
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
        color: #ffffff;
    }

    .ent-btn-danger {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.22);
    }

    .ent-btn-danger:hover {
        color: #ffffff;
    }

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
        transition: all 0.2s ease;
    }

    .ent-input:focus,
    .form-control:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    /* Choices.js Adaptive Dropdown */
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

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
        color: #ffffff !important;
    }

    .summary-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        padding: 1.5rem;
        text-align: center;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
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
                            <i class="fas fa-truck-loading text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge bg-primary text-white">
                                    <i class="fas fa-boxes me-1"></i> MANAJEMEN FARMASI
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Procurement &amp; Inventory</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Purchase Order (PO) <span class="fw-normal" style="color: #cbd5e1;">Pembelian Barang</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-clipboard-list me-2 text-info"></i> Form Pencatatan PO Baru
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BARIS AKSI SIMPAN PO -->
<div class="ent-card mb-3">
    <div class="card-body py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="ent-badge bg-primary text-white">
                <i class="fas fa-file-contract me-1"></i> DRAFT PO
            </span>
            <h6 class="fw-bold mb-0">Pencatatan Purchase Order Obat &amp; Barang</h6>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn ent-btn btn-outline-secondary px-3 py-2 d-inline-flex align-items-center gap-2" id="resetSemuaPO">
                <i class="fas fa-rotate-left"></i>
                <span>Reset Draft</span>
            </button>
            <button type="button" class="btn ent-btn ent-btn-success px-4 py-2 d-inline-flex align-items-center gap-2" id="simpanTransaksi">
                <i class="fas fa-save"></i>
                <span>Simpan Transaksi PO</span>
            </button>
        </div>
    </div>
</div>

<!-- Informasi Pembelian -->
<div class="ent-card ent-card-dropdown-safe mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-info-circle text-primary"></i>
            <h6 class="fw-bold mb-0">Informasi Dokumen PO</h6>
        </div>
        <span class="ent-badge bg-primary text-white">Dokumen PO</span>
    </div>

    <div class="card-body p-3 p-md-4">
        <form class="row g-2" id="formInfoPO">
            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="noPO">No. PO</label>
                    <input type="text" class="form-control ent-input font-mono-code" id="noPO" value="PO-{{ date('Ymd') }}-{{ rand(100, 999) }}" readonly>
                </div>
            </div>

            <div class="col-12 col-md-2">
                <div class="form-floating-custom">
                    <label for="tglPO">Tanggal Pembelian</label>
                    <input type="date" class="form-control ent-input font-mono-code" id="tglPO" value="{{ date('Y-m-d') }}">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="supplierPO">Supplier / PBF</label>
                    <select class="form-select ent-input js-choice" id="supplierPO">
                        <option value="">-- Pilih Supplier --</option>
                        @if (!empty($suppliers))
                        @foreach ($suppliers as $sup)
                        <option value="{{ $sup->farm_supplier_name }}" data-code="{{ $sup->farm_supplier_code }}">
                            {{ $sup->farm_supplier_name }}
                        </option>
                        @endforeach
                        @else
                        <option value="PT Medika Farma">PT Medika Farma</option>
                        <option value="PT Kimia Sehat">PT Kimia Sehat</option>
                        <option value="PT Anugrah Argon Medica">PT Anugrah Argon Medica</option>
                        <option value="PT Enseval Putera Megatrading">PT Enseval Putera Megatrading</option>
                        @endif
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="petugasPO">Petugas Pembuat PO</label>
                    <input type="text" class="form-control ent-input" id="petugasPO" value="{{ Auth::user()->name ?? 'Agus Prasetyo' }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-floating-custom">
                    <label for="catatanPO">Catatan / Keterangan PO (Opsional)</label>
                    <input type="text" class="form-control ent-input" id="catatanPO" placeholder="Contoh: Pengiriman prioritas gudang utama farmasi...">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Input Barang -->
<div class="ent-card ent-card-dropdown-safe mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-pills text-primary"></i>
            <h6 class="fw-bold mb-0">Tambah Item Obat / Barang</h6>
        </div>
        <span class="ent-badge bg-primary text-white">Item Obat</span>
    </div>

    <div class="card-body p-3 p-md-4">
        <form id="formBarang" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="pilihObat">Pilih Master Obat</label>
                    <select class="form-select ent-input js-choice" id="pilihObat">
                        <option value="">-- Cari / Pilih Obat --</option>
                        @foreach ($data as $obat)
                        <option value="{{ $obat->farm_data_obat_code }}"
                            data-nama="{{ $obat->farm_data_obat_name }}"
                            data-satuan="{{ $obat->farm_data_obat_satuan ?? 'PCS' }}">
                            [{{ $obat->farm_data_obat_code }}] {{ $obat->farm_data_obat_name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-1">
                <div class="form-floating-custom">
                    <label for="qtyBarang">Qty</label>
                    <input type="number" class="form-control ent-input font-mono-code text-center" id="qtyBarang" min="1" value="1">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="satuanBarang">Satuan</label>
                    <input type="text" class="form-control ent-input text-center" id="satuanBarang" value="PCS" placeholder="BOX/STRIP/PCS">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="hargaBarangFormat">Harga Satuan (Rp)</label>
                    <input type="text" class="form-control ent-input font-mono-code" id="hargaBarangFormat" placeholder="0" value="0">
                    <input type="hidden" id="hargaBarang" value="0">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="expBarang">Est. Expired</label>
                    <input type="date" class="form-control ent-input font-mono-code" id="expBarang">
                </div>
            </div>

            <div class="col-12 col-md-1">
                <button type="button" class="btn ent-btn ent-btn-primary w-100 d-flex align-items-center justify-content-center gap-1"
                    style="height: 44px;" id="tambahBarang" title="Tambah ke Daftar">
                    <i class="fas fa-plus"></i>
                    <span class="d-md-none">Tambah Item</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Barang -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list-ul text-primary"></i>
            <h6 class="fw-bold mb-0">Daftar Barang Pembelian PO</h6>
        </div>
        <span class="ent-badge bg-primary text-white" id="badgeJumlahItem">0 Item</span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom align-middle text-center w-100 mb-0" id="tabelPembelian">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th>Kode</th>
                        <th class="text-start">Nama Barang</th>
                        <th style="width: 85px;">Qty</th>
                        <th style="width: 100px;">Satuan</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Total Harga</th>
                        <th>Est. Exp Date</th>
                        <th style="width: 85px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataPembelianTbody">
                    <tr>
                        <td colspan="9" class="text-muted py-4 fw-bold">Belum ada item barang ditambahkan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Ringkasan Total -->
<div class="summary-card mb-3">
    <div class="mb-2">
        <span class="ent-badge bg-primary text-white">
            <i class="fas fa-file-invoice-dollar me-1"></i> GRAND TOTAL PO
        </span>
    </div>
    <h6 class="fw-bold mb-1" style="color: #cbd5e1;">Total Keseluruhan Pembelian PO</h6>
    <h2 id="totalPembelian" class="fw-bolder mb-0 font-mono-code text-white">Rp 0</h2>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let daftarBarang = [];
    let choiceObatInstance = null;
    let choiceSupplierInstance = null;

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Choices !== 'undefined') {
            const obatEl = document.getElementById('pilihObat');
            const supplierEl = document.getElementById('supplierPO');

            if (obatEl) {
                choiceObatInstance = new Choices(obatEl, {
                    searchEnabled: true,
                    shouldSort: false,
                    itemSelectText: '',
                    noResultsText: 'Obat tidak ditemukan',
                    noChoicesText: 'Tidak ada data obat'
                });

                obatEl.addEventListener('showDropdown', function() {
                    $(this).closest('.form-floating-custom').addClass('is-open');
                });
                obatEl.addEventListener('hideDropdown', function() {
                    $(this).closest('.form-floating-custom').removeClass('is-open');
                });
            }

            if (supplierEl) {
                choiceSupplierInstance = new Choices(supplierEl, {
                    searchEnabled: true,
                    shouldSort: false,
                    itemSelectText: '',
                    noResultsText: 'Supplier tidak ditemukan',
                    noChoicesText: 'Tidak ada data supplier'
                });

                supplierEl.addEventListener('showDropdown', function() {
                    $(this).closest('.form-floating-custom').addClass('is-open');
                });
                supplierEl.addEventListener('hideDropdown', function() {
                    $(this).closest('.form-floating-custom').removeClass('is-open');
                });
            }
        }
    });

    function formatRupiah(angka) {
        let numberString = String(angka).replace(/[^,\d]/g, "").toString();
        let split = numberString.split(",");
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }
        return split[1] !== undefined ? rupiah + "," + split[1] : rupiah;
    }

    document.getElementById("hargaBarangFormat").addEventListener("input", function() {
        let formatted = formatRupiah(this.value);
        this.value = formatted;
        let rawValue = formatted.replace(/\./g, '');
        document.getElementById("hargaBarang").value = rawValue === '' ? 0 : rawValue;
    });

    // Otomatis isi satuan default dari master obat saat dipilih
    document.getElementById("pilihObat").addEventListener("change", function() {
        let selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.value) {
            let satuan = selectedOption.getAttribute("data-satuan") || "PCS";
            document.getElementById("satuanBarang").value = satuan;
        }
    });

    // Tambah Barang ke Daftar PO
    document.getElementById("tambahBarang").addEventListener("click", () => {
        let selectObat = document.getElementById("pilihObat");
        let kode = (selectObat.value || "").trim();

        // Cari option yang cocok dengan value terpilih (lebih aman saat memakai Choices.js)
        let matchedOption = Array.from(selectObat.options).find(opt => opt.value === kode);
        let nama = "";

        if (matchedOption) {
            nama = (matchedOption.getAttribute("data-nama") || "").trim();
            if (!nama) {
                // Fallback: ambil teks option lalu hapus prefix "[KODE] " jika ada
                nama = (matchedOption.textContent || "").replace(/^\[[^\]]+\]\s*/, "").trim();
            }
        }

        let qty = parseInt(document.getElementById("qtyBarang").value, 10) || 0;
        let satuan = (document.getElementById("satuanBarang").value || "PCS").trim() || "PCS";
        let harga = parseInt(document.getElementById("hargaBarang").value, 10) || 0;
        let exp = document.getElementById("expBarang").value;

        if (!kode || !nama || qty <= 0 || harga <= 0) {
            Swal.fire('Perhatian', 'Pilih obat, pastikan nama obat terbaca, serta isi Qty dan Harga Satuan (> 0)!', 'warning');
            return;
        }

        let total = qty * harga;
        let existingIndex = daftarBarang.findIndex(item => item.kode === kode);

        if (existingIndex >= 0) {
            daftarBarang[existingIndex].nama = nama;
            daftarBarang[existingIndex].qty += qty;
            daftarBarang[existingIndex].satuan = satuan;
            daftarBarang[existingIndex].harga = harga;
            daftarBarang[existingIndex].total = daftarBarang[existingIndex].qty * harga;
            if (exp) {
                daftarBarang[existingIndex].exp = exp;
            }
        } else {
            daftarBarang.push({
                kode,
                nama,
                qty,
                satuan,
                harga,
                total,
                exp
            });
        }

        renderTable();
        clearFormBarang();
    });

    function renderTable() {
        let tbody = document.getElementById("dataPembelianTbody");
        let badgeItem = document.getElementById("badgeJumlahItem");
        tbody.innerHTML = "";
        let grandTotal = 0;

        badgeItem.innerText = `${daftarBarang.length} Item`;

        if (daftarBarang.length === 0) {
            tbody.innerHTML = `<tr><td colspan="9" class="text-muted py-4 fw-bold">Belum ada item barang ditambahkan.</td></tr>`;
            document.getElementById("totalPembelian").innerText = "Rp 0";
            return;
        }

        daftarBarang.forEach((item, index) => {
            grandTotal += item.total;
            tbody.innerHTML += `
                <tr>
                    <td class="font-mono-code fw-bold">${index + 1}</td>
                    <td class="font-mono-code fw-bold text-primary">${item.kode}</td>
                    <td class="fw-bold text-start">${item.nama}</td>
                    <td class="font-mono-code fw-bold">${item.qty}</td>
                    <td class="font-mono-code">${item.satuan}</td>
                    <td class="text-end font-mono-code">Rp ${item.harga.toLocaleString('id-ID')}</td>
                    <td class="text-end fw-bold text-success font-mono-code">Rp ${item.total.toLocaleString('id-ID')}</td>
                    <td class="font-mono-code">${item.exp || '-'}</td>
                    <td>
                        <button type="button" class="btn btn-sm ent-btn ent-btn-danger px-2.5 py-1" onclick="hapusItem(${index})" title="Hapus Item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>`;
        });

        document.getElementById("totalPembelian").innerText = `Rp ${grandTotal.toLocaleString('id-ID')}`;
    }

    function hapusItem(i) {
        daftarBarang.splice(i, 1);
        renderTable();
    }

    function clearFormBarang() {
        if (choiceObatInstance) {
            choiceObatInstance.setChoiceByValue('');
        } else {
            document.getElementById("pilihObat").value = "";
        }
        document.getElementById("qtyBarang").value = 1;
        document.getElementById("satuanBarang").value = "PCS";
        document.getElementById("hargaBarangFormat").value = "0";
        document.getElementById("hargaBarang").value = "0";
        document.getElementById("expBarang").value = "";
    }

    document.getElementById("resetSemuaPO").addEventListener("click", () => {
        daftarBarang = [];
        renderTable();
        clearFormBarang();
        document.getElementById("catatanPO").value = "";
        if (choiceSupplierInstance) {
            choiceSupplierInstance.setChoiceByValue('');
        } else {
            document.getElementById("supplierPO").value = "";
        }
    });

    // Simpan Transaksi PO ke Database via AJAX
    document.getElementById("simpanTransaksi").addEventListener("click", () => {
        let btnSimpan = document.getElementById("simpanTransaksi");
        let noPO = document.getElementById("noPO").value;
        let tglPO = document.getElementById("tglPO").value;
        let supplier = document.getElementById("supplierPO").value;
        let petugas = document.getElementById("petugasPO").value;
        let catatan = document.getElementById("catatanPO").value;

        if (!supplier) {
            Swal.fire('Perhatian', 'Silakan pilih Supplier terlebih dahulu!', 'warning');
            return;
        }

        if (!petugas.trim()) {
            Swal.fire('Perhatian', 'Nama petugas pembuat PO wajib diisi!', 'warning');
            return;
        }

        if (daftarBarang.length === 0) {
            Swal.fire('Perhatian', 'Daftar barang pembelian masih kosong!', 'warning');
            return;
        }

        Swal.fire({
            title: 'Konfirmasi PO',
            text: `Simpan transaksi Purchase Order ${noPO} ke database?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                btnSimpan.disabled = true;
                btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

                $.ajax({
                    url: "{{ route('pembelian_po_store') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        no_po: noPO,
                        tgl_po: tglPO,
                        supplier: supplier,
                        petugas: petugas,
                        catatan: catatan,
                        items: daftarBarang
                    },
                    success: function(res) {
                        if (res.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message,
                                timer: 1600,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            btnSimpan.disabled = false;
                            btnSimpan.innerHTML = '<i class="fas fa-save"></i> <span>Simpan Transaksi PO</span>';
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        btnSimpan.disabled = false;
                        btnSimpan.innerHTML = '<i class="fas fa-save"></i> <span>Simpan Transaksi PO</span>';
                        let msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan PO.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            }
        });
    });
</script>
@endsection
