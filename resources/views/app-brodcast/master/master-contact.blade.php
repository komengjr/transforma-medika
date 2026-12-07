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

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover {
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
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

    .badge-neutral {
        background-color: rgba(100, 116, 139, 0.15) !important;
        color: var(--bs-secondary-color, #94a3b8) !important;
        border: 1px solid rgba(100, 116, 139, 0.35);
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
    $collectionData = collect($data ?? []);
    $totalKontak    = $collectionData->count();
    $totalEmail     = $collectionData->filter(fn($item) => !empty(trim((string) ($item->b_master_contact_email ?? ''))))->count();
    $totalWhatsapp  = $collectionData->filter(fn($item) => !empty(trim((string) ($item->b_master_contact_whatsapp ?? ''))))->count();
    $totalAktif     = $collectionData->filter(function ($item) {
        $st = strtolower(trim((string) ($item->b_master_contact_status ?? '')));
        return in_array($st, ['1', 'active', 'aktif', 'true', 'yes']);
    })->count();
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
                            <img src="{{ asset('img/brodcast.png') }}" alt="Master Contact Logo" width="38" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-address-book me-1"></i> {{ env('APP_LABEL', 'SYSTEM') }} BROADCAST
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Database Penerima Email &amp; WhatsApp</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master <span class="fw-normal" style="color: #cbd5e1;">Contact</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola data kontak penerima pesan broadcast, tambah manual, atau import dari file Excel.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="d-inline-flex gap-2 flex-wrap justify-content-lg-end">
                            <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                                data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                                id="button-add-contact" data-code="123">
                                <i class="fas fa-user-plus me-1"></i> Add Contact
                            </button>
                            <button type="button" class="btn ent-btn ent-btn-success px-3 py-2"
                                data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                                id="button-import-data-excel" data-code="123">
                                <i class="fas fa-file-import me-1"></i> Import Excel
                            </button>
                        </div>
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
                <i class="fas fa-users text-primary me-1"></i> Total Kontak
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($totalKontak, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Seluruh kontak terdaftar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fab fa-whatsapp text-success me-1"></i> Nomor WhatsApp
            </div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($totalWhatsapp, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Kontak memiliki nomor WA</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-envelope text-info me-1"></i> Alamat Email
            </div>
            <div class="fw-bold font-mono-code fs-5 text-info">{{ number_format($totalEmail, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Kontak memiliki email</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-check-circle text-warning me-1"></i> Kontak Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($totalAktif, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Siap menerima broadcast</div>
        </div>
    </div>
</div>

<!-- 3. MAIN TABLE CARD -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-address-card text-primary"></i>
            <h6 class="mb-0 fw-bold">Master Contact</h6>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Filter Cepat Status -->
            <div class="d-flex align-items-center gap-1 flex-wrap" id="filterContactStatusGroup">
                <button type="button" class="btn btn-sm ent-btn ent-btn-filter active" data-filter-status="">
                    Semua ({{ $totalKontak }})
                </button>
                <button type="button" class="btn btn-sm ent-btn ent-btn-filter" data-filter-status="Aktif">
                    Aktif
                </button>
                <button type="button" class="btn btn-sm ent-btn ent-btn-filter" data-filter-status="Nonaktif">
                    Nonaktif
                </button>
            </div>

            <!-- Dropdown Menu Aksi Utama (Tetap dipertahankan) -->
            <div class="btn-group" role="group">
                <button class="btn btn-sm ent-btn ent-btn-primary dropdown-toggle px-3" id="btnGroupVerticalDrop2"
                    type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-align-left me-1"></i> Menu
                </button>
                <div class="dropdown-menu dropdown-menu-end ent-dropdown-menu py-2" aria-labelledby="btnGroupVerticalDrop2">
                    <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                        id="button-add-contact" data-code="123">
                        <i class="far fa-edit me-2 text-primary"></i> Add Contact
                    </button>
                    <div class="dropdown-divider"></div>
                    <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                        id="button-import-data-excel" data-code="123">
                        <i class="fas fa-file-import me-2 text-success"></i> Import Data Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0 ent-table-surface">
        <div class="table-responsive pb-3">
            <table id="example" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 55px;">No</th>
                        <th style="width: 26%;">Nama Contact</th>
                        <th style="width: 24%;">Email</th>
                        <th style="width: 20%;">No WhatsApp</th>
                        <th class="text-center" style="width: 14%;">Status</th>
                        <th class="text-center" style="width: 85px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($data as $datas)
                        @php
                            $nama = trim((string) ($datas->b_master_contact_name ?? '-'));
                            $inisial = mb_strtoupper(mb_substr($nama !== '' ? $nama : 'CT', 0, 2));
                            $rawStatus = (string) ($datas->b_master_contact_status ?? '');
                            $statusLower = strtolower(trim($rawStatus));
                            $isActive = in_array($statusLower, ['1', 'active', 'aktif', 'true', 'yes']);
                            $isInactive = in_array($statusLower, ['0', 'inactive', 'nonaktif', 'tidak aktif', 'false', 'no']);
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-semibold">{{ $no++ }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="contact-avatar">{{ $inisial }}</div>
                                    <div>
                                        <div class="fw-bold" style="font-size: 0.84rem;">{{ $nama }}</div>
                                        @if (!empty($datas->b_master_contact_code))
                                            <span class="font-mono-code text-muted" style="font-size: 0.68rem;">{{ $datas->b_master_contact_code }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if (!empty($datas->b_master_contact_email))
                                    <span class="fw-semibold" style="font-size: 0.82rem;">
                                        <i class="fas fa-envelope text-primary me-1"></i>{{ $datas->b_master_contact_email }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if (!empty($datas->b_master_contact_whatsapp))
                                    <span class="font-mono-code fw-bold text-success" style="font-size: 0.82rem;">
                                        <i class="fab fa-whatsapp me-1"></i>{{ $datas->b_master_contact_whatsapp }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($isActive)
                                    <span class="ent-badge badge-active">
                                        <i class="fas fa-check-circle me-1"></i> Aktif
                                    </span>
                                @elseif ($isInactive)
                                    <span class="ent-badge badge-inactive">
                                        <i class="fas fa-times-circle me-1"></i> Nonaktif
                                    </span>
                                @else
                                    <span class="ent-badge badge-neutral">
                                        {{ $rawStatus !== '' ? $rawStatus : '-' }}
                                    </span>
                                @endif
                            </td>
                            <td class="action-cell-full text-center align-middle">
                                <div class="btn-group" role="group">
                                    <button class="btn dropdown-toggle" id="btnGroupAction{{ $loop->index }}"
                                        type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Menu Aksi">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end ent-dropdown-menu py-2" aria-labelledby="btnGroupAction{{ $loop->index }}">
                                        <button class="dropdown-item fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                                            id="button-update-contact" data-code="{{ $datas->b_master_contact_code }}">
                                            <i class="far fa-edit me-2 text-primary"></i> Update Contact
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
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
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
    const masterContactTable = new DataTable('#example', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari nama / email / WA...",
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
    $(document).on('click', '#filterContactStatusGroup .ent-btn-filter', function() {
        $('#filterContactStatusGroup .ent-btn-filter').removeClass('active');
        $(this).addClass('active');
        const statusVal = $(this).data('filter-status') || '';
        masterContactTable.column(4).search(statusVal).draw();
    });

    $(document).on("click", "#button-add-contact", function(e) {
        e.preventDefault();
        $('#menu-brodcast').html(
            '<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Form Tambah Kontak...</p></div>'
        );
        $.ajax({
            url: "{{ route('master_brodcast_contact_add') }}",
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
            $('#menu-brodcast').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat form kontak. Silakan coba lagi.</div>');
        });
    });

    $(document).on("click", "#button-import-data-excel", function(e) {
        e.preventDefault();
        $('#menu-brodcast').html(
            '<div class="py-5 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 fw-semibold small">Memuat Form Import Excel...</p></div>'
        );
        $.ajax({
            url: "{{ route('master_brodcast_contact_import') }}",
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
            $('#menu-brodcast').html('<div class="alert alert-danger m-3 rounded-3">Gagal memuat form import. Silakan coba lagi.</div>');
        });
    });

    $(document).on("click", "#button-simpan-data-contact", function(e) {
        e.preventDefault();
        var data = $("#form-input-contact").serialize();
        $('#menu-add-data-contact').html(
            '<div class="spinner-border my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('master_brodcast_contact_save') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function(data) {
            if (data == 0) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Tolong lah Isi dengan Bener!",
                    footer: '<a href="#">Why do I have this issue?</a>'
                });
                $('#menu-add-data-contact').html('<button class="btn btn-success float-end" id="button-simpan-data-contact" data-code="">Simpan Data</button>');
            } else {
                $('#menu-add-data-contact').html(data);
                location.reload();
            }
        }).fail(function() {
            $('#menu-add-data-contact').html('<div class="alert alert-danger mt-2 rounded-3">Terjadi kesalahan saat menyimpan data.</div>');
        });
    });
</script>
@endsection
