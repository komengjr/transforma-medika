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

    .chart-panel {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 14px;
        height: 100%;
        background-color: var(--bs-body-bg, var(--ent-surface));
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
</style>
@endsection

@section('content')
@php
    $labsCollection      = collect($labs ?? []);
    $resultsCollection   = collect($dailyResults ?? []);
    $worklistCollection  = collect($dailyWorklists ?? []);
    $summariesCollection = collect($labSummaries ?? []);
    $activeDate          = $testDate ?? date('Y-m-d');
    $activeLabFilter     = strtoupper(trim((string) ($selectedLabCode ?? '')));
    $openInvCount        = (int) ($openInvestigations ?? 0);

    $totalLabsCount = $labsCollection->count();
    $labsSubmitted  = $summariesCollection->where('res_count', '>', 0)->count();

    $passCount    = $resultsCollection->where('qc_status', 'pass')->count();
    $warnCount    = $resultsCollection->where('qc_status', 'warning')->count();
    $failCount    = $resultsCollection->where('qc_status', 'out_of_range')->count();
    $alertCount   = $warnCount + $failCount;
    $pendingCount = $worklistCollection->whereNotIn('qc_worklist_status', ['completed', 'done', 'verified'])->count();
@endphp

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
                                    Modul: {{ strtoupper($code) }} &bull; {{ \Carbon\Carbon::parse($activeDate)->format('d-m-Y') }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Dashboard Quality Control <span class="fw-normal" style="color: #cbd5e1;">Laboratorium</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pantau kepatuhan input QC tiap lab, status worklist, investigasi terbuka, dan rekap hasil QC harian.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ url('dashboard/qc-lab') }}" class="btn btn-outline-light btn-sm ent-btn px-3 py-2">
                            <i class="fas fa-rotate-left me-1"></i> Hari Ini
                        </a>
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
            <div class="fw-bold font-mono-code fs-5 text-primary" id="kpiTotalLab">{{ $totalLabsCount }} Lab</div>
            <div class="text-muted" style="font-size: 0.72rem;">{{ $labsSubmitted }} lab memiliki hasil QC pada {{ $activeDate }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> QC In-Control (Pass)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success" id="kpiPass">{{ $passCount }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Dalam batas rentang kontrol</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> Warning / Out-of-Range
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning" id="kpiAlert">{{ $alertCount }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Warning: {{ $warnCount }} &bull; Out of Range: {{ $failCount }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-hourglass-half text-info me-1"></i> Worklist Pending / Inv. Open
            </div>
            <div class="fw-bold font-mono-code fs-5 text-info" id="kpiPending">{{ $pendingCount }} / {{ $openInvCount }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">WL belum selesai &bull; Investigasi belum ditutup</div>
        </div>
    </div>
</div>

<!-- 3. GRAFIK MONITORING KONTROL MUTU ANTAR LAB -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-chart-column text-primary"></i>
            <h6 class="mb-0 fw-bold">Grafik Kepatuhan &amp; Status QC Antar Lab</h6>
        </div>
        <span class="ent-badge badge-pass">DATA DB</span>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="chart-panel">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold small">Persentase Pass QC 7 Hari Terakhir (%)</div>
                        <small class="text-muted font-mono-code">s/d {{ $activeDate }}</small>
                    </div>
                    <div style="position: relative; height: 220px; width: 100%;">
                        <canvas id="qcComplianceTrendChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-panel">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold small">Distribusi Status Hasil QC</div>
                        <small class="text-muted font-mono-code">{{ $activeDate }}</small>
                    </div>
                    <div style="position: relative; height: 220px; width: 100%;">
                        <canvas id="qcStatusDonutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. FILTER & STATUS PENGISIAN TIAP LAB -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-filter text-primary"></i>
            <div>
                <h6 class="mb-0 fw-bold">Filter &amp; Status Pengisian QC Per Lab</h6>
                <small class="text-muted" style="font-size: 0.72rem;">Sumber data: <code>qc_lab_master</code>, <code>qc_worklist</code>, dan <code>qc_hasil_lab</code></small>
            </div>
        </div>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ url()->current() }}" class="row g-3 mb-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Pilih Laboratorium</label>
                <select name="lab_code" id="filterLab" class="form-select">
                    <option value="">-- Semua Laboratorium Diizinkan --</option>
                    @foreach($labsCollection as $lab)
                        <option value="{{ $lab->qc_lab_code }}" {{ $activeLabFilter === strtoupper(trim((string) $lab->qc_lab_code)) ? 'selected' : '' }}>
                            {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status QC (Tabel)</label>
                <select id="filterStatusQc" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="Pass">Pass</option>
                    <option value="Warning">Warning</option>
                    <option value="Out of Range">Out of Range</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Pemeriksaan</label>
                <input type="date" name="test_date" id="filterTanggal" class="form-control font-mono-code" value="{{ $activeDate }}">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                    <i class="fas fa-filter me-1"></i> Terapkan
                </button>
            </div>
        </form>

        <!-- Ringkasan Status Pengisian Per Lab dari DB -->
        <div class="row g-2">
            @forelse($summariesCollection as $sum)
                @php
                    if ($sum['has_fail']) {
                        $sumBadge = 'badge-fail';
                    } elseif ($sum['has_warn']) {
                        $sumBadge = 'badge-warn';
                    } elseif ($sum['res_count'] > 0) {
                        $sumBadge = 'badge-pass';
                    } else {
                        $sumBadge = 'badge-pending';
                    }

                    $counterText = $sum['wl_total'] > 0
                        ? $sum['wl_done'] . '/' . $sum['wl_total'] . ' WL'
                        : $sum['res_count'] . ' Hasil';
                @endphp
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="p-2 rounded-3 border h-100 d-flex flex-column justify-content-between" style="border-color: var(--ent-grid-border) !important;">
                        <div class="fw-bold small text-truncate" title="{{ $sum['qc_lab_name'] }}">{{ $sum['qc_lab_name'] }}</div>
                        <div class="d-flex justify-content-between align-items-center mt-1 gap-1">
                            <span class="ent-badge {{ $sumBadge }}">{{ $counterText }}</span>
                            <span class="text-muted font-mono-code" style="font-size: 0.68rem;">{{ $sum['qc_lab_code'] }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-muted small">Belum ada data laboratorium terdaftar pada <code>qc_lab_master</code> / <code>qc_lab_akses</code>.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- 5. TABEL REKAP HASIL QUALITY CONTROL ANTAR LAB -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Rekapitulasi Hasil Quality Control ({{ $activeDate }})</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $resultsCollection->count() }} DATA</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableQcMultiLab" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Laboratorium</th>
                        <th>Parameter / Lot Kontrol</th>
                        <th class="text-center">Target &amp; Rentang</th>
                        <th class="text-center">Hasil QC</th>
                        <th class="text-center">Status QC</th>
                        <th>Petugas &amp; Waktu</th>
                        <th class="text-center">Kode Hasil</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resultsCollection as $idx => $row)
                        @php
                            if ($row->qc_status === 'pass') {
                                $badgeClass = 'badge-pass';
                                $statusLabel = 'Pass';
                                $valClass = 'text-success';
                            } elseif ($row->qc_status === 'warning') {
                                $badgeClass = 'badge-warn';
                                $statusLabel = 'Warning';
                                $valClass = 'text-warning';
                            } else {
                                $badgeClass = 'badge-fail';
                                $statusLabel = 'Out of Range';
                                $valClass = 'text-danger';
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold">{{ $row->qc_lab_name ?? $row->qc_lab_code }}</div>
                                <small class="text-muted font-mono-code">{{ $row->qc_lab_code }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $row->qc_parameter_name }} ({{ $row->qc_level }})</div>
                                <small class="text-muted font-mono-code">Lot: {{ $row->qc_lot_number }} &bull; {{ $row->qc_parameter_code }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <div>Mean: <strong>{{ $row->qc_target_mean ?? '-' }}</strong> {{ $row->qc_unit }}</div>
                                <small class="text-muted">Range: {{ $row->qc_min_limit ?? '-' }} - {{ $row->qc_max_limit ?? '-' }}</small>
                            </td>
                            <td class="text-center font-mono-code fw-bold {{ $valClass }}">
                                {{ (float) $row->qc_result_value }} {{ $row->qc_unit }}
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $row->qc_input_by_name ?: $row->qc_input_by_userid }}</div>
                                <small class="text-muted font-mono-code">{{ $row->qc_tested_at }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <span class="fw-semibold">{{ $row->qc_hasil_code }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Belum ada data</td>
                            <td class="text-muted small">Belum ada hasil QC pada <code>qc_hasil_lab</code> untuk tanggal {{ $activeDate }}.</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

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

    $.fn.dataTable.ext.search.push(function(settings, data) {
        if (settings.nTable.id !== 'tableQcMultiLab') return true;
        const selectedStatus = ($('#filterStatusQc').val() || '').trim().toLowerCase();
        const statusText     = (data[5] || '').toLowerCase();
        if (selectedStatus && !statusText.includes(selectedStatus)) return false;
        return true;
    });

    $('#filterStatusQc').on('change', function() {
        qcTable.draw();
    });

    const trendLabels     = @json($trendLabels ?? []);
    const trendCompliance = @json($trendCompliance ?? []);

    new Chart(document.getElementById('qcComplianceTrendChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Persentase Pass (%)',
                data: trendCompliance,
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.14)',
                fill: true,
                tension: 0.3,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { min: 0, max: 100 }
            }
        }
    });

    new Chart(document.getElementById('qcStatusDonutChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Pass', 'Warning', 'Out of Range', 'Worklist Pending'],
            datasets: [{
                data: [{{ $passCount }}, {{ $warnCount }}, {{ $failCount }}, {{ $pendingCount }}],
                backgroundColor: ['#10b981', '#f59e0b', '#f43f5e', '#818cf8'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endsection
