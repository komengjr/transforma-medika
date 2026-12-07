@extends('layouts.layouts')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Include DataTables CSS & Font/Icon -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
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
</style>

<!-- 1. BANNER HEADER EMAIL TICKET -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-envelope-open-text position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-paper-plane fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-ticket-alt me-1"></i> TICKET DISPATCH CENTER
                                </span>
                                <span style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">Pengiriman Email &amp; Koordinasi WhatsApp</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Pengiriman Email Tiket Peserta
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Filter bertingkat Event &rarr; Sub Event &rarr; Kelas untuk mengirim tiket peserta secara satuan maupun massal.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="ent-badge" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff;">
                            <i class="fas fa-calendar-alt me-1"></i> {{ count($events) }} Event Tersedia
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
                <h6 class="mb-0 fw-bold">Filter Data Peserta</h6>
                <small class="text-muted" style="font-size: 0.72rem;">Pilih event utama dan sub event untuk memuat daftar penerima tiket</small>
            </div>
        </div>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold small text-uppercase mb-1" style="font-size: 0.7rem;">1. Pilih Event Utama</label>
                <select id="selectEvent" class="form-select ent-filter-select">
                    <option value="">-- Pilih Event --</option>
                    @foreach($events as $event)
                    <option value="{{ $event->id_event_data }}">{{ $event->event_data_tittle }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4" id="wrapperSubEvent" style="display: none;">
                <label class="form-label fw-bold small text-uppercase mb-1" style="font-size: 0.7rem;">2. Pilih Sub Event</label>
                <select id="selectSubEvent" class="form-select ent-filter-select">
                    <option value="">-- Pilih Sub Event --</option>
                </select>
            </div>

            <div class="col-md-4" id="wrapperClass" style="display: none;">
                <label class="form-label fw-bold small text-uppercase mb-1" style="font-size: 0.7rem;">3. Pilih Kelas (Opsional)</label>
                <select id="selectClass" class="form-select ent-filter-select">
                    <option value="">-- Semua Kelas --</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- 3. TABLE CARD -->
<div class="ent-card mb-4" id="wrapperTablePeserta" style="display: none;">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <i class="fas fa-users text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Peserta</h6>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 font-mono-code" id="badgeTotalPeserta">0 Peserta</span>
        </div>

        <!-- Filter Status Email & Tombol Kirim Massal -->
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter Status Email">
                <input type="radio" class="btn-check" name="filterStatusEmail" id="filterAll" value="all" checked autocomplete="off">
                <label class="btn btn-outline-primary px-3 fw-semibold" for="filterAll">Semua Peserta</label>

                <input type="radio" class="btn-check" name="filterStatusEmail" id="filterUnsent" value="unsent" autocomplete="off">
                <label class="btn btn-outline-warning px-3 fw-semibold" for="filterUnsent">Belum Terkirim</label>
            </div>

            <button class="btn btn-sm btn-success ent-btn px-3" id="btnKirimSemua" onclick="sendEmailBulk()">
                <i class="fas fa-paper-plane me-1"></i> Kirim Semua Email
            </button>
        </div>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="ent-table-wrap">
            <table id="tablePeserta" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>QR Token</th>
                        <th>Nama Peserta</th>
                        <th>Kelas</th>
                        <th>Email</th>
                        <th class="text-center">Status Email</th>
                        <th class="text-center">Status Bayar</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbodyPeserta"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            let eventId = $(this).val();
            resetTableAndData();
            $('#selectSubEvent').html('<option value="">-- Pilih Sub Event --</option>');
            $('#selectClass').html('<option value="">-- Semua Kelas --</option>');
            $('#wrapperSubEvent').hide();
            $('#wrapperClass').hide();
            $('#wrapperTablePeserta').hide();

            if (eventId) {
                $.ajax({
                    url: `/event-email/get-sub-events/${eventId}`,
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
            $('#wrapperClass').hide();

            if (subCode) {
                $.ajax({
                    url: `/event-email/get-classes/${subCode}`,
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

                loadParticipants(subCode, null);
            } else {
                $('#wrapperTablePeserta').hide();
            }
        });

        $('#selectClass').on('change', function() {
            let subCode = $('#selectSubEvent').val();
            let classId = $(this).val();
            if (subCode) {
                loadParticipants(subCode, classId);
            }
        });

        $('input[name="filterStatusEmail"]').on('change', function() {
            renderTableData();
        });
    });

    function resetTableAndData() {
        if (dataTableInstance !== null) {
            dataTableInstance.destroy();
            dataTableInstance = null;
        }
        $('#tbodyPeserta').empty();
        rawParticipantsData = [];
    }

    function loadParticipants(subCode, classId) {
        resetTableAndData();

        $('#wrapperTablePeserta').show();
        $('#tbodyPeserta').html('<tr><td colspan="8" class="text-center py-4"><div class="spinner-border text-primary"></div><div class="mt-2 text-muted small">Memuat data peserta...</div></td></tr>');

        $.ajax({
            url: '{{ route("event.email.get_participants") }}',
            type: 'GET',
            data: {
                sub_code: subCode,
                class_id: classId
            },
            success: function(data) {
                rawParticipantsData = data || [];
                $('#filterAll').prop('checked', true);
                renderTableData();
            },
            error: function() {
                resetTableAndData();
                $('#tbodyPeserta').html('<tr><td colspan="8" class="text-center py-4 text-danger small">Gagal mengambil data peserta.</td></tr>');
            }
        });
    }

    function renderTableData() {
        if (dataTableInstance !== null) {
            dataTableInstance.destroy();
            dataTableInstance = null;
        }

        let filterType = $('input[name="filterStatusEmail"]:checked').val();
        let displayData = rawParticipantsData;

        if (filterType === 'unsent') {
            displayData = rawParticipantsData.filter(item => !item.email_sent_at);
        }

        $('#badgeTotalPeserta').text(displayData.length + ' Peserta');

        let tbodyHtml = '';

        if (displayData.length > 0) {
            $.each(displayData, function(i, item) {
                let paymentBadge = item.payment_status === 'paid' ?
                    '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;">Paid</span>' :
                    '<span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;">' + (item.payment_status || 'Pending') + '</span>';

                let emailStatusBadge = item.email_sent_at ?
                    `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;" title="${item.email_sent_at}"><i class="fas fa-check-circle me-1"></i> Terkirim</span>` :
                    `<span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;"><i class="fas fa-clock me-1"></i> Belum</span>`;

                let phoneFormatted = item.phone_number ? item.phone_number.replace(/^0/, '62').replace(/[^0-9]/g, '') : '';

                tbodyHtml += `
                <tr>
                    <td class="text-center font-mono-code fw-bold">${i + 1}</td>
                    <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code px-2 py-1" style="font-size: 0.68rem;">${item.qr_code_token || '-'}</span></td>
                    <td>
                        <div class="fw-bold">${item.full_name || '-'}</div>
                        <small class="text-muted" style="font-size: 0.72rem;">${item.institution || '-'}</small>
                    </td>
                    <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.68rem;">${item.event_data_sub_class_name || '-'}</span></td>
                    <td>${item.email || '-'}</td>
                    <td class="text-center">${emailStatusBadge}</td>
                    <td class="text-center">${paymentBadge}</td>
                    <td class="text-center">
                        <button class="btn btn-sm ent-btn ent-btn-primary py-1 px-2 me-1" onclick="sendEmailSingle('${item.id_registration}', '${item.full_name}')">
                            <i class="fas fa-paper-plane me-1"></i> Email
                        </button>
                        ${phoneFormatted ? `
                        <a href="https://wa.me/${phoneFormatted}" target="_blank" class="btn btn-sm btn-success ent-btn py-1 px-2">
                            <i class="fab fa-whatsapp"></i>
                        </a>` : ''}
                    </td>
                </tr>
            `;
            });

            $('#tbodyPeserta').html(tbodyHtml);

            dataTableInstance = $('#tablePeserta').DataTable({
                responsive: false,
                autoWidth: false,
                language: {
                    search: "Cari Peserta:",
                    lengthMenu: "_MENU_",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ Peserta",
                    zeroRecords: "Tidak ada data peserta"
                }
            });
        } else {
            let msg = filterType === 'unsent' ? 'Semua peserta sudah menerima email.' : 'Tidak ada data peserta.';
            $('#tbodyPeserta').html(`<tr><td colspan="8" class="text-center py-4 text-muted small">${msg}</td></tr>`);
        }
    }

    function sendEmailSingle(idRegistration, name) {
        Swal.fire({
            title: 'Kirim Email Tiket?',
            text: 'Sistem akan mengirimkan tiket ke ' + name,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            confirmButtonText: 'Ya, Kirim',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Mengirim Email...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: `/event-email/send-single/${idRegistration}`,
                    type: 'POST',
                    success: function(res) {
                        Swal.fire('Berhasil!', res.message, 'success');
                        loadParticipants($('#selectSubEvent').val(), $('#selectClass').val());
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal mengirim email.', 'error');
                    }
                });
            }
        });
    }

    function sendEmailBulk() {
        let filterType = $('input[name="filterStatusEmail"]:checked').val();
        let targetList = rawParticipantsData;

        if (filterType === 'unsent') {
            targetList = rawParticipantsData.filter(item => !item.email_sent_at);
        } else {
            targetList = rawParticipantsData.filter(item => !item.email_sent_at);
        }

        if (targetList.length === 0) {
            Swal.fire('Info', 'Semua peserta pada daftar ini sudah menerima email tiket.', 'info');
            return;
        }

        let targetIds = targetList.map(p => p.id_registration);

        Swal.fire({
            title: 'Kirim Email Massal?',
            text: `Sistem akan mengirim email ke ${targetIds.length} peserta yang belum terkirim. Lanjutkan?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            confirmButtonText: 'Ya, Kirim Semua',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Proses Pengiriman...',
                    text: 'Mohon tunggu',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '{{ route("event.email.send_bulk") }}',
                    type: 'POST',
                    data: {
                        target_ids: targetIds
                    },
                    success: function(res) {
                        Swal.fire('Selesai!', res.message, 'success');
                        loadParticipants($('#selectSubEvent').val(), $('#selectClass').val());
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal mengirim email massal.', 'error');
                    }
                });
            }
        });
    }
</script>
@endsection
