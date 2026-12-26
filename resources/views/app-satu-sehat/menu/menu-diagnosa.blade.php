@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ss-teal: #0d9488;
        --ss-border: rgba(13, 148, 136, 0.25);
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
        background: linear-gradient(135deg, #0f172a 0%, #115e59 55%, #0d9488 100%);
        border: 1px solid rgba(45, 212, 191, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(4, 47, 46, 0.22);
        color: #ffffff;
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
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .ss-card > .card-header {
        border-bottom: 1px solid var(--ss-border) !important;
        background-color: rgba(13, 148, 136, 0.05) !important;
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

    .badge-err {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .ss-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        font-size: 0.8rem;
    }

    .ss-btn-primary {
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        border: none;
        color: #ffffff;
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
        padding: 10px;
    }

    .table-ss td {
        border: 1px solid var(--ss-border) !important;
        padding: 9px 10px;
        vertical-align: top;
        font-size: 0.8rem;
    }

    .modal-ss-content {
        border: 1px solid var(--ss-border) !important;
        border-radius: 18px !important;
        background-color: var(--bs-body-bg, var(--ss-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
    }

    .modal-ss-content > form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    .modal-ss-content .modal-header,
    .modal-ss-content .modal-footer {
        flex-shrink: 0;
    }

    .modal-ss-content .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .json-box {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        background: rgba(15, 23, 42, 0.05);
        border: 1px solid var(--ss-border);
        border-radius: 10px;
        padding: 10px;
        max-height: 220px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }
</style>
@endsection

@section('content')
@php
    $configsCollection = collect($configs ?? []);
    $groupsCollection  = collect($registrasiGroups ?? []);
    $encountersList    = collect($encounters ?? []);
    $logsCollection    = collect($recentLogs ?? []);

    $faskesVal    = $selectedFaskes ?? '';
    $startDateVal = $startDate ?? date('Y-m-d');
    $endDateVal   = $endDate ?? date('Y-m-d');
    $statusVal    = $filterStatus ?? '';
    $searchVal    = $filterSearch ?? '';

    $rangeLabel = ($startDateVal === $endDateVal)
        ? ($startDateVal ?: 'Semua')
        : (($startDateVal ?: 'Awal') . ' s/d ' . ($endDateVal ?: 'Akhir'));
@endphp

<!-- Banner -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ss-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ss-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fas fa-notes-medical fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ss-badge" style="background: rgba(45, 212, 191, 0.22); border: 1px solid rgba(45, 212, 191, 0.5); color: #99f6e4;">
                                    FHIR RESOURCE: CONDITION (ICD-10)
                                </span>
                                <span class="font-mono-code small" style="color: #ccfbf1;">
                                    Tabel: {{ $targetTable ?: 'Belum ada' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold text-white">Diagnosa Pasien &amp; Sinkronisasi SATUSEHAT</h4>
                            <p class="mb-0 small" style="color: #ccfbf1;">
                                Filter berdasarkan rentang tanggal, faskes, status sinkronisasi, dan kata kunci ICD-10 / pasien.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <button type="button" class="btn ss-btn ss-btn-primary px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalDiagnosaForm">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Diagnosa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
        <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
        <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- KPI -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Total Registrasi</div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($cntTotal ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Periode {{ $rangeLabel }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Terkirim (Success)</div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($cntSuccess ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Semua item tersinkron</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Pending / Antrean</div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($cntPending ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Belum terkirim / sebagian</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">Gagal (Failed)</div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ number_format($cntFailed ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Perlu cek error FHIR</div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="ss-card mb-3">
    <div class="card-body p-3 p-md-4 ss-surface">
        <form method="GET" action="{{ route('menu_satu_sehat_diagnosa', ['akses' => $akses, 'id' => $code]) }}" class="row g-2 g-md-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Faskes</label>
                <select name="faskes_code" class="form-select">
                    <option value="">-- Semua Faskes --</option>
                    @foreach($configsCollection as $cfgRow)
                        <option value="{{ $cfgRow->ss_faskes_code }}" {{ strtoupper($faskesVal) === strtoupper($cfgRow->ss_faskes_code) ? 'selected' : '' }}>
                            {{ $cfgRow->ss_faskes_name }} ({{ $cfgRow->ss_faskes_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tgl Awal</label>
                <input type="date" name="start_date" class="form-control font-mono-code" value="{{ $startDateVal }}">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tgl Akhir</label>
                <input type="date" name="end_date" class="form-control font-mono-code" value="{{ $endDateVal }}">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status</label>
                <select name="sync_status" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="pending" {{ $statusVal === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="success" {{ $statusVal === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="failed" {{ $statusVal === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <div class="flex-grow-1">
                    <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Cari ICD-10 / Pasien</label>
                    <input type="text" name="search" class="form-control" value="{{ $searchVal }}" placeholder="No. Reg / PID / ICD-10...">
                </div>
                <button type="submit" class="btn ss-btn ss-btn-primary px-3 align-self-end" style="min-height: 38px;">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="{{ route('menu_satu_sehat_diagnosa', ['akses' => $akses, 'id' => $code]) }}" class="btn btn-outline-secondary ss-btn px-2.5 align-self-end" style="min-height: 38px;" title="Reset Filter">
                    <i class="fas fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-table text-primary me-1"></i> Daftar Diagnosa per Registrasi</h6>
        <span class="ss-badge badge-ok">{{ $groupsCollection->count() }} REGISTRASI</span>
    </div>
    <div class="card-body p-0 ss-surface">
        <div class="table-responsive p-3">
            <table id="tableDiagnosaSs" class="table table-ss align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 45px;">No</th>
                        <th>No. Registrasi &amp; Tanggal</th>
                        <th>Pasien &amp; Dokter</th>
                        <th>Daftar Diagnosa (ICD-10)</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groupsCollection as $idx => $grp)
                        @php
                            $badgeCls = $grp->status_view === 'success' ? 'badge-ok' : ($grp->status_view === 'failed' ? 'badge-err' : 'badge-wait');
                            $badgeTxt = ucfirst($grp->status_view);
                            $primary  = $grp->primary_item;
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code">{{ $grp->no_registrasi }}</div>
                                <small class="text-muted font-mono-code">{{ $grp->effective_dt }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold text-uppercase">{{ $grp->nama_pasien ?: $grp->no_rm }}</div>
                                <small class="text-muted font-mono-code">RM: {{ $grp->no_rm }} &bull; Dr: {{ $grp->nama_dokter }}</small>
                            </td>
                            <td>
                                @foreach($grp->items as $it)
                                    <div class="mb-1">
                                        <span class="badge bg-light text-dark border font-mono-code">{{ $it->icd_code_view }}</span>
                                        <span class="small">{{ $it->icd_display_view }}</span>
                                        @if(!empty($it->cond_id_view))
                                            <span class="badge bg-success-subtle text-success font-mono-code">{{ $it->cond_id_view }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </td>
                            <td class="text-center">
                                <span class="ss-badge {{ $badgeCls }}">{{ $badgeTxt }}</span>
                                <div class="small text-muted mt-1">{{ $grp->success_items }}/{{ $grp->total_items }}</div>
                            </td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('menu_satu_sehat_diagnosa_send', ['akses' => $akses, 'id' => $code]) }}">
                                    @csrf
                                    <input type="hidden" name="record_id" value="{{ $primary->record_id ?? 0 }}">
                                    <button type="submit" class="btn btn-sm ss-btn ss-btn-primary py-1 px-2.5">
                                        <i class="fas fa-paper-plane me-1"></i> Kirim
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Log -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-terminal text-info me-1"></i> Log Terakhir Condition (<code>ss_api_log</code>)</h6>
        <span class="badge bg-secondary">{{ $logsCollection->count() }} LOG</span>
    </div>
    <div class="card-body p-3 p-md-4 ss-surface">
        @forelse($logsCollection as $log)
            <div class="border rounded-3 p-3 mb-3" style="border-color: var(--ss-border) !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="font-mono-code small">
                        <strong>{{ $log->http_method }}</strong> {{ $log->endpoint_url }}
                        <span class="ms-2 badge {{ ($log->http_status_code >= 200 && $log->http_status_code < 300) ? 'bg-success' : 'bg-danger' }}">
                            HTTP {{ $log->http_status_code }}
                        </span>
                    </div>
                    <small class="text-muted font-mono-code">{{ $log->no_registrasi ?: '-' }} &bull; {{ $log->created_at }}</small>
                </div>
                <div class="row g-2">
                    <div class="col-md-6"><div class="json-box">{{ $log->request_payload }}</div></div>
                    <div class="col-md-6"><div class="json-box">{{ $log->response_payload }}</div></div>
                </div>
            </div>
        @empty
            <div class="text-muted small">Belum ada log Condition.</div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Diagnosa -->
<div class="modal fade" id="modalDiagnosaForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ss-content">
            <div class="modal-header py-3 px-4 ss-banner">
                <h6 class="modal-title mb-0 fw-bold text-white"><i class="fas fa-notes-medical me-2 text-info"></i>Tambah Diagnosa (Condition)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('menu_satu_sehat_diagnosa_store', ['akses' => $akses, 'id' => $code]) }}">
                @csrf
                <div class="modal-body p-4 ss-surface">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">No. Registrasi / Encounter</label>
                            <select name="no_registrasi" class="form-select" required>
                                <option value="">-- Pilih Registrasi --</option>
                                @foreach($encountersList as $encRow)
                                    <option value="{{ $encRow->no_registrasi }}">
                                        {{ $encRow->no_registrasi }} — {{ $encRow->patient_name ?: $encRow->no_rm }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Kode ICD-10</label>
                            <input type="text" name="icd10_code" class="form-control font-mono-code" placeholder="cth: I10" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Clinical Status</label>
                            <select name="clinical_status" class="form-select">
                                <option value="active" selected>active</option>
                                <option value="recurrence">recurrence</option>
                                <option value="resolved">resolved</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama Diagnosa (ICD-10)</label>
                            <input type="text" name="icd10_display" class="form-control" placeholder="cth: Essential (primary) hypertension" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kategori</label>
                            <select name="category_code" class="form-select">
                                <option value="encounter-diagnosis" selected>encounter-diagnosis</option>
                                <option value="problem-list-item">problem-list-item</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Catatan Klinis</label>
                            <textarea name="note_text" rows="2" class="form-control" placeholder="Catatan tambahan (opsional)"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="kirim_fhir" value="1" id="chkKirimFhir" checked>
                                <label class="form-check-label small fw-semibold" for="chkKirimFhir">Kirim langsung ke SATUSEHAT setelah disimpan</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top">
                    <button type="button" class="btn btn-sm btn-outline-secondary ss-btn" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ss-btn ss-btn-primary px-4"><i class="fas fa-save me-1"></i> Simpan</button>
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
<script>
    new DataTable('#tableDiagnosaSs', {
        responsive: true,
        pageLength: 15,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari di halaman ini...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ registrasi"
        }
    });
</script>
@endsection
