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
        max-height: 280px;
        overflow: auto;
    }

    .section-box {
        border: 1px solid rgba(79, 70, 229, 0.25);
        background-color: rgba(79, 70, 229, 0.04);
        border-radius: 12px;
        padding: 14px;
    }

    /* Scroll khusus body modal */
    #modal-rm-detail .modal-dialog {
        max-height: calc(100vh - 2rem);
    }

    #modal-rm-detail .modal-content {
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modal-rm-detail #form-rm-save {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #modal-rm-detail .modal-header,
    #modal-rm-detail .modal-footer {
        flex-shrink: 0;
    }

    #modal-rm-detail .modal-body {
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
                            <i class="fas fa-file-medical-alt text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-clipboard me-1"></i> SATUSEHAT RESUME MEDIS
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">FHIR R4 — Composition / Discharge Summary</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Resume Medis &amp; Ringkasan Perawatan Pasien
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Susun, pratinjau payload FHIR Composition, dan sinkronkan resume medis (rawat jalan, IGD, maupun rawat inap) ke SATUSEHAT.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Reg: <strong id="rm-total-reg">0</strong> | Sukses: <strong id="rm-done-count">0</strong>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-rm-send-all">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Semua
                        </button>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-rm-reload">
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
                <select id="rm_filter_status" class="form-select form-select-sm">
                    <option value="all" selected>Semua Status</option>
                    <option value="pending">Pending / Belum Kirim</option>
                    <option value="success">Terkirim (Success)</option>
                    <option value="failed">Gagal (Failed)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Jenis Layanan</label>
                <select id="rm_filter_layanan" class="form-select form-select-sm">
                    <option value="all" selected>Semua Layanan</option>
                    <option value="RAWAT_JALAN">Rawat Jalan</option>
                    <option value="IGD">IGD</option>
                    <option value="RAWAT_INAP">Rawat Inap</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Awal</label>
                <input type="date" id="rm_filter_tgl_awal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Akhir</label>
                <input type="date" id="rm_filter_tgl_akhir" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold mb-1">Cari No. Reg / PID / NIK / Nama Pasien / IHS ID</label>
                <input type="text" id="rm_filter_search" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-rm-satusehat" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 15%;">No. Registrasi / Tgl</th>
                        <th style="width: 16%;">Pasien</th>
                        <th style="width: 18%;">Referensi IHS</th>
                        <th style="width: 26%;">Ringkasan Resume Medis</th>
                        <th class="text-center" style="width: 21%;">Aksi Kirim</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit & Pratinjau Payload Resume Medis -->
