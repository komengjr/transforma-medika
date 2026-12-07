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

    .ent-card > .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 52%, #065f46 100%);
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

    .kpi-tile {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 14px 16px;
        height: 100%;
        background: rgba(79, 70, 229, 0.03);
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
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
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 10px 10px;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 9px 10px;
        vertical-align: middle;
        font-size: 0.8rem;
    }
</style>
@endsection

@section('content')
@php
    $periodeAwal   = $tglAwal ?? now()->startOfMonth()->toDateString();
    $periodeAkhir  = $tglAkhir ?? now()->toDateString();
    $gudangAktif   = $gudangFilter ?? 'SEMUA';
    $jenisAktif    = $jenisFilter ?? 'SEMUA';
    $jurnalAktif   = $statusJurnal ?? 'SEMUA';
    $listGudang    = $daftarGudang ?? [];
    $listAkun      = $daftarAkunJurnal ?? [];
    $listMutasi    = $daftarMutasi ?? collect();
    $listJurnal    = $riwayatJurnal ?? collect();
    $stat          = $ringkasan ?? [
        'total_masuk_nilai'   => 0,
        'total_masuk_qty'     => 0,
        'total_keluar_nilai'  => 0,
        'total_keluar_qty'    => 0,
        'selisih_nilai'       => 0,
        'jumlah_belum_posted' => 0,
        'jumlah_sudah_posted' => 0,
    ];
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
                            <i class="fas fa-book-journal-whills fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(52, 211, 153, 0.2); border: 1px solid rgba(52, 211, 153, 0.45); color: #6ee7b7;">
                                    <i class="fas fa-scale-balanced me-1"></i> LOGISTIK &amp; INTEGRASI AKUNTANSI
                                </span>
                                <span style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Periode: {{ $periodeAwal }} s/d {{ $periodeAkhir }}
                                </span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Laporan Barang Masuk &amp; Keluar <span class="fw-normal" style="color: #cbd5e1;">+ Posting Jurnal</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="font-mono-code fw-bold small">
                                <i class="fas fa-clock me-1 text-warning"></i> SIAP POSTING: {{ $stat['jumlah_belum_posted'] }} DOKUMEN
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI SUMMARY CARDS -->
<div class="row g-2 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-arrow-down-to-bracket text-success me-1"></i> Total Barang Masuk
            </div>
            <div class="fw-bold font-mono-code fs-3 text-success">
                Rp {{ number_format((float) $stat['total_masuk_nilai'], 0, ',', '.') }}
            </div>
            <div class="text-muted font-mono-code" style="font-size: 0.72rem;">
                Qty Masuk: {{ number_format((float) $stat['total_masuk_qty'], 0, ',', '.') }} unit
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-arrow-up-from-bracket text-warning me-1"></i> Total Barang Keluar
            </div>
            <div class="fw-bold font-mono-code fs-3 text-warning">
                Rp {{ number_format((float) $stat['total_keluar_nilai'], 0, ',', '.') }}
            </div>
            <div class="text-muted font-mono-code" style="font-size: 0.72rem;">
                Qty Keluar: {{ number_format((float) $stat['total_keluar_qty'], 0, ',', '.') }} unit
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-chart-line text-primary me-1"></i> Selisih Net Mutasi
            </div>
            <div class="fw-bold font-mono-code fs-3 text-primary">
                Rp {{ number_format((float) $stat['selisih_nilai'], 0, ',', '.') }}
            </div>
            <div class="text-muted font-mono-code" style="font-size: 0.72rem;">
                Masuk dikurangi Keluar
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-file-invoice-dollar text-info me-1"></i> Status Jurnal
            </div>
            <div class="fw-bold font-mono-code fs-3">
                <span class="text-success">{{ $stat['jumlah_sudah_posted'] }} Posted</span>
                <span class="text-muted">/</span>
                <span class="text-danger">{{ $stat['jumlah_belum_posted'] }} Belum</span>
            </div>
            <div class="text-muted font-mono-code" style="font-size: 0.72rem;">
                Total {{ $listMutasi->count() }} Dokumen Mutasi
            </div>
        </div>
    </div>
</div>

