<!DOCTYPE html>
<html lang="id" x-data="app()" :class="{'dark':dark}" class="scroll-smooth">

<head>
    <meta name="google-adsense-account" content="ca-pub-4154628728879232">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $defaultThumb = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80';
        $hasBlogImageRoute = \Illuminate\Support\Facades\Route::has('blog.image');
        $hasMediaRoute = \Illuminate\Support\Facades\Route::has('menu_news_blog_media');

        $buildRouteUrl = function (string $routeName, string $filename): ?string {
            try {
                $route = \Illuminate\Support\Facades\Route::getRoutes()->getByName($routeName);
                $paramNames = $route ? $route->parameterNames() : [];
                $paramKey = $paramNames[0] ?? 'filename';
                return route($routeName, [$paramKey => $filename]);
            } catch (\Throwable $e) {
                return null;
            }
        };

        $resolveBlogThumb = function ($raw) use ($defaultThumb, $hasBlogImageRoute, $hasMediaRoute, $buildRouteUrl): string {
            $path = trim((string) ($raw ?? ''));
            if ($path === '') {
                return $defaultThumb;
            }

            if (preg_match('/^https?:\/\//i', $path)) {
                return $path;
            }

            $clean = ltrim(str_replace('\\', '/', $path), '/');
            if (strpos($clean, 'public/') === 0) {
                $clean = substr($clean, 7);
            }
            $filename = basename($clean);

            $diskCandidates = [
                storage_path('app/blogs/' . $filename),
                storage_path('app/' . $clean),
                storage_path('app/public/blogs/' . $filename),
                storage_path('app/public/' . $clean),
            ];

            foreach ($diskCandidates as $diskPath) {
                if (is_file($diskPath) && is_readable($diskPath)) {
                    $size = @filesize($diskPath);
                    if ($size !== false && $size > 0 && $size <= 1500000) {
                        $ext = strtolower(pathinfo($diskPath, PATHINFO_EXTENSION));
                        $mimeMap = [
                            'jpg'  => 'image/jpeg',
                            'jpeg' => 'image/jpeg',
                            'png'  => 'image/png',
                            'webp' => 'image/webp',
                            'gif'  => 'image/gif',
                        ];
                        $mime = $mimeMap[$ext] ?? (@mime_content_type($diskPath) ?: 'image/jpeg');
                        $rawBytes = @file_get_contents($diskPath);
                        if ($rawBytes !== false) {
                            return 'data:' . $mime . ';base64,' . base64_encode($rawBytes);
                        }
                    }
                    break;
                }
            }

            if (is_file(public_path($clean))) {
                return asset($clean);
            }

            if ($hasBlogImageRoute && ($u = $buildRouteUrl('blog.image', $filename))) {
                return $u;
            }

            if ($hasMediaRoute && ($u = $buildRouteUrl('menu_news_blog_media', $filename))) {
                return $u;
            }

            return url('media/blogs/' . $filename);
        };

        $thumbSrc = $resolveBlogThumb($blog->thumbnail ?? '');
        $blogDateLabel = !empty($blog->created_at)
            ? \Carbon\Carbon::parse($blog->created_at)->translatedFormat('d F Y')
            : '-';

        $plainContent = trim(strip_tags((string) ($blog->content ?? '')));
        $wordCount = $plainContent !== '' ? str_word_count($plainContent) : 0;
        $readMinutes = max(1, (int) ceil($wordCount / 200));
        $shareUrl = url()->current();
    @endphp

    <title>{{ $blog->title }} - PT Innoventra Solusi Digital</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($plainContent, 150) }}">

    <!-- Favicon Dinamis Menyesuaikan Thumbnail -->
    <link rel="icon" href="{{ $thumbSrc }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans:ital,wght@0,400;0,700;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        display: ['PT Sans', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif']
                    },
                    colors: {
                        accent: '#0284c7',
                        'accent-light': '#38bdf8'
                    }
                }
            }
        }
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4154628728879232" crossorigin="anonymous"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box }
        html, body { font-family: 'DM Sans', sans-serif; overflow-x: hidden }
        h1, h2, h3, h4, h5, h6 { font-family: 'PT Sans', sans-serif }
        body { transition: background-color .3s, color .3s }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            opacity: .35;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.05'/%3E%3C/svg%3E")
        }

        .nl { position: relative }
        .nl::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1.5px;
            background: currentColor;
            transition: width .22s cubic-bezier(.4, 0, .2, 1)
        }
        .nl:hover::after { width: 100% }

        .article-body { font-size: 1.03rem; line-height: 1.82; }
        .article-body p { margin-bottom: 1.25rem; }
        .article-body h2, .article-body h3 {
            font-family: 'PT Sans', sans-serif;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }
        .article-body h2 { font-size: 1.5rem; }
        .article-body h3 { font-size: 1.25rem; }
        .article-body ul, .article-body ol {
            padding-left: 1.4rem;
            margin-bottom: 1.25rem;
            list-style: disc;
        }
        .article-body ol { list-style: decimal; }
        .article-body blockquote {
            border-left: 3px solid #0284c7;
            padding: 0.75rem 1.15rem;
            margin: 1.5rem 0;
            border-radius: 0 12px 12px 0;
            background: rgba(2, 132, 199, 0.06);
        }
        .article-body img {
            border-radius: 14px;
            max-width: 100%;
            height: auto;
            margin: 1.25rem auto;
        }

        .adsense-shell {
            border: 1px solid rgba(113, 113, 122, 0.2);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.78);
            padding: 10px 14px;
        }
        .dark .adsense-shell {
            background: rgba(24, 24, 27, 0.68);
            border-color: rgba(161, 161, 170, 0.16);
        }

        [x-cloak] { display: none !important }
    </style>
