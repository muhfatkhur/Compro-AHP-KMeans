<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel Mas Das Balai Karya — Spesialis Mesin Mie</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ink: #111110;
            --ink-soft: #52524e;
            --paper: #f7f6f2;
            --surface: #ffffff;
            --line: #dfddd6;
            --brand: #e24e10;
            --brand-hover: #c23e08;
        }

        body {
            font-family: 'Geist', sans-serif;
            background-color: var(--paper);
            color: var(--ink);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .font-display {
            font-family: 'Outfit', sans-serif;
        }

        .font-mono-spec {
            font-family: 'Geist Mono', monospace;
        }

        .display-headline {
            font-size: clamp(2.5rem, 6vw, 5.1rem);
            letter-spacing: -0.04em;
            line-height: 1.02;
        }

        .section-headline {
            font-size: clamp(1.9rem, 3.8vw, 3.1rem);
            letter-spacing: -0.03em;
            line-height: 1.06;
        }

        .hairline {
            border-color: var(--line);
        }

        .btn-orange {
            background-color: var(--brand);
            color: #ffffff;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .btn-orange:hover {
            background-color: var(--brand-hover);
        }

        .btn-orange:active {
            transform: scale(0.985);
        }

        .service-row-body {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .service-row[data-open="true"] .service-row-body {
            grid-template-rows: 1fr;
        }

        .service-row-inner {
            overflow: hidden;
        }

        .service-row .row-plus {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .service-row[data-open="true"] .row-plus {
            transform: rotate(45deg);
        }

        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-in {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            .service-row-body, .row-plus { transition: none; }
        }
    </style>
</head>
<body class="selection:bg-[#e24e10] selection:text-white">

    <!-- Top Technical Utility Bar -->
    <div class="bg-[#111110] text-[#d4d2c9] border-b border-white/10">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10 h-9 flex items-center justify-between text-[11px] font-mono-spec tracking-wide">
            <span class="truncate">MAS DAS BALAI KARYA — SPESIALIS MESIN MIE</span>
            <div class="hidden sm:flex items-center gap-6 flex-shrink-0">
                <span>EST. 2002</span>
                <span>SEN–JUM 08:00–17:00</span>
                <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="text-[#ff834d] hover:text-white transition-colors">WA +62 856-4221-9597</a>
            </div>
        </div>
    </div>

    <!-- Main Sticky Masthead -->
    <header id="masthead" class="sticky top-0 z-50 bg-[#f7f6f2]/92 backdrop-blur-md border-b hairline transition-colors duration-200">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10 h-[72px] flex items-center justify-between gap-6">
            <a href="#beranda" class="flex items-center flex-shrink-0" aria-label="Bengkel Mas Das Balai Karya">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo Bengkel Mas Das Balai Karya" class="h-9 sm:h-10 w-auto object-contain mix-blend-multiply">
            </a>

            <nav class="hidden lg:flex items-center gap-8 text-[13px] font-semibold text-[#52524e]">
                <a href="#beranda" class="text-[#111110] hover:text-[#e24e10] transition-colors">Beranda</a>
                <a href="#bengkel" class="hover:text-[#111110] transition-colors">Tentang</a>
                <a href="#layanan" class="hover:text-[#111110] transition-colors">Layanan</a>
                <a href="#produk" class="hover:text-[#111110] transition-colors">Katalog</a>
                <a href="{{ route('kontak') }}" class="hover:text-[#111110] transition-colors">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5 flex-shrink-0">
                <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-2 btn-orange px-4 py-2.5 rounded-sm text-xs font-bold tracking-wide">
                    <span>WhatsApp</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
                <button type="button" id="menuToggleBtn" onclick="toggleMobileNav()" aria-label="Buka menu navigasi" class="lg:hidden w-10 h-10 border hairline bg-white text-[#111110] flex items-center justify-center">
                    <i class="fa-solid fa-bars text-sm" id="menuToggleIcon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileNav" class="lg:hidden hidden border-t hairline bg-white">
            <div class="px-5 py-4 flex flex-col divide-y divide-[#eceae3] text-sm font-semibold">
                <a href="#beranda" onclick="closeMobileNav()" class="py-3 text-[#e24e10]">Beranda</a>
                <a href="#bengkel" onclick="closeMobileNav()" class="py-3 text-[#111110]">Tentang Bengkel</a>
                <a href="#layanan" onclick="closeMobileNav()" class="py-3 text-[#111110]">Portofolio Layanan</a>
                <a href="#produk" onclick="closeMobileNav()" class="py-3 text-[#111110]">Katalog Produk</a>
                <a href="{{ route('kontak') }}" onclick="closeMobileNav()" class="py-3 text-[#111110]">Kontak</a>
                <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="mt-3 btn-orange py-3 text-center rounded-sm">Chat WhatsApp</a>
            </div>
        </div>
    </header>

    <!-- 1. Editorial Architectural Hero -->
    <section id="beranda" class="pt-10 sm:pt-14 pb-12 sm:pb-16">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-end pb-10 sm:pb-12">
                <div class="lg:col-span-8">
                    <p class="font-mono-spec text-xs font-medium text-[#e24e10] uppercase tracking-[0.14em] mb-4">
                        [01] Bengkel Manufaktur &amp; Servis Mesin Mie
                    </p>
                    <h1 class="display-headline font-extrabold text-[#111110]">
                        Mesin mie yang awet dipakai bertahun-tahun.
                    </h1>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-6 lg:pb-2">
                    <p class="text-[15px] sm:text-base text-[#52524e] leading-relaxed">
                        Kami merakit, memodifikasi, dan menyervis mesin mie untuk warung UMKM sampai pabrik. Material tebal, suku cadang jelas, pengerjaan rapi.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="btn-orange px-6 py-3.5 rounded-sm text-xs sm:text-sm font-bold inline-flex items-center gap-2.5">
                            <i class="fa-brands fa-whatsapp text-base"></i> Tanya Harga &amp; Spek
                        </a>
                        <a href="#produk" class="px-6 py-3.5 rounded-sm text-xs sm:text-sm font-bold border border-[#111110] text-[#111110] hover:bg-[#111110] hover:text-white transition-colors">
                            Lihat Katalog
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sharp-Framed Full-Width Workshop Video Stage -->
            <div class="bg-[#111110] rounded-sm overflow-hidden border border-[#111110]">
                <div class="relative aspect-[16/9] sm:aspect-[21/9] bg-black overflow-hidden">
                    <video id="workshopVideo" autoplay loop muted playsinline class="w-full h-full object-cover opacity-95">
                        <source src="{{ asset('video/background-web.mov') }}" type="video/mp4">
                    </video>
                </div>
                <div class="px-4 sm:px-6 py-3 flex items-center justify-between gap-4 border-t border-white/10 text-[11px] font-mono-spec text-[#c9c7be]">
                    <span class="truncate">DOKUMENTASI — AKTIVITAS BENGKEL MAS DAS BALAI KARYA</span>
                    <button type="button" onclick="toggleWorkshopVideo()" id="videoBtn" class="inline-flex items-center gap-2 text-white hover:text-[#ff834d] transition-colors flex-shrink-0">
                        <i class="fa-solid fa-pause text-[10px]" id="videoIcon"></i>
                        <span id="videoLabel">JEDA</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Hard-Ruled Number Strip (No Card Boxes, Pure Engineering Typography) -->
    <section class="border-y border-[#111110] bg-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 hairline">
                <div class="py-7 sm:py-9 pr-4 sm:px-6 lg:pl-0 reveal">
                    <p class="font-mono-spec text-[11px] text-[#e24e10] mb-2">PENGALAMAN</p>
                    <p class="text-4xl sm:text-5xl font-extrabold tracking-tight tabular-nums text-[#111110]">2002</p>
                    <p class="text-xs sm:text-sm text-[#52524e] mt-1.5">Awal berkecimpung di dunia mesin mie</p>
                </div>
                <div class="py-7 sm:py-9 pl-5 sm:px-6 reveal">
                    <p class="font-mono-spec text-[11px] text-[#e24e10] mb-2">BALAI KARYA</p>
                    <p class="text-4xl sm:text-5xl font-extrabold tracking-tight tabular-nums text-[#111110]">2020</p>
                    <p class="text-xs sm:text-sm text-[#52524e] mt-1.5">Bengkel resmi berdiri &amp; terus berkembang</p>
                </div>
                <div class="py-7 sm:py-9 pr-4 sm:px-6 reveal">
                    <p class="font-mono-spec text-[11px] text-[#e24e10] mb-2">REKAM JEJAK</p>
                    <p class="text-4xl sm:text-5xl font-extrabold tracking-tight tabular-nums text-[#111110]">500+</p>
                    <p class="text-xs sm:text-sm text-[#52524e] mt-1.5">Unit mesin dirakit, diperbaiki &amp; dikirim</p>
                </div>
                <div class="py-7 sm:py-9 pl-5 sm:px-6 lg:pr-0 reveal">
                    <p class="font-mono-spec text-[11px] text-[#e24e10] mb-2">JANGKAUAN</p>
                    <p class="text-4xl sm:text-5xl font-extrabold tracking-tight text-[#111110]">Nasional</p>
                    <p class="text-xs sm:text-sm text-[#52524e] mt-1.5">Pengiriman aman ke seluruh Indonesia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. About & Build Standards (Editorial Photo Pair + Spec Ledger) -->
    <section id="bengkel" class="py-20 sm:py-28 scroll-mt-16">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <!-- Left Photos -->
                <div class="lg:col-span-6 grid grid-cols-12 gap-4 reveal">
                    <div class="col-span-7 aspect-[4/5] bg-[#e6e4dd] overflow-hidden border hairline">
                        <img src="{{ asset('images/mekanik.jpg') }}" alt="Mekanik Bengkel Mas Das" class="w-full h-full object-cover">
                    </div>
                    <div class="col-span-5 flex flex-col gap-4">
                        <div class="aspect-[4/5] bg-[#111110] overflow-hidden border border-[#111110]">
                            <video autoplay loop muted playsinline class="w-full h-full object-cover">
                                <source src="{{ asset('video/area.MOV') }}" type="video/mp4">
                            </video>
                        </div>
                        <div class="bg-[#e24e10] text-white p-5 flex-1 flex flex-col justify-between">
                            <span class="font-mono-spec text-[10px] tracking-widest uppercase text-white/80">Standar Kerja</span>
                            <p class="text-sm sm:text-base font-bold leading-snug mt-3">Minim kerusakan, awet dipakai kerja keras tiap hari.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Editorial Text + Hairline Ledger -->
                <div class="lg:col-span-6 reveal">
                    <p class="font-mono-spec text-xs font-medium text-[#e24e10] uppercase tracking-[0.14em] mb-4">
                        [02] Kenapa Bengkel Mas Das
                    </p>
                    <h2 class="section-headline font-extrabold text-[#111110] mb-5">
                        Dibuat oleh orang bengkel, untuk kerja harian yang berat.
                    </h2>
                    <p class="text-[#52524e] text-base leading-relaxed mb-10 max-w-xl">
                        Kami terus mengevaluasi kualitas rangka, ketebalan plat, dan komponen penggerak berdasarkan keluhan nyata pelanggan di lapangan — bukan sekadar mengejar tampilan.
                    </p>

                    <div class="divide-y hairline border-y hairline">
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 font-mono-spec text-xs font-semibold text-[#e24e10]">01</span>
                            <div class="col-span-10">
                                <h3 class="font-bold text-[#111110] text-base">Bahan Tebal &amp; Rangka Kokoh</h3>
                                <p class="text-sm text-[#52524e] mt-1">Lebih stabil saat produksi tinggi dan tidak cepat aus atau goyang.</p>
                            </div>
                        </div>
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 font-mono-spec text-xs font-semibold text-[#e24e10]">02</span>
                            <div class="col-span-10">
                                <h3 class="font-bold text-[#111110] text-base">Suku Cadang Terjamin</h3>
                                <p class="text-sm text-[#52524e] mt-1">Perbaikan cepat ketika butuh ganti part tanpa menghentikan usaha terlalu lama.</p>
                            </div>
                        </div>
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 font-mono-spec text-xs font-semibold text-[#e24e10]">03</span>
                            <div class="col-span-10">
                                <h3 class="font-bold text-[#111110] text-base">Harga Jujur &amp; Terbuka</h3>
                                <p class="text-sm text-[#52524e] mt-1">Estimasi biaya dijelaskan dulu sebelum mesin dibongkar atau dirakit.</p>
                            </div>
                        </div>
                        <div class="py-5 grid grid-cols-12 gap-4 items-baseline">
                            <span class="col-span-2 font-mono-spec text-xs font-semibold text-[#e24e10]">04</span>
                            <div class="col-span-10">
                                <h3 class="font-bold text-[#111110] text-base">Pengiriman Seluruh Indonesia</h3>
                                <p class="text-sm text-[#52524e] mt-1">Dikemas rapi dan aman untuk pengiriman luar kota maupun luar pulau.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Interactive Expandable Service Index (Distinctive, Non-Generic Layout) -->
    <section id="layanan" class="py-20 sm:py-28 bg-[#111110] text-white scroll-mt-16">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10 border-b border-white/15">
                <div>
                    <p class="font-mono-spec text-xs text-[#ff834d] uppercase tracking-[0.14em] mb-4">[03] Layanan Teknis</p>
                    <h2 class="section-headline font-extrabold text-white">Apa yang kami kerjakan.</h2>
                </div>
                <a href="{{ route('layanan') }}" class="font-mono-spec text-xs uppercase tracking-wider text-white/80 hover:text-[#ff834d] inline-flex items-center gap-2 transition-colors w-fit">
                    Halaman Layanan Lengkap <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="divide-y divide-white/15 border-b border-white/15">
                @forelse($dataLayanan ?? [] as $index => $layanan)
                    <div class="service-row" data-open="{{ $index === 0 ? 'true' : 'false' }}">
                        <button type="button" onclick="toggleServiceRow(this)" class="w-full py-7 sm:py-8 flex items-center justify-between gap-6 text-left group">
                            <div class="flex items-baseline gap-5 sm:gap-10 min-w-0">
                                <span class="font-mono-spec text-sm text-[#ff834d] flex-shrink-0">0{{ $index + 1 }}</span>
                                <h3 class="text-xl sm:text-3xl font-bold text-white group-hover:text-[#ff834d] transition-colors truncate">
                                    {{ $layanan->nama_layanan }}
                                </h3>
                            </div>
                            <span class="row-plus w-10 h-10 border border-white/25 group-hover:border-[#ff834d] group-hover:text-[#ff834d] flex items-center justify-center flex-shrink-0 text-sm">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="service-row-body">
                            <div class="service-row-inner">
                                <div class="pb-8 sm:pl-[74px] grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                                    <div class="md:col-span-7">
                                        <p class="text-[#c9c7be] text-sm sm:text-base leading-relaxed mb-5">{{ $layanan->deskripsi }}</p>
                                        <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 font-mono-spec text-xs font-semibold uppercase tracking-wider text-[#ff834d] hover:text-white transition-colors">
                                            Jadwalkan Servis Ini <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    </div>
                                    @if($layanan->gambar)
                                        <div class="md:col-span-5 aspect-[16/10] bg-zinc-900 overflow-hidden border border-white/10">
                                            <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-14 text-center text-[#9b9a92] font-mono-spec text-xs uppercase tracking-wider">
                        Daftar layanan sedang diperbarui.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. Precision Product Catalog Grid (1px Hairline Gallery + Quick-View) -->
    <section id="produk" class="py-20 sm:py-28 bg-white scroll-mt-16">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal">
                <div>
                    <p class="font-mono-spec text-xs font-medium text-[#e24e10] uppercase tracking-[0.14em] mb-4">[04] Katalog Pilihan</p>
                    <h2 class="section-headline font-extrabold text-[#111110]">Mesin &amp; suku cadang.</h2>
                </div>
                <a href="{{ route('produk') }}" class="px-5 py-3 border border-[#111110] text-[#111110] hover:bg-[#111110] hover:text-white font-mono-spec text-xs font-semibold uppercase tracking-wider transition-colors w-fit">
                    Buka Semua Katalog &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l hairline reveal">
                @forelse($dataProduk ?? [] as $produk)
                    <button type="button"
                            class="group text-left border-r border-b hairline p-5 sm:p-6 bg-white hover:bg-[#f7f6f2] transition-colors flex flex-col justify-between"
                            data-nama="{{ $produk->nama_produk }}"
                            data-harga="{{ number_format($produk->harga, 0, ',', '.') }}"
                            data-deskripsi="{{ $produk->deskripsi }}"
                            data-gambar="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : '' }}"
                            onclick="openProductModal(this)">
                        <div>
                            <div class="aspect-square bg-[#f2f0ea] overflow-hidden mb-5 flex items-center justify-center border hairline">
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <i class="fa-solid fa-cube text-4xl text-[#c7c4bb]"></i>
                                @endif
                            </div>
                            <h3 class="text-base font-bold text-[#111110] tracking-tight group-hover:text-[#e24e10] transition-colors line-clamp-1">
                                {{ $produk->nama_produk }}
                            </h3>
                            <p class="text-xs sm:text-sm text-[#52524e] mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $produk->deskripsi }}
                            </p>
                        </div>
                        <div class="pt-5 mt-5 border-t hairline flex items-center justify-between gap-2">
                            <span class="font-mono-spec text-sm font-semibold text-[#111110] tabular-nums">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            <span class="font-mono-spec text-[11px] font-semibold text-[#e24e10] group-hover:translate-x-0.5 transition-transform">DETAIL &rarr;</span>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full border-r border-b hairline py-16 text-center text-[#52524e] font-mono-spec text-xs uppercase tracking-wider">
                        Belum ada produk ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 6. Strong Split Conversion Band -->
    <section class="bg-[#e24e10] text-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10 py-16 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                <p class="font-mono-spec text-xs uppercase tracking-[0.16em] text-white/80 mb-3">Konsultasi Langsung</p>
                <h2 class="section-headline font-extrabold text-white mb-3">Butuh mesin baru atau servis cepat?</h2>
                <p class="text-white/90 text-sm sm:text-base max-w-xl">
                    Tidak perlu daftar akun. Langsung kirim pesan lewat WhatsApp atau formulir kontak untuk estimasi &amp; rekomendasi mesin sesuai skala usaha Anda.
                </p>
            </div>
            <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col xl:flex-row lg:items-end xl:items-center gap-3 lg:justify-end">
                <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" class="bg-[#111110] hover:bg-black text-white px-7 py-4 rounded-sm text-sm font-bold inline-flex items-center justify-center gap-2.5 transition-colors">
                    <i class="fa-brands fa-whatsapp text-lg"></i> 0856-4221-9597
                </a>
                <a href="{{ route('kontak') }}" class="bg-white text-[#111110] hover:bg-[#f7f6f2] px-7 py-4 rounded-sm text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
                    Isi Form Kontak
                </a>
            </div>
        </div>
    </section>

    <!-- 7. Clean Structured Footer -->
    <footer class="bg-[#111110] text-[#b4b2a9] pt-14 pb-10">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/10">
                <div class="md:col-span-5">
                    <div class="bg-white px-3 py-1.5 inline-flex items-center mb-5 rounded-sm">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo Mas Das Balai Karya" class="h-8 w-auto object-contain">
                    </div>
                    <p class="text-sm leading-relaxed max-w-sm">
                        Bengkel spesialis pembuatan, modifikasi, dan perawatan mesin produksi mie untuk UMKM hingga industri di seluruh Indonesia.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="font-mono-spec text-[11px] uppercase tracking-widest text-white mb-4">Halaman</p>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#beranda" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('layanan') }}" class="hover:text-white transition-colors">Layanan</a></li>
                        <li><a href="{{ route('produk') }}" class="hover:text-white transition-colors">Katalog</a></li>
                        <li><a href="{{ route('tentang') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('kontak') }}" class="hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <p class="font-mono-spec text-[11px] uppercase tracking-widest text-white mb-4">Jam Operasional</p>
                    <ul class="space-y-2 text-sm font-mono-spec">
                        <li class="flex justify-between gap-4 border-b border-white/10 pb-2"><span class="text-white">Sen–Jum</span><span>08:00–17:00</span></li>
                        <li class="flex justify-between gap-4 border-b border-white/10 pb-2"><span class="text-white">Sabtu</span><span>08:00–14:00</span></li>
                        <li class="flex justify-between gap-4"><span class="text-[#ff834d]">Minggu</span><span>Tutup</span></li>
                    </ul>
                </div>

                <div class="md:col-span-2">
                    <p class="font-mono-spec text-[11px] uppercase tracking-widest text-white mb-4">Sosial</p>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="https://www.instagram.com/bengkel_masdasbalaikarya?igsh=MXNlcTJ1NHlvZWZpOA" target="_blank" rel="noopener noreferrer" class="hover:text-[#ff834d] transition-colors">Instagram &rarr;</a></li>
                        <li><a href="https://www.tiktok.com/@bengkel.mas.das?_r=1&_t=ZS-97Q0SDmSG19" target="_blank" rel="noopener noreferrer" class="hover:text-[#ff834d] transition-colors">TikTok &rarr;</a></li>
                        <li><a href="https://youtube.com/@masdasbalaikarya6466?si=Fan_B3LuR54TIXVE" target="_blank" rel="noopener noreferrer" class="hover:text-[#ff834d] transition-colors">YouTube &rarr;</a></li>
                        <li><a href="https://maps.app.goo.gl/ULxf7SndVmWbEfVG9" target="_blank" rel="noopener noreferrer" class="hover:text-[#ff834d] transition-colors">Google Maps &rarr;</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs font-mono-spec text-[#7a7972]">
                <p>&copy; 2026 BENGKEL MAS DAS BALAI KARYA</p>
                <p>BERKUALITAS &amp; BERKELAS</p>
            </div>
        </div>
    </footer>

    <!-- Sharp Industrial Product Quick-View Modal -->
    <div id="productModal" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-200" role="dialog" aria-modal="true" aria-labelledby="pmTitle">
        <div class="absolute inset-0 bg-[#111110]/70 backdrop-blur-sm" onclick="closeProductModal()"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div id="productModalCard" class="relative bg-white max-w-3xl w-full grid grid-cols-1 md:grid-cols-2 border border-[#111110] shadow-2xl scale-95 opacity-0 transition-all duration-200 overflow-hidden">
                <button type="button" onclick="closeProductModal()" aria-label="Tutup pratinjau" class="absolute top-3 right-3 z-10 w-9 h-9 bg-white border hairline hover:bg-[#111110] hover:text-white flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
                <div class="bg-[#f2f0ea] aspect-square md:aspect-auto flex items-center justify-center overflow-hidden min-h-[260px] border-b md:border-b-0 md:border-r hairline">
                    <img id="pmImg" src="" alt="" class="w-full h-full object-cover hidden">
                    <i id="pmEmpty" class="fa-solid fa-cube text-6xl text-[#c7c4bb] hidden"></i>
                </div>
                <div class="p-7 flex flex-col justify-between max-h-[85vh] overflow-y-auto">
                    <div>
                        <p class="font-mono-spec text-[11px] uppercase tracking-widest text-[#e24e10] mb-2">Spesifikasi Produk</p>
                        <h3 id="pmTitle" class="text-2xl font-extrabold text-[#111110] tracking-tight mb-2"></h3>
                        <p id="pmPrice" class="font-mono-spec text-lg font-semibold text-[#111110] pb-5 mb-5 border-b hairline tabular-nums"></p>
                        <p id="pmDesc" class="text-sm text-[#52524e] leading-relaxed whitespace-pre-line"></p>
                    </div>
                    <div class="flex flex-col gap-2.5 mt-7 pt-5 border-t hairline">
                        <a id="pmWaLink" href="#" target="_blank" rel="noopener noreferrer" class="btn-orange w-full py-3.5 text-sm font-bold flex items-center justify-center gap-2 rounded-sm">
                            <i class="fa-brands fa-whatsapp text-base"></i> Tanya / Pesan via WhatsApp
                        </a>
                        <a href="{{ route('produk') }}" class="w-full py-3 border hairline text-xs font-mono-spec uppercase tracking-wider text-center text-[#111110] hover:bg-[#f7f6f2] transition-colors">
                            Lihat Semua di Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileNav() {
            const nav = document.getElementById('mobileNav');
            const icon = document.getElementById('menuToggleIcon');
            const isHidden = nav.classList.contains('hidden');
            nav.classList.toggle('hidden');
            icon.className = isHidden ? 'fa-solid fa-xmark text-sm' : 'fa-solid fa-bars text-sm';
        }

        function closeMobileNav() {
            const nav = document.getElementById('mobileNav');
            const icon = document.getElementById('menuToggleIcon');
            nav.classList.add('hidden');
            icon.className = 'fa-solid fa-bars text-sm';
        }

        function toggleWorkshopVideo() {
            const video = document.getElementById('workshopVideo');
            const icon = document.getElementById('videoIcon');
            const label = document.getElementById('videoLabel');
            if (!video) return;
            if (video.paused) {
                video.play();
                icon.className = 'fa-solid fa-pause text-[10px]';
                label.textContent = 'JEDA';
            } else {
                video.pause();
                icon.className = 'fa-solid fa-play text-[10px]';
                label.textContent = 'PUTAR';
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
            const card = document.getElementById('productModalCard');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeProductModal() {
            const modal = document.getElementById('productModal');
            const card = document.getElementById('productModalCard');
            if (!modal || modal.classList.contains('hidden')) return;
            modal.classList.add('opacity-0');
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 200);
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeProductModal();
                closeMobileNav();
            }
        });

        // Subtle IntersectionObserver reveal
        (function () {
            const els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                els.forEach(el => el.classList.add('is-in'));
                return;
            }
            const obs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            els.forEach(el => obs.observe(el));
        })();
    </script>
</body>
</html>
