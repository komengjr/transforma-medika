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

    .auto-alat-panel {
        border: 1px dashed rgba(79, 70, 229, 0.5);
        border-radius: 12px;
        padding: 14px;
        background: rgba(79, 70, 229, 0.04);
    }

    .lj-chart-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 14px;
        height: 100%;
        min-height: 330px;
        background-color: var(--bs-body-bg, var(--ent-surface));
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

    .table-custom tbody tr.qc-clickable-row {
        cursor: pointer;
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
    $resCollection     = collect($results ?? []);
    $monthlyCollection = collect($monthlyResults ?? $resCollection);
    $labsCollection    = collect($labs ?? []);
    $stdsCollection    = collect($standards ?? []);
    $instCollection    = collect($instruments ?? []);
    $activeDate        = $testDate ?? ($scheduleDate ?? date('Y-m-d'));
    $activeLabCode     = strtoupper(trim((string) ($selectedLabCode ?? ($labsCollection->first()->qc_lab_code ?? ''))));
    $cntTotal          = $resCollection->count();
    $cntPass           = $resCollection->where('qc_status', 'pass')->count();
    $cntWarn           = $resCollection->where('qc_status', 'warning')->count();
    $cntFail           = $resCollection->where('qc_status', 'out_of_range')->count();
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-vial-circle-check position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-vial-circle-check fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-flask me-1"></i> MENU INPUT QC &bull; REKAP LEVEL &amp; LEVEY-JENNINGS
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode Menu: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Input &amp; Grafik Levey-Jennings Quality Control Lab
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pilih Alat &amp; Pemeriksaan untuk langsung mengisi hasil QC, melihat rekap per level/tanggal, dan memantau grafik Levey-Jennings 1 bulan.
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

<!-- 2. KPI RINGKASAN -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-list-check text-primary me-1"></i> Total Hasil QC
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ $cntTotal }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Tanggal {{ $activeDate }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> In-Control (Pass)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ $cntPass }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Dalam batas kontrol</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> Warning
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ $cntWarn }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Perlu perhatian analisis</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-xmark text-danger me-1"></i> Out of Range
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $cntFail }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Wajib tindakan korektif</div>
        </div>
    </div>
</div>

