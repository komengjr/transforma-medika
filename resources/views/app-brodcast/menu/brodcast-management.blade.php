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

    /* Event Avatar */
    .event-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.18), rgba(2, 132, 199, 0.18));
        border: 1px solid rgba(99, 102, 241, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #6366f1;
        font-size: 0.74rem;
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

    .badge-active {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-inactive {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-class {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: #6366f1 !important;
        border: 1px solid rgba(79, 70, 229, 0.28);
    }

    /* =========================================================
       TABLE WITH COLORED GRID BORDERS & SOLID ACTION BUTTON
       ========================================================= */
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

    .table-custom td.action-cell-full > .dropdown,
    .table-custom td.action-cell-full > .btn-group {
        display: flex !important;
        width: 100% !important;
        height: 100% !important;
        background-color: var(--ent-action-bg);
    }

    .table-custom td.action-cell-full .dropdown > .btn,
    .table-custom td.action-cell-full .btn-group > .btn,
    .table-custom td.action-cell-full > .btn {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        height: 100% !important;
        min-height: 52px;
        border-radius: 0 !important;
        margin: 0 !important;
        border: none !important;
        background-color: var(--ent-action-bg) !important;
        color: var(--ent-action-color) !important;
        box-shadow: inset 0 0 0 1px rgba(79, 70, 229, 0.16);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .table-custom td.action-cell-full .dropdown > .btn:hover,
    .table-custom td.action-cell-full .dropdown > .btn:focus,
    .table-custom td.action-cell-full .dropdown > .btn.show,
    .table-custom td.action-cell-full .btn-group > .btn:hover,
    .table-custom tbody tr:hover td.action-cell-full .btn-group > .btn,
    .table-custom tbody tr:hover td.action-cell-full .dropdown > .btn {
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

    .ent-dropdown-menu {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25) !important;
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
    $collectionData   = collect($data ?? []);
    $totalEvent       = $collectionData->count();
    $totalEventAktif  = $collectionData->where('b_event_status', 1)->count();
    $totalEventNonAkt = $collectionData->where('b_event_status', '!=', 1)->count();
    $eventCodes       = $collectionData->pluck('b_event_code')->filter()->unique()->values();
    $totalPesertaAll  = $eventCodes->isNotEmpty()
        ? DB::table('b_event_peserta')->whereIn('b_event_code', $eventCodes)->count()
        : 0;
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
                                    <i class="fas fa-bullhorn me-1"></i> {{ env('APP_LABEL', 'SYSTEM') }} MANAGEMENT SYSTEM
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Event &amp; Peserta Broadcast</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Broadcast <span class="fw-normal" style="color: #cbd5e1;">Management</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola event broadcast, data peserta, import file Excel, dan pengiriman pesan WhatsApp.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3.5 py-2"
                            data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                            id="button-add-event" data-code="123">
                            <i class="fas fa-calendar-plus me-1"></i> Add Event Broadcast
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
                <i class="fas fa-calendar-alt text-primary me-1"></i> Total Event
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($totalEvent, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Seluruh event terdaftar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-check-circle text-success me-1"></i> Event Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($totalEventAktif, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Siap untuk broadcast</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-pause-circle text-danger me-1"></i> Tidak Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ number_format($totalEventNonAkt, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Event nonaktif / selesai</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-users text-info me-1"></i> Total Peserta
            </div>
            <div class="fw-bold font-mono-code fs-5 text-info">{{ number_format($totalPesertaAll, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Akumulasi peserta event</div>
        </div>
    </div>
</div>

<!-- 3. MAIN TABLE CARD -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-tasks text-primary"></i>
            <h6 class="mb-0 fw-bold">Management Broadcast</h6>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Filter Cepat Status Event -->
            <div class="d-flex align-items-center gap-1 flex-wrap" id="filterEventStatusGroup">
                <button type="button" class="btn btn-sm ent-btn ent-btn-filter active" data-filter-status="">
                    Semua ({{ $totalEvent }})
                </button>
                <button type="button" class="btn btn-sm ent-btn ent-btn-filter" data-filter-status="Aktif">
                    Aktif ({{ $totalEventAktif }})
                </button>
                <button type="button" class="btn btn-sm ent-btn ent-btn-filter" data-filter-status="Tidak Aktif">
                    Tidak Aktif ({{ $totalEventNonAkt }})
                </button>
            </div>

            <!-- Dropdown Menu Utama -->
            <div class="btn-group" role="group">
                <button class="btn btn-sm ent-btn ent-btn-primary dropdown-toggle px-3" id="btnGroupVerticalDrop2"
                    type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-align-left me-1"></i> Menu
                </button>
                <div class="dropdown-menu dropdown-menu-end ent-dropdown-menu py-2" aria-labelledby="btnGroupVerticalDrop2">
                    <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                        id="button-add-event" data-code="123">
                        <i class="far fa-edit me-2 text-primary"></i> Add Event Broadcast
                    </button>
                    <div class="dropdown-divider"></div>
                    <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-cabang"
                        id="button-add-as" data-code="123">
                        <i class="far fa-folder-open me-2 text-info"></i> History
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive pb-3">
            <table id="example" class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Nama Event</th>
                        <th>Lokasi Event</th>
                        <th class="text-center">Class Event</th>
                        <th class="text-center">Tanggal Event</th>
                        <th class="text-center">Total Peserta</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 85px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($data as $datas)
                        @php
                            $namaEvent = trim((string) ($datas->b_event_name ?? '-'));
                            $inisialEvent = mb_strtoupper(mb_substr($namaEvent !== '' ? $namaEvent : 'EV', 0, 2));
                            $total = DB::table('b_event_peserta')->where('b_event_code', $datas->b_event_code)->count();
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-semibold">{{ $no++ }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="event-avatar">{{ $inisialEvent }}</div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 0.84rem;">{{ $namaEvent }}</div>
                                        @if (!empty($datas->b_event_code))
                                            <span class="font-mono-code text-muted" style="font-size: 0.68rem;">{{ $datas->b_event_code }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-size: 0.82rem;">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $datas->b_event_location }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="ent-badge badge-class">{{ $datas->b_event_class }}</span>
                            </td>
                            <td class="text-center font-mono-code" style="font-size: 0.8rem;">
                                {{ $datas->b_event_date }}
                            </td>
                            <td class="text-center">
                                <span class="font-mono-code fw-bold text-primary">
                                    <i class="fas fa-users me-1"></i>{{ $total }} Peserta
                                </span>
                            </td>
                            <td class="text-center">
                                @if ($datas->b_event_status == 1)
                                    <span class="ent-badge badge-active">
                                        <i class="fas fa-check-circle me-1"></i> Aktif
                                    </span>
                                @else
                                    <span class="ent-badge badge-inactive">
                                        <i class="fas fa-times-circle me-1"></i> Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="action-cell-full text-center align-middle">
                                <div class="btn-group" role="group">
                                    <button class="btn dropdown-toggle" id="btnGroupActionEvent{{ $loop->index }}"
                                        type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Menu Event">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end ent-dropdown-menu py-2" aria-labelledby="btnGroupActionEvent{{ $loop->index }}">
                                        <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                                            id="button-add-peserta" data-code="{{ $datas->b_event_code }}">
                                            <i class="far fa-edit me-2 text-primary"></i> Input Peserta Event
                                        </button>
                                        <div class="dropdown-divider"></div>
                                        <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                                            id="button-export-excel" data-code="{{ $datas->b_event_code }}">
                                            <i class="far fa-folder-open me-2 text-info"></i> Import Excel
                                        </button>
                                        <div class="dropdown-divider"></div>
                                        <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                                            id="button-brodcast-whatsapp" data-code="{{ $datas->b_event_code }}">
                                            <i class="fab fa-whatsapp me-2 text-success"></i> Broadcast WhatsApp
                                        </button>
                                    </div>
                                </div>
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
    const eventManagementTable = new DataTable('#example', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari nama event / lokasi / tanggal...",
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

    // Filter cepat berdasarkan status event
    $(document).on('click', '#filterEventStatusGroup .ent-btn-filter', function() {
        $('#filterEventStatusGroup .ent-btn-filter').removeClass('active');
        $(this).addClass('active');
        const statusVal = $(this).data('filter-status') || '';
        eventManagementTable.column(6).search(statusVal).draw();
    });

    $(document).on("click", "#button-add-event", function (e) {
        e.preventDefault();
        $('#menu-brodcast').html(
            '<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Form Event...</p></div>'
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
        }).done(function (data) {
            $('#menu-brodcast').html(data);
        }).fail(function () {
            $('#menu-brodcast').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat data.</div>');
        });
    });

    $(document).on("click", "#button-simpan-data-event", function (e) {
        e.preventDefault();
        var data = $("#form-input-event").serialize();
        $('#menu-add-data-event').html(
            '<div class="spinner-border my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_brodcast_management_save') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function (data) {
            if (data == 0) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Tolong lah Isi dengan Bener!",
                    footer: '<a href="#">Why do I have this issue?</a>'
                });
                $('#menu-add-data-event').html('<button class="btn btn-success float-end" id="button-simpan-data-event" data-code="">Simpan Data</button>');
            } else {
                $('#menu-add-data-event').html(data);
                location.reload();
            }
        }).fail(function () {
            $('#menu-add-data-event').html('<div class="alert alert-danger mt-2 rounded-3">Terjadi kesalahan saat menyimpan data.</div>');
        });
    });

    $(document).on("click", "#button-add-peserta", function (e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-brodcast').html(
            '<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Form Peserta...</p></div>'
        );
        $.ajax({
            url: "{{ route('menu_brodcast_management_add_peserta') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function (data) {
            $('#menu-brodcast').html(data);
        }).fail(function () {
            $('#menu-brodcast').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat data.</div>');
        });
    });

    $(document).on("click", "#button-simpan-data-peserta", function (e) {
        e.preventDefault();
        var data = $("#form-input-peserta").serialize();
        $('#menu-add-data-peserta').html(
            '<div class="spinner-border my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_brodcast_management_save_peserta') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function (data) {
            if (data == 0) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Tolong lah Isi dengan Bener!",
                    footer: '<a href="#">Why do I have this issue?</a>'
                });
                $('#menu-add-data-peserta').html('<button class="btn btn-success float-end" id="button-simpan-data-peserta" data-code="">Simpan Data</button>');
            } else {
                $('#menu-add-data-peserta').html(data);
                location.reload();
            }
        }).fail(function () {
            $('#menu-add-data-peserta').html('<div class="alert alert-danger mt-2 rounded-3">Terjadi kesalahan saat menyimpan data.</div>');
        });
    });

    // BROADCAST WHATSAPP
    $(document).on("click", "#button-brodcast-whatsapp", function (e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-brodcast').html(
            '<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Panel Broadcast WhatsApp...</p></div>'
        );
        $.ajax({
            url: "{{ route('menu_brodcast_management_brodcast_whatsapp') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function (data) {
            $('#menu-brodcast').html(data);
        }).fail(function () {
            $('#menu-brodcast').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat data.</div>');
        });
    });

    $(document).on("click", "#button-kirim-semua", function (e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-table-peserta').html(
            '<div class="spinner-border my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_brodcast_management_brodcast_whatsapp_send') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function (data) {
            $('#menu-table-peserta').html(data);
        }).fail(function () {
            $('#menu-table-peserta').html('<div class="alert alert-danger m-3 rounded-3">Gagal mengirim broadcast.</div>');
        });
    });

    // EXPORT / IMPORT EXCEL
    $(document).on("click", "#button-export-excel", function (e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-brodcast').html(
            '<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Form Excel...</p></div>'
        );
        $.ajax({
            url: "{{ route('menu_brodcast_management_export_excel') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function (data) {
            $('#menu-brodcast').html(data);
        }).fail(function () {
            $('#menu-brodcast').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat data.</div>');
        });
    });
</script>
@endsection
