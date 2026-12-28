<!DOCTYPE html>
<html lang="id" x-data="app()" :class="{'dark':dark}" class="scroll-smooth">

<head>
    <meta name="google-adsense-account" content="ca-pub-4154628728879232">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kumpulan informasi, berita, dan artikel terbaru dari PT Innoventra Solusi Digital.">
    <title>Blog & Informasi - PT Innoventra Solusi Digital</title>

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
                        'accent-light': '#38bdf8',
                        'beach-sand': '#f0fdfa'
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

        ::-webkit-scrollbar { width: 5px }
        ::-webkit-scrollbar-track { background: transparent }
        ::-webkit-scrollbar-thumb { background: #0284c7; border-radius: 99px }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .55s cubic-bezier(.4, 0, .2, 1), transform .55s cubic-bezier(.4, 0, .2, 1)
        }
        .reveal.in { opacity: 1; transform: none }
        .d1 { transition-delay: .08s }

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

        .pf { overflow: hidden; }
        .pf img {
            width: 100%;
            height: 100%;
            max-width: 100%;
            object-fit: cover;
            object-position: center;
            display: block
        }

        .editorial-rule {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .editorial-rule::after {
            content: '';
            flex: 1;
            height: 1px;
            background: currentColor;
            opacity: .14;
        }

        .hero-editorial {
            background:
                radial-gradient(620px 220px at 12% 0%, rgba(2, 132, 199, 0.14), transparent 70%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.72));
        }
        .dark .hero-editorial {
            background:
                radial-gradient(620px 220px at 12% 0%, rgba(56, 189, 248, 0.16), transparent 70%),
                linear-gradient(180deg, rgba(24, 24, 27, 0.92), rgba(9, 9, 11, 0.78));
        }

        .adsense-shell {
            border: 1px solid rgba(113, 113, 122, 0.2);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.72);
            padding: 10px 14px;
            max-width: 100%;
            overflow: hidden;
        }
        .dark .adsense-shell {
            background: rgba(24, 24, 27, 0.65);
            border-color: rgba(161, 161, 170, 0.16);
        }

        [x-cloak] { display: none !important }
    </style>
</head>

