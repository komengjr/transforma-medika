@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-emerald: #059669;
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

    .ent-card > .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #065f46 100%);
        border: 1px solid rgba(52, 211, 153, 0.35);
        border-radius: 16px;
        color: #ffffff;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .kpi-tile {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 14px 16px;
        height: 100%;
        background: rgba(79, 70, 229, 0.03);
    }

    .form-floating-custom {
        position: relative;
        z-index: 1;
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

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        --bs-table-bg: transparent;
        --bs-table-hover-bg: rgba(79, 70, 229, 0.06);
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.09) !important;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 10px 8px;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        padding: 8px;
        vertical-align: middle;
        font-size: 0.8rem;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        font-size: 0.8rem;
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
</style>
@endsection

@section('content')
@php
    $listGudang    = $daftarGudang ?? [];
    $listJadwal    = $jadwalList ?? collect();
    $opname        = $activeSchedule ?? null;
    $items         = $detailItems ?? collect();
    $listKategori  = $kategoriList ?? collect();
    $katMaster     = $masterKategori ?? collect();
    $katAktif      = $kategoriFilter ?? 'SEMUA';
    $statusAktif   = $statusFilter ?? 'SEMUA';
    $isLocked      = $opname && $opname->status === 'COMPLETED';
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-clipboard-check fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="badge bg-success bg-opacity-25 text-white border border-success">
                                    <i class="fas fa-boxes-stacked me-1"></i> AUDIT &amp; STOK FISIK GUDANG
                                </span>
                                @if ($opname)
                                    <span class="font-mono-code small text-warning fw-bold">
                                        Sesi Aktif: {{ $opname->no_opname }}
                                    </span>
                                @endif
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Stock Opname Barang Logistik
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalBuatJadwalSO">
                            <i class="fas fa-calendar-plus me-1"></i> Buat Jadwal Stock Opname Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. PILIH JADWAL & FILTER KATEGORI -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-calendar-days text-primary"></i>
            <h6 class="fw-bold mb-0">Pilih Jadwal Stock Opname &amp; Filter Kategori Barang</h6>
        </div>

        @if ($opname)
            <span class="badge {{ $opname->status === 'COMPLETED' ? 'bg-success' : 'bg-warning text-dark' }} font-mono-code">
                STATUS: {{ $opname->status }}
            </span>
        @endif
    </div>

    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ url()->current() }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="selectJadwalSO">Jadwal Stock Opname</label>
                    <select id="selectJadwalSO" name="id_opname" class="form-select ent-input font-mono-code" onchange="this.form.submit()">
                        @forelse ($listJadwal as $jdw)
                            <option value="{{ $jdw->id_stockopname }}" {{ ($opname && $opname->id_stockopname == $jdw->id_stockopname) ? 'selected' : '' }}>
                                {{ $jdw->no_opname }} | {{ $jdw->tgl_opname }} ({{ $jdw->gudang_code }} - {{ $jdw->status }})
                            </option>
                        @empty
                            <option value="">-- Belum Ada Jadwal Stock Opname --</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="form-floating-custom">
                    <label for="filterKategoriSO">Cek Berdasarkan Kategori</label>
                    <select id="filterKategoriSO" name="kategori" class="form-select ent-input" onchange="this.form.submit()">
                        <option value="SEMUA" {{ $katAktif === 'SEMUA' ? 'selected' : '' }}>Semua Kategori ({{ $opname->total_item ?? 0 }} Item)</option>
                        @foreach ($listKategori as $kat)
                            <option value="{{ $kat }}" {{ $katAktif === $kat ? 'selected' : '' }}>
                                Kategori: {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="form-floating-custom">
                    <label for="filterSelisihSO">Filter Status Selisih</label>
                    <select id="filterSelisihSO" name="filter_selisih" class="form-select ent-input" onchange="this.form.submit()">
                        <option value="SEMUA" {{ $statusAktif === 'SEMUA' ? 'selected' : '' }}>Semua Item</option>
                        <option value="BELUM_CEK" {{ $statusAktif === 'BELUM_CEK' ? 'selected' : '' }}>Belum Dicek Fisik</option>
                        <option value="SELISIH" {{ $statusAktif === 'SELISIH' ? 'selected' : '' }}>Ada Selisih (+/-)</option>
                        <option value="SESUAI" {{ $statusAktif === 'SESUAI' ? 'selected' : '' }}>Sesuai (Selisih 0)</option>
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-2">
                <div class="form-floating-custom">
                    <label for="cariBarangLive">Cari Kode / Nama</label>
                    <input type="text" id="cariBarangLive" class="form-control ent-input" placeholder="Ketik nama/kode...">
                </div>
            </div>
        </form>
    </div>
</div>

@if ($opname)
<!-- 3. KPI RINGKASAN SESI OPNAME -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Total Barang Aktif</div>
            <div class="fw-bold font-mono-code fs-3 text-primary">{{ $opname->total_item }} Item</div>
            <div class="text-muted small">Gudang: <strong>{{ $opname->gudang_code }}</strong> ({{ $opname->tgl_opname }})</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Item Sesuai vs Selisih</div>
            <div class="fw-bold font-mono-code fs-3">
                <span class="text-success">{{ $opname->total_item_sesuai }} Sesuai</span>
                <span class="text-muted">/</span>
                <span class="text-danger">{{ $opname->total_item_selisih }} Selisih</span>
            </div>
            <div class="text-muted small">Filter Kategori: {{ $katAktif }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Nilai Stok Sistem</div>
            <div class="fw-bold font-mono-code fs-3">
                Rp {{ number_format((float) $opname->total_nilai_sistem, 0, ',', '.') }}
            </div>
            <div class="text-muted small">Nilai Fisik: Rp {{ number_format((float) $opname->total_nilai_fisik, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Total Nilai Selisih</div>
            <div class="fw-bold font-mono-code fs-3 {{ (float) $opname->total_nilai_selisih < 0 ? 'text-danger' : 'text-success' }}">
                Rp {{ number_format((float) $opname->total_nilai_selisih, 0, ',', '.') }}
            </div>
            <div class="text-muted small">Selisih = Nilai Fisik - Sistem</div>
        </div>
    </div>
</div>

<!-- 4. TABEL PENGECEKAN STOK FISIK BARANG AKTIF -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list-check text-primary"></i>
            <h6 class="fw-bold mb-0">Daftar Barang Aktif (Stok &gt; 0) &mdash; {{ $opname->no_opname }}</h6>
        </div>

        @if (!$isLocked)
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3 py-2" id="btnSimpanHasilSO">
                    <i class="fas fa-save me-1"></i> Simpan Hasil Cek Fisik
                </button>
                <button type="button" class="btn btn-sm ent-btn ent-btn-success px-3 py-2" id="btnFinalisasiSO">
                    <i class="fas fa-lock me-1"></i> Finalisasi &amp; Sesuaikan Stok
                </button>
            </div>
        @else
            <span class="badge bg-success px-3 py-2">
                <i class="fas fa-check-double me-1"></i> Selesai Difinalisasi oleh {{ $opname->finalized_by ?? '-' }}
            </span>
        @endif
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-custom align-middle text-center" id="tabelDetailSO">
                <thead>
                    <tr>
                        <th style="width: 40px;">Cek</th>
                        <th style="width: 42px;">No</th>
                        <th>Kategori</th>
                        <th>Kode Barang</th>
                        <th class="text-start">Nama Barang</th>
                        <th>Batch</th>
                        <th>Stok Sistem</th>
                        <th style="width: 130px;">Stok Fisik</th>
                        <th>Selisih Qty</th>
                        <th class="text-end">Nilai Selisih</th>
                        <th style="width: 200px;">Catatan Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $idx => $it)
                        @php
                            $selQty = (float) $it->selisih_qty;
                        @endphp
                        <tr class="row-so-item"
                            data-id-detail="{{ $it->id_stockopname_detail }}"
                            data-stok-sistem="{{ (float) $it->stok_sistem }}"
                            data-harga-satuan="{{ (float) $it->harga_satuan }}">
                            <td>
                                <input type="checkbox" class="form-check-input inp-so-checked"
                                    {{ (int) $it->is_checked === 1 ? 'checked' : '' }}
                                    {{ $isLocked ? 'disabled' : '' }}>
                            </td>
                            <td class="font-mono-code">{{ $idx + 1 }}</td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-white">{{ $it->kategori }}</span>
                            </td>
                            <td class="font-mono-code fw-bold">{{ $it->item_code }}</td>
                            <td class="text-start">
                                <div class="fw-semibold">{{ $it->item_name }}</div>
                                <div class="text-muted small">Satuan: {{ $it->satuan }} | Harga: Rp {{ number_format((float) $it->harga_satuan, 0, ',', '.') }}</div>
                            </td>
                            <td class="font-mono-code small">{{ $it->no_batch ?: '-' }}</td>
                            <td class="font-mono-code fw-bold">{{ number_format((float) $it->stok_sistem, 2, '.', '') }}</td>
                            <td>
                                <input type="number" step="0.01" min="0"
                                    class="form-control form-control-sm text-center font-mono-code fw-bold inp-so-fisik"
                                    value="{{ number_format((float) $it->stok_fisik, 2, '.', '') }}"
                                    {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td class="font-mono-code fw-bold cell-selisih-qty {{ $selQty < 0 ? 'text-danger' : ($selQty > 0 ? 'text-success' : 'text-muted') }}">
                                {{ $selQty > 0 ? '+' : '' }}{{ number_format($selQty, 2, '.', '') }}
                            </td>
                            <td class="text-end font-mono-code fw-bold cell-nilai-selisih {{ (float) $it->nilai_selisih < 0 ? 'text-danger' : ((float) $it->nilai_selisih > 0 ? 'text-success' : 'text-muted') }}">
                                Rp {{ number_format((float) $it->nilai_selisih, 0, ',', '.') }}
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm inp-so-catatan"
                                    value="{{ $it->catatan_selisih }}"
                                    placeholder="Keterangan selisih..."
                                    {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">
                                Tidak ada barang aktif pada kategori atau filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="ent-card">
    <div class="card-body text-center py-5">
        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
        <h6 class="fw-bold">Belum Ada Jadwal Stock Opname</h6>
        <p class="text-muted small mb-3">Klik tombol <strong>Buat Jadwal Stock Opname Baru</strong> untuk memuat otomatis seluruh barang aktif yang masih memiliki stok.</p>
        <button type="button" class="btn ent-btn ent-btn-success px-4" data-bs-toggle="modal" data-bs-target="#modalBuatJadwalSO">
            <i class="fas fa-plus-circle me-1"></i> Buat Jadwal Sekarang
        </button>
    </div>
</div>
@endif

<!-- MODAL BUAT JADWAL STOCK OPNAME BARU -->
<div class="modal fade" id="modalBuatJadwalSO" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <form id="formBuatJadwalSO" action="{{ route('create_schedule_stockopname') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">
                        <i class="fas fa-calendar-plus text-success me-1"></i> Buat Jadwal Stock Opname Baru
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <div class="form-floating-custom">
                                <label for="inputTglOpname">Tanggal Stock Opname</label>
                                <input type="date" id="inputTglOpname" name="tgl_opname"
                                    class="form-control ent-input font-mono-code" value="{{ now()->toDateString() }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-floating-custom">
                                <label for="inputGudangSO">Gudang Logistik</label>
                                <select id="inputGudangSO" name="gudang_code" class="form-select ent-input" required>
                                    @foreach ($listGudang as $gKode => $gNama)
                                        <option value="{{ $gKode }}">{{ $gNama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating-custom">
                                <label for="inputKategoriAwalSO">Filter Kategori Barang Aktif</label>
                                <select id="inputKategoriAwalSO" name="kategori_filter" class="form-select ent-input">
                                    <option value="SEMUA">SEMUA KATEGORI (Semua Barang Aktif Berstok &gt; 0)</option>
                                    @foreach ($katMaster as $km)
                                        <option value="{{ $km }}">Hanya Kategori: {{ $km }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating-custom">
                                <label for="inputKeteranganSO">Catatan Jadwal (Opsional)</label>
                                <input type="text" id="inputKeteranganSO" name="keterangan"
                                    class="form-control ent-input" placeholder="Contoh: Stock Opname Bulanan Gudang">
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info small mt-3 mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        Saat jadwal dibuat, sistem otomatis menarik semua <strong>barang aktif yang masih memiliki stok (&gt; 0)</strong> ke dalam daftar pengecekan.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn ent-btn ent-btn-success px-4" id="btnSubmitJadwalSO">
                        <i class="fas fa-check-circle me-1"></i> Buat Jadwal &amp; Muat Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function formatRupiahSO(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    // Pencarian cepat di tabel berdasarkan kode / nama barang
    $('#cariBarangLive').on('keyup', function () {
        const keyword = $(this).val().toLowerCase().trim();
        $('#tabelDetailSO tbody tr.row-so-item').each(function () {
            const rowText = $(this).text().toLowerCase();
            $(this).toggle(rowText.indexOf(keyword) !== -1);
        });
    });

    // Hitung selisih real-time saat stok fisik diubah
    $(document).on('input', '.inp-so-fisik', function () {
        const tr = $(this).closest('tr.row-so-item');
        const stokSistem = parseFloat(tr.data('stok-sistem')) || 0;
        const hargaSatuan = parseFloat(tr.data('harga-satuan')) || 0;
        const stokFisik = parseFloat($(this).val()) || 0;

        const selisihQty = stokFisik - stokSistem;
        const nilaiSelisih = selisihQty * hargaSatuan;

        const cellQty = tr.find('.cell-selisih-qty');
        const cellNilai = tr.find('.cell-nilai-selisih');

        cellQty.text((selisihQty > 0 ? '+' : '') + selisihQty.toFixed(2));
        cellQty.removeClass('text-danger text-success text-muted')
            .addClass(selisihQty < 0 ? 'text-danger' : (selisihQty > 0 ? 'text-success' : 'text-muted'));

        cellNilai.text(formatRupiahSO(nilaiSelisih));
        cellNilai.removeClass('text-danger text-success text-muted')
            .addClass(nilaiSelisih < 0 ? 'text-danger' : (nilaiSelisih > 0 ? 'text-success' : 'text-muted'));

        // Otomatis centang baris sebagai sudah dicek
        tr.find('.inp-so-checked').prop('checked', true);
    });

    // Submit Buat Jadwal Stock Opname
    $('#formBuatJadwalSO').on('submit', function (e) {
        e.preventDefault();
        const formEl = this;
        const formData = new FormData(formEl);

        $('#btnSubmitJadwalSO').prop('disabled', true);

        fetch($(formEl).attr('action'), {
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
                throw new Error(data.message || 'Gagal membuat jadwal stock opname.');
            }
            return data;
        })
        .then((data) => {
            Swal.fire({
                icon: 'success',
                title: 'Jadwal Berhasil Dibuat',
                text: data.message
            }).then(() => {
                const url = new URL(window.location.href);
                url.searchParams.set('id_opname', data.id_stockopname);
                url.searchParams.set('kategori', 'SEMUA');
                window.location.href = url.toString();
            });
        })
        .catch((err) => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: err.message
            });
        })
        .finally(() => {
            $('#btnSubmitJadwalSO').prop('disabled', false);
        });
    });

    function kumpulkanPayloadItemSO() {
        const items = [];
        $('#tabelDetailSO tbody tr.row-so-item').each(function () {
            const tr = $(this);
            items.push({
                id_detail: parseInt(tr.data('id-detail'), 10),
                stok_fisik: parseFloat(tr.find('.inp-so-fisik').val()) || 0,
                is_checked: tr.find('.inp-so-checked').is(':checked') ? 1 : 0,
                catatan_selisih: tr.find('.inp-so-catatan').val() || ''
            });
        });
        return items;
    }

    // Simpan hasil cek fisik (Draft / In Progress)
    $('#btnSimpanHasilSO').on('click', function () {
        const idOpname = {{ $opname ? (int) $opname->id_stockopname : 0 }};
        const items = kumpulkanPayloadItemSO();

        if (!idOpname || items.length === 0) {
            return;
        }

        $('#btnSimpanHasilSO').prop('disabled', true);

        fetch("{{ route('save_items_stockopname') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                id_stockopname: idOpname,
                items: items
            })
        })
        .then(async (res) => {
            const data = await res.json();
            if (!res.ok || data.status === 'error') {
                throw new Error(data.message || 'Gagal menyimpan hasil stock opname.');
            }
            return data;
        })
        .then((data) => {
            Swal.fire({
                icon: 'success',
                title: 'Tersimpan',
                text: data.message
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
            $('#btnSimpanHasilSO').prop('disabled', false);
        });
    });

    // Finalisasi Stock Opname (Simpan dulu lalu kunci & sesuaikan stok)
    $('#btnFinalisasiSO').on('click', function () {
        const idOpname = {{ $opname ? (int) $opname->id_stockopname : 0 }};
        const items = kumpulkanPayloadItemSO();

        if (!idOpname) {
            return;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Finalisasi Stock Opname?',
            text: 'Stok sistem akan diperbarui sesuai hasil fisik dan dokumen penyesuaian otomatis dibuat. Sesi tidak dapat diubah lagi setelah difinalisasi.',
            showCancelButton: true,
            confirmButtonText: 'Ya, Finalisasi Sekarang',
            cancelButtonText: 'Batal'
        }).then(async (result) => {
            if (!result.isConfirmed) {
                return;
            }

            try {
                // 1. Jika ada item yang tampil di tabel, simpan dulu perubahannya
                if (items.length > 0) {
                    const resSave = await fetch("{{ route('save_items_stockopname') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            id_stockopname: idOpname,
                            items: items
                        })
                    });
                    const dataSave = await resSave.json();
                    if (!resSave.ok || dataSave.status === 'error') {
                        throw new Error(dataSave.message || 'Gagal menyimpan data sebelum finalisasi.');
                    }
                }

                // 2. Jalankan finalisasi & penyesuaian stok
                const resFin = await fetch("{{ route('finalize_stockopname') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        id_stockopname: idOpname
                    })
                });
                const dataFin = await resFin.json();
                if (!resFin.ok || dataFin.status === 'error') {
                    throw new Error(dataFin.message || 'Gagal memfinalisasi stock opname.');
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Stock Opname Selesai',
                    text: dataFin.message
                }).then(() => {
                    window.location.reload();
                });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Proses Gagal',
                    text: err.message
                });
            }
        });
    });
</script>
@endsection
