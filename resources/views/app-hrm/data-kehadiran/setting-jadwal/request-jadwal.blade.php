@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.14);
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

    .fs-2 {
        font-size: 1rem !important;
        line-height: 1.55;
    }

    .fs-1 {
        font-size: 1.15rem !important;
        line-height: 1.4;
    }

    .fs--1 {
        font-size: 0.875rem !important;
        line-height: 1.5;
    }

    .fs--2 {
        font-size: 0.75rem !important;
        line-height: 1.4;
    }

    .ent-mono {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        transition: background-color 0.25s ease, border-color 0.25s ease;
    }

    .ent-card>.card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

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

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        letter-spacing: 0.03em;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
    }

    .ent-btn:hover {
        transform: translateY(-1px);
    }

    .ent-stat-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 14px 16px;
        background-color: rgba(79, 70, 229, 0.03);
        height: 100%;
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

    .icon-indigo {
        background: linear-gradient(135deg, #4f46e5, #4338ca);
    }

    .icon-emerald {
        background: linear-gradient(135deg, #059669, #047857);
    }

    .icon-sky {
        background: linear-gradient(135deg, #0284c7, #0369a1);
    }

    .icon-purple {
        background: linear-gradient(135deg, #7c3aed, #5b21b6);
    }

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
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.05) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 10px 12px;
        vertical-align: middle;
    }

    .ent-period-pill {
        border-radius: 9999px;
        font-weight: 700;
        font-size: 0.78rem;
        padding: 5px 12px;
        white-space: nowrap;
    }

    /* Preview Matriks: Fit 100% tanpa scroll horizontal */
    .schedule-matrix-fit-table {
        width: 100% !important;
        table-layout: fixed;
        border-collapse: collapse !important;
    }

    .schedule-matrix-fit-table th,
    .schedule-matrix-fit-table td {
        border-color: var(--ent-grid-border) !important;
    }

    .matrix-shift-cell {
        cursor: pointer;
        user-select: none;
        transition: transform 0.1s ease, box-shadow 0.12s ease, filter 0.12s ease;
        position: relative;
    }

    .matrix-shift-cell:hover {
        filter: brightness(0.95);
        box-shadow: inset 0 0 0 2px #4f46e5;
        z-index: 2;
    }

    .matrix-shift-cell.is-saving {
        opacity: 0.55;
        pointer-events: none;
    }

    @media print {
        .no-print,
        .btn,
        form,
        .alert,
        .modal {
            display: none !important;
        }

        .ent-card {
            box-shadow: none !important;
            border: 0 !important;
        }
    }
</style>
@endsection

@section('content')
@php
$periodCarbon = \Carbon\Carbon::createFromFormat('Y-m', $period);
$labelPeriod = $periodCarbon->isoFormat('MMMM YYYY');
$shiftStyles = $shiftStyles ?? [];
@endphp

<!-- Hero Header Card -->
<div class="ent-card mb-3 fs-2">
    <div class="ent-hero-banner p-4 p-md-5">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="ent-badge fs--2" style="background: rgba(99, 102, 241, 0.25); border: 1px solid rgba(165, 180, 252, 0.35); color: #e0e7ff;">
                        <i class="fas fa-calendar-alt me-1"></i>HRM Schedule Request
                    </span>
                    <span class="ent-glass-pill px-3 py-1 fs--2 ent-mono">
                        Bulan Berjalan: {{ $currentMonth }}
                    </span>
                    <span class="ent-glass-pill px-3 py-1 fs--2 ent-mono">
                        Target: {{ $period }}
                    </span>
                </div>
                <h4 class="mb-1 fw-bold text-white" style="letter-spacing: -0.02em;">
                    Request Jadwal Bulan Ke Depan — {{ $labelPeriod }}
                </h4>
                <p class="fw-medium fs--1 mb-0" style="color: #cbd5e1;">
                    Input request shift manual, isi otomatis sisa hari kosong tanpa menimpa request, lalu terapkan ke <code class="text-info">hrm_schedules</code>.
                </p>
            </div>

            <div class="col-12 col-lg-auto no-print">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('setting_jadwal_jam', ['akses' => $akses, 'id' => $code]) }}"
                        class="btn ent-btn ent-period-pill ent-glass-pill text-white">
                        <i class="fas fa-clock me-1"></i>Setting Jam Shift
                    </a>
                    @foreach($allowedPeriods as $p)
                    @php $isActivePeriod = $period === $p; @endphp
                    <a href="{{ route('setting_jadwal_request', ['akses' => $akses, 'id' => $code, 'period' => $p, 'departemen' => $deptFilter]) }}"
                        class="btn ent-btn ent-period-pill {{ $isActivePeriod ? 'btn-light text-primary border-0 shadow-sm' : 'ent-glass-pill text-white' }}">
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $p)->isoFormat('MMM YYYY') }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="card-body p-3 p-md-4">
        <div class="row g-3">
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-primary">
                    <div class="fw-bold text-uppercase text-primary fs--2">Pegawai</div>
                    <div class="fs-1 fw-bold text-primary ent-mono mt-1">{{ $employees->count() }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-secondary">
                    <div class="fw-bold text-uppercase text-secondary fs--2">Total Request</div>
                    <div class="fs-1 fw-bold ent-mono mt-1">{{ $summary['total'] }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-warning">
                    <div class="fw-bold text-uppercase text-warning fs--2">Submitted</div>
                    <div class="fs-1 fw-bold text-warning ent-mono mt-1">{{ $summary['submitted'] }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-success">
                    <div class="fw-bold text-uppercase text-success fs--2">Approved</div>
                    <div class="fs-1 fw-bold text-success ent-mono mt-1">{{ $summary['approved'] }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-danger">
                    <div class="fw-bold text-uppercase text-danger fs--2">Rejected</div>
                    <div class="fs-1 fw-bold text-danger ent-mono mt-1">{{ $summary['rejected'] }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-info">
                    <div class="fw-bold text-uppercase text-info fs--2">Applied</div>
                    <div class="fs-1 fw-bold text-info ent-mono mt-1">{{ $summary['applied'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show ent-card mb-4 fs--1" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger ent-card mb-3 fs--1">
    <ul class="mb-0">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Layout Sejajar: Kiri (1 & 2 atas-bawah) | Kanan (3. Daftar Request DataTable) -->
<div class="row g-3 mb-3 align-items-start fs-2">
    <!-- Kolom Kiri -->
    <div class="col-lg-5 d-flex flex-column gap-3">
        <!-- 1. Input Request Jadwal Manual -->
        <div class="ent-card">
            <div class="p-3 px-4 ent-section-head d-flex align-items-center gap-2">
                <div class="icon-badge icon-emerald"><i class="fas fa-calendar-plus"></i></div>
                <div>
                    <h6 class="mb-0 fw-bold fs-1">1. Input Request Jadwal Manual</h6>
                    <small class="opacity-75 fs--2">Periode {{ $labelPeriod }}</small>
                </div>
            </div>
            <div class="card-body p-4 fs--1">
                <form method="POST" action="{{ route('setting_jadwal_request.submit', ['akses' => $akses, 'id' => $code]) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Bulan Target</label>
                            <select name="target_period" class="form-select form-select-sm ent-mono" required
                                onchange="window.location='{{ route('setting_jadwal_request', ['akses' => $akses, 'id' => $code]) }}?period=' + encodeURIComponent(this.value)">
                                @foreach($allowedPeriods as $p)
                                <option value="{{ $p }}" {{ $period === $p ? 'selected' : '' }}>
                                    {{ $p }} ({{ \Carbon\Carbon::createFromFormat('Y-m', $p)->isoFormat('MMMM') }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Tanggal Jadwal</label>
                            <select name="work_date" class="form-select form-select-sm ent-mono" required>
                                @foreach($periodDates as $dt)
                                <option value="{{ $dt }}" {{ old('work_date', $periodDates[0] ?? '') === $dt ? 'selected' : '' }}>
                                    {{ $dt }} ({{ \Carbon\Carbon::parse($dt)->isoFormat('ddd') }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs--2 text-uppercase">Karyawan ({{ $employees->count() }} orang)</label>
                            <select name="hrm_m_pegawai_code" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($employees as $emp)
                                @php $pegawaiCode = $emp->hrm_m_pegawai_code ?? ($emp->id_hrm_m_pegawai ?? ''); @endphp
                                <option value="{{ $pegawaiCode }}" {{ old('hrm_m_pegawai_code') === (string) $pegawaiCode ? 'selected' : '' }}>
                                    {{ $emp->hrm_m_pegawai_name ?? '-' }} ({{ $emp->hrm_m_pegawai_nip ?? '-' }}) &mdash; {{ $emp->hrm_departemen_name ?? '-' }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Shift / Kode Jadwal</label>
                            <select name="shift_code" class="form-select form-select-sm" required>
                                @foreach($shiftOptions as $codeShift => $labelShift)
                                <option value="{{ $codeShift }}" {{ old('shift_code') === $codeShift ? 'selected' : '' }}>
                                    {{ $codeShift }} &mdash; {{ $labelShift }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Mode Simpan</label>
                            <select name="action_mode" class="form-select form-select-sm">
                                <option value="submitted" {{ old('action_mode') === 'submitted' ? 'selected' : '' }}>Ajukan (Submitted)</option>
                                <option value="draft" {{ old('action_mode') === 'draft' ? 'selected' : '' }}>Simpan Draft</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs--2 text-uppercase">Alasan / Keterangan</label>
                            <input type="text" name="reason" value="{{ old('reason') }}" class="form-control form-control-sm" placeholder="Contoh: Tukar shift / kebutuhan keluarga">
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-success ent-btn btn-sm px-4">
                            <i class="fas fa-paper-plane me-1"></i>Kirim Request Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2. Generate Otomatis Sisa Jadwal -->
        <div class="ent-card">
            <div class="p-3 px-4 ent-section-head d-flex align-items-center gap-2">
                <div class="icon-badge icon-indigo"><i class="fas fa-magic"></i></div>
                <div>
                    <h6 class="mb-0 fw-bold fs-1">2. Generate Otomatis Sisa Jadwal</h6>
                    <small class="opacity-75 fs--2">Request manual &amp; cuti/izin approved tidak ditimpa</small>
                </div>
            </div>
            <div class="card-body p-4 fs--1">
                <form id="formAutoFill" method="POST" action="{{ route('setting_jadwal_request.auto_fill', ['akses' => $akses, 'id' => $code]) }}">
                    @csrf
                    <input type="hidden" name="target_period" value="{{ $period }}">
                    <input type="hidden" name="departemen" value="{{ $deptFilter }}">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold fs--2 text-uppercase">Target Pegawai</label>
                            <select name="hrm_m_pegawai_code" class="form-select form-select-sm">
                                <option value="">
                                    {{ $deptFilter ? 'Semua Pegawai di Departemen Terpilih (' . $employees->count() . ' orang)' : 'Semua Pegawai Aktif (' . $employees->count() . ' orang)' }}
                                </option>
                                @foreach($employees as $emp)
                                @php $pegawaiCode = $emp->hrm_m_pegawai_code ?? ($emp->id_hrm_m_pegawai ?? ''); @endphp
                                <option value="{{ $pegawaiCode }}">
                                    Hanya: {{ $emp->hrm_m_pegawai_name ?? '-' }} ({{ $emp->hrm_m_pegawai_nip ?? '-' }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-bold fs--2 text-uppercase">Pola Pengisian Otomatis</label>
                            <select name="pattern" class="form-select form-select-sm" required>
                                <option value="default_pagi">Senin&ndash;Sabtu Pagi (P), Minggu Libur (OFF)</option>
                                <option value="all_pagi">Pagi Semua (Semua Hari Kosong = P)</option>
                                <option value="all_siang">Siang Semua (Semua Hari Kosong = S)</option>
                                <option value="all_malam">Malam Semua (Semua Hari Kosong = M)</option>
                                <option value="block_2psm">Blok 2 Hari (2P &rarr; 2S &rarr; 2M)</option>
                                <option value="block_2psm_off">Blok 2 Hari + Libur (2P &rarr; 2S &rarr; 2M &rarr; OFF)</option>
                                <option value="rotasi_psm">Rotasi Shift Berkelanjutan (P &rarr; S &rarr; M &rarr; OFF)</option>
                                <option value="random_psm">Acak Shift Kerja (P / S / M)</option>
                                <option value="random_psm_off">Acak Shift Kerja &amp; Libur (P / S / M / OFF)</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold fs--2 text-uppercase">Status Hasil</label>
                            <select name="action_mode" class="form-select form-select-sm">
                                <option value="approved">Langsung Approved</option>
                                <option value="submitted">Submitted</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary ent-btn btn-sm px-4">
                                <i class="fas fa-bolt me-1"></i>Isi Otomatis
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: 3. Daftar Request Jadwal -->
    <div class="col-lg-7">
        <div class="ent-card">
            <div class="p-3 px-4 ent-section-head d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="icon-badge icon-purple"><i class="fas fa-list-check"></i></div>
                    <h6 class="mb-0 fw-bold fs-1">3. Daftar Request Jadwal</h6>
                    <form method="GET" class="d-inline-flex flex-wrap gap-1">
                        <input type="hidden" name="period" value="{{ $period }}">
                        @if(!empty($departemens))
                        <select name="departemen" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Departemen</option>
                            @foreach($departemens as $dept)
                            <option value="{{ $dept->hrm_departemen_code }}" {{ ($deptFilter ?? '') === $dept->hrm_departemen_code ? 'selected' : '' }}>
                                {{ $dept->hrm_departemen_name }}
                            </option>
                            @endforeach
                        </select>
                        @endif
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            @foreach(['draft','submitted','approved','rejected','cancelled'] as $st)
                            <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <form id="formApplySchedule" method="POST" action="{{ route('setting_jadwal_request.apply', ['akses' => $akses, 'id' => $code]) }}">
                    @csrf
                    <input type="hidden" name="target_period" value="{{ $period }}">
                    <button type="submit" class="btn btn-primary ent-btn btn-sm">
                        <i class="fas fa-check-double me-1"></i>Terapkan Approved ({{ $period }})
                    </button>
                </form>
            </div>

            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3" id="reqTableToolbar">
                    <div class="d-flex align-items-center gap-2 fs--2">
                        <span>Tampilkan</span>
                        <select id="reqPageSize" class="form-select form-select-sm w-auto ent-mono">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span>data</span>
                    </div>
                    <input type="search" id="reqSearchInput" class="form-control form-control-sm" style="max-width:230px;" placeholder="Cari nama / NIP / shift...">
                </div>

                <div class="table-responsive">
                    <table id="tableRequestJadwal" class="table table-hover align-middle table-custom w-100">
                        <thead>
                            <tr class="fs--2">
                                <th>Tanggal</th>
                                <th>Karyawan</th>
                                <th>Divisi</th>
                                <th>Shift</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th>Sync</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="fs--1">
                            @forelse($requests as $r)
                            <tr class="req-row">
                                <td class="ent-mono fs--2 text-nowrap">{{ $r->work_date }}</td>
                                <td>
                                    <div class="fw-bold">{{ $r->employee_name ?? ($r->hrm_m_pegawai_code ?? ('ID #' . ($r->employee_id ?? '-'))) }}</div>
                                    <div class="opacity-75 fs--2 ent-mono">{{ $r->employee_nip ?? ($r->hrm_m_pegawai_code ?? '') }}</div>
                                </td>
                                <td class="fs--2">{{ $r->employee_divisi ?? '-' }}</td>
                                <td><span class="ent-badge fs--2 bg-dark text-white ent-mono">{{ $r->shift_code }}</span></td>
                                <td class="fs--2">{{ $r->reason ?? '-' }}</td>
                                <td>
                                    @php
                                    $badge = [
                                    'draft' => 'bg-secondary text-white',
                                    'submitted' => 'bg-warning text-dark',
                                    'approved' => 'bg-success text-white',
                                    'rejected' => 'bg-danger text-white',
                                    'cancelled' => 'bg-dark text-white',
                                    ][$r->status] ?? 'bg-secondary text-white';
                                    @endphp
                                    <span class="ent-badge fs--2 {{ $badge }}">{{ strtoupper($r->status) }}</span>
                                </td>
                                <td class="fs--2 ent-mono">
                                    {{ (int) $r->applied_to_schedule === 1 ? 'Applied' : 'Pending' }}
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <form method="POST" action="{{ route('setting_jadwal_request.review', ['akses' => $akses, 'id' => $code, 'requestId' => $r->id]) }}">
                                            @csrf
                                            <input type="hidden" name="decision" value="approved">
                                            <button type="submit" class="btn btn-outline-success btn-sm ent-btn py-0 px-2 fs--2">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('setting_jadwal_request.review', ['akses' => $akses, 'id' => $code, 'requestId' => $r->id]) }}">
                                            @csrf
                                            <input type="hidden" name="decision" value="rejected">
                                            <button type="submit" class="btn btn-outline-danger btn-sm ent-btn py-0 px-2 fs--2">Reject</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="req-empty-row">
                                <td colspan="8" class="text-center opacity-75 py-4">Belum ada request jadwal untuk periode {{ $period }}.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 fs--2" id="reqFallbackPager">
                    <div id="reqPagerInfo" class="opacity-75"></div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0" id="reqPagerButtons"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. Preview Matriks Jadwal Dinas (Klik Tanggal untuk Update Langsung) -->
<div class="ent-card fs-2">
    <div class="p-3 px-4 ent-section-head d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <div class="icon-badge icon-sky"><i class="fas fa-table"></i></div>
            <div>
                <h6 class="mb-0 fw-bold fs-1 text-uppercase">Preview Jadwal Dinas &mdash; {{ $labelPeriod }}</h6>
                <small class="opacity-75 fs--2">
                    <strong>Klik kotak tanggal</strong> pada pegawai mana pun untuk mengubah shift/status langsung &bull; Rekap <strong>P, S, M, LR, OC</strong> di sebelah nama.
                </small>
            </div>
        </div>
        <a href="{{ route('setting_jadwal_request.export_excel', ['akses' => $akses, 'id' => $code, 'period' => $period, 'departemen' => $deptFilter]) }}"
            class="btn btn-success ent-btn btn-sm no-print">
            <i class="fas fa-file-excel me-1"></i>Export Excel
        </a>
    </div>

    <div class="card-body p-2 p-md-3">
        <table class="table table-bordered table-sm align-middle text-center mb-0 schedule-matrix-fit-table">
            <thead>
                <tr>
                    <th style="width:30px;" class="ent-mono"></th>
                    <th colspan="{{ $daysInMonth }}" class="text-white fw-bold text-start px-2"
                        style="background:linear-gradient(90deg, #059669, #10b981);font-size:11px;">
                        NAMA PEGAWAI &amp; REKAP SHIFT &mdash; TANGGAL ({{ $period }} / {{ $daysInMonth }} HARI)
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($matrixRows ?? [] as $idx => $row)
                @php
                $empId = $row->id ?? ($row->employee_id ?? '');
                $cntP = (int) ($row->rekap['P'] ?? 0);
                $cntS = (int) ($row->rekap['S'] ?? 0);
                $cntM = (int) ($row->rekap['M'] ?? 0);
                $cntLR = (int) ($row->rekap['LR'] ?? 0);
                $cntOC = (int) ($row->rekap['OC'] ?? 0);
                @endphp
                <tr data-matrix-employee="{{ $row->code }}">
                    <td rowspan="2" class="ent-mono fw-bold align-middle p-1"
                        style="background:rgba(79,70,229,0.06);font-size:11px;">
                        {{ $idx + 1 }}
                    </td>
                    <td colspan="{{ $daysInMonth }}" class="text-start px-2 py-1"
                        style="background:rgba(15,23,42,0.04);">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="text-truncate">
                                <span class="ent-mono text-primary fw-bold me-1" style="font-size:11px;">{{ $row->code }}</span>
                                <span class="fw-bold" style="font-size:12px;">{{ $row->name }}</span>
                                <span class="opacity-75 ms-1" style="font-size:11px;">({{ $row->dept }})</span>
                            </div>
                            <div class="d-inline-flex flex-wrap align-items-center gap-1 ent-mono" style="font-size:10px;">
                                <span class="badge border text-dark bg-white px-2 py-1" data-rekap-code="P">P: {{ $cntP }}</span>
                                <span class="badge border text-dark bg-white px-2 py-1" data-rekap-code="S">S: {{ $cntS }}</span>
                                <span class="badge text-dark px-2 py-1" style="background:#86efac;" data-rekap-code="M">M: {{ $cntM }}</span>
                                <span class="badge text-dark px-2 py-1" style="background:#fed7aa;" data-rekap-code="LR">LR: {{ $cntLR }}</span>
                                <span class="badge text-dark px-2 py-1" style="background:#fef08a;" data-rekap-code="OC">OC: {{ $cntOC }}</span>
                            </div>
                        </div>
                    </td>
                </tr>

                <tr data-matrix-days-row="{{ $row->code }}">
                    @for($d = 1; $d <= $daysInMonth; $d++)
                        @php
                        $workDate = sprintf('%s-%02d', $period, $d);
                        $dateObj = \Carbon\Carbon::createFromFormat('Y-m-d', $workDate);
                        $isSunday = $dateObj->isSunday();
                        $cell = $row->days[$d] ?? null;
                        $codeShift = strtoupper((string) ($cell['code'] ?? ''));
                        $sourceType = $cell['source'] ?? '';
                        $statusVal = $cell['status'] ?? '';
                        $isReq = $sourceType === 'request';

                        $meta = $shiftStyles[$codeShift] ?? null;
                        $style = '';
                        if ($meta) {
                            $style = 'background:' . ($meta['color_bg'] ?? '#ffffff') . ';color:' . ($meta['color_text'] ?? '#0f172a') . ';font-weight:700;';
                        } elseif ($codeShift === 'L' || $codeShift === 'OFF') {
                            $style = 'background:#e11d48;color:#fff;font-weight:700;';
                        } elseif ($codeShift === 'CT') {
                            $style = 'background:#0284c7;color:#fff;font-weight:700;';
                        } elseif ($codeShift === 'I') {
                            $style = 'background:#7c3aed;color:#fff;font-weight:700;';
                        } elseif ($codeShift === 'M') {
                            $style = 'background:#86efac;color:#052e16;font-weight:700;';
                        } elseif (strpos($codeShift, 'LR') !== false) {
                            $style = 'background:#fed7aa;color:#431407;font-weight:700;';
                        } elseif (strpos($codeShift, 'OC') !== false) {
                            $style = 'background:#fef08a;color:#422006;font-weight:700;';
                        }
                        @endphp
                        <td class="ent-mono p-0 matrix-shift-cell"
                            data-employee-id="{{ $empId }}"
                            data-pegawai-code="{{ $row->code }}"
                            data-employee-name="{{ $row->name }}"
                            data-work-date="{{ $workDate }}"
                            data-period="{{ $period }}"
                            data-shift-code="{{ $codeShift }}"
                            data-status="{{ $statusVal }}"
                            data-source="{{ $sourceType }}"
                            style="{{ $style }}{{ $isReq ? 'outline:1.5px dashed #0f172a;outline-offset:-1.5px;' : '' }}"
                            title="Klik untuk update — {{ $row->name }} ({{ $workDate }}): {{ $codeShift ?: 'Kosong' }}">
                            <div class="border-bottom {{ $isSunday ? 'bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                                style="font-size:9px;line-height:1.25;padding:1px 0;">
                                {{ $d }}
                            </div>
                            <div class="cell-shift-label" style="font-size:9.5px;line-height:1.35;padding:2px 0;overflow:hidden;text-overflow:clip;white-space:nowrap;">
                                {{ $codeShift ?: '·' }}
                            </div>
                        </td>
                        @endfor
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $daysInMonth + 1 }}" class="opacity-75 py-4">Tidak ada data pegawai aktif.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="row g-3 mt-3 fs--2">
            <div class="col-md-6">
                <div class="fw-bold mb-1">Keterangan (Master hrm_shift_codes):</div>
                <div class="d-flex flex-wrap gap-2">
                    @if(!empty($shiftStyles))
                        @foreach($shiftStyles as $scCode => $scMeta)
                        <span class="ent-badge border"
                            style="background:{{ $scMeta['color_bg'] ?? '#ffffff' }};color:{{ $scMeta['color_text'] ?? '#0f172a' }};">
                            {{ $scCode }}: {{ $scMeta['label'] ?? $scCode }}
                        </span>
                        @endforeach
                    @else
                        <span class="ent-badge border text-dark" style="background:#fed7aa;">LR: Lembur (09.00-17.00)</span>
                        <span class="ent-badge border text-dark" style="background:#fef08a;">OC: On Call (17.00-07.00)</span>
                        <span class="ent-badge border text-dark bg-white">P: 07.00-14.00</span>
                        <span class="ent-badge border text-dark bg-white">S: 14.00-21.00</span>
                        <span class="ent-badge text-white" style="background:#0284c7;">CT: Cuti</span>
                        <span class="ent-badge text-white" style="background:#7c3aed;">I: Ijin</span>
                        <span class="ent-badge text-white" style="background:#e11d48;">L / OFF: Libur</span>
                        <span class="ent-badge text-dark" style="background:#86efac;">M: Malam</span>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="row text-center">
                    <div class="col-6">
                        <div>Koordinator Unit</div>
                        <div class="mt-4 fw-bold text-decoration-underline">______________________</div>
                    </div>
                    <div class="col-6">
                        <div>Mengetahui</div>
                        <div class="mt-4 fw-bold text-decoration-underline">______________________</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Update Shift Per Tanggal -->
<div class="modal fade" id="modalQuickShift" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formQuickShift" class="modal-content ent-card border-0">
            @csrf
            <input type="hidden" name="target_period" id="qsPeriod" value="{{ $period }}">
            <input type="hidden" name="employee_id" id="qsEmployeeId">
            <input type="hidden" name="hrm_m_pegawai_code" id="qsPegawaiCode">
            <input type="hidden" name="work_date" id="qsWorkDate">

            <div class="p-3 px-4 ent-section-head d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold fs-1">Update Status / Shift Jadwal</h6>
                    <small class="opacity-75 fs--2 ent-mono" id="qsSubtitle"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4 fs--1">
                <div class="mb-3">
                    <label class="form-label fw-bold fs--2 text-uppercase">Kode Shift / Status</label>
                    <select name="shift_code" id="qsShiftCode" class="form-select form-select-sm" required>
                        @foreach($shiftOptions as $codeShift => $labelShift)
                        <option value="{{ $codeShift }}">{{ $codeShift }} &mdash; {{ $labelShift }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold fs--2 text-uppercase">Status Request</label>
                        <select name="status" id="qsStatus" class="form-select form-select-sm">
                            <option value="approved">APPROVED</option>
                            <option value="submitted">SUBMITTED</option>
                            <option value="draft">DRAFT</option>
                            <option value="rejected">REJECTED</option>
                        </select>
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" name="sync_schedule" value="1" id="qsSyncSchedule" checked>
                            <label class="form-check-label fs--2 fw-bold" for="qsSyncSchedule">
                                Sync ke hrm_schedules
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="form-label fw-bold fs--2 text-uppercase">Catatan / Alasan</label>
                    <input type="text" name="reason" id="qsReason" class="form-control form-control-sm" placeholder="Contoh: Ganti shift mendadak">
                </div>
            </div>

            <div class="modal-footer px-4 py-3 justify-content-between" style="border-top:1px solid var(--ent-grid-border);">
                <button type="button" class="btn btn-outline-danger btn-sm ent-btn" id="btnClearShiftSlot">
                    <i class="fas fa-eraser me-1"></i>Kosongkan
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm ent-btn" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm ent-btn px-4">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function() {
        const CSRF_TOKEN = "{{ csrf_token() }}";
        const QUICK_UPDATE_URL = "{{ route('setting_jadwal_request.quick_update', ['akses' => $akses, 'id' => $code]) }}";
        const SHIFT_STYLES_DB = @json($shiftStyles ?? []);

        const FALLBACK_STYLES = {
            'L': { color_bg: '#e11d48', color_text: '#ffffff' },
            'OFF': { color_bg: '#e11d48', color_text: '#ffffff' },
            'CT': { color_bg: '#0284c7', color_text: '#ffffff' },
            'I': { color_bg: '#7c3aed', color_text: '#ffffff' },
            'M': { color_bg: '#86efac', color_text: '#052e16' },
            'LR': { color_bg: '#fed7aa', color_text: '#431407' },
            'OC': { color_bg: '#fef08a', color_text: '#422006' }
        };

        function getShiftStyle(shiftCode, isReq, overrideColors = null) {
            const code = (shiftCode || '').trim().toUpperCase();
            let bg = '';
            let fg = '';

            if (overrideColors && overrideColors.color_bg) {
                bg = overrideColors.color_bg;
                fg = overrideColors.color_text || '#0f172a';
            } else if (SHIFT_STYLES_DB[code]) {
                bg = SHIFT_STYLES_DB[code].color_bg || '';
                fg = SHIFT_STYLES_DB[code].color_text || '#0f172a';
            } else if (FALLBACK_STYLES[code]) {
                bg = FALLBACK_STYLES[code].color_bg;
                fg = FALLBACK_STYLES[code].color_text;
            } else if (code.indexOf('LR') !== -1) {
                bg = (SHIFT_STYLES_DB['LR'] && SHIFT_STYLES_DB['LR'].color_bg) || '#fed7aa';
                fg = (SHIFT_STYLES_DB['LR'] && SHIFT_STYLES_DB['LR'].color_text) || '#431407';
            } else if (code.indexOf('OC') !== -1) {
                bg = (SHIFT_STYLES_DB['OC'] && SHIFT_STYLES_DB['OC'].color_bg) || '#fef08a';
                fg = (SHIFT_STYLES_DB['OC'] && SHIFT_STYLES_DB['OC'].color_text) || '#422006';
            }

            let base = '';
            if (bg) {
                base = `background:${bg};color:${fg};font-weight:700;`;
            }
            const outline = isReq ? 'outline:1.5px dashed #0f172a;outline-offset:-1.5px;' : '';
            return base + outline;
        }

        function recountEmployeeBadges(pegawaiCode) {
            const daysRow = document.querySelector(`tr[data-matrix-days-row="${CSS.escape(pegawaiCode)}"]`);
            const empRow = document.querySelector(`tr[data-matrix-employee="${CSS.escape(pegawaiCode)}"]`);
            if (!daysRow || !empRow) return;

            const counts = { P: 0, S: 0, M: 0, LR: 0, OC: 0 };
            daysRow.querySelectorAll('.matrix-shift-cell').forEach(cell => {
                const code = (cell.dataset.shiftCode || '').trim().toUpperCase();
                if (code === 'P' || code.indexOf('P') === 0 && code !== 'OFF') {
                    if (code === 'P') counts.P++;
                }
                if (code === 'S') counts.S++;
                else if (code === 'M') counts.M++;
                else if (code.indexOf('LR') === 0) counts.LR++;
                else if (code.indexOf('OC') === 0) counts.OC++;
            });

            Object.keys(counts).forEach(k => {
                const badge = empRow.querySelector(`[data-rekap-code="${k}"]`);
                if (badge) badge.textContent = `${k}: ${counts[k]}`;
            });
        }

        const modalEl = document.getElementById('modalQuickShift');
        const quickModal = (modalEl && window.bootstrap && bootstrap.Modal)
            ? new bootstrap.Modal(modalEl)
            : null;

        let activeCell = null;

        document.querySelectorAll('.matrix-shift-cell').forEach(cell => {
            cell.addEventListener('click', function() {
                activeCell = this;
                document.getElementById('qsPeriod').value = this.dataset.period || '{{ $period }}';
                document.getElementById('qsEmployeeId').value = this.dataset.employeeId || '';
                document.getElementById('qsPegawaiCode').value = this.dataset.pegawaiCode || '';
                document.getElementById('qsWorkDate').value = this.dataset.workDate || '';
                document.getElementById('qsSubtitle').textContent =
                    `${this.dataset.employeeName || this.dataset.pegawaiCode} • ${this.dataset.workDate}`;

                const selectShift = document.getElementById('qsShiftCode');
                const currentShift = (this.dataset.shiftCode || 'P').toUpperCase();
                if ([...selectShift.options].some(o => o.value === currentShift)) {
                    selectShift.value = currentShift;
                }

                const selectStatus = document.getElementById('qsStatus');
                const currentStatus = (this.dataset.status || 'approved').toLowerCase();
                if ([...selectStatus.options].some(o => o.value === currentStatus)) {
                    selectStatus.value = currentStatus;
                }

                document.getElementById('qsReason').value = '';
                document.getElementById('qsSyncSchedule').checked = true;

                if (quickModal) quickModal.show();
            });
        });

        async function saveQuickShift(payload) {
            if (!activeCell) return;
            activeCell.classList.add('is-saving');

            try {
                const res = await fetch(QUICK_UPDATE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal memperbarui jadwal.');
                }

                const newCode = (data.shift_code || '').toUpperCase();
                const newStatus = data.status || 'approved';
                const isReq = payload.clear_slot ? false : true;

                activeCell.dataset.shiftCode = newCode;
                activeCell.dataset.status = newStatus;
                activeCell.dataset.source = payload.clear_slot ? '' : 'request';

                const labelEl = activeCell.querySelector('.cell-shift-label');
                if (labelEl) labelEl.textContent = newCode || '·';

                activeCell.style.background = '';
                activeCell.style.color = '';
                activeCell.style.fontWeight = '';
                activeCell.style.outline = '';
                activeCell.style.outlineOffset = '';

                const overrideColors = (data.color_bg || data.color_text)
                    ? { color_bg: data.color_bg, color_text: data.color_text }
                    : null;
                const styleStr = getShiftStyle(newCode, isReq, overrideColors);
                if (styleStr) {
                    styleStr.split(';').forEach(rule => {
                        const [prop, val] = rule.split(':');
                        if (prop && val) activeCell.style[prop.trim()] = val.trim();
                    });
                }

                recountEmployeeBadges(activeCell.dataset.pegawaiCode);
                if (quickModal) quickModal.hide();

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.message || 'Jadwal diperbarui',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            } catch (err) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
                } else {
                    alert(err.message);
                }
            } finally {
                if (activeCell) activeCell.classList.remove('is-saving');
            }
        }

        const quickForm = document.getElementById('formQuickShift');
        if (quickForm) {
            quickForm.addEventListener('submit', function(e) {
                e.preventDefault();
                saveQuickShift({
                    target_period: document.getElementById('qsPeriod').value,
                    employee_id: document.getElementById('qsEmployeeId').value,
                    hrm_m_pegawai_code: document.getElementById('qsPegawaiCode').value,
                    work_date: document.getElementById('qsWorkDate').value,
                    shift_code: document.getElementById('qsShiftCode').value,
                    status: document.getElementById('qsStatus').value,
                    reason: document.getElementById('qsReason').value,
                    sync_schedule: document.getElementById('qsSyncSchedule').checked ? 1 : 0,
                    clear_slot: 0
                });
            });
        }

        const clearBtn = document.getElementById('btnClearShiftSlot');
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                saveQuickShift({
                    target_period: document.getElementById('qsPeriod').value,
                    employee_id: document.getElementById('qsEmployeeId').value,
                    hrm_m_pegawai_code: document.getElementById('qsPegawaiCode').value,
                    work_date: document.getElementById('qsWorkDate').value,
                    clear_slot: 1
                });
            });
        }

        const autoFillForm = document.getElementById('formAutoFill');
        if (autoFillForm) {
            autoFillForm.addEventListener('submit', function(e) {
                if (typeof Swal === 'undefined') {
                    if (!confirm('Isi otomatis semua tanggal yang masih kosong untuk periode {{ $period }}?')) e.preventDefault();
                    return;
                }
                e.preventDefault();
                Swal.fire({
                    title: 'Generate Otomatis Jadwal?',
                    text: 'Slot kosong pada periode {{ $period }} akan diisi otomatis. Request manual tidak akan berubah.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Isi Otomatis',
                    cancelButtonText: 'Batal'
                }).then(res => {
                    if (res.isConfirmed) autoFillForm.submit();
                });
            });
        }

        const tableEl = document.getElementById('tableRequestJadwal');
        if (!tableEl) return;

        if (window.jQuery && $.fn && $.fn.DataTable) {
            const tb = document.getElementById('reqTableToolbar');
            const pg = document.getElementById('reqFallbackPager');
            if (tb) tb.remove();
            if (pg) pg.remove();

            const dt = $('#tableRequestJadwal').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                pagingType: 'full_numbers',
                order: [[0, 'desc']],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ request',
                    infoEmpty: 'Belum ada request jadwal untuk periode {{ $period }}.',
                    zeroRecords: 'Tidak ada data yang cocok.',
                    paginate: { first: '«', last: '»', next: '›', previous: '‹' }
                }
            });
            if (dt.page.len() !== 10) dt.page.len(10).draw(false);
            return;
        }

        const tbody = tableEl.querySelector('tbody');
        const allRows = Array.from(tbody.querySelectorAll('tr.req-row'));
        const sizeSelect = document.getElementById('reqPageSize');
        const searchInput = document.getElementById('reqSearchInput');
        const infoEl = document.getElementById('reqPagerInfo');
        const pagerEl = document.getElementById('reqPagerButtons');
        let currentPage = 1;

        function getFilteredRows() {
            const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            return q ? allRows.filter(tr => tr.textContent.toLowerCase().includes(q)) : allRows;
        }

        function renderPager() {
            const filtered = getFilteredRows();
            const pageSize = parseInt(sizeSelect ? sizeSelect.value : '10', 10) || 10;
            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / pageSize));
            if (currentPage > totalPages) currentPage = totalPages;
            const startIdx = (currentPage - 1) * pageSize;
            const endIdx = Math.min(startIdx + pageSize, total);

            allRows.forEach(tr => { tr.style.display = 'none'; });
            for (let i = startIdx; i < endIdx; i++) filtered[i].style.display = '';

            if (infoEl) {
                infoEl.textContent = total === 0
                    ? 'Menampilkan 0 data'
                    : `Menampilkan ${startIdx + 1}–${endIdx} dari ${total} request (Halaman ${currentPage} / ${totalPages})`;
            }
            if (!pagerEl) return;
            pagerEl.innerHTML = '';

            const addBtn = (label, page, disabled, active) => {
                const li = document.createElement('li');
                li.className = `page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}`;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'page-link';
                btn.textContent = label;
                btn.addEventListener('click', () => {
                    if (!disabled) {
                        currentPage = page;
                        renderPager();
                    }
                });
                li.appendChild(btn);
                pagerEl.appendChild(li);
            };

            addBtn('‹', Math.max(1, currentPage - 1), currentPage === 1, false);
            for (let p = 1; p <= totalPages; p++) addBtn(String(p), p, false, p === currentPage);
            addBtn('›', Math.min(totalPages, currentPage + 1), currentPage === totalPages, false);
        }

        if (sizeSelect) sizeSelect.addEventListener('change', () => { currentPage = 1; renderPager(); });
        if (searchInput) searchInput.addEventListener('input', () => { currentPage = 1; renderPager(); });
        renderPager();
    })();
</script>
@endsection
