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

    .badge-shift {
        background-color: rgba(79, 70, 229, 0.14) !important;
        color: #4f46e5 !important;
        border: 1px solid rgba(79, 70, 229, 0.35);
    }

    [data-bs-theme="dark"] .badge-shift,
    .dark .badge-shift {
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
    $labsCollection = collect($labs ?? []);
    $instCollection = collect($instruments ?? []);

    $activeLabCode  = $selectedLabCode ?? '';
    $cntTotal       = $instCollection->count();
    $cntActive      = $instCollection->where('instrument_status', 1)->count();
    $cntInactive    = $instCollection->where('instrument_status', 0)->count();
    $cntTotalParams = (int) $instCollection->sum('parameter_count');
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-microscope position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-microscope fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-sliders me-1"></i> MASTER INSTRUMEN ALAT QC
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master Instrumen &amp; Seting Parameter Pemeriksaan QC
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Atur parameter, mean, SD, batas min/max, satuan &amp; suhu simpan tiap alat agar pembuatan Control Sample langsung terisi otomatis.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalTambahInstrument">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Instrumen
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

<!-- 2. KPI RINGKASAN INSTRUMEN -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-microscope text-primary me-1"></i> Total Instrumen
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ $cntTotal }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Alat terdaftar di sistem</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> Instrumen Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $cntActive }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Siap dipakai Worklist &amp; Control</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-sliders text-info me-1"></i> Preset Parameter Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-info">{{ $cntTotalParams }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Otomatis mengisi Control Sample</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-wrench text-danger me-1"></i> Nonaktif / Maintenance
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $cntInactive }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Sedang perawatan / off</div>
        </div>
    </div>
</div>

