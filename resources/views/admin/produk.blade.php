<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Bengkel Mas Das</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.fonts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { 
            font-family: var(--font-geist-sans); 
            background-color: #000000; 
        }
        .font-jakarta { font-family: var(--font-outfit); }
        
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 10px; }

        body { animation: enterPage 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes enterPage { 0% { opacity: 0; transform: scale(0.98); } 100% { opacity: 1; transform: scale(1); } }
        body.page-leaving { opacity: 0; transform: scale(0.98); transition: all 0.4s ease; }

        .ultra-card {
            background: #09090b;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5);
        }

        .input-dark {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transition: all 0.3s ease;
        }
        .input-dark:focus {
            border-color: #f97316;
            box-shadow: 0 0 10px rgba(249, 115, 22, 0.2);
            outline: none;
        }
        
        input[type="file"]::file-selector-button {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #a1a1aa;
            padding: 8px 16px;
            border-radius: 8px;
            margin-right: 12px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: var(--font-outfit);
            font-weight: 600;
        }
        input[type="file"]::file-selector-button:hover {
            background: rgba(249, 115, 22, 0.1);
            color: #f97316;
            border-color: rgba(249, 115, 22, 0.3);
        }

        .modal-overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(5px);
        }
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            transform: scale(0.95) translateY(20px);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .modal-overlay.active .modal-content {
            transform: scale(1) translateY(0);
        }
        select option {
            background-color: #09090b;
            color: #d4d4d8;
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-zinc-400 relative">

    <aside class="w-[280px] h-screen sticky top-0 flex flex-col flex-shrink-0 z-40 bg-[#050505] border-r border-white/5 selection:bg-orange-500/30">
        <div class="h-24 flex items-center px-8 border-b border-white/5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-700 rounded-xl flex items-center justify-center text-white font-black text-lg shadow-[0_0_20px_rgba(234,88,12,0.4)] ring-1 ring-orange-500/50 tracking-tighter" style="font-family: var(--font-outfit);">MD</div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight text-white leading-none block" style="font-family: var(--font-outfit);">Admin Panel</span>
                    <span class="text-[9px] font-bold text-orange-500 uppercase tracking-widest mt-1 block" style="font-family: var(--font-geist-sans);">Balai Karya</span>
                </div>
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1 text-sm font-medium" style="font-family: var(--font-geist-sans);">
            <p class="px-4 text-[10px] font-bold text-zinc-600 uppercase tracking-widest mb-3 mt-2" style="font-family: var(--font-outfit);">Menu Utama</p>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-layer-group w-5 text-center"></i> Dashboard
            </a>
            <a href="{{ route('admin.pelanggan') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.pelanggan') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-users w-5 text-center"></i> Pelanggan
            </a>
            {{-- [DINONAKTIFKAN] Menu Kuesioner dihilangkan
            <a href="{{ route('admin.kuesioner') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.kuesioner') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-clipboard-question w-5 text-center"></i> Kuesioner
            </a>
            --}}
            <a href="{{ route('admin.konsultasi') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.konsultasi') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-envelope-open-text w-5 text-center"></i> Pesan Masuk
            </a>
            <a href="{{ route('admin.layanan') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.layanan') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-screwdriver-wrench w-5 text-center"></i> Master Layanan
            </a>
            <a href="{{ route('admin.produk') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.produk') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-box-open w-5 text-center"></i> Katalog Produk
            </a>
            
            {{-- [DINONAKTIFKAN] Menu Algoritma K-Means & AHP dihilangkan
            <p class="px-4 text-[10px] font-bold text-zinc-600 uppercase tracking-widest mb-3 mt-8" style="font-family: var(--font-outfit);">Algoritma & Analisis</p>
            <a href="{{ route('admin.kmeans') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.kmeans') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>  K-Means
            </a>
            <a href="{{ route('admin.ahp') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.ahp') ? 'bg-orange-500/10 text-orange-400 font-bold' : 'text-zinc-500 hover:bg-white/[0.02] hover:text-zinc-300' }}">
                <i class="fa-solid fa-scale-balanced w-5 text-center"></i>  AHP
            </a>
            --}}
        </div>

        <div class="p-5 border-t border-white/5">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-3.5 text-rose-500 font-bold hover:bg-rose-500/10 hover:text-rose-400 rounded-xl transition-all text-sm">
                    <i class="fa-solid fa-power-off"></i> Akhiri Sesi
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative z-10">
        <div class="absolute top-0 right-1/4 w-[600px] h-[300px] bg-orange-500/10 blur-[150px] rounded-full pointer-events-none z-0"></div>

        <header class="pt-10 px-10 pb-6 flex justify-between items-end flex-shrink-0 relative z-10 border-b border-white/[0.02] bg-transparent">
            <div data-aos="fade-right" data-aos-duration="800">
                <h2 class="text-3xl font-extrabold font-jakarta text-white tracking-tight">Katalog Produk</h2>
                <p class="text-zinc-500 text-sm mt-1.5 font-medium">Kelola basis data produk fisik dan suku cadang bengkel.</p>
            </div>
            <div data-aos="fade-left" data-aos-duration="800" class="flex items-center gap-3">
                <button onclick="toggleModal('modalKategori')" class="bg-zinc-800 hover:bg-zinc-700 text-white px-5 py-2.5 rounded-full text-sm font-bold border border-white/10 transition-all flex items-center gap-2 transform hover:scale-105">
                    <i class="fa-solid fa-layer-group"></i> Tambah Kategori
                </button>
                <button onclick="toggleModal('modalTambah')" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all flex items-center gap-2 transform hover:scale-105">
                    <i class="fa-solid fa-plus"></i> Tambah Produk
                </button>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto px-10 pb-10 mt-6 relative z-10">
            
            @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl flex items-center gap-3 font-jakarta font-semibold shadow-lg">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
            @endif

            <div data-aos="fade-up" class="ultra-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/[0.02] border-b border-white/[0.05]">
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-16 text-center">ID</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-24 text-center">Visual</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-64">Identifikasi Produk</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-40">Harga Jual</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest">Keterangan Teknis</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.02]">
                            
                            @forelse($dataProduk ?? [] as $index => $p)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-5 px-6 text-sm font-medium text-zinc-500 text-center">#{{ $p->id }}</td>
                                <td class="py-5 px-6">
                                    <div class="w-16 h-16 bg-white/5 rounded-xl overflow-hidden border border-white/10 flex items-center justify-center mx-auto">
                                        @if($p->gambar)
                                            <img src="{{ asset('storage/' . $p->gambar) }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid fa-box-open text-zinc-600 text-xl"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="font-bold text-white text-base tracking-wide">{{ $p->nama_produk }}</div>
                                    <div class="text-[10px] font-bold text-orange-500 mt-1 uppercase tracking-wider">{{ $p->kategori->nama_kategori ?? 'Tanpa Kategori' }}</div>
                                </td>
                                <td class="py-5 px-6">
                                    <span class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-3 py-1.5 rounded-lg text-sm font-bold font-jakarta">
                                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="py-5 px-6">
                                    <p class="text-sm text-zinc-400 font-medium leading-relaxed line-clamp-2 max-w-sm">
                                        {{ $p->deskripsi }}
                                    </p>
                                </td>
                                <td class="py-5 px-6 flex justify-center gap-2 items-center h-full mt-3">
                                    <button onclick="toggleModal('modalEdit{{ $p->id }}')" class="w-9 h-9 rounded-lg bg-white/5 text-zinc-400 hover:bg-emerald-500/10 hover:text-emerald-400 hover:border-emerald-500/30 border border-transparent flex items-center justify-center transition-all" title="Edit">
                                        <i class="fa-solid fa-pen text-sm"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Produk ini akan dihapus dari katalog penjualan. Lanjutkan?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-9 h-9 rounded-lg bg-white/5 text-zinc-400 hover:bg-rose-500/10 hover:text-rose-400 hover:border-rose-500/30 border border-transparent flex items-center justify-center transition-all" title="Hapus">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-20 text-center">
                                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-zinc-600 text-2xl border border-white/5">
                                        <i class="fa-solid fa-box-open"></i>
                                    </div>
                                    <p class="font-jakarta font-bold text-white text-lg">Katalog Kosong</p>
                                    <p class="text-sm text-zinc-500 mt-1">Sistem belum mendeteksi data produk atau sparepart apapun.</p>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
                
                <div class="p-5 border-t border-white/[0.05] flex justify-between items-center text-sm text-zinc-500 bg-white/[0.01]">
                    <span>Total varian produk: <b class="text-white font-jakarta">{{ count($dataProduk ?? []) }}</b> item</span>
                </div>
            </div>

        </div>
    </main>

    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center p-4 modal-overlay bg-black/60">
        <div class="bg-[#09090b] border border-white/10 rounded-2xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-2xl modal-content overflow-hidden">
            <div class="px-6 py-4 border-b border-white/5 flex justify-between items-center bg-white/[0.02] shrink-0">
                <h3 class="font-jakarta font-bold text-white text-lg">Registrasi Produk Baru</h3>
                <button onclick="toggleModal('modalTambah')" class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                @csrf
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Nama Produk</label>
                        <input type="text" name="nama_produk" required placeholder="Masukkan identitas barang..." class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Kategori Produk</label>
                        <select name="kategori_id" required class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih Kategori...</option>
                            @foreach($dataKategori ?? [] as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Harga Jual (Rp)</label>
                        <input type="text" id="harga_display_tambah" onkeyup="formatRupiah(this, 'harga_raw_tambah')" required placeholder="Contoh: 1.500.000" class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm">
                        <input type="hidden" name="harga" id="harga_raw_tambah">
                    </div>
                    <div class="pt-2 border-t border-white/5">
                        <p class="text-[11px] font-bold text-orange-400 uppercase tracking-wider mb-3">Spesifikasi Teknis (Opsional)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Kapasitas</label>
                                <input type="text" name="kapasitas" placeholder="Contoh: 15 kg" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Daya / Penggerak</label>
                                <input type="text" name="daya" placeholder="Contoh: Motor Listrik 1 PK" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Material</label>
                                <input type="text" name="material" placeholder="Contoh: Stainless / Besi Tebal" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Ukuran Roll / Pisau</label>
                                <input type="text" name="ukuran_roll" placeholder="Contoh: 6 inc / 1,5–2,5 mm" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Dimensi (Tampil di Detail)</label>
                                <input type="text" name="dimensi" placeholder="Contoh: 60 x 45 x 90 cm" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Deskripsi Spesifikasi</label>
                        <textarea name="deskripsi" required rows="3" placeholder="Jelaskan detail barang..." class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Foto Produk (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-zinc-400">
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-white/5 flex justify-end gap-3 bg-white/[0.02] shrink-0">
                    <button type="button" onclick="toggleModal('modalTambah')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-400 hover:bg-white/5 transition-colors">Batal</button>
                    <button type="submit" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalKategori" class="fixed inset-0 z-[100] flex items-center justify-center modal-overlay bg-black/60">
        <div class="bg-[#09090b] border border-white/10 rounded-2xl w-full max-w-md shadow-2xl modal-content overflow-hidden">
            <div class="px-6 py-4 border-b border-white/5 flex justify-between items-center bg-white/[0.02]">
                <h3 class="font-jakarta font-bold text-white text-lg">Tambah Kategori Baru</h3>
                <button onclick="toggleModal('modalKategori')" class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Nama Kategori</label>
                        <input type="text" name="nama_kategori" required placeholder="Contoh: Suku Cadang..." class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm">
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-white/5 flex justify-end gap-3 bg-white/[0.02]">
                    <button type="button" onclick="toggleModal('modalKategori')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-400 hover:bg-white/5 transition-colors">Batal</button>
                    <button type="submit" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @foreach($dataProduk ?? [] as $p)
    <div id="modalEdit{{ $p->id }}" class="fixed inset-0 z-[100] flex items-center justify-center p-4 modal-overlay bg-black/60">
        <div class="bg-[#09090b] border border-white/10 rounded-2xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-2xl modal-content overflow-hidden">
            <div class="px-6 py-4 border-b border-white/5 flex justify-between items-center bg-white/[0.02] shrink-0">
                <h3 class="font-jakarta font-bold text-white text-lg">Modifikasi Produk</h3>
                <button onclick="toggleModal('modalEdit{{ $p->id }}')" class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <form action="{{ route('admin.produk.update', $p->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Nama Produk</label>
                        <input type="text" name="nama_produk" value="{{ $p->nama_produk }}" required class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Kategori Produk</label>
                        <select name="kategori_id" required class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm appearance-none cursor-pointer">
                            @foreach($dataKategori ?? [] as $kat)
                                <option value="{{ $kat->id }}" {{ $p->kategori_id == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Harga Jual (Rp)</label>
                        <input type="text" id="harga_display_{{ $p->id }}" onkeyup="formatRupiah(this, 'harga_raw_{{ $p->id }}')" value="{{ number_format($p->harga, 0, '', '.') }}" required class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm">
                        <input type="hidden" name="harga" id="harga_raw_{{ $p->id }}" value="{{ $p->harga }}">
                    </div>
                    <div class="pt-2 border-t border-white/5">
                        <p class="text-[11px] font-bold text-orange-400 uppercase tracking-wider mb-3">Spesifikasi Teknis (Opsional)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Kapasitas</label>
                                <input type="text" name="kapasitas" value="{{ $p->kapasitas }}" placeholder="Contoh: 15 kg" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Daya / Penggerak</label>
                                <input type="text" name="daya" value="{{ $p->daya }}" placeholder="Contoh: Motor Listrik 1 PK" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Material</label>
                                <input type="text" name="material" value="{{ $p->material }}" placeholder="Contoh: Stainless / Besi Tebal" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Ukuran Roll / Pisau</label>
                                <input type="text" name="ukuran_roll" value="{{ $p->ukuran_roll }}" placeholder="Contoh: 6 inc / 1,5–2,5 mm" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Dimensi (Tampil di Detail)</label>
                                <input type="text" name="dimensi" value="{{ $p->dimensi }}" placeholder="Contoh: 60 x 45 x 90 cm" class="w-full input-dark rounded-xl px-3.5 py-2.5 font-jakarta text-sm">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Deskripsi Spesifikasi</label>
                        <textarea name="deskripsi" required rows="3" class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm resize-none">{{ $p->deskripsi }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Perbarui Foto (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-zinc-400">
                        @if($p->gambar)
                            <p class="text-xs text-orange-400 mt-2 font-medium"><i class="fa-solid fa-circle-info"></i> Abaikan jika tidak ingin mengganti foto saat ini.</p>
                        @endif
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-white/5 flex justify-end gap-3 bg-white/[0.02] shrink-0">
                    <button type="button" onclick="toggleModal('modalEdit{{ $p->id }}')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-400 hover:bg-white/5 transition-colors">Batal</button>
                    <button type="submit" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 20 });

        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('aside a[href]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    const targetUrl = this.href;
                    if (targetUrl && !targetUrl.includes('#') && !this.hasAttribute('onclick')) {
                        e.preventDefault(); 
                        document.body.classList.add('page-leaving'); 
                        setTimeout(() => { window.location.href = targetUrl; }, 300);
                    }
                });
            });
        });

        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            modal.classList.toggle('active');
        }

        function formatRupiah(elem, hiddenId) {
            let value = elem.value.replace(/[^,\d]/g, '').toString();
            let split = value.split(',');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            elem.value = rupiah;

            document.getElementById(hiddenId).value = value;
        }
    </script>
</body>
</html>