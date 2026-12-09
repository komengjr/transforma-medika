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

    .badge-expiring {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-expired {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-inactive {
        background-color: rgba(148, 163, 184, 0.18) !important;
        color: #94a3b8 !important;
        border: 1px solid rgba(148, 163, 184, 0.35);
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
    $sampleCollection = collect($samples ?? []);
    $instCollection   = collect($instruments ?? []);
    $cntAll      = $sampleCollection->count();
    $cntActive   = $sampleCollection->where('qc_sample_status', 'active')->count();
    $cntExpiring = $sampleCollection->where('qc_sample_status', 'expiring_soon')->count();
    $cntExpired  = $sampleCollection->whereIn('qc_sample_status', ['expired', 'inactive'])->count();
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-vials position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-vials fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-flask-vial me-1"></i> CONTROL SAMPLES
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }} &bull; Lab: {{ $selectedLabCode ?: 'SEMUA' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Manajemen Control Samples <span class="fw-normal" style="color: #cbd5e1;">&amp; Lot Kontrol Lab</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pilih laboratorium, pantau alat/instrumen yang aktif, lalu input Control Sample dengan preset parameter otomatis.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                            onclick="openTambahSampleModal('{{ $selectedLabCode }}')">
                            <i class="fas fa-plus-circle me-1"></i> Input Control Sample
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

<!-- 2. KPI RINGKASAN CONTROL SAMPLES -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-boxes-stacked text-primary me-1"></i> Total Lot Kontrol
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ $cntAll }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Terdaftar pada filter aktif</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> Lot Aktif (Active)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $cntActive }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Siap digunakan QC harian</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-clock text-warning me-1"></i> Segera Kadaluwarsa
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ $cntExpiring }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Dalam &le; 14 hari ke depan</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-ban text-danger me-1"></i> Expired / Non-Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $cntExpired }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Perlu penggantian lot baru</div>
        </div>
    </div>
</div>