<!-- 3. FILTER LAB & TANGGAL -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('menu_qc_lab_hasil', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Pilih Laboratorium</label>
                <select name="lab_code" id="filterLabCode" class="form-select" required>
                    @forelse($labsCollection as $lab)
                        <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == strtoupper(trim((string) $lab->qc_lab_code)) ? 'selected' : '' }}>
                            {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                        </option>
                    @empty
                        <option value="">-- Tidak ada lab yang diizinkan --</option>
                    @endforelse
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal QC (Acuan 1 Bulan)</label>
                <input type="date" name="test_date" id="filterTestDate" class="form-control font-mono-code" value="{{ $activeDate }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                    <i class="fas fa-filter me-1"></i> Tampilkan Data Lab
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. MENU INPUT QC: PILIHAN ALAT, PILIHAN PEMERIKSAAN & ISIAN HASIL QC -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-pen-to-square text-primary"></i>
            <h6 class="mb-0 fw-bold">Menu Input QC — Pilihan Alat &amp; Pemeriksaan</h6>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group" aria-label="Metode Input QC">
                <button type="button" class="btn ent-btn ent-btn-primary px-3" id="btnModeManual" onclick="setQcInputMode('manual')">
                    <i class="fas fa-keyboard me-1"></i> Input Manual
                </button>
                <button type="button" class="btn ent-btn btn-outline-primary px-3" id="btnModeAutoAlat" onclick="setQcInputMode('auto_alat')">
                    <i class="fas fa-microchip me-1"></i> Otomatis dari Alat
                </button>
            </div>
            <span class="ent-badge badge-pass" id="activeLabBadge">{{ $activeLabCode ?: 'PILIH LAB' }}</span>
        </div>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form id="formQcHasilLab">
            @csrf
            <input type="hidden" name="input_mode" id="qcInputMode" value="manual">
            <input type="hidden" name="id_alat_hasil" id="qcIdAlatHasil" value="">

            <!-- PANEL OTOMATIS DARI TABEL HASIL ALAT -->
            <div class="auto-alat-panel mb-3 d-none" id="panelAutoAlat">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div>
                        <div class="fw-bold small text-primary">
                            <i class="fas fa-satellite-dish me-1"></i> Tarik Data Otomatis dari Tabel Hasil Alat (<code>qc_alat_hasil_raw</code>)
                        </div>
                        <div class="text-muted" style="font-size: 0.72rem;">
                            Sistem mencari data hasil alat yang belum diproses (<code>sync_status = pending</code>) sesuai lab, parameter, lot, dan tanggal.
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3" id="btnCariDataAlat">
                        <i class="fas fa-search me-1"></i> Cari Data Alat
                    </button>
                </div>

                <div class="row g-2 align-items-center">
                    <div class="col-md-8">
                        <select id="selectHasilAlat" class="form-select">
                            <option value="">-- Klik "Cari Data Alat" atau pilih baris hasil alat --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="small font-mono-code text-muted" id="infoHasilAlatTerpilih">Belum ada baris alat dipilih</div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Laboratorium <span class="text-danger">*</span></label>
                    <select name="qc_lab_code" id="qcLabCode" class="form-select" required>
                        @foreach($labsCollection as $lab)
                            <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == strtoupper(trim((string) $lab->qc_lab_code)) ? 'selected' : '' }}>
                                {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Pilihan Alat / Analyzer <span class="text-danger">*</span></label>
                    <select id="qcInstrumentSelect" class="form-select">
                        <option value="">-- Pilih Alat / Analyzer --</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Pilihan Pemeriksaan (Parameter / Standar)</label>
                    <select id="qcExaminationSelect" class="form-select">
                        <option value="">-- Pilih Pemeriksaan --</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Kode Parameter <span class="text-danger">*</span></label>
                    <input type="text" name="qc_parameter_code" id="qcParameterCode" class="form-control font-mono-code"
                        placeholder="GLC-01" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Nama Pemeriksaan <span class="text-danger">*</span></label>
                    <input type="text" name="qc_parameter_name" id="qcParameterName" class="form-control"
                        placeholder="Contoh: Glukosa Darah Puasa" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Level <span class="text-danger">*</span></label>
                    <select name="qc_level" id="qcLevel" class="form-select" required>
                        <option value="Level 1">Level 1</option>
                        <option value="Level 2">Level 2</option>
                        <option value="Level 3">Level 3</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Nomor Lot Kontrol <span class="text-danger">*</span></label>
                    <input type="text" name="qc_lot_number" id="qcLotNumber" class="form-control font-mono-code"
                        placeholder="LOT-2026-01" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Satuan</label>
                    <input type="text" name="qc_unit" id="qcUnit" class="form-control font-mono-code" placeholder="mg/dL">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Target Mean</label>
                    <input type="number" step="0.0001" name="qc_target_mean" id="qcTargetMean" class="form-control font-mono-code"
                        placeholder="0.0000">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Batas Bawah (Min)</label>
                    <input type="number" step="0.0001" name="qc_min_limit" id="qcMinLimit" class="form-control font-mono-code"
                        placeholder="0.0000">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Batas Atas (Max)</label>
                    <input type="number" step="0.0001" name="qc_max_limit" id="qcMaxLimit" class="form-control font-mono-code"
                        placeholder="0.0000">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Nilai Hasil QC <span id="reqResultVal" class="text-danger">*</span></label>
                    <input type="number" step="0.0001" name="qc_result_value" id="qcResultValue" class="form-control font-mono-code"
                        placeholder="0.0000" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Flag / Evaluasi</label>
                    <div class="pt-1">
                        <span class="ent-badge badge-pass" id="qcPreviewBadge">Menunggu</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Waktu Pemeriksaan <span id="reqTestedAt" class="text-danger">*</span></label>
                    <input type="datetime-local" name="qc_tested_at" id="qcTestedAt" class="form-control font-mono-code"
                        value="{{ date('Y-m-d\TH:i') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Alat / Analyzer</label>
                    <input type="text" name="qc_instrument_name" id="qcInstrumentName" class="form-control"
                        placeholder="Contoh: Cobas c501 / Sysmex XN">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Tindakan Korektif (Jika Out of Range)</label>
                    <input type="text" name="qc_corrective_action" id="qcCorrectiveAction" class="form-control"
                        placeholder="Kalibrasi ulang / ganti reagen / cek lot...">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold mb-1">Catatan Tambahan</label>
                    <textarea name="qc_notes" id="qcNotes" rows="2" class="form-control"
                        placeholder="Catatan operasional QC laboratorium..."></textarea>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn ent-btn ent-btn-primary px-4 py-2" id="btnSimpanQc">
                        <i class="fas fa-save me-1"></i> Simpan Hasil QC Lab
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 5. REKAP PER TANGGAL & LEVEL (KIRI) + GRAFIK LEVEY-JENNINGS 1 BULAN (KANAN) -->
<div class="ent-card mb-3" id="sectionLeveyJennings">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-chart-line text-primary"></i>
            <h6 class="mb-0 fw-bold">
                Rekap Hasil QC &amp; Grafik Levey-Jennings (1 Bulan) —
                <span id="ljActiveTitle" class="font-mono-code text-primary">Semua Pemeriksaan</span>
            </h6>
        </div>
        <span class="ent-badge badge-pass" id="ljActiveFlagBadge">IN-CONTROL</span>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <div class="row g-3 align-items-start">
            <!-- KIRI: TABEL REKAP NO | TANGGAL | LEVEL 1 | LEVEL 2 | ... | FLAG -->
            <div class="col-lg-6">
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0 w-100" id="tableRekapLevelFlag">
                        <thead>
                            <tr id="theadRekapLevel">
                                <th class="text-center" style="width: 44px;">No</th>
                                <th>Tanggal</th>
                                <th class="text-center">Level 1</th>
                                <th class="text-center">Level 2</th>
                                <th class="text-center">Flag</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyRekapLevel"></tbody>
                    </table>
                </div>
            </div>

            <!-- KANAN: GRAFIK LEVEY-JENNINGS SELAMA 1 BULAN -->
            <div class="col-lg-6">
                <div class="lj-chart-box">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div class="fw-bold small">
                            <i class="fas fa-wave-square text-info me-1"></i> Grafik Levey-Jennings (Periode 1 Bulan)
                        </div>
                        <small class="text-muted font-mono-code" id="ljStatsSummary">Mean: - | SD: -</small>
                    </div>
                    <div style="position: relative; height: 265px; width: 100%;">
                        <canvas id="leveyJenningsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 6. TABEL RIWAYAT HASIL QC LAB (KLIK BARIS UNTUK TAMPILKAN GRAFIK & REKAP) -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Riwayat Hasil Quality Control ({{ $activeLabCode ?: 'Semua Lab' }})</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $cntTotal }} DATA</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableHasilQc" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Waktu</th>
                        <th>Laboratorium &amp; Alat</th>
                        <th>Pemeriksaan &amp; Lot</th>
                        <th class="text-center">Target / Rentang</th>
                        <th class="text-center">Hasil QC</th>
                        <th class="text-center">Flag / Status</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resCollection as $idx => $row)
                        @php
                            if ($row->qc_status === 'pass') {
                                $badgeClass = 'badge-pass';
                                $statusLabel = 'Pass';
                            } elseif ($row->qc_status === 'warning') {
                                $badgeClass = 'badge-warn';
                                $statusLabel = 'Warning';
                            } else {
                                $badgeClass = 'badge-fail';
                                $statusLabel = 'Out of Range';
                            }
                        @endphp
                        <tr class="qc-clickable-row" onclick='focusQcResultRow(@json($row))' title="Klik untuk melihat grafik Levey-Jennings & rekap level">
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $row->qc_hasil_code }}</div>
                                <small class="text-muted font-mono-code">{{ $row->qc_tested_at }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $row->qc_lab_name ?? $row->qc_lab_code }}</div>
                                <small class="text-muted font-mono-code">{{ $row->qc_instrument_name ?: $row->qc_lab_code }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $row->qc_parameter_name }} ({{ $row->qc_level }})</div>
                                <small class="text-muted font-mono-code">Lot: {{ $row->qc_lot_number }} &bull; {{ $row->qc_parameter_code }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <div>Mean: <strong>{{ $row->qc_target_mean ?? '-' }}</strong></div>
                                <small class="text-muted">{{ $row->qc_min_limit ?? '-' }} s/d {{ $row->qc_max_limit ?? '-' }} {{ $row->qc_unit }}</small>
                            </td>
                            <td class="text-center font-mono-code fw-bold">
                                {{ $row->qc_result_value }} {{ $row->qc_unit }}
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $row->qc_input_by_name ?? $row->qc_input_by_userid }}</div>
                                @if(!empty($row->qc_corrective_action))
                                    <small class="text-danger d-block">Koreksi: {{ $row->qc_corrective_action }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Belum ada data</td>
                            <td class="text-muted small">-</td>
                            <td class="text-muted small">Belum ada hasil QC untuk filter lab dan tanggal ini.</td>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let cachedAlatRows = [];
    let ljChartInstance = null;

    const QC_LAB_INSTRUMENTS = @json($instCollection->values());
    const QC_STANDARDS       = @json($stdsCollection->values());
    const QC_MONTHLY_ROWS    = @json($monthlyCollection->values());

    let currentFocusParamCode = '';
    let currentFocusInstName  = '';

    function populateInstrumentsForLab(labCode) {
        const cleanLab = String(labCode || '').trim().toUpperCase();
        const sel = $('#qcInstrumentSelect').html('<option value="">-- Pilih Alat / Analyzer --</option>');
        const list = QC_LAB_INSTRUMENTS.filter(i => String(i.qc_lab_code || '').trim().toUpperCase() === cleanLab);

        list.forEach(function(inst) {
            const opt = $('<option></option>')
                .val(inst.id_qc_instrument)
                .text(`${inst.instrument_name} (${inst.instrument_code})`)
                .data('inst', inst);
            sel.append(opt);
        });

        populateExaminations(cleanLab, null);
    }

    function populateExaminations(labCode, selectedInst) {
        const cleanLab = String(labCode || '').trim().toUpperCase();
        const exSel = $('#qcExaminationSelect').html('<option value="">-- Pilih Pemeriksaan --</option>');
        const addedKeys = new Set();

        // 1. Dari preset parameter pada instrumen terpilih
        if (selectedInst && Array.isArray(selectedInst.parameters) && selectedInst.parameters.length > 0) {
            selectedInst.parameters.forEach(function(p, idx) {
                const key = `preset_${p.id_qc_inst_param || idx}`;
                if (addedKeys.has(key)) return;
                addedKeys.add(key);

                const item = {
                    qc_parameter_code: p.qc_parameter_code || '',
                    qc_parameter_name: p.qc_parameter_name || '',
                    qc_level: p.qc_level || 'Level 1',
                    qc_unit: p.qc_unit || '',
                    qc_target_mean: p.qc_target_mean ?? '',
                    qc_min_limit: p.qc_min_limit ?? '',
                    qc_max_limit: p.qc_max_limit ?? '',
                    qc_lot_number: '',
                    qc_instrument_name: selectedInst.instrument_name || ''
                };

                const opt = $('<option></option>')
                    .val(key)
                    .text(`${item.qc_parameter_name} (${item.qc_parameter_code} • ${item.qc_level})`)
                    .data('exam', item);
                exSel.append(opt);
            });
        }

        // 2. Dari standar kontrol lab
        QC_STANDARDS.forEach(function(std) {
            if (cleanLab && String(std.qc_lab_code || '').trim().toUpperCase() !== cleanLab) return;
            if (selectedInst && std.qc_instrument_name &&
                String(std.qc_instrument_name).trim().toLowerCase() !== String(selectedInst.instrument_name).trim().toLowerCase()) {
                return;
            }

            const key = `std_${std.id_qc_standar}`;
            if (addedKeys.has(key)) return;
            addedKeys.add(key);

            const item = {
                qc_parameter_code: std.qc_parameter_code || '',
                qc_parameter_name: std.qc_parameter_name || '',
                qc_level: std.qc_level || 'Level 1',
                qc_unit: std.qc_unit || '',
                qc_target_mean: std.qc_target_mean ?? '',
                qc_min_limit: std.qc_min_limit ?? '',
                qc_max_limit: std.qc_max_limit ?? '',
                qc_lot_number: std.qc_lot_number || '',
                qc_instrument_name: std.qc_instrument_name || (selectedInst ? selectedInst.instrument_name : '')
            };

            const opt = $('<option></option>')
                .val(key)
                .text(`${item.qc_parameter_name} — ${item.qc_level} (Lot: ${item.qc_lot_number || '-'})`)
                .data('exam', item);
            exSel.append(opt);
        });
    }

    function applyExaminationData(exam, triggerVisual = true) {
        if (!exam) return;
        if (exam.qc_parameter_code) $('#qcParameterCode').val(exam.qc_parameter_code);
        if (exam.qc_parameter_name) $('#qcParameterName').val(exam.qc_parameter_name);
        if (exam.qc_level) $('#qcLevel').val(exam.qc_level);
        if (exam.qc_unit) $('#qcUnit').val(exam.qc_unit);
        if (exam.qc_target_mean !== '' && exam.qc_target_mean !== null) $('#qcTargetMean').val(exam.qc_target_mean);
        if (exam.qc_min_limit !== '' && exam.qc_min_limit !== null) $('#qcMinLimit').val(exam.qc_min_limit);
        if (exam.qc_max_limit !== '' && exam.qc_max_limit !== null) $('#qcMaxLimit').val(exam.qc_max_limit);
        if (exam.qc_lot_number) $('#qcLotNumber').val(exam.qc_lot_number);
        if (exam.qc_instrument_name) $('#qcInstrumentName').val(exam.qc_instrument_name);

        evaluatePreview();

        if (triggerVisual) {
            renderLeveyJenningsAndRekap(exam.qc_parameter_code, exam.qc_parameter_name, exam.qc_instrument_name);
        }

        if ($('#qcInputMode').val() === 'auto_alat') {
            loadAlatResults();
        }
    }

    function renderLeveyJenningsAndRekap(paramCode = '', paramName = '', instName = '') {
        currentFocusParamCode = String(paramCode || '').trim().toUpperCase();
        currentFocusInstName  = String(instName || '').trim().toLowerCase();

        const filtered = QC_MONTHLY_ROWS.filter(function(r) {
            const matchParam = !currentFocusParamCode ||
                String(r.qc_parameter_code || '').trim().toUpperCase() === currentFocusParamCode;
            const matchInst = !currentFocusInstName || !r.qc_instrument_name ||
                String(r.qc_instrument_name || '').trim().toLowerCase().includes(currentFocusInstName);
            return matchParam && matchInst;
        });

        const titleText = currentFocusParamCode
            ? `${paramName || currentFocusParamCode} (${currentFocusParamCode})${instName ? ' • ' + instName : ''}`
            : 'Semua Pemeriksaan (1 Bulan)';
        $('#ljActiveTitle').text(titleText);

        const hasFail = filtered.some(r => r.qc_status === 'out_of_range');
        const hasWarn = filtered.some(r => r.qc_status === 'warning');
        const flagBadge = $('#ljActiveFlagBadge');
        if (hasFail) {
            flagBadge.attr('class', 'ent-badge badge-fail').text('OUT OF RANGE');
        } else if (hasWarn) {
            flagBadge.attr('class', 'ent-badge badge-warn').text('WARNING');
        } else {
            flagBadge.attr('class', 'ent-badge badge-pass').text('IN-CONTROL');
        }

        // Kumpulkan level dinamis (default minimal Level 1 & Level 2 seperti sketsa)
        const levelSet = ['Level 1', 'Level 2'];
        filtered.forEach(function(r) {
            const lvl = String(r.qc_level || 'Level 1').trim();
            if (!levelSet.includes(lvl)) levelSet.push(lvl);
        });

        // Header tabel rekap: No | Tanggal | [Level...] | Flag
        const thead = $('#theadRekapLevel').empty();
        thead.append('<th class="text-center" style="width: 44px;">No</th>');
        thead.append('<th>Tanggal</th>');
        levelSet.forEach(function(lvl) {
            thead.append(`<th class="text-center">${lvl}</th>`);
        });
        thead.append('<th class="text-center">Flag</th>');

        // Kelompokkan per tanggal
        const byDateMap = new Map();
        filtered.forEach(function(r) {
            const dt = String(r.qc_test_date || r.qc_tested_at || '').slice(0, 10);
            if (!dt) return;
            if (!byDateMap.has(dt)) {
                byDateMap.set(dt, { date: dt, levels: {}, statuses: [] });
            }
            const entry = byDateMap.get(dt);
            const lvl = String(r.qc_level || 'Level 1').trim();
            entry.levels[lvl] = r.qc_result_value;
            entry.statuses.push(r.qc_status);
        });

        const tbody = $('#tbodyRekapLevel').empty();
        const dateEntries = Array.from(byDateMap.values()).sort((a, b) => a.date.localeCompare(b.date));

        if (dateEntries.length === 0) {
            tbody.append(`<tr><td colspan="${3 + levelSet.length}" class="text-center text-muted small py-3">Belum ada data QC pada rentang 1 bulan untuk filter ini.</td></tr>`);
        } else {
            dateEntries.forEach(function(entry, i) {
                let rowFlagHtml = '<span class="ent-badge badge-pass">PASS</span>';
                if (entry.statuses.includes('out_of_range')) {
                    rowFlagHtml = '<span class="ent-badge badge-fail">FAIL</span>';
                } else if (entry.statuses.includes('warning')) {
                    rowFlagHtml = '<span class="ent-badge badge-warn">WARN</span>';
                }

                const tr = $('<tr></tr>');
                tr.append(`<td class="text-center font-mono-code fw-bold">${i + 1}</td>`);
                tr.append(`<td class="font-mono-code">${entry.date}</td>`);
                levelSet.forEach(function(lvl) {
                    const val = entry.levels[lvl];
                    tr.append(`<td class="text-center font-mono-code fw-bold">${val !== undefined && val !== null ? val : '-'}</td>`);
                });
                tr.append(`<td class="text-center">${rowFlagHtml}</td>`);
                tbody.append(tr);
            });
        }

        // Render Grafik Levey-Jennings 1 Bulan
        const labels = filtered.map(r => String(r.qc_tested_at || r.qc_test_date || '').slice(5, 16));
        const values = filtered.map(r => parseFloat(r.qc_result_value));

        const refMeanRow = filtered.find(r => r.qc_target_mean !== null && r.qc_target_mean !== '');
        const refMinRow  = filtered.find(r => r.qc_min_limit !== null && r.qc_min_limit !== '');
        const refMaxRow  = filtered.find(r => r.qc_max_limit !== null && r.qc_max_limit !== '');

        const meanVal = refMeanRow ? parseFloat(refMeanRow.qc_target_mean) : (parseFloat($('#qcTargetMean').val()) || null);
        const minVal  = refMinRow ? parseFloat(refMinRow.qc_min_limit) : (parseFloat($('#qcMinLimit').val()) || null);
        const maxVal  = refMaxRow ? parseFloat(refMaxRow.qc_max_limit) : (parseFloat($('#qcMaxLimit').val()) || null);

        const sdCalc = (meanVal !== null && maxVal !== null && maxVal > meanVal)
            ? ((maxVal - meanVal) / 2).toFixed(4)
            : '-';

        $('#ljStatsSummary').text(`Mean: ${meanVal !== null ? meanVal : '-'} | Min: ${minVal !== null ? minVal : '-'} | Max: ${maxVal !== null ? maxVal : '-'} | ±SD: ${sdCalc}`);

        const datasets = [
            {
                label: 'Nilai QC',
                data: values,
                borderColor: '#4f46e5',
                backgroundColor: '#4f46e5',
                tension: 0.25,
                pointRadius: 4
            }
        ];

        if (meanVal !== null && !isNaN(meanVal)) {
            datasets.push({
                label: 'Mean',
                data: labels.map(() => meanVal),
                borderColor: '#10b981',
                borderDash: [5, 5],
                pointRadius: 0
            });
        }
        if (maxVal !== null && !isNaN(maxVal)) {
            datasets.push({
                label: 'Batas Atas (Max)',
                data: labels.map(() => maxVal),
                borderColor: '#f43f5e',
                borderDash: [3, 3],
                pointRadius: 0
            });
        }
        if (minVal !== null && !isNaN(minVal)) {
            datasets.push({
                label: 'Batas Bawah (Min)',
                data: labels.map(() => minVal),
                borderColor: '#f43f5e',
                borderDash: [3, 3],
                pointRadius: 0
            });
        }

        const ctx = document.getElementById('leveyJenningsChart').getContext('2d');
        if (ljChartInstance) {
            ljChartInstance.destroy();
        }
        ljChartInstance = new Chart(ctx, {
            type: 'line',
            data: { labels: labels, datasets: datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    }

    function focusQcResultRow(row) {
        if (!row) return;
        $('#qcParameterCode').val(row.qc_parameter_code || '');
        $('#qcParameterName').val(row.qc_parameter_name || '');
        $('#qcLevel').val(row.qc_level || 'Level 1');
        $('#qcLotNumber').val(row.qc_lot_number || '');
        $('#qcUnit').val(row.qc_unit || '');
        if (row.qc_target_mean !== null) $('#qcTargetMean').val(row.qc_target_mean);
        if (row.qc_min_limit !== null) $('#qcMinLimit').val(row.qc_min_limit);
        if (row.qc_max_limit !== null) $('#qcMaxLimit').val(row.qc_max_limit);
        if (row.qc_instrument_name) $('#qcInstrumentName').val(row.qc_instrument_name);

        evaluatePreview();
        renderLeveyJenningsAndRekap(row.qc_parameter_code, row.qc_parameter_name, row.qc_instrument_name);

        document.getElementById('sectionLeveyJennings').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function setQcInputMode(mode) {
        $('#qcInputMode').val(mode);
        if (mode === 'auto_alat') {
            $('#btnModeAutoAlat').removeClass('btn-outline-primary').addClass('ent-btn-primary');
            $('#btnModeManual').removeClass('ent-btn-primary').addClass('btn-outline-primary');
            $('#panelAutoAlat').removeClass('d-none');
            $('#qcResultValue').prop('required', false);
            $('#qcTestedAt').prop('required', false);
            $('#reqResultVal, #reqTestedAt').addClass('d-none');
            loadAlatResults();
        } else {
            $('#btnModeManual').removeClass('btn-outline-primary').addClass('ent-btn-primary');
            $('#btnModeAutoAlat').removeClass('ent-btn-primary').addClass('btn-outline-primary');
            $('#panelAutoAlat').addClass('d-none');
            $('#qcIdAlatHasil').val('');
            $('#qcResultValue').prop('required', true);
            $('#qcTestedAt').prop('required', true);
            $('#reqResultVal, #reqTestedAt').removeClass('d-none');
        }
    }

    function loadAlatResults() {
        const labCode = $('#qcLabCode').val();
        const paramCode = $('#qcParameterCode').val();
        const lotNumber = $('#qcLotNumber').val();
        const testDate = $('#filterTestDate').val();

        $('#selectHasilAlat').html('<option value="">-- Memuat data hasil alat... --</option>');

        $.get("{{ route('menu_qc_lab_alat_hasil', ['akses' => $akses, 'id' => $code]) }}", {
            lab_code: labCode,
            parameter_code: paramCode,
            lot_number: lotNumber,
            test_date: testDate
        }, function(res) {
            cachedAlatRows = res.data || [];
            const sel = $('#selectHasilAlat');
            sel.html('<option value="">-- Pilih baris hasil dari alat --</option>');

            if (!cachedAlatRows.length) {
                sel.append('<option value="" disabled>Tidak ada hasil alat pending sesuai filter</option>');
                $('#infoHasilAlatTerpilih').text('0 baris ditemukan');
                return;
            }

            $('#infoHasilAlatTerpilih').text(cachedAlatRows.length + ' baris alat tersedia');
            cachedAlatRows.forEach(function(item) {
                sel.append(`
                    <option value="${item.id_alat_hasil}">
                        [${item.measured_at}] ${item.instrument_name} — ${item.parameter_code} (Lot: ${item.lot_number || '-'}) = ${item.result_value} ${item.unit || ''}
                    </option>
                `);
            });
        });
    }

    $(document).ready(function() {
        new DataTable('#tableHasilQc', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode / parameter / lot...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
            }
        });

        populateInstrumentsForLab($('#qcLabCode').val());
        renderLeveyJenningsAndRekap();

        $('#qcInstrumentSelect').on('change', function() {
            const inst = $(this).find(':selected').data('inst');
            if (inst && inst.instrument_name) {
                $('#qcInstrumentName').val(inst.instrument_name);
            }
            populateExaminations($('#qcLabCode').val(), inst || null);
            renderLeveyJenningsAndRekap($('#qcParameterCode').val(), $('#qcParameterName').val(), inst ? inst.instrument_name : '');
        });

        $('#qcExaminationSelect').on('change', function() {
            const exam = $(this).find(':selected').data('exam');
            applyExaminationData(exam, true);
        });

        $('#btnCariDataAlat').on('click', loadAlatResults);

        $('#selectHasilAlat').on('change', function() {
            const idAlat = $(this).val();
            const found = cachedAlatRows.find(r => String(r.id_alat_hasil) === String(idAlat));
            if (!found) {
                $('#qcIdAlatHasil').val('');
                return;
            }

            $('#qcIdAlatHasil').val(found.id_alat_hasil);
            $('#qcResultValue').val(found.result_value);
            if (found.instrument_name) $('#qcInstrumentName').val(found.instrument_name);
            if (found.unit) $('#qcUnit').val(found.unit);
            if (found.measured_at) {
                $('#qcTestedAt').val(String(found.measured_at).replace(' ', 'T').slice(0, 16));
            }
            $('#infoHasilAlatTerpilih').text('Dipilih: ' + found.result_value + ' ' + (found.unit || '') + ' (' + found.instrument_name + ')');
            evaluatePreview();
        });

        $('#qcLabCode').on('change', function() {
            const labCode = $(this).val();
            $('#activeLabBadge').text(labCode || 'PILIH LAB');
            populateInstrumentsForLab(labCode);

            if ($('#qcInputMode').val() === 'auto_alat') {
                loadAlatResults();
            }
        });

        $('#qcResultValue, #qcMinLimit, #qcMaxLimit').on('input', evaluatePreview);

        function evaluatePreview() {
            const val = parseFloat($('#qcResultValue').val());
            const min = parseFloat($('#qcMinLimit').val());
            const max = parseFloat($('#qcMaxLimit').val());
            const badge = $('#qcPreviewBadge');

            if (isNaN(val)) {
                badge.attr('class', 'ent-badge badge-pass').text('Menunggu');
                return;
            }

            if (!isNaN(min) && !isNaN(max) && (val < min || val > max)) {
                badge.attr('class', 'ent-badge badge-fail').text('Out of Range');
            } else {
                badge.attr('class', 'ent-badge badge-pass').text('Pass');
            }
        }

        $('#formQcHasilLab').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btnSimpanQc');
            btn.prop('disabled', true);

            $.ajax({
                url: "{{ route('menu_qc_lab_hasil_store', ['akses' => $akses, 'id' => $code]) }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    btn.prop('disabled', false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan!',
                        text: res.message + ' (' + res.qc_hasil_code + ')',
                        timer: 1600,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "{{ route('menu_qc_lab_hasil', ['akses' => $akses, 'id' => $code]) }}"
                            + "?lab_code=" + encodeURIComponent($('#qcLabCode').val())
                            + "&test_date=" + encodeURIComponent($('#filterTestDate').val());
                    });
                },
                error: function(xhr) {
                    btn.prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: xhr.responseJSON?.message || 'Periksa kembali inputan hasil QC.'
                    });
                }
            });
        });
    });
</script>
@endsection
