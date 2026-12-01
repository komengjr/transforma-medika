@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.26);
        --ent-card-bg: #ffffff;
        --ent-surface-soft: rgba(79, 70, 229, 0.06);
        --ent-input-bg: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-card-bg: #0f172a;
        --ent-surface-soft: rgba(99, 102, 241, 0.12);
        --ent-input-bg: #1e293b;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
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

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--ent-card-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .ent-card > .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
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

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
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

    .ent-input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--ent-input-bg) !important;
        font-size: 0.8rem !important;
        transition: all 0.2s ease;
    }

    .ent-input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-input:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        background-color: var(--ent-surface-soft) !important;
    }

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
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Sumber Data: farm_data_obat_sale</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Pengaturan <span class="fw-normal" style="color: #cbd5e1;">Harga Default Obat</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="fw-bold" style="font-size: 0.82rem; color: #ffffff;">
                                <i class="fas fa-pills me-2 text-info"></i> Total Obat: <span class="font-mono-code">{{ count($obats) }}</span> Item
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FORM HARGA DEFAULT OBAT -->
<form id="form-harga-default-obat">
    @csrf
    <input type="hidden" name="akses" value="{{ $akses }}">
    <input type="hidden" name="code" value="{{ $code }}">

    <div class="ent-card mb-4">
        <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-money-bill-wave text-success"></i>
                <h6 class="fw-bold mb-0">Daftar Harga Default Obat</h6>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="ent-badge bg-primary text-white font-mono-code" id="counter-aktif">
                    Aktif: 0 Item
                </span>
                <button type="submit" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-simpan-default">
                    <i class="fas fa-save me-1"></i> Simpan Harga Default
                </button>
            </div>
        </div>

        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="table-harga-default" class="table table-custom align-middle w-100 mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th class="text-center" style="width: 95px;">Aktif</th>
                            <th class="text-center" style="width: 140px;">Kode Obat</th>
                            <th class="text-start">Nama Obat</th>
                            <th class="text-center" style="width: 110px;">Satuan</th>
                            <th class="text-end" style="width: 240px;">Harga Default (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($obats as $obat)
                        @php
                            $kode = $obat->farm_data_obat_code;
                            $hargaVal = (float) ($obat->harga_default_aktif ?? 0);
                            $isAktif = (int) ($obat->status_aktif ?? 0) === 1;
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $no++ }}</td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center m-0">
                                    <input class="form-check-input toggle-status" type="checkbox"
                                        name="item[{{ $kode }}][status]"
                                        value="1"
                                        data-kode="{{ $kode }}"
                                        {{ $isAktif ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="ent-code-pill font-mono-code text-primary">{{ $kode }}</span>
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
                                        data-kode="{{ $kode }}"
                                        placeholder="0"
                                        value="{{ $hargaVal > 0 ? number_format($hargaVal, 0, ',', '.') : '0' }}"
                                        {{ $isAktif ? '' : 'disabled' }}>
                                </div>
                                <input type="hidden"
                                    name="item[{{ $kode }}][harga]"
                                    class="input-harga-raw"
                                    data-kode="{{ $kode }}"
                                    value="{{ $hargaVal > 0 ? (int) $hargaVal : 0 }}">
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let tableDefault = null;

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
        if (!tableDefault) return;
        let totalAktif = tableDefault.$('.toggle-status:checked').length;
        $('#counter-aktif').text('Aktif: ' + totalAktif + ' Item');
    }

    $(document).ready(function() {
        tableDefault = $('#table-harga-default').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            language: {
                search: "",
                searchPlaceholder: "Cari kode atau nama obat..."
            }
        });

        updateCounterAktif();

        $(document).on('change', '.toggle-status', function() {
            let kode = $(this).data('kode');
            let inputFormat = $(`input.input-harga-format[data-kode="${kode}"]`);
            let inputRaw = $(`input.input-harga-raw[data-kode="${kode}"]`);

            if ($(this).is(':checked')) {
                inputFormat.prop('disabled', false).focus().select();
            } else {
                inputFormat.prop('disabled', true).val('0');
                inputRaw.val('0');
            }
            updateCounterAktif();
        });

        $(document).on('input', '.input-harga-format', function() {
            let valFormatted = formatRupiah($(this).val());
            $(this).val(valFormatted);

            let kode = $(this).data('kode');
            let valRaw = valFormatted.replace(/\./g, '');
            $(`input.input-harga-raw[data-kode="${kode}"]`).val(valRaw === '' ? '0' : valRaw);
        });
    });

    $('#form-harga-default-obat').on('submit', function(e) {
        e.preventDefault();

        let btn = $('#btn-simpan-default');
        let originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');

        let payload = $(this).find('input[name="_token"], input[name="akses"], input[name="code"]').serialize();
        if (tableDefault) {
            let tableInputs = tableDefault.$('input').serialize();
            if (tableInputs) {
                payload += '&' + tableInputs;
            }
        }

        $.ajax({
            url: "{{ route('master_data_farmasi_harga_obat_default_save') }}",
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