<!-- 3. LANGKAH 1 & 2: PILIH DATA LABORATORIUM & DATA ALAT INSTRUMEN -->
<div class="ent-card mb-3">
    <div class="card-header py-2 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="fw-bold small text-uppercase text-primary">
            <i class="fas fa-hospital me-1"></i> 1. Data Laboratorium &amp; Daftar Alat Instrumen
        </div>
        <span class="font-mono-code small text-muted" id="labInstrumentSummaryText"></span>
    </div>
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('menu_qc_control_sampels', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end mb-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Laboratorium</label>
                <select name="lab_code" id="filterLabSelect" class="form-select">
                    @forelse($labs as $lab)
                        <option value="{{ $lab->qc_lab_code }}" {{ $selectedLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                            {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                        </option>
                    @empty
                        <option value="">-- Tidak ada lab --</option>
                    @endforelse
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Level Kontrol</label>
                <select name="level_filter" class="form-select">
                    <option value="">-- Semua Level --</option>
                    <option value="Level 1" {{ $levelFilter == 'Level 1' ? 'selected' : '' }}>Level 1</option>
                    <option value="Level 2" {{ $levelFilter == 'Level 2' ? 'selected' : '' }}>Level 2</option>
                    <option value="Level 3" {{ $levelFilter == 'Level 3' ? 'selected' : '' }}>Level 3</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Sampel</label>
                <select name="status_filter" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="active" {{ $statusFilter == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expiring_soon" {{ $statusFilter == 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                    <option value="expired" {{ $statusFilter == 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="inactive" {{ $statusFilter == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
        </form>

        <!-- Panel Data Alat Instrumen pada Laboratorium Terpilih -->
        <div class="border rounded-3 p-3" style="border-color: var(--ent-grid-border) !important;">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <div class="fw-bold small">
                    <i class="fas fa-microscope text-info me-1"></i> Alat Instrumen pada Laboratorium Terpilih
                </div>
                <small class="text-muted">Klik <strong>Input Control</strong> pada alat untuk membuka form &amp; memuat preset parameternya.</small>
            </div>
            <div id="labInstrumentsContainer" class="row g-2"></div>
        </div>
    </div>
</div>

<!-- 4. TABEL DAFTAR CONTROL SAMPLES -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Control Samples Per Laboratorium</h6>
        </div>
        <span class="ent-badge badge-active">{{ $cntAll }} LOT</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableControlSamples" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Lot Sampel</th>
                        <th>Laboratorium &amp; Alat</th>
                        <th>Parameter &amp; Level</th>
                        <th class="text-center">Mean / SD / Rentang</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Kadaluwarsa &amp; Status</th>
                        <th class="text-center" style="width: 95px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sampleCollection as $idx => $s)
                        @php
                            if ($s->qc_sample_status === 'active') {
                                $sBadge = 'badge-active';
                                $sLabel = 'Active';
                            } elseif ($s->qc_sample_status === 'expiring_soon') {
                                $sBadge = 'badge-expiring';
                                $sLabel = 'Expiring Soon';
                            } elseif ($s->qc_sample_status === 'expired') {
                                $sBadge = 'badge-expired';
                                $sLabel = 'Expired';
                            } else {
                                $sBadge = 'badge-inactive';
                                $sLabel = 'Inactive';
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $s->qc_lot_number }}</div>
                                <small class="text-muted">{{ $s->qc_sample_name }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $s->qc_lab_name ?? $s->qc_lab_code }}</div>
                                <small class="text-muted font-mono-code">{{ $s->qc_instrument_name ?: '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $s->qc_parameter_name }}</div>
                                <small class="text-muted font-mono-code">{{ $s->qc_parameter_code }} &bull; {{ $s->qc_level }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <div>Mean: <strong>{{ (float) $s->qc_target_mean }}</strong> {{ $s->qc_unit }}</div>
                                <small class="text-muted">
                                    Range: {{ (float) $s->qc_min_limit }} - {{ (float) $s->qc_max_limit }}
                                    @if(!is_null($s->qc_sd_value))
                                        &bull; SD: {{ (float) $s->qc_sd_value }}
                                    @endif
                                </small>
                            </td>
                            <td class="text-center font-mono-code">
                                <span class="fw-bold {{ (int) $s->qc_stock_qty <= (int) ($s->qc_min_stock_alert ?? 2) ? 'text-danger' : 'text-success' }}">
                                    {{ $s->qc_stock_qty }}
                                </span>
                                <small class="text-muted d-block">{{ $s->qc_stock_unit }}</small>
                            </td>
                            <td class="text-center">
                                <div class="font-mono-code small fw-semibold">{{ $s->qc_expired_at }}</div>
                                <span class="ent-badge {{ $sBadge }} mt-1">{{ $sLabel }}</span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2"
                                    onclick='editControlSample(@json($s))'>
                                    <i class="fas fa-pen me-1"></i> Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Belum ada lot</td>
                            <td class="text-muted small">-</td>
                            <td class="text-muted small">Belum ada data Control Sample untuk filter yang dipilih.</td>
                            <td class="text-center text-muted small">-</td>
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

<!-- MODAL TAMBAH CONTROL SAMPLE (LAB -> ALAT -> PRESET PARAMETER OTOMATIS) -->
<div class="modal fade" id="modalTambahControlSample" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-vial me-2 text-info"></i>Input Control Sample Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formTambahSample">
                @csrf
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <!-- Step A: Pilih Laboratorium -->
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">1. Laboratorium <span class="text-danger">*</span></label>
                            <select name="qc_lab_code" id="csLabSelect" class="form-select" required>
                                @foreach($labs as $lab)
                                    <option value="{{ $lab->qc_lab_code }}" {{ $selectedLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                                        {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Step B: Pilih Alat Instrumen milik Lab -->
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">2. Alat / Analyzer Lab <span class="text-danger">*</span></label>
                            <select id="csInstrumentSelect" class="form-select"></select>
                            <input type="hidden" name="qc_instrument_name" id="csInstrumentName">
                        </div>

                        <!-- Step C: Pilih Seting Parameter Alat (Otomatis Mengisi Setingan) -->
                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">3. Seting Parameter Alat (Otomatis Terisi)</label>
                            <select id="csPresetParamSelect" class="form-select">
                                <option value="">-- Pilih preset parameter alat (atau isi manual di bawah) --</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Nama Control Sample <span class="text-danger">*</span></label>
                            <input type="text" name="qc_sample_name" id="csSampleName" class="form-control" placeholder="Contoh: Assayed Chemistry Control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Nomor Lot <span class="text-danger">*</span></label>
                            <input type="text" name="qc_lot_number" class="form-control font-mono-code" placeholder="LOT-2026-01" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Tanggal Kadaluwarsa <span class="text-danger">*</span></label>
                            <input type="date" name="qc_expired_at" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Kode Parameter <span class="text-danger">*</span></label>
                            <input type="text" name="qc_parameter_code" id="csParamCode" class="form-control font-mono-code" placeholder="GLC-01" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label small fw-bold mb-1">Nama Parameter <span class="text-danger">*</span></label>
                            <input type="text" name="qc_parameter_name" id="csParamName" class="form-control" placeholder="Glukosa Darah Puasa" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Level <span class="text-danger">*</span></label>
                            <select name="qc_level" id="csLevel" class="form-select" required>
                                <option value="Level 1">Level 1</option>
                                <option value="Level 2">Level 2</option>
                                <option value="Level 3">Level 3</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Satuan</label>
                            <input type="text" name="qc_unit" id="csUnit" class="form-control font-mono-code" placeholder="mg/dL">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Target Mean <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="qc_target_mean" id="csTargetMean" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Nilai SD</label>
                            <input type="number" step="0.0001" name="qc_sd_value" id="csSdValue" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Batas Min <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="qc_min_limit" id="csMinLimit" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Batas Max <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="qc_max_limit" id="csMaxLimit" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Jumlah Stok <span class="text-danger">*</span></label>
                            <input type="number" name="qc_stock_qty" class="form-control font-mono-code" value="10" min="0" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Satuan Stok <span class="text-danger">*</span></label>
                            <select name="qc_stock_unit" id="csStockUnit" class="form-select" required>
                                <option value="Vial">Vial</option>
                                <option value="Bottle">Bottle</option>
                                <option value="Pack">Pack</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Suhu Penyimpanan</label>
                            <input type="text" name="qc_storage_temp" id="csStorageTemp" class="form-control" placeholder="2°C - 8°C">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Catatan</label>
                            <textarea name="qc_notes" rows="2" class="form-control" placeholder="Catatan rekonstitusi atau lot kontrol..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Control Sample
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT CONTROL SAMPLE -->
<div class="modal fade" id="modalEditControlSample" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-pen-to-square me-2 text-info"></i>Edit Control Sample (<span id="editSampleLotLabel" class="font-mono-code"></span>)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formEditSample">
                @csrf
                <input type="hidden" id="editSampleId">
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Nama Control Sample <span class="text-danger">*</span></label>
                            <input type="text" name="qc_sample_name" id="editSampleName" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Nomor Lot <span class="text-danger">*</span></label>
                            <input type="text" name="qc_lot_number" id="editLotNumber" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Level <span class="text-danger">*</span></label>
                            <select name="qc_level" id="editLevel" class="form-select" required>
                                <option value="Level 1">Level 1</option>
                                <option value="Level 2">Level 2</option>
                                <option value="Level 3">Level 3</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Target Mean <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="qc_target_mean" id="editTargetMean" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Nilai SD</label>
                            <input type="number" step="0.0001" name="qc_sd_value" id="editSdValue" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Batas Min <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="qc_min_limit" id="editMinLimit" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Batas Max <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="qc_max_limit" id="editMaxLimit" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="qc_stock_qty" id="editStockQty" class="form-control font-mono-code" min="0" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Satuan Stok <span class="text-danger">*</span></label>
                            <select name="qc_stock_unit" id="editStockUnit" class="form-select" required>
                                <option value="Vial">Vial</option>
                                <option value="Bottle">Bottle</option>
                                <option value="Pack">Pack</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Kadaluwarsa <span class="text-danger">*</span></label>
                            <input type="date" name="qc_expired_at" id="editExpiredAt" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Status</label>
                            <select name="qc_sample_status" id="editSampleStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Satuan Hasil</label>
                            <input type="text" name="qc_unit" id="editUnit" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Alat / Analyzer</label>
                            <input type="text" name="qc_instrument_name" id="editInstrumentName" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Catatan</label>
                            <textarea name="qc_notes" id="editNotes" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Update Control Sample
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
    const QC_INSTRUMENTS = @json($instCollection->values());

    function getInstrumentsByLab(labCode) {
        const cleanLab = String(labCode || '').trim().toUpperCase();
        return QC_INSTRUMENTS.filter(i => String(i.qc_lab_code || '').trim().toUpperCase() === cleanLab);
    }

    function renderLabInstrumentsPanel(labCode) {
        const list = getInstrumentsByLab(labCode);
        const container = $('#labInstrumentsContainer').empty();
        $('#labInstrumentSummaryText').text(`${list.length} Alat Aktif`);

        if (list.length === 0) {
            container.append('<div class="col-12 text-muted small">Belum ada data alat instrumen aktif pada laboratorium ini.</div>');
            return;
        }

        list.forEach(function(inst) {
            const paramCount = (inst.parameters || []).length;
            const col = $('<div class="col-md-6 col-xl-4"></div>');
            const card = $(`
                <div class="border rounded-3 p-2 h-100 d-flex flex-column justify-content-between" style="border-color: var(--ent-grid-border) !important;">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="font-mono-code fw-bold text-primary small">${inst.instrument_code}</span>
                                <div class="fw-bold small">${inst.instrument_name}</div>
                            </div>
                            <span class="ent-badge badge-active">${paramCount} Preset</span>
                        </div>
                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                            Shift: <span class="font-mono-code">${inst.default_shift || 'Pagi'}</span> &bull; ${inst.instrument_brand || '-'}
                        </div>
                    </div>
                    <div class="mt-2 pt-2 border-top text-end" style="border-color: var(--ent-grid-border) !important;">
                        <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2">
                            <i class="fas fa-plus-circle me-1"></i> Input Control
                        </button>
                    </div>
                </div>
            `);

            card.find('button').on('click', function() {
                openTambahSampleModal(inst.qc_lab_code, inst.id_qc_instrument);
            });

            col.append(card);
            container.append(col);
        });
    }

    function populateModalInstruments(labCode, selectedInstId = null) {
        const list = getInstrumentsByLab(labCode);
        const sel = $('#csInstrumentSelect').empty();

        if (list.length === 0) {
            sel.append('<option value="">-- Tidak ada alat terdaftar di lab ini --</option>');
            $('#csInstrumentName').val('');
            populateModalPresets(null);
            return;
        }

        list.forEach(function(inst) {
            const opt = $('<option></option>')
                .val(inst.id_qc_instrument)
                .text(`${inst.instrument_name} (${inst.instrument_code})`)
                .data('inst', inst);
            sel.append(opt);
        });

        const targetId = selectedInstId || list[0].id_qc_instrument;
        sel.val(targetId);
        const activeInst = list.find(i => String(i.id_qc_instrument) === String(targetId)) || list[0];
        $('#csInstrumentName').val(activeInst.instrument_name || '');
        populateModalPresets(activeInst);
    }

    function populateModalPresets(inst) {
        const pSel = $('#csPresetParamSelect').empty()
            .append('<option value="">-- Pilih seting parameter alat (otomatis terisi) --</option>');

        if (!inst) return;

        const presets = inst.parameters || [];
        if (presets.length > 0) {
            presets.forEach(function(p) {
                const opt = $('<option></option>')
                    .val(p.id_qc_inst_param)
                    .text(`${p.qc_parameter_code} - ${p.qc_parameter_name} (${p.qc_level})`)
                    .data('preset', p);
                pSel.append(opt);
            });
        } else if (inst.supported_parameters) {
            String(inst.supported_parameters).split(',').map(s => s.trim()).filter(Boolean).forEach(function(code) {
                const opt = $('<option></option>')
                    .val(code)
                    .text(`${code} (Kode Parameter Alat)`)
                    .data('preset', { qc_parameter_code: code, qc_parameter_name: code, qc_level: 'Level 1' });
                pSel.append(opt);
            });
        }
    }

    function applyPresetToForm(p) {
        if (!p) return;
        $('#csParamCode').val(p.qc_parameter_code || '');
        $('#csParamName').val(p.qc_parameter_name || '');
        if (!$('#csSampleName').val() && p.qc_parameter_name) {
            $('#csSampleName').val(`Control ${p.qc_parameter_name}`);
        }
        $('#csLevel').val(p.qc_level || 'Level 1');
        $('#csUnit').val(p.qc_unit || '');
        $('#csTargetMean').val(p.qc_target_mean ?? '');
        $('#csSdValue').val(p.qc_sd_value ?? '');
        $('#csMinLimit').val(p.qc_min_limit ?? '');
        $('#csMaxLimit').val(p.qc_max_limit ?? '');
        $('#csStockUnit').val(p.qc_stock_unit || 'Vial');
        $('#csStorageTemp').val(p.qc_storage_temp || '2°C - 8°C');
    }

    function openTambahSampleModal(labCode = null, instId = null) {
        $('#formTambahSample')[0].reset();
        const targetLab = labCode || $('#filterLabSelect').val() || $('#csLabSelect').val();
        $('#csLabSelect').val(targetLab);
        populateModalInstruments(targetLab, instId);

        const modal = new bootstrap.Modal(document.getElementById('modalTambahControlSample'));
        modal.show();
    }

    $(document).ready(function() {
        new DataTable('#tableControlSamples', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari lot / parameter / alat...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
            }
        });

        const initialLab = $('#filterLabSelect').val() || '';
        renderLabInstrumentsPanel(initialLab);

        $('#filterLabSelect').on('change', function() {
            renderLabInstrumentsPanel($(this).val());
        });

        $('#csLabSelect').on('change', function() {
            populateModalInstruments($(this).val());
        });

        $('#csInstrumentSelect').on('change', function() {
            const inst = $(this).find(':selected').data('inst');
            $('#csInstrumentName').val(inst ? inst.instrument_name : '');
            populateModalPresets(inst || null);
        });

        $('#csPresetParamSelect').on('change', function() {
            const preset = $(this).find(':selected').data('preset');
            applyPresetToForm(preset);
        });

        $('#formTambahSample').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('menu_qc_control_sample_store', ['akses' => $akses, 'id' => $code]) }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.message || 'Periksa kembali data inputan.'
                    });
                }
            });
        });

        $('#formEditSample').on('submit', function(e) {
            e.preventDefault();
            const sampleId = $('#editSampleId').val();
            const updateUrl = "{{ url($akses . '/' . $code . '/menu-qc-lab/control-sampels') }}/" + sampleId + "/update";

            $.ajax({
                url: updateUrl,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Diperbarui!',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.message || 'Gagal memperbarui data.'
                    });
                }
            });
        });
    });

    function editControlSample(data) {
        $('#editSampleId').val(data.id_qc_control_sample);
        $('#editSampleLotLabel').text(data.qc_lot_number || '');
        $('#editSampleName').val(data.qc_sample_name || '');
        $('#editLotNumber').val(data.qc_lot_number || '');
        $('#editLevel').val(data.qc_level || 'Level 1');
        $('#editTargetMean').val(data.qc_target_mean ?? '');
        $('#editSdValue').val(data.qc_sd_value ?? '');
        $('#editMinLimit').val(data.qc_min_limit ?? '');
        $('#editMaxLimit').val(data.qc_max_limit ?? '');
        $('#editStockQty').val(data.qc_stock_qty ?? 0);
        $('#editStockUnit').val(data.qc_stock_unit || 'Vial');
        $('#editExpiredAt').val(data.qc_expired_at || '');
        $('#editSampleStatus').val(data.qc_sample_status === 'inactive' ? 'inactive' : 'active');
        $('#editUnit').val(data.qc_unit || '');
        $('#editInstrumentName').val(data.qc_instrument_name || '');
        $('#editNotes').val(data.qc_notes || '');

        const modal = new bootstrap.Modal(document.getElementById('modalEditControlSample'));
        modal.show();
    }
</script>
@endsection
