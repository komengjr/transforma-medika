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

    $activeLabCode = $selectedLabCode ?? '';
    $cntTotal      = $instCollection->count();
    $cntActive     = $instCollection->where('instrument_status', 1)->count();
    $cntInactive   = $instCollection->where('instrument_status', 0)->count();
    $cntLabs       = $instCollection->pluck('qc_lab_code')->map(fn($c) => strtoupper((string) $c))->unique()->count();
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
                                Master Instrumen &amp; Analyzer Laboratorium QC
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pengaturan daftar alat/analyzer per laboratorium, shift &amp; jadwal default, serta parameter yang dilayani untuk sinkronisasi Worklist.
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
            <div class="text-muted" style="font-size: 0.72rem;">Terdaftar pada {{ $cntLabs }} lab</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> Instrumen Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $cntActive }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Siap digunakan di Worklist</div>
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

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-link text-info me-1"></i> Sinkronisasi Worklist
            </div>
            <div class="fw-bold font-mono-code fs-5 text-info">AUTO</div>
            <div class="text-muted" style="font-size: 0.72rem;">Shift &amp; jam jatuh tempo otomatis</div>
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
            <h6 class="mb-0 fw-bold">Daftar Instrumen &amp; Analyzer QC</h6>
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
                        <th>Merek / Model / Seri</th>
                        <th class="text-center">Default Worklist</th>
                        <th>Parameter Dilayani</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 95px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instCollection as $idx => $inst)
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $inst->instrument_code }}</div>
                                <div class="fw-bold">{{ $inst->instrument_name }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $inst->qc_lab_name ?: $inst->qc_lab_code }}</div>
                                <small class="text-muted font-mono-code">{{ $inst->qc_lab_code }}</small>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $inst->instrument_brand ?: '-' }} {{ $inst->instrument_model ? '/ ' . $inst->instrument_model : '' }}</div>
                                <small class="text-muted font-mono-code">SN: {{ $inst->serial_number ?: '-' }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <span class="ent-badge badge-shift">{{ $inst->default_shift }}</span>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Due: {{ substr((string) $inst->default_due_time, 0, 5) }}</div>
                            </td>
                            <td>
                                <small class="text-muted">{{ $inst->supported_parameters ?: 'Semua parameter lab' }}</small>
                            </td>
                            <td class="text-center">
                                @if((int) $inst->instrument_status === 1)
                                    <span class="ent-badge badge-active">Active</span>
                                @else
                                    <span class="ent-badge badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2.5"
                                    onclick='openEditInstrumentModal(@json($inst))'>
                                    <i class="fas fa-pen me-1"></i> Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Kosong</td>
                            <td class="text-muted small">Belum ada data instrumen alat pada filter yang dipilih.</td>
                            <td class="text-muted small">-</td>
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
                            <label class="form-label small fw-bold mb-1">Parameter yang Dilayani</label>
                            <input type="text" name="supported_parameters" class="form-control" placeholder="GLC-01, CHOL-01, UREA-01, CREA-01">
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
                            <label class="form-label small fw-bold mb-1">Parameter yang Dilayani</label>
                            <input type="text" name="supported_parameters" id="editInstParams" class="form-control">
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
                searchPlaceholder: "Cari kode / nama alat / lab...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ instrumen"
            }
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
        $('#editInstParams').val(data.supported_parameters || '');
        $('#editInstNotes').val(data.qc_notes || '');

        const modal = new bootstrap.Modal(document.getElementById('modalEditInstrument'));
        modal.show();
    }
</script>
@endsection
