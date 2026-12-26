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

    .badge-wait {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-ss {
        background-color: rgba(14, 165, 233, 0.15) !important;
        color: #0ea5e9 !important;
        border: 1px solid rgba(14, 165, 233, 0.35);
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

    #tablePoliDiagnosa_wrapper>.row:first-child,
    #tablePoliDiagnosa_wrapper .dt-layout-row:first-child {
        padding: 16px 20px 12px 20px;
        margin: 0 !important;
    }

    #tablePoliDiagnosa_wrapper>.row:last-child,
    #tablePoliDiagnosa_wrapper .dt-layout-row:last-child {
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
    }
</style>
@endsection

@section('content')
<!-- Banner Header Enterprise -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-user-md fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-hospital-user me-1"></i> {{ env('APP_LABEL', 'HIS') }} POLIKLINIK
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Diagnosa Dokter (ICD-10)</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: white;">Diagnosa Dokter Poliklinik</h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola diagnosa ICD-10 pasien poliklinik dan sinkronisasi FHIR Condition SATUSEHAT.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end d-flex justify-content-lg-end gap-2 flex-wrap">
                        <a href="{{ route('menu_satu_sehat_diagnosa', ['akses' => $akses, 'id' => $code]) }}" class="btn ent-btn btn-light px-3 py-2">
                            <i class="fas fa-notes-medical me-1 text-primary"></i> Monitor SATUSEHAT
                        </a>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3.5 py-2" onclick="loadPoliDiagnosaTable();">
                            <span class="fas fa-sync-alt me-1"></span> Refresh Data
                        </button>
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

