<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#1C1917">
<title>{{ $title ?? 'Bengkel Mas Das Balai Karya — Spesialis Mesin Mie' }}</title>
<meta name="description" content="{{ $description ?? 'Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik di seluruh Indonesia.' }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="id_ID">
<meta property="og:site_name" content="Bengkel Mas Das Balai Karya">
<meta property="og:title" content="{{ $title ?? 'Bengkel Mas Das Balai Karya — Spesialis Mesin Mie' }}">
<meta property="og:description" content="{{ $description ?? 'Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik di seluruh Indonesia.' }}">
<meta property="og:url" content="{{ url()->current() }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('images/mekanik.jpg') }}">
@include('partials.seo-schema')
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title ?? 'Bengkel Mas Das Balai Karya — Spesialis Mesin Mie' }}">
<meta name="twitter:description" content="{{ $description ?? 'Pembuatan, modifikasi, dan servis mesin produksi mie untuk UMKM hingga pabrik di seluruh Indonesia.' }}">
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
  @keyframes pageFadeIn {
    from { opacity: 0; transform: translate3d(0, 6px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
  }
  main {
    animation: pageFadeIn 0.38s var(--ease-calm) both;
  }
  .tabular-nums { font-variant-numeric: tabular-nums; }
  #site-header {
    transition: box-shadow 0.25s ease, border-color 0.25s ease;
  }
  #site-header.is-scrolled {
    box-shadow: 0 1px 16px rgba(17, 24, 39, 0.08);
    border-color: #D6D3D1;
  }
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
    transition: max-height 0.32s var(--ease-calm), opacity 0.2s ease;
  }
  #mobile-menu.is-open {
    max-height: 460px;
    opacity: 1;
    pointer-events: auto;
  }
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  .reveal {
    opacity: 0;
    transform: translate3d(0, 16px, 0);
    transition: opacity 0.55s var(--ease-calm), transform 0.6s var(--ease-calm);
  }
  .reveal.is-visible {
    opacity: 1;
    transform: translate3d(0, 0, 0);
  }
  a:focus-visible, button:focus-visible, input:focus-visible, textarea:focus-visible {
    outline: 2px solid #C2410C;
    outline-offset: 2px;
  }
  @media (prefers-reduced-motion: reduce) {
    main, .reveal { animation: none !important; transition: none !important; opacity: 1 !important; transform: none !important; }
  }
</style>

