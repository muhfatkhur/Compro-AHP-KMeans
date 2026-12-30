<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.public-head', [
    'title' => 'Layanan & Perawatan Mesin Mie — Bengkel Mas Das Balai Karya',
    'description' => 'Layanan servis ringan, sedang, hingga besar serta perawatan dan perbaikan mesin pembuat mie oleh teknisi asli Bengkel Mas Das Balai Karya.'
  ])
</head>
<body class="selection:bg-noodle selection:text-ink">
  @include('partials.public-header', ['active' => 'layanan'])

  <main>
    <section class="bg-gunmetal text-white py-14 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <p class="text-xs sm:text-sm font-semibold text-noodle mb-2">Layanan Bengkel</p>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-[-0.03em] leading-[1.08] text-white mb-4">
          Layanan &amp; Perawatan
        </h1>
        <p class="text-base sm:text-lg text-[#D1D5DB] max-w-2xl leading-relaxed">
          Perbaikan ringan hingga servis besar, dikerjakan langsung oleh tim teknisi Bengkel Mas Das Balai Karya dengan estimasi biaya terbuka sebelum pengerjaan.
        </p>
      </div>
    </section>

    <section class="bg-paper py-14 sm:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @forelse($dataLayanan ?? [] as $index => $layanan)
            @php
              $servisWa = 'https://wa.me/6285642219597?text=' . rawurlencode('Halo Bengkel Mas Das, saya ingin tanya jadwal dan estimasi biaya untuk ' . $layanan->nama_layanan . '.');
            @endphp
            <article class="bg-surface border border-line rounded-xl overflow-hidden flex flex-col reveal" data-delay="{{ $index * 70 }}">
              <div class="aspect-square bg-paper border-b border-line overflow-hidden">
                @if($layanan->gambar)
                  <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" class="w-full h-full object-cover">
                @else
                  <div class="w-full h-full flex items-center justify-center text-[#9CA3AF]">
                    <i class="fa-solid fa-wrench text-4xl"></i>
                  </div>
                @endif
              </div>

              <div class="p-6 flex-1 flex flex-col justify-between gap-6">
                <div>
                  <p class="font-mono text-xs text-muted tabular-nums mb-1.5">0{{ $index + 1 }}</p>
                  <h2 class="text-xl sm:text-2xl font-bold tracking-[-0.02em] text-ink mb-2.5">
                    {{ $layanan->nama_layanan }}
                  </h2>
                  <p class="text-sm sm:text-base text-muted leading-relaxed">
                    {{ $layanan->deskripsi }}
                  </p>
                </div>

                <div class="flex flex-col gap-2.5 pt-4 border-t border-line">
                  <a href="{{ $servisWa }}" target="_blank" rel="noopener noreferrer"
                     class="h-11 px-4 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Tanya via WhatsApp</span>
                  </a>
                  <a href="{{ route('kontak') }}"
                     class="h-11 px-4 rounded-md border border-line hover:border-ink text-sm font-semibold text-ink inline-flex items-center justify-center gap-2 transition-colors">
                    <span>Jadwalkan lewat Form</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                  </a>
                </div>
              </div>
            </article>
          @empty
            <div class="col-span-full bg-surface border border-line rounded-xl p-10 text-center text-muted">
              Daftar layanan sedang diperbarui. Hubungi kami via WhatsApp untuk konsultasi servis.
            </div>
          @endforelse
        </div>
      </div>
    </section>

    <section class="bg-noodle text-ink">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 py-12 sm:py-16 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-xl">
          <h2 class="text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-ink mb-2">
            Mesin perlu dicek atau diservis?
          </h2>
          <p class="text-base text-ink/85 font-medium">
            Kirim foto atau cerita singkat kendala mesin kamu via WhatsApp untuk estimasi awal sebelum dibongkar.
          </p>
        </div>
        <a href="https://wa.me/6285642219597?text={{ rawurlencode('Halo Bengkel Mas Das, saya ingin konsultasi kerusakan mesin mie.') }}"
           target="_blank" rel="noopener noreferrer"
           class="h-12 px-6 rounded-md bg-gunmetal hover:bg-ink text-white text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors shrink-0">
          <i class="fa-brands fa-whatsapp text-base text-noodle"></i>
          <span>Konsultasi Servis</span>
        </a>
      </div>
    </section>
  </main>

  @include('partials.public-footer')
</body>
</html>
