@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-emerald: #059669;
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

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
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

    .ent-card > .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #065f46 100%);
        border: 1px solid rgba(52, 211, 153, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.24);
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

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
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
    }

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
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

    .ent-input:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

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

    .grn-card-option {
        border: 1.5px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 14px;
        transition: all 0.18s ease;
        cursor: pointer;
    }

    .grn-card-option:hover {
        border-color: var(--ent-indigo);
        background: rgba(79, 70, 229, 0.05);
    }

    .grn-card-option.is-selected {
        border-color: var(--ent-emerald);
        background: rgba(5, 150, 105, 0.08);
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        background-color: transparent !important;
        --bs-table-bg: transparent;
        --bs-table-hover-bg: rgba(79, 70, 229, 0.07);
        --bs-table-color: var(--bs-body-color);
        --bs-table-border-color: var(--ent-grid-border);
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.09) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.71rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 11px 12px;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 9px 10px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .cell-input {
        height: 36px !important;
        padding: 4px 8px !important;
        font-size: 0.8rem !important;
        border-radius: 8px !important;
    }
</style>
@endsection

@section('content')
@php
    $gudangTerpilih = $gudangAktif ?? 'FARMASI';
    $listGudang     = $daftarGudang ?? [
        'FARMASI'  => 'Gudang Farmasi (Obat & Alkes)',
        'KOPERASI' => 'Gudang Koperasi',
        'SDM'      => 'Gudang SDM',
        'UMUM'     => 'Gudang Umum / Lainnya',
    ];
    $listGrn     = $daftarGrnFarmasi ?? collect();
    $listObat    = $daftarObatFarmasi ?? collect();
    $listRiwayat = $riwayatMasuk ?? collect();
@endphp

