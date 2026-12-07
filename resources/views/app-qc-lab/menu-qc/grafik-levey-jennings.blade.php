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

    .metric-strip-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 10px 14px;
        background: rgba(79, 70, 229, 0.03);
        height: 100%;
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

    .lj-chart-wrapper {
        position: relative;
        height: 360px;
        width: 100%;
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
</style>
@endsection

@section('content')
@php
    $rowsCollection = collect($qcRows ?? []);
    $totalPoints    = $rowsCollection->count();
    $passPoints     = $rowsCollection->where('qc_status', 'pass')->count();
    $warnPoints     = $rowsCollection->where('qc_status', 'warning')->count();
    $failPoints     = $rowsCollection->where('qc_status', 'out_of_range')->count();

    $values         = $rowsCollection->pluck('qc_result_value')->map(function ($v) { return (float) $v; });
    $observedMean   = $values->count() > 0 ? round($values->avg(), 2) : null;

    if ($values->count() > 1) {
        $variance   = $values->map(function ($v) use ($observedMean) {
            return pow($v - $observedMean, 2);
        })->sum() / ($values->count() - 1);
        $observedSd = round(sqrt($variance), 2);
    } else {
        $observedSd = null;
    }

    $targetMean     = isset($activeStandard->qc_target_mean) && is_numeric($activeStandard->qc_target_mean)
        ? (float) $activeStandard->qc_target_mean
        : ($rowsCollection->whereNotNull('qc_target_mean')->last()->qc_target_mean ?? $observedMean);

    $targetSd       = isset($activeStandard->qc_sd_value) && is_numeric($activeStandard->qc_sd_value) && (float) $activeStandard->qc_sd_value > 0
        ? (float) $activeStandard->qc_sd_value
        : ($observedSd && $observedSd > 0 ? $observedSd : 1.0);

    $cvPercent      = ($observedMean && (float) $observedMean != 0 && !is_null($observedSd))
        ? round(($observedSd / (float) $observedMean) * 100, 2)
        : null;

    $overallStatus  = $failPoints > 0 ? 'Out of Range' : ($warnPoints > 0 ? 'Warning' : 'Pass');
    $overallBadge   = $failPoints > 0 ? 'badge-fail' : ($warnPoints > 0 ? 'badge-warn' : 'badge-pass');
    $latestRow      = $rowsCollection->last();
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-chart-line position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-chart-line fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-wave-square me-1"></i> LEVEY-JENNINGS CHART
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }} &bull; Lab: {{ $selectedLabCode ?: '-' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Grafik Levey-Jennings <span class="fw-normal" style="color: #cbd5e1;">Quality Control</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                {{ $activeStandard->qc_parameter_name ?? ($selectedParamCode ?: 'Semua Parameter') }}
                                &bull; {{ $activeStandard->qc_level ?? 'Level 1' }}
                                &bull; Lot: <span class="font-mono-code">{{ $selectedLot ?: '-' }}</span>
                                &bull; Periode {{ $daysRange }} Hari Terakhir
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ url('dashboard/home') }}" class="btn btn-light btn-sm ent-btn px-3 py-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI SUMMARY QC -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-shield-check text-primary me-1"></i> Status QC Periode
            </div>
            <div class="mt-1">
                <span class="ent-badge {{ $overallBadge }}" style="font-size: 0.78rem; padding: 5px 12px;">
                    {{ $overallStatus }}
                </span>
            </div>
            <div class="text-muted mt-1" style="font-size: 0.72rem;">Total {{ $totalPoints }} titik pemeriksaan</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> Titik In-Control (Pass)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $passPoints }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Dalam batas kontrol</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> Titik Warning
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ $warnPoints }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Mendekati batas luar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-xmark text-danger me-1"></i> Out of Range
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $failPoints }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Perlu investigasi / koreksi</div>
        </div>
    </div>
</div>

