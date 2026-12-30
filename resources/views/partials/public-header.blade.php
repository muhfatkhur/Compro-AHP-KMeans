@php
  $activeRoute = $active ?? '';
  $links = [
    ['key' => 'beranda', 'label' => 'Beranda', 'url' => route('beranda')],
    ['key' => 'layanan', 'label' => 'Layanan', 'url' => route('layanan')],
    ['key' => 'produk', 'label' => 'Katalog', 'url' => route('produk')],
    ['key' => 'tentang', 'label' => 'Tentang', 'url' => route('tentang')],
    ['key' => 'kontak', 'label' => 'Kontak', 'url' => route('kontak')],
  ];
@endphp
<header id="site-header" class="sticky top-0 z-50 bg-[#FAFAF9]/95 backdrop-blur-md border-b border-line">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 h-[68px] sm:h-[72px] flex items-center justify-between gap-4 sm:gap-6">
    <a href="{{ route('beranda') }}" class="logo-frame inline-flex items-center shrink-0" aria-label="Bengkel Mas Das Balai Karya">
      <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Bengkel Mas Das Balai Karya" class="h-8 sm:h-10 w-auto object-contain">
    </a>

    <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-8 text-[14px] font-medium text-muted">
      @foreach($links as $item)
        <a href="{{ $item['url'] }}"
           class="py-1.5 border-b-2 transition-colors {{ $activeRoute === $item['key'] ? 'border-ink text-ink font-semibold' : 'border-transparent hover:text-ink' }}">
          {{ $item['label'] }}
        </a>
      @endforeach
    </nav>

    <div class="flex items-center gap-2.5 shrink-0">
      <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
         class="hidden sm:inline-flex items-center justify-center gap-2 h-11 px-5 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-semibold transition-colors">
        <i class="fa-brands fa-whatsapp text-base"></i>
        <span>WhatsApp</span>
      </a>
      <button id="pub-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu"
              class="lg:hidden w-11 h-11 rounded-md border border-line bg-white text-ink flex items-center justify-center hover:border-ink transition-colors">
        <i id="pub-menu-icon" class="fa-solid fa-bars text-sm"></i>
      </button>
    </div>
  </div>

  <div id="mobile-menu" class="lg:hidden bg-[#FAFAF9] border-t border-line">
    <div class="px-5 py-3 flex flex-col divide-y divide-line text-[15px] font-medium text-ink">
      @foreach($links as $item)
        <a href="{{ $item['url'] }}" class="py-3.5 {{ $activeRoute === $item['key'] ? 'text-noodle-ink font-semibold' : '' }}">
          {{ $item['label'] }}
        </a>
      @endforeach
      <div class="pt-3 pb-1 border-none">
        <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
           class="h-12 w-full rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold flex items-center justify-center gap-2 transition-colors">
          <i class="fa-brands fa-whatsapp text-base"></i>
          <span>Chat WhatsApp</span>
        </a>
      </div>
    </div>
  </div>
</header>

