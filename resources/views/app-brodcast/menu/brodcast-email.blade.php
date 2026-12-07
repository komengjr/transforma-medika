@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    /* =========================================
       MODERN ENTERPRISE UI STYLES
       (ADAPTIVE LIGHT & DARK MODE BOOTSTRAP 5)
       ========================================= */
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    /* Adaptive Enterprise Card */
    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-table-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
    }

    /* Hero Banner */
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

    /* Modern Buttons */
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

    /* Adaptive Floating Inputs */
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

    textarea.ent-textarea {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding-top: 22px !important;
        padding-bottom: 8px !important;
        padding-left: 11px !important;
        font-size: 0.82rem !important;
        transition: all 0.2s ease;
    }

    .ent-input:focus,
    .form-control:focus,
    .form-select:focus,
    textarea.ent-textarea:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    /* Select2 Adaptive & Solid Dropdown Styling */
    .select2-container--bootstrap-5 {
        width: 100% !important;
    }

    .select2-container--bootstrap-5 .select2-selection {
        min-height: 44px !important;
        padding: 6px 10px !important;
        border-radius: 10px !important;
        background-color: var(--ent-surface) !important;
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--ent-text) !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        background-color: var(--ent-surface) !important;
        color: var(--ent-text) !important;
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        box-shadow: 0 14px 28px -6px rgba(15, 23, 42, 0.22) !important;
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

    /* Soft Badges */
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

    .ent-all-box {
        border: 1px dashed rgba(99, 102, 241, 0.45);
        background: rgba(79, 70, 229, 0.06);
        border-radius: 12px;
    }

    .ent-email-preview {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        background: rgba(79, 70, 229, 0.03);
        padding: 12px 14px;
        font-size: 0.8rem;
    }

    /* Table With Colored Grid Borders */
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
        padding: 12px 10px;
        letter-spacing: 0.04em;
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
        padding: 10px 10px;
        vertical-align: middle;
        font-size: 0.82rem;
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
                            <i class="fas fa-envelope-open-text fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-bullhorn me-1"></i> EMAIL BROADCAST
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Antrean &amp; Riwayat Pengiriman Email</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">Broadcast Message Email</h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kirim pesan broadcast email ke kontak terpilih atau seluruh kontak aktif secara real-time.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="font-mono-code small fw-semibold" id="summary-target-badge">
                                <i class="fas fa-users me-1 text-info"></i> Target: Belum dipilih
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Konten Utama: Form Kirim & Riwayat -->
<div class="row g-3">
    <!-- Kolom Kiri: Form Send Broadcast Email -->
    <div class="col-lg-5">
        <div class="ent-card mb-3">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-paper-plane text-primary"></i>
                    <h6 class="mb-0 fw-bold">Form Kirim Broadcast Email</h6>
                </div>
                <span class="ent-badge" style="background: rgba(79, 70, 229, 0.14); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.35);">
                    MAIL QUEUE
                </span>
            </div>

            <div class="card-body p-3 p-md-4 ent-table-surface">
                <form id="form-broadcast-email" enctype="multipart/form-data">
                    @csrf

                    <!-- Checkbox Pilih Semua Kontak -->
                    <div class="mb-3 p-3 ent-all-box">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="select_all" value="1" id="switch-select-all">
                            <label class="form-check-label fw-bold" for="switch-select-all" style="font-size: 0.84rem;">
                                Kirim ke Semua Kontak (2000++ Kontak)
                            </label>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">
                            Aktifkan untuk mengirim pesan sekaligus ke seluruh daftar kontak yang aktif.
                        </small>
                    </div>

                    <!-- Dropdown Select2 Async Search -->
                    <div class="mb-3" id="wrapper-select-contact">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="contact_ids" class="form-label fw-bold small mb-0">Atau Cari &amp; Pilih Kontak Spesifik</label>
                            <span class="font-mono-code text-primary fw-bold" style="font-size: 0.72rem;" id="counter-selected-contact">0 dipilih</span>
                        </div>
                        <select name="contact_ids[]" id="contact_ids" class="form-select select2-ajax" multiple="multiple"></select>
                    </div>

                    <!-- Subject Email -->
                    <div class="mb-3">
                        <div class="form-floating-custom">
                            <label for="input-subject">Subjek Email</label>
                            <input type="text" id="input-subject" name="subject" class="form-control ent-input"
                                placeholder="Masukkan subjek email..." required>
                        </div>
                    </div>

                    <!-- Pesan Email -->
                    <div class="mb-3">
                        <div class="form-floating-custom">
                            <label for="input-message">Pesan Email</label>
                            <textarea id="input-message" name="message" class="form-control ent-textarea" rows="4"
                                placeholder="Tuliskan pesan email di sini..." required></textarea>
                        </div>
                        <div class="text-end mt-1">
                            <span class="font-mono-code text-muted" style="font-size: 0.7rem;" id="counter-char-message">0 karakter</span>
                        </div>
                    </div>

                    <!-- Input Attach File -->
                    <div class="mb-3">
                        <label for="attachment" class="form-label fw-bold small mb-1">
                            <i class="fas fa-paperclip me-1 text-primary"></i> Lampirkan File (Opsional)
                        </label>
                        <input type="file" name="attachment" class="form-control" id="attachment">
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-muted" style="font-size: 0.71rem;">Format: PDF, DOCX, XLSX, JPG, PNG, ZIP (Max: 10MB)</small>
                            <small class="text-primary fw-bold font-mono-code" style="font-size: 0.71rem;" id="label-attachment-name"></small>
                        </div>
                    </div>

                    <!-- Pratinjau Singkat Email -->
                    <div class="mb-3">
                        <div class="small fw-bold text-muted mb-1">
                            <i class="fas fa-eye me-1 text-primary"></i> Pratinjau Email
                        </div>
                        <div class="ent-email-preview">
                            <div class="fw-bold text-primary mb-1" id="preview-subject-text">Subjek: (Belum diisi)</div>
                            <div class="text-muted" style="white-space: pre-line;" id="preview-message-text">Isi pesan email akan tampil di sini...</div>
                            <div class="mt-2 pt-2 border-top text-muted d-none" style="font-size: 0.72rem;" id="preview-attachment-row">
                                <i class="fas fa-paperclip me-1"></i> Lampiran: <span class="font-mono-code fw-bold" id="preview-attachment-text"></span>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="btn-submit-broadcast" class="btn ent-btn ent-btn-primary w-100 fw-bold py-2.5">
                        <i class="fas fa-paper-plane me-1"></i> Kirim Broadcast
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Table History Pengiriman Email -->
    <div class="col-lg-7">
        <div class="ent-card mb-3">
            <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-history text-primary"></i>
                    <h6 class="mb-0 fw-bold">Riwayat Broadcast Email</h6>
                </div>
                <button type="button" class="btn ent-btn ent-btn-primary px-3 py-1.5" id="btn-refresh-history">
                    <i class="fas fa-sync-alt me-1"></i> Refresh Data
                </button>
            </div>

            <div class="card-body p-0 ent-table-surface">
                <div class="table-responsive pb-3">
                    <table class="table table-custom align-middle mb-0 w-100" id="table-email-history">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 40px;">#</th>
                                <th>Penerima</th>
                                <th>Subjek &amp; Lampiran</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        let historyTable = $('#table-email-history').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('menu_brodcast_email.history_ajax') }}",
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari riwayat email...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            },
            columns: [
                { data: 'no', className: 'text-center font-mono-code', orderable: false, searchable: false },
                { data: 'recipient' },
                { data: 'subject' },
                { data: 'status' },
                { data: 'created_at', className: 'font-mono-code small' }
            ]
        });

        $('#btn-refresh-history').on('click', function() {
            historyTable.ajax.reload(null, false);
        });

        $('.select2-ajax').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: "Cari nama / email...",
            allowClear: true,
            ajax: {
                url: "{{ route('menu_brodcast_email.contacts_ajax') }}",
                dataType: 'json',
                delay: 300,
                data: function(params) {
                    return { term: params.term };
                },
                processResults: function(data) {
                    return { results: data.results };
                },
                cache: true
            }
        });

        function updateTargetSummary() {
            const isAll = $('#switch-select-all').is(':checked');
            const selected = $('#contact_ids').val() || [];

            if (isAll) {
                $('#counter-selected-contact').text('Semua kontak');
                $('#summary-target-badge').html('<i class="fas fa-users me-1 text-info"></i> Target: Semua Kontak (2000++)');
            } else {
                $('#counter-selected-contact').text(`${selected.length} dipilih`);
                $('#summary-target-badge').html(`<i class="fas fa-user-check me-1 text-info"></i> Target: ${selected.length} Kontak`);
            }
        }

        function updateLivePreview() {
            const subj = ($('#input-subject').val() || '').trim();
            const msg = $('#input-message').val() || '';
            const fileName = $('#attachment')[0]?.files?.[0]?.name || '';

            $('#counter-char-message').text(`${msg.length} karakter`);
            $('#preview-subject-text').text(subj !== '' ? `Subjek: ${subj}` : 'Subjek: (Belum diisi)');
            $('#preview-message-text').text(msg.trim() !== '' ? msg : 'Isi pesan email akan tampil di sini...');

            if (fileName) {
                $('#label-attachment-name').text(fileName);
                $('#preview-attachment-text').text(fileName);
                $('#preview-attachment-row').removeClass('d-none');
            } else {
                $('#label-attachment-name').text('');
                $('#preview-attachment-text').text('');
                $('#preview-attachment-row').addClass('d-none');
            }
        }

        $('#switch-select-all').on('change', function() {
            if ($(this).is(':checked')) {
                $('#wrapper-select-contact').addClass('d-none');
                $('#contact_ids').val(null).trigger('change');
            } else {
                $('#wrapper-select-contact').removeClass('d-none');
            }
            updateTargetSummary();
        });

        $('#contact_ids').on('change', updateTargetSummary);
        $('#input-subject, #input-message').on('input', updateLivePreview);
        $('#attachment').on('change', updateLivePreview);

        updateTargetSummary();
        updateLivePreview();

        $('#btn-submit-broadcast').on('click', function(e) {
            e.preventDefault();

            let formElement = $('#form-broadcast-email')[0];
            let isSelectAll = $('#switch-select-all').is(':checked');
            let selectedContacts = $('#contact_ids').val();

            if (!isSelectAll && (!selectedContacts || selectedContacts.length === 0)) {
                Swal.fire('Peringatan', 'Silahkan centang "Kirim ke Semua" atau pilih minimal satu kontak!', 'warning');
                return;
            }

            if (!$('input[name="subject"]').val().trim() || !$('textarea[name="message"]').val().trim()) {
                Swal.fire('Peringatan', 'Subjek dan Pesan email wajib diisi!', 'warning');
                return;
            }

            let formData = new FormData(formElement);
            formData.set('select_all', isSelectAll ? '1' : '0');

            let btn = $(this);
            btn.html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...').prop('disabled', true);

            $.ajax({
                url: "{{ route('menu_brodcast_email_send') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json"
            }).done(function(res) {
                if (res.status) {
                    let batchId = res.batch_id;
                    let totalCount = res.total || 0;

                    Swal.fire({
                        title: 'Mengirim Broadcast Email...',
                        html: `
                            <div class="mb-2 fw-semibold text-secondary" id="swal-progress-text">Menyiapkan antrean (0 / ${totalCount})...</div>
                            <div class="progress style-1 style-3" style="height: 20px;">
                                <div id="swal-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                     role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                            </div>
                        `,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false
                    });

                    let timer = setInterval(function() {
                        $.ajax({
                            url: "{{ url('brodcast/menu-brodcast/brodcast-email/progress') }}/" + batchId,
                            type: "GET",
                            dataType: "json"
                        }).done(function(p) {
                            let percentage = parseInt(p.percentage || 0);
                            let processed = p.processed || 0;
                            let total = p.total || totalCount;

                            $('#swal-progress-bar').css('width', percentage + '%').text(percentage + '%');
                            $('#swal-progress-text').text(`Terkirim ${processed} dari ${total} email...`);

                            if (percentage >= 100 || p.status === 'completed' || (total > 0 && processed >= total)) {
                                clearInterval(timer);
                                btn.html('<i class="fas fa-paper-plane me-1"></i> Kirim Broadcast').prop('disabled', false);

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Pengiriman Selesai!',
                                    text: `Berhasil memproses total ${total} email.`,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    formElement.reset();
                                    $('#contact_ids').val(null).trigger('change');
                                    $('#switch-select-all').prop('checked', false).trigger('change');
                                    updateLivePreview();
                                    historyTable.ajax.reload();
                                });
                            }
                        }).fail(function() {});
                    }, 1000);
                } else {
                    btn.html('<i class="fas fa-paper-plane me-1"></i> Kirim Broadcast').prop('disabled', false);
                    Swal.fire('Gagal', res.message || 'Gagal memproses antrean email.', 'error');
                }
            }).fail(function(xhr) {
                btn.html('<i class="fas fa-paper-plane me-1"></i> Kirim Broadcast').prop('disabled', false);
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan sistem.';
                Swal.fire('Error', message, 'error');
            });
        });
    });
</script>
@endsection
