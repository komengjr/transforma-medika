@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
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
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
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

    .ent-table-wrap {
        width: 100%;
        overflow-x: hidden !important;
    }

    .table-custom {
        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 10px 8px;
        letter-spacing: 0.03em;
        white-space: normal;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 9px 8px;
        vertical-align: middle;
        font-size: 0.78rem;
        white-space: normal;
        word-break: break-word;
    }

    .table-custom td:last-child {
        white-space: nowrap;
        word-break: normal;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
    }

    #tabel-data-peminjaman_wrapper > .row:first-child,
    #tabel-data-peminjaman_wrapper .dt-layout-row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
    }

    #tabel-data-peminjaman_wrapper > .row:last-child,
    #tabel-data-peminjaman_wrapper .dt-layout-row:last-child {
        padding: 12px 18px 16px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    #tabel-data-peminjaman_wrapper .dt-layout-table {
        margin: 0 !important;
        overflow-x: hidden !important;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>
@endsection

@section('content')
<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-clipboard-list fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-exchange-alt me-1"></i> SIRKULASI INVENTARIS
                                </span>
                                <span class="font-mono-code small" style="color: #cbd5e1;">
                                    Akses: {{ $akses }} | Kode: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Data <span class="fw-normal" style="color: #cbd5e1;">Peminjaman Barang</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Pantau status pengajuan peminjaman, persetujuan, serah-terima barang, serta proses pengembalian aset.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('menu_order_peminjaman', ['akses' => $akses, 'id' => $code]) }}"
                            class="btn ent-btn ent-btn-primary px-3 py-2">
                            <i class="fas fa-plus-circle me-1"></i> Buat Order Peminjaman
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. MAIN TABLE CARD -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list-alt text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Transaksi Peminjaman</h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            <select id="filter-status-peminjaman" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Status</option>
                <option value="Diajukan">Diajukan</option>
                <option value="Disetujui">Disetujui</option>
                <option value="Dipinjam">Dipinjam</option>
                <option value="Sebagian Dikembalikan">Sebagian Dikembalikan</option>
                <option value="Dikembalikan">Dikembalikan</option>
                <option value="Ditolak">Ditolak</option>
            </select>
            <button type="button" class="btn btn-sm btn-outline-primary ent-btn" id="btn-refresh-peminjaman">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="ent-table-wrap">
            <table id="tabel-data-peminjaman" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kode / Tipe</th>
                        <th>Agenda &amp; Keperluan</th>
                        <th>Peminjam</th>
                        <th>Lokasi Tujuan</th>
                        <th>Jadwal</th>
                        <th class="text-center">Item</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DETAIL, APPROVAL & PENGEMBALIAN -->