<!-- 3. FILTER LAPORAN -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-filter text-primary"></i>
            <h6 class="fw-bold mb-0">Filter Laporan Mutasi Masuk &amp; Keluar</h6>
        </div>
    </div>

    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ url()->current() }}" class="row g-2 align-items-end">
            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="filterTglAwal">Tanggal Awal</label>
                    <input type="date" id="filterTglAwal" name="tgl_awal" class="form-control ent-input font-mono-code"
                        value="{{ $periodeAwal }}">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="filterTglAkhir">Tanggal Akhir</label>
                    <input type="date" id="filterTglAkhir" name="tgl_akhir" class="form-control ent-input font-mono-code"
                        value="{{ $periodeAkhir }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="filterGudang">Gudang</label>
                    <select id="filterGudang" name="gudang" class="form-select ent-input">
                        @foreach ($listGudang as $gKode => $gNama)
                            <option value="{{ $gKode }}" {{ $gudangAktif === $gKode ? 'selected' : '' }}>
                                {{ $gNama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="filterJenis">Jenis Mutasi</label>
                    <select id="filterJenis" name="jenis" class="form-select ent-input">
                        <option value="SEMUA" {{ $jenisAktif === 'SEMUA' ? 'selected' : '' }}>Semua (Masuk &amp; Keluar)</option>
                        <option value="MASUK" {{ $jenisAktif === 'MASUK' ? 'selected' : '' }}>Barang Masuk Saja</option>
                        <option value="KELUAR" {{ $jenisAktif === 'KELUAR' ? 'selected' : '' }}>Barang Keluar Saja</option>
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="form-floating-custom">
                    <label for="filterStatusJurnal">Status Jurnal</label>
                    <select id="filterStatusJurnal" name="status_jurnal" class="form-select ent-input">
                        <option value="SEMUA" {{ $jurnalAktif === 'SEMUA' ? 'selected' : '' }}>Semua Status</option>
                        <option value="BELUM_POSTED" {{ $jurnalAktif === 'BELUM_POSTED' ? 'selected' : '' }}>Belum Posted</option>
                        <option value="SUDAH_POSTED" {{ $jurnalAktif === 'SUDAH_POSTED' ? 'selected' : '' }}>Sudah Posted</option>
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-1">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100" style="height: 44px;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. TABEL GABUNGAN BARANG MASUK & KELUAR + AKSI POSTING JURNAL -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table-list text-primary"></i>
            <h6 class="fw-bold mb-0">Daftar Transaksi Masuk &amp; Keluar Gudang</h6>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm ent-btn ent-btn-success px-3 py-2" id="btnBukaModalPostingBatch">
                <i class="fas fa-book-medical me-1"></i> Posting Jurnal Terpilih (<span id="countCheckedMutasi">0</span>)
            </button>
        </div>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-custom align-middle text-center" id="tabelLaporanMutasi">
                <thead>
                    <tr>
                        <th style="width: 38px;">
                            <input type="checkbox" class="form-check-input" id="checkAllMutasi" title="Pilih semua yang belum posted">
                        </th>
                        <th style="width: 42px;">No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>No. Dokumen</th>
                        <th>Gudang</th>
                        <th class="text-start">Sumber / Unit Tujuan</th>
                        <th>Item</th>
                        <th>Qty</th>
                        <th class="text-end">Total Nilai</th>
                        <th>Status Jurnal</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listMutasi as $idx => $row)
                        @php
                            $payloadRow = [
                                'row_key'      => $row->row_key,
                                'source_id'    => $row->source_id,
                                'jenis_mutasi' => $row->jenis_mutasi,
                                'no_dokumen'   => $row->no_dokumen,
                                'tanggal'      => $row->tanggal,
                                'gudang_code'  => $row->gudang_code,
                                'pihak_terkait'=> $row->pihak_terkait,
                                'nominal'      => $row->total_nilai,
                                'debit_kode'   => $row->default_debit_kode,
                                'debit_nama'   => $row->default_debit_nama,
                                'kredit_kode'  => $row->default_kredit_kode,
                                'kredit_nama'  => $row->default_kredit_nama,
                                'items'        => $row->items,
                            ];
                        @endphp
                        <tr>
                            <td>
                                @if (!$row->is_journal_posted)
                                    <input type="checkbox" class="form-check-input chk-mutasi-item"
                                        data-entry='{!! json_encode($payloadRow, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}'>
                                @else
                                    <i class="fas fa-lock text-muted" title="Sudah diposting ke jurnal"></i>
                                @endif
                            </td>
                            <td class="font-mono-code">{{ $idx + 1 }}</td>
                            <td class="font-mono-code">{{ $row->tanggal }}</td>
                            <td>
                                @if ($row->jenis_mutasi === 'MASUK')
                                    <span class="badge bg-success bg-opacity-10 text-white fw-bold">
                                        <i class="fas fa-arrow-down me-1"></i> MASUK
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-dark fw-bold">
                                        <i class="fas fa-arrow-up me-1"></i> KELUAR
                                    </span>
                                @endif
                            </td>
                            <td class="font-mono-code fw-bold text-primary">{{ $row->no_dokumen }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-white">{{ $row->gudang_code }}</span></td>
                            <td class="text-start">
                                <div class="fw-semibold">{{ $row->pihak_terkait }}</div>
                                <div class="text-muted small">{{ $row->keterangan }}</div>
                            </td>
                            <td class="font-mono-code">{{ $row->total_item }}</td>
                            <td class="font-mono-code fw-bold">{{ $row->total_qty }}</td>
                            <td class="text-end font-mono-code fw-bold {{ $row->jenis_mutasi === 'MASUK' ? 'text-success' : 'text-warning' }}">
                                Rp {{ number_format((float) $row->total_nilai, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($row->is_journal_posted)
                                    <span class="badge bg-success text-white font-mono-code">
                                        <i class="fas fa-check-circle me-1"></i> POSTED
                                    </span>
                                    <div class="font-mono-code text-muted mt-1" style="font-size: 0.68rem;">
                                        {{ $row->journal_code }}
                                    </div>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-white">
                                        Belum Posted
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary js-detail-mutasi"
                                        data-entry='{!! json_encode($payloadRow, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}'
                                        title="Lihat Rincian Item">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    @if (!$row->is_journal_posted)
                                        <button type="button" class="btn btn-sm ent-btn ent-btn-success px-2 js-posting-satu"
                                            data-entry='{!! json_encode($payloadRow, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}'
                                            title="Posting Dokumen Ini ke Jurnal">
                                            <i class="fas fa-book-medical me-1"></i> Jurnal
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">
                                Tidak ada data mutasi barang masuk maupun keluar pada periode yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 5. RIWAYAT JURNAL YANG SUDAH DIPOSTING -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-book text-primary"></i>
            <h6 class="fw-bold mb-0">Riwayat Posting Jurnal Logistik (log_jurnal_mutasi)</h6>
        </div>
        <span class="badge bg-secondary bg-opacity-10 text-muted font-mono-code">{{ $listJurnal->count() }} Jurnal</span>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-custom align-middle text-center">
                <thead>
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>No. Jurnal</th>
                        <th>Tgl Jurnal</th>
                        <th>No. Dokumen Ref</th>
                        <th>Jenis</th>
                        <th class="text-start">Akun Debit</th>
                        <th class="text-start">Akun Kredit</th>
                        <th class="text-end">Nominal</th>
                        <th>Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listJurnal as $idx => $jr)
                        <tr>
                            <td class="font-mono-code">{{ $idx + 1 }}</td>
                            <td class="font-mono-code fw-bold text-primary">{{ $jr->journal_code }}</td>
                            <td class="font-mono-code">{{ $jr->tgl_jurnal }}</td>
                            <td class="font-mono-code">{{ $jr->no_dokumen_ref }}</td>
                            <td>
                                <span class="badge {{ $jr->jenis_transaksi === 'MASUK' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $jr->jenis_transaksi }}
                                </span>
                            </td>
                            <td class="text-start small">
                                <span class="font-mono-code fw-bold">{{ $jr->akun_debit_kode }}</span> &mdash; {{ $jr->akun_debit_nama }}
                            </td>
                            <td class="text-start small">
                                <span class="font-mono-code fw-bold">{{ $jr->akun_kredit_kode }}</span> &mdash; {{ $jr->akun_kredit_nama }}
                            </td>
                            <td class="text-end font-mono-code fw-bold text-success">
                                Rp {{ number_format((float) $jr->nominal_debit, 0, ',', '.') }}
                            </td>
                            <td class="small">{{ $jr->posted_by ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Belum ada transaksi logistik yang diposting ke jurnal.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL RINCIAN ITEM DOKUMEN -->
<div class="modal fade" id="modalDetailMutasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">
                    <i class="fas fa-list-ul text-primary me-1"></i> Rincian Barang Dokumen <span id="detailNoDokumen" class="font-mono-code text-primary"></span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-custom align-middle text-center">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th class="text-start">Nama Barang</th>
                                <th>Batch</th>
                                <th>Qty</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyDetailMutasiModal"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI & MAPPING AKUN POSTING JURNAL -->
<div class="modal fade" id="modalPostingJurnal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <form id="formPostingJurnal" action="{{ route('post_journal_product_in_out') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">
                        <i class="fas fa-book-journal-whills text-success me-1"></i> Konfirmasi Posting ke Jurnal Akuntansi
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-4">
                            <div class="form-floating-custom">
                                <label for="inputTglJurnal">Tanggal Posting Jurnal</label>
                                <input type="date" id="inputTglJurnal" name="tgl_jurnal"
                                    class="form-control ent-input font-mono-code" value="{{ now()->toDateString() }}" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="form-floating-custom">
                                <label for="inputCatatanJurnal">Catatan / Memo Jurnal (Opsional)</label>
                                <input type="text" id="inputCatatanJurnal" name="catatan_jurnal"
                                    class="form-control ent-input" placeholder="Misal: Posting mutasi gudang periode berjalan">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-custom align-middle text-center">
                            <thead>
                                <tr>
                                    <th>No. Dokumen</th>
                                    <th>Jenis</th>
                                    <th>Akun Debit</th>
                                    <th>Akun Kredit</th>
                                    <th class="text-end">Nominal (Debit = Kredit)</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyPreviewJurnal"></tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <div class="font-mono-code small fw-bold">
                        Total Posting: <span id="totalNominalPostingModal" class="text-success">Rp 0</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn ent-btn ent-btn-success px-4" id="btnSubmitPostingJurnal">
                            <i class="fas fa-check-circle me-1"></i> Posting Sekarang ke Jurnal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @php
        $akunJurnalList = $listAkun;
    @endphp
    const DAFTAR_AKUN_JURNAL = {!! json_encode($akunJurnalList, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};

    function formatIdrLap(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function updateCheckedCounter() {
        const jml = $('.chk-mutasi-item:checked').length;
        $('#countCheckedMutasi').text(jml);
    }

    $('#checkAllMutasi').on('change', function () {
        const checked = $(this).is(':checked');
        $('.chk-mutasi-item').prop('checked', checked);
        updateCheckedCounter();
    });

    $(document).on('change', '.chk-mutasi-item', function () {
        updateCheckedCounter();
    });

    $(document).on('click', '.js-detail-mutasi', function () {
        const entry = $(this).data('entry');
        $('#detailNoDokumen').text(entry.no_dokumen || '-');
        const items = Array.isArray(entry.items) ? entry.items : [];
        const tbody = $('#tbodyDetailMutasiModal');
        tbody.empty();

        if (items.length === 0) {
            tbody.html('<tr><td colspan="7" class="text-center py-3 text-muted">Tidak ada rincian item tersimpan.</td></tr>');
        } else {
            items.forEach(function (it, idx) {
                tbody.append(`
                    <tr>
                        <td class="font-mono-code">${idx + 1}</td>
                        <td class="font-mono-code small">${it.item_code}</td>
                        <td class="text-start fw-semibold">${it.item_name}</td>
                        <td class="font-mono-code small">${it.no_batch || '-'}</td>
                        <td class="font-mono-code fw-bold">${it.qty} ${it.satuan || ''}</td>
                        <td class="text-end font-mono-code">${formatIdrLap(it.harga_satuan)}</td>
                        <td class="text-end font-mono-code fw-bold text-primary">${formatIdrLap(it.subtotal)}</td>
                    </tr>
                `);
            });
        }

        const modalEl = document.getElementById('modalDetailMutasi');
        new bootstrap.Modal(modalEl).show();
    });

    function buildAkunOptions(selectedKode) {
        return DAFTAR_AKUN_JURNAL.map(function (ak) {
            const sel = ak.kode === selectedKode ? 'selected' : '';
            return `<option value="${ak.kode}" data-nama="${ak.nama}" ${sel}>${ak.kode} - ${ak.nama}</option>`;
        }).join('');
    }

    function bukaModalPosting(entries) {
        if (!Array.isArray(entries) || entries.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Transaksi',
                text: 'Centang minimal satu transaksi yang belum diposting ke jurnal.'
            });
            return;
        }

        const tbody = $('#tbodyPreviewJurnal');
        tbody.empty();
        let totalNominal = 0;

        entries.forEach(function (ent, idx) {
            const nom = parseFloat(ent.nominal) || 0;
            totalNominal += nom;

            tbody.append(`
                <tr class="row-preview-jurnal">
                    <td class="font-mono-code fw-bold text-primary">
                        ${ent.no_dokumen}
                        <input type="hidden" name="entries[${idx}][jenis_mutasi]" value="${ent.jenis_mutasi}">
                        <input type="hidden" name="entries[${idx}][source_id]" value="${ent.source_id}">
                        <input type="hidden" name="entries[${idx}][no_dokumen]" value="${ent.no_dokumen}">
                        <input type="hidden" name="entries[${idx}][gudang_code]" value="${ent.gudang_code}">
                        <input type="hidden" name="entries[${idx}][nominal]" value="${nom}">
                    </td>
                    <td>
                        <span class="badge ${ent.jenis_mutasi === 'MASUK' ? 'bg-success' : 'bg-warning text-dark'}">
                            ${ent.jenis_mutasi}
                        </span>
                    </td>
                    <td>
                        <select name="entries[${idx}][debit_kode]" class="form-select form-select-sm js-select-debit">
                            ${buildAkunOptions(ent.debit_kode)}
                        </select>
                        <input type="hidden" name="entries[${idx}][debit_nama]" class="inp-debit-nama" value="${ent.debit_nama}">
                    </td>
                    <td>
                        <select name="entries[${idx}][kredit_kode]" class="form-select form-select-sm js-select-kredit">
                            ${buildAkunOptions(ent.kredit_kode)}
                        </select>
                        <input type="hidden" name="entries[${idx}][kredit_nama]" class="inp-kredit-nama" value="${ent.kredit_nama}">
                    </td>
                    <td class="text-end font-mono-code fw-bold text-success">
                        ${formatIdrLap(nom)}
                    </td>
                </tr>
            `);
        });

        $('#totalNominalPostingModal').text(formatIdrLap(totalNominal));
        const modalEl = document.getElementById('modalPostingJurnal');
        new bootstrap.Modal(modalEl).show();
    }

    $(document).on('change', '.js-select-debit', function () {
        const nama = $(this).find('option:selected').data('nama') || '';
        $(this).closest('td').find('.inp-debit-nama').val(nama);
    });

    $(document).on('change', '.js-select-kredit', function () {
        const nama = $(this).find('option:selected').data('nama') || '';
        $(this).closest('td').find('.inp-kredit-nama').val(nama);
    });

    $(document).on('click', '.js-posting-satu', function () {
        const entry = $(this).data('entry');
        bukaModalPosting([entry]);
    });

    $('#btnBukaModalPostingBatch').on('click', function () {
        const selectedEntries = [];
        $('.chk-mutasi-item:checked').each(function () {
            const ent = $(this).data('entry');
            if (ent) {
                selectedEntries.push(ent);
            }
        });
        bukaModalPosting(selectedEntries);
    });

    $('#formPostingJurnal').on('submit', function (e) {
        e.preventDefault();

        const formEl = this;
        const actionUrl = $(formEl).attr('action');
        const formData = new FormData(formEl);

        $('#btnSubmitPostingJurnal').prop('disabled', true);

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
                throw new Error(data.message || 'Gagal memposting transaksi ke jurnal.');
            }
            return data;
        })
        .then((data) => {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Diposting ke Jurnal',
                text: data.message
            }).then(() => {
                window.location.reload();
            });
        })
        .catch((err) => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Posting Jurnal',
                text: err.message
            });
        })
        .finally(() => {
            $('#btnSubmitPostingJurnal').prop('disabled', false);
        });
    });
</script>
@endsection
