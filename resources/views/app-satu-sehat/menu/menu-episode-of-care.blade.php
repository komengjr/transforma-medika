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
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-solid-bg: #0f172a;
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

    .ent-card>.card-header {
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

    .payload-pre {
        background-color: #0f172a;
        color: #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        max-height: 260px;
        overflow: auto;
    }

    .careplan-box {
        border: 1px solid rgba(79, 70, 229, 0.25);
        background-color: rgba(79, 70, 229, 0.04);
        border-radius: 12px;
        padding: 14px;
    }

    /* Scroll khusus body modal */
    #modal-eoc-detail .modal-dialog {
        max-height: calc(100vh - 2rem);
    }

    #modal-eoc-detail .modal-content {
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modal-eoc-detail #form-eoc-save {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #modal-eoc-detail .modal-header,
    #modal-eoc-detail .modal-footer {
        flex-shrink: 0;
    }

    #modal-eoc-detail .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        max-height: calc(100vh - 190px);
        overflow-y: auto !important;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
    }
</style>
@endsection

@section('content')
@php
$routeParams = ['akses' => $akses, 'id' => $code];
@endphp

<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-notes-medical text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-hospital-user me-1"></i> SATUSEHAT EPISODE OF CARE &amp; CAREPLAN
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">FHIR R4 — EpisodeOfCare • CarePlan</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Episode Perawatan &amp; Rencana Tindak Lanjut (CarePlan)
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Kelola episode perawatan, rencana kontrol/tindak lanjut pasien (CarePlan), serta sinkronisasi ke SATUSEHAT.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Reg: <strong id="eoc-total-reg">0</strong> | Sukses: <strong id="eoc-done-count">0</strong>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-eoc-send-all">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Semua
                        </button>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-eoc-reload">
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
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-bold mb-1">Status SATUSEHAT</label>
                <select id="eoc_filter_status" class="form-select form-select-sm">
                    <option value="all" selected>Semua Status</option>
                    <option value="pending">Pending / Belum Kirim</option>
                    <option value="success">Terkirim (Success)</option>
                    <option value="failed">Gagal (Failed)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Awal</label>
                <input type="date" id="eoc_filter_tgl_awal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Akhir</label>
                <input type="date" id="eoc_filter_tgl_akhir" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-bold mb-1">Cari No. Reg / No. RM / Nama Pasien / IHS ID</label>
                <input type="text" id="eoc_filter_search" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-eoc-satusehat" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 15%;">No. Registrasi / Tgl</th>
                        <th style="width: 17%;">Pasien</th>
                        <th style="width: 21%;">Referensi IHS</th>
                        <th style="width: 22%;">Episode &amp; Rencana Kontrol</th>
                        <th class="text-center" style="width: 21%;">Aksi Kirim</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail / Edit & Pratinjau Payload EpisodeOfCare & CarePlan -->
