@extends('layouts.layouts')

@section('base.css')
<link href="{{ asset('vendors/glightbox/glightbox.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    /* =========================================
       MODERN ENTERPRISE UI STYLES (HRM PROFILE)
       (ADAPTIVE LIGHT & DARK MODE BOOTSTRAP 5)
       ========================================= */
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.14);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --ent-purple: #7c3aed;
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark,
    body.dark-mode {
        --ent-surface: #0f172a;
        --ent-grid-border: rgba(148, 163, 184, 0.16);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1rem;
    }

    /* Skala Font Standar: fs-2 (default), fs-1, fs--1, fs--2 */
    .fs-2 { font-size: 1rem !important; line-height: 1.55; }
    .fs-1 { font-size: 1.15rem !important; line-height: 1.4; }
    .fs--1 { font-size: 0.875rem !important; line-height: 1.5; }
    .fs--2 { font-size: 0.75rem !important; line-height: 1.4; }

    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        transition: background-color 0.25s ease, border-color 0.25s ease;
    }

    .ent-card>.card-header { border-bottom: 1px solid var(--ent-grid-border) !important; }

    .ent-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px 14px 0 0;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 9999px;
        color: #f8fafc;
    }

    .ent-edit-inline-btn {
        height: 28px;
        padding: 0 11px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        white-space: nowrap;
    }

    /* Filter Vertikal (Desktop) & Responsif (Mobile) */
    .ent-filter-stack {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 224px;
    }

    .ent-filter-row {
        display: grid;
        grid-template-columns: 1.35fr 0.85fr;
        gap: 6px;
    }

    .ent-filter-select {
        background-color: rgba(15, 23, 42, 0.56) !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        font-size: 0.8rem !important;
        font-weight: 600;
        height: 32px !important;
        padding: 0 24px 0 9px !important;
        line-height: 30px !important;
    }

    .ent-filter-select option {
        background-color: #0f172a;
        color: #ffffff;
    }

    .ent-filter-submit {
        height: 32px;
        width: 100%;
        border-radius: 8px;
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    @media (max-width: 575.98px) {
        .ent-filter-stack {
            min-width: 0;
            width: 100%;
        }
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        letter-spacing: 0.03em;
    }

    .profile-avatar-vibrant {
        width: 102px;
        height: 102px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.75);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.28);
        object-fit: cover;
        object-position: center top;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
    }

    .ent-btn:hover { transform: translateY(-1px); }

    .ent-stat-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 14px 16px;
        background-color: rgba(79, 70, 229, 0.03);
        height: 100%;
    }

    .ent-sub-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        background-color: rgba(79, 70, 229, 0.025);
    }

    .ent-empty-box {
        border: 1px dashed rgba(99, 102, 241, 0.35);
        border-radius: 12px;
        padding: 18px 14px;
        text-align: center;
        background-color: rgba(79, 70, 229, 0.03);
    }

    .ent-section-head {
        background-color: rgba(79, 70, 229, 0.04);
        border-bottom: 1px solid var(--ent-grid-border);
    }

    .icon-badge {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
        color: #ffffff;
    }

    .icon-indigo { background: linear-gradient(135deg, #4f46e5, #4338ca); }
    .icon-emerald { background: linear-gradient(135deg, #059669, #047857); }
    .icon-sky { background: linear-gradient(135deg, #0284c7, #0369a1); }
    .icon-amber { background: linear-gradient(135deg, #d97706, #b45309); }
    .icon-rose { background: linear-gradient(135deg, #e11d48, #be123c); }
    .icon-purple { background: linear-gradient(135deg, #7c3aed, #5b21b6); }

    .progress-bar-indigo { background: linear-gradient(90deg, #4f46e5, #6366f1); }
    .progress-bar-emerald { background: linear-gradient(90deg, #059669, #10b981); }
    .progress-bar-amber { background: linear-gradient(90deg, #d97706, #f59e0b); }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.08) !important;
        color: var(--bs-body-color) !important;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        padding: 10px 12px;
        letter-spacing: 0.04em;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td { background-color: rgba(79, 70, 229, 0.05) !important; }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 11px 12px;
        vertical-align: middle;
    }

    .att-mobile-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 14px;
        background-color: rgba(79, 70, 229, 0.02);
    }

    .gallery-img-vibrant {
        width: 100%;
        height: 88px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid var(--ent-grid-border);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .gallery-img-vibrant:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.16);
    }

    .ent-mono { font-family: 'JetBrains Mono', monospace; }
</style>
@endsection

@section('content')
@php
    $user          = Auth::user();
    $namaPegawai   = $pegawai->hrm_m_pegawai_name ?? ($user->fullname ?? $user->name ?? 'Pegawai');
    $jabatan       = $pegawai->hrm_master_position_name ?? 'Senior Software Engineer';
    $departemen    = $pegawai->hrm_departemen_name ?? 'Divisi Teknologi Informasi';
    $pegawaiCode   = $pegawaiCode ?? ($pegawai->hrm_m_pegawai_code ?? ($user->access_code ?? 'EMP-2025-001'));
    $fotoUrl       = $fotoUrl ?? asset('asset/img/team/4.jpg');
    $alamatPegawai = $pegawai->hrm_m_pegawai_address ?? 'Jakarta, Indonesia';
    $emailPegawai  = $pegawai->hrm_m_pegawai_email ?? ($user->email ?? 'user@company.com');
    $deskripsi     = $pegawai->hrm_m_pegawai_desc ?? 'Dedicated Full Stack Developer dengan pengalaman pengelolaan infrastruktur cloud, aplikasi web skala besar, serta integrasi sistem enterprise.';

    $bulanAktif    = sprintf('%02d', (int) ($bulan ?? date('m')));
    $tahunAktif    = (int) ($tahun ?? date('Y'));
    $namaBulanMap  = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];
    $labelPeriode  = ($namaBulanMap[$bulanAktif] ?? $bulanAktif) . ' ' . $tahunAktif;

    $rekap         = $rekapAbsensi ?? [
        'hadir' => 0, 'terlambat' => 0, 'dinas_luar' => 0,
        'izin' => 0, 'sakit' => 0, 'cuti' => 0, 'alpa' => 0,
        'jam_lembur' => 0, 'total_hari' => 0, 'persen' => 0,
    ];
    $totalHariReal = (int) ($rekap['total_hari'] ?? 0);
    $totalHari     = max(1, $totalHariReal);
    $hadirEfektif  = (int) ($rekap['hadir'] ?? 0) + (int) ($rekap['dinas_luar'] ?? 0);
    $terlambatHari = (int) ($rekap['terlambat'] ?? 0);
    $izinCutiSakit = (int) ($rekap['izin'] ?? 0) + (int) ($rekap['sakit'] ?? 0) + (int) ($rekap['cuti'] ?? 0);
    $alpaHari      = (int) ($rekap['alpa'] ?? 0);
    $jatahCuti     = $jatahCutiTahunan ?? 12;
    $sisaCutiVal   = $sisaCuti ?? 8;
    $skorKpiVal    = $skorKpi ?? 0;

    $pengalamanCol = collect($pengalamanList ?? []);
    $pendidikanCol = collect($pendidikanList ?? []);
@endphp

<!-- Header Card Profile -->
<div class="ent-card mb-4 fs-2">
    <div class="ent-hero-banner p-4 p-md-5">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-auto text-center text-sm-start mx-auto mx-sm-0">
                <img class="profile-avatar-vibrant" src="{{ $fotoUrl }}" alt="{{ $namaPegawai }}"
                    onerror="this.src='{{ asset('asset/img/team/4.jpg') }}'" />
            </div>
            <div class="col-sm text-center text-sm-start">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2 mb-1">
                    <h4 class="mb-0 fw-bold text-white" style="letter-spacing: -0.02em;">{{ $namaPegawai }}</h4>
                    <span class="ent-badge fs--2" style="background: rgba(16, 185, 129, 0.18); border: 1px solid rgba(16, 185, 129, 0.35); color: #6ee7b7;">
                        <i class="fas fa-check-circle me-1"></i>Verified Staff
                    </span>
                    <button class="btn ent-btn ent-edit-inline-btn btn-light text-primary shadow-sm border-0"
                        type="button" data-bs-toggle="modal" data-bs-target="#modal-hrm"
                        id="button-update-desc-pegawai" data-code="{{ $pegawaiCode }}">
                        <i class="fas fa-edit"></i>
                        <span>Edit Profil</span>
                    </button>
                </div>
                <p class="fw-medium fs--1 mb-2" style="color: #cbd5e1;">{{ $jabatan }} &bull; {{ $departemen }}</p>
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2 fs--2">
                    <span class="ent-glass-pill px-3 py-1 ent-mono">
                        <i class="fas fa-id-card me-1 text-info"></i> {{ $pegawaiCode }}
                    </span>
                    <span class="ent-glass-pill px-3 py-1">
                        <i class="fas fa-map-marker-alt me-1 text-warning"></i> {{ $alamatPegawai }}
                    </span>
                    <span class="ent-glass-pill px-3 py-1">
                        <i class="fas fa-envelope me-1 text-info"></i> {{ $emailPegawai }}
                    </span>
                </div>
            </div>

            <!-- Filter Periode Vertikal (Atas ke Bawah) -->
            <div class="col-12 col-xl-auto pt-2 pt-xl-0">
                <form method="GET" class="ent-filter-stack mb-0">
                    <div class="ent-filter-row">
                        <select name="bulan" class="form-select ent-filter-select" aria-label="Pilih Bulan">
                            @foreach($namaBulanMap as $mm => $labelBulan)
                                <option value="{{ $mm }}" {{ $mm == $bulanAktif ? 'selected' : '' }}>{{ $labelBulan }}</option>
                            @endforeach
                        </select>
                        <select name="tahun" class="form-select ent-filter-select ent-mono" aria-label="Pilih Tahun">
                            @for($y = date('Y') + 1; $y >= date('Y') - 4; $y--)
                                <option value="{{ $y }}" {{ $y == $tahunAktif ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary ent-btn ent-filter-submit border-0" title="Terapkan Periode">
                        <i class="fas fa-sync-alt"></i>
                        <span>Terapkan</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="card-body p-3 p-md-4">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-primary">
                    <div class="fw-bold text-uppercase text-primary fs--2" style="letter-spacing: 0.04em;">Skor KPI ({{ $bulanAktif }}/{{ $tahunAktif }})</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-primary ent-mono">{{ $skorKpiVal }}<span class="fs--2 opacity-75 fw-normal">/100</span></span>
                        <span class="ent-badge fs--2" style="background: rgba(79, 70, 229, 0.12); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.22);">
                            {{ isset($kpiList) && $kpiList->count() > 0 ? $kpiList->count() . ' KPI' : 'Evaluasi' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-success">
                    <div class="fw-bold text-uppercase text-success fs--2" style="letter-spacing: 0.04em;">Kehadiran ({{ $bulanAktif }}/{{ $tahunAktif }})</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-success ent-mono">{{ $rekap['persen'] }}%</span>
                        <span class="ent-badge fs--2" style="background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.25);">
                            {{ $hadirEfektif + $terlambatHari }}/{{ $totalHariReal }} Hari
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-info">
                    <div class="fw-bold text-uppercase text-info fs--2" style="letter-spacing: 0.04em;">Keterlambatan</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-info ent-mono">{{ $terlambatHari }} <span class="fs--2 opacity-75 fw-normal">Kali</span></span>
                        <span class="ent-badge fs--2" style="background: rgba(2, 132, 199, 0.12); color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.25);">
                            Lembur {{ $rekap['jam_lembur'] ?? 0 }}h
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="ent-stat-box border-start border-2 border-warning">
                    <div class="fw-bold text-uppercase text-warning fs--2" style="letter-spacing: 0.04em;">Sisa Cuti Annual</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="fs-1 fw-bold text-warning ent-mono">{{ $sisaCutiVal }} <span class="fs--2 opacity-75 fw-normal">Hari</span></span>
                        <span class="ent-badge fs--2" style="background: rgba(245, 158, 11, 0.12); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.25);">dari {{ $jatahCuti }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3 fs-2">
    <!-- Kolom Utama -->
    <div class="col-lg-8">

        <!-- Card Penilaian KPI -->
        <div class="ent-card mb-3">
            <div class="p-3 px-4 ent-section-head d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-badge icon-indigo"><i class="fas fa-chart-bar"></i></div>
                    <h6 class="mb-0 fw-bold fs-1">Penilaian Kinerja KPI</h6>
                </div>
                <span class="ent-badge fs--2" style="background: rgba(79, 70, 229, 0.12); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.22);">{{ $departemen }}</span>
            </div>
            <div class="card-body p-4">
                @if(isset($kpiList) && $kpiList->isNotEmpty())
                    <div class="mb-4">
                        @foreach($kpiList as $idx => $kpi)
                            @php
                                $bobot = (float) ($kpi->hrm_kpi_master_bobot ?? 0);
                                $barClass = $idx % 3 === 0 ? 'progress-bar-indigo' : ($idx % 3 === 1 ? 'progress-bar-emerald' : 'progress-bar-amber');
                                $borderClass = $idx % 3 === 0 ? 'border-primary' : ($idx % 3 === 1 ? 'border-success' : 'border-warning');
                                $textClass = $idx % 3 === 0 ? 'text-primary' : ($idx % 3 === 1 ? 'text-success' : 'text-warning');
                            @endphp
                            <div class="p-3 mb-3 ent-sub-box border-start border-2 {{ $borderClass }}">
                                <div class="d-flex justify-content-between fs-2 mb-2 gap-2">
                                    <span class="fw-bold">
                                        <i class="fas fa-tasks {{ $textClass }} me-2"></i>{{ $kpi->hrm_kpi_master_name }}
                                        <small class="text-muted ent-mono">(Target: {{ $kpi->hrm_kpi_master_target ?? '-' }})</small>
                                    </span>
                                    <span class="fw-bold {{ $textClass }} ent-mono fs-1">{{ $bobot }}%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 8px; background-color: rgba(79, 70, 229, 0.12);">
                                    <div class="progress-bar {{ $barClass }} rounded-pill" style="width: {{ min(100, $bobot) }}%" role="progressbar"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="ent-empty-box mb-4">
                        <div class="fw-bold fs--1 mb-1">Belum ada indikator KPI Master untuk departemen ini</div>
                        <div class="fs--2 opacity-75">Silakan atur Master KPI departemen agar penilaian kinerja tampil otomatis.</div>
                    </div>
                @endif

                <!-- Catatan Atasan -->
                <div class="p-3 rounded-3" style="background: rgba(2, 132, 199, 0.06); border: 1px solid rgba(2, 132, 199, 0.18);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="ent-badge fs--2" style="background: rgba(2, 132, 199, 0.14); color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.24);">Catatan Kinerja Atasan</span>
                        <span class="opacity-75 fs--2">&bull; Evaluasi {{ $labelPeriode }}</span>
                    </div>
                    <p class="fs--1 opacity-75 mb-0" style="line-height: 1.6;">
                        "Kinerja pegawai tercatat pada periode {{ $labelPeriode }} dengan tingkat kehadiran {{ $rekap['persen'] }}% dan akumulasi lembur {{ $rekap['jam_lembur'] ?? 0 }} jam."
                    </p>
                </div>
            </div>
        </div>

        <!-- Card Rekap Kehadiran (Responsive Mobile + Desktop) -->
        <div class="ent-card mb-3">
            <div class="p-3 px-4 ent-section-head d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-badge icon-emerald"><i class="fas fa-calendar-check"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-1">Rekapitulasi Kehadiran &amp; Presensi ({{ $bulanAktif }}/{{ $tahunAktif }})</h6>
                        <small class="opacity-75 fs--2">{{ $labelPeriode }} &bull; Total {{ $totalHariReal }} hari tercatat</small>
                    </div>
                </div>
                <span class="ent-badge fs--2" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                    {{ $rekap['persen'] }}% Efektif
                </span>
            </div>

            <div class="card-body p-3 p-md-4">
                @php
                    $rowsRekap = [
                        [
                            'label' => 'Hadir / Dinas Luar',
                            'icon'  => 'fas fa-check',
                            'count' => $hadirEfektif,
                            'pct'   => round(($hadirEfektif / $totalHari) * 100, 1),
                            'bg'    => 'rgba(16, 185, 129, 0.12)',
                            'color' => '#10b981',
                            'bar'   => 'bg-success',
                            'badge' => 'Tercatat',
                            'badgeClass' => 'bg-success text-white',
                        ],
                        [
                            'label' => 'Terlambat Masuk',
                            'icon'  => 'fas fa-clock',
                            'count' => $terlambatHari,
                            'pct'   => round(($terlambatHari / $totalHari) * 100, 1),
                            'bg'    => 'rgba(2, 132, 199, 0.12)',
                            'color' => '#0284c7',
                            'bar'   => 'bg-info',
                            'badge' => $terlambatHari === 0 ? 'Nihil' : 'Perlu Perhatian',
                            'badgeClass' => 'bg-info text-white',
                        ],
                        [
                            'label' => 'Izin / Sakit / Cuti',
                            'icon'  => 'fas fa-umbrella-beach',
                            'count' => $izinCutiSakit,
                            'pct'   => round(($izinCutiSakit / $totalHari) * 100, 1),
                            'bg'    => 'rgba(245, 158, 11, 0.12)',
                            'color' => '#d97706',
                            'bar'   => 'bg-warning',
                            'badge' => 'Resmi',
                            'badgeClass' => 'bg-warning text-dark',
                        ],
                        [
                            'label' => 'Tanpa Keterangan (Alpa)',
                            'icon'  => 'fas fa-times',
                            'count' => $alpaHari,
                            'pct'   => round(($alpaHari / $totalHari) * 100, 1),
                            'bg'    => 'rgba(225, 29, 72, 0.12)',
                            'color' => '#e11d48',
                            'bar'   => 'bg-danger',
                            'badge' => $alpaHari === 0 ? 'Nihil' : 'Alpa',
                            'badgeClass' => 'bg-secondary text-white',
                        ],
                    ];
                @endphp

                <!-- Desktop Table -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle table-custom">
                        <thead>
                            <tr class="fs--2">
                                <th>Status Kehadiran</th>
                                <th class="text-center">Jumlah Hari</th>
                                <th style="width: 28%;">Proporsi</th>
                                <th class="text-end">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="fs-2">
                            @foreach($rowsRekap as $row)
                                <tr>
                                    <td>
                                        <span class="ent-badge fs--2 me-2" style="background: {{ $row['bg'] }}; color: {{ $row['color'] }};">
                                            <i class="{{ $row['icon'] }}"></i>
                                        </span>
                                        <strong>{{ $row['label'] }}</strong>
                                    </td>
                                    <td class="text-center fw-bold ent-mono">{{ $row['count'] }} Hari</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1 rounded-pill" style="height: 7px;">
                                                <div class="progress-bar {{ $row['bar'] }}" style="width: {{ min(100, $row['pct']) }}%"></div>
                                            </div>
                                            <span class="ent-mono fs--2 fw-bold" style="min-width: 46px; text-align: right;">{{ $row['pct'] }}%</span>
                                        </div>
                                    </td>
                                    <td class="text-end"><span class="badge {{ $row['badgeClass'] }} fs--2">{{ $row['badge'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="d-md-none d-flex flex-column gap-2">
                    @foreach($rowsRekap as $row)
                        <div class="att-mobile-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ent-badge fs--2" style="background: {{ $row['bg'] }}; color: {{ $row['color'] }};">
                                        <i class="{{ $row['icon'] }}"></i>
                                    </span>
                                    <span class="fw-bold fs--1">{{ $row['label'] }}</span>
                                </div>
                                <span class="badge {{ $row['badgeClass'] }} fs--2">{{ $row['badge'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center fs--2 mb-1">
                                <span class="opacity-75">Jumlah Hari</span>
                                <span class="fw-bold ent-mono">{{ $row['count'] }} Hari ({{ $row['pct'] }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 6px;">
                                <div class="progress-bar {{ $row['bar'] }}" style="width: {{ min(100, $row['pct']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Deskripsi Pegawai Card -->
        <div class="ent-card mb-3">
            <div class="p-3 px-4 ent-section-head d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-badge icon-sky"><i class="fas fa-user-tag"></i></div>
                    <h6 class="mb-0 fw-bold fs-1">Deskripsi &amp; Profil Singkat</h6>
                </div>
            </div>
            <div class="card-body p-4">
                <p class="fs-2 opacity-75 mb-0" style="line-height: 1.65;">{{ $deskripsi }}</p>
            </div>
        </div>

        <!-- Galeri Foto Card -->
        <div class="ent-card">
            <div class="p-3 px-4 ent-section-head d-flex align-items-center gap-2">
                <div class="icon-badge icon-rose"><i class="fas fa-images"></i></div>
                <h6 class="mb-0 fw-bold fs-1">Dokumentasi &amp; Galeri Kegiatan</h6>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="row g-2">
                    <div class="col-6 col-sm-3">
                        <a class="glightbox" href="{{ asset('asset/img/generic/4.jpg') }}">
                            <img class="gallery-img-vibrant" src="{{ asset('asset/img/generic/4.jpg') }}" alt="Gallery" />
                        </a>
                    </div>
                    <div class="col-6 col-sm-3">
                        <a class="glightbox" href="{{ asset('asset/img/generic/5.jpg') }}">
                            <img class="gallery-img-vibrant" src="{{ asset('asset/img/generic/5.jpg') }}" alt="Gallery" />
                        </a>
                    </div>
                    <div class="col-6 col-sm-3">
                        <a class="glightbox" href="{{ asset('asset/img/gallery/4.jpg') }}">
                            <img class="gallery-img-vibrant" src="{{ asset('asset/img/gallery/4.jpg') }}" alt="Gallery" />
                        </a>
                    </div>
                    <div class="col-6 col-sm-3">
                        <a class="glightbox" href="{{ asset('asset/img/gallery/5.jpg') }}">
                            <img class="gallery-img-vibrant" src="{{ asset('asset/img/gallery/5.jpg') }}" alt="Gallery" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan / Sidebar -->
    <div class="col-lg-4">
        <div class="sticky-sidebar">

            <!-- Pengalaman Kerja Card (Wajib diisi jika kosong, tanpa data default) -->
            <div class="ent-card mb-3">
                <div class="p-3 px-4 ent-section-head d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-badge icon-purple"><i class="fas fa-briefcase"></i></div>
                        <h6 class="mb-0 fw-bold fs-1">Pengalaman Kerja</h6>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary ent-btn" data-bs-toggle="modal" data-bs-target="#modalPengalaman" title="Tambah Pengalaman">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="card-body p-3 fs-2">
                    @forelse($pengalamanCol as $exp)
                        <div class="p-3 mb-2 ent-sub-box border-start border-2 border-primary d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-bold">{{ $exp->posisi }}</div>
                                <div class="text-primary fw-semibold fs--1">
                                    {{ $exp->perusahaan }}
                                    @if(!empty($exp->lokasi))<span class="text-muted"> &bull; {{ $exp->lokasi }}</span>@endif
                                </div>
                                <span class="opacity-75 ent-mono fs--2 d-block mt-1">
                                    <i class="far fa-clock me-1"></i>{{ $exp->tahun_mulai }} - {{ $exp->is_current ? 'Sekarang' : ($exp->tahun_selesai ?? '-') }}
                                </span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-del-exp" data-id="{{ $exp->id_hrm_pegawai_pengalaman }}" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    @empty
                        <div class="ent-empty-box">
                            <span class="ent-badge fs--2 mb-2" style="background: rgba(225, 29, 72, 0.14); color: #e11d48;">Wajib Diisi</span>
                            <div class="fw-bold fs--1 mb-1">Pengalaman kerja belum diisi</div>
                            <div class="fs--2 opacity-75 mb-3">Tambahkan riwayat pekerjaan sebelumnya untuk melengkapi profil.</div>
                            <button type="button" class="btn btn-sm btn-primary ent-btn px-3" data-bs-toggle="modal" data-bs-target="#modalPengalaman">
                                <i class="fas fa-plus me-1"></i>Isi Pengalaman Kerja
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pendidikan Card (Wajib diisi jika kosong, tanpa data default) -->
            <div class="ent-card mb-3">
                <div class="p-3 px-4 ent-section-head d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-badge icon-amber"><i class="fas fa-graduation-cap"></i></div>
                        <h6 class="mb-0 fw-bold fs-1">Riwayat Pendidikan</h6>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-warning ent-btn" data-bs-toggle="modal" data-bs-target="#modalPendidikan" title="Tambah Pendidikan">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="card-body p-3 fs-2">
                    @forelse($pendidikanCol as $edu)
                        <div class="p-3 mb-2 ent-sub-box border-start border-2 border-warning d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-bold">{{ $edu->institusi }}</div>
                                <div class="opacity-75 fs--1">
                                    {{ $edu->jenjang_jurusan }}
                                    @if(!empty($edu->nilai_ipk))<span class="ent-mono"> &bull; IPK: {{ $edu->nilai_ipk }}</span>@endif
                                </div>
                                <span class="text-warning fw-bold ent-mono fs--2 d-block mt-1">{{ $edu->tahun_mulai }} - {{ $edu->tahun_selesai ?? '-' }}</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-del-edu" data-id="{{ $edu->id_hrm_pegawai_pendidikan }}" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    @empty
                        <div class="ent-empty-box">
                            <span class="ent-badge fs--2 mb-2" style="background: rgba(225, 29, 72, 0.14); color: #e11d48;">Wajib Diisi</span>
                            <div class="fw-bold fs--1 mb-1">Riwayat pendidikan belum diisi</div>
                            <div class="fs--2 opacity-75 mb-3">Tambahkan pendidikan terakhir untuk melengkapi profil.</div>
                            <button type="button" class="btn btn-sm btn-warning text-dark ent-btn px-3" data-bs-toggle="modal" data-bs-target="#modalPendidikan">
                                <i class="fas fa-plus me-1"></i>Isi Riwayat Pendidikan
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Log Aktivitas Card -->
            <div class="ent-card">
                <div class="p-3 px-4 ent-section-head d-flex align-items-center gap-2">
                    <div class="icon-badge icon-sky"><i class="fas fa-history"></i></div>
                    <h6 class="mb-0 fw-bold fs-1">Log Aktivitas Terbaru</h6>
                </div>
                <div class="card-body p-3 fs-2">
                    @forelse($aktivitas ?? collect() as $act)
                        <div class="d-flex align-items-start gap-2 mb-2 pb-2" style="border-bottom: 1px solid var(--ent-grid-border);">
                            <span class="ent-badge fs--2 mt-1" style="background: {{ $act['bg'] }}; color: {{ $act['color'] }};"><i class="{{ $act['icon'] }}"></i></span>
                            <div class="opacity-75 fs--1">
                                <strong class="ent-mono">{{ $act['tanggal'] }}:</strong> {{ $act['teks'] }}
                            </div>
                        </div>
                    @empty
                        <div class="text-muted fs--1">Belum ada log aktivitas cuti/izin atau lembur terbaru.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('base.js')
<div class="modal fade" id="modal-hrm" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content ent-card border-0 shadow-lg overflow-hidden position-relative fs-2">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button type="button" class="btn-close btn-close-white bg-dark bg-opacity-50 p-2 rounded-circle" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-hrm"></div>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengalaman Kerja -->
<div class="modal fade" id="modalPengalaman" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formPengalaman" class="modal-content ent-card border-0">
            @csrf
            <input type="hidden" name="pegawai_code" value="{{ $pegawaiCode }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Pengalaman Kerja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body fs--1">
                <div class="mb-2"><label class="form-label fw-bold">Posisi <span class="text-danger">*</span></label><input type="text" name="posisi" class="form-control" required></div>
                <div class="mb-2"><label class="form-label fw-bold">Perusahaan <span class="text-danger">*</span></label><input type="text" name="perusahaan" class="form-control" required></div>
                <div class="mb-2"><label class="form-label fw-bold">Lokasi</label><input type="text" name="lokasi" class="form-control"></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label fw-bold">Tahun Mulai <span class="text-danger">*</span></label><input type="text" name="tahun_mulai" class="form-control" placeholder="2021" required></div>
                    <div class="col-6"><label class="form-label fw-bold">Tahun Selesai</label><input type="text" name="tahun_selesai" id="expTahunSelesai" class="form-control" placeholder="2024"></div>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_current" value="1" id="expCurrent">
                    <label class="form-check-label" for="expCurrent">Masih bekerja di sini</label>
                </div>
                <div><label class="form-label fw-bold">Deskripsi</label><textarea name="deskripsi" rows="2" class="form-control"></textarea></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Riwayat Pendidikan -->
<div class="modal fade" id="modalPendidikan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formPendidikan" class="modal-content ent-card border-0">
            @csrf
            <input type="hidden" name="pegawai_code" value="{{ $pegawaiCode }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Riwayat Pendidikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body fs--1">
                <div class="mb-2"><label class="form-label fw-bold">Institusi <span class="text-danger">*</span></label><input type="text" name="institusi" class="form-control" required></div>
                <div class="mb-2"><label class="form-label fw-bold">Jenjang &amp; Jurusan <span class="text-danger">*</span></label><input type="text" name="jenjang_jurusan" class="form-control" placeholder="S1 Teknik Informatika" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label fw-bold">Tahun Mulai <span class="text-danger">*</span></label><input type="text" name="tahun_mulai" class="form-control" placeholder="2014" required></div>
                    <div class="col-6"><label class="form-label fw-bold">Tahun Selesai</label><input type="text" name="tahun_selesai" class="form-control" placeholder="2018"></div>
                </div>
                <div><label class="form-label fw-bold">Nilai / IPK</label><input type="text" name="nilai_ipk" class="form-control" placeholder="3.75"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('vendors/glightbox/glightbox.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const CSRF_PERSONAL = "{{ csrf_token() }}";
    const ROUTE_PARAMS  = { akses: "{{ $akses }}", id: "{{ $code ?? request()->route('id') }}" };

    const URL_UPDATE_DESC = "{{ route('personal_data_update_desc', ['akses' => $akses, 'id' => $code ?? request()->route('id')]) }}";
    const URL_EXP_STORE   = "{{ route('personal_pengalaman_store', ['akses' => $akses, 'id' => $code ?? request()->route('id')]) }}";
    const URL_EXP_DELETE  = "{{ route('personal_pengalaman_delete', ['akses' => $akses, 'id' => $code ?? request()->route('id')]) }}";
    const URL_EDU_STORE   = "{{ route('personal_pendidikan_store', ['akses' => $akses, 'id' => $code ?? request()->route('id')]) }}";
    const URL_EDU_DELETE  = "{{ route('personal_pendidikan_delete', ['akses' => $akses, 'id' => $code ?? request()->route('id')]) }}";

    $(document).ready(function() {
        if (typeof GLightbox !== 'undefined') {
            GLightbox({ selector: '.glightbox' });
        }
    });

    $('#expCurrent').on('change', function() {
        const checked = $(this).is(':checked');
        $('#expTahunSelesai').prop('disabled', checked).val(checked ? 'Sekarang' : '');
    });

    $(document).on("click", "#button-update-desc-pegawai", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-hrm').html(
            '<div class="p-5 text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 opacity-75 fs--1 mb-0">Memuat data pegawai...</p></div>'
        );
        $.ajax({
            url: URL_UPDATE_DESC,
            type: "POST",
            cache: false,
            data: { "_token": CSRF_PERSONAL, "code": code },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-hrm').html(data);
        }).fail(function() {
            $('#menu-hrm').html('<div class="p-4 text-center text-danger fs--1">Gagal memuat data.</div>');
        });
    });

    $('#formPengalaman').on('submit', function(e) {
        e.preventDefault();
        $.post(URL_EXP_STORE, $(this).serialize())
            .done(function(r) {
                if (r.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: r.message, timer: 1200, showConfirmButton: false })
                        .then(() => location.reload());
                }
            })
            .fail(function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menyimpan pengalaman.' });
            });
    });

    $(document).on('click', '.btn-del-exp', function() {
        const id = $(this).data('id');
        Swal.fire({ title: 'Hapus pengalaman kerja ini?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, Hapus' })
            .then(res => {
                if (!res.isConfirmed) return;
                $.post(URL_EXP_DELETE, { _token: CSRF_PERSONAL, id })
                    .done(r => { if (r.success) location.reload(); });
            });
    });

    $('#formPendidikan').on('submit', function(e) {
        e.preventDefault();
        $.post(URL_EDU_STORE, $(this).serialize())
            .done(function(r) {
                if (r.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: r.message, timer: 1200, showConfirmButton: false })
                        .then(() => location.reload());
                }
            })
            .fail(function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menyimpan pendidikan.' });
            });
    });

    $(document).on('click', '.btn-del-edu', function() {
        const id = $(this).data('id');
        Swal.fire({ title: 'Hapus riwayat pendidikan ini?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, Hapus' })
            .then(res => {
                if (!res.isConfirmed) return;
                $.post(URL_EDU_DELETE, { _token: CSRF_PERSONAL, id })
                    .done(r => { if (r.success) location.reload(); });
            });
    });
</script>
@endsection
