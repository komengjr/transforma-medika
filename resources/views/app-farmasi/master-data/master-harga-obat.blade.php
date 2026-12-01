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
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.26);
        --ent-card-bg: #ffffff;
        --ent-surface-soft: rgba(79, 70, 229, 0.06);
        --ent-input-bg: #ffffff;
        --ent-dropdown-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-card-bg: #0f172a;
        --ent-surface-soft: rgba(99, 102, 241, 0.12);
        --ent-input-bg: #1e293b;
        --ent-dropdown-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    /* Hero Banner */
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

    /* Enterprise Card */
    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--ent-card-bg);
        color: var(--bs-body-color);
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

    /* Buttons & Badges */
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

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover {
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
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

    /* Floating Inputs & Choices.js */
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
        background-color: var(--ent-input-bg) !important;
        font-size: 0.8rem !important;
        transition: all 0.2s ease;
    }

    .ent-input-floating {
        padding-top: 18px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        height: 44px !important;
    }

    .ent-input:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-input:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        background-color: var(--ent-surface-soft) !important;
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
        background-color: var(--ent-input-bg) !important;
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
        background-color: var(--ent-input-bg) !important;
        color: var(--ent-dropdown-text) !important;
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        box-shadow: 0 16px 32px -6px rgba(15, 23, 42, 0.28) !important;
        max-height: 240px !important;
        overflow-y: auto !important;
        z-index: 1095 !important;
    }

    .form-floating-custom .choices__input {
        background-color: var(--ent-input-bg) !important;
        color: var(--ent-dropdown-text) !important;
        font-size: 0.8rem !important;
        margin-bottom: 0 !important;
    }

    .form-floating-custom .choices__list--dropdown .choices__item--selectable.is-highlighted {
        background-color: var(--ent-indigo) !important;
        color: #ffffff !important;
    }

    /* Table */
    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        background-color: transparent !important;
        --bs-table-bg: transparent;
        --bs-table-accent-bg: transparent;
        --bs-table-color: var(--bs-body-color);
        --bs-table-border-color: var(--ent-grid-border);
    }

    .table-custom thead th {
        background-color: var(--ent-surface-soft) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 12px 10px;
    }

    .table-custom tbody tr {
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.06) !important;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 9px 10px;
        vertical-align: middle;
        font-size: 0.81rem;
        font-weight: 500;
    }

    .ent-code-pill {
        background-color: var(--ent-surface-soft);
        border: 1px solid var(--ent-grid-border);
        border-radius: 7px;
        padding: 3px 8px;
        font-size: 0.74rem;
        font-weight: 700;
        display: inline-block;
    }

    .form-switch .form-check-input.toggle-status {
        width: 2.5rem;
        height: 1.25rem;
        cursor: pointer;
    }

    .form-switch .form-check-input.toggle-status:checked {
        background-color: var(--ent-indigo);
        border-color: var(--ent-indigo);
    }
</style>
@endsection