<!-- Main Table Card with Integrated Filter Bar -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4">
        <form id="form-filter-poli-diagnosa" onsubmit="event.preventDefault(); loadPoliDiagnosaTable();">
            <div class="row g-2 align-items-center">
                <!-- Tombol Refresh -->
                <div class="col-auto">
                    <button type="button" onclick="loadPoliDiagnosaTable()" class="btn ent-btn ent-btn-primary px-3 fw-semibold d-flex align-items-center gap-2" style="height: 44px;">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>

                <!-- Tanggal Awal -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label>Tanggal Awal</label>
                        <input class="form-control ent-input" type="date" id="start_date" name="start_date" value="{{ $startDate ?? '' }}" />
                    </div>
                </div>

                <!-- Tanggal Akhir -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label>Tanggal Akhir</label>
                        <input class="form-control ent-input" type="date" id="end_date" name="end_date" value="{{ $endDate ?? '' }}" />
                    </div>
                </div>

                <!-- No Reg / Nama / RM -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label>No Reg / RM / Pasien</label>
                        <input class="form-control ent-input" type="text" id="keyword" name="keyword" placeholder="Cari Reg / Pasien..." />
                    </div>
                </div>

                <!-- Poliklinik -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label>Poliklinik</label>
                        <select class="form-select ent-input select2-filter-poli-diag" id="poli_id" name="poli_id" data-placeholder="Semua Poli">
                            <option value="">Semua Poli</option>
                            @foreach(($polis ?? collect()) as $poli)
                            <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Dokter Penanggung Jawab -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label>Dokter Penanggung Jawab</label>
                        <select class="form-select ent-input select2-filter-poli-diag" id="dokter" name="dokter" data-placeholder="Semua Dokter">
                            <option value="">Semua Dokter</option>
                            @foreach(($doctors ?? collect()) as $doc)
                            <option value="{{ $doc->nama_dokter }}">{{ $doc->nama_dokter }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Status Diagnosa -->
                <div class="col-12 col-sm-6 col-md">
                    <div class="form-floating-custom">
                        <label>Status Diagnosa</label>
                        <select class="form-select ent-input select2-filter-poli-diag" id="status" name="status" data-placeholder="Semua Status">
                            <option value="">Semua Status</option>
                            <option value="SUDAH DIAGNOSA">SUDAH DIAGNOSA</option>
                            <option value="BELUM DIAGNOSA">BELUM DIAGNOSA</option>
                        </select>
                    </div>
                </div>

                <!-- Tombol Submit Filter -->
                <div class="col-auto">
                    <button type="submit" class="btn ent-btn ent-btn-warning px-3 d-flex align-items-center justify-content-center" style="height: 44px;" title="Terapkan Filter">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive pb-3">
            <table id="tablePoliDiagnosa" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">#</th>
                        <th class="text-center" style="width: 5%;">NO</th>
                        <th style="width: 17%;">NO. REGISTRASI &amp; POLI</th>
                        <th style="width: 18%;">NAMA PASIEN</th>
                        <th style="width: 16%;">DOKTER PENANGGUNG JAWAB</th>
                        <th style="width: 22%;">DIAGNOSA ICD-10</th>
                        <th class="text-center" style="width: 10%;">STATUS</th>
                        <th class="text-center" style="width: 8%;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data dimuat dinamis via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<!-- Modal Input Diagnosa Dokter -->
<div class="modal fade" id="modal-input-diagnosa" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-stethoscope text-primary me-2"></i>Input Diagnosa ICD-10 Dokter</h5>
                    <small class="text-muted font-mono-code" id="modalSubInfoPasien">-</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('poliklinik_diagnosa_doctor_store', ['akses' => $akses, 'id' => $code]) }}">
                @csrf
                <input type="hidden" name="no_registrasi" id="modal_no_registrasi" value="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jenis Diagnosa</label>
                            <select name="jenis_diagnosa" class="form-select" style="padding-top: 6px !important; height: 38px !important;">
                                <option value="UTAMA">Diagnosa Utama (Primary)</option>
                                <option value="SEKUNDER">Diagnosa Sekunder (Secondary)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Status Klinis (FHIR)</label>
                            <select name="clinical_status" class="form-select" style="padding-top: 6px !important; height: 38px !important;">
                                <option value="active" selected>active (Active)</option>
                                <option value="recurrence">recurrence (Recurrence)</option>
                                <option value="relapse">relapse (Relapse)</option>
                                <option value="inactive">inactive (Inactive)</option>
                                <option value="remission">remission (Remission)</option>
                                <option value="resolved">resolved (Resolved)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode ICD-10 <span class="text-danger">*</span></label>
                            <input type="text" id="modalIcdCode" name="icd10_code" list="modalIcd10List"
                                class="form-control font-mono-code"
                                placeholder="Ketik/pilih: J06.9 / E11.9" required>
                            <datalist id="modalIcd10List">
                                @foreach(($icd10List ?? collect()) as $icd)
                                <option value="{{ $icd->icd10_code }}" data-display="{{ $icd->icd10_display }}">
                                    {{ $icd->icd10_code }} — {{ $icd->icd10_display }}
                                </option>
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama / Deskripsi Diagnosa ICD-10 <span class="text-danger">*</span></label>
                            <input type="text" id="modalIcdDisplay" name="icd10_display"
                                class="form-control"
                                placeholder="Deskripsi diagnosa sesuai ICD-10" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold">Catatan Klinis / Anamnesis Dokter (Opsional)</label>
                            <textarea name="catatan_dokter" rows="2" class="form-control" placeholder="Keluhan utama, pemeriksaan fisik, atau catatan dokter..."></textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="kirim_satusehat" value="1" id="modalCheckKirimSs" checked>
                                <label class="form-check-label small fw-semibold" for="modalCheckKirimSs">
                                    Langsung kirim ke SATUSEHAT (FHIR <code>Condition</code>) setelah disimpan
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Diagnosa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="form-delete-poli-diagnosa" method="POST" action="{{ route('poliklinik_diagnosa_doctor_delete', ['akses' => $akses, 'id' => $code]) }}" class="d-none">
    @csrf
    <input type="hidden" name="record_id" id="delete_record_id" value="">