<body class="bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased pt-20 sm:pt-24">

    <header class="fixed inset-x-0 top-0 z-50 bg-white/90 dark:bg-zinc-950/90 backdrop-blur-md shadow-sm shadow-black/5 transition-all duration-300">
        <nav class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between" aria-label="Main navigation">
            <a href="/" class="font-display font-bold text-lg sm:text-xl tracking-tight relative z-10 flex items-center gap-1">
                <span class="text-zinc-900 dark:text-white">INNOVENTRA</span><span class="text-accent">DIGITAL</span>
            </a>

            <ul class="hidden md:flex items-center gap-8 text-sm" role="list">
                <li><a href="/" class="nl text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors">Beranda Utama</a></li>
                <li><a href="{{ route('blog.index') }}" class="nl font-medium text-zinc-900 dark:text-white">Pusat Informasi</a></li>
            </ul>

            <div class="flex items-center gap-3">
                <button @click="dark=!dark" class="w-9 h-9 flex items-center justify-center rounded-full border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-900 transition-colors" :aria-label="dark?'Light mode':'Dark mode'">
                    <svg x-show="!dark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                    <svg x-show="dark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <main class="min-h-screen">
        <!-- Header Editorial Upgraded -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-4 sm:pt-6 pb-6 relative z-10">
            <div class="hero-editorial rounded-2xl border border-zinc-200/80 dark:border-zinc-800/90 px-4 py-5 sm:px-8 sm:py-8 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 sm:gap-6">
                    <div class="border-l-2 border-sky-500 pl-3.5 sm:pl-5">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5 sm:mb-2">
                            <span class="text-[11px] font-bold text-sky-600 dark:text-sky-400 tracking-[0.2em] uppercase">
                                Pusat Pengetahuan
                            </span>
                            <span class="h-1 w-1 rounded-full bg-zinc-400/70"></span>
                            <span class="text-[11px] text-zinc-500 dark:text-zinc-400 font-medium">
                                {{ number_format($blogs->total() ?? $blogs->count()) }} Publikasi
                            </span>
                        </div>
                        <h1 class="reveal d1 font-display font-bold text-2xl sm:text-4xl md:text-[42px] leading-[1.12] text-zinc-900 dark:text-white tracking-tight">
                            Informasi &amp; Artikel Terbaru
                        </h1>
                    </div>

                    <div class="lg:max-w-sm lg:text-right space-y-1.5 sm:space-y-2">
                        <p class="reveal d1 text-zinc-600 dark:text-zinc-400 text-xs sm:text-sm leading-relaxed">
                            Wawasan teknologi medis, integrasi alat kesehatan, dan transformasi digital.
                        </p>
                        <div class="inline-flex items-center gap-2 text-[11px] text-zinc-500 dark:text-zinc-400">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                            Diperbarui berkala oleh tim Innoventra
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sisipan AdSense 1: Horizontal Header Banner -->
            <div class="adsense-shell mt-4">
                <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.16em] text-zinc-400 mb-1.5">
                    <span>Iklan</span>
                    <span>Sponsor</span>
                </div>
                <ins class="adsbygoogle block"
                     style="display:block;min-height:70px"
                     data-ad-client="ca-pub-4154628728879232"
                     data-ad-slot="2371825899"
                     data-ad-format="horizontal"
                     data-full-width-responsive="true"></ins>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-4 sm:px-6 pb-20 sm:pb-24 relative z-10">
            @if($blogs->count() > 0)
            @php
                $defaultThumb = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80';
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

                $items = $blogs->values();
                $heroBlog = $items->first();
                $staffMain = $items->get(1) ?? $heroBlog;
                $staffSide = $items->slice(2, 3);
                $splitMain = $items->get(5) ?? $heroBlog;
                $splitList = $items->slice(6, 3);
                $gridBlogs = $items->count() > 6 ? $items->slice(6) : $items;

                $formatBlogDate = function ($blog): string {
                    if (empty($blog->created_at)) return '-';
                    return \Carbon\Carbon::parse($blog->created_at)->translatedFormat('d M Y');
                };
            @endphp

            <div class="grid lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <!-- SISI KIRI -->
                <div class="lg:col-span-8 space-y-8 sm:space-y-10 min-w-0">
                    <!-- 1. Featured / Hero Slide -->
                    @if($heroBlog)
                    @php $heroThumb = $resolveBlogThumb($heroBlog->thumbnail ?? ''); @endphp
                    <article class="reveal relative rounded-2xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-zinc-900 shadow-sm group">
                        <a href="{{ route('blog.show', $heroBlog->slug) }}" class="pf block w-full h-[235px] sm:h-[340px] md:h-[400px] relative">
                            <img src="{{ $heroThumb }}" alt="{{ $heroBlog->title }}" class="group-hover:scale-[1.03] transition-transform duration-700" onerror="this.onerror=null;this.src='{{ $defaultThumb }}';">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/45 to-transparent"></div>
                        </a>
                        <div class="absolute inset-x-0 bottom-0 p-4 sm:p-8 text-white">
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-sky-300 mb-1.5 sm:mb-2">
                                <span class="px-2 py-0.5 rounded-full bg-sky-500/20 border border-sky-400/30">Sorotan Utama</span>
                                <span class="text-zinc-300">{{ $formatBlogDate($heroBlog) }}</span>
                                <span class="text-zinc-300">&bull; {{ number_format((int) ($heroBlog->views ?? 0)) }} views</span>
                            </div>
                            <a href="{{ route('blog.show', $heroBlog->slug) }}">
                                <h2 class="font-display font-bold text-lg sm:text-3xl leading-snug mb-1.5 sm:mb-2.5 group-hover:text-sky-300 transition-colors line-clamp-2">
                                    {{ $heroBlog->title }}
                                </h2>
                            </a>
                            <p class="hidden sm:block text-sm text-zinc-200/90 line-clamp-2 max-w-2xl mb-4">
                                {{ \Illuminate\Support\Str::limit(strip_tags((string) ($heroBlog->content ?? '')), 150, '...') }}
                            </p>
                            <a href="{{ route('blog.show', $heroBlog->slug) }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-white bg-sky-600 hover:bg-sky-500 px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg transition-colors">
                                Baca Artikel &rarr;
                            </a>
                        </div>
                    </article>
                    @endif

                    <!-- 2. Pilihan Redaksi -->
                    <div class="reveal space-y-4">
                        <h3 class="editorial-rule w-full font-display font-bold text-xs uppercase tracking-[0.16em] text-sky-600 dark:text-sky-400">
                            Pilihan Redaksi
                        </h3>

                        <div class="grid md:grid-cols-12 gap-4 sm:gap-5">
                            @if($staffMain)
                            @php $staffThumb = $resolveBlogThumb($staffMain->thumbnail ?? ''); @endphp
                            <article class="md:col-span-6 rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex flex-col group">
                                <a href="{{ route('blog.show', $staffMain->slug) }}" class="pf block aspect-[16/10] sm:h-48 sm:aspect-auto bg-zinc-100 dark:bg-zinc-800">
                                    <img src="{{ $staffThumb }}" alt="{{ $staffMain->title }}" class="group-hover:scale-105 transition-transform duration-500" onerror="this.onerror=null;this.src='{{ $defaultThumb }}';">
                                </a>
                                <div class="p-4 sm:p-5 flex flex-col flex-grow border-t-2 border-sky-600">
                                    <div class="flex items-center justify-between text-[11px] text-zinc-500 mb-1.5 sm:mb-2">
                                        <span class="font-semibold text-sky-600 dark:text-sky-400 uppercase tracking-wider">Artikel</span>
                                        <span>{{ $formatBlogDate($staffMain) }}</span>
                                    </div>
                                    <a href="{{ route('blog.show', $staffMain->slug) }}">
                                        <h4 class="font-display font-bold text-base sm:text-lg leading-snug text-zinc-900 dark:text-white group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors line-clamp-2 mb-1.5 sm:mb-2">
                                            {{ $staffMain->title }}
                                        </h4>
                                    </a>
                                    <p class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-2 sm:line-clamp-3 leading-relaxed">
                                        {{ \Illuminate\Support\Str::limit(strip_tags((string) ($staffMain->content ?? '')), 125, '...') }}
                                    </p>
                                </div>
                            </article>
                            @endif

                            <div class="md:col-span-6 flex flex-col gap-3 sm:gap-4">
                                @foreach($staffSide as $item)
                                @php $itemThumb = $resolveBlogThumb($item->thumbnail ?? ''); @endphp
                                <a href="{{ route('blog.show', $item->slug) }}" class="group flex gap-3 sm:gap-3.5 p-2.5 sm:p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-sky-400/70 transition-colors">
                                    <div class="pf w-28 sm:w-24 aspect-[4/3] sm:aspect-auto sm:h-20 shrink-0 rounded-lg bg-zinc-100 dark:bg-zinc-800">
                                        <img src="{{ $itemThumb }}" alt="{{ $item->title }}" class="group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null;this.src='{{ $defaultThumb }}';">
                                    </div>
                                    <div class="min-w-0 flex flex-col justify-center">
                                        <span class="text-[10px] font-semibold uppercase tracking-wider text-sky-600 dark:text-sky-400 mb-0.5 sm:mb-1">
                                            {{ $formatBlogDate($item) }}
                                        </span>
                                        <h5 class="font-display font-bold text-sm leading-snug text-zinc-900 dark:text-white group-hover:text-sky-600 dark:group-hover:text-sky-400 line-clamp-2">
                                            {{ $item->title }}
                                        </h5>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Sisipan AdSense 2: In-Feed Editorial -->
                    <div class="adsense-shell">
                        <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.16em] text-zinc-400 mb-1.5">
                            <span>Iklan</span>
                            <span>In-Feed</span>
                        </div>
                        <ins class="adsbygoogle block"
                             style="display:block"
                             data-ad-format="fluid"
                             data-ad-layout-key="-fb+5w+4e-db+86"
                             data-ad-client="ca-pub-4154628728879232"
                             data-ad-slot="2371825899"></ins>
                    </div>

                    <!-- 3. Fokus Sistem & Teknologi -->
                    <div class="reveal space-y-4">
                        <h3 class="editorial-rule w-full font-display font-bold text-xs uppercase tracking-[0.16em] text-zinc-700 dark:text-zinc-300">
                            Fokus Sistem &amp; Teknologi
                        </h3>

                        <div class="grid md:grid-cols-12 gap-4 sm:gap-5 items-stretch">
                            @if($splitMain)
                            @php $splitThumb = $resolveBlogThumb($splitMain->thumbnail ?? ''); @endphp
                            <article class="md:col-span-6 relative rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 aspect-[16/10] sm:aspect-auto sm:min-h-[220px] group">
                                <a href="{{ route('blog.show', $splitMain->slug) }}" class="pf block w-full h-full">
                                    <img src="{{ $splitThumb }}" alt="{{ $splitMain->title }}" class="group-hover:scale-105 transition-transform duration-500" onerror="this.onerror=null;this.src='{{ $defaultThumb }}';">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent"></div>
                                </a>
                                <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 text-white">
                                    <span class="text-[10px] uppercase tracking-wider font-semibold text-sky-300 block mb-1">
                                        {{ $formatBlogDate($splitMain) }}
                                    </span>
                                    <a href="{{ route('blog.show', $splitMain->slug) }}">
                                        <h4 class="font-display font-bold text-base sm:text-lg leading-snug line-clamp-2 group-hover:text-sky-300 transition-colors">
                                            {{ $splitMain->title }}
                                        </h4>
                                    </a>
                                </div>
                            </article>
                            @endif

                            <div class="md:col-span-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 divide-y divide-zinc-100 dark:divide-zinc-800">
                                @foreach($splitList as $row)
                                <a href="{{ route('blog.show', $row->slug) }}" class="block p-3.5 sm:p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors group">
                                    <div class="text-[10px] font-semibold uppercase tracking-wider text-sky-600 dark:text-sky-400 mb-1">
                                        {{ $formatBlogDate($row) }}
                                    </div>
                                    <h5 class="font-display font-bold text-sm text-zinc-900 dark:text-white group-hover:text-sky-600 dark:group-hover:text-sky-400 line-clamp-2 mb-1">
                                        {{ $row->title }}
                                    </h5>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-1">
                                        {{ strip_tags((string) ($row->content ?? '')) }}
                                    </p>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- 4. Semua Publikasi -->
                    <div class="reveal space-y-4">
                        <h3 class="editorial-rule w-full font-display font-bold text-xs uppercase tracking-[0.16em] text-zinc-700 dark:text-zinc-300">
                            Semua Publikasi
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5">
                            @foreach($gridBlogs as $blog)
                            @php $thumbSrc = $resolveBlogThumb($blog->thumbnail ?? ''); @endphp
                            <article class="flex flex-col rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-sky-400/70 transition-colors group">
                                <a href="{{ route('blog.show', $blog->slug) }}" class="pf aspect-[16/10] block bg-zinc-100 dark:bg-zinc-800">
                                    <img src="{{ $thumbSrc }}" alt="{{ $blog->title }}" class="group-hover:scale-105 transition-transform duration-500" onerror="this.onerror=null;this.src='{{ $defaultThumb }}';">
                                </a>
                                <div class="p-3.5 sm:p-4 flex flex-col flex-grow">
                                    <div class="flex items-center justify-between text-[11px] text-zinc-500 mb-1.5">
                                        <span>{{ $formatBlogDate($blog) }}</span>
                                        <span>{{ number_format((int) ($blog->views ?? 0)) }}x</span>
                                    </div>
                                    <a href="{{ route('blog.show', $blog->slug) }}" class="mb-2">
                                        <h4 class="font-display font-bold text-sm leading-snug text-zinc-900 dark:text-white group-hover:text-sky-600 dark:group-hover:text-sky-400 line-clamp-2">
                                            {{ $blog->title }}
                                        </h4>
                                    </a>
                                    <a href="{{ route('blog.show', $blog->slug) }}" class="mt-auto text-xs font-medium text-sky-600 dark:text-sky-400 hover:underline">
                                        Baca &rarr;
                                    </a>
                                </div>
                            </article>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SISI KANAN -->
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24 min-w-0">
                    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5">
                        <h3 class="font-display font-bold text-xs uppercase tracking-[0.16em] text-sky-600 dark:text-sky-400 mb-4">
                            Terbaru Dibaca
                        </h3>
                        <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach($items->sortByDesc('views')->take(5) as $idx => $trend)
                            <a href="{{ route('blog.show', $trend->slug) }}" class="py-3 first:pt-0 last:pb-0 flex items-start gap-3 group">
                                <span class="font-display font-bold text-sm text-zinc-400 group-hover:text-sky-600 w-5 shrink-0">
                                    0{{ $idx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-medium text-zinc-900 dark:text-white group-hover:text-sky-600 dark:group-hover:text-sky-400 line-clamp-2 leading-snug">
                                        {{ $trend->title }}
                                    </h4>
                                    <span class="text-[11px] text-zinc-500">{{ number_format((int) ($trend->views ?? 0)) }} tayangan</span>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Sisipan AdSense 3: Sidebar -->
                    <div class="adsense-shell">
                        <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.16em] text-zinc-400 mb-1.5">
                            <span>Iklan</span>
                            <span>Sidebar</span>
                        </div>
                        <ins class="adsbygoogle block"
                             style="display:block;min-height:180px"
                             data-ad-client="ca-pub-4154628728879232"
                             data-ad-slot="2371825899"
                             data-ad-format="auto"
                             data-full-width-responsive="true"></ins>
                    </div>
                </aside>
            </div>

            <div class="mt-12 flex justify-center">
                {{ $blogs->links() }}
            </div>
            @else
            <div class="text-center py-20 bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm">
                <svg class="w-16 h-16 text-zinc-300 dark:text-zinc-700 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 6M13 6v4h4" />
                </svg>
                <h3 class="font-display font-bold text-xl text-zinc-900 dark:text-white mb-2">Belum ada informasi</h3>
                <p class="text-zinc-500 text-sm">Informasi dan artikel terbaru akan segera hadir di sini.</p>
            </div>
            @endif
        </section>
    </main>

    <footer class="bg-slate-950 text-white border-t border-sky-950 relative z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-sky-200/70 text-center sm:text-left">© <span id="yr"></span> PT INNOVENTRA SOLUSI DIGITAL. All rights reserved.</p>
            <p class="text-xs text-sky-400">Kubu Raya, Kalimantan Barat — Indonesia</p>
        </div>
    </footer>

    <script>
        function app() {
            return {
                dark: false,
                init() {
                    this.dark = localStorage.getItem('theme') === 'dark' ||
                        (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    this.$watch('dark', v => localStorage.setItem('theme', v ? 'dark' : 'light'));

                    const io = new IntersectionObserver(entries => {
                        entries.forEach(e => {
                            if (e.isIntersecting) {
                                e.target.classList.add('in');
                                io.unobserve(e.target);
                            }
                        });
                    }, {
                        threshold: 0.1,
                        rootMargin: '0px 0px -40px 0px'
                    });
                    document.querySelectorAll('.reveal').forEach(el => {
                        io.observe(el);
                        const rect = el.getBoundingClientRect();
                        if (rect.top < window.innerHeight) {
                            el.classList.add('in');
                            io.unobserve(el);
                        }
                    });

                    document.getElementById('yr').textContent = new Date().getFullYear();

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
