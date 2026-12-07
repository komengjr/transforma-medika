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
    }

    .print-signature-box {
        display: none;
    }

    @media print {
        .no-print,
        .btn,
        .dataTables_filter,
        .dataTables_length,
        .dataTables_info,
        .dataTables_paginate {
            display: none !important;
        }

        .ent-card,
        .kpi-tile,
        .ent-header-banner {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }

        .print-signature-box {
            display: block !important;
            margin-top: 28px;
        }
    }
</style>
@endsection

@section('content')
@php
    $labsCollection    = collect($labs ?? []);
    $rowsCollection    = collect($reportRows ?? []);
    $summaryCollection = collect($parameterSummary ?? []);
    $runsCollection    = collect($runsSummary ?? []);
    $paramsCollection  = collect($parameterOptions ?? []);

    $activeLabCode = $selectedLabCode ?? ($labsCollection->first()->qc_lab_code ?? '');
    $activeLabName = optional($labsCollection->firstWhere('qc_lab_code', $activeLabCode))->qc_lab_name ?? ($activeLabCode ?: 'Semua Lab');
    $dtStart       = $startDate ?? date('Y-m-01');
    $dtEnd         = $endDate ?? date('Y-m-d');

    $totAll     = $rowsCollection->count();
    $totPass    = $rowsCollection->where('qc_status', 'pass')->count();
    $totWarn    = $rowsCollection->where('qc_status', 'warning')->count();
    $totFail    = $rowsCollection->where('qc_status', 'out_of_range')->count();
    $passRate   = $totAll > 0 ? round(($totPass / $totAll) * 100, 1) : 0.0;

    $csvUrl = route('report_qc_reports', [
        'akses'          => $akses,
        'id'             => $code,
        'lab_code'       => $activeLabCode,
        'start_date'     => $dtStart,
        'end_date'       => $dtEnd,
        'status_filter'  => $statusFilter ?? '',
        'parameter_code' => $paramFilter ?? '',
        'export'         => 'csv',
    ]);
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-file-chart-column position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-file-lines fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-chart-pie me-1"></i> LAPORAN HASIL QUALITY CONTROL
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }} &bull; Lab: {{ $activeLabCode ?: '-' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Laporan Hasil &amp; Statistik Quality Control Lab
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                {{ $activeLabName }} &bull; Periode {{ $dtStart }} s/d {{ $dtEnd }}
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2 no-print">
                        <a href="{{ $csvUrl }}" class="btn btn-success btn-sm ent-btn px-3 py-2">
                            <i class="fas fa-file-csv me-1"></i> Export CSV
                        </a>
                        <button type="button" class="btn btn-info btn-sm ent-btn text-dark px-3 py-2" onclick="window.print()">
                            <i class="fas fa-print me-1"></i> Cetak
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

<!-- 2. KPI RINGKASAN MUTU -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-vials text-primary me-1"></i> Total Pemeriksaan QC
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ $totAll }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">{{ $dtStart }} s/d {{ $dtEnd }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> In-Control (Pass)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $totPass }} <small class="fs-6">({{ $passRate }}%)</small></div>
            <div class="text-muted" style="font-size: 0.72rem;">Tingkat kepatuhan kontrol</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> Warning
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ $totWarn }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Sinyal peringatan analitik</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-xmark text-danger me-1"></i> Out of Range
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $totFail }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Di luar batas kontrol</div>
        </div>
    </div>
</div>

