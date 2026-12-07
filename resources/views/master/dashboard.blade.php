@extends('layouts.template')

@section('base.css')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
    <link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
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

        .kpi-tile {
            border: 1px solid var(--ent-grid-border);
            border-radius: 14px;
            padding: 14px 16px;
            height: 100%;
            background-color: var(--bs-body-bg, var(--ent-surface));
            box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.08);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .kpi-tile:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.14);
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

        .modal-ent-content {
            border: 1px solid var(--ent-grid-border) !important;
            border-radius: 18px !important;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
            background-color: var(--bs-body-bg, var(--ent-surface)) !important;
            color: var(--bs-body-color);
            overflow: hidden;
        }
    </style>
@endsection

@section('content')
    <!-- 1. BANNER HEADER MASTER DASHBOARD -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card ent-header-banner p-1">
                <div class="card-body p-3 p-md-4 text-white position-relative">
                    <i class="fas fa-crown position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                    <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                        <div class="col-lg-8 d-flex align-items-center">
                            <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 60px; height: 60px;">
                                <img src="{{ asset('img/app.png') }}" alt="App Logo" width="38" height="38" class="rounded-2" style="object-fit: contain;">
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                    <span class="ent-badge" style="background: rgba(251, 191, 36, 0.2); border: 1px solid rgba(251, 191, 36, 0.45); color: #fde68a;">
                                        <i class="fas fa-shield-halved me-1"></i> MASTER CONTROL
                                    </span>
                                    <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                        {{ Auth::user()->fullname ?? Auth::user()->name ?? 'Administrator' }} &bull; Kode Akses: {{ $akses ?? '-' }}
                                    </span>
                                </div>
                                <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                    Innoventra <span class="fw-normal" style="color: #cbd5e1;">Management System</span>
                                </h4>
                                <p class="mb-0 small" style="color: #cbd5e1;">
                                    Menu: <strong class="text-white">Master Dashboard</strong> &bull; <span class="font-mono-code">{{ date('d-m-Y H:i:s') }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-4 text-lg-end">
                            <span class="ent-badge" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.45); color: #6ee7b7;">
                                <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> Role: {{ strtoupper(Auth::user()->access_code ?? 'MASTER') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. RINGKASAN STATUS SISTEM -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="kpi-tile">
                <div class="text-muted small fw-semibold mb-1">
                    <i class="fas fa-key text-primary me-1"></i> Kode Akses Master
                </div>
                <div class="fw-bold font-mono-code fs-5 text-primary">{{ $akses ?? '123' }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Otorisasi penuh sistem</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-tile">
                <div class="text-muted small fw-semibold mb-1">
                    <i class="fas fa-user-check text-success me-1"></i> Level Akses
                </div>
                <div class="fw-bold font-mono-code fs-5 text-success">{{ strtoupper(Auth::user()->access_code ?? 'MASTER') }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Sesi administrator aktif</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-tile">
                <div class="text-muted small fw-semibold mb-1">
                    <i class="fas fa-server text-info me-1"></i> Status Layanan
                </div>
                <div class="fw-bold font-mono-code fs-5 text-info">ONLINE</div>
                <div class="text-muted" style="font-size: 0.72rem;">Aplikasi &amp; database berjalan</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi-tile">
                <div class="text-muted small fw-semibold mb-1">
                    <i class="fas fa-clock text-warning me-1"></i> Waktu Server
                </div>
                <div class="fw-bold font-mono-code fs-5 text-warning">{{ date('H:i') }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">{{ date('d M Y') }}</div>
            </div>
        </div>
    </div>

    <!-- 3. KARTU RINGKASAN & AKSES MODUL -->
    <div class="ent-card mb-4">
        <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-th-large text-primary"></i>
                <div>
                    <h6 class="mb-0 fw-bold">Ringkasan Modul &amp; Otoritas Master</h6>
                    <small class="text-muted" style="font-size: 0.72rem;">Panel kendali utama untuk pengelolaan data dan konfigurasi sistem</small>
                </div>
            </div>
            <span class="ent-badge" style="background: rgba(79, 70, 229, 0.14); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.35);">
                MASTER ACCESS
            </span>
        </div>

        <div class="card-body p-0 ent-body-surface">
            <div class="ent-table-wrap">
                <table id="tableMasterModules" class="table table-custom align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 48px;">No</th>
                            <th>Nama Modul</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Akses</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center font-mono-code fw-bold">1</td>
                            <td class="fw-bold">Manajemen User &amp; Hak Akses</td>
                            <td>Pengelolaan akun pengguna, peran, dan kode otorisasi sistem</td>
                            <td class="text-center"><span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code px-2 py-1" style="font-size: 0.68rem;">{{ $akses ?? '123' }}</span></td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;"><i class="fas fa-check-circle me-1"></i>Aktif</span></td>
                        </tr>
                        <tr>
                            <td class="text-center font-mono-code fw-bold">2</td>
                            <td class="fw-bold">Konfigurasi &amp; Monitoring</td>
                            <td>Pengaturan layanan terintegrasi, notifikasi, dan pelaporan operasional</td>
                            <td class="text-center"><span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code px-2 py-1" style="font-size: 0.68rem;">{{ $akses ?? '123' }}</span></td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;"><i class="fas fa-check-circle me-1"></i>Aktif</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('base.js')
    <div class="modal fade" id="modal-menu" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="false">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content modal-ent-content">
                <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                    <button class="btn-close shadow-sm rounded-circle p-2"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="menu-menu"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
    <script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
@endsection
