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
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-action-bg: #eef2ff;
        --ent-action-color: #3730a3;
        --ent-action-hover-bg: #4f46e5;
        --ent-action-hover-color: #ffffff;
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-action-bg: #1e293b;
        --ent-action-color: #a5b4fc;
        --ent-action-hover-bg: #4f46e5;
        --ent-action-hover-color: #ffffff;
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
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

    .ent-card>.card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-table-surface {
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

    .ent-stat-box {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 10px 14px;
        min-width: 110px;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        cursor: pointer;
        font-size: 0.82rem;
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
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        color: #ffffff;
    }

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover {
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    .ent-btn-warning {
        background-color: rgba(245, 158, 11, 0.15);
        border: 1px solid rgba(245, 158, 11, 0.4);
        color: #d97706;
    }

    .ent-btn-warning:hover {
        background-color: #f59e0b;
        border-color: #f59e0b;
        color: #ffffff;
    }

    .form-floating-custom {
        position: relative;
    }

    .form-floating-custom label {
        position: absolute;
        top: 5px;
        left: 11px;
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color, #64748b);
        pointer-events: none;
        z-index: 5;
    }

    .form-control {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        font-size: 0.82rem !important;
        min-height: 38px;
        transition: all 0.2s ease;
    }

    .ent-input,
    .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding-top: 18px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        font-size: 0.8rem !important;
        height: 44px !important;
        transition: all 0.2s ease;
    }

    .ent-input:focus,
    .form-control:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .form-floating-custom .select2-container--bootstrap-5 {
        width: 100% !important;
    }

    .form-floating-custom .select2-container--bootstrap-5 .select2-selection {
        height: 44px !important;
        padding-top: 16px !important;
        padding-bottom: 4px !important;
        padding-left: 8px !important;
        padding-right: 28px !important;
        border-radius: 10px !important;
        background-color: var(--ent-surface) !important;
        border: 1px solid var(--ent-grid-border) !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: none !important;
    }

    .form-floating-custom .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        color: var(--ent-text) !important;
        padding-left: 3px !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        background-color: var(--ent-surface) !important;
        color: var(--ent-text) !important;
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        z-index: 1080 !important;
    }

    .select2-container--bootstrap-5 .select2-results__option {
        background-color: var(--ent-surface) !important;
        color: var(--ent-text) !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: var(--ent-indigo) !important;
        color: #ffffff !important;
    }

    .patient-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.18), rgba(2, 132, 199, 0.18));
        border: 1px solid rgba(99, 102, 241, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #6366f1;
        font-size: 0.75rem;
        flex-shrink: 0;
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

    .badge-ok {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-partial {
        background-color: rgba(2, 132, 199, 0.15) !important;
        color: #0284c7 !important;
        border: 1px solid rgba(2, 132, 199, 0.35);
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

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 13px 12px;
        letter-spacing: 0.04em;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 11px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td:not(.action-cell-full) {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td.action-cell-full {
        padding: 0 !important;
        background-color: var(--ent-action-bg) !important;
    }

    .table-custom td.action-cell-full .dropdown>.btn {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        min-height: 54px;
        border-radius: 0 !important;
        border: none !important;
        background-color: var(--ent-action-bg) !important;
        color: var(--ent-action-color) !important;
    }

    .table-custom td.action-cell-full .dropdown>.btn:hover,
    .table-custom td.action-cell-full .dropdown>.btn.show {
        background-color: var(--ent-action-hover-bg) !important;
        color: var(--ent-action-hover-color) !important;
    }

    #tableSatuSehatObservasi_wrapper>.row:first-child,
    #tableSatuSehatObservasi_wrapper .dt-layout-row:first-child {
        padding: 16px 20px 12px 20px;
        margin: 0 !important;
    }

    #tableSatuSehatObservasi_wrapper>.row:last-child,
    #tableSatuSehatObservasi_wrapper .dt-layout-row:last-child {
        padding: 14px 20px 18px 20px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    .page-item.active .page-link {
        background-color: var(--ent-indigo) !important;
        border-color: var(--ent-indigo) !important;
        color: #ffffff !important;
        border-radius: 8px;
    }

    .page-link {
        color: var(--bs-body-color);
        border-radius: 8px;
        margin: 0 2px;
        border: 1px solid var(--ent-grid-border);
        font-weight: 600;
        font-size: 0.8rem;
    }

    .ent-dropdown-menu {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25) !important;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, #ffffff) !important;
        color: var(--bs-body-color);
        overflow: hidden;
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
    }

    .modal-ent-content > form {
        display: flex;
        flex-direction: column;
        min-height: 0;
        flex: 1 1 auto;
    }

    .modal-ent-content .modal-body {
        overflow-y: auto;
        flex: 1 1 auto;
    }

    .payload-box {
        background-color: #0f172a;
        color: #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        max-height: 360px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }
</style>
@endsection

@section('content')
@php
$obsCollection = collect($observations ?? [])->values();
$todayIso      = \Carbon\Carbon::now()->toDateString();

$startDateVal = trim((string) ($startDate ?? request('start_date', $todayIso)));
$endDateVal   = trim((string) ($endDate ?? request('end_date', $startDateVal ?: $todayIso)));
$keywordVal   = trim((string) ($filterKeyword ?? request('keyword', '')));
$dokterVal    = trim((string) ($filterDokter ?? request('dokter', '')));
$statusVal    = strtoupper(trim((string) ($filterStatus ?? request('status', ''))));
$faskesVal    = strtoupper(trim((string) ($selectedFaskes ?? request('faskes_code', $activeConfig->ss_faskes_code ?? ''))));

$dokterOptions = isset($dokterOptions) && collect($dokterOptions)->isNotEmpty()
    ? collect($dokterOptions)->values()
    : $obsCollection->map(fn($item) => trim((string) ($item->nama_dokter ?? $item->doctor_name ?? '')))
        ->filter(fn($v) => $v !== '' && $v !== '-')
        ->unique()
        ->sort()
        ->values();

$indexRoute = route('menu_satu_sehat_observasi', ['akses' => $akses, 'id' => $code]);

$sendBatchRoute = Route::has('menu_satu_sehat_observasi_send_batch')
    ? route('menu_satu_sehat_observasi_send_batch', ['akses' => $akses, 'id' => $code])
    : null;
@endphp

<!-- Banner Header Enterprise -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-heartbeat fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-wave-square me-1"></i> SATUSEHAT FHIR OBSERVATION
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">1 Registrasi = 1 Baris • Batch Send</span>
                                @if(!empty($activeConfig))
                                <span class="ent-badge" style="background: rgba(16, 185, 129, 0.18); border: 1px solid rgba(16, 185, 129, 0.4); color: #6ee7b7;">
                                    {{ strtoupper($activeConfig->ss_environment ?? 'STAGING') }} • {{ $faskesVal ?: $activeConfig->ss_faskes_code }}
                                </span>
                                @endif
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: white;">Observasi &amp; Tanda Vital SATUSEHAT</h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Periode: <strong class="font-mono-code text-white">{{ $startDateVal ?: '-' }}</strong> s/d <strong class="font-mono-code text-white">{{ $endDateVal ?: '-' }}</strong> • Pilih beberapa registrasi atau gunakan <strong>Send All</strong>.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end">
                        <div class="d-flex justify-content-lg-end gap-2 mb-2 flex-wrap">
                            <div class="ent-stat-box text-start">
                                <div class="small" style="color: #94a3b8; font-size: 0.65rem; font-weight: 700;">REGISTRASI</div>
                                <div class="fw-bold font-mono-code fs-6">{{ $cntRegistrasi ?? $obsCollection->count() }}</div>
                            </div>
                            <div class="ent-stat-box text-start">
                                <div class="small" style="color: #6ee7b7; font-size: 0.65rem; font-weight: 700;">ITEM TERKIRIM</div>
                                <div class="fw-bold font-mono-code fs-6 text-success">{{ $cntSuccess ?? 0 }}</div>
                            </div>
                            <div class="ent-stat-box text-start">
                                <div class="small" style="color: #fcd34d; font-size: 0.65rem; font-weight: 700;">ITEM PENDING</div>
                                <div class="fw-bold font-mono-code fs-6 text-warning">{{ $cntPending ?? 0 }}</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-lg-end gap-2 flex-wrap">
                            <button type="button" class="btn ent-btn btn-light px-3 py-2" data-bs-toggle="modal" data-bs-target="#modal-input-observasi">
                                <i class="fas fa-plus me-1 text-primary"></i> Input Observasi
                            </button>
                            <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" data-bs-toggle="modal" data-bs-target="#modal-send-all-observasi">
                                <i class="fas fa-paper-plane me-1"></i> Send All SATUSEHAT
                            </button>
                            <a href="{{ $indexRoute }}" class="btn ent-btn ent-btn-primary px-3 py-2">
                                <span class="fas fa-sync-alt me-1"></span> Refresh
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

<!-- Batch Action Bar untuk Pilihan Checkbox -->
<div class="ent-card mb-3" id="batchSelectionBar">
    <div class="card-body py-2.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-table-surface">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code py-2 px-3">
                <i class="fas fa-check-double me-1"></i> <span id="selectedRegCount">0</span> Registrasi Dipilih
            </span>
            <button type="button" id="btnSendSelectedRegs" class="btn btn-sm ent-btn ent-btn-success py-1.5 px-3" disabled>
                <i class="fas fa-paper-plane me-1"></i> Kirim Pilihan ke SATUSEHAT
            </button>
            <button type="button" id="btnClearSelectedRegs" class="btn btn-sm btn-outline-secondary ent-btn py-1.5 px-3" style="display: none;">
                <i class="fas fa-times me-1"></i> Batal Pilih
            </button>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1.5 px-3" data-bs-toggle="modal" data-bs-target="#modal-send-all-observasi">
                <i class="fas fa-calendar-range me-1"></i> Kirim by Range Tanggal / Semua Pending
            </button>
        </div>
    </div>
</div>

<!-- Main Table Card with Integrated Filter Bar -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4">
        <form id="form-filter-ss-observasi" method="GET" action="{{ $indexRoute }}">
            @if($faskesVal !== '')
            <input type="hidden" name="faskes_code" value="{{ $faskesVal }}">
            @endif

            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <a href="{{ $indexRoute }}" class="btn ent-btn ent-btn-primary px-3 fw-semibold d-flex align-items-center gap-2" style="height: 44px;">
                        <i class="fas fa-sync-alt"></i> Hari Ini
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterTanggalAwal">Tanggal Awal</label>
                        <input class="form-control ent-input" type="date" id="filterTanggalAwal" name="start_date" value="{{ $startDateVal }}" />
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterTanggalAkhir">Tanggal Akhir</label>
                        <input class="form-control ent-input" type="date" id="filterTanggalAkhir" name="end_date" value="{{ $endDateVal }}" />
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterKeyword">Cari Reg / RM / Pasien / LOINC</label>
                        <input class="form-control ent-input" type="text" id="filterKeyword" name="keyword" value="{{ $keywordVal }}" placeholder="Ketik kata kunci..." />
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterDokter">Dokter Penanggung Jawab</label>
                        <select class="form-select ent-input select2-filter-ss-obs" id="filterDokter" name="dokter" data-placeholder="Semua Dokter">
                            <option value="">Semua Dokter</option>
                            @foreach($dokterOptions as $dok)
                            <option value="{{ $dok }}" {{ strcasecmp($dokterVal, $dok) === 0 ? 'selected' : '' }}>{{ $dok }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label for="filterStatus">Status</label>
                        <select class="form-select ent-input select2-filter-ss-obs" id="filterStatus" name="status" data-placeholder="Semua Status">
                            <option value="">Semua Status</option>
                            @foreach(['SUCCESS', 'PARTIAL', 'PENDING', 'FAILED'] as $stOpt)
                            <option value="{{ $stOpt }}" {{ $statusVal === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-auto d-flex gap-2">
                    <button type="submit" id="btnSearchSsObs" class="btn ent-btn ent-btn-warning px-3 d-flex align-items-center justify-content-center" style="height: 44px;" title="Terapkan Filter">
                        <i class="fas fa-search"></i>
                    </button>
                    <button type="button" id="btnResetFilter" onclick="resetSsObservasiFilter()" class="btn ent-btn btn-outline-secondary px-3 d-flex align-items-center justify-content-center" style="height: 44px;" title="Reset Semua Filter">
                        <i class="fas fa-rotate-left"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive pb-3">
            <table id="tableSatuSehatObservasi" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">
                            <input type="checkbox" class="form-check-input" id="checkAllRegistrasi" title="Pilih Semua Registrasi">
                        </th>
                        <th class="text-center" style="width: 4%;">#</th>
                        <th class="text-center" style="width: 5%;">NO</th>
                        <th style="width: 12%;">TANGGAL</th>
                        <th style="width: 22%;">NO. REGISTRASI &amp; PASIEN</th>
                        <th style="width: 15%;">DOKTER PJ</th>
                        <th style="width: 19%;">RINGKASAN OBSERVASI</th>
                        <th class="text-center" style="width: 9%;">STATUS</th>
                        <th class="text-center" style="width: 11%;">DETAIL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($obsCollection as $idx => $g)
                    @php
                    $stOverall = strtoupper((string) ($g->overall_status ?? 'PENDING'));
                    if ($stOverall === 'SUCCESS') {
                        $badgeClass = 'badge-ok';
                    } elseif ($stOverall === 'PARTIAL') {
                        $badgeClass = 'badge-partial';
                    } elseif ($stOverall === 'FAILED') {
                        $badgeClass = 'badge-fail';
                    } else {
                        $badgeClass = 'badge-wait';
                    }
                    $rawDate = $g->latest_date ?? null;
                    $tglIso = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('Y-m-d') : '';
                    $tglView = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d/m/Y H:i') : '-';
                    $dokterNama = trim((string) ($g->nama_dokter ?? '-'));
                    $pasienNama = trim((string) ($g->nama_pasien ?? ''));
                    $noRm = trim((string) ($g->no_rm ?? '-'));
                    $displayLabel = $pasienNama !== '' ? $pasienNama : $noRm;
                    $initial = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $displayLabel) ?: 'P', 0, 3));
                    $regKey = trim((string) ($g->no_registrasi ?? '-')) ?: '-';
                    @endphp
                    <tr data-tanggal="{{ $tglIso }}" data-dokter="{{ $dokterNama }}" data-status="{{ $stOverall }}">
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input row-check-reg" value="{{ e($regKey) }}">
                        </td>
                        <td class="action-cell-full text-center align-middle">
                            <div class="dropdown">
                                <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Menu Aksi">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu ent-dropdown-menu py-2">
                                    <li>
                                        <a class="dropdown-item fw-semibold py-2 btn-buka-detail-obs" href="#" data-reg="{{ e($regKey) }}">
                                            <i class="fas fa-list-check me-2 text-primary"></i> Lihat Detail Observasi ({{ $g->item_count ?? 0 }})
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td class="text-center fw-semibold">{{ $idx + 1 }}</td>
                        <td class="font-mono-code small" data-order="{{ $tglIso }}">{{ $tglView }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="patient-avatar">{{ $initial }}</div>
                                <div>
                                    <div class="fw-bold font-mono-code" style="font-size: 0.82rem;">{{ $regKey }}</div>
                                    <div class="small text-muted">{{ $displayLabel }} <span class="font-mono-code">({{ $noRm }})</span></div>
                                    @if(!empty($g->ihs_encounter_id))
                                    <div class="small text-success font-mono-code" style="font-size: 0.68rem;">Enc: {{ $g->ihs_encounter_id }}</div>
                                    @else
                                    <div class="small text-warning" style="font-size: 0.68rem;">Encounter belum tersinkron</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size: 0.8rem;"><i class="fas fa-user-md text-primary me-1"></i> {{ $dokterNama }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code">
                                    {{ $g->item_count ?? 0 }} Item LOINC
                                </span>
                                <span class="small text-muted font-mono-code">({{ $g->sent_count ?? 0 }}/{{ $g->item_count ?? 0 }} terkirim)</span>
                            </div>
                            <div class="small font-mono-code text-truncate" style="max-width: 260px;" title="{{ $g->summary_text }}">
                                {{ $g->summary_text }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="ent-badge {{ $badgeClass }}">{{ $stOverall }}</span>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm ent-btn ent-btn-primary py-1.5 px-3 btn-buka-detail-obs" data-reg="{{ e($regKey) }}">
                                <i class="fas fa-eye me-1"></i> Detail
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Form Batch Send Tersembunyi -->
@if($sendBatchRoute)
<form id="form-batch-send-obs" method="POST" action="{{ $sendBatchRoute }}" class="d-none">
    @csrf
    <input type="hidden" name="batch_mode" id="batchModeInput" value="selected">
    <input type="hidden" name="start_date" id="batchStartDateInput" value="{{ $startDateVal }}">
    <input type="hidden" name="end_date" id="batchEndDateInput" value="{{ $endDateVal }}">
    <input type="hidden" name="only_unsent" id="batchOnlyUnsentInput" value="1">
    <div id="batchSelectedRegsContainer"></div>
</form>
@endif

<!-- Log API Terakhir Observation -->
@if(isset($recentLogs) && $recentLogs->isNotEmpty())
<div class="ent-card mb-3">
    <div class="card-header py-2.5 px-3 px-md-4">
        <div class="fw-bold small text-uppercase"><i class="fas fa-terminal me-2 text-primary"></i>Log API Terakhir (FHIR Observation)</div>
    </div>
    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th style="width: 15%;">WAKTU</th>
                        <th style="width: 15%;">NO. REGISTRASI</th>
                        <th style="width: 10%;">METHOD</th>
                        <th class="text-center" style="width: 10%;">HTTP</th>
                        <th style="width: 50%;">ENDPOINT / RINGKASAN RESPON</th>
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
                        <td class="text-center"><span class="ent-badge {{ $httpBadge }}">{{ $httpCode ?: '-' }}</span></td>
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
<!-- Modal Send All by Range Tanggal / Semua Pending -->
<div class="modal fade" id="modal-send-all-observasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-paper-plane text-success me-2"></i>Send All Observation ke SATUSEHAT</h5>
                    <small class="text-muted">Kirim massal berdasarkan rentang tanggal atau seluruh data pending.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            @if($sendBatchRoute)
            <form method="POST" action="{{ $sendBatchRoute }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Mode Pengiriman Batch</label>
                            <select name="batch_mode" id="modalBatchMode" class="form-select" style="padding-top: 6px !important; height: 38px !important;">
                                <option value="date_range">Berdasarkan Rentang Tanggal (Tanggal Awal s/d Akhir)</option>
                                <option value="all">Seluruh Data Observation (Pending / Belum Terkirim)</option>
                            </select>
                        </div>

                        <div class="col-md-6 batch-date-fields">
                            <label class="form-label small fw-bold">Tanggal Awal</label>
                            <input type="date" name="start_date" id="modalBatchStartDate" class="form-control" value="{{ $startDateVal }}">
                        </div>

                        <div class="col-md-6 batch-date-fields">
                            <label class="form-label small fw-bold">Tanggal Akhir</label>
                            <input type="date" name="end_date" id="modalBatchEndDate" class="form-control" value="{{ $endDateVal }}">
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="only_unsent" value="1" id="modalOnlyUnsent" checked>
                                <label class="form-check-label small fw-semibold" for="modalOnlyUnsent">
                                    Hanya kirim yang belum terkirim (<code>pending</code> / <code>failed</code> / belum ada IHS Resource ID)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-success px-4">
                        <i class="fas fa-paper-plane me-1"></i> Proses Send All
                    </button>
                </div>
            </form>
            @else
            <div class="modal-body p-4">
                <div class="alert alert-warning mb-0">
                    Route <code>menu_satu_sehat_observasi_send_batch</code> belum terdaftar.
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Detail Hasil Observasi per No. Registrasi -->
<div class="modal fade" id="modal-detail-observasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-stethoscope text-primary me-2"></i>Detail Hasil Observasi — <span class="font-mono-code text-primary" id="detailObsReg">-</span></h5>
                    <small class="text-muted" id="detailObsMeta">-</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">NO</th>
                                <th style="width: 14%;">KODE LOINC</th>
                                <th style="width: 26%;">NAMA OBSERVASI</th>
                                <th style="width: 16%;">NILAI &amp; SATUAN</th>
                                <th style="width: 17%;">ID SATUSEHAT</th>
                                <th class="text-center" style="width: 10%;">STATUS</th>
                                <th class="text-center" style="width: 12%;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="detailObsTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--ent-grid-border) !important;">
                <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Input Observasi Vital Signs -->
<div class="modal fade" id="modal-input-observasi" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-heartbeat text-primary me-2"></i>Input Observasi / Vital Signs (FHIR Observation)</h5>
                    <small class="text-muted">Catat nilai observasi LOINC ke <code>ss_clinical_resource</code> dan kirim ke SATUSEHAT.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            @if(Route::has('menu_satu_sehat_observasi_store'))
            <form method="POST" action="{{ route('menu_satu_sehat_observasi_store', ['akses' => $akses, 'id' => $code]) }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Kunjungan / Encounter <span class="text-danger">*</span></label>
                            <select name="no_registrasi" class="form-select" style="padding-top: 6px !important; height: 38px !important;" required>
                                <option value="">-- Pilih No. Registrasi / Pasien --</option>
                                @foreach(($encounters ?? collect()) as $enc)
                                <option value="{{ $enc->no_registrasi }}">
                                    {{ $enc->no_registrasi }} — {{ $enc->patient_name ?? $enc->no_rm }} {{ !empty($enc->ihs_encounter_id) ? '(IHS Encounter OK)' : '(Belum ada IHS Encounter)' }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Template Vital Signs LOINC (Otomatis Isi Kode &amp; Satuan)</label>
                            <select id="selectLoincTemplate" class="form-select" style="padding-top: 6px !important; height: 38px !important;">
                                <option value="">-- Pilih Template LOINC atau Isi Manual --</option>
                                @foreach(($loincVitalCatalog ?? []) as $item)
                                <option value="{{ $item['code'] }}"
                                    data-display="{{ $item['display'] }}"
                                    data-unit="{{ $item['ucum'] }}">
                                    {{ $item['label'] }} [{{ $item['code'] }}]
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode LOINC <span class="text-danger">*</span></label>
                            <input type="text" id="obsLoincCode" name="loinc_code" class="form-control font-mono-code" placeholder="Contoh: 8867-4" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama / Display LOINC <span class="text-danger">*</span></label>
                            <input type="text" id="obsLoincDisplay" name="loinc_display" class="form-control" placeholder="Contoh: Heart rate" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nilai Observasi (Angka) <span class="text-danger">*</span></label>
                            <input type="number" step="any" name="nilai_angka" class="form-control font-mono-code" placeholder="Contoh: 80 atau 36.5" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Satuan UCUM</label>
                            <input type="text" id="obsSatuanUcum" name="satuan_ucum" class="form-control font-mono-code" placeholder="Contoh: /min, Cel, %, mm[Hg], kg, cm">
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="kirim_satusehat" value="1" id="obsCheckKirimSs" checked>
                                <label class="form-check-label small fw-semibold" for="obsCheckKirimSs">
                                    Langsung kirim ke SATUSEHAT (FHIR <code>Observation</code>) setelah disimpan
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Observasi
                    </button>
                </div>
            </form>
            @else
            <div class="modal-body p-4">
                <div class="alert alert-warning mb-0">
                    Tambahkan route <code>menu_satu_sehat_observasi_store</code> terlebih dahulu untuk mengaktifkan penyimpanan langsung dari modal.
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Lihat Payload FHIR -->
<div class="modal fade" id="modal-payload-observasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-code text-primary me-2"></i>Payload FHIR Observation</h5>
                    <small class="text-muted font-mono-code" id="payloadModalSub">-</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <pre class="payload-box mb-0" id="payloadModalContent">{}</pre>
            </div>
            <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--ent-grid-border) !important;">
                <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    let ssObsTableInstance = null;
    const indexObsUrl = @json($indexRoute);
    const faskesCodeVal = @json($faskesVal);
    const sendObsUrl = "{{ Route::has('menu_satu_sehat_observasi_send') ? route('menu_satu_sehat_observasi_send', ['akses' => $akses, 'id' => $code]) : '' }}";
    const csrfTokenVal = "{{ csrf_token() }}";

    const obsGroupsMap = {
        @foreach($obsCollection as $g)
        @php
            $regKey = trim((string) ($g->no_registrasi ?? '-')) ?: '-';
            $rawDate = $g->latest_date ?? null;
            $tglView = $rawDate ? \Carbon\Carbon::parse($rawDate)->format('d/m/Y H:i') : '-';
            $pasienNama = trim((string) ($g->nama_pasien ?? ''));
            $noRm = trim((string) ($g->no_rm ?? '-'));
            $displayLabel = $pasienNama !== '' ? $pasienNama : $noRm;
            $dokterNama = trim((string) ($g->nama_dokter ?? '-'));
            $stOverall = strtoupper((string) ($g->overall_status ?? 'PENDING'));
        @endphp
        {!! json_encode($regKey) !!}: {
            no_registrasi: {!! json_encode($regKey) !!},
            no_rm: {!! json_encode($noRm) !!},
            nama_pasien: {!! json_encode($displayLabel) !!},
            nama_dokter: {!! json_encode($dokterNama) !!},
            ihs_encounter_id: {!! json_encode((string) ($g->ihs_encounter_id ?? '')) !!},
            tanggal: {!! json_encode($tglView) !!},
            overall_status: {!! json_encode($stOverall) !!},
            items: [
                @foreach(($g->items ?? []) as $it)
                @php
                    $stItem = strtoupper(strtolower((string) ($it->status_view ?? 'pending')));
                @endphp
                {
                    record_id: {{ (int) ($it->record_id ?? 0) }},
                    loinc_code: {!! json_encode((string) ($it->loinc_code_view ?? '-')) !!},
                    loinc_display: {!! json_encode((string) ($it->loinc_disp_view ?? '-')) !!},
                    nilai: {!! json_encode((string) ($it->nilai_view ?? '-')) !!},
                    obs_id: {!! json_encode((string) ($it->obs_id_view ?? '')) !!},
                    status: {!! json_encode($stItem) !!},
                    kirim_label: {!! json_encode((string) ($it->kirim_label_view ?? 'BELUM TERKIRIM')) !!},
                    error_message: {!! json_encode((string) ($it->last_error_message ?? '')) !!},
                    payload: {!! json_encode((string) ($it->pretty_payload_view ?? '-')) !!}
                },
                @endforeach
            ]
        },
        @endforeach
    };

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getGroupDataByReg(regCode) {
        const key = String(regCode ?? '').trim();
        return Object.prototype.hasOwnProperty.call(obsGroupsMap, key) ? obsGroupsMap[key] : null;
    }

    function getSelectedRegs() {
        const regs = [];
        $('.row-check-reg:checked').each(function() {
            const val = String($(this).val() || '').trim();
            if (val && !regs.includes(val)) {
                regs.push(val);
            }
        });
        return regs;
    }

    function refreshSelectionToolbar() {
        const selected = getSelectedRegs();
        const cnt = selected.length;
        $('#selectedRegCount').text(cnt);
        $('#btnSendSelectedRegs').prop('disabled', cnt === 0);
        $('#btnClearSelectedRegs').toggle(cnt > 0);

        const totalChecks = $('.row-check-reg').length;
        $('#checkAllRegistrasi').prop('checked', totalChecks > 0 && cnt === totalChecks);
    }

    function initSelect2SsObs(selector) {
        if (!(window.jQuery && $.fn.select2)) return;
        $(selector).each(function() {
            const $el = $(this);
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            $el.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $el.data('placeholder') || 'Pilih',
                allowClear: true
            });
        });
    }

    function applySsObservasiFilter(submitServer = false) {
        if (submitServer) {
            const form = document.getElementById('form-filter-ss-observasi');
            if (form) {
                form.submit();
                return;
            }
        }
        if (ssObsTableInstance) {
            ssObsTableInstance.search(String($('#filterKeyword').val() || '').trim()).draw();
        }
    }

    function resetSsObservasiFilter() {
        const url = new URL(indexObsUrl, window.location.origin);
        if (faskesCodeVal) {
            url.searchParams.set('faskes_code', faskesCodeVal);
        }
        url.searchParams.set('start_date', '');
        url.searchParams.set('end_date', '');
        window.location.href = url.toString();
    }

    if (window.jQuery) {
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (!settings || !settings.nTable || settings.nTable.id !== 'tableSatuSehatObservasi') {
                return true;
            }

            const rowNode = settings.aoData[dataIndex]?.nTr;
            if (!rowNode) return true;

            const tglRow = String(rowNode.getAttribute('data-tanggal') || '').trim();
            const dokRow = String(rowNode.getAttribute('data-dokter') || '').trim().toLowerCase();
            const stRow = String(rowNode.getAttribute('data-status') || '').trim().toUpperCase();

            const tglAwal = String($('#filterTanggalAwal').val() || '').trim();
            const tglAkhir = String($('#filterTanggalAkhir').val() || '').trim();
            const dokVal = String($('#filterDokter').val() || '').trim().toLowerCase();
            const stVal = String($('#filterStatus').val() || '').trim().toUpperCase();

            if (tglAwal && tglRow && tglRow < tglAwal) return false;
            if (tglAkhir && tglRow && tglRow > tglAkhir) return false;
            if (dokVal && dokRow !== dokVal) return false;
            if (stVal && stRow !== stVal) return false;

            return true;
        });

        $(document).ready(function() {
            initSelect2SsObs('.select2-filter-ss-obs');

            ssObsTableInstance = $('#tableSatuSehatObservasi').DataTable({
                responsive: true,
                order: [
                    [3, 'desc']
                ],
                columnDefs: [
                    { orderable: false, targets: [0, 1, 8] }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari data...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ registrasi",
                    emptyTable: "Belum ada data observasi / vital signs untuk rentang filter ini.",
                    zeroRecords: "Tidak ada data yang cocok dengan filter.",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "<i class='fas fa-angle-right'></i>",
                        previous: "<i class='fas fa-angle-left'></i>"
                    }
                }
            });

            if (String($('#filterKeyword').val() || '').trim() !== '') {
                ssObsTableInstance.search(String($('#filterKeyword').val() || '').trim()).draw();
            }

            $(document).on('change', '#checkAllRegistrasi', function() {
                $('.row-check-reg').prop('checked', $(this).is(':checked'));
                refreshSelectionToolbar();
            });

            $(document).on('change', '.row-check-reg', refreshSelectionToolbar);

            $('#btnClearSelectedRegs').on('click', function() {
                $('#checkAllRegistrasi').prop('checked', false);
                $('.row-check-reg').prop('checked', false);
                refreshSelectionToolbar();
            });

            $('#btnSendSelectedRegs').on('click', function() {
                const selected = getSelectedRegs();
                if (selected.length === 0) return;

                const $container = $('#batchSelectedRegsContainer').empty();
                selected.forEach(function(regNo) {
                    $container.append(`<input type="hidden" name="selected_regs[]" value="${escapeHtml(regNo)}">`);
                });

                $('#batchModeInput').val('selected');
                $('#batchStartDateInput').val($('#filterTanggalAwal').val() || '');
                $('#batchEndDateInput').val($('#filterTanggalAkhir').val() || '');
                $('#batchOnlyUnsentInput').val('1');
                $('#form-batch-send-obs').trigger('submit');
            });

            $('#modalBatchMode').on('change', function() {
                $('.batch-date-fields').toggle($(this).val() === 'date_range');
            }).trigger('change');

            $('#modal-send-all-observasi').on('show.bs.modal', function() {
                if ($('#filterTanggalAwal').val()) {
                    $('#modalBatchStartDate').val($('#filterTanggalAwal').val());
                }
                if ($('#filterTanggalAkhir').val()) {
                    $('#modalBatchEndDate').val($('#filterTanggalAkhir').val());
                }
            });

            // Filter tanggal/dokter/status langsung submit ke server agar hasil tidak terpotong limit(500)
            $('#filterTanggalAwal, #filterTanggalAkhir, #filterDokter, #filterStatus').on('change', function() {
                applySsObservasiFilter(true);
            });

            $('#filterKeyword').on('keyup', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    applySsObservasiFilter(true);
                    return;
                }
                applySsObservasiFilter(false);
            });

            $('#selectLoincTemplate').on('change', function() {
                const selected = $(this).find('option:selected');
                if (selected.val()) {
                    $('#obsLoincCode').val(selected.val());
                    $('#obsLoincDisplay').val(selected.data('display') || '');
                    $('#obsSatuanUcum').val(selected.data('unit') || '');
                }
            });

            $(document).on('click', '.btn-buka-detail-obs', function(e) {
                e.preventDefault();
                const regCode = String($(this).attr('data-reg') || '-').trim();
                const group = getGroupDataByReg(regCode);

                $('#detailObsReg').text(regCode);
                if (!group) {
                    $('#detailObsMeta').text('Detail observasi tidak ditemukan.');
                    $('#detailObsTableBody').html('<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data rincian observasi.</td></tr>');
                } else {
                    const encLabel = group.ihs_encounter_id ? `IHS Encounter: ${group.ihs_encounter_id}` : 'IHS Encounter belum tersedia';
                    $('#detailObsMeta').text(`Pasien: ${group.nama_pasien || '-'} (${group.no_rm || '-'}) • Dokter: ${group.nama_dokter || '-'} • ${encLabel} • ${group.tanggal || '-'}`);

                    const items = Array.isArray(group.items) ? group.items : [];
                    if (items.length === 0) {
                        $('#detailObsTableBody').html('<tr><td colspan="7" class="text-center py-4 text-muted">Belum ada item observasi untuk registrasi ini.</td></tr>');
                    } else {
                        let htmlRows = '';
                        items.forEach((it, index) => {
                            const st = String(it.status || 'PENDING').toUpperCase();
                            const badgeCls = st === 'SUCCESS' ? 'badge-ok' : (st === 'FAILED' ? 'badge-fail' : 'badge-wait');
                            const hasRecId = Number(it.record_id || 0) > 0 && sendObsUrl !== '';
                            const btnSendLabel = it.obs_id ? 'Update' : 'Kirim';

                            const sendActionHtml = hasRecId
                                ? `<form method="POST" action="${escapeHtml(sendObsUrl)}" class="d-inline">
                                        <input type="hidden" name="_token" value="${escapeHtml(csrfTokenVal)}">
                                        <input type="hidden" name="record_id" value="${Number(it.record_id)}">
                                        <button type="submit" class="btn btn-xs btn-sm ent-btn ent-btn-primary py-1 px-2">
                                            <i class="fas fa-paper-plane me-1"></i>${btnSendLabel}
                                        </button>
                                   </form>`
                                : '';

                            htmlRows += `
                                <tr>
                                    <td class="text-center fw-semibold">${index + 1}</td>
                                    <td class="font-mono-code fw-bold text-primary">${escapeHtml(it.loinc_code)}</td>
                                    <td>
                                        <div class="fw-semibold">${escapeHtml(it.loinc_display)}</div>
                                        ${it.error_message ? `<div class="small text-danger mt-1"><i class="fas fa-circle-xmark me-1"></i>${escapeHtml(it.error_message)}</div>` : ''}
                                    </td>
                                    <td class="font-mono-code fw-bold">${escapeHtml(it.nilai)}</td>
                                    <td class="font-mono-code small">${it.obs_id ? escapeHtml(it.obs_id) : '<span class="text-muted">Belum terkirim</span>'}</td>
                                    <td class="text-center"><span class="ent-badge ${badgeCls}">${escapeHtml(st)}</span></td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1 align-items-center">
                                            ${sendActionHtml}
                                            <button type="button" class="btn btn-xs btn-sm btn-outline-secondary py-1 px-2 btn-lihat-payload-item"
                                                data-reg="${escapeHtml(regCode)}"
                                                data-loinc="${escapeHtml(it.loinc_code + ' - ' + it.loinc_display)}"
                                                data-payload="${escapeHtml(it.payload || '-')}">
                                                <i class="fas fa-code me-1"></i>Payload
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        });
                        $('#detailObsTableBody').html(htmlRows);
                    }
                }

                const detailModalEl = document.getElementById('modal-detail-observasi');
                if (detailModalEl) {
                    bootstrap.Modal.getOrCreateInstance(detailModalEl).show();
                }
            });

            $(document).on('click', '.btn-lihat-payload-item', function(e) {
                e.preventDefault();
                $('#payloadModalSub').text(`${$(this).attr('data-reg') || '-'} • LOINC: ${$(this).attr('data-loinc') || '-'}`);
                $('#payloadModalContent').text($(this).attr('data-payload') || '-');

                const modalEl = document.getElementById('modal-payload-observasi');
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            });
        });
    }
</script>
@endsection
