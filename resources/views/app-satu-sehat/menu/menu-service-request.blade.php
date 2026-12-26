@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-solid-bg: #ffffff;
        --ent-solid-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-solid-bg: #0f172a;
        --ent-solid-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card > .card-header,
    .ent-card-header {
        background-color: rgba(79, 70, 229, 0.07) !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
        padding: 14px 18px;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 3px 9px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.66rem;
        letter-spacing: 0.03em;
    }

    .code-chip {
        font-family: 'JetBrains Mono', monospace;
        background-color: rgba(79, 70, 229, 0.1);
        color: #4338ca;
        border: 1px solid rgba(79, 70, 229, 0.25);
        padding: 2px 7px;
        border-radius: 7px;
        font-weight: 700;
        font-size: 0.7rem;
        display: inline-block;
    }

    [data-bs-theme="dark"] .code-chip,
    .dark .code-chip {
        background-color: rgba(129, 140, 248, 0.16);
        color: #a5b4fc;
        border-color: rgba(129, 140, 248, 0.32);
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.8rem;
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
    }

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        font-size: 0.8rem;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        padding: 11px 10px;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 9px 10px;
        vertical-align: top;
    }

    .exam-row-item {
        padding: 6px 0;
        border-bottom: 1px dashed rgba(99, 102, 241, 0.22);
    }

    .exam-row-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .exam-row-item:first-child {
        padding-top: 0;
    }

    .payload-pre {
        background-color: #0f172a;
        color: #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        max-height: 360px;
        overflow: auto;
    }
</style>
@endsection

@section('content')
@php
    $routeParams = ['akses' => $akses, 'id' => $code];
    $todayDate   = date('Y-m-d');
@endphp

<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-file-medical-alt text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-hospital-user me-1"></i> SATUSEHAT PENUNJANG LAB &amp; RAD
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">ServiceRequest • Specimen • ImagingStudy • DiagnosticReport</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Permintaan &amp; Hasil Lab, Radiologi &amp; Pemeriksaan Lain
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                1 baris per No. Registrasi — kelola &amp; kirim permintaan, spesimen lab, studi radiologi, serta laporan hasil diagnostik.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Reg: <strong id="sr-total-count">0</strong> | Item Sukses: <strong id="sr-success-count">0</strong>/<strong id="sr-total-exams">0</strong>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-sr-send-all">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Semua
                        </button>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-sr-reload">
                            <i class="fas fa-sync-alt me-1"></i> Muat Ulang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4">
        <div class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Jenis Permintaan</label>
                <select id="sr_filter_category" class="form-select form-select-sm">
                    <option value="ALL" selected>Semua Jenis (Lab, Rad &amp; Lainnya)</option>
                    <option value="LABORATORIUM">Laboratorium</option>
                    <option value="RADIOLOGI">Radiologi</option>
                    <option value="LAINNYA">Pemeriksaan Lain / Di Luar Lab &amp; Rad</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Status SATUSEHAT</label>
                <select id="sr_filter_status" class="form-select form-select-sm">
                    <option value="all" selected>Semua Status</option>
                    <option value="pending">Pending / Belum Kirim</option>
                    <option value="partial">Sebagian Terkirim</option>
                    <option value="success">Terkirim (Success)</option>
                    <option value="failed">Gagal (Failed)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Awal</label>
                <input type="date" id="sr_filter_tgl_awal" class="form-control form-control-sm" value="{{ $todayDate }}">
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Akhir</label>
                <input type="date" id="sr_filter_tgl_akhir" class="form-control form-control-sm" value="{{ $todayDate }}">
            </div>

            <div class="col-sm-8 col-md-3">
                <label class="form-label small fw-bold mb-1">Cari No. Reg / Pasien / Layanan / Hasil</label>
                <input type="text" id="sr_filter_search" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>

            <div class="col-sm-4 col-md-1 d-grid">
                <button type="button" id="btn-sr-reset-filter" class="btn btn-sm btn-outline-secondary" title="Reset ke Hari Ini">
                    <i class="fas fa-undo"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-service-request" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 14%;">No. Registrasi / Tgl</th>
                        <th style="width: 15%;">Pasien</th>
                        <th style="width: 9%;">Jenis</th>
                        <th style="width: 21%;">Pemeriksaan &amp; Hasil</th>
                        <th style="width: 15%;">Status Resource</th>
                        <th class="text-center" style="width: 22%;">Aksi Kirim</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail / Edit ServiceRequest, Specimen, ImagingStudy & DiagnosticReport -->