<div class="modal fade" id="modal-eoc-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-notes-medical me-2 text-info"></i> Detail &amp; Payload EpisodeOfCare + Rencana Perawatan (CarePlan)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-eoc-save">
                @csrf
                <input type="hidden" name="no_registrasi" id="eoc_modal_no_registrasi">
                <input type="hidden" name="type_display" id="eoc_modal_type_display" value="Postacute Care">

                <div class="modal-body p-4">
                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-hospital-user me-1"></i> Episode Perawatan (EpisodeOfCare)</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">No. Registrasi</label>
                            <input type="text" class="form-control form-control-sm" id="eoc_modal_no_reg_view" readonly style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Status Episode</label>
                            <select class="form-select form-select-sm" id="eoc_modal_status" name="status">
                                <option value="planned">planned</option>
                                <option value="waitlist">waitlist</option>
                                <option value="active" selected>active</option>
                                <option value="onhold">onhold</option>
                                <option value="finished">finished</option>
                                <option value="cancelled">cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tipe Episode</label>
                            <select class="form-select form-select-sm" id="eoc_modal_type_code" name="type_code">
                                <option value="pac" data-display="Postacute Care" selected>pac — Postacute Care</option>
                                <option value="hacc" data-display="Home and Community Care">hacc — Home and Community Care</option>
                                <option value="da" data-display="Diagnostics Assessment">da — Diagnostics Assessment</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Tanggal Mulai (Period Start)</label>
                            <input type="datetime-local" class="form-control form-control-sm" id="eoc_modal_start_date" name="start_date">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Tanggal Selesai (Period End)</label>
                            <input type="datetime-local" class="form-control form-control-sm" id="eoc_modal_end_date" name="end_date">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">ID Condition (Opsional)</label>
                            <input type="text" class="form-control form-control-sm" id="eoc_modal_condition_id" name="condition_id" placeholder="UUID Condition SATUSEHAT" style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Deskripsi Diagnosis (Opsional)</label>
                            <input type="text" class="form-control form-control-sm" id="eoc_modal_condition_display" name="condition_display" placeholder="Contoh: Essential (primary) hypertension">
                        </div>
                    </div>

                    <div class="careplan-box mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <h6 class="fw-bold text-indigo mb-0">
                                <i class="fas fa-calendar-check me-1"></i> Rencana Perawatan / Tindak Lanjut &amp; Kontrol (CarePlan)
                            </h6>
                            <div class="form-check form-switch mb-0">
                                <input type="hidden" name="careplan_enabled" value="0">
                                <input class="form-check-input" type="checkbox" id="cp_modal_enabled" name="careplan_enabled" value="1">
                                <label class="form-check-label small fw-bold" for="cp_modal_enabled">Aktifkan Rencana Kontrol (CarePlan)</label>
                            </div>
                        </div>

                        <div id="cp_fields_wrapper">
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Status CarePlan</label>
                                    <select class="form-select form-select-sm" id="cp_modal_status" name="careplan_status">
                                        <option value="draft">draft</option>
                                        <option value="active" selected>active</option>
                                        <option value="on-hold">on-hold</option>
                                        <option value="revoked">revoked</option>
                                        <option value="completed">completed</option>
                                        <option value="entered-in-error">entered-in-error</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Intent CarePlan</label>
                                    <select class="form-select form-select-sm" id="cp_modal_intent" name="careplan_intent">
                                        <option value="proposal">proposal</option>
                                        <option value="plan" selected>plan</option>
                                        <option value="order">order</option>
                                        <option value="option">option</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Judul Rencana Tindak Lanjut / Kontrol</label>
                                    <input type="text" class="form-control form-select-sm form-control-sm" id="cp_modal_title" name="careplan_title" placeholder="Contoh: Kontrol Rawat Jalan & Evaluasi Lab">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Mulai Rencana</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="cp_modal_start_date" name="careplan_start_date">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Jadwal Kontrol Berikutnya</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="cp_modal_scheduled_date" name="careplan_scheduled_date">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Akhir Rencana (Opsional)</label>
                                    <input type="datetime-local" class="form-control form-control-sm" id="cp_modal_end_date" name="careplan_end_date">
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Ringkasan Rencana Perawatan</label>
                                    <textarea class="form-control form-control-sm" rows="2" id="cp_modal_description" name="careplan_description" placeholder="Catatan tindak lanjut dokter..."></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Detail Aktivitas / Instruksi Kontrol</label>
                                    <textarea class="form-control form-control-sm" rows="2" id="cp_modal_activity_detail" name="careplan_activity_detail" placeholder="Instruksi kontrol, obat lanjutan, atau pemeriksaan ulang..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold small" data-bs-toggle="tab" data-bs-target="#eoc-pane-json" type="button" role="tab">JSON EpisodeOfCare</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#cp-pane-json" type="button" role="tab">JSON CarePlan (Tindak Lanjut)</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="eoc-pane-json" role="tabpanel">
                            <pre class="payload-pre mb-0" id="eoc_modal_payload">{}</pre>
                        </div>
                        <div class="tab-pane fade" id="cp-pane-json" role="tabpanel">
                            <pre class="payload-pre mb-0" id="cp_modal_payload">{}</pre>
                        </div>
                    </div>
                </div>

                <div class="modal-footer flex-wrap gap-2">
                    <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary px-3">
                        <i class="fas fa-save me-1"></i> Simpan Antrean
                    </button>
                    <button type="button" class="btn btn-outline-primary ent-btn px-3" id="btn-eoc-modal-send-eoc">
                        <i class="fas fa-paper-plane me-1"></i> Kirim EOC
                    </button>
                    <button type="button" class="btn btn-outline-info ent-btn px-3" id="btn-eoc-modal-send-cp">
                        <i class="fas fa-calendar-check me-1"></i> Kirim CarePlan
                    </button>
                    <button type="button" class="btn ent-btn ent-btn-success px-3" id="btn-eoc-modal-send">
                        <i class="fas fa-check-double me-1"></i> Simpan &amp; Kirim Semua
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
    let eocDt;
    let eocModalInstance;
    let eocRowCache = {};

    const eocUrls = {
        list: "{{ route('menu_satu_episode_of_care_list', $routeParams) }}",
        save: "{{ route('menu_satu_episode_of_care_save', $routeParams) }}",
        send: "{{ route('menu_satu_episode_of_care_send', $routeParams) }}"
    };

    function escapeHtml(val) {
        return $('<div>').text(val == null ? '' : String(val)).html();
    }

    function toDatetimeLocal(raw) {
        if (!raw) return '';
        const dt = new Date(String(raw).replace(' ', 'T'));
        if (isNaN(dt.getTime())) return '';
        const pad = n => String(n).padStart(2, '0');
        return `${dt.getFullYear()}-${pad(dt.getMonth() + 1)}-${pad(dt.getDate())}T${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
    }

    function renderEocBadge(status) {
        const st = (status || 'pending').toLowerCase();
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">EOC: OK</span>`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">EOC: Fail</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">EOC: Pending</span>`;
    }

    function renderCpBadge(row) {
        if (!row || (!row.careplan_id && !row.careplan_payload_json)) {
            return `<span class="ent-badge" style="background: rgba(148,163,184,0.14); color:#64748b; border:1px solid rgba(148,163,184,0.3);">CarePlan: -</span>`;
        }
        const st = (row.careplan_sync_status || 'pending').toLowerCase();
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(14,165,233,0.15); color:#0284c7; border:1px solid rgba(14,165,233,0.35);">CarePlan: OK</span>`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">CarePlan: Fail</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(99,102,241,0.14); color:#4f46e5; border:1px solid rgba(99,102,241,0.32);">CarePlan: Pending</span>`;
    }

    function buildEocPayloadFromRow(row) {
        if (row && row.payload_json) {
            try {
                const parsed = JSON.parse(row.payload_json);
                if (parsed && typeof parsed === 'object') return parsed;
            } catch (e) {}
        }
        return {
            resourceType: 'EpisodeOfCare',
            status: 'active',
            type: [{
                coding: [{
                    system: 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                    code: 'pac',
                    display: 'Postacute Care'
                }]
            }],
            patient: {
                reference: row && row.ihs_patient_id ? `Patient/${row.ihs_patient_id}` : `Patient/${row && row.pasien_rm ? row.pasien_rm : ''}`,
                display: row ? (row.pasien_nama || '') : ''
            },
            period: {
                start: row && row.tanggal_registrasi ? row.tanggal_registrasi : ''
            }
        };
    }

    function buildCpPayloadFromRow(row) {
        if (row && row.careplan_payload_json) {
            try {
                const parsed = JSON.parse(row.careplan_payload_json);
                if (parsed && typeof parsed === 'object') return parsed;
            } catch (e) {}
        }
        return {
            resourceType: 'CarePlan',
            status: 'active',
            intent: 'plan',
            title: 'Rencana Tindak Lanjut & Kontrol',
            description: 'Kontrol lanjutan dan evaluasi kondisi pasien.',
            subject: {
                reference: row && row.ihs_patient_id ? `Patient/${row.ihs_patient_id}` : `Patient/${row && row.pasien_rm ? row.pasien_rm : ''}`,
                display: row ? (row.pasien_nama || '') : ''
            },
            activity: [{
                detail: {
                    status: 'scheduled',
                    description: 'Kontrol lanjutan sesuai jadwal dokter.'
                }
            }]
        };
    }

    function sendSingleEoc(payloadData) {
        return $.ajax({
            url: eocUrls.send,
            type: "POST",
            dataType: "json",
            data: Object.assign({
                "_token": "{{ csrf_token() }}"
            }, payloadData)
        });
    }

    function serializeEocFormWithToggle() {
        const formArr = $('#form-eoc-save').serializeArray();
        const obj = {};
        formArr.forEach(item => {
            obj[item.name] = item.value;
        });
        obj.careplan_enabled = $('#cp_modal_enabled').is(':checked') ? '1' : '0';
        return obj;
    }

    async function runEocBatch(items, titleLabel, mode = 'all') {
        if (!items || items.length === 0) {
            Swal.fire("Info", "Tidak ada data EpisodeOfCare untuk dikirim.", "info");
            return;
        }

        let okCount = 0;
        let failCount = 0;
        const errors = [];

        Swal.fire({
            title: titleLabel || "Mengirim EpisodeOfCare...",
            html: `Memproses <b>0</b> dari <b>${items.length}</b> data...`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => Swal.showLoading()
        });

        for (let i = 0; i < items.length; i++) {
            const row = items[i];
            Swal.update({
                html: `Mengirim <b>${escapeHtml(row.no_registrasi)}</b> (${escapeHtml(row.pasien_nama || '-')}) — ${i + 1}/${items.length}...`
            });

            try {
                const res = await sendSingleEoc({
                    no_registrasi: row.no_registrasi,
                    mode: mode
                });
                if (res && res.status) {
                    okCount++;
                } else {
                    failCount++;
                    errors.push(`${row.no_registrasi}: ${(res && res.message) || 'Gagal'}`);
                }
            } catch (xhr) {
                failCount++;
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim.';
                errors.push(`${row.no_registrasi}: ${msg}`);
            }
        }

        await loadEocList();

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

    function loadEocList() {
        return $.ajax({
            url: eocUrls.list,
            type: "GET",
            dataType: "json",
            data: {
                sync_status: $('#eoc_filter_status').val(),
                tgl_mulai: $('#eoc_filter_tgl_awal').val(),
                tgl_selesai: $('#eoc_filter_tgl_akhir').val(),
                search: $('#eoc_filter_search').val()
            },
            success: function(res) {
                const rows = res.data || [];
                eocDt.clear();
                eocRowCache = {};

                let doneCount = 0;

                rows.forEach((row, index) => {
                    eocRowCache[row.no_registrasi] = row;
                    const eocOk = (row.sync_status || '').toLowerCase() === 'success';
                    const cpOk = (row.careplan_sync_status || '').toLowerCase() === 'success';
                    if (eocOk || cpOk) {
                        doneCount++;
                    }

                    const parsed = buildEocPayloadFromRow(row);
                    const cpParsed = buildCpPayloadFromRow(row);
                    const eocStatus = parsed.status || 'active';
                    const eocTypeCode = parsed.type?.[0]?.coding?.[0]?.code || 'pac';
                    const eocTypeDisplay = parsed.type?.[0]?.coding?.[0]?.display || 'Postacute Care';
                    const hasCp = Boolean(row.careplan_id || row.careplan_payload_json);
                    const cpTitle = cpParsed.title || 'Rencana Tindak Lanjut & Kontrol';
                    const cpSched = cpParsed.activity?.[0]?.detail?.scheduledString || '';

                    const refHtml = `
                        <div class="small">PAT: <span class="code-chip">${escapeHtml(row.ihs_patient_id || 'Kosong')}</span></div>
                        <div class="small mt-1">ENC: <span class="code-chip">${escapeHtml(row.ihs_encounter_id || 'Kosong')}</span></div>
                        <div class="small mt-1">EOC: <span class="code-chip">${escapeHtml(row.ihs_episode_id || '-')}</span></div>
                        <div class="small mt-1">CP: <span class="code-chip">${escapeHtml(row.ihs_careplan_id || '-')}</span></div>
                    `;

                    const errParts = [];
                    if (row.last_error_message) errParts.push(`EOC: ${row.last_error_message}`);
                    if (row.careplan_error_message) errParts.push(`CarePlan: ${row.careplan_error_message}`);
                    const errHtml = errParts.length
                        ? `<div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>${escapeHtml(errParts.join(' | '))}</div>`
                        : '';

                    const cpInfoHtml = hasCp
                        ? `<div class="small text-muted mt-1"><i class="fas fa-calendar-check me-1 text-primary"></i>${escapeHtml(cpTitle)}${cpSched ? ` (${escapeHtml(cpSched)})` : ''}</div>`
                        : `<div class="small text-muted mt-1">Belum ada rencana kontrol</div>`;

                    const detailHtml = `
                        <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                            <span class="code-chip">${escapeHtml(eocStatus)}</span>
                            <span class="badge bg-light text-dark border">${escapeHtml(eocTypeCode)} — ${escapeHtml(eocTypeDisplay)}</span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            ${renderEocBadge(row.sync_status)}
                            ${renderCpBadge(row)}
                        </div>
                        ${cpInfoHtml}
                        ${errHtml}
                    `;

                    const aksiHtml = `
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex align-items-center justify-content-end gap-1">
                                <button type="button" class="btn btn-sm btn-outline-secondary btn-eoc-detail" data-reg="${escapeHtml(row.no_registrasi)}" title="Detail & Edit EOC / CarePlan">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary btn-eoc-send" data-reg="${escapeHtml(row.no_registrasi)}" data-mode="eoc" title="Kirim EpisodeOfCare">
                                    EOC
                                </button>
                                ${hasCp ? `<button type="button" class="btn btn-sm btn-outline-info btn-eoc-send" data-reg="${escapeHtml(row.no_registrasi)}" data-mode="careplan" title="Kirim CarePlan">CarePlan</button>` : ''}
                            </div>
                            <button type="button" class="btn btn-sm ent-btn ent-btn-success w-100 btn-eoc-send" data-reg="${escapeHtml(row.no_registrasi)}" data-mode="all" title="Kirim Semua ke SATUSEHAT">
                                <i class="fas fa-paper-plane me-1"></i> Kirim ${hasCp ? 'Semua' : 'EOC'}
                            </button>
                        </div>
                    `;

                    eocDt.row.add([
                        `<div class="text-center fw-semibold">${index + 1}</div>`,
                        `<div><span class="code-chip">${escapeHtml(row.no_registrasi || '-')}</span></div><div class="small text-muted mt-1">${escapeHtml(row.tanggal_registrasi || '-')}</div>`,
                        `<div class="fw-bold text-uppercase">${escapeHtml(row.pasien_nama || '-')}</div><div class="small text-muted">RM: ${escapeHtml(row.pasien_rm || '-')}</div>`,
                        refHtml,
                        detailHtml,
                        aksiHtml
                    ]);
                });

                eocDt.draw();
                $('#eoc-total-reg').text(rows.length);
                $('#eoc-done-count').text(doneCount);
            }
        });
    }

    $(document).ready(function() {
        const modalEl = document.getElementById('modal-eoc-detail');
        if (modalEl && window.bootstrap) {
            eocModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        }

        eocDt = $('#table-eoc-satusehat').DataTable({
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

        loadEocList();

        $('#eoc_filter_status, #eoc_filter_tgl_awal, #eoc_filter_tgl_akhir, #btn-eoc-reload').on('change click', function() {
            loadEocList();
        });

        let eocTimer;
        $('#eoc_filter_search').on('keyup', function() {
            clearTimeout(eocTimer);
            eocTimer = setTimeout(loadEocList, 250);
        });

        $('#eoc_modal_type_code').on('change', function() {
            const opt = this.options[this.selectedIndex];
            $('#eoc_modal_type_display').val((opt && opt.dataset.display) || 'Postacute Care');
        });

        $('#cp_modal_enabled').on('change', function() {
            const enabled = $(this).is(':checked');
            $('#cp_fields_wrapper').find('input, select, textarea').prop('disabled', !enabled);
            $('#cp_fields_wrapper').css('opacity', enabled ? '1' : '0.55');
        });

        $(document).on('click', '.btn-eoc-detail', function() {
            const reg = $(this).data('reg');
            const row = eocRowCache[reg];
            if (!row) return;

            const parsed = buildEocPayloadFromRow(row);
            const cpParsed = buildCpPayloadFromRow(row);
            const hasCp = Boolean(row.careplan_id || row.careplan_payload_json);

            $('#eoc_modal_no_registrasi').val(row.no_registrasi);
            $('#eoc_modal_no_reg_view').val(row.no_registrasi);
            $('#eoc_modal_status').val(parsed.status || 'active');

            const codeVal = parsed.type?.[0]?.coding?.[0]?.code || 'pac';
            $('#eoc_modal_type_code').val(codeVal);
            const selectedOpt = $('#eoc_modal_type_code option:selected')[0];
            $('#eoc_modal_type_display').val(
                parsed.type?.[0]?.coding?.[0]?.display ||
                (selectedOpt && selectedOpt.dataset.display) ||
                'Postacute Care'
            );

            $('#eoc_modal_start_date').val(toDatetimeLocal(parsed.period?.start || row.tanggal_registrasi));
            $('#eoc_modal_end_date').val(toDatetimeLocal(parsed.period?.end || ''));

            const diagRef = parsed.diagnosis?.[0]?.condition?.reference || '';
            $('#eoc_modal_condition_id').val(diagRef.replace('Condition/', ''));
            $('#eoc_modal_condition_display').val(parsed.diagnosis?.[0]?.condition?.display || '');

            $('#cp_modal_enabled').prop('checked', hasCp).trigger('change');
            $('#cp_modal_status').val(cpParsed.status || 'active');
            $('#cp_modal_intent').val(cpParsed.intent || 'plan');
            $('#cp_modal_title').val(cpParsed.title || 'Rencana Tindak Lanjut & Kontrol');
            $('#cp_modal_start_date').val(toDatetimeLocal(cpParsed.period?.start || row.tanggal_registrasi));
            $('#cp_modal_scheduled_date').val(toDatetimeLocal(cpParsed.activity?.[0]?.detail?.scheduledString || ''));
            $('#cp_modal_end_date').val(toDatetimeLocal(cpParsed.period?.end || ''));
            $('#cp_modal_description').val(cpParsed.description || 'Kontrol lanjutan dan evaluasi kondisi pasien.');
            $('#cp_modal_activity_detail').val(cpParsed.activity?.[0]?.detail?.description || 'Kontrol lanjutan sesuai jadwal dokter.');

            $('#eoc_modal_payload').text(JSON.stringify(parsed, null, 2));
            $('#cp_modal_payload').text(JSON.stringify(cpParsed, null, 2));

            if (eocModalInstance) eocModalInstance.show();
        });

        $('#form-eoc-save').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: eocUrls.save,
                type: "POST",
                dataType: "json",
                data: serializeEocFormWithToggle(),
                success: function(res) {
                    if (res.payload) {
                        $('#eoc_modal_payload').text(JSON.stringify(res.payload, null, 2));
                    }
                    if (res.careplan_payload) {
                        $('#cp_modal_payload').text(JSON.stringify(res.careplan_payload, null, 2));
                    }
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadEocList();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data.';
                    Swal.fire("Gagal", msg, "error");
                }
            });
        });

        function submitModalAndSend(mode) {
            const payloadObj = serializeEocFormWithToggle();
            payloadObj.mode = mode;

            sendSingleEoc(payloadObj)
                .done(function(res) {
                    if (eocModalInstance) eocModalInstance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Terkirim ke SATUSEHAT',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadEocList();
                })
                .fail(function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim data.';
                    Swal.fire("Gagal", msg, "error");
                });
        }

        $('#btn-eoc-modal-send-eoc').on('click', () => submitModalAndSend('eoc'));
        $('#btn-eoc-modal-send-cp').on('click', function() {
            $('#cp_modal_enabled').prop('checked', true).trigger('change');
            submitModalAndSend('careplan');
        });
        $('#btn-eoc-modal-send').on('click', () => submitModalAndSend('all'));

        $(document).on('click', '.btn-eoc-send', function() {
            const reg = $(this).data('reg');
            const mode = $(this).data('mode') || 'all';
            const row = eocRowCache[reg];
            if (!row) return;

            const labelMap = {
                eoc: 'EpisodeOfCare',
                careplan: 'Rencana Perawatan (CarePlan)',
                all: 'EpisodeOfCare & CarePlan'
            };

            Swal.fire({
                title: `Kirim ${labelMap[mode] || 'Data'}?`,
                text: `Data registrasi "${row.no_registrasi}" (${row.pasien_nama || '-'}) akan dikirim ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#4f46e5",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runEocBatch([row], `Mengirim ${labelMap[mode] || 'Data'}...`, mode);
                }
            });
        });

        $('#btn-eoc-send-all').on('click', function() {
            const items = Object.values(eocRowCache);
            if (items.length === 0) {
                Swal.fire("Info", "Tidak ada data EpisodeOfCare pada daftar saat ini.", "info");
                return;
            }

            Swal.fire({
                title: "Kirim Semua Data?",
                text: `Akan memproses ${items.length} registrasi ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim Semua",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runEocBatch(items, "Mengirim Semua Data...", 'all');
                }
            });
        });
    });
</script>
@endsection
