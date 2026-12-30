<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.public-head', [
    'title' => 'Katalog Mesin Mie — Bengkel Mas Das Balai Karya',
    'description' => 'Katalog lengkap mesin pembuat mie, mixer, mesin press, mesin pemotong, dan mesin 2 in 1 lengkap dengan spesifikasi dan harga.'
  ])
</head>
<body class="selection:bg-noodle selection:text-ink">
  @include('partials.public-header', ['active' => 'produk'])

  <main>
    <section class="bg-gunmetal text-white py-14 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <p class="text-xs sm:text-sm font-semibold text-noodle mb-2">Katalog Mesin</p>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-[-0.03em] leading-[1.08] text-white mb-4">
          Katalog Produk Lengkap
        </h1>
        <p class="text-base sm:text-lg text-[#D6D3D1] max-w-2xl leading-relaxed">
          Pilih unit mesin mie sesuai kebutuhan usaha Anda. Klik detail untuk melihat spesifikasi lengkap atau langsung pesan via WhatsApp.
        </p>
      </div>
    </section>

    <section class="bg-paper py-12 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <!-- Search & Filter Bar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
          <div class="no-scrollbar flex flex-nowrap gap-2 overflow-x-auto pb-1">
            <button type="button" data-category="all"
                    class="cat-btn shrink-0 h-10 px-4 rounded-md text-sm font-semibold bg-ink text-white transition-colors">
              Semua ({{ ($dataProduk ?? collect())->count() }})
            </button>
            @foreach($dataKategori ?? [] as $kat)
              <button type="button" data-category="{{ strtolower($kat->nama_kategori) }}"
                      class="cat-btn shrink-0 h-10 px-4 rounded-md text-sm font-medium bg-surface border border-line text-muted hover:text-ink hover:border-ink transition-colors capitalize">
                {{ $kat->nama_kategori }}
              </button>
            @endforeach
          </div>

          <div class="relative w-full md:w-72 shrink-0">
            <i class="fa-solid fa-magnifying-glass text-xs text-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
            <input id="produk-search" type="search" placeholder="Cari nama mesin atau spek…"
                   aria-label="Cari produk"
                   class="w-full h-11 pl-9 pr-4 rounded-md bg-surface border border-line text-sm text-ink placeholder:text-[#A8A29E]">
          </div>
        </div>

        <div id="katalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @forelse($dataProduk ?? [] as $produk)
            @php
              $namaKategori = $produk->kategori->nama_kategori ?? 'Mesin Mie';
              $hargaFmt = number_format($produk->harga, 0, ',', '.');
              $imgUrl = $produk->gambar ? asset('storage/' . $produk->gambar) : '';
              $waUrl = 'https://wa.me/6285642219597?text=' . rawurlencode('Halo Bengkel Mas Das, saya tertarik dengan produk ' . $produk->nama_produk . ' (Rp ' . $hargaFmt . '). Boleh minta detail lebih lanjut?');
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
              $searchText = strtolower($produk->nama_produk . ' ' . $namaKategori . ' ' . $produk->deskripsi . ' ' . $produk->kapasitas . ' ' . $produk->daya . ' ' . $produk->material . ' ' . $produk->ukuran_roll);
            @endphp
            <article class="prod-card flex flex-col bg-surface border border-line rounded-xl overflow-hidden transition-[transform,border-color,box-shadow] duration-200 hover:-translate-y-1 hover:border-noodle reveal"
                     data-category="{{ strtolower($namaKategori) }}"
                     data-search="{{ $searchText }}">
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
                  <img src="{{ $imgUrl }}" alt="{{ $produk->nama_produk }}" width="1000" height="1000" loading="lazy" class="w-full h-full object-cover">
                @else
                  <div class="w-full h-full flex items-center justify-center text-[#A8A29E]">
                    <i class="fa-solid fa-cube text-4xl" aria-hidden="true"></i>
                  </div>
                @endif
              </button>

              <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-5">
                <div>
                  <p class="text-xs font-medium text-muted capitalize mb-1">{{ $namaKategori }}</p>
                  <h2 class="text-lg font-bold tracking-[-0.015em] text-ink leading-snug mb-1.5">
                    {{ $produk->nama_produk }}
                  </h2>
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
                    <p class="text-sm text-muted line-clamp-2 leading-relaxed">{{ $produk->deskripsi }}</p>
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
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Pesan WA</span>
                  </a>
                </div>
              </div>
            </article>
          @empty
            <div class="col-span-full bg-surface border border-line rounded-xl py-16 text-center text-muted">
              Belum ada produk ditampilkan.
            </div>
          @endforelse
        </div>

        <div id="katalog-empty" class="hidden bg-surface border border-line rounded-xl py-14 px-6 text-center mt-6">
          <p class="text-base font-semibold text-ink mb-2">Produk tidak ditemukan.</p>
          <p class="text-sm text-muted mb-4">Coba kata kunci lain atau tampilkan semua kategori.</p>
          <button type="button" id="katalog-reset" class="h-10 px-4 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink transition-colors">
            Reset filter
          </button>
        </div>
      </div>
    </section>
  </main>

  <!-- Modal Detail Produk -->
  <style>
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
      transition: opacity 0.2s ease, transform 0.26s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #detail-modal.is-open #detail-modal-card {
      opacity: 1;
      transform: translate3d(0, 0, 0) scale(1);
    }
    @media (prefers-reduced-motion: reduce) {
      #detail-modal, #detail-modal-card { transition: none !important; }
    }
  </style>
  <div id="detail-modal" class="fixed inset-0 z-50 bg-ink/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-hidden="true">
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
            <table class="w-full text-sm"><tbody id="modal-specs" class="divide-y divide-line"></tbody></table>
          </div>
          <p id="modal-desc" class="text-sm sm:text-base text-muted leading-relaxed whitespace-pre-line"></p>
        </div>

        <div class="mt-6 pt-5 border-t border-line flex flex-col gap-2.5">
          <a id="modal-wa" href="#" target="_blank" rel="noopener noreferrer"
             class="h-12 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
            <i class="fa-brands fa-whatsapp text-base"></i>
            <span>Tanya / Pesan via WhatsApp</span>
          </a>
          <button id="modal-dismiss" type="button" class="h-11 rounded-md border border-line text-sm font-semibold text-ink hover:border-ink transition-colors">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  @include('partials.public-footer')

  <script>
    (function () {
      let activeCat = 'all';
      const catBtns = document.querySelectorAll('.cat-btn');
      const cards = document.querySelectorAll('.prod-card');
      const searchInput = document.getElementById('produk-search');
      const emptyEl = document.getElementById('katalog-empty');
      const resetBtn = document.getElementById('katalog-reset');

      function applyFilter() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let shown = 0;
        cards.forEach((c) => {
          const okCat = activeCat === 'all' || c.dataset.category === activeCat;
          const okSearch = !q || (c.dataset.search || '').includes(q);
          const show = okCat && okSearch;
          c.classList.toggle('hidden', !show);
          if (show) shown++;
        });
        if (emptyEl) emptyEl.classList.toggle('hidden', shown > 0 || cards.length === 0);
      }

      catBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          activeCat = btn.dataset.category;
          catBtns.forEach((b) => {
            const active = b === btn;
            b.classList.toggle('bg-ink', active);
            b.classList.toggle('text-white', active);
            b.classList.toggle('font-semibold', active);
            b.classList.toggle('bg-surface', !active);
            b.classList.toggle('border', !active);
            b.classList.toggle('border-line', !active);
            b.classList.toggle('text-muted', !active);
          });
          applyFilter();
        });
      });

      if (searchInput) searchInput.addEventListener('input', applyFilter);
      if (resetBtn) {
        resetBtn.addEventListener('click', () => {
          if (searchInput) searchInput.value = '';
          const allBtn = document.querySelector('.cat-btn[data-category="all"]');
          if (allBtn) allBtn.click();
        });
      }

      const modal = document.getElementById('detail-modal');
      const modalCard = document.getElementById('detail-modal-card');
      const modalClose = document.getElementById('modal-close');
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

        const wrap = document.getElementById('modal-specs-wrap');
        const body = document.getElementById('modal-specs');
        body.innerHTML = '';
        let specs = [];
        try { specs = JSON.parse(btn.dataset.specs || '[]'); } catch (e) { specs = []; }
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
            body.appendChild(tr);
          });
          wrap.classList.remove('hidden');
        } else {
          wrap.classList.add('hidden');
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
      document.getElementById('modal-dismiss').addEventListener('click', closeModal);
      modal.addEventListener('pointerdown', (e) => { modalPointerDownTarget = e.target; });
      modal.addEventListener('click', (e) => {
        if (e.target === modal && modalPointerDownTarget === modal) closeModal();
        modalPointerDownTarget = null;
      });
      document.addEventListener('keydown', (e) => {
        const modalOpen = modal.classList.contains('is-open');
        if (e.key === 'Escape' && modalOpen) {
          closeModal();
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
</body>
</html>
