@extends('layouts.layouts')

@section('base.css')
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
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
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
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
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

    .ent-input,
    .ent-select {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        font-size: 0.82rem !important;
    }

    .ent-input:focus,
    .ent-select:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .pb-checkerboard {
        background-color: #f8fafc;
        background-image:
            linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
            linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    }

    .pb-frame-card {
        width: 126px;
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pb-frame-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.12);
    }

    .pb-asset-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px;
    }

    .pb-upload-strip {
        border: 1px dashed rgba(99, 102, 241, 0.45);
        border-radius: 12px;
        padding: 14px;
        background: rgba(79, 70, 229, 0.04);
    }
</style>
@endsection

@section('content')
<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-camera-retro fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-sliders-h me-1"></i> STUDIO CONFIGURATOR
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Master Aset &amp; Frame Photobooth</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master <span class="fw-normal" style="color: #cbd5e1;">Setup Photobooth</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola master data organisasi, logo, background, dan frame transparan photobooth Anda.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="ent-badge" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff;">
                            <i class="fas fa-building me-1"></i> Total: {{ count($photobooths) }} Organisasi
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Alert Notifications --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
    <div class="d-flex align-items-center">
        <i class="fas fa-check-circle fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
    <div class="d-flex align-items-start">
        <i class="fas fa-exclamation-triangle fs-5 me-2 mt-1"></i>
        <div>
            <strong class="d-block mb-1">Gagal Menyimpan Data:</strong>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- 2. FORM TAMBAH ORGANISASI -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
        <i class="fas fa-plus-circle text-primary"></i>
        <h6 class="mb-0 fw-bold">Tambah Organisasi Baru</h6>
    </div>
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form action="{{ route('photobooth.setup.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;">
                        Kode Organisasi (Unik) <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="org_code" class="form-control ent-input font-mono-code"
                        placeholder="Contoh: PRAMITA-PTK" value="{{ old('org_code') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;">
                        Nama Organisasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="org_name" class="form-control ent-input"
                        placeholder="Contoh: Pramita Lab Pontianak" value="{{ old('org_name') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;">
                        Logo Organisasi
                    </label>
                    <input type="file" name="logo" class="form-control ent-input" accept="image/*">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-uppercase" style="font-size: 0.65rem;">
                        Background Utama
                    </label>
                    <input type="file" name="background" class="form-control ent-input" accept="image/*">
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn ent-btn ent-btn-primary px-4 py-2">
                    <i class="fas fa-cloud-upload-alt me-1"></i> Simpan Organisasi Baru
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. DAFTAR PHOTOBOOTH ORGANISASI -->
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
        <i class="fas fa-layer-group text-primary"></i> Daftar Photobooth Organisasi
    </h6>
    <span class="badge rounded-pill bg-secondary px-3 py-2">Total: {{ count($photobooths) }} Organisasi</span>
</div>

@forelse($photobooths as $pb)
@php
$logoUrl = $pb->logo_path
    ? (str_contains($pb->logo_path, 'photobooth/') ? asset('storage/' . $pb->logo_path) : asset('storage/photobooth/' . $pb->logo_path))
    : null;

$bgUrl = $pb->bg_path
    ? (str_contains($pb->bg_path, 'photobooth/') ? asset('storage/' . $pb->bg_path) : asset('storage/photobooth/' . $pb->bg_path))
    : null;
@endphp

