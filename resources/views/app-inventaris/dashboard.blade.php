@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.26);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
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
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.24);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-hero-banner::before {
        content: '';
        position: absolute;
        top: -45%;
        right: -5%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
        pointer-events: none;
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

    .hover-lift {
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        border-color: rgba(79, 70, 229, 0.55) !important;
        box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.16) !important;
    }

    .bg-gradient-primary { background: linear-gradient(135deg, #4f46e5, #4338ca); }
    .bg-gradient-success { background: linear-gradient(135deg, #059669, #047857); }
    .bg-gradient-warning { background: linear-gradient(135deg, #d97706, #b45309); }
    .bg-gradient-info    { background: linear-gradient(135deg, #0284c7, #0369a1); }
    .bg-gradient-danger  { background: linear-gradient(135deg, #e11d48, #be123c); }
    .bg-gradient-purple  { background: linear-gradient(135deg, #7c3aed, #5b21b6); }

    .module-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        flex-shrink: 0;
        font-size: 1.15rem;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.16);
    }

    .stat-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.05rem;
        background-color: rgba(79, 70, 229, 0.1);
        border: 1px solid var(--ent-grid-border);
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        font-size: 0.82rem;
    }

    .ent-btn:hover {
        transform: translateY(-1px);
    }

    .hr-search-input {
        border: 1px solid var(--ent-grid-border);
        border-radius: 10px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        font-size: 0.82rem;
        padding: 7px 12px 7px 34px;
        min-width: 220px;
    }

    .hr-search-input:focus {
        border-color: var(--ent-indigo);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        outline: none;
    }

    .ent-accordion-item {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        background-color: transparent !important;
        overflow: hidden;
    }

    .ent-accordion-button {
        background-color: rgba(79, 70, 229, 0.04) !important;
        color: var(--bs-body-color) !important;
        box-shadow: none !important;
    }

    .ent-accordion-button:not(.collapsed) {
        background-color: rgba(79, 70, 229, 0.1) !important;
    }

    .ent-accordion-body {
        background-color: var(--bs-body-bg, var(--ent-surface));
        border-top: 1px solid var(--ent-grid-border);
    }
</style>
@endsection

@section('content')
@php
    $stats = $inventoryStats ?? [
        'total_aset'   => 1420,
        'dipinjam'     => 184,
        'perawatan'    => 12,
        'stok_menipis' => 5,
        'tersedia_pct' => 86,
        'terpakai_pct' => 13,
        'issue_pct'    => 1,
    ];
    $periodeAudit = $periodeAudit ?? now()->translatedFormat('F Y');
    $namaUser     = $namaPegawai ?? (Auth::user()->fullname ?? Auth::user()->name ?? 'Admin Aset');

    $moduls = [
        [
            'title'       => 'Master Data Aset',
            'badge'       => 'Katalog & Kategori',
            'badge_bg'    => 'rgba(79, 70, 229, 0.14)',
            'badge_color' => '#6366f1',
            'badge_border'=> 'rgba(79, 70, 229, 0.3)',
            'icon'        => 'fas fa-boxes',
            'gradient'    => 'bg-gradient-primary',
            'btn_class'   => 'btn-outline-primary',
            'cta'         => 'Lihat Data Aset',
            'url'         => $routes['master'] ?? '#',
            'desc'        => 'Kelola data seluruh aset perusahaan, spesifikasi barang, nomor seri, harga perolehan, dan lokasi penyimpanan.',
        ],
        [
            'title'       => 'Sirkulasi & Peminjaman',
            'badge'       => 'Check-in / Check-out',
            'badge_bg'    => 'rgba(16, 185, 129, 0.15)',
            'badge_color' => '#10b981',
            'badge_border'=> 'rgba(16, 185, 129, 0.35)',
            'icon'        => 'fas fa-people-carry',
            'gradient'    => 'bg-gradient-success',
            'btn_class'   => 'btn-outline-success',
            'cta'         => 'Input Peminjaman',
            'url'         => $routes['sirkulasi'] ?? '#',
            'desc'        => 'Catat alur peminjaman aset oleh pegawai, verifikasi kondisi sebelum & sesudah dipinjam, serta riwayat penanggung jawab.',
        ],
        [
            'title'       => 'Barcode & Label QR',
            'badge'       => 'Cetak & Scan Label',
            'badge_bg'    => 'rgba(2, 132, 199, 0.15)',
            'badge_color' => '#0284c7',
            'badge_border'=> 'rgba(2, 132, 199, 0.35)',
            'icon'        => 'fas fa-qrcode',
            'gradient'    => 'bg-gradient-info',
            'btn_class'   => 'btn-outline-info',
            'cta'         => 'Cetak Barcode',
            'url'         => $routes['barcode'] ?? '#',
            'desc'        => 'Generate barcode atau QR Code unik untuk ditempel pada aset, mempermudah proses audit dan scan barang.',
        ],
        [
            'title'       => 'Stock Opname',
            'badge'       => 'Verifikasi Fisik',
            'badge_bg'    => 'rgba(245, 158, 11, 0.16)',
            'badge_color' => '#d97706',
            'badge_border'=> 'rgba(245, 158, 11, 0.38)',
            'icon'        => 'fas fa-clipboard-check',
            'gradient'    => 'bg-gradient-warning',
            'btn_class'   => 'btn-outline-warning',
            'cta'         => 'Mulai Opname',
            'url'         => $routes['opname'] ?? '#',
            'desc'        => 'Lakukan penghitungan fisik persediaan secara rutin, bandingkan data sistem vs fisik, dan sesuaikan selisih (adjustment).',
        ],
        [
            'title'       => 'Perawatan & Service',
            'badge'       => 'Preventive Maintenance',
            'badge_bg'    => 'rgba(124, 58, 237, 0.15)',
            'badge_color' => '#7c3aed',
            'badge_border'=> 'rgba(124, 58, 237, 0.35)',
            'icon'        => 'fas fa-tools',
            'gradient'    => 'bg-gradient-purple',
            'btn_class'   => 'btn-outline-primary',
            'cta'         => 'Jadwal Perawatan',
            'url'         => $routes['maintenance'] ?? '#',
            'desc'        => 'Jadwalkan servis berkala, catat riwayat kerusakan, estimasi biaya perbaikan, serta status garansi aset.',
        ],
        [
            'title'       => 'Mutasi & Disposal',
            'badge'       => 'Transfer & Penghapusan',
            'badge_bg'    => 'rgba(225, 29, 72, 0.15)',
            'badge_color' => '#e11d48',
            'badge_border'=> 'rgba(225, 29, 72, 0.35)',
            'icon'        => 'fas fa-trash-alt',
            'gradient'    => 'bg-gradient-danger',
            'btn_class'   => 'btn-outline-danger',
            'cta'         => 'Kelola Mutasi',
            'url'         => $routes['mutasi'] ?? '#',
            'desc'        => 'Kelola alur perpindahan aset antar cabang/ruangan, serta proses penghapusan aset yang sudah rusak berat atau habis umur ekonomis.',
        ],
    ];
@endphp

<!-- 1. HERO BANNER MODERN -->
<div class="card ent-hero-banner text-white mb-4">
    <div class="card-body p-4 p-lg-5 position-relative" style="z-index: 2;">
        <div class="row align-items-center gy-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                    <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        <i class="fas fa-boxes me-1"></i> Asset &amp; Inventory Management System
                    </span>
                    <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Pusat Kendali Aset</span>
                </div>
                <h3 class="text-white fw-bold mb-2" style="letter-spacing: -0.02em;">
                    Pusat Kendali Aset &amp; Stok, <span style="color: #93c5fd;">{{ $namaUser }}</span>!
                </h3>
                <p class="mb-4 small" style="color: #cbd5e1; max-width: 580px; line-height: 1.6;">
                    Sistem pemantauan barang inventaris, pelacakan posisi aset perusahaan, manajemen peminjaman, serta penjadwalan pemeliharaan rutin secara akurat.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#modul-inventaris" class="btn ent-btn btn-light text-primary px-4 py-2 shadow-sm">
                        <i class="fas fa-th-large me-2"></i>Modul Inventaris
                    </a>
                    <a href="#ringkasan-aset" class="btn ent-btn btn-outline-light px-4 py-2">
                        <i class="fas fa-chart-bar me-2"></i>Status Aset
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="p-3 rounded-4" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); backdrop-filter: blur(8px);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-white-50">Ringkasan Gudang</span>
                        <span class="badge bg-success rounded-pill px-2.5 py-1" style="font-size: 0.68rem;">AUDIT READY</span>
                    </div>
                    <div class="fw-bold font-mono-code mb-1" style="font-size: 0.92rem;">
                        <i class="fas fa-calendar-alt me-1 text-info"></i> {{ now()->translatedFormat('d M Y') }}
                    </div>
                    <div class="small" style="color: #cbd5e1;">
                        Periode opname aktif: <strong>{{ $periodeAudit }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. QUICK STATS / INFORMATION CARDS -->
<div class="row g-3 mb-4" id="ringkasan-aset">
    <div class="col-sm-6 col-xl-3">
        <div class="ent-card hover-lift h-100 border-start border-4 border-primary">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="text-uppercase opacity-75 mb-1 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.04em;">Total Item Aset</div>
                    <h5 class="mb-0 text-primary fw-bold font-mono-code">
                        {{ number_format($stats['total_aset']) }} <span class="small opacity-75 fw-semibold">Unit</span>
                    </h5>
                    <small class="opacity-75" style="font-size: 0.72rem;">Tercatat di sistem</small>
                </div>
                <div class="stat-icon-box text-primary">
                    <i class="fas fa-cubes"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ent-card hover-lift h-100 border-start border-4 border-info">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="text-uppercase opacity-75 mb-1 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.04em;">Sedang Dipinjam</div>
                    <h5 class="mb-0 text-info fw-bold font-mono-code">
                        {{ number_format($stats['dipinjam']) }} <span class="small opacity-75 fw-semibold">Item</span>
                    </h5>
                    <small class="opacity-75" style="font-size: 0.72rem;">Oleh pegawai / unit</small>
                </div>
                <div class="stat-icon-box text-info">
                    <i class="fas fa-hand-holding"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ent-card hover-lift h-100 border-start border-4 border-warning">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="text-uppercase opacity-75 mb-1 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.04em;">Perlu Perawatan</div>
                    <h5 class="mb-0 text-warning fw-bold font-mono-code">
                        {{ number_format($stats['perawatan']) }} <span class="small opacity-75 fw-semibold">Aset</span>
                    </h5>
                    <small class="opacity-75" style="font-size: 0.72rem;">Jadwal maintenance</small>
                </div>
                <div class="stat-icon-box text-warning">
                    <i class="fas fa-wrench"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ent-card hover-lift h-100 border-start border-4 border-danger">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="text-uppercase opacity-75 mb-1 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.04em;">Stok Menipis (Low)</div>
                    <h5 class="mb-0 text-danger fw-bold font-mono-code">
                        {{ number_format($stats['stok_menipis']) }} <span class="small opacity-75 fw-semibold">Kategori</span>
                    </h5>
                    <small class="opacity-75" style="font-size: 0.72rem;">Perlu restock</small>
                </div>
                <div class="stat-icon-box text-danger">
                    <i class="fas fa-dolly-flatbed"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2B. DISTRIBUSI STATUS ASET -->
<div class="ent-card mb-4">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <span class="fw-bold text-uppercase opacity-75" style="font-size: 0.72rem; letter-spacing: 0.04em;">Distribusi Status Aset</span>
            <div class="d-flex flex-wrap gap-3 small font-mono-code">
                <span class="text-success"><i class="fas fa-circle me-1" style="font-size: 0.65rem;"></i>Tersedia {{ $stats['tersedia_pct'] }}%</span>
                <span class="text-info"><i class="fas fa-circle me-1" style="font-size: 0.65rem;"></i>Dipinjam {{ $stats['terpakai_pct'] }}%</span>
                <span class="text-warning"><i class="fas fa-circle me-1" style="font-size: 0.65rem;"></i>Service {{ $stats['issue_pct'] }}%</span>
            </div>
        </div>
        <div class="progress rounded-pill" style="height: 8px; background-color: rgba(79, 70, 229, 0.12);">
            <div class="progress-bar bg-success" style="width: {{ $stats['tersedia_pct'] }}%"></div>
            <div class="progress-bar bg-info" style="width: {{ $stats['terpakai_pct'] }}%"></div>
            <div class="progress-bar bg-warning" style="width: {{ $stats['issue_pct'] }}%"></div>
        </div>
    </div>
</div>

<!-- 3. MODUL-MODUL INVENTARIS -->
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3" id="modul-inventaris">
    <div>
        <h5 class="mb-0 fw-bold"><i class="fas fa-cubes text-primary me-2"></i>Modul Utama Aplikasi</h5>
        <p class="opacity-75 small mb-0">Fitur pengelolaan rantai pasok barang, aset kantor, dan pelacakan riwayat lokasi.</p>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="position-relative">
            <i class="fas fa-search text-muted position-absolute" style="left: 11px; top: 50%; transform: translateY(-50%); font-size: 0.78rem;"></i>
            <input type="text" id="filterModulInventaris" class="hr-search-input" placeholder="Cari modul inventaris...">
        </div>
        <span class="ent-badge" style="background: rgba(79, 70, 229, 0.12); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.28);">
            6 Modul Aktif
        </span>
    </div>
</div>

<div class="row g-3 mb-4" id="daftarModulInventaris">
    @foreach($moduls as $modul)
        <div class="col-md-6 col-xl-4 inv-modul-item">
            <div class="ent-card hover-lift h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="module-icon {{ $modul['gradient'] }} text-white me-3">
                            <i class="{{ $modul['icon'] }}"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold inv-modul-title">{{ $modul['title'] }}</h6>
                            <span class="ent-badge" style="background: {{ $modul['badge_bg'] }}; color: {{ $modul['badge_color'] }}; border: 1px solid {{ $modul['badge_border'] }};">
                                {{ $modul['badge'] }}
                            </span>
                        </div>
                    </div>
                    <p class="opacity-75 small mb-4 inv-modul-desc">{{ $modul['desc'] }}</p>
                    <a href="{{ $modul['url'] }}" class="btn ent-btn {{ $modul['btn_class'] }} rounded-pill w-100 mt-auto">
                        {{ $modul['cta'] }} <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- 4. BANNER AUDIT & MONITORING -->
<div class="ent-card mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-md-5 p-3">
            <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=800&q=80"
                alt="Asset Tracking Management"
                class="img-fluid rounded-3 w-100" style="max-height: 185px; object-fit: cover;">
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <span class="ent-badge mb-2" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.35);">
                    Transparansi Gudang
                </span>
                <h5 class="fw-bold mb-2">Kontrol Penuh Aset Perusahaan Anda</h5>
                <p class="opacity-75 small mb-3" style="line-height: 1.6;">
                    Cegah kehilangan aset, lacak penanggung jawab secara langsung, dan pastikan setiap nilai investasi barang berharga perusahaan tercatat rapi serta terpelihara dengan baik.
                </p>
                <a href="{{ $routes['laporan'] ?? '#' }}" class="btn ent-btn btn-primary rounded-pill px-4">
                    <i class="fas fa-file-export me-1"></i> Cetak Laporan Aset
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 5. ACCORDION FAQ INVENTARIS -->
<div class="ent-card mb-3" id="faq-inventaris">
    <div class="card-header py-3 px-4" style="background-color: rgba(79, 70, 229, 0.06);">
        <div class="d-flex align-items-center">
            <div class="stat-icon-box text-info me-3" style="width: 36px; height: 36px;">
                <i class="fas fa-question-circle"></i>
            </div>
            <h6 class="mb-0 fw-bold">Pertanyaan Sering Diajukan (FAQ Inventaris &amp; Aset)</h6>
        </div>
    </div>
    <div class="card-body p-3 p-md-4">
        <div class="accordion accordion-flush" id="accordionInventoryFAQ">
            <div class="accordion-item ent-accordion-item mb-2">
                <h2 class="accordion-header" id="faqInv1">
                    <button class="accordion-button ent-accordion-button collapsed fw-bold small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInv1">
                        <i class="fas fa-qrcode me-2 text-primary"></i> Bagaimana cara menambahkan label QR Code pada aset baru?
                    </button>
                </h2>
                <div class="accordion-collapse collapse" id="collapseInv1" data-bs-parent="#accordionInventoryFAQ">
                    <div class="accordion-body ent-accordion-body opacity-75 small">
                        Setelah mendaftarkan item di modul <strong>Master Data Aset</strong>, sistem akan secara otomatis membuat kode QR unik. Anda tinggal masuk ke modul <strong>Barcode &amp; Label QR</strong> untuk mencetaknya ke printer label.
                    </div>
                </div>
            </div>

            <div class="accordion-item ent-accordion-item mb-2">
                <h2 class="accordion-header" id="faqInv2">
                    <button class="accordion-button ent-accordion-button collapsed fw-bold small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInv2">
                        <i class="fas fa-sync me-2 text-warning"></i> Berapa kali Stock Opname idealnya dilakukan?
                    </button>
                </h2>
                <div class="accordion-collapse collapse" id="collapseInv2" data-bs-parent="#accordionInventoryFAQ">
                    <div class="accordion-body ent-accordion-body opacity-75 small">
                        Jadwal Stock Opname umumnya dilakukan per triwulan (3 bulan) atau per semester (6 bulan) untuk barang aset tetap, sedangkan persediaan konsumsi (consumable items) dilakukan setiap akhir bulan.
                    </div>
                </div>
            </div>

            <div class="accordion-item ent-accordion-item">
                <h2 class="accordion-header" id="faqInv3">
                    <button class="accordion-button ent-accordion-button collapsed fw-bold small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInv3">
                        <i class="fas fa-exchange-alt me-2 text-danger"></i> Apa prosedur jika aset rusak saat dipinjam?
                    </button>
                </h2>
                <div class="accordion-collapse collapse" id="collapseInv3" data-bs-parent="#accordionInventoryFAQ">
                    <div class="accordion-body ent-accordion-body opacity-75 small">
                        Peminjam wajib melaporkannya pada modul <strong>Sirkulasi &amp; Peminjaman</strong> dengan memilih status kondisi <em>"Rusak"</em>. Petugas inventaris akan merujuk barang tersebut ke modul <strong>Perawatan &amp; Service</strong> untuk diperbaiki atau dilakukan penghapusan jika rusak total.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('filterModulInventaris');
        if (!searchInput) return;

        searchInput.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            document.querySelectorAll('.inv-modul-item').forEach(function (card) {
                const title = (card.querySelector('.inv-modul-title')?.textContent || '').toLowerCase();
                const desc  = (card.querySelector('.inv-modul-desc')?.textContent || '').toLowerCase();
                card.style.display = (!keyword || title.includes(keyword) || desc.includes(keyword)) ? '' : 'none';
            });
        });
    });
</script>
@endsection
