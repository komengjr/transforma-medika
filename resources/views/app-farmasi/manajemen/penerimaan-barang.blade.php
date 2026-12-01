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

    .ent-card > .card-header {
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

    .table-custom .ent-input,
    .table-custom .form-control,
    .table-custom .form-select {
        padding-top: 6px !important;
        padding-bottom: 6px !important;
        height: 36px !important;
        font-size: 0.76rem !important;
    }

    .ent-input:focus,
    .form-control:focus,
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
                            <i class="fas fa-boxes-stacked text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge bg-primary text-white">
                                    <i class="fas fa-warehouse me-1"></i> MANAJEMEN FARMASI
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Receiving &amp; Stock Control</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Penerimaan Barang <span class="fw-normal" style="color: #cbd5e1;">(Purchase Order)</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-clipboard-check me-2 text-info"></i> Verifikasi Barang Masuk
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FORM UTAMA PENERIMAAN BARANG -->
<form id="formPO" class="fade-in">
    <!-- INFORMASI DOKUMEN PENERIMAAN -->
    <div class="ent-card mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-file-invoice text-primary"></i>
                <h6 class="fw-bold mb-0">Informasi Dokumen Penerimaan</h6>
            </div>
            <span class="ent-badge bg-primary text-white">Dokumen Penerimaan</span>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="row g-2">
                <div class="col-12 col-md-4">
                    <div class="d-flex gap-1 align-items-stretch">
                        <div class="form-floating-custom flex-grow-1">
                            <label for="noPO">Nomor PO (Ketik &amp; Enter)</label>
                            <input type="text" class="form-control ent-input font-mono-code" id="noPO"
                                placeholder="Contoh: PO-20261130-001 lalu Enter..." required>
                        </div>
                        <button type="button" id="btnCariPO"
                            class="btn ent-btn ent-btn-primary px-3 d-flex align-items-center justify-content-center"
                            style="height: 44px;" title="Cari Detail PO">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-floating-custom">
                        <label for="noFaktur">No. Faktur / Surat Jalan</label>
                        <input type="text" class="form-control ent-input font-mono-code" id="noFaktur"
                            placeholder="Opsional...">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-floating-custom">
                        <label for="tglTerima">Tanggal Penerimaan</label>
                        <input type="date" class="form-control ent-input font-mono-code" id="tglTerima"
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-floating-custom">
                        <label for="supplier">Supplier</label>
                        <input type="text" class="form-control ent-input" id="supplier"
                            placeholder="Nama supplier pengirim..." required>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-floating-custom">
                        <label for="gudangCode">Gudang Tujuan</label>
                        <select class="form-select ent-input font-mono-code" id="gudangCode">
                            <option value="GDG-UTAMA" selected>GDG-UTAMA (Gudang Utama)</option>
                            <option value="GDG-FARMASI">GDG-FARMASI (Depo Farmasi)</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-floating-custom">
                        <label for="diterima">Diterima Oleh</label>
                        <input type="text" class="form-control ent-input" id="diterima"
                            value="{{ Auth::user()->name ?? 'Agus Prasetyo' }}" required>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DETAIL BARANG -->
    <div class="ent-card mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-pills text-primary"></i>
                <h6 class="fw-bold mb-0">Detail Barang Diterima</h6>
                <span class="ent-badge bg-primary text-white" id="badgeStatusPO">Item Diterima</span>
            </div>

            <button type="button" class="btn ent-btn ent-btn-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-2"
                id="tambahBarang">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Baris Barang</span>
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle text-center w-100 mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th class="text-start" style="min-width: 210px;">Pilih / Nama Barang</th>
                            <th style="width: 95px;">Qty PO</th>
                            <th style="width: 110px;">Qty Terima</th>
                            <th style="width: 100px;">Satuan</th>
                            <th style="min-width: 130px;">No. Batch</th>
                            <th style="width: 145px;">Exp Date</th>
                            <th style="min-width: 130px;">Kondisi / Ket</th>
                            <th style="width: 75px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyBarang">
                        <tr>
                            <td class="font-mono-code fw-bold">1</td>
                            <td>
                                <select class="form-select ent-input select-obat" required>
                                    <option value="">-- Pilih Master Obat --</option>
                                    @foreach ($data as $obat)
                                        <option value="{{ $obat->farm_data_obat_code }}">{{ $obat->farm_data_obat_name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" class="form-control ent-input font-mono-code text-center input-qty-po"
                                    placeholder="0" min="0" value="0" required>
                            </td>
                            <td>
                                <input type="number" class="form-control ent-input font-mono-code text-center input-qty-terima"
                                    placeholder="0" min="1" required>
                            </td>
                            <td>
                                <input type="text" class="form-control ent-input text-center input-satuan"
                                    value="PCS" placeholder="Satuan">
                            </td>
                            <td>
                                <input type="text" class="form-control ent-input font-mono-code input-batch"
                                    placeholder="No. Batch">
                            </td>
                            <td>
                                <input type="date" class="form-control ent-input font-mono-code input-exp">
                            </td>
                            <td>
                                <input type="text" class="form-control ent-input input-ket"
                                    value="BAIK" placeholder="Keterangan...">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm ent-btn ent-btn-danger px-2.5 py-1 btn-hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer py-3 px-3 px-md-4 d-flex justify-content-end"
            style="background-color: rgba(79, 70, 229, 0.04); border-top: 1px solid var(--ent-grid-border);">
            <button type="submit" id="btnSimpanPenerimaan"
                class="btn ent-btn ent-btn-success px-4 py-2 d-inline-flex align-items-center gap-2">
                <i class="fas fa-save"></i>
                <span>Simpan Data Penerimaan</span>
            </button>
        </div>
    </div>
</form>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<audio id="popSound" src="https://cdn.pixabay.com/download/audio/2022/03/15/audio_1e1b4f8c5f.mp3?filename=pop-94319.mp3"></audio>

<script>
    const tbody = document.getElementById('tbodyBarang');
    const tambahBtn = document.getElementById('tambahBarang');
    const formPO = document.getElementById('formPO');
    const sound = document.getElementById('popSound');
    const inputNoPO = document.getElementById('noPO');
    const btnCariPO = document.getElementById('btnCariPO');
    const btnSimpanPenerimaan = document.getElementById('btnSimpanPenerimaan');
    const badgeStatusPO = document.getElementById('badgeStatusPO');

    let lastSearchedPO = '';
    let isPoBlocked = false;

    const optionsObat = `
        <option value="">-- Pilih Master Obat --</option>
        @foreach ($data as $obat)
            <option value="{{ $obat->farm_data_obat_code }}">{{ $obat->farm_data_obat_name }}</option>
        @endforeach
    `;

    function buatRowBarang(prefill = {}) {
        const obatCode  = prefill.obat_code || '';
        const obatName  = prefill.obat_name || '';
        const qtyPo     = prefill.qty_po ?? 0;
        const qtyTerima = prefill.qty_terima ?? '';
        const maxTerima = prefill.max_terima ?? '';
        const satuan    = prefill.satuan || 'PCS';
        const batchNo   = prefill.batch_no || '';
        const expDate   = prefill.exp_date || '';
        const ket       = prefill.keterangan || 'BAIK';

        let selectHtml = `<select class="form-select ent-input select-obat" required>${optionsObat}</select>`;
        if (obatCode && obatName) {
            selectHtml = `
                <select class="form-select ent-input select-obat" required>
                    <option value="${obatCode}" selected>[${obatCode}] ${obatName}</option>
                    ${optionsObat}
                </select>
            `;
        }

        const maxAttr = maxTerima !== '' ? `max="${maxTerima}"` : '';

        const row = document.createElement('tr');
        row.classList.add('fade-in');
        row.innerHTML = `
            <td class="font-mono-code fw-bold">${tbody.children.length + 1}</td>
            <td>${selectHtml}</td>
            <td>
                <input type="number" class="form-control ent-input font-mono-code text-center input-qty-po"
                    placeholder="0" min="0" value="${qtyPo}" required>
            </td>
            <td>
                <input type="number" class="form-control ent-input font-mono-code text-center input-qty-terima"
                    placeholder="0" min="1" ${maxAttr} value="${qtyTerima}" required>
            </td>
            <td>
                <input type="text" class="form-control ent-input text-center input-satuan"
                    value="${satuan}" placeholder="Satuan">
            </td>
            <td>
                <input type="text" class="form-control ent-input font-mono-code input-batch"
                    value="${batchNo}" placeholder="No. Batch">
            </td>
            <td>
                <input type="date" class="form-control ent-input font-mono-code input-exp"
                    value="${expDate}">
            </td>
            <td>
                <input type="text" class="form-control ent-input input-ket"
                    value="${ket}" placeholder="Keterangan...">
            </td>
            <td>
                <button type="button" class="btn btn-sm ent-btn ent-btn-danger px-2.5 py-1 btn-hapus">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        return row;
    }

    function resetTabelBarangKosong() {
        tbody.innerHTML = '';
        tbody.appendChild(buatRowBarang());
        updateNo();
    }

    tambahBtn.addEventListener('click', () => {
        if (isPoBlocked) {
            Swal.fire('Tidak Diizinkan', 'PO ini sudah terpenuhi penuh dan sudah di-generate GRN.', 'warning');
            return;
        }
        tbody.appendChild(buatRowBarang());
        try {
            sound.currentTime = 0;
            sound.play();
        } catch (e) {}
        updateNo();
    });

    tbody.addEventListener('click', (e) => {
        if (e.target.closest('.btn-hapus')) {
            const row = e.target.closest('tr');
            try {
                sound.currentTime = 0;
                sound.play();
            } catch (e) {}
            row.remove();
            updateNo();
        }
    });

    function updateNo() {
        [...tbody.children].forEach((tr, index) => {
            tr.children[0].textContent = index + 1;
        });
    }

    // Cari detail PO berdasarkan nomor PO (cek status penuh / parsial / tidak ditemukan)
    function cariDetailPO(forceSearch = false) {
        const noPo = (inputNoPO.value || '').trim();

        if (!noPo) {
            Swal.fire({
                icon: 'warning',
                title: 'Nomor PO Kosong',
                text: 'Silakan ketik Nomor PO terlebih dahulu lalu tekan Enter.'
            });
            return;
        }

        if (!forceSearch && noPo === lastSearchedPO) {
            return;
        }

        lastSearchedPO = noPo;
        btnCariPO.disabled = true;
        btnCariPO.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        $.ajax({
            url: "{{ route('penerimaan_get_po_detail') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                no_po: noPo
            },
            success: function (res) {
                btnCariPO.disabled = false;
                btnCariPO.innerHTML = '<i class="fas fa-search"></i>';

                if (res.status && res.po) {
                    isPoBlocked = false;
                    btnSimpanPenerimaan.disabled = false;
                    $('#supplier').val(res.po.farm_supplier_name || '');
                    tbody.innerHTML = '';

                    const sisaItems = (res.details || []).filter((item) => {
                        const orderQty = parseInt(item.farm_po_qty_order, 10) || 0;
                        const recvQty  = parseInt(item.farm_po_qty_received, 10) || 0;
                        return (orderQty - recvQty) > 0;
                    });

                    sisaItems.forEach((item) => {
                        const orderQty = parseInt(item.farm_po_qty_order, 10) || 0;
                        const recvQty  = parseInt(item.farm_po_qty_received, 10) || 0;
                        const sisaQty  = Math.max(0, orderQty - recvQty);

                        tbody.appendChild(buatRowBarang({
                            obat_code: item.farm_data_obat_code,
                            obat_name: item.farm_data_obat_name,
                            qty_po: sisaQty,
                            qty_terima: sisaQty,
                            max_terima: sisaQty,
                            satuan: item.farm_po_satuan || 'PCS',
                            exp_date: item.farm_po_est_exp_date || '',
                            keterangan: 'BAIK'
                        }));
                    });

                    updateNo();

                    if (Array.isArray(res.riwayat_grn) && res.riwayat_grn.length > 0) {
                        badgeStatusPO.textContent = 'PO Parsial (Sisa Terbuka)';
                        const listGrn = res.riwayat_grn
                            .map(g => `<b>${g.farm_grn_code}</b> (${g.farm_grn_date})`)
                            .join('<br>');

                        Swal.fire({
                            icon: 'info',
                            title: 'PO Masih Terbuka (Penerimaan Parsial)',
                            html: `Masih terdapat sisa barang yang belum diterima pada PO <b>${noPo}</b>.<br><br><small>GRN sebelumnya:</small><br>${listGrn}`
                        });
                    } else {
                        badgeStatusPO.textContent = 'PO Baru (Open)';
                    }
                } else {
                    isPoBlocked = false;
                    btnSimpanPenerimaan.disabled = false;
                    badgeStatusPO.textContent = 'Item Diterima';

                    Swal.fire({
                        icon: 'error',
                        title: 'No. PO Tidak Ditemukan',
                        html: `Nomor PO <b>${noPo}</b> tidak ditemukan di database.<br>Periksa kembali penulisan Nomor PO.`
                    }).then(() => {
                        inputNoPO.focus();
                        inputNoPO.select();
                    });
                }
            },
            error: function (xhr) {
                btnCariPO.disabled = false;
                btnCariPO.innerHTML = '<i class="fas fa-search"></i>';

                const resp = xhr.responseJSON || {};
                const pesanServer = resp.message || `Nomor PO "${noPo}" tidak ditemukan di database.`;

                // Kasus 1: PO sudah diterima penuh & sudah di-generate GRN (cegah double GRN)
                if (xhr.status === 409 || resp.code === 'PO_ALREADY_COMPLETED') {
                    isPoBlocked = true;
                    btnSimpanPenerimaan.disabled = true;
                    badgeStatusPO.textContent = 'PO Sudah Selesai (GRN Penuh)';
                    $('#supplier').val(resp.po?.farm_supplier_name || '');
                    resetTabelBarangKosong();

                    const listGrn = Array.isArray(resp.riwayat_grn) && resp.riwayat_grn.length > 0
                        ? '<br><br><small>Riwayat GRN yang sudah terbentuk:</small><br>' +
                          resp.riwayat_grn.map(g => `<b>${g.farm_grn_code}</b> (${g.farm_grn_date})`).join('<br>')
                        : '';

                    Swal.fire({
                        icon: 'warning',
                        title: 'PO Sudah Di-Generate GRN',
                        html: `Nomor PO <b class="text-danger">${noPo}</b> sudah terpenuhi penuh dan tidak dapat di-generate GRN ganda.${listGrn}`
                    }).then(() => {
                        inputNoPO.focus();
                        inputNoPO.select();
                    });
                    return;
                }

                // Kasus 2: Nomor PO tidak ditemukan di database
                isPoBlocked = false;
                btnSimpanPenerimaan.disabled = false;
                badgeStatusPO.textContent = 'Item Diterima';

                if (xhr.status === 404 || resp.code === 'PO_NOT_FOUND') {
                    Swal.fire({
                        icon: 'error',
                        title: 'No. PO Tidak Ditemukan',
                        html: `Nomor PO <b class="text-danger">${noPo}</b> tidak ditemukan di database.<br><small class="text-muted">${pesanServer}</small>`
                    }).then(() => {
                        inputNoPO.focus();
                        inputNoPO.select();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Mencari PO',
                        text: pesanServer
                    });
                }
            }
        });
    }

    // Tekan Enter pada kolom Nomor PO untuk mencari detail PO
    inputNoPO.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            cariDetailPO(true);
        }
    });

    // Klik tombol search untuk mencari detail PO
    btnCariPO.addEventListener('click', function () {
        cariDetailPO(true);
    });

    // Simpan Data Penerimaan Barang ke Database
    formPO.addEventListener('submit', (e) => {
        e.preventDefault();

        if (isPoBlocked) {
            Swal.fire({
                icon: 'warning',
                title: 'PO Sudah Di-Generate GRN',
                text: 'Nomor PO ini sudah terpenuhi penuh. Tidak dapat menyimpan penerimaan ganda.'
            });
            return;
        }

        const items = [];

        $('#tbodyBarang tr').each(function () {
            const obatCode  = $(this).find('.select-obat').val();
            const qtyPo     = parseInt($(this).find('.input-qty-po').val(), 10) || 0;
            const qtyTerima = parseInt($(this).find('.input-qty-terima').val(), 10) || 0;
            const satuan    = ($(this).find('.input-satuan').val() || 'PCS').trim();
            const batchNo   = ($(this).find('.input-batch').val() || '').trim();
            const expDate   = $(this).find('.input-exp').val() || '';
            const ket       = ($(this).find('.input-ket').val() || 'BAIK').trim();

            if (obatCode && qtyTerima > 0) {
                items.push({
                    obat_code: obatCode,
                    qty_po: qtyPo,
                    qty_terima: qtyTerima,
                    satuan: satuan,
                    batch_no: batchNo,
                    exp_date: expDate,
                    keterangan: ket
                });
            }
        });

        if (items.length === 0) {
            Swal.fire('Perhatian', 'Pilih minimal 1 obat dengan Qty Terima lebih dari 0!', 'warning');
            return;
        }

        btnSimpanPenerimaan.disabled = true;
        btnSimpanPenerimaan.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

        $.ajax({
            url: "{{ route('penerimaan_barang_store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                no_po: $('#noPO').val().trim(),
                no_faktur: $('#noFaktur').val().trim(),
                tgl_terima: $('#tglTerima').val(),
                supplier: $('#supplier').val().trim(),
                gudang_code: $('#gudangCode').val(),
                diterima_oleh: $('#diterima').val().trim(),
                items: items
            },
            success: function (res) {
                if (res.status) {
                    try {
                        sound.currentTime = 0;
                        sound.play();
                    } catch (err) {}

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Masuk Gudang',
                        text: res.message,
                        timer: 1800,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    btnSimpanPenerimaan.disabled = false;
                    btnSimpanPenerimaan.innerHTML = '<i class="fas fa-save"></i> <span>Simpan Data Penerimaan</span>';
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function (xhr) {
                btnSimpanPenerimaan.disabled = false;
                btnSimpanPenerimaan.innerHTML = '<i class="fas fa-save"></i> <span>Simpan Data Penerimaan</span>';
                const msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data penerimaan.';
                Swal.fire('Error', msg, 'error');
            }
        });
    });
</script>
@endsection