</head>

<body class="bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased pt-20 sm:pt-24 relative">

    <!-- Progress Baca -->
    <div class="fixed inset-x-0 top-0 z-[60] h-[3px] bg-transparent pointer-events-none">
        <div id="readProgress" class="h-full w-0 bg-gradient-to-r from-sky-500 to-cyan-400 transition-[width] duration-100"></div>
    </div>

    <!-- ═══ NAV ═══ -->
    <header class="fixed inset-x-0 top-0 z-50 bg-white/90 dark:bg-zinc-950/90 backdrop-blur-md shadow-sm shadow-black/5 transition-all duration-300">
        <nav class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="/" class="font-display font-bold text-lg sm:text-xl tracking-tight relative z-10 flex items-center gap-1">
                <span class="text-zinc-900 dark:text-white">INNOVENTRA</span><span class="text-accent">DIGITAL</span>
            </a>
            <ul class="hidden md:flex items-center gap-8 text-sm">
                <li><a href="/" class="nl text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Beranda Utama</a></li>
                <li><a href="{{ route('blog.index') }}" class="nl font-medium text-zinc-900 dark:text-white">Pusat Informasi</a></li>
            </ul>
            <button @click="dark=!dark" class="w-9 h-9 flex items-center justify-center rounded-full border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-900">
                <svg x-show="!dark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                </svg>
                <svg x-show="dark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                </svg>
            </button>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 relative z-10">
        <!-- Notifikasi Sukses Komentar -->
        @if(session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 text-sm px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
        @endif

        <!-- Breadcrumb & Meta -->
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mb-6">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 hover:text-sky-600 dark:hover:text-sky-400 font-medium">
                &larr; Kembali ke Pusat Informasi
            </a>
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                <span>{{ $blogDateLabel }}</span>
                <span class="h-1 w-1 rounded-full bg-zinc-400"></span>
                <span>{{ $readMinutes }} menit baca</span>
                <span class="inline-flex items-center gap-1.5 bg-sky-50 dark:bg-zinc-900 text-sky-600 dark:text-sky-400 px-3 py-1 rounded-full font-medium text-xs border border-sky-200/70 dark:border-zinc-800">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    {{ number_format((int) ($blog->views ?? 0)) }} Tayangan
                </span>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <!-- Kolom Utama Artikel -->
            <div class="lg:col-span-8 min-w-0">
                <div class="rounded-2xl sm:rounded-3xl border border-zinc-200/80 dark:border-zinc-800/90 bg-white dark:bg-zinc-900/70 p-5 sm:p-8 md:p-10 shadow-sm">
                    <span class="inline-block text-[11px] font-bold uppercase tracking-[0.18em] text-sky-600 dark:text-sky-400 border-l-2 border-sky-500 pl-3 mb-3">
                        Publikasi &amp; Analisis
                    </span>

                    <h1 class="font-display font-bold text-2xl sm:text-4xl md:text-[42px] text-zinc-900 dark:text-white leading-[1.16] tracking-tight mb-6">
                        {{ $blog->title }}
                    </h1>

                    <div class="w-full aspect-[16/10] sm:h-[380px] sm:aspect-auto rounded-2xl overflow-hidden mb-8 bg-zinc-200 dark:bg-zinc-800 border border-zinc-200/70 dark:border-zinc-800">
                        <img
                            src="{{ $thumbSrc }}"
                            alt="{{ $blog->title }}"
                            class="w-full h-full object-cover object-center"
                            onerror="this.onerror=null;this.src='{{ $defaultThumb }}';"
                        >
                    </div>

                    <!-- AdSense Atas Konten -->
                    <div class="adsense-shell mb-8">
                        <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.16em] text-zinc-400 mb-1.5">
                            <span>Iklan</span>
                            <span>Sponsor</span>
                        </div>
                        <ins class="adsbygoogle block"
                             style="display:block;min-height:70px"
                             data-ad-client="ca-pub-4154628728879232"
                             data-ad-slot="2000000001"
                             data-ad-format="horizontal"
                             data-full-width-responsive="true"></ins>
                    </div>

                    <!-- Konten Artikel -->
                    <article class="article-body text-zinc-700 dark:text-zinc-300">
                        {!! $blog->content !!}
                    </article>

                    <!-- Share Bar -->
                    <div class="mt-10 pt-6 border-t border-zinc-200 dark:border-zinc-800 flex flex-wrap items-center justify-between gap-4">
                        <div class="text-xs text-zinc-500 dark:text-zinc-400">
                            Diterbitkan oleh <span class="font-semibold text-zinc-800 dark:text-zinc-200">PT Innoventra Solusi Digital</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" id="btnCopyLink" data-url="{{ $shareUrl }}" class="text-xs font-semibold px-3.5 py-2 rounded-lg border border-zinc-200 dark:border-zinc-700 hover:border-sky-500 hover:text-sky-600 dark:hover:text-sky-400 transition-colors">
                                Salin Tautan
                            </button>
                            <a href="https://wa.me/?text={{ urlencode($blog->title . ' - ' . $shareUrl) }}" target="_blank" rel="noopener" class="text-xs font-semibold px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white transition-colors">
                                Bagikan WA
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ═══ KOMENTAR ═══ -->
                <section class="mt-10 rounded-2xl sm:rounded-3xl border border-zinc-200/80 dark:border-zinc-800/90 bg-white dark:bg-zinc-900/70 p-5 sm:p-8 shadow-sm">
                    <h3 class="font-display font-bold text-xl sm:text-2xl mb-6 text-zinc-900 dark:text-white">
                        Komentar ({{ $comments->count() }})
                    </h3>

                    <div class="space-y-4 mb-8">
                        @forelse($comments as $comment)
                        @php
                            $commentDateLabel = !empty($comment->created_at)
                                ? \Carbon\Carbon::parse($comment->created_at)->translatedFormat('d M Y, H:i')
                                : '-';
                            $initial = mb_strtoupper(mb_substr(trim((string) ($comment->name ?? 'U')), 0, 1));
                        @endphp
                        <div class="bg-zinc-50 dark:bg-zinc-950/60 p-4 sm:p-5 rounded-2xl border border-zinc-200/70 dark:border-zinc-800">
                            <div class="flex items-center gap-3 mb-2.5">
                                <div class="w-9 h-9 rounded-full bg-sky-600/15 text-sky-600 dark:text-sky-400 font-display font-bold text-sm flex items-center justify-center shrink-0">
                                    {{ $initial }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-zinc-900 dark:text-white">{{ $comment->name }}</h4>
                                    <span class="text-xs text-zinc-500">{{ $commentDateLabel }}</span>
                                </div>
                            </div>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ $comment->message }}</p>
                        </div>
                        @empty
                        <p class="text-zinc-500 text-sm italic">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                        @endforelse
                    </div>

                    <div class="bg-sky-50/80 dark:bg-zinc-950/60 rounded-2xl p-5 sm:p-7 border border-sky-100 dark:border-zinc-800">
                        <h4 class="font-display font-bold text-lg mb-5 text-zinc-900 dark:text-white">Tinggalkan Komentar</h4>

                        <form action="{{ route('blog.comment', $blog->slug) }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Nama <span class="text-sky-500">*</span></label>
                                    <input type="text" name="name" required class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Email (Tidak dipublikasikan) <span class="text-sky-500">*</span></label>
                                    <input type="email" name="email" required class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-colors">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Pesan Komentar <span class="text-sky-500">*</span></label>
                                <textarea name="message" rows="4" required class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-colors resize-none"></textarea>
                            </div>
                            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-medium text-sm px-7 py-3 rounded-xl transition-colors shadow-sm">
                                Kirim Komentar
                            </button>
                        </form>
                    </div>
                </section>
            </div>

            <!-- Sidebar Sticky -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24 min-w-0">
                <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5 shadow-sm">
                    <h3 class="font-display font-bold text-xs uppercase tracking-[0.16em] text-sky-600 dark:text-sky-400 mb-3">
                        Ringkasan Artikel
                    </h3>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-500">Tanggal</dt>
                            <dd class="font-medium text-right">{{ $blogDateLabel }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-500">Estimasi Baca</dt>
                            <dd class="font-medium">{{ $readMinutes }} menit</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-500">Tayangan</dt>
                            <dd class="font-medium">{{ number_format((int) ($blog->views ?? 0)) }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-500">Komentar</dt>
                            <dd class="font-medium">{{ $comments->count() }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- AdSense Sidebar -->
                <div class="adsense-shell">
                    <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.16em] text-zinc-400 mb-1.5">
                        <span>Iklan</span>
                        <span>Sidebar</span>
                    </div>
                    <ins class="adsbygoogle block"
                         style="display:block;min-height:220px"
                         data-ad-client="ca-pub-4154628728879232"
                         data-ad-slot="2000000002"
                         data-ad-format="auto"
                         data-full-width-responsive="true"></ins>
                </div>
            </aside>
        </div>
    </main>

    <footer class="bg-slate-950 text-white border-t border-sky-950 relative z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-sky-200/70">© <span id="yr"></span> PT INNOVENTRA SOLUSI DIGITAL.</p>
            <p class="text-xs text-sky-400">Kubu Raya, Kalimantan Barat — Indonesia</p>
        </div>
    </footer>

    <script>
        function app() {
            return {
                dark: false,
                init() {
                    this.dark = localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    this.$watch('dark', v => localStorage.setItem('theme', v ? 'dark' : 'light'));
                    document.getElementById('yr').textContent = new Date().getFullYear();

                    const bar = document.getElementById('readProgress');
                    const onScroll = () => {
                        const doc = document.documentElement;
                        const max = doc.scrollHeight - doc.clientHeight;
                        const pct = max > 0 ? Math.min(100, Math.max(0, (doc.scrollTop / max) * 100)) : 0;
                        if (bar) bar.style.width = pct + '%';
                    };
                    window.addEventListener('scroll', onScroll, { passive: true });
                    onScroll();

                    const copyBtn = document.getElementById('btnCopyLink');
                    if (copyBtn) {
                        copyBtn.addEventListener('click', async () => {
                            const url = copyBtn.dataset.url || window.location.href;
                            try {
                                await navigator.clipboard.writeText(url);
                                const prev = copyBtn.textContent;
                                copyBtn.textContent = 'Tersalin!';
                                setTimeout(() => { copyBtn.textContent = prev; }, 1600);
                            } catch (e) {}
                        });
                    }

                    document.querySelectorAll('ins.adsbygoogle').forEach(() => {
                        try {
                            (window.adsbygoogle = window.adsbygoogle || []).push({});
                        } catch (e) {}
                    });
                }
            }
        }
    </script>
</body>

</html>
