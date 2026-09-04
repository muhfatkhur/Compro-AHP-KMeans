<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kuesioner SPK </title>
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
                <h2 class="text-3xl font-extrabold font-jakarta text-white tracking-tight">Data Hasil Kuesioner</h2>
                <p class="text-zinc-500 text-sm mt-1.5 font-medium">Rekaman variabel kepuasan dan perilaku kustomer untuk matriks analisis K-Means.</p>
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
                    <table class="w-full text-left border-collapse border-none">
                        <thead>
                            <tr class="bg-white/[0.02] border-b border-white/[0.05]">
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-16 text-center">No</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest">Nama Pelanggan</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Frek. Servis</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest">Rata Biaya</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Skor Puas</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest">Sumber Info</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest">Layanan Favorit</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.02]">
                            
                            @forelse($dataKuesioner as $index => $k)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-5 px-6 text-sm font-medium text-zinc-500 text-center">{{ $index + 1 }}</td>
                                <td class="py-5 px-6">
                                    <div class="font-bold text-white text-sm tracking-wide">{{ $k->pelanggan->nama_lengkap ?? 'pengguna Terhapus' }}</div>
                                    <div class="text-[11px] font-mono text-zinc-600 mt-0.5">{{ $k->pelanggan->no_wa ?? '-' }}</div>
                                </td>
                                <td class="py-5 px-6 text-sm text-zinc-300 font-semibold text-center">
                                    @if($k->frekuensi_servis == 1) 1 Kali
                                    @elseif($k->frekuensi_servis == 2) 2-3 Kali
                                    @elseif($k->frekuensi_servis == 3) 4-5 Kali
                                    @else > 5 Kali
                                    @endif
                                </td>
                                <td class="py-5 px-6 text-sm text-zinc-300 font-medium">
                                    @if($k->rata_pengeluaran == 1) < Rp 500rb
                                    @elseif($k->rata_pengeluaran == 2) Rp 500rb - 1Jt
                                    @elseif($k->rata_pengeluaran == 3) Rp 1Jt - 5Jt
                                    @else > Rp 5Jt
                                    @endif
                                </td>
                                <td class="py-5 px-6 text-center">
                                    <span class="bg-amber-500/10 border border-amber-500/20 text-amber-400 px-2.5 py-1 rounded-md text-xs font-bold font-mono">
                                        <i class="fa-solid fa-star text-[10px] mr-1"></i>{{ $k->skor_kepuasan }} / 5
                                    </span>
                                </td>
                                <td class="py-5 px-6 text-sm text-zinc-400 font-medium">
                                    {{ $k->sumber_informasi }}
                                </td>
                                <td class="py-5 px-6 text-sm text-zinc-400 font-medium">
                                    <span class="bg-zinc-800 text-zinc-300 px-2.5 py-1 rounded-md text-xs font-semibold">
                                        {{ $k->jenis_layanan_favorit }}
                                    </span>
                                </td>
                                <td class="py-5 px-6 flex justify-center">
                                    <button onclick="toggleModal('modalHapusKuesioner{{ $k->id }}')" class="w-9 h-9 rounded-lg bg-white/5 text-zinc-400 hover:bg-rose-500/10 hover:text-rose-400 hover:border-rose-500/30 border border-transparent flex items-center justify-center transition-all" title="Hapus Rekaman">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-20 text-center">
                                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-zinc-600 text-2xl border border-white/5">
                                        <i class="fa-solid fa-chart-bar"></i>
                                    </div>
                                    <p class="font-jakarta font-bold text-white text-lg">Data Kuesioner Nihil</p>
                                    <p class="text-sm text-zinc-500 mt-1">Belum ada kustomer yang mengisi lembar evaluasi pasca-servis.</p>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
                
                <div class="p-5 border-t border-white/[0.05] flex justify-between items-center text-sm text-zinc-500 bg-white/[0.01]">
                    <span>Total record masuk: <b class="text-white font-jakarta">{{ count($dataKuesioner) }}</b></span>
                </div>
            </div>

        </div>

        @foreach($dataKuesioner as $k)
        <div id="modalHapusKuesioner{{ $k->id }}" class="fixed inset-0 z-[100] flex items-center justify-center modal-overlay bg-black/80 p-4">
            <div class="bg-[#09090b] border border-rose-500/20 rounded-2xl w-full max-w-sm shadow-[0_0_40px_rgba(244,63,94,0.1)] modal-content flex flex-col text-center">
                
                <div class="p-8">
                    <div class="w-20 h-20 rounded-full bg-rose-500/10 text-rose-500 flex items-center justify-center mx-auto mb-5 border border-rose-500/20 text-3xl">
                        <i class="fa-solid fa-dumpster"></i>
                    </div>
                    <h3 class="font-jakarta font-extrabold text-white text-xl mb-2">Hapus Rekam Kuesioner?</h3>
                    <p class="text-sm text-zinc-400 font-medium leading-relaxed">
                        Anda yakin ingin membuang kuesioner milik <b class="text-white">{{ $k->pelanggan->nama_lengkap ?? 'Kustomer' }}</b>? Tindakan ini dapat memengaruhi keseimbangan klasterisasi K-Means.
                    </p>
                </div>
                
                <div class="px-6 py-5 border-t border-white/5 bg-white/[0.02] flex gap-3">
                    <button type="button" onclick="toggleModal('modalHapusKuesioner{{ $k->id }}')" class="flex-1 bg-white/5 hover:bg-white/10 text-white px-4 py-2.5 rounded-xl text-sm font-bold transition-colors">Batal</button>
                    
                    <form action="{{ route('admin.kuesioner.destroy', $k->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-500 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(244,63,94,0.3)] transition-colors">Ya, Hapus</button>
                    </form>
                </div>

            </div>
        </div>
        @endforeach

    </main>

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
    </script>
</body>
</html>