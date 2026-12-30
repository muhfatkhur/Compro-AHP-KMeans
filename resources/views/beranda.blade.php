<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#1C1917">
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
            'gunmetal-soft': 'var(--t-graphite-soft)',
            'gunmetal-line': 'var(--t-graphite-line)',
            ink: 'var(--t-ink)',
            muted: 'var(--t-muted)',
            noodle: 'var(--t-brand)',
            'noodle-dark': 'var(--t-brand-hover)',
            'noodle-ink': 'var(--t-brand-ink)',
            'noodle-tint': 'var(--t-brand-tint)',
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
      --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
    }

    html {
      scroll-behavior: smooth;
    }

    html, body {
      overflow-x: hidden;
      background-color: var(--t-paper);
      color: var(--t-muted);
      font-family: var(--font-geist-sans);
      -webkit-font-smoothing: antialiased;
    }

    h1, h2, h3, .font-display {
      font-family: var(--font-outfit);
    }

    .tabular-nums {
      font-variant-numeric: tabular-nums;
    }

    /* Hairline reading progress bar */
    #scroll-progress {
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      width: 0%;
      background-color: var(--t-brand);
      z-index: 60;
      pointer-events: none;
    }

    /* Sticky header subtle border shift */
    #site-header {
      transition: box-shadow 0.25s ease, border-color 0.25s ease;
    }
    #site-header.is-scrolled {
      box-shadow: 0 1px 16px rgba(17, 17, 16, 0.08);
    }

    /* Slanted accent echoed directly from logo-hd.png parallelogram */
    .brand-slash {
      clip-path: polygon(12% 0, 100% 0, 88% 100%, 0 100%);
    }

    /* Orchestrated hero entrance (single moment on load) */
    .hero-enter {
      opacity: 0;
      transform: translate3d(0, 14px, 0);
      animation: heroSettle 0.65s var(--ease-out) forwards;
    }
    .hero-d1 { animation-delay: 0.04s; }
    .hero-d2 { animation-delay: 0.12s; }
    .hero-d3 { animation-delay: 0.2s; }
    @keyframes heroSettle {
      to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
      }
    }

    /* Scroll reveal (restrained) */
    .reveal {
      opacity: 0;
      transform: translate3d(0, 16px, 0);
      transition: opacity 0.55s var(--ease-out), transform 0.6s var(--ease-out);
    }
    .reveal.is-visible {
      opacity: 1;
      transform: translate3d(0, 0, 0);
    }

    /* Nav links & filter rail */
    .nav-link {
      position: relative;
      padding-block: 6px;
      transition: color 0.18s ease;
    }
    .nav-link::after {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 2px;
      background-color: var(--t-brand);
      transform: scaleX(0);
      transform-origin: left center;
      transition: transform 0.25s var(--ease-out);
    }
    .nav-link.is-active,
    .nav-link:hover {
      color: var(--t-ink);
    }
    .nav-link.is-active::after,
    .nav-link:hover::after {
      transform: scaleX(1);
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    .filter-tab {
      position: relative;
      padding-bottom: 12px;
      transition: color 0.18s ease;
    }
    .filter-tab::after {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 2px;
      background-color: var(--t-brand);
      transform: scaleX(0);
      transform-origin: left center;
      transition: transform 0.25s var(--ease-out);
    }
    .filter-tab.is-active,
    .filter-tab:hover {
      color: var(--t-ink);
    }
    .filter-tab.is-active::after {
      transform: scaleX(1);
    }

    /* Editorial catalog card */
    .catalog-card {
      transition: border-color 0.22s ease, transform 0.25s var(--ease-out);
    }
    .catalog-card:hover {
      border-color: var(--t-brand);
      transform: translate3d(0, -2px, 0);
    }

    /* Dark service master-detail selector */
    .service-tab {
      position: relative;
      transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .service-tab::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background-color: var(--t-brand);
      transform: scaleY(0);
      transition: transform 0.25s var(--ease-out);
    }
    .service-tab[aria-selected="true"]::before {
      transform: scaleY(1);
    }
    .service-panel {
      display: none;
    }
    .service-panel.is-active {
      display: grid;
      animation: panelSwap 0.3s var(--ease-out) both;
    }
    @keyframes panelSwap {
      from { opacity: 0; transform: translate3d(0, 8px, 0); }
      to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    /* FAQ hairline accordion */
    .faq-body {
      display: grid;
      grid-template-rows: 0fr;
      transition: grid-template-rows 0.32s var(--ease-out);
    }
    .faq-inner {
      overflow: hidden;
      opacity: 0;
      transition: opacity 0.22s ease;
    }
    .faq-item[data-open="true"] .faq-body {
      grid-template-rows: 1fr;
    }
    .faq-item[data-open="true"] .faq-inner {
      opacity: 1;
    }
    .faq-plus {
      transition: transform 0.26s var(--ease-out), background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .faq-item[data-open="true"] .faq-plus {
      transform: rotate(45deg);
      background-color: var(--t-brand);
      border-color: var(--t-brand);
      color: #111110;
    }

    /* Mobile drawer */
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
      transition: max-height 0.3s var(--ease-out), opacity 0.2s ease;
    }
    #mobile-menu.is-open {
      max-height: 460px;
      opacity: 1;
      pointer-events: auto;
    }

    /* Accessible detail modal */
    #detail-modal {
      opacity: 0;
      pointer-events: none;
      overscroll-behavior: contain;
      transition: opacity 0.2s ease;
    }
    #detail-modal.is-open {
      opacity: 1;
      pointer-events: auto;
    }
    #detail-modal-card {
      opacity: 0;
      overscroll-behavior: contain;
      transform: translate3d(0, 14px, 0) scale(0.975);
      transition: opacity 0.2s ease, transform 0.26s var(--ease-out);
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
      html { scroll-behavior: auto; }
      .hero-enter, .reveal, .service-panel.is-active {
        animation: none !important;
        transition: none !important;
        opacity: 1 !important;
        transform: none !important;
      }
      .faq-body, .faq-inner, .faq-plus, .catalog-card, #detail-modal, #detail-modal-card, #mobile-menu {
        transition: none !important;
      }
    }
  </style>
