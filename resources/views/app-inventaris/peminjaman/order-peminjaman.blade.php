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

    .ent-card>.card-header {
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

    .ent-form-floating {
        position: relative;
    }

    .ent-form-floating label {
        position: absolute;
        top: 5px;
        left: 11px;
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--bs-secondary-color, #64748b);
        pointer-events: none;
        z-index: 5;
    }

    .ent-input,
    .ent-select {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        font-size: 0.82rem !important;
    }

    .ent-input {
        padding-top: 19px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        height: 45px !important;
    }

    .ent-select {
        padding-top: 17px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        height: 45px !important;
    }

    .ent-textarea {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        font-weight: 500 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding-top: 22px !important;
        font-size: 0.82rem !important;
    }

    .ent-input:focus,
    .ent-select:focus,
    .ent-textarea:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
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
                            <i class="fas fa-clipboard-check fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-hand-holding me-1"></i> SIRKULASI INVENTARIS
                                </span>
                                <span class="font-mono-code small" style="color: #cbd5e1;">
                                    Akses: {{ $akses }} | Kode: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Order <span class="fw-normal" style="color: #cbd5e1;">Peminjaman Barang</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Buat pengajuan peminjaman aset &amp; barang inventaris, tentukan jadwal kembali, dan pilih daftar barang.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-simpan-order-top">
                            <i class="fas fa-paper-plane me-1"></i> Ajukan Peminjaman
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="form-order-peminjaman">
    @csrf
    <div class="row g-3">
        <!-- KOLOM KIRI: INFORMASI PEMINJAMAN & JADWAL -->
        <div class="col-lg-4">
            <div class="ent-card mb-3">
                <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
                    <i class="fas fa-info-circle text-primary"></i>
                    <h6 class="mb-0 fw-bold">Detail Peminjaman</h6>
                </div>
                <div class="card-body p-3 p-md-4 ent-body-surface">
                    <div class="mb-3 ent-form-floating">
                        <label for="judul_peminjaman">Judul / Agenda Peminjaman <span class="text-danger">*</span></label>
                        <input class="form-control ent-input" id="judul_peminjaman" name="judul_peminjaman"
                            type="text" placeholder="Contoh: Kegiatan MCU Lapangan" required>
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="tipe_peminjaman">Tipe Peminjaman <span class="text-danger">*</span></label>
                        <select class="form-select ent-select" id="tipe_peminjaman" name="tipe_peminjaman" required>
                            <option value="">Pilih tipe peminjaman...</option>
                            <option value="Operasional Harian">Operasional Harian</option>
                            <option value="Kegiatan / Event Lapangan">Kegiatan / Event Lapangan</option>
                            <option value="Proyek / Instalasi">Proyek / Instalasi</option>
                            <option value="Kebutuhan Darurat">Kebutuhan Darurat</option>
                        </select>
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="peminjam_nama">Nama Peminjam <span class="text-danger">*</span></label>
                        <input class="form-control ent-input" id="peminjam_nama" name="peminjam_nama"
                            type="text" value="{{ Auth::user()->name ?? '' }}" placeholder="Nama lengkap peminjam" required>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="peminjam_unit">Unit / Bagian</label>
                            <input class="form-control ent-input" id="peminjam_unit" name="peminjam_unit"
                                type="text" placeholder="Contoh: IT / Logistik">
                        </div>
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="lokasi_tujuan_code">Lokasi Tujuan</label>
                            <select class="form-select ent-select" id="lokasi_tujuan_code" name="lokasi_tujuan_code">
                                <option value="">Pilih lokasi...</option>
                                @foreach ($locations ?? [] as $loc)
                                <option value="{{ $loc->inv_data_location_code }}">{{ $loc->inv_data_location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="ent-form-floating">
                        <label for="keperluan">Catatan / Keperluan</label>
                        <textarea class="form-control ent-textarea" id="keperluan" name="keperluan" rows="2"
                            placeholder="Keterangan tambahan peminjaman..."></textarea>
                    </div>
                </div>
            </div>

            <div class="ent-card mb-3">
                <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
                    <i class="fas fa-calendar-alt text-primary"></i>
                    <h6 class="mb-0 fw-bold">Jadwal Pinjam &amp; Kembali</h6>
                </div>
                <div class="card-body p-3 p-md-4 ent-body-surface">
                    <div class="row g-2">
                        <div class="col-sm-7 mb-3 ent-form-floating">
                            <label for="tgl_pinjam">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input class="form-control ent-input" id="tgl_pinjam" name="tgl_pinjam"
                                type="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-sm-5 mb-3 ent-form-floating">
                            <label for="jam_pinjam">Jam Pinjam</label>
                            <input class="form-control ent-input" id="jam_pinjam" name="jam_pinjam"
                                type="time" value="{{ date('H:i') }}">
                        </div>
                        <div class="col-sm-7 mb-0 ent-form-floating">
                            <label for="tgl_kembali_rencana">Rencana Kembali <span class="text-danger">*</span></label>
                            <input class="form-control ent-input" id="tgl_kembali_rencana" name="tgl_kembali_rencana"
                                type="date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        <div class="col-sm-5 mb-0 ent-form-floating">
                            <label for="jam_kembali_rencana">Jam Kembali</label>
                            <input class="form-control ent-input" id="jam_kembali_rencana" name="jam_kembali_rencana"
                                type="time" value="17:00">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: DAFTAR BARANG DIPINJAM -->
        <div class="col-lg-8">
            <div class="ent-card mb-3">
                <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-boxes text-primary"></i>
                        <h6 class="mb-0 fw-bold">Daftar Barang Yang Dipinjam</h6>
                        <span class="badge rounded-pill bg-primary" id="badge-total-item">0 Item</span>
                    </div>
                    <button type="button" class="btn ent-btn ent-btn-primary px-3 py-1.5"
                        data-bs-toggle="modal" data-bs-target="#modal-pilih-barang" id="btn-buka-pilih-barang">
                        <i class="fas fa-search-plus me-1"></i> Pilih / Cari Barang
                    </button>
                </div>

                <div class="card-body p-0 ent-body-surface">
                    <div class="ent-table-wrap">
                        <table id="tabel-barang-dipinjam" class="table table-custom align-middle mb-0 w-100">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">No</th>
                                    <th style="width: 20%;">Kode Barang</th>
                                    <th style="width: 30%;">Nama Barang</th>
                                    <th style="width: 18%;">Lokasi Asal</th>
                                    <th class="text-center" style="width: 15%;">Kondisi</th>
                                    <th class="text-center" style="width: 12%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-barang-dipinjam">
                                <tr id="row-kosong-barang">
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-box-open fa-2x mb-2 d-block opacity-50"></i>
                                        Belum ada barang dipilih. Klik <strong>Pilih / Cari Barang</strong> untuk menambahkan inventaris.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PANEL SIMPAN ORDER -->
            <div class="ent-card">
                <div class="card-body p-3 p-md-4 ent-body-surface">
                    <div class="row justify-content-between align-items-center gy-2">
                        <div class="col-md">
                            <h6 class="mb-1 fw-bold">Siap mengajukan peminjaman?</h6>
                            <p class="mb-0 small text-muted">Pastikan data peminjam, jadwal kembali, dan barang inventaris sudah sesuai.</p>
                        </div>
                        <div class="col-auto d-flex gap-2">
                            <button type="reset" class="btn btn-outline-secondary ent-btn px-3 py-2" id="btn-reset-order">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn ent-btn ent-btn-primary px-4 py-2" id="btn-simpan-order">
                                <i class="fas fa-save me-1"></i> Simpan Order Peminjaman
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- MODAL PILIH BARANG INVENTARIS -->
<div class="modal fade" id="modal-pilih-barang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h6 class="modal-title fw-bold mb-0">
                    <i class="fas fa-boxes me-2 text-info"></i>Pilih Barang Inventaris Tersedia
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4">
                <div class="input-group mb-3">
                    <span class="input-group-text bg-transparent"><i class="fas fa-search text-primary"></i></span>
                    <input type="text" class="form-control" id="input-cari-barang-modal"
                        placeholder="Ketik nama barang, kode inventaris, merek, atau serial...">
                    <button type="button" class="btn ent-btn ent-btn-primary px-3" id="btn-cari-barang-modal">Cari</button>
                </div>

                <div class="ent-table-wrap" style="max-height: 360px; overflow-y: auto !important;">
                    <table class="table table-custom align-middle mb-0 w-100">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Merk / Seri</th>
                                <th>Lokasi</th>
                                <th class="text-center">Pilih</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-daftar-barang-modal">
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Memuat daftar barang...</td>
                            </tr>
                        </tbody>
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
    let selectedBarang = [];

    function renderSelectedBarang() {
        const tbody = $('#tbody-barang-dipinjam');
        $('#badge-total-item').text(selectedBarang.length + ' Item');

        if (selectedBarang.length === 0) {
            tbody.html(`
            <tr id="row-kosong-barang">
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="fas fa-box-open fa-2x mb-2 d-block opacity-50"></i>
                    Belum ada barang dipilih. Klik <strong>Pilih / Cari Barang</strong> untuk menambahkan inventaris.
                </td>
            </tr>
        `);
            return;
        }

        let html = '';
        selectedBarang.forEach((item, idx) => {
            const klasifikasiLabel = item.id_inv_data_class_name || item.id_inv_data_class_code || '-';
            const lokasiLabel = item.inv_data_location_name || item.inv_data_location_code || '-';
            const noInvLabel = item.inv_data_master_no || item.inv_data_master_code;

            html += `
            <tr>
                <td class="text-center font-mono-code">${idx + 1}</td>
                <td>
                    <div class="font-mono-code fw-semibold">${item.inv_data_master_code}</div>
                    <small class="text-muted font-mono-code">${noInvLabel}</small>
                </td>
                <td>
                    <div class="fw-bold">${item.inv_data_master_name}</div>
                    <small class="text-muted">${klasifikasiLabel} &bull; ${item.inv_data_master_merk || '-'} ${item.inv_data_master_type ? '/ ' + item.inv_data_master_type : ''}</small>
                </td>
                <td>${lokasiLabel}</td>
                <td class="text-center">
                    <select class="form-select form-select-sm kondisi-barang" data-index="${idx}">
                        <option value="Baik" ${item.kondisi === 'Baik' ? 'selected' : ''}>Baik</option>
                        <option value="Perlu Cek" ${item.kondisi === 'Perlu Cek' ? 'selected' : ''}>Perlu Cek</option>
                    </select>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-barang" data-index="${idx}" title="Hapus">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;
        });
        tbody.html(html);
    }

    function loadBarangTersedia(keyword = '') {
        $('#tbody-daftar-barang-modal').html(
            '<tr><td colspan="5" class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary me-1"></div> Mencari barang...</td></tr>'
        );

        $.ajax({
            url: "{{ route('peminjaman_get_barang') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                search: keyword
            },
            dataType: "json"
        }).done(function(res) {
            const list = res.data || [];
            if (list.length === 0) {
                $('#tbody-daftar-barang-modal').html(
                    '<tr><td colspan="5" class="text-center text-muted py-3">Tidak ada barang tersedia yang cocok.</td></tr>'
                );
                return;
            }

            let rows = '';
            list.forEach(item => {
                const alreadyAdded = selectedBarang.some(b => b.inv_data_master_code === item.inv_data_master_code);
                const btnHtml = alreadyAdded ?
                    '<span class="badge bg-secondary">Terpilih</span>' :
                    `<button type="button" class="btn btn-sm ent-btn ent-btn-primary btn-tambah-item-pinjam" data-item='${JSON.stringify(item).replace(/'/g, "&apos;")}'>
                       <i class="fas fa-plus"></i> Pilih
                   </button>`;

                const lokasiLabel = item.inv_data_location_name || item.inv_data_location_code || '-';
                const klasifikasiLabel = item.id_inv_data_class_name || item.id_inv_data_class_code || '-';

                rows += `
                <tr>
                    <td>
                        <div class="font-mono-code small fw-semibold">${item.inv_data_master_code}</div>
                        <small class="text-muted font-mono-code">${item.inv_data_master_no || ''}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">${item.inv_data_master_name}</div>
                        <small class="text-muted">${klasifikasiLabel}</small>
                    </td>
                    <td class="small">${item.inv_data_master_merk || '-'} ${item.inv_data_master_type ? '/ ' + item.inv_data_master_type : ''}<br><span class="text-muted font-mono-code">${item.inv_data_master_seri || ''}</span></td>
                    <td class="small">${lokasiLabel}</td>
                    <td class="text-center">${btnHtml}</td>
                </tr>
            `;
            });
            $('#tbody-daftar-barang-modal').html(rows);
        }).fail(function() {
            $('#tbody-daftar-barang-modal').html(
                '<tr><td colspan="5" class="text-center text-danger py-3">Gagal memuat daftar barang.</td></tr>'
            );
        });
    }

    $(document).on('click', '#btn-buka-pilih-barang', function() {
        loadBarangTersedia($('#input-cari-barang-modal').val());
    });

    $(document).on('click', '#btn-cari-barang-modal', function() {
        loadBarangTersedia($('#input-cari-barang-modal').val());
    });

    $(document).on('keyup', '#input-cari-barang-modal', function(e) {
        if (e.key === 'Enter') {
            loadBarangTersedia($(this).val());
        }
    });

    $(document).on('click', '.btn-tambah-item-pinjam', function() {
        const item = $(this).data('item');
        if (!selectedBarang.some(b => b.inv_data_master_code === item.inv_data_master_code)) {
            selectedBarang.push({
                ...item,
                qty: 1,
                kondisi: 'Baik'
            });
            renderSelectedBarang();
            $(this).replaceWith('<span class="badge bg-secondary">Terpilih</span>');
        }
    });

    $(document).on('change', '.kondisi-barang', function() {
        const idx = $(this).data('index');
        if (selectedBarang[idx]) {
            selectedBarang[idx].kondisi = $(this).val();
        }
    });

    $(document).on('click', '.btn-hapus-barang', function() {
        const idx = $(this).data('index');
        selectedBarang.splice(idx, 1);
        renderSelectedBarang();
    });

    $(document).on('click', '#btn-simpan-order-top', function() {
        $('#form-order-peminjaman').trigger('submit');
    });

    $(document).on('click', '#btn-reset-order', function() {
        selectedBarang = [];
        renderSelectedBarang();
    });

    $('#form-order-peminjaman').on('submit', function(e) {
        e.preventDefault();

        if (selectedBarang.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Barang Belum Dipilih',
                text: 'Silakan pilih minimal satu barang inventaris yang akan dipinjam.',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        const payload = {
            _token: $('input[name="_token"]').val(),
            judul_peminjaman: $('#judul_peminjaman').val(),
            tipe_peminjaman: $('#tipe_peminjaman').val(),
            peminjam_nama: $('#peminjam_nama').val(),
            peminjam_unit: $('#peminjam_unit').val(),
            lokasi_tujuan_code: $('#lokasi_tujuan_code').val(),
            tgl_pinjam: $('#tgl_pinjam').val(),
            jam_pinjam: $('#jam_pinjam').val(),
            tgl_kembali_rencana: $('#tgl_kembali_rencana').val(),
            jam_kembali_rencana: $('#jam_kembali_rencana').val(),
            keperluan: $('#keperluan').val(),
            items: selectedBarang.map(b => ({
                code: b.inv_data_master_code,
                qty: b.qty || 1,
                kondisi: b.kondisi || 'Baik'
            }))
        };

        const btnSubmit = $('#btn-simpan-order, #btn-simpan-order-top');
        btnSubmit.prop('disabled', true);

        $.ajax({
            url: "{{ route('peminjaman_simpan_order') }}",
            type: "POST",
            data: payload,
            dataType: "json"
        }).done(function(res) {
            btnSubmit.prop('disabled', false);
            if (res.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Order Berhasil',
                    text: res.message,
                    confirmButtonColor: '#4f46e5'
                }).then(() => {
                    $('#form-order-peminjaman')[0].reset();
                    selectedBarang = [];
                    renderSelectedBarang();
                });
            } else {
                Swal.fire('Gagal', res.message || 'Gagal menyimpan order.', 'error');
            }
        }).fail(function(xhr) {
            btnSubmit.prop('disabled', false);
            const msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan order peminjaman.';
            Swal.fire('Error', msg, 'error');
        });
    });
</script>
@endsection
