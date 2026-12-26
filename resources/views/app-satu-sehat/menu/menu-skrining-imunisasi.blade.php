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
    #modal-si-detail .modal-dialog {
        max-height: calc(100vh - 2rem);
    }

    #modal-si-detail .modal-content {
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modal-si-detail #form-si-save {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #modal-si-detail .modal-header,
    #modal-si-detail .modal-footer {
        flex-shrink: 0;
    }

    #modal-si-detail .modal-body {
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
                            <i class="fas fa-syringe text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-shield-virus me-1"></i> SATUSEHAT SKRINING &amp; IMUNISASI
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">FHIR R4 — QuestionnaireResponse • Immunization • Observation</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Skrining Layak Vaksin &amp; Imunisasi Pasien
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Kelola skrining pra-vaksinasi (QuestionnaireResponse), catatan imunisasi (Immunization), serta KIPI/observasi (Observation) ke SATUSEHAT.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Reg: <strong id="si-total-reg">0</strong> | Sukses: <strong id="si-done-count">0</strong>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-si-send-all">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Semua
                        </button>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-si-reload">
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
                <select id="si_filter_status" class="form-select form-select-sm">
                    <option value="all" selected>Semua Status</option>
                    <option value="pending">Pending / Belum Kirim</option>
                    <option value="success">Terkirim (Success)</option>
                    <option value="failed">Gagal (Failed)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tipe Resource</label>
                <select id="si_filter_type" class="form-select form-select-sm">
                    <option value="all" selected>Semua Tipe</option>
                    <option value="QuestionnaireResponse">QuestionnaireResponse</option>
                    <option value="Immunization">Immunization</option>
                    <option value="Observation">Observation (KIPI/TTV)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Awal</label>
                <input type="date" id="si_filter_tgl_awal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Akhir</label>
                <input type="date" id="si_filter_tgl_akhir" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold mb-1">Cari No. Reg / PID / NIK / Nama Pasien / IHS ID</label>
                <input type="text" id="si_filter_search" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-si-satusehat" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 15%;">No. Registrasi / Tgl</th>
                        <th style="width: 16%;">Pasien</th>
                        <th style="width: 18%;">Referensi IHS</th>
                        <th style="width: 26%;">Skrining &amp; Imunisasi</th>
                        <th class="text-center" style="width: 21%;">Aksi Kirim</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Input / Edit & Pratinjau Payload Skrining & Imunisasi -->
