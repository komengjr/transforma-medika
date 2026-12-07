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

    .badge-pass {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-warn {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-fail {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-open {
        background-color: rgba(56, 189, 248, 0.15) !important;
        color: #0284c7 !important;
        border: 1px solid rgba(56, 189, 248, 0.35);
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
    $runsCollection    = collect($runs ?? []);
    $resultsCollection = collect($runResults ?? []);

    $activeLabCode = $selectedLabCode ?? ($labsCollection->first()->qc_lab_code ?? '');
    $activeRunDate = $runDate ?? date('Y-m-d');

    $cntRuns     = $runsCollection->count();
    $cntAccepted = $runsCollection->where('qc_run_status', 'accepted')->count();
    $cntWarning  = $runsCollection->where('qc_run_status', 'warning')->count();
    $cntRejected = $runsCollection->where('qc_run_status', 'rejected')->count();
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-layer-group position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-layer-group fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-rotate me-1"></i> QC RUNS &amp; BATCH VALIDATION
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }} &bull; Lab: {{ $activeLabCode ?: '-' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Manajemen Sesi QC Runs <span class="fw-normal" style="color: #cbd5e1;">&amp; Evaluasi Batch Kontrol</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pemantauan sesi running kontrol per tanggal, shift, dan analyzer serta keputusan penerimaan/penolakan run.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalBukaRun">
                            <i class="fas fa-plus-circle me-1"></i> Buka Sesi Run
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

<!-- 2. KPI RINGKASAN RUNS -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-layer-group text-primary me-1"></i> Total Sesi Run
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ $cntRuns }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Tanggal {{ $activeRunDate }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> Run Accepted
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $cntAccepted }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Batch kontrol lolos</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> Run Warning
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ $cntWarning }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Perlu perhatian tren/aturan</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-xmark text-danger me-1"></i> Run Rejected
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $cntRejected }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Terdapat hasil Out of Range</div>
        </div>
    </div>
</div>

<!-- 3. FILTER QC RUNS -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('investigations_lab_runs', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Laboratorium</label>
                <select name="lab_code" class="form-select">
                    @forelse($labsCollection as $lab)
                        <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                            {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                        </option>
                    @empty
                        <option value="">-- Tidak ada lab --</option>
                    @endforelse
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Run</label>
                <input type="date" name="run_date" class="form-control font-mono-code" value="{{ $activeRunDate }}">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Shift</label>
                <select name="shift_filter" class="form-select">
                    <option value="">-- Semua Shift --</option>
                    <option value="Pagi" {{ $shiftFilter == 'Pagi' ? 'selected' : '' }}>Shift Pagi</option>
                    <option value="Siang" {{ $shiftFilter == 'Siang' ? 'selected' : '' }}>Shift Siang</option>
                    <option value="Malam" {{ $shiftFilter == 'Malam' ? 'selected' : '' }}>Shift Malam</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Run</label>
                <select name="status_filter" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="open" {{ $statusFilter == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="accepted" {{ $statusFilter == 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="warning" {{ $statusFilter == 'warning' ? 'selected' : '' }}>Warning</option>
                    <option value="rejected" {{ $statusFilter == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div class="col-md-1">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2" title="Filter">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. TABEL DAFTAR QC RUNS -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Sesi QC Runs ({{ $activeLabCode ?: 'Semua Lab' }})</h6>
        </div>
        <span class="ent-badge badge-open">{{ $cntRuns }} RUN</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableQcRuns" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Jadwal Run</th>
                        <th>Alat &amp; Operator</th>
                        <th class="text-center">Total Tes</th>
                        <th class="text-center">Pass / Warn / Fail</th>
                        <th class="text-center">Status Run</th>
                        <th class="text-center" style="width: 155px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($runsCollection as $idx => $r)
                        @php
                            if ($r->qc_run_status === 'accepted') {
                                $rBadge = 'badge-pass';
                                $rLabel = 'Accepted';
                            } elseif ($r->qc_run_status === 'warning') {
                                $rBadge = 'badge-warn';
                                $rLabel = 'Warning';
                            } elseif ($r->qc_run_status === 'rejected') {
                                $rBadge = 'badge-fail';
                                $rLabel = 'Rejected';
                            } else {
                                $rBadge = 'badge-open';
                                $rLabel = 'Open';
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $r->qc_run_code }}</div>
                                <small class="text-muted font-mono-code">{{ $r->qc_run_date }} &bull; Shift {{ $r->qc_run_shift }} &bull; Run #{{ $r->qc_run_number }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $r->qc_instrument_name }}</div>
                                <small class="text-muted">{{ $r->qc_operator_name ?: $r->qc_operator_userid }}</small>
                            </td>
                            <td class="text-center font-mono-code fw-bold">
                                {{ $r->qc_total_tests }}
                            </td>
                            <td class="text-center font-mono-code">
                                <span class="text-success fw-bold">{{ $r->qc_pass_count }}</span> /
                                <span class="text-warning fw-bold">{{ $r->qc_warning_count }}</span> /
                                <span class="text-danger fw-bold">{{ $r->qc_fail_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $rBadge }}">{{ $rLabel }}</span>
                                @if(!empty($r->qc_decision_notes))
                                    <div class="text-muted small mt-1" style="max-width: 190px; white-space: normal;">{{ $r->qc_decision_notes }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-secondary ent-btn py-1 px-2"
                                    onclick="recalculateRun({{ $r->id_qc_run }})" title="Sinkronkan ulang metrik hasil QC">
                                    <i class="fas fa-rotate"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2.5"
                                    onclick='openDecideRunModal(@json($r))'>
                                    <i class="fas fa-gavel me-1"></i> Evaluasi
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Kosong</td>
                            <td class="text-muted small">Belum ada sesi QC Run untuk filter yang dipilih.</td>
                            <td class="text-center text-muted small">0</td>
                            <td class="text-center text-muted small">0 / 0 / 0</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 5. RINCIAN HASIL QC DALAM TANGGAL / LAB RUN -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list-ul text-primary"></i>
            <h6 class="mb-0 fw-bold">Rincian Hasil QC pada Tanggal {{ $activeRunDate }} ({{ $activeLabCode ?: 'Semua Lab' }})</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $resultsCollection->count() }} HASIL QC</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableRunHasilDetail" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Waktu</th>
                        <th>Parameter &amp; Lot</th>
                        <th>Alat / Analyzer</th>
                        <th class="text-center">Hasil QC</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resultsCollection as $idx => $resRow)
                        @php
                            if ($resRow->qc_status === 'pass') {
                                $bClass = 'badge-pass';
                                $bText  = 'Pass';
                            } elseif ($resRow->qc_status === 'warning') {
                                $bClass = 'badge-warn';
                                $bText  = 'Warning';
                            } else {
                                $bClass = 'badge-fail';
                                $bText  = 'Out of Range';
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td class="font-mono-code">
                                <div class="fw-bold text-primary">{{ $resRow->qc_hasil_code }}</div>
                                <small class="text-muted">{{ $resRow->qc_tested_at }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $resRow->qc_parameter_name }} ({{ $resRow->qc_level }})</div>
                                <small class="text-muted font-mono-code">Lot: {{ $resRow->qc_lot_number }} &bull; {{ $resRow->qc_parameter_code }}</small>
                            </td>
                            <td>{{ $resRow->qc_instrument_name ?: '-' }}</td>
                            <td class="text-center font-mono-code fw-bold">
                                {{ (float) $resRow->qc_result_value }} {{ $resRow->qc_unit }}
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $bClass }}">{{ $bText }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">-</td>
                            <td class="text-muted small">Belum ada hasil QC tercatat pada tanggal ini.</td>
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

<!-- MODAL BUKA SESI RUN BARU -->
<div class="modal fade" id="modalBukaRun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-plus-circle me-2 text-info"></i>Buka Sesi QC Run Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formBukaRun">
                @csrf
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Laboratorium <span class="text-danger">*</span></label>
                            <select name="qc_lab_code" class="form-select" required>
                                @foreach($labsCollection as $lab)
                                    <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                                        {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Tanggal Run <span class="text-danger">*</span></label>
                            <input type="date" name="qc_run_date" class="form-control font-mono-code" value="{{ $activeRunDate }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Shift <span class="text-danger">*</span></label>
                            <select name="qc_run_shift" class="form-select" required>
                                <option value="Pagi">Pagi</option>
                                <option value="Siang">Siang</option>
                                <option value="Malam">Malam</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Run Ke- <span class="text-danger">*</span></label>
                            <input type="number" name="qc_run_number" class="form-control font-mono-code" value="1" min="1" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Nama Alat / Analyzer <span class="text-danger">*</span></label>
                            <input type="text" name="qc_instrument_name" class="form-control" placeholder="Contoh: Cobas c501 / Sysmex XN-1000" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Catatan Sesi Run</label>
                            <textarea name="qc_decision_notes" rows="2" class="form-control" placeholder="Catatan awal sesi running kontrol..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Sesi Run
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EVALUASI / KEPUTUSAN RUN -->
<div class="modal fade" id="modalDecideRun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-gavel me-2 text-info"></i>Evaluasi QC Run (<span id="decideRunCodeLabel" class="font-mono-code"></span>)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formDecideRun">
                @csrf
                <input type="hidden" id="decideRunId">
                <div class="modal-body p-4 ent-body-surface">
                    <div class="mb-3">
                        <label class="form-label small fw-bold mb-1">Keputusan Status Run <span class="text-danger">*</span></label>
                        <select name="qc_run_status" id="decideRunStatus" class="form-select" required>
                            <option value="accepted">Accepted (Diterima / In-Control)</option>
                            <option value="warning">Warning (Perlu Pemantauan)</option>
                            <option value="rejected">Rejected (Ditolak / Out of Range)</option>
                            <option value="open">Open</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold mb-1">Catatan Evaluasi / Alasan Penolakan</label>
                        <textarea name="qc_decision_notes" id="decideRunNotes" rows="3" class="form-control"
                            placeholder="Tuliskan catatan review atau tindakan korektif run..."></textarea>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-check-circle me-1"></i> Simpan Keputusan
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
        new DataTable('#tableQcRuns', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode run / alat / operator...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ run"
            }
        });

        new DataTable('#tableRunHasilDetail', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari hasil QC...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ hasil"
            }
        });

        $('#formBukaRun').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('qc_run_store', ['akses' => $akses, 'id' => $code]) }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Periksa kembali inputan.' });
                }
            });
        });

        $('#formDecideRun').on('submit', function(e) {
            e.preventDefault();
            const runId = $('#decideRunId').val();
            const urlDecide = "{{ url($akses . '/' . $code . '/investigation-lab/runs-lab') }}/" + runId + "/decide";

            $.ajax({
                url: urlDecide,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menyimpan keputusan.' });
                }
            });
        });
    });

    function recalculateRun(runId) {
        const urlRecalc = "{{ url($akses . '/' . $code . '/investigation-lab/runs-lab') }}/" + runId + "/recalculate";
        $.ajax({
            url: urlRecalc,
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            success: function(res) {
                Swal.fire({ icon: 'success', title: 'Disinkronkan', text: res.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal sinkronisasi run.' });
            }
        });
    }

    function openDecideRunModal(data) {
        $('#decideRunId').val(data.id_qc_run);
        $('#decideRunCodeLabel').text(data.qc_run_code || '');
        $('#decideRunStatus').val(data.qc_run_status || 'open');
        $('#decideRunNotes').val(data.qc_decision_notes || '');

        const modal = new bootstrap.Modal(document.getElementById('modalDecideRun'));
        modal.show();
    }
</script>
@endsection
