<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami | Bengkel Mas Das Balai Karya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .glass-nav-corporate {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
        }

        .btn-corporate-primary {
            background: #0f172a;
            color: #ffffff;
            transition: all 0.3s ease;
        }

        .btn-corporate-primary:hover {
            background: #334155;
            transform: translateY(-2px);
        }

        .input-corporate {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .input-corporate:focus {
            background: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }
    </style>
</head>
<body>

    <nav class="fixed top-0 w-full z-40 glass-nav-corporate transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 md:h-24">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Bengkel Mas Das" class="h-12 w-auto object-contain">
                    <div class="hidden sm:block ml-2">
                        <h1 class="font-bold text-lg tracking-tight text-slate-900 leading-none">BENGKEL MAS DAS</h1>
                        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest mt-1">BALAI KARYA</p>
                    </div>
                </div>
                
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="{{ route('beranda') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors relative group">
                        Beranda
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
                    </a>
                    <a href="{{ route('layanan') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors relative group">
                        Layanan
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
                    </a>
                    <a href="{{ route('produk') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors relative group">
                        Produk
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
                    </a>
                    <a href="{{ route('tentang') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors relative group">
                        Tentang Kami
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
                    </a>
                    <a href="{{ route('kontak') }}" class="text-sm font-semibold text-slate-900 relative group">
                        Kontak
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-100 transition-transform duration-300"></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-24 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start mt-10">
                
                <div class="gs-left">
                    <span class="text-indigo-600 font-bold uppercase tracking-widest text-xs mb-3 block">Pusat Bantuan</span>
                    <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tighter mb-6 leading-tight">
                        Mari Diskusikan Kendala Mesin Anda.
                    </h1>
                    <p class="text-lg text-slate-500 font-normal leading-relaxed mb-12">
                        Jangan biarkan rantai produksi Anda terhenti. Tim mekanik ahli kami siap mendengarkan keluhan dan memberikan estimasi perbaikan secara transparan.
                    </p>

                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center text-indigo-600 shrink-0">
                                <i class="fa-brands fa-whatsapp text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-slate-900 font-bold tracking-tight mb-1">WhatsApp Fast Response</h4>
                                <p class="text-slate-500 text-sm mb-1">Online Senin - Sabtu, 08:00 - 17:00 WIB</p>
                                <a href="https://wa.me/6281234567890" class="text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">+62 812 3456 7890</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center text-indigo-600 shrink-0">
                                <i class="fa-solid fa-location-dot text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-slate-900 font-bold tracking-tight mb-1">Lokasi Bengkel</h4>
                                <p class="text-slate-500 text-sm leading-relaxed max-w-sm">
                                    Jl. Industri Raya No. 45, Kawasan Pabrik Terpadu,<br>
                                    Balai Karya, Indonesia 12345
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center text-indigo-600 shrink-0">
                                <i class="fa-solid fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-slate-900 font-bold tracking-tight mb-1">Email Pengadaan</h4>
                                <p class="text-slate-500 text-sm mb-1">Untuk permintaan PO & Invoice Korporat</p>
                                <a href="mailto:admin@bengkelmasdas.com" class="text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">admin@bengkelmasdas.com</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="gs-right bg-white border border-slate-200 p-8 md:p-10 rounded-2xl shadow-xl shadow-slate-200/50">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight mb-6">Form Konsultasi</h3>
                    
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-start gap-3">
                            <i class="fa-solid fa-circle-check mt-1"></i>
                            <p class="text-sm font-medium leading-relaxed">{{ session('success') }}</p>
                        </div>
                    @endif

                    <form action="{{ url('/kontak') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="nama" class="block text-sm font-semibold text-slate-900 mb-2">Nama Perwakilan / Perusahaan <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="nama" required class="input-corporate w-full px-4 py-3 rounded-lg text-slate-900 placeholder-slate-400" placeholder="Masukkan nama Anda...">
                            @error('nama')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="no_wa" class="block text-sm font-semibold text-slate-900 mb-2">Nomor WhatsApp Aktif <span class="text-red-500">*</span></label>
                            <input type="tel" name="no_wa" id="no_wa" required class="input-corporate w-full px-4 py-3 rounded-lg text-slate-900 placeholder-slate-400" placeholder="Contoh: 081234567890">
                            @error('no_wa')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="keluhan" class="block text-sm font-semibold text-slate-900 mb-2">Jelaskan Kendala Mesin Anda <span class="text-red-500">*</span></label>
                            <textarea name="keluhan" id="keluhan" rows="4" required class="input-corporate w-full px-4 py-3 rounded-lg text-slate-900 placeholder-slate-400 resize-none" placeholder="Contoh: Mesin mie tipe X mendadak mati total, ada bau gosong dari area dinamo..."></textarea>
                            @error('keluhan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-corporate-primary w-full py-4 rounded-lg font-bold text-sm tracking-wide flex items-center justify-center gap-2">
                            Kirim  Konsultasi <i class="fa-solid fa-paper-plane"></i>
                        </button>
                        
                        <p class="text-xs text-slate-500 text-center font-medium">
                            Data Anda aman. Kami tidak membagikan kontak Anda kepada pihak ketiga.
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <footer class="bg-slate-950 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center md:text-left gs-up">
            <div class="flex flex-col md:flex-row justify-between items-center text-xs font-medium text-slate-500">
                <p>Copyright © 2026 Bengkel Mas Das Balai Karya.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="{{ route('beranda') }}" class="hover:text-white transition-colors">Beranda</a>
                    <a href="{{ route('layanan') }}" class="hover:text-white transition-colors">Layanan</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        gsap.from(".gs-left", {
            x: -50,
            opacity: 0,
            duration: 0.8,
            ease: "power2.out",
            delay: 0.2
        });

        gsap.from(".gs-right", {
            x: 50,
            opacity: 0,
            duration: 0.8,
            ease: "power2.out",
            delay: 0.4
        });

        gsap.from(".gs-up", {
            y: 30,
            opacity: 0,
            duration: 0.8,
            ease: "power2.out",
            delay: 0.2
        });
    </script>
</body>
</html>