<div class="modal fade" id="modal-rm-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-file-medical-alt me-2 text-info"></i> Detail &amp; Payload Resume Medis (Composition)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-rm-save">
                @csrf
                <input type="hidden" name="id_ss_resume" id="rm_modal_id">
                <input type="hidden" name="no_registrasi" id="rm_modal_no_registrasi">
                <input type="hidden" name="ss_faskes_code" id="rm_modal_faskes_code">

                <div class="modal-body p-4">
                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-id-card me-1"></i> Metadata Dokumen Resume Medis</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">No. Registrasi</label>
                            <input type="text" class="form-control form-control-sm" id="rm_modal_no_reg_view" readonly style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Status Composition</label>
                            <select class="form-select form-select-sm" id="rm_modal_status" name="composition_status">
                                <option value="preliminary">preliminary</option>
                                <option value="final" selected>final</option>
                                <option value="amended">amended</option>
                                <option value="entered-in-error">entered-in-error</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Kondisi Pulang</label>
                            <select class="form-select form-select-sm" id="rm_modal_disposition" name="discharge_disposition">
                                <option value="home" selected>Pulang ke Rumah (Home)</option>
                                <option value="transfer">Rujuk / Pindah RS</option>
                                <option value="against-advice">Pulang Atas Permintaan Sendiri</option>
                                <option value="expired">Meninggal</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Judul Dokumen</label>
                            <input type="text" class="form-control form-control-sm" id="rm_modal_title" name="title" value="Resume Medis Pasien">
                        </div>
                    </div>

                    <div class="section-box mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-notes-medical me-1"></i> Isi Ringkasan Klinis</h6>
                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Keluhan Utama (Chief Complaint)</label>
                                <textarea class="form-control form-control-sm" rows="2" id="rm_modal_chief_complaint" name="chief_complaint" placeholder="Keluhan utama saat masuk..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Ringkasan Perjalanan Penyakit</label>
                                <textarea class="form-control form-control-sm" rows="2" id="rm_modal_clinical_summary" name="clinical_summary" placeholder="Ringkasan pemeriksaan fisik, lab/rad, dan respon terapi..."></textarea>
                            </div>
                        </div>

                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Diagnosis Utama &amp; Sekunder (ICD-10)</label>
                                <textarea class="form-control form-control-sm" rows="2" id="rm_modal_diagnosis_summary" name="diagnosis_summary" placeholder="Contoh: I10 - Essential hypertension (Primer)"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tindakan / Prosedur (ICD-9-CM)</label>
                                <textarea class="form-control form-control-sm" rows="2" id="rm_modal_procedure_summary" name="procedure_summary" placeholder="Contoh: 89.03 - Interview and evaluation..."></textarea>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Terapi / Obat Pulang (KFA)</label>
                                <textarea class="form-control form-control-sm" rows="2" id="rm_modal_medication_summary" name="medication_summary" placeholder="Daftar obat pulang & aturan pakai..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Instruksi Tindak Lanjut &amp; Kontrol</label>
                                <textarea class="form-control form-control-sm" rows="2" id="rm_modal_discharge_instruction" name="discharge_instruction" placeholder="Jadwal kontrol, edukasi, dan tanda bahaya..."></textarea>
                            </div>
                        </div>
                    </div>

                    <label class="form-label small fw-bold text-muted">Preview FHIR Composition JSON</label>
                    <pre class="payload-pre mb-0" id="rm_modal_payload">{}</pre>
                </div>

                <div class="modal-footer flex-wrap gap-2">
                    <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary px-3">
                        <i class="fas fa-save me-1"></i> Simpan Resume
                    </button>
                    <button type="button" class="btn ent-btn ent-btn-success px-3" id="btn-rm-modal-send">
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
    let rmDt;
    let rmModalInstance;
    let rmRowCache = {};

    const rmUrls = {
        list: "{{ route('menu_satu_resume_medis_list', $routeParams) }}",
        save: "{{ route('menu_satu_resume_medis_save', $routeParams) }}",
        send: "{{ route('menu_satu_resume_medis_send', $routeParams) }}",
        sendBatch: "{{ route('menu_satu_resume_medis_send_batch', $routeParams) }}"
    };

    function escapeHtml(val) {
        return $('<div>').text(val == null ? '' : String(val)).html();
    }

    function renderRmBadge(status) {
        const st = (status || 'pending').toLowerCase();
        if (st === 'success') {
            return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">Terkirim</span>`;
        }
        if (st === 'failed') {
            return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">Gagal</span>`;
        }
        return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">Pending</span>`;
    }

    function sendSingleRm(dataObj) {
        return $.ajax({
            url: rmUrls.send,
            type: "POST",
            dataType: "json",
            data: Object.assign({ "_token": "{{ csrf_token() }}" }, dataObj)
        });
    }

    async function runRmBatch(noRegistrasis, titleLabel) {
        if (!noRegistrasis || noRegistrasis.length === 0) {
            Swal.fire("Info", "Tidak ada resume medis untuk dikirim.", "info");
            return;
        }

        Swal.fire({
            title: titleLabel || "Mengirim Resume Medis...",
            html: `Memproses <b>${noRegistrasis.length}</b> registrasi...`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const res = await $.ajax({
                url: rmUrls.sendBatch,
                type: "POST",
                dataType: "json",
                data: {
                    "_token": "{{ csrf_token() }}",
                    no_registrasi: noRegistrasis
                }
            });

            await loadRmList();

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

    function loadRmList() {
        return $.ajax({
            url: rmUrls.list,
            type: "GET",
            dataType: "json",
            data: {
                sync_status: $('#rm_filter_status').val(),
                jenis_layanan: $('#rm_filter_layanan').val(),
                tgl_mulai: $('#rm_filter_tgl_awal').val(),
                tgl_selesai: $('#rm_filter_tgl_akhir').val(),
                search: $('#rm_filter_search').val()
            },
            success: function(res) {
                const rows = res.data || [];
                rmDt.clear();
                rmRowCache = {};

                let doneCount = 0;

                rows.forEach((row, index) => {
                    rmRowCache[row.no_registrasi] = row;
                    const rm = row.resume || {};
                    const st = (rm.sync_status || 'pending').toLowerCase();
                    if (st === 'success') doneCount++;

                    const refHtml = `
                        <div class="small">PAT: <span class="code-chip">${escapeHtml(row.ihs_patient_id || 'Kosong')}</span></div>
                        <div class="small mt-1">ENC: <span class="code-chip">${escapeHtml(row.ihs_encounter_id || 'Kosong')}</span></div>
                        <div class="small mt-1">COMP: <span class="code-chip">${escapeHtml(rm.satusehat_id || '-')}</span></div>
                    `;

                    const errHtml = rm.last_error_message
                        ? `<div class="text-danger small mt-1"><i class="fas fa-exclamation-circle me-1"></i>${escapeHtml(rm.last_error_message)}</div>`
                        : '';

                    const summaryHtml = `
                        <div class="d-flex flex-wrap gap-1 mb-1">
                            ${renderRmBadge(rm.sync_status)}
                            <span class="badge bg-light text-dark border">${escapeHtml(row.jenis_layanan || '-')}</span>
                        </div>
                        <div class="small fw-semibold">${escapeHtml(rm.diagnosis_summary || row.keluhan_medis || 'Belum diisi')}</div>
                        ${rm.discharge_instruction ? `<div class="small text-muted mt-1">Kontrol: ${escapeHtml(rm.discharge_instruction)}</div>` : ''}
                        ${errHtml}
                    `;

                    const aksiHtml = `
                        <div class="d-flex flex-column gap-1">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-rm-edit" data-reg="${escapeHtml(row.no_registrasi)}">
                                <i class="fas fa-edit me-1"></i> Edit / Preview
                            </button>
                            <button type="button" class="btn btn-sm ent-btn ent-btn-success w-100 btn-rm-send" data-reg="${escapeHtml(row.no_registrasi)}">
                                <i class="fas fa-paper-plane me-1"></i> Kirim Resume
                            </button>
                        </div>
                    `;

                    rmDt.row.add([
                        `<div class="text-center fw-semibold">${index + 1}</div>`,
                        `<div><span class="code-chip">${escapeHtml(row.no_registrasi || '-')}</span></div><div class="small text-muted mt-1">${escapeHtml(row.tanggal_registrasi || '-')}</div>`,
                        `<div class="fw-bold text-uppercase">${escapeHtml(row.pasien_nama || '-')}</div><div class="small text-muted">PID: ${escapeHtml(row.pasien_rm || '-')}</div>`,
                        refHtml,
                        summaryHtml,
                        aksiHtml
                    ]);
                });

                rmDt.draw();
                $('#rm-total-reg').text(rows.length);
                $('#rm-done-count').text(doneCount);
            }
        });
    }

    $(document).ready(function() {
        const modalEl = document.getElementById('modal-rm-detail');
        if (modalEl && window.bootstrap) {
            rmModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        }

        rmDt = $('#table-rm-satusehat').DataTable({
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

        loadRmList();

        $('#rm_filter_status, #rm_filter_layanan, #rm_filter_tgl_awal, #rm_filter_tgl_akhir, #btn-rm-reload').on('change click', function() {
            loadRmList();
        });

        let rmTimer;
        $('#rm_filter_search').on('keyup', function() {
            clearTimeout(rmTimer);
            rmTimer = setTimeout(loadRmList, 250);
        });

        $(document).on('click', '.btn-rm-edit', function() {
            const reg = $(this).data('reg');
            const row = rmRowCache[reg];
            if (!row) return;

            const rm = row.resume || {};
            $('#form-rm-save')[0].reset();
            $('#rm_modal_id').val(rm.id_ss_resume || '');
            $('#rm_modal_no_registrasi').val(reg);
            $('#rm_modal_no_reg_view').val(reg);
            $('#rm_modal_faskes_code').val(row.ss_faskes_code || '');
            $('#rm_modal_status').val(rm.composition_status || 'final');
            $('#rm_modal_disposition').val(rm.discharge_disposition || 'home');
            $('#rm_modal_title').val(rm.title || 'Resume Medis Pasien');
            $('#rm_modal_chief_complaint').val(rm.chief_complaint || row.keluhan_medis || '');
            $('#rm_modal_clinical_summary').val(rm.clinical_summary || '');
            $('#rm_modal_diagnosis_summary').val(rm.diagnosis_summary || '');
            $('#rm_modal_procedure_summary').val(rm.procedure_summary || '');
            $('#rm_modal_medication_summary').val(rm.medication_summary || '');
            $('#rm_modal_discharge_instruction').val(rm.discharge_instruction || '');

            let parsedPayload = {};
            try {
                parsedPayload = rm.payload_json ? JSON.parse(rm.payload_json) : {};
            } catch (e) {}
            $('#rm_modal_payload').text(JSON.stringify(parsedPayload, null, 2));

            if (rmModalInstance) rmModalInstance.show();
        });

        $('#form-rm-save').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: rmUrls.save,
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (res.id_ss_resume) $('#rm_modal_id').val(res.id_ss_resume);
                    if (res.payload) $('#rm_modal_payload').text(JSON.stringify(res.payload, null, 2));
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Resume medis tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadRmList();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan resume medis.';
                    Swal.fire("Gagal", msg, "error");
                }
            });
        });

        $('#btn-rm-modal-send').on('click', function() {
            $.ajax({
                url: rmUrls.save,
                type: "POST",
                dataType: "json",
                data: $('#form-rm-save').serialize()
            }).done(function(saveRes) {
                const reg = $('#rm_modal_no_registrasi').val();
                sendSingleRm({ no_registrasi: reg }).done(function(sendRes) {
                    if (rmModalInstance) rmModalInstance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: sendRes.message || 'Resume medis terkirim',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadRmList();
                }).fail(function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim resume medis.';
                    Swal.fire("Gagal", msg, "error");
                });
            }).fail(function(xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan resume medis.';
                Swal.fire("Gagal", msg, "error");
            });
        });

        $(document).on('click', '.btn-rm-send', function() {
            const reg = $(this).data('reg');
            Swal.fire({
                title: "Kirim Resume Medis?",
                text: `Resume medis registrasi "${reg}" akan dikirim ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runRmBatch([reg], `Mengirim ${reg}...`);
                }
            });
        });

        $('#btn-rm-send-all').on('click', function() {
            const regs = Object.values(rmRowCache)
                .filter(row => (row.resume?.sync_status || '').toLowerCase() !== 'success')
                .map(row => row.no_registrasi);

            if (!regs.length) {
                Swal.fire("Info", "Tidak ada resume medis pending/gagal untuk dikirim.", "info");
                return;
            }

            Swal.fire({
                title: "Kirim Semua Resume Medis?",
                text: `Akan mengirim ${regs.length} resume medis ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim Semua",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runRmBatch(regs, "Mengirim Semua Resume Medis...");
                }
            });
        });
    });
</script>
@endsection