@section('content')
<!-- HEADER HERO BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-tags text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge bg-primary text-white">
                                    <i class="fas fa-capsules me-1"></i> MANAJEMEN FARMASI
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Pengaturan Tarif &amp; Penjamin</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master Harga Obat <span class="fw-normal" style="color: #cbd5e1;">(Penjamin &amp; Sub Penjamin)</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="fw-bold" style="font-size: 0.82rem; color: #ffffff;">
                                <i class="fas fa-pills me-2 text-info"></i> Total Katalog: <span class="font-mono-code">{{ count($obats) }}</span> Obat
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FORM KELOLA HARGA -->
<form id="form-master-harga-obat">
    @csrf

    <!-- FILTER PENJAMIN & SUB PENJAMIN -->
    <div class="ent-card ent-card-dropdown-safe mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-filter text-primary"></i>
                <h6 class="fw-bold mb-0">Target Penjamin &amp; Kelompok Pelanggan</h6>
            </div>
            <span class="badge bg-primary text-white" id="badge-status-filter">Pilih Penjamin &amp; Kelompok</span>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <label for="penjamin_id">Penjamin Utama</label>
                        <select id="penjamin_id" name="penjamin_id" class="form-select ent-input ent-input-floating" required>
                            <option value="">-- Pilih Penjamin Utama --</option>
                            @foreach($penjamins as $pj)
                            <option value="{{ $pj->id }}">{{ $pj->nama_penjamin }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating-custom">
                        <label for="sub_penjamin_id">Kelompok Pelanggan (Sub Penjamin)</label>
                        <select id="sub_penjamin_id" name="sub_penjamin_id" class="form-select ent-input ent-input-floating" required>
                            <option value="">-- Pilih Penjamin Utama Dulu --</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN TABLE HARGA OBAT -->
    <div class="ent-card mb-4">
        <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-success"></i>
                <h6 class="fw-bold mb-0">Daftar Harga Jual Obat &amp; Status Aktif</h6>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="ent-badge bg-primary text-white font-mono-code" id="counter-aktif">
                    Aktif: 0 Item
                </span>
                <button type="submit" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-simpan-harga">
                    <i class="fas fa-save me-1"></i> Simpan Semua Perubahan
                </button>
            </div>
        </div>

        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="table-harga-obat" class="table table-custom align-middle w-100 mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th class="text-center" style="width: 95px;">Status Aktif</th>
                            <th class="text-center" style="width: 140px;">Kode Obat</th>
                            <th class="text-start">Nama Obat</th>
                            <th class="text-center" style="width: 110px;">Satuan</th>
                            <th class="text-end" style="width: 240px;">Harga Jual (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($obats as $obat)
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $no++ }}</td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center m-0">
                                    <input class="form-check-input toggle-status" type="checkbox"
                                        name="item[{{ $obat->farm_data_obat_code }}][status]"
                                        value="1"
                                        data-kode="{{ $obat->farm_data_obat_code }}">
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="ent-code-pill font-mono-code text-primary">{{ $obat->farm_data_obat_code }}</span>
                            </td>
                            <td class="text-start fw-bold">{{ $obat->farm_data_obat_name }}</td>
                            <td class="text-center">
                                <span class="ent-badge bg-primary text-white">{{ $obat->farm_data_satuan_name ?? '-' }}</span>
                            </td>
                            <td class="text-end">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text font-mono-code fw-bold" style="border: 1px solid var(--ent-grid-border); border-radius: 10px 0 0 10px; font-size: 0.76rem;">Rp</span>
                                    <input type="text"
                                        class="form-control ent-input font-mono-code text-end input-harga-format"
                                        style="border-radius: 0 10px 10px 0 !important;"
                                        data-kode="{{ $obat->farm_data_obat_code }}"
                                        placeholder="0"
                                        value="0"
                                        disabled>
                                </div>
                                <input type="hidden"
                                    name="item[{{ $obat->farm_data_obat_code }}][harga]"
                                    class="input-harga-raw"
                                    data-kode="{{ $obat->farm_data_obat_code }}"
                                    value="0">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let tableHarga = null;
    let choicePenjamin = null;
    let choiceSubPenjamin = null;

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

    function updateCounterAktif() {
        if (!tableHarga) return;
        let totalAktif = tableHarga.$('.toggle-status:checked').length;
        $('#counter-aktif').text('Aktif: ' + totalAktif + ' Item');
    }

    function resetSemuaInputHarga() {
        if (!tableHarga) return;
        tableHarga.$('.input-harga-format').val('0').prop('disabled', true);
        tableHarga.$('.input-harga-raw').val('0');
        tableHarga.$('.toggle-status').prop('checked', false);
        updateCounterAktif();
    }

    $(document).ready(function() {
        tableHarga = $('#table-harga-obat').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: {
                search: "",
                searchPlaceholder: "Cari kode atau nama obat..."
            }
        });

        const penjaminEl = document.getElementById('penjamin_id');
        const subPenjaminEl = document.getElementById('sub_penjamin_id');

        if (penjaminEl && typeof Choices !== 'undefined') {
            choicePenjamin = new Choices(penjaminEl, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Penjamin tidak ditemukan'
            });

            penjaminEl.addEventListener('showDropdown', function() {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });
            penjaminEl.addEventListener('hideDropdown', function() {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }

        if (subPenjaminEl && typeof Choices !== 'undefined') {
            choiceSubPenjamin = new Choices(subPenjaminEl, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Kelompok pelanggan tidak ditemukan'
            });

            subPenjaminEl.addEventListener('showDropdown', function() {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });
            subPenjaminEl.addEventListener('hideDropdown', function() {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }

        // Toggle Switch Aktif / Non-Aktif
        $(document).on('change', '.toggle-status', function() {
            let kode = $(this).data('kode');
            let inputFormat = $(`input.input-harga-format[data-kode="${kode}"]`);

            if ($(this).is(':checked')) {
                inputFormat.prop('disabled', false).focus().select();
            } else {
                inputFormat.prop('disabled', true).val('0');
                $(`input.input-harga-raw[data-kode="${kode}"]`).val('0');
            }
            updateCounterAktif();
        });

        // Format Rupiah saat diketik
        $(document).on('input', '.input-harga-format', function() {
            let valFormatted = formatRupiah($(this).val());
            $(this).val(valFormatted);

            let kode = $(this).data('kode');
            let valRaw = valFormatted.replace(/\./g, '');
            $(`input.input-harga-raw[data-kode="${kode}"]`).val(valRaw === '' ? '0' : valRaw);
        });

        // Ubah Penjamin Utama -> Muat Sub Penjamin
        $('#penjamin_id').on('change', function() {
            let penjaminId = $(this).val();
            resetSemuaInputHarga();
            $('#badge-status-filter').text('Pilih Kelompok Pelanggan');

            if (choiceSubPenjamin) {
                choiceSubPenjamin.clearStore();
                choiceSubPenjamin.setChoices([
                    { value: '', label: penjaminId ? 'Sedang memuat...' : '-- Pilih Penjamin Utama Dulu --', selected: true }
                ], 'value', 'label', true);
            } else {
                $('#sub_penjamin_id').html(`<option value="">${penjaminId ? 'Sedang memuat...' : '-- Pilih Penjamin Utama Dulu --'}</option>`);
            }

            if (!penjaminId) return;

            $.ajax({
                url: "{{ route('ranap.get.subpenjamin') }}",
                type: "GET",
                data: {
                    penjamin_id: penjaminId
                },
                success: function(res) {
                    if (choiceSubPenjamin) {
                        let listChoices = [{ value: '', label: '-- Pilih Kelompok Pelanggan --', selected: true }];
                        res.forEach(function(item) {
                            listChoices.push({
                                value: String(item.id),
                                label: item.nama_sub_penjamin
                            });
                        });
                        choiceSubPenjamin.setChoices(listChoices, 'value', 'label', true);
                    } else {
                        let options = '<option value="">-- Pilih Kelompok Pelanggan --</option>';
                        res.forEach(function(item) {
                            options += `<option value="${item.id}">${item.nama_sub_penjamin}</option>`;
                        });
                        $('#sub_penjamin_id').html(options);
                    }
                }
            });
        });

        // Ubah Sub Penjamin -> Tarik data harga dan status tersimpan
        $('#sub_penjamin_id').on('change', function() {
            let subPenjaminId = $(this).val();
            resetSemuaInputHarga();

            if (!subPenjaminId) {
                $('#badge-status-filter').text('Pilih Kelompok Pelanggan');
                return;
            }

            let labelSub = $('#sub_penjamin_id option:selected').text();
            $('#badge-status-filter').text('Target: ' + labelSub);

            $.ajax({
                url: "{{ route('manajemen_farmasi_harga_obat_get') }}",
                type: "GET",
                data: {
                    sub_penjamin_id: subPenjaminId
                },
                success: function(res) {
                    if (res.prices && tableHarga) {
                        $.each(res.prices, function(kodeObat, dataObj) {
                            if (dataObj.status == 1) {
                                let rowSwitch = tableHarga.$(`input.toggle-status[data-kode="${kodeObat}"]`);
                                let rowFormat = tableHarga.$(`input.input-harga-format[data-kode="${kodeObat}"]`);
                                let rowRaw = tableHarga.$(`input.input-harga-raw[data-kode="${kodeObat}"]`);

                                rowSwitch.prop('checked', true);
                                rowFormat.prop('disabled', false);

                                let formatted = formatRupiah(String(dataObj.harga_jual));
                                rowFormat.val(formatted);
                                rowRaw.val(dataObj.harga_jual);
                            }
                        });
                        updateCounterAktif();
                    }
                }
            });
        });
    });

    // Submit Form Simpan Harga & Status (termasuk input di semua halaman DataTables)
    $('#form-master-harga-obat').on('submit', function(e) {
        e.preventDefault();
        let subPenjamin = $('#sub_penjamin_id').val();
        if (!subPenjamin) {
            Swal.fire('Perhatian', 'Pilih Kelompok Pelanggan (Sub Penjamin) terlebih dahulu!', 'warning');
            return;
        }

        let btn = $('#btn-simpan-harga');
        let originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');

        let payload = $(this).find('input[name="_token"], select[name="penjamin_id"], select[name="sub_penjamin_id"]').serialize();
        if (tableHarga) {
            let tableInputs = tableHarga.$('input').serialize();
            if (tableInputs) {
                payload += '&' + tableInputs;
            }
        }

        $.ajax({
            url: "{{ route('farmasi.harga.obat.save') }}",
            type: "POST",
            data: payload,
            success: function(res) {
                btn.prop('disabled', false).html(originalHtml);
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: res.message || 'Terjadi kesalahan.'
                    });
                }
            },
            error: function() {
                btn.prop('disabled', false).html(originalHtml);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal menghubungi server.'
                });
            }
        });
    });
</script>
@endsection
