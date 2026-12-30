<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.public-head', [
    'title' => 'Tentang Kami — Bengkel Mas Das Balai Karya',
    'description' => 'Profil Bengkel Mas Das Balai Karya — spesialis pembuatan, modifikasi, dan servis mesin produksi mie sejak 2002.'
  ])
</head>
<body class="selection:bg-noodle selection:text-ink">
  @include('partials.public-header', ['active' => 'tentang'])

  <main>
    <section class="bg-gunmetal text-white py-14 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <p class="text-xs sm:text-sm font-semibold text-noodle mb-2">Tentang Kami</p>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-[-0.03em] leading-[1.08] text-white mb-4 max-w-3xl">
          Dibuat oleh orang bengkel, untuk kerja harian yang berat.
        </h1>
        <p class="text-base sm:text-lg text-[#D6D3D1] max-w-2xl leading-relaxed">
          Bengkel Mas Das Balai Karya melayani pembuatan, modifikasi, penjualan, dan servis mesin pembuat mie untuk UMKM hingga pabrik di seluruh Indonesia.
        </p>
      </div>
    </section>

    <section class="bg-surface py-14 sm:py-24 border-b border-line">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start mb-14">
          <div class="lg:col-span-5 reveal">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-ink mb-4">
              Fokus pada kekuatan rangka &amp; kemudahan servis.
            </h2>
            <p class="text-base text-muted leading-relaxed mb-4">
              Pengalaman kami di mesin mie dimulai sejak 2002, lalu resmi beroperasi sebagai Balai Karya pada 2020. Kami terus mengevaluasi kualitas rangka, ketebalan plat, dan komponen penggerak berdasarkan keluhan nyata pelanggan di lapangan — bukan sekadar mengejar tampilan.
            </p>
            <div class="border-l-2 border-noodle pl-4 mt-6">
              <p class="text-xs font-semibold text-noodle-ink mb-1">Standar Bengkel</p>
              <p class="text-base font-medium text-ink">Minim kerusakan, awet dipakai kerja keras tiap hari.</p>
            </div>
          </div>

          <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-12 gap-4 reveal" data-delay="80">
            <div class="sm:col-span-8 rounded-xl overflow-hidden bg-ink aspect-[3/2] sm:aspect-auto border border-line">
              <img src="{{ asset('images/mekanik.jpg') }}" alt="Mekanik Bengkel Mas Das sedang merakit mesin mie" class="w-full h-full object-cover">
            </div>
            <div class="sm:col-span-4 rounded-xl overflow-hidden bg-ink aspect-[16/10] sm:aspect-auto sm:min-h-[220px] border border-line">
              <video autoplay loop muted playsinline poster="{{ asset('images/mekanik.jpg') }}" class="w-full h-full object-cover">
                <source src="{{ asset('video/area.mp4') }}" type="video/mp4">
              </video>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 pt-10 border-t border-line">
          <div class="reveal" data-delay="0">
            <p class="font-mono text-2xl sm:text-3xl font-semibold text-ink tabular-nums">2002</p>
            <p class="text-sm text-muted mt-1">Pengalaman mesin mie</p>
          </div>
          <div class="reveal" data-delay="60">
            <p class="font-mono text-2xl sm:text-3xl font-semibold text-ink tabular-nums">2020</p>
            <p class="text-sm text-muted mt-1">Balai Karya berdiri</p>
          </div>
          <div class="reveal" data-delay="120">
            <p class="font-mono text-2xl sm:text-3xl font-semibold text-noodle-ink tabular-nums">500+</p>
            <p class="text-sm text-muted mt-1">Unit dirakit &amp; diservis</p>
          </div>
          <div class="reveal" data-delay="180">
            <p class="font-mono text-2xl sm:text-3xl font-semibold text-ink">Nasional</p>
            <p class="text-sm text-muted mt-1">Pengiriman Indonesia</p>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-paper py-14 sm:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
          <div class="bg-surface border border-line rounded-xl p-6 sm:p-8 reveal">
            <h2 class="text-xl font-bold text-ink mb-4">Kenapa Bengkel Mas Das</h2>
            <ul class="space-y-4 text-sm sm:text-base text-muted">
              <li class="flex gap-3">
                <span class="font-mono text-xs text-noodle-ink font-semibold mt-1">01</span>
                <span><strong class="text-ink">Bahan Tebal &amp; Rangka Kokoh:</strong> lebih stabil saat produksi tinggi dan tidak cepat aus atau goyang.</span>
              </li>
              <li class="flex gap-3">
                <span class="font-mono text-xs text-noodle-ink font-semibold mt-1">02</span>
                <span><strong class="text-ink">Suku Cadang Terjamin:</strong> perbaikan cepat ketika butuh ganti part tanpa menghentikan usaha terlalu lama.</span>
              </li>
              <li class="flex gap-3">
                <span class="font-mono text-xs text-noodle-ink font-semibold mt-1">03</span>
                <span><strong class="text-ink">Harga Jujur &amp; Terbuka:</strong> estimasi biaya dijelaskan dulu sebelum mesin dibongkar atau dirakit.</span>
              </li>
              <li class="flex gap-3">
                <span class="font-mono text-xs text-noodle-ink font-semibold mt-1">04</span>
                <span><strong class="text-ink">Pengiriman Seluruh Indonesia:</strong> dikemas rapi dan aman untuk luar kota maupun luar pulau.</span>
              </li>
            </ul>
          </div>

          <div class="bg-surface border border-line rounded-xl p-6 sm:p-8 flex flex-col justify-between gap-6 reveal" data-delay="80">
            <div>
              <h2 class="text-xl font-bold text-ink mb-4">Jam Operasional &amp; Lokasi</h2>
              <ul class="space-y-2.5 text-sm sm:text-base font-mono tabular-nums text-muted mb-6">
                <li class="flex justify-between gap-4 border-b border-line pb-2.5"><span class="text-ink font-sans font-medium">Senin – Jumat</span><span>08:00–17:00</span></li>
                <li class="flex justify-between gap-4 border-b border-line pb-2.5"><span class="text-ink font-sans font-medium">Sabtu</span><span>08:00–14:00</span></li>
                <li class="flex justify-between gap-4"><span class="text-noodle-ink font-sans font-semibold">Minggu</span><span>Tutup</span></li>
              </ul>
              <p class="text-sm text-muted">
                Cek titik lokasi bengkel langsung di Google Maps atau hubungi kami sebelum datang berkunjung.
              </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
              <a href="https://maps.app.goo.gl/ULxf7SndVmWbEfVG9" target="_blank" rel="noopener noreferrer"
                 class="h-11 px-5 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink inline-flex items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-location-dot text-noodle-ink"></i>
                <span>Buka Google Maps</span>
              </a>
              <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
                 class="h-11 px-5 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>Hubungi WhatsApp</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  @include('partials.public-footer')
</body>
</html>