<div class="modal fade" id="modal-detail-peminjaman" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <div>
                    <h6 class="modal-title fw-bold mb-0">
                        <i class="fas fa-file-alt me-2 text-info"></i>Detail Peminjaman &amp; Pengembalian Barang
                    </h6>
                    <small class="font-mono-code text-info" id="detail-kode-peminjaman">-</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4" id="body-detail-peminjaman">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let tabelPeminjaman;
    let currentKodePeminjaman = null;

    function initTabelPeminjaman() {
        if ($.fn.DataTable.isDataTable('#tabel-data-peminjaman')) {
            tabelPeminjaman.destroy();
        }

        tabelPeminjaman = $('#tabel-data-peminjaman').DataTable({
            responsive: false,
            autoWidth: false,
            ajax: {
                url: "{{ route('peminjaman_get_data') }}",
                type: "POST",
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                    d.status = $('#filter-status-peminjaman').val();
                }
            },
            columns: [
                { data: 'no', className: 'text-center', width: '4%' },
                { data: 'kode', width: '14%' },
                { data: 'judul', width: '20%' },
                { data: 'peminjam', width: '15%' },
                { data: 'lokasi_tujuan', width: '12%' },
                { data: 'jadwal', width: '14%' },
                { data: 'item_info', className: 'text-center', width: '8%' },
                { data: 'status', className: 'text-center', width: '10%' },
                { data: 'aksi', className: 'text-center', width: '6%' }
            ]
        });
    }

    function renderDetailModal(res) {
        const h = res.header;
        const details = res.details || [];
        const logs = res.logs || [];

        let itemRows = '';
        let adaBelumKembali = false;

        details.forEach((d, i) => {
            const isKembali = d.inv_peminjaman_status_item === 'Dikembalikan';
            if (!isKembali) adaBelumKembali = true;

            const checkboxHtml = !isKembali
                ? `<input type="checkbox" class="form-check-input chk-kembali-item" value="${d.id_inv_peminjaman_detail}" checked>`
                : `<i class="fas fa-check-circle text-success"></i>`;

            const badgeItem = isKembali
                ? `<span class="badge bg-success-subtle text-success border border-success-subtle">Dikembalikan</span>`
                : `<span class="badge bg-primary-subtle text-primary border border-primary-subtle">${d.inv_peminjaman_status_item}</span>`;

            itemRows += `
                <tr>
                    <td class="text-center">${checkboxHtml}</td>
                    <td class="font-mono-code small fw-semibold">${d.inv_data_master_code}</td>
                    <td>
                        <div class="fw-bold">${d.inv_data_master_name || '-'}</div>
                        <small class="text-muted">${d.inv_data_master_merk || '-'} ${d.inv_data_master_seri ? '| SN: ' + d.inv_data_master_seri : ''}</small>
                    </td>
                    <td class="small">Keluar: <strong>${d.inv_peminjaman_kondisi_keluar || '-'}</strong><br>Kembali: <strong>${d.inv_peminjaman_kondisi_kembali || '-'}</strong></td>
                    <td class="text-center">${badgeItem}</td>
                </tr>
            `;
        });

        let logRows = logs.map(l => `
            <li class="list-group-item d-flex justify-content-between align-items-start py-2 px-3">
                <div>
                    <span class="badge bg-secondary me-1">${l.inv_peminjaman_log_aksi}</span>
                    <span class="small fw-semibold">${l.inv_peminjaman_log_keterangan || '-'}</span>
                    <div class="text-muted" style="font-size:0.72rem;">Oleh: ${l.inv_peminjaman_log_user || '-'}</div>
                </div>
                <small class="text-muted font-mono-code">${l.created_at || ''}</small>
            </li>
        `).join('');

        let actionButtons = '';
        if (h.inv_peminjaman_status === 'Diajukan') {
            actionButtons += `
                <button type="button" class="btn btn-sm btn-info text-white ent-btn btn-ubah-status-pjm" data-status="Disetujui">
                    <i class="fas fa-check me-1"></i> Setujui
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger ent-btn btn-ubah-status-pjm" data-status="Ditolak">
                    <i class="fas fa-times me-1"></i> Tolak
                </button>
            `;
        }
        if (h.inv_peminjaman_status === 'Disetujui') {
            actionButtons += `
                <button type="button" class="btn btn-sm ent-btn ent-btn-primary btn-ubah-status-pjm" data-status="Dipinjam">
                    <i class="fas fa-hand-holding me-1"></i> Serahkan Barang (Dipinjam)
                </button>
            `;
        }

        const returnFormHtml = adaBelumKembali ? `
            <div class="border rounded-3 p-3 mt-3" style="border-color: var(--ent-grid-border) !important;">
                <h6 class="fw-bold mb-2"><i class="fas fa-undo-alt me-1 text-success"></i> Proses Pengembalian Item Tercentang</h6>
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Kondisi Barang Kembali</label>
                        <select id="kondisi-kembali-input" class="form-select form-select-sm">
                            <option value="Baik">Baik</option>
                            <option value="Perlu Cek">Perlu Cek</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                            <option value="Hilang">Hilang</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold mb-1">Catatan Pengembalian</label>
                        <input type="text" id="catatan-kembali-input" class="form-control form-control-sm" placeholder="Catatan kondisi / kelengkapan...">
                    </div>
                    <div class="col-md-3 text-end">
                        <button type="button" class="btn btn-sm btn-success ent-btn w-100" id="btn-proses-pengembalian">
                            <i class="fas fa-check-double me-1"></i> Simpan Pengembalian
                        </button>
                    </div>
                </div>
            </div>
        ` : '';

        $('#body-detail-peminjaman').html(`
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                        <div class="small text-muted">Agenda Peminjaman</div>
                        <div class="fw-bold fs-6">${h.inv_peminjaman_title}</div>
                        <div class="small mt-1">Peminjam: <strong>${h.inv_peminjaman_peminjam_nama}</strong> (${h.inv_peminjaman_peminjam_unit || '-'})</div>
                        <div class="small">Lokasi Tujuan: <strong>${h.lokasi_tujuan_nama || h.inv_peminjaman_lokasi_luar || '-'}</strong></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                        <div class="small text-muted">Status &amp; Jadwal</div>
                        <div class="fw-bold">Status: <span class="text-primary">${h.inv_peminjaman_status}</span></div>
                        <div class="small mt-1 font-mono-code">Pinjam: ${h.inv_peminjaman_tgl_pinjam} ${h.inv_peminjaman_jam_pinjam || ''}</div>
                        <div class="small font-mono-code">Rencana Kembali: ${h.inv_peminjaman_tgl_kembali_rencana} ${h.inv_peminjaman_jam_kembali_rencana || ''}</div>
                        <div class="mt-2 d-flex gap-2 flex-wrap">${actionButtons}</div>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-2"><i class="fas fa-boxes me-1 text-primary"></i> Daftar Barang Inventaris</h6>
            <div class="ent-table-wrap">
                <table class="table table-custom align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:5%;">Pilih</th>
                            <th style="width:18%;">Kode</th>
                            <th style="width:37%;">Nama Barang</th>
                            <th style="width:25%;">Kondisi</th>
                            <th class="text-center" style="width:15%;">Status</th>
                        </tr>
                    </thead>
                    <tbody>${itemRows}</tbody>
                </table>
            </div>

            ${returnFormHtml}

            <h6 class="fw-bold mt-4 mb-2"><i class="fas fa-history me-1 text-secondary"></i> Riwayat Aktivitas</h6>
            <ul class="list-group list-group-flush border rounded-3">
                ${logRows || '<li class="list-group-item small text-muted">Belum ada log aktivitas.</li>'}
            </ul>
        `);
    }

    $(document).ready(function() {
        initTabelPeminjaman();
    });

    $('#filter-status-peminjaman, #btn-refresh-peminjaman').on('change click', function() {
        if (tabelPeminjaman) {
            tabelPeminjaman.ajax.reload();
        }
    });

    $(document).on('click', '.btn-detail-peminjaman', function() {
        currentKodePeminjaman = $(this).data('code');
        $('#detail-kode-peminjaman').text(currentKodePeminjaman);
        $('#body-detail-peminjaman').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');
        $('#modal-detail-peminjaman').modal('show');

        $.ajax({
            url: "{{ route('peminjaman_detail') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}", code: currentKodePeminjaman },
            dataType: "json"
        }).done(function(res) {
            if (res.status) {
                renderDetailModal(res);
            } else {
                $('#body-detail-peminjaman').html('<div class="alert alert-danger">' + (res.message || 'Gagal memuat detail.') + '</div>');
            }
        }).fail(function() {
            $('#body-detail-peminjaman').html('<div class="alert alert-danger">Terjadi kesalahan saat memuat detail.</div>');
        });
    });

    $(document).on('click', '.btn-ubah-status-pjm', function() {
        const statusBaru = $(this).data('status');
        $.ajax({
            url: "{{ route('peminjaman_update_status') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                code: currentKodePeminjaman,
                status: statusBaru
            },
            dataType: "json"
        }).done(function(res) {
            if (res.status) {
                Swal.fire('Berhasil', res.message, 'success');
                tabelPeminjaman.ajax.reload(null, false);
                $('.btn-detail-peminjaman[data-code="' + currentKodePeminjaman + '"]').trigger('click');
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        });
    });

    $(document).on('click', '#btn-proses-pengembalian', function() {
        const ids = [];
        $('.chk-kembali-item:checked').each(function() {
            ids.push($(this).val());
        });

        if (ids.length === 0) {
            Swal.fire('Peringatan', 'Pilih minimal satu barang yang dikembalikan.', 'warning');
            return;
        }

        $.ajax({
            url: "{{ route('peminjaman_proses_pengembalian') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                code: currentKodePeminjaman,
                detail_ids: ids,
                kondisi_kembali: $('#kondisi-kembali-input').val(),
                catatan_kembali: $('#catatan-kembali-input').val()
            },
            dataType: "json"
        }).done(function(res) {
            if (res.status) {
                Swal.fire('Berhasil', res.message, 'success');
                tabelPeminjaman.ajax.reload(null, false);
                $('.btn-detail-peminjaman[data-code="' + currentKodePeminjaman + '"]').trigger('click');
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        });
    });
</script>
@endsection
