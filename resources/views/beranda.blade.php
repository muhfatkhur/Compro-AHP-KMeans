<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel Mas Das Balai Karya | Solusi Terbaik Mesin Mie Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #09090b;
            color: #d4d4d8;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .ambient-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(234, 88, 12, 0.08) 0%, rgba(9, 9, 11, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            filter: blur(60px);
        }

        .glass-nav {
            background: rgba(9, 9, 11, 0.7);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-card:hover {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(234, 88, 12, 0.3);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.8);
        }

        .btn-primary {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 20px rgba(234, 88, 12, 0.2);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 30px rgba(234, 88, 12, 0.4);
            transform: scale(1.02);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.03);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .hero-text-gradient {
            background: linear-gradient(to right, #ffffff, #a1a1aa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .accent-text-gradient {
            background: linear-gradient(to right, #fb923c, #ea580c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 1;
            mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
        }

        .form-input {
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            border-color: #ea580c;
            background: rgba(0, 0, 0, 0.6);
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
            outline: none;
        }

        .ultra-card {
            background: #09090b;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="selection:bg-orange-500/30 selection:text-orange-200">

    <nav class="fixed top-0 w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="#beranda" class="flex items-center gap-4 cursor-pointer group">
                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-white/10 shadow-[inset_0_1px_1px_rgba(255,255,255,0.1)] group-hover:border-orange-500/50 transition-colors">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo Mas Das" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h1 class="font-extrabold text-xl tracking-tight text-white leading-none">Mas Das</h1>
                        <p class="text-[10px] font-bold text-orange-500 uppercase tracking-widest mt-1">Balai Karya</p>
                    </div>
                </a>
                
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="#beranda" class="text-sm font-medium text-zinc-600 hover:text-white transition-colors relative group nav-link">
                        Beranda
                        <span class="nav-indicator absolute -bottom-2 left-0 w-full h-[2px] bg-orange-500 rounded-full scale-0 group-hover:scale-100 transition-transform origin-left"></span>
                    </a>
                    <a href="#layanan" class="text-sm font-medium text-zinc-600 hover:text-white transition-colors relative group nav-link">
                        Layanan
                        <span class="nav-indicator absolute -bottom-2 left-0 w-full h-[2px] bg-orange-500 rounded-full scale-0 group-hover:scale-100 transition-transform origin-left"></span>
                    </a>
                    <a href="#produk" class="text-sm font-medium text-zinc-600 hover:text-white transition-colors relative group nav-link">
                        Katalog
                        <span class="nav-indicator absolute -bottom-2 left-0 w-full h-[2px] bg-orange-500 rounded-full scale-0 group-hover:scale-100 transition-transform origin-left"></span>
                    </a>
                    <a href="#tentang" class="text-sm font-medium text-zinc-600 hover:text-white transition-colors relative group nav-link">
                        Tentang
                        <span class="nav-indicator absolute -bottom-2 left-0 w-full h-[2px] bg-orange-500 rounded-full scale-0 group-hover:scale-100 transition-transform origin-left"></span>
                    </a>
                </div>

                <div class="flex items-center gap-4 relative">
                    @auth('pelanggan')
                        <div class="relative">
                            <button onclick="toggleDropdown()" id="btnDropdown" class="flex items-center gap-3 bg-white/[0.02] border border-white/5 px-5 py-2.5 rounded-xl text-sm font-bold text-white hover:bg-white/[0.05] hover:border-white/10 transition-all select-none">
                                <div class="w-6 h-6 bg-orange-500/10 border border-orange-500/20 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-user text-orange-500 text-xs"></i>
                                </div>
                                <span>{{ Auth::guard('pelanggan')->user()->nama_lengkap }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-zinc-500 transition-transform duration-300" id="dropdownArrow"></i>
                            </button>
                            
                            <div id="userDropdown" class="absolute right-0 mt-2 w-52 bg-[#09090b] border border-white/10 rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.7)] p-2 hidden z-50 transform scale-95 opacity-0 transition-all duration-200 origin-top-right backdrop-blur-md">
                                <div class="px-3 py-2 border-b border-white/[0.05] mb-1">
                                    <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">ID Kustomer</p>
                                    <p class="text-xs text-zinc-300 font-mono mt-0.5 truncate">{{ Auth::guard('pelanggan')->user()->no_wa }}</p>
                                </div>
                                <a href="{{ route('customer.konsultasi') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-zinc-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-headset text-orange-500 w-4"></i> Ruang Konsultasi
                                </a>
                                <form action="{{ route('customer.logout') }}" method="POST" class="block w-full mt-1">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2.5 w-full text-left px-3 py-2 text-xs font-bold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 rounded-lg transition-colors">
                                        <i class="fa-solid fa-right-from-bracket w-4"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <button onclick="bukaModalLogin()" class="btn-primary px-6 py-2.5 text-sm font-bold rounded-xl flex items-center gap-2">
                            Login <i class="fa-solid fa-right-to-bracket"></i>
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <section id="beranda" class="relative min-h-screen flex items-center pt-20 overflow-hidden border-b border-white/[0.05]">
        <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover z-0 opacity-100">
            <source src="{{ asset('video/background-web.mov') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0 bg-gradient-to-b from-[#09090b]/60 via-[#09090b]/80 to-[#09090b] z-0"></div>
        <div class="hero-pattern"></div>
        <div class="ambient-glow top-[20%] left-[50%] transform -translate-x-1/2 z-1"></div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full relative z-10 text-center flex flex-col items-center">
            <div class="gs-hero px-4 py-1.5 rounded-full border border-orange-500/30 bg-orange-500/10 text-orange-400 text-xs font-bold tracking-widest uppercase mb-8 inline-flex items-center gap-2 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span> BENGKEL MAS DAS BALAI KARYA
            </div>
            
            <h1 class="gs-hero text-5xl md:text-7xl lg:text-8xl font-extrabold tracking-tighter leading-[1.05] mb-8 max-w-5xl">
                <span class="hero-text-gradient">Solusi Mesin Mie</span>
                <span class="accent-text-gradient">Berkualitas</span> <br>untuk</br>UMKM dan Industri.
            </h1>
            
            <p class="gs-hero text-lg md:text-xl text-zinc-300 mb-12 leading-relaxed max-w-2xl font-medium drop-shadow-lg">
                    Bengkel Mas Das Balai Karya menghadirkan mesin produksi mie yang tangguh, presisi, dan efisien untuk membantu meningkatkan kapasitas produksi serta kualitas mie Anda dari skala usaha kecil hingga manufaktur besar.            </p>
            <div class="gs-hero flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                @auth('pelanggan')
                    <a href="{{ url('/konsultasi') }}" class="btn-primary px-8 py-4 font-bold text-sm tracking-wide rounded-xl flex items-center justify-center gap-2">
                        Konsultasi Sekarang <i class="fa-solid fa-headset"></i>
                    </a>
                @else
                    <button onclick="bukaModalLogin()" class="btn-primary px-8 py-4 font-bold text-sm tracking-wide rounded-xl flex items-center justify-center gap-2">
                        Konsultasi Mesin <i class="fa-solid fa-bolt"></i>
                    </button>
                @endauth
            </div>
        </div>
    </section>

    <section class="py-10 border-b border-white/[0.05] bg-[#111115]/95 relative z-10 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 lg:gap-0 lg:divide-x divide-orange-500/30">
                <div class="gs-up px-2 lg:px-6 flex items-center gap-4">
                    <i class="fa-solid fa-shield-halved text-3xl text-white"></i>
                    <h3 class="text-white font-extrabold tracking-tight text-xs sm:text-sm uppercase leading-tight">Kualitas<br>Terbaik</h3>
                </div>
                <div class="gs-up px-2 lg:px-6 flex items-center gap-4">
                    <i class="fa-solid fa-gear text-3xl text-white"></i>
                    <h3 class="text-white font-extrabold tracking-tight text-xs sm:text-sm uppercase leading-tight">Bahan Tebal<br>& Tahan Lama</h3>
                </div>
                <div class="gs-up px-2 lg:px-6 flex items-center gap-4">
                    <i class="fa-solid fa-cogs text-3xl text-white"></i>
                    <h3 class="text-white font-extrabold tracking-tight text-xs sm:text-sm uppercase leading-tight">Teknologi<br>Tepat Guna</h3>
                </div>
                <div class="gs-up px-2 lg:px-6 flex items-center gap-4">
                    <i class="fa-solid fa-handshake text-3xl text-white"></i>
                    <h3 class="text-white font-extrabold tracking-tight text-xs sm:text-sm uppercase leading-tight">Harga<br>Bersahabat</h3>
                </div>
                <div class="gs-up px-2 lg:px-6 flex items-center gap-4 md:col-span-3 lg:col-span-1 md:justify-center lg:justify-start">
                    <i class="fa-solid fa-truck-fast text-3xl text-white"></i>
                    <h3 class="text-white font-extrabold tracking-tight text-xs sm:text-sm uppercase leading-tight">Pengiriman<br>Seluruh Indonesia</h3>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-32 relative z-10 pt-28 mt-[-28px]">
        <div class="ambient-glow right-[-10%] top-[30%]"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6 gs-left">
                <div class="max-w-2xl">
                    <span class="text-orange-500 font-bold uppercase tracking-widest text-xs mb-3 block"><i class="fa-solid fa-layer-group mr-2"></i></span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tighter mb-4">Portofolio <span class="text-zinc-500">Layanan.</span></h2>
                </div>
                <a href="{{ route('layanan') }}" class="text-sm font-bold text-zinc-400 hover:text-white transition-colors flex items-center gap-2 group">
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($dataLayanan ?? [] as $index => $layanan)
                    @php
                        $animClass = 'gs-up';
                        if($index % 3 == 0) $animClass = 'gs-left';
                        if($index % 3 == 2) $animClass = 'gs-right';
                    @endphp
                    <a href="{{ route('layanan') }}" class="glass-card rounded-2xl p-6 {{ $animClass }} group cursor-pointer flex flex-col h-full block">
                        <div class="h-48 bg-[#000000] rounded-xl mb-6 overflow-hidden relative border border-white/[0.02]">
                            @if($layanan->gambar)
                                <img src="{{ asset('storage/' . $layanan->gambar) }}" class="w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="{{ $layanan->nama_layanan }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center opacity-30 group-hover:opacity-80 transition-all duration-500">
                                    <i class="fa-solid fa-screwdriver-wrench text-6xl text-zinc-600"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-[#09090b] to-transparent opacity-80"></div>
                            <div class="absolute bottom-4 left-4">
                                <span class="bg-black/50 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full border border-white/10">0{{ $index + 1 }}</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3 tracking-tight group-hover:text-orange-400 transition-colors">{{ $layanan->nama_layanan }}</h3>
                        <p class="text-zinc-500 text-sm leading-relaxed line-clamp-3 mb-4 flex-grow">{{ $layanan->deskripsi }}</p>
                    </a>
                @empty
                    <div class="col-span-3 glass-card rounded-2xl py-16 text-center text-zinc-500 gs-up">
                        <i class="fa-solid fa-server text-4xl mb-4 text-zinc-700"></i>
                        <p class="font-medium">Data layanan sedang dalam sinkronisasi sistem.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="produk" class="py-32 relative z-10 border-t border-white/[0.05] bg-gradient-to-b from-[#09090b] to-[#050505] pt-28 mt-[-28px]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div class="max-w-2xl gs-left">
                    <span class="text-orange-500 font-bold uppercase tracking-widest text-xs mb-3 block"><i class="fa-solid fa-box-open mr-2"></i></span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tighter mb-4">Produk <span class="text-zinc-500">Mas Das Balai Karya.</span></h2>
                </div>
                <div class="gs-right">
                    <a href="{{ route('produk') }}" class="btn-outline px-6 py-3 text-sm font-bold flex items-center justify-center gap-2 rounded-xl group">
                        Akses Katalog <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($dataProduk ?? [] as $index => $produk)
                    @php
                        $animProdClass = 'gs-up';
                        if($index == 0 || $index == 2) $animProdClass = 'gs-left';
                        if($index == 1 || $index == 3) $animProdClass = 'gs-right';
                    @endphp
                    <a href="{{ route('produk') }}" class="glass-card rounded-2xl p-5 {{ $animProdClass }} group block">
                        <div class="h-48 bg-zinc-950 rounded-xl mb-5 flex items-center justify-center border border-white/[0.02] relative overflow-hidden">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-full h-full object-cover opacity-70 group-hover:opacity-100 group-hover:scale-110 transition-transform duration-700" alt="{{ $produk->nama_produk }}">
                            @else
                                <i class="fa-solid fa-cube text-5xl text-zinc-800 group-hover:scale-110 transition-transform duration-500 group-hover:text-zinc-600"></i>
                            @endif
                        </div>
                        <h4 class="font-bold text-white text-lg tracking-tight mb-2 group-hover:text-orange-400 transition-colors line-clamp-1">{{ $produk->nama_produk }}</h4>
                        <p class="text-sm text-zinc-500 mb-6 line-clamp-2">{{ $produk->deskripsi }}</p>
                        <div class="pt-4 border-t border-white/[0.05]">
                            <div class="text-white font-mono font-bold text-lg tracking-tight">IDR {{ number_format($produk->harga, 0, ',', '.') }}</div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-1 sm:col-span-2 lg:col-span-4 glass-card rounded-2xl text-center py-16 text-zinc-500 gs-up">
                        <i class="fa-solid fa-database text-4xl mb-4 text-zinc-700"></i>
                        <p class="font-medium">Database inventaris belum termuat.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="tentang" class="py-32 relative z-10 border-t border-white/[0.05] pt-28 mt-[-28px]">
        <div class="ambient-glow left-[-10%] top-[50%]"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="gs-left">
                    <span class="text-orange-500 font-bold uppercase tracking-widest text-xs mb-3 block"><i class="fa-solid fa-landmark mr-2"></i> Identitas Bengkel</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tighter mb-6">Bengkel Mas Das Balai Karya</h2>
                    <p class="text-zinc-400 text-lg leading-relaxed mb-6 font-medium">
                       Bengkel Mas Das Balai Karya berdiri sejak tahun 2020, and berkomitmen memberikan pelayanan terbaik dengan di dukung mekanik profesional dan peralatan yang lengkap untuk segala jenis mesin industri Anda. Bengkel Mas Das Balai Karya ini sangat expert di dunia industri Mesin Mie. Sudah berkecimpung di dunia Mesin Mie sejak tahun 2002. Bengkel Mas Das Balai Karya ini selalu melakukan improvement dalam pembuatan mesin mie dari segi kualitas dan bahan mesin, suku cadang dll. Meminimalisir terjadinya kerusakan pada mesin agar lebih awet untuk menemani pelanggan berwirausaha.
                    </p> 
                    <div class="flex gap-4">
                        <div class="glass-card px-6 py-4 rounded-xl text-center border-orange-500/20">
                            <h4 class="text-3xl font-extrabold text-white mb-1">10<span class="text-orange-500">+</span></h4>
                            <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Tahun Pengalaman</p>
                        </div>
                        <div class="glass-card px-6 py-4 rounded-xl text-center border-orange-500/20">
                            <h4 class="text-3xl font-extrabold text-white mb-1">500<span class="text-orange-500">+</span></h4>
                            <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Mesin Tertangani</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 gs-right relative">
                    <div class="absolute -inset-4 bg-orange-500/5 blur-3xl rounded-full z-0"></div>
                        <div class="h-64 bg-zinc-900 rounded-2xl overflow-hidden border border-white/10 mt-12 relative z-10 group">
                            <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover z-0 opacity-100">
                                <source src="{{ asset('video/area.mov') }}" type="video/mp4">
                            </video>                   
                        </div>
                    <div class="h-80 bg-zinc-900 rounded-2xl overflow-hidden border border-white/10 relative z-10 group">
                        <img src="{{ asset('images/mekanik.jpg') }}" alt="Mekanik Ahli" class="w-full h-full object-cover opacity-60 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-black pt-24 pb-10 border-t border-white/[0.05]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-16 gs-up">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-zinc-900 border border-white/10 rounded-lg flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-full h-full object-cover opacity-80">
                        </div>
                        <h2 class="text-2xl font-extrabold text-white tracking-tighter">Mas Das <span class="text-orange-500">Balai Karya</span></h2>
                    </div>
                    <p class="text-zinc-500 font-medium text-sm leading-relaxed mb-6">Solusi Mesin Mie Berkualitas Untuk UMKM Dan Industri</p>
                </div>
                
                <div class="flex flex-col md:items-center">
                    <div class="text-left md:text-center">
                        <p class="text-zinc-600 text-xs font-bold uppercase tracking-widest mb-4">Jam Operasional</p>
                        <ul class="space-y-2 text-sm text-zinc-400 font-medium">
                            <li class="flex justify-between gap-8"><span class="text-white">Senin - Jumat</span> 08:00 - 17:00</li>
                            <li class="flex justify-between gap-8"><span class="text-white">Sabtu</span> 08:00 - 14:00</li>
                            <li class="flex justify-between gap-8"><span class="text-rose-500">Minggu</span> Tutup</li>
                        </ul>
                    </div>
                </div>

                <div class="flex flex-col md:items-end justify-center">
                    <p class="text-zinc-600 text-xs font-bold uppercase tracking-widest mb-3">Nomor Kontak</p>
                    <a href="https://wa.me/085642219597" target="_blank" class="text-white text-2xl font-bold tracking-tight hover:text-orange-500 transition-colors flex items-center gap-2 mb-4 group">
                        +62 85642219597 <i class="fa-brands fa-whatsapp text-orange-500 transform group-hover:scale-110 transition-transform"></i>
                    </a>
                    
                    <div class="flex gap-3 mb-6">
                        <a href="https://www.instagram.com/bengkel_masdasbalaikarya?igsh=MXNlcTJ1NHlvZWZpOA" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-zinc-400 hover:text-white hover:border-orange-500 transition-all">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@bengkel.mas.das?_r=1&_t=ZS-97Q0SDmSG19" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-zinc-400 hover:text-white hover:border-orange-500 transition-all">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-zinc-400 hover:text-white hover:border-orange-500 transition-all">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://youtube.com/@masdasbalaikarya6466?si=Fan_B3LuR54TIXVE" class="w-10 h-10 rounded-full glass-card flex items-center justify-center text-zinc-400 hover:text-white hover:border-orange-500 transition-all">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    </div>

                    <a href="https://maps.app.goo.gl/ULxf7SndVmWbEfVG9" target="_blank" class="btn-outline px-4 py-2 text-xs font-bold rounded-lg flex items-center gap-2 hover:bg-orange-500/10 hover:border-orange-500/30 hover:text-orange-400 w-fit">
                        <i class="fa-solid fa-location-dot"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center border-t border-white/[0.05] pt-8 text-xs font-bold text-zinc-600 tracking-wide gs-up">
                <p>COPYRIGHT © 2026. SECURE SYSTEM MAS DAS.</p>
            </div>
        </div>
    </footer>

    <div id="modalLogin" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-[#000000]/80 backdrop-blur-md" onclick="tutupModalLogin()"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div id="contentLogin" class="relative bg-[#09090b] rounded-2xl text-left overflow-hidden shadow-[0_0_50px_rgba(0,0,0,0.8)] transform transition-all sm:max-w-md w-full scale-95 opacity-0 duration-300 border border-white/10">
                <div class="absolute top-0 right-0 pt-4 pr-4 z-10">
                    <button type="button" onclick="tutupModalLogin()" class="text-zinc-500 hover:text-white bg-white/5 hover:bg-white/10 rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="px-8 pt-10 pb-6 text-center relative overflow-hidden border-b border-white/[0.05]">
                    <div class="w-16 h-16 bg-orange-500/10 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-orange-500/20 shadow-[inset_0_0_20px_rgba(234,88,12,0.1)]">
                        <i class="fa-solid fa-fingerprint text-2xl text-orange-500"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-white tracking-tight">login</h3>
                    <p class="text-sm text-zinc-500 font-medium mt-2">harap login untuk mengakses konsultasi.</p>
                </div>
                <div class="px-8 py-8">
                    @if (session('success') && !str_contains(session('success'), 'Pendaftaran'))
                        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl mb-6 text-sm font-bold flex items-start gap-3">
                            <i class="fa-solid fa-circle-check mt-0.5"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    @if ($errors->has('login_error') || ($errors->any() && !old('nama_lengkap')))
                        <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl mb-6 text-sm font-bold flex items-start gap-3">
                            <i class="fa-solid fa-triangle-exclamation mt-0.5"></i>
                            <p>kata sandi / nomor WhatsApp salah</p>
                        </div>
                    @endif
                    <form action="{{ route('customer.login.submit') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">No WhatsApp</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fa-brands fa-whatsapp text-zinc-500"></i>
                                </div>
                                <input type="tel" name="no_wa" value="{{ old('no_wa') }}" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required class="form-input w-full pl-11 pr-4 py-3.5 rounded-xl text-sm font-medium">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Kata Sandi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-lock text-zinc-500"></i>
                                </div>
                                <input type="password" name="password" required class="form-input w-full pl-11 pr-4 py-3.5 rounded-xl text-sm font-medium" placeholder="••••••••">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 btn-primary rounded-xl font-bold text-sm tracking-wide transition-all mt-2 flex justify-center items-center gap-2">
                            masuk <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        </button>
                    </form>
                    <div class="mt-8 text-center text-sm font-medium text-zinc-500 border-t border-white/[0.05] pt-6">
                        Belum punya akun? 
                        <button onclick="switchKeRegister()" class="text-orange-500 hover:text-orange-400 font-bold transition-colors">Registrasi</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modalRegister" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-[#000000]/80 backdrop-blur-md" onclick="tutupModalRegister()"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div id="contentRegister" class="relative bg-[#09090b] rounded-2xl text-left overflow-hidden shadow-[0_0_50px_rgba(0,0,0,0.8)] transform transition-all sm:max-w-lg w-full scale-95 opacity-0 duration-300 border border-white/10">
                <div class="absolute top-0 right-0 pt-4 pr-4 z-10">
                    <button type="button" onclick="tutupModalRegister()" class="text-zinc-500 hover:text-white bg-white/5 hover:bg-white/10 rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="px-8 pt-8 pb-5 text-center border-b border-white/[0.05]">
                    <h3 class="text-2xl font-extrabold text-white tracking-tight">Registrasi Node Baru</h3>
                    <p class="text-sm text-zinc-500 font-medium mt-1">Lengkapi parameter data untuk membuka akses layanan.</p>
                </div>
                <div class="px-8 py-6">
                    @if ($errors->any() && old('nama_lengkap'))
                        <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl mb-6 text-sm font-bold">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('customer.register.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Identitas Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="form-input w-full px-4 py-3 rounded-xl text-sm font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">ID WhatsApp</label>
                            <input type="tel" name="no_wa" value="{{ old('no_wa') }}" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required class="form-input w-full px-4 py-3 rounded-xl text-sm font-medium">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Usia</label>
                                <input type="number" name="usia" value="{{ old('usia') }}" required min="15" max="100" class="form-input w-full px-4 py-3 rounded-xl text-sm font-medium text-center">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Gender</label>
                                <select name="jenis_kelamin" required class="form-input w-full px-4 py-3 rounded-xl text-sm font-medium appearance-none cursor-pointer">
                                    <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih...</option>
                                    <option value="Laki-laki" class="bg-zinc-900" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" class="bg-zinc-900" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Sandi Sistem</label>
                                <input type="password" name="password" required class="form-input w-full px-4 py-3 rounded-xl text-sm font-medium">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Konfirmasi</label>
                                <input type="password" name="password_confirmation" required class="form-input w-full px-4 py-3 rounded-xl text-sm font-medium">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 btn-primary rounded-xl font-bold text-sm tracking-wide transition-all mt-4">
                            daftar
                        </button>
                    </form>
                    <div class="mt-6 text-center text-sm font-medium text-zinc-500 border-t border-white/[0.05] pt-5">
                        sudah punya akun? 
                        <button onclick="switchKeLogin()" class="text-orange-500 hover:text-orange-400 font-bold transition-colors">Akses Login</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    window.scrollTo({
                        top: targetElement.offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            const arrow = document.getElementById('dropdownArrow');
            if (dropdown.classList.contains('hidden')) {
                dropdown.classList.remove('hidden');
                setTimeout(() => {
                    dropdown.classList.remove('scale-95', 'opacity-0');
                    dropdown.classList.add('scale-100', 'opacity-100');
                    arrow.classList.add('rotate-180');
                }, 10);
            } else {
                dropdown.classList.remove('scale-100', 'opacity-100');
                dropdown.classList.add('scale-95', 'opacity-0');
                arrow.classList.remove('rotate-180');
                setTimeout(() => {
                    dropdown.classList.add('hidden');
                }, 200);
            }
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            const button = document.getElementById('btnDropdown');
            if (dropdown && !dropdown.contains(e.target) && button && !button.contains(e.target)) {
                dropdown.classList.remove('scale-100', 'opacity-100');
                dropdown.classList.add('scale-95', 'opacity-0');
                const arrow = document.getElementById('dropdownArrow');
                if (arrow) arrow.classList.remove('rotate-180');
                setTimeout(() => {
                    dropdown.classList.add('hidden');
                }, 200);
            }
        });

        function bukaModalLogin() {
            const modal = document.getElementById('modalLogin');
            const content = document.getElementById('contentLogin');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function tutupModalLogin() {
            const modal = document.getElementById('modalLogin');
            const content = document.getElementById('contentLogin');
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function bukaModalRegister() {
            const modal = document.getElementById('modalRegister');
            const content = document.getElementById('contentRegister');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function tutupModalRegister() {
            const modal = document.getElementById('modalRegister');
            const content = document.getElementById('contentRegister');
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function switchKeRegister() {
            tutupModalLogin();
            setTimeout(() => { bukaModalRegister(); }, 300);
        }

        function switchKeLogin() {
            tutupModalRegister();
            setTimeout(() => { bukaModalLogin(); }, 300);
        }

        gsap.registerPlugin(ScrollTrigger);

        gsap.from(".gs-hero", { y: 40, opacity: 0, duration: 1.2, stagger: 0.15, ease: "power3.out", delay: 0.2 });
        gsap.utils.toArray('.gs-up').forEach(function(elem) { gsap.from(elem, { scrollTrigger: { trigger: elem, start: "top 85%", toggleActions: "play none none reverse" }, y: 40, opacity: 0, duration: 0.8, ease: "power3.out" }); });
        gsap.utils.toArray('.gs-left').forEach(function(elem) { gsap.from(elem, { scrollTrigger: { trigger: elem, start: "top 85%", toggleActions: "play none none reverse" }, x: -60, opacity: 0, duration: 1, ease: "power3.out" }); });
        gsap.utils.toArray('.gs-right').forEach(function(elem) { gsap.from(elem, { scrollTrigger: { trigger: elem, start: "top 85%", toggleActions: "play none none reverse" }, x: 60, opacity: 0, duration: 1, ease: "power3.out" }); });

        // LOGIKA MATA-MATA SCROLLSPY
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');

            const observerOptions = {
                root: null,
                rootMargin: '-20% 0px -70% 0px', 
                threshold: 0
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('id');
                        
                        navLinks.forEach(link => {
                            // Cabut cahaya terang dari semua link, paksa jadi redup (gelap)
                            link.classList.remove('text-white', 'font-semibold');
                            link.classList.add('text-zinc-600', 'font-medium');
                            
                            // Sembunyiin garis oren
                            const line = link.querySelector('.nav-indicator');
                            if(line) {
                                line.classList.remove('scale-100');
                                line.classList.add('scale-0');
                            }

                            // Kasi cahaya terang cuma ke link yang sesuai sama section di layar
                            if (link.getAttribute('href') === `#${id}`) {
                                link.classList.remove('text-zinc-600', 'font-medium');
                                link.classList.add('text-white', 'font-semibold');
                                if(line) {
                                    line.classList.remove('scale-0');
                                    line.classList.add('scale-100');
                                }
                            }
                        });
                    }
                });
            }, observerOptions);

            sections.forEach(sec => observer.observe(sec));
        });
    </script>

    @if ($errors->any() && old('nama_lengkap'))
        <script>document.addEventListener('DOMContentLoaded', function() { bukaModalRegister(); });</script>
    @elseif ($errors->any() || (session('success') && str_contains(session('success'), 'Pendaftaran berhasil')))
        <script>document.addEventListener('DOMContentLoaded', function() { bukaModalLogin(); });</script>
    @endif
</body>
</html>