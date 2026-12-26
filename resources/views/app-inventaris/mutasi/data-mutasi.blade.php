@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.24);
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"], .dark {
        --ent-surface: #0f172a;
    }

    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .font-mono-code { font-family: 'JetBrains Mono', monospace; }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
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
        font-size: 0.82rem;
    }

    .ent-kpi {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 14px 16px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        height: 100%;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.08) !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap;
    }

    .table-custom td {
        vertical-align: middle;
        border-color: var(--ent-grid-border) !important;
    }

    /* Print Rekap Tabel */
    .report-print-header { display: none; }

    @media print {
        body * { visibility: hidden !important; }
        #reportPrintArea, #reportPrintArea * { visibility: visible !important; }
        #reportPrintArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
            border: none !important;
        }
        .no-print { display: none !important; }
        .report-print-header { display: block !important; margin-bottom: 16px; }
    }
</style>
@endsection

@section('content')
@php
    $mutasiCol  = collect($mutasiList ?? []);
    $detailsMap = collect($detailsByHeader ?? []);

    $totalOrder    = $mutasiCol->count();
    $totalDraft    = $mutasiCol->where('status_mutasi', 'DRAFT')->count();
    $totalApproved = $mutasiCol->where('status_mutasi', 'APPROVED')->count();
    $totalRejected = $mutasiCol->where('status_mutasi', 'REJECTED')->count();
    $totalQtyAll   = $mutasiCol->sum(fn($m) => (int) ($m->total_qty ?? 0));

    $totalNilaiAll = $detailsMap->flatten(1)->sum(function ($d) {
        return (int) ($d->qty_mutasi ?? 0) * (int) ($d->inv_data_master_harga ?? 0);
    });

    $urlOrderMutasi = \Illuminate\Support\Facades\Route::has('menu_order_mutasi')
        ? route('menu_order_mutasi', ['akses' => $akses, 'id' => $code])
        : url()->current();
    $urlApprove = \Illuminate\Support\Facades\Route::has('mutasi_order_approve')
        ? route('mutasi_order_approve', ['akses' => $akses, 'id' => $code])
        : '#';
    $urlReject = \Illuminate\Support\Facades\Route::has('mutasi_order_reject')
        ? route('mutasi_order_reject', ['akses' => $akses, 'id' => $code])
        : '#';
    $urlDestroy = \Illuminate\Support\Facades\Route::has('mutasi_order_destroy')
        ? route('mutasi_order_destroy', ['akses' => $akses, 'id' => $code, 'mutasiId' => '__ID__'])
        : '#';
@endphp

