<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Teknis | Bengkel Mas Das Balai Karya</title>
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
    </style>
</head>
<body>

    <nav class="fixed top-0 w-full z-40 glass-nav-corporate transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 md:h-24">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-900 flex items-center justify-center text-white font-bold tracking-tighter">
                        MD.
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="font-bold text-lg tracking-tight text-slate-900 leading-none">Bengkel Mas Das</h1>
                        <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Balai Karya</p>
                    </div>
                </div>
                
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="{{ route('beranda') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors relative group">
                        Beranda
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
                    </a>
                    <a href="{{ route('layanan') }}" class="text-sm font-semibold text-slate-900 relative group">
                        Layanan
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-100 transition-transform duration-300"></span>
                    </a>
                    <a href="{{ route('produk') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors relative group">
                        Suku Cadang
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
                    </a>
                    <a href="{{ route('kontak') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors relative group">
                        Hubungi Kami
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-slate-900 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('kontak') }}" class="btn-corporate-primary px-6 py-2 md:py-2.5 text-sm font-semibold rounded-md">
                        Konsultasi Gratis
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="relative pt-40 pb-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 gs-up">
            <span class="text-indigo-600 font-bold uppercase tracking-widest text-xs mb-3 block">Portofolio Perbaikan</span>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 tracking-tighter mb-6 leading-tight">
                Katalog Layanan.
            </h1>
            <p class="text-lg md:text-xl text-slate-500 max-w-2xl font-normal leading-relaxed">
                Infrastruktur perbaikan dan kalibrasi presisi untuk memastikan mesin produksi Anda beroperasi pada performa puncaknya.
            </p>
        </div>
    </section>

    <section class="py-24 bg-[#f8fafc] relative z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                
                @forelse($dataLayanan as $index => $layanan)
                    @php
                        $animClass = 'gs-up';
                        if($index % 3 == 0) $animClass = 'gs-left';
                        if($index % 3 == 2) $animClass = 'gs-right';
                    @endphp

                    <div class="group {{ $animClass }} bg-white border border-slate-200 rounded-xl overflow-hidden hover:shadow-2xl hover:shadow-slate-200/50 transition-all duration-500 hover:-translate-y-2 flex flex-col">
                        <div class="h-64 bg-slate-100 relative overflow-hidden">
                            @if($layanan->gambar)
                                <img src="{{ asset('storage/' . $layanan->gambar) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="{{ $layanan->nama_layanan }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center opacity-40 group-hover:opacity-80 transition-all duration-500">
                                    <i class="fa-solid fa-wrench text-5xl text-slate-600"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        
                        <div class="p-8 flex flex-col flex-grow">
                            <h3 class="text-2xl font-bold mb-4 text-slate-900 tracking-tight group-hover:text-indigo-600 transition-colors">{{ $layanan->nama_layanan }}</h3>
                            <p class="text-slate-500 text-base leading-relaxed mb-8 flex-grow">{{ $layanan->deskripsi }}</p>
                            
                            <div class="border-t border-slate-100 pt-6 mt-auto">
                                <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-900 hover:text-indigo-600 transition-colors">
                                    Pesan Layanan <i class="fa-solid fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-20 bg-white border border-slate-200 rounded-xl gs-up">
                        <i class="fa-solid fa-box-open text-6xl text-slate-300 mb-6 block"></i>
                        <h3 class="text-2xl font-bold text-slate-900 mb-2">Katalog Kosong</h3>
                        <p class="text-slate-500">Katalog layanan sedang diperbarui oleh sistem bengkel.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    <footer class="bg-slate-950 pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center md:text-left">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16 gs-up">
                <div>
                    <h2 class="text-3xl font-extrabold text-white tracking-tighter mb-4">Bengkel Mas Das</h2>
                    <p class="text-slate-400 font-medium text-sm max-w-sm mx-auto md:mx-0">Mitra strategis pemeliharaan mesin industri untuk menjamin kontinuitas bisnis manufaktur Anda.</p>
                </div>
                <div class="flex flex-col md:items-end justify-center">
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2">Kontak Representatif</p>
                    <p class="text-white text-xl font-medium">+62 812 3456 7890</p>
                    <p class="text-slate-400 text-sm mt-1">support@masdas.co.id</p>
                </div>
            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center border-t border-slate-800 pt-8 text-xs font-medium text-slate-500 gs-up">
                <p>Copyright © 2026 Bengkel Mas Das Balai Karya.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        gsap.utils.toArray('.gs-up').forEach(function(elem) {
            gsap.from(elem, {
                scrollTrigger: {
                    trigger: elem,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                },
                y: 30,
                opacity: 0,
                duration: 0.6,
                ease: "power2.out"
            });
        });

        gsap.utils.toArray('.gs-left').forEach(function(elem) {
            gsap.from(elem, {
                scrollTrigger: {
                    trigger: elem,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                },
                x: -50,
                opacity: 0,
                duration: 0.8,
                ease: "power2.out"
            });
        });

        gsap.utils.toArray('.gs-right').forEach(function(elem) {
            gsap.from(elem, {
                scrollTrigger: {
                    trigger: elem,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                },
                x: 50,
                opacity: 0,
                duration: 0.8,
                ease: "power2.out"
            });
        });
    </script>
</body>
</html>