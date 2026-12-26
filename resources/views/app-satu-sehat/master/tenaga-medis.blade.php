@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ss-teal: #0d9488;
        --ss-border: rgba(13, 148, 136, 0.28);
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

    .ss-card>.card-header {
        border-bottom: 1px solid var(--ss-border) !important;
    }

    .ss-surface {
        background-color: var(--bs-body-bg, var(--ss-surface));
    }

    .kpi-tile {
        border: 1px solid var(--ss-border);
        border-radius: 14px;
        padding: 13px 16px;
        height: 100%;
        background-color: var(--bs-body-bg, var(--ss-surface));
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

    .json-box {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        background: rgba(15, 23, 42, 0.05);
        border: 1px solid var(--ss-border);
        border-radius: 10px;
        padding: 10px;
        max-height: 180px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }
</style>
@endsection

@section('content')
@php
$dokterCollection = collect($tenagaMedis ?? []);
$logsCollection = collect($recentLogs ?? []);
@endphp

<!-- 1. BANNER TENAGA MEDIS -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ss-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-user-doctor position-absolute text-white" style="font-size: 8.5rem; right: -12px; bottom: -24px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ss-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-doctor fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ss-badge" style="background: rgba(45, 212, 191, 0.22); border: 1px solid rgba(45, 212, 191, 0.5); color: #99f6e4;">
                                    <i class="fas fa-id-badge me-1"></i> FHIR RESOURCE: PRACTITIONER
                                </span>
                                <span class="font-mono-code" style="color: #ccfbf1; font-size: 0.75rem;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold text-white">
                                Sinkronisasi <span class="fw-normal" style="color: #ccfbf1;">IHS Tenaga Medis (Practitioner)</span>
                            </h4>
                            <p class="mb-0 small" style="color: #ccfbf1;">
                                Halaman terbuka langsung, lalu gunakan tombol <strong>Cari IHS Otomatis Semua</strong> atau tombol <strong>Cari IHS</strong> per dokter.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end">
                        <form method="POST" action="{{ route('master_satu_sehat_tenaga_medis_lookup_all', ['akses' => $akses, 'id' => $code]) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm ss-btn ss-btn-primary px-3 py-2">
                                <i class="fas fa-wand-magic-sparkles me-1"></i> Cari IHS Otomatis Semua
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
    <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
    <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- 2. KPI TENAGA MEDIS -->
<div class="row g-2 mb-3">
    <div class="col-4">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-users text-primary me-1"></i> Total Tenaga Medis</div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($cntTotal ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Dari <code>medical_master_doctor</code></div>
        </div>
    </div>
    <div class="col-4">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-circle-check text-success me-1"></i> IHS ID Ditemukan</div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($cntFound ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Tersimpan di <code>ss_practitioner</code></div>
        </div>
    </div>
    <div class="col-4">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-clock text-warning me-1"></i> Belum Ada IHS ID</div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($cntNotFound ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Cek NIK 16 digit pada data dokter</div>
        </div>
    </div>
</div>

<!-- 3. TABEL TENAGA MEDIS -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Tenaga Medis &amp; IHS Practitioner ID</h6>
        </div>
        <span class="badge bg-secondary">{{ $dokterCollection->count() }} DOKTER</span>
    </div>

    <div class="card-body p-0 ss-surface">
        <div class="table-responsive pb-3">
            <table id="tableTenagaMedis" class="table table-ss align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 45px;">No</th>
                        <th>Nama Dokter</th>
                        <th>NIK (16 Digit)</th>
                        <th>IHS Practitioner ID</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 140px;">Aksi per Dokter</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dokterCollection as $idx => $doc)
                    @php
                    $isOk = !empty($doc->ihs_practitioner_id);
                    @endphp
                    <tr>
                        <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                        <td class="fw-semibold">{{ $doc->nama_dokter }}</td>
                        <td class="font-mono-code">{{ $doc->nik ?: '-' }}</td>
                        <td class="font-mono-code">{{ $doc->ihs_practitioner_id ?: 'Belum ditemukan' }}</td>
                        <td class="text-center">
                            <span class="ss-badge {{ $isOk ? 'badge-ok' : 'badge-wait' }}">
                                {{ $isOk ? 'Terdaftar' : 'Belum Ada' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if(!empty($doc->nik))
                            <form method="POST" action="{{ route('master_satu_sehat_tenaga_medis_lookup', ['akses' => $akses, 'id' => $code]) }}">
                                @csrf
                                <input type="hidden" name="nik" value="{{ $doc->nik }}">
                                <input type="hidden" name="nama_dokter" value="{{ $doc->nama_dokter }}">
                                <input type="hidden" name="internal_doctor_code" value="{{ $doc->internal_doctor_code }}">
                                <button type="submit" class="btn btn-sm ss-btn ss-btn-primary py-1 px-2">
                                    <i class="fas fa-magnifying-glass me-1"></i> Cari IHS
                                </button>
                            </form>
                            @else
                            <span class="text-muted small">NIK kosong</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="text-center text-muted">-</td>
                        <td colspan="4" class="text-muted small">Belum ada data tenaga medis pada <code>medical_master_doctor</code>.</td>
                        <td class="text-center text-muted">-</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 4. LOG LOOKUP PRACTITIONER (ss_api_log) -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-terminal text-info"></i>
            <h6 class="mb-0 fw-bold">Log Lookup Practitioner (<code>ss_api_log</code>)</h6>
        </div>
        <span class="badge bg-secondary">{{ $logsCollection->count() }} LOG</span>
    </div>
    <div class="card-body p-3 p-md-4 ss-surface">
        @forelse($logsCollection as $log)
        <div class="border rounded-3 p-3 mb-3" style="border-color: var(--ss-border) !important;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="font-mono-code small">
                    <strong>{{ $log->http_method ?? 'GET' }}</strong> {{ $log->endpoint_url ?? '-' }}
                    <span class="ms-2 badge {{ (($log->http_status_code ?? 0) >= 200 && ($log->http_status_code ?? 0) < 300) ? 'bg-success' : 'bg-danger' }}">
                        HTTP {{ $log->http_status_code ?? '-' }}
                    </span>
                </div>
                <small class="text-muted font-mono-code">{{ $log->created_at ?? '-' }}</small>
            </div>
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="small fw-bold mb-1">Request Payload</div>
                    <div class="json-box">{{ $log->request_payload ?? '' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small fw-bold mb-1">Response Payload</div>
                    <div class="json-box">{{ $log->response_payload ?? '' }}</div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-muted small">Belum ada log lookup <code>Practitioner</code> pada <code>ss_api_log</code>.</div>
        @endforelse
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script>
    new DataTable('#tableTenagaMedis', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari nama dokter / NIK / IHS ID...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
        }
    });
</script>
@endsection
