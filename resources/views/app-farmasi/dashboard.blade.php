@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-emerald: #059669;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --ent-grid-border: rgba(99, 102, 241, 0.24);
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

    /* Hero Banner */
    .farm-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #065f46 100%);
        border: 1px solid rgba(52, 211, 153, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.24);
        position: relative;
        overflow: hidden;
        color: #ffffff;
    }

    .farm-hero-banner::before {
        content: '';
        position: absolute;
        top: -45%;
        right: -5%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(52, 211, 153, 0.24) 0%, transparent 70%);
        pointer-events: none;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    /* Card Surface */
    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        background-color: var(--ent-surface);
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.07);
        overflow: hidden;
    }

    .ent-card > .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    /* KPI Stat Card */
    .kpi-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--ent-surface);
        padding: 16px 18px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px -6px rgba(15, 23, 42, 0.15);
    }

    .kpi-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Quick Action Tile */
    .quick-action-btn {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 14px;
        background-color: rgba(79, 70, 229, 0.04);
        color: var(--bs-body-color);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.18s ease;
        font-weight: 600;
        font-size: 0.82rem;
    }

    .quick-action-btn:hover {
        background-color: rgba(79, 70, 229, 0.11);
        border-color: var(--ent-indigo);
        transform: translateY(-2px);
        color: var(--bs-body-color);
    }

    /* Table */
    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        --bs-table-bg: transparent;
        --bs-table-hover-bg: rgba(79, 70, 229, 0.06);
        --bs-table-color: var(--bs-body-color);
        --bs-table-border-color: var(--ent-grid-border);
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.08) !important;
        font-size: 0.71rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 11px 12px;
        border-bottom: 2px solid rgba(79, 70, 229, 0.35) !important;
    }

    .table-custom td {
        padding: 10px 12px;
        font-size: 0.82rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 3px 10px;
        font-weight: 700;
        font-size: 0.68rem;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
    }
</style>
@endsection

@section('content')
@php
    $omzetHariIni     = $omzetHariIni ?? 0;
    $transaksiHariIni = $transaksiHariIni ?? 0;
    $itemStokMenipis  = $itemStokMenipis ?? 0;
    $belumPostJurnal  = $belumPostJurnal ?? 0;
    $recentOrders     = $recentOrders ?? collect();
    $stokAlertList    = $stokAlertList ?? collect();
    $chartLabels      = $chartLabels ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $chartValues      = $chartValues ?? [0, 0, 0, 0, 0, 0, 0];
@endphp

<!-- 1. HERO BANNER FARMASI -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card farm-hero-banner border-0 p-1">
            <div class="card-body p-3 p-md-4 position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 62px; height: 62px;">
                            <i class="fas fa-capsules fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(52, 211, 153, 0.2); border: 1px solid rgba(52, 211, 153, 0.45); color: #6ee7b7;">
                                    <i class="fas fa-heartbeat me-1"></i> PHARMACY COMMAND CENTER
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">
                                    {{ Env('APP_LABEL', 'Innoventra Healthcare') }}
                                </span>
                            </div>
                            <h4 class="fw-bold mb-1 text-white" style="letter-spacing: -0.02em;">
                                Dashboard <span class="fw-normal" style="color: #cbd5e1;">Pelayanan &amp; Inventori Farmasi</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pantau penjualan resep, non-resep, racikan, stok gudang utama, serta status posting jurnal secara real-time.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center gap-3 px-3 py-2 text-start">
                            <div>
                                <div class="text-white-50" style="font-size: 0.68rem;">Tanggal Operasional</div>
                                <div class="fw-bold font-mono-code" style="font-size: 0.88rem;">
                                    <i class="fas fa-calendar-day me-1 text-info"></i> {{ date('d M Y') }}
                                </div>
                            </div>
                            <span class="badge bg-success rounded-pill px-2 py-1">ONLINE</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KARTU KPI RINGKASAN -->
<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between gap-3">
            <div>
                <div class="text-secondary fw-bold text-uppercase" style="font-size: 0.68rem;">Omzet Hari Ini</div>
                <div class="fw-bold fs-5 font-mono-code text-success mt-1">@currency($omzetHariIni)</div>
                <div class="text-muted" style="font-size: 0.72rem;">Resep &amp; Non-Resep</div>
            </div>
            <div class="kpi-icon-box bg-success bg-opacity-10 text-white">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between gap-3">
            <div>
                <div class="text-secondary fw-bold text-uppercase" style="font-size: 0.68rem;">Transaksi Hari Ini</div>
                <div class="fw-bold fs-5 font-mono-code text-primary mt-1">{{ number_format($transaksiHariIni) }} Nota</div>
                <div class="text-muted" style="font-size: 0.72rem;">Order terlayani hari ini</div>
            </div>
            <div class="kpi-icon-box bg-primary bg-opacity-10 text-white">
                <i class="fas fa-receipt"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between gap-3">
            <div>
                <div class="text-secondary fw-bold text-uppercase" style="font-size: 0.68rem;">Stok Menipis</div>
                <div class="fw-bold fs-5 font-mono-code text-warning mt-1">{{ number_format($itemStokMenipis) }} Item</div>
                <div class="text-muted" style="font-size: 0.72rem;">Gudang Utama (&le; 10)</div>
            </div>
            <div class="kpi-icon-box bg-warning bg-opacity-10 text-white">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between gap-3">
            <div>
                <div class="text-secondary fw-bold text-uppercase" style="font-size: 0.68rem;">Belum Post Jurnal</div>
                <div class="fw-bold fs-5 font-mono-code text-danger mt-1">{{ number_format($belumPostJurnal) }} Nota</div>
                <div class="text-muted" style="font-size: 0.72rem;">Menunggu validasi akun</div>
            </div>
            <div class="kpi-icon-box bg-danger bg-opacity-10 text-white">
                <i class="fas fa-book"></i>
            </div>
        </div>
    </div>
