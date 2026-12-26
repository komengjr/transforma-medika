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

    .section-box {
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
    #modal-arkl-detail .modal-dialog {
        max-height: calc(100vh - 2rem);
    }

    #modal-arkl-detail .modal-content {
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modal-arkl-detail #form-arkl-save {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #modal-arkl-detail .modal-header,
    #modal-arkl-detail .modal-footer {
        flex-shrink: 0;
    }

    #modal-arkl-detail .modal-body {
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
    $routeCode  = $code ?? ($id ?? request()->route('id'));
    $baseUrl    = url($routeAkses . '/' . $routeCode . '/menu-satu-sehat/asesmen-rencana-klinik');
@endphp

<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-clipboard-check text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-stethoscope me-1"></i> SATUSEHAT ASESMEN &amp; RENCANA KLINIK
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">FHIR R4 — ClinicalImpression • CarePlan • ServiceRequest</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Asesmen &amp; Rencana Klinik Pasien
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Kelola asesmen klinis dokter (ClinicalImpression), rencana tata laksana/kontrol (CarePlan), serta order penunjang/rujukan (ServiceRequest).
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Reg: <strong id="arkl-total-reg">0</strong> | Sukses: <strong id="arkl-done-count">0</strong>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-arkl-send-all">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Semua
                        </button>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-arkl-reload">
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
                <select id="arkl_filter_status" class="form-select form-select-sm">
                    <option value="all" selected>Semua Status</option>
                    <option value="pending">Pending / Belum Kirim</option>
                    <option value="success">Terkirim (Success)</option>
                    <option value="failed">Gagal (Failed)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tipe Resource</label>
                <select id="arkl_filter_type" class="form-select form-select-sm">
                    <option value="all" selected>Semua Tipe</option>
                    <option value="ClinicalImpression">ClinicalImpression</option>
                    <option value="CarePlan">CarePlan</option>
                    <option value="ServiceRequest">ServiceRequest</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Awal</label>
                <input type="date" id="arkl_filter_tgl_awal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Akhir</label>
                <input type="date" id="arkl_filter_tgl_akhir" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold mb-1">Cari No. Reg / No. RM / Nama Pasien / IHS ID</label>
                <input type="text" id="arkl_filter_search" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-arkl-satusehat" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 15%;">No. Registrasi / Tgl</th>
                        <th style="width: 16%;">Pasien</th>
                        <th style="width: 18%;">Referensi IHS</th>
                        <th style="width: 26%;">Asesmen &amp; Rencana Klinik</th>
                        <th class="text-center" style="width: 21%;">Aksi Kirim</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Input / Edit & Pratinjau Payload Asesmen & Rencana Klinik -->
