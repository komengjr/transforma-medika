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
        padding: 3px 8px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.64rem;
        letter-spacing: 0.02em;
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

    .med-row-item {
        padding: 6px 0;
        border-bottom: 1px dashed rgba(99, 102, 241, 0.22);
    }

    .med-row-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .med-row-item:first-child {
        padding-top: 0;
    }

    .payload-pre {
        background-color: #0f172a;
        color: #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        max-height: 320px;
        overflow: auto;
    }
</style>
@endsection

@section('content')
@php
    $routeParams = ['akses' => $akses, 'id' => $code];
    $defaultToday = $todayDate ?? date('Y-m-d');
@endphp

<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-pills text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-prescription-bottle-alt me-1"></i> SATUSEHAT RESEP &amp; PENYERAHAN OBAT
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">Medication • MedicationRequest • MedicationDispense • MedicationStatement</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">
                                Resep Dokter &amp; Penyerahan Obat Farmasi
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                1 baris per No. Registrasi — kelola &amp; kirim obat, resep, penyerahan obat, serta riwayat penggunaan obat pasien.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Reg: <strong id="rx-total-reg">0</strong> | Selesai: <strong id="rx-done-steps">0</strong>/<strong id="rx-total-steps">0</strong>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-success px-3 py-2" id="btn-rx-send-all">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Semua
                        </button>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-rx-reload">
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
                <select id="rx_filter_status" class="form-select form-select-sm">
                    <option value="all" selected>Semua Status</option>
                    <option value="pending">Pending / Belum Kirim</option>
                    <option value="partial">Sebagian Terkirim</option>
                    <option value="success">Terkirim (Success)</option>
                    <option value="failed">Gagal (Failed)</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Awal</label>
                <input type="date" id="rx_filter_tgl_awal" class="form-control form-control-sm" value="{{ $defaultToday }}">
            </div>

            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold mb-1">Tgl Akhir</label>
                <input type="date" id="rx_filter_tgl_akhir" class="form-control form-control-sm" value="{{ $defaultToday }}">
            </div>

            <div class="col-sm-8 col-md-5">
                <label class="form-label small fw-bold mb-1">Cari No. Reg / Pasien / Nama Obat / KFA</label>
                <input type="text" id="rx_filter_search" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>

            <div class="col-sm-4 col-md-1 d-grid">
                <button type="button" id="btn-rx-reset" class="btn btn-sm btn-outline-secondary" title="Reset ke Hari Ini">
                    <i class="fas fa-undo"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-resep-satusehat" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 14%;">No. Registrasi / Tgl</th>
                        <th style="width: 15%;">Pasien</th>
                        <th style="width: 24%;">Daftar Obat &amp; Aturan Pakai</th>
                        <th style="width: 20%;">Kode KFA &amp; Status</th>
                        <th class="text-center" style="width: 23%;">Aksi Kirim</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail / Edit KFA, Jumlah & Payload -->
