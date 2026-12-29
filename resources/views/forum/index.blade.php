<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forum Interaksi Live — PT Innoventra Solusi Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .chat-bg {
            background-color: #0b141a;
            background-image:
                radial-gradient(rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                radial-gradient(rgba(16, 185, 129, 0.05) 1px, transparent 1px);
            background-size: 28px 28px;
            background-position: 0 0, 14px 14px;
        }
        .bubble-in {
            border-top-left-radius: 4px;
        }
        .bubble-out {
            border-top-right-radius: 4px;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased overflow-hidden h-[100dvh] w-screen flex flex-col">

    @if(!$device)
        <!-- ═══ TAMPILAN AWAL: REGISTRASI IP / MAC + KODE MASUK ═══ -->
        <header class="border-b border-slate-800 bg-slate-900/90 backdrop-blur shrink-0">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between">
                <a href="/" class="font-bold tracking-tight text-white">INNOVENTRA<span class="text-emerald-400">CHAT</span></a>
                <span class="text-xs font-mono text-slate-400">IP: {{ $detectedIp }}</span>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto flex items-center justify-center p-4 sm:p-6">
            <section class="w-full max-w-md rounded-3xl border border-slate-800 bg-slate-900 p-6 sm:p-8 shadow-2xl">
                <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-400 mb-1.5">Verifikasi Perangkat &amp; Kode Akses</p>
                <h1 class="text-2xl font-bold text-white mb-2">Masuk ke Forum Chat</h1>
                <p class="text-sm text-slate-400 leading-relaxed mb-5">
                    Masukkan kode akses forum dan identitas perangkat Anda untuk mulai berinteraksi secara langsung.
                </p>

                <div class="mb-5 rounded-2xl border border-slate-800 bg-slate-950 p-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-slate-500">IP Terdeteksi</p>
                        <p class="font-mono text-sm text-emerald-400">{{ $detectedIp }}</p>
                    </div>
                    <span class="text-[10px] text-amber-300 bg-amber-500/10 border border-amber-500/30 px-2 py-1 rounded-lg">
                        Privat · Kode Wajib
                    </span>
                </div>

                @if(session('error'))
                    <div class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200 space-y-1">
                        @foreach($errors->all() as $err)
                            <p>• {{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form id="registerForm" action="{{ route('forum.register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Nama Tampilan *</label>
                        <input type="text" name="display_name" value="{{ old('display_name') }}" required placeholder="Contoh: Budi - IT"
                            class="w-full rounded-2xl bg-slate-950 border border-slate-700 px-4 py-3 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">Kode Masuk Forum *</label>
                        <div class="relative">
                            <input id="accessCodeInput" type="password" name="access_code" required autocomplete="off"
                                placeholder="Masukkan kode akses forum"
                                class="w-full rounded-2xl bg-slate-950 border border-slate-700 px-4 py-3 pr-20 text-sm font-mono text-white focus:outline-none focus:border-emerald-500">
                            <button type="button" id="toggleCodeBtn"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white transition-colors">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">MAC Address (Opsional / LAN)</label>
                        <input type="text" name="mac_address" value="{{ old('mac_address') }}" placeholder="AA:BB:CC:DD:EE:FF"
                            class="w-full rounded-2xl bg-slate-950 border border-slate-700 px-4 py-3 text-sm font-mono text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <button type="submit" class="w-full rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm py-3.5 transition-colors">
                        Verifikasi Kode &amp; Mulai Chat →
                    </button>
                </form>
            </section>
        </main>

        <script>
            (function () {
                const btn = document.getElementById('toggleCodeBtn');
                const inp = document.getElementById('accessCodeInput');
                if (btn && inp) {
                    btn.addEventListener('click', function () {
                        const isPwd = inp.type === 'password';
                        inp.type = isPwd ? 'text' : 'password';
                        btn.textContent = isPwd ? 'Sembunyi' : 'Lihat';
                    });
                }

                const regForm = document.getElementById('registerForm');
                if (regForm) {
                    regForm.addEventListener('submit', function () {
                        try {
                            sessionStorage.setItem('forum_auto_fullscreen', '1');
                        } catch (e) {}
                    });
                }
            })();
        </script>
    @else
        <!-- ═══ TAMPILAN CHAT FULLSCREEN: LAYAR PENUH 100% ═══ -->
        <div id="chatFullscreenRoot" class="flex-1 flex min-h-0 w-full h-full bg-slate-950 overflow-hidden">
            <!-- Sidebar Desktop -->
            <aside class="hidden lg:flex lg:w-80 xl:w-96 flex-col bg-slate-900 border-r border-slate-800 overflow-hidden shrink-0">
                <div class="px-4 py-3.5 bg-slate-900 border-b border-slate-800 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-emerald-600/20 border border-emerald-500/40 text-emerald-300 font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(mb_substr($device->display_name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-white truncate">{{ $device->display_name }}</p>
                            <p class="text-[11px] font-mono text-slate-400 truncate">{{ $device->ip_address }}</p>
                        </div>
                    </div>
                    <form action="{{ route('forum.leave') }}" method="POST" class="leave-forum-form">
                        @csrf
                        <button type="submit" title="Ganti Perangkat" class="text-[11px] px-2.5 py-1.5 rounded-lg border border-slate-700 hover:border-rose-500 hover:text-rose-300">
                            Keluar
                        </button>
                    </form>
                </div>

                <!-- Channel List -->
                <div class="p-3 border-b border-slate-800">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 px-2 mb-2">Ruang Diskusi</p>
                    <div class="space-y-1">
                        @foreach($channels as $chKey => $chLabel)
                            <button type="button" data-channel="{{ $chKey }}" data-label="{{ $chLabel }}"
                                class="channel-btn w-full flex items-center justify-between px-3 py-2.5 rounded-2xl text-sm font-medium transition-colors {{ $activeChannel === $chKey ? 'bg-emerald-600/20 text-emerald-300 border border-emerald-500/30' : 'text-slate-300 hover:bg-slate-800/70' }}">
                                <span class="truncate"># {{ $chLabel }}</span>
                                <span class="w-2 h-2 rounded-full shrink-0 {{ $activeChannel === $chKey ? 'bg-emerald-400' : 'bg-slate-700' }}"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Perangkat Aktif -->
                <div class="flex-1 overflow-y-auto p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 px-2 mb-2">
                        Perangkat Terdaftar (<span id="peerCountDesktop">{{ $onlineDevices->count() }}</span>)
                    </p>
                    <ul id="peerListDesktop" class="space-y-1.5">
                        @foreach($onlineDevices as $peer)
                            <li class="flex items-center gap-3 px-3 py-2 rounded-2xl hover:bg-slate-800/50">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold text-slate-200 truncate">{{ $peer->display_name }}</p>
                                    <p class="text-[10px] font-mono text-slate-500 truncate">
                                        {{ $peer->ip_address }}{{ $peer->mac_address ? ' · ' . $peer->mac_address : '' }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Ruang Chat Utama -->
            <section class="flex-1 flex flex-col min-w-0 bg-slate-900 overflow-hidden relative">
                <!-- Chat Header -->
                <header class="px-3 sm:px-5 py-2.5 sm:py-3 bg-slate-900/95 border-b border-slate-800 flex items-center justify-between gap-2 shrink-0 z-10">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <button type="button" id="openDrawerBtn" class="lg:hidden w-9 h-9 rounded-full flex items-center justify-center hover:bg-slate-800 text-slate-300 shrink-0" aria-label="Menu">
                            ☰
                        </button>
                        <div class="w-10 h-10 rounded-full bg-sky-600/20 border border-sky-500/40 text-sky-300 font-bold flex items-center justify-center shrink-0">
                            #
                        </div>
                        <div class="min-w-0">
                            <h1 id="channelTitle" class="font-bold text-sm sm:text-base text-white truncate">
                                # {{ $channels[$activeChannel] ?? $activeChannel }}
                            </h1>
                            <p id="syncStatus" class="text-[11px] text-emerald-400 truncate">● Live · Tersinkron</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                        <!-- Tombol Suara Notifikasi -->
                        <button type="button" id="toggleSoundBtn" title="Suara Notifikasi Aktif"
                            class="w-9 h-9 rounded-full border border-slate-700 hover:border-emerald-500 bg-slate-800/70 text-emerald-300 flex items-center justify-center text-sm transition-colors">
                            🔔
                        </button>

                        <!-- Tombol Layar Penuh (Browser Fullscreen) -->
                        <button type="button" id="toggleFullscreenBtn" title="Layar Penuh"
                            class="w-9 h-9 rounded-full border border-slate-700 hover:border-sky-500 bg-slate-800/70 text-slate-200 flex items-center justify-center text-sm transition-colors">
                            ⛶
                        </button>

                        <a href="{{ route('blog.index') }}" class="hidden sm:inline-flex text-xs px-3 py-1.5 rounded-full border border-slate-700 hover:border-sky-500 text-slate-300">
                            Blog
                        </a>
                        <form action="{{ route('forum.leave') }}" method="POST" class="lg:hidden leave-forum-form">
                            @csrf
                            <button type="submit" class="text-[11px] px-2.5 py-1.5 rounded-full border border-slate-700 text-rose-300">
                                Keluar
                            </button>
                        </form>
                    </div>
                </header>

                <!-- Strip Channel Cepat di HP -->
                <div class="lg:hidden flex items-center gap-1.5 px-3 py-2 bg-slate-950/70 border-b border-slate-800/80 overflow-x-auto no-scrollbar shrink-0">
                    @foreach($channels as $chKey => $chLabel)
                        <button type="button" data-channel="{{ $chKey }}" data-label="{{ $chLabel }}"
                            class="channel-btn px-3 py-1 rounded-full text-xs font-medium shrink-0 {{ $activeChannel === $chKey ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">
                            # {{ $chLabel }}
                        </button>
                    @endforeach
                </div>

                <!-- Area Pesan -->
                <div id="chatBox" class="chat-bg flex-1 overflow-y-auto px-3 sm:px-6 py-4 space-y-2.5"></div>

                <!-- Reply Preview Bar (Pesan yang sedang dibalas) -->
                <div id="replyBar" class="hidden px-3 sm:px-5 py-2.5 border-t border-slate-800 bg-slate-950/95 flex items-center justify-between gap-3 shrink-0">
                    <div class="min-w-0 border-l-4 border-emerald-400 pl-3 py-0.5">
                        <p id="replyAuthor" class="text-xs font-semibold text-emerald-300 truncate"></p>
                        <p id="replyPreview" class="text-xs text-slate-400 truncate"></p>
                    </div>
                    <button type="button" id="cancelReplyBtn" title="Batalkan balasan"
                        class="w-7 h-7 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs shrink-0">
                        ✕
                    </button>
                </div>

                <!-- Sticker Picker -->
                <div id="stickerPanel" class="hidden px-3 sm:px-5 py-3 border-t border-slate-800 bg-slate-950 shrink-0">
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                        @foreach($stickers as $code => $st)
                            <button type="button" data-sticker="{{ $code }}"
                                class="sticker-btn flex flex-col items-center justify-center gap-1 rounded-2xl border border-slate-800 bg-gradient-to-br {{ $st['accent'] }} hover:border-emerald-400 p-2.5 transition-all active:scale-95">
                                <span class="text-2xl sm:text-3xl leading-none">{{ $st['emoji'] }}</span>
                                <span class="text-[10px] sm:text-[11px] font-medium text-slate-200">{{ $st['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Composer Bawah -->
                <form id="chatForm" class="px-2.5 sm:px-4 py-2.5 bg-slate-900 border-t border-slate-800 flex items-end gap-2 shrink-0 pb-[max(0.625rem,env(safe-area-inset-bottom))]">
                    <button type="button" id="toggleStickerBtn" title="Stiker"
                        class="w-11 h-11 rounded-full bg-slate-800 hover:bg-slate-700 text-xl flex items-center justify-center shrink-0 transition-colors">
                        😀
                    </button>
                    <input id="chatInput" type="text" required maxlength="2000" autocomplete="off" placeholder="Ketik pesan..."
                        class="flex-1 min-w-0 rounded-3xl bg-slate-950 border border-slate-700/90 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500">
                    <button type="submit" aria-label="Kirim"
                        class="w-11 h-11 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold flex items-center justify-center shrink-0 transition-colors shadow-lg shadow-emerald-600/20">
                        ➤
                    </button>
                </form>
            </section>
        </div>

        <!-- Mobile Drawer (Daftar Perangkat) -->
        <div id="mobileDrawer" class="fixed inset-0 z-50 hidden lg:hidden">
            <div id="drawerBackdrop" class="fixed inset-0 bg-black/70 backdrop-blur-sm"></div>
            <aside class="relative w-80 max-w-[85vw] h-full bg-slate-900 border-r border-slate-800 flex flex-col z-10">
                <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-sm text-white">{{ $device->display_name }}</p>
                        <p class="text-[11px] font-mono text-emerald-400">{{ $device->ip_address }}</p>
                    </div>
                    <button type="button" id="closeDrawerBtn" class="w-8 h-8 rounded-full bg-slate-800 text-slate-300">✕</button>
                </div>
                <div class="flex-1 overflow-y-auto p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 px-2 mb-2">
                        Perangkat Terdaftar (<span id="peerCountMobile">{{ $onlineDevices->count() }}</span>)
                    </p>
                    <ul id="peerListMobile" class="space-y-1.5"></ul>
                </div>
            </aside>
        </div>

        <script>
            (function () {
                const csrf = document.querySelector('meta[name="csrf-token"]').content;
                const feedUrl = "{{ route('forum.messages.index') }}";
                const storeUrl = "{{ route('forum.messages.store') }}";
                const loginUrl = "{{ route('forum.index') }}";
                const currentDeviceId = {{ $device->id }};
                let activeChannel = "{{ $activeChannel }}";
                let lastId = 0;
                let replyTarget = null;
                let initialHistoryLoaded = false;
                const renderedIds = new Set();

                const chatBox = document.getElementById('chatBox');
                const chatForm = document.getElementById('chatForm');
                const chatInput = document.getElementById('chatInput');
                const channelTitle = document.getElementById('channelTitle');
                const syncStatus = document.getElementById('syncStatus');
                const stickerPanel = document.getElementById('stickerPanel');
                const toggleStickerBtn = document.getElementById('toggleStickerBtn');
                const replyBar = document.getElementById('replyBar');
                const replyAuthor = document.getElementById('replyAuthor');
                const replyPreview = document.getElementById('replyPreview');
                const cancelReplyBtn = document.getElementById('cancelReplyBtn');
                const peerListDesktop = document.getElementById('peerListDesktop');
                const peerCountDesktop = document.getElementById('peerCountDesktop');
                const peerListMobile = document.getElementById('peerListMobile');
                const peerCountMobile = document.getElementById('peerCountMobile');

                // ═══ 1. SUARA NOTIFIKASI PESAN BARU (WEB AUDIO API) ═══
                const toggleSoundBtn = document.getElementById('toggleSoundBtn');
                let soundEnabled = localStorage.getItem('forum_sound_enabled') !== '0';
                let audioCtx = null;

                function ensureAudioContext() {
                    if (!audioCtx) {
                        const Ctx = window.AudioContext || window.webkitAudioContext;
                        if (Ctx) audioCtx = new Ctx();
                    }
                    if (audioCtx && audioCtx.state === 'suspended') {
                        audioCtx.resume().catch(function () {});
                    }
                }

                function updateSoundButtonUI() {
                    if (!toggleSoundBtn) return;
                    toggleSoundBtn.textContent = soundEnabled ? '🔔' : '🔕';
                    toggleSoundBtn.title = soundEnabled ? 'Suara Notifikasi Aktif (Klik untuk bisukan)' : 'Suara Notifikasi Mati (Klik untuk aktifkan)';
                    toggleSoundBtn.classList.toggle('text-emerald-300', soundEnabled);
                    toggleSoundBtn.classList.toggle('text-slate-500', !soundEnabled);
                }

                function playNotificationSound() {
                    if (!soundEnabled) return;
                    try {
                        ensureAudioContext();
                        if (!audioCtx) return;

                        const now = audioCtx.currentTime;
                        // Nada 1 (E5) -> Nada 2 (A5) lembut seperti ping pesan masuk
                        const notes = [
                            { freq: 659.25, start: 0, duration: 0.12 },
                            { freq: 880.00, start: 0.11, duration: 0.22 }
                        ];

                        notes.forEach(function (n) {
                            const osc = audioCtx.createOscillator();
                            const gain = audioCtx.createGain();
                            osc.type = 'sine';
                            osc.frequency.setValueAtTime(n.freq, now + n.start);

                            gain.gain.setValueAtTime(0.0001, now + n.start);
                            gain.gain.exponentialRampToValueAtTime(0.18, now + n.start + 0.02);
                            gain.gain.exponentialRampToValueAtTime(0.0001, now + n.start + n.duration);

                            osc.connect(gain);
                            gain.connect(audioCtx.destination);
                            osc.start(now + n.start);
                            osc.stop(now + n.start + n.duration + 0.02);
                        });
                    } catch (e) {}
                }

                updateSoundButtonUI();
                if (toggleSoundBtn) {
                    toggleSoundBtn.addEventListener('click', function () {
                        soundEnabled = !soundEnabled;
                        localStorage.setItem('forum_sound_enabled', soundEnabled ? '1' : '0');
                        updateSoundButtonUI();
                        if (soundEnabled) playNotificationSound();
                    });
                }

                // ═══ 2. OTOMATIS FULLSCREEN SAAT MODE CHAT ═══
                const toggleFullscreenBtn = document.getElementById('toggleFullscreenBtn');

                function isBrowserFullscreen() {
                    return Boolean(document.fullscreenElement || document.webkitFullscreenElement);
                }

                function updateFullscreenButtonUI() {
                    if (!toggleFullscreenBtn) return;
                    const active = isBrowserFullscreen();
                    toggleFullscreenBtn.textContent = active ? '🗗' : '⛶';
                    toggleFullscreenBtn.title = active ? 'Keluar Layar Penuh' : 'Layar Penuh';
                }

                function enterFullscreenSafe() {
                    if (isBrowserFullscreen()) return;
                    const el = document.documentElement;
                    const req = el.requestFullscreen || el.webkitRequestFullscreen || el.msRequestFullscreen;
                    if (req) {
                        Promise.resolve(req.call(el)).catch(function () {});
                    }
                }

                function exitFullscreenSafe() {
                    if (!isBrowserFullscreen()) return;
                    const exit = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;
                    if (exit) {
                        Promise.resolve(exit.call(document)).catch(function () {});
                    }
                }

                if (toggleFullscreenBtn) {
                    toggleFullscreenBtn.addEventListener('click', function () {
                        if (isBrowserFullscreen()) {
                            exitFullscreenSafe();
                        } else {
                            enterFullscreenSafe();
                        }
                    });
                }

                document.addEventListener('fullscreenchange', updateFullscreenButtonUI);
                document.addEventListener('webkitfullscreenchange', updateFullscreenButtonUI);
                updateFullscreenButtonUI();

                // Coba langsung masuk fullscreen; jika browser butuh user gesture, aktifkan otomatis pada klik/sentuhan pertama
                enterFullscreenSafe();
                function onFirstInteraction() {
                    ensureAudioContext();
                    try {
                        if (sessionStorage.getItem('forum_auto_fullscreen') === '1' || !isBrowserFullscreen()) {
                            enterFullscreenSafe();
                            sessionStorage.removeItem('forum_auto_fullscreen');
                        }
                    } catch (e) {
                        enterFullscreenSafe();
                    }
                    document.removeEventListener('pointerdown', onFirstInteraction);
                    document.removeEventListener('keydown', onFirstInteraction);
                }
                document.addEventListener('pointerdown', onFirstInteraction, { once: true });
                document.addEventListener('keydown', onFirstInteraction, { once: true });

                // Keluar dari fullscreen browser saat klik tombol Keluar forum
                document.querySelectorAll('.leave-forum-form').forEach(function (f) {
                    f.addEventListener('submit', function () {
                        exitFullscreenSafe();
                    });
                });

                // ═══ 3. DRAWER & HELPER CHAT ═══
                const drawer = document.getElementById('mobileDrawer');
                const openDrawerBtn = document.getElementById('openDrawerBtn');
                const closeDrawerBtn = document.getElementById('closeDrawerBtn');
                const drawerBackdrop = document.getElementById('drawerBackdrop');

                function toggleDrawer(show) {
                    if (!drawer) return;
                    drawer.classList.toggle('hidden', !show);
                }
                if (openDrawerBtn) openDrawerBtn.addEventListener('click', () => toggleDrawer(true));
                if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', () => toggleDrawer(false));
                if (drawerBackdrop) drawerBackdrop.addEventListener('click', () => toggleDrawer(false));

                function esc(s) {
                    return String(s || '').replace(/[&<>"']/g, function (m) {
                        return { '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m];
                    });
                }

                function setReplyTarget(msg) {
                    const preview = (msg.type === 'sticker' && msg.sticker)
                        ? ('Stiker ' + msg.sticker.emoji + ' ' + msg.sticker.label)
                        : String(msg.body || '').slice(0, 120);
                    replyTarget = { id: msg.id, sender_name: msg.sender_name, preview: preview };
                    replyAuthor.textContent = 'Membalas ' + msg.sender_name;
                    replyPreview.textContent = preview;
                    replyBar.classList.remove('hidden');
                    chatInput.focus();
                }

                function clearReplyTarget() {
                    replyTarget = null;
                    replyBar.classList.add('hidden');
                }

                if (cancelReplyBtn) {
                    cancelReplyBtn.addEventListener('click', clearReplyTarget);
                }

                function appendMessage(msg, shouldNotify) {
                    if (renderedIds.has(msg.id)) return;
                    renderedIds.add(msg.id);
                    lastId = Math.max(lastId, Number(msg.id || 0));

                    const isMine = Number(msg.forum_device_id) === Number(currentDeviceId);
                    if (shouldNotify && !isMine) {
                        playNotificationSound();
                    }

                    const row = document.createElement('div');
                    row.id = 'msg-' + msg.id;
                    row.className = 'flex ' + (isMine ? 'justify-end' : 'justify-start');

                    const bubbleClass = isMine
                        ? 'bg-emerald-900/80 border-emerald-700/60 bubble-out text-slate-100'
                        : 'bg-slate-800/95 border-slate-700/70 bubble-in text-slate-100';

                    const senderHeader = isMine
                        ? ''
                        : '<div class="px-3.5 pt-1.5 text-[11px] font-semibold text-sky-300 flex items-center gap-1.5">' +
                            '<span>' + esc(msg.sender_name) + '</span>' +
                            '<span class="font-mono text-[9px] text-slate-400 font-normal">' + esc(msg.sender_ip) + '</span>' +
                          '</div>';

                    const quoteHtml = msg.reply_to
                        ? '<button type="button" data-jump-id="' + esc(msg.reply_to.id) + '" ' +
                            'class="jump-reply w-[calc(100%-1rem)] text-left mx-2 mt-2 px-3 py-1.5 rounded-xl bg-black/25 border-l-4 border-sky-400 hover:bg-black/35 transition-colors">' +
                            '<p class="text-[11px] font-semibold text-sky-300 truncate">' + esc(msg.reply_to.sender_name) + '</p>' +
                            '<p class="text-[11px] text-slate-300/90 truncate">' + esc(msg.reply_to.preview) + '</p>' +
                          '</button>'
                        : '';

                    const bodyHtml = (msg.type === 'sticker' && msg.sticker)
                        ? '<div class="px-3 py-2 text-center">' +
                            '<div class="text-5xl leading-none">' + esc(msg.sticker.emoji) + '</div>' +
                            '<div class="text-[10px] text-slate-300 mt-1">' + esc(msg.sticker.label) + '</div>' +
                          '</div>'
                        : '<p class="text-sm whitespace-pre-line break-words leading-relaxed px-3.5 pt-2 pb-1">' + esc(msg.body) + '</p>';

                    row.innerHTML =
                        '<div class="max-w-[84%] sm:max-w-[68%] rounded-2xl border shadow-sm overflow-hidden ' + bubbleClass + '">' +
                            senderHeader +
                            quoteHtml +
                            bodyHtml +
                            '<div class="px-3 pb-1.5 flex items-center justify-end gap-2 text-[10px] text-slate-300/75 font-mono">' +
                                '<button type="button" class="reply-btn hover:text-emerald-300 font-sans">Balas</button>' +
                                '<span>' + esc(msg.time) + '</span>' +
                            '</div>' +
                        '</div>';

                    const replyBtn = row.querySelector('.reply-btn');
                    if (replyBtn) {
                        replyBtn.addEventListener('click', function () { setReplyTarget(msg); });
                    }

                    const jumpBtn = row.querySelector('.jump-reply');
                    if (jumpBtn) {
                        jumpBtn.addEventListener('click', function () {
                            const targetEl = document.getElementById('msg-' + jumpBtn.dataset.jumpId);
                            if (targetEl) {
                                targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                targetEl.classList.add('ring-2', 'ring-sky-400', 'rounded-2xl');
                                setTimeout(function () { targetEl.classList.remove('ring-2', 'ring-sky-400', 'rounded-2xl'); }, 1200);
                            }
                        });
                    }

                    chatBox.appendChild(row);
                    chatBox.scrollTop = chatBox.scrollHeight;
                }

                function renderPeers(peers) {
                    if (!Array.isArray(peers)) return;
                    const html = peers.map(function (p) {
                        return '<li class="flex items-center gap-3 px-3 py-2 rounded-2xl bg-slate-950/60 border border-slate-800/70">' +
                            '<span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span>' +
                            '<div class="min-w-0 flex-1">' +
                                '<p class="text-xs font-semibold text-slate-200 truncate">' + esc(p.display_name) + '</p>' +
                                '<p class="text-[10px] font-mono text-slate-500 truncate">' + esc(p.ip_address) + '</p>' +
                            '</div>' +
                        '</li>';
                    }).join('');
                    if (peerListDesktop) peerListDesktop.innerHTML = html;
                    if (peerListMobile) peerListMobile.innerHTML = html;
                    if (peerCountDesktop) peerCountDesktop.textContent = peers.length;
                    if (peerCountMobile) peerCountMobile.textContent = peers.length;
                }

                async function poll(reset) {
                    if (reset) {
                        lastId = 0;
                        initialHistoryLoaded = false;
                        renderedIds.clear();
                        chatBox.innerHTML = '';
                        clearReplyTarget();
                    }
                    try {
                        const res = await fetch(feedUrl + '?channel=' + encodeURIComponent(activeChannel) + '&after_id=' + lastId, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (res.status === 401) {
                            window.location.href = loginUrl;
                            return;
                        }
                        if (!res.ok) return;
                        const data = await res.json();
                        renderPeers(data.online_devices);

                        const shouldNotify = initialHistoryLoaded;
                        (data.messages || []).forEach(function (msg) {
                            appendMessage(msg, shouldNotify);
                        });
                        initialHistoryLoaded = true;

                        syncStatus.textContent = '● Live · Tersinkron';
                        syncStatus.className = 'text-[11px] text-emerald-400 truncate';
                    } catch (e) {
                        syncStatus.textContent = '● Menghubungkan ulang...';
                        syncStatus.className = 'text-[11px] text-amber-400 truncate';
                    }
                }

                async function sendPayload(payload) {
                    ensureAudioContext();
                    const body = Object.assign({
                        channel: activeChannel,
                        reply_to_id: replyTarget ? replyTarget.id : null
                    }, payload);
                    const res = await fetch(storeUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(body)
                    });
                    if (res.status === 401) {
                        window.location.href = loginUrl;
                        return;
                    }
                    if (res.ok) {
                        const data = await res.json();
                        if (data.message) appendMessage(data.message, false);
                        clearReplyTarget();
                    }
                }

                chatForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const text = chatInput.value.trim();
                    if (!text) return;
                    chatInput.value = '';
                    await sendPayload({ type: 'text', body: text });
                });

                toggleStickerBtn.addEventListener('click', function () {
                    stickerPanel.classList.toggle('hidden');
                });

                document.querySelectorAll('.sticker-btn').forEach(function (btn) {
                    btn.addEventListener('click', async function () {
                        stickerPanel.classList.add('hidden');
                        await sendPayload({ type: 'sticker', sticker_code: btn.dataset.sticker });
                    });
                });

                document.querySelectorAll('.channel-btn').forEach(function (btn) {
                    btn.addEventListener('click', async function () {
                        activeChannel = btn.dataset.channel;
                        const activeLabel = btn.dataset.label || activeChannel;
                        channelTitle.textContent = '# ' + activeLabel;
                        document.querySelectorAll('.channel-btn').forEach(function (b) {
                            const isActive = b.dataset.channel === activeChannel;
                            if (b.closest('.lg\\:hidden')) {
                                b.className = 'channel-btn px-3 py-1 rounded-full text-xs font-medium shrink-0 ' +
                                    (isActive ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800');
                            } else {
                                b.className = 'channel-btn w-full flex items-center justify-between px-3 py-2.5 rounded-2xl text-sm font-medium transition-colors ' +
                                    (isActive ? 'bg-emerald-600/20 text-emerald-300 border border-emerald-500/30' : 'text-slate-300 hover:bg-slate-800/70');
                            }
                        });
                        toggleDrawer(false);
                        await poll(true);
                    });
                });

                poll(true);
                setInterval(function () { poll(false); }, 2500);
            })();
        </script>
    @endif
</body>
</html>
