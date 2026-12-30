<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.public-head', [
    'title' => 'Hubungi Kami — Bengkel Mas Das Balai Karya',
    'description' => 'Konsultasi harga mesin mie, custom order, atau jadwal servis langsung bersama tim Bengkel Mas Das Balai Karya melalui WhatsApp atau form kontak.'
  ])
</head>
<body class="selection:bg-noodle selection:text-ink">
  @include('partials.public-header', ['active' => 'kontak'])

  <main>
    <section class="bg-gunmetal text-white py-14 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <p class="text-xs sm:text-sm font-semibold text-noodle mb-2">Kontak</p>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-[-0.03em] leading-[1.08] text-white mb-4">
          Hubungi Bengkel Mas Das
        </h1>
        <p class="text-base sm:text-lg text-[#D6D3D1] max-w-2xl leading-relaxed">
          Tidak perlu daftar akun. Kirim pertanyaan harga, kebutuhan mesin, atau kendala servis langsung lewat form di bawah atau chat WhatsApp.
        </p>
      </div>
    </section>

    <section class="bg-paper py-14 sm:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
          <!-- Info Kontak Asli -->
          <div class="lg:col-span-5 space-y-5 reveal">
            <div class="bg-surface border border-line rounded-xl p-6">
              <p class="text-xs font-semibold text-noodle-ink uppercase tracking-wider mb-2">WhatsApp / Telepon</p>
              <a href="https://wa.me/6285642219597" target="_blank" rel="noopener noreferrer"
                 class="font-mono text-xl font-semibold text-ink hover:text-noodle-ink transition-colors tabular-nums">
                +62 856-4221-9597
              </a>
              <p class="text-sm text-muted mt-1.5">Respon cepat pada jam operasional bengkel.</p>
              <a href="https://wa.me/6285642219597?text={{ rawurlencode('Halo Bengkel Mas Das Balai Karya, saya ingin berkonsultasi.') }}"
                 target="_blank" rel="noopener noreferrer"
                 class="mt-4 h-11 px-5 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm font-bold inline-flex items-center gap-2 transition-colors">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>Chat WhatsApp Sekarang</span>
              </a>
            </div>

            <div class="bg-surface border border-line rounded-xl p-6">
              <p class="text-xs font-semibold text-noodle-ink uppercase tracking-wider mb-3">Jam Operasional</p>
              <ul class="space-y-2 text-sm font-mono tabular-nums text-muted">
                <li class="flex justify-between gap-4 border-b border-line pb-2"><span class="text-ink font-sans font-medium">Senin – Jumat</span><span>08:00–17:00</span></li>
                <li class="flex justify-between gap-4 border-b border-line pb-2"><span class="text-ink font-sans font-medium">Sabtu</span><span>08:00–14:00</span></li>
                <li class="flex justify-between gap-4"><span class="text-noodle-ink font-sans font-semibold">Minggu</span><span>Tutup</span></li>
              </ul>
            </div>

            <div class="bg-surface border border-line rounded-xl p-6">
              <p class="text-xs font-semibold text-noodle-ink uppercase tracking-wider mb-2">Lokasi &amp; Sosial Media</p>
              <a href="https://maps.app.goo.gl/ULxf7SndVmWbEfVG9" target="_blank" rel="noopener noreferrer"
                 class="inline-flex items-center gap-2 text-sm font-semibold text-ink hover:text-noodle-ink transition-colors mb-4">
                <i class="fa-solid fa-location-dot text-noodle-ink"></i>
                <span>Buka titik lokasi di Google Maps &rarr;</span>
              </a>
              <div class="flex flex-wrap gap-2.5">
                <a href="https://www.instagram.com/bengkel_masdasbalaikarya?igsh=MXNlcTJ1NHlvZWZpOA" target="_blank" rel="noopener noreferrer"
                   class="h-10 px-4 rounded-md border border-line hover:border-ink text-sm font-medium text-ink inline-flex items-center gap-2 transition-colors">
                  <i class="fa-brands fa-instagram"></i> Instagram
                </a>
                <a href="https://www.tiktok.com/@bengkel.mas.das?_r=1&_t=ZS-97Q0SDmSG19" target="_blank" rel="noopener noreferrer"
                   class="h-10 px-4 rounded-md border border-line hover:border-ink text-sm font-medium text-ink inline-flex items-center gap-2 transition-colors">
                  <i class="fa-brands fa-tiktok"></i> TikTok
                </a>
                <a href="https://youtube.com/@masdasbalaikarya6466?si=Fan_B3LuR54TIXVE" target="_blank" rel="noopener noreferrer"
                   class="h-10 px-4 rounded-md border border-line hover:border-ink text-sm font-medium text-ink inline-flex items-center gap-2 transition-colors">
                  <i class="fa-brands fa-youtube"></i> YouTube
                </a>
              </div>
            </div>
          </div>

          <!-- Form Kontak (terhubung ke route('kirim.pesan') -> HomeController@simpanKontak) -->
          <div class="lg:col-span-7 bg-surface border border-line rounded-xl p-6 sm:p-8 reveal" data-delay="80">
            <h2 class="text-2xl font-extrabold tracking-[-0.02em] text-ink mb-2">Kirim Pesan</h2>
            <p class="text-sm sm:text-base text-muted mb-6">
              Isi nama, nomor WhatsApp aktif, serta kebutuhan atau keluhan mesin Anda. Tim mekanik kami akan segera menghubungi.
            </p>

            @if(session('success'))
              <div class="mb-6 p-4 rounded-lg bg-[#DCFCE7] border border-[#86EFAC] text-[#166534] text-sm font-medium">
                <i class="fa-solid fa-circle-check mr-1.5"></i> {{ session('success') }}
              </div>
            @endif

            @if($errors->any())
              <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ route('kirim.pesan') }}" method="POST" class="space-y-5">
              @csrf
              <div>
                <label for="nama" class="block text-sm font-semibold text-ink mb-1.5">Nama Lengkap</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required
                       placeholder="Contoh: Budi Santoso"
                       class="w-full h-12 px-4 rounded-md bg-paper border border-line text-base text-ink placeholder:text-[#9CA3AF]">
              </div>

              <div>
                <label for="no_wa" class="block text-sm font-semibold text-ink mb-1.5">Nomor WhatsApp</label>
                <input id="no_wa" name="no_wa" type="tel" value="{{ old('no_wa') }}" required
                       placeholder="Contoh: 0812xxxxxxxx"
                       class="w-full h-12 px-4 rounded-md bg-paper border border-line text-base font-mono tabular-nums text-ink placeholder:text-[#A8A29E] placeholder:font-sans">
              </div>

              <div>
                <label for="topik" class="block text-sm font-semibold text-ink mb-1.5">Topik Pertanyaan</label>
                <select id="topik" name="topik"
                        class="w-full h-12 px-4 rounded-md bg-paper border border-line text-base text-ink">
                  @php
                    $topikList = ['Beli Mesin', 'Servis / Perbaikan', 'Suku Cadang', 'Custom Order', 'Konsultasi Umum'];
                    $selectedTopik = old('topik', 'Konsultasi Umum');
                  @endphp
                  @foreach($topikList as $opt)
                    <option value="{{ $opt }}" {{ $selectedTopik === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label for="keluhan" class="block text-sm font-semibold text-ink mb-1.5">Pesan / Kebutuhan Mesin / Kendala Servis</label>
                <textarea id="keluhan" name="keluhan" rows="5" required
                          placeholder="Ceritakan mesin yang dicari, rencana kapasitas usaha, atau keluhan pada mesin lama Anda..."
                          class="w-full p-4 rounded-md bg-paper border border-line text-base text-ink placeholder:text-[#9CA3AF] resize-y">{{ old('keluhan') }}</textarea>
              </div>

              <button type="submit"
                      class="w-full sm:w-auto h-12 px-8 rounded-md bg-noodle hover:bg-noodle-dark text-ink text-sm sm:text-base font-bold inline-flex items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-paper-plane text-sm"></i>
                <span>Kirim Pesan</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  @include('partials.public-footer')
</body>
</html>
