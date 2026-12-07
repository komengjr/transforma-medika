@extends('layouts.layouts')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Include DataTables + Buttons CSS & SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface: #0f172a;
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
        overflow: visible !important;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
        border-top-left-radius: 16px !important;
        border-top-right-radius: 16px !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
        border-bottom-left-radius: 16px !important;
        border-bottom-right-radius: 16px !important;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        color: #ffffff;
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

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.78rem;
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
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
    }

    .ent-filter-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color) !important;
        font-weight: 600;
        font-size: 0.82rem;
    }

    .ent-filter-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15) !important;
    }

    .ent-table-wrap {
        width: 100%;
        overflow: visible !important;
    }

    .table-custom {
        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 10px 8px;
        letter-spacing: 0.03em;
        white-space: normal;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
    }

    .table-custom tbody tr {
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 9px 8px;
        vertical-align: middle;
        font-size: 0.78rem;
        white-space: normal;
        word-break: break-word;
    }

    .table-custom td:last-child {
        white-space: nowrap;
        word-break: normal;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
    }

    #tablePeserta_wrapper > .row:first-child,
    #tablePeserta_wrapper .dt-layout-row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
    }

    #tablePeserta_wrapper > .row:last-child,
    #tablePeserta_wrapper .dt-layout-row:last-child {
        padding: 12px 18px 16px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>