<div class="modal fade" id="modal-rx-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #fff;">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-capsules me-2 text-info"></i> Detail &amp; Payload Obat SATUSEHAT
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-rx-save">
                @csrf
                <input type="hidden" name="item_id" id="rx_modal_item_id">

                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Code System</label>
                            <input type="text" class="form-control form-control-sm" id="rx_modal_code_system" name="code_system">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Kode KFA</label>
                            <input type="text" class="form-control form-control-sm" id="rx_modal_code_value" name="code_value" style="font-family: 'JetBrains Mono', monospace;">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Nama / Display Obat</label>
                            <input type="text" class="form-control form-control-sm" id="rx_modal_code_display" name="code_display">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Jumlah</label>
                            <input type="number" step="0.5" min="1" class="form-control form-control-sm" id="rx_modal_jumlah" name="jumlah">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Satuan</label>
                            <input type="text" class="form-control form-control-sm" id="rx_modal_satuan" name="satuan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Aturan Pakai (Signa)</label>
                            <input type="text" class="form-control form-control-sm" id="rx_modal_aturan_pakai" name="aturan_pakai">
                        </div>
                    </div>

                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold small" data-bs-toggle="tab" data-bs-target="#rx-pane-req" type="button" role="tab">MedicationRequest</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#rx-pane-disp" type="button" role="tab">MedicationDispense</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#rx-pane-med" type="button" role="tab">Medication</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#rx-pane-stmt" type="button" role="tab">MedicationStatement</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="rx-pane-req" role="tabpanel">
                            <pre class="payload-pre mb-0" id="rx_modal_req_payload"></pre>
                        </div>
                        <div class="tab-pane fade" id="rx-pane-disp" role="tabpanel">
                            <pre class="payload-pre mb-0" id="rx_modal_disp_payload"></pre>
                        </div>
                        <div class="tab-pane fade" id="rx-pane-med" role="tabpanel">
                            <pre class="payload-pre mb-0" id="rx_modal_med_payload"></pre>
                        </div>
                        <div class="tab-pane fade" id="rx-pane-stmt" role="tabpanel">
                            <pre class="payload-pre mb-0" id="rx_modal_stmt_payload"></pre>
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
<script>
(function() {
    const rxUrls = {
        list: "{{ route('menu_satu_resep_list', $routeParams) }}",
        save: "{{ route('menu_satu_resep_save', $routeParams) }}",
        send: "{{ route('menu_satu_resep_send', $routeParams) }}"
    };
    const rxDefaultToday = "{{ $defaultToday }}";

    function loadScriptSequentially(urls, onDone) {
        let i = 0;
        function next() {
            if (i >= urls.length) {
                onDone();
                return;
            }
            const src = urls[i++];
            if (document.querySelector('script[src="' + src + '"]')) {
                next();
                return;
            }
            const s = document.createElement('script');
            s.src = src;
            s.onload = next;
            s.onerror = next;
            document.head.appendChild(s);
        }
        next();
    }

    function ensureJqueryAndDeps(callback) {
        const deps = [
            'https://cdn.datatables.net/2.2.2/js/dataTables.js',
            'https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js',
            'https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js',
            'https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js',
            "{{ asset('asset/js/swetalert.js') }}"
        ];

        const runAfterDeps = () => {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => callback(window.jQuery));
            } else {
                callback(window.jQuery);
            }
        };

        if (window.jQuery) {
            loadScriptSequentially(deps, runAfterDeps);
        } else {
            loadScriptSequentially(['https://code.jquery.com/jquery-3.7.1.min.js', ...deps], runAfterDeps);
        }
    }

    ensureJqueryAndDeps(function($) {
        let rxDt;
        let rxModalInstance;
        let rxMedCache = {};
        let rxGroupCache = {};
        let rxListXhr = null;

        function getTodayStr() {
            if (rxDefaultToday) return rxDefaultToday;
            const d = new Date();
            const pad = n => String(n).padStart(2, '0');
            return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
        }

        function escapeHtml(val) {
            return $('<div>').text(val == null ? '' : String(val)).html();
        }

        function prettyJson(raw) {
            if (!raw) return '{}';
            try {
                return JSON.stringify(JSON.parse(raw), null, 2);
            } catch (e) {
                return String(raw);
            }
        }

        function renderMiniBadge(label, status) {
            const st = (status || 'pending').toLowerCase();
            if (st === 'success') {
                return `<span class="ent-badge" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">${label}: OK</span>`;
            }
            if (st === 'failed') {
                return `<span class="ent-badge" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">${label}: Fail</span>`;
            }
            return `<span class="ent-badge" style="background: rgba(100,116,139,0.14); color:#475569; border:1px solid rgba(100,116,139,0.35);">${label}: Pending</span>`;
        }

        function sendSingleMedStep(med, mode) {
            return $.ajax({
                url: rxUrls.send,
                type: "POST",
                dataType: "json",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "item_id": med.item_id,
                    "mode": mode,
                    "code_system": med.code_system,
                    "code_value": med.code_value,
                    "code_display": med.code_display,
                    "jumlah": med.jumlah,
                    "satuan": med.satuan,
                    "aturan_pakai": med.aturan_pakai
                }
            });
        }

        async function runMedBatch(tasks, titleLabel) {
            if (!tasks || tasks.length === 0) {
                Swal.fire("Info", "Tidak ada data obat untuk dikirim.", "info");
                return;
            }

            let okCount = 0;
            let failCount = 0;
            const errors = [];

            Swal.fire({
                title: titleLabel || "Mengirim Data Obat...",
                html: `Memproses <b>0</b> dari <b>${tasks.length}</b> item...`,
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => Swal.showLoading()
            });

            for (let i = 0; i < tasks.length; i++) {
                const t = tasks[i];
                Swal.update({
                    html: `Mengirim <b>${escapeHtml(t.med.nama_obat)}</b> (${escapeHtml(t.mode)}) — ${i + 1}/${tasks.length}...`
                });

                try {
                    const res = await sendSingleMedStep(t.med, t.mode);
                    if (res && res.status) {
                        okCount++;
                    } else {
                        failCount++;
                        errors.push(`${t.med.nama_obat} (${t.mode}): ${(res && res.message) || 'Gagal'}`);
                    }
                } catch (xhr) {
                    failCount++;
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengirim.';
                    errors.push(`${t.med.nama_obat} (${t.mode}): ${msg}`);
                }
            }

            await loadResepList();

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

        function loadResepList() {
            if (rxListXhr && rxListXhr.readyState !== 4) {
                rxListXhr.abort();
            }

            const todayStr = getTodayStr();
            const tglAwal = $('#rx_filter_tgl_awal').val() || todayStr;
            const tglAkhir = $('#rx_filter_tgl_akhir').val() || todayStr;

            rxListXhr = $.ajax({
                url: rxUrls.list,
                type: "GET",
                dataType: "json",
                data: {
                    sync_status: $('#rx_filter_status').val(),
                    tgl_awal: tglAwal,
                    tgl_akhir: tglAkhir,
                    search: $('#rx_filter_search').val()
                },
                success: function(res) {
                    if (!res || res.status === false) {
                        rxDt.clear().draw();
                        if (window.Swal) Swal.fire("Info", (res && res.message) || "Data tidak dapat dimuat.", "warning");
                        return;
                    }

                    const groups = res.data || [];
                    rxDt.clear();
                    rxMedCache = {};
                    rxGroupCache = {};

                    let totalSteps = 0;
                    let doneSteps = 0;

                    groups.forEach((group, index) => {
                        rxGroupCache[group.no_registrasi] = group;
                        const meds = group.medications || [];

                        let obatHtml = '';
                        let kodeStatusHtml = '';
                        let aksiHtml = '<div class="d-flex flex-column gap-1">';

                        meds.forEach((med, idx) => {
                            rxMedCache[med.item_id] = med;
                            totalSteps += 2;
                            if ((med.req_status || '').toLowerCase() === 'success') doneSteps++;
                            if ((med.disp_status || '').toLowerCase() === 'success') doneSteps++;

                            const noPrefix = meds.length > 1 ? `<span class="badge bg-light text-dark border me-1">${idx + 1}</span>` : '';
                            obatHtml += `
                                <div class="med-row-item">
                                    <div class="fw-semibold">${noPrefix}${escapeHtml(med.nama_obat)}</div>
                                    <div class="small text-muted">Qty: <strong>${escapeHtml(med.jumlah)} ${escapeHtml(med.satuan)}</strong> • ${escapeHtml(med.aturan_pakai)}</div>
                                </div>
                            `;

                            kodeStatusHtml += `
                                <div class="med-row-item">
                                    <span class="code-chip mb-1">${escapeHtml(med.code_value || '-')}</span>
                                    <div class="d-flex flex-wrap gap-1">
                                        ${renderMiniBadge('Med', med.med_status)}
                                        ${renderMiniBadge('Resep', med.req_status)}
                                        ${renderMiniBadge('Serah', med.disp_status)}
                                        ${renderMiniBadge('Stmt', med.stmt_status)}
                                    </div>
                                </div>
                            `;

                            aksiHtml += `
                                <div class="d-flex align-items-center justify-content-end gap-1 med-row-item flex-wrap">
                                    <button type="button" class="btn btn-sm btn-outline-secondary btn-rx-detail" data-id="${med.item_id}" title="Detail & Edit">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary btn-rx-send" data-id="${med.item_id}" data-mode="request" title="Kirim MedicationRequest">Resep</button>
                                        <button type="button" class="btn btn-outline-info btn-rx-send" data-id="${med.item_id}" data-mode="dispense" title="Kirim MedicationDispense">Serah</button>
                                        <button type="button" class="btn btn-outline-dark btn-rx-send" data-id="${med.item_id}" data-mode="statement" title="Kirim MedicationStatement">Stmt</button>
                                        <button type="button" class="btn btn-outline-success btn-rx-send" data-id="${med.item_id}" data-mode="all" title="Kirim Semua Resource Obat Ini"><i class="fas fa-paper-plane"></i></button>
                                    </div>
                                </div>
                            `;
                        });

                        aksiHtml += `
                            <button type="button" class="btn btn-sm ent-btn ent-btn-success w-100 mt-1 btn-rx-send-group" data-reg="${escapeHtml(group.no_registrasi)}">
                                <i class="fas fa-paper-plane me-1"></i> Kirim Semua Obat (${meds.length})
                            </button>
                        </div>`;

                        rxDt.row.add([
                            `<div class="text-center fw-semibold">${index + 1}</div>`,
                            `<div><span class="code-chip">${escapeHtml(group.no_registrasi || '-')}</span></div><div class="small text-muted mt-1">${escapeHtml(group.tanggal_reg || '-')}</div>`,
                            `<div class="fw-bold text-uppercase">${escapeHtml(group.pasien_nama || '-')}</div><div class="small text-muted">RM: ${escapeHtml(group.pasien_rm || '-')}</div>`,
                            obatHtml,
                            kodeStatusHtml,
                            aksiHtml
                        ]);
                    });

                    rxDt.draw();
                    $('#rx-total-reg').text(groups.length);
                    $('#rx-done-steps').text(doneSteps);
                    $('#rx-total-steps').text(totalSteps);
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    if (rxDt) rxDt.clear().draw();
                    const msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : `Gagal memuat data (${xhr.status || 'Error'}).`;
                    if (window.Swal) Swal.fire("Error Memuat Data", msg, "error");
                }
            });
        }

        const todayInit = getTodayStr();
        if (!$('#rx_filter_tgl_awal').val()) $('#rx_filter_tgl_awal').val(todayInit);
        if (!$('#rx_filter_tgl_akhir').val()) $('#rx_filter_tgl_akhir').val(todayInit);

        const modalEl = document.getElementById('modal-rx-detail');
        if (modalEl && window.bootstrap) {
            rxModalInstance = new bootstrap.Modal(modalEl);
        }

        rxDt = $('#table-resep-satusehat').DataTable({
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

        loadResepList();

        $('#rx_filter_status, #rx_filter_tgl_awal, #rx_filter_tgl_akhir, #btn-rx-reload').on('change click', function() {
            loadResepList();
        });

        $('#btn-rx-reset').on('click', function() {
            const d = getTodayStr();
            $('#rx_filter_status').val('all');
            $('#rx_filter_tgl_awal').val(d);
            $('#rx_filter_tgl_akhir').val(d);
            $('#rx_filter_search').val('');
            loadResepList();
        });

        let rxTimer;
        $('#rx_filter_search').on('keyup input', function() {
            clearTimeout(rxTimer);
            rxTimer = setTimeout(loadResepList, 250);
        });

        $(document).on('click', '.btn-rx-detail', function() {
            const id = $(this).data('id');
            const med = rxMedCache[id];
            if (!med) return;

            $('#rx_modal_item_id').val(med.item_id);
            $('#rx_modal_code_system').val(med.code_system || 'http://sys-ids.kemkes.go.id/kfa');
            $('#rx_modal_code_value').val(med.code_value || '');
            $('#rx_modal_code_display').val(med.code_display || '');
            $('#rx_modal_jumlah').val(med.jumlah || 1);
            $('#rx_modal_satuan').val(med.satuan || 'TAB');
            $('#rx_modal_aturan_pakai').val(med.aturan_pakai || '');

            $('#rx_modal_req_payload').text(prettyJson(med.req_payload_json));
            $('#rx_modal_disp_payload').text(prettyJson(med.disp_payload_json));
            $('#rx_modal_med_payload').text(prettyJson(med.med_payload_json));
            $('#rx_modal_stmt_payload').text(prettyJson(med.stmt_payload_json));

            if (rxModalInstance) rxModalInstance.show();
        });

        $('#form-rx-save').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: rxUrls.save,
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (rxModalInstance) rxModalInstance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadResepList();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan data.';
                    Swal.fire("Gagal", msg, "error");
                }
            });
        });

        $(document).on('click', '.btn-rx-send', function() {
            const id = $(this).data('id');
            const mode = $(this).data('mode') || 'all';
            const med = rxMedCache[id];
            if (!med) return;

            const labelMap = {
                request: 'MedicationRequest',
                dispense: 'MedicationDispense',
                statement: 'MedicationStatement',
                all: 'Semua Resource Obat'
            };
            const labelMode = labelMap[mode] || mode.toUpperCase();

            Swal.fire({
                title: `Kirim ${labelMode}?`,
                text: `Obat "${med.nama_obat}" (${med.no_registrasi}) akan dikirim ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#4f46e5",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runMedBatch([{ med: med, mode: mode }], `Mengirim ${labelMode}...`);
                }
            });
        });

        $(document).on('click', '.btn-rx-send-group', function() {
            const reg = $(this).data('reg');
            const group = rxGroupCache[reg];
            if (!group || !group.medications || !group.medications.length) return;

            const tasks = group.medications.map((med) => ({ med: med, mode: 'all' }));

            Swal.fire({
                title: "Kirim Semua Obat Registrasi?",
                text: `Akan memproses seluruh resource obat untuk ${group.medications.length} item pada registrasi ${group.no_registrasi}.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim Semua",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runMedBatch(tasks, `Mengirim ${group.no_registrasi}...`);
                }
            });
        });

        $('#btn-rx-send-all').on('click', function() {
            const tasks = [];
            Object.values(rxGroupCache).forEach((grp) => {
                (grp.medications || []).forEach((med) => {
                    tasks.push({ med: med, mode: 'all' });
                });
            });

            if (tasks.length === 0) {
                Swal.fire("Info", "Tidak ada obat pada daftar saat ini.", "info");
                return;
            }

            Swal.fire({
                title: "Kirim Semua Resource Obat?",
                text: `Akan memproses ${tasks.length} item obat yang tampil ke SATUSEHAT.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Kirim Semua",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    runMedBatch(tasks, "Mengirim Semua Obat...");
                }
            });
        });
    });
})();
</script>
@endsection
