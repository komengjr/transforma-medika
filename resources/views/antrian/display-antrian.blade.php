<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian Pemanggilan | RSUD Innoventra Healthcare</title>

    <!-- Bootstrap 5 CSS, FontAwesome & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           ENTERPRISE HEALTHCARE DISPLAY THEME
           (SYNC WITH PATIENT LIST UI)
           ========================================= */
        :root {
            --ent-indigo: #4f46e5;
            --ent-indigo-dark: #4338ca;
            --ent-indigo-deep: #1e1b4b;
            --ent-indigo-soft: rgba(79, 70, 229, 0.10);
            --ent-grid-border: rgba(99, 102, 241, 0.28);
            --ent-emerald: #059669;
            --ent-sky: #0284c7;
            --ent-amber: #d97706;
            --ent-rose: #e11d48;
            --ent-surface: rgba(255, 255, 255, 0.94);
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }

        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }

        /* Mengunci layar penuh 100vh tanpa scrollbar utama */
        html,
        body {
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            margin: 0;
            padding: 0;
            background:
                radial-gradient(circle at 10% 12%, rgba(79, 70, 229, 0.14), transparent 38%),
                radial-gradient(circle at 90% 88%, rgba(2, 132, 199, 0.12), transparent 40%),
                #eef2ff;
            color: #0f172a;
        }

        body {
            display: grid;
            grid-template-rows: auto auto 1fr auto;
            gap: 10px;
            padding: 10px 12px;
        }

        /* Hero Header Banner - Enterprise Indigo/Slate */
        .ent-header-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
            border: 1px solid rgba(99, 102, 241, 0.35);
            border-radius: 16px;
            box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
            color: #ffffff;
            position: relative;
            overflow: hidden;
            padding: 8px 18px;
        }

        .ent-header-banner::before {
            content: '';
            position: absolute;
            top: -55%;
            right: -4%;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }

        .ent-glass-pill {
            background: rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            color: #ffffff;
        }

        .ent-badge {
            border-radius: 9999px;
            padding: 3px 10px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            font-size: 0.65rem;
            letter-spacing: 0.03em;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75);
            animation: pulseDot 1.8s infinite;
            margin-right: 5px;
        }

        @keyframes pulseDot {
            0% {
                box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75);
            }
            70% {
                box-shadow: 0 0 0 7px rgba(56, 189, 248, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(56, 189, 248, 0);
            }
        }

        /* =========================================
           BARIS 5 LOKET PEMANGGILAN ATAS
           ========================================= */
        .top-loket-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 10px;
        }

        .loket-top-card {
            background: var(--ent-surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--ent-grid-border);
            border-top: 3.5px solid var(--ent-indigo);
            border-radius: 14px;
            padding: 8px 10px;
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.07);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease, background-color 0.22s ease;
        }

        .loket-top-card.loket-farmasi {
            border-top-color: #059669;
        }

        .loket-top-card.loket-umum {
            border-top-color: #4f46e5;
        }

        .loket-top-card.loket-perusahaan {
            border-top-color: #0284c7;
        }

        .loket-top-card.loket-bpjs {
            border-top-color: #d97706;
        }

        .loket-top-card.is-active-call {
            background: linear-gradient(145deg, #ffffff 0%, #eef2ff 100%);
            border-color: var(--ent-indigo);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2), 0 10px 22px -4px rgba(79, 70, 229, 0.28);
            transform: translateY(-2px);
        }

        .loket-top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
            margin-bottom: 4px;
        }

        .loket-top-pill {
            font-size: 0.62rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 2px 8px;
            border-radius: 9999px;
            background: rgba(79, 70, 229, 0.11);
            color: var(--ent-indigo-dark);
            border: 1px solid rgba(79, 70, 229, 0.25);
        }

        .loket-farmasi .loket-top-pill {
            background: rgba(5, 150, 105, 0.12);
            color: #047857;
            border-color: rgba(5, 150, 105, 0.3);
        }

        .loket-perusahaan .loket-top-pill {
            background: rgba(2, 132, 199, 0.12);
            color: #0369a1;
            border-color: rgba(2, 132, 199, 0.3);
        }

        .loket-bpjs .loket-top-pill {
            background: rgba(217, 119, 6, 0.14);
            color: #b45309;
            border-color: rgba(217, 119, 6, 0.35);
        }

        .loket-top-name {
            font-size: 0.72rem;
            font-weight: 800;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 2px;
        }

        .loket-top-number {
            font-size: clamp(1.45rem, 2.7vh, 2.05rem);
            font-weight: 800;
            color: #0f172a;
            line-height: 1.05;
            letter-spacing: 0.5px;
        }

        .loket-top-card.is-active-call .loket-top-number {
            background: linear-gradient(135deg, #0f172a 0%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .loket-top-sub {
            font-size: 0.62rem;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Adaptive Enterprise Card */
        .ent-card {
            background: var(--ent-surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--ent-grid-border);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        /* Layout Grid Utama Presisi 1 Halaman */
        .main-grid {
            display: grid;
            grid-template-columns: 38% 1fr;
            gap: 10px;
            min-height: 0;
            height: 100%;
        }

        /* Frame Video / Media (Sisi Kiri) */
        .card-ad {
            display: grid;
            grid-template-rows: auto 1fr;
            height: 100%;
        }

        .ad-header {
            background: rgba(79, 70, 229, 0.09);
            border-bottom: 2px solid rgba(79, 70, 229, 0.35);
            color: #0f172a;
            padding: 8px 14px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .ad-content-wrapper {
            position: relative;
            background: #0f172a;
            width: 100%;
            height: 100%;
        }

        .ad-content-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        /* Kontainer Sisi Kanan (Panggilan + Grid Antrian) */
        .right-section {
            display: grid;
            grid-template-rows: 42% 1fr;
            gap: 10px;
            height: 100%;
            min-height: 0;
        }

        /* CARD PANGGILAN UTAMA */
        .card-main {
            background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
            border: 1.5px solid rgba(79, 70, 229, 0.35);
            border-radius: 16px;
            box-shadow: 0 10px 26px -4px rgba(79, 70, 229, 0.16);
            padding: 10px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .card-main::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -5%;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .card-main.is-calling {
            border-color: var(--ent-indigo);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.18), 0 16px 34px -6px rgba(79, 70, 229, 0.32);
            animation: callPulse 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes callPulse {
            0% {
                transform: scale(0.98);
            }
            50% {
                transform: scale(1.012);
            }
            100% {
                transform: scale(1);
            }
        }

        .call-header-badge {
            background: rgba(79, 70, 229, 0.12);
            border: 1px solid rgba(79, 70, 229, 0.3);
            color: var(--ent-indigo-dark);
            font-weight: 800;
            padding: 3px 14px;
            border-radius: 9999px;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            z-index: 1;
        }

        .nomor-utama {
            font-size: clamp(2.6rem, 4.8vh, 4rem);
            font-weight: 800;
            background: linear-gradient(135deg, #0f172a 0%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.05;
            margin: 4px 0 3px;
            letter-spacing: 1px;
            z-index: 1;
        }

        .loket-utama {
            font-size: clamp(0.95rem, 1.8vh, 1.25rem);
            font-weight: 700;
            color: #334155;
            line-height: 1.15;
            margin-bottom: 6px;
            z-index: 1;
        }

        .counter-utama {
            font-size: clamp(0.82rem, 1.45vh, 0.98rem);
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            padding: 5px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
            letter-spacing: 0.02em;
            z-index: 1;
        }

        /* GRID PANEL ANTRIAN BAWAH */
        .bottom-panels {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            min-height: 0;
            height: 100%;
        }

        .bg-side {
            background: var(--ent-surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid var(--ent-grid-border);
            padding: 9px 12px;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-rows: auto 1fr;
            height: 100%;
            min-height: 0;
            overflow: hidden;
        }

        .side-title {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #0f172a;
            border-bottom: 2px solid rgba(79, 70, 229, 0.35);
            padding-bottom: 6px;
            margin-bottom: 7px;
        }

        /* AREA SCROLL KONSISTEN */
        .scroll-container {
            overflow-y: auto;
            padding-right: 4px;
            height: 100%;
            min-height: 0;
        }

        .scroll-container::-webkit-scrollbar {
            width: 5px;
        }

        .scroll-container::-webkit-scrollbar-track {
            background: rgba(79, 70, 229, 0.05);
            border-radius: 10px;
        }

        .scroll-container::-webkit-scrollbar-thumb {
            background: rgba(79, 70, 229, 0.35);
            border-radius: 10px;
        }

        /* GRID CARD KECIL */
        .grid-riwayat {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(92px, 1fr));
            gap: 7px;
        }

        /* CARD UNTUK BELUM DIPANGGIL */
        .card-antrian-menunggu {
            background: rgba(245, 158, 11, 0.08);
            border: 1px solid rgba(245, 158, 11, 0.4);
            border-radius: 11px;
            padding: 6px 4px;
            text-align: center;
            transition: transform 0.16s ease, background-color 0.16s ease;
        }

        .card-antrian-menunggu:hover {
            transform: translateY(-1px);
            background: rgba(245, 158, 11, 0.14);
        }

        .no-antrian-menunggu {
            font-size: 1.15rem;
            font-weight: 800;
            color: #b45309;
            line-height: 1.05;
        }

        /* CARD UNTUK SUDAH DIPANGGIL */
        .card-antrian-kecil {
            background: rgba(79, 70, 229, 0.05);
            border: 1px solid var(--ent-grid-border);
            border-radius: 11px;
            padding: 6px 4px;
            text-align: center;
            transition: transform 0.16s ease, background-color 0.16s ease;
        }

        .card-antrian-kecil:hover {
            transform: translateY(-1px);
            background: rgba(79, 70, 229, 0.10);
        }

        .no-antrian-kecil {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--ent-indigo-dark);
            line-height: 1.05;
        }

        .nama-loket-kecil {
            font-size: 0.62rem;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin: 2px 0;
        }

        .badge-loket-kecil {
            background: rgba(79, 70, 229, 0.14);
            border: 1px solid rgba(79, 70, 229, 0.35);
            color: var(--ent-indigo-dark);
            font-size: 0.56rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 9999px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .badge-waiting-kecil {
            background: rgba(245, 158, 11, 0.16);
            border: 1px solid rgba(245, 158, 11, 0.45);
            color: #b45309;
            font-size: 0.56rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 9999px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        /* Running Text Bar - Enterprise Dark Bar */
        .running-text-bar {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 6px 14px;
            font-size: 0.82rem;
            font-weight: 500;
            border: 1px solid rgba(99, 102, 241, 0.35);
            box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.25);
            overflow: hidden;
        }

        .ticker-viewport {
            overflow: hidden;
            white-space: nowrap;
            flex: 1;
            min-width: 0;
        }

        .ticker-track {
            display: inline-block;
            padding-left: 100%;
            animation: tickerScroll 26s linear infinite;
        }

        .running-text-bar:hover .ticker-track {
            animation-play-state: paused;
        }

        @keyframes tickerScroll {
            0% {
                transform: translateX(0%);
            }
            100% {
                transform: translateX(-100%);
            }
        }
    </style>
</head>

<body>

    <!-- 1. HEADER HERO BANNER ENTERPRISE -->
    <div class="ent-header-banner d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0 position-relative" style="z-index: 2;">
            <div class="ent-glass-pill d-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 44px; height: 44px;">
                <img src="{{ asset('img/dashboard.png') }}" alt="Logo" class="img-fluid" width="28"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';" />
                <i class="fa-solid fa-hospital-user fs-5 text-info" style="display: none;"></i>
            </div>
            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        <span class="live-dot"></span> LIVE SYSTEM
                    </span>
                    <span style="color: #94a3b8; font-size: 0.7rem; font-weight: 600;">v2.4 Medical Suite</span>
                </div>
                <h5 class="fw-bold mb-0 text-truncate" style="letter-spacing: -0.02em; color: #ffffff; font-size: 1.05rem;">
                    RSUD Innoventra Healthcare <span class="fw-normal" style="color: #cbd5e1; font-size: 0.85rem;">• Display Antrian</span>
                </h5>
            </div>
        </div>

        <div class="ent-glass-pill px-3 py-1 text-end shrink-0 position-relative" style="z-index: 2;">
            <div class="fw-bold font-mono-code" style="font-size: 0.9rem; color: #ffffff; line-height: 1.15;">
                <i class="fa-regular fa-clock me-1 text-info"></i><span id="liveClock">00:00:00 WIB</span>
            </div>
            <div style="font-size: 0.65rem; font-weight: 600; color: #cbd5e1;" id="liveDate">Sabtu, 28 November 2026</div>
        </div>
    </div>

    <!-- 2. BARIS 5 LOKET PEMANGGILAN DI BAGIAN ATAS -->
    <div class="top-loket-grid">
        <!-- Loket 1: Outlet Farmasi -->
        <div class="loket-top-card loket-farmasi" id="topLoketCard1" data-loket="1">
            <div class="loket-top-header">
                <span class="loket-top-pill font-mono-code">LOKET 1</span>
                <i class="fa-solid fa-pills" style="color: #059669; font-size: 0.8rem;"></i>
            </div>
            <div class="loket-top-name" title="Outlet Farmasi">Outlet Farmasi</div>
            <div class="loket-top-number font-mono-code" id="topLoketNum1">---</div>
            <div class="loket-top-sub" id="topLoketStatus1">Siap Melayani</div>
        </div>

        <!-- Loket 2: Outlet Pendaftaran Pasien Umum 1 -->
        <div class="loket-top-card loket-umum" id="topLoketCard2" data-loket="2">
            <div class="loket-top-header">
                <span class="loket-top-pill font-mono-code">LOKET 2</span>
                <i class="fa-solid fa-user-check" style="color: #4f46e5; font-size: 0.8rem;"></i>
            </div>
            <div class="loket-top-name" title="Pendaftaran Pasien Umum 1">Pendaftaran Umum 1</div>
            <div class="loket-top-number font-mono-code" id="topLoketNum2">---</div>
            <div class="loket-top-sub" id="topLoketStatus2">Siap Melayani</div>
        </div>

        <!-- Loket 3: Outlet Pendaftaran Pasien Umum 2 -->
        <div class="loket-top-card loket-umum" id="topLoketCard3" data-loket="3">
            <div class="loket-top-header">
                <span class="loket-top-pill font-mono-code">LOKET 3</span>
                <i class="fa-solid fa-user-check" style="color: #4f46e5; font-size: 0.8rem;"></i>
            </div>
            <div class="loket-top-name" title="Pendaftaran Pasien Umum 2">Pendaftaran Umum 2</div>
            <div class="loket-top-number font-mono-code" id="topLoketNum3">---</div>
            <div class="loket-top-sub" id="topLoketStatus3">Siap Melayani</div>
        </div>

        <!-- Loket 4: Pendaftaran Perusahaan -->
        <div class="loket-top-card loket-perusahaan" id="topLoketCard4" data-loket="4">
            <div class="loket-top-header">
                <span class="loket-top-pill font-mono-code">LOKET 4</span>
                <i class="fa-solid fa-building-user" style="color: #0284c7; font-size: 0.8rem;"></i>
            </div>
            <div class="loket-top-name" title="Pendaftaran Perusahaan">Pendaftaran Perusahaan</div>
            <div class="loket-top-number font-mono-code" id="topLoketNum4">---</div>
            <div class="loket-top-sub" id="topLoketStatus4">Siap Melayani</div>
        </div>

        <!-- Loket 5: Asuransi / BPJS -->
        <div class="loket-top-card loket-bpjs" id="topLoketCard5" data-loket="5">
            <div class="loket-top-header">
                <span class="loket-top-pill font-mono-code">LOKET 5</span>
                <i class="fa-solid fa-shield-heart" style="color: #d97706; font-size: 0.8rem;"></i>
            </div>
            <div class="loket-top-name" title="Asuransi / BPJS">Asuransi / BPJS</div>
            <div class="loket-top-number font-mono-code" id="topLoketNum5">---</div>
            <div class="loket-top-sub" id="topLoketStatus5">Siap Melayani</div>
        </div>
    </div>

    <!-- 3. MAIN GRID LAYOUT (PRESISI FIT SCREEN) -->
    <div class="main-grid">

        <!-- FRAME IKLAN / VIDEO (SISI KIRI) -->
        <div class="ent-card card-ad">
            <div class="ad-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-circle-play me-2" style="color: var(--ent-indigo);"></i> Informasi Health Care</span>
                <span class="ent-badge" style="background: rgba(79, 70, 229, 0.14); border: 1px solid rgba(79, 70, 229, 0.35); color: var(--ent-indigo-dark);">
                    <i class="fa-solid fa-film me-1"></i>MEDIA
                </span>
            </div>
            <div class="ad-content-wrapper">
                <video autoplay loop muted playsinline id="videoIklan">
                    <source src="{{ asset('storage/display/antrian.mp4') }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            </div>
        </div>

        <!-- SISI KANAN: CARD PANGGILAN & DAFTAR ANTRIAN -->
        <div class="right-section">

            <!-- CARD PANGGILAN UTAMA -->
            <div class="card-main" id="mainCallCard">
                <div class="call-header-badge" id="callStatusBadge">
                    <i class="fa-solid fa-bullhorn me-1"></i> SEDANG DIPANGGIL
                </div>

                <div class="nomor-utama font-mono-code" id="displayNomor">---</div>
                <div class="loket-utama" id="displayLoket">Silakan Menunggu</div>

                <div>
                    <div class="counter-utama font-mono-code" id="displayCounter">
                        <i class="fa-solid fa-arrow-right-to-city me-2"></i>Menunggu...
                    </div>
                </div>
            </div>

            <!-- GRID PANEL DAFTAR ANTRIAN -->
            <div class="bottom-panels">

                <!-- PANEL 1: BELUM DIPANGGIL -->
                <div class="bg-side">
                    <div class="side-title d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-hourglass-half me-1.5" style="color: var(--ent-amber);"></i>Belum Dipanggil</span>
                        <span class="ent-badge font-mono-code" style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.4); color: #b45309;" id="totalMenunggu">0 Antrian</span>
                    </div>

                    <div class="scroll-container">
                        <div class="grid-riwayat" id="listMenunggu">
                            <!-- Data antrian menunggu diisi via JS -->
                        </div>
                    </div>
                </div>

                <!-- PANEL 2: SUDAH DIPANGGIL -->
                <div class="bg-side">
                    <div class="side-title d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-circle-check me-1.5" style="color: var(--ent-indigo);"></i>Sudah Dipanggil</span>
                        <span class="ent-badge font-mono-code" style="background: rgba(79, 70, 229, 0.14); border: 1px solid rgba(79, 70, 229, 0.35); color: var(--ent-indigo-dark);" id="totalRiwayat">Riwayat</span>
                    </div>

                    <div class="scroll-container">
                        <div class="grid-riwayat" id="listRiwayat">
                            <!-- Data riwayat panggilan diisi via JS -->
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- 4. RUNNING TEXT BAWAH -->
    <div class="running-text-bar d-flex align-items-center">
        <span class="ent-badge me-3 px-3 py-1 shrink-0" style="background: rgba(225, 29, 72, 0.22); border: 1px solid rgba(251, 113, 133, 0.45); color: #fda4af;">
            <i class="fa-solid fa-bullhorn me-1.5"></i> Pengumuman
        </span>
        <div class="ticker-viewport">
            <div class="ticker-track">
                Selamat Datang di RSUD Innoventra Healthcare. Jagalah kebersihan lingkungan rumah sakit. Harap menyiapkan kartu identitas dan BPJS/Asuransi sebelum menuju loket pendaftaran. &nbsp;&nbsp;&bull;&nbsp;&nbsp; Terima kasih atas kepercayaan Anda menggunakan layanan kesehatan kami.
            </div>
        </div>
    </div>

    <!-- JavaScript Logic -->
    <script>
        let lastCalledId = null;
        let lastCalledTime = null;
        let callHighlightTimeout = null;

        // Jam & Tanggal Real-Time
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const dateString = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

            document.getElementById('liveClock').textContent = timeString + ' WIB';
            document.getElementById('liveDate').textContent = dateString;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Autoplay Video
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('videoIklan');
            if (video) {
                video.play().catch(error => {
                    console.log('Autoplay ditahan oleh browser:', error);
                });
            }
        });

        function triggerCallHighlight(activeLoketNo = null) {
            const card = document.getElementById('mainCallCard');
            if (card) {
                card.classList.remove('is-calling');
                void card.offsetWidth;
                card.classList.add('is-calling');
            }

            document.querySelectorAll('.loket-top-card').forEach(el => {
                el.classList.remove('is-active-call');
            });
            if (activeLoketNo) {
                const activeCard = document.getElementById(`topLoketCard${activeLoketNo}`);
                if (activeCard) {
                    activeCard.classList.add('is-active-call');
                }
            }

            if (callHighlightTimeout) {
                clearTimeout(callHighlightTimeout);
            }
            callHighlightTimeout = setTimeout(() => {
                if (card) card.classList.remove('is-calling');
            }, 6000);
        }

        // Pembaruan Otomatis 5 Kartu Loket Atas
        function updateTopLoketCards(data) {
            const latestPerLoket = {};

            if (Array.isArray(data.riwayat_panggilan)) {
                data.riwayat_panggilan.forEach(row => {
                    const noLoket = Number(row.nomor_loket_pemanggil || row.loket_id || 0);
                    if (noLoket >= 1 && noLoket <= 5 && !latestPerLoket[noLoket]) {
                        latestPerLoket[noLoket] = row;
                    }
                });
            }

            if (data.sedang_dipanggil) {
                const activeNo = Number(data.sedang_dipanggil.nomor_loket_pemanggil || data.sedang_dipanggil.loket_id || 0);
                if (activeNo >= 1 && activeNo <= 5) {
                    latestPerLoket[activeNo] = data.sedang_dipanggil;
                }
            }

            for (let i = 1; i <= 5; i++) {
                const numEl = document.getElementById(`topLoketNum${i}`);
                const statusEl = document.getElementById(`topLoketStatus${i}`);
                const cardEl = document.getElementById(`topLoketCard${i}`);
                const record = latestPerLoket[i];

                if (record && record.nomor_antrian) {
                    numEl.textContent = record.nomor_antrian;
                    const isSedangDipanggil = data.sedang_dipanggil && Number(data.sedang_dipanggil.id) === Number(record.id);
                    statusEl.textContent = isSedangDipanggil ? 'Sedang Dipanggil' : 'Terakhir Dipanggil';
                    if (cardEl) {
                        cardEl.classList.toggle('is-active-call', Boolean(isSedangDipanggil));
                    }
                } else {
                    numEl.textContent = '---';
                    statusEl.textContent = 'Siap Melayani';
                    if (cardEl) {
                        cardEl.classList.remove('is-active-call');
                    }
                }
            }
        }

        // FUNGSI SUARA PEMANGGILAN DENGAN CHIME BANDARA & VOICE FEMALE NATURAL
        function panggilSuaraAntrian(nomorAntrian, nomorLoket) {
            const bellAudio = new Audio("{{ asset('storage/display/sound.mp3') }}");

            bellAudio.play().then(() => {
                bellAudio.onended = function() {
                    if ('speechSynthesis' in window) {
                        let ejaNomor = nomorAntrian.split('').join(' ');
                        let teksPanggilan = `Panggilan nomor antrian, ${ejaNomor}. Silakan menuju ke loket, ${nomorLoket}.`;

                        let utterance = new SpeechSynthesisUtterance(teksPanggilan);
                        utterance.lang = 'id-ID';
                        utterance.rate = 0.80;
                        utterance.pitch = 0.95;
                        utterance.volume = 1;

                        let voices = window.speechSynthesis.getVoices();
                        let selectedVoice = voices.find(voice =>
                            voice.lang.includes('id') && (
                                voice.name.includes('Google') ||
                                voice.name.includes('Female') ||
                                voice.name.includes('Natural') ||
                                voice.name.includes('Gadis')
                            )
                        );

                        if (!selectedVoice) {
                            selectedVoice = voices.find(voice => voice.lang.includes('id') || voice.lang.includes('IND'));
                        }

                        if (selectedVoice) {
                            utterance.voice = selectedVoice;
                        }

                        window.speechSynthesis.speak(utterance);
                    } else {
                        console.log('Browser tidak mendukung Web Speech API');
                    }
                };
            }).catch(e => {
                console.log('Autoplay audio ditahan browser. Klik area layar TV sekali.', e);
            });
        }

        if ('speechSynthesis' in window) {
            window.speechSynthesis.onvoiceschanged = function() {
                window.speechSynthesis.getVoices();
            };
        }

        // Fetch Data Antrian Real-Time
        async function fetchDisplayData() {
            try {
                const res = await fetch("{{ route('antrian.display.data') }}");
                const data = await res.json();

                // 0. Perbarui 5 Kartu Loket Atas
                updateTopLoketCards(data);

                // 1. Antrian Sedang Dipanggil Utama
                if (data.success && data.sedang_dipanggil) {
                    const item = data.sedang_dipanggil;
                    const nomorLoket = item.nomor_loket_pemanggil || 1;

                    document.getElementById('displayNomor').textContent = item.nomor_antrian;
                    document.getElementById('displayLoket').textContent = item.loket ? item.loket.nama_loket : 'Loket';
                    document.getElementById('displayCounter').innerHTML = `<i class="fa-solid fa-arrow-right-to-city me-2"></i>KE LOKET ${nomorLoket}`;

                    if (lastCalledId !== item.id || lastCalledTime !== item.waktu_panggil) {
                        lastCalledId = item.id;
                        lastCalledTime = item.waktu_panggil;
                        triggerCallHighlight(nomorLoket);
                        panggilSuaraAntrian(item.nomor_antrian, nomorLoket);
                    }
                } else {
                    document.getElementById('displayNomor').textContent = "---";
                    document.getElementById('displayLoket').textContent = "Silakan Menunggu";
                    document.getElementById('displayCounter').innerHTML = `<i class="fa-solid fa-arrow-right-to-city me-2"></i>Menunggu...`;
                    document.getElementById('mainCallCard').classList.remove('is-calling');

                    lastCalledId = null;
                    lastCalledTime = null;
                }

                // 2. Render Antrian BELUM DIPANGGIL (Menunggu)
                let htmlMenunggu = '';
                if (data.antrian_menunggu && data.antrian_menunggu.length > 0) {
                    document.getElementById('totalMenunggu').textContent = `${data.antrian_menunggu.length} Antrian`;
                    data.antrian_menunggu.forEach(row => {
                        const namaLoket = row.loket ? row.loket.nama_loket : 'Loket';
                        htmlMenunggu += `
                            <div class="card-antrian-menunggu">
                                <div class="no-antrian-menunggu font-mono-code">${row.nomor_antrian}</div>
                                <div class="nama-loket-kecil" title="${namaLoket}">${namaLoket}</div>
                                <span class="badge-waiting-kecil">Menunggu</span>
                            </div>
                        `;
                    });
                } else {
                    document.getElementById('totalMenunggu').textContent = `0 Antrian`;
                    htmlMenunggu = '<div class="text-muted text-center w-100 py-3 small fw-semibold"><i class="fa-regular fa-folder-open me-1"></i> Tidak ada antrian</div>';
                }
                document.getElementById('listMenunggu').innerHTML = htmlMenunggu;

                // 3. Render Antrian SUDAH DIPANGGIL (Riwayat)
                let htmlRiwayat = '';
                if (data.riwayat_panggilan && data.riwayat_panggilan.length > 0) {
                    document.getElementById('totalRiwayat').textContent = `${data.riwayat_panggilan.length} Panggilan`;
                    data.riwayat_panggilan.forEach(row => {
                        const namaLoket = row.loket ? row.loket.nama_loket : 'Loket';
                        htmlRiwayat += `
                            <div class="card-antrian-kecil">
                                <div class="no-antrian-kecil font-mono-code">${row.nomor_antrian}</div>
                                <div class="nama-loket-kecil" title="${namaLoket}">${namaLoket}</div>
                                <span class="badge-loket-kecil">Loket ${row.nomor_loket_pemanggil || 1}</span>
                            </div>
                        `;
                    });
                } else {
                    document.getElementById('totalRiwayat').textContent = `Riwayat`;
                    htmlRiwayat = '<div class="text-muted text-center w-100 py-3 small fw-semibold"><i class="fa-regular fa-clock me-1"></i> Belum ada riwayat</div>';
                }
                document.getElementById('listRiwayat').innerHTML = htmlRiwayat;

            } catch (err) {
                console.error('Error fetching display:', err);
            }
        }

        setInterval(fetchDisplayData, 3000);
        fetchDisplayData();
    </script>
</body>

</html>
