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
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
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
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .kpi-tile:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.14);
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.8rem;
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

    .badge-pending {
        background-color: rgba(99, 102, 241, 0.15) !important;
        color: #818cf8 !important;
        border: 1px solid rgba(99, 102, 241, 0.35);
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
        letter-spacing: 0.03em;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 18px !important;
    }

    .table-custom tbody tr {
        transition: background-color 0.15s ease;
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
<!-- 1. BANNER HEADER QUALITY CONTROL MULTI-LAB -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-flask-vial position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-microscope fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-check-double me-1"></i> MULTI-LAB QUALITY CONTROL
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Monitoring Kontrol Mutu Antar Laboratorium &bull; {{ date('d-m-Y') }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Dashboard Quality Control <span class="fw-normal" style="color: #cbd5e1;">Laboratorium</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pantau kepatuhan input QC tiap lab, nilai kontrol, deviasi (SD/CV%), serta pengisian hasil QC harian.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <button type="button" class="btn ent-btn ent-btn-primary px-4 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalInputQc" onclick="openQcModal()">
                            <i class="fas fa-plus-circle me-1"></i> Input Hasil QC
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI RINGKASAN QC ANTAR LAB -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-hospital text-primary me-1"></i> Total Lab Terdaftar
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary" id="kpiTotalLab">6 Lab</div>
            <div class="text-muted" style="font-size: 0.72rem;">5 Lab sudah submit hari ini</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> QC In-Control (Pass)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success" id="kpiPass">14</div>
            <div class="text-muted" style="font-size: 0.72rem;">Dalam batas rentang kontrol</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> Warning / Out-of-Range
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning" id="kpiAlert">3</div>
            <div class="text-muted" style="font-size: 0.72rem;">Perlu verifikasi / kalibrasi ulang</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-hourglass-half text-info me-1"></i> Belum Diisi Lab
            </div>
            <div class="fw-bold font-mono-code fs-5 text-info" id="kpiPending">2</div>
            <div class="text-muted" style="font-size: 0.72rem;">Menunggu input petugas lab</div>
        </div>
    </div>
</div>

<!-- 3. FILTER & STATUS PENGISIAN TIAP LAB -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-filter text-primary"></i>
            <div>
                <h6 class="mb-0 fw-bold">Filter &amp; Kepatuhan Input QC Per Lab</h6>
                <small class="text-muted" style="font-size: 0.72rem;">Saring data berdasarkan unit laboratorium, tanggal, atau status hasil QC</small>
            </div>
        </div>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Pilih Laboratorium</label>
                <select id="filterLab" class="form-select">
                    <option value="">-- Semua Laboratorium --</option>
                    <option value="Lab Pontianak Pusat">Lab Pontianak Pusat</option>
                    <option value="Lab Kubu Raya">Lab Kubu Raya</option>
                    <option value="Lab Singkawang">Lab Singkawang</option>
                    <option value="Lab Ketapang">Lab Ketapang</option>
                    <option value="Lab Sintang">Lab Sintang</option>
                    <option value="Lab Mempawah">Lab Mempawah</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status QC</label>
                <select id="filterStatusQc" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="Pass">In-Control (Pass)</option>
                    <option value="Warning">Warning</option>
                    <option value="Out of Range">Out of Range</option>
                    <option value="Belum Diisi">Belum Diisi</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Pemeriksaan</label>
                <input type="date" id="filterTanggal" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
        </div>

        <!-- Ringkasan Status Pengisian Per Lab -->
        <div class="row g-2">
            <div class="col-6 col-md-4 col-xl-2">
                <div class="p-2 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                    <div class="fw-bold small text-truncate">Lab Pontianak Pusat</div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="ent-badge badge-pass">3/3 Terisi</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalInputQc"
                            onclick="openQcModal('Lab Pontianak Pusat')">Isi</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="p-2 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                    <div class="fw-bold small text-truncate">Lab Kubu Raya</div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="ent-badge badge-pass">3/3 Terisi</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalInputQc"
                            onclick="openQcModal('Lab Kubu Raya')">Isi</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="p-2 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                    <div class="fw-bold small text-truncate">Lab Singkawang</div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="ent-badge badge-warn">2/3 Terisi</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalInputQc"
                            onclick="openQcModal('Lab Singkawang')">Isi</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="p-2 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                    <div class="fw-bold small text-truncate">Lab Ketapang</div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="ent-badge badge-pass">3/3 Terisi</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalInputQc"
                            onclick="openQcModal('Lab Ketapang')">Isi</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="p-2 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                    <div class="fw-bold small text-truncate">Lab Sintang</div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="ent-badge badge-fail">1/3 Terisi</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalInputQc"
                            onclick="openQcModal('Lab Sintang')">Isi</button>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="p-2 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                    <div class="fw-bold small text-truncate">Lab Mempawah</div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <span class="ent-badge badge-pending">2/3 Terisi</span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalInputQc"
                            onclick="openQcModal('Lab Mempawah')">Isi</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. TABEL REKAP HASIL QUALITY CONTROL ANTAR LAB -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Rekapitulasi Hasil Quality Control Per Lab</h6>
        </div>
        <span class="ent-badge badge-pass">LIVE MONITORING</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableQcMultiLab" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Laboratorium</th>
                        <th>Parameter / Lot Kontrol</th>
                        <th>Target &amp; Rentang</th>
                        <th class="text-center">Hasil QC</th>
                        <th class="text-center">Status QC</th>
                        <th>Petugas &amp; Waktu</th>
                        <th class="text-center" style="width: 115px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center font-mono-code fw-bold">1</td>
                        <td>
                            <div class="fw-bold">Lab Pontianak Pusat</div>
                            <small class="text-muted font-mono-code">LAB-PTK-01</small>
                        </td>
                        <td>
                            <div class="fw-semibold">Glukosa Darah (Level 1)</div>
                            <small class="text-muted font-mono-code">Lot: GLC-2612A</small>
                        </td>
                        <td class="font-mono-code">
                            <div>Target: <strong>95.0</strong> mg/dL</div>
                            <small class="text-muted">Range: 88.0 - 102.0</small>
                        </td>
                        <td class="text-center font-mono-code fw-bold text-success">94.8 mg/dL</td>
                        <td class="text-center"><span class="ent-badge badge-pass">Pass</span></td>
                        <td>
                            <div class="fw-semibold">Analis Rina</div>
                            <small class="text-muted font-mono-code">05-12-2026 07:45</small>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm ent-btn ent-btn-primary py-1 px-2.5"
                                data-bs-toggle="modal" data-bs-target="#modalInputQc"
                                onclick="openQcModal('Lab Pontianak Pusat', 'Glukosa Darah (Level 1)')">
                                <i class="fas fa-pen me-1"></i> Input QC
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center font-mono-code fw-bold">2</td>
                        <td>
                            <div class="fw-bold">Lab Kubu Raya</div>
                            <small class="text-muted font-mono-code">LAB-KBR-02</small>
                        </td>
                        <td>
                            <div class="fw-semibold">Kolesterol Total (Level 2)</div>
                            <small class="text-muted font-mono-code">Lot: CHL-2612B</small>
                        </td>
                        <td class="font-mono-code">
                            <div>Target: <strong>180.0</strong> mg/dL</div>
                            <small class="text-muted">Range: 165.0 - 195.0</small>
                        </td>
                        <td class="text-center font-mono-code fw-bold text-success">179.2 mg/dL</td>
                        <td class="text-center"><span class="ent-badge badge-pass">Pass</span></td>
                        <td>
                            <div class="fw-semibold">Analis Dimas</div>
                            <small class="text-muted font-mono-code">05-12-2026 08:10</small>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm ent-btn ent-btn-primary py-1 px-2.5"
                                data-bs-toggle="modal" data-bs-target="#modalInputQc"
                                onclick="openQcModal('Lab Kubu Raya', 'Kolesterol Total (Level 2)')">
                                <i class="fas fa-pen me-1"></i> Input QC
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center font-mono-code fw-bold">3</td>
                        <td>
                            <div class="fw-bold">Lab Singkawang</div>
                            <small class="text-muted font-mono-code">LAB-SKW-03</small>
                        </td>
                        <td>
                            <div class="fw-semibold">HbA1c (Level 1)</div>
                            <small class="text-muted font-mono-code">Lot: HBA-2611C</small>
                        </td>
                        <td class="font-mono-code">
                            <div>Target: <strong>5.6</strong> %</div>
                            <small class="text-muted">Range: 5.1 - 6.1</small>
                        </td>
                        <td class="text-center font-mono-code fw-bold text-warning">6.0 %</td>
                        <td class="text-center"><span class="ent-badge badge-warn">Warning</span></td>
                        <td>
                            <div class="fw-semibold">Analis Tari</div>
                            <small class="text-muted font-mono-code">05-12-2026 08:30</small>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm ent-btn ent-btn-primary py-1 px-2.5"
                                data-bs-toggle="modal" data-bs-target="#modalInputQc"
                                onclick="openQcModal('Lab Singkawang', 'HbA1c (Level 1)')">
                                <i class="fas fa-pen me-1"></i> Input QC
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center font-mono-code fw-bold">4</td>
                        <td>
                            <div class="fw-bold">Lab Sintang</div>
                            <small class="text-muted font-mono-code">LAB-STG-05</small>
                        </td>
                        <td>
                            <div class="fw-semibold">Asam Urat (Level 2)</div>
                            <small class="text-muted font-mono-code">Lot: URA-2612A</small>
                        </td>
                        <td class="font-mono-code">
                            <div>Target: <strong>6.2</strong> mg/dL</div>
                            <small class="text-muted">Range: 5.5 - 6.9</small>
                        </td>
                        <td class="text-center font-mono-code fw-bold text-danger">7.4 mg/dL</td>
                        <td class="text-center"><span class="ent-badge badge-fail">Out of Range</span></td>
                        <td>
                            <div class="fw-semibold">Analis Hendra</div>
                            <small class="text-muted font-mono-code">05-12-2026 09:05</small>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm ent-btn ent-btn-primary py-1 px-2.5"
                                data-bs-toggle="modal" data-bs-target="#modalInputQc"
                                onclick="openQcModal('Lab Sintang', 'Asam Urat (Level 2)')">
                                <i class="fas fa-pen me-1"></i> Input QC
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center font-mono-code fw-bold">5</td>
                        <td>
                            <div class="fw-bold">Lab Mempawah</div>
                            <small class="text-muted font-mono-code">LAB-MPW-06</small>
                        </td>
                        <td>
                            <div class="fw-semibold">Trigliserida (Level 1)</div>
                            <small class="text-muted font-mono-code">Lot: TRG-2612D</small>
                        </td>
                        <td class="font-mono-code">
                            <div>Target: <strong>120.0</strong> mg/dL</div>
                            <small class="text-muted">Range: 105.0 - 135.0</small>
                        </td>
                        <td class="text-center text-muted font-mono-code">-</td>
                        <td class="text-center"><span class="ent-badge badge-pending">Belum Diisi</span></td>
                        <td>
                            <div class="text-muted fst-italic">Menunggu input</div>
                            <small class="text-muted font-mono-code">-</small>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm ent-btn ent-btn-primary py-1 px-2.5"
                                data-bs-toggle="modal" data-bs-target="#modalInputQc"
                                onclick="openQcModal('Lab Mempawah', 'Trigliserida (Level 1)')">
                                <i class="fas fa-pen me-1"></i> Input QC
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORM INPUT HASIL QUALITY CONTROL (UNTUK TIAP LAB) -->
<div class="modal fade" id="modalInputQc" tabindex="-1" aria-labelledby="modalInputQcLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white" id="modalInputQcLabel">
                    <i class="fas fa-vial-circle-check me-2 text-info"></i>Input Hasil Quality Control Lab
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formInputQc">
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Laboratorium Pengisi</label>
                            <select id="qcLabSelect" class="form-select" required>
                                <option value="Lab Pontianak Pusat">Lab Pontianak Pusat</option>
                                <option value="Lab Kubu Raya">Lab Kubu Raya</option>
                                <option value="Lab Singkawang">Lab Singkawang</option>
                                <option value="Lab Ketapang">Lab Ketapang</option>
                                <option value="Lab Sintang">Lab Sintang</option>
                                <option value="Lab Mempawah">Lab Mempawah</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Parameter Pemeriksaan</label>
                            <select id="qcParameterSelect" class="form-select" required>
                                <option value="Glukosa Darah (Level 1)">Glukosa Darah (Level 1)</option>
                                <option value="Kolesterol Total (Level 2)">Kolesterol Total (Level 2)</option>
                                <option value="HbA1c (Level 1)">HbA1c (Level 1)</option>
                                <option value="Asam Urat (Level 2)">Asam Urat (Level 2)</option>
                                <option value="Trigliserida (Level 1)">Trigliserida (Level 1)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Nomor Lot Kontrol</label>
                            <input type="text" id="qcLotInput" class="form-control font-mono-code" placeholder="Contoh: GLC-2612A" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Nilai Hasil QC</label>
                            <input type="number" step="0.01" id="qcNilaiInput" class="form-control font-mono-code" placeholder="0.00" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Status Evaluasi</label>
                            <select id="qcStatusSelect" class="form-select" required>
                                <option value="Pass">Pass (In-Control)</option>
                                <option value="Warning">Warning</option>
                                <option value="Out of Range">Out of Range</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Nama Analis / Petugas</label>
                            <input type="text" id="qcPetugasInput" class="form-control" placeholder="Nama petugas lab">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Waktu Pemeriksaan</label>
                            <input type="datetime-local" id="qcWaktuInput" class="form-control font-mono-code" value="{{ date('Y-m-d\TH:i') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Catatan / Tindakan Korektif</label>
                            <textarea id="qcCatatanInput" rows="2" class="form-control" placeholder="Tuliskan catatan kontrol atau tindakan korektif jika di luar rentang..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Hasil QC
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const qcTable = new DataTable('#tableQcMultiLab', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari lab / parameter / lot...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
        }
    });

    function openQcModal(labName = '', parameterName = '') {
        if (labName) {
            document.getElementById('qcLabSelect').value = labName;
        }
        if (parameterName) {
            document.getElementById('qcParameterSelect').value = parameterName;
        }
    }

    document.getElementById('formInputQc').addEventListener('submit', function(e) {
        e.preventDefault();
        const lab = document.getElementById('qcLabSelect').value;
        const param = document.getElementById('qcParameterSelect').value;
        const nilai = document.getElementById('qcNilaiInput').value;

        Swal.fire({
            icon: 'success',
            title: 'Tampilan Form Siap',
            html: `Data QC untuk <strong>${lab}</strong> (${param}: <strong>${nilai}</strong>) siap dihubungkan ke endpoint backend.`,
            confirmButtonColor: '#4f46e5'
        });

        const modalEl = document.getElementById('modalInputQc');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) {
            modalInstance.hide();
        }
    });
</script>
@endsection
