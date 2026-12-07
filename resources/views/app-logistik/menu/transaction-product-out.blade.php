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
        --ent-amber: #d97706;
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
        background: linear-gradient(135deg, #0f172a 0%, #312e81 55%, #78350f 100%);
        border: 1px solid rgba(251, 191, 36, 0.35);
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

    .ent-btn-warning-custom {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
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
    $listJenisKeluar = $daftarJenisKeluar ?? [
        'DISTRIBUSI_UNIT'    => 'Distribusi ke Unit / Depo',
        'PEMAKAIAN_INTERNAL' => 'Pemakaian Internal',
        'RETUR_SUPPLIER'     => 'Retur / Pengeluaran Khusus',
    ];
    $listUnitTujuan = $daftarUnitTujuan ?? [
        'Depo Farmasi Rawat Jalan',
        'Depo Farmasi Rawat Inap',
        'Unit Gawat Darurat (IGD)',
        'Poliklinik Umum & Spesialis',
        'Instalasi Rawat Inap (IRNA)',
    ];
    $listBarang  = $daftarBarangKeluar ?? collect();
    $listRiwayat = $riwayatKeluar ?? collect();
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
                            <i class="fas fa-dolly fa-2x text-warning"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(251, 191, 36, 0.2); border: 1px solid rgba(251, 191, 36, 0.45); color: #fcd34d;">
                                    <i class="fas fa-arrow-up-from-bracket me-1"></i> PENGELUARAN &amp; DISTRIBUSI GUDANG
                                </span>
                                <span style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">Validasi Stok Otomatis</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Barang Keluar <span class="fw-normal" style="color: #e2e8f0;">Logistik</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="font-mono-code fw-bold small">
                                <i class="fas fa-warehouse me-1 text-warning"></i> GUDANG ASAL: {{ $gudangTerpilih }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. FORM PENGELUARAN BARANG DARI GUDANG -->
<form id="formBarangKeluar" action="{{ route('store_transaction_product_out') }}" method="POST">
    @csrf

    <div class="ent-card ent-card-dropdown-safe mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-sliders text-primary"></i>
                <h6 class="fw-bold mb-0">Informasi Pengeluaran &amp; Unit Tujuan</h6>
            </div>
            <span class="badge bg-warning bg-opacity-10 text-dark">Pastikan Stok Mencukupi Sebelum Proses</span>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="row g-2 mb-3">
                <div class="col-12 col-md-3">
                    <div class="form-floating-custom">
                        <label for="selectGudangOut">Gudang Asal</label>
                        <select id="selectGudangOut" name="gudang_code" class="form-select ent-input" required>
                            @foreach ($listGudang as $gKode => $gNama)
                                <option value="{{ $gKode }}" {{ $gudangTerpilih === $gKode ? 'selected' : '' }}>
                                    {{ $gNama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-floating-custom">
                        <label for="selectJenisKeluar">Jenis Pengeluaran</label>
                        <select id="selectJenisKeluar" name="jenis_keluar" class="form-select ent-input" required>
                            @foreach ($listJenisKeluar as $jkKode => $jkNama)
                                <option value="{{ $jkKode }}">{{ $jkNama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-floating-custom">
                        <label for="selectUnitTujuan">Unit / Depo Tujuan</label>
                        <select id="selectUnitTujuan" name="unit_tujuan" class="form-select ent-input" required>
                            <option value="">-- Pilih Unit Tujuan --</option>
                            @foreach ($listUnitTujuan as $ut)
                                <option value="{{ $ut }}">{{ $ut }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-floating-custom">
                        <label for="inputNoReferensiOut">No. Permintaan / Referensi</label>
                        <input type="text" id="inputNoReferensiOut" name="no_referensi" class="form-control ent-input"
                            placeholder="Opsional, misal REQ-001">
                    </div>
                </div>
            </div>

            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-7">
                    <div class="form-floating-custom">
                        <label for="selectBarangKeluar">Pilih Barang / Obat dari Gudang {{ $gudangTerpilih }}</label>
                        <select id="selectBarangKeluar" class="form-select ent-input">
                            <option value="">-- Pilih Barang untuk Ditambahkan ke Daftar Keluar --</option>
                            @foreach ($listBarang as $brg)
                                <option value="{{ $brg->item_code }}"
                                    data-code="{{ $brg->item_code }}"
                                    data-name="{{ $brg->item_name }}"
                                    data-satuan="{{ $brg->satuan }}"
                                    data-batch="{{ $brg->no_batch }}"
                                    data-stok="{{ $brg->stok_tersedia }}"
                                    data-harga="{{ $brg->harga_satuan }}">
                                    [{{ $brg->item_code }}] {{ $brg->item_name }} &mdash; Stok: {{ $brg->stok_tersedia }} {{ $brg->satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-6 col-md-2">
                    <div class="form-floating-custom">
                        <label for="inputQtyTambahKeluar">Qty Keluar</label>
                        <input type="number" id="inputQtyTambahKeluar" class="form-control ent-input font-mono-code"
                            min="0.01" step="0.01" value="1">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <button type="button" id="btnTambahBarangKeluar" class="btn ent-btn ent-btn-warning-custom w-100"
                        style="height: 44px;">
                        <i class="fas fa-plus-circle me-1"></i> Tambah ke Daftar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. TABEL DAFTAR BARANG KELUAR -->
    <div class="ent-card mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-boxes-packing text-primary"></i>
                <h6 class="fw-bold mb-0">Daftar Barang yang Akan Dikeluarkan</h6>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-white font-mono-code" id="badgeGudangOut">
                Gudang: {{ $gudangTerpilih }}
            </span>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-custom align-middle text-center" id="tabelBarangKeluar">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th style="width: 125px;">Kode Barang</th>
                            <th class="text-start">Nama Barang</th>
                            <th style="width: 115px;">Stok Tersedia</th>
                            <th style="width: 125px;">Qty Keluar</th>
                            <th style="width: 155px;">Harga Satuan</th>
                            <th style="width: 155px;">Subtotal</th>
                            <th style="width: 55px;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyBarangKeluar">
                        <tr id="rowKosongKeluar">
                            <td colspan="8" class="text-center py-4 text-muted">
                                Pilih barang pada dropdown di atas lalu klik <strong>Tambah ke Daftar</strong>.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row g-2 mt-3">
                <div class="col-12">
                    <div class="form-floating-custom">
                        <label for="inputKeteranganOut">Catatan / Keterangan Pengeluaran</label>
                        <input type="text" id="inputKeteranganOut" name="keterangan" class="form-control ent-input"
                            placeholder="Catatan distribusi unit atau keperluan pengeluaran...">
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4 pt-3 border-top">
                <div class="d-flex align-items-center gap-4">
                    <div>
                        <div class="text-muted small">Jumlah Item</div>
                        <div class="fw-bold font-mono-code fs-3" id="totalItemKeluar">0</div>
                    </div>
                    <div>
                        <div class="text-muted small">Total Qty Keluar</div>
                        <div class="fw-bold font-mono-code fs-3 text-warning" id="totalQtyKeluar">0</div>
                    </div>
                    <div>
                        <div class="text-muted small">Total Nilai</div>
                        <div class="fw-bold font-mono-code fs-3 text-primary" id="totalNilaiKeluar">Rp 0</div>
                    </div>
                </div>

                <button type="submit" class="btn ent-btn ent-btn-primary px-4 py-2.5" id="btnSimpanBarangKeluar">
                    <i class="fas fa-paper-plane me-1"></i> Proses Barang Keluar Gudang
                </button>
            </div>
        </div>
    </div>
</form>

<!-- 4. RIWAYAT BARANG KELUAR GUDANG -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-clock-rotate-left text-primary"></i>
            <h6 class="fw-bold mb-0">Riwayat Barang Keluar Gudang ({{ $gudangTerpilih }})</h6>
        </div>
        <span class="badge bg-secondary bg-opacity-10 text-muted font-mono-code">{{ $listRiwayat->count() }} Transaksi</span>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-custom align-middle text-center">
                <thead>
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>No. Pengeluaran</th>
                        <th>Tanggal</th>
                        <th>Unit Tujuan</th>
                        <th>Jenis</th>
                        <th>Total Item</th>
                        <th>Total Qty</th>
                        <th class="text-end">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listRiwayat as $idx => $rw)
                        <tr>
                            <td class="font-mono-code">{{ $idx + 1 }}</td>
                            <td class="font-mono-code fw-bold text-primary">{{ $rw->no_pengeluaran ?? '-' }}</td>
                            <td class="font-mono-code">{{ $rw->tgl_keluar ?? '-' }}</td>
                            <td class="text-start fw-semibold">{{ $rw->unit_tujuan ?? '-' }}</td>
                            <td><span class="badge bg-warning bg-opacity-10 text-dark">{{ $rw->jenis_keluar ?? '-' }}</span></td>
                            <td class="font-mono-code">{{ $rw->total_item ?? 0 }}</td>
                            <td class="font-mono-code fw-bold text-warning">{{ $rw->total_qty ?? 0 }}</td>
                            <td class="text-end font-mono-code fw-bold text-primary">
                                Rp {{ number_format((float) ($rw->total_nilai ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada transaksi barang keluar yang tersimpan untuk gudang {{ $gudangTerpilih }}.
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
    @php
        $stokBarangMapData = $listBarang->mapWithKeys(function ($b) {
            $k = strtoupper(trim((string) $b->item_code));
            return [
                $k => [
                    'item_code'     => $b->item_code,
                    'item_name'     => $b->item_name,
                    'satuan'        => $b->satuan ?: 'PCS',
                    'no_batch'      => $b->no_batch ?: '-',
                    'stok_tersedia' => (float) $b->stok_tersedia,
                    'harga_satuan'  => (float) $b->harga_satuan,
                ]
            ];
        })->all();
    @endphp
    const STOK_BARANG_MAP = {!! json_encode($stokBarangMapData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};

    let keluarRowIdx = 0;
    let barangKeluarChoices = null;
    let unitTujuanChoices = null;

    function formatIdrOut(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function hitungUlangKeluar() {
        let jmlItem = 0;
        let totQty = 0;
        let totNilai = 0;

        $('#tbodyBarangKeluar tr.keluar-barang-row').each(function (i) {
            jmlItem++;
            $(this).find('.no-urut').text(i + 1);

            const qty = parseFloat($(this).find('.qty-keluar').val()) || 0;
            const harga = parseFloat($(this).find('.harga-keluar').val()) || 0;
            const sub = qty * harga;

            totQty += qty;
            totNilai += sub;
            $(this).find('.subtotal-keluar').text(formatIdrOut(sub));
        });

        $('#totalItemKeluar').text(jmlItem);
        $('#totalQtyKeluar').text(totQty);
        $('#totalNilaiKeluar').text(formatIdrOut(totNilai));
    }

    document.addEventListener('DOMContentLoaded', function () {
        const elBarang = document.getElementById('selectBarangKeluar');
        if (elBarang && typeof Choices !== 'undefined') {
            barangKeluarChoices = new Choices(elBarang, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Data tidak ditemukan',
                noChoicesText: 'Tidak ada pilihan'
            });

            elBarang.addEventListener('showDropdown', function () {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });

            elBarang.addEventListener('hideDropdown', function () {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }

        const elTujuan = document.getElementById('selectUnitTujuan');
        if (elTujuan && typeof Choices !== 'undefined') {
            unitTujuanChoices = new Choices(elTujuan, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Data tidak ditemukan',
                noChoicesText: 'Tidak ada pilihan'
            });

            elTujuan.addEventListener('showDropdown', function () {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });

            elTujuan.addEventListener('hideDropdown', function () {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }
    });

    $('#selectGudangOut').on('change', function () {
        const gudangVal = $(this).val();
        const url = new URL(window.location.href);
        url.searchParams.set('gudang', gudangVal);
        window.location.href = url.toString();
    });

    $('#btnTambahBarangKeluar').on('click', function () {
        const selectedVal = barangKeluarChoices
            ? barangKeluarChoices.getValue(true)
            : $('#selectBarangKeluar').val();

        const kodeDipilih = (Array.isArray(selectedVal) ? (selectedVal[0] || '') : (selectedVal || ''))
            .toString()
            .trim()
            .toUpperCase();

        if (!kodeDipilih) {
            Swal.fire({ icon: 'warning', title: 'Pilih Barang', text: 'Silakan pilih barang terlebih dahulu.' });
            return;
        }

        const infoBarang = STOK_BARANG_MAP[kodeDipilih];
        const opt = $('#selectBarangKeluar option').filter(function () {
            return ($(this).attr('value') || '').toString().trim().toUpperCase() === kodeDipilih;
        }).first();

        const kode = (infoBarang?.item_code || opt.attr('data-code') || kodeDipilih).toString().trim();
        const nama = (infoBarang?.item_name || opt.attr('data-name') || kode).toString().trim();
        const satuan = (infoBarang?.satuan || opt.attr('data-satuan') || 'PCS').toString().trim();
        const stokTersedia = infoBarang !== undefined
            ? parseFloat(infoBarang.stok_tersedia) || 0
            : (parseFloat(opt.attr('data-stok')) || 0);
        const hargaDefault = infoBarang !== undefined
            ? parseFloat(infoBarang.harga_satuan) || 0
            : (parseFloat(opt.attr('data-harga')) || 0);
        const qtyInput = parseFloat($('#inputQtyTambahKeluar').val()) || 0;

        if (qtyInput <= 0) {
            Swal.fire({ icon: 'warning', title: 'Qty Tidak Valid', text: 'Qty keluar harus lebih dari 0.' });
            return;
        }
        if (stokTersedia <= 0) {
            Swal.fire({ icon: 'error', title: 'Stok Kosong', text: `Stok ${nama} (${kode}) sedang kosong.` });
            return;
        }
        if (qtyInput > stokTersedia) {
            Swal.fire({
                icon: 'error',
                title: 'Melebihi Stok Tersedia',
                text: `Stok tersedia hanya ${stokTersedia} ${satuan}.`
            });
            return;
        }

        const existingRow = $(`#tbodyBarangKeluar tr.keluar-barang-row[data-code="${kode}"]`);
        if (existingRow.length > 0) {
            const currentQty = parseFloat(existingRow.find('.qty-keluar').val()) || 0;
            const nextQty = currentQty + qtyInput;
            if (nextQty > stokTersedia) {
                Swal.fire({
                    icon: 'error',
                    title: 'Melebihi Stok Tersedia',
                    text: `Total qty keluar (${nextQty}) melebihi stok tersedia (${stokTersedia} ${satuan}).`
                });
                return;
            }
            existingRow.find('.qty-keluar').val(nextQty);
            hitungUlangKeluar();
            return;
        }

        $('#rowKosongKeluar').remove();
        const idx = keluarRowIdx++;

        $('#tbodyBarangKeluar').append(`
            <tr class="keluar-barang-row" data-code="${kode}">
                <td class="font-mono-code fw-bold no-urut"></td>
                <td class="font-mono-code small">
                    ${kode}
                    <input type="hidden" name="items[${idx}][item_code]" value="${kode}">
                    <input type="hidden" name="items[${idx}][item_name]" value="${nama}">
                </td>
                <td class="text-start">
                    <div class="fw-bold">${nama}</div>
                    <div class="text-muted font-mono-code" style="font-size: 0.7rem;">Satuan: ${satuan}</div>
                </td>
                <td class="font-mono-code fw-bold text-success">${stokTersedia}</td>
                <td>
                    <input type="number" name="items[${idx}][qty]"
                        class="form-control cell-input font-mono-code text-end qty-keluar"
                        min="0.01" max="${stokTersedia}" step="0.01" value="${qtyInput}" required>
                </td>
                <td>
                    <input type="number" name="items[${idx}][harga]"
                        class="form-control cell-input font-mono-code text-end harga-keluar"
                        min="0" step="0.01" value="${hargaDefault}">
                </td>
                <td class="text-end font-mono-code fw-bold subtotal-keluar">${formatIdrOut(qtyInput * hargaDefault)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger js-hapus-keluar-row" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `);

        hitungUlangKeluar();
    });

    $(document).on('input', '.qty-keluar, .harga-keluar', function () {
        if ($(this).hasClass('qty-keluar')) {
            const maxStok = parseFloat($(this).attr('max'));
            const valQty = parseFloat($(this).val()) || 0;
            if (!isNaN(maxStok) && valQty > maxStok) {
                $(this).val(maxStok);
                Swal.fire({
                    icon: 'warning',
                    title: 'Disesuaikan ke Stok Maksimal',
                    text: `Qty keluar disesuaikan menjadi ${maxStok} sesuai stok tersedia.`
                });
            }
        }
        hitungUlangKeluar();
    });

    $(document).on('click', '.js-hapus-keluar-row', function () {
        $(this).closest('tr').remove();
        if ($('#tbodyBarangKeluar tr.keluar-barang-row').length === 0) {
            $('#tbodyBarangKeluar').html(`
                <tr id="rowKosongKeluar">
                    <td colspan="8" class="text-center py-4 text-muted">
                        Pilih barang pada dropdown di atas lalu klik <strong>Tambah ke Daftar</strong>.
                    </td>
                </tr>
            `);
        }
        hitungUlangKeluar();
    });

    $('#formBarangKeluar').on('submit', function (e) {
        e.preventDefault();

        if ($('#tbodyBarangKeluar tr.keluar-barang-row').length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Ada Barang',
                text: 'Tambahkan minimal satu barang ke daftar sebelum memproses barang keluar.'
            });
            return;
        }

        const tujuanVal = unitTujuanChoices
            ? unitTujuanChoices.getValue(true)
            : $('#selectUnitTujuan').val();
        const unitTujuan = (Array.isArray(tujuanVal) ? (tujuanVal[0] || '') : (tujuanVal || '')).toString().trim();

        if (!unitTujuan) {
            Swal.fire({
                icon: 'warning',
                title: 'Unit Tujuan Kosong',
                text: 'Pilih unit / depo tujuan pengeluaran terlebih dahulu.'
            });
            return;
        }

        const formEl = this;
        const actionUrl = $(formEl).attr('action');
        const formData = new FormData(formEl);
        formData.set('unit_tujuan', unitTujuan);

        $('#btnSimpanBarangKeluar').prop('disabled', true);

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
                throw new Error(data.message || 'Terjadi kesalahan saat memproses barang keluar.');
            }
            return data;
        })
        .then((data) => {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Diproses',
                text: data.message || 'Barang keluar berhasil diproses dari gudang.'
            }).then(() => {
                window.location.reload();
            });
        })
        .catch((err) => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memproses',
                text: err.message
            });
        })
        .finally(() => {
            $('#btnSimpanBarangKeluar').prop('disabled', false);
        });
    });
</script>
@endsection
