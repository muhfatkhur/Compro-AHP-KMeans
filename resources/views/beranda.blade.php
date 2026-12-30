<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#111110">
  <title>Bengkel Mas Das Balai Karya — Spesialis Mesin Mie</title>
  <meta name="description" content="Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik di seluruh Indonesia.">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:site_name" content="Bengkel Mas Das Balai Karya">
  <meta property="og:title" content="Bengkel Mas Das Balai Karya — Spesialis Mesin Mie">
  <meta property="og:description" content="Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik di seluruh Indonesia.">
  <meta property="og:url" content="{{ url()->current() }}">
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:image" content="{{ asset('images/mekanik.jpg') }}">
  @include('partials.seo-schema')
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Bengkel Mas Das Balai Karya — Spesialis Mesin Mie">
  <meta name="twitter:description" content="Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik di seluruh Indonesia.">
  <meta name="twitter:image" content="{{ asset('images/mekanik.jpg') }}">
  @include('partials.fonts')
  @include('partials.theme-init')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            paper: 'var(--t-paper)',
            surface: 'var(--t-surface)',
            line: 'var(--t-line)',
            gunmetal: 'var(--t-graphite)',
            ink: 'var(--t-ink)',
            muted: 'var(--t-muted)',
            noodle: 'var(--t-brand)',
            'noodle-dark': 'var(--t-brand-hover)',
            'noodle-ink': 'var(--t-brand-ink)',
            wa: '#25D366'
          },
          fontFamily: {
            display: ['var(--font-outfit)'],
            sans: ['var(--font-geist-sans)'],
            mono: ['var(--font-geist-mono)']
          }
        }
      }
    };
  </script>
  <style>
    :root {
      --ease-calm: cubic-bezier(0.22, 1, 0.36, 1);
    }

    html, body {
      overflow-x: hidden;
      background-color: var(--t-paper);
      color: var(--t-muted);
      font-family: var(--font-geist-sans);
      -webkit-font-smoothing: antialiased;
    }

    .tabular-nums {
      font-variant-numeric: tabular-nums;
    }

    #scroll-progress {
      position: fixed;
      top: 0;
      left: 0;
      height: 2px;
      width: 0%;
      background-color: #FE7F0C;
      z-index: 60;
      pointer-events: none;
    }

    #site-header {
      transition: box-shadow 0.25s ease, border-color 0.25s ease;
    }

    #site-header.is-scrolled {
      box-shadow: 0 1px 16px rgba(17, 17, 16, 0.08);
      border-color: #D6D3D1;
    }

    /* #9 Smooth Sliding Underline for Nav & Filter Tabs */
    .nav-rail,
    .filter-rail {
      position: relative;
    }

    #nav-underline,
    #filter-underline {
      position: absolute;
      left: 0;
      bottom: 0;
      height: 2px;
      width: 0;
      background-color: var(--t-ink);
      pointer-events: none;
      opacity: 0;
      transition: transform 0.34s var(--ease-calm), width 0.34s var(--ease-calm), opacity 0.2s ease;
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    #filter-underline {
      bottom: 0;
    }

    .nav-link {
      position: relative;
      padding-block: 6px;
      transition: color 0.18s ease;
    }

    .nav-link.is-active,
    .nav-link:hover {
      color: var(--t-ink);
    }

    .filter-tab {
      position: relative;
      padding-bottom: 10px;
      transition: color 0.18s ease;
    }

    .filter-tab.is-active,
    .filter-tab:hover {
      color: var(--t-ink);
    }

    /* #1 Directional Split Reveal + #6 Staggered Wave */
    .reveal,
    .reveal-left,
    .reveal-right,
    .reveal-up {
      opacity: 0;
      transition: opacity 0.65s var(--ease-calm), transform 0.72s var(--ease-calm);
      will-change: opacity, transform;
    }

    .reveal,
    .reveal-up {
      transform: translate3d(0, 22px, 0);
    }

    .reveal-left {
      transform: translate3d(-16px, 0, 0);
    }

    .reveal-right {
      transform: translate3d(16px, 0, 0);
    }

    @media (min-width: 768px) {
      .reveal-left { transform: translate3d(-28px, 0, 0); }
      .reveal-right { transform: translate3d(28px, 0, 0); }
    }

    .reveal.is-visible,
    .reveal-left.is-visible,
    .reveal-right.is-visible,
    .reveal-up.is-visible {
      opacity: 1;
      transform: translate3d(0, 0, 0);
    }

    /* #7 Line Draw Divider */
    .line-draw {
      position: relative;
    }

    .line-draw::before {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      top: 0;
      height: 1px;
      background-color: var(--line-draw-color, rgba(255, 255, 255, 0.16));
      transform: scaleX(0);
      transform-origin: left center;
      transition: transform 0.8s var(--ease-calm);
    }

    .line-draw.is-visible::before {
      transform: scaleX(1);
    }

    .line-draw-bottom {
      position: relative;
    }

    .line-draw-bottom::after {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 1px;
      background-color: #E2E0DC;
      transform: scaleX(0);
      transform-origin: left center;
      transition: transform 0.85s var(--ease-calm);
    }

    .line-draw-bottom.is-visible::after {
      transform: scaleX(1);
    }

    /* #8 Image Curtain Reveal (uses sliding shutter ::after so IntersectionObserver always sees full box) */
    .curtain {
      position: relative;
      overflow: hidden;
    }

    .curtain::after {
      content: '';
      position: absolute;
      inset: 0;
      background-color: var(--curtain-bg, #E2E0DC);
      transform: scaleX(1);
      transform-origin: right center;
      transition: transform 0.82s var(--ease-calm);
      pointer-events: none;
      z-index: 2;
    }

    .curtain > img,
    .curtain > video {
      transform: scale(1.06);
      transition: transform 0.95s var(--ease-calm);
    }

    .curtain.is-visible::after {
      transform: scaleX(0);
    }

    .curtain.is-visible > img,
    .curtain.is-visible > video {
      transform: scale(1);
    }

    .curtain.is-visible:hover > img.hover-zoom {
      transform: scale(1.03);
    }

    /* #3 Smooth Swap Filter Katalog + Clean Product Card Hover Lift */
    .product-item {
      transition: opacity 0.28s var(--ease-calm), transform 0.32s var(--ease-calm), border-color 0.24s ease, box-shadow 0.28s ease;
    }

    .product-item:hover {
      transform: translate3d(0, -4px, 0);
      border-color: #FE7F0C;
      box-shadow: 0 16px 32px -18px rgba(17, 17, 16, 0.22);
    }

    .product-item.is-exiting {
      opacity: 0 !important;
      transform: translate3d(0, 10px, 0) scale(0.985) !important;
      pointer-events: none;
    }

    .product-item.is-entering {
      animation: swapEnter 0.44s var(--ease-calm) both;
    }

    @keyframes swapEnter {
      from { opacity: 0; transform: translate3d(0, 14px, 0) scale(0.985); }
      to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
    }

    /* Smooth Expandable Service Accordion */
    .service-acc-body {
      display: grid;
      grid-template-rows: 0fr;
      transition: grid-template-rows 0.38s var(--ease-calm);
    }

    .service-acc-inner {
      overflow: hidden;
      opacity: 0;
      transform: translate3d(0, -4px, 0);
      transition: opacity 0.26s ease, transform 0.32s var(--ease-calm);
    }

    .service-acc[data-open="true"] .service-acc-body {
      grid-template-rows: 1fr;
    }

    .service-acc[data-open="true"] .service-acc-inner {
      opacity: 1;
      transform: translate3d(0, 0, 0);
      transition-delay: 0.06s;
    }

    .service-acc .service-plus {
      transition: transform 0.3s var(--ease-calm), border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
    }

    .service-acc[data-open="true"] .service-plus {
      transform: rotate(45deg);
      border-color: var(--t-ink);
      background-color: var(--t-ink);
      color: var(--t-surface);
    }

    /* 4-Step Connector Line Draw */
    .step-line {
      transform: scaleX(0);
      transform-origin: left center;
      transition: transform 0.95s var(--ease-calm);
    }

    .step-line.is-visible {
      transform: scaleX(1);
    }

    /* #12 Spring Modal & Staggered Mobile Drawer (floats over hero, zero push jump) */
    #mobile-menu {
      position: absolute;
      left: 0;
      right: 0;
      top: 100%;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
      pointer-events: none;
      overscroll-behavior: contain;
      box-shadow: 0 20px 36px -18px rgba(17, 17, 16, 0.25);
      transition: max-height 0.34s var(--ease-calm), opacity 0.22s ease;
    }

    #mobile-menu.is-open {
      max-height: 460px;
      opacity: 1;
      pointer-events: auto;
    }

    #mobile-menu .mobile-link {
      opacity: 0;
      transform: translate3d(-12px, 0, 0);
      transition: opacity 0.28s var(--ease-calm), transform 0.32s var(--ease-calm);
    }

    #mobile-menu.is-open .mobile-link {
      opacity: 1;
      transform: translate3d(0, 0, 0);
    }

    #detail-modal {
      opacity: 0;
      pointer-events: none;
      overscroll-behavior: contain;
      transition: opacity 0.22s ease;
    }

    #detail-modal.is-open {
      opacity: 1;
      pointer-events: auto;
    }

    #detail-modal-card {
      opacity: 0;
      overscroll-behavior: contain;
      transform: translate3d(0, 14px, 0) scale(0.975);
      transition: opacity 0.2s ease, transform 0.26s var(--ease-calm);
    }

    #detail-modal.is-open #detail-modal-card {
      opacity: 1;
      transform: translate3d(0, 0, 0) scale(1);
    }

    a:focus-visible,
    button:focus-visible {
      outline: 2px solid #C2410C;
      outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
      .reveal, .reveal-left, .reveal-right, .reveal-up, #mobile-menu .mobile-link {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
      .curtain::after {
        transform: scaleX(0) !important;
        transition: none !important;
      }
      .curtain > img, .curtain > video {
        transform: none !important;
        transition: none !important;
      }
      .line-draw::before, .line-draw-bottom::after, .step-line {
        transform: scaleX(1) !important;
        transition: none !important;
      }
      .service-acc-body, .service-acc-inner, .service-plus, .product-item, #detail-modal, #detail-modal-card {
        transition: none !important;
      }
      .product-item.is-entering {
        animation: none !important;
      }
      #nav-underline, #filter-underline {
        transition: none !important;
      }
      #hero-backdrop, #bengkel-photo {
        transform: none !important;
      }
    }
  </style>