</head>
<body class="selection:bg-noodle selection:text-[#111110]">
  <div id="scroll-progress" aria-hidden="true"></div>

  <!-- STICKY HEADER (#FAFAF9 menyatu persis dengan background logo-hd.png) -->
  <header id="site-header" class="sticky top-0 z-50 bg-[#FAFAF9]/95 backdrop-blur-md border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 h-[68px] sm:h-[74px] flex items-center justify-between gap-4">
      <a href="#beranda" class="logo-frame inline-flex items-center shrink-0" aria-label="Bengkel Mas Das Balai Karya">
        <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Bengkel Mas Das Balai Karya" width="157" height="40" class="h-8 sm:h-10 w-auto object-contain">
      </a>

      <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-8 text-[14px] font-medium text-muted">
        <a href="#beranda" class="nav-link is-active">Beranda</a>
        <a href="#produk" class="nav-link">Katalog</a>
        <a href="#layanan" class="nav-link">Layanan</a>
        <a href="#bengkel" class="nav-link">Tentang</a>
        <a href="{{ route('kontak') }}" class="nav-link">Kontak</a>
      </nav>

      <div class="flex items-center gap-2.5 shrink-0">
        <a href="https://wa.me/6285642219597"
           target="_blank"
           rel="noopener noreferrer"
           data-track-label="Header WhatsApp"
           class="hidden sm:inline-flex items-center justify-center gap-2 h-11 px-5 rounded-md bg-noodle hover:bg-noodle-dark text-[#111110] text-sm font-bold transition-colors">
          <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
          <span>Tanya via WA</span>
        </a>
        <button id="menu-btn"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="lg:hidden w-11 h-11 rounded-md border border-line bg-surface text-ink flex items-center justify-center hover:border-ink transition-colors">
          <i id="menu-icon" class="fa-solid fa-bars text-sm" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <div id="mobile-menu" class="lg:hidden bg-[#FAFAF9] border-t border-line">
      <div class="px-5 py-3 flex flex-col divide-y divide-line text-[15px] font-medium text-ink">
        <a href="#beranda" class="mobile-link py-3.5">Beranda</a>
        <a href="#produk" class="mobile-link py-3.5">Katalog Mesin</a>
        <a href="#layanan" class="mobile-link py-3.5">Layanan &amp; Servis</a>
        <a href="#bengkel" class="mobile-link py-3.5">Tentang Bengkel</a>
        <a href="{{ route('kontak') }}" class="mobile-link py-3.5">Kontak</a>
        <div class="pt-3 pb-1 border-none">
          <a href="https://wa.me/6285642219597"
             target="_blank"
             rel="noopener noreferrer"
             data-track-label="Menu Mobile WhatsApp"
             class="h-12 w-full rounded-md bg-noodle hover:bg-noodle-dark text-[#111110] text-sm font-bold flex items-center justify-center gap-2 transition-colors">
            <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
            <span>Chat WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <main>
    <!-- 1. DAYLIGHT SPLIT EDITORIAL HERO (Terang, Tajam, Beraksen Oren Logo #FE7F0C) -->
    <section id="beranda" class="bg-[#FAFAF9] border-b border-line overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 pt-10 pb-12 sm:pt-14 sm:pb-16 lg:pt-16 lg:pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
          <!-- Left: Editorial Typography & Proof Strip -->
          <div class="lg:col-span-5 min-w-0">
            <div class="hero-enter hero-d1 flex items-center gap-2.5 mb-5">
              <span class="brand-slash inline-block w-5 h-3.5 bg-noodle shrink-0" aria-hidden="true"></span>
              <span class="text-sm font-semibold text-noodle-ink">Bengkel Mas Das Balai Karya</span>
            </div>

            <h1 class="hero-enter hero-d1 font-display font-extrabold text-[40px] sm:text-5xl lg:text-[60px] tracking-[-0.04em] leading-[1.03] text-ink mb-5 text-balance">
              Mesin mie kuat. Siap kerja harian.
            </h1>

            <p class="hero-enter hero-d2 text-base sm:text-[17px] text-muted leading-relaxed max-w-lg mb-8">
              Kami merakit, memodifikasi, dan menyervis mesin produksi mie untuk pedagang UMKM hingga pabrik. Rangka tebal, suku cadang jelas, siap kirim ke seluruh Indonesia.
            </p>

            <div class="hero-enter hero-d3 flex flex-col sm:flex-row sm:items-center gap-3 mb-10">
              <a href="https://wa.me/6285642219597"
                 target="_blank"
                 rel="noopener noreferrer"
                 data-track-label="Hero Tanya Harga"
                 class="h-12 px-7 rounded-md bg-noodle hover:bg-noodle-dark text-[#111110] text-[15px] font-bold inline-flex items-center justify-center gap-2 transition-colors">
                <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                <span>Tanya Harga</span>
              </a>
              <a href="#produk"
                 class="h-12 px-6 rounded-md border border-line bg-surface hover:border-ink text-ink text-[15px] font-semibold inline-flex items-center justify-center gap-2 transition-colors">
                <span>Lihat Katalog</span>
                <i class="fa-solid fa-arrow-down text-xs" aria-hidden="true"></i>
              </a>
            </div>

            <dl class="hero-enter hero-d3 grid grid-cols-2 sm:grid-cols-4 gap-x-5 gap-y-4 pt-6 border-t border-line">
              <div>
                <dd class="font-mono text-2xl font-semibold text-ink tabular-nums leading-none">2002</dd>
                <dt class="text-xs text-muted mt-1.5">Awal pengalaman</dt>
              </div>
              <div>
                <dd class="font-mono text-2xl font-semibold text-ink tabular-nums leading-none">2020</dd>
                <dt class="text-xs text-muted mt-1.5">Balai Karya berdiri</dt>
              </div>
              <div>
                <dd class="font-mono text-2xl font-semibold text-noodle-ink tabular-nums leading-none">500+</dd>
                <dt class="text-xs text-muted mt-1.5">Unit dirakit &amp; servis</dt>
              </div>
              <div>
                <dd class="font-mono text-xl sm:text-[22px] font-semibold text-ink leading-none">Nasional</dd>
                <dt class="text-xs text-muted mt-1.5">Jangkauan kirim</dt>
              </div>
            </dl>
          </div>

          <!-- Right: Live Workshop Media Frame with Signature #FE7F0C Structural Accent -->
          <div class="lg:col-span-7 hero-enter hero-d2">
            <div class="relative">
              <div class="hidden sm:block absolute -top-2.5 -right-2.5 w-24 h-24 bg-noodle rounded-tr-xl" aria-hidden="true"></div>
              <div class="hidden sm:block absolute -bottom-2.5 -left-2.5 w-20 h-2.5 bg-noodle rounded-bl-sm" aria-hidden="true"></div>

              <div class="relative rounded-xl overflow-hidden bg-gunmetal border border-line aspect-[16/10] sm:aspect-[3/2]">
                <img id="hero-backdrop"
                     src="{{ asset('images/mekanik.jpg') }}"
                     alt="Teknisi Bengkel Mas Das Balai Karya merakit mesin mie"
                     width="1500"
                     height="1000"
                     fetchpriority="high"
                     class="w-full h-full object-cover object-center">
                <video id="hero-video"
                       autoplay
                       loop
                       muted
                       playsinline
                       poster="{{ asset('images/mekanik.jpg') }}"
                       aria-hidden="true"
                       class="hidden md:block absolute inset-0 w-full h-full object-cover">
                  <source src="{{ asset('video/background-web.mp4') }}" type="video/mp4">
                </video>
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(0deg, rgba(17,17,16,0.78) 0%, rgba(17,17,16,0.12) 45%, rgba(17,17,16,0) 100%);"></div>

                <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                  <div class="min-w-0">
                    <p class="text-xs font-semibold text-noodle mb-0.5">Langsung dari bengkel</p>
                    <p class="text-sm sm:text-[15px] font-medium text-white truncate">Perakitan, uji putar, dan servis mesin produksi mie</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. SIGNATURE #FE7F0C SOLID ORANGE STATEMENT BAND (Wajib Oren, Kontras AAA 7.43:1) -->
    <section aria-label="Keunggulan utama bengkel" class="bg-noodle text-[#111110]">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 py-6 sm:py-7">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-5">
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-shield-halved text-lg mt-0.5 shrink-0" aria-hidden="true"></i>
            <div>
              <p class="font-display font-bold text-base leading-tight">Rangka Tebal</p>
              <p class="text-xs text-[#111110]/80 mt-0.5">Stabil untuk produksi harian</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-gears text-lg mt-0.5 shrink-0" aria-hidden="true"></i>
            <div>
              <p class="font-display font-bold text-base leading-tight">Suku Cadang Jelas</p>
              <p class="text-xs text-[#111110]/80 mt-0.5">Mudah perawatan &amp; perbaikan</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-file-invoice text-lg mt-0.5 shrink-0" aria-hidden="true"></i>
            <div>
              <p class="font-display font-bold text-base leading-tight">Estimasi Terbuka</p>
              <p class="text-xs text-[#111110]/80 mt-0.5">Harga jelas sebelum dikerjakan</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-truck-fast text-lg mt-0.5 shrink-0" aria-hidden="true"></i>
            <div>
              <p class="font-display font-bold text-base leading-tight">Kirim Nasional</p>
              <p class="text-xs text-[#111110]/80 mt-0.5">Packing aman seluruh Indonesia</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. KATALOG MESIN (Product-First Asymmetric Editorial Showcase: 1 Featured + 2x2 Grid) -->
    <section id="produk" class="bg-paper py-16 sm:py-24 overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 reveal">
          <div>
            <p class="text-sm font-semibold text-noodle-ink mb-1.5">Katalog Mesin</p>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-[-0.03em] leading-[1.08] text-ink">
              Unit Siap Pesan
            </h2>
          </div>
          <a href="{{ route('produk') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-ink hover:text-noodle-ink transition-colors w-fit">
            <span>Buka halaman katalog penuh</span>
            <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
          </a>
        </div>

        @if(($dataKategori ?? collect())->isNotEmpty())
          <div class="no-scrollbar flex flex-nowrap gap-6 sm:gap-8 border-b border-line mb-8 sm:mb-10 overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0" role="tablist" aria-label="Filter kategori produk">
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

        <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
          @php
            $hasExplicitFeatured = ($dataProduk ?? collect())->contains(fn ($item) => !empty($item->is_unggulan));
          @endphp
          @forelse($dataProduk ?? [] as $produk)
            @php
              $isExplicitUnggulan = !empty($produk->is_unggulan);
              $isHeroCard = $hasExplicitFeatured ? ($isExplicitUnggulan && $loop->first) : $loop->first;
              $isFeatured = $isHeroCard;
              $showUnggulanBadge = $isExplicitUnggulan;
              $namaKategori = $produk->kategori->nama_kategori ?? 'Mesin Mie';
              $hargaFmt = number_format($produk->harga, 0, ',', '.');
              $imgUrl = $produk->gambar ? asset('storage/' . $produk->gambar) : '';
              $waUrl = 'https://wa.me/6285642219597?text=' . rawurlencode('Halo Bengkel Mas Das, saya ingin tanya detail produk ' . $produk->nama_produk . ' (Rp ' . $hargaFmt . ').');
              $cardSpecs = collect([
                ['label' => 'Kapasitas', 'value' => $produk->kapasitas],
                ['label' => 'Daya', 'value' => $produk->daya],
                ['label' => 'Ukuran Roll', 'value' => $produk->ukuran_roll],
                ['label' => 'Material', 'value' => $produk->material],
              ])->filter(fn ($s) => filled($s['value']))->take($isFeatured ? 4 : 3)->values();
              $modalSpecs = collect([
                ['label' => 'Kategori', 'value' => ucfirst($namaKategori)],
                ['label' => 'Kapasitas', 'value' => $produk->kapasitas],
                ['label' => 'Daya / Penggerak', 'value' => $produk->daya],
                ['label' => 'Ukuran Roll / Pisau', 'value' => $produk->ukuran_roll],
                ['label' => 'Material', 'value' => $produk->material],
                ['label' => 'Dimensi', 'value' => $produk->dimensi],
              ])->filter(fn ($s) => filled($s['value']))->values();
            @endphp

            <article class="catalog-card {{ $isFeatured ? 'featured-card md:col-span-2 grid grid-cols-1 lg:grid-cols-12' : 'flex flex-col' }} bg-surface border {{ $showUnggulanBadge ? 'border-noodle' : 'border-line' }} rounded-xl overflow-hidden reveal"
                     data-category="{{ strtolower($namaKategori) }}"
                     data-featured="{{ $isFeatured ? 'true' : 'false' }}">
              <button type="button"
                      class="detail-btn block w-full {{ $isFeatured ? 'lg:col-span-6 aspect-[4/3] lg:aspect-auto lg:min-h-[380px] border-b lg:border-b-0 lg:border-r' : 'aspect-[4/3] border-b' }} border-line overflow-hidden bg-paper text-left group"
                      data-nama="{{ $produk->nama_produk }}"
                      data-kategori="{{ $namaKategori }}"
                      data-harga="{{ $hargaFmt }}"
                      data-deskripsi="{{ $produk->deskripsi }}"
                      data-gambar="{{ $imgUrl }}"
                      data-wa="{{ $waUrl }}"
                      data-specs='@json($modalSpecs)'
                      aria-label="Lihat detail {{ $produk->nama_produk }}">
                @if($imgUrl)
                  <img src="{{ $imgUrl }}"
                       alt="{{ $produk->nama_produk }}"
                       width="1000"
                       height="750"
                       loading="{{ $isFeatured ? 'eager' : 'lazy' }}"
                       class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                @else
                  <div class="w-full h-full flex items-center justify-center text-[#A8A29E]">
                    <i class="fa-solid fa-cube text-4xl" aria-hidden="true"></i>
                  </div>
                @endif
              </button>

              <div class="{{ $isFeatured ? 'lg:col-span-6 p-6 sm:p-8 lg:p-10' : 'p-5 sm:p-6 flex-1' }} flex flex-col justify-between gap-6">
                <div>
                  <div class="flex items-center justify-between gap-3 mb-2">
                    <span class="text-xs font-medium text-muted capitalize">{{ $namaKategori }}</span>
                    @if($showUnggulanBadge)
                      <span class="featured-tag inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-noodle text-[#111110] text-xs font-bold">
                        <i class="fa-solid fa-star text-[10px]" aria-hidden="true"></i>
                        Unggulan
                      </span>
                    @endif
                  </div>

                  <h3 class="font-display {{ $isFeatured ? 'text-2xl sm:text-3xl lg:text-[34px]' : 'text-xl sm:text-2xl' }} font-extrabold tracking-[-0.025em] leading-tight text-ink mb-2">
                    {{ $produk->nama_produk }}
                  </h3>

                  <p class="font-mono {{ $isFeatured ? 'text-xl sm:text-2xl' : 'text-lg' }} font-semibold text-noodle-ink tabular-nums mb-4">
                    Rp {{ $hargaFmt }}
                  </p>

                  @if($isFeatured)
                    <p class="text-sm sm:text-base text-muted leading-relaxed line-clamp-3 mb-5 max-w-lg">
                      {{ $produk->deskripsi }}
                    </p>
                  @endif

                  @if($cardSpecs->isNotEmpty())
                    <dl class="divide-y divide-line border-y border-line text-sm">
                      @foreach($cardSpecs as $spec)
                        <div class="py-2.5 flex items-baseline justify-between gap-3">
                          <dt class="text-muted shrink-0">{{ $spec['label'] }}</dt>
                          <dd class="font-mono text-[13px] font-medium text-ink text-right tabular-nums">{{ $spec['value'] }}</dd>
                        </div>
                      @endforeach
                    </dl>
                  @elseif(!$isFeatured)
                    <p class="text-sm text-muted line-clamp-2 leading-relaxed">
                      {{ $produk->deskripsi }}
                    </p>
                  @endif
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                  <button type="button"
                          class="detail-btn h-11 px-4 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink transition-colors"
                          data-nama="{{ $produk->nama_produk }}"
                          data-kategori="{{ $namaKategori }}"
                          data-harga="{{ $hargaFmt }}"
                          data-deskripsi="{{ $produk->deskripsi }}"
                          data-gambar="{{ $imgUrl }}"
                          data-wa="{{ $waUrl }}"
                          data-specs='@json($modalSpecs)'>
                    Lihat Detail
                  </button>
                  <a href="{{ $waUrl }}"
                     target="_blank"
                     rel="noopener noreferrer"
                     data-track-label="{{ $produk->nama_produk }}"
                     class="h-11 px-4 rounded-md bg-noodle hover:bg-noodle-dark text-[#111110] text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                    <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                    <span>Pesan WA</span>
                  </a>
                </div>
              </div>
            </article>
          @empty
            <div class="md:col-span-2 bg-surface border border-line rounded-xl py-16 text-center text-muted">
              Belum ada produk ditampilkan.
            </div>
          @endforelse
        </div>

        <div id="catalog-empty" class="hidden bg-surface border border-line rounded-xl py-12 text-center mt-6">
          <p class="text-base text-ink font-semibold mb-3">Belum ada produk di kategori ini.</p>
          <button type="button" id="reset-filter" class="h-10 px-4 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink transition-colors">
            Tampilkan semua
          </button>
        </div>
      </div>
    </section>

    <!-- 4. LAYANAN & PERAWATAN (Dark #1C1917 Band — Interactive Split Master-Detail) -->
    <section id="layanan" class="bg-gunmetal text-[#F4F4F2] py-16 sm:py-24 overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-8 mb-8 border-b border-gunmetal-line reveal">
          <div>
            <p class="text-sm font-semibold text-noodle mb-1.5">Layanan &amp; Perawatan</p>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-[-0.03em] leading-[1.08] text-white">
              Servis Mesin dari Ringan sampai Besar
            </h2>
          </div>
          <a href="{{ route('layanan') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-noodle transition-colors w-fit">
            <span>Semua layanan</span>
            <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
          </a>
        </div>

        @if(($dataLayanan ?? collect())->isNotEmpty())
          <!-- Desktop & Tablet Split Master-Detail -->
          <div class="hidden md:grid grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="col-span-5 flex flex-col divide-y divide-gunmetal-line border-y border-gunmetal-line" role="tablist" aria-label="Pilih jenis layanan bengkel">
              @foreach($dataLayanan as $index => $layanan)
                <button type="button"
                        role="tab"
                        id="svc-tab-{{ $layanan->id }}"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                        aria-controls="svc-panel-{{ $layanan->id }}"
                        data-svc-target="svc-panel-{{ $layanan->id }}"
                        class="service-tab w-full py-6 px-5 text-left flex items-center justify-between gap-4 {{ $index === 0 ? 'bg-gunmetal-soft text-white' : 'text-[#D6D3D1] hover:bg-gunmetal-soft/60 hover:text-white' }}">
                  <div class="min-w-0">
                    <span class="block font-display text-2xl font-bold tracking-[-0.02em]">{{ $layanan->nama_layanan }}</span>
                    <span class="block text-sm text-[#A8A29E] line-clamp-1 mt-1">{{ $layanan->deskripsi }}</span>
                  </div>
                  <i class="fa-solid fa-chevron-right text-xs text-noodle shrink-0" aria-hidden="true"></i>
                </button>
              @endforeach
            </div>

            <div class="col-span-7">
              @foreach($dataLayanan as $index => $layanan)
                @php
                  $servisWa = 'https://wa.me/6285642219597?text=' . rawurlencode('Halo Bengkel Mas Das, saya ingin tanya jadwal dan estimasi biaya untuk ' . $layanan->nama_layanan . '.');
                @endphp
                <div id="svc-panel-{{ $layanan->id }}"
                     role="tabpanel"
                     aria-labelledby="svc-tab-{{ $layanan->id }}"
                     class="service-panel {{ $index === 0 ? 'is-active' : '' }} grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-xl bg-gunmetal-soft border border-gunmetal-line p-6 lg:p-8">
                  <div class="lg:col-span-5">
                    <div class="aspect-square rounded-lg overflow-hidden bg-gunmetal border border-gunmetal-line">
                      @if($layanan->gambar)
                        <img src="{{ asset('storage/' . $layanan->gambar) }}"
                             alt="{{ $layanan->nama_layanan }}"
                             width="500"
                             height="500"
                             loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                             class="w-full h-full object-cover">
                      @else
                        <div class="w-full h-full flex items-center justify-center text-[#A8A29E]">
                          <i class="fa-solid fa-wrench text-3xl" aria-hidden="true"></i>
                        </div>
                      @endif
                    </div>
                  </div>
                  <div class="lg:col-span-7 flex flex-col justify-between gap-6">
                    <div>
                      <p class="text-xs font-semibold text-noodle mb-2">Paket Servis</p>
                      <h3 class="font-display text-3xl font-extrabold tracking-[-0.02em] text-white mb-3">{{ $layanan->nama_layanan }}</h3>
                      <p class="text-base text-[#D6D3D1] leading-relaxed">{{ $layanan->deskripsi }}</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                      <a href="{{ $servisWa }}"
                         target="_blank"
                         rel="noopener noreferrer"
                         data-track-label="{{ $layanan->nama_layanan }}"
                         class="h-11 px-5 rounded-md bg-noodle hover:bg-noodle-dark text-[#111110] text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
                        <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                        <span>Tanya Jadwal &amp; Biaya</span>
                      </a>
                      <a href="{{ route('kontak') }}"
                         class="h-11 px-5 rounded-md border border-white/25 hover:border-noodle hover:text-noodle text-white text-sm font-semibold inline-flex items-center justify-center transition-colors">
                        Isi Form Kontak
                      </a>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <!-- Mobile Clean Stacked Cards -->
          <div class="md:hidden grid grid-cols-1 gap-4">
            @foreach($dataLayanan as $layanan)
              @php
                $servisWa = 'https://wa.me/6285642219597?text=' . rawurlencode('Halo Bengkel Mas Das, saya ingin tanya jadwal dan estimasi biaya untuk ' . $layanan->nama_layanan . '.');
              @endphp
              <article class="rounded-xl bg-gunmetal-soft border border-gunmetal-line overflow-hidden">
                <div class="grid grid-cols-12 gap-4 p-4 items-center">
                  <div class="col-span-4 aspect-square rounded-lg overflow-hidden bg-gunmetal border border-gunmetal-line">
                    @if($layanan->gambar)
                      <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" width="320" height="320" loading="lazy" class="w-full h-full object-cover">
                    @else
                      <div class="w-full h-full flex items-center justify-center text-[#A8A29E]"><i class="fa-solid fa-wrench text-xl" aria-hidden="true"></i></div>
                    @endif
                  </div>
                  <div class="col-span-8 min-w-0">
                    <h3 class="font-display text-xl font-bold text-white leading-snug mb-1">{{ $layanan->nama_layanan }}</h3>
                    <p class="text-sm text-[#D6D3D1] line-clamp-3 leading-relaxed">{{ $layanan->deskripsi }}</p>
                  </div>
                </div>
                <div class="px-4 pb-4">
                  <a href="{{ $servisWa }}"
                     target="_blank"
                     rel="noopener noreferrer"
                     data-track-label="{{ $layanan->nama_layanan }}"
                     class="w-full h-11 rounded-md bg-noodle hover:bg-noodle-dark text-[#111110] text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                    <span>Tanya Jadwal via WA</span>
                  </a>
                </div>
              </article>
            @endforeach
          </div>
        @else
          <p class="text-[#D6D3D1]">Daftar layanan sedang diperbarui.</p>
        @endif
      </div>
    </section>

    <!-- 5. TENTANG BENGKEL & AREA KERJA (Editorial Photo Essay) -->
    <section id="bengkel" class="bg-surface py-16 sm:py-24 border-b border-line overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
          <div class="lg:col-span-5 reveal">
            <p class="text-sm font-semibold text-noodle-ink mb-2">Tentang Bengkel</p>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-[-0.03em] leading-[1.1] text-ink mb-5">
              Dibuat oleh orang bengkel, untuk kerja berat setiap hari.
            </h2>
            <p class="text-base text-muted leading-relaxed mb-5">
              Pengalaman kami di mesin mie dimulai sejak 2002 dan resmi berdiri sebagai Balai Karya pada 2020. Setiap rangka, ketebalan plat, dan komponen penggerak disetel dari keluhan nyata di lapangan — bukan sekadar mengejar tampilan.
            </p>
            <div class="border-l-4 border-noodle pl-4 py-1 mb-7">
              <p class="text-base font-semibold text-ink">Minim kerusakan, mudah dirawat, dan awet bertahun-tahun.</p>
            </div>
            <div class="flex flex-wrap gap-3">
              <a href="{{ route('tentang') }}" class="h-11 px-5 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink inline-flex items-center justify-center transition-colors">
                Profil Lengkap
              </a>
              <a href="https://maps.app.goo.gl/ULxf7SndVmWbEfVG9"
                 target="_blank"
                 rel="noopener noreferrer"
                 class="h-11 px-5 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink inline-flex items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-location-dot text-noodle-ink text-xs" aria-hidden="true"></i>
                <span>Lokasi Bengkel</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-12 gap-4 reveal">
            <div class="sm:col-span-8 rounded-xl overflow-hidden bg-gunmetal border border-line aspect-[3/2]">
              <img src="{{ asset('images/mekanik.jpg') }}"
                   alt="Mekanik Bengkel Mas Das sedang mengerjakan mesin mie"
                   width="1500"
                   height="1000"
                   loading="lazy"
                   class="w-full h-full object-cover">
            </div>
            <div class="sm:col-span-4 rounded-xl overflow-hidden bg-gunmetal border border-line aspect-[16/10] sm:aspect-auto">
              <video id="bengkel-video"
                     autoplay
                     loop
                     muted
                     playsinline
                     poster="{{ asset('images/mekanik.jpg') }}"
                     aria-label="Cuplikan area kerja Bengkel Mas Das"
                     class="w-full h-full object-cover">
                <source src="{{ asset('video/area.mp4') }}" type="video/mp4">
              </video>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. ALUR ORDER & SERVIS (Sequential 4 Langkah) -->
    <section id="cara-pesan" class="bg-paper py-16 sm:py-24 border-b border-line overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="max-w-xl mb-10 sm:mb-12 reveal">
          <p class="text-sm font-semibold text-noodle-ink mb-1.5">Alur Order</p>
          <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-[-0.03em] text-ink">
            Empat Langkah Sampai Mesin Siap Pakai
          </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="bg-surface border border-line rounded-xl p-6 reveal">
            <span class="font-mono text-xs font-semibold inline-flex items-center justify-center w-9 h-9 rounded-md border border-line text-ink mb-5 tabular-nums">01</span>
            <h3 class="font-display text-lg font-bold text-ink mb-2">Konsultasi</h3>
            <p class="text-sm text-muted leading-relaxed">Sampaikan jenis mesin yang dicari atau keluhan mesin lama lewat WhatsApp atau form kontak.</p>
          </div>
          <div class="bg-surface border border-line rounded-xl p-6 reveal">
            <span class="font-mono text-xs font-semibold inline-flex items-center justify-center w-9 h-9 rounded-md border border-line text-ink mb-5 tabular-nums">02</span>
            <h3 class="font-display text-lg font-bold text-ink mb-2">Estimasi Terbuka</h3>
            <p class="text-sm text-muted leading-relaxed">Estimasi biaya dijelaskan dulu sebelum mesin dibongkar atau mulai dirakit.</p>
          </div>
          <div class="bg-surface border border-line rounded-xl p-6 reveal">
            <span class="font-mono text-xs font-semibold inline-flex items-center justify-center w-9 h-9 rounded-md border border-line text-ink mb-5 tabular-nums">03</span>
            <h3 class="font-display text-lg font-bold text-ink mb-2">Perakitan / Servis</h3>
            <p class="text-sm text-muted leading-relaxed">Unit dikerjakan dan disetel langsung oleh teknisi bengkel sampai siap dipakai kerja harian.</p>
          </div>
          <div class="bg-surface border border-noodle rounded-xl p-6 reveal">
            <span class="font-mono text-xs font-bold inline-flex items-center justify-center w-9 h-9 rounded-md bg-noodle text-[#111110] mb-5 tabular-nums">04</span>
            <h3 class="font-display text-lg font-bold text-ink mb-2">Kirim Nasional</h3>
            <p class="text-sm text-muted leading-relaxed">Dikemas rapi dan aman untuk pengiriman luar kota maupun luar pulau seluruh Indonesia.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. FAQ (2-Kolom Split Editorial) -->
    <section id="faq" class="bg-surface py-16 sm:py-24 overflow-x-clip">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
          <div class="lg:col-span-4 lg:sticky lg:top-24 reveal">
            <p class="text-sm font-semibold text-noodle-ink mb-1.5">Tanya Jawab</p>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-[-0.03em] text-ink mb-3">
              Pertanyaan Umum
            </h2>
            <p class="text-sm sm:text-base text-muted leading-relaxed mb-5">
              Masih ada pertanyaan soal spesifikasi, ongkir, atau jadwal servis?
            </p>
            <a href="https://wa.me/6285642219597"
               target="_blank"
               rel="noopener noreferrer"
               data-track-label="FAQ Tanya Langsung"
               class="inline-flex items-center gap-2 text-sm font-semibold text-noodle-ink hover:underline">
              <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
              <span>Tanya langsung via WhatsApp</span>
            </a>
          </div>

          <div class="lg:col-span-8 divide-y divide-line border-y border-line">
            @php
              $faqs = [
                ['q' => 'Apakah bisa kirim mesin ke luar kota atau luar pulau?', 'a' => 'Bisa. Setiap pesanan dikemas rapi dan aman untuk pengiriman ke seluruh Indonesia. Hubungi kami lewat WhatsApp untuk estimasi ongkir ke kota tujuan Anda.'],
                ['q' => 'Bagaimana alur servis jika mesin lama bermasalah?', 'a' => 'Kirim foto atau cerita singkat kendala mesin melalui WhatsApp atau form kontak. Kami akan menjelaskan estimasi biaya terlebih dahulu sebelum mesin dibongkar atau dikerjakan.'],
                ['q' => 'Apakah suku cadang tersedia jika nanti ada part yang aus?', 'a' => 'Kami menyediakan dukungan suku cadang dan perawatan mulai dari servis ringan, sedang (dinamo dan pengecatan ulang), hingga servis besar (as press, gigi mesin, dan rangka).'],
                ['q' => 'Apakah harus daftar akun untuk memesan atau berkonsultasi?', 'a' => 'Tidak perlu. Anda bisa langsung chat WhatsApp atau mengisi form kontak tanpa login untuk menanyakan harga, spesifikasi, maupun jadwal servis.'],
              ];
            @endphp
            @foreach($faqs as $i => $faq)
              <div class="faq-item" data-open="{{ $i === 0 ? 'true' : 'false' }}">
                <button type="button" onclick="toggleFaq(this)" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                        class="w-full py-5 flex items-center justify-between gap-4 text-left group">
                  <h3 class="text-base sm:text-lg font-bold text-ink group-hover:text-noodle-ink transition-colors">
                    {{ $faq['q'] }}
                  </h3>
                  <span class="faq-plus w-9 h-9 rounded-full border border-line text-ink flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                  </span>
                </button>
                <div class="faq-body">
                  <div class="faq-inner">
                    <p class="pb-5 pr-10 text-sm sm:text-base text-muted leading-relaxed">
                      {{ $faq['a'] }}
                    </p>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- 8. CLOSING CTA BAND (Solid Brand Orange #FE7F0C) -->
    <section class="bg-noodle text-[#111110]">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 py-14 sm:py-16 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-xl">
          <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-[-0.03em] leading-tight text-[#111110] mb-2">
            Butuh mesin baru atau servis cepat?
          </h2>
          <p class="text-base text-[#111110]/85 font-medium">
            Konsultasikan kapasitas, harga, dan jadwal pengerjaan langsung dengan tim Bengkel Mas Das — tanpa perlu daftar akun.
          </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 shrink-0">
          <a href="https://wa.me/6285642219597"
             target="_blank"
             rel="noopener noreferrer"
             data-track-label="CTA Penutup WhatsApp"
             class="h-12 px-6 rounded-md bg-[#1C1917] hover:bg-[#111110] text-white text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
            <i class="fa-brands fa-whatsapp text-base text-noodle" aria-hidden="true"></i>
            <span>Hubungi WhatsApp</span>
          </a>
          <a href="{{ route('kontak') }}"
             class="h-12 px-6 rounded-md border-2 border-[#111110] text-[#111110] hover:bg-[#111110] hover:text-white text-sm font-bold inline-flex items-center justify-center transition-colors">
            Isi Form Kontak
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-[#111110] text-[#D6D3D1] pt-12 sm:pt-14 pb-20 sm:pb-10">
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
            <li class="flex justify-between gap-4 border-b border-white/10 pb-2"><span class="text-white font-sans">Sen–Jum</span><span>08:00–17:00</span></li>
            <li class="flex justify-between gap-4 border-b border-white/10 pb-2"><span class="text-white font-sans">Sabtu</span><span>08:00–14:00</span></li>
            <li class="flex justify-between gap-4"><span class="text-noodle font-sans font-semibold">Minggu</span><span>Tutup</span></li>
          </ul>
        </div>
      </div>

      <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-[#A8A29E]">
        <p>&copy; 2026 Bengkel Mas Das Balai Karya</p>
        <p class="font-mono tabular-nums">+62 856-4221-9597</p>
      </div>
    </div>
  </footer>

  <!-- FLOATING WHATSAPP -->
  <a href="https://wa.me/6285642219597"
     target="_blank"
     rel="noopener noreferrer"
     data-track-label="Floating WhatsApp"
     aria-label="Chat WhatsApp Bengkel Mas Das"
     class="fixed bottom-4 right-4 sm:bottom-5 sm:right-5 z-40 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-wa hover:bg-[#1EBE5D] text-white shadow-lg shadow-black/20 flex items-center justify-center transition-colors">
    <i class="fa-brands fa-whatsapp text-2xl sm:text-3xl" aria-hidden="true"></i>
  </a>

  <!-- ACCESSIBLE DETAIL MODAL -->
  <div id="detail-modal" class="fixed inset-0 z-50 bg-[#111110]/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-hidden="true">
    <div id="detail-modal-card" class="relative bg-surface w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-xl border border-line shadow-2xl grid grid-cols-1 md:grid-cols-2">
      <button id="modal-close" type="button" aria-label="Tutup detail produk"
              class="absolute top-3 right-3 z-10 w-10 h-10 rounded-md bg-surface border border-line text-ink hover:border-ink flex items-center justify-center transition-colors">
        <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
      </button>

      <div class="bg-paper aspect-[4/3] max-h-[260px] md:max-h-none md:aspect-square flex items-center justify-center p-4 border-b md:border-b-0 md:border-r border-line">
        <img id="modal-img" src="" alt="" width="800" height="800" class="max-w-full max-h-full object-contain hidden">
        <i id="modal-empty" class="fa-solid fa-cube text-5xl text-[#A8A29E] hidden" aria-hidden="true"></i>
      </div>

      <div class="p-5 sm:p-8 flex flex-col justify-between">
        <div>
          <p id="modal-cat" class="text-xs font-medium text-muted capitalize mb-1.5"></p>
          <h3 id="modal-title" class="font-display text-2xl font-extrabold tracking-[-0.02em] text-ink mb-2 pr-8"></h3>
          <p id="modal-price" class="font-mono text-lg font-semibold text-noodle-ink tabular-nums pb-4 mb-4 border-b border-line"></p>
          <div id="modal-specs-wrap" class="hidden mb-4 border border-line rounded-lg overflow-hidden">
            <table class="w-full text-sm"><tbody id="modal-specs" class="divide-y divide-line"></tbody></table>
          </div>
          <p id="modal-desc" class="text-sm sm:text-base text-muted leading-relaxed whitespace-pre-line"></p>
        </div>

        <div class="mt-6 pt-5 border-t border-line flex flex-col gap-2.5">
          <a id="modal-wa"
             href="#"
             target="_blank"
             rel="noopener noreferrer"
             class="h-12 rounded-md bg-noodle hover:bg-noodle-dark text-[#111110] text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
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

  <script>
    (function () {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const header = document.getElementById('site-header');
      const progress = document.getElementById('scroll-progress');
      const menuBtn = document.getElementById('menu-btn');
      const menuIcon = document.getElementById('menu-icon');
      const mobileMenu = document.getElementById('mobile-menu');

      // Reading progress & sticky header border
      let ticking = false;
      function onScroll() {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        if (progress) progress.style.width = `${max > 0 ? Math.min(100, (y / max) * 100) : 0}%`;
        if (header) header.classList.toggle('is-scrolled', y > 12);
        ticking = false;
      }
      window.addEventListener('scroll', () => {
        if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
      }, { passive: true });
      onScroll();

      // ScrollSpy nav highlight
      const navLinks = document.querySelectorAll('nav a.nav-link[href^="#"]');
      const sections = document.querySelectorAll('section[id]');
      if ('IntersectionObserver' in window && navLinks.length > 0) {
        const spy = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navLinks.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === '#' + entry.target.id));
          });
        }, { rootMargin: '-25% 0px -65% 0px' });
        sections.forEach((s) => spy.observe(s));
      }

      // Reveal on scroll with viewport safety check
      const reveals = document.querySelectorAll('.reveal');
      if (!reducedMotion && 'IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries, o) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            o.unobserve(entry.target);
          });
        }, { threshold: 0.04 });
        reveals.forEach((el) => obs.observe(el));
        window.addEventListener('load', () => {
          reveals.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight) {
              el.classList.add('is-visible');
              obs.unobserve(el);
            }
          });
        });
      } else {
        reveals.forEach((el) => el.classList.add('is-visible'));
      }

      // Mobile menu drawer
      function toggleMenu(force) {
        if (!mobileMenu || !menuBtn || !menuIcon) return;
        const open = typeof force === 'boolean' ? force : !mobileMenu.classList.contains('is-open');
        mobileMenu.classList.toggle('is-open', open);
        menuBtn.setAttribute('aria-expanded', String(open));
        menuIcon.className = open ? 'fa-solid fa-xmark text-sm' : 'fa-solid fa-bars text-sm';
      }
      if (menuBtn) {
        menuBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleMenu(); });
        document.querySelectorAll('.mobile-link').forEach((l) => l.addEventListener('click', () => toggleMenu(false)));
        document.addEventListener('click', (e) => {
          if (mobileMenu.classList.contains('is-open') && !mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
            toggleMenu(false);
          }
        });
      }

      // Honor prefers-reduced-motion on autoplay videos
      if (reducedMotion) {
        ['hero-video', 'bengkel-video'].forEach((id) => {
          const video = document.getElementById(id);
          if (video) {
            video.pause();
            video.removeAttribute('autoplay');
          }
        });
      }

      // Catalog filter (featured row when 'all', symmetrical 2-col grid when filtered)
      const filterTabs = document.querySelectorAll('.filter-tab');
      const cards = document.querySelectorAll('.catalog-card');
      const emptyState = document.getElementById('catalog-empty');
      const resetBtn = document.getElementById('reset-filter');

      function applyFilter(cat) {
        filterTabs.forEach((t) => t.classList.toggle('is-active', t.dataset.category === cat));
        let shown = 0;
        cards.forEach((card) => {
          const ok = cat === 'all' || card.dataset.category === cat;
          card.classList.toggle('hidden', !ok);
          if (ok) {
            card.classList.add('is-visible');
            shown++;
          }
          if (card.dataset.featured === 'true') {
            const fullLayout = cat === 'all';
            card.classList.toggle('md:col-span-2', fullLayout);
            card.classList.toggle('grid', fullLayout);
            card.classList.toggle('lg:grid-cols-12', fullLayout);
            card.classList.toggle('flex', !fullLayout);
            card.classList.toggle('flex-col', !fullLayout);
          }
        });
        if (emptyState) emptyState.classList.toggle('hidden', shown > 0 || cards.length === 0);
      }
      filterTabs.forEach((t) => t.addEventListener('click', () => applyFilter(t.dataset.category)));
      if (resetBtn) resetBtn.addEventListener('click', () => applyFilter('all'));

      // Interactive dark service master-detail tabs
      const serviceTabs = document.querySelectorAll('.service-tab');
      const servicePanels = document.querySelectorAll('.service-panel');
      serviceTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
          const targetId = tab.getAttribute('data-svc-target');
          serviceTabs.forEach((t) => {
            const active = t === tab;
            t.setAttribute('aria-selected', String(active));
            t.classList.toggle('bg-gunmetal-soft', active);
            t.classList.toggle('text-white', active);
            t.classList.toggle('text-[#D6D3D1]', !active);
          });
          servicePanels.forEach((p) => {
            p.classList.toggle('is-active', p.id === targetId);
          });
        });
      });

      // FAQ accordion
      window.toggleFaq = function (btn) {
        const row = btn.closest('.faq-item');
        if (!row) return;
        const isOpen = row.getAttribute('data-open') === 'true';
        const wrap = row.parentElement;
        if (wrap) {
          wrap.querySelectorAll('.faq-item').forEach((r) => {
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

      // Accessible detail modal (drag-guard, focus trap, focus return)
      const modal = document.getElementById('detail-modal');
      const modalCard = document.getElementById('detail-modal-card');
      const modalClose = document.getElementById('modal-close');
      const modalDismiss = document.getElementById('modal-dismiss');
      const modalFocusableSel = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';
      let lastModalTrigger = null;
      let modalPointerDownTarget = null;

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
        setTimeout(() => modalClose.focus(), 60);
      }

      function closeModal() {
        const trigger = lastModalTrigger;
        lastModalTrigger = null;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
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
          if (mobileMenu && mobileMenu.classList.contains('is-open')) toggleMenu(false);
          return;
        }
        if (e.key === 'Tab' && modalOpen && modalCard) {
          const focusables = Array.from(modalCard.querySelectorAll(modalFocusableSel))
            .filter((el) => el.offsetParent !== null);
          if (focusables.length === 0) return;
          const first = focusables[0];
          const last = focusables[focusables.length - 1];
          if (e.shiftKey && (document.activeElement === first || !modalCard.contains(document.activeElement))) {
            e.preventDefault();
            last.focus();
          } else if (!e.shiftKey && (document.activeElement === last || !modalCard.contains(document.activeElement))) {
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
