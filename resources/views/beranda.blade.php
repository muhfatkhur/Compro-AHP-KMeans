<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel Mas Das Balai Karya — Spesialis Mesin Mie</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --font-sans: 'Geist';
            --bg-graphite: #1C1917;
            --bg-steel: #292524;
            --bg-deep: #141210;
            --border-steel: #44403C;
            --accent-forge: #FC7F0C;
            --accent-forge-hover: #E26E04;
            --text-heading: #FAFAF9;
            --text-body: #D6D3D1;
            --text-muted: #A8A29E;
            --ease-out-expo: cubic-bezier(0.22, 1, 0.36, 1);
        }

        body {
            font-family: var(--font-sans), -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-graphite);
            color: var(--text-body);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .font-display {
            font-family: var(--font-sans), -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-heading);
        }

        .font-mono-spec {
            font-family: 'Geist Mono', monospace;
        }

        .display-headline {
            font-size: clamp(2.35rem, 4.4vw, 3.85rem);
            letter-spacing: -0.036em;
            line-height: 1.05;
        }

        .section-headline {
            font-size: clamp(1.75rem, 3.1vw, 2.5rem);
            letter-spacing: -0.03em;
            line-height: 1.1;
        }

        .steel-border {
            border-color: var(--border-steel);
        }

        /* Subtle 2px scroll reading bar */
        #scrollProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 2px;
            width: 0%;
            background-color: var(--accent-forge);
            z-index: 90;
            transition: width 0.08s linear;
            pointer-events: none;
        }

        /* Primary Forge Button */
        .btn-forge {
            background-color: var(--accent-forge);
            color: #1C1917;
            border-radius: 6px;
            transition: background-color 0.2s ease, transform 0.2s var(--ease-out-expo), box-shadow 0.2s ease;
        }

        .btn-forge:hover {
            background-color: var(--accent-forge-hover);
            box-shadow: 0 8px 20px -8px rgba(252, 127, 12, 0.45);
        }

        .btn-forge:active {
            transform: scale(0.98);
        }

        /* Secondary Steel Button */
        .btn-steel {
            background-color: transparent;
            color: var(--text-heading);
            border: 1px solid var(--border-steel);
            border-radius: 6px;
            transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
        }

        .btn-steel:hover {
            border-color: #78716C;
            background-color: var(--bg-steel);
        }

        a:focus-visible, button:focus-visible {
            outline: 2px solid var(--accent-forge);
            outline-offset: 2px;
        }

        /* Modern Floating Masthead (GPU-composited transform, zero layout shift) */
        #masthead {
            pointer-events: none;
        }

        #navShell,
        #mobileNavWrap {
            transition: background-color 0.3s ease, border-color 0.3s ease, border-radius 0.3s var(--ease-out-expo), box-shadow 0.3s ease, transform 0.3s var(--ease-out-expo), padding 0.3s var(--ease-out-expo);
        }

        #navShell {
            pointer-events: auto;
            background-color: rgba(28, 25, 23, 0.96);
            border-bottom: 1px solid var(--border-steel);
            border-top: 1px solid transparent;
            border-left: 1px solid transparent;
            border-right: 1px solid transparent;
        }

        #masthead.is-scrolled #navShell {
            background-color: rgba(24, 21, 19, 0.84);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-color: rgba(87, 83, 78, 0.85);
            border-radius: 14px;
            box-shadow: 0 18px 42px -20px rgba(0, 0, 0, 0.9), inset 0 1px 0 rgba(255, 255, 255, 0.06);
            transform: translateY(10px);
        }

        #masthead.is-scrolled #mobileNavWrap {
            transform: translateY(10px);
        }

        /* Subtle load entrance */
        @keyframes forgeFadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-in {
            opacity: 0;
            animation: forgeFadeUp 0.55s var(--ease-out-expo) forwards;
        }

        .hero-media-in {
            opacity: 0;
            animation: forgeFadeUp 0.62s var(--ease-out-expo) 0.1s forwards;
        }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.52s var(--ease-out-expo), transform 0.52s var(--ease-out-expo);
        }

        .reveal.is-in {
            opacity: 1;
            transform: translateY(0);
        }

        /* Smooth Accordion */
        .service-row-body {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.36s var(--ease-out-expo);
        }

        .service-row-inner {
            overflow: hidden;
            opacity: 0;
            transition: opacity 0.24s ease;
        }

        .service-row[data-open="true"] .service-row-body {
            grid-template-rows: 1fr;
        }

        .service-row[data-open="true"] .service-row-inner {
            opacity: 1;
            transition-delay: 0.06s;
        }

        .service-row .row-index {
            color: var(--text-muted);
            transition: color 0.2s ease;
        }

        .service-row[data-open="true"] .row-index {
            color: var(--accent-forge);
        }

        .service-row .row-plus {
            transition: transform 0.28s var(--ease-out-expo), border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .service-row[data-open="true"] .row-plus {
            transform: rotate(45deg);
            border-color: var(--accent-forge);
            background-color: var(--accent-forge);
            color: #1C1917;
        }

        /* Product Card */
        .product-card {
            transition: border-color 0.24s ease, background-color 0.24s ease, transform 0.28s var(--ease-out-expo), box-shadow 0.28s var(--ease-out-expo);
        }

        .product-card:hover {
            border-color: #78716C;
            transform: translateY(-3px);
            box-shadow: 0 18px 34px -20px rgba(0, 0, 0, 0.78);
        }

        .product-card:hover .product-card-title {
            color: var(--accent-forge);
        }

        /* Mobile Drawer */
        #mobileNav {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            pointer-events: none;
            border: 1px solid transparent;
            transition: max-height 0.32s var(--ease-out-expo), opacity 0.22s ease, border-color 0.22s ease;
        }

        #mobileNav.is-open {
            max-height: 440px;
            opacity: 1;
            pointer-events: auto;
            border-color: var(--border-steel);
        }

        /* Quick-View Modal */
        #productModal {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.22s ease;
        }

        #productModal.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        #productModalCard {
            opacity: 0;
            transform: translateY(12px) scale(0.98);
            transition: opacity 0.26s var(--ease-out-expo), transform 0.28s var(--ease-out-expo);
        }

        #productModal.is-open #productModalCard {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Segmented Nav Rail with Sliding Active Pill */
        .nav-rail {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 4px;
            background-color: rgba(41, 37, 36, 0.72);
            border: 1px solid rgba(68, 64, 60, 0.85);
            border-radius: 10px;
        }

        #navIndicator {
            position: absolute;
            top: 4px;
            left: 4px;
            height: calc(100% - 8px);
            width: 0;
            background-color: #1C1917;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 7px;
            box-shadow: 0 2px 8px -2px rgba(0, 0, 0, 0.55);
            opacity: 0;
            pointer-events: none;
            transition: transform 0.32s var(--ease-out-expo), width 0.32s var(--ease-out-expo), opacity 0.2s ease;
        }

        .nav-item {
            position: relative;
            z-index: 1;
            padding: 7px 14px;
            border-radius: 7px;
            transition: color 0.2s ease;
            white-space: nowrap;
        }

        .nav-item.is-active {
            color: var(--text-heading);
            font-weight: 600;
        }

        .nav-item:hover {
            color: var(--text-heading);
        }

        .mobile-nav-link.is-active {
            color: var(--accent-forge);
            background-color: rgba(252, 127, 12, 0.08);
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-in, .hero-media-in, .reveal {
                opacity: 1 !important;
                transform: none !important;
                animation: none !important;
                transition: none !important;
            }
            .service-row-body, .service-row-inner, .row-plus, .product-card, #mobileNav, #productModal, #productModalCard, #navShell, #navIndicator, #mobileNavWrap {
                transition: none !important;
            }
        }
    </style>