<!-- 3. FILTER LAPORAN -->
<div class="ent-card mb-3 no-print">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('report_qc_reports', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end">
            <div class="col-md-3">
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

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control font-mono-code" value="{{ $dtStart }}">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control font-mono-code" value="{{ $dtEnd }}">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Parameter</label>
                <select name="parameter_code" class="form-select">
                    <option value="">-- Semua Parameter --</option>
                    @foreach($paramsCollection as $pOpt)
                        <option value="{{ $pOpt->qc_parameter_code }}" {{ ($paramFilter ?? '') == $pOpt->qc_parameter_code ? 'selected' : '' }}>
                            {{ $pOpt->qc_parameter_name }} ({{ $pOpt->qc_parameter_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Hasil</label>
                <select name="status_filter" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="pass" {{ ($statusFilter ?? '') == 'pass' ? 'selected' : '' }}>Pass</option>
                    <option value="warning" {{ ($statusFilter ?? '') == 'warning' ? 'selected' : '' }}>Warning</option>
                    <option value="out_of_range" {{ ($statusFilter ?? '') == 'out_of_range' ? 'selected' : '' }}>Out of Range</option>
                </select>
            </div>

            <div class="col-md-1">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2" title="Terapkan Filter">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. REKAPITULASI STATISTIK PER PARAMETER & LOT (MEAN, SD, CV%) -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-calculator text-primary"></i>
            <h6 class="mb-0 fw-bold">Rekapitulasi Statistik per Parameter, Level &amp; Lot Kontrol</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $summaryCollection->count() }} KELOMPOK</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableReportSummary" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th>Parameter &amp; Level</th>
                        <th>No Lot</th>
                        <th class="text-center">N</th>
                        <th class="text-center">Mean Obs</th>
                        <th class="text-center">SD Obs</th>
                        <th class="text-center">CV (%)</th>
                        <th class="text-center">Min - Max</th>
                        <th class="text-center">Pass / Warn / Fail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summaryCollection as $s)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $s->qc_parameter_name }} ({{ $s->qc_level }})</div>
                                <small class="text-muted font-mono-code">{{ $s->qc_parameter_code }}</small>
                            </td>
                            <td class="font-mono-code">{{ $s->qc_lot_number ?: '-' }}</td>
                            <td class="text-center font-mono-code fw-bold">{{ $s->total_n }}</td>
                            <td class="text-center font-mono-code fw-bold">{{ $s->obs_mean }} {{ $s->qc_unit }}</td>
                            <td class="text-center font-mono-code">{{ $s->obs_sd }}</td>
                            <td class="text-center font-mono-code fw-semibold text-primary">{{ $s->obs_cv }}%</td>
                            <td class="text-center font-mono-code">{{ $s->min_val }} &ndash; {{ $s->max_val }}</td>
                            <td class="text-center font-mono-code">
                                <span class="text-success fw-bold">{{ $s->pass_n }}</span> /
                                <span class="text-warning fw-bold">{{ $s->warning_n }}</span> /
                                <span class="text-danger fw-bold">{{ $s->fail_n }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-muted small">Belum ada data statistik pada periode ini.</td>
                            <td class="text-muted">-</td>
                            <td class="text-center text-muted">0</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">0 / 0 / 0</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 5. RINCIAN HASIL QC LENGKAP -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Rincian Hasil Quality Control ({{ $activeLabCode ?: 'Semua Lab' }})</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $totAll }} BARIS</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableReportDetail" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Waktu</th>
                        <th>Parameter &amp; Lot</th>
                        <th class="text-center">Target / Rentang</th>
                        <th class="text-center">Hasil QC</th>
                        <th class="text-center">Status</th>
                        <th>Korektif / Investigasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rowsCollection as $idx => $row)
                        @php
                            if ($row->qc_status === 'pass') {
                                $stClass = 'badge-pass';
                                $stText  = 'Pass';
                            } elseif ($row->qc_status === 'warning') {
                                $stClass = 'badge-warn';
                                $stText  = 'Warning';
                            } else {
                                $stClass = 'badge-fail';
                                $stText  = 'Out of Range';
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td class="font-mono-code">
                                <div class="fw-bold text-primary">{{ $row->qc_hasil_code }}</div>
                                <small class="text-muted">{{ $row->qc_tested_at }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $row->qc_parameter_name }} ({{ $row->qc_level }})</div>
                                <small class="text-muted font-mono-code">Lot: {{ $row->qc_lot_number }} &bull; {{ $row->qc_instrument_name ?: '-' }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <div>Mean: <strong>{{ $row->qc_target_mean ?? '-' }}</strong></div>
                                <small class="text-muted">{{ $row->qc_min_limit ?? '-' }} s/d {{ $row->qc_max_limit ?? '-' }} {{ $row->qc_unit }}</small>
                            </td>
                            <td class="text-center font-mono-code fw-bold">
                                <div>{{ (float) $row->qc_result_value }} {{ $row->qc_unit }}</div>
                                @if(!is_null($row->qc_z_score))
                                    <small class="text-muted">Z: {{ (float) $row->qc_z_score }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $stClass }}">{{ $stText }}</span>
                            </td>
                            <td>
                                @if(!empty($row->qc_corrective_action))
                                    <div class="small fw-semibold text-success">{{ $row->qc_corrective_action }}</div>
                                @endif
                                @if(!empty($row->qc_inv_code))
                                    <small class="font-mono-code text-primary d-block">Inv: {{ $row->qc_inv_code }} ({{ $row->qc_inv_status }})</small>
                                @elseif(empty($row->qc_corrective_action))
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Kosong</td>
                            <td class="text-muted small">Tidak ada data hasil QC pada filter laporan yang dipilih.</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-muted small">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 6. RINGKASAN SESI QC RUNS TERKAIT -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-layer-group text-primary"></i>
            <h6 class="mb-0 fw-bold">Ringkasan Sesi QC Runs Periode Ini</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $runsCollection->count() }} RUN</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableReportRuns" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th>Kode Run</th>
                        <th>Tanggal &amp; Shift</th>
                        <th>Analyzer</th>
                        <th class="text-center">Total Tes</th>
                        <th class="text-center">Pass / Warn / Fail</th>
                        <th class="text-center">Status Run</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($runsCollection as $ru)
                        @php
                            if ($ru->qc_run_status === 'accepted') {
                                $ruBadge = 'badge-pass';
                                $ruLabel = 'Accepted';
                            } elseif ($ru->qc_run_status === 'warning') {
                                $ruBadge = 'badge-warn';
                                $ruLabel = 'Warning';
                            } elseif ($ru->qc_run_status === 'rejected') {
                                $ruBadge = 'badge-fail';
                                $ruLabel = 'Rejected';
                            } else {
                                $ruBadge = 'badge-warn';
                                $ruLabel = strtoupper((string) $ru->qc_run_status);
                            }
                        @endphp
                        <tr>
                            <td class="font-mono-code fw-bold text-primary">{{ $ru->qc_run_code }}</td>
                            <td class="font-mono-code">{{ $ru->qc_run_date }} &bull; Shift {{ $ru->qc_run_shift }} (#{{ $ru->qc_run_number }})</td>
                            <td class="fw-semibold">{{ $ru->qc_instrument_name }}</td>
                            <td class="text-center font-mono-code fw-bold">{{ $ru->qc_total_tests }}</td>
                            <td class="text-center font-mono-code">
                                <span class="text-success fw-bold">{{ $ru->qc_pass_count }}</span> /
                                <span class="text-warning fw-bold">{{ $ru->qc_warning_count }}</span> /
                                <span class="text-danger fw-bold">{{ $ru->qc_fail_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $ruBadge }}">{{ $ruLabel }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-muted small">Belum ada sesi run tercatat.</td>
                            <td class="text-muted">-</td>
                            <td class="text-muted">-</td>
                            <td class="text-center text-muted">0</td>
                            <td class="text-center text-muted">0 / 0 / 0</td>
                            <td class="text-center text-muted">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- BLOK TANDA TANGAN SAAT DICETAK -->
<div class="print-signature-box">
    <div class="row text-center">
        <div class="col-6">
            <div class="small text-muted">Petugas Quality Control</div>
            <div style="height: 60px;"></div>
            <div class="fw-bold">( ___________________________ )</div>
        </div>
        <div class="col-6">
            <div class="small text-muted">Penanggung Jawab / Penyelia Lab</div>
            <div style="height: 60px;"></div>
            <div class="fw-bold">( ___________________________ )</div>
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

<script>
    $(document).ready(function() {
        new DataTable('#tableReportSummary', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari parameter / lot...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ kelompok"
            }
        });

        new DataTable('#tableReportDetail', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode / parameter / korektif...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ hasil QC"
            }
        });

        new DataTable('#tableReportRuns', {
            responsive: true,
            paging: false,
            info: false,
            searching: false
        });
    });
</script>
@endsection