<div class="modal fade" id="modal-si-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-syringe me-2 text-info"></i> Detail &amp; Payload Skrining / Imunisasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-si-save">
                @csrf
                <input type="hidden" name="id_ss_resource" id="si_modal_id_resource">
                <input type="hidden" name="no_registrasi" id="si_modal_no_registrasi">
                <input type="hidden" name="ss_faskes_code" id="si_modal_faskes_code">

                <div class="modal-body p-4">
                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-id-card me-1"></i> Informasi Registrasi &amp; Tipe FHIR</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">No. Registrasi</label>
                            <input type="text" class="form-control form-control-sm" id="si_modal_no_reg_view" readonly style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tipe Resource</label>
                            <select class="form-select form-select-sm" id="si_modal_resource_type" name="resource_type" required>
                                <option value="QuestionnaireResponse">QuestionnaireResponse (Skrining Pra-Vaksin)</option>
                                <option value="Immunization">Immunization (Pemberian Vaksin)</option>
                                <option value="Observation">Observation (KIPI / Observasi Pasca-Vaksin)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Status FHIR</label>
                            <select class="form-select form-select-sm" id="si_modal_status" name="status">
                                <option value="completed" selected>completed</option>
                                <option value="in-progress">in-progress</option>
                                <option value="not-done">not-done</option>
                                <option value="entered-in-error">entered-in-error</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Waktu Pelaksanaan</label>
                            <input type="datetime-local" class="form-control form-control-sm" id="si_modal_occurrence_date" name="occurrence_date">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode Sistem</label>
                            <input type="text" class="form-control form-control-sm" id="si_modal_code_system" name="code_system" value="http://sys-ids.kemkes.go.id/kfa" style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode Vaksin / Skrining</label>
                            <input type="text" class="form-control form-control-sm" id="si_modal_code_value" name="code_value" required placeholder="cth: 93001014 / CVX" style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Nama Vaksin / Formulir Skrining / Observasi</label>
                            <input type="text" class="form-control form-control-sm" id="si_modal_code_display" name="code_display" required placeholder="cth: Vaksin Hepatitis B / Skrining Layak Vaksin">
                        </div>
                    </div>

                    <!-- QuestionnaireResponse -->
                    <div class="section-box mb-4 si-qr-fields">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-clipboard-list me-1"></i> Atribut Skrining Pra-Vaksin (QuestionnaireResponse)</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Status Kelayakan</label>
                                <select class="form-select form-select-sm" id="si_modal_qr_layak" name="qr_layak">
                                    <option value="LAYAK" selected>LAYAK VAKSIN</option>
                                    <option value="TUNDA">TUNDA</option>
                                    <option value="TIDAK_LAYAK">TIDAK LAYAK</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Demam / Batuk / ISPA 7 Hari</label>
                                <select class="form-select form-select-sm" id="si_modal_qr_gejala" name="qr_gejala">
                                    <option value="false" selected>Tidak Ada</option>
                                    <option value="true">Ada</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Riwayat Alergi Vaksin</label>
                                <select class="form-select form-select-sm" id="si_modal_qr_alergi" name="qr_alergi">
                                    <option value="false" selected>Tidak Ada</option>
                                    <option value="true">Ada</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Catatan Skrining</label>
                                <textarea class="form-control form-control-sm" rows="2" id="si_modal_qr_note" name="qr_note" placeholder="Catatan hasil wawancara & pemeriksaan awal..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Immunization -->
                    <div class="section-box mb-4 si-imm-fields d-none">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-shield-alt me-1"></i> Atribut Pemberian Vaksin (Immunization)</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">No. Batch / Lot Number</label>
                                <input type="text" class="form-control form-control-sm" id="si_modal_lot_number" name="lot_number" placeholder="cth: LOT-2026-01" style="font-family: 'JetBrains Mono', monospace;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Dosis Ke-</label>
                                <input type="text" class="form-control form-control-sm" id="si_modal_dose_number" name="dose_number" value="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Rute Pemberian</label>
                                <select class="form-select form-select-sm" id="si_modal_route_code" name="route_code">
                                    <option value="IM" selected>IM — Intramuscular</option>
                                    <option value="SC">SC — Subcutaneous</option>
                                    <option value="PO">PO — Oral</option>
                                    <option value="ID">ID — Intradermal</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Lokasi Suntikan (Site)</label>
                                <select class="form-select form-select-sm" id="si_modal_site_code" name="site_code">
                                    <option value="LA" selected>Left Arm (Lengan Kiri)</option>
                                    <option value="RA">Right Arm (Lengan Kanan)</option>
                                    <option value="LT">Left Thigh (Paha Kiri)</option>
                                    <option value="RT">Right Thigh (Paha Kanan)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Primary Source</label>
                                <select class="form-select form-select-sm" id="si_modal_primary_source" name="primary_source">
                                    <option value="1" selected>Ya (Faskes ini)</option>
                                    <option value="0">Tidak (Riwayat luar)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Observation (KIPI / Observasi) -->
                    <div class="section-box mb-4 si-obs-fields d-none">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-heartbeat me-1"></i> Atribut Observasi / KIPI (Observation)</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nilai / Hasil Observasi</label>
                                <input type="text" class="form-control form-control-sm" id="si_modal_obs_value" name="obs_value" placeholder="cth: Tidak ada KIPI / Suhu 36.7 C">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Satuan (Unit)</label>
                                <input type="text" class="form-control form-control-sm" id="si_modal_obs_unit" name="obs_unit" placeholder="cth: Cel">
                            </div>
                        </div>
                    </div>

                    <label class="form-label small fw-bold text-muted">Preview FHIR JSON</label>
                    <pre class="payload-pre mb-0" id="si_modal_payload">{}</pre>
                </div>

                <div class="modal-footer flex-wrap gap-2">
                    <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary px-3">
                        <i class="fas fa-save me-1"></i> Simpan Antrean
                    </button>
                    <button type="button" class="btn ent-btn ent-btn-success px-3" id="btn-si-modal-send">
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
    let siDt;
    let siModalInstance;
    let siRowCache = {};

    const siUrls = {
        list: "{{ route('menu_satu_skrining_imunisasi_list', $routeParams) }}",
        save: "{{ route('menu_satu_skrining_imunisasi_save', $routeParams) }}",
        send: "{{ route('menu_satu_skrining_imunisasi_send', $routeParams) }}",
        sendBatch: "{{ route('menu_satu_skrining_imunisasi_send_batch', $routeParams) }}"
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

    function renderSiBadge(status, prefix) {
        const st = (status || 'pending').toLowerCase();
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">${prefix}: OK</span>`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">${prefix}: Fail</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">${prefix}: Pending</span>`;
    }

    function toggleSiSections() {
        const type = $('#si_modal_resource_type').val();
        $('.si-qr-fields').toggleClass('d-none', type !== 'QuestionnaireResponse');
        $('.si-imm-fields').toggleClass('d-none', type !== 'Immunization');
        $('.si-obs-fields').toggleClass('d-none', type !== 'Observation');

        if (!$('#si_modal_id_resource').val()) {
            if (type === 'QuestionnaireResponse') {
                $('#si_modal_code_system').val('http://loinc.org');
            } else if (type === 'Immunization') {
                $('#si_modal_code_system').val('http://sys-ids.kemkes.go.id/kfa');
            } else {
                $('#si_modal_code_system').val('http://snomed.info/sct');
            }
        }
    }

    function sendSingleSi(dataObj) {
        return $.ajax({
            url: siUrls.send,
            type: "POST",
            dataType: "json",
            data: Object.assign({ "_token": "{{ csrf_token() }}" }, dataObj)
        });
    }

    async function runSiBatch(resourceIds, titleLabel) {
        if (!resourceIds || resourceIds.length === 0) {
            Swal.fire("Info", "Tidak ada data Skrining / Imunisasi untuk dikirim.", "info");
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
                url: siUrls.sendBatch,
                type: "POST",
                dataType: "json",
                data: {
                    "_token": "{{ csrf_token() }}",
                    ids: resourceIds
                }
            });

            await loadSiList();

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

    function loadSiList() {
        return $.ajax({
            url: siUrls.list,
            type: "GET",
            dataType: "json",
            data: {
                sync_status: $('#si_filter_status').val(),
                resource_type: $('#si_filter_type').val(),
                tgl_mulai: $('#si_filter_tgl_awal').val(),
                tgl_selesai: $('#si_filter_tgl_akhir').val(),
                search: $('#si_filter_search').val()
            },
            success: function(res) {
                const rows = res.data || [];
                siDt.clear();
                siRowCache = {};

                let doneCount = 0;

                rows.forEach((row, index) => {
                    siRowCache[row.no_registrasi] = row;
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
                                QuestionnaireResponse: 'QR',
                                Immunization: 'IMM',
                                Observation: 'OBS'
                            };
                            const errTxt = r.last_error_message
                                ? `<div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>${escapeHtml(r.last_error_message)}</div>`
                                : '';
                            return `
                                <div class="res-chip mb-1">
                                    <div class="d-flex justify-content-between align-items-center gap-1">
                                        <div class="small">
                                            ${renderSiBadge(r.sync_status, prefixMap[r.resource_type] || 'FHIR')}
                                            <span class="code-chip ms-1">${escapeHtml(r.code_value || '-')}</span>
                                            <span class="fw-semibold">${escapeHtml(r.code_display || '-')}</span>
                                        </div>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1 btn-si-edit" data-reg="${escapeHtml(row.no_registrasi)}" data-id="${r.id_ss_resource}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-success py-0 px-1 btn-si-send-one" data-reg="${escapeHtml(row.no_registrasi)}" data-id="${r.id_ss_resource}" title="Kirim">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </div>
                                    </div>
                                    ${errTxt}
                                </div>
                            `;
                        }).join('')
                        : `<div class="small text-muted">Belum ada data skrining / imunisasi</div>`;

                    const pendingIds = resources
                        .filter(r => (r.sync_status || '').toLowerCase() !== 'success')
                        .map(r => r.id_ss_resource);

                    const aksiHtml = `
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary flex-fill btn-si-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="QuestionnaireResponse">
                                    + Skrining
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-info flex-fill btn-si-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="Immunization">
                                    + Vaksin
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary flex-fill btn-si-add" data-reg="${escapeHtml(row.no_registrasi)}" data-faskes="${escapeHtml(row.ss_faskes_code || '')}" data-type="Observation">
                                    + KIPI
                                </button>
                            </div>
                            <button type="button" class="btn btn-sm ent-btn ent-btn-success w-100 btn-si-send-reg" data-reg="${escapeHtml(row.no_registrasi)}" ${pendingIds.length === 0 ? 'disabled' : ''}>
                                <i class="fas fa-paper-plane me-1"></i> Kirim (${pendingIds.length})
                            </button>
                        </div>
                    `;

                    siDt.row.add([
                        `<div class="text-center fw-semibold">${index + 1}</div>`,
                        `<div><span class="code-chip">${escapeHtml(row.no_registrasi || '-')}</span></div><div class="small text-muted mt-1">${escapeHtml(row.tanggal_registrasi || '-')}</div>`,
                        `<div class="fw-bold text-uppercase">${escapeHtml(row.pasien_nama || '-')}</div><div class="small text-muted">PID: ${escapeHtml(row.pasien_rm || '-')}</div>`,
                        refHtml,
                        chipsHtml,
                        aksiHtml
                    ]);
                });

                siDt.draw();
                $('#si-total-reg').text(rows.length);
                $('#si-done-count').text(doneCount);
            }
        });
    }

    $(document).ready(function() {
        const modalEl = document.getElementById('modal-si-detail');
        if (modalEl && window.bootstrap) {
            siModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        }

        siDt = $('#table-si-satusehat').DataTable({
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

        loadSiList();

        $('#si_filter_status, #si_filter_type, #si_filter_tgl_awal, #si_filter_tgl_akhir, #btn-si-reload').on('change click', function() {
            loadSiList();
        });

        let siTimer;
        $('#si_filter_search').on('keyup', function() {
            clearTimeout(siTimer);
            siTimer = setTimeout(loadSiList, 250);
        });

        $('#si_modal_resource_type').on('change', toggleSiSections);

        $(document).on('click', '.btn-si-add', function() {
            const reg = $(this).data('reg');
            const faskes = $(this).data('faskes') || '';
            const type = $(this).data('type') || 'QuestionnaireResponse';

            $('#form-si-save')[0].reset();
            $('#si_modal_id_resource').val('');
            $('#si_modal_no_registrasi').val(reg);
            $('#si_modal_no_reg_view').val(reg);
            $('#si_modal_faskes_code').val(faskes);
            $('#si_modal_resource_type').val(type);
            $('#si_modal_payload').text('{}');
            toggleSiSections();
            if (siModalInstance) siModalInstance.show();
        });

        $(document).on('click', '.btn-si-edit', function() {
            const reg = $(this).data('reg');
            const resId = Number($(this).data('id'));
            const row = siRowCache[reg];
            const resRow = (row?.resources || []).find(x => Number(x.id_ss_resource) === resId);
            if (!resRow) return;

            let parsed = {};
            try {
                parsed = resRow.payload_json ? JSON.parse(resRow.payload_json) : {};
            } catch (e) {}

            $('#form-si-save')[0].reset();
            $('#si_modal_id_resource').val(resRow.id_ss_resource);
            $('#si_modal_no_registrasi').val(reg);
            $('#si_modal_no_reg_view').val(reg);
            $('#si_modal_faskes_code').val(resRow.ss_faskes_code || '');
            $('#si_modal_resource_type').val(resRow.resource_type);
            $('#si_modal_status').val(parsed.status || 'completed');
            $('#si_modal_code_system').val(resRow.code_system || '');
            $('#si_modal_code_value').val(resRow.code_value || '');
            $('#si_modal_code_display').val(resRow.code_display || '');
            $('#si_modal_occurrence_date').val(toDatetimeLocal(parsed.authored || parsed.occurrenceDateTime || parsed.effectiveDateTime || row.tanggal_registrasi));

            if (resRow.resource_type === 'Immunization') {
                $('#si_modal_lot_number').val(parsed.lotNumber || '');
                $('#si_modal_dose_number').val(parsed.protocolApplied?.[0]?.doseNumberPositiveInt || '1');
                $('#si_modal_route_code').val(parsed.route?.coding?.[0]?.code || 'IM');
                $('#si_modal_site_code').val(parsed.site?.coding?.[0]?.code || 'LA');
                $('#si_modal_primary_source').val(parsed.primarySource === false ? '0' : '1');
            } else if (resRow.resource_type === 'Observation') {
                $('#si_modal_obs_value').val(parsed.valueQuantity?.value ?? parsed.valueString ?? '');
                $('#si_modal_obs_unit').val(parsed.valueQuantity?.unit || '');
            }

            $('#si_modal_payload').text(resRow.payload_json ? JSON.stringify(parsed, null, 2) : '{}');
            toggleSiSections();
            if (siModalInstance) siModalInstance.show();
        });

        $('#form-si-save').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: siUrls.save,
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (res.id_ss_resource) $('#si_modal_id_resource').val(res.id_ss_resource);
                    if (res.payload) $('#si_modal_payload').text(JSON.stringify(res.payload, null, 2));
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadSiList();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data.';
                    Swal.fire("Gagal", msg, "error");
                }
            });
        });

        $('#btn-si-modal-send').on('click', function() {
            $.ajax({
                url: siUrls.save,
                type: "POST",
                dataType: "json",
                data: $('#form-si-save').serialize()
            }).done(function(saveRes) {
                const recId = saveRes.id_ss_resource || $('#si_modal_id_resource').val();
                if (!recId) return;
                sendSingleSi({ id_ss_resource: recId }).done(function(sendRes) {
                    if (siModalInstance) siModalInstance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: sendRes.message || 'Terkirim ke SATUSEHAT',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadSiList();
                }).fail(function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim data.';
                    Swal.fire("Gagal", msg, "error");
                });
            }).fail(function(xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan antrean.';
                Swal.fire("Gagal", msg, "error");
            });
        });

        $(document).on('click', '.btn-si-send-one', function() {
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
                    runSiBatch([recId], "Mengirim Resource...");
                }
            });
        });

        $(document).on('click', '.btn-si-send-reg', function() {
            const reg = $(this).data('reg');
            const row = siRowCache[reg];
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
                    runSiBatch(ids, `Mengirim ${reg}...`);
                }
            });
        });

        $('#btn-si-send-all').on('click', function() {
            const ids = [];
            Object.values(siRowCache).forEach(row => {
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
                    runSiBatch(ids, "Mengirim Semua Data...");
                }
            });
        });
    });
</script>
@endsection
