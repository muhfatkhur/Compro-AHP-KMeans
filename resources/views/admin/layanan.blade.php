<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Layanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #000000; 
        }
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        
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
            font-family: 'Plus Jakarta Sans', sans-serif;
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
    </style>
</head>
<body class="flex h-screen overflow-hidden text-zinc-400 relative">

    @include('admin.sidebar')

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative z-10">
        <div class="absolute top-0 right-1/4 w-[600px] h-[300px] bg-orange-500/10 blur-[150px] rounded-full pointer-events-none z-0"></div>

        <header class="pt-10 px-10 pb-6 flex justify-between items-end flex-shrink-0 relative z-10 border-b border-white/[0.02] bg-transparent">
            <div data-aos="fade-right" data-aos-duration="800">
                <h2 class="text-3xl font-extrabold font-jakarta text-white tracking-tight">Master Layanan</h2>
                <p class="text-zinc-500 text-sm mt-1.5 font-medium">Kelola jenis servis yang ditawarkan bengkel ke pelanggan.</p>
            </div>
            <div data-aos="fade-left" data-aos-duration="800" class="flex items-center gap-4">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500"></i>
                    <input type="text" id="inputCariLayanan" onkeyup="cariLive()" placeholder="Cari layanan..." class="pl-10 pr-4 py-2.5 rounded-full input-dark w-64 text-sm font-jakarta focus:outline-none">
                </div>
                <button onclick="toggleModal('modalTambah')" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all flex items-center gap-2 transform hover:scale-105">
                    <i class="fa-solid fa-plus"></i> Tambah Layanan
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
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-32">Visual</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-64">Nama Layanan</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest">Deskripsi Operasional</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelTargetPencarian" class="divide-y divide-white/[0.02]">
                            
                            @forelse($dataLayanan as $index => $l)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-5 px-6 text-sm font-medium text-zinc-500 text-center">#{{ $l->id }}</td>
                                <td class="py-5 px-6">
                                    <div class="w-20 h-14 bg-white/5 rounded-lg overflow-hidden border border-white/10 flex items-center justify-center">
                                        @if($l->gambar)
                                            <img src="{{ asset('storage/' . $l->gambar) }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-regular fa-image text-zinc-600 text-xl"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="font-bold text-white text-base tracking-wide">{{ $l->nama_layanan }}</div>
                                    <div class="text-[10px] font-bold text-zinc-500 mt-1 uppercase tracking-wider">KODE: SRV-0{{ $l->id }}</div>
                                </td>
                                <td class="py-5 px-6">
                                    <p class="text-sm text-zinc-400 font-medium leading-relaxed line-clamp-2 max-w-lg">
                                        {{ $l->deskripsi }}
                                    </p>
                                </td>
                                <td class="py-5 px-6 flex justify-center gap-2 items-center h-full mt-2">
                                    <button onclick="toggleModal('modalEdit{{ $l->id }}')" class="w-9 h-9 rounded-lg bg-white/5 text-zinc-400 hover:bg-emerald-500/10 hover:text-emerald-400 hover:border-emerald-500/30 border border-transparent flex items-center justify-center transition-all" title="Edit">
                                        <i class="fa-solid fa-pen text-sm"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.layanan.destroy', $l->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Layanan ini akan dihapus dari sistem. Lanjutkan?');">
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
                                <td colspan="5" class="py-20 text-center">
                                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-zinc-600 text-2xl border border-white/5">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </div>
                                    <p class="font-jakarta font-bold text-white text-lg">Katalog Layanan Kosong</p>
                                    <p class="text-sm text-zinc-500 mt-1">Sistem belum merekam jenis layanan yang tersedia.</p>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
                
                <div class="p-5 border-t border-white/[0.05] flex justify-between items-center text-sm text-zinc-500 bg-white/[0.01]">
                    <span>Total layanan terdaftar: <b class="text-white font-jakarta">{{ count($dataLayanan) }}</b></span>
                </div>
            </div>

        </div>
    </main>

    @foreach($dataLayanan as $l)
    <div id="modalEdit{{ $l->id }}" class="fixed inset-0 z-[100] flex items-center justify-center modal-overlay bg-black/80 p-4">
        <div class="bg-[#09090b] border border-white/10 rounded-2xl w-full max-w-lg shadow-2xl modal-content flex flex-col max-h-[90vh] overflow-hidden">
            <form action="{{ route('admin.layanan.update', $l->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col h-full w-full">
                @csrf
                @method('PUT')
                <div class="px-6 py-4 border-b border-white/5 flex justify-between items-center bg-white/[0.02] flex-shrink-0">
                    <h3 class="font-jakarta font-bold text-white text-lg">Modifikasi Layanan</h3>
                    <button type="button" onclick="toggleModal('modalEdit{{ $l->id }}')" class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="p-6 space-y-4 overflow-y-auto flex-1 min-h-0">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Nama Layanan</label>
                        <input type="text" name="nama_layanan" value="{{ $l->nama_layanan }}" required class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Deskripsi Detail</label>
                        <textarea name="deskripsi" required rows="5" class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm resize-none">{{ $l->deskripsi }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Perbarui Visual (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-zinc-400">
                        @if($l->gambar)
                            <p class="text-xs text-orange-400 mt-2 font-medium"><i class="fa-solid fa-circle-info"></i> Kosongkan jika tidak ingin mengubah gambar saat ini.</p>
                        @endif
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-white/5 flex justify-end gap-3 bg-white/[0.02] flex-shrink-0">
                    <button type="button" onclick="toggleModal('modalEdit{{ $l->id }}')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-400 hover:bg-white/5 transition-colors">Batal</button>
                    <button type="submit" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center modal-overlay bg-black/80 p-4">
        <div class="bg-[#09090b] border border-white/10 rounded-2xl w-full max-w-lg shadow-2xl modal-content flex flex-col max-h-[90vh] overflow-hidden">
            <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col h-full w-full">
                @csrf
                <div class="px-6 py-4 border-b border-white/5 flex justify-between items-center bg-white/[0.02] flex-shrink-0">
                    <h3 class="font-jakarta font-bold text-white text-lg">Tambah Layanan Bengkel</h3>
                    <button type="button" onclick="toggleModal('modalTambah')" class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <div class="p-6 space-y-4 overflow-y-auto flex-1 min-h-0">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Nama Layanan</label>
                        <input type="text" name="nama_layanan" required placeholder="Contoh: Servis Rutin" class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Deskripsi Detail</label>
                        <textarea name="deskripsi" required rows="5" placeholder="Jelaskan detail pengerjaan..." class="w-full input-dark rounded-xl px-4 py-3 font-jakarta text-sm resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Visual Pendukung (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-zinc-400">
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-white/5 flex justify-end gap-3 bg-white/[0.02] flex-shrink-0">
                    <button type="button" onclick="toggleModal('modalTambah')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-zinc-400 hover:bg-white/5 transition-colors">Batal</button>
                    <button type="submit" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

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
        
        function cariLive() {
            let input = document.getElementById("inputCariLayanan");
            let filter = input.value.toLowerCase();
            let tbody = document.getElementById("tabelTargetPencarian");
            let tr = tbody.getElementsByTagName("tr");

            for (let i = 0; i < tr.length; i++) {
                if (tr[i].getElementsByTagName("td").length === 1) {
                    continue;
                }
                let rowText = tr[i].textContent || tr[i].innerText;
                if (rowText.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>