</div>

<!-- 3. GRAFIK PENJUALAN & PINTASAN CEPAT -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-chart-area text-primary"></i>
                    <h6 class="fw-bold mb-0">Tren Penjualan Farmasi (7 Hari Terakhir)</h6>
                </div>
                <span class="ent-badge bg-primary bg-opacity-10 text-white">REALTIME</span>
            </div>
            <div class="card-body p-3 p-md-4">
                <div style="height: 250px;">
                    <canvas id="farmSalesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
                <i class="fas fa-bolt text-warning"></i>
                <h6 class="fw-bold mb-0">Akses Cepat Layanan</h6>
            </div>
            <div class="card-body p-3 d-flex flex-column gap-2">
                <a href="{{ url()->current() }}" class="quick-action-btn">
                    <span class="kpi-icon-box bg-success bg-opacity-10 text-white" style="width: 36px; height: 36px;">
                        <i class="fas fa-cash-register"></i>
                    </span>
                    <div>
                        <div>Penjualan Non-Resep</div>
                        <small class="text-muted fw-normal">Transaksi obat bebas &amp; racikan</small>
                    </div>
                </a>

                <a href="{{ url()->current() }}" class="quick-action-btn">
                    <span class="kpi-icon-box bg-primary bg-opacity-10 text-white" style="width: 36px; height: 36px;">
                        <i class="fas fa-file-prescription"></i>
                    </span>
                    <div>
                        <div>Penjualan Dengan Resep</div>
                        <small class="text-muted fw-normal">Pelayanan resep dokter &amp; pasien</small>
                    </div>
                </a>

                <a href="{{ url()->current() }}" class="quick-action-btn">
                    <span class="kpi-icon-box bg-info bg-opacity-10 text-white" style="width: 36px; height: 36px;">
                        <i class="fas fa-print"></i>
                    </span>
                    <div>
                        <div>Cetak Nota &amp; Post Jurnal</div>
                        <small class="text-muted fw-normal">Rekonsiliasi &amp; posting akuntansi</small>
                    </div>
                </a>

                <a href="{{ url()->current() }}" class="quick-action-btn">
                    <span class="kpi-icon-box bg-warning bg-opacity-10 text-white" style="width: 36px; height: 36px;">
                        <i class="fas fa-boxes-stacked"></i>
                    </span>
                    <div>
                        <div>Monitoring Stok Gudang</div>
                        <small class="text-muted fw-normal">Cek saldo GDG-UTAMA &amp; mutasi</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 4. TRANSAKSI TERBARU & PERINGATAN STOK -->
<div class="row g-3">
    <div class="col-lg-8">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-clock-rotate-left text-primary"></i>
                    <h6 class="fw-bold mb-0">Transaksi Penjualan Terbaru</h6>
                </div>
                <span class="text-muted small">5 order terakhir</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>No. Nota</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Jurnal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $ord)
                                <tr>
                                    <td class="font-mono-code fw-bold text-primary">{{ $ord->farm_order_data_code }}</td>
                                    <td class="font-mono-code">{{ $ord->farm_order_data_date ?? $ord->created_at }}</td>
                                    <td>
                                        <span class="ent-badge bg-primary bg-opacity-10 text-white">
                                            {{ $ord->farm_order_data_type ?? 'FARMASI' }}
                                        </span>
                                    </td>
                                    <td class="text-end font-mono-code fw-bold">@currency($ord->total_nominal ?? 0)</td>
                                    <td class="text-center">
                                        @if (!empty($ord->is_posted_jurnal))
                                            <span class="ent-badge bg-success bg-opacity-10 text-white">Posted</span>
                                        @else
                                            <span class="ent-badge bg-warning bg-opacity-10 text-white">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada data transaksi penjualan farmasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ent-card h-100">
            <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-bell text-danger"></i>
                    <h6 class="fw-bold mb-0">Peringatan Stok Minimum</h6>
                </div>
                <span class="ent-badge bg-danger bg-opacity-10 text-white">ALERT</span>
            </div>
            <div class="card-body p-3">
                @forelse ($stokAlertList as $item)
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <div>
                            <div class="fw-bold small">{{ $item->farm_data_obat_name }}</div>
                            <div class="text-muted font-mono-code" style="font-size: 0.7rem;">{{ $item->farm_data_obat_code }}</div>
                        </div>
                        <span class="ent-badge bg-danger text-white font-mono-code">
                            Sisa: {{ (int) ($item->stok_katalog ?? 0) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        <i class="fas fa-check-circle text-success fa-2x mb-2 d-block"></i>
                        Semua stok obat di gudang utama dalam batas aman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('farmSalesChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Omzet Penjualan (Rp)',
                    data: @json($chartValues),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.14)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(99, 102, 241, 0.12)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection
