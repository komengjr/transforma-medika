<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ambil Tiket Antrian | RSUD Innoventra Healthcare</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- FontAwesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet" />

    <!-- SweetAlert2 CSS & JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Canvas Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        /* =========================================
           ENTERPRISE HEALTHCARE KIOSK THEME
           (SYNC WITH DISPLAY & PATIENT LIST UI)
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
            user-select: none;
            box-sizing: border-box;
        }

        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }

        html,
        body {
            height: 100vh;
            width: 100vw;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        body {
            background:
                radial-gradient(circle at 10% 12%, rgba(79, 70, 229, 0.14), transparent 38%),
                radial-gradient(circle at 90% 88%, rgba(2, 132, 199, 0.12), transparent 40%),
                #eef2ff;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            padding: 12px 18px;
            gap: 10px;
        }

        /* HERO HEADER BANNER ENTERPRISE */
        .ent-header-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
            border: 1px solid rgba(99, 102, 241, 0.35);
            border-radius: 16px;
            box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
            color: #ffffff;
            position: relative;
            overflow: hidden;
            padding: 10px 20px;
            flex-shrink: 0;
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
            font-size: 0.66rem;
            letter-spacing: 0.04em;
        }

        .kiosk-prompt-bar {
            background: var(--ent-surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--ent-grid-border);
            border-radius: 14px;
            padding: 8px 18px;
            box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-shrink: 0;
        }

        .kiosk-title {
            font-weight: 800;
            font-size: 1.15rem;
            color: #0f172a;
            margin: 0;
            letter-spacing: -0.015em;
        }

        .kiosk-subtitle {
            color: #475569;
            font-weight: 600;
            font-size: 0.82rem;
            margin: 0;
        }

        /* LOKET WRAPPER & BALANCED FLEX 2 BARIS */
        .loket-wrapper {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            min-height: 0;
            padding: 2px 0;
        }

        .loket-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-content: center;
            gap: 14px;
            width: 100%;
            max-width: 1400px;
            height: 100%;
            max-height: 100%;
        }

        .loket-card-wrapper {
            flex: 0 0 calc((100% / var(--cols-per-row)) - 14px);
            height: calc(50% - 10px);
            max-height: 280px;
        }

        /* CARD LOKET ENTERPRISE */
        .loket-card {
            background: var(--ent-surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 14px 12px;
            text-align: center;
            transition: all 0.24s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 0 6px 20px -4px rgba(15, 23, 42, 0.08);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--ent-grid-border);
            border-top: 4px solid var(--ent-indigo);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            height: 100%;
            width: 100%;
        }

        .loket-card:hover {
            transform: translateY(-4px) scale(1.012);
            box-shadow: 0 14px 28px -6px rgba(79, 70, 229, 0.2);
            border-color: rgba(79, 70, 229, 0.45);
        }

        .loket-card:active {
            transform: translateY(-1px) scale(0.985);
        }

        /* VARIASI WARNA CARD SELARAS TEMA */
        .card-loket-1 {
            border-top-color: #4f46e5;
        }

        .card-loket-1 .icon-box {
            background: rgba(79, 70, 229, 0.12);
            color: #4338ca;
            border: 1px solid rgba(79, 70, 229, 0.25);
        }

        .card-loket-1 .btn-antrian {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
        }

        .card-loket-2 {
            border-top-color: #059669;
        }

        .card-loket-2 .icon-box {
            background: rgba(5, 150, 105, 0.12);
            color: #047857;
            border: 1px solid rgba(5, 150, 105, 0.25);
        }

        .card-loket-2 .btn-antrian {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.28);
        }

        .card-loket-3 {
            border-top-color: #d97706;
        }

        .card-loket-3 .icon-box {
            background: rgba(217, 119, 6, 0.12);
            color: #b45309;
            border: 1px solid rgba(217, 119, 6, 0.25);
        }

        .card-loket-3 .btn-antrian {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.28);
        }

        .card-loket-4 {
            border-top-color: #0284c7;
        }

        .card-loket-4 .icon-box {
            background: rgba(2, 132, 199, 0.12);
            color: #0369a1;
            border: 1px solid rgba(2, 132, 199, 0.25);
        }

        .card-loket-4 .btn-antrian {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.28);
        }

        .card-loket-5 {
            border-top-color: #7c3aed;
        }

        .card-loket-5 .icon-box {
            background: rgba(124, 58, 237, 0.12);
            color: #6d28d9;
            border: 1px solid rgba(124, 58, 237, 0.25);
        }

        .card-loket-5 .btn-antrian {
            background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.28);
        }

        .loket-meta-badge {
            font-size: 0.62rem;
            font-weight: 700;
            color: #4338ca;
            background: rgba(79, 70, 229, 0.08);
            border: 1px solid rgba(79, 70, 229, 0.2);
            border-radius: 9999px;
            padding: 2px 9px;
            letter-spacing: 0.04em;
        }

        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            transition: all 0.24s ease;
            margin-bottom: 4px;
            flex-shrink: 0;
        }

        .loket-card:hover .icon-box {
            transform: translateY(-2px) scale(1.05);
        }

        .loket-info {
            width: 100%;
            margin-bottom: 4px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .loket-title {
            font-size: 1.08rem;
            color: #0f172a;
            margin-bottom: 2px;
            font-weight: 800;
            line-height: 1.2;
        }

        .loket-desc {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 600;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-antrian {
            color: #ffffff;
            border: none;
            font-weight: 700;
            font-size: 0.84rem;
            border-radius: 10px;
            padding: 8px 0;
            width: 100%;
            transition: all 0.22s ease;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        .btn-antrian:hover {
            filter: brightness(1.05);
        }

        /* CUSTOM STYLING UNTUK SWAL TIKET */
        .swal-ticket-box {
            background: linear-gradient(145deg, #f8fafc 0%, #eef2ff 100%);
            border: 1.5px dashed rgba(79, 70, 229, 0.45);
            border-radius: 16px;
            padding: 16px;
            margin-top: 10px;
        }

        .swal-ticket-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 3.4rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0f172a 0%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.05;
            margin: 8px 0;
        }
    </style>
</head>

<body>

    <!-- HEADER HERO BANNER ENTERPRISE -->
    <div class="ent-header-banner d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0 position-relative" style="z-index: 2;">
            <div class="ent-glass-pill d-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 46px; height: 46px;">
                <img src="{{ asset('img/dashboard.png') }}" alt="Logo" class="img-fluid" width="28"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';" />
                <i class="fa-solid fa-hospital fs-5 text-info" style="display: none;"></i>
            </div>
            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        <i class="fa-solid fa-ticket me-1"></i> KIOSK ANTRIAN
                    </span>
                    <span style="color: #94a3b8; font-size: 0.72rem; font-weight: 600;">v2.4 Medical Suite</span>
                </div>
                <h5 class="fw-bold mb-0 text-truncate" style="letter-spacing: -0.02em; color: #ffffff; font-size: 1.08rem;">
                    RSUD Innoventra Healthcare <span class="fw-normal" style="color: #cbd5e1; font-size: 0.86rem;">• Layanan Tiket Mandiri</span>
                </h5>
            </div>
        </div>

        <div class="ent-glass-pill px-3 py-1.5 text-end shrink-0 position-relative" style="z-index: 2;">
            <div class="fw-bold font-mono-code" style="font-size: 0.92rem; color: #ffffff; line-height: 1.15;">
                <i class="fa-regular fa-clock me-1 text-info"></i><span id="kioskClock">00:00:00 WIB</span>
            </div>
            <div style="font-size: 0.68rem; font-weight: 600; color: #cbd5e1;" id="kioskDate">Sabtu, 28 November 2026</div>
        </div>
    </div>

    <!-- PROMPT BAR -->
    <div class="kiosk-prompt-bar">
        <div>
            <h2 class="kiosk-title">Selamat Datang, Silakan Ambil Antrian</h2>
            <p class="kiosk-subtitle">Sentuh kartu loket di bawah sesuai dengan tujuan pelayanan Anda</p>
        </div>
        <span class="ent-badge d-none d-sm-inline-flex" style="background: rgba(79, 70, 229, 0.12); border: 1px solid rgba(79, 70, 229, 0.3); color: #4338ca;">
            <i class="fa-solid fa-hand-pointer me-1.5"></i> Tap To Print
        </span>
    </div>

    @php
    $totalLoket = count($lokets);
    $colsPerRow = $totalLoket > 0 ? ceil($totalLoket / 2) : 1;
    @endphp

    <div class="loket-wrapper">
        <div class="loket-container" style="--cols-per-row: {{ $colsPerRow }};">
            @forelse($lokets as $index => $loket)
            <div class="loket-card-wrapper">
                <div class="loket-card {{ $loket->warna_tema ?? 'card-loket-1' }}" onclick="konfirmasiAntrian({{ $loket->id }}, '{{ $loket->nama_loket }}')">
                    <div class="w-100 d-flex justify-content-between align-items-center mb-1">
                        <span class="loket-meta-badge font-mono-code">LOKET {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <i class="fa-solid fa-circle-chevron-right text-secondary opacity-50" style="font-size: 0.85rem;"></i>
                    </div>

                    <div class="icon-box">
                        <i class="{{ $loket->icon ?? 'fa-solid fa-headset' }}"></i>
                    </div>

                    <div class="loket-info">
                        <div class="loket-title">{{ $loket->nama_loket }}</div>
                        <div class="loket-desc">{{ $loket->deskripsi ?? 'Pelayanan Antrian Pasien' }}</div>
                    </div>

                    <button type="button" class="btn-antrian"><i class="fa-solid fa-print me-2"></i>Ambil Antrian</button>
                </div>
            </div>
            @empty
            <div class="ent-card text-center text-muted w-100 py-5 px-4">
                <i class="fa-solid fa-circle-info fs-3 mb-2" style="color: var(--ent-indigo);"></i>
                <h5 class="fw-bold text-dark mb-1">Belum ada loket pelayanan yang aktif saat ini.</h5>
                <small class="text-secondary">Silakan hubungi petugas informasi atau administrator sistem.</small>
            </div>
            @endforelse
        </div>
    </div>

    <script>
        const clickSound = new Audio("https://assets.mixkit.co/active_storage/sfx/2571/2571-preview.mp3");

        function updateKioskClock() {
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

            const clockEl = document.getElementById('kioskClock');
            const dateEl = document.getElementById('kioskDate');
            if (clockEl) clockEl.textContent = timeString + ' WIB';
            if (dateEl) dateEl.textContent = dateString;
        }
        setInterval(updateKioskClock, 1000);
        updateKioskClock();

        function konfirmasiAntrian(loketId, namaLoket) {
            clickSound.play().catch(() => {});

            // 1. Tampilkan SWAL Konfirmasi
            Swal.fire({
                title: 'Konfirmasi Antrian',
                text: `Apakah Anda yakin ingin mengambil antrian di ${namaLoket}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: '<i class="fa-solid fa-check me-1"></i> Ya, Ambil!',
                cancelButtonText: '<i class="fa-solid fa-xmark me-1"></i> Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    prosesAmbilAntrian(loketId, namaLoket);
                }
            });
        }

        async function prosesAmbilAntrian(loketId, namaLoket) {
            // 2. Tampilkan SWAL Loading saat Server Memproses Data + Mencetak dari Backend
            Swal.fire({
                title: 'Memproses Antrian...',
                html: 'Sistem sedang membuat nomor antrian dan mencetak struk Anda.',
                allowOutsideClick: false,
                customClass: {
                    popup: 'rounded-4'
                },
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Mengirim Request ke Backend (Backend yang mencetak langsung ke Printer ESC/POS)
                const response = await fetch("{{ route('antrian.cetak') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        loket_id: loketId
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Confetti animasi
                    if (typeof confetti === "function") {
                        confetti({
                            particleCount: 80,
                            spread: 70,
                            colors: ['#4f46e5', '#0284c7', '#10b981', '#f59e0b'],
                            origin: {
                                y: 0.6
                            }
                        });
                    }

                    // 3. Tampilkan Swal Sukses + Nomor Antrian (Backend Sudah Cetak Otomatis)
                    Swal.fire({
                        icon: 'success',
                        title: 'Antrian Berhasil Diambil!',
                        html: `
                            <div class="swal-ticket-box">
                                <span class="badge text-uppercase px-3 py-2 mb-2" style="background: rgba(79, 70, 229, 0.14); color: #4338ca; border: 1px solid rgba(79, 70, 229, 0.3);">${namaLoket}</span>
                                <div class="text-muted small fw-semibold">Nomor Antrian Anda:</div>
                                <div class="swal-ticket-number">${data.nomor_antrian}</div>
                                <div class="text-secondary small font-mono-code"><i class="fa-regular fa-clock me-1"></i> ${data.waktu}</div>
                            </div>
                            <p class="text-success fw-bold mt-3 mb-0"><i class="fa-solid fa-check-circle me-1"></i> Struk telah dicetak oleh mesin.</p>
                        `,
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'Selesai',
                        timer: 4000, // Menutup otomatis dalam 4 detik
                        timerProgressBar: true,
                        customClass: {
                            popup: 'rounded-4'
                        }
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memproses Antrian',
                        text: data.message || 'Terjadi kesalahan pada sistem backend.',
                        confirmButtonColor: '#e11d48',
                        customClass: {
                            popup: 'rounded-4'
                        }
                    });
                }

            } catch (error) {
                console.error("Error:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Terputus',
                    text: 'Tidak dapat terhubung ke server antrian.',
                    confirmButtonColor: '#e11d48',
                    customClass: {
                        popup: 'rounded-4'
                    }
                });
            }
        }
    </script>
</body>

</html>