<!-- Hero Banner -->
<div class="card ent-hero-banner text-white mb-4 no-print">
    <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <span class="ent-badge mb-2" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                <i class="fas fa-clipboard-list me-1"></i> Inventaris &bull; Data Mutasi &amp; BAST
            </span>
            <h4 class="text-white fw-bold mb-1">Data Mutasi &amp; Berita Acara Penyerahan</h4>
            <p class="small mb-0" style="color: #cbd5e1;">
                Monitoring status mutasi/disposal, preview BAST penyerahan barang, approval, dan cetak laporan rekapitulasi.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ $urlOrderMutasi }}" class="btn ent-btn btn-light text-primary px-3 py-2">
                <i class="fas fa-plus me-1"></i> Order Mutasi Baru
            </a>
            <button type="button" class="btn ent-btn btn-outline-light px-3 py-2" id="btnPrintRekap">
                <i class="fas fa-print me-1"></i> Cetak Rekap Laporan
            </button>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4 no-print">
    <div class="col-6 col-xl-2">
        <div class="ent-kpi border-start border-4 border-primary">
            <div class="text-uppercase text-muted fw-bold" style="font-size: 0.68rem;">Total Order</div>
            <div class="fs-2 fw-bold text-primary font-mono-code mt-1">{{ $totalOrder }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="ent-kpi border-start border-4 border-warning">
            <div class="text-uppercase text-muted fw-bold" style="font-size: 0.68rem;">Draft</div>
            <div class="fs-2 fw-bold text-warning font-mono-code mt-1">{{ $totalDraft }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="ent-kpi border-start border-4 border-success">
            <div class="text-uppercase text-muted fw-bold" style="font-size: 0.68rem;">Approved</div>
            <div class="fs-2 fw-bold text-success font-mono-code mt-1">{{ $totalApproved }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="ent-kpi border-start border-4 border-danger">
            <div class="text-uppercase text-muted fw-bold" style="font-size: 0.68rem;">Rejected</div>
            <div class="fs-2 fw-bold text-danger font-mono-code mt-1">{{ $totalRejected }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="ent-kpi border-start border-4 border-info">
            <div class="text-uppercase text-muted fw-bold" style="font-size: 0.68rem;">Total Qty</div>
            <div class="fs-2 fw-bold text-info font-mono-code mt-1">{{ number_format($totalQtyAll) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="ent-kpi border-start border-4 border-secondary">
            <div class="text-uppercase text-muted fw-bold" style="font-size: 0.68rem;">Est. Nilai Aset</div>
            <div class="fs--2 fw-bold font-mono-code mt-1">Rp {{ number_format($totalNilaiAll, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="ent-card mb-4 no-print">
    <div class="card-body p-3 p-md-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" id="fltTglMulai" class="form-control form-control-sm font-mono-code">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" id="fltTglSelesai" class="form-control form-control-sm font-mono-code">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Jenis</label>
                <select id="fltJenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="MUTASI">MUTASI</option>
                    <option value="DISPOSAL">DISPOSAL</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select id="fltStatus" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="DRAFT">DRAFT</option>
                    <option value="APPROVED">APPROVED</option>
                    <option value="REJECTED">REJECTED</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Pencarian</label>
                <input type="text" id="fltCari" class="form-control form-control-sm" placeholder="No. order, cabang, lokasi, PIC...">
            </div>
            <div class="col-md-1">
                <button type="button" id="btnResetFilter" class="btn ent-btn btn-outline-secondary btn-sm w-100" title="Reset">
                    <i class="fas fa-undo"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Rekap Data Mutasi -->
<div class="ent-card" id="reportPrintArea">
    <div class="report-print-header">
        <h4 style="margin:0 0 4px 0;">LAPORAN REKAPITULASI MUTASI &amp; DISPOSAL INVENTARIS</h4>
        <div style="font-size:12px;color:#475569;">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} WIB &bull; Kode: {{ $code }}</div>
    </div>

    <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 no-print" style="background-color: rgba(79, 70, 229, 0.06);">
        <h6 class="mb-0 fw-bold"><i class="fas fa-table text-primary me-2"></i>Daftar Mutasi Barang Inventaris</h6>
        <span class="small text-muted font-mono-code" id="infoCountFiltered">{{ $totalOrder }} data ditampilkan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0" id="tabelDataMutasi">
            <thead>
                <tr>
                    <th style="width: 4%;" class="text-center">#</th>
                    <th>No. Order</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Cabang &amp; Lokasi Asal</th>
                    <th>Cabang &amp; Lokasi Tujuan</th>
                    <th>PIC</th>
                    <th class="text-center">Item / Qty</th>
                    <th class="text-end">Est. Nilai</th>
                    <th class="text-center">Status</th>
                    <th class="text-end no-print">Aksi &amp; BAST</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mutasiCol as $idx => $m)
                    @php
                        $rowsDetail = $detailsMap->get($m->id_inv_mutasi, collect());
                        $nilaiOrder = $rowsDetail->sum(fn($d) => (int) ($d->qty_mutasi ?? 0) * (int) ($d->inv_data_master_harga ?? 0));
                        $urlPrint   = \Illuminate\Support\Facades\Route::has('mutasi_print_bast')
                            ? route('mutasi_print_bast', ['akses' => $akses, 'id' => $code, 'mutasiId' => $m->id_inv_mutasi])
                            : '#';

                        $payloadBast = [
                            'id'                  => $m->id_inv_mutasi,
                            'no'                  => $m->inv_mutasi_no,
                            'tgl'                 => $m->inv_mutasi_tgl,
                            'jenis'               => $m->inv_mutasi_jenis,
                            'status'              => $m->status_mutasi,
                            'asal_cabang'         => $m->asal_cabang,
                            'tujuan_cabang'       => $m->tujuan_cabang ?? '-',
                            'asal_lokasi'         => ($m->asal_location_name ?? $m->asal_location_code) . ($m->asal_master_name ? ' (' . $m->asal_master_name . ')' : ''),
                            'tujuan_lokasi'       => $m->inv_mutasi_jenis === 'DISPOSAL' ? 'DISPOSAL / PENGHAPUSAN' : (($m->tujuan_location_name ?? $m->tujuan_location_code) . ($m->tujuan_master_name ? ' (' . $m->tujuan_master_name . ')' : '')),
                            'asal_pic'            => $m->asal_location_pic ?? '-',
                            'tujuan_pic'          => $m->tujuan_location_pic ?? '-',
                            'penanggung_jawab'    => $m->penanggung_jawab ?? '-',
                            'created_by'          => $m->created_by ?? '-',
                            'keterangan'          => $m->keterangan ?? '-',
                            'url_print'           => $urlPrint,
                            'items'               => $rowsDetail->values(),
                        ];
                    @endphp
                    <tr class="mutasi-row"
                        data-tgl="{{ $m->inv_mutasi_tgl }}"
                        data-jenis="{{ $m->inv_mutasi_jenis }}"
                        data-status="{{ $m->status_mutasi }}"
                        data-search="{{ strtolower($m->inv_mutasi_no . ' ' . $m->asal_cabang . ' ' . ($m->tujuan_cabang ?? '') . ' ' . ($m->asal_location_name ?? '') . ' ' . ($m->tujuan_location_name ?? '') . ' ' . ($m->penanggung_jawab ?? '')) }}">
                        <td class="text-center font-mono-code small">{{ $idx + 1 }}</td>
                        <td class="font-mono-code fw-bold text-primary">{{ $m->inv_mutasi_no }}</td>
                        <td class="font-mono-code small">{{ $m->inv_mutasi_tgl }}</td>
                        <td>
                            <span class="ent-badge {{ $m->inv_mutasi_jenis === 'DISPOSAL' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }}">
                                {{ $m->inv_mutasi_jenis }}
                            </span>
                        </td>
                        <td class="small">
                            <div class="fw-semibold">{{ $m->asal_cabang }}</div>
                            <div class="text-muted">{{ $m->asal_location_name ?? $m->asal_location_code }}</div>
                        </td>
                        <td class="small">
                            @if($m->inv_mutasi_jenis === 'DISPOSAL')
                                <span class="text-danger fw-semibold">Penghapusan Aset</span>
                            @else
                                <div class="fw-semibold">{{ $m->tujuan_cabang ?? '-' }}</div>
                                <div class="text-muted">{{ $m->tujuan_location_name ?? $m->tujuan_location_code }}</div>
                            @endif
                        </td>
                        <td class="small">{{ $m->penanggung_jawab ?? '-' }}</td>
                        <td class="text-center font-mono-code small">{{ $m->total_item ?? $rowsDetail->count() }} / {{ $m->total_qty ?? $rowsDetail->sum('qty_mutasi') }}</td>
                        <td class="text-end font-mono-code small">Rp {{ number_format($nilaiOrder, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($m->status_mutasi === 'APPROVED')
                                <span class="badge bg-success rounded-pill">APPROVED</span>
                            @elseif($m->status_mutasi === 'REJECTED')
                                <span class="badge bg-danger rounded-pill">REJECTED</span>
                            @else
                                <span class="badge bg-warning text-dark rounded-pill">DRAFT</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap no-print">
                            <button type="button" class="btn btn-sm btn-outline-info btn-preview-bast"
                                data-bast='@json($payloadBast)' title="Print Preview BAST">
                                <i class="fas fa-file-invoice"></i> Preview
                            </button>
                            <a href="{{ $urlPrint }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Buka Halaman Cetak BAST">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            @if($m->status_mutasi === 'DRAFT')
                                <button type="button" class="btn btn-sm btn-success btn-approve-mutasi" data-id="{{ $m->id_inv_mutasi }}" title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-warning btn-reject-mutasi" data-id="{{ $m->id_inv_mutasi }}" data-no="{{ $m->inv_mutasi_no }}" title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-mutasi" data-id="{{ $m->id_inv_mutasi }}" title="Hapus Draft">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">Belum ada data mutasi barang inventaris.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Print Preview BAST Penyerahan Barang Mutasi -->
<div class="modal fade" id="modalPreviewBast" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content ent-card border-0">
            <div class="modal-header no-print">
                <h6 class="modal-title fw-bold mb-0">
                    <i class="fas fa-file-contract text-primary me-2"></i>
                    Print Preview Berita Acara Serah Terima (BAST) Mutasi
                </h6>
                <div class="d-flex gap-2 align-items-center">
                    <button type="button" class="btn btn-sm btn-primary" id="btnPrintModalBast">
                        <i class="fas fa-print me-1"></i> Cetak BAST
                    </button>
                    <a href="#" target="_blank" id="linkBukaTabBast" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-external-link-alt me-1"></i> Tab Baru
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-4 p-md-5 bg-white text-dark" id="bastSheetPreview">
                <div class="d-flex justify-content-between align-items-start border-bottom border-2 border-dark pb-3 mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">BERITA ACARA SERAH TERIMA (BAST)</h4>
                        <div class="small text-secondary">Dokumen Resmi Mutasi / Penghapusan Barang Inventaris Perusahaan</div>
                    </div>
                    <div class="text-end font-mono-code small">
                        <div><strong>No:</strong> <span id="bastNo">-</span></div>
                        <div><strong>Tanggal:</strong> <span id="bastTgl">-</span></div>
                        <div><strong>Jenis:</strong> <span id="bastJenis">-</span></div>
                        <div><strong>Status:</strong> <span id="bastStatus">-</span></div>
                    </div>
                </div>

                <div class="row g-3 mb-4 small">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <div class="fw-bold text-uppercase text-secondary mb-1">Pihak / Lokasi Asal (Penyerah)</div>
                            <div><strong>Cabang:</strong> <span id="bastAsalCabang">-</span></div>
                            <div><strong>Lokasi:</strong> <span id="bastAsalLokasi">-</span></div>
                            <div><strong>PIC Lokasi:</strong> <span id="bastAsalPic">-</span></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <div class="fw-bold text-uppercase text-secondary mb-1">Pihak / Lokasi Tujuan (Penerima)</div>
                            <div><strong>Cabang:</strong> <span id="bastTujuanCabang">-</span></div>
                            <div><strong>Lokasi:</strong> <span id="bastTujuanLokasi">-</span></div>
                            <div><strong>PIC Lokasi:</strong> <span id="bastTujuanPic">-</span></div>
                        </div>
                    </div>
                </div>

                <div class="mb-3 small">
                    <strong>Penanggung Jawab:</strong> <span id="bastPj">-</span> &bull;
                    <strong>Dibuat Oleh:</strong> <span id="bastCreator">-</span><br>
                    <strong>Keterangan:</strong> <span id="bastKet">-</span>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;" class="text-center">No</th>
                                <th style="width: 15%;">Kode Aset</th>
                                <th>Nama Barang / Merk / Tipe</th>
                                <th style="width: 15%;">No. Seri</th>
                                <th style="width: 8%;" class="text-center">Qty</th>
                                <th style="width: 12%;" class="text-center">Kondisi</th>
                                <th style="width: 15%;" class="text-end">Est. Nilai</th>
                            </tr>
                        </thead>
                        <tbody id="bastItemsBody"></tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="4" class="text-end">Total</td>
                                <td class="text-center font-mono-code" id="bastTotalQty">0</td>
                                <td></td>
                                <td class="text-end font-mono-code" id="bastTotalNilai">Rp 0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="row text-center small mt-5 pt-2">
                    <div class="col-4">
                        <div class="mb-5">Yang Menyerahkan (Asal)</div>
                        <div class="fw-bold border-top d-inline-block px-4 pt-1" id="signAsalPic">________________</div>
                    </div>
                    <div class="col-4">
                        <div class="mb-5">Mengetahui / Approval</div>
                        <div class="fw-bold border-top d-inline-block px-4 pt-1">Inventaris / GA</div>
                    </div>
                    <div class="col-4">
                        <div class="mb-5">Yang Menerima (Tujuan)</div>
                        <div class="fw-bold border-top d-inline-block px-4 pt-1" id="signTujuanPic">________________</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const URL_APPROVE  = "{{ $urlApprove }}";
    const URL_REJECT   = "{{ $urlReject }}";
    const URL_DESTROY  = "{{ $urlDestroy }}";
    const CSRF_TOKEN   = "{{ csrf_token() }}";

    const bastModalEl = document.getElementById('modalPreviewBast');
    const bastModal   = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(bastModalEl) : null;

    function formatRp(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }

    function filterTable() {
        const tglMulai   = $('#fltTglMulai').val();
        const tglSelesai = $('#fltTglSelesai').val();
        const jenis      = $('#fltJenis').val();
        const status     = $('#fltStatus').val();
        const cari       = ($('#fltCari').val() || '').trim().toLowerCase();

        let visible = 0;
        $('.mutasi-row').each(function () {
            const $r = $(this);
            const tgl = String($r.data('tgl') || '');
            const okTglMulai   = !tglMulai || tgl >= tglMulai;
            const okTglSelesai = !tglSelesai || tgl <= tglSelesai;
            const okJenis      = !jenis || $r.data('jenis') === jenis;
            const okStatus     = !status || $r.data('status') === status;
            const okCari       = !cari || String($r.data('search') || '').includes(cari);

            const show = okTglMulai && okTglSelesai && okJenis && okStatus && okCari;
            $r.toggle(show);
            if (show) visible++;
        });
        $('#infoCountFiltered').text(`${visible} data ditampilkan`);
    }

    $('#fltTglMulai, #fltTglSelesai, #fltJenis, #fltStatus').on('change', filterTable);
    $('#fltCari').on('input', filterTable);

    $('#btnResetFilter').on('click', function () {
        $('#fltTglMulai, #fltTglSelesai, #fltJenis, #fltStatus, #fltCari').val('');
        filterTable();
    });

    $('#btnPrintRekap').on('click', function () {
        window.print();
    });

    $(document).on('click', '.btn-preview-bast', function () {
        const d = $(this).data('bast') || {};
        $('#bastNo').text(d.no || '-');
        $('#bastTgl').text(d.tgl || '-');
        $('#bastJenis').text(d.jenis || '-');
        $('#bastStatus').text(d.status || '-');

        $('#bastAsalCabang').text(d.asal_cabang || '-');
        $('#bastAsalLokasi').text(d.asal_lokasi || '-');
        $('#bastAsalPic').text(d.asal_pic || '-');

        $('#bastTujuanCabang').text(d.tujuan_cabang || '-');
        $('#bastTujuanLokasi').text(d.tujuan_lokasi || '-');
        $('#bastTujuanPic').text(d.tujuan_pic || '-');

        $('#bastPj').text(d.penanggung_jawab || '-');
        $('#bastCreator').text(d.created_by || '-');
        $('#bastKet').text(d.keterangan || '-');

        $('#signAsalPic').text(d.asal_pic && d.asal_pic !== '-' ? d.asal_pic : (d.penanggung_jawab || '________________'));
        $('#signTujuanPic').text(d.tujuan_pic && d.tujuan_pic !== '-' ? d.tujuan_pic : '________________');
        $('#linkBukaTabBast').attr('href', d.url_print || '#');

        const items = Array.isArray(d.items) ? d.items : [];
        const $tbody = $('#bastItemsBody').empty();
        let totalQty = 0;
        let totalNilai = 0;

        if (!items.length) {
            $tbody.append('<tr><td colspan="7" class="text-center text-muted">Tidak ada rincian barang.</td></tr>');
        } else {
            items.forEach(function (it, idx) {
                const qty = Number(it.qty_mutasi || 0);
                const harga = Number(it.inv_data_master_harga || 0);
                const subtotal = qty * harga;
                totalQty += qty;
                totalNilai += subtotal;

                const spek = [it.inv_data_master_name, it.inv_data_master_merk, it.inv_data_master_type].filter(Boolean).join(' - ');
                $tbody.append(`
                    <tr>
                        <td class="text-center">${idx + 1}</td>
                        <td class="font-mono-code">${it.inv_data_master_code || '-'}</td>
                        <td>${spek || '-'}</td>
                        <td class="font-mono-code">${it.inv_data_master_seri || '-'}</td>
                        <td class="text-center font-mono-code">${qty}</td>
                        <td class="text-center">${it.kondisi_aset || '-'}</td>
                        <td class="text-end font-mono-code">${formatRp(subtotal)}</td>
                    </tr>
                `);
            });
        }

        $('#bastTotalQty').text(totalQty);
        $('#bastTotalNilai').text(formatRp(totalNilai));
        bastModal?.show();
    });

    $('#btnPrintModalBast').on('click', function () {
        const html = document.getElementById('bastSheetPreview').innerHTML;
        const win = window.open('', '_blank', 'width=960,height=720');
        if (!win) {
            window.print();
            return;
        }
        win.document.write(`
            <!doctype html>
            <html>
            <head>
                <title>Print BAST Mutasi</title>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
                <style>
                    body { font-family: 'Plus Jakarta Sans', Arial, sans-serif; padding: 24px; color: #0f172a; }
                    .font-mono-code { font-family: 'JetBrains Mono', monospace; }
                    @media print { body { padding: 0; } }
                </style>
            </head>
            <body>${html}<script>window.onload=function(){window.print();}<\/script></body>
            </html>
        `);
        win.document.close();
    });

    $(document).on('click', '.btn-approve-mutasi', function () {
        const idMutasi = $(this).data('id');
        Swal.fire({
            title: 'Approve Mutasi?',
            text: 'Lokasi/cabang atau stok pada inv_data_master akan diperbarui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Approve'
        }).then((r) => {
            if (!r.isConfirmed) return;
            $.post(URL_APPROVE, { _token: CSRF_TOKEN, id_inv_mutasi: idMutasi })
                .done((res) => Swal.fire({ icon: 'success', title: 'Approved', text: res.message, timer: 1300, showConfirmButton: false }).then(() => location.reload()))
                .fail((xhr) => Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal approve.' }));
        });
    });

    $(document).on('click', '.btn-reject-mutasi', function () {
        const idMutasi = $(this).data('id');
        const noOrder  = $(this).data('no');
        Swal.fire({
            title: `Tolak Order ${noOrder}?`,
            input: 'text',
            inputLabel: 'Alasan penolakan (opsional)',
            inputPlaceholder: 'Contoh: Data lokasi tujuan belum sesuai',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tolak'
        }).then((r) => {
            if (!r.isConfirmed) return;
            $.post(URL_REJECT, { _token: CSRF_TOKEN, id_inv_mutasi: idMutasi, alasan_reject: r.value || '' })
                .done((res) => Swal.fire({ icon: 'success', title: 'Ditolak', text: res.message, timer: 1300, showConfirmButton: false }).then(() => location.reload()))
                .fail((xhr) => Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menolak.' }));
        });
    });

    $(document).on('click', '.btn-hapus-mutasi', function () {
        const idMutasi = $(this).data('id');
        const url = URL_DESTROY.replace('__ID__', idMutasi);
        Swal.fire({
            title: 'Hapus draft mutasi ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((r) => {
            if (!r.isConfirmed) return;
            $.ajax({ url, type: 'DELETE', data: { _token: CSRF_TOKEN } })
                .done((res) => Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1200, showConfirmButton: false }).then(() => location.reload()))
                .fail((xhr) => Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus.' }));
        });
    });
})();
</script>
@endsection