<div class="modal fade" id="modal-arkl-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-clipboard-check me-2 text-info"></i> Detail &amp; Payload Asesmen / Rencana Klinik
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-arkl-save">
                @csrf
                <input type="hidden" name="id_ss_resource" id="arkl_modal_id_resource">
                <input type="hidden" name="no_registrasi" id="arkl_modal_no_registrasi">
                <input type="hidden" name="ss_faskes_code" id="arkl_modal_faskes_code">

                <div class="modal-body p-4">
                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-id-card me-1"></i> Informasi Registrasi &amp; Resource FHIR</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">No. Registrasi</label>
                            <input type="text" class="form-control form-control-sm" id="arkl_modal_no_reg_view" readonly style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tipe Resource</label>
                            <select class="form-select form-select-sm" id="arkl_modal_resource_type" name="resource_type" required>
                                <option value="ClinicalImpression">ClinicalImpression (Asesmen Klinis)</option>
                                <option value="CarePlan">CarePlan (Rencana Tata Laksana)</option>
                                <option value="ServiceRequest">ServiceRequest (Order Lab/Rad/Rujukan)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Status FHIR</label>
                            <select class="form-select form-select-sm" id="arkl_modal_status" name="status">
                                <option value="completed" selected>completed</option>
                                <option value="active">active</option>
                                <option value="draft">draft</option>
                                <option value="in-progress">in-progress</option>
                                <option value="entered-in-error">entered-in-error</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tanggal Asesmen / Rencana</label>
                            <input type="datetime-local" class="form-control form-control-sm" id="arkl_modal_effective_date" name="effective_date">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode (ICD-10 / SNOMED / LOINC)</label>
                            <input type="text" class="form-control form-control-sm" id="arkl_modal_code_value" name="code_value" required placeholder="cth: I10 atau 84693009" style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nama / Diagnosis / Order</label>
                            <input type="text" class="form-control form-control-sm" id="arkl_modal_code_display" name="code_display" required placeholder="cth: Essential hypertension">
                        </div>
                    </div>

                    <!-- Field ClinicalImpression -->
                    <div class="section-box mb-4 arkl-ci-fields">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user-md me-1"></i> Atribut ClinicalImpression (Asesmen)</h6>
                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">ID Condition / Diagnosis Utama (Opsional)</label>
                                <input type="text" class="form-control form-control-sm" id="arkl_modal_condition_id" name="condition_id" placeholder="UUID Condition SATUSEHAT" style="font-family: 'JetBrains Mono', monospace;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Prognosis / Kesimpulan Singkat</label>
                                <input type="text" class="form-control form-control-sm" id="arkl_modal_prognosis" name="prognosis" placeholder="cth: Dubia ad bonam / Stabil">
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Ringkasan Asesmen (Summary)</label>
                                <textarea class="form-control form-control-sm" rows="2" id="arkl_modal_summary" name="summary" placeholder="Ringkasan pemeriksaan, analisis klinis, dan pertimbangan dokter..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Field CarePlan -->
                    <div class="section-box mb-4 arkl-cp-fields d-none">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-calendar-check me-1"></i> Atribut CarePlan (Rencana Klinik)</h6>
                        <div class="row g-3 mb-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Intent</label>
                                <select class="form-select form-select-sm" id="arkl_modal_cp_intent" name="cp_intent">
                                    <option value="plan" selected>plan</option>
                                    <option value="order">order</option>
                                    <option value="proposal">proposal</option>
                                    <option value="option">option</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Judul Rencana</label>
                                <input type="text" class="form-control form-control-sm" id="arkl_modal_cp_title" name="cp_title" placeholder="cth: Rencana Terapi & Kontrol 7 Hari">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Jadwal Kontrol Berikutnya</label>
                                <input type="datetime-local" class="form-control form-control-sm" id="arkl_modal_cp_scheduled" name="cp_scheduled_date">
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Instruksi Tata Laksana / Edukasi</label>
                                <textarea class="form-control form-control-sm" rows="2" id="arkl_modal_cp_description" name="cp_description" placeholder="Instruksi obat, diet, pemantauan mandiri, atau kontrol..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Field ServiceRequest -->
                    <div class="section-box mb-4 arkl-sr-fields d-none">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-vials me-1"></i> Atribut ServiceRequest (Order Penunjang / Rujukan)</h6>
                        <div class="row g-3 mb-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Intent</label>
                                <select class="form-select form-select-sm" id="arkl_modal_sr_intent" name="sr_intent">
                                    <option value="order" selected>order</option>
                                    <option value="plan">plan</option>
                                    <option value="original-order">original-order</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Priority</label>
                                <select class="form-select form-select-sm" id="arkl_modal_sr_priority" name="sr_priority">
                                    <option value="routine" selected>routine</option>
                                    <option value="urgent">urgent</option>
                                    <option value="asap">asap</option>
                                    <option value="stat">stat</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Kategori Order</label>
                                <select class="form-select form-select-sm" id="arkl_modal_sr_category" name="sr_category">
                                    <option value="108252007" selected>Laboratory procedure</option>
                                    <option value="363679005">Imaging</option>
                                    <option value="387713003">Surgical procedure</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Instruksi Pasien / Catatan Order</label>
                                <textarea class="form-control form-control-sm" rows="2" id="arkl_modal_sr_note" name="sr_note" placeholder="cth: Puasa 8-10 jam sebelum pemeriksaan darah..."></textarea>
                            </div>
                        </div>
                    </div>

                    <label class="form-label small fw-bold text-muted">Preview FHIR JSON</label>
                    <pre class="payload-pre mb-0" id="arkl_modal_payload">{}</pre>
                </div>

                <div class="modal-footer flex-wrap gap-2">
                    <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary px-3">
                        <i class="fas fa-save me-1"></i> Simpan Antrean
                    </button>
                    <button type="button" class="btn ent-btn ent-btn-success px-3" id="btn-arkl-modal-send">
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
    let arklDt;
    let arklModalInstance;
    let arklRowCache = {};

    const arklUrls = {
        list: "{{ $baseUrl }}/list",
        save: "{{ $baseUrl }}/save",
        send: "{{ $baseUrl }}/send",
        sendBatch: "{{ $baseUrl }}/send-batch"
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

    function renderArklBadge(status, prefix) {
        const st = (status || 'pending').toLowerCase();
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">${prefix}: OK</span>`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">${prefix}: Fail</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">${prefix}: Pending</span>`;
    }

    function toggleArklSections() {
        const type = $('#arkl_modal_resource_type').val();
        $('.arkl-ci-fields').toggleClass('d-none', type !== 'ClinicalImpression');
        $('.arkl-cp-fields').toggleClass('d-none', type !== 'CarePlan');
        $('.arkl-sr-fields').toggleClass('d-none', type !== 'ServiceRequest');
    }

    function sendSingleArkl(dataObj) {
        return $.ajax({
            url: arklUrls.send,
            type: "POST",
            dataType: "json",
            data: Object.assign({ "_token": "{{ csrf_token() }}" }, dataObj)
        });
    }

    async function runArklBatch(resourceIds, titleLabel) {
        if (!resourceIds || resourceIds.length === 0) {
            Swal.fire("Info", "Tidak ada data Asesmen / Rencana Klinik untuk dikirim.", "info");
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
                url: arklUrls.sendBatch,
                type: "POST",
                dataType: "json",
                data: {
                    "_token": "{{ csrf_token() }}",
                    ids: resourceIds
                }
            });

            await loadArklList();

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

    function loadArklList() {
        return $.ajax({
            url: arklUrls.list,
            type: "GET",
            dataType: "json",
            data: {
                sync_status: $('#arkl_filter_status').val(),
                resource_type: $('#arkl_filter_type').val(),
                tgl_mulai: $('#arkl_filter_tgl_awal').val(),
                tgl_selesai: $('#arkl_filter_tgl_akhir').val(),
                search: $('#arkl_filter_search').val()
            },
            success: function(res) {
                const rows = res.data || [];
                arklDt.clear();
                arklRowCache = {};

                let doneCount = 0;

                rows.forEach((row, index) => {
                    arklRowCache[row.no_registrasi] = row;
                    const resources = Array.isArray(row.resources) ? row.resources : [];
                    if (resources.some(r => (r.sync_status || '').toLowerCase() === 'success')) {
                        doneCount++;
                    }

                    const refHtml = `
                        <div class="small">PAT: <span class="code-chip">${escapeHtml(row.ihs_patient_id || 'Kosong')}</span></div>
                        <div class="small mt-1">ENC: <span class="code-chip">${escapeHtml(row.ihs_encounter_id || 'Kosong')}</span></div>
                    `;

                    const chipsHtml = resources.length
                        ? resources.map(r => {
                            const prefixMap = {
                                ClinicalImpression: 'CI',
                                CarePlan: 'CP',
                                ServiceRequest: 'SR'
                            };
                            const errTxt = r.last_error_message
                                ? `<div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>${escapeHtml(r.last_error_message)}</div>`
                                : '';
                            return `
                                <div class="res-chip mb-1">
                                    <div class="d-flex justify-content-between align-items-center gap-1">
                                        <div class="small">
                                            ${renderArklBadge(r.sync_status, prefixMap[r.resource_type] || 'FHIR')}
                                            <span class="code-chip ms-1">${escapeHtml(r.code_value || '-')}</span>
                                            <span class="fw-semibold">${escapeHtml(r.code_display || '-')}</span>
                                        </div>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1 btn-arkl-edit" data-reg="${escapeHtml(row.no_registrasi)}" data-id="${r.id_ss_resource}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-success py-0 px-1 btn-arkl-send-one" data-reg="${escapeHtml(row.no_registrasi)}" data-id="${r.id_ss_resource}" title="Kirim">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </div>
                                    </div>
                                    ${errTxt}
                                </div>
                            `;
                        }).join('')
                        : `<div class="small text-muted">Belum ada asesmen / rencana klinik</div>`;

                    const pendingIds = resources
                        .filter(r => (r.sync_status || '').toLowerCase() !== 'success')
                        .map(r => r.id_ss_resource);

                    const aksiHtml = `
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary flex-fill btn-arkl-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="ClinicalImpression">
                                    + CI
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-info flex-fill btn-arkl-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="CarePlan">
                                    + CP
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary flex-fill btn-arkl-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="ServiceRequest">
                                    + SR
                                </button>
                            </div>
                            <button type="button" class="btn btn-sm ent-btn ent-btn-success w-100 btn-arkl-send-reg" data-reg="${escapeHtml(row.no_registrasi)}" ${pendingIds.length === 0 ? 'disabled' : ''}>
                                <i class="fas fa-paper-plane me-1"></i> Kirim (${pendingIds.length})
                            </button>
                        </div>
                    `;

                    arklDt.row.add([
                        `<div class="text-center fw-semibold">${index + 1}</div>`,
                        `<div><span class="code-chip">${escapeHtml(row.no_registrasi || '-')}</span></div><div class="small text-muted mt-1">${escapeHtml(row.tanggal_registrasi || '-')}</div>`,
                        `<div class="fw-bold text-uppercase">${escapeHtml(row.pasien_nama || '-')}</div><div class="small text-muted">RM: ${escapeHtml(row.pasien_rm || '-')}</div>`,
                        refHtml,
                        chipsHtml,
                        aksiHtml
                    ]);
                });

                arklDt.draw();
                $('#arkl-total-reg').text(rows.length);
                $('#arkl-done-count').text(doneCount);
            }
        });
    }

    $(document).ready(function() {
        const modalEl = document.getElementById('modal-arkl-detail');
        if (modalEl && window.bootstrap) {
            arklModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        }

        arklDt = $('#table-arkl-satusehat').DataTable({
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

        loadArklList();

        $('#arkl_filter_status, #arkl_filter_type, #arkl_filter_tgl_awal, #arkl_filter_tgl_akhir, #btn-arkl-reload').on('change click', function() {
            loadArklList();
        });

        let arklTimer;
        $('#arkl_filter_search').on('keyup', function() {
            clearTimeout(arklTimer);
            arklTimer = setTimeout(loadArklList, 250);
        });

        $('#arkl_modal_resource_type').on('change', toggleArklSections);

        $(document).on('click', '.btn-arkl-add', function() {
            const reg = $(this).data('reg');
            const faskes = $(this).data('faskes') || '';
            const type = $(this).data('type') || 'ClinicalImpression';

            $('#form-arkl-save')[0].reset();
            $('#arkl_modal_id_resource').val('');
            $('#arkl_modal_no_registrasi').val(reg);
            $('#arkl_modal_no_reg_view').val(reg);
            $('#arkl_modal_faskes_code').val(faskes);
            $('#arkl_modal_resource_type').val(type);
            $('#arkl_modal_payload').text('{}');
            toggleArklSections();
            if (arklModalInstance) arklModalInstance.show();
        });

        $(document).on('click', '.btn-arkl-edit', function() {
            const reg = $(this).data('reg');
            const resId = Number($(this).data('id'));
            const row = arklRowCache[reg];
            const resRow = (row?.resources || []).find(x => Number(x.id_ss_resource) === resId);
            if (!resRow) return;

            let parsed = {};
            try {
                parsed = resRow.payload_json ? JSON.parse(resRow.payload_json) : {};
            } catch (e) {}

            $('#form-arkl-save')[0].reset();
            $('#arkl_modal_id_resource').val(resRow.id_ss_resource);
            $('#arkl_modal_no_registrasi').val(reg);
            $('#arkl_modal_no_reg_view').val(reg);
            $('#arkl_modal_faskes_code').val(resRow.ss_faskes_code || '');
            $('#arkl_modal_resource_type').val(resRow.resource_type);
            $('#arkl_modal_status').val(parsed.status || 'completed');
            $('#arkl_modal_code_value').val(resRow.code_value || '');
            $('#arkl_modal_code_display').val(resRow.code_display || '');
            $('#arkl_modal_effective_date').val(toDatetimeLocal(parsed.effectiveDateTime || parsed.period?.start || row.tanggal_registrasi));

            if (resRow.resource_type === 'ClinicalImpression') {
                $('#arkl_modal_condition_id').val((parsed.problem?.[0]?.reference || '').replace('Condition/', ''));
                $('#arkl_modal_prognosis').val(parsed.prognosisReference?.[0]?.display || '');
                $('#arkl_modal_summary').val(parsed.summary || '');
            } else if (resRow.resource_type === 'CarePlan') {
                $('#arkl_modal_cp_intent').val(parsed.intent || 'plan');
                $('#arkl_modal_cp_title').val(parsed.title || '');
                $('#arkl_modal_cp_scheduled').val(toDatetimeLocal(parsed.activity?.[0]?.detail?.scheduledString || ''));
                $('#arkl_modal_cp_description').val(parsed.description || '');
            } else if (resRow.resource_type === 'ServiceRequest') {
                $('#arkl_modal_sr_intent').val(parsed.intent || 'order');
                $('#arkl_modal_sr_priority').val(parsed.priority || 'routine');
                $('#arkl_modal_sr_category').val(parsed.category?.[0]?.coding?.[0]?.code || '108252007');
                $('#arkl_modal_sr_note').val(parsed.note?.[0]?.text || '');
            }

            $('#arkl_modal_payload').text(resRow.payload_json ? JSON.stringify(parsed, null, 2) : '{}');
            toggleArklSections();
            if (arklModalInstance) arklModalInstance.show();
        });

        $('#form-arkl-save').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: arklUrls.save,
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (res.id_ss_resource) $('#arkl_modal_id_resource').val(res.id_ss_resource);
                    if (res.payload) $('#arkl_modal_payload').text(JSON.stringify(res.payload, null, 2));
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadArklList();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data.';
                    Swal.fire("Gagal", msg, "error");
                }
            });
        });

        $('#btn-arkl-modal-send').on('click', function() {
            $.ajax({
                url: arklUrls.save,
                type: "POST",
                dataType: "json",
                data: $('#form-arkl-save').serialize()
            }).done(function(saveRes) {
                const recId = saveRes.id_ss_resource || $('#arkl_modal_id_resource').val();
                if (!recId) return;
                sendSingleArkl({ id_ss_resource: recId }).done(function(sendRes) {
                    if (arklModalInstance) arklModalInstance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: sendRes.message || 'Terkirim ke SATUSEHAT',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadArklList();
                }).fail(function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim data.';
                    Swal.fire("Gagal", msg, "error");
                });
            }).fail(function(xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan antrean.';
                Swal.fire("Gagal", msg, "error");
            });
        });

        $(document).on('click', '.btn-arkl-send-one', function() {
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
                    runArklBatch([recId], "Mengirim Resource...");
                }
            });
        });

        $(document).on('click', '.btn-arkl-send-reg', function() {
            const reg = $(this).data('reg');
            const row = arklRowCache[reg];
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
                    runArklBatch(ids, `Mengirim ${reg}...`);
                }
            });
        });

        $('#btn-arkl-send-all').on('click', function() {
            const ids = [];
            Object.values(arklRowCache).forEach(row => {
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
                    runArklBatch(ids, "Mengirim Semua Data...");
                }
            });
        });
    });
</script>
@endsection