</head>
<body class="selection:bg-[#FC7F0C] selection:text-[#1C1917]">

    <div id="scrollProgress" aria-hidden="true"></div>

    <!-- Modern Floating Glass Navbar with Segmented Pill Rail -->
    <header id="masthead" class="sticky top-0 z-50">
        <div id="navOuter" class="relative max-w-[1280px] mx-auto px-3 sm:px-6 lg:px-10">
            <div id="navShell" class="h-[72px] px-3 sm:px-5 flex items-center justify-between gap-4">
                <a href="#beranda" class="bg-[#FAFAF9] px-2.5 py-1.5 rounded-lg inline-flex items-center flex-shrink-0 ring-1 ring-black/5" aria-label="Bengkel Mas Das Balai Karya">
                    <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Bengkel Mas Das Balai Karya" class="h-8 sm:h-9 w-auto object-contain">
                </a>

                <nav id="desktopNav" aria-label="Navigasi utama" class="hidden lg:flex">
                    <div class="nav-rail text-[13px] font-medium text-[#A8A29E]">
                        <span id="navIndicator" aria-hidden="true"></span>
                        <a href="#beranda" class="nav-item is-active">Beranda</a>
                        <a href="#layanan" class="nav-item">Layanan</a>
                        <a href="#produk" class="nav-item">Katalog</a>
                        <a href="#bengkel" class="nav-item">Tentang</a>
                        <a href="{{ route('kontak') }}" class="nav-item">Kontak</a>
                    </div>
                </nav>

                <div class="flex items-center gap-2.5 flex-shrink-0">
                    <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-2 btn-forge px-4 py-2.5 !rounded-lg text-xs font-bold tracking-wide group">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WhatsApp</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px] opacity-75 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                    </a>
                    <button type="button" id="menuToggleBtn" onclick="toggleMobileNav()" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileNav" class="lg:hidden w-10 h-10 rounded-lg border steel-border bg-[#292524]/90 text-[#FAFAF9] hover:border-[#FC7F0C] flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-bars text-sm" id="menuToggleIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Floating Mobile Drawer -->
            <div id="mobileNavWrap" class="lg:hidden absolute left-3 right-3 sm:left-6 sm:right-6 top-full mt-2">
                <div id="mobileNav" class="rounded-xl bg-[#24201E]/95 backdrop-blur-xl shadow-2xl shadow-black/60">
                    <div class="p-2 flex flex-col gap-0.5 text-sm font-medium">
                        <a href="#beranda" onclick="closeMobileNav()" class="mobile-nav-link is-active px-3.5 py-2.5 rounded-lg text-[#D6D3D1] hover:text-[#FAFAF9] hover:bg-[#292524] transition-colors">Beranda</a>
                        <a href="#layanan" onclick="closeMobileNav()" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-[#D6D3D1] hover:text-[#FAFAF9] hover:bg-[#292524] transition-colors">Layanan</a>
                        <a href="#produk" onclick="closeMobileNav()" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-[#D6D3D1] hover:text-[#FAFAF9] hover:bg-[#292524] transition-colors">Katalog Produk</a>
                        <a href="#bengkel" onclick="closeMobileNav()" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-[#D6D3D1] hover:text-[#FAFAF9] hover:bg-[#292524] transition-colors">Tentang Bengkel</a>
                        <a href="{{ route('kontak') }}" onclick="closeMobileNav()" class="mobile-nav-link px-3.5 py-2.5 rounded-lg text-[#D6D3D1] hover:text-[#FAFAF9] hover:bg-[#292524] transition-colors">Kontak</a>
                        <div class="h-px bg-[#44403C]/80 my-1.5"></div>
                        <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="btn-forge py-2.5 !rounded-lg text-center font-bold flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp text-sm"></i> Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- 1. Hero: Balanced Asymmetric Split, Fits Above the Fold -->
    <section id="beranda" class="py-10 sm:py-14 lg:py-16">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left Editorial Column -->
                <div class="lg:col-span-5">
                    <p class="hero-in text-xs font-medium text-[#A8A29E] uppercase tracking-[0.14em] mb-5" style="animation-delay: 0.04s;">
                        Spesialis Mesin Mie &mdash; Est. 2002
                    </p>
                    <h1 class="hero-in display-headline font-extrabold text-[#FAFAF9] mb-5" style="animation-delay: 0.1s;">
                        Mesin Mie Kuat.<br>
                        Siap Kerja Harian.
                    </h1>
                    <p class="hero-in text-[15px] sm:text-base text-[#D6D3D1] leading-relaxed max-w-md mb-8" style="animation-delay: 0.16s;">
                        Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik. Rangka tebal, suku cadang jelas, awet dipakai bertahun-tahun.
                    </p>
                    <div class="hero-in flex flex-wrap items-center gap-3" style="animation-delay: 0.22s;">
                        <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="btn-forge px-6 py-3.5 text-sm font-extrabold inline-flex items-center gap-2">
                            <i class="fa-brands fa-whatsapp text-base"></i> Tanya Harga
                        </a>
                        <a href="#produk" class="btn-steel px-6 py-3.5 text-sm font-semibold inline-flex items-center gap-2">
                            <span>Lihat Katalog</span>
                            <i class="fa-solid fa-arrow-down text-[11px] text-[#A8A29E]"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Clean Workshop Video Frame -->
                <div class="lg:col-span-7 hero-media-in">
                    <div class="relative bg-[#141210] border steel-border rounded-xl overflow-hidden shadow-2xl shadow-black/40 ring-1 ring-inset ring-white/[0.04]">
                        <div class="aspect-[16/10] relative overflow-hidden bg-black">
                            <video id="workshopVideo" autoplay loop muted playsinline class="w-full h-full object-cover">
                                <source src="{{ asset('video/background-web.mov') }}" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#141210]/45 via-transparent to-transparent pointer-events-none"></div>
                            <button type="button" onclick="toggleWorkshopVideo()" id="videoBtn" aria-label="Jeda video bengkel" class="absolute bottom-3.5 right-3.5 w-9 h-9 rounded-md bg-[#1C1917]/85 hover:bg-[#FC7F0C] backdrop-blur-sm border border-[#44403C] hover:border-[#FC7F0C] text-[#FAFAF9] hover:text-[#1C1917] inline-flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-pause text-[11px]" id="videoIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Hairline Grid Stats Strip (Uniform Padding via gap-px, Zero Stray Borders) -->
    <section class="py-2 bg-[#1C1917]">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-[#44403C] border steel-border rounded-xl overflow-hidden">
                <div class="bg-[#292524] p-6 sm:p-8 reveal" data-delay="0">
                    <p class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight tabular-nums text-[#FAFAF9]">2002</p>
                    <p class="text-xs font-semibold text-[#A8A29E] uppercase tracking-[0.1em] mt-2">Pengalaman</p>
                    <p class="text-xs text-[#D6D3D1] mt-1">Awal berkecimpung mesin mie</p>
                </div>
                <div class="bg-[#292524] p-6 sm:p-8 reveal" data-delay="60">
                    <p class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight tabular-nums text-[#FAFAF9]">2020</p>
                    <p class="text-xs font-semibold text-[#A8A29E] uppercase tracking-[0.1em] mt-2">Balai Karya</p>
                    <p class="text-xs text-[#D6D3D1] mt-1">Bengkel resmi beroperasi</p>
                </div>
                <div class="bg-[#292524] p-6 sm:p-8 reveal" data-delay="120">
                    <p class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight tabular-nums text-[#FC7F0C]">500+</p>
                    <p class="text-xs font-semibold text-[#A8A29E] uppercase tracking-[0.1em] mt-2">Unit Mesin</p>
                    <p class="text-xs text-[#D6D3D1] mt-1">Dirakit, diservis &amp; dikirim</p>
                </div>
                <div class="bg-[#292524] p-6 sm:p-8 reveal" data-delay="180">
                    <p class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-[#FAFAF9]">Nasional</p>
                    <p class="text-xs font-semibold text-[#A8A29E] uppercase tracking-[0.1em] mt-2">Pengiriman</p>
                    <p class="text-xs text-[#D6D3D1] mt-1">Packing aman seluruh Indonesia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Layanan Teknis (Aligned Flush Accordion, Square 1:1 Media) -->
    <section id="layanan" class="py-16 sm:py-24 bg-[#1C1917] scroll-mt-[76px]">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-8 border-b steel-border reveal">
                <div>
                    <p class="text-xs font-medium text-[#A8A29E] uppercase tracking-[0.14em] mb-2.5">Layanan Bengkel</p>
                    <h2 class="section-headline font-extrabold text-[#FAFAF9]">Layanan &amp; Perawatan</h2>
                </div>
                <a href="{{ route('layanan') }}" class="text-xs font-semibold uppercase tracking-[0.08em] text-[#D6D3D1] hover:text-[#FC7F0C] inline-flex items-center gap-2 transition-colors w-fit group">
                    <span>Lihat Semua Layanan</span>
                    <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>

            <div class="divide-y divide-[#44403C] border-b steel-border">
                @forelse($dataLayanan ?? [] as $index => $layanan)
                    <div class="service-row reveal" data-open="{{ $index === 0 ? 'true' : 'false' }}" data-delay="{{ $index * 50 }}">
                        <button type="button" onclick="toggleServiceRow(this)" class="w-full py-6 flex items-center justify-between gap-6 text-left group">
                            <div class="flex items-baseline gap-5 sm:gap-8 min-w-0">
                                <span class="row-index font-mono-spec text-xs font-semibold flex-shrink-0">0{{ $index + 1 }}</span>
                                <h3 class="text-lg sm:text-2xl font-bold text-[#FAFAF9] group-hover:text-[#FC7F0C] transition-colors truncate">
                                    {{ $layanan->nama_layanan }}
                                </h3>
                            </div>
                            <span class="row-plus w-9 h-9 rounded-md border steel-border text-[#D6D3D1] flex items-center justify-center flex-shrink-0 text-xs">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="service-row-body">
                            <div class="service-row-inner">
                                <div class="pb-8 sm:pl-12 md:pl-14 flex flex-col md:flex-row gap-6 md:gap-10 items-start justify-between">
                                    <div class="max-w-xl">
                                        <p class="text-[#D6D3D1] text-sm sm:text-[15px] leading-relaxed mb-5">{{ $layanan->deskripsi }}</p>
                                        <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.08em] text-[#FC7F0C] hover:text-[#FAFAF9] transition-colors group">
                                            <span>Jadwalkan Servis Ini</span>
                                            <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                                        </a>
                                    </div>
                                    @if($layanan->gambar)
                                        <div class="w-full sm:w-56 md:w-52 flex-shrink-0 aspect-square rounded-lg bg-[#141210] overflow-hidden border steel-border">
                                            <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-[#A8A29E] text-sm">
                        Daftar layanan sedang diperbarui.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. Katalog Produk (Edge-to-Edge Photos, No Nested White Box Padding) -->
    <section id="produk" class="py-16 sm:py-24 bg-[#292524] border-y steel-border scroll-mt-[76px]">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal">
                <div>
                    <p class="text-xs font-medium text-[#A8A29E] uppercase tracking-[0.14em] mb-2.5">Katalog Mesin</p>
                    <h2 class="section-headline font-extrabold text-[#FAFAF9]">Produk Unggulan</h2>
                </div>
                <a href="{{ route('produk') }}" class="btn-steel px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.08em] inline-flex items-center gap-2 w-fit group">
                    <span>Semua Katalog</span>
                    <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($dataProduk ?? [] as $index => $produk)
                    <button type="button"
                            class="product-card reveal group text-left border steel-border rounded-lg bg-[#1C1917] flex flex-col overflow-hidden"
                            data-delay="{{ $index * 50 }}"
                            data-nama="{{ $produk->nama_produk }}"
                            data-harga="{{ number_format($produk->harga, 0, ',', '.') }}"
                            data-deskripsi="{{ $produk->deskripsi }}"
                            data-gambar="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : '' }}"
                            onclick="openProductModal(this)">
                        <div class="w-full aspect-square bg-[#141210] overflow-hidden border-b steel-border flex items-center justify-center">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                            @else
                                <i class="fa-solid fa-cube text-4xl text-[#57534E]"></i>
                            @endif
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <h3 class="product-card-title text-base font-bold text-[#FAFAF9] tracking-tight transition-colors line-clamp-1">
                                    {{ $produk->nama_produk }}
                                </h3>
                                <p class="text-[13px] text-[#A8A29E] mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ $produk->deskripsi }}
                                </p>
                            </div>
                            <div class="pt-4 border-t steel-border flex items-center justify-between gap-2">
                                <span class="font-mono-spec text-sm font-semibold text-[#FC7F0C] tabular-nums">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                <span class="text-xs font-medium text-[#D6D3D1] group-hover:text-[#FAFAF9] inline-flex items-center gap-1 transition-all group-hover:translate-x-0.5">Detail &rarr;</span>
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full border steel-border rounded-lg py-14 text-center text-[#A8A29E] text-sm bg-[#1C1917]">
                        Belum ada produk ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. Tentang Bengkel (Respecting Real Landscape 3:2 Photo Ratio) -->
    <section id="bengkel" class="py-16 sm:py-24 bg-[#1C1917] scroll-mt-[76px]">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <!-- Left Media Stack: Landscape Mechanic Photo + Video + Workshop Standard -->
                <div class="lg:col-span-6 space-y-4 reveal">
                    <div class="aspect-[3/2] bg-[#292524] rounded-xl overflow-hidden border steel-border group">
                        <img src="{{ asset('images/mekanik.jpg') }}" alt="Mekanik Bengkel Mas Das sedang merakit mesin mie" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-stretch">
                        <div class="sm:col-span-7 aspect-[16/10] sm:aspect-auto min-h-[150px] bg-[#141210] rounded-lg overflow-hidden border steel-border">
                            <video autoplay loop muted playsinline class="w-full h-full object-cover">
                                <source src="{{ asset('video/area.MOV') }}" type="video/mp4">
                            </video>
                        </div>
                        <div class="sm:col-span-5 bg-[#292524] rounded-lg border steel-border border-t-2 border-t-[#FC7F0C] p-5 flex flex-col justify-between">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#A8A29E]">Standar Bengkel</span>
                            <p class="text-sm font-bold text-[#FAFAF9] leading-snug mt-3">Minim kerusakan, awet dipakai kerja keras tiap hari.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Editorial Text + Clean Flush Spec List -->
                <div class="lg:col-span-6 reveal" data-delay="80">
                    <p class="text-xs font-medium text-[#A8A29E] uppercase tracking-[0.14em] mb-2.5">
                        Tentang Bengkel
                    </p>
                    <h2 class="section-headline font-extrabold text-[#FAFAF9] mb-4">
                        Dibuat oleh orang bengkel, untuk kerja harian yang berat.
                    </h2>
                    <p class="text-[#D6D3D1] text-[15px] leading-relaxed mb-8 max-w-xl">
                        Kami mengevaluasi kualitas rangka, ketebalan plat, dan komponen penggerak berdasarkan keluhan nyata pelanggan di lapangan — bukan sekadar mengejar tampilan.
                    </p>

                    <div class="divide-y divide-[#44403C] border-y steel-border">
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 sm:col-span-1 font-mono-spec text-xs font-semibold text-[#A8A29E]">01</span>
                            <div class="col-span-10 sm:col-span-11">
                                <h3 class="font-bold text-[#FAFAF9] text-[15px]">Bahan Tebal &amp; Rangka Kokoh</h3>
                                <p class="text-sm text-[#A8A29E] mt-1 leading-relaxed">Lebih stabil saat produksi tinggi dan tidak cepat aus atau goyang.</p>
                            </div>
                        </div>
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 sm:col-span-1 font-mono-spec text-xs font-semibold text-[#A8A29E]">02</span>
                            <div class="col-span-10 sm:col-span-11">
                                <h3 class="font-bold text-[#FAFAF9] text-[15px]">Suku Cadang Terjamin</h3>
                                <p class="text-sm text-[#A8A29E] mt-1 leading-relaxed">Perbaikan cepat ketika butuh ganti part tanpa menghentikan usaha terlalu lama.</p>
                            </div>
                        </div>
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 sm:col-span-1 font-mono-spec text-xs font-semibold text-[#A8A29E]">03</span>
                            <div class="col-span-10 sm:col-span-11">
                                <h3 class="font-bold text-[#FAFAF9] text-[15px]">Harga Jujur &amp; Terbuka</h3>
                                <p class="text-sm text-[#A8A29E] mt-1 leading-relaxed">Estimasi biaya dijelaskan dulu sebelum mesin dibongkar atau dirakit.</p>
                            </div>
                        </div>
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 sm:col-span-1 font-mono-spec text-xs font-semibold text-[#A8A29E]">04</span>
                            <div class="col-span-10 sm:col-span-11">
                                <h3 class="font-bold text-[#FAFAF9] text-[15px]">Pengiriman Seluruh Indonesia</h3>
                                <p class="text-sm text-[#A8A29E] mt-1 leading-relaxed">Dikemas rapi dan aman untuk pengiriman luar kota maupun luar pulau.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Contained Brand Orange CTA Panel (High Impact, Not Loud Wall-to-Wall) -->
    <section class="pb-16 sm:pb-24 bg-[#1C1917]">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-10 reveal">
            <div class="bg-[#FC7F0C] text-[#1C1917] rounded-xl p-8 sm:p-11 lg:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-7 shadow-xl shadow-black/25">
                <div class="max-w-xl">
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: #1C1917;">
                        Butuh mesin baru atau servis cepat?
                    </h2>
                    <p class="text-[#1C1917]/85 text-sm sm:text-[15px] mt-2 font-medium leading-relaxed">
                        Konsultasi spesifikasi dan estimasi biaya langsung via WhatsApp atau form kontak — tanpa perlu daftar akun.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                    <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="bg-[#1C1917] hover:bg-[#141210] text-[#FAFAF9] rounded-md px-6 py-3.5 text-sm font-extrabold inline-flex items-center justify-center gap-2 transition-colors">
                        <i class="fa-brands fa-whatsapp text-base text-[#FC7F0C]"></i> Hubungi WhatsApp
                    </a>
                    <a href="{{ route('kontak') }}" class="bg-transparent border-2 border-[#1C1917] text-[#1C1917] hover:bg-[#1C1917] hover:text-[#FAFAF9] rounded-md px-6 py-3 text-sm font-extrabold inline-flex items-center justify-center transition-colors">
                        Isi Form Kontak
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Footer -->
    <footer class="bg-[#141210] text-[#D6D3D1] pt-14 pb-8 border-t steel-border">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b steel-border">
                <div class="md:col-span-5">
                    <div class="bg-[#FAFAF9] px-3.5 py-2 rounded-md inline-flex items-center mb-5">
                        <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Mas Das Balai Karya" class="h-10 sm:h-11 w-auto object-contain">
                    </div>
                    <p class="text-sm leading-relaxed max-w-sm text-[#A8A29E]">
                        Bengkel spesialis pembuatan, modifikasi, dan perawatan mesin produksi mie untuk UMKM hingga industri di seluruh Indonesia.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#FAFAF9] mb-4">Halaman</p>
                    <ul class="space-y-2.5 text-sm text-[#A8A29E]">
                        <li><a href="#beranda" class="hover:text-[#FC7F0C] transition-colors">Beranda</a></li>
                        <li><a href="{{ route('layanan') }}" class="hover:text-[#FC7F0C] transition-colors">Layanan</a></li>
                        <li><a href="{{ route('produk') }}" class="hover:text-[#FC7F0C] transition-colors">Katalog</a></li>
                        <li><a href="{{ route('tentang') }}" class="hover:text-[#FC7F0C] transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('kontak') }}" class="hover:text-[#FC7F0C] transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#FAFAF9] mb-4">Jam Operasional</p>
                    <ul class="space-y-2.5 text-sm font-mono-spec text-[#A8A29E]">
                        <li class="flex justify-between gap-4 border-b steel-border pb-2"><span class="text-[#FAFAF9]">Sen–Jum</span><span>08:00–17:00</span></li>
                        <li class="flex justify-between gap-4 border-b steel-border pb-2"><span class="text-[#FAFAF9]">Sabtu</span><span>08:00–14:00</span></li>
                        <li class="flex justify-between gap-4"><span class="text-[#FC7F0C]">Minggu</span><span>Tutup</span></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#FAFAF9] mb-4">Sosial</p>
                    <ul class="space-y-2.5 text-sm text-[#A8A29E]">
                        <li><a href="https://www.instagram.com/bengkel_masdasbalaikarya?igsh=MXNlcTJ1NHlvZWZpOA" target="_blank" rel="noopener noreferrer" class="hover:text-[#FC7F0C] transition-colors">Instagram</a></li>
                        <li><a href="https://www.tiktok.com/@bengkel.mas.das?_r=1&_t=ZS-97Q0SDmSG19" target="_blank" rel="noopener noreferrer" class="hover:text-[#FC7F0C] transition-colors">TikTok</a></li>
                        <li><a href="https://youtube.com/@masdasbalaikarya6466?si=Fan_B3LuR54TIXVE" target="_blank" rel="noopener noreferrer" class="hover:text-[#FC7F0C] transition-colors">YouTube</a></li>
                        <li><a href="https://maps.app.goo.gl/ULxf7SndVmWbEfVG9" target="_blank" rel="noopener noreferrer" class="hover:text-[#FC7F0C] transition-colors">Google Maps</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-[#78716C]">
                <p>&copy; 2026 Bengkel Mas Das Balai Karya</p>
                <p>WA +62 856-4221-9597</p>
            </div>
        </div>
    </footer>

    <!-- Quick-View Product Modal (Uncropped object-contain view) -->
    <div id="productModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="pmTitle" aria-hidden="true">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeProductModal()"></div>
        <div id="productModalCard" class="relative bg-[#292524] max-w-3xl w-full grid grid-cols-1 md:grid-cols-2 border steel-border rounded-xl shadow-2xl overflow-hidden">
            <button type="button" onclick="closeProductModal()" aria-label="Tutup pratinjau" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-md bg-[#1C1917] border steel-border text-[#FAFAF9] hover:bg-[#FC7F0C] hover:text-[#1C1917] hover:border-[#FC7F0C] flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
            <div class="bg-[#141210] aspect-square flex items-center justify-center overflow-hidden border-b md:border-b-0 md:border-r steel-border p-3">
                <img id="pmImg" src="" alt="" class="max-w-full max-h-full object-contain hidden">
                <i id="pmEmpty" class="fa-solid fa-cube text-6xl text-[#57534E] hidden"></i>
            </div>
            <div class="p-6 sm:p-7 flex flex-col justify-between max-h-[85vh] overflow-y-auto">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#A8A29E] mb-2">Spesifikasi Produk</p>
                    <h3 id="pmTitle" class="text-2xl font-extrabold text-[#FAFAF9] tracking-tight mb-2"></h3>
                    <p id="pmPrice" class="font-mono-spec text-lg font-semibold text-[#FC7F0C] pb-4 mb-4 border-b steel-border tabular-nums"></p>
                    <p id="pmDesc" class="text-sm text-[#D6D3D1] leading-relaxed whitespace-pre-line"></p>
                </div>
                <div class="flex flex-col gap-2.5 mt-6 pt-5 border-t steel-border">
                    <a id="pmWaLink" href="#" target="_blank" rel="noopener noreferrer" class="btn-forge w-full py-3.5 text-sm font-extrabold flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-base"></i> Tanya / Pesan via WhatsApp
                    </a>
                    <a href="{{ route('produk') }}" class="btn-steel w-full py-3 text-xs font-semibold uppercase tracking-[0.08em] text-center">
                        Lihat Semua di Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function toggleMobileNav() {
            const nav = document.getElementById('mobileNav');
            const btn = document.getElementById('menuToggleBtn');
            const icon = document.getElementById('menuToggleIcon');
            const isOpen = nav.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', String(isOpen));
            icon.className = isOpen ? 'fa-solid fa-xmark text-sm' : 'fa-solid fa-bars text-sm';
        }

        function closeMobileNav() {
            const nav = document.getElementById('mobileNav');
            const btn = document.getElementById('menuToggleBtn');
            const icon = document.getElementById('menuToggleIcon');
            nav.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            icon.className = 'fa-solid fa-bars text-sm';
        }

        function toggleWorkshopVideo() {
            const video = document.getElementById('workshopVideo');
            const icon = document.getElementById('videoIcon');
            const btn = document.getElementById('videoBtn');
            if (!video) return;
            if (video.paused) {
                video.play();
                icon.className = 'fa-solid fa-pause text-[11px]';
                btn.setAttribute('aria-label', 'Jeda video bengkel');
            } else {
                video.pause();
                icon.className = 'fa-solid fa-play text-[11px]';
                btn.setAttribute('aria-label', 'Putar video bengkel');
            }
        }

        function toggleServiceRow(btn) {
            const row = btn.closest('.service-row');
            const isOpen = row.getAttribute('data-open') === 'true';
            document.querySelectorAll('.service-row').forEach(r => r.setAttribute('data-open', 'false'));
            if (!isOpen) row.setAttribute('data-open', 'true');
        }

        function openProductModal(el) {
            const nama = el.dataset.nama || '';
            const harga = el.dataset.harga || '0';
            const desc = el.dataset.deskripsi || '';
            const img = el.dataset.gambar || '';

            document.getElementById('pmTitle').textContent = nama;
            document.getElementById('pmPrice').textContent = 'Rp ' + harga;
            document.getElementById('pmDesc').textContent = desc;

            const imgEl = document.getElementById('pmImg');
            const emptyEl = document.getElementById('pmEmpty');
            if (img) {
                imgEl.src = img;
                imgEl.alt = nama;
                imgEl.classList.remove('hidden');
                emptyEl.classList.add('hidden');
            } else {
                imgEl.classList.add('hidden');
                emptyEl.classList.remove('hidden');
            }

            const msg = encodeURIComponent('Halo Bengkel Mas Das, saya ingin tanya detail produk ' + nama + '.');
            document.getElementById('pmWaLink').href = 'https://wa.me/6285642219597?text=' + msg;

            const modal = document.getElementById('productModal');
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeProductModal() {
            const modal = document.getElementById('productModal');
            if (!modal || !modal.classList.contains('is-open')) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeProductModal();
                closeMobileNav();
            }
        });

        (function () {
            const bar = document.getElementById('scrollProgress');
            const masthead = document.getElementById('masthead');
            let ticking = false;

            function onScroll() {
                const y = window.scrollY;
                const max = document.documentElement.scrollHeight - window.innerHeight;
                if (bar && max > 0) {
                    bar.style.width = ((y / max) * 100).toFixed(2) + '%';
                }
                if (masthead) {
                    masthead.classList.toggle('is-scrolled', y > 24);
                }
                ticking = false;
            }

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(onScroll);
                    ticking = true;
                }
            }, { passive: true });
            onScroll();
        })();

        (function () {
            const reveals = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window) || reducedMotion) {
                reveals.forEach(el => el.classList.add('is-in'));
                return;
            }

            const obs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const delay = parseInt(el.dataset.delay || '0', 10);
                    setTimeout(() => el.classList.add('is-in'), delay);
                    obs.unobserve(el);
                });
            }, { threshold: 0.1 });

            reveals.forEach(el => obs.observe(el));
        })();

        (function () {
            const sections = document.querySelectorAll('section[id]');
            const desktopLinks = document.querySelectorAll('#desktopNav a.nav-item');
            const scrollLinks = document.querySelectorAll('#desktopNav a.nav-item[href^="#"]');
            const mobileLinks = document.querySelectorAll('.mobile-nav-link[href^="#"]');
            const rail = document.querySelector('.nav-rail');
            const indicator = document.getElementById('navIndicator');

            function moveIndicator(target) {
                if (!indicator || !target || !rail) return;
                const railRect = rail.getBoundingClientRect();
                const linkRect = target.getBoundingClientRect();
                if (railRect.width === 0) return;
                const insetLeft = rail.clientLeft + 4;
                indicator.style.width = linkRect.width + 'px';
                indicator.style.transform = 'translateX(' + (linkRect.left - railRect.left - insetLeft) + 'px)';
                indicator.style.opacity = '1';
            }

            function syncActiveIndicator() {
                const active = document.querySelector('#desktopNav a.nav-item.is-active') || scrollLinks[0];
                moveIndicator(active);
            }

            desktopLinks.forEach(link => {
                link.addEventListener('mouseenter', () => moveIndicator(link));
                link.addEventListener('focus', () => moveIndicator(link));
            });

            if (rail) {
                rail.addEventListener('mouseleave', syncActiveIndicator);
            }

            window.addEventListener('resize', syncActiveIndicator, { passive: true });
            window.addEventListener('load', syncActiveIndicator);
            requestAnimationFrame(syncActiveIndicator);

            if (!('IntersectionObserver' in window)) return;

            const obs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const id = entry.target.id;
                    scrollLinks.forEach(link => {
                        link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
                    });
                    mobileLinks.forEach(link => {
                        link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
                    });
                    syncActiveIndicator();
                });
            }, { rootMargin: '-30% 0px -60% 0px', threshold: 0 });

            sections.forEach(sec => obs.observe(sec));
        })();
    </script>
</body>
</html>
