@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ss-teal: #0d9488;
        --ss-teal-dark: #0f766e;
        --ss-border: rgba(13, 148, 136, 0.26);
        --ss-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ss-surface: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ss-banner {
        background: linear-gradient(135deg, #042f2e 0%, #115e59 55%, #0d9488 100%);
        border: 1px solid rgba(45, 212, 191, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(4, 47, 46, 0.25);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ss-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        color: #ffffff;
    }

    .ss-card {
        border: 1px solid var(--ss-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.07);
        overflow: hidden;
    }

    .ss-card > .card-header {
        border-bottom: 1px solid var(--ss-border) !important;
    }

    .ss-surface {
        background-color: var(--bs-body-bg, var(--ss-surface));
    }

    .kpi-tile {
        border: 1px solid var(--ss-border);
        border-radius: 14px;
        padding: 14px 16px;
        height: 100%;
        background-color: var(--bs-body-bg, var(--ss-surface));
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .kpi-tile:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.12);
    }

    .ss-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .badge-ok {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-wait {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-err {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .ss-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        font-size: 0.8rem;
        transition: all 0.18s ease;
    }

    .ss-btn-primary {
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        border: none;
        color: #ffffff;
    }

    .ss-btn-primary:hover {
        color: #ffffff;
        filter: brightness(1.06);
    }

    .form-control,
    .form-select {
        border: 1px solid var(--ss-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        font-size: 0.82rem !important;
        min-height: 38px;
    }

    .table-ss {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-ss thead th {
        background-color: rgba(13, 148, 136, 0.11) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ss-border) !important;
        border-bottom: 2px solid rgba(13, 148, 136, 0.45) !important;
        padding: 10px;
    }

    .table-ss td {
        border: 1px solid var(--ss-border) !important;
        padding: 9px 10px;
        vertical-align: middle;
        font-size: 0.8rem;
    }
</style>
@endsection

@section('content')
@php
    $envMode       = strtoupper($activeConfig->ss_environment ?? 'BELUM DIATUR');
    $orgIhsId      = $activeConfig->ss_organization_id ?? '-';
    $tokenValid    = !empty($activeConfig->ss_access_token)
                     && !empty($activeConfig->ss_token_expired_at)
                     && \Carbon\Carbon::parse($activeConfig->ss_token_expired_at)->isFuture();
    $syncRate      = $totalEncounter > 0 ? round(($syncedEncounter / $totalEncounter) * 100, 1) : 0;
@endphp

<!-- 1. BANNER HEADER SATUSEHAT -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ss-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-heart-pulse position-absolute text-white" style="font-size: 9rem; right: -14px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ss-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fas fa-network-wired fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ss-badge" style="background: rgba(45, 212, 191, 0.22); border: 1px solid rgba(45, 212, 191, 0.5); color: #99f6e4;">
                                    <i class="fas fa-shield-halved me-1"></i> FHIR R4 &bull; {{ $envMode }}
                                </span>
                                <span class="font-mono-code" style="color: #ccfbf1; font-size: 0.75rem;">
                                    Org ID: {{ $orgIhsId }} &bull; Token: {{ $tokenValid ? 'AKTIF' : 'PERLU REFRESH' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold text-white">
                                Dashboard Integrasi <span class="fw-normal" style="color: #ccfbf1;">SATUSEHAT Kemenkes</span>
                            </h4>
                            <p class="mb-0 small" style="color: #ccfbf1;">
                                Monitoring sinkronisasi Encounter, Resource Klinis (ICD-10, LOINC, KFA), Mapping Master IHS, dan Antrean API.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ url()->current() }}" class="btn btn-outline-light btn-sm ss-btn px-3 py-2">
                            <i class="fas fa-rotate me-1"></i> Refresh Status
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI STATUS PENGIRIMAN ENCOUNTER -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-hospital-user text-primary me-1"></i> Total Encounter ({{ $filterDate }})
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($totalEncounter) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Rasio Terkirim: <strong>{{ $syncRate }}%</strong></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-check text-success me-1"></i> Berhasil Terkirim (200/201)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($syncedEncounter) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Memiliki <code>ihs_encounter_id</code></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-clock text-warning me-1"></i> Antrean / Belum Dikirim
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($pendingEncounter) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Menunggu worker <code>ss_sync_queue</code></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-exclamation text-danger me-1"></i> Gagal / Ditolak Validasi
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ number_format($failedEncounter) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Periksa <code>ss_api_log</code> &amp; mapping NIK</div>
        </div>
    </div>
</div>

<!-- 3. GRAFIK TREN & KESIAPAN MAPPING MASTER IHS -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="ss-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center ss-surface">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-chart-area text-success"></i>
                    <h6 class="mb-0 fw-bold">Tren Pengiriman Encounter 7 Hari Terakhir</h6>
                </div>
                <span class="ss-badge badge-ok">FHIR R4</span>
            </div>
            <div class="card-body p-3 p-md-4 ss-surface">
                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="ssTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ss-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center ss-surface">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-link text-primary"></i>
                    <h6 class="mb-0 fw-bold">Master Belum Ter-Mapping</h6>
                </div>
                <span class="ss-badge badge-wait">PRASYARAT</span>
            </div>
            <div class="card-body p-3 p-md-4 ss-surface d-flex flex-column justify-content-between gap-2">
                <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="border-color: var(--ss-border) !important;">
                    <div>
                        <div class="fw-bold small">Organisasi / Unit (<code>ss_organization</code>)</div>
                        <small class="text-muted">Belum memiliki IHS Organization ID</small>
                    </div>
                    <span class="ss-badge {{ $unmappedStats['org'] > 0 ? 'badge-wait' : 'badge-ok' }}">{{ $unmappedStats['org'] }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="border-color: var(--ss-border) !important;">
                    <div>
                        <div class="fw-bold small">Lokasi / Poli (<code>ss_location</code>)</div>
                        <small class="text-muted">Belum memiliki IHS Location ID</small>
                    </div>
                    <span class="ss-badge {{ $unmappedStats['location'] > 0 ? 'badge-wait' : 'badge-ok' }}">{{ $unmappedStats['location'] }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="border-color: var(--ss-border) !important;">
                    <div>
                        <div class="fw-bold small">Praktisi / Dokter (<code>ss_practitioner</code>)</div>
                        <small class="text-muted">NIK Nakes belum dicocokkan</small>
                    </div>
                    <span class="ss-badge {{ $unmappedStats['practitioner'] > 0 ? 'badge-err' : 'badge-ok' }}">{{ $unmappedStats['practitioner'] }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="border-color: var(--ss-border) !important;">
                    <div>
                        <div class="fw-bold small">Pasien (<code>ss_patient</code>)</div>
                        <small class="text-muted">NIK Pasien belum tervalidasi IHS</small>
                    </div>
                    <span class="ss-badge {{ $unmappedStats['patient'] > 0 ? 'badge-wait' : 'badge-ok' }}">{{ $unmappedStats['patient'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. FILTER & REKAP RESOURCE KLINIS -->
<div class="ss-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-filter text-primary"></i>
            <h6 class="mb-0 fw-bold">Filter Monitoring &amp; Rekap Resource Klinis (<code>ss_clinical_resource</code>)</h6>
        </div>
    </div>
    <div class="card-body p-3 p-md-4 ss-surface">
        <form method="GET" action="{{ url()->current() }}" class="row g-3 mb-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Faskes / Cabang</label>
                <select name="faskes_code" class="form-select">
                    <option value="">-- Semua Faskes Terdaftar --</option>
                    @foreach($faskesList as $fk)
                        <option value="{{ $fk->ss_faskes_code }}" {{ $selectedFaskes === $fk->ss_faskes_code ? 'selected' : '' }}>
                            {{ $fk->ss_faskes_name }} ({{ strtoupper($fk->ss_environment) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Kunjungan</label>
                <input type="date" name="tanggal" class="form-control font-mono-code" value="{{ $filterDate }}">
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Encounter (Tabel)</label>
                <select id="filterEncounterStatus" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="Success">Success</option>
                    <option value="Pending">Pending</option>
                    <option value="Failed">Failed</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn ss-btn ss-btn-primary w-100 py-2">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
        </form>

        <!-- Ringkasan per Tipe Resource FHIR -->
        <div class="row g-2">
            @forelse($resourceSummary as $res)
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="p-2 rounded-3 border h-100" style="border-color: var(--ss-border) !important;">
                        <div class="fw-bold small font-mono-code text-truncate">{{ $res->resource_type }}</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="ss-badge badge-ok">{{ $res->sukses }}/{{ $res->total }}</span>
                            @if((int) $res->gagal > 0)
                                <span class="ss-badge badge-err">{{ $res->gagal }} Err</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-muted small">Belum ada transaksi resource klinis pada tanggal {{ $filterDate }}.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- 5. TABEL MONITORING ENCOUNTER HARIAN -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list-check text-success"></i>
            <h6 class="mb-0 fw-bold">Daftar Pengiriman Encounter (<code>ss_encounter</code>)</h6>
        </div>
        <span class="ss-badge badge-ok">{{ $recentEncounters->count() }} KUNJUNGAN</span>
    </div>

    <div class="card-body p-0 ss-surface">
        <div class="table-responsive pb-3">
            <table id="tableSsEncounter" class="table table-ss align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 45px;">No</th>
                        <th>No. Registrasi / Kelas</th>
                        <th>Pasien (IHS ID)</th>
                        <th>Dokter &amp; Lokasi</th>
                        <th>IHS Encounter ID</th>
                        <th class="text-center">Status</th>
                        <th>Keterangan Error</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentEncounters as $idx => $enc)
                        @php
                            if ($enc->sync_status === 'success') {
                                $stClass = 'badge-ok';
                                $stText  = 'Success';
                            } elseif ($enc->sync_status === 'failed') {
                                $stClass = 'badge-err';
                                $stText  = 'Failed';
                            } else {
                                $stClass = 'badge-wait';
                                $stText  = ucfirst($enc->sync_status);
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code">{{ $enc->no_registrasi }}</div>
                                <small class="text-muted">{{ $enc->encounter_class }} &bull; {{ $enc->period_start }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $enc->patient_name ?? $enc->no_rm }}</div>
                                <small class="text-muted font-mono-code">IHS: {{ $enc->ihs_patient_id ?? 'Belum mapped' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $enc->doctor_name ?? '-' }}</div>
                                <small class="text-muted">{{ $enc->internal_room_name ?? '-' }}</small>
                            </td>
                            <td class="font-mono-code">
                                {{ $enc->ihs_encounter_id ?? '-' }}
                            </td>
                            <td class="text-center">
                                <span class="ss-badge {{ $stClass }}">{{ $stText }}</span>
                            </td>
                            <td>
                                <small class="text-danger">{{ \Illuminate\Support\Str::limit($enc->last_error_message ?? '-', 80) }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Belum ada data</td>
                            <td class="text-muted small">Belum ada data kunjungan di <code>ss_encounter</code> untuk tanggal {{ $filterDate }}.</td>
                            <td class="text-muted small">-</td>
                            <td class="text-muted small">-</td>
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
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
    const ssTable = new DataTable('#tableSsEncounter', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari no registrasi / pasien / IHS ID...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
        }
    });

    $.fn.dataTable.ext.search.push(function(settings, data) {
        if (settings.nTable.id !== 'tableSsEncounter') return true;
        const selected = ($('#filterEncounterStatus').val() || '').trim().toLowerCase();
        const colText  = (data[5] || '').toLowerCase();
        if (selected && !colText.includes(selected)) return false;
        return true;
    });

    $('#filterEncounterStatus').on('change', function() {
        ssTable.draw();
    });

    new Chart(document.getElementById('ssTrendChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: @json($trendLabels ?? []),
            datasets: [
                {
                    label: 'Terkirim (Success)',
                    data: @json($trendSuccess ?? []),
                    backgroundColor: '#10b981',
                    borderRadius: 6
                },
                {
                    label: 'Gagal (Failed)',
                    data: @json($trendFailed ?? []),
                    backgroundColor: '#f43f5e',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