<!-- 1. BANNER HEADER E-CERTIFICATE -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-award position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-certificate fa-lg text-warning"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(251, 191, 36, 0.2); border: 1px solid rgba(251, 191, 36, 0.45); color: #fde68a;">
                                    <i class="fas fa-award me-1"></i> E-CERTIFICATE GENERATOR
                                </span>
                                <span style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">Cetak &amp; Kirim Sertifikat Peserta</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                E-Sertifikat Peserta Event
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Filter bertingkat Event &rarr; Sub Event &rarr; Kelas &rarr; Sesi untuk cetak &amp; kirim sertifikat peserta.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="ent-badge" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff;">
                            <i class="fas fa-calendar-check me-1"></i> {{ count($events) }} Event Tersedia
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. FILTER CARD -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-filter text-primary"></i>
            <div>
                <h6 class="mb-0 fw-bold">Filter Data Peserta Sertifikat</h6>
                <small class="text-muted" style="font-size: 0.72rem;">Pilih event utama dan sub event untuk menampilkan daftar penerima sertifikat</small>
            </div>
        </div>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <div class="row g-3">
            <!-- 1. Event Utama -->
            <div class="col-md-6 col-xl-3">
                <label class="form-label fw-bold small text-uppercase mb-1" style="font-size: 0.7rem;">1. Event Utama</label>
                <select id="selectEvent" class="form-select ent-filter-select">
                    <option value="">-- Pilih Event --</option>
                    @foreach($events as $event)
                    <option value="{{ $event->event_data_code }}">{{ $event->event_data_tittle }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 2. Sub Event -->
            <div class="col-md-6 col-xl-3" id="wrapperSubEvent" style="display: none;">
                <label class="form-label fw-bold small text-uppercase mb-1" style="font-size: 0.7rem;">2. Sub Event</label>
                <select id="selectSubEvent" class="form-select ent-filter-select">
                    <option value="">-- Pilih Sub Event --</option>
                </select>
            </div>

            <!-- 3. Kelas (Opsional) -->
            <div class="col-md-6 col-xl-3" id="wrapperClass" style="display: none;">
                <label class="form-label fw-bold small text-uppercase mb-1" style="font-size: 0.7rem;">3. Kelas (Opsional)</label>
                <select id="selectClass" class="form-select ent-filter-select">
                    <option value="">-- Semua Kelas --</option>
                </select>
            </div>

            <!-- 4. Session Check (Opsional) -->
            <div class="col-md-6 col-xl-3" id="wrapperSession" style="display: none;">
                <label class="form-label fw-bold small text-uppercase mb-1" style="font-size: 0.7rem;">4. Sesi Check-In (Opsional)</label>
                <select id="selectSession" class="form-select ent-filter-select">
                    <option value="">-- Semua Sesi --</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- 3. TABLE CONTAINER -->
<div class="ent-card mb-4" id="wrapperTablePeserta" style="display: none;">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <i class="fas fa-file-certificate text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Penerima Sertifikat</h6>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 font-mono-code" id="badgeTotalPeserta">0 Peserta</span>
        </div>

        <!-- Filter Status Kehadiran & Tombol Cetak/Export -->
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="btn-group btn-group-sm" role="group">
                <input type="radio" class="btn-check" name="filterStatusPresence" id="filterAll" value="all" checked autocomplete="off">
                <label class="btn btn-outline-primary px-3 fw-semibold" for="filterAll">Semua</label>

                <input type="radio" class="btn-check" name="filterStatusPresence" id="filterPresent" value="present" autocomplete="off">
                <label class="btn btn-outline-success px-3 fw-semibold" for="filterPresent">Hadir (Eligible)</label>
            </div>

            <!-- Tombol Print Massal -->
            <button id="btnBulkPrint" class="btn btn-sm ent-btn ent-btn-primary px-3">
                <i class="fas fa-print me-1"></i> Cetak Semua PDF
            </button>

            <!-- Container Tombol Export DataTables -->
            <div id="exportButtonsContainer" class="d-inline-flex align-items-center gap-1"></div>
        </div>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="ent-table-wrap">
            <table id="tablePeserta" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode Reg</th>
                        <th>Nama Peserta</th>
                        <th>Instansi</th>
                        <th>Kelas</th>
                        <th class="text-center">Status Kehadiran</th>
                        <th class="text-center">Check-In Sesi</th>
                        <th class="text-center" style="width: 170px;">Aksi Sertifikat</th>
                    </tr>
                </thead>
                <tbody id="tbodyPeserta"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL PREVIEW CERTIFICATE -->
<div class="modal fade" id="modalPreviewCert" tabindex="-1" aria-labelledby="modalPreviewCertLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white" id="modalPreviewCertLabel">
                    <i class="fas fa-certificate me-2 text-warning"></i> Preview E-Sertifikat Peserta
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 ent-body-surface" style="height: 75vh;">
                <iframe id="iframeCertPreview" src="" class="w-100 h-100 border-0"></iframe>
            </div>
            <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                <button type="button" class="btn btn-outline-secondary btn-sm ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
                <a id="btnDirectDownloadCert" href="#" target="_blank" class="btn btn-sm btn-warning ent-btn px-3">
                    <i class="fas fa-external-link-alt me-1"></i> Buka / Download PDF
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts Library -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables Export Plugins -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
    let dataTableInstance = null;
    let rawParticipantsData = [];

    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#selectEvent').on('change', function() {
            let eventCode = $(this).val();
            resetTableAndData();
            $('#selectSubEvent').html('<option value="">-- Pilih Sub Event --</option>');
            $('#selectClass').html('<option value="">-- Semua Kelas --</option>');
            $('#selectSession').html('<option value="">-- Semua Sesi --</option>');

            $('#wrapperSubEvent').hide();
            $('#wrapperClass').hide();
            $('#wrapperSession').hide();
            $('#wrapperTablePeserta').hide();

            if (eventCode) {
                $.ajax({
                    url: `/admin/reports/attendance/get-sub-events/${eventCode}`,
                    type: 'GET',
                    success: function(data) {
                        if (data && data.length > 0) {
                            $.each(data, function(key, sub) {
                                $('#selectSubEvent').append(`<option value="${sub.event_data_sub_code}">${sub.event_data_sub_name}</option>`);
                            });
                            $('#wrapperSubEvent').fadeIn();
                        }
                    }
                });
            }
        });

        $('#selectSubEvent').on('change', function() {
            let subCode = $(this).val();
            resetTableAndData();
            $('#selectClass').html('<option value="">-- Semua Kelas --</option>');
            $('#selectSession').html('<option value="">-- Semua Sesi --</option>');

            $('#wrapperClass').hide();
            $('#wrapperSession').hide();

            if (subCode) {
                $.ajax({
                    url: `/admin/reports/attendance/get-classes/${subCode}`,
                    type: 'GET',
                    success: function(data) {
                        if (data && data.length > 0) {
                            $.each(data, function(key, cls) {
                                $('#selectClass').append(`<option value="${cls.id_event_data_sub_class}">${cls.event_data_sub_class_name}</option>`);
                            });
                            $('#wrapperClass').fadeIn();
                        }
                    }
                });

                $.ajax({
                    url: `/admin/reports/attendance/get-sessions/${subCode}`,
                    type: 'GET',
                    success: function(data) {
                        if (data && data.length > 0) {
                            $.each(data, function(key, sess) {
                                $('#selectSession').append(`<option value="${sess.event_data_sub_session_code}">${sess.event_data_sub_session_name}</option>`);
                            });
                            $('#wrapperSession').fadeIn();
                        }
                    }
                });

                loadParticipants(subCode, null, null);
            } else {
                $('#wrapperTablePeserta').hide();
            }
        });

        $('#selectClass').on('change', function() {
            let subCode = $('#selectSubEvent').val();
            let classId = $(this).val();
            let sessionCode = $('#selectSession').val();

            if (subCode) {
                loadParticipants(subCode, classId, sessionCode);
            }
        });

        $('#selectSession').on('change', function() {
            let subCode = $('#selectSubEvent').val();
            let classId = $('#selectClass').val();
            let sessionCode = $(this).val();

            if (subCode) {
                loadParticipants(subCode, classId, sessionCode);
            }
        });

        $('input[name="filterStatusPresence"]').on('change', function() {
            renderTableData();
        });

        $('#btnBulkPrint').on('click', function() {
            let subCode = $('#selectSubEvent').val();
            let classId = $('#selectClass').val() || 'ALL';
            let sessionCode = $('#selectSession').val() || 'ALL';

            if (!subCode) {
                Swal.fire('Perhatian', 'Pilih Sub Event terlebih dahulu.', 'warning');
                return;
            }

            let bulkUrl = `/admin/events/certificates/bulk-print?sub_code=${subCode}&class_id=${classId}&session_code=${sessionCode}`;
            window.open(bulkUrl, '_blank');
        });
    });

    function resetTableAndData() {
        if (dataTableInstance !== null) {
            dataTableInstance.destroy();
            dataTableInstance = null;
        }
        $('#tbodyPeserta').empty();
        $('#exportButtonsContainer').empty();
        rawParticipantsData = [];
    }

    function loadParticipants(subCode, classId, sessionCode) {
        resetTableAndData();

        $('#wrapperTablePeserta').show();
        $('#tbodyPeserta').html('<tr><td colspan="8" class="text-center py-4"><div class="spinner-border text-primary"></div><div class="mt-2 text-muted small">Memuat data penerima sertifikat...</div></td></tr>');

        $.ajax({
            url: '{{ route("admin.reports.attendance.get_participants") }}',
            type: 'GET',
            data: {
                sub_code: subCode,
                class_id: classId,
                session_code: sessionCode
            },
            success: function(data) {
                rawParticipantsData = data || [];
                $('#filterAll').prop('checked', true);
                renderTableData();
            },
            error: function() {
                resetTableAndData();
                $('#tbodyPeserta').html('<tr><td colspan="8" class="text-center py-4 text-danger small">Gagal mengambil data peserta sertifikat.</td></tr>');
            }
        });
    }

    function renderTableData() {
        if (dataTableInstance !== null) {
            dataTableInstance.destroy();
            dataTableInstance = null;
        }
        $('#exportButtonsContainer').empty();

        let filterType = $('input[name="filterStatusPresence"]:checked').val();
        let displayData = rawParticipantsData;

        if (filterType === 'present') {
            displayData = rawParticipantsData.filter(item => item.attendance_status === 'present');
        }

        $('#badgeTotalPeserta').text(displayData.length + ' Peserta');

        let tbodyHtml = '';

        if (displayData.length > 0) {
            $.each(displayData, function(i, item) {
                let isPresent = item.attendance_status === 'present';

                let attendanceTime = item.attended_at ? `<div class="text-muted font-mono-code mt-1" style="font-size: 0.68rem;"><i class="far fa-clock me-1"></i>${item.attended_at}</div>` : '';
                let statusBadge = isPresent ?
                    `<div><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;"><i class="fas fa-check-circle me-1"></i>Hadir</span>${attendanceTime}</div>` :
                    `<div><span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;"><i class="fas fa-clock me-1"></i>Belum Hadir</span></div>`;

                let sessionTime = item.session_check_in_at ? `<div class="text-muted font-mono-code mt-1" style="font-size: 0.68rem;"><i class="far fa-clock me-1"></i>${item.session_check_in_at}</div>` : '';
                let sessionCheckBadge = item.session_check_in_at ?
                    `<div><span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;">Executed</span>${sessionTime}</div>` :
                    `<div><span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.68rem;">Belum Sesi</span></div>`;

                let actionBtn = isPresent ?
                    `<div class="d-flex align-items-center justify-content-center gap-1">
                        <button onclick="openModalCertificate('${item.registration_code}')" class="btn btn-xs btn-warning ent-btn fw-bold px-2 py-1" title="Cetak PDF Sertifikat">
                            <i class="fas fa-certificate me-1"></i> Cetak
                        </button>
                        <button onclick="confirmSendEmail('${item.registration_code}', '${item.full_name}')" class="btn btn-xs btn-info text-white ent-btn fw-bold px-2 py-1" title="Kirim Sertifikat via Email">
                            <i class="fas fa-paper-plane me-1"></i> Kirim Email
                        </button>
                    </div>` :
                    `<button class="btn btn-xs btn-outline-secondary opacity-75 rounded-3 px-2.5 py-1" style="font-size: 0.72rem;" disabled title="Peserta harus hadir untuk cetak/kirim sertifikat">
                        <i class="fas fa-lock me-1"></i> Terkunci
                    </button>`;

                tbodyHtml += `
                <tr>
                    <td class="text-center font-mono-code fw-bold">${i + 1}</td>
                    <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code px-2 py-1" style="font-size: 0.68rem;">${item.registration_code || '-'}</span></td>
                    <td>
                        <div class="fw-bold">${item.full_name || '-'}</div>
                        <small class="text-muted font-mono-code" style="font-size: 0.7rem;">${item.participant_code || '-'}</small>
                    </td>
                    <td>${item.institution || '-'}</td>
                    <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.68rem;">${item.event_data_sub_class_name || '-'}</span></td>
                    <td class="text-center">${statusBadge}</td>
                    <td class="text-center">${sessionCheckBadge}</td>
                    <td class="text-center">${actionBtn}</td>
                </tr>
                `;
            });

            $('#tbodyPeserta').html(tbodyHtml);

            dataTableInstance = $('#tablePeserta').DataTable({
                responsive: false,
                autoWidth: false,
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="fas fa-file-excel me-1"></i> Export Excel',
                        className: 'btn btn-sm btn-success ent-btn shadow-sm',
                        title: 'Daftar Penerima Sertifikat Event'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fas fa-file-pdf me-1"></i> Export PDF List',
                        className: 'btn btn-sm btn-danger ent-btn shadow-sm ms-1',
                        title: 'Daftar Penerima Sertifikat Event',
                        orientation: 'portrait',
                        pageSize: 'A4'
                    }
                ],
                language: {
                    search: "Cari Peserta:",
                    lengthMenu: "_MENU_",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ Peserta",
                    zeroRecords: "Tidak ada data peserta untuk sertifikat"
                }
            });

            dataTableInstance.buttons().container().appendTo('#exportButtonsContainer');
        } else {
            $('#tbodyPeserta').html(`<tr><td colspan="8" class="text-center py-4 text-muted small">Tidak ada data peserta ditemukan.</td></tr>`);
        }
    }

    function openModalCertificate(regCode) {
        let certUrl = `/admin/events/certificates/print/${regCode}`;
        $('#iframeCertPreview').attr('src', certUrl);
        $('#btnDirectDownloadCert').attr('href', certUrl);
        $('#modalPreviewCert').modal('show');
    }

    function confirmSendEmail(regCode, name) {
        Swal.fire({
            title: 'Kirim E-Sertifikat?',
            text: `Apakah Anda yakin ingin mengirim sertifikat ke email milik ${name}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> Ya, Kirim Email',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Mengirim Email...',
                    text: 'Mohon tunggu sebentar, sertifikat sedang dikirim.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: `/admin/events/certificates/send-email/${regCode}`,
                    type: 'POST',
                    success: function(response) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message || 'Sertifikat telah berhasil dikirim ke email peserta.',
                            icon: 'success',
                            confirmButtonColor: '#4f46e5'
                        });
                    },
                    error: function(xhr) {
                        let errMsg = xhr.responseJSON?.message || 'Gagal mengirim email sertifikat.';
                        Swal.fire({
                            title: 'Gagal!',
                            text: errMsg,
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                });
            }
        });
    }
</script>
@endsection