<div class="modal fade" id="modal-sr-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-microscope me-2 text-info"></i> Detail &amp; Payload Penunjang SATUSEHAT
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-sr-save">
                @csrf
                <input type="hidden" name="detail_id" id="sr_modal_detail_id">

                <div class="modal-body p-4">
                    <ul class="nav nav-tabs mb-3" id="srDetailTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold small" id="tab-sr-btn" data-bs-toggle="tab" data-bs-target="#pane-sr" type="button" role="tab">
                                1. ServiceRequest
                            </button>
                        </li>
                        <li class="nav-item" role="presentation" id="tab-spec-item">
                            <button class="nav-link fw-semibold small" id="tab-spec-btn" data-bs-toggle="tab" data-bs-target="#pane-spec" type="button" role="tab">
                                2. Specimen (Lab)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation" id="tab-img-item">
                            <button class="nav-link fw-semibold small" id="tab-img-btn" data-bs-toggle="tab" data-bs-target="#pane-img" type="button" role="tab">
                                2. ImagingStudy (Rad)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold small" id="tab-dr-btn" data-bs-toggle="tab" data-bs-target="#pane-dr" type="button" role="tab">
                                3. DiagnosticReport
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        {{-- Tab 1: ServiceRequest --}}
                        <div class="tab-pane fade show active" id="pane-sr" role="tabpanel">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Code System</label>
                                    <input type="text" class="form-control form-control-sm" id="sr_modal_code_system" name="code_system">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Code Value (LOINC / SNOMED)</label>
                                    <input type="text" class="form-control form-control-sm" id="sr_modal_code_value" name="code_value" style="font-family: 'JetBrains Mono', monospace;">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold">Code Display</label>
                                    <input type="text" class="form-control form-control-sm" id="sr_modal_code_display" name="code_display">
                                </div>
                            </div>
                            <label class="form-label small fw-bold">Pratinjau JSON ServiceRequest</label>
                            <pre class="payload-pre mb-0" id="sr_modal_payload_pre"></pre>
                        </div>

                        {{-- Tab 2A: Specimen --}}
                        <div class="tab-pane fade" id="pane-spec" role="tabpanel">
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">ID / Kode Spesimen</label>
                                    <input type="text" class="form-control form-control-sm" id="spec_modal_identifier" name="specimen_identifier" style="font-family: 'JetBrains Mono', monospace;">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Kode SNOMED Spesimen</label>
                                    <input type="text" class="form-control form-control-sm" id="spec_modal_code" name="specimen_code" style="font-family: 'JetBrains Mono', monospace;">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Nama Spesimen</label>
                                    <input type="text" class="form-control form-control-sm" id="spec_modal_display" name="specimen_display">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Waktu Pengambilan</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="spec_modal_collected_at" name="specimen_collected_at">
                                </div>
                                <input type="hidden" id="spec_modal_system" name="specimen_system" value="http://snomed.info/sct">
                            </div>
                            <label class="form-label small fw-bold">Pratinjau JSON Specimen</label>
                            <pre class="payload-pre mb-0" id="spec_modal_payload_pre"></pre>
                        </div>

                        {{-- Tab 2B: ImagingStudy --}}
                        <div class="tab-pane fade" id="pane-img" role="tabpanel">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Study Instance UID (DICOM)</label>
                                    <input type="text" class="form-control form-control-sm" id="img_modal_study_uid" name="imaging_study_uid" style="font-family: 'JetBrains Mono', monospace;">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Modality</label>
                                    <input type="text" class="form-control form-control-sm" id="img_modal_modality_code" name="imaging_modality_code" style="font-family: 'JetBrains Mono', monospace;">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Nama Modality</label>
                                    <input type="text" class="form-control form-control-sm" id="img_modal_modality_display" name="imaging_modality_display">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Waktu Mulai</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="img_modal_started_at" name="imaging_started_at">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Jumlah Series</label>
                                    <input type="number" min="1" class="form-control form-control-sm" id="img_modal_series_count" name="imaging_series_count" value="1">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Jumlah Instance</label>
                                    <input type="number" min="1" class="form-control form-control-sm" id="img_modal_instance_count" name="imaging_instance_count" value="1">
                                </div>
                            </div>
                            <label class="form-label small fw-bold">Pratinjau JSON ImagingStudy</label>
                            <pre class="payload-pre mb-0" id="img_modal_payload_pre"></pre>
                        </div>

                        {{-- Tab 3: DiagnosticReport --}}
                        <div class="tab-pane fade" id="pane-dr" role="tabpanel">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Waktu Terbit Hasil (Issued)</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="dr_modal_issued_at" name="diagnostic_issued_at">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold">Kesimpulan / Ekspertise Diagnostik</label>
                                    <textarea class="form-control form-control-sm" rows="2" id="dr_modal_conclusion" name="diagnostic_conclusion" placeholder="Masukkan hasil/kesimpulan pemeriksaan lab atau radiologi..."></textarea>
                                </div>
                            </div>
                            <label class="form-label small fw-bold">Pratinjau JSON DiagnosticReport</label>
                            <pre class="payload-pre mb-0" id="dr_modal_payload_pre"></pre>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan ke Antrean SATUSEHAT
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
<script src="{{ asset('asset/js/swetalert.js') }}"></script>

