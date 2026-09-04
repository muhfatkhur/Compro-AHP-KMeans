<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Konsultasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #000000; }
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

        .modal-overlay { opacity: 0; visibility: hidden; transition: all 0.3s ease-in-out; backdrop-filter: blur(5px); }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal-content { transform: scale(0.95) translateY(20px); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        .modal-overlay.active .modal-content { transform: scale(1) translateY(0); }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-zinc-400 relative">

    @include('admin.sidebar')

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative z-10">
        <div class="absolute top-0 right-1/4 w-[600px] h-[300px] bg-orange-500/10 blur-[150px] rounded-full pointer-events-none z-0"></div>

        <header class="pt-10 px-10 pb-6 flex justify-between items-end flex-shrink-0 relative z-10 border-b border-white/[0.02] bg-transparent">
            <div data-aos="fade-right" data-aos-duration="800">
                <h2 class="text-3xl font-extrabold font-jakarta text-white tracking-tight">Tiket Konsultasi</h2>
                <p class="text-zinc-500 text-sm mt-1.5 font-medium">Manajemen keluhan mesin dan interaksi dengan kustomer aktif.</p>
            </div>
            <div data-aos="fade-left" data-aos-duration="800">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500"></i>
                    <input type="text" id="inputCariTiket" onkeyup="cariLive()" placeholder="Cari tiket..." class="pl-10 pr-4 py-2.5 rounded-full input-dark w-64 text-sm font-jakarta focus:outline-none">
                </div>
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
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Tiket ID</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-56">Kustomer</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-64">Kendala / Keluhan</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Status</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelTargetPencarian" class="divide-y divide-white/[0.02]">
                            
                            @forelse($dataKonsultasi as $k)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-5 px-6 text-sm font-bold font-mono text-zinc-500 text-center">{{ $k->kode_tiket }}</td>
                                <td class="py-5 px-6">
                                    <div class="font-bold text-white text-sm tracking-wide">{{ $k->pelanggan->nama_lengkap ?? 'Kustomer Terhapus' }}</div>
                                    <div class="text-[11px] font-medium text-zinc-500 mt-1">{{ $k->created_at ? date('d M Y H:i', strtotime($k->created_at)) : '-' }}</div>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="font-bold text-zinc-300 text-sm mb-1 font-jakarta">{{ $k->judul_kendala }}</div>
                                    <div class="text-xs text-zinc-500 font-medium leading-relaxed truncate max-w-[250px]">{{ $k->pesan_pelanggan }}</div>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    @if($k->status == 'pending')
                                        <span class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-widest animate-pulse">Pending</span>
                                    @elseif($k->status == 'dibalas')
                                        <span class="bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-widest">Dibalas</span>
                                    @else
                                        <span class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-widest">Selesai</span>
                                    @endif
                                </td>
                                <td class="py-5 px-6 flex justify-center items-center gap-2">
                                    <button onclick="toggleModal('modalBalas{{ $k->id }}')" class="w-9 h-9 rounded-lg bg-white/5 text-zinc-400 hover:bg-orange-500/10 hover:text-orange-400 hover:border-orange-500/30 border border-transparent flex items-center justify-center transition-all" title="Buka / Balas Tiket">
                                        <i class="fa-solid fa-reply text-sm"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-20 text-center">
                                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-zinc-600 text-2xl border border-white/5">
                                        <i class="fa-solid fa-inbox"></i>
                                    </div>
                                    <p class="font-jakarta font-bold text-white text-lg">Konsultasi kosong</p>
                                    <p class="text-sm text-zinc-500 mt-1">Belum ada keluhan masuk dari kustomer.</p>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @foreach($dataKonsultasi as $k)
        <div id="modalBalas{{ $k->id }}" class="fixed inset-0 z-[100] flex items-center justify-center modal-overlay bg-black/80 p-4">
            <div class="bg-[#09090b] border border-white/10 rounded-2xl w-full max-w-2xl shadow-2xl modal-content flex flex-col max-h-[90vh]">
                
                <div class="px-8 py-5 border-b border-white/5 flex justify-between items-center bg-white/[0.02] flex-shrink-0">
                    <div>
                        <h3 class="font-jakarta font-bold text-white text-lg">Respon Tiket #{{ $k->kode_tiket }}</h3>
                        <p class="text-xs text-zinc-500 font-medium mt-1">Kustomer: <b class="text-zinc-300">{{ $k->pelanggan->nama_lengkap ?? 'Unknown' }}</b> ({{ $k->pelanggan->no_wa ?? '-' }})</p>
                    </div>
                    <button onclick="toggleModal('modalBalas{{ $k->id }}')" class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                
                <div class="p-8 overflow-y-auto space-y-6">
                    <div class="bg-white/[0.02] border border-white/5 p-5 rounded-xl">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fa-solid fa-circle-user text-zinc-500"></i>
                            <h4 class="font-jakarta font-bold text-white text-sm">{{ $k->judul_kendala }}</h4>
                        </div>
                        <p class="text-sm text-zinc-400 leading-relaxed">"{{ $k->pesan_pelanggan }}"</p>
                        
                        @if($k->gambar_kendala)
                        <div class="mt-4 pt-4 border-t border-white/5">
                            <p class="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-3"><i class="fa-solid fa-image mr-1"></i> Lampiran Foto Kendala:</p>
                            <a href="{{ asset('storage/' . $k->gambar_kendala) }}" target="_blank" class="block w-fit">
                                <img src="{{ asset('storage/' . $k->gambar_kendala) }}" alt="Foto Kendala" class="rounded-xl max-h-48 border border-white/10 hover:border-indigo-500/50 transition-all shadow-lg object-cover">
                            </a>
                        </div>
                        @endif
                    </div>

                    <form action="{{ route('admin.konsultasi.balas', $k->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Balasan Admin (Mas Das)</label>
                            <textarea name="balasan_admin" rows="4" required placeholder="Ketik jawaban atau estimasi biaya/waktu pengerjaan di sini..." class="w-full input-dark rounded-xl px-5 py-4 font-jakarta text-sm resize-none">{{ $k->balasan_admin }}</textarea>
                        </div>

                        <div class="pt-4 flex justify-end gap-3">
                            <button type="submit" class="bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white px-8 py-3 rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all flex items-center gap-2">
                                <i class="fa-solid fa-check-double"></i> Kirim & Selesaikan Tiket
                            </button>
                        </div>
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
                        e.preventDefault(); document.body.classList.add('page-leaving'); 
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
            let input = document.getElementById("inputCariTiket");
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