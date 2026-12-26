@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --tm-indigo: #4f46e5;
        --tm-border: rgba(99, 102, 241, 0.28);
        --tm-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --tm-surface: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .tm-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #3730a3 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .tm-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .tm-stat-box {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 10px 14px;
        min-width: 105px;
    }

    .tm-card {
        border: 1px solid var(--tm-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .tm-card > .card-header {
        border-bottom: 1px solid var(--tm-border) !important;
    }

    .tm-surface {
        background-color: var(--bs-body-bg, var(--tm-surface));
    }

    .tm-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.82rem;
    }

    .tm-btn:hover {
        transform: translateY(-1px);
    }

    .tm-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .tm-btn-primary:hover {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
    }

    .tm-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .tm-btn-success:hover {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
    }

    .form-control,
    .form-select {
        border: 1px solid var(--tm-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        font-size: 0.82rem !important;
        min-height: 38px;
    }

    .tm-badge {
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

    .badge-fail {
        background-color: rgba(225, 29, 72, 0.15) !important;
        color: #e11d48 !important;
        border: 1px solid rgba(225, 29, 72, 0.35);
    }

    .table-tm {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-tm thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--tm-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 12px;
        letter-spacing: 0.04em;
    }

    .table-tm td {
        border: 1px solid var(--tm-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .table-tm tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .modal-tm-content {
        border: 1px solid var(--tm-border) !important;
        border-radius: 18px !important;
        background-color: var(--bs-body-bg, var(--tm-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .payload-box {
        background-color: #0f172a;
        color: #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        max-height: 340px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }
</style>
@endsection

@section('content')
@php
    $procCollection = collect($procedures ?? [])->values();
    $sendRoute      = Route::has('menu_satu_tindakan_medis_send') ? route('menu_satu_tindakan_medis_send', ['akses' => $akses, 'id' => $code]) : null;
    $sendBatchRoute = Route::has('menu_satu_tindakan_medis_send_batch') ? route('menu_satu_tindakan_medis_send_batch', ['akses' => $akses, 'id' => $code]) : null;
    $storeRoute     = Route::has('menu_satu_tindakan_medis_store') ? route('menu_satu_tindakan_medis_store', ['akses' => $akses, 'id' => $code]) : null;
@endphp

<!-- Banner Header -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card tm-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="tm-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fas fa-procedures fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="tm-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-notes-medical me-1"></i> SATUSEHAT FHIR PROCEDURE
                                </span>
                                <span class="font-mono-code" style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }}
                                </span>
                                @if(!empty($activeConfig))
                                <span class="tm-badge" style="background: rgba(16, 185, 129, 0.18); border: 1px solid rgba(16, 185, 129, 0.4); color: #6ee7b7;">
                                    {{ strtoupper($activeConfig->ss_environment ?? 'STAGING') }} &bull; {{ $activeConfig->ss_faskes_code }}
                                </span>
                                @endif
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: white;">Tindakan Medis SATUSEHAT</h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola &amp; kirim tindakan medis (ICD-9-CM / Procedure) satuan maupun massal berdasarkan pilihan atau rentang tanggal.</p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end">
                        <div class="d-flex justify-content-lg-end gap-2 mb-2 flex-wrap">
                            <div class="tm-stat-box text-start">
                                <div class="small" style="color: #94a3b8; font-size: 0.65rem; font-weight: 700;">TOTAL ITEM</div>
                                <div class="fw-bold font-mono-code fs-6">{{ $cntTotal ?? $procCollection->count() }}</div>
                            </div>
                            <div class="tm-stat-box text-start">
                                <div class="small" style="color: #6ee7b7; font-size: 0.65rem; font-weight: 700;">TERKIRIM</div>
                                <div class="fw-bold font-mono-code fs-6 text-success">{{ $cntSuccess ?? 0 }}</div>
                            </div>
                            <div class="tm-stat-box text-start">
                                <div class="small" style="color: #fcd34d; font-size: 0.65rem; font-weight: 700;">PENDING</div>
                                <div class="fw-bold font-mono-code fs-6 text-warning">{{ $cntPending ?? 0 }}</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-lg-end gap-2 flex-wrap">
                            <button type="button" class="btn tm-btn btn-light px-3 py-2" data-bs-toggle="modal" data-bs-target="#modal-input-tindakan">
                                <i class="fas fa-plus me-1 text-primary"></i> Input Tindakan
                            </button>
                            <button type="button" class="btn tm-btn tm-btn-success px-3 py-2" data-bs-toggle="modal" data-bs-target="#modal-send-all-tindakan">
                                <i class="fas fa-paper-plane me-1"></i> Send All SATUSEHAT
                            </button>
                            <a href="{{ route('menu_satu_tindakan_medis', ['akses' => $akses, 'id' => $code]) }}" class="btn tm-btn tm-btn-primary px-3 py-2">
                                <i class="fas fa-sync-alt me-1"></i> Refresh
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
    <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
    <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger rounded-3 mb-3">
    <ul class="mb-0 small">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Action Bar Pilihan Checkbox -->
<div class="tm-card mb-3">
    <div class="card-body py-2.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 tm-surface">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code py-2 px-3">
                <i class="fas fa-check-double me-1"></i> <span id="selectedProcCount">0</span> Tindakan Dipilih
            </span>
            <button type="button" id="btnSendSelectedProc" class="btn btn-sm tm-btn tm-btn-success py-1.5 px-3" disabled>
                <i class="fas fa-paper-plane me-1"></i> Kirim Pilihan ke SATUSEHAT
            </button>
            <button type="button" id="btnClearSelectedProc" class="btn btn-sm btn-outline-secondary tm-btn py-1.5 px-3" style="display: none;">
                <i class="fas fa-times me-1"></i> Batal Pilih
            </button>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-primary tm-btn py-1.5 px-3" data-bs-toggle="modal" data-bs-target="#modal-send-all-tindakan">
                <i class="fas fa-calendar-range me-1"></i> Kirim by Range Tanggal / Belum Terkirim
            </button>
        </div>
    </div>
</div>

<!-- Filter & Tabel Data Tindakan Medis -->
<div class="tm-card mb-3">
    <div class="card-header py-3 px-3 px-md-4">
        <form method="GET" action="{{ route('menu_satu_tindakan_medis', ['akses' => $akses, 'id' => $code]) }}" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Awal</label>
                <input type="date" name="start_date" id="filterStartDate" class="form-control font-mono-code" value="{{ $filterStart ?? '' }}">
            </div>

            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Akhir</label>
                <input type="date" name="end_date" id="filterEndDate" class="form-control font-mono-code" value="{{ $filterEnd ?? '' }}">
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Cari No. Reg / No. RM / Kode / Tindakan</label>
                <input type="text" name="keyword" class="form-control" value="{{ $filterKeyword ?? '' }}" placeholder="Ketik kata kunci...">
            </div>

            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Kirim</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="SUCCESS" {{ ($filterStatus ?? '') === 'SUCCESS' ? 'selected' : '' }}>SUCCESS</option>
                    <option value="PENDING" {{ ($filterStatus ?? '') === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    <option value="FAILED" {{ ($filterStatus ?? '') === 'FAILED' ? 'selected' : '' }}>FAILED</option>
                </select>
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn tm-btn tm-btn-primary w-100 py-2">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('menu_satu_tindakan_medis', ['akses' => $akses, 'id' => $code]) }}" class="btn tm-btn btn-outline-secondary py-2 px-3" title="Reset Filter">
                    <i class="fas fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="card-body p-0 tm-surface">
        <div class="table-responsive pb-3">
            <table id="tableTindakanMedisSs" class="table table-tm align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 36px;">
                            <input type="checkbox" class="form-check-input" id="checkAllProc" title="Pilih Semua Tindakan">
                        </th>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th style="width: 14%;">Tanggal</th>
                        <th style="width: 21%;">No. Registrasi &amp; Pasien</th>
                        <th style="width: 12%;">Kode Tindakan</th>
                        <th style="width: 23%;">Nama Tindakan Medis</th>
                        <th style="width: 14%;">ID SATUSEHAT</th>
                        <th class="text-center" style="width: 9%;">Status</th>
                        <th class="text-center" style="width: 12%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($procCollection as $idx => $item)
                    @php
                        $st = strtoupper((string) ($item->status_view ?? 'PENDING'));
                        $badgeCls = $st === 'SUCCESS' ? 'badge-ok' : ($st === 'FAILED' ? 'badge-fail' : 'badge-wait');
                        $tglFmt = $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '-';
                        $tglIso = $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') : '';
                        $pasienLabel = $item->nama_pasien !== '' ? $item->nama_pasien : $item->no_rm;
                    @endphp
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input row-check-proc" value="{{ $item->record_id }}">
                        </td>
                        <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                        <td class="font-mono-code small" data-order="{{ $tglIso }}">{{ $tglFmt }}</td>
                        <td>
                            <div class="fw-bold font-mono-code" style="font-size: 0.82rem;">{{ $item->no_registrasi }}</div>
                            <div class="small text-muted">{{ $pasienLabel }} <span class="font-mono-code">({{ $item->no_rm }})</span></div>
                            @if(!empty($item->ihs_encounter_id))
                            <div class="small text-success font-mono-code" style="font-size: 0.68rem;">Enc: {{ $item->ihs_encounter_id }}</div>
                            @else
                            <div class="small text-warning" style="font-size: 0.68rem;">Encounter belum tersinkron</div>
                            @endif
                        </td>
                        <td>
                            <div class="font-mono-code fw-bold text-primary">{{ $item->code_value }}</div>
                            <div class="text-muted" style="font-size: 0.68rem;">{{ \Illuminate\Support\Str::limit($item->coding_system, 28) }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->code_display }}</div>
                            @if(!empty($item->body_site))
                            <div class="small text-muted">Area: {{ $item->body_site }}</div>
                            @endif
                            @if(!empty($item->note))
                            <div class="small text-muted">Catatan: {{ \Illuminate\Support\Str::limit($item->note, 70) }}</div>
                            @endif
                            @if(!empty($item->last_error_message))
                            <div class="small text-danger mt-1"><i class="fas fa-circle-xmark me-1"></i>{{ \Illuminate\Support\Str::limit($item->last_error_message, 90) }}</div>
                            @endif
                        </td>
                        <td class="font-mono-code small">
                            {!! !empty($item->ihs_resource_id) ? e($item->ihs_resource_id) : '<span class="text-muted">Belum terkirim</span>' !!}
                        </td>
                        <td class="text-center">
                            <span class="tm-badge {{ $badgeCls }}">{{ $st }}</span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex flex-column gap-1">
                                @if($sendRoute)
                                <form method="POST" action="{{ $sendRoute }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="record_id" value="{{ $item->record_id }}">
                                    <button type="submit" class="btn btn-xs btn-sm tm-btn tm-btn-primary py-1 px-2">
                                        <i class="fas fa-paper-plane me-1"></i>{{ !empty($item->ihs_resource_id) ? 'Update' : 'Kirim' }}
                                    </button>
                                </form>
                                @endif
                                <button type="button" class="btn btn-xs btn-sm btn-outline-secondary py-1 px-2 btn-lihat-payload-proc"
                                    data-reg="{{ e($item->no_registrasi) }}"
                                    data-kode="{{ e($item->code_value . ' - ' . $item->code_display) }}"
                                    data-payload="{{ e($item->pretty_payload) }}">
                                    <i class="fas fa-code me-1"></i>Payload
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="text-center text-muted">-</td>
                        <td class="text-center text-muted">-</td>
                        <td class="text-muted small">-</td>
                        <td class="text-muted small">Belum ada data tindakan medis pada <code>ss_clinical_resource</code>.</td>
                        <td class="text-muted small">-</td>
                        <td class="text-muted small">-</td>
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

<!-- Form Batch Send Tersembunyi -->
@if($sendBatchRoute)
<form id="form-batch-send-proc" method="POST" action="{{ $sendBatchRoute }}" class="d-none">
    @csrf
    <input type="hidden" name="batch_mode" id="procBatchModeInput" value="selected">
    <input type="hidden" name="start_date" id="procBatchStartDateInput" value="">
    <input type="hidden" name="end_date" id="procBatchEndDateInput" value="">
    <input type="hidden" name="only_unsent" id="procBatchOnlyUnsentInput" value="1">
    <div id="procBatchSelectedIdsContainer"></div>
</form>
@endif

<!-- Log API Terakhir Procedure -->
@if(isset($recentLogs) && $recentLogs->isNotEmpty())
<div class="tm-card mb-3">
    <div class="card-header py-2.5 px-3 px-md-4">
        <div class="fw-bold small text-uppercase"><i class="fas fa-terminal me-2 text-primary"></i>Log API Terakhir (FHIR Procedure)</div>
    </div>
    <div class="card-body p-0 tm-surface">
        <div class="table-responsive">
            <table class="table table-tm align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th style="width: 15%;">Waktu</th>
                        <th style="width: 15%;">No. Registrasi</th>
                        <th style="width: 10%;">Method</th>
                        <th class="text-center" style="width: 10%;">HTTP</th>
                        <th style="width: 50%;">Endpoint / Ringkasan Respon</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                    @php
                        $httpCode = (int) ($log->http_status_code ?? 0);
                        $httpBadge = ($httpCode >= 200 && $httpCode < 300) ? 'badge-ok' : 'badge-fail';
                    @endphp
                    <tr>
                        <td class="font-mono-code small">{{ $log->created_at ?? '-' }}</td>
                        <td class="font-mono-code small fw-bold">{{ $log->no_registrasi ?? '-' }}</td>
                        <td class="font-mono-code small fw-bold text-primary">{{ $log->http_method ?? 'POST' }}</td>
                        <td class="text-center"><span class="tm-badge {{ $httpBadge }}">{{ $httpCode ?: '-' }}</span></td>
                        <td class="small">
                            <div class="font-mono-code text-muted">{{ $log->endpoint_url ?? '-' }}</div>
                            @if(!empty($log->response_payload))
                            <div class="text-truncate" style="max-width: 680px;">{{ \Illuminate\Support\Str::limit($log->response_payload, 180) }}</div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection

@section('base.js')
<!-- Modal Send All by Range Tanggal / Belum Terkirim -->
<div class="modal fade" id="modal-send-all-tindakan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content modal-tm-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--tm-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-paper-plane text-success me-2"></i>Send All Tindakan Medis ke SATUSEHAT</h5>
                    <small class="text-muted">Kirim massal berdasarkan rentang tanggal atau seluruh data yang belum terkirim.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @if($sendBatchRoute)
            <form method="POST" action="{{ $sendBatchRoute }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Mode Pengiriman Batch</label>
                            <select name="batch_mode" id="procModalBatchMode" class="form-select">
                                <option value="date_range">Berdasarkan Rentang Tanggal (Tanggal Awal s/d Akhir)</option>
                                <option value="all">Seluruh Data Tindakan Medis (Belum Terkirim)</option>
                            </select>
                        </div>

                        <div class="col-md-6 proc-date-range-group">
                            <label class="form-label small fw-bold mb-1">Tanggal Awal</label>
                            <input type="date" name="start_date" id="procModalStartDate" class="form-control font-mono-code" value="{{ $filterStart ?? '' }}">
                        </div>

                        <div class="col-md-6 proc-date-range-group">
                            <label class="form-label small fw-bold mb-1">Tanggal Akhir</label>
                            <input type="date" name="end_date" id="procModalEndDate" class="form-control font-mono-code" value="{{ $filterEnd ?? '' }}">
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="only_unsent" value="1" id="procModalOnlyUnsent" checked>
                                <label class="form-check-label small fw-semibold" for="procModalOnlyUnsent">
                                    Hanya kirim data yang belum terkirim (<code>pending</code> / <code>failed</code> / belum ada IHS Resource ID)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--tm-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary tm-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm tm-btn tm-btn-success px-4">
                        <i class="fas fa-paper-plane me-1"></i> Proses Send All
                    </button>
                </div>
            </form>
            @else
            <div class="modal-body p-4">
                <div class="alert alert-warning mb-0">
                    Route <code>menu_satu_tindakan_medis_send_batch</code> belum terdaftar.
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Input Tindakan Medis -->
<div class="modal fade" id="modal-input-tindakan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-tm-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--tm-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-procedures text-primary me-2"></i>Input Tindakan Medis (FHIR Procedure)</h5>
                    <small class="text-muted">Catat tindakan medis ke <code>ss_clinical_resource</code> dan kirim ke SATUSEHAT.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @if($storeRoute)
            <form method="POST" action="{{ $storeRoute }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold mb-1">Kunjungan / Encounter <span class="text-danger">*</span></label>
                            <select name="no_registrasi" class="form-select" required>
                                <option value="">-- Pilih No. Registrasi / Pasien --</option>
                                @foreach(($encounters ?? collect()) as $enc)
                                <option value="{{ $enc->no_registrasi }}">
                                    {{ $enc->no_registrasi }} &mdash; {{ $enc->patient_name ?? ($enc->no_rm ?? '-') }} {{ !empty($enc->ihs_encounter_id) ? '(IHS Encounter OK)' : '(Belum ada IHS Encounter)' }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold mb-1">Template Tindakan (ICD-9-CM)</label>
                            <select id="selectIcd9Template" class="form-select">
                                <option value="">-- Pilih Template ICD-9-CM atau Isi Manual --</option>
                                @foreach(($icd9Catalog ?? []) as $cat)
                                <option value="{{ $cat['code'] }}"
                                    data-system="{{ $cat['system'] }}"
                                    data-display="{{ $cat['display'] }}">
                                    {{ $cat['label'] }} [{{ $cat['code'] }}]
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kode Tindakan <span class="text-danger">*</span></label>
                            <input type="text" id="procCodeValue" name="code_value" class="form-control font-mono-code" placeholder="Contoh: 89.03" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold mb-1">Nama / Display Tindakan <span class="text-danger">*</span></label>
                            <input type="text" id="procCodeDisplay" name="code_display" class="form-control" placeholder="Contoh: Interview and evaluation, described as brief" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Code System URI</label>
                            <input type="text" id="procCodeSystem" name="code_system" class="form-control font-mono-code" value="http://hl7.org/fhir/sid/icd-9-cm">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Area Tubuh / Body Site (Opsional)</label>
                            <input type="text" name="body_site" class="form-control" placeholder="Contoh: Thorax, Extremitas atas kanan">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold mb-1">Catatan Klinis / Note (Opsional)</label>
                            <textarea name="note" rows="2" class="form-control" placeholder="Catatan tambahan tindakan medis..."></textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="kirim_satusehat" value="1" id="procCheckKirimSs" checked>
                                <label class="form-check-label small fw-semibold" for="procCheckKirimSs">
                                    Langsung kirim ke SATUSEHAT (FHIR <code>Procedure</code>) setelah disimpan
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--tm-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary tm-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm tm-btn tm-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Tindakan
                    </button>
                </div>
            </form>
            @else
            <div class="modal-body p-4">
                <div class="alert alert-warning mb-0">
                    Route <code>menu_satu_tindakan_medis_store</code> belum terdaftar.
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Lihat Payload FHIR -->
<div class="modal fade" id="modal-payload-tindakan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-tm-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--tm-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-code text-primary me-2"></i>Payload FHIR Procedure</h5>
                    <small class="text-muted font-mono-code" id="procPayloadSub">-</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <pre class="payload-box mb-0" id="procPayloadContent">{}</pre>
            </div>
            <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--tm-border) !important;">
                <button type="button" class="btn btn-sm btn-outline-secondary tm-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>

<script>
    if (window.jQuery) {
        $(document).ready(function() {
            $('#tableTindakanMedisSs').DataTable({
                responsive: true,
                order: [
                    [2, 'desc']
                ],
                columnDefs: [
                    { orderable: false, targets: [0, 1, 8] }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari no registrasi / kode / tindakan...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ tindakan",
                    emptyTable: "Belum ada data tindakan medis untuk SATUSEHAT.",
                    zeroRecords: "Tidak ada data yang cocok dengan pencarian.",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "<i class='fas fa-angle-right'></i>",
                        previous: "<i class='fas fa-angle-left'></i>"
                    }
                }
            });

            function getSelectedProcIds() {
                const ids = [];
                $('.row-check-proc:checked').each(function() {
                    const val = String($(this).val() || '').trim();
                    if (val && !ids.includes(val)) ids.push(val);
                });
                return ids;
            }

            function refreshProcSelectionToolbar() {
                const ids = getSelectedProcIds();
                $('#selectedProcCount').text(ids.length);
                $('#btnSendSelectedProc').prop('disabled', ids.length === 0);
                if (ids.length > 0) {
                    $('#btnClearSelectedProc').show();
                } else {
                    $('#btnClearSelectedProc').hide();
                }
                const totalChecks = $('.row-check-proc').length;
                $('#checkAllProc').prop('checked', totalChecks > 0 && ids.length === totalChecks);
            }

            $(document).on('change', '#checkAllProc', function() {
                $('.row-check-proc').prop('checked', $(this).is(':checked'));
                refreshProcSelectionToolbar();
            });

            $(document).on('change', '.row-check-proc', function() {
                refreshProcSelectionToolbar();
            });

            $('#btnClearSelectedProc').on('click', function() {
                $('#checkAllProc').prop('checked', false);
                $('.row-check-proc').prop('checked', false);
                refreshProcSelectionToolbar();
            });

            $('#btnSendSelectedProc').on('click', function() {
                const ids = getSelectedProcIds();
                if (ids.length === 0) return;

                const $container = $('#procBatchSelectedIdsContainer').empty();
                ids.forEach(function(idVal) {
                    $container.append(`<input type="hidden" name="selected_records[]" value="${Number(idVal)}">`);
                });

                $('#procBatchModeInput').val('selected');
                $('#procBatchStartDateInput').val($('#filterStartDate').val() || '');
                $('#procBatchEndDateInput').val($('#filterEndDate').val() || '');
                $('#procBatchOnlyUnsentInput').val('1');
                $('#form-batch-send-proc').trigger('submit');
            });

            $('#procModalBatchMode').on('change', function() {
                if ($(this).val() === 'date_range') {
                    $('.proc-date-range-group').show();
                } else {
                    $('.proc-date-range-group').hide();
                }
            }).trigger('change');

            $('#selectIcd9Template').on('change', function() {
                const opt = $(this).find('option:selected');
                const code = opt.val() || '';
                if (code) {
                    $('#procCodeValue').val(code);
                    $('#procCodeDisplay').val(opt.data('display') || '');
                    $('#procCodeSystem').val(opt.data('system') || 'http://hl7.org/fhir/sid/icd-9-cm');
                }
            });

            $(document).on('click', '.btn-lihat-payload-proc', function(e) {
                e.preventDefault();
                const reg = String($(this).attr('data-reg') || '-');
                const kode = String($(this).attr('data-kode') || '-');
                const payload = String($(this).attr('data-payload') || '-');

                $('#procPayloadSub').text(`${reg} • ${kode}`);
                $('#procPayloadContent').text(payload);

                const modalEl = document.getElementById('modal-payload-tindakan');
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            });
        });
    }
</script>
@endsection
