<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>Katalog Produk | Bengkel Mas Das Balai Karya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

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
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(234, 88, 12, 0.15) 0%, rgba(9, 9, 11, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            filter: blur(50px);
        }
        .glass-nav {
            background: rgba(9, 9, 11, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(234, 88, 12, 0.5);
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.9);
        }
        .btn-primary {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 20px rgba(234, 88, 12, 0.2);
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-primary:hover {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 30px rgba(234, 88, 12, 0.4);
            transform: scale(1.02);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="selection:bg-orange-500/30 selection:text-orange-200">

    <nav class="fixed top-0 w-full z-40 glass-nav">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg overflow-hidden border border-white/10 shadow-sm">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="font-extrabold text-sm tracking-tight text-white leading-none">Mas Das</h1>
                    <p class="text-[8px] font-bold text-orange-500 uppercase tracking-widest mt-0.5">Balai Karya</p>
                </div>
            </div>
            <a href="{{ route('beranda') }}" class="flex items-center gap-1.5 px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 rounded-lg text-xs font-bold text-white transition-colors">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Kembali
            </a>
        </div>
    </nav>

    <main class="w-full pt-28 pb-20 relative z-10">
        <div class="ambient-glow right-0 top-0"></div>
        <div class="ambient-glow left-0 bottom-0"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="mb-10 text-center max-w-2xl mx-auto gs-reveal block">
                <span class="text-orange-500 font-bold uppercase tracking-widest text-[10px] mb-2 block"><i class="fa-solid fa-box-open mr-1"></i> Inventaris Resmi</span>
                <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-3">Katalog <span class="text-zinc-400">Produk.</span></h1>
                <p class="text-zinc-300 text-sm leading-relaxed">Cari spesifikasi mesin dan suku cadang manufaktur terbaik yang dirakit khusus oleh tim mekanik Bengkel Mas Das Balai Karya.</p>
            </div>

            <div class="relative max-w-sm mx-auto mb-10 gs-reveal z-30">
                <button onclick="toggleFilterDropdown()" id="btnFilterDropdown" class="w-full flex items-center justify-between px-5 py-3.5 bg-[#111115] border border-white/20 hover:border-orange-500/50 rounded-xl text-sm font-bold text-white transition-colors shadow-lg">
                    <span id="teksFilterAktif" class="flex items-center gap-3"><i class="fa-solid fa-layer-group text-orange-500"></i> Semua Produk</span>
                    <i class="fa-solid fa-chevron-down text-zinc-400 transition-transform duration-300" id="iconFilterDrop"></i>
                </button>
                
                <div id="filterDropdownMenu" class="absolute top-full left-0 w-full mt-2 bg-[#111115] border border-white/20 rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.9)] overflow-hidden hidden transform scale-95 opacity-0 transition-all duration-200 origin-top">
                    <button onclick="pilihKategori('all', 'Semua Produk')" class="w-full text-left px-5 py-3.5 text-sm font-bold text-white hover:bg-orange-500/20 hover:text-orange-400 transition-colors border-b border-white/10">
                        Semua Produk
                    </button>
                    @foreach($dataKategori ?? [] as $kategori)
                        <button onclick="pilihKategori('{{ $kategori->id }}', '{{ $kategori->nama_kategori }}')" class="w-full text-left px-5 py-3.5 text-sm font-bold text-zinc-300 hover:bg-white/10 hover:text-white transition-colors border-b border-white/10 last:border-0">
                            {{ $kategori->nama_kategori }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="katalog-grid-container">
                @forelse($dataProduk ?? [] as $produk)
                    <div class="katalog-card-item glass-card rounded-2xl p-5 cursor-pointer group flex flex-col justify-between h-full gs-reveal" 
                         data-kategori-id="{{ $produk->kategori_id }}"
                         data-gambar="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : '' }}"
                         data-nama="{{ $produk->nama_produk }}"
                         data-deskripsi="{{ $produk->deskripsi }}"
                         data-harga="{{ number_format($produk->harga, 0, ',', '.') }}"
                         data-kategori="{{ $produk->kategori->nama_kategori ?? 'Umum' }}"
                         onclick="bukaModal(this)">
                        
                        <div>
                            <div class="h-48 bg-zinc-900 rounded-xl mb-5 flex items-center justify-center border border-white/10 relative overflow-hidden shadow-inner">
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div>
                                        <i class="fa-solid fa-cube text-5xl text-zinc-600"></i>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3">
                                    <span class="bg-black/80 backdrop-blur-md text-white text-[9px] font-bold px-2.5 py-1.5 rounded-md border border-white/20 tracking-wider uppercase shadow-lg">
                                        {{ $produk->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex-grow">
                                <h4 class="font-extrabold text-white text-lg tracking-tight mb-2 group-hover:text-orange-400 transition-colors line-clamp-1">{{ $produk->nama_produk }}</h4>
                                <p class="text-sm text-zinc-300 mb-5 line-clamp-2 leading-relaxed font-medium">{{ $produk->deskripsi }}</p>
                            </div>
                        </div>
                        
                        <div class="pt-4 border-t border-white/10 flex items-center justify-between mt-auto">
                            <div class="text-orange-400 font-mono font-bold text-base tracking-tight">IDR {{ number_format($produk->harga, 0, ',', '.') }}</div>
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white group-hover:bg-orange-500 group-hover:text-white transition-colors shadow-sm">
                                <i class="fa-solid fa-arrow-right -rotate-45 text-xs"></i>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 sm:col-span-2 lg:col-span-4 glass-card rounded-2xl text-center py-16 text-zinc-300 gs-reveal">
                        <i class="fa-solid fa-database text-4xl mb-4 text-zinc-600"></i>
                        <p class="font-bold text-sm tracking-wide">Inventaris produk kosong.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <footer class="w-full bg-[#050505] py-6 border-t border-white/[0.05] mt-10 relative z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-center text-[10px] font-bold text-zinc-500 tracking-wide">
            <p>COPYRIGHT © 2026. BENGKEL MAS DAS BALAI KARYA.</p>
        </div>
    </footer>

    <div id="modalProduk" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 sm:p-6">
        <div id="modalOverlay" class="absolute inset-0 bg-[#000000]/80 backdrop-blur-md opacity-0 cursor-pointer" onclick="tutupModal()"></div>
        <div id="modalContent" class="relative bg-[#09090b] border border-white/20 rounded-2xl w-full max-w-3xl overflow-hidden flex flex-col md:flex-row opacity-0 scale-95 shadow-[0_0_80px_rgba(0,0,0,0.9)]">
            
            <button onclick="tutupModal()" class="absolute top-4 right-4 z-20 w-8 h-8 flex items-center justify-center rounded-full bg-[#09090b]/50 backdrop-blur-sm text-white hover:text-white border border-white/20 hover:border-white/50 hover:bg-rose-600 transition-colors shadow-lg">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>

            <div class="w-full md:w-1/2 h-64 md:h-auto bg-zinc-900 relative flex items-center justify-center border-b md:border-b-0 md:border-r border-white/10">
                <img id="modalGambar" src="" class="w-full h-full object-cover hidden">
                <i id="modalIcon" class="fa-solid fa-cube text-6xl text-zinc-600 hidden"></i>
                <span id="modalKategori" class="absolute top-4 left-4 bg-black/80 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1.5 rounded-md border border-white/20 tracking-widest uppercase shadow-lg"></span>
            </div>

            <div class="w-full md:w-1/2 p-6 md:p-8 flex flex-col max-h-[50vh] md:max-h-[75vh] overflow-y-auto no-scrollbar">
                <h3 id="modalNama" class="text-2xl md:text-3xl font-extrabold text-white tracking-tight mb-2"></h3>
                <div class="text-orange-400 font-mono font-bold text-xl tracking-tight mb-6 pb-6 border-b border-white/10" id="modalHarga"></div>
                
                <div class="flex-grow">
                    <p class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-3"><i class="fa-solid fa-circle-info mr-1"></i> Rincian Spesifikasi</p>
                    <p id="modalDeskripsi" class="text-sm text-zinc-200 leading-relaxed font-medium whitespace-pre-wrap"></p>
                </div>
                
                <div class="mt-8 pt-5 border-t border-white/10">
                    <a id="modalWaBtn" href="#" target="_blank" class="w-full py-4 btn-primary rounded-xl font-bold text-sm tracking-wide transition-all flex justify-center items-center gap-2 shadow-lg">
                        Pesan via WhatsApp <i class="fa-brands fa-whatsapp text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", (event) => {
            gsap.from(".gs-reveal", {
                y: 20,
                opacity: 0,
                duration: 0.6,
                stagger: 0.1,
                ease: "power2.out",
                clearProps: "all"
            });
        });

        function toggleFilterDropdown() {
            const menu = document.getElementById('filterDropdownMenu');
            const icon = document.getElementById('iconFilterDrop');
            
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                setTimeout(() => {
                    menu.classList.remove('scale-95', 'opacity-0');
                    menu.classList.add('scale-100', 'opacity-100');
                    icon.classList.add('rotate-180');
                }, 10);
            } else {
                menu.classList.remove('scale-100', 'opacity-100');
                menu.classList.add('scale-95', 'opacity-0');
                icon.classList.remove('rotate-180');
                setTimeout(() => {
                    menu.classList.add('hidden');
                }, 200);
            }
        }

        window.addEventListener('click', function(e) {
            const filterMenu = document.getElementById('filterDropdownMenu');
            const filterBtn = document.getElementById('btnFilterDropdown');
            if (filterMenu && !filterMenu.contains(e.target) && filterBtn && !filterBtn.contains(e.target)) {
                filterMenu.classList.remove('scale-100', 'opacity-100');
                filterMenu.classList.add('scale-95', 'opacity-0');
                const icon = document.getElementById('iconFilterDrop');
                if(icon) icon.classList.remove('rotate-180');
                setTimeout(() => {
                    filterMenu.classList.add('hidden');
                }, 200);
            }
        });

        function pilihKategori(idKategori, namaKategori) {
            document.getElementById('teksFilterAktif').innerHTML = `<i class="fa-solid fa-layer-group text-orange-500"></i> ${namaKategori}`;
            
            toggleFilterDropdown();

            const cards = document.querySelectorAll('.katalog-card-item');

            cards.forEach(card => {
                const isMatch = idKategori === 'all' || card.getAttribute('data-kategori-id') === idKategori;

                if (isMatch) {
                    if (card.style.display === 'none') {
                        card.style.display = 'flex';
                        gsap.fromTo(card, { scale: 0.9, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.35, ease: 'back.out(1.1)', clearProps: "all" });
                    }
                } else {
                    if (card.style.display !== 'none') {
                        gsap.to(card, { scale: 0.9, opacity: 0, duration: 0.25, ease: 'power2.inOut', onComplete: () => {
                            card.style.display = 'none';
                        }});
                    }
                }
            });
        }

        function bukaModal(element) {
            const nama = element.getAttribute('data-nama');
            const desk = element.getAttribute('data-deskripsi');
            const harga = element.getAttribute('data-harga');
            const img = element.getAttribute('data-gambar');
            const kat = element.getAttribute('data-kategori');

            document.getElementById('modalNama').innerText = nama;
            document.getElementById('modalDeskripsi').innerText = desk;
            document.getElementById('modalHarga').innerText = 'IDR ' + harga;
            document.getElementById('modalKategori').innerText = kat;

            const modalImg = document.getElementById('modalGambar');
            const modalIcon = document.getElementById('modalIcon');

            if (img) {
                modalImg.src = img;
                modalImg.classList.remove('hidden');
                modalIcon.classList.add('hidden');
            } else {
                modalImg.classList.add('hidden');
                modalIcon.classList.remove('hidden');
            }

            const waMsg = encodeURIComponent('Halo Bengkel Mas Das, saya tertarik dengan produk ' + nama + '. Boleh minta detail lebih lanjut?');
            document.getElementById('modalWaBtn').href = 'https://wa.me/085642219597?text=' + waMsg;

            const modal = document.getElementById('modalProduk');
            const overlay = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');

            modal.classList.remove('hidden');
            gsap.set(content, { scale: 0.95, opacity: 0 });
            gsap.to(overlay, { opacity: 1, duration: 0.25 });
            gsap.to(content, { scale: 1, opacity: 1, duration: 0.4, ease: 'back.out(1.1)' });
        }

        function tutupModal() {
            const modal = document.getElementById('modalProduk');
            const overlay = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');

            gsap.to(overlay, { opacity: 0, duration: 0.25 });
            gsap.to(content, { scale: 0.95, opacity: 0, duration: 0.25, ease: 'power2.in', onComplete: () => {
                modal.classList.add('hidden');
            }});
        }
    </script>
</body>
</html>