<script>
    let srDt;
    let srModalInstance;
    let srExamCache = {};
    let srGroupCache = {};
    let srListXhr = null;
    const srDefaultToday = "{{ $todayDate }}";

    const srUrls = {
        list: "{{ route('menu_satu_service_request_list', $routeParams) }}",
        save: "{{ route('menu_satu_service_request_save', $routeParams) }}",
        send: "{{ route('menu_satu_service_request_send', $routeParams) }}"
    };

    function getLocalTodayStr() {
        if (srDefaultToday) return srDefaultToday;
        const now = new Date();
        const pad = n => String(n).padStart(2, '0');
        return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
    }

    function escapeHtml(val) {
        return $('<div>').text(val == null ? '' : String(val)).html();
    }

    function toDatetimeLocal(isoStr) {
        if (!isoStr) return '';
        const dt = new Date(isoStr);
        if (isNaN(dt.getTime())) return '';
        const pad = n => String(n).padStart(2, '0');
        return `${dt.getFullYear()}-${pad(dt.getMonth() + 1)}-${pad(dt.getDate())}T${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
    }

    function renderCategoryBadge(cat) {
        if (cat === 'LABORATORIUM') {
            return `<span class="ent-badge" style="background: rgba(2,132,199,0.14); color:#0284c7; border:1px solid rgba(2,132,199,0.35);">Lab</span>`;
        }
        if (cat === 'RADIOLOGI') {
            return `<span class="ent-badge" style="background: rgba(79,70,229,0.14); color:#4f46e5; border:1px solid rgba(79,70,229,0.35);">Radiologi</span>`;
        }
        if (cat === 'CAMPURAN') {
            return `<span class="ent-badge" style="background: rgba(14,165,233,0.14); color:#0369a1; border:1px solid rgba(14,165,233,0.35);">Campuran</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(217,119,6,0.14); color:#d97706; border:1px solid rgba(217,119,6,0.35);">Lainnya</span>`;
    }

    function renderGroupStatusBadge(group) {
        const st = (group.sync_status || 'pending').toLowerCase();
        const info = ` <span class="small text-muted">(${group.success_count || 0}/${group.exam_count || 0})</span>`;
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">Success</span>${info}`;
        }
        if (st === 'partial') {
            return `<span class="ent-badge" style="background: rgba(2,132,199,0.14); color:#0284c7; border:1px solid rgba(2,132,199,0.35);">Sebagian</span>${info}`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">Failed</span>${info}`;
        }
        return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">Pending</span>${info}`;
    }

    function renderMiniResBadge(label, status) {
        const st = (status || 'pending').toLowerCase();
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">${label}: OK</span>`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">${label}: Fail</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">${label}: Pending</span>`;
    }

    function sendSingleExamRequest(exam, resourceMode = 'all') {
        return $.ajax({
            url: srUrls.send,
            type: "POST",
            dataType: "json",
            data: {
                "_token": "{{ csrf_token() }}",
                "detail_id": exam.detail_id,
                "resource_mode": resourceMode,
                "code_system": exam.code_system,
                "code_value": exam.code_value,
                "code_display": exam.code_display,
                "specimen_identifier": exam.spec_identifier,
                "specimen_code": exam.spec_code,
                "specimen_system": exam.spec_system,
                "specimen_display": exam.spec_display,
                "specimen_collected_at": exam.spec_collected_at,
                "imaging_study_uid": exam.img_study_uid,
                "imaging_modality_code": exam.img_modality_code,
                "imaging_modality_display": exam.img_modality_display,
                "imaging_started_at": exam.img_started_at,
                "imaging_series_count": exam.img_series_count,
                "imaging_instance_count": exam.img_instance_count,
                "diagnostic_conclusion": exam.dr_conclusion,
                "diagnostic_issued_at": exam.dr_issued_at
            }
        });
    }

    async function sendExamListSequential(tasks, titleLabel) {
        if (!tasks || tasks.length === 0) {
            Swal.fire("Info", "Tidak ada data pemeriksaan untuk dikirim.", "info");
            return;
        }

        let okCount = 0;
        let failCount = 0;
        const errors = [];

        Swal.fire({
            title: titleLabel || "Mengirim ke SATUSEHAT...",
            html: `Memproses <b>0</b> dari <b>${tasks.length}</b> item...`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        for (let i = 0; i < tasks.length; i++) {
            const t = tasks[i];
            Swal.update({
                html: `Mengirim <b>${escapeHtml(t.exam.nama_layanan)}</b> (${escapeHtml(t.mode)}) — ${i + 1}/${tasks.length}...`
            });

            try {
                const res = await sendSingleExamRequest(t.exam, t.mode);
                if (res && res.status) {
                    okCount++;
                } else {
                    failCount++;
                    errors.push(`${t.exam.nama_layanan} (${t.mode}): ${(res && res.message) || 'Gagal'}`);
                }
            } catch (xhr) {
                failCount++;
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim ke SATUSEHAT.';
                errors.push(`${t.exam.nama_layanan} (${t.mode}): ${msg}`);
            }
        }

        await loadServiceRequests();

        const summaryHtml = `
            <div class="text-start small">
                <div>Berhasil: <strong class="text-success">${okCount}</strong> | Gagal: <strong class="text-danger">${failCount}</strong></div>
                ${errors.length ? `<hr class="my-2"><div style="max-height:140px;overflow:auto;">${errors.map(e => `• ${escapeHtml(e)}`).join('<br>')}</div>` : ''}
            </div>
        `;

        Swal.fire({
            icon: failCount === 0 ? "success" : (okCount > 0 ? "warning" : "error"),
            title: failCount === 0 ? "Pengiriman Selesai" : "Selesai Dengan Catatan",
            html: summaryHtml
        });
    }

    function loadServiceRequests() {
        if (srListXhr && srListXhr.readyState !== 4) {
            srListXhr.abort();
        }

        const todayStr = getLocalTodayStr();
        const tglAwalVal = $('#sr_filter_tgl_awal').val() || todayStr;
        const tglAkhirVal = $('#sr_filter_tgl_akhir').val() || todayStr;

        srListXhr = $.ajax({
            url: srUrls.list,
            type: "GET",
            dataType: "json",
            data: {
                category: $('#sr_filter_category').val(),
                sync_status: $('#sr_filter_status').val(),
                tgl_awal: tglAwalVal,
                tgl_akhir: tglAkhirVal,
                search: $('#sr_filter_search').val()
            },
            success: function(res) {
                if (!res || res.status === false) {
                    srDt.clear().draw();
                    if (window.Swal) {
                        Swal.fire("Info", (res && res.message) || "Data tidak dapat dimuat.", "warning");
                    }
                    return;
                }

                const groups = res.data || [];
                srDt.clear();
                srExamCache = {};
                srGroupCache = {};

                let totalExams = 0;
                let successExams = 0;

                groups.forEach((group, index) => {
                    srGroupCache[group.no_registrasi] = group;
                    const exams = group.examinations || [];

                    let pemeriksaanHtml = '';
                    let statusResHtml = '';
                    let aksiHtml = `<div class="d-flex flex-column align-items-end gap-1"><div class="mb-1">${renderGroupStatusBadge(group)}</div>`;

                    exams.forEach((ex, idx) => {
                        srExamCache[ex.detail_id] = ex;
                        totalExams++;
                        if ((ex.sync_status || '').toLowerCase() === 'success') {
                            successExams++;
                        }

                        const prefixLabel = exams.length > 1 ? `<span class="badge bg-light text-dark border me-1">${idx + 1}</span>` : '';
                        pemeriksaanHtml += `
                            <div class="exam-row-item">
                                <div class="fw-semibold">${prefixLabel}${escapeHtml(ex.nama_layanan || '-')}</div>
                                <div class="small text-muted">Order: ${escapeHtml(ex.no_pemeriksaan || '-')} • <span class="code-chip">${escapeHtml(ex.code_value || '-')}</span></div>
                                <div class="small text-muted mt-1">Hasil: ${escapeHtml(ex.dr_conclusion || '-')}</div>
                            </div>
                        `;

                        let badges = renderMiniResBadge('SR', ex.sr_status);
                        if (ex.category === 'LABORATORIUM') {
                            badges += ' ' + renderMiniResBadge('Spec', ex.spec_status);
                        } else if (ex.category === 'RADIOLOGI') {
                            badges += ' ' + renderMiniResBadge('Img', ex.img_status);
                        }
                        badges += ' ' + renderMiniResBadge('DR', ex.dr_status);

                        const errText = ex.last_error
                            ? `<div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>${escapeHtml(ex.last_error)}</div>`
                            : '';

                        statusResHtml += `
                            <div class="exam-row-item">
                                <div class="d-flex flex-wrap gap-1">${badges}</div>
                                ${errText}
                            </div>
                        `;

                        let modeButtons = `
                            <button type="button" class="btn btn-outline-primary btn-sr-send" data-id="${ex.detail_id}" data-mode="servicerequest" title="Kirim ServiceRequest">SR</button>
                        `;
                        if (ex.category === 'LABORATORIUM') {
                            modeButtons += `<button type="button" class="btn btn-outline-info btn-sr-send" data-id="${ex.detail_id}" data-mode="specimen" title="Kirim Specimen">Spec</button>`;
                        } else if (ex.category === 'RADIOLOGI') {
                            modeButtons += `<button type="button" class="btn btn-outline-info btn-sr-send" data-id="${ex.detail_id}" data-mode="imagingstudy" title="Kirim ImagingStudy">Img</button>`;
                        }
                        modeButtons += `
                            <button type="button" class="btn btn-outline-dark btn-sr-send" data-id="${ex.detail_id}" data-mode="diagnosticreport" title="Kirim DiagnosticReport">DR</button>
                            <button type="button" class="btn btn-outline-success btn-sr-send" data-id="${ex.detail_id}" data-mode="all" title="Kirim Semua Resource Item Ini"><i class="fas fa-paper-plane"></i></button>
                        `;

                        aksiHtml += `
                            <div class="d-flex align-items-center justify-content-end gap-1 exam-row-item w-100 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary btn-sr-detail" data-id="${ex.detail_id}" title="Detail & Edit">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <div class="btn-group btn-group-sm">
                                    ${modeButtons}
                                </div>
                            </div>
                        `;
                    });

                    if (exams.length > 1) {
                        aksiHtml += `
                            <button type="button" class="btn btn-sm ent-btn ent-btn-success w-100 mt-1 btn-sr-send-group" data-reg="${escapeHtml(group.no_registrasi)}">
                                <i class="fas fa-paper-plane me-1"></i> Kirim Semua (${exams.length})
                            </button>
                        `;
                    }

                    aksiHtml += `</div>`;

                    const catBadges = (group.categories && group.categories.length > 1)
                        ? group.categories.map(c => renderCategoryBadge(c)).join(' ')
                        : renderCategoryBadge(group.category);

                    srDt.row.add([
                        `<div class="text-center fw-semibold">${index + 1}</div>`,
                        `<div><span class="code-chip">${escapeHtml(group.no_registrasi || '-')}</span></div><div class="small text-muted mt-1">${escapeHtml(group.tanggal_reg || '-')}</div>`,
                        `<div class="fw-bold text-uppercase">${escapeHtml(group.pasien_nama || '-')}</div><div class="small text-muted">RM: ${escapeHtml(group.pasien_rm || '-')}</div>`,
                        `<div class="d-flex flex-wrap gap-1">${catBadges}</div>`,
                        pemeriksaanHtml,
                        statusResHtml,
                        aksiHtml
                    ]);
                });

                srDt.draw();
                $('#sr-total-count').text(groups.length);
                $('#sr-success-count').text(successExams);
                $('#sr-total-exams').text(totalExams);
            },
            error: function(xhr, status) {
                if (status === 'abort') return;
                if (srDt) srDt.clear().draw();
                const msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : `Gagal memuat data (${xhr.status || 'Error'}). Periksa Console / Network.`;
                if (window.Swal) {
                    Swal.fire("Error Memuat Data", msg, "error");
                } else {
                    console.error(msg, xhr.responseText);
                }
            }
        });
    }

    $(document).ready(function() {
        const todayStr = getLocalTodayStr();
        if (!$('#sr_filter_tgl_awal').val()) $('#sr_filter_tgl_awal').val(todayStr);
        if (!$('#sr_filter_tgl_akhir').val()) $('#sr_filter_tgl_akhir').val(todayStr);

        const modalEl = document.getElementById('modal-sr-detail');
        if (modalEl && window.bootstrap) {
            srModalInstance = new bootstrap.Modal(modalEl);
        }

        srDt = $('#table-service-request').DataTable({
            responsive: true,
            pageLength: 15,
            searching: false,
            language: {
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ registrasi",
                paginate: {
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            }
        });

        loadServiceRequests();

        $('#sr_filter_category, #sr_filter_status, #sr_filter_tgl_awal, #sr_filter_tgl_akhir, #btn-sr-reload').on('change click', function() {
            loadServiceRequests();
        });

        $('#btn-sr-reset-filter').on('click', function() {
            const currentToday = getLocalTodayStr();
            $('#sr_filter_category').val('ALL');
            $('#sr_filter_status').val('all');
            $('#sr_filter_tgl_awal').val(currentToday);
            $('#sr_filter_tgl_akhir').val(currentToday);
            $('#sr_filter_search').val('');
            loadServiceRequests();
        });

        let searchTimer;
        $('#sr_filter_search').on('keyup input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(loadServiceRequests, 250);
        });

        $(document).on('click', '.btn-sr-detail', function() {
            const id = $(this).data('id');
            const ex = srExamCache[id];
            if (!ex) return;

            $('#sr_modal_detail_id').val(ex.detail_id);
            $('#sr_modal_code_system').val(ex.code_system || '');
            $('#sr_modal_code_value').val(ex.code_value || '');
            $('#sr_modal_code_display').val(ex.code_display || '');

            $('#tab-spec-item').toggleClass('d-none', ex.category !== 'LABORATORIUM');
            $('#tab-img-item').toggleClass('d-none', ex.category !== 'RADIOLOGI');

            $('#spec_modal_identifier').val(ex.spec_identifier || '');
            $('#spec_modal_code').val(ex.spec_code || '119297000');
            $('#spec_modal_system').val(ex.spec_system || 'http://snomed.info/sct');
            $('#spec_modal_display').val(ex.spec_display || 'Blood specimen');
            $('#spec_modal_collected_at').val(toDatetimeLocal(ex.spec_collected_at));

            $('#img_modal_study_uid').val(ex.img_study_uid || '');
            $('#img_modal_modality_code').val(ex.img_modality_code || 'CR');
            $('#img_modal_modality_display').val(ex.img_modality_display || 'Computed Radiography');
            $('#img_modal_started_at').val(toDatetimeLocal(ex.img_started_at));
            $('#img_modal_series_count').val(ex.img_series_count || 1);
            $('#img_modal_instance_count').val(ex.img_instance_count || 1);

            $('#dr_modal_conclusion').val(ex.dr_conclusion || '');
            $('#dr_modal_issued_at').val(toDatetimeLocal(ex.dr_issued_at));

            $('#sr_modal_payload_pre').text(ex.sr_payload_json || '{}');
            $('#spec_modal_payload_pre').text(ex.spec_payload_json || '{}');
            $('#img_modal_payload_pre').text(ex.img_payload_json || '{}');
            $('#dr_modal_payload_pre').text(ex.dr_payload_json || '{}');

            if (window.bootstrap) {
                const firstTab = document.getElementById('tab-sr-btn');
                if (firstTab) bootstrap.Tab.getOrCreateInstance(firstTab).show();
            }

            if (srModalInstance) srModalInstance.show();
        });

        $('#form-sr-save').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: srUrls.save,
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (srModalInstance) srModalInstance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadServiceRequests();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data.';
                    Swal.fire("Gagal", msg, "error");
                }
            });
        });

        $(document).on('click', '.btn-sr-send', function() {
            const id = $(this).data('id');
            const mode = $(this).data('mode') || 'all';
            const ex = srExamCache[id];
            if (!ex) return;

            Swal.fire({
                title: "Kirim ke SATUSEHAT?",
                text: `Pemeriksaan "${ex.nama_layanan}" (${ex.no_registrasi}) [${mode.toUpperCase()}] akan dikirim ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#4f46e5",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    sendExamListSequential([{ exam: ex, mode: mode }], "Mengirim Resource Penunjang...");
                }
            });
        });

        $(document).on('click', '.btn-sr-send-group', function() {
            const reg = $(this).data('reg');
            const group = srGroupCache[reg];
            if (!group || !group.examinations || !group.examinations.length) return;

            const tasks = group.examinations.map(ex => ({ exam: ex, mode: 'all' }));

            Swal.fire({
                title: "Kirim Semua Pemeriksaan Registrasi?",
                text: `Akan mengirim seluruh resource untuk ${group.examinations.length} pemeriksaan pada registrasi ${group.no_registrasi} (${group.pasien_nama}).`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim Semua",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    sendExamListSequential(tasks, `Mengirim ${group.no_registrasi}...`);
                }
            });
        });

        $('#btn-sr-send-all').on('click', function() {
            const tasks = [];
            Object.values(srGroupCache).forEach((grp) => {
                (grp.examinations || []).forEach((ex) => {
                    tasks.push({ exam: ex, mode: 'all' });
                });
            });

            if (tasks.length === 0) {
                Swal.fire("Info", "Tidak ada pemeriksaan pada daftar saat ini.", "info");
                return;
            }

            Swal.fire({
                title: "Kirim Semua Resource Penunjang?",
                text: `Akan memproses seluruh ${tasks.length} pemeriksaan yang tampil ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim Semua",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    sendExamListSequential(tasks, "Mengirim Semua Resource Penunjang...");
                }
            });
        });
    });
</script>
@endsection