<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-dark text-white px-2.5 py-1.5 font-mono-code">{{ $pb->org_code }}</span>
            <h6 class="fw-bold mb-0">{{ $pb->org_name }}</h6>
        </div>
        <a href="{{ route('photobooth.client_v2', $pb->org_code) }}" target="_blank"
            class="btn btn-sm btn-outline-primary ent-btn px-3 py-1.5">
            <i class="fas fa-external-link-alt me-1"></i> Buka Canvas Photobooth
        </a>
    </div>

    <div class="card-body p-3 p-md-4 ent-body-surface">
        <div class="row g-4">
            <!-- Kolom Kiri: Master Assets -->
            <div class="col-lg-4">
                <div class="pb-asset-box mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted mb-2 d-block" style="font-size: 0.65rem;">
                        <i class="fas fa-certificate me-1 text-primary"></i> Logo Resmi
                    </label>
                    @if($logoUrl)
                    <div class="p-3 rounded-3 text-center border">
                        <img src="{{ $logoUrl }}" height="56" style="object-fit: contain; max-width: 100%;" alt="Logo {{ $pb->org_name }}">
                    </div>
                    @else
                    <div class="text-center py-3 text-muted small rounded-3 border">
                        <i class="fas fa-image fs-4 d-block mb-1 opacity-50"></i> Belum ada logo
                    </div>
                    @endif
                </div>

                <div class="pb-asset-box">
                    <label class="form-label fw-bold small text-uppercase text-muted mb-2 d-block" style="font-size: 0.65rem;">
                        <i class="fas fa-photo-video me-1 text-primary"></i> Background Canvas
                    </label>
                    @if($bgUrl)
                    <div class="p-1 rounded-3 border overflow-hidden text-center">
                        <img src="{{ $bgUrl }}" height="110" class="w-100 rounded-2" style="object-fit: cover;" alt="Background {{ $pb->org_name }}">
                    </div>
                    @else
                    <div class="text-center py-4 text-muted small rounded-3 border">
                        <i class="fas fa-palette fs-4 d-block mb-1 opacity-50"></i> Default Gradient
                    </div>
                    @endif
                </div>
            </div>

            <!-- Kolom Kanan: Frames Gallery & Upload -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 small text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                        <i class="fas fa-th-large me-1 text-primary"></i> Frame Transparan (Overlay PNG)
                    </h6>
                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                        {{ count($pb->frames) }} Frame
                    </span>
                </div>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    @forelse($pb->frames as $frame)
                    @php
                    $frameUrl = str_contains($frame->frame_path, 'photobooth/')
                        ? asset('storage/' . $frame->frame_path)
                        : asset('storage/photobooth/' . $frame->frame_path);
                    $orient = strtolower($frame->orientation ?? 'portrait');
                    @endphp
                    <div class="pb-frame-card ent-body-surface">
                        <div class="pb-checkerboard p-2 text-center d-flex align-items-center justify-content-center position-relative" style="height: 92px;">
                            <span class="position-absolute top-0 start-0 m-1.5 badge {{ $orient === 'portrait' ? 'bg-primary' : 'bg-success' }}" style="font-size: 0.6rem;">
                                {{ ucfirst($orient) }}
                            </span>
                            <img src="{{ $frameUrl }}" alt="{{ $frame->frame_name }}" style="max-height: 76px; max-width: 100%; object-fit: contain;">
                        </div>
                        <div class="p-2 text-center border-top">
                            <small class="fw-bold d-block text-truncate" title="{{ $frame->frame_name }}">
                                {{ $frame->frame_name }}
                            </small>
                        </div>
                    </div>
                    @empty
                    <div class="w-100 p-4 text-center rounded-3 border" style="border-style: dashed !important;">
                        <i class="fas fa-file-image fs-3 text-muted d-block mb-1 opacity-50"></i>
                        <span class="text-muted small">Belum ada overlay frame untuk organisasi ini.</span>
                    </div>
                    @endforelse
                </div>

                <div class="pb-upload-strip">
                    <label class="form-label fw-bold small text-uppercase mb-2 d-block" style="font-size: 0.65rem;">
                        <i class="fas fa-plus-square me-1 text-primary"></i> Upload Frame Baru (PNG Transparan)
                    </label>
                    <form action="{{ route('photobooth.setup.frame.store', $pb->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-2 align-items-center">
                            <div class="col-md-3">
                                <input type="text" name="frame_name" class="form-control form-control-sm ent-input"
                                    placeholder="Nama / Judul Frame" required>
                            </div>
                            <div class="col-md-3">
                                <select name="orientation" class="form-select form-select-sm ent-select" required>
                                    <option value="portrait" selected>Portrait</option>
                                    <option value="landscape">Landscape</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="file" name="frame_image" class="form-control form-control-sm ent-input"
                                    accept="image/png" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm ent-btn ent-btn-primary w-100 py-2">
                                    <i class="fas fa-plus me-1"></i> Add
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="ent-card">
    <div class="card-body p-5 text-center ent-body-surface">
        <i class="fas fa-camera-slash fs-1 text-muted mb-2 opacity-50"></i>
        <h6 class="fw-bold mt-2">Belum Ada Data Photobooth</h6>
        <p class="text-muted small mb-0">Silakan tambahkan organisasi baru di atas untuk mulai membuat studio photobooth.</p>
    </div>
</div>
@endforelse
@endsection