</form>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    let poliDiagTableInstance;

    function initSelect2PoliDiag(selector) {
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

    function escapeHtmlDiag(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    $(document).ready(function() {
        initSelect2PoliDiag('.select2-filter-poli-diag');

        poliDiagTableInstance = $('#tablePoliDiagnosa').DataTable({
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                emptyTable: "Belum ada data kunjungan / diagnosa poliklinik.",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            },
            columns: [
                {
                    data: null,
                    className: 'action-cell-full text-center align-middle',
                    orderable: false,
                    render: function(data, type, row) {
                        let deleteLinks = '';
                        if (Array.isArray(row.diagnosa_items) && row.diagnosa_items.length > 0) {
                            deleteLinks += '<li><hr class="dropdown-divider"></li>';
                            row.diagnosa_items.forEach(item => {
                                const kodeLabel = escapeHtmlDiag(item.icd10_code || '-');
                                deleteLinks += `<li>
                                    <a class="dropdown-item text-danger fw-semibold py-2 btn-hapus-diagnosa" href="#" data-id="${escapeHtmlDiag(item.id)}">
                                        <i class="fas fa-trash me-2"></i> Hapus ${kodeLabel}
                                    </a>
                                </li>`;
                            });
                        }

                        return `<div class="dropdown">
                            <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Menu Aksi">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu ent-dropdown-menu py-2">
                                <li>
                                    <a class="dropdown-item fw-semibold py-2 btn-open-diagnosa" href="#"
                                       data-reg="${escapeHtmlDiag(row.no_registrasi)}"
                                       data-pasien="${escapeHtmlDiag(row.nama_pasien)}"
                                       data-rm="${escapeHtmlDiag(row.no_rm)}"
                                       data-poli="${escapeHtmlDiag(row.nama_poli)}">
                                        <i class="fas fa-stethoscope me-2 text-primary"></i> Input Diagnosa ICD-10
                                    </a>
                                </li>
                                ${deleteLinks}
                            </ul>
                        </div>`;
                    }
                },
                {
                    data: null,
                    className: 'text-center fw-semibold',
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `<div class="fw-bold font-mono-code" style="font-size: 0.82rem;">${escapeHtmlDiag(row.no_registrasi)}</div>
                            <span class="ent-badge mt-1" style="background: rgba(225, 29, 72, 0.14); color: #f43f5e; border: 1px solid rgba(225, 29, 72, 0.3); font-size: 0.65rem;">${escapeHtmlDiag(row.no_rm)}</span>
                            <div class="mt-1"><span class="ent-badge" style="background: rgba(79, 70, 229, 0.14); color: #818cf8; border: 1px solid rgba(79, 70, 229, 0.3); font-size: 0.63rem;"><i class="fas fa-hospital me-1"></i> ${escapeHtmlDiag(row.nama_poli)}</span></div>`;
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        const initial = row.nama_pasien ? String(row.nama_pasien).substring(0, 3).toUpperCase() : 'N/A';
                        const tglReg = row.tanggal_registrasi ? new Date(row.tanggal_registrasi).toLocaleString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }).replace(/\./g, '-') : '-';

                        return `<div class="d-flex align-items-center gap-2">
                            <div class="patient-avatar">${escapeHtmlDiag(initial)}</div>
                            <div>
                                <div class="fw-bold text-uppercase" style="font-size: 0.84rem;">${escapeHtmlDiag(row.nama_pasien)}</div>
                                <div class="opacity-75 fw-medium mt-0.5" style="font-size: 0.72rem;">${escapeHtmlDiag(tglReg)}</div>
                            </div>
                        </div>`;
                    }
                },
                {
                    data: 'nama_dokter',
                    render: function(data) {
                        return `<div class="fw-semibold" style="font-size: 0.8rem;"><i class="fas fa-user-md text-primary me-1"></i> ${escapeHtmlDiag(data || '-')}</div>`;
                    }
                },
                {
                    data: 'diagnosa_items',
                    render: function(items) {
                        if (!Array.isArray(items) || items.length === 0) {
                            return `<span class="text-muted small fst-italic">Belum ada diagnosa ICD-10</span>`;
                        }
                        return items.map(item => {
                            const kode = escapeHtmlDiag(item.icd10_code || '-');
                            const display = escapeHtmlDiag(item.icd10_display || kode || '-');
                            const jenis = escapeHtmlDiag(item.jenis_diagnosa || 'UTAMA');
                            const ssBadge = item.ihs_condition || item.sync_status === 'success'
                                ? `<span class="ent-badge badge-ss ms-1" style="font-size: 0.58rem; padding: 1px 6px;">SATUSEHAT</span>`
                                : '';
                            return `<div class="mb-1">
                                <span class="fw-bold font-mono-code text-primary">${kode}</span>
                                <span class="badge bg-light text-dark border ms-1" style="font-size: 0.62rem;">${jenis}</span>${ssBadge}
                                <div class="small fw-semibold">${display}</div>
                            </div>`;
                        }).join('');
                    }
                },
                {
                    data: 'status_diagnosa',
                    className: 'text-center',
                    render: function(data) {
                        if (data === 'SUDAH DIAGNOSA') {
                            return `<span class="ent-badge badge-ok"><i class="fas fa-check-circle me-1"></i> SUDAH</span>`;
                        }
                        return `<span class="ent-badge badge-wait"><i class="fas fa-clock me-1"></i> BELUM</span>`;
                    }
                },
                {
                    data: null,
                    className: 'text-center',
                    orderable: false,
                    render: function(data, type, row) {
                        return `<button type="button" class="btn btn-sm ent-btn ent-btn-primary py-1 px-2 btn-open-diagnosa"
                            data-reg="${escapeHtmlDiag(row.no_registrasi)}"
                            data-pasien="${escapeHtmlDiag(row.nama_pasien)}"
                            data-rm="${escapeHtmlDiag(row.no_rm)}"
                            data-poli="${escapeHtmlDiag(row.nama_poli)}">
                            <i class="fas fa-plus me-1"></i> Diagnosa
                        </button>`;
                    }
                }
            ]
        });

        loadPoliDiagnosaTable();
    });

    function loadPoliDiagnosaTable() {
        const formData = $('#form-filter-poli-diagnosa').serialize();

        $.ajax({
            url: "{{ route('poliklinik_diagnosa_doctor_data') }}",
            type: "GET",
            data: formData,
            dataType: "json",
            success: function(response) {
                if (response.success && poliDiagTableInstance) {
                    poliDiagTableInstance.clear().rows.add(response.data || []).draw();
                }
            },
            error: function() {
                console.error("Gagal memuat data diagnosa poliklinik.");
            }
        });
    }

    $(document).on("click", ".btn-open-diagnosa", function(e) {
        e.preventDefault();
        const reg    = $(this).data("reg") || "";
        const pasien = $(this).data("pasien") || "-";
        const rm     = $(this).data("rm") || "-";
        const poli   = $(this).data("poli") || "-";

        $("#modal_no_registrasi").val(reg);
        $("#modalSubInfoPasien").text(`${reg} • RM: ${rm} • ${pasien} (${poli})`);
        $("#modalIcdCode").val("");
        $("#modalIcdDisplay").val("");

        const modalEl = document.getElementById("modal-input-diagnosa");
        if (modalEl) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });

    function syncModalIcdDisplay() {
        const codeInput = document.getElementById("modalIcdCode");
        const dispInput = document.getElementById("modalIcdDisplay");
        if (!codeInput || !dispInput) return;

        const val = codeInput.value.trim().toUpperCase();
        const opts = document.querySelectorAll("#modalIcd10List option");
        for (const opt of opts) {
            if (opt.value.trim().toUpperCase() === val && opt.dataset.display) {
                dispInput.value = opt.dataset.display;
                break;
            }
        }
    }

    document.getElementById("modalIcdCode")?.addEventListener("input", syncModalIcdDisplay);
    document.getElementById("modalIcdCode")?.addEventListener("change", syncModalIcdDisplay);

    $(document).on("click", ".btn-hapus-diagnosa", function(e) {
        e.preventDefault();
        const recId = $(this).data("id");
        if (!recId) return;
        if (confirm("Hapus diagnosa ICD-10 ini?")) {
            $("#delete_record_id").val(recId);
            $("#form-delete-poli-diagnosa").trigger("submit");
        }
    });
</script>
@endsection
