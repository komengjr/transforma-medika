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

    .kpi-tile {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 13px 16px;
        height: 100%;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.08);
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.8rem;
    }

    .ent-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover:not(:disabled) {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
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

    .badge-active {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-inactive {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-count {
        background-color: rgba(79, 70, 229, 0.14) !important;
        color: #4f46e5 !important;
        border: 1px solid rgba(79, 70, 229, 0.35);
    }

    [data-bs-theme="dark"] .badge-count,
    .dark .badge-count {
        color: #a5b4fc !important;
    }

    .form-control,
    .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        font-size: 0.82rem !important;
        min-height: 38px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 11px 10px;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 18px !important;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 10px 10px;
        vertical-align: middle;
        font-size: 0.8rem;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 18px !important;
        white-space: nowrap;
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
@php
    $labsCollection    = collect($labs ?? []);
    $regionsCollection = collect($regionOptions ?? []);

    $cntTotalLabs   = $labsCollection->count();
    $cntActiveLabs  = $labsCollection->where('qc_lab_status', 1)->count();
    $cntInactiveLab = $labsCollection->where('qc_lab_status', 0)->count();
    $cntAllInst     = (int) $labsCollection->sum('active_instrument_count');
    $defaultLabCode = $labsCollection->first()->qc_lab_code ?? '';
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-hospital position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-hospital fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-building me-1"></i> MASTER DATA LABORATORIUM QC
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master Data Laboratorium &amp; Cabang QC
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pengelolaan identitas laboratorium, wilayah/cabang, penanggung jawab (PIC), kontak, serta status operasional unit QC.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalTambahLab">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Laboratorium
                        </button>
                        <button type="button" class="btn btn-info btn-sm ent-btn text-dark px-3 py-2"
                            onclick="openAddInstrumentForLab('{{ $defaultLabCode }}')">
                            <i class="fas fa-microscope me-1"></i> Tambah Alat Instrumen
                        </button>
                        <a href="{{ url('dashboard/home') }}" class="btn btn-light btn-sm ent-btn px-3 py-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI RINGKASAN LABORATORIUM -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-building text-primary me-1"></i> Total Laboratorium
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ $cntTotalLabs }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Unit terdaftar pada sistem</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> Lab Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $cntActiveLabs }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Operasional QC berjalan</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-ban text-danger me-1"></i> Lab Non-Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $cntInactiveLab }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Tidak aktif / ditutup</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-microscope text-info me-1"></i> Total Alat Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-info">{{ $cntAllInst }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Terhubung pada lab terpilih</div>
        </div>
    </div>
</div>

<!-- 3. FILTER DATA LABORATORIUM -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('master_qc_data_laboratorium', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Wilayah / Cabang</label>
                <select name="region_filter" class="form-select">
                    <option value="">-- Semua Wilayah --</option>
                    @foreach($regionsCollection as $reg)
                        <option value="{{ $reg }}" {{ strtolower((string) ($regionFilter ?? '')) === strtolower((string) $reg) ? 'selected' : '' }}>
                            {{ $reg }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Laboratorium</label>
                <select name="status_filter" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="1" {{ (string) ($statusFilter ?? '') === '1' ? 'selected' : '' }}>Aktif (1)</option>
                    <option value="0" {{ (string) ($statusFilter ?? '') === '0' ? 'selected' : '' }}>Non-Aktif (0)</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. TABEL MASTER DATA LABORATORIUM -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Laboratorium QC</h6>
        </div>
        <span class="ent-badge badge-active">{{ $cntTotalLabs }} LAB</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableDataLab" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Nama Laboratorium</th>
                        <th>Wilayah &amp; Alamat</th>
                        <th>PIC &amp; Kontak</th>
                        <th class="text-center">Alat / User Aktif</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 145px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($labsCollection as $idx => $lab)
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $lab->qc_lab_code }}</div>
                                <div class="fw-bold">{{ $lab->qc_lab_name }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $lab->qc_lab_region ?: '-' }}</div>
                                <small class="text-muted">{{ $lab->qc_lab_address ?: '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $lab->qc_lab_pic ?: '-' }}</div>
                                <small class="text-muted font-mono-code">{{ $lab->qc_lab_phone ?: '-' }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <span class="ent-badge badge-count">{{ $lab->active_instrument_count }} ALAT</span>
                                <span class="ent-badge badge-count mt-1">{{ $lab->active_user_count }} USER</span>
                                @if(!empty($lab->instrument_names))
                                    <div class="text-muted mt-1" style="font-size: 0.7rem; white-space: normal;">{{ $lab->instrument_names }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if((int) $lab->qc_lab_status === 1)
                                    <span class="ent-badge badge-active">Aktif</span>
                                @else
                                    <span class="ent-badge badge-inactive">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-info ent-btn py-1 px-2"
                                        title="Tambah Alat Instrumen ke Lab Ini"
                                        onclick="openAddInstrumentForLab('{{ $lab->qc_lab_code }}')">
                                        <i class="fas fa-microscope"></i> + Alat
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2.5"
                                        onclick='openEditLabModal(@json($lab))'>
                                        <i class="fas fa-pen me-1"></i> Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Kosong</td>
                            <td class="text-muted small">Belum ada data laboratorium pada filter yang dipilih.</td>
                            <td class="text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH LABORATORIUM -->
<div class="modal fade" id="modalTambahLab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-plus-circle me-2 text-info"></i>Tambah Laboratorium QC Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formTambahLab">
                @csrf
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kode Lab <span class="text-danger">*</span></label>
                            <input type="text" name="qc_lab_code" class="form-control font-mono-code" placeholder="LAB03" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold mb-1">Nama Laboratorium <span class="text-danger">*</span></label>
                            <input type="text" name="qc_lab_name" class="form-control" placeholder="Laboratorium Cabang Singkawang" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Wilayah / Cabang</label>
                            <input type="text" name="qc_lab_region" class="form-control" placeholder="Pontianak / Kubu Raya">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Penanggung Jawab (PIC)</label>
                            <input type="text" name="qc_lab_pic" class="form-control" placeholder="dr. Nama PIC, Sp.PK">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">No. Telepon / Kontak</label>
                            <input type="text" name="qc_lab_phone" class="form-control font-mono-code" placeholder="0561-xxxxxx">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold mb-1">Alamat Lengkap</label>
                            <input type="text" name="qc_lab_address" class="form-control" placeholder="Jl. ...">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Status Operasional <span class="text-danger">*</span></label>
                            <select name="qc_lab_status" class="form-select" required>
                                <option value="1">Aktif (1)</option>
                                <option value="0">Non-Aktif (0)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Laboratorium
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT LABORATORIUM -->
<div class="modal fade" id="modalEditLab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-pen-to-square me-2 text-info"></i>Edit Laboratorium (<span id="editLabCodeLabel" class="font-mono-code"></span>)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formEditLab">
                @csrf
                <input type="hidden" id="editLabId">
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold mb-1">Nama Laboratorium <span class="text-danger">*</span></label>
                            <input type="text" name="qc_lab_name" id="editLabName" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Wilayah / Cabang</label>
                            <input type="text" name="qc_lab_region" id="editLabRegion" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Penanggung Jawab (PIC)</label>
                            <input type="text" name="qc_lab_pic" id="editLabPic" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">No. Telepon / Kontak</label>
                            <input type="text" name="qc_lab_phone" id="editLabPhone" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold mb-1">Alamat Lengkap</label>
                            <input type="text" name="qc_lab_address" id="editLabAddress" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Status Operasional <span class="text-danger">*</span></label>
                            <select name="qc_lab_status" id="editLabStatus" class="form-select" required>
                                <option value="1">Aktif (1)</option>
                                <option value="0">Non-Aktif (0)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Update Laboratorium
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH ALAT INSTRUMEN -->
<div class="modal fade" id="modalTambahInstrumentLab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-microscope me-2 text-info"></i>Tambah Alat Instrumen QC
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formTambahInstrumentLab">
                @csrf
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kode Instrumen <span class="text-danger">*</span></label>
                            <input type="text" name="instrument_code" class="form-control font-mono-code" placeholder="INST-LAB01-04" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Laboratorium <span class="text-danger">*</span></label>
                            <select name="qc_lab_code" id="instLabCodeSelect" class="form-select" required>
                                @foreach($labsCollection as $lab)
                                    <option value="{{ $lab->qc_lab_code }}">
                                        {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Nama Alat / Analyzer <span class="text-danger">*</span></label>
                            <input type="text" name="instrument_name" class="form-control" placeholder="Cobas c501" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Merek</label>
                            <input type="text" name="instrument_brand" class="form-control" placeholder="Roche Diagnostics">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Model / Tipe</label>
                            <input type="text" name="instrument_model" class="form-control" placeholder="c501 Chemistry">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Serial Number</label>
                            <input type="text" name="serial_number" class="form-control font-mono-code" placeholder="SN-XXXX">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Shift Default Worklist <span class="text-danger">*</span></label>
                            <select name="default_shift" class="form-select" required>
                                <option value="Pagi">Pagi</option>
                                <option value="Siang">Siang</option>
                                <option value="Malam">Malam</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Jam Jatuh Tempo Default</label>
                            <input type="time" name="default_due_time" class="form-control font-mono-code" value="08:00">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Status Instrumen <span class="text-danger">*</span></label>
                            <select name="instrument_status" class="form-select" required>
                                <option value="1">Active (1)</option>
                                <option value="0">Inactive / Maintenance (0)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Parameter yang Dilayani</label>
                            <input type="text" name="supported_parameters" class="form-control" placeholder="GLC-01, CHOL-01, UREA-01">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Catatan</label>
                            <textarea name="qc_notes" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Alat Instrumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        new DataTable('#tableDataLab', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode / nama lab / wilayah / PIC...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ laboratorium"
            }
        });

        $('#formTambahLab').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('qc_data_laboratorium_store', ['akses' => $akses, 'id' => $code]) }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Periksa kembali inputan.' });
                }
            });
        });

        $('#formEditLab').on('submit', function(e) {
            e.preventDefault();
            const labId = $('#editLabId').val();
            const urlUpdate = "{{ url($akses . '/' . $code . '/master-qc-lab/data-laboratorium') }}/" + labId + "/update";

            $.ajax({
                url: urlUpdate,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Diperbarui!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal memperbarui laboratorium.' });
                }
            });
        });

        $('#formTambahInstrumentLab').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('qc_instrument_store', ['akses' => $akses, 'id' => $code]) }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Periksa kembali inputan alat.' });
                }
            });
        });
    });

    function openEditLabModal(data) {
        $('#editLabId').val(data.id_qc_lab);
        $('#editLabCodeLabel').text(data.qc_lab_code || '');
        $('#editLabName').val(data.qc_lab_name || '');
        $('#editLabRegion').val(data.qc_lab_region || '');
        $('#editLabPic').val(data.qc_lab_pic || '');
        $('#editLabPhone').val(data.qc_lab_phone || '');
        $('#editLabAddress').val(data.qc_lab_address || '');
        $('#editLabStatus').val(String(data.qc_lab_status ?? 1));

        const modal = new bootstrap.Modal(document.getElementById('modalEditLab'));
        modal.show();
    }

    function openAddInstrumentForLab(labCode) {
        $('#formTambahInstrumentLab')[0].reset();
        if (labCode) {
            $('#instLabCodeSelect').val(labCode);
        }
        const modal = new bootstrap.Modal(document.getElementById('modalTambahInstrumentLab'));
        modal.show();
    }
</script>
@endsection
