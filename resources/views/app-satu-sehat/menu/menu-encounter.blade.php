@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ss-teal: #0d9488;
        --ss-indigo: #4f46e5;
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
    $configsCollection       = collect($configs ?? []);
    $encountersCollection    = collect($encounters ?? []);
    $patientsCollection      = collect($patients ?? []);
    $practitionersCollection = collect($practitioners ?? []);
    $locationsCollection     = collect($locations ?? []);
    $logsCollection          = collect($latestLogs ?? []);

    $faskesVal    = $selectedFaskes ?? '';
    $startDateVal = $startDate ?? ($filterDate ?? date('Y-m-d'));
    $endDateVal   = $endDate ?? ($filterDate ?? date('Y-m-d'));
    $statusVal    = $filterStatus ?? '';
    $searchVal    = $filterSearch ?? '';

    $rangeLabel = ($startDateVal === $endDateVal)
        ? ($startDateVal ?: 'Semua')
        : (($startDateVal ?: 'Awal') . ' s/d ' . ($endDateVal ?: 'Akhir'));

    $sendEncounterBatchRoute = Route::has('menu_satu_sehat_encounter_send_batch')
        ? route('menu_satu_sehat_encounter_send_batch', ['akses' => $akses, 'id' => $code])
        : null;
@endphp