<!-- 3. FILTER LAB, PARAMETER, LOT & RENTANG HARI -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ url()->current() }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Laboratorium</label>
                <select name="lab_code" class="form-select" onchange="this.form.submit()">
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
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Parameter Kontrol</label>
                <select name="parameter_code" class="form-select">
                    <option value="">-- Semua Parameter --</option>
                    @foreach($standards as $std)
                        <option value="{{ $std->qc_parameter_code }}" {{ $selectedParamCode == $std->qc_parameter_code ? 'selected' : '' }}>
                            {{ $std->qc_parameter_name }} ({{ $std->qc_level }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Nomor Lot</label>
                <input type="text" name="lot_number" class="form-control font-mono-code"
                    value="{{ $selectedLot }}" placeholder="Semua Lot">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Rentang Waktu</label>
                <select name="days_range" class="form-select">
                    <option value="7" {{ $daysRange == 7 ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="14" {{ $daysRange == 14 ? 'selected' : '' }}>14 Hari Terakhir</option>
                    <option value="30" {{ $daysRange == 30 ? 'selected' : '' }}>30 Hari Terakhir</option>
                    <option value="60" {{ $daysRange == 60 ? 'selected' : '' }}>60 Hari Terakhir</option>
                    <option value="90" {{ $daysRange == 90 ? 'selected' : '' }}>90 Hari Terakhir</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                    <i class="fas fa-sync-alt me-1"></i> Terapkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. GRAFIK LEVEY-JENNINGS + PANEL INVESTIGASI TITIK -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-chart-area text-primary"></i>
                    <div>
                        <h6 class="mb-0 fw-bold">Levey-Jennings Chart</h6>
                        <small class="text-muted" style="font-size: 0.72rem;">
                            Klik salah satu titik pada grafik untuk melihat detail hasil &amp; catatan koreksi
                        </small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary ent-btn px-3 py-1" onclick="exportLeveyJenningsPng()">
                        <i class="fas fa-download me-1"></i> Export PNG
                    </button>
                </div>
            </div>

            <div class="card-body p-3 p-md-4 ent-body-surface">
                <!-- Baris Metrik Target Mean / Observed Mean / Target SD / Observed SD / CV% -->
                <div class="row g-2 mb-3">
                    <div class="col-6 col-sm-4 col-md">
                        <div class="metric-strip-box">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700; text-transform: uppercase;">Target Mean</div>
                            <div class="fw-bold font-mono-code fs-2">{{ !is_null($targetMean) ? number_format((float) $targetMean, 2) : '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-md">
                        <div class="metric-strip-box">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700; text-transform: uppercase;">Observed Mean</div>
                            <div class="fw-bold font-mono-code fs-2 text-primary">{{ !is_null($observedMean) ? number_format((float) $observedMean, 2) : '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-md">
                        <div class="metric-strip-box">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700; text-transform: uppercase;">Target SD</div>
                            <div class="fw-bold font-mono-code fs-2">{{ !is_null($targetSd) ? number_format((float) $targetSd, 2) : '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-md">
                        <div class="metric-strip-box">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700; text-transform: uppercase;">Observed SD</div>
                            <div class="fw-bold font-mono-code fs-2 text-info">{{ !is_null($observedSd) ? number_format((float) $observedSd, 2) : '-' }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md">
                        <div class="metric-strip-box">
                            <div class="text-muted" style="font-size: 0.68rem; font-weight: 700; text-transform: uppercase;">CV %</div>
                            <div class="fw-bold font-mono-code fs-2 text-success">{{ !is_null($cvPercent) ? number_format((float) $cvPercent, 2) . '%' : '-' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Canvas Chart.js -->
                <div class="lj-chart-wrapper">
                    <canvas id="leveyJenningsCanvas"></canvas>
                </div>

                <!-- Legenda Batas SD -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-2 border-top small" style="border-color: var(--ent-grid-border) !important; font-size: 0.74rem;">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span><i class="fas fa-circle text-primary me-1"></i> Hasil QC</span>
                        <span><i class="fas fa-minus text-success me-1"></i> Mean</span>
                        <span><i class="fas fa-minus text-info me-1"></i> &plusmn;1 SD</span>
                        <span><i class="fas fa-minus text-warning me-1"></i> &plusmn;2 SD</span>
                        <span><i class="fas fa-minus text-danger me-1"></i> &plusmn;3 SD</span>
                    </div>
                    <span class="text-muted font-mono-code">Satuan: {{ $activeStandard->qc_unit ?? ($latestRow->qc_unit ?? '-') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Detail Titik QC Terpilih -->
    <div class="col-lg-4">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between ent-body-surface">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-magnifying-glass-chart text-primary"></i>
                    <h6 class="mb-0 fw-bold">Detail Titik QC</h6>
                </div>
                <span class="ent-badge {{ $latestRow ? ($latestRow->qc_status === 'pass' ? 'badge-pass' : ($latestRow->qc_status === 'warning' ? 'badge-warn' : 'badge-fail')) : 'badge-pass' }}" id="detailStatusBadge">
                    {{ $latestRow ? strtoupper($latestRow->qc_status) : 'NO DATA' }}
                </span>
            </div>

            <div class="card-body p-3 p-md-4 ent-body-surface" id="qcPointDetailPanel">
                @if($latestRow)
                    <div class="mb-2 small">
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Kode QC</div>
                        <div class="font-mono-code fw-bold text-primary" id="detailCode">{{ $latestRow->qc_hasil_code }}</div>
                    </div>
                    <div class="mb-2 small">
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Laboratorium &amp; Parameter</div>
                        <div class="fw-bold" id="detailLabParam">{{ $latestRow->qc_lab_name ?? $latestRow->qc_lab_code }} &bull; {{ $latestRow->qc_parameter_name }}</div>
                    </div>
                    <div class="row g-2 mb-2 small">
                        <div class="col-6">
                            <div class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Nilai Hasil</div>
                            <div class="font-mono-code fw-bold fs-2" id="detailResult">{{ $latestRow->qc_result_value }} {{ $latestRow->qc_unit }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Z-Score</div>
                            <div class="font-mono-code fw-bold fs-2" id="detailZScore">{{ !is_null($latestRow->qc_z_score) ? number_format((float) $latestRow->qc_z_score, 2) : '-' }}</div>
                        </div>
                    </div>
                    <div class="mb-2 small">
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Waktu &amp; Petugas</div>
                        <div class="font-mono-code" id="detailMeta">{{ $latestRow->qc_tested_at }} &bull; {{ $latestRow->qc_input_by_name ?? $latestRow->qc_input_by_userid }}</div>
                    </div>
                    <div class="mb-2 small">
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Tindakan Korektif</div>
                        <div class="text-danger fw-semibold" id="detailCorrective">{{ $latestRow->qc_corrective_action ?: '-' }}</div>
                    </div>
                    <div class="small">
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Catatan</div>
                        <div class="text-muted" id="detailNotes">{{ $latestRow->qc_notes ?: '-' }}</div>
                    </div>
                @else
                    <div class="text-center py-5 text-muted small">
                        Belum ada data hasil QC pada filter yang dipilih.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- 5. TABEL RIWAYAT HASIL QC -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Data Titik Pemeriksaan Levey-Jennings</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $totalPoints }} TITIK</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableLeveyJennings" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Waktu Uji</th>
                        <th>Laboratorium</th>
                        <th>Parameter &amp; Lot</th>
                        <th class="text-center">Hasil QC</th>
                        <th class="text-center">Z-Score</th>
                        <th class="text-center">Status</th>
                        <th>Petugas &amp; Koreksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rowsCollection as $idx => $r)
                        @php
                            if ($r->qc_status === 'pass') {
                                $bClass = 'badge-pass';
                                $bLabel = 'Pass';
                            } elseif ($r->qc_status === 'warning') {
                                $bClass = 'badge-warn';
                                $bLabel = 'Warning';
                            } else {
                                $bClass = 'badge-fail';
                                $bLabel = 'Out of Range';
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td class="font-mono-code">
                                <div class="fw-bold">{{ $r->qc_tested_at }}</div>
                                <small class="text-primary">{{ $r->qc_hasil_code }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $r->qc_lab_name ?? $r->qc_lab_code }}</div>
                                <small class="text-muted font-mono-code">{{ $r->qc_lab_code }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $r->qc_parameter_name }} ({{ $r->qc_level }})</div>
                                <small class="text-muted font-mono-code">Lot: {{ $r->qc_lot_number }}</small>
                            </td>
                            <td class="text-center font-mono-code fw-bold">
                                {{ $r->qc_result_value }} {{ $r->qc_unit }}
                            </td>
                            <td class="text-center font-mono-code fw-bold">
                                {{ !is_null($r->qc_z_score) ? number_format((float) $r->qc_z_score, 2) : '-' }}
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $bClass }}">{{ $bLabel }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $r->qc_input_by_name ?? $r->qc_input_by_userid }}</div>
                                @if(!empty($r->qc_corrective_action))
                                    <small class="text-danger d-block">{{ $r->qc_corrective_action }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Belum ada data</td>
                            <td class="text-muted small">-</td>
                            <td class="text-muted small">Tidak ada hasil QC pada rentang filter ini.</td>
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
@endsection

@section('base.js')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
    $(document).ready(function() {
        new DataTable('#tableLeveyJennings', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode / lot / petugas...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
            }
        });
    });

    const qcPointsData = @json($rowsCollection->values());
    const meanVal = {{ !is_null($targetMean) ? (float) $targetMean : 'null' }};
    const sdVal   = {{ !is_null($targetSd) && (float) $targetSd > 0 ? (float) $targetSd : 'null' }};

    const labels = qcPointsData.map(item => item.qc_tested_at);
    const values = qcPointsData.map(item => parseFloat(item.qc_result_value));
    const pointColors = qcPointsData.map(item => {
        if (item.qc_status === 'out_of_range') return '#f43f5e';
        if (item.qc_status === 'warning') return '#f59e0b';
        return '#4f46e5';
    });

    function buildHorizontalLine(val, label, color, dash) {
        if (val === null || isNaN(val) || labels.length === 0) return null;
        return {
            label: label,
            data: labels.map(() => val),
            borderColor: color,
            borderWidth: 1.4,
            borderDash: dash,
            pointRadius: 0,
            fill: false,
            tension: 0
        };
    }

    const datasets = [
        {
            label: 'Hasil QC',
            data: values,
            borderColor: '#4f46e5',
            backgroundColor: pointColors,
            borderWidth: 2.2,
            pointRadius: 5,
            pointHoverRadius: 7,
            fill: false,
            tension: 0.15
        }
    ];

    if (meanVal !== null) {
        datasets.push(buildHorizontalLine(meanVal, 'Mean', '#10b981', []));
    }
    if (meanVal !== null && sdVal !== null) {
        datasets.push(buildHorizontalLine(meanVal + sdVal, '+1 SD', '#0ea5e9', [4, 4]));
        datasets.push(buildHorizontalLine(meanVal - sdVal, '-1 SD', '#0ea5e9', [4, 4]));
        datasets.push(buildHorizontalLine(meanVal + (2 * sdVal), '+2 SD', '#f59e0b', [6, 4]));
        datasets.push(buildHorizontalLine(meanVal - (2 * sdVal), '-2 SD', '#f59e0b', [6, 4]));
        datasets.push(buildHorizontalLine(meanVal + (3 * sdVal), '+3 SD', '#f43f5e', [2, 3]));
        datasets.push(buildHorizontalLine(meanVal - (3 * sdVal), '-3 SD', '#f43f5e', [2, 3]));
    }

    const activeDatasets = datasets.filter(Boolean);
    const ctx = document.getElementById('leveyJenningsCanvas').getContext('2d');

    const ljChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: activeDatasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            onClick: function(evt, elements) {
                if (!elements || elements.length === 0) return;
                const el = elements[0];
                if (el.datasetIndex !== 0) return;
                const item = qcPointsData[el.index];
                if (!item) return;

                $('#detailCode').text(item.qc_hasil_code || '-');
                $('#detailLabParam').text((item.qc_lab_name || item.qc_lab_code || '-') + ' • ' + (item.qc_parameter_name || '-'));
                $('#detailResult').text((item.qc_result_value ?? '-') + ' ' + (item.qc_unit || ''));
                $('#detailZScore').text(item.qc_z_score !== null && item.qc_z_score !== undefined ? parseFloat(item.qc_z_score).toFixed(2) : '-');
                $('#detailMeta').text((item.qc_tested_at || '-') + ' • ' + (item.qc_input_by_name || item.qc_input_by_userid || '-'));
                $('#detailCorrective').text(item.qc_corrective_action || '-');
                $('#detailNotes').text(item.qc_notes || '-');

                const badge = $('#detailStatusBadge');
                if (item.qc_status === 'pass') {
                    badge.attr('class', 'ent-badge badge-pass').text('PASS');
                } else if (item.qc_status === 'warning') {
                    badge.attr('class', 'ent-badge badge-warn').text('WARNING');
                } else {
                    badge.attr('class', 'ent-badge badge-fail').text('OUT OF RANGE');
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    ticks: {
                        maxRotation: 25,
                        autoSkip: true,
                        maxTicksLimit: 10,
                        font: { size: 10 }
                    },
                    grid: {
                        color: 'rgba(99, 102, 241, 0.12)'
                    }
                },
                y: {
                    ticks: {
                        font: { size: 10 }
                    },
                    grid: {
                        color: 'rgba(99, 102, 241, 0.14)'
                    }
                }
            }
        }
    });

    function exportLeveyJenningsPng() {
        const link = document.createElement('a');
        link.download = 'levey-jennings-{{ $selectedLabCode ?: "qc" }}-{{ date("Ymd-His") }}.png';
        link.href = ljChart.toBase64Image('image/png', 1);
        link.click();
    }
</script>
@endsection