<!-- 3. FILTER INSTRUMEN -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('master_qc_instrument_alat', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Filter Laboratorium</label>
                <select name="lab_code" class="form-select">
                    <option value="">-- Semua Laboratorium --</option>
                    @foreach($labsCollection as $lab)
                        <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                            {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Instrumen</label>
                <select name="status_filter" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="1" {{ (string) ($statusFilter ?? '') === '1' ? 'selected' : '' }}>Active (Aktif)</option>
                    <option value="0" {{ (string) ($statusFilter ?? '') === '0' ? 'selected' : '' }}>Inactive / Maintenance</option>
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

<!-- 4. TABEL MASTER INSTRUMEN ALAT -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Instrumen &amp; Seting Parameter Pemeriksaan</h6>
        </div>
        <span class="ent-badge badge-active">{{ $cntTotal }} INSTRUMEN</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableInstruments" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Nama Alat</th>
                        <th>Laboratorium</th>
                        <th class="text-center">Default Worklist</th>
                        <th>Seting Parameter Alat</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 175px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instCollection as $idx => $inst)
                        @php
                            $paramsList = collect($inst->parameters ?? []);
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $inst->instrument_code }}</div>
                                <div class="fw-bold">{{ $inst->instrument_name }}</div>
                                <small class="text-muted">{{ $inst->instrument_brand ?: '-' }} {{ $inst->serial_number ? '• SN: ' . $inst->serial_number : '' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $inst->qc_lab_name ?: $inst->qc_lab_code }}</div>
                                <small class="text-muted font-mono-code">{{ $inst->qc_lab_code }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <span class="ent-badge badge-shift">{{ $inst->default_shift }}</span>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Due: {{ substr((string) $inst->default_due_time, 0, 5) }}</div>
                            </td>
                            <td>
                                @if($paramsList->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($paramsList as $pr)
                                            <span class="badge bg-light text-dark border font-mono-code" style="font-size: 0.7rem;">
                                                {{ $pr->qc_parameter_code }} ({{ $pr->qc_level }})
                                                @if($pr->qc_target_mean !== null)
                                                    &bull; Mean {{ rtrim(rtrim(number_format((float) $pr->qc_target_mean, 4, '.', ''), '0'), '.') }}
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <small class="text-muted">{{ $inst->supported_parameters ?: 'Belum ada seting parameter' }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if((int) $inst->instrument_status === 1)
                                    <span class="ent-badge badge-active">Active</span>
                                @else
                                    <span class="ent-badge badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-info ent-btn py-1 px-2"
                                        onclick='openParamSettingModal(@json($inst))'>
                                        <i class="fas fa-sliders me-1"></i> Parameter
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2"
                                        onclick='openEditInstrumentModal(@json($inst))'>
                                        <i class="fas fa-pen me-1"></i> Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Kosong</td>
                            <td class="text-muted small">Belum ada data instrumen alat pada filter yang dipilih.</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL SETING PARAMETER PER INSTRUMEN -->
<div class="modal fade" id="modalSettingParameter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-sliders me-2 text-info"></i>Seting Parameter Instrumen — <span id="paramModalInstTitle" class="font-mono-code"></span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 ent-body-surface">
                <form id="formSimpanParamInst" class="border rounded-3 p-3 mb-4" style="border-color: var(--ent-grid-border) !important;">
                    @csrf
                    <input type="hidden" id="paramInstId">
                    <div class="fw-bold small text-uppercase text-primary mb-2">
                        <i class="fas fa-plus-circle me-1"></i> Tambah / Perbarui Seting Parameter Alat
                    </div>

                    <div class="row g-2">
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Kode Param <span class="text-danger">*</span></label>
                            <input type="text" name="qc_parameter_code" id="pCode" class="form-control font-mono-code" placeholder="GLC-01" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Nama Parameter <span class="text-danger">*</span></label>
                            <input type="text" name="qc_parameter_name" id="pName" class="form-control" placeholder="Glukosa Darah" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Level QC <span class="text-danger">*</span></label>
                            <select name="qc_level" id="pLevel" class="form-select" required>
                                <option value="Level 1">Level 1</option>
                                <option value="Level 2">Level 2</option>
                                <option value="Level 3">Level 3</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Satuan</label>
                            <input type="text" name="qc_unit" id="pUnit" class="form-control" placeholder="mg/dL">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Status</label>
                            <select name="is_active" id="pActive" class="form-select">
                                <option value="1">Aktif (1)</option>
                                <option value="0">Nonaktif (0)</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Target Mean</label>
                            <input type="number" step="0.0001" name="qc_target_mean" id="pMean" class="form-control font-mono-code" placeholder="100.00">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">SD Value</label>
                            <input type="number" step="0.0001" name="qc_sd_value" id="pSd" class="form-control font-mono-code" placeholder="3.50">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Min Limit</label>
                            <input type="number" step="0.0001" name="qc_min_limit" id="pMin" class="form-control font-mono-code" placeholder="Auto -2SD">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Max Limit</label>
                            <input type="number" step="0.0001" name="qc_max_limit" id="pMax" class="form-control font-mono-code" placeholder="Auto +2SD">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Satuan Stok</label>
                            <select name="qc_stock_unit" id="pStockUnit" class="form-select">
                                <option value="Vial">Vial</option>
                                <option value="Bottle">Bottle</option>
                                <option value="Pack">Pack</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Suhu Simpan</label>
                            <input type="text" name="qc_storage_temp" id="pTemp" class="form-control" value="2°C - 8°C">
                        </div>

                        <div class="col-12 text-end mt-2">
                            <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Simpan Seting Parameter
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0 w-100">
                        <thead>
                            <tr>
                                <th>Kode &amp; Parameter</th>
                                <th class="text-center">Level</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-end">Mean</th>
                                <th class="text-end">SD</th>
                                <th class="text-end">Min - Max</th>
                                <th class="text-center">Stok / Suhu</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyInstParams"></tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--ent-grid-border) !important;">
                <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH INSTRUMEN -->
<div class="modal fade" id="modalTambahInstrument" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-plus-circle me-2 text-info"></i>Tambah Instrumen Alat QC
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formTambahInstrument">
                @csrf
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kode Instrumen <span class="text-danger">*</span></label>
                            <input type="text" name="instrument_code" class="form-control font-mono-code" placeholder="INST-C501-01" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Laboratorium <span class="text-danger">*</span></label>
                            <select name="qc_lab_code" class="form-select" required>
                                @foreach($labsCollection as $lab)
                                    <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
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
                            <input type="text" name="instrument_brand" class="form-control" placeholder="Roche">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Model / Tipe</label>
                            <input type="text" name="instrument_model" class="form-control" placeholder="c501 Clinical Chemistry">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Serial Number</label>
                            <input type="text" name="serial_number" class="form-control font-mono-code" placeholder="SN-998877">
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
                            <label class="form-label small fw-bold mb-1">Catatan</label>
                            <textarea name="qc_notes" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Instrumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT INSTRUMEN -->
<div class="modal fade" id="modalEditInstrument" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-pen-to-square me-2 text-info"></i>Edit Instrumen (<span id="editInstCodeLabel" class="font-mono-code"></span>)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formEditInstrument">
                @csrf
                <input type="hidden" id="editInstId">
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Laboratorium <span class="text-danger">*</span></label>
                            <select name="qc_lab_code" id="editInstLabCode" class="form-select" required>
                                @foreach($labsCollection as $lab)
                                    <option value="{{ $lab->qc_lab_code }}">{{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Nama Alat / Analyzer <span class="text-danger">*</span></label>
                            <input type="text" name="instrument_name" id="editInstName" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Merek</label>
                            <input type="text" name="instrument_brand" id="editInstBrand" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Model / Tipe</label>
                            <input type="text" name="instrument_model" id="editInstModel" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Serial Number</label>
                            <input type="text" name="serial_number" id="editInstSerial" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Shift Default Worklist</label>
                            <select name="default_shift" id="editInstShift" class="form-select">
                                <option value="Pagi">Pagi</option>
                                <option value="Siang">Siang</option>
                                <option value="Malam">Malam</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Jam Jatuh Tempo Default</label>
                            <input type="time" name="default_due_time" id="editInstDue" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Status Instrumen</label>
                            <select name="instrument_status" id="editInstStatus" class="form-select">
                                <option value="1">Active (1)</option>
                                <option value="0">Inactive (0)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Catatan</label>
                            <textarea name="qc_notes" id="editInstNotes" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Update Instrumen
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
        new DataTable('#tableInstruments', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode / nama alat / parameter...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ instrumen"
            }
        });

        // Auto hitung ±2SD jika mean & SD diisi dan min/max kosong
        $('#pMean, #pSd').on('input', function() {
            const meanVal = parseFloat($('#pMean').val());
            const sdVal   = parseFloat($('#pSd').val());
            if (!isNaN(meanVal) && !isNaN(sdVal) && sdVal > 0) {
                if (!$('#pMin').val()) $('#pMin').val((meanVal - 2 * sdVal).toFixed(4));
                if (!$('#pMax').val()) $('#pMax').val((meanVal + 2 * sdVal).toFixed(4));
            }
        });

        $('#formSimpanParamInst').on('submit', function(e) {
            e.preventDefault();
            const instId = $('#paramInstId').val();
            const urlStore = "{{ url($akses . '/' . $code . '/master-qc-lab/master-instrument') }}/" + instId + "/parameters/store";

            $.ajax({
                url: urlStore,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: res.message, timer: 1400, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Periksa inputan parameter.' });
                }
            });
        });

        $('#formTambahInstrument').on('submit', function(e) {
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
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Periksa kembali inputan.' });
                }
            });
        });

        $('#formEditInstrument').on('submit', function(e) {
            e.preventDefault();
            const instId = $('#editInstId').val();
            const urlUpdate = "{{ url($akses . '/' . $code . '/master-qc-lab/master-instrument') }}/" + instId + "/update";

            $.ajax({
                url: urlUpdate,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Diperbarui!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal memperbarui instrumen.' });
                }
            });
        });
    });

    function openParamSettingModal(inst) {
        $('#paramInstId').val(inst.id_qc_instrument);
        $('#paramModalInstTitle').text((inst.instrument_name || '') + ' (' + (inst.instrument_code || '') + ')');
        $('#formSimpanParamInst')[0].reset();
        $('#paramInstId').val(inst.id_qc_instrument);
        $('#pTemp').val('2°C - 8°C');

        renderInstParamsTable(inst.parameters || []);
        const modal = new bootstrap.Modal(document.getElementById('modalSettingParameter'));
        modal.show();
    }

    function renderInstParamsTable(rows) {
        const tbody = $('#tbodyInstParams').empty();
        if (!rows || rows.length === 0) {
            tbody.append('<tr><td colspan="8" class="text-center text-muted small py-3">Belum ada seting parameter untuk instrumen ini.</td></tr>');
            return;
        }

        rows.forEach(function(r) {
            const tr = $('<tr></tr>');
            tr.append(`<td><div class="fw-bold font-mono-code text-primary">${r.qc_parameter_code}</div><div>${r.qc_parameter_name}</div></td>`);
            tr.append(`<td class="text-center"><span class="ent-badge badge-shift">${r.qc_level}</span></td>`);
            tr.append(`<td class="text-center font-mono-code">${r.qc_unit || '-'}</td>`);
            tr.append(`<td class="text-end font-mono-code">${r.qc_target_mean ?? '-'}</td>`);
            tr.append(`<td class="text-end font-mono-code">${r.qc_sd_value ?? '-'}</td>`);
            tr.append(`<td class="text-end font-mono-code">${r.qc_min_limit ?? '-'} ~ ${r.qc_max_limit ?? '-'}</td>`);
            tr.append(`<td class="text-center small font-mono-code">${r.qc_stock_unit || 'Vial'} &bull; ${r.qc_storage_temp || '-'}</td>`);

            const btnEdit = $('<button type="button" class="btn btn-sm btn-outline-primary py-0.5 px-2 me-1"><i class="fas fa-pen"></i></button>')
                .on('click', function() { fillParamForm(r); });

            const btnDel = $('<button type="button" class="btn btn-sm btn-outline-danger py-0.5 px-2"><i class="fas fa-trash"></i></button>')
                .on('click', function() { deleteInstParam(r.id_qc_inst_param); });

            const tdAct = $('<td class="text-center"></td>').append(btnEdit).append(btnDel);
            tr.append(tdAct);
            tbody.append(tr);
        });
    }

    function fillParamForm(r) {
        $('#pCode').val(r.qc_parameter_code || '');
        $('#pName').val(r.qc_parameter_name || '');
        $('#pLevel').val(r.qc_level || 'Level 1');
        $('#pUnit').val(r.qc_unit || '');
        $('#pActive').val(String(r.is_active ?? 1));
        $('#pMean').val(r.qc_target_mean ?? '');
        $('#pSd').val(r.qc_sd_value ?? '');
        $('#pMin').val(r.qc_min_limit ?? '');
        $('#pMax').val(r.qc_max_limit ?? '');
        $('#pStockUnit').val(r.qc_stock_unit || 'Vial');
        $('#pTemp').val(r.qc_storage_temp || '2°C - 8°C');
    }

    function deleteInstParam(paramId) {
        Swal.fire({
            title: 'Hapus seting parameter?',
            text: 'Preset parameter ini akan dihapus dari instrumen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (!result.isConfirmed) return;
            const urlDel = "{{ url($akses . '/' . $code . '/master-qc-lab/master-instrument/parameters') }}/" + paramId;
            $.ajax({
                url: urlDel,
                type: "DELETE",
                data: { _token: "{{ csrf_token() }}" },
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1300, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus parameter.' });
                }
            });
        });
    }

    function openEditInstrumentModal(data) {
        $('#editInstId').val(data.id_qc_instrument);
        $('#editInstCodeLabel').text(data.instrument_code || '');
        $('#editInstLabCode').val(data.qc_lab_code || '');
        $('#editInstName').val(data.instrument_name || '');
        $('#editInstBrand').val(data.instrument_brand || '');
        $('#editInstModel').val(data.instrument_model || '');
        $('#editInstSerial').val(data.serial_number || '');
        $('#editInstShift').val(data.default_shift || 'Pagi');
        $('#editInstDue').val(String(data.default_due_time || '08:00:00').slice(0, 5));
        $('#editInstStatus').val(String(data.instrument_status ?? 1));
        $('#editInstNotes').val(data.qc_notes || '');

        const modal = new bootstrap.Modal(document.getElementById('modalEditInstrument'));
        modal.show();
    }
</script>
@endsection
