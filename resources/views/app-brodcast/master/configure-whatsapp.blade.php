@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<script src="{{ ENV('MIDTRANS_JS_LINK') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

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

    /* KPI Summary Tile */
    .kpi-tile {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 13px 16px;
        height: 100%;
        background: rgba(79, 70, 229, 0.03);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .kpi-tile:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px -6px rgba(15, 23, 42, 0.12);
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

    .ent-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover:not(:disabled) {
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        color: #ffffff;
    }

    .ent-btn-success {
        background: linear-gradient(135deg, #25D366 0%, #059669 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover:not(:disabled) {
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    /* Adaptive Floating Inputs */
    .form-floating-custom {
        position: relative;
    }

    .form-floating-custom label {
        position: absolute;
        top: 6px;
        left: 12px;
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

    .ent-input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding: 10px 12px !important;
        font-size: 0.84rem !important;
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
        padding-left: 12px !important;
        font-size: 0.84rem !important;
        transition: all 0.2s ease;
    }

    .ent-input:focus,
    .form-control:focus,
    textarea.ent-textarea:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-prefix-addon {
        border: 1px solid var(--ent-grid-border) !important;
        border-right: none !important;
        border-radius: 10px 0 0 10px !important;
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        padding: 0 14px;
        height: 44px;
    }

    .ent-input-grouped {
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }

    /* QR Frame Box (Selalu putih bersih agar QR Code mudah terbaca kamera HP di Dark Mode) */
    .qr-scan-frame {
        background: #ffffff;
        border: 2px dashed rgba(79, 70, 229, 0.45);
        border-radius: 16px;
        padding: 14px;
        display: inline-block;
        box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.14);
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

    .status-badge-custom {
        font-size: 0.75rem;
        padding: 6px 14px;
        border-radius: 9999px;
        font-weight: 700;
        letter-spacing: 0.04em;
    }

    .badge-yes {
        background-color: rgba(79, 70, 229, 0.15) !important;
        color: #6366f1 !important;
        border: 1px solid rgba(79, 70, 229, 0.35);
    }

    .badge-no {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-sent {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-unregistered {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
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

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 18px !important;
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

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 18px !important;
    }

    /* DataTables Top & Bottom Controls Padding */
    #example_wrapper > .row:first-child,
    #example_wrapper .dt-layout-row:first-child {
        padding: 16px 20px 12px 20px;
        margin: 0 !important;
    }

    #example_wrapper > .row:last-child,
    #example_wrapper .dt-layout-row:last-child {
        padding: 14px 20px 18px 20px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    #example_wrapper .dt-layout-table {
        margin: 0 !important;
    }

    #example_wrapper .dataTables_filter input,
    #example_wrapper .dt-search input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.82rem !important;
        height: 36px !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    #example_wrapper .dataTables_length select,
    #example_wrapper .dt-length select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 8px !important;
        padding: 4px 28px 4px 10px !important;
        height: 34px !important;
        font-size: 0.82rem !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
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

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, #ffffff) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>
@endsection

@section('content')
@php
    $collectionData = collect($data ?? []);
    $totalLogs      = $collectionData->count();
    $totalSent      = $collectionData->where('v_log_whatsapp_status', 1)->count();
    $totalUnsent    = $collectionData->where('v_log_whatsapp_status', 0)->count();
    $totalInvalid   = $collectionData->where('v_log_whatsapp_status', 2)->count();
@endphp

<!-- Notifikasi Flash Message Laravel -->
@if(session('status'))
<div class="alert alert-info alert-dismissible fade show mb-3 border-0 shadow-sm rounded-3" role="alert">
    <i class="fas fa-info-circle me-2"></i>{{ session('status') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-3 border-0 shadow-sm rounded-3" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- 1. BANNER HEADER ENTERPRISE & PROFIL USER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fab fa-whatsapp position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fab fa-whatsapp fa-2x text-success"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.45); color: #6ee7b7;">
                                    <i class="fab fa-whatsapp me-1"></i> WHATSAPP GATEWAY
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    {{ Auth::user()->fullname }} &bull; {{ Auth::user()->email }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                WhatsApp Device &amp; <span class="fw-normal" style="color: #cbd5e1;">Direct Messenger</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Gateway Sync &bull; <span class="font-mono-code">{{ date('d-m-Y H:i:s') }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="d-inline-flex align-items-center gap-2 flex-wrap justify-content-lg-end">
                            <a class="btn ent-btn ent-btn-primary px-3 py-2" href="#!"
                                id="button-add-kuota-whatsapp" data-bs-toggle="modal" data-bs-target="#modal-brodcast">
                                <i class="fas fa-coins me-1"></i> Beli Kuota
                            </a>
                            <div class="dropdown">
                                <button class="btn ent-btn ent-glass-pill dropdown-toggle px-3 py-2" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end py-2">
                                    <a class="dropdown-item fw-semibold py-2" href="#!"><i class="fas fa-plus me-2 text-primary"></i>Add note</a>
                                    <a class="dropdown-item fw-semibold py-2" href="#">Edit</a>
                                    <a class="dropdown-item fw-semibold py-2" href="#">Report</a>
                                    <a class="dropdown-item fw-semibold py-2" href="#">Archive</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item fw-semibold py-2 text-danger" href="#">Delete user</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI SUMMARY LOGS -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-list-alt text-primary me-1"></i> Total Log Pesan
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($totalLogs, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Seluruh riwayat pengiriman</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-check-circle text-success me-1"></i> Terkirim
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($totalSent, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Pesan berhasil dikirim</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-clock text-danger me-1"></i> Belum Terkirim
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ number_format($totalUnsent, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Menunggu / gagal terkirim</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-exclamation-triangle text-warning me-1"></i> No Tidak Terdaftar
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($totalInvalid, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Nomor tidak terdaftar di WA</div>
        </div>
    </div>
</div>

<!-- 3. SECTION STATUS DEVICE (QR CODE) & FORM KIRIM WHATSAPP -->
<div class="row g-3 mb-3">
    <!-- KARTU STATUS DEVICE & QR CODE -->
    <div class="col-lg-5 col-md-6">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-qrcode text-primary"></i>
                    <h6 class="mb-0 fw-bold">Status Device &amp; Barcode</h6>
                </div>
                <span class="ent-badge font-mono-code" style="background: rgba(79, 70, 229, 0.14); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.35);">
                    User ID: {{ Auth::user()->userid ?? Auth::id() }}
                </span>
            </div>

            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center p-4 ent-table-surface">
                <!-- Status Badge -->
                <div id="status-container" class="mb-3 d-flex align-items-center justify-content-center gap-2 flex-wrap">
                    <span class="text-muted small fw-bold">Status Server:</span>
                    <span class="badge bg-secondary status-badge-custom shadow-sm" id="status-badge">Checking...</span>
                    <button type="button" onclick="checkWAStatus()" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1" title="Refresh Status Manual" style="font-size: 0.72rem;">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>

                <!-- Loading Spinner -->
                <div id="loading-spinner" class="spinner-border text-primary my-3" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>

                <p id="loading-text" class="text-muted small fw-semibold mb-0">Menghubungkan ke server WhatsApp...</p>

                <!-- QR Code Container -->
                <div id="qr-container" class="my-2 d-none">
                    <p class="small fw-bold mb-3">Scan QR Code ini menggunakan WhatsApp di HP Anda:</p>
                    <div class="qr-scan-frame">
                        <img id="qr-image" src="" alt="QR Code WhatsApp" class="img-fluid rounded" style="width: 220px; height: 220px; object-fit: contain;">
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size: 0.72rem;">
                        Buka WhatsApp &rarr; Perangkat Tertaut &rarr; Tautkan Perangkat
                    </small>
                </div>

                <!-- Connected Alert -->
                <div id="connected-container" class="alert alert-success border-0 shadow-sm d-none w-100 mb-0 rounded-4 py-3">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="fas fa-check-circle fs-4 text-success"></i>
                        <div class="text-start">
                            <strong class="d-block text-success">Terkoneksi Sempurna!</strong>
                            <small class="text-muted">Device Anda siap mengirim pesan.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KARTU FORM KIRIM PESAN & ATTACHMENT -->
    <div class="col-lg-7 col-md-6">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fab fa-whatsapp text-success fs-5"></i>
                    <h6 class="mb-0 fw-bold">Kirim Pesan WhatsApp</h6>
                </div>
                <span class="ent-badge badge-sent">DIRECT SEND</span>
            </div>

            <div class="card-body p-3 p-md-4 ent-table-surface">
                <form action="{{ route('whatsapp.send') }}" method="POST" enctype="multipart/form-data" id="wa-form">
                    @csrf

                    <!-- Input Nomor Telepon -->
                    <div class="mb-3">
                        <label for="number" class="form-label fw-bold small mb-1">Nomor WhatsApp Tujuan</label>
                        <div class="d-flex align-items-stretch">
                            <span class="ent-prefix-addon">+62 / 08</span>
                            <input type="text"
                                name="number"
                                id="number"
                                class="form-control ent-input ent-input-grouped wa-field flex-grow-1"
                                placeholder="Contoh: 081234567890"
                                required
                                disabled>
                        </div>
                    </div>

                    <!-- Input Isi Pesan -->
                    <div class="mb-3">
                        <div class="form-floating-custom">
                            <label for="message">Isi Pesan / Caption</label>
                            <textarea name="message"
                                id="message"
                                rows="4"
                                class="form-control ent-textarea wa-field"
                                placeholder="Tulis pesan Anda di sini..."
                                disabled></textarea>
                        </div>
                    </div>

                    <!-- Input File Attachment -->
                    <div class="mb-4">
                        <label for="attachment" class="form-label fw-bold small mb-1">
                            <i class="fas fa-paperclip me-1 text-primary"></i> Lampiran File (Opsional)
                        </label>
                        <input type="file"
                            name="attachment"
                            id="attachment"
                            class="form-control wa-field"
                            disabled>
                        <small class="text-muted mt-1 d-block" style="font-size: 0.74rem;">
                            Format: Gambar (JPG, PNG), PDF, DOCX, XLSX. Maksimal 10 MB.
                        </small>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" id="btn-submit" class="btn ent-btn ent-btn-success w-100 py-2.5 fw-bold" disabled>
                        <i class="fas fa-paper-plane me-2"></i> Kirim Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 4. KARTU STATUS AKUN & BILLING INFORMATION -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-id-card text-primary"></i>
            <h6 class="mb-0 fw-bold">Status Akun &amp; Billing Information</h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-sm ent-btn" style="border: 1px solid var(--ent-grid-border);" href="#!">
                <i class="fas fa-pencil-alt me-1"></i> Update details
            </a>
            <a class="btn btn-sm ent-btn ent-btn-primary px-3" href="#!"
                id="button-add-kuota-whatsapp" data-bs-toggle="modal" data-bs-target="#modal-brodcast">
                <i class="fas fa-dollar-sign me-1"></i> Beli Kuota
            </a>
        </div>
    </div>

    <div class="card-body p-3 p-md-4 ent-table-surface">
        <div class="row g-4">
            <div class="col-lg col-xxl-5">
                <h6 class="fw-bold ls mb-3 text-uppercase small text-primary">Account Information</h6>
                <div class="row mb-2 small">
                    <div class="col-5 col-sm-4 fw-bold text-muted">ID</div>
                    <div class="col font-mono-code fw-semibold">{{ Auth::user()->userid }}</div>
                </div>
                <div class="row mb-2 small">
                    <div class="col-5 col-sm-4 fw-bold text-muted">Created</div>
                    <div class="col font-mono-code">{{ Auth::user()->created_at }}</div>
                </div>
                <div class="row mb-2 small">
                    <div class="col-5 col-sm-4 fw-bold text-muted">Email</div>
                    <div class="col"><a href="mailto:{{ Auth::user()->email }}">{{ Auth::user()->email }}</a></div>
                </div>
                <div class="row small">
                    <div class="col-5 col-sm-4 fw-bold text-muted">No Handphone</div>
                    <div class="col font-mono-code">{{ Auth::user()->number_handphone }}</div>
                </div>
            </div>

            <div class="col-lg col-xxl-5 offset-xxl-1">
                <h6 class="fw-bold ls mb-3 text-uppercase small text-primary">Billing Information</h6>
                <div class="row mb-2 small">
                    <div class="col-5 col-sm-4 fw-bold text-muted">Phone number</div>
                    <div class="col font-mono-code"><a href="tel:+12025550110">Random</a></div>
                </div>
                <div class="row small">
                    <div class="col-5 col-sm-4 fw-bold text-muted">Total Kuota</div>
                    <div class="col font-mono-code fw-bold text-success">7C23435</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 5. TABEL LOGS -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-clipboard-list text-primary"></i>
            <h6 class="mb-0 fw-bold">Logs Pengiriman WhatsApp</h6>
        </div>
        <span class="ent-badge badge-sent">{{ $totalLogs }} LOG</span>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive pb-3">
            <table id="example" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Tiket Pesan</th>
                        <th>Nama Kontak</th>
                        <th>Nomor Kontak</th>
                        <th class="text-center">Gambar</th>
                        <th class="text-center">PDF</th>
                        <th>Isi Pesan</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($data as $datas)
                    <tr>
                        <td class="text-center font-mono-code fw-semibold">{{ $no++ }}</td>
                        <td><span class="font-mono-code fw-bold text-primary">{{ $datas->v_log_whatsapp_code }}</span></td>
                        <td class="fw-bold">{{ $datas->v_log_whatsapp_name }}</td>
                        <td><span class="font-mono-code">{{ $datas->v_log_whatsapp_number }}</span></td>
                        <td class="text-center">
                            @if ($datas->v_log_whatsapp_picture == '0')
                            <span class="ent-badge badge-no">No</span>
                            @else
                            <span class="ent-badge badge-yes">Yes</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($datas->v_log_whatsapp_file == 'N')
                            <span class="ent-badge badge-no">No</span>
                            @else
                            <span class="ent-badge badge-yes">Yes</span>
                            @endif
                        </td>
                        <td>{{ $datas->v_log_whatsapp_text }}</td>
                        <td class="text-center">
                            @if ($datas->v_log_whatsapp_status == 0)
                            <span class="ent-badge badge-no">Belum Terkirim</span>
                            @elseif($datas->v_log_whatsapp_status == 1)
                            <span class="ent-badge badge-sent">Terkirim</span>
                            @elseif($datas->v_log_whatsapp_status == 2)
                            <span class="ent-badge badge-unregistered">No Tidak Terdaftar</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<!-- Modal Broadcast -->
<div class="modal fade" id="modal-brodcast" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close shadow-sm rounded-circle p-2"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-brodcast"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('vendors/tinymce/tinymce.min.js') }}"></script>

<script>
    new DataTable('#example', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari tiket / nama / nomor...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "<i class='fas fa-angle-right'></i>",
                previous: "<i class='fas fa-angle-left'></i>"
            }
        }
    });
</script>

<script>
    // Polling Fungsi Cek Status WhatsApp & QR Barcode via Local API
    function checkWAStatus() {
        const userId = "{{ Auth::user()->userid ?? Auth::id() ?? 'default' }}";
        const statusUrl = `http://127.0.0.1:8000/api/get-status-brodcest?user_id=${encodeURIComponent(userId)}`;

        fetch(statusUrl, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(res => {
            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }
            return res.json();
        })
        .then(data => {
            const badge = document.getElementById('status-badge');
            const qrContainer = document.getElementById('qr-container');
            const connectedContainer = document.getElementById('connected-container');
            const qrImage = document.getElementById('qr-image');
            const loadingSpinner = document.getElementById('loading-spinner');
            const loadingText = document.getElementById('loading-text');

            const waFields = document.querySelectorAll('.wa-field');
            const btnSubmit = document.getElementById('btn-submit');

            badge.innerText = data.status || 'INITIALIZING';

            if (data.status === 'CONNECTED') {
                badge.className = 'badge bg-success status-badge-custom shadow-sm';
                loadingSpinner.classList.add('d-none');
                loadingText.classList.add('d-none');
                qrContainer.classList.add('d-none');
                connectedContainer.classList.remove('d-none');

                waFields.forEach(field => field.removeAttribute('disabled'));
                btnSubmit.removeAttribute('disabled');

            } else if (data.qr) {
                badge.innerText = 'SCAN QR';
                badge.className = 'badge bg-warning text-dark status-badge-custom shadow-sm';
                loadingSpinner.classList.add('d-none');
                loadingText.classList.add('d-none');
                qrImage.src = data.qr;
                qrContainer.classList.remove('d-none');
                connectedContainer.classList.add('d-none');

                waFields.forEach(field => field.setAttribute('disabled', 'disabled'));
                btnSubmit.setAttribute('disabled', 'disabled');

            } else {
                badge.innerText = data.status || 'INITIALIZING';
                badge.className = 'badge bg-info text-dark status-badge-custom shadow-sm';
                loadingSpinner.classList.remove('d-none');
                loadingText.classList.remove('d-none');
                loadingText.innerText = 'Menyiapkan browser Puppeteer & QR Code...';
                qrContainer.classList.add('d-none');
                connectedContainer.classList.add('d-none');

                waFields.forEach(field => field.setAttribute('disabled', 'disabled'));
                btnSubmit.setAttribute('disabled', 'disabled');
            }
        })
        .catch(() => {
            const badge = document.getElementById('status-badge');
            const loadingSpinner = document.getElementById('loading-spinner');
            const loadingText = document.getElementById('loading-text');
            const qrContainer = document.getElementById('qr-container');
            const connectedContainer = document.getElementById('connected-container');
            const waFields = document.querySelectorAll('.wa-field');
            const btnSubmit = document.getElementById('btn-submit');

            badge.innerText = 'OFFLINE';
            badge.className = 'badge bg-danger status-badge-custom shadow-sm';
            loadingSpinner.classList.add('d-none');
            loadingText.classList.remove('d-none');
            loadingText.innerText = 'API / Node.js Server Offline / Tidak Merespon';
            qrContainer.classList.add('d-none');
            connectedContainer.classList.add('d-none');

            waFields.forEach(field => field.setAttribute('disabled', 'disabled'));
            btnSubmit.setAttribute('disabled', 'disabled');
        });
    }

    // Jalankan pemeriksaan status saat halaman dimuat & polling setiap 3 detik
    checkWAStatus();
    setInterval(checkWAStatus, 3000);
</script>

<script>
    // AJAX Pembelian Kuota & Midtrans Payment
    $(document).on("click", "#button-add-kuota-whatsapp", function(e) {
        e.preventDefault();
        $('#menu-brodcast').html(
            '<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Paket Kuota...</p></div>'
        );
        $.ajax({
            url: "{{ route('master_brodcast_configure_whatsapp_buy_kuota') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": 0
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-brodcast').html(data);
        }).fail(function() {
            $('#menu-brodcast').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat data.</div>');
        });
    });

    $(document).on("click", "#pay-button-force", function(e) {
        e.preventDefault();
        $('#menu-payment-force').html(
            '<div class="spinner-border my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('master_brodcast_configure_whatsapp_token_payment') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": 0
            },
            dataType: 'html',
        }).done(function(data) {
            snap.pay(data, {
                onSuccess: function(result) {
                    alert("payment success!");
                    $.ajax({
                        url: "{{ route('master_brodcast_configure_whatsapp_confrim_payment') }}",
                        type: "POST",
                        cache: false,
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": typeof id !== 'undefined' ? id : 0,
                        },
                        dataType: 'html',
                    }).done(function(data) {
                        location.reload();
                    })
                },
                onPending: function(result) {
                    alert("wating your payment!");
                    console.log(result);
                    location.reload();
                },
                onError: function(result) {
                    alert("payment failed!");
                    console.log(result);
                },
                onClose: function() {
                    alert('you closed the popup without finishing the payment');
                    location.reload();
                }
            });
        }).fail(function() {
            $('#menu-payment-force').html('eror');
        });
    });
</script>
@endsection
