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

    [data-bs-theme="dark"],
    .dark {
        --ent-surface: #0f172a;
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

    .ent-summary-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 14px;
        background-color: rgba(79, 70, 229, 0.04);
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
</style>
@endsection

@section('content')
@php
    $mutasiCol     = collect($mutasiList ?? []);
    $assetsCol     = collect($assets ?? []);
    $locationsCol  = collect($locations ?? []);
    $classesCol    = collect($classes ?? []);
    $masterLocCol  = collect($masterLocations ?? []);
    $detailsMap    = collect($detailsByHeader ?? []);

    $totalDraft    = $mutasiCol->where('status_mutasi', 'DRAFT')->count();
    $totalApproved = $mutasiCol->where('status_mutasi', 'APPROVED')->count();
    $totalRejected = $mutasiCol->where('status_mutasi', 'REJECTED')->count();
    $totalAset     = $assetsCol->count();

    $urlStore   = \Illuminate\Support\Facades\Route::has('mutasi_order_store')
        ? route('mutasi_order_store', ['akses' => $akses, 'id' => $code])
        : url()->current() . '/store';
    $urlApprove = \Illuminate\Support\Facades\Route::has('mutasi_order_approve')
        ? route('mutasi_order_approve', ['akses' => $akses, 'id' => $code])
        : url()->current() . '/approve';
    $urlDestroy = \Illuminate\Support\Facades\Route::has('mutasi_order_destroy')
        ? route('mutasi_order_destroy', ['akses' => $akses, 'id' => $code, 'mutasiId' => '__ID__'])
        : url()->current() . '/__ID__';
@endphp

<!-- Hero -->
<div class="card ent-hero-banner text-white mb-4">
    <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <span class="ent-badge mb-2" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                <i class="fas fa-exchange-alt me-1"></i> Inventaris &bull; Mutasi &amp; Disposal
            </span>
            <h4 class="text-white fw-bold mb-1">Order Mutasi Barang Inventaris</h4>
            <p class="small mb-0" style="color: #cbd5e1;">
                Pemindahan aset antar cabang/lokasi atau penghapusan (disposal) berbasis <code>inv_data_master</code>, <code>inv_data_location</code>, dan <code>inv_data_class</code>.
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill font-mono-code">DRAFT: {{ $totalDraft }}</span>
            <span class="badge bg-success px-3 py-2 rounded-pill font-mono-code">APPROVED: {{ $totalApproved }}</span>
            <span class="badge bg-danger px-3 py-2 rounded-pill font-mono-code">REJECTED: {{ $totalRejected }}</span>
            <span class="badge bg-light text-primary px-3 py-2 rounded-pill font-mono-code">MASTER: {{ $totalAset }}</span>
        </div>
    </div>
</div>

<!-- Form Order Mutasi -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background-color: rgba(79, 70, 229, 0.06);">
        <h6 class="mb-0 fw-bold"><i class="fas fa-file-alt text-primary me-2"></i>Form Pengajuan Mutasi / Disposal</h6>
        <span class="small text-muted font-mono-code">Kode Akses: {{ $code }}</span>
    </div>
    <div class="card-body p-4">
        <form id="formOrderMutasi">
            @csrf

            <!-- Header Transaksi -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Tanggal Order <span class="text-danger">*</span></label>
                    <input type="date" name="inv_mutasi_tgl" class="form-control font-mono-code" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Jenis Transaksi <span class="text-danger">*</span></label>
                    <select name="inv_mutasi_jenis" id="jenisMutasi" class="form-select" required>
                        <option value="MUTASI">Mutasi Lokasi / Cabang</option>
                        <option value="DISPOSAL">Disposal / Penghapusan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Cabang Asal <span class="text-danger">*</span></label>
                    <input type="text" name="asal_cabang" id="asalCabang" list="listCabang" class="form-control" placeholder="Contoh: Pontianak" required>
                </div>
                <div class="col-md-3 tujuan-field">
                    <label class="form-label fw-semibold small">Cabang Tujuan <span class="text-danger">*</span></label>
                    <input type="text" name="tujuan_cabang" id="tujuanCabang" list="listCabang" class="form-control" placeholder="Contoh: Kubu Raya">
                </div>

                <datalist id="listCabang">
                    @foreach($cabangs ?? [] as $cb)
                        <option value="{{ $cb }}">
                    @endforeach
                </datalist>

                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Lokasi Asal <span class="text-danger">*</span></label>
                    <select name="asal_location_code" id="asalLokasi" class="form-select" required>
                        <option value="">-- Pilih Lokasi Asal --</option>
                        @foreach($locationsCol as $loc)
                            <option value="{{ $loc->inv_data_location_code }}" data-master="{{ $loc->inv_master_location_code ?? '' }}">
                                {{ $loc->inv_data_location_name }} ({{ $loc->inv_data_location_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 tujuan-field">
                    <label class="form-label fw-semibold small">Lokasi Tujuan <span class="text-danger">*</span></label>
                    <select name="tujuan_location_code" id="tujuanLokasi" class="form-select">
                        <option value="">-- Pilih Lokasi Tujuan --</option>
                        @foreach($locationsCol as $loc)
                            <option value="{{ $loc->inv_data_location_code }}" data-master="{{ $loc->inv_master_location_code ?? '' }}">
                                {{ $loc->inv_data_location_name }} ({{ $loc->inv_data_location_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Penanggung Jawab</label>
                    <input type="text" name="penanggung_jawab" class="form-control" value="{{ Auth::user()->fullname ?? Auth::user()->name ?? '' }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Keterangan / Alasan Mutasi</label>
                    <textarea name="keterangan" rows="2" class="form-control" placeholder="Catatan tambahan mutasi atau alasan disposal..."></textarea>
                </div>
            </div>

            <!-- Filter Katalog Barang -->
            <div class="ent-summary-box mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Filter Kelas / Kategori Aset</label>
                        <select id="filterKelasAset" class="form-select form-select-sm">
                            <option value="">Semua Kelas Aset</option>
                            @foreach($classesCol as $cls)
                                <option value="{{ $cls->id_inv_data_class_code }}">{{ $cls->id_inv_data_class_name }} ({{ $cls->id_inv_data_class_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Filter Master Lokasi</label>
                        <select id="filterMasterLokasi" class="form-select form-select-sm">
                            <option value="">Semua Master Lokasi</option>
                            @foreach($masterLocCol as $ml)
                                <option value="{{ $ml->inv_master_location_code }}">{{ $ml->inv_master_location_name }} ({{ $ml->inv_master_location_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="button" class="btn ent-btn btn-outline-secondary btn-sm flex-fill" id="btnResetFilterAset">
                            <i class="fas fa-undo me-1"></i> Reset Filter
                        </button>
                        <button type="button" class="btn ent-btn btn-outline-primary btn-sm flex-fill" id="btnTambahBaris">
                            <i class="fas fa-plus me-1"></i> Tambah Barang
                        </button>
                    </div>
                </div>
            </div>

            <!-- Keranjang Item Mutasi -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-custom" id="tabelItemMutasi">
                    <thead>
                        <tr>
                            <th style="width: 34%;">Barang (inv_data_master)</th>
                            <th style="width: 18%;">Info Master / Lokasi</th>
                            <th style="width: 9%;" class="text-center">Stok</th>
                            <th style="width: 10%;">Qty</th>
                            <th style="width: 13%;">Kondisi</th>
                            <th style="width: 12%;">Catatan</th>
                            <th style="width: 4%;" class="text-center">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="item-row">
                            <td>
                                <select name="items[0][code]" class="form-select form-select-sm select-aset" required>
                                    <option value="">-- Pilih Aset --</option>
                                    @foreach($assetsCol as $ast)
                                        <option value="{{ $ast->inv_data_master_code }}"
                                            data-stok="{{ (int) $ast->inv_data_master_aset }}"
                                            data-harga="{{ (int) ($ast->inv_data_master_harga ?? 0) }}"
                                            data-seri="{{ $ast->inv_data_master_seri }}"
                                            data-merk="{{ $ast->inv_data_master_merk }}"
                                            data-type="{{ $ast->inv_data_master_type }}"
                                            data-cabang="{{ $ast->inv_data_master_cabang }}"
                                            data-lokasi="{{ $ast->inv_data_location_name ?? $ast->inv_location_code }}"
                                            data-kelas="{{ $ast->id_inv_data_class_code }}"
                                            data-master-loc="{{ $ast->inv_master_location_code ?? '' }}">
                                            {{ $ast->inv_data_master_code }} - {{ $ast->inv_data_master_name }} ({{ $ast->inv_data_master_merk }} {{ $ast->inv_data_master_type }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="small info-cell">
                                <span class="text-muted">Pilih aset untuk melihat detail</span>
                            </td>
                            <td class="text-center font-mono-code stok-cell">-</td>
                            <td>
                                <input type="number" name="items[0][qty]" class="form-control form-control-sm font-mono-code qty-input" min="1" value="1" required>
                            </td>
                            <td>
                                <select name="items[0][kondisi]" class="form-select form-select-sm">
                                    <option value="BAIK">Baik</option>
                                    <option value="RUSAK_RINGAN">Rusak Ringan</option>
                                    <option value="RUSAK_BERAT">Rusak Berat</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="items[0][catatan]" class="form-control form-control-sm" placeholder="No. seri / catatan">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan & Submit -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap gap-3 small font-mono-code">
                    <span>Baris Item: <strong id="sumRows">1</strong></span>
                    <span>Total Qty: <strong id="sumQty">1</strong></span>
                    <span>Estimasi Nilai: <strong id="sumNilai">Rp 0</strong></span>
                </div>
                <button type="submit" class="btn ent-btn btn-primary px-4 py-2" id="btnSimpanMutasi">
                    <i class="fas fa-save me-1"></i> Simpan Order Mutasi (DRAFT)
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Riwayat Order Mutasi -->
<div class="ent-card">
    <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background-color: rgba(79, 70, 229, 0.06);">
        <h6 class="mb-0 fw-bold"><i class="fas fa-history text-primary me-2"></i>Riwayat Order Mutasi &amp; Disposal</h6>
        <div class="d-flex gap-2 flex-wrap">
            <select id="filterStatusRiwayat" class="form-select form-select-sm" style="width: 150px;">
                <option value="">Semua Status</option>
                <option value="DRAFT">DRAFT</option>
                <option value="APPROVED">APPROVED</option>
                <option value="REJECTED">REJECTED</option>
            </select>
            <input type="text" id="filterCariRiwayat" class="form-control form-select-sm" style="width: 220px;" placeholder="Cari no. order / cabang...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0" id="tabelRiwayatMutasi">
            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Asal &rarr; Tujuan</th>
                    <th class="text-center">Item / Qty</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mutasiCol as $m)
                    @php $rowsDetail = $detailsMap->get($m->id_inv_mutasi, collect()); @endphp
                    <tr class="riwayat-row"
                        data-status="{{ $m->status_mutasi }}"
                        data-search="{{ strtolower($m->inv_mutasi_no . ' ' . $m->asal_cabang . ' ' . ($m->tujuan_cabang ?? '') . ' ' . ($m->penanggung_jawab ?? '')) }}">
                        <td class="font-mono-code fw-bold">{{ $m->inv_mutasi_no }}</td>
                        <td class="font-mono-code small">{{ $m->inv_mutasi_tgl }}</td>
                        <td>
                            <span class="ent-badge {{ $m->inv_mutasi_jenis === 'DISPOSAL' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }}">
                                {{ $m->inv_mutasi_jenis }}
                            </span>
                        </td>
                        <td class="small">
                            <strong>{{ $m->asal_cabang }}</strong> ({{ $m->asal_location_name ?? $m->asal_location_code }})
                            @if($m->inv_mutasi_jenis === 'MUTASI')
                                <i class="fas fa-arrow-right mx-1 text-muted"></i>
                                <strong>{{ $m->tujuan_cabang }}</strong> ({{ $m->tujuan_location_name ?? $m->tujuan_location_code }})
                            @endif
                        </td>
                        <td class="text-center font-mono-code small">{{ $m->total_item ?? $rowsDetail->count() }} / {{ $m->total_qty ?? $rowsDetail->sum('qty_mutasi') }}</td>
                        <td class="text-center">
                            @if($m->status_mutasi === 'APPROVED')
                                <span class="badge bg-success rounded-pill">APPROVED</span>
                            @elseif($m->status_mutasi === 'REJECTED')
                                <span class="badge bg-danger rounded-pill">REJECTED</span>
                            @else
                                <span class="badge bg-warning text-dark rounded-pill">DRAFT</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-info btn-detail-mutasi"
                                data-no="{{ $m->inv_mutasi_no }}"
                                data-pj="{{ $m->penanggung_jawab ?? '-' }}"
                                data-ket="{{ $m->keterangan ?? '-' }}"
                                data-items='@json($rowsDetail)'>
                                <i class="fas fa-eye"></i>
                            </button>
                            @if($m->status_mutasi === 'DRAFT')
                                <button type="button" class="btn btn-sm btn-success btn-approve-mutasi" data-id="{{ $m->id_inv_mutasi }}">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-mutasi" data-id="{{ $m->id_inv_mutasi }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data order mutasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail Item Mutasi -->
<div class="modal fade" id="modalDetailMutasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content ent-card border-0">
            <div class="modal-header">
                <h6 class="modal-title fw-bold mb-0">Detail Order <span id="detailNoOrder" class="font-mono-code text-primary"></span></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-3">
                    <div><strong>Penanggung Jawab:</strong> <span id="detailPJ">-</span></div>
                    <div><strong>Keterangan:</strong> <span id="detailKet">-</span></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Kode Aset</th>
                                <th>Nama Barang</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Kondisi</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody id="detailItemsBody"></tbody>
                    </table>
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
    const URL_STORE   = "{{ $urlStore }}";
    const URL_APPROVE = "{{ $urlApprove }}";
    const URL_DESTROY = "{{ $urlDestroy }}";
    const CSRF_TOKEN  = "{{ csrf_token() }}";

    const detailModalEl = document.getElementById('modalDetailMutasi');
    const detailModal   = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(detailModalEl) : null;

    let rowIndex = 1;

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function toggleTujuan() {
        const isDisposal = $('#jenisMutasi').val() === 'DISPOSAL';
        $('.tujuan-field').toggle(!isDisposal);
        $('.tujuan-field input, .tujuan-field select').prop('required', !isDisposal);
    }

    function applyAssetOptionFilters() {
        const kelas = $('#filterKelasAset').val();
        const masterLoc = $('#filterMasterLokasi').val();

        $('.select-aset').each(function () {
            const $select = $(this);
            const currentVal = $select.val();

            $select.find('option').each(function () {
                const $opt = $(this);
                if (!$opt.val()) return;
                const matchKelas = !kelas || String($opt.data('kelas')) === kelas;
                const matchMaster = !masterLoc || String($opt.data('master-loc')) === masterLoc;
                const visible = matchKelas && matchMaster;
                $opt.prop('disabled', !visible).toggle(visible);
            });

            if (currentVal && $select.find(`option[value="${currentVal}"]`).prop('disabled')) {
                $select.val('').trigger('change');
            }
        });
    }

    function reindexRows() {
        let totalQty = 0;
        let totalNilai = 0;
        const rows = $('#tabelItemMutasi tbody tr.item-row');

        rows.each(function (idx) {
            const $row = $(this);
            $row.find('select, input').each(function () {
                const name = $(this).attr('name');
                if (name) {
                    $(this).attr('name', name.replace(/items\[\d+\]/, `items[${idx}]`));
                }
            });

            const $opt = $row.find('.select-aset option:selected');
            const harga = Number($opt.data('harga') || 0);
            const qty = Math.max(1, Number($row.find('.qty-input').val() || 1));

            totalQty += qty;
            if ($opt.val()) totalNilai += (harga * qty);
        });

        rowIndex = rows.length;
        $('#sumRows').text(rows.length);
        $('#sumQty').text(totalQty);
        $('#sumNilai').text(formatRupiah(totalNilai));
    }

    $('#jenisMutasi').on('change', toggleTujuan);
    $('#filterKelasAset, #filterMasterLokasi').on('change', applyAssetOptionFilters);

    $('#btnResetFilterAset').on('click', function () {
        $('#filterKelasAset').val('');
        $('#filterMasterLokasi').val('');
        applyAssetOptionFilters();
    });

    $(document).on('change', '.select-aset', function () {
        const $opt = $(this).find(':selected');
        const $row = $(this).closest('tr');
        const kode = $(this).val();

        if (!kode) {
            $row.find('.info-cell').html('<span class="text-muted">Pilih aset untuk melihat detail</span>');
            $row.find('.stok-cell').text('-');
            $row.find('.qty-input').removeAttr('max');
            reindexRows();
            return;
        }

        const duplicateCount = $('.select-aset').filter(function () {
            return $(this).val() === kode;
        }).length;

        if (duplicateCount > 1) {
            Swal.fire({
                icon: 'warning',
                title: 'Aset sudah ada di daftar',
                text: 'Sebaiknya gabungkan Qty pada baris yang sudah ada.'
            });
        }

        const stok = Number($opt.data('stok') || 0);
        const seri = $opt.data('seri') || '-';
        const cabang = $opt.data('cabang') || '-';
        const lokasi = $opt.data('lokasi') || '-';

        $row.find('.stok-cell').text(stok);
        $row.find('.qty-input').attr('max', Math.max(1, stok));
        if (Number($row.find('.qty-input').val()) > stok && stok > 0) {
            $row.find('.qty-input').val(stok);
        }

        $row.find('.info-cell').html(
            `<div><strong>${cabang}</strong> &bull; ${lokasi}</div><div class="text-muted font-mono-code">SN: ${seri}</div>`
        );
        reindexRows();
    });

    $(document).on('input change', '.qty-input', function () {
        const max = Number($(this).attr('max') || 0);
        let val = Number($(this).val() || 1);
        if (val < 1) val = 1;
        if (max > 0 && val > max) {
            val = max;
            Swal.fire({ icon: 'info', title: 'Melebihi stok master', text: `Maksimal Qty adalah ${max}.`, timer: 1200, showConfirmButton: false });
        }
        $(this).val(val);
        reindexRows();
    });

    $('#btnTambahBaris').on('click', function () {
        const $first = $('#tabelItemMutasi tbody tr.item-row:first');
        const $clone = $first.clone();

        $clone.find('select.select-aset').val('');
        $clone.find('.info-cell').html('<span class="text-muted">Pilih aset untuk melihat detail</span>');
        $clone.find('.stok-cell').text('-');
        $clone.find('.qty-input').val(1).removeAttr('max');
        $clone.find('select[name*="[kondisi]"]').val('BAIK');
        $clone.find('input[name*="[catatan]"]').val('');

        $('#tabelItemMutasi tbody').append($clone);
        applyAssetOptionFilters();
        reindexRows();
    });

    $(document).on('click', '.btn-hapus-baris', function () {
        if ($('#tabelItemMutasi tbody tr.item-row').length <= 1) {
            Swal.fire({ icon: 'info', title: 'Minimal 1 baris barang' });
            return;
        }
        $(this).closest('tr.item-row').remove();
        reindexRows();
    });

    $('#formOrderMutasi').on('submit', function (e) {
        e.preventDefault();

        const jenis = $('#jenisMutasi').val();
        if (jenis === 'MUTASI') {
            const asalLoc = $('#asalLokasi').val();
            const tujuanLoc = $('#tujuanLokasi').val();
            if (asalLoc && tujuanLoc && asalLoc === tujuanLoc && $('#asalCabang').val().trim().toLowerCase() === $('#tujuanCabang').val().trim().toLowerCase()) {
                Swal.fire({ icon: 'warning', title: 'Lokasi & Cabang Sama', text: 'Pilih cabang atau lokasi tujuan yang berbeda.' });
                return;
            }
        }

        const $btn = $('#btnSimpanMutasi').prop('disabled', true);

        $.post(URL_STORE, $(this).serialize())
            .done(function (res) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1300, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .fail(function (xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menyimpan mutasi.' });
            })
            .always(() => $btn.prop('disabled', false));
    });

    function filterRiwayat() {
        const status = $('#filterStatusRiwayat').val();
        const cari = ($('#filterCariRiwayat').val() || '').trim().toLowerCase();

        $('.riwayat-row').each(function () {
            const $row = $(this);
            const matchStatus = !status || $row.data('status') === status;
            const matchCari = !cari || String($row.data('search') || '').includes(cari);
            $row.toggle(matchStatus && matchCari);
        });
    }

    $('#filterStatusRiwayat').on('change', filterRiwayat);
    $('#filterCariRiwayat').on('input', filterRiwayat);

    $(document).on('click', '.btn-detail-mutasi', function () {
        const no = $(this).data('no');
        const pj = $(this).data('pj');
        const ket = $(this).data('ket');
        const items = $(this).data('items') || [];

        $('#detailNoOrder').text(no);
        $('#detailPJ').text(pj);
        $('#detailKet').text(ket);

        const $tbody = $('#detailItemsBody').empty();
        if (!items.length) {
            $tbody.append('<tr><td colspan="5" class="text-center text-muted">Tidak ada rincian item.</td></tr>');
        } else {
            items.forEach(function (it) {
                $tbody.append(`
                    <tr>
                        <td class="font-mono-code">${it.inv_data_master_code || '-'}</td>
                        <td>${it.inv_data_master_name || '-'}</td>
                        <td class="text-center font-mono-code">${it.qty_mutasi || 0}</td>
                        <td class="text-center"><span class="badge bg-secondary">${it.kondisi_aset || '-'}</span></td>
                        <td>${it.catatan_item || '-'}</td>
                    </tr>
                `);
            });
        }
        detailModal?.show();
    });

    $(document).on('click', '.btn-approve-mutasi', function () {
        const idMutasi = $(this).data('id');
        Swal.fire({
            title: 'Approve Order Mutasi?',
            text: 'Stok/lokasi pada inv_data_master akan diperbarui.',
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

    toggleTujuan();
    reindexRows();
})();
</script>
@endsection
