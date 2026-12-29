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
</style>
@endsection

@section('content')
@php
$totalShifts  = $shifts->count();
$activeShifts = $shifts->where('is_active', 1)->count();
$workShifts   = $shifts->where('category', 'work')->count();
$overtimeCnt  = $shifts->where('category', 'overtime')->count();
$oncallCnt    = $shifts->where('category', 'oncall')->count();
$offLeaveCnt  = $shifts->whereIn('category', ['off', 'leave'])->count();
@endphp

<!-- Hero Header Card -->
<div class="ent-card mb-3 fs-2">
    <div class="ent-hero-banner p-4 p-md-5">
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="ent-badge fs--2" style="background: rgba(99, 102, 241, 0.25); border: 1px solid rgba(165, 180, 252, 0.35); color: #e0e7ff;">
                        <i class="fas fa-clock me-1"></i>HRM Shift Master
                    </span>
                    <span class="ent-glass-pill px-3 py-1 fs--2 ent-mono">
                        Tabel: hrm_shift_codes
                    </span>
                    <span class="ent-glass-pill px-3 py-1 fs--2 ent-mono">
                        Aktif: {{ $activeShifts }} / {{ $totalShifts }}
                    </span>
                </div>
                <h4 class="mb-1 fw-bold text-white" style="letter-spacing: -0.02em;">
                    Setting Jam &amp; Kode Shift
                </h4>
                <p class="fw-medium fs--1 mb-0" style="color: #cbd5e1;">
                    Atur jam masuk/pulang, lintas hari, status libur, dan warna badge per kode (misal <code class="text-info">P1</code>, <code class="text-info">S1</code>, <code class="text-info">S16</code>, <code class="text-info">M1</code>, <code class="text-info">LM</code>).
                </p>
            </div>

            <div class="col-12 col-lg-auto">
                <a href="{{ route('setting_jadwal_request', ['akses' => $akses, 'id' => $code]) }}"
                    class="btn ent-btn btn-light text-primary border-0 shadow-sm px-3 py-2 fs--1">
                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Request Jadwal
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="card-body p-3 p-md-4">
        <div class="row g-3">
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-primary">
                    <div class="fw-bold text-uppercase text-primary fs--2">Total Kode</div>
                    <div class="fs-1 fw-bold text-primary ent-mono mt-1">{{ $totalShifts }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-success">
                    <div class="fw-bold text-uppercase text-success fs--2">Aktif</div>
                    <div class="fs-1 fw-bold text-success ent-mono mt-1">{{ $activeShifts }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-info">
                    <div class="fw-bold text-uppercase text-info fs--2">Shift Kerja</div>
                    <div class="fs-1 fw-bold text-info ent-mono mt-1">{{ $workShifts }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-warning">
                    <div class="fw-bold text-uppercase text-warning fs--2">Lembur</div>
                    <div class="fs-1 fw-bold text-warning ent-mono mt-1">{{ $overtimeCnt }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-secondary">
                    <div class="fw-bold text-uppercase text-secondary fs--2">On Call</div>
                    <div class="fs-1 fw-bold ent-mono mt-1">{{ $oncallCnt }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="ent-stat-box border-start border-2 border-danger">
                    <div class="fw-bold text-uppercase text-danger fs--2">Libur / Cuti</div>
                    <div class="fs-1 fw-bold text-danger ent-mono mt-1">{{ $offLeaveCnt }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show ent-card mb-3 fs--1" role="alert">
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

<div class="row g-3 align-items-start fs-2">
    <!-- Kolom Kiri: Form Tambah Kode Shift -->
    <div class="col-lg-4">
        <div class="ent-card">
            <div class="p-3 px-4 ent-section-head d-flex align-items-center gap-2">
                <div class="icon-badge icon-emerald"><i class="fas fa-plus"></i></div>
                <div>
                    <h6 class="mb-0 fw-bold fs-1">Tambah Kode Shift Baru</h6>
                    <small class="opacity-75 fs--2">Master jam kerja &amp; warna</small>
                </div>
            </div>

            <div class="card-body p-4 fs--1">
                <form method="POST" action="{{ route('setting_jadwal_jam.store', ['akses' => $akses, 'id' => $code]) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Kode Shift</label>
                            <input type="text" name="shift_code" class="form-control form-control-sm ent-mono text-uppercase" placeholder="P1, S1, S16" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Urutan</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm ent-mono" value="10" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs--2 text-uppercase">Nama / Keterangan</label>
                            <input type="text" name="shift_name" class="form-control form-control-sm" placeholder="Pagi 1 / Siang 1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs--2 text-uppercase">Kategori</label>
                            <select name="category" class="form-select form-select-sm" required>
                                @foreach($categories as $catKey => $catLabel)
                                <option value="{{ $catKey }}">{{ $catLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Jam Mulai</label>
                            <input type="time" name="start_time" class="form-control form-control-sm ent-mono">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Jam Selesai</label>
                            <input type="time" name="end_time" class="form-control form-control-sm ent-mono">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Warna BG</label>
                            <input type="color" name="color_bg" class="form-control form-control-color w-100" value="#dbeafe">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold fs--2 text-uppercase">Warna Teks</label>
                            <input type="color" name="color_text" class="form-control form-control-color w-100" value="#1e3a8a">
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="cross_midnight" value="1" id="addCrossMidnight">
                                <label class="form-check-label fs--2 fw-bold" for="addCrossMidnight">Lintas Hari</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_off" value="1" id="addIsOff">
                                <label class="form-check-label fs--2 fw-bold" for="addIsOff">Hitung Libur/OFF</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs--2 text-uppercase">Catatan</label>
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Opsional">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addActive" checked>
                                <label class="form-check-label fs--2 fw-bold" for="addActive">Aktif</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-grid">
                        <button type="submit" class="btn btn-success ent-btn btn-sm">
                            <i class="fas fa-save me-1"></i>Simpan Kode Shift
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Tabel Daftar Kode & Jam Shift -->
    <div class="col-lg-8">
        <div class="ent-card">
            <div class="p-3 px-4 ent-section-head d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-badge icon-purple"><i class="fas fa-list-ol"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-1">Daftar Kode &amp; Jam Shift</h6>
                        <small class="opacity-75 fs--2">{{ $totalShifts }} kode terdaftar</small>
                    </div>
                </div>
                <input type="search" id="shiftSearchInput" class="form-control form-control-sm" style="max-width:220px;" placeholder="Cari kode / nama / jam...">
            </div>

            <div class="card-body p-3 p-md-4">
                <div class="table-responsive">
                    <table id="tableShiftCodes" class="table table-hover align-middle table-custom w-100">
                        <thead>
                            <tr class="fs--2">
                                <th style="width:62px;">Urut</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Jam Kerja</th>
                                <th>Preview</th>
                                <th>Status</th>
                                <th class="text-end" style="width:145px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="fs--1">
                            @forelse($shifts as $s)
                            <tr class="shift-row">
                                <td class="text-center ent-mono fs--2">{{ $s->sort_order }}</td>
                                <td class="fw-bold ent-mono">{{ $s->shift_code }}</td>
                                <td>{{ $s->shift_name }}</td>
                                <td class="fs--2">{{ $categories[$s->category] ?? $s->category }}</td>
                                <td class="text-nowrap ent-mono fs--2">
                                    @if($s->start_time && $s->end_time)
                                        {{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }}
                                        @if($s->cross_midnight)
                                            <span class="ent-badge bg-dark text-white ms-1" style="font-size:0.65rem;">Lintas</span>
                                        @endif
                                    @else
                                        <span class="opacity-50">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="ent-badge ent-mono fs--2" style="background:{{ $s->color_bg }};color:{{ $s->color_text }};border:1px solid rgba(0,0,0,.15);">
                                        {{ $s->shift_code }}
                                    </span>
                                </td>
                                <td>
                                    <span class="ent-badge fs--2 {{ $s->is_active ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                                        {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-outline-primary btn-sm ent-btn py-0 px-2 fs--2"
                                            data-bs-toggle="modal" data-bs-target="#modalEditShift{{ $s->id }}">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('setting_jadwal_jam.destroy', ['akses' => $akses, 'id' => $code, 'shiftId' => $s->id]) }}"
                                            class="d-inline form-delete-shift" data-shift-code="{{ $s->shift_code }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm ent-btn py-0 px-2 fs--2">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit Kode Shift -->
                            <div class="modal fade" id="modalEditShift{{ $s->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form method="POST" action="{{ route('setting_jadwal_jam.update', ['akses' => $akses, 'id' => $code, 'shiftId' => $s->id]) }}" class="modal-content ent-card border-0">
                                        @csrf
                                        <div class="p-3 px-4 ent-section-head d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-0 fw-bold fs-1">Edit Kode Shift</h6>
                                                <small class="opacity-75 fs--2 ent-mono">{{ $s->shift_code }}</small>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body p-4 fs--1">
                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Kode Shift</label>
                                                    <input type="text" name="shift_code" class="form-control form-control-sm ent-mono text-uppercase" value="{{ $s->shift_code }}" required>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Urutan</label>
                                                    <input type="number" name="sort_order" class="form-control form-control-sm ent-mono" value="{{ $s->sort_order }}">
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Nama</label>
                                                    <input type="text" name="shift_name" class="form-control form-control-sm" value="{{ $s->shift_name }}" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Kategori</label>
                                                    <select name="category" class="form-select form-select-sm" required>
                                                        @foreach($categories as $catKey => $catLabel)
                                                        <option value="{{ $catKey }}" {{ $s->category === $catKey ? 'selected' : '' }}>{{ $catLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Jam Mulai</label>
                                                    <input type="time" name="start_time" class="form-control form-control-sm ent-mono" value="{{ $s->start_time ? substr($s->start_time, 0, 5) : '' }}">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Jam Selesai</label>
                                                    <input type="time" name="end_time" class="form-control form-control-sm ent-mono" value="{{ $s->end_time ? substr($s->end_time, 0, 5) : '' }}">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Warna BG</label>
                                                    <input type="color" name="color_bg" class="form-control form-control-color w-100" value="{{ $s->color_bg }}">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Warna Teks</label>
                                                    <input type="color" name="color_text" class="form-control form-control-color w-100" value="{{ $s->color_text }}">
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="cross_midnight" value="1" {{ $s->cross_midnight ? 'checked' : '' }}>
                                                        <label class="form-check-label fs--2 fw-bold">Lintas Hari</label>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="is_off" value="1" {{ $s->is_off ? 'checked' : '' }}>
                                                        <label class="form-check-label fs--2 fw-bold">Hitung Libur/OFF</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-bold fs--2 text-uppercase">Catatan</label>
                                                    <input type="text" name="notes" class="form-control form-control-sm" value="{{ $s->notes }}">
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $s->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label fs--2 fw-bold">Aktif</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer px-4 py-3" style="border-top:1px solid var(--ent-grid-border);">
                                            <button type="button" class="btn btn-secondary btn-sm ent-btn" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary btn-sm ent-btn px-4">
                                                <i class="fas fa-save me-1"></i>Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center opacity-75 py-4">Belum ada data kode shift.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function() {
        const searchInput = document.getElementById('shiftSearchInput');
        const rows = document.querySelectorAll('#tableShiftCodes tbody tr.shift-row');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                rows.forEach(tr => {
                    tr.style.display = (!q || tr.textContent.toLowerCase().includes(q)) ? '' : 'none';
                });
            });
        }

        document.querySelectorAll('.form-delete-shift').forEach(form => {
            form.addEventListener('submit', function(e) {
                const codeShift = this.dataset.shiftCode || '';
                if (typeof Swal === 'undefined') {
                    if (!confirm(`Hapus kode shift ${codeShift}?`)) e.preventDefault();
                    return;
                }
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus Kode Shift?',
                    text: `Kode shift ${codeShift} akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then(res => {
                    if (res.isConfirmed) form.submit();
                });
            });
        });
    })();
</script>
@endsection