<!-- 1. BANNER ENCOUNTER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ss-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-hospital-user position-absolute text-white" style="font-size: 8.5rem; right: -12px; bottom: -24px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ss-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fas fa-stethoscope fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ss-badge" style="background: rgba(45, 212, 191, 0.22); border: 1px solid rgba(45, 212, 191, 0.5); color: #99f6e4;">
                                    <i class="fas fa-arrow-right-arrow-left me-1"></i> FHIR RESOURCE: ENCOUNTER
                                </span>
                                <span class="font-mono-code" style="color: #ccfbf1; font-size: 0.75rem;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold text-white">
                                Proses Kunjungan &amp; <span class="fw-normal" style="color: #ccfbf1;">Encounter SATUSEHAT</span>
                            </h4>
                            <p class="mb-0 small" style="color: #ccfbf1;">
                                Kelola data kunjungan (<code>ss_encounter</code>) dengan filter rentang tanggal, kirim satuan, atau batch.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn ss-btn ss-btn-primary px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalEncounterForm">
                            <i class="fas fa-plus-circle me-1"></i> Input / Kirim Encounter
                        </button>
                        <button type="button" class="btn ss-btn btn-light px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalBatchEncounter">
                            <i class="fas fa-paper-plane me-1 text-teal"></i> Send All SATUSEHAT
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
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
        <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 2. KPI ENCOUNTER -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-clipboard-list text-primary me-1"></i> Total Encounter</div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($cntTotal ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Periode {{ $rangeLabel }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-circle-check text-success me-1"></i> Terkirim (Success)</div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($cntSuccess ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Tersimpan IHS Encounter ID</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-clock text-warning me-1"></i> Pending / Antrean</div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($cntPending ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Siap dikirim ke SATUSEHAT</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-circle-xmark text-danger me-1"></i> Gagal (Failed)</div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ number_format($cntFailed ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Cek pesan error / mapping IHS</div>
        </div>
    </div>
</div>

<!-- 3. FILTER ENCOUNTER (RANGE TANGGAL) -->
<div class="ss-card mb-3">
    <div class="card-body p-3 p-md-4 ss-surface">
        <form method="GET" action="{{ route('menu_satu_sehat_encounter', ['akses' => $akses, 'id' => $code]) }}" class="row g-2 g-md-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Faskes / Cabang</label>
                <select name="faskes_code" class="form-select">
                    <option value="">-- Semua Faskes --</option>
                    @foreach($configsCollection as $cfg)
                        <option value="{{ $cfg->ss_faskes_code }}" {{ strtoupper($faskesVal) === strtoupper($cfg->ss_faskes_code) ? 'selected' : '' }}>
                            {{ $cfg->ss_faskes_name }} ({{ $cfg->ss_faskes_code }})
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
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Kirim</label>
                <select name="sync_status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" {{ $statusVal === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="queued" {{ $statusVal === 'queued' ? 'selected' : '' }}>Queued</option>
                    <option value="success" {{ $statusVal === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="failed" {{ $statusVal === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <div class="flex-grow-1">
                    <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Cari Reg / RM / Nama</label>
                    <input type="text" name="search" class="form-control" value="{{ $searchVal }}" placeholder="No. Reg / RM / IHS...">
                </div>
                <button type="submit" class="btn ss-btn ss-btn-primary px-3 align-self-end" style="min-height: 38px;">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. ACTION BAR PILIHAN CHECKBOX -->
<div class="ss-card mb-3">
    <div class="card-body py-2.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ss-surface">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-info-subtle text-dark border border-info-subtle font-mono-code py-2 px-3">
                <i class="fas fa-check-double me-1"></i> <span id="selectedEncounterCount">0</span> Encounter Dipilih
            </span>
            <button type="button" id="btnSendSelectedEncounters" class="btn btn-sm ss-btn ss-btn-primary py-1.5 px-3" disabled>
                <i class="fas fa-paper-plane me-1"></i> Kirim Pilihan ke SATUSEHAT
            </button>
            <button type="button" id="btnClearSelectedEncounters" class="btn btn-sm btn-outline-secondary ss-btn py-1.5 px-3" style="display: none;">
                <i class="fas fa-times me-1"></i> Batal Pilih
            </button>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-primary ss-btn py-1.5 px-3" data-bs-toggle="modal" data-bs-target="#modalBatchEncounter">
                <i class="fas fa-calendar-range me-1"></i> Kirim by Range Tanggal / Belum Terkirim
            </button>
        </div>
    </div>
</div>

<!-- 5. TABEL DATA ENCOUNTER -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Kunjungan / Encounter (<code>ss_encounter</code>)</h6>
        </div>
        <span class="ss-badge badge-ok">{{ $encountersCollection->count() }} DATA</span>
    </div>

    <div class="card-body p-0 ss-surface">
        <div class="table-responsive pb-3">
            <table id="tableEncounterSs" class="table table-ss align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 36px;">
                            <input type="checkbox" class="form-check-input" id="checkAllEncounters" title="Pilih Semua Encounter">
                        </th>
                        <th class="text-center" style="width: 45px;">No</th>
                        <th>No. Registrasi &amp; Kelas</th>
                        <th>Pasien (No. RM &amp; IHS)</th>
                        <th>Praktisi &amp; Lokasi</th>
                        <th>Status FHIR &amp; IHS ID</th>
                        <th class="text-center">Status Kirim</th>
                        <th>Error Terakhir</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($encountersCollection as $idx => $enc)
                        @php
                            if ($enc->sync_status === 'success') {
                                $badgeCls = 'badge-ok';
                                $badgeTxt = 'Success';
                            } elseif ($enc->sync_status === 'failed') {
                                $badgeCls = 'badge-err';
                                $badgeTxt = 'Failed';
                            } else {
                                $badgeCls = 'badge-wait';
                                $badgeTxt = ucfirst($enc->sync_status ?: 'pending');
                            }
                        @endphp
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input row-check-encounter" value="{{ $enc->id_ss_encounter }}">
                            </td>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code">{{ $enc->no_registrasi }}</div>
                                <small class="text-muted font-mono-code">{{ $enc->encounter_class }} &bull; {{ $enc->period_start }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $enc->patient_name ?: $enc->no_rm }}</div>
                                <small class="text-muted font-mono-code">RM: {{ $enc->no_rm }} &bull; IHS: {{ $enc->ihs_patient_id ?: '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $enc->doctor_name ?: ($enc->ihs_practitioner_id ?: '-') }}</div>
                                <small class="text-muted">{{ $enc->internal_room_name ?: ($enc->ihs_location_id ?: '-') }}</small>
                            </td>
                            <td class="font-mono-code small">
                                <div>FHIR: <strong>{{ $enc->encounter_status }}</strong></div>
                                <div class="text-muted">ID: {{ $enc->ihs_encounter_id ?: 'Belum terkirim' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="ss-badge {{ $badgeCls }}">{{ $badgeTxt }}</span>
                            </td>
                            <td>
                                <small class="text-danger">{{ \Illuminate\Support\Str::limit($enc->last_error_message ?: '-', 85) }}</small>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <form method="POST" action="{{ route('menu_satu_sehat_encounter_send', ['akses' => $akses, 'id' => $code]) }}">
                                        @csrf
                                        <input type="hidden" name="id_ss_encounter" value="{{ $enc->id_ss_encounter }}">
                                        <button type="submit" class="btn btn-sm ss-btn ss-btn-primary py-1 px-2" title="Kirim / Kirim Ulang Encounter">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </form>

                                    @if(!empty($enc->ihs_encounter_id) && $enc->encounter_status !== 'finished')
                                        <form method="POST" action="{{ route('menu_satu_sehat_encounter_finish', ['akses' => $akses, 'id' => $code]) }}">
                                            @csrf
                                            <input type="hidden" name="id_ss_encounter" value="{{ $enc->id_ss_encounter }}">
                                            <button type="submit" class="btn btn-sm btn-outline-success ss-btn py-1 px-2" title="Tandai Selesai (finished)">
                                                <i class="fas fa-flag-checkered"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Belum ada data</td>
                            <td class="text-muted small">Belum ada data Encounter pada <code>ss_encounter</code> untuk rentang tanggal ini.</td>
                            <td class="text-muted small">-</td>
                            <td class="text-muted small">-</td>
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

<!-- Form Batch Send Tersembunyi -->
@if($sendEncounterBatchRoute)
<form id="form-batch-send-encounter" method="POST" action="{{ $sendEncounterBatchRoute }}" class="d-none">
    @csrf
    <input type="hidden" name="batch_mode" id="encBatchModeInput" value="selected">
    <input type="hidden" name="start_date" id="encBatchStartDateInput" value="{{ $startDateVal }}">
    <input type="hidden" name="end_date" id="encBatchEndDateInput" value="{{ $endDateVal }}">
    <input type="hidden" name="faskes_code" id="encBatchFaskesInput" value="{{ $faskesVal }}">
    <input type="hidden" name="only_unsent" id="encBatchOnlyUnsentInput" value="1">
    <div id="encBatchSelectedIdsContainer"></div>
</form>
@endif

<!-- 6. LOG TERAKHIR ENCOUNTER (ss_api_log) -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-terminal text-info"></i>
            <h6 class="mb-0 fw-bold">Log Request &amp; Response Terakhir Encounter (<code>ss_api_log</code>)</h6>
        </div>
        <span class="badge bg-secondary">{{ $logsCollection->count() }} LOG</span>
    </div>
    <div class="card-body p-3 p-md-4 ss-surface">
        @forelse($logsCollection as $log)
            <div class="border rounded-3 p-3 mb-3" style="border-color: var(--ss-border) !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="font-mono-code small">
                        <strong>{{ $log->http_method }}</strong> {{ $log->endpoint_url }}
                        <span class="ms-2 badge {{ ($log->http_status_code >= 200 && $log->http_status_code < 300) ? 'bg-success' : 'bg-danger' }}">
                            HTTP {{ $log->http_status_code }}
                        </span>
                    </div>
                    <small class="text-muted font-mono-code">No. Reg: {{ $log->no_registrasi ?: '-' }} &bull; {{ $log->created_at }}</small>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="small fw-bold mb-1">Request Payload</div>
                        <div class="json-box">{{ $log->request_payload }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small fw-bold mb-1">Response Payload</div>
                        <div class="json-box">{{ $log->response_payload }}</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-muted small">Belum ada log pengiriman Encounter pada <code>ss_api_log</code>.</div>
        @endforelse
    </div>
</div>

<!-- MODAL BATCH SEND BY RANGE TANGGAL / BELUM TERKIRIM -->
<div class="modal fade" id="modalBatchEncounter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content modal-ss-content">
            <div class="modal-header py-3 px-4 ss-banner">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-paper-plane me-2 text-info"></i>Send All Encounter ke SATUSEHAT
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @if($sendEncounterBatchRoute)
            <form method="POST" action="{{ $sendEncounterBatchRoute }}">
                @csrf
                <div class="modal-body p-4 ss-surface">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Mode Kirim Massal</label>
                            <select name="batch_mode" id="encModalBatchMode" class="form-select">
                                <option value="date_range" selected>Berdasarkan Rentang Tanggal Kunjungan</option>
                                <option value="all">Semua Data Encounter (Sesuai Filter Faskes)</option>
                            </select>
                        </div>

                        <div class="col-md-6 enc-date-range-group">
                            <label class="form-label small fw-bold mb-1">Tanggal Awal</label>
                            <input type="date" name="start_date" id="encModalStartDate" class="form-control font-mono-code" value="{{ $startDateVal }}">
                        </div>

                        <div class="col-md-6 enc-date-range-group">
                            <label class="form-label small fw-bold mb-1">Tanggal Akhir</label>
                            <input type="date" name="end_date" id="encModalEndDate" class="form-control font-mono-code" value="{{ $endDateVal }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Faskes / Cabang</label>
                            <select name="faskes_code" class="form-select">
                                <option value="">-- Semua Faskes --</option>
                                @foreach($configsCollection as $cfg)
                                    <option value="{{ $cfg->ss_faskes_code }}" {{ strtoupper($faskesVal) === strtoupper($cfg->ss_faskes_code) ? 'selected' : '' }}>
                                        {{ $cfg->ss_faskes_name }} ({{ $cfg->ss_faskes_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="only_unsent" value="1" id="encModalOnlyUnsent" checked>
                                <label class="form-check-label small fw-semibold" for="encModalOnlyUnsent">
                                    Hanya kirim data yang belum terkirim (<code>pending</code> / <code>queued</code> / <code>failed</code> / belum ada IHS Encounter ID)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ss-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ss-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ss-btn ss-btn-primary px-4">
                        <i class="fas fa-paper-plane me-1"></i> Proses Send All
                    </button>
                </div>
            </form>
            @else
            <div class="modal-body p-4 ss-surface">
                <div class="alert alert-warning mb-0">
                    Route <code>menu_satu_sehat_encounter_send_batch</code> belum terdaftar.
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL INPUT / KIRIM ENCOUNTER -->
<div class="modal fade" id="modalEncounterForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ss-content">
            <div class="modal-header py-3 px-4 ss-banner">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-hospital-user me-2 text-info"></i>Input / Kirim Encounter SATUSEHAT
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('menu_satu_sehat_encounter_store', ['akses' => $akses, 'id' => $code]) }}">
                @csrf
                <div class="modal-body p-4 ss-surface">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Faskes</label>
                            <select name="ss_faskes_code" class="form-select" required>
                                @foreach($configsCollection as $cfg)
                                    <option value="{{ $cfg->ss_faskes_code }}" {{ strtoupper($faskesVal) === strtoupper($cfg->ss_faskes_code) ? 'selected' : '' }}>
                                        {{ $cfg->ss_faskes_name }} ({{ $cfg->ss_faskes_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">No. Registrasi Kunjungan</label>
                            <input type="text" name="no_registrasi" class="form-control font-mono-code" placeholder="Contoh: REG-20261219-001" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kelas Kunjungan</label>
                            <select name="encounter_class" class="form-select" required>
                                <option value="AMB">AMB — Rawat Jalan</option>
                                <option value="IMP">IMP — Rawat Inap</option>
                                <option value="EMER">EMER — IGD</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Pasien (Ter-Mapping IHS)</label>
                            <select id="selectPatientIhs" class="form-select" onchange="syncPatientFields(this)">
                                <option value="">-- Pilih Pasien atau Isi Manual --</option>
                                @foreach($patientsCollection as $pt)
                                    <option value="{{ $pt->ihs_patient_id }}" data-rm="{{ $pt->no_rm }}">
                                        {{ $pt->patient_name }} ({{ $pt->no_rm }} &bull; {{ $pt->ihs_patient_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">No. RM</label>
                            <input type="text" name="no_rm" id="inputNoRm" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">IHS Patient ID</label>
                            <input type="text" name="ihs_patient_id" id="inputIhsPatient" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Praktisi / Dokter (IHS Practitioner ID)</label>
                            <select name="ihs_practitioner_id" class="form-select" required>
                                <option value="">-- Pilih Praktisi --</option>
                                @foreach($practitionersCollection as $pr)
                                    <option value="{{ $pr->ihs_practitioner_id }}">
                                        {{ $pr->doctor_name }} ({{ $pr->ihs_practitioner_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Lokasi / Poli (IHS Location ID)</label>
                            <select name="ihs_location_id" class="form-select" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($locationsCollection as $loc)
                                    <option value="{{ $loc->ihs_location_id }}">
                                        {{ $loc->internal_room_name }} ({{ $loc->ihs_location_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Status Encounter FHIR</label>
                            <select name="encounter_status" class="form-select" required>
                                <option value="arrived">arrived</option>
                                <option value="in-progress">in-progress</option>
                                <option value="finished">finished</option>
                                <option value="cancelled">cancelled</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Waktu Mulai (period.start)</label>
                            <input type="datetime-local" name="period_start" class="form-control font-mono-code" value="{{ date('Y-m-d\TH:i') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Waktu Selesai (period.end)</label>
                            <input type="datetime-local" name="period_end" class="form-control font-mono-code">
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="kirim_langsung" value="1" id="chkKirimLangsung" checked>
                                <label class="form-check-label small fw-semibold" for="chkKirimLangsung">
                                    Kirim langsung ke API SATUSEHAT setelah disimpan
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ss-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ss-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ss-btn ss-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Encounter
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

<script>
    new DataTable('#tableEncounterSs', {
        responsive: true,
        columnDefs: [
            { orderable: false, targets: [0, 1, 8] }
        ],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari no registrasi / pasien / IHS ID...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
        }
    });

    function getSelectedEncounterIds() {
        const ids = [];
        document.querySelectorAll('.row-check-encounter:checked').forEach((el) => {
            const val = String(el.value || '').trim();
            if (val && !ids.includes(val)) ids.push(val);
        });
        return ids;
    }

    function refreshEncounterSelectionBar() {
        const ids = getSelectedEncounterIds();
        const countEl = document.getElementById('selectedEncounterCount');
        const btnSend = document.getElementById('btnSendSelectedEncounters');
        const btnClear = document.getElementById('btnClearSelectedEncounters');
        const checkAll = document.getElementById('checkAllEncounters');
        const allChecks = document.querySelectorAll('.row-check-encounter');

        if (countEl) countEl.textContent = ids.length;
        if (btnSend) btnSend.disabled = ids.length === 0;
        if (btnClear) btnClear.style.display = ids.length > 0 ? 'inline-block' : 'none';
        if (checkAll) checkAll.checked = allChecks.length > 0 && ids.length === allChecks.length;
    }

    document.addEventListener('change', function(e) {
        if (e.target && e.target.id === 'checkAllEncounters') {
            document.querySelectorAll('.row-check-encounter').forEach((cb) => {
                cb.checked = e.target.checked;
            });
            refreshEncounterSelectionBar();
        } else if (e.target && e.target.classList.contains('row-check-encounter')) {
            refreshEncounterSelectionBar();
        } else if (e.target && e.target.id === 'encModalBatchMode') {
            const showRange = e.target.value === 'date_range';
            document.querySelectorAll('.enc-date-range-group').forEach((grp) => {
                grp.style.display = showRange ? '' : 'none';
            });
        }
    });

    document.getElementById('btnClearSelectedEncounters')?.addEventListener('click', function() {
        const checkAll = document.getElementById('checkAllEncounters');
        if (checkAll) checkAll.checked = false;
        document.querySelectorAll('.row-check-encounter').forEach((cb) => {
            cb.checked = false;
        });
        refreshEncounterSelectionBar();
    });

    document.getElementById('btnSendSelectedEncounters')?.addEventListener('click', function() {
        const ids = getSelectedEncounterIds();
        const form = document.getElementById('form-batch-send-encounter');
        const container = document.getElementById('encBatchSelectedIdsContainer');
        if (!form || !container || ids.length === 0) return;

        container.innerHTML = '';
        ids.forEach((idVal) => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'selected_encounters[]';
            inp.value = idVal;
            container.appendChild(inp);
        });

        document.getElementById('encBatchModeInput').value = 'selected';
        document.getElementById('encBatchOnlyUnsentInput').value = '1';
        form.submit();
    });

    document.getElementById('encModalBatchMode')?.dispatchEvent(new Event('change'));

    function syncPatientFields(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        const rm  = opt ? (opt.getAttribute('data-rm') || '') : '';
        const ihs = selectEl.value || '';

        if (rm) document.getElementById('inputNoRm').value = rm;
        if (ihs) document.getElementById('inputIhsPatient').value = ihs;
    }
</script>
@endsection