</head>
<body class="selection:bg-noodle selection:text-ink">
  <div id="scroll-progress" aria-hidden="true"></div>

  <!-- HEADER TERANG (#FAFAF9 menyatu persis dengan background logo-hd.png) -->
  <header id="site-header" class="sticky top-0 z-50 bg-[#FAFAF9]/95 backdrop-blur-md border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 h-[68px] sm:h-[72px] flex items-center justify-between gap-4 sm:gap-6">
      <a href="#beranda" class="logo-frame inline-flex items-center shrink-0" aria-label="Bengkel Mas Das Balai Karya">
        <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Bengkel Mas Das Balai Karya" width="157" height="40" class="h-8 sm:h-10 w-auto object-contain">
      </a>

      <nav id="desktop-nav" aria-label="Navigasi utama" class="nav-rail hidden lg:flex items-center gap-8 text-[14px] font-medium text-muted">
        <span id="nav-underline" aria-hidden="true"></span>
        <a href="#beranda" class="nav-link is-active hover:text-ink">Beranda</a>
        <a href="#layanan" class="nav-link hover:text-ink">Layanan</a>
        <a href="#produk" class="nav-link hover:text-ink">Katalog</a>
        <a href="#bengkel" class="nav-link hover:text-ink">Tentang</a>
        <a href="{{ route('kontak') }}" class="nav-link hover:text-ink">Kontak</a>
      </nav>

      <div class="flex items-center gap-2.5 shrink-0">
        <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
           class="hidden sm:inline-flex items-center justify-center gap-2 h-11 px-5 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-semibold transition-colors">
          <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
          <span>WhatsApp</span>
        </a>
        <button id="menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu"
                class="lg:hidden w-11 h-11 rounded-md border border-line bg-white text-ink flex items-center justify-center hover:border-ink transition-colors">
          <i id="menu-icon" class="fa-solid fa-bars text-sm" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <div id="mobile-menu" class="lg:hidden bg-[#FAFAF9] border-t border-line">
      <div class="px-5 py-3 flex flex-col divide-y divide-line text-[15px] font-medium text-ink">
        <a href="#beranda" class="mobile-link py-3.5">Beranda</a>
        <a href="#layanan" class="mobile-link py-3.5">Layanan</a>
        <a href="#produk" class="mobile-link py-3.5">Katalog Produk</a>
        <a href="#bengkel" class="mobile-link py-3.5">Tentang Bengkel</a>
        <a href="{{ route('kontak') }}" class="mobile-link py-3.5">Kontak</a>
        <div class="pt-3 pb-1 border-none">
          <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
             class="h-12 w-full rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold flex items-center justify-center gap-2 transition-colors">
            <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
            <span>Chat WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <main>
    <!-- 1. HERO (Full-Bleed Real Workshop Photo/Video + Clean Dark Veil) -->
    <section id="beranda" class="relative bg-ink text-white overflow-hidden">
      <div class="absolute inset-0 overflow-hidden">
        <img id="hero-backdrop" src="{{ asset('images/mekanik.jpg') }}" alt="Teknisi Bengkel Mas Das Balai Karya" width="1500" height="1000" fetchpriority="high"
             class="w-full h-full object-cover object-center scale-[1.04]">
        <video autoplay loop muted playsinline poster="{{ asset('images/mekanik.jpg') }}" id="hero-video" aria-hidden="true"
               class="hidden md:block absolute inset-0 w-full h-full object-cover opacity-75">
          <source src="{{ asset('video/background-web.mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(17,17,16,0.93) 0%, rgba(17,17,16,0.82) 50%, rgba(17,17,16,0.42) 100%);"></div>
        <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(17,17,16,0.78) 0%, rgba(17,17,16,0) 48%);"></div>
      </div>

      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 pt-14 sm:pt-24 lg:pt-32 pb-12 sm:pb-20">
        <div class="max-w-2xl">
          <p class="text-xs sm:text-sm font-medium text-noodle mb-3 sm:mb-4">
            Bengkel Mas Das Balai Karya
          </p>
          <h1 class="text-[34px] sm:text-5xl lg:text-[62px] font-extrabold tracking-[-0.035em] leading-[1.08] text-white mb-4 sm:mb-6">
            Mesin Mie Kuat.<br>
            Siap Kerja Harian.
          </h1>
          <p class="text-[15px] sm:text-lg text-[#D6D3D1] leading-relaxed max-w-xl mb-7 sm:mb-9">
            Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik. Rangka tebal, suku cadang jelas, awet dipakai bertahun-tahun.
          </p>
          <div class="flex flex-col sm:flex-row gap-3">
            <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
               class="h-12 px-7 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-[15px] font-bold inline-flex items-center justify-center gap-2 transition-colors">
              <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
              <span>Tanya Harga</span>
            </a>
            <a href="#produk"
               class="h-12 px-7 rounded-md border border-white/40 hover:border-white hover:bg-white/10 text-white text-[15px] font-semibold inline-flex items-center justify-center transition-colors">
              Lihat Katalog
            </a>
          </div>
        </div>

        <div class="mt-10 sm:mt-16 lg:mt-20 pt-6 sm:pt-7 border-t border-white/15 flex flex-wrap items-end justify-between gap-6">
          <div class="w-full sm:w-auto grid grid-cols-2 sm:flex sm:flex-wrap gap-x-6 sm:gap-x-10 lg:gap-x-14 gap-y-5">
            <div class="reveal-up" data-delay="0">
              <p class="font-mono text-2xl sm:text-[28px] font-semibold text-white tabular-nums leading-none">2002</p>
              <p class="text-xs sm:text-sm text-[#D6D3D1] mt-1.5">Pengalaman mesin mie</p>
            </div>
            <div class="reveal-up" data-delay="75">
              <p class="font-mono text-2xl sm:text-[28px] font-semibold text-white tabular-nums leading-none">2020</p>
              <p class="text-xs sm:text-sm text-[#D6D3D1] mt-1.5">Balai Karya berdiri</p>
            </div>
            <div class="reveal-up" data-delay="150">
              <p class="font-mono text-2xl sm:text-[28px] font-semibold text-noodle tabular-nums leading-none">500+</p>
              <p class="text-xs sm:text-sm text-[#D6D3D1] mt-1.5">Unit dirakit &amp; diservis</p>
            </div>
            <div class="reveal-up" data-delay="225">
              <p class="font-mono text-2xl sm:text-[28px] font-semibold text-white leading-none">Nasional</p>
              <p class="text-xs sm:text-sm text-[#D6D3D1] mt-1.5">Pengiriman Indonesia</p>
            </div>
          </div>

          <button type="button" id="hero-video-btn" aria-label="Jeda video bengkel"
                  class="hidden md:inline-flex items-center gap-2 h-10 px-3.5 rounded-md border border-white/25 bg-[#111110]/50 hover:bg-[#111110]/80 text-white/90 text-xs font-medium transition-colors">
            <i id="hero-video-icon" class="fa-solid fa-pause text-[11px]" aria-hidden="true"></i>
            <span id="hero-video-label">Jeda video</span>
          </button>
        </div>
      </div>
    </section>

    <!-- 2. LAYANAN & PERAWATAN (Baris Editorial Bersih — Tanpa Kartu Kaku) -->
    <section id="layanan" class="bg-surface py-16 sm:py-28 border-b border-line overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="line-draw-bottom flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 pb-8 sm:pb-10 reveal-left">
          <div>
            <p class="text-sm font-semibold text-noodle-ink mb-1.5 sm:mb-2">Layanan</p>
            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] text-ink">
              Layanan &amp; Perawatan
            </h2>
          </div>
          <a href="{{ route('layanan') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink hover:text-noodle-ink transition-colors w-fit">
            <span>Lihat semua layanan</span>
            <i class="fa-solid fa-arrow-right text-[11px]" aria-hidden="true"></i>
          </a>
        </div>

        <div class="divide-y divide-line border-b border-line">
          @forelse($dataLayanan ?? [] as $index => $layanan)
            @php
              $servisWa = 'https://wa.me/6285642219597?text=' . rawurlencode('Halo Bengkel Mas Das, saya ingin tanya jadwal dan estimasi biaya untuk ' . $layanan->nama_layanan . '.');
            @endphp
            <article class="service-acc" data-open="{{ $index === 0 ? 'true' : 'false' }}">
              <button type="button" onclick="toggleService(this)" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                      class="w-full py-6 sm:py-8 grid grid-cols-12 gap-4 sm:gap-6 md:gap-8 items-center text-left group">
                <div class="col-span-3 sm:col-span-2 md:col-span-2">
                  <div class="curtain aspect-square w-full max-w-[116px] rounded-lg bg-paper border border-line" data-delay="{{ $index * 70 }}">
                    @if($layanan->gambar)
                      <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" width="500" height="500" class="hover-zoom w-full h-full object-cover">
                    @else
                      <div class="w-full h-full flex items-center justify-center text-[#A8A29E]">
                        <i class="fa-solid fa-wrench text-xl" aria-hidden="true"></i>
                      </div>
                    @endif
                  </div>
                </div>

                <div class="col-span-7 sm:col-span-8 md:col-span-8 reveal-left" data-delay="{{ $index * 70 + 40 }}">
                  <p class="font-mono text-xs text-muted tabular-nums mb-1">0{{ $index + 1 }}</p>
                  <h3 class="text-lg sm:text-2xl font-bold tracking-[-0.02em] text-ink group-hover:text-noodle-ink transition-colors">
                    {{ $layanan->nama_layanan }}
                  </h3>
                </div>

                <div class="col-span-2 flex justify-end">
                  <span class="service-plus w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-line text-ink flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                  </span>
                </div>
              </button>

              <div class="service-acc-body">
                <div class="service-acc-inner">
                  <div class="pb-7 sm:pb-8 sm:pl-[calc(16.666%+1.5rem)] md:pl-[calc(16.666%+2rem)] flex flex-col md:flex-row md:items-end justify-between gap-5">
                    <p class="text-sm sm:text-base text-muted leading-relaxed max-w-2xl">
                      {{ $layanan->deskripsi }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-2.5 shrink-0">
                      <a href="{{ $servisWa }}" target="_blank" rel="noopener noreferrer"
                         class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold transition-colors whitespace-nowrap">
                        <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                        <span>Tanya via WA</span>
                      </a>
                      <a href="{{ route('kontak') }}"
                         class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink transition-colors whitespace-nowrap">
                        <span>Jadwalkan servis</span>
                        <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </article>
          @empty
            <div class="py-12 text-muted text-base">
              Daftar layanan sedang diperbarui.
            </div>
          @endforelse
        </div>
      </div>
    </section>

    <!-- 3. KATALOG PRODUK (Galeri Bersih — Tanpa Box Bertumpuk & Tanpa Sticker) -->
    <section id="produk" class="bg-paper py-16 sm:py-28 overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 mb-7 sm:mb-10 reveal">
          <div>
            <p class="text-sm font-semibold text-noodle-ink mb-1.5 sm:mb-2">Katalog</p>
            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] text-ink">
              Produk Unggulan
            </h2>
          </div>
          <a href="{{ route('produk') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink hover:text-noodle-ink transition-colors w-fit">
            <span>Buka semua katalog</span>
            <i class="fa-solid fa-arrow-right text-[11px]" aria-hidden="true"></i>
          </a>
        </div>

        @if(($dataKategori ?? collect())->isNotEmpty())
          <div id="filter-rail" class="filter-rail no-scrollbar flex flex-nowrap gap-6 sm:gap-8 border-b border-line mb-8 sm:mb-10 overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0" role="tablist" aria-label="Filter kategori produk">
            <span id="filter-underline" aria-hidden="true"></span>
            <button type="button" data-category="all" class="filter-tab is-active shrink-0 text-sm font-semibold text-ink whitespace-nowrap">
              Semua ({{ ($dataProduk ?? collect())->count() }})
            </button>
            @foreach($dataKategori as $kat)
              <button type="button" data-category="{{ strtolower($kat->nama_kategori) }}" class="filter-tab shrink-0 text-sm font-medium text-muted hover:text-ink whitespace-nowrap capitalize">
                {{ $kat->nama_kategori }}
              </button>
            @endforeach
          </div>
        @endif

        <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @forelse($dataProduk ?? [] as $produk)
            @php
              $namaKategori = $produk->kategori->nama_kategori ?? 'Mesin Mie';
              $hargaFmt = number_format($produk->harga, 0, ',', '.');
              $imgUrl = $produk->gambar ? asset('storage/' . $produk->gambar) : '';
              $waUrl = 'https://wa.me/6285642219597?text=' . rawurlencode('Halo Bengkel Mas Das, saya ingin tanya detail produk ' . $produk->nama_produk . ' (Rp ' . $hargaFmt . ').');
              $cardSpecs = collect([
                ['label' => 'Kapasitas', 'value' => $produk->kapasitas],
                ['label' => 'Daya', 'value' => $produk->daya],
                ['label' => 'Ukuran Roll', 'value' => $produk->ukuran_roll],
                ['label' => 'Material', 'value' => $produk->material],
              ])->filter(fn ($s) => filled($s['value']))->take(3)->values();
              $modalSpecs = collect([
                ['label' => 'Kategori', 'value' => ucfirst($namaKategori)],
                ['label' => 'Kapasitas', 'value' => $produk->kapasitas],
                ['label' => 'Daya / Penggerak', 'value' => $produk->daya],
                ['label' => 'Ukuran Roll / Pisau', 'value' => $produk->ukuran_roll],
                ['label' => 'Material', 'value' => $produk->material],
                ['label' => 'Dimensi', 'value' => $produk->dimensi],
              ])->filter(fn ($s) => filled($s['value']))->values();
            @endphp
            <article class="product-item group flex flex-col bg-surface border border-line rounded-xl overflow-hidden reveal-up"
                     data-category="{{ strtolower($namaKategori) }}"
                     data-delay="{{ $loop->index * 70 }}">
              <button type="button"
                      class="detail-btn block w-full aspect-square overflow-hidden bg-paper border-b border-line text-left"
                      data-nama="{{ $produk->nama_produk }}"
                      data-kategori="{{ $namaKategori }}"
                      data-harga="{{ $hargaFmt }}"
                      data-deskripsi="{{ $produk->deskripsi }}"
                      data-gambar="{{ $imgUrl }}"
                      data-wa="{{ $waUrl }}"
                      data-specs='@json($modalSpecs)'
                      aria-label="Lihat detail {{ $produk->nama_produk }}">
                @if($imgUrl)
                  <img src="{{ $imgUrl }}" alt="{{ $produk->nama_produk }}" width="1000" height="1000" loading="lazy"
                       class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                @else
                  <div class="w-full h-full flex items-center justify-center text-[#A8A29E]">
                    <i class="fa-solid fa-cube text-4xl" aria-hidden="true"></i>
                  </div>
                @endif
              </button>

              <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-5">
                <div>
                  <p class="text-xs font-medium text-muted capitalize mb-1">{{ $namaKategori }}</p>
                  <h3 class="text-lg font-bold tracking-[-0.015em] text-ink leading-snug mb-1.5">
                    {{ $produk->nama_produk }}
                  </h3>
                  <p class="font-mono text-base font-semibold text-noodle-ink tabular-nums mb-4">
                    Rp {{ $hargaFmt }}
                  </p>

                  @if($cardSpecs->isNotEmpty())
                    <dl class="divide-y divide-line border-y border-line text-sm">
                      @foreach($cardSpecs as $spec)
                        <div class="py-2 flex items-baseline justify-between gap-3">
                          <dt class="text-muted shrink-0">{{ $spec['label'] }}</dt>
                          <dd class="font-mono text-[13px] font-medium text-ink text-right tabular-nums">{{ $spec['value'] }}</dd>
                        </div>
                      @endforeach
                    </dl>
                  @else
                    <p class="text-sm text-muted line-clamp-2 leading-relaxed">
                      {{ $produk->deskripsi }}
                    </p>
                  @endif
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                  <button type="button"
                          class="detail-btn h-11 px-3 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink transition-colors"
                          data-nama="{{ $produk->nama_produk }}"
                          data-kategori="{{ $namaKategori }}"
                          data-harga="{{ $hargaFmt }}"
                          data-deskripsi="{{ $produk->deskripsi }}"
                          data-gambar="{{ $imgUrl }}"
                          data-wa="{{ $waUrl }}"
                          data-specs='@json($modalSpecs)'>
                    Detail
                  </button>
                  <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                     class="h-11 px-3 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                    <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                    <span>Pesan WA</span>
                  </a>
                </div>
              </div>
            </article>
          @empty
            <div class="col-span-full py-12 text-muted text-base">
              Belum ada produk ditampilkan.
            </div>
          @endforelse
        </div>

        <div id="catalog-empty" class="hidden py-12 text-center">
          <p class="text-base text-ink font-medium mb-3">Belum ada produk di kategori ini.</p>
          <button type="button" id="reset-filter" class="h-10 px-4 rounded-md border border-line bg-white text-sm font-semibold text-ink hover:border-ink transition-colors">
            Tampilkan semua
          </button>
        </div>
      </div>
    </section>

    <!-- 4. TENTANG BENGKEL (Gunmetal Band Tenang, Foto Asli Proporsional, 4 Kolom Ledger) -->
    <section id="bengkel" class="bg-gunmetal text-[#F9FAFB] py-16 sm:py-28 overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-12 items-start mb-12 sm:mb-16">
          <div class="lg:col-span-5 reveal-left">
            <p class="text-sm font-semibold text-noodle mb-2 sm:mb-3">Tentang Bengkel</p>
            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] leading-[1.14] text-white mb-4 sm:mb-5">
              Dibuat oleh orang bengkel, untuk kerja harian yang berat.
            </h2>
            <p class="text-[15px] sm:text-base text-[#D6D3D1] leading-relaxed mb-6 sm:mb-8">
              Kami mengevaluasi kualitas rangka, ketebalan plat, dan komponen penggerak berdasarkan keluhan nyata pelanggan di lapangan — bukan sekadar mengejar tampilan.
            </p>
            <div class="border-l-2 border-noodle pl-4">
              <p class="text-xs font-medium text-noodle mb-1">Standar Bengkel</p>
              <p class="text-[15px] sm:text-base font-medium text-white">Minim kerusakan, awet dipakai kerja keras tiap hari.</p>
            </div>
          </div>

          <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-12 gap-4 reveal-right" data-delay="90">
            <div class="curtain sm:col-span-8 rounded-lg bg-ink aspect-[3/2] sm:aspect-auto" style="--curtain-bg:#111110" data-delay="120">
              <img id="bengkel-photo" src="{{ asset('images/mekanik.jpg') }}" alt="Mekanik Bengkel Mas Das sedang merakit mesin mie" width="1500" height="1000" loading="lazy"
                   class="w-full h-full object-cover will-change-transform">
            </div>
            <div class="curtain sm:col-span-4 rounded-lg bg-ink aspect-[16/10] sm:aspect-auto sm:min-h-[220px] relative" style="--curtain-bg:#111110" data-delay="220">
              <video id="bengkel-video" autoplay loop muted playsinline poster="{{ asset('images/mekanik.jpg') }}" aria-label="Cuplikan area kerja Bengkel Mas Das"
                     class="w-full h-full object-cover">
                <source src="{{ asset('video/area.mp4') }}" type="video/mp4">
              </video>
              <button type="button" id="bengkel-video-btn" aria-label="Jeda video area bengkel"
                      class="absolute bottom-2.5 right-2.5 z-10 w-8 h-8 rounded-md border border-white/25 bg-[#111110]/65 hover:bg-[#111110]/90 text-white flex items-center justify-center transition-colors">
                <i id="bengkel-video-icon" class="fa-solid fa-pause text-[10px]" aria-hidden="true"></i>
              </button>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-7 sm:gap-8">
          <div class="line-draw pt-5 reveal-up" data-delay="0">
            <p class="font-mono text-xs text-noodle mb-2">01</p>
            <h3 class="text-base font-bold text-white mb-2">Bahan Tebal &amp; Rangka Kokoh</h3>
            <p class="text-sm text-[#D6D3D1] leading-relaxed">Lebih stabil saat produksi tinggi dan tidak cepat aus atau goyang.</p>
          </div>
          <div class="line-draw pt-5 reveal-up" data-delay="75">
            <p class="font-mono text-xs text-noodle mb-2">02</p>
            <h3 class="text-base font-bold text-white mb-2">Suku Cadang Terjamin</h3>
            <p class="text-sm text-[#D6D3D1] leading-relaxed">Perbaikan cepat ketika butuh ganti part tanpa menghentikan usaha terlalu lama.</p>
          </div>
          <div class="line-draw pt-5 reveal-up" data-delay="150">
            <p class="font-mono text-xs text-noodle mb-2">03</p>
            <h3 class="text-base font-bold text-white mb-2">Harga Jujur &amp; Terbuka</h3>
            <p class="text-sm text-[#D6D3D1] leading-relaxed">Estimasi biaya dijelaskan dulu sebelum mesin dibongkar atau dirakit.</p>
          </div>
          <div class="line-draw pt-5 reveal-up" data-delay="225">
            <p class="font-mono text-xs text-noodle mb-2">04</p>
            <h3 class="text-base font-bold text-white mb-2">Pengiriman Seluruh Indonesia</h3>
            <p class="text-sm text-[#D6D3D1] leading-relaxed">Dikemas rapi dan aman untuk pengiriman luar kota maupun luar pulau.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. CARA PESAN & SERVIS (4 Langkah Ringkas + Garis Penghubung Animasi) -->
    <section id="cara-pesan" class="bg-paper py-16 sm:py-24 border-b border-line overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="max-w-xl mb-10 sm:mb-14 reveal-left">
          <p class="text-sm font-semibold text-noodle-ink mb-1.5 sm:mb-2">Alur Order</p>
          <h2 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] text-ink">
            Cara Pesan &amp; Servis
          </h2>
        </div>

        <div class="relative">
          <div class="step-line hidden lg:block absolute top-5 left-5 right-5 h-px bg-[#D6D3D1]" aria-hidden="true"></div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 relative z-10">
            <div class="reveal-up" data-delay="0">
              <div class="w-10 h-10 rounded-full bg-surface border border-ink text-ink font-mono text-xs font-semibold flex items-center justify-center mb-4">01</div>
              <h3 class="text-base font-bold text-ink mb-1.5">Konsultasi</h3>
              <p class="text-sm text-muted leading-relaxed">Sampaikan jenis mesin yang dicari atau keluhan mesin lama lewat WhatsApp atau form kontak.</p>
            </div>
            <div class="reveal-up" data-delay="80">
              <div class="w-10 h-10 rounded-full bg-surface border border-ink text-ink font-mono text-xs font-semibold flex items-center justify-center mb-4">02</div>
              <h3 class="text-base font-bold text-ink mb-1.5">Estimasi Terbuka</h3>
              <p class="text-sm text-muted leading-relaxed">Estimasi biaya dijelaskan dulu sebelum mesin dibongkar atau mulai dirakit.</p>
            </div>
            <div class="reveal-up" data-delay="160">
              <div class="w-10 h-10 rounded-full bg-surface border border-ink text-ink font-mono text-xs font-semibold flex items-center justify-center mb-4">03</div>
              <h3 class="text-base font-bold text-ink mb-1.5">Perakitan / Servis</h3>
              <p class="text-sm text-muted leading-relaxed">Unit dikerjakan dan disetel langsung oleh teknisi bengkel sampai siap dipakai kerja harian.</p>
            </div>
            <div class="reveal-up" data-delay="240">
              <div class="w-10 h-10 rounded-full bg-noodle border border-noodle text-ink font-mono text-xs font-semibold flex items-center justify-center mb-4">04</div>
              <h3 class="text-base font-bold text-ink mb-1.5">Kirim Nasional</h3>
              <p class="text-sm text-muted leading-relaxed">Dikemas rapi dan aman untuk pengiriman luar kota maupun luar pulau seluruh Indonesia.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. FAQ SINGKAT (Pertanyaan Umum Pembeli) -->
    <section id="faq" class="bg-surface py-16 sm:py-24 border-b border-line overflow-x-clip">
      <div class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="mb-8 sm:mb-10 reveal-left">
          <p class="text-sm font-semibold text-noodle-ink mb-1.5 sm:mb-2">Tanya Jawab</p>
          <h2 class="text-2xl sm:text-4xl font-extrabold tracking-[-0.03em] text-ink">
            Pertanyaan Umum
          </h2>
        </div>

        <div class="divide-y divide-line border-y border-line">
          @php
            $faqs = [
              ['q' => 'Apakah bisa kirim mesin ke luar kota atau luar pulau?', 'a' => 'Bisa. Setiap pesanan dikemas rapi dan aman untuk pengiriman ke seluruh Indonesia. Hubungi kami lewat WhatsApp untuk estimasi ongkir ke kota tujuan Anda.'],
              ['q' => 'Bagaimana alur servis jika mesin lama bermasalah?', 'a' => 'Kirim foto atau cerita singkat kendala mesin melalui WhatsApp atau form kontak. Kami akan menjelaskan estimasi biaya terlebih dahulu sebelum mesin dibongkar atau dikerjakan.'],
              ['q' => 'Apakah suku cadang tersedia jika nanti ada part yang aus?', 'a' => 'Kami menyediakan dukungan suku cadang dan perawatan mulai dari servis ringan, sedang (dinamo dan pengecatan ulang), hingga servis besar (as press, gigi mesin, dan rangka).'],
              ['q' => 'Apakah harus daftar akun untuk memesan atau berkonsultasi?', 'a' => 'Tidak perlu. Anda bisa langsung chat WhatsApp atau mengisi form kontak tanpa login untuk menanyakan harga, spesifikasi, maupun jadwal servis.'],
            ];
          @endphp
          @foreach($faqs as $i => $faq)
            <div class="service-acc" data-open="{{ $i === 0 ? 'true' : 'false' }}">
              <button type="button" onclick="toggleFaq(this)" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                      class="w-full py-5 flex items-center justify-between gap-4 text-left group">
                <h3 class="text-base sm:text-lg font-bold text-ink group-hover:text-noodle-ink transition-colors">
                  {{ $faq['q'] }}
                </h3>
                <span class="service-plus w-9 h-9 rounded-full border border-line text-ink flex items-center justify-center shrink-0">
                  <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                </span>
              </button>
              <div class="service-acc-body">
                <div class="service-acc-inner">
                  <p class="pb-5 pr-10 text-sm sm:text-base text-muted leading-relaxed">
                    {{ $faq['a'] }}
                  </p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- 7. CTA PENUTUP (Flat Solid Golden Noodle — Tanpa Stripes Norak) -->
    <section class="bg-noodle text-ink">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 py-12 sm:py-16 flex flex-col lg:flex-row lg:items-center justify-between gap-6 sm:gap-7">
        <div class="max-w-xl">
          <h2 class="text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-ink mb-2">
            Butuh mesin baru atau servis cepat?
          </h2>
          <p class="text-base text-ink/85 font-medium">
            Konsultasi spesifikasi dan estimasi biaya langsung via WhatsApp atau form kontak — tanpa perlu daftar akun.
          </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 shrink-0">
          <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
             class="h-12 px-6 rounded-md bg-gunmetal hover:bg-ink text-white text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
            <i class="fa-brands fa-whatsapp text-base text-noodle" aria-hidden="true"></i>
            <span>Hubungi WhatsApp</span>
          </a>
          <a href="{{ route('kontak') }}"
             class="h-12 px-6 rounded-md border border-ink text-ink hover:bg-ink hover:text-white text-sm font-bold inline-flex items-center justify-center transition-colors">
            Isi Form Kontak
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- 6. FOOTER -->
  <footer class="bg-ink text-[#D6D3D1] pt-12 sm:pt-14 pb-20 sm:pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
      <div class="grid grid-cols-2 lg:grid-cols-12 gap-x-6 gap-y-9 sm:gap-10 pb-10 border-b border-white/10">
        <div class="col-span-2 lg:col-span-5">
          <div class="keep-light bg-[#FAFAF9] px-3 py-2 rounded-md inline-flex items-center mb-4">
            <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Mas Das Balai Karya" width="157" height="40" class="h-9 sm:h-10 w-auto object-contain">
          </div>
          <p class="text-sm text-[#A8A29E] leading-relaxed max-w-sm">
            Bengkel spesialis pembuatan, modifikasi, dan perawatan mesin produksi mie untuk UMKM hingga industri di seluruh Indonesia.
          </p>
        </div>

        <div class="col-span-1 lg:col-span-2">
          <h3 class="text-sm font-semibold text-white mb-3.5">Halaman</h3>
          <ul class="space-y-2.5 text-sm text-[#A8A29E]">
            <li><a href="#beranda" class="hover:text-white transition-colors">Beranda</a></li>
            <li><a href="{{ route('layanan') }}" class="hover:text-white transition-colors">Layanan</a></li>
            <li><a href="{{ route('produk') }}" class="hover:text-white transition-colors">Katalog</a></li>
            <li><a href="{{ route('tentang') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
            <li><a href="{{ route('kontak') }}" class="hover:text-white transition-colors">Kontak</a></li>
          </ul>
        </div>

        <div class="col-span-1 lg:col-span-2 lg:order-last">
          <h3 class="text-sm font-semibold text-white mb-3.5">Sosial</h3>
          <ul class="space-y-2.5 text-sm text-[#A8A29E]">
            <li><a href="https://www.instagram.com/bengkel_masdasbalaikarya?igsh=MXNlcTJ1NHlvZWZpOA" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Instagram</a></li>
            <li><a href="https://www.tiktok.com/@bengkel.mas.das?_r=1&_t=ZS-97Q0SDmSG19" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">TikTok</a></li>
            <li><a href="https://youtube.com/@masdasbalaikarya6466?si=Fan_B3LuR54TIXVE" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">YouTube</a></li>
            <li><a href="https://maps.app.goo.gl/ULxf7SndVmWbEfVG9" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Google Maps</a></li>
          </ul>
        </div>

        <div class="col-span-2 lg:col-span-3">
          <h3 class="text-sm font-semibold text-white mb-3.5">Jam Operasional</h3>
          <ul class="space-y-2 text-sm font-mono tabular-nums text-[#A8A29E]">
            <li class="flex justify-between gap-4 border-b border-white/10 pb-2"><span class="text-white">Sen–Jum</span><span>08:00–17:00</span></li>
            <li class="flex justify-between gap-4 border-b border-white/10 pb-2"><span class="text-white">Sabtu</span><span>08:00–14:00</span></li>
            <li class="flex justify-between gap-4"><span class="text-noodle">Minggu</span><span>Tutup</span></li>
          </ul>
        </div>
      </div>

      <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-[#A8A29E]">
        <p>&copy; 2026 Bengkel Mas Das Balai Karya</p>
        <p class="font-mono tabular-nums">+62 856-4221-9597</p>
      </div>
    </div>
  </footer>

  <!-- FLOATING WHATSAPP (Bersih, tanpa ring neon berkedip) -->
  <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp Bengkel Mas Das"
     class="fixed bottom-4 right-4 sm:bottom-5 sm:right-5 z-40 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-wa hover:bg-[#1EBE5D] text-white shadow-lg shadow-black/20 flex items-center justify-center transition-colors">
    <i class="fa-brands fa-whatsapp text-2xl sm:text-3xl" aria-hidden="true"></i>
  </a>

  <!-- MODAL DETAIL PRODUK -->
  <div id="detail-modal" data-lenis-prevent class="fixed inset-0 z-50 bg-ink/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-hidden="true">
    <div id="detail-modal-card" class="relative bg-surface w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-lg border border-line shadow-2xl grid grid-cols-1 md:grid-cols-2">
      <button id="modal-close" type="button" aria-label="Tutup detail produk"
              class="absolute top-3 right-3 z-10 w-10 h-10 rounded-md bg-white border border-line text-ink hover:border-ink flex items-center justify-center transition-colors">
        <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
      </button>

      <div class="bg-paper aspect-[4/3] max-h-[260px] md:max-h-none md:aspect-square flex items-center justify-center p-3 sm:p-4 border-b md:border-b-0 md:border-r border-line">
        <img id="modal-img" src="" alt="" width="800" height="800" class="max-w-full max-h-full object-contain hidden">
        <i id="modal-empty" class="fa-solid fa-cube text-5xl text-[#A8A29E] hidden" aria-hidden="true"></i>
      </div>

      <div class="p-5 sm:p-8 flex flex-col justify-between">
        <div>
          <p id="modal-cat" class="text-xs font-medium text-muted capitalize mb-1.5"></p>
          <h3 id="modal-title" class="text-2xl font-extrabold tracking-[-0.02em] text-ink mb-2 pr-8"></h3>
          <p id="modal-price" class="font-mono text-lg font-semibold text-noodle-ink tabular-nums pb-4 mb-4 border-b border-line"></p>
          <div id="modal-specs-wrap" class="hidden mb-4 border border-line rounded-lg overflow-hidden">
            <table class="w-full text-sm">
              <tbody id="modal-specs" class="divide-y divide-line"></tbody>
            </table>
          </div>
          <p id="modal-desc" class="text-sm sm:text-base text-muted leading-relaxed whitespace-pre-line"></p>
        </div>

        <div class="mt-6 pt-5 border-t border-line flex flex-col gap-2.5">
          <a id="modal-wa" href="#" target="_blank" rel="noopener noreferrer"
             class="h-12 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
            <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
            <span>Tanya / Pesan via WhatsApp</span>
          </a>
          <button id="modal-dismiss" type="button"
                  class="h-11 rounded-md border border-line text-sm font-semibold text-ink hover:border-ink transition-colors">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
  <script>
    (function () {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const header = document.getElementById('site-header');
      const progress = document.getElementById('scroll-progress');
      const heroBackdrop = document.getElementById('hero-backdrop');
      const bengkelPhoto = document.getElementById('bengkel-photo');
      const heroVideo = document.getElementById('hero-video');
      const heroVideoBtn = document.getElementById('hero-video-btn');
      const heroVideoIcon = document.getElementById('hero-video-icon');
      const heroVideoLabel = document.getElementById('hero-video-label');

      const navRail = document.getElementById('desktop-nav');
      const navUnderline = document.getElementById('nav-underline');
      const filterRail = document.getElementById('filter-rail');
      const filterUnderline = document.getElementById('filter-underline');

      const menuBtn = document.getElementById('menu-btn');
      const menuIcon = document.getElementById('menu-icon');
      const mobileMenu = document.getElementById('mobile-menu');
      const mobileLinks = document.querySelectorAll('#mobile-menu .mobile-link');

      const tabs = document.querySelectorAll('.filter-tab');
      const items = document.querySelectorAll('.product-item');
      const emptyState = document.getElementById('catalog-empty');
      const resetBtn = document.getElementById('reset-filter');

      const modal = document.getElementById('detail-modal');
      const modalClose = document.getElementById('modal-close');
      const modalDismiss = document.getElementById('modal-dismiss');

      // #9 Sliding Underline Helper
      function moveUnderline(rail, line, target) {
        if (!rail || !line || !target) return;
        const rRect = rail.getBoundingClientRect();
        const tRect = target.getBoundingClientRect();
        if (rRect.width === 0) return;
        line.style.width = `${tRect.width}px`;
        line.style.transform = `translate3d(${tRect.left - rRect.left + rail.scrollLeft}px, 0, 0)`;
        line.style.opacity = '1';
      }

      const navLinks = document.querySelectorAll('nav a.nav-link');
      const navScrollLinks = document.querySelectorAll('nav a.nav-link[href^="#"]');
      const syncNavLine = () => {
        const active = document.querySelector('nav a.nav-link.is-active') || navScrollLinks[0];
        moveUnderline(navRail, navUnderline, active);
      };
      const syncFilterLine = () => {
        const active = document.querySelector('.filter-tab.is-active') || tabs[0];
        moveUnderline(filterRail, filterUnderline, active);
      };

      navLinks.forEach((link) => {
        link.addEventListener('mouseenter', () => moveUnderline(navRail, navUnderline, link));
        link.addEventListener('focus', () => moveUnderline(navRail, navUnderline, link));
      });
      if (navRail) navRail.addEventListener('mouseleave', syncNavLine);

      window.addEventListener('resize', () => {
        syncNavLine();
        syncFilterLine();
      }, { passive: true });
      window.addEventListener('load', () => {
        syncNavLine();
        syncFilterLine();
      });
      requestAnimationFrame(() => {
        syncNavLine();
        syncFilterLine();
      });

      // #10 Smooth scrolling (Lenis)
      let lenis = null;
      if (!reducedMotion && typeof Lenis !== 'undefined') {
        lenis = new Lenis({
          duration: 1.05,
          easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
          smoothWheel: true
        });
        const raf = (time) => {
          lenis.raf(time);
          requestAnimationFrame(raf);
        };
        requestAnimationFrame(raf);
      }

      document.querySelectorAll('a[href^="#"]').forEach((a) => {
        a.addEventListener('click', (e) => {
          const id = a.getAttribute('href');
          if (!id || id === '#') return;
          const el = document.querySelector(id);
          if (!el) return;
          e.preventDefault();
          if (lenis) {
            lenis.scrollTo(el, { offset: id === '#beranda' ? 0 : -72 });
          } else {
            const top = el.getBoundingClientRect().top + window.scrollY - (id === '#beranda' ? 0 : 72);
            window.scrollTo({ top, behavior: reducedMotion ? 'auto' : 'smooth' });
          }
        });
      });

      // Scroll progress, subtle header elevation & gentle parallax (#10)
      let ticking = false;
      function onScroll() {
        const y = lenis ? lenis.scroll : window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        progress.style.width = `${max > 0 ? Math.min(100, (y / max) * 100) : 0}%`;
        header.classList.toggle('is-scrolled', y > 16);

        if (!reducedMotion) {
          if (heroBackdrop && y < 920) {
            heroBackdrop.style.transform = `scale(1.06) translate3d(0, ${y * 0.08}px, 0)`;
          }
          if (bengkelPhoto && bengkelPhoto.parentElement.classList.contains('is-visible')) {
            const rect = bengkelPhoto.parentElement.getBoundingClientRect();
            const vh = window.innerHeight;
            if (rect.top < vh && rect.bottom > 0) {
              const norm = (rect.top + rect.height / 2 - vh / 2) / vh;
              bengkelPhoto.style.transform = `scale(1.05) translate3d(0, ${norm * -18}px, 0)`;
            }
          }
        }
        ticking = false;
      }
      if (lenis) lenis.on('scroll', () => { if (!ticking) { requestAnimationFrame(onScroll); ticking = true; } });
      window.addEventListener('scroll', () => { if (!ticking) { requestAnimationFrame(onScroll); ticking = true; } }, { passive: true });
      onScroll();

      // ScrollSpy nav highlight + sliding underline (#9)
      const sections = document.querySelectorAll('section[id]');
      if ('IntersectionObserver' in window) {
        const spy = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navScrollLinks.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === '#' + entry.target.id));
            syncNavLine();
          });
        }, { rootMargin: '-25% 0px -65% 0px' });
        sections.forEach((s) => spy.observe(s));
      }

      // #1, #6, #7, #8 Unified IntersectionObserver (reveals, curtains, line draws, step connector)
      const animatedEls = document.querySelectorAll('.reveal, .reveal-up, .reveal-left, .reveal-right, .curtain, .line-draw, .line-draw-bottom, .step-line');
      function revealEl(el) {
        if (el.classList.contains('is-visible')) return;
        const d = parseInt(el.dataset.delay || '0', 10);
        setTimeout(() => el.classList.add('is-visible'), d);
      }
      if (!reducedMotion && 'IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries, o) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            revealEl(entry.target);
            o.unobserve(entry.target);
          });
        }, { threshold: 0.01, rootMargin: '0px 0px -20px 0px' });
        animatedEls.forEach((el) => obs.observe(el));

        // Safety check for elements already inside or above the viewport
        window.addEventListener('load', () => {
          animatedEls.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom >= 0) {
              revealEl(el);
              obs.unobserve(el);
            }
          });
        });
      } else {
        animatedEls.forEach((el) => el.classList.add('is-visible'));
      }

      // #3 Smooth Swap Filter Katalog (Exit -> Enter Crossfade)
      let filterTimer = null;
      let activeCat = 'all';
      function filter(cat) {
        if (cat === activeCat) return;
        activeCat = cat;

        tabs.forEach((t) => t.classList.toggle('is-active', t.dataset.category === cat));
        syncFilterLine();

        clearTimeout(filterTimer);
        if (reducedMotion) {
          let count = 0;
          items.forEach((item) => {
            const ok = cat === 'all' || item.dataset.category === cat;
            item.classList.toggle('hidden', !ok);
            if (ok) { item.classList.add('is-visible'); count++; }
          });
          if (emptyState) emptyState.classList.toggle('hidden', count > 0 || items.length === 0);
          return;
        }

        items.forEach((item) => {
          if (!item.classList.contains('hidden')) {
            item.classList.remove('is-entering');
            item.classList.add('is-exiting');
          }
        });

        filterTimer = setTimeout(() => {
          let count = 0;
          items.forEach((item) => {
            const ok = cat === 'all' || item.dataset.category === cat;
            item.classList.remove('is-exiting', 'is-entering');
            item.classList.toggle('hidden', !ok);
            if (ok) {
              item.classList.add('is-visible');
              item.style.animationDelay = `${count * 55}ms`;
              requestAnimationFrame(() => item.classList.add('is-entering'));
              count++;
            }
          });
          if (emptyState) emptyState.classList.toggle('hidden', count > 0 || items.length === 0);
        }, 210);
      }
      tabs.forEach((t) => t.addEventListener('click', () => filter(t.dataset.category)));
      if (resetBtn) resetBtn.addEventListener('click', () => filter('all'));

      // Hero & Bengkel video controls (pause automatically under prefers-reduced-motion)
      const bengkelVideo = document.getElementById('bengkel-video');
      const bengkelVideoBtn = document.getElementById('bengkel-video-btn');
      const bengkelVideoIcon = document.getElementById('bengkel-video-icon');

      if (reducedMotion) {
        if (heroVideo) {
          heroVideo.pause();
          heroVideo.removeAttribute('autoplay');
          if (heroVideoIcon) heroVideoIcon.className = 'fa-solid fa-play text-[11px]';
          if (heroVideoLabel) heroVideoLabel.textContent = 'Putar video';
          if (heroVideoBtn) heroVideoBtn.setAttribute('aria-label', 'Putar video bengkel');
        }
        if (bengkelVideo) {
          bengkelVideo.pause();
          bengkelVideo.removeAttribute('autoplay');
          if (bengkelVideoIcon) bengkelVideoIcon.className = 'fa-solid fa-play text-[10px]';
          if (bengkelVideoBtn) bengkelVideoBtn.setAttribute('aria-label', 'Putar video area bengkel');
        }
      }

      if (heroVideoBtn && heroVideo) {
        heroVideoBtn.addEventListener('click', () => {
          if (heroVideo.paused) {
            heroVideo.play();
            heroVideoIcon.className = 'fa-solid fa-pause text-[11px]';
            heroVideoLabel.textContent = 'Jeda video';
            heroVideoBtn.setAttribute('aria-label', 'Jeda video bengkel');
          } else {
            heroVideo.pause();
            heroVideoIcon.className = 'fa-solid fa-play text-[11px]';
            heroVideoLabel.textContent = 'Putar video';
            heroVideoBtn.setAttribute('aria-label', 'Putar video bengkel');
          }
        });
      }

      if (bengkelVideoBtn && bengkelVideo) {
        bengkelVideoBtn.addEventListener('click', () => {
          if (bengkelVideo.paused) {
            bengkelVideo.play();
            bengkelVideoIcon.className = 'fa-solid fa-pause text-[10px]';
            bengkelVideoBtn.setAttribute('aria-label', 'Jeda video area bengkel');
          } else {
            bengkelVideo.pause();
            bengkelVideoIcon.className = 'fa-solid fa-play text-[10px]';
            bengkelVideoBtn.setAttribute('aria-label', 'Putar video area bengkel');
          }
        });
      }

      // #12 Staggered Mobile Drawer
      function toggleMenu(force) {
        const open = typeof force === 'boolean' ? force : !mobileMenu.classList.contains('is-open');
        mobileLinks.forEach((l, i) => {
          l.style.transitionDelay = open && !reducedMotion ? `${60 + i * 40}ms` : '0ms';
        });
        mobileMenu.classList.toggle('is-open', open);
        menuBtn.setAttribute('aria-expanded', String(open));
        menuIcon.className = open ? 'fa-solid fa-xmark text-sm' : 'fa-solid fa-bars text-sm';
      }
      menuBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleMenu(); });
      document.querySelectorAll('.mobile-link').forEach((l) => l.addEventListener('click', () => toggleMenu(false)));
      document.addEventListener('click', (e) => {
        if (mobileMenu.classList.contains('is-open') && !mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
          toggleMenu(false);
        }
      });

      window.toggleFaq = function (btn) {
        const row = btn.closest('.service-acc');
        if (!row) return;
        const isOpen = row.getAttribute('data-open') === 'true';
        const wrap = row.parentElement;
        if (wrap) {
          wrap.querySelectorAll('.service-acc').forEach((r) => {
            r.setAttribute('data-open', 'false');
            const b = r.querySelector('button[aria-expanded]');
            if (b) b.setAttribute('aria-expanded', 'false');
          });
        }
        if (!isOpen) {
          row.setAttribute('data-open', 'true');
          btn.setAttribute('aria-expanded', 'true');
        }
      };

      // Smooth Expandable Service Accordion (scoped to its own container so FAQ stays untouched)
      window.toggleService = function (btn) {
        const row = btn.closest('.service-acc');
        if (!row) return;
        const isOpen = row.getAttribute('data-open') === 'true';
        const wrap = row.parentElement;
        if (wrap) {
          wrap.querySelectorAll('.service-acc').forEach((r) => {
            r.setAttribute('data-open', 'false');
            const b = r.querySelector('button[aria-expanded]');
            if (b) b.setAttribute('aria-expanded', 'false');
          });
        }
        if (!isOpen) {
          row.setAttribute('data-open', 'true');
          btn.setAttribute('aria-expanded', 'true');
        }
      };

      // Detail modal (with drag-guard, focus trap & focus return)
      let lastModalTrigger = null;
      let modalPointerDownTarget = null;
      const modalFocusableSel = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

      function openModal(btn) {
        lastModalTrigger = btn;
        document.getElementById('modal-cat').textContent = btn.dataset.kategori || 'Mesin Mie';
        document.getElementById('modal-title').textContent = btn.dataset.nama || '';
        document.getElementById('modal-price').textContent = 'Rp ' + (btn.dataset.harga || '0');
        document.getElementById('modal-desc').textContent = btn.dataset.deskripsi || '';
        document.getElementById('modal-wa').href = btn.dataset.wa || 'https://wa.me/6285642219597';

        const specsWrap = document.getElementById('modal-specs-wrap');
        const specsBody = document.getElementById('modal-specs');
        let specs = [];
        try { specs = JSON.parse(btn.dataset.specs || '[]'); } catch (e) { specs = []; }
        specsBody.innerHTML = '';
        if (specs.length > 0) {
          specs.forEach((s) => {
            const tr = document.createElement('tr');
            tr.className = 'odd:bg-paper/60';
            const th = document.createElement('th');
            th.scope = 'row';
            th.className = 'px-3.5 py-2 font-medium text-muted text-left';
            th.textContent = s.label;
            const td = document.createElement('td');
            td.className = 'px-3.5 py-2 font-mono text-[13px] font-medium text-ink text-right tabular-nums';
            td.textContent = s.value;
            tr.append(th, td);
            specsBody.appendChild(tr);
          });
          specsWrap.classList.remove('hidden');
        } else {
          specsWrap.classList.add('hidden');
        }

        const img = document.getElementById('modal-img');
        const empty = document.getElementById('modal-empty');
        if (btn.dataset.gambar) {
          img.src = btn.dataset.gambar;
          img.alt = btn.dataset.nama || '';
          img.classList.remove('hidden');
          empty.classList.add('hidden');
        } else {
          img.classList.add('hidden');
          empty.classList.remove('hidden');
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        if (lenis) lenis.stop();
        setTimeout(() => modalClose.focus(), 60);
      }
      function closeModal() {
        const trigger = lastModalTrigger;
        lastModalTrigger = null;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (lenis) lenis.start();
        if (trigger && document.body.contains(trigger)) {
          setTimeout(() => trigger.focus(), 40);
        }
      }
      document.querySelectorAll('.detail-btn').forEach((b) => b.addEventListener('click', () => openModal(b)));
      modalClose.addEventListener('click', closeModal);
      modalDismiss.addEventListener('click', closeModal);
      modal.addEventListener('pointerdown', (e) => { modalPointerDownTarget = e.target; });
      modal.addEventListener('click', (e) => {
        if (e.target === modal && modalPointerDownTarget === modal) closeModal();
        modalPointerDownTarget = null;
      });
      document.addEventListener('keydown', (e) => {
        const modalOpen = modal.classList.contains('is-open');
        if (e.key === 'Escape') {
          if (modalOpen) closeModal();
          if (mobileMenu.classList.contains('is-open')) toggleMenu(false);
          return;
        }
        if (e.key === 'Tab' && modalOpen) {
          const card = document.getElementById('detail-modal-card');
          if (!card) return;
          const focusables = Array.from(card.querySelectorAll(modalFocusableSel))
            .filter((el) => el.offsetParent !== null);
          if (focusables.length === 0) return;
          const first = focusables[0];
          const last = focusables[focusables.length - 1];
          if (e.shiftKey && (document.activeElement === first || !card.contains(document.activeElement))) {
            e.preventDefault();
            last.focus();
          } else if (!e.shiftKey && (document.activeElement === last || !card.contains(document.activeElement))) {
            e.preventDefault();
            first.focus();
          }
        }
      });
    })();
  </script>
  @include('partials.wa-tracker')
  @include('partials.theme-switcher')
</body>
</html>
