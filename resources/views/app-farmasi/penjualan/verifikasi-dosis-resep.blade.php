@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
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

    .ent-card-dropdown-safe,
    .ent-card-dropdown-safe .card-body {
        overflow: visible !important;
    }

    .ent-card>.card-header {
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

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover {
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
        transition: all 0.2s ease;
    }

    textarea.ent-input {
        height: auto !important;
        min-height: 84px;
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
    }

    .racikan-komposisi-box {
        background: rgba(14, 165, 233, 0.07);
        border-left: 3px solid #0284c7;
        border-radius: 8px;
        padding: 6px 10px;
        margin-top: 6px;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }
</style>
@endsection

@section('content')
<!-- HEADER HERO BANNER ENTERPRISE -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <img src="{{ asset('img/poli.png') }}" alt="Logo" class="img-fluid" width="38" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-shield-alt me-1"></i> CLINICAL REVIEW
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">{{ Env('APP_LABEL') }} Management System</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Verifikasi <span class="fw-normal" style="color: #cbd5e1;">Dosis Resep &amp; Racikan</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-notes-medical me-2 text-info"></i> Telaah Apoteker
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PENCARIAN DATA RESEP DARI DATABASE -->
<div class="ent-card ent-card-dropdown-safe mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-search text-primary"></i>
            <h6 class="fw-bold mb-0">Cari Data Resep</h6>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-primary font-mono-code">
            Order Aktif: {{ $selectedCode ?? '-' }}
        </span>
    </div>

    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ url()->current() }}" id="formCariResep" class="row g-2 align-items-center">
            <div class="col-12 col-md-9">
                <div class="form-floating-custom">
                    <label for="selectNoResep">Pilih Nomor Resep / Order</label>
                    <select name="no_resep" id="selectNoResep" class="form-select ent-input js-choice-resep">
                        <option value="">Pilih Nomor Resep / Order</option>
                        @foreach ($daftarResep ?? [] as $rowResep)
                        <option value="{{ $rowResep->farm_order_data_code }}"
                            {{ ($selectedCode ?? '') == $rowResep->farm_order_data_code ? 'selected' : '' }}>
                            {{ $rowResep->farm_order_data_code }} ({{ $rowResep->farm_order_data_type ?? 'RESEP' }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <button type="submit" class="btn ent-btn ent-btn-success w-100 d-flex align-items-center justify-content-center gap-2"
                    style="height: 44px;" id="btnCariResep">
                    <i class="fas fa-search"></i>
                    <span>Cari Resep</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- INFORMASI RESEP -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
        <i class="fas fa-file-medical text-primary"></i>
        <h6 class="fw-bold mb-0">Informasi Resep</h6>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="infoNoResep">Nomor Resep</label>
                    <input type="text" id="infoNoResep" class="form-control ent-input font-mono-code"
                        value="{{ $resepInfo->farm_order_data_code ?? ($selectedCode ?? '-') }}" readonly>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="infoNamaPasien">Nama Pasien</label>
                    <input type="text" id="infoNamaPasien" class="form-control ent-input"
                        value="{{ $pasienInfo->farm_order_data_pasien_name ?? ($resepInfo->farm_order_data_pasien ?? 'Pasien Umum') }}" readonly>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="infoNamaDokter">Nama Dokter</label>
                    <input type="text" id="infoNamaDokter" class="form-control ent-input"
                        value="{{ $pasienInfo->farm_order_data_dokter ?? ($resepInfo->farm_order_data_dokter ?? '-') }}" readonly>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="infoTglResep">Tanggal Resep</label>
                    <input type="text" id="infoTglResep" class="form-control ent-input font-mono-code"
                        value="{{ $resepInfo->farm_order_data_date ?? ($resepInfo->created_at ?? date('Y-m-d')) }}" readonly>
                </div>
            </div>

            <div class="col-12 col-md-8">
                <div class="form-floating-custom">
                    <label for="infoCatatanResep">Catatan Resep</label>
                    <input type="text" id="infoCatatanResep" class="form-control ent-input"
                        value="{{ $resepInfo->farm_order_data_keterangan ?? ($resepInfo->keterangan ?? 'Tidak ada catatan khusus') }}" readonly>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- VERIFIKASI DOSIS OBAT & RACIKAN -->
<form id="formVerifikasiDosis" method="POST">
    @csrf
    <input type="hidden" name="order_code" value="{{ $selectedCode ?? '' }}">

    <div class="ent-card mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-pills text-primary"></i>
                <h6 class="fw-bold mb-0">Pemeriksaan Obat, Racikan &amp; Dosis</h6>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary font-mono-code">
                {{ count($itemsResep ?? []) }} Item Resep
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle text-center" id="tabelVerifikasi">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th class="text-start">Nama Obat / Racikan &amp; Komposisi</th>
                            <th style="width: 150px;">Dosis Diberikan</th>
                            <th style="width: 140px;">Dosis Dianjurkan</th>
                            <th style="width: 140px;">Hasil Verifikasi</th>
                            <th class="text-start">Catatan Apoteker</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($itemsResep ?? [] as $index => $item)
                        @php
                        $isRacikan = strtoupper((string) ($item->tipe_item ?? 'NON_RACIK')) === 'RACIKAN';
                        $bahanList = isset($racikanDetails)
                        ? $racikanDetails->get($item->farm_order_data_list_code, collect())
                        : collect();

                        $dosisAnjuran = $item->farm_order_data_list_aturan ?? '3x1';
                        $dosisBerikan = $item->farm_order_data_list_dosis
                        ?? ($item->farm_order_data_list_aturan ?? $dosisAnjuran);
                        $isSesuai = trim(strtolower((string) $dosisBerikan)) === trim(strtolower((string) $dosisAnjuran));
                        @endphp
                        <tr>
                            <td class="font-mono-code fw-bold">{{ $index + 1 }}</td>
                            <td class="text-start">
                                <div class="fw-bold">
                                    {{ $item->nama_item_tampil ?? ($item->farm_data_obat_name ?? $item->farm_data_obat_code) }}
                                    @if ($isRacikan)
                                    <span class="badge bg-info text-dark ms-1">RACIKAN</span>
                                    @endif
                                </div>
                                <div class="small text-muted font-mono-code" style="font-size: 0.72rem;">
                                    Kode: {{ $item->farm_order_data_list_code ?? ($item->farm_data_obat_code ?? '-') }}
                                    &bull; Qty: {{ $item->farm_order_data_list_qty ?? 1 }}
                                    @if ($isRacikan && (float) ($item->biaya_jasa ?? 0) > 0)
                                    &bull; Jasa Racik: @currency($item->biaya_jasa)
                                    @endif
                                </div>

                                @if ($isRacikan && $bahanList->count() > 0)
                                <div class="racikan-komposisi-box">
                                    <div class="fw-bold text-info mb-1" style="font-size: 0.7rem;">
                                        <i class="fas fa-mortar-pestle me-1"></i> Komposisi Racikan Tersimpan ({{ $bahanList->count() }} Bahan):
                                    </div>
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($bahanList as $b)
                                        <li class="small font-mono-code text-secondary">
                                            &bull; <strong>{{ $b->nama_bahan }}</strong>
                                            ({{ $b->farm_data_obat_code }}) &mdash;
                                            Qty: <strong>{{ $b->qty_total }}</strong>
                                            @if (!empty($b->dosis_bahan))
                                            <span class="text-primary">[Anjuran: {{ $b->dosis_bahan }}]</span>
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                <input type="hidden" name="items[{{ $index }}][list_code]" value="{{ $item->farm_order_data_list_code ?? '' }}">
                                <input type="hidden" name="items[{{ $index }}][obat_code]" value="{{ $item->farm_data_obat_code ?? '' }}">
                                <input type="hidden" name="items[{{ $index }}][tipe_item]" value="{{ $item->tipe_item ?? 'NON_RACIK' }}">
                            </td>
                            <td>
                                <input type="text" name="items[{{ $index }}][dosis_diberikan]"
                                    class="form-control ent-input font-mono-code text-center input-dosis-diberikan"
                                    data-anjuran="{{ $dosisAnjuran }}"
                                    value="{{ $dosisBerikan }}">
                            </td>
                            <td class="font-mono-code fw-semibold text-anjuran">
                                {{ $dosisAnjuran }}
                            </td>
                            <td>
                                @if ($isSesuai)
                                <span class="ent-badge bg-success bg-opacity-15 text-success badge-status-dosis">
                                    <i class="fas fa-check-circle me-1"></i> Aman
                                </span>
                                @else
                                <span class="ent-badge bg-warning bg-opacity-20 text-warning badge-status-dosis">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Perlu Revisi
                                </span>
                                @endif
                            </td>
                            <td>
                                <input type="text" name="items[{{ $index }}][catatan_apoteker]"
                                    class="form-control ent-input"
                                    placeholder="Catatan telaah apoteker...">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data obat atau racikan pada nomor resep ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- KESIMPULAN VERIFIKASI -->
    <div class="ent-card mb-3">
        <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
            <i class="fas fa-clipboard-check text-primary"></i>
            <h6 class="fw-bold mb-0">Kesimpulan Verifikasi</h6>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="row g-3 align-items-start">
                <div class="col-12 col-md-8">
                    <div class="form-floating-custom">
                        <label for="catatanTambahanApoteker">Catatan Tambahan Apoteker</label>
                        <textarea id="catatanTambahanApoteker" name="catatan_kesimpulan"
                            class="form-control ent-input" rows="3"
                            placeholder="Tuliskan catatan telaah resep, komposisi racikan, interaksi obat, atau aturan pakai..."></textarea>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-floating-custom mb-3">
                        <label for="statusVerifikasi">Status Verifikasi</label>
                        <select id="statusVerifikasi" name="status_verifikasi" class="form-select ent-input">
                            <option value="disetujui">Disetujui</option>
                            <option value="perlu-revisi">Perlu Revisi</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2"
                        id="btnSimpanVerifikasi">
                        <i class="fas fa-shield-check"></i>
                        <span>Simpan Verifikasi</span>
                    </button>
                </div>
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
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const resepSelectEl = document.getElementById('selectNoResep');
        if (resepSelectEl && typeof Choices !== 'undefined') {
            new Choices(resepSelectEl, {
                searchEnabled: true,
                shouldSort: false,
                itemSelectText: '',
                noResultsText: 'Nomor resep tidak ditemukan',
                noChoicesText: 'Tidak ada data resep'
            });

            resepSelectEl.addEventListener('showDropdown', function() {
                $(this).closest('.form-floating-custom').addClass('is-open');
            });

            resepSelectEl.addEventListener('hideDropdown', function() {
                $(this).closest('.form-floating-custom').removeClass('is-open');
            });
        }
    });

    $(document).on('input', '.input-dosis-diberikan', function() {
        const diberikan = $(this).val().trim().toLowerCase();
        const anjuran = ($(this).data('anjuran') || '').toString().trim().toLowerCase();
        const badge = $(this).closest('tr').find('.badge-status-dosis');

        if (!diberikan || diberikan !== anjuran) {
            badge
                .removeClass('bg-success bg-opacity-15 text-success')
                .addClass('bg-warning bg-opacity-20 text-warning')
                .html('<i class="fas fa-exclamation-triangle me-1"></i> Perlu Revisi');
        } else {
            badge
                .removeClass('bg-warning bg-opacity-20 text-warning')
                .addClass('bg-success bg-opacity-15 text-success')
                .html('<i class="fas fa-check-circle me-1"></i> Aman');
        }
    });

    $('#formVerifikasiDosis').on('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            icon: 'success',
            title: 'Verifikasi Dosis Siap',
            text: 'Data pemeriksaan dosis resep & racikan telah divalidasi di antarmuka.'
        });
    });
</script>
@endsection
