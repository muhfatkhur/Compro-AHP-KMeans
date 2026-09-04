<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Bengkel Mas Das Balai Karya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(16px); }
        .hero-gradient { background: radial-gradient(circle at top right, #eef2ff 0%, #ffffff 50%, #f8fafc 100%); }
        .dot-pattern {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .glow-button { box-shadow: 0 0 20px rgba(79, 70, 229, 0.4); }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased hero-gradient relative overflow-x-hidden min-h-screen">

    <div class="absolute inset-0 z-0 dot-pattern opacity-40 pointer-events-none"></div>

    <nav class="fixed top-0 w-full z-40 border-b border-slate-200/50 glass transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/37820.jpg.jpeg') }}" alt="Logo Bengkel Mas Das" class="h-12 w-auto object-contain drop-shadow-sm">
                    <div class="hidden sm:block">
                        <h1 class="font-extrabold text-lg uppercase tracking-tighter text-slate-900 leading-none">Bengkel Mas Das</h1>
                        <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-[0.2em]">Balai Karya</p>
                    </div>
                </div>
                
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('beranda') }}" class="px-5 py-2 text-slate-500 font-semibold hover:text-indigo-600 transition-all rounded-full hover:bg-slate-50">Beranda</a>
                    <a href="{{ route('layanan') }}" class="px-5 py-2 text-slate-500 font-semibold hover:text-indigo-600 transition-all rounded-full hover:bg-slate-50">Layanan</a>
                    <a href="{{ route('produk') }}" class="px-5 py-2 text-slate-500 font-semibold hover:text-indigo-600 transition-all rounded-full hover:bg-slate-50">Produk</a>
                    <a href="{{ route('tentang') }}" class="px-5 py-2 text-indigo-600 font-bold bg-indigo-50/50 rounded-full">Tentang Kami</a>
                    <a href="{{ route('kontak')  }}" class="px-5 py-2 text-slate-500 font-semibold hover:text-indigo-600 transition-all rounded-full hover:bg-slate-50">Kontak</a>
                </div>

                <div class="flex items-center gap-4">
                    <button onclick="toggleModal()" class="hidden md:inline-flex bg-slate-900 text-white px-7 py-3 rounded-full font-bold text-sm hover:bg-indigo-600 glow-button transition-all transform hover:-translate-y-0.5">
                        Konsultasi Gratis
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative pt-40 pb-32 z-10">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-24">
                <div>
                    <div class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-100 px-4 py-2 rounded-full text-indigo-700 text-xs font-bold mb-6">
                        Profil Perusahaan
                    </div>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-6">Tentang Bengkel Mas Das</h1>
                    <p class="text-lg text-slate-600 leading-relaxed font-medium mb-8">
                        Bengkel Mas Das Balai Karya berkomitmen memberikan layanan terbaik dengan didukung mekanik profesional dan peralatan lengkap untuk semua jenis kendaraan maupun mesin industri Anda.
                    </p>
                    <button onclick="toggleModal()" class="bg-indigo-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 glow-button transition-all transform hover:-translate-y-1">
                        Hubungi Kami Sekarang
                    </button>
                </div>
                
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-tr from-indigo-200 to-blue-200 rounded-[2.5rem] transform rotate-3 scale-105 opacity-50 blur-lg"></div>
                    <div class="relative aspect-video bg-slate-200 rounded-[2.5rem] overflow-hidden border-4 border-white shadow-2xl flex items-center justify-center">
                        <span class="text-slate-400 font-bold text-lg">Ruang Gambar Bengkel</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-white shadow-xl shadow-slate-200/50 text-center transform hover:-translate-y-2 transition-all duration-300">
                    <h2 class="text-4xl font-extrabold text-indigo-600 mb-2">5+</h2>
                    <p class="text-slate-500 font-semibold text-sm">Tahun Pengalaman</p>
                </div>
                <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-white shadow-xl shadow-slate-200/50 text-center transform hover:-translate-y-2 transition-all duration-300">
                    <h2 class="text-4xl font-extrabold text-indigo-600 mb-2">1000+</h2>
                    <p class="text-slate-500 font-semibold text-sm">Pelanggan Puas</p>
                </div>
                <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-white shadow-xl shadow-slate-200/50 text-center transform hover:-translate-y-2 transition-all duration-300">
                    <h2 class="text-4xl font-extrabold text-indigo-600 mb-2">Ahli</h2>
                    <p class="text-slate-500 font-semibold text-sm">Mekanik Profesional</p>
                </div>
                <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-white shadow-xl shadow-slate-200/50 text-center transform hover:-translate-y-2 transition-all duration-300">
                    <h2 class="text-4xl font-extrabold text-indigo-600 mb-2">100%</h2>
                    <p class="text-slate-500 font-semibold text-sm">Kualitas Terjamin</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white/80 backdrop-blur-xl p-10 rounded-[2rem] border border-white shadow-xl shadow-slate-200/50 hover:shadow-2xl transition-all duration-300">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-900">Jam Operasional</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                            <span class="text-slate-600 font-semibold">Senin - Sabtu</span>
                            <span class="text-slate-900 font-bold bg-slate-50 px-4 py-1.5 rounded-lg">08.00 - 17.00</span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="text-slate-600 font-semibold">Minggu</span>
                            <span class="text-red-500 font-bold bg-red-50 px-4 py-1.5 rounded-lg">Tutup</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white/80 backdrop-blur-xl p-10 rounded-[2rem] border border-white shadow-xl shadow-slate-200/50 hover:shadow-2xl transition-all duration-300">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-900">Alamat Kami</h3>
                    </div>
                    <p class="text-slate-600 leading-relaxed font-medium mb-8">
                        Jl. Balai Karya No.XX, Kec. Medan Johor, Kota Medan, Sumatera Utara
                    </p>
                    <a href="https://maps.google.com" target="_blank" class="inline-flex items-center gap-2 text-indigo-600 font-bold hover:text-indigo-800 transition-colors">
                        Lihat di Google Maps
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </div>

        </div>
    </main>

    <div id="contactModal" class="fixed inset-0 z-50 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="toggleModal()"></div>
        
        <div id="modalContent" class="relative bg-white w-full max-w-lg rounded-[2rem] p-8 shadow-2xl transform scale-95 transition-transform duration-300 mx-4">
            <button onclick="toggleModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 p-2 rounded-full transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="mb-8">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-2">Mulai Konsultasi</h2>
                <p class="text-slate-500 text-sm font-medium">Isi form di bawah ini dan tim mekanik kami akan segera menghubungi Anda.</p>
            </div>

            <form action="#" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                    <input type="text" class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="Masukkan nama Anda" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nomor WhatsApp</label>
                    <input type="tel" class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" placeholder="Contoh: 08123456789" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Keluhan Mesin</label>
                    <textarea rows="3" class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all resize-none" placeholder="Ceritakan kendala mesin Anda..." required></textarea>
                </div>
                <button type="submit" class="w-full bg-slate-900 text-white font-bold rounded-xl px-4 py-4 hover:bg-indigo-600 transition-colors mt-4">
                    Kirim Pesan Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('contactModal');
            const content = document.getElementById('modalContent');
            
            if (modal.classList.contains('opacity-0')) {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            } else {
                modal.classList.add('opacity-0', 'pointer-events-none');
                content.classList.remove('scale-100');
                content.classList.add('scale-95');
            }
        }
    </script>
</body>
</html>