<!-- 1. HERO BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-warehouse fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(52, 211, 153, 0.2); border: 1px solid rgba(52, 211, 153, 0.45); color: #6ee7b7;">
                                    <i class="fas fa-capsules me-1"></i> GUDANG LOGISTIK TERPADU
                                </span>
                                <!-- <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Fokus Tahap 1: Gudang Farmasi</span> -->
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Barang Masuk <span class="fw-normal" style="color: #cbd5e1;">Logistik</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="font-mono-code fw-bold small">
                                <i class="fas fa-boxes me-1 text-info"></i> GUDANG: {{ $gudangTerpilih }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. PILIH GUDANG & CARI GRN FARMASI -->
<div class="ent-card ent-card-dropdown-safe mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-search-plus text-primary"></i>
            <h6 class="fw-bold mb-0">Pilih Gudang &amp; Cari GRN Farmasi</h6>
        </div>
        <span class="badge bg-success bg-opacity-10 text-white">Pilih GRN Langsung atau Ketik Nama Barang</span>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="row g-2 mb-3">
            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="selectGudang">Pilih Gudang</label>
                    <select id="selectGudang" class="form-select ent-input">
                        @foreach ($listGudang as $gKode => $gNama)
                            <option value="{{ $gKode }}" {{ $gudangTerpilih === $gKode ? 'selected' : '' }}>
                                {{ $gNama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-5">
                <div class="form-floating-custom">
                    <label for="selectGrnDropdown">Pilih GRN Farmasi (Tanpa Harus Ngetik)</label>
                    <select id="selectGrnDropdown" class="form-select ent-input">
                        <option value="">-- Pilih GRN Farmasi --</option>
                        @foreach ($listGrn as $grn)
                            <option value="{{ $grn->grn_code }}" data-items='@json($grn->raw_items)'>
                                {{ $grn->grn_code }} &mdash; {{ implode(', ', $grn->barang_list ?? []) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="inputCariGrnBarang">Ketik Nama / Kode Barang</label>
                    <input type="text" id="inputCariGrnBarang" class="form-control ent-input"
                        placeholder="Ketik nama obat / GRN...">
                </div>
            </div>
        </div>

        @if ($gudangTerpilih !== 'FARMASI')
            <div class="alert alert-info mb-0 small">
                <i class="fas fa-info-circle me-1"></i>
                Gudang <strong>{{ $listGudang[$gudangTerpilih] ?? $gudangTerpilih }}</strong> dipilih. Saat ini daftar GRN yang ditampilkan difokuskan untuk <strong>Gudang Farmasi</strong> terlebih dahulu.
            </div>
        @else
            <div class="small text-muted fw-semibold mb-2">
                Daftar GRN Farmasi Tersedia (klik <strong>Muat Barang GRN</strong> untuk memuat barang ke tabel masuk):
            </div>
            <div class="row g-2" id="containerGrnCards">
                @forelse ($listGrn as $grn)
                    <div class="col-12 col-md-6 grn-filter-item" data-search="{{ $grn->barang_search }}">
                        <div class="grn-card-option h-100 d-flex flex-column justify-content-between" data-grn="{{ $grn->grn_code }}">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <span class="font-mono-code fw-bold text-primary small">
                                        <i class="fas fa-file-invoice me-1"></i> {{ $grn->grn_code }}
                                    </span>
                                    <span class="text-muted font-mono-code" style="font-size: 0.72rem;">{{ $grn->tgl_grn }}</span>
                                </div>
                                <div class="small fw-semibold mb-1">{{ $grn->supplier }}</div>
                                <div class="small text-muted">
                                    <strong>Barang:</strong> {{ implode(', ', $grn->barang_list ?? ['-']) }}
                                </div>
                            </div>

                            <div class="mt-2 pt-2 border-top d-flex justify-content-end">
                                <button type="button" class="btn btn-sm ent-btn ent-btn-success px-3 py-1 js-pilih-grn"
                                    data-grn="{{ $grn->grn_code }}"
                                    data-items='@json($grn->raw_items)'>
                                    <i class="fas fa-download me-1"></i> Muat Barang GRN
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0 small text-center">
                            Semua GRN Farmasi sudah dimasukkan ke gudang.
                        </div>
                    </div>
                @endforelse
            </div>
        @endif
    </div>
</div>

<!-- 3. FORM PENERIMAAN BARANG MASUK KE LOGISTIK -->
<form id="formBarangMasukGrn" action="{{ route('store_transaction_product_in') }}" method="POST">
    @csrf
    <input type="hidden" name="gudang_code" id="hiddenGudangCode" value="{{ $gudangTerpilih }}">
    <input type="hidden" name="grn_code" id="hiddenGrnCode" value="">

    <div class="ent-card mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-list-check text-primary"></i>
                <h6 class="fw-bold mb-0">Daftar Barang GRN yang Akan Dimasukkan</h6>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-white font-mono-code" id="badgeGrnAktif">
                GRN: Belum Dipilih
            </span>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-custom align-middle text-center" id="tabelItemGrnMasuk">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th style="width: 130px;">Kode Obat</th>
                            <th class="text-start">Nama Barang Farmasi</th>
                            <th style="width: 110px;">Qty GRN</th>
                            <th style="width: 120px;">Qty Masuk</th>
                            <th style="width: 155px;">Harga Beli (Default)</th>
                            <th style="width: 155px;">Subtotal</th>
                            <th style="width: 55px;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyItemGrnMasuk">
                        <tr id="rowKosongGrn">
                            <td colspan="8" class="text-center py-4 text-muted">
                                Pilih GRN pada dropdown atau daftar di atas untuk memunculkan nama-nama barang farmasi.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4 pt-3 border-top">
                <div class="d-flex align-items-center gap-4">
                    <div>
                        <div class="text-muted small">Jumlah Item</div>
                        <div class="fw-bold font-mono-code fs-3" id="totalItemGrn">0</div>
                    </div>
                    <div>
                        <div class="text-muted small">Total Qty Masuk</div>
                        <div class="fw-bold font-mono-code fs-3 text-primary" id="totalQtyGrn">0</div>
                    </div>
                    <div>
                        <div class="text-muted small">Total Nilai</div>
                        <div class="fw-bold font-mono-code fs-3 text-success" id="totalNilaiGrn">Rp 0</div>
                    </div>
                </div>

                <button type="submit" class="btn ent-btn ent-btn-primary px-4 py-2.5" id="btnSimpanGrnMasuk">
                    <i class="fas fa-check-circle me-1"></i> Proses Barang Masuk Gudang
                </button>
            </div>
        </div>
    </div>
</form>

<!-- 4. RIWAYAT BARANG MASUK KE GUDANG -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-clock-rotate-left text-primary"></i>
            <h6 class="fw-bold mb-0">Riwayat Barang Masuk Gudang ({{ $gudangTerpilih }})</h6>
        </div>
        <span class="badge bg-secondary bg-opacity-10 text-muted font-mono-code">{{ $listRiwayat->count() }} Transaksi</span>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-custom align-middle text-center">
                <thead>
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>No. Penerimaan</th>
                        <th>Tanggal</th>
                        <th>Gudang</th>
                        <th>No. GRN</th>
                        <th>Total Item</th>
                        <th>Total Qty</th>
                        <th class="text-end">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listRiwayat as $idx => $rw)
                        <tr>
                            <td class="font-mono-code">{{ $idx + 1 }}</td>
                            <td class="font-mono-code fw-bold text-primary">{{ $rw->no_penerimaan ?? '-' }}</td>
                            <td class="font-mono-code">{{ $rw->tgl_masuk ?? '-' }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-white">{{ $rw->gudang_code ?? '-' }}</span></td>
                            <td class="font-mono-code">{{ $rw->grn_code ?? '-' }}</td>
                            <td class="font-mono-code">{{ $rw->total_item ?? 0 }}</td>
                            <td class="font-mono-code fw-bold">{{ $rw->total_qty ?? 0 }}</td>
                            <td class="text-end font-mono-code fw-bold text-success">
                                Rp {{ number_format((float) ($rw->total_nilai ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada transaksi barang masuk yang tersimpan untuk gudang {{ $gudangTerpilih }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const HARGA_OBAT_SALE_MAP = @json($daftarObatFarmasi->pluck('harga_default_tampil', 'farm_data_obat_code'));
    let grnRowIdx = 0;

    function formatIdr(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function hitungUlangGrn() {
        let jmlItem = 0;
        let totQty = 0;
        let totNilai = 0;

        $('#tbodyItemGrnMasuk tr.grn-barang-row').each(function (i) {
            jmlItem++;
            $(this).find('.no-urut').text(i + 1);

            const qty = parseFloat($(this).find('.qty-masuk').val()) || 0;
            const harga = parseFloat($(this).find('.harga-masuk').val()) || 0;
            const sub = qty * harga;

            totQty += qty;
            totNilai += sub;
            $(this).find('.subtotal-masuk').text(formatIdr(sub));
        });

        $('#totalItemGrn').text(jmlItem);
        $('#totalQtyGrn').text(totQty);
        $('#totalNilaiGrn').text(formatIdr(totNilai));
    }

    function muatBarangDariGrn(grnCode, rawItems) {
        $('#hiddenGrnCode').val(grnCode);
        $('#badgeGrnAktif').text('GRN: ' + (grnCode || '-'));
        $('.grn-card-option').removeClass('is-selected');
        $(`.grn-card-option[data-grn="${grnCode}"]`).addClass('is-selected');

        const items = Array.isArray(rawItems) ? rawItems : [];
        $('#tbodyItemGrnMasuk').empty();
        grnRowIdx = 0;

        if (items.length === 0) {
            $('#tbodyItemGrnMasuk').html(`
                <tr id="rowKosongGrn">
                    <td colspan="8" class="text-center py-4 text-muted">Tidak ada item barang pada GRN ini.</td>
                </tr>
            `);
            hitungUlangGrn();
            return;
        }

        items.forEach(function (it) {
            const idx = grnRowIdx++;
            const kode = it.obat_code || it.farm_data_obat_code || '-';
            const nama = it.obat_name || it.farm_data_obat_name || it.nama_barang || kode;
            const qtyGrn = parseFloat(it.qty || it.qty_terima || it.jumlah || 1);

            let harga = parseFloat(it.harga ?? it.harga_buy ?? it.harga_satuan ?? 0) || 0;
            if (harga <= 0 && HARGA_OBAT_SALE_MAP && HARGA_OBAT_SALE_MAP[kode]) {
                harga = parseFloat(HARGA_OBAT_SALE_MAP[kode]) || 0;
            }

            const hargaJualInfo = parseFloat(it.harga_sell || 0);

            $('#tbodyItemGrnMasuk').append(`
                <tr class="grn-barang-row">
                    <td class="font-mono-code fw-bold no-urut"></td>
                    <td class="font-mono-code small">
                        ${kode}
                        <input type="hidden" name="items[${idx}][obat_code]" value="${kode}">
                        <input type="hidden" name="items[${idx}][obat_name]" value="${nama}">
                        <input type="hidden" name="items[${idx}][qty_grn]" value="${qtyGrn}">
                    </td>
                    <td class="text-start">
                        <div class="fw-bold">${nama}</div>
                        ${hargaJualInfo > 0 ? `<div class="text-muted font-mono-code" style="font-size: 0.7rem;">Harga Jual Ref: ${formatIdr(hargaJualInfo)}</div>` : ''}
                    </td>
                    <td class="font-mono-code text-muted">${qtyGrn}</td>
                    <td>
                        <input type="number" name="items[${idx}][qty]" class="form-control cell-input font-mono-code text-end qty-masuk"
                            min="0.01" step="0.01" value="${qtyGrn}" required>
                    </td>
                    <td>
                        <input type="number" name="items[${idx}][harga]" class="form-control cell-input font-mono-code text-end harga-masuk"
                            min="0" step="0.01" value="${harga}">
                    </td>
                    <td class="text-end font-mono-code fw-bold subtotal-masuk">${formatIdr(qtyGrn * harga)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger js-hapus-grn-row" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `);
        });

        hitungUlangGrn();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const grnSelectEl = document.getElementById('selectGrnDropdown');
        if (grnSelectEl && typeof Choices !== 'undefined') {
            window.grnChoicesInstance = new Choices(grnSelectEl, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'GRN atau barang tidak ditemukan',
                noChoicesText: 'Tidak ada data GRN'
            });

            grnSelectEl.addEventListener('showDropdown', function () {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });

            grnSelectEl.addEventListener('hideDropdown', function () {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }
    });

    $('#selectGudang').on('change', function () {
        const gudangVal = $(this).val();
        $('#hiddenGudangCode').val(gudangVal);
        const url = new URL(window.location.href);
        url.searchParams.set('gudang', gudangVal);
        window.location.href = url.toString();
    });

    $('#selectGrnDropdown').on('change', function () {
        const grnCode = $(this).val();
        if (!grnCode) return;
        const rawItems = $(this).find('option:selected').data('items');
        muatBarangDariGrn(grnCode, rawItems);
    });

    $(document).on('click', '.js-pilih-grn', function () {
        const grnCode = $(this).data('grn');
        const rawItems = $(this).data('items');
        muatBarangDariGrn(grnCode, rawItems);
    });

    $('#inputCariGrnBarang').on('input', function () {
        const q = $(this).val().trim().toLowerCase();
        $('.grn-filter-item').each(function () {
            const hay = ($(this).data('search') || '').toString().toLowerCase();
            $(this).toggle(!q || hay.includes(q));
        });
    });

    $(document).on('input', '.qty-masuk, .harga-masuk', function () {
        hitungUlangGrn();
    });

    $(document).on('click', '.js-hapus-grn-row', function () {
        $(this).closest('tr').remove();
        if ($('#tbodyItemGrnMasuk tr.grn-barang-row').length === 0) {
            $('#tbodyItemGrnMasuk').html(`
                <tr id="rowKosongGrn">
                    <td colspan="8" class="text-center py-4 text-muted">Pilih GRN pada dropdown atau daftar di atas.</td>
                </tr>
            `);
        }
        hitungUlangGrn();
    });

    $('#formBarangMasukGrn').on('submit', function (e) {
        e.preventDefault();

        if ($('#tbodyItemGrnMasuk tr.grn-barang-row').length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Ada Barang',
                text: 'Pilih GRN terlebih dahulu agar daftar barang farmasi muncul.'
            });
            return;
        }

        const formEl = this;
        const actionUrl = $(formEl).attr('action');
        const formData = new FormData(formEl);

        $('#btnSimpanGrnMasuk').prop('disabled', true);

        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async (res) => {
            const data = await res.json();
            if (!res.ok || data.status === 'error') {
                throw new Error(data.message || 'Terjadi kesalahan saat menyimpan.');
            }
            return data;
        })
        .then((data) => {
            const grnDiproses = ($('#hiddenGrnCode').val() || '').trim();

            if (grnDiproses !== '') {
                $('.grn-filter-item').each(function () {
                    const cardGrn = ($(this).find('.grn-card-option').data('grn') || '').toString().trim();
                    if (cardGrn === grnDiproses) {
                        $(this).remove();
                    }
                });

                const selectEl = document.getElementById('selectGrnDropdown');
                if (selectEl) {
                    Array.from(selectEl.options).forEach(function (opt) {
                        if ((opt.value || '').trim() === grnDiproses) {
                            opt.remove();
                        }
                    });
                    if (window.grnChoicesInstance) {
                        window.grnChoicesInstance.removeActiveItems();
                        window.grnChoicesInstance.setChoiceByValue('');
                    }
                }

                $('#hiddenGrnCode').val('');
                $('#badgeGrnAktif').text('GRN: Belum Dipilih');
                $('#tbodyItemGrnMasuk').html(`
                    <tr id="rowKosongGrn">
                        <td colspan="8" class="text-center py-4 text-muted">
                            Pilih GRN pada dropdown atau daftar di atas untuk memunculkan nama-nama barang farmasi.
                        </td>
                    </tr>
                `);
                hitungUlangGrn();
            }

            Swal.fire({
                icon: 'success',
                title: 'Berhasil Disimpan',
                text: data.message || 'Barang masuk berhasil disimpan ke gudang.'
            }).then(() => {
                window.location.reload();
            });
        })
        .catch((err) => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan',
                text: err.message
            });
        })
        .finally(() => {
            $('#btnSimpanGrnMasuk').prop('disabled', false);
        });
    });
</script>
@endsection
