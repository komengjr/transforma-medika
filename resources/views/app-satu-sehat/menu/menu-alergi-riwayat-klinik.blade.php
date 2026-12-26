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

    .resource-box {
        border: 1px solid rgba(79, 70, 229, 0.25);
        background-color: rgba(79, 70, 229, 0.04);
        border-radius: 12px;
        padding: 14px;
    }

    .res-chip {
        border: 1px solid var(--ent-grid-border);
        background-color: rgba(79, 70, 229, 0.03);
        border-radius: 10px;
        padding: 6px 8px;
    }

    /* Scroll khusus body modal */
    #modal-ark-detail .modal-dialog {
        max-height: calc(100vh - 2rem);
    }

    #modal-ark-detail .modal-content {
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modal-ark-detail #form-ark-save {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #modal-ark-detail .modal-header,
    #modal-ark-detail .modal-footer {
        flex-shrink: 0;
    }

    #modal-ark-detail .modal-body {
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
$routeAkses = $akses ?? request()->route('akses');
$routeCode = $code ?? ($id ?? request()->route('id'));
$baseUrl = url($routeAkses . '/' . $routeCode . '/menu-satu-sehat/alergi-riwayat-klinik');
@endphp

<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-allergies text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-notes-medical me-1"></i> SATUSEHAT ALERGI &amp; RIWAYAT KLINIK
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">FHIR R4 — AllergyIntolerance • Condition</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Alergi &amp; Riwayat Klinik Pasien
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Kelola alergi (AllergyIntolerance) dan riwayat penyakit/komorbid (Condition) serta sinkronisasi ke SATUSEHAT.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Reg: <strong id="ark-total-reg">0</strong> | Sukses: <strong id="ark-done-count">0</strong>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-ark-send-all">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Semua
                        </button>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-ark-reload">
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
                <label class="form-label small fw-bold mb-1">Status SATUSEHAT</label>
                <select id="ark_filter_status" class="form-select form-select-sm">
                    <option value="all" selected>Semua Status</option>
                    <option value="pending">Pending / Belum Kirim</option>
                    <option value="success">Terkirim (Success)</option>
                    <option value="failed">Gagal (Failed)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tipe Resource</label>
                <select id="ark_filter_type" class="form-select form-select-sm">
                    <option value="all" selected>Semua Tipe</option>
                    <option value="AllergyIntolerance">AllergyIntolerance</option>
                    <option value="Condition">Condition</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Awal</label>
                <input type="date" id="ark_filter_tgl_awal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Akhir</label>
                <input type="date" id="ark_filter_tgl_akhir" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold mb-1">Cari No. Reg / No. RM / Nama Pasien / IHS ID</label>
                <input type="text" id="ark_filter_search" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-ark-satusehat" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 15%;">No. Registrasi / Tgl</th>
                        <th style="width: 16%;">Pasien</th>
                        <th style="width: 18%;">Referensi IHS</th>
                        <th style="width: 26%;">Alergi &amp; Riwayat Klinik</th>
                        <th class="text-center" style="width: 21%;">Aksi Kirim</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Input / Edit & Pratinjau Payload Alergi / Riwayat Klinik -->
