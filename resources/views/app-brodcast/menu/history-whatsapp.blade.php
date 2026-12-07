@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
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
        --ent-action-bg: #eef2ff;
        --ent-action-color: #3730a3;
        --ent-action-hover-bg: #4f46e5;
        --ent-action-hover-color: #ffffff;
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-action-bg: #1e293b;
        --ent-action-color: #a5b4fc;
        --ent-action-hover-bg: #4f46e5;
        --ent-action-hover-color: #ffffff;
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

    .ent-btn-filter {
        border: 1px solid var(--ent-grid-border);
        background-color: var(--bs-body-bg);
        color: var(--bs-body-color);
    }

    .ent-btn-filter.active {
        background-color: var(--ent-indigo);
        border-color: var(--ent-indigo);
        color: #ffffff;
    }

    /* Contact Avatar */
    .contact-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.18), rgba(79, 70, 229, 0.18));
        border: 1px solid rgba(16, 185, 129, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #10b981;
        font-size: 0.72rem;
        flex-shrink: 0;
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

    .badge-status-danger {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-status-pending {
        background-color: rgba(79, 70, 229, 0.15) !important;
        color: #6366f1 !important;
        border: 1px solid rgba(79, 70, 229, 0.35);
    }

    .badge-status-warning {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-status-success {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    /* Message Snippet */
    .msg-preview-box {
        max-width: 420px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.8rem;
        line-height: 1.4;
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
        padding: 13px 12px;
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
        height: 1px;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td:not(.action-cell-full) {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 11px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 18px !important;
    }

    /* Solid Full-Cell Action Button */
    .table-custom td.action-cell-full {
        padding: 0 !important;
        height: 100%;
        vertical-align: stretch !important;
        background-color: var(--ent-action-bg) !important;
    }

    .table-custom td.action-cell-full > .btn {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        height: 100% !important;
        min-height: 50px;
        border-radius: 0 !important;
        margin: 0 !important;
        border: none !important;
        background-color: var(--ent-action-bg) !important;
        color: var(--ent-action-color) !important;
        box-shadow: inset 0 0 0 1px rgba(79, 70, 229, 0.16);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .table-custom td.action-cell-full > .btn:hover,
    .table-custom tbody tr:hover td.action-cell-full > .btn {
        background-color: var(--ent-action-hover-bg) !important;
        color: var(--ent-action-hover-color) !important;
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
    $totalPesan     = $collectionData->count();
    $totalStatus0   = $collectionData->where('v_log_whatsapp_status', 0)->count();
    $totalStatus1   = $collectionData->where('v_log_whatsapp_status', 1)->count();
    $totalStatus2   = $collectionData->where('v_log_whatsapp_status', 2)->count();
    $totalTerkirim  = $collectionData->whereNotIn('v_log_whatsapp_status', [0, 1, 2])->count();
@endphp

<!-- 1. BANNER HEADER ENTERPRISE -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <img src="{{ asset('img/brodcast.png') }}" alt="Broadcast Logo" width="38" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fab fa-whatsapp me-1"></i> {{ env('APP_LABEL', 'SYSTEM') }} BROADCAST
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Log Pengiriman Pesan WhatsApp</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Broadcast <span class="fw-normal" style="color: #cbd5e1;">History WhatsApp</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Monitoring status antrean dan riwayat pengiriman pesan WhatsApp ke kontak.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3.5 py-2" onclick="window.location.reload();" title="Refresh Halaman">
                            <i class="fas fa-sync-alt me-1"></i> Refresh Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI SUMMARY CARDS -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-layer-group text-primary me-1"></i> Total Log Pesan
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($totalPesan, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Seluruh riwayat broadcast</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-clock text-danger me-1"></i> Belum Terkirim (0 / 1)
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ number_format($totalStatus0 + $totalStatus1, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Status 0: {{ $totalStatus0 }} | Status 1: {{ $totalStatus1 }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> No. Tidak Terdaftar
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($totalStatus2, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Nomor WA tidak aktif/valid</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-check-circle text-success me-1"></i> Terkirim
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($totalTerkirim, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Berhasil diproses gateway</div>
        </div>
    </div>
</div>

<!-- 3. MAIN TABLE CARD -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-history text-primary"></i>
            <h6 class="mb-0 fw-bold">History WhatsApp</h6>
        </div>

        <!-- Filter Cepat Status -->
        <div class="d-flex align-items-center gap-1 flex-wrap" id="filterStatusGroup">
            <button type="button" class="btn btn-sm ent-btn ent-btn-filter active" data-filter-status="">
                Semua ({{ $totalPesan }})
            </button>
            <button type="button" class="btn btn-sm ent-btn ent-btn-filter" data-filter-status="Belum Terkirim">
                Belum Terkirim ({{ $totalStatus0 + $totalStatus1 }})
            </button>
            <button type="button" class="btn btn-sm ent-btn ent-btn-filter" data-filter-status="No Tidak Terdaftar">
                No Tidak Terdaftar ({{ $totalStatus2 }})
            </button>
        </div>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive pb-3">
            <table id="example" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 55px;">No</th>
                        <th style="width: 22%;">Nama Kontak</th>
                        <th style="width: 16%;">Nomor WhatsApp</th>
                        <th>Isi Pesan</th>
                        <th class="text-center" style="width: 17%;">Status Pesan</th>
                        <th class="text-center" style="width: 65px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($data as $datas)
                        @php
                            $namaKontak = trim((string) ($datas->v_log_whatsapp_name ?? '-'));
                            $inisial = mb_strtoupper(mb_substr($namaKontak !== '' ? $namaKontak : 'WA', 0, 2));
                            $statusCode = (int) ($datas->v_log_whatsapp_status ?? 0);
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-semibold">{{ $no++ }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="contact-avatar">{{ $inisial }}</div>
                                    <div class="fw-bold" style="font-size: 0.84rem;">{{ $namaKontak }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="font-mono-code fw-bold text-primary" style="font-size: 0.82rem;">
                                    <i class="fab fa-whatsapp text-success me-1"></i>{{ $datas->v_log_whatsapp_number }}
                                </span>
                            </td>
                            <td>
                                <div class="msg-preview-box" title="{{ $datas->v_log_whatsapp_text }}">
                                    {{ $datas->v_log_whatsapp_text }}
                                </div>
                            </td>
                            <td class="text-center">
                                @if ($statusCode == 0)
                                    <span class="ent-badge badge-status-danger">
                                        <i class="fas fa-times-circle me-1"></i> Belum Terkirim
                                    </span>
                                @elseif ($statusCode == 1)
                                    <span class="ent-badge badge-status-pending">
                                        <i class="fas fa-clock me-1"></i> Belum Terkirim
                                    </span>
                                @elseif ($statusCode == 2)
                                    <span class="ent-badge badge-status-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i> No Tidak Terdaftar
                                    </span>
                                @else
                                    <span class="ent-badge badge-status-success">
                                        <i class="fas fa-check-circle me-1"></i> Terkirim
                                    </span>
                                @endif
                            </td>
                            <td class="action-cell-full text-center align-middle">
                                <button type="button" class="btn js-detail-wa-history"
                                    data-nama="{{ $namaKontak }}"
                                    data-nomor="{{ $datas->v_log_whatsapp_number }}"
                                    data-pesan="{{ $datas->v_log_whatsapp_text }}"
                                    data-status="{{ $statusCode }}"
                                    title="Lihat Detail Pesan">
                                    <i class="fas fa-eye"></i>
                                </button>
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

<!-- Modal Detail Isi Pesan -->
<div class="modal fade" id="modal-detail-wa-msg" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">
                    <i class="fab fa-whatsapp text-success me-1"></i> Detail Pesan WhatsApp
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-2">
                    <div class="small text-muted fw-bold text-uppercase">Nama Kontak</div>
                    <div class="fw-bold" id="modalWaNama">-</div>
                </div>
                <div class="mb-3">
                    <div class="small text-muted fw-bold text-uppercase">Nomor WhatsApp</div>
                    <div class="font-mono-code fw-bold text-primary" id="modalWaNomor">-</div>
                </div>
                <div>
                    <div class="small text-muted fw-bold text-uppercase mb-1">Isi Lengkap Pesan</div>
                    <div class="p-3 rounded-3 border" style="background: rgba(16, 185, 129, 0.06); white-space: pre-line; font-size: 0.85rem;" id="modalWaPesan">-</div>
                </div>
            </div>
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
    const waHistoryTable = new DataTable('#example', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari kontak / nomor / pesan...",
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

    // Filter cepat berdasarkan status
    $(document).on('click', '#filterStatusGroup .ent-btn-filter', function() {
        $('#filterStatusGroup .ent-btn-filter').removeClass('active');
        $(this).addClass('active');
        const statusVal = $(this).data('filter-status') || '';
        waHistoryTable.column(4).search(statusVal).draw();
    });

    // Buka modal detail pesan lengkap
    $(document).on('click', '.js-detail-wa-history', function() {
        $('#modalWaNama').text($(this).data('nama') || '-');
        $('#modalWaNomor').text($(this).data('nomor') || '-');
        $('#modalWaPesan').text($(this).data('pesan') || '-');
        new bootstrap.Modal(document.getElementById('modal-detail-wa-msg')).show();
    });

    $(document).on("click", "#button-add-event", function(e) {
        e.preventDefault();
        $('#menu-brodcast').html(
            '<div class="spinner-border my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_brodcast_management_add') }}",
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
</script>
@endsection
