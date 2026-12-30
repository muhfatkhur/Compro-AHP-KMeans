<footer class="bg-ink text-[#D6D3D1] pt-12 sm:pt-14 pb-20 sm:pb-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
    <div class="grid grid-cols-2 lg:grid-cols-12 gap-x-6 gap-y-9 sm:gap-10 pb-10 border-b border-white/10">
      <div class="col-span-2 lg:col-span-5">
        <div class="keep-light bg-[#FAFAF9] px-3 py-2 rounded-md inline-flex items-center mb-4">
          <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Mas Das Balai Karya" class="h-9 sm:h-10 w-auto object-contain">
        </div>
        <p class="text-sm text-[#A8A29E] leading-relaxed max-w-sm">
          Bengkel spesialis pembuatan, modifikasi, dan perawatan mesin produksi mie untuk UMKM hingga industri di seluruh Indonesia.
        </p>
      </div>

      <div class="col-span-1 lg:col-span-2">
        <h3 class="text-sm font-semibold text-white mb-3.5">Halaman</h3>
        <ul class="space-y-2.5 text-sm text-[#A8A29E]">
          <li><a href="{{ route('beranda') }}" class="hover:text-white transition-colors">Beranda</a></li>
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

<a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp Bengkel Mas Das"
   class="fixed bottom-4 right-4 sm:bottom-5 sm:right-5 z-40 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-wa hover:bg-[#1EBE5D] text-white shadow-lg shadow-black/20 flex items-center justify-center transition-colors">
  <i class="fa-brands fa-whatsapp text-2xl sm:text-3xl"></i>
</a>

<script>
  (function () {
    const header = document.getElementById('site-header');
    const menuBtn = document.getElementById('pub-menu-btn');
    const menuIcon = document.getElementById('pub-menu-icon');
    const mobileMenu = document.getElementById('mobile-menu');

    if (header) {
      window.addEventListener('scroll', () => {
        header.classList.toggle('is-scrolled', window.scrollY > 12);
      }, { passive: true });
    }

    function toggleMenu(force) {
      if (!mobileMenu || !menuBtn || !menuIcon) return;
      const open = typeof force === 'boolean' ? force : !mobileMenu.classList.contains('is-open');
      mobileMenu.classList.toggle('is-open', open);
      menuBtn.setAttribute('aria-expanded', String(open));
      menuIcon.className = open ? 'fa-solid fa-xmark text-sm' : 'fa-solid fa-bars text-sm';
    }

    if (menuBtn) {
      menuBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleMenu(); });
      document.addEventListener('click', (e) => {
        if (mobileMenu.classList.contains('is-open') && !mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
          toggleMenu(false);
        }
      });
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) toggleMenu(false);
      });
    }

    const reveals = document.querySelectorAll('.reveal');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduced && 'IntersectionObserver' in window) {
      const obs = new IntersectionObserver((entries, o) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const d = parseInt(entry.target.dataset.delay || '0', 10);
          setTimeout(() => entry.target.classList.add('is-visible'), d);
          o.unobserve(entry.target);
        });
      }, { threshold: 0.05 });
      reveals.forEach((el) => obs.observe(el));
    } else {
      reveals.forEach((el) => el.classList.add('is-visible'));
    }
  })();
</script>
@include('partials.wa-tracker')
@include('partials.theme-switcher')