<div class="modal fade" id="modal-ark-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-allergies me-2 text-info"></i> Detail &amp; Payload Alergi / Riwayat Klinik
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-ark-save">
                @csrf
                <input type="hidden" name="id_ss_resource" id="ark_modal_id_resource">
                <input type="hidden" name="no_registrasi" id="ark_modal_no_registrasi">
                <input type="hidden" name="ss_faskes_code" id="ark_modal_faskes_code">

                <div class="modal-body p-4">
                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-id-card me-1"></i> Informasi Registrasi &amp; Status FHIR</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">No. Registrasi</label>
                            <input type="text" class="form-control form-control-sm" id="ark_modal_no_reg_view" readonly style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tipe Resource</label>
                            <select class="form-select form-select-sm" id="ark_modal_resource_type" name="resource_type" required>
                                <option value="AllergyIntolerance">AllergyIntolerance (Alergi)</option>
                                <option value="Condition">Condition (Riwayat Klinik)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Clinical Status</label>
                            <select class="form-select form-select-sm" id="ark_modal_clinical_status" name="clinical_status">
                                <option value="active" selected>active</option>
                                <option value="inactive">inactive</option>
                                <option value="resolved">resolved</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Verification Status</label>
                            <select class="form-select form-select-sm" id="ark_modal_verification_status" name="verification_status">
                                <option value="confirmed" selected>confirmed</option>
                                <option value="unconfirmed">unconfirmed</option>
                                <option value="refuted">refuted</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Code System</label>
                            <input type="text" class="form-control form-control-sm" id="ark_modal_code_system" name="code_system" value="http://snomed.info/sct" style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal Onset</label>
                            <input type="date" class="form-control form-control-sm" id="ark_modal_onset_date" name="onset_date">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode (SNOMED / ICD-10)</label>
                            <input type="text" class="form-control form-control-sm" id="ark_modal_code_value" name="code_value" required placeholder="cth: 387207008 atau I10" style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama / Display</label>
                            <input type="text" class="form-control form-control-sm" id="ark_modal_code_display" name="code_display" required placeholder="cth: Penicillin / Essential hypertension">
                        </div>
                    </div>

                    <div class="resource-box mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-sliders-h me-1"></i> Atribut Spesifik Resource</h6>

                        <div class="row g-3 ark-allergy-fields">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Kategori Alergi</label>
                                <select class="form-select form-select-sm" id="ark_modal_category" name="category">
                                    <option value="medication" selected>medication</option>
                                    <option value="food">food</option>
                                    <option value="environment">environment</option>
                                    <option value="biologic">biologic</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Criticality</label>
                                <select class="form-select form-select-sm" id="ark_modal_criticality" name="criticality">
                                    <option value="low" selected>low</option>
                                    <option value="high">high</option>
                                    <option value="unable-to-assess">unable-to-assess</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Reaksi &amp; Severity</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" id="ark_modal_reaction_manifestation" name="reaction_manifestation" placeholder="Ruam / Gatal">
                                    <select class="form-select" id="ark_modal_reaction_severity" name="reaction_severity" style="max-width:105px">
                                        <option value="mild" selected>mild</option>
                                        <option value="moderate">moderate</option>
                                        <option value="severe">severe</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 ark-condition-fields d-none">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kategori Condition</label>
                                <select class="form-select form-select-sm" id="ark_modal_condition_category" name="condition_category">
                                    <option value="problem-list-item" selected>problem-list-item (Riwayat/Komorbid)</option>
                                    <option value="encounter-diagnosis">encounter-diagnosis</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Catatan Klinis</label>
                                <textarea class="form-control form-control-sm" rows="2" id="ark_modal_note" name="note" placeholder="Catatan tambahan riwayat alergi / kondisi..."></textarea>
                            </div>
                        </div>
                    </div>

                    <label class="form-label small fw-bold text-muted">Preview FHIR JSON</label>
                    <pre class="payload-pre mb-0" id="ark_modal_payload">{}</pre>
                </div>

                <div class="modal-footer flex-wrap gap-2">
                    <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary px-3">
                        <i class="fas fa-save me-1"></i> Simpan Antrean
                    </button>
                    <button type="button" class="btn ent-btn ent-btn-success px-3" id="btn-ark-modal-send">
                        <i class="fas fa-paper-plane me-1"></i> Simpan &amp; Kirim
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
    let arkDt;
    let arkModalInstance;
    let arkRowCache = {};

    const arkUrls = {
        list: "{{ $baseUrl }}/list",
        save: "{{ $baseUrl }}/save",
        send: "{{ $baseUrl }}/send",
        sendBatch: "{{ $baseUrl }}/send-batch"
    };

    function escapeHtml(val) {
        return $('<div>').text(val == null ? '' : String(val)).html();
    }

    function renderResBadge(status, labelPrefix) {
        const st = (status || 'pending').toLowerCase();
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">${labelPrefix}: OK</span>`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">${labelPrefix}: Fail</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">${labelPrefix}: Pending</span>`;
    }

    function toggleArkFields() {
        const isAllergy = $('#ark_modal_resource_type').val() === 'AllergyIntolerance';
        $('.ark-allergy-fields').toggleClass('d-none', !isAllergy);
        $('.ark-condition-fields').toggleClass('d-none', isAllergy);
        if (!$('#ark_modal_id_resource').val()) {
            $('#ark_modal_code_system').val(isAllergy ? 'http://snomed.info/sct' : 'http://hl7.org/fhir/sid/icd-10');
        }
    }

    function sendSingleArk(dataObj) {
        return $.ajax({
            url: arkUrls.send,
            type: "POST",
            dataType: "json",
            data: Object.assign({
                "_token": "{{ csrf_token() }}"
            }, dataObj)
        });
    }

    async function runArkBatch(resourceIds, titleLabel) {
        if (!resourceIds || resourceIds.length === 0) {
            Swal.fire("Info", "Tidak ada data Alergi / Riwayat Klinik untuk dikirim.", "info");
            return;
        }

        Swal.fire({
            title: titleLabel || "Mengirim ke SATUSEHAT...",
            html: `Memproses <b>${resourceIds.length}</b> resource...`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const res = await $.ajax({
                url: arkUrls.sendBatch,
                type: "POST",
                dataType: "json",
                data: {
                    "_token": "{{ csrf_token() }}",
                    ids: resourceIds
                }
            });

            await loadArkList();

            const failedList = Array.isArray(res.failed) ? res.failed : [];
            const summaryHtml = `
                <div class="text-start small">
                    <div>Berhasil: <strong class="text-success">${res.success || 0}</strong> | Gagal: <strong class="text-danger">${failedList.length}</strong></div>
                    ${failedList.length ? `<hr class="my-2"><div style="max-height:140px;overflow:auto;">${failedList.map(e => `• ${escapeHtml(e)}`).join('<br>')}</div>` : ''}
                </div>
            `;

            Swal.fire({
                icon: failedList.length === 0 ? "success" : ((res.success || 0) > 0 ? "warning" : "error"),
                title: failedList.length === 0 ? "Pengiriman Selesai" : "Selesai Dengan Catatan",
                html: summaryHtml
            });
        } catch (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim batch.';
            Swal.fire("Gagal", msg, "error");
        }
    }

    function loadArkList() {
        return $.ajax({
            url: arkUrls.list,
            type: "GET",
            dataType: "json",
            data: {
                sync_status: $('#ark_filter_status').val(),
                resource_type: $('#ark_filter_type').val(),
                tgl_mulai: $('#ark_filter_tgl_awal').val(),
                tgl_selesai: $('#ark_filter_tgl_akhir').val(),
                search: $('#ark_filter_search').val()
            },
            success: function(res) {
                const rows = res.data || [];
                arkDt.clear();
                arkRowCache = {};

                let doneCount = 0;

                rows.forEach((row, index) => {
                    arkRowCache[row.no_registrasi] = row;
                    const resources = Array.isArray(row.resources) ? row.resources : [];
                    if ((row.allergy_success || 0) + (row.condition_success || 0) > 0) {
                        doneCount++;
                    }

                    const refHtml = `
                        <div class="small">PAT: <span class="code-chip">${escapeHtml(row.ihs_patient_id || 'Kosong')}</span></div>
                        <div class="small mt-1">ENC: <span class="code-chip">${escapeHtml(row.ihs_encounter_id || 'Kosong')}</span></div>
                    `;

                    const chipsHtml = resources.length ?
                        resources.map(r => {
                            const isAllergy = r.resource_type === 'AllergyIntolerance';
                            const errTxt = r.last_error_message ?
                                `<div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>${escapeHtml(r.last_error_message)}</div>` :
                                '';
                            return `
                                <div class="res-chip mb-1">
                                    <div class="d-flex justify-content-between align-items-center gap-1">
                                        <div class="small">
                                            ${renderResBadge(r.sync_status, isAllergy ? 'Alergi' : 'Riwayat')}
                                            <span class="code-chip ms-1">${escapeHtml(r.code_value || '-')}</span>
                                            <span class="fw-semibold">${escapeHtml(r.code_display || '-')}</span>
                                        </div>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1 btn-ark-edit" data-reg="${escapeHtml(row.no_registrasi)}" data-id="${r.id_ss_resource}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-success py-0 px-1 btn-ark-send-one" data-reg="${escapeHtml(row.no_registrasi)}" data-id="${r.id_ss_resource}" title="Kirim">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </div>
                                    </div>
                                    ${errTxt}
                                </div>
                            `;
                        }).join('') :
                        `<div class="small text-muted">Belum ada data alergi / riwayat klinik</div>`;

                    const detailHtml = `
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span class="badge bg-light text-dark border">Alergi: ${row.allergy_success || 0}/${row.allergy_count || 0}</span>
                            <span class="badge bg-light text-dark border">Riwayat: ${row.condition_success || 0}/${row.condition_count || 0}</span>
                            ${renderResBadge(row.summary_status, 'Status')}
                        </div>
                        ${chipsHtml}
                    `;

                    const pendingIds = resources
                        .filter(r => (r.sync_status || '').toLowerCase() !== 'success')
                        .map(r => r.id_ss_resource);

                    const aksiHtml = `
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary flex-fill btn-ark-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="AllergyIntolerance">
                                    <i class="fas fa-plus me-1"></i>Alergi
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-info flex-fill btn-ark-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="Condition">
                                    <i class="fas fa-plus me-1"></i>Riwayat
                                </button>
                            </div>
                            <button type="button" class="btn btn-sm ent-btn ent-btn-success w-100 btn-ark-send-reg" data-reg="${escapeHtml(row.no_registrasi)}" ${pendingIds.length === 0 ? 'disabled' : ''}>
                                <i class="fas fa-paper-plane me-1"></i> Kirim (${pendingIds.length})
                            </button>
                        </div>
                    `;

                    arkDt.row.add([
                        `<div class="text-center fw-semibold">${index + 1}</div>`,
                        `<div><span class="code-chip">${escapeHtml(row.no_registrasi || '-')}</span></div><div class="small text-muted mt-1">${escapeHtml(row.tanggal_registrasi || '-')}</div>`,
                        `<div class="fw-bold text-uppercase">${escapeHtml(row.pasien_nama || '-')}</div><div class="small text-muted">RM: ${escapeHtml(row.pasien_rm || '-')}</div>`,
                        refHtml,
                        detailHtml,
                        aksiHtml
                    ]);
                });

                arkDt.draw();
                $('#ark-total-reg').text(rows.length);
                $('#ark-done-count').text(doneCount);
            }
        });
    }

    $(document).ready(function() {
        const modalEl = document.getElementById('modal-ark-detail');
        if (modalEl && window.bootstrap) {
            arkModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        }

        arkDt = $('#table-ark-satusehat').DataTable({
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

        loadArkList();

        $('#ark_filter_status, #ark_filter_type, #ark_filter_tgl_awal, #ark_filter_tgl_akhir, #btn-ark-reload').on('change click', function() {
            loadArkList();
        });

        let arkTimer;
        $('#ark_filter_search').on('keyup', function() {
            clearTimeout(arkTimer);
            arkTimer = setTimeout(loadArkList, 250);
        });

        $('#ark_modal_resource_type').on('change', toggleArkFields);

        $(document).on('click', '.btn-ark-add', function() {
            const reg = $(this).data('reg');
            const faskes = $(this).data('faskes') || '';
            const type = $(this).data('type') || 'AllergyIntolerance';

            $('#form-ark-save')[0].reset();
            $('#ark_modal_id_resource').val('');
            $('#ark_modal_no_registrasi').val(reg);
            $('#ark_modal_no_reg_view').val(reg);
            $('#ark_modal_faskes_code').val(faskes);
            $('#ark_modal_resource_type').val(type);
            $('#ark_modal_payload').text('{}');
            toggleArkFields();
            if (arkModalInstance) arkModalInstance.show();
        });

        $(document).on('click', '.btn-ark-edit', function() {
            const reg = $(this).data('reg');
            const resId = Number($(this).data('id'));
            const row = arkRowCache[reg];
            const resRow = (row?.resources || []).find(x => Number(x.id_ss_resource) === resId);
            if (!resRow) return;

            let parsed = {};
            try {
                parsed = resRow.payload_json ? JSON.parse(resRow.payload_json) : {};
            } catch (e) {}

            $('#form-ark-save')[0].reset();
            $('#ark_modal_id_resource').val(resRow.id_ss_resource);
            $('#ark_modal_no_registrasi').val(reg);
            $('#ark_modal_no_reg_view').val(reg);
            $('#ark_modal_faskes_code').val(resRow.ss_faskes_code || '');
            $('#ark_modal_resource_type').val(resRow.resource_type);
            $('#ark_modal_code_system').val(resRow.code_system || '');
            $('#ark_modal_code_value').val(resRow.code_value || '');
            $('#ark_modal_code_display').val(resRow.code_display || '');

            if (parsed?.clinicalStatus?.coding?.[0]?.code) $('#ark_modal_clinical_status').val(parsed.clinicalStatus.coding[0].code);
            if (parsed?.verificationStatus?.coding?.[0]?.code) $('#ark_modal_verification_status').val(parsed.verificationStatus.coding[0].code);
            if (parsed?.onsetDateTime) $('#ark_modal_onset_date').val(String(parsed.onsetDateTime).slice(0, 10));
            if (parsed?.note?.[0]?.text) $('#ark_modal_note').val(parsed.note[0].text);

            if (resRow.resource_type === 'AllergyIntolerance') {
                if (parsed?.category?.[0]) $('#ark_modal_category').val(parsed.category[0]);
                if (parsed?.criticality) $('#ark_modal_criticality').val(parsed.criticality);
                const react = parsed?.reaction?.[0];
                if (react?.manifestation?.[0]?.text || react?.manifestation?.[0]?.coding?.[0]?.display) {
                    $('#ark_modal_reaction_manifestation').val(react.manifestation[0].text || react.manifestation[0].coding[0].display);
                }
                if (react?.severity) $('#ark_modal_reaction_severity').val(react.severity);
            } else {
                const condCat = parsed?.category?.[0]?.coding?.[0]?.code;
                if (condCat) $('#ark_modal_condition_category').val(condCat);
            }

            $('#ark_modal_payload').text(resRow.payload_json ? JSON.stringify(parsed, null, 2) : '{}');
            toggleArkFields();
            if (arkModalInstance) arkModalInstance.show();
        });

        $('#form-ark-save').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: arkUrls.save,
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (res.id_ss_resource) $('#ark_modal_id_resource').val(res.id_ss_resource);
                    if (res.payload) $('#ark_modal_payload').text(JSON.stringify(res.payload, null, 2));
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadArkList();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data.';
                    Swal.fire("Gagal", msg, "error");
                }
            });
        });

        $('#btn-ark-modal-send').on('click', function() {
            $.ajax({
                url: arkUrls.save,
                type: "POST",
                dataType: "json",
                data: $('#form-ark-save').serialize()
            }).done(function(saveRes) {
                const recId = saveRes.id_ss_resource || $('#ark_modal_id_resource').val();
                if (!recId) return;
                sendSingleArk({
                    id_ss_resource: recId
                }).done(function(sendRes) {
                    if (arkModalInstance) arkModalInstance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: sendRes.message || 'Terkirim ke SATUSEHAT',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadArkList();
                }).fail(function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim data.';
                    Swal.fire("Gagal", msg, "error");
                });
            }).fail(function(xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan antrean.';
                Swal.fire("Gagal", msg, "error");
            });
        });

        $(document).on('click', '.btn-ark-send-one', function() {
            const reg = $(this).data('reg');
            const recId = Number($(this).data('id'));
            Swal.fire({
                title: "Kirim ke SATUSEHAT?",
                text: `Resource #${recId} untuk registrasi "${reg}" akan dikirim.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runArkBatch([recId], "Mengirim Resource...");
                }
            });
        });

        $(document).on('click', '.btn-ark-send-reg', function() {
            const reg = $(this).data('reg');
            const row = arkRowCache[reg];
            const ids = (row?.resources || [])
                .filter(r => (r.sync_status || '').toLowerCase() !== 'success')
                .map(r => r.id_ss_resource);
            if (!ids.length) return;

            Swal.fire({
                title: "Kirim Data Registrasi?",
                text: `Akan mengirim ${ids.length} resource milik "${reg}" ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runArkBatch(ids, `Mengirim ${reg}...`);
                }
            });
        });

        $('#btn-ark-send-all').on('click', function() {
            const ids = [];
            Object.values(arkRowCache).forEach(row => {
                (row.resources || []).forEach(r => {
                    if ((r.sync_status || '').toLowerCase() !== 'success') {
                        ids.push(r.id_ss_resource);
                    }
                });
            });

            if (!ids.length) {
                Swal.fire("Info", "Tidak ada data pending/gagal untuk dikirim.", "info");
                return;
            }

            Swal.fire({
                title: "Kirim Semua Data?",
                text: `Akan mengirim ${ids.length} resource ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim Semua",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runArkBatch(ids, "Mengirim Semua Data...");
                }
            });
        });
    });
</script>
@endsection
